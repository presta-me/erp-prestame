<?php

class grid_existencia_kardex_xls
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
   var $centro_costo_Old;
   var $arg_sum_centro_costo;
   var $Label_centro_costo;
   var $sc_proc_quebra_centro_costo;
   var $count_centro_costo;
   var $articulos_Old;
   var $arg_sum_articulos;
   var $Label_articulos;
   var $sc_proc_quebra_articulos;
   var $count_articulos;
   //---- 
   function __construct()
   {
   }

   //---- 
   function monta_xls()
   {
      $this->inicializa_vars();
      $this->grava_arquivo();
      if (!$_SESSION['sc_session'][$this->Ini->sc_page]['grid_existencia_kardex']['embutida']) {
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
          $_SESSION['sc_session'][$this->Ini->sc_page]['grid_existencia_kardex']['opcao'] = "";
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
                   nm_limpa_str_grid_existencia_kardex($cadapar[1]);
                   nm_protect_num_grid_existencia_kardex($cadapar[0], $cadapar[1]);
                   if ($cadapar[1] == "@ ") {$cadapar[1] = trim($cadapar[1]); }
                   $Tmp_par   = $cadapar[0];
                   $$Tmp_par = $cadapar[1];
                   if ($Tmp_par == "nmgp_opcao")
                   {
                       $_SESSION['sc_session'][$script_case_init]['grid_existencia_kardex']['opcao'] = $cadapar[1];
                   }
               }
          }
      }
      if (isset($glo_saldo_anterior)) 
      {
          $_SESSION['glo_saldo_anterior'] = $glo_saldo_anterior;
          nm_limpa_str_grid_existencia_kardex($_SESSION["glo_saldo_anterior"]);
      }
      if (isset($glo_cant_pos)) 
      {
          $_SESSION['glo_cant_pos'] = $glo_cant_pos;
          nm_limpa_str_grid_existencia_kardex($_SESSION["glo_cant_pos"]);
      }
      if (isset($glo_cant_neg)) 
      {
          $_SESSION['glo_cant_neg'] = $glo_cant_neg;
          nm_limpa_str_grid_existencia_kardex($_SESSION["glo_cant_neg"]);
      }
      if (isset($glo_cant_saldo1)) 
      {
          $_SESSION['glo_cant_saldo1'] = $glo_cant_saldo1;
          nm_limpa_str_grid_existencia_kardex($_SESSION["glo_cant_saldo1"]);
      }
      if (isset($entrada_select)) 
      {
          $_SESSION['entrada_select'] = $entrada_select;
          nm_limpa_str_grid_existencia_kardex($_SESSION["entrada_select"]);
      }
      if (isset($busqueda)) 
      {
          $_SESSION['busqueda'] = $busqueda;
          nm_limpa_str_grid_existencia_kardex($_SESSION["busqueda"]);
      }
      if (isset($sqlcc)) 
      {
          $_SESSION['sqlcc'] = $sqlcc;
          nm_limpa_str_grid_existencia_kardex($_SESSION["sqlcc"]);
      }
      if (isset($usr_centrocostos)) 
      {
          $_SESSION['usr_centrocostos'] = $usr_centrocostos;
          nm_limpa_str_grid_existencia_kardex($_SESSION["usr_centrocostos"]);
      }
      if (isset($usr_login)) 
      {
          $_SESSION['usr_login'] = $usr_login;
          nm_limpa_str_grid_existencia_kardex($_SESSION["usr_login"]);
      }
      if (isset($usr_empresa)) 
      {
          $_SESSION['usr_empresa'] = $usr_empresa;
          nm_limpa_str_grid_existencia_kardex($_SESSION["usr_empresa"]);
      }
      if (isset($sede_kardex)) 
      {
          $_SESSION['sede_kardex'] = $sede_kardex;
          nm_limpa_str_grid_existencia_kardex($_SESSION["sede_kardex"]);
      }
      if (isset($glo_existe)) 
      {
          $_SESSION['glo_existe'] = $glo_existe;
          nm_limpa_str_grid_existencia_kardex($_SESSION["glo_existe"]);
      }
      if (isset($glo_opera_anterior)) 
      {
          $_SESSION['glo_opera_anterior'] = $glo_opera_anterior;
          nm_limpa_str_grid_existencia_kardex($_SESSION["glo_opera_anterior"]);
      }
      if (isset($glo_cant_saldo)) 
      {
          $_SESSION['glo_cant_saldo'] = $glo_cant_saldo;
          nm_limpa_str_grid_existencia_kardex($_SESSION["glo_cant_saldo"]);
      }
      if (isset($retorno_vacio)) 
      {
          $_SESSION['retorno_vacio'] = $retorno_vacio;
          nm_limpa_str_grid_existencia_kardex($_SESSION["retorno_vacio"]);
      }
      $this->Use_phpspreadsheet = (phpversion() >=  "7.3.9" && is_dir($this->Ini->path_third . '/phpspreadsheet')) ? true : false;
      $this->Xls_tot_col = 0;
      $this->Xls_row     = 0;
      $dir_raiz          = strrpos($_SERVER['PHP_SELF'],"/") ;  
      $dir_raiz          = substr($_SERVER['PHP_SELF'], 0, $dir_raiz + 1) ;  
      $this->nm_location = $this->Ini->sc_protocolo . $this->Ini->server . $dir_raiz; 
      if (!$_SESSION['sc_session'][$this->Ini->sc_page]['grid_existencia_kardex']['embutida'])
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
      if (!$_SESSION['sc_session'][$this->Ini->sc_page]['grid_existencia_kardex']['embutida'])
      { 
          $this->Tem_xls_res  = true;
          if (isset($_REQUEST['SC_module_export']) && $_REQUEST['SC_module_export'] != "")
          { 
              $this->Tem_xls_res = (strpos(" " . $_REQUEST['SC_module_export'], "resume") !== false || strpos(" " . $_REQUEST['SC_module_export'], "chart") !== false) ? true : false;
          } 
          if ($_SESSION['sc_session'][$this->Ini->sc_page]['grid_existencia_kardex']['SC_Ind_Groupby'] == "sc_free_group_by" && empty($_SESSION['sc_session'][$this->Ini->sc_page]['grid_existencia_kardex']['SC_Gb_Free_cmp']))
          {
              $this->Tem_xls_res  = false;
          }
          if (!is_file($this->Ini->root . $this->Ini->path_link . "grid_existencia_kardex/grid_existencia_kardex_res_xls.class.php"))
          {
              $this->Tem_xls_res  = false;
          }
          if ($this->Tem_xls_res)
          { 
              require_once($this->Ini->path_aplicacao . "grid_existencia_kardex_res_xls.class.php");
              $this->Res_xls = new grid_existencia_kardex_res_xls();
              $this->prep_modulos("Res_xls");
          } 
          $this->Arquivo    = "sc_xls";
          $this->Arquivo   .= "_" . date("YmdHis") . "_" . rand(0, 1000);
          $this->Arq_zip    = $this->Arquivo . "_grid_existencia_kardex.zip";
          $this->Arquivo   .= "_grid_existencia_kardex" . $this->Xls_tp;
          $this->Tit_doc    = "grid_existencia_kardex" . $this->Xls_tp;
          $this->Tit_zip    = "grid_existencia_kardex.zip";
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
      if ($_SESSION['sc_session'][$this->Ini->sc_page]['grid_existencia_kardex']['SC_Ind_Groupby'] == "sc_free_total")
      {
          require_once($this->Ini->path_aplicacao . $this->Ini->Apl_resumo); 
          $this->Res = new grid_existencia_kardex_resumo("out");
          $this->prep_modulos("Res");
      }
      if ($_SESSION['sc_session'][$this->Ini->sc_page]['grid_existencia_kardex']['SC_Ind_Groupby'] == "centro_costo_articulos")
      {
          require_once($this->Ini->path_aplicacao . $this->Ini->Apl_resumo); 
          $this->Res = new grid_existencia_kardex_resumo("out");
          $this->prep_modulos("Res");
      }
      $this->GB_tot_php = array('sc_free_total','centro_costo_articulos');
      if (in_array($_SESSION['sc_session'][$this->Ini->sc_page]['grid_existencia_kardex']['SC_Ind_Groupby'], $this->GB_tot_php))
      {
          $Tot_Gb = "totaliza_php_" . $_SESSION['sc_session'][$this->Ini->sc_page]['grid_existencia_kardex']['SC_Ind_Groupby'];
          $this->$Tot_Gb();
      }
      else
      {
          require_once($this->Ini->path_aplicacao . "grid_existencia_kardex_total.class.php"); 
          $this->Tot = new grid_existencia_kardex_total($this->Ini->sc_page);
          $this->prep_modulos("Tot");
          $Gb_geral = "quebra_geral_" . $_SESSION['sc_session'][$this->Ini->sc_page]['grid_existencia_kardex']['SC_Ind_Groupby'];
          $this->Tot->$Gb_geral();
      }
      $this->count_ger = $_SESSION['sc_session'][$this->Ini->sc_page]['grid_existencia_kardex']['tot_geral'][1];
      if (!$_SESSION['sc_session'][$this->Ini->sc_page]['grid_existencia_kardex']['embutida'] && !$this->Ini->sc_export_ajax) {
          require_once($this->Ini->path_lib_php . "/sc_progress_bar.php");
          $this->pb = new scProgressBar();
          $this->pb->setRoot($this->Ini->root);
          $this->pb->setDir($_SESSION['scriptcase']['grid_existencia_kardex']['glo_nm_path_imag_temp'] . "/");
          $this->pb->setProgressbarMd5($_GET['pbmd5']);
          $this->pb->initialize();
          $this->pb->setReturnUrl("./");
          $this->pb->setReturnOption($_SESSION['sc_session'][$this->Ini->sc_page]['grid_existencia_kardex']['xls_return']);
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
      if (isset($_SESSION['scriptcase']['sc_apl_conf']['grid_existencia_kardex']['field_display']) && !empty($_SESSION['scriptcase']['sc_apl_conf']['grid_existencia_kardex']['field_display']))
      {
          foreach ($_SESSION['scriptcase']['sc_apl_conf']['grid_existencia_kardex']['field_display'] as $NM_cada_field => $NM_cada_opc)
          {
              $this->NM_cmp_hidden[$NM_cada_field] = $NM_cada_opc;
          }
      }
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['grid_existencia_kardex']['usr_cmp_sel']) && !empty($_SESSION['sc_session'][$this->Ini->sc_page]['grid_existencia_kardex']['usr_cmp_sel']))
      {
          foreach ($_SESSION['sc_session'][$this->Ini->sc_page]['grid_existencia_kardex']['usr_cmp_sel'] as $NM_cada_field => $NM_cada_opc)
          {
              $this->NM_cmp_hidden[$NM_cada_field] = $NM_cada_opc;
          }
      }
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['grid_existencia_kardex']['php_cmp_sel']) && !empty($_SESSION['sc_session'][$this->Ini->sc_page]['grid_existencia_kardex']['php_cmp_sel']))
      {
          foreach ($_SESSION['sc_session'][$this->Ini->sc_page]['grid_existencia_kardex']['php_cmp_sel'] as $NM_cada_field => $NM_cada_opc)
          {
              $this->NM_cmp_hidden[$NM_cada_field] = $NM_cada_opc;
          }
      }
      foreach ($_SESSION['sc_session'][$this->Ini->sc_page]['grid_existencia_kardex']['field_order'] as $Cada_cmp)
      {
          if (!isset($this->NM_cmp_hidden[$Cada_cmp]) || $this->NM_cmp_hidden[$Cada_cmp] != "off")
          {
              $this->Xls_tot_col++;
          }
      }
      $this->sc_where_orig   = $_SESSION['sc_session'][$this->Ini->sc_page]['grid_existencia_kardex']['where_orig'];
      $this->sc_where_atual  = $_SESSION['sc_session'][$this->Ini->sc_page]['grid_existencia_kardex']['where_pesq'];
      $this->sc_where_filtro = $_SESSION['sc_session'][$this->Ini->sc_page]['grid_existencia_kardex']['where_pesq_filtro'];
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['grid_existencia_kardex']['campos_busca']) && !empty($_SESSION['sc_session'][$this->Ini->sc_page]['grid_existencia_kardex']['campos_busca']))
      { 
          $Busca_temp = $_SESSION['sc_session'][$this->Ini->sc_page]['grid_existencia_kardex']['campos_busca'];
          if ($_SESSION['scriptcase']['charset'] != "UTF-8")
          {
              $Busca_temp = NM_conv_charset($Busca_temp, $_SESSION['scriptcase']['charset'], "UTF-8");
          }
          $this->fechaopera = $Busca_temp['fechaopera']; 
          $tmp_pos = strpos($this->fechaopera, "##@@");
          if ($tmp_pos !== false && !is_array($this->fechaopera))
          {
              $this->fechaopera = substr($this->fechaopera, 0, $tmp_pos);
          }
          $this->fechaopera_2 = $Busca_temp['fechaopera_input_2']; 
          $this->centro_costo = $Busca_temp['centro_costo']; 
          $tmp_pos = strpos($this->centro_costo, "##@@");
          if ($tmp_pos !== false && !is_array($this->centro_costo))
          {
              $this->centro_costo = substr($this->centro_costo, 0, $tmp_pos);
          }
          $this->articulos = $Busca_temp['articulos']; 
          $tmp_pos = strpos($this->articulos, "##@@");
          if ($tmp_pos !== false && !is_array($this->articulos))
          {
              $this->articulos = substr($this->articulos, 0, $tmp_pos);
          }
          $this->tipo_mov = $Busca_temp['tipo_mov']; 
          $tmp_pos = strpos($this->tipo_mov, "##@@");
          if ($tmp_pos !== false && !is_array($this->tipo_mov))
          {
              $this->tipo_mov = substr($this->tipo_mov, 0, $tmp_pos);
          }
      } 
      $this->nm_where_dinamico = "";
      $_SESSION['scriptcase']['grid_existencia_kardex']['contr_erro'] = 'on';
if (!isset($_SESSION['retorno_vacio'])) {$_SESSION['retorno_vacio'] = "";}
if (!isset($this->sc_temp_retorno_vacio)) {$this->sc_temp_retorno_vacio = (isset($_SESSION['retorno_vacio'])) ? $_SESSION['retorno_vacio'] : "";}
if (!isset($_SESSION['glo_cant_saldo1'])) {$_SESSION['glo_cant_saldo1'] = "";}
if (!isset($this->sc_temp_glo_cant_saldo1)) {$this->sc_temp_glo_cant_saldo1 = (isset($_SESSION['glo_cant_saldo1'])) ? $_SESSION['glo_cant_saldo1'] : "";}
if (!isset($_SESSION['glo_cant_saldo'])) {$_SESSION['glo_cant_saldo'] = "";}
if (!isset($this->sc_temp_glo_cant_saldo)) {$this->sc_temp_glo_cant_saldo = (isset($_SESSION['glo_cant_saldo'])) ? $_SESSION['glo_cant_saldo'] : "";}
if (!isset($_SESSION['glo_cant_neg'])) {$_SESSION['glo_cant_neg'] = "";}
if (!isset($this->sc_temp_glo_cant_neg)) {$this->sc_temp_glo_cant_neg = (isset($_SESSION['glo_cant_neg'])) ? $_SESSION['glo_cant_neg'] : "";}
if (!isset($_SESSION['glo_cant_pos'])) {$_SESSION['glo_cant_pos'] = "";}
if (!isset($this->sc_temp_glo_cant_pos)) {$this->sc_temp_glo_cant_pos = (isset($_SESSION['glo_cant_pos'])) ? $_SESSION['glo_cant_pos'] : "";}
if (!isset($_SESSION['glo_opera_anterior'])) {$_SESSION['glo_opera_anterior'] = "";}
if (!isset($this->sc_temp_glo_opera_anterior)) {$this->sc_temp_glo_opera_anterior = (isset($_SESSION['glo_opera_anterior'])) ? $_SESSION['glo_opera_anterior'] : "";}
if (!isset($_SESSION['glo_saldo_anterior'])) {$_SESSION['glo_saldo_anterior'] = "";}
if (!isset($this->sc_temp_glo_saldo_anterior)) {$this->sc_temp_glo_saldo_anterior = (isset($_SESSION['glo_saldo_anterior'])) ? $_SESSION['glo_saldo_anterior'] : "";}
if (!isset($_SESSION['glo_existe'])) {$_SESSION['glo_existe'] = "";}
if (!isset($this->sc_temp_glo_existe)) {$this->sc_temp_glo_existe = (isset($_SESSION['glo_existe'])) ? $_SESSION['glo_existe'] : "";}
if (!isset($_SESSION['sede_kardex'])) {$_SESSION['sede_kardex'] = "";}
if (!isset($this->sc_temp_sede_kardex)) {$this->sc_temp_sede_kardex = (isset($_SESSION['sede_kardex'])) ? $_SESSION['sede_kardex'] : "";}
  $sql='SELECT  id_existe,fechaopera FROM existencia_x_cc '.$this->sc_where_atual .' ORDER BY fechaopera limit 1';
 
      $nm_select = $sql; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->dataset = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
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
if(!empty($this->dataset[0][0])){
	$this->sc_temp_glo_existe = $this->dataset[0][0];
	$_fechaopera = $this->nm_conv_data_db($this->dataset[0][1], "aaaa-mm-dd", "db_format");


	 
      $nm_select = "SELECT REPLACE(REPLACE(REPLACE(FORMAT(sum(cantidad),2), \".\", \"@\"), \",\", \".\"), \"@\", \",\") as expr1,
	COALESCE(sum(cantidad),0)
	FROM existencia_x_cc WHERE (fechaopera < '".$_fechaopera."')  
	and centro_costo=$this->sc_temp_sede_kardex and tipo_contabilidad in (1,0)  GROUP BY articulos HAVING (articulos = '".$this->articulos  ."') "; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->dop = array();
     if ($this->articulos !== "")
     { 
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
                        $this->dop[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->dop = false;
          $this->dop_erro = $this->Db->ErrorMsg();
      } 
     } 
;
	$this->sc_temp_glo_saldo_anterior = empty($this->dop[0][0]) ? 0 : $this->dop[0][0];
	$this->sc_temp_glo_opera_anterior = empty($this->dop[0][1]) ? 0 : $this->dop[0][1];
	
	
	$sqls='SELECT  REPLACE(REPLACE(REPLACE(FORMAT(sum(case when cantidad >0 then cantidad else 0 end),2), ".", "@"), ",", "."), "@", 	",") as prod_1_count,
	 REPLACE(REPLACE(REPLACE(FORMAT(sum(case when cantidad < 0 then cantidad else 0 end),2), ".", "@"), ",", "."), "@", ",") as prod_2_count,
	REPLACE(REPLACE(REPLACE(FORMAT(sum(case when cantidad > 0 then cantidad else 0 end) + sum(case when cantidad < 0 then 
	cantidad else 0 end),2), ".", "@"), ",", "."), "@", ",")  as saldo,
	COALESCE(sum(case when cantidad > 0 then cantidad else 0 end) + sum(case when cantidad < 0 then 
	cantidad else 0 end),0)
	FROM existencia_x_cc '.$this->sc_where_atual .' ORDER BY fechaopera ';
	 
      $nm_select = $sqls; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->datasal = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $this->datasal[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->datasal = false;
          $this->datasal_erro = $this->Db->ErrorMsg();
      } 
;
	
	$this->sc_temp_glo_cant_pos = empty($this->datasal[0][0]) ? 0 : $this->datasal[0][0];
	$this->sc_temp_glo_cant_neg = empty($this->datasal[0][1]) ? 0 : $this->datasal[0][1];
	$this->sc_temp_glo_cant_saldo = empty($this->datasal[0][2]) ? 0 : $this->datasal[0][2];
	$salll=$this->datasal[0][3];
	
	$this->sc_temp_glo_cant_saldo1=number_format($salll+$this->sc_temp_glo_opera_anterior,2,",",".");
	
	$this->sc_temp_retorno_vacio='false';
}else{
	$this->sc_temp_retorno_vacio='true';
}
if (isset($this->sc_temp_sede_kardex)) {$_SESSION['sede_kardex'] = $this->sc_temp_sede_kardex;}
if (isset($this->sc_temp_glo_existe)) {$_SESSION['glo_existe'] = $this->sc_temp_glo_existe;}
if (isset($this->sc_temp_glo_saldo_anterior)) {$_SESSION['glo_saldo_anterior'] = $this->sc_temp_glo_saldo_anterior;}
if (isset($this->sc_temp_glo_opera_anterior)) {$_SESSION['glo_opera_anterior'] = $this->sc_temp_glo_opera_anterior;}
if (isset($this->sc_temp_glo_cant_pos)) {$_SESSION['glo_cant_pos'] = $this->sc_temp_glo_cant_pos;}
if (isset($this->sc_temp_glo_cant_neg)) {$_SESSION['glo_cant_neg'] = $this->sc_temp_glo_cant_neg;}
if (isset($this->sc_temp_glo_cant_saldo)) {$_SESSION['glo_cant_saldo'] = $this->sc_temp_glo_cant_saldo;}
if (isset($this->sc_temp_glo_cant_saldo1)) {$_SESSION['glo_cant_saldo1'] = $this->sc_temp_glo_cant_saldo1;}
if (isset($this->sc_temp_retorno_vacio)) {$_SESSION['retorno_vacio'] = $this->sc_temp_retorno_vacio;}
$_SESSION['scriptcase']['grid_existencia_kardex']['contr_erro'] = 'off'; 
      if  (!empty($this->nm_where_dinamico)) 
      {   
          $_SESSION['sc_session'][$this->Ini->sc_page]['grid_existencia_kardex']['where_pesq'] .= $this->nm_where_dinamico;
      }   
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['grid_existencia_kardex']['xls_name']))
      {
          $Pos = strrpos($_SESSION['sc_session'][$this->Ini->sc_page]['grid_existencia_kardex']['xls_name'], ".");
          if ($Pos === false) {
              $_SESSION['sc_session'][$this->Ini->sc_page]['grid_existencia_kardex']['xls_name'] .= $this->Xls_tp;
          }
          $this->Arquivo = $_SESSION['sc_session'][$this->Ini->sc_page]['grid_existencia_kardex']['xls_name'];
          $this->Arq_zip = $_SESSION['sc_session'][$this->Ini->sc_page]['grid_existencia_kardex']['xls_name'];
          $this->Tit_doc = $_SESSION['sc_session'][$this->Ini->sc_page]['grid_existencia_kardex']['xls_name'];
          $Pos = strrpos($_SESSION['sc_session'][$this->Ini->sc_page]['grid_existencia_kardex']['xls_name'], ".");
          if ($Pos !== false) {
              $this->Arq_zip = substr($_SESSION['sc_session'][$this->Ini->sc_page]['grid_existencia_kardex']['xls_name'], 0, $Pos);
          }
          $this->Arq_zip .= ".zip";
          $this->Tit_zip  = $this->Arq_zip;
          unset($_SESSION['sc_session'][$this->Ini->sc_page]['grid_existencia_kardex']['xls_name']);
          $this->Xls_f = $this->Ini->root . $this->Ini->path_imag_temp . "/" . $this->Arquivo;
          $this->Zip_f = $this->Ini->root . $this->Ini->path_imag_temp . "/" . $this->Arq_zip;
      }
      $this->arr_export = array('label' => array(), 'lines' => array());
      $this->arr_span   = array();

      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['grid_existencia_kardex']['embutida_label']) && $_SESSION['sc_session'][$this->Ini->sc_page]['grid_existencia_kardex']['embutida_label'])
      { 
          $this->count_span = 0;
          $this->Xls_row++;
          $this->proc_label();
          $_SESSION['scriptcase']['export_return'] = $this->arr_export;
          return;
      } 
      $this->nm_field_dinamico = array();
      $this->nm_order_dinamico = array();
      $nmgp_select_count = "SELECT count(*) AS countTest from " . $this->Ini->nm_tabela; 
      if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_sybase))
      { 
          $nmgp_select = "SELECT str_replace (convert(char(10),fechaopera,102), '.', '-') + ' ' + convert(char(8),fechaopera,20), tipo_mov, cantidad, valor_un, total, factura, usuario, id_existe, centro_costo, articulos, documento, str_replace (convert(char(10),fecha,102), '.', '-') + ' ' + convert(char(8),fecha,20), tipo_contabilidad from " . $this->Ini->nm_tabela; 
      } 
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mysql))
      { 
          $nmgp_select = "SELECT fechaopera, tipo_mov, cantidad, valor_un, total, factura, usuario, id_existe, centro_costo, articulos, documento, fecha, tipo_contabilidad from " . $this->Ini->nm_tabela; 
      } 
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
      { 
       $nmgp_select = "SELECT convert(char(23),fechaopera,121), tipo_mov, cantidad, valor_un, total, factura, usuario, id_existe, centro_costo, articulos, documento, convert(char(23),fecha,121), tipo_contabilidad from " . $this->Ini->nm_tabela; 
      } 
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_oracle))
      { 
          $nmgp_select = "SELECT fechaopera, tipo_mov, cantidad, valor_un, total, factura, usuario, id_existe, centro_costo, articulos, documento, fecha, tipo_contabilidad from " . $this->Ini->nm_tabela; 
      } 
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_informix))
      { 
          $nmgp_select = "SELECT EXTEND(fechaopera, YEAR TO FRACTION), tipo_mov, cantidad, valor_un, total, factura, usuario, id_existe, centro_costo, articulos, documento, EXTEND(fecha, YEAR TO FRACTION), tipo_contabilidad from " . $this->Ini->nm_tabela; 
      } 
      else 
      { 
          $nmgp_select = "SELECT fechaopera, tipo_mov, cantidad, valor_un, total, factura, usuario, id_existe, centro_costo, articulos, documento, fecha, tipo_contabilidad from " . $this->Ini->nm_tabela; 
      } 
      $nmgp_select .= " " . $_SESSION['sc_session'][$this->Ini->sc_page]['grid_existencia_kardex']['where_pesq'];
      $nmgp_select_count .= " " . $_SESSION['sc_session'][$this->Ini->sc_page]['grid_existencia_kardex']['where_pesq'];
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['grid_existencia_kardex']['where_resumo']) && !empty($_SESSION['sc_session'][$this->Ini->sc_page]['grid_existencia_kardex']['where_resumo'])) 
      { 
          if (empty($_SESSION['sc_session'][$this->Ini->sc_page]['grid_existencia_kardex']['where_pesq'])) 
          { 
              $nmgp_select .= " where " . $_SESSION['sc_session'][$this->Ini->sc_page]['grid_existencia_kardex']['where_resumo']; 
              $nmgp_select_count .= " where " . $_SESSION['sc_session'][$this->Ini->sc_page]['grid_existencia_kardex']['where_resumo']; 
          } 
          else
          { 
              $nmgp_select .= " and (" . $_SESSION['sc_session'][$this->Ini->sc_page]['grid_existencia_kardex']['where_resumo'] . ")"; 
              $nmgp_select_count .= " and (" . $_SESSION['sc_session'][$this->Ini->sc_page]['grid_existencia_kardex']['where_resumo'] . ")"; 
          } 
      } 
      $nmgp_order_by = $_SESSION['sc_session'][$this->Ini->sc_page]['grid_existencia_kardex']['order_grid'];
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
         $this->fechaopera = $rs->fields[0] ;  
         $this->tipo_mov = $rs->fields[1] ;  
         $this->tipo_mov = (string)$this->tipo_mov;
         $this->cantidad = $rs->fields[2] ;  
         $this->cantidad = (strpos(strtolower($this->cantidad), "e")) ? (float)$this->cantidad : $this->cantidad; 
         $this->cantidad = (string)$this->cantidad;
         $this->valor_un = $rs->fields[3] ;  
         $this->valor_un =  str_replace(",", ".", $this->valor_un);
         $this->valor_un = (strpos(strtolower($this->valor_un), "e")) ? (float)$this->valor_un : $this->valor_un; 
         $this->valor_un = (string)$this->valor_un;
         $this->total = $rs->fields[4] ;  
         $this->total =  str_replace(",", ".", $this->total);
         $this->total = (strpos(strtolower($this->total), "e")) ? (float)$this->total : $this->total; 
         $this->total = (string)$this->total;
         $this->factura = $rs->fields[5] ;  
         $this->usuario = $rs->fields[6] ;  
         $this->id_existe = $rs->fields[7] ;  
         $this->id_existe = (string)$this->id_existe;
         $this->centro_costo = $rs->fields[8] ;  
         $this->centro_costo = (string)$this->centro_costo;
         $this->articulos = $rs->fields[9] ;  
         $this->articulos = (string)$this->articulos;
         $this->documento = $rs->fields[10] ;  
         $this->documento = (string)$this->documento;
         $this->fecha = $rs->fields[11] ;  
         $this->tipo_contabilidad = $rs->fields[12] ;  
         $this->tipo_contabilidad = (string)$this->tipo_contabilidad;
   $_SESSION['scriptcase']['grid_existencia_kardex']['contr_erro'] = 'on';
  ?>
<link rel="stylesheet" type="text/css" href="<?php echo sc_url_library('prj', 'paceJS', 'pace/themes/blue/pace-theme-center-circle.css'); ?>" />

<script data_pace-options='{"ghosTime", 2000}' src="<?php echo sc_url_library('prj', 'paceJS','pace/pace.js');?>"></script>

<?php
$_SESSION['scriptcase']['grid_existencia_kardex']['contr_erro'] = 'off';
      }
      $this->saldo_actual = 0;
      $this->SC_seq_register = 0;
      $prim_reg = true;
      $prim_gb  = true;
      $nm_houve_quebra = "N";
      $PB_tot = (isset($this->count_ger) && $this->count_ger > 0) ? "/" . $this->count_ger : "";
      while (!$rs->EOF)
      {
         $this->SC_seq_register++;
         $prim_reg = false;
         if (!$_SESSION['sc_session'][$this->Ini->sc_page]['grid_existencia_kardex']['embutida'] && !$this->Ini->sc_export_ajax) {
             $Mens_bar = NM_charset_to_utf8($this->Ini->Nm_lang['lang_othr_prcs']);
             $this->pb->setProgressbarMessage($Mens_bar . ": " . $this->SC_seq_register . $PB_tot);
             $this->pb->addSteps(1);
         }
         $this->Xls_col = 0;
         $this->Xls_row++;
         $this->fechaopera = $rs->fields[0] ;  
         $this->tipo_mov = $rs->fields[1] ;  
         $this->tipo_mov = (string)$this->tipo_mov;
         $this->cantidad = $rs->fields[2] ;  
         $this->cantidad = (strpos(strtolower($this->cantidad), "e")) ? (float)$this->cantidad : $this->cantidad; 
         $this->cantidad = (string)$this->cantidad;
         $this->valor_un = $rs->fields[3] ;  
         $this->valor_un =  str_replace(",", ".", $this->valor_un);
         $this->valor_un = (strpos(strtolower($this->valor_un), "e")) ? (float)$this->valor_un : $this->valor_un; 
         $this->valor_un = (string)$this->valor_un;
         $this->total = $rs->fields[4] ;  
         $this->total =  str_replace(",", ".", $this->total);
         $this->total = (strpos(strtolower($this->total), "e")) ? (float)$this->total : $this->total; 
         $this->total = (string)$this->total;
         $this->factura = $rs->fields[5] ;  
         $this->usuario = $rs->fields[6] ;  
         $this->id_existe = $rs->fields[7] ;  
         $this->id_existe = (string)$this->id_existe;
         $this->centro_costo = $rs->fields[8] ;  
         $this->centro_costo = (string)$this->centro_costo;
         $this->articulos = $rs->fields[9] ;  
         $this->articulos = (string)$this->articulos;
         $this->documento = $rs->fields[10] ;  
         $this->documento = (string)$this->documento;
         $this->fecha = $rs->fields[11] ;  
         $this->tipo_contabilidad = $rs->fields[12] ;  
         $this->tipo_contabilidad = (string)$this->tipo_contabilidad;
         $this->arg_sum_centro_costo = ($this->centro_costo == "") ? " is null " : " = " . $this->centro_costo;
         $this->arg_sum_articulos = ($this->articulos == "") ? " is null " : " = " . $this->articulos;
          if (($this->centro_costo !== $this->centro_costo_Old || $NM_prim_qb) && $_SESSION['sc_session'][$this->Ini->sc_page]['grid_existencia_kardex']['SC_Ind_Groupby'] == "centro_costo_articulos") 
          {  
              if ($_SESSION['sc_session'][$this->Ini->sc_page]['grid_existencia_kardex']['embutida'] && !$prim_gb && $this->groupby_show == "S") {
                  $this->arr_export['lines'][$this->Xls_row][$this->Xls_col]['data']   = "";
                  $this->arr_export['lines'][$this->Xls_row][$this->Xls_col]['align']  = "left";
                  $this->arr_export['lines'][$this->Xls_row][$this->Xls_col]['type']   = "char";
                  $this->arr_export['lines'][$this->Xls_row][$this->Xls_col]['format'] = "";
              }
              $this->articulos_Old = $this->articulos ; 
              $this->quebra_articulos_centro_costo_articulos($this->centro_costo, $this->articulos) ; 
              $this->centro_costo_Old = $this->centro_costo ; 
              $this->quebra_centro_costo_centro_costo_articulos($this->centro_costo) ; 
              if ($this->groupby_show == "S") {
                  $this->Xls_col = 0;
                  $this->Xls_row++;
              }
              if (isset($this->centro_costo_Old))
              {
                 $this->quebra_centro_costo_centro_costo_articulos_top() ; 
                 if ($this->groupby_show == "S") {
                     $this->Xls_col = 0;
                     $this->Xls_row++;
                 }
              }
              if (isset($this->articulos_Old))
              {
                 $this->quebra_articulos_centro_costo_articulos_top() ; 
                 if ($this->groupby_show == "S") {
                     $this->Xls_col = 0;
                     $this->Xls_row++;
                 }
              }
              $nm_houve_quebra = "S";
          } 
          if ($this->articulos !== $this->articulos_Old && $_SESSION['sc_session'][$this->Ini->sc_page]['grid_existencia_kardex']['SC_Ind_Groupby'] == "centro_costo_articulos") 
          {  
              if ($_SESSION['sc_session'][$this->Ini->sc_page]['grid_existencia_kardex']['embutida'] && !$prim_gb && $this->groupby_show == "S") {
                  $this->arr_export['lines'][$this->Xls_row][$this->Xls_col]['data']   = "";
                  $this->arr_export['lines'][$this->Xls_row][$this->Xls_col]['align']  = "left";
                  $this->arr_export['lines'][$this->Xls_row][$this->Xls_col]['type']   = "char";
                  $this->arr_export['lines'][$this->Xls_row][$this->Xls_col]['format'] = "";
              }
              $this->articulos_Old = $this->articulos ; 
              $this->quebra_articulos_centro_costo_articulos($this->centro_costo, $this->articulos) ; 
              if ($this->groupby_show == "S") {
                  $this->Xls_col = 0;
                  $this->Xls_row++;
              }
              if (isset($this->articulos_Old))
              {
                 $this->quebra_articulos_centro_costo_articulos_top() ; 
                 if ($this->groupby_show == "S") {
                     $this->Xls_col = 0;
                     $this->Xls_row++;
                 }
              }
              $nm_houve_quebra = "S";
          } 
     if ($this->groupby_show == "S") {
         if ($_SESSION['sc_session'][$this->Ini->sc_page]['grid_existencia_kardex']['embutida'])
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
         if ($_SESSION['sc_session'][$this->Ini->sc_page]['grid_existencia_kardex']['embutida'])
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
         $this->saldo_actual = 0;
     }
     $prim_gb = false;
     $nm_houve_quebra = "N";
         //----- lookup - tipo_mov
         $this->look_tipo_mov = $this->tipo_mov; 
         $this->Lookup->lookup_tipo_mov($this->look_tipo_mov, $this->tipo_mov) ; 
         $this->look_tipo_mov = ($this->look_tipo_mov == "&nbsp;") ? "" : $this->look_tipo_mov; 
         //----- lookup - centro_costo
         $this->look_centro_costo = $this->centro_costo; 
         $this->Lookup->lookup_centro_costo($this->look_centro_costo, $this->centro_costo) ; 
         $this->look_centro_costo = ($this->look_centro_costo == "&nbsp;") ? "" : $this->look_centro_costo; 
         //----- lookup - articulos
         $this->look_articulos = $this->articulos; 
         $this->Lookup->lookup_articulos($this->look_articulos, $this->articulos) ; 
         $this->look_articulos = ($this->look_articulos == "&nbsp;") ? "" : $this->look_articulos; 
         $this->sc_proc_grid = true; 
         $_SESSION['scriptcase']['grid_existencia_kardex']['contr_erro'] = 'on';
if (!isset($_SESSION['glo_opera_anterior'])) {$_SESSION['glo_opera_anterior'] = "";}
if (!isset($this->sc_temp_glo_opera_anterior)) {$this->sc_temp_glo_opera_anterior = (isset($_SESSION['glo_opera_anterior'])) ? $_SESSION['glo_opera_anterior'] : "";}
if (!isset($_SESSION['glo_existe'])) {$_SESSION['glo_existe'] = "";}
if (!isset($this->sc_temp_glo_existe)) {$this->sc_temp_glo_existe = (isset($_SESSION['glo_existe'])) ? $_SESSION['glo_existe'] : "";}
if (!isset($_SESSION['retorno_vacio'])) {$_SESSION['retorno_vacio'] = "";}
if (!isset($this->sc_temp_retorno_vacio)) {$this->sc_temp_retorno_vacio = (isset($_SESSION['retorno_vacio'])) ? $_SESSION['retorno_vacio'] : "";}
  if($this->sc_temp_retorno_vacio='false'){
	if($this->id_existe ==$this->sc_temp_glo_existe){
		$this->saldo_actual =$this->saldo_actual +$this->sc_temp_glo_opera_anterior;
		}
	}




switch ($this->tipo_mov ) {
	
	case 1:
		 
      $nm_select = "
			SELECT 
				CONCAT(identificacion, ' - ', razon_social) 
			FROM 
				proveedores 
			WHERE 
				idproveedores = (SELECT proveedorid FROM _tmp_orden_compra WHERE id = $this->documento  )
		"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_cliente = array();
     if ($this->documento !== "")
     { 
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $this->ds_cliente[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_cliente = false;
          $this->ds_cliente_erro = $this->Db->ErrorMsg();
      } 
     } 
;

		$this->tercero  = !empty($this->ds_cliente ) ? $this->ds_cliente[0][0] : '';
		$this->Ini->link_factura_apl_or = 'causacion_pdf';
$this->Ini->link_factura_apl = $this->Ini->path_link . "" . SC_dir_app_name('causacion_pdf') . "/";
$this->Ini->link_factura_apl = str_replace("'", "?&?'", $this->Ini->link_factura_apl);
$this->Ini->link_factura_parms = "input_causacion?#?" . $this->documento  . "?@?" . "in_dest?#?" . "1" . "?@?";
$this->Ini->link_factura_parms = str_replace("'", "?&?'", $this->Ini->link_factura_parms);
$this->Ini->link_factura_hint = "Ver Documento";
$this->Ini->link_factura_hint = str_replace("'", "?&?'", $this->Ini->link_factura_hint);
$this->Ini->link_factura_target = "_blank";
$this->Ini->link_factura_pos = "";
$this->Ini->link_factura_alt = "440";
$this->Ini->link_factura_larg = "630";
;
	break;
	case 2:
		 
      $nm_select = "
			SELECT 
				CONCAT(nit, ' - ', razonsocial) 
			FROM 
				empresa_matriz 
			LIMIT 1
		"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_cliente = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $this->ds_cliente[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_cliente = false;
          $this->ds_cliente_erro = $this->Db->ErrorMsg();
      } 
;

		$this->tercero  = !empty($this->ds_cliente ) ? $this->ds_cliente[0][0] : '';
		$this->Ini->link_factura_apl_or = 'traslados_PDF';
$this->Ini->link_factura_apl = $this->Ini->path_link . "" . SC_dir_app_name('traslados_PDF') . "/";
$this->Ini->link_factura_apl = str_replace("'", "?&?'", $this->Ini->link_factura_apl);
$this->Ini->link_factura_parms = "id_traslado?#?" . $this->documento  . "?@?" . "in_dest?#?" . "1" . "?@?";
$this->Ini->link_factura_parms = str_replace("'", "?&?'", $this->Ini->link_factura_parms);
$this->Ini->link_factura_hint = "Ver Documento";
$this->Ini->link_factura_hint = str_replace("'", "?&?'", $this->Ini->link_factura_hint);
$this->Ini->link_factura_target = "_blank";
$this->Ini->link_factura_pos = "";
$this->Ini->link_factura_alt = "440";
$this->Ini->link_factura_larg = "630";
;
		
	break;
		
	case 3:
		 
      $nm_select = "
			SELECT 
				CONCAT(nit, ' - ', razonsocial) 
			FROM 
				empresa_matriz 
			LIMIT 1
		"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_cliente = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $this->ds_cliente[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_cliente = false;
          $this->ds_cliente_erro = $this->Db->ErrorMsg();
      } 
;

		$this->tercero  = !empty($this->ds_cliente ) ? $this->ds_cliente[0][0] : '';
		$this->Ini->link_factura_apl_or = 'traslados_PDF';
$this->Ini->link_factura_apl = $this->Ini->path_link . "" . SC_dir_app_name('traslados_PDF') . "/";
$this->Ini->link_factura_apl = str_replace("'", "?&?'", $this->Ini->link_factura_apl);
$this->Ini->link_factura_parms = "id_traslado?#?" . $this->documento  . "?@?" . "in_dest?#?" . "1" . "?@?";
$this->Ini->link_factura_parms = str_replace("'", "?&?'", $this->Ini->link_factura_parms);
$this->Ini->link_factura_hint = "Ver Documento";
$this->Ini->link_factura_hint = str_replace("'", "?&?'", $this->Ini->link_factura_hint);
$this->Ini->link_factura_target = "_blank";
$this->Ini->link_factura_pos = "";
$this->Ini->link_factura_alt = "440";
$this->Ini->link_factura_larg = "630";
;
		
	break;

	case 5:
		 
      $nm_select = "
			SELECT 
				CONCAT(identificacion, ' - ', razon_social) 
			FROM 
				clientes 
			WHERE 
				id_cliente = (SELECT cliente FROM factura_caja WHERE id_t=$this->documento  )
		"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_cliente = array();
     if ($this->documento !== "")
     { 
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $this->ds_cliente[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_cliente = false;
          $this->ds_cliente_erro = $this->Db->ErrorMsg();
      } 
     } 
;

		$this->tercero  = !empty($this->ds_cliente ) ? $this->ds_cliente[0][0] : '';
		$this->Ini->link_factura_apl_or = 'blank_documento_electronico_pdf';
$this->Ini->link_factura_apl = $this->Ini->path_link . "" . SC_dir_app_name('blank_documento_electronico_pdf') . "/";
$this->Ini->link_factura_apl = str_replace("'", "?&?'", $this->Ini->link_factura_apl);
$this->Ini->link_factura_parms = "input_fact?#?" . $this->documento  . "?@?" . "in_dest?#?" . "1" . "?@?";
$this->Ini->link_factura_parms = str_replace("'", "?&?'", $this->Ini->link_factura_parms);
$this->Ini->link_factura_hint = "Ver Documento";
$this->Ini->link_factura_hint = str_replace("'", "?&?'", $this->Ini->link_factura_hint);
$this->Ini->link_factura_target = "_blank";
$this->Ini->link_factura_pos = "";
$this->Ini->link_factura_alt = "440";
$this->Ini->link_factura_larg = "630";
;
	break;

	case 6:	
		 
      $nm_select = "
			SELECT 
				CONCAT(identificacion,' - ',razon_social) 
			FROM 
				clientes 
			WHERE 
				id_cliente = (SELECT cliente FROM factura_caja WHERE id_t=$this->documento  )
		"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_cliente = array();
     if ($this->documento !== "")
     { 
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $this->ds_cliente[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_cliente = false;
          $this->ds_cliente_erro = $this->Db->ErrorMsg();
      } 
     } 
;

		$this->tercero  = !empty($this->ds_cliente ) ? $this->ds_cliente[0][0] : '';
		$this->Ini->link_factura_apl_or = 'blank_documento_electronico_pdf';
$this->Ini->link_factura_apl = $this->Ini->path_link . "" . SC_dir_app_name('blank_documento_electronico_pdf') . "/";
$this->Ini->link_factura_apl = str_replace("'", "?&?'", $this->Ini->link_factura_apl);
$this->Ini->link_factura_parms = "input_fact?#?" . $this->documento  . "?@?" . "in_dest?#?" . "1" . "?@?";
$this->Ini->link_factura_parms = str_replace("'", "?&?'", $this->Ini->link_factura_parms);
$this->Ini->link_factura_hint = "Ver Documento";
$this->Ini->link_factura_hint = str_replace("'", "?&?'", $this->Ini->link_factura_hint);
$this->Ini->link_factura_target = "_blank";
$this->Ini->link_factura_pos = "";
$this->Ini->link_factura_alt = "440";
$this->Ini->link_factura_larg = "630";
;
	break;

	case 7:
		 
      $nm_select = "
			SELECT 
				CONCAT(identificacion,' - ',razon_social) 
			FROM 
				clientes 
			WHERE 
				id_cliente = (SELECT cliente FROM devolucion_venta WHERE id_t = $this->documento  )
		"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_cliente = array();
     if ($this->documento !== "")
     { 
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $this->ds_cliente[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_cliente = false;
          $this->ds_cliente_erro = $this->Db->ErrorMsg();
      } 
     } 
;

		$this->tercero  = !empty($this->ds_cliente ) ? $this->ds_cliente[0][0] : '';	  
		$this->Ini->link_factura_apl_or = 'documento_nota_credito';
$this->Ini->link_factura_apl = $this->Ini->path_link . "" . SC_dir_app_name('documento_nota_credito') . "/";
$this->Ini->link_factura_apl = str_replace("'", "?&?'", $this->Ini->link_factura_apl);
$this->Ini->link_factura_parms = "notacre?#?" . $this->documento  . "?@?" . "in_dest?#?" . "1" . "?@?" . "nctipo_devtipo?#?" . "1" . "?@?";
$this->Ini->link_factura_parms = str_replace("'", "?&?'", $this->Ini->link_factura_parms);
$this->Ini->link_factura_hint = "DEV. PDF";
$this->Ini->link_factura_hint = str_replace("'", "?&?'", $this->Ini->link_factura_hint);
$this->Ini->link_factura_target = "_blank";
$this->Ini->link_factura_pos = "";
$this->Ini->link_factura_alt = "440";
$this->Ini->link_factura_larg = "630";
;
	break;

	case 8:
		 
      $nm_select = "
			SELECT 
				CONCAT(identificacion,' - ',razon_social) 
			FROM 
				clientes 
			WHERE 
				id_cliente = (SELECT cliente FROM devolucion_venta WHERE id_t=$this->documento  )
		"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_cliente = array();
     if ($this->documento !== "")
     { 
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $this->ds_cliente[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_cliente = false;
          $this->ds_cliente_erro = $this->Db->ErrorMsg();
      } 
     } 
;

		$this->tercero  = !empty($this->ds_cliente ) ? $this->ds_cliente[0][0] : '';	  
		$this->Ini->link_factura_apl_or = 'documento_nota_credito';
$this->Ini->link_factura_apl = $this->Ini->path_link . "" . SC_dir_app_name('documento_nota_credito') . "/";
$this->Ini->link_factura_apl = str_replace("'", "?&?'", $this->Ini->link_factura_apl);
$this->Ini->link_factura_parms = "notacre?#?" . $this->documento  . "?@?" . "in_dest?#?" . "1" . "?@?" . "nctipo_devtipo?#?" . "1" . "?@?";
$this->Ini->link_factura_parms = str_replace("'", "?&?'", $this->Ini->link_factura_parms);
$this->Ini->link_factura_hint = "DEV. PDF";
$this->Ini->link_factura_hint = str_replace("'", "?&?'", $this->Ini->link_factura_hint);
$this->Ini->link_factura_target = "_blank";
$this->Ini->link_factura_pos = "";
$this->Ini->link_factura_alt = "440";
$this->Ini->link_factura_larg = "630";
;
	break;

	case 15:
		 
      $nm_select = "
			SELECT 
				CONCAT(identificacion, ' - ', razon_social) 
			FROM 
				proveedores 
			WHERE 
				idproveedores = (SELECT proveedor FROM inconsistencias WHERE id_incons = $this->documento  )
		"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_cliente = array();
     if ($this->documento !== "")
     { 
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $this->ds_cliente[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_cliente = false;
          $this->ds_cliente_erro = $this->Db->ErrorMsg();
      } 
     } 
;

		$this->tercero  = !empty($this->ds_cliente ) ? $this->ds_cliente[0][0] : '';
	break;

	case 23:
		 
      $nm_select = "
			SELECT 
				CONCAT(identificacion,' - ',razon_social) 
			FROM 
				clientes 
			WHERE 
				id_cliente = (SELECT cliente FROM factura_caja WHERE id_t = $this->documento  )
		"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_cliente = array();
     if ($this->documento !== "")
     { 
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $this->ds_cliente[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_cliente = false;
          $this->ds_cliente_erro = $this->Db->ErrorMsg();
      } 
     } 
;

	  $this->tercero  = !empty($ds ) ? $ds[0][0] : '';
	break;

	case 40:
		 
      $nm_select = "
			SELECT 
				CONCAT(identificacion, ' - ', razon_social) 
			FROM 
				proveedores 
			WHERE 
				idproveedores = (SELECT proveedor FROM inconsistencias WHERE id_incons = $this->documento  )
		"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_cliente = array();
     if ($this->documento !== "")
     { 
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $this->ds_cliente[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_cliente = false;
          $this->ds_cliente_erro = $this->Db->ErrorMsg();
      } 
     } 
;

		$this->tercero  = !empty($this->ds_cliente ) ? $this->ds_cliente[0][0] : '';
	break;

	case 41:
		 
      $nm_select = "
			SELECT 
				CONCAT(identificacion, ' - ', razon_social) 
			FROM 
				proveedores 
			WHERE 
				idproveedores = (SELECT proveedor FROM inconsistencias WHERE id_incons = $this->documento  )
		"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_cliente = array();
     if ($this->documento !== "")
     { 
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $this->ds_cliente[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_cliente = false;
          $this->ds_cliente_erro = $this->Db->ErrorMsg();
      } 
     } 
;

		$this->tercero  = !empty($this->ds_cliente ) ? $this->ds_cliente[0][0] : '';
	break;

	case 42:
		 
      $nm_select = "
			SELECT 
				CONCAT(identificacion, ' - ', razon_social) 
			FROM 
				proveedores 
			WHERE 
				idproveedores = (SELECT proveedor FROM inconsistencias WHERE id_incons = $this->documento  )
		"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_cliente = array();
     if ($this->documento !== "")
     { 
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $this->ds_cliente[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_cliente = false;
          $this->ds_cliente_erro = $this->Db->ErrorMsg();
      } 
     } 
;

		$this->tercero  = !empty($this->ds_cliente ) ? $this->ds_cliente[0][0] : '';
	break;

	case 47:
			$this->Ini->link_factura_apl_or = 'blank_ajuste_inventario_manual_documento';
$this->Ini->link_factura_apl = $this->Ini->path_link . "" . SC_dir_app_name('blank_ajuste_inventario_manual_documento') . "/";
$this->Ini->link_factura_apl = str_replace("'", "?&?'", $this->Ini->link_factura_apl);
$this->Ini->link_factura_parms = "documento_id?#?" . $this->documento  . "?@?";
$this->Ini->link_factura_parms = str_replace("'", "?&?'", $this->Ini->link_factura_parms);
$this->Ini->link_factura_hint = "Ver Documento";
$this->Ini->link_factura_hint = str_replace("'", "?&?'", $this->Ini->link_factura_hint);
$this->Ini->link_factura_target = "_blank";
$this->Ini->link_factura_pos = "";
$this->Ini->link_factura_alt = "440";
$this->Ini->link_factura_larg = "630";
;
		break;
		
	case 63:
			$this->Ini->link_factura_apl_or = 'blank_ajuste_inventario_manual_documento';
$this->Ini->link_factura_apl = $this->Ini->path_link . "" . SC_dir_app_name('blank_ajuste_inventario_manual_documento') . "/";
$this->Ini->link_factura_apl = str_replace("'", "?&?'", $this->Ini->link_factura_apl);
$this->Ini->link_factura_parms = "documento_id?#?" . $this->documento  . "?@?";
$this->Ini->link_factura_parms = str_replace("'", "?&?'", $this->Ini->link_factura_parms);
$this->Ini->link_factura_hint = "Ver Documento";
$this->Ini->link_factura_hint = str_replace("'", "?&?'", $this->Ini->link_factura_hint);
$this->Ini->link_factura_target = "_blank";
$this->Ini->link_factura_pos = "";
$this->Ini->link_factura_alt = "440";
$this->Ini->link_factura_larg = "630";
;
		break;	
		
	case 53:
		 
      $nm_select = "
			SELECT 
				CONCAT(identificacion, ' - ', razon_social) 
			FROM 
				proveedores 
			WHERE 
				idproveedores = (SELECT proveedorid FROM _tmp_orden_compra WHERE factura_proveedor = '$this->factura' AND ccostos = $this->centro_costo   LIMIT 1)
		"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_cliente = array();
     if ($this->centro_costo !== "")
     { 
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $this->ds_cliente[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_cliente = false;
          $this->ds_cliente_erro = $this->Db->ErrorMsg();
      } 
     } 
;

		$this->tercero  = !empty($this->ds_cliente ) ? $this->ds_cliente[0][0] : '';
	break;
	
	case 58:
		 
      $nm_select = "
			SELECT 
				CONCAT(identificacion, ' - ', razon_social) 
			FROM 
				clientes 
			WHERE 
				id_cliente = (SELECT cliente FROM remisiones WHERE id_t = $this->documento  )
		"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_cliente = array();
     if ($this->documento !== "")
     { 
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $this->ds_cliente[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_cliente = false;
          $this->ds_cliente_erro = $this->Db->ErrorMsg();
      } 
     } 
;

		$this->tercero  = !empty($this->ds_cliente ) ? $this->ds_cliente[0][0] : '';
	break;
	
	case 59:
		 
      $nm_select = "
			SELECT 
				CONCAT(identificacion, ' - ', razon_social) 
			FROM 
				proveedores 
			WHERE 
				idproveedores = (SELECT proveedorid FROM _tmp_orden_compra WHERE factura_proveedor = '$this->factura' AND ccostos=$this->centro_costo   LIMIT 1)
		"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_cliente = array();
     if ($this->centro_costo !== "")
     { 
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $this->ds_cliente[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_cliente = false;
          $this->ds_cliente_erro = $this->Db->ErrorMsg();
      } 
     } 
;

		$this->tercero  = !empty($this->ds_cliente ) ? $this->ds_cliente[0][0] : '';
	break;

	case 60:
		 
      $nm_select = "
			SELECT 
				CONCAT(identificacion, ' - ', razon_social) 
			FROM 
				proveedores 
			WHERE 
				idproveedores = (SELECT proveedor FROM notacredito WHERE idt = '$this->documento' LIMIT 1)
		"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_cliente = array();
     if ($this->documento !== "")
     { 
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $this->ds_cliente[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_cliente = false;
          $this->ds_cliente_erro = $this->Db->ErrorMsg();
      } 
     } 
;

		$this->tercero  = !empty($this->ds_cliente ) ? $this->ds_cliente[0][0] : '';
		$this->Ini->link_factura_apl_or = 'control_documento_nota_debito';
$this->Ini->link_factura_apl = $this->Ini->path_link . "" . SC_dir_app_name('control_documento_nota_debito') . "/";
$this->Ini->link_factura_apl = str_replace("'", "?&?'", $this->Ini->link_factura_apl);
$this->Ini->link_factura_parms = "id_not?#?" . $this->documento  . "?@?" . "in_dest?#?" . "1" . "?@?";
$this->Ini->link_factura_parms = str_replace("'", "?&?'", $this->Ini->link_factura_parms);
$this->Ini->link_factura_hint = "Ver Documento";
$this->Ini->link_factura_hint = str_replace("'", "?&?'", $this->Ini->link_factura_hint);
$this->Ini->link_factura_target = "_blank";
$this->Ini->link_factura_pos = "";
$this->Ini->link_factura_alt = "440";
$this->Ini->link_factura_larg = "630";
;
	break;
	
	case 84:
		 
      $nm_select = "
			SELECT 
				CONCAT(identificacion, ' - ', razon_social) 
			FROM 
				clientes 
			WHERE 
				id_cliente = (SELECT cliente_id FROM orden_pedidos WHERE id='$this->factura' LIMIT 1)
		"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_cliente = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $this->ds_cliente[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_cliente = false;
          $this->ds_cliente_erro = $this->Db->ErrorMsg();
      } 
;

		$this->tercero  = !empty($this->ds_cliente ) ? $this->ds_cliente[0][0] : '';
	break;
	
	case 85:
		 
      $nm_select = "
			SELECT 
				CONCAT(nit, ' - ', razonsocial) 
			FROM 
				empresa_matriz 
			LIMIT 1
		"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_cliente = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $this->ds_cliente[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_cliente = false;
          $this->ds_cliente_erro = $this->Db->ErrorMsg();
      } 
;

		$this->tercero  = !empty($this->ds_cliente ) ? $this->ds_cliente[0][0] : '';
	break;
	
	case 87:
		 
      $nm_select = "
			SELECT 
				CONCAT(identificacion, ' - ', razon_social) 
			FROM 
				clientes 
			WHERE 
				id_cliente = (SELECT cliente_id FROM hotel_checkin WHERE id_t = $this->documento  )
		"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_cliente = array();
     if ($this->documento !== "")
     { 
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $this->ds_cliente[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_cliente = false;
          $this->ds_cliente_erro = $this->Db->ErrorMsg();
      } 
     } 
;

		$this->tercero  = !empty($this->ds_cliente ) ? $this->ds_cliente[0][0] : '';
	break;
	
	case 93:
	
		 
      $nm_select = "
			SELECT
				(SELECT CONCAT(identificacion, ' - ', razon_social) FROM clientes c WHERE c.id_cliente = r.cliente) as client
			FROM
				devolucion_remision dr 
				JOIN remisiones r ON r.id_t = dr.remision
			WHERE 
				dr.id = $this->documento  
		"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_cliente = array();
     if ($this->documento !== "")
     { 
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $this->ds_cliente[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_cliente = false;
          $this->ds_cliente_erro = $this->Db->ErrorMsg();
      } 
     } 
;

		$this->tercero  = !empty($this->ds_cliente ) ? $this->ds_cliente[0][0] : '';
	break;
		
	case 96:
		 
      $nm_select = "
			SELECT 
				CONCAT(identificacion, ' - ', razon_social) 
			FROM 
				proveedores 
			WHERE 
				idproveedores = (SELECT proveedorid FROM remisiones_compra WHERE id = $this->documento  )
		"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_cliente = array();
     if ($this->documento !== "")
     { 
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $this->ds_cliente[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_cliente = false;
          $this->ds_cliente_erro = $this->Db->ErrorMsg();
      } 
     } 
;

		$this->tercero  = !empty($this->ds_cliente ) ? $this->ds_cliente[0][0] : '';
		break;

	default:
		$this->tercero  = '';
}

if($this->cantidad  == 0 && $this->valor_un  == 0 && $this->total  == 0)
{
	if($this->tipo_mov  == 5 || $this->tipo_mov  == 6)
	{
		$this->NM_field_style["fechaopera"] = "background-color:#fa8989;"; 
		$this->NM_field_style["fecha"] = "background-color:#fa8989;"; 
		$this->NM_field_style["tipo_mov"] = "background-color:#fa8989;"; 
		$this->NM_field_style["centro_costo"] = "background-color:#fa8989;"; 
		$this->NM_field_style["articulos"] = "background-color:#fa8989;"; 
		$this->NM_field_style["cantidad"] = "background-color:#fa8989;"; 
		$this->NM_field_style["valor_un"] = "background-color:#fa8989;"; 
		$this->NM_field_style["total"] = "background-color:#fa8989;"; 
		$this->NM_field_style["tercero"] = "background-color:#fa8989;"; 
		$this->NM_field_style["factura"] = "background-color:#fa8989;"; 
		$this->NM_field_style["usuario"] = "background-color:#fa8989;"; 
		$this->NM_field_style["tipo_contabilidad"] = "background-color:#fa8989;"; 


		 
      $nm_select = "
			SELECT 
				fecha_soli, 
				usuario_sol, 
				fecha, 
				usuario 
			FROM 
				anulacion_fact_venta 
			WHERE 
				id_fact=$this->documento  
		"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_anu = array();
     if ($this->documento !== "")
     { 
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $this->ds_anu[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_anu = false;
          $this->ds_anu_erro = $this->Db->ErrorMsg();
      } 
     } 
;
		
		$datos = 'FACTURA ANULADA. <br>Solicitada por '.$this->ds_anu[0][1]. ' el '.$this->ds_anu[0][0].'<br>Anulada por '.$this->ds_anu[0][3].' el '.$this->ds_anu[0][2];
		$this->tercero  = $this->mostrar_hint($this->tercero ,$datos);
	}

}
if (isset($this->sc_temp_retorno_vacio)) {$_SESSION['retorno_vacio'] = $this->sc_temp_retorno_vacio;}
if (isset($this->sc_temp_glo_existe)) {$_SESSION['glo_existe'] = $this->sc_temp_glo_existe;}
if (isset($this->sc_temp_glo_opera_anterior)) {$_SESSION['glo_opera_anterior'] = $this->sc_temp_glo_opera_anterior;}
$_SESSION['scriptcase']['grid_existencia_kardex']['contr_erro'] = 'off'; 
         $this->saldo_actual += $this->cantidad;
         foreach ($_SESSION['sc_session'][$this->Ini->sc_page]['grid_existencia_kardex']['field_order'] as $Cada_col)
         { 
            if (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off")
            { 
                if ($_SESSION['sc_session'][$this->Ini->sc_page]['grid_existencia_kardex']['embutida'])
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
         if (isset($this->NM_Row_din) && !$_SESSION['sc_session'][$this->Ini->sc_page]['grid_existencia_kardex']['embutida'])
         { 
             foreach ($this->NM_Row_din as $row => $height) 
             { 
                 $this->Nm_ActiveSheet->getRowDimension($row)->setRowHeight($height);
             } 
         } 
         $rs->MoveNext();
      }
      $this->xls_set_style();
      if ($_SESSION['sc_session'][$this->Ini->sc_page]['grid_existencia_kardex']['embutida'] && $prim_reg)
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
      if (isset($this->NM_Col_din) && !$_SESSION['sc_session'][$this->Ini->sc_page]['grid_existencia_kardex']['embutida'])
      { 
          foreach ($this->NM_Col_din as $col => $width)
          { 
              $this->Nm_ActiveSheet->getColumnDimension($col)->setWidth($width / 5);
          } 
      } 
      if ($this->groupby_show == "S") {
      }
      if (!$_SESSION['sc_session'][$this->Ini->sc_page]['grid_existencia_kardex']['embutida'])
      { 
          if ($this->Tem_xls_res)
          { 
              $_SESSION['sc_session'][$this->Ini->sc_page]['grid_existencia_kardex']['xls_res_grid'] = true;
              if (!$this->Ini->sc_export_ajax) {
                  $this->PB_dif = intval ($this->PB_dif / 2);
                  $Mens_bar  = NM_charset_to_utf8($this->Ini->Nm_lang['lang_othr_prcs']);
                  $Mens_smry = NM_charset_to_utf8($this->Ini->Nm_lang['lang_othr_smry_titl']);
                  $this->pb->setProgressbarMessage($Mens_bar . ": " . $Mens_smry);
                  $this->pb->addSteps($this->PB_dif);
              }
              $this->Res_xls->monta_xls();
              if ($this->Use_phpspreadsheet) {
                  $Xls_res = \PhpOffice\PhpSpreadsheet\IOFactory::load($_SESSION['sc_session'][$this->Ini->sc_page]['grid_existencia_kardex']['xls_res_sheet']);
              }
              else {
                  $Xls_res = PHPExcel_IOFactory::load($_SESSION['sc_session'][$this->Ini->sc_page]['grid_existencia_kardex']['xls_res_sheet']);
              }
              foreach($Xls_res->getAllSheets() as $sheet)
              {
                  $this->Xls_dados->addExternalSheet($sheet);
              }
              unset($_SESSION['sc_session'][$this->Ini->sc_page]['grid_existencia_kardex']['xls_res_grid']);
              unlink($_SESSION['sc_session'][$this->Ini->sc_page]['grid_existencia_kardex']['xls_res_sheet']);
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
      if(isset($_SESSION['sc_session'][$this->Ini->sc_page]['grid_existencia_kardex']['export_sel_columns']['field_order']))
      {
          $_SESSION['sc_session'][$this->Ini->sc_page]['grid_existencia_kardex']['field_order'] = $_SESSION['sc_session'][$this->Ini->sc_page]['grid_existencia_kardex']['export_sel_columns']['field_order'];
          unset($_SESSION['sc_session'][$this->Ini->sc_page]['grid_existencia_kardex']['export_sel_columns']['field_order']);
      }
      if(isset($_SESSION['sc_session'][$this->Ini->sc_page]['grid_existencia_kardex']['export_sel_columns']['usr_cmp_sel']))
      {
          $_SESSION['sc_session'][$this->Ini->sc_page]['grid_existencia_kardex']['usr_cmp_sel'] = $_SESSION['sc_session'][$this->Ini->sc_page]['grid_existencia_kardex']['export_sel_columns']['usr_cmp_sel'];
          unset($_SESSION['sc_session'][$this->Ini->sc_page]['grid_existencia_kardex']['export_sel_columns']['usr_cmp_sel']);
      }
      $rs->Close();
   }
   function proc_label()
   { 
      foreach ($_SESSION['sc_session'][$this->Ini->sc_page]['grid_existencia_kardex']['field_order'] as $Cada_col)
      { 
          $SC_Label = (isset($this->New_label['fechaopera'])) ? $this->New_label['fechaopera'] : "Fecha Mov"; 
          if ($Cada_col == "fechaopera" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              $this->count_span++;
              $current_cell_ref = $this->calc_cell($this->Xls_col);
              $SC_Label = NM_charset_to_utf8($SC_Label);
              if ($_SESSION['sc_session'][$this->Ini->sc_page]['grid_existencia_kardex']['embutida'])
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
          $SC_Label = (isset($this->New_label['tipo_mov'])) ? $this->New_label['tipo_mov'] : "Tipo Mov"; 
          if ($Cada_col == "tipo_mov" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              $this->count_span++;
              $current_cell_ref = $this->calc_cell($this->Xls_col);
              $SC_Label = NM_charset_to_utf8($SC_Label);
              if ($_SESSION['sc_session'][$this->Ini->sc_page]['grid_existencia_kardex']['embutida'])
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
          $SC_Label = (isset($this->New_label['cantidad'])) ? $this->New_label['cantidad'] : "Cant."; 
          if ($Cada_col == "cantidad" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              $this->count_span++;
              $current_cell_ref = $this->calc_cell($this->Xls_col);
              $SC_Label = NM_charset_to_utf8($SC_Label);
              if ($_SESSION['sc_session'][$this->Ini->sc_page]['grid_existencia_kardex']['embutida'])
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
          $SC_Label = (isset($this->New_label['valor_un'])) ? $this->New_label['valor_un'] : "Vlr. Und"; 
          if ($Cada_col == "valor_un" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              $this->count_span++;
              $current_cell_ref = $this->calc_cell($this->Xls_col);
              $SC_Label = NM_charset_to_utf8($SC_Label);
              if ($_SESSION['sc_session'][$this->Ini->sc_page]['grid_existencia_kardex']['embutida'])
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
          $SC_Label = (isset($this->New_label['total'])) ? $this->New_label['total'] : "Vlr. Total"; 
          if ($Cada_col == "total" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              $this->count_span++;
              $current_cell_ref = $this->calc_cell($this->Xls_col);
              $SC_Label = NM_charset_to_utf8($SC_Label);
              if ($_SESSION['sc_session'][$this->Ini->sc_page]['grid_existencia_kardex']['embutida'])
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
          $SC_Label = (isset($this->New_label['tercero'])) ? $this->New_label['tercero'] : "Tercero"; 
          if ($Cada_col == "tercero" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              $this->count_span++;
              $current_cell_ref = $this->calc_cell($this->Xls_col);
              $SC_Label = NM_charset_to_utf8($SC_Label);
              if ($_SESSION['sc_session'][$this->Ini->sc_page]['grid_existencia_kardex']['embutida'])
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
          $SC_Label = (isset($this->New_label['factura'])) ? $this->New_label['factura'] : "Documento"; 
          if ($Cada_col == "factura" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              $this->count_span++;
              $current_cell_ref = $this->calc_cell($this->Xls_col);
              $SC_Label = NM_charset_to_utf8($SC_Label);
              if ($_SESSION['sc_session'][$this->Ini->sc_page]['grid_existencia_kardex']['embutida'])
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
          $SC_Label = (isset($this->New_label['saldo_actual'])) ? $this->New_label['saldo_actual'] : "Saldo actual"; 
          if ($Cada_col == "saldo_actual" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              $this->count_span++;
              $current_cell_ref = $this->calc_cell($this->Xls_col);
              $SC_Label = NM_charset_to_utf8($SC_Label);
              if ($_SESSION['sc_session'][$this->Ini->sc_page]['grid_existencia_kardex']['embutida'])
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
          $SC_Label = (isset($this->New_label['usuario'])) ? $this->New_label['usuario'] : "Usuario"; 
          if ($Cada_col == "usuario" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              $this->count_span++;
              $current_cell_ref = $this->calc_cell($this->Xls_col);
              $SC_Label = NM_charset_to_utf8($SC_Label);
              if ($_SESSION['sc_session'][$this->Ini->sc_page]['grid_existencia_kardex']['embutida'])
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
          $SC_Label = (isset($this->New_label['id_existe'])) ? $this->New_label['id_existe'] : "Id Existe"; 
          if ($Cada_col == "id_existe" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              $this->count_span++;
              $current_cell_ref = $this->calc_cell($this->Xls_col);
              $SC_Label = NM_charset_to_utf8($SC_Label);
              if ($_SESSION['sc_session'][$this->Ini->sc_page]['grid_existencia_kardex']['embutida'])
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
          $SC_Label = (isset($this->New_label['centro_costo'])) ? $this->New_label['centro_costo'] : "Sede"; 
          if ($Cada_col == "centro_costo" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              $this->count_span++;
              $current_cell_ref = $this->calc_cell($this->Xls_col);
              $SC_Label = NM_charset_to_utf8($SC_Label);
              if ($_SESSION['sc_session'][$this->Ini->sc_page]['grid_existencia_kardex']['embutida'])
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
          $SC_Label = (isset($this->New_label['articulos'])) ? $this->New_label['articulos'] : "Articulos"; 
          if ($Cada_col == "articulos" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              $this->count_span++;
              $current_cell_ref = $this->calc_cell($this->Xls_col);
              $SC_Label = NM_charset_to_utf8($SC_Label);
              if ($_SESSION['sc_session'][$this->Ini->sc_page]['grid_existencia_kardex']['embutida'])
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
          $SC_Label = (isset($this->New_label['documento'])) ? $this->New_label['documento'] : "Documento"; 
          if ($Cada_col == "documento" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              $this->count_span++;
              $current_cell_ref = $this->calc_cell($this->Xls_col);
              $SC_Label = NM_charset_to_utf8($SC_Label);
              if ($_SESSION['sc_session'][$this->Ini->sc_page]['grid_existencia_kardex']['embutida'])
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
   //----- fechaopera
   function NM_export_fechaopera()
   {
         $current_cell_ref = $this->calc_cell($this->Xls_col);
         if (!isset($this->NM_ctrl_style[$current_cell_ref])) {
             $this->NM_ctrl_style[$current_cell_ref]['ini'] = $this->Xls_row;
             $this->NM_ctrl_style[$current_cell_ref]['align'] = "CENTER"; 
         }
         $this->NM_ctrl_style[$current_cell_ref]['end'] = $this->Xls_row;
      if (!empty($this->fechaopera))
      {
             if (substr($this->fechaopera, 10, 1) == "-") 
             { 
                 $this->fechaopera = substr($this->fechaopera, 0, 10) . " " . substr($this->fechaopera, 11);
             } 
             if (substr($this->fechaopera, 13, 1) == ".") 
             { 
                $this->fechaopera = substr($this->fechaopera, 0, 13) . ":" . substr($this->fechaopera, 14, 2) . ":" . substr($this->fechaopera, 17);
             } 
             $conteudo_x =  $this->fechaopera;
             nm_conv_limpa_dado($conteudo_x, "YYYY-MM-DD HH:II:SS");
             if (is_numeric($conteudo_x) && strlen($conteudo_x) > 0) 
             { 
                 $this->nm_data->SetaData($this->fechaopera, "YYYY-MM-DD HH:II:SS  ");
                 $this->fechaopera = $this->nm_data->FormataSaida($this->nm_data->FormatRegion("DH", "ddmmaaaa;hhiiss"));
             } 
      }
         $this->fechaopera = NM_charset_to_utf8($this->fechaopera);
         if ($this->Use_phpspreadsheet) {
             $this->Nm_ActiveSheet->setCellValueExplicit($current_cell_ref . $this->Xls_row, $this->fechaopera, \PhpOffice\PhpSpreadsheet\Cell\DataType::TYPE_STRING);
         }
         else {
             $this->Nm_ActiveSheet->setCellValueExplicit($current_cell_ref . $this->Xls_row, $this->fechaopera, PHPExcel_Cell_DataType::TYPE_STRING);
         }
         $this->Xls_col++;
   }
   //----- tipo_mov
   function NM_export_tipo_mov()
   {
         $current_cell_ref = $this->calc_cell($this->Xls_col);
         if (!isset($this->NM_ctrl_style[$current_cell_ref])) {
             $this->NM_ctrl_style[$current_cell_ref]['ini'] = $this->Xls_row;
             $this->NM_ctrl_style[$current_cell_ref]['align'] = "LEFT"; 
         }
         $this->NM_ctrl_style[$current_cell_ref]['end'] = $this->Xls_row;
         $this->look_tipo_mov = NM_charset_to_utf8($this->look_tipo_mov);
         if (is_numeric($this->look_tipo_mov))
         {
             $this->NM_ctrl_style[$current_cell_ref]['format'] = '#,##0';
         }
         $this->Nm_ActiveSheet->setCellValue($current_cell_ref . $this->Xls_row, $this->look_tipo_mov);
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
             $this->NM_ctrl_style[$current_cell_ref]['format'] = '#,##0.00';
         }
         $this->Nm_ActiveSheet->setCellValue($current_cell_ref . $this->Xls_row, $this->cantidad);
         $this->Xls_col++;
   }
   //----- valor_un
   function NM_export_valor_un()
   {
         $current_cell_ref = $this->calc_cell($this->Xls_col);
         if (!isset($this->NM_ctrl_style[$current_cell_ref])) {
             $this->NM_ctrl_style[$current_cell_ref]['ini'] = $this->Xls_row;
             $this->NM_ctrl_style[$current_cell_ref]['align'] = "RIGHT"; 
         }
         $this->NM_ctrl_style[$current_cell_ref]['end'] = $this->Xls_row;
         $this->valor_un = NM_charset_to_utf8($this->valor_un);
         if (is_numeric($this->valor_un))
         {
             $this->NM_ctrl_style[$current_cell_ref]['format'] = '#,##0.00';
         }
         $this->Nm_ActiveSheet->setCellValue($current_cell_ref . $this->Xls_row, $this->valor_un);
         $this->Xls_col++;
   }
   //----- total
   function NM_export_total()
   {
         $current_cell_ref = $this->calc_cell($this->Xls_col);
         if (!isset($this->NM_ctrl_style[$current_cell_ref])) {
             $this->NM_ctrl_style[$current_cell_ref]['ini'] = $this->Xls_row;
             $this->NM_ctrl_style[$current_cell_ref]['align'] = "RIGHT"; 
         }
         $this->NM_ctrl_style[$current_cell_ref]['end'] = $this->Xls_row;
         $this->total = NM_charset_to_utf8($this->total);
         if (is_numeric($this->total))
         {
             $this->NM_ctrl_style[$current_cell_ref]['format'] = '#,##0.00';
         }
         $this->Nm_ActiveSheet->setCellValue($current_cell_ref . $this->Xls_row, $this->total);
         $this->Xls_col++;
   }
   //----- tercero
   function NM_export_tercero()
   {
         $current_cell_ref = $this->calc_cell($this->Xls_col);
         if (!isset($this->NM_ctrl_style[$current_cell_ref])) {
             $this->NM_ctrl_style[$current_cell_ref]['ini'] = $this->Xls_row;
             $this->NM_ctrl_style[$current_cell_ref]['align'] = "LEFT"; 
         }
         $this->NM_ctrl_style[$current_cell_ref]['end'] = $this->Xls_row;
         $this->tercero = html_entity_decode($this->tercero, ENT_COMPAT, $_SESSION['scriptcase']['charset']);
         $this->tercero = strip_tags($this->tercero);
         $this->tercero = NM_charset_to_utf8($this->tercero);
         if ($this->Use_phpspreadsheet) {
             $this->Nm_ActiveSheet->setCellValueExplicit($current_cell_ref . $this->Xls_row, $this->tercero, \PhpOffice\PhpSpreadsheet\Cell\DataType::TYPE_STRING);
         }
         else {
             $this->Nm_ActiveSheet->setCellValueExplicit($current_cell_ref . $this->Xls_row, $this->tercero, PHPExcel_Cell_DataType::TYPE_STRING);
         }
         $this->Xls_col++;
   }
   //----- factura
   function NM_export_factura()
   {
         $current_cell_ref = $this->calc_cell($this->Xls_col);
         if (!isset($this->NM_ctrl_style[$current_cell_ref])) {
             $this->NM_ctrl_style[$current_cell_ref]['ini'] = $this->Xls_row;
             $this->NM_ctrl_style[$current_cell_ref]['align'] = "LEFT"; 
         }
         $this->NM_ctrl_style[$current_cell_ref]['end'] = $this->Xls_row;
         $this->factura = html_entity_decode($this->factura, ENT_COMPAT, $_SESSION['scriptcase']['charset']);
         $this->factura = strip_tags($this->factura);
         $this->factura = NM_charset_to_utf8($this->factura);
         if ($this->Use_phpspreadsheet) {
             $this->Nm_ActiveSheet->setCellValueExplicit($current_cell_ref . $this->Xls_row, $this->factura, \PhpOffice\PhpSpreadsheet\Cell\DataType::TYPE_STRING);
         }
         else {
             $this->Nm_ActiveSheet->setCellValueExplicit($current_cell_ref . $this->Xls_row, $this->factura, PHPExcel_Cell_DataType::TYPE_STRING);
         }
         $this->Xls_col++;
   }
   //----- saldo_actual
   function NM_export_saldo_actual()
   {
         $saldo_actual_save = $this->saldo_actual;
         $current_cell_ref = $this->calc_cell($this->Xls_col);
         if (!isset($this->NM_ctrl_style[$current_cell_ref])) {
             $this->NM_ctrl_style[$current_cell_ref]['ini'] = $this->Xls_row;
             $this->NM_ctrl_style[$current_cell_ref]['align'] = "RIGHT"; 
         }
         $this->NM_ctrl_style[$current_cell_ref]['end'] = $this->Xls_row;
         $this->saldo_actual = NM_charset_to_utf8($this->saldo_actual);
         if (is_numeric($this->saldo_actual))
         {
             $this->NM_ctrl_style[$current_cell_ref]['format'] = '#,##0.00';
         }
         $this->Nm_ActiveSheet->setCellValue($current_cell_ref . $this->Xls_row, $this->saldo_actual);
         $this->Xls_col++;
         $this->saldo_actual = $saldo_actual_save;
   }
   //----- usuario
   function NM_export_usuario()
   {
         $current_cell_ref = $this->calc_cell($this->Xls_col);
         if (!isset($this->NM_ctrl_style[$current_cell_ref])) {
             $this->NM_ctrl_style[$current_cell_ref]['ini'] = $this->Xls_row;
             $this->NM_ctrl_style[$current_cell_ref]['align'] = "LEFT"; 
         }
         $this->NM_ctrl_style[$current_cell_ref]['end'] = $this->Xls_row;
         $this->usuario = html_entity_decode($this->usuario, ENT_COMPAT, $_SESSION['scriptcase']['charset']);
         $this->usuario = strip_tags($this->usuario);
         $this->usuario = NM_charset_to_utf8($this->usuario);
         if ($this->Use_phpspreadsheet) {
             $this->Nm_ActiveSheet->setCellValueExplicit($current_cell_ref . $this->Xls_row, $this->usuario, \PhpOffice\PhpSpreadsheet\Cell\DataType::TYPE_STRING);
         }
         else {
             $this->Nm_ActiveSheet->setCellValueExplicit($current_cell_ref . $this->Xls_row, $this->usuario, PHPExcel_Cell_DataType::TYPE_STRING);
         }
         $this->Xls_col++;
   }
   //----- id_existe
   function NM_export_id_existe()
   {
         $current_cell_ref = $this->calc_cell($this->Xls_col);
         if (!isset($this->NM_ctrl_style[$current_cell_ref])) {
             $this->NM_ctrl_style[$current_cell_ref]['ini'] = $this->Xls_row;
             $this->NM_ctrl_style[$current_cell_ref]['align'] = "RIGHT"; 
         }
         $this->NM_ctrl_style[$current_cell_ref]['end'] = $this->Xls_row;
         $this->id_existe = NM_charset_to_utf8($this->id_existe);
         if (is_numeric($this->id_existe))
         {
             $this->NM_ctrl_style[$current_cell_ref]['format'] = '#,##0';
         }
         $this->Nm_ActiveSheet->setCellValue($current_cell_ref . $this->Xls_row, $this->id_existe);
         $this->Xls_col++;
   }
   //----- centro_costo
   function NM_export_centro_costo()
   {
         $current_cell_ref = $this->calc_cell($this->Xls_col);
         if (!isset($this->NM_ctrl_style[$current_cell_ref])) {
             $this->NM_ctrl_style[$current_cell_ref]['ini'] = $this->Xls_row;
             $this->NM_ctrl_style[$current_cell_ref]['align'] = "LEFT"; 
         }
         $this->NM_ctrl_style[$current_cell_ref]['end'] = $this->Xls_row;
         $this->look_centro_costo = NM_charset_to_utf8($this->look_centro_costo);
         if (is_numeric($this->look_centro_costo))
         {
             $this->NM_ctrl_style[$current_cell_ref]['format'] = '#,##0';
         }
         $this->Nm_ActiveSheet->setCellValue($current_cell_ref . $this->Xls_row, $this->look_centro_costo);
         $this->Xls_col++;
   }
   //----- articulos
   function NM_export_articulos()
   {
         $current_cell_ref = $this->calc_cell($this->Xls_col);
         if (!isset($this->NM_ctrl_style[$current_cell_ref])) {
             $this->NM_ctrl_style[$current_cell_ref]['ini'] = $this->Xls_row;
             $this->NM_ctrl_style[$current_cell_ref]['align'] = "LEFT"; 
         }
         $this->NM_ctrl_style[$current_cell_ref]['end'] = $this->Xls_row;
         $this->look_articulos = NM_charset_to_utf8($this->look_articulos);
         if (is_numeric($this->look_articulos))
         {
             $this->NM_ctrl_style[$current_cell_ref]['format'] = '#,##0';
         }
         $this->Nm_ActiveSheet->setCellValue($current_cell_ref . $this->Xls_row, $this->look_articulos);
         $this->Xls_col++;
   }
   //----- documento
   function NM_export_documento()
   {
         $current_cell_ref = $this->calc_cell($this->Xls_col);
         if (!isset($this->NM_ctrl_style[$current_cell_ref])) {
             $this->NM_ctrl_style[$current_cell_ref]['ini'] = $this->Xls_row;
             $this->NM_ctrl_style[$current_cell_ref]['align'] = "RIGHT"; 
         }
         $this->NM_ctrl_style[$current_cell_ref]['end'] = $this->Xls_row;
         $this->documento = NM_charset_to_utf8($this->documento);
         if (is_numeric($this->documento))
         {
             $this->NM_ctrl_style[$current_cell_ref]['format'] = '#,##0';
         }
         $this->Nm_ActiveSheet->setCellValue($current_cell_ref . $this->Xls_row, $this->documento);
         $this->Xls_col++;
   }
   //----- fechaopera
   function NM_sub_cons_fechaopera()
   {
      if (!empty($this->fechaopera))
      {
         if (substr($this->fechaopera, 10, 1) == "-") 
         { 
             $this->fechaopera = substr($this->fechaopera, 0, 10) . " " . substr($this->fechaopera, 11);
         } 
         if (substr($this->fechaopera, 13, 1) == ".") 
         { 
            $this->fechaopera = substr($this->fechaopera, 0, 13) . ":" . substr($this->fechaopera, 14, 2) . ":" . substr($this->fechaopera, 17);
         } 
         $conteudo_x =  $this->fechaopera;
         nm_conv_limpa_dado($conteudo_x, "YYYY-MM-DD HH:II:SS");
         if (is_numeric($conteudo_x) && strlen($conteudo_x) > 0) 
         { 
             $this->nm_data->SetaData($this->fechaopera, "YYYY-MM-DD HH:II:SS  ");
             $this->fechaopera = $this->nm_data->FormataSaida($this->nm_data->FormatRegion("DH", "ddmmaaaa;hhiiss"));
         } 
      }
         $this->fechaopera = NM_charset_to_utf8($this->fechaopera);
         $this->arr_export['lines'][$this->Xls_row][$this->Xls_col]['data']   = $this->fechaopera;
         $this->arr_export['lines'][$this->Xls_row][$this->Xls_col]['align']  = "center";
         $this->arr_export['lines'][$this->Xls_row][$this->Xls_col]['type']   = "char";
         $this->arr_export['lines'][$this->Xls_row][$this->Xls_col]['format'] = "";
         $this->Xls_col++;
   }
   //----- tipo_mov
   function NM_sub_cons_tipo_mov()
   {
         $this->look_tipo_mov = NM_charset_to_utf8($this->look_tipo_mov);
         $this->arr_export['lines'][$this->Xls_row][$this->Xls_col]['data']   = $this->look_tipo_mov;
         $this->arr_export['lines'][$this->Xls_row][$this->Xls_col]['align']  = "";
         $this->arr_export['lines'][$this->Xls_row][$this->Xls_col]['type']   = "num";
         $this->arr_export['lines'][$this->Xls_row][$this->Xls_col]['format'] = "#,##0";
         $this->Xls_col++;
   }
   //----- cantidad
   function NM_sub_cons_cantidad()
   {
         $this->cantidad = NM_charset_to_utf8($this->cantidad);
         $this->arr_export['lines'][$this->Xls_row][$this->Xls_col]['data']   = $this->cantidad;
         $this->arr_export['lines'][$this->Xls_row][$this->Xls_col]['align']  = "right";
         $this->arr_export['lines'][$this->Xls_row][$this->Xls_col]['type']   = "num";
         $this->arr_export['lines'][$this->Xls_row][$this->Xls_col]['format'] = "#,##0.00";
         $this->Xls_col++;
   }
   //----- valor_un
   function NM_sub_cons_valor_un()
   {
         $this->valor_un = NM_charset_to_utf8($this->valor_un);
         $this->arr_export['lines'][$this->Xls_row][$this->Xls_col]['data']   = $this->valor_un;
         $this->arr_export['lines'][$this->Xls_row][$this->Xls_col]['align']  = "right";
         $this->arr_export['lines'][$this->Xls_row][$this->Xls_col]['type']   = "num";
         $this->arr_export['lines'][$this->Xls_row][$this->Xls_col]['format'] = "#,##0.00";
         $this->Xls_col++;
   }
   //----- total
   function NM_sub_cons_total()
   {
         $this->total = NM_charset_to_utf8($this->total);
         $this->arr_export['lines'][$this->Xls_row][$this->Xls_col]['data']   = $this->total;
         $this->arr_export['lines'][$this->Xls_row][$this->Xls_col]['align']  = "right";
         $this->arr_export['lines'][$this->Xls_row][$this->Xls_col]['type']   = "num";
         $this->arr_export['lines'][$this->Xls_row][$this->Xls_col]['format'] = "#,##0.00";
         $this->Xls_col++;
   }
   //----- tercero
   function NM_sub_cons_tercero()
   {
         $this->tercero = html_entity_decode($this->tercero, ENT_COMPAT, $_SESSION['scriptcase']['charset']);
         $this->tercero = strip_tags($this->tercero);
         $this->tercero = NM_charset_to_utf8($this->tercero);
         $this->arr_export['lines'][$this->Xls_row][$this->Xls_col]['data']   = $this->tercero;
         $this->arr_export['lines'][$this->Xls_row][$this->Xls_col]['align']  = "left";
         $this->arr_export['lines'][$this->Xls_row][$this->Xls_col]['type']   = "char";
         $this->arr_export['lines'][$this->Xls_row][$this->Xls_col]['format'] = "";
         $this->Xls_col++;
   }
   //----- factura
   function NM_sub_cons_factura()
   {
         $this->factura = html_entity_decode($this->factura, ENT_COMPAT, $_SESSION['scriptcase']['charset']);
         $this->factura = strip_tags($this->factura);
         $this->factura = NM_charset_to_utf8($this->factura);
         $this->arr_export['lines'][$this->Xls_row][$this->Xls_col]['data']   = $this->factura;
         $this->arr_export['lines'][$this->Xls_row][$this->Xls_col]['align']  = "left";
         $this->arr_export['lines'][$this->Xls_row][$this->Xls_col]['type']   = "char";
         $this->arr_export['lines'][$this->Xls_row][$this->Xls_col]['format'] = "";
         $this->Xls_col++;
   }
   //----- saldo_actual
   function NM_sub_cons_saldo_actual()
   {
         $saldo_actual_save = $this->saldo_actual;
         $this->saldo_actual = NM_charset_to_utf8($this->saldo_actual);
         $this->arr_export['lines'][$this->Xls_row][$this->Xls_col]['data']   = $this->saldo_actual;
         $this->arr_export['lines'][$this->Xls_row][$this->Xls_col]['align']  = "right";
         $this->arr_export['lines'][$this->Xls_row][$this->Xls_col]['type']   = "num";
         $this->arr_export['lines'][$this->Xls_row][$this->Xls_col]['format'] = "#,##0.00";
         $this->Xls_col++;
         $this->saldo_actual = $saldo_actual_save;
   }
   //----- usuario
   function NM_sub_cons_usuario()
   {
         $this->usuario = html_entity_decode($this->usuario, ENT_COMPAT, $_SESSION['scriptcase']['charset']);
         $this->usuario = strip_tags($this->usuario);
         $this->usuario = NM_charset_to_utf8($this->usuario);
         $this->arr_export['lines'][$this->Xls_row][$this->Xls_col]['data']   = $this->usuario;
         $this->arr_export['lines'][$this->Xls_row][$this->Xls_col]['align']  = "left";
         $this->arr_export['lines'][$this->Xls_row][$this->Xls_col]['type']   = "char";
         $this->arr_export['lines'][$this->Xls_row][$this->Xls_col]['format'] = "";
         $this->Xls_col++;
   }
   //----- id_existe
   function NM_sub_cons_id_existe()
   {
         $this->id_existe = NM_charset_to_utf8($this->id_existe);
         $this->arr_export['lines'][$this->Xls_row][$this->Xls_col]['data']   = $this->id_existe;
         $this->arr_export['lines'][$this->Xls_row][$this->Xls_col]['align']  = "right";
         $this->arr_export['lines'][$this->Xls_row][$this->Xls_col]['type']   = "num";
         $this->arr_export['lines'][$this->Xls_row][$this->Xls_col]['format'] = "#,##0";
         $this->Xls_col++;
   }
   //----- centro_costo
   function NM_sub_cons_centro_costo()
   {
         $this->look_centro_costo = NM_charset_to_utf8($this->look_centro_costo);
         $this->arr_export['lines'][$this->Xls_row][$this->Xls_col]['data']   = $this->look_centro_costo;
         $this->arr_export['lines'][$this->Xls_row][$this->Xls_col]['align']  = "";
         $this->arr_export['lines'][$this->Xls_row][$this->Xls_col]['type']   = "num";
         $this->arr_export['lines'][$this->Xls_row][$this->Xls_col]['format'] = "#,##0";
         $this->Xls_col++;
   }
   //----- articulos
   function NM_sub_cons_articulos()
   {
         $this->look_articulos = NM_charset_to_utf8($this->look_articulos);
         $this->arr_export['lines'][$this->Xls_row][$this->Xls_col]['data']   = $this->look_articulos;
         $this->arr_export['lines'][$this->Xls_row][$this->Xls_col]['align']  = "";
         $this->arr_export['lines'][$this->Xls_row][$this->Xls_col]['type']   = "num";
         $this->arr_export['lines'][$this->Xls_row][$this->Xls_col]['format'] = "#,##0";
         $this->Xls_col++;
   }
   //----- documento
   function NM_sub_cons_documento()
   {
         $this->documento = NM_charset_to_utf8($this->documento);
         $this->arr_export['lines'][$this->Xls_row][$this->Xls_col]['data']   = $this->documento;
         $this->arr_export['lines'][$this->Xls_row][$this->Xls_col]['align']  = "right";
         $this->arr_export['lines'][$this->Xls_row][$this->Xls_col]['type']   = "num";
         $this->arr_export['lines'][$this->Xls_row][$this->Xls_col]['format'] = "#,##0";
         $this->Xls_col++;
   }
   function xls_sub_cons_copy_label($row)
   {
       if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['grid_existencia_kardex']['nolabel']) || $_SESSION['sc_session'][$this->Ini->sc_page]['grid_existencia_kardex']['nolabel'])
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
 function quebra_centro_costo_centro_costo_articulos($centro_costo) 
 {
   global $tot_centro_costo;
   $this->sc_proc_quebra_articulos = false;
   $this->sc_proc_quebra_centro_costo = true; 
   $conteudo = $centro_costo;
   $this->Lookup->lookup_centro_costo_articulos_centro_costo($conteudo , $this->centro_costo, $_SESSION['glo_saldo_anterior'], $_SESSION['glo_cant_pos'], $_SESSION['glo_cant_neg'], $_SESSION['glo_cant_saldo1']) ; 
   $tot_centro_costo[0] = $centro_costo;
   $tot_centro_costo[1] = $_SESSION['sc_session'][$this->Ini->sc_page]['grid_existencia_kardex']['arr_total']['centro_costo'][$centro_costo][0];
   $tot_centro_costo[2] = $_SESSION['sc_session'][$this->Ini->sc_page]['grid_existencia_kardex']['arr_total']['centro_costo'][$centro_costo][1];
   $conteudo = $tot_centro_costo[0] ;  
   $this->count_centro_costo = $tot_centro_costo[1];
   $this->campos_quebra_centro_costo = array(); 
   $conteudo = NM_encode_input(sc_strip_script($this->centro_costo)); 
   $this->Lookup->lookup_centro_costo_articulos_centro_costo($conteudo , $this->centro_costo, $_SESSION['glo_saldo_anterior'], $_SESSION['glo_cant_pos'], $_SESSION['glo_cant_neg'], $_SESSION['glo_cant_saldo1']) ; 
   $this->campos_quebra_centro_costo[0]['cmp'] = $conteudo; 
   if (isset($this->nmgp_label_quebras['centro_costo']))
   {
       $this->campos_quebra_centro_costo[0]['lab'] = $this->nmgp_label_quebras['centro_costo']; 
   }
   else
   {
   $this->campos_quebra_centro_costo[0]['lab'] = "Sede"; 
   }
   $this->sc_proc_quebra_centro_costo = false; 
 } 
 function quebra_articulos_centro_costo_articulos($centro_costo, $articulos) 
 {
   global $tot_articulos;
   $this->sc_proc_quebra_centro_costo = false;
   $this->sc_proc_quebra_articulos = true; 
   $conteudo = $articulos;
   $this->Lookup->lookup_centro_costo_articulos_articulos($conteudo , $this->articulos) ; 
   $tot_articulos[0] = $articulos;
   $tot_articulos[1] = $_SESSION['sc_session'][$this->Ini->sc_page]['grid_existencia_kardex']['arr_total']['articulos'][$centro_costo][$articulos][0];
   $tot_articulos[2] = $_SESSION['sc_session'][$this->Ini->sc_page]['grid_existencia_kardex']['arr_total']['articulos'][$centro_costo][$articulos][1];
   $conteudo = $tot_articulos[0] ;  
   $this->count_articulos = $tot_articulos[1];
   $this->campos_quebra_articulos = array(); 
   $conteudo = NM_encode_input(sc_strip_script($this->articulos)); 
   $this->Lookup->lookup_centro_costo_articulos_articulos($conteudo , $this->articulos) ; 
   $this->campos_quebra_articulos[0]['cmp'] = $conteudo; 
   if (isset($this->nmgp_label_quebras['articulos']))
   {
       $this->campos_quebra_articulos[0]['lab'] = $this->nmgp_label_quebras['articulos']; 
   }
   else
   {
   $this->campos_quebra_articulos[0]['lab'] = "Articulos"; 
   }
   $this->sc_proc_quebra_articulos = false; 
 } 
   function quebra_centro_costo_centro_costo_articulos_top()
   {
       if ($this->groupby_show != "S") {
           return;
       }
       $this->xls_set_style();
       $lim_col  = 1;
       $temp_cmp = "";
       $cont_col = 0;
       foreach ($this->campos_quebra_centro_costo as $cada_campo) {
           if ($cont_col == $lim_col) {
               $temp_cmp = html_entity_decode($temp_cmp, ENT_COMPAT, $_SESSION['scriptcase']['charset']);
               $temp_cmp = strip_tags($temp_cmp);
               $temp_cmp = NM_charset_to_utf8($temp_cmp);
               if ($_SESSION['sc_session'][$this->Ini->sc_page]['grid_existencia_kardex']['embutida']) {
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
           $temp_cmp .= $cada_campo['lab'] . " => " . $cada_campo['cmp'] . "  ";
           $cont_col++;
       }
       if (!empty($temp_cmp)) {
           $temp_cmp = html_entity_decode($temp_cmp, ENT_COMPAT, $_SESSION['scriptcase']['charset']);
           $temp_cmp = strip_tags($temp_cmp);
           $temp_cmp = NM_charset_to_utf8($temp_cmp);
           if ($_SESSION['sc_session'][$this->Ini->sc_page]['grid_existencia_kardex']['embutida']) {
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
   function quebra_centro_costo_centro_costo_articulos_bot()
   {
       if ($this->groupby_show != "S") {
           return;
       }
       $this->xls_set_style();
       $prim_cmp = true;
       $mens_tot_base = "";
       $mens_tot = "";
       foreach ($_SESSION['sc_session'][$this->Ini->sc_page]['grid_existencia_kardex']['field_order'] as $Cada_cmp)
       {
           if (!isset($this->NM_cmp_hidden[$Cada_cmp]) || $this->NM_cmp_hidden[$Cada_cmp] != "off")
           {
               if ($prim_cmp)
               {
                   $mens_tot = html_entity_decode($mens_tot, ENT_COMPAT, $_SESSION['scriptcase']['charset']);
                   $mens_tot = strip_tags($mens_tot);
                   $mens_tot = NM_charset_to_utf8($mens_tot);
                   if ($_SESSION['sc_session'][$this->Ini->sc_page]['grid_existencia_kardex']['embutida']) {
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
               elseif ($_SESSION['sc_session'][$this->Ini->sc_page]['grid_existencia_kardex']['embutida']) {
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
   function quebra_articulos_centro_costo_articulos_top()
   {
       if ($this->groupby_show != "S") {
           return;
       }
       $this->xls_set_style();
       $lim_col  = 1;
       $temp_cmp = "";
       $cont_col = 0;
       foreach ($this->campos_quebra_articulos as $cada_campo) {
           if ($cont_col == $lim_col) {
               $temp_cmp = html_entity_decode($temp_cmp, ENT_COMPAT, $_SESSION['scriptcase']['charset']);
               $temp_cmp = strip_tags($temp_cmp);
               $temp_cmp = NM_charset_to_utf8($temp_cmp);
               if ($_SESSION['sc_session'][$this->Ini->sc_page]['grid_existencia_kardex']['embutida']) {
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
           $temp_cmp .= $cada_campo['lab'] . " => " . $cada_campo['cmp'] . "  ";
           $cont_col++;
       }
       if (!empty($temp_cmp)) {
           $temp_cmp = html_entity_decode($temp_cmp, ENT_COMPAT, $_SESSION['scriptcase']['charset']);
           $temp_cmp = strip_tags($temp_cmp);
           $temp_cmp = NM_charset_to_utf8($temp_cmp);
           if ($_SESSION['sc_session'][$this->Ini->sc_page]['grid_existencia_kardex']['embutida']) {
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
   function quebra_articulos_centro_costo_articulos_bot()
   {
       if ($this->groupby_show != "S") {
           return;
       }
       $this->xls_set_style();
       $prim_cmp = true;
       $mens_tot_base = "";
       $mens_tot = "";
       foreach ($_SESSION['sc_session'][$this->Ini->sc_page]['grid_existencia_kardex']['field_order'] as $Cada_cmp)
       {
           if (!isset($this->NM_cmp_hidden[$Cada_cmp]) || $this->NM_cmp_hidden[$Cada_cmp] != "off")
           {
               if ($prim_cmp)
               {
                   $mens_tot = html_entity_decode($mens_tot, ENT_COMPAT, $_SESSION['scriptcase']['charset']);
                   $mens_tot = strip_tags($mens_tot);
                   $mens_tot = NM_charset_to_utf8($mens_tot);
                   if ($_SESSION['sc_session'][$this->Ini->sc_page]['grid_existencia_kardex']['embutida']) {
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
               elseif ($_SESSION['sc_session'][$this->Ini->sc_page]['grid_existencia_kardex']['embutida']) {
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
   function quebra_geral_centro_costo_articulos_bot() 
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

   function totaliza_php_sc_free_total()
   {
      $this->sc_proc_grid = true;
      $this->sc_where_orig   = $_SESSION['sc_session'][$this->Ini->sc_page]['grid_existencia_kardex']['where_orig'];
      $this->sc_where_atual  = $_SESSION['sc_session'][$this->Ini->sc_page]['grid_existencia_kardex']['where_pesq'];
      $this->sc_where_filtro = $_SESSION['sc_session'][$this->Ini->sc_page]['grid_existencia_kardex']['where_pesq_filtro'];
      if ($_SESSION['sc_session'][$this->Ini->sc_page]['grid_existencia_kardex']['contr_total_geral'] == "OK")
      {
          return;
      }
      //----- 
      $seq_acum = 0;
      $this->saldo_actual = 0;
      $_SESSION['sc_session'][$this->Ini->sc_page]['grid_existencia_kardex']['contr_acumalado'] = array();
      if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_sybase))
      { 
         $nmgp_select = "SELECT str_replace (convert(char(10),fechaopera,102), '.', '-') + ' ' + convert(char(8),fechaopera,20), tipo_mov, cantidad, valor_un, total, factura, usuario, id_existe, centro_costo, articulos, documento, str_replace (convert(char(10),fecha,102), '.', '-') + ' ' + convert(char(8),fecha,20), tipo_contabilidad from " . $this->Ini->nm_tabela; 
      } 
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
      { 
         $nmgp_select = "SELECT convert(char(23),fechaopera,121), tipo_mov, cantidad, valor_un, total, factura, usuario, id_existe, centro_costo, articulos, documento, convert(char(23),fecha,121), tipo_contabilidad from " . $this->Ini->nm_tabela; 
      } 
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_oracle))
      { 
         $nmgp_select = "SELECT fechaopera, tipo_mov, cantidad, valor_un, total, factura, usuario, id_existe, centro_costo, articulos, documento, fecha, tipo_contabilidad from " . $this->Ini->nm_tabela; 
      } 
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_informix))
      { 
         $nmgp_select = "SELECT EXTEND(fechaopera, YEAR TO FRACTION), tipo_mov, cantidad, valor_un, total, factura, usuario, id_existe, centro_costo, articulos, documento, EXTEND(fecha, YEAR TO FRACTION), tipo_contabilidad from " . $this->Ini->nm_tabela; 
      } 
      else 
      { 
         $nmgp_select = "SELECT fechaopera, tipo_mov, cantidad, valor_un, total, factura, usuario, id_existe, centro_costo, articulos, documento, fecha, tipo_contabilidad from " . $this->Ini->nm_tabela; 
      } 
      $nmgp_select .= " " . $_SESSION['sc_session'][$this->Ini->sc_page]['grid_existencia_kardex']['where_pesq'] ; 
   $nmgp_order_by = ""; 
   $campos_order_select = "";
   foreach($_SESSION['sc_session'][$this->Ini->sc_page]['grid_existencia_kardex']['ordem_select'] as $campo => $ordem) 
   {
        if ($campo != $_SESSION['sc_session'][$this->Ini->sc_page]['grid_existencia_kardex']['ordem_grid']) 
        {
           if (!empty($campos_order_select)) 
           {
               $campos_order_select .= ", ";
           }
           $campos_order_select .= $campo . " " . $ordem;
        }
   }
   $campos_order = "";
   foreach($_SESSION['sc_session'][$this->Ini->sc_page]['grid_existencia_kardex']['ordem_quebra'] as $campo => $resto) 
   {
       foreach($resto as $sqldef => $ordem) 
       {
           $format       = $this->Ini->Get_Gb_date_format($_SESSION['sc_session'][$this->Ini->sc_page]['grid_existencia_kardex']['SC_Ind_Groupby'], $campo);
           $campos_order = $this->Ini->Get_date_order_groupby($sqldef, $ordem, $format, $campos_order);
       }
   }
   if (!empty($_SESSION['sc_session'][$this->Ini->sc_page]['grid_existencia_kardex']['ordem_grid'])) 
   { 
       if (!empty($campos_order)) 
       { 
           $campos_order .= ", ";
       } 
       $nmgp_order_by = " order by " . $campos_order . $_SESSION['sc_session'][$this->Ini->sc_page]['grid_existencia_kardex']['ordem_grid'] . $_SESSION['sc_session'][$this->Ini->sc_page]['grid_existencia_kardex']['ordem_desc']; 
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
       $nmgp_order_by = " order by fechaopera";
   }
   $nmgp_select .= $nmgp_order_by; 
   $_SESSION['sc_session'][$this->Ini->sc_page]['grid_existencia_kardex']['order_grid'] = $nmgp_order_by;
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
         $this->fechaopera = $this->rs_grid->fields[0] ;  
         $this->tipo_mov = $this->rs_grid->fields[1] ;  
         $this->tipo_mov = (string)$this->tipo_mov;  
         $this->cantidad = $this->rs_grid->fields[2] ;  
         $this->cantidad = (strpos(strtolower($this->cantidad), "e")) ? (float)$this->cantidad : $this->cantidad; 
         $this->cantidad = (string)$this->cantidad;  
         $this->rs_grid->fields[3] =  str_replace(",", ".", $this->rs_grid->fields[3]);  
         $this->valor_un = $this->rs_grid->fields[3] ;  
         $this->valor_un = (strpos(strtolower($this->valor_un), "e")) ? (float)$this->valor_un : $this->valor_un; 
         $this->valor_un = (string)$this->valor_un;  
         $this->rs_grid->fields[4] =  str_replace(",", ".", $this->rs_grid->fields[4]);  
         $this->total = $this->rs_grid->fields[4] ;  
         $this->total = (strpos(strtolower($this->total), "e")) ? (float)$this->total : $this->total; 
         $this->total = (string)$this->total;  
         $this->factura = $this->rs_grid->fields[5] ;  
         $this->usuario = $this->rs_grid->fields[6] ;  
         $this->id_existe = $this->rs_grid->fields[7] ;  
         $this->id_existe = (string)$this->id_existe;  
         $this->centro_costo = $this->rs_grid->fields[8] ;  
         $this->centro_costo = (string)$this->centro_costo;  
         $this->articulos = $this->rs_grid->fields[9] ;  
         $this->articulos = (string)$this->articulos;  
         $this->documento = $this->rs_grid->fields[10] ;  
         $this->documento = (string)$this->documento;  
         $this->fecha = $this->rs_grid->fields[11] ;  
         $this->tipo_contabilidad = $this->rs_grid->fields[12] ;  
         $this->tipo_contabilidad = (string)$this->tipo_contabilidad;  
         $centro_costo_orig = $this->centro_costo;
         $articulos_orig = $this->articulos;
         $GLOBALS["tipo_mov"] = $this->rs_grid->fields[1] ;  
         $GLOBALS["centro_costo"] = $this->rs_grid->fields[8] ;  
         $GLOBALS["articulos"] = $this->rs_grid->fields[9] ;  
         $GLOBALS["tipo_contabilidad"] = $this->rs_grid->fields[12] ;  
         $_SESSION['scriptcase']['grid_existencia_kardex']['contr_erro'] = 'on';
if (!isset($_SESSION['glo_opera_anterior'])) {$_SESSION['glo_opera_anterior'] = "";}
if (!isset($this->sc_temp_glo_opera_anterior)) {$this->sc_temp_glo_opera_anterior = (isset($_SESSION['glo_opera_anterior'])) ? $_SESSION['glo_opera_anterior'] : "";}
if (!isset($_SESSION['glo_existe'])) {$_SESSION['glo_existe'] = "";}
if (!isset($this->sc_temp_glo_existe)) {$this->sc_temp_glo_existe = (isset($_SESSION['glo_existe'])) ? $_SESSION['glo_existe'] : "";}
if (!isset($_SESSION['retorno_vacio'])) {$_SESSION['retorno_vacio'] = "";}
if (!isset($this->sc_temp_retorno_vacio)) {$this->sc_temp_retorno_vacio = (isset($_SESSION['retorno_vacio'])) ? $_SESSION['retorno_vacio'] : "";}
  if($this->sc_temp_retorno_vacio='false'){
	if($this->id_existe ==$this->sc_temp_glo_existe){
		$this->saldo_actual =$this->saldo_actual +$this->sc_temp_glo_opera_anterior;
		}
	}




switch ($this->tipo_mov ) {
	
	case 1:
		 
      $nm_select = "
			SELECT 
				CONCAT(identificacion, ' - ', razon_social) 
			FROM 
				proveedores 
			WHERE 
				idproveedores = (SELECT proveedorid FROM _tmp_orden_compra WHERE id = $this->documento  )
		"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_cliente = array();
     if ($this->documento !== "")
     { 
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $this->ds_cliente[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_cliente = false;
          $this->ds_cliente_erro = $this->Db->ErrorMsg();
      } 
     } 
;

		$this->tercero  = !empty($this->ds_cliente ) ? $this->ds_cliente[0][0] : '';
		$this->Ini->link_factura_apl_or = 'causacion_pdf';
$this->Ini->link_factura_apl = $this->Ini->path_link . "" . SC_dir_app_name('causacion_pdf') . "/";
$this->Ini->link_factura_apl = str_replace("'", "?&?'", $this->Ini->link_factura_apl);
$this->Ini->link_factura_parms = "input_causacion?#?" . $this->documento  . "?@?" . "in_dest?#?" . "1" . "?@?";
$this->Ini->link_factura_parms = str_replace("'", "?&?'", $this->Ini->link_factura_parms);
$this->Ini->link_factura_hint = "Ver Documento";
$this->Ini->link_factura_hint = str_replace("'", "?&?'", $this->Ini->link_factura_hint);
$this->Ini->link_factura_target = "_blank";
$this->Ini->link_factura_pos = "";
$this->Ini->link_factura_alt = "440";
$this->Ini->link_factura_larg = "630";
;
	break;
	case 2:
		 
      $nm_select = "
			SELECT 
				CONCAT(nit, ' - ', razonsocial) 
			FROM 
				empresa_matriz 
			LIMIT 1
		"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_cliente = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $this->ds_cliente[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_cliente = false;
          $this->ds_cliente_erro = $this->Db->ErrorMsg();
      } 
;

		$this->tercero  = !empty($this->ds_cliente ) ? $this->ds_cliente[0][0] : '';
		$this->Ini->link_factura_apl_or = 'traslados_PDF';
$this->Ini->link_factura_apl = $this->Ini->path_link . "" . SC_dir_app_name('traslados_PDF') . "/";
$this->Ini->link_factura_apl = str_replace("'", "?&?'", $this->Ini->link_factura_apl);
$this->Ini->link_factura_parms = "id_traslado?#?" . $this->documento  . "?@?" . "in_dest?#?" . "1" . "?@?";
$this->Ini->link_factura_parms = str_replace("'", "?&?'", $this->Ini->link_factura_parms);
$this->Ini->link_factura_hint = "Ver Documento";
$this->Ini->link_factura_hint = str_replace("'", "?&?'", $this->Ini->link_factura_hint);
$this->Ini->link_factura_target = "_blank";
$this->Ini->link_factura_pos = "";
$this->Ini->link_factura_alt = "440";
$this->Ini->link_factura_larg = "630";
;
		
	break;
		
	case 3:
		 
      $nm_select = "
			SELECT 
				CONCAT(nit, ' - ', razonsocial) 
			FROM 
				empresa_matriz 
			LIMIT 1
		"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_cliente = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $this->ds_cliente[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_cliente = false;
          $this->ds_cliente_erro = $this->Db->ErrorMsg();
      } 
;

		$this->tercero  = !empty($this->ds_cliente ) ? $this->ds_cliente[0][0] : '';
		$this->Ini->link_factura_apl_or = 'traslados_PDF';
$this->Ini->link_factura_apl = $this->Ini->path_link . "" . SC_dir_app_name('traslados_PDF') . "/";
$this->Ini->link_factura_apl = str_replace("'", "?&?'", $this->Ini->link_factura_apl);
$this->Ini->link_factura_parms = "id_traslado?#?" . $this->documento  . "?@?" . "in_dest?#?" . "1" . "?@?";
$this->Ini->link_factura_parms = str_replace("'", "?&?'", $this->Ini->link_factura_parms);
$this->Ini->link_factura_hint = "Ver Documento";
$this->Ini->link_factura_hint = str_replace("'", "?&?'", $this->Ini->link_factura_hint);
$this->Ini->link_factura_target = "_blank";
$this->Ini->link_factura_pos = "";
$this->Ini->link_factura_alt = "440";
$this->Ini->link_factura_larg = "630";
;
		
	break;

	case 5:
		 
      $nm_select = "
			SELECT 
				CONCAT(identificacion, ' - ', razon_social) 
			FROM 
				clientes 
			WHERE 
				id_cliente = (SELECT cliente FROM factura_caja WHERE id_t=$this->documento  )
		"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_cliente = array();
     if ($this->documento !== "")
     { 
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $this->ds_cliente[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_cliente = false;
          $this->ds_cliente_erro = $this->Db->ErrorMsg();
      } 
     } 
;

		$this->tercero  = !empty($this->ds_cliente ) ? $this->ds_cliente[0][0] : '';
		$this->Ini->link_factura_apl_or = 'blank_documento_electronico_pdf';
$this->Ini->link_factura_apl = $this->Ini->path_link . "" . SC_dir_app_name('blank_documento_electronico_pdf') . "/";
$this->Ini->link_factura_apl = str_replace("'", "?&?'", $this->Ini->link_factura_apl);
$this->Ini->link_factura_parms = "input_fact?#?" . $this->documento  . "?@?" . "in_dest?#?" . "1" . "?@?";
$this->Ini->link_factura_parms = str_replace("'", "?&?'", $this->Ini->link_factura_parms);
$this->Ini->link_factura_hint = "Ver Documento";
$this->Ini->link_factura_hint = str_replace("'", "?&?'", $this->Ini->link_factura_hint);
$this->Ini->link_factura_target = "_blank";
$this->Ini->link_factura_pos = "";
$this->Ini->link_factura_alt = "440";
$this->Ini->link_factura_larg = "630";
;
	break;

	case 6:	
		 
      $nm_select = "
			SELECT 
				CONCAT(identificacion,' - ',razon_social) 
			FROM 
				clientes 
			WHERE 
				id_cliente = (SELECT cliente FROM factura_caja WHERE id_t=$this->documento  )
		"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_cliente = array();
     if ($this->documento !== "")
     { 
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $this->ds_cliente[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_cliente = false;
          $this->ds_cliente_erro = $this->Db->ErrorMsg();
      } 
     } 
;

		$this->tercero  = !empty($this->ds_cliente ) ? $this->ds_cliente[0][0] : '';
		$this->Ini->link_factura_apl_or = 'blank_documento_electronico_pdf';
$this->Ini->link_factura_apl = $this->Ini->path_link . "" . SC_dir_app_name('blank_documento_electronico_pdf') . "/";
$this->Ini->link_factura_apl = str_replace("'", "?&?'", $this->Ini->link_factura_apl);
$this->Ini->link_factura_parms = "input_fact?#?" . $this->documento  . "?@?" . "in_dest?#?" . "1" . "?@?";
$this->Ini->link_factura_parms = str_replace("'", "?&?'", $this->Ini->link_factura_parms);
$this->Ini->link_factura_hint = "Ver Documento";
$this->Ini->link_factura_hint = str_replace("'", "?&?'", $this->Ini->link_factura_hint);
$this->Ini->link_factura_target = "_blank";
$this->Ini->link_factura_pos = "";
$this->Ini->link_factura_alt = "440";
$this->Ini->link_factura_larg = "630";
;
	break;

	case 7:
		 
      $nm_select = "
			SELECT 
				CONCAT(identificacion,' - ',razon_social) 
			FROM 
				clientes 
			WHERE 
				id_cliente = (SELECT cliente FROM devolucion_venta WHERE id_t = $this->documento  )
		"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_cliente = array();
     if ($this->documento !== "")
     { 
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $this->ds_cliente[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_cliente = false;
          $this->ds_cliente_erro = $this->Db->ErrorMsg();
      } 
     } 
;

		$this->tercero  = !empty($this->ds_cliente ) ? $this->ds_cliente[0][0] : '';	  
		$this->Ini->link_factura_apl_or = 'documento_nota_credito';
$this->Ini->link_factura_apl = $this->Ini->path_link . "" . SC_dir_app_name('documento_nota_credito') . "/";
$this->Ini->link_factura_apl = str_replace("'", "?&?'", $this->Ini->link_factura_apl);
$this->Ini->link_factura_parms = "notacre?#?" . $this->documento  . "?@?" . "in_dest?#?" . "1" . "?@?" . "nctipo_devtipo?#?" . "1" . "?@?";
$this->Ini->link_factura_parms = str_replace("'", "?&?'", $this->Ini->link_factura_parms);
$this->Ini->link_factura_hint = "DEV. PDF";
$this->Ini->link_factura_hint = str_replace("'", "?&?'", $this->Ini->link_factura_hint);
$this->Ini->link_factura_target = "_blank";
$this->Ini->link_factura_pos = "";
$this->Ini->link_factura_alt = "440";
$this->Ini->link_factura_larg = "630";
;
	break;

	case 8:
		 
      $nm_select = "
			SELECT 
				CONCAT(identificacion,' - ',razon_social) 
			FROM 
				clientes 
			WHERE 
				id_cliente = (SELECT cliente FROM devolucion_venta WHERE id_t=$this->documento  )
		"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_cliente = array();
     if ($this->documento !== "")
     { 
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $this->ds_cliente[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_cliente = false;
          $this->ds_cliente_erro = $this->Db->ErrorMsg();
      } 
     } 
;

		$this->tercero  = !empty($this->ds_cliente ) ? $this->ds_cliente[0][0] : '';	  
		$this->Ini->link_factura_apl_or = 'documento_nota_credito';
$this->Ini->link_factura_apl = $this->Ini->path_link . "" . SC_dir_app_name('documento_nota_credito') . "/";
$this->Ini->link_factura_apl = str_replace("'", "?&?'", $this->Ini->link_factura_apl);
$this->Ini->link_factura_parms = "notacre?#?" . $this->documento  . "?@?" . "in_dest?#?" . "1" . "?@?" . "nctipo_devtipo?#?" . "1" . "?@?";
$this->Ini->link_factura_parms = str_replace("'", "?&?'", $this->Ini->link_factura_parms);
$this->Ini->link_factura_hint = "DEV. PDF";
$this->Ini->link_factura_hint = str_replace("'", "?&?'", $this->Ini->link_factura_hint);
$this->Ini->link_factura_target = "_blank";
$this->Ini->link_factura_pos = "";
$this->Ini->link_factura_alt = "440";
$this->Ini->link_factura_larg = "630";
;
	break;

	case 15:
		 
      $nm_select = "
			SELECT 
				CONCAT(identificacion, ' - ', razon_social) 
			FROM 
				proveedores 
			WHERE 
				idproveedores = (SELECT proveedor FROM inconsistencias WHERE id_incons = $this->documento  )
		"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_cliente = array();
     if ($this->documento !== "")
     { 
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $this->ds_cliente[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_cliente = false;
          $this->ds_cliente_erro = $this->Db->ErrorMsg();
      } 
     } 
;

		$this->tercero  = !empty($this->ds_cliente ) ? $this->ds_cliente[0][0] : '';
	break;

	case 23:
		 
      $nm_select = "
			SELECT 
				CONCAT(identificacion,' - ',razon_social) 
			FROM 
				clientes 
			WHERE 
				id_cliente = (SELECT cliente FROM factura_caja WHERE id_t = $this->documento  )
		"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_cliente = array();
     if ($this->documento !== "")
     { 
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $this->ds_cliente[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_cliente = false;
          $this->ds_cliente_erro = $this->Db->ErrorMsg();
      } 
     } 
;

	  $this->tercero  = !empty($ds ) ? $ds[0][0] : '';
	break;

	case 40:
		 
      $nm_select = "
			SELECT 
				CONCAT(identificacion, ' - ', razon_social) 
			FROM 
				proveedores 
			WHERE 
				idproveedores = (SELECT proveedor FROM inconsistencias WHERE id_incons = $this->documento  )
		"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_cliente = array();
     if ($this->documento !== "")
     { 
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $this->ds_cliente[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_cliente = false;
          $this->ds_cliente_erro = $this->Db->ErrorMsg();
      } 
     } 
;

		$this->tercero  = !empty($this->ds_cliente ) ? $this->ds_cliente[0][0] : '';
	break;

	case 41:
		 
      $nm_select = "
			SELECT 
				CONCAT(identificacion, ' - ', razon_social) 
			FROM 
				proveedores 
			WHERE 
				idproveedores = (SELECT proveedor FROM inconsistencias WHERE id_incons = $this->documento  )
		"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_cliente = array();
     if ($this->documento !== "")
     { 
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $this->ds_cliente[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_cliente = false;
          $this->ds_cliente_erro = $this->Db->ErrorMsg();
      } 
     } 
;

		$this->tercero  = !empty($this->ds_cliente ) ? $this->ds_cliente[0][0] : '';
	break;

	case 42:
		 
      $nm_select = "
			SELECT 
				CONCAT(identificacion, ' - ', razon_social) 
			FROM 
				proveedores 
			WHERE 
				idproveedores = (SELECT proveedor FROM inconsistencias WHERE id_incons = $this->documento  )
		"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_cliente = array();
     if ($this->documento !== "")
     { 
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $this->ds_cliente[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_cliente = false;
          $this->ds_cliente_erro = $this->Db->ErrorMsg();
      } 
     } 
;

		$this->tercero  = !empty($this->ds_cliente ) ? $this->ds_cliente[0][0] : '';
	break;

	case 47:
			$this->Ini->link_factura_apl_or = 'blank_ajuste_inventario_manual_documento';
$this->Ini->link_factura_apl = $this->Ini->path_link . "" . SC_dir_app_name('blank_ajuste_inventario_manual_documento') . "/";
$this->Ini->link_factura_apl = str_replace("'", "?&?'", $this->Ini->link_factura_apl);
$this->Ini->link_factura_parms = "documento_id?#?" . $this->documento  . "?@?";
$this->Ini->link_factura_parms = str_replace("'", "?&?'", $this->Ini->link_factura_parms);
$this->Ini->link_factura_hint = "Ver Documento";
$this->Ini->link_factura_hint = str_replace("'", "?&?'", $this->Ini->link_factura_hint);
$this->Ini->link_factura_target = "_blank";
$this->Ini->link_factura_pos = "";
$this->Ini->link_factura_alt = "440";
$this->Ini->link_factura_larg = "630";
;
		break;
		
	case 63:
			$this->Ini->link_factura_apl_or = 'blank_ajuste_inventario_manual_documento';
$this->Ini->link_factura_apl = $this->Ini->path_link . "" . SC_dir_app_name('blank_ajuste_inventario_manual_documento') . "/";
$this->Ini->link_factura_apl = str_replace("'", "?&?'", $this->Ini->link_factura_apl);
$this->Ini->link_factura_parms = "documento_id?#?" . $this->documento  . "?@?";
$this->Ini->link_factura_parms = str_replace("'", "?&?'", $this->Ini->link_factura_parms);
$this->Ini->link_factura_hint = "Ver Documento";
$this->Ini->link_factura_hint = str_replace("'", "?&?'", $this->Ini->link_factura_hint);
$this->Ini->link_factura_target = "_blank";
$this->Ini->link_factura_pos = "";
$this->Ini->link_factura_alt = "440";
$this->Ini->link_factura_larg = "630";
;
		break;	
		
	case 53:
		 
      $nm_select = "
			SELECT 
				CONCAT(identificacion, ' - ', razon_social) 
			FROM 
				proveedores 
			WHERE 
				idproveedores = (SELECT proveedorid FROM _tmp_orden_compra WHERE factura_proveedor = '$this->factura' AND ccostos = $this->centro_costo   LIMIT 1)
		"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_cliente = array();
     if ($this->centro_costo !== "")
     { 
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $this->ds_cliente[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_cliente = false;
          $this->ds_cliente_erro = $this->Db->ErrorMsg();
      } 
     } 
;

		$this->tercero  = !empty($this->ds_cliente ) ? $this->ds_cliente[0][0] : '';
	break;
	
	case 58:
		 
      $nm_select = "
			SELECT 
				CONCAT(identificacion, ' - ', razon_social) 
			FROM 
				clientes 
			WHERE 
				id_cliente = (SELECT cliente FROM remisiones WHERE id_t = $this->documento  )
		"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_cliente = array();
     if ($this->documento !== "")
     { 
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $this->ds_cliente[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_cliente = false;
          $this->ds_cliente_erro = $this->Db->ErrorMsg();
      } 
     } 
;

		$this->tercero  = !empty($this->ds_cliente ) ? $this->ds_cliente[0][0] : '';
	break;
	
	case 59:
		 
      $nm_select = "
			SELECT 
				CONCAT(identificacion, ' - ', razon_social) 
			FROM 
				proveedores 
			WHERE 
				idproveedores = (SELECT proveedorid FROM _tmp_orden_compra WHERE factura_proveedor = '$this->factura' AND ccostos=$this->centro_costo   LIMIT 1)
		"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_cliente = array();
     if ($this->centro_costo !== "")
     { 
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $this->ds_cliente[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_cliente = false;
          $this->ds_cliente_erro = $this->Db->ErrorMsg();
      } 
     } 
;

		$this->tercero  = !empty($this->ds_cliente ) ? $this->ds_cliente[0][0] : '';
	break;

	case 60:
		 
      $nm_select = "
			SELECT 
				CONCAT(identificacion, ' - ', razon_social) 
			FROM 
				proveedores 
			WHERE 
				idproveedores = (SELECT proveedor FROM notacredito WHERE idt = '$this->documento' LIMIT 1)
		"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_cliente = array();
     if ($this->documento !== "")
     { 
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $this->ds_cliente[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_cliente = false;
          $this->ds_cliente_erro = $this->Db->ErrorMsg();
      } 
     } 
;

		$this->tercero  = !empty($this->ds_cliente ) ? $this->ds_cliente[0][0] : '';
		$this->Ini->link_factura_apl_or = 'control_documento_nota_debito';
$this->Ini->link_factura_apl = $this->Ini->path_link . "" . SC_dir_app_name('control_documento_nota_debito') . "/";
$this->Ini->link_factura_apl = str_replace("'", "?&?'", $this->Ini->link_factura_apl);
$this->Ini->link_factura_parms = "id_not?#?" . $this->documento  . "?@?" . "in_dest?#?" . "1" . "?@?";
$this->Ini->link_factura_parms = str_replace("'", "?&?'", $this->Ini->link_factura_parms);
$this->Ini->link_factura_hint = "Ver Documento";
$this->Ini->link_factura_hint = str_replace("'", "?&?'", $this->Ini->link_factura_hint);
$this->Ini->link_factura_target = "_blank";
$this->Ini->link_factura_pos = "";
$this->Ini->link_factura_alt = "440";
$this->Ini->link_factura_larg = "630";
;
	break;
	
	case 84:
		 
      $nm_select = "
			SELECT 
				CONCAT(identificacion, ' - ', razon_social) 
			FROM 
				clientes 
			WHERE 
				id_cliente = (SELECT cliente_id FROM orden_pedidos WHERE id='$this->factura' LIMIT 1)
		"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_cliente = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $this->ds_cliente[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_cliente = false;
          $this->ds_cliente_erro = $this->Db->ErrorMsg();
      } 
;

		$this->tercero  = !empty($this->ds_cliente ) ? $this->ds_cliente[0][0] : '';
	break;
	
	case 85:
		 
      $nm_select = "
			SELECT 
				CONCAT(nit, ' - ', razonsocial) 
			FROM 
				empresa_matriz 
			LIMIT 1
		"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_cliente = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $this->ds_cliente[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_cliente = false;
          $this->ds_cliente_erro = $this->Db->ErrorMsg();
      } 
;

		$this->tercero  = !empty($this->ds_cliente ) ? $this->ds_cliente[0][0] : '';
	break;
	
	case 87:
		 
      $nm_select = "
			SELECT 
				CONCAT(identificacion, ' - ', razon_social) 
			FROM 
				clientes 
			WHERE 
				id_cliente = (SELECT cliente_id FROM hotel_checkin WHERE id_t = $this->documento  )
		"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_cliente = array();
     if ($this->documento !== "")
     { 
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $this->ds_cliente[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_cliente = false;
          $this->ds_cliente_erro = $this->Db->ErrorMsg();
      } 
     } 
;

		$this->tercero  = !empty($this->ds_cliente ) ? $this->ds_cliente[0][0] : '';
	break;
	
	case 93:
	
		 
      $nm_select = "
			SELECT
				(SELECT CONCAT(identificacion, ' - ', razon_social) FROM clientes c WHERE c.id_cliente = r.cliente) as client
			FROM
				devolucion_remision dr 
				JOIN remisiones r ON r.id_t = dr.remision
			WHERE 
				dr.id = $this->documento  
		"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_cliente = array();
     if ($this->documento !== "")
     { 
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $this->ds_cliente[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_cliente = false;
          $this->ds_cliente_erro = $this->Db->ErrorMsg();
      } 
     } 
;

		$this->tercero  = !empty($this->ds_cliente ) ? $this->ds_cliente[0][0] : '';
	break;
		
	case 96:
		 
      $nm_select = "
			SELECT 
				CONCAT(identificacion, ' - ', razon_social) 
			FROM 
				proveedores 
			WHERE 
				idproveedores = (SELECT proveedorid FROM remisiones_compra WHERE id = $this->documento  )
		"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_cliente = array();
     if ($this->documento !== "")
     { 
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $this->ds_cliente[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_cliente = false;
          $this->ds_cliente_erro = $this->Db->ErrorMsg();
      } 
     } 
;

		$this->tercero  = !empty($this->ds_cliente ) ? $this->ds_cliente[0][0] : '';
		break;

	default:
		$this->tercero  = '';
}

if($this->cantidad  == 0 && $this->valor_un  == 0 && $this->total  == 0)
{
	if($this->tipo_mov  == 5 || $this->tipo_mov  == 6)
	{
		$this->NM_field_style["fechaopera"] = "background-color:#fa8989;"; 
		$this->NM_field_style["fecha"] = "background-color:#fa8989;"; 
		$this->NM_field_style["tipo_mov"] = "background-color:#fa8989;"; 
		$this->NM_field_style["centro_costo"] = "background-color:#fa8989;"; 
		$this->NM_field_style["articulos"] = "background-color:#fa8989;"; 
		$this->NM_field_style["cantidad"] = "background-color:#fa8989;"; 
		$this->NM_field_style["valor_un"] = "background-color:#fa8989;"; 
		$this->NM_field_style["total"] = "background-color:#fa8989;"; 
		$this->NM_field_style["tercero"] = "background-color:#fa8989;"; 
		$this->NM_field_style["factura"] = "background-color:#fa8989;"; 
		$this->NM_field_style["usuario"] = "background-color:#fa8989;"; 
		$this->NM_field_style["tipo_contabilidad"] = "background-color:#fa8989;"; 


		 
      $nm_select = "
			SELECT 
				fecha_soli, 
				usuario_sol, 
				fecha, 
				usuario 
			FROM 
				anulacion_fact_venta 
			WHERE 
				id_fact=$this->documento  
		"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_anu = array();
     if ($this->documento !== "")
     { 
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $this->ds_anu[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_anu = false;
          $this->ds_anu_erro = $this->Db->ErrorMsg();
      } 
     } 
;
		
		$datos = 'FACTURA ANULADA. <br>Solicitada por '.$this->ds_anu[0][1]. ' el '.$this->ds_anu[0][0].'<br>Anulada por '.$this->ds_anu[0][3].' el '.$this->ds_anu[0][2];
		$this->tercero  = $this->mostrar_hint($this->tercero ,$datos);
	}

}
if (isset($this->sc_temp_retorno_vacio)) {$_SESSION['retorno_vacio'] = $this->sc_temp_retorno_vacio;}
if (isset($this->sc_temp_glo_existe)) {$_SESSION['glo_existe'] = $this->sc_temp_glo_existe;}
if (isset($this->sc_temp_glo_opera_anterior)) {$_SESSION['glo_opera_anterior'] = $this->sc_temp_glo_opera_anterior;}
$_SESSION['scriptcase']['grid_existencia_kardex']['contr_erro'] = 'off';
         $seq_acum++;
         $this->saldo_actual += $this->cantidad;
         $_SESSION['sc_session'][$this->Ini->sc_page]['grid_existencia_kardex']['contr_acumalado'][$seq_acum]['saldo_actual'] = $this->saldo_actual;
         $this->saldo_actual = (strpos(strtolower($this->saldo_actual), "e")) ? (float)$this->saldo_actual : $this->saldo_actual; 
         $this->saldo_actual = (string)$this->saldo_actual;  
         $this->arg_sum_centro_costo = " = " . $this->centro_costo;
         $this->arg_sum_articulos = " = " . $this->articulos;
         $this->GB_tipo_mov = $this->tipo_mov;
         $this->Lookup->lookup_tipo_mov($this->GB_tipo_mov, $this->tipo_mov) ; 
         $this->GB_centro_costo = $this->centro_costo;
         $this->Lookup->lookup_centro_costo($this->GB_centro_costo, $this->centro_costo) ; 
         $this->GB_articulos = $this->articulos;
         $this->Lookup->lookup_articulos($this->GB_articulos, $this->articulos) ; 
         $this->GB_tipo_contabilidad = $this->tipo_contabilidad;
         $this->Lookup->lookup_tipo_contabilidad($this->GB_tipo_contabilidad, $this->tipo_contabilidad) ; 
         $this->GB_centro_costo = $this->centro_costo;
         nmgp_Form_Num_Val($this->GB_centro_costo, "", "", "0", "", "", "", "N:", "") ; 
         $this->GB_articulos = $this->articulos;
         nmgp_Form_Num_Val($this->GB_articulos, "", "", "0", "", "", "", "N:", "") ; 
         $this->Res->adiciona_registro();
         $this->rs_grid->MoveNext();
      }
      $this->Res->finaliza_arrays();
      $this->rs_grid->Close();
      $_SESSION['sc_session'][$this->Ini->sc_page]['grid_existencia_kardex']['contr_array_resumo'] = "OK";
      $_SESSION['sc_session'][$this->Ini->sc_page]['grid_existencia_kardex']['tot_geral'][0] = "" . $this->Ini->Nm_lang['lang_msgs_totl'] . "";
      $_SESSION['sc_session'][$this->Ini->sc_page]['grid_existencia_kardex']['tot_geral'][1] = $this->Res->array_total_geral[0];
      $_SESSION['sc_session'][$this->Ini->sc_page]['grid_existencia_kardex']['contr_total_geral'] = "OK";
   }


   function totaliza_php_centro_costo_articulos()
   {
      $this->sc_proc_grid = true;
      $this->sc_where_orig   = $_SESSION['sc_session'][$this->Ini->sc_page]['grid_existencia_kardex']['where_orig'];
      $this->sc_where_atual  = $_SESSION['sc_session'][$this->Ini->sc_page]['grid_existencia_kardex']['where_pesq'];
      $this->sc_where_filtro = $_SESSION['sc_session'][$this->Ini->sc_page]['grid_existencia_kardex']['where_pesq_filtro'];
      if ($_SESSION['sc_session'][$this->Ini->sc_page]['grid_existencia_kardex']['contr_total_geral'] == "OK")
      {
          return;
      }
      //----- 
      $seq_acum = 0;
      $this->saldo_actual = 0;
      $_SESSION['sc_session'][$this->Ini->sc_page]['grid_existencia_kardex']['contr_acumalado'] = array();
      if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_sybase))
      { 
         $nmgp_select = "SELECT str_replace (convert(char(10),fechaopera,102), '.', '-') + ' ' + convert(char(8),fechaopera,20), tipo_mov, cantidad, valor_un, total, factura, usuario, id_existe, centro_costo, articulos, documento, str_replace (convert(char(10),fecha,102), '.', '-') + ' ' + convert(char(8),fecha,20), tipo_contabilidad from " . $this->Ini->nm_tabela; 
      } 
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
      { 
         $nmgp_select = "SELECT convert(char(23),fechaopera,121), tipo_mov, cantidad, valor_un, total, factura, usuario, id_existe, centro_costo, articulos, documento, convert(char(23),fecha,121), tipo_contabilidad from " . $this->Ini->nm_tabela; 
      } 
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_oracle))
      { 
         $nmgp_select = "SELECT fechaopera, tipo_mov, cantidad, valor_un, total, factura, usuario, id_existe, centro_costo, articulos, documento, fecha, tipo_contabilidad from " . $this->Ini->nm_tabela; 
      } 
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_informix))
      { 
         $nmgp_select = "SELECT EXTEND(fechaopera, YEAR TO FRACTION), tipo_mov, cantidad, valor_un, total, factura, usuario, id_existe, centro_costo, articulos, documento, EXTEND(fecha, YEAR TO FRACTION), tipo_contabilidad from " . $this->Ini->nm_tabela; 
      } 
      else 
      { 
         $nmgp_select = "SELECT fechaopera, tipo_mov, cantidad, valor_un, total, factura, usuario, id_existe, centro_costo, articulos, documento, fecha, tipo_contabilidad from " . $this->Ini->nm_tabela; 
      } 
      $nmgp_select .= " " . $_SESSION['sc_session'][$this->Ini->sc_page]['grid_existencia_kardex']['where_pesq'] ; 
   $nmgp_order_by = ""; 
   $campos_order_select = "";
   foreach($_SESSION['sc_session'][$this->Ini->sc_page]['grid_existencia_kardex']['ordem_select'] as $campo => $ordem) 
   {
        if ($campo != $_SESSION['sc_session'][$this->Ini->sc_page]['grid_existencia_kardex']['ordem_grid']) 
        {
           if (!empty($campos_order_select)) 
           {
               $campos_order_select .= ", ";
           }
           $campos_order_select .= $campo . " " . $ordem;
        }
   }
   $campos_order = "";
   foreach($_SESSION['sc_session'][$this->Ini->sc_page]['grid_existencia_kardex']['ordem_quebra'] as $campo => $resto) 
   {
       foreach($resto as $sqldef => $ordem) 
       {
           $format       = $this->Ini->Get_Gb_date_format($_SESSION['sc_session'][$this->Ini->sc_page]['grid_existencia_kardex']['SC_Ind_Groupby'], $campo);
           $campos_order = $this->Ini->Get_date_order_groupby($sqldef, $ordem, $format, $campos_order);
       }
   }
   if (!empty($_SESSION['sc_session'][$this->Ini->sc_page]['grid_existencia_kardex']['ordem_grid'])) 
   { 
       if (!empty($campos_order)) 
       { 
           $campos_order .= ", ";
       } 
       $nmgp_order_by = " order by " . $campos_order . $_SESSION['sc_session'][$this->Ini->sc_page]['grid_existencia_kardex']['ordem_grid'] . $_SESSION['sc_session'][$this->Ini->sc_page]['grid_existencia_kardex']['ordem_desc']; 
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
       $nmgp_order_by = " order by fechaopera";
   }
   $nmgp_select .= $nmgp_order_by; 
   $_SESSION['sc_session'][$this->Ini->sc_page]['grid_existencia_kardex']['order_grid'] = $nmgp_order_by;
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
         $this->fechaopera = $this->rs_grid->fields[0] ;  
         $this->tipo_mov = $this->rs_grid->fields[1] ;  
         $this->tipo_mov = (string)$this->tipo_mov;  
         $this->cantidad = $this->rs_grid->fields[2] ;  
         $this->cantidad = (strpos(strtolower($this->cantidad), "e")) ? (float)$this->cantidad : $this->cantidad; 
         $this->cantidad = (string)$this->cantidad;  
         $this->rs_grid->fields[3] =  str_replace(",", ".", $this->rs_grid->fields[3]);  
         $this->valor_un = $this->rs_grid->fields[3] ;  
         $this->valor_un = (strpos(strtolower($this->valor_un), "e")) ? (float)$this->valor_un : $this->valor_un; 
         $this->valor_un = (string)$this->valor_un;  
         $this->rs_grid->fields[4] =  str_replace(",", ".", $this->rs_grid->fields[4]);  
         $this->total = $this->rs_grid->fields[4] ;  
         $this->total = (strpos(strtolower($this->total), "e")) ? (float)$this->total : $this->total; 
         $this->total = (string)$this->total;  
         $this->factura = $this->rs_grid->fields[5] ;  
         $this->usuario = $this->rs_grid->fields[6] ;  
         $this->id_existe = $this->rs_grid->fields[7] ;  
         $this->id_existe = (string)$this->id_existe;  
         $this->centro_costo = $this->rs_grid->fields[8] ;  
         $this->centro_costo = (string)$this->centro_costo;  
         $this->articulos = $this->rs_grid->fields[9] ;  
         $this->articulos = (string)$this->articulos;  
         $this->documento = $this->rs_grid->fields[10] ;  
         $this->documento = (string)$this->documento;  
         $this->fecha = $this->rs_grid->fields[11] ;  
         $this->tipo_contabilidad = $this->rs_grid->fields[12] ;  
         $this->tipo_contabilidad = (string)$this->tipo_contabilidad;  
         $centro_costo_orig = $this->centro_costo;
         $articulos_orig = $this->articulos;
         $GLOBALS["tipo_mov"] = $this->rs_grid->fields[1] ;  
         $GLOBALS["centro_costo"] = $this->rs_grid->fields[8] ;  
         $GLOBALS["articulos"] = $this->rs_grid->fields[9] ;  
         $GLOBALS["tipo_contabilidad"] = $this->rs_grid->fields[12] ;  
         if (!isset($this->Res->array_total_articulos[$centro_costo_orig][$articulos_orig]))
         {
             $this->saldo_actual = 0;
         }
         $_SESSION['scriptcase']['grid_existencia_kardex']['contr_erro'] = 'on';
if (!isset($_SESSION['glo_opera_anterior'])) {$_SESSION['glo_opera_anterior'] = "";}
if (!isset($this->sc_temp_glo_opera_anterior)) {$this->sc_temp_glo_opera_anterior = (isset($_SESSION['glo_opera_anterior'])) ? $_SESSION['glo_opera_anterior'] : "";}
if (!isset($_SESSION['glo_existe'])) {$_SESSION['glo_existe'] = "";}
if (!isset($this->sc_temp_glo_existe)) {$this->sc_temp_glo_existe = (isset($_SESSION['glo_existe'])) ? $_SESSION['glo_existe'] : "";}
if (!isset($_SESSION['retorno_vacio'])) {$_SESSION['retorno_vacio'] = "";}
if (!isset($this->sc_temp_retorno_vacio)) {$this->sc_temp_retorno_vacio = (isset($_SESSION['retorno_vacio'])) ? $_SESSION['retorno_vacio'] : "";}
  if($this->sc_temp_retorno_vacio='false'){
	if($this->id_existe ==$this->sc_temp_glo_existe){
		$this->saldo_actual =$this->saldo_actual +$this->sc_temp_glo_opera_anterior;
		}
	}




switch ($this->tipo_mov ) {
	
	case 1:
		 
      $nm_select = "
			SELECT 
				CONCAT(identificacion, ' - ', razon_social) 
			FROM 
				proveedores 
			WHERE 
				idproveedores = (SELECT proveedorid FROM _tmp_orden_compra WHERE id = $this->documento  )
		"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_cliente = array();
     if ($this->documento !== "")
     { 
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $this->ds_cliente[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_cliente = false;
          $this->ds_cliente_erro = $this->Db->ErrorMsg();
      } 
     } 
;

		$this->tercero  = !empty($this->ds_cliente ) ? $this->ds_cliente[0][0] : '';
		$this->Ini->link_factura_apl_or = 'causacion_pdf';
$this->Ini->link_factura_apl = $this->Ini->path_link . "" . SC_dir_app_name('causacion_pdf') . "/";
$this->Ini->link_factura_apl = str_replace("'", "?&?'", $this->Ini->link_factura_apl);
$this->Ini->link_factura_parms = "input_causacion?#?" . $this->documento  . "?@?" . "in_dest?#?" . "1" . "?@?";
$this->Ini->link_factura_parms = str_replace("'", "?&?'", $this->Ini->link_factura_parms);
$this->Ini->link_factura_hint = "Ver Documento";
$this->Ini->link_factura_hint = str_replace("'", "?&?'", $this->Ini->link_factura_hint);
$this->Ini->link_factura_target = "_blank";
$this->Ini->link_factura_pos = "";
$this->Ini->link_factura_alt = "440";
$this->Ini->link_factura_larg = "630";
;
	break;
	case 2:
		 
      $nm_select = "
			SELECT 
				CONCAT(nit, ' - ', razonsocial) 
			FROM 
				empresa_matriz 
			LIMIT 1
		"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_cliente = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $this->ds_cliente[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_cliente = false;
          $this->ds_cliente_erro = $this->Db->ErrorMsg();
      } 
;

		$this->tercero  = !empty($this->ds_cliente ) ? $this->ds_cliente[0][0] : '';
		$this->Ini->link_factura_apl_or = 'traslados_PDF';
$this->Ini->link_factura_apl = $this->Ini->path_link . "" . SC_dir_app_name('traslados_PDF') . "/";
$this->Ini->link_factura_apl = str_replace("'", "?&?'", $this->Ini->link_factura_apl);
$this->Ini->link_factura_parms = "id_traslado?#?" . $this->documento  . "?@?" . "in_dest?#?" . "1" . "?@?";
$this->Ini->link_factura_parms = str_replace("'", "?&?'", $this->Ini->link_factura_parms);
$this->Ini->link_factura_hint = "Ver Documento";
$this->Ini->link_factura_hint = str_replace("'", "?&?'", $this->Ini->link_factura_hint);
$this->Ini->link_factura_target = "_blank";
$this->Ini->link_factura_pos = "";
$this->Ini->link_factura_alt = "440";
$this->Ini->link_factura_larg = "630";
;
		
	break;
		
	case 3:
		 
      $nm_select = "
			SELECT 
				CONCAT(nit, ' - ', razonsocial) 
			FROM 
				empresa_matriz 
			LIMIT 1
		"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_cliente = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $this->ds_cliente[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_cliente = false;
          $this->ds_cliente_erro = $this->Db->ErrorMsg();
      } 
;

		$this->tercero  = !empty($this->ds_cliente ) ? $this->ds_cliente[0][0] : '';
		$this->Ini->link_factura_apl_or = 'traslados_PDF';
$this->Ini->link_factura_apl = $this->Ini->path_link . "" . SC_dir_app_name('traslados_PDF') . "/";
$this->Ini->link_factura_apl = str_replace("'", "?&?'", $this->Ini->link_factura_apl);
$this->Ini->link_factura_parms = "id_traslado?#?" . $this->documento  . "?@?" . "in_dest?#?" . "1" . "?@?";
$this->Ini->link_factura_parms = str_replace("'", "?&?'", $this->Ini->link_factura_parms);
$this->Ini->link_factura_hint = "Ver Documento";
$this->Ini->link_factura_hint = str_replace("'", "?&?'", $this->Ini->link_factura_hint);
$this->Ini->link_factura_target = "_blank";
$this->Ini->link_factura_pos = "";
$this->Ini->link_factura_alt = "440";
$this->Ini->link_factura_larg = "630";
;
		
	break;

	case 5:
		 
      $nm_select = "
			SELECT 
				CONCAT(identificacion, ' - ', razon_social) 
			FROM 
				clientes 
			WHERE 
				id_cliente = (SELECT cliente FROM factura_caja WHERE id_t=$this->documento  )
		"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_cliente = array();
     if ($this->documento !== "")
     { 
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $this->ds_cliente[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_cliente = false;
          $this->ds_cliente_erro = $this->Db->ErrorMsg();
      } 
     } 
;

		$this->tercero  = !empty($this->ds_cliente ) ? $this->ds_cliente[0][0] : '';
		$this->Ini->link_factura_apl_or = 'blank_documento_electronico_pdf';
$this->Ini->link_factura_apl = $this->Ini->path_link . "" . SC_dir_app_name('blank_documento_electronico_pdf') . "/";
$this->Ini->link_factura_apl = str_replace("'", "?&?'", $this->Ini->link_factura_apl);
$this->Ini->link_factura_parms = "input_fact?#?" . $this->documento  . "?@?" . "in_dest?#?" . "1" . "?@?";
$this->Ini->link_factura_parms = str_replace("'", "?&?'", $this->Ini->link_factura_parms);
$this->Ini->link_factura_hint = "Ver Documento";
$this->Ini->link_factura_hint = str_replace("'", "?&?'", $this->Ini->link_factura_hint);
$this->Ini->link_factura_target = "_blank";
$this->Ini->link_factura_pos = "";
$this->Ini->link_factura_alt = "440";
$this->Ini->link_factura_larg = "630";
;
	break;

	case 6:	
		 
      $nm_select = "
			SELECT 
				CONCAT(identificacion,' - ',razon_social) 
			FROM 
				clientes 
			WHERE 
				id_cliente = (SELECT cliente FROM factura_caja WHERE id_t=$this->documento  )
		"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_cliente = array();
     if ($this->documento !== "")
     { 
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $this->ds_cliente[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_cliente = false;
          $this->ds_cliente_erro = $this->Db->ErrorMsg();
      } 
     } 
;

		$this->tercero  = !empty($this->ds_cliente ) ? $this->ds_cliente[0][0] : '';
		$this->Ini->link_factura_apl_or = 'blank_documento_electronico_pdf';
$this->Ini->link_factura_apl = $this->Ini->path_link . "" . SC_dir_app_name('blank_documento_electronico_pdf') . "/";
$this->Ini->link_factura_apl = str_replace("'", "?&?'", $this->Ini->link_factura_apl);
$this->Ini->link_factura_parms = "input_fact?#?" . $this->documento  . "?@?" . "in_dest?#?" . "1" . "?@?";
$this->Ini->link_factura_parms = str_replace("'", "?&?'", $this->Ini->link_factura_parms);
$this->Ini->link_factura_hint = "Ver Documento";
$this->Ini->link_factura_hint = str_replace("'", "?&?'", $this->Ini->link_factura_hint);
$this->Ini->link_factura_target = "_blank";
$this->Ini->link_factura_pos = "";
$this->Ini->link_factura_alt = "440";
$this->Ini->link_factura_larg = "630";
;
	break;

	case 7:
		 
      $nm_select = "
			SELECT 
				CONCAT(identificacion,' - ',razon_social) 
			FROM 
				clientes 
			WHERE 
				id_cliente = (SELECT cliente FROM devolucion_venta WHERE id_t = $this->documento  )
		"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_cliente = array();
     if ($this->documento !== "")
     { 
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $this->ds_cliente[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_cliente = false;
          $this->ds_cliente_erro = $this->Db->ErrorMsg();
      } 
     } 
;

		$this->tercero  = !empty($this->ds_cliente ) ? $this->ds_cliente[0][0] : '';	  
		$this->Ini->link_factura_apl_or = 'documento_nota_credito';
$this->Ini->link_factura_apl = $this->Ini->path_link . "" . SC_dir_app_name('documento_nota_credito') . "/";
$this->Ini->link_factura_apl = str_replace("'", "?&?'", $this->Ini->link_factura_apl);
$this->Ini->link_factura_parms = "notacre?#?" . $this->documento  . "?@?" . "in_dest?#?" . "1" . "?@?" . "nctipo_devtipo?#?" . "1" . "?@?";
$this->Ini->link_factura_parms = str_replace("'", "?&?'", $this->Ini->link_factura_parms);
$this->Ini->link_factura_hint = "DEV. PDF";
$this->Ini->link_factura_hint = str_replace("'", "?&?'", $this->Ini->link_factura_hint);
$this->Ini->link_factura_target = "_blank";
$this->Ini->link_factura_pos = "";
$this->Ini->link_factura_alt = "440";
$this->Ini->link_factura_larg = "630";
;
	break;

	case 8:
		 
      $nm_select = "
			SELECT 
				CONCAT(identificacion,' - ',razon_social) 
			FROM 
				clientes 
			WHERE 
				id_cliente = (SELECT cliente FROM devolucion_venta WHERE id_t=$this->documento  )
		"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_cliente = array();
     if ($this->documento !== "")
     { 
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $this->ds_cliente[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_cliente = false;
          $this->ds_cliente_erro = $this->Db->ErrorMsg();
      } 
     } 
;

		$this->tercero  = !empty($this->ds_cliente ) ? $this->ds_cliente[0][0] : '';	  
		$this->Ini->link_factura_apl_or = 'documento_nota_credito';
$this->Ini->link_factura_apl = $this->Ini->path_link . "" . SC_dir_app_name('documento_nota_credito') . "/";
$this->Ini->link_factura_apl = str_replace("'", "?&?'", $this->Ini->link_factura_apl);
$this->Ini->link_factura_parms = "notacre?#?" . $this->documento  . "?@?" . "in_dest?#?" . "1" . "?@?" . "nctipo_devtipo?#?" . "1" . "?@?";
$this->Ini->link_factura_parms = str_replace("'", "?&?'", $this->Ini->link_factura_parms);
$this->Ini->link_factura_hint = "DEV. PDF";
$this->Ini->link_factura_hint = str_replace("'", "?&?'", $this->Ini->link_factura_hint);
$this->Ini->link_factura_target = "_blank";
$this->Ini->link_factura_pos = "";
$this->Ini->link_factura_alt = "440";
$this->Ini->link_factura_larg = "630";
;
	break;

	case 15:
		 
      $nm_select = "
			SELECT 
				CONCAT(identificacion, ' - ', razon_social) 
			FROM 
				proveedores 
			WHERE 
				idproveedores = (SELECT proveedor FROM inconsistencias WHERE id_incons = $this->documento  )
		"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_cliente = array();
     if ($this->documento !== "")
     { 
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $this->ds_cliente[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_cliente = false;
          $this->ds_cliente_erro = $this->Db->ErrorMsg();
      } 
     } 
;

		$this->tercero  = !empty($this->ds_cliente ) ? $this->ds_cliente[0][0] : '';
	break;

	case 23:
		 
      $nm_select = "
			SELECT 
				CONCAT(identificacion,' - ',razon_social) 
			FROM 
				clientes 
			WHERE 
				id_cliente = (SELECT cliente FROM factura_caja WHERE id_t = $this->documento  )
		"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_cliente = array();
     if ($this->documento !== "")
     { 
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $this->ds_cliente[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_cliente = false;
          $this->ds_cliente_erro = $this->Db->ErrorMsg();
      } 
     } 
;

	  $this->tercero  = !empty($ds ) ? $ds[0][0] : '';
	break;

	case 40:
		 
      $nm_select = "
			SELECT 
				CONCAT(identificacion, ' - ', razon_social) 
			FROM 
				proveedores 
			WHERE 
				idproveedores = (SELECT proveedor FROM inconsistencias WHERE id_incons = $this->documento  )
		"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_cliente = array();
     if ($this->documento !== "")
     { 
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $this->ds_cliente[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_cliente = false;
          $this->ds_cliente_erro = $this->Db->ErrorMsg();
      } 
     } 
;

		$this->tercero  = !empty($this->ds_cliente ) ? $this->ds_cliente[0][0] : '';
	break;

	case 41:
		 
      $nm_select = "
			SELECT 
				CONCAT(identificacion, ' - ', razon_social) 
			FROM 
				proveedores 
			WHERE 
				idproveedores = (SELECT proveedor FROM inconsistencias WHERE id_incons = $this->documento  )
		"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_cliente = array();
     if ($this->documento !== "")
     { 
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $this->ds_cliente[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_cliente = false;
          $this->ds_cliente_erro = $this->Db->ErrorMsg();
      } 
     } 
;

		$this->tercero  = !empty($this->ds_cliente ) ? $this->ds_cliente[0][0] : '';
	break;

	case 42:
		 
      $nm_select = "
			SELECT 
				CONCAT(identificacion, ' - ', razon_social) 
			FROM 
				proveedores 
			WHERE 
				idproveedores = (SELECT proveedor FROM inconsistencias WHERE id_incons = $this->documento  )
		"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_cliente = array();
     if ($this->documento !== "")
     { 
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $this->ds_cliente[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_cliente = false;
          $this->ds_cliente_erro = $this->Db->ErrorMsg();
      } 
     } 
;

		$this->tercero  = !empty($this->ds_cliente ) ? $this->ds_cliente[0][0] : '';
	break;

	case 47:
			$this->Ini->link_factura_apl_or = 'blank_ajuste_inventario_manual_documento';
$this->Ini->link_factura_apl = $this->Ini->path_link . "" . SC_dir_app_name('blank_ajuste_inventario_manual_documento') . "/";
$this->Ini->link_factura_apl = str_replace("'", "?&?'", $this->Ini->link_factura_apl);
$this->Ini->link_factura_parms = "documento_id?#?" . $this->documento  . "?@?";
$this->Ini->link_factura_parms = str_replace("'", "?&?'", $this->Ini->link_factura_parms);
$this->Ini->link_factura_hint = "Ver Documento";
$this->Ini->link_factura_hint = str_replace("'", "?&?'", $this->Ini->link_factura_hint);
$this->Ini->link_factura_target = "_blank";
$this->Ini->link_factura_pos = "";
$this->Ini->link_factura_alt = "440";
$this->Ini->link_factura_larg = "630";
;
		break;
		
	case 63:
			$this->Ini->link_factura_apl_or = 'blank_ajuste_inventario_manual_documento';
$this->Ini->link_factura_apl = $this->Ini->path_link . "" . SC_dir_app_name('blank_ajuste_inventario_manual_documento') . "/";
$this->Ini->link_factura_apl = str_replace("'", "?&?'", $this->Ini->link_factura_apl);
$this->Ini->link_factura_parms = "documento_id?#?" . $this->documento  . "?@?";
$this->Ini->link_factura_parms = str_replace("'", "?&?'", $this->Ini->link_factura_parms);
$this->Ini->link_factura_hint = "Ver Documento";
$this->Ini->link_factura_hint = str_replace("'", "?&?'", $this->Ini->link_factura_hint);
$this->Ini->link_factura_target = "_blank";
$this->Ini->link_factura_pos = "";
$this->Ini->link_factura_alt = "440";
$this->Ini->link_factura_larg = "630";
;
		break;	
		
	case 53:
		 
      $nm_select = "
			SELECT 
				CONCAT(identificacion, ' - ', razon_social) 
			FROM 
				proveedores 
			WHERE 
				idproveedores = (SELECT proveedorid FROM _tmp_orden_compra WHERE factura_proveedor = '$this->factura' AND ccostos = $this->centro_costo   LIMIT 1)
		"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_cliente = array();
     if ($this->centro_costo !== "")
     { 
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $this->ds_cliente[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_cliente = false;
          $this->ds_cliente_erro = $this->Db->ErrorMsg();
      } 
     } 
;

		$this->tercero  = !empty($this->ds_cliente ) ? $this->ds_cliente[0][0] : '';
	break;
	
	case 58:
		 
      $nm_select = "
			SELECT 
				CONCAT(identificacion, ' - ', razon_social) 
			FROM 
				clientes 
			WHERE 
				id_cliente = (SELECT cliente FROM remisiones WHERE id_t = $this->documento  )
		"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_cliente = array();
     if ($this->documento !== "")
     { 
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $this->ds_cliente[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_cliente = false;
          $this->ds_cliente_erro = $this->Db->ErrorMsg();
      } 
     } 
;

		$this->tercero  = !empty($this->ds_cliente ) ? $this->ds_cliente[0][0] : '';
	break;
	
	case 59:
		 
      $nm_select = "
			SELECT 
				CONCAT(identificacion, ' - ', razon_social) 
			FROM 
				proveedores 
			WHERE 
				idproveedores = (SELECT proveedorid FROM _tmp_orden_compra WHERE factura_proveedor = '$this->factura' AND ccostos=$this->centro_costo   LIMIT 1)
		"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_cliente = array();
     if ($this->centro_costo !== "")
     { 
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $this->ds_cliente[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_cliente = false;
          $this->ds_cliente_erro = $this->Db->ErrorMsg();
      } 
     } 
;

		$this->tercero  = !empty($this->ds_cliente ) ? $this->ds_cliente[0][0] : '';
	break;

	case 60:
		 
      $nm_select = "
			SELECT 
				CONCAT(identificacion, ' - ', razon_social) 
			FROM 
				proveedores 
			WHERE 
				idproveedores = (SELECT proveedor FROM notacredito WHERE idt = '$this->documento' LIMIT 1)
		"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_cliente = array();
     if ($this->documento !== "")
     { 
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $this->ds_cliente[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_cliente = false;
          $this->ds_cliente_erro = $this->Db->ErrorMsg();
      } 
     } 
;

		$this->tercero  = !empty($this->ds_cliente ) ? $this->ds_cliente[0][0] : '';
		$this->Ini->link_factura_apl_or = 'control_documento_nota_debito';
$this->Ini->link_factura_apl = $this->Ini->path_link . "" . SC_dir_app_name('control_documento_nota_debito') . "/";
$this->Ini->link_factura_apl = str_replace("'", "?&?'", $this->Ini->link_factura_apl);
$this->Ini->link_factura_parms = "id_not?#?" . $this->documento  . "?@?" . "in_dest?#?" . "1" . "?@?";
$this->Ini->link_factura_parms = str_replace("'", "?&?'", $this->Ini->link_factura_parms);
$this->Ini->link_factura_hint = "Ver Documento";
$this->Ini->link_factura_hint = str_replace("'", "?&?'", $this->Ini->link_factura_hint);
$this->Ini->link_factura_target = "_blank";
$this->Ini->link_factura_pos = "";
$this->Ini->link_factura_alt = "440";
$this->Ini->link_factura_larg = "630";
;
	break;
	
	case 84:
		 
      $nm_select = "
			SELECT 
				CONCAT(identificacion, ' - ', razon_social) 
			FROM 
				clientes 
			WHERE 
				id_cliente = (SELECT cliente_id FROM orden_pedidos WHERE id='$this->factura' LIMIT 1)
		"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_cliente = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $this->ds_cliente[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_cliente = false;
          $this->ds_cliente_erro = $this->Db->ErrorMsg();
      } 
;

		$this->tercero  = !empty($this->ds_cliente ) ? $this->ds_cliente[0][0] : '';
	break;
	
	case 85:
		 
      $nm_select = "
			SELECT 
				CONCAT(nit, ' - ', razonsocial) 
			FROM 
				empresa_matriz 
			LIMIT 1
		"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_cliente = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $this->ds_cliente[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_cliente = false;
          $this->ds_cliente_erro = $this->Db->ErrorMsg();
      } 
;

		$this->tercero  = !empty($this->ds_cliente ) ? $this->ds_cliente[0][0] : '';
	break;
	
	case 87:
		 
      $nm_select = "
			SELECT 
				CONCAT(identificacion, ' - ', razon_social) 
			FROM 
				clientes 
			WHERE 
				id_cliente = (SELECT cliente_id FROM hotel_checkin WHERE id_t = $this->documento  )
		"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_cliente = array();
     if ($this->documento !== "")
     { 
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $this->ds_cliente[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_cliente = false;
          $this->ds_cliente_erro = $this->Db->ErrorMsg();
      } 
     } 
;

		$this->tercero  = !empty($this->ds_cliente ) ? $this->ds_cliente[0][0] : '';
	break;
	
	case 93:
	
		 
      $nm_select = "
			SELECT
				(SELECT CONCAT(identificacion, ' - ', razon_social) FROM clientes c WHERE c.id_cliente = r.cliente) as client
			FROM
				devolucion_remision dr 
				JOIN remisiones r ON r.id_t = dr.remision
			WHERE 
				dr.id = $this->documento  
		"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_cliente = array();
     if ($this->documento !== "")
     { 
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $this->ds_cliente[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_cliente = false;
          $this->ds_cliente_erro = $this->Db->ErrorMsg();
      } 
     } 
;

		$this->tercero  = !empty($this->ds_cliente ) ? $this->ds_cliente[0][0] : '';
	break;
		
	case 96:
		 
      $nm_select = "
			SELECT 
				CONCAT(identificacion, ' - ', razon_social) 
			FROM 
				proveedores 
			WHERE 
				idproveedores = (SELECT proveedorid FROM remisiones_compra WHERE id = $this->documento  )
		"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_cliente = array();
     if ($this->documento !== "")
     { 
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $this->ds_cliente[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_cliente = false;
          $this->ds_cliente_erro = $this->Db->ErrorMsg();
      } 
     } 
;

		$this->tercero  = !empty($this->ds_cliente ) ? $this->ds_cliente[0][0] : '';
		break;

	default:
		$this->tercero  = '';
}

if($this->cantidad  == 0 && $this->valor_un  == 0 && $this->total  == 0)
{
	if($this->tipo_mov  == 5 || $this->tipo_mov  == 6)
	{
		$this->NM_field_style["fechaopera"] = "background-color:#fa8989;"; 
		$this->NM_field_style["fecha"] = "background-color:#fa8989;"; 
		$this->NM_field_style["tipo_mov"] = "background-color:#fa8989;"; 
		$this->NM_field_style["centro_costo"] = "background-color:#fa8989;"; 
		$this->NM_field_style["articulos"] = "background-color:#fa8989;"; 
		$this->NM_field_style["cantidad"] = "background-color:#fa8989;"; 
		$this->NM_field_style["valor_un"] = "background-color:#fa8989;"; 
		$this->NM_field_style["total"] = "background-color:#fa8989;"; 
		$this->NM_field_style["tercero"] = "background-color:#fa8989;"; 
		$this->NM_field_style["factura"] = "background-color:#fa8989;"; 
		$this->NM_field_style["usuario"] = "background-color:#fa8989;"; 
		$this->NM_field_style["tipo_contabilidad"] = "background-color:#fa8989;"; 


		 
      $nm_select = "
			SELECT 
				fecha_soli, 
				usuario_sol, 
				fecha, 
				usuario 
			FROM 
				anulacion_fact_venta 
			WHERE 
				id_fact=$this->documento  
		"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_anu = array();
     if ($this->documento !== "")
     { 
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $this->ds_anu[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_anu = false;
          $this->ds_anu_erro = $this->Db->ErrorMsg();
      } 
     } 
;
		
		$datos = 'FACTURA ANULADA. <br>Solicitada por '.$this->ds_anu[0][1]. ' el '.$this->ds_anu[0][0].'<br>Anulada por '.$this->ds_anu[0][3].' el '.$this->ds_anu[0][2];
		$this->tercero  = $this->mostrar_hint($this->tercero ,$datos);
	}

}
if (isset($this->sc_temp_retorno_vacio)) {$_SESSION['retorno_vacio'] = $this->sc_temp_retorno_vacio;}
if (isset($this->sc_temp_glo_existe)) {$_SESSION['glo_existe'] = $this->sc_temp_glo_existe;}
if (isset($this->sc_temp_glo_opera_anterior)) {$_SESSION['glo_opera_anterior'] = $this->sc_temp_glo_opera_anterior;}
$_SESSION['scriptcase']['grid_existencia_kardex']['contr_erro'] = 'off';
         $seq_acum++;
         $this->saldo_actual += $this->cantidad;
         $_SESSION['sc_session'][$this->Ini->sc_page]['grid_existencia_kardex']['contr_acumalado'][$seq_acum]['saldo_actual'] = $this->saldo_actual;
         $this->saldo_actual = (strpos(strtolower($this->saldo_actual), "e")) ? (float)$this->saldo_actual : $this->saldo_actual; 
         $this->saldo_actual = (string)$this->saldo_actual;  
         $this->arg_sum_centro_costo = " = " . $this->centro_costo;
         $this->arg_sum_articulos = " = " . $this->articulos;
         $this->GB_tipo_mov = $this->tipo_mov;
         $this->Lookup->lookup_tipo_mov($this->GB_tipo_mov, $this->tipo_mov) ; 
         $this->GB_centro_costo = $this->centro_costo;
         $this->Lookup->lookup_centro_costo($this->GB_centro_costo, $this->centro_costo) ; 
         $this->GB_articulos = $this->articulos;
         $this->Lookup->lookup_articulos($this->GB_articulos, $this->articulos) ; 
         $this->GB_tipo_contabilidad = $this->tipo_contabilidad;
         $this->Lookup->lookup_tipo_contabilidad($this->GB_tipo_contabilidad, $this->tipo_contabilidad) ; 
         $this->GB_centro_costo = $this->centro_costo;
         $this->Lookup->lookup_centro_costo_articulos_centro_costo($this->GB_centro_costo, $this->centro_costo, $_SESSION['glo_saldo_anterior'], $_SESSION['glo_cant_pos'], $_SESSION['glo_cant_neg'], $_SESSION['glo_cant_saldo1']);
         $this->GB_articulos = $this->articulos;
         $this->Lookup->lookup_centro_costo_articulos_articulos($this->GB_articulos, $this->articulos);
         $this->Res->adiciona_registro(NM_encode_input(sc_strip_script($this->GB_centro_costo)), NM_encode_input(sc_strip_script($this->GB_articulos)), NM_encode_input(sc_strip_script($centro_costo_orig)), NM_encode_input(sc_strip_script($articulos_orig)));
         $this->rs_grid->MoveNext();
      }
      $this->Res->finaliza_arrays();
      $this->rs_grid->Close();
      $_SESSION['sc_session'][$this->Ini->sc_page]['grid_existencia_kardex']['contr_array_resumo'] = "OK";
      $_SESSION['sc_session'][$this->Ini->sc_page]['grid_existencia_kardex']['tot_geral'][0] = "" . $this->Ini->Nm_lang['lang_msgs_totl'] . "";
      $_SESSION['sc_session'][$this->Ini->sc_page]['grid_existencia_kardex']['tot_geral'][1] = $this->Res->array_total_geral[0];
      $_SESSION['sc_session'][$this->Ini->sc_page]['grid_existencia_kardex']['contr_total_geral'] = "OK";
      if ($_SESSION['sc_session'][$this->Ini->sc_page]['grid_existencia_kardex']['SC_Ind_Groupby'] == "centro_costo_articulos")
      {
          $_SESSION['sc_session'][$this->Ini->sc_page]['grid_existencia_kardex']['arr_total']['centro_costo'] = $this->Res->array_total_centro_costo;
          $_SESSION['sc_session'][$this->Ini->sc_page]['grid_existencia_kardex']['arr_total']['articulos'] = $this->Res->array_total_articulos;
      }
   }

   function progress_bar_end()
   {
      unset($_SESSION['sc_session'][$this->Ini->sc_page]['grid_existencia_kardex']['xls_file']);
      if (is_file($this->Xls_f))
      {
          $_SESSION['sc_session'][$this->Ini->sc_page]['grid_existencia_kardex']['xls_file'] = $this->Xls_f;
      }
      $path_doc_md5 = md5($this->Ini->path_imag_temp . "/" . $this->Arquivo);
      $_SESSION['sc_session'][$this->Ini->sc_page]['grid_existencia_kardex'][$path_doc_md5][0] = $this->Ini->path_imag_temp . "/" . $this->Arquivo;
      $_SESSION['sc_session'][$this->Ini->sc_page]['grid_existencia_kardex'][$path_doc_md5][1] = $this->Tit_doc;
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
      unset($_SESSION['sc_session'][$this->Ini->sc_page]['grid_existencia_kardex']['xls_file']);
      if (is_file($this->Xls_f))
      {
          $_SESSION['sc_session'][$this->Ini->sc_page]['grid_existencia_kardex']['xls_file'] = $this->Xls_f;
      }
      $path_doc_md5 = md5($this->Ini->path_imag_temp . "/" . $this->Arquivo);
      $_SESSION['sc_session'][$this->Ini->sc_page]['grid_existencia_kardex'][$path_doc_md5][0] = $this->Ini->path_imag_temp . "/" . $this->Arquivo;
      $_SESSION['sc_session'][$this->Ini->sc_page]['grid_existencia_kardex'][$path_doc_md5][1] = $this->Tit_doc;
?>
<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN"
            "http://www.w3.org/TR/1999/REC-html401-19991224/loose.dtd">
<HTML<?php echo $_SESSION['scriptcase']['reg_conf']['html_dir'] ?>>
<HEAD>
 <TITLE>KARDEX :: Excel</TITLE>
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
<form name="Fdown" method="get" action="grid_existencia_kardex_download.php" target="_blank" style="display: none"> 
<input type="hidden" name="script_case_init" value="<?php echo NM_encode_input($this->Ini->sc_page); ?>"> 
<input type="hidden" name="nm_tit_doc" value="grid_existencia_kardex"> 
<input type="hidden" name="nm_name_doc" value="<?php echo $path_doc_md5 ?>"> 
</form>
<FORM name="F0" method=post action="./"> 
<INPUT type="hidden" name="script_case_init" value="<?php echo NM_encode_input($this->Ini->sc_page); ?>"> 
<INPUT type="hidden" name="nmgp_opcao" value="<?php echo NM_encode_input($_SESSION['sc_session'][$this->Ini->sc_page]['grid_existencia_kardex']['xls_return']); ?>"> 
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
function mostrar_hint($_Campo, $_Hint)
{
$_SESSION['scriptcase']['grid_existencia_kardex']['contr_erro'] = 'on';
  
$_SESSION['scriptcase']['grid_existencia_kardex']['contr_erro']='off';

$_Cor='000000';

$_Hint=nl2br(htmlspecialchars($_Hint,ENT_QUOTES));

$_return ="<a href=# onmouseover=\"nm_mostra_hint(this,event,'".$_Hint."')\" onmouseout=nm_apaga_hint() class=scGridFieldOddLink 
style=\" text-decoration:none;color:#".$_Cor."\">".$_Campo."</a>";

return str_replace(chr(10),"",$_return);

$_SESSION['scriptcase']['grid_existencia_kardex']['contr_erro'] = 'off';
}
}

?>
