<?php

class gs_grid_agenda_nueva_xls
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
      if (!$_SESSION['sc_session'][$this->Ini->sc_page]['gs_grid_agenda_nueva']['embutida']) {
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
          $_SESSION['sc_session'][$this->Ini->sc_page]['gs_grid_agenda_nueva']['opcao'] = "";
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
                   nm_limpa_str_gs_grid_agenda_nueva($cadapar[1]);
                   nm_protect_num_gs_grid_agenda_nueva($cadapar[0], $cadapar[1]);
                   if ($cadapar[1] == "@ ") {$cadapar[1] = trim($cadapar[1]); }
                   $Tmp_par   = $cadapar[0];
                   $$Tmp_par = $cadapar[1];
                   if ($Tmp_par == "nmgp_opcao")
                   {
                       $_SESSION['sc_session'][$script_case_init]['gs_grid_agenda_nueva']['opcao'] = $cadapar[1];
                   }
               }
          }
      }
      if (isset($where_clause)) 
      {
          $_SESSION['where_clause'] = $where_clause;
          nm_limpa_str_gs_grid_agenda_nueva($_SESSION["where_clause"]);
      }
      if (isset($age_especialista)) 
      {
          $_SESSION['age_especialista'] = $age_especialista;
          nm_limpa_str_gs_grid_agenda_nueva($_SESSION["age_especialista"]);
      }
      $this->Use_phpspreadsheet = (phpversion() >=  "7.3.9" && is_dir($this->Ini->path_third . '/phpspreadsheet')) ? true : false;
      $this->Xls_tot_col = 0;
      $this->Xls_row     = 0;
      $dir_raiz          = strrpos($_SERVER['PHP_SELF'],"/") ;  
      $dir_raiz          = substr($_SERVER['PHP_SELF'], 0, $dir_raiz + 1) ;  
      $this->nm_location = $this->Ini->sc_protocolo . $this->Ini->server . $dir_raiz; 
      if (!$_SESSION['sc_session'][$this->Ini->sc_page]['gs_grid_agenda_nueva']['embutida'])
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
      $this->Xls_tp = ".xlsx";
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
      if (!$_SESSION['sc_session'][$this->Ini->sc_page]['gs_grid_agenda_nueva']['embutida'])
      { 
          $this->Tem_xls_res  = true;
          if (isset($_REQUEST['SC_module_export']) && $_REQUEST['SC_module_export'] != "")
          { 
              $this->Tem_xls_res = (strpos(" " . $_REQUEST['SC_module_export'], "resume") !== false || strpos(" " . $_REQUEST['SC_module_export'], "chart") !== false) ? true : false;
          } 
          if ($_SESSION['sc_session'][$this->Ini->sc_page]['gs_grid_agenda_nueva']['SC_Ind_Groupby'] == "sc_free_total")
          {
              $this->Tem_xls_res  = false;
          }
          if ($_SESSION['sc_session'][$this->Ini->sc_page]['gs_grid_agenda_nueva']['SC_Ind_Groupby'] == "sc_free_group_by" && empty($_SESSION['sc_session'][$this->Ini->sc_page]['gs_grid_agenda_nueva']['SC_Gb_Free_cmp']))
          {
              $this->Tem_xls_res  = false;
          }
          if (!is_file($this->Ini->root . $this->Ini->path_link . "gs_grid_agenda_nueva/gs_grid_agenda_nueva_res_xls.class.php"))
          {
              $this->Tem_xls_res  = false;
          }
          if ($this->Tem_xls_res)
          { 
              require_once($this->Ini->path_aplicacao . "gs_grid_agenda_nueva_res_xls.class.php");
              $this->Res_xls = new gs_grid_agenda_nueva_res_xls();
              $this->prep_modulos("Res_xls");
          } 
          $this->Arquivo    = "sc_xls";
          $this->Arquivo   .= "_" . date("YmdHis") . "_" . rand(0, 1000);
          $this->Arq_zip    = $this->Arquivo . "_gs_grid_agenda_nueva.zip";
          $this->Arquivo   .= "_gs_grid_agenda_nueva" . $this->Xls_tp;
          $this->Tit_doc    = "gs_grid_agenda_nueva" . $this->Xls_tp;
          $this->Tit_zip    = "gs_grid_agenda_nueva.zip";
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
      require_once($this->Ini->path_aplicacao . "gs_grid_agenda_nueva_total.class.php"); 
      $this->Tot = new gs_grid_agenda_nueva_total($this->Ini->sc_page);
      $this->prep_modulos("Tot");
      $Gb_geral = "quebra_geral_" . $_SESSION['sc_session'][$this->Ini->sc_page]['gs_grid_agenda_nueva']['SC_Ind_Groupby'];
      $this->Tot->$Gb_geral();
      $this->count_ger = $_SESSION['sc_session'][$this->Ini->sc_page]['gs_grid_agenda_nueva']['tot_geral'][1];
      if (!$_SESSION['sc_session'][$this->Ini->sc_page]['gs_grid_agenda_nueva']['embutida'] && !$this->Ini->sc_export_ajax) {
          require_once($this->Ini->path_lib_php . "/sc_progress_bar.php");
          $this->pb = new scProgressBar();
          $this->pb->setRoot($this->Ini->root);
          $this->pb->setDir($_SESSION['scriptcase']['gs_grid_agenda_nueva']['glo_nm_path_imag_temp'] . "/");
          $this->pb->setProgressbarMd5($_GET['pbmd5']);
          $this->pb->initialize();
          $this->pb->setReturnUrl("./");
          $this->pb->setReturnOption($_SESSION['sc_session'][$this->Ini->sc_page]['gs_grid_agenda_nueva']['xls_return']);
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
      if (isset($_SESSION['scriptcase']['sc_apl_conf']['gs_grid_agenda_nueva']['field_display']) && !empty($_SESSION['scriptcase']['sc_apl_conf']['gs_grid_agenda_nueva']['field_display']))
      {
          foreach ($_SESSION['scriptcase']['sc_apl_conf']['gs_grid_agenda_nueva']['field_display'] as $NM_cada_field => $NM_cada_opc)
          {
              $this->NM_cmp_hidden[$NM_cada_field] = $NM_cada_opc;
          }
      }
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_grid_agenda_nueva']['usr_cmp_sel']) && !empty($_SESSION['sc_session'][$this->Ini->sc_page]['gs_grid_agenda_nueva']['usr_cmp_sel']))
      {
          foreach ($_SESSION['sc_session'][$this->Ini->sc_page]['gs_grid_agenda_nueva']['usr_cmp_sel'] as $NM_cada_field => $NM_cada_opc)
          {
              $this->NM_cmp_hidden[$NM_cada_field] = $NM_cada_opc;
          }
      }
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_grid_agenda_nueva']['php_cmp_sel']) && !empty($_SESSION['sc_session'][$this->Ini->sc_page]['gs_grid_agenda_nueva']['php_cmp_sel']))
      {
          foreach ($_SESSION['sc_session'][$this->Ini->sc_page]['gs_grid_agenda_nueva']['php_cmp_sel'] as $NM_cada_field => $NM_cada_opc)
          {
              $this->NM_cmp_hidden[$NM_cada_field] = $NM_cada_opc;
          }
      }
      foreach ($_SESSION['sc_session'][$this->Ini->sc_page]['gs_grid_agenda_nueva']['field_order'] as $Cada_cmp)
      {
          if (!isset($this->NM_cmp_hidden[$Cada_cmp]) || $this->NM_cmp_hidden[$Cada_cmp] != "off")
          {
              $this->Xls_tot_col++;
          }
      }
      $this->sc_where_orig   = $_SESSION['sc_session'][$this->Ini->sc_page]['gs_grid_agenda_nueva']['where_orig'];
      $this->sc_where_atual  = $_SESSION['sc_session'][$this->Ini->sc_page]['gs_grid_agenda_nueva']['where_pesq'];
      $this->sc_where_filtro = $_SESSION['sc_session'][$this->Ini->sc_page]['gs_grid_agenda_nueva']['where_pesq_filtro'];
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_grid_agenda_nueva']['campos_busca']) && !empty($_SESSION['sc_session'][$this->Ini->sc_page]['gs_grid_agenda_nueva']['campos_busca']))
      { 
          $Busca_temp = $_SESSION['sc_session'][$this->Ini->sc_page]['gs_grid_agenda_nueva']['campos_busca'];
          if ($_SESSION['scriptcase']['charset'] != "UTF-8")
          {
              $Busca_temp = NM_conv_charset($Busca_temp, $_SESSION['scriptcase']['charset'], "UTF-8");
          }
      } 
      $this->nm_where_dinamico = "";
      $_SESSION['scriptcase']['gs_grid_agenda_nueva']['contr_erro'] = 'on';
if (!isset($_SESSION['age_especialista'])) {$_SESSION['age_especialista'] = "";}
if (!isset($this->sc_temp_age_especialista)) {$this->sc_temp_age_especialista = (isset($_SESSION['age_especialista'])) ? $_SESSION['age_especialista'] : "";}
  ?>
<html lang="en">
	<head>
		<meta charset="utf-8">
		<meta name="viewport" content="width=device-width, initial-scale=1">
		<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
		<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
		<!-- FontAwesome -->
		<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
	</head>

	<style>
		.scGridLabelOddMult:hover {
			border-style: none !important;
		}
		.scGridBorder {
			box-shadow: none !important;
			moz-border-radius: 0px !important;
			-webkit-border-radius: 0px !important;
			border-radius: 0px !important;
			padding: 0px !important;
		}
		.scGridPage{
			margin-top:0px !important;
			margin-bottom:0px !important;
		}

		.scGridFieldEvenFont {
			font-size: 10px !important;
		}

		.scGridFieldOddFont {
			font-size: 10px !important;
		}

		.scGridTabelaTd {
			padding:10px 0px !important;
		}


		.class_nombre {color: red;}

		.forma_estado {
			color: black;
			width: 82px;
			border: none;
			padding: 5px 5px;
			text-align: center;
			text-decoration: none;
			display: inline-block;
			font-size: 10px;
			margin: 2px 2px;
			border-radius:10px;
			cursor:pointer;
		}

		.estado1 {background-color:#ffff33;} 
		.estado2 {background-color: #3399ff;} 
		.estado3 {background-color: #00FFFF;} 
		.estado4 {background-color: #66cc66;} 
		.estado5 {background-color: #999999;} 
	</style>

	<script>
		console.log("Aplicación SC: <?php echo $_SERVER['SCRIPT_NAME'] ?>");

		$(document).ready(function(){
			if($("#bc").attr("show_bc")=="--"){
				$("#bc").hide();
			}

		});

		window.ajustarAlturaIframe = function(nombre_app) {
			var nombre_frame = "frame_" + nombre_app;
			var nombre_selector = "#modal_" + nombre_app + " .modal-dialog";
			var iframe = document.getElementById(nombre_frame);

			if (!iframe) {
				console.error("Iframe not found.");
				return;
			}

			function ajustarAltura() {
				var iframeDoc = iframe.contentDocument || iframe.contentWindow.document;
				if (iframeDoc) {
					var altura = iframeDoc.body.scrollHeight;
					iframe.style.height = altura + "px";

					var modalDialog = document.querySelector(nombre_selector);
					if (modalDialog) {
						modalDialog.style.height = (altura + 50) + "px";
						console.log("Iframe height adjusted: " + altura);
					} else {
						console.error("No modal dialog found.");
					}
				}
			}

			ajustarAltura();

		};


	</script>
	<?php

	$arr_vars = array();
$arr_argumento = array();
$arr_enlace = array();
$tipo_modal = "modal fade";
$titulo_modal = "Reporte de Audiometria";
$app_name = "gs_control_anexo_audiometria";
$modal_size = "-xl";
$height = 500;
$globales = "var_consulta;var_control";
$arr_vars = explode(";",$globales);
$num_vars = count($arr_vars);

for($t=0;$t<$num_vars;$t++)
{
	$arr_argumento[$t] = "para".$t;
	$arr_enlace[$t] = "'&".$arr_vars[$t]."=' + ".$arr_argumento[$t];
}
$arr_argumento[$t+1] = "linea";
$arr_enlace[$t+1] = "'&var_linea"."=' + ".$arr_argumento[$t+1];

$str_argumento = implode(",",$arr_argumento);
$str_enlace = implode(" + ",$arr_enlace);
$str_test = substr($str_enlace,1); 

$modal_audio = $this->BOOTSTRAP_MODAL($tipo_modal,$titulo_modal,$app_name,$modal_size,$height,$globales);
	?>
	<?php echo $modal_audio;?>

	<script>
		function modal_audiometria(<?php echo $str_argumento; ?>){
			var name_iframe = '<?php echo "frame_".$app_name; ?>';
			var iframe = document.getElementById(name_iframe);
			iframe.src = '../<?php echo $app_name;?>?<?php echo $str_test;?>;	
			$('#modal_<?php echo $app_name;?>').modal('show');
		}

		document.addEventListener("DOMContentLoaded", function() {
			var nombre_aplicacion = "<?php echo htmlspecialchars($app_name, ENT_QUOTES, 'UTF-8'); ?>";
			var nombre_modal = "modal_" + nombre_aplicacion;
			var modal = document.getElementById(nombre_modal);
			if (modal) {
				modal.addEventListener("shown.bs.modal", function () {
					ajustarAlturaIframe(nombre_aplicacion);
				});
			}
		});		
	</script>
	<?php

$arr_vars = array();
$arr_argumento = array();
$arr_enlace = array();
$tipo_modal = "modal fade";//modal 
$titulo_modal = "Reporte de Optometría";//Titulo a desplegar en el encabezado del modal
$app_name = "gs_control_anexo_optometria";//Nombre de la aplicación que se desplegará en el modal
$modal_size = "-xl";//Tamaño del modal -sm - md- xl
$height = 500;//Altura del modal
$globales = "var_consulta;var_control";//variables que se van a pasar a la aplicación que se despliega en el modal
$arr_vars = explode(";",$globales);
$num_vars = count($arr_vars);

for($t=0;$t<$num_vars;$t++)
{
	$arr_argumento[$t] = "para".$t;
	$arr_enlace[$t] = "'&".$arr_vars[$t]."=' + ".$arr_argumento[$t];
}
$arr_argumento[$t+1] = "linea";
$arr_enlace[$t+1] = "'&var_linea"."=' + ".$arr_argumento[$t+1];

$str_argumento = implode(",",$arr_argumento);
$str_enlace = implode(" + ",$arr_enlace);
$str_test = substr($str_enlace,1); //"&glo_id_agenda=' + para0 + '&var_linea=' + linea";

$modal_opto = $this->BOOTSTRAP_MODAL($tipo_modal,$titulo_modal,$app_name,$modal_size,$height,$globales);
	?>
	<?php echo $modal_opto;?>

	<script>
		function modal_optometria(<?php echo $str_argumento; ?>){
			var name_iframe = '<?php echo "frame_".$app_name; ?>';
			var iframe = document.getElementById(name_iframe);
			iframe.src = '../<?php echo $app_name;?>?<?php echo $str_test;?>;	
			$('#modal_<?php echo $app_name;?>').modal('show');
		}

		document.addEventListener("DOMContentLoaded", function() {
			var nombre_aplicacion = "<?php echo htmlspecialchars($app_name, ENT_QUOTES, 'UTF-8'); ?>";
			var nombre_modal = "modal_" + nombre_aplicacion;
			var modal = document.getElementById(nombre_modal);
			if (modal) {
				modal.addEventListener("shown.bs.modal", function () {
					ajustarAlturaIframe(nombre_aplicacion);
				});
			}
		});		
	</script>
	<?php

$arr_vars = array();
$arr_argumento = array();
$arr_enlace = array();
$tipo_modal = "modal fade";//modal 
$titulo_modal = "Reporte de Espirometría";//Titulo a desplegar en el encabezado del modal
$app_name = "gs_control_anexo_espirometria";//Nombre de la aplicación que se desplegará en el modal
$modal_size = "-xl";//Tamaño del modal -sm - md- xl
$height = 500;//Altura del modal
$globales = "var_consulta;var_control";//variables que se van a pasar a la aplicación que se despliega en el modal
$arr_vars = explode(";",$globales);
$num_vars = count($arr_vars);

for($t=0;$t<$num_vars;$t++)
{
	$arr_argumento[$t] = "para".$t;
	$arr_enlace[$t] = "'&".$arr_vars[$t]."=' + ".$arr_argumento[$t];
}
$arr_argumento[$t+1] = "linea";
$arr_enlace[$t+1] = "'&var_linea"."=' + ".$arr_argumento[$t+1];

$str_argumento = implode(",",$arr_argumento);
$str_enlace = implode(" + ",$arr_enlace);
$str_test = substr($str_enlace,1); //"&glo_id_agenda=' + para0 + '&var_linea=' + linea";

$modal_espiro = $this->BOOTSTRAP_MODAL($tipo_modal,$titulo_modal,$app_name,$modal_size,$height,$globales);
	?>
	<?php echo $modal_espiro;?>

	<script>
		function modal_espirometria(<?php echo $str_argumento; ?>){
			var name_iframe = '<?php echo "frame_".$app_name; ?>';
			var iframe = document.getElementById(name_iframe);
			iframe.src = '../<?php echo $app_name;?>?<?php echo $str_test;?>;	
			$('#modal_<?php echo $app_name;?>').modal('show');
		}

		document.addEventListener("DOMContentLoaded", function() {
			var nombre_aplicacion = "<?php echo htmlspecialchars($app_name, ENT_QUOTES, 'UTF-8'); ?>";
			var nombre_modal = "modal_" + nombre_aplicacion;
			var modal = document.getElementById(nombre_modal);
			if (modal) {
				modal.addEventListener("shown.bs.modal", function () {
					ajustarAlturaIframe(nombre_aplicacion);
				});
			}
		});		
	</script>
	<?php


$arr_vars = array();
$arr_argumento = array();
$arr_enlace = array();
$tipo_modal = "modal fade";
$titulo_modal = "Información de la Consulta";
$app_name = "gs_form_consulta_info";
$modal_size = "-lg";
$height = 436;
$globales = "var_paciente;glo_cita";
$arr_vars = explode(";",$globales);
$num_vars = count($arr_vars);

for($t=0;$t<$num_vars;$t++)
{
	$arr_argumento[$t] = "para".$t;
	$arr_enlace[$t] = "'&".$arr_vars[$t]."=' + ".$arr_argumento[$t];
}
$arr_argumento[$t+1] = "linea";
$arr_enlace[$t+1] = "'&var_linea"."=' + ".$arr_argumento[$t+1];

$str_argumento = implode(",",$arr_argumento);
$str_enlace = implode(" + ",$arr_enlace);
$str_test = substr($str_enlace,1); 

$modal_info = $this->BOOTSTRAP_MODAL($tipo_modal,$titulo_modal,$app_name,$modal_size,$height,$globales);

	?>
	<?php echo $modal_info;?>

	<script>
		function modificar_info(<?php echo $str_argumento; ?>){
			var name_iframe = '<?php echo "frame_".$app_name; ?>';
			var iframe = document.getElementById(name_iframe);
			iframe.src = '../<?php echo $app_name;?>?<?php echo $str_test;?>;	
			$('#modal_<?php echo $app_name;?>').modal('show');
		}

	</script>		
	<?php


$arr_vars = array();
$arr_argumento = array();
$arr_enlace = array();
$tipo_modal = "modal fade";//modal 
$titulo_modal = "Actualizar Paciente";//Titulo a desplegar en el encabezado del modal
$app_name = "gs_form_pacientes_in";//Nombre de la aplicación que se desplegará en el modal
$modal_size = "-xl";//Tamaño del modal -sm - md- xl
$height = 600;//Altura del modal
$globales = "var_paciente";//variables que se van a pasar a la aplicación que se despliega en el modal
$arr_vars = explode(";",$globales);
$num_vars = count($arr_vars);

for($t=0;$t<$num_vars;$t++)
{
	$arr_argumento[$t] = "para".$t;
	$arr_enlace[$t] = "'&".$arr_vars[$t]."=' + ".$arr_argumento[$t];
}
$arr_argumento[$t+1] = "linea";
$arr_enlace[$t+1] = "'&var_linea"."=' + ".$arr_argumento[$t+1];

$str_argumento = implode(",",$arr_argumento);
$str_enlace = implode(" + ",$arr_enlace);
$str_test = substr($str_enlace,1); //"&glo_id_agenda=' + para0 + '&var_linea=' + linea";

$modal_paciente = $this->BOOTSTRAP_MODAL($tipo_modal,$titulo_modal,$app_name,$modal_size,$height,$globales);

	?>
	<?php echo $modal_paciente;?>

	<script>
		function modificar_nombre(<?php echo $str_argumento; ?>){
			var name_iframe = '<?php echo "frame_".$app_name; ?>';
			var iframe = document.getElementById(name_iframe);
			iframe.src = '../<?php echo $app_name;?>?<?php echo $str_test;?>;	
			$('#modal_<?php echo $app_name;?>').modal('show');
		}
		document.addEventListener("DOMContentLoaded", function() {
			var nombre_aplicacion = "<?php echo htmlspecialchars($app_name, ENT_QUOTES, 'UTF-8'); ?>";
			var nombre_modal = "modal_" + nombre_aplicacion;
			var modal = document.getElementById(nombre_modal);
			if (modal) {
				modal.addEventListener("shown.bs.modal", function () {
					ajustarAlturaIframe(nombre_aplicacion);
				});
			}
		});
	</script>
	<?php

$arr_vars = array();
$arr_argumento = array();
$arr_enlace = array();
$tipo_modal = "modal fade";//modal 
$titulo_modal = "Historia Clínica";//Titulo a desplegar en el encabezado del modal
$app_name = "gs_control_historia_agenda";//Nombre de la aplicación que se desplegará en el modal
$modal_size = "-xl";//Tamaño del modal -sm - md- xl
$height = 800;//Altura del modal
$globales = "var_paciente;var_especialista;var_consulta;var_control";//variables que se van a pasar a la aplicación que se despliega en el modal
$arr_vars = explode(";",$globales);
$num_vars = count($arr_vars);

for($t=0;$t<$num_vars;$t++)
{
	$arr_argumento[$t] = "para".$t;
	$arr_enlace[$t] = "'&".$arr_vars[$t]."=' + ".$arr_argumento[$t];
}
$arr_argumento[$t+1] = "linea";
$arr_enlace[$t+1] = "'&var_linea"."=' + ".$arr_argumento[$t+1];

$str_argumento = implode(",",$arr_argumento);
$str_enlace = implode(" + ",$arr_enlace);
$str_test = substr($str_enlace,1); //"&glo_id_agenda=' + para0 + '&var_linea=' + linea";

$modal_hc = $this->BOOTSTRAP_MODAL($tipo_modal,$titulo_modal,$app_name,$modal_size,$height,$globales);
	?>
	<?php echo $modal_hc;?>

	<script>
		function modal_historia(<?php echo $str_argumento; ?>){
			var name_iframe = '<?php echo "frame_".$app_name; ?>';
			var iframe = document.getElementById(name_iframe);
			iframe.src = '../<?php echo $app_name;?>?<?php echo $str_test;?>;	
			$('#modal_<?php echo $app_name;?>').modal('show');
		}

		document.addEventListener("DOMContentLoaded", function() {
			var nombre_aplicacion = "<?php echo htmlspecialchars($app_name, ENT_QUOTES, 'UTF-8'); ?>";
			var nombre_modal = "modal_" + nombre_aplicacion;
			var modal = document.getElementById(nombre_modal);
			if (modal) {
				modal.addEventListener("shown.bs.modal", function () {
					ajustarAlturaIframe(nombre_aplicacion);
				});
			}
		});		
	</script>
	<?php

$arr_vars = array();
$arr_argumento = array();
$arr_enlace = array();
$tipo_modal = "modal fade";
$titulo_modal = "Órdenes Médicas";
$app_name = "gs_control_ordenes_agenda";
$modal_size = "-md";
$height = 270;
$globales = "var_paciente;var_consulta;var_control";
$arr_vars = explode(";",$globales);
$num_vars = count($arr_vars);

for($t=0;$t<$num_vars;$t++)
{
	$arr_argumento[$t] = "para".$t;
	$arr_enlace[$t] = "'&".$arr_vars[$t]."=' + ".$arr_argumento[$t];
}
$arr_argumento[$t+1] = "linea";
$arr_enlace[$t+1] = "'&var_linea"."=' + ".$arr_argumento[$t+1];

$str_argumento = implode(",",$arr_argumento);
$str_enlace = implode(" + ",$arr_enlace);
$str_test = substr($str_enlace,1); 

$modal_rx = $this->BOOTSTRAP_MODAL($tipo_modal,$titulo_modal,$app_name,$modal_size,$height,$globales);
	?>
	<?php echo $modal_rx;?>

	<script>
		function modal_ordenes(<?php echo $str_argumento; ?>){
			var name_iframe = '<?php echo "frame_".$app_name; ?>';
			var iframe = document.getElementById(name_iframe);
			iframe.src = '../<?php echo $app_name;?>?<?php echo $str_test;?>;	
			$('#modal_<?php echo $app_name;?>').modal('show');
		}

		document.addEventListener("DOMContentLoaded", function() {
			var nombre_aplicacion = "<?php echo htmlspecialchars($app_name, ENT_QUOTES, 'UTF-8'); ?>";
			var nombre_modal = "modal_" + nombre_aplicacion;
			var modal = document.getElementById(nombre_modal);
			if (modal) {
				modal.addEventListener("shown.bs.modal", function () {
					ajustarAlturaIframe(nombre_aplicacion);
				});
			}
		});		
	</script>
	<?php

$arr_vars = array();
$arr_argumento = array();
$arr_enlace = array();
$tipo_modal = "modal fade";//modal 
$titulo_modal = "Certificados";//Titulo a desplegar en el encabezado del modal
$app_name = "gs_grid_certificados_agenda";//Nombre de la aplicación que se desplegará en el modal
$modal_size = "-md";//Tamaño del modal -sm - md- xl
$height = 110;//Altura del modal
$globales = "var_consulta_cert;var_control_cert";//variables que se van a pasar a la aplicación que se despliega en el modal
$arr_vars = explode(";",$globales);
$num_vars = count($arr_vars);

for($t=0;$t<$num_vars;$t++)
{
	$arr_argumento[$t] = "para".$t;
	$arr_enlace[$t] = "'&".$arr_vars[$t]."=' + ".$arr_argumento[$t];
}
$arr_argumento[$t+1] = "linea";
$arr_enlace[$t+1] = "'&var_linea"."=' + ".$arr_argumento[$t+1];

$str_argumento = implode(",",$arr_argumento);
$str_enlace = implode(" + ",$arr_enlace);
$str_test = substr($str_enlace,1); //"&glo_id_agenda=' + para0 + '&var_linea=' + linea";

$modal_cert = $this->BOOTSTRAP_MODAL($tipo_modal,$titulo_modal,$app_name,$modal_size,$height,$globales);
	?>
	<?php echo $modal_cert;?>

	<script>
		function modal_certificados(<?php echo $str_argumento; ?>){
			var name_iframe = '<?php echo "frame_".$app_name; ?>';
			var iframe = document.getElementById(name_iframe);
			iframe.src = '../<?php echo $app_name;?>?<?php echo $str_test;?>;	
			$('#modal_<?php echo $app_name;?>').modal('show');
		}

		document.addEventListener("DOMContentLoaded", function() {
			var nombre_aplicacion = "<?php echo htmlspecialchars($app_name, ENT_QUOTES, 'UTF-8'); ?>";
			var nombre_modal = "modal_" + nombre_aplicacion;
			var modal = document.getElementById(nombre_modal);
			if (modal) {
				modal.addEventListener("shown.bs.modal", function () {
					ajustarAlturaIframe(nombre_aplicacion);
				});
			}
		});
	</script>
	<?php



$arr_vars = array();
$arr_argumento = array();
$arr_enlace = array();
$tipo_modal = "modal fade";//modal 
$titulo_modal = "Editar Paciente";//Titulo a desplegar en el encabezado del modal
$app_name = "gs_form_pacientes_corto";//Nombre de la aplicación que se desplegará en el modal
$modal_size = "-lg";//Tamaño del modal -sm - md- xl
$height = 470;//Altura del modal
$globales = "";//variables que se van a pasar a la aplicación que se despliega en el modal

$modal_pac_nuevo = $this->BOOTSTRAP_MODAL($tipo_modal,$titulo_modal,$app_name,$modal_size,$height,$globales);
	?>
	<?php echo $modal_pac_nuevo;?>

	<script>
		function modal_pac_nuevo(){
			var name_iframe = '<?php echo "frame_".$app_name; ?>';
			var iframe = document.getElementById(name_iframe);
			iframe.src = '../<?php echo $app_name;?>';	
			$('#modal_<?php echo $app_name;?>').modal('show');
		}

		document.addEventListener("DOMContentLoaded", function() {
			var nombre_aplicacion = "<?php echo htmlspecialchars($app_name, ENT_QUOTES, 'UTF-8'); ?>";
			var nombre_modal = "modal_" + nombre_aplicacion;
			var modal = document.getElementById(nombre_modal);
			if (modal) {
				modal.addEventListener("shown.bs.modal", function () {
					ajustarAlturaIframe(nombre_aplicacion);
				});
			}
		});
	</script>
	<?php




$arr_vars = array();
$arr_argumento = array();
$arr_enlace = array();
$tipo_modal = "modal fade";//modal 
$titulo_modal = "Consentimiento Informado";//Titulo a desplegar en el encabezado del modal
$app_name = "gs_form_agenda_firma";//Nombre de la aplicación que se desplegará en el modal
$modal_size = "-lg";//Tamaño del modal -sm - md- xl
$height = 900;//Altura del modal
$globales = "glo_id_agenda;glo_id_pac;glo_especialidad";//variables que se van a pasar a la aplicación que se despliega en el modal
$arr_vars = explode(";",$globales);
$num_vars = count($arr_vars);

for($t=0;$t<$num_vars;$t++)
{
	$arr_argumento[$t] = "para".$t;
	$arr_enlace[$t] = "'&".$arr_vars[$t]."=' + ".$arr_argumento[$t];
}
$arr_argumento[$t+1] = "linea";
$arr_enlace[$t+1] = "'&var_linea"."=' + ".$arr_argumento[$t+1];

$str_argumento = implode(",",$arr_argumento);
$str_enlace = implode(" + ",$arr_enlace);
$str_test = substr($str_enlace,1); //"&glo_id_agenda=' + para0 + '&var_linea=' + linea";

$modal_consentimiento = $this->BOOTSTRAP_MODAL($tipo_modal,$titulo_modal,$app_name,$modal_size,$height,$globales);

	?>
	<?php echo $modal_consentimiento;?>

	<script>
		function modificar_consentimiento(<?php echo $str_argumento; ?>){
			var name_iframe = '<?php echo "frame_".$app_name; ?>';
			var iframe = document.getElementById(name_iframe);
			iframe.src = '../<?php echo $app_name;?>?<?php echo $str_test;?>;	
			$('#modal_<?php echo $app_name;?>').modal('show');
		}

		document.addEventListener("DOMContentLoaded", function() {
			var nombre_aplicacion = "<?php echo htmlspecialchars($app_name, ENT_QUOTES, 'UTF-8'); ?>";
			var nombre_modal = "modal_" + nombre_aplicacion;
			var modal = document.getElementById(nombre_modal);
			if (modal) {
				modal.addEventListener("shown.bs.modal", function () {
					ajustarAlturaIframe(nombre_aplicacion);
				});
			}
		});
	</script>
	<?php

$arr_vars = array();
$arr_argumento = array();
$arr_enlace = array();
$tipo_modal = "modal fade";
$titulo_modal = "Nueva Cita";
$app_name = "gs_form_agenda_new_ins";
$modal_size = "-lg";
$height = 480;
$globales = "glo_id_pac,glo_especialidad";

$modal_cita_ins = $this->BOOTSTRAP_MODAL($tipo_modal,$titulo_modal,$app_name,$modal_size,$height,$globales);
	?>
	<?php echo $modal_cita_ins;?>

	<script>
		function modificar_cita_ins(){
			var name_iframe = '<?php echo "frame_".$app_name; ?>';
			var iframe = document.getElementById(name_iframe);
			iframe.src = '../<?php echo $app_name;?>';	
			$('#modal_<?php echo $app_name;?>').modal('show');
		}

		document.addEventListener("DOMContentLoaded", function() {
			var nombre_aplicacion = "<?php echo htmlspecialchars($app_name, ENT_QUOTES, 'UTF-8'); ?>";
			var nombre_modal = "modal_" + nombre_aplicacion;
			var modal = document.getElementById(nombre_modal);
			if (modal) {
				modal.addEventListener("shown.bs.modal", function () {
					ajustarAlturaIframe(nombre_aplicacion);
				});
			}
		});
	</script>
	<?php

$arr_vars = array();
$arr_argumento = array();
$arr_enlace = array();
$tipo_modal = "modal fade";
$titulo_modal = "Nueva Cita";
$app_name = "gs_form_agenda_new_time";
$modal_size = "-lg";
$height = 480;
$globales = "var_start_time";
$arr_vars = explode(";",$globales);
$num_vars = count($arr_vars);

for($t=0;$t<$num_vars;$t++)
{
	$arr_argumento[$t] = "para".$t;
	$arr_enlace[$t] = "'&".$arr_vars[$t]."=' + ".$arr_argumento[$t];
}
$arr_argumento[$t+1] = "linea";
$arr_enlace[$t+1] = "'&var_linea"."=' + ".$arr_argumento[$t+1];

$str_argumento = implode(",",$arr_argumento);
$str_enlace = implode(" + ",$arr_enlace);
$str_test = substr($str_enlace,1); 

$modal_agenda_nueva_time = $this->BOOTSTRAP_MODAL($tipo_modal,$titulo_modal,$app_name,$modal_size,$height,$globales);

	?>
	<?php echo $modal_agenda_nueva_time;?>

	<script>
		function modificar_cita_time(<?php echo $str_argumento; ?>){
			var name_iframe = '<?php echo "frame_".$app_name; ?>';
			var iframe = document.getElementById(name_iframe);
			iframe.src = '../<?php echo $app_name;?>?<?php echo $str_test;?>;	
			$('#modal_<?php echo $app_name;?>').modal('show');
		}

		document.addEventListener("DOMContentLoaded", function() {
			var nombre_aplicacion = "<?php echo htmlspecialchars($app_name, ENT_QUOTES, 'UTF-8'); ?>";
			var nombre_modal = "modal_" + nombre_aplicacion;
			var modal = document.getElementById(nombre_modal);
			if (modal) {
				modal.addEventListener("shown.bs.modal", function () {
					ajustarAlturaIframe(nombre_aplicacion);
				});
			}
		});
	</script>
	<?php

$arr_vars = array();
$arr_argumento = array();
$arr_enlace = array();

$tipo_modal = "modal fade";//modal 
$titulo_modal = "Nueva Cita";//Titulo a desplegar en el encabezado del modal
$app_name = "gs_form_agenda_new";//Nombre de la aplicación que se desplegará en el modal
$modal_size = "-lg";//Tamaño del modal -sm - md- xl
$height = 480;//Altura del modal
$globales = "var_agenda_id";//variables que se van a pasar a la aplicación que se despliega en el modal
$arr_vars = explode(";",$globales);
$num_vars = count($arr_vars);

for($t=0;$t<$num_vars;$t++)
{
	$arr_argumento[$t] = "para".$t;
	$arr_enlace[$t] = "'&".$arr_vars[$t]."=' + ".$arr_argumento[$t];
}
$arr_argumento[$t+1] = "linea";
$arr_enlace[$t+1] = "'&var_linea"."=' + ".$arr_argumento[$t+1];

$str_argumento = implode(",",$arr_argumento);
$str_enlace = implode(" + ",$arr_enlace);
$str_test = substr($str_enlace,1); //"&glo_id_agenda=' + para0 + '&var_linea=' + linea";

$modal_agenda_update = $this->BOOTSTRAP_MODAL($tipo_modal,$titulo_modal,$app_name,$modal_size,$height,$globales);

	?>
	<?php echo $modal_agenda_update;?>

	<script>
		function modificar_cita(<?php echo $str_argumento; ?>){
			var name_iframe = '<?php echo "frame_".$app_name; ?>';
			var iframe = document.getElementById(name_iframe);
			iframe.src = '../<?php echo $app_name;?>?<?php echo $str_test;?>;	
			$('#modal_<?php echo $app_name;?>').modal('show');
		}

		document.addEventListener("DOMContentLoaded", function() {
			var nombre_aplicacion = "<?php echo htmlspecialchars($app_name, ENT_QUOTES, 'UTF-8'); ?>";
			var nombre_modal = "modal_" + nombre_aplicacion;
			var modal = document.getElementById(nombre_modal);
			if (modal) {
				modal.addEventListener("shown.bs.modal", function () {
					ajustarAlturaIframe(nombre_aplicacion);
				});
			}
		});
	</script>
	<?php


$arr_vars = array();
$arr_argumento = array();
$arr_enlace = array();

$tipo_modal = "modal fade";//modal 
$titulo_modal = "Hora de Llegada";//Titulo a desplegar en el encabezado del modal
$app_name = "gs_control_hora_llegada";//Nombre de la aplicación que se desplegará en el modal
$modal_size = "-sm";//Tamaño del modal -sm - md- xl
$height = 120;//Altura del modal
$globales = "glo_id_agenda";//variables que se van a pasar a la aplicación que se despliega en el modal
$arr_vars = explode(";",$globales);
$num_vars = count($arr_vars);

for($t=0;$t<$num_vars;$t++)
{
	$arr_argumento[$t] = "para".$t;
	$arr_enlace[$t] = "'&".$arr_vars[$t]."=' + ".$arr_argumento[$t];
}
$arr_argumento[$t+1] = "linea";
$arr_enlace[$t+1] = "'&var_linea"."=' + ".$arr_argumento[$t+1];

$str_argumento = implode(",",$arr_argumento);
$str_enlace = implode(" + ",$arr_enlace);
$str_test = substr($str_enlace,1); //"&glo_id_agenda=' + para0 + '&var_linea=' + linea";

$modal_hora_llegada = $this->BOOTSTRAP_MODAL($tipo_modal,$titulo_modal,$app_name,$modal_size,$height,$globales);

	?>
	<?php echo $modal_hora_llegada;?>

	<script>
		function modificar_hora(<?php echo $str_argumento; ?>){
			var name_iframe = '<?php echo "frame_".$app_name; ?>';
			var iframe = document.getElementById(name_iframe);
			iframe.src = '../<?php echo $app_name;?>?<?php echo $str_test;?>;	
			$('#modal_<?php echo $app_name;?>').modal('show');
		}

		document.addEventListener("DOMContentLoaded", function() {
			var nombre_aplicacion = "<?php echo htmlspecialchars($app_name, ENT_QUOTES, 'UTF-8'); ?>";
			var nombre_modal = "modal_" + nombre_aplicacion;
			var modal = document.getElementById(nombre_modal);
			if (modal) {
				modal.addEventListener("shown.bs.modal", function () {
					ajustarAlturaIframe(nombre_aplicacion);
				});
			}
		});
	</script>
	<?php

$arr_vars = array();
$arr_argumento = array();
$arr_enlace = array();

$tipo_modal = "modal fade";
$titulo_modal = "Enviar e-mail";
$app_name = "gs_control_enviamail";
$modal_size = "-md";
$height = 370;
$globales = "glo_id;glo_pac_agenda;glo_start_date;glo_start_time;glo_id_medico";
$arr_vars = explode(";",$globales);
$num_vars = count($arr_vars);

for($t=0;$t<$num_vars;$t++)
{
	$arr_argumento[$t] = "para".$t;
	$arr_enlace[$t] = "'&".$arr_vars[$t]."=' + ".$arr_argumento[$t];
}
$arr_argumento[$t+1] = "linea";
$arr_enlace[$t+1] = "'&var_linea"."=' + ".$arr_argumento[$t+1];

$str_argumento = implode(",",$arr_argumento);
$str_enlace = implode(" + ",$arr_enlace);
$str_test = substr($str_enlace,1); 

$modal_enviamail = $this->BOOTSTRAP_MODAL($tipo_modal,$titulo_modal,$app_name,$modal_size,$height,$globales);

	?>
	<?php echo $modal_enviamail;?>

	<script>
		function modificar_mail(<?php echo $str_argumento; ?>){
			var name_iframe = '<?php echo "frame_".$app_name; ?>';
			var iframe = document.getElementById(name_iframe);
			iframe.src = '../<?php echo $app_name;?>?<?php echo $str_test;?>;	
			$('#modal_<?php echo $app_name;?>').modal('show');
		}

		document.addEventListener("DOMContentLoaded", function() {
			var nombre_aplicacion = "<?php echo htmlspecialchars($app_name, ENT_QUOTES, 'UTF-8'); ?>";
			var nombre_modal = "modal_" + nombre_aplicacion;
			var modal = document.getElementById(nombre_modal);
			if (modal) {
				modal.addEventListener("shown.bs.modal", function () {
					ajustarAlturaIframe(nombre_aplicacion);
				});
			}
		});
	</script>
	<?php

$arr_vars = array();
$arr_argumento = array();
$arr_enlace = array();

$tipo_modal = "modal fade";//modal 
$titulo_modal = "Estado de la Cita";//Titulo a desplegar en el encabezado del modal
$app_name = "gs_control_agenda_estado";//Nombre de la aplicación que se desplegará en el modal
$modal_size = "-sm";//Tamaño del modal -sm - md- xl
$height = 156;//Altura del modalhttp://cc220f3f6cbb.sn.mynetname.net:8090/scriptcase/devel/iface/main.php?rand=305148ac7020c33e#
$globales = "glo_id_agenda";//variables que se van a pasar a la aplicación que se despliega en el modal
$arr_vars = explode(";",$globales);
$num_vars = count($arr_vars);

for($t=0;$t<$num_vars;$t++)
{
	$arr_argumento[$t] = "para".$t;
	$arr_enlace[$t] = "'&".$arr_vars[$t]."=' + ".$arr_argumento[$t];
}
$arr_argumento[$t+1] = "linea";
$arr_enlace[$t+1] = "'&var_linea"."=' + ".$arr_argumento[$t+1];

$str_argumento = implode(",",$arr_argumento);
$str_enlace = implode(" + ",$arr_enlace);
$str_test = substr($str_enlace,1); //"&glo_id_agenda=' + para0 + '&var_linea=' + linea";

$modal_estadocita = $this->BOOTSTRAP_MODAL($tipo_modal,$titulo_modal,$app_name,$modal_size,$height,$globales);

	?>
	<?php echo $modal_estadocita;?>

	<script>
		function modificar_estado(<?php echo $str_argumento; ?>){
			var name_iframe = '<?php echo "frame_".$app_name; ?>';
			var iframe = document.getElementById(name_iframe);
			iframe.src = '../<?php echo $app_name;?>?<?php echo $str_test;?>;	
			$('#modal_<?php echo $app_name;?>').modal('show');
		}

		document.addEventListener("DOMContentLoaded", function() {
			var nombre_aplicacion = "<?php echo htmlspecialchars($app_name, ENT_QUOTES, 'UTF-8'); ?>";
			var nombre_modal = "modal_" + nombre_aplicacion;
			var modal = document.getElementById(nombre_modal);
			if (modal) {
				modal.addEventListener("shown.bs.modal", function () {
					ajustarAlturaIframe(nombre_aplicacion);
				});
			}
		});
	</script>
	<?php

if(!isset($this->sc_temp_age_especialista) or $this->sc_temp_age_especialista == "Todos")
{
	$this->MENSAJE_ESPECIALISTA($this->sc_temp_age_especialista);
}


if (isset($this->sc_temp_age_especialista)) {$_SESSION['age_especialista'] = $this->sc_temp_age_especialista;}
$_SESSION['scriptcase']['gs_grid_agenda_nueva']['contr_erro'] = 'off'; 
      if  (!empty($this->nm_where_dinamico)) 
      {   
          $_SESSION['sc_session'][$this->Ini->sc_page]['gs_grid_agenda_nueva']['where_pesq'] .= $this->nm_where_dinamico;
      }   
      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_grid_agenda_nueva']['xls_name']))
      {
          $Pos = strrpos($_SESSION['sc_session'][$this->Ini->sc_page]['gs_grid_agenda_nueva']['xls_name'], ".");
          if ($Pos === false) {
              $_SESSION['sc_session'][$this->Ini->sc_page]['gs_grid_agenda_nueva']['xls_name'] .= $this->Xls_tp;
          }
          $this->Arquivo = $_SESSION['sc_session'][$this->Ini->sc_page]['gs_grid_agenda_nueva']['xls_name'];
          $this->Arq_zip = $_SESSION['sc_session'][$this->Ini->sc_page]['gs_grid_agenda_nueva']['xls_name'];
          $this->Tit_doc = $_SESSION['sc_session'][$this->Ini->sc_page]['gs_grid_agenda_nueva']['xls_name'];
          $Pos = strrpos($_SESSION['sc_session'][$this->Ini->sc_page]['gs_grid_agenda_nueva']['xls_name'], ".");
          if ($Pos !== false) {
              $this->Arq_zip = substr($_SESSION['sc_session'][$this->Ini->sc_page]['gs_grid_agenda_nueva']['xls_name'], 0, $Pos);
          }
          $this->Arq_zip .= ".zip";
          $this->Tit_zip  = $this->Arq_zip;
          unset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_grid_agenda_nueva']['xls_name']);
          $this->Xls_f = $this->Ini->root . $this->Ini->path_imag_temp . "/" . $this->Arquivo;
          $this->Zip_f = $this->Ini->root . $this->Ini->path_imag_temp . "/" . $this->Arq_zip;
      }
      $this->arr_export = array('label' => array(), 'lines' => array());
      $this->arr_span   = array();

      if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_grid_agenda_nueva']['embutida_label']) && $_SESSION['sc_session'][$this->Ini->sc_page]['gs_grid_agenda_nueva']['embutida_label'])
      { 
          $this->count_span = 0;
          $this->Xls_row++;
          $this->proc_label();
          $_SESSION['scriptcase']['export_return'] = $this->arr_export;
          return;
      } 
      $this->nm_field_dinamico = array();
      $this->nm_order_dinamico = array();
      $nmgp_select_count = "SELECT count(*) AS countTest from (SELECT  	gs_agenda_list_horas_defecto.hora AS hora_defecto,  	IFNULL(gs_agenda.id, '') AS id,  	IFNULL(gs_agenda.start_date, '') AS start_date,  	IFNULL(gs_agenda.start_time, '') AS start_time,  	IFNULL(gs_agenda.end_date, '') AS end_date,  	IFNULL(gs_agenda.end_time, '') AS end_time,  	IFNULL(gs_agenda.tipo_cita, '') AS tipo_cita,  	IFNULL(gs_agenda.id_medico, '') AS id_medico,  	IFNULL(gs_agenda.id_paciente, '') AS id_paciente,  	IFNULL(gs_agenda.estado_cita, '') AS estado_cita,  	IFNULL(gs_agenda.remitido_por, '') AS remitido_por,  	IFNULL(gs_agenda.tele_medicina, '') AS tele_medicina,  	IFNULL(gs_agenda.id_sala, '') AS id_sala,  	IFNULL(gs_agenda.enlace_meets, '') AS enlace_meets,  	IFNULL(gs_agenda.hora_llegada, '') AS hora_llegada,  	IFNULL(gs_agenda.firma_paciente, '') AS firma_paciente,  	IFNULL(gs_agenda.info_consulta, '') AS info_consulta,  	IFNULL(gs_agenda.mail_reminder, '') AS mail_reminder FROM gs_agenda_list_horas_defecto  LEFT JOIN gs_agenda ON (gs_agenda_list_horas_defecto.hora = TIME(start_time) AND " . $_SESSION['where_clause'] . ")  UNION ALL SELECT  	gs_agenda.start_time AS hora_defecto,  	IFNULL(gs_agenda.id, '') AS id,  	IFNULL(gs_agenda.start_date, '') AS start_date,  	IFNULL(gs_agenda.start_time, '') AS start_time,  	IFNULL(gs_agenda.end_date, '') AS end_date,  	IFNULL(gs_agenda.end_time, '') AS end_time,  	IFNULL(gs_agenda.tipo_cita, '') AS tipo_cita,  	IFNULL(gs_agenda.id_medico, '') AS id_medico,  	IFNULL(gs_agenda.id_paciente, '') AS id_paciente,  	IFNULL(gs_agenda.estado_cita, '') AS estado_cita,  	IFNULL(gs_agenda.remitido_por, '') AS remitido_por,  	IFNULL(gs_agenda.tele_medicina, '') AS tele_medicina,  	IFNULL(gs_agenda.id_sala, '') AS id_sala,  	IFNULL(gs_agenda.enlace_meets, '') AS enlace_meets,  	IFNULL(gs_agenda.hora_llegada, '') AS hora_llegada,  	IFNULL(gs_agenda.firma_paciente, '') AS firma_paciente,  	IFNULL(gs_agenda.info_consulta, '') AS info_consulta,  	IFNULL(gs_agenda.mail_reminder, '') AS mail_reminder FROM gs_agenda 	WHERE     " . $_SESSION['where_clause'] . " AND gs_agenda.start_time NOT IN (SELECT hora FROM gs_agenda_list_horas_defecto WHERE 1) ) nm_sel_esp"; 
      if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_sybase))
      { 
          $nmgp_select = "SELECT start_date, str_replace (convert(char(10),hora_defecto,102), '.', '-') + ' ' + convert(char(8),hora_defecto,20), id, start_time, tipo_cita, id_medico, id_paciente, estado_cita, tele_medicina, hora_llegada, firma_paciente, info_consulta, mail_reminder from (SELECT  	gs_agenda_list_horas_defecto.hora AS hora_defecto,  	IFNULL(gs_agenda.id, '') AS id,  	IFNULL(gs_agenda.start_date, '') AS start_date,  	IFNULL(gs_agenda.start_time, '') AS start_time,  	IFNULL(gs_agenda.end_date, '') AS end_date,  	IFNULL(gs_agenda.end_time, '') AS end_time,  	IFNULL(gs_agenda.tipo_cita, '') AS tipo_cita,  	IFNULL(gs_agenda.id_medico, '') AS id_medico,  	IFNULL(gs_agenda.id_paciente, '') AS id_paciente,  	IFNULL(gs_agenda.estado_cita, '') AS estado_cita,  	IFNULL(gs_agenda.remitido_por, '') AS remitido_por,  	IFNULL(gs_agenda.tele_medicina, '') AS tele_medicina,  	IFNULL(gs_agenda.id_sala, '') AS id_sala,  	IFNULL(gs_agenda.enlace_meets, '') AS enlace_meets,  	IFNULL(gs_agenda.hora_llegada, '') AS hora_llegada,  	IFNULL(gs_agenda.firma_paciente, '') AS firma_paciente,  	IFNULL(gs_agenda.info_consulta, '') AS info_consulta,  	IFNULL(gs_agenda.mail_reminder, '') AS mail_reminder FROM gs_agenda_list_horas_defecto  LEFT JOIN gs_agenda ON (gs_agenda_list_horas_defecto.hora = TIME(start_time) AND " . $_SESSION['where_clause'] . ")  UNION ALL SELECT  	gs_agenda.start_time AS hora_defecto,  	IFNULL(gs_agenda.id, '') AS id,  	IFNULL(gs_agenda.start_date, '') AS start_date,  	IFNULL(gs_agenda.start_time, '') AS start_time,  	IFNULL(gs_agenda.end_date, '') AS end_date,  	IFNULL(gs_agenda.end_time, '') AS end_time,  	IFNULL(gs_agenda.tipo_cita, '') AS tipo_cita,  	IFNULL(gs_agenda.id_medico, '') AS id_medico,  	IFNULL(gs_agenda.id_paciente, '') AS id_paciente,  	IFNULL(gs_agenda.estado_cita, '') AS estado_cita,  	IFNULL(gs_agenda.remitido_por, '') AS remitido_por,  	IFNULL(gs_agenda.tele_medicina, '') AS tele_medicina,  	IFNULL(gs_agenda.id_sala, '') AS id_sala,  	IFNULL(gs_agenda.enlace_meets, '') AS enlace_meets,  	IFNULL(gs_agenda.hora_llegada, '') AS hora_llegada,  	IFNULL(gs_agenda.firma_paciente, '') AS firma_paciente,  	IFNULL(gs_agenda.info_consulta, '') AS info_consulta,  	IFNULL(gs_agenda.mail_reminder, '') AS mail_reminder FROM gs_agenda 	WHERE     " . $_SESSION['where_clause'] . " AND gs_agenda.start_time NOT IN (SELECT hora FROM gs_agenda_list_horas_defecto WHERE 1) ) nm_sel_esp"; 
      } 
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mysql))
      { 
          $nmgp_select = "SELECT start_date, hora_defecto, id, start_time, tipo_cita, id_medico, id_paciente, estado_cita, tele_medicina, hora_llegada, firma_paciente, info_consulta, mail_reminder from (SELECT  	gs_agenda_list_horas_defecto.hora AS hora_defecto,  	IFNULL(gs_agenda.id, '') AS id,  	IFNULL(gs_agenda.start_date, '') AS start_date,  	IFNULL(gs_agenda.start_time, '') AS start_time,  	IFNULL(gs_agenda.end_date, '') AS end_date,  	IFNULL(gs_agenda.end_time, '') AS end_time,  	IFNULL(gs_agenda.tipo_cita, '') AS tipo_cita,  	IFNULL(gs_agenda.id_medico, '') AS id_medico,  	IFNULL(gs_agenda.id_paciente, '') AS id_paciente,  	IFNULL(gs_agenda.estado_cita, '') AS estado_cita,  	IFNULL(gs_agenda.remitido_por, '') AS remitido_por,  	IFNULL(gs_agenda.tele_medicina, '') AS tele_medicina,  	IFNULL(gs_agenda.id_sala, '') AS id_sala,  	IFNULL(gs_agenda.enlace_meets, '') AS enlace_meets,  	IFNULL(gs_agenda.hora_llegada, '') AS hora_llegada,  	IFNULL(gs_agenda.firma_paciente, '') AS firma_paciente,  	IFNULL(gs_agenda.info_consulta, '') AS info_consulta,  	IFNULL(gs_agenda.mail_reminder, '') AS mail_reminder FROM gs_agenda_list_horas_defecto  LEFT JOIN gs_agenda ON (gs_agenda_list_horas_defecto.hora = TIME(start_time) AND " . $_SESSION['where_clause'] . ")  UNION ALL SELECT  	gs_agenda.start_time AS hora_defecto,  	IFNULL(gs_agenda.id, '') AS id,  	IFNULL(gs_agenda.start_date, '') AS start_date,  	IFNULL(gs_agenda.start_time, '') AS start_time,  	IFNULL(gs_agenda.end_date, '') AS end_date,  	IFNULL(gs_agenda.end_time, '') AS end_time,  	IFNULL(gs_agenda.tipo_cita, '') AS tipo_cita,  	IFNULL(gs_agenda.id_medico, '') AS id_medico,  	IFNULL(gs_agenda.id_paciente, '') AS id_paciente,  	IFNULL(gs_agenda.estado_cita, '') AS estado_cita,  	IFNULL(gs_agenda.remitido_por, '') AS remitido_por,  	IFNULL(gs_agenda.tele_medicina, '') AS tele_medicina,  	IFNULL(gs_agenda.id_sala, '') AS id_sala,  	IFNULL(gs_agenda.enlace_meets, '') AS enlace_meets,  	IFNULL(gs_agenda.hora_llegada, '') AS hora_llegada,  	IFNULL(gs_agenda.firma_paciente, '') AS firma_paciente,  	IFNULL(gs_agenda.info_consulta, '') AS info_consulta,  	IFNULL(gs_agenda.mail_reminder, '') AS mail_reminder FROM gs_agenda 	WHERE     " . $_SESSION['where_clause'] . " AND gs_agenda.start_time NOT IN (SELECT hora FROM gs_agenda_list_horas_defecto WHERE 1) ) nm_sel_esp"; 
      } 
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
      { 
          $nmgp_select = "SELECT start_date, convert(char(23),hora_defecto,121), id, start_time, tipo_cita, id_medico, id_paciente, estado_cita, tele_medicina, hora_llegada, firma_paciente, info_consulta, mail_reminder from (SELECT  	gs_agenda_list_horas_defecto.hora AS hora_defecto,  	IFNULL(gs_agenda.id, '') AS id,  	IFNULL(gs_agenda.start_date, '') AS start_date,  	IFNULL(gs_agenda.start_time, '') AS start_time,  	IFNULL(gs_agenda.end_date, '') AS end_date,  	IFNULL(gs_agenda.end_time, '') AS end_time,  	IFNULL(gs_agenda.tipo_cita, '') AS tipo_cita,  	IFNULL(gs_agenda.id_medico, '') AS id_medico,  	IFNULL(gs_agenda.id_paciente, '') AS id_paciente,  	IFNULL(gs_agenda.estado_cita, '') AS estado_cita,  	IFNULL(gs_agenda.remitido_por, '') AS remitido_por,  	IFNULL(gs_agenda.tele_medicina, '') AS tele_medicina,  	IFNULL(gs_agenda.id_sala, '') AS id_sala,  	IFNULL(gs_agenda.enlace_meets, '') AS enlace_meets,  	IFNULL(gs_agenda.hora_llegada, '') AS hora_llegada,  	IFNULL(gs_agenda.firma_paciente, '') AS firma_paciente,  	IFNULL(gs_agenda.info_consulta, '') AS info_consulta,  	IFNULL(gs_agenda.mail_reminder, '') AS mail_reminder FROM gs_agenda_list_horas_defecto  LEFT JOIN gs_agenda ON (gs_agenda_list_horas_defecto.hora = TIME(start_time) AND " . $_SESSION['where_clause'] . ")  UNION ALL SELECT  	gs_agenda.start_time AS hora_defecto,  	IFNULL(gs_agenda.id, '') AS id,  	IFNULL(gs_agenda.start_date, '') AS start_date,  	IFNULL(gs_agenda.start_time, '') AS start_time,  	IFNULL(gs_agenda.end_date, '') AS end_date,  	IFNULL(gs_agenda.end_time, '') AS end_time,  	IFNULL(gs_agenda.tipo_cita, '') AS tipo_cita,  	IFNULL(gs_agenda.id_medico, '') AS id_medico,  	IFNULL(gs_agenda.id_paciente, '') AS id_paciente,  	IFNULL(gs_agenda.estado_cita, '') AS estado_cita,  	IFNULL(gs_agenda.remitido_por, '') AS remitido_por,  	IFNULL(gs_agenda.tele_medicina, '') AS tele_medicina,  	IFNULL(gs_agenda.id_sala, '') AS id_sala,  	IFNULL(gs_agenda.enlace_meets, '') AS enlace_meets,  	IFNULL(gs_agenda.hora_llegada, '') AS hora_llegada,  	IFNULL(gs_agenda.firma_paciente, '') AS firma_paciente,  	IFNULL(gs_agenda.info_consulta, '') AS info_consulta,  	IFNULL(gs_agenda.mail_reminder, '') AS mail_reminder FROM gs_agenda 	WHERE     " . $_SESSION['where_clause'] . " AND gs_agenda.start_time NOT IN (SELECT hora FROM gs_agenda_list_horas_defecto WHERE 1) ) nm_sel_esp"; 
      } 
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_oracle))
      { 
          $nmgp_select = "SELECT start_date, hora_defecto, id, start_time, tipo_cita, id_medico, id_paciente, estado_cita, tele_medicina, hora_llegada, firma_paciente, info_consulta, mail_reminder from (SELECT  	gs_agenda_list_horas_defecto.hora AS hora_defecto,  	IFNULL(gs_agenda.id, '') AS id,  	IFNULL(gs_agenda.start_date, '') AS start_date,  	IFNULL(gs_agenda.start_time, '') AS start_time,  	IFNULL(gs_agenda.end_date, '') AS end_date,  	IFNULL(gs_agenda.end_time, '') AS end_time,  	IFNULL(gs_agenda.tipo_cita, '') AS tipo_cita,  	IFNULL(gs_agenda.id_medico, '') AS id_medico,  	IFNULL(gs_agenda.id_paciente, '') AS id_paciente,  	IFNULL(gs_agenda.estado_cita, '') AS estado_cita,  	IFNULL(gs_agenda.remitido_por, '') AS remitido_por,  	IFNULL(gs_agenda.tele_medicina, '') AS tele_medicina,  	IFNULL(gs_agenda.id_sala, '') AS id_sala,  	IFNULL(gs_agenda.enlace_meets, '') AS enlace_meets,  	IFNULL(gs_agenda.hora_llegada, '') AS hora_llegada,  	IFNULL(gs_agenda.firma_paciente, '') AS firma_paciente,  	IFNULL(gs_agenda.info_consulta, '') AS info_consulta,  	IFNULL(gs_agenda.mail_reminder, '') AS mail_reminder FROM gs_agenda_list_horas_defecto  LEFT JOIN gs_agenda ON (gs_agenda_list_horas_defecto.hora = TIME(start_time) AND " . $_SESSION['where_clause'] . ")  UNION ALL SELECT  	gs_agenda.start_time AS hora_defecto,  	IFNULL(gs_agenda.id, '') AS id,  	IFNULL(gs_agenda.start_date, '') AS start_date,  	IFNULL(gs_agenda.start_time, '') AS start_time,  	IFNULL(gs_agenda.end_date, '') AS end_date,  	IFNULL(gs_agenda.end_time, '') AS end_time,  	IFNULL(gs_agenda.tipo_cita, '') AS tipo_cita,  	IFNULL(gs_agenda.id_medico, '') AS id_medico,  	IFNULL(gs_agenda.id_paciente, '') AS id_paciente,  	IFNULL(gs_agenda.estado_cita, '') AS estado_cita,  	IFNULL(gs_agenda.remitido_por, '') AS remitido_por,  	IFNULL(gs_agenda.tele_medicina, '') AS tele_medicina,  	IFNULL(gs_agenda.id_sala, '') AS id_sala,  	IFNULL(gs_agenda.enlace_meets, '') AS enlace_meets,  	IFNULL(gs_agenda.hora_llegada, '') AS hora_llegada,  	IFNULL(gs_agenda.firma_paciente, '') AS firma_paciente,  	IFNULL(gs_agenda.info_consulta, '') AS info_consulta,  	IFNULL(gs_agenda.mail_reminder, '') AS mail_reminder FROM gs_agenda 	WHERE     " . $_SESSION['where_clause'] . " AND gs_agenda.start_time NOT IN (SELECT hora FROM gs_agenda_list_horas_defecto WHERE 1) ) nm_sel_esp"; 
       } 
      elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_informix))
      { 
          $nmgp_select = "SELECT start_date, hora_defecto, id, start_time, tipo_cita, id_medico, id_paciente, estado_cita, tele_medicina, hora_llegada, firma_paciente, info_consulta, mail_reminder from (SELECT  	gs_agenda_list_horas_defecto.hora AS hora_defecto,  	IFNULL(gs_agenda.id, '') AS id,  	IFNULL(gs_agenda.start_date, '') AS start_date,  	IFNULL(gs_agenda.start_time, '') AS start_time,  	IFNULL(gs_agenda.end_date, '') AS end_date,  	IFNULL(gs_agenda.end_time, '') AS end_time,  	IFNULL(gs_agenda.tipo_cita, '') AS tipo_cita,  	IFNULL(gs_agenda.id_medico, '') AS id_medico,  	IFNULL(gs_agenda.id_paciente, '') AS id_paciente,  	IFNULL(gs_agenda.estado_cita, '') AS estado_cita,  	IFNULL(gs_agenda.remitido_por, '') AS remitido_por,  	IFNULL(gs_agenda.tele_medicina, '') AS tele_medicina,  	IFNULL(gs_agenda.id_sala, '') AS id_sala,  	IFNULL(gs_agenda.enlace_meets, '') AS enlace_meets,  	IFNULL(gs_agenda.hora_llegada, '') AS hora_llegada,  	IFNULL(gs_agenda.firma_paciente, '') AS firma_paciente,  	IFNULL(gs_agenda.info_consulta, '') AS info_consulta,  	IFNULL(gs_agenda.mail_reminder, '') AS mail_reminder FROM gs_agenda_list_horas_defecto  LEFT JOIN gs_agenda ON (gs_agenda_list_horas_defecto.hora = TIME(start_time) AND " . $_SESSION['where_clause'] . ")  UNION ALL SELECT  	gs_agenda.start_time AS hora_defecto,  	IFNULL(gs_agenda.id, '') AS id,  	IFNULL(gs_agenda.start_date, '') AS start_date,  	IFNULL(gs_agenda.start_time, '') AS start_time,  	IFNULL(gs_agenda.end_date, '') AS end_date,  	IFNULL(gs_agenda.end_time, '') AS end_time,  	IFNULL(gs_agenda.tipo_cita, '') AS tipo_cita,  	IFNULL(gs_agenda.id_medico, '') AS id_medico,  	IFNULL(gs_agenda.id_paciente, '') AS id_paciente,  	IFNULL(gs_agenda.estado_cita, '') AS estado_cita,  	IFNULL(gs_agenda.remitido_por, '') AS remitido_por,  	IFNULL(gs_agenda.tele_medicina, '') AS tele_medicina,  	IFNULL(gs_agenda.id_sala, '') AS id_sala,  	IFNULL(gs_agenda.enlace_meets, '') AS enlace_meets,  	IFNULL(gs_agenda.hora_llegada, '') AS hora_llegada,  	IFNULL(gs_agenda.firma_paciente, '') AS firma_paciente,  	IFNULL(gs_agenda.info_consulta, '') AS info_consulta,  	IFNULL(gs_agenda.mail_reminder, '') AS mail_reminder FROM gs_agenda 	WHERE     " . $_SESSION['where_clause'] . " AND gs_agenda.start_time NOT IN (SELECT hora FROM gs_agenda_list_horas_defecto WHERE 1) ) nm_sel_esp"; 
       } 
      else 
      { 
          $nmgp_select = "SELECT start_date, hora_defecto, id, start_time, tipo_cita, id_medico, id_paciente, estado_cita, tele_medicina, hora_llegada, firma_paciente, info_consulta, mail_reminder from (SELECT  	gs_agenda_list_horas_defecto.hora AS hora_defecto,  	IFNULL(gs_agenda.id, '') AS id,  	IFNULL(gs_agenda.start_date, '') AS start_date,  	IFNULL(gs_agenda.start_time, '') AS start_time,  	IFNULL(gs_agenda.end_date, '') AS end_date,  	IFNULL(gs_agenda.end_time, '') AS end_time,  	IFNULL(gs_agenda.tipo_cita, '') AS tipo_cita,  	IFNULL(gs_agenda.id_medico, '') AS id_medico,  	IFNULL(gs_agenda.id_paciente, '') AS id_paciente,  	IFNULL(gs_agenda.estado_cita, '') AS estado_cita,  	IFNULL(gs_agenda.remitido_por, '') AS remitido_por,  	IFNULL(gs_agenda.tele_medicina, '') AS tele_medicina,  	IFNULL(gs_agenda.id_sala, '') AS id_sala,  	IFNULL(gs_agenda.enlace_meets, '') AS enlace_meets,  	IFNULL(gs_agenda.hora_llegada, '') AS hora_llegada,  	IFNULL(gs_agenda.firma_paciente, '') AS firma_paciente,  	IFNULL(gs_agenda.info_consulta, '') AS info_consulta,  	IFNULL(gs_agenda.mail_reminder, '') AS mail_reminder FROM gs_agenda_list_horas_defecto  LEFT JOIN gs_agenda ON (gs_agenda_list_horas_defecto.hora = TIME(start_time) AND " . $_SESSION['where_clause'] . ")  UNION ALL SELECT  	gs_agenda.start_time AS hora_defecto,  	IFNULL(gs_agenda.id, '') AS id,  	IFNULL(gs_agenda.start_date, '') AS start_date,  	IFNULL(gs_agenda.start_time, '') AS start_time,  	IFNULL(gs_agenda.end_date, '') AS end_date,  	IFNULL(gs_agenda.end_time, '') AS end_time,  	IFNULL(gs_agenda.tipo_cita, '') AS tipo_cita,  	IFNULL(gs_agenda.id_medico, '') AS id_medico,  	IFNULL(gs_agenda.id_paciente, '') AS id_paciente,  	IFNULL(gs_agenda.estado_cita, '') AS estado_cita,  	IFNULL(gs_agenda.remitido_por, '') AS remitido_por,  	IFNULL(gs_agenda.tele_medicina, '') AS tele_medicina,  	IFNULL(gs_agenda.id_sala, '') AS id_sala,  	IFNULL(gs_agenda.enlace_meets, '') AS enlace_meets,  	IFNULL(gs_agenda.hora_llegada, '') AS hora_llegada,  	IFNULL(gs_agenda.firma_paciente, '') AS firma_paciente,  	IFNULL(gs_agenda.info_consulta, '') AS info_consulta,  	IFNULL(gs_agenda.mail_reminder, '') AS mail_reminder FROM gs_agenda 	WHERE     " . $_SESSION['where_clause'] . " AND gs_agenda.start_time NOT IN (SELECT hora FROM gs_agenda_list_horas_defecto WHERE 1) ) nm_sel_esp"; 
      } 
      $nmgp_select .= " " . $_SESSION['sc_session'][$this->Ini->sc_page]['gs_grid_agenda_nueva']['where_pesq'];
      $nmgp_select_count .= " " . $_SESSION['sc_session'][$this->Ini->sc_page]['gs_grid_agenda_nueva']['where_pesq'];
      $nmgp_order_by = $_SESSION['sc_session'][$this->Ini->sc_page]['gs_grid_agenda_nueva']['order_grid'];
      $nmgp_select .= $nmgp_order_by; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nmgp_select;
      $rs = $this->Db->Execute($nmgp_select);
      if ($rs === false && !$rs->EOF && $GLOBALS["NM_ERRO_IBASE"] != 1)
      {
         $this->Erro->mensagem(__FILE__, __LINE__, "banco", $this->Ini->Nm_lang['lang_errm_dber'], $this->Db->ErrorMsg());
         exit;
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
         if (!$_SESSION['sc_session'][$this->Ini->sc_page]['gs_grid_agenda_nueva']['embutida'] && !$this->Ini->sc_export_ajax) {
             $Mens_bar = NM_charset_to_utf8($this->Ini->Nm_lang['lang_othr_prcs']);
             $this->pb->setProgressbarMessage($Mens_bar . ": " . $this->SC_seq_register . $PB_tot);
             $this->pb->addSteps(1);
         }
         $this->Xls_col = 0;
         $this->Xls_row++;
         $this->start_date = $rs->fields[0] ;  
         $this->hora_defecto = $rs->fields[1] ;  
         $this->id = $rs->fields[2] ;  
         $this->start_time = $rs->fields[3] ;  
         $this->tipo_cita = $rs->fields[4] ;  
         $this->id_medico = $rs->fields[5] ;  
         $this->id_paciente = $rs->fields[6] ;  
         $this->estado_cita = $rs->fields[7] ;  
         $this->tele_medicina = $rs->fields[8] ;  
         $this->hora_llegada = $rs->fields[9] ;  
         $this->firma_paciente = $rs->fields[10] ;  
         $this->info_consulta = $rs->fields[11] ;  
         $this->mail_reminder = $rs->fields[12] ;  
     if ($this->groupby_show == "S") {
         if ($_SESSION['sc_session'][$this->Ini->sc_page]['gs_grid_agenda_nueva']['embutida'])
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
         if ($_SESSION['sc_session'][$this->Ini->sc_page]['gs_grid_agenda_nueva']['embutida'])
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
         $this->sc_proc_grid = true; 
         $_SESSION['scriptcase']['gs_grid_agenda_nueva']['contr_erro'] = 'on';
  $linea = $this->SC_seq_register;

if(empty($this->id_paciente ))
{
	$this->enlace_agenda  = "";
	$this->enviar_mail  = "";
	$this->firma  = "";
	$this->hora_label  = "";
	$this->info  = "";
	$this->estado  = "";
	$this->historia  = "";
	$this->certificado  = "";
	$this->ordenes  = "";
	$this->epicrisis  = "";
	$this->tipo_servicio  = "";
	$this->name_paciente  = "";
	$this->name_medico  = "";
	$arr_hora_def = explode(":", $this->hora_defecto );
	$str_time_def = $arr_hora_def[0] . ":" . $arr_hora_def[1];
	$texto_hint = "'Nueva Cita'";    
	$args = "'" . $this->hora_defecto  . "'"; 
	$this->hora_cita  = '<a onclick="modificar_cita_time(' . $args . ',' . $linea . '); return false;" class="scGridFieldEvenFont css_hora_cita_grid_line" style="font-size:10px;cursor:pointer;">' . $str_time_def . '</a>';
	$this->audiometria  = "";
	$this->optometria  = "";
	$this->espirometria  = "";

}
else
{
	$this->tipo_servicio  = "";
	switch($this->tele_medicina )
	{
		case 0:
			$this->tipo_servicio  = '<i class="fas fa-user-md" style="font-size:10px;"></i>';
			break;
		case 1:
			$this->tipo_servicio  = '<i class="fas fa-video"> style="font-size:10px;"></i>';
			break;
		case 2:
			$this->tipo_servicio  = '<i class="fas fa-procedures"> style="font-size:10px;"></i>';
			break;
	}

	$arr_start_time = explode(":", $this->start_time );
	$str_start_time = $arr_start_time[0] . ":" . $arr_start_time[1];
	$this->hora_cita  = $str_start_time;


	 
      $nm_select = "SELECT grupo_sanguineo_gs FROM clientes WHERE id_cliente = $this->id_paciente  "; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_pac = array();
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
                        $this->ds_pac[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_pac = false;
          $this->ds_pac_erro = $this->Db->ErrorMsg();
      } 
;
	$grupo_s = $this->ds_pac[0][0];

	 
      $nm_select = "SELECT CONCAT(identificacion,\"-\", razon_social) FROM clientes WHERE id_cliente = '$this->id_paciente' "; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_name = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $this->ds_name[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_name = false;
          $this->ds_name_erro = $this->Db->ErrorMsg();
      } 
;
	$name_pac = $this->ds_name[0][0];
	$hint_paciente = "'Paciente con Información Incompleta'";
	$clase_nombre = "class_nombre";

	if($grupo_s == 9)
	{
		$script_nombre = '<a onclick="modificar_nombre('.$this->id_paciente .','.$linea.'); return false;" class="'.$clase_nombre.'" onmouseover="nm_mostra_hint(this, event,'.$hint_paciente.')" onmouseout="nm_apaga_hint()" style="font-size:10px;">'.$name_pac.'</a>';
		$this->name_paciente  = $script_nombre;
	}
	else
	{
		$this->name_paciente  = $name_pac;
	}

	$this->name_medico  = $this->nombre_medico($this->id_medico );


	$texto_hint = "'Editar Cita'";	
	$args = "$this->id ";
	$this->enlace_agenda  = '<a onclick="modificar_cita('.$args.','.$linea.');; return false;" class="scButton_fontawesome"  onmouseover="nm_mostra_hint(this, event,'.$texto_hint.')" onmouseout="nm_apaga_hint()"style="vertical-align: middle; display:inline-block;"><i class="fas fa-edit" style="font-size:10px;"></i></a>';

	$this->nombre_pac  = $this->nombre_paciente($this->id_paciente );


	$texto_hint = "'Enviar correo'";	
	$args = "$this->id ,$this->id_paciente ,'$this->start_date','$this->start_time','$this->id_medico'";
	if($this->mail_reminder  == 0)
	{
		$this->enviar_mail  = '<a onclick="modificar_mail('.$args.','.$linea.');; return false;" class="scButton_fontawesome"  onmouseover="nm_mostra_hint(this, event,'.$texto_hint.')" onmouseout="nm_apaga_hint()"style="vertical-align: middle; display:inline-block;"><i class="far fa-envelope" style="font-size:10px;"></i></a>';
	}
	else
	{
		$this->enviar_mail  = '<a onclick="modificar_mail('.$args.','.$linea.');; return false;" onmouseover="nm_mostra_hint(this, event,'.$texto_hint.')" onmouseout="nm_apaga_hint()" class="scButton_fontawesome" style="vertical-align: middle; display:inline-block;"><i class="fas fa-share-square" style="font-size:10px;"></i></a>';
	}


	$texto_hint = "'Firmar Consentimiento'";	
	$args = "$this->id ,$this->id_paciente ,$this->tipo_cita ";
	if($this->firma_paciente  == NULL)
	{
		$this->firma  = '<a onclick="modificar_consentimiento('.$args.','.$linea.');; return false;" class="scButton_fontawesome"  onmouseover="nm_mostra_hint(this, event,'.$texto_hint.')" onmouseout="nm_apaga_hint()"style="vertical-align: middle; display:inline-block;"><i class="far fa-file-alt" style="font-size:10px;"></i></a>';
	}
	else
	{
		$this->firma  = '<a onclick="modificar_consentimiento('.$args.','.$linea.');; return false;" onmouseover="nm_mostra_hint(this, event,'.$texto_hint.')" onmouseout="nm_apaga_hint()" class="scButton_fontawesome" style="vertical-align: middle; display:inline-block;"><i class="fas fa-file-signature" style="font-size:10px;"></i></a>';
	}

	$texto_hint = "'Hora de Llegada del Paciente'";
	if($this->hora_llegada  == NULL)
	{

		$this->hora_label  = '<a onclick="modificar_hora('.$this->id .','.$linea.');; return false;" class="scButton_fontawesome" onmouseover="nm_mostra_hint(this, event,'.$texto_hint.')" onmouseout="nm_apaga_hint()" style="vertical-align: middle; display:inline-block;"><i class="far fa-clock" style="font-size:10px;"></i></a>';
	}
	else
	{
		$arr_hora = explode(":",$this->hora_llegada );
		$str_time = $arr_hora[0].":".$arr_hora[1];
		$this->hora_label  = '<a onclick="modificar_hora('.$this->id .','.$linea.');; return false;" class="scGridFieldOddLink css_hora_label_grid_line" onmouseover="nm_mostra_hint(this, event, '.$texto_hint.')" onmouseout="nm_apaga_hint()" style="font-size:10px;">'.$str_time.'</a>';
	}


	$texto_hint = "'Información de la Consulta'";	
	$args = "$this->id_paciente ,$this->id ";
	if($this->info_consulta  == 0)
	{
		$this->info  = '<a onclick="modificar_info('.$args.','.$linea.'); return false;" class="scButton_fontawesome"  onmouseover="nm_mostra_hint(this, event,'.$texto_hint.')" onmouseout="nm_apaga_hint()"style="vertical-align: middle; display:inline-block;"><i class="far fa-question-circle" style="font-size:10px;"></i></a>';
	}
	else
	{
		$this->info  = '<a onclick="modificar_info('.$args.','.$linea.'); return false;" onmouseover="nm_mostra_hint(this, event,'.$texto_hint.')" onmouseout="nm_apaga_hint()" class="scButton_fontawesome" style="vertical-align:middle; display:inline-block;"><i class="fas fa-info-circle" style="font-size:10px;"></i></a>';
	}

	

	$texto_hint = "'Estado de la cita'";
	$estado_1 = $this->estado_cita ;
	$id_agenda = $this->id ;
	 
      $nm_select = "SELECT estado FROM gs_list_estadocita WHERE id_estadocita = $estado_1"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_estado = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $this->ds_estado[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_estado = false;
          $this->ds_estado_erro = $this->Db->ErrorMsg();
      } 
;
	$mensaje_estado = $this->ds_estado[0][0];
	$clase_estado = "forma_estado estado".$estado_1;
	$script_radio = '<a onclick="modificar_estado('.$this->id .','.$linea.');; return false;" class="'.$clase_estado.'" onmouseover="nm_mostra_hint(this, event,'.$texto_hint.')" onmouseout="nm_apaga_hint()" style="font-size:10px;">'.$mensaje_estado.'</a>';

	$this->estado  = $script_radio;


	 
      $nm_select = "SELECT estado FROM gs_consulta WHERE cita = '$this->id'"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_historia = array();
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
                        $this->ds_historia[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_historia = false;
          $this->ds_historia_erro = $this->Db->ErrorMsg();
      } 
;
	if(empty($this->ds_historia ))
	{
		$this->historia  = "";
		$this->certificado  = "";
		$this->ordenes  = "";
		$this->epicrisis  = "";
		$this->audiometria  = "";
		$this->espirometria  = "";
		$this->optometria  = "";
	}
	else
	{
		if($this->ds_historia[0][0]==0) 
		{
			$this->historia  = '<i style="color:lightgray;" class="fas fa-clipboard" style="font-size:10px;"></i>';
			$this->certificado  = '<i style="color:lightgray;" class="fas fa-id-card" style="font-size:10px;"></i>';
			$this->ordenes  = '<i style="color:lightgray;" class="fas fa-file-prescription" style="font-size:10px;"></i>';
			$this->epicrisis  = '<i style="color:lightgray;" class="fas fa-file-medical" style="font-size:10px;"></i>';
			$this->audiometria  = '<i style="color:lightgray;" class="fas fa-assistive-listening-systems" style="font-size:10px;"></i>';
			$this->espirometria  = '<i style="color:lightgray;" class="fas fa-stethoscope" style="font-size:10px;"></i>';
			$this->optometria  = '<i style="color:lightgray;" class="fas fa-eye" style="font-size:10px;"></i>';
		}
		else 
		{
			$id_cita = $this->id ;
			 
      $nm_select = "SELECT consulta, control FROM gs_consulta WHERE cita = '$this->id'"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_vars = array();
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
                        $this->ds_vars[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_vars = false;
          $this->ds_vars_erro = $this->Db->ErrorMsg();
      } 
;
			$id_consulta = $this->ds_vars[0][0];
			$id_control = $this->ds_vars[0][1];

			$texto_hint = "'Historia Clínica'";	
			$args = "$this->id_paciente ,'$this->id_medico','$id_consulta','$id_control'";
			$this->historia  = '<a onclick="modal_historia('.$args.',' . $linea . ');; return false;" class="scButton_fontawesome"  onmouseover="nm_mostra_hint(this, event,'.$texto_hint.')" onmouseout="nm_apaga_hint()"style="vertical-align: middle; display:inline-block;"><i style="font-size:10px;" class="fas fa-clipboard"></i></a>';


			$texto_hint = "'Ördenes Médicas'";	
			$args = "$this->id_paciente ,'$id_consulta','$id_control'";
			$this->ordenes  = '<a onclick="modal_ordenes('.$args.',' . $linea . ');; return false;" class="scButton_fontawesome"  onmouseover="nm_mostra_hint(this, event,'.$texto_hint.')" onmouseout="nm_apaga_hint()"style="vertical-align: middle; display:inline-block;"><i style="font-size:10px;" class="fas fa-file-prescription"></i></a>';


			$texto_hint = "'Certificados'";	
			$args = "'$id_consulta','$id_control'";
			$this->certificado  = '<a onclick="modal_certificados('.$args.',' . $linea . ');; return false;" class="scButton_fontawesome"  onmouseover="nm_mostra_hint(this, event,'.$texto_hint.')" onmouseout="nm_apaga_hint()"style="vertical-align: middle; display:inline-block;"><i style="font-size:10px;" class="fas fa-id-card"></i></a>';

			$is_audio = $this->CHECK_RECORD('gs_audiograma',$id_consulta,$id_control,'1');
			if($is_audio == 1) 
			{
				$texto_hint = "'Audiometría'";	
				$args = "'$id_consulta','$id_control'";
				$this->audiometria  = '<a onclick="modal_audiometria('.$args.',' . $linea . ');; return false;" class="scButton_fontawesome"  onmouseover="nm_mostra_hint(this, event,'.$texto_hint.')" onmouseout="nm_apaga_hint()"style="vertical-align: middle; display:inline-block;"><i style="font-size:10px;" class = "fas fa-assistive-listening-systems"></i></a>';
			}
			else
			{
				$this->audiometria  = '<i style="color:lightgray;" class="fas fa-assistive-listening-systems" style="font-size:10px;"></i>';
			}

			$is_espiro = $this->CHECK_RECORD('gs_espirometria',$id_consulta,$id_control,'interpretacion_resultados != 0');
			if($is_espiro == 1) 
			{
				$texto_hint = "'Espirometría'";	
				$args = "'$id_consulta','$id_control'";
				$this->espirometria  = '<a onclick="modal_espirometria('.$args.',' . $linea . ');; return false;" class="scButton_fontawesome"  onmouseover="nm_mostra_hint(this, event,'.$texto_hint.')" onmouseout="nm_apaga_hint()"style="vertical-align: middle; display:inline-block;"><i style="font-size:10px;" class = "fas fa-stethoscope"></i></a>';
			}
			else
			{
				$this->espirometria  = '<i style="color:lightgray;" class="fas fa-stethoscope" style="font-size:10px;"></i>';
			}


			$is_opto = $this->CHECK_RECORD('gs_consulta_oftalmologia',$id_consulta,$id_control,'rx_final_oi_esf != 0');
			if($is_opto == 1) 
			{
				$texto_hint = "'Optometría'";	
				$args = "'$id_consulta','$id_control'";
				$this->optometria  = '<a onclick="modal_optometria('.$args.',' . $linea . ');; return false;" class="scButton_fontawesome"  onmouseover="nm_mostra_hint(this, event,'.$texto_hint.')" onmouseout="nm_apaga_hint()"style="vertical-align: middle; display:inline-block;"><i style="font-size:10px;"class="fas fa-eye"></i></a>';
			}
			else
			{
				$this->optometria  = '<i style="color:lightgray;" class="fas fa-eye" style="font-size:10px;"></i>';
			}




			if($this->tele_medicina  == 2)
			{
				$this->epicrisis  = '<i class="fas fa-file-medical" style="font-size:10px;"></i>';
			}
			else
			{
				$this->epicrisis  = "";
			}
		}
	}
}
$_SESSION['scriptcase']['gs_grid_agenda_nueva']['contr_erro'] = 'off'; 
         foreach ($_SESSION['sc_session'][$this->Ini->sc_page]['gs_grid_agenda_nueva']['field_order'] as $Cada_col)
         { 
            if (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off")
            { 
                if ($_SESSION['sc_session'][$this->Ini->sc_page]['gs_grid_agenda_nueva']['embutida'])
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
         if (isset($this->NM_Row_din) && !$_SESSION['sc_session'][$this->Ini->sc_page]['gs_grid_agenda_nueva']['embutida'])
         { 
             foreach ($this->NM_Row_din as $row => $height) 
             { 
                 $this->Nm_ActiveSheet->getRowDimension($row)->setRowHeight($height);
             } 
         } 
         $rs->MoveNext();
      }
      $this->xls_set_style();
      if ($_SESSION['sc_session'][$this->Ini->sc_page]['gs_grid_agenda_nueva']['embutida'] && $prim_reg)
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
      if (isset($this->NM_Col_din) && !$_SESSION['sc_session'][$this->Ini->sc_page]['gs_grid_agenda_nueva']['embutida'])
      { 
          foreach ($this->NM_Col_din as $col => $width)
          { 
              $this->Nm_ActiveSheet->getColumnDimension($col)->setWidth($width / 5);
          } 
      } 
      if ($this->groupby_show == "S") {
      }
      if (!$_SESSION['sc_session'][$this->Ini->sc_page]['gs_grid_agenda_nueva']['embutida'])
      { 
          if ($this->Tem_xls_res)
          { 
              $_SESSION['sc_session'][$this->Ini->sc_page]['gs_grid_agenda_nueva']['xls_res_grid'] = true;
              if (!$this->Ini->sc_export_ajax) {
                  $this->PB_dif = intval ($this->PB_dif / 2);
                  $Mens_bar  = NM_charset_to_utf8($this->Ini->Nm_lang['lang_othr_prcs']);
                  $Mens_smry = NM_charset_to_utf8($this->Ini->Nm_lang['lang_othr_smry_titl']);
                  $this->pb->setProgressbarMessage($Mens_bar . ": " . $Mens_smry);
                  $this->pb->addSteps($this->PB_dif);
              }
              $this->Res_xls->monta_xls();
              if ($this->Use_phpspreadsheet) {
                  $Xls_res = \PhpOffice\PhpSpreadsheet\IOFactory::load($_SESSION['sc_session'][$this->Ini->sc_page]['gs_grid_agenda_nueva']['xls_res_sheet']);
              }
              else {
                  $Xls_res = PHPExcel_IOFactory::load($_SESSION['sc_session'][$this->Ini->sc_page]['gs_grid_agenda_nueva']['xls_res_sheet']);
              }
              foreach($Xls_res->getAllSheets() as $sheet)
              {
                  $this->Xls_dados->addExternalSheet($sheet);
              }
              unset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_grid_agenda_nueva']['xls_res_grid']);
              unlink($_SESSION['sc_session'][$this->Ini->sc_page]['gs_grid_agenda_nueva']['xls_res_sheet']);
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
      if(isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_grid_agenda_nueva']['export_sel_columns']['field_order']))
      {
          $_SESSION['sc_session'][$this->Ini->sc_page]['gs_grid_agenda_nueva']['field_order'] = $_SESSION['sc_session'][$this->Ini->sc_page]['gs_grid_agenda_nueva']['export_sel_columns']['field_order'];
          unset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_grid_agenda_nueva']['export_sel_columns']['field_order']);
      }
      if(isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_grid_agenda_nueva']['export_sel_columns']['usr_cmp_sel']))
      {
          $_SESSION['sc_session'][$this->Ini->sc_page]['gs_grid_agenda_nueva']['usr_cmp_sel'] = $_SESSION['sc_session'][$this->Ini->sc_page]['gs_grid_agenda_nueva']['export_sel_columns']['usr_cmp_sel'];
          unset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_grid_agenda_nueva']['export_sel_columns']['usr_cmp_sel']);
      }
      $rs->Close();
   }
   function proc_label()
   { 
      foreach ($_SESSION['sc_session'][$this->Ini->sc_page]['gs_grid_agenda_nueva']['field_order'] as $Cada_col)
      { 
          $SC_Label = (isset($this->New_label['enlace_agenda'])) ? $this->New_label['enlace_agenda'] : ""; 
          if ($Cada_col == "enlace_agenda" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              $this->count_span++;
              $current_cell_ref = $this->calc_cell($this->Xls_col);
              $SC_Label = NM_charset_to_utf8($SC_Label);
              if ($_SESSION['sc_session'][$this->Ini->sc_page]['gs_grid_agenda_nueva']['embutida'])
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
          $SC_Label = (isset($this->New_label['start_date'])) ? $this->New_label['start_date'] : ""; 
          if ($Cada_col == "start_date" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              $this->count_span++;
              $current_cell_ref = $this->calc_cell($this->Xls_col);
              $SC_Label = NM_charset_to_utf8($SC_Label);
              if ($_SESSION['sc_session'][$this->Ini->sc_page]['gs_grid_agenda_nueva']['embutida'])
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
          $SC_Label = (isset($this->New_label['hora_cita'])) ? $this->New_label['hora_cita'] : ""; 
          if ($Cada_col == "hora_cita" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              $this->count_span++;
              $current_cell_ref = $this->calc_cell($this->Xls_col);
              $SC_Label = NM_charset_to_utf8($SC_Label);
              if ($_SESSION['sc_session'][$this->Ini->sc_page]['gs_grid_agenda_nueva']['embutida'])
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
          $SC_Label = (isset($this->New_label['tipo_servicio'])) ? $this->New_label['tipo_servicio'] : ""; 
          if ($Cada_col == "tipo_servicio" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              $this->count_span++;
              $current_cell_ref = $this->calc_cell($this->Xls_col);
              $SC_Label = NM_charset_to_utf8($SC_Label);
              if ($_SESSION['sc_session'][$this->Ini->sc_page]['gs_grid_agenda_nueva']['embutida'])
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
          $SC_Label = (isset($this->New_label['name_medico'])) ? $this->New_label['name_medico'] : ""; 
          if ($Cada_col == "name_medico" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              $this->count_span++;
              $current_cell_ref = $this->calc_cell($this->Xls_col);
              $SC_Label = NM_charset_to_utf8($SC_Label);
              if ($_SESSION['sc_session'][$this->Ini->sc_page]['gs_grid_agenda_nueva']['embutida'])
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
          $SC_Label = (isset($this->New_label['name_paciente'])) ? $this->New_label['name_paciente'] : ""; 
          if ($Cada_col == "name_paciente" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              $this->count_span++;
              $current_cell_ref = $this->calc_cell($this->Xls_col);
              $SC_Label = NM_charset_to_utf8($SC_Label);
              if ($_SESSION['sc_session'][$this->Ini->sc_page]['gs_grid_agenda_nueva']['embutida'])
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
          $SC_Label = (isset($this->New_label['mail'])) ? $this->New_label['mail'] : ""; 
          if ($Cada_col == "mail" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              $this->count_span++;
              $current_cell_ref = $this->calc_cell($this->Xls_col);
              $SC_Label = NM_charset_to_utf8($SC_Label);
              if ($_SESSION['sc_session'][$this->Ini->sc_page]['gs_grid_agenda_nueva']['embutida'])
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
          $SC_Label = (isset($this->New_label['enviar_mail'])) ? $this->New_label['enviar_mail'] : ""; 
          if ($Cada_col == "enviar_mail" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              $this->count_span++;
              $current_cell_ref = $this->calc_cell($this->Xls_col);
              $SC_Label = NM_charset_to_utf8($SC_Label);
              if ($_SESSION['sc_session'][$this->Ini->sc_page]['gs_grid_agenda_nueva']['embutida'])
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
          $SC_Label = (isset($this->New_label['firma'])) ? $this->New_label['firma'] : ""; 
          if ($Cada_col == "firma" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              $this->count_span++;
              $current_cell_ref = $this->calc_cell($this->Xls_col);
              $SC_Label = NM_charset_to_utf8($SC_Label);
              if ($_SESSION['sc_session'][$this->Ini->sc_page]['gs_grid_agenda_nueva']['embutida'])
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
          $SC_Label = (isset($this->New_label['hora_label'])) ? $this->New_label['hora_label'] : ""; 
          if ($Cada_col == "hora_label" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              $this->count_span++;
              $current_cell_ref = $this->calc_cell($this->Xls_col);
              $SC_Label = NM_charset_to_utf8($SC_Label);
              if ($_SESSION['sc_session'][$this->Ini->sc_page]['gs_grid_agenda_nueva']['embutida'])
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
          $SC_Label = (isset($this->New_label['info'])) ? $this->New_label['info'] : ""; 
          if ($Cada_col == "info" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              $this->count_span++;
              $current_cell_ref = $this->calc_cell($this->Xls_col);
              $SC_Label = NM_charset_to_utf8($SC_Label);
              if ($_SESSION['sc_session'][$this->Ini->sc_page]['gs_grid_agenda_nueva']['embutida'])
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
          $SC_Label = (isset($this->New_label['estado'])) ? $this->New_label['estado'] : ""; 
          if ($Cada_col == "estado" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              $this->count_span++;
              $current_cell_ref = $this->calc_cell($this->Xls_col);
              $SC_Label = NM_charset_to_utf8($SC_Label);
              if ($_SESSION['sc_session'][$this->Ini->sc_page]['gs_grid_agenda_nueva']['embutida'])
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
          $SC_Label = (isset($this->New_label['historia'])) ? $this->New_label['historia'] : ""; 
          if ($Cada_col == "historia" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              $this->count_span++;
              $current_cell_ref = $this->calc_cell($this->Xls_col);
              $SC_Label = NM_charset_to_utf8($SC_Label);
              if ($_SESSION['sc_session'][$this->Ini->sc_page]['gs_grid_agenda_nueva']['embutida'])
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
          $SC_Label = (isset($this->New_label['ordenes'])) ? $this->New_label['ordenes'] : ""; 
          if ($Cada_col == "ordenes" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              $this->count_span++;
              $current_cell_ref = $this->calc_cell($this->Xls_col);
              $SC_Label = NM_charset_to_utf8($SC_Label);
              if ($_SESSION['sc_session'][$this->Ini->sc_page]['gs_grid_agenda_nueva']['embutida'])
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
          $SC_Label = (isset($this->New_label['certificado'])) ? $this->New_label['certificado'] : ""; 
          if ($Cada_col == "certificado" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              $this->count_span++;
              $current_cell_ref = $this->calc_cell($this->Xls_col);
              $SC_Label = NM_charset_to_utf8($SC_Label);
              if ($_SESSION['sc_session'][$this->Ini->sc_page]['gs_grid_agenda_nueva']['embutida'])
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
          $SC_Label = (isset($this->New_label['audiometria'])) ? $this->New_label['audiometria'] : ""; 
          if ($Cada_col == "audiometria" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              $this->count_span++;
              $current_cell_ref = $this->calc_cell($this->Xls_col);
              $SC_Label = NM_charset_to_utf8($SC_Label);
              if ($_SESSION['sc_session'][$this->Ini->sc_page]['gs_grid_agenda_nueva']['embutida'])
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
          $SC_Label = (isset($this->New_label['espirometria'])) ? $this->New_label['espirometria'] : ""; 
          if ($Cada_col == "espirometria" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              $this->count_span++;
              $current_cell_ref = $this->calc_cell($this->Xls_col);
              $SC_Label = NM_charset_to_utf8($SC_Label);
              if ($_SESSION['sc_session'][$this->Ini->sc_page]['gs_grid_agenda_nueva']['embutida'])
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
          $SC_Label = (isset($this->New_label['optometria'])) ? $this->New_label['optometria'] : ""; 
          if ($Cada_col == "optometria" && (!isset($this->NM_cmp_hidden[$Cada_col]) || $this->NM_cmp_hidden[$Cada_col] != "off"))
          {
              $this->count_span++;
              $current_cell_ref = $this->calc_cell($this->Xls_col);
              $SC_Label = NM_charset_to_utf8($SC_Label);
              if ($_SESSION['sc_session'][$this->Ini->sc_page]['gs_grid_agenda_nueva']['embutida'])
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
      } 
      $this->Xls_col = 0;
      $this->Xls_row++;
   } 
   //----- enlace_agenda
   function NM_export_enlace_agenda()
   {
         $current_cell_ref = $this->calc_cell($this->Xls_col);
         if (!isset($this->NM_ctrl_style[$current_cell_ref])) {
             $this->NM_ctrl_style[$current_cell_ref]['ini'] = $this->Xls_row;
             $this->NM_ctrl_style[$current_cell_ref]['align'] = "CENTER"; 
         }
         $this->NM_ctrl_style[$current_cell_ref]['end'] = $this->Xls_row;
         $this->enlace_agenda = NM_charset_to_utf8($this->enlace_agenda);
         if ($this->Use_phpspreadsheet) {
             $this->Nm_ActiveSheet->setCellValueExplicit($current_cell_ref . $this->Xls_row, $this->enlace_agenda, \PhpOffice\PhpSpreadsheet\Cell\DataType::TYPE_STRING);
         }
         else {
             $this->Nm_ActiveSheet->setCellValueExplicit($current_cell_ref . $this->Xls_row, $this->enlace_agenda, PHPExcel_Cell_DataType::TYPE_STRING);
         }
         $this->Xls_col++;
   }
   //----- start_date
   function NM_export_start_date()
   {
         $current_cell_ref = $this->calc_cell($this->Xls_col);
         if (!isset($this->NM_ctrl_style[$current_cell_ref])) {
             $this->NM_ctrl_style[$current_cell_ref]['ini'] = $this->Xls_row;
             $this->NM_ctrl_style[$current_cell_ref]['align'] = "CENTER"; 
         }
         $this->NM_ctrl_style[$current_cell_ref]['end'] = $this->Xls_row;
      if (!empty($this->start_date))
      {
             $conteudo_x =  $this->start_date;
             nm_conv_limpa_dado($conteudo_x, "");
             if (is_numeric($conteudo_x) && $conteudo_x > 0) 
             { 
                 $this->nm_data->SetaData($this->start_date, "");
                 $this->start_date = $this->nm_data->FormataSaida($this->nm_data->FormatRegion("DT", "ddmmaaaa"));
             } 
      }
         $this->start_date = NM_charset_to_utf8($this->start_date);
         if ($this->Use_phpspreadsheet) {
             $this->Nm_ActiveSheet->setCellValueExplicit($current_cell_ref . $this->Xls_row, $this->start_date, \PhpOffice\PhpSpreadsheet\Cell\DataType::TYPE_STRING);
         }
         else {
             $this->Nm_ActiveSheet->setCellValueExplicit($current_cell_ref . $this->Xls_row, $this->start_date, PHPExcel_Cell_DataType::TYPE_STRING);
         }
         $this->Xls_col++;
   }
   //----- hora_cita
   function NM_export_hora_cita()
   {
         $current_cell_ref = $this->calc_cell($this->Xls_col);
         if (!isset($this->NM_ctrl_style[$current_cell_ref])) {
             $this->NM_ctrl_style[$current_cell_ref]['ini'] = $this->Xls_row;
             $this->NM_ctrl_style[$current_cell_ref]['align'] = "CENTER"; 
         }
         $this->NM_ctrl_style[$current_cell_ref]['end'] = $this->Xls_row;
         $this->hora_cita = NM_charset_to_utf8($this->hora_cita);
         if ($this->Use_phpspreadsheet) {
             $this->Nm_ActiveSheet->setCellValueExplicit($current_cell_ref . $this->Xls_row, $this->hora_cita, \PhpOffice\PhpSpreadsheet\Cell\DataType::TYPE_STRING);
         }
         else {
             $this->Nm_ActiveSheet->setCellValueExplicit($current_cell_ref . $this->Xls_row, $this->hora_cita, PHPExcel_Cell_DataType::TYPE_STRING);
         }
         $this->Xls_col++;
   }
   //----- tipo_servicio
   function NM_export_tipo_servicio()
   {
         $current_cell_ref = $this->calc_cell($this->Xls_col);
         if (!isset($this->NM_ctrl_style[$current_cell_ref])) {
             $this->NM_ctrl_style[$current_cell_ref]['ini'] = $this->Xls_row;
             $this->NM_ctrl_style[$current_cell_ref]['align'] = "CENTER"; 
         }
         $this->NM_ctrl_style[$current_cell_ref]['end'] = $this->Xls_row;
         $this->tipo_servicio = NM_charset_to_utf8($this->tipo_servicio);
         if ($this->Use_phpspreadsheet) {
             $this->Nm_ActiveSheet->setCellValueExplicit($current_cell_ref . $this->Xls_row, $this->tipo_servicio, \PhpOffice\PhpSpreadsheet\Cell\DataType::TYPE_STRING);
         }
         else {
             $this->Nm_ActiveSheet->setCellValueExplicit($current_cell_ref . $this->Xls_row, $this->tipo_servicio, PHPExcel_Cell_DataType::TYPE_STRING);
         }
         $this->Xls_col++;
   }
   //----- name_medico
   function NM_export_name_medico()
   {
         $current_cell_ref = $this->calc_cell($this->Xls_col);
         if (!isset($this->NM_ctrl_style[$current_cell_ref])) {
             $this->NM_ctrl_style[$current_cell_ref]['ini'] = $this->Xls_row;
             $this->NM_ctrl_style[$current_cell_ref]['align'] = "LEFT"; 
         }
         $this->NM_ctrl_style[$current_cell_ref]['end'] = $this->Xls_row;
         $this->name_medico = html_entity_decode($this->name_medico, ENT_COMPAT, $_SESSION['scriptcase']['charset']);
         $this->name_medico = strip_tags($this->name_medico);
         $this->name_medico = NM_charset_to_utf8($this->name_medico);
         if ($this->Use_phpspreadsheet) {
             $this->Nm_ActiveSheet->setCellValueExplicit($current_cell_ref . $this->Xls_row, $this->name_medico, \PhpOffice\PhpSpreadsheet\Cell\DataType::TYPE_STRING);
         }
         else {
             $this->Nm_ActiveSheet->setCellValueExplicit($current_cell_ref . $this->Xls_row, $this->name_medico, PHPExcel_Cell_DataType::TYPE_STRING);
         }
         $this->Xls_col++;
   }
   //----- name_paciente
   function NM_export_name_paciente()
   {
         $current_cell_ref = $this->calc_cell($this->Xls_col);
         if (!isset($this->NM_ctrl_style[$current_cell_ref])) {
             $this->NM_ctrl_style[$current_cell_ref]['ini'] = $this->Xls_row;
             $this->NM_ctrl_style[$current_cell_ref]['align'] = "LEFT"; 
         }
         $this->NM_ctrl_style[$current_cell_ref]['end'] = $this->Xls_row;
         $this->name_paciente = NM_charset_to_utf8($this->name_paciente);
         if ($this->Use_phpspreadsheet) {
             $this->Nm_ActiveSheet->setCellValueExplicit($current_cell_ref . $this->Xls_row, $this->name_paciente, \PhpOffice\PhpSpreadsheet\Cell\DataType::TYPE_STRING);
         }
         else {
             $this->Nm_ActiveSheet->setCellValueExplicit($current_cell_ref . $this->Xls_row, $this->name_paciente, PHPExcel_Cell_DataType::TYPE_STRING);
         }
         $this->Xls_col++;
   }
   //----- mail
   function NM_export_mail()
   {
         $current_cell_ref = $this->calc_cell($this->Xls_col);
         if (!isset($this->NM_ctrl_style[$current_cell_ref])) {
             $this->NM_ctrl_style[$current_cell_ref]['ini'] = $this->Xls_row;
             $this->NM_ctrl_style[$current_cell_ref]['align'] = "CENTER"; 
         }
         $this->NM_ctrl_style[$current_cell_ref]['end'] = $this->Xls_row;
         $this->mail = NM_charset_to_utf8($this->mail);
         if ($this->Use_phpspreadsheet) {
             $this->Nm_ActiveSheet->setCellValueExplicit($current_cell_ref . $this->Xls_row, $this->mail, \PhpOffice\PhpSpreadsheet\Cell\DataType::TYPE_STRING);
         }
         else {
             $this->Nm_ActiveSheet->setCellValueExplicit($current_cell_ref . $this->Xls_row, $this->mail, PHPExcel_Cell_DataType::TYPE_STRING);
         }
         $this->Xls_col++;
   }
   //----- enviar_mail
   function NM_export_enviar_mail()
   {
         $current_cell_ref = $this->calc_cell($this->Xls_col);
         if (!isset($this->NM_ctrl_style[$current_cell_ref])) {
             $this->NM_ctrl_style[$current_cell_ref]['ini'] = $this->Xls_row;
             $this->NM_ctrl_style[$current_cell_ref]['align'] = "CENTER"; 
         }
         $this->NM_ctrl_style[$current_cell_ref]['end'] = $this->Xls_row;
         $this->enviar_mail = NM_charset_to_utf8($this->enviar_mail);
         if ($this->Use_phpspreadsheet) {
             $this->Nm_ActiveSheet->setCellValueExplicit($current_cell_ref . $this->Xls_row, $this->enviar_mail, \PhpOffice\PhpSpreadsheet\Cell\DataType::TYPE_STRING);
         }
         else {
             $this->Nm_ActiveSheet->setCellValueExplicit($current_cell_ref . $this->Xls_row, $this->enviar_mail, PHPExcel_Cell_DataType::TYPE_STRING);
         }
         $this->Xls_col++;
   }
   //----- firma
   function NM_export_firma()
   {
         $current_cell_ref = $this->calc_cell($this->Xls_col);
         if (!isset($this->NM_ctrl_style[$current_cell_ref])) {
             $this->NM_ctrl_style[$current_cell_ref]['ini'] = $this->Xls_row;
             $this->NM_ctrl_style[$current_cell_ref]['align'] = "CENTER"; 
         }
         $this->NM_ctrl_style[$current_cell_ref]['end'] = $this->Xls_row;
         $this->firma = NM_charset_to_utf8($this->firma);
         if ($this->Use_phpspreadsheet) {
             $this->Nm_ActiveSheet->setCellValueExplicit($current_cell_ref . $this->Xls_row, $this->firma, \PhpOffice\PhpSpreadsheet\Cell\DataType::TYPE_STRING);
         }
         else {
             $this->Nm_ActiveSheet->setCellValueExplicit($current_cell_ref . $this->Xls_row, $this->firma, PHPExcel_Cell_DataType::TYPE_STRING);
         }
         $this->Xls_col++;
   }
   //----- hora_label
   function NM_export_hora_label()
   {
         $current_cell_ref = $this->calc_cell($this->Xls_col);
         if (!isset($this->NM_ctrl_style[$current_cell_ref])) {
             $this->NM_ctrl_style[$current_cell_ref]['ini'] = $this->Xls_row;
             $this->NM_ctrl_style[$current_cell_ref]['align'] = "CENTER"; 
         }
         $this->NM_ctrl_style[$current_cell_ref]['end'] = $this->Xls_row;
         $this->hora_label = NM_charset_to_utf8($this->hora_label);
         if ($this->Use_phpspreadsheet) {
             $this->Nm_ActiveSheet->setCellValueExplicit($current_cell_ref . $this->Xls_row, $this->hora_label, \PhpOffice\PhpSpreadsheet\Cell\DataType::TYPE_STRING);
         }
         else {
             $this->Nm_ActiveSheet->setCellValueExplicit($current_cell_ref . $this->Xls_row, $this->hora_label, PHPExcel_Cell_DataType::TYPE_STRING);
         }
         $this->Xls_col++;
   }
   //----- info
   function NM_export_info()
   {
         $current_cell_ref = $this->calc_cell($this->Xls_col);
         if (!isset($this->NM_ctrl_style[$current_cell_ref])) {
             $this->NM_ctrl_style[$current_cell_ref]['ini'] = $this->Xls_row;
             $this->NM_ctrl_style[$current_cell_ref]['align'] = "CENTER"; 
         }
         $this->NM_ctrl_style[$current_cell_ref]['end'] = $this->Xls_row;
         $this->info = NM_charset_to_utf8($this->info);
         if ($this->Use_phpspreadsheet) {
             $this->Nm_ActiveSheet->setCellValueExplicit($current_cell_ref . $this->Xls_row, $this->info, \PhpOffice\PhpSpreadsheet\Cell\DataType::TYPE_STRING);
         }
         else {
             $this->Nm_ActiveSheet->setCellValueExplicit($current_cell_ref . $this->Xls_row, $this->info, PHPExcel_Cell_DataType::TYPE_STRING);
         }
         $this->Xls_col++;
   }
   //----- estado
   function NM_export_estado()
   {
         $current_cell_ref = $this->calc_cell($this->Xls_col);
         if (!isset($this->NM_ctrl_style[$current_cell_ref])) {
             $this->NM_ctrl_style[$current_cell_ref]['ini'] = $this->Xls_row;
             $this->NM_ctrl_style[$current_cell_ref]['align'] = "CENTER"; 
         }
         $this->NM_ctrl_style[$current_cell_ref]['end'] = $this->Xls_row;
         $this->estado = NM_charset_to_utf8($this->estado);
         if ($this->Use_phpspreadsheet) {
             $this->Nm_ActiveSheet->setCellValueExplicit($current_cell_ref . $this->Xls_row, $this->estado, \PhpOffice\PhpSpreadsheet\Cell\DataType::TYPE_STRING);
         }
         else {
             $this->Nm_ActiveSheet->setCellValueExplicit($current_cell_ref . $this->Xls_row, $this->estado, PHPExcel_Cell_DataType::TYPE_STRING);
         }
         $this->Xls_col++;
   }
   //----- historia
   function NM_export_historia()
   {
         $current_cell_ref = $this->calc_cell($this->Xls_col);
         if (!isset($this->NM_ctrl_style[$current_cell_ref])) {
             $this->NM_ctrl_style[$current_cell_ref]['ini'] = $this->Xls_row;
             $this->NM_ctrl_style[$current_cell_ref]['align'] = "CENTER"; 
         }
         $this->NM_ctrl_style[$current_cell_ref]['end'] = $this->Xls_row;
         $this->historia = NM_charset_to_utf8($this->historia);
         if ($this->Use_phpspreadsheet) {
             $this->Nm_ActiveSheet->setCellValueExplicit($current_cell_ref . $this->Xls_row, $this->historia, \PhpOffice\PhpSpreadsheet\Cell\DataType::TYPE_STRING);
         }
         else {
             $this->Nm_ActiveSheet->setCellValueExplicit($current_cell_ref . $this->Xls_row, $this->historia, PHPExcel_Cell_DataType::TYPE_STRING);
         }
         $this->Xls_col++;
   }
   //----- ordenes
   function NM_export_ordenes()
   {
         $current_cell_ref = $this->calc_cell($this->Xls_col);
         if (!isset($this->NM_ctrl_style[$current_cell_ref])) {
             $this->NM_ctrl_style[$current_cell_ref]['ini'] = $this->Xls_row;
             $this->NM_ctrl_style[$current_cell_ref]['align'] = "CENTER"; 
         }
         $this->NM_ctrl_style[$current_cell_ref]['end'] = $this->Xls_row;
         $this->ordenes = NM_charset_to_utf8($this->ordenes);
         if ($this->Use_phpspreadsheet) {
             $this->Nm_ActiveSheet->setCellValueExplicit($current_cell_ref . $this->Xls_row, $this->ordenes, \PhpOffice\PhpSpreadsheet\Cell\DataType::TYPE_STRING);
         }
         else {
             $this->Nm_ActiveSheet->setCellValueExplicit($current_cell_ref . $this->Xls_row, $this->ordenes, PHPExcel_Cell_DataType::TYPE_STRING);
         }
         $this->Xls_col++;
   }
   //----- certificado
   function NM_export_certificado()
   {
         $current_cell_ref = $this->calc_cell($this->Xls_col);
         if (!isset($this->NM_ctrl_style[$current_cell_ref])) {
             $this->NM_ctrl_style[$current_cell_ref]['ini'] = $this->Xls_row;
             $this->NM_ctrl_style[$current_cell_ref]['align'] = "CENTER"; 
         }
         $this->NM_ctrl_style[$current_cell_ref]['end'] = $this->Xls_row;
         $this->certificado = NM_charset_to_utf8($this->certificado);
         if ($this->Use_phpspreadsheet) {
             $this->Nm_ActiveSheet->setCellValueExplicit($current_cell_ref . $this->Xls_row, $this->certificado, \PhpOffice\PhpSpreadsheet\Cell\DataType::TYPE_STRING);
         }
         else {
             $this->Nm_ActiveSheet->setCellValueExplicit($current_cell_ref . $this->Xls_row, $this->certificado, PHPExcel_Cell_DataType::TYPE_STRING);
         }
         $this->Xls_col++;
   }
   //----- audiometria
   function NM_export_audiometria()
   {
         $current_cell_ref = $this->calc_cell($this->Xls_col);
         if (!isset($this->NM_ctrl_style[$current_cell_ref])) {
             $this->NM_ctrl_style[$current_cell_ref]['ini'] = $this->Xls_row;
             $this->NM_ctrl_style[$current_cell_ref]['align'] = "CENTER"; 
         }
         $this->NM_ctrl_style[$current_cell_ref]['end'] = $this->Xls_row;
         $this->audiometria = NM_charset_to_utf8($this->audiometria);
         if ($this->Use_phpspreadsheet) {
             $this->Nm_ActiveSheet->setCellValueExplicit($current_cell_ref . $this->Xls_row, $this->audiometria, \PhpOffice\PhpSpreadsheet\Cell\DataType::TYPE_STRING);
         }
         else {
             $this->Nm_ActiveSheet->setCellValueExplicit($current_cell_ref . $this->Xls_row, $this->audiometria, PHPExcel_Cell_DataType::TYPE_STRING);
         }
         $this->Xls_col++;
   }
   //----- espirometria
   function NM_export_espirometria()
   {
         $current_cell_ref = $this->calc_cell($this->Xls_col);
         if (!isset($this->NM_ctrl_style[$current_cell_ref])) {
             $this->NM_ctrl_style[$current_cell_ref]['ini'] = $this->Xls_row;
             $this->NM_ctrl_style[$current_cell_ref]['align'] = "CENTER"; 
         }
         $this->NM_ctrl_style[$current_cell_ref]['end'] = $this->Xls_row;
         $this->espirometria = NM_charset_to_utf8($this->espirometria);
         if ($this->Use_phpspreadsheet) {
             $this->Nm_ActiveSheet->setCellValueExplicit($current_cell_ref . $this->Xls_row, $this->espirometria, \PhpOffice\PhpSpreadsheet\Cell\DataType::TYPE_STRING);
         }
         else {
             $this->Nm_ActiveSheet->setCellValueExplicit($current_cell_ref . $this->Xls_row, $this->espirometria, PHPExcel_Cell_DataType::TYPE_STRING);
         }
         $this->Xls_col++;
   }
   //----- optometria
   function NM_export_optometria()
   {
         $current_cell_ref = $this->calc_cell($this->Xls_col);
         if (!isset($this->NM_ctrl_style[$current_cell_ref])) {
             $this->NM_ctrl_style[$current_cell_ref]['ini'] = $this->Xls_row;
             $this->NM_ctrl_style[$current_cell_ref]['align'] = "CENTER"; 
         }
         $this->NM_ctrl_style[$current_cell_ref]['end'] = $this->Xls_row;
         $this->optometria = NM_charset_to_utf8($this->optometria);
         if ($this->Use_phpspreadsheet) {
             $this->Nm_ActiveSheet->setCellValueExplicit($current_cell_ref . $this->Xls_row, $this->optometria, \PhpOffice\PhpSpreadsheet\Cell\DataType::TYPE_STRING);
         }
         else {
             $this->Nm_ActiveSheet->setCellValueExplicit($current_cell_ref . $this->Xls_row, $this->optometria, PHPExcel_Cell_DataType::TYPE_STRING);
         }
         $this->Xls_col++;
   }
   //----- enlace_agenda
   function NM_sub_cons_enlace_agenda()
   {
         $this->enlace_agenda = NM_charset_to_utf8($this->enlace_agenda);
         $this->arr_export['lines'][$this->Xls_row][$this->Xls_col]['data']   = $this->enlace_agenda;
         $this->arr_export['lines'][$this->Xls_row][$this->Xls_col]['align']  = "center";
         $this->arr_export['lines'][$this->Xls_row][$this->Xls_col]['type']   = "char";
         $this->arr_export['lines'][$this->Xls_row][$this->Xls_col]['format'] = "";
         $this->Xls_col++;
   }
   //----- start_date
   function NM_sub_cons_start_date()
   {
      if (!empty($this->start_date))
      {
         $conteudo_x =  $this->start_date;
         nm_conv_limpa_dado($conteudo_x, "");
         if (is_numeric($conteudo_x) && $conteudo_x > 0) 
         { 
             $this->nm_data->SetaData($this->start_date, "");
             $this->start_date = $this->nm_data->FormataSaida($this->nm_data->FormatRegion("DT", "ddmmaaaa"));
         } 
      }
         $this->start_date = NM_charset_to_utf8($this->start_date);
         $this->arr_export['lines'][$this->Xls_row][$this->Xls_col]['data']   = $this->start_date;
         $this->arr_export['lines'][$this->Xls_row][$this->Xls_col]['align']  = "center";
         $this->arr_export['lines'][$this->Xls_row][$this->Xls_col]['type']   = "char";
         $this->arr_export['lines'][$this->Xls_row][$this->Xls_col]['format'] = "";
         $this->Xls_col++;
   }
   //----- hora_cita
   function NM_sub_cons_hora_cita()
   {
         $this->hora_cita = NM_charset_to_utf8($this->hora_cita);
         $this->arr_export['lines'][$this->Xls_row][$this->Xls_col]['data']   = $this->hora_cita;
         $this->arr_export['lines'][$this->Xls_row][$this->Xls_col]['align']  = "center";
         $this->arr_export['lines'][$this->Xls_row][$this->Xls_col]['type']   = "char";
         $this->arr_export['lines'][$this->Xls_row][$this->Xls_col]['format'] = "";
         $this->Xls_col++;
   }
   //----- tipo_servicio
   function NM_sub_cons_tipo_servicio()
   {
         $this->tipo_servicio = NM_charset_to_utf8($this->tipo_servicio);
         $this->arr_export['lines'][$this->Xls_row][$this->Xls_col]['data']   = $this->tipo_servicio;
         $this->arr_export['lines'][$this->Xls_row][$this->Xls_col]['align']  = "center";
         $this->arr_export['lines'][$this->Xls_row][$this->Xls_col]['type']   = "char";
         $this->arr_export['lines'][$this->Xls_row][$this->Xls_col]['format'] = "";
         $this->Xls_col++;
   }
   //----- name_medico
   function NM_sub_cons_name_medico()
   {
         $this->name_medico = html_entity_decode($this->name_medico, ENT_COMPAT, $_SESSION['scriptcase']['charset']);
         $this->name_medico = strip_tags($this->name_medico);
         $this->name_medico = NM_charset_to_utf8($this->name_medico);
         $this->arr_export['lines'][$this->Xls_row][$this->Xls_col]['data']   = $this->name_medico;
         $this->arr_export['lines'][$this->Xls_row][$this->Xls_col]['align']  = "left";
         $this->arr_export['lines'][$this->Xls_row][$this->Xls_col]['type']   = "char";
         $this->arr_export['lines'][$this->Xls_row][$this->Xls_col]['format'] = "";
         $this->Xls_col++;
   }
   //----- name_paciente
   function NM_sub_cons_name_paciente()
   {
         $this->name_paciente = NM_charset_to_utf8($this->name_paciente);
         $this->arr_export['lines'][$this->Xls_row][$this->Xls_col]['data']   = $this->name_paciente;
         $this->arr_export['lines'][$this->Xls_row][$this->Xls_col]['align']  = "left";
         $this->arr_export['lines'][$this->Xls_row][$this->Xls_col]['type']   = "char";
         $this->arr_export['lines'][$this->Xls_row][$this->Xls_col]['format'] = "";
         $this->Xls_col++;
   }
   //----- mail
   function NM_sub_cons_mail()
   {
         $this->mail = NM_charset_to_utf8($this->mail);
         $this->arr_export['lines'][$this->Xls_row][$this->Xls_col]['data']   = $this->mail;
         $this->arr_export['lines'][$this->Xls_row][$this->Xls_col]['align']  = "center";
         $this->arr_export['lines'][$this->Xls_row][$this->Xls_col]['type']   = "char";
         $this->arr_export['lines'][$this->Xls_row][$this->Xls_col]['format'] = "";
         $this->Xls_col++;
   }
   //----- enviar_mail
   function NM_sub_cons_enviar_mail()
   {
         $this->enviar_mail = NM_charset_to_utf8($this->enviar_mail);
         $this->arr_export['lines'][$this->Xls_row][$this->Xls_col]['data']   = $this->enviar_mail;
         $this->arr_export['lines'][$this->Xls_row][$this->Xls_col]['align']  = "center";
         $this->arr_export['lines'][$this->Xls_row][$this->Xls_col]['type']   = "char";
         $this->arr_export['lines'][$this->Xls_row][$this->Xls_col]['format'] = "";
         $this->Xls_col++;
   }
   //----- firma
   function NM_sub_cons_firma()
   {
         $this->firma = NM_charset_to_utf8($this->firma);
         $this->arr_export['lines'][$this->Xls_row][$this->Xls_col]['data']   = $this->firma;
         $this->arr_export['lines'][$this->Xls_row][$this->Xls_col]['align']  = "center";
         $this->arr_export['lines'][$this->Xls_row][$this->Xls_col]['type']   = "char";
         $this->arr_export['lines'][$this->Xls_row][$this->Xls_col]['format'] = "";
         $this->Xls_col++;
   }
   //----- hora_label
   function NM_sub_cons_hora_label()
   {
         $this->hora_label = NM_charset_to_utf8($this->hora_label);
         $this->arr_export['lines'][$this->Xls_row][$this->Xls_col]['data']   = $this->hora_label;
         $this->arr_export['lines'][$this->Xls_row][$this->Xls_col]['align']  = "center";
         $this->arr_export['lines'][$this->Xls_row][$this->Xls_col]['type']   = "char";
         $this->arr_export['lines'][$this->Xls_row][$this->Xls_col]['format'] = "";
         $this->Xls_col++;
   }
   //----- info
   function NM_sub_cons_info()
   {
         $this->info = NM_charset_to_utf8($this->info);
         $this->arr_export['lines'][$this->Xls_row][$this->Xls_col]['data']   = $this->info;
         $this->arr_export['lines'][$this->Xls_row][$this->Xls_col]['align']  = "center";
         $this->arr_export['lines'][$this->Xls_row][$this->Xls_col]['type']   = "char";
         $this->arr_export['lines'][$this->Xls_row][$this->Xls_col]['format'] = "";
         $this->Xls_col++;
   }
   //----- estado
   function NM_sub_cons_estado()
   {
         $this->estado = NM_charset_to_utf8($this->estado);
         $this->arr_export['lines'][$this->Xls_row][$this->Xls_col]['data']   = $this->estado;
         $this->arr_export['lines'][$this->Xls_row][$this->Xls_col]['align']  = "center";
         $this->arr_export['lines'][$this->Xls_row][$this->Xls_col]['type']   = "char";
         $this->arr_export['lines'][$this->Xls_row][$this->Xls_col]['format'] = "";
         $this->Xls_col++;
   }
   //----- historia
   function NM_sub_cons_historia()
   {
         $this->historia = NM_charset_to_utf8($this->historia);
         $this->arr_export['lines'][$this->Xls_row][$this->Xls_col]['data']   = $this->historia;
         $this->arr_export['lines'][$this->Xls_row][$this->Xls_col]['align']  = "center";
         $this->arr_export['lines'][$this->Xls_row][$this->Xls_col]['type']   = "char";
         $this->arr_export['lines'][$this->Xls_row][$this->Xls_col]['format'] = "";
         $this->Xls_col++;
   }
   //----- ordenes
   function NM_sub_cons_ordenes()
   {
         $this->ordenes = NM_charset_to_utf8($this->ordenes);
         $this->arr_export['lines'][$this->Xls_row][$this->Xls_col]['data']   = $this->ordenes;
         $this->arr_export['lines'][$this->Xls_row][$this->Xls_col]['align']  = "center";
         $this->arr_export['lines'][$this->Xls_row][$this->Xls_col]['type']   = "char";
         $this->arr_export['lines'][$this->Xls_row][$this->Xls_col]['format'] = "";
         $this->Xls_col++;
   }
   //----- certificado
   function NM_sub_cons_certificado()
   {
         $this->certificado = NM_charset_to_utf8($this->certificado);
         $this->arr_export['lines'][$this->Xls_row][$this->Xls_col]['data']   = $this->certificado;
         $this->arr_export['lines'][$this->Xls_row][$this->Xls_col]['align']  = "center";
         $this->arr_export['lines'][$this->Xls_row][$this->Xls_col]['type']   = "char";
         $this->arr_export['lines'][$this->Xls_row][$this->Xls_col]['format'] = "";
         $this->Xls_col++;
   }
   //----- audiometria
   function NM_sub_cons_audiometria()
   {
         $this->audiometria = NM_charset_to_utf8($this->audiometria);
         $this->arr_export['lines'][$this->Xls_row][$this->Xls_col]['data']   = $this->audiometria;
         $this->arr_export['lines'][$this->Xls_row][$this->Xls_col]['align']  = "center";
         $this->arr_export['lines'][$this->Xls_row][$this->Xls_col]['type']   = "char";
         $this->arr_export['lines'][$this->Xls_row][$this->Xls_col]['format'] = "";
         $this->Xls_col++;
   }
   //----- espirometria
   function NM_sub_cons_espirometria()
   {
         $this->espirometria = NM_charset_to_utf8($this->espirometria);
         $this->arr_export['lines'][$this->Xls_row][$this->Xls_col]['data']   = $this->espirometria;
         $this->arr_export['lines'][$this->Xls_row][$this->Xls_col]['align']  = "center";
         $this->arr_export['lines'][$this->Xls_row][$this->Xls_col]['type']   = "char";
         $this->arr_export['lines'][$this->Xls_row][$this->Xls_col]['format'] = "";
         $this->Xls_col++;
   }
   //----- optometria
   function NM_sub_cons_optometria()
   {
         $this->optometria = NM_charset_to_utf8($this->optometria);
         $this->arr_export['lines'][$this->Xls_row][$this->Xls_col]['data']   = $this->optometria;
         $this->arr_export['lines'][$this->Xls_row][$this->Xls_col]['align']  = "center";
         $this->arr_export['lines'][$this->Xls_row][$this->Xls_col]['type']   = "char";
         $this->arr_export['lines'][$this->Xls_row][$this->Xls_col]['format'] = "";
         $this->Xls_col++;
   }
   function xls_sub_cons_copy_label($row)
   {
       if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_grid_agenda_nueva']['nolabel']) || $_SESSION['sc_session'][$this->Ini->sc_page]['gs_grid_agenda_nueva']['nolabel'])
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
      unset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_grid_agenda_nueva']['xls_file']);
      if (is_file($this->Xls_f))
      {
          $_SESSION['sc_session'][$this->Ini->sc_page]['gs_grid_agenda_nueva']['xls_file'] = $this->Xls_f;
      }
      $path_doc_md5 = md5($this->Ini->path_imag_temp . "/" . $this->Arquivo);
      $_SESSION['sc_session'][$this->Ini->sc_page]['gs_grid_agenda_nueva'][$path_doc_md5][0] = $this->Ini->path_imag_temp . "/" . $this->Arquivo;
      $_SESSION['sc_session'][$this->Ini->sc_page]['gs_grid_agenda_nueva'][$path_doc_md5][1] = $this->Tit_doc;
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
      unset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_grid_agenda_nueva']['xls_file']);
      if (is_file($this->Xls_f))
      {
          $_SESSION['sc_session'][$this->Ini->sc_page]['gs_grid_agenda_nueva']['xls_file'] = $this->Xls_f;
      }
      $path_doc_md5 = md5($this->Ini->path_imag_temp . "/" . $this->Arquivo);
      $_SESSION['sc_session'][$this->Ini->sc_page]['gs_grid_agenda_nueva'][$path_doc_md5][0] = $this->Ini->path_imag_temp . "/" . $this->Arquivo;
      $_SESSION['sc_session'][$this->Ini->sc_page]['gs_grid_agenda_nueva'][$path_doc_md5][1] = $this->Tit_doc;
?>
<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN"
            "http://www.w3.org/TR/1999/REC-html401-19991224/loose.dtd">
<HTML<?php echo $_SESSION['scriptcase']['reg_conf']['html_dir'] ?>>
<HEAD>
 <TITLE><?php echo $this->Ini->Nm_lang['lang_othr_grid_title'] ?> gs_agenda_new :: Excel</TITLE>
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
<form name="Fdown" method="get" action="gs_grid_agenda_nueva_download.php" target="_blank" style="display: none"> 
<input type="hidden" name="script_case_init" value="<?php echo NM_encode_input($this->Ini->sc_page); ?>"> 
<input type="hidden" name="nm_tit_doc" value="gs_grid_agenda_nueva"> 
<input type="hidden" name="nm_name_doc" value="<?php echo $path_doc_md5 ?>"> 
</form>
<FORM name="F0" method=post action="./"> 
<INPUT type="hidden" name="script_case_init" value="<?php echo NM_encode_input($this->Ini->sc_page); ?>"> 
<INPUT type="hidden" name="nmgp_opcao" value="<?php echo NM_encode_input($_SESSION['sc_session'][$this->Ini->sc_page]['gs_grid_agenda_nueva']['xls_return']); ?>"> 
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
function BOOTSTRAP_MODAL($tipo_modal, $titulo_modal, $app_name, $modal_size, $height, $globales)
{
$_SESSION['scriptcase']['gs_grid_agenda_nueva']['contr_erro'] = 'on';
  
$frame_name = "frame_".$app_name;
$html_string = '
    <div class="'.$tipo_modal.'" id="modal_'.$app_name.'" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog modal'.$modal_size.'">
            <div class="modal-content">
                <div class="modal-header">
                    <h1 class="modal-title fs-5" id="exampleModalLabel">'.$titulo_modal.'</h1>
                    <button id="cerrar_modal_'.$app_name.'" type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <iframe src="" frameborder="0" id="'.$frame_name.'" width="100%" style="overflow:auto; height:'.$height.'px;"></iframe>
                </div>
            </div>
        </div>
    </div>';

    

return $html_string;




$_SESSION['scriptcase']['gs_grid_agenda_nueva']['contr_erro'] = 'off';
}
function CHECK_RECORD($check_table, $in_consulta, $in_control, $condicion)
{
$_SESSION['scriptcase']['gs_grid_agenda_nueva']['contr_erro'] = 'on';
  


$check_where = "consulta = '$in_consulta' AND control = '$in_control' AND $condicion"; 

$check_sql = 'SELECT *'
   . ' FROM '  . $check_table
   . ' WHERE ' . $check_where;
 
      $nm_select = $check_sql; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      if ($this->dataset = $this->Db->Execute($nm_select)) 
      { }
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->dataset = false;
          $this->dataset_erro = $this->Db->ErrorMsg();
      } 
;

if (false == $this->dataset )
{
	$resultado = 0;
}
elseif ($this->dataset->EOF)
{
	$resultado = 0;
}
else
{
	$resultado = 1;
}

return $resultado;
$_SESSION['scriptcase']['gs_grid_agenda_nueva']['contr_erro'] = 'off';
}
function MENSAJE_ESPECIALISTA($especialist)
{
$_SESSION['scriptcase']['gs_grid_agenda_nueva']['contr_erro'] = 'on';
  
$params = array(
'title' => '',
'type' => 'warning',
'showConfirmButton' => true,
'position' => 'top',
'toast' => true
);

	$this->nm_mens_alert[] = "Seleccione un especialista!";$this->nm_params_alert[] = $params;
$_SESSION['scriptcase']['gs_grid_agenda_nueva']['contr_erro'] = 'off';
}
function nombre_medico($id_medico)
{
$_SESSION['scriptcase']['gs_grid_agenda_nueva']['contr_erro'] = 'on';
  
	 
      $nm_select = "SELECT name, int_ext, nom_ext FROM sec_users WHERE login = '$this->id_medico'"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_name = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 $SCrx->fields[1] = str_replace(',', '.', $SCrx->fields[1]);
                 $SCrx->fields[2] = str_replace(',', '.', $SCrx->fields[2]);
                 $SCrx->fields[1] = (strpos(strtolower($SCrx->fields[1]), "e")) ? (float)$SCrx->fields[1] : $SCrx->fields[1];
                 $SCrx->fields[1] = (string)$SCrx->fields[1];
                 $SCrx->fields[2] = (strpos(strtolower($SCrx->fields[2]), "e")) ? (float)$SCrx->fields[2] : $SCrx->fields[2];
                 $SCrx->fields[2] = (string)$SCrx->fields[2];
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $this->ds_name[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_name = false;
          $this->ds_name_erro = $this->Db->ErrorMsg();
      } 
;
	$tipo_usuario = $this->ds_name[0][1];
	$id_empleado = $this->ds_name[0][0];
	$id_tercero = $this->ds_name[0][2];
	if(!empty($this->ds_name ))
	{
		switch($tipo_usuario)
		{
			case 0://empleados
				 
      $nm_select = "SELECT CONCAT(primer_nombre,\" \",segundo_nombre,\" \",primer_apellido,\" \",segundo_apellido), mail FROM empleados WHERE id_t = $id_empleado"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_nomempleado = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $this->ds_nomempleado[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_nomempleado = false;
          $this->ds_nomempleado_erro = $this->Db->ErrorMsg();
      } 
;
				$nombre_medico = strtoupper($this->ds_nomempleado[0][0]);
				break;
			case 1://externos
				 
      $nm_select = "SELECT razonsocial, email FROM terceros WHERE id = $id_tercero"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_nomexterno = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $this->ds_nomexterno[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_nomexterno = false;
          $this->ds_nomexterno_erro = $this->Db->ErrorMsg();
      } 
;
				$nombre_medico = strtoupper($this->ds_nomexterno[0][0]);
				break;
		}
	}
	else
	{
		$nombre_medico = "No definido";
	}
	return $nombre_medico;
$_SESSION['scriptcase']['gs_grid_agenda_nueva']['contr_erro'] = 'off';
}
function nombre_paciente($id_paciente){
$_SESSION['scriptcase']['gs_grid_agenda_nueva']['contr_erro'] = 'on';
  
	 
      $nm_select = "SELECT CONCAT(primer_nom,\" \",segundo_nom,\" \",primer_apell,\" \",segundo_apell) FROM clientes WHERE id_cliente = $id_paciente"; 
      $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_select; 
      $_SESSION['scriptcase']['sc_sql_ult_conexao'] = ''; 
      $this->ds_paciente = array();
      if ($SCrx = $this->Db->Execute($nm_select)) 
      { 
          $SCy = 0; 
          $nm_count = $SCrx->FieldCount();
          while (!$SCrx->EOF)
          { 
                 for ($SCx = 0; $SCx < $nm_count; $SCx++)
                 { 
                        $this->ds_paciente[$SCy] [$SCx] = $SCrx->fields[$SCx];
                 }
                 $SCy++; 
                 $SCrx->MoveNext();
          } 
          $SCrx->Close();
      } 
      elseif (isset($GLOBALS["NM_ERRO_IBASE"]) && $GLOBALS["NM_ERRO_IBASE"] != 1)  
      { 
          $this->ds_paciente = false;
          $this->ds_paciente_erro = $this->Db->ErrorMsg();
      } 
;
	$this->nombre_pac = strtoupper($this->ds_paciente[0][0]);
	return $this->nombre_pac;
$_SESSION['scriptcase']['gs_grid_agenda_nueva']['contr_erro'] = 'off';
}
}

?>
