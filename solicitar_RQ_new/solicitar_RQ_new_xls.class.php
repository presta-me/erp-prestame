<?php

class solicitar_RQ_new_xls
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
   var $NM_ctrl_style = array();
   var $Arquivo;
   var $Tit_doc;
   //---- 
   function __construct()
   {
   }

   //---- 
   function monta_xls()
   {
      $this->inicializa_vars();
      $this->grava_arquivo();
      if (!$_SESSION['sc_session'][$this->Ini->sc_page]['solicitar_RQ_new']['embutida']) {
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
          $_SESSION['sc_session'][$this->Ini->sc_page]['solicitar_RQ_new']['opcao'] = "";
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
                   nm_limpa_str_solicitar_RQ_new($cadapar[1]);
                   nm_protect_num_solicitar_RQ_new($cadapar[0], $cadapar[1]);
                   if ($cadapar[1] == "@ ") {$cadapar[1] = trim($cadapar[1]); }
                   $Tmp_par   = $cadapar[0];
                   $$Tmp_par = $cadapar[1];
                   if ($Tmp_par == "nmgp_opcao")
                   {
                       $_SESSION['sc_session'][$script_case_init]['solicitar_RQ_new']['opcao'] = $cadapar[1];
                   }
               }
          }
      }
      if (isset($sede_centro_costos)) 
      {
          $_SESSION['sede_centro_costos'] = $sede_centro_costos;
          nm_limpa_str_solicitar_RQ_new($_SESSION["sede_centro_costos"]);
      }
      if (isset($linea_neg)) 
      {
          $_SESSION['linea_neg'] = $linea_neg;
          nm_limpa_str_solicitar_RQ_new($_SESSION["linea_neg"]);
      }
      if (isset($par_tipo_art)) 
      {
          $_SESSION['par_tipo_art'] = $par_tipo_art;
          nm_limpa_str_solicitar_RQ_new($_SESSION["par_tipo_art"]);
      }
      if (isset($tipo_restaurante)) 
      {
          $_SESSION['tipo_restaurante'] = $tipo_restaurante;
          nm_limpa_str_solicitar_RQ_new($_SESSION["tipo_restaurante"]);
      }
      if (isset($foot)) 
      {
          $_SESSION['foot'] = $foot;
          nm_limpa_str_solicitar_RQ_new($_SESSION["foot"]);
      }
      if (isset($entradalinea)) 
      {
          $_SESSION['entradalinea'] = $entradalinea;
          nm_limpa_str_solicitar_RQ_new($_SESSION["entradalinea"]);
      }
      if (isset($head)) 
      {
          $_SESSION['head'] = $head;
          nm_limpa_str_solicitar_RQ_new($_SESSION["head"]);
      }
      if (isset($sqlcc)) 
      {
          $_SESSION['sqlcc'] = $sqlcc;
          nm_limpa_str_solicitar_RQ_new($_SESSION["sqlcc"]);
      }
      if (isset($entrada_select)) 
      {
          $_SESSION['entrada_select'] = $entrada_select;
          nm_limpa_str_solicitar_RQ_new($_SESSION["entrada_select"]);
      }
      if (isset($usr_centrocostos)) 
      {
          $_SESSION['usr_centrocostos'] = $usr_centrocostos;
          nm_limpa_str_solicitar_RQ_new($_SESSION["usr_centrocostos"]);
      }
      if (isset($modulo)) 
      {
          $_SESSION['modulo'] = $modulo;
          nm_limpa_str_solicitar_RQ_new($_SESSION["modulo"]);
      }
      if (isset($total_chked)) 
      {
          $_SESSION['total_chked'] = $total_chked;
          nm_limpa_str_solicitar_RQ_new($_SESSION["total_chked"]);
      }
      if (isset($filtros)) 
      {
          $_SESSION['filtros'] = $filtros;
          nm_limpa_str_solicitar_RQ_new($_SESSION["filtros"]);
      }
      if (isset($i)) 
      {
          $_SESSION['i'] = $i;
          nm_limpa_str_solicitar_RQ_new($_SESSION["i"]);
      }
      if (isset($usr_login)) 
      {
          $_SESSION['usr_login'] = $usr_login;
          nm_limpa_str_solicitar_RQ_new($_SESSION["usr_login"]);
      }
      if (isset($usr_empresa)) 
      {
          $_SESSION['usr_empresa'] = $usr_empresa;
          nm_limpa_str_solicitar_RQ_new($_SESSION["usr_empresa"]);
      }
      if (isset($total_nuevo)) 
      {
          $_SESSION['total_nuevo'] = $total_nuevo;
          nm_limpa_str_solicitar_RQ_new($_SESSION["total_nuevo"]);
      }
      $this->Use_phpspreadsheet = (phpversion() >=  "7.3.9" && is_dir($this->Ini->path_third . '/phpspreadsheet')) ? true : false;
      $this->Xls_tot_col = 0;
      $this->Xls_row     = 0;
      $dir_raiz          = strrpos($_SERVER['PHP_SELF'],"/") ;  
      $dir_raiz          = substr($_SERVER['PHP_SELF'], 0, $dir_raiz + 1) ;  
      $this->nm_location = $this->Ini->sc_protocolo . $this->Ini->server . $dir_raiz; 
      if (!$_SESSION['sc_session'][$this->Ini->sc_page]['solicitar_RQ_new']['embutida'])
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
      $this->groupby_show = "N";
      if (isset($_REQUEST['nmgp_tot_xls']) && !empty($_REQUEST['nmgp_tot_xls']))
      {
          $this->groupby_show = $_REQUEST['nmgp_tot_xls'];
      }
      $this->Xls_col      = 0;
      $this->Tem_xls_res  = false;
      $this->Xls_password = "";
      $this->nm_data      = new nm_data("es");
      if (!$_SESSION['sc_session'][$this->Ini->sc_page]['solicitar_RQ_new']['embutida'])
      { 
          $this->Tem_xls_res  = true;
          if (isset($_REQUEST['SC_module_export']) && $_REQUEST['SC_module_export'] != "")
          { 
              $this->Tem_xls_res = (strpos(" " . $_REQUEST['SC_module_export'], "resume") !== false || strpos(" " . $_REQUEST['SC_module_export'], "chart") !== false) ? true : false;
          } 
          if ($_SESSION['sc_session'][$this->Ini->sc_page]['solicitar_RQ_new']['SC_Ind_Groupby'] == "sc_free_total")
          {
              $this->Tem_xls_res  = false;
          }
          if ($_SESSION['sc_session'][$this->Ini->sc_page]['solicitar_RQ_new']['SC_Ind_Groupby'] == "sc_free_group_by" && empty($_SESSION['sc_session'][$this->Ini->sc_page]['solicitar_RQ_new']['SC_Gb_Free_cmp']))
          {
              $this->Tem_xls_res  = false;
          }
          if (!is_file($this->Ini->root . $this->Ini->path_link . "solicitar_RQ_new/solicitar_RQ_new_res_xls.class.php"))
          {
              $this->Tem_xls_res  = false;
          }
          if ($this->Tem_xls_res)
          { 
              require_once($this->Ini->path_aplicacao . "solicitar_RQ_new_res_xls.class.php");
              $this->Res_xls = new solicitar_RQ_new_res_xls();
              $this->prep_modulos("Res_xls");
          } 
          $this->Arquivo    = "sc_xls";
          $this->Arquivo   .= "_" . date("YmdHis") . "_" . rand(0, 1000);
          $this->Arq_zip    = $this->Arquivo . "_solicitar_RQ_new.zip";
          $this->Arquivo   .= "_solicitar_RQ_new" . $this->Xls_tp;
          $this->Tit_doc    = "solicitar_RQ_new" . $this->Xls_tp;
          $this->Tit_zip    = "solicitar_RQ_new.zip";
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
      require_once($this->Ini->path_aplicacao . "solicitar_RQ_new_total.class.php"); 
      $this->Tot = new solicitar_RQ_new_total($this->Ini->sc_page);
      $this->prep_modulos("Tot");
      $Gb_geral = "quebra_geral_" . $_SESSION['sc_session'][$this->Ini->sc_page]['solicitar_RQ_new']['SC_Ind_Groupby'];
      $this->Tot->$Gb_geral();
      $this->count_ger = $_SESSION['sc_session'][$this->Ini->sc_page]['solicitar_RQ_new']['tot_geral'][1];
      if (!$_SESSION['sc_session'][$this->Ini->sc_page]['solicitar_RQ_new']['embutida'] && !$this->Ini->sc_export_ajax) {
          require_once($this->Ini->path_lib_php . "/sc_progress_bar.php");
          $this->pb = new scProgressBar();
          $this->pb->setRoot($this->Ini->root);
          $this->pb->setDir($_SESSION['scriptcase']['solicitar_RQ_new']['glo_nm_path_imag_temp'] . "/");
          $this->pb->setProgressbarMd5($_GET['pbmd5']);
          $this->pb->initialize();
          $this->pb->setReturnUrl("./");
          $this->pb->setReturnOption($_SESSION['sc_session'][$this->Ini->sc_page]['solicitar_RQ_new']['xls_return']);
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
      if (isset($_SESSION['scriptcase']['sc_apl_conf']['solicitar_RQ_new']['field_display']) && !empty($_SESSION['scriptcase']['sc_apl_conf']['solicitar_RQ_new']['field_display']))
      {
          foreach ($_SESSION['scriptcase']['sc_apl_conf']['solicitar_RQ_new']['field_display'] as $NM_cada_field => $NM_cada_opc)
          {
              $this->NM_cmp_hidden[$NM_cada_field] = $NM_cada_opc;
          }
      }
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['solicitar_RQ_new']['usr_cmp_sel']) && !empty($_SESSION['sc_session'][$this->Ini->sc_page]['solicitar_RQ_new']['usr_cmp_sel']))
      {
          foreach ($_SESSION['sc_session'][$this->Ini->sc_page]['solicitar_RQ_new']['usr_cmp_sel'] as $NM_cada_field => $NM_cada_opc)
          {
              $this->NM_cmp_hidden[$NM_cada_field] = $NM_cada_opc;
          }
      }
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['solicitar_RQ_new']['php_cmp_sel']) && !empty($_SESSION['sc_session'][$this->Ini->sc_page]['solicitar_RQ_new']['php_cmp_sel']))
      {
          foreach ($_SESSION['sc_session'][$this->Ini->sc_page]['solicitar_RQ_new']['php_cmp_sel'] as $NM_cada_field => $NM_cada_opc)
          {
              $this->NM_cmp_hidden[$NM_cada_field] = $NM_cada_opc;
          }
      }
      foreach ($_SESSION['sc_session'][$this->Ini->sc_page]['solicitar_RQ_new']['field_order'] as $Cada_cmp)
      {
          if (!isset($this->NM_cmp_hidden[$Cada_cmp]) || $this->NM_cmp_hidden[$Cada_cmp] != "off")
          {
              $this->Xls_tot_col++;
          }
      }
      $this->sc_where_orig   = $_SESSION['sc_session'][$this->Ini->sc_page]['solicitar_RQ_new']['where_orig'];
      $this->sc_where_atual  = $_SESSION['sc_session'][$this->Ini->sc_page]['solicitar_RQ_new']['where_pesq'];
      $this->sc_where_filtro = $_SESSION['sc_session'][$this->Ini->sc_page]['solicitar_RQ_new']['where_pesq_filtro'];
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['solicitar_RQ_new']['campos_busca']) && !empty($_SESSION['sc_session'][$this->Ini->sc_page]['solicitar_RQ_new']['campos_busca']))
      { 
          $Busca_temp = $_SESSION['sc_session'][$this->Ini->sc_page]['solicitar_RQ_new']['campos_busca'];
          if ($_SESSION['scriptcase']['charset'] != "UTF-8")
          {
              $Busca_temp = NM_conv_charset($Busca_temp, $_SESSION['scriptcase']['charset'], "UTF-8");
          }
          $this->idarticulo = $Busca_temp['idarticulo']; 
          $tmp_pos = strpos($this->idarticulo, "##@@");
          if ($tmp_pos !== false && !is_array($this->idarticulo))
          {
              $this->idarticulo = substr($this->idarticulo, 0, $tmp_pos);
          }
          $this->marca = $Busca_temp['marca']; 
          $tmp_pos = strpos($this->marca, "##@@");
          if ($tmp_pos !== false && !is_array($this->marca))
          {
              $this->marca = substr($this->marca, 0, $tmp_pos);
          }
          $this->grupo = $Busca_temp['grupo']; 
          $tmp_pos = strpos($this->grupo, "##@@");
          if ($tmp_pos !== false && !is_array($this->grupo))
          {
              $this->grupo = substr($this->grupo, 0, $tmp_pos);
          }
          $this->subgrupo = $Busca_temp['subgrupo']; 
          $tmp_pos = strpos($this->subgrupo, "##@@");
          if ($tmp_pos !== false && !is_array($this->subgrupo))
          {
              $this->subgrupo = substr($this->subgrupo, 0, $tmp_pos);
          }
      } 
      $this->nm_where_dinamico = "";
      $_SESSION['scriptcase']['solicitar_RQ_new']['contr_erro'] = 'on';
if (!isset($_SESSION['i'])) {$_SESSION['i'] = "";}
if (!isset($this->sc_temp_i)) {$this->sc_temp_i = (isset($_SESSION['i'])) ? $_SESSION['i'] : "";}
if (!isset($_SESSION['filtros'])) {$_SESSION['filtros'] = "";}
if (!isset($this->sc_temp_filtros)) {$this->sc_temp_filtros = (isset($_SESSION['filtros'])) ? $_SESSION['filtros'] : "";}
if (!isset($_SESSION['total_chked'])) {$_SESSION['total_chked'] = "";}
if (!isset($this->sc_temp_total_chked)) {$this->sc_temp_total_chked = (isset($_SESSION['total_chked'])) ? $_SESSION['total_chked'] : "";}
if (!isset($_SESSION['modulo'])) {$_SESSION['modulo'] = "";}
if (!isset($this->sc_temp_modulo)) {$this->sc_temp_modulo = (isset($_SESSION['modulo'])) ? $_SESSION['modulo'] : "";}
  $_SESSION['scriptcase']['solicitar_RQ_new']['contr_erro']='off';

if($this->sc_temp_modulo==2){
	$this->NM_cmp_hidden["costo_p"] = "off";if (!isset($this->NM_ajax_event) || !$this->NM_ajax_event) {$_SESSION['sc_session'][$this->Ini->sc_page]['solicitar_RQ_new']['php_cmp_sel']["costo_p"] = "off"; }
	$this->NM_cmp_hidden["mes1"] = "off";if (!isset($this->NM_ajax_event) || !$this->NM_ajax_event) {$_SESSION['sc_session'][$this->Ini->sc_page]['solicitar_RQ_new']['php_cmp_sel']["mes1"] = "off"; }
	$this->NM_cmp_hidden["mes2"] = "off";if (!isset($this->NM_ajax_event) || !$this->NM_ajax_event) {$_SESSION['sc_session'][$this->Ini->sc_page]['solicitar_RQ_new']['php_cmp_sel']["mes2"] = "off"; }
	
}	
	
	



$this->sc_temp_i = 0;
$this->sc_temp_total_chked = array();


$temp=$this->sc_where_filtro ;
if(!empty ($temp))
	$this->sc_temp_filtros=" and $temp";
else
	$this->sc_temp_filtros=" ";
if (isset($this->sc_temp_modulo)) {$_SESSION['modulo'] = $this->sc_temp_modulo;}
if (isset($this->sc_temp_total_chked)) {$_SESSION['total_chked'] = $this->sc_temp_total_chked;}
if (isset($this->sc_temp_filtros)) {$_SESSION['filtros'] = $this->sc_temp_filtros;}
if (isset($this->sc_temp_i)) {$_SESSION['i'] = $this->sc_temp_i;}
$_SESSION['scriptcase']['solicitar_RQ_new']['contr_erro'] = 'off'; 
      if  (!empty($this->nm_where_dinamico)) 
      {   
          $_SESSION['sc_session'][$this->Ini->sc_page]['solicitar_RQ_new']['where_pesq'] .= $this->nm_where_dinamico;
      }   
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['solicitar_RQ_new']['xls_name']))
      {
          $Pos = strrpos($_SESSION['sc_session'][$this->Ini->sc_page]['solicitar_RQ_new']['xls_name'], ".");
          if ($Pos === false) {
              $_SESSION['sc_session'][$this->Ini->sc_page]['solicitar_RQ_new']['xls_name'] .= $this->Xls_tp;
          }
          $this->Arquivo = $_SESSION['sc_session'][$this->Ini->sc_page]['solicitar_RQ_new']['xls_name'];
          $this->Arq_zip = $_SESSION['sc_session'][$this->Ini->sc_page]['solicitar_RQ_new']['xls_name'];
          $this->Tit_doc = $_SESSION['sc_session'][$this->Ini->sc_page]['solicitar_RQ_new']['xls_name'];
          $Pos = strrpos($_SESSION['sc_session'][$this->Ini->sc_page]['solicitar_RQ_new']['xls_name'], ".");
          if ($Pos !== false) {
              $this->Arq_zip = substr($_SESSION['sc_session'][$this->Ini->sc_page]['solicitar_RQ_new']['xls_name'], 0, $Pos);
          }
          $this->Arq_zip .= ".zip";
          $this->Tit_zip  = $this->Arq_zip;
          unset($_SESSION['sc_session'][$this->Ini->sc_page]['solicitar_RQ_new']['xls_name']);
          $this->Xls_f = $this->Ini->root . $this->Ini->path_imag_temp . "/" . $this->Arquivo;
          $this->Zip_f = $this->Ini->root . $this->Ini->path_imag_temp . "/" . $this->Arq_zip;
      }
      $this->arr_export = array('label' => array(), 'lines' => array());
      $this->arr_span   = array();

      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['solicitar_RQ_new']['embutida_label']) && $_SESSION['sc_session'][$this->Ini->sc_page]['solicitar_RQ_new']['embutida_label'])
      { 
          $this->count_span = 0;
          $this->Xls_row++;
          $this->proc_label();
          $_SESSION['scriptcase']['export_return'] = $this->arr_export;
          return;
      } 
      $this->nm_field_dinamico = array();
      $this->nm_order_dinamico = array();
      $nmgp_select_count = "SELECT count(*) AS countTest from (SELECT      idarticulo,     LPAD(referencia_anter,6,'0') as ref,     articulo.nombre,     marca,     cantidad,     centrocost,     unidad as und,    COALESCE( (select COALESCE(e.costoprom,0) from exist_cc_consolidado as e where e.centro_costo=" . $_SESSION['sede_centro_costos'] . " and e.articulo =  idarticulo), 0) as costo_p,     ultimo_costo,     grupo,     subgrupo,    COALESCE( (select COALESCE(f.cantidad,0) from exist_cc_consolidado as f  where f.centro_costo=" . $_SESSION['sede_centro_costos'] . " and f.articulo =     idarticulo), 0) as cant,    COALESCE((SELECT SUM(acpt.cantidad) FROM articulo_cantidades_pendientes_tmp as acpt WHERE acpt.articulo_id = idarticulo AND acpt.centro_costo = " . $_SESSION['sede_centro_costos'] . ") +    (SELECT COALESCE(SUM(o.cant_pendiente),0) FROM detalle_orden_compra o JOIN orden_compra p ON (p.id=o.id_ordenc) WHERE o.articulo=idarticulo AND     p.destino = " . $_SESSION['sede_centro_costos'] . " AND o.cant_pendiente>0) , 0) as pendiente,    COALESCE( (select ult_fecha_compra from exist_cc_consolidado as e where e.centro_costo=" . $_SESSION['sede_centro_costos'] . " and e.articulo =  idarticulo), '0000-00-00 00:00:00') as fec_ultma FROM      articulo where      estado =0 and centrocost=" . $_SESSION['linea_neg'] . "  and tipo_articulo=" . $_SESSION['par_tipo_art'] . " and tipo_art_restaurante = " . $_SESSION['tipo_restaurante'] . " and kit_inventario = 0 and es_equivalente = 0 and 	art_descontinuado=0   ) nm_sel_esp"; 
      if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_sybase))
      { 
          $nmgp_select = "SELECT ref, nombre, marca, grupo, subgrupo, und, costo_p, cantidad, cant, pendiente, fec_ultma, idarticulo from (SELECT      idarticulo,     LPAD(referencia_anter,6,'0') as ref,     articulo.nombre,     marca,     cantidad,     centrocost,     unidad as und,    COALESCE( (select COALESCE(e.costoprom,0) from exist_cc_consolidado as e where e.centro_costo=" . $_SESSION['sede_centro_costos'] . " and e.articulo =  idarticulo), 0) as costo_p,     ultimo_costo,     grupo,     subgrupo,    COALESCE( (select COALESCE(f.cantidad,0) from exist_cc_consolidado as f  where f.centro_costo=" . $_SESSION['sede_centro_costos'] . " and f.articulo =     idarticulo), 0) as cant,    COALESCE((SELECT SUM(acpt.cantidad) FROM articulo_cantidades_pendientes_tmp as acpt WHERE acpt.articulo_id = idarticulo AND acpt.centro_costo = " . $_SESSION['sede_centro_costos'] . ") +    (SELECT COALESCE(SUM(o.cant_pendiente),0) FROM detalle_orden_compra o JOIN orden_compra p ON (p.id=o.id_ordenc) WHERE o.articulo=idarticulo AND     p.destino = " . $_SESSION['sede_centro_costos'] . " AND o.cant_pendiente>0) , 0) as pendiente,    COALESCE( (select ult_fecha_compra from exist_cc_consolidado as e where e.centro_costo=" . $_SESSION['sede_centro_costos'] . " and e.articulo =  idarticulo), '0000-00-00 00:00:00') as fec_ultma FROM      articulo where      estado =0 and centrocost=" . $_SESSION['linea_neg'] . "  and tipo_articulo=" . $_SESSION['par_tipo_art'] . " and tipo_art_restaurante = " . $_SESSION['tipo_restaurante'] . " and kit_inventario = 0 and es_equivalente = 0 and 	art_descontinuado=0   ) nm_sel_esp"; 
      } 
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mysql))
      { 
          $nmgp_select = "SELECT ref, nombre, marca, grupo, subgrupo, und, costo_p, cantidad, cant, pendiente, fec_ultma, idarticulo from (SELECT      idarticulo,     LPAD(referencia_anter,6,'0') as ref,     articulo.nombre,     marca,     cantidad,     centrocost,     unidad as und,    COALESCE( (select COALESCE(e.costoprom,0) from exist_cc_consolidado as e where e.centro_costo=" . $_SESSION['sede_centro_costos'] . " and e.articulo =  idarticulo), 0) as costo_p,     ultimo_costo,     grupo,     subgrupo,    COALESCE( (select COALESCE(f.cantidad,0) from exist_cc_consolidado as f  where f.centro_costo=" . $_SESSION['sede_centro_costos'] . " and f.articulo =     idarticulo), 0) as cant,    COALESCE((SELECT SUM(acpt.cantidad) FROM articulo_cantidades_pendientes_tmp as acpt WHERE acpt.articulo_id = idarticulo AND acpt.centro_costo = " . $_SESSION['sede_centro_costos'] . ") +    (SELECT COALESCE(SUM(o.cant_pendiente),0) FROM detalle_orden_compra o JOIN orden_compra p ON (p.id=o.id_ordenc) WHERE o.articulo=idarticulo AND     p.destino = " . $_SESSION['sede_centro_costos'] . " AND o.cant_pendiente>0) , 0) as pendiente,    COALESCE( (select ult_fecha_compra from exist_cc_consolidado as e where e.centro_costo=" . $_SESSION['sede_centro_costos'] . " and e.articulo =  idarticulo), '0000-00-00 00:00:00') as fec_ultma FROM      articulo where      estado =0 and centrocost=" . $_SESSION['linea_neg'] . "  and tipo_articulo=" . $_SESSION['par_tipo_art'] . " and tipo_art_restaurante = " . $_SESSION['tipo_restaurante'] . " and kit_inventario = 0 and es_equivalente = 0 and 	art_descontinuado=0   ) nm_sel_esp"; 
      } 
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
      { 
          $nmgp_select = "SELECT ref, nombre, marca, grupo, subgrupo, und, costo_p, cantidad, cant, pendiente, fec_ultma, idarticulo from (SELECT      idarticulo,     LPAD(referencia_anter,6,'0') as ref,     articulo.nombre,     marca,     cantidad,     centrocost,     unidad as und,    COALESCE( (select COALESCE(e.costoprom,0) from exist_cc_consolidado as e where e.centro_costo=" . $_SESSION['sede_centro_costos'] . " and e.articulo =  idarticulo), 0) as costo_p,     ultimo_costo,     grupo,     subgrupo,    COALESCE( (select COALESCE(f.cantidad,0) from exist_cc_consolidado as f  where f.centro_costo=" . $_SESSION['sede_centro_costos'] . " and f.articulo =     idarticulo), 0) as cant,    COALESCE((SELECT SUM(acpt.cantidad) FROM articulo_cantidades_pendientes_tmp as acpt WHERE acpt.articulo_id = idarticulo AND acpt.centro_costo = " . $_SESSION['sede_centro_costos'] . ") +    (SELECT COALESCE(SUM(o.cant_pendiente),0) FROM detalle_orden_compra o JOIN orden_compra p ON (p.id=o.id_ordenc) WHERE o.articulo=idarticulo AND     p.destino = " . $_SESSION['sede_centro_costos'] . " AND o.cant_pendiente>0) , 0) as pendiente,    COALESCE( (select ult_fecha_compra from exist_cc_consolidado as e where e.centro_costo=" . $_SESSION['sede_centro_costos'] . " and e.articulo =  idarticulo), '0000-00-00 00:00:00') as fec_ultma FROM      articulo where      estado =0 and centrocost=" . $_SESSION['linea_neg'] . "  and tipo_articulo=" . $_SESSION['par_tipo_art'] . " and tipo_art_restaurante = " . $_SESSION['tipo_restaurante'] . " and kit_inventario = 0 and es_equivalente = 0 and 	art_descontinuado=0   ) nm_sel_esp"; 
      } 
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_oracle))
      { 
          $nmgp_select = "SELECT ref, nombre, marca, grupo, subgrupo, und, costo_p, cantidad, cant, pendiente, fec_ultma, idarticulo from (SELECT      idarticulo,     LPAD(referencia_anter,6,'0') as ref,     articulo.nombre,     marca,     cantidad,     centrocost,     unidad as und,    COALESCE( (select COALESCE(e.costoprom,0) from exist_cc_consolidado as e where e.centro_costo=" . $_SESSION['sede_centro_costos'] . " and e.articulo =  idarticulo), 0) as costo_p,     ultimo_costo,     grupo,     subgrupo,    COALESCE( (select COALESCE(f.cantidad,0) from exist_cc_consolidado as f  where f.centro_costo=" . $_SESSION['sede_centro_costos'] . " and f.articulo =     idarticulo), 0) as cant,    COALESCE((SELECT SUM(acpt.cantidad) FROM articulo_cantidades_pendientes_tmp as acpt WHERE acpt.articulo_id = idarticulo AND acpt.centro_costo = " . $_SESSION['sede_centro_costos'] . ") +    (SELECT COALESCE(SUM(o.cant_pendiente),0) FROM detalle_orden_compra o JOIN orden_compra p ON (p.id=o.id_ordenc) WHERE o.articulo=idarticulo AND     p.destino = " . $_SESSION['sede_centro_costos'] . " AND o.cant_pendiente>0) , 0) as pendiente,    COALESCE( (select ult_fecha_compra from exist_cc_consolidado as e where e.centro_costo=" . $_SESSION['sede_centro_costos'] . " and e.articulo =  idarticulo), '0000-00-00 00:00:00') as fec_ultma FROM      articulo where      estado =0 and centrocost=" . $_SESSION['linea_neg'] . "  and tipo_articulo=" . $_SESSION['par_tipo_art'] . " and tipo_art_restaurante = " . $_SESSION['tipo_restaurante'] . " and kit_inventario = 0 and es_equivalente = 0 and 	art_descontinuado=0   ) nm_sel_esp"; 
       } 
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_informix))
      { 
          $nmgp_select = "SELECT ref, nombre, marca, grupo, subgrupo, und, costo_p, cantidad, cant, pendiente, fec_ultma, idarticulo from (SELECT      idarticulo,     LPAD(referencia_anter,6,'0') as ref,     articulo.nombre,     marca,     cantidad,     centrocost,     unidad as und,    COALESCE( (select COALESCE(e.costoprom,0) from exist_cc_consolidado as e where e.centro_costo=" . $_SESSION['sede_centro_costos'] . " and e.articulo =  idarticulo), 0) as costo_p,     ultimo_costo,     grupo,     subgrupo,    COALESCE( (select COALESCE(f.cantidad,0) from exist_cc_consolidado as f  where f.centro_costo=" . $_SESSION['sede_centro_costos'] . " and f.articulo =     idarticulo), 0) as cant,    COALESCE((SELECT SUM(acpt.cantidad) FROM articulo_cantidades_pendientes_tmp as acpt WHERE acpt.articulo_id = idarticulo AND acpt.centro_costo = " . $_SESSION['sede_centro_costos'] . ") +    (SELECT COALESCE(SUM(o.cant_pendiente),0) FROM detalle_orden_compra o JOIN orden_compra p ON (p.id=o.id_ordenc) WHERE o.articulo=idarticulo AND     p.destino = " . $_SESSION['sede_centro_costos'] . " AND o.cant_pendiente>0) , 0) as pendiente,    COALESCE( (select ult_fecha_compra from exist_cc_consolidado as e where e.centro_costo=" . $_SESSION['sede_centro_costos'] . " and e.articulo =  idarticulo), '0000-00-00 00:00:00') as fec_ultma FROM      articulo where      estado =0 and centrocost=" . $_SESSION['linea_neg'] . "  and tipo_articulo=" . $_SESSION['par_tipo_art'] . " and tipo_art_restaurante = " . $_SESSION['tipo_restaurante'] . " and kit_inventario = 0 and es_equivalente = 0 and 	art_descontinuado=0   ) nm_sel_esp"; 
       } 
      else 
      { 
          $nmgp_select = "SELECT ref, nombre, marca, grupo, subgrupo, und, costo_p, cantidad, cant, pendiente, fec_ultma, idarticulo from (SELECT      idarticulo,     LPAD(referencia_anter,6,'0') as ref,     articulo.nombre,     marca,     cantidad,     centrocost,     unidad as und,    COALESCE( (select COALESCE(e.costoprom,0) from exist_cc_consolidado as e where e.centro_costo=" . $_SESSION['sede_centro_costos'] . " and e.articulo =  idarticulo), 0) as costo_p,     ultimo_costo,     grupo,     subgrupo,    COALESCE( (select COALESCE(f.cantidad,0) from exist_cc_consolidado as f  where f.centro_costo=" . $_SESSION['sede_centro_costos'] . " and f.articulo =     idarticulo), 0) as cant,    COALESCE((SELECT SUM(acpt.cantidad) FROM articulo_cantidades_pendientes_tmp as acpt WHERE acpt.articulo_id = idarticulo AND acpt.centro_costo = " . $_SESSION['sede_centro_costos'] . ") +    (SELECT COALESCE(SUM(o.cant_pendiente),0) FROM detalle_orden_compra o JOIN orden_compra p ON (p.id=o.id_ordenc) WHERE o.articulo=idarticulo AND     p.destino = " . $_SESSION['sede_centro_costos'] . " AND o.cant_pendiente>0) , 0) as pendiente,    COALESCE( (select ult_fecha_compra from exist_cc_consolidado as e where e.centro_costo=" . $_SESSION['sede_centro_costos'] . " and e.articulo =  idarticulo), '0000-00-00 00:00:00') as fec_ultma FROM      articulo where      estado =0 and centrocost=" . $_SESSION['linea_neg'] . "  and tipo_articulo=" . $_SESSION['par_tipo_art'] . " and tipo_art_restaurante = " . $_SESSION['tipo_restaurante'] . " and kit_inventario = 0 and es_equivalente = 0 and 	art_descontinuado=0   ) nm_sel_esp"; 
      } 
      $nmgp_select .= " " . $_SESSION['sc_session'][$this->Ini->sc_page]['solicitar_RQ_new']['where_pesq'];
      $nmgp_select_count .= " " . $_SESSION['sc_session'][$this->Ini->sc_page]['solicitar_RQ_new']['where_pesq'];
      $nmgp_order_by = $_SESSION['sc_session'][$this->Ini->sc_page]['solicitar_RQ_new']['order_grid'];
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
         $this->ref = $rs->fields[0] ;  
         $this->nombre = $rs->fields[1] ;  
         $this->marca = $rs->fields[2] ;  
         $this->marca = (string)$this->marca;
         $this->grupo = $rs->fields[3] ;  
         $this->grupo = (string)$this->grupo;
         $this->subgrupo = $rs->fields[4] ;  
         $this->subgrupo = (string)$this->subgrupo;
         $this->und = $rs->fields[5] ;  
         $this->und = (string)$this->und;
         $this->costo_p = $rs->fields[6] ;  
         $this->costo_p = (strpos(strtolower($this->costo_p), "e")) ? (float)$this->costo_p : $this->costo_p; 
         $this->costo_p = (string)$this->costo_p;
         $this->cantidad = $rs->fields[7] ;  
         $this->cantidad = (strpos(strtolower($this->cantidad), "e")) ? (float)$this->cantidad : $this->cantidad; 
         $this->cantidad = (string)$this->cantidad;
         $this->cant = $rs->fields[8] ;  
         $this->cant = (strpos(strtolower($this->cant), "e")) ? (float)$this->cant : $this->cant; 
         $this->cant = (string)$this->cant;
         $this->pendiente = $rs->fields[9] ;  
         $this->pendiente = (strpos(strtolower($this->pendiente), "e")) ? (float)$this->pendiente : $this->pendiente; 
         $this->pendiente = (string)$this->pendiente;
         $this->fec_ultma = $rs->fields[10] ;  
         $this->idarticulo = $rs->fields[11] ;  
         $this->idarticulo = (string)$this->idarticulo;
   $_SESSION['scriptcase']['solicitar_RQ_new']['contr_erro'] = 'on';
  ?>
<link rel="stylesheet" type="text/css" href="<?php echo sc_url_library('prj', 'paceJS', 'pace/themes/blue/pace-theme-center-circle.css'); ?>" />

<script data_pace-options='{"ghosTime", 2000}' src="<?php echo sc_url_library('prj', 'paceJS','pace/pace.js');?>"></script>

<?php
$_SESSION['scriptcase']['solicitar_RQ_new']['contr_erro'] = 'off';
      }
      $this->SC_seq_register = 0;
      $prim_reg = true;
      $prim_gb  = true;
      $nm_houve_quebra = "N";
      $PB_tot = (isset($this->count_ger) && $this->count_ger > 0) ? "/" . $this->count_ger : "";
      while (!$rs->EOF)
      {
         $this->SC_seq_register++;
         $prim_reg = false;
         if (!$_SESSION['sc_session'][$this->Ini->sc_page]['solicitar_RQ_new']['embutida'] && !$this->Ini->sc_export_ajax) {
             $Mens_bar = NM_charset_to_utf8($this->Ini->Nm_lang['lang_othr_prcs']);
             $this->pb->setProgressbarMessage($Mens_bar . ": " . $this->SC_seq_register . $PB_tot);
             $this->pb->addSteps(1);
         }
         $this->Xls_col = 0;
         $this->Xls_row++;
         $this->ref = $rs->fields[0] ;  
         $this->nombre = $rs->fields[1] ;  
         $this->marca = $rs->fields[2] ;  
         $this->marca = (string)$this->marca;
         $this->grupo = $rs->fields[3] ;  
         $this->grupo = (string)$this->grupo;
         $this->subgrupo = $rs->fields[4] ;  
         $this->subgrupo = (string)$this->subgrupo;
         $this->und = $rs->fields[5] ;  
         $this->und = (string)$this->und;
         $this->costo_p = $rs->fields[6] ;  
         $this->costo_p = (strpos(strtolower($this->costo_p), "e")) ? (float)$this->costo_p : $this->costo_p; 
         $this->costo_p = (string)$this->costo_p;
         $this->cantidad = $rs->fields[7] ;  
         $this->cantidad = (strpos(strtolower($this->cantidad), "e")) ? (float)$this->cantidad : $this->cantidad; 
         $this->cantidad = (string)$this->cantidad;
         $this->cant = $rs->fields[8] ;  
         $this->cant = (strpos(strtolower($this->cant), "e")) ? (float)$this->cant : $this->cant; 
         $this->cant = (string)$this->cant;
         $this->pendiente = $rs->fields[9] ;  
         $this->pendiente = (strpos(strtolower($this->pendiente), "e")) ? (float)$this->pendiente : $this->pendiente; 
         $this->pendiente = (string)$this->pendiente;
         $this->fec_ultma = $rs->fields[10] ;  
         $this->idarticulo = $rs->fields[11] ;  
         $this->idarticulo = (string)$this->idarticulo;
     if ($this->groupby_show == "S") {
         if ($_SESSION['sc_session'][$this->Ini->sc_page]['solicitar_RQ_new']['embutida'])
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
         if ($_SESSION['sc_session'][$this->Ini->sc_page]['solicitar_RQ_new']['embutida'])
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
     $prim_gb = false;
     $nm_houve_quebra = "N";
         //----- lookup - marca
         $this->look_marca = $this->marca; 
         $this->Lookup->lookup_marca($this->look_marca, $this->marca) ; 
         $this->look_marca = ($this->look_marca == "&nbsp;") ? "" : $this->look_marca; 
         //----- lookup - grupo
         $this->look_grupo = $this->grupo; 
         $this->Lookup->lookup_grupo($this->look_grupo, $this->grupo) ; 
         $this->look_grupo = ($this->look_grupo == "&nbsp;") ? "" : $this->look_grupo; 
         //----- lookup - subgrupo
         $this->look_subgrupo = $this->subgrupo; 
         $this->Lookup->lookup_subgrupo($this->look_subgrupo, $this->subgrupo) ; 
         $this->look_subgrupo = ($this->look_subgrupo == "&nbsp;") ? "" : $this->look_subgrupo; 
         //----- lookup - und
         $this->look_und = $this->und; 
         $this->Lookup->lookup_und($this->look_und, $this->und) ; 
         $this->look_und = ($this->look_und == "&nbsp;") ? "" : $this->look_und; 
         $this->sc_proc_grid = true; 
         $_SESSION['scriptcase']['solicitar_RQ_new']['contr_erro'] = 'on';
if (!isset($_SESSION['sede_centro_costos'])) {$_SESSION['sede_centro_costos'] = "";}
if (!isset($this->sc_temp_sede_centro_costos)) {$this->sc_temp_sede_centro_costos = (isset($_SESSION['sede_centro_costos'])) ? $_SESSION['sede_centro_costos'] : "";}
  $_SESSION['scriptcase']['solicitar_RQ_new']['contr_erro']='off';
$this->stock =0;


 
      $nm_select = "
	SELECT 
		IF(ROUND((SELECT ((COALESCE(SUM(acvt.cantidad),0) / (select meses_sugerido from empresa_matriz)) * 
		(select factor_seguridad from empresa_matriz)) AS sug 
	FROM 
		articulo_cantidades_vendidas_tmp acvt
	WHERE 
		acvt.articulo_id = $this->idarticulo   AND acvt.centro_costo= $this->sc_temp_sede_centro_costos and acvt.fecha >= (CURDATE() - INTERVAL (select meses_sugerido*periodo_dias from empresa_matriz) DAY)) - $this->cant   - $this->pendiente  ) <=0 , 0 , ROUND((SELECT ((COALESCE(SUM(acvt2.cantidad),0) / (select meses_sugerido from empresa_matriz)) * (select factor_seguridad from empresa_matriz)) FROM articulo_cantidades_vendidas_tmp acvt2 WHERE acvt2.articulo_id =$this->idarticulo   AND acvt2.centro_costo=$this->sc_temp_sede_centro_costos AND acvt2.fecha >= (CURDATE() - INTERVAL (select meses_sugerido*periodo_dias from empresa_matriz) DAY)) - $this->cant   - $this->pendiente  ))
"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->dss = array();
     if ($this->idarticulo !== "" && $this->cant !== "" && $this->pendiente !== "" && $this->idarticulo !== "" && $this->cant !== "" && $this->pendiente !== "")
     { 
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $this->dss[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->dss = false;
          $this->dss_erro = $this->Db->ErrorMsg();
      } 
     } 
;

$this->new_sug  = $this->dss[0][0] ? $this->dss[0][0] : 0;


 
      $nm_select = "SELECT b.min,b.max FROM articulo_stock as b  WHERE b.id_art =$this->idarticulo   and b.id_sede= $this->sc_temp_sede_centro_costos "; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->dss = array();
     if ($this->idarticulo !== "")
     { 
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 $SCrx->fields[0] = str_replace(',', '.', $SCrx->fields[0]);
                 $SCrx->fields[1] = str_replace(',', '.', $SCrx->fields[1]);
                 $SCrx->fields[0] = (strpos(strtolower($SCrx->fields[0]), "e")) ? (float)$SCrx->fields[0] : $SCrx->fields[0];
                 $SCrx->fields[0] = (string)$SCrx->fields[0];
                 $SCrx->fields[1] = (strpos(strtolower($SCrx->fields[1]), "e")) ? (float)$SCrx->fields[1] : $SCrx->fields[1];
                 $SCrx->fields[1] = (string)$SCrx->fields[1];
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $this->dss[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->dss = false;
          $this->dss_erro = $this->Db->ErrorMsg();
      } 
     } 
;
$stockmin=$this->dss[0][0];
$stockmax=$this->dss[0][1];

if($this->cant  < $stockmin and $stockmin > 0){
	$this->stock =$this->cant -$stockmin;
}

if($this->cant  > $stockmax and $stockmax > 0){
	$this->stock =$this->cant -$stockmax;
}




$this->mes1 =$this->mes_anterior($this->idarticulo ); 
$this->mes2 =$this->mes_actual($this->idarticulo );
if (isset($this->sc_temp_sede_centro_costos)) {$_SESSION['sede_centro_costos'] = $this->sc_temp_sede_centro_costos;}
$_SESSION['scriptcase']['solicitar_RQ_new']['contr_erro'] = 'off'; 
         foreach ($_SESSION['sc_session'][$this->Ini->sc_page]['solicitar_RQ_new']['field_order'] as $Cada_col)
         { 
            if (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off")
            { 
                if ($_SESSION['sc_session'][$this->Ini->sc_page]['solicitar_RQ_new']['embutida'])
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
         if (isset($this->NM_Row_din) && !$_SESSION['sc_session'][$this->Ini->sc_page]['solicitar_RQ_new']['embutida'])
         { 
             foreach ($this->NM_Row_din as $row => $height) 
             { 
                 $this->Nm_ActiveSheet->getRowDimension($row)->setRowHeight($height);
             } 
         } 
         $rs->MoveNext();
      }
      $this->xls_set_style();
      if ($_SESSION['sc_session'][$this->Ini->sc_page]['solicitar_RQ_new']['embutida'] && $prim_reg)
      { 
          $this->proc_label();
          $this->xls_sub_cons_copy_label($this->Xls_row);
          $nm_grid_sem_reg = $this->Ini->Nm_lang['lang_errm_empt']; 
          $nm_grid_sem_reg  = NM_charset_to_utf8($nm_grid_sem_reg);
          $this->Xls_row++;
          $this->arr_export['lines'][$this->Xls_row][1]['data']   = $nm_grid_sem_reg;
          $this->arr_export['lines'][$this->Xls_row][1]['align']  = "right";
          $this->arr_export['lines'][$this->Xls_row][1]['type']   = "char";
          $this->arr_export['lines'][$this->Xls_row][1]['format'] = "";
      }
      if (isset($this->NM_Col_din) && !$_SESSION['sc_session'][$this->Ini->sc_page]['solicitar_RQ_new']['embutida'])
      { 
          foreach ($this->NM_Col_din as $col => $width)
          { 
              $this->Nm_ActiveSheet->getColumnDimension($col)->setWidth($width / 5);
          } 
      } 
      if ($this->groupby_show == "S") {
      }
      if (!$_SESSION['sc_session'][$this->Ini->sc_page]['solicitar_RQ_new']['embutida'])
      { 
          if ($this->Tem_xls_res)
          { 
              $_SESSION['sc_session'][$this->Ini->sc_page]['solicitar_RQ_new']['xls_res_grid'] = true;
              if (!$this->Ini->sc_export_ajax) {
                  $this->PB_dif = intval ($this->PB_dif / 2);
                  $Mens_bar  = NM_charset_to_utf8($this->Ini->Nm_lang['lang_othr_prcs']);
                  $Mens_smry = NM_charset_to_utf8($this->Ini->Nm_lang['lang_othr_smry_titl']);
                  $this->pb->setProgressbarMessage($Mens_bar . ": " . $Mens_smry);
                  $this->pb->addSteps($this->PB_dif);
              }
              $this->Res_xls->monta_xls();
              if ($this->Use_phpspreadsheet) {
                  $Xls_res = \PhpOffice\PhpSpreadsheet\IOFactory::load($_SESSION['sc_session'][$this->Ini->sc_page]['solicitar_RQ_new']['xls_res_sheet']);
              }
              else {
                  $Xls_res = PHPExcel_IOFactory::load($_SESSION['sc_session'][$this->Ini->sc_page]['solicitar_RQ_new']['xls_res_sheet']);
              }
              foreach($Xls_res->getAllSheets() as $sheet)
              {
                  $this->Xls_dados->addExternalSheet($sheet);
              }
              unset($_SESSION['sc_session'][$this->Ini->sc_page]['solicitar_RQ_new']['xls_res_grid']);
              unlink($_SESSION['sc_session'][$this->Ini->sc_page]['solicitar_RQ_new']['xls_res_sheet']);
          } 
          if (!$this->Ini->sc_export_ajax) {
              $Mens_bar = NM_charset_to_utf8($this->Ini->Nm_lang['lang_btns_export_finished']);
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
              $fp = @fopen(trim(str_replace(array(".zip",'"'), array(".log",""), $Zip_f)), 'w');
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
      if(isset($_SESSION['sc_session'][$this->Ini->sc_page]['solicitar_RQ_new']['export_sel_columns']['field_order']))
      {
          $_SESSION['sc_session'][$this->Ini->sc_page]['solicitar_RQ_new']['field_order'] = $_SESSION['sc_session'][$this->Ini->sc_page]['solicitar_RQ_new']['export_sel_columns']['field_order'];
          unset($_SESSION['sc_session'][$this->Ini->sc_page]['solicitar_RQ_new']['export_sel_columns']['field_order']);
      }
      if(isset($_SESSION['sc_session'][$this->Ini->sc_page]['solicitar_RQ_new']['export_sel_columns']['usr_cmp_sel']))
      {
          $_SESSION['sc_session'][$this->Ini->sc_page]['solicitar_RQ_new']['usr_cmp_sel'] = $_SESSION['sc_session'][$this->Ini->sc_page]['solicitar_RQ_new']['export_sel_columns']['usr_cmp_sel'];
          unset($_SESSION['sc_session'][$this->Ini->sc_page]['solicitar_RQ_new']['export_sel_columns']['usr_cmp_sel']);
      }
      $rs->Close();
   }
   function proc_label()
   { 
      foreach ($_SESSION['sc_session'][$this->Ini->sc_page]['solicitar_RQ_new']['field_order'] as $Cada_col)
      { 
          $SC_Label = (isset($this->New_label['ref'])) ? $this->New_label['ref'] : "Ref"; 
          if ($Cada_col == "ref" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              $this->count_span++;
              $current_cell_ref = $this->calc_cell($this->Xls_col);
              $SC_Label = NM_charset_to_utf8($SC_Label);
              if ($_SESSION['sc_session'][$this->Ini->sc_page]['solicitar_RQ_new']['embutida'])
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
                      $this->Nm_ActiveSheet->setCellValueExplicit($current_cell_ref . $this->Xls_row, $SC_Label, \PhpOffice\PhpSpreadsheet\Cell\DataType::TYPE_STRING);
                  }
                  else {
                      $this->Nm_ActiveSheet->getStyle($current_cell_ref . $this->Xls_row)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_LEFT);
                      $this->Nm_ActiveSheet->setCellValueExplicit($current_cell_ref . $this->Xls_row, $SC_Label, PHPExcel_Cell_DataType::TYPE_STRING);
                  }
                  $this->Nm_ActiveSheet->getStyle($current_cell_ref . $this->Xls_row)->getFont()->setBold(true);
                  $this->Nm_ActiveSheet->getColumnDimension($current_cell_ref)->setAutoSize(true);
              }
              $this->Xls_col++;
          }
          $SC_Label = (isset($this->New_label['nombre'])) ? $this->New_label['nombre'] : "Nombre"; 
          if ($Cada_col == "nombre" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              $this->count_span++;
              $current_cell_ref = $this->calc_cell($this->Xls_col);
              $SC_Label = NM_charset_to_utf8($SC_Label);
              if ($_SESSION['sc_session'][$this->Ini->sc_page]['solicitar_RQ_new']['embutida'])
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
                      $this->Nm_ActiveSheet->setCellValueExplicit($current_cell_ref . $this->Xls_row, $SC_Label, \PhpOffice\PhpSpreadsheet\Cell\DataType::TYPE_STRING);
                  }
                  else {
                      $this->Nm_ActiveSheet->getStyle($current_cell_ref . $this->Xls_row)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_LEFT);
                      $this->Nm_ActiveSheet->setCellValueExplicit($current_cell_ref . $this->Xls_row, $SC_Label, PHPExcel_Cell_DataType::TYPE_STRING);
                  }
                  $this->Nm_ActiveSheet->getStyle($current_cell_ref . $this->Xls_row)->getFont()->setBold(true);
                  $this->Nm_ActiveSheet->getColumnDimension($current_cell_ref)->setAutoSize(true);
              }
              $this->Xls_col++;
          }
          $SC_Label = (isset($this->New_label['marca'])) ? $this->New_label['marca'] : "Marca"; 
          if ($Cada_col == "marca" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              $this->count_span++;
              $current_cell_ref = $this->calc_cell($this->Xls_col);
              $SC_Label = NM_charset_to_utf8($SC_Label);
              if ($_SESSION['sc_session'][$this->Ini->sc_page]['solicitar_RQ_new']['embutida'])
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
                      $this->Nm_ActiveSheet->setCellValueExplicit($current_cell_ref . $this->Xls_row, $SC_Label, \PhpOffice\PhpSpreadsheet\Cell\DataType::TYPE_STRING);
                  }
                  else {
                      $this->Nm_ActiveSheet->getStyle($current_cell_ref . $this->Xls_row)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_LEFT);
                      $this->Nm_ActiveSheet->setCellValueExplicit($current_cell_ref . $this->Xls_row, $SC_Label, PHPExcel_Cell_DataType::TYPE_STRING);
                  }
                  $this->Nm_ActiveSheet->getStyle($current_cell_ref . $this->Xls_row)->getFont()->setBold(true);
                  $this->Nm_ActiveSheet->getColumnDimension($current_cell_ref)->setAutoSize(true);
              }
              $this->Xls_col++;
          }
          $SC_Label = (isset($this->New_label['grupo'])) ? $this->New_label['grupo'] : "Grupo"; 
          if ($Cada_col == "grupo" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              $this->count_span++;
              $current_cell_ref = $this->calc_cell($this->Xls_col);
              $SC_Label = NM_charset_to_utf8($SC_Label);
              if ($_SESSION['sc_session'][$this->Ini->sc_page]['solicitar_RQ_new']['embutida'])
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
                      $this->Nm_ActiveSheet->setCellValueExplicit($current_cell_ref . $this->Xls_row, $SC_Label, \PhpOffice\PhpSpreadsheet\Cell\DataType::TYPE_STRING);
                  }
                  else {
                      $this->Nm_ActiveSheet->getStyle($current_cell_ref . $this->Xls_row)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_LEFT);
                      $this->Nm_ActiveSheet->setCellValueExplicit($current_cell_ref . $this->Xls_row, $SC_Label, PHPExcel_Cell_DataType::TYPE_STRING);
                  }
                  $this->Nm_ActiveSheet->getStyle($current_cell_ref . $this->Xls_row)->getFont()->setBold(true);
                  $this->Nm_ActiveSheet->getColumnDimension($current_cell_ref)->setAutoSize(true);
              }
              $this->Xls_col++;
          }
          $SC_Label = (isset($this->New_label['subgrupo'])) ? $this->New_label['subgrupo'] : "Subgrupo"; 
          if ($Cada_col == "subgrupo" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              $this->count_span++;
              $current_cell_ref = $this->calc_cell($this->Xls_col);
              $SC_Label = NM_charset_to_utf8($SC_Label);
              if ($_SESSION['sc_session'][$this->Ini->sc_page]['solicitar_RQ_new']['embutida'])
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
                      $this->Nm_ActiveSheet->setCellValueExplicit($current_cell_ref . $this->Xls_row, $SC_Label, \PhpOffice\PhpSpreadsheet\Cell\DataType::TYPE_STRING);
                  }
                  else {
                      $this->Nm_ActiveSheet->getStyle($current_cell_ref . $this->Xls_row)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_LEFT);
                      $this->Nm_ActiveSheet->setCellValueExplicit($current_cell_ref . $this->Xls_row, $SC_Label, PHPExcel_Cell_DataType::TYPE_STRING);
                  }
                  $this->Nm_ActiveSheet->getStyle($current_cell_ref . $this->Xls_row)->getFont()->setBold(true);
                  $this->Nm_ActiveSheet->getColumnDimension($current_cell_ref)->setAutoSize(true);
              }
              $this->Xls_col++;
          }
          $SC_Label = (isset($this->New_label['und'])) ? $this->New_label['und'] : "Und."; 
          if ($Cada_col == "und" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              $this->count_span++;
              $current_cell_ref = $this->calc_cell($this->Xls_col);
              $SC_Label = NM_charset_to_utf8($SC_Label);
              if ($_SESSION['sc_session'][$this->Ini->sc_page]['solicitar_RQ_new']['embutida'])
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
                      $this->Nm_ActiveSheet->setCellValueExplicit($current_cell_ref . $this->Xls_row, $SC_Label, \PhpOffice\PhpSpreadsheet\Cell\DataType::TYPE_STRING);
                  }
                  else {
                      $this->Nm_ActiveSheet->getStyle($current_cell_ref . $this->Xls_row)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_LEFT);
                      $this->Nm_ActiveSheet->setCellValueExplicit($current_cell_ref . $this->Xls_row, $SC_Label, PHPExcel_Cell_DataType::TYPE_STRING);
                  }
                  $this->Nm_ActiveSheet->getStyle($current_cell_ref . $this->Xls_row)->getFont()->setBold(true);
                  $this->Nm_ActiveSheet->getColumnDimension($current_cell_ref)->setAutoSize(true);
              }
              $this->Xls_col++;
          }
          $SC_Label = (isset($this->New_label['costo_p'])) ? $this->New_label['costo_p'] : "Costo"; 
          if ($Cada_col == "costo_p" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              $this->count_span++;
              $current_cell_ref = $this->calc_cell($this->Xls_col);
              $SC_Label = NM_charset_to_utf8($SC_Label);
              if ($_SESSION['sc_session'][$this->Ini->sc_page]['solicitar_RQ_new']['embutida'])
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
                      $this->Nm_ActiveSheet->setCellValueExplicit($current_cell_ref . $this->Xls_row, $SC_Label, \PhpOffice\PhpSpreadsheet\Cell\DataType::TYPE_STRING);
                  }
                  else {
                      $this->Nm_ActiveSheet->getStyle($current_cell_ref . $this->Xls_row)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_LEFT);
                      $this->Nm_ActiveSheet->setCellValueExplicit($current_cell_ref . $this->Xls_row, $SC_Label, PHPExcel_Cell_DataType::TYPE_STRING);
                  }
                  $this->Nm_ActiveSheet->getStyle($current_cell_ref . $this->Xls_row)->getFont()->setBold(true);
                  $this->Nm_ActiveSheet->getColumnDimension($current_cell_ref)->setAutoSize(true);
              }
              $this->Xls_col++;
          }
          $SC_Label = (isset($this->New_label['mes1'])) ? $this->New_label['mes1'] : "Vta. mes anterior"; 
          if ($Cada_col == "mes1" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              $this->count_span++;
              $current_cell_ref = $this->calc_cell($this->Xls_col);
              $SC_Label = NM_charset_to_utf8($SC_Label);
              if ($_SESSION['sc_session'][$this->Ini->sc_page]['solicitar_RQ_new']['embutida'])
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
                      $this->Nm_ActiveSheet->setCellValueExplicit($current_cell_ref . $this->Xls_row, $SC_Label, \PhpOffice\PhpSpreadsheet\Cell\DataType::TYPE_STRING);
                  }
                  else {
                      $this->Nm_ActiveSheet->getStyle($current_cell_ref . $this->Xls_row)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_RIGHT);
                      $this->Nm_ActiveSheet->setCellValueExplicit($current_cell_ref . $this->Xls_row, $SC_Label, PHPExcel_Cell_DataType::TYPE_STRING);
                  }
                  $this->Nm_ActiveSheet->getStyle($current_cell_ref . $this->Xls_row)->getFont()->setBold(true);
                  $this->Nm_ActiveSheet->getColumnDimension($current_cell_ref)->setAutoSize(true);
              }
              $this->Xls_col++;
          }
          $SC_Label = (isset($this->New_label['mes2'])) ? $this->New_label['mes2'] : "Vta. mes actual"; 
          if ($Cada_col == "mes2" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              $this->count_span++;
              $current_cell_ref = $this->calc_cell($this->Xls_col);
              $SC_Label = NM_charset_to_utf8($SC_Label);
              if ($_SESSION['sc_session'][$this->Ini->sc_page]['solicitar_RQ_new']['embutida'])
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
                      $this->Nm_ActiveSheet->setCellValueExplicit($current_cell_ref . $this->Xls_row, $SC_Label, \PhpOffice\PhpSpreadsheet\Cell\DataType::TYPE_STRING);
                  }
                  else {
                      $this->Nm_ActiveSheet->getStyle($current_cell_ref . $this->Xls_row)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_RIGHT);
                      $this->Nm_ActiveSheet->setCellValueExplicit($current_cell_ref . $this->Xls_row, $SC_Label, PHPExcel_Cell_DataType::TYPE_STRING);
                  }
                  $this->Nm_ActiveSheet->getStyle($current_cell_ref . $this->Xls_row)->getFont()->setBold(true);
                  $this->Nm_ActiveSheet->getColumnDimension($current_cell_ref)->setAutoSize(true);
              }
              $this->Xls_col++;
          }
          $SC_Label = (isset($this->New_label['cantidad'])) ? $this->New_label['cantidad'] : "Cant."; 
          if ($Cada_col == "cantidad" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              $this->count_span++;
              $current_cell_ref = $this->calc_cell($this->Xls_col);
              $SC_Label = NM_charset_to_utf8($SC_Label);
              if ($_SESSION['sc_session'][$this->Ini->sc_page]['solicitar_RQ_new']['embutida'])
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
                      $this->Nm_ActiveSheet->setCellValueExplicit($current_cell_ref . $this->Xls_row, $SC_Label, \PhpOffice\PhpSpreadsheet\Cell\DataType::TYPE_STRING);
                  }
                  else {
                      $this->Nm_ActiveSheet->getStyle($current_cell_ref . $this->Xls_row)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_RIGHT);
                      $this->Nm_ActiveSheet->setCellValueExplicit($current_cell_ref . $this->Xls_row, $SC_Label, PHPExcel_Cell_DataType::TYPE_STRING);
                  }
                  $this->Nm_ActiveSheet->getStyle($current_cell_ref . $this->Xls_row)->getFont()->setBold(true);
                  $this->Nm_ActiveSheet->getColumnDimension($current_cell_ref)->setAutoSize(true);
              }
              $this->Xls_col++;
          }
          $SC_Label = (isset($this->New_label['cant'])) ? $this->New_label['cant'] : "Cant. Bodega"; 
          if ($Cada_col == "cant" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              $this->count_span++;
              $current_cell_ref = $this->calc_cell($this->Xls_col);
              $SC_Label = NM_charset_to_utf8($SC_Label);
              if ($_SESSION['sc_session'][$this->Ini->sc_page]['solicitar_RQ_new']['embutida'])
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
                      $this->Nm_ActiveSheet->setCellValueExplicit($current_cell_ref . $this->Xls_row, $SC_Label, \PhpOffice\PhpSpreadsheet\Cell\DataType::TYPE_STRING);
                  }
                  else {
                      $this->Nm_ActiveSheet->getStyle($current_cell_ref . $this->Xls_row)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_LEFT);
                      $this->Nm_ActiveSheet->setCellValueExplicit($current_cell_ref . $this->Xls_row, $SC_Label, PHPExcel_Cell_DataType::TYPE_STRING);
                  }
                  $this->Nm_ActiveSheet->getStyle($current_cell_ref . $this->Xls_row)->getFont()->setBold(true);
                  $this->Nm_ActiveSheet->getColumnDimension($current_cell_ref)->setAutoSize(true);
              }
              $this->Xls_col++;
          }
          $SC_Label = (isset($this->New_label['pendiente'])) ? $this->New_label['pendiente'] : "Cant. Pendiente"; 
          if ($Cada_col == "pendiente" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              $this->count_span++;
              $current_cell_ref = $this->calc_cell($this->Xls_col);
              $SC_Label = NM_charset_to_utf8($SC_Label);
              if ($_SESSION['sc_session'][$this->Ini->sc_page]['solicitar_RQ_new']['embutida'])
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
                      $this->Nm_ActiveSheet->setCellValueExplicit($current_cell_ref . $this->Xls_row, $SC_Label, \PhpOffice\PhpSpreadsheet\Cell\DataType::TYPE_STRING);
                  }
                  else {
                      $this->Nm_ActiveSheet->getStyle($current_cell_ref . $this->Xls_row)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_LEFT);
                      $this->Nm_ActiveSheet->setCellValueExplicit($current_cell_ref . $this->Xls_row, $SC_Label, PHPExcel_Cell_DataType::TYPE_STRING);
                  }
                  $this->Nm_ActiveSheet->getStyle($current_cell_ref . $this->Xls_row)->getFont()->setBold(true);
                  $this->Nm_ActiveSheet->getColumnDimension($current_cell_ref)->setAutoSize(true);
              }
              $this->Xls_col++;
          }
          $SC_Label = (isset($this->New_label['fec_ultma'])) ? $this->New_label['fec_ultma'] : "Ultima compra"; 
          if ($Cada_col == "fec_ultma" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              $this->count_span++;
              $current_cell_ref = $this->calc_cell($this->Xls_col);
              $SC_Label = NM_charset_to_utf8($SC_Label);
              if ($_SESSION['sc_session'][$this->Ini->sc_page]['solicitar_RQ_new']['embutida'])
              { 
                  $this->arr_export['label'][$this->Xls_col]['data']     = $SC_Label;
                  $this->arr_export['label'][$this->Xls_col]['align']    = "center";
                  $this->arr_export['label'][$this->Xls_col]['autosize'] = "s";
                  $this->arr_export['label'][$this->Xls_col]['bold']     = "s";
              }
              else
              { 
                  if ($this->Use_phpspreadsheet) {
                      $this->Nm_ActiveSheet->getStyle($current_cell_ref . $this->Xls_row)->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
                      $this->Nm_ActiveSheet->setCellValueExplicit($current_cell_ref . $this->Xls_row, $SC_Label, \PhpOffice\PhpSpreadsheet\Cell\DataType::TYPE_STRING);
                  }
                  else {
                      $this->Nm_ActiveSheet->getStyle($current_cell_ref . $this->Xls_row)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
                      $this->Nm_ActiveSheet->setCellValueExplicit($current_cell_ref . $this->Xls_row, $SC_Label, PHPExcel_Cell_DataType::TYPE_STRING);
                  }
                  $this->Nm_ActiveSheet->getStyle($current_cell_ref . $this->Xls_row)->getFont()->setBold(true);
                  $this->Nm_ActiveSheet->getColumnDimension($current_cell_ref)->setAutoSize(true);
              }
              $this->Xls_col++;
          }
          $SC_Label = (isset($this->New_label['new_sug'])) ? $this->New_label['new_sug'] : "Sugerido"; 
          if ($Cada_col == "new_sug" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              $this->count_span++;
              $current_cell_ref = $this->calc_cell($this->Xls_col);
              $SC_Label = NM_charset_to_utf8($SC_Label);
              if ($_SESSION['sc_session'][$this->Ini->sc_page]['solicitar_RQ_new']['embutida'])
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
                      $this->Nm_ActiveSheet->setCellValueExplicit($current_cell_ref . $this->Xls_row, $SC_Label, \PhpOffice\PhpSpreadsheet\Cell\DataType::TYPE_STRING);
                  }
                  else {
                      $this->Nm_ActiveSheet->getStyle($current_cell_ref . $this->Xls_row)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_RIGHT);
                      $this->Nm_ActiveSheet->setCellValueExplicit($current_cell_ref . $this->Xls_row, $SC_Label, PHPExcel_Cell_DataType::TYPE_STRING);
                  }
                  $this->Nm_ActiveSheet->getStyle($current_cell_ref . $this->Xls_row)->getFont()->setBold(true);
                  $this->Nm_ActiveSheet->getColumnDimension($current_cell_ref)->setAutoSize(true);
              }
              $this->Xls_col++;
          }
          $SC_Label = (isset($this->New_label['stock'])) ? $this->New_label['stock'] : "Stock"; 
          if ($Cada_col == "stock" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              $this->count_span++;
              $current_cell_ref = $this->calc_cell($this->Xls_col);
              $SC_Label = NM_charset_to_utf8($SC_Label);
              if ($_SESSION['sc_session'][$this->Ini->sc_page]['solicitar_RQ_new']['embutida'])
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
                      $this->Nm_ActiveSheet->setCellValueExplicit($current_cell_ref . $this->Xls_row, $SC_Label, \PhpOffice\PhpSpreadsheet\Cell\DataType::TYPE_STRING);
                  }
                  else {
                      $this->Nm_ActiveSheet->getStyle($current_cell_ref . $this->Xls_row)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_RIGHT);
                      $this->Nm_ActiveSheet->setCellValueExplicit($current_cell_ref . $this->Xls_row, $SC_Label, PHPExcel_Cell_DataType::TYPE_STRING);
                  }
                  $this->Nm_ActiveSheet->getStyle($current_cell_ref . $this->Xls_row)->getFont()->setBold(true);
                  $this->Nm_ActiveSheet->getColumnDimension($current_cell_ref)->setAutoSize(true);
              }
              $this->Xls_col++;
          }
      } 
      $this->Xls_col = 0;
      $this->Xls_row++;
   } 
   //----- ref
   function NM_export_ref()
   {
         $current_cell_ref = $this->calc_cell($this->Xls_col);
         if (!isset($this->NM_ctrl_style[$current_cell_ref])) {
             $this->NM_ctrl_style[$current_cell_ref]['ini'] = $this->Xls_row;
             $this->NM_ctrl_style[$current_cell_ref]['align'] = "LEFT"; 
         }
         $this->NM_ctrl_style[$current_cell_ref]['end'] = $this->Xls_row;
         $this->ref = html_entity_decode($this->ref, ENT_COMPAT, $_SESSION['scriptcase']['charset']);
         $this->ref = strip_tags($this->ref);
         $this->ref = NM_charset_to_utf8($this->ref);
         if ($this->Use_phpspreadsheet) {
             $this->Nm_ActiveSheet->setCellValueExplicit($current_cell_ref . $this->Xls_row, $this->ref, \PhpOffice\PhpSpreadsheet\Cell\DataType::TYPE_STRING);
         }
         else {
             $this->Nm_ActiveSheet->setCellValueExplicit($current_cell_ref . $this->Xls_row, $this->ref, PHPExcel_Cell_DataType::TYPE_STRING);
         }
         $this->Xls_col++;
   }
   //----- nombre
   function NM_export_nombre()
   {
         $current_cell_ref = $this->calc_cell($this->Xls_col);
         if (!isset($this->NM_ctrl_style[$current_cell_ref])) {
             $this->NM_ctrl_style[$current_cell_ref]['ini'] = $this->Xls_row;
             $this->NM_ctrl_style[$current_cell_ref]['align'] = "LEFT"; 
         }
         $this->NM_ctrl_style[$current_cell_ref]['end'] = $this->Xls_row;
         $this->nombre = html_entity_decode($this->nombre, ENT_COMPAT, $_SESSION['scriptcase']['charset']);
         $this->nombre = strip_tags($this->nombre);
         $this->nombre = NM_charset_to_utf8($this->nombre);
         if ($this->Use_phpspreadsheet) {
             $this->Nm_ActiveSheet->setCellValueExplicit($current_cell_ref . $this->Xls_row, $this->nombre, \PhpOffice\PhpSpreadsheet\Cell\DataType::TYPE_STRING);
         }
         else {
             $this->Nm_ActiveSheet->setCellValueExplicit($current_cell_ref . $this->Xls_row, $this->nombre, PHPExcel_Cell_DataType::TYPE_STRING);
         }
         $this->Xls_col++;
   }
   //----- marca
   function NM_export_marca()
   {
         $current_cell_ref = $this->calc_cell($this->Xls_col);
         if (!isset($this->NM_ctrl_style[$current_cell_ref])) {
             $this->NM_ctrl_style[$current_cell_ref]['ini'] = $this->Xls_row;
             $this->NM_ctrl_style[$current_cell_ref]['align'] = "LEFT"; 
         }
         $this->NM_ctrl_style[$current_cell_ref]['end'] = $this->Xls_row;
         $this->look_marca = html_entity_decode($this->look_marca, ENT_COMPAT, $_SESSION['scriptcase']['charset']);
         $this->look_marca = strip_tags($this->look_marca);
         $this->look_marca = NM_charset_to_utf8($this->look_marca);
         if ($this->Use_phpspreadsheet) {
             $this->Nm_ActiveSheet->setCellValueExplicit($current_cell_ref . $this->Xls_row, $this->look_marca, \PhpOffice\PhpSpreadsheet\Cell\DataType::TYPE_STRING);
         }
         else {
             $this->Nm_ActiveSheet->setCellValueExplicit($current_cell_ref . $this->Xls_row, $this->look_marca, PHPExcel_Cell_DataType::TYPE_STRING);
         }
         $this->Xls_col++;
   }
   //----- grupo
   function NM_export_grupo()
   {
         $current_cell_ref = $this->calc_cell($this->Xls_col);
         if (!isset($this->NM_ctrl_style[$current_cell_ref])) {
             $this->NM_ctrl_style[$current_cell_ref]['ini'] = $this->Xls_row;
             $this->NM_ctrl_style[$current_cell_ref]['align'] = "LEFT"; 
         }
         $this->NM_ctrl_style[$current_cell_ref]['end'] = $this->Xls_row;
         $this->look_grupo = html_entity_decode($this->look_grupo, ENT_COMPAT, $_SESSION['scriptcase']['charset']);
         $this->look_grupo = strip_tags($this->look_grupo);
         $this->look_grupo = NM_charset_to_utf8($this->look_grupo);
         if ($this->Use_phpspreadsheet) {
             $this->Nm_ActiveSheet->setCellValueExplicit($current_cell_ref . $this->Xls_row, $this->look_grupo, \PhpOffice\PhpSpreadsheet\Cell\DataType::TYPE_STRING);
         }
         else {
             $this->Nm_ActiveSheet->setCellValueExplicit($current_cell_ref . $this->Xls_row, $this->look_grupo, PHPExcel_Cell_DataType::TYPE_STRING);
         }
         $this->Xls_col++;
   }
   //----- subgrupo
   function NM_export_subgrupo()
   {
         $current_cell_ref = $this->calc_cell($this->Xls_col);
         if (!isset($this->NM_ctrl_style[$current_cell_ref])) {
             $this->NM_ctrl_style[$current_cell_ref]['ini'] = $this->Xls_row;
             $this->NM_ctrl_style[$current_cell_ref]['align'] = "LEFT"; 
         }
         $this->NM_ctrl_style[$current_cell_ref]['end'] = $this->Xls_row;
         $this->look_subgrupo = html_entity_decode($this->look_subgrupo, ENT_COMPAT, $_SESSION['scriptcase']['charset']);
         $this->look_subgrupo = strip_tags($this->look_subgrupo);
         $this->look_subgrupo = NM_charset_to_utf8($this->look_subgrupo);
         if ($this->Use_phpspreadsheet) {
             $this->Nm_ActiveSheet->setCellValueExplicit($current_cell_ref . $this->Xls_row, $this->look_subgrupo, \PhpOffice\PhpSpreadsheet\Cell\DataType::TYPE_STRING);
         }
         else {
             $this->Nm_ActiveSheet->setCellValueExplicit($current_cell_ref . $this->Xls_row, $this->look_subgrupo, PHPExcel_Cell_DataType::TYPE_STRING);
         }
         $this->Xls_col++;
   }
   //----- und
   function NM_export_und()
   {
         $current_cell_ref = $this->calc_cell($this->Xls_col);
         if (!isset($this->NM_ctrl_style[$current_cell_ref])) {
             $this->NM_ctrl_style[$current_cell_ref]['ini'] = $this->Xls_row;
             $this->NM_ctrl_style[$current_cell_ref]['align'] = "LEFT"; 
         }
         $this->NM_ctrl_style[$current_cell_ref]['end'] = $this->Xls_row;
         $this->look_und = html_entity_decode($this->look_und, ENT_COMPAT, $_SESSION['scriptcase']['charset']);
         $this->look_und = strip_tags($this->look_und);
         $this->look_und = NM_charset_to_utf8($this->look_und);
         if ($this->Use_phpspreadsheet) {
             $this->Nm_ActiveSheet->setCellValueExplicit($current_cell_ref . $this->Xls_row, $this->look_und, \PhpOffice\PhpSpreadsheet\Cell\DataType::TYPE_STRING);
         }
         else {
             $this->Nm_ActiveSheet->setCellValueExplicit($current_cell_ref . $this->Xls_row, $this->look_und, PHPExcel_Cell_DataType::TYPE_STRING);
         }
         $this->Xls_col++;
   }
   //----- costo_p
   function NM_export_costo_p()
   {
         $current_cell_ref = $this->calc_cell($this->Xls_col);
         if (!isset($this->NM_ctrl_style[$current_cell_ref])) {
             $this->NM_ctrl_style[$current_cell_ref]['ini'] = $this->Xls_row;
             $this->NM_ctrl_style[$current_cell_ref]['align'] = "LEFT"; 
         }
         $this->NM_ctrl_style[$current_cell_ref]['end'] = $this->Xls_row;
         $this->costo_p = html_entity_decode($this->costo_p, ENT_COMPAT, $_SESSION['scriptcase']['charset']);
         $this->costo_p = strip_tags($this->costo_p);
         $this->costo_p = NM_charset_to_utf8($this->costo_p);
         if ($this->Use_phpspreadsheet) {
             $this->Nm_ActiveSheet->setCellValueExplicit($current_cell_ref . $this->Xls_row, $this->costo_p, \PhpOffice\PhpSpreadsheet\Cell\DataType::TYPE_STRING);
         }
         else {
             $this->Nm_ActiveSheet->setCellValueExplicit($current_cell_ref . $this->Xls_row, $this->costo_p, PHPExcel_Cell_DataType::TYPE_STRING);
         }
         $this->Xls_col++;
   }
   //----- mes1
   function NM_export_mes1()
   {
         $current_cell_ref = $this->calc_cell($this->Xls_col);
         if (!isset($this->NM_ctrl_style[$current_cell_ref])) {
             $this->NM_ctrl_style[$current_cell_ref]['ini'] = $this->Xls_row;
             $this->NM_ctrl_style[$current_cell_ref]['align'] = "RIGHT"; 
         }
         $this->NM_ctrl_style[$current_cell_ref]['end'] = $this->Xls_row;
         $this->mes1 = NM_charset_to_utf8($this->mes1);
         if (is_numeric($this->mes1))
         {
             $this->NM_ctrl_style[$current_cell_ref]['format'] = '#,##0.00';
         }
         $this->Nm_ActiveSheet->setCellValue($current_cell_ref . $this->Xls_row, $this->mes1);
         $this->Xls_col++;
   }
   //----- mes2
   function NM_export_mes2()
   {
         $current_cell_ref = $this->calc_cell($this->Xls_col);
         if (!isset($this->NM_ctrl_style[$current_cell_ref])) {
             $this->NM_ctrl_style[$current_cell_ref]['ini'] = $this->Xls_row;
             $this->NM_ctrl_style[$current_cell_ref]['align'] = "RIGHT"; 
         }
         $this->NM_ctrl_style[$current_cell_ref]['end'] = $this->Xls_row;
         $this->mes2 = NM_charset_to_utf8($this->mes2);
         if (is_numeric($this->mes2))
         {
             $this->NM_ctrl_style[$current_cell_ref]['format'] = '#,##0.00';
         }
         $this->Nm_ActiveSheet->setCellValue($current_cell_ref . $this->Xls_row, $this->mes2);
         $this->Xls_col++;
   }
   //----- cantidad
   function NM_export_cantidad()
   {
         $current_cell_ref = $this->calc_cell($this->Xls_col);
         if (!isset($this->NM_ctrl_style[$current_cell_ref])) {
             $this->NM_ctrl_style[$current_cell_ref]['ini'] = $this->Xls_row;
             $this->NM_ctrl_style[$current_cell_ref]['align'] = "RIGHT"; 
         }
         $this->NM_ctrl_style[$current_cell_ref]['end'] = $this->Xls_row;
         $this->cantidad = NM_charset_to_utf8($this->cantidad);
         if (is_numeric($this->cantidad))
         {
             $this->NM_ctrl_style[$current_cell_ref]['format'] = '#,##0';
         }
         $this->Nm_ActiveSheet->setCellValue($current_cell_ref . $this->Xls_row, $this->cantidad);
         $this->Xls_col++;
   }
   //----- cant
   function NM_export_cant()
   {
         $current_cell_ref = $this->calc_cell($this->Xls_col);
         if (!isset($this->NM_ctrl_style[$current_cell_ref])) {
             $this->NM_ctrl_style[$current_cell_ref]['ini'] = $this->Xls_row;
             $this->NM_ctrl_style[$current_cell_ref]['align'] = "LEFT"; 
         }
         $this->NM_ctrl_style[$current_cell_ref]['end'] = $this->Xls_row;
         $this->cant = NM_charset_to_utf8($this->cant);
         if (is_numeric($this->cant))
         {
             $this->NM_ctrl_style[$current_cell_ref]['format'] = '#,##0';
         }
         $this->Nm_ActiveSheet->setCellValue($current_cell_ref . $this->Xls_row, $this->cant);
         $this->Xls_col++;
   }
   //----- pendiente
   function NM_export_pendiente()
   {
         $current_cell_ref = $this->calc_cell($this->Xls_col);
         if (!isset($this->NM_ctrl_style[$current_cell_ref])) {
             $this->NM_ctrl_style[$current_cell_ref]['ini'] = $this->Xls_row;
             $this->NM_ctrl_style[$current_cell_ref]['align'] = "LEFT"; 
         }
         $this->NM_ctrl_style[$current_cell_ref]['end'] = $this->Xls_row;
         $this->pendiente = NM_charset_to_utf8($this->pendiente);
         if (is_numeric($this->pendiente))
         {
             $this->NM_ctrl_style[$current_cell_ref]['format'] = '#,##0';
         }
         $this->Nm_ActiveSheet->setCellValue($current_cell_ref . $this->Xls_row, $this->pendiente);
         $this->Xls_col++;
   }
   //----- fec_ultma
   function NM_export_fec_ultma()
   {
         $current_cell_ref = $this->calc_cell($this->Xls_col);
         if (!isset($this->NM_ctrl_style[$current_cell_ref])) {
             $this->NM_ctrl_style[$current_cell_ref]['ini'] = $this->Xls_row;
             $this->NM_ctrl_style[$current_cell_ref]['align'] = "CENTER"; 
         }
         $this->NM_ctrl_style[$current_cell_ref]['end'] = $this->Xls_row;
      if (!empty($this->fec_ultma))
      {
             $conteudo_x =  $this->fec_ultma;
             nm_conv_limpa_dado($conteudo_x, "");
             if (is_numeric($conteudo_x) && $conteudo_x > 0) 
             { 
                 $this->nm_data->SetaData($this->fec_ultma, "");
                 $this->fec_ultma = $this->nm_data->FormataSaida($this->nm_data->FormatRegion("DT", "ddmmaaaa"));
             } 
      }
         $this->fec_ultma = NM_charset_to_utf8($this->fec_ultma);
         if ($this->Use_phpspreadsheet) {
             $this->Nm_ActiveSheet->setCellValueExplicit($current_cell_ref . $this->Xls_row, $this->fec_ultma, \PhpOffice\PhpSpreadsheet\Cell\DataType::TYPE_STRING);
         }
         else {
             $this->Nm_ActiveSheet->setCellValueExplicit($current_cell_ref . $this->Xls_row, $this->fec_ultma, PHPExcel_Cell_DataType::TYPE_STRING);
         }
         $this->Xls_col++;
   }
   //----- new_sug
   function NM_export_new_sug()
   {
         $current_cell_ref = $this->calc_cell($this->Xls_col);
         if (!isset($this->NM_ctrl_style[$current_cell_ref])) {
             $this->NM_ctrl_style[$current_cell_ref]['ini'] = $this->Xls_row;
             $this->NM_ctrl_style[$current_cell_ref]['align'] = "RIGHT"; 
         }
         $this->NM_ctrl_style[$current_cell_ref]['end'] = $this->Xls_row;
         $this->new_sug = NM_charset_to_utf8($this->new_sug);
         if (is_numeric($this->new_sug))
         {
             $this->NM_ctrl_style[$current_cell_ref]['format'] = '#,##0.00';
         }
         $this->Nm_ActiveSheet->setCellValue($current_cell_ref . $this->Xls_row, $this->new_sug);
         $this->Xls_col++;
   }
   //----- stock
   function NM_export_stock()
   {
         $current_cell_ref = $this->calc_cell($this->Xls_col);
         if (!isset($this->NM_ctrl_style[$current_cell_ref])) {
             $this->NM_ctrl_style[$current_cell_ref]['ini'] = $this->Xls_row;
             $this->NM_ctrl_style[$current_cell_ref]['align'] = "RIGHT"; 
         }
         $this->NM_ctrl_style[$current_cell_ref]['end'] = $this->Xls_row;
         $this->stock = NM_charset_to_utf8($this->stock);
         if (is_numeric($this->stock))
         {
             $this->NM_ctrl_style[$current_cell_ref]['format'] = '#,##0.00';
         }
         $this->Nm_ActiveSheet->setCellValue($current_cell_ref . $this->Xls_row, $this->stock);
         $this->Xls_col++;
   }
   //----- ref
   function NM_sub_cons_ref()
   {
         $this->ref = html_entity_decode($this->ref, ENT_COMPAT, $_SESSION['scriptcase']['charset']);
         $this->ref = strip_tags($this->ref);
         $this->ref = NM_charset_to_utf8($this->ref);
         $this->arr_export['lines'][$this->Xls_row][$this->Xls_col]['data']   = $this->ref;
         $this->arr_export['lines'][$this->Xls_row][$this->Xls_col]['align']  = "left";
         $this->arr_export['lines'][$this->Xls_row][$this->Xls_col]['type']   = "char";
         $this->arr_export['lines'][$this->Xls_row][$this->Xls_col]['format'] = "";
         $this->Xls_col++;
   }
   //----- nombre
   function NM_sub_cons_nombre()
   {
         $this->nombre = html_entity_decode($this->nombre, ENT_COMPAT, $_SESSION['scriptcase']['charset']);
         $this->nombre = strip_tags($this->nombre);
         $this->nombre = NM_charset_to_utf8($this->nombre);
         $this->arr_export['lines'][$this->Xls_row][$this->Xls_col]['data']   = $this->nombre;
         $this->arr_export['lines'][$this->Xls_row][$this->Xls_col]['align']  = "left";
         $this->arr_export['lines'][$this->Xls_row][$this->Xls_col]['type']   = "char";
         $this->arr_export['lines'][$this->Xls_row][$this->Xls_col]['format'] = "";
         $this->Xls_col++;
   }
   //----- marca
   function NM_sub_cons_marca()
   {
         $this->look_marca = html_entity_decode($this->look_marca, ENT_COMPAT, $_SESSION['scriptcase']['charset']);
         $this->look_marca = strip_tags($this->look_marca);
         $this->look_marca = NM_charset_to_utf8($this->look_marca);
         $this->arr_export['lines'][$this->Xls_row][$this->Xls_col]['data']   = $this->look_marca;
         $this->arr_export['lines'][$this->Xls_row][$this->Xls_col]['align']  = "";
         $this->arr_export['lines'][$this->Xls_row][$this->Xls_col]['type']   = "char";
         $this->arr_export['lines'][$this->Xls_row][$this->Xls_col]['format'] = "";
         $this->Xls_col++;
   }
   //----- grupo
   function NM_sub_cons_grupo()
   {
         $this->look_grupo = html_entity_decode($this->look_grupo, ENT_COMPAT, $_SESSION['scriptcase']['charset']);
         $this->look_grupo = strip_tags($this->look_grupo);
         $this->look_grupo = NM_charset_to_utf8($this->look_grupo);
         $this->arr_export['lines'][$this->Xls_row][$this->Xls_col]['data']   = $this->look_grupo;
         $this->arr_export['lines'][$this->Xls_row][$this->Xls_col]['align']  = "";
         $this->arr_export['lines'][$this->Xls_row][$this->Xls_col]['type']   = "char";
         $this->arr_export['lines'][$this->Xls_row][$this->Xls_col]['format'] = "";
         $this->Xls_col++;
   }
   //----- subgrupo
   function NM_sub_cons_subgrupo()
   {
         $this->look_subgrupo = html_entity_decode($this->look_subgrupo, ENT_COMPAT, $_SESSION['scriptcase']['charset']);
         $this->look_subgrupo = strip_tags($this->look_subgrupo);
         $this->look_subgrupo = NM_charset_to_utf8($this->look_subgrupo);
         $this->arr_export['lines'][$this->Xls_row][$this->Xls_col]['data']   = $this->look_subgrupo;
         $this->arr_export['lines'][$this->Xls_row][$this->Xls_col]['align']  = "";
         $this->arr_export['lines'][$this->Xls_row][$this->Xls_col]['type']   = "char";
         $this->arr_export['lines'][$this->Xls_row][$this->Xls_col]['format'] = "";
         $this->Xls_col++;
   }
   //----- und
   function NM_sub_cons_und()
   {
         $this->look_und = html_entity_decode($this->look_und, ENT_COMPAT, $_SESSION['scriptcase']['charset']);
         $this->look_und = strip_tags($this->look_und);
         $this->look_und = NM_charset_to_utf8($this->look_und);
         $this->arr_export['lines'][$this->Xls_row][$this->Xls_col]['data']   = $this->look_und;
         $this->arr_export['lines'][$this->Xls_row][$this->Xls_col]['align']  = "";
         $this->arr_export['lines'][$this->Xls_row][$this->Xls_col]['type']   = "char";
         $this->arr_export['lines'][$this->Xls_row][$this->Xls_col]['format'] = "";
         $this->Xls_col++;
   }
   //----- costo_p
   function NM_sub_cons_costo_p()
   {
         $this->costo_p = html_entity_decode($this->costo_p, ENT_COMPAT, $_SESSION['scriptcase']['charset']);
         $this->costo_p = strip_tags($this->costo_p);
         $this->costo_p = NM_charset_to_utf8($this->costo_p);
         $this->arr_export['lines'][$this->Xls_row][$this->Xls_col]['data']   = $this->costo_p;
         $this->arr_export['lines'][$this->Xls_row][$this->Xls_col]['align']  = "left";
         $this->arr_export['lines'][$this->Xls_row][$this->Xls_col]['type']   = "char";
         $this->arr_export['lines'][$this->Xls_row][$this->Xls_col]['format'] = "";
         $this->Xls_col++;
   }
   //----- mes1
   function NM_sub_cons_mes1()
   {
         $this->mes1 = NM_charset_to_utf8($this->mes1);
         $this->arr_export['lines'][$this->Xls_row][$this->Xls_col]['data']   = $this->mes1;
         $this->arr_export['lines'][$this->Xls_row][$this->Xls_col]['align']  = "right";
         $this->arr_export['lines'][$this->Xls_row][$this->Xls_col]['type']   = "num";
         $this->arr_export['lines'][$this->Xls_row][$this->Xls_col]['format'] = "#,##0.00";
         $this->Xls_col++;
   }
   //----- mes2
   function NM_sub_cons_mes2()
   {
         $this->mes2 = NM_charset_to_utf8($this->mes2);
         $this->arr_export['lines'][$this->Xls_row][$this->Xls_col]['data']   = $this->mes2;
         $this->arr_export['lines'][$this->Xls_row][$this->Xls_col]['align']  = "right";
         $this->arr_export['lines'][$this->Xls_row][$this->Xls_col]['type']   = "num";
         $this->arr_export['lines'][$this->Xls_row][$this->Xls_col]['format'] = "#,##0.00";
         $this->Xls_col++;
   }
   //----- cantidad
   function NM_sub_cons_cantidad()
   {
         $this->cantidad = NM_charset_to_utf8($this->cantidad);
         $this->arr_export['lines'][$this->Xls_row][$this->Xls_col]['data']   = $this->cantidad;
         $this->arr_export['lines'][$this->Xls_row][$this->Xls_col]['align']  = "right";
         $this->arr_export['lines'][$this->Xls_row][$this->Xls_col]['type']   = "num";
         $this->arr_export['lines'][$this->Xls_row][$this->Xls_col]['format'] = "#,##0";
         $this->Xls_col++;
   }
   //----- cant
   function NM_sub_cons_cant()
   {
         $this->cant = NM_charset_to_utf8($this->cant);
         $this->arr_export['lines'][$this->Xls_row][$this->Xls_col]['data']   = $this->cant;
         $this->arr_export['lines'][$this->Xls_row][$this->Xls_col]['align']  = "left";
         $this->arr_export['lines'][$this->Xls_row][$this->Xls_col]['type']   = "num";
         $this->arr_export['lines'][$this->Xls_row][$this->Xls_col]['format'] = "#,##0";
         $this->Xls_col++;
   }
   //----- pendiente
   function NM_sub_cons_pendiente()
   {
         $this->pendiente = NM_charset_to_utf8($this->pendiente);
         $this->arr_export['lines'][$this->Xls_row][$this->Xls_col]['data']   = $this->pendiente;
         $this->arr_export['lines'][$this->Xls_row][$this->Xls_col]['align']  = "left";
         $this->arr_export['lines'][$this->Xls_row][$this->Xls_col]['type']   = "num";
         $this->arr_export['lines'][$this->Xls_row][$this->Xls_col]['format'] = "#,##0";
         $this->Xls_col++;
   }
   //----- fec_ultma
   function NM_sub_cons_fec_ultma()
   {
      if (!empty($this->fec_ultma))
      {
         $conteudo_x =  $this->fec_ultma;
         nm_conv_limpa_dado($conteudo_x, "");
         if (is_numeric($conteudo_x) && $conteudo_x > 0) 
         { 
             $this->nm_data->SetaData($this->fec_ultma, "");
             $this->fec_ultma = $this->nm_data->FormataSaida($this->nm_data->FormatRegion("DT", "ddmmaaaa"));
         } 
      }
         $this->fec_ultma = NM_charset_to_utf8($this->fec_ultma);
         $this->arr_export['lines'][$this->Xls_row][$this->Xls_col]['data']   = $this->fec_ultma;
         $this->arr_export['lines'][$this->Xls_row][$this->Xls_col]['align']  = "center";
         $this->arr_export['lines'][$this->Xls_row][$this->Xls_col]['type']   = "char";
         $this->arr_export['lines'][$this->Xls_row][$this->Xls_col]['format'] = "";
         $this->Xls_col++;
   }
   //----- new_sug
   function NM_sub_cons_new_sug()
   {
         $this->new_sug = NM_charset_to_utf8($this->new_sug);
         $this->arr_export['lines'][$this->Xls_row][$this->Xls_col]['data']   = $this->new_sug;
         $this->arr_export['lines'][$this->Xls_row][$this->Xls_col]['align']  = "right";
         $this->arr_export['lines'][$this->Xls_row][$this->Xls_col]['type']   = "num";
         $this->arr_export['lines'][$this->Xls_row][$this->Xls_col]['format'] = "#,##0.00";
         $this->Xls_col++;
   }
   //----- stock
   function NM_sub_cons_stock()
   {
         $this->stock = NM_charset_to_utf8($this->stock);
         $this->arr_export['lines'][$this->Xls_row][$this->Xls_col]['data']   = $this->stock;
         $this->arr_export['lines'][$this->Xls_row][$this->Xls_col]['align']  = "right";
         $this->arr_export['lines'][$this->Xls_row][$this->Xls_col]['type']   = "num";
         $this->arr_export['lines'][$this->Xls_row][$this->Xls_col]['format'] = "#,##0.00";
         $this->Xls_col++;
   }
   function xls_sub_cons_copy_label($row)
   {
       if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['solicitar_RQ_new']['nolabel']) || $_SESSION['sc_session'][$this->Ini->sc_page]['solicitar_RQ_new']['nolabel'])
       {
           foreach ($this->arr_export['label'] as $col => $dados)
           {
               $this->arr_export['lines'][$row][$col] = $dados;
           }
       }
   }
   function xls_set_style()
   {
       if (!empty($this->NM_ctrl_style))
       {
           foreach ($this->NM_ctrl_style as $col => $dados)
           {
               $cell_ref = $col . $dados['ini'] . ":" . $col . $dados['end'];
               if ($this->Use_phpspreadsheet) {
                   if ($dados['align'] == "LEFT") {
                       $this->Nm_ActiveSheet->getStyle($cell_ref)->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_LEFT);
                   }
                   elseif ($dados['align'] == "RIGHT") {
                       $this->Nm_ActiveSheet->getStyle($cell_ref)->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_RIGHT);
                   }
                   else {
                       $this->Nm_ActiveSheet->getStyle($cell_ref)->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
                   }
               }
               else {
                   if ($dados['align'] == "LEFT") {
                       $this->Nm_ActiveSheet->getStyle($cell_ref)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_LEFT);
                   }
                   elseif ($dados['align'] == "RIGHT") {
                       $this->Nm_ActiveSheet->getStyle($cell_ref)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_RIGHT);
                   }
                   else {
                       $this->Nm_ActiveSheet->getStyle($cell_ref)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
                   }
               }
               if (isset($dados['format'])) {
                   $this->Nm_ActiveSheet->getStyle($cell_ref)->getNumberFormat()->setFormatCode($dados['format']);
               }
           }
           $this->NM_ctrl_style = array();
       }
   }
   function quebra_geral_sc_free_total_bot() 
   {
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
       if (strtoupper($form_in) == "DB_FORMAT") {
           if ($dt_out == "null" || $dt_out == "")
           {
               $dt_out = "";
               return $dt_out;
           }
           $form_in = "AAAA-MM-DD";
       }
       if (strtoupper($form_out) == "DB_FORMAT") {
           if (empty($dt_out))
           {
               $dt_out = "null";
               return $dt_out;
           }
           $form_out = "AAAA-MM-DD";
       }
       if (strtoupper($form_out) == "SC_FORMAT_REGION") {
           $this->nm_data->SetaData($dt_in, strtoupper($form_in));
           $prep_out  = (strpos(strtolower($form_in), "dd") !== false) ? "dd" : "";
           $prep_out .= (strpos(strtolower($form_in), "mm") !== false) ? "mm" : "";
           $prep_out .= (strpos(strtolower($form_in), "aa") !== false) ? "aaaa" : "";
           $prep_out .= (strpos(strtolower($form_in), "yy") !== false) ? "aaaa" : "";
           return $this->nm_data->FormataSaida($this->nm_data->FormatRegion("DT", $prep_out));
       }
       else {
           nm_conv_form_data($dt_out, $form_in, $form_out);
           return $dt_out;
       }
   }
   function progress_bar_end()
   {
      unset($_SESSION['sc_session'][$this->Ini->sc_page]['solicitar_RQ_new']['xls_file']);
      if (is_file($this->Xls_f))
      {
          $_SESSION['sc_session'][$this->Ini->sc_page]['solicitar_RQ_new']['xls_file'] = $this->Xls_f;
      }
      $path_doc_md5 = md5($this->Ini->path_imag_temp . "/" . $this->Arquivo);
      $_SESSION['sc_session'][$this->Ini->sc_page]['solicitar_RQ_new'][$path_doc_md5][0] = $this->Ini->path_imag_temp . "/" . $this->Arquivo;
      $_SESSION['sc_session'][$this->Ini->sc_page]['solicitar_RQ_new'][$path_doc_md5][1] = $this->Tit_doc;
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
      unset($_SESSION['sc_session'][$this->Ini->sc_page]['solicitar_RQ_new']['xls_file']);
      if (is_file($this->Xls_f))
      {
          $_SESSION['sc_session'][$this->Ini->sc_page]['solicitar_RQ_new']['xls_file'] = $this->Xls_f;
      }
      $path_doc_md5 = md5($this->Ini->path_imag_temp . "/" . $this->Arquivo);
      $_SESSION['sc_session'][$this->Ini->sc_page]['solicitar_RQ_new'][$path_doc_md5][0] = $this->Ini->path_imag_temp . "/" . $this->Arquivo;
      $_SESSION['sc_session'][$this->Ini->sc_page]['solicitar_RQ_new'][$path_doc_md5][1] = $this->Tit_doc;
?>
<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN"
            "http://www.w3.org/TR/1999/REC-html401-19991224/loose.dtd">
<HTML<?php echo $_SESSION['scriptcase']['reg_conf']['html_dir'] ?>>
<HEAD>
 <TITLE>Selección de articulos :: Excel</TITLE>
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
<form name="Fdown" method="get" action="solicitar_RQ_new_download.php" target="_blank" style="display: none"> 
<input type="hidden" name="script_case_init" value="<?php echo NM_encode_input($this->Ini->sc_page); ?>"> 
<input type="hidden" name="nm_tit_doc" value="solicitar_RQ_new"> 
<input type="hidden" name="nm_name_doc" value="<?php echo $path_doc_md5 ?>"> 
</form>
<FORM name="F0" method=post action="./"> 
<INPUT type="hidden" name="script_case_init" value="<?php echo NM_encode_input($this->Ini->sc_page); ?>"> 
<INPUT type="hidden" name="nmgp_opcao" value="<?php echo NM_encode_input($_SESSION['sc_session'][$this->Ini->sc_page]['solicitar_RQ_new']['xls_return']); ?>"> 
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
      $str_highlight_ini = "";
      $str_highlight_fim = "";
      if(substr($nm_campo, 0, 23) == '<div class="highlight">' && substr($nm_campo, -6) == '</div>')
      {
           $str_highlight_ini = substr($nm_campo, 0, 23);
           $str_highlight_fim = substr($nm_campo, -6);

           $trab_campo = substr($nm_campo, 23, -6);
           $tam_campo  = strlen($trab_campo);
      }      $mask_num = false;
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
          $nm_campo = $str_highlight_ini . $trab_saida . $str_highlight_ini;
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
      $nm_campo = $str_highlight_ini . $trab_saida . $str_highlight_ini;
   } 
function actualizar($codigo)
{
$_SESSION['scriptcase']['solicitar_RQ_new']['contr_erro'] = 'on';
  
 
      $nm_select = "select SUM(cantidad*costopromedio) FROM 
articulo_req WHERE idrequi = $codigo"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->dataset = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 $SCrx->fields[0] = str_replace(',', '.', $SCrx->fields[0]);
                 $SCrx->fields[0] = (strpos(strtolower($SCrx->fields[0]), "e")) ? (float)$SCrx->fields[0] : $SCrx->fields[0];
                 $SCrx->fields[0] = (string)$SCrx->fields[0];
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $this->dataset[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->dataset = false;
          $this->dataset_erro = $this->Db->ErrorMsg();
      } 
;



if(!empty($this->dataset[0][0]))
{
 $_SESSION['scriptcase']['solicitar_RQ_new']['contr_erro']='off';	
 $total = round($this->dataset[0][0]);
 
     $nm_select = "UPDATE requisiciones SET costoestimado = $total  WHERE id = $codigo"; 
         $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select;
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
         $rf = $this->Db->Execute($nm_select);
         if ($rf === false)
         {
             $this->Erro->mensagem (__FILE__, __LINE__, "banco", $this->Ini->Nm_lang['lang_errm_dber'], $this->Db->ErrorMsg());
             if ($this->Ini->sc_tem_trans_banco)
             {
                 $this->Db->RollbackTrans(); 
                 $this->Ini->sc_tem_trans_banco = false;
             }
             exit;
         }
         $rf->Close();
      ; 
	
	
} else {

 $total = 0;
 
     $nm_select = "UPDATE requisiciones SET costoestimado = $total WHERE id = $codigo"; 
         $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select;
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
         $rf = $this->Db->Execute($nm_select);
         if ($rf === false)
         {
             $this->Erro->mensagem (__FILE__, __LINE__, "banco", $this->Ini->Nm_lang['lang_errm_dber'], $this->Db->ErrorMsg());
             if ($this->Ini->sc_tem_trans_banco)
             {
                 $this->Db->RollbackTrans(); 
                 $this->Ini->sc_tem_trans_banco = false;
             }
             exit;
         }
         $rf->Close();
      ; 	
		
 
}
$_SESSION['scriptcase']['solicitar_RQ_new']['contr_erro'] = 'off';
}
function calcular_sugerido($id_articulo)
{
$_SESSION['scriptcase']['solicitar_RQ_new']['contr_erro'] = 'on';
if (!isset($_SESSION['sede_centro_costos'])) {$_SESSION['sede_centro_costos'] = "";}
if (!isset($this->sc_temp_sede_centro_costos)) {$this->sc_temp_sede_centro_costos = (isset($_SESSION['sede_centro_costos'])) ? $_SESSION['sede_centro_costos'] : "";}
  
$_SESSION['scriptcase']['solicitar_RQ_new']['contr_erro']='off';


 
      $nm_select = "SELECT 
if(round((SELECT ((COALESCE(sum(cant),0) / (select meses_sugerido from empresa_matriz)) * 
(select factor_seguridad from empresa_matriz)) FROM 
consolidado_ventas_diarias where 
arti =idarticulo and centro_costo=$this->sc_temp_sede_centro_costos and fecha >= (CURDATE() - INTERVAL
(select meses_sugerido*periodo_dias from empresa_matriz) DAY)) - (select COALESCE(f.cantidad,0) from exist_cc_consolidado as f  where f.centro_costo=$this->sc_temp_sede_centro_costos 
and f.articulo =     idarticulo)-   (select COALESCE (SUM(r.cant_pendiente),0) from articulo_req as r where r.producto=idarticulo and r.centrocosto = $this->sc_temp_sede_centro_costos and r.bandera <>'R')) <0 , 0 , round((SELECT ((COALESCE(sum(cant),0) / (select meses_sugerido from empresa_matriz)) * 
(select factor_seguridad from empresa_matriz)) FROM 
consolidado_ventas_diarias where 
arti =idarticulo and centro_costo=$this->sc_temp_sede_centro_costos and fecha >= (CURDATE() - INTERVAL
(select meses_sugerido*periodo_dias from empresa_matriz) DAY)) - (select COALESCE(f.cantidad,0) from exist_cc_consolidado as f  where f.centro_costo=$this->sc_temp_sede_centro_costos 
and f.articulo =     idarticulo) -   (select COALESCE (SUM(r.cant_pendiente),0) from articulo_req as r where r.producto=idarticulo and r.centrocosto = $this->sc_temp_sede_centro_costos and r.bandera <>'R')))	as sug


FROM 
    articulo
where 
    idarticulo=$id_articulo"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->dss = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $this->dss[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->dss = false;
          $this->dss_erro = $this->Db->ErrorMsg();
      } 
;
	
if(empty($this->dss ) or $this->dss[0][0]==NULL){
	$sugiere=0;		
}else{
	$sugiere=$this->dss[0][0];
}	




$mesanterior=$this->mes_anterior($id_articulo);

$mesactual=$this->mes_actual($id_articulo);

return array ($sugiere,$mesactual,$mesanterior);
if (isset($this->sc_temp_sede_centro_costos)) {$_SESSION['sede_centro_costos'] = $this->sc_temp_sede_centro_costos;}
$_SESSION['scriptcase']['solicitar_RQ_new']['contr_erro'] = 'off';
}
function mes_actual($articulo)
{
$_SESSION['scriptcase']['solicitar_RQ_new']['contr_erro'] = 'on';
if (!isset($_SESSION['sede_centro_costos'])) {$_SESSION['sede_centro_costos'] = "";}
if (!isset($this->sc_temp_sede_centro_costos)) {$this->sc_temp_sede_centro_costos = (isset($_SESSION['sede_centro_costos'])) ? $_SESSION['sede_centro_costos'] : "";}
  
$current_mes = date('m');
$current_y = date('Y');






 
      $nm_select = "
	SELECT 
		COALESCE(sum(cv.cantidad),0) as tott 
	FROM 
		articulo_cantidades_vendidas_tmp cv 
	WHERE 
		cv.articulo_id = $articulo AND 
		cv.centro_costo = $this->sc_temp_sede_centro_costos AND 
		MONTH(cv.fecha) = MONTH(CURDATE()) AND 
		YEAR(cv.fecha) = YEAR(CURDATE())
"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds4 = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 $SCrx->fields[0] = str_replace(',', '.', $SCrx->fields[0]);
                 $SCrx->fields[0] = (strpos(strtolower($SCrx->fields[0]), "e")) ? (float)$SCrx->fields[0] : $SCrx->fields[0];
                 $SCrx->fields[0] = (string)$SCrx->fields[0];
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $this->ds4[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds4 = false;
          $this->ds4_erro = $this->Db->ErrorMsg();
      } 
;

$venta_realact = $this->ds4[0][0] ? $this->ds4[0][0] : 0;


if($venta_realact<0)
	$venta_realact=0;

return $venta_realact;
if (isset($this->sc_temp_sede_centro_costos)) {$_SESSION['sede_centro_costos'] = $this->sc_temp_sede_centro_costos;}
$_SESSION['scriptcase']['solicitar_RQ_new']['contr_erro'] = 'off';
}
function mes_anterior($articulo_mes)
{
$_SESSION['scriptcase']['solicitar_RQ_new']['contr_erro'] = 'on';
if (!isset($_SESSION['sede_centro_costos'])) {$_SESSION['sede_centro_costos'] = "";}
if (!isset($this->sc_temp_sede_centro_costos)) {$this->sc_temp_sede_centro_costos = (isset($_SESSION['sede_centro_costos'])) ? $_SESSION['sede_centro_costos'] : "";}
  
$ano= date('Y', strtotime('-1 months', strtotime(date('Y-m-d'))));
$mesant= date('m', strtotime('-1 months', strtotime(date('Y-m-d'))));







 
      $nm_select = "
	SELECT 
		COALESCE(sum(cvd.cantidad),0) as tott 
	FROM 
		articulo_cantidades_vendidas_tmp cvd
	WHERE 
		cvd.articulo_id = $articulo_mes AND 
		cvd.centro_costo = $this->sc_temp_sede_centro_costos AND 
		MONTH(cvd.fecha) = MONTH(DATE_SUB(CURDATE(), INTERVAL 1 MONTH )) AND 
		YEAR(cvd.fecha) = YEAR(DATE_SUB(CURDATE(), INTERVAL 1 MONTH ))
"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds4 = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 $SCrx->fields[0] = str_replace(',', '.', $SCrx->fields[0]);
                 $SCrx->fields[0] = (strpos(strtolower($SCrx->fields[0]), "e")) ? (float)$SCrx->fields[0] : $SCrx->fields[0];
                 $SCrx->fields[0] = (string)$SCrx->fields[0];
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $this->ds4[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds4 = false;
          $this->ds4_erro = $this->Db->ErrorMsg();
      } 
;


$venta_realm = $this->ds4[0][0] ? $this->ds4[0][0] : 0;

if($venta_realm<0)
	$venta_realm=0;

return $venta_realm;
if (isset($this->sc_temp_sede_centro_costos)) {$_SESSION['sede_centro_costos'] = $this->sc_temp_sede_centro_costos;}
$_SESSION['scriptcase']['solicitar_RQ_new']['contr_erro'] = 'off';
}
}

?>
