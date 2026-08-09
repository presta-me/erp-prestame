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
 <TITLE><?php if ('novo' == $this->nmgp_opcao) { echo strip_tags("" . $this->Ini->Nm_lang['lang_othr_frmi_titl'] . " - PROVEEDORES"); } else { echo strip_tags("" . $this->Ini->Nm_lang['lang_othr_frmu_titl'] . " - PROVEEDORES"); } ?></TITLE>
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
.css_read_off_fecha button {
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
 if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_suppliers']['embutida_pdf']))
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
 <link rel="stylesheet" type="text/css" href="<?php echo $this->Ini->path_link ?>form_suppliers/form_suppliers_<?php echo strtolower($_SESSION['scriptcase']['reg_conf']['css_dir']) ?>.css" />

<script>
var scFocusFirstErrorField = false;
var scFocusFirstErrorName  = "<?php echo $this->scFormFocusErrorName; ?>";
</script>

<?php
include_once("form_suppliers_sajax_js.php");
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
     if (F_name == "primer_nombre")
     {
        $('input[name="primer_nombre"]').prop("disabled", F_opc);
        if (F_opc == "disabled" || F_opc == true) {
            $('input[name="primer_nombre"]').addClass("scFormInputDisabled");
        }
        else {
            $('input[name="primer_nombre"]').removeClass("scFormInputDisabled");
        }
     }
     if (F_name == "segundo_nombre")
     {
        $('input[name="segundo_nombre"]').prop("disabled", F_opc);
        if (F_opc == "disabled" || F_opc == true) {
            $('input[name="segundo_nombre"]').addClass("scFormInputDisabled");
        }
        else {
            $('input[name="segundo_nombre"]').removeClass("scFormInputDisabled");
        }
     }
     if (F_name == "primer_apellido")
     {
        $('input[name="primer_apellido"]').prop("disabled", F_opc);
        if (F_opc == "disabled" || F_opc == true) {
            $('input[name="primer_apellido"]').addClass("scFormInputDisabled");
        }
        else {
            $('input[name="primer_apellido"]').removeClass("scFormInputDisabled");
        }
     }
     if (F_name == "segundo_apellido")
     {
        $('input[name="segundo_apellido"]').prop("disabled", F_opc);
        if (F_opc == "disabled" || F_opc == true) {
            $('input[name="segundo_apellido"]').addClass("scFormInputDisabled");
        }
        else {
            $('input[name="segundo_apellido"]').removeClass("scFormInputDisabled");
        }
     }
     if (F_name == "fecha")
     {
        $('input[name="fecha"]').prop("disabled", F_opc);
        if (F_opc == "disabled" || F_opc == true) {
            $('input[name="fecha"]').addClass("scFormInputDisabled");
        }
        else {
            $('input[name="fecha"]').removeClass("scFormInputDisabled");
        }
        $('input[id="calendar_fecha"]').prop("disabled", F_opc);
        if (F_opc) {
            $("#id_sc_field_fecha").datepicker("destroy");
        }
        else {
            scJQCalendarAdd("");
        }
     }
     if (F_name == "identificacion")
     {
        $('input[name="identificacion"]').prop("disabled", F_opc);
        if (F_opc == "disabled" || F_opc == true) {
            $('input[name="identificacion"]').addClass("scFormInputDisabled");
        }
        else {
            $('input[name="identificacion"]').removeClass("scFormInputDisabled");
        }
     }
  }
 } // nm_field_disabled
<?php

include_once('form_suppliers_jquery.php');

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

  $("#hidden_bloco_2,#hidden_bloco_3,#hidden_bloco_5,#hidden_bloco_6,#hidden_bloco_8").each(function() {
   $(this.rows[0]).bind("click", {block: this}, toggleBlock)
                  .mouseover(function() { $(this).css("cursor", "pointer"); })
                  .mouseout(function() { $(this).css("cursor", ""); });
  });

  sc_form_onload();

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
    "hidden_bloco_2": true,
    "hidden_bloco_3": true,
    "hidden_bloco_5": true,
    "hidden_bloco_6": true,
    "hidden_bloco_8": true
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
    if ("hidden_bloco_5" == block_id) {
      scAjaxDetailHeight("form_proveedores_prontopago", $($("#nmsc_iframe_liga_form_proveedores_prontopago")[0].contentWindow.document).innerHeight());
    }
    if ("hidden_bloco_6" == block_id) {
      scAjaxDetailHeight("cuentas_bancarias_proveedor", "300");
    }
    if ("hidden_bloco_8" == block_id) {
      scAjaxDetailHeight("form_otros_cotactos_proveedor", "400");
    }
    if ("hidden_bloco_9" == block_id) {
      scAjaxDetailHeight("form_sucursal_proveedor", "300");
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
    url: "form_suppliers.php",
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
   sc_form_suppliers_pais_onfocus("id_sc_field_" + sId, sRow);
  }).on("select2:close", function(e) {
   var sId = $(this).attr("id").substr(6);
   $("#id_sc_field_" + sId).trigger("blur");
  }).on("select2:select", function(e) {
   var sId = $(this).attr("id").substr(6);
   $("#id_sc_field_" + sId).val(e.params.data.id);
  });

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
    url: "form_suppliers.php",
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
   sc_form_suppliers_departamento_onfocus("id_sc_field_" + sId, sRow);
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
    url: "form_suppliers.php",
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
   sc_form_suppliers_municipio_onfocus("id_sc_field_" + sId, sRow);
  }).on("select2:close", function(e) {
   var sId = $(this).attr("id").substr(6);
   $("#id_sc_field_" + sId).trigger("blur");
  }).on("select2:select", function(e) {
   var sId = $(this).attr("id").substr(6);
   $("#id_sc_field_" + sId).val(e.params.data.id);
  });

  $(".sc-ui-autocomp-actividad_ciiu", elem).on("focus", function() {
   var sId = $(this).attr("id").substr(6);
   scEventControl_data[sId]["autocomp"] = true;
  }).on("blur", function() {
   var sId = $(this).attr("id").substr(6), sRow = "actividad_ciiu" != sId ? sId.substr(14) : "";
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
    url: "form_suppliers.php",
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
      nmgp_parms: "NM_ajax_opcao?#?autocomp_actividad_ciiu",
      script_case_init: document.F2.script_case_init.value
     }
     return query;
    }
   }
  }).on("change", function(e) {
   var sId = $(this).attr("id").substr(6);
   $("#id_sc_field_" + sId).trigger("change");
  }).on("select2:open", function(e) {
   var sId = $(this).attr("id").substr(6), sRow = "actividad_ciiu" != sId ? sId.substr(14) : "";
   sc_form_suppliers_actividad_ciiu_onfocus("id_sc_field_" + sId, sRow);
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
$str_iframe_body = ('F' == $_SESSION['sc_session'][$this->Ini->sc_page]['form_suppliers']['run_iframe'] || 'R' == $_SESSION['sc_session'][$this->Ini->sc_page]['form_suppliers']['run_iframe']) ? 'margin: 2px;' : '';
 if (isset($_SESSION['nm_aba_bg_color']))
 {
     $this->Ini->cor_bg_grid = $_SESSION['nm_aba_bg_color'];
     $this->Ini->img_fun_pag = $_SESSION['nm_aba_bg_img'];
 }
if ($GLOBALS["erro_incl"] == 1)
{
    $this->nmgp_opcao = "novo";
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_suppliers']['opc_ant'] = "novo";
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_suppliers']['recarga'] = "novo";
}
if (empty($_SESSION['sc_session'][$this->Ini->sc_page]['form_suppliers']['recarga']))
{
    $opcao_botoes = $this->nmgp_opcao;
}
else
{
    $opcao_botoes = $_SESSION['sc_session'][$this->Ini->sc_page]['form_suppliers']['recarga'];
}
    $remove_margin = isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_suppliers']['dashboard_info']['remove_margin']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_suppliers']['dashboard_info']['remove_margin'] ? 'margin: 0; ' : '';
    $remove_border = '';
    $vertical_center = '';
?>
<body class="scFormPage" style="<?php echo $remove_margin . $str_iframe_body . $vertical_center; ?>">
<?php

if (!isset($this->NM_ajax_info['param']['buffer_output']) || !$this->NM_ajax_info['param']['buffer_output'])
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
 include_once("form_suppliers_js0.php");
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
<form  name="F1" method="post" 
               action="./" 
               onsubmit="return false;" 
               target="_self">
<input type="hidden" name="nmgp_url_saida" value="">
<?php
if ('novo' == $this->nmgp_opcao || 'incluir' == $this->nmgp_opcao)
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_suppliers']['insert_validation'] = md5(time() . rand(1, 99999));
?>
<input type="hidden" name="nmgp_ins_valid" value="<?php echo $_SESSION['sc_session'][$this->Ini->sc_page]['form_suppliers']['insert_validation']; ?>">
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
<input type="hidden" name="_sc_force_mobile" id="sc-id-mobile-control" value="" />
<?php
$_SESSION['scriptcase']['error_span_title']['form_suppliers'] = $this->Ini->Error_icon_span;
$_SESSION['scriptcase']['error_icon_title']['form_suppliers'] = '' != $this->Ini->Err_ico_title ? $this->Ini->path_icones . '/' . $this->Ini->Err_ico_title : '';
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
  if (!$this->Embutida_call && (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_suppliers']['mostra_cab']) || $_SESSION['sc_session'][$this->Ini->sc_page]['form_suppliers']['mostra_cab'] != "N") && (!$_SESSION['sc_session'][$this->Ini->sc_page]['form_suppliers']['dashboard_info']['under_dashboard'] || !$_SESSION['sc_session'][$this->Ini->sc_page]['form_suppliers']['dashboard_info']['compact_mode'] || $_SESSION['sc_session'][$this->Ini->sc_page]['form_suppliers']['dashboard_info']['maximized']))
  {
?>
<tr><td>
<TABLE width="100%" style="padding: 0px; border-spacing: 0px; border-width: 0px;" cellpadding="0" cellspacing="0">
<TR align="center">
 <TD colspan="3">
     <table  style="padding: 0px; border-spacing: 0px; border-width: 0px;" width="100%" cellpadding="0" cellspacing="0">
       <tr valign="middle">
         <td align="left" ><span class="scFormHeaderFont"> <?php if ($this->nmgp_opcao == "novo") { echo "" . $this->Ini->Nm_lang['lang_othr_frmi_titl'] . " - PROVEEDORES"; } else { echo "" . $this->Ini->Nm_lang['lang_othr_frmu_titl'] . " - PROVEEDORES"; } ?> </span></td>
         <td style="font-size: 5px">&nbsp; &nbsp; </td>
         <td align="center" ><span class="scFormHeaderFont">  </span></td>
         <td style="font-size: 5px">&nbsp; &nbsp; </td>
         <td align="right" ><span class="scFormHeaderFont"> <span id="head_mark_razon_social_0"><?php echo $this->razon_social ?></span> &nbsp;&nbsp;</span></td>
         <td width="3px" class="scFormHeader"></td>
       </tr>
     </table>
 </TD>
</TR>
<TR align="center" >
  <TD height="5px" class="scFormHeader"></TD>
  <TD height="1px" class="scFormHeader"></TD>
  <TD height="1px" class="scFormHeader"></TD>
</TR>
</TABLE></td></tr>
<?php
  }
?>
<tr><td>
<?php
if (($this->Embutida_form || !$this->Embutida_call || $this->Grid_editavel || $this->Embutida_multi || ($this->Embutida_call && 'on' == $_SESSION['sc_session'][$this->Ini->sc_page]['form_suppliers']['embutida_liga_form_btn_nav'])) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_suppliers']['run_iframe'] != "F" && $_SESSION['sc_session'][$this->Ini->sc_page]['form_suppliers']['run_iframe'] != "R")
{
?>
    <table style="border-collapse: collapse; border-width: 0px; width: 100%"><tr><td class="scFormToolbar" style="padding: 0px; spacing: 0px">
    <table style="border-collapse: collapse; border-width: 0px; width: 100%">
    <tr> 
     <td nowrap align="left" valign="middle" width="33%" class="scFormToolbarPadding"> 
<?php
}
if (($this->Embutida_form || !$this->Embutida_call || $this->Grid_editavel || $this->Embutida_multi || ($this->Embutida_call && 'on' == $_SESSION['sc_session'][$this->Ini->sc_page]['form_suppliers']['embutida_liga_form_btn_nav'])) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_suppliers']['run_iframe'] != "F" && $_SESSION['sc_session'][$this->Ini->sc_page]['form_suppliers']['run_iframe'] != "R")
{
    $NM_btn = false;
    if ($opcao_botoes != "novo") {
        $sCondStyle = ($this->nmgp_botoes['delete'] == "on") ? '' : 'display: none;';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "bexcluir", "scBtnFn_sys_format_exc()", "scBtnFn_sys_format_exc()", "sc_b_del_t", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "__NM_HINT__ (Ctrl + Delete)", "sc-unique-btn-1", "", "");?>
 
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
       <?php echo nmButtonOutput($this->arr_buttons, "bnovo", "scBtnFn_sys_format_inc()", "scBtnFn_sys_format_inc()", "sc_b_new_t", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "__NM_HINT__ (Ctrl + Enter)", "sc-unique-btn-2", "", "");?>
 
<?php
        $NM_btn = true;
    }
    if (($opcao_botoes == "novo") && (!$this->Embutida_call || $this->sc_evento == "novo" || $this->sc_evento == "insert" || $this->sc_evento == "incluir")) {
        $sCondStyle = ($this->nmgp_botoes['insert'] == "on") ? '' : 'display: none;';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "bincluir", "scBtnFn_sys_format_inc()", "scBtnFn_sys_format_inc()", "sc_b_ins_t", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "__NM_HINT__ (Ctrl + Enter)", "sc-unique-btn-3", "", "");?>
 
<?php
        $NM_btn = true;
    }
    if (($opcao_botoes == "novo") && (!$this->Embutida_call || $this->sc_evento == "novo" || $this->sc_evento == "insert" || $this->sc_evento == "incluir")) {
        $sCondStyle = ($this->nmgp_botoes['insert'] == "on" && $this->nmgp_botoes['cancel'] == "on") && ($this->nm_flag_saida_novo != "S" || $this->nmgp_botoes['exit'] != "on") ? '' : 'display: none;';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "bcancelar", "scBtnFn_sys_format_cnl()", "scBtnFn_sys_format_cnl()", "sc_b_sai_t", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "__NM_HINT__ (Escape)", "sc-unique-btn-4", "", "");?>
 
<?php
        $NM_btn = true;
    }
    if ($opcao_botoes != "novo") {
        $sCondStyle = ($this->nmgp_botoes['update'] == "on") ? '' : 'display: none;';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "balterar", "scBtnFn_sys_format_alt()", "scBtnFn_sys_format_alt()", "sc_b_upd_t", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "__NM_HINT__ (Ctrl + S)", "sc-unique-btn-5", "", "");?>
 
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
       <?php echo nmButtonOutput($this->arr_buttons, "binicio", "scBtnFn_sys_format_ini()", "scBtnFn_sys_format_ini()", "sc_b_ini_t", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "__NM_HINT__ (Ctrl + Shift + &#8592;)", "sc-unique-btn-6", "", "");?>
 
<?php
        $NM_btn = true;
    }
    if ($opcao_botoes != "novo") {
        $sCondStyle = ($this->nmgp_botoes['back'] == "on") ? '' : 'display: none;';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "bretorna", "scBtnFn_sys_format_ret()", "scBtnFn_sys_format_ret()", "sc_b_ret_t", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "__NM_HINT__ (Ctrl + &#8592;)", "sc-unique-btn-7", "", "");?>
 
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
       <?php echo nmButtonOutput($this->arr_buttons, "bavanca", "scBtnFn_sys_format_ava()", "scBtnFn_sys_format_ava()", "sc_b_avc_t", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "__NM_HINT__ (Ctrl + &#8594;)", "sc-unique-btn-8", "", "");?>
 
<?php
        $NM_btn = true;
    }
    if ($opcao_botoes != "novo") {
        $sCondStyle = ($this->nmgp_botoes['last'] == "on") ? '' : 'display: none;';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "bfinal", "scBtnFn_sys_format_fim()", "scBtnFn_sys_format_fim()", "sc_b_fim_t", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "__NM_HINT__ (Ctrl + Shift + &#8594;)", "sc-unique-btn-9", "", "");?>
 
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
    if (($opcao_botoes == "novo") && (isset($_SESSION['scriptcase']['nm_sc_retorno']) && !empty($_SESSION['scriptcase']['nm_sc_retorno']) && ($nm_apl_dependente != 1 || $this->nm_Start_new) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_suppliers']['run_iframe'] != "F" && $_SESSION['sc_session'][$this->Ini->sc_page]['form_suppliers']['run_iframe'] != "R") && (!$this->Embutida_call) && ((!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_suppliers']['dashboard_info']['under_dashboard']) || !$_SESSION['sc_session'][$this->Ini->sc_page]['form_suppliers']['dashboard_info']['under_dashboard']))) {
        $sCondStyle = (($this->nm_flag_saida_novo == "S" || ($this->nm_Start_new && !$this->aba_iframe)) && $this->nmgp_botoes['exit'] == "on") ? '' : 'display: none;';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "bvoltar", "scBtnFn_sys_format_sai()", "scBtnFn_sys_format_sai()", "sc_b_sai_t", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "", "sc-unique-btn-10", "", "");?>
 
<?php
        $NM_btn = true;
    }
    if (($opcao_botoes == "novo") && (!isset($_SESSION['scriptcase']['nm_sc_retorno']) || empty($_SESSION['scriptcase']['nm_sc_retorno']) || $nm_apl_dependente == 1 || $_SESSION['sc_session'][$this->Ini->sc_page]['form_suppliers']['run_iframe'] == "F" || $_SESSION['sc_session'][$this->Ini->sc_page]['form_suppliers']['run_iframe'] == "R") && (!$this->Embutida_call) && ((!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_suppliers']['dashboard_info']['under_dashboard']) || !$_SESSION['sc_session'][$this->Ini->sc_page]['form_suppliers']['dashboard_info']['under_dashboard']))) {
        $sCondStyle = ($this->nm_flag_saida_novo == "S" && $this->nmgp_botoes['exit'] == "on") ? '' : 'display: none;';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "bvoltar", "scBtnFn_sys_format_sai()", "scBtnFn_sys_format_sai()", "sc_b_sai_t", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "", "sc-unique-btn-11", "", "");?>
 
<?php
        $NM_btn = true;
    }
    if (($opcao_botoes != "novo") && (!$this->Embutida_call) && ((!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_suppliers']['dashboard_info']['under_dashboard']) || !$_SESSION['sc_session'][$this->Ini->sc_page]['form_suppliers']['dashboard_info']['under_dashboard'] || (isset($this->is_calendar_app) && $this->is_calendar_app)))) {
        $sCondStyle = (isset($_SESSION['scriptcase']['nm_sc_retorno']) && !empty($_SESSION['scriptcase']['nm_sc_retorno']) && $nm_apl_dependente != 1 && $_SESSION['sc_session'][$this->Ini->sc_page]['form_suppliers']['run_iframe'] != "F" && $_SESSION['sc_session'][$this->Ini->sc_page]['form_suppliers']['run_iframe'] != "R" && !$this->aba_iframe && $this->nmgp_botoes['exit'] == "on") ? '' : 'display: none;';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "bsair", "scBtnFn_sys_format_sai()", "scBtnFn_sys_format_sai()", "sc_b_sai_t", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "__NM_HINT__ (Alt + Q)", "sc-unique-btn-12", "", "");?>
 
<?php
        $NM_btn = true;
    }
    if (($opcao_botoes != "novo") && (!$this->Embutida_call) && ((!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_suppliers']['dashboard_info']['under_dashboard']) || !$_SESSION['sc_session'][$this->Ini->sc_page]['form_suppliers']['dashboard_info']['under_dashboard'] || (isset($this->is_calendar_app) && $this->is_calendar_app)))) {
        $sCondStyle = (!isset($_SESSION['scriptcase']['nm_sc_retorno']) || empty($_SESSION['scriptcase']['nm_sc_retorno']) || $nm_apl_dependente == 1 || $_SESSION['sc_session'][$this->Ini->sc_page]['form_suppliers']['run_iframe'] == "F" || $_SESSION['sc_session'][$this->Ini->sc_page]['form_suppliers']['run_iframe'] == "R" || $this->aba_iframe || $this->nmgp_botoes['exit'] != "on") && ($_SESSION['sc_session'][$this->Ini->sc_page]['form_suppliers']['run_iframe'] != "R" && $_SESSION['sc_session'][$this->Ini->sc_page]['form_suppliers']['run_iframe'] != "F" && $this->nmgp_botoes['exit'] == "on") && ($nm_apl_dependente == 1 && $this->nmgp_botoes['exit'] == "on") ? '' : 'display: none;';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "bvoltar", "scBtnFn_sys_format_sai()", "scBtnFn_sys_format_sai()", "sc_b_sai_t", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "", "sc-unique-btn-13", "", "");?>
 
<?php
        $NM_btn = true;
    }
    if (($opcao_botoes != "novo") && (!$this->Embutida_call) && ((!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_suppliers']['dashboard_info']['under_dashboard']) || !$_SESSION['sc_session'][$this->Ini->sc_page]['form_suppliers']['dashboard_info']['under_dashboard'] || (isset($this->is_calendar_app) && $this->is_calendar_app)))) {
        $sCondStyle = (!isset($_SESSION['scriptcase']['nm_sc_retorno']) || empty($_SESSION['scriptcase']['nm_sc_retorno']) || $nm_apl_dependente == 1 || $_SESSION['sc_session'][$this->Ini->sc_page]['form_suppliers']['run_iframe'] == "F" || $_SESSION['sc_session'][$this->Ini->sc_page]['form_suppliers']['run_iframe'] == "R" || $this->aba_iframe || $this->nmgp_botoes['exit'] != "on") && ($_SESSION['sc_session'][$this->Ini->sc_page]['form_suppliers']['run_iframe'] != "R" && $_SESSION['sc_session'][$this->Ini->sc_page]['form_suppliers']['run_iframe'] != "F" && $this->nmgp_botoes['exit'] == "on") && ($nm_apl_dependente != 1 || $this->nmgp_botoes['exit'] != "on") && ((!$this->aba_iframe || $this->is_calendar_app) && $this->nmgp_botoes['exit'] == "on") ? '' : 'display: none;';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "bsair", "scBtnFn_sys_format_sai()", "scBtnFn_sys_format_sai()", "sc_b_sai_t", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "__NM_HINT__ (Alt + Q)", "sc-unique-btn-14", "", "");?>
 
<?php
        $NM_btn = true;
    }
}
if (($this->Embutida_form || !$this->Embutida_call || $this->Grid_editavel || $this->Embutida_multi || ($this->Embutida_call && 'on' == $_SESSION['sc_session'][$this->Ini->sc_page]['form_suppliers']['embutida_liga_form_btn_nav'])) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_suppliers']['run_iframe'] != "F" && $_SESSION['sc_session'][$this->Ini->sc_page]['form_suppliers']['run_iframe'] != "R")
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
       if (!empty($_SESSION['sc_session'][$this->Ini->sc_page]['form_suppliers']['where_filter']))
       {
           $_SESSION['sc_session'][$this->Ini->sc_page]['form_suppliers']['empty_filter'] = true;
       }
  }
?>
<script type="text/javascript">
var pag_ativa = "form_suppliers_form0";
</script>
<ul class="scTabLine sc-ui-page-tab-line">
<?php
    $this->tabCssClass = array(
        'form_suppliers_form0' => array(
            'title' => "Datos Generales",
            'class' => empty($nmgp_num_form) || $nmgp_num_form == "form_suppliers_form0" ? "scTabActive" : "scTabInactive",
        ),
        'form_suppliers_form1' => array(
            'title' => "Información Comercial",
            'class' => $nmgp_num_form == "form_suppliers_form1" ? "scTabActive" : "scTabInactive",
        ),
        'form_suppliers_form2' => array(
            'title' => "Contacto Principal",
            'class' => $nmgp_num_form == "form_suppliers_form2" ? "scTabActive" : "scTabInactive",
        ),
        'form_suppliers_form3' => array(
            'title' => "Sucursales / Contacto",
            'class' => $nmgp_num_form == "form_suppliers_form3" ? "scTabActive" : "scTabInactive",
        ),
        'form_suppliers_form4' => array(
            'title' => "Archivos Importantes",
            'class' => $nmgp_num_form == "form_suppliers_form4" ? "scTabActive" : "scTabInactive",
        ),
    );
        if (!empty($this->Ini->nm_hidden_pages)) {
                foreach ($this->Ini->nm_hidden_pages as $pageName => $pageStatus) {
                        if ('Datos Generales' == $pageName && 'off' == $pageStatus) {
                                $this->tabCssClass['form_suppliers_form0']['class'] = 'scTabInactive';
                        }
                        if ('Información Comercial' == $pageName && 'off' == $pageStatus) {
                                $this->tabCssClass['form_suppliers_form1']['class'] = 'scTabInactive';
                        }
                        if ('Contacto Principal' == $pageName && 'off' == $pageStatus) {
                                $this->tabCssClass['form_suppliers_form2']['class'] = 'scTabInactive';
                        }
                        if ('Sucursales / Contacto' == $pageName && 'off' == $pageStatus) {
                                $this->tabCssClass['form_suppliers_form3']['class'] = 'scTabInactive';
                        }
                        if ('Archivos Importantes' == $pageName && 'off' == $pageStatus) {
                                $this->tabCssClass['form_suppliers_form4']['class'] = 'scTabInactive';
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
    $css_celula = $this->tabCssClass["form_suppliers_form0"]['class'];
?>
   <li id="id_form_suppliers_form0" class="<?php echo $css_celula; ?> sc-form-page">
    <a href="javascript: sc_exib_ocult_pag ('form_suppliers_form0')">
     Datos Generales
    </a>
   </li>
<?php
    $css_celula = $this->tabCssClass["form_suppliers_form1"]['class'];
?>
   <li id="id_form_suppliers_form1" class="<?php echo $css_celula; ?> sc-form-page">
    <a href="javascript: sc_exib_ocult_pag ('form_suppliers_form1')">
     Información Comercial
    </a>
   </li>
<?php
    $css_celula = $this->tabCssClass["form_suppliers_form2"]['class'];
?>
   <li id="id_form_suppliers_form2" class="<?php echo $css_celula; ?> sc-form-page">
    <a href="javascript: sc_exib_ocult_pag ('form_suppliers_form2')">
     Contacto Principal
    </a>
   </li>
<?php
    $css_celula = $this->tabCssClass["form_suppliers_form3"]['class'];
?>
   <li id="id_form_suppliers_form3" class="<?php echo $css_celula; ?> sc-form-page">
    <a href="javascript: sc_exib_ocult_pag ('form_suppliers_form3')">
     Sucursales / Contacto
    </a>
   </li>
<?php
    $css_celula = $this->tabCssClass["form_suppliers_form4"]['class'];
?>
   <li id="id_form_suppliers_form4" class="<?php echo $css_celula; ?> sc-form-page">
    <a href="javascript: sc_exib_ocult_pag ('form_suppliers_form4')">
     Archivos Importantes
    </a>
   </li>
</ul>
<div style='clear:both'></div>
</td></tr> 
<tr><td style="padding: 0px">
<div id="form_suppliers_form0" style='display: none; width: 1px; height: 0px; overflow: scroll'>
<?php $sc_hidden_no = 1; $sc_hidden_yes = 0; ?>
   <a name="bloco_0"></a>
   <table width="100%" height="100%" cellpadding="0" cellspacing=0><tr valign="top"><td width="100%" height="">
<div id="div_hidden_bloco_0"><!-- bloco_c -->
<?php
   if (!isset($this->nmgp_cmp_hidden['asesor_ventas']))
   {
       $this->nmgp_cmp_hidden['asesor_ventas'] = 'off';
   }
   if (!isset($this->nmgp_cmp_hidden['usuario']))
   {
       $this->nmgp_cmp_hidden['usuario'] = 'off';
   }
?>
<TABLE align="center" id="hidden_bloco_0" class="scFormTable<?php echo $this->classes_100perc_fields['table'] ?>" width="100%" style="height: 100%;"><?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['fecha']))
    {
        $this->nm_new_label['fecha'] = "Fecha ingreso";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $fecha = $this->fecha;
   $sStyleHidden_fecha = '';
   if (isset($this->nmgp_cmp_hidden['fecha']) && $this->nmgp_cmp_hidden['fecha'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['fecha']);
       $sStyleHidden_fecha = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_fecha = 'display: none;';
   $sStyleReadInp_fecha = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['fecha']) && $this->nmgp_cmp_readonly['fecha'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['fecha']);
       $sStyleReadLab_fecha = '';
       $sStyleReadInp_fecha = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['fecha']) && $this->nmgp_cmp_hidden['fecha'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="fecha" value="<?php echo $this->form_encode_input($fecha) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_fecha_line" id="hidden_field_data_fecha" style="<?php echo $sStyleHidden_fecha; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_fecha_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_fecha_label" style=""><span id="id_label_fecha"><?php echo $this->nm_new_label['fecha']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["fecha"]) &&  $this->nmgp_cmp_readonly["fecha"] == "on") { 

 ?>
<input type="hidden" name="fecha" value="<?php echo $this->form_encode_input($fecha) . "\">" . $fecha . ""; ?>
<?php } else { ?>
<span id="id_read_on_fecha" class="sc-ui-readonly-fecha css_fecha_line" style="<?php echo $sStyleReadLab_fecha; ?>"><?php echo $this->form_format_readonly("fecha", $this->form_encode_input($fecha)); ?></span><span id="id_read_off_fecha" class="css_read_off_fecha<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_fecha; ?>"><?php
$tmp_form_data = $this->field_config['fecha']['date_format'];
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

 <input class="sc-js-input scFormObjectOdd css_fecha_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_fecha" type=text name="fecha" value="<?php echo $this->form_encode_input($fecha) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=10"; } ?> alt="{datatype: 'date', dateSep: '<?php echo $this->field_config['fecha']['date_sep']; ?>', dateFormat: '<?php echo $this->field_config['fecha']['date_format']; ?>', enterTab: true, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span>
</span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_fecha_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_fecha_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>

   <?php
   if (!isset($this->nm_new_label['estado']))
   {
       $this->nm_new_label['estado'] = "¿Proveedor inactivo?";
   }
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $estado = $this->estado;
   $sStyleHidden_estado = '';
   if (isset($this->nmgp_cmp_hidden['estado']) && $this->nmgp_cmp_hidden['estado'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['estado']);
       $sStyleHidden_estado = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_estado = 'display: none;';
   $sStyleReadInp_estado = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['estado']) && $this->nmgp_cmp_readonly['estado'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['estado']);
       $sStyleReadLab_estado = '';
       $sStyleReadInp_estado = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['estado']) && $this->nmgp_cmp_hidden['estado'] == 'off') { $sc_hidden_yes++; ?>
<input type=hidden name="estado" value="<?php echo $this->form_encode_input($this->estado) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>
<?php 
  if ($this->nmgp_opcao != "recarga") 
  {
      $this->estado_1 = explode(";", trim($this->estado));
  } 
  else
  {
      if (empty($this->estado))
      {
          $this->estado_1= array(); 
          $this->estado= "";
      } 
      else
      {
          $this->estado_1= $this->estado; 
          $this->estado= ""; 
          foreach ($this->estado_1 as $cada_estado)
          {
             if (!empty($estado))
             {
                 $this->estado.= ";"; 
             } 
             $this->estado.= $cada_estado; 
          } 
      } 
  } 
?> 

    <TD class="scFormDataOdd css_estado_line" id="hidden_field_data_estado" style="<?php echo $sStyleHidden_estado; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_estado_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_estado_label" style=""><span id="id_label_estado"><?php echo $this->nm_new_label['estado']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["estado"]) &&  $this->nmgp_cmp_readonly["estado"] == "on") { 

$estado_look = "";
 if ($this->estado == "1") { $estado_look .= "SI" ;} 
 if (empty($estado_look)) { $estado_look = $this->estado; }
?>
<input type="hidden" name="estado" value="<?php echo $this->form_encode_input($estado) . "\">" . $estado_look . ""; ?>
<?php } else { ?>

<?php

$estado_look = "";
 if ($this->estado == "1") { $estado_look .= "SI" ;} 
 if (empty($estado_look)) { $estado_look = $this->estado; }
?>
<span id="id_read_on_estado" class="css_estado_line" style="<?php echo $sStyleReadLab_estado; ?>"><?php echo $this->form_format_readonly("estado", $this->form_encode_input($estado_look)); ?></span><span id="id_read_off_estado" class="css_read_off_estado css_estado_line" style="<?php echo $sStyleReadInp_estado; ?>"><?php echo "<div id=\"idAjaxCheckbox_estado\" style=\"display: inline-block\" class=\"css_estado_line\">\r\n"; ?><TABLE cellspacing=0 cellpadding=0 border=0><TR>
  <TD class="scFormDataFontOdd css_estado_line"><?php $tempOptionId = "id-opt-estado" . $sc_seq_vert . "-1"; ?>
 <div class="sc switch">
 <input type=checkbox id="<?php echo $tempOptionId ?>" class="sc-ui-checkbox-estado sc-ui-checkbox-estado sc-js-input" name="estado[]" value="1"
 alt="{type: 'checkbox', enterTab: true}"<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_suppliers']['Lookup_estado'][] = '1'; ?>
<?php  if (in_array("1", $this->estado_1))  { echo " checked" ;} ?> onClick="" ><span></span>
<label for="<?php echo $tempOptionId ?>">SI</label> </div>
</TD>
</TR></TABLE>
<?php echo "</div>\r\n"; ?></span><?php  }?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_estado_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_estado_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>

   <?php
   if (!isset($this->nm_new_label['tiene_eventos_recepcion']))
   {
       $this->nm_new_label['tiene_eventos_recepcion'] = "¿Tiene eventos de recepción?";
   }
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $tiene_eventos_recepcion = $this->tiene_eventos_recepcion;
   $sStyleHidden_tiene_eventos_recepcion = '';
   if (isset($this->nmgp_cmp_hidden['tiene_eventos_recepcion']) && $this->nmgp_cmp_hidden['tiene_eventos_recepcion'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['tiene_eventos_recepcion']);
       $sStyleHidden_tiene_eventos_recepcion = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_tiene_eventos_recepcion = 'display: none;';
   $sStyleReadInp_tiene_eventos_recepcion = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['tiene_eventos_recepcion']) && $this->nmgp_cmp_readonly['tiene_eventos_recepcion'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['tiene_eventos_recepcion']);
       $sStyleReadLab_tiene_eventos_recepcion = '';
       $sStyleReadInp_tiene_eventos_recepcion = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['tiene_eventos_recepcion']) && $this->nmgp_cmp_hidden['tiene_eventos_recepcion'] == 'off') { $sc_hidden_yes++; ?>
<input type=hidden name="tiene_eventos_recepcion" value="<?php echo $this->form_encode_input($this->tiene_eventos_recepcion) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>
<?php 
  if ($this->nmgp_opcao != "recarga") 
  {
      $this->tiene_eventos_recepcion_1 = explode(";", trim($this->tiene_eventos_recepcion));
  } 
  else
  {
      if (empty($this->tiene_eventos_recepcion))
      {
          $this->tiene_eventos_recepcion_1= array(); 
          $this->tiene_eventos_recepcion= "";
      } 
      else
      {
          $this->tiene_eventos_recepcion_1= $this->tiene_eventos_recepcion; 
          $this->tiene_eventos_recepcion= ""; 
          foreach ($this->tiene_eventos_recepcion_1 as $cada_tiene_eventos_recepcion)
          {
             if (!empty($tiene_eventos_recepcion))
             {
                 $this->tiene_eventos_recepcion.= ";"; 
             } 
             $this->tiene_eventos_recepcion.= $cada_tiene_eventos_recepcion; 
          } 
      } 
  } 
?> 

    <TD class="scFormDataOdd css_tiene_eventos_recepcion_line" id="hidden_field_data_tiene_eventos_recepcion" style="<?php echo $sStyleHidden_tiene_eventos_recepcion; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_tiene_eventos_recepcion_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_tiene_eventos_recepcion_label" style=""><span id="id_label_tiene_eventos_recepcion"><?php echo $this->nm_new_label['tiene_eventos_recepcion']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["tiene_eventos_recepcion"]) &&  $this->nmgp_cmp_readonly["tiene_eventos_recepcion"] == "on") { 

$tiene_eventos_recepcion_look = "";
 if ($this->tiene_eventos_recepcion == "1") { $tiene_eventos_recepcion_look .= "SI" ;} 
 if (empty($tiene_eventos_recepcion_look)) { $tiene_eventos_recepcion_look = $this->tiene_eventos_recepcion; }
?>
<input type="hidden" name="tiene_eventos_recepcion" value="<?php echo $this->form_encode_input($tiene_eventos_recepcion) . "\">" . $tiene_eventos_recepcion_look . ""; ?>
<?php } else { ?>

<?php

$tiene_eventos_recepcion_look = "";
 if ($this->tiene_eventos_recepcion == "1") { $tiene_eventos_recepcion_look .= "SI" ;} 
 if (empty($tiene_eventos_recepcion_look)) { $tiene_eventos_recepcion_look = $this->tiene_eventos_recepcion; }
?>
<span id="id_read_on_tiene_eventos_recepcion" class="css_tiene_eventos_recepcion_line" style="<?php echo $sStyleReadLab_tiene_eventos_recepcion; ?>"><?php echo $this->form_format_readonly("tiene_eventos_recepcion", $this->form_encode_input($tiene_eventos_recepcion_look)); ?></span><span id="id_read_off_tiene_eventos_recepcion" class="css_read_off_tiene_eventos_recepcion css_tiene_eventos_recepcion_line" style="<?php echo $sStyleReadInp_tiene_eventos_recepcion; ?>"><?php echo "<div id=\"idAjaxCheckbox_tiene_eventos_recepcion\" style=\"display: inline-block\" class=\"css_tiene_eventos_recepcion_line\">\r\n"; ?><TABLE cellspacing=0 cellpadding=0 border=0><TR>
  <TD class="scFormDataFontOdd css_tiene_eventos_recepcion_line"><?php $tempOptionId = "id-opt-tiene_eventos_recepcion" . $sc_seq_vert . "-1"; ?>
 <div class="sc switch">
 <input type=checkbox id="<?php echo $tempOptionId ?>" class="sc-ui-checkbox-tiene_eventos_recepcion sc-ui-checkbox-tiene_eventos_recepcion sc-js-input" name="tiene_eventos_recepcion[]" value="1"
 alt="{type: 'checkbox', enterTab: true}"<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_suppliers']['Lookup_tiene_eventos_recepcion'][] = '1'; ?>
<?php  if (in_array("1", $this->tiene_eventos_recepcion_1))  { echo " checked" ;} ?><?php  if (empty($this->tiene_eventos_recepcion)) { echo " checked" ;} ?> onClick="" ><span></span>
<label for="<?php echo $tempOptionId ?>">SI</label> </div>
</TD>
</TR></TABLE>
<?php echo "</div>\r\n"; ?></span><?php  }?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_tiene_eventos_recepcion_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_tiene_eventos_recepcion_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>

   <?php
   if (!isset($this->nm_new_label['declarante']))
   {
       $this->nm_new_label['declarante'] = "Declarante";
   }
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $declarante = $this->declarante;
   $sStyleHidden_declarante = '';
   if (isset($this->nmgp_cmp_hidden['declarante']) && $this->nmgp_cmp_hidden['declarante'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['declarante']);
       $sStyleHidden_declarante = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_declarante = 'display: none;';
   $sStyleReadInp_declarante = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['declarante']) && $this->nmgp_cmp_readonly['declarante'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['declarante']);
       $sStyleReadLab_declarante = '';
       $sStyleReadInp_declarante = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['declarante']) && $this->nmgp_cmp_hidden['declarante'] == 'off') { $sc_hidden_yes++; ?>
<input type=hidden name="declarante" value="<?php echo $this->form_encode_input($this->declarante) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>
<?php 
  if ($this->nmgp_opcao != "recarga") 
  {
      $this->declarante_1 = explode(";", trim($this->declarante));
  } 
  else
  {
      if (empty($this->declarante))
      {
          $this->declarante_1= array(); 
          $this->declarante= "";
      } 
      else
      {
          $this->declarante_1= $this->declarante; 
          $this->declarante= ""; 
          foreach ($this->declarante_1 as $cada_declarante)
          {
             if (!empty($declarante))
             {
                 $this->declarante.= ";"; 
             } 
             $this->declarante.= $cada_declarante; 
          } 
      } 
  } 
?> 

    <TD class="scFormDataOdd css_declarante_line" id="hidden_field_data_declarante" style="<?php echo $sStyleHidden_declarante; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_declarante_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_declarante_label" style=""><span id="id_label_declarante"><?php echo $this->nm_new_label['declarante']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["declarante"]) &&  $this->nmgp_cmp_readonly["declarante"] == "on") { 

$declarante_look = "";
 if ($this->declarante == "1") { $declarante_look .= "SI" ;} 
 if (empty($declarante_look)) { $declarante_look = $this->declarante; }
?>
<input type="hidden" name="declarante" value="<?php echo $this->form_encode_input($declarante) . "\">" . $declarante_look . ""; ?>
<?php } else { ?>

<?php

$declarante_look = "";
 if ($this->declarante == "1") { $declarante_look .= "SI" ;} 
 if (empty($declarante_look)) { $declarante_look = $this->declarante; }
?>
<span id="id_read_on_declarante" class="css_declarante_line" style="<?php echo $sStyleReadLab_declarante; ?>"><?php echo $this->form_format_readonly("declarante", $this->form_encode_input($declarante_look)); ?></span><span id="id_read_off_declarante" class="css_read_off_declarante css_declarante_line" style="<?php echo $sStyleReadInp_declarante; ?>"><?php echo "<div id=\"idAjaxCheckbox_declarante\" style=\"display: inline-block\" class=\"css_declarante_line\">\r\n"; ?><TABLE cellspacing=0 cellpadding=0 border=0><TR>
  <TD class="scFormDataFontOdd css_declarante_line"><?php $tempOptionId = "id-opt-declarante" . $sc_seq_vert . "-1"; ?>
 <div class="sc switch">
 <input type=checkbox id="<?php echo $tempOptionId ?>" class="sc-ui-checkbox-declarante sc-ui-checkbox-declarante sc-js-input" name="declarante[]" value="1"
 alt="{type: 'checkbox', enterTab: true}"<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_suppliers']['Lookup_declarante'][] = '1'; ?>
<?php  if (in_array("1", $this->declarante_1))  { echo " checked" ;} ?> onClick="" ><span></span>
<label for="<?php echo $tempOptionId ?>">SI</label> </div>
</TD>
</TR></TABLE>
<?php echo "</div>\r\n"; ?></span><?php  }?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_declarante_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_declarante_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 






<?php $sStyleHidden_fecha_dumb = ('' == $sStyleHidden_fecha) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_fecha_dumb" style="<?php echo $sStyleHidden_fecha_dumb; ?>"></TD>
<?php $sStyleHidden_estado_dumb = ('' == $sStyleHidden_estado) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_estado_dumb" style="<?php echo $sStyleHidden_estado_dumb; ?>"></TD>
<?php $sStyleHidden_tiene_eventos_recepcion_dumb = ('' == $sStyleHidden_tiene_eventos_recepcion) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_tiene_eventos_recepcion_dumb" style="<?php echo $sStyleHidden_tiene_eventos_recepcion_dumb; ?>"></TD>
<?php $sStyleHidden_declarante_dumb = ('' == $sStyleHidden_declarante) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_declarante_dumb" style="<?php echo $sStyleHidden_declarante_dumb; ?>"></TD>
   </tr>
<?php $sc_hidden_no = 1; ?>
</TABLE></div><!-- bloco_f -->
   </td>
   </tr></table>
   <a name="bloco_1"></a>
   <table width="100%" height="100%" cellpadding="0" cellspacing=0><tr valign="top"><td width="100%" height="">
<div id="div_hidden_bloco_1"><!-- bloco_c -->
<TABLE align="center" id="hidden_bloco_1" class="scFormTable<?php echo $this->classes_100perc_fields['table'] ?>" width="100%" style="height: 100%;"><?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
   if (!isset($this->nm_new_label['tipoidentificacion']))
   {
       $this->nm_new_label['tipoidentificacion'] = "Tipo documento";
   }
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $tipoidentificacion = $this->tipoidentificacion;
   $sStyleHidden_tipoidentificacion = '';
   if (isset($this->nmgp_cmp_hidden['tipoidentificacion']) && $this->nmgp_cmp_hidden['tipoidentificacion'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['tipoidentificacion']);
       $sStyleHidden_tipoidentificacion = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_tipoidentificacion = 'display: none;';
   $sStyleReadInp_tipoidentificacion = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['tipoidentificacion']) && $this->nmgp_cmp_readonly['tipoidentificacion'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['tipoidentificacion']);
       $sStyleReadLab_tipoidentificacion = '';
       $sStyleReadInp_tipoidentificacion = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['tipoidentificacion']) && $this->nmgp_cmp_hidden['tipoidentificacion'] == 'off') { $sc_hidden_yes++; ?>
<input type=hidden name="tipoidentificacion" value="<?php echo $this->form_encode_input($this->tipoidentificacion) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_tipoidentificacion_line" id="hidden_field_data_tipoidentificacion" style="<?php echo $sStyleHidden_tipoidentificacion; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_tipoidentificacion_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_tipoidentificacion_label" style=""><span id="id_label_tipoidentificacion"><?php echo $this->nm_new_label['tipoidentificacion']; ?></span><?php if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_suppliers']['php_cmp_required']['tipoidentificacion']) || $_SESSION['sc_session'][$this->Ini->sc_page]['form_suppliers']['php_cmp_required']['tipoidentificacion'] == "on") { ?> <span class="scFormRequiredOdd">*</span> <?php }?></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["tipoidentificacion"]) &&  $this->nmgp_cmp_readonly["tipoidentificacion"] == "on") { 
 
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_suppliers']['Lookup_tipoidentificacion']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_suppliers']['Lookup_tipoidentificacion'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_suppliers']['Lookup_tipoidentificacion']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_suppliers']['Lookup_tipoidentificacion'] = array(); 
}
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_suppliers']['Lookup_tipoidentificacion']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_suppliers']['Lookup_tipoidentificacion'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_suppliers']['Lookup_tipoidentificacion']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_suppliers']['Lookup_tipoidentificacion'] = array(); 
    }

   $old_value_fecha = $this->fecha;
   $old_value_pais = $this->pais;
   $old_value_departamento = $this->departamento;
   $old_value_municipio = $this->municipio;
   $old_value_actividad_ciiu = $this->actividad_ciiu;
   $old_value_porce_ventas = $this->porce_ventas;
   $old_value_tiempoentrega = $this->tiempoentrega;
   $old_value_cupo_credito = $this->cupo_credito;
   $old_value_termino_pago = $this->termino_pago;
   $old_value_dsctopronto = $this->dsctopronto;
   $old_value_tiempocompra = $this->tiempocompra;
   $old_value_proveedores_aiu = $this->proveedores_aiu;
   $old_value_calificacion = $this->calificacion;
   $old_value_asesor_ventas = $this->asesor_ventas;
   $this->nm_tira_formatacao();
   $this->nm_converte_datas(false);


   $unformatted_value_fecha = $this->fecha;
   $unformatted_value_pais = $this->pais;
   $unformatted_value_departamento = $this->departamento;
   $unformatted_value_municipio = $this->municipio;
   $unformatted_value_actividad_ciiu = $this->actividad_ciiu;
   $unformatted_value_porce_ventas = $this->porce_ventas;
   $unformatted_value_tiempoentrega = $this->tiempoentrega;
   $unformatted_value_cupo_credito = $this->cupo_credito;
   $unformatted_value_termino_pago = $this->termino_pago;
   $unformatted_value_dsctopronto = $this->dsctopronto;
   $unformatted_value_tiempocompra = $this->tiempocompra;
   $unformatted_value_proveedores_aiu = $this->proveedores_aiu;
   $unformatted_value_calificacion = $this->calificacion;
   $unformatted_value_asesor_ventas = $this->asesor_ventas;

   $estado_val_str = "";
   if (!empty($this->estado))
   {
       if (is_array($this->estado))
       {
           $Tmp_array = $this->estado;
       }
       else
       {
           $Tmp_array = explode(";", $this->estado);
       }
       $estado_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $estado_val_str)
          {
             $estado_val_str .= ", ";
          }
          $estado_val_str .= $Tmp_val_cmp;
       }
   }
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
   $actualiza_lista_val_str = "";
   if (!empty($this->actualiza_lista))
   {
       if (is_array($this->actualiza_lista))
       {
           $Tmp_array = $this->actualiza_lista;
       }
       else
       {
           $Tmp_array = explode(";", $this->actualiza_lista);
       }
       $actualiza_lista_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $actualiza_lista_val_str)
          {
             $actualiza_lista_val_str .= ", ";
          }
          $actualiza_lista_val_str .= $Tmp_val_cmp;
       }
   }
   $back_order_val_str = "";
   if (!empty($this->back_order))
   {
       if (is_array($this->back_order))
       {
           $Tmp_array = $this->back_order;
       }
       else
       {
           $Tmp_array = explode(";", $this->back_order);
       }
       $back_order_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $back_order_val_str)
          {
             $back_order_val_str .= ", ";
          }
          $back_order_val_str .= $Tmp_val_cmp;
       }
   }
   $tiene_eventos_recepcion_val_str = "";
   if (!empty($this->tiene_eventos_recepcion))
   {
       if (is_array($this->tiene_eventos_recepcion))
       {
           $Tmp_array = $this->tiene_eventos_recepcion;
       }
       else
       {
           $Tmp_array = explode(";", $this->tiene_eventos_recepcion);
       }
       $tiene_eventos_recepcion_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $tiene_eventos_recepcion_val_str)
          {
             $tiene_eventos_recepcion_val_str .= ", ";
          }
          $tiene_eventos_recepcion_val_str .= $Tmp_val_cmp;
       }
   }
   $declarante_val_str = "";
   if (!empty($this->declarante))
   {
       if (is_array($this->declarante))
       {
           $Tmp_array = $this->declarante;
       }
       else
       {
           $Tmp_array = explode(";", $this->declarante);
       }
       $declarante_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $declarante_val_str)
          {
             $declarante_val_str .= ", ";
          }
          $declarante_val_str .= $Tmp_val_cmp;
       }
   }
   $nm_comando = "SELECT idtipo_identifica, nombre  FROM tipo_identifica  ORDER BY nombre";

   $this->fecha = $old_value_fecha;
   $this->pais = $old_value_pais;
   $this->departamento = $old_value_departamento;
   $this->municipio = $old_value_municipio;
   $this->actividad_ciiu = $old_value_actividad_ciiu;
   $this->porce_ventas = $old_value_porce_ventas;
   $this->tiempoentrega = $old_value_tiempoentrega;
   $this->cupo_credito = $old_value_cupo_credito;
   $this->termino_pago = $old_value_termino_pago;
   $this->dsctopronto = $old_value_dsctopronto;
   $this->tiempocompra = $old_value_tiempocompra;
   $this->proveedores_aiu = $old_value_proveedores_aiu;
   $this->calificacion = $old_value_calificacion;
   $this->asesor_ventas = $old_value_asesor_ventas;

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
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_suppliers']['Lookup_tipoidentificacion'][] = $rs->fields[0];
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
   $tipoidentificacion_look = ""; 
   $todox = str_replace("?#?@?#?", "?#?@ ?#?", trim($nmgp_def_dados)) ; 
   $todo  = explode("?@?", $todox) ; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->tipoidentificacion_1))
          {
              foreach ($this->tipoidentificacion_1 as $tmp_tipoidentificacion)
              {
                  if (trim($tmp_tipoidentificacion) === trim($cadaselect[1])) { $tipoidentificacion_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->tipoidentificacion) === trim($cadaselect[1])) { $tipoidentificacion_look .= $cadaselect[0]; } 
          $x++; 
   }

?>
<input type="hidden" name="tipoidentificacion" value="<?php echo $this->form_encode_input($tipoidentificacion) . "\">" . $tipoidentificacion_look . ""; ?>
<?php } else { ?>
<?php
   $todo = $this->Form_lookup_tipoidentificacion();
   $x = 0 ; 
   $tipoidentificacion_look = ""; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->tipoidentificacion_1))
          {
              foreach ($this->tipoidentificacion_1 as $tmp_tipoidentificacion)
              {
                  if (trim($tmp_tipoidentificacion) === trim($cadaselect[1])) { $tipoidentificacion_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->tipoidentificacion) === trim($cadaselect[1])) { $tipoidentificacion_look .= $cadaselect[0]; } 
          $x++; 
   }
          if (empty($tipoidentificacion_look))
          {
              $tipoidentificacion_look = $this->tipoidentificacion;
          }
   $x = 0; 
   echo "<span id=\"id_read_on_tipoidentificacion\" class=\"css_tipoidentificacion_line\" style=\"" .  $sStyleReadLab_tipoidentificacion . "\">" . $this->form_format_readonly("tipoidentificacion", $this->form_encode_input($tipoidentificacion_look)) . "</span><span id=\"id_read_off_tipoidentificacion\" class=\"css_read_off_tipoidentificacion" . $this->classes_100perc_fields['span_input'] . "\" style=\"white-space: nowrap; " . $sStyleReadInp_tipoidentificacion . "\">";
   echo " <span id=\"idAjaxSelect_tipoidentificacion\" class=\"" . $this->classes_100perc_fields['span_select'] . "\"><select class=\"sc-js-input scFormObjectOdd css_tipoidentificacion_obj" . $this->classes_100perc_fields['input'] . "\" style=\"\" id=\"id_sc_field_tipoidentificacion\" name=\"tipoidentificacion\" size=\"1\" alt=\"{type: 'select', enterTab: true}\">" ; 
   echo "\r" ; 
   $_SESSION['sc_session'][$this->Ini->sc_page]['form_suppliers']['Lookup_tipoidentificacion'][] = ''; 
   echo "  <option value=\"\">" . str_replace("<", "&lt;"," ") . "</option>" ; 
   while (!empty($todo[$x]) && !$nm_nao_carga) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          echo "  <option value=\"$cadaselect[1]\"" ; 
          if (trim($this->tipoidentificacion) === trim($cadaselect[1])) 
          {
              echo " selected" ; 
          }
          if (strtoupper($cadaselect[2]) == "S") 
          {
              if (empty($this->tipoidentificacion)) 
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
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_tipoidentificacion_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_tipoidentificacion_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>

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

    <TD class="scFormDataOdd css_identificacion_line" id="hidden_field_data_identificacion" style="<?php echo $sStyleHidden_identificacion; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_identificacion_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_identificacion_label" style=""><span id="id_label_identificacion"><?php echo $this->nm_new_label['identificacion']; ?></span><?php if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_suppliers']['php_cmp_required']['identificacion']) || $_SESSION['sc_session'][$this->Ini->sc_page]['form_suppliers']['php_cmp_required']['identificacion'] == "on") { ?> <span class="scFormRequiredOdd">*</span> <?php }?></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["identificacion"]) &&  $this->nmgp_cmp_readonly["identificacion"] == "on") { 

 ?>
<input type="hidden" name="identificacion" value="<?php echo $this->form_encode_input($identificacion) . "\">" . $identificacion . ""; ?>
<?php } else { ?>
<span id="id_read_on_identificacion" class="sc-ui-readonly-identificacion css_identificacion_line" style="<?php echo $sStyleReadLab_identificacion; ?>"><?php echo $this->form_format_readonly("identificacion", $this->form_encode_input($this->identificacion)); ?></span><span id="id_read_off_identificacion" class="css_read_off_identificacion<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_identificacion; ?>">
 <input class="sc-js-input scFormObjectOdd css_identificacion_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_identificacion" type=text name="identificacion" value="<?php echo $this->form_encode_input($identificacion) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=45"; } ?> maxlength=45 alt="{datatype: 'text', maxLength: 45, allowedChars: '<?php echo $this->allowedCharsCharset("0123456789") ?>', lettersCase: '', enterTab: true, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_identificacion_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_identificacion_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>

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

    <TD class="scFormDataOdd css_digito_verifica_line" id="hidden_field_data_digito_verifica" style="<?php echo $sStyleHidden_digito_verifica; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_digito_verifica_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_digito_verifica_label" style=""><span id="id_label_digito_verifica"><?php echo $this->nm_new_label['digito_verifica']; ?></span></span><br><input type="hidden" name="digito_verifica" value="<?php echo $this->form_encode_input($digito_verifica); ?>"><span id="id_ajax_label_digito_verifica"><?php echo nl2br($digito_verifica); ?></span>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_digito_verifica_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_digito_verifica_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 






<?php $sStyleHidden_tipoidentificacion_dumb = ('' == $sStyleHidden_tipoidentificacion) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_tipoidentificacion_dumb" style="<?php echo $sStyleHidden_tipoidentificacion_dumb; ?>"></TD>
<?php $sStyleHidden_identificacion_dumb = ('' == $sStyleHidden_identificacion) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_identificacion_dumb" style="<?php echo $sStyleHidden_identificacion_dumb; ?>"></TD>
<?php $sStyleHidden_digito_verifica_dumb = ('' == $sStyleHidden_digito_verifica) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_digito_verifica_dumb" style="<?php echo $sStyleHidden_digito_verifica_dumb; ?>"></TD>
   </tr>
<?php $sc_hidden_no = 1; ?>
</TABLE></div><!-- bloco_f -->
   </td>
   </tr></table>
   <a name="bloco_2"></a>
   <table width="100%" height="100%" cellpadding="0" cellspacing=0><tr valign="top"><td width="100%" height="">
<div id="div_hidden_bloco_2"><!-- bloco_c -->
<TABLE align="center" id="hidden_bloco_2" class="scFormTable<?php echo $this->classes_100perc_fields['table'] ?>" width="100%" style="height: 100%;">   <tr>


    <TD colspan="2" height="20" class="scFormBlock">
     <TABLE style="padding: 0px; spacing: 0px; border-width: 0px;" width="100%" height="100%">
      <TR>
       <TD align="" valign="" class="scFormBlockFont"><?php if ('' != $this->Ini->Block_img_exp && '' != $this->Ini->Block_img_col && !$this->Ini->Export_img_zip) { echo "<table style=\"border-collapse: collapse; height: 100%; width: 100%\"><tr><td style=\"vertical-align: middle; border-width: 0px; padding: 0px 2px 0px 0px\"><img id=\"SC_blk_pdf2\" src=\"" . $this->Ini->path_icones . "/" . $this->Ini->Block_img_col . "\" style=\"border: 0px; float: left\" class=\"sc-ui-block-control\"></td><td style=\"border-width: 0px; padding: 0px; width: 100%;\" class=\"scFormBlockAlign\">"; } ?>Persona Natural<?php if ('' != $this->Ini->Block_img_exp && '' != $this->Ini->Block_img_col && !$this->Ini->Export_img_zip) { echo "</td></tr></table>"; } ?></TD>
       
      </TR>
     </TABLE>
    </TD>




   </tr>
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['primer_nombre']))
    {
        $this->nm_new_label['primer_nombre'] = "Primer nombre";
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

    <TD class="scFormDataOdd css_primer_nombre_line" id="hidden_field_data_primer_nombre" style="<?php echo $sStyleHidden_primer_nombre; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_primer_nombre_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_primer_nombre_label" style=""><span id="id_label_primer_nombre"><?php echo $this->nm_new_label['primer_nombre']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["primer_nombre"]) &&  $this->nmgp_cmp_readonly["primer_nombre"] == "on") { 

 ?>
<input type="hidden" name="primer_nombre" value="<?php echo $this->form_encode_input($primer_nombre) . "\">" . $primer_nombre . ""; ?>
<?php } else { ?>
<span id="id_read_on_primer_nombre" class="sc-ui-readonly-primer_nombre css_primer_nombre_line" style="<?php echo $sStyleReadLab_primer_nombre; ?>"><?php echo $this->form_format_readonly("primer_nombre", $this->form_encode_input($this->primer_nombre)); ?></span><span id="id_read_off_primer_nombre" class="css_read_off_primer_nombre<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_primer_nombre; ?>">
 <input class="sc-js-input scFormObjectOdd css_primer_nombre_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_primer_nombre" type=text name="primer_nombre" value="<?php echo $this->form_encode_input($primer_nombre) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=45"; } ?> maxlength=45 alt="{datatype: 'text', maxLength: 45, allowedChars: '<?php echo $this->allowedCharsCharset("") ?>', lettersCase: 'upper', enterTab: true, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_primer_nombre_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_primer_nombre_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>

   <?php
    if (!isset($this->nm_new_label['segundo_nombre']))
    {
        $this->nm_new_label['segundo_nombre'] = "Segundo nombre";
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
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=45"; } ?> maxlength=45 alt="{datatype: 'text', maxLength: 45, allowedChars: '<?php echo $this->allowedCharsCharset("") ?>', lettersCase: 'upper', enterTab: true, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_segundo_nombre_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_segundo_nombre_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php $sStyleHidden_primer_nombre_dumb = ('' == $sStyleHidden_primer_nombre) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_primer_nombre_dumb" style="<?php echo $sStyleHidden_primer_nombre_dumb; ?>"></TD>
<?php $sStyleHidden_segundo_nombre_dumb = ('' == $sStyleHidden_segundo_nombre) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_segundo_nombre_dumb" style="<?php echo $sStyleHidden_segundo_nombre_dumb; ?>"></TD>
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['primer_apellido']))
    {
        $this->nm_new_label['primer_apellido'] = "Primer apellido";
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

    <TD class="scFormDataOdd css_primer_apellido_line" id="hidden_field_data_primer_apellido" style="<?php echo $sStyleHidden_primer_apellido; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_primer_apellido_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_primer_apellido_label" style=""><span id="id_label_primer_apellido"><?php echo $this->nm_new_label['primer_apellido']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["primer_apellido"]) &&  $this->nmgp_cmp_readonly["primer_apellido"] == "on") { 

 ?>
<input type="hidden" name="primer_apellido" value="<?php echo $this->form_encode_input($primer_apellido) . "\">" . $primer_apellido . ""; ?>
<?php } else { ?>
<span id="id_read_on_primer_apellido" class="sc-ui-readonly-primer_apellido css_primer_apellido_line" style="<?php echo $sStyleReadLab_primer_apellido; ?>"><?php echo $this->form_format_readonly("primer_apellido", $this->form_encode_input($this->primer_apellido)); ?></span><span id="id_read_off_primer_apellido" class="css_read_off_primer_apellido<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_primer_apellido; ?>">
 <input class="sc-js-input scFormObjectOdd css_primer_apellido_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_primer_apellido" type=text name="primer_apellido" value="<?php echo $this->form_encode_input($primer_apellido) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=45"; } ?> maxlength=45 alt="{datatype: 'text', maxLength: 45, allowedChars: '<?php echo $this->allowedCharsCharset("") ?>', lettersCase: 'upper', enterTab: true, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_primer_apellido_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_primer_apellido_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>

   <?php
    if (!isset($this->nm_new_label['segundo_apellido']))
    {
        $this->nm_new_label['segundo_apellido'] = "Segundo apellido";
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
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=45"; } ?> maxlength=45 alt="{datatype: 'text', maxLength: 45, allowedChars: '<?php echo $this->allowedCharsCharset("") ?>', lettersCase: 'upper', enterTab: true, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_segundo_apellido_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_segundo_apellido_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 






<?php $sStyleHidden_primer_apellido_dumb = ('' == $sStyleHidden_primer_apellido) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_primer_apellido_dumb" style="<?php echo $sStyleHidden_primer_apellido_dumb; ?>"></TD>
<?php $sStyleHidden_segundo_apellido_dumb = ('' == $sStyleHidden_segundo_apellido) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_segundo_apellido_dumb" style="<?php echo $sStyleHidden_segundo_apellido_dumb; ?>"></TD>
   </tr>
<?php $sc_hidden_no = 1; ?>
</TABLE></div><!-- bloco_f -->
   </td>
   </tr></table>
   <a name="bloco_3"></a>
   <table width="100%" height="100%" cellpadding="0" cellspacing=0><tr valign="top"><td width="100%" height="">
<div id="div_hidden_bloco_3"><!-- bloco_c -->
<TABLE align="center" id="hidden_bloco_3" class="scFormTable<?php echo $this->classes_100perc_fields['table'] ?>" width="100%" style="height: 100%;">   <tr>


    <TD colspan="2" height="20" class="scFormBlock">
     <TABLE style="padding: 0px; spacing: 0px; border-width: 0px;" width="100%" height="100%">
      <TR>
       <TD align="" valign="" class="scFormBlockFont"><?php if ('' != $this->Ini->Block_img_exp && '' != $this->Ini->Block_img_col && !$this->Ini->Export_img_zip) { echo "<table style=\"border-collapse: collapse; height: 100%; width: 100%\"><tr><td style=\"vertical-align: middle; border-width: 0px; padding: 0px 2px 0px 0px\"><img id=\"SC_blk_pdf3\" src=\"" . $this->Ini->path_icones . "/" . $this->Ini->Block_img_col . "\" style=\"border: 0px; float: left\" class=\"sc-ui-block-control\"></td><td style=\"border-width: 0px; padding: 0px; width: 100%;\" class=\"scFormBlockAlign\">"; } ?>Persona Juridica<?php if ('' != $this->Ini->Block_img_exp && '' != $this->Ini->Block_img_col && !$this->Ini->Export_img_zip) { echo "</td></tr></table>"; } ?></TD>
       
      </TR>
     </TABLE>
    </TD>




   </tr>
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['razon_social']))
    {
        $this->nm_new_label['razon_social'] = "Razón social";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $razon_social = $this->razon_social;
   $sStyleHidden_razon_social = '';
   if (isset($this->nmgp_cmp_hidden['razon_social']) && $this->nmgp_cmp_hidden['razon_social'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['razon_social']);
       $sStyleHidden_razon_social = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_razon_social = 'display: none;';
   $sStyleReadInp_razon_social = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['razon_social']) && $this->nmgp_cmp_readonly['razon_social'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['razon_social']);
       $sStyleReadLab_razon_social = '';
       $sStyleReadInp_razon_social = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['razon_social']) && $this->nmgp_cmp_hidden['razon_social'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="razon_social" value="<?php echo $this->form_encode_input($razon_social) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_razon_social_line" id="hidden_field_data_razon_social" style="<?php echo $sStyleHidden_razon_social; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_razon_social_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_razon_social_label" style=""><span id="id_label_razon_social"><?php echo $this->nm_new_label['razon_social']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["razon_social"]) &&  $this->nmgp_cmp_readonly["razon_social"] == "on") { 

 ?>
<input type="hidden" name="razon_social" value="<?php echo $this->form_encode_input($razon_social) . "\">" . $razon_social . ""; ?>
<?php } else { ?>
<span id="id_read_on_razon_social" class="sc-ui-readonly-razon_social css_razon_social_line" style="<?php echo $sStyleReadLab_razon_social; ?>"><?php echo $this->form_format_readonly("razon_social", $this->form_encode_input($this->razon_social)); ?></span><span id="id_read_off_razon_social" class="css_read_off_razon_social<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_razon_social; ?>">
 <input class="sc-js-input scFormObjectOdd css_razon_social_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_razon_social" type=text name="razon_social" value="<?php echo $this->form_encode_input($razon_social) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=45"; } ?> maxlength=100 alt="{datatype: 'text', maxLength: 100, allowedChars: '<?php echo $this->allowedCharsCharset("") ?>', lettersCase: 'upper', enterTab: true, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_razon_social_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_razon_social_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>

   <?php
    if (!isset($this->nm_new_label['nom_comercial']))
    {
        $this->nm_new_label['nom_comercial'] = "Nombre comercial";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $nom_comercial = $this->nom_comercial;
   $sStyleHidden_nom_comercial = '';
   if (isset($this->nmgp_cmp_hidden['nom_comercial']) && $this->nmgp_cmp_hidden['nom_comercial'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['nom_comercial']);
       $sStyleHidden_nom_comercial = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_nom_comercial = 'display: none;';
   $sStyleReadInp_nom_comercial = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['nom_comercial']) && $this->nmgp_cmp_readonly['nom_comercial'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['nom_comercial']);
       $sStyleReadLab_nom_comercial = '';
       $sStyleReadInp_nom_comercial = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['nom_comercial']) && $this->nmgp_cmp_hidden['nom_comercial'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="nom_comercial" value="<?php echo $this->form_encode_input($nom_comercial) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_nom_comercial_line" id="hidden_field_data_nom_comercial" style="<?php echo $sStyleHidden_nom_comercial; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_nom_comercial_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_nom_comercial_label" style=""><span id="id_label_nom_comercial"><?php echo $this->nm_new_label['nom_comercial']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["nom_comercial"]) &&  $this->nmgp_cmp_readonly["nom_comercial"] == "on") { 

 ?>
<input type="hidden" name="nom_comercial" value="<?php echo $this->form_encode_input($nom_comercial) . "\">" . $nom_comercial . ""; ?>
<?php } else { ?>
<span id="id_read_on_nom_comercial" class="sc-ui-readonly-nom_comercial css_nom_comercial_line" style="<?php echo $sStyleReadLab_nom_comercial; ?>"><?php echo $this->form_format_readonly("nom_comercial", $this->form_encode_input($this->nom_comercial)); ?></span><span id="id_read_off_nom_comercial" class="css_read_off_nom_comercial<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_nom_comercial; ?>">
 <input class="sc-js-input scFormObjectOdd css_nom_comercial_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_nom_comercial" type=text name="nom_comercial" value="<?php echo $this->form_encode_input($nom_comercial) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=45"; } ?> maxlength=100 alt="{datatype: 'text', maxLength: 100, allowedChars: '<?php echo $this->allowedCharsCharset("") ?>', lettersCase: 'upper', enterTab: true, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_nom_comercial_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_nom_comercial_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php $sStyleHidden_razon_social_dumb = ('' == $sStyleHidden_razon_social) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_razon_social_dumb" style="<?php echo $sStyleHidden_razon_social_dumb; ?>"></TD>
<?php $sStyleHidden_nom_comercial_dumb = ('' == $sStyleHidden_nom_comercial) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_nom_comercial_dumb" style="<?php echo $sStyleHidden_nom_comercial_dumb; ?>"></TD>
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

    <TD class="scFormDataOdd css_direccion_line" id="hidden_field_data_direccion" style="<?php echo $sStyleHidden_direccion; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_direccion_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_direccion_label" style=""><span id="id_label_direccion"><?php echo $this->nm_new_label['direccion']; ?></span><?php if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_suppliers']['php_cmp_required']['direccion']) || $_SESSION['sc_session'][$this->Ini->sc_page]['form_suppliers']['php_cmp_required']['direccion'] == "on") { ?> <span class="scFormRequiredOdd">*</span> <?php }?></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["direccion"]) &&  $this->nmgp_cmp_readonly["direccion"] == "on") { 

 ?>
<input type="hidden" name="direccion" value="<?php echo $this->form_encode_input($direccion) . "\">" . $direccion . ""; ?>
<?php } else { ?>
<span id="id_read_on_direccion" class="sc-ui-readonly-direccion css_direccion_line" style="<?php echo $sStyleReadLab_direccion; ?>"><?php echo $this->form_format_readonly("direccion", $this->form_encode_input($this->direccion)); ?></span><span id="id_read_off_direccion" class="css_read_off_direccion<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_direccion; ?>">
 <input class="sc-js-input scFormObjectOdd css_direccion_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_direccion" type=text name="direccion" value="<?php echo $this->form_encode_input($direccion) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=45"; } ?> maxlength=150 alt="{datatype: 'text', maxLength: 150, allowedChars: '<?php echo $this->allowedCharsCharset("") ?>', lettersCase: '', enterTab: true, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_direccion_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_direccion_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>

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

    <TD class="scFormDataOdd css_pais_line" id="hidden_field_data_pais" style="<?php echo $sStyleHidden_pais; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_pais_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_pais_label" style=""><span id="id_label_pais"><?php echo $this->nm_new_label['pais']; ?></span><?php if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_suppliers']['php_cmp_required']['pais']) || $_SESSION['sc_session'][$this->Ini->sc_page]['form_suppliers']['php_cmp_required']['pais'] == "on") { ?> <span class="scFormRequiredOdd">*</span> <?php }?></span><br>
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
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_suppliers']['Lookup_pais']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_suppliers']['Lookup_pais'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_suppliers']['Lookup_pais']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_suppliers']['Lookup_pais'] = array(); 
    }

   $old_value_fecha = $this->fecha;
   $old_value_pais = $this->pais;
   $old_value_departamento = $this->departamento;
   $old_value_municipio = $this->municipio;
   $old_value_actividad_ciiu = $this->actividad_ciiu;
   $old_value_porce_ventas = $this->porce_ventas;
   $old_value_tiempoentrega = $this->tiempoentrega;
   $old_value_cupo_credito = $this->cupo_credito;
   $old_value_termino_pago = $this->termino_pago;
   $old_value_dsctopronto = $this->dsctopronto;
   $old_value_tiempocompra = $this->tiempocompra;
   $old_value_proveedores_aiu = $this->proveedores_aiu;
   $old_value_calificacion = $this->calificacion;
   $old_value_asesor_ventas = $this->asesor_ventas;
   $this->nm_tira_formatacao();
   $this->nm_converte_datas(false);

   $this->nm_clear_val("pais");

   $unformatted_value_fecha = $this->fecha;
   $unformatted_value_pais = $this->pais;
   $unformatted_value_departamento = $this->departamento;
   $unformatted_value_municipio = $this->municipio;
   $unformatted_value_actividad_ciiu = $this->actividad_ciiu;
   $unformatted_value_porce_ventas = $this->porce_ventas;
   $unformatted_value_tiempoentrega = $this->tiempoentrega;
   $unformatted_value_cupo_credito = $this->cupo_credito;
   $unformatted_value_termino_pago = $this->termino_pago;
   $unformatted_value_dsctopronto = $this->dsctopronto;
   $unformatted_value_tiempocompra = $this->tiempocompra;
   $unformatted_value_proveedores_aiu = $this->proveedores_aiu;
   $unformatted_value_calificacion = $this->calificacion;
   $unformatted_value_asesor_ventas = $this->asesor_ventas;

   $estado_val_str = "";
   if (!empty($this->estado))
   {
       if (is_array($this->estado))
       {
           $Tmp_array = $this->estado;
       }
       else
       {
           $Tmp_array = explode(";", $this->estado);
       }
       $estado_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $estado_val_str)
          {
             $estado_val_str .= ", ";
          }
          $estado_val_str .= $Tmp_val_cmp;
       }
   }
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
   $actualiza_lista_val_str = "";
   if (!empty($this->actualiza_lista))
   {
       if (is_array($this->actualiza_lista))
       {
           $Tmp_array = $this->actualiza_lista;
       }
       else
       {
           $Tmp_array = explode(";", $this->actualiza_lista);
       }
       $actualiza_lista_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $actualiza_lista_val_str)
          {
             $actualiza_lista_val_str .= ", ";
          }
          $actualiza_lista_val_str .= $Tmp_val_cmp;
       }
   }
   $back_order_val_str = "";
   if (!empty($this->back_order))
   {
       if (is_array($this->back_order))
       {
           $Tmp_array = $this->back_order;
       }
       else
       {
           $Tmp_array = explode(";", $this->back_order);
       }
       $back_order_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $back_order_val_str)
          {
             $back_order_val_str .= ", ";
          }
          $back_order_val_str .= $Tmp_val_cmp;
       }
   }
   $tiene_eventos_recepcion_val_str = "";
   if (!empty($this->tiene_eventos_recepcion))
   {
       if (is_array($this->tiene_eventos_recepcion))
       {
           $Tmp_array = $this->tiene_eventos_recepcion;
       }
       else
       {
           $Tmp_array = explode(";", $this->tiene_eventos_recepcion);
       }
       $tiene_eventos_recepcion_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $tiene_eventos_recepcion_val_str)
          {
             $tiene_eventos_recepcion_val_str .= ", ";
          }
          $tiene_eventos_recepcion_val_str .= $Tmp_val_cmp;
       }
   }
   $declarante_val_str = "";
   if (!empty($this->declarante))
   {
       if (is_array($this->declarante))
       {
           $Tmp_array = $this->declarante;
       }
       else
       {
           $Tmp_array = explode(";", $this->declarante);
       }
       $declarante_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $declarante_val_str)
          {
             $declarante_val_str .= ", ";
          }
          $declarante_val_str .= $Tmp_val_cmp;
       }
   }
   $nm_comando = "SELECT id, name FROM country WHERE id = " . substr($this->Db->qstr($this->pais), 1, -1) . " ORDER BY name";

   $this->fecha = $old_value_fecha;
   $this->pais = $old_value_pais;
   $this->departamento = $old_value_departamento;
   $this->municipio = $old_value_municipio;
   $this->actividad_ciiu = $old_value_actividad_ciiu;
   $this->porce_ventas = $old_value_porce_ventas;
   $this->tiempoentrega = $old_value_tiempoentrega;
   $this->cupo_credito = $old_value_cupo_credito;
   $this->termino_pago = $old_value_termino_pago;
   $this->dsctopronto = $old_value_dsctopronto;
   $this->tiempocompra = $old_value_tiempocompra;
   $this->proveedores_aiu = $old_value_proveedores_aiu;
   $this->calificacion = $old_value_calificacion;
   $this->asesor_ventas = $old_value_asesor_ventas;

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
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_suppliers']['Lookup_pais'][] = $rs->fields[0];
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
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_suppliers']['Lookup_pais']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_suppliers']['Lookup_pais'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_suppliers']['Lookup_pais']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_suppliers']['Lookup_pais'] = array(); 
    }

   $old_value_fecha = $this->fecha;
   $old_value_pais = $this->pais;
   $old_value_departamento = $this->departamento;
   $old_value_municipio = $this->municipio;
   $old_value_actividad_ciiu = $this->actividad_ciiu;
   $old_value_porce_ventas = $this->porce_ventas;
   $old_value_tiempoentrega = $this->tiempoentrega;
   $old_value_cupo_credito = $this->cupo_credito;
   $old_value_termino_pago = $this->termino_pago;
   $old_value_dsctopronto = $this->dsctopronto;
   $old_value_tiempocompra = $this->tiempocompra;
   $old_value_proveedores_aiu = $this->proveedores_aiu;
   $old_value_calificacion = $this->calificacion;
   $old_value_asesor_ventas = $this->asesor_ventas;
   $this->nm_tira_formatacao();
   $this->nm_converte_datas(false);

   $this->nm_clear_val("pais");

   $unformatted_value_fecha = $this->fecha;
   $unformatted_value_pais = $this->pais;
   $unformatted_value_departamento = $this->departamento;
   $unformatted_value_municipio = $this->municipio;
   $unformatted_value_actividad_ciiu = $this->actividad_ciiu;
   $unformatted_value_porce_ventas = $this->porce_ventas;
   $unformatted_value_tiempoentrega = $this->tiempoentrega;
   $unformatted_value_cupo_credito = $this->cupo_credito;
   $unformatted_value_termino_pago = $this->termino_pago;
   $unformatted_value_dsctopronto = $this->dsctopronto;
   $unformatted_value_tiempocompra = $this->tiempocompra;
   $unformatted_value_proveedores_aiu = $this->proveedores_aiu;
   $unformatted_value_calificacion = $this->calificacion;
   $unformatted_value_asesor_ventas = $this->asesor_ventas;

   $estado_val_str = "";
   if (!empty($this->estado))
   {
       if (is_array($this->estado))
       {
           $Tmp_array = $this->estado;
       }
       else
       {
           $Tmp_array = explode(";", $this->estado);
       }
       $estado_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $estado_val_str)
          {
             $estado_val_str .= ", ";
          }
          $estado_val_str .= $Tmp_val_cmp;
       }
   }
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
   $actualiza_lista_val_str = "";
   if (!empty($this->actualiza_lista))
   {
       if (is_array($this->actualiza_lista))
       {
           $Tmp_array = $this->actualiza_lista;
       }
       else
       {
           $Tmp_array = explode(";", $this->actualiza_lista);
       }
       $actualiza_lista_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $actualiza_lista_val_str)
          {
             $actualiza_lista_val_str .= ", ";
          }
          $actualiza_lista_val_str .= $Tmp_val_cmp;
       }
   }
   $back_order_val_str = "";
   if (!empty($this->back_order))
   {
       if (is_array($this->back_order))
       {
           $Tmp_array = $this->back_order;
       }
       else
       {
           $Tmp_array = explode(";", $this->back_order);
       }
       $back_order_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $back_order_val_str)
          {
             $back_order_val_str .= ", ";
          }
          $back_order_val_str .= $Tmp_val_cmp;
       }
   }
   $tiene_eventos_recepcion_val_str = "";
   if (!empty($this->tiene_eventos_recepcion))
   {
       if (is_array($this->tiene_eventos_recepcion))
       {
           $Tmp_array = $this->tiene_eventos_recepcion;
       }
       else
       {
           $Tmp_array = explode(";", $this->tiene_eventos_recepcion);
       }
       $tiene_eventos_recepcion_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $tiene_eventos_recepcion_val_str)
          {
             $tiene_eventos_recepcion_val_str .= ", ";
          }
          $tiene_eventos_recepcion_val_str .= $Tmp_val_cmp;
       }
   }
   $declarante_val_str = "";
   if (!empty($this->declarante))
   {
       if (is_array($this->declarante))
       {
           $Tmp_array = $this->declarante;
       }
       else
       {
           $Tmp_array = explode(";", $this->declarante);
       }
       $declarante_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $declarante_val_str)
          {
             $declarante_val_str .= ", ";
          }
          $declarante_val_str .= $Tmp_val_cmp;
       }
   }
   $nm_comando = "SELECT id, name FROM country WHERE id = " . substr($this->Db->qstr($this->pais), 1, -1) . " ORDER BY name";

   $this->fecha = $old_value_fecha;
   $this->pais = $old_value_pais;
   $this->departamento = $old_value_departamento;
   $this->municipio = $old_value_municipio;
   $this->actividad_ciiu = $old_value_actividad_ciiu;
   $this->porce_ventas = $old_value_porce_ventas;
   $this->tiempoentrega = $old_value_tiempoentrega;
   $this->cupo_credito = $old_value_cupo_credito;
   $this->termino_pago = $old_value_termino_pago;
   $this->dsctopronto = $old_value_dsctopronto;
   $this->tiempocompra = $old_value_tiempocompra;
   $this->proveedores_aiu = $old_value_proveedores_aiu;
   $this->calificacion = $old_value_calificacion;
   $this->asesor_ventas = $old_value_asesor_ventas;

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
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_suppliers']['Lookup_pais'][] = $rs->fields[0];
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
       $Parms_Lig  = "nm_evt_ret_edit*scindo_ajax_form_suppliers_lkpedt_refresh_pais*scoutnmgp_url_saida*scin*scoutsc_redir_atualiz*scinok*scout";
       $Md5_Lig    = "@SC_par@" . $this->form_encode_input($this->Ini->sc_page) . "@SC_par@form_suppliers@SC_par@" . md5($Parms_Lig);
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_suppliers']['Lig_Md5'][md5($Parms_Lig)] = $Parms_Lig;
   } else {
       $Md5_Lig  = "nm_evt_ret_edit*scindo_ajax_form_suppliers_lkpedt_refresh_pais*scoutnmgp_url_saida*scin*scoutsc_redir_atualiz*scinok*scout";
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
<?php $sStyleHidden_direccion_dumb = ('' == $sStyleHidden_direccion) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_direccion_dumb" style="<?php echo $sStyleHidden_direccion_dumb; ?>"></TD>
<?php $sStyleHidden_pais_dumb = ('' == $sStyleHidden_pais) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_pais_dumb" style="<?php echo $sStyleHidden_pais_dumb; ?>"></TD>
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

    <TD class="scFormDataOdd css_departamento_line" id="hidden_field_data_departamento" style="<?php echo $sStyleHidden_departamento; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_departamento_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_departamento_label" style=""><span id="id_label_departamento"><?php echo $this->nm_new_label['departamento']; ?></span><?php if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_suppliers']['php_cmp_required']['departamento']) || $_SESSION['sc_session'][$this->Ini->sc_page]['form_suppliers']['php_cmp_required']['departamento'] == "on") { ?> <span class="scFormRequiredOdd">*</span> <?php }?></span><br>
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
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_suppliers']['Lookup_departamento']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_suppliers']['Lookup_departamento'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_suppliers']['Lookup_departamento']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_suppliers']['Lookup_departamento'] = array(); 
    }

   $old_value_fecha = $this->fecha;
   $old_value_pais = $this->pais;
   $old_value_departamento = $this->departamento;
   $old_value_municipio = $this->municipio;
   $old_value_actividad_ciiu = $this->actividad_ciiu;
   $old_value_porce_ventas = $this->porce_ventas;
   $old_value_tiempoentrega = $this->tiempoentrega;
   $old_value_cupo_credito = $this->cupo_credito;
   $old_value_termino_pago = $this->termino_pago;
   $old_value_dsctopronto = $this->dsctopronto;
   $old_value_tiempocompra = $this->tiempocompra;
   $old_value_proveedores_aiu = $this->proveedores_aiu;
   $old_value_calificacion = $this->calificacion;
   $old_value_asesor_ventas = $this->asesor_ventas;
   $this->nm_tira_formatacao();
   $this->nm_converte_datas(false);

   $this->nm_clear_val("departamento");

   $unformatted_value_fecha = $this->fecha;
   $unformatted_value_pais = $this->pais;
   $unformatted_value_departamento = $this->departamento;
   $unformatted_value_municipio = $this->municipio;
   $unformatted_value_actividad_ciiu = $this->actividad_ciiu;
   $unformatted_value_porce_ventas = $this->porce_ventas;
   $unformatted_value_tiempoentrega = $this->tiempoentrega;
   $unformatted_value_cupo_credito = $this->cupo_credito;
   $unformatted_value_termino_pago = $this->termino_pago;
   $unformatted_value_dsctopronto = $this->dsctopronto;
   $unformatted_value_tiempocompra = $this->tiempocompra;
   $unformatted_value_proveedores_aiu = $this->proveedores_aiu;
   $unformatted_value_calificacion = $this->calificacion;
   $unformatted_value_asesor_ventas = $this->asesor_ventas;

   $estado_val_str = "";
   if (!empty($this->estado))
   {
       if (is_array($this->estado))
       {
           $Tmp_array = $this->estado;
       }
       else
       {
           $Tmp_array = explode(";", $this->estado);
       }
       $estado_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $estado_val_str)
          {
             $estado_val_str .= ", ";
          }
          $estado_val_str .= $Tmp_val_cmp;
       }
   }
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
   $actualiza_lista_val_str = "";
   if (!empty($this->actualiza_lista))
   {
       if (is_array($this->actualiza_lista))
       {
           $Tmp_array = $this->actualiza_lista;
       }
       else
       {
           $Tmp_array = explode(";", $this->actualiza_lista);
       }
       $actualiza_lista_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $actualiza_lista_val_str)
          {
             $actualiza_lista_val_str .= ", ";
          }
          $actualiza_lista_val_str .= $Tmp_val_cmp;
       }
   }
   $back_order_val_str = "";
   if (!empty($this->back_order))
   {
       if (is_array($this->back_order))
       {
           $Tmp_array = $this->back_order;
       }
       else
       {
           $Tmp_array = explode(";", $this->back_order);
       }
       $back_order_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $back_order_val_str)
          {
             $back_order_val_str .= ", ";
          }
          $back_order_val_str .= $Tmp_val_cmp;
       }
   }
   $tiene_eventos_recepcion_val_str = "";
   if (!empty($this->tiene_eventos_recepcion))
   {
       if (is_array($this->tiene_eventos_recepcion))
       {
           $Tmp_array = $this->tiene_eventos_recepcion;
       }
       else
       {
           $Tmp_array = explode(";", $this->tiene_eventos_recepcion);
       }
       $tiene_eventos_recepcion_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $tiene_eventos_recepcion_val_str)
          {
             $tiene_eventos_recepcion_val_str .= ", ";
          }
          $tiene_eventos_recepcion_val_str .= $Tmp_val_cmp;
       }
   }
   $declarante_val_str = "";
   if (!empty($this->declarante))
   {
       if (is_array($this->declarante))
       {
           $Tmp_array = $this->declarante;
       }
       else
       {
           $Tmp_array = explode(";", $this->declarante);
       }
       $declarante_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $declarante_val_str)
          {
             $declarante_val_str .= ", ";
          }
          $declarante_val_str .= $Tmp_val_cmp;
       }
   }
   $nm_comando = "SELECT iddepartamento, nombre FROM departamento WHERE iddepartamento = " . substr($this->Db->qstr($this->departamento), 1, -1) . " ORDER BY nombre";

   $this->fecha = $old_value_fecha;
   $this->pais = $old_value_pais;
   $this->departamento = $old_value_departamento;
   $this->municipio = $old_value_municipio;
   $this->actividad_ciiu = $old_value_actividad_ciiu;
   $this->porce_ventas = $old_value_porce_ventas;
   $this->tiempoentrega = $old_value_tiempoentrega;
   $this->cupo_credito = $old_value_cupo_credito;
   $this->termino_pago = $old_value_termino_pago;
   $this->dsctopronto = $old_value_dsctopronto;
   $this->tiempocompra = $old_value_tiempocompra;
   $this->proveedores_aiu = $old_value_proveedores_aiu;
   $this->calificacion = $old_value_calificacion;
   $this->asesor_ventas = $old_value_asesor_ventas;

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
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_suppliers']['Lookup_departamento'][] = $rs->fields[0];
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
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=11"; } ?> style="display: none" alt="{datatype: 'integer', maxLength: 11, thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['departamento']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['departamento']['symbol_fmt']; ?>, allowNegative: false, onlyNegative: false, negativePos: <?php echo (4 == $this->field_config['departamento']['format_neg'] ? "'suffix'" : "'prefix'") ?>, enterTab: true, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" >
<?php
$aRecData['departamento'] = $this->departamento;
$aLookup = array();
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_suppliers']['Lookup_departamento']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_suppliers']['Lookup_departamento'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_suppliers']['Lookup_departamento']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_suppliers']['Lookup_departamento'] = array(); 
    }

   $old_value_fecha = $this->fecha;
   $old_value_pais = $this->pais;
   $old_value_departamento = $this->departamento;
   $old_value_municipio = $this->municipio;
   $old_value_actividad_ciiu = $this->actividad_ciiu;
   $old_value_porce_ventas = $this->porce_ventas;
   $old_value_tiempoentrega = $this->tiempoentrega;
   $old_value_cupo_credito = $this->cupo_credito;
   $old_value_termino_pago = $this->termino_pago;
   $old_value_dsctopronto = $this->dsctopronto;
   $old_value_tiempocompra = $this->tiempocompra;
   $old_value_proveedores_aiu = $this->proveedores_aiu;
   $old_value_calificacion = $this->calificacion;
   $old_value_asesor_ventas = $this->asesor_ventas;
   $this->nm_tira_formatacao();
   $this->nm_converte_datas(false);

   $this->nm_clear_val("departamento");

   $unformatted_value_fecha = $this->fecha;
   $unformatted_value_pais = $this->pais;
   $unformatted_value_departamento = $this->departamento;
   $unformatted_value_municipio = $this->municipio;
   $unformatted_value_actividad_ciiu = $this->actividad_ciiu;
   $unformatted_value_porce_ventas = $this->porce_ventas;
   $unformatted_value_tiempoentrega = $this->tiempoentrega;
   $unformatted_value_cupo_credito = $this->cupo_credito;
   $unformatted_value_termino_pago = $this->termino_pago;
   $unformatted_value_dsctopronto = $this->dsctopronto;
   $unformatted_value_tiempocompra = $this->tiempocompra;
   $unformatted_value_proveedores_aiu = $this->proveedores_aiu;
   $unformatted_value_calificacion = $this->calificacion;
   $unformatted_value_asesor_ventas = $this->asesor_ventas;

   $estado_val_str = "";
   if (!empty($this->estado))
   {
       if (is_array($this->estado))
       {
           $Tmp_array = $this->estado;
       }
       else
       {
           $Tmp_array = explode(";", $this->estado);
       }
       $estado_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $estado_val_str)
          {
             $estado_val_str .= ", ";
          }
          $estado_val_str .= $Tmp_val_cmp;
       }
   }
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
   $actualiza_lista_val_str = "";
   if (!empty($this->actualiza_lista))
   {
       if (is_array($this->actualiza_lista))
       {
           $Tmp_array = $this->actualiza_lista;
       }
       else
       {
           $Tmp_array = explode(";", $this->actualiza_lista);
       }
       $actualiza_lista_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $actualiza_lista_val_str)
          {
             $actualiza_lista_val_str .= ", ";
          }
          $actualiza_lista_val_str .= $Tmp_val_cmp;
       }
   }
   $back_order_val_str = "";
   if (!empty($this->back_order))
   {
       if (is_array($this->back_order))
       {
           $Tmp_array = $this->back_order;
       }
       else
       {
           $Tmp_array = explode(";", $this->back_order);
       }
       $back_order_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $back_order_val_str)
          {
             $back_order_val_str .= ", ";
          }
          $back_order_val_str .= $Tmp_val_cmp;
       }
   }
   $tiene_eventos_recepcion_val_str = "";
   if (!empty($this->tiene_eventos_recepcion))
   {
       if (is_array($this->tiene_eventos_recepcion))
       {
           $Tmp_array = $this->tiene_eventos_recepcion;
       }
       else
       {
           $Tmp_array = explode(";", $this->tiene_eventos_recepcion);
       }
       $tiene_eventos_recepcion_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $tiene_eventos_recepcion_val_str)
          {
             $tiene_eventos_recepcion_val_str .= ", ";
          }
          $tiene_eventos_recepcion_val_str .= $Tmp_val_cmp;
       }
   }
   $declarante_val_str = "";
   if (!empty($this->declarante))
   {
       if (is_array($this->declarante))
       {
           $Tmp_array = $this->declarante;
       }
       else
       {
           $Tmp_array = explode(";", $this->declarante);
       }
       $declarante_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $declarante_val_str)
          {
             $declarante_val_str .= ", ";
          }
          $declarante_val_str .= $Tmp_val_cmp;
       }
   }
   $nm_comando = "SELECT iddepartamento, nombre FROM departamento WHERE iddepartamento = " . substr($this->Db->qstr($this->departamento), 1, -1) . " ORDER BY nombre";

   $this->fecha = $old_value_fecha;
   $this->pais = $old_value_pais;
   $this->departamento = $old_value_departamento;
   $this->municipio = $old_value_municipio;
   $this->actividad_ciiu = $old_value_actividad_ciiu;
   $this->porce_ventas = $old_value_porce_ventas;
   $this->tiempoentrega = $old_value_tiempoentrega;
   $this->cupo_credito = $old_value_cupo_credito;
   $this->termino_pago = $old_value_termino_pago;
   $this->dsctopronto = $old_value_dsctopronto;
   $this->tiempocompra = $old_value_tiempocompra;
   $this->proveedores_aiu = $old_value_proveedores_aiu;
   $this->calificacion = $old_value_calificacion;
   $this->asesor_ventas = $old_value_asesor_ventas;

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
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_suppliers']['Lookup_departamento'][] = $rs->fields[0];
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
<span class="scFormPopupBubble" style="display: inline-block"><span class="scFormPopupTrigger"><?php echo nmButtonOutput($this->arr_buttons, "bfieldhelp", "return false;", "return false;", "", "", "", "", "", "", "", $this->Ini->path_botoes, "", "", "", "", "");?>
</span><table class="scFormPopup"><tbody><?php
if (isset($_SESSION['scriptcase']['reg_conf']['html_dir']) && $_SESSION['scriptcase']['reg_conf']['html_dir'] == " DIR='RTL'") {
?>
<tr><td class="scFormPopupTopRight scFormPopupCorner"></td><td class="scFormPopupTop"></td><td class="scFormPopupTopLeft scFormPopupCorner"></td></tr><tr><td class="scFormPopupRight"></td><td class="scFormPopupContent">Escoger País</td><td class="scFormPopupLeft"></td></tr><tr><td class="scFormPopupBottomRight scFormPopupCorner"></td><td class="scFormPopupBottom"><img src="<?php echo $this->Ini->path_icones . '/' . $this->Ini->Bubble_tail; ?>" /></td><td class="scFormPopupBottomLeft scFormPopupCorner"></td></tr><?php
} else {
?>
<tr><td class="scFormPopupTopLeft scFormPopupCorner"></td><td class="scFormPopupTop"></td><td class="scFormPopupTopRight scFormPopupCorner"></td></tr><tr><td class="scFormPopupLeft"></td><td class="scFormPopupContent">Escoger País</td><td class="scFormPopupRight"></td></tr><tr><td class="scFormPopupBottomLeft scFormPopupCorner"></td><td class="scFormPopupBottom"><img src="<?php echo $this->Ini->path_icones . '/' . $this->Ini->Bubble_tail; ?>" /></td><td class="scFormPopupBottomRight scFormPopupCorner"></td></tr><?php
}
?>
</tbody></table></span></td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_departamento_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_departamento_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>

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

    <TD class="scFormDataOdd css_municipio_line" id="hidden_field_data_municipio" style="<?php echo $sStyleHidden_municipio; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_municipio_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_municipio_label" style=""><span id="id_label_municipio"><?php echo $this->nm_new_label['municipio']; ?></span><?php if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_suppliers']['php_cmp_required']['municipio']) || $_SESSION['sc_session'][$this->Ini->sc_page]['form_suppliers']['php_cmp_required']['municipio'] == "on") { ?> <span class="scFormRequiredOdd">*</span> <?php }?></span><br>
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
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_suppliers']['Lookup_municipio']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_suppliers']['Lookup_municipio'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_suppliers']['Lookup_municipio']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_suppliers']['Lookup_municipio'] = array(); 
    }

   $old_value_fecha = $this->fecha;
   $old_value_pais = $this->pais;
   $old_value_departamento = $this->departamento;
   $old_value_municipio = $this->municipio;
   $old_value_actividad_ciiu = $this->actividad_ciiu;
   $old_value_porce_ventas = $this->porce_ventas;
   $old_value_tiempoentrega = $this->tiempoentrega;
   $old_value_cupo_credito = $this->cupo_credito;
   $old_value_termino_pago = $this->termino_pago;
   $old_value_dsctopronto = $this->dsctopronto;
   $old_value_tiempocompra = $this->tiempocompra;
   $old_value_proveedores_aiu = $this->proveedores_aiu;
   $old_value_calificacion = $this->calificacion;
   $old_value_asesor_ventas = $this->asesor_ventas;
   $this->nm_tira_formatacao();
   $this->nm_converte_datas(false);

   $this->nm_clear_val("municipio");

   $unformatted_value_fecha = $this->fecha;
   $unformatted_value_pais = $this->pais;
   $unformatted_value_departamento = $this->departamento;
   $unformatted_value_municipio = $this->municipio;
   $unformatted_value_actividad_ciiu = $this->actividad_ciiu;
   $unformatted_value_porce_ventas = $this->porce_ventas;
   $unformatted_value_tiempoentrega = $this->tiempoentrega;
   $unformatted_value_cupo_credito = $this->cupo_credito;
   $unformatted_value_termino_pago = $this->termino_pago;
   $unformatted_value_dsctopronto = $this->dsctopronto;
   $unformatted_value_tiempocompra = $this->tiempocompra;
   $unformatted_value_proveedores_aiu = $this->proveedores_aiu;
   $unformatted_value_calificacion = $this->calificacion;
   $unformatted_value_asesor_ventas = $this->asesor_ventas;

   $nm_comando = "SELECT idmunicipios, nombremunicipio FROM municipio WHERE (iddepartamento='$this->departamento') AND idmunicipios = " . substr($this->Db->qstr($this->municipio), 1, -1) . " ORDER BY nombremunicipio";

   $this->fecha = $old_value_fecha;
   $this->pais = $old_value_pais;
   $this->departamento = $old_value_departamento;
   $this->municipio = $old_value_municipio;
   $this->actividad_ciiu = $old_value_actividad_ciiu;
   $this->porce_ventas = $old_value_porce_ventas;
   $this->tiempoentrega = $old_value_tiempoentrega;
   $this->cupo_credito = $old_value_cupo_credito;
   $this->termino_pago = $old_value_termino_pago;
   $this->dsctopronto = $old_value_dsctopronto;
   $this->tiempocompra = $old_value_tiempocompra;
   $this->proveedores_aiu = $old_value_proveedores_aiu;
   $this->calificacion = $old_value_calificacion;
   $this->asesor_ventas = $old_value_asesor_ventas;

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
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_suppliers']['Lookup_municipio'][] = $rs->fields[0];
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
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=11"; } ?> style="display: none" alt="{datatype: 'integer', maxLength: 11, thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['municipio']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['municipio']['symbol_fmt']; ?>, allowNegative: false, onlyNegative: false, negativePos: <?php echo (4 == $this->field_config['municipio']['format_neg'] ? "'suffix'" : "'prefix'") ?>, enterTab: true, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" >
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
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_suppliers']['Lookup_municipio']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_suppliers']['Lookup_municipio'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_suppliers']['Lookup_municipio']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_suppliers']['Lookup_municipio'] = array(); 
    }

   $old_value_fecha = $this->fecha;
   $old_value_pais = $this->pais;
   $old_value_departamento = $this->departamento;
   $old_value_municipio = $this->municipio;
   $old_value_actividad_ciiu = $this->actividad_ciiu;
   $old_value_porce_ventas = $this->porce_ventas;
   $old_value_tiempoentrega = $this->tiempoentrega;
   $old_value_cupo_credito = $this->cupo_credito;
   $old_value_termino_pago = $this->termino_pago;
   $old_value_dsctopronto = $this->dsctopronto;
   $old_value_tiempocompra = $this->tiempocompra;
   $old_value_proveedores_aiu = $this->proveedores_aiu;
   $old_value_calificacion = $this->calificacion;
   $old_value_asesor_ventas = $this->asesor_ventas;
   $this->nm_tira_formatacao();
   $this->nm_converte_datas(false);

   $this->nm_clear_val("municipio");

   $unformatted_value_fecha = $this->fecha;
   $unformatted_value_pais = $this->pais;
   $unformatted_value_departamento = $this->departamento;
   $unformatted_value_municipio = $this->municipio;
   $unformatted_value_actividad_ciiu = $this->actividad_ciiu;
   $unformatted_value_porce_ventas = $this->porce_ventas;
   $unformatted_value_tiempoentrega = $this->tiempoentrega;
   $unformatted_value_cupo_credito = $this->cupo_credito;
   $unformatted_value_termino_pago = $this->termino_pago;
   $unformatted_value_dsctopronto = $this->dsctopronto;
   $unformatted_value_tiempocompra = $this->tiempocompra;
   $unformatted_value_proveedores_aiu = $this->proveedores_aiu;
   $unformatted_value_calificacion = $this->calificacion;
   $unformatted_value_asesor_ventas = $this->asesor_ventas;

   $nm_comando = "SELECT idmunicipios, nombremunicipio FROM municipio WHERE (iddepartamento='$this->departamento') AND idmunicipios = " . substr($this->Db->qstr($this->municipio), 1, -1) . " ORDER BY nombremunicipio";

   $this->fecha = $old_value_fecha;
   $this->pais = $old_value_pais;
   $this->departamento = $old_value_departamento;
   $this->municipio = $old_value_municipio;
   $this->actividad_ciiu = $old_value_actividad_ciiu;
   $this->porce_ventas = $old_value_porce_ventas;
   $this->tiempoentrega = $old_value_tiempoentrega;
   $this->cupo_credito = $old_value_cupo_credito;
   $this->termino_pago = $old_value_termino_pago;
   $this->dsctopronto = $old_value_dsctopronto;
   $this->tiempocompra = $old_value_tiempocompra;
   $this->proveedores_aiu = $old_value_proveedores_aiu;
   $this->calificacion = $old_value_calificacion;
   $this->asesor_ventas = $old_value_asesor_ventas;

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
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_suppliers']['Lookup_municipio'][] = $rs->fields[0];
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
<span class="scFormPopupBubble" style="display: inline-block"><span class="scFormPopupTrigger"><?php echo nmButtonOutput($this->arr_buttons, "bfieldhelp", "return false;", "return false;", "", "", "", "", "", "", "", $this->Ini->path_botoes, "", "", "", "", "");?>
</span><table class="scFormPopup"><tbody><?php
if (isset($_SESSION['scriptcase']['reg_conf']['html_dir']) && $_SESSION['scriptcase']['reg_conf']['html_dir'] == " DIR='RTL'") {
?>
<tr><td class="scFormPopupTopRight scFormPopupCorner"></td><td class="scFormPopupTop"></td><td class="scFormPopupTopLeft scFormPopupCorner"></td></tr><tr><td class="scFormPopupRight"></td><td class="scFormPopupContent">Escoger Departamento</td><td class="scFormPopupLeft"></td></tr><tr><td class="scFormPopupBottomRight scFormPopupCorner"></td><td class="scFormPopupBottom"><img src="<?php echo $this->Ini->path_icones . '/' . $this->Ini->Bubble_tail; ?>" /></td><td class="scFormPopupBottomLeft scFormPopupCorner"></td></tr><?php
} else {
?>
<tr><td class="scFormPopupTopLeft scFormPopupCorner"></td><td class="scFormPopupTop"></td><td class="scFormPopupTopRight scFormPopupCorner"></td></tr><tr><td class="scFormPopupLeft"></td><td class="scFormPopupContent">Escoger Departamento</td><td class="scFormPopupRight"></td></tr><tr><td class="scFormPopupBottomLeft scFormPopupCorner"></td><td class="scFormPopupBottom"><img src="<?php echo $this->Ini->path_icones . '/' . $this->Ini->Bubble_tail; ?>" /></td><td class="scFormPopupBottomRight scFormPopupCorner"></td></tr><?php
}
?>
</tbody></table></span></td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_municipio_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_municipio_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php $sStyleHidden_departamento_dumb = ('' == $sStyleHidden_departamento) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_departamento_dumb" style="<?php echo $sStyleHidden_departamento_dumb; ?>"></TD>
<?php $sStyleHidden_municipio_dumb = ('' == $sStyleHidden_municipio) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_municipio_dumb" style="<?php echo $sStyleHidden_municipio_dumb; ?>"></TD>
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['correo_contacto']))
    {
        $this->nm_new_label['correo_contacto'] = "Correo";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $correo_contacto = $this->correo_contacto;
   $sStyleHidden_correo_contacto = '';
   if (isset($this->nmgp_cmp_hidden['correo_contacto']) && $this->nmgp_cmp_hidden['correo_contacto'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['correo_contacto']);
       $sStyleHidden_correo_contacto = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_correo_contacto = 'display: none;';
   $sStyleReadInp_correo_contacto = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['correo_contacto']) && $this->nmgp_cmp_readonly['correo_contacto'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['correo_contacto']);
       $sStyleReadLab_correo_contacto = '';
       $sStyleReadInp_correo_contacto = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['correo_contacto']) && $this->nmgp_cmp_hidden['correo_contacto'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="correo_contacto" value="<?php echo $this->form_encode_input($correo_contacto) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_correo_contacto_line" id="hidden_field_data_correo_contacto" style="<?php echo $sStyleHidden_correo_contacto; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_correo_contacto_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_correo_contacto_label" style=""><span id="id_label_correo_contacto"><?php echo $this->nm_new_label['correo_contacto']; ?></span><?php if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_suppliers']['php_cmp_required']['correo_contacto']) || $_SESSION['sc_session'][$this->Ini->sc_page]['form_suppliers']['php_cmp_required']['correo_contacto'] == "on") { ?> <span class="scFormRequiredOdd">*</span> <?php }?></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["correo_contacto"]) &&  $this->nmgp_cmp_readonly["correo_contacto"] == "on") { 

 ?>
<input type="hidden" name="correo_contacto" value="<?php echo $this->form_encode_input($correo_contacto) . "\">" . $correo_contacto . ""; ?>
<?php } else { ?>
<span id="id_read_on_correo_contacto" class="sc-ui-readonly-correo_contacto css_correo_contacto_line" style="<?php echo $sStyleReadLab_correo_contacto; ?>"><?php echo $this->form_format_readonly("correo_contacto", $this->form_encode_input($this->correo_contacto)); ?></span><span id="id_read_off_correo_contacto" class="css_read_off_correo_contacto<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_correo_contacto; ?>">
 <input class="sc-js-input scFormObjectOdd css_correo_contacto_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_correo_contacto" type=text name="correo_contacto" value="<?php echo $this->form_encode_input($correo_contacto) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=45"; } ?> maxlength=45 alt="{enterTab: true, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" >&nbsp;<?php if ($this->nmgp_opcao != "novo"){ ?><?php echo nmButtonOutput($this->arr_buttons, "bemail", "if (document.F1.correo_contacto.value != '') {window.open('mailto:' + document.F1.correo_contacto.value); }", "if (document.F1.correo_contacto.value != '') {window.open('mailto:' + document.F1.correo_contacto.value); }", "correo_contacto_mail", "", "", "", "", "", "", $this->Ini->path_botoes, "", "", "", "", "");?>
<?php } ?>
</span><?php } ?>
<span style="display: inline-block"><?php echo nmButtonOutput($this->arr_buttons, "bfieldhelp", "nm_mostra_mens('correo_contacto')", "nm_mostra_mens('correo_contacto')", "", "", "", "", "", "", "", $this->Ini->path_botoes, "", "", "", "", "");?>
</span></td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_correo_contacto_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_correo_contacto_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>

   <?php
    if (!isset($this->nm_new_label['telefono_empresa']))
    {
        $this->nm_new_label['telefono_empresa'] = "Teléfono empresa";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $telefono_empresa = $this->telefono_empresa;
   $sStyleHidden_telefono_empresa = '';
   if (isset($this->nmgp_cmp_hidden['telefono_empresa']) && $this->nmgp_cmp_hidden['telefono_empresa'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['telefono_empresa']);
       $sStyleHidden_telefono_empresa = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_telefono_empresa = 'display: none;';
   $sStyleReadInp_telefono_empresa = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['telefono_empresa']) && $this->nmgp_cmp_readonly['telefono_empresa'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['telefono_empresa']);
       $sStyleReadLab_telefono_empresa = '';
       $sStyleReadInp_telefono_empresa = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['telefono_empresa']) && $this->nmgp_cmp_hidden['telefono_empresa'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="telefono_empresa" value="<?php echo $this->form_encode_input($telefono_empresa) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_telefono_empresa_line" id="hidden_field_data_telefono_empresa" style="<?php echo $sStyleHidden_telefono_empresa; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_telefono_empresa_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_telefono_empresa_label" style=""><span id="id_label_telefono_empresa"><?php echo $this->nm_new_label['telefono_empresa']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["telefono_empresa"]) &&  $this->nmgp_cmp_readonly["telefono_empresa"] == "on") { 

 ?>
<input type="hidden" name="telefono_empresa" value="<?php echo $this->form_encode_input($telefono_empresa) . "\">" . $telefono_empresa . ""; ?>
<?php } else { ?>
<span id="id_read_on_telefono_empresa" class="sc-ui-readonly-telefono_empresa css_telefono_empresa_line" style="<?php echo $sStyleReadLab_telefono_empresa; ?>"><?php echo $this->form_format_readonly("telefono_empresa", $this->form_encode_input($this->telefono_empresa)); ?></span><span id="id_read_off_telefono_empresa" class="css_read_off_telefono_empresa<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_telefono_empresa; ?>">
 <input class="sc-js-input scFormObjectOdd css_telefono_empresa_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_telefono_empresa" type=text name="telefono_empresa" value="<?php echo $this->form_encode_input($telefono_empresa) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=45"; } ?> maxlength=45 alt="{datatype: 'text', maxLength: 45, allowedChars: '<?php echo $this->allowedCharsCharset("") ?>', lettersCase: '', enterTab: true, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_telefono_empresa_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_telefono_empresa_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php $sStyleHidden_correo_contacto_dumb = ('' == $sStyleHidden_correo_contacto) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_correo_contacto_dumb" style="<?php echo $sStyleHidden_correo_contacto_dumb; ?>"></TD>
<?php $sStyleHidden_telefono_empresa_dumb = ('' == $sStyleHidden_telefono_empresa) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_telefono_empresa_dumb" style="<?php echo $sStyleHidden_telefono_empresa_dumb; ?>"></TD>
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['representante_legal']))
    {
        $this->nm_new_label['representante_legal'] = "Representante legal";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $representante_legal = $this->representante_legal;
   $sStyleHidden_representante_legal = '';
   if (isset($this->nmgp_cmp_hidden['representante_legal']) && $this->nmgp_cmp_hidden['representante_legal'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['representante_legal']);
       $sStyleHidden_representante_legal = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_representante_legal = 'display: none;';
   $sStyleReadInp_representante_legal = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['representante_legal']) && $this->nmgp_cmp_readonly['representante_legal'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['representante_legal']);
       $sStyleReadLab_representante_legal = '';
       $sStyleReadInp_representante_legal = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['representante_legal']) && $this->nmgp_cmp_hidden['representante_legal'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="representante_legal" value="<?php echo $this->form_encode_input($representante_legal) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_representante_legal_line" id="hidden_field_data_representante_legal" style="<?php echo $sStyleHidden_representante_legal; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_representante_legal_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_representante_legal_label" style=""><span id="id_label_representante_legal"><?php echo $this->nm_new_label['representante_legal']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["representante_legal"]) &&  $this->nmgp_cmp_readonly["representante_legal"] == "on") { 

 ?>
<input type="hidden" name="representante_legal" value="<?php echo $this->form_encode_input($representante_legal) . "\">" . $representante_legal . ""; ?>
<?php } else { ?>
<span id="id_read_on_representante_legal" class="sc-ui-readonly-representante_legal css_representante_legal_line" style="<?php echo $sStyleReadLab_representante_legal; ?>"><?php echo $this->form_format_readonly("representante_legal", $this->form_encode_input($this->representante_legal)); ?></span><span id="id_read_off_representante_legal" class="css_read_off_representante_legal<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_representante_legal; ?>">
 <input class="sc-js-input scFormObjectOdd css_representante_legal_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_representante_legal" type=text name="representante_legal" value="<?php echo $this->form_encode_input($representante_legal) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=45"; } ?> maxlength=150 alt="{datatype: 'text', maxLength: 150, allowedChars: '<?php echo $this->allowedCharsCharset("") ?>', lettersCase: '', enterTab: true, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_representante_legal_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_representante_legal_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>

   <?php
   if (!isset($this->nm_new_label['regimen']))
   {
       $this->nm_new_label['regimen'] = "Régimen tributario";
   }
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $regimen = $this->regimen;
   $sStyleHidden_regimen = '';
   if (isset($this->nmgp_cmp_hidden['regimen']) && $this->nmgp_cmp_hidden['regimen'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['regimen']);
       $sStyleHidden_regimen = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_regimen = 'display: none;';
   $sStyleReadInp_regimen = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['regimen']) && $this->nmgp_cmp_readonly['regimen'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['regimen']);
       $sStyleReadLab_regimen = '';
       $sStyleReadInp_regimen = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['regimen']) && $this->nmgp_cmp_hidden['regimen'] == 'off') { $sc_hidden_yes++; ?>
<input type=hidden name="regimen" value="<?php echo $this->form_encode_input($this->regimen) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_regimen_line" id="hidden_field_data_regimen" style="<?php echo $sStyleHidden_regimen; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_regimen_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_regimen_label" style=""><span id="id_label_regimen"><?php echo $this->nm_new_label['regimen']; ?></span><?php if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_suppliers']['php_cmp_required']['regimen']) || $_SESSION['sc_session'][$this->Ini->sc_page]['form_suppliers']['php_cmp_required']['regimen'] == "on") { ?> <span class="scFormRequiredOdd">*</span> <?php }?></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["regimen"]) &&  $this->nmgp_cmp_readonly["regimen"] == "on") { 
 
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_suppliers']['Lookup_regimen']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_suppliers']['Lookup_regimen'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_suppliers']['Lookup_regimen']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_suppliers']['Lookup_regimen'] = array(); 
}
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_suppliers']['Lookup_regimen']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_suppliers']['Lookup_regimen'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_suppliers']['Lookup_regimen']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_suppliers']['Lookup_regimen'] = array(); 
    }

   $old_value_fecha = $this->fecha;
   $old_value_pais = $this->pais;
   $old_value_departamento = $this->departamento;
   $old_value_municipio = $this->municipio;
   $old_value_actividad_ciiu = $this->actividad_ciiu;
   $old_value_porce_ventas = $this->porce_ventas;
   $old_value_tiempoentrega = $this->tiempoentrega;
   $old_value_cupo_credito = $this->cupo_credito;
   $old_value_termino_pago = $this->termino_pago;
   $old_value_dsctopronto = $this->dsctopronto;
   $old_value_tiempocompra = $this->tiempocompra;
   $old_value_proveedores_aiu = $this->proveedores_aiu;
   $old_value_calificacion = $this->calificacion;
   $old_value_asesor_ventas = $this->asesor_ventas;
   $this->nm_tira_formatacao();
   $this->nm_converte_datas(false);


   $unformatted_value_fecha = $this->fecha;
   $unformatted_value_pais = $this->pais;
   $unformatted_value_departamento = $this->departamento;
   $unformatted_value_municipio = $this->municipio;
   $unformatted_value_actividad_ciiu = $this->actividad_ciiu;
   $unformatted_value_porce_ventas = $this->porce_ventas;
   $unformatted_value_tiempoentrega = $this->tiempoentrega;
   $unformatted_value_cupo_credito = $this->cupo_credito;
   $unformatted_value_termino_pago = $this->termino_pago;
   $unformatted_value_dsctopronto = $this->dsctopronto;
   $unformatted_value_tiempocompra = $this->tiempocompra;
   $unformatted_value_proveedores_aiu = $this->proveedores_aiu;
   $unformatted_value_calificacion = $this->calificacion;
   $unformatted_value_asesor_ventas = $this->asesor_ventas;

   $estado_val_str = "";
   if (!empty($this->estado))
   {
       if (is_array($this->estado))
       {
           $Tmp_array = $this->estado;
       }
       else
       {
           $Tmp_array = explode(";", $this->estado);
       }
       $estado_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $estado_val_str)
          {
             $estado_val_str .= ", ";
          }
          $estado_val_str .= $Tmp_val_cmp;
       }
   }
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
   $actualiza_lista_val_str = "";
   if (!empty($this->actualiza_lista))
   {
       if (is_array($this->actualiza_lista))
       {
           $Tmp_array = $this->actualiza_lista;
       }
       else
       {
           $Tmp_array = explode(";", $this->actualiza_lista);
       }
       $actualiza_lista_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $actualiza_lista_val_str)
          {
             $actualiza_lista_val_str .= ", ";
          }
          $actualiza_lista_val_str .= $Tmp_val_cmp;
       }
   }
   $back_order_val_str = "";
   if (!empty($this->back_order))
   {
       if (is_array($this->back_order))
       {
           $Tmp_array = $this->back_order;
       }
       else
       {
           $Tmp_array = explode(";", $this->back_order);
       }
       $back_order_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $back_order_val_str)
          {
             $back_order_val_str .= ", ";
          }
          $back_order_val_str .= $Tmp_val_cmp;
       }
   }
   $tiene_eventos_recepcion_val_str = "";
   if (!empty($this->tiene_eventos_recepcion))
   {
       if (is_array($this->tiene_eventos_recepcion))
       {
           $Tmp_array = $this->tiene_eventos_recepcion;
       }
       else
       {
           $Tmp_array = explode(";", $this->tiene_eventos_recepcion);
       }
       $tiene_eventos_recepcion_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $tiene_eventos_recepcion_val_str)
          {
             $tiene_eventos_recepcion_val_str .= ", ";
          }
          $tiene_eventos_recepcion_val_str .= $Tmp_val_cmp;
       }
   }
   $declarante_val_str = "";
   if (!empty($this->declarante))
   {
       if (is_array($this->declarante))
       {
           $Tmp_array = $this->declarante;
       }
       else
       {
           $Tmp_array = explode(";", $this->declarante);
       }
       $declarante_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $declarante_val_str)
          {
             $declarante_val_str .= ", ";
          }
          $declarante_val_str .= $Tmp_val_cmp;
       }
   }
   $nm_comando = "SELECT id, descripcion  FROM regimen  ORDER BY descripcion";

   $this->fecha = $old_value_fecha;
   $this->pais = $old_value_pais;
   $this->departamento = $old_value_departamento;
   $this->municipio = $old_value_municipio;
   $this->actividad_ciiu = $old_value_actividad_ciiu;
   $this->porce_ventas = $old_value_porce_ventas;
   $this->tiempoentrega = $old_value_tiempoentrega;
   $this->cupo_credito = $old_value_cupo_credito;
   $this->termino_pago = $old_value_termino_pago;
   $this->dsctopronto = $old_value_dsctopronto;
   $this->tiempocompra = $old_value_tiempocompra;
   $this->proveedores_aiu = $old_value_proveedores_aiu;
   $this->calificacion = $old_value_calificacion;
   $this->asesor_ventas = $old_value_asesor_ventas;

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
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_suppliers']['Lookup_regimen'][] = $rs->fields[0];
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
   $regimen_look = ""; 
   $todox = str_replace("?#?@?#?", "?#?@ ?#?", trim($nmgp_def_dados)) ; 
   $todo  = explode("?@?", $todox) ; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->regimen_1))
          {
              foreach ($this->regimen_1 as $tmp_regimen)
              {
                  if (trim($tmp_regimen) === trim($cadaselect[1])) { $regimen_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->regimen) === trim($cadaselect[1])) { $regimen_look .= $cadaselect[0]; } 
          $x++; 
   }

?>
<input type="hidden" name="regimen" value="<?php echo $this->form_encode_input($regimen) . "\">" . $regimen_look . ""; ?>
<?php } else { ?>
<?php
   $todo = $this->Form_lookup_regimen();
   $x = 0 ; 
   $regimen_look = ""; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->regimen_1))
          {
              foreach ($this->regimen_1 as $tmp_regimen)
              {
                  if (trim($tmp_regimen) === trim($cadaselect[1])) { $regimen_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->regimen) === trim($cadaselect[1])) { $regimen_look .= $cadaselect[0]; } 
          $x++; 
   }
          if (empty($regimen_look))
          {
              $regimen_look = $this->regimen;
          }
   $x = 0; 
   echo "<span id=\"id_read_on_regimen\" class=\"css_regimen_line\" style=\"" .  $sStyleReadLab_regimen . "\">" . $this->form_format_readonly("regimen", $this->form_encode_input($regimen_look)) . "</span><span id=\"id_read_off_regimen\" class=\"css_read_off_regimen" . $this->classes_100perc_fields['span_input'] . "\" style=\"white-space: nowrap; " . $sStyleReadInp_regimen . "\">";
   echo " <span id=\"idAjaxSelect_regimen\" class=\"" . $this->classes_100perc_fields['span_select'] . "\"><select class=\"sc-js-input scFormObjectOdd css_regimen_obj" . $this->classes_100perc_fields['input'] . "\" style=\"\" id=\"id_sc_field_regimen\" name=\"regimen\" size=\"1\" alt=\"{type: 'select', enterTab: true}\">" ; 
   echo "\r" ; 
   $_SESSION['sc_session'][$this->Ini->sc_page]['form_suppliers']['Lookup_regimen'][] = ''; 
   echo "  <option value=\"\">" . str_replace("<", "&lt;"," ") . "</option>" ; 
   while (!empty($todo[$x]) && !$nm_nao_carga) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          echo "  <option value=\"$cadaselect[1]\"" ; 
          if (trim($this->regimen) === trim($cadaselect[1])) 
          {
              echo " selected" ; 
          }
          if (strtoupper($cadaselect[2]) == "S") 
          {
              if (empty($this->regimen)) 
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
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_regimen_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_regimen_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php $sStyleHidden_representante_legal_dumb = ('' == $sStyleHidden_representante_legal) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_representante_legal_dumb" style="<?php echo $sStyleHidden_representante_legal_dumb; ?>"></TD>
<?php $sStyleHidden_regimen_dumb = ('' == $sStyleHidden_regimen) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_regimen_dumb" style="<?php echo $sStyleHidden_regimen_dumb; ?>"></TD>
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['pagina_web']))
    {
        $this->nm_new_label['pagina_web'] = "Pagina Web";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $pagina_web = $this->pagina_web;
   $sStyleHidden_pagina_web = '';
   if (isset($this->nmgp_cmp_hidden['pagina_web']) && $this->nmgp_cmp_hidden['pagina_web'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['pagina_web']);
       $sStyleHidden_pagina_web = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_pagina_web = 'display: none;';
   $sStyleReadInp_pagina_web = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['pagina_web']) && $this->nmgp_cmp_readonly['pagina_web'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['pagina_web']);
       $sStyleReadLab_pagina_web = '';
       $sStyleReadInp_pagina_web = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['pagina_web']) && $this->nmgp_cmp_hidden['pagina_web'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="pagina_web" value="<?php echo $this->form_encode_input($pagina_web) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_pagina_web_line" id="hidden_field_data_pagina_web" style="<?php echo $sStyleHidden_pagina_web; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_pagina_web_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_pagina_web_label" style=""><span id="id_label_pagina_web"><?php echo $this->nm_new_label['pagina_web']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["pagina_web"]) &&  $this->nmgp_cmp_readonly["pagina_web"] == "on") { 

 ?>
<input type="hidden" name="pagina_web" value="<?php echo $this->form_encode_input($pagina_web) . "\">" . $pagina_web . ""; ?>
<?php } else { ?>
<span id="id_read_on_pagina_web" class="sc-ui-readonly-pagina_web css_pagina_web_line" style="<?php echo $sStyleReadLab_pagina_web; ?>"><?php echo $this->form_format_readonly("pagina_web", $this->form_encode_input($this->pagina_web)); ?></span><span id="id_read_off_pagina_web" class="css_read_off_pagina_web<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_pagina_web; ?>">
 <input class="sc-js-input scFormObjectOdd css_pagina_web_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_pagina_web" type=text name="pagina_web" value="<?php echo $this->form_encode_input($pagina_web) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=45"; } ?> maxlength=45 alt="{enterTab: true, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" >&nbsp;<?php echo nmButtonOutput($this->arr_buttons, "blink", "window.open(nm_link_url(document.F1.pagina_web.value), '_blank')", "window.open(nm_link_url(document.F1.pagina_web.value), '_blank')", "pagina_web_url", "", "", "", "", "", "", $this->Ini->path_botoes, "", "", "", "", "");?>

</span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_pagina_web_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_pagina_web_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>

   <?php
    if (!isset($this->nm_new_label['actividad_ciiu']))
    {
        $this->nm_new_label['actividad_ciiu'] = "Actividad económica CIIU";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $actividad_ciiu = $this->actividad_ciiu;
   $sStyleHidden_actividad_ciiu = '';
   if (isset($this->nmgp_cmp_hidden['actividad_ciiu']) && $this->nmgp_cmp_hidden['actividad_ciiu'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['actividad_ciiu']);
       $sStyleHidden_actividad_ciiu = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_actividad_ciiu = 'display: none;';
   $sStyleReadInp_actividad_ciiu = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['actividad_ciiu']) && $this->nmgp_cmp_readonly['actividad_ciiu'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['actividad_ciiu']);
       $sStyleReadLab_actividad_ciiu = '';
       $sStyleReadInp_actividad_ciiu = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['actividad_ciiu']) && $this->nmgp_cmp_hidden['actividad_ciiu'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="actividad_ciiu" value="<?php echo $this->form_encode_input($actividad_ciiu) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_actividad_ciiu_line" id="hidden_field_data_actividad_ciiu" style="<?php echo $sStyleHidden_actividad_ciiu; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_actividad_ciiu_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_actividad_ciiu_label" style=""><span id="id_label_actividad_ciiu"><?php echo $this->nm_new_label['actividad_ciiu']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["actividad_ciiu"]) &&  $this->nmgp_cmp_readonly["actividad_ciiu"] == "on") { 

 ?>
<input type="hidden" name="actividad_ciiu" value="<?php echo $this->form_encode_input($actividad_ciiu) . "\">" . $actividad_ciiu . ""; ?>
<?php } else { ?>

<?php
$aRecData['actividad_ciiu'] = $this->actividad_ciiu;
$aLookup = array();
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_suppliers']['Lookup_actividad_ciiu']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_suppliers']['Lookup_actividad_ciiu'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_suppliers']['Lookup_actividad_ciiu']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_suppliers']['Lookup_actividad_ciiu'] = array(); 
    }

   $old_value_fecha = $this->fecha;
   $old_value_pais = $this->pais;
   $old_value_departamento = $this->departamento;
   $old_value_municipio = $this->municipio;
   $old_value_actividad_ciiu = $this->actividad_ciiu;
   $old_value_porce_ventas = $this->porce_ventas;
   $old_value_tiempoentrega = $this->tiempoentrega;
   $old_value_cupo_credito = $this->cupo_credito;
   $old_value_termino_pago = $this->termino_pago;
   $old_value_dsctopronto = $this->dsctopronto;
   $old_value_tiempocompra = $this->tiempocompra;
   $old_value_proveedores_aiu = $this->proveedores_aiu;
   $old_value_calificacion = $this->calificacion;
   $old_value_asesor_ventas = $this->asesor_ventas;
   $this->nm_tira_formatacao();
   $this->nm_converte_datas(false);

   $this->nm_clear_val("actividad_ciiu");

   $unformatted_value_fecha = $this->fecha;
   $unformatted_value_pais = $this->pais;
   $unformatted_value_departamento = $this->departamento;
   $unformatted_value_municipio = $this->municipio;
   $unformatted_value_actividad_ciiu = $this->actividad_ciiu;
   $unformatted_value_porce_ventas = $this->porce_ventas;
   $unformatted_value_tiempoentrega = $this->tiempoentrega;
   $unformatted_value_cupo_credito = $this->cupo_credito;
   $unformatted_value_termino_pago = $this->termino_pago;
   $unformatted_value_dsctopronto = $this->dsctopronto;
   $unformatted_value_tiempocompra = $this->tiempocompra;
   $unformatted_value_proveedores_aiu = $this->proveedores_aiu;
   $unformatted_value_calificacion = $this->calificacion;
   $unformatted_value_asesor_ventas = $this->asesor_ventas;

   $estado_val_str = "";
   if (!empty($this->estado))
   {
       if (is_array($this->estado))
       {
           $Tmp_array = $this->estado;
       }
       else
       {
           $Tmp_array = explode(";", $this->estado);
       }
       $estado_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $estado_val_str)
          {
             $estado_val_str .= ", ";
          }
          $estado_val_str .= $Tmp_val_cmp;
       }
   }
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
   $actualiza_lista_val_str = "";
   if (!empty($this->actualiza_lista))
   {
       if (is_array($this->actualiza_lista))
       {
           $Tmp_array = $this->actualiza_lista;
       }
       else
       {
           $Tmp_array = explode(";", $this->actualiza_lista);
       }
       $actualiza_lista_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $actualiza_lista_val_str)
          {
             $actualiza_lista_val_str .= ", ";
          }
          $actualiza_lista_val_str .= $Tmp_val_cmp;
       }
   }
   $back_order_val_str = "";
   if (!empty($this->back_order))
   {
       if (is_array($this->back_order))
       {
           $Tmp_array = $this->back_order;
       }
       else
       {
           $Tmp_array = explode(";", $this->back_order);
       }
       $back_order_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $back_order_val_str)
          {
             $back_order_val_str .= ", ";
          }
          $back_order_val_str .= $Tmp_val_cmp;
       }
   }
   $tiene_eventos_recepcion_val_str = "";
   if (!empty($this->tiene_eventos_recepcion))
   {
       if (is_array($this->tiene_eventos_recepcion))
       {
           $Tmp_array = $this->tiene_eventos_recepcion;
       }
       else
       {
           $Tmp_array = explode(";", $this->tiene_eventos_recepcion);
       }
       $tiene_eventos_recepcion_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $tiene_eventos_recepcion_val_str)
          {
             $tiene_eventos_recepcion_val_str .= ", ";
          }
          $tiene_eventos_recepcion_val_str .= $Tmp_val_cmp;
       }
   }
   $declarante_val_str = "";
   if (!empty($this->declarante))
   {
       if (is_array($this->declarante))
       {
           $Tmp_array = $this->declarante;
       }
       else
       {
           $Tmp_array = explode(";", $this->declarante);
       }
       $declarante_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $declarante_val_str)
          {
             $declarante_val_str .= ", ";
          }
          $declarante_val_str .= $Tmp_val_cmp;
       }
   }
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_sybase))
   {
       $nm_comando = "SELECT idactividad, codigo_ciiu + ' ' + descripcion_ciiu FROM actividad_economica WHERE idactividad = " . substr($this->Db->qstr($this->actividad_ciiu), 1, -1) . " ORDER BY codigo_ciiu, descripcion_ciiu";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mysql))
   {
       $nm_comando = "SELECT idactividad, concat(codigo_ciiu,' ', descripcion_ciiu) FROM actividad_economica WHERE idactividad = " . substr($this->Db->qstr($this->actividad_ciiu), 1, -1) . " ORDER BY codigo_ciiu, descripcion_ciiu";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))
   {
       $nm_comando = "SELECT idactividad, codigo_ciiu&' '&descripcion_ciiu FROM actividad_economica WHERE idactividad = " . substr($this->Db->qstr($this->actividad_ciiu), 1, -1) . " ORDER BY codigo_ciiu, descripcion_ciiu";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_postgres))
   {
       $nm_comando = "SELECT idactividad, codigo_ciiu||' '||descripcion_ciiu FROM actividad_economica WHERE idactividad = " . substr($this->Db->qstr($this->actividad_ciiu), 1, -1) . " ORDER BY codigo_ciiu, descripcion_ciiu";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
   {
       $nm_comando = "SELECT idactividad, codigo_ciiu + ' ' + descripcion_ciiu FROM actividad_economica WHERE idactividad = " . substr($this->Db->qstr($this->actividad_ciiu), 1, -1) . " ORDER BY codigo_ciiu, descripcion_ciiu";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_db2))
   {
       $nm_comando = "SELECT idactividad, codigo_ciiu||' '||descripcion_ciiu FROM actividad_economica WHERE idactividad = " . substr($this->Db->qstr($this->actividad_ciiu), 1, -1) . " ORDER BY codigo_ciiu, descripcion_ciiu";
   }
   else
   {
       $nm_comando = "SELECT idactividad, codigo_ciiu||' '||descripcion_ciiu FROM actividad_economica WHERE idactividad = " . substr($this->Db->qstr($this->actividad_ciiu), 1, -1) . " ORDER BY codigo_ciiu, descripcion_ciiu";
   }

   $this->fecha = $old_value_fecha;
   $this->pais = $old_value_pais;
   $this->departamento = $old_value_departamento;
   $this->municipio = $old_value_municipio;
   $this->actividad_ciiu = $old_value_actividad_ciiu;
   $this->porce_ventas = $old_value_porce_ventas;
   $this->tiempoentrega = $old_value_tiempoentrega;
   $this->cupo_credito = $old_value_cupo_credito;
   $this->termino_pago = $old_value_termino_pago;
   $this->dsctopronto = $old_value_dsctopronto;
   $this->tiempocompra = $old_value_tiempocompra;
   $this->proveedores_aiu = $old_value_proveedores_aiu;
   $this->calificacion = $old_value_calificacion;
   $this->asesor_ventas = $old_value_asesor_ventas;

   if ('' != $this->actividad_ciiu && '' != $this->actividad_ciiu && '' != $this->actividad_ciiu && '' != $this->actividad_ciiu && '' != $this->actividad_ciiu && '' != $this->actividad_ciiu && '' != $this->actividad_ciiu)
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
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_suppliers']['Lookup_actividad_ciiu'][] = $rs->fields[0];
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
$sAutocompValue = (isset($aLookup[0][$unformatted_value_actividad_ciiu])) ? $aLookup[0][$unformatted_value_actividad_ciiu] : $this->actividad_ciiu;
$actividad_ciiu_look = (isset($aLookup[0][$unformatted_value_actividad_ciiu])) ? $aLookup[0][$unformatted_value_actividad_ciiu] : $this->actividad_ciiu;
?>
<span id="id_read_on_actividad_ciiu" class="sc-ui-readonly-actividad_ciiu css_actividad_ciiu_line" style="<?php echo $sStyleReadLab_actividad_ciiu; ?>"><?php echo $this->form_format_readonly("actividad_ciiu", str_replace("<", "&lt;", $actividad_ciiu_look)); ?></span><span id="id_read_off_actividad_ciiu" class="css_read_off_actividad_ciiu<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_actividad_ciiu; ?>">
 <input class="sc-js-input scFormObjectOdd css_actividad_ciiu_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="display: none;" id="id_sc_field_actividad_ciiu" type=text name="actividad_ciiu" value="<?php echo $this->form_encode_input($actividad_ciiu) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=11"; } ?> style="display: none" alt="{datatype: 'integer', maxLength: 11, thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['actividad_ciiu']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['actividad_ciiu']['symbol_fmt']; ?>, allowNegative: false, onlyNegative: false, negativePos: <?php echo (4 == $this->field_config['actividad_ciiu']['format_neg'] ? "'suffix'" : "'prefix'") ?>, enterTab: true, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" >
<?php
$aRecData['actividad_ciiu'] = $this->actividad_ciiu;
$aLookup = array();
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_suppliers']['Lookup_actividad_ciiu']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_suppliers']['Lookup_actividad_ciiu'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_suppliers']['Lookup_actividad_ciiu']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_suppliers']['Lookup_actividad_ciiu'] = array(); 
    }

   $old_value_fecha = $this->fecha;
   $old_value_pais = $this->pais;
   $old_value_departamento = $this->departamento;
   $old_value_municipio = $this->municipio;
   $old_value_actividad_ciiu = $this->actividad_ciiu;
   $old_value_porce_ventas = $this->porce_ventas;
   $old_value_tiempoentrega = $this->tiempoentrega;
   $old_value_cupo_credito = $this->cupo_credito;
   $old_value_termino_pago = $this->termino_pago;
   $old_value_dsctopronto = $this->dsctopronto;
   $old_value_tiempocompra = $this->tiempocompra;
   $old_value_proveedores_aiu = $this->proveedores_aiu;
   $old_value_calificacion = $this->calificacion;
   $old_value_asesor_ventas = $this->asesor_ventas;
   $this->nm_tira_formatacao();
   $this->nm_converte_datas(false);

   $this->nm_clear_val("actividad_ciiu");

   $unformatted_value_fecha = $this->fecha;
   $unformatted_value_pais = $this->pais;
   $unformatted_value_departamento = $this->departamento;
   $unformatted_value_municipio = $this->municipio;
   $unformatted_value_actividad_ciiu = $this->actividad_ciiu;
   $unformatted_value_porce_ventas = $this->porce_ventas;
   $unformatted_value_tiempoentrega = $this->tiempoentrega;
   $unformatted_value_cupo_credito = $this->cupo_credito;
   $unformatted_value_termino_pago = $this->termino_pago;
   $unformatted_value_dsctopronto = $this->dsctopronto;
   $unformatted_value_tiempocompra = $this->tiempocompra;
   $unformatted_value_proveedores_aiu = $this->proveedores_aiu;
   $unformatted_value_calificacion = $this->calificacion;
   $unformatted_value_asesor_ventas = $this->asesor_ventas;

   $estado_val_str = "";
   if (!empty($this->estado))
   {
       if (is_array($this->estado))
       {
           $Tmp_array = $this->estado;
       }
       else
       {
           $Tmp_array = explode(";", $this->estado);
       }
       $estado_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $estado_val_str)
          {
             $estado_val_str .= ", ";
          }
          $estado_val_str .= $Tmp_val_cmp;
       }
   }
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
   $actualiza_lista_val_str = "";
   if (!empty($this->actualiza_lista))
   {
       if (is_array($this->actualiza_lista))
       {
           $Tmp_array = $this->actualiza_lista;
       }
       else
       {
           $Tmp_array = explode(";", $this->actualiza_lista);
       }
       $actualiza_lista_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $actualiza_lista_val_str)
          {
             $actualiza_lista_val_str .= ", ";
          }
          $actualiza_lista_val_str .= $Tmp_val_cmp;
       }
   }
   $back_order_val_str = "";
   if (!empty($this->back_order))
   {
       if (is_array($this->back_order))
       {
           $Tmp_array = $this->back_order;
       }
       else
       {
           $Tmp_array = explode(";", $this->back_order);
       }
       $back_order_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $back_order_val_str)
          {
             $back_order_val_str .= ", ";
          }
          $back_order_val_str .= $Tmp_val_cmp;
       }
   }
   $tiene_eventos_recepcion_val_str = "";
   if (!empty($this->tiene_eventos_recepcion))
   {
       if (is_array($this->tiene_eventos_recepcion))
       {
           $Tmp_array = $this->tiene_eventos_recepcion;
       }
       else
       {
           $Tmp_array = explode(";", $this->tiene_eventos_recepcion);
       }
       $tiene_eventos_recepcion_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $tiene_eventos_recepcion_val_str)
          {
             $tiene_eventos_recepcion_val_str .= ", ";
          }
          $tiene_eventos_recepcion_val_str .= $Tmp_val_cmp;
       }
   }
   $declarante_val_str = "";
   if (!empty($this->declarante))
   {
       if (is_array($this->declarante))
       {
           $Tmp_array = $this->declarante;
       }
       else
       {
           $Tmp_array = explode(";", $this->declarante);
       }
       $declarante_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $declarante_val_str)
          {
             $declarante_val_str .= ", ";
          }
          $declarante_val_str .= $Tmp_val_cmp;
       }
   }
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_sybase))
   {
       $nm_comando = "SELECT idactividad, codigo_ciiu + ' ' + descripcion_ciiu FROM actividad_economica WHERE idactividad = " . substr($this->Db->qstr($this->actividad_ciiu), 1, -1) . " ORDER BY codigo_ciiu, descripcion_ciiu";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mysql))
   {
       $nm_comando = "SELECT idactividad, concat(codigo_ciiu,' ', descripcion_ciiu) FROM actividad_economica WHERE idactividad = " . substr($this->Db->qstr($this->actividad_ciiu), 1, -1) . " ORDER BY codigo_ciiu, descripcion_ciiu";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))
   {
       $nm_comando = "SELECT idactividad, codigo_ciiu&' '&descripcion_ciiu FROM actividad_economica WHERE idactividad = " . substr($this->Db->qstr($this->actividad_ciiu), 1, -1) . " ORDER BY codigo_ciiu, descripcion_ciiu";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_postgres))
   {
       $nm_comando = "SELECT idactividad, codigo_ciiu||' '||descripcion_ciiu FROM actividad_economica WHERE idactividad = " . substr($this->Db->qstr($this->actividad_ciiu), 1, -1) . " ORDER BY codigo_ciiu, descripcion_ciiu";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
   {
       $nm_comando = "SELECT idactividad, codigo_ciiu + ' ' + descripcion_ciiu FROM actividad_economica WHERE idactividad = " . substr($this->Db->qstr($this->actividad_ciiu), 1, -1) . " ORDER BY codigo_ciiu, descripcion_ciiu";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_db2))
   {
       $nm_comando = "SELECT idactividad, codigo_ciiu||' '||descripcion_ciiu FROM actividad_economica WHERE idactividad = " . substr($this->Db->qstr($this->actividad_ciiu), 1, -1) . " ORDER BY codigo_ciiu, descripcion_ciiu";
   }
   else
   {
       $nm_comando = "SELECT idactividad, codigo_ciiu||' '||descripcion_ciiu FROM actividad_economica WHERE idactividad = " . substr($this->Db->qstr($this->actividad_ciiu), 1, -1) . " ORDER BY codigo_ciiu, descripcion_ciiu";
   }

   $this->fecha = $old_value_fecha;
   $this->pais = $old_value_pais;
   $this->departamento = $old_value_departamento;
   $this->municipio = $old_value_municipio;
   $this->actividad_ciiu = $old_value_actividad_ciiu;
   $this->porce_ventas = $old_value_porce_ventas;
   $this->tiempoentrega = $old_value_tiempoentrega;
   $this->cupo_credito = $old_value_cupo_credito;
   $this->termino_pago = $old_value_termino_pago;
   $this->dsctopronto = $old_value_dsctopronto;
   $this->tiempocompra = $old_value_tiempocompra;
   $this->proveedores_aiu = $old_value_proveedores_aiu;
   $this->calificacion = $old_value_calificacion;
   $this->asesor_ventas = $old_value_asesor_ventas;

   if ('' != $this->actividad_ciiu && '' != $this->actividad_ciiu && '' != $this->actividad_ciiu && '' != $this->actividad_ciiu && '' != $this->actividad_ciiu && '' != $this->actividad_ciiu && '' != $this->actividad_ciiu)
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
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_suppliers']['Lookup_actividad_ciiu'][] = $rs->fields[0];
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
$sAutocompValue = (isset($aLookup[0][$unformatted_value_actividad_ciiu])) ? $aLookup[0][$unformatted_value_actividad_ciiu] : '';
$actividad_ciiu_look = (isset($aLookup[0][$unformatted_value_actividad_ciiu])) ? $aLookup[0][$unformatted_value_actividad_ciiu] : '';
?>
<select id="id_ac_actividad_ciiu" class="scFormObjectOdd sc-ui-autocomp-actividad_ciiu css_actividad_ciiu_obj sc-js-input"><?php if ('' != $unformatted_value_actividad_ciiu) { ?><option value="<?php echo $unformatted_value_actividad_ciiu ?>" selected><?php echo $sAutocompValue ?></option><?php } ?></select></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_actividad_ciiu_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_actividad_ciiu_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php $sStyleHidden_pagina_web_dumb = ('' == $sStyleHidden_pagina_web) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_pagina_web_dumb" style="<?php echo $sStyleHidden_pagina_web_dumb; ?>"></TD>
<?php $sStyleHidden_actividad_ciiu_dumb = ('' == $sStyleHidden_actividad_ciiu) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_actividad_ciiu_dumb" style="<?php echo $sStyleHidden_actividad_ciiu_dumb; ?>"></TD>
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['emp_mensajeria']))
    {
        $this->nm_new_label['emp_mensajeria'] = "Empresa de mensajería y transporte?";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $emp_mensajeria = $this->emp_mensajeria;
   $sStyleHidden_emp_mensajeria = '';
   if (isset($this->nmgp_cmp_hidden['emp_mensajeria']) && $this->nmgp_cmp_hidden['emp_mensajeria'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['emp_mensajeria']);
       $sStyleHidden_emp_mensajeria = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_emp_mensajeria = 'display: none;';
   $sStyleReadInp_emp_mensajeria = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['emp_mensajeria']) && $this->nmgp_cmp_readonly['emp_mensajeria'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['emp_mensajeria']);
       $sStyleReadLab_emp_mensajeria = '';
       $sStyleReadInp_emp_mensajeria = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['emp_mensajeria']) && $this->nmgp_cmp_hidden['emp_mensajeria'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="emp_mensajeria" value="<?php echo $this->form_encode_input($emp_mensajeria) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_emp_mensajeria_line" id="hidden_field_data_emp_mensajeria" style="<?php echo $sStyleHidden_emp_mensajeria; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_emp_mensajeria_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_emp_mensajeria_label" style=""><span id="id_label_emp_mensajeria"><?php echo $this->nm_new_label['emp_mensajeria']; ?></span><?php if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_suppliers']['php_cmp_required']['emp_mensajeria']) || $_SESSION['sc_session'][$this->Ini->sc_page]['form_suppliers']['php_cmp_required']['emp_mensajeria'] == "on") { ?> <span class="scFormRequiredOdd">*</span> <?php }?></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["emp_mensajeria"]) &&  $this->nmgp_cmp_readonly["emp_mensajeria"] == "on") { 

 if ("1" == $this->emp_mensajeria) { $emp_mensajeria_look = "SI";} 
 if ("2" == $this->emp_mensajeria) { $emp_mensajeria_look = "NO";} 
?>
<input type="hidden" name="emp_mensajeria" value="<?php echo $this->form_encode_input($emp_mensajeria) . "\">" . $emp_mensajeria_look . ""; ?>
<?php } else { ?>

<?php

 if ("1" == $this->emp_mensajeria) { $emp_mensajeria_look = "SI";} 
 if ("2" == $this->emp_mensajeria) { $emp_mensajeria_look = "NO";} 
?>
<span id="id_read_on_emp_mensajeria"  class="css_emp_mensajeria_line" style="<?php echo $sStyleReadLab_emp_mensajeria; ?>"><?php echo $this->form_format_readonly("emp_mensajeria", $this->form_encode_input($emp_mensajeria_look)); ?></span><span id="id_read_off_emp_mensajeria" class="css_read_off_emp_mensajeria css_emp_mensajeria_line" style="<?php echo $sStyleReadInp_emp_mensajeria; ?>"><div id="idAjaxRadio_emp_mensajeria" style="display: inline-block"  class="css_emp_mensajeria_line">
<TABLE cellspacing=0 cellpadding=0 border=0><TR>
  <TD class="scFormDataFontOdd css_emp_mensajeria_line"><?php $tempOptionId = "id-opt-emp_mensajeria" . $sc_seq_vert . "-1"; ?>
    <input id="<?php echo $tempOptionId ?>"  class="sc-ui-radio-emp_mensajeria sc-ui-radio-emp_mensajeria sc-js-input" type=radio name="emp_mensajeria" value="1"
 alt="{type: 'radio', enterTab: true}"<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_suppliers']['Lookup_emp_mensajeria'][] = '1'; ?>
<?php  if ("1" == $this->emp_mensajeria)  { echo " checked" ;} ?>  onClick="" ><label for="<?php echo $tempOptionId ?>">SI</label></TD>
  <TD class="scFormDataFontOdd css_emp_mensajeria_line"><?php $tempOptionId = "id-opt-emp_mensajeria" . $sc_seq_vert . "-2"; ?>
    <input id="<?php echo $tempOptionId ?>"  class="sc-ui-radio-emp_mensajeria sc-ui-radio-emp_mensajeria sc-js-input" type=radio name="emp_mensajeria" value="2"
 alt="{type: 'radio', enterTab: true}"<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_suppliers']['Lookup_emp_mensajeria'][] = '2'; ?>
<?php  if ("2" == $this->emp_mensajeria)  { echo " checked" ;} ?><?php  if (empty($this->emp_mensajeria)) { echo " checked" ;} ?>  onClick="" ><label for="<?php echo $tempOptionId ?>">NO</label></TD>
</TR></TABLE>
</div>
</span><?php  }?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_emp_mensajeria_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_emp_mensajeria_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>

   <?php
    if (!isset($this->nm_new_label['porce_ventas']))
    {
        $this->nm_new_label['porce_ventas'] = "Comisión x Ventas (%)";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $porce_ventas = $this->porce_ventas;
   $sStyleHidden_porce_ventas = '';
   if (isset($this->nmgp_cmp_hidden['porce_ventas']) && $this->nmgp_cmp_hidden['porce_ventas'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['porce_ventas']);
       $sStyleHidden_porce_ventas = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_porce_ventas = 'display: none;';
   $sStyleReadInp_porce_ventas = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['porce_ventas']) && $this->nmgp_cmp_readonly['porce_ventas'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['porce_ventas']);
       $sStyleReadLab_porce_ventas = '';
       $sStyleReadInp_porce_ventas = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['porce_ventas']) && $this->nmgp_cmp_hidden['porce_ventas'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="porce_ventas" value="<?php echo $this->form_encode_input($porce_ventas) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_porce_ventas_line" id="hidden_field_data_porce_ventas" style="<?php echo $sStyleHidden_porce_ventas; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_porce_ventas_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_porce_ventas_label" style=""><span id="id_label_porce_ventas"><?php echo $this->nm_new_label['porce_ventas']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["porce_ventas"]) &&  $this->nmgp_cmp_readonly["porce_ventas"] == "on") { 

 ?>
<input type="hidden" name="porce_ventas" value="<?php echo $this->form_encode_input($porce_ventas) . "\">" . $porce_ventas . ""; ?>
<?php } else { ?>
<span id="id_read_on_porce_ventas" class="sc-ui-readonly-porce_ventas css_porce_ventas_line" style="<?php echo $sStyleReadLab_porce_ventas; ?>"><?php echo $this->form_format_readonly("porce_ventas", $this->form_encode_input($this->porce_ventas)); ?></span><span id="id_read_off_porce_ventas" class="css_read_off_porce_ventas<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_porce_ventas; ?>">
 <input class="sc-js-input scFormObjectOdd css_porce_ventas_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_porce_ventas" type=text name="porce_ventas" value="<?php echo $this->form_encode_input($porce_ventas) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=11"; } ?> alt="{datatype: 'decimal', maxLength: 11, precision: 2, decimalSep: '<?php echo str_replace("'", "\'", $this->field_config['porce_ventas']['symbol_dec']); ?>', thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['porce_ventas']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['porce_ventas']['symbol_fmt']; ?>, manualDecimals: true, allowNegative: false, onlyNegative: false, negativePos: <?php echo (4 == $this->field_config['porce_ventas']['format_neg'] ? "'suffix'" : "'prefix'") ?>, alignment: 'left', enterTab: true, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_porce_ventas_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_porce_ventas_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php $sStyleHidden_emp_mensajeria_dumb = ('' == $sStyleHidden_emp_mensajeria) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_emp_mensajeria_dumb" style="<?php echo $sStyleHidden_emp_mensajeria_dumb; ?>"></TD>
<?php $sStyleHidden_porce_ventas_dumb = ('' == $sStyleHidden_porce_ventas) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_porce_ventas_dumb" style="<?php echo $sStyleHidden_porce_ventas_dumb; ?>"></TD>
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['usuario']))
    {
        $this->nm_new_label['usuario'] = "Usuario";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $usuario = $this->usuario;
   if (!isset($this->nmgp_cmp_hidden['usuario']))
   {
       $this->nmgp_cmp_hidden['usuario'] = 'off';
   }
   $sStyleHidden_usuario = '';
   if (isset($this->nmgp_cmp_hidden['usuario']) && $this->nmgp_cmp_hidden['usuario'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['usuario']);
       $sStyleHidden_usuario = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_usuario = 'display: none;';
   $sStyleReadInp_usuario = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['usuario']) && $this->nmgp_cmp_readonly['usuario'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['usuario']);
       $sStyleReadLab_usuario = '';
       $sStyleReadInp_usuario = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['usuario']) && $this->nmgp_cmp_hidden['usuario'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="usuario" value="<?php echo $this->form_encode_input($usuario) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_usuario_line" id="hidden_field_data_usuario" style="<?php echo $sStyleHidden_usuario; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_usuario_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_usuario_label" style=""><span id="id_label_usuario"><?php echo $this->nm_new_label['usuario']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["usuario"]) &&  $this->nmgp_cmp_readonly["usuario"] == "on") { 

 ?>
<input type="hidden" name="usuario" value="<?php echo $this->form_encode_input($usuario) . "\">" . $usuario . ""; ?>
<?php } else { ?>
<span id="id_read_on_usuario" class="sc-ui-readonly-usuario css_usuario_line" style="<?php echo $sStyleReadLab_usuario; ?>"><?php echo $this->form_format_readonly("usuario", $this->form_encode_input($this->usuario)); ?></span><span id="id_read_off_usuario" class="css_read_off_usuario<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_usuario; ?>">
 <input class="sc-js-input scFormObjectOdd css_usuario_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_usuario" type=text name="usuario" value="<?php echo $this->form_encode_input($usuario) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=50"; } ?> maxlength=50 alt="{datatype: 'text', maxLength: 50, allowedChars: '<?php echo $this->allowedCharsCharset("") ?>', lettersCase: '', enterTab: true, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_usuario_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_usuario_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>

    <TD class="scFormDataOdd" colspan="1" >&nbsp;</TD>




<?php if ($sc_hidden_yes > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } ?>
   </tr>
</TABLE></div><!-- bloco_f -->
   </td></tr></table>
   </div>
