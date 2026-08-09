<?php

class grid_inconsistencias_faltantes_rtf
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
      $this->Arquivo   .= "_grid_inconsistencias_faltantes";
      $this->Arquivo   .= ".rtf";
      $this->Tit_doc    = "grid_inconsistencias_faltantes.rtf";
   }

   //----- 
   function gera_texto_tag()
   {
     global $nm_lang;
      global $nm_nada, $nm_lang;

      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->sc_proc_grid = false; 
      $nm_raiz_img  = ""; 
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['grid_inconsistencias_faltantes']['rtf_name']))
      {
          $this->Arquivo = $_SESSION['sc_session'][$this->Ini->sc_page]['grid_inconsistencias_faltantes']['rtf_name'];
          $this->Tit_doc = $_SESSION['sc_session'][$this->Ini->sc_page]['grid_inconsistencias_faltantes']['rtf_name'];
          unset($_SESSION['sc_session'][$this->Ini->sc_page]['grid_inconsistencias_faltantes']['rtf_name']);
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf']['grid_inconsistencias_faltantes']['field_display']) && !empty($_SESSION['scriptcase']['sc_apl_conf']['grid_inconsistencias_faltantes']['field_display']))
      {
          foreach ($_SESSION['scriptcase']['sc_apl_conf']['grid_inconsistencias_faltantes']['field_display'] as $NM_cada_field => $NM_cada_opc)
          {
              $this->NM_cmp_hidden[$NM_cada_field] = $NM_cada_opc;
          }
      }
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['grid_inconsistencias_faltantes']['usr_cmp_sel']) && !empty($_SESSION['sc_session'][$this->Ini->sc_page]['grid_inconsistencias_faltantes']['usr_cmp_sel']))
      {
          foreach ($_SESSION['sc_session'][$this->Ini->sc_page]['grid_inconsistencias_faltantes']['usr_cmp_sel'] as $NM_cada_field => $NM_cada_opc)
          {
              $this->NM_cmp_hidden[$NM_cada_field] = $NM_cada_opc;
          }
      }
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['grid_inconsistencias_faltantes']['php_cmp_sel']) && !empty($_SESSION['sc_session'][$this->Ini->sc_page]['grid_inconsistencias_faltantes']['php_cmp_sel']))
      {
          foreach ($_SESSION['sc_session'][$this->Ini->sc_page]['grid_inconsistencias_faltantes']['php_cmp_sel'] as $NM_cada_field => $NM_cada_opc)
          {
              $this->NM_cmp_hidden[$NM_cada_field] = $NM_cada_opc;
          }
      }
      $this->arr_export = array('label' => array(), 'lines' => array());
      $this->arr_span   = array();
      $this->count_span = 0;

      $this->Texto_tag .= "<table>\r\n";
      $this->Texto_tag .= "<tr>\r\n";
      foreach ($_SESSION['sc_session'][$this->Ini->sc_page]['grid_inconsistencias_faltantes']['field_order'] as $Cada_col)
      { 
          $SC_Label = (isset($this->New_label['a_id_incons'])) ? $this->New_label['a_id_incons'] : "Id"; 
          if ($Cada_col == "a_id_incons" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              if (!NM_is_utf8($SC_Label))
              {
                  $SC_Label = sc_convert_encoding($SC_Label, "UTF-8", $_SESSION['scriptcase']['charset']);
              }
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['a_sede'])) ? $this->New_label['a_sede'] : "Sede"; 
          if ($Cada_col == "a_sede" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              if (!NM_is_utf8($SC_Label))
              {
                  $SC_Label = sc_convert_encoding($SC_Label, "UTF-8", $_SESSION['scriptcase']['charset']);
              }
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['a_documento'])) ? $this->New_label['a_documento'] : "Causacion"; 
          if ($Cada_col == "a_documento" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              if (!NM_is_utf8($SC_Label))
              {
                  $SC_Label = sc_convert_encoding($SC_Label, "UTF-8", $_SESSION['scriptcase']['charset']);
              }
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['a_fecha_cau'])) ? $this->New_label['a_fecha_cau'] : "Fecha Cau"; 
          if ($Cada_col == "a_fecha_cau" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              if (!NM_is_utf8($SC_Label))
              {
                  $SC_Label = sc_convert_encoding($SC_Label, "UTF-8", $_SESSION['scriptcase']['charset']);
              }
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['a_proveedor'])) ? $this->New_label['a_proveedor'] : "Proveedor"; 
          if ($Cada_col == "a_proveedor" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              if (!NM_is_utf8($SC_Label))
              {
                  $SC_Label = sc_convert_encoding($SC_Label, "UTF-8", $_SESSION['scriptcase']['charset']);
              }
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['a_factura'])) ? $this->New_label['a_factura'] : "Factura"; 
          if ($Cada_col == "a_factura" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              if (!NM_is_utf8($SC_Label))
              {
                  $SC_Label = sc_convert_encoding($SC_Label, "UTF-8", $_SESSION['scriptcase']['charset']);
              }
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['a_fecha_reporte'])) ? $this->New_label['a_fecha_reporte'] : "Fecha Reporte"; 
          if ($Cada_col == "a_fecha_reporte" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              if (!NM_is_utf8($SC_Label))
              {
                  $SC_Label = sc_convert_encoding($SC_Label, "UTF-8", $_SESSION['scriptcase']['charset']);
              }
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['a_usuario'])) ? $this->New_label['a_usuario'] : "Usuario"; 
          if ($Cada_col == "a_usuario" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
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
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['grid_inconsistencias_faltantes']['campos_busca']) && !empty($_SESSION['sc_session'][$this->Ini->sc_page]['grid_inconsistencias_faltantes']['campos_busca']))
      { 
          $Busca_temp = $_SESSION['sc_session'][$this->Ini->sc_page]['grid_inconsistencias_faltantes']['campos_busca'];
          if ($_SESSION['scriptcase']['charset'] != "UTF-8")
          {
              $Busca_temp = NM_conv_charset($Busca_temp, $_SESSION['scriptcase']['charset'], "UTF-8");
          }
          $this->a_id_incons = $Busca_temp['a_id_incons']; 
          $tmp_pos = strpos($this->a_id_incons, "##@@");
          if ($tmp_pos !== false && !is_array($this->a_id_incons))
          {
              $this->a_id_incons = substr($this->a_id_incons, 0, $tmp_pos);
          }
      } 
      $this->nm_field_dinamico = array();
      $this->nm_order_dinamico = array();
      $this->sc_where_orig   = $_SESSION['sc_session'][$this->Ini->sc_page]['grid_inconsistencias_faltantes']['where_orig'];
      $this->sc_where_atual  = $_SESSION['sc_session'][$this->Ini->sc_page]['grid_inconsistencias_faltantes']['where_pesq'];
      $this->sc_where_filtro = $_SESSION['sc_session'][$this->Ini->sc_page]['grid_inconsistencias_faltantes']['where_pesq_filtro'];
      if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_sybase))
      { 
          $nmgp_select = "SELECT a.id_incons as a_id_incons, a.sede as a_sede, a.documento as a_documento, a.fecha_cau as a_fecha_cau, a.proveedor as a_proveedor, a.factura as a_factura, a.fecha_reporte as a_fecha_reporte, a.usuario as a_usuario from " . $this->Ini->nm_tabela; 
      } 
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mysql))
      { 
          $nmgp_select = "SELECT a.id_incons as a_id_incons, a.sede as a_sede, a.documento as a_documento, a.fecha_cau as a_fecha_cau, a.proveedor as a_proveedor, a.factura as a_factura, a.fecha_reporte as a_fecha_reporte, a.usuario as a_usuario from " . $this->Ini->nm_tabela; 
      } 
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
      { 
       $nmgp_select = "SELECT a.id_incons as a_id_incons, a.sede as a_sede, a.documento as a_documento, a.fecha_cau as a_fecha_cau, a.proveedor as a_proveedor, a.factura as a_factura, a.fecha_reporte as a_fecha_reporte, a.usuario as a_usuario from " . $this->Ini->nm_tabela; 
      } 
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_oracle))
      { 
          $nmgp_select = "SELECT a.id_incons as a_id_incons, a.sede as a_sede, a.documento as a_documento, a.fecha_cau as a_fecha_cau, a.proveedor as a_proveedor, a.factura as a_factura, a.fecha_reporte as a_fecha_reporte, a.usuario as a_usuario from " . $this->Ini->nm_tabela; 
      } 
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_informix))
      { 
          $nmgp_select = "SELECT a.id_incons as a_id_incons, a.sede as a_sede, a.documento as a_documento, a.fecha_cau as a_fecha_cau, a.proveedor as a_proveedor, a.factura as a_factura, a.fecha_reporte as a_fecha_reporte, a.usuario as a_usuario from " . $this->Ini->nm_tabela; 
      } 
      else 
      { 
          $nmgp_select = "SELECT a.id_incons as a_id_incons, a.sede as a_sede, a.documento as a_documento, a.fecha_cau as a_fecha_cau, a.proveedor as a_proveedor, a.factura as a_factura, a.fecha_reporte as a_fecha_reporte, a.usuario as a_usuario from " . $this->Ini->nm_tabela; 
      } 
      $nmgp_select .= " " . $_SESSION['sc_session'][$this->Ini->sc_page]['grid_inconsistencias_faltantes']['where_pesq'];
      $nmgp_select .= " group by a.id_incons"; 
      $nmgp_order_by = $_SESSION['sc_session'][$this->Ini->sc_page]['grid_inconsistencias_faltantes']['order_grid'];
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
         $this->a_id_incons = $rs->fields[0] ;  
         $this->a_sede = $rs->fields[1] ;  
         $this->a_documento = $rs->fields[2] ;  
         $this->a_fecha_cau = $rs->fields[3] ;  
         $this->a_proveedor = $rs->fields[4] ;  
         $this->a_factura = $rs->fields[5] ;  
         $this->a_fecha_reporte = $rs->fields[6] ;  
         $this->a_usuario = $rs->fields[7] ;  
         $this->Orig_a_id_incons = $this->a_id_incons;
         $this->Orig_a_sede = $this->a_sede;
         $this->Orig_a_documento = $this->a_documento;
         $this->Orig_a_fecha_cau = $this->a_fecha_cau;
         $this->Orig_a_proveedor = $this->a_proveedor;
         $this->Orig_a_factura = $this->a_factura;
         $this->Orig_a_fecha_reporte = $this->a_fecha_reporte;
         $this->Orig_a_usuario = $this->a_usuario;
         //----- lookup - a_sede
         $this->look_a_sede = $this->a_sede; 
         $this->Lookup->lookup_a_sede($this->look_a_sede, $this->a_sede) ; 
         $this->look_a_sede = ($this->look_a_sede == "&nbsp;") ? "" : $this->look_a_sede; 
         //----- lookup - a_proveedor
         $this->look_a_proveedor = $this->a_proveedor; 
         $this->Lookup->lookup_a_proveedor($this->look_a_proveedor, $this->a_proveedor) ; 
         $this->look_a_proveedor = ($this->look_a_proveedor == "&nbsp;") ? "" : $this->look_a_proveedor; 
         $this->sc_proc_grid = true; 
         foreach ($_SESSION['sc_session'][$this->Ini->sc_page]['grid_inconsistencias_faltantes']['field_order'] as $Cada_col)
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
   //----- a_id_incons
   function NM_export_a_id_incons()
   {
         nmgp_Form_Num_Val($this->a_id_incons, $_SESSION['scriptcase']['reg_conf']['grup_num'], $_SESSION['scriptcase']['reg_conf']['dec_num'], "0", "S", "2", "", "N:" . $_SESSION['scriptcase']['reg_conf']['neg_num'] , $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['num_group_digit']) ; 
         if (!NM_is_utf8($this->a_id_incons))
         {
             $this->a_id_incons = sc_convert_encoding($this->a_id_incons, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
         $this->a_id_incons = str_replace('<', '&lt;', $this->a_id_incons);
         $this->a_id_incons = str_replace('>', '&gt;', $this->a_id_incons);
         $this->Texto_tag .= "<td>" . $this->a_id_incons . "</td>\r\n";
   }
   //----- a_sede
   function NM_export_a_sede()
   {
         nmgp_Form_Num_Val($this->look_a_sede, $_SESSION['scriptcase']['reg_conf']['grup_num'], $_SESSION['scriptcase']['reg_conf']['dec_num'], "0", "S", "2", "", "N:" . $_SESSION['scriptcase']['reg_conf']['neg_num'] , $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['num_group_digit']) ; 
         if (!NM_is_utf8($this->look_a_sede))
         {
             $this->look_a_sede = sc_convert_encoding($this->look_a_sede, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
         $this->look_a_sede = str_replace('<', '&lt;', $this->look_a_sede);
         $this->look_a_sede = str_replace('>', '&gt;', $this->look_a_sede);
         $this->Texto_tag .= "<td>" . $this->look_a_sede . "</td>\r\n";
   }
   //----- a_documento
   function NM_export_a_documento()
   {
         $this->a_documento = html_entity_decode($this->a_documento, ENT_COMPAT, $_SESSION['scriptcase']['charset']);
         $this->a_documento = strip_tags($this->a_documento);
         if (!NM_is_utf8($this->a_documento))
         {
             $this->a_documento = sc_convert_encoding($this->a_documento, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
         $this->a_documento = str_replace('<', '&lt;', $this->a_documento);
         $this->a_documento = str_replace('>', '&gt;', $this->a_documento);
         $this->Texto_tag .= "<td>" . $this->a_documento . "</td>\r\n";
   }
   //----- a_fecha_cau
   function NM_export_a_fecha_cau()
   {
         $conteudo_x =  $this->a_fecha_cau;
         nm_conv_limpa_dado($conteudo_x, "");
         if (is_numeric($conteudo_x) && $conteudo_x > 0) 
         { 
             $this->nm_data->SetaData($this->a_fecha_cau, "");
             $this->a_fecha_cau = $this->nm_data->FormataSaida($this->nm_data->FormatRegion("DH", "ddmmaaaa;hhiiss"));
         } 
         if (!NM_is_utf8($this->a_fecha_cau))
         {
             $this->a_fecha_cau = sc_convert_encoding($this->a_fecha_cau, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
         $this->a_fecha_cau = str_replace('<', '&lt;', $this->a_fecha_cau);
         $this->a_fecha_cau = str_replace('>', '&gt;', $this->a_fecha_cau);
         $this->Texto_tag .= "<td>" . $this->a_fecha_cau . "</td>\r\n";
   }
   //----- a_proveedor
   function NM_export_a_proveedor()
   {
         nmgp_Form_Num_Val($this->look_a_proveedor, $_SESSION['scriptcase']['reg_conf']['grup_num'], $_SESSION['scriptcase']['reg_conf']['dec_num'], "0", "S", "2", "", "N:" . $_SESSION['scriptcase']['reg_conf']['neg_num'] , $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['num_group_digit']) ; 
         if (!NM_is_utf8($this->look_a_proveedor))
         {
             $this->look_a_proveedor = sc_convert_encoding($this->look_a_proveedor, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
         $this->look_a_proveedor = str_replace('<', '&lt;', $this->look_a_proveedor);
         $this->look_a_proveedor = str_replace('>', '&gt;', $this->look_a_proveedor);
         $this->Texto_tag .= "<td>" . $this->look_a_proveedor . "</td>\r\n";
   }
   //----- a_factura
   function NM_export_a_factura()
   {
         $this->a_factura = html_entity_decode($this->a_factura, ENT_COMPAT, $_SESSION['scriptcase']['charset']);
         $this->a_factura = strip_tags($this->a_factura);
         if (!NM_is_utf8($this->a_factura))
         {
             $this->a_factura = sc_convert_encoding($this->a_factura, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
         $this->a_factura = str_replace('<', '&lt;', $this->a_factura);
         $this->a_factura = str_replace('>', '&gt;', $this->a_factura);
         $this->Texto_tag .= "<td>" . $this->a_factura . "</td>\r\n";
   }
   //----- a_fecha_reporte
   function NM_export_a_fecha_reporte()
   {
         $conteudo_x =  $this->a_fecha_reporte;
         nm_conv_limpa_dado($conteudo_x, "");
         if (is_numeric($conteudo_x) && $conteudo_x > 0) 
         { 
             $this->nm_data->SetaData($this->a_fecha_reporte, "");
             $this->a_fecha_reporte = $this->nm_data->FormataSaida($this->nm_data->FormatRegion("DH", "ddmmaaaa;hhiiss"));
         } 
         if (!NM_is_utf8($this->a_fecha_reporte))
         {
             $this->a_fecha_reporte = sc_convert_encoding($this->a_fecha_reporte, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
         $this->a_fecha_reporte = str_replace('<', '&lt;', $this->a_fecha_reporte);
         $this->a_fecha_reporte = str_replace('>', '&gt;', $this->a_fecha_reporte);
         $this->Texto_tag .= "<td>" . $this->a_fecha_reporte . "</td>\r\n";
   }
   //----- a_usuario
   function NM_export_a_usuario()
   {
         $this->a_usuario = html_entity_decode($this->a_usuario, ENT_COMPAT, $_SESSION['scriptcase']['charset']);
         $this->a_usuario = strip_tags($this->a_usuario);
         if (!NM_is_utf8($this->a_usuario))
         {
             $this->a_usuario = sc_convert_encoding($this->a_usuario, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
         $this->a_usuario = str_replace('<', '&lt;', $this->a_usuario);
         $this->a_usuario = str_replace('>', '&gt;', $this->a_usuario);
         $this->Texto_tag .= "<td>" . $this->a_usuario . "</td>\r\n";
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
      unset($_SESSION['sc_session'][$this->Ini->sc_page]['grid_inconsistencias_faltantes']['rtf_file']);
      if (is_file($this->Ini->root . $this->Ini->path_imag_temp . "/" . $this->Arquivo))
      {
          $_SESSION['sc_session'][$this->Ini->sc_page]['grid_inconsistencias_faltantes']['rtf_file'] = $this->Ini->root . $this->Ini->path_imag_temp . "/" . $this->Arquivo;
      }
      $path_doc_md5 = md5($this->Ini->path_imag_temp . "/" . $this->Arquivo);
      $_SESSION['sc_session'][$this->Ini->sc_page]['grid_inconsistencias_faltantes'][$path_doc_md5][0] = $this->Ini->path_imag_temp . "/" . $this->Arquivo;
      $_SESSION['sc_session'][$this->Ini->sc_page]['grid_inconsistencias_faltantes'][$path_doc_md5][1] = $this->Tit_doc;
?>
<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN"
            "http://www.w3.org/TR/1999/REC-html401-19991224/loose.dtd">
<HTML<?php echo $_SESSION['scriptcase']['reg_conf']['html_dir'] ?>>
<HEAD>
 <TITLE><?php echo $this->Ini->Nm_lang['lang_othr_grid_titl'] ?> - inconsistencias :: RTF</TITLE>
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
<form name="Fdown" method="get" action="grid_inconsistencias_faltantes_download.php" target="_blank" style="display: none"> 
<input type="hidden" name="script_case_init" value="<?php echo NM_encode_input($this->Ini->sc_page); ?>"> 
<input type="hidden" name="nm_tit_doc" value="grid_inconsistencias_faltantes"> 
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
