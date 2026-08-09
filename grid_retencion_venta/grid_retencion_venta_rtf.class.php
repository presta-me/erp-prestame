<?php

class grid_retencion_venta_rtf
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
      $dir_raiz          = strrpos($_SERVER['PHP_SELF'],"/") ;  
      $dir_raiz          = substr($_SERVER['PHP_SELF'], 0, $dir_raiz + 1) ;  
      $this->nm_location = $this->Ini->sc_protocolo . $this->Ini->server . $dir_raiz; 
      require_once($this->Ini->path_aplicacao . "grid_retencion_venta_total.class.php"); 
      $this->Tot      = new grid_retencion_venta_total($this->Ini->sc_page);
      $this->prep_modulos("Tot");
      $Gb_geral = "quebra_geral_" . $_SESSION['sc_session'][$this->Ini->sc_page]['grid_retencion_venta']['SC_Ind_Groupby'];
      if (method_exists($this->Tot,$Gb_geral))
      {
          $this->Tot->$Gb_geral();
          $this->count_ger = $_SESSION['sc_session'][$this->Ini->sc_page]['grid_retencion_venta']['tot_geral'][1];
      }
      if (!$this->Ini->sc_export_ajax) {
          require_once($this->Ini->path_lib_php . "/sc_progress_bar.php");
          $this->pb = new scProgressBar();
          $this->pb->setRoot($this->Ini->root);
          $this->pb->setDir($_SESSION['scriptcase']['grid_retencion_venta']['glo_nm_path_imag_temp'] . "/");
          $this->pb->setProgressbarMd5($_GET['pbmd5']);
          $this->pb->initialize();
          $this->pb->setReturnUrl("./");
          $this->pb->setReturnOption('volta_grid');
          $this->pb->setTotalSteps($this->count_ger);
      }
      $this->Arquivo    = "sc_rtf";
      $this->Arquivo   .= "_" . date("YmdHis") . "_" . rand(0, 1000);
      $this->Arquivo   .= "_grid_retencion_venta";
      $this->Arquivo   .= ".rtf";
      $this->Tit_doc    = "grid_retencion_venta.rtf";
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
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['grid_retencion_venta']['rtf_name']))
      {
          $this->Arquivo = $_SESSION['sc_session'][$this->Ini->sc_page]['grid_retencion_venta']['rtf_name'];
          $this->Tit_doc = $_SESSION['sc_session'][$this->Ini->sc_page]['grid_retencion_venta']['rtf_name'];
          unset($_SESSION['sc_session'][$this->Ini->sc_page]['grid_retencion_venta']['rtf_name']);
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf']['grid_retencion_venta']['field_display']) && !empty($_SESSION['scriptcase']['sc_apl_conf']['grid_retencion_venta']['field_display']))
      {
          foreach ($_SESSION['scriptcase']['sc_apl_conf']['grid_retencion_venta']['field_display'] as $NM_cada_field => $NM_cada_opc)
          {
              $this->NM_cmp_hidden[$NM_cada_field] = $NM_cada_opc;
          }
      }
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['grid_retencion_venta']['usr_cmp_sel']) && !empty($_SESSION['sc_session'][$this->Ini->sc_page]['grid_retencion_venta']['usr_cmp_sel']))
      {
          foreach ($_SESSION['sc_session'][$this->Ini->sc_page]['grid_retencion_venta']['usr_cmp_sel'] as $NM_cada_field => $NM_cada_opc)
          {
              $this->NM_cmp_hidden[$NM_cada_field] = $NM_cada_opc;
          }
      }
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['grid_retencion_venta']['php_cmp_sel']) && !empty($_SESSION['sc_session'][$this->Ini->sc_page]['grid_retencion_venta']['php_cmp_sel']))
      {
          foreach ($_SESSION['sc_session'][$this->Ini->sc_page]['grid_retencion_venta']['php_cmp_sel'] as $NM_cada_field => $NM_cada_opc)
          {
              $this->NM_cmp_hidden[$NM_cada_field] = $NM_cada_opc;
          }
      }
      $this->sc_where_orig   = $_SESSION['sc_session'][$this->Ini->sc_page]['grid_retencion_venta']['where_orig'];
      $this->sc_where_atual  = $_SESSION['sc_session'][$this->Ini->sc_page]['grid_retencion_venta']['where_pesq'];
      $this->sc_where_filtro = $_SESSION['sc_session'][$this->Ini->sc_page]['grid_retencion_venta']['where_pesq_filtro'];
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['grid_retencion_venta']['campos_busca']) && !empty($_SESSION['sc_session'][$this->Ini->sc_page]['grid_retencion_venta']['campos_busca']))
      { 
          $Busca_temp = $_SESSION['sc_session'][$this->Ini->sc_page]['grid_retencion_venta']['campos_busca'];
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
          $this->doc_factura = $Busca_temp['doc_factura']; 
          $tmp_pos = strpos($this->doc_factura, "##@@");
          if ($tmp_pos !== false && !is_array($this->doc_factura))
          {
              $this->doc_factura = substr($this->doc_factura, 0, $tmp_pos);
          }
          $this->cliente = $Busca_temp['cliente']; 
          $tmp_pos = strpos($this->cliente, "##@@");
          if ($tmp_pos !== false && !is_array($this->cliente))
          {
              $this->cliente = substr($this->cliente, 0, $tmp_pos);
          }
          $this->centrocost = $Busca_temp['centrocost']; 
          $tmp_pos = strpos($this->centrocost, "##@@");
          if ($tmp_pos !== false && !is_array($this->centrocost))
          {
              $this->centrocost = substr($this->centrocost, 0, $tmp_pos);
          }
          $this->id_ptv = $Busca_temp['id_ptv']; 
          $tmp_pos = strpos($this->id_ptv, "##@@");
          if ($tmp_pos !== false && !is_array($this->id_ptv))
          {
              $this->id_ptv = substr($this->id_ptv, 0, $tmp_pos);
          }
      } 
      $this->arr_export = array('label' => array(), 'lines' => array());
      $this->arr_span   = array();

      $this->Texto_tag .= "<table>\r\n";
      $this->Texto_tag .= "<tr>\r\n";
      foreach ($_SESSION['sc_session'][$this->Ini->sc_page]['grid_retencion_venta']['field_order'] as $Cada_col)
      { 
          $SC_Label = (isset($this->New_label['fec'])) ? $this->New_label['fec'] : "Fecha"; 
          if ($Cada_col == "fec" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              if (!NM_is_utf8($SC_Label))
              {
                  $SC_Label = sc_convert_encoding($SC_Label, "UTF-8", $_SESSION['scriptcase']['charset']);
              }
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['id_ptv'])) ? $this->New_label['id_ptv'] : "Caja"; 
          if ($Cada_col == "id_ptv" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              if (!NM_is_utf8($SC_Label))
              {
                  $SC_Label = sc_convert_encoding($SC_Label, "UTF-8", $_SESSION['scriptcase']['charset']);
              }
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['doc_factura'])) ? $this->New_label['doc_factura'] : "Fact"; 
          if ($Cada_col == "doc_factura" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              if (!NM_is_utf8($SC_Label))
              {
                  $SC_Label = sc_convert_encoding($SC_Label, "UTF-8", $_SESSION['scriptcase']['charset']);
              }
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['identificacion'])) ? $this->New_label['identificacion'] : "CC/NIT"; 
          if ($Cada_col == "identificacion" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              if (!NM_is_utf8($SC_Label))
              {
                  $SC_Label = sc_convert_encoding($SC_Label, "UTF-8", $_SESSION['scriptcase']['charset']);
              }
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['nom'])) ? $this->New_label['nom'] : "Cliente"; 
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
          $SC_Label = (isset($this->New_label['valor_bruto'])) ? $this->New_label['valor_bruto'] : "Base"; 
          if ($Cada_col == "valor_bruto" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              if (!NM_is_utf8($SC_Label))
              {
                  $SC_Label = sc_convert_encoding($SC_Label, "UTF-8", $_SESSION['scriptcase']['charset']);
              }
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['valor_iva'])) ? $this->New_label['valor_iva'] : "Iva"; 
          if ($Cada_col == "valor_iva" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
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
          $SC_Label = (isset($this->New_label['efectivo'])) ? $this->New_label['efectivo'] : "Efec."; 
          if ($Cada_col == "efectivo" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              if (!NM_is_utf8($SC_Label))
              {
                  $SC_Label = sc_convert_encoding($SC_Label, "UTF-8", $_SESSION['scriptcase']['charset']);
              }
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['tdebito'])) ? $this->New_label['tdebito'] : "T.Deb"; 
          if ($Cada_col == "tdebito" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              if (!NM_is_utf8($SC_Label))
              {
                  $SC_Label = sc_convert_encoding($SC_Label, "UTF-8", $_SESSION['scriptcase']['charset']);
              }
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['tcredito'])) ? $this->New_label['tcredito'] : "T.Cred"; 
          if ($Cada_col == "tcredito" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              if (!NM_is_utf8($SC_Label))
              {
                  $SC_Label = sc_convert_encoding($SC_Label, "UTF-8", $_SESSION['scriptcase']['charset']);
              }
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['otros'])) ? $this->New_label['otros'] : "Otros"; 
          if ($Cada_col == "otros" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              if (!NM_is_utf8($SC_Label))
              {
                  $SC_Label = sc_convert_encoding($SC_Label, "UTF-8", $_SESSION['scriptcase']['charset']);
              }
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['impo_consumo'])) ? $this->New_label['impo_consumo'] : "INC"; 
          if ($Cada_col == "impo_consumo" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              if (!NM_is_utf8($SC_Label))
              {
                  $SC_Label = sc_convert_encoding($SC_Label, "UTF-8", $_SESSION['scriptcase']['charset']);
              }
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['valor_neto'])) ? $this->New_label['valor_neto'] : "Total"; 
          if ($Cada_col == "valor_neto" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              if (!NM_is_utf8($SC_Label))
              {
                  $SC_Label = sc_convert_encoding($SC_Label, "UTF-8", $_SESSION['scriptcase']['charset']);
              }
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['costo'])) ? $this->New_label['costo'] : "Costo"; 
          if ($Cada_col == "costo" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              if (!NM_is_utf8($SC_Label))
              {
                  $SC_Label = sc_convert_encoding($SC_Label, "UTF-8", $_SESSION['scriptcase']['charset']);
              }
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['ren'])) ? $this->New_label['ren'] : "Rentabilidad"; 
          if ($Cada_col == "ren" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              if (!NM_is_utf8($SC_Label))
              {
                  $SC_Label = sc_convert_encoding($SC_Label, "UTF-8", $_SESSION['scriptcase']['charset']);
              }
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['id_t'])) ? $this->New_label['id_t'] : "Id T"; 
          if ($Cada_col == "id_t" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              if (!NM_is_utf8($SC_Label))
              {
                  $SC_Label = sc_convert_encoding($SC_Label, "UTF-8", $_SESSION['scriptcase']['charset']);
              }
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['cliente'])) ? $this->New_label['cliente'] : "Cliente"; 
          if ($Cada_col == "cliente" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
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
      $nmgp_select_count = "SELECT count(*) AS countTest from (SELECT     id_t,    (SELECT razon_social from clientes where id_cliente = fc.cliente) AS nom,     cliente,     identificacion,    date(fecha_fact) as fec,     doc_factura,     centrocost,     usuario,    valor_iva,     valor_neto,     tipo_pago,    base_calculo,     reteiva,     reteica,     retefuente,     tipo_venta,     impo_consumo,    valor_bruto,   (costo_mcia_gravada+costo_mcia_excenta) as costo,  (((valor_neto-valor_iva-(costo_mcia_gravada+costo_mcia_excenta))   /(costo_mcia_gravada+costo_mcia_excenta))*100) as ren,      (select COALESCE(sum(monto),0) from  factura_detalle_pago where medio_pago=1 and id_factura=id_t) as efectivo,     (select COALESCE(sum(monto),0) from  factura_detalle_pago where medio_pago=2 and id_factura=id_t) as tdebito,     (select COALESCE(sum(monto),0) from  factura_detalle_pago where medio_pago=4 and id_factura=id_t) as tcredito,     (select COALESCE(sum(monto),0) from  factura_detalle_pago where medio_pago >=7 and id_factura=id_t) as otros, id_ptv FROM     factura_caja AS fc where estado !=2) nm_sel_esp"; 
      if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_sybase))
      { 
          $nmgp_select = "SELECT str_replace (convert(char(10),fec,102), '.', '-') + ' ' + convert(char(8),fec,20), id_ptv, doc_factura, identificacion, nom, valor_bruto, valor_iva, reteiva, reteica, retefuente, efectivo, tdebito, tcredito, otros, impo_consumo, valor_neto, costo, ren, id_t, cliente, centrocost, base_calculo from (SELECT     id_t,    (SELECT razon_social from clientes where id_cliente = fc.cliente) AS nom,     cliente,     identificacion,    date(fecha_fact) as fec,     doc_factura,     centrocost,     usuario,    valor_iva,     valor_neto,     tipo_pago,    base_calculo,     reteiva,     reteica,     retefuente,     tipo_venta,     impo_consumo,    valor_bruto,   (costo_mcia_gravada+costo_mcia_excenta) as costo,  (((valor_neto-valor_iva-(costo_mcia_gravada+costo_mcia_excenta))   /(costo_mcia_gravada+costo_mcia_excenta))*100) as ren,      (select COALESCE(sum(monto),0) from  factura_detalle_pago where medio_pago=1 and id_factura=id_t) as efectivo,     (select COALESCE(sum(monto),0) from  factura_detalle_pago where medio_pago=2 and id_factura=id_t) as tdebito,     (select COALESCE(sum(monto),0) from  factura_detalle_pago where medio_pago=4 and id_factura=id_t) as tcredito,     (select COALESCE(sum(monto),0) from  factura_detalle_pago where medio_pago >=7 and id_factura=id_t) as otros, id_ptv FROM     factura_caja AS fc where estado !=2) nm_sel_esp"; 
      } 
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mysql))
      { 
          $nmgp_select = "SELECT fec, id_ptv, doc_factura, identificacion, nom, valor_bruto, valor_iva, reteiva, reteica, retefuente, efectivo, tdebito, tcredito, otros, impo_consumo, valor_neto, costo, ren, id_t, cliente, centrocost, base_calculo from (SELECT     id_t,    (SELECT razon_social from clientes where id_cliente = fc.cliente) AS nom,     cliente,     identificacion,    date(fecha_fact) as fec,     doc_factura,     centrocost,     usuario,    valor_iva,     valor_neto,     tipo_pago,    base_calculo,     reteiva,     reteica,     retefuente,     tipo_venta,     impo_consumo,    valor_bruto,   (costo_mcia_gravada+costo_mcia_excenta) as costo,  (((valor_neto-valor_iva-(costo_mcia_gravada+costo_mcia_excenta))   /(costo_mcia_gravada+costo_mcia_excenta))*100) as ren,      (select COALESCE(sum(monto),0) from  factura_detalle_pago where medio_pago=1 and id_factura=id_t) as efectivo,     (select COALESCE(sum(monto),0) from  factura_detalle_pago where medio_pago=2 and id_factura=id_t) as tdebito,     (select COALESCE(sum(monto),0) from  factura_detalle_pago where medio_pago=4 and id_factura=id_t) as tcredito,     (select COALESCE(sum(monto),0) from  factura_detalle_pago where medio_pago >=7 and id_factura=id_t) as otros, id_ptv FROM     factura_caja AS fc where estado !=2) nm_sel_esp"; 
      } 
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
      { 
          $nmgp_select = "SELECT convert(char(23),fec,121), id_ptv, doc_factura, identificacion, nom, valor_bruto, valor_iva, reteiva, reteica, retefuente, efectivo, tdebito, tcredito, otros, impo_consumo, valor_neto, costo, ren, id_t, cliente, centrocost, base_calculo from (SELECT     id_t,    (SELECT razon_social from clientes where id_cliente = fc.cliente) AS nom,     cliente,     identificacion,    date(fecha_fact) as fec,     doc_factura,     centrocost,     usuario,    valor_iva,     valor_neto,     tipo_pago,    base_calculo,     reteiva,     reteica,     retefuente,     tipo_venta,     impo_consumo,    valor_bruto,   (costo_mcia_gravada+costo_mcia_excenta) as costo,  (((valor_neto-valor_iva-(costo_mcia_gravada+costo_mcia_excenta))   /(costo_mcia_gravada+costo_mcia_excenta))*100) as ren,      (select COALESCE(sum(monto),0) from  factura_detalle_pago where medio_pago=1 and id_factura=id_t) as efectivo,     (select COALESCE(sum(monto),0) from  factura_detalle_pago where medio_pago=2 and id_factura=id_t) as tdebito,     (select COALESCE(sum(monto),0) from  factura_detalle_pago where medio_pago=4 and id_factura=id_t) as tcredito,     (select COALESCE(sum(monto),0) from  factura_detalle_pago where medio_pago >=7 and id_factura=id_t) as otros, id_ptv FROM     factura_caja AS fc where estado !=2) nm_sel_esp"; 
      } 
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_oracle))
      { 
          $nmgp_select = "SELECT fec, id_ptv, doc_factura, identificacion, nom, valor_bruto, valor_iva, reteiva, reteica, retefuente, efectivo, tdebito, tcredito, otros, impo_consumo, valor_neto, costo, ren, id_t, cliente, centrocost, base_calculo from (SELECT     id_t,    (SELECT razon_social from clientes where id_cliente = fc.cliente) AS nom,     cliente,     identificacion,    date(fecha_fact) as fec,     doc_factura,     centrocost,     usuario,    valor_iva,     valor_neto,     tipo_pago,    base_calculo,     reteiva,     reteica,     retefuente,     tipo_venta,     impo_consumo,    valor_bruto,   (costo_mcia_gravada+costo_mcia_excenta) as costo,  (((valor_neto-valor_iva-(costo_mcia_gravada+costo_mcia_excenta))   /(costo_mcia_gravada+costo_mcia_excenta))*100) as ren,      (select COALESCE(sum(monto),0) from  factura_detalle_pago where medio_pago=1 and id_factura=id_t) as efectivo,     (select COALESCE(sum(monto),0) from  factura_detalle_pago where medio_pago=2 and id_factura=id_t) as tdebito,     (select COALESCE(sum(monto),0) from  factura_detalle_pago where medio_pago=4 and id_factura=id_t) as tcredito,     (select COALESCE(sum(monto),0) from  factura_detalle_pago where medio_pago >=7 and id_factura=id_t) as otros, id_ptv FROM     factura_caja AS fc where estado !=2) nm_sel_esp"; 
       } 
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_informix))
      { 
          $nmgp_select = "SELECT EXTEND(fec, YEAR TO DAY), id_ptv, doc_factura, identificacion, nom, valor_bruto, valor_iva, reteiva, reteica, retefuente, efectivo, tdebito, tcredito, otros, impo_consumo, valor_neto, costo, ren, id_t, cliente, centrocost, base_calculo from (SELECT     id_t,    (SELECT razon_social from clientes where id_cliente = fc.cliente) AS nom,     cliente,     identificacion,    date(fecha_fact) as fec,     doc_factura,     centrocost,     usuario,    valor_iva,     valor_neto,     tipo_pago,    base_calculo,     reteiva,     reteica,     retefuente,     tipo_venta,     impo_consumo,    valor_bruto,   (costo_mcia_gravada+costo_mcia_excenta) as costo,  (((valor_neto-valor_iva-(costo_mcia_gravada+costo_mcia_excenta))   /(costo_mcia_gravada+costo_mcia_excenta))*100) as ren,      (select COALESCE(sum(monto),0) from  factura_detalle_pago where medio_pago=1 and id_factura=id_t) as efectivo,     (select COALESCE(sum(monto),0) from  factura_detalle_pago where medio_pago=2 and id_factura=id_t) as tdebito,     (select COALESCE(sum(monto),0) from  factura_detalle_pago where medio_pago=4 and id_factura=id_t) as tcredito,     (select COALESCE(sum(monto),0) from  factura_detalle_pago where medio_pago >=7 and id_factura=id_t) as otros, id_ptv FROM     factura_caja AS fc where estado !=2) nm_sel_esp"; 
       } 
      else 
      { 
          $nmgp_select = "SELECT fec, id_ptv, doc_factura, identificacion, nom, valor_bruto, valor_iva, reteiva, reteica, retefuente, efectivo, tdebito, tcredito, otros, impo_consumo, valor_neto, costo, ren, id_t, cliente, centrocost, base_calculo from (SELECT     id_t,    (SELECT razon_social from clientes where id_cliente = fc.cliente) AS nom,     cliente,     identificacion,    date(fecha_fact) as fec,     doc_factura,     centrocost,     usuario,    valor_iva,     valor_neto,     tipo_pago,    base_calculo,     reteiva,     reteica,     retefuente,     tipo_venta,     impo_consumo,    valor_bruto,   (costo_mcia_gravada+costo_mcia_excenta) as costo,  (((valor_neto-valor_iva-(costo_mcia_gravada+costo_mcia_excenta))   /(costo_mcia_gravada+costo_mcia_excenta))*100) as ren,      (select COALESCE(sum(monto),0) from  factura_detalle_pago where medio_pago=1 and id_factura=id_t) as efectivo,     (select COALESCE(sum(monto),0) from  factura_detalle_pago where medio_pago=2 and id_factura=id_t) as tdebito,     (select COALESCE(sum(monto),0) from  factura_detalle_pago where medio_pago=4 and id_factura=id_t) as tcredito,     (select COALESCE(sum(monto),0) from  factura_detalle_pago where medio_pago >=7 and id_factura=id_t) as otros, id_ptv FROM     factura_caja AS fc where estado !=2) nm_sel_esp"; 
      } 
      $nmgp_select .= " " . $_SESSION['sc_session'][$this->Ini->sc_page]['grid_retencion_venta']['where_pesq'];
      $nmgp_select_count .= " " . $_SESSION['sc_session'][$this->Ini->sc_page]['grid_retencion_venta']['where_pesq'];
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['grid_retencion_venta']['where_resumo']) && !empty($_SESSION['sc_session'][$this->Ini->sc_page]['grid_retencion_venta']['where_resumo'])) 
      { 
          if (empty($_SESSION['sc_session'][$this->Ini->sc_page]['grid_retencion_venta']['where_pesq'])) 
          { 
              $nmgp_select .= " where " . $_SESSION['sc_session'][$this->Ini->sc_page]['grid_retencion_venta']['where_resumo']; 
              $nmgp_select_count .= " where " . $_SESSION['sc_session'][$this->Ini->sc_page]['grid_retencion_venta']['where_resumo']; 
          } 
          else
          { 
              $nmgp_select .= " and (" . $_SESSION['sc_session'][$this->Ini->sc_page]['grid_retencion_venta']['where_resumo'] . ")"; 
              $nmgp_select_count .= " and (" . $_SESSION['sc_session'][$this->Ini->sc_page]['grid_retencion_venta']['where_resumo'] . ")"; 
          } 
      } 
      $nmgp_order_by = $_SESSION['sc_session'][$this->Ini->sc_page]['grid_retencion_venta']['order_grid'];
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
      if (!$rs->EOF)
      {
         $this->fec = $rs->fields[0] ;  
         $this->id_ptv = $rs->fields[1] ;  
         $this->id_ptv = (string)$this->id_ptv;
         $this->doc_factura = $rs->fields[2] ;  
         $this->identificacion = $rs->fields[3] ;  
         $this->nom = $rs->fields[4] ;  
         $this->valor_bruto = $rs->fields[5] ;  
         $this->valor_bruto =  str_replace(",", ".", $this->valor_bruto);
         $this->valor_bruto = (strpos(strtolower($this->valor_bruto), "e")) ? (float)$this->valor_bruto : $this->valor_bruto; 
         $this->valor_bruto = (string)$this->valor_bruto;
         $this->valor_iva = $rs->fields[6] ;  
         $this->valor_iva =  str_replace(",", ".", $this->valor_iva);
         $this->valor_iva = (strpos(strtolower($this->valor_iva), "e")) ? (float)$this->valor_iva : $this->valor_iva; 
         $this->valor_iva = (string)$this->valor_iva;
         $this->reteiva = $rs->fields[7] ;  
         $this->reteiva =  str_replace(",", ".", $this->reteiva);
         $this->reteiva = (strpos(strtolower($this->reteiva), "e")) ? (float)$this->reteiva : $this->reteiva; 
         $this->reteiva = (string)$this->reteiva;
         $this->reteica = $rs->fields[8] ;  
         $this->reteica =  str_replace(",", ".", $this->reteica);
         $this->reteica = (strpos(strtolower($this->reteica), "e")) ? (float)$this->reteica : $this->reteica; 
         $this->reteica = (string)$this->reteica;
         $this->retefuente = $rs->fields[9] ;  
         $this->retefuente =  str_replace(",", ".", $this->retefuente);
         $this->retefuente = (strpos(strtolower($this->retefuente), "e")) ? (float)$this->retefuente : $this->retefuente; 
         $this->retefuente = (string)$this->retefuente;
         $this->efectivo = $rs->fields[10] ;  
         $this->efectivo =  str_replace(",", ".", $this->efectivo);
         $this->efectivo = (strpos(strtolower($this->efectivo), "e")) ? (float)$this->efectivo : $this->efectivo; 
         $this->efectivo = (string)$this->efectivo;
         $this->tdebito = $rs->fields[11] ;  
         $this->tdebito =  str_replace(",", ".", $this->tdebito);
         $this->tdebito = (strpos(strtolower($this->tdebito), "e")) ? (float)$this->tdebito : $this->tdebito; 
         $this->tdebito = (string)$this->tdebito;
         $this->tcredito = $rs->fields[12] ;  
         $this->tcredito =  str_replace(",", ".", $this->tcredito);
         $this->tcredito = (strpos(strtolower($this->tcredito), "e")) ? (float)$this->tcredito : $this->tcredito; 
         $this->tcredito = (string)$this->tcredito;
         $this->otros = $rs->fields[13] ;  
         $this->otros =  str_replace(",", ".", $this->otros);
         $this->otros = (strpos(strtolower($this->otros), "e")) ? (float)$this->otros : $this->otros; 
         $this->otros = (string)$this->otros;
         $this->impo_consumo = $rs->fields[14] ;  
         $this->impo_consumo =  str_replace(",", ".", $this->impo_consumo);
         $this->impo_consumo = (strpos(strtolower($this->impo_consumo), "e")) ? (float)$this->impo_consumo : $this->impo_consumo; 
         $this->impo_consumo = (string)$this->impo_consumo;
         $this->valor_neto = $rs->fields[15] ;  
         $this->valor_neto =  str_replace(",", ".", $this->valor_neto);
         $this->valor_neto = (strpos(strtolower($this->valor_neto), "e")) ? (float)$this->valor_neto : $this->valor_neto; 
         $this->valor_neto = (string)$this->valor_neto;
         $this->costo = $rs->fields[16] ;  
         $this->costo =  str_replace(",", ".", $this->costo);
         $this->costo = (strpos(strtolower($this->costo), "e")) ? (float)$this->costo : $this->costo; 
         $this->costo = (string)$this->costo;
         $this->ren = $rs->fields[17] ;  
         $this->ren =  str_replace(",", ".", $this->ren);
         $this->ren = (strpos(strtolower($this->ren), "e")) ? (float)$this->ren : $this->ren; 
         $this->ren = (string)$this->ren;
         $this->id_t = $rs->fields[18] ;  
         $this->id_t = (string)$this->id_t;
         $this->cliente = $rs->fields[19] ;  
         $this->cliente = (string)$this->cliente;
         $this->centrocost = $rs->fields[20] ;  
         $this->centrocost = (string)$this->centrocost;
         $this->base_calculo = $rs->fields[21] ;  
         $this->base_calculo =  str_replace(",", ".", $this->base_calculo);
         $this->base_calculo = (strpos(strtolower($this->base_calculo), "e")) ? (float)$this->base_calculo : $this->base_calculo; 
         $this->base_calculo = (string)$this->base_calculo;
   $_SESSION['scriptcase']['grid_retencion_venta']['contr_erro'] = 'on';
 ?>
<link rel="stylesheet" type="text/css" href="<?php echo sc_url_library('prj', 'paceJS', 'pace/themes/blue/pace-theme-center-circle.css'); ?>" />

<script data_pace-options='{"ghosTime", 2000}' src="<?php echo sc_url_library('prj', 'paceJS','pace/pace.js');?>"></script>

<?php
$_SESSION['scriptcase']['grid_retencion_venta']['contr_erro'] = 'off';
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
         $this->fec = $rs->fields[0] ;  
         $this->id_ptv = $rs->fields[1] ;  
         $this->id_ptv = (string)$this->id_ptv;
         $this->doc_factura = $rs->fields[2] ;  
         $this->identificacion = $rs->fields[3] ;  
         $this->nom = $rs->fields[4] ;  
         $this->valor_bruto = $rs->fields[5] ;  
         $this->valor_bruto =  str_replace(",", ".", $this->valor_bruto);
         $this->valor_bruto = (strpos(strtolower($this->valor_bruto), "e")) ? (float)$this->valor_bruto : $this->valor_bruto; 
         $this->valor_bruto = (string)$this->valor_bruto;
         $this->valor_iva = $rs->fields[6] ;  
         $this->valor_iva =  str_replace(",", ".", $this->valor_iva);
         $this->valor_iva = (strpos(strtolower($this->valor_iva), "e")) ? (float)$this->valor_iva : $this->valor_iva; 
         $this->valor_iva = (string)$this->valor_iva;
         $this->reteiva = $rs->fields[7] ;  
         $this->reteiva =  str_replace(",", ".", $this->reteiva);
         $this->reteiva = (strpos(strtolower($this->reteiva), "e")) ? (float)$this->reteiva : $this->reteiva; 
         $this->reteiva = (string)$this->reteiva;
         $this->reteica = $rs->fields[8] ;  
         $this->reteica =  str_replace(",", ".", $this->reteica);
         $this->reteica = (strpos(strtolower($this->reteica), "e")) ? (float)$this->reteica : $this->reteica; 
         $this->reteica = (string)$this->reteica;
         $this->retefuente = $rs->fields[9] ;  
         $this->retefuente =  str_replace(",", ".", $this->retefuente);
         $this->retefuente = (strpos(strtolower($this->retefuente), "e")) ? (float)$this->retefuente : $this->retefuente; 
         $this->retefuente = (string)$this->retefuente;
         $this->efectivo = $rs->fields[10] ;  
         $this->efectivo =  str_replace(",", ".", $this->efectivo);
         $this->efectivo = (strpos(strtolower($this->efectivo), "e")) ? (float)$this->efectivo : $this->efectivo; 
         $this->efectivo = (string)$this->efectivo;
         $this->tdebito = $rs->fields[11] ;  
         $this->tdebito =  str_replace(",", ".", $this->tdebito);
         $this->tdebito = (strpos(strtolower($this->tdebito), "e")) ? (float)$this->tdebito : $this->tdebito; 
         $this->tdebito = (string)$this->tdebito;
         $this->tcredito = $rs->fields[12] ;  
         $this->tcredito =  str_replace(",", ".", $this->tcredito);
         $this->tcredito = (strpos(strtolower($this->tcredito), "e")) ? (float)$this->tcredito : $this->tcredito; 
         $this->tcredito = (string)$this->tcredito;
         $this->otros = $rs->fields[13] ;  
         $this->otros =  str_replace(",", ".", $this->otros);
         $this->otros = (strpos(strtolower($this->otros), "e")) ? (float)$this->otros : $this->otros; 
         $this->otros = (string)$this->otros;
         $this->impo_consumo = $rs->fields[14] ;  
         $this->impo_consumo =  str_replace(",", ".", $this->impo_consumo);
         $this->impo_consumo = (strpos(strtolower($this->impo_consumo), "e")) ? (float)$this->impo_consumo : $this->impo_consumo; 
         $this->impo_consumo = (string)$this->impo_consumo;
         $this->valor_neto = $rs->fields[15] ;  
         $this->valor_neto =  str_replace(",", ".", $this->valor_neto);
         $this->valor_neto = (strpos(strtolower($this->valor_neto), "e")) ? (float)$this->valor_neto : $this->valor_neto; 
         $this->valor_neto = (string)$this->valor_neto;
         $this->costo = $rs->fields[16] ;  
         $this->costo =  str_replace(",", ".", $this->costo);
         $this->costo = (strpos(strtolower($this->costo), "e")) ? (float)$this->costo : $this->costo; 
         $this->costo = (string)$this->costo;
         $this->ren = $rs->fields[17] ;  
         $this->ren =  str_replace(",", ".", $this->ren);
         $this->ren = (strpos(strtolower($this->ren), "e")) ? (float)$this->ren : $this->ren; 
         $this->ren = (string)$this->ren;
         $this->id_t = $rs->fields[18] ;  
         $this->id_t = (string)$this->id_t;
         $this->cliente = $rs->fields[19] ;  
         $this->cliente = (string)$this->cliente;
         $this->centrocost = $rs->fields[20] ;  
         $this->centrocost = (string)$this->centrocost;
         $this->base_calculo = $rs->fields[21] ;  
         $this->base_calculo =  str_replace(",", ".", $this->base_calculo);
         $this->base_calculo = (strpos(strtolower($this->base_calculo), "e")) ? (float)$this->base_calculo : $this->base_calculo; 
         $this->base_calculo = (string)$this->base_calculo;
         //----- lookup - id_ptv
         $this->look_id_ptv = $this->id_ptv; 
         $this->Lookup->lookup_id_ptv($this->look_id_ptv, $this->id_ptv) ; 
         $this->look_id_ptv = ($this->look_id_ptv == "&nbsp;") ? "" : $this->look_id_ptv; 
         $this->sc_proc_grid = true; 
         foreach ($_SESSION['sc_session'][$this->Ini->sc_page]['grid_retencion_venta']['field_order'] as $Cada_col)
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
      if(isset($_SESSION['sc_session'][$this->Ini->sc_page]['grid_retencion_venta']['export_sel_columns']['field_order']))
      {
          $_SESSION['sc_session'][$this->Ini->sc_page]['grid_retencion_venta']['field_order'] = $_SESSION['sc_session'][$this->Ini->sc_page]['grid_retencion_venta']['export_sel_columns']['field_order'];
          unset($_SESSION['sc_session'][$this->Ini->sc_page]['grid_retencion_venta']['export_sel_columns']['field_order']);
      }
      if(isset($_SESSION['sc_session'][$this->Ini->sc_page]['grid_retencion_venta']['export_sel_columns']['usr_cmp_sel']))
      {
          $_SESSION['sc_session'][$this->Ini->sc_page]['grid_retencion_venta']['usr_cmp_sel'] = $_SESSION['sc_session'][$this->Ini->sc_page]['grid_retencion_venta']['export_sel_columns']['usr_cmp_sel'];
          unset($_SESSION['sc_session'][$this->Ini->sc_page]['grid_retencion_venta']['export_sel_columns']['usr_cmp_sel']);
      }
      $rs->Close();
   }
   //----- fec
   function NM_export_fec()
   {
         $conteudo_x =  $this->fec;
         nm_conv_limpa_dado($conteudo_x, "YYYY-MM-DD");
         if (is_numeric($conteudo_x) && strlen($conteudo_x) > 0) 
         { 
             $this->nm_data->SetaData($this->fec, "YYYY-MM-DD  ");
             $this->fec = $this->nm_data->FormataSaida($this->nm_data->FormatRegion("DT", "ddmmaaaa"));
         } 
         if (!NM_is_utf8($this->fec))
         {
             $this->fec = sc_convert_encoding($this->fec, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
         $this->fec = str_replace('<', '&lt;', $this->fec);
         $this->fec = str_replace('>', '&gt;', $this->fec);
         $this->Texto_tag .= "<td>" . $this->fec . "</td>\r\n";
   }
   //----- id_ptv
   function NM_export_id_ptv()
   {
         $this->look_id_ptv = html_entity_decode($this->look_id_ptv, ENT_COMPAT, $_SESSION['scriptcase']['charset']);
         $this->look_id_ptv = strip_tags($this->look_id_ptv);
         if (!NM_is_utf8($this->look_id_ptv))
         {
             $this->look_id_ptv = sc_convert_encoding($this->look_id_ptv, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
         $this->look_id_ptv = str_replace('<', '&lt;', $this->look_id_ptv);
         $this->look_id_ptv = str_replace('>', '&gt;', $this->look_id_ptv);
         $this->Texto_tag .= "<td>" . $this->look_id_ptv . "</td>\r\n";
   }
   //----- doc_factura
   function NM_export_doc_factura()
   {
         $this->doc_factura = html_entity_decode($this->doc_factura, ENT_COMPAT, $_SESSION['scriptcase']['charset']);
         $this->doc_factura = strip_tags($this->doc_factura);
         if (!NM_is_utf8($this->doc_factura))
         {
             $this->doc_factura = sc_convert_encoding($this->doc_factura, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
         $this->doc_factura = str_replace('<', '&lt;', $this->doc_factura);
         $this->doc_factura = str_replace('>', '&gt;', $this->doc_factura);
         $this->Texto_tag .= "<td>" . $this->doc_factura . "</td>\r\n";
   }
   //----- identificacion
   function NM_export_identificacion()
   {
         $this->identificacion = html_entity_decode($this->identificacion, ENT_COMPAT, $_SESSION['scriptcase']['charset']);
         $this->identificacion = strip_tags($this->identificacion);
         if (!NM_is_utf8($this->identificacion))
         {
             $this->identificacion = sc_convert_encoding($this->identificacion, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
         $this->identificacion = str_replace('<', '&lt;', $this->identificacion);
         $this->identificacion = str_replace('>', '&gt;', $this->identificacion);
         $this->Texto_tag .= "<td>" . $this->identificacion . "</td>\r\n";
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
   //----- valor_bruto
   function NM_export_valor_bruto()
   {
         nmgp_Form_Num_Val($this->valor_bruto, $_SESSION['scriptcase']['reg_conf']['grup_val'], $_SESSION['scriptcase']['reg_conf']['dec_val'], "2", "S", "2", "", "V:" . $_SESSION['scriptcase']['reg_conf']['monet_f_pos'] . ":" . $_SESSION['scriptcase']['reg_conf']['monet_f_neg'], $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['unid_mont_group_digit']) ; 
         if (!NM_is_utf8($this->valor_bruto))
         {
             $this->valor_bruto = sc_convert_encoding($this->valor_bruto, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
         $this->valor_bruto = str_replace('<', '&lt;', $this->valor_bruto);
         $this->valor_bruto = str_replace('>', '&gt;', $this->valor_bruto);
         $this->Texto_tag .= "<td>" . $this->valor_bruto . "</td>\r\n";
   }
   //----- valor_iva
   function NM_export_valor_iva()
   {
         nmgp_Form_Num_Val($this->valor_iva, $_SESSION['scriptcase']['reg_conf']['grup_val'], $_SESSION['scriptcase']['reg_conf']['dec_val'], "2", "S", "2", "", "V:" . $_SESSION['scriptcase']['reg_conf']['monet_f_pos'] . ":" . $_SESSION['scriptcase']['reg_conf']['monet_f_neg'], $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['unid_mont_group_digit']) ; 
         if (!NM_is_utf8($this->valor_iva))
         {
             $this->valor_iva = sc_convert_encoding($this->valor_iva, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
         $this->valor_iva = str_replace('<', '&lt;', $this->valor_iva);
         $this->valor_iva = str_replace('>', '&gt;', $this->valor_iva);
         $this->Texto_tag .= "<td>" . $this->valor_iva . "</td>\r\n";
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
   //----- efectivo
   function NM_export_efectivo()
   {
         nmgp_Form_Num_Val($this->efectivo, $_SESSION['scriptcase']['reg_conf']['grup_val'], $_SESSION['scriptcase']['reg_conf']['dec_val'], "2", "S", "2", "", "V:" . $_SESSION['scriptcase']['reg_conf']['monet_f_pos'] . ":" . $_SESSION['scriptcase']['reg_conf']['monet_f_neg'], $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['unid_mont_group_digit']) ; 
         if (!NM_is_utf8($this->efectivo))
         {
             $this->efectivo = sc_convert_encoding($this->efectivo, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
         $this->efectivo = str_replace('<', '&lt;', $this->efectivo);
         $this->efectivo = str_replace('>', '&gt;', $this->efectivo);
         $this->Texto_tag .= "<td>" . $this->efectivo . "</td>\r\n";
   }
   //----- tdebito
   function NM_export_tdebito()
   {
         nmgp_Form_Num_Val($this->tdebito, $_SESSION['scriptcase']['reg_conf']['grup_val'], $_SESSION['scriptcase']['reg_conf']['dec_val'], "2", "S", "2", "", "V:" . $_SESSION['scriptcase']['reg_conf']['monet_f_pos'] . ":" . $_SESSION['scriptcase']['reg_conf']['monet_f_neg'], $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['unid_mont_group_digit']) ; 
         if (!NM_is_utf8($this->tdebito))
         {
             $this->tdebito = sc_convert_encoding($this->tdebito, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
         $this->tdebito = str_replace('<', '&lt;', $this->tdebito);
         $this->tdebito = str_replace('>', '&gt;', $this->tdebito);
         $this->Texto_tag .= "<td>" . $this->tdebito . "</td>\r\n";
   }
   //----- tcredito
   function NM_export_tcredito()
   {
         nmgp_Form_Num_Val($this->tcredito, $_SESSION['scriptcase']['reg_conf']['grup_val'], $_SESSION['scriptcase']['reg_conf']['dec_val'], "2", "S", "2", "", "V:" . $_SESSION['scriptcase']['reg_conf']['monet_f_pos'] . ":" . $_SESSION['scriptcase']['reg_conf']['monet_f_neg'], $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['unid_mont_group_digit']) ; 
         if (!NM_is_utf8($this->tcredito))
         {
             $this->tcredito = sc_convert_encoding($this->tcredito, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
         $this->tcredito = str_replace('<', '&lt;', $this->tcredito);
         $this->tcredito = str_replace('>', '&gt;', $this->tcredito);
         $this->Texto_tag .= "<td>" . $this->tcredito . "</td>\r\n";
   }
   //----- otros
   function NM_export_otros()
   {
         nmgp_Form_Num_Val($this->otros, $_SESSION['scriptcase']['reg_conf']['grup_val'], $_SESSION['scriptcase']['reg_conf']['dec_val'], "2", "S", "2", "", "V:" . $_SESSION['scriptcase']['reg_conf']['monet_f_pos'] . ":" . $_SESSION['scriptcase']['reg_conf']['monet_f_neg'], $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['unid_mont_group_digit']) ; 
         if (!NM_is_utf8($this->otros))
         {
             $this->otros = sc_convert_encoding($this->otros, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
         $this->otros = str_replace('<', '&lt;', $this->otros);
         $this->otros = str_replace('>', '&gt;', $this->otros);
         $this->Texto_tag .= "<td>" . $this->otros . "</td>\r\n";
   }
   //----- impo_consumo
   function NM_export_impo_consumo()
   {
         nmgp_Form_Num_Val($this->impo_consumo, $_SESSION['scriptcase']['reg_conf']['grup_val'], $_SESSION['scriptcase']['reg_conf']['dec_val'], "2", "S", "2", "", "V:" . $_SESSION['scriptcase']['reg_conf']['monet_f_pos'] . ":" . $_SESSION['scriptcase']['reg_conf']['monet_f_neg'], $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['unid_mont_group_digit']) ; 
         if (!NM_is_utf8($this->impo_consumo))
         {
             $this->impo_consumo = sc_convert_encoding($this->impo_consumo, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
         $this->impo_consumo = str_replace('<', '&lt;', $this->impo_consumo);
         $this->impo_consumo = str_replace('>', '&gt;', $this->impo_consumo);
         $this->Texto_tag .= "<td>" . $this->impo_consumo . "</td>\r\n";
   }
   //----- valor_neto
   function NM_export_valor_neto()
   {
         nmgp_Form_Num_Val($this->valor_neto, $_SESSION['scriptcase']['reg_conf']['grup_val'], $_SESSION['scriptcase']['reg_conf']['dec_val'], "2", "S", "2", "", "V:" . $_SESSION['scriptcase']['reg_conf']['monet_f_pos'] . ":" . $_SESSION['scriptcase']['reg_conf']['monet_f_neg'], $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['unid_mont_group_digit']) ; 
         if (!NM_is_utf8($this->valor_neto))
         {
             $this->valor_neto = sc_convert_encoding($this->valor_neto, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
         $this->valor_neto = str_replace('<', '&lt;', $this->valor_neto);
         $this->valor_neto = str_replace('>', '&gt;', $this->valor_neto);
         $this->Texto_tag .= "<td>" . $this->valor_neto . "</td>\r\n";
   }
   //----- costo
   function NM_export_costo()
   {
         nmgp_Form_Num_Val($this->costo, $_SESSION['scriptcase']['reg_conf']['grup_val'], $_SESSION['scriptcase']['reg_conf']['dec_val'], "2", "S", "2", "", "V:" . $_SESSION['scriptcase']['reg_conf']['monet_f_pos'] . ":" . $_SESSION['scriptcase']['reg_conf']['monet_f_neg'], $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['unid_mont_group_digit']) ; 
         if (!NM_is_utf8($this->costo))
         {
             $this->costo = sc_convert_encoding($this->costo, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
         $this->costo = str_replace('<', '&lt;', $this->costo);
         $this->costo = str_replace('>', '&gt;', $this->costo);
         $this->Texto_tag .= "<td>" . $this->costo . "</td>\r\n";
   }
   //----- ren
   function NM_export_ren()
   {
         nmgp_Form_Num_Val($this->ren, $_SESSION['scriptcase']['reg_conf']['grup_val'], $_SESSION['scriptcase']['reg_conf']['dec_val'], "2", "S", "2", "", "V:" . $_SESSION['scriptcase']['reg_conf']['monet_f_pos'] . ":" . $_SESSION['scriptcase']['reg_conf']['monet_f_neg'], $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['unid_mont_group_digit']) ; 
         if (!NM_is_utf8($this->ren))
         {
             $this->ren = sc_convert_encoding($this->ren, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
         $this->ren = str_replace('<', '&lt;', $this->ren);
         $this->ren = str_replace('>', '&gt;', $this->ren);
         $this->Texto_tag .= "<td>" . $this->ren . "</td>\r\n";
   }
   //----- id_t
   function NM_export_id_t()
   {
         nmgp_Form_Num_Val($this->id_t, $_SESSION['scriptcase']['reg_conf']['grup_num'], $_SESSION['scriptcase']['reg_conf']['dec_num'], "0", "S", "2", "", "N:" . $_SESSION['scriptcase']['reg_conf']['neg_num'] , $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['num_group_digit']) ; 
         if (!NM_is_utf8($this->id_t))
         {
             $this->id_t = sc_convert_encoding($this->id_t, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
         $this->id_t = str_replace('<', '&lt;', $this->id_t);
         $this->id_t = str_replace('>', '&gt;', $this->id_t);
         $this->Texto_tag .= "<td>" . $this->id_t . "</td>\r\n";
   }
   //----- cliente
   function NM_export_cliente()
   {
         nmgp_Form_Num_Val($this->cliente, $_SESSION['scriptcase']['reg_conf']['grup_num'], $_SESSION['scriptcase']['reg_conf']['dec_num'], "0", "S", "2", "", "N:" . $_SESSION['scriptcase']['reg_conf']['neg_num'] , $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['num_group_digit']) ; 
         if (!NM_is_utf8($this->cliente))
         {
             $this->cliente = sc_convert_encoding($this->cliente, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
         $this->cliente = str_replace('<', '&lt;', $this->cliente);
         $this->cliente = str_replace('>', '&gt;', $this->cliente);
         $this->Texto_tag .= "<td>" . $this->cliente . "</td>\r\n";
   }
   function xls_sub_cons_copy_label($row)
   {
       if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['grid_retencion_venta']['nolabel']) || $_SESSION['sc_session'][$this->Ini->sc_page]['grid_retencion_venta']['nolabel'])
       {
           foreach ($this->arr_export['label'] as $col => $dados)
           {
               $this->arr_export['lines'][$row][$col] = $dados;
           }
       }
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
      unset($_SESSION['sc_session'][$this->Ini->sc_page]['grid_retencion_venta']['rtf_file']);
      if (is_file($this->Ini->root . $this->Ini->path_imag_temp . "/" . $this->Arquivo))
      {
          $_SESSION['sc_session'][$this->Ini->sc_page]['grid_retencion_venta']['rtf_file'] = $this->Ini->root . $this->Ini->path_imag_temp . "/" . $this->Arquivo;
      }
      $path_doc_md5 = md5($this->Ini->path_imag_temp . "/" . $this->Arquivo);
      $_SESSION['sc_session'][$this->Ini->sc_page]['grid_retencion_venta'][$path_doc_md5][0] = $this->Ini->path_imag_temp . "/" . $this->Arquivo;
      $_SESSION['sc_session'][$this->Ini->sc_page]['grid_retencion_venta'][$path_doc_md5][1] = $this->Tit_doc;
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
      unset($_SESSION['sc_session'][$this->Ini->sc_page]['grid_retencion_venta']['rtf_file']);
      if (is_file($this->Ini->root . $this->Ini->path_imag_temp . "/" . $this->Arquivo))
      {
          $_SESSION['sc_session'][$this->Ini->sc_page]['grid_retencion_venta']['rtf_file'] = $this->Ini->root . $this->Ini->path_imag_temp . "/" . $this->Arquivo;
      }
      $path_doc_md5 = md5($this->Ini->path_imag_temp . "/" . $this->Arquivo);
      $_SESSION['sc_session'][$this->Ini->sc_page]['grid_retencion_venta'][$path_doc_md5][0] = $this->Ini->path_imag_temp . "/" . $this->Arquivo;
      $_SESSION['sc_session'][$this->Ini->sc_page]['grid_retencion_venta'][$path_doc_md5][1] = $this->Tit_doc;
?>
<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN"
            "http://www.w3.org/TR/1999/REC-html401-19991224/loose.dtd">
<HTML<?php echo $_SESSION['scriptcase']['reg_conf']['html_dir'] ?>>
<HEAD>
 <TITLE>Listado factura venta :: RTF</TITLE>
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
<form name="Fdown" method="get" action="grid_retencion_venta_download.php" target="_blank" style="display: none"> 
<input type="hidden" name="script_case_init" value="<?php echo NM_encode_input($this->Ini->sc_page); ?>"> 
<input type="hidden" name="nm_tit_doc" value="grid_retencion_venta"> 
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
