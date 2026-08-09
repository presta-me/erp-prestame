<?php

class grid_factura_detalle_pago_1_rtf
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
          $this->monta_html();
      }
   }

   //----- 
   function inicializa_vars()
   {
      global $nm_lang;
      $dir_raiz          = strrpos($_SERVER['PHP_SELF'],"/") ;  
      $dir_raiz          = substr($_SERVER['PHP_SELF'], 0, $dir_raiz + 1) ;  
      $this->nm_location = $this->Ini->sc_protocolo . $this->Ini->server . $dir_raiz; 
      $this->Arquivo    = "sc_rtf";
      $this->Arquivo   .= "_" . date("YmdHis") . "_" . rand(0, 1000);
      $this->Arquivo   .= "_grid_factura_detalle_pago_1";
      $this->Arquivo   .= ".rtf";
      $this->Tit_doc    = "grid_factura_detalle_pago_1.rtf";
   }

   //----- 
   function gera_texto_tag()
   {
     global $nm_lang;
      global $nm_nada, $nm_lang;

      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->sc_proc_grid = false; 
      $nm_raiz_img  = ""; 
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['grid_factura_detalle_pago_1']['rtf_name']))
      {
          $this->Arquivo = $_SESSION['sc_session'][$this->Ini->sc_page]['grid_factura_detalle_pago_1']['rtf_name'];
          $this->Tit_doc = $_SESSION['sc_session'][$this->Ini->sc_page]['grid_factura_detalle_pago_1']['rtf_name'];
          unset($_SESSION['sc_session'][$this->Ini->sc_page]['grid_factura_detalle_pago_1']['rtf_name']);
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf']['grid_factura_detalle_pago_1']['field_display']) && !empty($_SESSION['scriptcase']['sc_apl_conf']['grid_factura_detalle_pago_1']['field_display']))
      {
          foreach ($_SESSION['scriptcase']['sc_apl_conf']['grid_factura_detalle_pago_1']['field_display'] as $NM_cada_field => $NM_cada_opc)
          {
              $this->NM_cmp_hidden[$NM_cada_field] = $NM_cada_opc;
          }
      }
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['grid_factura_detalle_pago_1']['usr_cmp_sel']) && !empty($_SESSION['sc_session'][$this->Ini->sc_page]['grid_factura_detalle_pago_1']['usr_cmp_sel']))
      {
          foreach ($_SESSION['sc_session'][$this->Ini->sc_page]['grid_factura_detalle_pago_1']['usr_cmp_sel'] as $NM_cada_field => $NM_cada_opc)
          {
              $this->NM_cmp_hidden[$NM_cada_field] = $NM_cada_opc;
          }
      }
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['grid_factura_detalle_pago_1']['php_cmp_sel']) && !empty($_SESSION['sc_session'][$this->Ini->sc_page]['grid_factura_detalle_pago_1']['php_cmp_sel']))
      {
          foreach ($_SESSION['sc_session'][$this->Ini->sc_page]['grid_factura_detalle_pago_1']['php_cmp_sel'] as $NM_cada_field => $NM_cada_opc)
          {
              $this->NM_cmp_hidden[$NM_cada_field] = $NM_cada_opc;
          }
      }
      $this->arr_export = array('label' => array(), 'lines' => array());
      $this->arr_span   = array();
      $this->count_span = 0;

      $this->Texto_tag .= "<table>\r\n";
      $this->Texto_tag .= "<tr>\r\n";
      foreach ($_SESSION['sc_session'][$this->Ini->sc_page]['grid_factura_detalle_pago_1']['field_order'] as $Cada_col)
      { 
          $SC_Label = (isset($this->New_label['cod_factura'])) ? $this->New_label['cod_factura'] : "Factura N°"; 
          if ($Cada_col == "cod_factura" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              if (!NM_is_utf8($SC_Label))
              {
                  $SC_Label = sc_convert_encoding($SC_Label, "UTF-8", $_SESSION['scriptcase']['charset']);
              }
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['fecha_factura'])) ? $this->New_label['fecha_factura'] : "Fecha factura"; 
          if ($Cada_col == "fecha_factura" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              if (!NM_is_utf8($SC_Label))
              {
                  $SC_Label = sc_convert_encoding($SC_Label, "UTF-8", $_SESSION['scriptcase']['charset']);
              }
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['monto'])) ? $this->New_label['monto'] : "Valor"; 
          if ($Cada_col == "monto" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              if (!NM_is_utf8($SC_Label))
              {
                  $SC_Label = sc_convert_encoding($SC_Label, "UTF-8", $_SESSION['scriptcase']['charset']);
              }
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['id_detalle'])) ? $this->New_label['id_detalle'] : "Id Detalle"; 
          if ($Cada_col == "id_detalle" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              if (!NM_is_utf8($SC_Label))
              {
                  $SC_Label = sc_convert_encoding($SC_Label, "UTF-8", $_SESSION['scriptcase']['charset']);
              }
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['id_factura'])) ? $this->New_label['id_factura'] : "Id Factura"; 
          if ($Cada_col == "id_factura" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              if (!NM_is_utf8($SC_Label))
              {
                  $SC_Label = sc_convert_encoding($SC_Label, "UTF-8", $_SESSION['scriptcase']['charset']);
              }
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['medio_pago'])) ? $this->New_label['medio_pago'] : "Medio Pago"; 
          if ($Cada_col == "medio_pago" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              if (!NM_is_utf8($SC_Label))
              {
                  $SC_Label = sc_convert_encoding($SC_Label, "UTF-8", $_SESSION['scriptcase']['charset']);
              }
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['medio_pago_operador'])) ? $this->New_label['medio_pago_operador'] : "Medio Pago Operador"; 
          if ($Cada_col == "medio_pago_operador" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              if (!NM_is_utf8($SC_Label))
              {
                  $SC_Label = sc_convert_encoding($SC_Label, "UTF-8", $_SESSION['scriptcase']['charset']);
              }
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['numero_tarjeta'])) ? $this->New_label['numero_tarjeta'] : "Numero Tarjeta"; 
          if ($Cada_col == "numero_tarjeta" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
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
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['grid_factura_detalle_pago_1']['campos_busca']) && !empty($_SESSION['sc_session'][$this->Ini->sc_page]['grid_factura_detalle_pago_1']['campos_busca']))
      { 
          $Busca_temp = $_SESSION['sc_session'][$this->Ini->sc_page]['grid_factura_detalle_pago_1']['campos_busca'];
          if ($_SESSION['scriptcase']['charset'] != "UTF-8")
          {
              $Busca_temp = NM_conv_charset($Busca_temp, $_SESSION['scriptcase']['charset'], "UTF-8");
          }
          $this->id_detalle = $Busca_temp['id_detalle']; 
          $tmp_pos = strpos($this->id_detalle, "##@@");
          if ($tmp_pos !== false && !is_array($this->id_detalle))
          {
              $this->id_detalle = substr($this->id_detalle, 0, $tmp_pos);
          }
          $this->id_factura = $Busca_temp['id_factura']; 
          $tmp_pos = strpos($this->id_factura, "##@@");
          if ($tmp_pos !== false && !is_array($this->id_factura))
          {
              $this->id_factura = substr($this->id_factura, 0, $tmp_pos);
          }
          $this->medio_pago = $Busca_temp['medio_pago']; 
          $tmp_pos = strpos($this->medio_pago, "##@@");
          if ($tmp_pos !== false && !is_array($this->medio_pago))
          {
              $this->medio_pago = substr($this->medio_pago, 0, $tmp_pos);
          }
          $this->monto = $Busca_temp['monto']; 
          $tmp_pos = strpos($this->monto, "##@@");
          if ($tmp_pos !== false && !is_array($this->monto))
          {
              $this->monto = substr($this->monto, 0, $tmp_pos);
          }
      } 
      $this->nm_field_dinamico = array();
      $this->nm_order_dinamico = array();
      $this->sc_where_orig   = $_SESSION['sc_session'][$this->Ini->sc_page]['grid_factura_detalle_pago_1']['where_orig'];
      $this->sc_where_atual  = $_SESSION['sc_session'][$this->Ini->sc_page]['grid_factura_detalle_pago_1']['where_pesq'];
      $this->sc_where_filtro = $_SESSION['sc_session'][$this->Ini->sc_page]['grid_factura_detalle_pago_1']['where_pesq_filtro'];
      if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_sybase))
      { 
          $nmgp_select = "SELECT cod_factura, str_replace (convert(char(10),fecha_factura,102), '.', '-') + ' ' + convert(char(8),fecha_factura,20), monto, id_detalle, id_factura, medio_pago, medio_pago_operador, numero_tarjeta from (SELECT     id_detalle,     id_factura,     medio_pago,     monto,     medio_pago_operador,     numero_tarjeta,     operador_name,     (SELECT fecha_fact FROM factura_caja WHERE id_t=id_factura) as fecha_factura,     (SELECT doc_factura FROM factura_caja WHERE id_t=id_factura) as cod_factura FROM     factura_detalle_pago WHERE     operador_name = '" . $_SESSION['serial_nota'] . "') nm_sel_esp"; 
      } 
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mysql))
      { 
          $nmgp_select = "SELECT cod_factura, fecha_factura, monto, id_detalle, id_factura, medio_pago, medio_pago_operador, numero_tarjeta from (SELECT     id_detalle,     id_factura,     medio_pago,     monto,     medio_pago_operador,     numero_tarjeta,     operador_name,     (SELECT fecha_fact FROM factura_caja WHERE id_t=id_factura) as fecha_factura,     (SELECT doc_factura FROM factura_caja WHERE id_t=id_factura) as cod_factura FROM     factura_detalle_pago WHERE     operador_name = '" . $_SESSION['serial_nota'] . "') nm_sel_esp"; 
      } 
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
      { 
          $nmgp_select = "SELECT cod_factura, convert(char(23),fecha_factura,121), monto, id_detalle, id_factura, medio_pago, medio_pago_operador, numero_tarjeta from (SELECT     id_detalle,     id_factura,     medio_pago,     monto,     medio_pago_operador,     numero_tarjeta,     operador_name,     (SELECT fecha_fact FROM factura_caja WHERE id_t=id_factura) as fecha_factura,     (SELECT doc_factura FROM factura_caja WHERE id_t=id_factura) as cod_factura FROM     factura_detalle_pago WHERE     operador_name = '" . $_SESSION['serial_nota'] . "') nm_sel_esp"; 
      } 
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_oracle))
      { 
          $nmgp_select = "SELECT cod_factura, fecha_factura, monto, id_detalle, id_factura, medio_pago, medio_pago_operador, numero_tarjeta from (SELECT     id_detalle,     id_factura,     medio_pago,     monto,     medio_pago_operador,     numero_tarjeta,     operador_name,     (SELECT fecha_fact FROM factura_caja WHERE id_t=id_factura) as fecha_factura,     (SELECT doc_factura FROM factura_caja WHERE id_t=id_factura) as cod_factura FROM     factura_detalle_pago WHERE     operador_name = '" . $_SESSION['serial_nota'] . "') nm_sel_esp"; 
       } 
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_informix))
      { 
          $nmgp_select = "SELECT cod_factura, EXTEND(fecha_factura, YEAR TO FRACTION), monto, id_detalle, id_factura, medio_pago, medio_pago_operador, numero_tarjeta from (SELECT     id_detalle,     id_factura,     medio_pago,     monto,     medio_pago_operador,     numero_tarjeta,     operador_name,     (SELECT fecha_fact FROM factura_caja WHERE id_t=id_factura) as fecha_factura,     (SELECT doc_factura FROM factura_caja WHERE id_t=id_factura) as cod_factura FROM     factura_detalle_pago WHERE     operador_name = '" . $_SESSION['serial_nota'] . "') nm_sel_esp"; 
       } 
      else 
      { 
          $nmgp_select = "SELECT cod_factura, fecha_factura, monto, id_detalle, id_factura, medio_pago, medio_pago_operador, numero_tarjeta from (SELECT     id_detalle,     id_factura,     medio_pago,     monto,     medio_pago_operador,     numero_tarjeta,     operador_name,     (SELECT fecha_fact FROM factura_caja WHERE id_t=id_factura) as fecha_factura,     (SELECT doc_factura FROM factura_caja WHERE id_t=id_factura) as cod_factura FROM     factura_detalle_pago WHERE     operador_name = '" . $_SESSION['serial_nota'] . "') nm_sel_esp"; 
      } 
      $nmgp_select .= " " . $_SESSION['sc_session'][$this->Ini->sc_page]['grid_factura_detalle_pago_1']['where_pesq'];
      $nmgp_order_by = $_SESSION['sc_session'][$this->Ini->sc_page]['grid_factura_detalle_pago_1']['order_grid'];
      $nmgp_select .= $nmgp_order_by; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nmgp_select;
      $rs = $this->Db->Execute($nmgp_select);
      if ($rs === false && !$rs->EOF && $GLOBALS["NM_ERRO_IBASE"] != 1)
      {
         $this->Erro->mensagem(__FILE__, __LINE__, "banco", $this->Ini->Nm_lang['lang_errm_dber'], $this->Db->ErrorMsg());
         exit;
      }
      $this->SC_seq_register = 0;
      while (!$rs->EOF)
      {
         $this->SC_seq_register++;
         $this->Texto_tag .= "<tr>\r\n";
         $this->cod_factura = $rs->fields[0] ;  
         $this->fecha_factura = $rs->fields[1] ;  
         $this->monto = $rs->fields[2] ;  
         $this->monto =  str_replace(",", ".", $this->monto);
         $this->monto = (string)$this->monto;
         $this->id_detalle = $rs->fields[3] ;  
         $this->id_detalle = (string)$this->id_detalle;
         $this->id_factura = $rs->fields[4] ;  
         $this->id_factura = (string)$this->id_factura;
         $this->medio_pago = $rs->fields[5] ;  
         $this->medio_pago = (string)$this->medio_pago;
         $this->medio_pago_operador = $rs->fields[6] ;  
         $this->medio_pago_operador = (string)$this->medio_pago_operador;
         $this->numero_tarjeta = $rs->fields[7] ;  
         $this->sc_proc_grid = true; 
         foreach ($_SESSION['sc_session'][$this->Ini->sc_page]['grid_factura_detalle_pago_1']['field_order'] as $Cada_col)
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
      $rs->Close();
   }
   //----- cod_factura
   function NM_export_cod_factura()
   {
         $this->cod_factura = html_entity_decode($this->cod_factura, ENT_COMPAT, $_SESSION['scriptcase']['charset']);
         $this->cod_factura = strip_tags($this->cod_factura);
         if (!NM_is_utf8($this->cod_factura))
         {
             $this->cod_factura = sc_convert_encoding($this->cod_factura, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
         $this->cod_factura = str_replace('<', '&lt;', $this->cod_factura);
         $this->cod_factura = str_replace('>', '&gt;', $this->cod_factura);
         $this->Texto_tag .= "<td>" . $this->cod_factura . "</td>\r\n";
   }
   //----- fecha_factura
   function NM_export_fecha_factura()
   {
         if (substr($this->fecha_factura, 10, 1) == "-") 
         { 
             $this->fecha_factura = substr($this->fecha_factura, 0, 10) . " " . substr($this->fecha_factura, 11);
         } 
         if (substr($this->fecha_factura, 13, 1) == ".") 
         { 
            $this->fecha_factura = substr($this->fecha_factura, 0, 13) . ":" . substr($this->fecha_factura, 14, 2) . ":" . substr($this->fecha_factura, 17);
         } 
         $conteudo_x =  $this->fecha_factura;
         nm_conv_limpa_dado($conteudo_x, "YYYY-MM-DD HH:II:SS");
         if (is_numeric($conteudo_x) && strlen($conteudo_x) > 0) 
         { 
             $this->nm_data->SetaData($this->fecha_factura, "YYYY-MM-DD HH:II:SS  ");
             $this->fecha_factura = $this->nm_data->FormataSaida($this->nm_data->FormatRegion("DH", "ddmmaaaa;hhiiss"));
         } 
         if (!NM_is_utf8($this->fecha_factura))
         {
             $this->fecha_factura = sc_convert_encoding($this->fecha_factura, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
         $this->fecha_factura = str_replace('<', '&lt;', $this->fecha_factura);
         $this->fecha_factura = str_replace('>', '&gt;', $this->fecha_factura);
         $this->Texto_tag .= "<td>" . $this->fecha_factura . "</td>\r\n";
   }
   //----- monto
   function NM_export_monto()
   {
         nmgp_Form_Num_Val($this->monto, $_SESSION['scriptcase']['reg_conf']['grup_val'], $_SESSION['scriptcase']['reg_conf']['dec_val'], "0", "S", "2", $_SESSION['scriptcase']['reg_conf']['monet_simb'], "V:" . $_SESSION['scriptcase']['reg_conf']['monet_f_pos'] . ":" . $_SESSION['scriptcase']['reg_conf']['monet_f_neg'], $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['unid_mont_group_digit']) ; 
         if (!NM_is_utf8($this->monto))
         {
             $this->monto = sc_convert_encoding($this->monto, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
         $this->monto = str_replace('<', '&lt;', $this->monto);
         $this->monto = str_replace('>', '&gt;', $this->monto);
         $this->Texto_tag .= "<td>" . $this->monto . "</td>\r\n";
   }
   //----- id_detalle
   function NM_export_id_detalle()
   {
         nmgp_Form_Num_Val($this->id_detalle, $_SESSION['scriptcase']['reg_conf']['grup_num'], $_SESSION['scriptcase']['reg_conf']['dec_num'], "0", "S", "2", "", "N:" . $_SESSION['scriptcase']['reg_conf']['neg_num'] , $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['num_group_digit']) ; 
         if (!NM_is_utf8($this->id_detalle))
         {
             $this->id_detalle = sc_convert_encoding($this->id_detalle, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
         $this->id_detalle = str_replace('<', '&lt;', $this->id_detalle);
         $this->id_detalle = str_replace('>', '&gt;', $this->id_detalle);
         $this->Texto_tag .= "<td>" . $this->id_detalle . "</td>\r\n";
   }
   //----- id_factura
   function NM_export_id_factura()
   {
         nmgp_Form_Num_Val($this->id_factura, $_SESSION['scriptcase']['reg_conf']['grup_num'], $_SESSION['scriptcase']['reg_conf']['dec_num'], "0", "S", "2", "", "N:" . $_SESSION['scriptcase']['reg_conf']['neg_num'] , $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['num_group_digit']) ; 
         if (!NM_is_utf8($this->id_factura))
         {
             $this->id_factura = sc_convert_encoding($this->id_factura, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
         $this->id_factura = str_replace('<', '&lt;', $this->id_factura);
         $this->id_factura = str_replace('>', '&gt;', $this->id_factura);
         $this->Texto_tag .= "<td>" . $this->id_factura . "</td>\r\n";
   }
   //----- medio_pago
   function NM_export_medio_pago()
   {
         nmgp_Form_Num_Val($this->medio_pago, $_SESSION['scriptcase']['reg_conf']['grup_num'], $_SESSION['scriptcase']['reg_conf']['dec_num'], "0", "S", "2", "", "N:" . $_SESSION['scriptcase']['reg_conf']['neg_num'] , $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['num_group_digit']) ; 
         if (!NM_is_utf8($this->medio_pago))
         {
             $this->medio_pago = sc_convert_encoding($this->medio_pago, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
         $this->medio_pago = str_replace('<', '&lt;', $this->medio_pago);
         $this->medio_pago = str_replace('>', '&gt;', $this->medio_pago);
         $this->Texto_tag .= "<td>" . $this->medio_pago . "</td>\r\n";
   }
   //----- medio_pago_operador
   function NM_export_medio_pago_operador()
   {
         nmgp_Form_Num_Val($this->medio_pago_operador, $_SESSION['scriptcase']['reg_conf']['grup_num'], $_SESSION['scriptcase']['reg_conf']['dec_num'], "0", "S", "2", "", "N:" . $_SESSION['scriptcase']['reg_conf']['neg_num'] , $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['num_group_digit']) ; 
         if (!NM_is_utf8($this->medio_pago_operador))
         {
             $this->medio_pago_operador = sc_convert_encoding($this->medio_pago_operador, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
         $this->medio_pago_operador = str_replace('<', '&lt;', $this->medio_pago_operador);
         $this->medio_pago_operador = str_replace('>', '&gt;', $this->medio_pago_operador);
         $this->Texto_tag .= "<td>" . $this->medio_pago_operador . "</td>\r\n";
   }
   //----- numero_tarjeta
   function NM_export_numero_tarjeta()
   {
         $this->numero_tarjeta = html_entity_decode($this->numero_tarjeta, ENT_COMPAT, $_SESSION['scriptcase']['charset']);
         $this->numero_tarjeta = strip_tags($this->numero_tarjeta);
         if (!NM_is_utf8($this->numero_tarjeta))
         {
             $this->numero_tarjeta = sc_convert_encoding($this->numero_tarjeta, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
         $this->numero_tarjeta = str_replace('<', '&lt;', $this->numero_tarjeta);
         $this->numero_tarjeta = str_replace('>', '&gt;', $this->numero_tarjeta);
         $this->Texto_tag .= "<td>" . $this->numero_tarjeta . "</td>\r\n";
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
   //---- 
   function monta_html()
   {
      global $nm_url_saida, $nm_lang;
      include($this->Ini->path_btn . $this->Ini->Str_btn_grid);
      unset($_SESSION['sc_session'][$this->Ini->sc_page]['grid_factura_detalle_pago_1']['rtf_file']);
      if (is_file($this->Ini->root . $this->Ini->path_imag_temp . "/" . $this->Arquivo))
      {
          $_SESSION['sc_session'][$this->Ini->sc_page]['grid_factura_detalle_pago_1']['rtf_file'] = $this->Ini->root . $this->Ini->path_imag_temp . "/" . $this->Arquivo;
      }
      $path_doc_md5 = md5($this->Ini->path_imag_temp . "/" . $this->Arquivo);
      $_SESSION['sc_session'][$this->Ini->sc_page]['grid_factura_detalle_pago_1'][$path_doc_md5][0] = $this->Ini->path_imag_temp . "/" . $this->Arquivo;
      $_SESSION['sc_session'][$this->Ini->sc_page]['grid_factura_detalle_pago_1'][$path_doc_md5][1] = $this->Tit_doc;
?>
<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN"
            "http://www.w3.org/TR/1999/REC-html401-19991224/loose.dtd">
<HTML<?php echo $_SESSION['scriptcase']['reg_conf']['html_dir'] ?>>
<HEAD>
 <TITLE><?php echo $this->Ini->Nm_lang['lang_othr_grid_titl'] ?> - factura_detalle_pago :: RTF</TITLE>
 <META http-equiv="Content-Type" content="text/html; charset=<?php echo $_SESSION['scriptcase']['charset_html'] ?>" />
<?php
if ($_SESSION['scriptcase']['proc_mobile'])
{
?>
  <meta name="viewport" content="width=device-width; initial-scale=1.0; maximum-scale=1.0; user-scalable=0;" />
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
     <?php echo nmButtonOutput($this->arr_buttons, "bexportview", "document.Fview.submit()", "document.Fview.submit()", "idBtnView", "", "", "", "", "", "", $this->Ini->path_botoes, "", "", "", "", "", "only_text", "text_right", "", "", "", "", "", "");
 ?>
     <?php echo nmButtonOutput($this->arr_buttons, "bdownload", "document.Fdown.submit()", "document.Fdown.submit()", "idBtnDown", "", "", "", "", "", "", $this->Ini->path_botoes, "", "", "", "", "", "only_text", "text_right", "", "", "", "", "", "");
 ?>
     <?php echo nmButtonOutput($this->arr_buttons, "bvoltar", "document.F0.submit()", "document.F0.submit()", "idBtnBack", "", "", "", "", "", "", $this->Ini->path_botoes, "", "", "", "", "", "only_text", "text_right", "", "", "", "", "", "");
 ?>
    </td></tr></table>
   </td>
  </tr>
 </table>
</td></tr></table>
<form name="Fview" method="get" action="<?php echo $this->Ini->path_imag_temp . "/" . $this->Arquivo ?>" target="_blank" style="display: none"> 
</form>
<form name="Fdown" method="get" action="grid_factura_detalle_pago_1_download.php" target="_blank" style="display: none"> 
<input type="hidden" name="script_case_init" value="<?php echo NM_encode_input($this->Ini->sc_page); ?>"> 
<input type="hidden" name="nm_tit_doc" value="grid_factura_detalle_pago_1"> 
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
