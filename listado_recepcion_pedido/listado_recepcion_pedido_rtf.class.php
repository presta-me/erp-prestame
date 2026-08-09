<?php

class listado_recepcion_pedido_rtf
{
   var $Db;
   var $Erro;
   var $Ini;
   var $Lookup;
   var $nm_data;
   var $Texto_tag;
   var $Arquivo;
   var $Tit_doc;
   var $sc_proc_grid; 
   var $NM_cmp_hidden = array();

   //---- 
   function __construct()
   {
      $this->nm_data   = new nm_data("es");
      $this->Texto_tag = "";
   }

   //---- 
   function monta_rtf()
   {
      $this->inicializa_vars();
      $this->gera_texto_tag();
      $this->grava_arquivo_rtf();
      if ($this->Ini->sc_export_ajax)
      {
          $this->Arr_result['file_export']  = NM_charset_to_utf8($this->Rtf_f);
          $this->Arr_result['title_export'] = NM_charset_to_utf8($this->Tit_doc);
          $Temp = ob_get_clean();
          if ($Temp !== false && trim($Temp) != "")
          {
              $this->Arr_result['htmOutput'] = NM_charset_to_utf8($Temp);
          }
          $oJson = new Services_JSON();
          echo $oJson->encode($this->Arr_result);
          exit;
      }
      else
      {
          $this->progress_bar_end();
      }
   }

   //----- 
   function inicializa_vars()
   {
      global $nm_lang;
      $dir_raiz          = strrpos($_SERVER['PHP_SELF'],"/") ;  
      $dir_raiz          = substr($_SERVER['PHP_SELF'], 0, $dir_raiz + 1) ;  
      $this->nm_location = $this->Ini->sc_protocolo . $this->Ini->server . $dir_raiz; 
      require_once($this->Ini->path_aplicacao . "listado_recepcion_pedido_total.class.php"); 
      $this->Tot      = new listado_recepcion_pedido_total($this->Ini->sc_page);
      $this->prep_modulos("Tot");
      $Gb_geral = "quebra_geral_" . $_SESSION['sc_session'][$this->Ini->sc_page]['listado_recepcion_pedido']['SC_Ind_Groupby'];
      if (method_exists($this->Tot,$Gb_geral))
      {
          $this->Tot->$Gb_geral();
          $this->count_ger = $_SESSION['sc_session'][$this->Ini->sc_page]['listado_recepcion_pedido']['tot_geral'][1];
      }
      if (!$this->Ini->sc_export_ajax) {
          require_once($this->Ini->path_lib_php . "/sc_progress_bar.php");
          $this->pb = new scProgressBar();
          $this->pb->setRoot($this->Ini->root);
          $this->pb->setDir($_SESSION['scriptcase']['listado_recepcion_pedido']['glo_nm_path_imag_temp'] . "/");
          $this->pb->setProgressbarMd5($_GET['pbmd5']);
          $this->pb->initialize();
          $this->pb->setReturnUrl("./");
          $this->pb->setReturnOption('volta_grid');
          $this->pb->setTotalSteps($this->count_ger);
      }
      $this->Arquivo    = "sc_rtf";
      $this->Arquivo   .= "_" . date("YmdHis") . "_" . rand(0, 1000);
      $this->Arquivo   .= "_listado_recepcion_pedido";
      $this->Arquivo   .= ".rtf";
      $this->Tit_doc    = "listado_recepcion_pedido.rtf";
   }
   //---- 
   function prep_modulos($modulo)
   {
      $this->$modulo->Ini    = $this->Ini;
      $this->$modulo->Db     = $this->Db;
      $this->$modulo->Erro   = $this->Erro;
      $this->$modulo->Lookup = $this->Lookup;
   }


   //----- 
   function gera_texto_tag()
   {
     global $nm_lang;
      global $nm_nada, $nm_lang;

      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->sc_proc_grid = false; 
      $nm_raiz_img  = ""; 
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['listado_recepcion_pedido']['rtf_name']))
      {
          $this->Arquivo = $_SESSION['sc_session'][$this->Ini->sc_page]['listado_recepcion_pedido']['rtf_name'];
          $this->Tit_doc = $_SESSION['sc_session'][$this->Ini->sc_page]['listado_recepcion_pedido']['rtf_name'];
          unset($_SESSION['sc_session'][$this->Ini->sc_page]['listado_recepcion_pedido']['rtf_name']);
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf']['listado_recepcion_pedido']['field_display']) && !empty($_SESSION['scriptcase']['sc_apl_conf']['listado_recepcion_pedido']['field_display']))
      {
          foreach ($_SESSION['scriptcase']['sc_apl_conf']['listado_recepcion_pedido']['field_display'] as $NM_cada_field => $NM_cada_opc)
          {
              $this->NM_cmp_hidden[$NM_cada_field] = $NM_cada_opc;
          }
      }
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['listado_recepcion_pedido']['usr_cmp_sel']) && !empty($_SESSION['sc_session'][$this->Ini->sc_page]['listado_recepcion_pedido']['usr_cmp_sel']))
      {
          foreach ($_SESSION['sc_session'][$this->Ini->sc_page]['listado_recepcion_pedido']['usr_cmp_sel'] as $NM_cada_field => $NM_cada_opc)
          {
              $this->NM_cmp_hidden[$NM_cada_field] = $NM_cada_opc;
          }
      }
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['listado_recepcion_pedido']['php_cmp_sel']) && !empty($_SESSION['sc_session'][$this->Ini->sc_page]['listado_recepcion_pedido']['php_cmp_sel']))
      {
          foreach ($_SESSION['sc_session'][$this->Ini->sc_page]['listado_recepcion_pedido']['php_cmp_sel'] as $NM_cada_field => $NM_cada_opc)
          {
              $this->NM_cmp_hidden[$NM_cada_field] = $NM_cada_opc;
          }
      }
      $this->sc_where_orig   = $_SESSION['sc_session'][$this->Ini->sc_page]['listado_recepcion_pedido']['where_orig'];
      $this->sc_where_atual  = $_SESSION['sc_session'][$this->Ini->sc_page]['listado_recepcion_pedido']['where_pesq'];
      $this->sc_where_filtro = $_SESSION['sc_session'][$this->Ini->sc_page]['listado_recepcion_pedido']['where_pesq_filtro'];
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['listado_recepcion_pedido']['campos_busca']) && !empty($_SESSION['sc_session'][$this->Ini->sc_page]['listado_recepcion_pedido']['campos_busca']))
      { 
          $Busca_temp = $_SESSION['sc_session'][$this->Ini->sc_page]['listado_recepcion_pedido']['campos_busca'];
          if ($_SESSION['scriptcase']['charset'] != "UTF-8")
          {
              $Busca_temp = NM_conv_charset($Busca_temp, $_SESSION['scriptcase']['charset'], "UTF-8");
          }
          $this->transportadora = $Busca_temp['transportadora']; 
          $tmp_pos = strpos($this->transportadora, "##@@");
          if ($tmp_pos !== false && !is_array($this->transportadora))
          {
              $this->transportadora = substr($this->transportadora, 0, $tmp_pos);
          }
          $this->guia = $Busca_temp['guia']; 
          $tmp_pos = strpos($this->guia, "##@@");
          if ($tmp_pos !== false && !is_array($this->guia))
          {
              $this->guia = substr($this->guia, 0, $tmp_pos);
          }
      } 
      $this->arr_export = array('label' => array(), 'lines' => array());
      $this->arr_span   = array();

      $this->Texto_tag .= "<table>\r\n";
      $this->Texto_tag .= "<tr>\r\n";
      foreach ($_SESSION['sc_session'][$this->Ini->sc_page]['listado_recepcion_pedido']['field_order'] as $Cada_col)
      { 
          $SC_Label = (isset($this->New_label['fecha_solicitud'])) ? $this->New_label['fecha_solicitud'] : "FECHA DE SOLICITUD"; 
          if ($Cada_col == "fecha_solicitud" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              if (!NM_is_utf8($SC_Label))
              {
                  $SC_Label = sc_convert_encoding($SC_Label, "UTF-8", $_SESSION['scriptcase']['charset']);
              }
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['transportadora'])) ? $this->New_label['transportadora'] : "TRANSPORTADORA"; 
          if ($Cada_col == "transportadora" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              if (!NM_is_utf8($SC_Label))
              {
                  $SC_Label = sc_convert_encoding($SC_Label, "UTF-8", $_SESSION['scriptcase']['charset']);
              }
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['guia'])) ? $this->New_label['guia'] : "No.GUIA"; 
          if ($Cada_col == "guia" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              if (!NM_is_utf8($SC_Label))
              {
                  $SC_Label = sc_convert_encoding($SC_Label, "UTF-8", $_SESSION['scriptcase']['charset']);
              }
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['num_unidades'])) ? $this->New_label['num_unidades'] : "No.UNIDADES"; 
          if ($Cada_col == "num_unidades" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              if (!NM_is_utf8($SC_Label))
              {
                  $SC_Label = sc_convert_encoding($SC_Label, "UTF-8", $_SESSION['scriptcase']['charset']);
              }
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['valor_flete'])) ? $this->New_label['valor_flete'] : "VR.FLETE"; 
          if ($Cada_col == "valor_flete" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              if (!NM_is_utf8($SC_Label))
              {
                  $SC_Label = sc_convert_encoding($SC_Label, "UTF-8", $_SESSION['scriptcase']['charset']);
              }
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['origen'])) ? $this->New_label['origen'] : "ORIGEN"; 
          if ($Cada_col == "origen" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              if (!NM_is_utf8($SC_Label))
              {
                  $SC_Label = sc_convert_encoding($SC_Label, "UTF-8", $_SESSION['scriptcase']['charset']);
              }
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['estado'])) ? $this->New_label['estado'] : "ESTADO"; 
          if ($Cada_col == "estado" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              if (!NM_is_utf8($SC_Label))
              {
                  $SC_Label = sc_convert_encoding($SC_Label, "UTF-8", $_SESSION['scriptcase']['charset']);
              }
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['tipo_mer'])) ? $this->New_label['tipo_mer'] : "TIPO"; 
          if ($Cada_col == "tipo_mer" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              if (!NM_is_utf8($SC_Label))
              {
                  $SC_Label = sc_convert_encoding($SC_Label, "UTF-8", $_SESSION['scriptcase']['charset']);
              }
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['previo'])) ? $this->New_label['previo'] : ""; 
          if ($Cada_col == "previo" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              if (!NM_is_utf8($SC_Label))
              {
                  $SC_Label = sc_convert_encoding($SC_Label, "UTF-8", $_SESSION['scriptcase']['charset']);
              }
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['id_recibido'])) ? $this->New_label['id_recibido'] : "Id Recibido"; 
          if ($Cada_col == "id_recibido" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              if (!NM_is_utf8($SC_Label))
              {
                  $SC_Label = sc_convert_encoding($SC_Label, "UTF-8", $_SESSION['scriptcase']['charset']);
              }
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['id_oc'])) ? $this->New_label['id_oc'] : "ORDEN DE COMPRA"; 
          if ($Cada_col == "id_oc" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              if (!NM_is_utf8($SC_Label))
              {
                  $SC_Label = sc_convert_encoding($SC_Label, "UTF-8", $_SESSION['scriptcase']['charset']);
              }
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['numuni_esperado'])) ? $this->New_label['numuni_esperado'] : "Numuni Esperado"; 
          if ($Cada_col == "numuni_esperado" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              if (!NM_is_utf8($SC_Label))
              {
                  $SC_Label = sc_convert_encoding($SC_Label, "UTF-8", $_SESSION['scriptcase']['charset']);
              }
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
      } 
      $this->Texto_tag .= "</tr>\r\n";
      $this->nm_field_dinamico = array();
      $this->nm_order_dinamico = array();
      $nmgp_select_count = "SELECT count(*) AS countTest from " . $this->Ini->nm_tabela; 
      if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_sybase))
      { 
          $nmgp_select = "SELECT transportadora, guia, num_unidades, valor_flete, estado, id_recibido, id_oc, numuni_esperado, id_traslado from " . $this->Ini->nm_tabela; 
      } 
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mysql))
      { 
          $nmgp_select = "SELECT transportadora, guia, num_unidades, valor_flete, estado, id_recibido, id_oc, numuni_esperado, id_traslado from " . $this->Ini->nm_tabela; 
      } 
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
      { 
       $nmgp_select = "SELECT transportadora, guia, num_unidades, valor_flete, estado, id_recibido, id_oc, numuni_esperado, id_traslado from " . $this->Ini->nm_tabela; 
      } 
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_oracle))
      { 
          $nmgp_select = "SELECT transportadora, guia, num_unidades, valor_flete, estado, id_recibido, id_oc, numuni_esperado, id_traslado from " . $this->Ini->nm_tabela; 
      } 
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_informix))
      { 
          $nmgp_select = "SELECT transportadora, guia, num_unidades, valor_flete, estado, id_recibido, id_oc, numuni_esperado, id_traslado from " . $this->Ini->nm_tabela; 
      } 
      else 
      { 
          $nmgp_select = "SELECT transportadora, guia, num_unidades, valor_flete, estado, id_recibido, id_oc, numuni_esperado, id_traslado from " . $this->Ini->nm_tabela; 
      } 
      $nmgp_select .= " " . $_SESSION['sc_session'][$this->Ini->sc_page]['listado_recepcion_pedido']['where_pesq'];
      $nmgp_select_count .= " " . $_SESSION['sc_session'][$this->Ini->sc_page]['listado_recepcion_pedido']['where_pesq'];
      $nmgp_order_by = $_SESSION['sc_session'][$this->Ini->sc_page]['listado_recepcion_pedido']['order_grid'];
      $nmgp_select .= $nmgp_order_by; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nmgp_select_count;
      $rt = $this->Db->Execute($nmgp_select_count);
      if ($rt === false && !$rt->EOF && $GLOBALS["NM_ERRO_IBASE"] != 1)
      {
         $this->Erro->mensagem(__FILE__, __LINE__, "banco", $this->Ini->Nm_lang['lang_errm_dber'], $this->Db->ErrorMsg());
         exit;
      }
      $this->count_ger = $rt->fields[0];
      $rt->Close();
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nmgp_select;
      $rs = $this->Db->Execute($nmgp_select);
      if ($rs === false && !$rs->EOF && $GLOBALS["NM_ERRO_IBASE"] != 1)
      {
         $this->Erro->mensagem(__FILE__, __LINE__, "banco", $this->Ini->Nm_lang['lang_errm_dber'], $this->Db->ErrorMsg());
         exit;
      }
      $this->SC_seq_register = 0;
      $PB_tot = (isset($this->count_ger) && $this->count_ger > 0) ? "/" . $this->count_ger : "";
      while (!$rs->EOF)
      {
         $this->SC_seq_register++;
         if (!$this->Ini->sc_export_ajax) {
             $Mens_bar = $this->Ini->Nm_lang['lang_othr_prcs'];
             if ($_SESSION['scriptcase']['charset'] != "UTF-8") {
                 $Mens_bar = sc_convert_encoding($Mens_bar, "UTF-8", $_SESSION['scriptcase']['charset']);
             }
             $this->pb->setProgressbarMessage($Mens_bar . ": " . $this->SC_seq_register . $PB_tot);
             $this->pb->addSteps(1);
         }
         $this->Texto_tag .= "<tr>\r\n";
         $this->transportadora = $rs->fields[0] ;  
         $this->transportadora = (string)$this->transportadora;
         $this->guia = $rs->fields[1] ;  
         $this->num_unidades = $rs->fields[2] ;  
         $this->num_unidades = (string)$this->num_unidades;
         $this->valor_flete = $rs->fields[3] ;  
         $this->valor_flete =  str_replace(",", ".", $this->valor_flete);
         $this->valor_flete = (strpos(strtolower($this->valor_flete), "e")) ? (float)$this->valor_flete : $this->valor_flete; 
         $this->valor_flete = (string)$this->valor_flete;
         $this->estado = $rs->fields[4] ;  
         $this->estado = (string)$this->estado;
         $this->id_recibido = $rs->fields[5] ;  
         $this->id_recibido = (string)$this->id_recibido;
         $this->id_oc = $rs->fields[6] ;  
         $this->id_oc = (string)$this->id_oc;
         $this->numuni_esperado = $rs->fields[7] ;  
         $this->numuni_esperado = (string)$this->numuni_esperado;
         $this->id_traslado = $rs->fields[8] ;  
         $this->id_traslado = (string)$this->id_traslado;
         //----- lookup - transportadora
         $this->look_transportadora = $this->transportadora; 
         $this->Lookup->lookup_transportadora($this->look_transportadora, $this->transportadora) ; 
         $this->look_transportadora = ($this->look_transportadora == "&nbsp;") ? "" : $this->look_transportadora; 
         //----- lookup - estado
         $this->look_estado = $this->estado; 
         $this->Lookup->lookup_estado($this->look_estado); 
         $this->look_estado = ($this->look_estado == "&nbsp;") ? "" : $this->look_estado; 
         $this->sc_proc_grid = true; 
         $_SESSION['scriptcase']['listado_recepcion_pedido']['contr_erro'] = 'on';
 $_SESSION['scriptcase']['listado_recepcion_pedido']['contr_erro']='off';

if($this->id_traslado ==0){
	 
      if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_sybase))
      { 
          $nm_select = "SELECT str_replace (convert(char(10),fechaenviop,102), '.', '-') + ' ' + convert(char(8),fechaenviop,20) FROM orden_compra WHERE id = $this->id_oc  "; 
      }
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
      { 
          $nm_select = "SELECT convert(char(23),fechaenviop,121) FROM orden_compra WHERE id = $this->id_oc  "; 
      }
      else
      { 
          $nm_select = "SELECT fechaenviop FROM orden_compra WHERE id = $this->id_oc  "; 
      }
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_date = array();
     if ($this->id_oc !== "")
     { 
      if ($rx = $this->Db->Execute($nm_select)) 
      { 
          $y = 0; 
          $nm_count = $rx->FieldCount();
          while (!$rx->EOF)
          { 
                 for ($x = 0; $x < $nm_count; $x++)
                 { 
                        $this->ds_date[$y] [$x] = $rx->fields[$x];
                 }
                 $y++; 
                 $rx->MoveNext();
          } 
          $rx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_date = false;
          $this->ds_date_erro = $this->Db->ErrorMsg();
      } 
     } 
;
	$this->fecha_solicitud  = (!empty($this->ds_date )) ? $this->ds_date[0][0] : '0000-00-00';
	 
      $nm_select = "select (select razon_social from proveedores where idproveedores=proveedorid)from orden_compra where id=$this->id_oc  "; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds = array();
     if ($this->id_oc !== "")
     { 
      if ($rx = $this->Db->Execute($nm_select)) 
      { 
          $y = 0; 
          $nm_count = $rx->FieldCount();
          while (!$rx->EOF)
          { 
                 for ($x = 0; $x < $nm_count; $x++)
                 { 
                        $this->ds[$y] [$x] = $rx->fields[$x];
                 }
                 $y++; 
                 $rx->MoveNext();
          } 
          $rx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds = false;
          $this->ds_erro = $this->Db->ErrorMsg();
      } 
     } 
;
	$this->origen =$this->ds[0][0];
	$this->Ini->link_previo_apl_or = 'genera_oc';
$this->Ini->link_previo_apl = $this->Ini->path_link . "" . SC_dir_app_name('genera_oc') . "/";
$this->Ini->link_previo_apl = str_replace("'", "?&?'", $this->Ini->link_previo_apl);
$this->Ini->link_previo_parms = "par_orden?#?" . $this->id_oc  . "?@?" . "entrada_par?#?" . "1" . "?@?";
$this->Ini->link_previo_parms = str_replace("'", "?&?'", $this->Ini->link_previo_parms);
$this->Ini->link_previo_hint = "Ver Orden de Compra";
$this->Ini->link_previo_hint = str_replace("'", "?&?'", $this->Ini->link_previo_hint);
$this->Ini->link_previo_target = "_blank";
$this->Ini->link_previo_pos = "";
$this->Ini->link_previo_alt = "440";
$this->Ini->link_previo_larg = "630";
;
	$this->tipo_mer  = "ORDEN DE COMPRA";
}
if($this->id_traslado  != 0){
	 
      if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_sybase))
      { 
          $nm_select = "SELECT str_replace (convert(char(10),fechaenvio,102), '.', '-') + ' ' + convert(char(8),fechaenvio,20) FROM traslados WHERE id_soltraslado=$this->id_traslado  "; 
      }
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
      { 
          $nm_select = "SELECT convert(char(23),fechaenvio,121) FROM traslados WHERE id_soltraslado=$this->id_traslado  "; 
      }
      else
      { 
          $nm_select = "SELECT fechaenvio FROM traslados WHERE id_soltraslado=$this->id_traslado  "; 
      }
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_datet = array();
     if ($this->id_traslado !== "")
     { 
      if ($rx = $this->Db->Execute($nm_select)) 
      { 
          $y = 0; 
          $nm_count = $rx->FieldCount();
          while (!$rx->EOF)
          { 
                 for ($x = 0; $x < $nm_count; $x++)
                 { 
                        $this->ds_datet[$y] [$x] = $rx->fields[$x];
                 }
                 $y++; 
                 $rx->MoveNext();
          } 
          $rx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_datet = false;
          $this->ds_datet_erro = $this->Db->ErrorMsg();
      } 
     } 
;
	$this->fecha_solicitud  = (!empty($this->ds_datet )) ? $this->ds_datet[0][0] : '0000-00-00';
	 
      $nm_select = "select razonsocial from centrocostos where codigoempresa = (SELECT centro_origen FROM traslados WHERE id_soltraslado=$this->id_traslado  )"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_origin = array();
     if ($this->id_traslado !== "")
     { 
      if ($rx = $this->Db->Execute($nm_select)) 
      { 
          $y = 0; 
          $nm_count = $rx->FieldCount();
          while (!$rx->EOF)
          { 
                 for ($x = 0; $x < $nm_count; $x++)
                 { 
                        $this->ds_origin[$y] [$x] = $rx->fields[$x];
                 }
                 $y++; 
                 $rx->MoveNext();
          } 
          $rx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_origin = false;
          $this->ds_origin_erro = $this->Db->ErrorMsg();
      } 
     } 
;
	$this->origen =$this->ds_origin[0][0];
	$this->Ini->link_previo_apl_or = 'genera_remision_traslado';
$this->Ini->link_previo_apl = $this->Ini->path_link . "" . SC_dir_app_name('genera_remision_traslado') . "/";
$this->Ini->link_previo_apl = str_replace("'", "?&?'", $this->Ini->link_previo_apl);
$this->Ini->link_previo_parms = "var_trapdf?#?" . $this->id_traslado  . "?@?";
$this->Ini->link_previo_parms = str_replace("'", "?&?'", $this->Ini->link_previo_parms);
$this->Ini->link_previo_hint = "Ver remisión de traslado";
$this->Ini->link_previo_hint = str_replace("'", "?&?'", $this->Ini->link_previo_hint);
$this->Ini->link_previo_target = "_blank";
$this->Ini->link_previo_pos = "";
$this->Ini->link_previo_alt = "440";
$this->Ini->link_previo_larg = "630";
;
	$this->tipo_mer  = "TRASLADO";
}
$_SESSION['scriptcase']['listado_recepcion_pedido']['contr_erro'] = 'off'; 
         foreach ($_SESSION['sc_session'][$this->Ini->sc_page]['listado_recepcion_pedido']['field_order'] as $Cada_col)
         { 
            if (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off")
            { 
                $NM_func_exp = "NM_export_" . $Cada_col;
                $this->$NM_func_exp();
            } 
         } 
         $this->Texto_tag .= "</tr>\r\n";
         $rs->MoveNext();
      }
      $this->Texto_tag .= "</table>\r\n";
      if(isset($_SESSION['sc_session'][$this->Ini->sc_page]['listado_recepcion_pedido']['export_sel_columns']['field_order']))
      {
          $_SESSION['sc_session'][$this->Ini->sc_page]['listado_recepcion_pedido']['field_order'] = $_SESSION['sc_session'][$this->Ini->sc_page]['listado_recepcion_pedido']['export_sel_columns']['field_order'];
          unset($_SESSION['sc_session'][$this->Ini->sc_page]['listado_recepcion_pedido']['export_sel_columns']['field_order']);
      }
      if(isset($_SESSION['sc_session'][$this->Ini->sc_page]['listado_recepcion_pedido']['export_sel_columns']['usr_cmp_sel']))
      {
          $_SESSION['sc_session'][$this->Ini->sc_page]['listado_recepcion_pedido']['usr_cmp_sel'] = $_SESSION['sc_session'][$this->Ini->sc_page]['listado_recepcion_pedido']['export_sel_columns']['usr_cmp_sel'];
          unset($_SESSION['sc_session'][$this->Ini->sc_page]['listado_recepcion_pedido']['export_sel_columns']['usr_cmp_sel']);
      }
      $rs->Close();
   }
   //----- fecha_solicitud
   function NM_export_fecha_solicitud()
   {
         $conteudo_x =  $this->fecha_solicitud;
         nm_conv_limpa_dado($conteudo_x, "YYYY-MM-DD");
         if (is_numeric($conteudo_x) && strlen($conteudo_x) > 0) 
         { 
             $this->nm_data->SetaData($this->fecha_solicitud, "YYYY-MM-DD  ");
             $this->fecha_solicitud = $this->nm_data->FormataSaida($this->nm_data->FormatRegion("DT", "ddmmaaaa"));
         } 
         if (!NM_is_utf8($this->fecha_solicitud))
         {
             $this->fecha_solicitud = sc_convert_encoding($this->fecha_solicitud, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
         $this->fecha_solicitud = str_replace('<', '&lt;', $this->fecha_solicitud);
         $this->fecha_solicitud = str_replace('>', '&gt;', $this->fecha_solicitud);
         $this->Texto_tag .= "<td>" . $this->fecha_solicitud . "</td>\r\n";
   }
   //----- transportadora
   function NM_export_transportadora()
   {
         nmgp_Form_Num_Val($this->look_transportadora, $_SESSION['scriptcase']['reg_conf']['grup_num'], $_SESSION['scriptcase']['reg_conf']['dec_num'], "0", "S", "2", "", "N:" . $_SESSION['scriptcase']['reg_conf']['neg_num'] , $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['num_group_digit']) ; 
         if (!NM_is_utf8($this->look_transportadora))
         {
             $this->look_transportadora = sc_convert_encoding($this->look_transportadora, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
         $this->look_transportadora = str_replace('<', '&lt;', $this->look_transportadora);
         $this->look_transportadora = str_replace('>', '&gt;', $this->look_transportadora);
         $this->Texto_tag .= "<td>" . $this->look_transportadora . "</td>\r\n";
   }
   //----- guia
   function NM_export_guia()
   {
         $this->guia = html_entity_decode($this->guia, ENT_COMPAT, $_SESSION['scriptcase']['charset']);
         $this->guia = strip_tags($this->guia);
         if (!NM_is_utf8($this->guia))
         {
             $this->guia = sc_convert_encoding($this->guia, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
         $this->guia = str_replace('<', '&lt;', $this->guia);
         $this->guia = str_replace('>', '&gt;', $this->guia);
         $this->Texto_tag .= "<td>" . $this->guia . "</td>\r\n";
   }
   //----- num_unidades
   function NM_export_num_unidades()
   {
         nmgp_Form_Num_Val($this->num_unidades, $_SESSION['scriptcase']['reg_conf']['grup_num'], $_SESSION['scriptcase']['reg_conf']['dec_num'], "0", "S", "2", "", "N:" . $_SESSION['scriptcase']['reg_conf']['neg_num'] , $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['num_group_digit']) ; 
         if (!NM_is_utf8($this->num_unidades))
         {
             $this->num_unidades = sc_convert_encoding($this->num_unidades, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
         $this->num_unidades = str_replace('<', '&lt;', $this->num_unidades);
         $this->num_unidades = str_replace('>', '&gt;', $this->num_unidades);
         $this->Texto_tag .= "<td>" . $this->num_unidades . "</td>\r\n";
   }
   //----- valor_flete
   function NM_export_valor_flete()
   {
         nmgp_Form_Num_Val($this->valor_flete, $_SESSION['scriptcase']['reg_conf']['grup_val'], $_SESSION['scriptcase']['reg_conf']['dec_val'], "2", "S", "2", "", "V:" . $_SESSION['scriptcase']['reg_conf']['monet_f_pos'] . ":" . $_SESSION['scriptcase']['reg_conf']['monet_f_neg'], $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['unid_mont_group_digit']) ; 
         if (!NM_is_utf8($this->valor_flete))
         {
             $this->valor_flete = sc_convert_encoding($this->valor_flete, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
         $this->valor_flete = str_replace('<', '&lt;', $this->valor_flete);
         $this->valor_flete = str_replace('>', '&gt;', $this->valor_flete);
         $this->Texto_tag .= "<td>" . $this->valor_flete . "</td>\r\n";
   }
   //----- origen
   function NM_export_origen()
   {
         $this->origen = html_entity_decode($this->origen, ENT_COMPAT, $_SESSION['scriptcase']['charset']);
         $this->origen = strip_tags($this->origen);
         if (!NM_is_utf8($this->origen))
         {
             $this->origen = sc_convert_encoding($this->origen, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
         $this->origen = str_replace('<', '&lt;', $this->origen);
         $this->origen = str_replace('>', '&gt;', $this->origen);
         $this->Texto_tag .= "<td>" . $this->origen . "</td>\r\n";
   }
   //----- estado
   function NM_export_estado()
   {
         if (!NM_is_utf8($this->look_estado))
         {
             $this->look_estado = sc_convert_encoding($this->look_estado, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
         $this->look_estado = str_replace('<', '&lt;', $this->look_estado);
         $this->look_estado = str_replace('>', '&gt;', $this->look_estado);
         $this->Texto_tag .= "<td>" . $this->look_estado . "</td>\r\n";
   }
   //----- tipo_mer
   function NM_export_tipo_mer()
   {
         $this->tipo_mer = html_entity_decode($this->tipo_mer, ENT_COMPAT, $_SESSION['scriptcase']['charset']);
         $this->tipo_mer = strip_tags($this->tipo_mer);
         if (!NM_is_utf8($this->tipo_mer))
         {
             $this->tipo_mer = sc_convert_encoding($this->tipo_mer, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
         $this->tipo_mer = str_replace('<', '&lt;', $this->tipo_mer);
         $this->tipo_mer = str_replace('>', '&gt;', $this->tipo_mer);
         $this->Texto_tag .= "<td>" . $this->tipo_mer . "</td>\r\n";
   }
   //----- previo
   function NM_export_previo()
   {
         if (!NM_is_utf8($this->previo))
         {
             $this->previo = sc_convert_encoding($this->previo, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
         $this->previo = str_replace('<', '&lt;', $this->previo);
         $this->previo = str_replace('>', '&gt;', $this->previo);
         $this->Texto_tag .= "<td>" . $this->previo . "</td>\r\n";
   }
   //----- id_recibido
   function NM_export_id_recibido()
   {
         nmgp_Form_Num_Val($this->id_recibido, $_SESSION['scriptcase']['reg_conf']['grup_num'], $_SESSION['scriptcase']['reg_conf']['dec_num'], "0", "S", "2", "", "N:" . $_SESSION['scriptcase']['reg_conf']['neg_num'] , $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['num_group_digit']) ; 
         if (!NM_is_utf8($this->id_recibido))
         {
             $this->id_recibido = sc_convert_encoding($this->id_recibido, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
         $this->id_recibido = str_replace('<', '&lt;', $this->id_recibido);
         $this->id_recibido = str_replace('>', '&gt;', $this->id_recibido);
         $this->Texto_tag .= "<td>" . $this->id_recibido . "</td>\r\n";
   }
   //----- id_oc
   function NM_export_id_oc()
   {
         nmgp_Form_Num_Val($this->id_oc, $_SESSION['scriptcase']['reg_conf']['grup_num'], $_SESSION['scriptcase']['reg_conf']['dec_num'], "0", "S", "2", "", "N:" . $_SESSION['scriptcase']['reg_conf']['neg_num'] , $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['num_group_digit']) ; 
         if (!NM_is_utf8($this->id_oc))
         {
             $this->id_oc = sc_convert_encoding($this->id_oc, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
         $this->id_oc = str_replace('<', '&lt;', $this->id_oc);
         $this->id_oc = str_replace('>', '&gt;', $this->id_oc);
         $this->Texto_tag .= "<td>" . $this->id_oc . "</td>\r\n";
   }
   //----- numuni_esperado
   function NM_export_numuni_esperado()
   {
         nmgp_Form_Num_Val($this->numuni_esperado, $_SESSION['scriptcase']['reg_conf']['grup_num'], $_SESSION['scriptcase']['reg_conf']['dec_num'], "0", "S", "2", "", "N:" . $_SESSION['scriptcase']['reg_conf']['neg_num'] , $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['num_group_digit']) ; 
         if (!NM_is_utf8($this->numuni_esperado))
         {
             $this->numuni_esperado = sc_convert_encoding($this->numuni_esperado, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
         $this->numuni_esperado = str_replace('<', '&lt;', $this->numuni_esperado);
         $this->numuni_esperado = str_replace('>', '&gt;', $this->numuni_esperado);
         $this->Texto_tag .= "<td>" . $this->numuni_esperado . "</td>\r\n";
   }

   //----- 
   function grava_arquivo_rtf()
   {
      global $nm_lang, $doc_wrap;
      $this->Rtf_f = $this->Ini->root . $this->Ini->path_imag_temp . "/" . $this->Arquivo;
      $rtf_f       = fopen($this->Ini->root . $this->Ini->path_imag_temp . "/" . $this->Arquivo, "w");
      require_once($this->Ini->path_third      . "/rtf_new/document_generator/cl_xml2driver.php"); 
      $text_ok  =  "<?xml version=\"1.0\" encoding=\"UTF-8\" ?>\r\n"; 
      $text_ok .=  "<DOC config_file=\"" . $this->Ini->path_third . "/rtf_new/doc_config.inc\" >\r\n"; 
      $text_ok .=  $this->Texto_tag; 
      $text_ok .=  "</DOC>\r\n"; 
      $xml = new nDOCGEN($text_ok,"RTF"); 
      fwrite($rtf_f, $xml->get_result_file());
      fclose($rtf_f);
   }

   function nm_conv_data_db($dt_in, $form_in, $form_out)
   {
       $dt_out = $dt_in;
       if (strtoupper($form_in) == "DB_FORMAT")
       {
           if ($dt_out == "null" || $dt_out == "")
           {
               $dt_out = "";
               return $dt_out;
           }
           $form_in = "AAAA-MM-DD";
       }
       if (strtoupper($form_out) == "DB_FORMAT")
       {
           if (empty($dt_out))
           {
               $dt_out = "null";
               return $dt_out;
           }
           $form_out = "AAAA-MM-DD";
       }
       nm_conv_form_data($dt_out, $form_in, $form_out);
       return $dt_out;
   }
   function progress_bar_end()
   {
      unset($_SESSION['sc_session'][$this->Ini->sc_page]['listado_recepcion_pedido']['rtf_file']);
      if (is_file($this->Ini->root . $this->Ini->path_imag_temp . "/" . $this->Arquivo))
      {
          $_SESSION['sc_session'][$this->Ini->sc_page]['listado_recepcion_pedido']['rtf_file'] = $this->Ini->root . $this->Ini->path_imag_temp . "/" . $this->Arquivo;
      }
      $path_doc_md5 = md5($this->Ini->path_imag_temp . "/" . $this->Arquivo);
      $_SESSION['sc_session'][$this->Ini->sc_page]['listado_recepcion_pedido'][$path_doc_md5][0] = $this->Ini->path_imag_temp . "/" . $this->Arquivo;
      $_SESSION['sc_session'][$this->Ini->sc_page]['listado_recepcion_pedido'][$path_doc_md5][1] = $this->Tit_doc;
      $Mens_bar = $this->Ini->Nm_lang['lang_othr_file_msge'];
      if ($_SESSION['scriptcase']['charset'] != "UTF-8") {
          $Mens_bar = sc_convert_encoding($Mens_bar, "UTF-8", $_SESSION['scriptcase']['charset']);
      }
      $this->pb->setProgressbarMessage($Mens_bar);
      $this->pb->setDownloadLink($this->Ini->path_imag_temp . "/" . $this->Arquivo);
      $this->pb->setDownloadMd5($path_doc_md5);
      $this->pb->completed();
   }
   //---- 
   function monta_html()
   {
      global $nm_url_saida, $nm_lang;
      include($this->Ini->path_btn . $this->Ini->Str_btn_grid);
      unset($_SESSION['sc_session'][$this->Ini->sc_page]['listado_recepcion_pedido']['rtf_file']);
      if (is_file($this->Ini->root . $this->Ini->path_imag_temp . "/" . $this->Arquivo))
      {
          $_SESSION['sc_session'][$this->Ini->sc_page]['listado_recepcion_pedido']['rtf_file'] = $this->Ini->root . $this->Ini->path_imag_temp . "/" . $this->Arquivo;
      }
      $path_doc_md5 = md5($this->Ini->path_imag_temp . "/" . $this->Arquivo);
      $_SESSION['sc_session'][$this->Ini->sc_page]['listado_recepcion_pedido'][$path_doc_md5][0] = $this->Ini->path_imag_temp . "/" . $this->Arquivo;
      $_SESSION['sc_session'][$this->Ini->sc_page]['listado_recepcion_pedido'][$path_doc_md5][1] = $this->Tit_doc;
?>
<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN"
            "http://www.w3.org/TR/1999/REC-html401-19991224/loose.dtd">
<HTML<?php echo $_SESSION['scriptcase']['reg_conf']['html_dir'] ?>>
<HEAD>
 <TITLE>MERCANCIA RECIBIDA :: RTF</TITLE>
 <META http-equiv="Content-Type" content="text/html; charset=<?php echo $_SESSION['scriptcase']['charset_html'] ?>" />
<?php
if ($_SESSION['scriptcase']['proc_mobile'])
{
?>
  <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=0" />
<?php
}
?>
  <META http-equiv="Expires" content="Fri, Jan 01 1900 00:00:00 GMT"/>
  <META http-equiv="Last-Modified" content="<?php echo gmdate("D, d M Y H:i:s"); ?> GMT"/>
  <META http-equiv="Cache-Control" content="no-store, no-cache, must-revalidate"/>
  <META http-equiv="Cache-Control" content="post-check=0, pre-check=0"/>
  <META http-equiv="Pragma" content="no-cache"/>
 <link rel="shortcut icon" href="../_lib/img/scriptcase__NM__ico__NM__favicon.ico">
  <link rel="stylesheet" type="text/css" href="../_lib/css/<?php echo $this->Ini->str_schema_all ?>_export.css" /> 
  <link rel="stylesheet" type="text/css" href="../_lib/css/<?php echo $this->Ini->str_schema_all ?>_export<?php echo $_SESSION['scriptcase']['reg_conf']['css_dir'] ?>.css" /> 
 <?php
 if(isset($this->Ini->str_google_fonts) && !empty($this->Ini->str_google_fonts))
 {
 ?>
    <link rel="stylesheet" type="text/css" href="<?php echo $this->Ini->str_google_fonts ?>" />
 <?php
 }
 ?>
  <link rel="stylesheet" type="text/css" href="../_lib/buttons/<?php echo $this->Ini->Str_btn_css ?>" /> 
</HEAD>
<BODY class="scExportPage">
<?php echo $this->Ini->Ajax_result_set ?>
<table style="border-collapse: collapse; border-width: 0; height: 100%; width: 100%"><tr><td style="padding: 0; text-align: center; vertical-align: middle">
 <table class="scExportTable" align="center">
  <tr>
   <td class="scExportTitle" style="height: 25px">RTF</td>
  </tr>
  <tr>
   <td class="scExportLine" style="width: 100%">
    <table style="border-collapse: collapse; border-width: 0; width: 100%"><tr><td class="scExportLineFont" style="padding: 3px 0 0 0" id="idMessage">
    <?php echo $this->Ini->Nm_lang['lang_othr_file_msge'] ?>
    </td><td class="scExportLineFont" style="text-align:right; padding: 3px 0 0 0">
     <?php echo nmButtonOutput($this->arr_buttons, "bexportview", "document.Fview.submit()", "document.Fview.submit()", "idBtnView", "", "", "", "", "", "", $this->Ini->path_botoes, "", "", "", "", "", "only_text", "text_right", "", "", "", "", "", "", "");
 ?>
     <?php echo nmButtonOutput($this->arr_buttons, "bdownload", "document.Fdown.submit()", "document.Fdown.submit()", "idBtnDown", "", "", "", "", "", "", $this->Ini->path_botoes, "", "", "", "", "", "only_text", "text_right", "", "", "", "", "", "", "");
 ?>
     <?php echo nmButtonOutput($this->arr_buttons, "bvoltar", "document.F0.submit()", "document.F0.submit()", "idBtnBack", "", "", "", "", "", "", $this->Ini->path_botoes, "", "", "", "", "", "only_text", "text_right", "", "", "", "", "", "", "");
 ?>
    </td></tr></table>
   </td>
  </tr>
 </table>
</td></tr></table>
<form name="Fview" method="get" action="<?php echo $this->Ini->path_imag_temp . "/" . $this->Arquivo ?>" target="_blank" style="display: none"> 
</form>
<form name="Fdown" method="get" action="listado_recepcion_pedido_download.php" target="_blank" style="display: none"> 
<input type="hidden" name="script_case_init" value="<?php echo NM_encode_input($this->Ini->sc_page); ?>"> 
<input type="hidden" name="nm_tit_doc" value="listado_recepcion_pedido"> 
<input type="hidden" name="nm_name_doc" value="<?php echo $path_doc_md5 ?>"> 
</form>
<FORM name="F0" method=post action="./"> 
<INPUT type="hidden" name="script_case_init" value="<?php echo NM_encode_input($this->Ini->sc_page); ?>"> 
<INPUT type="hidden" name="script_case_session" value="<?php echo NM_encode_input(session_id()); ?>"> 
<INPUT type="hidden" name="nmgp_opcao" value="volta_grid"> 
</FORM> 
</BODY>
</HTML>
<?php
   }
   function nm_gera_mask(&$nm_campo, $nm_mask)
   { 
      $trab_campo = $nm_campo;
      $trab_mask  = $nm_mask;
      $tam_campo  = strlen($nm_campo);
      $trab_saida = "";
      $mask_num = false;
      for ($x=0; $x < strlen($trab_mask); $x++)
      {
          if (substr($trab_mask, $x, 1) == "#")
          {
              $mask_num = true;
              break;
          }
      }
      if ($mask_num )
      {
          $ver_duas = explode(";", $trab_mask);
          if (isset($ver_duas[1]) && !empty($ver_duas[1]))
          {
              $cont1 = count(explode("#", $ver_duas[0])) - 1;
              $cont2 = count(explode("#", $ver_duas[1])) - 1;
              if ($cont2 >= $tam_campo)
              {
                  $trab_mask = $ver_duas[1];
              }
              else
              {
                  $trab_mask = $ver_duas[0];
              }
          }
          $tam_mask = strlen($trab_mask);
          $xdados = 0;
          for ($x=0; $x < $tam_mask; $x++)
          {
              if (substr($trab_mask, $x, 1) == "#" && $xdados < $tam_campo)
              {
                  $trab_saida .= substr($trab_campo, $xdados, 1);
                  $xdados++;
              }
              elseif ($xdados < $tam_campo)
              {
                  $trab_saida .= substr($trab_mask, $x, 1);
              }
          }
          if ($xdados < $tam_campo)
          {
              $trab_saida .= substr($trab_campo, $xdados);
          }
          $nm_campo = $trab_saida;
          return;
      }
      for ($ix = strlen($trab_mask); $ix > 0; $ix--)
      {
           $char_mask = substr($trab_mask, $ix - 1, 1);
           if ($char_mask != "x" && $char_mask != "z")
           {
               $trab_saida = $char_mask . $trab_saida;
           }
           else
           {
               if ($tam_campo != 0)
               {
                   $trab_saida = substr($trab_campo, $tam_campo - 1, 1) . $trab_saida;
                   $tam_campo--;
               }
               else
               {
                   $trab_saida = "0" . $trab_saida;
               }
           }
      }
      if ($tam_campo != 0)
      {
          $trab_saida = substr($trab_campo, 0, $tam_campo) . $trab_saida;
          $trab_mask  = str_repeat("z", $tam_campo) . $trab_mask;
      }
   
      $iz = 0; 
      for ($ix = 0; $ix < strlen($trab_mask); $ix++)
      {
           $char_mask = substr($trab_mask, $ix, 1);
           if ($char_mask != "x" && $char_mask != "z")
           {
               if ($char_mask == "." || $char_mask == ",")
               {
                   $trab_saida = substr($trab_saida, 0, $iz) . substr($trab_saida, $iz + 1);
               }
               else
               {
                   $iz++;
               }
           }
           elseif ($char_mask == "x" || substr($trab_saida, $iz, 1) != "0")
           {
               $ix = strlen($trab_mask) + 1;
           }
           else
           {
               $trab_saida = substr($trab_saida, 0, $iz) . substr($trab_saida, $iz + 1);
           }
      }
      $nm_campo = $trab_saida;
   } 
}

?>
