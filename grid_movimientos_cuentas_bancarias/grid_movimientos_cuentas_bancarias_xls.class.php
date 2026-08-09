<?php

class grid_movimientos_cuentas_bancarias_xls
{
   var $Db;
   var $Erro;
   var $Ini;
   var $Lookup;
   var $nm_data;
   var $Xls_dados;
   var $Xls_workbook;
   var $Xls_col;
   var $Xls_row;
   var $sc_proc_grid; 
   var $NM_cmp_hidden = array();
   var $Arquivo;
   var $Tit_doc;
   var $count_ger;
   var $sum_entrada;
   var $sum_salida;
   var $cuenta_Old;
   var $arg_sum_cuenta;
   var $Label_cuenta;
   var $sc_proc_quebra_cuenta;
   var $count_cuenta;
   var $sum_cuenta_entrada;
   var $sum_cuenta_salida;
   //---- 
   function __construct()
   {
   }

   //---- 
   function monta_xls()
   {
      $this->inicializa_vars();
      $this->grava_arquivo();
      if (!$_SESSION['sc_session'][$this->Ini->sc_page]['grid_movimientos_cuentas_bancarias']['embutida']) {
          if ($this->Ini->sc_export_ajax)
          {
              $this->Arr_result['file_export']  = NM_charset_to_utf8($this->Xls_f);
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
      else { 
          $_SESSION['sc_session'][$this->Ini->sc_page]['grid_movimientos_cuentas_bancarias']['opcao'] = "";
      }
   }

   //----- 
   function inicializa_vars()
   {
      global $nm_lang;
      $this->Use_phpspreadsheet = false;
      $this->Xls_tot_col = 0;
      $this->Xls_row     = 0;
      $dir_raiz          = strrpos($_SERVER['PHP_SELF'],"/") ;  
      $dir_raiz          = substr($_SERVER['PHP_SELF'], 0, $dir_raiz + 1) ;  
      $this->nm_location = $this->Ini->sc_protocolo . $this->Ini->server . $dir_raiz; 
      if (!$_SESSION['sc_session'][$this->Ini->sc_page]['grid_movimientos_cuentas_bancarias']['embutida'])
      { 
          if ($this->Use_phpspreadsheet) {
              require_once $this->Ini->path_third . '/phpspreadsheet/vendor/autoload.php';
          } 
          else { 
              set_include_path(get_include_path() . PATH_SEPARATOR . $this->Ini->path_third . '/phpexcel/');
              require_once $this->Ini->path_third . '/phpexcel/PHPExcel.php';
              require_once $this->Ini->path_third . '/phpexcel/PHPExcel/IOFactory.php';
              require_once $this->Ini->path_third . '/phpexcel/PHPExcel/Cell/AdvancedValueBinder.php';
          } 
      } 
      $orig_form_dt = strtoupper($_SESSION['scriptcase']['reg_conf']['date_format']);
      $this->SC_date_conf_region = "";
      for ($i = 0; $i < 8; $i++)
      {
          if ($i > 0 && substr($orig_form_dt, $i, 1) != substr($this->SC_date_conf_region, -1, 1)) {
              $this->SC_date_conf_region .= $_SESSION['scriptcase']['reg_conf']['date_sep'];
          }
          $this->SC_date_conf_region .= substr($orig_form_dt, $i, 1);
      }
      $this->Xls_tp = ".xls";
      if (isset($_REQUEST['nmgp_tp_xls']) && !empty($_REQUEST['nmgp_tp_xls']))
      {
          $this->Xls_tp = "." . $_REQUEST['nmgp_tp_xls'];
      }
      $this->groupby_show = "S";
      if (isset($_REQUEST['nmgp_tot_xls']) && !empty($_REQUEST['nmgp_tot_xls']))
      {
          $this->groupby_show = $_REQUEST['nmgp_tot_xls'];
      }
      $this->Xls_col      = 0;
      $this->Tem_xls_res  = false;
      $this->Xls_password = "";
      $this->nm_data      = new nm_data("es");
      if (!$_SESSION['sc_session'][$this->Ini->sc_page]['grid_movimientos_cuentas_bancarias']['embutida'])
      { 
          $this->Tem_xls_res  = true;
          if (isset($_REQUEST['SC_module_export']) && $_REQUEST['SC_module_export'] != "")
          { 
              $this->Tem_xls_res = (strpos(" " . $_REQUEST['SC_module_export'], "resume") !== false || strpos(" " . $_REQUEST['SC_module_export'], "chart") !== false) ? true : false;
          } 
          if ($_SESSION['sc_session'][$this->Ini->sc_page]['grid_movimientos_cuentas_bancarias']['SC_Ind_Groupby'] == "sc_free_group_by" && empty($_SESSION['sc_session'][$this->Ini->sc_page]['grid_movimientos_cuentas_bancarias']['SC_Gb_Free_cmp']))
          {
              $this->Tem_xls_res  = false;
          }
          if ($this->Tem_xls_res)
          { 
              require_once($this->Ini->path_aplicacao . "grid_movimientos_cuentas_bancarias_res_xls.class.php");
              $this->Res_xls = new grid_movimientos_cuentas_bancarias_res_xls();
              $this->prep_modulos("Res_xls");
          } 
          $this->Arquivo    = "sc_xls";
          $this->Arquivo   .= "_" . date("YmdHis") . "_" . rand(0, 1000);
          $this->Arq_zip    = $this->Arquivo . "_grid_movimientos_cuentas_bancarias.zip";
          $this->Arquivo   .= "_grid_movimientos_cuentas_bancarias" . $this->Xls_tp;
          $this->Tit_doc    = "grid_movimientos_cuentas_bancarias" . $this->Xls_tp;
          $this->Tit_zip    = "grid_movimientos_cuentas_bancarias.zip";
          $this->Xls_f = $this->Ini->root . $this->Ini->path_imag_temp . "/" . $this->Arquivo;
          $this->Zip_f = $this->Ini->root . $this->Ini->path_imag_temp . "/" . $this->Arq_zip;
          if ($this->Use_phpspreadsheet) {
              $this->Xls_dados = new PhpOffice\PhpSpreadsheet\Spreadsheet();
              \PhpOffice\PhpSpreadsheet\Cell\Cell::setValueBinder( new \PhpOffice\PhpSpreadsheet\Cell\AdvancedValueBinder() );
          }
          else {
              PHPExcel_Cell::setValueBinder( new PHPExcel_Cell_AdvancedValueBinder() );
              $this->Xls_dados = new PHPExcel();
          }
          $this->Xls_dados->setActiveSheetIndex(0);
          $this->Nm_ActiveSheet = $this->Xls_dados->getActiveSheet();
          $this->Nm_ActiveSheet->setTitle($this->Ini->Nm_lang['lang_othr_grid_titl']);
          if ($_SESSION['scriptcase']['reg_conf']['css_dir'] == "RTL")
          {
              $this->Nm_ActiveSheet->setRightToLeft(true);
          }
      }
      if ($_SESSION['sc_session'][$this->Ini->sc_page]['grid_movimientos_cuentas_bancarias']['SC_Ind_Groupby'] == "sc_free_total")
      {
          require_once($this->Ini->path_aplicacao . $this->Ini->Apl_resumo); 
          $this->Res = new grid_movimientos_cuentas_bancarias_resumo("out");
          $this->prep_modulos("Res");
      }
      if ($_SESSION['sc_session'][$this->Ini->sc_page]['grid_movimientos_cuentas_bancarias']['SC_Ind_Groupby'] == "cuenta")
      {
          require_once($this->Ini->path_aplicacao . $this->Ini->Apl_resumo); 
          $this->Res = new grid_movimientos_cuentas_bancarias_resumo("out");
          $this->prep_modulos("Res");
      }
      $this->GB_tot_php = array('sc_free_total','cuenta');
      if (in_array($_SESSION['sc_session'][$this->Ini->sc_page]['grid_movimientos_cuentas_bancarias']['SC_Ind_Groupby'], $this->GB_tot_php))
      {
          $Tot_Gb = "totaliza_php_" . $_SESSION['sc_session'][$this->Ini->sc_page]['grid_movimientos_cuentas_bancarias']['SC_Ind_Groupby'];
          $this->$Tot_Gb();
      }
      else
      {
          require_once($this->Ini->path_aplicacao . "grid_movimientos_cuentas_bancarias_total.class.php"); 
          $this->Tot = new grid_movimientos_cuentas_bancarias_total($this->Ini->sc_page);
          $this->prep_modulos("Tot");
          $Gb_geral = "quebra_geral_" . $_SESSION['sc_session'][$this->Ini->sc_page]['grid_movimientos_cuentas_bancarias']['SC_Ind_Groupby'];
          $this->Tot->$Gb_geral();
      }
      $this->count_ger = $_SESSION['sc_session'][$this->Ini->sc_page]['grid_movimientos_cuentas_bancarias']['tot_geral'][1];
      if (!$_SESSION['sc_session'][$this->Ini->sc_page]['grid_movimientos_cuentas_bancarias']['embutida'] && !$this->Ini->sc_export_ajax) {
          require_once($this->Ini->path_lib_php . "/sc_progress_bar.php");
          $this->pb = new scProgressBar();
          $this->pb->setRoot($this->Ini->root);
          $this->pb->setDir($_SESSION['scriptcase']['grid_movimientos_cuentas_bancarias']['glo_nm_path_imag_temp'] . "/");
          $this->pb->setProgressbarMd5($_GET['pbmd5']);
          $this->pb->initialize();
          $this->pb->setReturnUrl("./");
          $this->pb->setReturnOption($_SESSION['sc_session'][$this->Ini->sc_page]['grid_movimientos_cuentas_bancarias']['xls_return']);
          if ($this->Tem_xls_res) {
              $PB_plus = intval ($this->count_ger * 0.04);
              $PB_plus = ($PB_plus < 2) ? 2 : $PB_plus;
          }
          else {
              $PB_plus = intval ($this->count_ger * 0.02);
              $PB_plus = ($PB_plus < 1) ? 1 : $PB_plus;
          }
          $PB_tot = $this->count_ger + $PB_plus;
          $this->PB_dif = $PB_tot - $this->count_ger;
          $this->pb->setTotalSteps($PB_tot );
      }
      if ($_SESSION['sc_session'][$this->Ini->sc_page]['grid_movimientos_cuentas_bancarias']['SC_Ind_Groupby'] == "cuenta")
      {
          $this->sum_entrada = $_SESSION['sc_session'][$this->Ini->sc_page]['grid_movimientos_cuentas_bancarias']['tot_geral'][2];
          $this->sum_salida = $_SESSION['sc_session'][$this->Ini->sc_page]['grid_movimientos_cuentas_bancarias']['tot_geral'][3];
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
      global $nm_nada, $nm_lang;

      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->sc_proc_grid = false; 
      $nm_raiz_img  = ""; 
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['grid_movimientos_cuentas_bancarias']['xls_name']))
      {
          $this->Arquivo = $_SESSION['sc_session'][$this->Ini->sc_page]['grid_movimientos_cuentas_bancarias']['xls_name'];
          $this->Arq_zip = $_SESSION['sc_session'][$this->Ini->sc_page]['grid_movimientos_cuentas_bancarias']['xls_name'];
          $this->Tit_doc = $_SESSION['sc_session'][$this->Ini->sc_page]['grid_movimientos_cuentas_bancarias']['xls_name'];
          $Pos = strrpos($_SESSION['sc_session'][$this->Ini->sc_page]['grid_movimientos_cuentas_bancarias']['xls_name'], ".");
          if ($Pos !== false) {
              $this->Arq_zip = substr($_SESSION['sc_session'][$this->Ini->sc_page]['grid_movimientos_cuentas_bancarias']['xls_name'], 0, $Pos);
          }
          $this->Arq_zip .= ".zip";
          $this->Tit_zip  = $this->Arq_zip;
          unset($_SESSION['sc_session'][$this->Ini->sc_page]['grid_movimientos_cuentas_bancarias']['xls_name']);
          $this->Xls_f = $this->Ini->root . $this->Ini->path_imag_temp . "/" . $this->Arquivo;
          $this->Zip_f = $this->Ini->root . $this->Ini->path_imag_temp . "/" . $this->Arq_zip;
      }
      if (isset($_SESSION['scriptcase']['sc_apl_conf']['grid_movimientos_cuentas_bancarias']['field_display']) && !empty($_SESSION['scriptcase']['sc_apl_conf']['grid_movimientos_cuentas_bancarias']['field_display']))
      {
          foreach ($_SESSION['scriptcase']['sc_apl_conf']['grid_movimientos_cuentas_bancarias']['field_display'] as $NM_cada_field => $NM_cada_opc)
          {
              $this->NM_cmp_hidden[$NM_cada_field] = $NM_cada_opc;
          }
      }
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['grid_movimientos_cuentas_bancarias']['usr_cmp_sel']) && !empty($_SESSION['sc_session'][$this->Ini->sc_page]['grid_movimientos_cuentas_bancarias']['usr_cmp_sel']))
      {
          foreach ($_SESSION['sc_session'][$this->Ini->sc_page]['grid_movimientos_cuentas_bancarias']['usr_cmp_sel'] as $NM_cada_field => $NM_cada_opc)
          {
              $this->NM_cmp_hidden[$NM_cada_field] = $NM_cada_opc;
          }
      }
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['grid_movimientos_cuentas_bancarias']['php_cmp_sel']) && !empty($_SESSION['sc_session'][$this->Ini->sc_page]['grid_movimientos_cuentas_bancarias']['php_cmp_sel']))
      {
          foreach ($_SESSION['sc_session'][$this->Ini->sc_page]['grid_movimientos_cuentas_bancarias']['php_cmp_sel'] as $NM_cada_field => $NM_cada_opc)
          {
              $this->NM_cmp_hidden[$NM_cada_field] = $NM_cada_opc;
          }
      }
      foreach ($_SESSION['sc_session'][$this->Ini->sc_page]['grid_movimientos_cuentas_bancarias']['field_order'] as $Cada_cmp)
      {
          if (!isset($this->NM_cmp_hidden[$Cada_cmp]) || $this->NM_cmp_hidden[$Cada_cmp] != "off")
          {
              $this->Xls_tot_col++;
          }
      }
      $this->sc_where_orig   = $_SESSION['sc_session'][$this->Ini->sc_page]['grid_movimientos_cuentas_bancarias']['where_orig'];
      $this->sc_where_atual  = $_SESSION['sc_session'][$this->Ini->sc_page]['grid_movimientos_cuentas_bancarias']['where_pesq'];
      $this->sc_where_filtro = $_SESSION['sc_session'][$this->Ini->sc_page]['grid_movimientos_cuentas_bancarias']['where_pesq_filtro'];
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['grid_movimientos_cuentas_bancarias']['campos_busca']) && !empty($_SESSION['sc_session'][$this->Ini->sc_page]['grid_movimientos_cuentas_bancarias']['campos_busca']))
      { 
          $Busca_temp = $_SESSION['sc_session'][$this->Ini->sc_page]['grid_movimientos_cuentas_bancarias']['campos_busca'];
          if ($_SESSION['scriptcase']['charset'] != "UTF-8")
          {
              $Busca_temp = NM_conv_charset($Busca_temp, $_SESSION['scriptcase']['charset'], "UTF-8");
          }
          $this->sc_field_0 = $Busca_temp['sc_field_0']; 
          $tmp_pos = strpos($this->sc_field_0, "##@@");
          if ($tmp_pos !== false && !is_array($this->sc_field_0))
          {
              $this->sc_field_0 = substr($this->sc_field_0, 0, $tmp_pos);
          }
          $this->sc_field_0_2 = $Busca_temp['sc_field_0_input_2']; 
          $this->cuenta = $Busca_temp['cuenta']; 
          $tmp_pos = strpos($this->cuenta, "##@@");
          if ($tmp_pos !== false && !is_array($this->cuenta))
          {
              $this->cuenta = substr($this->cuenta, 0, $tmp_pos);
          }
          $this->tipo_mov = $Busca_temp['tipo_mov']; 
          $tmp_pos = strpos($this->tipo_mov, "##@@");
          if ($tmp_pos !== false && !is_array($this->tipo_mov))
          {
              $this->tipo_mov = substr($this->tipo_mov, 0, $tmp_pos);
          }
          $this->tercero = $Busca_temp['tercero']; 
          $tmp_pos = strpos($this->tercero, "##@@");
          if ($tmp_pos !== false && !is_array($this->tercero))
          {
              $this->tercero = substr($this->tercero, 0, $tmp_pos);
          }
          $this->centro_costo = $Busca_temp['centro_costo']; 
          $tmp_pos = strpos($this->centro_costo, "##@@");
          if ($tmp_pos !== false && !is_array($this->centro_costo))
          {
              $this->centro_costo = substr($this->centro_costo, 0, $tmp_pos);
          }
          $this->medio = $Busca_temp['medio']; 
          $tmp_pos = strpos($this->medio, "##@@");
          if ($tmp_pos !== false && !is_array($this->medio))
          {
              $this->medio = substr($this->medio, 0, $tmp_pos);
          }
      } 
      $this->nm_where_dinamico = "";
      $_SESSION['scriptcase']['grid_movimientos_cuentas_bancarias']['contr_erro'] = 'on';
 ?>
<link rel="stylesheet" type="text/css" href="<?php echo sc_url_library('prj', 'estilos', 'css/estilos.css'); ?>" />
<?php


$_SESSION['scriptcase']['grid_movimientos_cuentas_bancarias']['contr_erro'] = 'off'; 
      if  (!empty($this->nm_where_dinamico)) 
      {   
          $_SESSION['sc_session'][$this->Ini->sc_page]['grid_movimientos_cuentas_bancarias']['where_pesq'] .= $this->nm_where_dinamico;
      }   
      $this->arr_export = array('label' => array(), 'lines' => array());
      $this->arr_span   = array();

      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['grid_movimientos_cuentas_bancarias']['embutida_label']) && $_SESSION['sc_session'][$this->Ini->sc_page]['grid_movimientos_cuentas_bancarias']['embutida_label'])
      { 
          $this->count_span = 0;
          $this->Xls_row++;
          $this->proc_label();
          $_SESSION['scriptcase']['export_return'] = $this->arr_export;
          return;
      } 
      $this->nm_field_dinamico = array();
      $this->nm_order_dinamico = array();
      $nmgp_select_count = "SELECT count(*) AS countTest from (SELECT      id,     fecha,     centro_costo,     tipo_mov,     usuario,     tercero,     (SELECT identificacion FROM terceros WHERE id=tercero) as identificacion,     valor_movimiento,     detalle,     consigna_num,     cuenta,      cod_documento,     IF((SELECT T.tipo FROM terceros as T WHERE T.id=76)=1,COALESCE((SELECT F.doc_factura FROM factura_caja as F WHERE F.id_t=documento),\"NINGUNO\"),COALESCE((SELECT      	(SELECT OC.pedido FROM orden_compra as OC WHERE OC.id = TOC.pedido)       FROM      _tmp_orden_compra as TOC      WHERE TOC.id=documento),\"NINGUNO\")) as factura_ref, date(fecha),  (select es_cheque from bancos where id_banco=id_banco_mov) as medio FROM      movimientos_cuentas_bancarias WHERE     (valor_movimiento != 0 and cuenta > 0) ) nm_sel_esp"; 
      if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_sybase))
      { 
          $nmgp_select = "SELECT cuenta, str_replace (convert(char(10),fecha,102), '.', '-') + ' ' + convert(char(8),fecha,20), tercero, identificacion, centro_costo, medio, tipo_mov, detalle, cod_documento, factura_ref, usuario, id, valor_movimiento, str_replace (convert(char(10),date(fecha),102), '.', '-') + ' ' + convert(char(8),date(fecha),20) as sc_field_0 from (SELECT      id,     fecha,     centro_costo,     tipo_mov,     usuario,     tercero,     (SELECT identificacion FROM terceros WHERE id=tercero) as identificacion,     valor_movimiento,     detalle,     consigna_num,     cuenta,      cod_documento,     IF((SELECT T.tipo FROM terceros as T WHERE T.id=76)=1,COALESCE((SELECT F.doc_factura FROM factura_caja as F WHERE F.id_t=documento),\"NINGUNO\"),COALESCE((SELECT      	(SELECT OC.pedido FROM orden_compra as OC WHERE OC.id = TOC.pedido)       FROM      _tmp_orden_compra as TOC      WHERE TOC.id=documento),\"NINGUNO\")) as factura_ref, date(fecha),  (select es_cheque from bancos where id_banco=id_banco_mov) as medio FROM      movimientos_cuentas_bancarias WHERE     (valor_movimiento != 0 and cuenta > 0) ) nm_sel_esp"; 
      } 
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mysql))
      { 
          $nmgp_select = "SELECT cuenta, fecha, tercero, identificacion, centro_costo, medio, tipo_mov, detalle, cod_documento, factura_ref, usuario, id, valor_movimiento, date(fecha) as sc_field_0 from (SELECT      id,     fecha,     centro_costo,     tipo_mov,     usuario,     tercero,     (SELECT identificacion FROM terceros WHERE id=tercero) as identificacion,     valor_movimiento,     detalle,     consigna_num,     cuenta,      cod_documento,     IF((SELECT T.tipo FROM terceros as T WHERE T.id=76)=1,COALESCE((SELECT F.doc_factura FROM factura_caja as F WHERE F.id_t=documento),\"NINGUNO\"),COALESCE((SELECT      	(SELECT OC.pedido FROM orden_compra as OC WHERE OC.id = TOC.pedido)       FROM      _tmp_orden_compra as TOC      WHERE TOC.id=documento),\"NINGUNO\")) as factura_ref, date(fecha),  (select es_cheque from bancos where id_banco=id_banco_mov) as medio FROM      movimientos_cuentas_bancarias WHERE     (valor_movimiento != 0 and cuenta > 0) ) nm_sel_esp"; 
      } 
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
      { 
          $nmgp_select = "SELECT cuenta, convert(char(23),fecha,121), tercero, identificacion, centro_costo, medio, tipo_mov, detalle, cod_documento, factura_ref, usuario, id, valor_movimiento, convert(char(23),date(fecha),121) as sc_field_0 from (SELECT      id,     fecha,     centro_costo,     tipo_mov,     usuario,     tercero,     (SELECT identificacion FROM terceros WHERE id=tercero) as identificacion,     valor_movimiento,     detalle,     consigna_num,     cuenta,      cod_documento,     IF((SELECT T.tipo FROM terceros as T WHERE T.id=76)=1,COALESCE((SELECT F.doc_factura FROM factura_caja as F WHERE F.id_t=documento),\"NINGUNO\"),COALESCE((SELECT      	(SELECT OC.pedido FROM orden_compra as OC WHERE OC.id = TOC.pedido)       FROM      _tmp_orden_compra as TOC      WHERE TOC.id=documento),\"NINGUNO\")) as factura_ref, date(fecha),  (select es_cheque from bancos where id_banco=id_banco_mov) as medio FROM      movimientos_cuentas_bancarias WHERE     (valor_movimiento != 0 and cuenta > 0) ) nm_sel_esp"; 
      } 
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_oracle))
      { 
          $nmgp_select = "SELECT cuenta, fecha, tercero, identificacion, centro_costo, medio, tipo_mov, detalle, cod_documento, factura_ref, usuario, id, valor_movimiento, date(fecha) as sc_field_0 from (SELECT      id,     fecha,     centro_costo,     tipo_mov,     usuario,     tercero,     (SELECT identificacion FROM terceros WHERE id=tercero) as identificacion,     valor_movimiento,     detalle,     consigna_num,     cuenta,      cod_documento,     IF((SELECT T.tipo FROM terceros as T WHERE T.id=76)=1,COALESCE((SELECT F.doc_factura FROM factura_caja as F WHERE F.id_t=documento),\"NINGUNO\"),COALESCE((SELECT      	(SELECT OC.pedido FROM orden_compra as OC WHERE OC.id = TOC.pedido)       FROM      _tmp_orden_compra as TOC      WHERE TOC.id=documento),\"NINGUNO\")) as factura_ref, date(fecha),  (select es_cheque from bancos where id_banco=id_banco_mov) as medio FROM      movimientos_cuentas_bancarias WHERE     (valor_movimiento != 0 and cuenta > 0) ) nm_sel_esp"; 
       } 
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_informix))
      { 
          $nmgp_select = "SELECT cuenta, EXTEND(fecha, YEAR TO FRACTION), tercero, identificacion, centro_costo, medio, tipo_mov, detalle, cod_documento, factura_ref, usuario, id, valor_movimiento, EXTEND(date(fecha), YEAR TO DAY) as sc_field_0 from (SELECT      id,     fecha,     centro_costo,     tipo_mov,     usuario,     tercero,     (SELECT identificacion FROM terceros WHERE id=tercero) as identificacion,     valor_movimiento,     detalle,     consigna_num,     cuenta,      cod_documento,     IF((SELECT T.tipo FROM terceros as T WHERE T.id=76)=1,COALESCE((SELECT F.doc_factura FROM factura_caja as F WHERE F.id_t=documento),\"NINGUNO\"),COALESCE((SELECT      	(SELECT OC.pedido FROM orden_compra as OC WHERE OC.id = TOC.pedido)       FROM      _tmp_orden_compra as TOC      WHERE TOC.id=documento),\"NINGUNO\")) as factura_ref, date(fecha),  (select es_cheque from bancos where id_banco=id_banco_mov) as medio FROM      movimientos_cuentas_bancarias WHERE     (valor_movimiento != 0 and cuenta > 0) ) nm_sel_esp"; 
       } 
      else 
      { 
          $nmgp_select = "SELECT cuenta, fecha, tercero, identificacion, centro_costo, medio, tipo_mov, detalle, cod_documento, factura_ref, usuario, id, valor_movimiento, date(fecha) as sc_field_0 from (SELECT      id,     fecha,     centro_costo,     tipo_mov,     usuario,     tercero,     (SELECT identificacion FROM terceros WHERE id=tercero) as identificacion,     valor_movimiento,     detalle,     consigna_num,     cuenta,      cod_documento,     IF((SELECT T.tipo FROM terceros as T WHERE T.id=76)=1,COALESCE((SELECT F.doc_factura FROM factura_caja as F WHERE F.id_t=documento),\"NINGUNO\"),COALESCE((SELECT      	(SELECT OC.pedido FROM orden_compra as OC WHERE OC.id = TOC.pedido)       FROM      _tmp_orden_compra as TOC      WHERE TOC.id=documento),\"NINGUNO\")) as factura_ref, date(fecha),  (select es_cheque from bancos where id_banco=id_banco_mov) as medio FROM      movimientos_cuentas_bancarias WHERE     (valor_movimiento != 0 and cuenta > 0) ) nm_sel_esp"; 
      } 
      $nmgp_select .= " " . $_SESSION['sc_session'][$this->Ini->sc_page]['grid_movimientos_cuentas_bancarias']['where_pesq'];
      $nmgp_select_count .= " " . $_SESSION['sc_session'][$this->Ini->sc_page]['grid_movimientos_cuentas_bancarias']['where_pesq'];
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['grid_movimientos_cuentas_bancarias']['where_resumo']) && !empty($_SESSION['sc_session'][$this->Ini->sc_page]['grid_movimientos_cuentas_bancarias']['where_resumo'])) 
      { 
          if (empty($_SESSION['sc_session'][$this->Ini->sc_page]['grid_movimientos_cuentas_bancarias']['where_pesq'])) 
          { 
              $nmgp_select .= " where " . $_SESSION['sc_session'][$this->Ini->sc_page]['grid_movimientos_cuentas_bancarias']['where_resumo']; 
              $nmgp_select_count .= " where " . $_SESSION['sc_session'][$this->Ini->sc_page]['grid_movimientos_cuentas_bancarias']['where_resumo']; 
          } 
          else
          { 
              $nmgp_select .= " and (" . $_SESSION['sc_session'][$this->Ini->sc_page]['grid_movimientos_cuentas_bancarias']['where_resumo'] . ")"; 
              $nmgp_select_count .= " and (" . $_SESSION['sc_session'][$this->Ini->sc_page]['grid_movimientos_cuentas_bancarias']['where_resumo'] . ")"; 
          } 
      } 
      $nmgp_order_by = $_SESSION['sc_session'][$this->Ini->sc_page]['grid_movimientos_cuentas_bancarias']['order_grid'];
      $nmgp_select .= $nmgp_order_by; 
      if (!empty($this->Ini->nm_col_dinamica)) 
      {
          foreach ($this->Ini->nm_col_dinamica as $nm_cada_col => $nm_nova_col)
          {
              $nmgp_select = str_replace($nm_cada_col, $nm_nova_col, $nmgp_select); 
          }
      }
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nmgp_select;
      $rs = $this->Db->Execute($nmgp_select);
      if ($rs === false && !$rs->EOF && $GLOBALS["NM_ERRO_IBASE"] != 1)
      {
         $this->Erro->mensagem(__FILE__, __LINE__, "banco", $this->Ini->Nm_lang['lang_errm_dber'], $this->Db->ErrorMsg());
         exit;
      }
      if (!$rs->EOF)
      {
         $this->cuenta = $rs->fields[0] ;  
         $this->cuenta = (string)$this->cuenta;
         $this->fecha = $rs->fields[1] ;  
         $this->tercero = $rs->fields[2] ;  
         $this->tercero = (string)$this->tercero;
         $this->identificacion = $rs->fields[3] ;  
         $this->centro_costo = $rs->fields[4] ;  
         $this->centro_costo = (string)$this->centro_costo;
         $this->medio = $rs->fields[5] ;  
         $this->medio = (string)$this->medio;
         $this->tipo_mov = $rs->fields[6] ;  
         $this->tipo_mov = (string)$this->tipo_mov;
         $this->detalle = $rs->fields[7] ;  
         $this->cod_documento = $rs->fields[8] ;  
         $this->factura_ref = $rs->fields[9] ;  
         $this->usuario = $rs->fields[10] ;  
         $this->id = $rs->fields[11] ;  
         $this->id = (string)$this->id;
         $this->valor_movimiento = $rs->fields[12] ;  
         $this->valor_movimiento =  str_replace(",", ".", $this->valor_movimiento);
         $this->valor_movimiento = (strpos(strtolower($this->valor_movimiento), "e")) ? (float)$this->valor_movimiento : $this->valor_movimiento; 
         $this->valor_movimiento = (string)$this->valor_movimiento;
         $this->sc_field_0 = $rs->fields[13] ;  
   $_SESSION['scriptcase']['grid_movimientos_cuentas_bancarias']['contr_erro'] = 'on';
if (!isset($_SESSION['actu'])) {$_SESSION['actu'] = "";}
if (!isset($this->sc_temp_actu)) {$this->sc_temp_actu = (isset($_SESSION['actu'])) ? $_SESSION['actu'] : "";}
if (!isset($_SESSION['sal'])) {$_SESSION['sal'] = "";}
if (!isset($this->sc_temp_sal)) {$this->sc_temp_sal = (isset($_SESSION['sal'])) ? $_SESSION['sal'] : "";}
if (!isset($_SESSION['vercuenta'])) {$_SESSION['vercuenta'] = "";}
if (!isset($this->sc_temp_vercuenta)) {$this->sc_temp_vercuenta = (isset($_SESSION['vercuenta'])) ? $_SESSION['vercuenta'] : "";}
if (!isset($_SESSION['vercentro'])) {$_SESSION['vercentro'] = "";}
if (!isset($this->sc_temp_vercentro)) {$this->sc_temp_vercentro = (isset($_SESSION['vercentro'])) ? $_SESSION['vercentro'] : "";}
if (!isset($_SESSION['verfecha'])) {$_SESSION['verfecha'] = "";}
if (!isset($this->sc_temp_verfecha)) {$this->sc_temp_verfecha = (isset($_SESSION['verfecha'])) ? $_SESSION['verfecha'] : "";}
 ?>
<link rel="stylesheet" type="text/css" href="<?php echo sc_url_library('prj', 'paceJS', 'pace/themes/blue/pace-theme-center-circle.css'); ?>" />

<script data_pace-options='{"ghosTime", 2000}' src="<?php echo sc_url_library('prj', 'paceJS','pace/pace.js');?>"></script>

<?php

if($this->sc_temp_vercentro !=''){
	$cadena=" and centro_costo=$this->sc_temp_vercentro";
	}else{
	$cadena='';
	}

if($this->sc_temp_vercuenta !=''){
	$cadena1=" and cuenta=$this->sc_temp_vercuenta"; 
	}else{
	$cadena1='';
	}



 
      $nm_select = "SELECT 
    COALESCE(ROUND(sum(valor_movimiento),2),0)
FROM 
    movimientos_cuentas_bancarias
where fecha<'$this->sc_temp_verfecha' $cadena $cadena1"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->dsal = array();
      if ($rx = $this->Db->Execute($nm_select)) 
      { 
          $y = 0; 
          $nm_count = $rx->FieldCount();
          while (!$rx->EOF)
          { 
                 $rx->fields[0] = str_replace(',', '.', $rx->fields[0]);
                 $rx->fields[0] = (strpos(strtolower($rx->fields[0]), "e")) ? (float)$rx->fields[0] : $rx->fields[0];
                 $rx->fields[0] = (string)$rx->fields[0];
                 for ($x = 0; $x < $nm_count; $x++)
                 { 
                        $this->dsal[$y] [$x] = $rx->fields[$x];
                 }
                 $y++; 
                 $rx->MoveNext();
          } 
          $rx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->dsal = false;
          $this->dsal_erro = $this->Db->ErrorMsg();
      } 
;
	
$gran_total=$this->dsal[0][0];
$movi=($this->sum_entrada -$this->sum_salida );
$actual=($gran_total+$movi);


nmgp_Form_Num_Val($gran_total, '.', ',',  2,  'S',  '1',  '$');
nmgp_Form_Num_Val($actual, '.', ',',  2,  'S',  '1',  '$');

$this->sc_temp_sal='Saldo Anterior = '.$gran_total;
$this->sc_temp_actu='Saldo Actual  =  '.$actual;
if (isset($this->sc_temp_verfecha)) {$_SESSION['verfecha'] = $this->sc_temp_verfecha;}
if (isset($this->sc_temp_vercentro)) {$_SESSION['vercentro'] = $this->sc_temp_vercentro;}
if (isset($this->sc_temp_vercuenta)) {$_SESSION['vercuenta'] = $this->sc_temp_vercuenta;}
if (isset($this->sc_temp_sal)) {$_SESSION['sal'] = $this->sc_temp_sal;}
if (isset($this->sc_temp_actu)) {$_SESSION['actu'] = $this->sc_temp_actu;}
$_SESSION['scriptcase']['grid_movimientos_cuentas_bancarias']['contr_erro'] = 'off';
      }
      $this->acum = 0;
      $this->SC_seq_register = 0;
      $prim_reg = true;
      $prim_gb  = true;
      $nm_houve_quebra = "N";
      $PB_tot = (isset($this->count_ger) && $this->count_ger > 0) ? "/" . $this->count_ger : "";
      while (!$rs->EOF)
      {
         $this->SC_seq_register++;
         $prim_reg = false;
         if (!$_SESSION['sc_session'][$this->Ini->sc_page]['grid_movimientos_cuentas_bancarias']['embutida'] && !$this->Ini->sc_export_ajax) {
             $Mens_bar = $this->Ini->Nm_lang['lang_othr_prcs'];
             if ($_SESSION['scriptcase']['charset'] != "UTF-8") {
                 $Mens_bar = sc_convert_encoding($Mens_bar, "UTF-8", $_SESSION['scriptcase']['charset']);
             }
             $this->pb->setProgressbarMessage($Mens_bar . ": " . $this->SC_seq_register . $PB_tot);
             $this->pb->addSteps(1);
         }
         $this->Xls_col = 0;
         $this->Xls_row++;
         $this->cuenta = $rs->fields[0] ;  
         $this->cuenta = (string)$this->cuenta;
         $this->fecha = $rs->fields[1] ;  
         $this->tercero = $rs->fields[2] ;  
         $this->tercero = (string)$this->tercero;
         $this->identificacion = $rs->fields[3] ;  
         $this->centro_costo = $rs->fields[4] ;  
         $this->centro_costo = (string)$this->centro_costo;
         $this->medio = $rs->fields[5] ;  
         $this->medio = (string)$this->medio;
         $this->tipo_mov = $rs->fields[6] ;  
         $this->tipo_mov = (string)$this->tipo_mov;
         $this->detalle = $rs->fields[7] ;  
         $this->cod_documento = $rs->fields[8] ;  
         $this->factura_ref = $rs->fields[9] ;  
         $this->usuario = $rs->fields[10] ;  
         $this->id = $rs->fields[11] ;  
         $this->id = (string)$this->id;
         $this->valor_movimiento = $rs->fields[12] ;  
         $this->valor_movimiento =  str_replace(",", ".", $this->valor_movimiento);
         $this->valor_movimiento = (strpos(strtolower($this->valor_movimiento), "e")) ? (float)$this->valor_movimiento : $this->valor_movimiento; 
         $this->valor_movimiento = (string)$this->valor_movimiento;
         $this->sc_field_0 = $rs->fields[13] ;  
         $this->arg_sum_cuenta = ($this->cuenta == "") ? " is null " : " = " . $this->cuenta;
          if ($this->cuenta !== $this->cuenta_Old && $_SESSION['sc_session'][$this->Ini->sc_page]['grid_movimientos_cuentas_bancarias']['SC_Ind_Groupby'] == "cuenta") 
          {  
              if (isset($this->cuenta_Old) && !$prim_gb)
              {
                 $this->quebra_cuenta_cuenta_bot() ; 
                 if ($this->groupby_show == "S") {
                     $this->Xls_col = 0;
                     $this->Xls_row++;
                 }
              }
              if ($_SESSION['sc_session'][$this->Ini->sc_page]['grid_movimientos_cuentas_bancarias']['embutida'] && !$prim_gb && $this->groupby_show == "S") {
                  $this->arr_export['lines'][$this->Xls_row][$this->Xls_col]['data']   = "";
                  $this->arr_export['lines'][$this->Xls_row][$this->Xls_col]['align']  = "left";
                  $this->arr_export['lines'][$this->Xls_row][$this->Xls_col]['type']   = "char";
                  $this->arr_export['lines'][$this->Xls_row][$this->Xls_col]['format'] = "";
              }
              $this->cuenta_Old = $this->cuenta ; 
              $this->quebra_cuenta_cuenta($this->cuenta) ; 
              if ($this->groupby_show == "S") {
                  $this->Xls_col = 0;
                  $this->Xls_row++;
              }
              if (isset($this->cuenta_Old))
              {
                 $this->quebra_cuenta_cuenta_top() ; 
                 if ($this->groupby_show == "S") {
                     $this->Xls_col = 0;
                     $this->Xls_row++;
                 }
              }
              $nm_houve_quebra = "S";
          } 
     if ($this->groupby_show == "S") {
         if ($_SESSION['sc_session'][$this->Ini->sc_page]['grid_movimientos_cuentas_bancarias']['embutida'])
         { 
             if ($prim_gb) {
                 $this->count_span = 0;
                 $this->proc_label();
             }
             if ($prim_gb || $nm_houve_quebra == "S") {
                 $this->xls_sub_cons_copy_label($this->Xls_row);
                 $this->Xls_row++;
             }
         }
         elseif ($prim_gb || $nm_houve_quebra == "S")
         {
             $this->count_span = 0;
             $this->proc_label();
         }
     }
     else {
         if ($_SESSION['sc_session'][$this->Ini->sc_page]['grid_movimientos_cuentas_bancarias']['embutida'])
         { 
             if ($prim_gb)
             {
                 $this->count_span = 0;
                 $this->proc_label();
                 $this->xls_sub_cons_copy_label($this->Xls_row);
                 $this->Xls_row++;
             }
         }
         elseif ($prim_gb)
         {
             $this->count_span = 0;
             $this->proc_label();
         }
     }
     if ($nm_houve_quebra == "S")
     {
         $this->acum = 0;
     }
     $prim_gb = false;
     $nm_houve_quebra = "N";
         //----- lookup - cuenta
         $this->look_cuenta = $this->cuenta; 
         $this->Lookup->lookup_cuenta($this->look_cuenta, $this->cuenta) ; 
         $this->look_cuenta = ($this->look_cuenta == "&nbsp;") ? "" : $this->look_cuenta; 
         //----- lookup - tercero
         $this->look_tercero = $this->tercero; 
         $this->Lookup->lookup_tercero($this->look_tercero, $this->tercero) ; 
         $this->look_tercero = ($this->look_tercero == "&nbsp;") ? "" : $this->look_tercero; 
         //----- lookup - centro_costo
         $this->look_centro_costo = $this->centro_costo; 
         $this->Lookup->lookup_centro_costo($this->look_centro_costo, $this->centro_costo) ; 
         $this->look_centro_costo = ($this->look_centro_costo == "&nbsp;") ? "" : $this->look_centro_costo; 
         //----- lookup - medio
         $this->look_medio = $this->medio; 
         $this->Lookup->lookup_medio($this->look_medio); 
         $this->look_medio = ($this->look_medio == "&nbsp;") ? "" : $this->look_medio; 
         //----- lookup - tipo_mov
         $this->look_tipo_mov = $this->tipo_mov; 
         $this->Lookup->lookup_tipo_mov($this->look_tipo_mov, $this->tipo_mov) ; 
         $this->look_tipo_mov = ($this->look_tipo_mov == "&nbsp;") ? "" : $this->look_tipo_mov; 
         $this->sc_proc_grid = true; 
         $_SESSION['scriptcase']['grid_movimientos_cuentas_bancarias']['contr_erro'] = 'on';
 $_SESSION['scriptcase']['grid_movimientos_cuentas_bancarias']['contr_erro']='off';

if($this->valor_movimiento <0)
{
	$this->salida =abs($this->valor_movimiento );
	$this->entrada =0;

}
else
{
	$this->entrada =abs($this->valor_movimiento );
	$this->salida =0;
}


$this->NM_field_style["salida"] = "background-color:#f2f5a9;";


$this->NM_field_style["entrada"] = "background-color:#81f7be;";
$_SESSION['scriptcase']['grid_movimientos_cuentas_bancarias']['contr_erro'] = 'off'; 
         $this->acum += $this->valor_movimiento;
         foreach ($_SESSION['sc_session'][$this->Ini->sc_page]['grid_movimientos_cuentas_bancarias']['field_order'] as $Cada_col)
         { 
            if (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off")
            { 
                if ($_SESSION['sc_session'][$this->Ini->sc_page]['grid_movimientos_cuentas_bancarias']['embutida'])
                { 
                    $NM_func_exp = "NM_sub_cons_" . $Cada_col;
                    $this->$NM_func_exp();
                } 
                else 
                { 
                    $NM_func_exp = "NM_export_" . $Cada_col;
                    $this->$NM_func_exp();
                } 
            } 
         } 
         if (isset($this->NM_Row_din) && !$_SESSION['sc_session'][$this->Ini->sc_page]['grid_movimientos_cuentas_bancarias']['embutida'])
         { 
             foreach ($this->NM_Row_din as $row => $height) 
             { 
                 $this->Nm_ActiveSheet->getRowDimension($row)->setRowHeight($height);
             } 
         } 
         $rs->MoveNext();
      }
      if ($_SESSION['sc_session'][$this->Ini->sc_page]['grid_movimientos_cuentas_bancarias']['embutida'] && $prim_reg)
      { 
          $this->proc_label();
          $this->xls_sub_cons_copy_label($this->Xls_row);
          $nm_grid_sem_reg = $this->Ini->Nm_lang['lang_errm_empt']; 
          if (!NM_is_utf8($nm_grid_sem_reg ))
          {
              $nm_grid_sem_reg  = sc_convert_encoding($nm_grid_sem_reg , "UTF-8", $_SESSION['scriptcase']['charset']);
          }
          $this->Xls_row++;
          $this->arr_export['lines'][$this->Xls_row][1]['data']   = $nm_grid_sem_reg;
          $this->arr_export['lines'][$this->Xls_row][1]['align']  = "right";
          $this->arr_export['lines'][$this->Xls_row][1]['type']   = "char";
          $this->arr_export['lines'][$this->Xls_row][1]['format'] = "";
      }
      if (isset($this->NM_Col_din) && !$_SESSION['sc_session'][$this->Ini->sc_page]['grid_movimientos_cuentas_bancarias']['embutida'])
      { 
          foreach ($this->NM_Col_din as $col => $width)
          { 
              $this->Nm_ActiveSheet->getColumnDimension($col)->setWidth($width / 5);
          } 
      } 
      if ($this->groupby_show == "S") {
          $this->Xls_col = 0;
          $this->Xls_row++;
       if (isset($this->cuenta_Old) && $_SESSION['sc_session'][$this->Ini->sc_page]['grid_movimientos_cuentas_bancarias']['SC_Ind_Groupby'] == "cuenta")
       {
           $this->quebra_cuenta_cuenta_bot() ; 
           if ($this->groupby_show == "S") {
               $this->Xls_col = 0;
               $this->Xls_row++;
               if ($_SESSION['sc_session'][$this->Ini->sc_page]['grid_movimientos_cuentas_bancarias']['embutida']) {
                   $this->arr_export['lines'][$this->Xls_row][$this->Xls_col]['data']   = "";
                   $this->arr_export['lines'][$this->Xls_row][$this->Xls_col]['align']  = "left";
                   $this->arr_export['lines'][$this->Xls_row][$this->Xls_col]['type']   = "char";
                   $this->arr_export['lines'][$this->Xls_row][$this->Xls_col]['format'] = "";
               }
           }
       }
          $this->Xls_col = 0;
          $this->Xls_row++;
          $Gb_geral = "quebra_geral_" . $_SESSION['sc_session'][$this->Ini->sc_page]['grid_movimientos_cuentas_bancarias']['SC_Ind_Groupby'] . "_bot";
          $this->$Gb_geral();
      }
      if (!$_SESSION['sc_session'][$this->Ini->sc_page]['grid_movimientos_cuentas_bancarias']['embutida'])
      { 
          if ($this->Tem_xls_res)
          { 
              $_SESSION['sc_session'][$this->Ini->sc_page]['grid_movimientos_cuentas_bancarias']['xls_res_grid'] = true;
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
              $this->Res_xls->monta_xls();
              if ($this->Use_phpspreadsheet) {
                  $Xls_res = \PhpOffice\PhpSpreadsheet\IOFactory::load($_SESSION['sc_session'][$this->Ini->sc_page]['grid_movimientos_cuentas_bancarias']['xls_res_sheet']);
              }
              else {
                  $Xls_res = PHPExcel_IOFactory::load($_SESSION['sc_session'][$this->Ini->sc_page]['grid_movimientos_cuentas_bancarias']['xls_res_sheet']);
              }
              foreach($Xls_res->getAllSheets() as $sheet)
              {
                  $this->Xls_dados->addExternalSheet($sheet);
              }
              unset($_SESSION['sc_session'][$this->Ini->sc_page]['grid_movimientos_cuentas_bancarias']['xls_res_grid']);
              unlink($_SESSION['sc_session'][$this->Ini->sc_page]['grid_movimientos_cuentas_bancarias']['xls_res_sheet']);
          } 
          if (!$this->Ini->sc_export_ajax) {
              $Mens_bar = $this->Ini->Nm_lang['lang_btns_export_finished'];
              if ($_SESSION['scriptcase']['charset'] != "UTF-8") {
                  $Mens_bar = sc_convert_encoding($Mens_bar, "UTF-8", $_SESSION['scriptcase']['charset']);
              }
              $this->pb->setProgressbarMessage($Mens_bar);
              $this->pb->addSteps($this->PB_dif);
          }
          if ($this->Use_phpspreadsheet) {
              if ($this->Xls_tp == ".xlsx") {
                  $objWriter = new PhpOffice\PhpSpreadsheet\Writer\Xlsx($this->Xls_dados);
              } 
              else {
                  $objWriter = new PhpOffice\PhpSpreadsheet\Writer\Xls($this->Xls_dados);
              } 
          } 
          else {
              if ($this->Xls_tp == ".xlsx") {
                  $objWriter = new PHPExcel_Writer_Excel2007($this->Xls_dados);
              } 
              else {
                  $objWriter = new PHPExcel_Writer_Excel5($this->Xls_dados);
              } 
          } 
          $objWriter->save($this->Xls_f);
          if ($this->Xls_password != "")
          { 
              $str_zip   = "";
              $Zip_f     = (FALSE !== strpos($this->Zip_f, ' ')) ? " \"" . $this->Zip_f . "\"" :  $this->Zip_f;
              $Arq_input = (FALSE !== strpos($this->Xls_f, ' ')) ? " \"" . $this->Xls_f . "\"" :  $this->Xls_f;
              if (is_file($Zip_f)) {
                  unlink($Zip_f);
              }
              if (FALSE !== strpos(strtolower(php_uname()), 'windows')) 
              {
                  chdir($this->Ini->path_third . "/zip/windows");
                  $str_zip = "zip.exe -P -j " . $this->Xls_password . " " . $Zip_f . " " . $Arq_input;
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
                  $str_zip = "./7za -p" . $this->Xls_password . " a " . $Zip_f . " " . $Arq_input;
              }
              elseif (FALSE !== strpos(strtolower(php_uname()), 'darwin'))
              {
                  chdir($this->Ini->path_third . "/zip/mac/bin");
                  $str_zip = "./7za -p" . $this->Xls_password . " a " . $Zip_f . " " . $Arq_input;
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
              $this->Xls_f   = $this->Zip_f;
              $this->Tit_doc = $this->Tit_zip;
          } 
      } 
      else 
      { 
          $_SESSION['scriptcase']['export_return'] = $this->arr_export;
      } 
      if(isset($_SESSION['sc_session'][$this->Ini->sc_page]['grid_movimientos_cuentas_bancarias']['export_sel_columns']['field_order']))
      {
          $_SESSION['sc_session'][$this->Ini->sc_page]['grid_movimientos_cuentas_bancarias']['field_order'] = $_SESSION['sc_session'][$this->Ini->sc_page]['grid_movimientos_cuentas_bancarias']['export_sel_columns']['field_order'];
          unset($_SESSION['sc_session'][$this->Ini->sc_page]['grid_movimientos_cuentas_bancarias']['export_sel_columns']['field_order']);
      }
      if(isset($_SESSION['sc_session'][$this->Ini->sc_page]['grid_movimientos_cuentas_bancarias']['export_sel_columns']['usr_cmp_sel']))
      {
          $_SESSION['sc_session'][$this->Ini->sc_page]['grid_movimientos_cuentas_bancarias']['usr_cmp_sel'] = $_SESSION['sc_session'][$this->Ini->sc_page]['grid_movimientos_cuentas_bancarias']['export_sel_columns']['usr_cmp_sel'];
          unset($_SESSION['sc_session'][$this->Ini->sc_page]['grid_movimientos_cuentas_bancarias']['export_sel_columns']['usr_cmp_sel']);
      }
      $rs->Close();
   }
   function proc_label()
   { 
      foreach ($_SESSION['sc_session'][$this->Ini->sc_page]['grid_movimientos_cuentas_bancarias']['field_order'] as $Cada_col)
      { 
          $SC_Label = (isset($this->New_label['cuenta'])) ? $this->New_label['cuenta'] : "Cuenta bancaria"; 
          if ($Cada_col == "cuenta" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              $this->count_span++;
              $current_cell_ref = $this->calc_cell($this->Xls_col);
              if (!NM_is_utf8($SC_Label))
              {
                  $SC_Label = sc_convert_encoding($SC_Label, "UTF-8", $_SESSION['scriptcase']['charset']);
              }
              if ($_SESSION['sc_session'][$this->Ini->sc_page]['grid_movimientos_cuentas_bancarias']['embutida'])
              { 
                  $this->arr_export['label'][$this->Xls_col]['data']     = $SC_Label;
                  $this->arr_export['label'][$this->Xls_col]['align']    = "left";
                  $this->arr_export['label'][$this->Xls_col]['autosize'] = "s";
                  $this->arr_export['label'][$this->Xls_col]['bold']     = "s";
              }
              else
              { 
                  if ($this->Use_phpspreadsheet) {
                      $this->Nm_ActiveSheet->getStyle($current_cell_ref . $this->Xls_row)->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_LEFT);
                  }
                  else {
                      $this->Nm_ActiveSheet->getStyle($current_cell_ref . $this->Xls_row)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_LEFT);
                  }
                  $this->Nm_ActiveSheet->setCellValue($current_cell_ref . $this->Xls_row, $SC_Label);
                  $this->Nm_ActiveSheet->getStyle($current_cell_ref . $this->Xls_row)->getFont()->setBold(true);
                  $this->Nm_ActiveSheet->getColumnDimension($current_cell_ref)->setAutoSize(true);
              }
              $this->Xls_col++;
          }
          $SC_Label = (isset($this->New_label['fecha'])) ? $this->New_label['fecha'] : "Fecha"; 
          if ($Cada_col == "fecha" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              $this->count_span++;
              $current_cell_ref = $this->calc_cell($this->Xls_col);
              if (!NM_is_utf8($SC_Label))
              {
                  $SC_Label = sc_convert_encoding($SC_Label, "UTF-8", $_SESSION['scriptcase']['charset']);
              }
              if ($_SESSION['sc_session'][$this->Ini->sc_page]['grid_movimientos_cuentas_bancarias']['embutida'])
              { 
                  $this->arr_export['label'][$this->Xls_col]['data']     = $SC_Label;
                  $this->arr_export['label'][$this->Xls_col]['align']    = "left";
                  $this->arr_export['label'][$this->Xls_col]['autosize'] = "s";
                  $this->arr_export['label'][$this->Xls_col]['bold']     = "s";
              }
              else
              { 
                  if ($this->Use_phpspreadsheet) {
                      $this->Nm_ActiveSheet->getStyle($current_cell_ref . $this->Xls_row)->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_LEFT);
                  }
                  else {
                      $this->Nm_ActiveSheet->getStyle($current_cell_ref . $this->Xls_row)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_LEFT);
                  }
                  $this->Nm_ActiveSheet->setCellValue($current_cell_ref . $this->Xls_row, $SC_Label);
                  $this->Nm_ActiveSheet->getStyle($current_cell_ref . $this->Xls_row)->getFont()->setBold(true);
                  $this->Nm_ActiveSheet->getColumnDimension($current_cell_ref)->setAutoSize(true);
              }
              $this->Xls_col++;
          }
          $SC_Label = (isset($this->New_label['tercero'])) ? $this->New_label['tercero'] : "Tercero"; 
          if ($Cada_col == "tercero" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              $this->count_span++;
              $current_cell_ref = $this->calc_cell($this->Xls_col);
              if (!NM_is_utf8($SC_Label))
              {
                  $SC_Label = sc_convert_encoding($SC_Label, "UTF-8", $_SESSION['scriptcase']['charset']);
              }
              if ($_SESSION['sc_session'][$this->Ini->sc_page]['grid_movimientos_cuentas_bancarias']['embutida'])
              { 
                  $this->arr_export['label'][$this->Xls_col]['data']     = $SC_Label;
                  $this->arr_export['label'][$this->Xls_col]['align']    = "left";
                  $this->arr_export['label'][$this->Xls_col]['autosize'] = "s";
                  $this->arr_export['label'][$this->Xls_col]['bold']     = "s";
              }
              else
              { 
                  if ($this->Use_phpspreadsheet) {
                      $this->Nm_ActiveSheet->getStyle($current_cell_ref . $this->Xls_row)->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_LEFT);
                  }
                  else {
                      $this->Nm_ActiveSheet->getStyle($current_cell_ref . $this->Xls_row)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_LEFT);
                  }
                  $this->Nm_ActiveSheet->setCellValue($current_cell_ref . $this->Xls_row, $SC_Label);
                  $this->Nm_ActiveSheet->getStyle($current_cell_ref . $this->Xls_row)->getFont()->setBold(true);
                  $this->Nm_ActiveSheet->getColumnDimension($current_cell_ref)->setAutoSize(true);
              }
              $this->Xls_col++;
          }
          $SC_Label = (isset($this->New_label['identificacion'])) ? $this->New_label['identificacion'] : "Identificación"; 
          if ($Cada_col == "identificacion" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              $this->count_span++;
              $current_cell_ref = $this->calc_cell($this->Xls_col);
              if (!NM_is_utf8($SC_Label))
              {
                  $SC_Label = sc_convert_encoding($SC_Label, "UTF-8", $_SESSION['scriptcase']['charset']);
              }
              if ($_SESSION['sc_session'][$this->Ini->sc_page]['grid_movimientos_cuentas_bancarias']['embutida'])
              { 
                  $this->arr_export['label'][$this->Xls_col]['data']     = $SC_Label;
                  $this->arr_export['label'][$this->Xls_col]['align']    = "left";
                  $this->arr_export['label'][$this->Xls_col]['autosize'] = "s";
                  $this->arr_export['label'][$this->Xls_col]['bold']     = "s";
              }
              else
              { 
                  if ($this->Use_phpspreadsheet) {
                      $this->Nm_ActiveSheet->getStyle($current_cell_ref . $this->Xls_row)->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_LEFT);
                  }
                  else {
                      $this->Nm_ActiveSheet->getStyle($current_cell_ref . $this->Xls_row)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_LEFT);
                  }
                  $this->Nm_ActiveSheet->setCellValue($current_cell_ref . $this->Xls_row, $SC_Label);
                  $this->Nm_ActiveSheet->getStyle($current_cell_ref . $this->Xls_row)->getFont()->setBold(true);
                  $this->Nm_ActiveSheet->getColumnDimension($current_cell_ref)->setAutoSize(true);
              }
              $this->Xls_col++;
          }
          $SC_Label = (isset($this->New_label['centro_costo'])) ? $this->New_label['centro_costo'] : "Centro Costo"; 
          if ($Cada_col == "centro_costo" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              $this->count_span++;
              $current_cell_ref = $this->calc_cell($this->Xls_col);
              if (!NM_is_utf8($SC_Label))
              {
                  $SC_Label = sc_convert_encoding($SC_Label, "UTF-8", $_SESSION['scriptcase']['charset']);
              }
              if ($_SESSION['sc_session'][$this->Ini->sc_page]['grid_movimientos_cuentas_bancarias']['embutida'])
              { 
                  $this->arr_export['label'][$this->Xls_col]['data']     = $SC_Label;
                  $this->arr_export['label'][$this->Xls_col]['align']    = "right";
                  $this->arr_export['label'][$this->Xls_col]['autosize'] = "s";
                  $this->arr_export['label'][$this->Xls_col]['bold']     = "s";
              }
              else
              { 
                  if ($this->Use_phpspreadsheet) {
                      $this->Nm_ActiveSheet->getStyle($current_cell_ref . $this->Xls_row)->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_RIGHT);
                  }
                  else {
                      $this->Nm_ActiveSheet->getStyle($current_cell_ref . $this->Xls_row)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_RIGHT);
                  }
                  $this->Nm_ActiveSheet->setCellValue($current_cell_ref . $this->Xls_row, $SC_Label);
                  $this->Nm_ActiveSheet->getStyle($current_cell_ref . $this->Xls_row)->getFont()->setBold(true);
                  $this->Nm_ActiveSheet->getColumnDimension($current_cell_ref)->setAutoSize(true);
              }
              $this->Xls_col++;
          }
          $SC_Label = (isset($this->New_label['medio'])) ? $this->New_label['medio'] : "Medio"; 
          if ($Cada_col == "medio" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              $this->count_span++;
              $current_cell_ref = $this->calc_cell($this->Xls_col);
              if (!NM_is_utf8($SC_Label))
              {
                  $SC_Label = sc_convert_encoding($SC_Label, "UTF-8", $_SESSION['scriptcase']['charset']);
              }
              if ($_SESSION['sc_session'][$this->Ini->sc_page]['grid_movimientos_cuentas_bancarias']['embutida'])
              { 
                  $this->arr_export['label'][$this->Xls_col]['data']     = $SC_Label;
                  $this->arr_export['label'][$this->Xls_col]['align']    = "left";
                  $this->arr_export['label'][$this->Xls_col]['autosize'] = "s";
                  $this->arr_export['label'][$this->Xls_col]['bold']     = "s";
              }
              else
              { 
                  if ($this->Use_phpspreadsheet) {
                      $this->Nm_ActiveSheet->getStyle($current_cell_ref . $this->Xls_row)->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_LEFT);
                  }
                  else {
                      $this->Nm_ActiveSheet->getStyle($current_cell_ref . $this->Xls_row)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_LEFT);
                  }
                  $this->Nm_ActiveSheet->setCellValue($current_cell_ref . $this->Xls_row, $SC_Label);
                  $this->Nm_ActiveSheet->getStyle($current_cell_ref . $this->Xls_row)->getFont()->setBold(true);
                  $this->Nm_ActiveSheet->getColumnDimension($current_cell_ref)->setAutoSize(true);
              }
              $this->Xls_col++;
          }
          $SC_Label = (isset($this->New_label['tipo_mov'])) ? $this->New_label['tipo_mov'] : "Movimiento"; 
          if ($Cada_col == "tipo_mov" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              $this->count_span++;
              $current_cell_ref = $this->calc_cell($this->Xls_col);
              if (!NM_is_utf8($SC_Label))
              {
                  $SC_Label = sc_convert_encoding($SC_Label, "UTF-8", $_SESSION['scriptcase']['charset']);
              }
              if ($_SESSION['sc_session'][$this->Ini->sc_page]['grid_movimientos_cuentas_bancarias']['embutida'])
              { 
                  $this->arr_export['label'][$this->Xls_col]['data']     = $SC_Label;
                  $this->arr_export['label'][$this->Xls_col]['align']    = "right";
                  $this->arr_export['label'][$this->Xls_col]['autosize'] = "s";
                  $this->arr_export['label'][$this->Xls_col]['bold']     = "s";
              }
              else
              { 
                  if ($this->Use_phpspreadsheet) {
                      $this->Nm_ActiveSheet->getStyle($current_cell_ref . $this->Xls_row)->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_RIGHT);
                  }
                  else {
                      $this->Nm_ActiveSheet->getStyle($current_cell_ref . $this->Xls_row)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_RIGHT);
                  }
                  $this->Nm_ActiveSheet->setCellValue($current_cell_ref . $this->Xls_row, $SC_Label);
                  $this->Nm_ActiveSheet->getStyle($current_cell_ref . $this->Xls_row)->getFont()->setBold(true);
                  $this->Nm_ActiveSheet->getColumnDimension($current_cell_ref)->setAutoSize(true);
              }
              $this->Xls_col++;
          }
          $SC_Label = (isset($this->New_label['detalle'])) ? $this->New_label['detalle'] : "Detalle"; 
          if ($Cada_col == "detalle" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              $this->count_span++;
              $current_cell_ref = $this->calc_cell($this->Xls_col);
              if (!NM_is_utf8($SC_Label))
              {
                  $SC_Label = sc_convert_encoding($SC_Label, "UTF-8", $_SESSION['scriptcase']['charset']);
              }
              if ($_SESSION['sc_session'][$this->Ini->sc_page]['grid_movimientos_cuentas_bancarias']['embutida'])
              { 
                  $this->arr_export['label'][$this->Xls_col]['data']     = $SC_Label;
                  $this->arr_export['label'][$this->Xls_col]['align']    = "left";
                  $this->arr_export['label'][$this->Xls_col]['autosize'] = "s";
                  $this->arr_export['label'][$this->Xls_col]['bold']     = "s";
              }
              else
              { 
                  if ($this->Use_phpspreadsheet) {
                      $this->Nm_ActiveSheet->getStyle($current_cell_ref . $this->Xls_row)->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_LEFT);
                  }
                  else {
                      $this->Nm_ActiveSheet->getStyle($current_cell_ref . $this->Xls_row)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_LEFT);
                  }
                  $this->Nm_ActiveSheet->setCellValue($current_cell_ref . $this->Xls_row, $SC_Label);
                  $this->Nm_ActiveSheet->getStyle($current_cell_ref . $this->Xls_row)->getFont()->setBold(true);
                  $this->Nm_ActiveSheet->getColumnDimension($current_cell_ref)->setAutoSize(true);
              }
              $this->Xls_col++;
          }
          $SC_Label = (isset($this->New_label['cod_documento'])) ? $this->New_label['cod_documento'] : "Doc."; 
          if ($Cada_col == "cod_documento" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              $this->count_span++;
              $current_cell_ref = $this->calc_cell($this->Xls_col);
              if (!NM_is_utf8($SC_Label))
              {
                  $SC_Label = sc_convert_encoding($SC_Label, "UTF-8", $_SESSION['scriptcase']['charset']);
              }
              if ($_SESSION['sc_session'][$this->Ini->sc_page]['grid_movimientos_cuentas_bancarias']['embutida'])
              { 
                  $this->arr_export['label'][$this->Xls_col]['data']     = $SC_Label;
                  $this->arr_export['label'][$this->Xls_col]['align']    = "left";
                  $this->arr_export['label'][$this->Xls_col]['autosize'] = "s";
                  $this->arr_export['label'][$this->Xls_col]['bold']     = "s";
              }
              else
              { 
                  if ($this->Use_phpspreadsheet) {
                      $this->Nm_ActiveSheet->getStyle($current_cell_ref . $this->Xls_row)->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_LEFT);
                  }
                  else {
                      $this->Nm_ActiveSheet->getStyle($current_cell_ref . $this->Xls_row)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_LEFT);
                  }
                  $this->Nm_ActiveSheet->setCellValue($current_cell_ref . $this->Xls_row, $SC_Label);
                  $this->Nm_ActiveSheet->getStyle($current_cell_ref . $this->Xls_row)->getFont()->setBold(true);
                  $this->Nm_ActiveSheet->getColumnDimension($current_cell_ref)->setAutoSize(true);
              }
              $this->Xls_col++;
          }
          $SC_Label = (isset($this->New_label['factura_ref'])) ? $this->New_label['factura_ref'] : "Factura"; 
          if ($Cada_col == "factura_ref" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              $this->count_span++;
              $current_cell_ref = $this->calc_cell($this->Xls_col);
              if (!NM_is_utf8($SC_Label))
              {
                  $SC_Label = sc_convert_encoding($SC_Label, "UTF-8", $_SESSION['scriptcase']['charset']);
              }
              if ($_SESSION['sc_session'][$this->Ini->sc_page]['grid_movimientos_cuentas_bancarias']['embutida'])
              { 
                  $this->arr_export['label'][$this->Xls_col]['data']     = $SC_Label;
                  $this->arr_export['label'][$this->Xls_col]['align']    = "left";
                  $this->arr_export['label'][$this->Xls_col]['autosize'] = "s";
                  $this->arr_export['label'][$this->Xls_col]['bold']     = "s";
              }
              else
              { 
                  if ($this->Use_phpspreadsheet) {
                      $this->Nm_ActiveSheet->getStyle($current_cell_ref . $this->Xls_row)->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_LEFT);
                  }
                  else {
                      $this->Nm_ActiveSheet->getStyle($current_cell_ref . $this->Xls_row)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_LEFT);
                  }
                  $this->Nm_ActiveSheet->setCellValue($current_cell_ref . $this->Xls_row, $SC_Label);
                  $this->Nm_ActiveSheet->getStyle($current_cell_ref . $this->Xls_row)->getFont()->setBold(true);
                  $this->Nm_ActiveSheet->getColumnDimension($current_cell_ref)->setAutoSize(true);
              }
              $this->Xls_col++;
          }
          $SC_Label = (isset($this->New_label['entrada'])) ? $this->New_label['entrada'] : "Entrada $"; 
          if ($Cada_col == "entrada" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              $this->count_span++;
              $current_cell_ref = $this->calc_cell($this->Xls_col);
              if (!NM_is_utf8($SC_Label))
              {
                  $SC_Label = sc_convert_encoding($SC_Label, "UTF-8", $_SESSION['scriptcase']['charset']);
              }
              if ($_SESSION['sc_session'][$this->Ini->sc_page]['grid_movimientos_cuentas_bancarias']['embutida'])
              { 
                  $this->arr_export['label'][$this->Xls_col]['data']     = $SC_Label;
                  $this->arr_export['label'][$this->Xls_col]['align']    = "right";
                  $this->arr_export['label'][$this->Xls_col]['autosize'] = "s";
                  $this->arr_export['label'][$this->Xls_col]['bold']     = "s";
              }
              else
              { 
                  if ($this->Use_phpspreadsheet) {
                      $this->Nm_ActiveSheet->getStyle($current_cell_ref . $this->Xls_row)->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_RIGHT);
                  }
                  else {
                      $this->Nm_ActiveSheet->getStyle($current_cell_ref . $this->Xls_row)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_RIGHT);
                  }
                  $this->Nm_ActiveSheet->setCellValue($current_cell_ref . $this->Xls_row, $SC_Label);
                  $this->Nm_ActiveSheet->getStyle($current_cell_ref . $this->Xls_row)->getFont()->setBold(true);
                  $this->Nm_ActiveSheet->getColumnDimension($current_cell_ref)->setAutoSize(true);
              }
              $this->Xls_col++;
          }
          $SC_Label = (isset($this->New_label['salida'])) ? $this->New_label['salida'] : "Salida $"; 
          if ($Cada_col == "salida" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              $this->count_span++;
              $current_cell_ref = $this->calc_cell($this->Xls_col);
              if (!NM_is_utf8($SC_Label))
              {
                  $SC_Label = sc_convert_encoding($SC_Label, "UTF-8", $_SESSION['scriptcase']['charset']);
              }
              if ($_SESSION['sc_session'][$this->Ini->sc_page]['grid_movimientos_cuentas_bancarias']['embutida'])
              { 
                  $this->arr_export['label'][$this->Xls_col]['data']     = $SC_Label;
                  $this->arr_export['label'][$this->Xls_col]['align']    = "right";
                  $this->arr_export['label'][$this->Xls_col]['autosize'] = "s";
                  $this->arr_export['label'][$this->Xls_col]['bold']     = "s";
              }
              else
              { 
                  if ($this->Use_phpspreadsheet) {
                      $this->Nm_ActiveSheet->getStyle($current_cell_ref . $this->Xls_row)->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_RIGHT);
                  }
                  else {
                      $this->Nm_ActiveSheet->getStyle($current_cell_ref . $this->Xls_row)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_RIGHT);
                  }
                  $this->Nm_ActiveSheet->setCellValue($current_cell_ref . $this->Xls_row, $SC_Label);
                  $this->Nm_ActiveSheet->getStyle($current_cell_ref . $this->Xls_row)->getFont()->setBold(true);
                  $this->Nm_ActiveSheet->getColumnDimension($current_cell_ref)->setAutoSize(true);
              }
              $this->Xls_col++;
          }
          $SC_Label = (isset($this->New_label['acum'])) ? $this->New_label['acum'] : "Acum. $"; 
          if ($Cada_col == "acum" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              $this->count_span++;
              $current_cell_ref = $this->calc_cell($this->Xls_col);
              if (!NM_is_utf8($SC_Label))
              {
                  $SC_Label = sc_convert_encoding($SC_Label, "UTF-8", $_SESSION['scriptcase']['charset']);
              }
              if ($_SESSION['sc_session'][$this->Ini->sc_page]['grid_movimientos_cuentas_bancarias']['embutida'])
              { 
                  $this->arr_export['label'][$this->Xls_col]['data']     = $SC_Label;
                  $this->arr_export['label'][$this->Xls_col]['align']    = "right";
                  $this->arr_export['label'][$this->Xls_col]['autosize'] = "s";
                  $this->arr_export['label'][$this->Xls_col]['bold']     = "s";
              }
              else
              { 
                  if ($this->Use_phpspreadsheet) {
                      $this->Nm_ActiveSheet->getStyle($current_cell_ref . $this->Xls_row)->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_RIGHT);
                  }
                  else {
                      $this->Nm_ActiveSheet->getStyle($current_cell_ref . $this->Xls_row)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_RIGHT);
                  }
                  $this->Nm_ActiveSheet->setCellValue($current_cell_ref . $this->Xls_row, $SC_Label);
                  $this->Nm_ActiveSheet->getStyle($current_cell_ref . $this->Xls_row)->getFont()->setBold(true);
                  $this->Nm_ActiveSheet->getColumnDimension($current_cell_ref)->setAutoSize(true);
              }
              $this->Xls_col++;
          }
          $SC_Label = (isset($this->New_label['usuario'])) ? $this->New_label['usuario'] : "Usuario"; 
          if ($Cada_col == "usuario" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              $this->count_span++;
              $current_cell_ref = $this->calc_cell($this->Xls_col);
              if (!NM_is_utf8($SC_Label))
              {
                  $SC_Label = sc_convert_encoding($SC_Label, "UTF-8", $_SESSION['scriptcase']['charset']);
              }
              if ($_SESSION['sc_session'][$this->Ini->sc_page]['grid_movimientos_cuentas_bancarias']['embutida'])
              { 
                  $this->arr_export['label'][$this->Xls_col]['data']     = $SC_Label;
                  $this->arr_export['label'][$this->Xls_col]['align']    = "left";
                  $this->arr_export['label'][$this->Xls_col]['autosize'] = "s";
                  $this->arr_export['label'][$this->Xls_col]['bold']     = "s";
              }
              else
              { 
                  if ($this->Use_phpspreadsheet) {
                      $this->Nm_ActiveSheet->getStyle($current_cell_ref . $this->Xls_row)->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_LEFT);
                  }
                  else {
                      $this->Nm_ActiveSheet->getStyle($current_cell_ref . $this->Xls_row)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_LEFT);
                  }
                  $this->Nm_ActiveSheet->setCellValue($current_cell_ref . $this->Xls_row, $SC_Label);
                  $this->Nm_ActiveSheet->getStyle($current_cell_ref . $this->Xls_row)->getFont()->setBold(true);
                  $this->Nm_ActiveSheet->getColumnDimension($current_cell_ref)->setAutoSize(true);
              }
              $this->Xls_col++;
          }
          $SC_Label = (isset($this->New_label['id'])) ? $this->New_label['id'] : "Id"; 
          if ($Cada_col == "id" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              $this->count_span++;
              $current_cell_ref = $this->calc_cell($this->Xls_col);
              if (!NM_is_utf8($SC_Label))
              {
                  $SC_Label = sc_convert_encoding($SC_Label, "UTF-8", $_SESSION['scriptcase']['charset']);
              }
              if ($_SESSION['sc_session'][$this->Ini->sc_page]['grid_movimientos_cuentas_bancarias']['embutida'])
              { 
                  $this->arr_export['label'][$this->Xls_col]['data']     = $SC_Label;
                  $this->arr_export['label'][$this->Xls_col]['align']    = "right";
                  $this->arr_export['label'][$this->Xls_col]['autosize'] = "s";
                  $this->arr_export['label'][$this->Xls_col]['bold']     = "s";
              }
              else
              { 
                  if ($this->Use_phpspreadsheet) {
                      $this->Nm_ActiveSheet->getStyle($current_cell_ref . $this->Xls_row)->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_RIGHT);
                  }
                  else {
                      $this->Nm_ActiveSheet->getStyle($current_cell_ref . $this->Xls_row)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_RIGHT);
                  }
                  $this->Nm_ActiveSheet->setCellValue($current_cell_ref . $this->Xls_row, $SC_Label);
                  $this->Nm_ActiveSheet->getStyle($current_cell_ref . $this->Xls_row)->getFont()->setBold(true);
                  $this->Nm_ActiveSheet->getColumnDimension($current_cell_ref)->setAutoSize(true);
              }
              $this->Xls_col++;
          }
      } 
      $this->Xls_col = 0;
      $this->Xls_row++;
   } 
   //----- cuenta
   function NM_export_cuenta()
   {
         $current_cell_ref = $this->calc_cell($this->Xls_col);
         $this->look_cuenta = html_entity_decode($this->look_cuenta, ENT_COMPAT, $_SESSION['scriptcase']['charset']);
         $this->look_cuenta = strip_tags($this->look_cuenta);
         if (!NM_is_utf8($this->look_cuenta))
         {
             $this->look_cuenta = sc_convert_encoding($this->look_cuenta, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
         if ($this->Use_phpspreadsheet) {
             $this->Nm_ActiveSheet->getStyle($current_cell_ref . $this->Xls_row)->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_LEFT);
         }
         else {
             $this->Nm_ActiveSheet->getStyle($current_cell_ref . $this->Xls_row)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_LEFT);
         }
         if ($this->Use_phpspreadsheet) {
             $this->Nm_ActiveSheet->setCellValueExplicit($current_cell_ref . $this->Xls_row, $this->look_cuenta, \PhpOffice\PhpSpreadsheet\Cell\DataType::TYPE_STRING);
         }
         else {
             $this->Nm_ActiveSheet->setCellValueExplicit($current_cell_ref . $this->Xls_row, $this->look_cuenta, PHPExcel_Cell_DataType::TYPE_STRING);
         }
         $this->Xls_col++;
   }
   //----- fecha
   function NM_export_fecha()
   {
         $current_cell_ref = $this->calc_cell($this->Xls_col);
      if (!empty($this->fecha))
      {
         if (substr($this->fecha, 10, 1) == "-") 
         { 
             $this->fecha = substr($this->fecha, 0, 10) . " " . substr($this->fecha, 11);
         } 
         if (substr($this->fecha, 13, 1) == ".") 
         { 
            $this->fecha = substr($this->fecha, 0, 13) . ":" . substr($this->fecha, 14, 2) . ":" . substr($this->fecha, 17);
         } 
         $conteudo_x =  $this->fecha;
         nm_conv_limpa_dado($conteudo_x, "YYYY-MM-DD HH:II:SS");
         if (is_numeric($conteudo_x) && strlen($conteudo_x) > 0) 
         { 
             $this->nm_data->SetaData($this->fecha, "YYYY-MM-DD HH:II:SS  ");
             $this->fecha = $this->nm_data->FormataSaida($this->nm_data->FormatRegion("DH", "ddmmaaaa;hhiiss"));
         } 
      }
         if (!NM_is_utf8($this->fecha))
         {
             $this->fecha = sc_convert_encoding($this->fecha, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
         if ($this->Use_phpspreadsheet) {
             $this->Nm_ActiveSheet->getStyle($current_cell_ref . $this->Xls_row)->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_LEFT);
         }
         else {
             $this->Nm_ActiveSheet->getStyle($current_cell_ref . $this->Xls_row)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_LEFT);
         }
         if ($this->Use_phpspreadsheet) {
             $this->Nm_ActiveSheet->setCellValueExplicit($current_cell_ref . $this->Xls_row, $this->fecha, \PhpOffice\PhpSpreadsheet\Cell\DataType::TYPE_STRING);
         }
         else {
             $this->Nm_ActiveSheet->setCellValueExplicit($current_cell_ref . $this->Xls_row, $this->fecha, PHPExcel_Cell_DataType::TYPE_STRING);
         }
         $this->Xls_col++;
   }
   //----- tercero
   function NM_export_tercero()
   {
         $current_cell_ref = $this->calc_cell($this->Xls_col);
         $this->look_tercero = html_entity_decode($this->look_tercero, ENT_COMPAT, $_SESSION['scriptcase']['charset']);
         $this->look_tercero = strip_tags($this->look_tercero);
         if (!NM_is_utf8($this->look_tercero))
         {
             $this->look_tercero = sc_convert_encoding($this->look_tercero, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
         if ($this->Use_phpspreadsheet) {
             $this->Nm_ActiveSheet->getStyle($current_cell_ref . $this->Xls_row)->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_LEFT);
         }
         else {
             $this->Nm_ActiveSheet->getStyle($current_cell_ref . $this->Xls_row)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_LEFT);
         }
         if ($this->Use_phpspreadsheet) {
             $this->Nm_ActiveSheet->setCellValueExplicit($current_cell_ref . $this->Xls_row, $this->look_tercero, \PhpOffice\PhpSpreadsheet\Cell\DataType::TYPE_STRING);
         }
         else {
             $this->Nm_ActiveSheet->setCellValueExplicit($current_cell_ref . $this->Xls_row, $this->look_tercero, PHPExcel_Cell_DataType::TYPE_STRING);
         }
         $this->Xls_col++;
   }
   //----- identificacion
   function NM_export_identificacion()
   {
         $current_cell_ref = $this->calc_cell($this->Xls_col);
         $this->identificacion = html_entity_decode($this->identificacion, ENT_COMPAT, $_SESSION['scriptcase']['charset']);
         $this->identificacion = strip_tags($this->identificacion);
         if (!NM_is_utf8($this->identificacion))
         {
             $this->identificacion = sc_convert_encoding($this->identificacion, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
         if ($this->Use_phpspreadsheet) {
             $this->Nm_ActiveSheet->getStyle($current_cell_ref . $this->Xls_row)->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_LEFT);
         }
         else {
             $this->Nm_ActiveSheet->getStyle($current_cell_ref . $this->Xls_row)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_LEFT);
         }
         if ($this->Use_phpspreadsheet) {
             $this->Nm_ActiveSheet->setCellValueExplicit($current_cell_ref . $this->Xls_row, $this->identificacion, \PhpOffice\PhpSpreadsheet\Cell\DataType::TYPE_STRING);
         }
         else {
             $this->Nm_ActiveSheet->setCellValueExplicit($current_cell_ref . $this->Xls_row, $this->identificacion, PHPExcel_Cell_DataType::TYPE_STRING);
         }
         $this->Xls_col++;
   }
   //----- centro_costo
   function NM_export_centro_costo()
   {
         $current_cell_ref = $this->calc_cell($this->Xls_col);
         if (!NM_is_utf8($this->look_centro_costo))
         {
             $this->look_centro_costo = sc_convert_encoding($this->look_centro_costo, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
         if ($this->Use_phpspreadsheet) {
             $this->Nm_ActiveSheet->getStyle($current_cell_ref . $this->Xls_row)->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_RIGHT);
         }
         else {
             $this->Nm_ActiveSheet->getStyle($current_cell_ref . $this->Xls_row)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_RIGHT);
         }
         if (is_numeric($this->look_centro_costo))
         {
             $this->Nm_ActiveSheet->getStyle($current_cell_ref . $this->Xls_row)->getNumberFormat()->setFormatCode('#,##0');
         }
         $this->Nm_ActiveSheet->setCellValue($current_cell_ref . $this->Xls_row, $this->look_centro_costo);
         $this->Xls_col++;
   }
   //----- medio
   function NM_export_medio()
   {
         $current_cell_ref = $this->calc_cell($this->Xls_col);
         $this->look_medio = html_entity_decode($this->look_medio, ENT_COMPAT, $_SESSION['scriptcase']['charset']);
         $this->look_medio = strip_tags($this->look_medio);
         if (!NM_is_utf8($this->look_medio))
         {
             $this->look_medio = sc_convert_encoding($this->look_medio, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
         if ($this->Use_phpspreadsheet) {
             $this->Nm_ActiveSheet->getStyle($current_cell_ref . $this->Xls_row)->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_LEFT);
         }
         else {
             $this->Nm_ActiveSheet->getStyle($current_cell_ref . $this->Xls_row)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_LEFT);
         }
         if ($this->Use_phpspreadsheet) {
             $this->Nm_ActiveSheet->setCellValueExplicit($current_cell_ref . $this->Xls_row, $this->look_medio, \PhpOffice\PhpSpreadsheet\Cell\DataType::TYPE_STRING);
         }
         else {
             $this->Nm_ActiveSheet->setCellValueExplicit($current_cell_ref . $this->Xls_row, $this->look_medio, PHPExcel_Cell_DataType::TYPE_STRING);
         }
         $this->Xls_col++;
   }
   //----- tipo_mov
   function NM_export_tipo_mov()
   {
         $current_cell_ref = $this->calc_cell($this->Xls_col);
         if (!NM_is_utf8($this->look_tipo_mov))
         {
             $this->look_tipo_mov = sc_convert_encoding($this->look_tipo_mov, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
         if ($this->Use_phpspreadsheet) {
             $this->Nm_ActiveSheet->getStyle($current_cell_ref . $this->Xls_row)->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_RIGHT);
         }
         else {
             $this->Nm_ActiveSheet->getStyle($current_cell_ref . $this->Xls_row)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_RIGHT);
         }
         if (is_numeric($this->look_tipo_mov))
         {
             $this->Nm_ActiveSheet->getStyle($current_cell_ref . $this->Xls_row)->getNumberFormat()->setFormatCode('#,##0');
         }
         $this->Nm_ActiveSheet->setCellValue($current_cell_ref . $this->Xls_row, $this->look_tipo_mov);
         $this->Xls_col++;
   }
   //----- detalle
   function NM_export_detalle()
   {
         $current_cell_ref = $this->calc_cell($this->Xls_col);
         $this->detalle = html_entity_decode($this->detalle, ENT_COMPAT, $_SESSION['scriptcase']['charset']);
         $this->detalle = strip_tags($this->detalle);
         if (!NM_is_utf8($this->detalle))
         {
             $this->detalle = sc_convert_encoding($this->detalle, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
         if ($this->Use_phpspreadsheet) {
             $this->Nm_ActiveSheet->getStyle($current_cell_ref . $this->Xls_row)->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_LEFT);
         }
         else {
             $this->Nm_ActiveSheet->getStyle($current_cell_ref . $this->Xls_row)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_LEFT);
         }
         if ($this->Use_phpspreadsheet) {
             $this->Nm_ActiveSheet->setCellValueExplicit($current_cell_ref . $this->Xls_row, $this->detalle, \PhpOffice\PhpSpreadsheet\Cell\DataType::TYPE_STRING);
         }
         else {
             $this->Nm_ActiveSheet->setCellValueExplicit($current_cell_ref . $this->Xls_row, $this->detalle, PHPExcel_Cell_DataType::TYPE_STRING);
         }
         $this->Xls_col++;
   }
   //----- cod_documento
   function NM_export_cod_documento()
   {
         $current_cell_ref = $this->calc_cell($this->Xls_col);
         $this->cod_documento = html_entity_decode($this->cod_documento, ENT_COMPAT, $_SESSION['scriptcase']['charset']);
         $this->cod_documento = strip_tags($this->cod_documento);
         if (!NM_is_utf8($this->cod_documento))
         {
             $this->cod_documento = sc_convert_encoding($this->cod_documento, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
         if ($this->Use_phpspreadsheet) {
             $this->Nm_ActiveSheet->getStyle($current_cell_ref . $this->Xls_row)->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_LEFT);
         }
         else {
             $this->Nm_ActiveSheet->getStyle($current_cell_ref . $this->Xls_row)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_LEFT);
         }
         if ($this->Use_phpspreadsheet) {
             $this->Nm_ActiveSheet->setCellValueExplicit($current_cell_ref . $this->Xls_row, $this->cod_documento, \PhpOffice\PhpSpreadsheet\Cell\DataType::TYPE_STRING);
         }
         else {
             $this->Nm_ActiveSheet->setCellValueExplicit($current_cell_ref . $this->Xls_row, $this->cod_documento, PHPExcel_Cell_DataType::TYPE_STRING);
         }
         $this->Xls_col++;
   }
   //----- factura_ref
   function NM_export_factura_ref()
   {
         $current_cell_ref = $this->calc_cell($this->Xls_col);
         $this->factura_ref = html_entity_decode($this->factura_ref, ENT_COMPAT, $_SESSION['scriptcase']['charset']);
         $this->factura_ref = strip_tags($this->factura_ref);
         if (!NM_is_utf8($this->factura_ref))
         {
             $this->factura_ref = sc_convert_encoding($this->factura_ref, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
         if ($this->Use_phpspreadsheet) {
             $this->Nm_ActiveSheet->getStyle($current_cell_ref . $this->Xls_row)->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_LEFT);
         }
         else {
             $this->Nm_ActiveSheet->getStyle($current_cell_ref . $this->Xls_row)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_LEFT);
         }
         if ($this->Use_phpspreadsheet) {
             $this->Nm_ActiveSheet->setCellValueExplicit($current_cell_ref . $this->Xls_row, $this->factura_ref, \PhpOffice\PhpSpreadsheet\Cell\DataType::TYPE_STRING);
         }
         else {
             $this->Nm_ActiveSheet->setCellValueExplicit($current_cell_ref . $this->Xls_row, $this->factura_ref, PHPExcel_Cell_DataType::TYPE_STRING);
         }
         $this->Xls_col++;
   }
   //----- entrada
   function NM_export_entrada()
   {
         $current_cell_ref = $this->calc_cell($this->Xls_col);
         if (!NM_is_utf8($this->entrada))
         {
             $this->entrada = sc_convert_encoding($this->entrada, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
         if ($this->Use_phpspreadsheet) {
             $this->Nm_ActiveSheet->getStyle($current_cell_ref . $this->Xls_row)->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_RIGHT);
         }
         else {
             $this->Nm_ActiveSheet->getStyle($current_cell_ref . $this->Xls_row)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_RIGHT);
         }
         if (is_numeric($this->entrada))
         {
             $this->Nm_ActiveSheet->getStyle($current_cell_ref . $this->Xls_row)->getNumberFormat()->setFormatCode('#,##0.00');
         }
         $this->Nm_ActiveSheet->setCellValue($current_cell_ref . $this->Xls_row, $this->entrada);
         $this->Xls_col++;
   }
   //----- salida
   function NM_export_salida()
   {
         $current_cell_ref = $this->calc_cell($this->Xls_col);
         if (!NM_is_utf8($this->salida))
         {
             $this->salida = sc_convert_encoding($this->salida, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
         if ($this->Use_phpspreadsheet) {
             $this->Nm_ActiveSheet->getStyle($current_cell_ref . $this->Xls_row)->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_RIGHT);
         }
         else {
             $this->Nm_ActiveSheet->getStyle($current_cell_ref . $this->Xls_row)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_RIGHT);
         }
         if (is_numeric($this->salida))
         {
             $this->Nm_ActiveSheet->getStyle($current_cell_ref . $this->Xls_row)->getNumberFormat()->setFormatCode('#,##0.00');
         }
         $this->Nm_ActiveSheet->setCellValue($current_cell_ref . $this->Xls_row, $this->salida);
         $this->Xls_col++;
   }
   //----- acum
   function NM_export_acum()
   {
         $acum_save = $this->acum;
         $current_cell_ref = $this->calc_cell($this->Xls_col);
         if (!NM_is_utf8($this->acum))
         {
             $this->acum = sc_convert_encoding($this->acum, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
         if ($this->Use_phpspreadsheet) {
             $this->Nm_ActiveSheet->getStyle($current_cell_ref . $this->Xls_row)->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_RIGHT);
         }
         else {
             $this->Nm_ActiveSheet->getStyle($current_cell_ref . $this->Xls_row)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_RIGHT);
         }
         if (is_numeric($this->acum))
         {
             $this->Nm_ActiveSheet->getStyle($current_cell_ref . $this->Xls_row)->getNumberFormat()->setFormatCode('#,##0.00');
         }
         $this->Nm_ActiveSheet->setCellValue($current_cell_ref . $this->Xls_row, $this->acum);
         $this->Xls_col++;
         $this->acum = $acum_save;
   }
   //----- usuario
   function NM_export_usuario()
   {
         $current_cell_ref = $this->calc_cell($this->Xls_col);
         $this->usuario = html_entity_decode($this->usuario, ENT_COMPAT, $_SESSION['scriptcase']['charset']);
         $this->usuario = strip_tags($this->usuario);
         if (!NM_is_utf8($this->usuario))
         {
             $this->usuario = sc_convert_encoding($this->usuario, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
         if ($this->Use_phpspreadsheet) {
             $this->Nm_ActiveSheet->getStyle($current_cell_ref . $this->Xls_row)->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_LEFT);
         }
         else {
             $this->Nm_ActiveSheet->getStyle($current_cell_ref . $this->Xls_row)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_LEFT);
         }
         if ($this->Use_phpspreadsheet) {
             $this->Nm_ActiveSheet->setCellValueExplicit($current_cell_ref . $this->Xls_row, $this->usuario, \PhpOffice\PhpSpreadsheet\Cell\DataType::TYPE_STRING);
         }
         else {
             $this->Nm_ActiveSheet->setCellValueExplicit($current_cell_ref . $this->Xls_row, $this->usuario, PHPExcel_Cell_DataType::TYPE_STRING);
         }
         $this->Xls_col++;
   }
   //----- id
   function NM_export_id()
   {
         $current_cell_ref = $this->calc_cell($this->Xls_col);
         if (!NM_is_utf8($this->id))
         {
             $this->id = sc_convert_encoding($this->id, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
         if ($this->Use_phpspreadsheet) {
             $this->Nm_ActiveSheet->getStyle($current_cell_ref . $this->Xls_row)->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_RIGHT);
         }
         else {
             $this->Nm_ActiveSheet->getStyle($current_cell_ref . $this->Xls_row)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_RIGHT);
         }
         if (is_numeric($this->id))
         {
             $this->Nm_ActiveSheet->getStyle($current_cell_ref . $this->Xls_row)->getNumberFormat()->setFormatCode('#,##0');
         }
         $this->Nm_ActiveSheet->setCellValue($current_cell_ref . $this->Xls_row, $this->id);
         $this->Xls_col++;
   }
   //----- cuenta
   function NM_sub_cons_cuenta()
   {
         $this->look_cuenta = html_entity_decode($this->look_cuenta, ENT_COMPAT, $_SESSION['scriptcase']['charset']);
         $this->look_cuenta = strip_tags($this->look_cuenta);
         if (!NM_is_utf8($this->look_cuenta))
         {
             $this->look_cuenta = sc_convert_encoding($this->look_cuenta, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
         $this->arr_export['lines'][$this->Xls_row][$this->Xls_col]['data']   = $this->look_cuenta;
         $this->arr_export['lines'][$this->Xls_row][$this->Xls_col]['align']  = "left";
         $this->arr_export['lines'][$this->Xls_row][$this->Xls_col]['type']   = "char";
         $this->arr_export['lines'][$this->Xls_row][$this->Xls_col]['format'] = "";
         $this->Xls_col++;
   }
   //----- fecha
   function NM_sub_cons_fecha()
   {
      if (!empty($this->fecha))
      {
         if (substr($this->fecha, 10, 1) == "-") 
         { 
             $this->fecha = substr($this->fecha, 0, 10) . " " . substr($this->fecha, 11);
         } 
         if (substr($this->fecha, 13, 1) == ".") 
         { 
            $this->fecha = substr($this->fecha, 0, 13) . ":" . substr($this->fecha, 14, 2) . ":" . substr($this->fecha, 17);
         } 
         $conteudo_x =  $this->fecha;
         nm_conv_limpa_dado($conteudo_x, "YYYY-MM-DD HH:II:SS");
         if (is_numeric($conteudo_x) && strlen($conteudo_x) > 0) 
         { 
             $this->nm_data->SetaData($this->fecha, "YYYY-MM-DD HH:II:SS  ");
             $this->fecha = $this->nm_data->FormataSaida($this->nm_data->FormatRegion("DH", "ddmmaaaa;hhiiss"));
         } 
      }
         if (!NM_is_utf8($this->fecha))
         {
             $this->fecha = sc_convert_encoding($this->fecha, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
         $this->arr_export['lines'][$this->Xls_row][$this->Xls_col]['data']   = $this->fecha;
         $this->arr_export['lines'][$this->Xls_row][$this->Xls_col]['align']  = "left";
         $this->arr_export['lines'][$this->Xls_row][$this->Xls_col]['type']   = "char";
         $this->arr_export['lines'][$this->Xls_row][$this->Xls_col]['format'] = "";
         $this->Xls_col++;
   }
   //----- tercero
   function NM_sub_cons_tercero()
   {
         $this->look_tercero = html_entity_decode($this->look_tercero, ENT_COMPAT, $_SESSION['scriptcase']['charset']);
         $this->look_tercero = strip_tags($this->look_tercero);
         if (!NM_is_utf8($this->look_tercero))
         {
             $this->look_tercero = sc_convert_encoding($this->look_tercero, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
         $this->arr_export['lines'][$this->Xls_row][$this->Xls_col]['data']   = $this->look_tercero;
         $this->arr_export['lines'][$this->Xls_row][$this->Xls_col]['align']  = "left";
         $this->arr_export['lines'][$this->Xls_row][$this->Xls_col]['type']   = "char";
         $this->arr_export['lines'][$this->Xls_row][$this->Xls_col]['format'] = "";
         $this->Xls_col++;
   }
   //----- identificacion
   function NM_sub_cons_identificacion()
   {
         $this->identificacion = html_entity_decode($this->identificacion, ENT_COMPAT, $_SESSION['scriptcase']['charset']);
         $this->identificacion = strip_tags($this->identificacion);
         if (!NM_is_utf8($this->identificacion))
         {
             $this->identificacion = sc_convert_encoding($this->identificacion, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
         $this->arr_export['lines'][$this->Xls_row][$this->Xls_col]['data']   = $this->identificacion;
         $this->arr_export['lines'][$this->Xls_row][$this->Xls_col]['align']  = "left";
         $this->arr_export['lines'][$this->Xls_row][$this->Xls_col]['type']   = "char";
         $this->arr_export['lines'][$this->Xls_row][$this->Xls_col]['format'] = "";
         $this->Xls_col++;
   }
   //----- centro_costo
   function NM_sub_cons_centro_costo()
   {
         if (!NM_is_utf8($this->look_centro_costo))
         {
             $this->look_centro_costo = sc_convert_encoding($this->look_centro_costo, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
         $this->arr_export['lines'][$this->Xls_row][$this->Xls_col]['data']   = $this->look_centro_costo;
         $this->arr_export['lines'][$this->Xls_row][$this->Xls_col]['align']  = "right";
         $this->arr_export['lines'][$this->Xls_row][$this->Xls_col]['type']   = "num";
         $this->arr_export['lines'][$this->Xls_row][$this->Xls_col]['format'] = "#,##0";
         $this->Xls_col++;
   }
   //----- medio
   function NM_sub_cons_medio()
   {
         $this->look_medio = html_entity_decode($this->look_medio, ENT_COMPAT, $_SESSION['scriptcase']['charset']);
         $this->look_medio = strip_tags($this->look_medio);
         if (!NM_is_utf8($this->look_medio))
         {
             $this->look_medio = sc_convert_encoding($this->look_medio, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
         $this->arr_export['lines'][$this->Xls_row][$this->Xls_col]['data']   = $this->look_medio;
         $this->arr_export['lines'][$this->Xls_row][$this->Xls_col]['align']  = "left";
         $this->arr_export['lines'][$this->Xls_row][$this->Xls_col]['type']   = "char";
         $this->arr_export['lines'][$this->Xls_row][$this->Xls_col]['format'] = "";
         $this->Xls_col++;
   }
   //----- tipo_mov
   function NM_sub_cons_tipo_mov()
   {
         if (!NM_is_utf8($this->look_tipo_mov))
         {
             $this->look_tipo_mov = sc_convert_encoding($this->look_tipo_mov, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
         $this->arr_export['lines'][$this->Xls_row][$this->Xls_col]['data']   = $this->look_tipo_mov;
         $this->arr_export['lines'][$this->Xls_row][$this->Xls_col]['align']  = "right";
         $this->arr_export['lines'][$this->Xls_row][$this->Xls_col]['type']   = "num";
         $this->arr_export['lines'][$this->Xls_row][$this->Xls_col]['format'] = "#,##0";
         $this->Xls_col++;
   }
   //----- detalle
   function NM_sub_cons_detalle()
   {
         $this->detalle = html_entity_decode($this->detalle, ENT_COMPAT, $_SESSION['scriptcase']['charset']);
         $this->detalle = strip_tags($this->detalle);
         if (!NM_is_utf8($this->detalle))
         {
             $this->detalle = sc_convert_encoding($this->detalle, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
         $this->arr_export['lines'][$this->Xls_row][$this->Xls_col]['data']   = $this->detalle;
         $this->arr_export['lines'][$this->Xls_row][$this->Xls_col]['align']  = "left";
         $this->arr_export['lines'][$this->Xls_row][$this->Xls_col]['type']   = "char";
         $this->arr_export['lines'][$this->Xls_row][$this->Xls_col]['format'] = "";
         $this->Xls_col++;
   }
   //----- cod_documento
   function NM_sub_cons_cod_documento()
   {
         $this->cod_documento = html_entity_decode($this->cod_documento, ENT_COMPAT, $_SESSION['scriptcase']['charset']);
         $this->cod_documento = strip_tags($this->cod_documento);
         if (!NM_is_utf8($this->cod_documento))
         {
             $this->cod_documento = sc_convert_encoding($this->cod_documento, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
         $this->arr_export['lines'][$this->Xls_row][$this->Xls_col]['data']   = $this->cod_documento;
         $this->arr_export['lines'][$this->Xls_row][$this->Xls_col]['align']  = "left";
         $this->arr_export['lines'][$this->Xls_row][$this->Xls_col]['type']   = "char";
         $this->arr_export['lines'][$this->Xls_row][$this->Xls_col]['format'] = "";
         $this->Xls_col++;
   }
   //----- factura_ref
   function NM_sub_cons_factura_ref()
   {
         $this->factura_ref = html_entity_decode($this->factura_ref, ENT_COMPAT, $_SESSION['scriptcase']['charset']);
         $this->factura_ref = strip_tags($this->factura_ref);
         if (!NM_is_utf8($this->factura_ref))
         {
             $this->factura_ref = sc_convert_encoding($this->factura_ref, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
         $this->arr_export['lines'][$this->Xls_row][$this->Xls_col]['data']   = $this->factura_ref;
         $this->arr_export['lines'][$this->Xls_row][$this->Xls_col]['align']  = "left";
         $this->arr_export['lines'][$this->Xls_row][$this->Xls_col]['type']   = "char";
         $this->arr_export['lines'][$this->Xls_row][$this->Xls_col]['format'] = "";
         $this->Xls_col++;
   }
   //----- entrada
   function NM_sub_cons_entrada()
   {
         if (!NM_is_utf8($this->entrada))
         {
             $this->entrada = sc_convert_encoding($this->entrada, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
         $this->arr_export['lines'][$this->Xls_row][$this->Xls_col]['data']   = $this->entrada;
         $this->arr_export['lines'][$this->Xls_row][$this->Xls_col]['align']  = "right";
         $this->arr_export['lines'][$this->Xls_row][$this->Xls_col]['type']   = "num";
         $this->arr_export['lines'][$this->Xls_row][$this->Xls_col]['format'] = "#,##0.00";
         $this->Xls_col++;
   }
   //----- salida
   function NM_sub_cons_salida()
   {
         if (!NM_is_utf8($this->salida))
         {
             $this->salida = sc_convert_encoding($this->salida, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
         $this->arr_export['lines'][$this->Xls_row][$this->Xls_col]['data']   = $this->salida;
         $this->arr_export['lines'][$this->Xls_row][$this->Xls_col]['align']  = "right";
         $this->arr_export['lines'][$this->Xls_row][$this->Xls_col]['type']   = "num";
         $this->arr_export['lines'][$this->Xls_row][$this->Xls_col]['format'] = "#,##0.00";
         $this->Xls_col++;
   }
   //----- acum
   function NM_sub_cons_acum()
   {
         $acum_save = $this->acum;
         if (!NM_is_utf8($this->acum))
         {
             $this->acum = sc_convert_encoding($this->acum, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
         $this->arr_export['lines'][$this->Xls_row][$this->Xls_col]['data']   = $this->acum;
         $this->arr_export['lines'][$this->Xls_row][$this->Xls_col]['align']  = "right";
         $this->arr_export['lines'][$this->Xls_row][$this->Xls_col]['type']   = "num";
         $this->arr_export['lines'][$this->Xls_row][$this->Xls_col]['format'] = "#,##0.00";
         $this->Xls_col++;
         $this->acum = $acum_save;
   }
   //----- usuario
   function NM_sub_cons_usuario()
   {
         $this->usuario = html_entity_decode($this->usuario, ENT_COMPAT, $_SESSION['scriptcase']['charset']);
         $this->usuario = strip_tags($this->usuario);
         if (!NM_is_utf8($this->usuario))
         {
             $this->usuario = sc_convert_encoding($this->usuario, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
         $this->arr_export['lines'][$this->Xls_row][$this->Xls_col]['data']   = $this->usuario;
         $this->arr_export['lines'][$this->Xls_row][$this->Xls_col]['align']  = "left";
         $this->arr_export['lines'][$this->Xls_row][$this->Xls_col]['type']   = "char";
         $this->arr_export['lines'][$this->Xls_row][$this->Xls_col]['format'] = "";
         $this->Xls_col++;
   }
   //----- id
   function NM_sub_cons_id()
   {
         if (!NM_is_utf8($this->id))
         {
             $this->id = sc_convert_encoding($this->id, "UTF-8", $_SESSION['scriptcase']['charset']);
         }
         $this->arr_export['lines'][$this->Xls_row][$this->Xls_col]['data']   = $this->id;
         $this->arr_export['lines'][$this->Xls_row][$this->Xls_col]['align']  = "right";
         $this->arr_export['lines'][$this->Xls_row][$this->Xls_col]['type']   = "num";
         $this->arr_export['lines'][$this->Xls_row][$this->Xls_col]['format'] = "#,##0";
         $this->Xls_col++;
   }
   function xls_sub_cons_copy_label($row)
   {
       if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['grid_movimientos_cuentas_bancarias']['nolabel']) || $_SESSION['sc_session'][$this->Ini->sc_page]['grid_movimientos_cuentas_bancarias']['nolabel'])
       {
           foreach ($this->arr_export['label'] as $col => $dados)
           {
               $this->arr_export['lines'][$row][$col] = $dados;
           }
       }
   }
 function quebra_cuenta_cuenta($cuenta) 
 {
   global $tot_cuenta;
   $this->sc_proc_quebra_cuenta = true; 
   $conteudo = $cuenta;
   $this->Lookup->lookup_cuenta_cuenta($conteudo , $this->cuenta, $_SESSION['sal'], $_SESSION['actu']) ; 
   $tot_cuenta[0] = $cuenta;
   $tot_cuenta[1] = $_SESSION['sc_session'][$this->Ini->sc_page]['grid_movimientos_cuentas_bancarias']['arr_total']['cuenta'][$cuenta][0];
   $tot_cuenta[2] = $_SESSION['sc_session'][$this->Ini->sc_page]['grid_movimientos_cuentas_bancarias']['arr_total']['cuenta'][$cuenta][1];
   $tot_cuenta[3] = $_SESSION['sc_session'][$this->Ini->sc_page]['grid_movimientos_cuentas_bancarias']['arr_total']['cuenta'][$cuenta][2];
   $conteudo = $tot_cuenta[0] ;  
   $this->count_cuenta = $tot_cuenta[1];
   $this->sum_cuenta_entrada = $tot_cuenta[2];
   $this->sum_cuenta_salida = $tot_cuenta[3];
   $this->campos_quebra_cuenta = array(); 
   $conteudo = sc_strip_script($this->cuenta); 
   $this->Lookup->lookup_cuenta_cuenta($conteudo , $this->cuenta, $_SESSION['sal'], $_SESSION['actu']) ; 
   $this->campos_quebra_cuenta[0]['cmp'] = $conteudo; 
   $this->sc_proc_quebra_cuenta = false; 
 } 
   function quebra_cuenta_cuenta_top()
   {
       if ($this->groupby_show != "S") {
           return;
       }
       $lim_col  = 1;
       $temp_cmp = "";
       $cont_col = 0;
       foreach ($this->campos_quebra_cuenta as $cada_campo) {
           if ($cont_col == $lim_col) {
               $temp_cmp = html_entity_decode($temp_cmp, ENT_COMPAT, $_SESSION['scriptcase']['charset']);
               $temp_cmp = strip_tags($temp_cmp);
               if (!NM_is_utf8($temp_cmp)) {
                   $temp_cmp = sc_convert_encoding($temp_cmp, "UTF-8", $_SESSION['scriptcase']['charset']);
               }
               if ($_SESSION['sc_session'][$this->Ini->sc_page]['grid_movimientos_cuentas_bancarias']['embutida']) {
                   $this->arr_export['lines'][$this->Xls_row][$this->Xls_col]['data']       = $temp_cmp;
                   $this->arr_export['lines'][$this->Xls_row][$this->Xls_col]['align']      = "left";
                   $this->arr_export['lines'][$this->Xls_row][$this->Xls_col]['type']       = "char";
                   $this->arr_export['lines'][$this->Xls_row][$this->Xls_col]['format']     = "";
                   $this->arr_export['lines'][$this->Xls_row][$this->Xls_col]['bold']       = "";
                   $this->arr_export['lines'][$this->Xls_row][$this->Xls_col]['col_span_f'] = $this->Xls_tot_col;
               }
               else {
                   $current_cell_ref = $this->calc_cell($this->Xls_col);
                   if ($this->Use_phpspreadsheet) {
                       $this->Nm_ActiveSheet->getStyle($current_cell_ref . $this->Xls_row)->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_LEFT);
                   }
                   else {
                       $this->Nm_ActiveSheet->getStyle($current_cell_ref . $this->Xls_row)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_LEFT);
                   }
                   $this->Nm_ActiveSheet->setCellValue($current_cell_ref . $this->Xls_row, $temp_cmp);
                   $this->Nm_ActiveSheet->getStyle($current_cell_ref . $this->Xls_row)->getFont()->setBold(true);
               }
               $temp_cmp = "";
               $cont_col = 0;
               $this->Xls_row++;
           }
           $temp_cmp .= "" . $cada_campo['cmp'] . "  ";
           $cont_col++;
       }
       if (!empty($temp_cmp)) {
           $temp_cmp = html_entity_decode($temp_cmp, ENT_COMPAT, $_SESSION['scriptcase']['charset']);
           $temp_cmp = strip_tags($temp_cmp);
           if (!NM_is_utf8($temp_cmp)) {
               $temp_cmp = sc_convert_encoding($temp_cmp, "UTF-8", $_SESSION['scriptcase']['charset']);
           }
           if ($_SESSION['sc_session'][$this->Ini->sc_page]['grid_movimientos_cuentas_bancarias']['embutida']) {
               $this->arr_export['lines'][$this->Xls_row][$this->Xls_col]['data']       = $temp_cmp;
               $this->arr_export['lines'][$this->Xls_row][$this->Xls_col]['align']      = "left";
               $this->arr_export['lines'][$this->Xls_row][$this->Xls_col]['type']       = "char";
               $this->arr_export['lines'][$this->Xls_row][$this->Xls_col]['format']     = "";
               $this->arr_export['lines'][$this->Xls_row][$this->Xls_col]['bold']       = "";
               $this->arr_export['lines'][$this->Xls_row][$this->Xls_col]['col_span_f'] = $this->Xls_tot_col;
           }
           else {
               $current_cell_ref = $this->calc_cell($this->Xls_col);
               if ($this->Use_phpspreadsheet) {
                   $this->Nm_ActiveSheet->getStyle($current_cell_ref . $this->Xls_row)->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_LEFT);
               }
               else {
                   $this->Nm_ActiveSheet->getStyle($current_cell_ref . $this->Xls_row)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_LEFT);
               }
               $this->Nm_ActiveSheet->setCellValue($current_cell_ref . $this->Xls_row, $temp_cmp);
               $this->Nm_ActiveSheet->getStyle($current_cell_ref . $this->Xls_row)->getFont()->setBold(true);
           }
       }
   }
   function quebra_cuenta_cuenta_bot()
   {
       if ($this->groupby_show != "S") {
           return;
       }
       $prim_cmp = true;
       $mens_tot_base = "";
       $mens_tot = "";
       foreach ($_SESSION['sc_session'][$this->Ini->sc_page]['grid_movimientos_cuentas_bancarias']['field_order'] as $Cada_cmp)
       {
           if ($Cada_cmp == "entrada" && (!isset($this->NM_cmp_hidden['entrada']) || $this->NM_cmp_hidden['entrada'] != "off"))
           {
               $Format_Num = "#,##0.00";
               $Cmp_Tot    = $this->sum_cuenta_entrada;
               $prim_cmp = false;
               if (!NM_is_utf8($Cmp_Tot)) {
                   $Cmp_Tot = sc_convert_encoding($Cmp_Tot, "UTF-8", $_SESSION['scriptcase']['charset']);
               }
               if ($_SESSION['sc_session'][$this->Ini->sc_page]['grid_movimientos_cuentas_bancarias']['embutida']) {
                   $this->arr_export['lines'][$this->Xls_row][$this->Xls_col]['data']   = $Cmp_Tot;
                   $this->arr_export['lines'][$this->Xls_row][$this->Xls_col]['align']  = "right";
                   if (is_numeric($Cmp_Tot)) {
                       $this->arr_export['lines'][$this->Xls_row][$this->Xls_col]['type']   = "num";
                       $this->arr_export['lines'][$this->Xls_row][$this->Xls_col]['format'] = $Format_Num;
                   }
                   else {
                       $this->arr_export['lines'][$this->Xls_row][$this->Xls_col]['type']   = "char";
                       $this->arr_export['lines'][$this->Xls_row][$this->Xls_col]['format'] = "";
                   }
                   $this->arr_export['lines'][$this->Xls_row][$this->Xls_col]['bold']   = "";
               }
               else {
                   $current_cell_ref = $this->calc_cell($this->Xls_col);
                   if ($this->Use_phpspreadsheet) {
                       $this->Nm_ActiveSheet->getStyle($current_cell_ref . $this->Xls_row)->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_RIGHT);
                   }
                   else {
                       $this->Nm_ActiveSheet->getStyle($current_cell_ref . $this->Xls_row)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_RIGHT);
                   }
                   if (is_numeric($Cmp_Tot)) {
                       $this->Nm_ActiveSheet->getStyle($current_cell_ref . $this->Xls_row)->getNumberFormat()->setFormatCode($Format_Num);
                   }
                   $this->Nm_ActiveSheet->setCellValue($current_cell_ref . $this->Xls_row, $Cmp_Tot);
                   $this->Nm_ActiveSheet->getStyle($current_cell_ref . $this->Xls_row)->getFont()->setBold(true);
               }
               $this->Xls_col++;
           }
           elseif (!isset($this->NM_cmp_hidden[$Cada_cmp]) || $this->NM_cmp_hidden[$Cada_cmp] != "off")
           {
               if ($prim_cmp)
               {
                   $mens_tot = html_entity_decode($mens_tot, ENT_COMPAT, $_SESSION['scriptcase']['charset']);
                   $mens_tot = strip_tags($mens_tot);
                   if (!NM_is_utf8($mens_tot)) {
                       $mens_tot = sc_convert_encoding($mens_tot, "UTF-8", $_SESSION['scriptcase']['charset']);
                   }
                   if ($_SESSION['sc_session'][$this->Ini->sc_page]['grid_movimientos_cuentas_bancarias']['embutida']) {
                       $this->arr_export['lines'][$this->Xls_row][$this->Xls_col]['data']   = $mens_tot;
                       $this->arr_export['lines'][$this->Xls_row][$this->Xls_col]['align']  = "left";
                       $this->arr_export['lines'][$this->Xls_row][$this->Xls_col]['type']   = "char";
                       $this->arr_export['lines'][$this->Xls_row][$this->Xls_col]['format'] = "";
                       $this->arr_export['lines'][$this->Xls_row][$this->Xls_col]['bold']   = "";
                   }
                   else {
                       $current_cell_ref = $this->calc_cell($this->Xls_col);
                       if ($this->Use_phpspreadsheet) {
                           $this->Nm_ActiveSheet->getStyle($current_cell_ref . $this->Xls_row)->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_LEFT);
                       }
                       else {
                           $this->Nm_ActiveSheet->getStyle($current_cell_ref . $this->Xls_row)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_LEFT);
                       }
                       $this->Nm_ActiveSheet->setCellValue($current_cell_ref . $this->Xls_row, $mens_tot);
                       $this->Nm_ActiveSheet->getStyle($current_cell_ref . $this->Xls_row)->getFont()->setBold(true);
                   }
               }
               elseif ($_SESSION['sc_session'][$this->Ini->sc_page]['grid_movimientos_cuentas_bancarias']['embutida']) {
                       $this->arr_export['lines'][$this->Xls_row][$this->Xls_col]['data']   = "";
                       $this->arr_export['lines'][$this->Xls_row][$this->Xls_col]['align']  = "left";
                       $this->arr_export['lines'][$this->Xls_row][$this->Xls_col]['type']   = "char";
                       $this->arr_export['lines'][$this->Xls_row][$this->Xls_col]['format'] = "";
               }
               $this->Xls_col++;
               $prim_cmp = false;
           }
       }
   }
   function quebra_geral_cuenta_bot()
   {
       if ($this->groupby_show != "S") {
           return;
       }
       $prim_cmp = true;
       $mens_tot = $_SESSION['sc_session'][$this->Ini->sc_page]['grid_movimientos_cuentas_bancarias']['tot_geral'][0];
       foreach ($_SESSION['sc_session'][$this->Ini->sc_page]['grid_movimientos_cuentas_bancarias']['field_order'] as $Cada_cmp)
       {
           if ($Cada_cmp == "entrada" && (!isset($this->NM_cmp_hidden['entrada']) || $this->NM_cmp_hidden['entrada'] != "off"))
           {
               $Format_Num = "#,##0.00";
               $Vl_Tot     = $_SESSION['sc_session'][$this->Ini->sc_page]['grid_movimientos_cuentas_bancarias']['tot_geral'][2];
               $prim_cmp = false;
               if (!NM_is_utf8($Vl_Tot)) {
                   $Vl_Tot = sc_convert_encoding($Vl_Tot, "UTF-8", $_SESSION['scriptcase']['charset']);
               }
               if ($_SESSION['sc_session'][$this->Ini->sc_page]['grid_movimientos_cuentas_bancarias']['embutida']) {
                   $this->arr_export['lines'][$this->Xls_row][$this->Xls_col]['data']   = $Vl_Tot;
                   $this->arr_export['lines'][$this->Xls_row][$this->Xls_col]['align']  = "right";
                   if (is_numeric($Vl_Tot)) {
                       $this->arr_export['lines'][$this->Xls_row][$this->Xls_col]['type']   = "num";
                       $this->arr_export['lines'][$this->Xls_row][$this->Xls_col]['format'] = $Format_Num;
                   }
                   else {
                       $this->arr_export['lines'][$this->Xls_row][$this->Xls_col]['type']   = "char";
                       $this->arr_export['lines'][$this->Xls_row][$this->Xls_col]['format'] = "";
                   }
                   $this->arr_export['lines'][$this->Xls_row][$this->Xls_col]['bold']   = "";
               }
               else {
                   $current_cell_ref = $this->calc_cell($this->Xls_col);
                   if ($this->Use_phpspreadsheet) {
                       $this->Nm_ActiveSheet->getStyle($current_cell_ref . $this->Xls_row)->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_RIGHT);
                   }
                   else {
                       $this->Nm_ActiveSheet->getStyle($current_cell_ref . $this->Xls_row)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_RIGHT);
                   }
                   if (is_numeric($Vl_Tot)) {
                       $this->Nm_ActiveSheet->getStyle($current_cell_ref . $this->Xls_row)->getNumberFormat()->setFormatCode($Format_Num);
                   }
                   $this->Nm_ActiveSheet->setCellValue($current_cell_ref . $this->Xls_row, $Vl_Tot);
                   $this->Nm_ActiveSheet->getStyle($current_cell_ref . $this->Xls_row)->getFont()->setBold(true);
               }
               $this->Xls_col++;
           }
           elseif (!isset($this->NM_cmp_hidden[$Cada_cmp]) || $this->NM_cmp_hidden[$Cada_cmp] != "off")
           {
               if ($prim_cmp)
               {
                   $mens_tot = html_entity_decode($mens_tot, ENT_COMPAT, $_SESSION['scriptcase']['charset']);
                   $mens_tot = strip_tags($mens_tot);
                   if (!NM_is_utf8($mens_tot)) {
                       $mens_tot = sc_convert_encoding($mens_tot, "UTF-8", $_SESSION['scriptcase']['charset']);
                   }
                   if ($_SESSION['sc_session'][$this->Ini->sc_page]['grid_movimientos_cuentas_bancarias']['embutida']) {
                       $this->arr_export['lines'][$this->Xls_row][$this->Xls_col]['data']   = $mens_tot;
                       $this->arr_export['lines'][$this->Xls_row][$this->Xls_col]['align']  = "left";
                       $this->arr_export['lines'][$this->Xls_row][$this->Xls_col]['type']   = "char";
                       $this->arr_export['lines'][$this->Xls_row][$this->Xls_col]['format'] = "";
                       $this->arr_export['lines'][$this->Xls_row][$this->Xls_col]['bold']   = "";
                   }
                   else {
                       $current_cell_ref = $this->calc_cell($this->Xls_col);
                       if ($this->Use_phpspreadsheet) {
                           $this->Nm_ActiveSheet->getStyle($current_cell_ref . $this->Xls_row)->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_LEFT);
                       }
                       else {
                           $this->Nm_ActiveSheet->getStyle($current_cell_ref . $this->Xls_row)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_LEFT);
                       }
                       $this->Nm_ActiveSheet->setCellValue($current_cell_ref . $this->Xls_row, $mens_tot);
                       $this->Nm_ActiveSheet->getStyle($current_cell_ref . $this->Xls_row)->getFont()->setBold(true);
                   }
               }
               elseif ($_SESSION['sc_session'][$this->Ini->sc_page]['grid_movimientos_cuentas_bancarias']['embutida']) {
                       $this->arr_export['lines'][$this->Xls_row][$this->Xls_col]['data']   = "";
                       $this->arr_export['lines'][$this->Xls_row][$this->Xls_col]['align']  = "left";
                       $this->arr_export['lines'][$this->Xls_row][$this->Xls_col]['type']   = "char";
                       $this->arr_export['lines'][$this->Xls_row][$this->Xls_col]['format'] = "";
               }
               $this->Xls_col++;
               $prim_cmp = false;
           }
       }
       if ($_SESSION['sc_session'][$this->Ini->sc_page]['grid_movimientos_cuentas_bancarias']['embutida']) {
           $this->Xls_row++;
           $this->Xls_col = 1;
           $this->arr_export['lines'][$this->Xls_row][$this->Xls_col]['data']   = "";
           $this->arr_export['lines'][$this->Xls_row][$this->Xls_col]['align']  = "left";
           $this->arr_export['lines'][$this->Xls_row][$this->Xls_col]['type']   = "char";
           $this->arr_export['lines'][$this->Xls_row][$this->Xls_col]['format'] = "";
       }
   }

   function calc_cell($col)
   {
       $arr_alfa = array("","A","B","C","D","E","F","G","H","I","J","K","L","M","N","O","P","Q","R","S","T","U","V","W","X","Y","Z");
       $val_ret = "";
       $result = $col + 1;
       while ($result > 26)
       {
           $cel      = $result % 26;
           $result   = $result / 26;
           if ($cel == 0)
           {
               $cel    = 26;
               $result--;
           }
           $val_ret = $arr_alfa[$cel] . $val_ret;
       }
       $val_ret = $arr_alfa[$result] . $val_ret;
       return $val_ret;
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

   function totaliza_php_sc_free_total()
   {
      $this->sc_proc_grid = true;
      $this->sc_where_orig   = $_SESSION['sc_session'][$this->Ini->sc_page]['grid_movimientos_cuentas_bancarias']['where_orig'];
      $this->sc_where_atual  = $_SESSION['sc_session'][$this->Ini->sc_page]['grid_movimientos_cuentas_bancarias']['where_pesq'];
      $this->sc_where_filtro = $_SESSION['sc_session'][$this->Ini->sc_page]['grid_movimientos_cuentas_bancarias']['where_pesq_filtro'];
      if ($_SESSION['sc_session'][$this->Ini->sc_page]['grid_movimientos_cuentas_bancarias']['contr_total_geral'] == "OK")
      {
          return;
      }
      //----- 
      $seq_acum = 0;
      $this->acum = 0;
      $_SESSION['sc_session'][$this->Ini->sc_page]['grid_movimientos_cuentas_bancarias']['contr_acumalado'] = array();
      if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_sybase))
      { 
         $nmgp_select = "SELECT cuenta, str_replace (convert(char(10),fecha,102), '.', '-') + ' ' + convert(char(8),fecha,20), tercero, identificacion, centro_costo, medio, tipo_mov, detalle, cod_documento, factura_ref, usuario, id, valor_movimiento, str_replace (convert(char(10),date(fecha),102), '.', '-') + ' ' + convert(char(8),date(fecha),20) as sc_field_0 from (SELECT      id,     fecha,     centro_costo,     tipo_mov,     usuario,     tercero,     (SELECT identificacion FROM terceros WHERE id=tercero) as identificacion,     valor_movimiento,     detalle,     consigna_num,     cuenta,      cod_documento,     IF((SELECT T.tipo FROM terceros as T WHERE T.id=76)=1,COALESCE((SELECT F.doc_factura FROM factura_caja as F WHERE F.id_t=documento),\"NINGUNO\"),COALESCE((SELECT      	(SELECT OC.pedido FROM orden_compra as OC WHERE OC.id = TOC.pedido)       FROM      _tmp_orden_compra as TOC      WHERE TOC.id=documento),\"NINGUNO\")) as factura_ref, date(fecha),  (select es_cheque from bancos where id_banco=id_banco_mov) as medio FROM      movimientos_cuentas_bancarias WHERE     (valor_movimiento != 0 and cuenta > 0) ) nm_sel_esp"; 
      } 
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
      { 
         $nmgp_select = "SELECT cuenta, convert(char(23),fecha,121), tercero, identificacion, centro_costo, medio, tipo_mov, detalle, cod_documento, factura_ref, usuario, id, valor_movimiento, convert(char(23),date(fecha),121) as sc_field_0 from (SELECT      id,     fecha,     centro_costo,     tipo_mov,     usuario,     tercero,     (SELECT identificacion FROM terceros WHERE id=tercero) as identificacion,     valor_movimiento,     detalle,     consigna_num,     cuenta,      cod_documento,     IF((SELECT T.tipo FROM terceros as T WHERE T.id=76)=1,COALESCE((SELECT F.doc_factura FROM factura_caja as F WHERE F.id_t=documento),\"NINGUNO\"),COALESCE((SELECT      	(SELECT OC.pedido FROM orden_compra as OC WHERE OC.id = TOC.pedido)       FROM      _tmp_orden_compra as TOC      WHERE TOC.id=documento),\"NINGUNO\")) as factura_ref, date(fecha),  (select es_cheque from bancos where id_banco=id_banco_mov) as medio FROM      movimientos_cuentas_bancarias WHERE     (valor_movimiento != 0 and cuenta > 0) ) nm_sel_esp"; 
      } 
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_oracle))
      { 
         $nmgp_select = "SELECT cuenta, fecha, tercero, identificacion, centro_costo, medio, tipo_mov, detalle, cod_documento, factura_ref, usuario, id, valor_movimiento, date(fecha) as sc_field_0 from (SELECT      id,     fecha,     centro_costo,     tipo_mov,     usuario,     tercero,     (SELECT identificacion FROM terceros WHERE id=tercero) as identificacion,     valor_movimiento,     detalle,     consigna_num,     cuenta,      cod_documento,     IF((SELECT T.tipo FROM terceros as T WHERE T.id=76)=1,COALESCE((SELECT F.doc_factura FROM factura_caja as F WHERE F.id_t=documento),\"NINGUNO\"),COALESCE((SELECT      	(SELECT OC.pedido FROM orden_compra as OC WHERE OC.id = TOC.pedido)       FROM      _tmp_orden_compra as TOC      WHERE TOC.id=documento),\"NINGUNO\")) as factura_ref, date(fecha),  (select es_cheque from bancos where id_banco=id_banco_mov) as medio FROM      movimientos_cuentas_bancarias WHERE     (valor_movimiento != 0 and cuenta > 0) ) nm_sel_esp"; 
      } 
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_informix))
      { 
         $nmgp_select = "SELECT cuenta, EXTEND(fecha, YEAR TO FRACTION), tercero, identificacion, centro_costo, medio, tipo_mov, detalle, cod_documento, factura_ref, usuario, id, valor_movimiento, EXTEND(date(fecha), YEAR TO DAY) as sc_field_0 from (SELECT      id,     fecha,     centro_costo,     tipo_mov,     usuario,     tercero,     (SELECT identificacion FROM terceros WHERE id=tercero) as identificacion,     valor_movimiento,     detalle,     consigna_num,     cuenta,      cod_documento,     IF((SELECT T.tipo FROM terceros as T WHERE T.id=76)=1,COALESCE((SELECT F.doc_factura FROM factura_caja as F WHERE F.id_t=documento),\"NINGUNO\"),COALESCE((SELECT      	(SELECT OC.pedido FROM orden_compra as OC WHERE OC.id = TOC.pedido)       FROM      _tmp_orden_compra as TOC      WHERE TOC.id=documento),\"NINGUNO\")) as factura_ref, date(fecha),  (select es_cheque from bancos where id_banco=id_banco_mov) as medio FROM      movimientos_cuentas_bancarias WHERE     (valor_movimiento != 0 and cuenta > 0) ) nm_sel_esp"; 
      } 
      else 
      { 
         $nmgp_select = "SELECT cuenta, fecha, tercero, identificacion, centro_costo, medio, tipo_mov, detalle, cod_documento, factura_ref, usuario, id, valor_movimiento, date(fecha) as sc_field_0 from (SELECT      id,     fecha,     centro_costo,     tipo_mov,     usuario,     tercero,     (SELECT identificacion FROM terceros WHERE id=tercero) as identificacion,     valor_movimiento,     detalle,     consigna_num,     cuenta,      cod_documento,     IF((SELECT T.tipo FROM terceros as T WHERE T.id=76)=1,COALESCE((SELECT F.doc_factura FROM factura_caja as F WHERE F.id_t=documento),\"NINGUNO\"),COALESCE((SELECT      	(SELECT OC.pedido FROM orden_compra as OC WHERE OC.id = TOC.pedido)       FROM      _tmp_orden_compra as TOC      WHERE TOC.id=documento),\"NINGUNO\")) as factura_ref, date(fecha),  (select es_cheque from bancos where id_banco=id_banco_mov) as medio FROM      movimientos_cuentas_bancarias WHERE     (valor_movimiento != 0 and cuenta > 0) ) nm_sel_esp"; 
      } 
      $nmgp_select .= " " . $_SESSION['sc_session'][$this->Ini->sc_page]['grid_movimientos_cuentas_bancarias']['where_pesq'] ; 
   $nmgp_order_by = ""; 
   $campos_order_select = "";
   foreach($_SESSION['sc_session'][$this->Ini->sc_page]['grid_movimientos_cuentas_bancarias']['ordem_select'] as $campo => $ordem) 
   {
        if ($campo != $_SESSION['sc_session'][$this->Ini->sc_page]['grid_movimientos_cuentas_bancarias']['ordem_grid']) 
        {
           if (!empty($campos_order_select)) 
           {
               $campos_order_select .= ", ";
           }
           $campos_order_select .= $campo . " " . $ordem;
        }
   }
   $campos_order = "";
   foreach($_SESSION['sc_session'][$this->Ini->sc_page]['grid_movimientos_cuentas_bancarias']['ordem_quebra'] as $campo => $resto) 
   {
       foreach($resto as $sqldef => $ordem) 
       {
           $format       = $this->Ini->Get_Gb_date_format($_SESSION['sc_session'][$this->Ini->sc_page]['grid_movimientos_cuentas_bancarias']['SC_Ind_Groupby'], $campo);
           $campos_order = $this->Ini->Get_date_order_groupby($sqldef, $ordem, $format, $campos_order);
       }
   }
   if (!empty($_SESSION['sc_session'][$this->Ini->sc_page]['grid_movimientos_cuentas_bancarias']['ordem_grid'])) 
   { 
       if (!empty($campos_order)) 
       { 
           $campos_order .= ", ";
       } 
       $nmgp_order_by = " order by " . $campos_order . $_SESSION['sc_session'][$this->Ini->sc_page]['grid_movimientos_cuentas_bancarias']['ordem_grid'] . $_SESSION['sc_session'][$this->Ini->sc_page]['grid_movimientos_cuentas_bancarias']['ordem_desc']; 
   } 
   elseif (!empty($campos_order_select)) 
   { 
       if (!empty($campos_order)) 
       { 
           $campos_order .= ", ";
       } 
       $nmgp_order_by = " order by " . $campos_order . $campos_order_select; 
   } 
   elseif (!empty($campos_order)) 
   { 
       $nmgp_order_by = " order by " . $campos_order; 
   } 
   if (substr(trim($nmgp_order_by), -1) == ",")
   {
       $nmgp_order_by = " " . substr(trim($nmgp_order_by), 0, -1);
   }
   if (trim($nmgp_order_by) == "order by")
   {
       $nmgp_order_by = "";
   }
   if (!empty($this->Ini->nm_order_dinamico)) 
   {
       foreach ($this->Ini->nm_order_dinamico as $nm_cada_col => $nm_nova_col)
       {
           $nmgp_order_by = str_replace($nm_cada_col, $nm_nova_col, $nmgp_order_by);
       }
       $NM_temp = explode(",", $nmgp_order_by);
       $nmgp_order_by = "";
       $NM_arr_order = array();
       foreach ($NM_temp as $Nm_cada_order)
       {
           $Nm_order_pura = trim($Nm_cada_order);
           if (substr($Nm_order_pura, 0, 8) == "order by")
           {
               $Nm_order_pura = trim(substr($Nm_order_pura, 8));
           }
           $Nm_pos = strrpos($Nm_order_pura, " ");
           if ($Nm_pos !== false)
           {
               $Nm_order_pura = trim(substr($Nm_order_pura, 0, $Nm_pos));
           }
           if (!in_array($Nm_order_pura, $NM_arr_order))
           {
               $NM_arr_order[] = $Nm_order_pura;
               $nmgp_order_by .= (empty($nmgp_order_by)) ? $Nm_cada_order : ", " . trim($Nm_cada_order);
           }
       }
   }
   if (empty($nmgp_order_by))
   {
       $nmgp_order_by = " order by cuenta";
   }
   $nmgp_select .= $nmgp_order_by; 
   $_SESSION['sc_session'][$this->Ini->sc_page]['grid_movimientos_cuentas_bancarias']['order_grid'] = $nmgp_order_by;
   if (!empty($this->Ini->nm_col_dinamica)) 
   {
      foreach ($this->Ini->nm_col_dinamica as $nm_cada_col => $nm_nova_col)
      {
         $nmgp_select = str_replace($nm_cada_col, $nm_nova_col, $nmgp_select); 
      }
   }
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nmgp_select; 
      $this->rs_grid = $this->Db->Execute($nmgp_select) ; 
      if ($this->rs_grid === false && !$this->rs_grid->EOF && $GLOBALS["NM_ERRO_IBASE"] != 1) 
      { 
         $this->Erro->mensagem(__FILE__, __LINE__, "banco", $this->Ini->Nm_lang['lang_errm_dber'], $this->Db->ErrorMsg()); 
         exit ; 
      }  
      if ($this->rs_grid->EOF || ($this->rs_grid === false && $GLOBALS["NM_ERRO_IBASE"] == 1)) 
      { 
         $this->nm_grid_sem_reg = $this->Ini->Nm_lang['lang_errm_empt']; 
         return;
      }  
      $this->Res->inicializa_arrays();
      $this->nm_grid_colunas = 0;
      while (!$this->rs_grid->EOF) 
      {
         $this->cuenta = $this->rs_grid->fields[0] ;  
         $this->cuenta = (string)$this->cuenta;  
         $this->fecha = $this->rs_grid->fields[1] ;  
         $this->tercero = $this->rs_grid->fields[2] ;  
         $this->tercero = (string)$this->tercero;  
         $this->identificacion = $this->rs_grid->fields[3] ;  
         $this->centro_costo = $this->rs_grid->fields[4] ;  
         $this->centro_costo = (string)$this->centro_costo;  
         $this->medio = $this->rs_grid->fields[5] ;  
         $this->medio = (string)$this->medio;  
         $this->tipo_mov = $this->rs_grid->fields[6] ;  
         $this->tipo_mov = (string)$this->tipo_mov;  
         $this->detalle = $this->rs_grid->fields[7] ;  
         $this->cod_documento = $this->rs_grid->fields[8] ;  
         $this->factura_ref = $this->rs_grid->fields[9] ;  
         $this->usuario = $this->rs_grid->fields[10] ;  
         $this->id = $this->rs_grid->fields[11] ;  
         $this->id = (string)$this->id;  
         $this->rs_grid->fields[12] =  str_replace(",", ".", $this->rs_grid->fields[12]);  
         $this->valor_movimiento = $this->rs_grid->fields[12] ;  
         $this->valor_movimiento = (strpos(strtolower($this->valor_movimiento), "e")) ? (float)$this->valor_movimiento : $this->valor_movimiento; 
         $this->valor_movimiento = (string)$this->valor_movimiento;  
         $this->sc_field_0 = $this->rs_grid->fields[13] ;  
         $cuenta_orig = $this->cuenta;
         $GLOBALS["tercero"] = $this->rs_grid->fields[2] ;  
         $GLOBALS["centro_costo"] = $this->rs_grid->fields[4] ;  
         $GLOBALS["tipo_mov"] = $this->rs_grid->fields[6] ;  
         $_SESSION['scriptcase']['grid_movimientos_cuentas_bancarias']['contr_erro'] = 'on';
 $_SESSION['scriptcase']['grid_movimientos_cuentas_bancarias']['contr_erro']='off';

if($this->valor_movimiento <0)
{
	$this->salida =abs($this->valor_movimiento );
	$this->entrada =0;

}
else
{
	$this->entrada =abs($this->valor_movimiento );
	$this->salida =0;
}


$this->NM_field_style["salida"] = "background-color:#f2f5a9;";


$this->NM_field_style["entrada"] = "background-color:#81f7be;";
$_SESSION['scriptcase']['grid_movimientos_cuentas_bancarias']['contr_erro'] = 'off';
         $seq_acum++;
         $this->acum += $this->valor_movimiento;
         $_SESSION['sc_session'][$this->Ini->sc_page]['grid_movimientos_cuentas_bancarias']['contr_acumalado'][$seq_acum]['acum'] = $this->acum;
         $this->acum = (strpos(strtolower($this->acum), "e")) ? (float)$this->acum : $this->acum; 
         $this->acum = (string)$this->acum;  
         $this->arg_sum_cuenta = " = " . $this->cuenta;
         $this->Lookup->lookup_cuenta($this->cuenta, $this->cuenta) ; 
         $this->Lookup->lookup_tercero($this->tercero, $this->tercero) ; 
         $this->GB_centro_costo = $this->centro_costo;
         $this->Lookup->lookup_centro_costo($this->GB_centro_costo, $this->centro_costo) ; 
         $this->Lookup->lookup_medio($this->medio); 
         $this->GB_tipo_mov = $this->tipo_mov;
         $this->Lookup->lookup_tipo_mov($this->GB_tipo_mov, $this->tipo_mov) ; 
         $this->entrada = (strpos(strtolower($this->entrada), "e")) ? (float)$this->entrada : $this->entrada; 
         $this->entrada = (string)$this->entrada;  
         $this->salida = (strpos(strtolower($this->salida), "e")) ? (float)$this->salida : $this->salida; 
         $this->salida = (string)$this->salida;  
         $this->Res->adiciona_registro(NM_encode_input(sc_strip_script($this->entrada)), NM_encode_input(sc_strip_script($this->salida)));
         $this->rs_grid->MoveNext();
      }
      $this->Res->finaliza_arrays();
      $this->rs_grid->Close();
      $_SESSION['sc_session'][$this->Ini->sc_page]['grid_movimientos_cuentas_bancarias']['tot_geral'][2] = $this->Res->array_total_geral[1];
      $_SESSION['sc_session'][$this->Ini->sc_page]['grid_movimientos_cuentas_bancarias']['tot_geral'][3] = $this->Res->array_total_geral[2];
      $_SESSION['sc_session'][$this->Ini->sc_page]['grid_movimientos_cuentas_bancarias']['contr_array_resumo'] = "OK";
      $_SESSION['sc_session'][$this->Ini->sc_page]['grid_movimientos_cuentas_bancarias']['tot_geral'][0] = "" . $this->Ini->Nm_lang['lang_msgs_totl'] . "";
      $_SESSION['sc_session'][$this->Ini->sc_page]['grid_movimientos_cuentas_bancarias']['tot_geral'][1] = $this->Res->array_total_geral[0];
      $_SESSION['sc_session'][$this->Ini->sc_page]['grid_movimientos_cuentas_bancarias']['contr_total_geral'] = "OK";
   }


   function totaliza_php_cuenta()
   {
      $this->sc_proc_grid = true;
      $this->sc_where_orig   = $_SESSION['sc_session'][$this->Ini->sc_page]['grid_movimientos_cuentas_bancarias']['where_orig'];
      $this->sc_where_atual  = $_SESSION['sc_session'][$this->Ini->sc_page]['grid_movimientos_cuentas_bancarias']['where_pesq'];
      $this->sc_where_filtro = $_SESSION['sc_session'][$this->Ini->sc_page]['grid_movimientos_cuentas_bancarias']['where_pesq_filtro'];
      if ($_SESSION['sc_session'][$this->Ini->sc_page]['grid_movimientos_cuentas_bancarias']['contr_total_geral'] == "OK")
      {
          return;
      }
      //----- 
      $seq_acum = 0;
      $this->acum = 0;
      $_SESSION['sc_session'][$this->Ini->sc_page]['grid_movimientos_cuentas_bancarias']['contr_acumalado'] = array();
      if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_sybase))
      { 
         $nmgp_select = "SELECT cuenta, str_replace (convert(char(10),fecha,102), '.', '-') + ' ' + convert(char(8),fecha,20), tercero, identificacion, centro_costo, medio, tipo_mov, detalle, cod_documento, factura_ref, usuario, id, valor_movimiento, str_replace (convert(char(10),date(fecha),102), '.', '-') + ' ' + convert(char(8),date(fecha),20) as sc_field_0 from (SELECT      id,     fecha,     centro_costo,     tipo_mov,     usuario,     tercero,     (SELECT identificacion FROM terceros WHERE id=tercero) as identificacion,     valor_movimiento,     detalle,     consigna_num,     cuenta,      cod_documento,     IF((SELECT T.tipo FROM terceros as T WHERE T.id=76)=1,COALESCE((SELECT F.doc_factura FROM factura_caja as F WHERE F.id_t=documento),\"NINGUNO\"),COALESCE((SELECT      	(SELECT OC.pedido FROM orden_compra as OC WHERE OC.id = TOC.pedido)       FROM      _tmp_orden_compra as TOC      WHERE TOC.id=documento),\"NINGUNO\")) as factura_ref, date(fecha),  (select es_cheque from bancos where id_banco=id_banco_mov) as medio FROM      movimientos_cuentas_bancarias WHERE     (valor_movimiento != 0 and cuenta > 0) ) nm_sel_esp"; 
      } 
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
      { 
         $nmgp_select = "SELECT cuenta, convert(char(23),fecha,121), tercero, identificacion, centro_costo, medio, tipo_mov, detalle, cod_documento, factura_ref, usuario, id, valor_movimiento, convert(char(23),date(fecha),121) as sc_field_0 from (SELECT      id,     fecha,     centro_costo,     tipo_mov,     usuario,     tercero,     (SELECT identificacion FROM terceros WHERE id=tercero) as identificacion,     valor_movimiento,     detalle,     consigna_num,     cuenta,      cod_documento,     IF((SELECT T.tipo FROM terceros as T WHERE T.id=76)=1,COALESCE((SELECT F.doc_factura FROM factura_caja as F WHERE F.id_t=documento),\"NINGUNO\"),COALESCE((SELECT      	(SELECT OC.pedido FROM orden_compra as OC WHERE OC.id = TOC.pedido)       FROM      _tmp_orden_compra as TOC      WHERE TOC.id=documento),\"NINGUNO\")) as factura_ref, date(fecha),  (select es_cheque from bancos where id_banco=id_banco_mov) as medio FROM      movimientos_cuentas_bancarias WHERE     (valor_movimiento != 0 and cuenta > 0) ) nm_sel_esp"; 
      } 
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_oracle))
      { 
         $nmgp_select = "SELECT cuenta, fecha, tercero, identificacion, centro_costo, medio, tipo_mov, detalle, cod_documento, factura_ref, usuario, id, valor_movimiento, date(fecha) as sc_field_0 from (SELECT      id,     fecha,     centro_costo,     tipo_mov,     usuario,     tercero,     (SELECT identificacion FROM terceros WHERE id=tercero) as identificacion,     valor_movimiento,     detalle,     consigna_num,     cuenta,      cod_documento,     IF((SELECT T.tipo FROM terceros as T WHERE T.id=76)=1,COALESCE((SELECT F.doc_factura FROM factura_caja as F WHERE F.id_t=documento),\"NINGUNO\"),COALESCE((SELECT      	(SELECT OC.pedido FROM orden_compra as OC WHERE OC.id = TOC.pedido)       FROM      _tmp_orden_compra as TOC      WHERE TOC.id=documento),\"NINGUNO\")) as factura_ref, date(fecha),  (select es_cheque from bancos where id_banco=id_banco_mov) as medio FROM      movimientos_cuentas_bancarias WHERE     (valor_movimiento != 0 and cuenta > 0) ) nm_sel_esp"; 
      } 
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_informix))
      { 
         $nmgp_select = "SELECT cuenta, EXTEND(fecha, YEAR TO FRACTION), tercero, identificacion, centro_costo, medio, tipo_mov, detalle, cod_documento, factura_ref, usuario, id, valor_movimiento, EXTEND(date(fecha), YEAR TO DAY) as sc_field_0 from (SELECT      id,     fecha,     centro_costo,     tipo_mov,     usuario,     tercero,     (SELECT identificacion FROM terceros WHERE id=tercero) as identificacion,     valor_movimiento,     detalle,     consigna_num,     cuenta,      cod_documento,     IF((SELECT T.tipo FROM terceros as T WHERE T.id=76)=1,COALESCE((SELECT F.doc_factura FROM factura_caja as F WHERE F.id_t=documento),\"NINGUNO\"),COALESCE((SELECT      	(SELECT OC.pedido FROM orden_compra as OC WHERE OC.id = TOC.pedido)       FROM      _tmp_orden_compra as TOC      WHERE TOC.id=documento),\"NINGUNO\")) as factura_ref, date(fecha),  (select es_cheque from bancos where id_banco=id_banco_mov) as medio FROM      movimientos_cuentas_bancarias WHERE     (valor_movimiento != 0 and cuenta > 0) ) nm_sel_esp"; 
      } 
      else 
      { 
         $nmgp_select = "SELECT cuenta, fecha, tercero, identificacion, centro_costo, medio, tipo_mov, detalle, cod_documento, factura_ref, usuario, id, valor_movimiento, date(fecha) as sc_field_0 from (SELECT      id,     fecha,     centro_costo,     tipo_mov,     usuario,     tercero,     (SELECT identificacion FROM terceros WHERE id=tercero) as identificacion,     valor_movimiento,     detalle,     consigna_num,     cuenta,      cod_documento,     IF((SELECT T.tipo FROM terceros as T WHERE T.id=76)=1,COALESCE((SELECT F.doc_factura FROM factura_caja as F WHERE F.id_t=documento),\"NINGUNO\"),COALESCE((SELECT      	(SELECT OC.pedido FROM orden_compra as OC WHERE OC.id = TOC.pedido)       FROM      _tmp_orden_compra as TOC      WHERE TOC.id=documento),\"NINGUNO\")) as factura_ref, date(fecha),  (select es_cheque from bancos where id_banco=id_banco_mov) as medio FROM      movimientos_cuentas_bancarias WHERE     (valor_movimiento != 0 and cuenta > 0) ) nm_sel_esp"; 
      } 
      $nmgp_select .= " " . $_SESSION['sc_session'][$this->Ini->sc_page]['grid_movimientos_cuentas_bancarias']['where_pesq'] ; 
   $nmgp_order_by = ""; 
   $campos_order_select = "";
   foreach($_SESSION['sc_session'][$this->Ini->sc_page]['grid_movimientos_cuentas_bancarias']['ordem_select'] as $campo => $ordem) 
   {
        if ($campo != $_SESSION['sc_session'][$this->Ini->sc_page]['grid_movimientos_cuentas_bancarias']['ordem_grid']) 
        {
           if (!empty($campos_order_select)) 
           {
               $campos_order_select .= ", ";
           }
           $campos_order_select .= $campo . " " . $ordem;
        }
   }
   $campos_order = "";
   foreach($_SESSION['sc_session'][$this->Ini->sc_page]['grid_movimientos_cuentas_bancarias']['ordem_quebra'] as $campo => $resto) 
   {
       foreach($resto as $sqldef => $ordem) 
       {
           $format       = $this->Ini->Get_Gb_date_format($_SESSION['sc_session'][$this->Ini->sc_page]['grid_movimientos_cuentas_bancarias']['SC_Ind_Groupby'], $campo);
           $campos_order = $this->Ini->Get_date_order_groupby($sqldef, $ordem, $format, $campos_order);
       }
   }
   if (!empty($_SESSION['sc_session'][$this->Ini->sc_page]['grid_movimientos_cuentas_bancarias']['ordem_grid'])) 
   { 
       if (!empty($campos_order)) 
       { 
           $campos_order .= ", ";
       } 
       $nmgp_order_by = " order by " . $campos_order . $_SESSION['sc_session'][$this->Ini->sc_page]['grid_movimientos_cuentas_bancarias']['ordem_grid'] . $_SESSION['sc_session'][$this->Ini->sc_page]['grid_movimientos_cuentas_bancarias']['ordem_desc']; 
   } 
   elseif (!empty($campos_order_select)) 
   { 
       if (!empty($campos_order)) 
       { 
           $campos_order .= ", ";
       } 
       $nmgp_order_by = " order by " . $campos_order . $campos_order_select; 
   } 
   elseif (!empty($campos_order)) 
   { 
       $nmgp_order_by = " order by " . $campos_order; 
   } 
   if (!empty($this->Ini->nm_order_dinamico)) 
   {
       foreach ($this->Ini->nm_order_dinamico as $nm_cada_col => $nm_nova_col)
       {
           $nmgp_order_by = str_replace($nm_cada_col, $nm_nova_col, $nmgp_order_by);
       }
       $NM_temp = explode(",", $nmgp_order_by);
       $nmgp_order_by = "";
       $NM_arr_order = array();
       foreach ($NM_temp as $Nm_cada_order)
       {
           $Nm_order_pura = trim($Nm_cada_order);
           if (substr($Nm_order_pura, 0, 8) == "order by")
           {
               $Nm_order_pura = trim(substr($Nm_order_pura, 8));
           }
           $Nm_pos = strrpos($Nm_order_pura, " ");
           if ($Nm_pos !== false)
           {
               $Nm_order_pura = trim(substr($Nm_order_pura, 0, $Nm_pos));
           }
           if (!in_array($Nm_order_pura, $NM_arr_order))
           {
               $NM_arr_order[] = $Nm_order_pura;
               $nmgp_order_by .= (empty($nmgp_order_by)) ? $Nm_cada_order : ", " . trim($Nm_cada_order);
           }
       }
   }
   if (empty($nmgp_order_by))
   {
       $nmgp_order_by = " order by cuenta";
   }
   $nmgp_select .= $nmgp_order_by; 
   $_SESSION['sc_session'][$this->Ini->sc_page]['grid_movimientos_cuentas_bancarias']['order_grid'] = $nmgp_order_by;
   if (!empty($this->Ini->nm_col_dinamica)) 
   {
      foreach ($this->Ini->nm_col_dinamica as $nm_cada_col => $nm_nova_col)
      {
         $nmgp_select = str_replace($nm_cada_col, $nm_nova_col, $nmgp_select); 
      }
   }
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nmgp_select; 
      $this->rs_grid = $this->Db->Execute($nmgp_select) ; 
      if ($this->rs_grid === false && !$this->rs_grid->EOF && $GLOBALS["NM_ERRO_IBASE"] != 1) 
      { 
         $this->Erro->mensagem(__FILE__, __LINE__, "banco", $this->Ini->Nm_lang['lang_errm_dber'], $this->Db->ErrorMsg()); 
         exit ; 
      }  
      if ($this->rs_grid->EOF || ($this->rs_grid === false && $GLOBALS["NM_ERRO_IBASE"] == 1)) 
      { 
         $this->nm_grid_sem_reg = $this->Ini->Nm_lang['lang_errm_empt']; 
         return;
      }  
      $this->Res->inicializa_arrays();
      $this->nm_grid_colunas = 0;
      while (!$this->rs_grid->EOF) 
      {
         $this->cuenta = $this->rs_grid->fields[0] ;  
         $this->cuenta = (string)$this->cuenta;  
         $this->fecha = $this->rs_grid->fields[1] ;  
         $this->tercero = $this->rs_grid->fields[2] ;  
         $this->tercero = (string)$this->tercero;  
         $this->identificacion = $this->rs_grid->fields[3] ;  
         $this->centro_costo = $this->rs_grid->fields[4] ;  
         $this->centro_costo = (string)$this->centro_costo;  
         $this->medio = $this->rs_grid->fields[5] ;  
         $this->medio = (string)$this->medio;  
         $this->tipo_mov = $this->rs_grid->fields[6] ;  
         $this->tipo_mov = (string)$this->tipo_mov;  
         $this->detalle = $this->rs_grid->fields[7] ;  
         $this->cod_documento = $this->rs_grid->fields[8] ;  
         $this->factura_ref = $this->rs_grid->fields[9] ;  
         $this->usuario = $this->rs_grid->fields[10] ;  
         $this->id = $this->rs_grid->fields[11] ;  
         $this->id = (string)$this->id;  
         $this->rs_grid->fields[12] =  str_replace(",", ".", $this->rs_grid->fields[12]);  
         $this->valor_movimiento = $this->rs_grid->fields[12] ;  
         $this->valor_movimiento = (strpos(strtolower($this->valor_movimiento), "e")) ? (float)$this->valor_movimiento : $this->valor_movimiento; 
         $this->valor_movimiento = (string)$this->valor_movimiento;  
         $this->sc_field_0 = $this->rs_grid->fields[13] ;  
         $cuenta_orig = $this->cuenta;
         $GLOBALS["tercero"] = $this->rs_grid->fields[2] ;  
         $GLOBALS["centro_costo"] = $this->rs_grid->fields[4] ;  
         $GLOBALS["tipo_mov"] = $this->rs_grid->fields[6] ;  
         if (!isset($this->Res->array_total_cuenta[$cuenta_orig]))
         {
             $this->acum = 0;
         }
         $_SESSION['scriptcase']['grid_movimientos_cuentas_bancarias']['contr_erro'] = 'on';
 $_SESSION['scriptcase']['grid_movimientos_cuentas_bancarias']['contr_erro']='off';

if($this->valor_movimiento <0)
{
	$this->salida =abs($this->valor_movimiento );
	$this->entrada =0;

}
else
{
	$this->entrada =abs($this->valor_movimiento );
	$this->salida =0;
}


$this->NM_field_style["salida"] = "background-color:#f2f5a9;";


$this->NM_field_style["entrada"] = "background-color:#81f7be;";
$_SESSION['scriptcase']['grid_movimientos_cuentas_bancarias']['contr_erro'] = 'off';
         $seq_acum++;
         $this->acum += $this->valor_movimiento;
         $_SESSION['sc_session'][$this->Ini->sc_page]['grid_movimientos_cuentas_bancarias']['contr_acumalado'][$seq_acum]['acum'] = $this->acum;
         $this->acum = (strpos(strtolower($this->acum), "e")) ? (float)$this->acum : $this->acum; 
         $this->acum = (string)$this->acum;  
         $this->arg_sum_cuenta = " = " . $this->cuenta;
         $this->Lookup->lookup_cuenta($this->cuenta, $this->cuenta) ; 
         $this->Lookup->lookup_tercero($this->tercero, $this->tercero) ; 
         $this->GB_centro_costo = $this->centro_costo;
         $this->Lookup->lookup_centro_costo($this->GB_centro_costo, $this->centro_costo) ; 
         $this->Lookup->lookup_medio($this->medio); 
         $this->GB_tipo_mov = $this->tipo_mov;
         $this->Lookup->lookup_tipo_mov($this->GB_tipo_mov, $this->tipo_mov) ; 
         $this->entrada = (strpos(strtolower($this->entrada), "e")) ? (float)$this->entrada : $this->entrada; 
         $this->entrada = (string)$this->entrada;  
         $this->salida = (strpos(strtolower($this->salida), "e")) ? (float)$this->salida : $this->salida; 
         $this->salida = (string)$this->salida;  
         $this->GB_cuenta = $this->cuenta;
         $this->Lookup->lookup_cuenta_cuenta($this->GB_cuenta, $this->cuenta, $_SESSION['sal'], $_SESSION['actu']);
         $this->Res->adiciona_registro(NM_encode_input(sc_strip_script($this->entrada)), NM_encode_input(sc_strip_script($this->salida)), sc_strip_script($this->GB_cuenta), sc_strip_script($cuenta_orig));
         $this->rs_grid->MoveNext();
      }
      $this->Res->finaliza_arrays();
      $this->rs_grid->Close();
      $_SESSION['sc_session'][$this->Ini->sc_page]['grid_movimientos_cuentas_bancarias']['tot_geral'][2] = $this->Res->array_total_geral[1];
      $_SESSION['sc_session'][$this->Ini->sc_page]['grid_movimientos_cuentas_bancarias']['tot_geral'][3] = $this->Res->array_total_geral[2];
      $_SESSION['sc_session'][$this->Ini->sc_page]['grid_movimientos_cuentas_bancarias']['contr_array_resumo'] = "OK";
      $_SESSION['sc_session'][$this->Ini->sc_page]['grid_movimientos_cuentas_bancarias']['tot_geral'][0] = "" . $this->Ini->Nm_lang['lang_msgs_totl'] . "";
      $_SESSION['sc_session'][$this->Ini->sc_page]['grid_movimientos_cuentas_bancarias']['tot_geral'][1] = $this->Res->array_total_geral[0];
      $_SESSION['sc_session'][$this->Ini->sc_page]['grid_movimientos_cuentas_bancarias']['contr_total_geral'] = "OK";
      if ($_SESSION['sc_session'][$this->Ini->sc_page]['grid_movimientos_cuentas_bancarias']['SC_Ind_Groupby'] == "cuenta")
      {
          $_SESSION['sc_session'][$this->Ini->sc_page]['grid_movimientos_cuentas_bancarias']['arr_total']['cuenta'] = $this->Res->array_total_cuenta;
      }
   }

   function progress_bar_end()
   {
      unset($_SESSION['sc_session'][$this->Ini->sc_page]['grid_movimientos_cuentas_bancarias']['xls_file']);
      if (is_file($this->Xls_f))
      {
          $_SESSION['sc_session'][$this->Ini->sc_page]['grid_movimientos_cuentas_bancarias']['xls_file'] = $this->Xls_f;
      }
      $path_doc_md5 = md5($this->Ini->path_imag_temp . "/" . $this->Arquivo);
      $_SESSION['sc_session'][$this->Ini->sc_page]['grid_movimientos_cuentas_bancarias'][$path_doc_md5][0] = $this->Ini->path_imag_temp . "/" . $this->Arquivo;
      $_SESSION['sc_session'][$this->Ini->sc_page]['grid_movimientos_cuentas_bancarias'][$path_doc_md5][1] = $this->Tit_doc;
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
      unset($_SESSION['sc_session'][$this->Ini->sc_page]['grid_movimientos_cuentas_bancarias']['xls_file']);
      if (is_file($this->Xls_f))
      {
          $_SESSION['sc_session'][$this->Ini->sc_page]['grid_movimientos_cuentas_bancarias']['xls_file'] = $this->Xls_f;
      }
      $path_doc_md5 = md5($this->Ini->path_imag_temp . "/" . $this->Arquivo);
      $_SESSION['sc_session'][$this->Ini->sc_page]['grid_movimientos_cuentas_bancarias'][$path_doc_md5][0] = $this->Ini->path_imag_temp . "/" . $this->Arquivo;
      $_SESSION['sc_session'][$this->Ini->sc_page]['grid_movimientos_cuentas_bancarias'][$path_doc_md5][1] = $this->Tit_doc;
?>
<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN"
            "http://www.w3.org/TR/1999/REC-html401-19991224/loose.dtd">
<HTML<?php echo $_SESSION['scriptcase']['reg_conf']['html_dir'] ?>>
<HEAD>
 <TITLE>MOV. BANCARIOS :: Excel</TITLE>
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
   <td class="scExportTitle" style="height: 25px">XLS</td>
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
<form name="Fdown" method="get" action="grid_movimientos_cuentas_bancarias_download.php" target="_blank" style="display: none"> 
<input type="hidden" name="script_case_init" value="<?php echo NM_encode_input($this->Ini->sc_page); ?>"> 
<input type="hidden" name="nm_tit_doc" value="grid_movimientos_cuentas_bancarias"> 
<input type="hidden" name="nm_name_doc" value="<?php echo $path_doc_md5 ?>"> 
</form>
<FORM name="F0" method=post action="./"> 
<INPUT type="hidden" name="script_case_init" value="<?php echo NM_encode_input($this->Ini->sc_page); ?>"> 
<INPUT type="hidden" name="script_case_session" value="<?php echo NM_encode_input(session_id()); ?>"> 
<INPUT type="hidden" name="nmgp_opcao" value="<?php echo NM_encode_input($_SESSION['sc_session'][$this->Ini->sc_page]['grid_movimientos_cuentas_bancarias']['xls_return']); ?>"> 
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
