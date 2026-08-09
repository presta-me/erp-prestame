<?php

if (!isset($this->NM_ajax_info['param']['buffer_output']) || !$this->NM_ajax_info['param']['buffer_output'])
{
    $sOBContents = ob_get_contents();
    ob_end_clean();
}

header("X-XSS-Protection: 1; mode=block");
header("X-Frame-Options: SAMEORIGIN");

?>
<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN"
            "http://www.w3.org/TR/1999/REC-html401-19991224/loose.dtd">

<html<?php echo $_SESSION['scriptcase']['reg_conf']['html_dir'] ?>>
<HEAD>
 <TITLE><?php if ('novo' == $this->nmgp_opcao) { echo strip_tags("" . $this->Ini->Nm_lang['lang_othr_frmi_titl'] . " - Pacientes"); } else { echo strip_tags("" . $this->Ini->Nm_lang['lang_othr_frmu_titl'] . " - Pacientes"); } ?></TITLE>
 <META http-equiv="Content-Type" content="text/html; charset=<?php echo $_SESSION['scriptcase']['charset_html'] ?>" />
 <META http-equiv="Expires" content="Fri, Jan 01 1900 00:00:00 GMT" />
 <META http-equiv="Last-Modified" content="<?php echo gmdate('D, d M Y H:i:s') ?> GMT" />
 <META http-equiv="Cache-Control" content="no-store, no-cache, must-revalidate" />
 <META http-equiv="Cache-Control" content="post-check=0, pre-check=0" />
 <META http-equiv="Pragma" content="no-cache" />
 <link rel="shortcut icon" href="../_lib/img/scriptcase__NM__ico__NM__favicon.ico">
<?php

if (isset($_SESSION['scriptcase']['device_mobile']) && $_SESSION['scriptcase']['device_mobile'] && $_SESSION['scriptcase']['display_mobile'])
{
?>
 <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=0" />
<?php
}

?>
 <link rel="stylesheet" href="<?php echo $this->Ini->path_prod ?>/third/jquery_plugin/thickbox/thickbox.css" type="text/css" media="screen" />
 <SCRIPT type="text/javascript">
  var sc_pathToTB = '<?php echo $this->Ini->path_prod ?>/third/jquery_plugin/thickbox/';
  var sc_tbLangClose = "<?php echo html_entity_decode($this->Ini->Nm_lang["lang_tb_close"], ENT_COMPAT, $_SESSION["scriptcase"]["charset"]) ?>";
  var sc_tbLangEsc = "<?php echo html_entity_decode($this->Ini->Nm_lang["lang_tb_esc"], ENT_COMPAT, $_SESSION["scriptcase"]["charset"]) ?>";
  var sc_userSweetAlertDisplayed = false;
 </SCRIPT>
 <SCRIPT type="text/javascript">
  var sc_blockCol = '<?php echo $this->Ini->Block_img_col; ?>';
  var sc_blockExp = '<?php echo $this->Ini->Block_img_exp; ?>';
  var sc_ajaxBg = '<?php echo $this->Ini->Color_bg_ajax; ?>';
  var sc_ajaxBordC = '<?php echo $this->Ini->Border_c_ajax; ?>';
  var sc_ajaxBordS = '<?php echo $this->Ini->Border_s_ajax; ?>';
  var sc_ajaxBordW = '<?php echo $this->Ini->Border_w_ajax; ?>';
  var sc_ajaxMsgTime = 2;
  var sc_img_status_ok = '<?php echo $this->Ini->path_icones; ?>/<?php echo $this->Ini->Img_status_ok; ?>';
  var sc_img_status_err = '<?php echo $this->Ini->path_icones; ?>/<?php echo $this->Ini->Img_status_err; ?>';
  var sc_css_status = '<?php echo $this->Ini->Css_status; ?>';
  var sc_css_status_pwd_box = '<?php echo $this->Ini->Css_status_pwd_box; ?>';
  var sc_css_status_pwd_text = '<?php echo $this->Ini->Css_status_pwd_text; ?>';
  var sc_img_mupload_pending = '<?php echo $this->Ini->path_icones; ?>/<?php echo $this->Ini->Img_mupload_pending; ?>';
  var sc_img_mupload_finished = '<?php echo $this->Ini->path_icones; ?>/<?php echo $this->Ini->Img_mupload_finished; ?>';
 </SCRIPT>
        <SCRIPT type="text/javascript" src="../_lib/lib/js/jquery-3.6.0.min.js"></SCRIPT>
<input type="hidden" id="sc-mobile-lock" value='true' />
 <SCRIPT type="text/javascript" src="<?php echo $this->Ini->path_prod; ?>/third/jquery/js/jquery-ui.js"></SCRIPT>
 <link rel="stylesheet" href="<?php echo $this->Ini->path_prod ?>/third/jquery/css/smoothness/jquery-ui.css" type="text/css" media="screen" />
 <link rel="stylesheet" type="text/css" href="<?php echo $this->Ini->path_link ?>_lib/css/<?php echo $this->Ini->str_schema_all ?>_sweetalert.css" />
 <SCRIPT type="text/javascript" src="<?php echo $this->Ini->path_prod; ?>/third/sweetalert/sweetalert2.all.min.js"></SCRIPT>
 <SCRIPT type="text/javascript" src="<?php echo $this->Ini->path_prod; ?>/third/sweetalert/polyfill.min.js"></SCRIPT>
 <script type="text/javascript" src="<?php echo $this->Ini->url_lib_js ?>frameControl.js"></script>
 <SCRIPT type="text/javascript" src="<?php echo $this->Ini->url_lib_js; ?>jquery.iframe-transport.js"></SCRIPT>
 <SCRIPT type="text/javascript" src="<?php echo $this->Ini->url_lib_js; ?>jquery.fileupload.js"></SCRIPT>
 <SCRIPT type="text/javascript" src="<?php echo $this->Ini->path_prod; ?>/third/jquery_plugin/malsup-blockui/jquery.blockUI.js"></SCRIPT>
 <SCRIPT type="text/javascript" src="<?php echo $this->Ini->path_prod; ?>/third/jquery_plugin/thickbox/thickbox-compressed.js"></SCRIPT>
<style type="text/css">
.sc-button-image.disabled {
	opacity: 0.25
}
.sc-button-image.disabled img {
	cursor: default !important
}
</style>
 <style type="text/css">
  .fileinput-button-padding {
   padding: 3px 10px !important;
  }
  .fileinput-button {
   position: relative;
   overflow: hidden;
   float: left;
   margin-right: 4px;
  }
  .fileinput-button input {
   position: absolute;
   top: 0;
   right: 0;
   margin: 0;
   border: solid transparent;
   border-width: 0 0 100px 200px;
   opacity: 0;
   filter: alpha(opacity=0);
   -moz-transform: translate(-300px, 0) scale(4);
   direction: ltr;
   cursor: pointer;
  }
 </style>
<?php
$miniCalendarFA = $this->jqueryFAFile('calendar');
if ('' != $miniCalendarFA) {
?>
<style type="text/css">
.css_read_off_fecha_ingreso button {
	background-color: transparent;
	border: 0;
	padding: 0
}
.css_read_off_fecha_nacimiento button {
	background-color: transparent;
	border: 0;
	padding: 0
}
.css_read_off_exp_licencia button {
	background-color: transparent;
	border: 0;
	padding: 0
}
.css_read_off_vence_licencia button {
	background-color: transparent;
	border: 0;
	padding: 0
}
</style>
<?php
}
?>
<style type="text/css">
	.sc.switch {
		position: relative;
		display: inline-flex;
	}

	.sc.switch span {
		display: inline-block;
		margin-right: 5px;
	}

	.sc.switch span {
		background: #DFDFDF;
		width: 22px;
		height: 14px;
		display: block;
		position: relative;
		top: 0px;
		left: 0;
		border-radius: 15px;
		padding: 0 3px;
		transition: all .2s linear;
		box-shadow: 0px 0px 2px rgba(164, 164, 164, 0.8) inset;
	}

	.sc.switch span:before {
		content: '\2713';
		display: inline-block;
		color: white;
		font-size: 10px;
		z-index: 0;
		position: absolute;
		top: 0;
		left: 4px;
	}

	.sc.switch span:after {
		content: '';
		background: white;
		width: 12px;
		height: 12px;
		display: block;
		position: absolute;
		top: 1px;
		left: 1px;
		border-radius: 15px;
		transition: all .2s linear;
		z-index: 1;
	}

	.sc.switch input {
		margin-right: 10px;
		cursor: pointer;
		z-index: 2;
		position: absolute;
		left: 0;
		top: 0;
		width: 100%;
		height: 100%;
		opacity: 0;
		margin: 0;
		padding: 0;
	}

	.sc.switch input:disabled + span {
		opacity: 0.35;
	}

	.sc.switch input:checked + span {
		background: #66AFE9;
	}

	.sc.switch input:checked + span:after {
		left: calc(100% - 1px);
		transform: translateX(-100%);
	}

	.sc.radio {
		position: relative;
		display: inline-flex;
	}

	.sc.radio span {
		display: inline-block;
		margin-right: 5px;
	}

	.sc.radio span {
		background: #ffffff;
		border: 1px solid #66AFE9;
		width: 12px;
		height: 12px;
		display: block;
		position: relative;
		top: 0px;
		left: 0;
		border-radius: 15px;
		transition: all .2s;
		box-shadow: 0px 0px 2px rgba(164, 164, 164, 0.8) inset;
	}

	.sc.radio span:after {
		content: '';
		background: #66AFE9;
		width: 12px;
		height: 12px;
		display: block;
		position: absolute;
		top: 0;
		left: 0;
		border-radius: 15px;
		transition: all .2s;
		z-index: 1;
		transform: scale(0);
	}

	.sc.radio input {
		cursor: pointer;
		z-index: 2;
		position: absolute;
		left: 0;
		top: 0;
		width: 100%;
		height: 100%;
		opacity: 0;
		margin: 0;
		padding: 0;
	}

	.sc.radio input:disabled + span {
		opacity: 0.35;
	}

	.sc.radio input:checked + span {
		background: #66AFE9;
	}

	.sc.radio input:checked + span:after {
		transform: translateX(-100%);
		transform: scale(1);
	}
</style>
<link rel="stylesheet" href="<?php echo $this->Ini->path_prod ?>/third/jquery_plugin/select2/css/select2.min.css" type="text/css" />
<script type="text/javascript" src="<?php echo $this->Ini->path_prod ?>/third/jquery_plugin/select2/js/select2.full.min.js"></script>
 <SCRIPT type="text/javascript" src="<?php echo $this->Ini->url_lib_js; ?>scInput.js"></SCRIPT>
 <SCRIPT type="text/javascript" src="<?php echo $this->Ini->url_lib_js; ?>jquery.scInput.js"></SCRIPT>
 <SCRIPT type="text/javascript" src="<?php echo $this->Ini->url_lib_js; ?>jquery.scInput2.js"></SCRIPT>
 <SCRIPT type="text/javascript" src="<?php echo $this->Ini->url_lib_js; ?>jquery.fieldSelection.js"></SCRIPT>
 <?php
 if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_pacientes_mob']['embutida_pdf']))
 {
 ?>
 <link rel="stylesheet" type="text/css" href="<?php echo $this->Ini->path_link ?>_lib/css/<?php echo $this->Ini->str_schema_all ?>_form.css" />
 <link rel="stylesheet" type="text/css" href="<?php echo $this->Ini->path_link ?>_lib/css/<?php echo $this->Ini->str_schema_all ?>_form<?php echo $_SESSION['scriptcase']['reg_conf']['css_dir'] ?>.css" />
  <?php 
  if(isset($this->Ini->str_google_fonts) && !empty($this->Ini->str_google_fonts)) 
  { 
  ?> 
  <link href="<?php echo $this->Ini->str_google_fonts ?>" rel="stylesheet" /> 
  <?php 
  } 
  ?> 
 <link rel="stylesheet" type="text/css" href="<?php echo $this->Ini->path_link ?>_lib/css/<?php echo $this->Ini->str_schema_all ?>_appdiv.css" /> 
 <link rel="stylesheet" type="text/css" href="<?php echo $this->Ini->path_link ?>_lib/css/<?php echo $this->Ini->str_schema_all ?>_appdiv<?php echo $_SESSION['scriptcase']['reg_conf']['css_dir'] ?>.css" /> 
 <link rel="stylesheet" type="text/css" href="<?php echo $this->Ini->path_link ?>_lib/css/<?php echo $this->Ini->str_schema_all ?>_tab.css" />
 <link rel="stylesheet" type="text/css" href="<?php echo $this->Ini->path_link ?>_lib/css/<?php echo $this->Ini->str_schema_all ?>_tab<?php echo $_SESSION['scriptcase']['reg_conf']['css_dir'] ?>.css" />
 <link rel="stylesheet" type="text/css" href="<?php echo $this->Ini->path_link ?>_lib/buttons/<?php echo $this->Ini->Str_btn_form . '/' . $this->Ini->Str_btn_form ?>.css" />
 <link rel="stylesheet" type="text/css" href="<?php echo $this->Ini->path_prod; ?>/third/font-awesome/css/all.min.css" />
 <link rel="stylesheet" type="text/css" href="<?php echo $this->Ini->path_link ?>_lib/css/<?php echo $this->Ini->str_schema_all ?>_calendar.css" />
 <link rel="stylesheet" type="text/css" href="<?php echo $this->Ini->path_link ?>_lib/css/<?php echo $this->Ini->str_schema_all ?>_calendar<?php echo $_SESSION['scriptcase']['reg_conf']['css_dir'] ?>.css" />
 <link rel="stylesheet" type="text/css" href="<?php echo $this->Ini->path_link ?>_lib/css/<?php echo $this->Ini->str_schema_all ?>_progressbar.css" />
 <link rel="stylesheet" type="text/css" href="<?php echo $this->Ini->path_link ?>_lib/css/<?php echo $this->Ini->str_schema_all ?>_progressbar<?php echo $_SESSION['scriptcase']['reg_conf']['css_dir'] ?>.css" />
<?php
   include_once("../_lib/css/" . $this->Ini->str_schema_all . "_tab.php");
 }
?>
 <link rel="stylesheet" type="text/css" href="<?php echo $this->Ini->path_link ?>gs_form_pacientes/gs_form_pacientes_<?php echo strtolower($_SESSION['scriptcase']['reg_conf']['css_dir']) ?>.css" />

<script>
var scFocusFirstErrorField = false;
var scFocusFirstErrorName  = "<?php echo $this->scFormFocusErrorName; ?>";
</script>

<?php
include_once("gs_form_pacientes_mob_sajax_js.php");
?>
<script type="text/javascript">
if (document.getElementById("id_error_display_fixed"))
{
 scCenterFixedElement("id_error_display_fixed");
}
var posDispLeft = 0;
var posDispTop = 0;
var Nm_Proc_Atualiz = false;
function findPos(obj)
{
 var posCurLeft = posCurTop = 0;
 if (obj.offsetParent)
 {
  posCurLeft = obj.offsetLeft
  posCurTop = obj.offsetTop
  while (obj = obj.offsetParent)
  {
   posCurLeft += obj.offsetLeft
   posCurTop += obj.offsetTop
  }
 }
 posDispLeft = posCurLeft - 10;
 posDispTop = posCurTop + 30;
}
var Nav_permite_ret = "<?php if ($this->Nav_permite_ret) { echo 'S'; } else { echo 'N'; } ?>";
var Nav_permite_ava = "<?php if ($this->Nav_permite_ava) { echo 'S'; } else { echo 'N'; } ?>";
var Nav_binicio     = "<?php echo $this->arr_buttons['binicio']['type']; ?>";
var Nav_bavanca     = "<?php echo $this->arr_buttons['bavanca']['type']; ?>";
var Nav_bretorna    = "<?php echo $this->arr_buttons['bretorna']['type']; ?>";
var Nav_bfinal      = "<?php echo $this->arr_buttons['bfinal']['type']; ?>";
function nav_atualiza(str_ret, str_ava, str_pos)
{
<?php
 if (isset($this->NM_btn_navega) && 'N' == $this->NM_btn_navega)
 {
     echo " return;";
 }
 else
 {
?>
 if ('S' == str_ret)
 {
<?php
    if ($this->nmgp_botoes['first'] == "on")
    {
?>
       $("#sc_b_ini_" + str_pos).prop("disabled", false).removeClass("disabled");
<?php
    }
    if ($this->nmgp_botoes['back'] == "on")
    {
?>
       $("#sc_b_ret_" + str_pos).prop("disabled", false).removeClass("disabled");
<?php
    }
?>
 }
 else
 {
<?php
    if ($this->nmgp_botoes['first'] == "on")
    {
?>
       $("#sc_b_ini_" + str_pos).prop("disabled", true).addClass("disabled");
<?php
    }
    if ($this->nmgp_botoes['back'] == "on")
    {
?>
       $("#sc_b_ret_" + str_pos).prop("disabled", true).addClass("disabled");
<?php
    }
?>
 }
 if ('S' == str_ava)
 {
<?php
    if ($this->nmgp_botoes['last'] == "on")
    {
?>
       $("#sc_b_fim_" + str_pos).prop("disabled", false).removeClass("disabled");
<?php
    }
    if ($this->nmgp_botoes['forward'] == "on")
    {
?>
       $("#sc_b_avc_" + str_pos).prop("disabled", false).removeClass("disabled");
<?php
    }
?>
 }
 else
 {
<?php
    if ($this->nmgp_botoes['last'] == "on")
    {
?>
       $("#sc_b_fim_" + str_pos).prop("disabled", true).addClass("disabled");
<?php
    }
    if ($this->nmgp_botoes['forward'] == "on")
    {
?>
       $("#sc_b_avc_" + str_pos).prop("disabled", true).addClass("disabled");
<?php
    }
?>
 }
<?php
  }
?>
}
function nav_liga_img()
{
 sExt = sImg.substr(sImg.length - 4);
 sImg = sImg.substr(0, sImg.length - 4);
 if ('_off' == sImg.substr(sImg.length - 4))
 {
  sImg = sImg.substr(0, sImg.length - 4);
 }
 sImg += sExt;
}
function nav_desliga_img()
{
 sExt = sImg.substr(sImg.length - 4);
 sImg = sImg.substr(0, sImg.length - 4);
 if ('_off' != sImg.substr(sImg.length - 4))
 {
  sImg += '_off';
 }
 sImg += sExt;
}
function summary_atualiza(reg_ini, reg_qtd, reg_tot)
{
    nm_sumario = "[<?php echo substr($this->Ini->Nm_lang['lang_othr_smry_info'], strpos($this->Ini->Nm_lang['lang_othr_smry_info'], "?final?")) ?>]";
    nm_sumario = nm_sumario.replace("?final?", reg_qtd);
    nm_sumario = nm_sumario.replace("?total?", reg_tot);
    if (reg_qtd < 1) {
        nm_sumario = "";
    }
    if (document.getElementById("sc_b_summary_b")) document.getElementById("sc_b_summary_b").innerHTML = nm_sumario;
}
function navpage_atualiza(str_navpage)
{
    if (document.getElementById("sc_b_navpage_b")) document.getElementById("sc_b_navpage_b").innerHTML = str_navpage;
}

 function zona_post(coddm) {
  $.ajax({
  	type: 'GET',
  	dataType: 'json',
  	url: 'https://datos.gov.co/api/id/8gxe-gztc.json?codigo_municipio=' + coddm,
  	success: function(data){
  		var html ="";
  		if(data){
  			$('#id_sc_field_bar_ver').empty();
  			$('#id_sc_field_bar_ver').append('<option value="000000">Seleccione</option>');
  			data.forEach(function(cod){
  				var nom = ''; 
  				if(cod.barrios_contenidos_en_el_codigo_postal != 'Sin Informacion de Barrios'){
  					nom = cod.barrios_contenidos_en_el_codigo_postal.trim() + '-';
  				}
  				if(cod.veredas_contenidas_en_el_codigo_postal != 'Sin Informacion de Veredas'){
  					nom = nom + cod.veredas_contenidas_en_el_codigo_postal.trim();
  				}
  				
  				var opc = nom.split('-');
  				opc.forEach(function(cod2){
  					var descr = cod.codigo_postal + ' | ' + cod2.trim();
  					$('#id_sc_field_bar_ver').append('<option value="' + cod.codigo_postal + '">' + descr + '</option>');
  				});
  				
  			 //console.log(cod.codigo_postal + nom );
  			});
  		}
  	},
  	error: function( jqXHR, textStatus, errorThrown ) {
  		if (jqXHR.status === 0) {
  			swal("Error!","No Hay Conexion, Verifique su conexion a internet e intentelo de nuevo.");
  		} else if (jqXHR.status == 404) {
  			swal("Error!","Pagina no encontrada");
  		} else if (jqXHR.status == 500) {
  			swal("Error!","Error interno del servidor");
  		} else if (textStatus === 'timeout') {
  			swal("Error!","Error tiempo de espera.");
  		} else if (textStatus === 'abort') {
  			swal("Error!","Error peticion abortada.");
  		} else {
  			swal("Error!","Error no detectado: " + jqXHR.responseText);
  		}	
  	}
  });
  
  				
  	
 } // zona_post

 function nm_field_disabled(Fields, Opt) {
  opcao = "<?php if ($GLOBALS["erro_incl"] == 1) {echo "novo";} else {echo $this->nmgp_opcao;} ?>";
  if (opcao == "novo" && Opt == "U") {
      return;
  }
  if (opcao != "novo" && Opt == "I") {
      return;
  }
  Field = Fields.split(";");
  for (i=0; i < Field.length; i++)
  {
     F_temp = Field[i].split("=");
     F_name = F_temp[0];
     F_opc  = (F_temp[1] && ("disabled" == F_temp[1] || "true" == F_temp[1])) ? true : false;
     if (F_name == "primer_nom")
     {
        $('input[name="primer_nom"]').prop("disabled", F_opc);
        if (F_opc == "disabled" || F_opc == true) {
            $('input[name="primer_nom"]').addClass("scFormInputDisabled");
        }
        else {
            $('input[name="primer_nom"]').removeClass("scFormInputDisabled");
        }
     }
     if (F_name == "segundo_nom")
     {
        $('input[name="segundo_nom"]').prop("disabled", F_opc);
        if (F_opc == "disabled" || F_opc == true) {
            $('input[name="segundo_nom"]').addClass("scFormInputDisabled");
        }
        else {
            $('input[name="segundo_nom"]').removeClass("scFormInputDisabled");
        }
     }
     if (F_name == "primer_apell")
     {
        $('input[name="primer_apell"]').prop("disabled", F_opc);
        if (F_opc == "disabled" || F_opc == true) {
            $('input[name="primer_apell"]').addClass("scFormInputDisabled");
        }
        else {
            $('input[name="primer_apell"]').removeClass("scFormInputDisabled");
        }
     }
     if (F_name == "segundo_apell")
     {
        $('input[name="segundo_apell"]').prop("disabled", F_opc);
        if (F_opc == "disabled" || F_opc == true) {
            $('input[name="segundo_apell"]').addClass("scFormInputDisabled");
        }
        else {
            $('input[name="segundo_apell"]').removeClass("scFormInputDisabled");
        }
     }
  }
 } // nm_field_disabled
<?php

include_once('gs_form_pacientes_mob_jquery.php');

?>
var applicationKeys = "";
applicationKeys += "ctrl+shift+right";
applicationKeys += ",";
applicationKeys += "ctrl+shift+left";
applicationKeys += ",";
applicationKeys += "ctrl+right";
applicationKeys += ",";
applicationKeys += "ctrl+left";
applicationKeys += ",";
applicationKeys += "alt+q";
applicationKeys += ",";
applicationKeys += "escape";
applicationKeys += ",";
applicationKeys += "ctrl+enter";
applicationKeys += ",";
applicationKeys += "ctrl+s";
applicationKeys += ",";
applicationKeys += "ctrl+delete";
applicationKeys += ",";
applicationKeys += "f1";
applicationKeys += ",";
applicationKeys += "ctrl+shift+c";

var hotkeyList = "";

function execHotKey(e, h) {
    var hotkey_fired = false;
  switch (true) {
    case (["ctrl+shift+right"].indexOf(h.key) > -1):
      hotkey_fired = process_hotkeys("sys_format_fim");
      break;
    case (["ctrl+shift+left"].indexOf(h.key) > -1):
      hotkey_fired = process_hotkeys("sys_format_ini");
      break;
    case (["ctrl+right"].indexOf(h.key) > -1):
      hotkey_fired = process_hotkeys("sys_format_ava");
      break;
    case (["ctrl+left"].indexOf(h.key) > -1):
      hotkey_fired = process_hotkeys("sys_format_ret");
      break;
    case (["alt+q"].indexOf(h.key) > -1):
      hotkey_fired = process_hotkeys("sys_format_sai");
      break;
    case (["escape"].indexOf(h.key) > -1):
      hotkey_fired = process_hotkeys("sys_format_cnl");
      break;
    case (["ctrl+enter"].indexOf(h.key) > -1):
      hotkey_fired = process_hotkeys("sys_format_inc");
      break;
    case (["ctrl+s"].indexOf(h.key) > -1):
      hotkey_fired = process_hotkeys("sys_format_alt");
      break;
    case (["ctrl+delete"].indexOf(h.key) > -1):
      hotkey_fired = process_hotkeys("sys_format_exc");
      break;
    case (["f1"].indexOf(h.key) > -1):
      hotkey_fired = process_hotkeys("sys_format_webh");
      break;
    case (["ctrl+shift+c"].indexOf(h.key) > -1):
      hotkey_fired = process_hotkeys("sys_format_copy");
      break;
    default:
      return true;
  }
  if (hotkey_fired) {
        e.preventDefault();
        return false;
    } else {
        return true;
    }
}
</script>

<script type="text/javascript" src="<?php echo $this->Ini->url_lib_js ?>hotkeys.inc.js"></script>
<script type="text/javascript" src="<?php echo $this->Ini->url_lib_js ?>hotkeys_setup.js"></script>
<script type="text/javascript" src="<?php echo $this->Ini->url_lib_js ?>frameControl.js"></script>
<script type="text/javascript">

function process_hotkeys(hotkey)
{
  if (hotkey == "sys_format_fim") {
    if (typeof scBtnFn_sys_format_fim !== "undefined" && typeof scBtnFn_sys_format_fim === "function") {
      scBtnFn_sys_format_fim();
        return true;
    }
  }
  if (hotkey == "sys_format_ini") {
    if (typeof scBtnFn_sys_format_ini !== "undefined" && typeof scBtnFn_sys_format_ini === "function") {
      scBtnFn_sys_format_ini();
        return true;
    }
  }
  if (hotkey == "sys_format_ava") {
    if (typeof scBtnFn_sys_format_ava !== "undefined" && typeof scBtnFn_sys_format_ava === "function") {
      scBtnFn_sys_format_ava();
        return true;
    }
  }
  if (hotkey == "sys_format_ret") {
    if (typeof scBtnFn_sys_format_ret !== "undefined" && typeof scBtnFn_sys_format_ret === "function") {
      scBtnFn_sys_format_ret();
        return true;
    }
  }
  if (hotkey == "sys_format_sai") {
    if (typeof scBtnFn_sys_format_sai !== "undefined" && typeof scBtnFn_sys_format_sai === "function") {
      scBtnFn_sys_format_sai();
        return true;
    }
  }
  if (hotkey == "sys_format_cnl") {
    if (typeof scBtnFn_sys_format_cnl !== "undefined" && typeof scBtnFn_sys_format_cnl === "function") {
      scBtnFn_sys_format_cnl();
        return true;
    }
  }
  if (hotkey == "sys_format_inc") {
    if (typeof scBtnFn_sys_format_inc !== "undefined" && typeof scBtnFn_sys_format_inc === "function") {
      scBtnFn_sys_format_inc();
        return true;
    }
  }
  if (hotkey == "sys_format_alt") {
    if (typeof scBtnFn_sys_format_alt !== "undefined" && typeof scBtnFn_sys_format_alt === "function") {
      scBtnFn_sys_format_alt();
        return true;
    }
  }
  if (hotkey == "sys_format_exc") {
    if (typeof scBtnFn_sys_format_exc !== "undefined" && typeof scBtnFn_sys_format_exc === "function") {
      scBtnFn_sys_format_exc();
        return true;
    }
  }
  if (hotkey == "sys_format_webh") {
    if (typeof scBtnFn_sys_format_webh !== "undefined" && typeof scBtnFn_sys_format_webh === "function") {
      scBtnFn_sys_format_webh();
        return true;
    }
  }
  if (hotkey == "sys_format_copy") {
    if (typeof scBtnFn_sys_format_copy !== "undefined" && typeof scBtnFn_sys_format_copy === "function") {
      scBtnFn_sys_format_copy();
        return true;
    }
  }
    return false;
}

 var Dyn_Ini  = true;
 $(function() {

  scJQElementsAdd('');

  scJQGeneralAdd();

  addAutocomplete(this);

  $("#hidden_bloco_1,#hidden_bloco_2,#hidden_bloco_3,#hidden_bloco_4,#hidden_bloco_6,#hidden_bloco_7,#hidden_bloco_8,#hidden_bloco_9").each(function() {
   $(this.rows[0]).bind("click", {block: this}, toggleBlock)
                  .mouseover(function() { $(this).css("cursor", "pointer"); })
                  .mouseout(function() { $(this).css("cursor", ""); });
  });

  $(document).bind('drop dragover', function (e) {
      e.preventDefault();
  });

  $(".scUiLabelWidthFix").css("width", "120px");
<?php
if (!$this->NM_ajax_flag && isset($this->NM_non_ajax_info['ajaxJavascript']) && !empty($this->NM_non_ajax_info['ajaxJavascript']))
{
    foreach ($this->NM_non_ajax_info['ajaxJavascript'] as $aFnData)
    {
?>
  <?php echo $aFnData[0]; ?>(<?php echo implode(', ', $aFnData[1]); ?>);

<?php
    }
}
?>
 });

   $(window).on('load', function() {
   });
 if($(".sc-ui-block-control").length) {
  preloadBlock = new Image();
  preloadBlock.src = "<?php echo $this->Ini->path_icones; ?>/" + sc_blockExp;
 }

 var show_block = {
    "hidden_bloco_1": true,
    "hidden_bloco_2": true,
    "hidden_bloco_3": true,
    "hidden_bloco_4": true,
    "hidden_bloco_6": true,
    "hidden_bloco_7": true,
    "hidden_bloco_8": true,
    "hidden_bloco_9": true
 };

 function toggleBlock(e) {
  var block = e.data.block,
      block_id = $(block).attr("id");
      block_img = $("#" + block_id + " .sc-ui-block-control");

  if (1 >= block.rows.length) {
   return;
  }

  show_block[block_id] = !show_block[block_id];

  if (show_block[block_id]) {
    $(block).css("height", "100%");
    if (block_img.length) block_img.attr("src", changeImgName(block_img.attr("src"), sc_blockCol));
  }
  else {
    $(block).css("height", "");
    if (block_img.length) block_img.attr("src", changeImgName(block_img.attr("src"), sc_blockExp));
  }

  for (var i = 1; i < block.rows.length; i++) {
   if (show_block[block_id])
    $(block.rows[i]).show();
   else
    $(block.rows[i]).hide();
  }

  if (show_block[block_id]) {
    if ("hidden_bloco_9" == block_id) {
      scAjaxDetailHeight("cuentas_bancarias_cliente", $($("#nmsc_iframe_liga_cuentas_bancarias_cliente")[0].contentWindow.document).innerHeight());
    }
    if ("hidden_bloco_11" == block_id) {
      scAjaxDetailHeight("gs_form_identificacion_pac", "600");
    }
  }
 }

 function changeImgName(imgOld, imgNew) {
   var aOld = imgOld.split("/");
   aOld.pop();
   aOld.push(imgNew);
   return aOld.join("/");
 }

 function addAutocomplete(elem) {


  $(".sc-ui-autocomp-departamento", elem).on("focus", function() {
   var sId = $(this).attr("id").substr(6);
   scEventControl_data[sId]["autocomp"] = true;
  }).on("blur", function() {
   var sId = $(this).attr("id").substr(6), sRow = "departamento" != sId ? sId.substr(12) : "";
   if ("" == $(this).val()) {
    $("#id_sc_field_" + sId).val("");
   }
   scEventControl_data[sId]["autocomp"] = false;
  }).on("keydown", function(e) {
   if(e.keyCode == $.ui.keyCode.TAB && $(".ui-autocomplete").filter(":visible").length) {
    e.keyCode = $.ui.keyCode.DOWN;
    $(this).trigger(e);
    e.keyCode = $.ui.keyCode.ENTER;
    $(this).trigger(e);
   }
  }).select2({
   minimumInputLength: 3,
   language: {
    inputTooShort: function() {
     return "<?php echo sprintf($this->Ini->Nm_lang['lang_autocomp_tooshort'], 3) ?>";
    },
    noResults: function() {
     return "<?php echo $this->Ini->Nm_lang['lang_autocomp_notfound'] ?>";
    },
    searching: function() {
     return "<?php echo $this->Ini->Nm_lang['lang_autocomp_searching'] ?>";
    }
   },
   width: "300px",
   ajax: {
    url: "gs_form_pacientes_mob.php",
    dataType: "json",
    processResults: function (data) {
      if (data == "ss_time_out") {
          nm_move('novo');
      }
      return data;
    },
    data: function (params) {
     var query = {
      term: params.term,
      nmgp_opcao: "ajax_autocomp",
      nmgp_parms: "NM_ajax_opcao?#?autocomp_departamento",
      script_case_init: document.F2.script_case_init.value
     }
     return query;
    }
   }
  }).on("change", function(e) {
   var sId = $(this).attr("id").substr(6);
   $("#id_sc_field_" + sId).trigger("change");
  }).on("select2:open", function(e) {
   var sId = $(this).attr("id").substr(6), sRow = "departamento" != sId ? sId.substr(12) : "";
   sc_gs_form_pacientes_mob_departamento_onfocus("id_sc_field_" + sId, sRow);
  }).on("select2:close", function(e) {
   var sId = $(this).attr("id").substr(6);
   $("#id_sc_field_" + sId).trigger("blur");
  }).on("select2:select", function(e) {
   var sId = $(this).attr("id").substr(6);
   $("#id_sc_field_" + sId).val(e.params.data.id);
  });

  $(".sc-ui-autocomp-municipio", elem).on("focus", function() {
   var sId = $(this).attr("id").substr(6);
   scEventControl_data[sId]["autocomp"] = true;
  }).on("blur", function() {
   var sId = $(this).attr("id").substr(6), sRow = "municipio" != sId ? sId.substr(9) : "";
   if ("" == $(this).val()) {
    $("#id_sc_field_" + sId).val("");
   }
   scEventControl_data[sId]["autocomp"] = false;
  }).on("keydown", function(e) {
   if(e.keyCode == $.ui.keyCode.TAB && $(".ui-autocomplete").filter(":visible").length) {
    e.keyCode = $.ui.keyCode.DOWN;
    $(this).trigger(e);
    e.keyCode = $.ui.keyCode.ENTER;
    $(this).trigger(e);
   }
  }).select2({
   minimumInputLength: 3,
   language: {
    inputTooShort: function() {
     return "<?php echo sprintf($this->Ini->Nm_lang['lang_autocomp_tooshort'], 3) ?>";
    },
    noResults: function() {
     return "<?php echo $this->Ini->Nm_lang['lang_autocomp_notfound'] ?>";
    },
    searching: function() {
     return "<?php echo $this->Ini->Nm_lang['lang_autocomp_searching'] ?>";
    }
   },
   width: "300px",
   ajax: {
    url: "gs_form_pacientes_mob.php",
    dataType: "json",
    processResults: function (data) {
      if (data == "ss_time_out") {
          nm_move('novo');
      }
      return data;
    },
    data: function (params) {
     var query = {
      term: params.term,
      nmgp_opcao: "ajax_autocomp",
      nmgp_parms: "NM_ajax_opcao?#?autocomp_municipio?@?departamento?#?" + scAjaxGetFieldText("departamento") + "",
      script_case_init: document.F2.script_case_init.value
     }
     return query;
    }
   }
  }).on("change", function(e) {
   var sId = $(this).attr("id").substr(6);
   $("#id_sc_field_" + sId).trigger("change");
  }).on("select2:open", function(e) {
   var sId = $(this).attr("id").substr(6), sRow = "municipio" != sId ? sId.substr(9) : "";
   sc_gs_form_pacientes_mob_municipio_onfocus("id_sc_field_" + sId, sRow);
  }).on("select2:close", function(e) {
   var sId = $(this).attr("id").substr(6);
   $("#id_sc_field_" + sId).trigger("blur");
  }).on("select2:select", function(e) {
   var sId = $(this).attr("id").substr(6);
   $("#id_sc_field_" + sId).val(e.params.data.id);
  });

  $(".sc-ui-autocomp-pais", elem).on("focus", function() {
   var sId = $(this).attr("id").substr(6);
   scEventControl_data[sId]["autocomp"] = true;
  }).on("blur", function() {
   var sId = $(this).attr("id").substr(6), sRow = "pais" != sId ? sId.substr(4) : "";
   if ("" == $(this).val()) {
    $("#id_sc_field_" + sId).val("");
   }
   scEventControl_data[sId]["autocomp"] = false;
  }).on("keydown", function(e) {
   if(e.keyCode == $.ui.keyCode.TAB && $(".ui-autocomplete").filter(":visible").length) {
    e.keyCode = $.ui.keyCode.DOWN;
    $(this).trigger(e);
    e.keyCode = $.ui.keyCode.ENTER;
    $(this).trigger(e);
   }
  }).select2({
   minimumInputLength: 3,
   language: {
    inputTooShort: function() {
     return "<?php echo sprintf($this->Ini->Nm_lang['lang_autocomp_tooshort'], 3) ?>";
    },
    noResults: function() {
     return "<?php echo $this->Ini->Nm_lang['lang_autocomp_notfound'] ?>";
    },
    searching: function() {
     return "<?php echo $this->Ini->Nm_lang['lang_autocomp_searching'] ?>";
    }
   },
   width: "300px",
   ajax: {
    url: "gs_form_pacientes_mob.php",
    dataType: "json",
    processResults: function (data) {
      if (data == "ss_time_out") {
          nm_move('novo');
      }
      return data;
    },
    data: function (params) {
     var query = {
      term: params.term,
      nmgp_opcao: "ajax_autocomp",
      nmgp_parms: "NM_ajax_opcao?#?autocomp_pais",
      script_case_init: document.F2.script_case_init.value
     }
     return query;
    }
   }
  }).on("change", function(e) {
   var sId = $(this).attr("id").substr(6);
   $("#id_sc_field_" + sId).trigger("change");
  }).on("select2:open", function(e) {
   var sId = $(this).attr("id").substr(6), sRow = "pais" != sId ? sId.substr(4) : "";
   sc_gs_form_pacientes_mob_pais_onfocus("id_sc_field_" + sId, sRow);
  }).on("select2:close", function(e) {
   var sId = $(this).attr("id").substr(6);
   $("#id_sc_field_" + sId).trigger("blur");
  }).on("select2:select", function(e) {
   var sId = $(this).attr("id").substr(6);
   $("#id_sc_field_" + sId).val(e.params.data.id);
  });

  $(".sc-ui-autocomp-id_mandante", elem).on("focus", function() {
   var sId = $(this).attr("id").substr(6);
   scEventControl_data[sId]["autocomp"] = true;
  }).on("blur", function() {
   var sId = $(this).attr("id").substr(6), sRow = "id_mandante" != sId ? sId.substr(11) : "";
   if ("" == $(this).val()) {
    var hasChanged = "" != $("#id_sc_field_" + sId).val();
    $("#id_sc_field_" + sId).val("");
    if (hasChanged) {
     if ('function' == typeof do_ajax_gs_form_pacientes_mob_event_id_mandante_onchange) { do_ajax_gs_form_pacientes_mob_event_id_mandante_onchange(sRow); }
    }
   }
   scEventControl_data[sId]["autocomp"] = false;
  }).on("keydown", function(e) {
   if(e.keyCode == $.ui.keyCode.TAB && $(".ui-autocomplete").filter(":visible").length) {
    e.keyCode = $.ui.keyCode.DOWN;
    $(this).trigger(e);
    e.keyCode = $.ui.keyCode.ENTER;
    $(this).trigger(e);
   }
  }).autocomplete({
   minLength: 3,
   source: function (request, response) {
    $.ajax({
     url: "gs_form_pacientes_mob.php",
     dataType: "json",
     data: {
      term: request.term,
      nmgp_opcao: "ajax_autocomp",
      nmgp_parms: "NM_ajax_opcao?#?autocomp_id_mandante",
      script_case_init: document.F2.script_case_init.value
     },
     success: function (data) {
      if (data == "ss_time_out") {
          nm_move('novo');
      }
      response(data);
     }
    });
   },
   focus: function (event, ui) {
    var sId = $(this).attr("id").substr(6), sRow = 'id_mandante' != sId ? sId.substr(11) : '';
    $("#id_sc_field_" + sId).val(ui.item.value);
    $(this).val(ui.item.label);
    event.preventDefault();
   },
   select: function (event, ui) {
    var sId = $(this).attr("id").substr(6), sRow = 'id_mandante' != sId ? sId.substr(11) : '';
    $("#id_sc_field_" + sId).val(ui.item.value);
    $(this).val(ui.item.label);
    event.preventDefault();
    $("#id_sc_field_" + sId).trigger("focus");
   }
  });
  $("#id_ac_id_mandante", elem).on("focus", function() {
    $("#id_sc_field_id_mandante").trigger("focus");
  }).on("blur", function() {
    $("#id_sc_field_id_mandante").trigger("blur");
  });

  $(".sc-ui-autocomp-pais_nacimiento_gs", elem).on("focus", function() {
   var sId = $(this).attr("id").substr(6);
   scEventControl_data[sId]["autocomp"] = true;
  }).on("blur", function() {
   var sId = $(this).attr("id").substr(6), sRow = "pais_nacimiento_gs" != sId ? sId.substr(18) : "";
   if ("" == $(this).val()) {
    $("#id_sc_field_" + sId).val("");
   }
   scEventControl_data[sId]["autocomp"] = false;
  }).on("keydown", function(e) {
   if(e.keyCode == $.ui.keyCode.TAB && $(".ui-autocomplete").filter(":visible").length) {
    e.keyCode = $.ui.keyCode.DOWN;
    $(this).trigger(e);
    e.keyCode = $.ui.keyCode.ENTER;
    $(this).trigger(e);
   }
  }).select2({
   minimumInputLength: 3,
   language: {
    inputTooShort: function() {
     return "<?php echo sprintf($this->Ini->Nm_lang['lang_autocomp_tooshort'], 3) ?>";
    },
    noResults: function() {
     return "<?php echo $this->Ini->Nm_lang['lang_autocomp_notfound'] ?>";
    },
    searching: function() {
     return "<?php echo $this->Ini->Nm_lang['lang_autocomp_searching'] ?>";
    }
   },
   width: "300px",
   ajax: {
    url: "gs_form_pacientes_mob.php",
    dataType: "json",
    processResults: function (data) {
      if (data == "ss_time_out") {
          nm_move('novo');
      }
      return data;
    },
    data: function (params) {
     var query = {
      term: params.term,
      nmgp_opcao: "ajax_autocomp",
      nmgp_parms: "NM_ajax_opcao?#?autocomp_pais_nacimiento_gs",
      script_case_init: document.F2.script_case_init.value
     }
     return query;
    }
   }
  }).on("change", function(e) {
   var sId = $(this).attr("id").substr(6);
   $("#id_sc_field_" + sId).trigger("change");
  }).on("select2:open", function(e) {
   var sId = $(this).attr("id").substr(6), sRow = "pais_nacimiento_gs" != sId ? sId.substr(18) : "";
   sc_gs_form_pacientes_mob_pais_nacimiento_gs_onfocus("id_sc_field_" + sId, sRow);
  }).on("select2:close", function(e) {
   var sId = $(this).attr("id").substr(6);
   $("#id_sc_field_" + sId).trigger("blur");
  }).on("select2:select", function(e) {
   var sId = $(this).attr("id").substr(6);
   $("#id_sc_field_" + sId).val(e.params.data.id);
  });

  $(".sc-ui-autocomp-dep_nacimiento_gs", elem).on("focus", function() {
   var sId = $(this).attr("id").substr(6);
   scEventControl_data[sId]["autocomp"] = true;
  }).on("blur", function() {
   var sId = $(this).attr("id").substr(6), sRow = "dep_nacimiento_gs" != sId ? sId.substr(17) : "";
   if ("" == $(this).val()) {
    $("#id_sc_field_" + sId).val("");
   }
   scEventControl_data[sId]["autocomp"] = false;
  }).on("keydown", function(e) {
   if(e.keyCode == $.ui.keyCode.TAB && $(".ui-autocomplete").filter(":visible").length) {
    e.keyCode = $.ui.keyCode.DOWN;
    $(this).trigger(e);
    e.keyCode = $.ui.keyCode.ENTER;
    $(this).trigger(e);
   }
  }).select2({
   minimumInputLength: 3,
   language: {
    inputTooShort: function() {
     return "<?php echo sprintf($this->Ini->Nm_lang['lang_autocomp_tooshort'], 3) ?>";
    },
    noResults: function() {
     return "<?php echo $this->Ini->Nm_lang['lang_autocomp_notfound'] ?>";
    },
    searching: function() {
     return "<?php echo $this->Ini->Nm_lang['lang_autocomp_searching'] ?>";
    }
   },
   width: "300px",
   ajax: {
    url: "gs_form_pacientes_mob.php",
    dataType: "json",
    processResults: function (data) {
      if (data == "ss_time_out") {
          nm_move('novo');
      }
      return data;
    },
    data: function (params) {
     var query = {
      term: params.term,
      nmgp_opcao: "ajax_autocomp",
      nmgp_parms: "NM_ajax_opcao?#?autocomp_dep_nacimiento_gs",
      script_case_init: document.F2.script_case_init.value
     }
     return query;
    }
   }
  }).on("change", function(e) {
   var sId = $(this).attr("id").substr(6);
   $("#id_sc_field_" + sId).trigger("change");
  }).on("select2:open", function(e) {
   var sId = $(this).attr("id").substr(6), sRow = "dep_nacimiento_gs" != sId ? sId.substr(17) : "";
   sc_gs_form_pacientes_mob_dep_nacimiento_gs_onfocus("id_sc_field_" + sId, sRow);
  }).on("select2:close", function(e) {
   var sId = $(this).attr("id").substr(6);
   $("#id_sc_field_" + sId).trigger("blur");
  }).on("select2:select", function(e) {
   var sId = $(this).attr("id").substr(6);
   $("#id_sc_field_" + sId).val(e.params.data.id);
  });

  $(".sc-ui-autocomp-mun_nacimiento_gs", elem).on("focus", function() {
   var sId = $(this).attr("id").substr(6);
   scEventControl_data[sId]["autocomp"] = true;
  }).on("blur", function() {
   var sId = $(this).attr("id").substr(6), sRow = "mun_nacimiento_gs" != sId ? sId.substr(17) : "";
   if ("" == $(this).val()) {
    $("#id_sc_field_" + sId).val("");
   }
   scEventControl_data[sId]["autocomp"] = false;
  }).on("keydown", function(e) {
   if(e.keyCode == $.ui.keyCode.TAB && $(".ui-autocomplete").filter(":visible").length) {
    e.keyCode = $.ui.keyCode.DOWN;
    $(this).trigger(e);
    e.keyCode = $.ui.keyCode.ENTER;
    $(this).trigger(e);
   }
  }).select2({
   minimumInputLength: 3,
   language: {
    inputTooShort: function() {
     return "<?php echo sprintf($this->Ini->Nm_lang['lang_autocomp_tooshort'], 3) ?>";
    },
    noResults: function() {
     return "<?php echo $this->Ini->Nm_lang['lang_autocomp_notfound'] ?>";
    },
    searching: function() {
     return "<?php echo $this->Ini->Nm_lang['lang_autocomp_searching'] ?>";
    }
   },
   width: "300px",
   ajax: {
    url: "gs_form_pacientes_mob.php",
    dataType: "json",
    processResults: function (data) {
      if (data == "ss_time_out") {
          nm_move('novo');
      }
      return data;
    },
    data: function (params) {
     var query = {
      term: params.term,
      nmgp_opcao: "ajax_autocomp",
      nmgp_parms: "NM_ajax_opcao?#?autocomp_mun_nacimiento_gs?@?dep_nacimiento_gs?#?" + scAjaxGetFieldText("dep_nacimiento_gs") + "",
      script_case_init: document.F2.script_case_init.value
     }
     return query;
    }
   }
  }).on("change", function(e) {
   var sId = $(this).attr("id").substr(6);
   $("#id_sc_field_" + sId).trigger("change");
  }).on("select2:open", function(e) {
   var sId = $(this).attr("id").substr(6), sRow = "mun_nacimiento_gs" != sId ? sId.substr(17) : "";
   sc_gs_form_pacientes_mob_mun_nacimiento_gs_onfocus("id_sc_field_" + sId, sRow);
  }).on("select2:close", function(e) {
   var sId = $(this).attr("id").substr(6);
   $("#id_sc_field_" + sId).trigger("blur");
  }).on("select2:select", function(e) {
   var sId = $(this).attr("id").substr(6);
   $("#id_sc_field_" + sId).val(e.params.data.id);
  });
}
</script>
</HEAD>
<?php
$str_iframe_body = ('F' == $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_pacientes_mob']['run_iframe'] || 'R' == $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_pacientes_mob']['run_iframe']) ? 'margin: 2px;' : '';
 if (isset($_SESSION['nm_aba_bg_color']))
 {
     $this->Ini->cor_bg_grid = $_SESSION['nm_aba_bg_color'];
     $this->Ini->img_fun_pag = $_SESSION['nm_aba_bg_img'];
 }
if ($GLOBALS["erro_incl"] == 1)
{
    $this->nmgp_opcao = "novo";
    $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_pacientes_mob']['opc_ant'] = "novo";
    $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_pacientes_mob']['recarga'] = "novo";
}
if (empty($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_pacientes_mob']['recarga']))
{
    $opcao_botoes = $this->nmgp_opcao;
}
else
{
    $opcao_botoes = $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_pacientes_mob']['recarga'];
}
    $remove_margin = isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_pacientes_mob']['dashboard_info']['remove_margin']) && $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_pacientes_mob']['dashboard_info']['remove_margin'] ? 'margin: 0; ' : '';
    $remove_border = '';
    $vertical_center = '';
?>
<body class="scFormPage" style="<?php echo $remove_margin . $str_iframe_body . $vertical_center; ?>">
<?php

if (isset($_SESSION['scriptcase']['gs_form_pacientes']['error_buffer']) && '' != $_SESSION['scriptcase']['gs_form_pacientes']['error_buffer'])
{
    echo $_SESSION['scriptcase']['gs_form_pacientes']['error_buffer'];
}
elseif (!isset($this->NM_ajax_info['param']['buffer_output']) || !$this->NM_ajax_info['param']['buffer_output'])
{
    echo $sOBContents;
}

?>
<div id="idJSSpecChar" style="display: none;"></div>
<script type="text/javascript">
function NM_tp_critica(TP)
{
    if (TP == 0 || TP == 1 || TP == 2)
    {
        nmdg_tipo_crit = TP;
    }
}
</script> 
<?php
 include_once("gs_form_pacientes_mob_js0.php");
?>
<script type="text/javascript"> 
nmdg_enter_tab = true;
 // Adiciona um elemento
 //----------------------
 function nm_add_sel(sOrig, sDest, fCBack, sRow)
 {
  scMarkFormAsChanged();
  // Recupera objetos
  oOrig = document.F1.elements[sOrig];
  oDest = document.F1.elements[sDest];
  // Varre itens da origem
  for (i = 0; i < oOrig.length; i++)
  {
   // Item na origem selecionado e valido
   if (oOrig.options[i].selected && !oOrig.options[i].disabled)
   {
    // Recupera valores da origem
    sText  = oOrig.options[i].text;
    sValue = oOrig.options[i].value;
    // Cria item no destino
    oDest.options[oDest.length] = new Option(sText, sValue);
    // Desabilita item na origem
    oOrig.options[i].style.color = "#A0A0A0";
    oOrig.options[i].disabled    = true;
    oOrig.options[i].selected    = false;
   }
  }
  // Reset combos
  oOrig.selectedIndex = -1;
  oDest.selectedIndex = -1;
  if (fCBack)
  {
   fCBack(sRow);
  }
 }
 // Adiciona todos os elementos
 //-----------------------------
 function nm_add_all(sOrig, sDest, fCBack, sRow)
 {
  scMarkFormAsChanged();
  // Recupera objetos
  oOrig = document.F1.elements[sOrig];
  oDest = document.F1.elements[sDest];
  // Varre itens da origem
  for (i = 0; i < oOrig.length; i++)
  {
   // Item na origem valido
   if (!oOrig.options[i].disabled)
   {
    // Recupera valores da origem
    sText  = oOrig.options[i].text;
    sValue = oOrig.options[i].value;
    // Cria item no destino
    oDest.options[oDest.length] = new Option(sText, sValue);
    // Desabilita item na origem
    oOrig.options[i].style.color = "#A0A0A0";
    oOrig.options[i].disabled    = true;
    oOrig.options[i].selected    = false;
   }
  }
  // Reset combos
  oOrig.selectedIndex = -1;
  oDest.selectedIndex = -1;
  if (fCBack)
  {
   fCBack(sRow);
  }
 }
 // Remove um elemento
 //--------------------
 function nm_del_sel(sOrig, sDest, fCBack, sRow)
 {
  scMarkFormAsChanged();
  // Recupera objetos
  oOrig = document.F1.elements[sOrig];
  oDest = document.F1.elements[sDest];
  aSel  = new Array();
  atxt  = new Array();
  solt  = new Array();
  j     = 0;
  z     = 0;
  // Remove itens selecionados na origem
  for (i = oOrig.length - 1; i >= 0; i--)
  {
   // Item na origem selecionado
   if (oOrig.options[i].selected)
   {
    aSel[j] = oOrig.options[i].value;
    atxt[j] = oOrig.options[i].text;
    j++;
    oOrig.options[i] = null;
   }
  }
  // Habilita itens no destino
  for (i = 0; i < oDest.length; i++)
  {
   if (oDest.options[i].disabled && in_array(aSel, oDest.options[i].value))
   {
    oDest.options[i].disabled    = false;
    oDest.options[i].style.color = "";
    solt[z] = oDest.options[i].value;
    z++;
   }
  }
  for (i = 0; i < aSel.length; i++)
  {
   if (!in_array(solt, aSel[i]))
   {
    oDest.options[oDest.length] = new Option(atxt[i], aSel[i]);
   }
  }
  // Reset combos
  oOrig.selectedIndex = -1;
  oDest.selectedIndex = -1;
  if (fCBack)
  {
   fCBack(sRow);
  }
 }
 // Remove todos os elementos
 //---------------------------
 function nm_del_all(sOrig, sDest, fCBack, sRow)
 {
  scMarkFormAsChanged();
  // Recupera objetos
  oOrig = document.F1.elements[sOrig];
  oDest = document.F1.elements[sDest];
  aSel  = new Array();
  atxt  = new Array();
  solt  = new Array();
  j     = 0;
  z     = 0;
  // Remove todos os itens na origem
  while (0 < oOrig.length)
  {
   i       = oOrig.length - 1;
   aSel[j] = oOrig.options[i].value;
   atxt[j] = oOrig.options[i].text;
   j++;
   oOrig.options[i] = null;
  }
  // Habilita itens no destino
  for (i = 0; i < oDest.length; i++)
  {
   if (oDest.options[i].disabled && in_array(aSel, oDest.options[i].value))
   {
    oDest.options[i].disabled    = false;
    oDest.options[i].style.color = "";
    solt[z] = oDest.options[i].value;
    z++;
   }
  }
  for (i = 0; i < aSel.length; i++)
  {
   if (!in_array(solt, aSel[i]))
   {
    oDest.options[oDest.length] = new Option(atxt[i], aSel[i]);
   }
  }
  // Reset combos
  oOrig.selectedIndex = -1;
  oDest.selectedIndex = -1;
  if (fCBack)
  {
   fCBack(sRow);
  }
 }
 function nm_sincroniza(sOrig, sDest)
 {
  // Recupera objetos
  oOrig = document.F1.elements[sOrig];
  oDest = document.F1.elements[sDest];
  // Varre itens do destino
  for (i = 0; i < oDest.length; i++)
  {
     dValue = oDest.options[i].value;
     bFound = false;
     for (x = 0; x < oOrig.length && !bFound; x++)
     {
         oValue = oOrig.options[x].value;
         if (dValue == oValue)
         {
             // Desabilita item na origem
             oOrig.options[x].style.color = "#A0A0A0";
             oOrig.options[x].disabled    = true;
             oOrig.options[x].selected    = false;
             bFound = true;
         }
     }
  }
 }
 var nm_quant_pack;
 function nm_pack(sOrig, sDest)
 {
    if (!document.F1.elements[sOrig] || !document.F1.elements[sDest]) return;
    obj_sel = document.F1.elements[sOrig];
    str_val = "";
    nm_quant_pack = 0;
    for (i = 0; i < obj_sel.length; i++)
    {
         if ("" != str_val)
         {
             str_val += "@?@";
             nm_quant_pack++;
         }
         str_val += obj_sel.options[i].value;
    }
    document.F1.elements[sDest].value = str_val;
 }
 function nm_pack_sel(sOrig, sDest)
 {
    if (!document.F1.elements[sOrig] || !document.F1.elements[sDest]) return;
    obj_sel = document.F1.elements[sOrig];
    str_val = "";
    nm_quant_pack = 0;
    for (i = 0; i < obj_sel.length; i++)
    {
         if (obj_sel.options[i].selected)
         {
             if ("" != str_val)
             {
                 str_val += "@?@";
                 nm_quant_pack++;
             }
             str_val += obj_sel.options[i].value;
         }
    }
    document.F1.elements[sDest].value = str_val;
 }
 function nm_del_combo(sOcombo)
 {
  // Recupera objetos
  oOrig = document.F1.elements[sOcombo];
  aSel  = new Array();
  j     = 0;
  // Remove todos os itens na origem
  while (0 < oOrig.length)
  {
   i       = oOrig.length - 1;
   aSel[j] = oOrig.options[i].value;
   j++;
   oOrig.options[i] = null;
  }
 }
 function nm_add_item(sDest, sText, sValue, sSelected)
 {
  oDest = document.F1.elements[sDest];
  oDest.options[oDest.length] = new Option(sText, sValue);
  if (sSelected == 'selected')
  {
      oDest.options[oDest.length -1].selected = true;
  }
 }
 function in_array(aArray, sElem)
 {
  for (iCount = 0; iCount < aArray.length; iCount++)
  {
   if (sElem == aArray[iCount])
   {
    return true;
   }
  }
  return false;
 }
 function setLocale(oSel)
 {
  var sLocale = "";
  if (-1 < oSel.selectedIndex)
  {
   sLocale = oSel.options[oSel.selectedIndex].value;
  }
  document.F1.nmgp_idioma_novo.value = sLocale;
 }
 function setSchema(oSel)
 {
  var sLocale = "";
  if (-1 < oSel.selectedIndex)
  {
   sLocale = oSel.options[oSel.selectedIndex].value;
  }
  document.F1.nmgp_schema_f.value = sLocale;
 }
var scInsertFieldWithErrors = new Array();
<?php
foreach ($this->NM_ajax_info['fieldsWithErrors'] as $insertFieldName) {
?>
scInsertFieldWithErrors.push("<?php echo $insertFieldName; ?>");
<?php
}
?>
$(function() {
	scAjaxError_markFieldList(scInsertFieldWithErrors);
});
 </script>
<form  name="F1" method="post" 
               action="gs_form_pacientes_mob.php" 
               onsubmit="return false;" 
               target="_self">
<input type="hidden" name="nmgp_url_saida" value="">
<?php
if ('novo' == $this->nmgp_opcao || 'incluir' == $this->nmgp_opcao)
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_pacientes_mob']['insert_validation'] = md5(time() . rand(1, 99999));
?>
<input type="hidden" name="nmgp_ins_valid" value="<?php echo $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_pacientes_mob']['insert_validation']; ?>">
<?php
}
?>
<input type="hidden" name="nm_form_submit" value="1">
<input type="hidden" name="nmgp_idioma_novo" value="">
<input type="hidden" name="nmgp_schema_f" value="">
<input type="hidden" name="nmgp_opcao" value="">
<input type="hidden" name="nmgp_ancora" value="">
<input type="hidden" name="nmgp_num_form" value="<?php  echo $this->form_encode_input($nmgp_num_form); ?>">
<input type="hidden" name="nmgp_parms" value="">
<input type="hidden" name="script_case_init" value="<?php  echo $this->form_encode_input($this->Ini->sc_page); ?>">
<input type="hidden" name="NM_cancel_return_new" value="<?php echo $this->NM_cancel_return_new ?>">
<input type="hidden" name="csrf_token" value="<?php echo $this->scCsrfGetToken() ?>" />
<input type="hidden" name="id_cliente" value="<?php  echo $this->form_encode_input($this->id_cliente) ?>">
<input type="hidden" name="_sc_force_mobile" id="sc-id-mobile-control" value="" />
<?php
$_SESSION['scriptcase']['error_span_title']['gs_form_pacientes_mob'] = $this->Ini->Error_icon_span;
$_SESSION['scriptcase']['error_icon_title']['gs_form_pacientes_mob'] = '' != $this->Ini->Err_ico_title ? $this->Ini->path_icones . '/' . $this->Ini->Err_ico_title : '';
?>
<div style="display: none; position: absolute; z-index: 1000" id="id_error_display_table_frame">
<table class="scFormErrorTable scFormToastTable">
<tr><?php if ($this->Ini->Error_icon_span && '' != $this->Ini->Err_ico_title) { ?><td style="padding: 0px" rowspan="2"><img src="<?php echo $this->Ini->path_icones; ?>/<?php echo $this->Ini->Err_ico_title; ?>" style="border-width: 0px" align="top"></td><?php } ?><td class="scFormErrorTitle scFormToastTitle"><table style="border-collapse: collapse; border-width: 0px; width: 100%"><tr><td class="scFormErrorTitleFont" style="padding: 0px; vertical-align: top; width: 100%"><?php if (!$this->Ini->Error_icon_span && '' != $this->Ini->Err_ico_title) { ?><img src="<?php echo $this->Ini->path_icones; ?>/<?php echo $this->Ini->Err_ico_title; ?>" style="border-width: 0px" align="top">&nbsp;<?php } ?><?php echo $this->Ini->Nm_lang['lang_errm_errt'] ?></td><td style="padding: 0px; vertical-align: top"><?php echo nmButtonOutput($this->arr_buttons, "berrm_clse", "scAjaxHideErrorDisplay('table')", "scAjaxHideErrorDisplay('table')", "", "", "", "", "", "", "", $this->Ini->path_botoes, "", "", "", "", "");?>
</td></tr></table></td></tr>
<tr><td class="scFormErrorMessage scFormToastMessage"><span id="id_error_display_table_text"></span></td></tr>
</table>
</div>
<div style="display: none; position: absolute; z-index: 1000" id="id_message_display_frame">
 <table class="scFormMessageTable" id="id_message_display_content" style="width: 100%">
  <tr id="id_message_display_title_line">
   <td class="scFormMessageTitle" style="height: 20px"><?php
if ('' != $this->Ini->Msg_ico_title) {
?>
<img src="<?php echo $this->Ini->path_icones . '/' . $this->Ini->Msg_ico_title; ?>" style="border-width: 0px; vertical-align: middle">&nbsp;<?php
}
?>
<?php echo nmButtonOutput($this->arr_buttons, "bmessageclose", "_scAjaxMessageBtnClose()", "_scAjaxMessageBtnClose()", "id_message_display_close_icon", "", "", "float: right", "", "", "", $this->Ini->path_botoes, "", "", "", "", "");?>
<span id="id_message_display_title" style="vertical-align: middle"></span></td>
  </tr>
  <tr>
   <td class="scFormMessageMessage"><?php
if ('' != $this->Ini->Msg_ico_body) {
?>
<img id="id_message_display_body_icon" src="<?php echo $this->Ini->path_icones . '/' . $this->Ini->Msg_ico_body; ?>" style="border-width: 0px; vertical-align: middle">&nbsp;<?php
}
?>
<span id="id_message_display_text"></span><div id="id_message_display_buttond" style="display: none; text-align: center"><br /><input id="id_message_display_buttone" type="button" class="scButton_default" value="Ok" onClick="_scAjaxMessageBtnClick()" ></div></td>
  </tr>
 </table>
</div>
<?php
$msgDefClose = isset($this->arr_buttons['bmessageclose']) ? $this->arr_buttons['bmessageclose']['value'] : 'Ok';
?>
<script type="text/javascript">
var scMsgDefTitle = "<?php if (isset($this->Ini->Nm_lang['lang_usr_lang_othr_msgs_titl'])) {echo $this->Ini->Nm_lang['lang_usr_lang_othr_msgs_titl'];} ?>";
var scMsgDefButton = "Ok";
var scMsgDefClose = "<?php echo $msgDefClose; ?>";
var scMsgDefClick = "close";
var scMsgDefScInit = "<?php echo $this->Ini->page; ?>";
</script>
<?php
if ($this->record_insert_ok)
{
?>
<script type="text/javascript">
if (typeof sc_userSweetAlertDisplayed === "undefined" || !sc_userSweetAlertDisplayed) {
    _scAjaxShowMessage({message: "<?php echo $this->form_encode_input($this->Ini->Nm_lang['lang_othr_ajax_frmi']) ?>", title: "", isModal: false, timeout: sc_ajaxMsgTime, showButton: false, buttonLabel: "Ok", topPos: 0, leftPos: 0, width: 0, height: 0, redirUrl: "", redirTarget: "", redirParam: "", showClose: false, showBodyIcon: true, isToast: true, type: "success"});
}
sc_userSweetAlertDisplayed = false;
</script>
<?php
}
if ($this->record_delete_ok)
{
?>
<script type="text/javascript">
if (typeof sc_userSweetAlertDisplayed === "undefined" || !sc_userSweetAlertDisplayed) {
    _scAjaxShowMessage({message: "<?php echo $this->form_encode_input($this->Ini->Nm_lang['lang_othr_ajax_frmd']) ?>", title: "", isModal: false, timeout: sc_ajaxMsgTime, showButton: false, buttonLabel: "Ok", topPos: 0, leftPos: 0, width: 0, height: 0, redirUrl: "", redirTarget: "", redirParam: "", showClose: false, showBodyIcon: true, isToast: true, type: "success"});
}
sc_userSweetAlertDisplayed = false;
</script>
<?php
}
?>
<table id="main_table_form"  align="center" cellpadding=0 cellspacing=0  width="75%">
 <tr>
  <td>
  <div class="scFormBorder" style="<?php echo (isset($remove_border) ? $remove_border : ''); ?>">
   <table width='100%' cellspacing=0 cellpadding=0>
<?php
  if (!$this->Embutida_call && (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_pacientes_mob']['mostra_cab']) || $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_pacientes_mob']['mostra_cab'] != "N") && (!$_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_pacientes_mob']['dashboard_info']['under_dashboard'] || !$_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_pacientes_mob']['dashboard_info']['compact_mode'] || $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_pacientes_mob']['dashboard_info']['maximized']))
  {
?>
<tr><td>
<style>
#lin1_col1 { padding-left:9px; padding-top:7px;  height:27px; overflow:hidden; text-align:left;}			 
#lin1_col2 { padding-right:9px; padding-top:7px; height:27px; text-align:right; overflow:hidden;   font-size:12px; font-weight:normal;}
</style>

<div style="width: 100%">
 <div class="scFormHeader" style="height:11px; display: block; border-width:0px; "></div>
 <div style="height:37px; border-width:0px 0px 1px 0px;  border-style: dashed; border-color:#ddd; display: block">
 	<table style="width:100%; border-collapse:collapse; padding:0;">
    	<tr>
        	<td id="lin1_col1" class="scFormHeaderFont"><span><?php if ($this->nmgp_opcao == "novo") { echo "" . $this->Ini->Nm_lang['lang_othr_frmi_titl'] . " - Pacientes"; } else { echo "" . $this->Ini->Nm_lang['lang_othr_frmu_titl'] . " - Pacientes"; } ?></span></td>
            <td id="lin1_col2" class="scFormHeaderFont"><span><?php echo date($this->dateDefaultFormat()); ?></span></td>
        </tr>
    </table>		 
 </div>
</div>
</td></tr>
<?php
  }
?>
<tr><td>
<?php
if (($this->Embutida_form || !$this->Embutida_call || $this->Grid_editavel || $this->Embutida_multi || ($this->Embutida_call && 'on' == $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_pacientes_mob']['embutida_liga_form_btn_nav'])) && $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_pacientes_mob']['run_iframe'] != "F" && $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_pacientes_mob']['run_iframe'] != "R")
{
?>
    <table style="border-collapse: collapse; border-width: 0px; width: 100%"><tr><td class="scFormToolbar" style="padding: 0px; spacing: 0px">
    <table style="border-collapse: collapse; border-width: 0px; width: 100%">
    <tr> 
     <td nowrap align="left" valign="middle" width="33%" class="scFormToolbarPadding"> 
<?php
}
if (($this->Embutida_form || !$this->Embutida_call || $this->Grid_editavel || $this->Embutida_multi || ($this->Embutida_call && 'on' == $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_pacientes_mob']['embutida_liga_form_btn_nav'])) && $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_pacientes_mob']['run_iframe'] != "F" && $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_pacientes_mob']['run_iframe'] != "R")
{
    $NM_btn = false;
    if ($opcao_botoes != "novo") {
        $sCondStyle = ($this->nmgp_botoes['delete'] == "on") ? '' : 'display: none;';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "bexcluir", "scBtnFn_sys_format_exc()", "scBtnFn_sys_format_exc()", "sc_b_del_t", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "__NM_HINT__ (Ctrl + Delete)", "sc-unique-btn-7", "", "");?>
 
<?php
        $NM_btn = true;
    }
?> 
     </td> 
     <td nowrap align="center" valign="middle" width="33%" class="scFormToolbarPadding"> 
<?php 
    if ($opcao_botoes != "novo") {
        $sCondStyle = ($this->nmgp_botoes['new'] == "on") ? '' : 'display: none;';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "bnovo", "scBtnFn_sys_format_inc()", "scBtnFn_sys_format_inc()", "sc_b_new_t", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "__NM_HINT__ (Ctrl + Enter)", "sc-unique-btn-8", "", "");?>
 
<?php
        $NM_btn = true;
    }
    if (($opcao_botoes == "novo") && (!$this->Embutida_call || $this->sc_evento == "novo" || $this->sc_evento == "insert" || $this->sc_evento == "incluir")) {
        $sCondStyle = ($this->nmgp_botoes['insert'] == "on") ? '' : 'display: none;';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "bincluir", "scBtnFn_sys_format_inc()", "scBtnFn_sys_format_inc()", "sc_b_ins_t", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "__NM_HINT__ (Ctrl + Enter)", "sc-unique-btn-9", "", "");?>
 
<?php
        $NM_btn = true;
    }
    if (($opcao_botoes == "novo") && (!$this->Embutida_call || $this->sc_evento == "novo" || $this->sc_evento == "insert" || $this->sc_evento == "incluir")) {
        $sCondStyle = ($this->nmgp_botoes['insert'] == "on" && $this->nmgp_botoes['cancel'] == "on") && ($this->nm_flag_saida_novo != "S" || $this->nmgp_botoes['exit'] != "on") ? '' : 'display: none;';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "bcancelar", "scBtnFn_sys_format_cnl()", "scBtnFn_sys_format_cnl()", "sc_b_sai_t", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "__NM_HINT__ (Escape)", "sc-unique-btn-10", "", "");?>
 
<?php
        $NM_btn = true;
    }
    if ($opcao_botoes != "novo") {
        $sCondStyle = ($this->nmgp_botoes['update'] == "on") ? '' : 'display: none;';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "balterar", "scBtnFn_sys_format_alt()", "scBtnFn_sys_format_alt()", "sc_b_upd_t", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "__NM_HINT__ (Ctrl + S)", "sc-unique-btn-11", "", "");?>
 
<?php
        $NM_btn = true;
    }
?> 
     </td> 
     <td nowrap align="right" valign="middle" width="33%" class="scFormToolbarPadding"> 
<?php 
    if ('' != $this->url_webhelp) {
        $sCondStyle = '';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "bhelp", "scBtnFn_sys_format_hlp()", "scBtnFn_sys_format_hlp()", "sc_b_hlp_t", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "__NM_HINT__ (F1)", "", "", "");?>
 
<?php
        $NM_btn = true;
    }
    if (($opcao_botoes == "novo") && (isset($_SESSION['scriptcase']['nm_sc_retorno']) && !empty($_SESSION['scriptcase']['nm_sc_retorno']) && ($nm_apl_dependente != 1 || $this->nm_Start_new) && $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_pacientes_mob']['run_iframe'] != "F" && $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_pacientes_mob']['run_iframe'] != "R") && (!$this->Embutida_call) && ((!isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_pacientes_mob']['dashboard_info']['under_dashboard']) || !$_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_pacientes_mob']['dashboard_info']['under_dashboard']))) {
        $sCondStyle = (($this->nm_flag_saida_novo == "S" || ($this->nm_Start_new && !$this->aba_iframe)) && $this->nmgp_botoes['exit'] == "on") ? '' : 'display: none;';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "bvoltar", "scBtnFn_sys_format_sai()", "scBtnFn_sys_format_sai()", "sc_b_sai_t", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "", "sc-unique-btn-12", "", "");?>
 
<?php
        $NM_btn = true;
    }
    if (($opcao_botoes == "novo") && (!isset($_SESSION['scriptcase']['nm_sc_retorno']) || empty($_SESSION['scriptcase']['nm_sc_retorno']) || $nm_apl_dependente == 1 || $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_pacientes_mob']['run_iframe'] == "F" || $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_pacientes_mob']['run_iframe'] == "R") && (!$this->Embutida_call) && ((!isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_pacientes_mob']['dashboard_info']['under_dashboard']) || !$_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_pacientes_mob']['dashboard_info']['under_dashboard']))) {
        $sCondStyle = ($this->nm_flag_saida_novo == "S" && $this->nmgp_botoes['exit'] == "on") ? '' : 'display: none;';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "bvoltar", "scBtnFn_sys_format_sai()", "scBtnFn_sys_format_sai()", "sc_b_sai_t", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "", "sc-unique-btn-13", "", "");?>
 
<?php
        $NM_btn = true;
    }
    if (($opcao_botoes != "novo") && (!$this->Embutida_call) && ((!isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_pacientes_mob']['dashboard_info']['under_dashboard']) || !$_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_pacientes_mob']['dashboard_info']['under_dashboard'] || (isset($this->is_calendar_app) && $this->is_calendar_app)))) {
        $sCondStyle = (isset($_SESSION['scriptcase']['nm_sc_retorno']) && !empty($_SESSION['scriptcase']['nm_sc_retorno']) && $nm_apl_dependente != 1 && $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_pacientes_mob']['run_iframe'] != "F" && $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_pacientes_mob']['run_iframe'] != "R" && !$this->aba_iframe && $this->nmgp_botoes['exit'] == "on") ? '' : 'display: none;';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "bsair", "scBtnFn_sys_format_sai()", "scBtnFn_sys_format_sai()", "sc_b_sai_t", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "__NM_HINT__ (Alt + Q)", "sc-unique-btn-14", "", "");?>
 
<?php
        $NM_btn = true;
    }
    if (($opcao_botoes != "novo") && (!$this->Embutida_call) && ((!isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_pacientes_mob']['dashboard_info']['under_dashboard']) || !$_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_pacientes_mob']['dashboard_info']['under_dashboard'] || (isset($this->is_calendar_app) && $this->is_calendar_app)))) {
        $sCondStyle = (!isset($_SESSION['scriptcase']['nm_sc_retorno']) || empty($_SESSION['scriptcase']['nm_sc_retorno']) || $nm_apl_dependente == 1 || $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_pacientes_mob']['run_iframe'] == "F" || $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_pacientes_mob']['run_iframe'] == "R" || $this->aba_iframe || $this->nmgp_botoes['exit'] != "on") && ($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_pacientes_mob']['run_iframe'] != "R" && $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_pacientes_mob']['run_iframe'] != "F" && $this->nmgp_botoes['exit'] == "on") && ($nm_apl_dependente == 1 && $this->nmgp_botoes['exit'] == "on") ? '' : 'display: none;';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "bvoltar", "scBtnFn_sys_format_sai()", "scBtnFn_sys_format_sai()", "sc_b_sai_t", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "", "sc-unique-btn-15", "", "");?>
 
<?php
        $NM_btn = true;
    }
    if (($opcao_botoes != "novo") && (!$this->Embutida_call) && ((!isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_pacientes_mob']['dashboard_info']['under_dashboard']) || !$_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_pacientes_mob']['dashboard_info']['under_dashboard'] || (isset($this->is_calendar_app) && $this->is_calendar_app)))) {
        $sCondStyle = (!isset($_SESSION['scriptcase']['nm_sc_retorno']) || empty($_SESSION['scriptcase']['nm_sc_retorno']) || $nm_apl_dependente == 1 || $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_pacientes_mob']['run_iframe'] == "F" || $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_pacientes_mob']['run_iframe'] == "R" || $this->aba_iframe || $this->nmgp_botoes['exit'] != "on") && ($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_pacientes_mob']['run_iframe'] != "R" && $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_pacientes_mob']['run_iframe'] != "F" && $this->nmgp_botoes['exit'] == "on") && ($nm_apl_dependente != 1 || $this->nmgp_botoes['exit'] != "on") && ((!$this->aba_iframe || $this->is_calendar_app) && $this->nmgp_botoes['exit'] == "on") ? '' : 'display: none;';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "bsair", "scBtnFn_sys_format_sai()", "scBtnFn_sys_format_sai()", "sc_b_sai_t", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "__NM_HINT__ (Alt + Q)", "sc-unique-btn-16", "", "");?>
 
<?php
        $NM_btn = true;
    }
}
if (($this->Embutida_form || !$this->Embutida_call || $this->Grid_editavel || $this->Embutida_multi || ($this->Embutida_call && 'on' == $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_pacientes_mob']['embutida_liga_form_btn_nav'])) && $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_pacientes_mob']['run_iframe'] != "F" && $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_pacientes_mob']['run_iframe'] != "R")
{
?>
   </td></tr> 
   </table> 
   </td></tr></table> 
<?php
}
?>
<?php
if (!$NM_btn && isset($NM_ult_sep))
{
    echo "    <script language=\"javascript\">";
    echo "      document.getElementById('" .  $NM_ult_sep . "').style.display='none';";
    echo "    </script>";
}
unset($NM_ult_sep);
?>
<?php if ('novo' != $this->nmgp_opcao || $this->Embutida_form) { ?><script>nav_atualiza(Nav_permite_ret, Nav_permite_ava, 't');</script><?php } ?>
</td></tr> 
<tr><td>
<?php
       echo "<div id=\"sc-ui-empty-form\" class=\"scFormPageText\" style=\"padding: 10px; text-align: center; font-weight: bold" . ($this->nmgp_form_empty ? '' : '; display: none') . "\">";
       echo $this->Ini->Nm_lang['lang_errm_empt'];
       echo "</div>";
  if ($this->nmgp_form_empty)
  {
       if (!empty($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_pacientes_mob']['where_filter']))
       {
           $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_pacientes_mob']['empty_filter'] = true;
       }
  }
?>
<script type="text/javascript">
var pag_ativa = "gs_form_pacientes_mob_form0";
</script>
<ul class="scTabLine sc-ui-page-tab-line">
<?php
    $this->tabCssClass = array(
        'gs_form_pacientes_mob_form0' => array(
            'title' => "Información Basica",
            'class' => $nmgp_num_form == "gs_form_pacientes_mob_form0" ? "scTabActive" : "scTabInactive",
        ),
        'gs_form_pacientes_mob_form1' => array(
            'title' => "Información Comercial",
            'class' => $nmgp_num_form == "gs_form_pacientes_mob_form1" ? "scTabActive" : "scTabInactive",
        ),
        'gs_form_pacientes_mob_form3' => array(
            'title' => "Archivos importantes",
            'class' => $nmgp_num_form == "gs_form_pacientes_mob_form3" ? "scTabActive" : "scTabInactive",
        ),
        'gs_form_pacientes_mob_form4' => array(
            'title' => "Identificación",
            'class' => $nmgp_num_form == "gs_form_pacientes_mob_form4" ? "scTabActive" : "scTabInactive",
        ),
    );
        if (!empty($this->Ini->nm_hidden_pages)) {
                foreach ($this->Ini->nm_hidden_pages as $pageName => $pageStatus) {
                        if ('Información Basica' == $pageName && 'off' == $pageStatus) {
                                $this->tabCssClass['gs_form_pacientes_mob_form0']['class'] = 'scTabInactive';
                        }
                        if ('Información Comercial' == $pageName && 'off' == $pageStatus) {
                                $this->tabCssClass['gs_form_pacientes_mob_form1']['class'] = 'scTabInactive';
                        }
                        if ('Archivos importantes' == $pageName && 'off' == $pageStatus) {
                                $this->tabCssClass['gs_form_pacientes_mob_form3']['class'] = 'scTabInactive';
                        }
                        if ('Identificación' == $pageName && 'off' == $pageStatus) {
                                $this->tabCssClass['gs_form_pacientes_mob_form4']['class'] = 'scTabInactive';
                        }
                }
                $displayingPage = false;
                foreach ($this->tabCssClass as $pageInfo) {
                        if ('scTabActive' == $pageInfo['class']) {
                                $displayingPage = true;
                                break;
                        }
                }
                if (!$displayingPage) {
                        foreach ($this->tabCssClass as $pageForm => $pageInfo) {
                                if (!isset($this->Ini->nm_hidden_pages[ $pageInfo['title'] ]) || 'off' != $this->Ini->nm_hidden_pages[ $pageInfo['title'] ]) {
                                        $this->tabCssClass[$pageForm]['class'] = 'scTabActive';
                                        break;
                                }
                        }
                }
        }
?>
<?php
    $css_celula = $this->tabCssClass["gs_form_pacientes_mob_form0"]['class'];
?>
   <li id="id_gs_form_pacientes_mob_form0" class="<?php echo $css_celula; ?> sc-form-page">
    <a href="javascript: sc_exib_ocult_pag ('gs_form_pacientes_mob_form0')">
     Información Basica
    </a>
   </li>
<?php
    $css_celula = $this->tabCssClass["gs_form_pacientes_mob_form1"]['class'];
?>
   <li id="id_gs_form_pacientes_mob_form1" class="<?php echo $css_celula; ?> sc-form-page">
    <a href="javascript: sc_exib_ocult_pag ('gs_form_pacientes_mob_form1')">
     Información Comercial
    </a>
   </li>
<?php
    $css_celula = $this->tabCssClass["gs_form_pacientes_mob_form3"]['class'];
?>
   <li id="id_gs_form_pacientes_mob_form3" class="<?php echo $css_celula; ?> sc-form-page">
    <a href="javascript: sc_exib_ocult_pag ('gs_form_pacientes_mob_form3')">
     Archivos importantes
    </a>
   </li>
<?php
    $css_celula = $this->tabCssClass["gs_form_pacientes_mob_form4"]['class'];
?>
   <li id="id_gs_form_pacientes_mob_form4" class="<?php echo $css_celula; ?> sc-form-page">
    <a href="javascript: sc_exib_ocult_pag ('gs_form_pacientes_mob_form4')">
     Identificación
    </a>
   </li>
</ul>
<div style='clear:both'></div>
</td></tr> 
<tr><td style="padding: 0px">
<div id="gs_form_pacientes_mob_form0" style='display: none; width: 1px; height: 0px; overflow: scroll'>
<?php $sc_hidden_no = 1; $sc_hidden_yes = 0; ?>
   <a name="bloco_0"></a>
   <table width="100%" height="100%" cellpadding="0" cellspacing=0><tr valign="top"><td width="100%" height="">
<div id="div_hidden_bloco_0"><!-- bloco_c -->
<?php
   if (!isset($this->nmgp_cmp_hidden['cod_fidelizar']))
   {
       $this->nmgp_cmp_hidden['cod_fidelizar'] = 'off';
   }
   if (!isset($this->nmgp_cmp_hidden['usuario']))
   {
       $this->nmgp_cmp_hidden['usuario'] = 'off';
   }
?>
<TABLE align="center" id="hidden_bloco_0" class="scFormTable<?php echo $this->classes_100perc_fields['table'] ?>" width="100%" style="height: 100%;"><?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['fecha_ingreso']))
    {
        $this->nm_new_label['fecha_ingreso'] = "Fecha Ingreso";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $fecha_ingreso = $this->fecha_ingreso;
   $sStyleHidden_fecha_ingreso = '';
   if (isset($this->nmgp_cmp_hidden['fecha_ingreso']) && $this->nmgp_cmp_hidden['fecha_ingreso'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['fecha_ingreso']);
       $sStyleHidden_fecha_ingreso = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_fecha_ingreso = 'display: none;';
   $sStyleReadInp_fecha_ingreso = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['fecha_ingreso']) && $this->nmgp_cmp_readonly['fecha_ingreso'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['fecha_ingreso']);
       $sStyleReadLab_fecha_ingreso = '';
       $sStyleReadInp_fecha_ingreso = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['fecha_ingreso']) && $this->nmgp_cmp_hidden['fecha_ingreso'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="fecha_ingreso" value="<?php echo $this->form_encode_input($fecha_ingreso) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_fecha_ingreso_line" id="hidden_field_data_fecha_ingreso" style="<?php echo $sStyleHidden_fecha_ingreso; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_fecha_ingreso_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_fecha_ingreso_label" style=""><span id="id_label_fecha_ingreso"><?php echo $this->nm_new_label['fecha_ingreso']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["fecha_ingreso"]) &&  $this->nmgp_cmp_readonly["fecha_ingreso"] == "on") { 

 ?>
<input type="hidden" name="fecha_ingreso" value="<?php echo $this->form_encode_input($fecha_ingreso) . "\">" . $fecha_ingreso . ""; ?>
<?php } else { ?>
<span id="id_read_on_fecha_ingreso" class="sc-ui-readonly-fecha_ingreso css_fecha_ingreso_line" style="<?php echo $sStyleReadLab_fecha_ingreso; ?>"><?php echo $this->form_format_readonly("fecha_ingreso", $this->form_encode_input($fecha_ingreso)); ?></span><span id="id_read_off_fecha_ingreso" class="css_read_off_fecha_ingreso<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_fecha_ingreso; ?>"><?php
$tmp_form_data = $this->field_config['fecha_ingreso']['date_format'];
$tmp_form_data = str_replace('aaaa', 'yyyy', $tmp_form_data);
$tmp_form_data = str_replace('dd'  , $this->Ini->Nm_lang['lang_othr_date_days'], $tmp_form_data);
$tmp_form_data = str_replace('mm'  , $this->Ini->Nm_lang['lang_othr_date_mnth'], $tmp_form_data);
$tmp_form_data = str_replace('yyyy', $this->Ini->Nm_lang['lang_othr_date_year'], $tmp_form_data);
$tmp_form_data = str_replace('hh'  , $this->Ini->Nm_lang['lang_othr_date_hour'], $tmp_form_data);
$tmp_form_data = str_replace('ii'  , $this->Ini->Nm_lang['lang_othr_date_mint'], $tmp_form_data);
$tmp_form_data = str_replace('ss'  , $this->Ini->Nm_lang['lang_othr_date_scnd'], $tmp_form_data);
$tmp_form_data = str_replace(';'   , ' '                                       , $tmp_form_data);
?>
<?php
$miniCalendarButton = $this->jqueryButtonText('calendar');
if ('scButton_' == substr($miniCalendarButton[1], 0, 9)) {
    $miniCalendarButton[1] = substr($miniCalendarButton[1], 9);
}
?>
<span class='trigger-picker-<?php echo $miniCalendarButton[1]; ?>' style='display: inherit; width: 100%'>

 <input class="sc-js-input scFormObjectOdd css_fecha_ingreso_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_fecha_ingreso" type=text name="fecha_ingreso" value="<?php echo $this->form_encode_input($fecha_ingreso) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=10"; } ?> alt="{datatype: 'date', dateSep: '<?php echo $this->field_config['fecha_ingreso']['date_sep']; ?>', dateFormat: '<?php echo $this->field_config['fecha_ingreso']['date_format']; ?>', enterTab: true, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span>
</span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_fecha_ingreso_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_fecha_ingreso_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
   if (!isset($this->nm_new_label['tipo']))
   {
       $this->nm_new_label['tipo'] = "Categoría";
   }
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $tipo = $this->tipo;
   $sStyleHidden_tipo = '';
   if (isset($this->nmgp_cmp_hidden['tipo']) && $this->nmgp_cmp_hidden['tipo'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['tipo']);
       $sStyleHidden_tipo = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_tipo = 'display: none;';
   $sStyleReadInp_tipo = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['tipo']) && $this->nmgp_cmp_readonly['tipo'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['tipo']);
       $sStyleReadLab_tipo = '';
       $sStyleReadInp_tipo = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['tipo']) && $this->nmgp_cmp_hidden['tipo'] == 'off') { $sc_hidden_yes++; ?>
<input type=hidden name="tipo" value="<?php echo $this->form_encode_input($this->tipo) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_tipo_line" id="hidden_field_data_tipo" style="<?php echo $sStyleHidden_tipo; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_tipo_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_tipo_label" style=""><span id="id_label_tipo"><?php echo $this->nm_new_label['tipo']; ?></span><?php if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_pacientes_mob']['php_cmp_required']['tipo']) || $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_pacientes_mob']['php_cmp_required']['tipo'] == "on") { ?> <span class="scFormRequiredOdd">*</span> <?php }?></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["tipo"]) &&  $this->nmgp_cmp_readonly["tipo"] == "on") { 
 
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_pacientes_mob']['Lookup_tipo']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_pacientes_mob']['Lookup_tipo'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_pacientes_mob']['Lookup_tipo']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_pacientes_mob']['Lookup_tipo'] = array(); 
}
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_pacientes_mob']['Lookup_tipo']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_pacientes_mob']['Lookup_tipo'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_pacientes_mob']['Lookup_tipo']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_pacientes_mob']['Lookup_tipo'] = array(); 
    }

   $old_value_fecha_ingreso = $this->fecha_ingreso;
   $old_value_fecha_nacimiento = $this->fecha_nacimiento;
   $old_value_pais = $this->pais;
   $old_value_departamento = $this->departamento;
   $old_value_municipio = $this->municipio;
   $old_value_pais_nacimiento_gs = $this->pais_nacimiento_gs;
   $old_value_dep_nacimiento_gs = $this->dep_nacimiento_gs;
   $old_value_mun_nacimiento_gs = $this->mun_nacimiento_gs;
   $old_value_dscto_pago = $this->dscto_pago;
   $old_value_cupo = $this->cupo;
   $old_value_plazo = $this->plazo;
   $old_value_id_mandante = $this->id_mandante;
   $old_value_admon_aiu = $this->admon_aiu;
   $old_value_imprev_aiu = $this->imprev_aiu;
   $old_value_utilidad_aiu = $this->utilidad_aiu;
   $this->nm_tira_formatacao();
   $this->nm_converte_datas(false);


   $unformatted_value_fecha_ingreso = $this->fecha_ingreso;
   $unformatted_value_fecha_nacimiento = $this->fecha_nacimiento;
   $unformatted_value_pais = $this->pais;
   $unformatted_value_departamento = $this->departamento;
   $unformatted_value_municipio = $this->municipio;
   $unformatted_value_pais_nacimiento_gs = $this->pais_nacimiento_gs;
   $unformatted_value_dep_nacimiento_gs = $this->dep_nacimiento_gs;
   $unformatted_value_mun_nacimiento_gs = $this->mun_nacimiento_gs;
   $unformatted_value_dscto_pago = $this->dscto_pago;
   $unformatted_value_cupo = $this->cupo;
   $unformatted_value_plazo = $this->plazo;
   $unformatted_value_id_mandante = $this->id_mandante;
   $unformatted_value_admon_aiu = $this->admon_aiu;
   $unformatted_value_imprev_aiu = $this->imprev_aiu;
   $unformatted_value_utilidad_aiu = $this->utilidad_aiu;

   $impuestos_val_str = "''";
   if (!empty($this->impuestos))
   {
       if (is_array($this->impuestos))
       {
           $Tmp_array = $this->impuestos;
       }
       else
       {
           $Tmp_array = explode(";", $this->impuestos);
       }
       $impuestos_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $impuestos_val_str)
          {
             $impuestos_val_str .= ", ";
          }
          $impuestos_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $obligaciones_val_str = "''";
   if (!empty($this->obligaciones))
   {
       if (is_array($this->obligaciones))
       {
           $Tmp_array = $this->obligaciones;
       }
       else
       {
           $Tmp_array = explode(";", $this->obligaciones);
       }
       $obligaciones_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $obligaciones_val_str)
          {
             $obligaciones_val_str .= ", ";
          }
          $obligaciones_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $tributos_val_str = "''";
   if (!empty($this->tributos))
   {
       if (is_array($this->tributos))
       {
           $Tmp_array = $this->tributos;
       }
       else
       {
           $Tmp_array = explode(";", $this->tributos);
       }
       $tributos_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $tributos_val_str)
          {
             $tributos_val_str .= ", ";
          }
          $tributos_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $nm_comando = "SELECT id, nombre  FROM nom_lista_precios_art  ORDER BY nombre";

   $this->fecha_ingreso = $old_value_fecha_ingreso;
   $this->fecha_nacimiento = $old_value_fecha_nacimiento;
   $this->pais = $old_value_pais;
   $this->departamento = $old_value_departamento;
   $this->municipio = $old_value_municipio;
   $this->pais_nacimiento_gs = $old_value_pais_nacimiento_gs;
   $this->dep_nacimiento_gs = $old_value_dep_nacimiento_gs;
   $this->mun_nacimiento_gs = $old_value_mun_nacimiento_gs;
   $this->dscto_pago = $old_value_dscto_pago;
   $this->cupo = $old_value_cupo;
   $this->plazo = $old_value_plazo;
   $this->id_mandante = $old_value_id_mandante;
   $this->admon_aiu = $old_value_admon_aiu;
   $this->imprev_aiu = $old_value_imprev_aiu;
   $this->utilidad_aiu = $old_value_utilidad_aiu;

   $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_comando;
   $_SESSION['scriptcase']['sc_sql_ult_conexao'] = '';
   if ($nm_comando != "" && $rs = $this->Db->Execute($nm_comando))
   {
       while (!$rs->EOF) 
       { 
              $rs->fields[0] = str_replace(',', '.', $rs->fields[0]);
              $rs->fields[0] = (strpos(strtolower($rs->fields[0]), "e")) ? (float)$rs->fields[0] : $rs->fields[0];
              $rs->fields[0] = (string)$rs->fields[0];
              $nmgp_def_dados .= $rs->fields[1] . "?#?" ; 
              $nmgp_def_dados .= $rs->fields[0] . "?#?N?@?" ; 
              $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_pacientes_mob']['Lookup_tipo'][] = $rs->fields[0];
              $rs->MoveNext() ; 
       } 
       $rs->Close() ; 
   } 
   elseif ($GLOBALS["NM_ERRO_IBASE"] != 1 && $nm_comando != "")  
   {  
       $this->Erro->mensagem(__FILE__, __LINE__, "banco", $this->Ini->Nm_lang['lang_errm_dber'], $this->Db->ErrorMsg()); 
       exit; 
   } 
   $GLOBALS["NM_ERRO_IBASE"] = 0; 
   $x = 0; 
   $tipo_look = ""; 
   $todox = str_replace("?#?@?#?", "?#?@ ?#?", trim($nmgp_def_dados)) ; 
   $todo  = explode("?@?", $todox) ; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->tipo_1))
          {
              foreach ($this->tipo_1 as $tmp_tipo)
              {
                  if (trim($tmp_tipo) === trim($cadaselect[1])) { $tipo_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->tipo) === trim($cadaselect[1])) { $tipo_look .= $cadaselect[0]; } 
          $x++; 
   }

?>
<input type="hidden" name="tipo" value="<?php echo $this->form_encode_input($tipo) . "\">" . $tipo_look . ""; ?>
<?php } else { ?>
<?php
   $todo = $this->Form_lookup_tipo();
   $x = 0 ; 
   $tipo_look = ""; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->tipo_1))
          {
              foreach ($this->tipo_1 as $tmp_tipo)
              {
                  if (trim($tmp_tipo) === trim($cadaselect[1])) { $tipo_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->tipo) === trim($cadaselect[1])) { $tipo_look .= $cadaselect[0]; } 
          $x++; 
   }
          if (empty($tipo_look))
          {
              $tipo_look = $this->tipo;
          }
   $x = 0; 
   echo "<span id=\"id_read_on_tipo\" class=\"css_tipo_line\" style=\"" .  $sStyleReadLab_tipo . "\">" . $this->form_format_readonly("tipo", $this->form_encode_input($tipo_look)) . "</span><span id=\"id_read_off_tipo\" class=\"css_read_off_tipo" . $this->classes_100perc_fields['span_input'] . "\" style=\"white-space: nowrap; " . $sStyleReadInp_tipo . "\">";
   echo " <span id=\"idAjaxSelect_tipo\" class=\"" . $this->classes_100perc_fields['span_select'] . "\"><select class=\"sc-js-input scFormObjectOdd css_tipo_obj" . $this->classes_100perc_fields['input'] . "\" style=\"\" id=\"id_sc_field_tipo\" name=\"tipo\" size=\"1\" alt=\"{type: 'select', enterTab: true}\">" ; 
   echo "\r" ; 
   $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_pacientes_mob']['Lookup_tipo'][] = ''; 
   echo "  <option value=\"\">" . str_replace("<", "&lt;"," ") . "</option>" ; 
   while (!empty($todo[$x]) && !$nm_nao_carga) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          echo "  <option value=\"$cadaselect[1]\"" ; 
          if (trim($this->tipo) === trim($cadaselect[1])) 
          {
              echo " selected" ; 
          }
          if (strtoupper($cadaselect[2]) == "S") 
          {
              if (empty($this->tipo)) 
              {
                  echo " selected" ;
              } 
           } 
          echo ">" . str_replace('<', '&lt;',$cadaselect[0]) . "</option>" ; 
          echo "\r" ; 
          $x++ ; 
   }  ; 
   echo " </select></span>" ; 
   echo "\r" ; 
   if (isset($this->Ini->sc_lig_md5["form_nom_lista_precios_art"]) && $this->Ini->sc_lig_md5["form_nom_lista_precios_art"] == "S") {
       $Parms_Lig  = "nm_evt_ret_edit*scindo_ajax_gs_form_pacientes_mob_lkpedt_refresh_tipo*scoutnmgp_url_saida*scin*scoutsc_redir_atualiz*scinok*scout";
       $Md5_Lig    = "@SC_par@" . $this->form_encode_input($this->Ini->sc_page) . "@SC_par@gs_form_pacientes_mob@SC_par@" . md5($Parms_Lig);
       $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_pacientes_mob']['Lig_Md5'][md5($Parms_Lig)] = $Parms_Lig;
   } else {
       $Md5_Lig  = "nm_evt_ret_edit*scindo_ajax_gs_form_pacientes_mob_lkpedt_refresh_tipo*scoutnmgp_url_saida*scin*scoutsc_redir_atualiz*scinok*scout";
   }
 ?><?php echo nmButtonOutput($this->arr_buttons, "bform_lookuplink", "nm_submit_cap('" . $this->Ini->link_form_nom_lista_precios_art_edit. "', '" . $Md5_Lig . "')", "nm_submit_cap('" . $this->Ini->link_form_nom_lista_precios_art_edit. "', '" . $Md5_Lig . "')", "fldedt_tipo", "", "", "", "", "", "", $this->Ini->path_botoes, "", "", "", "", "");?>
<?php    echo "</span>";
?> 
<?php  }?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_tipo_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_tipo_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['act_inac']))
    {
        $this->nm_new_label['act_inac'] = "";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $act_inac = $this->act_inac;
   $sStyleHidden_act_inac = '';
   if (isset($this->nmgp_cmp_hidden['act_inac']) && $this->nmgp_cmp_hidden['act_inac'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['act_inac']);
       $sStyleHidden_act_inac = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_act_inac = 'display: none;';
   $sStyleReadInp_act_inac = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['act_inac']) && $this->nmgp_cmp_readonly['act_inac'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['act_inac']);
       $sStyleReadLab_act_inac = '';
       $sStyleReadInp_act_inac = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['act_inac']) && $this->nmgp_cmp_hidden['act_inac'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="act_inac" value="<?php echo $this->form_encode_input($act_inac) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_act_inac_line" id="hidden_field_data_act_inac" style="<?php echo $sStyleHidden_act_inac; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_act_inac_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_act_inac_label" style=""><span id="id_label_act_inac"><?php echo $this->nm_new_label['act_inac']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["act_inac"]) &&  $this->nmgp_cmp_readonly["act_inac"] == "on") { 

 if ("0" == $this->act_inac) { $act_inac_look = "Activo";} 
 if ("1" == $this->act_inac) { $act_inac_look = "Inactivo";} 
 if ("2" == $this->act_inac) { $act_inac_look = "Vetado";} 
?>
<input type="hidden" name="act_inac" value="<?php echo $this->form_encode_input($act_inac) . "\">" . $act_inac_look . ""; ?>
<?php } else { ?>

<?php

 if ("0" == $this->act_inac) { $act_inac_look = "Activo";} 
 if ("1" == $this->act_inac) { $act_inac_look = "Inactivo";} 
 if ("2" == $this->act_inac) { $act_inac_look = "Vetado";} 
?>
<span id="id_read_on_act_inac"  class="css_act_inac_line" style="<?php echo $sStyleReadLab_act_inac; ?>"><?php echo $this->form_format_readonly("act_inac", $this->form_encode_input($act_inac_look)); ?></span><span id="id_read_off_act_inac" class="css_read_off_act_inac css_act_inac_line" style="<?php echo $sStyleReadInp_act_inac; ?>"><div id="idAjaxRadio_act_inac" style="display: inline-block"  class="css_act_inac_line">
<TABLE cellspacing=0 cellpadding=0 border=0><TR>
  <TD class="scFormDataFontOdd css_act_inac_line"> <div class="sc radio">
<?php $tempOptionId = "id-opt-act_inac" . $sc_seq_vert . "-1"; ?>
    <input id="<?php echo $tempOptionId ?>"  class="sc-ui-radio-act_inac sc-ui-radio-act_inac sc-js-input" type=radio name="act_inac" value="0"
 alt="{type: 'radio', enterTab: true}"<?php $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_pacientes_mob']['Lookup_act_inac'][] = '0'; ?>
<?php  if ("0" == $this->act_inac)  { echo " checked" ;} ?><?php  if (empty($this->act_inac)) { echo " checked" ;} ?>  onClick="" ><span></span>
<label for="<?php echo $tempOptionId ?>">Activo</label> </div>
</TD>
  <TD class="scFormDataFontOdd css_act_inac_line"> <div class="sc radio">
<?php $tempOptionId = "id-opt-act_inac" . $sc_seq_vert . "-2"; ?>
    <input id="<?php echo $tempOptionId ?>"  class="sc-ui-radio-act_inac sc-ui-radio-act_inac sc-js-input" type=radio name="act_inac" value="1"
 alt="{type: 'radio', enterTab: true}"<?php $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_pacientes_mob']['Lookup_act_inac'][] = '1'; ?>
<?php  if ("1" == $this->act_inac)  { echo " checked" ;} ?>  onClick="" ><span></span>
<label for="<?php echo $tempOptionId ?>">Inactivo</label> </div>
</TD>
  <TD class="scFormDataFontOdd css_act_inac_line"> <div class="sc radio">
<?php $tempOptionId = "id-opt-act_inac" . $sc_seq_vert . "-3"; ?>
    <input id="<?php echo $tempOptionId ?>"  class="sc-ui-radio-act_inac sc-ui-radio-act_inac sc-js-input" type=radio name="act_inac" value="2"
 alt="{type: 'radio', enterTab: true}"<?php $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_pacientes_mob']['Lookup_act_inac'][] = '2'; ?>
<?php  if ("2" == $this->act_inac)  { echo " checked" ;} ?>  onClick="" ><span></span>
<label for="<?php echo $tempOptionId ?>">Vetado</label> </div>
</TD>
</TR></TABLE>
</div>
</span><?php  }?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_act_inac_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_act_inac_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 






<?php $sStyleHidden_act_inac_dumb = ('' == $sStyleHidden_act_inac) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_act_inac_dumb" style="<?php echo $sStyleHidden_act_inac_dumb; ?>"></TD>
   </tr>
<?php $sc_hidden_no = 1; ?>
</TABLE></div><!-- bloco_f -->
   </td>
   </tr></table>
   <a name="bloco_1"></a>
   <table width="100%" height="100%" cellpadding="0" cellspacing=0><tr valign="top"><td width="100%" height="">
<div id="div_hidden_bloco_1"><!-- bloco_c -->
<TABLE align="center" id="hidden_bloco_1" class="scFormTable<?php echo $this->classes_100perc_fields['table'] ?>" width="100%" style="height: 100%;">   <tr>


    <TD colspan="1" height="20" class="scFormBlock">
     <TABLE style="padding: 0px; spacing: 0px; border-width: 0px;" width="100%" height="100%">
      <TR>
       <TD align="" valign="" class="scFormBlockFont"><?php if ('' != $this->Ini->Block_img_exp && '' != $this->Ini->Block_img_col && !$this->Ini->Export_img_zip) { echo "<table style=\"border-collapse: collapse; height: 100%; width: 100%\"><tr><td style=\"vertical-align: middle; border-width: 0px; padding: 0px 2px 0px 0px\"><img id=\"SC_blk_pdf1\" src=\"" . $this->Ini->path_icones . "/" . $this->Ini->Block_img_col . "\" style=\"border: 0px; float: left\" class=\"sc-ui-block-control\"></td><td style=\"border-width: 0px; padding: 0px; width: 100%;\" class=\"scFormBlockAlign\">"; } ?>Información personal<?php if ('' != $this->Ini->Block_img_exp && '' != $this->Ini->Block_img_col && !$this->Ini->Export_img_zip) { echo "</td></tr></table>"; } ?></TD>
       
      </TR>
     </TABLE>
    </TD>




   </tr>
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
   if (!isset($this->nm_new_label['tipo_identi']))
   {
       $this->nm_new_label['tipo_identi'] = "Tipo Documento";
   }
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $tipo_identi = $this->tipo_identi;
   $sStyleHidden_tipo_identi = '';
   if (isset($this->nmgp_cmp_hidden['tipo_identi']) && $this->nmgp_cmp_hidden['tipo_identi'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['tipo_identi']);
       $sStyleHidden_tipo_identi = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_tipo_identi = 'display: none;';
   $sStyleReadInp_tipo_identi = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['tipo_identi']) && $this->nmgp_cmp_readonly['tipo_identi'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['tipo_identi']);
       $sStyleReadLab_tipo_identi = '';
       $sStyleReadInp_tipo_identi = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['tipo_identi']) && $this->nmgp_cmp_hidden['tipo_identi'] == 'off') { $sc_hidden_yes++; ?>
<input type=hidden name="tipo_identi" value="<?php echo $this->form_encode_input($this->tipo_identi) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_tipo_identi_line" id="hidden_field_data_tipo_identi" style="<?php echo $sStyleHidden_tipo_identi; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_tipo_identi_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_tipo_identi_label" style=""><span id="id_label_tipo_identi"><?php echo $this->nm_new_label['tipo_identi']; ?></span><?php if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_pacientes_mob']['php_cmp_required']['tipo_identi']) || $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_pacientes_mob']['php_cmp_required']['tipo_identi'] == "on") { ?> <span class="scFormRequiredOdd">*</span> <?php }?></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["tipo_identi"]) &&  $this->nmgp_cmp_readonly["tipo_identi"] == "on") { 
 
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_pacientes_mob']['Lookup_tipo_identi']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_pacientes_mob']['Lookup_tipo_identi'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_pacientes_mob']['Lookup_tipo_identi']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_pacientes_mob']['Lookup_tipo_identi'] = array(); 
}
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_pacientes_mob']['Lookup_tipo_identi']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_pacientes_mob']['Lookup_tipo_identi'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_pacientes_mob']['Lookup_tipo_identi']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_pacientes_mob']['Lookup_tipo_identi'] = array(); 
    }

   $old_value_fecha_ingreso = $this->fecha_ingreso;
   $old_value_fecha_nacimiento = $this->fecha_nacimiento;
   $old_value_pais = $this->pais;
   $old_value_departamento = $this->departamento;
   $old_value_municipio = $this->municipio;
   $old_value_pais_nacimiento_gs = $this->pais_nacimiento_gs;
   $old_value_dep_nacimiento_gs = $this->dep_nacimiento_gs;
   $old_value_mun_nacimiento_gs = $this->mun_nacimiento_gs;
   $old_value_dscto_pago = $this->dscto_pago;
   $old_value_cupo = $this->cupo;
   $old_value_plazo = $this->plazo;
   $old_value_id_mandante = $this->id_mandante;
   $old_value_admon_aiu = $this->admon_aiu;
   $old_value_imprev_aiu = $this->imprev_aiu;
   $old_value_utilidad_aiu = $this->utilidad_aiu;
   $this->nm_tira_formatacao();
   $this->nm_converte_datas(false);


   $unformatted_value_fecha_ingreso = $this->fecha_ingreso;
   $unformatted_value_fecha_nacimiento = $this->fecha_nacimiento;
   $unformatted_value_pais = $this->pais;
   $unformatted_value_departamento = $this->departamento;
   $unformatted_value_municipio = $this->municipio;
   $unformatted_value_pais_nacimiento_gs = $this->pais_nacimiento_gs;
   $unformatted_value_dep_nacimiento_gs = $this->dep_nacimiento_gs;
   $unformatted_value_mun_nacimiento_gs = $this->mun_nacimiento_gs;
   $unformatted_value_dscto_pago = $this->dscto_pago;
   $unformatted_value_cupo = $this->cupo;
   $unformatted_value_plazo = $this->plazo;
   $unformatted_value_id_mandante = $this->id_mandante;
   $unformatted_value_admon_aiu = $this->admon_aiu;
   $unformatted_value_imprev_aiu = $this->imprev_aiu;
   $unformatted_value_utilidad_aiu = $this->utilidad_aiu;

   $impuestos_val_str = "''";
   if (!empty($this->impuestos))
   {
       if (is_array($this->impuestos))
       {
           $Tmp_array = $this->impuestos;
       }
       else
       {
           $Tmp_array = explode(";", $this->impuestos);
       }
       $impuestos_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $impuestos_val_str)
          {
             $impuestos_val_str .= ", ";
          }
          $impuestos_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $obligaciones_val_str = "''";
   if (!empty($this->obligaciones))
   {
       if (is_array($this->obligaciones))
       {
           $Tmp_array = $this->obligaciones;
       }
       else
       {
           $Tmp_array = explode(";", $this->obligaciones);
       }
       $obligaciones_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $obligaciones_val_str)
          {
             $obligaciones_val_str .= ", ";
          }
          $obligaciones_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $tributos_val_str = "''";
   if (!empty($this->tributos))
   {
       if (is_array($this->tributos))
       {
           $Tmp_array = $this->tributos;
       }
       else
       {
           $Tmp_array = explode(";", $this->tributos);
       }
       $tributos_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $tributos_val_str)
          {
             $tributos_val_str .= ", ";
          }
          $tributos_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $nm_comando = "SELECT idtipo_identifica, nombre  FROM tipo_identifica  ORDER BY nombre";

   $this->fecha_ingreso = $old_value_fecha_ingreso;
   $this->fecha_nacimiento = $old_value_fecha_nacimiento;
   $this->pais = $old_value_pais;
   $this->departamento = $old_value_departamento;
   $this->municipio = $old_value_municipio;
   $this->pais_nacimiento_gs = $old_value_pais_nacimiento_gs;
   $this->dep_nacimiento_gs = $old_value_dep_nacimiento_gs;
   $this->mun_nacimiento_gs = $old_value_mun_nacimiento_gs;
   $this->dscto_pago = $old_value_dscto_pago;
   $this->cupo = $old_value_cupo;
   $this->plazo = $old_value_plazo;
   $this->id_mandante = $old_value_id_mandante;
   $this->admon_aiu = $old_value_admon_aiu;
   $this->imprev_aiu = $old_value_imprev_aiu;
   $this->utilidad_aiu = $old_value_utilidad_aiu;

   $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_comando;
   $_SESSION['scriptcase']['sc_sql_ult_conexao'] = '';
   if ($nm_comando != "" && $rs = $this->Db->Execute($nm_comando))
   {
       while (!$rs->EOF) 
       { 
              $rs->fields[0] = str_replace(',', '.', $rs->fields[0]);
              $rs->fields[0] = (strpos(strtolower($rs->fields[0]), "e")) ? (float)$rs->fields[0] : $rs->fields[0];
              $rs->fields[0] = (string)$rs->fields[0];
              $nmgp_def_dados .= $rs->fields[1] . "?#?" ; 
              $nmgp_def_dados .= $rs->fields[0] . "?#?N?@?" ; 
              $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_pacientes_mob']['Lookup_tipo_identi'][] = $rs->fields[0];
              $rs->MoveNext() ; 
       } 
       $rs->Close() ; 
   } 
   elseif ($GLOBALS["NM_ERRO_IBASE"] != 1 && $nm_comando != "")  
   {  
       $this->Erro->mensagem(__FILE__, __LINE__, "banco", $this->Ini->Nm_lang['lang_errm_dber'], $this->Db->ErrorMsg()); 
       exit; 
   } 
   $GLOBALS["NM_ERRO_IBASE"] = 0; 
   $x = 0; 
   $tipo_identi_look = ""; 
   $todox = str_replace("?#?@?#?", "?#?@ ?#?", trim($nmgp_def_dados)) ; 
   $todo  = explode("?@?", $todox) ; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->tipo_identi_1))
          {
              foreach ($this->tipo_identi_1 as $tmp_tipo_identi)
              {
                  if (trim($tmp_tipo_identi) === trim($cadaselect[1])) { $tipo_identi_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->tipo_identi) === trim($cadaselect[1])) { $tipo_identi_look .= $cadaselect[0]; } 
          $x++; 
   }

?>
<input type="hidden" name="tipo_identi" value="<?php echo $this->form_encode_input($tipo_identi) . "\">" . $tipo_identi_look . ""; ?>
<?php } else { ?>
<?php
   $todo = $this->Form_lookup_tipo_identi();
   $x = 0 ; 
   $tipo_identi_look = ""; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->tipo_identi_1))
          {
              foreach ($this->tipo_identi_1 as $tmp_tipo_identi)
              {
                  if (trim($tmp_tipo_identi) === trim($cadaselect[1])) { $tipo_identi_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->tipo_identi) === trim($cadaselect[1])) { $tipo_identi_look .= $cadaselect[0]; } 
          $x++; 
   }
          if (empty($tipo_identi_look))
          {
              $tipo_identi_look = $this->tipo_identi;
          }
   $x = 0; 
   echo "<span id=\"id_read_on_tipo_identi\" class=\"css_tipo_identi_line\" style=\"" .  $sStyleReadLab_tipo_identi . "\">" . $this->form_format_readonly("tipo_identi", $this->form_encode_input($tipo_identi_look)) . "</span><span id=\"id_read_off_tipo_identi\" class=\"css_read_off_tipo_identi" . $this->classes_100perc_fields['span_input'] . "\" style=\"white-space: nowrap; " . $sStyleReadInp_tipo_identi . "\">";
   echo " <span id=\"idAjaxSelect_tipo_identi\" class=\"" . $this->classes_100perc_fields['span_select'] . "\"><select class=\"sc-js-input scFormObjectOdd css_tipo_identi_obj" . $this->classes_100perc_fields['input'] . "\" style=\"\" id=\"id_sc_field_tipo_identi\" name=\"tipo_identi\" size=\"1\" alt=\"{type: 'select', enterTab: true}\">" ; 
   echo "\r" ; 
   $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_pacientes_mob']['Lookup_tipo_identi'][] = ''; 
   echo "  <option value=\"\">" . str_replace("<", "&lt;"," ") . "</option>" ; 
   while (!empty($todo[$x]) && !$nm_nao_carga) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          echo "  <option value=\"$cadaselect[1]\"" ; 
          if (trim($this->tipo_identi) === trim($cadaselect[1])) 
          {
              echo " selected" ; 
          }
          if (strtoupper($cadaselect[2]) == "S") 
          {
              if (empty($this->tipo_identi)) 
              {
                  echo " selected" ;
              } 
           } 
          echo ">" . str_replace('<', '&lt;',$cadaselect[0]) . "</option>" ; 
          echo "\r" ; 
          $x++ ; 
   }  ; 
   echo " </select></span>" ; 
   echo "\r" ; 
   echo "</span>";
?> 
<?php  }?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_tipo_identi_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_tipo_identi_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['identificacion']))
    {
        $this->nm_new_label['identificacion'] = "Identificación";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $identificacion = $this->identificacion;
   $sStyleHidden_identificacion = '';
   if (isset($this->nmgp_cmp_hidden['identificacion']) && $this->nmgp_cmp_hidden['identificacion'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['identificacion']);
       $sStyleHidden_identificacion = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_identificacion = 'display: none;';
   $sStyleReadInp_identificacion = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['identificacion']) && $this->nmgp_cmp_readonly['identificacion'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['identificacion']);
       $sStyleReadLab_identificacion = '';
       $sStyleReadInp_identificacion = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['identificacion']) && $this->nmgp_cmp_hidden['identificacion'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="identificacion" value="<?php echo $this->form_encode_input($identificacion) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_identificacion_line" id="hidden_field_data_identificacion" style="<?php echo $sStyleHidden_identificacion; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_identificacion_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_identificacion_label" style=""><span id="id_label_identificacion"><?php echo $this->nm_new_label['identificacion']; ?></span><?php if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_pacientes_mob']['php_cmp_required']['identificacion']) || $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_pacientes_mob']['php_cmp_required']['identificacion'] == "on") { ?> <span class="scFormRequiredOdd">*</span> <?php }?></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["identificacion"]) &&  $this->nmgp_cmp_readonly["identificacion"] == "on") { 

 ?>
<input type="hidden" name="identificacion" value="<?php echo $this->form_encode_input($identificacion) . "\">" . $identificacion . ""; ?>
<?php } else { ?>
<span id="id_read_on_identificacion" class="sc-ui-readonly-identificacion css_identificacion_line" style="<?php echo $sStyleReadLab_identificacion; ?>"><?php echo $this->form_format_readonly("identificacion", $this->form_encode_input($this->identificacion)); ?></span><span id="id_read_off_identificacion" class="css_read_off_identificacion<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_identificacion; ?>">
 <input class="sc-js-input scFormObjectOdd css_identificacion_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_identificacion" type=text name="identificacion" value="<?php echo $this->form_encode_input($identificacion) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=45"; } ?> maxlength=45 alt="{datatype: 'text', maxLength: 45, allowedChars: '<?php echo $this->allowedCharsCharset("abcdefghijklmnopqrstuvwxyz0123456789") ?>', lettersCase: '', enterTab: true, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_identificacion_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_identificacion_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['digito_verifica']))
    {
        $this->nm_new_label['digito_verifica'] = "DV";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $digito_verifica = $this->digito_verifica;
   $sStyleHidden_digito_verifica = '';
   if (isset($this->nmgp_cmp_hidden['digito_verifica']) && $this->nmgp_cmp_hidden['digito_verifica'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['digito_verifica']);
       $sStyleHidden_digito_verifica = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_digito_verifica = 'display: none;';
   $sStyleReadInp_digito_verifica = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['digito_verifica']) && $this->nmgp_cmp_readonly['digito_verifica'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['digito_verifica']);
       $sStyleReadLab_digito_verifica = '';
       $sStyleReadInp_digito_verifica = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['digito_verifica']) && $this->nmgp_cmp_hidden['digito_verifica'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="digito_verifica" value="<?php echo $this->form_encode_input($digito_verifica) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_digito_verifica_line" id="hidden_field_data_digito_verifica" style="<?php echo $sStyleHidden_digito_verifica; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_digito_verifica_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_digito_verifica_label" style=""><span id="id_label_digito_verifica"><?php echo $this->nm_new_label['digito_verifica']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["digito_verifica"]) &&  $this->nmgp_cmp_readonly["digito_verifica"] == "on") { 

 ?>
<input type="hidden" name="digito_verifica" value="<?php echo $this->form_encode_input($digito_verifica) . "\">" . $digito_verifica . ""; ?>
<?php } else { ?>
<span id="id_read_on_digito_verifica" class="sc-ui-readonly-digito_verifica css_digito_verifica_line" style="<?php echo $sStyleReadLab_digito_verifica; ?>"><?php echo $this->form_format_readonly("digito_verifica", $this->form_encode_input($this->digito_verifica)); ?></span><span id="id_read_off_digito_verifica" class="css_read_off_digito_verifica<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_digito_verifica; ?>">
 <input class="sc-js-input scFormObjectOdd css_digito_verifica_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_digito_verifica" type=text name="digito_verifica" value="<?php echo $this->form_encode_input($digito_verifica) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=2"; } ?> maxlength=5 alt="{datatype: 'text', maxLength: 5, allowedChars: '<?php echo $this->allowedCharsCharset("") ?>', lettersCase: '', enterTab: true, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_digito_verifica_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_digito_verifica_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['primer_nom']))
    {
        $this->nm_new_label['primer_nom'] = "Primer Nombre";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $primer_nom = $this->primer_nom;
   $sStyleHidden_primer_nom = '';
   if (isset($this->nmgp_cmp_hidden['primer_nom']) && $this->nmgp_cmp_hidden['primer_nom'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['primer_nom']);
       $sStyleHidden_primer_nom = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_primer_nom = 'display: none;';
   $sStyleReadInp_primer_nom = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['primer_nom']) && $this->nmgp_cmp_readonly['primer_nom'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['primer_nom']);
       $sStyleReadLab_primer_nom = '';
       $sStyleReadInp_primer_nom = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['primer_nom']) && $this->nmgp_cmp_hidden['primer_nom'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="primer_nom" value="<?php echo $this->form_encode_input($primer_nom) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_primer_nom_line" id="hidden_field_data_primer_nom" style="<?php echo $sStyleHidden_primer_nom; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_primer_nom_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_primer_nom_label" style=""><span id="id_label_primer_nom"><?php echo $this->nm_new_label['primer_nom']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["primer_nom"]) &&  $this->nmgp_cmp_readonly["primer_nom"] == "on") { 

 ?>
<input type="hidden" name="primer_nom" value="<?php echo $this->form_encode_input($primer_nom) . "\">" . $primer_nom . ""; ?>
<?php } else { ?>
<span id="id_read_on_primer_nom" class="sc-ui-readonly-primer_nom css_primer_nom_line" style="<?php echo $sStyleReadLab_primer_nom; ?>"><?php echo $this->form_format_readonly("primer_nom", $this->form_encode_input($this->primer_nom)); ?></span><span id="id_read_off_primer_nom" class="css_read_off_primer_nom<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_primer_nom; ?>">
 <input class="sc-js-input scFormObjectOdd css_primer_nom_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_primer_nom" type=text name="primer_nom" value="<?php echo $this->form_encode_input($primer_nom) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=45"; } ?> maxlength=45 alt="{datatype: 'text', maxLength: 45, allowedChars: '<?php echo $this->allowedCharsCharset("") ?>', lettersCase: 'upper', enterTab: true, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_primer_nom_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_primer_nom_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['segundo_nom']))
    {
        $this->nm_new_label['segundo_nom'] = "Segundo Nombre";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $segundo_nom = $this->segundo_nom;
   $sStyleHidden_segundo_nom = '';
   if (isset($this->nmgp_cmp_hidden['segundo_nom']) && $this->nmgp_cmp_hidden['segundo_nom'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['segundo_nom']);
       $sStyleHidden_segundo_nom = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_segundo_nom = 'display: none;';
   $sStyleReadInp_segundo_nom = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['segundo_nom']) && $this->nmgp_cmp_readonly['segundo_nom'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['segundo_nom']);
       $sStyleReadLab_segundo_nom = '';
       $sStyleReadInp_segundo_nom = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['segundo_nom']) && $this->nmgp_cmp_hidden['segundo_nom'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="segundo_nom" value="<?php echo $this->form_encode_input($segundo_nom) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_segundo_nom_line" id="hidden_field_data_segundo_nom" style="<?php echo $sStyleHidden_segundo_nom; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_segundo_nom_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_segundo_nom_label" style=""><span id="id_label_segundo_nom"><?php echo $this->nm_new_label['segundo_nom']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["segundo_nom"]) &&  $this->nmgp_cmp_readonly["segundo_nom"] == "on") { 

 ?>
<input type="hidden" name="segundo_nom" value="<?php echo $this->form_encode_input($segundo_nom) . "\">" . $segundo_nom . ""; ?>
<?php } else { ?>
<span id="id_read_on_segundo_nom" class="sc-ui-readonly-segundo_nom css_segundo_nom_line" style="<?php echo $sStyleReadLab_segundo_nom; ?>"><?php echo $this->form_format_readonly("segundo_nom", $this->form_encode_input($this->segundo_nom)); ?></span><span id="id_read_off_segundo_nom" class="css_read_off_segundo_nom<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_segundo_nom; ?>">
 <input class="sc-js-input scFormObjectOdd css_segundo_nom_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_segundo_nom" type=text name="segundo_nom" value="<?php echo $this->form_encode_input($segundo_nom) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=45"; } ?> maxlength=45 alt="{datatype: 'text', maxLength: 45, allowedChars: '<?php echo $this->allowedCharsCharset("") ?>', lettersCase: 'upper', enterTab: true, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_segundo_nom_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_segundo_nom_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['primer_apell']))
    {
        $this->nm_new_label['primer_apell'] = "Primer Apellido";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $primer_apell = $this->primer_apell;
   $sStyleHidden_primer_apell = '';
   if (isset($this->nmgp_cmp_hidden['primer_apell']) && $this->nmgp_cmp_hidden['primer_apell'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['primer_apell']);
       $sStyleHidden_primer_apell = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_primer_apell = 'display: none;';
   $sStyleReadInp_primer_apell = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['primer_apell']) && $this->nmgp_cmp_readonly['primer_apell'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['primer_apell']);
       $sStyleReadLab_primer_apell = '';
       $sStyleReadInp_primer_apell = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['primer_apell']) && $this->nmgp_cmp_hidden['primer_apell'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="primer_apell" value="<?php echo $this->form_encode_input($primer_apell) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_primer_apell_line" id="hidden_field_data_primer_apell" style="<?php echo $sStyleHidden_primer_apell; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_primer_apell_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_primer_apell_label" style=""><span id="id_label_primer_apell"><?php echo $this->nm_new_label['primer_apell']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["primer_apell"]) &&  $this->nmgp_cmp_readonly["primer_apell"] == "on") { 

 ?>
<input type="hidden" name="primer_apell" value="<?php echo $this->form_encode_input($primer_apell) . "\">" . $primer_apell . ""; ?>
<?php } else { ?>
<span id="id_read_on_primer_apell" class="sc-ui-readonly-primer_apell css_primer_apell_line" style="<?php echo $sStyleReadLab_primer_apell; ?>"><?php echo $this->form_format_readonly("primer_apell", $this->form_encode_input($this->primer_apell)); ?></span><span id="id_read_off_primer_apell" class="css_read_off_primer_apell<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_primer_apell; ?>">
 <input class="sc-js-input scFormObjectOdd css_primer_apell_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_primer_apell" type=text name="primer_apell" value="<?php echo $this->form_encode_input($primer_apell) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=45"; } ?> maxlength=45 alt="{datatype: 'text', maxLength: 45, allowedChars: '<?php echo $this->allowedCharsCharset("") ?>', lettersCase: 'upper', enterTab: true, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_primer_apell_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_primer_apell_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['segundo_apell']))
    {
        $this->nm_new_label['segundo_apell'] = "Segundo Apellido";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $segundo_apell = $this->segundo_apell;
   $sStyleHidden_segundo_apell = '';
   if (isset($this->nmgp_cmp_hidden['segundo_apell']) && $this->nmgp_cmp_hidden['segundo_apell'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['segundo_apell']);
       $sStyleHidden_segundo_apell = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_segundo_apell = 'display: none;';
   $sStyleReadInp_segundo_apell = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['segundo_apell']) && $this->nmgp_cmp_readonly['segundo_apell'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['segundo_apell']);
       $sStyleReadLab_segundo_apell = '';
       $sStyleReadInp_segundo_apell = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['segundo_apell']) && $this->nmgp_cmp_hidden['segundo_apell'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="segundo_apell" value="<?php echo $this->form_encode_input($segundo_apell) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_segundo_apell_line" id="hidden_field_data_segundo_apell" style="<?php echo $sStyleHidden_segundo_apell; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_segundo_apell_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_segundo_apell_label" style=""><span id="id_label_segundo_apell"><?php echo $this->nm_new_label['segundo_apell']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["segundo_apell"]) &&  $this->nmgp_cmp_readonly["segundo_apell"] == "on") { 

 ?>
<input type="hidden" name="segundo_apell" value="<?php echo $this->form_encode_input($segundo_apell) . "\">" . $segundo_apell . ""; ?>
<?php } else { ?>
<span id="id_read_on_segundo_apell" class="sc-ui-readonly-segundo_apell css_segundo_apell_line" style="<?php echo $sStyleReadLab_segundo_apell; ?>"><?php echo $this->form_format_readonly("segundo_apell", $this->form_encode_input($this->segundo_apell)); ?></span><span id="id_read_off_segundo_apell" class="css_read_off_segundo_apell<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_segundo_apell; ?>">
 <input class="sc-js-input scFormObjectOdd css_segundo_apell_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_segundo_apell" type=text name="segundo_apell" value="<?php echo $this->form_encode_input($segundo_apell) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=45"; } ?> maxlength=45 alt="{datatype: 'text', maxLength: 45, allowedChars: '<?php echo $this->allowedCharsCharset("") ?>', lettersCase: 'upper', enterTab: true, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_segundo_apell_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_segundo_apell_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
   if (!isset($this->nm_new_label['sexo']))
   {
       $this->nm_new_label['sexo'] = "Sexo";
   }
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $sexo = $this->sexo;
   $sStyleHidden_sexo = '';
   if (isset($this->nmgp_cmp_hidden['sexo']) && $this->nmgp_cmp_hidden['sexo'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['sexo']);
       $sStyleHidden_sexo = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_sexo = 'display: none;';
   $sStyleReadInp_sexo = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['sexo']) && $this->nmgp_cmp_readonly['sexo'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['sexo']);
       $sStyleReadLab_sexo = '';
       $sStyleReadInp_sexo = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['sexo']) && $this->nmgp_cmp_hidden['sexo'] == 'off') { $sc_hidden_yes++; ?>
<input type=hidden name="sexo" value="<?php echo $this->form_encode_input($this->sexo) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_sexo_line" id="hidden_field_data_sexo" style="<?php echo $sStyleHidden_sexo; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_sexo_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_sexo_label" style=""><span id="id_label_sexo"><?php echo $this->nm_new_label['sexo']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["sexo"]) &&  $this->nmgp_cmp_readonly["sexo"] == "on") { 
 
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_pacientes_mob']['Lookup_sexo']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_pacientes_mob']['Lookup_sexo'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_pacientes_mob']['Lookup_sexo']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_pacientes_mob']['Lookup_sexo'] = array(); 
}
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_pacientes_mob']['Lookup_sexo']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_pacientes_mob']['Lookup_sexo'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_pacientes_mob']['Lookup_sexo']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_pacientes_mob']['Lookup_sexo'] = array(); 
    }

   $old_value_fecha_ingreso = $this->fecha_ingreso;
   $old_value_fecha_nacimiento = $this->fecha_nacimiento;
   $old_value_pais = $this->pais;
   $old_value_departamento = $this->departamento;
   $old_value_municipio = $this->municipio;
   $old_value_pais_nacimiento_gs = $this->pais_nacimiento_gs;
   $old_value_dep_nacimiento_gs = $this->dep_nacimiento_gs;
   $old_value_mun_nacimiento_gs = $this->mun_nacimiento_gs;
   $old_value_dscto_pago = $this->dscto_pago;
   $old_value_cupo = $this->cupo;
   $old_value_plazo = $this->plazo;
   $old_value_id_mandante = $this->id_mandante;
   $old_value_admon_aiu = $this->admon_aiu;
   $old_value_imprev_aiu = $this->imprev_aiu;
   $old_value_utilidad_aiu = $this->utilidad_aiu;
   $this->nm_tira_formatacao();
   $this->nm_converte_datas(false);


   $unformatted_value_fecha_ingreso = $this->fecha_ingreso;
   $unformatted_value_fecha_nacimiento = $this->fecha_nacimiento;
   $unformatted_value_pais = $this->pais;
   $unformatted_value_departamento = $this->departamento;
   $unformatted_value_municipio = $this->municipio;
   $unformatted_value_pais_nacimiento_gs = $this->pais_nacimiento_gs;
   $unformatted_value_dep_nacimiento_gs = $this->dep_nacimiento_gs;
   $unformatted_value_mun_nacimiento_gs = $this->mun_nacimiento_gs;
   $unformatted_value_dscto_pago = $this->dscto_pago;
   $unformatted_value_cupo = $this->cupo;
   $unformatted_value_plazo = $this->plazo;
   $unformatted_value_id_mandante = $this->id_mandante;
   $unformatted_value_admon_aiu = $this->admon_aiu;
   $unformatted_value_imprev_aiu = $this->imprev_aiu;
   $unformatted_value_utilidad_aiu = $this->utilidad_aiu;

   $impuestos_val_str = "''";
   if (!empty($this->impuestos))
   {
       if (is_array($this->impuestos))
       {
           $Tmp_array = $this->impuestos;
       }
       else
       {
           $Tmp_array = explode(";", $this->impuestos);
       }
       $impuestos_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $impuestos_val_str)
          {
             $impuestos_val_str .= ", ";
          }
          $impuestos_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $obligaciones_val_str = "''";
   if (!empty($this->obligaciones))
   {
       if (is_array($this->obligaciones))
       {
           $Tmp_array = $this->obligaciones;
       }
       else
       {
           $Tmp_array = explode(";", $this->obligaciones);
       }
       $obligaciones_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $obligaciones_val_str)
          {
             $obligaciones_val_str .= ", ";
          }
          $obligaciones_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $tributos_val_str = "''";
   if (!empty($this->tributos))
   {
       if (is_array($this->tributos))
       {
           $Tmp_array = $this->tributos;
       }
       else
       {
           $Tmp_array = explode(";", $this->tributos);
       }
       $tributos_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $tributos_val_str)
          {
             $tributos_val_str .= ", ";
          }
          $tributos_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $nm_comando = "SELECT id, nombre  FROM estado_sexo  ORDER BY nombre";

   $this->fecha_ingreso = $old_value_fecha_ingreso;
   $this->fecha_nacimiento = $old_value_fecha_nacimiento;
   $this->pais = $old_value_pais;
   $this->departamento = $old_value_departamento;
   $this->municipio = $old_value_municipio;
   $this->pais_nacimiento_gs = $old_value_pais_nacimiento_gs;
   $this->dep_nacimiento_gs = $old_value_dep_nacimiento_gs;
   $this->mun_nacimiento_gs = $old_value_mun_nacimiento_gs;
   $this->dscto_pago = $old_value_dscto_pago;
   $this->cupo = $old_value_cupo;
   $this->plazo = $old_value_plazo;
   $this->id_mandante = $old_value_id_mandante;
   $this->admon_aiu = $old_value_admon_aiu;
   $this->imprev_aiu = $old_value_imprev_aiu;
   $this->utilidad_aiu = $old_value_utilidad_aiu;

   $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_comando;
   $_SESSION['scriptcase']['sc_sql_ult_conexao'] = '';
   if ($nm_comando != "" && $rs = $this->Db->Execute($nm_comando))
   {
       while (!$rs->EOF) 
       { 
              $rs->fields[0] = str_replace(',', '.', $rs->fields[0]);
              $rs->fields[0] = (strpos(strtolower($rs->fields[0]), "e")) ? (float)$rs->fields[0] : $rs->fields[0];
              $rs->fields[0] = (string)$rs->fields[0];
              $nmgp_def_dados .= $rs->fields[1] . "?#?" ; 
              $nmgp_def_dados .= $rs->fields[0] . "?#?N?@?" ; 
              $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_pacientes_mob']['Lookup_sexo'][] = $rs->fields[0];
              $rs->MoveNext() ; 
       } 
       $rs->Close() ; 
   } 
   elseif ($GLOBALS["NM_ERRO_IBASE"] != 1 && $nm_comando != "")  
   {  
       $this->Erro->mensagem(__FILE__, __LINE__, "banco", $this->Ini->Nm_lang['lang_errm_dber'], $this->Db->ErrorMsg()); 
       exit; 
   } 
   $GLOBALS["NM_ERRO_IBASE"] = 0; 
   $x = 0; 
   $sexo_look = ""; 
   $todox = str_replace("?#?@?#?", "?#?@ ?#?", trim($nmgp_def_dados)) ; 
   $todo  = explode("?@?", $todox) ; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->sexo_1))
          {
              foreach ($this->sexo_1 as $tmp_sexo)
              {
                  if (trim($tmp_sexo) === trim($cadaselect[1])) { $sexo_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->sexo) === trim($cadaselect[1])) { $sexo_look .= $cadaselect[0]; } 
          $x++; 
   }

?>
<input type="hidden" name="sexo" value="<?php echo $this->form_encode_input($sexo) . "\">" . $sexo_look . ""; ?>
<?php } else { ?>
<?php
   $todo = $this->Form_lookup_sexo();
   $x = 0 ; 
   $sexo_look = ""; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->sexo_1))
          {
              foreach ($this->sexo_1 as $tmp_sexo)
              {
                  if (trim($tmp_sexo) === trim($cadaselect[1])) { $sexo_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->sexo) === trim($cadaselect[1])) { $sexo_look .= $cadaselect[0]; } 
          $x++; 
   }
          if (empty($sexo_look))
          {
              $sexo_look = $this->sexo;
          }
   $x = 0; 
   echo "<span id=\"id_read_on_sexo\" class=\"css_sexo_line\" style=\"" .  $sStyleReadLab_sexo . "\">" . $this->form_format_readonly("sexo", $this->form_encode_input($sexo_look)) . "</span><span id=\"id_read_off_sexo\" class=\"css_read_off_sexo" . $this->classes_100perc_fields['span_input'] . "\" style=\"white-space: nowrap; " . $sStyleReadInp_sexo . "\">";
   echo " <span id=\"idAjaxSelect_sexo\" class=\"" . $this->classes_100perc_fields['span_select'] . "\"><select class=\"sc-js-input scFormObjectOdd css_sexo_obj" . $this->classes_100perc_fields['input'] . "\" style=\"\" id=\"id_sc_field_sexo\" name=\"sexo\" size=\"1\" alt=\"{type: 'select', enterTab: true}\">" ; 
   echo "\r" ; 
   while (!empty($todo[$x]) && !$nm_nao_carga) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          echo "  <option value=\"$cadaselect[1]\"" ; 
          if (trim($this->sexo) === trim($cadaselect[1])) 
          {
              echo " selected" ; 
          }
          if (strtoupper($cadaselect[2]) == "S") 
          {
              if (empty($this->sexo)) 
              {
                  echo " selected" ;
              } 
           } 
          echo ">" . str_replace('<', '&lt;',$cadaselect[0]) . "</option>" ; 
          echo "\r" ; 
          $x++ ; 
   }  ; 
   echo " </select></span>" ; 
   echo "\r" ; 
   echo "</span>";
?> 
<?php  }?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_sexo_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_sexo_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['fecha_nacimiento']))
    {
        $this->nm_new_label['fecha_nacimiento'] = "Fecha Nacimiento";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $fecha_nacimiento = $this->fecha_nacimiento;
   $sStyleHidden_fecha_nacimiento = '';
   if (isset($this->nmgp_cmp_hidden['fecha_nacimiento']) && $this->nmgp_cmp_hidden['fecha_nacimiento'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['fecha_nacimiento']);
       $sStyleHidden_fecha_nacimiento = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_fecha_nacimiento = 'display: none;';
   $sStyleReadInp_fecha_nacimiento = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['fecha_nacimiento']) && $this->nmgp_cmp_readonly['fecha_nacimiento'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['fecha_nacimiento']);
       $sStyleReadLab_fecha_nacimiento = '';
       $sStyleReadInp_fecha_nacimiento = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['fecha_nacimiento']) && $this->nmgp_cmp_hidden['fecha_nacimiento'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="fecha_nacimiento" value="<?php echo $this->form_encode_input($fecha_nacimiento) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_fecha_nacimiento_line" id="hidden_field_data_fecha_nacimiento" style="<?php echo $sStyleHidden_fecha_nacimiento; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_fecha_nacimiento_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_fecha_nacimiento_label" style=""><span id="id_label_fecha_nacimiento"><?php echo $this->nm_new_label['fecha_nacimiento']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["fecha_nacimiento"]) &&  $this->nmgp_cmp_readonly["fecha_nacimiento"] == "on") { 

 ?>
<input type="hidden" name="fecha_nacimiento" value="<?php echo $this->form_encode_input($fecha_nacimiento) . "\">" . $fecha_nacimiento . ""; ?>
<?php } else { ?>
<span id="id_read_on_fecha_nacimiento" class="sc-ui-readonly-fecha_nacimiento css_fecha_nacimiento_line" style="<?php echo $sStyleReadLab_fecha_nacimiento; ?>"><?php echo $this->form_format_readonly("fecha_nacimiento", $this->form_encode_input($fecha_nacimiento)); ?></span><span id="id_read_off_fecha_nacimiento" class="css_read_off_fecha_nacimiento<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_fecha_nacimiento; ?>"><?php
$tmp_form_data = $this->field_config['fecha_nacimiento']['date_format'];
$tmp_form_data = str_replace('aaaa', 'yyyy', $tmp_form_data);
$tmp_form_data = str_replace('dd'  , $this->Ini->Nm_lang['lang_othr_date_days'], $tmp_form_data);
$tmp_form_data = str_replace('mm'  , $this->Ini->Nm_lang['lang_othr_date_mnth'], $tmp_form_data);
$tmp_form_data = str_replace('yyyy', $this->Ini->Nm_lang['lang_othr_date_year'], $tmp_form_data);
$tmp_form_data = str_replace('hh'  , $this->Ini->Nm_lang['lang_othr_date_hour'], $tmp_form_data);
$tmp_form_data = str_replace('ii'  , $this->Ini->Nm_lang['lang_othr_date_mint'], $tmp_form_data);
$tmp_form_data = str_replace('ss'  , $this->Ini->Nm_lang['lang_othr_date_scnd'], $tmp_form_data);
$tmp_form_data = str_replace(';'   , ' '                                       , $tmp_form_data);
?>
<?php
$miniCalendarButton = $this->jqueryButtonText('calendar');
if ('scButton_' == substr($miniCalendarButton[1], 0, 9)) {
    $miniCalendarButton[1] = substr($miniCalendarButton[1], 9);
}
?>
<span class='trigger-picker-<?php echo $miniCalendarButton[1]; ?>' style='display: inherit; width: 100%'>

 <input class="sc-js-input scFormObjectOdd css_fecha_nacimiento_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_fecha_nacimiento" type=text name="fecha_nacimiento" value="<?php echo $this->form_encode_input($fecha_nacimiento) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=10"; } ?> alt="{datatype: 'date', dateSep: '<?php echo $this->field_config['fecha_nacimiento']['date_sep']; ?>', dateFormat: '<?php echo $this->field_config['fecha_nacimiento']['date_format']; ?>', enterTab: true, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span>
</span><?php } ?>
<span class="scFormDataHelpOdd" style="display: block"><?php echo $tmp_form_data; ?></span></td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_fecha_nacimiento_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_fecha_nacimiento_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
   if (!isset($this->nm_new_label['estado_civil']))
   {
       $this->nm_new_label['estado_civil'] = "Estado Civil";
   }
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $estado_civil = $this->estado_civil;
   $sStyleHidden_estado_civil = '';
   if (isset($this->nmgp_cmp_hidden['estado_civil']) && $this->nmgp_cmp_hidden['estado_civil'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['estado_civil']);
       $sStyleHidden_estado_civil = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_estado_civil = 'display: none;';
   $sStyleReadInp_estado_civil = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['estado_civil']) && $this->nmgp_cmp_readonly['estado_civil'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['estado_civil']);
       $sStyleReadLab_estado_civil = '';
       $sStyleReadInp_estado_civil = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['estado_civil']) && $this->nmgp_cmp_hidden['estado_civil'] == 'off') { $sc_hidden_yes++; ?>
<input type=hidden name="estado_civil" value="<?php echo $this->form_encode_input($this->estado_civil) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_estado_civil_line" id="hidden_field_data_estado_civil" style="<?php echo $sStyleHidden_estado_civil; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_estado_civil_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_estado_civil_label" style=""><span id="id_label_estado_civil"><?php echo $this->nm_new_label['estado_civil']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["estado_civil"]) &&  $this->nmgp_cmp_readonly["estado_civil"] == "on") { 
 
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_pacientes_mob']['Lookup_estado_civil']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_pacientes_mob']['Lookup_estado_civil'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_pacientes_mob']['Lookup_estado_civil']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_pacientes_mob']['Lookup_estado_civil'] = array(); 
}
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_pacientes_mob']['Lookup_estado_civil']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_pacientes_mob']['Lookup_estado_civil'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_pacientes_mob']['Lookup_estado_civil']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_pacientes_mob']['Lookup_estado_civil'] = array(); 
    }

   $old_value_fecha_ingreso = $this->fecha_ingreso;
   $old_value_fecha_nacimiento = $this->fecha_nacimiento;
   $old_value_pais = $this->pais;
   $old_value_departamento = $this->departamento;
   $old_value_municipio = $this->municipio;
   $old_value_pais_nacimiento_gs = $this->pais_nacimiento_gs;
   $old_value_dep_nacimiento_gs = $this->dep_nacimiento_gs;
   $old_value_mun_nacimiento_gs = $this->mun_nacimiento_gs;
   $old_value_dscto_pago = $this->dscto_pago;
   $old_value_cupo = $this->cupo;
   $old_value_plazo = $this->plazo;
   $old_value_id_mandante = $this->id_mandante;
   $old_value_admon_aiu = $this->admon_aiu;
   $old_value_imprev_aiu = $this->imprev_aiu;
   $old_value_utilidad_aiu = $this->utilidad_aiu;
   $this->nm_tira_formatacao();
   $this->nm_converte_datas(false);


   $unformatted_value_fecha_ingreso = $this->fecha_ingreso;
   $unformatted_value_fecha_nacimiento = $this->fecha_nacimiento;
   $unformatted_value_pais = $this->pais;
   $unformatted_value_departamento = $this->departamento;
   $unformatted_value_municipio = $this->municipio;
   $unformatted_value_pais_nacimiento_gs = $this->pais_nacimiento_gs;
   $unformatted_value_dep_nacimiento_gs = $this->dep_nacimiento_gs;
   $unformatted_value_mun_nacimiento_gs = $this->mun_nacimiento_gs;
   $unformatted_value_dscto_pago = $this->dscto_pago;
   $unformatted_value_cupo = $this->cupo;
   $unformatted_value_plazo = $this->plazo;
   $unformatted_value_id_mandante = $this->id_mandante;
   $unformatted_value_admon_aiu = $this->admon_aiu;
   $unformatted_value_imprev_aiu = $this->imprev_aiu;
   $unformatted_value_utilidad_aiu = $this->utilidad_aiu;

   $impuestos_val_str = "''";
   if (!empty($this->impuestos))
   {
       if (is_array($this->impuestos))
       {
           $Tmp_array = $this->impuestos;
       }
       else
       {
           $Tmp_array = explode(";", $this->impuestos);
       }
       $impuestos_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $impuestos_val_str)
          {
             $impuestos_val_str .= ", ";
          }
          $impuestos_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $obligaciones_val_str = "''";
   if (!empty($this->obligaciones))
   {
       if (is_array($this->obligaciones))
       {
           $Tmp_array = $this->obligaciones;
       }
       else
       {
           $Tmp_array = explode(";", $this->obligaciones);
       }
       $obligaciones_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $obligaciones_val_str)
          {
             $obligaciones_val_str .= ", ";
          }
          $obligaciones_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $tributos_val_str = "''";
   if (!empty($this->tributos))
   {
       if (is_array($this->tributos))
       {
           $Tmp_array = $this->tributos;
       }
       else
       {
           $Tmp_array = explode(";", $this->tributos);
       }
       $tributos_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $tributos_val_str)
          {
             $tributos_val_str .= ", ";
          }
          $tributos_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $nm_comando = "SELECT idt, nombre  FROM estado_civil  ORDER BY nombre";

   $this->fecha_ingreso = $old_value_fecha_ingreso;
   $this->fecha_nacimiento = $old_value_fecha_nacimiento;
   $this->pais = $old_value_pais;
   $this->departamento = $old_value_departamento;
   $this->municipio = $old_value_municipio;
   $this->pais_nacimiento_gs = $old_value_pais_nacimiento_gs;
   $this->dep_nacimiento_gs = $old_value_dep_nacimiento_gs;
   $this->mun_nacimiento_gs = $old_value_mun_nacimiento_gs;
   $this->dscto_pago = $old_value_dscto_pago;
   $this->cupo = $old_value_cupo;
   $this->plazo = $old_value_plazo;
   $this->id_mandante = $old_value_id_mandante;
   $this->admon_aiu = $old_value_admon_aiu;
   $this->imprev_aiu = $old_value_imprev_aiu;
   $this->utilidad_aiu = $old_value_utilidad_aiu;

   $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_comando;
   $_SESSION['scriptcase']['sc_sql_ult_conexao'] = '';
   if ($nm_comando != "" && $rs = $this->Db->Execute($nm_comando))
   {
       while (!$rs->EOF) 
       { 
              $rs->fields[0] = str_replace(',', '.', $rs->fields[0]);
              $rs->fields[0] = (strpos(strtolower($rs->fields[0]), "e")) ? (float)$rs->fields[0] : $rs->fields[0];
              $rs->fields[0] = (string)$rs->fields[0];
              $nmgp_def_dados .= $rs->fields[1] . "?#?" ; 
              $nmgp_def_dados .= $rs->fields[0] . "?#?N?@?" ; 
              $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_pacientes_mob']['Lookup_estado_civil'][] = $rs->fields[0];
              $rs->MoveNext() ; 
       } 
       $rs->Close() ; 
   } 
   elseif ($GLOBALS["NM_ERRO_IBASE"] != 1 && $nm_comando != "")  
   {  
       $this->Erro->mensagem(__FILE__, __LINE__, "banco", $this->Ini->Nm_lang['lang_errm_dber'], $this->Db->ErrorMsg()); 
       exit; 
   } 
   $GLOBALS["NM_ERRO_IBASE"] = 0; 
   $x = 0; 
   $estado_civil_look = ""; 
   $todox = str_replace("?#?@?#?", "?#?@ ?#?", trim($nmgp_def_dados)) ; 
   $todo  = explode("?@?", $todox) ; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->estado_civil_1))
          {
              foreach ($this->estado_civil_1 as $tmp_estado_civil)
              {
                  if (trim($tmp_estado_civil) === trim($cadaselect[1])) { $estado_civil_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->estado_civil) === trim($cadaselect[1])) { $estado_civil_look .= $cadaselect[0]; } 
          $x++; 
   }

?>
<input type="hidden" name="estado_civil" value="<?php echo $this->form_encode_input($estado_civil) . "\">" . $estado_civil_look . ""; ?>
<?php } else { ?>
<?php
   $todo = $this->Form_lookup_estado_civil();
   $x = 0 ; 
   $estado_civil_look = ""; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->estado_civil_1))
          {
              foreach ($this->estado_civil_1 as $tmp_estado_civil)
              {
                  if (trim($tmp_estado_civil) === trim($cadaselect[1])) { $estado_civil_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->estado_civil) === trim($cadaselect[1])) { $estado_civil_look .= $cadaselect[0]; } 
          $x++; 
   }
          if (empty($estado_civil_look))
          {
              $estado_civil_look = $this->estado_civil;
          }
   $x = 0; 
   echo "<span id=\"id_read_on_estado_civil\" class=\"css_estado_civil_line\" style=\"" .  $sStyleReadLab_estado_civil . "\">" . $this->form_format_readonly("estado_civil", $this->form_encode_input($estado_civil_look)) . "</span><span id=\"id_read_off_estado_civil\" class=\"css_read_off_estado_civil" . $this->classes_100perc_fields['span_input'] . "\" style=\"white-space: nowrap; " . $sStyleReadInp_estado_civil . "\">";
   echo " <span id=\"idAjaxSelect_estado_civil\" class=\"" . $this->classes_100perc_fields['span_select'] . "\"><select class=\"sc-js-input scFormObjectOdd css_estado_civil_obj" . $this->classes_100perc_fields['input'] . "\" style=\"\" id=\"id_sc_field_estado_civil\" name=\"estado_civil\" size=\"1\" alt=\"{type: 'select', enterTab: true}\">" ; 
   echo "\r" ; 
   $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_pacientes_mob']['Lookup_estado_civil'][] = ''; 
   echo "  <option value=\"\">" . str_replace("<", "&lt;"," ") . "</option>" ; 
   while (!empty($todo[$x]) && !$nm_nao_carga) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          echo "  <option value=\"$cadaselect[1]\"" ; 
          if (trim($this->estado_civil) === trim($cadaselect[1])) 
          {
              echo " selected" ; 
          }
          if (strtoupper($cadaselect[2]) == "S") 
          {
              if (empty($this->estado_civil)) 
              {
                  echo " selected" ;
              } 
           } 
          echo ">" . str_replace('<', '&lt;',$cadaselect[0]) . "</option>" ; 
          echo "\r" ; 
          $x++ ; 
   }  ; 
   echo " </select></span>" ; 
   echo "\r" ; 
   echo "</span>";
?> 
<?php  }?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_estado_civil_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_estado_civil_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
   if (!isset($this->nm_new_label['grupo_sanguineo_gs']))
   {
       $this->nm_new_label['grupo_sanguineo_gs'] = "Grupo Sanguineo";
   }
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $grupo_sanguineo_gs = $this->grupo_sanguineo_gs;
   $sStyleHidden_grupo_sanguineo_gs = '';
   if (isset($this->nmgp_cmp_hidden['grupo_sanguineo_gs']) && $this->nmgp_cmp_hidden['grupo_sanguineo_gs'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['grupo_sanguineo_gs']);
       $sStyleHidden_grupo_sanguineo_gs = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_grupo_sanguineo_gs = 'display: none;';
   $sStyleReadInp_grupo_sanguineo_gs = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['grupo_sanguineo_gs']) && $this->nmgp_cmp_readonly['grupo_sanguineo_gs'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['grupo_sanguineo_gs']);
       $sStyleReadLab_grupo_sanguineo_gs = '';
       $sStyleReadInp_grupo_sanguineo_gs = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['grupo_sanguineo_gs']) && $this->nmgp_cmp_hidden['grupo_sanguineo_gs'] == 'off') { $sc_hidden_yes++; ?>
<input type=hidden name="grupo_sanguineo_gs" value="<?php echo $this->form_encode_input($this->grupo_sanguineo_gs) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_grupo_sanguineo_gs_line" id="hidden_field_data_grupo_sanguineo_gs" style="<?php echo $sStyleHidden_grupo_sanguineo_gs; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_grupo_sanguineo_gs_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_grupo_sanguineo_gs_label" style=""><span id="id_label_grupo_sanguineo_gs"><?php echo $this->nm_new_label['grupo_sanguineo_gs']; ?></span><?php if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_pacientes_mob']['php_cmp_required']['grupo_sanguineo_gs']) || $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_pacientes_mob']['php_cmp_required']['grupo_sanguineo_gs'] == "on") { ?> <span class="scFormRequiredOdd">*</span> <?php }?></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["grupo_sanguineo_gs"]) &&  $this->nmgp_cmp_readonly["grupo_sanguineo_gs"] == "on") { 
 
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_pacientes_mob']['Lookup_grupo_sanguineo_gs']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_pacientes_mob']['Lookup_grupo_sanguineo_gs'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_pacientes_mob']['Lookup_grupo_sanguineo_gs']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_pacientes_mob']['Lookup_grupo_sanguineo_gs'] = array(); 
}
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_pacientes_mob']['Lookup_grupo_sanguineo_gs']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_pacientes_mob']['Lookup_grupo_sanguineo_gs'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_pacientes_mob']['Lookup_grupo_sanguineo_gs']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_pacientes_mob']['Lookup_grupo_sanguineo_gs'] = array(); 
    }

   $old_value_fecha_ingreso = $this->fecha_ingreso;
   $old_value_fecha_nacimiento = $this->fecha_nacimiento;
   $old_value_pais = $this->pais;
   $old_value_departamento = $this->departamento;
   $old_value_municipio = $this->municipio;
   $old_value_pais_nacimiento_gs = $this->pais_nacimiento_gs;
   $old_value_dep_nacimiento_gs = $this->dep_nacimiento_gs;
   $old_value_mun_nacimiento_gs = $this->mun_nacimiento_gs;
   $old_value_dscto_pago = $this->dscto_pago;
   $old_value_cupo = $this->cupo;
   $old_value_plazo = $this->plazo;
   $old_value_id_mandante = $this->id_mandante;
   $old_value_admon_aiu = $this->admon_aiu;
   $old_value_imprev_aiu = $this->imprev_aiu;
   $old_value_utilidad_aiu = $this->utilidad_aiu;
   $this->nm_tira_formatacao();
   $this->nm_converte_datas(false);


   $unformatted_value_fecha_ingreso = $this->fecha_ingreso;
   $unformatted_value_fecha_nacimiento = $this->fecha_nacimiento;
   $unformatted_value_pais = $this->pais;
   $unformatted_value_departamento = $this->departamento;
   $unformatted_value_municipio = $this->municipio;
   $unformatted_value_pais_nacimiento_gs = $this->pais_nacimiento_gs;
   $unformatted_value_dep_nacimiento_gs = $this->dep_nacimiento_gs;
   $unformatted_value_mun_nacimiento_gs = $this->mun_nacimiento_gs;
   $unformatted_value_dscto_pago = $this->dscto_pago;
   $unformatted_value_cupo = $this->cupo;
   $unformatted_value_plazo = $this->plazo;
   $unformatted_value_id_mandante = $this->id_mandante;
   $unformatted_value_admon_aiu = $this->admon_aiu;
   $unformatted_value_imprev_aiu = $this->imprev_aiu;
   $unformatted_value_utilidad_aiu = $this->utilidad_aiu;

   $impuestos_val_str = "''";
   if (!empty($this->impuestos))
   {
       if (is_array($this->impuestos))
       {
           $Tmp_array = $this->impuestos;
       }
       else
       {
           $Tmp_array = explode(";", $this->impuestos);
       }
       $impuestos_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $impuestos_val_str)
          {
             $impuestos_val_str .= ", ";
          }
          $impuestos_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $obligaciones_val_str = "''";
   if (!empty($this->obligaciones))
   {
       if (is_array($this->obligaciones))
       {
           $Tmp_array = $this->obligaciones;
       }
       else
       {
           $Tmp_array = explode(";", $this->obligaciones);
       }
       $obligaciones_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $obligaciones_val_str)
          {
             $obligaciones_val_str .= ", ";
          }
          $obligaciones_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $tributos_val_str = "''";
   if (!empty($this->tributos))
   {
       if (is_array($this->tributos))
       {
           $Tmp_array = $this->tributos;
       }
       else
       {
           $Tmp_array = explode(";", $this->tributos);
       }
       $tributos_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $tributos_val_str)
          {
             $tributos_val_str .= ", ";
          }
          $tributos_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $nm_comando = "SELECT id_gruposanguineo, grupo  FROM gs_list_gruposanguineo  WHERE id_gruposanguineo < 9 ORDER BY grupo";

   $this->fecha_ingreso = $old_value_fecha_ingreso;
   $this->fecha_nacimiento = $old_value_fecha_nacimiento;
   $this->pais = $old_value_pais;
   $this->departamento = $old_value_departamento;
   $this->municipio = $old_value_municipio;
   $this->pais_nacimiento_gs = $old_value_pais_nacimiento_gs;
   $this->dep_nacimiento_gs = $old_value_dep_nacimiento_gs;
   $this->mun_nacimiento_gs = $old_value_mun_nacimiento_gs;
   $this->dscto_pago = $old_value_dscto_pago;
   $this->cupo = $old_value_cupo;
   $this->plazo = $old_value_plazo;
   $this->id_mandante = $old_value_id_mandante;
   $this->admon_aiu = $old_value_admon_aiu;
   $this->imprev_aiu = $old_value_imprev_aiu;
   $this->utilidad_aiu = $old_value_utilidad_aiu;

   $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_comando;
   $_SESSION['scriptcase']['sc_sql_ult_conexao'] = '';
   if ($nm_comando != "" && $rs = $this->Db->Execute($nm_comando))
   {
       while (!$rs->EOF) 
       { 
              $rs->fields[0] = str_replace(',', '.', $rs->fields[0]);
              $rs->fields[0] = (strpos(strtolower($rs->fields[0]), "e")) ? (float)$rs->fields[0] : $rs->fields[0];
              $rs->fields[0] = (string)$rs->fields[0];
              $nmgp_def_dados .= $rs->fields[1] . "?#?" ; 
              $nmgp_def_dados .= $rs->fields[0] . "?#?N?@?" ; 
              $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_pacientes_mob']['Lookup_grupo_sanguineo_gs'][] = $rs->fields[0];
              $rs->MoveNext() ; 
       } 
       $rs->Close() ; 
   } 
   elseif ($GLOBALS["NM_ERRO_IBASE"] != 1 && $nm_comando != "")  
   {  
       $this->Erro->mensagem(__FILE__, __LINE__, "banco", $this->Ini->Nm_lang['lang_errm_dber'], $this->Db->ErrorMsg()); 
       exit; 
   } 
   $GLOBALS["NM_ERRO_IBASE"] = 0; 
   $x = 0; 
   $grupo_sanguineo_gs_look = ""; 
   $todox = str_replace("?#?@?#?", "?#?@ ?#?", trim($nmgp_def_dados)) ; 
   $todo  = explode("?@?", $todox) ; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->grupo_sanguineo_gs_1))
          {
              foreach ($this->grupo_sanguineo_gs_1 as $tmp_grupo_sanguineo_gs)
              {
                  if (trim($tmp_grupo_sanguineo_gs) === trim($cadaselect[1])) { $grupo_sanguineo_gs_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->grupo_sanguineo_gs) === trim($cadaselect[1])) { $grupo_sanguineo_gs_look .= $cadaselect[0]; } 
          $x++; 
   }

?>
<input type="hidden" name="grupo_sanguineo_gs" value="<?php echo $this->form_encode_input($grupo_sanguineo_gs) . "\">" . $grupo_sanguineo_gs_look . ""; ?>
<?php } else { ?>
<?php
   $todo = $this->Form_lookup_grupo_sanguineo_gs();
   $x = 0 ; 
   $grupo_sanguineo_gs_look = ""; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->grupo_sanguineo_gs_1))
          {
              foreach ($this->grupo_sanguineo_gs_1 as $tmp_grupo_sanguineo_gs)
              {
                  if (trim($tmp_grupo_sanguineo_gs) === trim($cadaselect[1])) { $grupo_sanguineo_gs_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->grupo_sanguineo_gs) === trim($cadaselect[1])) { $grupo_sanguineo_gs_look .= $cadaselect[0]; } 
          $x++; 
   }
          if (empty($grupo_sanguineo_gs_look))
          {
              $grupo_sanguineo_gs_look = $this->grupo_sanguineo_gs;
          }
   $x = 0; 
   echo "<span id=\"id_read_on_grupo_sanguineo_gs\" class=\"css_grupo_sanguineo_gs_line\" style=\"" .  $sStyleReadLab_grupo_sanguineo_gs . "\">" . $this->form_format_readonly("grupo_sanguineo_gs", $this->form_encode_input($grupo_sanguineo_gs_look)) . "</span><span id=\"id_read_off_grupo_sanguineo_gs\" class=\"css_read_off_grupo_sanguineo_gs" . $this->classes_100perc_fields['span_input'] . "\" style=\"white-space: nowrap; " . $sStyleReadInp_grupo_sanguineo_gs . "\">";
   echo " <span id=\"idAjaxSelect_grupo_sanguineo_gs\" class=\"" . $this->classes_100perc_fields['span_select'] . "\"><select class=\"sc-js-input scFormObjectOdd css_grupo_sanguineo_gs_obj" . $this->classes_100perc_fields['input'] . "\" style=\"\" id=\"id_sc_field_grupo_sanguineo_gs\" name=\"grupo_sanguineo_gs\" size=\"1\" alt=\"{type: 'select', enterTab: true}\">" ; 
   echo "\r" ; 
   $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_pacientes_mob']['Lookup_grupo_sanguineo_gs'][] = ''; 
   echo "  <option value=\"\">" . str_replace("<", "&lt;"," ") . "</option>" ; 
   while (!empty($todo[$x]) && !$nm_nao_carga) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          echo "  <option value=\"$cadaselect[1]\"" ; 
          if (trim($this->grupo_sanguineo_gs) === trim($cadaselect[1])) 
          {
              echo " selected" ; 
          }
          if (strtoupper($cadaselect[2]) == "S") 
          {
              if (empty($this->grupo_sanguineo_gs)) 
              {
                  echo " selected" ;
              } 
           } 
          echo ">" . str_replace('<', '&lt;',$cadaselect[0]) . "</option>" ; 
          echo "\r" ; 
          $x++ ; 
   }  ; 
   echo " </select></span>" ; 
   echo "\r" ; 
   echo "</span>";
?> 
<?php  }?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_grupo_sanguineo_gs_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_grupo_sanguineo_gs_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 






<?php $sStyleHidden_grupo_sanguineo_gs_dumb = ('' == $sStyleHidden_grupo_sanguineo_gs) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_grupo_sanguineo_gs_dumb" style="<?php echo $sStyleHidden_grupo_sanguineo_gs_dumb; ?>"></TD>
   </tr>
<?php $sc_hidden_no = 1; ?>
</TABLE></div><!-- bloco_f -->
   </td>
   </tr></table>
   <a name="bloco_2"></a>
   <table width="100%" height="100%" cellpadding="0" cellspacing=0><tr valign="top"><td width="100%" height="">
<div id="div_hidden_bloco_2"><!-- bloco_c -->
<TABLE align="center" id="hidden_bloco_2" class="scFormTable<?php echo $this->classes_100perc_fields['table'] ?>" width="100%" style="height: 100%;">   <tr>


    <TD colspan="1" height="20" class="scFormBlock">
     <TABLE style="padding: 0px; spacing: 0px; border-width: 0px;" width="100%" height="100%">
      <TR>
       <TD align="" valign="" class="scFormBlockFont"><?php if ('' != $this->Ini->Block_img_exp && '' != $this->Ini->Block_img_col && !$this->Ini->Export_img_zip) { echo "<table style=\"border-collapse: collapse; height: 100%; width: 100%\"><tr><td style=\"vertical-align: middle; border-width: 0px; padding: 0px 2px 0px 0px\"><img id=\"SC_blk_pdf2\" src=\"" . $this->Ini->path_icones . "/" . $this->Ini->Block_img_col . "\" style=\"border: 0px; float: left\" class=\"sc-ui-block-control\"></td><td style=\"border-width: 0px; padding: 0px; width: 100%;\" class=\"scFormBlockAlign\">"; } ?>Datos de Contacto<?php if ('' != $this->Ini->Block_img_exp && '' != $this->Ini->Block_img_col && !$this->Ini->Export_img_zip) { echo "</td></tr></table>"; } ?></TD>
       
      </TR>
     </TABLE>
    </TD>




   </tr>
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['pais']))
    {
        $this->nm_new_label['pais'] = "País";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $pais = $this->pais;
   $sStyleHidden_pais = '';
   if (isset($this->nmgp_cmp_hidden['pais']) && $this->nmgp_cmp_hidden['pais'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['pais']);
       $sStyleHidden_pais = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_pais = 'display: none;';
   $sStyleReadInp_pais = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['pais']) && $this->nmgp_cmp_readonly['pais'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['pais']);
       $sStyleReadLab_pais = '';
       $sStyleReadInp_pais = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['pais']) && $this->nmgp_cmp_hidden['pais'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="pais" value="<?php echo $this->form_encode_input($pais) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_pais_line" id="hidden_field_data_pais" style="<?php echo $sStyleHidden_pais; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_pais_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_pais_label" style=""><span id="id_label_pais"><?php echo $this->nm_new_label['pais']; ?></span><?php if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_pacientes_mob']['php_cmp_required']['pais']) || $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_pacientes_mob']['php_cmp_required']['pais'] == "on") { ?> <span class="scFormRequiredOdd">*</span> <?php }?></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["pais"]) &&  $this->nmgp_cmp_readonly["pais"] == "on") { 

 ?>
<input type="hidden" name="pais" value="<?php echo $this->form_encode_input($pais) . "\">" . $pais . ""; ?>
<?php } else { ?>

<?php
$aRecData['pais'] = $this->pais;
$aLookup = array();
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_pacientes_mob']['Lookup_pais']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_pacientes_mob']['Lookup_pais'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_pacientes_mob']['Lookup_pais']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_pacientes_mob']['Lookup_pais'] = array(); 
    }

   $old_value_fecha_ingreso = $this->fecha_ingreso;
   $old_value_fecha_nacimiento = $this->fecha_nacimiento;
   $old_value_pais = $this->pais;
   $old_value_departamento = $this->departamento;
   $old_value_municipio = $this->municipio;
   $old_value_pais_nacimiento_gs = $this->pais_nacimiento_gs;
   $old_value_dep_nacimiento_gs = $this->dep_nacimiento_gs;
   $old_value_mun_nacimiento_gs = $this->mun_nacimiento_gs;
   $old_value_dscto_pago = $this->dscto_pago;
   $old_value_cupo = $this->cupo;
   $old_value_plazo = $this->plazo;
   $old_value_id_mandante = $this->id_mandante;
   $old_value_admon_aiu = $this->admon_aiu;
   $old_value_imprev_aiu = $this->imprev_aiu;
   $old_value_utilidad_aiu = $this->utilidad_aiu;
   $this->nm_tira_formatacao();
   $this->nm_converte_datas(false);

   $this->nm_clear_val("pais");

   $unformatted_value_fecha_ingreso = $this->fecha_ingreso;
   $unformatted_value_fecha_nacimiento = $this->fecha_nacimiento;
   $unformatted_value_pais = $this->pais;
   $unformatted_value_departamento = $this->departamento;
   $unformatted_value_municipio = $this->municipio;
   $unformatted_value_pais_nacimiento_gs = $this->pais_nacimiento_gs;
   $unformatted_value_dep_nacimiento_gs = $this->dep_nacimiento_gs;
   $unformatted_value_mun_nacimiento_gs = $this->mun_nacimiento_gs;
   $unformatted_value_dscto_pago = $this->dscto_pago;
   $unformatted_value_cupo = $this->cupo;
   $unformatted_value_plazo = $this->plazo;
   $unformatted_value_id_mandante = $this->id_mandante;
   $unformatted_value_admon_aiu = $this->admon_aiu;
   $unformatted_value_imprev_aiu = $this->imprev_aiu;
   $unformatted_value_utilidad_aiu = $this->utilidad_aiu;

   $impuestos_val_str = "''";
   if (!empty($this->impuestos))
   {
       if (is_array($this->impuestos))
       {
           $Tmp_array = $this->impuestos;
       }
       else
       {
           $Tmp_array = explode(";", $this->impuestos);
       }
       $impuestos_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $impuestos_val_str)
          {
             $impuestos_val_str .= ", ";
          }
          $impuestos_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $obligaciones_val_str = "''";
   if (!empty($this->obligaciones))
   {
       if (is_array($this->obligaciones))
       {
           $Tmp_array = $this->obligaciones;
       }
       else
       {
           $Tmp_array = explode(";", $this->obligaciones);
       }
       $obligaciones_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $obligaciones_val_str)
          {
             $obligaciones_val_str .= ", ";
          }
          $obligaciones_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $tributos_val_str = "''";
   if (!empty($this->tributos))
   {
       if (is_array($this->tributos))
       {
           $Tmp_array = $this->tributos;
       }
       else
       {
           $Tmp_array = explode(";", $this->tributos);
       }
       $tributos_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $tributos_val_str)
          {
             $tributos_val_str .= ", ";
          }
          $tributos_val_str .= "'$Tmp_val_cmp'";
       }
   }
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_sybase))
   {
       $nm_comando = "SELECT id, iso + ' - ' + name FROM country WHERE id = " . substr($this->Db->qstr($this->pais), 1, -1) . " ORDER BY iso, name";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mysql))
   {
       $nm_comando = "SELECT id, concat(iso,' - ', name) FROM country WHERE id = " . substr($this->Db->qstr($this->pais), 1, -1) . " ORDER BY iso, name";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))
   {
       $nm_comando = "SELECT id, iso&' - '&name FROM country WHERE id = " . substr($this->Db->qstr($this->pais), 1, -1) . " ORDER BY iso, name";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_postgres))
   {
       $nm_comando = "SELECT id, iso||' - '||name FROM country WHERE id = " . substr($this->Db->qstr($this->pais), 1, -1) . " ORDER BY iso, name";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
   {
       $nm_comando = "SELECT id, iso + ' - ' + name FROM country WHERE id = " . substr($this->Db->qstr($this->pais), 1, -1) . " ORDER BY iso, name";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_db2))
   {
       $nm_comando = "SELECT id, iso||' - '||name FROM country WHERE id = " . substr($this->Db->qstr($this->pais), 1, -1) . " ORDER BY iso, name";
   }
   else
   {
       $nm_comando = "SELECT id, iso||' - '||name FROM country WHERE id = " . substr($this->Db->qstr($this->pais), 1, -1) . " ORDER BY iso, name";
   }
   if ($this->NM_case_insensitive)
   {
       if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_postgres) && strpos($nm_comando, " LIKE ") !== false) {
           $nm_comando = str_replace(array(" LIKE ","#upperI#","#upperF#"), array(" ilike ","",""), $nm_comando);
       }
       if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access)) {
           $nm_comando = str_replace("#upperI#", "UCase(", $nm_comando);
       }
       $nm_comando = str_replace("#upperI#", "Upper(", $nm_comando);
       $nm_comando = str_replace("#upperF#", ")", $nm_comando);
   }
   else
   {
       $nm_comando = str_replace("#upperI#", "", $nm_comando);
       $nm_comando = str_replace("#upperF#", "", $nm_comando);
   }

   $this->fecha_ingreso = $old_value_fecha_ingreso;
   $this->fecha_nacimiento = $old_value_fecha_nacimiento;
   $this->pais = $old_value_pais;
   $this->departamento = $old_value_departamento;
   $this->municipio = $old_value_municipio;
   $this->pais_nacimiento_gs = $old_value_pais_nacimiento_gs;
   $this->dep_nacimiento_gs = $old_value_dep_nacimiento_gs;
   $this->mun_nacimiento_gs = $old_value_mun_nacimiento_gs;
   $this->dscto_pago = $old_value_dscto_pago;
   $this->cupo = $old_value_cupo;
   $this->plazo = $old_value_plazo;
   $this->id_mandante = $old_value_id_mandante;
   $this->admon_aiu = $old_value_admon_aiu;
   $this->imprev_aiu = $old_value_imprev_aiu;
   $this->utilidad_aiu = $old_value_utilidad_aiu;

   if ('' != $this->pais && '' != $this->pais && '' != $this->pais && '' != $this->pais && '' != $this->pais && '' != $this->pais && '' != $this->pais)
   {
   $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_comando;
   $_SESSION['scriptcase']['sc_sql_ult_conexao'] = '';
   if ($nm_comando != "" && $rs = $this->Db->SelectLimit($nm_comando, 10, 0))
   {
       while (!$rs->EOF) 
       { 
              $rs->fields[0] = str_replace(',', '.', $rs->fields[0]);
              $rs->fields[0] = (strpos(strtolower($rs->fields[0]), "e")) ? (float)$rs->fields[0] : $rs->fields[0];
              $rs->fields[0] = (string)$rs->fields[0];
              $aLookup[] = array($rs->fields[0] => $rs->fields[1]);
              $nmgp_def_dados .= $rs->fields[1] . "?#?" ; 
              $nmgp_def_dados .= $rs->fields[0] . "?#?N?@?" ; 
              $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_pacientes_mob']['Lookup_pais'][] = $rs->fields[0];
              $rs->MoveNext() ; 
       } 
       $rs->Close() ; 
   } 
   elseif ($GLOBALS["NM_ERRO_IBASE"] != 1 && $nm_comando != "")  
   {  
       $this->Erro->mensagem(__FILE__, __LINE__, "banco", $this->Ini->Nm_lang['lang_errm_dber'], $this->Db->ErrorMsg()); 
       exit; 
   } 
   }
   $GLOBALS["NM_ERRO_IBASE"] = 0; 
$sAutocompValue = (isset($aLookup[0][$unformatted_value_pais])) ? $aLookup[0][$unformatted_value_pais] : $this->pais;
$pais_look = (isset($aLookup[0][$unformatted_value_pais])) ? $aLookup[0][$unformatted_value_pais] : $this->pais;
?>
<span id="id_read_on_pais" class="sc-ui-readonly-pais css_pais_line" style="<?php echo $sStyleReadLab_pais; ?>"><?php echo $this->form_format_readonly("pais", str_replace("<", "&lt;", $pais_look)); ?></span><span id="id_read_off_pais" class="css_read_off_pais<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_pais; ?>">
 <input class="sc-js-input scFormObjectOdd css_pais_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="display: none;" id="id_sc_field_pais" type=text name="pais" value="<?php echo $this->form_encode_input($pais) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=11"; } ?> style="display: none" alt="{datatype: 'integer', maxLength: 11, thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['pais']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['pais']['symbol_fmt']; ?>, allowNegative: false, onlyNegative: false, negativePos: <?php echo (4 == $this->field_config['pais']['format_neg'] ? "'suffix'" : "'prefix'") ?>, enterTab: true, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" >
<?php
$aRecData['pais'] = $this->pais;
$aLookup = array();
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_pacientes_mob']['Lookup_pais']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_pacientes_mob']['Lookup_pais'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_pacientes_mob']['Lookup_pais']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_pacientes_mob']['Lookup_pais'] = array(); 
    }

   $old_value_fecha_ingreso = $this->fecha_ingreso;
   $old_value_fecha_nacimiento = $this->fecha_nacimiento;
   $old_value_pais = $this->pais;
   $old_value_departamento = $this->departamento;
   $old_value_municipio = $this->municipio;
   $old_value_pais_nacimiento_gs = $this->pais_nacimiento_gs;
   $old_value_dep_nacimiento_gs = $this->dep_nacimiento_gs;
   $old_value_mun_nacimiento_gs = $this->mun_nacimiento_gs;
   $old_value_dscto_pago = $this->dscto_pago;
   $old_value_cupo = $this->cupo;
   $old_value_plazo = $this->plazo;
   $old_value_id_mandante = $this->id_mandante;
   $old_value_admon_aiu = $this->admon_aiu;
   $old_value_imprev_aiu = $this->imprev_aiu;
   $old_value_utilidad_aiu = $this->utilidad_aiu;
   $this->nm_tira_formatacao();
   $this->nm_converte_datas(false);

   $this->nm_clear_val("pais");

   $unformatted_value_fecha_ingreso = $this->fecha_ingreso;
   $unformatted_value_fecha_nacimiento = $this->fecha_nacimiento;
   $unformatted_value_pais = $this->pais;
   $unformatted_value_departamento = $this->departamento;
   $unformatted_value_municipio = $this->municipio;
   $unformatted_value_pais_nacimiento_gs = $this->pais_nacimiento_gs;
   $unformatted_value_dep_nacimiento_gs = $this->dep_nacimiento_gs;
   $unformatted_value_mun_nacimiento_gs = $this->mun_nacimiento_gs;
   $unformatted_value_dscto_pago = $this->dscto_pago;
   $unformatted_value_cupo = $this->cupo;
   $unformatted_value_plazo = $this->plazo;
   $unformatted_value_id_mandante = $this->id_mandante;
   $unformatted_value_admon_aiu = $this->admon_aiu;
   $unformatted_value_imprev_aiu = $this->imprev_aiu;
   $unformatted_value_utilidad_aiu = $this->utilidad_aiu;

   $impuestos_val_str = "''";
   if (!empty($this->impuestos))
   {
       if (is_array($this->impuestos))
       {
           $Tmp_array = $this->impuestos;
       }
       else
       {
           $Tmp_array = explode(";", $this->impuestos);
       }
       $impuestos_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $impuestos_val_str)
          {
             $impuestos_val_str .= ", ";
          }
          $impuestos_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $obligaciones_val_str = "''";
   if (!empty($this->obligaciones))
   {
       if (is_array($this->obligaciones))
       {
           $Tmp_array = $this->obligaciones;
       }
       else
       {
           $Tmp_array = explode(";", $this->obligaciones);
       }
       $obligaciones_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $obligaciones_val_str)
          {
             $obligaciones_val_str .= ", ";
          }
          $obligaciones_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $tributos_val_str = "''";
   if (!empty($this->tributos))
   {
       if (is_array($this->tributos))
       {
           $Tmp_array = $this->tributos;
       }
       else
       {
           $Tmp_array = explode(";", $this->tributos);
       }
       $tributos_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $tributos_val_str)
          {
             $tributos_val_str .= ", ";
          }
          $tributos_val_str .= "'$Tmp_val_cmp'";
       }
   }
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_sybase))
   {
       $nm_comando = "SELECT id, iso + ' - ' + name FROM country WHERE id = " . substr($this->Db->qstr($this->pais), 1, -1) . " ORDER BY iso, name";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mysql))
   {
       $nm_comando = "SELECT id, concat(iso,' - ', name) FROM country WHERE id = " . substr($this->Db->qstr($this->pais), 1, -1) . " ORDER BY iso, name";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))
   {
       $nm_comando = "SELECT id, iso&' - '&name FROM country WHERE id = " . substr($this->Db->qstr($this->pais), 1, -1) . " ORDER BY iso, name";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_postgres))
   {
       $nm_comando = "SELECT id, iso||' - '||name FROM country WHERE id = " . substr($this->Db->qstr($this->pais), 1, -1) . " ORDER BY iso, name";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
   {
       $nm_comando = "SELECT id, iso + ' - ' + name FROM country WHERE id = " . substr($this->Db->qstr($this->pais), 1, -1) . " ORDER BY iso, name";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_db2))
   {
       $nm_comando = "SELECT id, iso||' - '||name FROM country WHERE id = " . substr($this->Db->qstr($this->pais), 1, -1) . " ORDER BY iso, name";
   }
   else
   {
       $nm_comando = "SELECT id, iso||' - '||name FROM country WHERE id = " . substr($this->Db->qstr($this->pais), 1, -1) . " ORDER BY iso, name";
   }
   if ($this->NM_case_insensitive)
   {
       if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_postgres) && strpos($nm_comando, " LIKE ") !== false) {
           $nm_comando = str_replace(array(" LIKE ","#upperI#","#upperF#"), array(" ilike ","",""), $nm_comando);
       }
       if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access)) {
           $nm_comando = str_replace("#upperI#", "UCase(", $nm_comando);
       }
       $nm_comando = str_replace("#upperI#", "Upper(", $nm_comando);
       $nm_comando = str_replace("#upperF#", ")", $nm_comando);
   }
   else
   {
       $nm_comando = str_replace("#upperI#", "", $nm_comando);
       $nm_comando = str_replace("#upperF#", "", $nm_comando);
   }

   $this->fecha_ingreso = $old_value_fecha_ingreso;
   $this->fecha_nacimiento = $old_value_fecha_nacimiento;
   $this->pais = $old_value_pais;
   $this->departamento = $old_value_departamento;
   $this->municipio = $old_value_municipio;
   $this->pais_nacimiento_gs = $old_value_pais_nacimiento_gs;
   $this->dep_nacimiento_gs = $old_value_dep_nacimiento_gs;
   $this->mun_nacimiento_gs = $old_value_mun_nacimiento_gs;
   $this->dscto_pago = $old_value_dscto_pago;
   $this->cupo = $old_value_cupo;
   $this->plazo = $old_value_plazo;
   $this->id_mandante = $old_value_id_mandante;
   $this->admon_aiu = $old_value_admon_aiu;
   $this->imprev_aiu = $old_value_imprev_aiu;
   $this->utilidad_aiu = $old_value_utilidad_aiu;

   if ('' != $this->pais && '' != $this->pais && '' != $this->pais && '' != $this->pais && '' != $this->pais && '' != $this->pais && '' != $this->pais)
   {
   $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_comando;
   $_SESSION['scriptcase']['sc_sql_ult_conexao'] = '';
   if ($nm_comando != "" && $rs = $this->Db->SelectLimit($nm_comando, 10, 0))
   {
       while (!$rs->EOF) 
       { 
              $rs->fields[0] = str_replace(',', '.', $rs->fields[0]);
              $rs->fields[0] = (strpos(strtolower($rs->fields[0]), "e")) ? (float)$rs->fields[0] : $rs->fields[0];
              $rs->fields[0] = (string)$rs->fields[0];
              $aLookup[] = array($rs->fields[0] => $rs->fields[1]);
              $nmgp_def_dados .= $rs->fields[1] . "?#?" ; 
              $nmgp_def_dados .= $rs->fields[0] . "?#?N?@?" ; 
              $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_pacientes_mob']['Lookup_pais'][] = $rs->fields[0];
              $rs->MoveNext() ; 
       } 
       $rs->Close() ; 
   } 
   elseif ($GLOBALS["NM_ERRO_IBASE"] != 1 && $nm_comando != "")  
   {  
       $this->Erro->mensagem(__FILE__, __LINE__, "banco", $this->Ini->Nm_lang['lang_errm_dber'], $this->Db->ErrorMsg()); 
       exit; 
   } 
   }
   $GLOBALS["NM_ERRO_IBASE"] = 0; 
$sAutocompValue = (isset($aLookup[0][$unformatted_value_pais])) ? $aLookup[0][$unformatted_value_pais] : '';
$pais_look = (isset($aLookup[0][$unformatted_value_pais])) ? $aLookup[0][$unformatted_value_pais] : '';
?>
<select id="id_ac_pais" class="scFormObjectOdd sc-ui-autocomp-pais css_pais_obj sc-js-input"><?php if ('' != $unformatted_value_pais) { ?><option value="<?php echo $unformatted_value_pais ?>" selected><?php echo $sAutocompValue ?></option><?php } ?></select>
<?php
   if (isset($this->Ini->sc_lig_md5["pais"]) && $this->Ini->sc_lig_md5["pais"] == "S") {
       $Parms_Lig  = "nm_evt_ret_edit*scindo_ajax_gs_form_pacientes_mob_lkpedt_refresh_pais*scoutnmgp_url_saida*scin*scoutsc_redir_atualiz*scinok*scout";
       $Md5_Lig    = "@SC_par@" . $this->form_encode_input($this->Ini->sc_page) . "@SC_par@gs_form_pacientes_mob@SC_par@" . md5($Parms_Lig);
       $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_pacientes_mob']['Lig_Md5'][md5($Parms_Lig)] = $Parms_Lig;
   } else {
       $Md5_Lig  = "nm_evt_ret_edit*scindo_ajax_gs_form_pacientes_mob_lkpedt_refresh_pais*scoutnmgp_url_saida*scin*scoutsc_redir_atualiz*scinok*scout";
   }
?>
<?php if (!$this->Ini->Export_img_zip) { ?><?php echo nmButtonOutput($this->arr_buttons, "bform_lookuplink", "nm_submit_cap('" . $this->Ini->link_pais_edit. "', '" . $Md5_Lig . "')", "nm_submit_cap('" . $this->Ini->link_pais_edit. "', '" . $Md5_Lig . "')", "fldedt_pais", "", "", "", "", "", "", $this->Ini->path_botoes, "", "", "", "", "");?>
<?php } ?></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_pais_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_pais_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['departamento']))
    {
        $this->nm_new_label['departamento'] = "Departamento";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $departamento = $this->departamento;
   $sStyleHidden_departamento = '';
   if (isset($this->nmgp_cmp_hidden['departamento']) && $this->nmgp_cmp_hidden['departamento'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['departamento']);
       $sStyleHidden_departamento = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_departamento = 'display: none;';
   $sStyleReadInp_departamento = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['departamento']) && $this->nmgp_cmp_readonly['departamento'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['departamento']);
       $sStyleReadLab_departamento = '';
       $sStyleReadInp_departamento = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['departamento']) && $this->nmgp_cmp_hidden['departamento'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="departamento" value="<?php echo $this->form_encode_input($departamento) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_departamento_line" id="hidden_field_data_departamento" style="<?php echo $sStyleHidden_departamento; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_departamento_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_departamento_label" style=""><span id="id_label_departamento"><?php echo $this->nm_new_label['departamento']; ?></span><?php if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_pacientes_mob']['php_cmp_required']['departamento']) || $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_pacientes_mob']['php_cmp_required']['departamento'] == "on") { ?> <span class="scFormRequiredOdd">*</span> <?php }?></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["departamento"]) &&  $this->nmgp_cmp_readonly["departamento"] == "on") { 

 ?>
<input type="hidden" name="departamento" value="<?php echo $this->form_encode_input($departamento) . "\">" . $departamento . ""; ?>
<?php } else { ?>

<?php
$aRecData['departamento'] = $this->departamento;
$aLookup = array();
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_pacientes_mob']['Lookup_departamento']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_pacientes_mob']['Lookup_departamento'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_pacientes_mob']['Lookup_departamento']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_pacientes_mob']['Lookup_departamento'] = array(); 
    }

   $old_value_fecha_ingreso = $this->fecha_ingreso;
   $old_value_fecha_nacimiento = $this->fecha_nacimiento;
   $old_value_pais = $this->pais;
   $old_value_departamento = $this->departamento;
   $old_value_municipio = $this->municipio;
   $old_value_pais_nacimiento_gs = $this->pais_nacimiento_gs;
   $old_value_dep_nacimiento_gs = $this->dep_nacimiento_gs;
   $old_value_mun_nacimiento_gs = $this->mun_nacimiento_gs;
   $old_value_dscto_pago = $this->dscto_pago;
   $old_value_cupo = $this->cupo;
   $old_value_plazo = $this->plazo;
   $old_value_id_mandante = $this->id_mandante;
   $old_value_admon_aiu = $this->admon_aiu;
   $old_value_imprev_aiu = $this->imprev_aiu;
   $old_value_utilidad_aiu = $this->utilidad_aiu;
   $this->nm_tira_formatacao();
   $this->nm_converte_datas(false);

   $this->nm_clear_val("departamento");

   $unformatted_value_fecha_ingreso = $this->fecha_ingreso;
   $unformatted_value_fecha_nacimiento = $this->fecha_nacimiento;
   $unformatted_value_pais = $this->pais;
   $unformatted_value_departamento = $this->departamento;
   $unformatted_value_municipio = $this->municipio;
   $unformatted_value_pais_nacimiento_gs = $this->pais_nacimiento_gs;
   $unformatted_value_dep_nacimiento_gs = $this->dep_nacimiento_gs;
   $unformatted_value_mun_nacimiento_gs = $this->mun_nacimiento_gs;
   $unformatted_value_dscto_pago = $this->dscto_pago;
   $unformatted_value_cupo = $this->cupo;
   $unformatted_value_plazo = $this->plazo;
   $unformatted_value_id_mandante = $this->id_mandante;
   $unformatted_value_admon_aiu = $this->admon_aiu;
   $unformatted_value_imprev_aiu = $this->imprev_aiu;
   $unformatted_value_utilidad_aiu = $this->utilidad_aiu;

   $impuestos_val_str = "''";
   if (!empty($this->impuestos))
   {
       if (is_array($this->impuestos))
       {
           $Tmp_array = $this->impuestos;
       }
       else
       {
           $Tmp_array = explode(";", $this->impuestos);
       }
       $impuestos_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $impuestos_val_str)
          {
             $impuestos_val_str .= ", ";
          }
          $impuestos_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $obligaciones_val_str = "''";
   if (!empty($this->obligaciones))
   {
       if (is_array($this->obligaciones))
       {
           $Tmp_array = $this->obligaciones;
       }
       else
       {
           $Tmp_array = explode(";", $this->obligaciones);
       }
       $obligaciones_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $obligaciones_val_str)
          {
             $obligaciones_val_str .= ", ";
          }
          $obligaciones_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $tributos_val_str = "''";
   if (!empty($this->tributos))
   {
       if (is_array($this->tributos))
       {
           $Tmp_array = $this->tributos;
       }
       else
       {
           $Tmp_array = explode(";", $this->tributos);
       }
       $tributos_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $tributos_val_str)
          {
             $tributos_val_str .= ", ";
          }
          $tributos_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $nm_comando = "SELECT iddepartamento, nombre FROM departamento WHERE iddepartamento = " . substr($this->Db->qstr($this->departamento), 1, -1) . " ORDER BY nombre";
   if ($this->NM_case_insensitive)
   {
       if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_postgres) && strpos($nm_comando, " LIKE ") !== false) {
           $nm_comando = str_replace(array(" LIKE ","#upperI#","#upperF#"), array(" ilike ","",""), $nm_comando);
       }
       if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access)) {
           $nm_comando = str_replace("#upperI#", "UCase(", $nm_comando);
       }
       $nm_comando = str_replace("#upperI#", "Upper(", $nm_comando);
       $nm_comando = str_replace("#upperF#", ")", $nm_comando);
   }
   else
   {
       $nm_comando = str_replace("#upperI#", "", $nm_comando);
       $nm_comando = str_replace("#upperF#", "", $nm_comando);
   }

   $this->fecha_ingreso = $old_value_fecha_ingreso;
   $this->fecha_nacimiento = $old_value_fecha_nacimiento;
   $this->pais = $old_value_pais;
   $this->departamento = $old_value_departamento;
   $this->municipio = $old_value_municipio;
   $this->pais_nacimiento_gs = $old_value_pais_nacimiento_gs;
   $this->dep_nacimiento_gs = $old_value_dep_nacimiento_gs;
   $this->mun_nacimiento_gs = $old_value_mun_nacimiento_gs;
   $this->dscto_pago = $old_value_dscto_pago;
   $this->cupo = $old_value_cupo;
   $this->plazo = $old_value_plazo;
   $this->id_mandante = $old_value_id_mandante;
   $this->admon_aiu = $old_value_admon_aiu;
   $this->imprev_aiu = $old_value_imprev_aiu;
   $this->utilidad_aiu = $old_value_utilidad_aiu;

   if ('' != $this->departamento)
   {
   $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_comando;
   $_SESSION['scriptcase']['sc_sql_ult_conexao'] = '';
   if ($nm_comando != "" && $rs = $this->Db->SelectLimit($nm_comando, 10, 0))
   {
       while (!$rs->EOF) 
       { 
              $rs->fields[0] = str_replace(',', '.', $rs->fields[0]);
              $rs->fields[0] = (strpos(strtolower($rs->fields[0]), "e")) ? (float)$rs->fields[0] : $rs->fields[0];
              $rs->fields[0] = (string)$rs->fields[0];
              $aLookup[] = array($rs->fields[0] => $rs->fields[1]);
              $nmgp_def_dados .= $rs->fields[1] . "?#?" ; 
              $nmgp_def_dados .= $rs->fields[0] . "?#?N?@?" ; 
              $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_pacientes_mob']['Lookup_departamento'][] = $rs->fields[0];
              $rs->MoveNext() ; 
       } 
       $rs->Close() ; 
   } 
   elseif ($GLOBALS["NM_ERRO_IBASE"] != 1 && $nm_comando != "")  
   {  
       $this->Erro->mensagem(__FILE__, __LINE__, "banco", $this->Ini->Nm_lang['lang_errm_dber'], $this->Db->ErrorMsg()); 
       exit; 
   } 
   }
   $GLOBALS["NM_ERRO_IBASE"] = 0; 
$sAutocompValue = (isset($aLookup[0][$unformatted_value_departamento])) ? $aLookup[0][$unformatted_value_departamento] : $this->departamento;
$departamento_look = (isset($aLookup[0][$unformatted_value_departamento])) ? $aLookup[0][$unformatted_value_departamento] : $this->departamento;
?>
<span id="id_read_on_departamento" class="sc-ui-readonly-departamento css_departamento_line" style="<?php echo $sStyleReadLab_departamento; ?>"><?php echo $this->form_format_readonly("departamento", str_replace("<", "&lt;", $departamento_look)); ?></span><span id="id_read_off_departamento" class="css_read_off_departamento<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_departamento; ?>">
 <input class="sc-js-input scFormObjectOdd css_departamento_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="display: none;" id="id_sc_field_departamento" type=text name="departamento" value="<?php echo $this->form_encode_input($departamento) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=11"; } ?> style="display: none" alt="{datatype: 'integer', maxLength: 11, thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['departamento']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['departamento']['symbol_fmt']; ?>, allowNegative: false, onlyNegative: false, negativePos: <?php echo (4 == $this->field_config['departamento']['format_neg'] ? "'suffix'" : "'prefix'") ?>, alignment: 'left', enterTab: true, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" >
<?php
$aRecData['departamento'] = $this->departamento;
$aLookup = array();
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_pacientes_mob']['Lookup_departamento']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_pacientes_mob']['Lookup_departamento'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_pacientes_mob']['Lookup_departamento']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_pacientes_mob']['Lookup_departamento'] = array(); 
    }

   $old_value_fecha_ingreso = $this->fecha_ingreso;
   $old_value_fecha_nacimiento = $this->fecha_nacimiento;
   $old_value_pais = $this->pais;
   $old_value_departamento = $this->departamento;
   $old_value_municipio = $this->municipio;
   $old_value_pais_nacimiento_gs = $this->pais_nacimiento_gs;
   $old_value_dep_nacimiento_gs = $this->dep_nacimiento_gs;
   $old_value_mun_nacimiento_gs = $this->mun_nacimiento_gs;
   $old_value_dscto_pago = $this->dscto_pago;
   $old_value_cupo = $this->cupo;
   $old_value_plazo = $this->plazo;
   $old_value_id_mandante = $this->id_mandante;
   $old_value_admon_aiu = $this->admon_aiu;
   $old_value_imprev_aiu = $this->imprev_aiu;
   $old_value_utilidad_aiu = $this->utilidad_aiu;
   $this->nm_tira_formatacao();
   $this->nm_converte_datas(false);

   $this->nm_clear_val("departamento");

   $unformatted_value_fecha_ingreso = $this->fecha_ingreso;
   $unformatted_value_fecha_nacimiento = $this->fecha_nacimiento;
   $unformatted_value_pais = $this->pais;
   $unformatted_value_departamento = $this->departamento;
   $unformatted_value_municipio = $this->municipio;
   $unformatted_value_pais_nacimiento_gs = $this->pais_nacimiento_gs;
   $unformatted_value_dep_nacimiento_gs = $this->dep_nacimiento_gs;
   $unformatted_value_mun_nacimiento_gs = $this->mun_nacimiento_gs;
   $unformatted_value_dscto_pago = $this->dscto_pago;
   $unformatted_value_cupo = $this->cupo;
   $unformatted_value_plazo = $this->plazo;
   $unformatted_value_id_mandante = $this->id_mandante;
   $unformatted_value_admon_aiu = $this->admon_aiu;
   $unformatted_value_imprev_aiu = $this->imprev_aiu;
   $unformatted_value_utilidad_aiu = $this->utilidad_aiu;

   $impuestos_val_str = "''";
   if (!empty($this->impuestos))
   {
       if (is_array($this->impuestos))
       {
           $Tmp_array = $this->impuestos;
       }
       else
       {
           $Tmp_array = explode(";", $this->impuestos);
       }
       $impuestos_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $impuestos_val_str)
          {
             $impuestos_val_str .= ", ";
          }
          $impuestos_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $obligaciones_val_str = "''";
   if (!empty($this->obligaciones))
   {
       if (is_array($this->obligaciones))
       {
           $Tmp_array = $this->obligaciones;
       }
       else
       {
           $Tmp_array = explode(";", $this->obligaciones);
       }
       $obligaciones_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $obligaciones_val_str)
          {
             $obligaciones_val_str .= ", ";
          }
          $obligaciones_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $tributos_val_str = "''";
   if (!empty($this->tributos))
   {
       if (is_array($this->tributos))
       {
           $Tmp_array = $this->tributos;
       }
       else
       {
           $Tmp_array = explode(";", $this->tributos);
       }
       $tributos_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $tributos_val_str)
          {
             $tributos_val_str .= ", ";
          }
          $tributos_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $nm_comando = "SELECT iddepartamento, nombre FROM departamento WHERE iddepartamento = " . substr($this->Db->qstr($this->departamento), 1, -1) . " ORDER BY nombre";
   if ($this->NM_case_insensitive)
   {
       if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_postgres) && strpos($nm_comando, " LIKE ") !== false) {
           $nm_comando = str_replace(array(" LIKE ","#upperI#","#upperF#"), array(" ilike ","",""), $nm_comando);
       }
       if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access)) {
           $nm_comando = str_replace("#upperI#", "UCase(", $nm_comando);
       }
       $nm_comando = str_replace("#upperI#", "Upper(", $nm_comando);
       $nm_comando = str_replace("#upperF#", ")", $nm_comando);
   }
   else
   {
       $nm_comando = str_replace("#upperI#", "", $nm_comando);
       $nm_comando = str_replace("#upperF#", "", $nm_comando);
   }

   $this->fecha_ingreso = $old_value_fecha_ingreso;
   $this->fecha_nacimiento = $old_value_fecha_nacimiento;
   $this->pais = $old_value_pais;
   $this->departamento = $old_value_departamento;
   $this->municipio = $old_value_municipio;
   $this->pais_nacimiento_gs = $old_value_pais_nacimiento_gs;
   $this->dep_nacimiento_gs = $old_value_dep_nacimiento_gs;
   $this->mun_nacimiento_gs = $old_value_mun_nacimiento_gs;
   $this->dscto_pago = $old_value_dscto_pago;
   $this->cupo = $old_value_cupo;
   $this->plazo = $old_value_plazo;
   $this->id_mandante = $old_value_id_mandante;
   $this->admon_aiu = $old_value_admon_aiu;
   $this->imprev_aiu = $old_value_imprev_aiu;
   $this->utilidad_aiu = $old_value_utilidad_aiu;

   if ('' != $this->departamento)
   {
   $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_comando;
   $_SESSION['scriptcase']['sc_sql_ult_conexao'] = '';
   if ($nm_comando != "" && $rs = $this->Db->SelectLimit($nm_comando, 10, 0))
   {
       while (!$rs->EOF) 
       { 
              $rs->fields[0] = str_replace(',', '.', $rs->fields[0]);
              $rs->fields[0] = (strpos(strtolower($rs->fields[0]), "e")) ? (float)$rs->fields[0] : $rs->fields[0];
              $rs->fields[0] = (string)$rs->fields[0];
              $aLookup[] = array($rs->fields[0] => $rs->fields[1]);
              $nmgp_def_dados .= $rs->fields[1] . "?#?" ; 
              $nmgp_def_dados .= $rs->fields[0] . "?#?N?@?" ; 
              $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_pacientes_mob']['Lookup_departamento'][] = $rs->fields[0];
              $rs->MoveNext() ; 
       } 
       $rs->Close() ; 
   } 
   elseif ($GLOBALS["NM_ERRO_IBASE"] != 1 && $nm_comando != "")  
   {  
       $this->Erro->mensagem(__FILE__, __LINE__, "banco", $this->Ini->Nm_lang['lang_errm_dber'], $this->Db->ErrorMsg()); 
       exit; 
   } 
   }
   $GLOBALS["NM_ERRO_IBASE"] = 0; 
$sAutocompValue = (isset($aLookup[0][$unformatted_value_departamento])) ? $aLookup[0][$unformatted_value_departamento] : '';
$departamento_look = (isset($aLookup[0][$unformatted_value_departamento])) ? $aLookup[0][$unformatted_value_departamento] : '';
?>
<select id="id_ac_departamento" class="scFormObjectOdd sc-ui-autocomp-departamento css_departamento_obj sc-js-input"><?php if ('' != $unformatted_value_departamento) { ?><option value="<?php echo $unformatted_value_departamento ?>" selected><?php echo $sAutocompValue ?></option><?php } ?></select></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_departamento_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_departamento_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['municipio']))
    {
        $this->nm_new_label['municipio'] = "Municipio";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $municipio = $this->municipio;
   $sStyleHidden_municipio = '';
   if (isset($this->nmgp_cmp_hidden['municipio']) && $this->nmgp_cmp_hidden['municipio'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['municipio']);
       $sStyleHidden_municipio = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_municipio = 'display: none;';
   $sStyleReadInp_municipio = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['municipio']) && $this->nmgp_cmp_readonly['municipio'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['municipio']);
       $sStyleReadLab_municipio = '';
       $sStyleReadInp_municipio = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['municipio']) && $this->nmgp_cmp_hidden['municipio'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="municipio" value="<?php echo $this->form_encode_input($municipio) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_municipio_line" id="hidden_field_data_municipio" style="<?php echo $sStyleHidden_municipio; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_municipio_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_municipio_label" style=""><span id="id_label_municipio"><?php echo $this->nm_new_label['municipio']; ?></span><?php if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_pacientes_mob']['php_cmp_required']['municipio']) || $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_pacientes_mob']['php_cmp_required']['municipio'] == "on") { ?> <span class="scFormRequiredOdd">*</span> <?php }?></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["municipio"]) &&  $this->nmgp_cmp_readonly["municipio"] == "on") { 

 ?>
<input type="hidden" name="municipio" value="<?php echo $this->form_encode_input($municipio) . "\">" . $municipio . ""; ?>
<?php } else { ?>

<?php
$aRecData['municipio'] = $this->municipio;
$aLookup = array();
if ($this->departamento != "")
{ 
   $this->nm_clear_val("departamento");
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_pacientes_mob']['Lookup_municipio']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_pacientes_mob']['Lookup_municipio'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_pacientes_mob']['Lookup_municipio']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_pacientes_mob']['Lookup_municipio'] = array(); 
    }

   $old_value_fecha_ingreso = $this->fecha_ingreso;
   $old_value_fecha_nacimiento = $this->fecha_nacimiento;
   $old_value_pais = $this->pais;
   $old_value_departamento = $this->departamento;
   $old_value_municipio = $this->municipio;
   $old_value_pais_nacimiento_gs = $this->pais_nacimiento_gs;
   $old_value_dep_nacimiento_gs = $this->dep_nacimiento_gs;
   $old_value_mun_nacimiento_gs = $this->mun_nacimiento_gs;
   $old_value_dscto_pago = $this->dscto_pago;
   $old_value_cupo = $this->cupo;
   $old_value_plazo = $this->plazo;
   $old_value_id_mandante = $this->id_mandante;
   $old_value_admon_aiu = $this->admon_aiu;
   $old_value_imprev_aiu = $this->imprev_aiu;
   $old_value_utilidad_aiu = $this->utilidad_aiu;
   $this->nm_tira_formatacao();
   $this->nm_converte_datas(false);

   $this->nm_clear_val("municipio");

   $unformatted_value_fecha_ingreso = $this->fecha_ingreso;
   $unformatted_value_fecha_nacimiento = $this->fecha_nacimiento;
   $unformatted_value_pais = $this->pais;
   $unformatted_value_departamento = $this->departamento;
   $unformatted_value_municipio = $this->municipio;
   $unformatted_value_pais_nacimiento_gs = $this->pais_nacimiento_gs;
   $unformatted_value_dep_nacimiento_gs = $this->dep_nacimiento_gs;
   $unformatted_value_mun_nacimiento_gs = $this->mun_nacimiento_gs;
   $unformatted_value_dscto_pago = $this->dscto_pago;
   $unformatted_value_cupo = $this->cupo;
   $unformatted_value_plazo = $this->plazo;
   $unformatted_value_id_mandante = $this->id_mandante;
   $unformatted_value_admon_aiu = $this->admon_aiu;
   $unformatted_value_imprev_aiu = $this->imprev_aiu;
   $unformatted_value_utilidad_aiu = $this->utilidad_aiu;

   $nm_comando = "SELECT idmunicipios, nombremunicipio FROM municipio WHERE (iddepartamento=$this->departamento) AND idmunicipios = " . substr($this->Db->qstr($this->municipio), 1, -1) . " ORDER BY nombremunicipio";
   if ($this->NM_case_insensitive)
   {
       if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_postgres) && strpos($nm_comando, " LIKE ") !== false) {
           $nm_comando = str_replace(array(" LIKE ","#upperI#","#upperF#"), array(" ilike ","",""), $nm_comando);
       }
       if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access)) {
           $nm_comando = str_replace("#upperI#", "UCase(", $nm_comando);
       }
       $nm_comando = str_replace("#upperI#", "Upper(", $nm_comando);
       $nm_comando = str_replace("#upperF#", ")", $nm_comando);
   }
   else
   {
       $nm_comando = str_replace("#upperI#", "", $nm_comando);
       $nm_comando = str_replace("#upperF#", "", $nm_comando);
   }

   $this->fecha_ingreso = $old_value_fecha_ingreso;
   $this->fecha_nacimiento = $old_value_fecha_nacimiento;
   $this->pais = $old_value_pais;
   $this->departamento = $old_value_departamento;
   $this->municipio = $old_value_municipio;
   $this->pais_nacimiento_gs = $old_value_pais_nacimiento_gs;
   $this->dep_nacimiento_gs = $old_value_dep_nacimiento_gs;
   $this->mun_nacimiento_gs = $old_value_mun_nacimiento_gs;
   $this->dscto_pago = $old_value_dscto_pago;
   $this->cupo = $old_value_cupo;
   $this->plazo = $old_value_plazo;
   $this->id_mandante = $old_value_id_mandante;
   $this->admon_aiu = $old_value_admon_aiu;
   $this->imprev_aiu = $old_value_imprev_aiu;
   $this->utilidad_aiu = $old_value_utilidad_aiu;

   if ('' != $this->municipio)
   {
   $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_comando;
   $_SESSION['scriptcase']['sc_sql_ult_conexao'] = '';
   if ($nm_comando != "" && $rs = $this->Db->SelectLimit($nm_comando, 10, 0))
   {
       while (!$rs->EOF) 
       { 
              $rs->fields[0] = str_replace(',', '.', $rs->fields[0]);
              $rs->fields[0] = (strpos(strtolower($rs->fields[0]), "e")) ? (float)$rs->fields[0] : $rs->fields[0];
              $rs->fields[0] = (string)$rs->fields[0];
              $aLookup[] = array($rs->fields[0] => $rs->fields[1]);
              $nmgp_def_dados .= $rs->fields[1] . "?#?" ; 
              $nmgp_def_dados .= $rs->fields[0] . "?#?N?@?" ; 
              $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_pacientes_mob']['Lookup_municipio'][] = $rs->fields[0];
              $rs->MoveNext() ; 
       } 
       $rs->Close() ; 
   } 
   elseif ($GLOBALS["NM_ERRO_IBASE"] != 1 && $nm_comando != "")  
   {  
       $this->Erro->mensagem(__FILE__, __LINE__, "banco", $this->Ini->Nm_lang['lang_errm_dber'], $this->Db->ErrorMsg()); 
       exit; 
   } 
   }
   $GLOBALS["NM_ERRO_IBASE"] = 0; 
} 
$sAutocompValue = (isset($aLookup[0][$unformatted_value_municipio])) ? $aLookup[0][$unformatted_value_municipio] : $this->municipio;
$municipio_look = (isset($aLookup[0][$unformatted_value_municipio])) ? $aLookup[0][$unformatted_value_municipio] : $this->municipio;
?>
<span id="id_read_on_municipio" class="sc-ui-readonly-municipio css_municipio_line" style="<?php echo $sStyleReadLab_municipio; ?>"><?php echo $this->form_format_readonly("municipio", str_replace("<", "&lt;", $municipio_look)); ?></span><span id="id_read_off_municipio" class="css_read_off_municipio<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_municipio; ?>">
 <input class="sc-js-input scFormObjectOdd css_municipio_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="display: none;" id="id_sc_field_municipio" type=text name="municipio" value="<?php echo $this->form_encode_input($municipio) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=11"; } ?> style="display: none" alt="{datatype: 'integer', maxLength: 11, thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['municipio']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['municipio']['symbol_fmt']; ?>, allowNegative: false, onlyNegative: false, negativePos: <?php echo (4 == $this->field_config['municipio']['format_neg'] ? "'suffix'" : "'prefix'") ?>, alignment: 'left', enterTab: true, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" >
<?php
$aRecData['municipio'] = $this->municipio;
$aLookup = array();
if ($this->departamento != "")
{ 
   $this->nm_clear_val("departamento");
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_pacientes_mob']['Lookup_municipio']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_pacientes_mob']['Lookup_municipio'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_pacientes_mob']['Lookup_municipio']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_pacientes_mob']['Lookup_municipio'] = array(); 
    }

   $old_value_fecha_ingreso = $this->fecha_ingreso;
   $old_value_fecha_nacimiento = $this->fecha_nacimiento;
   $old_value_pais = $this->pais;
   $old_value_departamento = $this->departamento;
   $old_value_municipio = $this->municipio;
   $old_value_pais_nacimiento_gs = $this->pais_nacimiento_gs;
   $old_value_dep_nacimiento_gs = $this->dep_nacimiento_gs;
   $old_value_mun_nacimiento_gs = $this->mun_nacimiento_gs;
   $old_value_dscto_pago = $this->dscto_pago;
   $old_value_cupo = $this->cupo;
   $old_value_plazo = $this->plazo;
   $old_value_id_mandante = $this->id_mandante;
   $old_value_admon_aiu = $this->admon_aiu;
   $old_value_imprev_aiu = $this->imprev_aiu;
   $old_value_utilidad_aiu = $this->utilidad_aiu;
   $this->nm_tira_formatacao();
   $this->nm_converte_datas(false);

   $this->nm_clear_val("municipio");

   $unformatted_value_fecha_ingreso = $this->fecha_ingreso;
   $unformatted_value_fecha_nacimiento = $this->fecha_nacimiento;
   $unformatted_value_pais = $this->pais;
   $unformatted_value_departamento = $this->departamento;
   $unformatted_value_municipio = $this->municipio;
   $unformatted_value_pais_nacimiento_gs = $this->pais_nacimiento_gs;
   $unformatted_value_dep_nacimiento_gs = $this->dep_nacimiento_gs;
   $unformatted_value_mun_nacimiento_gs = $this->mun_nacimiento_gs;
   $unformatted_value_dscto_pago = $this->dscto_pago;
   $unformatted_value_cupo = $this->cupo;
   $unformatted_value_plazo = $this->plazo;
   $unformatted_value_id_mandante = $this->id_mandante;
   $unformatted_value_admon_aiu = $this->admon_aiu;
   $unformatted_value_imprev_aiu = $this->imprev_aiu;
   $unformatted_value_utilidad_aiu = $this->utilidad_aiu;

   $nm_comando = "SELECT idmunicipios, nombremunicipio FROM municipio WHERE (iddepartamento=$this->departamento) AND idmunicipios = " . substr($this->Db->qstr($this->municipio), 1, -1) . " ORDER BY nombremunicipio";
   if ($this->NM_case_insensitive)
   {
       if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_postgres) && strpos($nm_comando, " LIKE ") !== false) {
           $nm_comando = str_replace(array(" LIKE ","#upperI#","#upperF#"), array(" ilike ","",""), $nm_comando);
       }
       if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access)) {
           $nm_comando = str_replace("#upperI#", "UCase(", $nm_comando);
       }
       $nm_comando = str_replace("#upperI#", "Upper(", $nm_comando);
       $nm_comando = str_replace("#upperF#", ")", $nm_comando);
   }
   else
   {
       $nm_comando = str_replace("#upperI#", "", $nm_comando);
       $nm_comando = str_replace("#upperF#", "", $nm_comando);
   }

   $this->fecha_ingreso = $old_value_fecha_ingreso;
   $this->fecha_nacimiento = $old_value_fecha_nacimiento;
   $this->pais = $old_value_pais;
   $this->departamento = $old_value_departamento;
   $this->municipio = $old_value_municipio;
   $this->pais_nacimiento_gs = $old_value_pais_nacimiento_gs;
   $this->dep_nacimiento_gs = $old_value_dep_nacimiento_gs;
   $this->mun_nacimiento_gs = $old_value_mun_nacimiento_gs;
   $this->dscto_pago = $old_value_dscto_pago;
   $this->cupo = $old_value_cupo;
   $this->plazo = $old_value_plazo;
   $this->id_mandante = $old_value_id_mandante;
   $this->admon_aiu = $old_value_admon_aiu;
   $this->imprev_aiu = $old_value_imprev_aiu;
   $this->utilidad_aiu = $old_value_utilidad_aiu;

   if ('' != $this->municipio)
   {
   $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_comando;
   $_SESSION['scriptcase']['sc_sql_ult_conexao'] = '';
   if ($nm_comando != "" && $rs = $this->Db->SelectLimit($nm_comando, 10, 0))
   {
       while (!$rs->EOF) 
       { 
              $rs->fields[0] = str_replace(',', '.', $rs->fields[0]);
              $rs->fields[0] = (strpos(strtolower($rs->fields[0]), "e")) ? (float)$rs->fields[0] : $rs->fields[0];
              $rs->fields[0] = (string)$rs->fields[0];
              $aLookup[] = array($rs->fields[0] => $rs->fields[1]);
              $nmgp_def_dados .= $rs->fields[1] . "?#?" ; 
              $nmgp_def_dados .= $rs->fields[0] . "?#?N?@?" ; 
              $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_pacientes_mob']['Lookup_municipio'][] = $rs->fields[0];
              $rs->MoveNext() ; 
       } 
       $rs->Close() ; 
   } 
   elseif ($GLOBALS["NM_ERRO_IBASE"] != 1 && $nm_comando != "")  
   {  
       $this->Erro->mensagem(__FILE__, __LINE__, "banco", $this->Ini->Nm_lang['lang_errm_dber'], $this->Db->ErrorMsg()); 
       exit; 
   } 
   }
   $GLOBALS["NM_ERRO_IBASE"] = 0; 
} 
$sAutocompValue = (isset($aLookup[0][$unformatted_value_municipio])) ? $aLookup[0][$unformatted_value_municipio] : '';
$municipio_look = (isset($aLookup[0][$unformatted_value_municipio])) ? $aLookup[0][$unformatted_value_municipio] : '';
?>
<select id="id_ac_municipio" class="scFormObjectOdd sc-ui-autocomp-municipio css_municipio_obj sc-js-input"><?php if ('' != $unformatted_value_municipio) { ?><option value="<?php echo $unformatted_value_municipio ?>" selected><?php echo $sAutocompValue ?></option><?php } ?></select></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_municipio_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_municipio_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['direccion']))
    {
        $this->nm_new_label['direccion'] = "Dirección";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $direccion = $this->direccion;
   $sStyleHidden_direccion = '';
   if (isset($this->nmgp_cmp_hidden['direccion']) && $this->nmgp_cmp_hidden['direccion'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['direccion']);
       $sStyleHidden_direccion = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_direccion = 'display: none;';
   $sStyleReadInp_direccion = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['direccion']) && $this->nmgp_cmp_readonly['direccion'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['direccion']);
       $sStyleReadLab_direccion = '';
       $sStyleReadInp_direccion = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['direccion']) && $this->nmgp_cmp_hidden['direccion'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="direccion" value="<?php echo $this->form_encode_input($direccion) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_direccion_line" id="hidden_field_data_direccion" style="<?php echo $sStyleHidden_direccion; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_direccion_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_direccion_label" style=""><span id="id_label_direccion"><?php echo $this->nm_new_label['direccion']; ?></span><?php if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_pacientes_mob']['php_cmp_required']['direccion']) || $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_pacientes_mob']['php_cmp_required']['direccion'] == "on") { ?> <span class="scFormRequiredOdd">*</span> <?php }?></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["direccion"]) &&  $this->nmgp_cmp_readonly["direccion"] == "on") { 

 ?>
<input type="hidden" name="direccion" value="<?php echo $this->form_encode_input($direccion) . "\">" . $direccion . ""; ?>
<?php } else { ?>
<span id="id_read_on_direccion" class="sc-ui-readonly-direccion css_direccion_line" style="<?php echo $sStyleReadLab_direccion; ?>"><?php echo $this->form_format_readonly("direccion", $this->form_encode_input($this->direccion)); ?></span><span id="id_read_off_direccion" class="css_read_off_direccion<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_direccion; ?>">
 <input class="sc-js-input scFormObjectOdd css_direccion_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_direccion" type=text name="direccion" value="<?php echo $this->form_encode_input($direccion) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=45"; } ?> maxlength=45 alt="{datatype: 'text', maxLength: 45, allowedChars: '<?php echo $this->allowedCharsCharset("") ?>', lettersCase: '', enterTab: true, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_direccion_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_direccion_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
   if (!isset($this->nm_new_label['bar_ver']))
   {
       $this->nm_new_label['bar_ver'] = "Barrio / Vereda";
   }
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $bar_ver = $this->bar_ver;
   $sStyleHidden_bar_ver = '';
   if (isset($this->nmgp_cmp_hidden['bar_ver']) && $this->nmgp_cmp_hidden['bar_ver'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['bar_ver']);
       $sStyleHidden_bar_ver = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_bar_ver = 'display: none;';
   $sStyleReadInp_bar_ver = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['bar_ver']) && $this->nmgp_cmp_readonly['bar_ver'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['bar_ver']);
       $sStyleReadLab_bar_ver = '';
       $sStyleReadInp_bar_ver = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['bar_ver']) && $this->nmgp_cmp_hidden['bar_ver'] == 'off') { $sc_hidden_yes++; ?>
<input type=hidden name="bar_ver" value="<?php echo $this->form_encode_input($this->bar_ver) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_bar_ver_line" id="hidden_field_data_bar_ver" style="<?php echo $sStyleHidden_bar_ver; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_bar_ver_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_bar_ver_label" style=""><span id="id_label_bar_ver"><?php echo $this->nm_new_label['bar_ver']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["bar_ver"]) &&  $this->nmgp_cmp_readonly["bar_ver"] == "on") { 

$bar_ver_look = "";
 if ($this->bar_ver == "000000") { $bar_ver_look .= "Seleccione" ;} 
 if (empty($bar_ver_look)) { $bar_ver_look = $this->bar_ver; }
?>
<input type="hidden" name="bar_ver" value="<?php echo $this->form_encode_input($bar_ver) . "\">" . $bar_ver_look . ""; ?>
<?php } else { ?>
<?php

$bar_ver_look = "";
 if ($this->bar_ver == "000000") { $bar_ver_look .= "Seleccione" ;} 
 if (empty($bar_ver_look)) { $bar_ver_look = $this->bar_ver; }
?>
<span id="id_read_on_bar_ver" class="css_bar_ver_line"  style="<?php echo $sStyleReadLab_bar_ver; ?>"><?php echo $this->form_format_readonly("bar_ver", $this->form_encode_input($bar_ver_look)); ?></span><span id="id_read_off_bar_ver" class="css_read_off_bar_ver<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap; <?php echo $sStyleReadInp_bar_ver; ?>">
 <span id="idAjaxSelect_bar_ver" class="<?php echo $this->classes_100perc_fields['span_select'] ?>"><select class="sc-js-input scFormObjectOdd css_bar_ver_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_bar_ver" name="bar_ver" size="1" alt="{type: 'select', enterTab: true}">
 <option  value="000000" <?php  if ($this->bar_ver == "000000") { echo " selected" ;} ?>>Seleccione</option>
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_pacientes_mob']['Lookup_bar_ver'][] = '000000'; ?>
 </select></span>
</span><?php  }?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_bar_ver_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_bar_ver_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
   if (!isset($this->nm_new_label['zona']))
   {
       $this->nm_new_label['zona'] = "Zona";
   }
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $zona = $this->zona;
   $sStyleHidden_zona = '';
   if (isset($this->nmgp_cmp_hidden['zona']) && $this->nmgp_cmp_hidden['zona'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['zona']);
       $sStyleHidden_zona = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_zona = 'display: none;';
   $sStyleReadInp_zona = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['zona']) && $this->nmgp_cmp_readonly['zona'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['zona']);
       $sStyleReadLab_zona = '';
       $sStyleReadInp_zona = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['zona']) && $this->nmgp_cmp_hidden['zona'] == 'off') { $sc_hidden_yes++; ?>
<input type=hidden name="zona" value="<?php echo $this->form_encode_input($this->zona) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_zona_line" id="hidden_field_data_zona" style="<?php echo $sStyleHidden_zona; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_zona_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_zona_label" style=""><span id="id_label_zona"><?php echo $this->nm_new_label['zona']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["zona"]) &&  $this->nmgp_cmp_readonly["zona"] == "on") { 
 
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_pacientes_mob']['Lookup_zona']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_pacientes_mob']['Lookup_zona'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_pacientes_mob']['Lookup_zona']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_pacientes_mob']['Lookup_zona'] = array(); 
}
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_pacientes_mob']['Lookup_zona']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_pacientes_mob']['Lookup_zona'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_pacientes_mob']['Lookup_zona']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_pacientes_mob']['Lookup_zona'] = array(); 
    }

   $old_value_fecha_ingreso = $this->fecha_ingreso;
   $old_value_fecha_nacimiento = $this->fecha_nacimiento;
   $old_value_pais = $this->pais;
   $old_value_departamento = $this->departamento;
   $old_value_municipio = $this->municipio;
   $old_value_pais_nacimiento_gs = $this->pais_nacimiento_gs;
   $old_value_dep_nacimiento_gs = $this->dep_nacimiento_gs;
   $old_value_mun_nacimiento_gs = $this->mun_nacimiento_gs;
   $old_value_dscto_pago = $this->dscto_pago;
   $old_value_cupo = $this->cupo;
   $old_value_plazo = $this->plazo;
   $old_value_id_mandante = $this->id_mandante;
   $old_value_admon_aiu = $this->admon_aiu;
   $old_value_imprev_aiu = $this->imprev_aiu;
   $old_value_utilidad_aiu = $this->utilidad_aiu;
   $this->nm_tira_formatacao();
   $this->nm_converte_datas(false);


   $unformatted_value_fecha_ingreso = $this->fecha_ingreso;
   $unformatted_value_fecha_nacimiento = $this->fecha_nacimiento;
   $unformatted_value_pais = $this->pais;
   $unformatted_value_departamento = $this->departamento;
   $unformatted_value_municipio = $this->municipio;
   $unformatted_value_pais_nacimiento_gs = $this->pais_nacimiento_gs;
   $unformatted_value_dep_nacimiento_gs = $this->dep_nacimiento_gs;
   $unformatted_value_mun_nacimiento_gs = $this->mun_nacimiento_gs;
   $unformatted_value_dscto_pago = $this->dscto_pago;
   $unformatted_value_cupo = $this->cupo;
   $unformatted_value_plazo = $this->plazo;
   $unformatted_value_id_mandante = $this->id_mandante;
   $unformatted_value_admon_aiu = $this->admon_aiu;
   $unformatted_value_imprev_aiu = $this->imprev_aiu;
   $unformatted_value_utilidad_aiu = $this->utilidad_aiu;

   $impuestos_val_str = "''";
   if (!empty($this->impuestos))
   {
       if (is_array($this->impuestos))
       {
           $Tmp_array = $this->impuestos;
       }
       else
       {
           $Tmp_array = explode(";", $this->impuestos);
       }
       $impuestos_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $impuestos_val_str)
          {
             $impuestos_val_str .= ", ";
          }
          $impuestos_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $obligaciones_val_str = "''";
   if (!empty($this->obligaciones))
   {
       if (is_array($this->obligaciones))
       {
           $Tmp_array = $this->obligaciones;
       }
       else
       {
           $Tmp_array = explode(";", $this->obligaciones);
       }
       $obligaciones_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $obligaciones_val_str)
          {
             $obligaciones_val_str .= ", ";
          }
          $obligaciones_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $tributos_val_str = "''";
   if (!empty($this->tributos))
   {
       if (is_array($this->tributos))
       {
           $Tmp_array = $this->tributos;
       }
       else
       {
           $Tmp_array = explode(";", $this->tributos);
       }
       $tributos_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $tributos_val_str)
          {
             $tributos_val_str .= ", ";
          }
          $tributos_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $nm_comando = "SELECT id_zona, zona  FROM gs_list_zona  ORDER BY zona";

   $this->fecha_ingreso = $old_value_fecha_ingreso;
   $this->fecha_nacimiento = $old_value_fecha_nacimiento;
   $this->pais = $old_value_pais;
   $this->departamento = $old_value_departamento;
   $this->municipio = $old_value_municipio;
   $this->pais_nacimiento_gs = $old_value_pais_nacimiento_gs;
   $this->dep_nacimiento_gs = $old_value_dep_nacimiento_gs;
   $this->mun_nacimiento_gs = $old_value_mun_nacimiento_gs;
   $this->dscto_pago = $old_value_dscto_pago;
   $this->cupo = $old_value_cupo;
   $this->plazo = $old_value_plazo;
   $this->id_mandante = $old_value_id_mandante;
   $this->admon_aiu = $old_value_admon_aiu;
   $this->imprev_aiu = $old_value_imprev_aiu;
   $this->utilidad_aiu = $old_value_utilidad_aiu;

   $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_comando;
   $_SESSION['scriptcase']['sc_sql_ult_conexao'] = '';
   if ($nm_comando != "" && $rs = $this->Db->Execute($nm_comando))
   {
       while (!$rs->EOF) 
       { 
              $rs->fields[0] = str_replace(',', '.', $rs->fields[0]);
              $rs->fields[0] = (strpos(strtolower($rs->fields[0]), "e")) ? (float)$rs->fields[0] : $rs->fields[0];
              $rs->fields[0] = (string)$rs->fields[0];
              $nmgp_def_dados .= $rs->fields[1] . "?#?" ; 
              $nmgp_def_dados .= $rs->fields[0] . "?#?N?@?" ; 
              $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_pacientes_mob']['Lookup_zona'][] = $rs->fields[0];
              $rs->MoveNext() ; 
       } 
       $rs->Close() ; 
   } 
   elseif ($GLOBALS["NM_ERRO_IBASE"] != 1 && $nm_comando != "")  
   {  
       $this->Erro->mensagem(__FILE__, __LINE__, "banco", $this->Ini->Nm_lang['lang_errm_dber'], $this->Db->ErrorMsg()); 
       exit; 
   } 
   $GLOBALS["NM_ERRO_IBASE"] = 0; 
   $x = 0; 
   $zona_look = ""; 
   $todox = str_replace("?#?@?#?", "?#?@ ?#?", trim($nmgp_def_dados)) ; 
   $todo  = explode("?@?", $todox) ; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->zona_1))
          {
              foreach ($this->zona_1 as $tmp_zona)
              {
                  if (trim($tmp_zona) === trim($cadaselect[1])) { $zona_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->zona) === trim($cadaselect[1])) { $zona_look .= $cadaselect[0]; } 
          $x++; 
   }

?>
<input type="hidden" name="zona" value="<?php echo $this->form_encode_input($zona) . "\">" . $zona_look . ""; ?>
<?php } else { ?>
<?php
   $todo = $this->Form_lookup_zona();
   $x = 0 ; 
   $zona_look = ""; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->zona_1))
          {
              foreach ($this->zona_1 as $tmp_zona)
              {
                  if (trim($tmp_zona) === trim($cadaselect[1])) { $zona_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->zona) === trim($cadaselect[1])) { $zona_look .= $cadaselect[0]; } 
          $x++; 
   }
          if (empty($zona_look))
          {
              $zona_look = $this->zona;
          }
   $x = 0; 
   echo "<span id=\"id_read_on_zona\" class=\"css_zona_line\" style=\"" .  $sStyleReadLab_zona . "\">" . $this->form_format_readonly("zona", $this->form_encode_input($zona_look)) . "</span><span id=\"id_read_off_zona\" class=\"css_read_off_zona" . $this->classes_100perc_fields['span_input'] . "\" style=\"white-space: nowrap; " . $sStyleReadInp_zona . "\">";
   echo " <span id=\"idAjaxSelect_zona\" class=\"" . $this->classes_100perc_fields['span_select'] . "\"><select class=\"sc-js-input scFormObjectOdd css_zona_obj" . $this->classes_100perc_fields['input'] . "\" style=\"\" id=\"id_sc_field_zona\" name=\"zona\" size=\"1\" alt=\"{type: 'select', enterTab: true}\">" ; 
   echo "\r" ; 
   $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_pacientes_mob']['Lookup_zona'][] = ''; 
   echo "  <option value=\"\">" . str_replace("<", "&lt;"," ") . "</option>" ; 
   while (!empty($todo[$x]) && !$nm_nao_carga) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          echo "  <option value=\"$cadaselect[1]\"" ; 
          if (trim($this->zona) === trim($cadaselect[1])) 
          {
              echo " selected" ; 
          }
          if (strtoupper($cadaselect[2]) == "S") 
          {
              if (empty($this->zona)) 
              {
                  echo " selected" ;
              } 
           } 
          echo ">" . str_replace('<', '&lt;',$cadaselect[0]) . "</option>" ; 
          echo "\r" ; 
          $x++ ; 
   }  ; 
   echo " </select></span>" ; 
   echo "\r" ; 
   echo "</span>";
?> 
<?php  }?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_zona_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_zona_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['celular']))
    {
        $this->nm_new_label['celular'] = "Celular";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $celular = $this->celular;
   $sStyleHidden_celular = '';
   if (isset($this->nmgp_cmp_hidden['celular']) && $this->nmgp_cmp_hidden['celular'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['celular']);
       $sStyleHidden_celular = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_celular = 'display: none;';
   $sStyleReadInp_celular = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['celular']) && $this->nmgp_cmp_readonly['celular'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['celular']);
       $sStyleReadLab_celular = '';
       $sStyleReadInp_celular = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['celular']) && $this->nmgp_cmp_hidden['celular'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="celular" value="<?php echo $this->form_encode_input($celular) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_celular_line" id="hidden_field_data_celular" style="<?php echo $sStyleHidden_celular; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_celular_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_celular_label" style=""><span id="id_label_celular"><?php echo $this->nm_new_label['celular']; ?></span><?php if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_pacientes_mob']['php_cmp_required']['celular']) || $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_pacientes_mob']['php_cmp_required']['celular'] == "on") { ?> <span class="scFormRequiredOdd">*</span> <?php }?></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["celular"]) &&  $this->nmgp_cmp_readonly["celular"] == "on") { 

 ?>
<input type="hidden" name="celular" value="<?php echo $this->form_encode_input($celular) . "\">" . $celular . ""; ?>
<?php } else { ?>
<span id="id_read_on_celular" class="sc-ui-readonly-celular css_celular_line" style="<?php echo $sStyleReadLab_celular; ?>"><?php echo $this->form_format_readonly("celular", $this->form_encode_input($this->celular)); ?></span><span id="id_read_off_celular" class="css_read_off_celular<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_celular; ?>">
 <input class="sc-js-input scFormObjectOdd css_celular_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_celular" type=text name="celular" value="<?php echo $this->form_encode_input($celular) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=10"; } ?> maxlength=20 alt="{datatype: 'text', maxLength: 20, allowedChars: '<?php echo $this->allowedCharsCharset("0123456789") ?>', lettersCase: '', enterTab: true, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_celular_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_celular_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['telefono']))
    {
        $this->nm_new_label['telefono'] = "Teléfono";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $telefono = $this->telefono;
   $sStyleHidden_telefono = '';
   if (isset($this->nmgp_cmp_hidden['telefono']) && $this->nmgp_cmp_hidden['telefono'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['telefono']);
       $sStyleHidden_telefono = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_telefono = 'display: none;';
   $sStyleReadInp_telefono = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['telefono']) && $this->nmgp_cmp_readonly['telefono'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['telefono']);
       $sStyleReadLab_telefono = '';
       $sStyleReadInp_telefono = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['telefono']) && $this->nmgp_cmp_hidden['telefono'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="telefono" value="<?php echo $this->form_encode_input($telefono) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_telefono_line" id="hidden_field_data_telefono" style="<?php echo $sStyleHidden_telefono; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_telefono_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_telefono_label" style=""><span id="id_label_telefono"><?php echo $this->nm_new_label['telefono']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["telefono"]) &&  $this->nmgp_cmp_readonly["telefono"] == "on") { 

 ?>
<input type="hidden" name="telefono" value="<?php echo $this->form_encode_input($telefono) . "\">" . $telefono . ""; ?>
<?php } else { ?>
<span id="id_read_on_telefono" class="sc-ui-readonly-telefono css_telefono_line" style="<?php echo $sStyleReadLab_telefono; ?>"><?php echo $this->form_format_readonly("telefono", $this->form_encode_input($this->telefono)); ?></span><span id="id_read_off_telefono" class="css_read_off_telefono<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_telefono; ?>">
 <input class="sc-js-input scFormObjectOdd css_telefono_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_telefono" type=text name="telefono" value="<?php echo $this->form_encode_input($telefono) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=20"; } ?> maxlength=20 alt="{datatype: 'text', maxLength: 20, allowedChars: '<?php echo $this->allowedCharsCharset("") ?>', lettersCase: '', enterTab: true, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_telefono_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_telefono_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['mail']))
    {
        $this->nm_new_label['mail'] = "Correo";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $mail = $this->mail;
   $sStyleHidden_mail = '';
   if (isset($this->nmgp_cmp_hidden['mail']) && $this->nmgp_cmp_hidden['mail'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['mail']);
       $sStyleHidden_mail = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_mail = 'display: none;';
   $sStyleReadInp_mail = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['mail']) && $this->nmgp_cmp_readonly['mail'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['mail']);
       $sStyleReadLab_mail = '';
       $sStyleReadInp_mail = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['mail']) && $this->nmgp_cmp_hidden['mail'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="mail" value="<?php echo $this->form_encode_input($mail) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_mail_line" id="hidden_field_data_mail" style="<?php echo $sStyleHidden_mail; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_mail_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_mail_label" style=""><span id="id_label_mail"><?php echo $this->nm_new_label['mail']; ?></span><?php if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_pacientes_mob']['php_cmp_required']['mail']) || $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_pacientes_mob']['php_cmp_required']['mail'] == "on") { ?> <span class="scFormRequiredOdd">*</span> <?php }?></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["mail"]) &&  $this->nmgp_cmp_readonly["mail"] == "on") { 

 ?>
<input type="hidden" name="mail" value="<?php echo $this->form_encode_input($mail) . "\">" . $mail . ""; ?>
<?php } else { ?>
<span id="id_read_on_mail" class="sc-ui-readonly-mail css_mail_line" style="<?php echo $sStyleReadLab_mail; ?>"><?php echo $this->form_format_readonly("mail", $this->form_encode_input($this->mail)); ?></span><span id="id_read_off_mail" class="css_read_off_mail<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_mail; ?>">
 <input class="sc-js-input scFormObjectOdd css_mail_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_mail" type=text name="mail" value="<?php echo $this->form_encode_input($mail) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=50"; } ?> maxlength=80 alt="{enterTab: true, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" >&nbsp;<?php if ($this->nmgp_opcao != "novo"){ ?><?php echo nmButtonOutput($this->arr_buttons, "bemail", "if (document.F1.mail.value != '') {window.open('mailto:' + document.F1.mail.value); }", "if (document.F1.mail.value != '') {window.open('mailto:' + document.F1.mail.value); }", "mail_mail", "", "", "", "", "", "", $this->Ini->path_botoes, "", "", "", "", "");?>
<?php } ?>
</span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_mail_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_mail_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['contactoemergencia_gs']))
    {
        $this->nm_new_label['contactoemergencia_gs'] = "Contacto en caso de emergencia";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $contactoemergencia_gs = $this->contactoemergencia_gs;
   $sStyleHidden_contactoemergencia_gs = '';
   if (isset($this->nmgp_cmp_hidden['contactoemergencia_gs']) && $this->nmgp_cmp_hidden['contactoemergencia_gs'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['contactoemergencia_gs']);
       $sStyleHidden_contactoemergencia_gs = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_contactoemergencia_gs = 'display: none;';
   $sStyleReadInp_contactoemergencia_gs = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['contactoemergencia_gs']) && $this->nmgp_cmp_readonly['contactoemergencia_gs'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['contactoemergencia_gs']);
       $sStyleReadLab_contactoemergencia_gs = '';
       $sStyleReadInp_contactoemergencia_gs = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['contactoemergencia_gs']) && $this->nmgp_cmp_hidden['contactoemergencia_gs'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="contactoemergencia_gs" value="<?php echo $this->form_encode_input($contactoemergencia_gs) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_contactoemergencia_gs_line" id="hidden_field_data_contactoemergencia_gs" style="<?php echo $sStyleHidden_contactoemergencia_gs; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_contactoemergencia_gs_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_contactoemergencia_gs_label" style=""><span id="id_label_contactoemergencia_gs"><?php echo $this->nm_new_label['contactoemergencia_gs']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["contactoemergencia_gs"]) &&  $this->nmgp_cmp_readonly["contactoemergencia_gs"] == "on") { 

 ?>
<input type="hidden" name="contactoemergencia_gs" value="<?php echo $this->form_encode_input($contactoemergencia_gs) . "\">" . $contactoemergencia_gs . ""; ?>
<?php } else { ?>
<span id="id_read_on_contactoemergencia_gs" class="sc-ui-readonly-contactoemergencia_gs css_contactoemergencia_gs_line" style="<?php echo $sStyleReadLab_contactoemergencia_gs; ?>"><?php echo $this->form_format_readonly("contactoemergencia_gs", $this->form_encode_input($this->contactoemergencia_gs)); ?></span><span id="id_read_off_contactoemergencia_gs" class="css_read_off_contactoemergencia_gs<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_contactoemergencia_gs; ?>">
 <input class="sc-js-input scFormObjectOdd css_contactoemergencia_gs_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_contactoemergencia_gs" type=text name="contactoemergencia_gs" value="<?php echo $this->form_encode_input($contactoemergencia_gs) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=100"; } ?> maxlength=100 alt="{datatype: 'text', maxLength: 100, allowedChars: '<?php echo $this->allowedCharsCharset("") ?>', lettersCase: '', enterTab: true, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_contactoemergencia_gs_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_contactoemergencia_gs_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['tel_contacto_gs']))
    {
        $this->nm_new_label['tel_contacto_gs'] = "Teléfono en caso de emergencia";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $tel_contacto_gs = $this->tel_contacto_gs;
   $sStyleHidden_tel_contacto_gs = '';
   if (isset($this->nmgp_cmp_hidden['tel_contacto_gs']) && $this->nmgp_cmp_hidden['tel_contacto_gs'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['tel_contacto_gs']);
       $sStyleHidden_tel_contacto_gs = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_tel_contacto_gs = 'display: none;';
   $sStyleReadInp_tel_contacto_gs = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['tel_contacto_gs']) && $this->nmgp_cmp_readonly['tel_contacto_gs'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['tel_contacto_gs']);
       $sStyleReadLab_tel_contacto_gs = '';
       $sStyleReadInp_tel_contacto_gs = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['tel_contacto_gs']) && $this->nmgp_cmp_hidden['tel_contacto_gs'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="tel_contacto_gs" value="<?php echo $this->form_encode_input($tel_contacto_gs) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_tel_contacto_gs_line" id="hidden_field_data_tel_contacto_gs" style="<?php echo $sStyleHidden_tel_contacto_gs; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_tel_contacto_gs_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_tel_contacto_gs_label" style=""><span id="id_label_tel_contacto_gs"><?php echo $this->nm_new_label['tel_contacto_gs']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["tel_contacto_gs"]) &&  $this->nmgp_cmp_readonly["tel_contacto_gs"] == "on") { 

 ?>
<input type="hidden" name="tel_contacto_gs" value="<?php echo $this->form_encode_input($tel_contacto_gs) . "\">" . $tel_contacto_gs . ""; ?>
<?php } else { ?>
<span id="id_read_on_tel_contacto_gs" class="sc-ui-readonly-tel_contacto_gs css_tel_contacto_gs_line" style="<?php echo $sStyleReadLab_tel_contacto_gs; ?>"><?php echo $this->form_format_readonly("tel_contacto_gs", $this->form_encode_input($this->tel_contacto_gs)); ?></span><span id="id_read_off_tel_contacto_gs" class="css_read_off_tel_contacto_gs<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_tel_contacto_gs; ?>">
 <input class="sc-js-input scFormObjectOdd css_tel_contacto_gs_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_tel_contacto_gs" type=text name="tel_contacto_gs" value="<?php echo $this->form_encode_input($tel_contacto_gs) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=20"; } ?> maxlength=20 alt="{datatype: 'text', maxLength: 20, allowedChars: '<?php echo $this->allowedCharsCharset("0123456789") ?>', lettersCase: '', enterTab: true, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_tel_contacto_gs_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_tel_contacto_gs_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 






<?php $sStyleHidden_tel_contacto_gs_dumb = ('' == $sStyleHidden_tel_contacto_gs) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_tel_contacto_gs_dumb" style="<?php echo $sStyleHidden_tel_contacto_gs_dumb; ?>"></TD>
   </tr>
<?php $sc_hidden_no = 1; ?>
</TABLE></div><!-- bloco_f -->
   </td>
   </tr></table>
   <a name="bloco_3"></a>
   <table width="100%" height="100%" cellpadding="0" cellspacing=0><tr valign="top"><td width="100%" height="">
<div id="div_hidden_bloco_3"><!-- bloco_c -->
<TABLE align="center" id="hidden_bloco_3" class="scFormTable<?php echo $this->classes_100perc_fields['table'] ?>" width="100%" style="height: 100%;">   <tr>


    <TD colspan="1" height="20" class="scFormBlock">
     <TABLE style="padding: 0px; spacing: 0px; border-width: 0px;" width="100%" height="100%">
      <TR>
       <TD align="" valign="" class="scFormBlockFont"><?php if ('' != $this->Ini->Block_img_exp && '' != $this->Ini->Block_img_col && !$this->Ini->Export_img_zip) { echo "<table style=\"border-collapse: collapse; height: 100%; width: 100%\"><tr><td style=\"vertical-align: middle; border-width: 0px; padding: 0px 2px 0px 0px\"><img id=\"SC_blk_pdf3\" src=\"" . $this->Ini->path_icones . "/" . $this->Ini->Block_img_col . "\" style=\"border: 0px; float: left\" class=\"sc-ui-block-control\"></td><td style=\"border-width: 0px; padding: 0px; width: 100%;\" class=\"scFormBlockAlign\">"; } ?>Información adicionales<?php if ('' != $this->Ini->Block_img_exp && '' != $this->Ini->Block_img_col && !$this->Ini->Export_img_zip) { echo "</td></tr></table>"; } ?></TD>
       
      </TR>
     </TABLE>
    </TD>




   </tr>
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['pais_nacimiento_gs']))
    {
        $this->nm_new_label['pais_nacimiento_gs'] = "Pais Nacimiento";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $pais_nacimiento_gs = $this->pais_nacimiento_gs;
   $sStyleHidden_pais_nacimiento_gs = '';
   if (isset($this->nmgp_cmp_hidden['pais_nacimiento_gs']) && $this->nmgp_cmp_hidden['pais_nacimiento_gs'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['pais_nacimiento_gs']);
       $sStyleHidden_pais_nacimiento_gs = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_pais_nacimiento_gs = 'display: none;';
   $sStyleReadInp_pais_nacimiento_gs = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['pais_nacimiento_gs']) && $this->nmgp_cmp_readonly['pais_nacimiento_gs'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['pais_nacimiento_gs']);
       $sStyleReadLab_pais_nacimiento_gs = '';
       $sStyleReadInp_pais_nacimiento_gs = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['pais_nacimiento_gs']) && $this->nmgp_cmp_hidden['pais_nacimiento_gs'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="pais_nacimiento_gs" value="<?php echo $this->form_encode_input($pais_nacimiento_gs) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_pais_nacimiento_gs_line" id="hidden_field_data_pais_nacimiento_gs" style="<?php echo $sStyleHidden_pais_nacimiento_gs; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_pais_nacimiento_gs_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_pais_nacimiento_gs_label" style=""><span id="id_label_pais_nacimiento_gs"><?php echo $this->nm_new_label['pais_nacimiento_gs']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["pais_nacimiento_gs"]) &&  $this->nmgp_cmp_readonly["pais_nacimiento_gs"] == "on") { 

 ?>
<input type="hidden" name="pais_nacimiento_gs" value="<?php echo $this->form_encode_input($pais_nacimiento_gs) . "\">" . $pais_nacimiento_gs . ""; ?>
<?php } else { ?>

<?php
$aRecData['pais_nacimiento_gs'] = $this->pais_nacimiento_gs;
$aLookup = array();
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_pacientes_mob']['Lookup_pais_nacimiento_gs']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_pacientes_mob']['Lookup_pais_nacimiento_gs'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_pacientes_mob']['Lookup_pais_nacimiento_gs']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_pacientes_mob']['Lookup_pais_nacimiento_gs'] = array(); 
    }

   $old_value_fecha_ingreso = $this->fecha_ingreso;
   $old_value_fecha_nacimiento = $this->fecha_nacimiento;
   $old_value_pais = $this->pais;
   $old_value_departamento = $this->departamento;
   $old_value_municipio = $this->municipio;
   $old_value_pais_nacimiento_gs = $this->pais_nacimiento_gs;
   $old_value_dep_nacimiento_gs = $this->dep_nacimiento_gs;
   $old_value_mun_nacimiento_gs = $this->mun_nacimiento_gs;
   $old_value_dscto_pago = $this->dscto_pago;
   $old_value_cupo = $this->cupo;
   $old_value_plazo = $this->plazo;
   $old_value_id_mandante = $this->id_mandante;
   $old_value_admon_aiu = $this->admon_aiu;
   $old_value_imprev_aiu = $this->imprev_aiu;
   $old_value_utilidad_aiu = $this->utilidad_aiu;
   $this->nm_tira_formatacao();
   $this->nm_converte_datas(false);

   $this->nm_clear_val("pais_nacimiento_gs");

   $unformatted_value_fecha_ingreso = $this->fecha_ingreso;
   $unformatted_value_fecha_nacimiento = $this->fecha_nacimiento;
   $unformatted_value_pais = $this->pais;
   $unformatted_value_departamento = $this->departamento;
   $unformatted_value_municipio = $this->municipio;
   $unformatted_value_pais_nacimiento_gs = $this->pais_nacimiento_gs;
   $unformatted_value_dep_nacimiento_gs = $this->dep_nacimiento_gs;
   $unformatted_value_mun_nacimiento_gs = $this->mun_nacimiento_gs;
   $unformatted_value_dscto_pago = $this->dscto_pago;
   $unformatted_value_cupo = $this->cupo;
   $unformatted_value_plazo = $this->plazo;
   $unformatted_value_id_mandante = $this->id_mandante;
   $unformatted_value_admon_aiu = $this->admon_aiu;
   $unformatted_value_imprev_aiu = $this->imprev_aiu;
   $unformatted_value_utilidad_aiu = $this->utilidad_aiu;

   $impuestos_val_str = "''";
   if (!empty($this->impuestos))
   {
       if (is_array($this->impuestos))
       {
           $Tmp_array = $this->impuestos;
       }
       else
       {
           $Tmp_array = explode(";", $this->impuestos);
       }
       $impuestos_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $impuestos_val_str)
          {
             $impuestos_val_str .= ", ";
          }
          $impuestos_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $obligaciones_val_str = "''";
   if (!empty($this->obligaciones))
   {
       if (is_array($this->obligaciones))
       {
           $Tmp_array = $this->obligaciones;
       }
       else
       {
           $Tmp_array = explode(";", $this->obligaciones);
       }
       $obligaciones_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $obligaciones_val_str)
          {
             $obligaciones_val_str .= ", ";
          }
          $obligaciones_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $tributos_val_str = "''";
   if (!empty($this->tributos))
   {
       if (is_array($this->tributos))
       {
           $Tmp_array = $this->tributos;
       }
       else
       {
           $Tmp_array = explode(";", $this->tributos);
       }
       $tributos_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $tributos_val_str)
          {
             $tributos_val_str .= ", ";
          }
          $tributos_val_str .= "'$Tmp_val_cmp'";
       }
   }
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_sybase))
   {
       $nm_comando = "SELECT id, iso + ' - ' + name FROM country WHERE id = " . substr($this->Db->qstr($this->pais_nacimiento_gs), 1, -1) . " ORDER BY iso, name";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mysql))
   {
       $nm_comando = "SELECT id, concat(iso,' - ', name) FROM country WHERE id = " . substr($this->Db->qstr($this->pais_nacimiento_gs), 1, -1) . " ORDER BY iso, name";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))
   {
       $nm_comando = "SELECT id, iso&' - '&name FROM country WHERE id = " . substr($this->Db->qstr($this->pais_nacimiento_gs), 1, -1) . " ORDER BY iso, name";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_postgres))
   {
       $nm_comando = "SELECT id, iso||' - '||name FROM country WHERE id = " . substr($this->Db->qstr($this->pais_nacimiento_gs), 1, -1) . " ORDER BY iso, name";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
   {
       $nm_comando = "SELECT id, iso + ' - ' + name FROM country WHERE id = " . substr($this->Db->qstr($this->pais_nacimiento_gs), 1, -1) . " ORDER BY iso, name";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_db2))
   {
       $nm_comando = "SELECT id, iso||' - '||name FROM country WHERE id = " . substr($this->Db->qstr($this->pais_nacimiento_gs), 1, -1) . " ORDER BY iso, name";
   }
   else
   {
       $nm_comando = "SELECT id, iso||' - '||name FROM country WHERE id = " . substr($this->Db->qstr($this->pais_nacimiento_gs), 1, -1) . " ORDER BY iso, name";
   }
   if ($this->NM_case_insensitive)
   {
       if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_postgres) && strpos($nm_comando, " LIKE ") !== false) {
           $nm_comando = str_replace(array(" LIKE ","#upperI#","#upperF#"), array(" ilike ","",""), $nm_comando);
       }
       if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access)) {
           $nm_comando = str_replace("#upperI#", "UCase(", $nm_comando);
       }
       $nm_comando = str_replace("#upperI#", "Upper(", $nm_comando);
       $nm_comando = str_replace("#upperF#", ")", $nm_comando);
   }
   else
   {
       $nm_comando = str_replace("#upperI#", "", $nm_comando);
       $nm_comando = str_replace("#upperF#", "", $nm_comando);
   }

   $this->fecha_ingreso = $old_value_fecha_ingreso;
   $this->fecha_nacimiento = $old_value_fecha_nacimiento;
   $this->pais = $old_value_pais;
   $this->departamento = $old_value_departamento;
   $this->municipio = $old_value_municipio;
   $this->pais_nacimiento_gs = $old_value_pais_nacimiento_gs;
   $this->dep_nacimiento_gs = $old_value_dep_nacimiento_gs;
   $this->mun_nacimiento_gs = $old_value_mun_nacimiento_gs;
   $this->dscto_pago = $old_value_dscto_pago;
   $this->cupo = $old_value_cupo;
   $this->plazo = $old_value_plazo;
   $this->id_mandante = $old_value_id_mandante;
   $this->admon_aiu = $old_value_admon_aiu;
   $this->imprev_aiu = $old_value_imprev_aiu;
   $this->utilidad_aiu = $old_value_utilidad_aiu;

   if ('' != $this->pais_nacimiento_gs && '' != $this->pais_nacimiento_gs && '' != $this->pais_nacimiento_gs && '' != $this->pais_nacimiento_gs && '' != $this->pais_nacimiento_gs && '' != $this->pais_nacimiento_gs && '' != $this->pais_nacimiento_gs)
   {
   $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_comando;
   $_SESSION['scriptcase']['sc_sql_ult_conexao'] = '';
   if ($nm_comando != "" && $rs = $this->Db->SelectLimit($nm_comando, 10, 0))
   {
       while (!$rs->EOF) 
       { 
              $rs->fields[0] = str_replace(',', '.', $rs->fields[0]);
              $rs->fields[0] = (strpos(strtolower($rs->fields[0]), "e")) ? (float)$rs->fields[0] : $rs->fields[0];
              $rs->fields[0] = (string)$rs->fields[0];
              $aLookup[] = array($rs->fields[0] => $rs->fields[1]);
              $nmgp_def_dados .= $rs->fields[1] . "?#?" ; 
              $nmgp_def_dados .= $rs->fields[0] . "?#?N?@?" ; 
              $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_pacientes_mob']['Lookup_pais_nacimiento_gs'][] = $rs->fields[0];
              $rs->MoveNext() ; 
       } 
       $rs->Close() ; 
   } 
   elseif ($GLOBALS["NM_ERRO_IBASE"] != 1 && $nm_comando != "")  
   {  
       $this->Erro->mensagem(__FILE__, __LINE__, "banco", $this->Ini->Nm_lang['lang_errm_dber'], $this->Db->ErrorMsg()); 
       exit; 
   } 
   }
   $GLOBALS["NM_ERRO_IBASE"] = 0; 
$sAutocompValue = (isset($aLookup[0][$unformatted_value_pais_nacimiento_gs])) ? $aLookup[0][$unformatted_value_pais_nacimiento_gs] : $this->pais_nacimiento_gs;
$pais_nacimiento_gs_look = (isset($aLookup[0][$unformatted_value_pais_nacimiento_gs])) ? $aLookup[0][$unformatted_value_pais_nacimiento_gs] : $this->pais_nacimiento_gs;
?>
<span id="id_read_on_pais_nacimiento_gs" class="sc-ui-readonly-pais_nacimiento_gs css_pais_nacimiento_gs_line" style="<?php echo $sStyleReadLab_pais_nacimiento_gs; ?>"><?php echo $this->form_format_readonly("pais_nacimiento_gs", str_replace("<", "&lt;", $pais_nacimiento_gs_look)); ?></span><span id="id_read_off_pais_nacimiento_gs" class="css_read_off_pais_nacimiento_gs<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_pais_nacimiento_gs; ?>">
 <input class="sc-js-input scFormObjectOdd css_pais_nacimiento_gs_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="display: none;" id="id_sc_field_pais_nacimiento_gs" type=text name="pais_nacimiento_gs" value="<?php echo $this->form_encode_input($pais_nacimiento_gs) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=11"; } ?> style="display: none" alt="{datatype: 'integer', maxLength: 11, thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['pais_nacimiento_gs']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['pais_nacimiento_gs']['symbol_fmt']; ?>, allowNegative: false, onlyNegative: false, negativePos: <?php echo (4 == $this->field_config['pais_nacimiento_gs']['format_neg'] ? "'suffix'" : "'prefix'") ?>, alignment: 'left', enterTab: true, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" >
<?php
$aRecData['pais_nacimiento_gs'] = $this->pais_nacimiento_gs;
$aLookup = array();
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_pacientes_mob']['Lookup_pais_nacimiento_gs']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_pacientes_mob']['Lookup_pais_nacimiento_gs'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_pacientes_mob']['Lookup_pais_nacimiento_gs']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_pacientes_mob']['Lookup_pais_nacimiento_gs'] = array(); 
    }

   $old_value_fecha_ingreso = $this->fecha_ingreso;
   $old_value_fecha_nacimiento = $this->fecha_nacimiento;
   $old_value_pais = $this->pais;
   $old_value_departamento = $this->departamento;
   $old_value_municipio = $this->municipio;
   $old_value_pais_nacimiento_gs = $this->pais_nacimiento_gs;
   $old_value_dep_nacimiento_gs = $this->dep_nacimiento_gs;
   $old_value_mun_nacimiento_gs = $this->mun_nacimiento_gs;
   $old_value_dscto_pago = $this->dscto_pago;
   $old_value_cupo = $this->cupo;
   $old_value_plazo = $this->plazo;
   $old_value_id_mandante = $this->id_mandante;
   $old_value_admon_aiu = $this->admon_aiu;
   $old_value_imprev_aiu = $this->imprev_aiu;
   $old_value_utilidad_aiu = $this->utilidad_aiu;
   $this->nm_tira_formatacao();
   $this->nm_converte_datas(false);

   $this->nm_clear_val("pais_nacimiento_gs");

   $unformatted_value_fecha_ingreso = $this->fecha_ingreso;
   $unformatted_value_fecha_nacimiento = $this->fecha_nacimiento;
   $unformatted_value_pais = $this->pais;
   $unformatted_value_departamento = $this->departamento;
   $unformatted_value_municipio = $this->municipio;
   $unformatted_value_pais_nacimiento_gs = $this->pais_nacimiento_gs;
   $unformatted_value_dep_nacimiento_gs = $this->dep_nacimiento_gs;
   $unformatted_value_mun_nacimiento_gs = $this->mun_nacimiento_gs;
   $unformatted_value_dscto_pago = $this->dscto_pago;
   $unformatted_value_cupo = $this->cupo;
   $unformatted_value_plazo = $this->plazo;
   $unformatted_value_id_mandante = $this->id_mandante;
   $unformatted_value_admon_aiu = $this->admon_aiu;
   $unformatted_value_imprev_aiu = $this->imprev_aiu;
   $unformatted_value_utilidad_aiu = $this->utilidad_aiu;

   $impuestos_val_str = "''";
   if (!empty($this->impuestos))
   {
       if (is_array($this->impuestos))
       {
           $Tmp_array = $this->impuestos;
       }
       else
       {
           $Tmp_array = explode(";", $this->impuestos);
       }
       $impuestos_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $impuestos_val_str)
          {
             $impuestos_val_str .= ", ";
          }
          $impuestos_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $obligaciones_val_str = "''";
   if (!empty($this->obligaciones))
   {
       if (is_array($this->obligaciones))
       {
           $Tmp_array = $this->obligaciones;
       }
       else
       {
           $Tmp_array = explode(";", $this->obligaciones);
       }
       $obligaciones_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $obligaciones_val_str)
          {
             $obligaciones_val_str .= ", ";
          }
          $obligaciones_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $tributos_val_str = "''";
   if (!empty($this->tributos))
   {
       if (is_array($this->tributos))
       {
           $Tmp_array = $this->tributos;
       }
       else
       {
           $Tmp_array = explode(";", $this->tributos);
       }
       $tributos_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $tributos_val_str)
          {
             $tributos_val_str .= ", ";
          }
          $tributos_val_str .= "'$Tmp_val_cmp'";
       }
   }
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_sybase))
   {
       $nm_comando = "SELECT id, iso + ' - ' + name FROM country WHERE id = " . substr($this->Db->qstr($this->pais_nacimiento_gs), 1, -1) . " ORDER BY iso, name";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mysql))
   {
       $nm_comando = "SELECT id, concat(iso,' - ', name) FROM country WHERE id = " . substr($this->Db->qstr($this->pais_nacimiento_gs), 1, -1) . " ORDER BY iso, name";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))
   {
       $nm_comando = "SELECT id, iso&' - '&name FROM country WHERE id = " . substr($this->Db->qstr($this->pais_nacimiento_gs), 1, -1) . " ORDER BY iso, name";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_postgres))
   {
       $nm_comando = "SELECT id, iso||' - '||name FROM country WHERE id = " . substr($this->Db->qstr($this->pais_nacimiento_gs), 1, -1) . " ORDER BY iso, name";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
   {
       $nm_comando = "SELECT id, iso + ' - ' + name FROM country WHERE id = " . substr($this->Db->qstr($this->pais_nacimiento_gs), 1, -1) . " ORDER BY iso, name";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_db2))
   {
       $nm_comando = "SELECT id, iso||' - '||name FROM country WHERE id = " . substr($this->Db->qstr($this->pais_nacimiento_gs), 1, -1) . " ORDER BY iso, name";
   }
   else
   {
       $nm_comando = "SELECT id, iso||' - '||name FROM country WHERE id = " . substr($this->Db->qstr($this->pais_nacimiento_gs), 1, -1) . " ORDER BY iso, name";
   }
   if ($this->NM_case_insensitive)
   {
       if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_postgres) && strpos($nm_comando, " LIKE ") !== false) {
           $nm_comando = str_replace(array(" LIKE ","#upperI#","#upperF#"), array(" ilike ","",""), $nm_comando);
       }
       if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access)) {
           $nm_comando = str_replace("#upperI#", "UCase(", $nm_comando);
       }
       $nm_comando = str_replace("#upperI#", "Upper(", $nm_comando);
       $nm_comando = str_replace("#upperF#", ")", $nm_comando);
   }
   else
   {
       $nm_comando = str_replace("#upperI#", "", $nm_comando);
       $nm_comando = str_replace("#upperF#", "", $nm_comando);
   }

   $this->fecha_ingreso = $old_value_fecha_ingreso;
   $this->fecha_nacimiento = $old_value_fecha_nacimiento;
   $this->pais = $old_value_pais;
   $this->departamento = $old_value_departamento;
   $this->municipio = $old_value_municipio;
   $this->pais_nacimiento_gs = $old_value_pais_nacimiento_gs;
   $this->dep_nacimiento_gs = $old_value_dep_nacimiento_gs;
   $this->mun_nacimiento_gs = $old_value_mun_nacimiento_gs;
   $this->dscto_pago = $old_value_dscto_pago;
   $this->cupo = $old_value_cupo;
   $this->plazo = $old_value_plazo;
   $this->id_mandante = $old_value_id_mandante;
   $this->admon_aiu = $old_value_admon_aiu;
   $this->imprev_aiu = $old_value_imprev_aiu;
   $this->utilidad_aiu = $old_value_utilidad_aiu;

   if ('' != $this->pais_nacimiento_gs && '' != $this->pais_nacimiento_gs && '' != $this->pais_nacimiento_gs && '' != $this->pais_nacimiento_gs && '' != $this->pais_nacimiento_gs && '' != $this->pais_nacimiento_gs && '' != $this->pais_nacimiento_gs)
   {
   $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_comando;
   $_SESSION['scriptcase']['sc_sql_ult_conexao'] = '';
   if ($nm_comando != "" && $rs = $this->Db->SelectLimit($nm_comando, 10, 0))
   {
       while (!$rs->EOF) 
       { 
              $rs->fields[0] = str_replace(',', '.', $rs->fields[0]);
              $rs->fields[0] = (strpos(strtolower($rs->fields[0]), "e")) ? (float)$rs->fields[0] : $rs->fields[0];
              $rs->fields[0] = (string)$rs->fields[0];
              $aLookup[] = array($rs->fields[0] => $rs->fields[1]);
              $nmgp_def_dados .= $rs->fields[1] . "?#?" ; 
              $nmgp_def_dados .= $rs->fields[0] . "?#?N?@?" ; 
              $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_pacientes_mob']['Lookup_pais_nacimiento_gs'][] = $rs->fields[0];
              $rs->MoveNext() ; 
       } 
       $rs->Close() ; 
   } 
   elseif ($GLOBALS["NM_ERRO_IBASE"] != 1 && $nm_comando != "")  
   {  
       $this->Erro->mensagem(__FILE__, __LINE__, "banco", $this->Ini->Nm_lang['lang_errm_dber'], $this->Db->ErrorMsg()); 
       exit; 
   } 
   }
   $GLOBALS["NM_ERRO_IBASE"] = 0; 
$sAutocompValue = (isset($aLookup[0][$unformatted_value_pais_nacimiento_gs])) ? $aLookup[0][$unformatted_value_pais_nacimiento_gs] : '';
$pais_nacimiento_gs_look = (isset($aLookup[0][$unformatted_value_pais_nacimiento_gs])) ? $aLookup[0][$unformatted_value_pais_nacimiento_gs] : '';
?>
<select id="id_ac_pais_nacimiento_gs" class="scFormObjectOdd sc-ui-autocomp-pais_nacimiento_gs css_pais_nacimiento_gs_obj sc-js-input"><?php if ('' != $unformatted_value_pais_nacimiento_gs) { ?><option value="<?php echo $unformatted_value_pais_nacimiento_gs ?>" selected><?php echo $sAutocompValue ?></option><?php } ?></select></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_pais_nacimiento_gs_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_pais_nacimiento_gs_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['dep_nacimiento_gs']))
    {
        $this->nm_new_label['dep_nacimiento_gs'] = "Departamento Nacimiento";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $dep_nacimiento_gs = $this->dep_nacimiento_gs;
   $sStyleHidden_dep_nacimiento_gs = '';
   if (isset($this->nmgp_cmp_hidden['dep_nacimiento_gs']) && $this->nmgp_cmp_hidden['dep_nacimiento_gs'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['dep_nacimiento_gs']);
       $sStyleHidden_dep_nacimiento_gs = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_dep_nacimiento_gs = 'display: none;';
   $sStyleReadInp_dep_nacimiento_gs = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['dep_nacimiento_gs']) && $this->nmgp_cmp_readonly['dep_nacimiento_gs'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['dep_nacimiento_gs']);
       $sStyleReadLab_dep_nacimiento_gs = '';
       $sStyleReadInp_dep_nacimiento_gs = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['dep_nacimiento_gs']) && $this->nmgp_cmp_hidden['dep_nacimiento_gs'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="dep_nacimiento_gs" value="<?php echo $this->form_encode_input($dep_nacimiento_gs) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_dep_nacimiento_gs_line" id="hidden_field_data_dep_nacimiento_gs" style="<?php echo $sStyleHidden_dep_nacimiento_gs; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_dep_nacimiento_gs_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_dep_nacimiento_gs_label" style=""><span id="id_label_dep_nacimiento_gs"><?php echo $this->nm_new_label['dep_nacimiento_gs']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["dep_nacimiento_gs"]) &&  $this->nmgp_cmp_readonly["dep_nacimiento_gs"] == "on") { 

 ?>
<input type="hidden" name="dep_nacimiento_gs" value="<?php echo $this->form_encode_input($dep_nacimiento_gs) . "\">" . $dep_nacimiento_gs . ""; ?>
<?php } else { ?>

<?php
$aRecData['dep_nacimiento_gs'] = $this->dep_nacimiento_gs;
$aLookup = array();
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_pacientes_mob']['Lookup_dep_nacimiento_gs']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_pacientes_mob']['Lookup_dep_nacimiento_gs'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_pacientes_mob']['Lookup_dep_nacimiento_gs']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_pacientes_mob']['Lookup_dep_nacimiento_gs'] = array(); 
    }

   $old_value_fecha_ingreso = $this->fecha_ingreso;
   $old_value_fecha_nacimiento = $this->fecha_nacimiento;
   $old_value_pais = $this->pais;
   $old_value_departamento = $this->departamento;
   $old_value_municipio = $this->municipio;
   $old_value_pais_nacimiento_gs = $this->pais_nacimiento_gs;
   $old_value_dep_nacimiento_gs = $this->dep_nacimiento_gs;
   $old_value_mun_nacimiento_gs = $this->mun_nacimiento_gs;
   $old_value_dscto_pago = $this->dscto_pago;
   $old_value_cupo = $this->cupo;
   $old_value_plazo = $this->plazo;
   $old_value_id_mandante = $this->id_mandante;
   $old_value_admon_aiu = $this->admon_aiu;
   $old_value_imprev_aiu = $this->imprev_aiu;
   $old_value_utilidad_aiu = $this->utilidad_aiu;
   $this->nm_tira_formatacao();
   $this->nm_converte_datas(false);

   $this->nm_clear_val("dep_nacimiento_gs");

   $unformatted_value_fecha_ingreso = $this->fecha_ingreso;
   $unformatted_value_fecha_nacimiento = $this->fecha_nacimiento;
   $unformatted_value_pais = $this->pais;
   $unformatted_value_departamento = $this->departamento;
   $unformatted_value_municipio = $this->municipio;
   $unformatted_value_pais_nacimiento_gs = $this->pais_nacimiento_gs;
   $unformatted_value_dep_nacimiento_gs = $this->dep_nacimiento_gs;
   $unformatted_value_mun_nacimiento_gs = $this->mun_nacimiento_gs;
   $unformatted_value_dscto_pago = $this->dscto_pago;
   $unformatted_value_cupo = $this->cupo;
   $unformatted_value_plazo = $this->plazo;
   $unformatted_value_id_mandante = $this->id_mandante;
   $unformatted_value_admon_aiu = $this->admon_aiu;
   $unformatted_value_imprev_aiu = $this->imprev_aiu;
   $unformatted_value_utilidad_aiu = $this->utilidad_aiu;

   $impuestos_val_str = "''";
   if (!empty($this->impuestos))
   {
       if (is_array($this->impuestos))
       {
           $Tmp_array = $this->impuestos;
       }
       else
       {
           $Tmp_array = explode(";", $this->impuestos);
       }
       $impuestos_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $impuestos_val_str)
          {
             $impuestos_val_str .= ", ";
          }
          $impuestos_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $obligaciones_val_str = "''";
   if (!empty($this->obligaciones))
   {
       if (is_array($this->obligaciones))
       {
           $Tmp_array = $this->obligaciones;
       }
       else
       {
           $Tmp_array = explode(";", $this->obligaciones);
       }
       $obligaciones_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $obligaciones_val_str)
          {
             $obligaciones_val_str .= ", ";
          }
          $obligaciones_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $tributos_val_str = "''";
   if (!empty($this->tributos))
   {
       if (is_array($this->tributos))
       {
           $Tmp_array = $this->tributos;
       }
       else
       {
           $Tmp_array = explode(";", $this->tributos);
       }
       $tributos_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $tributos_val_str)
          {
             $tributos_val_str .= ", ";
          }
          $tributos_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $nm_comando = "SELECT iddepartamento, nombre FROM departamento WHERE iddepartamento = " . substr($this->Db->qstr($this->dep_nacimiento_gs), 1, -1) . " ORDER BY nombre";
   if ($this->NM_case_insensitive)
   {
       if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_postgres) && strpos($nm_comando, " LIKE ") !== false) {
           $nm_comando = str_replace(array(" LIKE ","#upperI#","#upperF#"), array(" ilike ","",""), $nm_comando);
       }
       if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access)) {
           $nm_comando = str_replace("#upperI#", "UCase(", $nm_comando);
       }
       $nm_comando = str_replace("#upperI#", "Upper(", $nm_comando);
       $nm_comando = str_replace("#upperF#", ")", $nm_comando);
   }
   else
   {
       $nm_comando = str_replace("#upperI#", "", $nm_comando);
       $nm_comando = str_replace("#upperF#", "", $nm_comando);
   }

   $this->fecha_ingreso = $old_value_fecha_ingreso;
   $this->fecha_nacimiento = $old_value_fecha_nacimiento;
   $this->pais = $old_value_pais;
   $this->departamento = $old_value_departamento;
   $this->municipio = $old_value_municipio;
   $this->pais_nacimiento_gs = $old_value_pais_nacimiento_gs;
   $this->dep_nacimiento_gs = $old_value_dep_nacimiento_gs;
   $this->mun_nacimiento_gs = $old_value_mun_nacimiento_gs;
   $this->dscto_pago = $old_value_dscto_pago;
   $this->cupo = $old_value_cupo;
   $this->plazo = $old_value_plazo;
   $this->id_mandante = $old_value_id_mandante;
   $this->admon_aiu = $old_value_admon_aiu;
   $this->imprev_aiu = $old_value_imprev_aiu;
   $this->utilidad_aiu = $old_value_utilidad_aiu;

   if ('' != $this->dep_nacimiento_gs)
   {
   $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_comando;
   $_SESSION['scriptcase']['sc_sql_ult_conexao'] = '';
   if ($nm_comando != "" && $rs = $this->Db->SelectLimit($nm_comando, 10, 0))
   {
       while (!$rs->EOF) 
       { 
              $rs->fields[0] = str_replace(',', '.', $rs->fields[0]);
              $rs->fields[0] = (strpos(strtolower($rs->fields[0]), "e")) ? (float)$rs->fields[0] : $rs->fields[0];
              $rs->fields[0] = (string)$rs->fields[0];
              $aLookup[] = array($rs->fields[0] => $rs->fields[1]);
              $nmgp_def_dados .= $rs->fields[1] . "?#?" ; 
              $nmgp_def_dados .= $rs->fields[0] . "?#?N?@?" ; 
              $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_pacientes_mob']['Lookup_dep_nacimiento_gs'][] = $rs->fields[0];
              $rs->MoveNext() ; 
       } 
       $rs->Close() ; 
   } 
   elseif ($GLOBALS["NM_ERRO_IBASE"] != 1 && $nm_comando != "")  
   {  
       $this->Erro->mensagem(__FILE__, __LINE__, "banco", $this->Ini->Nm_lang['lang_errm_dber'], $this->Db->ErrorMsg()); 
       exit; 
   } 
   }
   $GLOBALS["NM_ERRO_IBASE"] = 0; 
$sAutocompValue = (isset($aLookup[0][$unformatted_value_dep_nacimiento_gs])) ? $aLookup[0][$unformatted_value_dep_nacimiento_gs] : $this->dep_nacimiento_gs;
$dep_nacimiento_gs_look = (isset($aLookup[0][$unformatted_value_dep_nacimiento_gs])) ? $aLookup[0][$unformatted_value_dep_nacimiento_gs] : $this->dep_nacimiento_gs;
?>
<span id="id_read_on_dep_nacimiento_gs" class="sc-ui-readonly-dep_nacimiento_gs css_dep_nacimiento_gs_line" style="<?php echo $sStyleReadLab_dep_nacimiento_gs; ?>"><?php echo $this->form_format_readonly("dep_nacimiento_gs", str_replace("<", "&lt;", $dep_nacimiento_gs_look)); ?></span><span id="id_read_off_dep_nacimiento_gs" class="css_read_off_dep_nacimiento_gs<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_dep_nacimiento_gs; ?>">
 <input class="sc-js-input scFormObjectOdd css_dep_nacimiento_gs_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="display: none;" id="id_sc_field_dep_nacimiento_gs" type=text name="dep_nacimiento_gs" value="<?php echo $this->form_encode_input($dep_nacimiento_gs) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=11"; } ?> style="display: none" alt="{datatype: 'integer', maxLength: 11, thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['dep_nacimiento_gs']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['dep_nacimiento_gs']['symbol_fmt']; ?>, allowNegative: false, onlyNegative: false, negativePos: <?php echo (4 == $this->field_config['dep_nacimiento_gs']['format_neg'] ? "'suffix'" : "'prefix'") ?>, alignment: 'left', enterTab: true, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" >
<?php
$aRecData['dep_nacimiento_gs'] = $this->dep_nacimiento_gs;
$aLookup = array();
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_pacientes_mob']['Lookup_dep_nacimiento_gs']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_pacientes_mob']['Lookup_dep_nacimiento_gs'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_pacientes_mob']['Lookup_dep_nacimiento_gs']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_pacientes_mob']['Lookup_dep_nacimiento_gs'] = array(); 
    }

   $old_value_fecha_ingreso = $this->fecha_ingreso;
   $old_value_fecha_nacimiento = $this->fecha_nacimiento;
   $old_value_pais = $this->pais;
   $old_value_departamento = $this->departamento;
   $old_value_municipio = $this->municipio;
   $old_value_pais_nacimiento_gs = $this->pais_nacimiento_gs;
   $old_value_dep_nacimiento_gs = $this->dep_nacimiento_gs;
   $old_value_mun_nacimiento_gs = $this->mun_nacimiento_gs;
   $old_value_dscto_pago = $this->dscto_pago;
   $old_value_cupo = $this->cupo;
   $old_value_plazo = $this->plazo;
   $old_value_id_mandante = $this->id_mandante;
   $old_value_admon_aiu = $this->admon_aiu;
   $old_value_imprev_aiu = $this->imprev_aiu;
   $old_value_utilidad_aiu = $this->utilidad_aiu;
   $this->nm_tira_formatacao();
   $this->nm_converte_datas(false);

   $this->nm_clear_val("dep_nacimiento_gs");

   $unformatted_value_fecha_ingreso = $this->fecha_ingreso;
   $unformatted_value_fecha_nacimiento = $this->fecha_nacimiento;
   $unformatted_value_pais = $this->pais;
   $unformatted_value_departamento = $this->departamento;
   $unformatted_value_municipio = $this->municipio;
   $unformatted_value_pais_nacimiento_gs = $this->pais_nacimiento_gs;
   $unformatted_value_dep_nacimiento_gs = $this->dep_nacimiento_gs;
   $unformatted_value_mun_nacimiento_gs = $this->mun_nacimiento_gs;
   $unformatted_value_dscto_pago = $this->dscto_pago;
   $unformatted_value_cupo = $this->cupo;
   $unformatted_value_plazo = $this->plazo;
   $unformatted_value_id_mandante = $this->id_mandante;
   $unformatted_value_admon_aiu = $this->admon_aiu;
   $unformatted_value_imprev_aiu = $this->imprev_aiu;
   $unformatted_value_utilidad_aiu = $this->utilidad_aiu;

   $impuestos_val_str = "''";
   if (!empty($this->impuestos))
   {
       if (is_array($this->impuestos))
       {
           $Tmp_array = $this->impuestos;
       }
       else
       {
           $Tmp_array = explode(";", $this->impuestos);
       }
       $impuestos_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $impuestos_val_str)
          {
             $impuestos_val_str .= ", ";
          }
          $impuestos_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $obligaciones_val_str = "''";
   if (!empty($this->obligaciones))
   {
       if (is_array($this->obligaciones))
       {
           $Tmp_array = $this->obligaciones;
       }
       else
       {
           $Tmp_array = explode(";", $this->obligaciones);
       }
       $obligaciones_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $obligaciones_val_str)
          {
             $obligaciones_val_str .= ", ";
          }
          $obligaciones_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $tributos_val_str = "''";
   if (!empty($this->tributos))
   {
       if (is_array($this->tributos))
       {
           $Tmp_array = $this->tributos;
       }
       else
       {
           $Tmp_array = explode(";", $this->tributos);
       }
       $tributos_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $tributos_val_str)
          {
             $tributos_val_str .= ", ";
          }
          $tributos_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $nm_comando = "SELECT iddepartamento, nombre FROM departamento WHERE iddepartamento = " . substr($this->Db->qstr($this->dep_nacimiento_gs), 1, -1) . " ORDER BY nombre";
   if ($this->NM_case_insensitive)
   {
       if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_postgres) && strpos($nm_comando, " LIKE ") !== false) {
           $nm_comando = str_replace(array(" LIKE ","#upperI#","#upperF#"), array(" ilike ","",""), $nm_comando);
       }
       if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access)) {
           $nm_comando = str_replace("#upperI#", "UCase(", $nm_comando);
       }
       $nm_comando = str_replace("#upperI#", "Upper(", $nm_comando);
       $nm_comando = str_replace("#upperF#", ")", $nm_comando);
   }
   else
   {
       $nm_comando = str_replace("#upperI#", "", $nm_comando);
       $nm_comando = str_replace("#upperF#", "", $nm_comando);
   }

   $this->fecha_ingreso = $old_value_fecha_ingreso;
   $this->fecha_nacimiento = $old_value_fecha_nacimiento;
   $this->pais = $old_value_pais;
   $this->departamento = $old_value_departamento;
   $this->municipio = $old_value_municipio;
   $this->pais_nacimiento_gs = $old_value_pais_nacimiento_gs;
   $this->dep_nacimiento_gs = $old_value_dep_nacimiento_gs;
   $this->mun_nacimiento_gs = $old_value_mun_nacimiento_gs;
   $this->dscto_pago = $old_value_dscto_pago;
   $this->cupo = $old_value_cupo;
   $this->plazo = $old_value_plazo;
   $this->id_mandante = $old_value_id_mandante;
   $this->admon_aiu = $old_value_admon_aiu;
   $this->imprev_aiu = $old_value_imprev_aiu;
   $this->utilidad_aiu = $old_value_utilidad_aiu;

   if ('' != $this->dep_nacimiento_gs)
   {
   $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_comando;
   $_SESSION['scriptcase']['sc_sql_ult_conexao'] = '';
   if ($nm_comando != "" && $rs = $this->Db->SelectLimit($nm_comando, 10, 0))
   {
       while (!$rs->EOF) 
       { 
              $rs->fields[0] = str_replace(',', '.', $rs->fields[0]);
              $rs->fields[0] = (strpos(strtolower($rs->fields[0]), "e")) ? (float)$rs->fields[0] : $rs->fields[0];
              $rs->fields[0] = (string)$rs->fields[0];
              $aLookup[] = array($rs->fields[0] => $rs->fields[1]);
              $nmgp_def_dados .= $rs->fields[1] . "?#?" ; 
              $nmgp_def_dados .= $rs->fields[0] . "?#?N?@?" ; 
              $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_pacientes_mob']['Lookup_dep_nacimiento_gs'][] = $rs->fields[0];
              $rs->MoveNext() ; 
       } 
       $rs->Close() ; 
   } 
   elseif ($GLOBALS["NM_ERRO_IBASE"] != 1 && $nm_comando != "")  
   {  
       $this->Erro->mensagem(__FILE__, __LINE__, "banco", $this->Ini->Nm_lang['lang_errm_dber'], $this->Db->ErrorMsg()); 
       exit; 
   } 
   }
   $GLOBALS["NM_ERRO_IBASE"] = 0; 
$sAutocompValue = (isset($aLookup[0][$unformatted_value_dep_nacimiento_gs])) ? $aLookup[0][$unformatted_value_dep_nacimiento_gs] : '';
$dep_nacimiento_gs_look = (isset($aLookup[0][$unformatted_value_dep_nacimiento_gs])) ? $aLookup[0][$unformatted_value_dep_nacimiento_gs] : '';
?>
<select id="id_ac_dep_nacimiento_gs" class="scFormObjectOdd sc-ui-autocomp-dep_nacimiento_gs css_dep_nacimiento_gs_obj sc-js-input"><?php if ('' != $unformatted_value_dep_nacimiento_gs) { ?><option value="<?php echo $unformatted_value_dep_nacimiento_gs ?>" selected><?php echo $sAutocompValue ?></option><?php } ?></select></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_dep_nacimiento_gs_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_dep_nacimiento_gs_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['mun_nacimiento_gs']))
    {
        $this->nm_new_label['mun_nacimiento_gs'] = "Municipio Nacimiento";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $mun_nacimiento_gs = $this->mun_nacimiento_gs;
   $sStyleHidden_mun_nacimiento_gs = '';
   if (isset($this->nmgp_cmp_hidden['mun_nacimiento_gs']) && $this->nmgp_cmp_hidden['mun_nacimiento_gs'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['mun_nacimiento_gs']);
       $sStyleHidden_mun_nacimiento_gs = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_mun_nacimiento_gs = 'display: none;';
   $sStyleReadInp_mun_nacimiento_gs = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['mun_nacimiento_gs']) && $this->nmgp_cmp_readonly['mun_nacimiento_gs'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['mun_nacimiento_gs']);
       $sStyleReadLab_mun_nacimiento_gs = '';
       $sStyleReadInp_mun_nacimiento_gs = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['mun_nacimiento_gs']) && $this->nmgp_cmp_hidden['mun_nacimiento_gs'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="mun_nacimiento_gs" value="<?php echo $this->form_encode_input($mun_nacimiento_gs) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_mun_nacimiento_gs_line" id="hidden_field_data_mun_nacimiento_gs" style="<?php echo $sStyleHidden_mun_nacimiento_gs; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_mun_nacimiento_gs_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_mun_nacimiento_gs_label" style=""><span id="id_label_mun_nacimiento_gs"><?php echo $this->nm_new_label['mun_nacimiento_gs']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["mun_nacimiento_gs"]) &&  $this->nmgp_cmp_readonly["mun_nacimiento_gs"] == "on") { 

 ?>
<input type="hidden" name="mun_nacimiento_gs" value="<?php echo $this->form_encode_input($mun_nacimiento_gs) . "\">" . $mun_nacimiento_gs . ""; ?>
<?php } else { ?>

<?php
$aRecData['mun_nacimiento_gs'] = $this->mun_nacimiento_gs;
$aLookup = array();
if ($this->dep_nacimiento_gs != "")
{ 
   $this->nm_clear_val("dep_nacimiento_gs");
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_pacientes_mob']['Lookup_mun_nacimiento_gs']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_pacientes_mob']['Lookup_mun_nacimiento_gs'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_pacientes_mob']['Lookup_mun_nacimiento_gs']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_pacientes_mob']['Lookup_mun_nacimiento_gs'] = array(); 
    }

   $old_value_fecha_ingreso = $this->fecha_ingreso;
   $old_value_fecha_nacimiento = $this->fecha_nacimiento;
   $old_value_pais = $this->pais;
   $old_value_departamento = $this->departamento;
   $old_value_municipio = $this->municipio;
   $old_value_pais_nacimiento_gs = $this->pais_nacimiento_gs;
   $old_value_dep_nacimiento_gs = $this->dep_nacimiento_gs;
   $old_value_mun_nacimiento_gs = $this->mun_nacimiento_gs;
   $old_value_dscto_pago = $this->dscto_pago;
   $old_value_cupo = $this->cupo;
   $old_value_plazo = $this->plazo;
   $old_value_id_mandante = $this->id_mandante;
   $old_value_admon_aiu = $this->admon_aiu;
   $old_value_imprev_aiu = $this->imprev_aiu;
   $old_value_utilidad_aiu = $this->utilidad_aiu;
   $this->nm_tira_formatacao();
   $this->nm_converte_datas(false);

   $this->nm_clear_val("mun_nacimiento_gs");

   $unformatted_value_fecha_ingreso = $this->fecha_ingreso;
   $unformatted_value_fecha_nacimiento = $this->fecha_nacimiento;
   $unformatted_value_pais = $this->pais;
   $unformatted_value_departamento = $this->departamento;
   $unformatted_value_municipio = $this->municipio;
   $unformatted_value_pais_nacimiento_gs = $this->pais_nacimiento_gs;
   $unformatted_value_dep_nacimiento_gs = $this->dep_nacimiento_gs;
   $unformatted_value_mun_nacimiento_gs = $this->mun_nacimiento_gs;
   $unformatted_value_dscto_pago = $this->dscto_pago;
   $unformatted_value_cupo = $this->cupo;
   $unformatted_value_plazo = $this->plazo;
   $unformatted_value_id_mandante = $this->id_mandante;
   $unformatted_value_admon_aiu = $this->admon_aiu;
   $unformatted_value_imprev_aiu = $this->imprev_aiu;
   $unformatted_value_utilidad_aiu = $this->utilidad_aiu;

   $nm_comando = "SELECT idmunicipios, nombremunicipio FROM municipio WHERE (iddepartamento=$this->dep_nacimiento_gs) AND idmunicipios = " . substr($this->Db->qstr($this->mun_nacimiento_gs), 1, -1) . " ORDER BY nombremunicipio";
   if ($this->NM_case_insensitive)
   {
       if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_postgres) && strpos($nm_comando, " LIKE ") !== false) {
           $nm_comando = str_replace(array(" LIKE ","#upperI#","#upperF#"), array(" ilike ","",""), $nm_comando);
       }
       if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access)) {
           $nm_comando = str_replace("#upperI#", "UCase(", $nm_comando);
       }
       $nm_comando = str_replace("#upperI#", "Upper(", $nm_comando);
       $nm_comando = str_replace("#upperF#", ")", $nm_comando);
   }
   else
   {
       $nm_comando = str_replace("#upperI#", "", $nm_comando);
       $nm_comando = str_replace("#upperF#", "", $nm_comando);
   }

   $this->fecha_ingreso = $old_value_fecha_ingreso;
   $this->fecha_nacimiento = $old_value_fecha_nacimiento;
   $this->pais = $old_value_pais;
   $this->departamento = $old_value_departamento;
   $this->municipio = $old_value_municipio;
   $this->pais_nacimiento_gs = $old_value_pais_nacimiento_gs;
   $this->dep_nacimiento_gs = $old_value_dep_nacimiento_gs;
   $this->mun_nacimiento_gs = $old_value_mun_nacimiento_gs;
   $this->dscto_pago = $old_value_dscto_pago;
   $this->cupo = $old_value_cupo;
   $this->plazo = $old_value_plazo;
   $this->id_mandante = $old_value_id_mandante;
   $this->admon_aiu = $old_value_admon_aiu;
   $this->imprev_aiu = $old_value_imprev_aiu;
   $this->utilidad_aiu = $old_value_utilidad_aiu;

   if ('' != $this->mun_nacimiento_gs)
   {
   $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_comando;
   $_SESSION['scriptcase']['sc_sql_ult_conexao'] = '';
   if ($nm_comando != "" && $rs = $this->Db->SelectLimit($nm_comando, 10, 0))
   {
       while (!$rs->EOF) 
       { 
              $rs->fields[0] = str_replace(',', '.', $rs->fields[0]);
              $rs->fields[0] = (strpos(strtolower($rs->fields[0]), "e")) ? (float)$rs->fields[0] : $rs->fields[0];
              $rs->fields[0] = (string)$rs->fields[0];
              $aLookup[] = array($rs->fields[0] => $rs->fields[1]);
              $nmgp_def_dados .= $rs->fields[1] . "?#?" ; 
              $nmgp_def_dados .= $rs->fields[0] . "?#?N?@?" ; 
              $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_pacientes_mob']['Lookup_mun_nacimiento_gs'][] = $rs->fields[0];
              $rs->MoveNext() ; 
       } 
       $rs->Close() ; 
   } 
   elseif ($GLOBALS["NM_ERRO_IBASE"] != 1 && $nm_comando != "")  
   {  
       $this->Erro->mensagem(__FILE__, __LINE__, "banco", $this->Ini->Nm_lang['lang_errm_dber'], $this->Db->ErrorMsg()); 
       exit; 
   } 
   }
   $GLOBALS["NM_ERRO_IBASE"] = 0; 
} 
$sAutocompValue = (isset($aLookup[0][$unformatted_value_mun_nacimiento_gs])) ? $aLookup[0][$unformatted_value_mun_nacimiento_gs] : $this->mun_nacimiento_gs;
$mun_nacimiento_gs_look = (isset($aLookup[0][$unformatted_value_mun_nacimiento_gs])) ? $aLookup[0][$unformatted_value_mun_nacimiento_gs] : $this->mun_nacimiento_gs;
?>
<span id="id_read_on_mun_nacimiento_gs" class="sc-ui-readonly-mun_nacimiento_gs css_mun_nacimiento_gs_line" style="<?php echo $sStyleReadLab_mun_nacimiento_gs; ?>"><?php echo $this->form_format_readonly("mun_nacimiento_gs", str_replace("<", "&lt;", $mun_nacimiento_gs_look)); ?></span><span id="id_read_off_mun_nacimiento_gs" class="css_read_off_mun_nacimiento_gs<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_mun_nacimiento_gs; ?>">
 <input class="sc-js-input scFormObjectOdd css_mun_nacimiento_gs_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="display: none;" id="id_sc_field_mun_nacimiento_gs" type=text name="mun_nacimiento_gs" value="<?php echo $this->form_encode_input($mun_nacimiento_gs) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=11"; } ?> style="display: none" alt="{datatype: 'integer', maxLength: 11, thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['mun_nacimiento_gs']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['mun_nacimiento_gs']['symbol_fmt']; ?>, allowNegative: false, onlyNegative: false, negativePos: <?php echo (4 == $this->field_config['mun_nacimiento_gs']['format_neg'] ? "'suffix'" : "'prefix'") ?>, alignment: 'left', enterTab: true, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" >
<?php
$aRecData['mun_nacimiento_gs'] = $this->mun_nacimiento_gs;
$aLookup = array();
if ($this->dep_nacimiento_gs != "")
{ 
   $this->nm_clear_val("dep_nacimiento_gs");
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_pacientes_mob']['Lookup_mun_nacimiento_gs']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_pacientes_mob']['Lookup_mun_nacimiento_gs'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_pacientes_mob']['Lookup_mun_nacimiento_gs']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_pacientes_mob']['Lookup_mun_nacimiento_gs'] = array(); 
    }

   $old_value_fecha_ingreso = $this->fecha_ingreso;
   $old_value_fecha_nacimiento = $this->fecha_nacimiento;
   $old_value_pais = $this->pais;
   $old_value_departamento = $this->departamento;
   $old_value_municipio = $this->municipio;
   $old_value_pais_nacimiento_gs = $this->pais_nacimiento_gs;
   $old_value_dep_nacimiento_gs = $this->dep_nacimiento_gs;
   $old_value_mun_nacimiento_gs = $this->mun_nacimiento_gs;
   $old_value_dscto_pago = $this->dscto_pago;
   $old_value_cupo = $this->cupo;
   $old_value_plazo = $this->plazo;
   $old_value_id_mandante = $this->id_mandante;
   $old_value_admon_aiu = $this->admon_aiu;
   $old_value_imprev_aiu = $this->imprev_aiu;
   $old_value_utilidad_aiu = $this->utilidad_aiu;
   $this->nm_tira_formatacao();
   $this->nm_converte_datas(false);

   $this->nm_clear_val("mun_nacimiento_gs");

   $unformatted_value_fecha_ingreso = $this->fecha_ingreso;
   $unformatted_value_fecha_nacimiento = $this->fecha_nacimiento;
   $unformatted_value_pais = $this->pais;
   $unformatted_value_departamento = $this->departamento;
   $unformatted_value_municipio = $this->municipio;
   $unformatted_value_pais_nacimiento_gs = $this->pais_nacimiento_gs;
   $unformatted_value_dep_nacimiento_gs = $this->dep_nacimiento_gs;
   $unformatted_value_mun_nacimiento_gs = $this->mun_nacimiento_gs;
   $unformatted_value_dscto_pago = $this->dscto_pago;
   $unformatted_value_cupo = $this->cupo;
   $unformatted_value_plazo = $this->plazo;
   $unformatted_value_id_mandante = $this->id_mandante;
   $unformatted_value_admon_aiu = $this->admon_aiu;
   $unformatted_value_imprev_aiu = $this->imprev_aiu;
   $unformatted_value_utilidad_aiu = $this->utilidad_aiu;

   $nm_comando = "SELECT idmunicipios, nombremunicipio FROM municipio WHERE (iddepartamento=$this->dep_nacimiento_gs) AND idmunicipios = " . substr($this->Db->qstr($this->mun_nacimiento_gs), 1, -1) . " ORDER BY nombremunicipio";
   if ($this->NM_case_insensitive)
   {
       if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_postgres) && strpos($nm_comando, " LIKE ") !== false) {
           $nm_comando = str_replace(array(" LIKE ","#upperI#","#upperF#"), array(" ilike ","",""), $nm_comando);
       }
       if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access)) {
           $nm_comando = str_replace("#upperI#", "UCase(", $nm_comando);
       }
       $nm_comando = str_replace("#upperI#", "Upper(", $nm_comando);
       $nm_comando = str_replace("#upperF#", ")", $nm_comando);
   }
   else
   {
       $nm_comando = str_replace("#upperI#", "", $nm_comando);
       $nm_comando = str_replace("#upperF#", "", $nm_comando);
   }

   $this->fecha_ingreso = $old_value_fecha_ingreso;
   $this->fecha_nacimiento = $old_value_fecha_nacimiento;
   $this->pais = $old_value_pais;
   $this->departamento = $old_value_departamento;
   $this->municipio = $old_value_municipio;
   $this->pais_nacimiento_gs = $old_value_pais_nacimiento_gs;
   $this->dep_nacimiento_gs = $old_value_dep_nacimiento_gs;
   $this->mun_nacimiento_gs = $old_value_mun_nacimiento_gs;
   $this->dscto_pago = $old_value_dscto_pago;
   $this->cupo = $old_value_cupo;
   $this->plazo = $old_value_plazo;
   $this->id_mandante = $old_value_id_mandante;
   $this->admon_aiu = $old_value_admon_aiu;
   $this->imprev_aiu = $old_value_imprev_aiu;
   $this->utilidad_aiu = $old_value_utilidad_aiu;

   if ('' != $this->mun_nacimiento_gs)
   {
   $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_comando;
   $_SESSION['scriptcase']['sc_sql_ult_conexao'] = '';
   if ($nm_comando != "" && $rs = $this->Db->SelectLimit($nm_comando, 10, 0))
   {
       while (!$rs->EOF) 
       { 
              $rs->fields[0] = str_replace(',', '.', $rs->fields[0]);
              $rs->fields[0] = (strpos(strtolower($rs->fields[0]), "e")) ? (float)$rs->fields[0] : $rs->fields[0];
              $rs->fields[0] = (string)$rs->fields[0];
              $aLookup[] = array($rs->fields[0] => $rs->fields[1]);
              $nmgp_def_dados .= $rs->fields[1] . "?#?" ; 
              $nmgp_def_dados .= $rs->fields[0] . "?#?N?@?" ; 
              $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_pacientes_mob']['Lookup_mun_nacimiento_gs'][] = $rs->fields[0];
              $rs->MoveNext() ; 
       } 
       $rs->Close() ; 
   } 
   elseif ($GLOBALS["NM_ERRO_IBASE"] != 1 && $nm_comando != "")  
   {  
       $this->Erro->mensagem(__FILE__, __LINE__, "banco", $this->Ini->Nm_lang['lang_errm_dber'], $this->Db->ErrorMsg()); 
       exit; 
   } 
   }
   $GLOBALS["NM_ERRO_IBASE"] = 0; 
} 
$sAutocompValue = (isset($aLookup[0][$unformatted_value_mun_nacimiento_gs])) ? $aLookup[0][$unformatted_value_mun_nacimiento_gs] : '';
$mun_nacimiento_gs_look = (isset($aLookup[0][$unformatted_value_mun_nacimiento_gs])) ? $aLookup[0][$unformatted_value_mun_nacimiento_gs] : '';
?>
<select id="id_ac_mun_nacimiento_gs" class="scFormObjectOdd sc-ui-autocomp-mun_nacimiento_gs css_mun_nacimiento_gs_obj sc-js-input"><?php if ('' != $unformatted_value_mun_nacimiento_gs) { ?><option value="<?php echo $unformatted_value_mun_nacimiento_gs ?>" selected><?php echo $sAutocompValue ?></option><?php } ?></select></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_mun_nacimiento_gs_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_mun_nacimiento_gs_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
   if (!isset($this->nm_new_label['nivel_estudio_gs']))
   {
       $this->nm_new_label['nivel_estudio_gs'] = "Nivel Estudios";
   }
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $nivel_estudio_gs = $this->nivel_estudio_gs;
   $sStyleHidden_nivel_estudio_gs = '';
   if (isset($this->nmgp_cmp_hidden['nivel_estudio_gs']) && $this->nmgp_cmp_hidden['nivel_estudio_gs'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['nivel_estudio_gs']);
       $sStyleHidden_nivel_estudio_gs = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_nivel_estudio_gs = 'display: none;';
   $sStyleReadInp_nivel_estudio_gs = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['nivel_estudio_gs']) && $this->nmgp_cmp_readonly['nivel_estudio_gs'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['nivel_estudio_gs']);
       $sStyleReadLab_nivel_estudio_gs = '';
       $sStyleReadInp_nivel_estudio_gs = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['nivel_estudio_gs']) && $this->nmgp_cmp_hidden['nivel_estudio_gs'] == 'off') { $sc_hidden_yes++; ?>
<input type=hidden name="nivel_estudio_gs" value="<?php echo $this->form_encode_input($this->nivel_estudio_gs) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_nivel_estudio_gs_line" id="hidden_field_data_nivel_estudio_gs" style="<?php echo $sStyleHidden_nivel_estudio_gs; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_nivel_estudio_gs_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_nivel_estudio_gs_label" style=""><span id="id_label_nivel_estudio_gs"><?php echo $this->nm_new_label['nivel_estudio_gs']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["nivel_estudio_gs"]) &&  $this->nmgp_cmp_readonly["nivel_estudio_gs"] == "on") { 
 
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_pacientes_mob']['Lookup_nivel_estudio_gs']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_pacientes_mob']['Lookup_nivel_estudio_gs'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_pacientes_mob']['Lookup_nivel_estudio_gs']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_pacientes_mob']['Lookup_nivel_estudio_gs'] = array(); 
}
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_pacientes_mob']['Lookup_nivel_estudio_gs']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_pacientes_mob']['Lookup_nivel_estudio_gs'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_pacientes_mob']['Lookup_nivel_estudio_gs']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_pacientes_mob']['Lookup_nivel_estudio_gs'] = array(); 
    }

   $old_value_fecha_ingreso = $this->fecha_ingreso;
   $old_value_fecha_nacimiento = $this->fecha_nacimiento;
   $old_value_pais = $this->pais;
   $old_value_departamento = $this->departamento;
   $old_value_municipio = $this->municipio;
   $old_value_pais_nacimiento_gs = $this->pais_nacimiento_gs;
   $old_value_dep_nacimiento_gs = $this->dep_nacimiento_gs;
   $old_value_mun_nacimiento_gs = $this->mun_nacimiento_gs;
   $old_value_dscto_pago = $this->dscto_pago;
   $old_value_cupo = $this->cupo;
   $old_value_plazo = $this->plazo;
   $old_value_id_mandante = $this->id_mandante;
   $old_value_admon_aiu = $this->admon_aiu;
   $old_value_imprev_aiu = $this->imprev_aiu;
   $old_value_utilidad_aiu = $this->utilidad_aiu;
   $this->nm_tira_formatacao();
   $this->nm_converte_datas(false);


   $unformatted_value_fecha_ingreso = $this->fecha_ingreso;
   $unformatted_value_fecha_nacimiento = $this->fecha_nacimiento;
   $unformatted_value_pais = $this->pais;
   $unformatted_value_departamento = $this->departamento;
   $unformatted_value_municipio = $this->municipio;
   $unformatted_value_pais_nacimiento_gs = $this->pais_nacimiento_gs;
   $unformatted_value_dep_nacimiento_gs = $this->dep_nacimiento_gs;
   $unformatted_value_mun_nacimiento_gs = $this->mun_nacimiento_gs;
   $unformatted_value_dscto_pago = $this->dscto_pago;
   $unformatted_value_cupo = $this->cupo;
   $unformatted_value_plazo = $this->plazo;
   $unformatted_value_id_mandante = $this->id_mandante;
   $unformatted_value_admon_aiu = $this->admon_aiu;
   $unformatted_value_imprev_aiu = $this->imprev_aiu;
   $unformatted_value_utilidad_aiu = $this->utilidad_aiu;

   $impuestos_val_str = "''";
   if (!empty($this->impuestos))
   {
       if (is_array($this->impuestos))
       {
           $Tmp_array = $this->impuestos;
       }
       else
       {
           $Tmp_array = explode(";", $this->impuestos);
       }
       $impuestos_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $impuestos_val_str)
          {
             $impuestos_val_str .= ", ";
          }
          $impuestos_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $obligaciones_val_str = "''";
   if (!empty($this->obligaciones))
   {
       if (is_array($this->obligaciones))
       {
           $Tmp_array = $this->obligaciones;
       }
       else
       {
           $Tmp_array = explode(";", $this->obligaciones);
       }
       $obligaciones_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $obligaciones_val_str)
          {
             $obligaciones_val_str .= ", ";
          }
          $obligaciones_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $tributos_val_str = "''";
   if (!empty($this->tributos))
   {
       if (is_array($this->tributos))
       {
           $Tmp_array = $this->tributos;
       }
       else
       {
           $Tmp_array = explode(";", $this->tributos);
       }
       $tributos_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $tributos_val_str)
          {
             $tributos_val_str .= ", ";
          }
          $tributos_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $nm_comando = "SELECT id_educacion, nivel  FROM gs_list_educacion  ORDER BY id_educacion";

   $this->fecha_ingreso = $old_value_fecha_ingreso;
   $this->fecha_nacimiento = $old_value_fecha_nacimiento;
   $this->pais = $old_value_pais;
   $this->departamento = $old_value_departamento;
   $this->municipio = $old_value_municipio;
   $this->pais_nacimiento_gs = $old_value_pais_nacimiento_gs;
   $this->dep_nacimiento_gs = $old_value_dep_nacimiento_gs;
   $this->mun_nacimiento_gs = $old_value_mun_nacimiento_gs;
   $this->dscto_pago = $old_value_dscto_pago;
   $this->cupo = $old_value_cupo;
   $this->plazo = $old_value_plazo;
   $this->id_mandante = $old_value_id_mandante;
   $this->admon_aiu = $old_value_admon_aiu;
   $this->imprev_aiu = $old_value_imprev_aiu;
   $this->utilidad_aiu = $old_value_utilidad_aiu;

   $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_comando;
   $_SESSION['scriptcase']['sc_sql_ult_conexao'] = '';
   if ($nm_comando != "" && $rs = $this->Db->Execute($nm_comando))
   {
       while (!$rs->EOF) 
       { 
              $rs->fields[0] = str_replace(',', '.', $rs->fields[0]);
              $rs->fields[0] = (strpos(strtolower($rs->fields[0]), "e")) ? (float)$rs->fields[0] : $rs->fields[0];
              $rs->fields[0] = (string)$rs->fields[0];
              $nmgp_def_dados .= $rs->fields[1] . "?#?" ; 
              $nmgp_def_dados .= $rs->fields[0] . "?#?N?@?" ; 
              $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_pacientes_mob']['Lookup_nivel_estudio_gs'][] = $rs->fields[0];
              $rs->MoveNext() ; 
       } 
       $rs->Close() ; 
   } 
   elseif ($GLOBALS["NM_ERRO_IBASE"] != 1 && $nm_comando != "")  
   {  
       $this->Erro->mensagem(__FILE__, __LINE__, "banco", $this->Ini->Nm_lang['lang_errm_dber'], $this->Db->ErrorMsg()); 
       exit; 
   } 
   $GLOBALS["NM_ERRO_IBASE"] = 0; 
   $x = 0; 
   $nivel_estudio_gs_look = ""; 
   $todox = str_replace("?#?@?#?", "?#?@ ?#?", trim($nmgp_def_dados)) ; 
   $todo  = explode("?@?", $todox) ; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->nivel_estudio_gs_1))
          {
              foreach ($this->nivel_estudio_gs_1 as $tmp_nivel_estudio_gs)
              {
                  if (trim($tmp_nivel_estudio_gs) === trim($cadaselect[1])) { $nivel_estudio_gs_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->nivel_estudio_gs) === trim($cadaselect[1])) { $nivel_estudio_gs_look .= $cadaselect[0]; } 
          $x++; 
   }

?>
<input type="hidden" name="nivel_estudio_gs" value="<?php echo $this->form_encode_input($nivel_estudio_gs) . "\">" . $nivel_estudio_gs_look . ""; ?>
<?php } else { ?>
<?php
   $todo = $this->Form_lookup_nivel_estudio_gs();
   $x = 0 ; 
   $nivel_estudio_gs_look = ""; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->nivel_estudio_gs_1))
          {
              foreach ($this->nivel_estudio_gs_1 as $tmp_nivel_estudio_gs)
              {
                  if (trim($tmp_nivel_estudio_gs) === trim($cadaselect[1])) { $nivel_estudio_gs_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->nivel_estudio_gs) === trim($cadaselect[1])) { $nivel_estudio_gs_look .= $cadaselect[0]; } 
          $x++; 
   }
          if (empty($nivel_estudio_gs_look))
          {
              $nivel_estudio_gs_look = $this->nivel_estudio_gs;
          }
   $x = 0; 
   echo "<span id=\"id_read_on_nivel_estudio_gs\" class=\"css_nivel_estudio_gs_line\" style=\"" .  $sStyleReadLab_nivel_estudio_gs . "\">" . $this->form_format_readonly("nivel_estudio_gs", $this->form_encode_input($nivel_estudio_gs_look)) . "</span><span id=\"id_read_off_nivel_estudio_gs\" class=\"css_read_off_nivel_estudio_gs" . $this->classes_100perc_fields['span_input'] . "\" style=\"white-space: nowrap; " . $sStyleReadInp_nivel_estudio_gs . "\">";
   echo " <span id=\"idAjaxSelect_nivel_estudio_gs\" class=\"" . $this->classes_100perc_fields['span_select'] . "\"><select class=\"sc-js-input scFormObjectOdd css_nivel_estudio_gs_obj" . $this->classes_100perc_fields['input'] . "\" style=\"\" id=\"id_sc_field_nivel_estudio_gs\" name=\"nivel_estudio_gs\" size=\"1\" alt=\"{type: 'select', enterTab: true}\">" ; 
   echo "\r" ; 
   $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_pacientes_mob']['Lookup_nivel_estudio_gs'][] = ''; 
   echo "  <option value=\"\">" . str_replace("<", "&lt;"," ") . "</option>" ; 
   while (!empty($todo[$x]) && !$nm_nao_carga) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          echo "  <option value=\"$cadaselect[1]\"" ; 
          if (trim($this->nivel_estudio_gs) === trim($cadaselect[1])) 
          {
              echo " selected" ; 
          }
          if (strtoupper($cadaselect[2]) == "S") 
          {
              if (empty($this->nivel_estudio_gs)) 
              {
                  echo " selected" ;
              } 
           } 
          echo ">" . str_replace('<', '&lt;',$cadaselect[0]) . "</option>" ; 
          echo "\r" ; 
          $x++ ; 
   }  ; 
   echo " </select></span>" ; 
   echo "\r" ; 
   echo "</span>";
?> 
<?php  }?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_nivel_estudio_gs_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_nivel_estudio_gs_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['ocupacion_gs']))
    {
        $this->nm_new_label['ocupacion_gs'] = "Ocupación";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $ocupacion_gs = $this->ocupacion_gs;
   $sStyleHidden_ocupacion_gs = '';
   if (isset($this->nmgp_cmp_hidden['ocupacion_gs']) && $this->nmgp_cmp_hidden['ocupacion_gs'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['ocupacion_gs']);
       $sStyleHidden_ocupacion_gs = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_ocupacion_gs = 'display: none;';
   $sStyleReadInp_ocupacion_gs = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['ocupacion_gs']) && $this->nmgp_cmp_readonly['ocupacion_gs'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['ocupacion_gs']);
       $sStyleReadLab_ocupacion_gs = '';
       $sStyleReadInp_ocupacion_gs = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['ocupacion_gs']) && $this->nmgp_cmp_hidden['ocupacion_gs'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="ocupacion_gs" value="<?php echo $this->form_encode_input($ocupacion_gs) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_ocupacion_gs_line" id="hidden_field_data_ocupacion_gs" style="<?php echo $sStyleHidden_ocupacion_gs; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_ocupacion_gs_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_ocupacion_gs_label" style=""><span id="id_label_ocupacion_gs"><?php echo $this->nm_new_label['ocupacion_gs']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["ocupacion_gs"]) &&  $this->nmgp_cmp_readonly["ocupacion_gs"] == "on") { 

 ?>
<input type="hidden" name="ocupacion_gs" value="<?php echo $this->form_encode_input($ocupacion_gs) . "\">" . $ocupacion_gs . ""; ?>
<?php } else { ?>
<span id="id_read_on_ocupacion_gs" class="sc-ui-readonly-ocupacion_gs css_ocupacion_gs_line" style="<?php echo $sStyleReadLab_ocupacion_gs; ?>"><?php echo $this->form_format_readonly("ocupacion_gs", $this->form_encode_input($this->ocupacion_gs)); ?></span><span id="id_read_off_ocupacion_gs" class="css_read_off_ocupacion_gs<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_ocupacion_gs; ?>">
 <input class="sc-js-input scFormObjectOdd css_ocupacion_gs_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_ocupacion_gs" type=text name="ocupacion_gs" value="<?php echo $this->form_encode_input($ocupacion_gs) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=100"; } ?> maxlength=100 alt="{datatype: 'text', maxLength: 100, allowedChars: '<?php echo $this->allowedCharsCharset("") ?>', lettersCase: '', enterTab: true, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_ocupacion_gs_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_ocupacion_gs_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 






<?php $sStyleHidden_ocupacion_gs_dumb = ('' == $sStyleHidden_ocupacion_gs) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_ocupacion_gs_dumb" style="<?php echo $sStyleHidden_ocupacion_gs_dumb; ?>"></TD>
   </tr>
<?php $sc_hidden_no = 1; ?>
</TABLE></div><!-- bloco_f -->
   </td>
   </tr></table>
   <a name="bloco_4"></a>
   <table width="100%" height="100%" cellpadding="0" cellspacing=0><tr valign="top"><td width="100%" height="">
<div id="div_hidden_bloco_4"><!-- bloco_c -->
<TABLE align="center" id="hidden_bloco_4" class="scFormTable<?php echo $this->classes_100perc_fields['table'] ?>" width="100%" style="height: 100%;">   <tr>


    <TD colspan="1" height="20" class="scFormBlock">
     <TABLE style="padding: 0px; spacing: 0px; border-width: 0px;" width="100%" height="100%">
      <TR>
       <TD align="" valign="" class="scFormBlockFont"><?php if ('' != $this->Ini->Block_img_exp && '' != $this->Ini->Block_img_col && !$this->Ini->Export_img_zip) { echo "<table style=\"border-collapse: collapse; height: 100%; width: 100%\"><tr><td style=\"vertical-align: middle; border-width: 0px; padding: 0px 2px 0px 0px\"><img id=\"SC_blk_pdf4\" src=\"" . $this->Ini->path_icones . "/" . $this->Ini->Block_img_col . "\" style=\"border: 0px; float: left\" class=\"sc-ui-block-control\"></td><td style=\"border-width: 0px; padding: 0px; width: 100%;\" class=\"scFormBlockAlign\">"; } ?>Seguridad Social<?php if ('' != $this->Ini->Block_img_exp && '' != $this->Ini->Block_img_col && !$this->Ini->Export_img_zip) { echo "</td></tr></table>"; } ?></TD>
       
      </TR>
     </TABLE>
    </TD>




   </tr>
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
   if (!isset($this->nm_new_label['eps_gs']))
   {
       $this->nm_new_label['eps_gs'] = "EPS";
   }
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $eps_gs = $this->eps_gs;
   $sStyleHidden_eps_gs = '';
   if (isset($this->nmgp_cmp_hidden['eps_gs']) && $this->nmgp_cmp_hidden['eps_gs'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['eps_gs']);
       $sStyleHidden_eps_gs = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_eps_gs = 'display: none;';
   $sStyleReadInp_eps_gs = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['eps_gs']) && $this->nmgp_cmp_readonly['eps_gs'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['eps_gs']);
       $sStyleReadLab_eps_gs = '';
       $sStyleReadInp_eps_gs = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['eps_gs']) && $this->nmgp_cmp_hidden['eps_gs'] == 'off') { $sc_hidden_yes++; ?>
<input type=hidden name="eps_gs" value="<?php echo $this->form_encode_input($this->eps_gs) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_eps_gs_line" id="hidden_field_data_eps_gs" style="<?php echo $sStyleHidden_eps_gs; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_eps_gs_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_eps_gs_label" style=""><span id="id_label_eps_gs"><?php echo $this->nm_new_label['eps_gs']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["eps_gs"]) &&  $this->nmgp_cmp_readonly["eps_gs"] == "on") { 
 
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_pacientes_mob']['Lookup_eps_gs']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_pacientes_mob']['Lookup_eps_gs'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_pacientes_mob']['Lookup_eps_gs']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_pacientes_mob']['Lookup_eps_gs'] = array(); 
}
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_pacientes_mob']['Lookup_eps_gs']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_pacientes_mob']['Lookup_eps_gs'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_pacientes_mob']['Lookup_eps_gs']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_pacientes_mob']['Lookup_eps_gs'] = array(); 
    }

   $old_value_fecha_ingreso = $this->fecha_ingreso;
   $old_value_fecha_nacimiento = $this->fecha_nacimiento;
   $old_value_pais = $this->pais;
   $old_value_departamento = $this->departamento;
   $old_value_municipio = $this->municipio;
   $old_value_pais_nacimiento_gs = $this->pais_nacimiento_gs;
   $old_value_dep_nacimiento_gs = $this->dep_nacimiento_gs;
   $old_value_mun_nacimiento_gs = $this->mun_nacimiento_gs;
   $old_value_dscto_pago = $this->dscto_pago;
   $old_value_cupo = $this->cupo;
   $old_value_plazo = $this->plazo;
   $old_value_id_mandante = $this->id_mandante;
   $old_value_admon_aiu = $this->admon_aiu;
   $old_value_imprev_aiu = $this->imprev_aiu;
   $old_value_utilidad_aiu = $this->utilidad_aiu;
   $this->nm_tira_formatacao();
   $this->nm_converte_datas(false);


   $unformatted_value_fecha_ingreso = $this->fecha_ingreso;
   $unformatted_value_fecha_nacimiento = $this->fecha_nacimiento;
   $unformatted_value_pais = $this->pais;
   $unformatted_value_departamento = $this->departamento;
   $unformatted_value_municipio = $this->municipio;
   $unformatted_value_pais_nacimiento_gs = $this->pais_nacimiento_gs;
   $unformatted_value_dep_nacimiento_gs = $this->dep_nacimiento_gs;
   $unformatted_value_mun_nacimiento_gs = $this->mun_nacimiento_gs;
   $unformatted_value_dscto_pago = $this->dscto_pago;
   $unformatted_value_cupo = $this->cupo;
   $unformatted_value_plazo = $this->plazo;
   $unformatted_value_id_mandante = $this->id_mandante;
   $unformatted_value_admon_aiu = $this->admon_aiu;
   $unformatted_value_imprev_aiu = $this->imprev_aiu;
   $unformatted_value_utilidad_aiu = $this->utilidad_aiu;

   $impuestos_val_str = "''";
   if (!empty($this->impuestos))
   {
       if (is_array($this->impuestos))
       {
           $Tmp_array = $this->impuestos;
       }
       else
       {
           $Tmp_array = explode(";", $this->impuestos);
       }
       $impuestos_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $impuestos_val_str)
          {
             $impuestos_val_str .= ", ";
          }
          $impuestos_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $obligaciones_val_str = "''";
   if (!empty($this->obligaciones))
   {
       if (is_array($this->obligaciones))
       {
           $Tmp_array = $this->obligaciones;
       }
       else
       {
           $Tmp_array = explode(";", $this->obligaciones);
       }
       $obligaciones_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $obligaciones_val_str)
          {
             $obligaciones_val_str .= ", ";
          }
          $obligaciones_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $tributos_val_str = "''";
   if (!empty($this->tributos))
   {
       if (is_array($this->tributos))
       {
           $Tmp_array = $this->tributos;
       }
       else
       {
           $Tmp_array = explode(";", $this->tributos);
       }
       $tributos_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $tributos_val_str)
          {
             $tributos_val_str .= ", ";
          }
          $tributos_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $nm_comando = "SELECT id_codEAPB, nombre  FROM gs_rips_codigoseapb  ORDER BY nombre";

   $this->fecha_ingreso = $old_value_fecha_ingreso;
   $this->fecha_nacimiento = $old_value_fecha_nacimiento;
   $this->pais = $old_value_pais;
   $this->departamento = $old_value_departamento;
   $this->municipio = $old_value_municipio;
   $this->pais_nacimiento_gs = $old_value_pais_nacimiento_gs;
   $this->dep_nacimiento_gs = $old_value_dep_nacimiento_gs;
   $this->mun_nacimiento_gs = $old_value_mun_nacimiento_gs;
   $this->dscto_pago = $old_value_dscto_pago;
   $this->cupo = $old_value_cupo;
   $this->plazo = $old_value_plazo;
   $this->id_mandante = $old_value_id_mandante;
   $this->admon_aiu = $old_value_admon_aiu;
   $this->imprev_aiu = $old_value_imprev_aiu;
   $this->utilidad_aiu = $old_value_utilidad_aiu;

   $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_comando;
   $_SESSION['scriptcase']['sc_sql_ult_conexao'] = '';
   if ($nm_comando != "" && $rs = $this->Db->Execute($nm_comando))
   {
       while (!$rs->EOF) 
       { 
              $rs->fields[0] = str_replace(',', '.', $rs->fields[0]);
              $rs->fields[0] = (strpos(strtolower($rs->fields[0]), "e")) ? (float)$rs->fields[0] : $rs->fields[0];
              $rs->fields[0] = (string)$rs->fields[0];
              $nmgp_def_dados .= $rs->fields[1] . "?#?" ; 
              $nmgp_def_dados .= $rs->fields[0] . "?#?N?@?" ; 
              $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_pacientes_mob']['Lookup_eps_gs'][] = $rs->fields[0];
              $rs->MoveNext() ; 
       } 
       $rs->Close() ; 
   } 
   elseif ($GLOBALS["NM_ERRO_IBASE"] != 1 && $nm_comando != "")  
   {  
       $this->Erro->mensagem(__FILE__, __LINE__, "banco", $this->Ini->Nm_lang['lang_errm_dber'], $this->Db->ErrorMsg()); 
       exit; 
   } 
   $GLOBALS["NM_ERRO_IBASE"] = 0; 
   $x = 0; 
   $eps_gs_look = ""; 
   $todox = str_replace("?#?@?#?", "?#?@ ?#?", trim($nmgp_def_dados)) ; 
   $todo  = explode("?@?", $todox) ; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->eps_gs_1))
          {
              foreach ($this->eps_gs_1 as $tmp_eps_gs)
              {
                  if (trim($tmp_eps_gs) === trim($cadaselect[1])) { $eps_gs_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->eps_gs) === trim($cadaselect[1])) { $eps_gs_look .= $cadaselect[0]; } 
          $x++; 
   }

?>
<input type="hidden" name="eps_gs" value="<?php echo $this->form_encode_input($eps_gs) . "\">" . $eps_gs_look . ""; ?>
<?php } else { ?>
<?php
   $todo = $this->Form_lookup_eps_gs();
   $x = 0 ; 
   $eps_gs_look = ""; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->eps_gs_1))
          {
              foreach ($this->eps_gs_1 as $tmp_eps_gs)
              {
                  if (trim($tmp_eps_gs) === trim($cadaselect[1])) { $eps_gs_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->eps_gs) === trim($cadaselect[1])) { $eps_gs_look .= $cadaselect[0]; } 
          $x++; 
   }
          if (empty($eps_gs_look))
          {
              $eps_gs_look = $this->eps_gs;
          }
   $x = 0; 
   echo "<span id=\"id_read_on_eps_gs\" class=\"css_eps_gs_line\" style=\"" .  $sStyleReadLab_eps_gs . "\">" . $this->form_format_readonly("eps_gs", $this->form_encode_input($eps_gs_look)) . "</span><span id=\"id_read_off_eps_gs\" class=\"css_read_off_eps_gs" . $this->classes_100perc_fields['span_input'] . "\" style=\"white-space: nowrap; " . $sStyleReadInp_eps_gs . "\">";
   echo " <span id=\"idAjaxSelect_eps_gs\" class=\"" . $this->classes_100perc_fields['span_select'] . "\"><select class=\"sc-js-input scFormObjectOdd css_eps_gs_obj" . $this->classes_100perc_fields['input'] . "\" style=\"\" id=\"id_sc_field_eps_gs\" name=\"eps_gs\" size=\"1\" alt=\"{type: 'select', enterTab: true}\">" ; 
   echo "\r" ; 
   $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_pacientes_mob']['Lookup_eps_gs'][] = ''; 
   echo "  <option value=\"\">" . str_replace("<", "&lt;"," ") . "</option>" ; 
   while (!empty($todo[$x]) && !$nm_nao_carga) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          echo "  <option value=\"$cadaselect[1]\"" ; 
          if (trim($this->eps_gs) === trim($cadaselect[1])) 
          {
              echo " selected" ; 
          }
          if (strtoupper($cadaselect[2]) == "S") 
          {
              if (empty($this->eps_gs)) 
              {
                  echo " selected" ;
              } 
           } 
          echo ">" . str_replace('<', '&lt;',$cadaselect[0]) . "</option>" ; 
          echo "\r" ; 
          $x++ ; 
   }  ; 
   echo " </select></span>" ; 
   echo "\r" ; 
   echo "</span>";
?> 
<?php  }?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_eps_gs_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_eps_gs_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
   if (!isset($this->nm_new_label['tipo_usuario_gs']))
   {
       $this->nm_new_label['tipo_usuario_gs'] = "Tipo Usuario";
   }
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $tipo_usuario_gs = $this->tipo_usuario_gs;
   $sStyleHidden_tipo_usuario_gs = '';
   if (isset($this->nmgp_cmp_hidden['tipo_usuario_gs']) && $this->nmgp_cmp_hidden['tipo_usuario_gs'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['tipo_usuario_gs']);
       $sStyleHidden_tipo_usuario_gs = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_tipo_usuario_gs = 'display: none;';
   $sStyleReadInp_tipo_usuario_gs = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['tipo_usuario_gs']) && $this->nmgp_cmp_readonly['tipo_usuario_gs'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['tipo_usuario_gs']);
       $sStyleReadLab_tipo_usuario_gs = '';
       $sStyleReadInp_tipo_usuario_gs = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['tipo_usuario_gs']) && $this->nmgp_cmp_hidden['tipo_usuario_gs'] == 'off') { $sc_hidden_yes++; ?>
<input type=hidden name="tipo_usuario_gs" value="<?php echo $this->form_encode_input($this->tipo_usuario_gs) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_tipo_usuario_gs_line" id="hidden_field_data_tipo_usuario_gs" style="<?php echo $sStyleHidden_tipo_usuario_gs; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_tipo_usuario_gs_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_tipo_usuario_gs_label" style=""><span id="id_label_tipo_usuario_gs"><?php echo $this->nm_new_label['tipo_usuario_gs']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["tipo_usuario_gs"]) &&  $this->nmgp_cmp_readonly["tipo_usuario_gs"] == "on") { 
 
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_pacientes_mob']['Lookup_tipo_usuario_gs']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_pacientes_mob']['Lookup_tipo_usuario_gs'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_pacientes_mob']['Lookup_tipo_usuario_gs']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_pacientes_mob']['Lookup_tipo_usuario_gs'] = array(); 
}
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_pacientes_mob']['Lookup_tipo_usuario_gs']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_pacientes_mob']['Lookup_tipo_usuario_gs'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_pacientes_mob']['Lookup_tipo_usuario_gs']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_pacientes_mob']['Lookup_tipo_usuario_gs'] = array(); 
    }

   $old_value_fecha_ingreso = $this->fecha_ingreso;
   $old_value_fecha_nacimiento = $this->fecha_nacimiento;
   $old_value_pais = $this->pais;
   $old_value_departamento = $this->departamento;
   $old_value_municipio = $this->municipio;
   $old_value_pais_nacimiento_gs = $this->pais_nacimiento_gs;
   $old_value_dep_nacimiento_gs = $this->dep_nacimiento_gs;
   $old_value_mun_nacimiento_gs = $this->mun_nacimiento_gs;
   $old_value_dscto_pago = $this->dscto_pago;
   $old_value_cupo = $this->cupo;
   $old_value_plazo = $this->plazo;
   $old_value_id_mandante = $this->id_mandante;
   $old_value_admon_aiu = $this->admon_aiu;
   $old_value_imprev_aiu = $this->imprev_aiu;
   $old_value_utilidad_aiu = $this->utilidad_aiu;
   $this->nm_tira_formatacao();
   $this->nm_converte_datas(false);


   $unformatted_value_fecha_ingreso = $this->fecha_ingreso;
   $unformatted_value_fecha_nacimiento = $this->fecha_nacimiento;
   $unformatted_value_pais = $this->pais;
   $unformatted_value_departamento = $this->departamento;
   $unformatted_value_municipio = $this->municipio;
   $unformatted_value_pais_nacimiento_gs = $this->pais_nacimiento_gs;
   $unformatted_value_dep_nacimiento_gs = $this->dep_nacimiento_gs;
   $unformatted_value_mun_nacimiento_gs = $this->mun_nacimiento_gs;
   $unformatted_value_dscto_pago = $this->dscto_pago;
   $unformatted_value_cupo = $this->cupo;
   $unformatted_value_plazo = $this->plazo;
   $unformatted_value_id_mandante = $this->id_mandante;
   $unformatted_value_admon_aiu = $this->admon_aiu;
   $unformatted_value_imprev_aiu = $this->imprev_aiu;
   $unformatted_value_utilidad_aiu = $this->utilidad_aiu;

   $impuestos_val_str = "''";
   if (!empty($this->impuestos))
   {
       if (is_array($this->impuestos))
       {
           $Tmp_array = $this->impuestos;
       }
       else
       {
           $Tmp_array = explode(";", $this->impuestos);
       }
       $impuestos_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $impuestos_val_str)
          {
             $impuestos_val_str .= ", ";
          }
          $impuestos_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $obligaciones_val_str = "''";
   if (!empty($this->obligaciones))
   {
       if (is_array($this->obligaciones))
       {
           $Tmp_array = $this->obligaciones;
       }
       else
       {
           $Tmp_array = explode(";", $this->obligaciones);
       }
       $obligaciones_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $obligaciones_val_str)
          {
             $obligaciones_val_str .= ", ";
          }
          $obligaciones_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $tributos_val_str = "''";
   if (!empty($this->tributos))
   {
       if (is_array($this->tributos))
       {
           $Tmp_array = $this->tributos;
       }
       else
       {
           $Tmp_array = explode(";", $this->tributos);
       }
       $tributos_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $tributos_val_str)
          {
             $tributos_val_str .= ", ";
          }
          $tributos_val_str .= "'$Tmp_val_cmp'";
       }
   }
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_sybase))
   {
       $nm_comando = "SELECT id_ripstipous, id_ripstipous + \"-\" + tipo_usuario  FROM gs_list_tipo_usuario  ORDER BY id_ripstipous";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mysql))
   {
       $nm_comando = "SELECT id_ripstipous, concat(id_ripstipous,\"-\", tipo_usuario)  FROM gs_list_tipo_usuario  ORDER BY id_ripstipous";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))
   {
       $nm_comando = "SELECT id_ripstipous, id_ripstipous&\"-\"&tipo_usuario  FROM gs_list_tipo_usuario  ORDER BY id_ripstipous";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_postgres))
   {
       $nm_comando = "SELECT id_ripstipous, id_ripstipous||\"-\"||tipo_usuario  FROM gs_list_tipo_usuario  ORDER BY id_ripstipous";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
   {
       $nm_comando = "SELECT id_ripstipous, convert(char,id_ripstipous) + \"-\" + tipo_usuario  FROM gs_list_tipo_usuario  ORDER BY id_ripstipous";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_db2))
   {
       $nm_comando = "SELECT id_ripstipous, char(id_ripstipous)||\"-\"||tipo_usuario  FROM gs_list_tipo_usuario  ORDER BY id_ripstipous";
   }
   else
   {
       $nm_comando = "SELECT id_ripstipous, id_ripstipous||\"-\"||tipo_usuario  FROM gs_list_tipo_usuario  ORDER BY id_ripstipous";
   }

   $this->fecha_ingreso = $old_value_fecha_ingreso;
   $this->fecha_nacimiento = $old_value_fecha_nacimiento;
   $this->pais = $old_value_pais;
   $this->departamento = $old_value_departamento;
   $this->municipio = $old_value_municipio;
   $this->pais_nacimiento_gs = $old_value_pais_nacimiento_gs;
   $this->dep_nacimiento_gs = $old_value_dep_nacimiento_gs;
   $this->mun_nacimiento_gs = $old_value_mun_nacimiento_gs;
   $this->dscto_pago = $old_value_dscto_pago;
   $this->cupo = $old_value_cupo;
   $this->plazo = $old_value_plazo;
   $this->id_mandante = $old_value_id_mandante;
   $this->admon_aiu = $old_value_admon_aiu;
   $this->imprev_aiu = $old_value_imprev_aiu;
   $this->utilidad_aiu = $old_value_utilidad_aiu;

   $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_comando;
   $_SESSION['scriptcase']['sc_sql_ult_conexao'] = '';
   if ($nm_comando != "" && $rs = $this->Db->Execute($nm_comando))
   {
       while (!$rs->EOF) 
       { 
              $rs->fields[0] = str_replace(',', '.', $rs->fields[0]);
              $rs->fields[0] = (strpos(strtolower($rs->fields[0]), "e")) ? (float)$rs->fields[0] : $rs->fields[0];
              $rs->fields[0] = (string)$rs->fields[0];
              $nmgp_def_dados .= $rs->fields[1] . "?#?" ; 
              $nmgp_def_dados .= $rs->fields[0] . "?#?N?@?" ; 
              $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_pacientes_mob']['Lookup_tipo_usuario_gs'][] = $rs->fields[0];
              $rs->MoveNext() ; 
       } 
       $rs->Close() ; 
   } 
   elseif ($GLOBALS["NM_ERRO_IBASE"] != 1 && $nm_comando != "")  
   {  
       $this->Erro->mensagem(__FILE__, __LINE__, "banco", $this->Ini->Nm_lang['lang_errm_dber'], $this->Db->ErrorMsg()); 
       exit; 
   } 
   $GLOBALS["NM_ERRO_IBASE"] = 0; 
   $x = 0; 
   $tipo_usuario_gs_look = ""; 
   $todox = str_replace("?#?@?#?", "?#?@ ?#?", trim($nmgp_def_dados)) ; 
   $todo  = explode("?@?", $todox) ; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->tipo_usuario_gs_1))
          {
              foreach ($this->tipo_usuario_gs_1 as $tmp_tipo_usuario_gs)
              {
                  if (trim($tmp_tipo_usuario_gs) === trim($cadaselect[1])) { $tipo_usuario_gs_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->tipo_usuario_gs) === trim($cadaselect[1])) { $tipo_usuario_gs_look .= $cadaselect[0]; } 
          $x++; 
   }

?>
<input type="hidden" name="tipo_usuario_gs" value="<?php echo $this->form_encode_input($tipo_usuario_gs) . "\">" . $tipo_usuario_gs_look . ""; ?>
<?php } else { ?>
<?php
   $todo = $this->Form_lookup_tipo_usuario_gs();
   $x = 0 ; 
   $tipo_usuario_gs_look = ""; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->tipo_usuario_gs_1))
          {
              foreach ($this->tipo_usuario_gs_1 as $tmp_tipo_usuario_gs)
              {
                  if (trim($tmp_tipo_usuario_gs) === trim($cadaselect[1])) { $tipo_usuario_gs_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->tipo_usuario_gs) === trim($cadaselect[1])) { $tipo_usuario_gs_look .= $cadaselect[0]; } 
          $x++; 
   }
          if (empty($tipo_usuario_gs_look))
          {
              $tipo_usuario_gs_look = $this->tipo_usuario_gs;
          }
   $x = 0; 
   echo "<span id=\"id_read_on_tipo_usuario_gs\" class=\"css_tipo_usuario_gs_line\" style=\"" .  $sStyleReadLab_tipo_usuario_gs . "\">" . $this->form_format_readonly("tipo_usuario_gs", $this->form_encode_input($tipo_usuario_gs_look)) . "</span><span id=\"id_read_off_tipo_usuario_gs\" class=\"css_read_off_tipo_usuario_gs" . $this->classes_100perc_fields['span_input'] . "\" style=\"white-space: nowrap; " . $sStyleReadInp_tipo_usuario_gs . "\">";
   echo " <span id=\"idAjaxSelect_tipo_usuario_gs\" class=\"" . $this->classes_100perc_fields['span_select'] . "\"><select class=\"sc-js-input scFormObjectOdd css_tipo_usuario_gs_obj" . $this->classes_100perc_fields['input'] . "\" style=\"\" id=\"id_sc_field_tipo_usuario_gs\" name=\"tipo_usuario_gs\" size=\"1\" alt=\"{type: 'select', enterTab: true}\">" ; 
   echo "\r" ; 
   $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_pacientes_mob']['Lookup_tipo_usuario_gs'][] = ''; 
   echo "  <option value=\"\">" . str_replace("<", "&lt;"," ") . "</option>" ; 
   while (!empty($todo[$x]) && !$nm_nao_carga) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          echo "  <option value=\"$cadaselect[1]\"" ; 
          if (trim($this->tipo_usuario_gs) === trim($cadaselect[1])) 
          {
              echo " selected" ; 
          }
          if (strtoupper($cadaselect[2]) == "S") 
          {
              if (empty($this->tipo_usuario_gs)) 
              {
                  echo " selected" ;
              } 
           } 
          echo ">" . str_replace('<', '&lt;',$cadaselect[0]) . "</option>" ; 
          echo "\r" ; 
          $x++ ; 
   }  ; 
   echo " </select></span>" ; 
   echo "\r" ; 
   echo "</span>";
?> 
<?php  }?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_tipo_usuario_gs_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_tipo_usuario_gs_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
   if (!isset($this->nm_new_label['fondo_pensiones_gs']))
   {
       $this->nm_new_label['fondo_pensiones_gs'] = "Fondo Pensiones";
   }
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $fondo_pensiones_gs = $this->fondo_pensiones_gs;
   $sStyleHidden_fondo_pensiones_gs = '';
   if (isset($this->nmgp_cmp_hidden['fondo_pensiones_gs']) && $this->nmgp_cmp_hidden['fondo_pensiones_gs'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['fondo_pensiones_gs']);
       $sStyleHidden_fondo_pensiones_gs = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_fondo_pensiones_gs = 'display: none;';
   $sStyleReadInp_fondo_pensiones_gs = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['fondo_pensiones_gs']) && $this->nmgp_cmp_readonly['fondo_pensiones_gs'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['fondo_pensiones_gs']);
       $sStyleReadLab_fondo_pensiones_gs = '';
       $sStyleReadInp_fondo_pensiones_gs = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['fondo_pensiones_gs']) && $this->nmgp_cmp_hidden['fondo_pensiones_gs'] == 'off') { $sc_hidden_yes++; ?>
<input type=hidden name="fondo_pensiones_gs" value="<?php echo $this->form_encode_input($this->fondo_pensiones_gs) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_fondo_pensiones_gs_line" id="hidden_field_data_fondo_pensiones_gs" style="<?php echo $sStyleHidden_fondo_pensiones_gs; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_fondo_pensiones_gs_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_fondo_pensiones_gs_label" style=""><span id="id_label_fondo_pensiones_gs"><?php echo $this->nm_new_label['fondo_pensiones_gs']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["fondo_pensiones_gs"]) &&  $this->nmgp_cmp_readonly["fondo_pensiones_gs"] == "on") { 
 
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_pacientes_mob']['Lookup_fondo_pensiones_gs']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_pacientes_mob']['Lookup_fondo_pensiones_gs'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_pacientes_mob']['Lookup_fondo_pensiones_gs']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_pacientes_mob']['Lookup_fondo_pensiones_gs'] = array(); 
}
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_pacientes_mob']['Lookup_fondo_pensiones_gs']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_pacientes_mob']['Lookup_fondo_pensiones_gs'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_pacientes_mob']['Lookup_fondo_pensiones_gs']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_pacientes_mob']['Lookup_fondo_pensiones_gs'] = array(); 
    }

   $old_value_fecha_ingreso = $this->fecha_ingreso;
   $old_value_fecha_nacimiento = $this->fecha_nacimiento;
   $old_value_pais = $this->pais;
   $old_value_departamento = $this->departamento;
   $old_value_municipio = $this->municipio;
   $old_value_pais_nacimiento_gs = $this->pais_nacimiento_gs;
   $old_value_dep_nacimiento_gs = $this->dep_nacimiento_gs;
   $old_value_mun_nacimiento_gs = $this->mun_nacimiento_gs;
   $old_value_dscto_pago = $this->dscto_pago;
   $old_value_cupo = $this->cupo;
   $old_value_plazo = $this->plazo;
   $old_value_id_mandante = $this->id_mandante;
   $old_value_admon_aiu = $this->admon_aiu;
   $old_value_imprev_aiu = $this->imprev_aiu;
   $old_value_utilidad_aiu = $this->utilidad_aiu;
   $this->nm_tira_formatacao();
   $this->nm_converte_datas(false);


   $unformatted_value_fecha_ingreso = $this->fecha_ingreso;
   $unformatted_value_fecha_nacimiento = $this->fecha_nacimiento;
   $unformatted_value_pais = $this->pais;
   $unformatted_value_departamento = $this->departamento;
   $unformatted_value_municipio = $this->municipio;
   $unformatted_value_pais_nacimiento_gs = $this->pais_nacimiento_gs;
   $unformatted_value_dep_nacimiento_gs = $this->dep_nacimiento_gs;
   $unformatted_value_mun_nacimiento_gs = $this->mun_nacimiento_gs;
   $unformatted_value_dscto_pago = $this->dscto_pago;
   $unformatted_value_cupo = $this->cupo;
   $unformatted_value_plazo = $this->plazo;
   $unformatted_value_id_mandante = $this->id_mandante;
   $unformatted_value_admon_aiu = $this->admon_aiu;
   $unformatted_value_imprev_aiu = $this->imprev_aiu;
   $unformatted_value_utilidad_aiu = $this->utilidad_aiu;

   $impuestos_val_str = "''";
   if (!empty($this->impuestos))
   {
       if (is_array($this->impuestos))
       {
           $Tmp_array = $this->impuestos;
       }
       else
       {
           $Tmp_array = explode(";", $this->impuestos);
       }
       $impuestos_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $impuestos_val_str)
          {
             $impuestos_val_str .= ", ";
          }
          $impuestos_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $obligaciones_val_str = "''";
   if (!empty($this->obligaciones))
   {
       if (is_array($this->obligaciones))
       {
           $Tmp_array = $this->obligaciones;
       }
       else
       {
           $Tmp_array = explode(";", $this->obligaciones);
       }
       $obligaciones_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $obligaciones_val_str)
          {
             $obligaciones_val_str .= ", ";
          }
          $obligaciones_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $tributos_val_str = "''";
   if (!empty($this->tributos))
   {
       if (is_array($this->tributos))
       {
           $Tmp_array = $this->tributos;
       }
       else
       {
           $Tmp_array = explode(";", $this->tributos);
       }
       $tributos_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $tributos_val_str)
          {
             $tributos_val_str .= ", ";
          }
          $tributos_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $nm_comando = "SELECT id_afp, nombre  FROM gs_list_afp  ORDER BY id_afp";

   $this->fecha_ingreso = $old_value_fecha_ingreso;
   $this->fecha_nacimiento = $old_value_fecha_nacimiento;
   $this->pais = $old_value_pais;
   $this->departamento = $old_value_departamento;
   $this->municipio = $old_value_municipio;
   $this->pais_nacimiento_gs = $old_value_pais_nacimiento_gs;
   $this->dep_nacimiento_gs = $old_value_dep_nacimiento_gs;
   $this->mun_nacimiento_gs = $old_value_mun_nacimiento_gs;
   $this->dscto_pago = $old_value_dscto_pago;
   $this->cupo = $old_value_cupo;
   $this->plazo = $old_value_plazo;
   $this->id_mandante = $old_value_id_mandante;
   $this->admon_aiu = $old_value_admon_aiu;
   $this->imprev_aiu = $old_value_imprev_aiu;
   $this->utilidad_aiu = $old_value_utilidad_aiu;

   $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_comando;
   $_SESSION['scriptcase']['sc_sql_ult_conexao'] = '';
   if ($nm_comando != "" && $rs = $this->Db->Execute($nm_comando))
   {
       while (!$rs->EOF) 
       { 
              $rs->fields[0] = str_replace(',', '.', $rs->fields[0]);
              $rs->fields[0] = (strpos(strtolower($rs->fields[0]), "e")) ? (float)$rs->fields[0] : $rs->fields[0];
              $rs->fields[0] = (string)$rs->fields[0];
              $nmgp_def_dados .= $rs->fields[1] . "?#?" ; 
              $nmgp_def_dados .= $rs->fields[0] . "?#?N?@?" ; 
              $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_pacientes_mob']['Lookup_fondo_pensiones_gs'][] = $rs->fields[0];
              $rs->MoveNext() ; 
       } 
       $rs->Close() ; 
   } 
   elseif ($GLOBALS["NM_ERRO_IBASE"] != 1 && $nm_comando != "")  
   {  
       $this->Erro->mensagem(__FILE__, __LINE__, "banco", $this->Ini->Nm_lang['lang_errm_dber'], $this->Db->ErrorMsg()); 
       exit; 
   } 
   $GLOBALS["NM_ERRO_IBASE"] = 0; 
   $x = 0; 
   $fondo_pensiones_gs_look = ""; 
   $todox = str_replace("?#?@?#?", "?#?@ ?#?", trim($nmgp_def_dados)) ; 
   $todo  = explode("?@?", $todox) ; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->fondo_pensiones_gs_1))
          {
              foreach ($this->fondo_pensiones_gs_1 as $tmp_fondo_pensiones_gs)
              {
                  if (trim($tmp_fondo_pensiones_gs) === trim($cadaselect[1])) { $fondo_pensiones_gs_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->fondo_pensiones_gs) === trim($cadaselect[1])) { $fondo_pensiones_gs_look .= $cadaselect[0]; } 
          $x++; 
   }

?>
<input type="hidden" name="fondo_pensiones_gs" value="<?php echo $this->form_encode_input($fondo_pensiones_gs) . "\">" . $fondo_pensiones_gs_look . ""; ?>
<?php } else { ?>
<?php
   $todo = $this->Form_lookup_fondo_pensiones_gs();
   $x = 0 ; 
   $fondo_pensiones_gs_look = ""; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->fondo_pensiones_gs_1))
          {
              foreach ($this->fondo_pensiones_gs_1 as $tmp_fondo_pensiones_gs)
              {
                  if (trim($tmp_fondo_pensiones_gs) === trim($cadaselect[1])) { $fondo_pensiones_gs_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->fondo_pensiones_gs) === trim($cadaselect[1])) { $fondo_pensiones_gs_look .= $cadaselect[0]; } 
          $x++; 
   }
          if (empty($fondo_pensiones_gs_look))
          {
              $fondo_pensiones_gs_look = $this->fondo_pensiones_gs;
          }
   $x = 0; 
   echo "<span id=\"id_read_on_fondo_pensiones_gs\" class=\"css_fondo_pensiones_gs_line\" style=\"" .  $sStyleReadLab_fondo_pensiones_gs . "\">" . $this->form_format_readonly("fondo_pensiones_gs", $this->form_encode_input($fondo_pensiones_gs_look)) . "</span><span id=\"id_read_off_fondo_pensiones_gs\" class=\"css_read_off_fondo_pensiones_gs" . $this->classes_100perc_fields['span_input'] . "\" style=\"white-space: nowrap; " . $sStyleReadInp_fondo_pensiones_gs . "\">";
   echo " <span id=\"idAjaxSelect_fondo_pensiones_gs\" class=\"" . $this->classes_100perc_fields['span_select'] . "\"><select class=\"sc-js-input scFormObjectOdd css_fondo_pensiones_gs_obj" . $this->classes_100perc_fields['input'] . "\" style=\"\" id=\"id_sc_field_fondo_pensiones_gs\" name=\"fondo_pensiones_gs\" size=\"1\" alt=\"{type: 'select', enterTab: true}\">" ; 
   echo "\r" ; 
   $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_pacientes_mob']['Lookup_fondo_pensiones_gs'][] = ''; 
   echo "  <option value=\"\">" . str_replace("<", "&lt;"," ") . "</option>" ; 
   while (!empty($todo[$x]) && !$nm_nao_carga) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          echo "  <option value=\"$cadaselect[1]\"" ; 
          if (trim($this->fondo_pensiones_gs) === trim($cadaselect[1])) 
          {
              echo " selected" ; 
          }
          if (strtoupper($cadaselect[2]) == "S") 
          {
              if (empty($this->fondo_pensiones_gs)) 
              {
                  echo " selected" ;
              } 
           } 
          echo ">" . str_replace('<', '&lt;',$cadaselect[0]) . "</option>" ; 
          echo "\r" ; 
          $x++ ; 
   }  ; 
   echo " </select></span>" ; 
   echo "\r" ; 
   echo "</span>";
?> 
<?php  }?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_fondo_pensiones_gs_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_fondo_pensiones_gs_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
   if (!isset($this->nm_new_label['arl_gs']))
   {
       $this->nm_new_label['arl_gs'] = "ARL";
   }
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $arl_gs = $this->arl_gs;
   $sStyleHidden_arl_gs = '';
   if (isset($this->nmgp_cmp_hidden['arl_gs']) && $this->nmgp_cmp_hidden['arl_gs'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['arl_gs']);
       $sStyleHidden_arl_gs = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_arl_gs = 'display: none;';
   $sStyleReadInp_arl_gs = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['arl_gs']) && $this->nmgp_cmp_readonly['arl_gs'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['arl_gs']);
       $sStyleReadLab_arl_gs = '';
       $sStyleReadInp_arl_gs = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['arl_gs']) && $this->nmgp_cmp_hidden['arl_gs'] == 'off') { $sc_hidden_yes++; ?>
<input type=hidden name="arl_gs" value="<?php echo $this->form_encode_input($this->arl_gs) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_arl_gs_line" id="hidden_field_data_arl_gs" style="<?php echo $sStyleHidden_arl_gs; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_arl_gs_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_arl_gs_label" style=""><span id="id_label_arl_gs"><?php echo $this->nm_new_label['arl_gs']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["arl_gs"]) &&  $this->nmgp_cmp_readonly["arl_gs"] == "on") { 
 
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_pacientes_mob']['Lookup_arl_gs']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_pacientes_mob']['Lookup_arl_gs'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_pacientes_mob']['Lookup_arl_gs']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_pacientes_mob']['Lookup_arl_gs'] = array(); 
}
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_pacientes_mob']['Lookup_arl_gs']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_pacientes_mob']['Lookup_arl_gs'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_pacientes_mob']['Lookup_arl_gs']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_pacientes_mob']['Lookup_arl_gs'] = array(); 
    }

   $old_value_fecha_ingreso = $this->fecha_ingreso;
   $old_value_fecha_nacimiento = $this->fecha_nacimiento;
   $old_value_pais = $this->pais;
   $old_value_departamento = $this->departamento;
   $old_value_municipio = $this->municipio;
   $old_value_pais_nacimiento_gs = $this->pais_nacimiento_gs;
   $old_value_dep_nacimiento_gs = $this->dep_nacimiento_gs;
   $old_value_mun_nacimiento_gs = $this->mun_nacimiento_gs;
   $old_value_dscto_pago = $this->dscto_pago;
   $old_value_cupo = $this->cupo;
   $old_value_plazo = $this->plazo;
   $old_value_id_mandante = $this->id_mandante;
   $old_value_admon_aiu = $this->admon_aiu;
   $old_value_imprev_aiu = $this->imprev_aiu;
   $old_value_utilidad_aiu = $this->utilidad_aiu;
   $this->nm_tira_formatacao();
   $this->nm_converte_datas(false);


   $unformatted_value_fecha_ingreso = $this->fecha_ingreso;
   $unformatted_value_fecha_nacimiento = $this->fecha_nacimiento;
   $unformatted_value_pais = $this->pais;
   $unformatted_value_departamento = $this->departamento;
   $unformatted_value_municipio = $this->municipio;
   $unformatted_value_pais_nacimiento_gs = $this->pais_nacimiento_gs;
   $unformatted_value_dep_nacimiento_gs = $this->dep_nacimiento_gs;
   $unformatted_value_mun_nacimiento_gs = $this->mun_nacimiento_gs;
   $unformatted_value_dscto_pago = $this->dscto_pago;
   $unformatted_value_cupo = $this->cupo;
   $unformatted_value_plazo = $this->plazo;
   $unformatted_value_id_mandante = $this->id_mandante;
   $unformatted_value_admon_aiu = $this->admon_aiu;
   $unformatted_value_imprev_aiu = $this->imprev_aiu;
   $unformatted_value_utilidad_aiu = $this->utilidad_aiu;

   $impuestos_val_str = "''";
   if (!empty($this->impuestos))
   {
       if (is_array($this->impuestos))
       {
           $Tmp_array = $this->impuestos;
       }
       else
       {
           $Tmp_array = explode(";", $this->impuestos);
       }
       $impuestos_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $impuestos_val_str)
          {
             $impuestos_val_str .= ", ";
          }
          $impuestos_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $obligaciones_val_str = "''";
   if (!empty($this->obligaciones))
   {
       if (is_array($this->obligaciones))
       {
           $Tmp_array = $this->obligaciones;
       }
       else
       {
           $Tmp_array = explode(";", $this->obligaciones);
       }
       $obligaciones_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $obligaciones_val_str)
          {
             $obligaciones_val_str .= ", ";
          }
          $obligaciones_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $tributos_val_str = "''";
   if (!empty($this->tributos))
   {
       if (is_array($this->tributos))
       {
           $Tmp_array = $this->tributos;
       }
       else
       {
           $Tmp_array = explode(";", $this->tributos);
       }
       $tributos_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $tributos_val_str)
          {
             $tributos_val_str .= ", ";
          }
          $tributos_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $nm_comando = "SELECT id_arl, nombre  FROM gs_list_arl  ORDER BY id_arl";

   $this->fecha_ingreso = $old_value_fecha_ingreso;
   $this->fecha_nacimiento = $old_value_fecha_nacimiento;
   $this->pais = $old_value_pais;
   $this->departamento = $old_value_departamento;
   $this->municipio = $old_value_municipio;
   $this->pais_nacimiento_gs = $old_value_pais_nacimiento_gs;
   $this->dep_nacimiento_gs = $old_value_dep_nacimiento_gs;
   $this->mun_nacimiento_gs = $old_value_mun_nacimiento_gs;
   $this->dscto_pago = $old_value_dscto_pago;
   $this->cupo = $old_value_cupo;
   $this->plazo = $old_value_plazo;
   $this->id_mandante = $old_value_id_mandante;
   $this->admon_aiu = $old_value_admon_aiu;
   $this->imprev_aiu = $old_value_imprev_aiu;
   $this->utilidad_aiu = $old_value_utilidad_aiu;

   $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_comando;
   $_SESSION['scriptcase']['sc_sql_ult_conexao'] = '';
   if ($nm_comando != "" && $rs = $this->Db->Execute($nm_comando))
   {
       while (!$rs->EOF) 
       { 
              $rs->fields[0] = str_replace(',', '.', $rs->fields[0]);
              $rs->fields[0] = (strpos(strtolower($rs->fields[0]), "e")) ? (float)$rs->fields[0] : $rs->fields[0];
              $rs->fields[0] = (string)$rs->fields[0];
              $nmgp_def_dados .= $rs->fields[1] . "?#?" ; 
              $nmgp_def_dados .= $rs->fields[0] . "?#?N?@?" ; 
              $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_pacientes_mob']['Lookup_arl_gs'][] = $rs->fields[0];
              $rs->MoveNext() ; 
       } 
       $rs->Close() ; 
   } 
   elseif ($GLOBALS["NM_ERRO_IBASE"] != 1 && $nm_comando != "")  
   {  
       $this->Erro->mensagem(__FILE__, __LINE__, "banco", $this->Ini->Nm_lang['lang_errm_dber'], $this->Db->ErrorMsg()); 
       exit; 
   } 
   $GLOBALS["NM_ERRO_IBASE"] = 0; 
   $x = 0; 
   $arl_gs_look = ""; 
   $todox = str_replace("?#?@?#?", "?#?@ ?#?", trim($nmgp_def_dados)) ; 
   $todo  = explode("?@?", $todox) ; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->arl_gs_1))
          {
              foreach ($this->arl_gs_1 as $tmp_arl_gs)
              {
                  if (trim($tmp_arl_gs) === trim($cadaselect[1])) { $arl_gs_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->arl_gs) === trim($cadaselect[1])) { $arl_gs_look .= $cadaselect[0]; } 
          $x++; 
   }

?>
<input type="hidden" name="arl_gs" value="<?php echo $this->form_encode_input($arl_gs) . "\">" . $arl_gs_look . ""; ?>
<?php } else { ?>
<?php
   $todo = $this->Form_lookup_arl_gs();
   $x = 0 ; 
   $arl_gs_look = ""; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->arl_gs_1))
          {
              foreach ($this->arl_gs_1 as $tmp_arl_gs)
              {
                  if (trim($tmp_arl_gs) === trim($cadaselect[1])) { $arl_gs_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->arl_gs) === trim($cadaselect[1])) { $arl_gs_look .= $cadaselect[0]; } 
          $x++; 
   }
          if (empty($arl_gs_look))
          {
              $arl_gs_look = $this->arl_gs;
          }
   $x = 0; 
   echo "<span id=\"id_read_on_arl_gs\" class=\"css_arl_gs_line\" style=\"" .  $sStyleReadLab_arl_gs . "\">" . $this->form_format_readonly("arl_gs", $this->form_encode_input($arl_gs_look)) . "</span><span id=\"id_read_off_arl_gs\" class=\"css_read_off_arl_gs" . $this->classes_100perc_fields['span_input'] . "\" style=\"white-space: nowrap; " . $sStyleReadInp_arl_gs . "\">";
   echo " <span id=\"idAjaxSelect_arl_gs\" class=\"" . $this->classes_100perc_fields['span_select'] . "\"><select class=\"sc-js-input scFormObjectOdd css_arl_gs_obj" . $this->classes_100perc_fields['input'] . "\" style=\"\" id=\"id_sc_field_arl_gs\" name=\"arl_gs\" size=\"1\" alt=\"{type: 'select', enterTab: true}\">" ; 
   echo "\r" ; 
   $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_pacientes_mob']['Lookup_arl_gs'][] = ''; 
   echo "  <option value=\"\">" . str_replace("<", "&lt;"," ") . "</option>" ; 
   while (!empty($todo[$x]) && !$nm_nao_carga) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          echo "  <option value=\"$cadaselect[1]\"" ; 
          if (trim($this->arl_gs) === trim($cadaselect[1])) 
          {
              echo " selected" ; 
          }
          if (strtoupper($cadaselect[2]) == "S") 
          {
              if (empty($this->arl_gs)) 
              {
                  echo " selected" ;
              } 
           } 
          echo ">" . str_replace('<', '&lt;',$cadaselect[0]) . "</option>" ; 
          echo "\r" ; 
          $x++ ; 
   }  ; 
   echo " </select></span>" ; 
   echo "\r" ; 
   echo "</span>";
?> 
<?php  }?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_arl_gs_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_arl_gs_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 






   </tr>
</TABLE></div><!-- bloco_f -->
   </td></tr></table>
   </div>
