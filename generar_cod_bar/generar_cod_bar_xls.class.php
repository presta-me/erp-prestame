<?php

class generar_cod_bar_xls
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
      if (!$_SESSION['sc_session'][$this->Ini->sc_page]['generar_cod_bar']['embutida']) {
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
          $_SESSION['sc_session'][$this->Ini->sc_page]['generar_cod_bar']['opcao'] = "";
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
                   nm_limpa_str_generar_cod_bar($cadapar[1]);
                   nm_protect_num_generar_cod_bar($cadapar[0], $cadapar[1]);
                   if ($cadapar[1] == "@ ") {$cadapar[1] = trim($cadapar[1]); }
                   $Tmp_par   = $cadapar[0];
                   $$Tmp_par = $cadapar[1];
                   if ($Tmp_par == "nmgp_opcao")
                   {
                       $_SESSION['sc_session'][$script_case_init]['generar_cod_bar']['opcao'] = $cadapar[1];
                   }
               }
          }
      }
      if (isset($codbar)) 
      {
          $_SESSION['codbar'] = $codbar;
          nm_limpa_str_generar_cod_bar($_SESSION["codbar"]);
      }
      if (isset($total_cod)) 
      {
          $_SESSION['total_cod'] = $total_cod;
          nm_limpa_str_generar_cod_bar($_SESSION["total_cod"]);
      }
      if (isset($codser)) 
      {
          $_SESSION['codser'] = $codser;
          nm_limpa_str_generar_cod_bar($_SESSION["codser"]);
      }
      if (isset($total_ser)) 
      {
          $_SESSION['total_ser'] = $total_ser;
          nm_limpa_str_generar_cod_bar($_SESSION["total_ser"]);
      }
      if (isset($total_chked)) 
      {
          $_SESSION['total_chked'] = $total_chked;
          nm_limpa_str_generar_cod_bar($_SESSION["total_chked"]);
      }
      if (isset($lim)) 
      {
          $_SESSION['lim'] = $lim;
          nm_limpa_str_generar_cod_bar($_SESSION["lim"]);
      }
      if (isset($total_limpiar)) 
      {
          $_SESSION['total_limpiar'] = $total_limpiar;
          nm_limpa_str_generar_cod_bar($_SESSION["total_limpiar"]);
      }
      if (isset($counter)) 
      {
          $_SESSION['counter'] = $counter;
          nm_limpa_str_generar_cod_bar($_SESSION["counter"]);
      }
      if (isset($arr_articulos)) 
      {
          $_SESSION['arr_articulos'] = $arr_articulos;
          nm_limpa_str_generar_cod_bar($_SESSION["arr_articulos"]);
      }
      if (isset($busco3)) 
      {
          $_SESSION['busco3'] = $busco3;
          nm_limpa_str_generar_cod_bar($_SESSION["busco3"]);
      }
      if (isset($k)) 
      {
          $_SESSION['k'] = $k;
          nm_limpa_str_generar_cod_bar($_SESSION["k"]);
      }
      if (isset($usr_login)) 
      {
          $_SESSION['usr_login'] = $usr_login;
          nm_limpa_str_generar_cod_bar($_SESSION["usr_login"]);
      }
      if (isset($usr_empresa)) 
      {
          $_SESSION['usr_empresa'] = $usr_empresa;
          nm_limpa_str_generar_cod_bar($_SESSION["usr_empresa"]);
      }
      if (isset($prueba)) 
      {
          $_SESSION['prueba'] = $prueba;
          nm_limpa_str_generar_cod_bar($_SESSION["prueba"]);
      }
      if (isset($counter_p)) 
      {
          $_SESSION['counter_p'] = $counter_p;
          nm_limpa_str_generar_cod_bar($_SESSION["counter_p"]);
      }
      if (isset($arr_articulos_p)) 
      {
          $_SESSION['arr_articulos_p'] = $arr_articulos_p;
          nm_limpa_str_generar_cod_bar($_SESSION["arr_articulos_p"]);
      }
      if (isset($counter_a)) 
      {
          $_SESSION['counter_a'] = $counter_a;
          nm_limpa_str_generar_cod_bar($_SESSION["counter_a"]);
      }
      if (isset($arr_articulos_a)) 
      {
          $_SESSION['arr_articulos_a'] = $arr_articulos_a;
          nm_limpa_str_generar_cod_bar($_SESSION["arr_articulos_a"]);
      }
      $this->Use_phpspreadsheet = (phpversion() >=  "7.3.9" && is_dir($this->Ini->path_third . '/phpspreadsheet')) ? true : false;
      $this->Xls_tot_col = 0;
      $this->Xls_row     = 0;
      $dir_raiz          = strrpos($_SERVER['PHP_SELF'],"/") ;  
      $dir_raiz          = substr($_SERVER['PHP_SELF'], 0, $dir_raiz + 1) ;  
      $this->nm_location = $this->Ini->sc_protocolo . $this->Ini->server . $dir_raiz; 
      if (!$_SESSION['sc_session'][$this->Ini->sc_page]['generar_cod_bar']['embutida'])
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
      if (!$_SESSION['sc_session'][$this->Ini->sc_page]['generar_cod_bar']['embutida'])
      { 
          $this->Tem_xls_res  = true;
          if (isset($_REQUEST['SC_module_export']) && $_REQUEST['SC_module_export'] != "")
          { 
              $this->Tem_xls_res = (strpos(" " . $_REQUEST['SC_module_export'], "resume") !== false || strpos(" " . $_REQUEST['SC_module_export'], "chart") !== false) ? true : false;
          } 
          if ($_SESSION['sc_session'][$this->Ini->sc_page]['generar_cod_bar']['SC_Ind_Groupby'] == "sc_free_total")
          {
              $this->Tem_xls_res  = false;
          }
          if ($_SESSION['sc_session'][$this->Ini->sc_page]['generar_cod_bar']['SC_Ind_Groupby'] == "sc_free_group_by" && empty($_SESSION['sc_session'][$this->Ini->sc_page]['generar_cod_bar']['SC_Gb_Free_cmp']))
          {
              $this->Tem_xls_res  = false;
          }
          if (!is_file($this->Ini->root . $this->Ini->path_link . "generar_cod_bar/generar_cod_bar_res_xls.class.php"))
          {
              $this->Tem_xls_res  = false;
          }
          if ($this->Tem_xls_res)
          { 
              require_once($this->Ini->path_aplicacao . "generar_cod_bar_res_xls.class.php");
              $this->Res_xls = new generar_cod_bar_res_xls();
              $this->prep_modulos("Res_xls");
          } 
          $this->Arquivo    = "sc_xls";
          $this->Arquivo   .= "_" . date("YmdHis") . "_" . rand(0, 1000);
          $this->Arq_zip    = $this->Arquivo . "_generar_cod_bar.zip";
          $this->Arquivo   .= "_generar_cod_bar" . $this->Xls_tp;
          $this->Tit_doc    = "generar_cod_bar" . $this->Xls_tp;
          $this->Tit_zip    = "generar_cod_bar.zip";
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
      require_once($this->Ini->path_aplicacao . "generar_cod_bar_total.class.php"); 
      $this->Tot = new generar_cod_bar_total($this->Ini->sc_page);
      $this->prep_modulos("Tot");
      $Gb_geral = "quebra_geral_" . $_SESSION['sc_session'][$this->Ini->sc_page]['generar_cod_bar']['SC_Ind_Groupby'];
      $this->Tot->$Gb_geral();
      $this->count_ger = $_SESSION['sc_session'][$this->Ini->sc_page]['generar_cod_bar']['tot_geral'][1];
      if (!$_SESSION['sc_session'][$this->Ini->sc_page]['generar_cod_bar']['embutida'] && !$this->Ini->sc_export_ajax) {
          require_once($this->Ini->path_lib_php . "/sc_progress_bar.php");
          $this->pb = new scProgressBar();
          $this->pb->setRoot($this->Ini->root);
          $this->pb->setDir($_SESSION['scriptcase']['generar_cod_bar']['glo_nm_path_imag_temp'] . "/");
          $this->pb->setProgressbarMd5($_GET['pbmd5']);
          $this->pb->initialize();
          $this->pb->setReturnUrl("./");
          $this->pb->setReturnOption($_SESSION['sc_session'][$this->Ini->sc_page]['generar_cod_bar']['xls_return']);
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
      if (isset($_SESSION['scriptcase']['sc_apl_conf']['generar_cod_bar']['field_display']) && !empty($_SESSION['scriptcase']['sc_apl_conf']['generar_cod_bar']['field_display']))
      {
          foreach ($_SESSION['scriptcase']['sc_apl_conf']['generar_cod_bar']['field_display'] as $NM_cada_field => $NM_cada_opc)
          {
              $this->NM_cmp_hidden[$NM_cada_field] = $NM_cada_opc;
          }
      }
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['generar_cod_bar']['usr_cmp_sel']) && !empty($_SESSION['sc_session'][$this->Ini->sc_page]['generar_cod_bar']['usr_cmp_sel']))
      {
          foreach ($_SESSION['sc_session'][$this->Ini->sc_page]['generar_cod_bar']['usr_cmp_sel'] as $NM_cada_field => $NM_cada_opc)
          {
              $this->NM_cmp_hidden[$NM_cada_field] = $NM_cada_opc;
          }
      }
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['generar_cod_bar']['php_cmp_sel']) && !empty($_SESSION['sc_session'][$this->Ini->sc_page]['generar_cod_bar']['php_cmp_sel']))
      {
          foreach ($_SESSION['sc_session'][$this->Ini->sc_page]['generar_cod_bar']['php_cmp_sel'] as $NM_cada_field => $NM_cada_opc)
          {
              $this->NM_cmp_hidden[$NM_cada_field] = $NM_cada_opc;
          }
      }
      foreach ($_SESSION['sc_session'][$this->Ini->sc_page]['generar_cod_bar']['field_order'] as $Cada_cmp)
      {
          if (!isset($this->NM_cmp_hidden[$Cada_cmp]) || $this->NM_cmp_hidden[$Cada_cmp] != "off")
          {
              $this->Xls_tot_col++;
          }
      }
      $this->sc_where_orig   = $_SESSION['sc_session'][$this->Ini->sc_page]['generar_cod_bar']['where_orig'];
      $this->sc_where_atual  = $_SESSION['sc_session'][$this->Ini->sc_page]['generar_cod_bar']['where_pesq'];
      $this->sc_where_filtro = $_SESSION['sc_session'][$this->Ini->sc_page]['generar_cod_bar']['where_pesq_filtro'];
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['generar_cod_bar']['campos_busca']) && !empty($_SESSION['sc_session'][$this->Ini->sc_page]['generar_cod_bar']['campos_busca']))
      { 
          $Busca_temp = $_SESSION['sc_session'][$this->Ini->sc_page]['generar_cod_bar']['campos_busca'];
          if ($_SESSION['scriptcase']['charset'] != "UTF-8")
          {
              $Busca_temp = NM_conv_charset($Busca_temp, $_SESSION['scriptcase']['charset'], "UTF-8");
          }
          $this->idcausacion = $Busca_temp['idcausacion']; 
          $tmp_pos = strpos($this->idcausacion, "##@@");
          if ($tmp_pos !== false && !is_array($this->idcausacion))
          {
              $this->idcausacion = substr($this->idcausacion, 0, $tmp_pos);
          }
          $this->articulo = $Busca_temp['articulo']; 
          $tmp_pos = strpos($this->articulo, "##@@");
          if ($tmp_pos !== false && !is_array($this->articulo))
          {
              $this->articulo = substr($this->articulo, 0, $tmp_pos);
          }
      } 
      $this->nm_where_dinamico = "";
      $_SESSION['scriptcase']['generar_cod_bar']['contr_erro'] = 'on';
if (!isset($_SESSION['k'])) {$_SESSION['k'] = "";}
if (!isset($this->sc_temp_k)) {$this->sc_temp_k = (isset($_SESSION['k'])) ? $_SESSION['k'] : "";}
if (!isset($_SESSION['busco3'])) {$_SESSION['busco3'] = "";}
if (!isset($this->sc_temp_busco3)) {$this->sc_temp_busco3 = (isset($_SESSION['busco3'])) ? $_SESSION['busco3'] : "";}
if (!isset($_SESSION['arr_articulos_p'])) {$_SESSION['arr_articulos_p'] = "";}
if (!isset($this->sc_temp_arr_articulos_p)) {$this->sc_temp_arr_articulos_p = (isset($_SESSION['arr_articulos_p'])) ? $_SESSION['arr_articulos_p'] : "";}
if (!isset($_SESSION['counter_p'])) {$_SESSION['counter_p'] = "";}
if (!isset($this->sc_temp_counter_p)) {$this->sc_temp_counter_p = (isset($_SESSION['counter_p'])) ? $_SESSION['counter_p'] : "";}
if (!isset($_SESSION['arr_articulos'])) {$_SESSION['arr_articulos'] = "";}
if (!isset($this->sc_temp_arr_articulos)) {$this->sc_temp_arr_articulos = (isset($_SESSION['arr_articulos'])) ? $_SESSION['arr_articulos'] : "";}
if (!isset($_SESSION['counter'])) {$_SESSION['counter'] = "";}
if (!isset($this->sc_temp_counter)) {$this->sc_temp_counter = (isset($_SESSION['counter'])) ? $_SESSION['counter'] : "";}
if (!isset($_SESSION['total_limpiar'])) {$_SESSION['total_limpiar'] = "";}
if (!isset($this->sc_temp_total_limpiar)) {$this->sc_temp_total_limpiar = (isset($_SESSION['total_limpiar'])) ? $_SESSION['total_limpiar'] : "";}
if (!isset($_SESSION['lim'])) {$_SESSION['lim'] = "";}
if (!isset($this->sc_temp_lim)) {$this->sc_temp_lim = (isset($_SESSION['lim'])) ? $_SESSION['lim'] : "";}
if (!isset($_SESSION['total_chked'])) {$_SESSION['total_chked'] = "";}
if (!isset($this->sc_temp_total_chked)) {$this->sc_temp_total_chked = (isset($_SESSION['total_chked'])) ? $_SESSION['total_chked'] : "";}
if (!isset($_SESSION['total_ser'])) {$_SESSION['total_ser'] = "";}
if (!isset($this->sc_temp_total_ser)) {$this->sc_temp_total_ser = (isset($_SESSION['total_ser'])) ? $_SESSION['total_ser'] : "";}
if (!isset($_SESSION['codser'])) {$_SESSION['codser'] = "";}
if (!isset($this->sc_temp_codser)) {$this->sc_temp_codser = (isset($_SESSION['codser'])) ? $_SESSION['codser'] : "";}
if (!isset($_SESSION['total_cod'])) {$_SESSION['total_cod'] = "";}
if (!isset($this->sc_temp_total_cod)) {$this->sc_temp_total_cod = (isset($_SESSION['total_cod'])) ? $_SESSION['total_cod'] : "";}
if (!isset($_SESSION['codbar'])) {$_SESSION['codbar'] = "";}
if (!isset($this->sc_temp_codbar)) {$this->sc_temp_codbar = (isset($_SESSION['codbar'])) ? $_SESSION['codbar'] : "";}
  $this->sc_temp_codbar = 0;
$this->sc_temp_total_cod = array();

$this->sc_temp_codser=0;
$this->sc_temp_total_ser = array();

$this->sc_temp_k=0;
$this->sc_temp_total_chked= array();

$this->sc_temp_lim=0;
$this->sc_temp_total_limpiar=array();

$this->sc_temp_counter = 0;
$this->sc_temp_arr_articulos = array();

$this->sc_temp_counter_p = 0;
$this->sc_temp_arr_articulos_p = array();


$save_current_where = $this->sc_where_atual ;



$this->sc_temp_busco3= str_replace("where", "and", $save_current_where);
if (isset($this->sc_temp_codbar)) {$_SESSION['codbar'] = $this->sc_temp_codbar;}
if (isset($this->sc_temp_total_cod)) {$_SESSION['total_cod'] = $this->sc_temp_total_cod;}
if (isset($this->sc_temp_codser)) {$_SESSION['codser'] = $this->sc_temp_codser;}
if (isset($this->sc_temp_total_ser)) {$_SESSION['total_ser'] = $this->sc_temp_total_ser;}
if (isset($this->sc_temp_total_chked)) {$_SESSION['total_chked'] = $this->sc_temp_total_chked;}
if (isset($this->sc_temp_lim)) {$_SESSION['lim'] = $this->sc_temp_lim;}
if (isset($this->sc_temp_total_limpiar)) {$_SESSION['total_limpiar'] = $this->sc_temp_total_limpiar;}
if (isset($this->sc_temp_counter)) {$_SESSION['counter'] = $this->sc_temp_counter;}
if (isset($this->sc_temp_arr_articulos)) {$_SESSION['arr_articulos'] = $this->sc_temp_arr_articulos;}
if (isset($this->sc_temp_counter_p)) {$_SESSION['counter_p'] = $this->sc_temp_counter_p;}
if (isset($this->sc_temp_arr_articulos_p)) {$_SESSION['arr_articulos_p'] = $this->sc_temp_arr_articulos_p;}
if (isset($this->sc_temp_busco3)) {$_SESSION['busco3'] = $this->sc_temp_busco3;}
if (isset($this->sc_temp_k)) {$_SESSION['k'] = $this->sc_temp_k;}
$_SESSION['scriptcase']['generar_cod_bar']['contr_erro'] = 'off'; 
      if  (!empty($this->nm_where_dinamico)) 
      {   
          $_SESSION['sc_session'][$this->Ini->sc_page]['generar_cod_bar']['where_pesq'] .= $this->nm_where_dinamico;
      }   
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['generar_cod_bar']['xls_name']))
      {
          $Pos = strrpos($_SESSION['sc_session'][$this->Ini->sc_page]['generar_cod_bar']['xls_name'], ".");
          if ($Pos === false) {
              $_SESSION['sc_session'][$this->Ini->sc_page]['generar_cod_bar']['xls_name'] .= $this->Xls_tp;
          }
          $this->Arquivo = $_SESSION['sc_session'][$this->Ini->sc_page]['generar_cod_bar']['xls_name'];
          $this->Arq_zip = $_SESSION['sc_session'][$this->Ini->sc_page]['generar_cod_bar']['xls_name'];
          $this->Tit_doc = $_SESSION['sc_session'][$this->Ini->sc_page]['generar_cod_bar']['xls_name'];
          $Pos = strrpos($_SESSION['sc_session'][$this->Ini->sc_page]['generar_cod_bar']['xls_name'], ".");
          if ($Pos !== false) {
              $this->Arq_zip = substr($_SESSION['sc_session'][$this->Ini->sc_page]['generar_cod_bar']['xls_name'], 0, $Pos);
          }
          $this->Arq_zip .= ".zip";
          $this->Tit_zip  = $this->Arq_zip;
          unset($_SESSION['sc_session'][$this->Ini->sc_page]['generar_cod_bar']['xls_name']);
          $this->Xls_f = $this->Ini->root . $this->Ini->path_imag_temp . "/" . $this->Arquivo;
          $this->Zip_f = $this->Ini->root . $this->Ini->path_imag_temp . "/" . $this->Arq_zip;
      }
      $this->arr_export = array('label' => array(), 'lines' => array());
      $this->arr_span   = array();

      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['generar_cod_bar']['embutida_label']) && $_SESSION['sc_session'][$this->Ini->sc_page]['generar_cod_bar']['embutida_label'])
      { 
          $this->count_span = 0;
          $this->Xls_row++;
          $this->proc_label();
          $_SESSION['scriptcase']['export_return'] = $this->arr_export;
          return;
      } 
      $this->nm_field_dinamico = array();
      $this->nm_order_dinamico = array();
      $nmgp_select_count = "SELECT count(*) AS countTest from (SELECT      _tmp_detalle_orden_compra.id,      articulo,      valor,      recibida,     idcausacion,     (select statusicon from generado where statusname=genera) as  statusicon,    (select pedido from _tmp_orden_compra where id=idcausacion) as pedido,  (select serial from _tmp_orden_compra where id=idcausacion) as serial,       (select COALESCE(a.valor_venta,0) from lista_precios_venta as a  where a.id_articulo=articulo and a.maestro_id=1 and a.centro_costo=(select ofsolicita from _tmp_orden_compra where  id=idcausacion) limit 1 )  	 as l1, 	  (select COALESCE(b.valor_venta,0) from lista_precios_venta as b where b.id_articulo=articulo and b.maestro_id=2 and b.centro_costo=(select ofsolicita from _tmp_orden_compra where  id=idcausacion)  limit 1)  	 as l2, 	  (select  COALESCE(c.valor_venta,0) from lista_precios_venta as c where c.id_articulo=articulo and c.maestro_id=3 and c.centro_costo=(select ofsolicita from _tmp_orden_compra where  id=idcausacion)  limit 1 )  	 as l3,  	  (select COALESCE(d.valor_venta,0) from lista_precios_venta as d where d.id_articulo=articulo and d.maestro_id=4 and d.centro_costo=(select ofsolicita from _tmp_orden_compra where  id=idcausacion)  limit 1)  	 as l4, 	  (select COALESCE(e.valor_venta,0) from lista_precios_venta as e where e.id_articulo=articulo and e.maestro_id=5 and e.centro_costo=(select ofsolicita from _tmp_orden_compra where  id=idcausacion)  limit 1 )  	 as l5 FROM      _tmp_detalle_orden_compra  where recibida >0  " . $_SESSION['busco3'] . ") nm_sel_esp"; 
      if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_sybase))
      { 
          $nmgp_select = "SELECT serial, articulo, recibida, l1, l2, l3, l4, l5, statusicon, valor, pedido, id from (SELECT      _tmp_detalle_orden_compra.id,      articulo,      valor,      recibida,     idcausacion,     (select statusicon from generado where statusname=genera) as  statusicon,    (select pedido from _tmp_orden_compra where id=idcausacion) as pedido,  (select serial from _tmp_orden_compra where id=idcausacion) as serial,       (select COALESCE(a.valor_venta,0) from lista_precios_venta as a  where a.id_articulo=articulo and a.maestro_id=1 and a.centro_costo=(select ofsolicita from _tmp_orden_compra where  id=idcausacion) limit 1 )  	 as l1, 	  (select COALESCE(b.valor_venta,0) from lista_precios_venta as b where b.id_articulo=articulo and b.maestro_id=2 and b.centro_costo=(select ofsolicita from _tmp_orden_compra where  id=idcausacion)  limit 1)  	 as l2, 	  (select  COALESCE(c.valor_venta,0) from lista_precios_venta as c where c.id_articulo=articulo and c.maestro_id=3 and c.centro_costo=(select ofsolicita from _tmp_orden_compra where  id=idcausacion)  limit 1 )  	 as l3,  	  (select COALESCE(d.valor_venta,0) from lista_precios_venta as d where d.id_articulo=articulo and d.maestro_id=4 and d.centro_costo=(select ofsolicita from _tmp_orden_compra where  id=idcausacion)  limit 1)  	 as l4, 	  (select COALESCE(e.valor_venta,0) from lista_precios_venta as e where e.id_articulo=articulo and e.maestro_id=5 and e.centro_costo=(select ofsolicita from _tmp_orden_compra where  id=idcausacion)  limit 1 )  	 as l5 FROM      _tmp_detalle_orden_compra  where recibida >0  " . $_SESSION['busco3'] . ") nm_sel_esp"; 
      } 
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mysql))
      { 
          $nmgp_select = "SELECT serial, articulo, recibida, l1, l2, l3, l4, l5, statusicon, valor, pedido, id from (SELECT      _tmp_detalle_orden_compra.id,      articulo,      valor,      recibida,     idcausacion,     (select statusicon from generado where statusname=genera) as  statusicon,    (select pedido from _tmp_orden_compra where id=idcausacion) as pedido,  (select serial from _tmp_orden_compra where id=idcausacion) as serial,       (select COALESCE(a.valor_venta,0) from lista_precios_venta as a  where a.id_articulo=articulo and a.maestro_id=1 and a.centro_costo=(select ofsolicita from _tmp_orden_compra where  id=idcausacion) limit 1 )  	 as l1, 	  (select COALESCE(b.valor_venta,0) from lista_precios_venta as b where b.id_articulo=articulo and b.maestro_id=2 and b.centro_costo=(select ofsolicita from _tmp_orden_compra where  id=idcausacion)  limit 1)  	 as l2, 	  (select  COALESCE(c.valor_venta,0) from lista_precios_venta as c where c.id_articulo=articulo and c.maestro_id=3 and c.centro_costo=(select ofsolicita from _tmp_orden_compra where  id=idcausacion)  limit 1 )  	 as l3,  	  (select COALESCE(d.valor_venta,0) from lista_precios_venta as d where d.id_articulo=articulo and d.maestro_id=4 and d.centro_costo=(select ofsolicita from _tmp_orden_compra where  id=idcausacion)  limit 1)  	 as l4, 	  (select COALESCE(e.valor_venta,0) from lista_precios_venta as e where e.id_articulo=articulo and e.maestro_id=5 and e.centro_costo=(select ofsolicita from _tmp_orden_compra where  id=idcausacion)  limit 1 )  	 as l5 FROM      _tmp_detalle_orden_compra  where recibida >0  " . $_SESSION['busco3'] . ") nm_sel_esp"; 
      } 
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
      { 
          $nmgp_select = "SELECT serial, articulo, recibida, l1, l2, l3, l4, l5, statusicon, valor, pedido, id from (SELECT      _tmp_detalle_orden_compra.id,      articulo,      valor,      recibida,     idcausacion,     (select statusicon from generado where statusname=genera) as  statusicon,    (select pedido from _tmp_orden_compra where id=idcausacion) as pedido,  (select serial from _tmp_orden_compra where id=idcausacion) as serial,       (select COALESCE(a.valor_venta,0) from lista_precios_venta as a  where a.id_articulo=articulo and a.maestro_id=1 and a.centro_costo=(select ofsolicita from _tmp_orden_compra where  id=idcausacion) limit 1 )  	 as l1, 	  (select COALESCE(b.valor_venta,0) from lista_precios_venta as b where b.id_articulo=articulo and b.maestro_id=2 and b.centro_costo=(select ofsolicita from _tmp_orden_compra where  id=idcausacion)  limit 1)  	 as l2, 	  (select  COALESCE(c.valor_venta,0) from lista_precios_venta as c where c.id_articulo=articulo and c.maestro_id=3 and c.centro_costo=(select ofsolicita from _tmp_orden_compra where  id=idcausacion)  limit 1 )  	 as l3,  	  (select COALESCE(d.valor_venta,0) from lista_precios_venta as d where d.id_articulo=articulo and d.maestro_id=4 and d.centro_costo=(select ofsolicita from _tmp_orden_compra where  id=idcausacion)  limit 1)  	 as l4, 	  (select COALESCE(e.valor_venta,0) from lista_precios_venta as e where e.id_articulo=articulo and e.maestro_id=5 and e.centro_costo=(select ofsolicita from _tmp_orden_compra where  id=idcausacion)  limit 1 )  	 as l5 FROM      _tmp_detalle_orden_compra  where recibida >0  " . $_SESSION['busco3'] . ") nm_sel_esp"; 
      } 
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_oracle))
      { 
          $nmgp_select = "SELECT serial, articulo, recibida, l1, l2, l3, l4, l5, statusicon, valor, pedido, id from (SELECT      _tmp_detalle_orden_compra.id,      articulo,      valor,      recibida,     idcausacion,     (select statusicon from generado where statusname=genera) as  statusicon,    (select pedido from _tmp_orden_compra where id=idcausacion) as pedido,  (select serial from _tmp_orden_compra where id=idcausacion) as serial,       (select COALESCE(a.valor_venta,0) from lista_precios_venta as a  where a.id_articulo=articulo and a.maestro_id=1 and a.centro_costo=(select ofsolicita from _tmp_orden_compra where  id=idcausacion) limit 1 )  	 as l1, 	  (select COALESCE(b.valor_venta,0) from lista_precios_venta as b where b.id_articulo=articulo and b.maestro_id=2 and b.centro_costo=(select ofsolicita from _tmp_orden_compra where  id=idcausacion)  limit 1)  	 as l2, 	  (select  COALESCE(c.valor_venta,0) from lista_precios_venta as c where c.id_articulo=articulo and c.maestro_id=3 and c.centro_costo=(select ofsolicita from _tmp_orden_compra where  id=idcausacion)  limit 1 )  	 as l3,  	  (select COALESCE(d.valor_venta,0) from lista_precios_venta as d where d.id_articulo=articulo and d.maestro_id=4 and d.centro_costo=(select ofsolicita from _tmp_orden_compra where  id=idcausacion)  limit 1)  	 as l4, 	  (select COALESCE(e.valor_venta,0) from lista_precios_venta as e where e.id_articulo=articulo and e.maestro_id=5 and e.centro_costo=(select ofsolicita from _tmp_orden_compra where  id=idcausacion)  limit 1 )  	 as l5 FROM      _tmp_detalle_orden_compra  where recibida >0  " . $_SESSION['busco3'] . ") nm_sel_esp"; 
       } 
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_informix))
      { 
          $nmgp_select = "SELECT serial, articulo, recibida, l1, l2, l3, l4, l5, statusicon, valor, pedido, id from (SELECT      _tmp_detalle_orden_compra.id,      articulo,      valor,      recibida,     idcausacion,     (select statusicon from generado where statusname=genera) as  statusicon,    (select pedido from _tmp_orden_compra where id=idcausacion) as pedido,  (select serial from _tmp_orden_compra where id=idcausacion) as serial,       (select COALESCE(a.valor_venta,0) from lista_precios_venta as a  where a.id_articulo=articulo and a.maestro_id=1 and a.centro_costo=(select ofsolicita from _tmp_orden_compra where  id=idcausacion) limit 1 )  	 as l1, 	  (select COALESCE(b.valor_venta,0) from lista_precios_venta as b where b.id_articulo=articulo and b.maestro_id=2 and b.centro_costo=(select ofsolicita from _tmp_orden_compra where  id=idcausacion)  limit 1)  	 as l2, 	  (select  COALESCE(c.valor_venta,0) from lista_precios_venta as c where c.id_articulo=articulo and c.maestro_id=3 and c.centro_costo=(select ofsolicita from _tmp_orden_compra where  id=idcausacion)  limit 1 )  	 as l3,  	  (select COALESCE(d.valor_venta,0) from lista_precios_venta as d where d.id_articulo=articulo and d.maestro_id=4 and d.centro_costo=(select ofsolicita from _tmp_orden_compra where  id=idcausacion)  limit 1)  	 as l4, 	  (select COALESCE(e.valor_venta,0) from lista_precios_venta as e where e.id_articulo=articulo and e.maestro_id=5 and e.centro_costo=(select ofsolicita from _tmp_orden_compra where  id=idcausacion)  limit 1 )  	 as l5 FROM      _tmp_detalle_orden_compra  where recibida >0  " . $_SESSION['busco3'] . ") nm_sel_esp"; 
       } 
      else 
      { 
          $nmgp_select = "SELECT serial, articulo, recibida, l1, l2, l3, l4, l5, statusicon, valor, pedido, id from (SELECT      _tmp_detalle_orden_compra.id,      articulo,      valor,      recibida,     idcausacion,     (select statusicon from generado where statusname=genera) as  statusicon,    (select pedido from _tmp_orden_compra where id=idcausacion) as pedido,  (select serial from _tmp_orden_compra where id=idcausacion) as serial,       (select COALESCE(a.valor_venta,0) from lista_precios_venta as a  where a.id_articulo=articulo and a.maestro_id=1 and a.centro_costo=(select ofsolicita from _tmp_orden_compra where  id=idcausacion) limit 1 )  	 as l1, 	  (select COALESCE(b.valor_venta,0) from lista_precios_venta as b where b.id_articulo=articulo and b.maestro_id=2 and b.centro_costo=(select ofsolicita from _tmp_orden_compra where  id=idcausacion)  limit 1)  	 as l2, 	  (select  COALESCE(c.valor_venta,0) from lista_precios_venta as c where c.id_articulo=articulo and c.maestro_id=3 and c.centro_costo=(select ofsolicita from _tmp_orden_compra where  id=idcausacion)  limit 1 )  	 as l3,  	  (select COALESCE(d.valor_venta,0) from lista_precios_venta as d where d.id_articulo=articulo and d.maestro_id=4 and d.centro_costo=(select ofsolicita from _tmp_orden_compra where  id=idcausacion)  limit 1)  	 as l4, 	  (select COALESCE(e.valor_venta,0) from lista_precios_venta as e where e.id_articulo=articulo and e.maestro_id=5 and e.centro_costo=(select ofsolicita from _tmp_orden_compra where  id=idcausacion)  limit 1 )  	 as l5 FROM      _tmp_detalle_orden_compra  where recibida >0  " . $_SESSION['busco3'] . ") nm_sel_esp"; 
      } 
      $nmgp_select .= " " . $_SESSION['sc_session'][$this->Ini->sc_page]['generar_cod_bar']['where_pesq'];
      $nmgp_select_count .= " " . $_SESSION['sc_session'][$this->Ini->sc_page]['generar_cod_bar']['where_pesq'];
      $nmgp_order_by = $_SESSION['sc_session'][$this->Ini->sc_page]['generar_cod_bar']['order_grid'];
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
         $this->serial = $rs->fields[0] ;  
         $this->articulo = $rs->fields[1] ;  
         $this->articulo = (string)$this->articulo;
         $this->recibida = $rs->fields[2] ;  
         $this->recibida = (strpos(strtolower($this->recibida), "e")) ? (float)$this->recibida : $this->recibida; 
         $this->recibida = (string)$this->recibida;
         $this->l1 = $rs->fields[3] ;  
         $this->l1 =  str_replace(",", ".", $this->l1);
         $this->l1 = (strpos(strtolower($this->l1), "e")) ? (float)$this->l1 : $this->l1; 
         $this->l1 = (string)$this->l1;
         $this->l2 = $rs->fields[4] ;  
         $this->l2 =  str_replace(",", ".", $this->l2);
         $this->l2 = (strpos(strtolower($this->l2), "e")) ? (float)$this->l2 : $this->l2; 
         $this->l2 = (string)$this->l2;
         $this->l3 = $rs->fields[5] ;  
         $this->l3 =  str_replace(",", ".", $this->l3);
         $this->l3 = (strpos(strtolower($this->l3), "e")) ? (float)$this->l3 : $this->l3; 
         $this->l3 = (string)$this->l3;
         $this->l4 = $rs->fields[6] ;  
         $this->l4 =  str_replace(",", ".", $this->l4);
         $this->l4 = (strpos(strtolower($this->l4), "e")) ? (float)$this->l4 : $this->l4; 
         $this->l4 = (string)$this->l4;
         $this->l5 = $rs->fields[7] ;  
         $this->l5 =  str_replace(",", ".", $this->l5);
         $this->l5 = (strpos(strtolower($this->l5), "e")) ? (float)$this->l5 : $this->l5; 
         $this->l5 = (string)$this->l5;
         $this->statusicon = $rs->fields[8] ;  
         $this->valor = $rs->fields[9] ;  
         $this->valor =  str_replace(",", ".", $this->valor);
         $this->valor = (strpos(strtolower($this->valor), "e")) ? (float)$this->valor : $this->valor; 
         $this->valor = (string)$this->valor;
         $this->pedido = $rs->fields[10] ;  
         $this->pedido = (string)$this->pedido;
         $this->id = $rs->fields[11] ;  
         $this->id = (string)$this->id;
   $_SESSION['scriptcase']['generar_cod_bar']['contr_erro'] = 'on';
  ?>
<link rel="stylesheet" type="text/css" href="<?php echo sc_url_library('prj', 'paceJS', 'pace/themes/blue/pace-theme-center-circle.css'); ?>" />

<script data_pace-options='{"ghosTime", 2000}' src="<?php echo sc_url_library('prj', 'paceJS','pace/pace.js');?>"></script>

<?php
$_SESSION['scriptcase']['generar_cod_bar']['contr_erro'] = 'off';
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
         if (!$_SESSION['sc_session'][$this->Ini->sc_page]['generar_cod_bar']['embutida'] && !$this->Ini->sc_export_ajax) {
             $Mens_bar = NM_charset_to_utf8($this->Ini->Nm_lang['lang_othr_prcs']);
             $this->pb->setProgressbarMessage($Mens_bar . ": " . $this->SC_seq_register . $PB_tot);
             $this->pb->addSteps(1);
         }
         $this->Xls_col = 0;
         $this->Xls_row++;
         $this->serial = $rs->fields[0] ;  
         $this->articulo = $rs->fields[1] ;  
         $this->articulo = (string)$this->articulo;
         $this->recibida = $rs->fields[2] ;  
         $this->recibida = (strpos(strtolower($this->recibida), "e")) ? (float)$this->recibida : $this->recibida; 
         $this->recibida = (string)$this->recibida;
         $this->l1 = $rs->fields[3] ;  
         $this->l1 =  str_replace(",", ".", $this->l1);
         $this->l1 = (strpos(strtolower($this->l1), "e")) ? (float)$this->l1 : $this->l1; 
         $this->l1 = (string)$this->l1;
         $this->l2 = $rs->fields[4] ;  
         $this->l2 =  str_replace(",", ".", $this->l2);
         $this->l2 = (strpos(strtolower($this->l2), "e")) ? (float)$this->l2 : $this->l2; 
         $this->l2 = (string)$this->l2;
         $this->l3 = $rs->fields[5] ;  
         $this->l3 =  str_replace(",", ".", $this->l3);
         $this->l3 = (strpos(strtolower($this->l3), "e")) ? (float)$this->l3 : $this->l3; 
         $this->l3 = (string)$this->l3;
         $this->l4 = $rs->fields[6] ;  
         $this->l4 =  str_replace(",", ".", $this->l4);
         $this->l4 = (strpos(strtolower($this->l4), "e")) ? (float)$this->l4 : $this->l4; 
         $this->l4 = (string)$this->l4;
         $this->l5 = $rs->fields[7] ;  
         $this->l5 =  str_replace(",", ".", $this->l5);
         $this->l5 = (strpos(strtolower($this->l5), "e")) ? (float)$this->l5 : $this->l5; 
         $this->l5 = (string)$this->l5;
         $this->statusicon = $rs->fields[8] ;  
         $this->valor = $rs->fields[9] ;  
         $this->valor =  str_replace(",", ".", $this->valor);
         $this->valor = (strpos(strtolower($this->valor), "e")) ? (float)$this->valor : $this->valor; 
         $this->valor = (string)$this->valor;
         $this->pedido = $rs->fields[10] ;  
         $this->pedido = (string)$this->pedido;
         $this->id = $rs->fields[11] ;  
         $this->id = (string)$this->id;
     if ($this->groupby_show == "S") {
         if ($_SESSION['sc_session'][$this->Ini->sc_page]['generar_cod_bar']['embutida'])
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
         if ($_SESSION['sc_session'][$this->Ini->sc_page]['generar_cod_bar']['embutida'])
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
         //----- lookup - articulo
         $this->look_articulo = $this->articulo; 
         $this->Lookup->lookup_articulo($this->look_articulo, $this->articulo) ; 
         $this->look_articulo = ($this->look_articulo == "&nbsp;") ? "" : $this->look_articulo; 
         $this->sc_proc_grid = true; 
         foreach ($_SESSION['sc_session'][$this->Ini->sc_page]['generar_cod_bar']['field_order'] as $Cada_col)
         { 
            if (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off")
            { 
                if ($_SESSION['sc_session'][$this->Ini->sc_page]['generar_cod_bar']['embutida'])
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
         if (isset($this->NM_Row_din) && !$_SESSION['sc_session'][$this->Ini->sc_page]['generar_cod_bar']['embutida'])
         { 
             foreach ($this->NM_Row_din as $row => $height) 
             { 
                 $this->Nm_ActiveSheet->getRowDimension($row)->setRowHeight($height);
             } 
         } 
         $rs->MoveNext();
      }
      $this->xls_set_style();
      if ($_SESSION['sc_session'][$this->Ini->sc_page]['generar_cod_bar']['embutida'] && $prim_reg)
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
      if (isset($this->NM_Col_din) && !$_SESSION['sc_session'][$this->Ini->sc_page]['generar_cod_bar']['embutida'])
      { 
          foreach ($this->NM_Col_din as $col => $width)
          { 
              $this->Nm_ActiveSheet->getColumnDimension($col)->setWidth($width / 5);
          } 
      } 
      if ($this->groupby_show == "S") {
      }
      if (!$_SESSION['sc_session'][$this->Ini->sc_page]['generar_cod_bar']['embutida'])
      { 
          if ($this->Tem_xls_res)
          { 
              $_SESSION['sc_session'][$this->Ini->sc_page]['generar_cod_bar']['xls_res_grid'] = true;
              if (!$this->Ini->sc_export_ajax) {
                  $this->PB_dif = intval ($this->PB_dif / 2);
                  $Mens_bar  = NM_charset_to_utf8($this->Ini->Nm_lang['lang_othr_prcs']);
                  $Mens_smry = NM_charset_to_utf8($this->Ini->Nm_lang['lang_othr_smry_titl']);
                  $this->pb->setProgressbarMessage($Mens_bar . ": " . $Mens_smry);
                  $this->pb->addSteps($this->PB_dif);
              }
              $this->Res_xls->monta_xls();
              if ($this->Use_phpspreadsheet) {
                  $Xls_res = \PhpOffice\PhpSpreadsheet\IOFactory::load($_SESSION['sc_session'][$this->Ini->sc_page]['generar_cod_bar']['xls_res_sheet']);
              }
              else {
                  $Xls_res = PHPExcel_IOFactory::load($_SESSION['sc_session'][$this->Ini->sc_page]['generar_cod_bar']['xls_res_sheet']);
              }
              foreach($Xls_res->getAllSheets() as $sheet)
              {
                  $this->Xls_dados->addExternalSheet($sheet);
              }
              unset($_SESSION['sc_session'][$this->Ini->sc_page]['generar_cod_bar']['xls_res_grid']);
              unlink($_SESSION['sc_session'][$this->Ini->sc_page]['generar_cod_bar']['xls_res_sheet']);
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
      if(isset($_SESSION['sc_session'][$this->Ini->sc_page]['generar_cod_bar']['export_sel_columns']['field_order']))
      {
          $_SESSION['sc_session'][$this->Ini->sc_page]['generar_cod_bar']['field_order'] = $_SESSION['sc_session'][$this->Ini->sc_page]['generar_cod_bar']['export_sel_columns']['field_order'];
          unset($_SESSION['sc_session'][$this->Ini->sc_page]['generar_cod_bar']['export_sel_columns']['field_order']);
      }
      if(isset($_SESSION['sc_session'][$this->Ini->sc_page]['generar_cod_bar']['export_sel_columns']['usr_cmp_sel']))
      {
          $_SESSION['sc_session'][$this->Ini->sc_page]['generar_cod_bar']['usr_cmp_sel'] = $_SESSION['sc_session'][$this->Ini->sc_page]['generar_cod_bar']['export_sel_columns']['usr_cmp_sel'];
          unset($_SESSION['sc_session'][$this->Ini->sc_page]['generar_cod_bar']['export_sel_columns']['usr_cmp_sel']);
      }
      $rs->Close();
   }
   function proc_label()
   { 
      foreach ($_SESSION['sc_session'][$this->Ini->sc_page]['generar_cod_bar']['field_order'] as $Cada_col)
      { 
          $SC_Label = (isset($this->New_label['serial'])) ? $this->New_label['serial'] : "Serial"; 
          if ($Cada_col == "serial" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              $this->count_span++;
              $current_cell_ref = $this->calc_cell($this->Xls_col);
              $SC_Label = NM_charset_to_utf8($SC_Label);
              if ($_SESSION['sc_session'][$this->Ini->sc_page]['generar_cod_bar']['embutida'])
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
          $SC_Label = (isset($this->New_label['articulo'])) ? $this->New_label['articulo'] : "Articulo"; 
          if ($Cada_col == "articulo" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              $this->count_span++;
              $current_cell_ref = $this->calc_cell($this->Xls_col);
              $SC_Label = NM_charset_to_utf8($SC_Label);
              if ($_SESSION['sc_session'][$this->Ini->sc_page]['generar_cod_bar']['embutida'])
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
          $SC_Label = (isset($this->New_label['recibida'])) ? $this->New_label['recibida'] : "Cant"; 
          if ($Cada_col == "recibida" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              $this->count_span++;
              $current_cell_ref = $this->calc_cell($this->Xls_col);
              $SC_Label = NM_charset_to_utf8($SC_Label);
              if ($_SESSION['sc_session'][$this->Ini->sc_page]['generar_cod_bar']['embutida'])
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
          $SC_Label = (isset($this->New_label['l1'])) ? $this->New_label['l1'] : "L 1"; 
          if ($Cada_col == "l1" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              $this->count_span++;
              $current_cell_ref = $this->calc_cell($this->Xls_col);
              $SC_Label = NM_charset_to_utf8($SC_Label);
              if ($_SESSION['sc_session'][$this->Ini->sc_page]['generar_cod_bar']['embutida'])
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
          $SC_Label = (isset($this->New_label['l2'])) ? $this->New_label['l2'] : "L 2"; 
          if ($Cada_col == "l2" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              $this->count_span++;
              $current_cell_ref = $this->calc_cell($this->Xls_col);
              $SC_Label = NM_charset_to_utf8($SC_Label);
              if ($_SESSION['sc_session'][$this->Ini->sc_page]['generar_cod_bar']['embutida'])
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
          $SC_Label = (isset($this->New_label['l3'])) ? $this->New_label['l3'] : "L 3"; 
          if ($Cada_col == "l3" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              $this->count_span++;
              $current_cell_ref = $this->calc_cell($this->Xls_col);
              $SC_Label = NM_charset_to_utf8($SC_Label);
              if ($_SESSION['sc_session'][$this->Ini->sc_page]['generar_cod_bar']['embutida'])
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
          $SC_Label = (isset($this->New_label['l4'])) ? $this->New_label['l4'] : "L 4"; 
          if ($Cada_col == "l4" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              $this->count_span++;
              $current_cell_ref = $this->calc_cell($this->Xls_col);
              $SC_Label = NM_charset_to_utf8($SC_Label);
              if ($_SESSION['sc_session'][$this->Ini->sc_page]['generar_cod_bar']['embutida'])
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
          $SC_Label = (isset($this->New_label['l5'])) ? $this->New_label['l5'] : "L 5"; 
          if ($Cada_col == "l5" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              $this->count_span++;
              $current_cell_ref = $this->calc_cell($this->Xls_col);
              $SC_Label = NM_charset_to_utf8($SC_Label);
              if ($_SESSION['sc_session'][$this->Ini->sc_page]['generar_cod_bar']['embutida'])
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
          $SC_Label = (isset($this->New_label['statusicon'])) ? $this->New_label['statusicon'] : ""; 
          if ($Cada_col == "statusicon" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              $this->count_span++;
              $current_cell_ref = $this->calc_cell($this->Xls_col);
              $SC_Label = NM_charset_to_utf8($SC_Label);
              if ($_SESSION['sc_session'][$this->Ini->sc_page]['generar_cod_bar']['embutida'])
              { 
                  $this->arr_export['label'][$this->Xls_col]['data']     = $SC_Label;
                  $this->arr_export['label'][$this->Xls_col]['align']    = "left";
                  $this->arr_export['label'][$this->Xls_col]['autosize'] = "n";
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
              }
              $this->Xls_col++;
          }
          $SC_Label = (isset($this->New_label['valor'])) ? $this->New_label['valor'] : "Vlr.Compra"; 
          if ($Cada_col == "valor" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              $this->count_span++;
              $current_cell_ref = $this->calc_cell($this->Xls_col);
              $SC_Label = NM_charset_to_utf8($SC_Label);
              if ($_SESSION['sc_session'][$this->Ini->sc_page]['generar_cod_bar']['embutida'])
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
          $SC_Label = (isset($this->New_label['pedido'])) ? $this->New_label['pedido'] : "Pedido"; 
          if ($Cada_col == "pedido" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              $this->count_span++;
              $current_cell_ref = $this->calc_cell($this->Xls_col);
              $SC_Label = NM_charset_to_utf8($SC_Label);
              if ($_SESSION['sc_session'][$this->Ini->sc_page]['generar_cod_bar']['embutida'])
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
   //----- serial
   function NM_export_serial()
   {
         $current_cell_ref = $this->calc_cell($this->Xls_col);
         if (!isset($this->NM_ctrl_style[$current_cell_ref])) {
             $this->NM_ctrl_style[$current_cell_ref]['ini'] = $this->Xls_row;
             $this->NM_ctrl_style[$current_cell_ref]['align'] = "LEFT"; 
         }
         $this->NM_ctrl_style[$current_cell_ref]['end'] = $this->Xls_row;
         $this->serial = html_entity_decode($this->serial, ENT_COMPAT, $_SESSION['scriptcase']['charset']);
         $this->serial = strip_tags($this->serial);
         $this->serial = NM_charset_to_utf8($this->serial);
         if ($this->Use_phpspreadsheet) {
             $this->Nm_ActiveSheet->setCellValueExplicit($current_cell_ref . $this->Xls_row, $this->serial, \PhpOffice\PhpSpreadsheet\Cell\DataType::TYPE_STRING);
         }
         else {
             $this->Nm_ActiveSheet->setCellValueExplicit($current_cell_ref . $this->Xls_row, $this->serial, PHPExcel_Cell_DataType::TYPE_STRING);
         }
         $this->Xls_col++;
   }
   //----- articulo
   function NM_export_articulo()
   {
         $current_cell_ref = $this->calc_cell($this->Xls_col);
         if (!isset($this->NM_ctrl_style[$current_cell_ref])) {
             $this->NM_ctrl_style[$current_cell_ref]['ini'] = $this->Xls_row;
             $this->NM_ctrl_style[$current_cell_ref]['align'] = "LEFT"; 
         }
         $this->NM_ctrl_style[$current_cell_ref]['end'] = $this->Xls_row;
         $this->look_articulo = html_entity_decode($this->look_articulo, ENT_COMPAT, $_SESSION['scriptcase']['charset']);
         $this->look_articulo = strip_tags($this->look_articulo);
         $this->look_articulo = NM_charset_to_utf8($this->look_articulo);
         if ($this->Use_phpspreadsheet) {
             $this->Nm_ActiveSheet->setCellValueExplicit($current_cell_ref . $this->Xls_row, $this->look_articulo, \PhpOffice\PhpSpreadsheet\Cell\DataType::TYPE_STRING);
         }
         else {
             $this->Nm_ActiveSheet->setCellValueExplicit($current_cell_ref . $this->Xls_row, $this->look_articulo, PHPExcel_Cell_DataType::TYPE_STRING);
         }
         $this->Xls_col++;
   }
   //----- recibida
   function NM_export_recibida()
   {
         $current_cell_ref = $this->calc_cell($this->Xls_col);
         if (!isset($this->NM_ctrl_style[$current_cell_ref])) {
             $this->NM_ctrl_style[$current_cell_ref]['ini'] = $this->Xls_row;
             $this->NM_ctrl_style[$current_cell_ref]['align'] = "RIGHT"; 
         }
         $this->NM_ctrl_style[$current_cell_ref]['end'] = $this->Xls_row;
         $this->recibida = NM_charset_to_utf8($this->recibida);
         if (is_numeric($this->recibida))
         {
             $this->NM_ctrl_style[$current_cell_ref]['format'] = '#,##0';
         }
         $this->Nm_ActiveSheet->setCellValue($current_cell_ref . $this->Xls_row, $this->recibida);
         $this->Xls_col++;
   }
   //----- l1
   function NM_export_l1()
   {
         $current_cell_ref = $this->calc_cell($this->Xls_col);
         if (!isset($this->NM_ctrl_style[$current_cell_ref])) {
             $this->NM_ctrl_style[$current_cell_ref]['ini'] = $this->Xls_row;
             $this->NM_ctrl_style[$current_cell_ref]['align'] = "RIGHT"; 
         }
         $this->NM_ctrl_style[$current_cell_ref]['end'] = $this->Xls_row;
         $this->l1 = NM_charset_to_utf8($this->l1);
         if (is_numeric($this->l1))
         {
             $this->NM_ctrl_style[$current_cell_ref]['format'] = '#,##0.00';
         }
         $this->Nm_ActiveSheet->setCellValue($current_cell_ref . $this->Xls_row, $this->l1);
         $this->Xls_col++;
   }
   //----- l2
   function NM_export_l2()
   {
         $current_cell_ref = $this->calc_cell($this->Xls_col);
         if (!isset($this->NM_ctrl_style[$current_cell_ref])) {
             $this->NM_ctrl_style[$current_cell_ref]['ini'] = $this->Xls_row;
             $this->NM_ctrl_style[$current_cell_ref]['align'] = "RIGHT"; 
         }
         $this->NM_ctrl_style[$current_cell_ref]['end'] = $this->Xls_row;
         $this->l2 = NM_charset_to_utf8($this->l2);
         if (is_numeric($this->l2))
         {
             $this->NM_ctrl_style[$current_cell_ref]['format'] = '#,##0.00';
         }
         $this->Nm_ActiveSheet->setCellValue($current_cell_ref . $this->Xls_row, $this->l2);
         $this->Xls_col++;
   }
   //----- l3
   function NM_export_l3()
   {
         $current_cell_ref = $this->calc_cell($this->Xls_col);
         if (!isset($this->NM_ctrl_style[$current_cell_ref])) {
             $this->NM_ctrl_style[$current_cell_ref]['ini'] = $this->Xls_row;
             $this->NM_ctrl_style[$current_cell_ref]['align'] = "RIGHT"; 
         }
         $this->NM_ctrl_style[$current_cell_ref]['end'] = $this->Xls_row;
         $this->l3 = NM_charset_to_utf8($this->l3);
         if (is_numeric($this->l3))
         {
             $this->NM_ctrl_style[$current_cell_ref]['format'] = '#,##0.00';
         }
         $this->Nm_ActiveSheet->setCellValue($current_cell_ref . $this->Xls_row, $this->l3);
         $this->Xls_col++;
   }
   //----- l4
   function NM_export_l4()
   {
         $current_cell_ref = $this->calc_cell($this->Xls_col);
         if (!isset($this->NM_ctrl_style[$current_cell_ref])) {
             $this->NM_ctrl_style[$current_cell_ref]['ini'] = $this->Xls_row;
             $this->NM_ctrl_style[$current_cell_ref]['align'] = "RIGHT"; 
         }
         $this->NM_ctrl_style[$current_cell_ref]['end'] = $this->Xls_row;
         $this->l4 = NM_charset_to_utf8($this->l4);
         if (is_numeric($this->l4))
         {
             $this->NM_ctrl_style[$current_cell_ref]['format'] = '#,##0.00';
         }
         $this->Nm_ActiveSheet->setCellValue($current_cell_ref . $this->Xls_row, $this->l4);
         $this->Xls_col++;
   }
   //----- l5
   function NM_export_l5()
   {
         $current_cell_ref = $this->calc_cell($this->Xls_col);
         if (!isset($this->NM_ctrl_style[$current_cell_ref])) {
             $this->NM_ctrl_style[$current_cell_ref]['ini'] = $this->Xls_row;
             $this->NM_ctrl_style[$current_cell_ref]['align'] = "RIGHT"; 
         }
         $this->NM_ctrl_style[$current_cell_ref]['end'] = $this->Xls_row;
         $this->l5 = NM_charset_to_utf8($this->l5);
         if (is_numeric($this->l5))
         {
             $this->NM_ctrl_style[$current_cell_ref]['format'] = '#,##0.00';
         }
         $this->Nm_ActiveSheet->setCellValue($current_cell_ref . $this->Xls_row, $this->l5);
         $this->Xls_col++;
   }
   //----- statusicon
   function NM_export_statusicon()
   {
         $current_cell_ref = $this->calc_cell($this->Xls_col);
         if (!isset($this->NM_ctrl_style[$current_cell_ref])) {
             $this->NM_ctrl_style[$current_cell_ref]['ini'] = $this->Xls_row;
             $this->NM_ctrl_style[$current_cell_ref]['align'] = "LEFT"; 
         }
         $this->NM_ctrl_style[$current_cell_ref]['end'] = $this->Xls_row;
         if (empty($this->statusicon))
         { 
             $this->Nm_ActiveSheet->setCellValue($current_cell_ref . $this->Xls_row, ' ');
             $this->Xls_col++;
             return;
         } 
         $in_statusicon = $this->Ini->root . $this->Ini->path_imag_temp . "/sc_statusicon_" . $_SESSION['scriptcase']['sc_num_img'] . session_id() . ".jpg";
         $_SESSION['scriptcase']['sc_num_img']++;
         $arq_statusicon = fopen($in_statusicon, "w");
         if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))
         { 
             $nm_tmp = nm_conv_img_access(substr($this->statusicon, 0, 12));
             if (substr($nm_tmp, 0, 4) == "*nm*")
             { 
                 $this->statusicon = nm_conv_img_access($this->statusicon);
             } 
         } 
         if (substr($this->statusicon, 0, 4) == "*nm*")
         { 
             $this->statusicon = substr($this->statusicon, 4);
             $this->statusicon = base64_decode($this->statusicon);
         } 
         $img_pos_bm = strpos($this->statusicon, "BM");
         if (!$img_pos_bm === FALSE && $img_pos_bm == 78)
         { 
             $this->statusicon = substr($this->statusicon, $img_pos_bm);
         } 
         fwrite($arq_statusicon, $this->statusicon);
         fclose($arq_statusicon);
         if (is_file($in_statusicon))
         { 
             $sc_obj_img = new nm_trata_img($in_statusicon);
             $nm_image_altura  = $sc_obj_img->getHeight();
             $nm_image_largura = $sc_obj_img->getWidth();
             if ($this->Use_phpspreadsheet) {
                 $objDrawing = new \PhpOffice\PhpSpreadsheet\Worksheet\Drawing();
             }
             else {
                 $objDrawing = new PHPExcel_Worksheet_Drawing();
             }
             $objDrawing->setPath($in_statusicon);
             $objDrawing->setHeight($nm_image_altura);
             $col = $current_cell_ref;
             $objDrawing->setCoordinates($col . $this->Xls_row);
             $objDrawing->setWorksheet($this->Nm_ActiveSheet);
             if (!isset($this->NM_Col_din[$col]) || $this->NM_Col_din[$col] < $nm_image_largura)
             { 
                 $this->NM_Col_din[$col] = $nm_image_largura;
             } 
             if (!isset($this->NM_Row_din[$this->Xls_row]) || $this->NM_Row_din[$this->Xls_row] < $nm_image_altura)
             { 
                 $this->NM_Row_din[$this->Xls_row] = $nm_image_altura;
             } 
         } 
         else 
         { 
             $this->Nm_ActiveSheet->setCellValue($current_cell_ref . $this->Xls_row, ' ');
         } 
         $this->Xls_col++;
   }
   //----- valor
   function NM_export_valor()
   {
         $current_cell_ref = $this->calc_cell($this->Xls_col);
         if (!isset($this->NM_ctrl_style[$current_cell_ref])) {
             $this->NM_ctrl_style[$current_cell_ref]['ini'] = $this->Xls_row;
             $this->NM_ctrl_style[$current_cell_ref]['align'] = "RIGHT"; 
         }
         $this->NM_ctrl_style[$current_cell_ref]['end'] = $this->Xls_row;
         $this->valor = NM_charset_to_utf8($this->valor);
         if (is_numeric($this->valor))
         {
             $this->NM_ctrl_style[$current_cell_ref]['format'] = '#,##0';
         }
         $this->Nm_ActiveSheet->setCellValue($current_cell_ref . $this->Xls_row, $this->valor);
         $this->Xls_col++;
   }
   //----- pedido
   function NM_export_pedido()
   {
         $current_cell_ref = $this->calc_cell($this->Xls_col);
         if (!isset($this->NM_ctrl_style[$current_cell_ref])) {
             $this->NM_ctrl_style[$current_cell_ref]['ini'] = $this->Xls_row;
             $this->NM_ctrl_style[$current_cell_ref]['align'] = "RIGHT"; 
         }
         $this->NM_ctrl_style[$current_cell_ref]['end'] = $this->Xls_row;
         $this->pedido = NM_charset_to_utf8($this->pedido);
         if (is_numeric($this->pedido))
         {
             $this->NM_ctrl_style[$current_cell_ref]['format'] = '#,##0';
         }
         $this->Nm_ActiveSheet->setCellValue($current_cell_ref . $this->Xls_row, $this->pedido);
         $this->Xls_col++;
   }
   //----- serial
   function NM_sub_cons_serial()
   {
         $this->serial = html_entity_decode($this->serial, ENT_COMPAT, $_SESSION['scriptcase']['charset']);
         $this->serial = strip_tags($this->serial);
         $this->serial = NM_charset_to_utf8($this->serial);
         $this->arr_export['lines'][$this->Xls_row][$this->Xls_col]['data']   = $this->serial;
         $this->arr_export['lines'][$this->Xls_row][$this->Xls_col]['align']  = "left";
         $this->arr_export['lines'][$this->Xls_row][$this->Xls_col]['type']   = "char";
         $this->arr_export['lines'][$this->Xls_row][$this->Xls_col]['format'] = "";
         $this->Xls_col++;
   }
   //----- articulo
   function NM_sub_cons_articulo()
   {
         $this->look_articulo = html_entity_decode($this->look_articulo, ENT_COMPAT, $_SESSION['scriptcase']['charset']);
         $this->look_articulo = strip_tags($this->look_articulo);
         $this->look_articulo = NM_charset_to_utf8($this->look_articulo);
         $this->arr_export['lines'][$this->Xls_row][$this->Xls_col]['data']   = $this->look_articulo;
         $this->arr_export['lines'][$this->Xls_row][$this->Xls_col]['align']  = "";
         $this->arr_export['lines'][$this->Xls_row][$this->Xls_col]['type']   = "char";
         $this->arr_export['lines'][$this->Xls_row][$this->Xls_col]['format'] = "";
         $this->Xls_col++;
   }
   //----- recibida
   function NM_sub_cons_recibida()
   {
         $this->recibida = NM_charset_to_utf8($this->recibida);
         $this->arr_export['lines'][$this->Xls_row][$this->Xls_col]['data']   = $this->recibida;
         $this->arr_export['lines'][$this->Xls_row][$this->Xls_col]['align']  = "right";
         $this->arr_export['lines'][$this->Xls_row][$this->Xls_col]['type']   = "num";
         $this->arr_export['lines'][$this->Xls_row][$this->Xls_col]['format'] = "#,##0";
         $this->Xls_col++;
   }
   //----- l1
   function NM_sub_cons_l1()
   {
         $this->l1 = NM_charset_to_utf8($this->l1);
         $this->arr_export['lines'][$this->Xls_row][$this->Xls_col]['data']   = $this->l1;
         $this->arr_export['lines'][$this->Xls_row][$this->Xls_col]['align']  = "right";
         $this->arr_export['lines'][$this->Xls_row][$this->Xls_col]['type']   = "num";
         $this->arr_export['lines'][$this->Xls_row][$this->Xls_col]['format'] = "#,##0.00";
         $this->Xls_col++;
   }
   //----- l2
   function NM_sub_cons_l2()
   {
         $this->l2 = NM_charset_to_utf8($this->l2);
         $this->arr_export['lines'][$this->Xls_row][$this->Xls_col]['data']   = $this->l2;
         $this->arr_export['lines'][$this->Xls_row][$this->Xls_col]['align']  = "right";
         $this->arr_export['lines'][$this->Xls_row][$this->Xls_col]['type']   = "num";
         $this->arr_export['lines'][$this->Xls_row][$this->Xls_col]['format'] = "#,##0.00";
         $this->Xls_col++;
   }
   //----- l3
   function NM_sub_cons_l3()
   {
         $this->l3 = NM_charset_to_utf8($this->l3);
         $this->arr_export['lines'][$this->Xls_row][$this->Xls_col]['data']   = $this->l3;
         $this->arr_export['lines'][$this->Xls_row][$this->Xls_col]['align']  = "right";
         $this->arr_export['lines'][$this->Xls_row][$this->Xls_col]['type']   = "num";
         $this->arr_export['lines'][$this->Xls_row][$this->Xls_col]['format'] = "#,##0.00";
         $this->Xls_col++;
   }
   //----- l4
   function NM_sub_cons_l4()
   {
         $this->l4 = NM_charset_to_utf8($this->l4);
         $this->arr_export['lines'][$this->Xls_row][$this->Xls_col]['data']   = $this->l4;
         $this->arr_export['lines'][$this->Xls_row][$this->Xls_col]['align']  = "right";
         $this->arr_export['lines'][$this->Xls_row][$this->Xls_col]['type']   = "num";
         $this->arr_export['lines'][$this->Xls_row][$this->Xls_col]['format'] = "#,##0.00";
         $this->Xls_col++;
   }
   //----- l5
   function NM_sub_cons_l5()
   {
         $this->l5 = NM_charset_to_utf8($this->l5);
         $this->arr_export['lines'][$this->Xls_row][$this->Xls_col]['data']   = $this->l5;
         $this->arr_export['lines'][$this->Xls_row][$this->Xls_col]['align']  = "right";
         $this->arr_export['lines'][$this->Xls_row][$this->Xls_col]['type']   = "num";
         $this->arr_export['lines'][$this->Xls_row][$this->Xls_col]['format'] = "#,##0.00";
         $this->Xls_col++;
   }
   //----- statusicon
   function NM_sub_cons_statusicon()
   {
         if (empty($this->statusicon))
         { 
             $this->arr_export['lines'][$this->Xls_row][$this->Xls_col]['data']   = "";
             $this->arr_export['lines'][$this->Xls_row][$this->Xls_col]['align']  = "left";
             $this->arr_export['lines'][$this->Xls_row][$this->Xls_col]['type']   = "char";
             $this->arr_export['lines'][$this->Xls_row][$this->Xls_col]['format'] = "";
             $this->Xls_col++;
             return;
         } 
         $in_statusicon = $this->Ini->root . $this->Ini->path_imag_temp . "/sc_statusicon_" . $_SESSION['scriptcase']['sc_num_img'] . session_id() . ".jpg";
         $_SESSION['scriptcase']['sc_num_img']++;
         $arq_statusicon = fopen($in_statusicon, "w");
         if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))
         { 
             $nm_tmp = nm_conv_img_access(substr($this->statusicon, 0, 12));
             if (substr($nm_tmp, 0, 4) == "*nm*")
             { 
                 $this->statusicon = nm_conv_img_access($this->statusicon);
             } 
         } 
         if (substr($this->statusicon, 0, 4) == "*nm*")
         { 
             $this->statusicon = substr($this->statusicon, 4);
             $this->statusicon = base64_decode($this->statusicon);
         } 
         $img_pos_bm = strpos($this->statusicon, "BM");
         if (!$img_pos_bm === FALSE && $img_pos_bm == 78)
         { 
             $this->statusicon = substr($this->statusicon, $img_pos_bm);
         } 
         fwrite($arq_statusicon, $this->statusicon);
         fclose($arq_statusicon);
         if (is_file($in_statusicon))
         { 
             $this->arr_export['lines'][$this->Xls_row][$this->Xls_col]['data']   = $in_statusicon;
             $this->arr_export['lines'][$this->Xls_row][$this->Xls_col]['align']  = "left";
             $this->arr_export['lines'][$this->Xls_row][$this->Xls_col]['type']   = "img";
             $this->arr_export['lines'][$this->Xls_row][$this->Xls_col]['format'] = "";
             $this->arr_export['lines'][$this->Xls_row][$this->Xls_col]['name'] = "";
         } 
         else 
         { 
             $this->arr_export['lines'][$this->Xls_row][$this->Xls_col]['data']   = "";
             $this->arr_export['lines'][$this->Xls_row][$this->Xls_col]['align']  = "left";
             $this->arr_export['lines'][$this->Xls_row][$this->Xls_col]['type']   = "char";
             $this->arr_export['lines'][$this->Xls_row][$this->Xls_col]['format'] = "";
         } 
         $this->Xls_col++;
   }
   //----- valor
   function NM_sub_cons_valor()
   {
         $this->valor = NM_charset_to_utf8($this->valor);
         $this->arr_export['lines'][$this->Xls_row][$this->Xls_col]['data']   = $this->valor;
         $this->arr_export['lines'][$this->Xls_row][$this->Xls_col]['align']  = "right";
         $this->arr_export['lines'][$this->Xls_row][$this->Xls_col]['type']   = "num";
         $this->arr_export['lines'][$this->Xls_row][$this->Xls_col]['format'] = "#,##0";
         $this->Xls_col++;
   }
   //----- pedido
   function NM_sub_cons_pedido()
   {
         $this->pedido = NM_charset_to_utf8($this->pedido);
         $this->arr_export['lines'][$this->Xls_row][$this->Xls_col]['data']   = $this->pedido;
         $this->arr_export['lines'][$this->Xls_row][$this->Xls_col]['align']  = "right";
         $this->arr_export['lines'][$this->Xls_row][$this->Xls_col]['type']   = "num";
         $this->arr_export['lines'][$this->Xls_row][$this->Xls_col]['format'] = "#,##0";
         $this->Xls_col++;
   }
   function xls_sub_cons_copy_label($row)
   {
       if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['generar_cod_bar']['nolabel']) || $_SESSION['sc_session'][$this->Ini->sc_page]['generar_cod_bar']['nolabel'])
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
      unset($_SESSION['sc_session'][$this->Ini->sc_page]['generar_cod_bar']['xls_file']);
      if (is_file($this->Xls_f))
      {
          $_SESSION['sc_session'][$this->Ini->sc_page]['generar_cod_bar']['xls_file'] = $this->Xls_f;
      }
      $path_doc_md5 = md5($this->Ini->path_imag_temp . "/" . $this->Arquivo);
      $_SESSION['sc_session'][$this->Ini->sc_page]['generar_cod_bar'][$path_doc_md5][0] = $this->Ini->path_imag_temp . "/" . $this->Arquivo;
      $_SESSION['sc_session'][$this->Ini->sc_page]['generar_cod_bar'][$path_doc_md5][1] = $this->Tit_doc;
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
      unset($_SESSION['sc_session'][$this->Ini->sc_page]['generar_cod_bar']['xls_file']);
      if (is_file($this->Xls_f))
      {
          $_SESSION['sc_session'][$this->Ini->sc_page]['generar_cod_bar']['xls_file'] = $this->Xls_f;
      }
      $path_doc_md5 = md5($this->Ini->path_imag_temp . "/" . $this->Arquivo);
      $_SESSION['sc_session'][$this->Ini->sc_page]['generar_cod_bar'][$path_doc_md5][0] = $this->Ini->path_imag_temp . "/" . $this->Arquivo;
      $_SESSION['sc_session'][$this->Ini->sc_page]['generar_cod_bar'][$path_doc_md5][1] = $this->Tit_doc;
?>
<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN"
            "http://www.w3.org/TR/1999/REC-html401-19991224/loose.dtd">
<HTML<?php echo $_SESSION['scriptcase']['reg_conf']['html_dir'] ?>>
<HEAD>
 <TITLE>GENERAR CODIGOS DE BARRA :: Excel</TITLE>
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
<form name="Fdown" method="get" action="generar_cod_bar_download.php" target="_blank" style="display: none"> 
<input type="hidden" name="script_case_init" value="<?php echo NM_encode_input($this->Ini->sc_page); ?>"> 
<input type="hidden" name="nm_tit_doc" value="generar_cod_bar"> 
<input type="hidden" name="nm_name_doc" value="<?php echo $path_doc_md5 ?>"> 
</form>
<FORM name="F0" method=post action="./"> 
<INPUT type="hidden" name="script_case_init" value="<?php echo NM_encode_input($this->Ini->sc_page); ?>"> 
<INPUT type="hidden" name="nmgp_opcao" value="<?php echo NM_encode_input($_SESSION['sc_session'][$this->Ini->sc_page]['generar_cod_bar']['xls_return']); ?>"> 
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
function trazabilidad($cod, $art, $centro, $id_cau)
{
$_SESSION['scriptcase']['generar_cod_bar']['contr_erro'] = 'on';
if (!isset($_SESSION['usr_empresa'])) {$_SESSION['usr_empresa'] = "";}
if (!isset($this->sc_temp_usr_empresa)) {$this->sc_temp_usr_empresa = (isset($_SESSION['usr_empresa'])) ? $_SESSION['usr_empresa'] : "";}
if (!isset($_SESSION['usr_login'])) {$_SESSION['usr_login'] = "";}
if (!isset($this->sc_temp_usr_login)) {$this->sc_temp_usr_login = (isset($_SESSION['usr_login'])) ? $_SESSION['usr_login'] : "";}
  
$momento_actual=date("Y-m-d H:i:s");

 
      $nm_select = "select factura_proveedor,proveedorid from _tmp_orden_compra where id=$id_cau"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->dscau = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 $SCrx->fields[1] = str_replace(',', '.', $SCrx->fields[1]);
                 $SCrx->fields[1] = (strpos(strtolower($SCrx->fields[1]), "e")) ? (float)$SCrx->fields[1] : $SCrx->fields[1];
                 $SCrx->fields[1] = (string)$SCrx->fields[1];
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $this->dscau[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->dscau = false;
          $this->dscau_erro = $this->Db->ErrorMsg();
      } 
;
$num_fact=$this->dscau[0][0];
$num_prov=$this->dscau[0][1];

 
      $nm_select = "select nombre from articulo where idarticulo=$art"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $this->ds[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds = false;
          $this->ds_erro = $this->Db->ErrorMsg();
      } 
;
$nomart=$this->ds[0][0];

$insert_table  = 'trazabilidad_seriales';      
$insert_fields = array(   
     'serial' => "'$cod'",
     'articulo' => "'$art'",
	 'fecha_mov' => "'$momento_actual'",
	 'usuario' => "'$this->sc_temp_usr_login'",
	 'tipo_mov' => "'1'",
	 'nombre_articulo' => "'$nomart'",
	 'centro_costo' => "'$centro'",
	 'matriz' => "'$this->sc_temp_usr_empresa'",
	 'observacion' => "'ENTRADA X COMPRA'",
	 'documento' => "'$num_fact'",
	 'proveedor' => "'$num_prov'",
 );

$insert_sql = 'INSERT INTO ' . $insert_table
    . ' ('   . implode(', ', array_keys($insert_fields))   . ')'
    . ' VALUES ('    . implode(', ', array_values($insert_fields)) . ')';


     $nm_select = $insert_sql; 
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
if (isset($this->sc_temp_usr_login)) {$_SESSION['usr_login'] = $this->sc_temp_usr_login;}
if (isset($this->sc_temp_usr_empresa)) {$_SESSION['usr_empresa'] = $this->sc_temp_usr_empresa;}
$_SESSION['scriptcase']['generar_cod_bar']['contr_erro'] = 'off';
}
}

?>
