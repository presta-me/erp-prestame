<?php

class historial_inv_x_producto_rtf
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
      if (isset($GLOBALS['nmgp_parms']) && !empty($GLOBALS['nmgp_parms'])) 
      { 
          $GLOBALS['nmgp_parms'] = str_replace("@aspass@", "'", $GLOBALS['nmgp_parms']);
          $todox = str_replace("?#?@?@?", "?#?@ ?@?", $GLOBALS["nmgp_parms"]);
          $todo  = explode("?@?", $todox);
          foreach ($todo as $param)
          {
               $cadapar = explode("?#?", $param);
               if (1 < sizeof($cadapar))
               {
                   if (substr($cadapar[0], 0, 11) == "SC_glo_par_")
                   {
                       $cadapar[0] = substr($cadapar[0], 11);
                       $cadapar[1] = $_SESSION[$cadapar[1]];
                   }
                   if (isset($GLOBALS['sc_conv_var'][$cadapar[0]]))
                   {
                       $cadapar[0] = $GLOBALS['sc_conv_var'][$cadapar[0]];
                   }
                   elseif (isset($GLOBALS['sc_conv_var'][strtolower($cadapar[0])]))
                   {
                       $cadapar[0] = $GLOBALS['sc_conv_var'][strtolower($cadapar[0])];
                   }
                   nm_limpa_str_historial_inv_x_producto($cadapar[1]);
                   nm_protect_num_historial_inv_x_producto($cadapar[0], $cadapar[1]);
                   if ($cadapar[1] == "@ ") {$cadapar[1] = trim($cadapar[1]); }
                   $Tmp_par   = $cadapar[0];
                   $$Tmp_par = $cadapar[1];
                   if ($Tmp_par == "nmgp_opcao")
                   {
                       $_SESSION['sc_session'][$script_case_init]['historial_inv_x_producto']['opcao'] = $cadapar[1];
                   }
               }
          }
      }
      $dir_raiz          = strrpos($_SERVER['PHP_SELF'],"/") ;  
      $dir_raiz          = substr($_SERVER['PHP_SELF'], 0, $dir_raiz + 1) ;  
      $this->nm_location = $this->Ini->sc_protocolo . $this->Ini->server . $dir_raiz; 
      require_once($this->Ini->path_aplicacao . "historial_inv_x_producto_total.class.php"); 
      $this->Tot      = new historial_inv_x_producto_total($this->Ini->sc_page);
      $this->prep_modulos("Tot");
      $Gb_geral = "quebra_geral_" . $_SESSION['sc_session'][$this->Ini->sc_page]['historial_inv_x_producto']['SC_Ind_Groupby'];
      if (method_exists($this->Tot,$Gb_geral))
      {
          $this->Tot->$Gb_geral();
          $this->count_ger = $_SESSION['sc_session'][$this->Ini->sc_page]['historial_inv_x_producto']['tot_geral'][1];
          $this->sum_cant_sistema = $_SESSION['sc_session'][$this->Ini->sc_page]['historial_inv_x_producto']['tot_geral'][2];
          $this->sum_cant_fisica = $_SESSION['sc_session'][$this->Ini->sc_page]['historial_inv_x_producto']['tot_geral'][3];
          $this->sum_dif = $_SESSION['sc_session'][$this->Ini->sc_page]['historial_inv_x_producto']['tot_geral'][4];
          $this->sum_total_cp = $_SESSION['sc_session'][$this->Ini->sc_page]['historial_inv_x_producto']['tot_geral'][5];
      }
      if (!$this->Ini->sc_export_ajax) {
          require_once($this->Ini->path_lib_php . "/sc_progress_bar.php");
          $this->pb = new scProgressBar();
          $this->pb->setRoot($this->Ini->root);
          $this->pb->setDir($_SESSION['scriptcase']['historial_inv_x_producto']['glo_nm_path_imag_temp'] . "/");
          $this->pb->setProgressbarMd5($_GET['pbmd5']);
          $this->pb->initialize();
          $this->pb->setReturnUrl("./");
          $this->pb->setReturnOption('volta_grid');
          $this->pb->setTotalSteps($this->count_ger);
      }
      $this->Arquivo    = "sc_rtf";
      $this->Arquivo   .= "_" . date("YmdHis") . "_" . rand(0, 1000);
      $this->Arquivo   .= "_historial_inv_x_producto";
      $this->Arquivo   .= ".rtf";
      $this->Tit_doc    = "historial_inv_x_producto.rtf";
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
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['historial_inv_x_producto']['rtf_name']))
      {
          $this->Arquivo = $_SESSION['sc_session'][$this->Ini->sc_page]['historial_inv_x_producto']['rtf_name'];
          $this->Tit_doc = $_SESSION['sc_session'][$this->Ini->sc_page]['historial_inv_x_producto']['rtf_name'];
          unset($_SESSION['sc_session'][$this->Ini->sc_page]['historial_inv_x_producto']['rtf_name']);
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf']['historial_inv_x_producto']['field_display']) && !empty($_SESSION['scriptcase']['sc_apl_conf']['historial_inv_x_producto']['field_display']))
      {
          foreach ($_SESSION['scriptcase']['sc_apl_conf']['historial_inv_x_producto']['field_display'] as $NM_cada_field => $NM_cada_opc)
          {
              $this->NM_cmp_hidden[$NM_cada_field] = $NM_cada_opc;
          }
      }
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['historial_inv_x_producto']['usr_cmp_sel']) && !empty($_SESSION['sc_session'][$this->Ini->sc_page]['historial_inv_x_producto']['usr_cmp_sel']))
      {
          foreach ($_SESSION['sc_session'][$this->Ini->sc_page]['historial_inv_x_producto']['usr_cmp_sel'] as $NM_cada_field => $NM_cada_opc)
          {
              $this->NM_cmp_hidden[$NM_cada_field] = $NM_cada_opc;
          }
      }
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['historial_inv_x_producto']['php_cmp_sel']) && !empty($_SESSION['sc_session'][$this->Ini->sc_page]['historial_inv_x_producto']['php_cmp_sel']))
      {
          foreach ($_SESSION['sc_session'][$this->Ini->sc_page]['historial_inv_x_producto']['php_cmp_sel'] as $NM_cada_field => $NM_cada_opc)
          {
              $this->NM_cmp_hidden[$NM_cada_field] = $NM_cada_opc;
          }
      }
      $this->sc_where_orig   = $_SESSION['sc_session'][$this->Ini->sc_page]['historial_inv_x_producto']['where_orig'];
      $this->sc_where_atual  = $_SESSION['sc_session'][$this->Ini->sc_page]['historial_inv_x_producto']['where_pesq'];
      $this->sc_where_filtro = $_SESSION['sc_session'][$this->Ini->sc_page]['historial_inv_x_producto']['where_pesq_filtro'];
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['historial_inv_x_producto']['campos_busca']) && !empty($_SESSION['sc_session'][$this->Ini->sc_page]['historial_inv_x_producto']['campos_busca']))
      { 
          $Busca_temp = $_SESSION['sc_session'][$this->Ini->sc_page]['historial_inv_x_producto']['campos_busca'];
          if ($_SESSION['scriptcase']['charset'] != "UTF-8")
          {
              $Busca_temp = NM_conv_charset($Busca_temp, $_SESSION['scriptcase']['charset'], "UTF-8");
          }
          $this->fec = $Busca_temp['fec']; 
          $tmp_pos = strpos($this->fec, "##@@");
          if ($tmp_pos !== false && !is_array($this->fec))
          {
              $this->fec = substr($this->fec, 0, $tmp_pos);
          }
          $this->fec_2 = $Busca_temp['fec_input_2']; 
          $this->centro = $Busca_temp['centro']; 
          $tmp_pos = strpos($this->centro, "##@@");
          if ($tmp_pos !== false && !is_array($this->centro))
          {
              $this->centro = substr($this->centro, 0, $tmp_pos);
          }
          $this->id_articulo = $Busca_temp['id_articulo']; 
          $tmp_pos = strpos($this->id_articulo, "##@@");
          if ($tmp_pos !== false && !is_array($this->id_articulo))
          {
              $this->id_articulo = substr($this->id_articulo, 0, $tmp_pos);
          }
      } 
      $this->arr_export = array('label' => array(), 'lines' => array());
      $this->arr_span   = array();

      $this->Texto_tag .= "<table>\r\n";
      $this->Texto_tag .= "<tr>\r\n";
      foreach ($_SESSION['sc_session'][$this->Ini->sc_page]['historial_inv_x_producto']['field_order'] as $Cada_col)
      { 
          $SC_Label = (isset($this->New_label['idmaestro'])) ? $this->New_label['idmaestro'] : "inv."; 
          if ($Cada_col == "idmaestro" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              $SC_Label = NM_charset_to_utf8($SC_Label);
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['fec'])) ? $this->New_label['fec'] : "Fecha"; 
          if ($Cada_col == "fec" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              $SC_Label = NM_charset_to_utf8($SC_Label);
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['usu'])) ? $this->New_label['usu'] : "Realizó"; 
          if ($Cada_col == "usu" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              $SC_Label = NM_charset_to_utf8($SC_Label);
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['centro'])) ? $this->New_label['centro'] : "Centro de Costo"; 
          if ($Cada_col == "centro" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              $SC_Label = NM_charset_to_utf8($SC_Label);
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['id_articulo'])) ? $this->New_label['id_articulo'] : "Producto"; 
          if ($Cada_col == "id_articulo" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              $SC_Label = NM_charset_to_utf8($SC_Label);
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['magnitud'])) ? $this->New_label['magnitud'] : "Medida"; 
          if ($Cada_col == "magnitud" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              $SC_Label = NM_charset_to_utf8($SC_Label);
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['costo_prom'])) ? $this->New_label['costo_prom'] : "Costo Prom"; 
          if ($Cada_col == "costo_prom" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              $SC_Label = NM_charset_to_utf8($SC_Label);
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['cant_sistema'])) ? $this->New_label['cant_sistema'] : "Cant Sistema"; 
          if ($Cada_col == "cant_sistema" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              $SC_Label = NM_charset_to_utf8($SC_Label);
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['cant_fisica'])) ? $this->New_label['cant_fisica'] : "Cant Fisica"; 
          if ($Cada_col == "cant_fisica" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              $SC_Label = NM_charset_to_utf8($SC_Label);
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['dif'])) ? $this->New_label['dif'] : "Diferencia"; 
          if ($Cada_col == "dif" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              $SC_Label = NM_charset_to_utf8($SC_Label);
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['total_cp'])) ? $this->New_label['total_cp'] : "Total Costo"; 
          if ($Cada_col == "total_cp" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              $SC_Label = NM_charset_to_utf8($SC_Label);
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['id'])) ? $this->New_label['id'] : "Id"; 
          if ($Cada_col == "id" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              $SC_Label = NM_charset_to_utf8($SC_Label);
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
      } 
      $this->Texto_tag .= "</tr>\r\n";
      $this->nm_field_dinamico = array();
      $this->nm_order_dinamico = array();
      $nmgp_select_count = "SELECT count(*) AS countTest from (SELECT      id,     (select a.fecha from inventario_fisico as a where a.id=idmaestro) as fec,      (select b.centro_costo from inventario_fisico as b where b.id=idmaestro) as centro, (select m.usuario from inventario_fisico as m where m.id=idmaestro) as usu,     idmaestro,     id_articulo,     cant_sistema,     cant_fisica,     magnitud,     costo_prom FROM      inventario_fisico_detalle where idmaestro IN (select c.id from inventario_fisico as c where c.estado=2) ) nm_sel_esp"; 
      if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_sybase))
      { 
          $nmgp_select = "SELECT idmaestro, fec, usu, centro, id_articulo, magnitud, costo_prom, cant_sistema, cant_fisica, id from (SELECT      id,     (select a.fecha from inventario_fisico as a where a.id=idmaestro) as fec,      (select b.centro_costo from inventario_fisico as b where b.id=idmaestro) as centro, (select m.usuario from inventario_fisico as m where m.id=idmaestro) as usu,     idmaestro,     id_articulo,     cant_sistema,     cant_fisica,     magnitud,     costo_prom FROM      inventario_fisico_detalle where idmaestro IN (select c.id from inventario_fisico as c where c.estado=2) ) nm_sel_esp"; 
      } 
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mysql))
      { 
          $nmgp_select = "SELECT idmaestro, fec, usu, centro, id_articulo, magnitud, costo_prom, cant_sistema, cant_fisica, id from (SELECT      id,     (select a.fecha from inventario_fisico as a where a.id=idmaestro) as fec,      (select b.centro_costo from inventario_fisico as b where b.id=idmaestro) as centro, (select m.usuario from inventario_fisico as m where m.id=idmaestro) as usu,     idmaestro,     id_articulo,     cant_sistema,     cant_fisica,     magnitud,     costo_prom FROM      inventario_fisico_detalle where idmaestro IN (select c.id from inventario_fisico as c where c.estado=2) ) nm_sel_esp"; 
      } 
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
      { 
          $nmgp_select = "SELECT idmaestro, fec, usu, centro, id_articulo, magnitud, costo_prom, cant_sistema, cant_fisica, id from (SELECT      id,     (select a.fecha from inventario_fisico as a where a.id=idmaestro) as fec,      (select b.centro_costo from inventario_fisico as b where b.id=idmaestro) as centro, (select m.usuario from inventario_fisico as m where m.id=idmaestro) as usu,     idmaestro,     id_articulo,     cant_sistema,     cant_fisica,     magnitud,     costo_prom FROM      inventario_fisico_detalle where idmaestro IN (select c.id from inventario_fisico as c where c.estado=2) ) nm_sel_esp"; 
      } 
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_oracle))
      { 
          $nmgp_select = "SELECT idmaestro, fec, usu, centro, id_articulo, magnitud, costo_prom, cant_sistema, cant_fisica, id from (SELECT      id,     (select a.fecha from inventario_fisico as a where a.id=idmaestro) as fec,      (select b.centro_costo from inventario_fisico as b where b.id=idmaestro) as centro, (select m.usuario from inventario_fisico as m where m.id=idmaestro) as usu,     idmaestro,     id_articulo,     cant_sistema,     cant_fisica,     magnitud,     costo_prom FROM      inventario_fisico_detalle where idmaestro IN (select c.id from inventario_fisico as c where c.estado=2) ) nm_sel_esp"; 
       } 
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_informix))
      { 
          $nmgp_select = "SELECT idmaestro, fec, usu, centro, id_articulo, magnitud, costo_prom, cant_sistema, cant_fisica, id from (SELECT      id,     (select a.fecha from inventario_fisico as a where a.id=idmaestro) as fec,      (select b.centro_costo from inventario_fisico as b where b.id=idmaestro) as centro, (select m.usuario from inventario_fisico as m where m.id=idmaestro) as usu,     idmaestro,     id_articulo,     cant_sistema,     cant_fisica,     magnitud,     costo_prom FROM      inventario_fisico_detalle where idmaestro IN (select c.id from inventario_fisico as c where c.estado=2) ) nm_sel_esp"; 
       } 
      else 
      { 
          $nmgp_select = "SELECT idmaestro, fec, usu, centro, id_articulo, magnitud, costo_prom, cant_sistema, cant_fisica, id from (SELECT      id,     (select a.fecha from inventario_fisico as a where a.id=idmaestro) as fec,      (select b.centro_costo from inventario_fisico as b where b.id=idmaestro) as centro, (select m.usuario from inventario_fisico as m where m.id=idmaestro) as usu,     idmaestro,     id_articulo,     cant_sistema,     cant_fisica,     magnitud,     costo_prom FROM      inventario_fisico_detalle where idmaestro IN (select c.id from inventario_fisico as c where c.estado=2) ) nm_sel_esp"; 
      } 
      $nmgp_select .= " " . $_SESSION['sc_session'][$this->Ini->sc_page]['historial_inv_x_producto']['where_pesq'];
      $nmgp_select_count .= " " . $_SESSION['sc_session'][$this->Ini->sc_page]['historial_inv_x_producto']['where_pesq'];
      $nmgp_order_by = $_SESSION['sc_session'][$this->Ini->sc_page]['historial_inv_x_producto']['order_grid'];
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
             $Mens_bar = NM_charset_to_utf8($this->Ini->Nm_lang['lang_othr_prcs']);
             $this->pb->setProgressbarMessage($Mens_bar . ": " . $this->SC_seq_register . $PB_tot);
             $this->pb->addSteps(1);
         }
         $this->Texto_tag .= "<tr>\r\n";
         $this->idmaestro = $rs->fields[0] ;  
         $this->fec = $rs->fields[1] ;  
         $this->usu = $rs->fields[2] ;  
         $this->centro = $rs->fields[3] ;  
         $this->id_articulo = $rs->fields[4] ;  
         $this->magnitud = $rs->fields[5] ;  
         $this->costo_prom = $rs->fields[6] ;  
         $this->cant_sistema = $rs->fields[7] ;  
         $this->cant_fisica = $rs->fields[8] ;  
         $this->id = $rs->fields[9] ;  
         //----- lookup - centro
         $this->look_centro = $this->centro; 
         $this->Lookup->lookup_centro($this->look_centro, $this->centro) ; 
         $this->look_centro = ($this->look_centro == "&nbsp;") ? "" : $this->look_centro; 
         //----- lookup - id_articulo
         $this->look_id_articulo = $this->id_articulo; 
         $this->Lookup->lookup_id_articulo($this->look_id_articulo, $this->id_articulo) ; 
         $this->look_id_articulo = ($this->look_id_articulo == "&nbsp;") ? "" : $this->look_id_articulo; 
         //----- lookup - magnitud
         $this->look_magnitud = $this->magnitud; 
         $this->Lookup->lookup_magnitud($this->look_magnitud, $this->magnitud) ; 
         $this->look_magnitud = ($this->look_magnitud == "&nbsp;") ? "" : $this->look_magnitud; 
         $this->sc_proc_grid = true; 
         $_SESSION['scriptcase']['historial_inv_x_producto']['contr_erro'] = 'on';
 $this->dif =$this->cant_fisica -$this->cant_sistema ;

$this->total_cp =($this->dif *$this->costo_prom );


$_SESSION['scriptcase']['historial_inv_x_producto']['contr_erro'] = 'off'; 
         foreach ($_SESSION['sc_session'][$this->Ini->sc_page]['historial_inv_x_producto']['field_order'] as $Cada_col)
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
      if(isset($_SESSION['sc_session'][$this->Ini->sc_page]['historial_inv_x_producto']['export_sel_columns']['field_order']))
      {
          $_SESSION['sc_session'][$this->Ini->sc_page]['historial_inv_x_producto']['field_order'] = $_SESSION['sc_session'][$this->Ini->sc_page]['historial_inv_x_producto']['export_sel_columns']['field_order'];
          unset($_SESSION['sc_session'][$this->Ini->sc_page]['historial_inv_x_producto']['export_sel_columns']['field_order']);
      }
      if(isset($_SESSION['sc_session'][$this->Ini->sc_page]['historial_inv_x_producto']['export_sel_columns']['usr_cmp_sel']))
      {
          $_SESSION['sc_session'][$this->Ini->sc_page]['historial_inv_x_producto']['usr_cmp_sel'] = $_SESSION['sc_session'][$this->Ini->sc_page]['historial_inv_x_producto']['export_sel_columns']['usr_cmp_sel'];
          unset($_SESSION['sc_session'][$this->Ini->sc_page]['historial_inv_x_producto']['export_sel_columns']['usr_cmp_sel']);
      }
      $rs->Close();
   }
   //----- idmaestro
   function NM_export_idmaestro()
   {
             nmgp_Form_Num_Val($this->idmaestro, $_SESSION['scriptcase']['reg_conf']['grup_num'], $_SESSION['scriptcase']['reg_conf']['dec_num'], "0", "S", "2", "", "N:" . $_SESSION['scriptcase']['reg_conf']['neg_num'] , $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['num_group_digit']) ; 
         $this->idmaestro = NM_charset_to_utf8($this->idmaestro);
         $this->idmaestro = str_replace('<', '&lt;', $this->idmaestro);
         $this->idmaestro = str_replace('>', '&gt;', $this->idmaestro);
         $this->Texto_tag .= "<td>" . $this->idmaestro . "</td>\r\n";
   }
   //----- fec
   function NM_export_fec()
   {
             $conteudo_x =  $this->fec;
             nm_conv_limpa_dado($conteudo_x, "");
             if (is_numeric($conteudo_x) && $conteudo_x > 0) 
             { 
                 $this->nm_data->SetaData($this->fec, "");
                 $this->fec = $this->nm_data->FormataSaida($this->nm_data->FormatRegion("DT", "ddmmaaaa"));
             } 
         $this->fec = NM_charset_to_utf8($this->fec);
         $this->fec = str_replace('<', '&lt;', $this->fec);
         $this->fec = str_replace('>', '&gt;', $this->fec);
         $this->Texto_tag .= "<td>" . $this->fec . "</td>\r\n";
   }
   //----- usu
   function NM_export_usu()
   {
         $this->usu = html_entity_decode($this->usu, ENT_COMPAT, $_SESSION['scriptcase']['charset']);
         $this->usu = strip_tags($this->usu);
         $this->usu = NM_charset_to_utf8($this->usu);
         $this->usu = str_replace('<', '&lt;', $this->usu);
         $this->usu = str_replace('>', '&gt;', $this->usu);
         $this->Texto_tag .= "<td>" . $this->usu . "</td>\r\n";
   }
   //----- centro
   function NM_export_centro()
   {
         $this->look_centro = html_entity_decode($this->look_centro, ENT_COMPAT, $_SESSION['scriptcase']['charset']);
         $this->look_centro = strip_tags($this->look_centro);
         $this->look_centro = NM_charset_to_utf8($this->look_centro);
         $this->look_centro = str_replace('<', '&lt;', $this->look_centro);
         $this->look_centro = str_replace('>', '&gt;', $this->look_centro);
         $this->Texto_tag .= "<td>" . $this->look_centro . "</td>\r\n";
   }
   //----- id_articulo
   function NM_export_id_articulo()
   {
         nmgp_Form_Num_Val($this->look_id_articulo, $_SESSION['scriptcase']['reg_conf']['grup_num'], $_SESSION['scriptcase']['reg_conf']['dec_num'], "0", "S", "2", "", "N:" . $_SESSION['scriptcase']['reg_conf']['neg_num'] , $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['num_group_digit']) ; 
         $this->look_id_articulo = NM_charset_to_utf8($this->look_id_articulo);
         $this->look_id_articulo = str_replace('<', '&lt;', $this->look_id_articulo);
         $this->look_id_articulo = str_replace('>', '&gt;', $this->look_id_articulo);
         $this->Texto_tag .= "<td>" . $this->look_id_articulo . "</td>\r\n";
   }
   //----- magnitud
   function NM_export_magnitud()
   {
         nmgp_Form_Num_Val($this->look_magnitud, $_SESSION['scriptcase']['reg_conf']['grup_num'], $_SESSION['scriptcase']['reg_conf']['dec_num'], "0", "S", "2", "", "N:" . $_SESSION['scriptcase']['reg_conf']['neg_num'] , $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['num_group_digit']) ; 
         $this->look_magnitud = NM_charset_to_utf8($this->look_magnitud);
         $this->look_magnitud = str_replace('<', '&lt;', $this->look_magnitud);
         $this->look_magnitud = str_replace('>', '&gt;', $this->look_magnitud);
         $this->Texto_tag .= "<td>" . $this->look_magnitud . "</td>\r\n";
   }
   //----- costo_prom
   function NM_export_costo_prom()
   {
             nmgp_Form_Num_Val($this->costo_prom, $_SESSION['scriptcase']['reg_conf']['grup_val'], $_SESSION['scriptcase']['reg_conf']['dec_val'], "2", "S", "2", "", "V:" . $_SESSION['scriptcase']['reg_conf']['monet_f_pos'] . ":" . $_SESSION['scriptcase']['reg_conf']['monet_f_neg'], $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['unid_mont_group_digit']) ; 
         $this->costo_prom = NM_charset_to_utf8($this->costo_prom);
         $this->costo_prom = str_replace('<', '&lt;', $this->costo_prom);
         $this->costo_prom = str_replace('>', '&gt;', $this->costo_prom);
         $this->Texto_tag .= "<td>" . $this->costo_prom . "</td>\r\n";
   }
   //----- cant_sistema
   function NM_export_cant_sistema()
   {
             nmgp_Form_Num_Val($this->cant_sistema, $_SESSION['scriptcase']['reg_conf']['grup_num'], $_SESSION['scriptcase']['reg_conf']['dec_num'], "2", "S", "2", "", "N:" . $_SESSION['scriptcase']['reg_conf']['neg_num'], $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['num_group_digit']) ; 
         $this->cant_sistema = NM_charset_to_utf8($this->cant_sistema);
         $this->cant_sistema = str_replace('<', '&lt;', $this->cant_sistema);
         $this->cant_sistema = str_replace('>', '&gt;', $this->cant_sistema);
         $this->Texto_tag .= "<td>" . $this->cant_sistema . "</td>\r\n";
   }
   //----- cant_fisica
   function NM_export_cant_fisica()
   {
             nmgp_Form_Num_Val($this->cant_fisica, $_SESSION['scriptcase']['reg_conf']['grup_num'], $_SESSION['scriptcase']['reg_conf']['dec_num'], "2", "S", "2", "", "N:" . $_SESSION['scriptcase']['reg_conf']['neg_num'], $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['num_group_digit']) ; 
         $this->cant_fisica = NM_charset_to_utf8($this->cant_fisica);
         $this->cant_fisica = str_replace('<', '&lt;', $this->cant_fisica);
         $this->cant_fisica = str_replace('>', '&gt;', $this->cant_fisica);
         $this->Texto_tag .= "<td>" . $this->cant_fisica . "</td>\r\n";
   }
   //----- dif
   function NM_export_dif()
   {
             nmgp_Form_Num_Val($this->dif, $_SESSION['scriptcase']['reg_conf']['grup_num'], $_SESSION['scriptcase']['reg_conf']['dec_num'], "2", "S", "", "", "N:" . $_SESSION['scriptcase']['reg_conf']['neg_num'], $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['num_group_digit']) ; 
         $this->dif = NM_charset_to_utf8($this->dif);
         $this->dif = str_replace('<', '&lt;', $this->dif);
         $this->dif = str_replace('>', '&gt;', $this->dif);
         $this->Texto_tag .= "<td>" . $this->dif . "</td>\r\n";
   }
   //----- total_cp
   function NM_export_total_cp()
   {
             nmgp_Form_Num_Val($this->total_cp, $_SESSION['scriptcase']['reg_conf']['grup_val'], $_SESSION['scriptcase']['reg_conf']['dec_val'], "2", "S", "1", $_SESSION['scriptcase']['reg_conf']['monet_simb'], "V:" . $_SESSION['scriptcase']['reg_conf']['monet_f_pos'] . ":" . $_SESSION['scriptcase']['reg_conf']['monet_f_neg'], $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['unid_mont_group_digit']) ; 
         $this->total_cp = NM_charset_to_utf8($this->total_cp);
         $this->total_cp = str_replace('<', '&lt;', $this->total_cp);
         $this->total_cp = str_replace('>', '&gt;', $this->total_cp);
         $this->Texto_tag .= "<td>" . $this->total_cp . "</td>\r\n";
   }
   //----- id
   function NM_export_id()
   {
             nmgp_Form_Num_Val($this->id, $_SESSION['scriptcase']['reg_conf']['grup_num'], $_SESSION['scriptcase']['reg_conf']['dec_num'], "0", "S", "2", "", "N:" . $_SESSION['scriptcase']['reg_conf']['neg_num'] , $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['num_group_digit']) ; 
         $this->id = NM_charset_to_utf8($this->id);
         $this->id = str_replace('<', '&lt;', $this->id);
         $this->id = str_replace('>', '&gt;', $this->id);
         $this->Texto_tag .= "<td>" . $this->id . "</td>\r\n";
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
      unset($_SESSION['sc_session'][$this->Ini->sc_page]['historial_inv_x_producto']['rtf_file']);
      if (is_file($this->Ini->root . $this->Ini->path_imag_temp . "/" . $this->Arquivo))
      {
          $_SESSION['sc_session'][$this->Ini->sc_page]['historial_inv_x_producto']['rtf_file'] = $this->Ini->root . $this->Ini->path_imag_temp . "/" . $this->Arquivo;
      }
      $path_doc_md5 = md5($this->Ini->path_imag_temp . "/" . $this->Arquivo);
      $_SESSION['sc_session'][$this->Ini->sc_page]['historial_inv_x_producto'][$path_doc_md5][0] = $this->Ini->path_imag_temp . "/" . $this->Arquivo;
      $_SESSION['sc_session'][$this->Ini->sc_page]['historial_inv_x_producto'][$path_doc_md5][1] = $this->Tit_doc;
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
      unset($_SESSION['sc_session'][$this->Ini->sc_page]['historial_inv_x_producto']['rtf_file']);
      if (is_file($this->Ini->root . $this->Ini->path_imag_temp . "/" . $this->Arquivo))
      {
          $_SESSION['sc_session'][$this->Ini->sc_page]['historial_inv_x_producto']['rtf_file'] = $this->Ini->root . $this->Ini->path_imag_temp . "/" . $this->Arquivo;
      }
      $path_doc_md5 = md5($this->Ini->path_imag_temp . "/" . $this->Arquivo);
      $_SESSION['sc_session'][$this->Ini->sc_page]['historial_inv_x_producto'][$path_doc_md5][0] = $this->Ini->path_imag_temp . "/" . $this->Arquivo;
      $_SESSION['sc_session'][$this->Ini->sc_page]['historial_inv_x_producto'][$path_doc_md5][1] = $this->Tit_doc;
?>
<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN"
            "http://www.w3.org/TR/1999/REC-html401-19991224/loose.dtd">
<HTML<?php echo $_SESSION['scriptcase']['reg_conf']['html_dir'] ?>>
<HEAD>
 <TITLE>HISTORIAL DE INVENTARIO X PRODUCTO :: RTF</TITLE>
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
<form name="Fdown" method="get" action="historial_inv_x_producto_download.php" target="_blank" style="display: none"> 
<input type="hidden" name="script_case_init" value="<?php echo NM_encode_input($this->Ini->sc_page); ?>"> 
<input type="hidden" name="nm_tit_doc" value="historial_inv_x_producto"> 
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
