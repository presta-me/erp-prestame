<?php

class grid_dia_sin_iva_reporte_xml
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
      if (!$_SESSION['sc_session'][$this->Ini->sc_page]['grid_dia_sin_iva_reporte']['embutida'])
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
          $_SESSION['sc_session'][$this->Ini->sc_page]['grid_dia_sin_iva_reporte']['opcao'] = "";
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
                   nm_limpa_str_grid_dia_sin_iva_reporte($cadapar[1]);
                   nm_protect_num_grid_dia_sin_iva_reporte($cadapar[0], $cadapar[1]);
                   if ($cadapar[1] == "@ ") {$cadapar[1] = trim($cadapar[1]); }
                   $Tmp_par   = $cadapar[0];
                   $$Tmp_par = $cadapar[1];
                   if ($Tmp_par == "nmgp_opcao")
                   {
                       $_SESSION['sc_session'][$script_case_init]['grid_dia_sin_iva_reporte']['opcao'] = $cadapar[1];
                   }
               }
          }
      }
      if (isset($fecha)) 
      {
          $_SESSION['fecha'] = $fecha;
          nm_limpa_str_grid_dia_sin_iva_reporte($_SESSION["fecha"]);
      }
      $dir_raiz          = strrpos($_SERVER['PHP_SELF'],"/") ;  
      $dir_raiz          = substr($_SERVER['PHP_SELF'], 0, $dir_raiz + 1) ;  
      $this->New_Format  = true;
      $this->Xml_tag_label = true;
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
      if ($_SESSION['sc_session'][$this->Ini->sc_page]['grid_dia_sin_iva_reporte']['SC_Ind_Groupby'] == "sc_free_total")
      {
          $this->Tem_xml_res  = false;
      }
      if ($_SESSION['sc_session'][$this->Ini->sc_page]['grid_dia_sin_iva_reporte']['SC_Ind_Groupby'] == "sc_free_group_by" && empty($_SESSION['sc_session'][$this->Ini->sc_page]['grid_dia_sin_iva_reporte']['SC_Gb_Free_cmp']))
      {
          $this->Tem_xml_res  = false;
      }
      if (!is_file($this->Ini->root . $this->Ini->path_link . "grid_dia_sin_iva_reporte/grid_dia_sin_iva_reporte_res_xml.class.php"))
      {
          $this->Tem_xml_res  = false;
      }
      if ($_SESSION['sc_session'][$this->Ini->sc_page]['grid_dia_sin_iva_reporte']['embutida'] && isset($_SESSION['sc_session'][$this->Ini->sc_page]['grid_dia_sin_iva_reporte']['xml_label']))
      {
          $this->Xml_tag_label = $_SESSION['sc_session'][$this->Ini->sc_page]['grid_dia_sin_iva_reporte']['xml_label'];
          $this->New_Format    = true;
      }
      $this->nm_location = $this->Ini->sc_protocolo . $this->Ini->server . $dir_raiz; 
      require_once($this->Ini->path_aplicacao . "grid_dia_sin_iva_reporte_total.class.php"); 
      $this->Tot      = new grid_dia_sin_iva_reporte_total($this->Ini->sc_page);
      $this->prep_modulos("Tot");
      $Gb_geral = "quebra_geral_" . $_SESSION['sc_session'][$this->Ini->sc_page]['grid_dia_sin_iva_reporte']['SC_Ind_Groupby'];
      if (method_exists($this->Tot,$Gb_geral))
      {
          $this->Tot->$Gb_geral();
          $this->count_ger = $_SESSION['sc_session'][$this->Ini->sc_page]['grid_dia_sin_iva_reporte']['tot_geral'][1];
      }
      if (!$_SESSION['sc_session'][$this->Ini->sc_page]['grid_dia_sin_iva_reporte']['embutida'] && !$this->Ini->sc_export_ajax) {
          require_once($this->Ini->path_lib_php . "/sc_progress_bar.php");
          $this->pb = new scProgressBar();
          $this->pb->setRoot($this->Ini->root);
          $this->pb->setDir($_SESSION['scriptcase']['grid_dia_sin_iva_reporte']['glo_nm_path_imag_temp'] . "/");
          $this->pb->setProgressbarMd5($_GET['pbmd5']);
          $this->pb->initialize();
          $this->pb->setReturnUrl("./");
          $this->pb->setReturnOption($_SESSION['sc_session'][$this->Ini->sc_page]['grid_dia_sin_iva_reporte']['xml_return']);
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
      $this->Arq_zip      = $this->Arquivo . "_grid_dia_sin_iva_reporte.zip";
      $this->Arquivo     .= "_grid_dia_sin_iva_reporte";
      $this->Arquivo_view = $this->Arquivo . "_view.xml";
      $this->Arquivo     .= ".xml";
      $this->Tit_doc      = "grid_dia_sin_iva_reporte.xml";
      $this->Tit_zip      = "grid_dia_sin_iva_reporte.zip";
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
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['grid_dia_sin_iva_reporte']['xml_name']))
      {
          $this->Arquivo = $_SESSION['sc_session'][$this->Ini->sc_page]['grid_dia_sin_iva_reporte']['xml_name'];
          $this->Arq_zip = $_SESSION['sc_session'][$this->Ini->sc_page]['grid_dia_sin_iva_reporte']['xml_name'];
          $this->Tit_doc = $_SESSION['sc_session'][$this->Ini->sc_page]['grid_dia_sin_iva_reporte']['xml_name'];
          $Pos = strrpos($_SESSION['sc_session'][$this->Ini->sc_page]['grid_dia_sin_iva_reporte']['xml_name'], ".");
          if ($Pos !== false) {
              $this->Arq_zip = substr($_SESSION['sc_session'][$this->Ini->sc_page]['grid_dia_sin_iva_reporte']['xml_name'], 0, $Pos);
          }
          $this->Arq_zip .= ".zip";
          $this->Tit_zip  = $this->Arq_zip;
          unset($_SESSION['sc_session'][$this->Ini->sc_page]['grid_dia_sin_iva_reporte']['xml_name']);
      }
      if (!$this->Grava_view)
      {
          $this->Arquivo_view = $this->Arquivo;
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf']['grid_dia_sin_iva_reporte']['field_display']) && !empty($_SESSION['scriptcase']['sc_apl_conf']['grid_dia_sin_iva_reporte']['field_display']))
      {
          foreach ($_SESSION['scriptcase']['sc_apl_conf']['grid_dia_sin_iva_reporte']['field_display'] as $NM_cada_field => $NM_cada_opc)
          {
              $this->NM_cmp_hidden[$NM_cada_field] = $NM_cada_opc;
          }
      }
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['grid_dia_sin_iva_reporte']['usr_cmp_sel']) && !empty($_SESSION['sc_session'][$this->Ini->sc_page]['grid_dia_sin_iva_reporte']['usr_cmp_sel']))
      {
          foreach ($_SESSION['sc_session'][$this->Ini->sc_page]['grid_dia_sin_iva_reporte']['usr_cmp_sel'] as $NM_cada_field => $NM_cada_opc)
          {
              $this->NM_cmp_hidden[$NM_cada_field] = $NM_cada_opc;
          }
      }
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['grid_dia_sin_iva_reporte']['php_cmp_sel']) && !empty($_SESSION['sc_session'][$this->Ini->sc_page]['grid_dia_sin_iva_reporte']['php_cmp_sel']))
      {
          foreach ($_SESSION['sc_session'][$this->Ini->sc_page]['grid_dia_sin_iva_reporte']['php_cmp_sel'] as $NM_cada_field => $NM_cada_opc)
          {
              $this->NM_cmp_hidden[$NM_cada_field] = $NM_cada_opc;
          }
      }
      $this->sc_where_orig   = $_SESSION['sc_session'][$this->Ini->sc_page]['grid_dia_sin_iva_reporte']['where_orig'];
      $this->sc_where_atual  = $_SESSION['sc_session'][$this->Ini->sc_page]['grid_dia_sin_iva_reporte']['where_pesq'];
      $this->sc_where_filtro = $_SESSION['sc_session'][$this->Ini->sc_page]['grid_dia_sin_iva_reporte']['where_pesq_filtro'];
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['grid_dia_sin_iva_reporte']['campos_busca']) && !empty($_SESSION['sc_session'][$this->Ini->sc_page]['grid_dia_sin_iva_reporte']['campos_busca']))
      { 
          $Busca_temp = $_SESSION['sc_session'][$this->Ini->sc_page]['grid_dia_sin_iva_reporte']['campos_busca'];
          if ($_SESSION['scriptcase']['charset'] != "UTF-8")
          {
              $Busca_temp = NM_conv_charset($Busca_temp, $_SESSION['scriptcase']['charset'], "UTF-8");
          }
      } 
      $this->arr_export = array('label' => array(), 'lines' => array());
      $this->arr_span   = array();

      if (!$_SESSION['sc_session'][$this->Ini->sc_page]['grid_dia_sin_iva_reporte']['embutida'])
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
      $nmgp_select_count = "SELECT count(*) AS countTest from (SELECT      (SELECT cod FROM tipo_identifica ti WHERE idtipo_identifica = c.tipo_identi) AS tdoc,     c.identificacion AS nid,     c.primer_apell AS apl1,     c.segundo_apell AS apl2,     c.primer_nom AS nom1,     c.segundo_nom AS nom2,     CASE 	WHEN fc.tipo_res = 4 THEN 3         ELSE fc.tipo_res     END AS tifac,     fc.doc_factura AS nufac,     (SELECT d.codigo_dane FROM departamento d WHERE d.iddepartamento = cc.departamento) AS dptofac,     (SELECT mn.cod_dane_mun from municipio mn WHERE mn.idmunicipios = cc.municipio) AS munfac,     DATE(fc.fecha_fact) as fefac,     CASE 	    WHEN fdp.medio_pago = 2 THEN 1 	    WHEN fdp.medio_pago = 4 THEN 2 	    ELSE 4 	END AS medpag,     (SELECT cod FROM tipo_identifica ti WHERE idtipo_identifica = c.tipo_identi) AS tdhab,     c.identificacion AS nithab,     c.primer_apell AS apl1h,     c.segundo_apell AS apl2h,     c.primer_nom AS nom1h,     c.segundo_nom AS nom2h,     fdp.numero_tarjeta AS ncom,     DATE(fc.fecha_fact) AS feent,     'gen' AS gen,     fdc.cant AS nuven,     'unim' AS unim,     a.nombre AS descc,     fdc.precio_venta  AS vauni,     fdc.preciofinal AS vatot,     'val1jun' AS val1jun FROM      factura_caja fc      JOIN factura_detalle_caja fdc ON fdc.id_factura = fc.id_t     JOIN articulo a ON a.idarticulo = fdc.articulo     LEFT JOIN clientes c ON c.id_cliente = fc.cliente     LEFT JOIN centrocostos cc ON cc.codigoempresa = fc.centrocost     LEFT JOIN factura_detalle_pago fdp ON fdp.id_factura = fc.id_t WHERE     fc.estado != 2 AND     fdc.iva = 1 AND      fc.fecha_fact >= '" . $_SESSION['fecha'] . " 00:00:00' AND fc.fecha_fact < ('" . $_SESSION['fecha'] . " 23:59:59' + INTERVAL 1 DAY)) nm_sel_esp"; 
      if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_sybase))
      { 
          $nmgp_select = "SELECT tdoc, nid, apl1, apl2, nom1, nom2, tifac, nufac, dptofac, munfac, str_replace (convert(char(10),fefac,102), '.', '-') + ' ' + convert(char(8),fefac,20), medpag, ncom, descc, vauni, vatot, tdhab, nithab, apl1h, apl2h, nom1h, nom2h, str_replace (convert(char(10),feent,102), '.', '-') + ' ' + convert(char(8),feent,20), gen, nuven, unim, val1jun from (SELECT      (SELECT cod FROM tipo_identifica ti WHERE idtipo_identifica = c.tipo_identi) AS tdoc,     c.identificacion AS nid,     c.primer_apell AS apl1,     c.segundo_apell AS apl2,     c.primer_nom AS nom1,     c.segundo_nom AS nom2,     CASE 	WHEN fc.tipo_res = 4 THEN 3         ELSE fc.tipo_res     END AS tifac,     fc.doc_factura AS nufac,     (SELECT d.codigo_dane FROM departamento d WHERE d.iddepartamento = cc.departamento) AS dptofac,     (SELECT mn.cod_dane_mun from municipio mn WHERE mn.idmunicipios = cc.municipio) AS munfac,     DATE(fc.fecha_fact) as fefac,     CASE 	    WHEN fdp.medio_pago = 2 THEN 1 	    WHEN fdp.medio_pago = 4 THEN 2 	    ELSE 4 	END AS medpag,     (SELECT cod FROM tipo_identifica ti WHERE idtipo_identifica = c.tipo_identi) AS tdhab,     c.identificacion AS nithab,     c.primer_apell AS apl1h,     c.segundo_apell AS apl2h,     c.primer_nom AS nom1h,     c.segundo_nom AS nom2h,     fdp.numero_tarjeta AS ncom,     DATE(fc.fecha_fact) AS feent,     'gen' AS gen,     fdc.cant AS nuven,     'unim' AS unim,     a.nombre AS descc,     fdc.precio_venta  AS vauni,     fdc.preciofinal AS vatot,     'val1jun' AS val1jun FROM      factura_caja fc      JOIN factura_detalle_caja fdc ON fdc.id_factura = fc.id_t     JOIN articulo a ON a.idarticulo = fdc.articulo     LEFT JOIN clientes c ON c.id_cliente = fc.cliente     LEFT JOIN centrocostos cc ON cc.codigoempresa = fc.centrocost     LEFT JOIN factura_detalle_pago fdp ON fdp.id_factura = fc.id_t WHERE     fc.estado != 2 AND     fdc.iva = 1 AND      fc.fecha_fact >= '" . $_SESSION['fecha'] . " 00:00:00' AND fc.fecha_fact < ('" . $_SESSION['fecha'] . " 23:59:59' + INTERVAL 1 DAY)) nm_sel_esp"; 
      } 
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mysql))
      { 
          $nmgp_select = "SELECT tdoc, nid, apl1, apl2, nom1, nom2, tifac, nufac, dptofac, munfac, fefac, medpag, ncom, descc, vauni, vatot, tdhab, nithab, apl1h, apl2h, nom1h, nom2h, feent, gen, nuven, unim, val1jun from (SELECT      (SELECT cod FROM tipo_identifica ti WHERE idtipo_identifica = c.tipo_identi) AS tdoc,     c.identificacion AS nid,     c.primer_apell AS apl1,     c.segundo_apell AS apl2,     c.primer_nom AS nom1,     c.segundo_nom AS nom2,     CASE 	WHEN fc.tipo_res = 4 THEN 3         ELSE fc.tipo_res     END AS tifac,     fc.doc_factura AS nufac,     (SELECT d.codigo_dane FROM departamento d WHERE d.iddepartamento = cc.departamento) AS dptofac,     (SELECT mn.cod_dane_mun from municipio mn WHERE mn.idmunicipios = cc.municipio) AS munfac,     DATE(fc.fecha_fact) as fefac,     CASE 	    WHEN fdp.medio_pago = 2 THEN 1 	    WHEN fdp.medio_pago = 4 THEN 2 	    ELSE 4 	END AS medpag,     (SELECT cod FROM tipo_identifica ti WHERE idtipo_identifica = c.tipo_identi) AS tdhab,     c.identificacion AS nithab,     c.primer_apell AS apl1h,     c.segundo_apell AS apl2h,     c.primer_nom AS nom1h,     c.segundo_nom AS nom2h,     fdp.numero_tarjeta AS ncom,     DATE(fc.fecha_fact) AS feent,     'gen' AS gen,     fdc.cant AS nuven,     'unim' AS unim,     a.nombre AS descc,     fdc.precio_venta  AS vauni,     fdc.preciofinal AS vatot,     'val1jun' AS val1jun FROM      factura_caja fc      JOIN factura_detalle_caja fdc ON fdc.id_factura = fc.id_t     JOIN articulo a ON a.idarticulo = fdc.articulo     LEFT JOIN clientes c ON c.id_cliente = fc.cliente     LEFT JOIN centrocostos cc ON cc.codigoempresa = fc.centrocost     LEFT JOIN factura_detalle_pago fdp ON fdp.id_factura = fc.id_t WHERE     fc.estado != 2 AND     fdc.iva = 1 AND      fc.fecha_fact >= '" . $_SESSION['fecha'] . " 00:00:00' AND fc.fecha_fact < ('" . $_SESSION['fecha'] . " 23:59:59' + INTERVAL 1 DAY)) nm_sel_esp"; 
      } 
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
      { 
          $nmgp_select = "SELECT tdoc, nid, apl1, apl2, nom1, nom2, tifac, nufac, dptofac, munfac, convert(char(23),fefac,121), medpag, ncom, descc, vauni, vatot, tdhab, nithab, apl1h, apl2h, nom1h, nom2h, convert(char(23),feent,121), gen, nuven, unim, val1jun from (SELECT      (SELECT cod FROM tipo_identifica ti WHERE idtipo_identifica = c.tipo_identi) AS tdoc,     c.identificacion AS nid,     c.primer_apell AS apl1,     c.segundo_apell AS apl2,     c.primer_nom AS nom1,     c.segundo_nom AS nom2,     CASE 	WHEN fc.tipo_res = 4 THEN 3         ELSE fc.tipo_res     END AS tifac,     fc.doc_factura AS nufac,     (SELECT d.codigo_dane FROM departamento d WHERE d.iddepartamento = cc.departamento) AS dptofac,     (SELECT mn.cod_dane_mun from municipio mn WHERE mn.idmunicipios = cc.municipio) AS munfac,     DATE(fc.fecha_fact) as fefac,     CASE 	    WHEN fdp.medio_pago = 2 THEN 1 	    WHEN fdp.medio_pago = 4 THEN 2 	    ELSE 4 	END AS medpag,     (SELECT cod FROM tipo_identifica ti WHERE idtipo_identifica = c.tipo_identi) AS tdhab,     c.identificacion AS nithab,     c.primer_apell AS apl1h,     c.segundo_apell AS apl2h,     c.primer_nom AS nom1h,     c.segundo_nom AS nom2h,     fdp.numero_tarjeta AS ncom,     DATE(fc.fecha_fact) AS feent,     'gen' AS gen,     fdc.cant AS nuven,     'unim' AS unim,     a.nombre AS descc,     fdc.precio_venta  AS vauni,     fdc.preciofinal AS vatot,     'val1jun' AS val1jun FROM      factura_caja fc      JOIN factura_detalle_caja fdc ON fdc.id_factura = fc.id_t     JOIN articulo a ON a.idarticulo = fdc.articulo     LEFT JOIN clientes c ON c.id_cliente = fc.cliente     LEFT JOIN centrocostos cc ON cc.codigoempresa = fc.centrocost     LEFT JOIN factura_detalle_pago fdp ON fdp.id_factura = fc.id_t WHERE     fc.estado != 2 AND     fdc.iva = 1 AND      fc.fecha_fact >= '" . $_SESSION['fecha'] . " 00:00:00' AND fc.fecha_fact < ('" . $_SESSION['fecha'] . " 23:59:59' + INTERVAL 1 DAY)) nm_sel_esp"; 
      } 
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_oracle))
      { 
          $nmgp_select = "SELECT tdoc, nid, apl1, apl2, nom1, nom2, tifac, nufac, dptofac, munfac, fefac, medpag, ncom, descc, vauni, vatot, tdhab, nithab, apl1h, apl2h, nom1h, nom2h, feent, gen, nuven, unim, val1jun from (SELECT      (SELECT cod FROM tipo_identifica ti WHERE idtipo_identifica = c.tipo_identi) AS tdoc,     c.identificacion AS nid,     c.primer_apell AS apl1,     c.segundo_apell AS apl2,     c.primer_nom AS nom1,     c.segundo_nom AS nom2,     CASE 	WHEN fc.tipo_res = 4 THEN 3         ELSE fc.tipo_res     END AS tifac,     fc.doc_factura AS nufac,     (SELECT d.codigo_dane FROM departamento d WHERE d.iddepartamento = cc.departamento) AS dptofac,     (SELECT mn.cod_dane_mun from municipio mn WHERE mn.idmunicipios = cc.municipio) AS munfac,     DATE(fc.fecha_fact) as fefac,     CASE 	    WHEN fdp.medio_pago = 2 THEN 1 	    WHEN fdp.medio_pago = 4 THEN 2 	    ELSE 4 	END AS medpag,     (SELECT cod FROM tipo_identifica ti WHERE idtipo_identifica = c.tipo_identi) AS tdhab,     c.identificacion AS nithab,     c.primer_apell AS apl1h,     c.segundo_apell AS apl2h,     c.primer_nom AS nom1h,     c.segundo_nom AS nom2h,     fdp.numero_tarjeta AS ncom,     DATE(fc.fecha_fact) AS feent,     'gen' AS gen,     fdc.cant AS nuven,     'unim' AS unim,     a.nombre AS descc,     fdc.precio_venta  AS vauni,     fdc.preciofinal AS vatot,     'val1jun' AS val1jun FROM      factura_caja fc      JOIN factura_detalle_caja fdc ON fdc.id_factura = fc.id_t     JOIN articulo a ON a.idarticulo = fdc.articulo     LEFT JOIN clientes c ON c.id_cliente = fc.cliente     LEFT JOIN centrocostos cc ON cc.codigoempresa = fc.centrocost     LEFT JOIN factura_detalle_pago fdp ON fdp.id_factura = fc.id_t WHERE     fc.estado != 2 AND     fdc.iva = 1 AND      fc.fecha_fact >= '" . $_SESSION['fecha'] . " 00:00:00' AND fc.fecha_fact < ('" . $_SESSION['fecha'] . " 23:59:59' + INTERVAL 1 DAY)) nm_sel_esp"; 
       } 
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_informix))
      { 
          $nmgp_select = "SELECT tdoc, nid, apl1, apl2, nom1, nom2, tifac, nufac, dptofac, munfac, EXTEND(fefac, YEAR TO DAY), medpag, ncom, descc, vauni, vatot, tdhab, nithab, apl1h, apl2h, nom1h, nom2h, EXTEND(feent, YEAR TO DAY), gen, nuven, unim, val1jun from (SELECT      (SELECT cod FROM tipo_identifica ti WHERE idtipo_identifica = c.tipo_identi) AS tdoc,     c.identificacion AS nid,     c.primer_apell AS apl1,     c.segundo_apell AS apl2,     c.primer_nom AS nom1,     c.segundo_nom AS nom2,     CASE 	WHEN fc.tipo_res = 4 THEN 3         ELSE fc.tipo_res     END AS tifac,     fc.doc_factura AS nufac,     (SELECT d.codigo_dane FROM departamento d WHERE d.iddepartamento = cc.departamento) AS dptofac,     (SELECT mn.cod_dane_mun from municipio mn WHERE mn.idmunicipios = cc.municipio) AS munfac,     DATE(fc.fecha_fact) as fefac,     CASE 	    WHEN fdp.medio_pago = 2 THEN 1 	    WHEN fdp.medio_pago = 4 THEN 2 	    ELSE 4 	END AS medpag,     (SELECT cod FROM tipo_identifica ti WHERE idtipo_identifica = c.tipo_identi) AS tdhab,     c.identificacion AS nithab,     c.primer_apell AS apl1h,     c.segundo_apell AS apl2h,     c.primer_nom AS nom1h,     c.segundo_nom AS nom2h,     fdp.numero_tarjeta AS ncom,     DATE(fc.fecha_fact) AS feent,     'gen' AS gen,     fdc.cant AS nuven,     'unim' AS unim,     a.nombre AS descc,     fdc.precio_venta  AS vauni,     fdc.preciofinal AS vatot,     'val1jun' AS val1jun FROM      factura_caja fc      JOIN factura_detalle_caja fdc ON fdc.id_factura = fc.id_t     JOIN articulo a ON a.idarticulo = fdc.articulo     LEFT JOIN clientes c ON c.id_cliente = fc.cliente     LEFT JOIN centrocostos cc ON cc.codigoempresa = fc.centrocost     LEFT JOIN factura_detalle_pago fdp ON fdp.id_factura = fc.id_t WHERE     fc.estado != 2 AND     fdc.iva = 1 AND      fc.fecha_fact >= '" . $_SESSION['fecha'] . " 00:00:00' AND fc.fecha_fact < ('" . $_SESSION['fecha'] . " 23:59:59' + INTERVAL 1 DAY)) nm_sel_esp"; 
       } 
      else 
      { 
          $nmgp_select = "SELECT tdoc, nid, apl1, apl2, nom1, nom2, tifac, nufac, dptofac, munfac, fefac, medpag, ncom, descc, vauni, vatot, tdhab, nithab, apl1h, apl2h, nom1h, nom2h, feent, gen, nuven, unim, val1jun from (SELECT      (SELECT cod FROM tipo_identifica ti WHERE idtipo_identifica = c.tipo_identi) AS tdoc,     c.identificacion AS nid,     c.primer_apell AS apl1,     c.segundo_apell AS apl2,     c.primer_nom AS nom1,     c.segundo_nom AS nom2,     CASE 	WHEN fc.tipo_res = 4 THEN 3         ELSE fc.tipo_res     END AS tifac,     fc.doc_factura AS nufac,     (SELECT d.codigo_dane FROM departamento d WHERE d.iddepartamento = cc.departamento) AS dptofac,     (SELECT mn.cod_dane_mun from municipio mn WHERE mn.idmunicipios = cc.municipio) AS munfac,     DATE(fc.fecha_fact) as fefac,     CASE 	    WHEN fdp.medio_pago = 2 THEN 1 	    WHEN fdp.medio_pago = 4 THEN 2 	    ELSE 4 	END AS medpag,     (SELECT cod FROM tipo_identifica ti WHERE idtipo_identifica = c.tipo_identi) AS tdhab,     c.identificacion AS nithab,     c.primer_apell AS apl1h,     c.segundo_apell AS apl2h,     c.primer_nom AS nom1h,     c.segundo_nom AS nom2h,     fdp.numero_tarjeta AS ncom,     DATE(fc.fecha_fact) AS feent,     'gen' AS gen,     fdc.cant AS nuven,     'unim' AS unim,     a.nombre AS descc,     fdc.precio_venta  AS vauni,     fdc.preciofinal AS vatot,     'val1jun' AS val1jun FROM      factura_caja fc      JOIN factura_detalle_caja fdc ON fdc.id_factura = fc.id_t     JOIN articulo a ON a.idarticulo = fdc.articulo     LEFT JOIN clientes c ON c.id_cliente = fc.cliente     LEFT JOIN centrocostos cc ON cc.codigoempresa = fc.centrocost     LEFT JOIN factura_detalle_pago fdp ON fdp.id_factura = fc.id_t WHERE     fc.estado != 2 AND     fdc.iva = 1 AND      fc.fecha_fact >= '" . $_SESSION['fecha'] . " 00:00:00' AND fc.fecha_fact < ('" . $_SESSION['fecha'] . " 23:59:59' + INTERVAL 1 DAY)) nm_sel_esp"; 
      } 
      $nmgp_select .= " " . $_SESSION['sc_session'][$this->Ini->sc_page]['grid_dia_sin_iva_reporte']['where_pesq'];
      $nmgp_select_count .= " " . $_SESSION['sc_session'][$this->Ini->sc_page]['grid_dia_sin_iva_reporte']['where_pesq'];
      $nmgp_order_by = $_SESSION['sc_session'][$this->Ini->sc_page]['grid_dia_sin_iva_reporte']['order_grid'];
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
      $this->xml_registro = "";
      $PB_tot = (isset($this->count_ger) && $this->count_ger > 0) ? "/" . $this->count_ger : "";
      while (!$rs->EOF)
      {
         $this->SC_seq_register++;
         if (!$_SESSION['sc_session'][$this->Ini->sc_page]['grid_dia_sin_iva_reporte']['embutida'] && !$this->Ini->sc_export_ajax) {
             $Mens_bar = NM_charset_to_utf8($this->Ini->Nm_lang['lang_othr_prcs']);
             $this->pb->setProgressbarMessage($Mens_bar . ": " . $this->SC_seq_register . $PB_tot);
             $this->pb->addSteps(1);
         }
         if ($_SESSION['sc_session'][$this->Ini->sc_page]['grid_dia_sin_iva_reporte']['embutida'])
         { 
             $this->xml_registro .= "<" . $_SESSION['sc_session'][$this->Ini->sc_page]['grid_dia_sin_iva_reporte']['embutida_tit'] . ">\r\n";
         }
         elseif ($this->New_Format)
         {
             $this->xml_registro = "<grid_dia_sin_iva_reporte>\r\n";
         }
         else
         {
             $this->xml_registro = "<grid_dia_sin_iva_reporte";
         }
         $this->tdoc = $rs->fields[0] ;  
         $this->nid = $rs->fields[1] ;  
         $this->apl1 = $rs->fields[2] ;  
         $this->apl2 = $rs->fields[3] ;  
         $this->nom1 = $rs->fields[4] ;  
         $this->nom2 = $rs->fields[5] ;  
         $this->tifac = $rs->fields[6] ;  
         $this->tifac = (string)$this->tifac;
         $this->nufac = $rs->fields[7] ;  
         $this->dptofac = $rs->fields[8] ;  
         $this->munfac = $rs->fields[9] ;  
         $this->fefac = $rs->fields[10] ;  
         $this->medpag = $rs->fields[11] ;  
         $this->medpag = (string)$this->medpag;
         $this->ncom = $rs->fields[12] ;  
         $this->descc = $rs->fields[13] ;  
         $this->vauni = $rs->fields[14] ;  
         $this->vauni = (strpos(strtolower($this->vauni), "e")) ? (float)$this->vauni : $this->vauni; 
         $this->vauni = (string)$this->vauni;
         $this->vatot = $rs->fields[15] ;  
         $this->vatot = (strpos(strtolower($this->vatot), "e")) ? (float)$this->vatot : $this->vatot; 
         $this->vatot = (string)$this->vatot;
         $this->tdhab = $rs->fields[16] ;  
         $this->nithab = $rs->fields[17] ;  
         $this->apl1h = $rs->fields[18] ;  
         $this->apl2h = $rs->fields[19] ;  
         $this->nom1h = $rs->fields[20] ;  
         $this->nom2h = $rs->fields[21] ;  
         $this->feent = $rs->fields[22] ;  
         $this->gen = $rs->fields[23] ;  
         $this->nuven = $rs->fields[24] ;  
         $this->nuven = (strpos(strtolower($this->nuven), "e")) ? (float)$this->nuven : $this->nuven; 
         $this->nuven = (string)$this->nuven;
         $this->unim = $rs->fields[25] ;  
         $this->val1jun = $rs->fields[26] ;  
         //----- lookup - tdoc
         $this->look_tdoc = $this->tdoc; 
         $this->Lookup->lookup_tdoc($this->look_tdoc); 
         $this->look_tdoc = ($this->look_tdoc == "&nbsp;") ? "" : $this->look_tdoc; 
         //----- lookup - tifac
         $this->look_tifac = $this->tifac; 
         $this->Lookup->lookup_tifac($this->look_tifac); 
         $this->look_tifac = ($this->look_tifac == "&nbsp;") ? "" : $this->look_tifac; 
         //----- lookup - medpag
         $this->look_medpag = $this->medpag; 
         $this->Lookup->lookup_medpag($this->look_medpag); 
         $this->look_medpag = ($this->look_medpag == "&nbsp;") ? "" : $this->look_medpag; 
         $this->sc_proc_grid = true; 
         foreach ($_SESSION['sc_session'][$this->Ini->sc_page]['grid_dia_sin_iva_reporte']['field_order'] as $Cada_col)
         { 
            if (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off")
            { 
                $NM_func_exp = "NM_export_" . $Cada_col;
                $this->$NM_func_exp();
            } 
         } 
         if ($_SESSION['sc_session'][$this->Ini->sc_page]['grid_dia_sin_iva_reporte']['embutida'])
         { 
             $this->xml_registro .= "</" . $_SESSION['sc_session'][$this->Ini->sc_page]['grid_dia_sin_iva_reporte']['embutida_tit'] . ">\r\n";
         }
         elseif ($this->New_Format)
         {
             $this->xml_registro .= "</grid_dia_sin_iva_reporte>\r\n";
         }
         else
         {
             $this->xml_registro .= " />\r\n";
         }
         if (!$_SESSION['sc_session'][$this->Ini->sc_page]['grid_dia_sin_iva_reporte']['embutida'])
         { 
             fwrite($xml_f, $this->xml_registro);
             if ($this->Grava_view)
             {
                fwrite($xml_v, $this->xml_registro);
             }
         }
         $rs->MoveNext();
      }
      if ($_SESSION['sc_session'][$this->Ini->sc_page]['grid_dia_sin_iva_reporte']['embutida'])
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
                  $Mens_bar  = NM_charset_to_utf8($this->Ini->Nm_lang['lang_othr_prcs']);
                  $Mens_smry = NM_charset_to_utf8($this->Ini->Nm_lang['lang_othr_smry_titl']);
                  $this->pb->setProgressbarMessage($Mens_bar . ": " . $Mens_smry);
                  $this->pb->addSteps($this->PB_dif);
              }
              require_once($this->Ini->path_aplicacao . "grid_dia_sin_iva_reporte_res_xml.class.php");
              $this->Res = new grid_dia_sin_iva_reporte_res_xml();
              $this->prep_modulos("Res");
              $_SESSION['sc_session'][$this->Ini->sc_page]['grid_dia_sin_iva_reporte']['xml_res_grid'] = true;
              $this->Res->monta_xml();
          } 
          if (!$this->Ini->sc_export_ajax) {
              $Mens_bar = NM_charset_to_utf8($this->Ini->Nm_lang['lang_btns_export_finished']);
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
              $fp = @fopen(trim(str_replace(array(".zip",'"'), array(".log",""), $Zip_f)), 'w');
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
                  $Arq_res   = $_SESSION['sc_session'][$this->Ini->sc_page]['grid_dia_sin_iva_reporte']['xml_res_file']['xml'];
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
                  $fp = @fopen(trim(str_replace(array(".zip",'"'), array(".log",""), $Zip_f)), 'a');
                  if ($fp)
                  {
                      @fwrite($fp, $str_zip . "\r\n\r\n");
                      @fclose($fp);
                  }
                  unlink($_SESSION['sc_session'][$this->Ini->sc_page]['grid_dia_sin_iva_reporte']['xml_res_file']['xml']);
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
                  $fp = @fopen(trim(str_replace(array(".zip",'"'), array(".log",""), $Zip_f)), 'a');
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
                      $Arq_res   = $_SESSION['sc_session'][$this->Ini->sc_page]['grid_dia_sin_iva_reporte']['xml_res_file']['view'];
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
                      $fp = @fopen(trim(str_replace(array(".zip",'"'), array(".log",""), $Zip_f)), 'a');
                      if ($fp)
                      {
                          @fwrite($fp, $str_zip . "\r\n\r\n");
                          @fclose($fp);
                      }
                      unlink($_SESSION['sc_session'][$this->Ini->sc_page]['grid_dia_sin_iva_reporte']['xml_res_file']['view']);
                  }
              } 
              else 
              {
                  $this->Arquivo_view = $this->Arq_zip;
              } 
              unset($_SESSION['sc_session'][$this->Ini->sc_page]['grid_dia_sin_iva_reporte']['xml_res_grid']);
          } 
      }
      if(isset($_SESSION['sc_session'][$this->Ini->sc_page]['grid_dia_sin_iva_reporte']['export_sel_columns']['field_order']))
      {
          $_SESSION['sc_session'][$this->Ini->sc_page]['grid_dia_sin_iva_reporte']['field_order'] = $_SESSION['sc_session'][$this->Ini->sc_page]['grid_dia_sin_iva_reporte']['export_sel_columns']['field_order'];
          unset($_SESSION['sc_session'][$this->Ini->sc_page]['grid_dia_sin_iva_reporte']['export_sel_columns']['field_order']);
      }
      if(isset($_SESSION['sc_session'][$this->Ini->sc_page]['grid_dia_sin_iva_reporte']['export_sel_columns']['usr_cmp_sel']))
      {
          $_SESSION['sc_session'][$this->Ini->sc_page]['grid_dia_sin_iva_reporte']['usr_cmp_sel'] = $_SESSION['sc_session'][$this->Ini->sc_page]['grid_dia_sin_iva_reporte']['export_sel_columns']['usr_cmp_sel'];
          unset($_SESSION['sc_session'][$this->Ini->sc_page]['grid_dia_sin_iva_reporte']['export_sel_columns']['usr_cmp_sel']);
      }
      $rs->Close();
   }
   //----- tdoc
   function NM_export_tdoc()
   {
         if ($_SESSION['scriptcase']['charset'] == "UTF-8" && !NM_is_utf8($this->look_tdoc))
         {
             $this->look_tdoc = sc_convert_encoding($this->look_tdoc, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
          if ($this->Xml_tag_label)
          {
              $SC_Label = (isset($this->New_label['tdoc'])) ? $this->New_label['tdoc'] : "Tipo Doc."; 
          }
          else
          {
              $SC_Label = "tdoc"; 
          }
          $this->clear_tag($SC_Label); 
         if ($this->New_Format)
         {
             $this->xml_registro .= " <" . $SC_Label . ">" . $this->trata_dados($this->look_tdoc) . "</" . $SC_Label . ">\r\n";
         }
         else
         {
             $this->xml_registro .= " " . $SC_Label . " =\"" . $this->trata_dados($this->look_tdoc) . "\"";
         }
   }
   //----- nid
   function NM_export_nid()
   {
         if ($_SESSION['scriptcase']['charset'] == "UTF-8" && !NM_is_utf8($this->nid))
         {
             $this->nid = sc_convert_encoding($this->nid, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
          if ($this->Xml_tag_label)
          {
              $SC_Label = (isset($this->New_label['nid'])) ? $this->New_label['nid'] : "Num. Doc."; 
          }
          else
          {
              $SC_Label = "nid"; 
          }
          $this->clear_tag($SC_Label); 
         if ($this->New_Format)
         {
             $this->xml_registro .= " <" . $SC_Label . ">" . $this->trata_dados($this->nid) . "</" . $SC_Label . ">\r\n";
         }
         else
         {
             $this->xml_registro .= " " . $SC_Label . " =\"" . $this->trata_dados($this->nid) . "\"";
         }
   }
   //----- apl1
   function NM_export_apl1()
   {
         if ($_SESSION['scriptcase']['charset'] == "UTF-8" && !NM_is_utf8($this->apl1))
         {
             $this->apl1 = sc_convert_encoding($this->apl1, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
          if ($this->Xml_tag_label)
          {
              $SC_Label = (isset($this->New_label['apl1'])) ? $this->New_label['apl1'] : "Prim. apellido"; 
          }
          else
          {
              $SC_Label = "apl1"; 
          }
          $this->clear_tag($SC_Label); 
         if ($this->New_Format)
         {
             $this->xml_registro .= " <" . $SC_Label . ">" . $this->trata_dados($this->apl1) . "</" . $SC_Label . ">\r\n";
         }
         else
         {
             $this->xml_registro .= " " . $SC_Label . " =\"" . $this->trata_dados($this->apl1) . "\"";
         }
   }
   //----- apl2
   function NM_export_apl2()
   {
         if ($_SESSION['scriptcase']['charset'] == "UTF-8" && !NM_is_utf8($this->apl2))
         {
             $this->apl2 = sc_convert_encoding($this->apl2, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
          if ($this->Xml_tag_label)
          {
              $SC_Label = (isset($this->New_label['apl2'])) ? $this->New_label['apl2'] : "Seg. apellido"; 
          }
          else
          {
              $SC_Label = "apl2"; 
          }
          $this->clear_tag($SC_Label); 
         if ($this->New_Format)
         {
             $this->xml_registro .= " <" . $SC_Label . ">" . $this->trata_dados($this->apl2) . "</" . $SC_Label . ">\r\n";
         }
         else
         {
             $this->xml_registro .= " " . $SC_Label . " =\"" . $this->trata_dados($this->apl2) . "\"";
         }
   }
   //----- nom1
   function NM_export_nom1()
   {
         if ($_SESSION['scriptcase']['charset'] == "UTF-8" && !NM_is_utf8($this->nom1))
         {
             $this->nom1 = sc_convert_encoding($this->nom1, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
          if ($this->Xml_tag_label)
          {
              $SC_Label = (isset($this->New_label['nom1'])) ? $this->New_label['nom1'] : "Prim. nombre"; 
          }
          else
          {
              $SC_Label = "nom1"; 
          }
          $this->clear_tag($SC_Label); 
         if ($this->New_Format)
         {
             $this->xml_registro .= " <" . $SC_Label . ">" . $this->trata_dados($this->nom1) . "</" . $SC_Label . ">\r\n";
         }
         else
         {
             $this->xml_registro .= " " . $SC_Label . " =\"" . $this->trata_dados($this->nom1) . "\"";
         }
   }
   //----- nom2
   function NM_export_nom2()
   {
         if ($_SESSION['scriptcase']['charset'] == "UTF-8" && !NM_is_utf8($this->nom2))
         {
             $this->nom2 = sc_convert_encoding($this->nom2, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
          if ($this->Xml_tag_label)
          {
              $SC_Label = (isset($this->New_label['nom2'])) ? $this->New_label['nom2'] : "Seg. nombre"; 
          }
          else
          {
              $SC_Label = "nom2"; 
          }
          $this->clear_tag($SC_Label); 
         if ($this->New_Format)
         {
             $this->xml_registro .= " <" . $SC_Label . ">" . $this->trata_dados($this->nom2) . "</" . $SC_Label . ">\r\n";
         }
         else
         {
             $this->xml_registro .= " " . $SC_Label . " =\"" . $this->trata_dados($this->nom2) . "\"";
         }
   }
   //----- tifac
   function NM_export_tifac()
   {
         if ($_SESSION['scriptcase']['charset'] == "UTF-8" && !NM_is_utf8($this->look_tifac))
         {
             $this->look_tifac = sc_convert_encoding($this->look_tifac, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
          if ($this->Xml_tag_label)
          {
              $SC_Label = (isset($this->New_label['tifac'])) ? $this->New_label['tifac'] : "Tipo factura"; 
          }
          else
          {
              $SC_Label = "tifac"; 
          }
          $this->clear_tag($SC_Label); 
         if ($this->New_Format)
         {
             $this->xml_registro .= " <" . $SC_Label . ">" . $this->trata_dados($this->look_tifac) . "</" . $SC_Label . ">\r\n";
         }
         else
         {
             $this->xml_registro .= " " . $SC_Label . " =\"" . $this->trata_dados($this->look_tifac) . "\"";
         }
   }
   //----- nufac
   function NM_export_nufac()
   {
         if ($_SESSION['scriptcase']['charset'] == "UTF-8" && !NM_is_utf8($this->nufac))
         {
             $this->nufac = sc_convert_encoding($this->nufac, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
          if ($this->Xml_tag_label)
          {
              $SC_Label = (isset($this->New_label['nufac'])) ? $this->New_label['nufac'] : "Num. factura"; 
          }
          else
          {
              $SC_Label = "nufac"; 
          }
          $this->clear_tag($SC_Label); 
         if ($this->New_Format)
         {
             $this->xml_registro .= " <" . $SC_Label . ">" . $this->trata_dados($this->nufac) . "</" . $SC_Label . ">\r\n";
         }
         else
         {
             $this->xml_registro .= " " . $SC_Label . " =\"" . $this->trata_dados($this->nufac) . "\"";
         }
   }
   //----- dptofac
   function NM_export_dptofac()
   {
         if ($_SESSION['scriptcase']['charset'] == "UTF-8" && !NM_is_utf8($this->dptofac))
         {
             $this->dptofac = sc_convert_encoding($this->dptofac, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
          if ($this->Xml_tag_label)
          {
              $SC_Label = (isset($this->New_label['dptofac'])) ? $this->New_label['dptofac'] : "Cod. Dane Dpto."; 
          }
          else
          {
              $SC_Label = "dptofac"; 
          }
          $this->clear_tag($SC_Label); 
         if ($this->New_Format)
         {
             $this->xml_registro .= " <" . $SC_Label . ">" . $this->trata_dados($this->dptofac) . "</" . $SC_Label . ">\r\n";
         }
         else
         {
             $this->xml_registro .= " " . $SC_Label . " =\"" . $this->trata_dados($this->dptofac) . "\"";
         }
   }
   //----- munfac
   function NM_export_munfac()
   {
         if ($_SESSION['scriptcase']['charset'] == "UTF-8" && !NM_is_utf8($this->munfac))
         {
             $this->munfac = sc_convert_encoding($this->munfac, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
          if ($this->Xml_tag_label)
          {
              $SC_Label = (isset($this->New_label['munfac'])) ? $this->New_label['munfac'] : "Cod. Dane Mun."; 
          }
          else
          {
              $SC_Label = "munfac"; 
          }
          $this->clear_tag($SC_Label); 
         if ($this->New_Format)
         {
             $this->xml_registro .= " <" . $SC_Label . ">" . $this->trata_dados($this->munfac) . "</" . $SC_Label . ">\r\n";
         }
         else
         {
             $this->xml_registro .= " " . $SC_Label . " =\"" . $this->trata_dados($this->munfac) . "\"";
         }
   }
   //----- fefac
   function NM_export_fefac()
   {
             $conteudo_x =  $this->fefac;
             nm_conv_limpa_dado($conteudo_x, "YYYY-MM-DD");
             if (is_numeric($conteudo_x) && strlen($conteudo_x) > 0) 
             { 
                 $this->nm_data->SetaData($this->fefac, "YYYY-MM-DD  ");
                 $this->fefac = $this->nm_data->FormataSaida($this->nm_data->FormatRegion("DT", "ddmmaaaa"));
             } 
          if ($this->Xml_tag_label)
          {
              $SC_Label = (isset($this->New_label['fefac'])) ? $this->New_label['fefac'] : "Fecha"; 
          }
          else
          {
              $SC_Label = "fefac"; 
          }
          $this->clear_tag($SC_Label); 
         if ($this->New_Format)
         {
             $this->xml_registro .= " <" . $SC_Label . ">" . $this->trata_dados($this->fefac) . "</" . $SC_Label . ">\r\n";
         }
         else
         {
             $this->xml_registro .= " " . $SC_Label . " =\"" . $this->trata_dados($this->fefac) . "\"";
         }
   }
   //----- medpag
   function NM_export_medpag()
   {
         if ($_SESSION['scriptcase']['charset'] == "UTF-8" && !NM_is_utf8($this->look_medpag))
         {
             $this->look_medpag = sc_convert_encoding($this->look_medpag, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
          if ($this->Xml_tag_label)
          {
              $SC_Label = (isset($this->New_label['medpag'])) ? $this->New_label['medpag'] : "Medio de pago"; 
          }
          else
          {
              $SC_Label = "medpag"; 
          }
          $this->clear_tag($SC_Label); 
         if ($this->New_Format)
         {
             $this->xml_registro .= " <" . $SC_Label . ">" . $this->trata_dados($this->look_medpag) . "</" . $SC_Label . ">\r\n";
         }
         else
         {
             $this->xml_registro .= " " . $SC_Label . " =\"" . $this->trata_dados($this->look_medpag) . "\"";
         }
   }
   //----- ncom
   function NM_export_ncom()
   {
         if ($_SESSION['scriptcase']['charset'] == "UTF-8" && !NM_is_utf8($this->ncom))
         {
             $this->ncom = sc_convert_encoding($this->ncom, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
          if ($this->Xml_tag_label)
          {
              $SC_Label = (isset($this->New_label['ncom'])) ? $this->New_label['ncom'] : "Comprobante"; 
          }
          else
          {
              $SC_Label = "ncom"; 
          }
          $this->clear_tag($SC_Label); 
         if ($this->New_Format)
         {
             $this->xml_registro .= " <" . $SC_Label . ">" . $this->trata_dados($this->ncom) . "</" . $SC_Label . ">\r\n";
         }
         else
         {
             $this->xml_registro .= " " . $SC_Label . " =\"" . $this->trata_dados($this->ncom) . "\"";
         }
   }
   //----- descc
   function NM_export_descc()
   {
         if ($_SESSION['scriptcase']['charset'] == "UTF-8" && !NM_is_utf8($this->descc))
         {
             $this->descc = sc_convert_encoding($this->descc, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
          if ($this->Xml_tag_label)
          {
              $SC_Label = (isset($this->New_label['descc'])) ? $this->New_label['descc'] : "Producto"; 
          }
          else
          {
              $SC_Label = "descc"; 
          }
          $this->clear_tag($SC_Label); 
         if ($this->New_Format)
         {
             $this->xml_registro .= " <" . $SC_Label . ">" . $this->trata_dados($this->descc) . "</" . $SC_Label . ">\r\n";
         }
         else
         {
             $this->xml_registro .= " " . $SC_Label . " =\"" . $this->trata_dados($this->descc) . "\"";
         }
   }
   //----- vauni
   function NM_export_vauni()
   {
             nmgp_Form_Num_Val($this->vauni, $_SESSION['scriptcase']['reg_conf']['grup_num'], $_SESSION['scriptcase']['reg_conf']['dec_num'], "0", "S", "2", "", "N:" . $_SESSION['scriptcase']['reg_conf']['neg_num'] , $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['num_group_digit']) ; 
          if ($this->Xml_tag_label)
          {
              $SC_Label = (isset($this->New_label['vauni'])) ? $this->New_label['vauni'] : "Valor Unidad"; 
          }
          else
          {
              $SC_Label = "vauni"; 
          }
          $this->clear_tag($SC_Label); 
         if ($this->New_Format)
         {
             $this->xml_registro .= " <" . $SC_Label . ">" . $this->trata_dados($this->vauni) . "</" . $SC_Label . ">\r\n";
         }
         else
         {
             $this->xml_registro .= " " . $SC_Label . " =\"" . $this->trata_dados($this->vauni) . "\"";
         }
   }
   //----- vatot
   function NM_export_vatot()
   {
             nmgp_Form_Num_Val($this->vatot, $_SESSION['scriptcase']['reg_conf']['grup_num'], $_SESSION['scriptcase']['reg_conf']['dec_num'], "0", "S", "2", "", "N:" . $_SESSION['scriptcase']['reg_conf']['neg_num'] , $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['num_group_digit']) ; 
          if ($this->Xml_tag_label)
          {
              $SC_Label = (isset($this->New_label['vatot'])) ? $this->New_label['vatot'] : "Valor total"; 
          }
          else
          {
              $SC_Label = "vatot"; 
          }
          $this->clear_tag($SC_Label); 
         if ($this->New_Format)
         {
             $this->xml_registro .= " <" . $SC_Label . ">" . $this->trata_dados($this->vatot) . "</" . $SC_Label . ">\r\n";
         }
         else
         {
             $this->xml_registro .= " " . $SC_Label . " =\"" . $this->trata_dados($this->vatot) . "\"";
         }
   }
   //----- tdhab
   function NM_export_tdhab()
   {
         if ($_SESSION['scriptcase']['charset'] == "UTF-8" && !NM_is_utf8($this->tdhab))
         {
             $this->tdhab = sc_convert_encoding($this->tdhab, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
          if ($this->Xml_tag_label)
          {
              $SC_Label = (isset($this->New_label['tdhab'])) ? $this->New_label['tdhab'] : "Tipo docu."; 
          }
          else
          {
              $SC_Label = "tdhab"; 
          }
          $this->clear_tag($SC_Label); 
         if ($this->New_Format)
         {
             $this->xml_registro .= " <" . $SC_Label . ">" . $this->trata_dados($this->tdhab) . "</" . $SC_Label . ">\r\n";
         }
         else
         {
             $this->xml_registro .= " " . $SC_Label . " =\"" . $this->trata_dados($this->tdhab) . "\"";
         }
   }
   //----- nithab
   function NM_export_nithab()
   {
         if ($_SESSION['scriptcase']['charset'] == "UTF-8" && !NM_is_utf8($this->nithab))
         {
             $this->nithab = sc_convert_encoding($this->nithab, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
          if ($this->Xml_tag_label)
          {
              $SC_Label = (isset($this->New_label['nithab'])) ? $this->New_label['nithab'] : "Nithab"; 
          }
          else
          {
              $SC_Label = "nithab"; 
          }
          $this->clear_tag($SC_Label); 
         if ($this->New_Format)
         {
             $this->xml_registro .= " <" . $SC_Label . ">" . $this->trata_dados($this->nithab) . "</" . $SC_Label . ">\r\n";
         }
         else
         {
             $this->xml_registro .= " " . $SC_Label . " =\"" . $this->trata_dados($this->nithab) . "\"";
         }
   }
   //----- apl1h
   function NM_export_apl1h()
   {
         if ($_SESSION['scriptcase']['charset'] == "UTF-8" && !NM_is_utf8($this->apl1h))
         {
             $this->apl1h = sc_convert_encoding($this->apl1h, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
          if ($this->Xml_tag_label)
          {
              $SC_Label = (isset($this->New_label['apl1h'])) ? $this->New_label['apl1h'] : "Apl 1h"; 
          }
          else
          {
              $SC_Label = "apl1h"; 
          }
          $this->clear_tag($SC_Label); 
         if ($this->New_Format)
         {
             $this->xml_registro .= " <" . $SC_Label . ">" . $this->trata_dados($this->apl1h) . "</" . $SC_Label . ">\r\n";
         }
         else
         {
             $this->xml_registro .= " " . $SC_Label . " =\"" . $this->trata_dados($this->apl1h) . "\"";
         }
   }
   //----- apl2h
   function NM_export_apl2h()
   {
         if ($_SESSION['scriptcase']['charset'] == "UTF-8" && !NM_is_utf8($this->apl2h))
         {
             $this->apl2h = sc_convert_encoding($this->apl2h, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
          if ($this->Xml_tag_label)
          {
              $SC_Label = (isset($this->New_label['apl2h'])) ? $this->New_label['apl2h'] : "Apl 2h"; 
          }
          else
          {
              $SC_Label = "apl2h"; 
          }
          $this->clear_tag($SC_Label); 
         if ($this->New_Format)
         {
             $this->xml_registro .= " <" . $SC_Label . ">" . $this->trata_dados($this->apl2h) . "</" . $SC_Label . ">\r\n";
         }
         else
         {
             $this->xml_registro .= " " . $SC_Label . " =\"" . $this->trata_dados($this->apl2h) . "\"";
         }
   }
   //----- nom1h
   function NM_export_nom1h()
   {
         if ($_SESSION['scriptcase']['charset'] == "UTF-8" && !NM_is_utf8($this->nom1h))
         {
             $this->nom1h = sc_convert_encoding($this->nom1h, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
          if ($this->Xml_tag_label)
          {
              $SC_Label = (isset($this->New_label['nom1h'])) ? $this->New_label['nom1h'] : "Nom 1h"; 
          }
          else
          {
              $SC_Label = "nom1h"; 
          }
          $this->clear_tag($SC_Label); 
         if ($this->New_Format)
         {
             $this->xml_registro .= " <" . $SC_Label . ">" . $this->trata_dados($this->nom1h) . "</" . $SC_Label . ">\r\n";
         }
         else
         {
             $this->xml_registro .= " " . $SC_Label . " =\"" . $this->trata_dados($this->nom1h) . "\"";
         }
   }
   //----- nom2h
   function NM_export_nom2h()
   {
         if ($_SESSION['scriptcase']['charset'] == "UTF-8" && !NM_is_utf8($this->nom2h))
         {
             $this->nom2h = sc_convert_encoding($this->nom2h, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
          if ($this->Xml_tag_label)
          {
              $SC_Label = (isset($this->New_label['nom2h'])) ? $this->New_label['nom2h'] : "Nom 2h"; 
          }
          else
          {
              $SC_Label = "nom2h"; 
          }
          $this->clear_tag($SC_Label); 
         if ($this->New_Format)
         {
             $this->xml_registro .= " <" . $SC_Label . ">" . $this->trata_dados($this->nom2h) . "</" . $SC_Label . ">\r\n";
         }
         else
         {
             $this->xml_registro .= " " . $SC_Label . " =\"" . $this->trata_dados($this->nom2h) . "\"";
         }
   }
   //----- feent
   function NM_export_feent()
   {
             $conteudo_x =  $this->feent;
             nm_conv_limpa_dado($conteudo_x, "YYYY-MM-DD");
             if (is_numeric($conteudo_x) && strlen($conteudo_x) > 0) 
             { 
                 $this->nm_data->SetaData($this->feent, "YYYY-MM-DD  ");
                 $this->feent = $this->nm_data->FormataSaida($this->nm_data->FormatRegion("DT", "ddmmaaaa"));
             } 
          if ($this->Xml_tag_label)
          {
              $SC_Label = (isset($this->New_label['feent'])) ? $this->New_label['feent'] : "Feent"; 
          }
          else
          {
              $SC_Label = "feent"; 
          }
          $this->clear_tag($SC_Label); 
         if ($this->New_Format)
         {
             $this->xml_registro .= " <" . $SC_Label . ">" . $this->trata_dados($this->feent) . "</" . $SC_Label . ">\r\n";
         }
         else
         {
             $this->xml_registro .= " " . $SC_Label . " =\"" . $this->trata_dados($this->feent) . "\"";
         }
   }
   //----- gen
   function NM_export_gen()
   {
         if ($_SESSION['scriptcase']['charset'] == "UTF-8" && !NM_is_utf8($this->gen))
         {
             $this->gen = sc_convert_encoding($this->gen, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
          if ($this->Xml_tag_label)
          {
              $SC_Label = (isset($this->New_label['gen'])) ? $this->New_label['gen'] : "Gen"; 
          }
          else
          {
              $SC_Label = "gen"; 
          }
          $this->clear_tag($SC_Label); 
         if ($this->New_Format)
         {
             $this->xml_registro .= " <" . $SC_Label . ">" . $this->trata_dados($this->gen) . "</" . $SC_Label . ">\r\n";
         }
         else
         {
             $this->xml_registro .= " " . $SC_Label . " =\"" . $this->trata_dados($this->gen) . "\"";
         }
   }
   //----- nuven
   function NM_export_nuven()
   {
             nmgp_Form_Num_Val($this->nuven, $_SESSION['scriptcase']['reg_conf']['grup_num'], $_SESSION['scriptcase']['reg_conf']['dec_num'], "0", "S", "2", "", "N:" . $_SESSION['scriptcase']['reg_conf']['neg_num'] , $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['num_group_digit']) ; 
          if ($this->Xml_tag_label)
          {
              $SC_Label = (isset($this->New_label['nuven'])) ? $this->New_label['nuven'] : "Nuven"; 
          }
          else
          {
              $SC_Label = "nuven"; 
          }
          $this->clear_tag($SC_Label); 
         if ($this->New_Format)
         {
             $this->xml_registro .= " <" . $SC_Label . ">" . $this->trata_dados($this->nuven) . "</" . $SC_Label . ">\r\n";
         }
         else
         {
             $this->xml_registro .= " " . $SC_Label . " =\"" . $this->trata_dados($this->nuven) . "\"";
         }
   }
   //----- unim
   function NM_export_unim()
   {
         if ($_SESSION['scriptcase']['charset'] == "UTF-8" && !NM_is_utf8($this->unim))
         {
             $this->unim = sc_convert_encoding($this->unim, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
          if ($this->Xml_tag_label)
          {
              $SC_Label = (isset($this->New_label['unim'])) ? $this->New_label['unim'] : "Unim"; 
          }
          else
          {
              $SC_Label = "unim"; 
          }
          $this->clear_tag($SC_Label); 
         if ($this->New_Format)
         {
             $this->xml_registro .= " <" . $SC_Label . ">" . $this->trata_dados($this->unim) . "</" . $SC_Label . ">\r\n";
         }
         else
         {
             $this->xml_registro .= " " . $SC_Label . " =\"" . $this->trata_dados($this->unim) . "\"";
         }
   }
   //----- val1jun
   function NM_export_val1jun()
   {
         if ($_SESSION['scriptcase']['charset'] == "UTF-8" && !NM_is_utf8($this->val1jun))
         {
             $this->val1jun = sc_convert_encoding($this->val1jun, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
          if ($this->Xml_tag_label)
          {
              $SC_Label = (isset($this->New_label['val1jun'])) ? $this->New_label['val1jun'] : "Val 1jun"; 
          }
          else
          {
              $SC_Label = "val1jun"; 
          }
          $this->clear_tag($SC_Label); 
         if ($this->New_Format)
         {
             $this->xml_registro .= " <" . $SC_Label . ">" . $this->trata_dados($this->val1jun) . "</" . $SC_Label . ">\r\n";
         }
         else
         {
             $this->xml_registro .= " " . $SC_Label . " =\"" . $this->trata_dados($this->val1jun) . "\"";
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
      unset($_SESSION['sc_session'][$this->Ini->sc_page]['grid_dia_sin_iva_reporte']['xml_file']);
      if (is_file($this->Ini->root . $this->Ini->path_imag_temp . "/" . $this->Arquivo))
      {
          $_SESSION['sc_session'][$this->Ini->sc_page]['grid_dia_sin_iva_reporte']['xml_file'] = $this->Ini->root . $this->Ini->path_imag_temp . "/" . $this->Arquivo;
      }
      $path_doc_md5 = md5($this->Ini->path_imag_temp . "/" . $this->Arquivo);
      $_SESSION['sc_session'][$this->Ini->sc_page]['grid_dia_sin_iva_reporte'][$path_doc_md5][0] = $this->Ini->path_imag_temp . "/" . $this->Arquivo;
      $_SESSION['sc_session'][$this->Ini->sc_page]['grid_dia_sin_iva_reporte'][$path_doc_md5][1] = $this->Tit_doc;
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
      unset($_SESSION['sc_session'][$this->Ini->sc_page]['grid_dia_sin_iva_reporte']['xml_file']);
      if (is_file($this->Ini->root . $this->Ini->path_imag_temp . "/" . $this->Arquivo))
      {
          $_SESSION['sc_session'][$this->Ini->sc_page]['grid_dia_sin_iva_reporte']['xml_file'] = $this->Ini->root . $this->Ini->path_imag_temp . "/" . $this->Arquivo;
      }
      $path_doc_md5 = md5($this->Ini->path_imag_temp . "/" . $this->Arquivo);
      $_SESSION['sc_session'][$this->Ini->sc_page]['grid_dia_sin_iva_reporte'][$path_doc_md5][0] = $this->Ini->path_imag_temp . "/" . $this->Arquivo;
      $_SESSION['sc_session'][$this->Ini->sc_page]['grid_dia_sin_iva_reporte'][$path_doc_md5][1] = $this->Tit_doc;
?>
<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN"
            "http://www.w3.org/TR/1999/REC-html401-19991224/loose.dtd">
<HTML<?php echo $_SESSION['scriptcase']['reg_conf']['html_dir'] ?>>
<HEAD>
 <TITLE><?php echo $this->Ini->Nm_lang['lang_othr_grid_title'] ?> día sin IVA -  <?php echo $_SESSION['fecha'] ?> :: XML</TITLE>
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
<form name="Fdown" method="get" action="grid_dia_sin_iva_reporte_download.php" target="_blank" style="display: none"> 
<input type="hidden" name="script_case_init" value="<?php echo NM_encode_input($this->Ini->sc_page); ?>"> 
<input type="hidden" name="nm_tit_doc" value="grid_dia_sin_iva_reporte"> 
<input type="hidden" name="nm_name_doc" value="<?php echo $path_doc_md5 ?>"> 
</form>
<FORM name="F0" method=post action="./" style="display: none"> 
<INPUT type="hidden" name="script_case_init" value="<?php echo NM_encode_input($this->Ini->sc_page); ?>"> 
<INPUT type="hidden" name="script_case_session" value="<?php echo NM_encode_input(session_id()); ?>"> 
<INPUT type="hidden" name="nmgp_opcao" value="<?php echo NM_encode_input($_SESSION['sc_session'][$this->Ini->sc_page]['grid_dia_sin_iva_reporte']['xml_return']); ?>"> 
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
