<?php

class grid_retencion_venta_xml
{
   var $Db;
   var $Erro;
   var $Ini;
   var $Lookup;
   var $nm_data;

   var $Arquivo;
   var $Arquivo_view;
   var $Tit_doc;
   var $sc_proc_grid; 
   var $NM_cmp_hidden = array();
   var $count_ger;
   var $sum_valor_bruto;
   var $sum_valor_iva;
   var $sum_reteiva;
   var $sum_reteica;
   var $sum_retefuente;
   var $sum_efectivo;
   var $sum_tdebito;
   var $sum_tcredito;
   var $sum_otros;
   var $sum_impo_consumo;
   var $sum_valor_neto;
   var $sum_costo;

   //---- 
   function __construct()
   {
      $this->nm_data   = new nm_data("es");
   }

   //---- 
   function monta_xml()
   {
      $this->inicializa_vars();
      $this->grava_arquivo();
      if (!$_SESSION['sc_session'][$this->Ini->sc_page]['grid_retencion_venta']['embutida'])
      {
          if ($this->Ini->sc_export_ajax)
          {
              $this->Arr_result['file_export']  = NM_charset_to_utf8($this->Xml_f);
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
      else
      {
          $_SESSION['sc_session'][$this->Ini->sc_page]['grid_retencion_venta']['opcao'] = "";
      }
   }

   //----- 
   function inicializa_vars()
   {
      global $nm_lang;
      $dir_raiz          = strrpos($_SERVER['PHP_SELF'],"/") ;  
      $dir_raiz          = substr($_SERVER['PHP_SELF'], 0, $dir_raiz + 1) ;  
      $this->New_Format  = true;
      $this->Xml_tag_label = false;
      $this->Tem_xml_res = false;
      $this->Xml_password = "";
      if (isset($_REQUEST['nm_xml_tag']) && !empty($_REQUEST['nm_xml_tag']))
      {
          $this->New_Format = ($_REQUEST['nm_xml_tag'] == "tag") ? true : false;
      }
      if (isset($_REQUEST['nm_xml_label']) && !empty($_REQUEST['nm_xml_label']))
      {
          $this->Xml_tag_label = ($_REQUEST['nm_xml_label'] == "S") ? true : false;
      }
      $this->Tem_xml_res  = true;
      if (isset($_REQUEST['SC_module_export']) && $_REQUEST['SC_module_export'] != "")
      { 
          $this->Tem_xml_res = (strpos(" " . $_REQUEST['SC_module_export'], "resume") !== false) ? true : false;
      } 
      if ($_SESSION['sc_session'][$this->Ini->sc_page]['grid_retencion_venta']['SC_Ind_Groupby'] == "_NM_SC_")
      {
          $this->Tem_xml_res  = false;
      }
      if ($_SESSION['sc_session'][$this->Ini->sc_page]['grid_retencion_venta']['SC_Ind_Groupby'] == "sc_free_group_by" && empty($_SESSION['sc_session'][$this->Ini->sc_page]['grid_retencion_venta']['SC_Gb_Free_cmp']))
      {
          $this->Tem_xml_res  = false;
      }
      if ($_SESSION['sc_session'][$this->Ini->sc_page]['grid_retencion_venta']['embutida'] && isset($_SESSION['sc_session'][$this->Ini->sc_page]['grid_retencion_venta']['xml_label']))
      {
          $this->Xml_tag_label = $_SESSION['sc_session'][$this->Ini->sc_page]['grid_retencion_venta']['xml_label'];
          $this->New_Format    = true;
      }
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
      if (!$_SESSION['sc_session'][$this->Ini->sc_page]['grid_retencion_venta']['embutida'] && !$this->Ini->sc_export_ajax) {
          require_once($this->Ini->path_lib_php . "/sc_progress_bar.php");
          $this->pb = new scProgressBar();
          $this->pb->setRoot($this->Ini->root);
          $this->pb->setDir($_SESSION['scriptcase']['grid_retencion_venta']['glo_nm_path_imag_temp'] . "/");
          $this->pb->setProgressbarMd5($_GET['pbmd5']);
          $this->pb->initialize();
          $this->pb->setReturnUrl("./");
          $this->pb->setReturnOption($_SESSION['sc_session'][$this->Ini->sc_page]['grid_retencion_venta']['xml_return']);
          if ($this->Tem_xml_res) {
              $PB_plus = intval ($this->count_ger * 0.04);
              $PB_plus = ($PB_plus < 2) ? 2 : $PB_plus;
          }
          else {
              $PB_plus = intval ($this->count_ger * 0.02);
              $PB_plus = ($PB_plus < 1) ? 1 : $PB_plus;
          }
          $PB_tot = $this->count_ger + $PB_plus;
          $this->PB_dif = $PB_tot - $this->count_ger;
          $this->pb->setTotalSteps($PB_tot);
      }
      $this->nm_data    = new nm_data("es");
      $this->Arquivo      = "sc_xml";
      $this->Arquivo     .= "_" . date("YmdHis") . "_" . rand(0, 1000);
      $this->Arq_zip      = $this->Arquivo . "_grid_retencion_venta.zip";
      $this->Arquivo     .= "_grid_retencion_venta";
      $this->Arquivo_view = $this->Arquivo . "_view.xml";
      $this->Arquivo     .= ".xml";
      $this->Tit_doc      = "grid_retencion_venta.xml";
      $this->Tit_zip      = "grid_retencion_venta.zip";
      $this->Grava_view   = false;
      if (strtolower($_SESSION['scriptcase']['charset']) != strtolower($_SESSION['scriptcase']['charset_html']))
      {
          $this->Grava_view = true;
      }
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
   function grava_arquivo()
   {
      global $nm_lang;
      global $nm_nada, $nm_lang;

      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->sc_proc_grid = false; 
      $nm_raiz_img  = ""; 
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['grid_retencion_venta']['xml_name']))
      {
          $this->Arquivo = $_SESSION['sc_session'][$this->Ini->sc_page]['grid_retencion_venta']['xml_name'];
          $this->Arq_zip = $_SESSION['sc_session'][$this->Ini->sc_page]['grid_retencion_venta']['xml_name'];
          $this->Tit_doc = $_SESSION['sc_session'][$this->Ini->sc_page]['grid_retencion_venta']['xml_name'];
          $Pos = strrpos($_SESSION['sc_session'][$this->Ini->sc_page]['grid_retencion_venta']['xml_name'], ".");
          if ($Pos !== false) {
              $this->Arq_zip = substr($_SESSION['sc_session'][$this->Ini->sc_page]['grid_retencion_venta']['xml_name'], 0, $Pos);
          }
          $this->Arq_zip .= ".zip";
          $this->Tit_zip  = $this->Arq_zip;
          unset($_SESSION['sc_session'][$this->Ini->sc_page]['grid_retencion_venta']['xml_name']);
      }
      if (!$this->Grava_view)
      {
          $this->Arquivo_view = $this->Arquivo;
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

      if (!$_SESSION['sc_session'][$this->Ini->sc_page]['grid_retencion_venta']['embutida'])
      { 
          $xml_charset = $_SESSION['scriptcase']['charset'];
          $this->Xml_f = $this->Ini->root . $this->Ini->path_imag_temp . "/" . $this->Arquivo;
          $this->Zip_f = $this->Ini->root . $this->Ini->path_imag_temp . "/" . $this->Arq_zip;
          $xml_f = fopen($this->Ini->root . $this->Ini->path_imag_temp . "/" . $this->Arquivo, "w");
          fwrite($xml_f, "<?xml version=\"1.0\" encoding=\"$xml_charset\" ?>\r\n");
          fwrite($xml_f, "<root>\r\n");
          if ($this->Grava_view)
          {
              $xml_charset_v = $_SESSION['scriptcase']['charset_html'];
              $xml_v         = fopen($this->Ini->root . $this->Ini->path_imag_temp . "/" . $this->Arquivo_view, "w");
              fwrite($xml_v, "<?xml version=\"1.0\" encoding=\"$xml_charset_v\" ?>\r\n");
              fwrite($xml_v, "<root>\r\n");
          }
      }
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
      $this->xml_registro = "";
      $PB_tot = (isset($this->count_ger) && $this->count_ger > 0) ? "/" . $this->count_ger : "";
      while (!$rs->EOF)
      {
         $this->SC_seq_register++;
         if (!$_SESSION['sc_session'][$this->Ini->sc_page]['grid_retencion_venta']['embutida'] && !$this->Ini->sc_export_ajax) {
             $Mens_bar = $this->Ini->Nm_lang['lang_othr_prcs'];
             if ($_SESSION['scriptcase']['charset'] != "UTF-8") {
                 $Mens_bar = sc_convert_encoding($Mens_bar, "UTF-8", $_SESSION['scriptcase']['charset']);
             }
             $this->pb->setProgressbarMessage($Mens_bar . ": " . $this->SC_seq_register . $PB_tot);
             $this->pb->addSteps(1);
         }
         if ($_SESSION['sc_session'][$this->Ini->sc_page]['grid_retencion_venta']['embutida'])
         { 
             $this->xml_registro .= "<" . $_SESSION['sc_session'][$this->Ini->sc_page]['grid_retencion_venta']['embutida_tit'] . ">\r\n";
         }
         elseif ($this->New_Format)
         {
             $this->xml_registro = "<grid_retencion_venta>\r\n";
         }
         else
         {
             $this->xml_registro = "<grid_retencion_venta";
         }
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
         if ($_SESSION['sc_session'][$this->Ini->sc_page]['grid_retencion_venta']['embutida'])
         { 
             $this->xml_registro .= "</" . $_SESSION['sc_session'][$this->Ini->sc_page]['grid_retencion_venta']['embutida_tit'] . ">\r\n";
         }
         elseif ($this->New_Format)
         {
             $this->xml_registro .= "</grid_retencion_venta>\r\n";
         }
         else
         {
             $this->xml_registro .= " />\r\n";
         }
         if (!$_SESSION['sc_session'][$this->Ini->sc_page]['grid_retencion_venta']['embutida'])
         { 
             fwrite($xml_f, $this->xml_registro);
             if ($this->Grava_view)
             {
                fwrite($xml_v, $this->xml_registro);
             }
         }
         $rs->MoveNext();
      }
      if ($_SESSION['sc_session'][$this->Ini->sc_page]['grid_retencion_venta']['embutida'])
      { 
          if (!$this->New_Format)
          {
              $this->xml_registro = "";
          }
          $_SESSION['scriptcase']['export_return'] = $this->xml_registro;
      }
      else
      { 
          fwrite($xml_f, "</root>");
          fclose($xml_f);
          if ($this->Grava_view)
          {
             fwrite($xml_v, "</root>");
             fclose($xml_v);
          }
          if ($this->Tem_xml_res)
          { 
              if (!$this->Ini->sc_export_ajax) {
                  $this->PB_dif = intval ($this->PB_dif / 2);
                  $Mens_bar  = $this->Ini->Nm_lang['lang_othr_prcs'];
                  $Mens_smry = $this->Ini->Nm_lang['lang_othr_smry_titl'];
                  if ($_SESSION['scriptcase']['charset'] != "UTF-8") {
                      $Mens_bar  = sc_convert_encoding($Mens_bar, "UTF-8", $_SESSION['scriptcase']['charset']);
                      $Mens_smry = sc_convert_encoding($Mens_smry, "UTF-8", $_SESSION['scriptcase']['charset']);
                  }
                  $this->pb->setProgressbarMessage($Mens_bar . ": " . $Mens_smry);
                  $this->pb->addSteps($this->PB_dif);
              }
              require_once($this->Ini->path_aplicacao . "grid_retencion_venta_res_xml.class.php");
              $this->Res = new grid_retencion_venta_res_xml();
              $this->prep_modulos("Res");
              $_SESSION['sc_session'][$this->Ini->sc_page]['grid_retencion_venta']['xml_res_grid'] = true;
              $this->Res->monta_xml();
          } 
          if (!$this->Ini->sc_export_ajax) {
              $Mens_bar = $this->Ini->Nm_lang['lang_btns_export_finished'];
              if ($_SESSION['scriptcase']['charset'] != "UTF-8") {
                  $Mens_bar = sc_convert_encoding($Mens_bar, "UTF-8", $_SESSION['scriptcase']['charset']);
              }
              $this->pb->setProgressbarMessage($Mens_bar);
              $this->pb->addSteps($this->PB_dif);
          }
          if ($this->Xml_password != "" || $this->Tem_xml_res)
          { 
              $str_zip    = "";
              $Parm_pass  = ($this->Xml_password != "") ? " -p" : "";
              $Zip_f      = (FALSE !== strpos($this->Zip_f, ' ')) ? " \"" . $this->Zip_f . "\"" :  $this->Zip_f;
              $Arq_input  = (FALSE !== strpos($this->Xml_f, ' ')) ? " \"" . $this->Xml_f . "\"" :  $this->Xml_f;
              if (is_file($Zip_f)) {
                  unlink($Zip_f);
              }
              if (FALSE !== strpos(strtolower(php_uname()), 'windows')) 
              {
                  chdir($this->Ini->path_third . "/zip/windows");
                  $str_zip = "zip.exe " . strtoupper($Parm_pass) . " -j " . $this->Xml_password . " " . $Zip_f . " " . $Arq_input;
              }
              elseif (FALSE !== strpos(strtolower(php_uname()), 'linux')) 
              {
                  if (FALSE !== strpos(strtolower(php_uname()), 'i686')) 
                  {
                      chdir($this->Ini->path_third . "/zip/linux-i386/bin");
                  }
                  else
                  {
                      chdir($this->Ini->path_third . "/zip/linux-amd64/bin");
                  }
                  $str_zip = "./7za " . $Parm_pass . $this->Xml_password . " a " . $Zip_f . " " . $Arq_input;
              }
              elseif (FALSE !== strpos(strtolower(php_uname()), 'darwin'))
              {
                  chdir($this->Ini->path_third . "/zip/mac/bin");
                  $str_zip = "./7za " . $Parm_pass . $this->Xml_password . " a " . $Zip_f . " " . $Arq_input;
              }
              if (!empty($str_zip)) {
                  exec($str_zip);
              }
              // ----- ZIP log
              $fp = @fopen(str_replace(".zip", "", $Zip_f) . '.log', 'w');
              if ($fp)
              {
                  @fwrite($fp, $str_zip . "\r\n\r\n");
                  @fclose($fp);
              }
              unlink($Arq_input);
              $this->Arquivo = $this->Arq_zip;
              $this->Xml_f   = $this->Zip_f;
              $this->Tit_doc = $this->Tit_zip;
              if ($this->Tem_xml_res)
              { 
                  $str_zip   = "";
                  $Arq_res   = $_SESSION['sc_session'][$this->Ini->sc_page]['grid_retencion_venta']['xml_res_file']['xml'];
                  $Arq_input = (FALSE !== strpos($Arq_res, ' ')) ? " \"" . $Arq_res . "\"" :  $Arq_res;
                  if (FALSE !== strpos(strtolower(php_uname()), 'windows')) 
                  {
                      $str_zip = "zip.exe " . strtoupper($Parm_pass) . " -j -u " . $this->Xml_password . " " . $Zip_f . " " . $Arq_input;
                  }
                  elseif (FALSE !== strpos(strtolower(php_uname()), 'linux')) 
                  {
                      $str_zip = "./7za " . $Parm_pass . $this->Xml_password . " a " . $Zip_f . " " . $Arq_input;
                  }
                  elseif (FALSE !== strpos(strtolower(php_uname()), 'darwin'))
                  {
                      $str_zip = "./7za " . $Parm_pass . $this->Xml_password . " a " . $Zip_f . " " . $Arq_input;
                  }
                  if (!empty($str_zip)) {
                      exec($str_zip);
                  }
                  // ----- ZIP log
                  $fp = @fopen(str_replace(".zip", "", $Zip_f) . '.log', 'a');
                  if ($fp)
                  {
                      @fwrite($fp, $str_zip . "\r\n\r\n");
                      @fclose($fp);
                  }
                  unlink($_SESSION['sc_session'][$this->Ini->sc_page]['grid_retencion_venta']['xml_res_file']['xml']);
              }
              if ($this->Grava_view)
              {
                  $str_zip    = "";
                  $xml_view_f = $this->Ini->root . $this->Ini->path_imag_temp . "/" . $this->Arquivo_view;
                  $zip_view_f = str_replace(".zip", "_view.zip", $this->Zip_f);
                  $zip_arq_v  = str_replace(".zip", "_view.zip", $this->Arq_zip);
                  $Zip_f      = (FALSE !== strpos($zip_view_f, ' ')) ? " \"" . $zip_view_f . "\"" :  $zip_view_f;
                  $Arq_input  = (FALSE !== strpos($xml_view_ff, ' ')) ? " \"" . $xml_view_f . "\"" :  $xml_view_f;
                  if (is_file($Zip_f)) {
                      unlink($Zip_f);
                  }
                  if (FALSE !== strpos(strtolower(php_uname()), 'windows')) 
                  {
                      chdir($this->Ini->path_third . "/zip/windows");
                      $str_zip = "zip.exe " . strtoupper($Parm_pass) . " -j " . $this->Xml_password . " " . $Zip_f . " " . $Arq_input;
                  }
                  elseif (FALSE !== strpos(strtolower(php_uname()), 'linux')) 
                  {
                      if (FALSE !== strpos(strtolower(php_uname()), 'i686')) 
                      {
                          chdir($this->Ini->path_third . "/zip/linux-i386/bin");
                      }
                      else
                      {
                          chdir($this->Ini->path_third . "/zip/linux-amd64/bin");
                      }
                      $str_zip = "./7za " . $Parm_pass . $this->Xml_password . " a " . $Zip_f . " " . $Arq_input;
                  }
                  elseif (FALSE !== strpos(strtolower(php_uname()), 'darwin'))
                  {
                      chdir($this->Ini->path_third . "/zip/mac/bin");
                      $str_zip = "./7za " . $Parm_pass . $this->Xml_password . " a " . $Zip_f . " " . $Arq_input;
                  }
                  if (!empty($str_zip)) {
                      exec($str_zip);
                  }
                  // ----- ZIP log
                  $fp = @fopen(str_replace(".zip", "", $Zip_f) . '.log', 'a');
                  if ($fp)
                  {
                      @fwrite($fp, $str_zip . "\r\n\r\n");
                      @fclose($fp);
                  }
                  unlink($Arq_input);
                  $this->Arquivo_view = $zip_arq_v;
                  if ($this->Tem_xml_res)
                  { 
                      $str_zip   = "";
                      $Arq_res   = $_SESSION['sc_session'][$this->Ini->sc_page]['grid_retencion_venta']['xml_res_file']['view'];
                      $Arq_input = (FALSE !== strpos($Arq_res, ' ')) ? " \"" . $Arq_res . "\"" :  $Arq_res;
                      if (FALSE !== strpos(strtolower(php_uname()), 'windows')) 
                      {
                          $str_zip = "zip.exe " . strtoupper($Parm_pass) . " -j -u " . $this->Xml_password . " " . $Zip_f . " " . $Arq_input;
                      }
                      elseif (FALSE !== strpos(strtolower(php_uname()), 'linux')) 
                      {
                          $str_zip = "./7za " . $Parm_pass . $this->Xml_password . " a " . $Zip_f . " " . $Arq_input;
                      }
                      elseif (FALSE !== strpos(strtolower(php_uname()), 'darwin'))
                      {
                          $str_zip = "./7za " . $Parm_pass . $this->Xml_password . " a " . $Zip_f . " " . $Arq_input;
                      }
                      if (!empty($str_zip)) {
                          exec($str_zip);
                      }
                      // ----- ZIP log
                      $fp = @fopen(str_replace(".zip", "", $Zip_f) . '.log', 'a');
                      if ($fp)
                      {
                          @fwrite($fp, $str_zip . "\r\n\r\n");
                          @fclose($fp);
                      }
                      unlink($_SESSION['sc_session'][$this->Ini->sc_page]['grid_retencion_venta']['xml_res_file']['view']);
                  }
              } 
              else 
              {
                  $this->Arquivo_view = $this->Arq_zip;
              } 
              unset($_SESSION['sc_session'][$this->Ini->sc_page]['grid_retencion_venta']['xml_res_grid']);
          } 
      }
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
         if ($_SESSION['scriptcase']['charset'] == "UTF-8" && !NM_is_utf8($this->fec))
         {
             $this->fec = sc_convert_encoding($this->fec, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
          if ($this->Xml_tag_label)
          {
              $SC_Label = (isset($this->New_label['fec'])) ? $this->New_label['fec'] : "Fecha"; 
          }
          else
          {
              $SC_Label = "fec"; 
          }
          $this->clear_tag($SC_Label); 
         if ($this->New_Format)
         {
             $this->xml_registro .= " <" . $SC_Label . ">" . $this->trata_dados($this->fec) . "</" . $SC_Label . ">\r\n";
         }
         else
         {
             $this->xml_registro .= " " . $SC_Label . " =\"" . $this->trata_dados($this->fec) . "\"";
         }
   }
   //----- id_ptv
   function NM_export_id_ptv()
   {
         if ($_SESSION['scriptcase']['charset'] == "UTF-8" && !NM_is_utf8($this->look_id_ptv))
         {
             $this->look_id_ptv = sc_convert_encoding($this->look_id_ptv, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
          if ($this->Xml_tag_label)
          {
              $SC_Label = (isset($this->New_label['id_ptv'])) ? $this->New_label['id_ptv'] : "Caja"; 
          }
          else
          {
              $SC_Label = "id_ptv"; 
          }
          $this->clear_tag($SC_Label); 
         if ($this->New_Format)
         {
             $this->xml_registro .= " <" . $SC_Label . ">" . $this->trata_dados($this->look_id_ptv) . "</" . $SC_Label . ">\r\n";
         }
         else
         {
             $this->xml_registro .= " " . $SC_Label . " =\"" . $this->trata_dados($this->look_id_ptv) . "\"";
         }
   }
   //----- doc_factura
   function NM_export_doc_factura()
   {
         if ($_SESSION['scriptcase']['charset'] == "UTF-8" && !NM_is_utf8($this->doc_factura))
         {
             $this->doc_factura = sc_convert_encoding($this->doc_factura, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
          if ($this->Xml_tag_label)
          {
              $SC_Label = (isset($this->New_label['doc_factura'])) ? $this->New_label['doc_factura'] : "Fact"; 
          }
          else
          {
              $SC_Label = "doc_factura"; 
          }
          $this->clear_tag($SC_Label); 
         if ($this->New_Format)
         {
             $this->xml_registro .= " <" . $SC_Label . ">" . $this->trata_dados($this->doc_factura) . "</" . $SC_Label . ">\r\n";
         }
         else
         {
             $this->xml_registro .= " " . $SC_Label . " =\"" . $this->trata_dados($this->doc_factura) . "\"";
         }
   }
   //----- identificacion
   function NM_export_identificacion()
   {
         if ($_SESSION['scriptcase']['charset'] == "UTF-8" && !NM_is_utf8($this->identificacion))
         {
             $this->identificacion = sc_convert_encoding($this->identificacion, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
          if ($this->Xml_tag_label)
          {
              $SC_Label = (isset($this->New_label['identificacion'])) ? $this->New_label['identificacion'] : "CC/NIT"; 
          }
          else
          {
              $SC_Label = "identificacion"; 
          }
          $this->clear_tag($SC_Label); 
         if ($this->New_Format)
         {
             $this->xml_registro .= " <" . $SC_Label . ">" . $this->trata_dados($this->identificacion) . "</" . $SC_Label . ">\r\n";
         }
         else
         {
             $this->xml_registro .= " " . $SC_Label . " =\"" . $this->trata_dados($this->identificacion) . "\"";
         }
   }
   //----- nom
   function NM_export_nom()
   {
         if ($_SESSION['scriptcase']['charset'] == "UTF-8" && !NM_is_utf8($this->nom))
         {
             $this->nom = sc_convert_encoding($this->nom, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
          if ($this->Xml_tag_label)
          {
              $SC_Label = (isset($this->New_label['nom'])) ? $this->New_label['nom'] : "Cliente"; 
          }
          else
          {
              $SC_Label = "nom"; 
          }
          $this->clear_tag($SC_Label); 
         if ($this->New_Format)
         {
             $this->xml_registro .= " <" . $SC_Label . ">" . $this->trata_dados($this->nom) . "</" . $SC_Label . ">\r\n";
         }
         else
         {
             $this->xml_registro .= " " . $SC_Label . " =\"" . $this->trata_dados($this->nom) . "\"";
         }
   }
   //----- valor_bruto
   function NM_export_valor_bruto()
   {
         nmgp_Form_Num_Val($this->valor_bruto, $_SESSION['scriptcase']['reg_conf']['grup_val'], $_SESSION['scriptcase']['reg_conf']['dec_val'], "2", "S", "2", "", "V:" . $_SESSION['scriptcase']['reg_conf']['monet_f_pos'] . ":" . $_SESSION['scriptcase']['reg_conf']['monet_f_neg'], $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['unid_mont_group_digit']) ; 
         if ($_SESSION['scriptcase']['charset'] == "UTF-8" && !NM_is_utf8($this->valor_bruto))
         {
             $this->valor_bruto = sc_convert_encoding($this->valor_bruto, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
          if ($this->Xml_tag_label)
          {
              $SC_Label = (isset($this->New_label['valor_bruto'])) ? $this->New_label['valor_bruto'] : "Base"; 
          }
          else
          {
              $SC_Label = "valor_bruto"; 
          }
          $this->clear_tag($SC_Label); 
         if ($this->New_Format)
         {
             $this->xml_registro .= " <" . $SC_Label . ">" . $this->trata_dados($this->valor_bruto) . "</" . $SC_Label . ">\r\n";
         }
         else
         {
             $this->xml_registro .= " " . $SC_Label . " =\"" . $this->trata_dados($this->valor_bruto) . "\"";
         }
   }
   //----- valor_iva
   function NM_export_valor_iva()
   {
         nmgp_Form_Num_Val($this->valor_iva, $_SESSION['scriptcase']['reg_conf']['grup_val'], $_SESSION['scriptcase']['reg_conf']['dec_val'], "2", "S", "2", "", "V:" . $_SESSION['scriptcase']['reg_conf']['monet_f_pos'] . ":" . $_SESSION['scriptcase']['reg_conf']['monet_f_neg'], $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['unid_mont_group_digit']) ; 
         if ($_SESSION['scriptcase']['charset'] == "UTF-8" && !NM_is_utf8($this->valor_iva))
         {
             $this->valor_iva = sc_convert_encoding($this->valor_iva, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
          if ($this->Xml_tag_label)
          {
              $SC_Label = (isset($this->New_label['valor_iva'])) ? $this->New_label['valor_iva'] : "Iva"; 
          }
          else
          {
              $SC_Label = "valor_iva"; 
          }
          $this->clear_tag($SC_Label); 
         if ($this->New_Format)
         {
             $this->xml_registro .= " <" . $SC_Label . ">" . $this->trata_dados($this->valor_iva) . "</" . $SC_Label . ">\r\n";
         }
         else
         {
             $this->xml_registro .= " " . $SC_Label . " =\"" . $this->trata_dados($this->valor_iva) . "\"";
         }
   }
   //----- reteiva
   function NM_export_reteiva()
   {
         nmgp_Form_Num_Val($this->reteiva, $_SESSION['scriptcase']['reg_conf']['grup_val'], $_SESSION['scriptcase']['reg_conf']['dec_val'], "2", "S", "2", "", "V:" . $_SESSION['scriptcase']['reg_conf']['monet_f_pos'] . ":" . $_SESSION['scriptcase']['reg_conf']['monet_f_neg'], $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['unid_mont_group_digit']) ; 
         if ($_SESSION['scriptcase']['charset'] == "UTF-8" && !NM_is_utf8($this->reteiva))
         {
             $this->reteiva = sc_convert_encoding($this->reteiva, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
          if ($this->Xml_tag_label)
          {
              $SC_Label = (isset($this->New_label['reteiva'])) ? $this->New_label['reteiva'] : "Reteiva"; 
          }
          else
          {
              $SC_Label = "reteiva"; 
          }
          $this->clear_tag($SC_Label); 
         if ($this->New_Format)
         {
             $this->xml_registro .= " <" . $SC_Label . ">" . $this->trata_dados($this->reteiva) . "</" . $SC_Label . ">\r\n";
         }
         else
         {
             $this->xml_registro .= " " . $SC_Label . " =\"" . $this->trata_dados($this->reteiva) . "\"";
         }
   }
   //----- reteica
   function NM_export_reteica()
   {
         nmgp_Form_Num_Val($this->reteica, $_SESSION['scriptcase']['reg_conf']['grup_val'], $_SESSION['scriptcase']['reg_conf']['dec_val'], "2", "S", "2", "", "V:" . $_SESSION['scriptcase']['reg_conf']['monet_f_pos'] . ":" . $_SESSION['scriptcase']['reg_conf']['monet_f_neg'], $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['unid_mont_group_digit']) ; 
         if ($_SESSION['scriptcase']['charset'] == "UTF-8" && !NM_is_utf8($this->reteica))
         {
             $this->reteica = sc_convert_encoding($this->reteica, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
          if ($this->Xml_tag_label)
          {
              $SC_Label = (isset($this->New_label['reteica'])) ? $this->New_label['reteica'] : "Reteica"; 
          }
          else
          {
              $SC_Label = "reteica"; 
          }
          $this->clear_tag($SC_Label); 
         if ($this->New_Format)
         {
             $this->xml_registro .= " <" . $SC_Label . ">" . $this->trata_dados($this->reteica) . "</" . $SC_Label . ">\r\n";
         }
         else
         {
             $this->xml_registro .= " " . $SC_Label . " =\"" . $this->trata_dados($this->reteica) . "\"";
         }
   }
   //----- retefuente
   function NM_export_retefuente()
   {
         nmgp_Form_Num_Val($this->retefuente, $_SESSION['scriptcase']['reg_conf']['grup_val'], $_SESSION['scriptcase']['reg_conf']['dec_val'], "2", "S", "2", "", "V:" . $_SESSION['scriptcase']['reg_conf']['monet_f_pos'] . ":" . $_SESSION['scriptcase']['reg_conf']['monet_f_neg'], $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['unid_mont_group_digit']) ; 
         if ($_SESSION['scriptcase']['charset'] == "UTF-8" && !NM_is_utf8($this->retefuente))
         {
             $this->retefuente = sc_convert_encoding($this->retefuente, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
          if ($this->Xml_tag_label)
          {
              $SC_Label = (isset($this->New_label['retefuente'])) ? $this->New_label['retefuente'] : "Retefuente"; 
          }
          else
          {
              $SC_Label = "retefuente"; 
          }
          $this->clear_tag($SC_Label); 
         if ($this->New_Format)
         {
             $this->xml_registro .= " <" . $SC_Label . ">" . $this->trata_dados($this->retefuente) . "</" . $SC_Label . ">\r\n";
         }
         else
         {
             $this->xml_registro .= " " . $SC_Label . " =\"" . $this->trata_dados($this->retefuente) . "\"";
         }
   }
   //----- efectivo
   function NM_export_efectivo()
   {
         nmgp_Form_Num_Val($this->efectivo, $_SESSION['scriptcase']['reg_conf']['grup_val'], $_SESSION['scriptcase']['reg_conf']['dec_val'], "2", "S", "2", "", "V:" . $_SESSION['scriptcase']['reg_conf']['monet_f_pos'] . ":" . $_SESSION['scriptcase']['reg_conf']['monet_f_neg'], $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['unid_mont_group_digit']) ; 
         if ($_SESSION['scriptcase']['charset'] == "UTF-8" && !NM_is_utf8($this->efectivo))
         {
             $this->efectivo = sc_convert_encoding($this->efectivo, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
          if ($this->Xml_tag_label)
          {
              $SC_Label = (isset($this->New_label['efectivo'])) ? $this->New_label['efectivo'] : "Efec."; 
          }
          else
          {
              $SC_Label = "efectivo"; 
          }
          $this->clear_tag($SC_Label); 
         if ($this->New_Format)
         {
             $this->xml_registro .= " <" . $SC_Label . ">" . $this->trata_dados($this->efectivo) . "</" . $SC_Label . ">\r\n";
         }
         else
         {
             $this->xml_registro .= " " . $SC_Label . " =\"" . $this->trata_dados($this->efectivo) . "\"";
         }
   }
   //----- tdebito
   function NM_export_tdebito()
   {
         nmgp_Form_Num_Val($this->tdebito, $_SESSION['scriptcase']['reg_conf']['grup_val'], $_SESSION['scriptcase']['reg_conf']['dec_val'], "2", "S", "2", "", "V:" . $_SESSION['scriptcase']['reg_conf']['monet_f_pos'] . ":" . $_SESSION['scriptcase']['reg_conf']['monet_f_neg'], $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['unid_mont_group_digit']) ; 
         if ($_SESSION['scriptcase']['charset'] == "UTF-8" && !NM_is_utf8($this->tdebito))
         {
             $this->tdebito = sc_convert_encoding($this->tdebito, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
          if ($this->Xml_tag_label)
          {
              $SC_Label = (isset($this->New_label['tdebito'])) ? $this->New_label['tdebito'] : "T.Deb"; 
          }
          else
          {
              $SC_Label = "tdebito"; 
          }
          $this->clear_tag($SC_Label); 
         if ($this->New_Format)
         {
             $this->xml_registro .= " <" . $SC_Label . ">" . $this->trata_dados($this->tdebito) . "</" . $SC_Label . ">\r\n";
         }
         else
         {
             $this->xml_registro .= " " . $SC_Label . " =\"" . $this->trata_dados($this->tdebito) . "\"";
         }
   }
   //----- tcredito
   function NM_export_tcredito()
   {
         nmgp_Form_Num_Val($this->tcredito, $_SESSION['scriptcase']['reg_conf']['grup_val'], $_SESSION['scriptcase']['reg_conf']['dec_val'], "2", "S", "2", "", "V:" . $_SESSION['scriptcase']['reg_conf']['monet_f_pos'] . ":" . $_SESSION['scriptcase']['reg_conf']['monet_f_neg'], $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['unid_mont_group_digit']) ; 
         if ($_SESSION['scriptcase']['charset'] == "UTF-8" && !NM_is_utf8($this->tcredito))
         {
             $this->tcredito = sc_convert_encoding($this->tcredito, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
          if ($this->Xml_tag_label)
          {
              $SC_Label = (isset($this->New_label['tcredito'])) ? $this->New_label['tcredito'] : "T.Cred"; 
          }
          else
          {
              $SC_Label = "tcredito"; 
          }
          $this->clear_tag($SC_Label); 
         if ($this->New_Format)
         {
             $this->xml_registro .= " <" . $SC_Label . ">" . $this->trata_dados($this->tcredito) . "</" . $SC_Label . ">\r\n";
         }
         else
         {
             $this->xml_registro .= " " . $SC_Label . " =\"" . $this->trata_dados($this->tcredito) . "\"";
         }
   }
   //----- otros
   function NM_export_otros()
   {
         nmgp_Form_Num_Val($this->otros, $_SESSION['scriptcase']['reg_conf']['grup_val'], $_SESSION['scriptcase']['reg_conf']['dec_val'], "2", "S", "2", "", "V:" . $_SESSION['scriptcase']['reg_conf']['monet_f_pos'] . ":" . $_SESSION['scriptcase']['reg_conf']['monet_f_neg'], $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['unid_mont_group_digit']) ; 
         if ($_SESSION['scriptcase']['charset'] == "UTF-8" && !NM_is_utf8($this->otros))
         {
             $this->otros = sc_convert_encoding($this->otros, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
          if ($this->Xml_tag_label)
          {
              $SC_Label = (isset($this->New_label['otros'])) ? $this->New_label['otros'] : "Otros"; 
          }
          else
          {
              $SC_Label = "otros"; 
          }
          $this->clear_tag($SC_Label); 
         if ($this->New_Format)
         {
             $this->xml_registro .= " <" . $SC_Label . ">" . $this->trata_dados($this->otros) . "</" . $SC_Label . ">\r\n";
         }
         else
         {
             $this->xml_registro .= " " . $SC_Label . " =\"" . $this->trata_dados($this->otros) . "\"";
         }
   }
   //----- impo_consumo
   function NM_export_impo_consumo()
   {
         nmgp_Form_Num_Val($this->impo_consumo, $_SESSION['scriptcase']['reg_conf']['grup_val'], $_SESSION['scriptcase']['reg_conf']['dec_val'], "2", "S", "2", "", "V:" . $_SESSION['scriptcase']['reg_conf']['monet_f_pos'] . ":" . $_SESSION['scriptcase']['reg_conf']['monet_f_neg'], $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['unid_mont_group_digit']) ; 
         if ($_SESSION['scriptcase']['charset'] == "UTF-8" && !NM_is_utf8($this->impo_consumo))
         {
             $this->impo_consumo = sc_convert_encoding($this->impo_consumo, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
          if ($this->Xml_tag_label)
          {
              $SC_Label = (isset($this->New_label['impo_consumo'])) ? $this->New_label['impo_consumo'] : "INC"; 
          }
          else
          {
              $SC_Label = "impo_consumo"; 
          }
          $this->clear_tag($SC_Label); 
         if ($this->New_Format)
         {
             $this->xml_registro .= " <" . $SC_Label . ">" . $this->trata_dados($this->impo_consumo) . "</" . $SC_Label . ">\r\n";
         }
         else
         {
             $this->xml_registro .= " " . $SC_Label . " =\"" . $this->trata_dados($this->impo_consumo) . "\"";
         }
   }
   //----- valor_neto
   function NM_export_valor_neto()
   {
         nmgp_Form_Num_Val($this->valor_neto, $_SESSION['scriptcase']['reg_conf']['grup_val'], $_SESSION['scriptcase']['reg_conf']['dec_val'], "2", "S", "2", "", "V:" . $_SESSION['scriptcase']['reg_conf']['monet_f_pos'] . ":" . $_SESSION['scriptcase']['reg_conf']['monet_f_neg'], $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['unid_mont_group_digit']) ; 
         if ($_SESSION['scriptcase']['charset'] == "UTF-8" && !NM_is_utf8($this->valor_neto))
         {
             $this->valor_neto = sc_convert_encoding($this->valor_neto, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
          if ($this->Xml_tag_label)
          {
              $SC_Label = (isset($this->New_label['valor_neto'])) ? $this->New_label['valor_neto'] : "Total"; 
          }
          else
          {
              $SC_Label = "valor_neto"; 
          }
          $this->clear_tag($SC_Label); 
         if ($this->New_Format)
         {
             $this->xml_registro .= " <" . $SC_Label . ">" . $this->trata_dados($this->valor_neto) . "</" . $SC_Label . ">\r\n";
         }
         else
         {
             $this->xml_registro .= " " . $SC_Label . " =\"" . $this->trata_dados($this->valor_neto) . "\"";
         }
   }
   //----- costo
   function NM_export_costo()
   {
         nmgp_Form_Num_Val($this->costo, $_SESSION['scriptcase']['reg_conf']['grup_val'], $_SESSION['scriptcase']['reg_conf']['dec_val'], "2", "S", "2", "", "V:" . $_SESSION['scriptcase']['reg_conf']['monet_f_pos'] . ":" . $_SESSION['scriptcase']['reg_conf']['monet_f_neg'], $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['unid_mont_group_digit']) ; 
         if ($_SESSION['scriptcase']['charset'] == "UTF-8" && !NM_is_utf8($this->costo))
         {
             $this->costo = sc_convert_encoding($this->costo, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
          if ($this->Xml_tag_label)
          {
              $SC_Label = (isset($this->New_label['costo'])) ? $this->New_label['costo'] : "Costo"; 
          }
          else
          {
              $SC_Label = "costo"; 
          }
          $this->clear_tag($SC_Label); 
         if ($this->New_Format)
         {
             $this->xml_registro .= " <" . $SC_Label . ">" . $this->trata_dados($this->costo) . "</" . $SC_Label . ">\r\n";
         }
         else
         {
             $this->xml_registro .= " " . $SC_Label . " =\"" . $this->trata_dados($this->costo) . "\"";
         }
   }
   //----- ren
   function NM_export_ren()
   {
         nmgp_Form_Num_Val($this->ren, $_SESSION['scriptcase']['reg_conf']['grup_val'], $_SESSION['scriptcase']['reg_conf']['dec_val'], "2", "S", "2", "", "V:" . $_SESSION['scriptcase']['reg_conf']['monet_f_pos'] . ":" . $_SESSION['scriptcase']['reg_conf']['monet_f_neg'], $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['unid_mont_group_digit']) ; 
         if ($_SESSION['scriptcase']['charset'] == "UTF-8" && !NM_is_utf8($this->ren))
         {
             $this->ren = sc_convert_encoding($this->ren, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
          if ($this->Xml_tag_label)
          {
              $SC_Label = (isset($this->New_label['ren'])) ? $this->New_label['ren'] : "Rentabilidad"; 
          }
          else
          {
              $SC_Label = "ren"; 
          }
          $this->clear_tag($SC_Label); 
         if ($this->New_Format)
         {
             $this->xml_registro .= " <" . $SC_Label . ">" . $this->trata_dados($this->ren) . "</" . $SC_Label . ">\r\n";
         }
         else
         {
             $this->xml_registro .= " " . $SC_Label . " =\"" . $this->trata_dados($this->ren) . "\"";
         }
   }
   //----- id_t
   function NM_export_id_t()
   {
         nmgp_Form_Num_Val($this->id_t, $_SESSION['scriptcase']['reg_conf']['grup_num'], $_SESSION['scriptcase']['reg_conf']['dec_num'], "0", "S", "2", "", "N:" . $_SESSION['scriptcase']['reg_conf']['neg_num'] , $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['num_group_digit']) ; 
         if ($_SESSION['scriptcase']['charset'] == "UTF-8" && !NM_is_utf8($this->id_t))
         {
             $this->id_t = sc_convert_encoding($this->id_t, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
          if ($this->Xml_tag_label)
          {
              $SC_Label = (isset($this->New_label['id_t'])) ? $this->New_label['id_t'] : "Id T"; 
          }
          else
          {
              $SC_Label = "id_t"; 
          }
          $this->clear_tag($SC_Label); 
         if ($this->New_Format)
         {
             $this->xml_registro .= " <" . $SC_Label . ">" . $this->trata_dados($this->id_t) . "</" . $SC_Label . ">\r\n";
         }
         else
         {
             $this->xml_registro .= " " . $SC_Label . " =\"" . $this->trata_dados($this->id_t) . "\"";
         }
   }
   //----- cliente
   function NM_export_cliente()
   {
         nmgp_Form_Num_Val($this->cliente, $_SESSION['scriptcase']['reg_conf']['grup_num'], $_SESSION['scriptcase']['reg_conf']['dec_num'], "0", "S", "2", "", "N:" . $_SESSION['scriptcase']['reg_conf']['neg_num'] , $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['num_group_digit']) ; 
         if ($_SESSION['scriptcase']['charset'] == "UTF-8" && !NM_is_utf8($this->cliente))
         {
             $this->cliente = sc_convert_encoding($this->cliente, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
          if ($this->Xml_tag_label)
          {
              $SC_Label = (isset($this->New_label['cliente'])) ? $this->New_label['cliente'] : "Cliente"; 
          }
          else
          {
              $SC_Label = "cliente"; 
          }
          $this->clear_tag($SC_Label); 
         if ($this->New_Format)
         {
             $this->xml_registro .= " <" . $SC_Label . ">" . $this->trata_dados($this->cliente) . "</" . $SC_Label . ">\r\n";
         }
         else
         {
             $this->xml_registro .= " " . $SC_Label . " =\"" . $this->trata_dados($this->cliente) . "\"";
         }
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
   function trata_dados($conteudo)
   {
      $str_temp =  $conteudo;
      $str_temp =  str_replace("<br />", "",  $str_temp);
      $str_temp =  str_replace("&", "&amp;",  $str_temp);
      $str_temp =  str_replace("<", "&lt;",   $str_temp);
      $str_temp =  str_replace(">", "&gt;",   $str_temp);
      $str_temp =  str_replace("'", "&apos;", $str_temp);
      $str_temp =  str_replace('"', "&quot;",  $str_temp);
      $str_temp =  str_replace('(', "_",  $str_temp);
      $str_temp =  str_replace(')', "",  $str_temp);
      return ($str_temp);
   }

   function clear_tag(&$conteudo)
   {
      $out = (is_numeric(substr($conteudo, 0, 1)) || substr($conteudo, 0, 1) == "") ? "_" : "";
      $str_temp = "abcdefghijklmnopqrstuwxyz0123456789";
      for ($i = 0; $i < strlen($conteudo); $i++)
      {
          $char = substr($conteudo, $i, 1);
          $ok = false;
          for ($z = 0; $z < strlen($str_temp); $z++)
          {
              if (strtolower($char) == substr($str_temp, $z, 1))
              {
                  $ok = true;
                  break;
              }
          }
          $out .= ($ok) ? $char : "_";
      }
      $conteudo = $out;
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
      unset($_SESSION['sc_session'][$this->Ini->sc_page]['grid_retencion_venta']['xml_file']);
      if (is_file($this->Ini->root . $this->Ini->path_imag_temp . "/" . $this->Arquivo))
      {
          $_SESSION['sc_session'][$this->Ini->sc_page]['grid_retencion_venta']['xml_file'] = $this->Ini->root . $this->Ini->path_imag_temp . "/" . $this->Arquivo;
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
      unset($_SESSION['sc_session'][$this->Ini->sc_page]['grid_retencion_venta']['xml_file']);
      if (is_file($this->Ini->root . $this->Ini->path_imag_temp . "/" . $this->Arquivo))
      {
          $_SESSION['sc_session'][$this->Ini->sc_page]['grid_retencion_venta']['xml_file'] = $this->Ini->root . $this->Ini->path_imag_temp . "/" . $this->Arquivo;
      }
      $path_doc_md5 = md5($this->Ini->path_imag_temp . "/" . $this->Arquivo);
      $_SESSION['sc_session'][$this->Ini->sc_page]['grid_retencion_venta'][$path_doc_md5][0] = $this->Ini->path_imag_temp . "/" . $this->Arquivo;
      $_SESSION['sc_session'][$this->Ini->sc_page]['grid_retencion_venta'][$path_doc_md5][1] = $this->Tit_doc;
?>
<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN"
            "http://www.w3.org/TR/1999/REC-html401-19991224/loose.dtd">
<HTML<?php echo $_SESSION['scriptcase']['reg_conf']['html_dir'] ?>>
<HEAD>
 <TITLE>Listado factura venta :: XML</TITLE>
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
   <td class="scExportTitle" style="height: 25px">XML</td>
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
<form name="Fview" method="get" action="<?php echo $this->Ini->path_imag_temp . "/" . $this->Arquivo_view ?>" target="_blank" style="display: none"> 
</form>
<form name="Fdown" method="get" action="grid_retencion_venta_download.php" target="_blank" style="display: none"> 
<input type="hidden" name="script_case_init" value="<?php echo NM_encode_input($this->Ini->sc_page); ?>"> 
<input type="hidden" name="nm_tit_doc" value="grid_retencion_venta"> 
<input type="hidden" name="nm_name_doc" value="<?php echo $path_doc_md5 ?>"> 
</form>
<FORM name="F0" method=post action="./" style="display: none"> 
<INPUT type="hidden" name="script_case_init" value="<?php echo NM_encode_input($this->Ini->sc_page); ?>"> 
<INPUT type="hidden" name="script_case_session" value="<?php echo NM_encode_input(session_id()); ?>"> 
<INPUT type="hidden" name="nmgp_opcao" value="<?php echo NM_encode_input($_SESSION['sc_session'][$this->Ini->sc_page]['grid_retencion_venta']['xml_return']); ?>"> 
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
