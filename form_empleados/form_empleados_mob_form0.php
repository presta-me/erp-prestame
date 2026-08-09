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
 <TITLE><?php if ('novo' == $this->nmgp_opcao) { echo strip_tags("Agregar empleado"); } else { echo strip_tags("Actualizar empleado"); } ?></TITLE>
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
.css_read_off_fnacimiento button {
	background-color: transparent;
	border: 0;
	padding: 0
}
.css_read_off_fecha_ing button {
	background-color: transparent;
	border: 0;
	padding: 0
}
.css_read_off_fechafin button {
	background-color: transparent;
	border: 0;
	padding: 0
}
.css_read_off_fechaeps button {
	background-color: transparent;
	border: 0;
	padding: 0
}
.css_read_off_fechaarl button {
	background-color: transparent;
	border: 0;
	padding: 0
}
.css_read_off_fechapen button {
	background-color: transparent;
	border: 0;
	padding: 0
}
.css_read_off_fechafondocesa button {
	background-color: transparent;
	border: 0;
	padding: 0
}
.css_read_off_fechacaja button {
	background-color: transparent;
	border: 0;
	padding: 0
}
.css_read_off_fexpcarnet button {
	background-color: transparent;
	border: 0;
	padding: 0
}
.css_read_off_fvencecarnet button {
	background-color: transparent;
	border: 0;
	padding: 0
}
.css_read_off_fecharetiro button {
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
 if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_mob']['embutida_pdf']))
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
 <link rel="stylesheet" type="text/css" href="<?php echo $this->Ini->path_link ?>form_empleados/form_empleados_<?php echo strtolower($_SESSION['scriptcase']['reg_conf']['css_dir']) ?>.css" />

<script>
var scFocusFirstErrorField = false;
var scFocusFirstErrorName  = "<?php echo $this->scFormFocusErrorName; ?>";
</script>

<?php
include_once("form_empleados_mob_sajax_js.php");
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
    if (document.getElementById("sc_b_navpage_t")) document.getElementById("sc_b_navpage_t").innerHTML = str_navpage;
    if (document.getElementById("sc_b_navpage_b")) document.getElementById("sc_b_navpage_b").innerHTML = str_navpage;
}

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
     if (F_name == "presentacion")
     {
        $('input[name="presentacion"]').prop("disabled", F_opc);
        if (F_opc == "disabled" || F_opc == true) {
            $('input[name="presentacion"]').addClass("scFormInputDisabled");
        }
        else {
            $('input[name="presentacion"]').removeClass("scFormInputDisabled");
        }
     }
     if (F_name == "id_empleado")
     {
        $('input[name="id_empleado"]').prop("disabled", F_opc);
        if (F_opc == "disabled" || F_opc == true) {
            $('input[name="id_empleado"]').addClass("scFormInputDisabled");
        }
        else {
            $('input[name="id_empleado"]').removeClass("scFormInputDisabled");
        }
     }
  }
 } // nm_field_disabled
<?php

include_once('form_empleados_mob_jquery.php');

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

  $("#hidden_bloco_1,#hidden_bloco_2,#hidden_bloco_3,#hidden_bloco_4,#hidden_bloco_5,#hidden_bloco_7,#hidden_bloco_8,#hidden_bloco_10").each(function() {
   $(this.rows[0]).bind("click", {block: this}, toggleBlock)
                  .mouseover(function() { $(this).css("cursor", "pointer"); })
                  .mouseout(function() { $(this).css("cursor", ""); });
  });

  sc_form_onload();

  $(document).bind('drop dragover', function (e) {
      e.preventDefault();
  });

  var i, iTestWidth, iMaxLabelWidth = 0, $labelList = $(".scUiLabelWidthFix");
  for (i = 0; i < $labelList.length; i++) {
    iTestWidth = $($labelList[i]).width();
    sTestWidth = iTestWidth + "";
    if ("" == iTestWidth) {
      iTestWidth = 0;
    }
    else if ("px" == sTestWidth.substr(sTestWidth.length - 2)) {
      iTestWidth = parseInt(sTestWidth.substr(0, sTestWidth.length - 2));
    }
    iMaxLabelWidth = Math.max(iMaxLabelWidth, iTestWidth);
  }
  if (0 < iMaxLabelWidth) {
    $(".scUiLabelWidthFix").css("width", iMaxLabelWidth + "px");
  }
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
    "hidden_bloco_5": true,
    "hidden_bloco_7": true,
    "hidden_bloco_8": true,
    "hidden_bloco_10": true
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
    if ("hidden_bloco_11" == block_id) {
      scAjaxDetailHeight("form_empleados_capacitacion", "400");
    }
    if ("hidden_bloco_12" == block_id) {
      scAjaxDetailHeight("form_rh_historico_contrato", "400");
    }
    if ("hidden_bloco_13" == block_id) {
      scAjaxDetailHeight("form_rh_vacaciones_periodo", "700");
    }
    if ("hidden_bloco_14" == block_id) {
      scAjaxDetailHeight("form_rh_novedades_periodicas", $($("#nmsc_iframe_liga_form_rh_novedades_periodicas")[0].contentWindow.document).innerHeight());
    }
    if ("hidden_bloco_15" == block_id) {
      scAjaxDetailHeight("form_rh_resultados_examenes_detalles", "500");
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


  $(".sc-ui-autocomp-lugarnac", elem).on("focus", function() {
   var sId = $(this).attr("id").substr(6);
   scEventControl_data[sId]["autocomp"] = true;
  }).on("blur", function() {
   var sId = $(this).attr("id").substr(6), sRow = "lugarnac" != sId ? sId.substr(8) : "";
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
   minimumInputLength: 1,
   language: {
    inputTooShort: function() {
     return "<?php echo sprintf($this->Ini->Nm_lang['lang_autocomp_tooshort'], 1) ?>";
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
    url: "form_empleados_mob.php",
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
      nmgp_parms: "NM_ajax_opcao?#?autocomp_lugarnac",
      script_case_init: document.F2.script_case_init.value
     }
     return query;
    }
   }
  }).on("change", function(e) {
   var sId = $(this).attr("id").substr(6);
   $("#id_sc_field_" + sId).trigger("change");
  }).on("select2:open", function(e) {
   var sId = $(this).attr("id").substr(6), sRow = "lugarnac" != sId ? sId.substr(8) : "";
   sc_form_empleados_mob_lugarnac_onfocus("id_sc_field_" + sId, sRow);
  }).on("select2:close", function(e) {
   var sId = $(this).attr("id").substr(6);
   $("#id_sc_field_" + sId).trigger("blur");
  }).on("select2:select", function(e) {
   var sId = $(this).attr("id").substr(6);
   $("#id_sc_field_" + sId).val(e.params.data.id);
  });

  $(".sc-ui-autocomp-immediate_boss", elem).on("focus", function() {
   var sId = $(this).attr("id").substr(6);
   scEventControl_data[sId]["autocomp"] = true;
  }).on("blur", function() {
   var sId = $(this).attr("id").substr(6), sRow = "immediate_boss" != sId ? sId.substr(14) : "";
   if ("" == $(this).val()) {
    var hasChanged = "" != $("#id_sc_field_" + sId).val();
    $("#id_sc_field_" + sId).val("");
    if (hasChanged) {
     if ('function' == typeof do_ajax_form_empleados_mob_event_immediate_boss_onchange) { do_ajax_form_empleados_mob_event_immediate_boss_onchange(sRow); }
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
   source: function (request, response) {
    $.ajax({
     url: "form_empleados_mob.php",
     dataType: "json",
     data: {
      term: request.term,
      nmgp_opcao: "ajax_autocomp",
      nmgp_parms: "NM_ajax_opcao?#?autocomp_immediate_boss",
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
    var sId = $(this).attr("id").substr(6), sRow = 'immediate_boss' != sId ? sId.substr(14) : '';
    $("#id_sc_field_" + sId).val(ui.item.value);
    $(this).val(ui.item.label);
    event.preventDefault();
   },
   select: function (event, ui) {
    var sId = $(this).attr("id").substr(6), sRow = 'immediate_boss' != sId ? sId.substr(14) : '';
    $("#id_sc_field_" + sId).val(ui.item.value);
    $(this).val(ui.item.label);
    event.preventDefault();
    $("#id_sc_field_" + sId).trigger("focus");
   }
  });
  $("#id_ac_immediate_boss", elem).on("focus", function() {
    $("#id_sc_field_immediate_boss").trigger("focus");
  }).on("blur", function() {
    $("#id_sc_field_immediate_boss").trigger("blur");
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
   minimumInputLength: 1,
   language: {
    inputTooShort: function() {
     return "<?php echo sprintf($this->Ini->Nm_lang['lang_autocomp_tooshort'], 1) ?>";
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
    url: "form_empleados_mob.php",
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
   sc_form_empleados_mob_pais_onfocus("id_sc_field_" + sId, sRow);
  }).on("select2:close", function(e) {
   var sId = $(this).attr("id").substr(6);
   $("#id_sc_field_" + sId).trigger("blur");
  }).on("select2:select", function(e) {
   var sId = $(this).attr("id").substr(6);
   $("#id_sc_field_" + sId).val(e.params.data.id);
  });

  $(".sc-ui-autocomp-operador_pila", elem).on("focus", function() {
   var sId = $(this).attr("id").substr(6);
   scEventControl_data[sId]["autocomp"] = true;
  }).on("blur", function() {
   var sId = $(this).attr("id").substr(6), sRow = "operador_pila" != sId ? sId.substr(13) : "";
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
    url: "form_empleados_mob.php",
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
      nmgp_parms: "NM_ajax_opcao?#?autocomp_operador_pila",
      script_case_init: document.F2.script_case_init.value
     }
     return query;
    }
   }
  }).on("change", function(e) {
   var sId = $(this).attr("id").substr(6);
   $("#id_sc_field_" + sId).trigger("change");
  }).on("select2:open", function(e) {
   var sId = $(this).attr("id").substr(6), sRow = "operador_pila" != sId ? sId.substr(13) : "";
   sc_form_empleados_mob_operador_pila_onfocus("id_sc_field_" + sId, sRow);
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
$str_iframe_body = ('F' == $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_mob']['run_iframe'] || 'R' == $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_mob']['run_iframe']) ? 'margin: 2px;' : '';
 if (isset($_SESSION['nm_aba_bg_color']))
 {
     $this->Ini->cor_bg_grid = $_SESSION['nm_aba_bg_color'];
     $this->Ini->img_fun_pag = $_SESSION['nm_aba_bg_img'];
 }
if ($GLOBALS["erro_incl"] == 1)
{
    $this->nmgp_opcao = "novo";
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_mob']['opc_ant'] = "novo";
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_mob']['recarga'] = "novo";
}
if (empty($_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_mob']['recarga']))
{
    $opcao_botoes = $this->nmgp_opcao;
}
else
{
    $opcao_botoes = $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_mob']['recarga'];
}
    $remove_margin = isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_mob']['dashboard_info']['remove_margin']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_mob']['dashboard_info']['remove_margin'] ? 'margin: 0; ' : '';
    $remove_border = '';
    $vertical_center = '';
?>
<body class="scFormPage" style="<?php echo $remove_margin . $str_iframe_body . $vertical_center; ?>">
<?php

if (isset($_SESSION['scriptcase']['form_empleados']['error_buffer']) && '' != $_SESSION['scriptcase']['form_empleados']['error_buffer'])
{
    echo $_SESSION['scriptcase']['form_empleados']['error_buffer'];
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
 include_once("form_empleados_mob_js0.php");
?>
<script type="text/javascript"> 
nmdg_enter_tab = true;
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
<form  name="F1" method="post" enctype="multipart/form-data" 
               action="form_empleados_mob.php" 
               onsubmit="return false;" 
               target="_self">
<input type="hidden" name="nmgp_url_saida" value="">
<?php
if ('novo' == $this->nmgp_opcao || 'incluir' == $this->nmgp_opcao)
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_mob']['insert_validation'] = md5(time() . rand(1, 99999));
?>
<input type="hidden" name="nmgp_ins_valid" value="<?php echo $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_mob']['insert_validation']; ?>">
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
<input type="hidden" name="upload_file_flag" value="">
<input type="hidden" name="upload_file_check" value="">
<input type="hidden" name="upload_file_name" value="">
<input type="hidden" name="upload_file_temp" value="">
<input type="hidden" name="upload_file_libs" value="">
<input type="hidden" name="upload_file_height" value="">
<input type="hidden" name="upload_file_width" value="">
<input type="hidden" name="upload_file_aspect" value="">
<input type="hidden" name="upload_file_type" value="">
<input type="hidden" name="id_t" value="<?php  echo $this->form_encode_input($this->id_t) ?>">
<input type="hidden" name="foto_salva" value="<?php  echo $this->form_encode_input($this->foto) ?>">
<input type="hidden" name="firma_digital_salva" value="<?php  echo $this->form_encode_input($this->firma_digital) ?>">
<input type="hidden" name="_sc_force_mobile" id="sc-id-mobile-control" value="" />
<?php
$_SESSION['scriptcase']['error_span_title']['form_empleados_mob'] = $this->Ini->Error_icon_span;
$_SESSION['scriptcase']['error_icon_title']['form_empleados_mob'] = '' != $this->Ini->Err_ico_title ? $this->Ini->path_icones . '/' . $this->Ini->Err_ico_title : '';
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
<table id="main_table_form"  align="center" cellpadding=0 cellspacing=0 >
 <tr>
  <td>
  <div class="scFormBorder" style="<?php echo (isset($remove_border) ? $remove_border : ''); ?>">
   <table width='100%' cellspacing=0 cellpadding=0>
<?php
  if (!$this->Embutida_call && (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_mob']['mostra_cab']) || $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_mob']['mostra_cab'] != "N") && (!$_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_mob']['dashboard_info']['under_dashboard'] || !$_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_mob']['dashboard_info']['compact_mode'] || $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_mob']['dashboard_info']['maximized']))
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
        	<td id="lin1_col1" class="scFormHeaderFont"><span><?php if ($this->nmgp_opcao == "novo") { echo "Agregar empleado"; } else { echo "Actualizar empleado"; } ?></span></td>
            <td id="lin1_col2" class="scFormHeaderFont"><span><span id="head_mark_presentacion_0"><?php echo $this->presentacion ?></span></span></td>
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
if (($this->Embutida_form || !$this->Embutida_call || $this->Grid_editavel || $this->Embutida_multi || ($this->Embutida_call && 'on' == $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_mob']['embutida_liga_form_btn_nav'])) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_mob']['run_iframe'] != "F" && $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_mob']['run_iframe'] != "R")
{
?>
    <table style="border-collapse: collapse; border-width: 0px; width: 100%"><tr><td class="scFormToolbar" style="padding: 0px; spacing: 0px">
    <table style="border-collapse: collapse; border-width: 0px; width: 100%">
    <tr> 
     <td nowrap align="left" valign="middle" width="33%" class="scFormToolbarPadding"> 
<?php
}
if (($this->Embutida_form || !$this->Embutida_call || $this->Grid_editavel || $this->Embutida_multi || ($this->Embutida_call && 'on' == $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_mob']['embutida_liga_form_btn_nav'])) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_mob']['run_iframe'] != "F" && $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_mob']['run_iframe'] != "R")
{
    $NM_btn = false;
    if ($opcao_botoes != "novo") {
        $sCondStyle = ($this->nmgp_botoes['delete'] == "on") ? '' : 'display: none;';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "bexcluir", "scBtnFn_sys_format_exc()", "scBtnFn_sys_format_exc()", "sc_b_del_t", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "__NM_HINT__ (Ctrl + Delete)", "sc-unique-btn-19", "", "");?>
 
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
       <?php echo nmButtonOutput($this->arr_buttons, "bnovo", "scBtnFn_sys_format_inc()", "scBtnFn_sys_format_inc()", "sc_b_new_t", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "__NM_HINT__ (Ctrl + Enter)", "sc-unique-btn-20", "", "");?>
 
<?php
        $NM_btn = true;
    }
    if (($opcao_botoes == "novo") && (!$this->Embutida_call || $this->sc_evento == "novo" || $this->sc_evento == "insert" || $this->sc_evento == "incluir")) {
        $sCondStyle = ($this->nmgp_botoes['insert'] == "on") ? '' : 'display: none;';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "bincluir", "scBtnFn_sys_format_inc()", "scBtnFn_sys_format_inc()", "sc_b_ins_t", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "__NM_HINT__ (Ctrl + Enter)", "sc-unique-btn-21", "", "");?>
 
<?php
        $NM_btn = true;
    }
    if (($opcao_botoes == "novo") && (!$this->Embutida_call || $this->sc_evento == "novo" || $this->sc_evento == "insert" || $this->sc_evento == "incluir")) {
        $sCondStyle = ($this->nmgp_botoes['insert'] == "on" && $this->nmgp_botoes['cancel'] == "on") && ($this->nm_flag_saida_novo != "S" || $this->nmgp_botoes['exit'] != "on") ? '' : 'display: none;';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "bcancelar", "scBtnFn_sys_format_cnl()", "scBtnFn_sys_format_cnl()", "sc_b_sai_t", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "__NM_HINT__ (Escape)", "sc-unique-btn-22", "", "");?>
 
<?php
        $NM_btn = true;
    }
    if ($opcao_botoes != "novo") {
        $sCondStyle = ($this->nmgp_botoes['update'] == "on") ? '' : 'display: none;';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "balterar", "scBtnFn_sys_format_alt()", "scBtnFn_sys_format_alt()", "sc_b_upd_t", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "__NM_HINT__ (Ctrl + S)", "sc-unique-btn-23", "", "");?>
 
<?php
        $NM_btn = true;
    }
?> 
     </td> 
     <td nowrap align="right" valign="middle" width="33%" class="scFormToolbarPadding"> 
<?php 
    if ($opcao_botoes != "novo") {
        $sCondStyle = ($this->nmgp_botoes['first'] == "on") ? '' : 'display: none;';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "binicio", "scBtnFn_sys_format_ini()", "scBtnFn_sys_format_ini()", "sc_b_ini_t", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "__NM_HINT__ (Ctrl + Shift + &#8592;)", "sc-unique-btn-24", "", "");?>
 
<?php
        $NM_btn = true;
    }
    if ($opcao_botoes != "novo") {
        $sCondStyle = ($this->nmgp_botoes['back'] == "on") ? '' : 'display: none;';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "bretorna", "scBtnFn_sys_format_ret()", "scBtnFn_sys_format_ret()", "sc_b_ret_t", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "__NM_HINT__ (Ctrl + &#8592;)", "sc-unique-btn-25", "", "");?>
 
<?php
        $NM_btn = true;
    }
if ($opcao_botoes != "novo" && $this->nmgp_botoes['navpage'] == "on")
{
?> 
     <span nowrap id="sc_b_navpage_t" class="scFormToolbarPadding"></span> 
<?php 
}
    if ($opcao_botoes != "novo") {
        $sCondStyle = ($this->nmgp_botoes['forward'] == "on") ? '' : 'display: none;';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "bavanca", "scBtnFn_sys_format_ava()", "scBtnFn_sys_format_ava()", "sc_b_avc_t", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "__NM_HINT__ (Ctrl + &#8594;)", "sc-unique-btn-26", "", "");?>
 
<?php
        $NM_btn = true;
    }
    if ($opcao_botoes != "novo") {
        $sCondStyle = ($this->nmgp_botoes['last'] == "on") ? '' : 'display: none;';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "bfinal", "scBtnFn_sys_format_fim()", "scBtnFn_sys_format_fim()", "sc_b_fim_t", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "__NM_HINT__ (Ctrl + Shift + &#8594;)", "sc-unique-btn-27", "", "");?>
 
<?php
        $NM_btn = true;
    }
    if ('' != $this->url_webhelp) {
        $sCondStyle = '';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "bhelp", "scBtnFn_sys_format_hlp()", "scBtnFn_sys_format_hlp()", "sc_b_hlp_t", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "__NM_HINT__ (F1)", "", "", "");?>
 
<?php
        $NM_btn = true;
    }
    if (($opcao_botoes == "novo") && (isset($_SESSION['scriptcase']['nm_sc_retorno']) && !empty($_SESSION['scriptcase']['nm_sc_retorno']) && ($nm_apl_dependente != 1 || $this->nm_Start_new) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_mob']['run_iframe'] != "F" && $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_mob']['run_iframe'] != "R") && (!$this->Embutida_call) && ((!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_mob']['dashboard_info']['under_dashboard']) || !$_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_mob']['dashboard_info']['under_dashboard']))) {
        $sCondStyle = (($this->nm_flag_saida_novo == "S" || ($this->nm_Start_new && !$this->aba_iframe)) && $this->nmgp_botoes['exit'] == "on") ? '' : 'display: none;';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "bvoltar", "scBtnFn_sys_format_sai()", "scBtnFn_sys_format_sai()", "sc_b_sai_t", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "", "sc-unique-btn-28", "", "");?>
 
<?php
        $NM_btn = true;
    }
    if (($opcao_botoes == "novo") && (!isset($_SESSION['scriptcase']['nm_sc_retorno']) || empty($_SESSION['scriptcase']['nm_sc_retorno']) || $nm_apl_dependente == 1 || $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_mob']['run_iframe'] == "F" || $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_mob']['run_iframe'] == "R") && (!$this->Embutida_call) && ((!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_mob']['dashboard_info']['under_dashboard']) || !$_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_mob']['dashboard_info']['under_dashboard']))) {
        $sCondStyle = ($this->nm_flag_saida_novo == "S" && $this->nmgp_botoes['exit'] == "on") ? '' : 'display: none;';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "bvoltar", "scBtnFn_sys_format_sai()", "scBtnFn_sys_format_sai()", "sc_b_sai_t", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "", "sc-unique-btn-29", "", "");?>
 
<?php
        $NM_btn = true;
    }
    if (($opcao_botoes != "novo") && (!$this->Embutida_call) && ((!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_mob']['dashboard_info']['under_dashboard']) || !$_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_mob']['dashboard_info']['under_dashboard'] || (isset($this->is_calendar_app) && $this->is_calendar_app)))) {
        $sCondStyle = (isset($_SESSION['scriptcase']['nm_sc_retorno']) && !empty($_SESSION['scriptcase']['nm_sc_retorno']) && $nm_apl_dependente != 1 && $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_mob']['run_iframe'] != "F" && $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_mob']['run_iframe'] != "R" && !$this->aba_iframe && $this->nmgp_botoes['exit'] == "on") ? '' : 'display: none;';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "bsair", "scBtnFn_sys_format_sai()", "scBtnFn_sys_format_sai()", "sc_b_sai_t", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "__NM_HINT__ (Alt + Q)", "sc-unique-btn-30", "", "");?>
 
<?php
        $NM_btn = true;
    }
    if (($opcao_botoes != "novo") && (!$this->Embutida_call) && ((!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_mob']['dashboard_info']['under_dashboard']) || !$_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_mob']['dashboard_info']['under_dashboard'] || (isset($this->is_calendar_app) && $this->is_calendar_app)))) {
        $sCondStyle = (!isset($_SESSION['scriptcase']['nm_sc_retorno']) || empty($_SESSION['scriptcase']['nm_sc_retorno']) || $nm_apl_dependente == 1 || $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_mob']['run_iframe'] == "F" || $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_mob']['run_iframe'] == "R" || $this->aba_iframe || $this->nmgp_botoes['exit'] != "on") && ($_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_mob']['run_iframe'] != "R" && $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_mob']['run_iframe'] != "F" && $this->nmgp_botoes['exit'] == "on") && ($nm_apl_dependente == 1 && $this->nmgp_botoes['exit'] == "on") ? '' : 'display: none;';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "bvoltar", "scBtnFn_sys_format_sai()", "scBtnFn_sys_format_sai()", "sc_b_sai_t", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "", "sc-unique-btn-31", "", "");?>
 
<?php
        $NM_btn = true;
    }
    if (($opcao_botoes != "novo") && (!$this->Embutida_call) && ((!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_mob']['dashboard_info']['under_dashboard']) || !$_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_mob']['dashboard_info']['under_dashboard'] || (isset($this->is_calendar_app) && $this->is_calendar_app)))) {
        $sCondStyle = (!isset($_SESSION['scriptcase']['nm_sc_retorno']) || empty($_SESSION['scriptcase']['nm_sc_retorno']) || $nm_apl_dependente == 1 || $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_mob']['run_iframe'] == "F" || $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_mob']['run_iframe'] == "R" || $this->aba_iframe || $this->nmgp_botoes['exit'] != "on") && ($_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_mob']['run_iframe'] != "R" && $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_mob']['run_iframe'] != "F" && $this->nmgp_botoes['exit'] == "on") && ($nm_apl_dependente != 1 || $this->nmgp_botoes['exit'] != "on") && ((!$this->aba_iframe || $this->is_calendar_app) && $this->nmgp_botoes['exit'] == "on") ? '' : 'display: none;';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "bsair", "scBtnFn_sys_format_sai()", "scBtnFn_sys_format_sai()", "sc_b_sai_t", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "__NM_HINT__ (Alt + Q)", "sc-unique-btn-32", "", "");?>
 
<?php
        $NM_btn = true;
    }
}
if (($this->Embutida_form || !$this->Embutida_call || $this->Grid_editavel || $this->Embutida_multi || ($this->Embutida_call && 'on' == $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_mob']['embutida_liga_form_btn_nav'])) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_mob']['run_iframe'] != "F" && $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_mob']['run_iframe'] != "R")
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
       if (!empty($_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_mob']['where_filter']))
       {
           $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_mob']['empty_filter'] = true;
       }
  }
?>
<script type="text/javascript">
var pag_ativa = "form_empleados_mob_form0";
</script>
<ul class="scTabLine sc-ui-page-tab-line">
<?php
    $this->tabCssClass = array(
        'form_empleados_mob_form0' => array(
            'title' => "Info. General",
            'class' => $nmgp_num_form == "form_empleados_mob_form0" ? "scTabActive" : "scTabInactive",
        ),
        'form_empleados_mob_form1' => array(
            'title' => "Info. Administrativa",
            'class' => $nmgp_num_form == "form_empleados_mob_form1" ? "scTabActive" : "scTabInactive",
        ),
        'form_empleados_mob_form2' => array(
            'title' => "Adicionales",
            'class' => $nmgp_num_form == "form_empleados_mob_form2" ? "scTabActive" : "scTabInactive",
        ),
        'form_empleados_mob_form3' => array(
            'title' => "Formación",
            'class' => $nmgp_num_form == "form_empleados_mob_form3" ? "scTabActive" : "scTabInactive",
        ),
        'form_empleados_mob_form4' => array(
            'title' => "Histórico Contratos",
            'class' => $nmgp_num_form == "form_empleados_mob_form4" ? "scTabActive" : "scTabInactive",
        ),
        'form_empleados_mob_form5' => array(
            'title' => "Periodos Vacaciones",
            'class' => $nmgp_num_form == "form_empleados_mob_form5" ? "scTabActive" : "scTabInactive",
        ),
        'form_empleados_mob_form6' => array(
            'title' => "Novedades Recurrentes",
            'class' => $nmgp_num_form == "form_empleados_mob_form6" ? "scTabActive" : "scTabInactive",
        ),
        'form_empleados_mob_form7' => array(
            'title' => "Resultados Exámenes",
            'class' => $nmgp_num_form == "form_empleados_mob_form7" ? "scTabActive" : "scTabInactive",
        ),
    );
        if (!empty($this->Ini->nm_hidden_pages)) {
                foreach ($this->Ini->nm_hidden_pages as $pageName => $pageStatus) {
                        if ('Info. General' == $pageName && 'off' == $pageStatus) {
                                $this->tabCssClass['form_empleados_mob_form0']['class'] = 'scTabInactive';
                        }
                        if ('Info. Administrativa' == $pageName && 'off' == $pageStatus) {
                                $this->tabCssClass['form_empleados_mob_form1']['class'] = 'scTabInactive';
                        }
                        if ('Adicionales' == $pageName && 'off' == $pageStatus) {
                                $this->tabCssClass['form_empleados_mob_form2']['class'] = 'scTabInactive';
                        }
                        if ('Formación' == $pageName && 'off' == $pageStatus) {
                                $this->tabCssClass['form_empleados_mob_form3']['class'] = 'scTabInactive';
                        }
                        if ('Histórico Contratos' == $pageName && 'off' == $pageStatus) {
                                $this->tabCssClass['form_empleados_mob_form4']['class'] = 'scTabInactive';
                        }
                        if ('Periodos Vacaciones' == $pageName && 'off' == $pageStatus) {
                                $this->tabCssClass['form_empleados_mob_form5']['class'] = 'scTabInactive';
                        }
                        if ('Novedades Recurrentes' == $pageName && 'off' == $pageStatus) {
                                $this->tabCssClass['form_empleados_mob_form6']['class'] = 'scTabInactive';
                        }
                        if ('Resultados Exámenes' == $pageName && 'off' == $pageStatus) {
                                $this->tabCssClass['form_empleados_mob_form7']['class'] = 'scTabInactive';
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
    $css_celula = $this->tabCssClass["form_empleados_mob_form0"]['class'];
?>
   <li id="id_form_empleados_mob_form0" class="<?php echo $css_celula; ?> sc-form-page">
    <a href="javascript: sc_exib_ocult_pag ('form_empleados_mob_form0')">
     Info. General
    </a>
   </li>
<?php
    $css_celula = $this->tabCssClass["form_empleados_mob_form1"]['class'];
?>
   <li id="id_form_empleados_mob_form1" class="<?php echo $css_celula; ?> sc-form-page">
    <a href="javascript: sc_exib_ocult_pag ('form_empleados_mob_form1')">
     Info. Administrativa
    </a>
   </li>
<?php
    $css_celula = $this->tabCssClass["form_empleados_mob_form2"]['class'];
?>
   <li id="id_form_empleados_mob_form2" class="<?php echo $css_celula; ?> sc-form-page">
    <a href="javascript: sc_exib_ocult_pag ('form_empleados_mob_form2')">
     Adicionales
    </a>
   </li>
<?php
    $css_celula = $this->tabCssClass["form_empleados_mob_form3"]['class'];
?>
   <li id="id_form_empleados_mob_form3" class="<?php echo $css_celula; ?> sc-form-page">
    <a href="javascript: sc_exib_ocult_pag ('form_empleados_mob_form3')">
     Formación
    </a>
   </li>
<?php
    $css_celula = $this->tabCssClass["form_empleados_mob_form4"]['class'];
?>
   <li id="id_form_empleados_mob_form4" class="<?php echo $css_celula; ?> sc-form-page">
    <a href="javascript: sc_exib_ocult_pag ('form_empleados_mob_form4')">
     Histórico Contratos
    </a>
   </li>
<?php
    $css_celula = $this->tabCssClass["form_empleados_mob_form5"]['class'];
?>
   <li id="id_form_empleados_mob_form5" class="<?php echo $css_celula; ?> sc-form-page">
    <a href="javascript: sc_exib_ocult_pag ('form_empleados_mob_form5')">
     Periodos Vacaciones
    </a>
   </li>
<?php
    $css_celula = $this->tabCssClass["form_empleados_mob_form6"]['class'];
?>
   <li id="id_form_empleados_mob_form6" class="<?php echo $css_celula; ?> sc-form-page">
    <a href="javascript: sc_exib_ocult_pag ('form_empleados_mob_form6')">
     Novedades Recurrentes
    </a>
   </li>
<?php
    $css_celula = $this->tabCssClass["form_empleados_mob_form7"]['class'];
?>
   <li id="id_form_empleados_mob_form7" class="<?php echo $css_celula; ?> sc-form-page">
    <a href="javascript: sc_exib_ocult_pag ('form_empleados_mob_form7')">
     Resultados Exámenes
    </a>
   </li>
</ul>
<div style='clear:both'></div>
</td></tr> 
<tr><td style="padding: 0px">
<div id="form_empleados_mob_form0" style='display: none; width: 1px; height: 0px; overflow: scroll'>
<?php $sc_hidden_no = 1; $sc_hidden_yes = 0; ?>
   <a name="bloco_0"></a>
   <table width="100%" height="100%" cellpadding="0" cellspacing=0><tr valign="top"><td width="100%" height="">
<div id="div_hidden_bloco_0"><!-- bloco_c -->
<?php
?>
<TABLE align="center" id="hidden_bloco_0" class="scFormTable<?php echo $this->classes_100perc_fields['table'] ?>" width="100%" style="height: 100%;"><input type="hidden" name="foto_ul_name" id="id_sc_field_foto_ul_name" value="<?php echo $this->form_encode_input($this->foto_ul_name);?>">
<input type="hidden" name="foto_ul_type" id="id_sc_field_foto_ul_type" value="<?php echo $this->form_encode_input($this->foto_ul_type);?>">
<input type="hidden" name="firma_digital_ul_name" id="id_sc_field_firma_digital_ul_name" value="<?php echo $this->form_encode_input($this->firma_digital_ul_name);?>">
<input type="hidden" name="firma_digital_ul_type" id="id_sc_field_firma_digital_ul_type" value="<?php echo $this->form_encode_input($this->firma_digital_ul_type);?>">
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['foto']))
    {
        $this->nm_new_label['foto'] = "";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $foto = $this->foto;
   $sStyleHidden_foto = '';
   if (isset($this->nmgp_cmp_hidden['foto']) && $this->nmgp_cmp_hidden['foto'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['foto']);
       $sStyleHidden_foto = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_foto = 'display: none;';
   $sStyleReadInp_foto = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['foto']) && $this->nmgp_cmp_readonly['foto'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['foto']);
       $sStyleReadLab_foto = '';
       $sStyleReadInp_foto = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['foto']) && $this->nmgp_cmp_hidden['foto'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="foto" value="<?php echo $this->form_encode_input($foto) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_foto_line" id="hidden_field_data_foto" style="<?php echo $sStyleHidden_foto; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_foto_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_foto_label" style=""><span id="id_label_foto"><?php echo $this->nm_new_label['foto']; ?></span></span><br>
 <?php $this->NM_ajax_info['varList'][] = array("var_ajax_img_foto" => $out_foto); ?><script>var var_ajax_img_foto = '<?php echo $out_foto; ?>';</script><?php if (!empty($out_foto)){ echo "<img id=\"id_ajax_img_foto\" border=\"0\" src=\"$out_foto\"> &nbsp;" . "<span id=\"txt_ajax_img_foto\" style=\"display: none\">" . $this->form_format_readonly("foto", $foto) . "</span>"; if (!empty($foto)){ echo "<br>";} } else { echo "<img id=\"id_ajax_img_foto\" border=\"0\" style=\"display: none\"> &nbsp;<span id=\"txt_ajax_img_foto\"></span><br />"; } ?>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["foto"]) &&  $this->nmgp_cmp_readonly["foto"] == "on") { 

 ?>
<img id=\"foto_img_uploading\" style=\"display: none\" border=\"0\" src=\"" . $this->Ini->path_icones . "/scriptcase__NM__ajax_load.gif\" align=\"absmiddle\" /><input type="hidden" name="foto" value="<?php echo $this->form_encode_input($foto) . "\">" . $foto . ""; ?>
<?php } else { ?>
<span id="id_read_off_foto" class="css_read_off_foto<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_foto; ?>"><span style="display:inline-block"><span id="sc-id-upload-select-foto" class="fileinput-button fileinput-button-padding scButton_default">
 <span><?php echo $this->Ini->Nm_lang['lang_select_file'] ?></span>

 <input class="sc-js-input scFormObjectOdd css_foto_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" title="<?php echo $this->Ini->Nm_lang['lang_select_file'] ?>" type="file" name="foto[]" id="id_sc_field_foto" onchange="<?php if ($this->nmgp_opcao == "novo") {echo "if (document.F1.elements['sc_check_vert[" . $sc_seq_vert . "]']) { document.F1.elements['sc_check_vert[" . $sc_seq_vert . "]'].checked = true }"; }?>"></span></span>
<?php
   $sCheckInsert = "";
?>
<span id="chk_ajax_img_foto"<?php if ($this->nmgp_opcao == "novo" || empty($foto)) { echo " style=\"display: none\""; } ?>> <input type=checkbox name="foto_limpa" value="<?php echo $foto_limpa . '" '; if ($foto_limpa == "S"){echo "checked ";} ?> onclick="this.value = ''; if (this.checked){ this.value = 'S'};<?php echo $sCheckInsert ?>"><?php echo $this->Ini->Nm_lang['lang_btns_dele_hint']; ?> &nbsp;</span><img id="foto_img_uploading" style="display: none" border="0" src="<?php echo $this->Ini->path_icones; ?>/scriptcase__NM__ajax_load.gif" align="absmiddle" /><div id="id_img_loader_foto" class="progress progress-success progress-striped active scProgressBarStart" role="progressbar" aria-valuemin="0" aria-valuemax="100" aria-valuenow="0" style="display: none"><div class="bar scProgressBarLoading">&nbsp;</div></div><img id="id_ajax_loader_foto" src="<?php echo $this->Ini->path_icones ?>/scriptcase__NM__ajax_load.gif" style="display: none" /></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_foto_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_foto_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['presentacion']))
    {
        $this->nm_new_label['presentacion'] = "";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $presentacion = $this->presentacion;
   $sStyleHidden_presentacion = '';
   if (isset($this->nmgp_cmp_hidden['presentacion']) && $this->nmgp_cmp_hidden['presentacion'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['presentacion']);
       $sStyleHidden_presentacion = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_presentacion = 'display: none;';
   $sStyleReadInp_presentacion = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['presentacion']) && $this->nmgp_cmp_readonly['presentacion'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['presentacion']);
       $sStyleReadLab_presentacion = '';
       $sStyleReadInp_presentacion = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['presentacion']) && $this->nmgp_cmp_hidden['presentacion'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="presentacion" value="<?php echo $this->form_encode_input($presentacion) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_presentacion_line" id="hidden_field_data_presentacion" style="<?php echo $sStyleHidden_presentacion; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_presentacion_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_presentacion_label" style=""><span id="id_label_presentacion"><?php echo $this->nm_new_label['presentacion']; ?></span></span><br><input type="hidden" name="presentacion" value="<?php echo $this->form_encode_input($presentacion); ?>"><span id="id_ajax_label_presentacion"><?php echo nl2br($presentacion); ?></span>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_presentacion_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_presentacion_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
   if (!isset($this->nm_new_label['activo']))
   {
       $this->nm_new_label['activo'] = "Empleado Activo";
   }
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $activo = $this->activo;
   $sStyleHidden_activo = '';
   if (isset($this->nmgp_cmp_hidden['activo']) && $this->nmgp_cmp_hidden['activo'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['activo']);
       $sStyleHidden_activo = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_activo = 'display: none;';
   $sStyleReadInp_activo = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['activo']) && $this->nmgp_cmp_readonly['activo'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['activo']);
       $sStyleReadLab_activo = '';
       $sStyleReadInp_activo = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['activo']) && $this->nmgp_cmp_hidden['activo'] == 'off') { $sc_hidden_yes++; ?>
<input type=hidden name="activo" value="<?php echo $this->form_encode_input($this->activo) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_activo_line" id="hidden_field_data_activo" style="<?php echo $sStyleHidden_activo; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_activo_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_activo_label" style=""><span id="id_label_activo"><?php echo $this->nm_new_label['activo']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["activo"]) &&  $this->nmgp_cmp_readonly["activo"] == "on") { 

$activo_look = "";
 if ($this->activo == "1") { $activo_look .= "SI" ;} 
 if ($this->activo == "2") { $activo_look .= "NO" ;} 
 if (empty($activo_look)) { $activo_look = $this->activo; }
?>
<input type="hidden" name="activo" value="<?php echo $this->form_encode_input($activo) . "\">" . $activo_look . ""; ?>
<?php } else { ?>
<?php

$activo_look = "";
 if ($this->activo == "1") { $activo_look .= "SI" ;} 
 if ($this->activo == "2") { $activo_look .= "NO" ;} 
 if (empty($activo_look)) { $activo_look = $this->activo; }
?>
<span id="id_read_on_activo" class="css_activo_line"  style="<?php echo $sStyleReadLab_activo; ?>"><?php echo $this->form_format_readonly("activo", $this->form_encode_input($activo_look)); ?></span><span id="id_read_off_activo" class="css_read_off_activo<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap; <?php echo $sStyleReadInp_activo; ?>">
 <span id="idAjaxSelect_activo" class="<?php echo $this->classes_100perc_fields['span_select'] ?>"><select class="sc-js-input scFormObjectOdd css_activo_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_activo" name="activo" size="1" alt="{type: 'select', enterTab: true}">
 <option  value="1" <?php  if ($this->activo == "1") { echo " selected" ;} ?>>SI</option>
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_mob']['Lookup_activo'][] = '1'; ?>
 <option  value="2" <?php  if ($this->activo == "2") { echo " selected" ;} ?>>NO</option>
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_mob']['Lookup_activo'][] = '2'; ?>
 </select></span>
</span><?php  }?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_activo_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_activo_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 






<?php $sStyleHidden_activo_dumb = ('' == $sStyleHidden_activo) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_activo_dumb" style="<?php echo $sStyleHidden_activo_dumb; ?>"></TD>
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
       <TD align="" valign="" class="scFormBlockFont"><?php if ('' != $this->Ini->Block_img_exp && '' != $this->Ini->Block_img_col && !$this->Ini->Export_img_zip) { echo "<table style=\"border-collapse: collapse; height: 100%; width: 100%\"><tr><td style=\"vertical-align: middle; border-width: 0px; padding: 0px 2px 0px 0px\"><img id=\"SC_blk_pdf1\" src=\"" . $this->Ini->path_icones . "/" . $this->Ini->Block_img_col . "\" style=\"border: 0px; float: left\" class=\"sc-ui-block-control\"></td><td style=\"border-width: 0px; padding: 0px; width: 100%;\" class=\"scFormBlockAlign\">"; } ?>IDENTIFICACIÓN<?php if ('' != $this->Ini->Block_img_exp && '' != $this->Ini->Block_img_col && !$this->Ini->Export_img_zip) { echo "</td></tr></table>"; } ?></TD>
       
      </TR>
     </TABLE>
    </TD>




   </tr>
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
   if (!isset($this->nm_new_label['identificatipo']))
   {
       $this->nm_new_label['identificatipo'] = "Tipo de Identificación";
   }
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $identificatipo = $this->identificatipo;
   $sStyleHidden_identificatipo = '';
   if (isset($this->nmgp_cmp_hidden['identificatipo']) && $this->nmgp_cmp_hidden['identificatipo'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['identificatipo']);
       $sStyleHidden_identificatipo = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_identificatipo = 'display: none;';
   $sStyleReadInp_identificatipo = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['identificatipo']) && $this->nmgp_cmp_readonly['identificatipo'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['identificatipo']);
       $sStyleReadLab_identificatipo = '';
       $sStyleReadInp_identificatipo = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['identificatipo']) && $this->nmgp_cmp_hidden['identificatipo'] == 'off') { $sc_hidden_yes++; ?>
<input type=hidden name="identificatipo" value="<?php echo $this->form_encode_input($this->identificatipo) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_identificatipo_line" id="hidden_field_data_identificatipo" style="<?php echo $sStyleHidden_identificatipo; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_identificatipo_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_identificatipo_label" style=""><span id="id_label_identificatipo"><?php echo $this->nm_new_label['identificatipo']; ?></span><?php if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_mob']['php_cmp_required']['identificatipo']) || $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_mob']['php_cmp_required']['identificatipo'] == "on") { ?> <span class="scFormRequiredOdd">*</span> <?php }?></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["identificatipo"]) &&  $this->nmgp_cmp_readonly["identificatipo"] == "on") { 
 
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_mob']['Lookup_identificatipo']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_mob']['Lookup_identificatipo'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_mob']['Lookup_identificatipo']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_mob']['Lookup_identificatipo'] = array(); 
}
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_mob']['Lookup_identificatipo']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_mob']['Lookup_identificatipo'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_mob']['Lookup_identificatipo']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_mob']['Lookup_identificatipo'] = array(); 
    }

   $old_value_pais = $this->pais;
   $old_value_fnacimiento = $this->fnacimiento;
   $old_value_lugarnac = $this->lugarnac;
   $old_value_fecha_ing = $this->fecha_ing;
   $old_value_fechafin = $this->fechafin;
   $old_value_salario = $this->salario;
   $old_value_immediate_boss = $this->immediate_boss;
   $old_value_operador_pila = $this->operador_pila;
   $old_value_fechaeps = $this->fechaeps;
   $old_value_fechaarl = $this->fechaarl;
   $old_value_fechapen = $this->fechapen;
   $old_value_fechafondocesa = $this->fechafondocesa;
   $old_value_fechacaja = $this->fechacaja;
   $old_value_personas_acargo = $this->personas_acargo;
   $old_value_num_hijos = $this->num_hijos;
   $old_value_fexpcarnet = $this->fexpcarnet;
   $old_value_fvencecarnet = $this->fvencecarnet;
   $this->nm_tira_formatacao();
   $this->nm_converte_datas(false);


   $unformatted_value_pais = $this->pais;
   $unformatted_value_fnacimiento = $this->fnacimiento;
   $unformatted_value_lugarnac = $this->lugarnac;
   $unformatted_value_fecha_ing = $this->fecha_ing;
   $unformatted_value_fechafin = $this->fechafin;
   $unformatted_value_salario = $this->salario;
   $unformatted_value_immediate_boss = $this->immediate_boss;
   $unformatted_value_operador_pila = $this->operador_pila;
   $unformatted_value_fechaeps = $this->fechaeps;
   $unformatted_value_fechaarl = $this->fechaarl;
   $unformatted_value_fechapen = $this->fechapen;
   $unformatted_value_fechafondocesa = $this->fechafondocesa;
   $unformatted_value_fechacaja = $this->fechacaja;
   $unformatted_value_personas_acargo = $this->personas_acargo;
   $unformatted_value_num_hijos = $this->num_hijos;
   $unformatted_value_fexpcarnet = $this->fexpcarnet;
   $unformatted_value_fvencecarnet = $this->fvencecarnet;

   $pago_auxilio_val_str = "";
   if (!empty($this->pago_auxilio))
   {
       if (is_array($this->pago_auxilio))
       {
           $Tmp_array = $this->pago_auxilio;
       }
       else
       {
           $Tmp_array = explode(";", $this->pago_auxilio);
       }
       $pago_auxilio_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $pago_auxilio_val_str)
          {
             $pago_auxilio_val_str .= ", ";
          }
          $pago_auxilio_val_str .= $Tmp_val_cmp;
       }
   }
   $prima_minimo_val_str = "";
   if (!empty($this->prima_minimo))
   {
       if (is_array($this->prima_minimo))
       {
           $Tmp_array = $this->prima_minimo;
       }
       else
       {
           $Tmp_array = explode(";", $this->prima_minimo);
       }
       $prima_minimo_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $prima_minimo_val_str)
          {
             $prima_minimo_val_str .= ", ";
          }
          $prima_minimo_val_str .= $Tmp_val_cmp;
       }
   }
   $aprobar_sol_empleado_val_str = "";
   if (!empty($this->aprobar_sol_empleado))
   {
       if (is_array($this->aprobar_sol_empleado))
       {
           $Tmp_array = $this->aprobar_sol_empleado;
       }
       else
       {
           $Tmp_array = explode(";", $this->aprobar_sol_empleado);
       }
       $aprobar_sol_empleado_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $aprobar_sol_empleado_val_str)
          {
             $aprobar_sol_empleado_val_str .= ", ";
          }
          $aprobar_sol_empleado_val_str .= $Tmp_val_cmp;
       }
   }
   $nm_comando = "SELECT idtipo_identifica, nombre  FROM tipo_identifica  ORDER BY nombre";

   $this->pais = $old_value_pais;
   $this->fnacimiento = $old_value_fnacimiento;
   $this->lugarnac = $old_value_lugarnac;
   $this->fecha_ing = $old_value_fecha_ing;
   $this->fechafin = $old_value_fechafin;
   $this->salario = $old_value_salario;
   $this->immediate_boss = $old_value_immediate_boss;
   $this->operador_pila = $old_value_operador_pila;
   $this->fechaeps = $old_value_fechaeps;
   $this->fechaarl = $old_value_fechaarl;
   $this->fechapen = $old_value_fechapen;
   $this->fechafondocesa = $old_value_fechafondocesa;
   $this->fechacaja = $old_value_fechacaja;
   $this->personas_acargo = $old_value_personas_acargo;
   $this->num_hijos = $old_value_num_hijos;
   $this->fexpcarnet = $old_value_fexpcarnet;
   $this->fvencecarnet = $old_value_fvencecarnet;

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
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_mob']['Lookup_identificatipo'][] = $rs->fields[0];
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
   $identificatipo_look = ""; 
   $todox = str_replace("?#?@?#?", "?#?@ ?#?", trim($nmgp_def_dados)) ; 
   $todo  = explode("?@?", $todox) ; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->identificatipo_1))
          {
              foreach ($this->identificatipo_1 as $tmp_identificatipo)
              {
                  if (trim($tmp_identificatipo) === trim($cadaselect[1])) { $identificatipo_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->identificatipo) === trim($cadaselect[1])) { $identificatipo_look .= $cadaselect[0]; } 
          $x++; 
   }

?>
<input type="hidden" name="identificatipo" value="<?php echo $this->form_encode_input($identificatipo) . "\">" . $identificatipo_look . ""; ?>
<?php } else { ?>
<?php
   $todo = $this->Form_lookup_identificatipo();
   $x = 0 ; 
   $identificatipo_look = ""; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->identificatipo_1))
          {
              foreach ($this->identificatipo_1 as $tmp_identificatipo)
              {
                  if (trim($tmp_identificatipo) === trim($cadaselect[1])) { $identificatipo_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->identificatipo) === trim($cadaselect[1])) { $identificatipo_look .= $cadaselect[0]; } 
          $x++; 
   }
          if (empty($identificatipo_look))
          {
              $identificatipo_look = $this->identificatipo;
          }
   $x = 0; 
   echo "<span id=\"id_read_on_identificatipo\" class=\"css_identificatipo_line\" style=\"" .  $sStyleReadLab_identificatipo . "\">" . $this->form_format_readonly("identificatipo", $this->form_encode_input($identificatipo_look)) . "</span><span id=\"id_read_off_identificatipo\" class=\"css_read_off_identificatipo" . $this->classes_100perc_fields['span_input'] . "\" style=\"white-space: nowrap; " . $sStyleReadInp_identificatipo . "\">";
   echo " <span id=\"idAjaxSelect_identificatipo\" class=\"" . $this->classes_100perc_fields['span_select'] . "\"><select class=\"sc-js-input scFormObjectOdd css_identificatipo_obj" . $this->classes_100perc_fields['input'] . "\" style=\"\" id=\"id_sc_field_identificatipo\" name=\"identificatipo\" size=\"1\" alt=\"{type: 'select', enterTab: true}\">" ; 
   echo "\r" ; 
   $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_mob']['Lookup_identificatipo'][] = ''; 
   echo "  <option value=\"\">" . str_replace("<", "&lt;"," ") . "</option>" ; 
   while (!empty($todo[$x]) && !$nm_nao_carga) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          echo "  <option value=\"$cadaselect[1]\"" ; 
          if (trim($this->identificatipo) === trim($cadaselect[1])) 
          {
              echo " selected" ; 
          }
          if (strtoupper($cadaselect[2]) == "S") 
          {
              if (empty($this->identificatipo)) 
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
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_identificatipo_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_identificatipo_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['id_empleado']))
    {
        $this->nm_new_label['id_empleado'] = "Identificación";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $id_empleado = $this->id_empleado;
   $sStyleHidden_id_empleado = '';
   if (isset($this->nmgp_cmp_hidden['id_empleado']) && $this->nmgp_cmp_hidden['id_empleado'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['id_empleado']);
       $sStyleHidden_id_empleado = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_id_empleado = 'display: none;';
   $sStyleReadInp_id_empleado = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['id_empleado']) && $this->nmgp_cmp_readonly['id_empleado'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['id_empleado']);
       $sStyleReadLab_id_empleado = '';
       $sStyleReadInp_id_empleado = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['id_empleado']) && $this->nmgp_cmp_hidden['id_empleado'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="id_empleado" value="<?php echo $this->form_encode_input($id_empleado) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_id_empleado_line" id="hidden_field_data_id_empleado" style="<?php echo $sStyleHidden_id_empleado; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_id_empleado_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_id_empleado_label" style=""><span id="id_label_id_empleado"><?php echo $this->nm_new_label['id_empleado']; ?></span><?php if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_mob']['php_cmp_required']['id_empleado']) || $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_mob']['php_cmp_required']['id_empleado'] == "on") { ?> <span class="scFormRequiredOdd">*</span> <?php }?></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["id_empleado"]) &&  $this->nmgp_cmp_readonly["id_empleado"] == "on") { 

 ?>
<input type="hidden" name="id_empleado" value="<?php echo $this->form_encode_input($id_empleado) . "\">" . $id_empleado . ""; ?>
<?php } else { ?>
<span id="id_read_on_id_empleado" class="sc-ui-readonly-id_empleado css_id_empleado_line" style="<?php echo $sStyleReadLab_id_empleado; ?>"><?php echo $this->form_format_readonly("id_empleado", $this->form_encode_input($this->id_empleado)); ?></span><span id="id_read_off_id_empleado" class="css_read_off_id_empleado<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_id_empleado; ?>">
 <input class="sc-js-input scFormObjectOdd css_id_empleado_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_id_empleado" type=text name="id_empleado" value="<?php echo $this->form_encode_input($id_empleado) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=34"; } ?> maxlength=30 alt="{datatype: 'text', maxLength: 30, allowedChars: '<?php echo $this->allowedCharsCharset("0123456789") ?>', lettersCase: '', enterTab: true, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_id_empleado_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_id_empleado_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['digito_verificacion']))
    {
        $this->nm_new_label['digito_verificacion'] = "Dígito Verificación";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $digito_verificacion = $this->digito_verificacion;
   $sStyleHidden_digito_verificacion = '';
   if (isset($this->nmgp_cmp_hidden['digito_verificacion']) && $this->nmgp_cmp_hidden['digito_verificacion'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['digito_verificacion']);
       $sStyleHidden_digito_verificacion = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_digito_verificacion = 'display: none;';
   $sStyleReadInp_digito_verificacion = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['digito_verificacion']) && $this->nmgp_cmp_readonly['digito_verificacion'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['digito_verificacion']);
       $sStyleReadLab_digito_verificacion = '';
       $sStyleReadInp_digito_verificacion = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['digito_verificacion']) && $this->nmgp_cmp_hidden['digito_verificacion'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="digito_verificacion" value="<?php echo $this->form_encode_input($digito_verificacion) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_digito_verificacion_line" id="hidden_field_data_digito_verificacion" style="<?php echo $sStyleHidden_digito_verificacion; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_digito_verificacion_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_digito_verificacion_label" style=""><span id="id_label_digito_verificacion"><?php echo $this->nm_new_label['digito_verificacion']; ?></span></span><br><input type="hidden" name="digito_verificacion" value="<?php echo $this->form_encode_input($digito_verificacion); ?>"><span id="id_ajax_label_digito_verificacion"><?php echo nl2br($digito_verificacion); ?></span>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_digito_verificacion_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_digito_verificacion_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['invisible_en_identificacion']))
    {
        $this->nm_new_label['invisible_en_identificacion'] = "";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $invisible_en_identificacion = $this->invisible_en_identificacion;
   $sStyleHidden_invisible_en_identificacion = '';
   if (isset($this->nmgp_cmp_hidden['invisible_en_identificacion']) && $this->nmgp_cmp_hidden['invisible_en_identificacion'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['invisible_en_identificacion']);
       $sStyleHidden_invisible_en_identificacion = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_invisible_en_identificacion = 'display: none;';
   $sStyleReadInp_invisible_en_identificacion = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['invisible_en_identificacion']) && $this->nmgp_cmp_readonly['invisible_en_identificacion'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['invisible_en_identificacion']);
       $sStyleReadLab_invisible_en_identificacion = '';
       $sStyleReadInp_invisible_en_identificacion = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['invisible_en_identificacion']) && $this->nmgp_cmp_hidden['invisible_en_identificacion'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="invisible_en_identificacion" value="<?php echo $this->form_encode_input($invisible_en_identificacion) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_invisible_en_identificacion_line" id="hidden_field_data_invisible_en_identificacion" style="<?php echo $sStyleHidden_invisible_en_identificacion; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_invisible_en_identificacion_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_invisible_en_identificacion_label" style=""><span id="id_label_invisible_en_identificacion"><?php echo $this->nm_new_label['invisible_en_identificacion']; ?></span></span><br><span id="id_ajax_label_invisible_en_identificacion"><?php echo $invisible_en_identificacion?></span>
<input type="hidden" name="invisible_en_identificacion" value="<?php echo $this->form_encode_input($invisible_en_identificacion); ?>">
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_invisible_en_identificacion_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_invisible_en_identificacion_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
   if (!isset($this->nm_new_label['departamento_expedicion_identificacion']))
   {
       $this->nm_new_label['departamento_expedicion_identificacion'] = "Departamento de expedición";
   }
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $departamento_expedicion_identificacion = $this->departamento_expedicion_identificacion;
   $sStyleHidden_departamento_expedicion_identificacion = '';
   if (isset($this->nmgp_cmp_hidden['departamento_expedicion_identificacion']) && $this->nmgp_cmp_hidden['departamento_expedicion_identificacion'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['departamento_expedicion_identificacion']);
       $sStyleHidden_departamento_expedicion_identificacion = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_departamento_expedicion_identificacion = 'display: none;';
   $sStyleReadInp_departamento_expedicion_identificacion = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['departamento_expedicion_identificacion']) && $this->nmgp_cmp_readonly['departamento_expedicion_identificacion'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['departamento_expedicion_identificacion']);
       $sStyleReadLab_departamento_expedicion_identificacion = '';
       $sStyleReadInp_departamento_expedicion_identificacion = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['departamento_expedicion_identificacion']) && $this->nmgp_cmp_hidden['departamento_expedicion_identificacion'] == 'off') { $sc_hidden_yes++; ?>
<input type=hidden name="departamento_expedicion_identificacion" value="<?php echo $this->form_encode_input($this->departamento_expedicion_identificacion) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_departamento_expedicion_identificacion_line" id="hidden_field_data_departamento_expedicion_identificacion" style="<?php echo $sStyleHidden_departamento_expedicion_identificacion; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_departamento_expedicion_identificacion_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_departamento_expedicion_identificacion_label" style=""><span id="id_label_departamento_expedicion_identificacion"><?php echo $this->nm_new_label['departamento_expedicion_identificacion']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["departamento_expedicion_identificacion"]) &&  $this->nmgp_cmp_readonly["departamento_expedicion_identificacion"] == "on") { 
 
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_mob']['Lookup_departamento_expedicion_identificacion']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_mob']['Lookup_departamento_expedicion_identificacion'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_mob']['Lookup_departamento_expedicion_identificacion']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_mob']['Lookup_departamento_expedicion_identificacion'] = array(); 
}
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_mob']['Lookup_departamento_expedicion_identificacion']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_mob']['Lookup_departamento_expedicion_identificacion'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_mob']['Lookup_departamento_expedicion_identificacion']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_mob']['Lookup_departamento_expedicion_identificacion'] = array(); 
    }

   $old_value_pais = $this->pais;
   $old_value_fnacimiento = $this->fnacimiento;
   $old_value_lugarnac = $this->lugarnac;
   $old_value_fecha_ing = $this->fecha_ing;
   $old_value_fechafin = $this->fechafin;
   $old_value_salario = $this->salario;
   $old_value_immediate_boss = $this->immediate_boss;
   $old_value_operador_pila = $this->operador_pila;
   $old_value_fechaeps = $this->fechaeps;
   $old_value_fechaarl = $this->fechaarl;
   $old_value_fechapen = $this->fechapen;
   $old_value_fechafondocesa = $this->fechafondocesa;
   $old_value_fechacaja = $this->fechacaja;
   $old_value_personas_acargo = $this->personas_acargo;
   $old_value_num_hijos = $this->num_hijos;
   $old_value_fexpcarnet = $this->fexpcarnet;
   $old_value_fvencecarnet = $this->fvencecarnet;
   $this->nm_tira_formatacao();
   $this->nm_converte_datas(false);


   $unformatted_value_pais = $this->pais;
   $unformatted_value_fnacimiento = $this->fnacimiento;
   $unformatted_value_lugarnac = $this->lugarnac;
   $unformatted_value_fecha_ing = $this->fecha_ing;
   $unformatted_value_fechafin = $this->fechafin;
   $unformatted_value_salario = $this->salario;
   $unformatted_value_immediate_boss = $this->immediate_boss;
   $unformatted_value_operador_pila = $this->operador_pila;
   $unformatted_value_fechaeps = $this->fechaeps;
   $unformatted_value_fechaarl = $this->fechaarl;
   $unformatted_value_fechapen = $this->fechapen;
   $unformatted_value_fechafondocesa = $this->fechafondocesa;
   $unformatted_value_fechacaja = $this->fechacaja;
   $unformatted_value_personas_acargo = $this->personas_acargo;
   $unformatted_value_num_hijos = $this->num_hijos;
   $unformatted_value_fexpcarnet = $this->fexpcarnet;
   $unformatted_value_fvencecarnet = $this->fvencecarnet;

   $pago_auxilio_val_str = "";
   if (!empty($this->pago_auxilio))
   {
       if (is_array($this->pago_auxilio))
       {
           $Tmp_array = $this->pago_auxilio;
       }
       else
       {
           $Tmp_array = explode(";", $this->pago_auxilio);
       }
       $pago_auxilio_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $pago_auxilio_val_str)
          {
             $pago_auxilio_val_str .= ", ";
          }
          $pago_auxilio_val_str .= $Tmp_val_cmp;
       }
   }
   $prima_minimo_val_str = "";
   if (!empty($this->prima_minimo))
   {
       if (is_array($this->prima_minimo))
       {
           $Tmp_array = $this->prima_minimo;
       }
       else
       {
           $Tmp_array = explode(";", $this->prima_minimo);
       }
       $prima_minimo_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $prima_minimo_val_str)
          {
             $prima_minimo_val_str .= ", ";
          }
          $prima_minimo_val_str .= $Tmp_val_cmp;
       }
   }
   $aprobar_sol_empleado_val_str = "";
   if (!empty($this->aprobar_sol_empleado))
   {
       if (is_array($this->aprobar_sol_empleado))
       {
           $Tmp_array = $this->aprobar_sol_empleado;
       }
       else
       {
           $Tmp_array = explode(";", $this->aprobar_sol_empleado);
       }
       $aprobar_sol_empleado_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $aprobar_sol_empleado_val_str)
          {
             $aprobar_sol_empleado_val_str .= ", ";
          }
          $aprobar_sol_empleado_val_str .= $Tmp_val_cmp;
       }
   }
   $nm_comando = "SELECT iddepartamento, nombre  FROM departamento  ORDER BY nombre";

   $this->pais = $old_value_pais;
   $this->fnacimiento = $old_value_fnacimiento;
   $this->lugarnac = $old_value_lugarnac;
   $this->fecha_ing = $old_value_fecha_ing;
   $this->fechafin = $old_value_fechafin;
   $this->salario = $old_value_salario;
   $this->immediate_boss = $old_value_immediate_boss;
   $this->operador_pila = $old_value_operador_pila;
   $this->fechaeps = $old_value_fechaeps;
   $this->fechaarl = $old_value_fechaarl;
   $this->fechapen = $old_value_fechapen;
   $this->fechafondocesa = $old_value_fechafondocesa;
   $this->fechacaja = $old_value_fechacaja;
   $this->personas_acargo = $old_value_personas_acargo;
   $this->num_hijos = $old_value_num_hijos;
   $this->fexpcarnet = $old_value_fexpcarnet;
   $this->fvencecarnet = $old_value_fvencecarnet;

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
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_mob']['Lookup_departamento_expedicion_identificacion'][] = $rs->fields[0];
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
   $departamento_expedicion_identificacion_look = ""; 
   $todox = str_replace("?#?@?#?", "?#?@ ?#?", trim($nmgp_def_dados)) ; 
   $todo  = explode("?@?", $todox) ; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->departamento_expedicion_identificacion_1))
          {
              foreach ($this->departamento_expedicion_identificacion_1 as $tmp_departamento_expedicion_identificacion)
              {
                  if (trim($tmp_departamento_expedicion_identificacion) === trim($cadaselect[1])) { $departamento_expedicion_identificacion_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->departamento_expedicion_identificacion) === trim($cadaselect[1])) { $departamento_expedicion_identificacion_look .= $cadaselect[0]; } 
          $x++; 
   }

?>
<input type="hidden" name="departamento_expedicion_identificacion" value="<?php echo $this->form_encode_input($departamento_expedicion_identificacion) . "\">" . $departamento_expedicion_identificacion_look . ""; ?>
<?php } else { ?>
<?php
   $todo = $this->Form_lookup_departamento_expedicion_identificacion();
   $x = 0 ; 
   $departamento_expedicion_identificacion_look = ""; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->departamento_expedicion_identificacion_1))
          {
              foreach ($this->departamento_expedicion_identificacion_1 as $tmp_departamento_expedicion_identificacion)
              {
                  if (trim($tmp_departamento_expedicion_identificacion) === trim($cadaselect[1])) { $departamento_expedicion_identificacion_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->departamento_expedicion_identificacion) === trim($cadaselect[1])) { $departamento_expedicion_identificacion_look .= $cadaselect[0]; } 
          $x++; 
   }
          if (empty($departamento_expedicion_identificacion_look))
          {
              $departamento_expedicion_identificacion_look = $this->departamento_expedicion_identificacion;
          }
   $x = 0; 
   echo "<span id=\"id_read_on_departamento_expedicion_identificacion\" class=\"css_departamento_expedicion_identificacion_line\" style=\"" .  $sStyleReadLab_departamento_expedicion_identificacion . "\">" . $this->form_format_readonly("departamento_expedicion_identificacion", $this->form_encode_input($departamento_expedicion_identificacion_look)) . "</span><span id=\"id_read_off_departamento_expedicion_identificacion\" class=\"css_read_off_departamento_expedicion_identificacion" . $this->classes_100perc_fields['span_input'] . "\" style=\"white-space: nowrap; " . $sStyleReadInp_departamento_expedicion_identificacion . "\">";
   echo " <span id=\"idAjaxSelect_departamento_expedicion_identificacion\" class=\"" . $this->classes_100perc_fields['span_select'] . "\"><select class=\"sc-js-input scFormObjectOdd css_departamento_expedicion_identificacion_obj" . $this->classes_100perc_fields['input'] . "\" style=\"\" id=\"id_sc_field_departamento_expedicion_identificacion\" name=\"departamento_expedicion_identificacion\" size=\"1\" alt=\"{type: 'select', enterTab: true}\">" ; 
   echo "\r" ; 
   $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_mob']['Lookup_departamento_expedicion_identificacion'][] = ''; 
   echo "  <option value=\"\">" . str_replace("<", "&lt;","Elija un departamento") . "</option>" ; 
   while (!empty($todo[$x]) && !$nm_nao_carga) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          echo "  <option value=\"$cadaselect[1]\"" ; 
          if (trim($this->departamento_expedicion_identificacion) === trim($cadaselect[1])) 
          {
              echo " selected" ; 
          }
          if (strtoupper($cadaselect[2]) == "S") 
          {
              if (empty($this->departamento_expedicion_identificacion)) 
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
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_departamento_expedicion_identificacion_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_departamento_expedicion_identificacion_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
   if (!isset($this->nm_new_label['ciudad_expedicion_identificacion']))
   {
       $this->nm_new_label['ciudad_expedicion_identificacion'] = "Municipio de expedición";
   }
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $ciudad_expedicion_identificacion = $this->ciudad_expedicion_identificacion;
   $sStyleHidden_ciudad_expedicion_identificacion = '';
   if (isset($this->nmgp_cmp_hidden['ciudad_expedicion_identificacion']) && $this->nmgp_cmp_hidden['ciudad_expedicion_identificacion'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['ciudad_expedicion_identificacion']);
       $sStyleHidden_ciudad_expedicion_identificacion = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_ciudad_expedicion_identificacion = 'display: none;';
   $sStyleReadInp_ciudad_expedicion_identificacion = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['ciudad_expedicion_identificacion']) && $this->nmgp_cmp_readonly['ciudad_expedicion_identificacion'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['ciudad_expedicion_identificacion']);
       $sStyleReadLab_ciudad_expedicion_identificacion = '';
       $sStyleReadInp_ciudad_expedicion_identificacion = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['ciudad_expedicion_identificacion']) && $this->nmgp_cmp_hidden['ciudad_expedicion_identificacion'] == 'off') { $sc_hidden_yes++; ?>
<input type=hidden name="ciudad_expedicion_identificacion" value="<?php echo $this->form_encode_input($this->ciudad_expedicion_identificacion) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_ciudad_expedicion_identificacion_line" id="hidden_field_data_ciudad_expedicion_identificacion" style="<?php echo $sStyleHidden_ciudad_expedicion_identificacion; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_ciudad_expedicion_identificacion_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_ciudad_expedicion_identificacion_label" style=""><span id="id_label_ciudad_expedicion_identificacion"><?php echo $this->nm_new_label['ciudad_expedicion_identificacion']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["ciudad_expedicion_identificacion"]) &&  $this->nmgp_cmp_readonly["ciudad_expedicion_identificacion"] == "on") { 
 
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_mob']['Lookup_ciudad_expedicion_identificacion']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_mob']['Lookup_ciudad_expedicion_identificacion'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_mob']['Lookup_ciudad_expedicion_identificacion']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_mob']['Lookup_ciudad_expedicion_identificacion'] = array(); 
}
if ($this->departamento_expedicion_identificacion != "")
{ 
   $this->nm_clear_val("departamento_expedicion_identificacion");
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_mob']['Lookup_ciudad_expedicion_identificacion']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_mob']['Lookup_ciudad_expedicion_identificacion'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_mob']['Lookup_ciudad_expedicion_identificacion']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_mob']['Lookup_ciudad_expedicion_identificacion'] = array(); 
    }

   $old_value_pais = $this->pais;
   $old_value_fnacimiento = $this->fnacimiento;
   $old_value_lugarnac = $this->lugarnac;
   $old_value_fecha_ing = $this->fecha_ing;
   $old_value_fechafin = $this->fechafin;
   $old_value_salario = $this->salario;
   $old_value_immediate_boss = $this->immediate_boss;
   $old_value_operador_pila = $this->operador_pila;
   $old_value_fechaeps = $this->fechaeps;
   $old_value_fechaarl = $this->fechaarl;
   $old_value_fechapen = $this->fechapen;
   $old_value_fechafondocesa = $this->fechafondocesa;
   $old_value_fechacaja = $this->fechacaja;
   $old_value_personas_acargo = $this->personas_acargo;
   $old_value_num_hijos = $this->num_hijos;
   $old_value_fexpcarnet = $this->fexpcarnet;
   $old_value_fvencecarnet = $this->fvencecarnet;
   $this->nm_tira_formatacao();
   $this->nm_converte_datas(false);


   $unformatted_value_pais = $this->pais;
   $unformatted_value_fnacimiento = $this->fnacimiento;
   $unformatted_value_lugarnac = $this->lugarnac;
   $unformatted_value_fecha_ing = $this->fecha_ing;
   $unformatted_value_fechafin = $this->fechafin;
   $unformatted_value_salario = $this->salario;
   $unformatted_value_immediate_boss = $this->immediate_boss;
   $unformatted_value_operador_pila = $this->operador_pila;
   $unformatted_value_fechaeps = $this->fechaeps;
   $unformatted_value_fechaarl = $this->fechaarl;
   $unformatted_value_fechapen = $this->fechapen;
   $unformatted_value_fechafondocesa = $this->fechafondocesa;
   $unformatted_value_fechacaja = $this->fechacaja;
   $unformatted_value_personas_acargo = $this->personas_acargo;
   $unformatted_value_num_hijos = $this->num_hijos;
   $unformatted_value_fexpcarnet = $this->fexpcarnet;
   $unformatted_value_fvencecarnet = $this->fvencecarnet;

   $nm_comando = "SELECT idmunicipios, nombremunicipio  FROM municipio  WHERE iddepartamento = $this->departamento_expedicion_identificacion ORDER BY nombremunicipio";

   $this->pais = $old_value_pais;
   $this->fnacimiento = $old_value_fnacimiento;
   $this->lugarnac = $old_value_lugarnac;
   $this->fecha_ing = $old_value_fecha_ing;
   $this->fechafin = $old_value_fechafin;
   $this->salario = $old_value_salario;
   $this->immediate_boss = $old_value_immediate_boss;
   $this->operador_pila = $old_value_operador_pila;
   $this->fechaeps = $old_value_fechaeps;
   $this->fechaarl = $old_value_fechaarl;
   $this->fechapen = $old_value_fechapen;
   $this->fechafondocesa = $old_value_fechafondocesa;
   $this->fechacaja = $old_value_fechacaja;
   $this->personas_acargo = $old_value_personas_acargo;
   $this->num_hijos = $old_value_num_hijos;
   $this->fexpcarnet = $old_value_fexpcarnet;
   $this->fvencecarnet = $old_value_fvencecarnet;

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
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_mob']['Lookup_ciudad_expedicion_identificacion'][] = $rs->fields[0];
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
} 
   $x = 0; 
   $ciudad_expedicion_identificacion_look = ""; 
   $todox = str_replace("?#?@?#?", "?#?@ ?#?", trim($nmgp_def_dados)) ; 
   $todo  = explode("?@?", $todox) ; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->ciudad_expedicion_identificacion_1))
          {
              foreach ($this->ciudad_expedicion_identificacion_1 as $tmp_ciudad_expedicion_identificacion)
              {
                  if (trim($tmp_ciudad_expedicion_identificacion) === trim($cadaselect[1])) { $ciudad_expedicion_identificacion_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->ciudad_expedicion_identificacion) === trim($cadaselect[1])) { $ciudad_expedicion_identificacion_look .= $cadaselect[0]; } 
          $x++; 
   }

?>
<input type="hidden" name="ciudad_expedicion_identificacion" value="<?php echo $this->form_encode_input($ciudad_expedicion_identificacion) . "\">" . $ciudad_expedicion_identificacion_look . ""; ?>
<?php } else { ?>
<?php
   $todo = $this->Form_lookup_ciudad_expedicion_identificacion();
   $x = 0 ; 
   $ciudad_expedicion_identificacion_look = ""; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->ciudad_expedicion_identificacion_1))
          {
              foreach ($this->ciudad_expedicion_identificacion_1 as $tmp_ciudad_expedicion_identificacion)
              {
                  if (trim($tmp_ciudad_expedicion_identificacion) === trim($cadaselect[1])) { $ciudad_expedicion_identificacion_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->ciudad_expedicion_identificacion) === trim($cadaselect[1])) { $ciudad_expedicion_identificacion_look .= $cadaselect[0]; } 
          $x++; 
   }
          if (empty($ciudad_expedicion_identificacion_look))
          {
              $ciudad_expedicion_identificacion_look = $this->ciudad_expedicion_identificacion;
          }
   $x = 0; 
   echo "<span id=\"id_read_on_ciudad_expedicion_identificacion\" class=\"css_ciudad_expedicion_identificacion_line\" style=\"" .  $sStyleReadLab_ciudad_expedicion_identificacion . "\">" . $this->form_format_readonly("ciudad_expedicion_identificacion", $this->form_encode_input($ciudad_expedicion_identificacion_look)) . "</span><span id=\"id_read_off_ciudad_expedicion_identificacion\" class=\"css_read_off_ciudad_expedicion_identificacion" . $this->classes_100perc_fields['span_input'] . "\" style=\"white-space: nowrap; " . $sStyleReadInp_ciudad_expedicion_identificacion . "\">";
   echo " <span id=\"idAjaxSelect_ciudad_expedicion_identificacion\" class=\"" . $this->classes_100perc_fields['span_select'] . "\"><select class=\"sc-js-input scFormObjectOdd css_ciudad_expedicion_identificacion_obj" . $this->classes_100perc_fields['input'] . "\" style=\"\" id=\"id_sc_field_ciudad_expedicion_identificacion\" name=\"ciudad_expedicion_identificacion\" size=\"1\" alt=\"{type: 'select', enterTab: true}\">" ; 
   echo "\r" ; 
   $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_mob']['Lookup_ciudad_expedicion_identificacion'][] = ''; 
   echo "  <option value=\"\">" . str_replace("<", "&lt;","Elija un municipio") . "</option>" ; 
   while (!empty($todo[$x]) && !$nm_nao_carga) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          echo "  <option value=\"$cadaselect[1]\"" ; 
          if (trim($this->ciudad_expedicion_identificacion) === trim($cadaselect[1])) 
          {
              echo " selected" ; 
          }
          if (strtoupper($cadaselect[2]) == "S") 
          {
              if (empty($this->ciudad_expedicion_identificacion)) 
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
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_ciudad_expedicion_identificacion_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_ciudad_expedicion_identificacion_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 






<?php $sStyleHidden_ciudad_expedicion_identificacion_dumb = ('' == $sStyleHidden_ciudad_expedicion_identificacion) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_ciudad_expedicion_identificacion_dumb" style="<?php echo $sStyleHidden_ciudad_expedicion_identificacion_dumb; ?>"></TD>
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
       <TD align="" valign="" class="scFormBlockFont"><?php if ('' != $this->Ini->Block_img_exp && '' != $this->Ini->Block_img_col && !$this->Ini->Export_img_zip) { echo "<table style=\"border-collapse: collapse; height: 100%; width: 100%\"><tr><td style=\"vertical-align: middle; border-width: 0px; padding: 0px 2px 0px 0px\"><img id=\"SC_blk_pdf2\" src=\"" . $this->Ini->path_icones . "/" . $this->Ini->Block_img_col . "\" style=\"border: 0px; float: left\" class=\"sc-ui-block-control\"></td><td style=\"border-width: 0px; padding: 0px; width: 100%;\" class=\"scFormBlockAlign\">"; } ?>GENERAL<?php if ('' != $this->Ini->Block_img_exp && '' != $this->Ini->Block_img_col && !$this->Ini->Export_img_zip) { echo "</td></tr></table>"; } ?></TD>
       
      </TR>
     </TABLE>
    </TD>




   </tr>
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['primer_nombre']))
    {
        $this->nm_new_label['primer_nombre'] = "Primer Nombre";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $primer_nombre = $this->primer_nombre;
   $sStyleHidden_primer_nombre = '';
   if (isset($this->nmgp_cmp_hidden['primer_nombre']) && $this->nmgp_cmp_hidden['primer_nombre'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['primer_nombre']);
       $sStyleHidden_primer_nombre = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_primer_nombre = 'display: none;';
   $sStyleReadInp_primer_nombre = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['primer_nombre']) && $this->nmgp_cmp_readonly['primer_nombre'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['primer_nombre']);
       $sStyleReadLab_primer_nombre = '';
       $sStyleReadInp_primer_nombre = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['primer_nombre']) && $this->nmgp_cmp_hidden['primer_nombre'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="primer_nombre" value="<?php echo $this->form_encode_input($primer_nombre) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_primer_nombre_line" id="hidden_field_data_primer_nombre" style="<?php echo $sStyleHidden_primer_nombre; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_primer_nombre_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_primer_nombre_label" style=""><span id="id_label_primer_nombre"><?php echo $this->nm_new_label['primer_nombre']; ?></span><?php if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_mob']['php_cmp_required']['primer_nombre']) || $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_mob']['php_cmp_required']['primer_nombre'] == "on") { ?> <span class="scFormRequiredOdd">*</span> <?php }?></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["primer_nombre"]) &&  $this->nmgp_cmp_readonly["primer_nombre"] == "on") { 

 ?>
<input type="hidden" name="primer_nombre" value="<?php echo $this->form_encode_input($primer_nombre) . "\">" . $primer_nombre . ""; ?>
<?php } else { ?>
<span id="id_read_on_primer_nombre" class="sc-ui-readonly-primer_nombre css_primer_nombre_line" style="<?php echo $sStyleReadLab_primer_nombre; ?>"><?php echo $this->form_format_readonly("primer_nombre", $this->form_encode_input($this->primer_nombre)); ?></span><span id="id_read_off_primer_nombre" class="css_read_off_primer_nombre<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_primer_nombre; ?>">
 <input class="sc-js-input scFormObjectOdd css_primer_nombre_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_primer_nombre" type=text name="primer_nombre" value="<?php echo $this->form_encode_input($primer_nombre) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=34"; } ?> maxlength=45 alt="{datatype: 'text', maxLength: 45, allowedChars: '<?php echo $this->allowedCharsCharset("") ?>', lettersCase: 'upper', enterTab: true, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_primer_nombre_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_primer_nombre_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['segundo_nombre']))
    {
        $this->nm_new_label['segundo_nombre'] = "Segundo Nombre";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $segundo_nombre = $this->segundo_nombre;
   $sStyleHidden_segundo_nombre = '';
   if (isset($this->nmgp_cmp_hidden['segundo_nombre']) && $this->nmgp_cmp_hidden['segundo_nombre'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['segundo_nombre']);
       $sStyleHidden_segundo_nombre = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_segundo_nombre = 'display: none;';
   $sStyleReadInp_segundo_nombre = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['segundo_nombre']) && $this->nmgp_cmp_readonly['segundo_nombre'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['segundo_nombre']);
       $sStyleReadLab_segundo_nombre = '';
       $sStyleReadInp_segundo_nombre = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['segundo_nombre']) && $this->nmgp_cmp_hidden['segundo_nombre'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="segundo_nombre" value="<?php echo $this->form_encode_input($segundo_nombre) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_segundo_nombre_line" id="hidden_field_data_segundo_nombre" style="<?php echo $sStyleHidden_segundo_nombre; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_segundo_nombre_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_segundo_nombre_label" style=""><span id="id_label_segundo_nombre"><?php echo $this->nm_new_label['segundo_nombre']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["segundo_nombre"]) &&  $this->nmgp_cmp_readonly["segundo_nombre"] == "on") { 

 ?>
<input type="hidden" name="segundo_nombre" value="<?php echo $this->form_encode_input($segundo_nombre) . "\">" . $segundo_nombre . ""; ?>
<?php } else { ?>
<span id="id_read_on_segundo_nombre" class="sc-ui-readonly-segundo_nombre css_segundo_nombre_line" style="<?php echo $sStyleReadLab_segundo_nombre; ?>"><?php echo $this->form_format_readonly("segundo_nombre", $this->form_encode_input($this->segundo_nombre)); ?></span><span id="id_read_off_segundo_nombre" class="css_read_off_segundo_nombre<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_segundo_nombre; ?>">
 <input class="sc-js-input scFormObjectOdd css_segundo_nombre_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_segundo_nombre" type=text name="segundo_nombre" value="<?php echo $this->form_encode_input($segundo_nombre) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=34"; } ?> maxlength=45 alt="{datatype: 'text', maxLength: 45, allowedChars: '<?php echo $this->allowedCharsCharset("") ?>', lettersCase: 'upper', enterTab: true, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_segundo_nombre_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_segundo_nombre_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['primer_apellido']))
    {
        $this->nm_new_label['primer_apellido'] = "Primer Apellido";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $primer_apellido = $this->primer_apellido;
   $sStyleHidden_primer_apellido = '';
   if (isset($this->nmgp_cmp_hidden['primer_apellido']) && $this->nmgp_cmp_hidden['primer_apellido'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['primer_apellido']);
       $sStyleHidden_primer_apellido = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_primer_apellido = 'display: none;';
   $sStyleReadInp_primer_apellido = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['primer_apellido']) && $this->nmgp_cmp_readonly['primer_apellido'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['primer_apellido']);
       $sStyleReadLab_primer_apellido = '';
       $sStyleReadInp_primer_apellido = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['primer_apellido']) && $this->nmgp_cmp_hidden['primer_apellido'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="primer_apellido" value="<?php echo $this->form_encode_input($primer_apellido) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_primer_apellido_line" id="hidden_field_data_primer_apellido" style="<?php echo $sStyleHidden_primer_apellido; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_primer_apellido_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_primer_apellido_label" style=""><span id="id_label_primer_apellido"><?php echo $this->nm_new_label['primer_apellido']; ?></span><?php if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_mob']['php_cmp_required']['primer_apellido']) || $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_mob']['php_cmp_required']['primer_apellido'] == "on") { ?> <span class="scFormRequiredOdd">*</span> <?php }?></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["primer_apellido"]) &&  $this->nmgp_cmp_readonly["primer_apellido"] == "on") { 

 ?>
<input type="hidden" name="primer_apellido" value="<?php echo $this->form_encode_input($primer_apellido) . "\">" . $primer_apellido . ""; ?>
<?php } else { ?>
<span id="id_read_on_primer_apellido" class="sc-ui-readonly-primer_apellido css_primer_apellido_line" style="<?php echo $sStyleReadLab_primer_apellido; ?>"><?php echo $this->form_format_readonly("primer_apellido", $this->form_encode_input($this->primer_apellido)); ?></span><span id="id_read_off_primer_apellido" class="css_read_off_primer_apellido<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_primer_apellido; ?>">
 <input class="sc-js-input scFormObjectOdd css_primer_apellido_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_primer_apellido" type=text name="primer_apellido" value="<?php echo $this->form_encode_input($primer_apellido) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=34"; } ?> maxlength=45 alt="{datatype: 'text', maxLength: 45, allowedChars: '<?php echo $this->allowedCharsCharset("") ?>', lettersCase: 'upper', enterTab: true, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_primer_apellido_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_primer_apellido_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['segundo_apellido']))
    {
        $this->nm_new_label['segundo_apellido'] = "Segundo Apellido";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $segundo_apellido = $this->segundo_apellido;
   $sStyleHidden_segundo_apellido = '';
   if (isset($this->nmgp_cmp_hidden['segundo_apellido']) && $this->nmgp_cmp_hidden['segundo_apellido'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['segundo_apellido']);
       $sStyleHidden_segundo_apellido = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_segundo_apellido = 'display: none;';
   $sStyleReadInp_segundo_apellido = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['segundo_apellido']) && $this->nmgp_cmp_readonly['segundo_apellido'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['segundo_apellido']);
       $sStyleReadLab_segundo_apellido = '';
       $sStyleReadInp_segundo_apellido = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['segundo_apellido']) && $this->nmgp_cmp_hidden['segundo_apellido'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="segundo_apellido" value="<?php echo $this->form_encode_input($segundo_apellido) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_segundo_apellido_line" id="hidden_field_data_segundo_apellido" style="<?php echo $sStyleHidden_segundo_apellido; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_segundo_apellido_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_segundo_apellido_label" style=""><span id="id_label_segundo_apellido"><?php echo $this->nm_new_label['segundo_apellido']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["segundo_apellido"]) &&  $this->nmgp_cmp_readonly["segundo_apellido"] == "on") { 

 ?>
<input type="hidden" name="segundo_apellido" value="<?php echo $this->form_encode_input($segundo_apellido) . "\">" . $segundo_apellido . ""; ?>
<?php } else { ?>
<span id="id_read_on_segundo_apellido" class="sc-ui-readonly-segundo_apellido css_segundo_apellido_line" style="<?php echo $sStyleReadLab_segundo_apellido; ?>"><?php echo $this->form_format_readonly("segundo_apellido", $this->form_encode_input($this->segundo_apellido)); ?></span><span id="id_read_off_segundo_apellido" class="css_read_off_segundo_apellido<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_segundo_apellido; ?>">
 <input class="sc-js-input scFormObjectOdd css_segundo_apellido_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_segundo_apellido" type=text name="segundo_apellido" value="<?php echo $this->form_encode_input($segundo_apellido) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=34"; } ?> maxlength=45 alt="{datatype: 'text', maxLength: 45, allowedChars: '<?php echo $this->allowedCharsCharset("") ?>', lettersCase: 'upper', enterTab: true, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_segundo_apellido_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_segundo_apellido_text"></span></td></tr></table></td></tr></table> </TD>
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

$sexo_look = "";
 if ($this->sexo == "F") { $sexo_look .= "Femenino" ;} 
 if ($this->sexo == "M") { $sexo_look .= "Masculino" ;} 
 if (empty($sexo_look)) { $sexo_look = $this->sexo; }
?>
<input type="hidden" name="sexo" value="<?php echo $this->form_encode_input($sexo) . "\">" . $sexo_look . ""; ?>
<?php } else { ?>
<?php

$sexo_look = "";
 if ($this->sexo == "F") { $sexo_look .= "Femenino" ;} 
 if ($this->sexo == "M") { $sexo_look .= "Masculino" ;} 
 if (empty($sexo_look)) { $sexo_look = $this->sexo; }
?>
<span id="id_read_on_sexo" class="css_sexo_line"  style="<?php echo $sStyleReadLab_sexo; ?>"><?php echo $this->form_format_readonly("sexo", $this->form_encode_input($sexo_look)); ?></span><span id="id_read_off_sexo" class="css_read_off_sexo<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap; <?php echo $sStyleReadInp_sexo; ?>">
 <span id="idAjaxSelect_sexo" class="<?php echo $this->classes_100perc_fields['span_select'] ?>"><select class="sc-js-input scFormObjectOdd css_sexo_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_sexo" name="sexo" size="1" alt="{type: 'select', enterTab: true}">
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_mob']['Lookup_sexo'][] = ''; ?>
 <option value=""></option>
 <option  value="F" <?php  if ($this->sexo == "F") { echo " selected" ;} ?>>Femenino</option>
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_mob']['Lookup_sexo'][] = 'F'; ?>
 <option  value="M" <?php  if ($this->sexo == "M") { echo " selected" ;} ?>>Masculino</option>
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_mob']['Lookup_sexo'][] = 'M'; ?>
 </select></span>
</span><?php  }?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_sexo_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_sexo_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
   if (!isset($this->nm_new_label['estadociv']))
   {
       $this->nm_new_label['estadociv'] = "Estado Civil";
   }
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $estadociv = $this->estadociv;
   $sStyleHidden_estadociv = '';
   if (isset($this->nmgp_cmp_hidden['estadociv']) && $this->nmgp_cmp_hidden['estadociv'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['estadociv']);
       $sStyleHidden_estadociv = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_estadociv = 'display: none;';
   $sStyleReadInp_estadociv = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['estadociv']) && $this->nmgp_cmp_readonly['estadociv'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['estadociv']);
       $sStyleReadLab_estadociv = '';
       $sStyleReadInp_estadociv = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['estadociv']) && $this->nmgp_cmp_hidden['estadociv'] == 'off') { $sc_hidden_yes++; ?>
<input type=hidden name="estadociv" value="<?php echo $this->form_encode_input($this->estadociv) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_estadociv_line" id="hidden_field_data_estadociv" style="<?php echo $sStyleHidden_estadociv; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_estadociv_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_estadociv_label" style=""><span id="id_label_estadociv"><?php echo $this->nm_new_label['estadociv']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["estadociv"]) &&  $this->nmgp_cmp_readonly["estadociv"] == "on") { 

$estadociv_look = "";
 if ($this->estadociv == "1") { $estadociv_look .= "Soltero(a)" ;} 
 if ($this->estadociv == "2") { $estadociv_look .= "Casado(a)" ;} 
 if ($this->estadociv == "3") { $estadociv_look .= "Unión Libre" ;} 
 if ($this->estadociv == "4") { $estadociv_look .= "Separado(a)" ;} 
 if ($this->estadociv == "5") { $estadociv_look .= "Viudo(a)" ;} 
 if (empty($estadociv_look)) { $estadociv_look = $this->estadociv; }
?>
<input type="hidden" name="estadociv" value="<?php echo $this->form_encode_input($estadociv) . "\">" . $estadociv_look . ""; ?>
<?php } else { ?>
<?php

$estadociv_look = "";
 if ($this->estadociv == "1") { $estadociv_look .= "Soltero(a)" ;} 
 if ($this->estadociv == "2") { $estadociv_look .= "Casado(a)" ;} 
 if ($this->estadociv == "3") { $estadociv_look .= "Unión Libre" ;} 
 if ($this->estadociv == "4") { $estadociv_look .= "Separado(a)" ;} 
 if ($this->estadociv == "5") { $estadociv_look .= "Viudo(a)" ;} 
 if (empty($estadociv_look)) { $estadociv_look = $this->estadociv; }
?>
<span id="id_read_on_estadociv" class="css_estadociv_line"  style="<?php echo $sStyleReadLab_estadociv; ?>"><?php echo $this->form_format_readonly("estadociv", $this->form_encode_input($estadociv_look)); ?></span><span id="id_read_off_estadociv" class="css_read_off_estadociv<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap; <?php echo $sStyleReadInp_estadociv; ?>">
 <span id="idAjaxSelect_estadociv" class="<?php echo $this->classes_100perc_fields['span_select'] ?>"><select class="sc-js-input scFormObjectOdd css_estadociv_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_estadociv" name="estadociv" size="1" alt="{type: 'select', enterTab: true}">
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_mob']['Lookup_estadociv'][] = ''; ?>
 <option value=""></option>
 <option  value="1" <?php  if ($this->estadociv == "1") { echo " selected" ;} ?>>Soltero(a)</option>
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_mob']['Lookup_estadociv'][] = '1'; ?>
 <option  value="2" <?php  if ($this->estadociv == "2") { echo " selected" ;} ?>>Casado(a)</option>
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_mob']['Lookup_estadociv'][] = '2'; ?>
 <option  value="3" <?php  if ($this->estadociv == "3") { echo " selected" ;} ?>>Unión Libre</option>
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_mob']['Lookup_estadociv'][] = '3'; ?>
 <option  value="4" <?php  if ($this->estadociv == "4") { echo " selected" ;} ?>>Separado(a)</option>
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_mob']['Lookup_estadociv'][] = '4'; ?>
 <option  value="5" <?php  if ($this->estadociv == "5") { echo " selected" ;} ?>>Viudo(a)</option>
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_mob']['Lookup_estadociv'][] = '5'; ?>
 </select></span>
</span><?php  }?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_estadociv_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_estadociv_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 






<?php $sStyleHidden_estadociv_dumb = ('' == $sStyleHidden_estadociv) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_estadociv_dumb" style="<?php echo $sStyleHidden_estadociv_dumb; ?>"></TD>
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
       <TD align="" valign="" class="scFormBlockFont"><?php if ('' != $this->Ini->Block_img_exp && '' != $this->Ini->Block_img_col && !$this->Ini->Export_img_zip) { echo "<table style=\"border-collapse: collapse; height: 100%; width: 100%\"><tr><td style=\"vertical-align: middle; border-width: 0px; padding: 0px 2px 0px 0px\"><img id=\"SC_blk_pdf3\" src=\"" . $this->Ini->path_icones . "/" . $this->Ini->Block_img_col . "\" style=\"border: 0px; float: left\" class=\"sc-ui-block-control\"></td><td style=\"border-width: 0px; padding: 0px; width: 100%;\" class=\"scFormBlockAlign\">"; } ?>LOCALIZACIÓN<?php if ('' != $this->Ini->Block_img_exp && '' != $this->Ini->Block_img_col && !$this->Ini->Export_img_zip) { echo "</td></tr></table>"; } ?></TD>
       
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

    <TD class="scFormDataOdd css_pais_line" id="hidden_field_data_pais" style="<?php echo $sStyleHidden_pais; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_pais_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_pais_label" style=""><span id="id_label_pais"><?php echo $this->nm_new_label['pais']; ?></span><?php if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_mob']['php_cmp_required']['pais']) || $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_mob']['php_cmp_required']['pais'] == "on") { ?> <span class="scFormRequiredOdd">*</span> <?php }?></span><br>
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
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_mob']['Lookup_pais']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_mob']['Lookup_pais'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_mob']['Lookup_pais']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_mob']['Lookup_pais'] = array(); 
    }

   $old_value_pais = $this->pais;
   $old_value_fnacimiento = $this->fnacimiento;
   $old_value_lugarnac = $this->lugarnac;
   $old_value_fecha_ing = $this->fecha_ing;
   $old_value_fechafin = $this->fechafin;
   $old_value_salario = $this->salario;
   $old_value_immediate_boss = $this->immediate_boss;
   $old_value_operador_pila = $this->operador_pila;
   $old_value_fechaeps = $this->fechaeps;
   $old_value_fechaarl = $this->fechaarl;
   $old_value_fechapen = $this->fechapen;
   $old_value_fechafondocesa = $this->fechafondocesa;
   $old_value_fechacaja = $this->fechacaja;
   $old_value_personas_acargo = $this->personas_acargo;
   $old_value_num_hijos = $this->num_hijos;
   $old_value_fexpcarnet = $this->fexpcarnet;
   $old_value_fvencecarnet = $this->fvencecarnet;
   $this->nm_tira_formatacao();
   $this->nm_converte_datas(false);

   $this->nm_clear_val("pais");

   $unformatted_value_pais = $this->pais;
   $unformatted_value_fnacimiento = $this->fnacimiento;
   $unformatted_value_lugarnac = $this->lugarnac;
   $unformatted_value_fecha_ing = $this->fecha_ing;
   $unformatted_value_fechafin = $this->fechafin;
   $unformatted_value_salario = $this->salario;
   $unformatted_value_immediate_boss = $this->immediate_boss;
   $unformatted_value_operador_pila = $this->operador_pila;
   $unformatted_value_fechaeps = $this->fechaeps;
   $unformatted_value_fechaarl = $this->fechaarl;
   $unformatted_value_fechapen = $this->fechapen;
   $unformatted_value_fechafondocesa = $this->fechafondocesa;
   $unformatted_value_fechacaja = $this->fechacaja;
   $unformatted_value_personas_acargo = $this->personas_acargo;
   $unformatted_value_num_hijos = $this->num_hijos;
   $unformatted_value_fexpcarnet = $this->fexpcarnet;
   $unformatted_value_fvencecarnet = $this->fvencecarnet;

   $pago_auxilio_val_str = "";
   if (!empty($this->pago_auxilio))
   {
       if (is_array($this->pago_auxilio))
       {
           $Tmp_array = $this->pago_auxilio;
       }
       else
       {
           $Tmp_array = explode(";", $this->pago_auxilio);
       }
       $pago_auxilio_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $pago_auxilio_val_str)
          {
             $pago_auxilio_val_str .= ", ";
          }
          $pago_auxilio_val_str .= $Tmp_val_cmp;
       }
   }
   $prima_minimo_val_str = "";
   if (!empty($this->prima_minimo))
   {
       if (is_array($this->prima_minimo))
       {
           $Tmp_array = $this->prima_minimo;
       }
       else
       {
           $Tmp_array = explode(";", $this->prima_minimo);
       }
       $prima_minimo_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $prima_minimo_val_str)
          {
             $prima_minimo_val_str .= ", ";
          }
          $prima_minimo_val_str .= $Tmp_val_cmp;
       }
   }
   $aprobar_sol_empleado_val_str = "";
   if (!empty($this->aprobar_sol_empleado))
   {
       if (is_array($this->aprobar_sol_empleado))
       {
           $Tmp_array = $this->aprobar_sol_empleado;
       }
       else
       {
           $Tmp_array = explode(";", $this->aprobar_sol_empleado);
       }
       $aprobar_sol_empleado_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $aprobar_sol_empleado_val_str)
          {
             $aprobar_sol_empleado_val_str .= ", ";
          }
          $aprobar_sol_empleado_val_str .= $Tmp_val_cmp;
       }
   }
   $nm_comando = "SELECT id, name FROM country WHERE id = " . substr($this->Db->qstr($this->pais), 1, -1) . " ORDER BY name";

   $this->pais = $old_value_pais;
   $this->fnacimiento = $old_value_fnacimiento;
   $this->lugarnac = $old_value_lugarnac;
   $this->fecha_ing = $old_value_fecha_ing;
   $this->fechafin = $old_value_fechafin;
   $this->salario = $old_value_salario;
   $this->immediate_boss = $old_value_immediate_boss;
   $this->operador_pila = $old_value_operador_pila;
   $this->fechaeps = $old_value_fechaeps;
   $this->fechaarl = $old_value_fechaarl;
   $this->fechapen = $old_value_fechapen;
   $this->fechafondocesa = $old_value_fechafondocesa;
   $this->fechacaja = $old_value_fechacaja;
   $this->personas_acargo = $old_value_personas_acargo;
   $this->num_hijos = $old_value_num_hijos;
   $this->fexpcarnet = $old_value_fexpcarnet;
   $this->fvencecarnet = $old_value_fvencecarnet;

   if ('' != $this->pais)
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
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_mob']['Lookup_pais'][] = $rs->fields[0];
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
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=11"; } ?> style="display: none" alt="{datatype: 'integer', maxLength: 11, thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['pais']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['pais']['symbol_fmt']; ?>, allowNegative: false, onlyNegative: false, negativePos: <?php echo (4 == $this->field_config['pais']['format_neg'] ? "'suffix'" : "'prefix'") ?>, alignment: 'left', enterTab: true, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" >
<?php
$aRecData['pais'] = $this->pais;
$aLookup = array();
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_mob']['Lookup_pais']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_mob']['Lookup_pais'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_mob']['Lookup_pais']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_mob']['Lookup_pais'] = array(); 
    }

   $old_value_pais = $this->pais;
   $old_value_fnacimiento = $this->fnacimiento;
   $old_value_lugarnac = $this->lugarnac;
   $old_value_fecha_ing = $this->fecha_ing;
   $old_value_fechafin = $this->fechafin;
   $old_value_salario = $this->salario;
   $old_value_immediate_boss = $this->immediate_boss;
   $old_value_operador_pila = $this->operador_pila;
   $old_value_fechaeps = $this->fechaeps;
   $old_value_fechaarl = $this->fechaarl;
   $old_value_fechapen = $this->fechapen;
   $old_value_fechafondocesa = $this->fechafondocesa;
   $old_value_fechacaja = $this->fechacaja;
   $old_value_personas_acargo = $this->personas_acargo;
   $old_value_num_hijos = $this->num_hijos;
   $old_value_fexpcarnet = $this->fexpcarnet;
   $old_value_fvencecarnet = $this->fvencecarnet;
   $this->nm_tira_formatacao();
   $this->nm_converte_datas(false);

   $this->nm_clear_val("pais");

   $unformatted_value_pais = $this->pais;
   $unformatted_value_fnacimiento = $this->fnacimiento;
   $unformatted_value_lugarnac = $this->lugarnac;
   $unformatted_value_fecha_ing = $this->fecha_ing;
   $unformatted_value_fechafin = $this->fechafin;
   $unformatted_value_salario = $this->salario;
   $unformatted_value_immediate_boss = $this->immediate_boss;
   $unformatted_value_operador_pila = $this->operador_pila;
   $unformatted_value_fechaeps = $this->fechaeps;
   $unformatted_value_fechaarl = $this->fechaarl;
   $unformatted_value_fechapen = $this->fechapen;
   $unformatted_value_fechafondocesa = $this->fechafondocesa;
   $unformatted_value_fechacaja = $this->fechacaja;
   $unformatted_value_personas_acargo = $this->personas_acargo;
   $unformatted_value_num_hijos = $this->num_hijos;
   $unformatted_value_fexpcarnet = $this->fexpcarnet;
   $unformatted_value_fvencecarnet = $this->fvencecarnet;

   $pago_auxilio_val_str = "";
   if (!empty($this->pago_auxilio))
   {
       if (is_array($this->pago_auxilio))
       {
           $Tmp_array = $this->pago_auxilio;
       }
       else
       {
           $Tmp_array = explode(";", $this->pago_auxilio);
       }
       $pago_auxilio_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $pago_auxilio_val_str)
          {
             $pago_auxilio_val_str .= ", ";
          }
          $pago_auxilio_val_str .= $Tmp_val_cmp;
       }
   }
   $prima_minimo_val_str = "";
   if (!empty($this->prima_minimo))
   {
       if (is_array($this->prima_minimo))
       {
           $Tmp_array = $this->prima_minimo;
       }
       else
       {
           $Tmp_array = explode(";", $this->prima_minimo);
       }
       $prima_minimo_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $prima_minimo_val_str)
          {
             $prima_minimo_val_str .= ", ";
          }
          $prima_minimo_val_str .= $Tmp_val_cmp;
       }
   }
   $aprobar_sol_empleado_val_str = "";
   if (!empty($this->aprobar_sol_empleado))
   {
       if (is_array($this->aprobar_sol_empleado))
       {
           $Tmp_array = $this->aprobar_sol_empleado;
       }
       else
       {
           $Tmp_array = explode(";", $this->aprobar_sol_empleado);
       }
       $aprobar_sol_empleado_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $aprobar_sol_empleado_val_str)
          {
             $aprobar_sol_empleado_val_str .= ", ";
          }
          $aprobar_sol_empleado_val_str .= $Tmp_val_cmp;
       }
   }
   $nm_comando = "SELECT id, name FROM country WHERE id = " . substr($this->Db->qstr($this->pais), 1, -1) . " ORDER BY name";

   $this->pais = $old_value_pais;
   $this->fnacimiento = $old_value_fnacimiento;
   $this->lugarnac = $old_value_lugarnac;
   $this->fecha_ing = $old_value_fecha_ing;
   $this->fechafin = $old_value_fechafin;
   $this->salario = $old_value_salario;
   $this->immediate_boss = $old_value_immediate_boss;
   $this->operador_pila = $old_value_operador_pila;
   $this->fechaeps = $old_value_fechaeps;
   $this->fechaarl = $old_value_fechaarl;
   $this->fechapen = $old_value_fechapen;
   $this->fechafondocesa = $old_value_fechafondocesa;
   $this->fechacaja = $old_value_fechacaja;
   $this->personas_acargo = $old_value_personas_acargo;
   $this->num_hijos = $old_value_num_hijos;
   $this->fexpcarnet = $old_value_fexpcarnet;
   $this->fvencecarnet = $old_value_fvencecarnet;

   if ('' != $this->pais)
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
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_mob']['Lookup_pais'][] = $rs->fields[0];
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
<select id="id_ac_pais" class="scFormObjectOdd sc-ui-autocomp-pais css_pais_obj sc-js-input"><?php if ('' != $unformatted_value_pais) { ?><option value="<?php echo $unformatted_value_pais ?>" selected><?php echo $sAutocompValue ?></option><?php } ?></select></span><?php } ?>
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
<?php if (isset($this->nmgp_cmp_hidden['departamento']) && $this->nmgp_cmp_hidden['departamento'] == 'off') { $sc_hidden_yes++; ?>
<input type=hidden name="departamento" value="<?php echo $this->form_encode_input($this->departamento) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_departamento_line" id="hidden_field_data_departamento" style="<?php echo $sStyleHidden_departamento; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_departamento_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_departamento_label" style=""><span id="id_label_departamento"><?php echo $this->nm_new_label['departamento']; ?></span><?php if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_mob']['php_cmp_required']['departamento']) || $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_mob']['php_cmp_required']['departamento'] == "on") { ?> <span class="scFormRequiredOdd">*</span> <?php }?></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["departamento"]) &&  $this->nmgp_cmp_readonly["departamento"] == "on") { 
 
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_mob']['Lookup_departamento']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_mob']['Lookup_departamento'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_mob']['Lookup_departamento']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_mob']['Lookup_departamento'] = array(); 
}
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_mob']['Lookup_departamento']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_mob']['Lookup_departamento'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_mob']['Lookup_departamento']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_mob']['Lookup_departamento'] = array(); 
    }

   $old_value_pais = $this->pais;
   $old_value_fnacimiento = $this->fnacimiento;
   $old_value_lugarnac = $this->lugarnac;
   $old_value_fecha_ing = $this->fecha_ing;
   $old_value_fechafin = $this->fechafin;
   $old_value_salario = $this->salario;
   $old_value_immediate_boss = $this->immediate_boss;
   $old_value_operador_pila = $this->operador_pila;
   $old_value_fechaeps = $this->fechaeps;
   $old_value_fechaarl = $this->fechaarl;
   $old_value_fechapen = $this->fechapen;
   $old_value_fechafondocesa = $this->fechafondocesa;
   $old_value_fechacaja = $this->fechacaja;
   $old_value_personas_acargo = $this->personas_acargo;
   $old_value_num_hijos = $this->num_hijos;
   $old_value_fexpcarnet = $this->fexpcarnet;
   $old_value_fvencecarnet = $this->fvencecarnet;
   $this->nm_tira_formatacao();
   $this->nm_converte_datas(false);


   $unformatted_value_pais = $this->pais;
   $unformatted_value_fnacimiento = $this->fnacimiento;
   $unformatted_value_lugarnac = $this->lugarnac;
   $unformatted_value_fecha_ing = $this->fecha_ing;
   $unformatted_value_fechafin = $this->fechafin;
   $unformatted_value_salario = $this->salario;
   $unformatted_value_immediate_boss = $this->immediate_boss;
   $unformatted_value_operador_pila = $this->operador_pila;
   $unformatted_value_fechaeps = $this->fechaeps;
   $unformatted_value_fechaarl = $this->fechaarl;
   $unformatted_value_fechapen = $this->fechapen;
   $unformatted_value_fechafondocesa = $this->fechafondocesa;
   $unformatted_value_fechacaja = $this->fechacaja;
   $unformatted_value_personas_acargo = $this->personas_acargo;
   $unformatted_value_num_hijos = $this->num_hijos;
   $unformatted_value_fexpcarnet = $this->fexpcarnet;
   $unformatted_value_fvencecarnet = $this->fvencecarnet;

   $pago_auxilio_val_str = "";
   if (!empty($this->pago_auxilio))
   {
       if (is_array($this->pago_auxilio))
       {
           $Tmp_array = $this->pago_auxilio;
       }
       else
       {
           $Tmp_array = explode(";", $this->pago_auxilio);
       }
       $pago_auxilio_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $pago_auxilio_val_str)
          {
             $pago_auxilio_val_str .= ", ";
          }
          $pago_auxilio_val_str .= $Tmp_val_cmp;
       }
   }
   $prima_minimo_val_str = "";
   if (!empty($this->prima_minimo))
   {
       if (is_array($this->prima_minimo))
       {
           $Tmp_array = $this->prima_minimo;
       }
       else
       {
           $Tmp_array = explode(";", $this->prima_minimo);
       }
       $prima_minimo_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $prima_minimo_val_str)
          {
             $prima_minimo_val_str .= ", ";
          }
          $prima_minimo_val_str .= $Tmp_val_cmp;
       }
   }
   $aprobar_sol_empleado_val_str = "";
   if (!empty($this->aprobar_sol_empleado))
   {
       if (is_array($this->aprobar_sol_empleado))
       {
           $Tmp_array = $this->aprobar_sol_empleado;
       }
       else
       {
           $Tmp_array = explode(";", $this->aprobar_sol_empleado);
       }
       $aprobar_sol_empleado_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $aprobar_sol_empleado_val_str)
          {
             $aprobar_sol_empleado_val_str .= ", ";
          }
          $aprobar_sol_empleado_val_str .= $Tmp_val_cmp;
       }
   }
   $nm_comando = "SELECT iddepartamento, nombre  FROM departamento  ORDER BY nombre";

   $this->pais = $old_value_pais;
   $this->fnacimiento = $old_value_fnacimiento;
   $this->lugarnac = $old_value_lugarnac;
   $this->fecha_ing = $old_value_fecha_ing;
   $this->fechafin = $old_value_fechafin;
   $this->salario = $old_value_salario;
   $this->immediate_boss = $old_value_immediate_boss;
   $this->operador_pila = $old_value_operador_pila;
   $this->fechaeps = $old_value_fechaeps;
   $this->fechaarl = $old_value_fechaarl;
   $this->fechapen = $old_value_fechapen;
   $this->fechafondocesa = $old_value_fechafondocesa;
   $this->fechacaja = $old_value_fechacaja;
   $this->personas_acargo = $old_value_personas_acargo;
   $this->num_hijos = $old_value_num_hijos;
   $this->fexpcarnet = $old_value_fexpcarnet;
   $this->fvencecarnet = $old_value_fvencecarnet;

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
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_mob']['Lookup_departamento'][] = $rs->fields[0];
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
   $departamento_look = ""; 
   $todox = str_replace("?#?@?#?", "?#?@ ?#?", trim($nmgp_def_dados)) ; 
   $todo  = explode("?@?", $todox) ; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->departamento_1))
          {
              foreach ($this->departamento_1 as $tmp_departamento)
              {
                  if (trim($tmp_departamento) === trim($cadaselect[1])) { $departamento_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->departamento) === trim($cadaselect[1])) { $departamento_look .= $cadaselect[0]; } 
          $x++; 
   }

?>
<input type="hidden" name="departamento" value="<?php echo $this->form_encode_input($departamento) . "\">" . $departamento_look . ""; ?>
<?php } else { ?>
<?php
   $todo = $this->Form_lookup_departamento();
   $x = 0 ; 
   $departamento_look = ""; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->departamento_1))
          {
              foreach ($this->departamento_1 as $tmp_departamento)
              {
                  if (trim($tmp_departamento) === trim($cadaselect[1])) { $departamento_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->departamento) === trim($cadaselect[1])) { $departamento_look .= $cadaselect[0]; } 
          $x++; 
   }
          if (empty($departamento_look))
          {
              $departamento_look = $this->departamento;
          }
   $x = 0; 
   echo "<span id=\"id_read_on_departamento\" class=\"css_departamento_line\" style=\"" .  $sStyleReadLab_departamento . "\">" . $this->form_format_readonly("departamento", $this->form_encode_input($departamento_look)) . "</span><span id=\"id_read_off_departamento\" class=\"css_read_off_departamento" . $this->classes_100perc_fields['span_input'] . "\" style=\"white-space: nowrap; " . $sStyleReadInp_departamento . "\">";
   echo " <span id=\"idAjaxSelect_departamento\" class=\"" . $this->classes_100perc_fields['span_select'] . "\"><select class=\"sc-js-input scFormObjectOdd css_departamento_obj" . $this->classes_100perc_fields['input'] . "\" style=\"\" id=\"id_sc_field_departamento\" name=\"departamento\" size=\"1\" alt=\"{type: 'select', enterTab: true}\">" ; 
   echo "\r" ; 
   $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_mob']['Lookup_departamento'][] = '0'; 
   echo "  <option value=\"0\">" . str_replace("<", "&lt;","Elija una opción") . "</option>" ; 
   while (!empty($todo[$x]) && !$nm_nao_carga) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          echo "  <option value=\"$cadaselect[1]\"" ; 
          if (trim($this->departamento) === trim($cadaselect[1])) 
          {
              echo " selected" ; 
          }
          if (strtoupper($cadaselect[2]) == "S") 
          {
              if (empty($this->departamento)) 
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
   if (isset($this->Ini->sc_lig_md5["form_departamento"]) && $this->Ini->sc_lig_md5["form_departamento"] == "S") {
       $Parms_Lig  = "nm_evt_ret_edit*scindo_ajax_form_empleados_mob_lkpedt_refresh_departamento*scoutnmgp_url_saida*scin*scoutsc_redir_atualiz*scinok*scout";
       $Md5_Lig    = "@SC_par@" . $this->form_encode_input($this->Ini->sc_page) . "@SC_par@form_empleados_mob@SC_par@" . md5($Parms_Lig);
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_mob']['Lig_Md5'][md5($Parms_Lig)] = $Parms_Lig;
   } else {
       $Md5_Lig  = "nm_evt_ret_edit*scindo_ajax_form_empleados_mob_lkpedt_refresh_departamento*scoutnmgp_url_saida*scin*scoutsc_redir_atualiz*scinok*scout";
   }
 ?><?php echo nmButtonOutput($this->arr_buttons, "bform_lookuplink", "nm_submit_cap('" . $this->Ini->link_form_departamento_edit. "', '" . $Md5_Lig . "')", "nm_submit_cap('" . $this->Ini->link_form_departamento_edit. "', '" . $Md5_Lig . "')", "fldedt_departamento", "", "", "", "", "", "", $this->Ini->path_botoes, "", "", "", "", "");?>
<?php    echo "</span>";
?> 
<?php  }?>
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
<?php if (isset($this->nmgp_cmp_hidden['municipio']) && $this->nmgp_cmp_hidden['municipio'] == 'off') { $sc_hidden_yes++; ?>
<input type=hidden name="municipio" value="<?php echo $this->form_encode_input($this->municipio) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_municipio_line" id="hidden_field_data_municipio" style="<?php echo $sStyleHidden_municipio; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_municipio_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_municipio_label" style=""><span id="id_label_municipio"><?php echo $this->nm_new_label['municipio']; ?></span><?php if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_mob']['php_cmp_required']['municipio']) || $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_mob']['php_cmp_required']['municipio'] == "on") { ?> <span class="scFormRequiredOdd">*</span> <?php }?></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["municipio"]) &&  $this->nmgp_cmp_readonly["municipio"] == "on") { 
 
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_mob']['Lookup_municipio']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_mob']['Lookup_municipio'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_mob']['Lookup_municipio']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_mob']['Lookup_municipio'] = array(); 
}
if ($this->departamento != "")
{ 
   $this->nm_clear_val("departamento");
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_mob']['Lookup_municipio']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_mob']['Lookup_municipio'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_mob']['Lookup_municipio']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_mob']['Lookup_municipio'] = array(); 
    }

   $old_value_pais = $this->pais;
   $old_value_fnacimiento = $this->fnacimiento;
   $old_value_lugarnac = $this->lugarnac;
   $old_value_fecha_ing = $this->fecha_ing;
   $old_value_fechafin = $this->fechafin;
   $old_value_salario = $this->salario;
   $old_value_immediate_boss = $this->immediate_boss;
   $old_value_operador_pila = $this->operador_pila;
   $old_value_fechaeps = $this->fechaeps;
   $old_value_fechaarl = $this->fechaarl;
   $old_value_fechapen = $this->fechapen;
   $old_value_fechafondocesa = $this->fechafondocesa;
   $old_value_fechacaja = $this->fechacaja;
   $old_value_personas_acargo = $this->personas_acargo;
   $old_value_num_hijos = $this->num_hijos;
   $old_value_fexpcarnet = $this->fexpcarnet;
   $old_value_fvencecarnet = $this->fvencecarnet;
   $this->nm_tira_formatacao();
   $this->nm_converte_datas(false);


   $unformatted_value_pais = $this->pais;
   $unformatted_value_fnacimiento = $this->fnacimiento;
   $unformatted_value_lugarnac = $this->lugarnac;
   $unformatted_value_fecha_ing = $this->fecha_ing;
   $unformatted_value_fechafin = $this->fechafin;
   $unformatted_value_salario = $this->salario;
   $unformatted_value_immediate_boss = $this->immediate_boss;
   $unformatted_value_operador_pila = $this->operador_pila;
   $unformatted_value_fechaeps = $this->fechaeps;
   $unformatted_value_fechaarl = $this->fechaarl;
   $unformatted_value_fechapen = $this->fechapen;
   $unformatted_value_fechafondocesa = $this->fechafondocesa;
   $unformatted_value_fechacaja = $this->fechacaja;
   $unformatted_value_personas_acargo = $this->personas_acargo;
   $unformatted_value_num_hijos = $this->num_hijos;
   $unformatted_value_fexpcarnet = $this->fexpcarnet;
   $unformatted_value_fvencecarnet = $this->fvencecarnet;

   $nm_comando = "SELECT idmunicipios, nombremunicipio  FROM municipio WHERE iddepartamento = $this->departamento  ORDER BY nombremunicipio";

   $this->pais = $old_value_pais;
   $this->fnacimiento = $old_value_fnacimiento;
   $this->lugarnac = $old_value_lugarnac;
   $this->fecha_ing = $old_value_fecha_ing;
   $this->fechafin = $old_value_fechafin;
   $this->salario = $old_value_salario;
   $this->immediate_boss = $old_value_immediate_boss;
   $this->operador_pila = $old_value_operador_pila;
   $this->fechaeps = $old_value_fechaeps;
   $this->fechaarl = $old_value_fechaarl;
   $this->fechapen = $old_value_fechapen;
   $this->fechafondocesa = $old_value_fechafondocesa;
   $this->fechacaja = $old_value_fechacaja;
   $this->personas_acargo = $old_value_personas_acargo;
   $this->num_hijos = $old_value_num_hijos;
   $this->fexpcarnet = $old_value_fexpcarnet;
   $this->fvencecarnet = $old_value_fvencecarnet;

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
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_mob']['Lookup_municipio'][] = $rs->fields[0];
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
} 
   $x = 0; 
   $municipio_look = ""; 
   $todox = str_replace("?#?@?#?", "?#?@ ?#?", trim($nmgp_def_dados)) ; 
   $todo  = explode("?@?", $todox) ; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->municipio_1))
          {
              foreach ($this->municipio_1 as $tmp_municipio)
              {
                  if (trim($tmp_municipio) === trim($cadaselect[1])) { $municipio_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->municipio) === trim($cadaselect[1])) { $municipio_look .= $cadaselect[0]; } 
          $x++; 
   }

?>
<input type="hidden" name="municipio" value="<?php echo $this->form_encode_input($municipio) . "\">" . $municipio_look . ""; ?>
<?php } else { ?>
<?php
   $todo = $this->Form_lookup_municipio();
   $x = 0 ; 
   $municipio_look = ""; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->municipio_1))
          {
              foreach ($this->municipio_1 as $tmp_municipio)
              {
                  if (trim($tmp_municipio) === trim($cadaselect[1])) { $municipio_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->municipio) === trim($cadaselect[1])) { $municipio_look .= $cadaselect[0]; } 
          $x++; 
   }
          if (empty($municipio_look))
          {
              $municipio_look = $this->municipio;
          }
   $x = 0; 
   echo "<span id=\"id_read_on_municipio\" class=\"css_municipio_line\" style=\"" .  $sStyleReadLab_municipio . "\">" . $this->form_format_readonly("municipio", $this->form_encode_input($municipio_look)) . "</span><span id=\"id_read_off_municipio\" class=\"css_read_off_municipio" . $this->classes_100perc_fields['span_input'] . "\" style=\"white-space: nowrap; " . $sStyleReadInp_municipio . "\">";
   echo " <span id=\"idAjaxSelect_municipio\" class=\"" . $this->classes_100perc_fields['span_select'] . "\"><select class=\"sc-js-input scFormObjectOdd css_municipio_obj" . $this->classes_100perc_fields['input'] . "\" style=\"\" id=\"id_sc_field_municipio\" name=\"municipio\" size=\"1\" alt=\"{type: 'select', enterTab: true}\">" ; 
   echo "\r" ; 
   $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_mob']['Lookup_municipio'][] = '0'; 
   echo "  <option value=\"0\">" . str_replace("<", "&lt;","Elija una opción") . "</option>" ; 
   while (!empty($todo[$x]) && !$nm_nao_carga) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          echo "  <option value=\"$cadaselect[1]\"" ; 
          if (trim($this->municipio) === trim($cadaselect[1])) 
          {
              echo " selected" ; 
          }
          if (strtoupper($cadaselect[2]) == "S") 
          {
              if (empty($this->municipio)) 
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
   if (isset($this->Ini->sc_lig_md5["form_municipio"]) && $this->Ini->sc_lig_md5["form_municipio"] == "S") {
       $Parms_Lig  = "nm_evt_ret_edit*scindo_ajax_form_empleados_mob_lkpedt_refresh_municipio*scoutnmgp_url_saida*scin*scoutsc_redir_atualiz*scinok*scout";
       $Md5_Lig    = "@SC_par@" . $this->form_encode_input($this->Ini->sc_page) . "@SC_par@form_empleados_mob@SC_par@" . md5($Parms_Lig);
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_mob']['Lig_Md5'][md5($Parms_Lig)] = $Parms_Lig;
   } else {
       $Md5_Lig  = "nm_evt_ret_edit*scindo_ajax_form_empleados_mob_lkpedt_refresh_municipio*scoutnmgp_url_saida*scin*scoutsc_redir_atualiz*scinok*scout";
   }
 ?><?php echo nmButtonOutput($this->arr_buttons, "bform_lookuplink", "nm_submit_cap('" . $this->Ini->link_form_municipio_edit. "', '" . $Md5_Lig . "')", "nm_submit_cap('" . $this->Ini->link_form_municipio_edit. "', '" . $Md5_Lig . "')", "fldedt_municipio", "", "", "", "", "", "", $this->Ini->path_botoes, "", "", "", "", "");?>
<?php    echo "</span>";
?> 
<?php  }?>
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

    <TD class="scFormDataOdd css_direccion_line" id="hidden_field_data_direccion" style="<?php echo $sStyleHidden_direccion; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_direccion_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_direccion_label" style=""><span id="id_label_direccion"><?php echo $this->nm_new_label['direccion']; ?></span><?php if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_mob']['php_cmp_required']['direccion']) || $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_mob']['php_cmp_required']['direccion'] == "on") { ?> <span class="scFormRequiredOdd">*</span> <?php }?></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["direccion"]) &&  $this->nmgp_cmp_readonly["direccion"] == "on") { 

 ?>
<input type="hidden" name="direccion" value="<?php echo $this->form_encode_input($direccion) . "\">" . $direccion . ""; ?>
<?php } else { ?>
<span id="id_read_on_direccion" class="sc-ui-readonly-direccion css_direccion_line" style="<?php echo $sStyleReadLab_direccion; ?>"><?php echo $this->form_format_readonly("direccion", $this->form_encode_input($this->direccion)); ?></span><span id="id_read_off_direccion" class="css_read_off_direccion<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_direccion; ?>">
 <input class="sc-js-input scFormObjectOdd css_direccion_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_direccion" type=text name="direccion" value="<?php echo $this->form_encode_input($direccion) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=34"; } ?> maxlength=150 alt="{datatype: 'text', maxLength: 150, allowedChars: '<?php echo $this->allowedCharsCharset("") ?>', lettersCase: '', enterTab: true, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_direccion_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_direccion_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 






<?php $sStyleHidden_direccion_dumb = ('' == $sStyleHidden_direccion) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_direccion_dumb" style="<?php echo $sStyleHidden_direccion_dumb; ?>"></TD>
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
       <TD align="" valign="" class="scFormBlockFont"><?php if ('' != $this->Ini->Block_img_exp && '' != $this->Ini->Block_img_col && !$this->Ini->Export_img_zip) { echo "<table style=\"border-collapse: collapse; height: 100%; width: 100%\"><tr><td style=\"vertical-align: middle; border-width: 0px; padding: 0px 2px 0px 0px\"><img id=\"SC_blk_pdf4\" src=\"" . $this->Ini->path_icones . "/" . $this->Ini->Block_img_col . "\" style=\"border: 0px; float: left\" class=\"sc-ui-block-control\"></td><td style=\"border-width: 0px; padding: 0px; width: 100%;\" class=\"scFormBlockAlign\">"; } ?>CONTACTO<?php if ('' != $this->Ini->Block_img_exp && '' != $this->Ini->Block_img_col && !$this->Ini->Export_img_zip) { echo "</td></tr></table>"; } ?></TD>
       
      </TR>
     </TABLE>
    </TD>




   </tr>
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['mail']))
    {
        $this->nm_new_label['mail'] = "Correo Electronico";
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

    <TD class="scFormDataOdd css_mail_line" id="hidden_field_data_mail" style="<?php echo $sStyleHidden_mail; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_mail_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_mail_label" style=""><span id="id_label_mail"><?php echo $this->nm_new_label['mail']; ?></span><?php if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_mob']['php_cmp_required']['mail']) || $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_mob']['php_cmp_required']['mail'] == "on") { ?> <span class="scFormRequiredOdd">*</span> <?php }?></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["mail"]) &&  $this->nmgp_cmp_readonly["mail"] == "on") { 

 ?>
<input type="hidden" name="mail" value="<?php echo $this->form_encode_input($mail) . "\">" . $mail . ""; ?>
<?php } else { ?>
<span id="id_read_on_mail" class="sc-ui-readonly-mail css_mail_line" style="<?php echo $sStyleReadLab_mail; ?>"><?php echo $this->form_format_readonly("mail", $this->form_encode_input($this->mail)); ?></span><span id="id_read_off_mail" class="css_read_off_mail<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_mail; ?>">
 <input class="sc-js-input scFormObjectOdd css_mail_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_mail" type=text name="mail" value="<?php echo $this->form_encode_input($mail) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=34"; } ?> maxlength=50 alt="{datatype: 'text', maxLength: 50, allowedChars: '<?php echo $this->allowedCharsCharset("") ?>', lettersCase: '', enterTab: true, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_mail_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_mail_text"></span></td></tr></table></td></tr></table> </TD>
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
        $this->nm_new_label['telefono'] = "Telefono";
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
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=34"; } ?> maxlength=100 alt="{datatype: 'text', maxLength: 100, allowedChars: '<?php echo $this->allowedCharsCharset("") ?>', lettersCase: '', enterTab: true, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_telefono_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_telefono_text"></span></td></tr></table></td></tr></table> </TD>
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

    <TD class="scFormDataOdd css_celular_line" id="hidden_field_data_celular" style="<?php echo $sStyleHidden_celular; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_celular_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_celular_label" style=""><span id="id_label_celular"><?php echo $this->nm_new_label['celular']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["celular"]) &&  $this->nmgp_cmp_readonly["celular"] == "on") { 

 ?>
<input type="hidden" name="celular" value="<?php echo $this->form_encode_input($celular) . "\">" . $celular . ""; ?>
<?php } else { ?>
<span id="id_read_on_celular" class="sc-ui-readonly-celular css_celular_line" style="<?php echo $sStyleReadLab_celular; ?>"><?php echo $this->form_format_readonly("celular", $this->form_encode_input($this->celular)); ?></span><span id="id_read_off_celular" class="css_read_off_celular<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_celular; ?>">
 <input class="sc-js-input scFormObjectOdd css_celular_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_celular" type=text name="celular" value="<?php echo $this->form_encode_input($celular) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=34"; } ?> maxlength=20 alt="{datatype: 'text', maxLength: 20, allowedChars: '<?php echo $this->allowedCharsCharset("") ?>', lettersCase: '', enterTab: true, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_celular_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_celular_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['nom_contacto']))
    {
        $this->nm_new_label['nom_contacto'] = "Contacto en caso de emergencia";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $nom_contacto = $this->nom_contacto;
   $sStyleHidden_nom_contacto = '';
   if (isset($this->nmgp_cmp_hidden['nom_contacto']) && $this->nmgp_cmp_hidden['nom_contacto'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['nom_contacto']);
       $sStyleHidden_nom_contacto = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_nom_contacto = 'display: none;';
   $sStyleReadInp_nom_contacto = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['nom_contacto']) && $this->nmgp_cmp_readonly['nom_contacto'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['nom_contacto']);
       $sStyleReadLab_nom_contacto = '';
       $sStyleReadInp_nom_contacto = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['nom_contacto']) && $this->nmgp_cmp_hidden['nom_contacto'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="nom_contacto" value="<?php echo $this->form_encode_input($nom_contacto) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_nom_contacto_line" id="hidden_field_data_nom_contacto" style="<?php echo $sStyleHidden_nom_contacto; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_nom_contacto_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_nom_contacto_label" style=""><span id="id_label_nom_contacto"><?php echo $this->nm_new_label['nom_contacto']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["nom_contacto"]) &&  $this->nmgp_cmp_readonly["nom_contacto"] == "on") { 

 ?>
<input type="hidden" name="nom_contacto" value="<?php echo $this->form_encode_input($nom_contacto) . "\">" . $nom_contacto . ""; ?>
<?php } else { ?>
<span id="id_read_on_nom_contacto" class="sc-ui-readonly-nom_contacto css_nom_contacto_line" style="<?php echo $sStyleReadLab_nom_contacto; ?>"><?php echo $this->form_format_readonly("nom_contacto", $this->form_encode_input($this->nom_contacto)); ?></span><span id="id_read_off_nom_contacto" class="css_read_off_nom_contacto<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_nom_contacto; ?>">
 <input class="sc-js-input scFormObjectOdd css_nom_contacto_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_nom_contacto" type=text name="nom_contacto" value="<?php echo $this->form_encode_input($nom_contacto) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=50"; } ?> maxlength=32767 alt="{datatype: 'text', maxLength: 32767, allowedChars: '<?php echo $this->allowedCharsCharset("") ?>', lettersCase: '', enterTab: true, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_nom_contacto_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_nom_contacto_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['tel_contacto']))
    {
        $this->nm_new_label['tel_contacto'] = "Tel. Contacto";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $tel_contacto = $this->tel_contacto;
   $sStyleHidden_tel_contacto = '';
   if (isset($this->nmgp_cmp_hidden['tel_contacto']) && $this->nmgp_cmp_hidden['tel_contacto'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['tel_contacto']);
       $sStyleHidden_tel_contacto = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_tel_contacto = 'display: none;';
   $sStyleReadInp_tel_contacto = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['tel_contacto']) && $this->nmgp_cmp_readonly['tel_contacto'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['tel_contacto']);
       $sStyleReadLab_tel_contacto = '';
       $sStyleReadInp_tel_contacto = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['tel_contacto']) && $this->nmgp_cmp_hidden['tel_contacto'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="tel_contacto" value="<?php echo $this->form_encode_input($tel_contacto) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_tel_contacto_line" id="hidden_field_data_tel_contacto" style="<?php echo $sStyleHidden_tel_contacto; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_tel_contacto_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_tel_contacto_label" style=""><span id="id_label_tel_contacto"><?php echo $this->nm_new_label['tel_contacto']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["tel_contacto"]) &&  $this->nmgp_cmp_readonly["tel_contacto"] == "on") { 

 ?>
<input type="hidden" name="tel_contacto" value="<?php echo $this->form_encode_input($tel_contacto) . "\">" . $tel_contacto . ""; ?>
<?php } else { ?>
<span id="id_read_on_tel_contacto" class="sc-ui-readonly-tel_contacto css_tel_contacto_line" style="<?php echo $sStyleReadLab_tel_contacto; ?>"><?php echo $this->form_format_readonly("tel_contacto", $this->form_encode_input($this->tel_contacto)); ?></span><span id="id_read_off_tel_contacto" class="css_read_off_tel_contacto<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_tel_contacto; ?>">
 <input class="sc-js-input scFormObjectOdd css_tel_contacto_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_tel_contacto" type=text name="tel_contacto" value="<?php echo $this->form_encode_input($tel_contacto) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=50"; } ?> maxlength=50 alt="{datatype: 'text', maxLength: 50, allowedChars: '<?php echo $this->allowedCharsCharset("") ?>', lettersCase: '', enterTab: true, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_tel_contacto_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_tel_contacto_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 






<?php $sStyleHidden_tel_contacto_dumb = ('' == $sStyleHidden_tel_contacto) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_tel_contacto_dumb" style="<?php echo $sStyleHidden_tel_contacto_dumb; ?>"></TD>
   </tr>
<?php $sc_hidden_no = 1; ?>
</TABLE></div><!-- bloco_f -->
   </td>
   </tr></table>
   <a name="bloco_5"></a>
   <table width="100%" height="100%" cellpadding="0" cellspacing=0><tr valign="top"><td width="100%" height="">
<div id="div_hidden_bloco_5"><!-- bloco_c -->
<TABLE align="center" id="hidden_bloco_5" class="scFormTable<?php echo $this->classes_100perc_fields['table'] ?>" width="100%" style="height: 100%;">   <tr>


    <TD colspan="1" height="20" class="scFormBlock">
     <TABLE style="padding: 0px; spacing: 0px; border-width: 0px;" width="100%" height="100%">
      <TR>
       <TD align="" valign="" class="scFormBlockFont"><?php if ('' != $this->Ini->Block_img_exp && '' != $this->Ini->Block_img_col && !$this->Ini->Export_img_zip) { echo "<table style=\"border-collapse: collapse; height: 100%; width: 100%\"><tr><td style=\"vertical-align: middle; border-width: 0px; padding: 0px 2px 0px 0px\"><img id=\"SC_blk_pdf5\" src=\"" . $this->Ini->path_icones . "/" . $this->Ini->Block_img_col . "\" style=\"border: 0px; float: left\" class=\"sc-ui-block-control\"></td><td style=\"border-width: 0px; padding: 0px; width: 100%;\" class=\"scFormBlockAlign\">"; } ?>ADICIONAL<?php if ('' != $this->Ini->Block_img_exp && '' != $this->Ini->Block_img_col && !$this->Ini->Export_img_zip) { echo "</td></tr></table>"; } ?></TD>
       
      </TR>
     </TABLE>
    </TD>




   </tr>
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['fnacimiento']))
    {
        $this->nm_new_label['fnacimiento'] = "Fecha de Nacimiento";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $fnacimiento = $this->fnacimiento;
   $sStyleHidden_fnacimiento = '';
   if (isset($this->nmgp_cmp_hidden['fnacimiento']) && $this->nmgp_cmp_hidden['fnacimiento'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['fnacimiento']);
       $sStyleHidden_fnacimiento = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_fnacimiento = 'display: none;';
   $sStyleReadInp_fnacimiento = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['fnacimiento']) && $this->nmgp_cmp_readonly['fnacimiento'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['fnacimiento']);
       $sStyleReadLab_fnacimiento = '';
       $sStyleReadInp_fnacimiento = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['fnacimiento']) && $this->nmgp_cmp_hidden['fnacimiento'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="fnacimiento" value="<?php echo $this->form_encode_input($fnacimiento) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_fnacimiento_line" id="hidden_field_data_fnacimiento" style="<?php echo $sStyleHidden_fnacimiento; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_fnacimiento_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_fnacimiento_label" style=""><span id="id_label_fnacimiento"><?php echo $this->nm_new_label['fnacimiento']; ?></span><?php if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_mob']['php_cmp_required']['fnacimiento']) || $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_mob']['php_cmp_required']['fnacimiento'] == "on") { ?> <span class="scFormRequiredOdd">*</span> <?php }?></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["fnacimiento"]) &&  $this->nmgp_cmp_readonly["fnacimiento"] == "on") { 

 ?>
<input type="hidden" name="fnacimiento" value="<?php echo $this->form_encode_input($fnacimiento) . "\">" . $fnacimiento . ""; ?>
<?php } else { ?>
<span id="id_read_on_fnacimiento" class="sc-ui-readonly-fnacimiento css_fnacimiento_line" style="<?php echo $sStyleReadLab_fnacimiento; ?>"><?php echo $this->form_format_readonly("fnacimiento", $this->form_encode_input($fnacimiento)); ?></span><span id="id_read_off_fnacimiento" class="css_read_off_fnacimiento<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_fnacimiento; ?>"><?php
$tmp_form_data = $this->field_config['fnacimiento']['date_format'];
$tmp_form_data = str_replace('yyyy', $this->Ini->Nm_lang['lang_srch_year'], $tmp_form_data);
$tmp_form_data = str_replace('aaaa', $this->Ini->Nm_lang['lang_srch_year'], $tmp_form_data);
$tmp_form_data = str_replace('dd'  , $this->Ini->Nm_lang['lang_srch_days'], $tmp_form_data);
$tmp_form_data = str_replace('mm'  , $this->Ini->Nm_lang['lang_srch_mnth'], $tmp_form_data);
$tmp_form_data = str_replace('hh'  , $this->Ini->Nm_lang['lang_srch_time'], $tmp_form_data);
$tmp_form_data = str_replace('ii'  , $this->Ini->Nm_lang['lang_srch_mint'], $tmp_form_data);
$tmp_form_data = str_replace('ss'  , $this->Ini->Nm_lang['lang_srch_scnd'], $tmp_form_data);
$tmp_form_data = str_replace(';'   , ' '                                       , $tmp_form_data);
?>
<?php
$miniCalendarButton = $this->jqueryButtonText('calendar');
if ('scButton_' == substr($miniCalendarButton[1], 0, 9)) {
    $miniCalendarButton[1] = substr($miniCalendarButton[1], 9);
}
?>
<span class='trigger-picker-<?php echo $miniCalendarButton[1]; ?>' style='display: inherit; width: 100%'>

 <input class="sc-js-input scFormObjectOdd css_fnacimiento_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_fnacimiento" type=text name="fnacimiento" value="<?php echo $this->form_encode_input($fnacimiento) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=10"; } ?> alt="{datatype: 'date', dateSep: '<?php echo $this->field_config['fnacimiento']['date_sep']; ?>', dateFormat: '<?php echo $this->field_config['fnacimiento']['date_format']; ?>', enterTab: true, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span>
</span><?php } ?>
<span class="scFormDataHelpOdd" style="display: block"><?php echo $tmp_form_data; ?></span></td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_fnacimiento_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_fnacimiento_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['lugarnac']))
    {
        $this->nm_new_label['lugarnac'] = "Lugar de Nacimieno";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $lugarnac = $this->lugarnac;
   $sStyleHidden_lugarnac = '';
   if (isset($this->nmgp_cmp_hidden['lugarnac']) && $this->nmgp_cmp_hidden['lugarnac'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['lugarnac']);
       $sStyleHidden_lugarnac = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_lugarnac = 'display: none;';
   $sStyleReadInp_lugarnac = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['lugarnac']) && $this->nmgp_cmp_readonly['lugarnac'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['lugarnac']);
       $sStyleReadLab_lugarnac = '';
       $sStyleReadInp_lugarnac = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['lugarnac']) && $this->nmgp_cmp_hidden['lugarnac'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="lugarnac" value="<?php echo $this->form_encode_input($lugarnac) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_lugarnac_line" id="hidden_field_data_lugarnac" style="<?php echo $sStyleHidden_lugarnac; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_lugarnac_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_lugarnac_label" style=""><span id="id_label_lugarnac"><?php echo $this->nm_new_label['lugarnac']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["lugarnac"]) &&  $this->nmgp_cmp_readonly["lugarnac"] == "on") { 

 ?>
<input type="hidden" name="lugarnac" value="<?php echo $this->form_encode_input($lugarnac) . "\">" . $lugarnac . ""; ?>
<?php } else { ?>

<?php
$aRecData['lugarnac'] = $this->lugarnac;
$aLookup = array();
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_mob']['Lookup_lugarnac']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_mob']['Lookup_lugarnac'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_mob']['Lookup_lugarnac']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_mob']['Lookup_lugarnac'] = array(); 
    }

   $old_value_pais = $this->pais;
   $old_value_fnacimiento = $this->fnacimiento;
   $old_value_lugarnac = $this->lugarnac;
   $old_value_fecha_ing = $this->fecha_ing;
   $old_value_fechafin = $this->fechafin;
   $old_value_salario = $this->salario;
   $old_value_immediate_boss = $this->immediate_boss;
   $old_value_operador_pila = $this->operador_pila;
   $old_value_fechaeps = $this->fechaeps;
   $old_value_fechaarl = $this->fechaarl;
   $old_value_fechapen = $this->fechapen;
   $old_value_fechafondocesa = $this->fechafondocesa;
   $old_value_fechacaja = $this->fechacaja;
   $old_value_personas_acargo = $this->personas_acargo;
   $old_value_num_hijos = $this->num_hijos;
   $old_value_fexpcarnet = $this->fexpcarnet;
   $old_value_fvencecarnet = $this->fvencecarnet;
   $this->nm_tira_formatacao();
   $this->nm_converte_datas(false);

   $this->nm_clear_val("lugarnac");

   $unformatted_value_pais = $this->pais;
   $unformatted_value_fnacimiento = $this->fnacimiento;
   $unformatted_value_lugarnac = $this->lugarnac;
   $unformatted_value_fecha_ing = $this->fecha_ing;
   $unformatted_value_fechafin = $this->fechafin;
   $unformatted_value_salario = $this->salario;
   $unformatted_value_immediate_boss = $this->immediate_boss;
   $unformatted_value_operador_pila = $this->operador_pila;
   $unformatted_value_fechaeps = $this->fechaeps;
   $unformatted_value_fechaarl = $this->fechaarl;
   $unformatted_value_fechapen = $this->fechapen;
   $unformatted_value_fechafondocesa = $this->fechafondocesa;
   $unformatted_value_fechacaja = $this->fechacaja;
   $unformatted_value_personas_acargo = $this->personas_acargo;
   $unformatted_value_num_hijos = $this->num_hijos;
   $unformatted_value_fexpcarnet = $this->fexpcarnet;
   $unformatted_value_fvencecarnet = $this->fvencecarnet;

   $pago_auxilio_val_str = "";
   if (!empty($this->pago_auxilio))
   {
       if (is_array($this->pago_auxilio))
       {
           $Tmp_array = $this->pago_auxilio;
       }
       else
       {
           $Tmp_array = explode(";", $this->pago_auxilio);
       }
       $pago_auxilio_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $pago_auxilio_val_str)
          {
             $pago_auxilio_val_str .= ", ";
          }
          $pago_auxilio_val_str .= $Tmp_val_cmp;
       }
   }
   $prima_minimo_val_str = "";
   if (!empty($this->prima_minimo))
   {
       if (is_array($this->prima_minimo))
       {
           $Tmp_array = $this->prima_minimo;
       }
       else
       {
           $Tmp_array = explode(";", $this->prima_minimo);
       }
       $prima_minimo_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $prima_minimo_val_str)
          {
             $prima_minimo_val_str .= ", ";
          }
          $prima_minimo_val_str .= $Tmp_val_cmp;
       }
   }
   $aprobar_sol_empleado_val_str = "";
   if (!empty($this->aprobar_sol_empleado))
   {
       if (is_array($this->aprobar_sol_empleado))
       {
           $Tmp_array = $this->aprobar_sol_empleado;
       }
       else
       {
           $Tmp_array = explode(";", $this->aprobar_sol_empleado);
       }
       $aprobar_sol_empleado_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $aprobar_sol_empleado_val_str)
          {
             $aprobar_sol_empleado_val_str .= ", ";
          }
          $aprobar_sol_empleado_val_str .= $Tmp_val_cmp;
       }
   }
   $nm_comando = "SELECT idmunicipios, nombremunicipio FROM municipio WHERE idmunicipios = " . substr($this->Db->qstr($this->lugarnac), 1, -1) . " ORDER BY nombremunicipio";

   $this->pais = $old_value_pais;
   $this->fnacimiento = $old_value_fnacimiento;
   $this->lugarnac = $old_value_lugarnac;
   $this->fecha_ing = $old_value_fecha_ing;
   $this->fechafin = $old_value_fechafin;
   $this->salario = $old_value_salario;
   $this->immediate_boss = $old_value_immediate_boss;
   $this->operador_pila = $old_value_operador_pila;
   $this->fechaeps = $old_value_fechaeps;
   $this->fechaarl = $old_value_fechaarl;
   $this->fechapen = $old_value_fechapen;
   $this->fechafondocesa = $old_value_fechafondocesa;
   $this->fechacaja = $old_value_fechacaja;
   $this->personas_acargo = $old_value_personas_acargo;
   $this->num_hijos = $old_value_num_hijos;
   $this->fexpcarnet = $old_value_fexpcarnet;
   $this->fvencecarnet = $old_value_fvencecarnet;

   if ('' != $this->lugarnac)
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
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_mob']['Lookup_lugarnac'][] = $rs->fields[0];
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
$sAutocompValue = (isset($aLookup[0][$unformatted_value_lugarnac])) ? $aLookup[0][$unformatted_value_lugarnac] : $this->lugarnac;
$lugarnac_look = (isset($aLookup[0][$unformatted_value_lugarnac])) ? $aLookup[0][$unformatted_value_lugarnac] : $this->lugarnac;
?>
<span id="id_read_on_lugarnac" class="sc-ui-readonly-lugarnac css_lugarnac_line" style="<?php echo $sStyleReadLab_lugarnac; ?>"><?php echo $this->form_format_readonly("lugarnac", str_replace("<", "&lt;", $lugarnac_look)); ?></span><span id="id_read_off_lugarnac" class="css_read_off_lugarnac<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_lugarnac; ?>">
 <input class="sc-js-input scFormObjectOdd css_lugarnac_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="display: none;" id="id_sc_field_lugarnac" type=text name="lugarnac" value="<?php echo $this->form_encode_input($lugarnac) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=11"; } ?> style="display: none" alt="{datatype: 'integer', maxLength: 11, thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['lugarnac']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['lugarnac']['symbol_fmt']; ?>, allowNegative: false, onlyNegative: false, negativePos: <?php echo (4 == $this->field_config['lugarnac']['format_neg'] ? "'suffix'" : "'prefix'") ?>, enterTab: true, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" >
<?php
$aRecData['lugarnac'] = $this->lugarnac;
$aLookup = array();
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_mob']['Lookup_lugarnac']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_mob']['Lookup_lugarnac'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_mob']['Lookup_lugarnac']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_mob']['Lookup_lugarnac'] = array(); 
    }

   $old_value_pais = $this->pais;
   $old_value_fnacimiento = $this->fnacimiento;
   $old_value_lugarnac = $this->lugarnac;
   $old_value_fecha_ing = $this->fecha_ing;
   $old_value_fechafin = $this->fechafin;
   $old_value_salario = $this->salario;
   $old_value_immediate_boss = $this->immediate_boss;
   $old_value_operador_pila = $this->operador_pila;
   $old_value_fechaeps = $this->fechaeps;
   $old_value_fechaarl = $this->fechaarl;
   $old_value_fechapen = $this->fechapen;
   $old_value_fechafondocesa = $this->fechafondocesa;
   $old_value_fechacaja = $this->fechacaja;
   $old_value_personas_acargo = $this->personas_acargo;
   $old_value_num_hijos = $this->num_hijos;
   $old_value_fexpcarnet = $this->fexpcarnet;
   $old_value_fvencecarnet = $this->fvencecarnet;
   $this->nm_tira_formatacao();
   $this->nm_converte_datas(false);

   $this->nm_clear_val("lugarnac");

   $unformatted_value_pais = $this->pais;
   $unformatted_value_fnacimiento = $this->fnacimiento;
   $unformatted_value_lugarnac = $this->lugarnac;
   $unformatted_value_fecha_ing = $this->fecha_ing;
   $unformatted_value_fechafin = $this->fechafin;
   $unformatted_value_salario = $this->salario;
   $unformatted_value_immediate_boss = $this->immediate_boss;
   $unformatted_value_operador_pila = $this->operador_pila;
   $unformatted_value_fechaeps = $this->fechaeps;
   $unformatted_value_fechaarl = $this->fechaarl;
   $unformatted_value_fechapen = $this->fechapen;
   $unformatted_value_fechafondocesa = $this->fechafondocesa;
   $unformatted_value_fechacaja = $this->fechacaja;
   $unformatted_value_personas_acargo = $this->personas_acargo;
   $unformatted_value_num_hijos = $this->num_hijos;
   $unformatted_value_fexpcarnet = $this->fexpcarnet;
   $unformatted_value_fvencecarnet = $this->fvencecarnet;

   $pago_auxilio_val_str = "";
   if (!empty($this->pago_auxilio))
   {
       if (is_array($this->pago_auxilio))
       {
           $Tmp_array = $this->pago_auxilio;
       }
       else
       {
           $Tmp_array = explode(";", $this->pago_auxilio);
       }
       $pago_auxilio_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $pago_auxilio_val_str)
          {
             $pago_auxilio_val_str .= ", ";
          }
          $pago_auxilio_val_str .= $Tmp_val_cmp;
       }
   }
   $prima_minimo_val_str = "";
   if (!empty($this->prima_minimo))
   {
       if (is_array($this->prima_minimo))
       {
           $Tmp_array = $this->prima_minimo;
       }
       else
       {
           $Tmp_array = explode(";", $this->prima_minimo);
       }
       $prima_minimo_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $prima_minimo_val_str)
          {
             $prima_minimo_val_str .= ", ";
          }
          $prima_minimo_val_str .= $Tmp_val_cmp;
       }
   }
   $aprobar_sol_empleado_val_str = "";
   if (!empty($this->aprobar_sol_empleado))
   {
       if (is_array($this->aprobar_sol_empleado))
       {
           $Tmp_array = $this->aprobar_sol_empleado;
       }
       else
       {
           $Tmp_array = explode(";", $this->aprobar_sol_empleado);
       }
       $aprobar_sol_empleado_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $aprobar_sol_empleado_val_str)
          {
             $aprobar_sol_empleado_val_str .= ", ";
          }
          $aprobar_sol_empleado_val_str .= $Tmp_val_cmp;
       }
   }
   $nm_comando = "SELECT idmunicipios, nombremunicipio FROM municipio WHERE idmunicipios = " . substr($this->Db->qstr($this->lugarnac), 1, -1) . " ORDER BY nombremunicipio";

   $this->pais = $old_value_pais;
   $this->fnacimiento = $old_value_fnacimiento;
   $this->lugarnac = $old_value_lugarnac;
   $this->fecha_ing = $old_value_fecha_ing;
   $this->fechafin = $old_value_fechafin;
   $this->salario = $old_value_salario;
   $this->immediate_boss = $old_value_immediate_boss;
   $this->operador_pila = $old_value_operador_pila;
   $this->fechaeps = $old_value_fechaeps;
   $this->fechaarl = $old_value_fechaarl;
   $this->fechapen = $old_value_fechapen;
   $this->fechafondocesa = $old_value_fechafondocesa;
   $this->fechacaja = $old_value_fechacaja;
   $this->personas_acargo = $old_value_personas_acargo;
   $this->num_hijos = $old_value_num_hijos;
   $this->fexpcarnet = $old_value_fexpcarnet;
   $this->fvencecarnet = $old_value_fvencecarnet;

   if ('' != $this->lugarnac)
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
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_mob']['Lookup_lugarnac'][] = $rs->fields[0];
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
$sAutocompValue = (isset($aLookup[0][$unformatted_value_lugarnac])) ? $aLookup[0][$unformatted_value_lugarnac] : '';
$lugarnac_look = (isset($aLookup[0][$unformatted_value_lugarnac])) ? $aLookup[0][$unformatted_value_lugarnac] : '';
?>
<select id="id_ac_lugarnac" class="scFormObjectOdd sc-ui-autocomp-lugarnac css_lugarnac_obj sc-js-input"><?php if ('' != $unformatted_value_lugarnac) { ?><option value="<?php echo $unformatted_value_lugarnac ?>" selected><?php echo $sAutocompValue ?></option><?php } ?></select></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_lugarnac_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_lugarnac_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
   if (!isset($this->nm_new_label['estrato']))
   {
       $this->nm_new_label['estrato'] = "Estrato";
   }
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $estrato = $this->estrato;
   $sStyleHidden_estrato = '';
   if (isset($this->nmgp_cmp_hidden['estrato']) && $this->nmgp_cmp_hidden['estrato'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['estrato']);
       $sStyleHidden_estrato = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_estrato = 'display: none;';
   $sStyleReadInp_estrato = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['estrato']) && $this->nmgp_cmp_readonly['estrato'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['estrato']);
       $sStyleReadLab_estrato = '';
       $sStyleReadInp_estrato = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['estrato']) && $this->nmgp_cmp_hidden['estrato'] == 'off') { $sc_hidden_yes++; ?>
<input type=hidden name="estrato" value="<?php echo $this->form_encode_input($this->estrato) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_estrato_line" id="hidden_field_data_estrato" style="<?php echo $sStyleHidden_estrato; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_estrato_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_estrato_label" style=""><span id="id_label_estrato"><?php echo $this->nm_new_label['estrato']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["estrato"]) &&  $this->nmgp_cmp_readonly["estrato"] == "on") { 

$estrato_look = "";
 if ($this->estrato == "1") { $estrato_look .= "1" ;} 
 if ($this->estrato == "2") { $estrato_look .= "2" ;} 
 if ($this->estrato == "3") { $estrato_look .= "3" ;} 
 if ($this->estrato == "4") { $estrato_look .= "4" ;} 
 if ($this->estrato == "5") { $estrato_look .= "5" ;} 
 if (empty($estrato_look)) { $estrato_look = $this->estrato; }
?>
<input type="hidden" name="estrato" value="<?php echo $this->form_encode_input($estrato) . "\">" . $estrato_look . ""; ?>
<?php } else { ?>
<?php

$estrato_look = "";
 if ($this->estrato == "1") { $estrato_look .= "1" ;} 
 if ($this->estrato == "2") { $estrato_look .= "2" ;} 
 if ($this->estrato == "3") { $estrato_look .= "3" ;} 
 if ($this->estrato == "4") { $estrato_look .= "4" ;} 
 if ($this->estrato == "5") { $estrato_look .= "5" ;} 
 if (empty($estrato_look)) { $estrato_look = $this->estrato; }
?>
<span id="id_read_on_estrato" class="css_estrato_line"  style="<?php echo $sStyleReadLab_estrato; ?>"><?php echo $this->form_format_readonly("estrato", $this->form_encode_input($estrato_look)); ?></span><span id="id_read_off_estrato" class="css_read_off_estrato<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap; <?php echo $sStyleReadInp_estrato; ?>">
 <span id="idAjaxSelect_estrato" class="<?php echo $this->classes_100perc_fields['span_select'] ?>"><select class="sc-js-input scFormObjectOdd css_estrato_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_estrato" name="estrato" size="1" alt="{type: 'select', enterTab: true}">
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_mob']['Lookup_estrato'][] = ''; ?>
 <option value=""></option>
 <option  value="1" <?php  if ($this->estrato == "1") { echo " selected" ;} ?>>1</option>
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_mob']['Lookup_estrato'][] = '1'; ?>
 <option  value="2" <?php  if ($this->estrato == "2") { echo " selected" ;} ?>>2</option>
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_mob']['Lookup_estrato'][] = '2'; ?>
 <option  value="3" <?php  if ($this->estrato == "3") { echo " selected" ;} ?>>3</option>
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_mob']['Lookup_estrato'][] = '3'; ?>
 <option  value="4" <?php  if ($this->estrato == "4") { echo " selected" ;} ?>>4</option>
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_mob']['Lookup_estrato'][] = '4'; ?>
 <option  value="5" <?php  if ($this->estrato == "5") { echo " selected" ;} ?>>5</option>
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_mob']['Lookup_estrato'][] = '5'; ?>
 </select></span>
</span><?php  }?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_estrato_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_estrato_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
   if (!isset($this->nm_new_label['tipo_sangre']))
   {
       $this->nm_new_label['tipo_sangre'] = "Tipo Sangre";
   }
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $tipo_sangre = $this->tipo_sangre;
   $sStyleHidden_tipo_sangre = '';
   if (isset($this->nmgp_cmp_hidden['tipo_sangre']) && $this->nmgp_cmp_hidden['tipo_sangre'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['tipo_sangre']);
       $sStyleHidden_tipo_sangre = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_tipo_sangre = 'display: none;';
   $sStyleReadInp_tipo_sangre = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['tipo_sangre']) && $this->nmgp_cmp_readonly['tipo_sangre'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['tipo_sangre']);
       $sStyleReadLab_tipo_sangre = '';
       $sStyleReadInp_tipo_sangre = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['tipo_sangre']) && $this->nmgp_cmp_hidden['tipo_sangre'] == 'off') { $sc_hidden_yes++; ?>
<input type=hidden name="tipo_sangre" value="<?php echo $this->form_encode_input($this->tipo_sangre) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_tipo_sangre_line" id="hidden_field_data_tipo_sangre" style="<?php echo $sStyleHidden_tipo_sangre; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_tipo_sangre_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_tipo_sangre_label" style=""><span id="id_label_tipo_sangre"><?php echo $this->nm_new_label['tipo_sangre']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["tipo_sangre"]) &&  $this->nmgp_cmp_readonly["tipo_sangre"] == "on") { 

$tipo_sangre_look = "";
 if ($this->tipo_sangre == "1") { $tipo_sangre_look .= "A" ;} 
 if ($this->tipo_sangre == "2") { $tipo_sangre_look .= "B" ;} 
 if ($this->tipo_sangre == "3") { $tipo_sangre_look .= "O" ;} 
 if ($this->tipo_sangre == "4") { $tipo_sangre_look .= "AB" ;} 
 if (empty($tipo_sangre_look)) { $tipo_sangre_look = $this->tipo_sangre; }
?>
<input type="hidden" name="tipo_sangre" value="<?php echo $this->form_encode_input($tipo_sangre) . "\">" . $tipo_sangre_look . ""; ?>
<?php } else { ?>
<?php

$tipo_sangre_look = "";
 if ($this->tipo_sangre == "1") { $tipo_sangre_look .= "A" ;} 
 if ($this->tipo_sangre == "2") { $tipo_sangre_look .= "B" ;} 
 if ($this->tipo_sangre == "3") { $tipo_sangre_look .= "O" ;} 
 if ($this->tipo_sangre == "4") { $tipo_sangre_look .= "AB" ;} 
 if (empty($tipo_sangre_look)) { $tipo_sangre_look = $this->tipo_sangre; }
?>
<span id="id_read_on_tipo_sangre" class="css_tipo_sangre_line"  style="<?php echo $sStyleReadLab_tipo_sangre; ?>"><?php echo $this->form_format_readonly("tipo_sangre", $this->form_encode_input($tipo_sangre_look)); ?></span><span id="id_read_off_tipo_sangre" class="css_read_off_tipo_sangre<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap; <?php echo $sStyleReadInp_tipo_sangre; ?>">
 <span id="idAjaxSelect_tipo_sangre" class="<?php echo $this->classes_100perc_fields['span_select'] ?>"><select class="sc-js-input scFormObjectOdd css_tipo_sangre_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_tipo_sangre" name="tipo_sangre" size="1" alt="{type: 'select', enterTab: true}">
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_mob']['Lookup_tipo_sangre'][] = ''; ?>
 <option value=""></option>
 <option  value="1" <?php  if ($this->tipo_sangre == "1") { echo " selected" ;} ?>>A</option>
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_mob']['Lookup_tipo_sangre'][] = '1'; ?>
 <option  value="2" <?php  if ($this->tipo_sangre == "2") { echo " selected" ;} ?>>B</option>
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_mob']['Lookup_tipo_sangre'][] = '2'; ?>
 <option  value="3" <?php  if ($this->tipo_sangre == "3") { echo " selected" ;} ?>>O</option>
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_mob']['Lookup_tipo_sangre'][] = '3'; ?>
 <option  value="4" <?php  if ($this->tipo_sangre == "4") { echo " selected" ;} ?>>AB</option>
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_mob']['Lookup_tipo_sangre'][] = '4'; ?>
 </select></span>
</span><?php  }?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_tipo_sangre_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_tipo_sangre_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
   if (!isset($this->nm_new_label['rh']))
   {
       $this->nm_new_label['rh'] = "RH";
   }
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $rh = $this->rh;
   $sStyleHidden_rh = '';
   if (isset($this->nmgp_cmp_hidden['rh']) && $this->nmgp_cmp_hidden['rh'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['rh']);
       $sStyleHidden_rh = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_rh = 'display: none;';
   $sStyleReadInp_rh = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['rh']) && $this->nmgp_cmp_readonly['rh'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['rh']);
       $sStyleReadLab_rh = '';
       $sStyleReadInp_rh = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['rh']) && $this->nmgp_cmp_hidden['rh'] == 'off') { $sc_hidden_yes++; ?>
<input type=hidden name="rh" value="<?php echo $this->form_encode_input($this->rh) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_rh_line" id="hidden_field_data_rh" style="<?php echo $sStyleHidden_rh; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_rh_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_rh_label" style=""><span id="id_label_rh"><?php echo $this->nm_new_label['rh']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["rh"]) &&  $this->nmgp_cmp_readonly["rh"] == "on") { 

$rh_look = "";
 if ($this->rh == "1") { $rh_look .= "+" ;} 
 if ($this->rh == "2") { $rh_look .= "-" ;} 
 if (empty($rh_look)) { $rh_look = $this->rh; }
?>
<input type="hidden" name="rh" value="<?php echo $this->form_encode_input($rh) . "\">" . $rh_look . ""; ?>
<?php } else { ?>
<?php

$rh_look = "";
 if ($this->rh == "1") { $rh_look .= "+" ;} 
 if ($this->rh == "2") { $rh_look .= "-" ;} 
 if (empty($rh_look)) { $rh_look = $this->rh; }
?>
<span id="id_read_on_rh" class="css_rh_line"  style="<?php echo $sStyleReadLab_rh; ?>"><?php echo $this->form_format_readonly("rh", $this->form_encode_input($rh_look)); ?></span><span id="id_read_off_rh" class="css_read_off_rh<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap; <?php echo $sStyleReadInp_rh; ?>">
 <span id="idAjaxSelect_rh" class="<?php echo $this->classes_100perc_fields['span_select'] ?>"><select class="sc-js-input scFormObjectOdd css_rh_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_rh" name="rh" size="1" alt="{type: 'select', enterTab: true}">
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_mob']['Lookup_rh'][] = ''; ?>
 <option value=""></option>
 <option  value="1" <?php  if ($this->rh == "1") { echo " selected" ;} ?>>+</option>
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_mob']['Lookup_rh'][] = '1'; ?>
 <option  value="2" <?php  if ($this->rh == "2") { echo " selected" ;} ?>>-</option>
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_mob']['Lookup_rh'][] = '2'; ?>
 </select></span>
</span><?php  }?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_rh_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_rh_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['escolaridad']))
    {
        $this->nm_new_label['escolaridad'] = "Escolaridad";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $escolaridad = $this->escolaridad;
   $sStyleHidden_escolaridad = '';
   if (isset($this->nmgp_cmp_hidden['escolaridad']) && $this->nmgp_cmp_hidden['escolaridad'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['escolaridad']);
       $sStyleHidden_escolaridad = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_escolaridad = 'display: none;';
   $sStyleReadInp_escolaridad = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['escolaridad']) && $this->nmgp_cmp_readonly['escolaridad'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['escolaridad']);
       $sStyleReadLab_escolaridad = '';
       $sStyleReadInp_escolaridad = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['escolaridad']) && $this->nmgp_cmp_hidden['escolaridad'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="escolaridad" value="<?php echo $this->form_encode_input($escolaridad) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_escolaridad_line" id="hidden_field_data_escolaridad" style="<?php echo $sStyleHidden_escolaridad; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_escolaridad_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_escolaridad_label" style=""><span id="id_label_escolaridad"><?php echo $this->nm_new_label['escolaridad']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["escolaridad"]) &&  $this->nmgp_cmp_readonly["escolaridad"] == "on") { 
 
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_mob']['Lookup_escolaridad']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_mob']['Lookup_escolaridad'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_mob']['Lookup_escolaridad']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_mob']['Lookup_escolaridad'] = array(); 
}
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_mob']['Lookup_escolaridad']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_mob']['Lookup_escolaridad'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_mob']['Lookup_escolaridad']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_mob']['Lookup_escolaridad'] = array(); 
    }

   $old_value_pais = $this->pais;
   $old_value_fnacimiento = $this->fnacimiento;
   $old_value_lugarnac = $this->lugarnac;
   $old_value_fecha_ing = $this->fecha_ing;
   $old_value_fechafin = $this->fechafin;
   $old_value_salario = $this->salario;
   $old_value_immediate_boss = $this->immediate_boss;
   $old_value_operador_pila = $this->operador_pila;
   $old_value_fechaeps = $this->fechaeps;
   $old_value_fechaarl = $this->fechaarl;
   $old_value_fechapen = $this->fechapen;
   $old_value_fechafondocesa = $this->fechafondocesa;
   $old_value_fechacaja = $this->fechacaja;
   $old_value_personas_acargo = $this->personas_acargo;
   $old_value_num_hijos = $this->num_hijos;
   $old_value_fexpcarnet = $this->fexpcarnet;
   $old_value_fvencecarnet = $this->fvencecarnet;
   $this->nm_tira_formatacao();
   $this->nm_converte_datas(false);


   $unformatted_value_pais = $this->pais;
   $unformatted_value_fnacimiento = $this->fnacimiento;
   $unformatted_value_lugarnac = $this->lugarnac;
   $unformatted_value_fecha_ing = $this->fecha_ing;
   $unformatted_value_fechafin = $this->fechafin;
   $unformatted_value_salario = $this->salario;
   $unformatted_value_immediate_boss = $this->immediate_boss;
   $unformatted_value_operador_pila = $this->operador_pila;
   $unformatted_value_fechaeps = $this->fechaeps;
   $unformatted_value_fechaarl = $this->fechaarl;
   $unformatted_value_fechapen = $this->fechapen;
   $unformatted_value_fechafondocesa = $this->fechafondocesa;
   $unformatted_value_fechacaja = $this->fechacaja;
   $unformatted_value_personas_acargo = $this->personas_acargo;
   $unformatted_value_num_hijos = $this->num_hijos;
   $unformatted_value_fexpcarnet = $this->fexpcarnet;
   $unformatted_value_fvencecarnet = $this->fvencecarnet;

   $pago_auxilio_val_str = "";
   if (!empty($this->pago_auxilio))
   {
       if (is_array($this->pago_auxilio))
       {
           $Tmp_array = $this->pago_auxilio;
       }
       else
       {
           $Tmp_array = explode(";", $this->pago_auxilio);
       }
       $pago_auxilio_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $pago_auxilio_val_str)
          {
             $pago_auxilio_val_str .= ", ";
          }
          $pago_auxilio_val_str .= $Tmp_val_cmp;
       }
   }
   $prima_minimo_val_str = "";
   if (!empty($this->prima_minimo))
   {
       if (is_array($this->prima_minimo))
       {
           $Tmp_array = $this->prima_minimo;
       }
       else
       {
           $Tmp_array = explode(";", $this->prima_minimo);
       }
       $prima_minimo_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $prima_minimo_val_str)
          {
             $prima_minimo_val_str .= ", ";
          }
          $prima_minimo_val_str .= $Tmp_val_cmp;
       }
   }
   $aprobar_sol_empleado_val_str = "";
   if (!empty($this->aprobar_sol_empleado))
   {
       if (is_array($this->aprobar_sol_empleado))
       {
           $Tmp_array = $this->aprobar_sol_empleado;
       }
       else
       {
           $Tmp_array = explode(";", $this->aprobar_sol_empleado);
       }
       $aprobar_sol_empleado_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $aprobar_sol_empleado_val_str)
          {
             $aprobar_sol_empleado_val_str .= ", ";
          }
          $aprobar_sol_empleado_val_str .= $Tmp_val_cmp;
       }
   }
   $nm_comando = "SELECT id_escolaridad, descripcion  FROM escolaridad  ORDER BY id_escolaridad";

   $this->pais = $old_value_pais;
   $this->fnacimiento = $old_value_fnacimiento;
   $this->lugarnac = $old_value_lugarnac;
   $this->fecha_ing = $old_value_fecha_ing;
   $this->fechafin = $old_value_fechafin;
   $this->salario = $old_value_salario;
   $this->immediate_boss = $old_value_immediate_boss;
   $this->operador_pila = $old_value_operador_pila;
   $this->fechaeps = $old_value_fechaeps;
   $this->fechaarl = $old_value_fechaarl;
   $this->fechapen = $old_value_fechapen;
   $this->fechafondocesa = $old_value_fechafondocesa;
   $this->fechacaja = $old_value_fechacaja;
   $this->personas_acargo = $old_value_personas_acargo;
   $this->num_hijos = $old_value_num_hijos;
   $this->fexpcarnet = $old_value_fexpcarnet;
   $this->fvencecarnet = $old_value_fvencecarnet;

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
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_mob']['Lookup_escolaridad'][] = $rs->fields[0];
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
   $escolaridad_look = ""; 
   $todox = str_replace("?#?@?#?", "?#?@ ?#?", trim($nmgp_def_dados)) ; 
   $todo  = explode("?@?", $todox) ; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->escolaridad_1))
          {
              foreach ($this->escolaridad_1 as $tmp_escolaridad)
              {
                  if (trim($tmp_escolaridad) === trim($cadaselect[1])) { $escolaridad_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->escolaridad) === trim($cadaselect[1])) { $escolaridad_look .= $cadaselect[0]; } 
          $x++; 
   }

?>
<input type="hidden" name="escolaridad" value="<?php echo $this->form_encode_input($escolaridad) . "\">" . $escolaridad_look . ""; ?>
<?php } else { ?>
<?php
   $todo = $this->Form_lookup_escolaridad();
   $x = 0 ; 
   $escolaridad_look = ""; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->escolaridad_1))
          {
              foreach ($this->escolaridad_1 as $tmp_escolaridad)
              {
                  if (trim($tmp_escolaridad) === trim($cadaselect[1])) { $escolaridad_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->escolaridad) === trim($cadaselect[1])) { $escolaridad_look .= $cadaselect[0]; } 
          $x++; 
   }
   $x = 0; 
   echo "<span id=\"id_read_on_escolaridad\" class=\"css_escolaridad_line\" style=\"" .  $sStyleReadLab_escolaridad . "\">" . $this->form_format_readonly("escolaridad", $this->form_encode_input($escolaridad_look)) . "</span><span id=\"id_read_off_escolaridad\" class=\"css_read_off_escolaridad css_escolaridad_line\" style=\"" . $sStyleReadInp_escolaridad . "\">";
   echo "<div id=\"idAjaxRadio_escolaridad\" class=\"css_escolaridad_line\" style=\"display: inline-block\">\r\n";
   $y = 0 ; 
   echo "<table cellspacing=0 cellpadding=0 border=0>\r\n";
   echo " <tr>\r\n";
   while (!empty($todo[$x])) 
   {
          $cadaradio = explode("?#?", $todo[$x]) ; 
          if ($cadaradio[1] == "@ ") {$cadaradio[1]= trim($cadaradio[1]); } ; 
          if ($y == 4)
          {
              echo " </tr>\r\n";
              echo " <tr>\r\n";
              $y = 0;
          }
          echo "  <td class=\"scFormDataFontOdd css_escolaridad_line\">\r\n";
          echo "      <div class=\"sc radio\">";
          $tempOptionId = "id-opt-escolaridad-" . $x;
          echo "    <input id=\"" . $tempOptionId . "\" type=radio name=\"escolaridad\" value=\"$cadaradio[1]\" class=\"sc-ui-radio-escolaridad sc-ui-radio-escolaridad sc-js-input\"";
          echo " alt=\"{type: 'radio', enterTab: true}\"";
          if (trim($this->escolaridad) === trim($cadaradio[1])) 
          { 
              echo " checked" ; 
          } 
          if (strtoupper($cadaradio[2]) == "S") 
          { 
              if (empty($this->escolaridad)) 
              { 
                  echo " checked" ; 
              } 
          } 
          echo "  onClick=\"" . $sCheckInsert . "\" >" ; 
          echo "<span></span>";
          echo "<label for=\"" . $tempOptionId . "\">" . $cadaradio[0] . "</label>";
          echo "      </div>";
          $x++ ; 
          $y++ ; 
          echo "  </font></td>\r\n";
   } 
   echo " </tr>\r\n";
   echo "</table>";
   echo "</div>\r\n";
   echo "</span>";
?> 
<?php  }?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_escolaridad_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_escolaridad_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['casa_propia']))
    {
        $this->nm_new_label['casa_propia'] = "Casa Propia";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $casa_propia = $this->casa_propia;
   $sStyleHidden_casa_propia = '';
   if (isset($this->nmgp_cmp_hidden['casa_propia']) && $this->nmgp_cmp_hidden['casa_propia'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['casa_propia']);
       $sStyleHidden_casa_propia = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_casa_propia = 'display: none;';
   $sStyleReadInp_casa_propia = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['casa_propia']) && $this->nmgp_cmp_readonly['casa_propia'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['casa_propia']);
       $sStyleReadLab_casa_propia = '';
       $sStyleReadInp_casa_propia = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['casa_propia']) && $this->nmgp_cmp_hidden['casa_propia'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="casa_propia" value="<?php echo $this->form_encode_input($casa_propia) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_casa_propia_line" id="hidden_field_data_casa_propia" style="<?php echo $sStyleHidden_casa_propia; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_casa_propia_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_casa_propia_label" style=""><span id="id_label_casa_propia"><?php echo $this->nm_new_label['casa_propia']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["casa_propia"]) &&  $this->nmgp_cmp_readonly["casa_propia"] == "on") { 

 if ("1" == $this->casa_propia) { $casa_propia_look = "SI";} 
 if ("2" == $this->casa_propia) { $casa_propia_look = "NO";} 
?>
<input type="hidden" name="casa_propia" value="<?php echo $this->form_encode_input($casa_propia) . "\">" . $casa_propia_look . ""; ?>
<?php } else { ?>

<?php

 if ("1" == $this->casa_propia) { $casa_propia_look = "SI";} 
 if ("2" == $this->casa_propia) { $casa_propia_look = "NO";} 
?>
<span id="id_read_on_casa_propia"  class="css_casa_propia_line" style="<?php echo $sStyleReadLab_casa_propia; ?>"><?php echo $this->form_format_readonly("casa_propia", $this->form_encode_input($casa_propia_look)); ?></span><span id="id_read_off_casa_propia" class="css_read_off_casa_propia css_casa_propia_line" style="<?php echo $sStyleReadInp_casa_propia; ?>"><div id="idAjaxRadio_casa_propia" style="display: inline-block"  class="css_casa_propia_line">
<TABLE cellspacing=0 cellpadding=0 border=0><TR>
  <TD class="scFormDataFontOdd css_casa_propia_line"> <div class="sc radio">
<?php $tempOptionId = "id-opt-casa_propia" . $sc_seq_vert . "-1"; ?>
    <input id="<?php echo $tempOptionId ?>"  class="sc-ui-radio-casa_propia sc-ui-radio-casa_propia sc-js-input" type=radio name="casa_propia" value="1"
 alt="{type: 'radio', enterTab: true}"<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_mob']['Lookup_casa_propia'][] = '1'; ?>
<?php  if ("1" == $this->casa_propia)  { echo " checked" ;} ?>  onClick="" ><span></span>
<label for="<?php echo $tempOptionId ?>">SI</label> </div>
</TD>
  <TD class="scFormDataFontOdd css_casa_propia_line"> <div class="sc radio">
<?php $tempOptionId = "id-opt-casa_propia" . $sc_seq_vert . "-2"; ?>
    <input id="<?php echo $tempOptionId ?>"  class="sc-ui-radio-casa_propia sc-ui-radio-casa_propia sc-js-input" type=radio name="casa_propia" value="2"
 alt="{type: 'radio', enterTab: true}"<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_mob']['Lookup_casa_propia'][] = '2'; ?>
<?php  if ("2" == $this->casa_propia)  { echo " checked" ;} ?>  onClick="" ><span></span>
<label for="<?php echo $tempOptionId ?>">NO</label> </div>
</TD>
</TR></TABLE>
</div>
</span><?php  }?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_casa_propia_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_casa_propia_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['profesion']))
    {
        $this->nm_new_label['profesion'] = "Profesion";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $profesion = $this->profesion;
   $sStyleHidden_profesion = '';
   if (isset($this->nmgp_cmp_hidden['profesion']) && $this->nmgp_cmp_hidden['profesion'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['profesion']);
       $sStyleHidden_profesion = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_profesion = 'display: none;';
   $sStyleReadInp_profesion = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['profesion']) && $this->nmgp_cmp_readonly['profesion'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['profesion']);
       $sStyleReadLab_profesion = '';
       $sStyleReadInp_profesion = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['profesion']) && $this->nmgp_cmp_hidden['profesion'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="profesion" value="<?php echo $this->form_encode_input($profesion) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_profesion_line" id="hidden_field_data_profesion" style="<?php echo $sStyleHidden_profesion; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_profesion_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_profesion_label" style=""><span id="id_label_profesion"><?php echo $this->nm_new_label['profesion']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["profesion"]) &&  $this->nmgp_cmp_readonly["profesion"] == "on") { 

 ?>
<input type="hidden" name="profesion" value="<?php echo $this->form_encode_input($profesion) . "\">" . $profesion . ""; ?>
<?php } else { ?>
<span id="id_read_on_profesion" class="sc-ui-readonly-profesion css_profesion_line" style="<?php echo $sStyleReadLab_profesion; ?>"><?php echo $this->form_format_readonly("profesion", $this->form_encode_input($this->profesion)); ?></span><span id="id_read_off_profesion" class="css_read_off_profesion<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_profesion; ?>">
 <input class="sc-js-input scFormObjectOdd css_profesion_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_profesion" type=text name="profesion" value="<?php echo $this->form_encode_input($profesion) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=34"; } ?> maxlength=200 alt="{datatype: 'text', maxLength: 200, allowedChars: '<?php echo $this->allowedCharsCharset("") ?>', lettersCase: '', enterTab: true, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_profesion_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_profesion_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 






   </tr>
</TABLE></div><!-- bloco_f -->
   </td></tr></table>
   </div>
