<?php

class grid__tmp_orden_compra_rtf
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
      $this->Arquivo   .= "_grid__tmp_orden_compra";
      $this->Arquivo   .= ".rtf";
      $this->Tit_doc    = "grid__tmp_orden_compra.rtf";
   }

   //----- 
   function gera_texto_tag()
   {
     global $nm_lang;
      global $nm_nada, $nm_lang;

      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->sc_proc_grid = false; 
      $nm_raiz_img  = ""; 
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['grid__tmp_orden_compra']['rtf_name']))
      {
          $this->Arquivo = $_SESSION['sc_session'][$this->Ini->sc_page]['grid__tmp_orden_compra']['rtf_name'];
          $this->Tit_doc = $_SESSION['sc_session'][$this->Ini->sc_page]['grid__tmp_orden_compra']['rtf_name'];
          unset($_SESSION['sc_session'][$this->Ini->sc_page]['grid__tmp_orden_compra']['rtf_name']);
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf']['grid__tmp_orden_compra']['field_display']) && !empty($_SESSION['scriptcase']['sc_apl_conf']['grid__tmp_orden_compra']['field_display']))
      {
          foreach ($_SESSION['scriptcase']['sc_apl_conf']['grid__tmp_orden_compra']['field_display'] as $NM_cada_field => $NM_cada_opc)
          {
              $this->NM_cmp_hidden[$NM_cada_field] = $NM_cada_opc;
          }
      }
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['grid__tmp_orden_compra']['usr_cmp_sel']) && !empty($_SESSION['sc_session'][$this->Ini->sc_page]['grid__tmp_orden_compra']['usr_cmp_sel']))
      {
          foreach ($_SESSION['sc_session'][$this->Ini->sc_page]['grid__tmp_orden_compra']['usr_cmp_sel'] as $NM_cada_field => $NM_cada_opc)
          {
              $this->NM_cmp_hidden[$NM_cada_field] = $NM_cada_opc;
          }
      }
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['grid__tmp_orden_compra']['php_cmp_sel']) && !empty($_SESSION['sc_session'][$this->Ini->sc_page]['grid__tmp_orden_compra']['php_cmp_sel']))
      {
          foreach ($_SESSION['sc_session'][$this->Ini->sc_page]['grid__tmp_orden_compra']['php_cmp_sel'] as $NM_cada_field => $NM_cada_opc)
          {
              $this->NM_cmp_hidden[$NM_cada_field] = $NM_cada_opc;
          }
      }
      $this->sc_where_orig   = $_SESSION['sc_session'][$this->Ini->sc_page]['grid__tmp_orden_compra']['where_orig'];
      $this->sc_where_atual  = $_SESSION['sc_session'][$this->Ini->sc_page]['grid__tmp_orden_compra']['where_pesq'];
      $this->sc_where_filtro = $_SESSION['sc_session'][$this->Ini->sc_page]['grid__tmp_orden_compra']['where_pesq_filtro'];
      $this->arr_export = array('label' => array(), 'lines' => array());
      $this->arr_span   = array();
      $this->count_span = 0;

      $this->Texto_tag .= "<table>\r\n";
      $this->Texto_tag .= "<tr>\r\n";
      foreach ($_SESSION['sc_session'][$this->Ini->sc_page]['grid__tmp_orden_compra']['field_order'] as $Cada_col)
      { 
          $SC_Label = (isset($this->New_label['fechacausacion'])) ? $this->New_label['fechacausacion'] : "F. Causación"; 
          if ($Cada_col == "fechacausacion" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              if (!NM_is_utf8($SC_Label))
              {
                  $SC_Label = sc_convert_encoding($SC_Label, "UTF-8", $_SESSION['scriptcase']['charset']);
              }
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['fecha_facturap'])) ? $this->New_label['fecha_facturap'] : "F. Factura"; 
          if ($Cada_col == "fecha_facturap" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              if (!NM_is_utf8($SC_Label))
              {
                  $SC_Label = sc_convert_encoding($SC_Label, "UTF-8", $_SESSION['scriptcase']['charset']);
              }
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['factura_proveedor'])) ? $this->New_label['factura_proveedor'] : "Factura"; 
          if ($Cada_col == "factura_proveedor" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              if (!NM_is_utf8($SC_Label))
              {
                  $SC_Label = sc_convert_encoding($SC_Label, "UTF-8", $_SESSION['scriptcase']['charset']);
              }
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['serial'])) ? $this->New_label['serial'] : "Serial"; 
          if ($Cada_col == "serial" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              if (!NM_is_utf8($SC_Label))
              {
                  $SC_Label = sc_convert_encoding($SC_Label, "UTF-8", $_SESSION['scriptcase']['charset']);
              }
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['nom'])) ? $this->New_label['nom'] : "Proveedor"; 
          if ($Cada_col == "nom" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              if (!NM_is_utf8($SC_Label))
              {
                  $SC_Label = sc_convert_encoding($SC_Label, "UTF-8", $_SESSION['scriptcase']['charset']);
              }
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['base_calculo'])) ? $this->New_label['base_calculo'] : "Base"; 
          if ($Cada_col == "base_calculo" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              if (!NM_is_utf8($SC_Label))
              {
                  $SC_Label = sc_convert_encoding($SC_Label, "UTF-8", $_SESSION['scriptcase']['charset']);
              }
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['iva'])) ? $this->New_label['iva'] : "Iva"; 
          if ($Cada_col == "iva" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              if (!NM_is_utf8($SC_Label))
              {
                  $SC_Label = sc_convert_encoding($SC_Label, "UTF-8", $_SESSION['scriptcase']['charset']);
              }
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['reteiva'])) ? $this->New_label['reteiva'] : "Reteiva"; 
          if ($Cada_col == "reteiva" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              if (!NM_is_utf8($SC_Label))
              {
                  $SC_Label = sc_convert_encoding($SC_Label, "UTF-8", $_SESSION['scriptcase']['charset']);
              }
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['reteica'])) ? $this->New_label['reteica'] : "Reteica"; 
          if ($Cada_col == "reteica" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              if (!NM_is_utf8($SC_Label))
              {
                  $SC_Label = sc_convert_encoding($SC_Label, "UTF-8", $_SESSION['scriptcase']['charset']);
              }
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['retefuente'])) ? $this->New_label['retefuente'] : "Retefuente"; 
          if ($Cada_col == "retefuente" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              if (!NM_is_utf8($SC_Label))
              {
                  $SC_Label = sc_convert_encoding($SC_Label, "UTF-8", $_SESSION['scriptcase']['charset']);
              }
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['total'])) ? $this->New_label['total'] : "Total"; 
          if ($Cada_col == "total" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              if (!NM_is_utf8($SC_Label))
              {
                  $SC_Label = sc_convert_encoding($SC_Label, "UTF-8", $_SESSION['scriptcase']['charset']);
              }
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['id'])) ? $this->New_label['id'] : "Id"; 
          if ($Cada_col == "id" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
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
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['grid__tmp_orden_compra']['campos_busca']) && !empty($_SESSION['sc_session'][$this->Ini->sc_page]['grid__tmp_orden_compra']['campos_busca']))
      { 
          $Busca_temp = $_SESSION['sc_session'][$this->Ini->sc_page]['grid__tmp_orden_compra']['campos_busca'];
          if ($_SESSION['scriptcase']['charset'] != "UTF-8")
          {
              $Busca_temp = NM_conv_charset($Busca_temp, $_SESSION['scriptcase']['charset'], "UTF-8");
          }
          $this->fechacausacion = $Busca_temp['fechacausacion']; 
          $tmp_pos = strpos($this->fechacausacion, "##@@");
          if ($tmp_pos !== false && !is_array($this->fechacausacion))
          {
              $this->fechacausacion = substr($this->fechacausacion, 0, $tmp_pos);
          }
          $this->fechacausacion_2 = $Busca_temp['fechacausacion_input_2']; 
          $this->fecha_facturap = $Busca_temp['fecha_facturap']; 
          $tmp_pos = strpos($this->fecha_facturap, "##@@");
          if ($tmp_pos !== false && !is_array($this->fecha_facturap))
          {
              $this->fecha_facturap = substr($this->fecha_facturap, 0, $tmp_pos);
          }
          $this->fecha_facturap_2 = $Busca_temp['fecha_facturap_input_2']; 
          $this->factura_proveedor = $Busca_temp['factura_proveedor']; 
          $tmp_pos = strpos($this->factura_proveedor, "##@@");
          if ($tmp_pos !== false && !is_array($this->factura_proveedor))
          {
              $this->factura_proveedor = substr($this->factura_proveedor, 0, $tmp_pos);
          }
          $this->proveedorid = $Busca_temp['proveedorid']; 
          $tmp_pos = strpos($this->proveedorid, "##@@");
          if ($tmp_pos !== false && !is_array($this->proveedorid))
          {
              $this->proveedorid = substr($this->proveedorid, 0, $tmp_pos);
          }
      } 
      $this->nm_field_dinamico = array();
      $this->nm_order_dinamico = array();
      if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_sybase))
      { 
          $nmgp_select = "SELECT fechacausacion, fecha_facturap, factura_proveedor, serial, nom, base_calculo, iva, reteiva, reteica, retefuente, total, id from (SELECT     id,     (SELECT razon_social FROM proveedores WHERE idproveedores = proveedorid) AS nom,     factura_proveedor,     proveedorid,      base_calculo,     iva,     total,     reteiva,     reteica,     retefuente,     fechacausacion,     fecha_facturap,     serial FROM     _tmp_orden_compra WHERE     (reteiva > 0 OR reteica > 0 OR retefuente > 0) AND state = 1) nm_sel_esp"; 
      } 
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mysql))
      { 
          $nmgp_select = "SELECT fechacausacion, fecha_facturap, factura_proveedor, serial, nom, base_calculo, iva, reteiva, reteica, retefuente, total, id from (SELECT     id,     (SELECT razon_social FROM proveedores WHERE idproveedores = proveedorid) AS nom,     factura_proveedor,     proveedorid,      base_calculo,     iva,     total,     reteiva,     reteica,     retefuente,     fechacausacion,     fecha_facturap,     serial FROM     _tmp_orden_compra WHERE     (reteiva > 0 OR reteica > 0 OR retefuente > 0) AND state = 1) nm_sel_esp"; 
      } 
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
      { 
          $nmgp_select = "SELECT fechacausacion, fecha_facturap, factura_proveedor, serial, nom, base_calculo, iva, reteiva, reteica, retefuente, total, id from (SELECT     id,     (SELECT razon_social FROM proveedores WHERE idproveedores = proveedorid) AS nom,     factura_proveedor,     proveedorid,      base_calculo,     iva,     total,     reteiva,     reteica,     retefuente,     fechacausacion,     fecha_facturap,     serial FROM     _tmp_orden_compra WHERE     (reteiva > 0 OR reteica > 0 OR retefuente > 0) AND state = 1) nm_sel_esp"; 
      } 
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_oracle))
      { 
          $nmgp_select = "SELECT fechacausacion, fecha_facturap, factura_proveedor, serial, nom, base_calculo, iva, reteiva, reteica, retefuente, total, id from (SELECT     id,     (SELECT razon_social FROM proveedores WHERE idproveedores = proveedorid) AS nom,     factura_proveedor,     proveedorid,      base_calculo,     iva,     total,     reteiva,     reteica,     retefuente,     fechacausacion,     fecha_facturap,     serial FROM     _tmp_orden_compra WHERE     (reteiva > 0 OR reteica > 0 OR retefuente > 0) AND state = 1) nm_sel_esp"; 
       } 
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_informix))
      { 
          $nmgp_select = "SELECT fechacausacion, fecha_facturap, factura_proveedor, serial, nom, base_calculo, iva, reteiva, reteica, retefuente, total, id from (SELECT     id,     (SELECT razon_social FROM proveedores WHERE idproveedores = proveedorid) AS nom,     factura_proveedor,     proveedorid,      base_calculo,     iva,     total,     reteiva,     reteica,     retefuente,     fechacausacion,     fecha_facturap,     serial FROM     _tmp_orden_compra WHERE     (reteiva > 0 OR reteica > 0 OR retefuente > 0) AND state = 1) nm_sel_esp"; 
       } 
      else 
      { 
          $nmgp_select = "SELECT fechacausacion, fecha_facturap, factura_proveedor, serial, nom, base_calculo, iva, reteiva, reteica, retefuente, total, id from (SELECT     id,     (SELECT razon_social FROM proveedores WHERE idproveedores = proveedorid) AS nom,     factura_proveedor,     proveedorid,      base_calculo,     iva,     total,     reteiva,     reteica,     retefuente,     fechacausacion,     fecha_facturap,     serial FROM     _tmp_orden_compra WHERE     (reteiva > 0 OR reteica > 0 OR retefuente > 0) AND state = 1) nm_sel_esp"; 
      } 
      $nmgp_select .= " " . $_SESSION['sc_session'][$this->Ini->sc_page]['grid__tmp_orden_compra']['where_pesq'];
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['grid__tmp_orden_compra']['where_resumo']) && !empty($_SESSION['sc_session'][$this->Ini->sc_page]['grid__tmp_orden_compra']['where_resumo'])) 
      { 
          if (empty($_SESSION['sc_session'][$this->Ini->sc_page]['grid__tmp_orden_compra']['where_pesq'])) 
          { 
              $nmgp_select .= " where " . $_SESSION['sc_session'][$this->Ini->sc_page]['grid__tmp_orden_compra']['where_resumo']; 
          } 
          else
          { 
              $nmgp_select .= " and (" . $_SESSION['sc_session'][$this->Ini->sc_page]['grid__tmp_orden_compra']['where_resumo'] . ")"; 
          } 
      } 
      $nmgp_order_by = $_SESSION['sc_session'][$this->Ini->sc_page]['grid__tmp_orden_compra']['order_grid'];
      $nmgp_select .= $nmgp_order_by; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nmgp_select;
      $rs = $this->Db->Execute($nmgp_select);
      if ($rs === false && !$rs->EOF && $GLOBALS["NM_ERRO_IBASE"] != 1)
      {
         $this->Erro->mensagem(__FILE__, __LINE__, "banco", $this->Ini->Nm_lang['lang_errm_dber'], $this->Db->ErrorMsg());
         exit;
      }
      if (!$rs->EOF)
      {
         $this->fechacausacion = $rs->fields[0] ;  
         $this->fecha_facturap = $rs->fields[1] ;  
         $this->factura_proveedor = $rs->fields[2] ;  
         $this->serial = $rs->fields[3] ;  
         $this->nom = $rs->fields[4] ;  
         $this->base_calculo = $rs->fields[5] ;  
         $this->iva = $rs->fields[6] ;  
         $this->reteiva = $rs->fields[7] ;  
         $this->reteica = $rs->fields[8] ;  
         $this->retefuente = $rs->fields[9] ;  
         $this->total = $rs->fields[10] ;  
         $this->id = $rs->fields[11] ;  
   $_SESSION['scriptcase']['grid__tmp_orden_compra']['contr_erro'] = 'on';
 ?>
<link rel="stylesheet" type="text/css" href="<?php echo sc_url_library('prj', 'paceJS', 'pace/themes/blue/pace-theme-center-circle.css'); ?>" />

<script data_pace-options='{"ghosTime", 2000}' src="<?php echo sc_url_library('prj', 'paceJS','pace/pace.js');?>"></script>

<?php
$_SESSION['scriptcase']['grid__tmp_orden_compra']['contr_erro'] = 'off';
      }
      $this->SC_seq_register = 0;
      while (!$rs->EOF)
      {
         $this->SC_seq_register++;
         $this->Texto_tag .= "<tr>\r\n";
         $this->fechacausacion = $rs->fields[0] ;  
         $this->fecha_facturap = $rs->fields[1] ;  
         $this->factura_proveedor = $rs->fields[2] ;  
         $this->serial = $rs->fields[3] ;  
         $this->nom = $rs->fields[4] ;  
         $this->base_calculo = $rs->fields[5] ;  
         $this->iva = $rs->fields[6] ;  
         $this->reteiva = $rs->fields[7] ;  
         $this->reteica = $rs->fields[8] ;  
         $this->retefuente = $rs->fields[9] ;  
         $this->total = $rs->fields[10] ;  
         $this->id = $rs->fields[11] ;  
         $this->sc_proc_grid = true; 
         foreach ($_SESSION['sc_session'][$this->Ini->sc_page]['grid__tmp_orden_compra']['field_order'] as $Cada_col)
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
   //----- fechacausacion
   function NM_export_fechacausacion()
   {
         $conteudo_x =  $this->fechacausacion;
         nm_conv_limpa_dado($conteudo_x, "");
         if (is_numeric($conteudo_x) && $conteudo_x > 0) 
         { 
             $this->nm_data->SetaData($this->fechacausacion, "");
             $this->fechacausacion = $this->nm_data->FormataSaida($this->nm_data->FormatRegion("DT", "ddmmaaaa"));
         } 
         if (!NM_is_utf8($this->fechacausacion))
         {
             $this->fechacausacion = sc_convert_encoding($this->fechacausacion, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
         $this->fechacausacion = str_replace('<', '&lt;', $this->fechacausacion);
         $this->fechacausacion = str_replace('>', '&gt;', $this->fechacausacion);
         $this->Texto_tag .= "<td>" . $this->fechacausacion . "</td>\r\n";
   }
   //----- fecha_facturap
   function NM_export_fecha_facturap()
   {
         $conteudo_x =  $this->fecha_facturap;
         nm_conv_limpa_dado($conteudo_x, "");
         if (is_numeric($conteudo_x) && $conteudo_x > 0) 
         { 
             $this->nm_data->SetaData($this->fecha_facturap, "");
             $this->fecha_facturap = $this->nm_data->FormataSaida($this->nm_data->FormatRegion("DT", "ddmmaaaa"));
         } 
         if (!NM_is_utf8($this->fecha_facturap))
         {
             $this->fecha_facturap = sc_convert_encoding($this->fecha_facturap, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
         $this->fecha_facturap = str_replace('<', '&lt;', $this->fecha_facturap);
         $this->fecha_facturap = str_replace('>', '&gt;', $this->fecha_facturap);
         $this->Texto_tag .= "<td>" . $this->fecha_facturap . "</td>\r\n";
   }
   //----- factura_proveedor
   function NM_export_factura_proveedor()
   {
         $this->factura_proveedor = html_entity_decode($this->factura_proveedor, ENT_COMPAT, $_SESSION['scriptcase']['charset']);
         $this->factura_proveedor = strip_tags($this->factura_proveedor);
         if (!NM_is_utf8($this->factura_proveedor))
         {
             $this->factura_proveedor = sc_convert_encoding($this->factura_proveedor, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
         $this->factura_proveedor = str_replace('<', '&lt;', $this->factura_proveedor);
         $this->factura_proveedor = str_replace('>', '&gt;', $this->factura_proveedor);
         $this->Texto_tag .= "<td>" . $this->factura_proveedor . "</td>\r\n";
   }
   //----- serial
   function NM_export_serial()
   {
         $this->serial = html_entity_decode($this->serial, ENT_COMPAT, $_SESSION['scriptcase']['charset']);
         $this->serial = strip_tags($this->serial);
         if (!NM_is_utf8($this->serial))
         {
             $this->serial = sc_convert_encoding($this->serial, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
         $this->serial = str_replace('<', '&lt;', $this->serial);
         $this->serial = str_replace('>', '&gt;', $this->serial);
         $this->Texto_tag .= "<td>" . $this->serial . "</td>\r\n";
   }
   //----- nom
   function NM_export_nom()
   {
         $this->nom = html_entity_decode($this->nom, ENT_COMPAT, $_SESSION['scriptcase']['charset']);
         $this->nom = strip_tags($this->nom);
         if (!NM_is_utf8($this->nom))
         {
             $this->nom = sc_convert_encoding($this->nom, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
         $this->nom = str_replace('<', '&lt;', $this->nom);
         $this->nom = str_replace('>', '&gt;', $this->nom);
         $this->Texto_tag .= "<td>" . $this->nom . "</td>\r\n";
   }
   //----- base_calculo
   function NM_export_base_calculo()
   {
         nmgp_Form_Num_Val($this->base_calculo, $_SESSION['scriptcase']['reg_conf']['grup_val'], $_SESSION['scriptcase']['reg_conf']['dec_val'], "2", "S", "2", "", "V:" . $_SESSION['scriptcase']['reg_conf']['monet_f_pos'] . ":" . $_SESSION['scriptcase']['reg_conf']['monet_f_neg'], $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['unid_mont_group_digit']) ; 
         if (!NM_is_utf8($this->base_calculo))
         {
             $this->base_calculo = sc_convert_encoding($this->base_calculo, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
         $this->base_calculo = str_replace('<', '&lt;', $this->base_calculo);
         $this->base_calculo = str_replace('>', '&gt;', $this->base_calculo);
         $this->Texto_tag .= "<td>" . $this->base_calculo . "</td>\r\n";
   }
   //----- iva
   function NM_export_iva()
   {
         nmgp_Form_Num_Val($this->iva, $_SESSION['scriptcase']['reg_conf']['grup_val'], $_SESSION['scriptcase']['reg_conf']['dec_val'], "2", "S", "2", "", "V:" . $_SESSION['scriptcase']['reg_conf']['monet_f_pos'] . ":" . $_SESSION['scriptcase']['reg_conf']['monet_f_neg'], $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['unid_mont_group_digit']) ; 
         if (!NM_is_utf8($this->iva))
         {
             $this->iva = sc_convert_encoding($this->iva, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
         $this->iva = str_replace('<', '&lt;', $this->iva);
         $this->iva = str_replace('>', '&gt;', $this->iva);
         $this->Texto_tag .= "<td>" . $this->iva . "</td>\r\n";
   }
   //----- reteiva
   function NM_export_reteiva()
   {
         nmgp_Form_Num_Val($this->reteiva, $_SESSION['scriptcase']['reg_conf']['grup_val'], $_SESSION['scriptcase']['reg_conf']['dec_val'], "2", "S", "2", "", "V:" . $_SESSION['scriptcase']['reg_conf']['monet_f_pos'] . ":" . $_SESSION['scriptcase']['reg_conf']['monet_f_neg'], $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['unid_mont_group_digit']) ; 
         if (!NM_is_utf8($this->reteiva))
         {
             $this->reteiva = sc_convert_encoding($this->reteiva, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
         $this->reteiva = str_replace('<', '&lt;', $this->reteiva);
         $this->reteiva = str_replace('>', '&gt;', $this->reteiva);
         $this->Texto_tag .= "<td>" . $this->reteiva . "</td>\r\n";
   }
   //----- reteica
   function NM_export_reteica()
   {
         nmgp_Form_Num_Val($this->reteica, $_SESSION['scriptcase']['reg_conf']['grup_val'], $_SESSION['scriptcase']['reg_conf']['dec_val'], "2", "S", "2", "", "V:" . $_SESSION['scriptcase']['reg_conf']['monet_f_pos'] . ":" . $_SESSION['scriptcase']['reg_conf']['monet_f_neg'], $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['unid_mont_group_digit']) ; 
         if (!NM_is_utf8($this->reteica))
         {
             $this->reteica = sc_convert_encoding($this->reteica, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
         $this->reteica = str_replace('<', '&lt;', $this->reteica);
         $this->reteica = str_replace('>', '&gt;', $this->reteica);
         $this->Texto_tag .= "<td>" . $this->reteica . "</td>\r\n";
   }
   //----- retefuente
   function NM_export_retefuente()
   {
         nmgp_Form_Num_Val($this->retefuente, $_SESSION['scriptcase']['reg_conf']['grup_val'], $_SESSION['scriptcase']['reg_conf']['dec_val'], "2", "S", "2", "", "V:" . $_SESSION['scriptcase']['reg_conf']['monet_f_pos'] . ":" . $_SESSION['scriptcase']['reg_conf']['monet_f_neg'], $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['unid_mont_group_digit']) ; 
         if (!NM_is_utf8($this->retefuente))
         {
             $this->retefuente = sc_convert_encoding($this->retefuente, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
         $this->retefuente = str_replace('<', '&lt;', $this->retefuente);
         $this->retefuente = str_replace('>', '&gt;', $this->retefuente);
         $this->Texto_tag .= "<td>" . $this->retefuente . "</td>\r\n";
   }
   //----- total
   function NM_export_total()
   {
         nmgp_Form_Num_Val($this->total, $_SESSION['scriptcase']['reg_conf']['grup_val'], $_SESSION['scriptcase']['reg_conf']['dec_val'], "2", "S", "2", "", "V:" . $_SESSION['scriptcase']['reg_conf']['monet_f_pos'] . ":" . $_SESSION['scriptcase']['reg_conf']['monet_f_neg'], $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['unid_mont_group_digit']) ; 
         if (!NM_is_utf8($this->total))
         {
             $this->total = sc_convert_encoding($this->total, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
         $this->total = str_replace('<', '&lt;', $this->total);
         $this->total = str_replace('>', '&gt;', $this->total);
         $this->Texto_tag .= "<td>" . $this->total . "</td>\r\n";
   }
   //----- id
   function NM_export_id()
   {
         nmgp_Form_Num_Val($this->id, $_SESSION['scriptcase']['reg_conf']['grup_num'], $_SESSION['scriptcase']['reg_conf']['dec_num'], "0", "S", "2", "", "N:" . $_SESSION['scriptcase']['reg_conf']['neg_num'] , $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['num_group_digit']) ; 
         if (!NM_is_utf8($this->id))
         {
             $this->id = sc_convert_encoding($this->id, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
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
   //---- 
   function monta_html()
   {
      global $nm_url_saida, $nm_lang;
      include($this->Ini->path_btn . $this->Ini->Str_btn_grid);
      unset($_SESSION['sc_session'][$this->Ini->sc_page]['grid__tmp_orden_compra']['rtf_file']);
      if (is_file($this->Ini->root . $this->Ini->path_imag_temp . "/" . $this->Arquivo))
      {
          $_SESSION['sc_session'][$this->Ini->sc_page]['grid__tmp_orden_compra']['rtf_file'] = $this->Ini->root . $this->Ini->path_imag_temp . "/" . $this->Arquivo;
      }
      $path_doc_md5 = md5($this->Ini->path_imag_temp . "/" . $this->Arquivo);
      $_SESSION['sc_session'][$this->Ini->sc_page]['grid__tmp_orden_compra'][$path_doc_md5][0] = $this->Ini->path_imag_temp . "/" . $this->Arquivo;
      $_SESSION['sc_session'][$this->Ini->sc_page]['grid__tmp_orden_compra'][$path_doc_md5][1] = $this->Tit_doc;
?>
<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN"
            "http://www.w3.org/TR/1999/REC-html401-19991224/loose.dtd">
<HTML<?php echo $_SESSION['scriptcase']['reg_conf']['html_dir'] ?>>
<HEAD>
 <TITLE>Listado factura compra :: RTF</TITLE>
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
<form name="Fdown" method="get" action="grid__tmp_orden_compra_download.php" target="_blank" style="display: none"> 
<input type="hidden" name="script_case_init" value="<?php echo NM_encode_input($this->Ini->sc_page); ?>"> 
<input type="hidden" name="nm_tit_doc" value="grid__tmp_orden_compra"> 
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
