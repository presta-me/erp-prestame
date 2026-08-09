<?php

class grid_informe_facturas_deuda_rtf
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
                   nm_limpa_str_grid_informe_facturas_deuda($cadapar[1]);
                   nm_protect_num_grid_informe_facturas_deuda($cadapar[0], $cadapar[1]);
                   if ($cadapar[1] == "@ ") {$cadapar[1] = trim($cadapar[1]); }
                   $Tmp_par   = $cadapar[0];
                   $$Tmp_par = $cadapar[1];
                   if ($Tmp_par == "nmgp_opcao")
                   {
                       $_SESSION['sc_session'][$script_case_init]['grid_informe_facturas_deuda']['opcao'] = $cadapar[1];
                   }
               }
          }
      }
      $dir_raiz          = strrpos($_SERVER['PHP_SELF'],"/") ;  
      $dir_raiz          = substr($_SERVER['PHP_SELF'], 0, $dir_raiz + 1) ;  
      $this->nm_location = $this->Ini->sc_protocolo . $this->Ini->server . $dir_raiz; 
      require_once($this->Ini->path_aplicacao . "grid_informe_facturas_deuda_total.class.php"); 
      $this->Tot      = new grid_informe_facturas_deuda_total($this->Ini->sc_page);
      $this->prep_modulos("Tot");
      $Gb_geral = "quebra_geral_" . $_SESSION['sc_session'][$this->Ini->sc_page]['grid_informe_facturas_deuda']['SC_Ind_Groupby'];
      if (method_exists($this->Tot,$Gb_geral))
      {
          $this->Tot->$Gb_geral();
          $this->count_ger = $_SESSION['sc_session'][$this->Ini->sc_page]['grid_informe_facturas_deuda']['tot_geral'][1];
          $this->sum_saldo_credito = $_SESSION['sc_session'][$this->Ini->sc_page]['grid_informe_facturas_deuda']['tot_geral'][2];
      }
      if (!$this->Ini->sc_export_ajax) {
          require_once($this->Ini->path_lib_php . "/sc_progress_bar.php");
          $this->pb = new scProgressBar();
          $this->pb->setRoot($this->Ini->root);
          $this->pb->setDir($_SESSION['scriptcase']['grid_informe_facturas_deuda']['glo_nm_path_imag_temp'] . "/");
          $this->pb->setProgressbarMd5($_GET['pbmd5']);
          $this->pb->initialize();
          $this->pb->setReturnUrl("./");
          $this->pb->setReturnOption('volta_grid');
          $this->pb->setTotalSteps($this->count_ger);
      }
      $this->Arquivo    = "sc_rtf";
      $this->Arquivo   .= "_" . date("YmdHis") . "_" . rand(0, 1000);
      $this->Arquivo   .= "_grid_informe_facturas_deuda";
      $this->Arquivo   .= ".rtf";
      $this->Tit_doc    = "grid_informe_facturas_deuda.rtf";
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
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['grid_informe_facturas_deuda']['rtf_name']))
      {
          $this->Arquivo = $_SESSION['sc_session'][$this->Ini->sc_page]['grid_informe_facturas_deuda']['rtf_name'];
          $this->Tit_doc = $_SESSION['sc_session'][$this->Ini->sc_page]['grid_informe_facturas_deuda']['rtf_name'];
          unset($_SESSION['sc_session'][$this->Ini->sc_page]['grid_informe_facturas_deuda']['rtf_name']);
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf']['grid_informe_facturas_deuda']['field_display']) && !empty($_SESSION['scriptcase']['sc_apl_conf']['grid_informe_facturas_deuda']['field_display']))
      {
          foreach ($_SESSION['scriptcase']['sc_apl_conf']['grid_informe_facturas_deuda']['field_display'] as $NM_cada_field => $NM_cada_opc)
          {
              $this->NM_cmp_hidden[$NM_cada_field] = $NM_cada_opc;
          }
      }
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['grid_informe_facturas_deuda']['usr_cmp_sel']) && !empty($_SESSION['sc_session'][$this->Ini->sc_page]['grid_informe_facturas_deuda']['usr_cmp_sel']))
      {
          foreach ($_SESSION['sc_session'][$this->Ini->sc_page]['grid_informe_facturas_deuda']['usr_cmp_sel'] as $NM_cada_field => $NM_cada_opc)
          {
              $this->NM_cmp_hidden[$NM_cada_field] = $NM_cada_opc;
          }
      }
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['grid_informe_facturas_deuda']['php_cmp_sel']) && !empty($_SESSION['sc_session'][$this->Ini->sc_page]['grid_informe_facturas_deuda']['php_cmp_sel']))
      {
          foreach ($_SESSION['sc_session'][$this->Ini->sc_page]['grid_informe_facturas_deuda']['php_cmp_sel'] as $NM_cada_field => $NM_cada_opc)
          {
              $this->NM_cmp_hidden[$NM_cada_field] = $NM_cada_opc;
          }
      }
      $this->sc_where_orig   = $_SESSION['sc_session'][$this->Ini->sc_page]['grid_informe_facturas_deuda']['where_orig'];
      $this->sc_where_atual  = $_SESSION['sc_session'][$this->Ini->sc_page]['grid_informe_facturas_deuda']['where_pesq'];
      $this->sc_where_filtro = $_SESSION['sc_session'][$this->Ini->sc_page]['grid_informe_facturas_deuda']['where_pesq_filtro'];
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['grid_informe_facturas_deuda']['campos_busca']) && !empty($_SESSION['sc_session'][$this->Ini->sc_page]['grid_informe_facturas_deuda']['campos_busca']))
      { 
          $Busca_temp = $_SESSION['sc_session'][$this->Ini->sc_page]['grid_informe_facturas_deuda']['campos_busca'];
          if ($_SESSION['scriptcase']['charset'] != "UTF-8")
          {
              $Busca_temp = NM_conv_charset($Busca_temp, $_SESSION['scriptcase']['charset'], "UTF-8");
          }
          $this->fecha_limite = $Busca_temp['fecha_limite']; 
          $tmp_pos = strpos($this->fecha_limite, "##@@");
          if ($tmp_pos !== false && !is_array($this->fecha_limite))
          {
              $this->fecha_limite = substr($this->fecha_limite, 0, $tmp_pos);
          }
          $this->fecha_limite_2 = $Busca_temp['fecha_limite_input_2']; 
          $this->subcentro = $Busca_temp['subcentro']; 
          $tmp_pos = strpos($this->subcentro, "##@@");
          if ($tmp_pos !== false && !is_array($this->subcentro))
          {
              $this->subcentro = substr($this->subcentro, 0, $tmp_pos);
          }
      } 
      $this->arr_export = array('label' => array(), 'lines' => array());
      $this->arr_span   = array();

      $this->Texto_tag .= "<table>\r\n";
      $this->Texto_tag .= "<tr>\r\n";
      foreach ($_SESSION['sc_session'][$this->Ini->sc_page]['grid_informe_facturas_deuda']['field_order'] as $Cada_col)
      { 
          $SC_Label = (isset($this->New_label['fecha_facturap'])) ? $this->New_label['fecha_facturap'] : "Fecha Factura"; 
          if ($Cada_col == "fecha_facturap" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              $SC_Label = NM_charset_to_utf8($SC_Label);
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['fecha_limite'])) ? $this->New_label['fecha_limite'] : "Fecha Limite"; 
          if ($Cada_col == "fecha_limite" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              $SC_Label = NM_charset_to_utf8($SC_Label);
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['factura_proveedor'])) ? $this->New_label['factura_proveedor'] : "Factura Proveedor"; 
          if ($Cada_col == "factura_proveedor" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              $SC_Label = NM_charset_to_utf8($SC_Label);
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['identificacion'])) ? $this->New_label['identificacion'] : "Identificacion"; 
          if ($Cada_col == "identificacion" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              $SC_Label = NM_charset_to_utf8($SC_Label);
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['proveedor'])) ? $this->New_label['proveedor'] : "Proveedor"; 
          if ($Cada_col == "proveedor" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              $SC_Label = NM_charset_to_utf8($SC_Label);
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['anticipo'])) ? $this->New_label['anticipo'] : "Anticipo Utilizado"; 
          if ($Cada_col == "anticipo" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              $SC_Label = NM_charset_to_utf8($SC_Label);
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['saldo_credito'])) ? $this->New_label['saldo_credito'] : "Saldo Credito"; 
          if ($Cada_col == "saldo_credito" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              $SC_Label = NM_charset_to_utf8($SC_Label);
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['subcentro'])) ? $this->New_label['subcentro'] : "Subcentro"; 
          if ($Cada_col == "subcentro" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              $SC_Label = NM_charset_to_utf8($SC_Label);
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['fecha'])) ? $this->New_label['fecha'] : "Fecha"; 
          if ($Cada_col == "fecha" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              $SC_Label = NM_charset_to_utf8($SC_Label);
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['fecha_causacion'])) ? $this->New_label['fecha_causacion'] : "Fecha Causacion"; 
          if ($Cada_col == "fecha_causacion" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              $SC_Label = NM_charset_to_utf8($SC_Label);
              $SC_Label = str_replace('<', '&lt;', $SC_Label);
              $SC_Label = str_replace('>', '&gt;', $SC_Label);
              $this->Texto_tag .= "<td>" . $SC_Label . "</td>\r\n";
          }
          $SC_Label = (isset($this->New_label['tipo'])) ? $this->New_label['tipo'] : "Tipo"; 
          if ($Cada_col == "tipo" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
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
      $nmgp_select_count = "SELECT count(*) AS countTest from (SELECT      fecha,     fecha_limite,     date(fechacausacion) as fecha_causacion,     factura_proveedor, fecha_facturap,     (SELECT coalesce(identificacion,0) FROM proveedores WHERE idproveedores=proveedorid) as identificacion,     (SELECT (SELECT n.nombre FROM tipo_identifica n WHERE tipoidentificacion=idtipo_identifica) FROM proveedores WHERE idproveedores=proveedorid) as      tipo,     (SELECT  CONCAT(coalesce(razon_social,'')) FROM proveedores WHERE idproveedores=proveedorid) as proveedor,     saldo_credito,    subcentro, anticipo  FROM    _tmp_orden_compra  WHERE state = 1 and saldo_credito > 0 and ((terc_nomina=1 and nomina>0) or (terc_nomina=0 and nomina=0)  or (tipo_mov=41)) ) nm_sel_esp"; 
      if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_sybase))
      { 
          $nmgp_select = "SELECT str_replace (convert(char(10),fecha_facturap,102), '.', '-') + ' ' + convert(char(8),fecha_facturap,20), str_replace (convert(char(10),fecha_limite,102), '.', '-') + ' ' + convert(char(8),fecha_limite,20), factura_proveedor, identificacion, proveedor, anticipo, saldo_credito, subcentro, str_replace (convert(char(10),fecha,102), '.', '-') + ' ' + convert(char(8),fecha,20), str_replace (convert(char(10),fecha_causacion,102), '.', '-') + ' ' + convert(char(8),fecha_causacion,20), tipo from (SELECT      fecha,     fecha_limite,     date(fechacausacion) as fecha_causacion,     factura_proveedor, fecha_facturap,     (SELECT coalesce(identificacion,0) FROM proveedores WHERE idproveedores=proveedorid) as identificacion,     (SELECT (SELECT n.nombre FROM tipo_identifica n WHERE tipoidentificacion=idtipo_identifica) FROM proveedores WHERE idproveedores=proveedorid) as      tipo,     (SELECT  CONCAT(coalesce(razon_social,'')) FROM proveedores WHERE idproveedores=proveedorid) as proveedor,     saldo_credito,    subcentro, anticipo  FROM    _tmp_orden_compra  WHERE state = 1 and saldo_credito > 0 and ((terc_nomina=1 and nomina>0) or (terc_nomina=0 and nomina=0)  or (tipo_mov=41)) ) nm_sel_esp"; 
      } 
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mysql))
      { 
          $nmgp_select = "SELECT fecha_facturap, fecha_limite, factura_proveedor, identificacion, proveedor, anticipo, saldo_credito, subcentro, fecha, fecha_causacion, tipo from (SELECT      fecha,     fecha_limite,     date(fechacausacion) as fecha_causacion,     factura_proveedor, fecha_facturap,     (SELECT coalesce(identificacion,0) FROM proveedores WHERE idproveedores=proveedorid) as identificacion,     (SELECT (SELECT n.nombre FROM tipo_identifica n WHERE tipoidentificacion=idtipo_identifica) FROM proveedores WHERE idproveedores=proveedorid) as      tipo,     (SELECT  CONCAT(coalesce(razon_social,'')) FROM proveedores WHERE idproveedores=proveedorid) as proveedor,     saldo_credito,    subcentro, anticipo  FROM    _tmp_orden_compra  WHERE state = 1 and saldo_credito > 0 and ((terc_nomina=1 and nomina>0) or (terc_nomina=0 and nomina=0)  or (tipo_mov=41)) ) nm_sel_esp"; 
      } 
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
      { 
          $nmgp_select = "SELECT convert(char(23),fecha_facturap,121), convert(char(23),fecha_limite,121), factura_proveedor, identificacion, proveedor, anticipo, saldo_credito, subcentro, convert(char(23),fecha,121), convert(char(23),fecha_causacion,121), tipo from (SELECT      fecha,     fecha_limite,     date(fechacausacion) as fecha_causacion,     factura_proveedor, fecha_facturap,     (SELECT coalesce(identificacion,0) FROM proveedores WHERE idproveedores=proveedorid) as identificacion,     (SELECT (SELECT n.nombre FROM tipo_identifica n WHERE tipoidentificacion=idtipo_identifica) FROM proveedores WHERE idproveedores=proveedorid) as      tipo,     (SELECT  CONCAT(coalesce(razon_social,'')) FROM proveedores WHERE idproveedores=proveedorid) as proveedor,     saldo_credito,    subcentro, anticipo  FROM    _tmp_orden_compra  WHERE state = 1 and saldo_credito > 0 and ((terc_nomina=1 and nomina>0) or (terc_nomina=0 and nomina=0)  or (tipo_mov=41)) ) nm_sel_esp"; 
      } 
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_oracle))
      { 
          $nmgp_select = "SELECT fecha_facturap, fecha_limite, factura_proveedor, identificacion, proveedor, anticipo, saldo_credito, subcentro, fecha, fecha_causacion, tipo from (SELECT      fecha,     fecha_limite,     date(fechacausacion) as fecha_causacion,     factura_proveedor, fecha_facturap,     (SELECT coalesce(identificacion,0) FROM proveedores WHERE idproveedores=proveedorid) as identificacion,     (SELECT (SELECT n.nombre FROM tipo_identifica n WHERE tipoidentificacion=idtipo_identifica) FROM proveedores WHERE idproveedores=proveedorid) as      tipo,     (SELECT  CONCAT(coalesce(razon_social,'')) FROM proveedores WHERE idproveedores=proveedorid) as proveedor,     saldo_credito,    subcentro, anticipo  FROM    _tmp_orden_compra  WHERE state = 1 and saldo_credito > 0 and ((terc_nomina=1 and nomina>0) or (terc_nomina=0 and nomina=0)  or (tipo_mov=41)) ) nm_sel_esp"; 
       } 
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_informix))
      { 
          $nmgp_select = "SELECT EXTEND(fecha_facturap, YEAR TO DAY), EXTEND(fecha_limite, YEAR TO DAY), factura_proveedor, identificacion, proveedor, anticipo, saldo_credito, subcentro, EXTEND(fecha, YEAR TO DAY), EXTEND(fecha_causacion, YEAR TO DAY), tipo from (SELECT      fecha,     fecha_limite,     date(fechacausacion) as fecha_causacion,     factura_proveedor, fecha_facturap,     (SELECT coalesce(identificacion,0) FROM proveedores WHERE idproveedores=proveedorid) as identificacion,     (SELECT (SELECT n.nombre FROM tipo_identifica n WHERE tipoidentificacion=idtipo_identifica) FROM proveedores WHERE idproveedores=proveedorid) as      tipo,     (SELECT  CONCAT(coalesce(razon_social,'')) FROM proveedores WHERE idproveedores=proveedorid) as proveedor,     saldo_credito,    subcentro, anticipo  FROM    _tmp_orden_compra  WHERE state = 1 and saldo_credito > 0 and ((terc_nomina=1 and nomina>0) or (terc_nomina=0 and nomina=0)  or (tipo_mov=41)) ) nm_sel_esp"; 
       } 
      else 
      { 
          $nmgp_select = "SELECT fecha_facturap, fecha_limite, factura_proveedor, identificacion, proveedor, anticipo, saldo_credito, subcentro, fecha, fecha_causacion, tipo from (SELECT      fecha,     fecha_limite,     date(fechacausacion) as fecha_causacion,     factura_proveedor, fecha_facturap,     (SELECT coalesce(identificacion,0) FROM proveedores WHERE idproveedores=proveedorid) as identificacion,     (SELECT (SELECT n.nombre FROM tipo_identifica n WHERE tipoidentificacion=idtipo_identifica) FROM proveedores WHERE idproveedores=proveedorid) as      tipo,     (SELECT  CONCAT(coalesce(razon_social,'')) FROM proveedores WHERE idproveedores=proveedorid) as proveedor,     saldo_credito,    subcentro, anticipo  FROM    _tmp_orden_compra  WHERE state = 1 and saldo_credito > 0 and ((terc_nomina=1 and nomina>0) or (terc_nomina=0 and nomina=0)  or (tipo_mov=41)) ) nm_sel_esp"; 
      } 
      $nmgp_select .= " " . $_SESSION['sc_session'][$this->Ini->sc_page]['grid_informe_facturas_deuda']['where_pesq'];
      $nmgp_select_count .= " " . $_SESSION['sc_session'][$this->Ini->sc_page]['grid_informe_facturas_deuda']['where_pesq'];
      $nmgp_order_by = $_SESSION['sc_session'][$this->Ini->sc_page]['grid_informe_facturas_deuda']['order_grid'];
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
         $this->fecha_facturap = $rs->fields[0] ;  
         $this->fecha_limite = $rs->fields[1] ;  
         $this->factura_proveedor = $rs->fields[2] ;  
         $this->identificacion = $rs->fields[3] ;  
         $this->proveedor = $rs->fields[4] ;  
         $this->anticipo = $rs->fields[5] ;  
         $this->anticipo =  str_replace(",", ".", $this->anticipo);
         $this->anticipo = (strpos(strtolower($this->anticipo), "e")) ? (float)$this->anticipo : $this->anticipo; 
         $this->anticipo = (string)$this->anticipo;
         $this->saldo_credito = $rs->fields[6] ;  
         $this->saldo_credito =  str_replace(",", ".", $this->saldo_credito);
         $this->saldo_credito = (strpos(strtolower($this->saldo_credito), "e")) ? (float)$this->saldo_credito : $this->saldo_credito; 
         $this->saldo_credito = (string)$this->saldo_credito;
         $this->subcentro = $rs->fields[7] ;  
         $this->subcentro = (string)$this->subcentro;
         $this->fecha = $rs->fields[8] ;  
         $this->fecha_causacion = $rs->fields[9] ;  
         $this->tipo = $rs->fields[10] ;  
   $_SESSION['scriptcase']['grid_informe_facturas_deuda']['contr_erro'] = 'on';
 ?>
<link rel="stylesheet" type="text/css" href="<?php echo sc_url_library('prj', 'paceJS', 'pace/themes/blue/pace-theme-center-circle.css'); ?>" />

<script data_pace-options='{"ghosTime", 2000}' src="<?php echo sc_url_library('prj', 'paceJS','pace/pace.js');?>"></script>

<?php
$_SESSION['scriptcase']['grid_informe_facturas_deuda']['contr_erro'] = 'off';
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
         $this->fecha_facturap = $rs->fields[0] ;  
         $this->fecha_limite = $rs->fields[1] ;  
         $this->factura_proveedor = $rs->fields[2] ;  
         $this->identificacion = $rs->fields[3] ;  
         $this->proveedor = $rs->fields[4] ;  
         $this->anticipo = $rs->fields[5] ;  
         $this->anticipo =  str_replace(",", ".", $this->anticipo);
         $this->anticipo = (strpos(strtolower($this->anticipo), "e")) ? (float)$this->anticipo : $this->anticipo; 
         $this->anticipo = (string)$this->anticipo;
         $this->saldo_credito = $rs->fields[6] ;  
         $this->saldo_credito =  str_replace(",", ".", $this->saldo_credito);
         $this->saldo_credito = (strpos(strtolower($this->saldo_credito), "e")) ? (float)$this->saldo_credito : $this->saldo_credito; 
         $this->saldo_credito = (string)$this->saldo_credito;
         $this->subcentro = $rs->fields[7] ;  
         $this->subcentro = (string)$this->subcentro;
         $this->fecha = $rs->fields[8] ;  
         $this->fecha_causacion = $rs->fields[9] ;  
         $this->tipo = $rs->fields[10] ;  
         //----- lookup - subcentro
         $this->look_subcentro = $this->subcentro; 
         $this->Lookup->lookup_subcentro($this->look_subcentro, $this->subcentro) ; 
         $this->look_subcentro = ($this->look_subcentro == "&nbsp;") ? "" : $this->look_subcentro; 
         $this->sc_proc_grid = true; 
         foreach ($_SESSION['sc_session'][$this->Ini->sc_page]['grid_informe_facturas_deuda']['field_order'] as $Cada_col)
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
      if(isset($_SESSION['sc_session'][$this->Ini->sc_page]['grid_informe_facturas_deuda']['export_sel_columns']['field_order']))
      {
          $_SESSION['sc_session'][$this->Ini->sc_page]['grid_informe_facturas_deuda']['field_order'] = $_SESSION['sc_session'][$this->Ini->sc_page]['grid_informe_facturas_deuda']['export_sel_columns']['field_order'];
          unset($_SESSION['sc_session'][$this->Ini->sc_page]['grid_informe_facturas_deuda']['export_sel_columns']['field_order']);
      }
      if(isset($_SESSION['sc_session'][$this->Ini->sc_page]['grid_informe_facturas_deuda']['export_sel_columns']['usr_cmp_sel']))
      {
          $_SESSION['sc_session'][$this->Ini->sc_page]['grid_informe_facturas_deuda']['usr_cmp_sel'] = $_SESSION['sc_session'][$this->Ini->sc_page]['grid_informe_facturas_deuda']['export_sel_columns']['usr_cmp_sel'];
          unset($_SESSION['sc_session'][$this->Ini->sc_page]['grid_informe_facturas_deuda']['export_sel_columns']['usr_cmp_sel']);
      }
      $rs->Close();
   }
   //----- fecha_facturap
   function NM_export_fecha_facturap()
   {
         $this->fecha_facturap = html_entity_decode($this->fecha_facturap, ENT_COMPAT, $_SESSION['scriptcase']['charset']);
         $this->fecha_facturap = strip_tags($this->fecha_facturap);
         $this->fecha_facturap = NM_charset_to_utf8($this->fecha_facturap);
         $this->fecha_facturap = str_replace('<', '&lt;', $this->fecha_facturap);
         $this->fecha_facturap = str_replace('>', '&gt;', $this->fecha_facturap);
         $this->Texto_tag .= "<td>" . $this->fecha_facturap . "</td>\r\n";
   }
   //----- fecha_limite
   function NM_export_fecha_limite()
   {
             $conteudo_x =  $this->fecha_limite;
             nm_conv_limpa_dado($conteudo_x, "YYYY-MM-DD");
             if (is_numeric($conteudo_x) && strlen($conteudo_x) > 0) 
             { 
                 $this->nm_data->SetaData($this->fecha_limite, "YYYY-MM-DD  ");
                 $this->fecha_limite = $this->nm_data->FormataSaida($this->nm_data->FormatRegion("DT", "ddmmaaaa"));
             } 
         $this->fecha_limite = NM_charset_to_utf8($this->fecha_limite);
         $this->fecha_limite = str_replace('<', '&lt;', $this->fecha_limite);
         $this->fecha_limite = str_replace('>', '&gt;', $this->fecha_limite);
         $this->Texto_tag .= "<td>" . $this->fecha_limite . "</td>\r\n";
   }
   //----- factura_proveedor
   function NM_export_factura_proveedor()
   {
         $this->factura_proveedor = html_entity_decode($this->factura_proveedor, ENT_COMPAT, $_SESSION['scriptcase']['charset']);
         $this->factura_proveedor = strip_tags($this->factura_proveedor);
         $this->factura_proveedor = NM_charset_to_utf8($this->factura_proveedor);
         $this->factura_proveedor = str_replace('<', '&lt;', $this->factura_proveedor);
         $this->factura_proveedor = str_replace('>', '&gt;', $this->factura_proveedor);
         $this->Texto_tag .= "<td>" . $this->factura_proveedor . "</td>\r\n";
   }
   //----- identificacion
   function NM_export_identificacion()
   {
         $this->identificacion = html_entity_decode($this->identificacion, ENT_COMPAT, $_SESSION['scriptcase']['charset']);
         $this->identificacion = strip_tags($this->identificacion);
         $this->identificacion = NM_charset_to_utf8($this->identificacion);
         $this->identificacion = str_replace('<', '&lt;', $this->identificacion);
         $this->identificacion = str_replace('>', '&gt;', $this->identificacion);
         $this->Texto_tag .= "<td>" . $this->identificacion . "</td>\r\n";
   }
   //----- proveedor
   function NM_export_proveedor()
   {
         $this->proveedor = html_entity_decode($this->proveedor, ENT_COMPAT, $_SESSION['scriptcase']['charset']);
         $this->proveedor = strip_tags($this->proveedor);
         $this->proveedor = NM_charset_to_utf8($this->proveedor);
         $this->proveedor = str_replace('<', '&lt;', $this->proveedor);
         $this->proveedor = str_replace('>', '&gt;', $this->proveedor);
         $this->Texto_tag .= "<td>" . $this->proveedor . "</td>\r\n";
   }
   //----- anticipo
   function NM_export_anticipo()
   {
             nmgp_Form_Num_Val($this->anticipo, $_SESSION['scriptcase']['reg_conf']['grup_val'], $_SESSION['scriptcase']['reg_conf']['dec_val'], "0", "S", "2", "", "V:" . $_SESSION['scriptcase']['reg_conf']['monet_f_pos'] . ":" . $_SESSION['scriptcase']['reg_conf']['monet_f_neg'], $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['unid_mont_group_digit']) ; 
         $this->anticipo = NM_charset_to_utf8($this->anticipo);
         $this->anticipo = str_replace('<', '&lt;', $this->anticipo);
         $this->anticipo = str_replace('>', '&gt;', $this->anticipo);
         $this->Texto_tag .= "<td>" . $this->anticipo . "</td>\r\n";
   }
   //----- saldo_credito
   function NM_export_saldo_credito()
   {
             nmgp_Form_Num_Val($this->saldo_credito, $_SESSION['scriptcase']['reg_conf']['grup_val'], $_SESSION['scriptcase']['reg_conf']['dec_val'], "0", "S", "2", "", "V:" . $_SESSION['scriptcase']['reg_conf']['monet_f_pos'] . ":" . $_SESSION['scriptcase']['reg_conf']['monet_f_neg'], $_SESSION['scriptcase']['reg_conf']['simb_neg'], $_SESSION['scriptcase']['reg_conf']['unid_mont_group_digit']) ; 
         $this->saldo_credito = NM_charset_to_utf8($this->saldo_credito);
         $this->saldo_credito = str_replace('<', '&lt;', $this->saldo_credito);
         $this->saldo_credito = str_replace('>', '&gt;', $this->saldo_credito);
         $this->Texto_tag .= "<td>" . $this->saldo_credito . "</td>\r\n";
   }
   //----- subcentro
   function NM_export_subcentro()
   {
         $this->look_subcentro = html_entity_decode($this->look_subcentro, ENT_COMPAT, $_SESSION['scriptcase']['charset']);
         $this->look_subcentro = strip_tags($this->look_subcentro);
         $this->look_subcentro = NM_charset_to_utf8($this->look_subcentro);
         $this->look_subcentro = str_replace('<', '&lt;', $this->look_subcentro);
         $this->look_subcentro = str_replace('>', '&gt;', $this->look_subcentro);
         $this->Texto_tag .= "<td>" . $this->look_subcentro . "</td>\r\n";
   }
   //----- fecha
   function NM_export_fecha()
   {
             $conteudo_x =  $this->fecha;
             nm_conv_limpa_dado($conteudo_x, "YYYY-MM-DD");
             if (is_numeric($conteudo_x) && strlen($conteudo_x) > 0) 
             { 
                 $this->nm_data->SetaData($this->fecha, "YYYY-MM-DD  ");
                 $this->fecha = $this->nm_data->FormataSaida($this->nm_data->FormatRegion("DT", "ddmmaaaa"));
             } 
         $this->fecha = NM_charset_to_utf8($this->fecha);
         $this->fecha = str_replace('<', '&lt;', $this->fecha);
         $this->fecha = str_replace('>', '&gt;', $this->fecha);
         $this->Texto_tag .= "<td>" . $this->fecha . "</td>\r\n";
   }
   //----- fecha_causacion
   function NM_export_fecha_causacion()
   {
             $conteudo_x =  $this->fecha_causacion;
             nm_conv_limpa_dado($conteudo_x, "YYYY-MM-DD");
             if (is_numeric($conteudo_x) && strlen($conteudo_x) > 0) 
             { 
                 $this->nm_data->SetaData($this->fecha_causacion, "YYYY-MM-DD  ");
                 $this->fecha_causacion = $this->nm_data->FormataSaida($this->nm_data->FormatRegion("DT", "ddmmaaaa"));
             } 
         $this->fecha_causacion = NM_charset_to_utf8($this->fecha_causacion);
         $this->fecha_causacion = str_replace('<', '&lt;', $this->fecha_causacion);
         $this->fecha_causacion = str_replace('>', '&gt;', $this->fecha_causacion);
         $this->Texto_tag .= "<td>" . $this->fecha_causacion . "</td>\r\n";
   }
   //----- tipo
   function NM_export_tipo()
   {
         $this->tipo = html_entity_decode($this->tipo, ENT_COMPAT, $_SESSION['scriptcase']['charset']);
         $this->tipo = strip_tags($this->tipo);
         $this->tipo = NM_charset_to_utf8($this->tipo);
         $this->tipo = str_replace('<', '&lt;', $this->tipo);
         $this->tipo = str_replace('>', '&gt;', $this->tipo);
         $this->Texto_tag .= "<td>" . $this->tipo . "</td>\r\n";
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
      unset($_SESSION['sc_session'][$this->Ini->sc_page]['grid_informe_facturas_deuda']['rtf_file']);
      if (is_file($this->Ini->root . $this->Ini->path_imag_temp . "/" . $this->Arquivo))
      {
          $_SESSION['sc_session'][$this->Ini->sc_page]['grid_informe_facturas_deuda']['rtf_file'] = $this->Ini->root . $this->Ini->path_imag_temp . "/" . $this->Arquivo;
      }
      $path_doc_md5 = md5($this->Ini->path_imag_temp . "/" . $this->Arquivo);
      $_SESSION['sc_session'][$this->Ini->sc_page]['grid_informe_facturas_deuda'][$path_doc_md5][0] = $this->Ini->path_imag_temp . "/" . $this->Arquivo;
      $_SESSION['sc_session'][$this->Ini->sc_page]['grid_informe_facturas_deuda'][$path_doc_md5][1] = $this->Tit_doc;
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
      unset($_SESSION['sc_session'][$this->Ini->sc_page]['grid_informe_facturas_deuda']['rtf_file']);
      if (is_file($this->Ini->root . $this->Ini->path_imag_temp . "/" . $this->Arquivo))
      {
          $_SESSION['sc_session'][$this->Ini->sc_page]['grid_informe_facturas_deuda']['rtf_file'] = $this->Ini->root . $this->Ini->path_imag_temp . "/" . $this->Arquivo;
      }
      $path_doc_md5 = md5($this->Ini->path_imag_temp . "/" . $this->Arquivo);
      $_SESSION['sc_session'][$this->Ini->sc_page]['grid_informe_facturas_deuda'][$path_doc_md5][0] = $this->Ini->path_imag_temp . "/" . $this->Arquivo;
      $_SESSION['sc_session'][$this->Ini->sc_page]['grid_informe_facturas_deuda'][$path_doc_md5][1] = $this->Tit_doc;
?>
<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN"
            "http://www.w3.org/TR/1999/REC-html401-19991224/loose.dtd">
<HTML<?php echo $_SESSION['scriptcase']['reg_conf']['html_dir'] ?>>
<HEAD>
 <TITLE><?php echo $this->Ini->Nm_lang['lang_othr_grid_titl'] ?> - Saldos por factura :: RTF</TITLE>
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
<form name="Fdown" method="get" action="grid_informe_facturas_deuda_download.php" target="_blank" style="display: none"> 
<input type="hidden" name="script_case_init" value="<?php echo NM_encode_input($this->Ini->sc_page); ?>"> 
<input type="hidden" name="nm_tit_doc" value="grid_informe_facturas_deuda"> 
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
