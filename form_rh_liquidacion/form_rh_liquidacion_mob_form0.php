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
 <TITLE><?php if ('novo' == $this->nmgp_opcao) { echo strip_tags("LIQUIDACION LABORAL"); } else { echo strip_tags("LIQUIDACION LABORAL"); } ?></TITLE>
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
.css_read_off_fecha_proc button {
	background-color: transparent;
	border: 0;
	padding: 0
}
.css_read_off_fecha_ingreso button {
	background-color: transparent;
	border: 0;
	padding: 0
}
.css_read_off_fecha_terminacion button {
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
 if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_liquidacion_mob']['embutida_pdf']))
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
<?php
   include_once("../_lib/css/" . $this->Ini->str_schema_all . "_tab.php");
 }
?>
 <link rel="stylesheet" type="text/css" href="<?php echo $this->Ini->path_link ?>form_rh_liquidacion/form_rh_liquidacion_<?php echo strtolower($_SESSION['scriptcase']['reg_conf']['css_dir']) ?>.css" />

<script>
var scFocusFirstErrorField = false;
var scFocusFirstErrorName  = "<?php echo $this->scFormFocusErrorName; ?>";
</script>

<?php
include_once("form_rh_liquidacion_mob_sajax_js.php");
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
 function nm_marca_check(check_obj, tem_seq)
 {
    seq = 0;
    len_check = document.F1.elements.length;
    if (document.F1.elements[check_obj + "[]"])
    {
        tem_seq = "N";
    }
    else if (document.F1.elements[check_obj + "[0]"])
    {
        tem_seq = "S";
    }
    for (i = 0; i < len_check; i++)
    {
        tst_obj = check_obj + "[]";
        if (tem_seq == "S")
        {
            tst_obj = check_obj + "[" + seq + "]";
        }
        if (document.F1.elements[i].name == tst_obj)
        {
            document.F1.elements[i].checked = true;
            var lcsObjects = $('input[name="' + tst_obj + '"]').parent().find(".lcs_switch");
            if (lcsObjects.length) {
                lcsObjects.lcs_on();
            }
            seq++;
        }
    }
 }
 function nm_limpa_check(check_obj, tem_seq)
 {
    seq = 0;
    len_check = document.F1.elements.length;
    if (document.F1.elements[check_obj + "[]"])
    {
        tem_seq = "N";
    }
    else if (document.F1.elements[check_obj + "[0]"])
    {
        tem_seq = "S";
    }
    for (i = 0; i < len_check; i++)
    {
        tst_obj = check_obj + "[]";
        if (tem_seq == "S")
        {
            tst_obj = check_obj + "[" + seq + "]";
        }
        if (document.F1.elements[i].name == tst_obj)
        {
            document.F1.elements[i].checked = false;
            var lcsObjects = $('input[name="' + tst_obj + '"]').parent().find(".lcs_switch");
            if (lcsObjects.length) {
                lcsObjects.lcs_off();
            }
            seq++;
        }
    }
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
     if (F_name == "prima")
     {
        $('input[name="prima"]').prop("disabled", F_opc);
        if (F_opc == "disabled" || F_opc == true) {
            $('input[name="prima"]').addClass("scFormInputDisabled");
        }
        else {
            $('input[name="prima"]').removeClass("scFormInputDisabled");
        }
     }
     if (F_name == "vacaciones")
     {
        $('input[name="vacaciones"]').prop("disabled", F_opc);
        if (F_opc == "disabled" || F_opc == true) {
            $('input[name="vacaciones"]').addClass("scFormInputDisabled");
        }
        else {
            $('input[name="vacaciones"]').removeClass("scFormInputDisabled");
        }
     }
     if (F_name == "cesantias")
     {
        $('input[name="cesantias"]').prop("disabled", F_opc);
        if (F_opc == "disabled" || F_opc == true) {
            $('input[name="cesantias"]').addClass("scFormInputDisabled");
        }
        else {
            $('input[name="cesantias"]').removeClass("scFormInputDisabled");
        }
     }
     if (F_name == "intereses_cesantias")
     {
        $('input[name="intereses_cesantias"]').prop("disabled", F_opc);
        if (F_opc == "disabled" || F_opc == true) {
            $('input[name="intereses_cesantias"]').addClass("scFormInputDisabled");
        }
        else {
            $('input[name="intereses_cesantias"]').removeClass("scFormInputDisabled");
        }
     }
     if (F_name == "indemnizacion")
     {
        $('input[name="indemnizacion"]').prop("disabled", F_opc);
        if (F_opc == "disabled" || F_opc == true) {
            $('input[name="indemnizacion"]').addClass("scFormInputDisabled");
        }
        else {
            $('input[name="indemnizacion"]').removeClass("scFormInputDisabled");
        }
     }
  }
 } // nm_field_disabled
<?php

include_once('form_rh_liquidacion_mob_jquery.php');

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

  $("#hidden_bloco_3").each(function() {
   $(this.rows[0]).bind("click", {block: this}, toggleBlock)
                  .mouseover(function() { $(this).css("cursor", "pointer"); })
                  .mouseout(function() { $(this).css("cursor", ""); });
  });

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
    "hidden_bloco_3": true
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
    if ("hidden_bloco_4" == block_id) {
      scAjaxDetailHeight("form_rh_liquidacion_novedad", "800");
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


  $(".sc-ui-autocomp-empleado", elem).on("focus", function() {
   var sId = $(this).attr("id").substr(6);
   scEventControl_data[sId]["autocomp"] = true;
  }).on("blur", function() {
   var sId = $(this).attr("id").substr(6), sRow = "empleado" != sId ? sId.substr(8) : "";
   if ("" == $(this).val()) {
    var hasChanged = "" != $("#id_sc_field_" + sId).val();
    $("#id_sc_field_" + sId).val("");
    if (hasChanged) {
     if ('function' == typeof do_ajax_form_rh_liquidacion_mob_event_empleado_onchange) { do_ajax_form_rh_liquidacion_mob_event_empleado_onchange(sRow); }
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
   minLength: 1,
   source: function (request, response) {
    $.ajax({
     url: "form_rh_liquidacion_mob.php",
     dataType: "json",
     data: {
      term: request.term,
      nmgp_opcao: "ajax_autocomp",
      nmgp_parms: "NM_ajax_opcao?#?autocomp_empleado",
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
   change: function (event, ui) {
    var sId = $(this).attr("id").substr(6), sRow = 'empleado' != sId ? sId.substr(8) : '';
    if ("" == $(this).val()) {
     do_ajax_form_rh_liquidacion_mob_event_empleado_onchange(sRow);
    }
   },
   focus: function (event, ui) {
    var sId = $(this).attr("id").substr(6), sRow = 'empleado' != sId ? sId.substr(8) : '';
    $("#id_sc_field_" + sId).val(ui.item.value);
    $(this).val(ui.item.label);
    event.preventDefault();
   },
   select: function (event, ui) {
    var sId = $(this).attr("id").substr(6), sRow = 'empleado' != sId ? sId.substr(8) : '';
    $("#id_sc_field_" + sId).val(ui.item.value);
    $(this).val(ui.item.label);
    do_ajax_form_rh_liquidacion_mob_event_empleado_onchange(sRow);
    event.preventDefault();
    $("#id_sc_field_" + sId).trigger("focus");
   }
  });
  $("#id_ac_empleado", elem).on("focus", function() {
    $("#id_sc_field_empleado").trigger("focus");
  }).on("blur", function() {
    $("#id_sc_field_empleado").trigger("blur");
  });
}
</script>
</HEAD>
<?php
$str_iframe_body = ('F' == $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_liquidacion_mob']['run_iframe'] || 'R' == $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_liquidacion_mob']['run_iframe']) ? 'margin: 2px;' : '';
 if (isset($_SESSION['nm_aba_bg_color']))
 {
     $this->Ini->cor_bg_grid = $_SESSION['nm_aba_bg_color'];
     $this->Ini->img_fun_pag = $_SESSION['nm_aba_bg_img'];
 }
if ($GLOBALS["erro_incl"] == 1)
{
    $this->nmgp_opcao = "novo";
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_liquidacion_mob']['opc_ant'] = "novo";
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_liquidacion_mob']['recarga'] = "novo";
}
if (empty($_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_liquidacion_mob']['recarga']))
{
    $opcao_botoes = $this->nmgp_opcao;
}
else
{
    $opcao_botoes = $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_liquidacion_mob']['recarga'];
}
    $remove_margin = isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_liquidacion_mob']['dashboard_info']['remove_margin']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_liquidacion_mob']['dashboard_info']['remove_margin'] ? 'margin: 0; ' : '';
    $remove_border = '';
    $vertical_center = '';
?>
<body class="scFormPage" style="<?php echo $remove_margin . $str_iframe_body . $vertical_center; ?>">
<?php

if (isset($_SESSION['scriptcase']['form_rh_liquidacion']['error_buffer']) && '' != $_SESSION['scriptcase']['form_rh_liquidacion']['error_buffer'])
{
    echo $_SESSION['scriptcase']['form_rh_liquidacion']['error_buffer'];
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
 include_once("form_rh_liquidacion_mob_js0.php");
?>
<script type="text/javascript"> 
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
               action="form_rh_liquidacion_mob.php" 
               target="_self">
<input type="hidden" name="nmgp_url_saida" value="">
<?php
if ('novo' == $this->nmgp_opcao || 'incluir' == $this->nmgp_opcao)
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_liquidacion_mob']['insert_validation'] = md5(time() . rand(1, 99999));
?>
<input type="hidden" name="nmgp_ins_valid" value="<?php echo $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_liquidacion_mob']['insert_validation']; ?>">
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
<input type="hidden" name="id_liquidacion" value="<?php  echo $this->form_encode_input($this->id_liquidacion) ?>">
<input type="hidden" name="_sc_force_mobile" id="sc-id-mobile-control" value="" />
<?php
$_SESSION['scriptcase']['error_span_title']['form_rh_liquidacion_mob'] = $this->Ini->Error_icon_span;
$_SESSION['scriptcase']['error_icon_title']['form_rh_liquidacion_mob'] = '' != $this->Ini->Err_ico_title ? $this->Ini->path_icones . '/' . $this->Ini->Err_ico_title : '';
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
<table id="main_table_form"  align="center" cellpadding=0 cellspacing=0  width="90%">
 <tr>
  <td>
  <div class="scFormBorder" style="<?php echo (isset($remove_border) ? $remove_border : ''); ?>">
   <table width='100%' cellspacing=0 cellpadding=0>
<?php
  if (!$this->Embutida_call && (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_liquidacion_mob']['mostra_cab']) || $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_liquidacion_mob']['mostra_cab'] != "N") && (!$_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_liquidacion_mob']['dashboard_info']['under_dashboard'] || !$_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_liquidacion_mob']['dashboard_info']['compact_mode'] || $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_liquidacion_mob']['dashboard_info']['maximized']))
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
        	<td id="lin1_col1" class="scFormHeaderFont"><span><?php if ($this->nmgp_opcao == "novo") { echo "LIQUIDACION LABORAL"; } else { echo "LIQUIDACION LABORAL"; } ?></span></td>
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
if (($this->Embutida_form || !$this->Embutida_call || $this->Grid_editavel || $this->Embutida_multi || ($this->Embutida_call && 'on' == $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_liquidacion_mob']['embutida_liga_form_btn_nav'])) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_liquidacion_mob']['run_iframe'] != "F" && $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_liquidacion_mob']['run_iframe'] != "R")
{
?>
    <table style="border-collapse: collapse; border-width: 0px; width: 100%"><tr><td class="scFormToolbar" style="padding: 0px; spacing: 0px">
    <table style="border-collapse: collapse; border-width: 0px; width: 100%">
    <tr> 
     <td nowrap align="left" valign="middle" width="33%" class="scFormToolbarPadding"> 
<?php
}
if (($this->Embutida_form || !$this->Embutida_call || $this->Grid_editavel || $this->Embutida_multi || ($this->Embutida_call && 'on' == $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_liquidacion_mob']['embutida_liga_form_btn_nav'])) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_liquidacion_mob']['run_iframe'] != "F" && $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_liquidacion_mob']['run_iframe'] != "R")
{
    $NM_btn = false;
    if ($opcao_botoes != "novo") {
        $sCondStyle = ($this->nmgp_botoes['delete'] == "on") ? '' : 'display: none;';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "bexcluir", "scBtnFn_sys_format_exc()", "scBtnFn_sys_format_exc()", "sc_b_del_t", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "__NM_HINT__ (Ctrl + Delete)", "sc-unique-btn-15", "", "");?>
 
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
       <?php echo nmButtonOutput($this->arr_buttons, "bnovo", "scBtnFn_sys_format_inc()", "scBtnFn_sys_format_inc()", "sc_b_new_t", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "__NM_HINT__ (Ctrl + Enter)", "sc-unique-btn-16", "", "");?>
 
<?php
        $NM_btn = true;
    }
    if (($opcao_botoes == "novo") && (!$this->Embutida_call || $this->sc_evento == "novo" || $this->sc_evento == "insert" || $this->sc_evento == "incluir")) {
        $sCondStyle = ($this->nmgp_botoes['insert'] == "on") ? '' : 'display: none;';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "bincluir", "scBtnFn_sys_format_inc()", "scBtnFn_sys_format_inc()", "sc_b_ins_t", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "__NM_HINT__ (Ctrl + Enter)", "sc-unique-btn-17", "", "");?>
 
<?php
        $NM_btn = true;
    }
    if (($opcao_botoes == "novo") && (!$this->Embutida_call || $this->sc_evento == "novo" || $this->sc_evento == "insert" || $this->sc_evento == "incluir")) {
        $sCondStyle = ($this->nmgp_botoes['insert'] == "on" && $this->nmgp_botoes['cancel'] == "on") && ($this->nm_flag_saida_novo != "S" || $this->nmgp_botoes['exit'] != "on") ? '' : 'display: none;';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "bcancelar", "scBtnFn_sys_format_cnl()", "scBtnFn_sys_format_cnl()", "sc_b_sai_t", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "__NM_HINT__ (Escape)", "sc-unique-btn-18", "", "");?>
 
<?php
        $NM_btn = true;
    }
    if ($opcao_botoes != "novo") {
        $sCondStyle = ($this->nmgp_botoes['update'] == "on") ? '' : 'display: none;';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "balterar", "scBtnFn_sys_format_alt()", "scBtnFn_sys_format_alt()", "sc_b_upd_t", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "__NM_HINT__ (Ctrl + S)", "sc-unique-btn-19", "", "");?>
 
<?php
        $NM_btn = true;
    }
?> 
     </td> 
     <td nowrap align="right" valign="middle" width="33%" class="scFormToolbarPadding"> 
<?php 
    if (($opcao_botoes != "novo") && ($opcao_botoes != "novo")) {
        $sCondStyle = ($this->nmgp_botoes['fin'] == "on") ? '' : 'display: none;';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "fin", "scBtnFn_fin()", "scBtnFn_fin()", "sc_fin_top", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "", "", "", "");?>
 
<?php
        $NM_btn = true;
    }
    if (($opcao_botoes == "novo") && ($opcao_botoes != "novo")) {
        $sCondStyle = ($this->nmgp_botoes['fin'] == "on") ? '' : 'display: none;';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "fin", "scBtnFn_fin()", "scBtnFn_fin()", "sc_fin_top", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "", "", "", "");?>
 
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
    if (($opcao_botoes == "novo") && (isset($_SESSION['scriptcase']['nm_sc_retorno']) && !empty($_SESSION['scriptcase']['nm_sc_retorno']) && ($nm_apl_dependente != 1 || $this->nm_Start_new) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_liquidacion_mob']['run_iframe'] != "F" && $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_liquidacion_mob']['run_iframe'] != "R") && (!$this->Embutida_call) && ((!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_liquidacion_mob']['dashboard_info']['under_dashboard']) || !$_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_liquidacion_mob']['dashboard_info']['under_dashboard']))) {
        $sCondStyle = (($this->nm_flag_saida_novo == "S" || ($this->nm_Start_new && !$this->aba_iframe)) && $this->nmgp_botoes['exit'] == "on") ? '' : 'display: none;';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "bvoltar", "scBtnFn_sys_format_sai()", "scBtnFn_sys_format_sai()", "sc_b_sai_t", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "", "sc-unique-btn-20", "", "");?>
 
<?php
        $NM_btn = true;
    }
    if (($opcao_botoes == "novo") && (!isset($_SESSION['scriptcase']['nm_sc_retorno']) || empty($_SESSION['scriptcase']['nm_sc_retorno']) || $nm_apl_dependente == 1 || $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_liquidacion_mob']['run_iframe'] == "F" || $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_liquidacion_mob']['run_iframe'] == "R") && (!$this->Embutida_call) && ((!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_liquidacion_mob']['dashboard_info']['under_dashboard']) || !$_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_liquidacion_mob']['dashboard_info']['under_dashboard']))) {
        $sCondStyle = ($this->nm_flag_saida_novo == "S" && $this->nmgp_botoes['exit'] == "on") ? '' : 'display: none;';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "bvoltar", "scBtnFn_sys_format_sai()", "scBtnFn_sys_format_sai()", "sc_b_sai_t", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "", "sc-unique-btn-21", "", "");?>
 
<?php
        $NM_btn = true;
    }
    if (($opcao_botoes != "novo") && (!$this->Embutida_call) && ((!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_liquidacion_mob']['dashboard_info']['under_dashboard']) || !$_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_liquidacion_mob']['dashboard_info']['under_dashboard'] || (isset($this->is_calendar_app) && $this->is_calendar_app)))) {
        $sCondStyle = (isset($_SESSION['scriptcase']['nm_sc_retorno']) && !empty($_SESSION['scriptcase']['nm_sc_retorno']) && $nm_apl_dependente != 1 && $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_liquidacion_mob']['run_iframe'] != "F" && $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_liquidacion_mob']['run_iframe'] != "R" && !$this->aba_iframe && $this->nmgp_botoes['exit'] == "on") ? '' : 'display: none;';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "bsair", "scBtnFn_sys_format_sai()", "scBtnFn_sys_format_sai()", "sc_b_sai_t", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "__NM_HINT__ (Alt + Q)", "sc-unique-btn-22", "", "");?>
 
<?php
        $NM_btn = true;
    }
    if (($opcao_botoes != "novo") && (!$this->Embutida_call) && ((!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_liquidacion_mob']['dashboard_info']['under_dashboard']) || !$_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_liquidacion_mob']['dashboard_info']['under_dashboard'] || (isset($this->is_calendar_app) && $this->is_calendar_app)))) {
        $sCondStyle = (!isset($_SESSION['scriptcase']['nm_sc_retorno']) || empty($_SESSION['scriptcase']['nm_sc_retorno']) || $nm_apl_dependente == 1 || $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_liquidacion_mob']['run_iframe'] == "F" || $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_liquidacion_mob']['run_iframe'] == "R" || $this->aba_iframe || $this->nmgp_botoes['exit'] != "on") && ($_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_liquidacion_mob']['run_iframe'] != "R" && $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_liquidacion_mob']['run_iframe'] != "F" && $this->nmgp_botoes['exit'] == "on") && ($nm_apl_dependente == 1 && $this->nmgp_botoes['exit'] == "on") ? '' : 'display: none;';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "bvoltar", "scBtnFn_sys_format_sai()", "scBtnFn_sys_format_sai()", "sc_b_sai_t", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "", "sc-unique-btn-23", "", "");?>
 
<?php
        $NM_btn = true;
    }
    if (($opcao_botoes != "novo") && (!$this->Embutida_call) && ((!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_liquidacion_mob']['dashboard_info']['under_dashboard']) || !$_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_liquidacion_mob']['dashboard_info']['under_dashboard'] || (isset($this->is_calendar_app) && $this->is_calendar_app)))) {
        $sCondStyle = (!isset($_SESSION['scriptcase']['nm_sc_retorno']) || empty($_SESSION['scriptcase']['nm_sc_retorno']) || $nm_apl_dependente == 1 || $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_liquidacion_mob']['run_iframe'] == "F" || $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_liquidacion_mob']['run_iframe'] == "R" || $this->aba_iframe || $this->nmgp_botoes['exit'] != "on") && ($_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_liquidacion_mob']['run_iframe'] != "R" && $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_liquidacion_mob']['run_iframe'] != "F" && $this->nmgp_botoes['exit'] == "on") && ($nm_apl_dependente != 1 || $this->nmgp_botoes['exit'] != "on") && ((!$this->aba_iframe || $this->is_calendar_app) && $this->nmgp_botoes['exit'] == "on") ? '' : 'display: none;';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "bsair", "scBtnFn_sys_format_sai()", "scBtnFn_sys_format_sai()", "sc_b_sai_t", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "__NM_HINT__ (Alt + Q)", "sc-unique-btn-24", "", "");?>
 
<?php
        $NM_btn = true;
    }
}
if (($this->Embutida_form || !$this->Embutida_call || $this->Grid_editavel || $this->Embutida_multi || ($this->Embutida_call && 'on' == $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_liquidacion_mob']['embutida_liga_form_btn_nav'])) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_liquidacion_mob']['run_iframe'] != "F" && $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_liquidacion_mob']['run_iframe'] != "R")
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
       if (!empty($_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_liquidacion_mob']['where_filter']))
       {
           $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_liquidacion_mob']['empty_filter'] = true;
       }
  }
?>
<script type="text/javascript">
var pag_ativa = "form_rh_liquidacion_mob_form0";
</script>
<ul class="scTabLine sc-ui-page-tab-line">
<?php
    $this->tabCssClass = array(
        'form_rh_liquidacion_mob_form0' => array(
            'title' => "Datos liquidación",
            'class' => $nmgp_num_form == "form_rh_liquidacion_mob_form0" ? "scTabActive" : "scTabInactive",
        ),
        'form_rh_liquidacion_mob_form1' => array(
            'title' => "Novedades",
            'class' => $nmgp_num_form == "form_rh_liquidacion_mob_form1" ? "scTabActive" : "scTabInactive",
        ),
        'form_rh_liquidacion_mob_form2' => array(
            'title' => "Causa / Pie de pagina",
            'class' => $nmgp_num_form == "form_rh_liquidacion_mob_form2" ? "scTabActive" : "scTabInactive",
        ),
    );
        if (!empty($this->Ini->nm_hidden_pages)) {
                foreach ($this->Ini->nm_hidden_pages as $pageName => $pageStatus) {
                        if ('Datos liquidación' == $pageName && 'off' == $pageStatus) {
                                $this->tabCssClass['form_rh_liquidacion_mob_form0']['class'] = 'scTabInactive';
                        }
                        if ('Novedades' == $pageName && 'off' == $pageStatus) {
                                $this->tabCssClass['form_rh_liquidacion_mob_form1']['class'] = 'scTabInactive';
                        }
                        if ('Causa / Pie de pagina' == $pageName && 'off' == $pageStatus) {
                                $this->tabCssClass['form_rh_liquidacion_mob_form2']['class'] = 'scTabInactive';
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
    $css_celula = $this->tabCssClass["form_rh_liquidacion_mob_form0"]['class'];
?>
   <li id="id_form_rh_liquidacion_mob_form0" class="<?php echo $css_celula; ?> sc-form-page">
    <a href="javascript: sc_exib_ocult_pag ('form_rh_liquidacion_mob_form0')">
     Datos liquidación
    </a>
   </li>
<?php
    $css_celula = $this->tabCssClass["form_rh_liquidacion_mob_form1"]['class'];
?>
   <li id="id_form_rh_liquidacion_mob_form1" class="<?php echo $css_celula; ?> sc-form-page">
    <a href="javascript: sc_exib_ocult_pag ('form_rh_liquidacion_mob_form1')">
     Novedades
    </a>
   </li>
<?php
    $css_celula = $this->tabCssClass["form_rh_liquidacion_mob_form2"]['class'];
?>
   <li id="id_form_rh_liquidacion_mob_form2" class="<?php echo $css_celula; ?> sc-form-page">
    <a href="javascript: sc_exib_ocult_pag ('form_rh_liquidacion_mob_form2')">
     Causa / Pie de pagina
    </a>
   </li>
</ul>
<div style='clear:both'></div>
</td></tr> 
<tr><td style="padding: 0px">
<div id="form_rh_liquidacion_mob_form0" style='display: none; width: 1px; height: 0px; overflow: scroll'>
<?php $sc_hidden_no = 1; $sc_hidden_yes = 0; ?>
   <a name="bloco_0"></a>
   <table width="100%" height="100%" cellpadding="0" cellspacing=0><tr valign="top"><td width="100%" height="">
<div id="div_hidden_bloco_0"><!-- bloco_c -->
<?php
   if (!isset($this->nmgp_cmp_hidden['estado']))
   {
       $this->nmgp_cmp_hidden['estado'] = 'off';
   }
   if (!isset($this->nmgp_cmp_hidden['dif_prima']))
   {
       $this->nmgp_cmp_hidden['dif_prima'] = 'off';
   }
   if (!isset($this->nmgp_cmp_hidden['dif_cesa']))
   {
       $this->nmgp_cmp_hidden['dif_cesa'] = 'off';
   }
   if (!isset($this->nmgp_cmp_hidden['dif_intcesa']))
   {
       $this->nmgp_cmp_hidden['dif_intcesa'] = 'off';
   }
   if (!isset($this->nmgp_cmp_hidden['dif_vacas']))
   {
       $this->nmgp_cmp_hidden['dif_vacas'] = 'off';
   }
   if (!isset($this->nmgp_cmp_hidden['usuario']))
   {
       $this->nmgp_cmp_hidden['usuario'] = 'off';
   }
   if (!isset($this->nmgp_cmp_hidden['causa_cesa']))
   {
       $this->nmgp_cmp_hidden['causa_cesa'] = 'off';
   }
   if (!isset($this->nmgp_cmp_hidden['causa_int']))
   {
       $this->nmgp_cmp_hidden['causa_int'] = 'off';
   }
?>
<TABLE align="center" id="hidden_bloco_0" class="scFormTable<?php echo $this->classes_100perc_fields['table'] ?>" width="100%" style="height: 100%;"><?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['fecha_proc']))
    {
        $this->nm_new_label['fecha_proc'] = "Fecha liquidación";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $fecha_proc = $this->fecha_proc;
   $sStyleHidden_fecha_proc = '';
   if (isset($this->nmgp_cmp_hidden['fecha_proc']) && $this->nmgp_cmp_hidden['fecha_proc'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['fecha_proc']);
       $sStyleHidden_fecha_proc = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_fecha_proc = 'display: none;';
   $sStyleReadInp_fecha_proc = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['fecha_proc']) && $this->nmgp_cmp_readonly['fecha_proc'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['fecha_proc']);
       $sStyleReadLab_fecha_proc = '';
       $sStyleReadInp_fecha_proc = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['fecha_proc']) && $this->nmgp_cmp_hidden['fecha_proc'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="fecha_proc" value="<?php echo $this->form_encode_input($fecha_proc) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_fecha_proc_line" id="hidden_field_data_fecha_proc" style="<?php echo $sStyleHidden_fecha_proc; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_fecha_proc_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_fecha_proc_label" style=""><span id="id_label_fecha_proc"><?php echo $this->nm_new_label['fecha_proc']; ?></span><?php if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_liquidacion_mob']['php_cmp_required']['fecha_proc']) || $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_liquidacion_mob']['php_cmp_required']['fecha_proc'] == "on") { ?> <span class="scFormRequiredOdd">*</span> <?php }?></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["fecha_proc"]) &&  $this->nmgp_cmp_readonly["fecha_proc"] == "on") { 

 ?>
<input type="hidden" name="fecha_proc" value="<?php echo $this->form_encode_input($fecha_proc) . "\">" . $fecha_proc . ""; ?>
<?php } else { ?>
<span id="id_read_on_fecha_proc" class="sc-ui-readonly-fecha_proc css_fecha_proc_line" style="<?php echo $sStyleReadLab_fecha_proc; ?>"><?php echo $this->form_format_readonly("fecha_proc", $this->form_encode_input($fecha_proc)); ?></span><span id="id_read_off_fecha_proc" class="css_read_off_fecha_proc<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_fecha_proc; ?>"><?php
$tmp_form_data = $this->field_config['fecha_proc']['date_format'];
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

 <input class="sc-js-input scFormObjectOdd css_fecha_proc_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_fecha_proc" type=text name="fecha_proc" value="<?php echo $this->form_encode_input($fecha_proc) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=10"; } ?> alt="{datatype: 'date', dateSep: '<?php echo $this->field_config['fecha_proc']['date_sep']; ?>', dateFormat: '<?php echo $this->field_config['fecha_proc']['date_format']; ?>', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span>
</span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_fecha_proc_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_fecha_proc_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['empleado']))
    {
        $this->nm_new_label['empleado'] = "Empleado";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $empleado = $this->empleado;
   $sStyleHidden_empleado = '';
   if (isset($this->nmgp_cmp_hidden['empleado']) && $this->nmgp_cmp_hidden['empleado'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['empleado']);
       $sStyleHidden_empleado = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_empleado = 'display: none;';
   $sStyleReadInp_empleado = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['empleado']) && $this->nmgp_cmp_readonly['empleado'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['empleado']);
       $sStyleReadLab_empleado = '';
       $sStyleReadInp_empleado = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['empleado']) && $this->nmgp_cmp_hidden['empleado'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="empleado" value="<?php echo $this->form_encode_input($empleado) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_empleado_line" id="hidden_field_data_empleado" style="<?php echo $sStyleHidden_empleado; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_empleado_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_empleado_label" style=""><span id="id_label_empleado"><?php echo $this->nm_new_label['empleado']; ?></span><?php if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_liquidacion_mob']['php_cmp_required']['empleado']) || $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_liquidacion_mob']['php_cmp_required']['empleado'] == "on") { ?> <span class="scFormRequiredOdd">*</span> <?php }?></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["empleado"]) &&  $this->nmgp_cmp_readonly["empleado"] == "on") { 

 ?>
<input type="hidden" name="empleado" value="<?php echo $this->form_encode_input($empleado) . "\">" . $empleado . ""; ?>
<?php } else { ?>

<?php
$aRecData['empleado'] = $this->empleado;
$aLookup = array();
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_liquidacion_mob']['Lookup_empleado']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_liquidacion_mob']['Lookup_empleado'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_liquidacion_mob']['Lookup_empleado']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_liquidacion_mob']['Lookup_empleado'] = array(); 
    }

   $old_value_fecha_proc = $this->fecha_proc;
   $old_value_empleado = $this->empleado;
   $old_value_fecha_ingreso = $this->fecha_ingreso;
   $old_value_fecha_terminacion = $this->fecha_terminacion;
   $old_value_tiempo_contrato = $this->tiempo_contrato;
   $old_value_tot_tiempo_laborado = $this->tot_tiempo_laborado;
   $old_value_salario_dev = $this->salario_dev;
   $old_value_horas_sup = $this->horas_sup;
   $old_value_dias_ano = $this->dias_ano;
   $old_value_dias_vaca = $this->dias_vaca;
   $old_value_labor_sup_vaca = $this->labor_sup_vaca;
   $old_value_total_debito = $this->total_debito;
   $old_value_total_credito = $this->total_credito;
   $old_value_sueldo_promedio = $this->sueldo_promedio;
   $old_value_sld_bas_cesa = $this->sld_bas_cesa;
   $old_value_cesantias = $this->cesantias;
   $old_value_sld_base_prima = $this->sld_base_prima;
   $old_value_cant_prima = $this->cant_prima;
   $old_value_prima = $this->prima;
   $old_value_sld_base_vaca = $this->sld_base_vaca;
   $old_value_cant_vacas = $this->cant_vacas;
   $old_value_vacaciones = $this->vacaciones;
   $old_value_dif_vacas = $this->dif_vacas;
   $old_value_intereses_cesantias = $this->intereses_cesantias;
   $old_value_indemnizacion = $this->indemnizacion;
   $old_value_cesa_x_pagar = $this->cesa_x_pagar;
   $old_value_int_x_pagar = $this->int_x_pagar;
   $old_value_causa_cesa = $this->causa_cesa;
   $old_value_causa_int = $this->causa_int;
   $old_value_estado = $this->estado;
   $old_value_dif_prima = $this->dif_prima;
   $old_value_dif_cesa = $this->dif_cesa;
   $old_value_dif_intcesa = $this->dif_intcesa;
   $this->nm_tira_formatacao();
   $this->nm_converte_datas(false);

   $this->nm_clear_val("empleado");

   $unformatted_value_fecha_proc = $this->fecha_proc;
   $unformatted_value_empleado = $this->empleado;
   $unformatted_value_fecha_ingreso = $this->fecha_ingreso;
   $unformatted_value_fecha_terminacion = $this->fecha_terminacion;
   $unformatted_value_tiempo_contrato = $this->tiempo_contrato;
   $unformatted_value_tot_tiempo_laborado = $this->tot_tiempo_laborado;
   $unformatted_value_salario_dev = $this->salario_dev;
   $unformatted_value_horas_sup = $this->horas_sup;
   $unformatted_value_dias_ano = $this->dias_ano;
   $unformatted_value_dias_vaca = $this->dias_vaca;
   $unformatted_value_labor_sup_vaca = $this->labor_sup_vaca;
   $unformatted_value_total_debito = $this->total_debito;
   $unformatted_value_total_credito = $this->total_credito;
   $unformatted_value_sueldo_promedio = $this->sueldo_promedio;
   $unformatted_value_sld_bas_cesa = $this->sld_bas_cesa;
   $unformatted_value_cesantias = $this->cesantias;
   $unformatted_value_sld_base_prima = $this->sld_base_prima;
   $unformatted_value_cant_prima = $this->cant_prima;
   $unformatted_value_prima = $this->prima;
   $unformatted_value_sld_base_vaca = $this->sld_base_vaca;
   $unformatted_value_cant_vacas = $this->cant_vacas;
   $unformatted_value_vacaciones = $this->vacaciones;
   $unformatted_value_dif_vacas = $this->dif_vacas;
   $unformatted_value_intereses_cesantias = $this->intereses_cesantias;
   $unformatted_value_indemnizacion = $this->indemnizacion;
   $unformatted_value_cesa_x_pagar = $this->cesa_x_pagar;
   $unformatted_value_int_x_pagar = $this->int_x_pagar;
   $unformatted_value_causa_cesa = $this->causa_cesa;
   $unformatted_value_causa_int = $this->causa_int;
   $unformatted_value_estado = $this->estado;
   $unformatted_value_dif_prima = $this->dif_prima;
   $unformatted_value_dif_cesa = $this->dif_cesa;
   $unformatted_value_dif_intcesa = $this->dif_intcesa;

   $incluye_val_str = "''";
   if (!empty($this->incluye))
   {
       if (is_array($this->incluye))
       {
           $Tmp_array = $this->incluye;
       }
       else
       {
           $Tmp_array = explode(";", $this->incluye);
       }
       $incluye_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $incluye_val_str)
          {
             $incluye_val_str .= ", ";
          }
          $incluye_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $base_minimo_val_str = "";
   if (!empty($this->base_minimo))
   {
       if (is_array($this->base_minimo))
       {
           $Tmp_array = $this->base_minimo;
       }
       else
       {
           $Tmp_array = explode(";", $this->base_minimo);
       }
       $base_minimo_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $base_minimo_val_str)
          {
             $base_minimo_val_str .= ", ";
          }
          $base_minimo_val_str .= $Tmp_val_cmp;
       }
   }
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_sybase))
   {
       $nm_comando = "SELECT id_t, primer_nombre + \" \" + segundo_nombre + \" \" + primer_apellido + \" \" + segundo_apellido FROM empleados WHERE (" . $_SESSION['var'] . ") AND id_t = " . substr($this->Db->qstr($this->empleado), 1, -1) . " ORDER BY primer_nombre, segundo_nombre, primer_apellido, segundo_apellido";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mysql))
   {
       $nm_comando = "SELECT id_t, concat(primer_nombre,\" \", segundo_nombre, \" \", primer_apellido, \" \",segundo_apellido) FROM empleados WHERE (" . $_SESSION['var'] . ") AND id_t = " . substr($this->Db->qstr($this->empleado), 1, -1) . " ORDER BY primer_nombre, segundo_nombre, primer_apellido, segundo_apellido";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))
   {
       $nm_comando = "SELECT id_t, primer_nombre&\" \"&segundo_nombre&\" \"&primer_apellido&\" \"&segundo_apellido FROM empleados WHERE (" . $_SESSION['var'] . ") AND id_t = " . substr($this->Db->qstr($this->empleado), 1, -1) . " ORDER BY primer_nombre, segundo_nombre, primer_apellido, segundo_apellido";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_postgres))
   {
       $nm_comando = "SELECT id_t, primer_nombre||\" \"||segundo_nombre||\" \"||primer_apellido||\" \"||segundo_apellido FROM empleados WHERE (" . $_SESSION['var'] . ") AND id_t = " . substr($this->Db->qstr($this->empleado), 1, -1) . " ORDER BY primer_nombre, segundo_nombre, primer_apellido, segundo_apellido";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
   {
       $nm_comando = "SELECT id_t, primer_nombre + \" \" + segundo_nombre + \" \" + primer_apellido + \" \" + segundo_apellido FROM empleados WHERE (" . $_SESSION['var'] . ") AND id_t = " . substr($this->Db->qstr($this->empleado), 1, -1) . " ORDER BY primer_nombre, segundo_nombre, primer_apellido, segundo_apellido";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_db2))
   {
       $nm_comando = "SELECT id_t, primer_nombre||\" \"||segundo_nombre||\" \"||primer_apellido||\" \"||segundo_apellido FROM empleados WHERE (" . $_SESSION['var'] . ") AND id_t = " . substr($this->Db->qstr($this->empleado), 1, -1) . " ORDER BY primer_nombre, segundo_nombre, primer_apellido, segundo_apellido";
   }
   else
   {
       $nm_comando = "SELECT id_t, primer_nombre||\" \"||segundo_nombre||\" \"||primer_apellido||\" \"||segundo_apellido FROM empleados WHERE (" . $_SESSION['var'] . ") AND id_t = " . substr($this->Db->qstr($this->empleado), 1, -1) . " ORDER BY primer_nombre, segundo_nombre, primer_apellido, segundo_apellido";
   }

   $this->fecha_proc = $old_value_fecha_proc;
   $this->empleado = $old_value_empleado;
   $this->fecha_ingreso = $old_value_fecha_ingreso;
   $this->fecha_terminacion = $old_value_fecha_terminacion;
   $this->tiempo_contrato = $old_value_tiempo_contrato;
   $this->tot_tiempo_laborado = $old_value_tot_tiempo_laborado;
   $this->salario_dev = $old_value_salario_dev;
   $this->horas_sup = $old_value_horas_sup;
   $this->dias_ano = $old_value_dias_ano;
   $this->dias_vaca = $old_value_dias_vaca;
   $this->labor_sup_vaca = $old_value_labor_sup_vaca;
   $this->total_debito = $old_value_total_debito;
   $this->total_credito = $old_value_total_credito;
   $this->sueldo_promedio = $old_value_sueldo_promedio;
   $this->sld_bas_cesa = $old_value_sld_bas_cesa;
   $this->cesantias = $old_value_cesantias;
   $this->sld_base_prima = $old_value_sld_base_prima;
   $this->cant_prima = $old_value_cant_prima;
   $this->prima = $old_value_prima;
   $this->sld_base_vaca = $old_value_sld_base_vaca;
   $this->cant_vacas = $old_value_cant_vacas;
   $this->vacaciones = $old_value_vacaciones;
   $this->dif_vacas = $old_value_dif_vacas;
   $this->intereses_cesantias = $old_value_intereses_cesantias;
   $this->indemnizacion = $old_value_indemnizacion;
   $this->cesa_x_pagar = $old_value_cesa_x_pagar;
   $this->int_x_pagar = $old_value_int_x_pagar;
   $this->causa_cesa = $old_value_causa_cesa;
   $this->causa_int = $old_value_causa_int;
   $this->estado = $old_value_estado;
   $this->dif_prima = $old_value_dif_prima;
   $this->dif_cesa = $old_value_dif_cesa;
   $this->dif_intcesa = $old_value_dif_intcesa;

   if ('' != $this->empleado && '' != $this->empleado && '' != $this->empleado && '' != $this->empleado && '' != $this->empleado && '' != $this->empleado && '' != $this->empleado)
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
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_liquidacion_mob']['Lookup_empleado'][] = $rs->fields[0];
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
$sAutocompValue = (isset($aLookup[0][$unformatted_value_empleado])) ? $aLookup[0][$unformatted_value_empleado] : $this->empleado;
$empleado_look = (isset($aLookup[0][$unformatted_value_empleado])) ? $aLookup[0][$unformatted_value_empleado] : $this->empleado;
?>
<span id="id_read_on_empleado" class="sc-ui-readonly-empleado css_empleado_line" style="<?php echo $sStyleReadLab_empleado; ?>"><?php echo $this->form_format_readonly("empleado", str_replace("<", "&lt;", $empleado_look)); ?></span><span id="id_read_off_empleado" class="css_read_off_empleado<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_empleado; ?>">
 <input class="sc-js-input scFormObjectOdd css_empleado_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="display: none;" id="id_sc_field_empleado" type=text name="empleado" value="<?php echo $this->form_encode_input($empleado) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=11"; } ?> style="display: none" alt="{datatype: 'integer', maxLength: 11, thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['empleado']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['empleado']['symbol_fmt']; ?>, allowNegative: false, onlyNegative: false, negativePos: <?php echo (4 == $this->field_config['empleado']['format_neg'] ? "'suffix'" : "'prefix'") ?>, alignment: 'left', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" >
<?php
$aRecData['empleado'] = $this->empleado;
$aLookup = array();
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_liquidacion_mob']['Lookup_empleado']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_liquidacion_mob']['Lookup_empleado'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_liquidacion_mob']['Lookup_empleado']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_liquidacion_mob']['Lookup_empleado'] = array(); 
    }

   $old_value_fecha_proc = $this->fecha_proc;
   $old_value_empleado = $this->empleado;
   $old_value_fecha_ingreso = $this->fecha_ingreso;
   $old_value_fecha_terminacion = $this->fecha_terminacion;
   $old_value_tiempo_contrato = $this->tiempo_contrato;
   $old_value_tot_tiempo_laborado = $this->tot_tiempo_laborado;
   $old_value_salario_dev = $this->salario_dev;
   $old_value_horas_sup = $this->horas_sup;
   $old_value_dias_ano = $this->dias_ano;
   $old_value_dias_vaca = $this->dias_vaca;
   $old_value_labor_sup_vaca = $this->labor_sup_vaca;
   $old_value_total_debito = $this->total_debito;
   $old_value_total_credito = $this->total_credito;
   $old_value_sueldo_promedio = $this->sueldo_promedio;
   $old_value_sld_bas_cesa = $this->sld_bas_cesa;
   $old_value_cesantias = $this->cesantias;
   $old_value_sld_base_prima = $this->sld_base_prima;
   $old_value_cant_prima = $this->cant_prima;
   $old_value_prima = $this->prima;
   $old_value_sld_base_vaca = $this->sld_base_vaca;
   $old_value_cant_vacas = $this->cant_vacas;
   $old_value_vacaciones = $this->vacaciones;
   $old_value_dif_vacas = $this->dif_vacas;
   $old_value_intereses_cesantias = $this->intereses_cesantias;
   $old_value_indemnizacion = $this->indemnizacion;
   $old_value_cesa_x_pagar = $this->cesa_x_pagar;
   $old_value_int_x_pagar = $this->int_x_pagar;
   $old_value_causa_cesa = $this->causa_cesa;
   $old_value_causa_int = $this->causa_int;
   $old_value_estado = $this->estado;
   $old_value_dif_prima = $this->dif_prima;
   $old_value_dif_cesa = $this->dif_cesa;
   $old_value_dif_intcesa = $this->dif_intcesa;
   $this->nm_tira_formatacao();
   $this->nm_converte_datas(false);

   $this->nm_clear_val("empleado");

   $unformatted_value_fecha_proc = $this->fecha_proc;
   $unformatted_value_empleado = $this->empleado;
   $unformatted_value_fecha_ingreso = $this->fecha_ingreso;
   $unformatted_value_fecha_terminacion = $this->fecha_terminacion;
   $unformatted_value_tiempo_contrato = $this->tiempo_contrato;
   $unformatted_value_tot_tiempo_laborado = $this->tot_tiempo_laborado;
   $unformatted_value_salario_dev = $this->salario_dev;
   $unformatted_value_horas_sup = $this->horas_sup;
   $unformatted_value_dias_ano = $this->dias_ano;
   $unformatted_value_dias_vaca = $this->dias_vaca;
   $unformatted_value_labor_sup_vaca = $this->labor_sup_vaca;
   $unformatted_value_total_debito = $this->total_debito;
   $unformatted_value_total_credito = $this->total_credito;
   $unformatted_value_sueldo_promedio = $this->sueldo_promedio;
   $unformatted_value_sld_bas_cesa = $this->sld_bas_cesa;
   $unformatted_value_cesantias = $this->cesantias;
   $unformatted_value_sld_base_prima = $this->sld_base_prima;
   $unformatted_value_cant_prima = $this->cant_prima;
   $unformatted_value_prima = $this->prima;
   $unformatted_value_sld_base_vaca = $this->sld_base_vaca;
   $unformatted_value_cant_vacas = $this->cant_vacas;
   $unformatted_value_vacaciones = $this->vacaciones;
   $unformatted_value_dif_vacas = $this->dif_vacas;
   $unformatted_value_intereses_cesantias = $this->intereses_cesantias;
   $unformatted_value_indemnizacion = $this->indemnizacion;
   $unformatted_value_cesa_x_pagar = $this->cesa_x_pagar;
   $unformatted_value_int_x_pagar = $this->int_x_pagar;
   $unformatted_value_causa_cesa = $this->causa_cesa;
   $unformatted_value_causa_int = $this->causa_int;
   $unformatted_value_estado = $this->estado;
   $unformatted_value_dif_prima = $this->dif_prima;
   $unformatted_value_dif_cesa = $this->dif_cesa;
   $unformatted_value_dif_intcesa = $this->dif_intcesa;

   $incluye_val_str = "''";
   if (!empty($this->incluye))
   {
       if (is_array($this->incluye))
       {
           $Tmp_array = $this->incluye;
       }
       else
       {
           $Tmp_array = explode(";", $this->incluye);
       }
       $incluye_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $incluye_val_str)
          {
             $incluye_val_str .= ", ";
          }
          $incluye_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $base_minimo_val_str = "";
   if (!empty($this->base_minimo))
   {
       if (is_array($this->base_minimo))
       {
           $Tmp_array = $this->base_minimo;
       }
       else
       {
           $Tmp_array = explode(";", $this->base_minimo);
       }
       $base_minimo_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $base_minimo_val_str)
          {
             $base_minimo_val_str .= ", ";
          }
          $base_minimo_val_str .= $Tmp_val_cmp;
       }
   }
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_sybase))
   {
       $nm_comando = "SELECT id_t, primer_nombre + \" \" + segundo_nombre + \" \" + primer_apellido + \" \" + segundo_apellido FROM empleados WHERE (" . $_SESSION['var'] . ") AND id_t = " . substr($this->Db->qstr($this->empleado), 1, -1) . " ORDER BY primer_nombre, segundo_nombre, primer_apellido, segundo_apellido";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mysql))
   {
       $nm_comando = "SELECT id_t, concat(primer_nombre,\" \", segundo_nombre, \" \", primer_apellido, \" \",segundo_apellido) FROM empleados WHERE (" . $_SESSION['var'] . ") AND id_t = " . substr($this->Db->qstr($this->empleado), 1, -1) . " ORDER BY primer_nombre, segundo_nombre, primer_apellido, segundo_apellido";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))
   {
       $nm_comando = "SELECT id_t, primer_nombre&\" \"&segundo_nombre&\" \"&primer_apellido&\" \"&segundo_apellido FROM empleados WHERE (" . $_SESSION['var'] . ") AND id_t = " . substr($this->Db->qstr($this->empleado), 1, -1) . " ORDER BY primer_nombre, segundo_nombre, primer_apellido, segundo_apellido";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_postgres))
   {
       $nm_comando = "SELECT id_t, primer_nombre||\" \"||segundo_nombre||\" \"||primer_apellido||\" \"||segundo_apellido FROM empleados WHERE (" . $_SESSION['var'] . ") AND id_t = " . substr($this->Db->qstr($this->empleado), 1, -1) . " ORDER BY primer_nombre, segundo_nombre, primer_apellido, segundo_apellido";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
   {
       $nm_comando = "SELECT id_t, primer_nombre + \" \" + segundo_nombre + \" \" + primer_apellido + \" \" + segundo_apellido FROM empleados WHERE (" . $_SESSION['var'] . ") AND id_t = " . substr($this->Db->qstr($this->empleado), 1, -1) . " ORDER BY primer_nombre, segundo_nombre, primer_apellido, segundo_apellido";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_db2))
   {
       $nm_comando = "SELECT id_t, primer_nombre||\" \"||segundo_nombre||\" \"||primer_apellido||\" \"||segundo_apellido FROM empleados WHERE (" . $_SESSION['var'] . ") AND id_t = " . substr($this->Db->qstr($this->empleado), 1, -1) . " ORDER BY primer_nombre, segundo_nombre, primer_apellido, segundo_apellido";
   }
   else
   {
       $nm_comando = "SELECT id_t, primer_nombre||\" \"||segundo_nombre||\" \"||primer_apellido||\" \"||segundo_apellido FROM empleados WHERE (" . $_SESSION['var'] . ") AND id_t = " . substr($this->Db->qstr($this->empleado), 1, -1) . " ORDER BY primer_nombre, segundo_nombre, primer_apellido, segundo_apellido";
   }

   $this->fecha_proc = $old_value_fecha_proc;
   $this->empleado = $old_value_empleado;
   $this->fecha_ingreso = $old_value_fecha_ingreso;
   $this->fecha_terminacion = $old_value_fecha_terminacion;
   $this->tiempo_contrato = $old_value_tiempo_contrato;
   $this->tot_tiempo_laborado = $old_value_tot_tiempo_laborado;
   $this->salario_dev = $old_value_salario_dev;
   $this->horas_sup = $old_value_horas_sup;
   $this->dias_ano = $old_value_dias_ano;
   $this->dias_vaca = $old_value_dias_vaca;
   $this->labor_sup_vaca = $old_value_labor_sup_vaca;
   $this->total_debito = $old_value_total_debito;
   $this->total_credito = $old_value_total_credito;
   $this->sueldo_promedio = $old_value_sueldo_promedio;
   $this->sld_bas_cesa = $old_value_sld_bas_cesa;
   $this->cesantias = $old_value_cesantias;
   $this->sld_base_prima = $old_value_sld_base_prima;
   $this->cant_prima = $old_value_cant_prima;
   $this->prima = $old_value_prima;
   $this->sld_base_vaca = $old_value_sld_base_vaca;
   $this->cant_vacas = $old_value_cant_vacas;
   $this->vacaciones = $old_value_vacaciones;
   $this->dif_vacas = $old_value_dif_vacas;
   $this->intereses_cesantias = $old_value_intereses_cesantias;
   $this->indemnizacion = $old_value_indemnizacion;
   $this->cesa_x_pagar = $old_value_cesa_x_pagar;
   $this->int_x_pagar = $old_value_int_x_pagar;
   $this->causa_cesa = $old_value_causa_cesa;
   $this->causa_int = $old_value_causa_int;
   $this->estado = $old_value_estado;
   $this->dif_prima = $old_value_dif_prima;
   $this->dif_cesa = $old_value_dif_cesa;
   $this->dif_intcesa = $old_value_dif_intcesa;

   if ('' != $this->empleado && '' != $this->empleado && '' != $this->empleado && '' != $this->empleado && '' != $this->empleado && '' != $this->empleado && '' != $this->empleado)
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
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_liquidacion_mob']['Lookup_empleado'][] = $rs->fields[0];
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
$sAutocompValue = (isset($aLookup[0][$unformatted_value_empleado])) ? $aLookup[0][$unformatted_value_empleado] : '';
$empleado_look = (isset($aLookup[0][$unformatted_value_empleado])) ? $aLookup[0][$unformatted_value_empleado] : '';
?>
<input type="text" id="id_ac_empleado" name="empleado_autocomp" class="scFormObjectOdd sc-ui-autocomp-empleado css_empleado_obj<?php echo $this->classes_100perc_fields['input'] ?>" size="45" value="<?php echo $sAutocompValue; ?>" alt="{datatype: 'integer', maxLength: 11, thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['empleado']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['empleado']['symbol_fmt']; ?>, allowNegative: false, onlyNegative: false, negativePos: <?php echo (4 == $this->field_config['empleado']['format_neg'] ? "'suffix'" : "'prefix'") ?>, alignment: 'left', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}"  /></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_empleado_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_empleado_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
   if (!isset($this->nm_new_label['tipo_contrato']))
   {
       $this->nm_new_label['tipo_contrato'] = "Termino Contrato";
   }
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $tipo_contrato = $this->tipo_contrato;
   $sStyleHidden_tipo_contrato = '';
   if (isset($this->nmgp_cmp_hidden['tipo_contrato']) && $this->nmgp_cmp_hidden['tipo_contrato'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['tipo_contrato']);
       $sStyleHidden_tipo_contrato = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_tipo_contrato = 'display: none;';
   $sStyleReadInp_tipo_contrato = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['tipo_contrato']) && $this->nmgp_cmp_readonly['tipo_contrato'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['tipo_contrato']);
       $sStyleReadLab_tipo_contrato = '';
       $sStyleReadInp_tipo_contrato = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['tipo_contrato']) && $this->nmgp_cmp_hidden['tipo_contrato'] == 'off') { $sc_hidden_yes++; ?>
<input type=hidden name="tipo_contrato" value="<?php echo $this->form_encode_input($this->tipo_contrato) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_tipo_contrato_line" id="hidden_field_data_tipo_contrato" style="<?php echo $sStyleHidden_tipo_contrato; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_tipo_contrato_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_tipo_contrato_label" style=""><span id="id_label_tipo_contrato"><?php echo $this->nm_new_label['tipo_contrato']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["tipo_contrato"]) &&  $this->nmgp_cmp_readonly["tipo_contrato"] == "on") { 
 
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_liquidacion_mob']['Lookup_tipo_contrato']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_liquidacion_mob']['Lookup_tipo_contrato'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_liquidacion_mob']['Lookup_tipo_contrato']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_liquidacion_mob']['Lookup_tipo_contrato'] = array(); 
}
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_liquidacion_mob']['Lookup_tipo_contrato']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_liquidacion_mob']['Lookup_tipo_contrato'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_liquidacion_mob']['Lookup_tipo_contrato']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_liquidacion_mob']['Lookup_tipo_contrato'] = array(); 
    }

   $old_value_fecha_proc = $this->fecha_proc;
   $old_value_empleado = $this->empleado;
   $old_value_fecha_ingreso = $this->fecha_ingreso;
   $old_value_fecha_terminacion = $this->fecha_terminacion;
   $old_value_tiempo_contrato = $this->tiempo_contrato;
   $old_value_tot_tiempo_laborado = $this->tot_tiempo_laborado;
   $old_value_salario_dev = $this->salario_dev;
   $old_value_horas_sup = $this->horas_sup;
   $old_value_dias_ano = $this->dias_ano;
   $old_value_dias_vaca = $this->dias_vaca;
   $old_value_labor_sup_vaca = $this->labor_sup_vaca;
   $old_value_total_debito = $this->total_debito;
   $old_value_total_credito = $this->total_credito;
   $old_value_sueldo_promedio = $this->sueldo_promedio;
   $old_value_sld_bas_cesa = $this->sld_bas_cesa;
   $old_value_cesantias = $this->cesantias;
   $old_value_sld_base_prima = $this->sld_base_prima;
   $old_value_cant_prima = $this->cant_prima;
   $old_value_prima = $this->prima;
   $old_value_sld_base_vaca = $this->sld_base_vaca;
   $old_value_cant_vacas = $this->cant_vacas;
   $old_value_vacaciones = $this->vacaciones;
   $old_value_dif_vacas = $this->dif_vacas;
   $old_value_intereses_cesantias = $this->intereses_cesantias;
   $old_value_indemnizacion = $this->indemnizacion;
   $old_value_cesa_x_pagar = $this->cesa_x_pagar;
   $old_value_int_x_pagar = $this->int_x_pagar;
   $old_value_causa_cesa = $this->causa_cesa;
   $old_value_causa_int = $this->causa_int;
   $old_value_estado = $this->estado;
   $old_value_dif_prima = $this->dif_prima;
   $old_value_dif_cesa = $this->dif_cesa;
   $old_value_dif_intcesa = $this->dif_intcesa;
   $this->nm_tira_formatacao();
   $this->nm_converte_datas(false);


   $unformatted_value_fecha_proc = $this->fecha_proc;
   $unformatted_value_empleado = $this->empleado;
   $unformatted_value_fecha_ingreso = $this->fecha_ingreso;
   $unformatted_value_fecha_terminacion = $this->fecha_terminacion;
   $unformatted_value_tiempo_contrato = $this->tiempo_contrato;
   $unformatted_value_tot_tiempo_laborado = $this->tot_tiempo_laborado;
   $unformatted_value_salario_dev = $this->salario_dev;
   $unformatted_value_horas_sup = $this->horas_sup;
   $unformatted_value_dias_ano = $this->dias_ano;
   $unformatted_value_dias_vaca = $this->dias_vaca;
   $unformatted_value_labor_sup_vaca = $this->labor_sup_vaca;
   $unformatted_value_total_debito = $this->total_debito;
   $unformatted_value_total_credito = $this->total_credito;
   $unformatted_value_sueldo_promedio = $this->sueldo_promedio;
   $unformatted_value_sld_bas_cesa = $this->sld_bas_cesa;
   $unformatted_value_cesantias = $this->cesantias;
   $unformatted_value_sld_base_prima = $this->sld_base_prima;
   $unformatted_value_cant_prima = $this->cant_prima;
   $unformatted_value_prima = $this->prima;
   $unformatted_value_sld_base_vaca = $this->sld_base_vaca;
   $unformatted_value_cant_vacas = $this->cant_vacas;
   $unformatted_value_vacaciones = $this->vacaciones;
   $unformatted_value_dif_vacas = $this->dif_vacas;
   $unformatted_value_intereses_cesantias = $this->intereses_cesantias;
   $unformatted_value_indemnizacion = $this->indemnizacion;
   $unformatted_value_cesa_x_pagar = $this->cesa_x_pagar;
   $unformatted_value_int_x_pagar = $this->int_x_pagar;
   $unformatted_value_causa_cesa = $this->causa_cesa;
   $unformatted_value_causa_int = $this->causa_int;
   $unformatted_value_estado = $this->estado;
   $unformatted_value_dif_prima = $this->dif_prima;
   $unformatted_value_dif_cesa = $this->dif_cesa;
   $unformatted_value_dif_intcesa = $this->dif_intcesa;

   $incluye_val_str = "''";
   if (!empty($this->incluye))
   {
       if (is_array($this->incluye))
       {
           $Tmp_array = $this->incluye;
       }
       else
       {
           $Tmp_array = explode(";", $this->incluye);
       }
       $incluye_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $incluye_val_str)
          {
             $incluye_val_str .= ", ";
          }
          $incluye_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $base_minimo_val_str = "";
   if (!empty($this->base_minimo))
   {
       if (is_array($this->base_minimo))
       {
           $Tmp_array = $this->base_minimo;
       }
       else
       {
           $Tmp_array = explode(";", $this->base_minimo);
       }
       $base_minimo_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $base_minimo_val_str)
          {
             $base_minimo_val_str .= ", ";
          }
          $base_minimo_val_str .= $Tmp_val_cmp;
       }
   }
   $nm_comando = "SELECT id_term, descripcion  FROM rh_termino_contrato  ORDER BY descripcion";

   $this->fecha_proc = $old_value_fecha_proc;
   $this->empleado = $old_value_empleado;
   $this->fecha_ingreso = $old_value_fecha_ingreso;
   $this->fecha_terminacion = $old_value_fecha_terminacion;
   $this->tiempo_contrato = $old_value_tiempo_contrato;
   $this->tot_tiempo_laborado = $old_value_tot_tiempo_laborado;
   $this->salario_dev = $old_value_salario_dev;
   $this->horas_sup = $old_value_horas_sup;
   $this->dias_ano = $old_value_dias_ano;
   $this->dias_vaca = $old_value_dias_vaca;
   $this->labor_sup_vaca = $old_value_labor_sup_vaca;
   $this->total_debito = $old_value_total_debito;
   $this->total_credito = $old_value_total_credito;
   $this->sueldo_promedio = $old_value_sueldo_promedio;
   $this->sld_bas_cesa = $old_value_sld_bas_cesa;
   $this->cesantias = $old_value_cesantias;
   $this->sld_base_prima = $old_value_sld_base_prima;
   $this->cant_prima = $old_value_cant_prima;
   $this->prima = $old_value_prima;
   $this->sld_base_vaca = $old_value_sld_base_vaca;
   $this->cant_vacas = $old_value_cant_vacas;
   $this->vacaciones = $old_value_vacaciones;
   $this->dif_vacas = $old_value_dif_vacas;
   $this->intereses_cesantias = $old_value_intereses_cesantias;
   $this->indemnizacion = $old_value_indemnizacion;
   $this->cesa_x_pagar = $old_value_cesa_x_pagar;
   $this->int_x_pagar = $old_value_int_x_pagar;
   $this->causa_cesa = $old_value_causa_cesa;
   $this->causa_int = $old_value_causa_int;
   $this->estado = $old_value_estado;
   $this->dif_prima = $old_value_dif_prima;
   $this->dif_cesa = $old_value_dif_cesa;
   $this->dif_intcesa = $old_value_dif_intcesa;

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
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_liquidacion_mob']['Lookup_tipo_contrato'][] = $rs->fields[0];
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
   $tipo_contrato_look = ""; 
   $todox = str_replace("?#?@?#?", "?#?@ ?#?", trim($nmgp_def_dados)) ; 
   $todo  = explode("?@?", $todox) ; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->tipo_contrato_1))
          {
              foreach ($this->tipo_contrato_1 as $tmp_tipo_contrato)
              {
                  if (trim($tmp_tipo_contrato) === trim($cadaselect[1])) { $tipo_contrato_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->tipo_contrato) === trim($cadaselect[1])) { $tipo_contrato_look .= $cadaselect[0]; } 
          $x++; 
   }

?>
<input type="hidden" name="tipo_contrato" value="<?php echo $this->form_encode_input($tipo_contrato) . "\">" . $tipo_contrato_look . ""; ?>
<?php } else { ?>
<?php
   $todo = $this->Form_lookup_tipo_contrato();
   $x = 0 ; 
   $tipo_contrato_look = ""; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->tipo_contrato_1))
          {
              foreach ($this->tipo_contrato_1 as $tmp_tipo_contrato)
              {
                  if (trim($tmp_tipo_contrato) === trim($cadaselect[1])) { $tipo_contrato_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->tipo_contrato) === trim($cadaselect[1])) { $tipo_contrato_look .= $cadaselect[0]; } 
          $x++; 
   }
          if (empty($tipo_contrato_look))
          {
              $tipo_contrato_look = $this->tipo_contrato;
          }
   $x = 0; 
   echo "<span id=\"id_read_on_tipo_contrato\" class=\"css_tipo_contrato_line\" style=\"" .  $sStyleReadLab_tipo_contrato . "\">" . $this->form_format_readonly("tipo_contrato", $this->form_encode_input($tipo_contrato_look)) . "</span><span id=\"id_read_off_tipo_contrato\" class=\"css_read_off_tipo_contrato" . $this->classes_100perc_fields['span_input'] . "\" style=\"white-space: nowrap; " . $sStyleReadInp_tipo_contrato . "\">";
   echo " <span id=\"idAjaxSelect_tipo_contrato\" class=\"" . $this->classes_100perc_fields['span_select'] . "\"><select class=\"sc-js-input scFormObjectOdd css_tipo_contrato_obj" . $this->classes_100perc_fields['input'] . "\" style=\"\" id=\"id_sc_field_tipo_contrato\" name=\"tipo_contrato\" size=\"1\" alt=\"{type: 'select', enterTab: false}\">" ; 
   echo "\r" ; 
   $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_liquidacion_mob']['Lookup_tipo_contrato'][] = ''; 
   echo "  <option value=\"\">" . str_replace("<", "&lt;"," ") . "</option>" ; 
   while (!empty($todo[$x]) && !$nm_nao_carga) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          echo "  <option value=\"$cadaselect[1]\"" ; 
          if (trim($this->tipo_contrato) === trim($cadaselect[1])) 
          {
              echo " selected" ; 
          }
          if (strtoupper($cadaselect[2]) == "S") 
          {
              if (empty($this->tipo_contrato)) 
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
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_tipo_contrato_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_tipo_contrato_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['causa']))
    {
        $this->nm_new_label['causa'] = " ¿Liquidación con justa causa?";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $causa = $this->causa;
   $sStyleHidden_causa = '';
   if (isset($this->nmgp_cmp_hidden['causa']) && $this->nmgp_cmp_hidden['causa'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['causa']);
       $sStyleHidden_causa = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_causa = 'display: none;';
   $sStyleReadInp_causa = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['causa']) && $this->nmgp_cmp_readonly['causa'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['causa']);
       $sStyleReadLab_causa = '';
       $sStyleReadInp_causa = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['causa']) && $this->nmgp_cmp_hidden['causa'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="causa" value="<?php echo $this->form_encode_input($causa) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_causa_line" id="hidden_field_data_causa" style="<?php echo $sStyleHidden_causa; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_causa_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_causa_label" style=""><span id="id_label_causa"><?php echo $this->nm_new_label['causa']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["causa"]) &&  $this->nmgp_cmp_readonly["causa"] == "on") { 

 if ("0" == $this->causa) { $causa_look = "NO";} 
 if ("1" == $this->causa) { $causa_look = "SI";} 
?>
<input type="hidden" name="causa" value="<?php echo $this->form_encode_input($causa) . "\">" . $causa_look . ""; ?>
<?php } else { ?>

<?php

 if ("0" == $this->causa) { $causa_look = "NO";} 
 if ("1" == $this->causa) { $causa_look = "SI";} 
?>
<span id="id_read_on_causa"  class="css_causa_line" style="<?php echo $sStyleReadLab_causa; ?>"><?php echo $this->form_format_readonly("causa", $this->form_encode_input($causa_look)); ?></span><span id="id_read_off_causa" class="css_read_off_causa css_causa_line" style="<?php echo $sStyleReadInp_causa; ?>"><div id="idAjaxRadio_causa" style="display: inline-block"  class="css_causa_line">
<TABLE cellspacing=0 cellpadding=0 border=0><TR>
  <TD class="scFormDataFontOdd css_causa_line"> <div class="sc radio">
<?php $tempOptionId = "id-opt-causa" . $sc_seq_vert . "-1"; ?>
    <input id="<?php echo $tempOptionId ?>"  class="sc-ui-radio-causa sc-ui-radio-causa" type=radio name="causa" value="0"
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_liquidacion_mob']['Lookup_causa'][] = '0'; ?>
<?php  if ("0" == $this->causa)  { echo " checked" ;} ?><?php  if (empty($this->causa)) { echo " checked" ;} ?>  onClick="" ><span></span>
<label for="<?php echo $tempOptionId ?>">NO</label> </div>
</TD>
  <TD class="scFormDataFontOdd css_causa_line"> <div class="sc radio">
<?php $tempOptionId = "id-opt-causa" . $sc_seq_vert . "-2"; ?>
    <input id="<?php echo $tempOptionId ?>"  class="sc-ui-radio-causa sc-ui-radio-causa" type=radio name="causa" value="1"
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_liquidacion_mob']['Lookup_causa'][] = '1'; ?>
<?php  if ("1" == $this->causa)  { echo " checked" ;} ?>  onClick="" ><span></span>
<label for="<?php echo $tempOptionId ?>">SI</label> </div>
</TD>
</TR></TABLE>
</div>
</span><?php  }?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_causa_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_causa_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['tipo_salario']))
    {
        $this->nm_new_label['tipo_salario'] = "Tipo Salario";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $tipo_salario = $this->tipo_salario;
   $sStyleHidden_tipo_salario = '';
   if (isset($this->nmgp_cmp_hidden['tipo_salario']) && $this->nmgp_cmp_hidden['tipo_salario'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['tipo_salario']);
       $sStyleHidden_tipo_salario = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_tipo_salario = 'display: none;';
   $sStyleReadInp_tipo_salario = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['tipo_salario']) && $this->nmgp_cmp_readonly['tipo_salario'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['tipo_salario']);
       $sStyleReadLab_tipo_salario = '';
       $sStyleReadInp_tipo_salario = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['tipo_salario']) && $this->nmgp_cmp_hidden['tipo_salario'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="tipo_salario" value="<?php echo $this->form_encode_input($tipo_salario) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_tipo_salario_line" id="hidden_field_data_tipo_salario" style="<?php echo $sStyleHidden_tipo_salario; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_tipo_salario_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_tipo_salario_label" style=""><span id="id_label_tipo_salario"><?php echo $this->nm_new_label['tipo_salario']; ?></span><?php if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_liquidacion_mob']['php_cmp_required']['tipo_salario']) || $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_liquidacion_mob']['php_cmp_required']['tipo_salario'] == "on") { ?> <span class="scFormRequiredOdd">*</span> <?php }?></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["tipo_salario"]) &&  $this->nmgp_cmp_readonly["tipo_salario"] == "on") { 

 if ("1" == $this->tipo_salario) { $tipo_salario_look = "Fijo";} 
 if ("2" == $this->tipo_salario) { $tipo_salario_look = "Variable";} 
?>
<input type="hidden" name="tipo_salario" value="<?php echo $this->form_encode_input($tipo_salario) . "\">" . $tipo_salario_look . ""; ?>
<?php } else { ?>

<?php

 if ("1" == $this->tipo_salario) { $tipo_salario_look = "Fijo";} 
 if ("2" == $this->tipo_salario) { $tipo_salario_look = "Variable";} 
?>
<span id="id_read_on_tipo_salario"  class="css_tipo_salario_line" style="<?php echo $sStyleReadLab_tipo_salario; ?>"><?php echo $this->form_format_readonly("tipo_salario", $this->form_encode_input($tipo_salario_look)); ?></span><span id="id_read_off_tipo_salario" class="css_read_off_tipo_salario css_tipo_salario_line" style="<?php echo $sStyleReadInp_tipo_salario; ?>"><div id="idAjaxRadio_tipo_salario" style="display: inline-block"  class="css_tipo_salario_line">
<TABLE cellspacing=0 cellpadding=0 border=0><TR>
  <TD class="scFormDataFontOdd css_tipo_salario_line"><?php $tempOptionId = "id-opt-tipo_salario" . $sc_seq_vert . "-1"; ?>
    <input id="<?php echo $tempOptionId ?>"  class="sc-ui-radio-tipo_salario sc-ui-radio-tipo_salario" type=radio name="tipo_salario" value="1"
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_liquidacion_mob']['Lookup_tipo_salario'][] = '1'; ?>
<?php  if ("1" == $this->tipo_salario)  { echo " checked" ;} ?>  onClick="" ><label for="<?php echo $tempOptionId ?>">Fijo</label></TD>
  <TD class="scFormDataFontOdd css_tipo_salario_line"><?php $tempOptionId = "id-opt-tipo_salario" . $sc_seq_vert . "-2"; ?>
    <input id="<?php echo $tempOptionId ?>"  class="sc-ui-radio-tipo_salario sc-ui-radio-tipo_salario" type=radio name="tipo_salario" value="2"
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_liquidacion_mob']['Lookup_tipo_salario'][] = '2'; ?>
<?php  if ("2" == $this->tipo_salario)  { echo " checked" ;} ?>  onClick="" ><label for="<?php echo $tempOptionId ?>">Variable</label></TD>
</TR></TABLE>
</div>
</span><?php  }?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_tipo_salario_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_tipo_salario_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
   if (!isset($this->nm_new_label['base_minimo']))
   {
       $this->nm_new_label['base_minimo'] = "Base SMLV";
   }
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $base_minimo = $this->base_minimo;
   $sStyleHidden_base_minimo = '';
   if (isset($this->nmgp_cmp_hidden['base_minimo']) && $this->nmgp_cmp_hidden['base_minimo'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['base_minimo']);
       $sStyleHidden_base_minimo = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_base_minimo = 'display: none;';
   $sStyleReadInp_base_minimo = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['base_minimo']) && $this->nmgp_cmp_readonly['base_minimo'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['base_minimo']);
       $sStyleReadLab_base_minimo = '';
       $sStyleReadInp_base_minimo = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['base_minimo']) && $this->nmgp_cmp_hidden['base_minimo'] == 'off') { $sc_hidden_yes++; ?>
<input type=hidden name="base_minimo" value="<?php echo $this->form_encode_input($this->base_minimo) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>
<?php 
  if ($this->nmgp_opcao != "recarga") 
  {
      $this->base_minimo_1 = explode(";", trim($this->base_minimo));
  } 
  else
  {
      if (empty($this->base_minimo))
      {
          $this->base_minimo_1= array(); 
      } 
      else
      {
          $this->base_minimo_1= $this->base_minimo; 
          $this->base_minimo= ""; 
          foreach ($this->base_minimo_1 as $cada_base_minimo)
          {
             if (!empty($base_minimo))
             {
                 $this->base_minimo.= ";"; 
             } 
             $this->base_minimo.= $cada_base_minimo; 
          } 
      } 
  } 
?> 

    <TD class="scFormDataOdd css_base_minimo_line" id="hidden_field_data_base_minimo" style="<?php echo $sStyleHidden_base_minimo; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_base_minimo_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_base_minimo_label" style=""><span id="id_label_base_minimo"><?php echo $this->nm_new_label['base_minimo']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["base_minimo"]) &&  $this->nmgp_cmp_readonly["base_minimo"] == "on") { 

$base_minimo_look = "";
 if (in_array("1", $this->base_minimo_1))  { $base_minimo_look .= "<br />";} 
?>
<input type="hidden" name="base_minimo" value="<?php echo $this->form_encode_input($base_minimo) . "\">" . $base_minimo_look . ""; ?>
<?php } else { ?>

<?php

$base_minimo_look = "";
 if (in_array("1", $this->base_minimo_1))  { $base_minimo_look .= "<br />";} 
?>
<span id="id_read_on_base_minimo" class="css_base_minimo_line" style="<?php echo $sStyleReadLab_base_minimo; ?>"><?php echo $this->form_format_readonly("base_minimo", $this->form_encode_input($base_minimo_look)); ?></span><span id="id_read_off_base_minimo" class="css_read_off_base_minimo css_base_minimo_line" style="<?php echo $sStyleReadInp_base_minimo; ?>"><?php echo "<div id=\"idAjaxCheckbox_base_minimo\" style=\"display: inline-block\" class=\"css_base_minimo_line\">\r\n"; ?><TABLE cellspacing=0 cellpadding=0 border=0><TR>
  <TD class="scFormDataFontOdd css_base_minimo_line"><?php $tempOptionId = "id-opt-base_minimo" . $sc_seq_vert . "-1"; ?>
 <div class="sc switch">
 <input type=checkbox id="<?php echo $tempOptionId ?>" class="sc-ui-checkbox-base_minimo sc-ui-checkbox-base_minimo" name="base_minimo[]" value="1"
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_liquidacion_mob']['Lookup_base_minimo'][] = '1'; ?>
<?php  if (in_array("1", $this->base_minimo_1))  { echo " checked" ;} ?> onClick="" ><span></span>
<label for="<?php echo $tempOptionId ?>"></label> </div>
</TD>
</TR></TABLE>
<?php echo "</div>\r\n"; ?></span><?php  }?>
<span style="display: inline-block"><?php echo nmButtonOutput($this->arr_buttons, "bfieldhelp", "nm_mostra_mens('base_minimo')", "nm_mostra_mens('base_minimo')", "", "", "", "", "", "", "", $this->Ini->path_botoes, "", "", "", "", "");?>
</span></td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_base_minimo_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_base_minimo_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['fecha_ingreso']))
    {
        $this->nm_new_label['fecha_ingreso'] = "Fecha Inicio Contrato";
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
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=10"; } ?> alt="{datatype: 'date', dateSep: '<?php echo $this->field_config['fecha_ingreso']['date_sep']; ?>', dateFormat: '<?php echo $this->field_config['fecha_ingreso']['date_format']; ?>', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span>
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
    if (!isset($this->nm_new_label['fecha_terminacion']))
    {
        $this->nm_new_label['fecha_terminacion'] = "Fecha Terminacion de Contrato";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $fecha_terminacion = $this->fecha_terminacion;
   $sStyleHidden_fecha_terminacion = '';
   if (isset($this->nmgp_cmp_hidden['fecha_terminacion']) && $this->nmgp_cmp_hidden['fecha_terminacion'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['fecha_terminacion']);
       $sStyleHidden_fecha_terminacion = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_fecha_terminacion = 'display: none;';
   $sStyleReadInp_fecha_terminacion = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['fecha_terminacion']) && $this->nmgp_cmp_readonly['fecha_terminacion'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['fecha_terminacion']);
       $sStyleReadLab_fecha_terminacion = '';
       $sStyleReadInp_fecha_terminacion = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['fecha_terminacion']) && $this->nmgp_cmp_hidden['fecha_terminacion'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="fecha_terminacion" value="<?php echo $this->form_encode_input($fecha_terminacion) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_fecha_terminacion_line" id="hidden_field_data_fecha_terminacion" style="<?php echo $sStyleHidden_fecha_terminacion; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_fecha_terminacion_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_fecha_terminacion_label" style=""><span id="id_label_fecha_terminacion"><?php echo $this->nm_new_label['fecha_terminacion']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["fecha_terminacion"]) &&  $this->nmgp_cmp_readonly["fecha_terminacion"] == "on") { 

 ?>
<input type="hidden" name="fecha_terminacion" value="<?php echo $this->form_encode_input($fecha_terminacion) . "\">" . $fecha_terminacion . ""; ?>
<?php } else { ?>
<span id="id_read_on_fecha_terminacion" class="sc-ui-readonly-fecha_terminacion css_fecha_terminacion_line" style="<?php echo $sStyleReadLab_fecha_terminacion; ?>"><?php echo $this->form_format_readonly("fecha_terminacion", $this->form_encode_input($fecha_terminacion)); ?></span><span id="id_read_off_fecha_terminacion" class="css_read_off_fecha_terminacion<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_fecha_terminacion; ?>"><?php
$tmp_form_data = $this->field_config['fecha_terminacion']['date_format'];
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

 <input class="sc-js-input scFormObjectOdd css_fecha_terminacion_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_fecha_terminacion" type=text name="fecha_terminacion" value="<?php echo $this->form_encode_input($fecha_terminacion) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=10"; } ?> alt="{datatype: 'date', dateSep: '<?php echo $this->field_config['fecha_terminacion']['date_sep']; ?>', dateFormat: '<?php echo $this->field_config['fecha_terminacion']['date_format']; ?>', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span>
</span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_fecha_terminacion_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_fecha_terminacion_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['tiempo_contrato']))
    {
        $this->nm_new_label['tiempo_contrato'] = "Tiempo Contrato";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $tiempo_contrato = $this->tiempo_contrato;
   $sStyleHidden_tiempo_contrato = '';
   if (isset($this->nmgp_cmp_hidden['tiempo_contrato']) && $this->nmgp_cmp_hidden['tiempo_contrato'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['tiempo_contrato']);
       $sStyleHidden_tiempo_contrato = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_tiempo_contrato = 'display: none;';
   $sStyleReadInp_tiempo_contrato = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['tiempo_contrato']) && $this->nmgp_cmp_readonly['tiempo_contrato'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['tiempo_contrato']);
       $sStyleReadLab_tiempo_contrato = '';
       $sStyleReadInp_tiempo_contrato = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['tiempo_contrato']) && $this->nmgp_cmp_hidden['tiempo_contrato'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="tiempo_contrato" value="<?php echo $this->form_encode_input($tiempo_contrato) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_tiempo_contrato_line" id="hidden_field_data_tiempo_contrato" style="<?php echo $sStyleHidden_tiempo_contrato; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_tiempo_contrato_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_tiempo_contrato_label" style=""><span id="id_label_tiempo_contrato"><?php echo $this->nm_new_label['tiempo_contrato']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["tiempo_contrato"]) &&  $this->nmgp_cmp_readonly["tiempo_contrato"] == "on") { 

 ?>
<input type="hidden" name="tiempo_contrato" value="<?php echo $this->form_encode_input($tiempo_contrato) . "\">" . $tiempo_contrato . ""; ?>
<?php } else { ?>
<span id="id_read_on_tiempo_contrato" class="sc-ui-readonly-tiempo_contrato css_tiempo_contrato_line" style="<?php echo $sStyleReadLab_tiempo_contrato; ?>"><?php echo $this->form_format_readonly("tiempo_contrato", $this->form_encode_input($this->tiempo_contrato)); ?></span><span id="id_read_off_tiempo_contrato" class="css_read_off_tiempo_contrato<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_tiempo_contrato; ?>">
 <input class="sc-js-input scFormObjectOdd css_tiempo_contrato_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_tiempo_contrato" type=text name="tiempo_contrato" value="<?php echo $this->form_encode_input($tiempo_contrato) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=11"; } ?> alt="{datatype: 'integer', maxLength: 11, thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['tiempo_contrato']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['tiempo_contrato']['symbol_fmt']; ?>, allowNegative: false, onlyNegative: false, negativePos: <?php echo (4 == $this->field_config['tiempo_contrato']['format_neg'] ? "'suffix'" : "'prefix'") ?>, alignment: 'left', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_tiempo_contrato_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_tiempo_contrato_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['tot_tiempo_laborado']))
    {
        $this->nm_new_label['tot_tiempo_laborado'] = "Tiempo Laborado";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $tot_tiempo_laborado = $this->tot_tiempo_laborado;
   $sStyleHidden_tot_tiempo_laborado = '';
   if (isset($this->nmgp_cmp_hidden['tot_tiempo_laborado']) && $this->nmgp_cmp_hidden['tot_tiempo_laborado'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['tot_tiempo_laborado']);
       $sStyleHidden_tot_tiempo_laborado = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_tot_tiempo_laborado = 'display: none;';
   $sStyleReadInp_tot_tiempo_laborado = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['tot_tiempo_laborado']) && $this->nmgp_cmp_readonly['tot_tiempo_laborado'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['tot_tiempo_laborado']);
       $sStyleReadLab_tot_tiempo_laborado = '';
       $sStyleReadInp_tot_tiempo_laborado = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['tot_tiempo_laborado']) && $this->nmgp_cmp_hidden['tot_tiempo_laborado'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="tot_tiempo_laborado" value="<?php echo $this->form_encode_input($tot_tiempo_laborado) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_tot_tiempo_laborado_line" id="hidden_field_data_tot_tiempo_laborado" style="<?php echo $sStyleHidden_tot_tiempo_laborado; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_tot_tiempo_laborado_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_tot_tiempo_laborado_label" style=""><span id="id_label_tot_tiempo_laborado"><?php echo $this->nm_new_label['tot_tiempo_laborado']; ?></span></span><br><input type="hidden" name="tot_tiempo_laborado" value="<?php echo $this->form_encode_input($tot_tiempo_laborado); ?>"><span id="id_ajax_label_tot_tiempo_laborado"><?php echo nl2br($tot_tiempo_laborado); ?></span>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_tot_tiempo_laborado_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_tot_tiempo_laborado_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['salario_dev']))
    {
        $this->nm_new_label['salario_dev'] = "Dev. Ultimo Año";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $salario_dev = $this->salario_dev;
   $sStyleHidden_salario_dev = '';
   if (isset($this->nmgp_cmp_hidden['salario_dev']) && $this->nmgp_cmp_hidden['salario_dev'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['salario_dev']);
       $sStyleHidden_salario_dev = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_salario_dev = 'display: none;';
   $sStyleReadInp_salario_dev = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['salario_dev']) && $this->nmgp_cmp_readonly['salario_dev'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['salario_dev']);
       $sStyleReadLab_salario_dev = '';
       $sStyleReadInp_salario_dev = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['salario_dev']) && $this->nmgp_cmp_hidden['salario_dev'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="salario_dev" value="<?php echo $this->form_encode_input($salario_dev) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_salario_dev_line" id="hidden_field_data_salario_dev" style="<?php echo $sStyleHidden_salario_dev; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_salario_dev_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_salario_dev_label" style=""><span id="id_label_salario_dev"><?php echo $this->nm_new_label['salario_dev']; ?></span></span><br><input type="hidden" name="salario_dev" value="<?php echo $this->form_encode_input($salario_dev); ?>"><span id="id_ajax_label_salario_dev"><?php echo nl2br($salario_dev); ?></span>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_salario_dev_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_salario_dev_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['horas_sup']))
    {
        $this->nm_new_label['horas_sup'] = "Labor Sup. Ultimo Año";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $horas_sup = $this->horas_sup;
   $sStyleHidden_horas_sup = '';
   if (isset($this->nmgp_cmp_hidden['horas_sup']) && $this->nmgp_cmp_hidden['horas_sup'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['horas_sup']);
       $sStyleHidden_horas_sup = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_horas_sup = 'display: none;';
   $sStyleReadInp_horas_sup = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['horas_sup']) && $this->nmgp_cmp_readonly['horas_sup'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['horas_sup']);
       $sStyleReadLab_horas_sup = '';
       $sStyleReadInp_horas_sup = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['horas_sup']) && $this->nmgp_cmp_hidden['horas_sup'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="horas_sup" value="<?php echo $this->form_encode_input($horas_sup) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_horas_sup_line" id="hidden_field_data_horas_sup" style="<?php echo $sStyleHidden_horas_sup; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_horas_sup_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_horas_sup_label" style=""><span id="id_label_horas_sup"><?php echo $this->nm_new_label['horas_sup']; ?></span></span><br><input type="hidden" name="horas_sup" value="<?php echo $this->form_encode_input($horas_sup); ?>"><span id="id_ajax_label_horas_sup"><?php echo nl2br($horas_sup); ?></span>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_horas_sup_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_horas_sup_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['dias_ano']))
    {
        $this->nm_new_label['dias_ano'] = "Días Laborados Ultimo Año";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $dias_ano = $this->dias_ano;
   $sStyleHidden_dias_ano = '';
   if (isset($this->nmgp_cmp_hidden['dias_ano']) && $this->nmgp_cmp_hidden['dias_ano'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['dias_ano']);
       $sStyleHidden_dias_ano = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_dias_ano = 'display: none;';
   $sStyleReadInp_dias_ano = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['dias_ano']) && $this->nmgp_cmp_readonly['dias_ano'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['dias_ano']);
       $sStyleReadLab_dias_ano = '';
       $sStyleReadInp_dias_ano = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['dias_ano']) && $this->nmgp_cmp_hidden['dias_ano'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="dias_ano" value="<?php echo $this->form_encode_input($dias_ano) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_dias_ano_line" id="hidden_field_data_dias_ano" style="<?php echo $sStyleHidden_dias_ano; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_dias_ano_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_dias_ano_label" style=""><span id="id_label_dias_ano"><?php echo $this->nm_new_label['dias_ano']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["dias_ano"]) &&  $this->nmgp_cmp_readonly["dias_ano"] == "on") { 

 ?>
<input type="hidden" name="dias_ano" value="<?php echo $this->form_encode_input($dias_ano) . "\">" . $dias_ano . ""; ?>
<?php } else { ?>
<span id="id_read_on_dias_ano" class="sc-ui-readonly-dias_ano css_dias_ano_line" style="<?php echo $sStyleReadLab_dias_ano; ?>"><?php echo $this->form_format_readonly("dias_ano", $this->form_encode_input($this->dias_ano)); ?></span><span id="id_read_off_dias_ano" class="css_read_off_dias_ano<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_dias_ano; ?>">
 <input class="sc-js-input scFormObjectOdd css_dias_ano_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_dias_ano" type=text name="dias_ano" value="<?php echo $this->form_encode_input($dias_ano) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=11"; } ?> alt="{datatype: 'integer', maxLength: 11, thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['dias_ano']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['dias_ano']['symbol_fmt']; ?>, allowNegative: false, onlyNegative: false, negativePos: <?php echo (4 == $this->field_config['dias_ano']['format_neg'] ? "'suffix'" : "'prefix'") ?>, enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_dias_ano_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_dias_ano_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['dias_vaca']))
    {
        $this->nm_new_label['dias_vaca'] = "Días para Vacaciones";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $dias_vaca = $this->dias_vaca;
   $sStyleHidden_dias_vaca = '';
   if (isset($this->nmgp_cmp_hidden['dias_vaca']) && $this->nmgp_cmp_hidden['dias_vaca'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['dias_vaca']);
       $sStyleHidden_dias_vaca = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_dias_vaca = 'display: none;';
   $sStyleReadInp_dias_vaca = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['dias_vaca']) && $this->nmgp_cmp_readonly['dias_vaca'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['dias_vaca']);
       $sStyleReadLab_dias_vaca = '';
       $sStyleReadInp_dias_vaca = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['dias_vaca']) && $this->nmgp_cmp_hidden['dias_vaca'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="dias_vaca" value="<?php echo $this->form_encode_input($dias_vaca) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_dias_vaca_line" id="hidden_field_data_dias_vaca" style="<?php echo $sStyleHidden_dias_vaca; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_dias_vaca_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_dias_vaca_label" style=""><span id="id_label_dias_vaca"><?php echo $this->nm_new_label['dias_vaca']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["dias_vaca"]) &&  $this->nmgp_cmp_readonly["dias_vaca"] == "on") { 

 ?>
<input type="hidden" name="dias_vaca" value="<?php echo $this->form_encode_input($dias_vaca) . "\">" . $dias_vaca . ""; ?>
<?php } else { ?>
<span id="id_read_on_dias_vaca" class="sc-ui-readonly-dias_vaca css_dias_vaca_line" style="<?php echo $sStyleReadLab_dias_vaca; ?>"><?php echo $this->form_format_readonly("dias_vaca", $this->form_encode_input($this->dias_vaca)); ?></span><span id="id_read_off_dias_vaca" class="css_read_off_dias_vaca<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_dias_vaca; ?>">
 <input class="sc-js-input scFormObjectOdd css_dias_vaca_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_dias_vaca" type=text name="dias_vaca" value="<?php echo $this->form_encode_input($dias_vaca) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=11"; } ?> alt="{datatype: 'integer', maxLength: 11, thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['dias_vaca']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['dias_vaca']['symbol_fmt']; ?>, allowNegative: false, onlyNegative: false, negativePos: <?php echo (4 == $this->field_config['dias_vaca']['format_neg'] ? "'suffix'" : "'prefix'") ?>, enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_dias_vaca_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_dias_vaca_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['labor_sup_vaca']))
    {
        $this->nm_new_label['labor_sup_vaca'] = "Labor Sup. Vacaciones";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $labor_sup_vaca = $this->labor_sup_vaca;
   $sStyleHidden_labor_sup_vaca = '';
   if (isset($this->nmgp_cmp_hidden['labor_sup_vaca']) && $this->nmgp_cmp_hidden['labor_sup_vaca'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['labor_sup_vaca']);
       $sStyleHidden_labor_sup_vaca = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_labor_sup_vaca = 'display: none;';
   $sStyleReadInp_labor_sup_vaca = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['labor_sup_vaca']) && $this->nmgp_cmp_readonly['labor_sup_vaca'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['labor_sup_vaca']);
       $sStyleReadLab_labor_sup_vaca = '';
       $sStyleReadInp_labor_sup_vaca = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['labor_sup_vaca']) && $this->nmgp_cmp_hidden['labor_sup_vaca'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="labor_sup_vaca" value="<?php echo $this->form_encode_input($labor_sup_vaca) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_labor_sup_vaca_line" id="hidden_field_data_labor_sup_vaca" style="<?php echo $sStyleHidden_labor_sup_vaca; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_labor_sup_vaca_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_labor_sup_vaca_label" style=""><span id="id_label_labor_sup_vaca"><?php echo $this->nm_new_label['labor_sup_vaca']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["labor_sup_vaca"]) &&  $this->nmgp_cmp_readonly["labor_sup_vaca"] == "on") { 

 ?>
<input type="hidden" name="labor_sup_vaca" value="<?php echo $this->form_encode_input($labor_sup_vaca) . "\">" . $labor_sup_vaca . ""; ?>
<?php } else { ?>
<span id="id_read_on_labor_sup_vaca" class="sc-ui-readonly-labor_sup_vaca css_labor_sup_vaca_line" style="<?php echo $sStyleReadLab_labor_sup_vaca; ?>"><?php echo $this->form_format_readonly("labor_sup_vaca", $this->form_encode_input($this->labor_sup_vaca)); ?></span><span id="id_read_off_labor_sup_vaca" class="css_read_off_labor_sup_vaca<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_labor_sup_vaca; ?>">
 <input class="sc-js-input scFormObjectOdd css_labor_sup_vaca_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_labor_sup_vaca" type=text name="labor_sup_vaca" value="<?php echo $this->form_encode_input($labor_sup_vaca) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=10"; } ?> alt="{datatype: 'decimal', maxLength: 10, precision: 2, decimalSep: '<?php echo str_replace("'", "\'", $this->field_config['labor_sup_vaca']['symbol_dec']); ?>', thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['labor_sup_vaca']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['labor_sup_vaca']['symbol_fmt']; ?>, manualDecimals: true, allowNegative: false, onlyNegative: false, negativePos: <?php echo (4 == $this->field_config['labor_sup_vaca']['format_neg'] ? "'suffix'" : "'prefix'") ?>, alignment: 'left', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_labor_sup_vaca_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_labor_sup_vaca_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 






<?php $sStyleHidden_labor_sup_vaca_dumb = ('' == $sStyleHidden_labor_sup_vaca) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_labor_sup_vaca_dumb" style="<?php echo $sStyleHidden_labor_sup_vaca_dumb; ?>"></TD>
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
   if (!isset($this->nm_new_label['incluye']))
   {
       $this->nm_new_label['incluye'] = "Incluye";
   }
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $incluye = $this->incluye;
   $sStyleHidden_incluye = '';
   if (isset($this->nmgp_cmp_hidden['incluye']) && $this->nmgp_cmp_hidden['incluye'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['incluye']);
       $sStyleHidden_incluye = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_incluye = 'display: none;';
   $sStyleReadInp_incluye = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['incluye']) && $this->nmgp_cmp_readonly['incluye'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['incluye']);
       $sStyleReadLab_incluye = '';
       $sStyleReadInp_incluye = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['incluye']) && $this->nmgp_cmp_hidden['incluye'] == 'off') { $sc_hidden_yes++; ?>
<input type=hidden name="incluye" value="<?php echo $this->form_encode_input($this->incluye) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>
<?php 
  if ($this->nmgp_opcao != "recarga") 
  {
      $this->incluye_1 = explode(";", trim($this->incluye));
  } 
  else
  {
      if (empty($this->incluye))
      {
          $this->incluye_1= array(); 
      } 
      else
      {
          $this->incluye_1= $this->incluye; 
          $this->incluye= ""; 
          foreach ($this->incluye_1 as $cada_incluye)
          {
             if (!empty($incluye))
             {
                 $this->incluye.= ";"; 
             } 
             $this->incluye.= $cada_incluye; 
          } 
      } 
  } 
?> 

    <TD class="scFormDataOdd css_incluye_line" id="hidden_field_data_incluye" style="<?php echo $sStyleHidden_incluye; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_incluye_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_incluye_label" style=""><span id="id_label_incluye"><?php echo $this->nm_new_label['incluye']; ?></span><?php if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_liquidacion_mob']['php_cmp_required']['incluye']) || $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_liquidacion_mob']['php_cmp_required']['incluye'] == "on") { ?> <span class="scFormRequiredOdd">*</span> <?php }?></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["incluye"]) &&  $this->nmgp_cmp_readonly["incluye"] == "on") { 

$incluye_look = "";
 if (in_array("1", $this->incluye_1))  { $incluye_look .= "Vacaciones<br />";} 
 if (in_array("2", $this->incluye_1))  { $incluye_look .= "Prima<br />";} 
 if (in_array("3", $this->incluye_1))  { $incluye_look .= "Cesantias<br />";} 
 if (in_array("4", $this->incluye_1))  { $incluye_look .= "Int. Cesantias<br />";} 
 if (in_array("5", $this->incluye_1))  { $incluye_look .= "Liq. Nomina<br />";} 
 if (in_array("6", $this->incluye_1))  { $incluye_look .= "Saldos x Pagar<br />";} 
?>
<input type="hidden" name="incluye" value="<?php echo $this->form_encode_input($incluye) . "\">" . $incluye_look . ""; ?>
<?php } else { ?>

<?php

$incluye_look = "";
 if (in_array("1", $this->incluye_1))  { $incluye_look .= "Vacaciones<br />";} 
 if (in_array("2", $this->incluye_1))  { $incluye_look .= "Prima<br />";} 
 if (in_array("3", $this->incluye_1))  { $incluye_look .= "Cesantias<br />";} 
 if (in_array("4", $this->incluye_1))  { $incluye_look .= "Int. Cesantias<br />";} 
 if (in_array("5", $this->incluye_1))  { $incluye_look .= "Liq. Nomina<br />";} 
 if (in_array("6", $this->incluye_1))  { $incluye_look .= "Saldos x Pagar<br />";} 
?>
<span id="id_read_on_incluye" class="css_incluye_line" style="<?php echo $sStyleReadLab_incluye; ?>"><?php echo $this->form_format_readonly("incluye", $this->form_encode_input($incluye_look)); ?></span><span id="id_read_off_incluye" class="css_read_off_incluye css_incluye_line" style="<?php echo $sStyleReadInp_incluye; ?>"><TABLE style="border-collapse: collapse; border-width: 0">
<TR>
  <TD style="padding: 0">
<?php echo "<div id=\"idAjaxCheckbox_incluye\" style=\"display: inline-block\" class=\"css_incluye_line\">\r\n"; ?><TABLE cellspacing=0 cellpadding=0 border=0><TR>
  <TD class="scFormDataFontOdd css_incluye_line"><?php $tempOptionId = "id-opt-incluye" . $sc_seq_vert . "-1"; ?>
 <div class="sc switch">
 <input type=checkbox id="<?php echo $tempOptionId ?>" class="sc-ui-checkbox-incluye sc-ui-checkbox-incluye" name="incluye[]" value="1"
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_liquidacion_mob']['Lookup_incluye'][] = '1'; ?>
<?php  if (in_array("1", $this->incluye_1))  { echo " checked" ;} ?> onClick="" ><span></span>
<label for="<?php echo $tempOptionId ?>">Vacaciones</label> </div>
</TD>
  <TD class="scFormDataFontOdd css_incluye_line"><?php $tempOptionId = "id-opt-incluye" . $sc_seq_vert . "-2"; ?>
 <div class="sc switch">
 <input type=checkbox id="<?php echo $tempOptionId ?>" class="sc-ui-checkbox-incluye sc-ui-checkbox-incluye" name="incluye[]" value="2"
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_liquidacion_mob']['Lookup_incluye'][] = '2'; ?>
<?php  if (in_array("2", $this->incluye_1))  { echo " checked" ;} ?> onClick="" ><span></span>
<label for="<?php echo $tempOptionId ?>">Prima</label> </div>
</TD>
</TR>
<TR>
  <TD class="scFormDataFontOdd css_incluye_line"><?php $tempOptionId = "id-opt-incluye" . $sc_seq_vert . "-3"; ?>
 <div class="sc switch">
 <input type=checkbox id="<?php echo $tempOptionId ?>" class="sc-ui-checkbox-incluye sc-ui-checkbox-incluye" name="incluye[]" value="3"
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_liquidacion_mob']['Lookup_incluye'][] = '3'; ?>
<?php  if (in_array("3", $this->incluye_1))  { echo " checked" ;} ?> onClick="" ><span></span>
<label for="<?php echo $tempOptionId ?>">Cesantias</label> </div>
</TD>
  <TD class="scFormDataFontOdd css_incluye_line"><?php $tempOptionId = "id-opt-incluye" . $sc_seq_vert . "-4"; ?>
 <div class="sc switch">
 <input type=checkbox id="<?php echo $tempOptionId ?>" class="sc-ui-checkbox-incluye sc-ui-checkbox-incluye" name="incluye[]" value="4"
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_liquidacion_mob']['Lookup_incluye'][] = '4'; ?>
<?php  if (in_array("4", $this->incluye_1))  { echo " checked" ;} ?> onClick="" ><span></span>
<label for="<?php echo $tempOptionId ?>">Int. Cesantias</label> </div>
</TD>
</TR>
<TR>
  <TD class="scFormDataFontOdd css_incluye_line"><?php $tempOptionId = "id-opt-incluye" . $sc_seq_vert . "-5"; ?>
 <div class="sc switch">
 <input type=checkbox id="<?php echo $tempOptionId ?>" class="sc-ui-checkbox-incluye sc-ui-checkbox-incluye" name="incluye[]" value="5"
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_liquidacion_mob']['Lookup_incluye'][] = '5'; ?>
<?php  if (in_array("5", $this->incluye_1))  { echo " checked" ;} ?> onClick="" ><span></span>
<label for="<?php echo $tempOptionId ?>">Liq. Nomina</label> </div>
</TD>
  <TD class="scFormDataFontOdd css_incluye_line"><?php $tempOptionId = "id-opt-incluye" . $sc_seq_vert . "-6"; ?>
 <div class="sc switch">
 <input type=checkbox id="<?php echo $tempOptionId ?>" class="sc-ui-checkbox-incluye sc-ui-checkbox-incluye" name="incluye[]" value="6"
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_liquidacion_mob']['Lookup_incluye'][] = '6'; ?>
<?php  if (in_array("6", $this->incluye_1))  { echo " checked" ;} ?> onClick="" ><span></span>
<label for="<?php echo $tempOptionId ?>">Saldos x Pagar</label> </div>
</TD>
</TR></TABLE>
<?php echo "</div>\r\n"; ?>  </TD>
</TR>
<TR>
  <TD id="Check_All_incluye" style="padding: 0">
   <IMG SRC="<?php echo $this->Ini->path_img_global; ?>/img_select_all.gif" ALIGN="absmiddle" onClick="nm_marca_check('incluye', 'S'); return false;">&nbsp;
   <IMG SRC="<?php echo $this->Ini->path_img_global; ?>/img_select_none.gif" ALIGN="absmiddle" onClick="nm_limpa_check('incluye', 'S'); return false;">
  </TD>
</TR>
</TABLE>
</span><?php  }?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_incluye_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_incluye_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
   if (!isset($this->nm_new_label['prenomina_ante']))
   {
       $this->nm_new_label['prenomina_ante'] = "LIQUIDAR PRENOMINA (OPCIONAL)";
   }
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $prenomina_ante = $this->prenomina_ante;
   $sStyleHidden_prenomina_ante = '';
   if (isset($this->nmgp_cmp_hidden['prenomina_ante']) && $this->nmgp_cmp_hidden['prenomina_ante'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['prenomina_ante']);
       $sStyleHidden_prenomina_ante = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_prenomina_ante = 'display: none;';
   $sStyleReadInp_prenomina_ante = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['prenomina_ante']) && $this->nmgp_cmp_readonly['prenomina_ante'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['prenomina_ante']);
       $sStyleReadLab_prenomina_ante = '';
       $sStyleReadInp_prenomina_ante = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['prenomina_ante']) && $this->nmgp_cmp_hidden['prenomina_ante'] == 'off') { $sc_hidden_yes++; ?>
<input type=hidden name="prenomina_ante" value="<?php echo $this->form_encode_input($this->prenomina_ante) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_prenomina_ante_line" id="hidden_field_data_prenomina_ante" style="<?php echo $sStyleHidden_prenomina_ante; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_prenomina_ante_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_prenomina_ante_label" style=""><span id="id_label_prenomina_ante"><?php echo $this->nm_new_label['prenomina_ante']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["prenomina_ante"]) &&  $this->nmgp_cmp_readonly["prenomina_ante"] == "on") { 
 
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_liquidacion_mob']['Lookup_prenomina_ante']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_liquidacion_mob']['Lookup_prenomina_ante'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_liquidacion_mob']['Lookup_prenomina_ante']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_liquidacion_mob']['Lookup_prenomina_ante'] = array(); 
}
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_liquidacion_mob']['Lookup_prenomina_ante']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_liquidacion_mob']['Lookup_prenomina_ante'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_liquidacion_mob']['Lookup_prenomina_ante']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_liquidacion_mob']['Lookup_prenomina_ante'] = array(); 
    }

   $old_value_fecha_proc = $this->fecha_proc;
   $old_value_empleado = $this->empleado;
   $old_value_fecha_ingreso = $this->fecha_ingreso;
   $old_value_fecha_terminacion = $this->fecha_terminacion;
   $old_value_tiempo_contrato = $this->tiempo_contrato;
   $old_value_tot_tiempo_laborado = $this->tot_tiempo_laborado;
   $old_value_salario_dev = $this->salario_dev;
   $old_value_horas_sup = $this->horas_sup;
   $old_value_dias_ano = $this->dias_ano;
   $old_value_dias_vaca = $this->dias_vaca;
   $old_value_labor_sup_vaca = $this->labor_sup_vaca;
   $old_value_total_debito = $this->total_debito;
   $old_value_total_credito = $this->total_credito;
   $old_value_sueldo_promedio = $this->sueldo_promedio;
   $old_value_sld_bas_cesa = $this->sld_bas_cesa;
   $old_value_cesantias = $this->cesantias;
   $old_value_sld_base_prima = $this->sld_base_prima;
   $old_value_cant_prima = $this->cant_prima;
   $old_value_prima = $this->prima;
   $old_value_sld_base_vaca = $this->sld_base_vaca;
   $old_value_cant_vacas = $this->cant_vacas;
   $old_value_vacaciones = $this->vacaciones;
   $old_value_dif_vacas = $this->dif_vacas;
   $old_value_intereses_cesantias = $this->intereses_cesantias;
   $old_value_indemnizacion = $this->indemnizacion;
   $old_value_cesa_x_pagar = $this->cesa_x_pagar;
   $old_value_int_x_pagar = $this->int_x_pagar;
   $old_value_causa_cesa = $this->causa_cesa;
   $old_value_causa_int = $this->causa_int;
   $old_value_estado = $this->estado;
   $old_value_dif_prima = $this->dif_prima;
   $old_value_dif_cesa = $this->dif_cesa;
   $old_value_dif_intcesa = $this->dif_intcesa;
   $this->nm_tira_formatacao();
   $this->nm_converte_datas(false);


   $unformatted_value_fecha_proc = $this->fecha_proc;
   $unformatted_value_empleado = $this->empleado;
   $unformatted_value_fecha_ingreso = $this->fecha_ingreso;
   $unformatted_value_fecha_terminacion = $this->fecha_terminacion;
   $unformatted_value_tiempo_contrato = $this->tiempo_contrato;
   $unformatted_value_tot_tiempo_laborado = $this->tot_tiempo_laborado;
   $unformatted_value_salario_dev = $this->salario_dev;
   $unformatted_value_horas_sup = $this->horas_sup;
   $unformatted_value_dias_ano = $this->dias_ano;
   $unformatted_value_dias_vaca = $this->dias_vaca;
   $unformatted_value_labor_sup_vaca = $this->labor_sup_vaca;
   $unformatted_value_total_debito = $this->total_debito;
   $unformatted_value_total_credito = $this->total_credito;
   $unformatted_value_sueldo_promedio = $this->sueldo_promedio;
   $unformatted_value_sld_bas_cesa = $this->sld_bas_cesa;
   $unformatted_value_cesantias = $this->cesantias;
   $unformatted_value_sld_base_prima = $this->sld_base_prima;
   $unformatted_value_cant_prima = $this->cant_prima;
   $unformatted_value_prima = $this->prima;
   $unformatted_value_sld_base_vaca = $this->sld_base_vaca;
   $unformatted_value_cant_vacas = $this->cant_vacas;
   $unformatted_value_vacaciones = $this->vacaciones;
   $unformatted_value_dif_vacas = $this->dif_vacas;
   $unformatted_value_intereses_cesantias = $this->intereses_cesantias;
   $unformatted_value_indemnizacion = $this->indemnizacion;
   $unformatted_value_cesa_x_pagar = $this->cesa_x_pagar;
   $unformatted_value_int_x_pagar = $this->int_x_pagar;
   $unformatted_value_causa_cesa = $this->causa_cesa;
   $unformatted_value_causa_int = $this->causa_int;
   $unformatted_value_estado = $this->estado;
   $unformatted_value_dif_prima = $this->dif_prima;
   $unformatted_value_dif_cesa = $this->dif_cesa;
   $unformatted_value_dif_intcesa = $this->dif_intcesa;

   $nm_comando = "SELECT id_pago,  concat('PRE: ',id_pago,' - ',finicial,' al ', ffinal,' --> ',(IF(empresa=0,'Todos',(SELECT c.nomcomercial FROM empresa as c where c.codigoempresa=empresa))))  FROM rh_pagos where liquidado != 'TRUE' ORDER BY finicial";

   $this->fecha_proc = $old_value_fecha_proc;
   $this->empleado = $old_value_empleado;
   $this->fecha_ingreso = $old_value_fecha_ingreso;
   $this->fecha_terminacion = $old_value_fecha_terminacion;
   $this->tiempo_contrato = $old_value_tiempo_contrato;
   $this->tot_tiempo_laborado = $old_value_tot_tiempo_laborado;
   $this->salario_dev = $old_value_salario_dev;
   $this->horas_sup = $old_value_horas_sup;
   $this->dias_ano = $old_value_dias_ano;
   $this->dias_vaca = $old_value_dias_vaca;
   $this->labor_sup_vaca = $old_value_labor_sup_vaca;
   $this->total_debito = $old_value_total_debito;
   $this->total_credito = $old_value_total_credito;
   $this->sueldo_promedio = $old_value_sueldo_promedio;
   $this->sld_bas_cesa = $old_value_sld_bas_cesa;
   $this->cesantias = $old_value_cesantias;
   $this->sld_base_prima = $old_value_sld_base_prima;
   $this->cant_prima = $old_value_cant_prima;
   $this->prima = $old_value_prima;
   $this->sld_base_vaca = $old_value_sld_base_vaca;
   $this->cant_vacas = $old_value_cant_vacas;
   $this->vacaciones = $old_value_vacaciones;
   $this->dif_vacas = $old_value_dif_vacas;
   $this->intereses_cesantias = $old_value_intereses_cesantias;
   $this->indemnizacion = $old_value_indemnizacion;
   $this->cesa_x_pagar = $old_value_cesa_x_pagar;
   $this->int_x_pagar = $old_value_int_x_pagar;
   $this->causa_cesa = $old_value_causa_cesa;
   $this->causa_int = $old_value_causa_int;
   $this->estado = $old_value_estado;
   $this->dif_prima = $old_value_dif_prima;
   $this->dif_cesa = $old_value_dif_cesa;
   $this->dif_intcesa = $old_value_dif_intcesa;

   $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_comando;
   $_SESSION['scriptcase']['sc_sql_ult_conexao'] = '';
   if ($nm_comando != "" && $rs = $this->Db->Execute($nm_comando))
   {
       while (!$rs->EOF) 
       { 
              $nmgp_def_dados .= $rs->fields[1] . "?#?" ; 
              $nmgp_def_dados .= $rs->fields[0] . "?#?N?@?" ; 
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_liquidacion_mob']['Lookup_prenomina_ante'][] = $rs->fields[0];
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
   $prenomina_ante_look = ""; 
   $todox = str_replace("?#?@?#?", "?#?@ ?#?", trim($nmgp_def_dados)) ; 
   $todo  = explode("?@?", $todox) ; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->prenomina_ante_1))
          {
              foreach ($this->prenomina_ante_1 as $tmp_prenomina_ante)
              {
                  if (trim($tmp_prenomina_ante) === trim($cadaselect[1])) { $prenomina_ante_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->prenomina_ante) === trim($cadaselect[1])) { $prenomina_ante_look .= $cadaselect[0]; } 
          $x++; 
   }

?>
<input type="hidden" name="prenomina_ante" value="<?php echo $this->form_encode_input($prenomina_ante) . "\">" . $prenomina_ante_look . ""; ?>
<?php } else { ?>
<?php
   $todo = $this->Form_lookup_prenomina_ante();
   $x = 0 ; 
   $prenomina_ante_look = ""; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->prenomina_ante_1))
          {
              foreach ($this->prenomina_ante_1 as $tmp_prenomina_ante)
              {
                  if (trim($tmp_prenomina_ante) === trim($cadaselect[1])) { $prenomina_ante_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->prenomina_ante) === trim($cadaselect[1])) { $prenomina_ante_look .= $cadaselect[0]; } 
          $x++; 
   }
          if (empty($prenomina_ante_look))
          {
              $prenomina_ante_look = $this->prenomina_ante;
          }
   $x = 0; 
   echo "<span id=\"id_read_on_prenomina_ante\" class=\"css_prenomina_ante_line\" style=\"" .  $sStyleReadLab_prenomina_ante . "\">" . $this->form_format_readonly("prenomina_ante", $this->form_encode_input($prenomina_ante_look)) . "</span><span id=\"id_read_off_prenomina_ante\" class=\"css_read_off_prenomina_ante" . $this->classes_100perc_fields['span_input'] . "\" style=\"white-space: nowrap; " . $sStyleReadInp_prenomina_ante . "\">";
   echo " <span id=\"idAjaxSelect_prenomina_ante\" class=\"" . $this->classes_100perc_fields['span_select'] . "\"><select class=\"sc-js-input scFormObjectOdd css_prenomina_ante_obj" . $this->classes_100perc_fields['input'] . "\" style=\"\" id=\"id_sc_field_prenomina_ante\" name=\"prenomina_ante\" size=\"1\" alt=\"{type: 'select', enterTab: false}\">" ; 
   echo "\r" ; 
   $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_liquidacion_mob']['Lookup_prenomina_ante'][] = ''; 
   echo "  <option value=\"\">" . str_replace("<", "&lt;"," ") . "</option>" ; 
   while (!empty($todo[$x]) && !$nm_nao_carga) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          echo "  <option value=\"$cadaselect[1]\"" ; 
          if (trim($this->prenomina_ante) === trim($cadaselect[1])) 
          {
              echo " selected" ; 
          }
          if (strtoupper($cadaselect[2]) == "S") 
          {
              if (empty($this->prenomina_ante)) 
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
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_prenomina_ante_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_prenomina_ante_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 






<?php $sStyleHidden_prenomina_ante_dumb = ('' == $sStyleHidden_prenomina_ante) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_prenomina_ante_dumb" style="<?php echo $sStyleHidden_prenomina_ante_dumb; ?>"></TD>
   </tr>
<?php $sc_hidden_no = 1; ?>
</TABLE></div><!-- bloco_f -->
   </td>
   </tr></table>
   <a name="bloco_2"></a>
   <table width="100%" height="100%" cellpadding="0" cellspacing=0><tr valign="top"><td width="100%" height="">
<div id="div_hidden_bloco_2"><!-- bloco_c -->
<TABLE align="center" id="hidden_bloco_2" class="scFormTable<?php echo $this->classes_100perc_fields['table'] ?>" width="100%" style="height: 100%;"><?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['total_debito']))
    {
        $this->nm_new_label['total_debito'] = "Total Debito";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $total_debito = $this->total_debito;
   $sStyleHidden_total_debito = '';
   if (isset($this->nmgp_cmp_hidden['total_debito']) && $this->nmgp_cmp_hidden['total_debito'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['total_debito']);
       $sStyleHidden_total_debito = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_total_debito = 'display: none;';
   $sStyleReadInp_total_debito = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['total_debito']) && $this->nmgp_cmp_readonly['total_debito'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['total_debito']);
       $sStyleReadLab_total_debito = '';
       $sStyleReadInp_total_debito = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['total_debito']) && $this->nmgp_cmp_hidden['total_debito'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="total_debito" value="<?php echo $this->form_encode_input($total_debito) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_total_debito_line" id="hidden_field_data_total_debito" style="<?php echo $sStyleHidden_total_debito; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_total_debito_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_total_debito_label" style=""><span id="id_label_total_debito"><?php echo $this->nm_new_label['total_debito']; ?></span></span><br><input type="hidden" name="total_debito" value="<?php echo $this->form_encode_input($total_debito); ?>"><span id="id_ajax_label_total_debito"><?php echo nl2br($total_debito); ?></span>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_total_debito_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_total_debito_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['total_credito']))
    {
        $this->nm_new_label['total_credito'] = "Total Credito";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $total_credito = $this->total_credito;
   $sStyleHidden_total_credito = '';
   if (isset($this->nmgp_cmp_hidden['total_credito']) && $this->nmgp_cmp_hidden['total_credito'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['total_credito']);
       $sStyleHidden_total_credito = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_total_credito = 'display: none;';
   $sStyleReadInp_total_credito = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['total_credito']) && $this->nmgp_cmp_readonly['total_credito'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['total_credito']);
       $sStyleReadLab_total_credito = '';
       $sStyleReadInp_total_credito = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['total_credito']) && $this->nmgp_cmp_hidden['total_credito'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="total_credito" value="<?php echo $this->form_encode_input($total_credito) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_total_credito_line" id="hidden_field_data_total_credito" style="<?php echo $sStyleHidden_total_credito; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_total_credito_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_total_credito_label" style=""><span id="id_label_total_credito"><?php echo $this->nm_new_label['total_credito']; ?></span></span><br><input type="hidden" name="total_credito" value="<?php echo $this->form_encode_input($total_credito); ?>"><span id="id_ajax_label_total_credito"><?php echo nl2br($total_credito); ?></span>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_total_credito_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_total_credito_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>
<?php
           if ('novo' != $this->nmgp_opcao && !isset($this->nmgp_cmp_readonly['sueldo_promedio']))
           {
               $this->nmgp_cmp_readonly['sueldo_promedio'] = 'on';
           }
?>


   <?php
    if (!isset($this->nm_new_label['ver']))
    {
        $this->nm_new_label['ver'] = "";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $ver = $this->ver;
   $sStyleHidden_ver = '';
   if (isset($this->nmgp_cmp_hidden['ver']) && $this->nmgp_cmp_hidden['ver'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['ver']);
       $sStyleHidden_ver = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_ver = 'display: none;';
   $sStyleReadInp_ver = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['ver']) && $this->nmgp_cmp_readonly['ver'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['ver']);
       $sStyleReadLab_ver = '';
       $sStyleReadInp_ver = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['ver']) && $this->nmgp_cmp_hidden['ver'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="ver" value="<?php echo $this->form_encode_input($ver) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_ver_line" id="hidden_field_data_ver" style="<?php echo $sStyleHidden_ver; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_ver_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_ver_label" style=""><span id="id_label_ver"><?php echo $this->nm_new_label['ver']; ?></span></span><br><span id="id_read_on_ver css_ver_line" style="<?php echo $sStyleReadLab_ver; ?>"><?php echo $fieldContent; ?></span><span id="id_read_off_ver" class="css_read_off_ver" style="<?php echo $sStyleReadInp_ver; ?>">&nbsp;<a class="scFormLinkOdd" href="javascript:nm_gp_submit('<?php echo $this->Ini->link_grid_asientos_detalles_formularios_cons . "', '$this->nm_location', 'maestro_asi*scin" . $this->nmgp_dados_form['id_liquidacion'] . "*scoutformulario_asi*scin41*scout', 'inicio', '_blank', '0', '0', 'grid_asientos_detalles_formularios')\">"  ; ?><?php echo $ver?></a></span><input type="hidden" name="ver" value="<?php echo $this->form_encode_input($ver); ?>">
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_ver_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_ver_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 






<?php $sStyleHidden_ver_dumb = ('' == $sStyleHidden_ver) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_ver_dumb" style="<?php echo $sStyleHidden_ver_dumb; ?>"></TD>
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
       <TD align="" valign="" class="scFormBlockFont"><?php if ('' != $this->Ini->Block_img_exp && '' != $this->Ini->Block_img_col && !$this->Ini->Export_img_zip) { echo "<table style=\"border-collapse: collapse; height: 100%; width: 100%\"><tr><td style=\"vertical-align: middle; border-width: 0px; padding: 0px 2px 0px 0px\"><img id=\"SC_blk_pdf3\" src=\"" . $this->Ini->path_icones . "/" . $this->Ini->Block_img_col . "\" style=\"border: 0px; float: left\" class=\"sc-ui-block-control\"></td><td style=\"border-width: 0px; padding: 0px; width: 100%;\" class=\"scFormBlockAlign\">"; } ?>VALORES<?php if ('' != $this->Ini->Block_img_exp && '' != $this->Ini->Block_img_col && !$this->Ini->Export_img_zip) { echo "</td></tr></table>"; } ?></TD>
       
      </TR>
     </TABLE>
    </TD>




   </tr>
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>
<?php
           if ('novo' != $this->nmgp_opcao && !isset($this->nmgp_cmp_readonly['sld_bas_cesa']))
           {
               $this->nmgp_cmp_readonly['sld_bas_cesa'] = 'on';
           }
?>


   <?php
    if (!isset($this->nm_new_label['sueldo_promedio']))
    {
        $this->nm_new_label['sueldo_promedio'] = "Sueldo Promedio";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $sueldo_promedio = $this->sueldo_promedio;
   $sStyleHidden_sueldo_promedio = '';
   if (isset($this->nmgp_cmp_hidden['sueldo_promedio']) && $this->nmgp_cmp_hidden['sueldo_promedio'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['sueldo_promedio']);
       $sStyleHidden_sueldo_promedio = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_sueldo_promedio = 'display: none;';
   $sStyleReadInp_sueldo_promedio = '';
   if (/*($this->nmgp_opcao != "novo" && $this->nmgp_opc_ant != "incluir") || */(isset($this->nmgp_cmp_readonly["sueldo_promedio"]) &&  $this->nmgp_cmp_readonly["sueldo_promedio"] == "on"))
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['sueldo_promedio']);
       $sStyleReadLab_sueldo_promedio = '';
       $sStyleReadInp_sueldo_promedio = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['sueldo_promedio']) && $this->nmgp_cmp_hidden['sueldo_promedio'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="sueldo_promedio" value="<?php echo $this->form_encode_input($sueldo_promedio) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_sueldo_promedio_line" id="hidden_field_data_sueldo_promedio" style="<?php echo $sStyleHidden_sueldo_promedio; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_sueldo_promedio_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_sueldo_promedio_label" style=""><span id="id_label_sueldo_promedio"><?php echo $this->nm_new_label['sueldo_promedio']; ?></span></span><br>
<?php if ($bTestReadOnly && ($this->nmgp_opcao != "novo" && $this->nmgp_opc_ant != "incluir") || (isset($this->nmgp_cmp_readonly["sueldo_promedio"]) &&  $this->nmgp_cmp_readonly["sueldo_promedio"] == "on")) { 

 ?>
<input type="hidden" name="sueldo_promedio" value="<?php echo $this->form_encode_input($sueldo_promedio) . "\"><span id=\"id_ajax_label_sueldo_promedio\">" . $sueldo_promedio . "</span>"; ?>
<?php } else { ?>
<span id="id_read_on_sueldo_promedio" class="sc-ui-readonly-sueldo_promedio css_sueldo_promedio_line" style="<?php echo $sStyleReadLab_sueldo_promedio; ?>"><?php echo $this->form_format_readonly("sueldo_promedio", $this->form_encode_input($this->sueldo_promedio)); ?></span><span id="id_read_off_sueldo_promedio" class="css_read_off_sueldo_promedio<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_sueldo_promedio; ?>">
 <input class="sc-js-input scFormObjectOdd css_sueldo_promedio_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_sueldo_promedio" type=text name="sueldo_promedio" value="<?php echo $this->form_encode_input($sueldo_promedio) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=11"; } ?> alt="{datatype: 'decimal', maxLength: 11, precision: 2, decimalSep: '<?php echo str_replace("'", "\'", $this->field_config['sueldo_promedio']['symbol_dec']); ?>', thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['sueldo_promedio']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['sueldo_promedio']['symbol_fmt']; ?>, manualDecimals: false, allowNegative: false, onlyNegative: false, negativePos: <?php echo (4 == $this->field_config['sueldo_promedio']['format_neg'] ? "'suffix'" : "'prefix'") ?>, alignment: 'left', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_sueldo_promedio_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_sueldo_promedio_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['sld_bas_cesa']))
    {
        $this->nm_new_label['sld_bas_cesa'] = "Sueldo Base Cesantias";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $sld_bas_cesa = $this->sld_bas_cesa;
   $sStyleHidden_sld_bas_cesa = '';
   if (isset($this->nmgp_cmp_hidden['sld_bas_cesa']) && $this->nmgp_cmp_hidden['sld_bas_cesa'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['sld_bas_cesa']);
       $sStyleHidden_sld_bas_cesa = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_sld_bas_cesa = 'display: none;';
   $sStyleReadInp_sld_bas_cesa = '';
   if (/*($this->nmgp_opcao != "novo" && $this->nmgp_opc_ant != "incluir") || */(isset($this->nmgp_cmp_readonly["sld_bas_cesa"]) &&  $this->nmgp_cmp_readonly["sld_bas_cesa"] == "on"))
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['sld_bas_cesa']);
       $sStyleReadLab_sld_bas_cesa = '';
       $sStyleReadInp_sld_bas_cesa = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['sld_bas_cesa']) && $this->nmgp_cmp_hidden['sld_bas_cesa'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="sld_bas_cesa" value="<?php echo $this->form_encode_input($sld_bas_cesa) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_sld_bas_cesa_line" id="hidden_field_data_sld_bas_cesa" style="<?php echo $sStyleHidden_sld_bas_cesa; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_sld_bas_cesa_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_sld_bas_cesa_label" style=""><span id="id_label_sld_bas_cesa"><?php echo $this->nm_new_label['sld_bas_cesa']; ?></span></span><br>
<?php if ($bTestReadOnly && ($this->nmgp_opcao != "novo" && $this->nmgp_opc_ant != "incluir") || (isset($this->nmgp_cmp_readonly["sld_bas_cesa"]) &&  $this->nmgp_cmp_readonly["sld_bas_cesa"] == "on")) { 

 ?>
<input type="hidden" name="sld_bas_cesa" value="<?php echo $this->form_encode_input($sld_bas_cesa) . "\"><span id=\"id_ajax_label_sld_bas_cesa\">" . $sld_bas_cesa . "</span>"; ?>
<?php } else { ?>
<span id="id_read_on_sld_bas_cesa" class="sc-ui-readonly-sld_bas_cesa css_sld_bas_cesa_line" style="<?php echo $sStyleReadLab_sld_bas_cesa; ?>"><?php echo $this->form_format_readonly("sld_bas_cesa", $this->form_encode_input($this->sld_bas_cesa)); ?></span><span id="id_read_off_sld_bas_cesa" class="css_read_off_sld_bas_cesa<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_sld_bas_cesa; ?>">
 <input class="sc-js-input scFormObjectOdd css_sld_bas_cesa_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_sld_bas_cesa" type=text name="sld_bas_cesa" value="<?php echo $this->form_encode_input($sld_bas_cesa) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=11"; } ?> alt="{datatype: 'decimal', maxLength: 11, precision: 2, decimalSep: '<?php echo str_replace("'", "\'", $this->field_config['sld_bas_cesa']['symbol_dec']); ?>', thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['sld_bas_cesa']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['sld_bas_cesa']['symbol_fmt']; ?>, manualDecimals: false, allowNegative: false, onlyNegative: false, negativePos: <?php echo (4 == $this->field_config['sld_bas_cesa']['format_neg'] ? "'suffix'" : "'prefix'") ?>, alignment: 'left', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_sld_bas_cesa_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_sld_bas_cesa_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>
<?php
           if ('novo' != $this->nmgp_opcao && !isset($this->nmgp_cmp_readonly['sld_base_prima']))
           {
               $this->nmgp_cmp_readonly['sld_base_prima'] = 'on';
           }
?>


   <?php
    if (!isset($this->nm_new_label['cesantias']))
    {
        $this->nm_new_label['cesantias'] = "Cesantias";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $cesantias = $this->cesantias;
   $sStyleHidden_cesantias = '';
   if (isset($this->nmgp_cmp_hidden['cesantias']) && $this->nmgp_cmp_hidden['cesantias'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['cesantias']);
       $sStyleHidden_cesantias = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_cesantias = 'display: none;';
   $sStyleReadInp_cesantias = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['cesantias']) && $this->nmgp_cmp_readonly['cesantias'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['cesantias']);
       $sStyleReadLab_cesantias = '';
       $sStyleReadInp_cesantias = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['cesantias']) && $this->nmgp_cmp_hidden['cesantias'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="cesantias" value="<?php echo $this->form_encode_input($cesantias) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_cesantias_line" id="hidden_field_data_cesantias" style="<?php echo $sStyleHidden_cesantias; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_cesantias_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_cesantias_label" style=""><span id="id_label_cesantias"><?php echo $this->nm_new_label['cesantias']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["cesantias"]) &&  $this->nmgp_cmp_readonly["cesantias"] == "on") { 

 ?>
<input type="hidden" name="cesantias" value="<?php echo $this->form_encode_input($cesantias) . "\">" . $cesantias . ""; ?>
<?php } else { ?>
<span id="id_read_on_cesantias" class="sc-ui-readonly-cesantias css_cesantias_line" style="<?php echo $sStyleReadLab_cesantias; ?>"><?php echo $this->form_format_readonly("cesantias", $this->form_encode_input($this->cesantias)); ?></span><span id="id_read_off_cesantias" class="css_read_off_cesantias<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_cesantias; ?>">
 <input class="sc-js-input scFormObjectOdd css_cesantias_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_cesantias" type=text name="cesantias" value="<?php echo $this->form_encode_input($cesantias) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=11"; } ?> alt="{datatype: 'decimal', maxLength: 11, precision: 2, decimalSep: '<?php echo str_replace("'", "\'", $this->field_config['cesantias']['symbol_dec']); ?>', thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['cesantias']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['cesantias']['symbol_fmt']; ?>, manualDecimals: false, allowNegative: false, onlyNegative: false, negativePos: <?php echo (4 == $this->field_config['cesantias']['format_neg'] ? "'suffix'" : "'prefix'") ?>, alignment: 'left', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_cesantias_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_cesantias_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>
<?php
           if ('novo' != $this->nmgp_opcao && !isset($this->nmgp_cmp_readonly['cant_prima']))
           {
               $this->nmgp_cmp_readonly['cant_prima'] = 'on';
           }
?>


   <?php
    if (!isset($this->nm_new_label['sld_base_prima']))
    {
        $this->nm_new_label['sld_base_prima'] = "Sueldo Base Prima";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $sld_base_prima = $this->sld_base_prima;
   $sStyleHidden_sld_base_prima = '';
   if (isset($this->nmgp_cmp_hidden['sld_base_prima']) && $this->nmgp_cmp_hidden['sld_base_prima'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['sld_base_prima']);
       $sStyleHidden_sld_base_prima = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_sld_base_prima = 'display: none;';
   $sStyleReadInp_sld_base_prima = '';
   if (/*($this->nmgp_opcao != "novo" && $this->nmgp_opc_ant != "incluir") || */(isset($this->nmgp_cmp_readonly["sld_base_prima"]) &&  $this->nmgp_cmp_readonly["sld_base_prima"] == "on"))
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['sld_base_prima']);
       $sStyleReadLab_sld_base_prima = '';
       $sStyleReadInp_sld_base_prima = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['sld_base_prima']) && $this->nmgp_cmp_hidden['sld_base_prima'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="sld_base_prima" value="<?php echo $this->form_encode_input($sld_base_prima) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_sld_base_prima_line" id="hidden_field_data_sld_base_prima" style="<?php echo $sStyleHidden_sld_base_prima; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_sld_base_prima_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_sld_base_prima_label" style=""><span id="id_label_sld_base_prima"><?php echo $this->nm_new_label['sld_base_prima']; ?></span></span><br>
<?php if ($bTestReadOnly && ($this->nmgp_opcao != "novo" && $this->nmgp_opc_ant != "incluir") || (isset($this->nmgp_cmp_readonly["sld_base_prima"]) &&  $this->nmgp_cmp_readonly["sld_base_prima"] == "on")) { 

 ?>
<input type="hidden" name="sld_base_prima" value="<?php echo $this->form_encode_input($sld_base_prima) . "\"><span id=\"id_ajax_label_sld_base_prima\">" . $sld_base_prima . "</span>"; ?>
<?php } else { ?>
<span id="id_read_on_sld_base_prima" class="sc-ui-readonly-sld_base_prima css_sld_base_prima_line" style="<?php echo $sStyleReadLab_sld_base_prima; ?>"><?php echo $this->form_format_readonly("sld_base_prima", $this->form_encode_input($this->sld_base_prima)); ?></span><span id="id_read_off_sld_base_prima" class="css_read_off_sld_base_prima<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_sld_base_prima; ?>">
 <input class="sc-js-input scFormObjectOdd css_sld_base_prima_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_sld_base_prima" type=text name="sld_base_prima" value="<?php echo $this->form_encode_input($sld_base_prima) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=11"; } ?> alt="{datatype: 'decimal', maxLength: 11, precision: 2, decimalSep: '<?php echo str_replace("'", "\'", $this->field_config['sld_base_prima']['symbol_dec']); ?>', thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['sld_base_prima']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['sld_base_prima']['symbol_fmt']; ?>, manualDecimals: false, allowNegative: false, onlyNegative: false, negativePos: <?php echo (4 == $this->field_config['sld_base_prima']['format_neg'] ? "'suffix'" : "'prefix'") ?>, alignment: 'left', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_sld_base_prima_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_sld_base_prima_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['cant_prima']))
    {
        $this->nm_new_label['cant_prima'] = "Cant. Prima";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $cant_prima = $this->cant_prima;
   $sStyleHidden_cant_prima = '';
   if (isset($this->nmgp_cmp_hidden['cant_prima']) && $this->nmgp_cmp_hidden['cant_prima'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['cant_prima']);
       $sStyleHidden_cant_prima = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_cant_prima = 'display: none;';
   $sStyleReadInp_cant_prima = '';
   if (/*($this->nmgp_opcao != "novo" && $this->nmgp_opc_ant != "incluir") || */(isset($this->nmgp_cmp_readonly["cant_prima"]) &&  $this->nmgp_cmp_readonly["cant_prima"] == "on"))
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['cant_prima']);
       $sStyleReadLab_cant_prima = '';
       $sStyleReadInp_cant_prima = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['cant_prima']) && $this->nmgp_cmp_hidden['cant_prima'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="cant_prima" value="<?php echo $this->form_encode_input($cant_prima) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_cant_prima_line" id="hidden_field_data_cant_prima" style="<?php echo $sStyleHidden_cant_prima; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_cant_prima_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_cant_prima_label" style=""><span id="id_label_cant_prima"><?php echo $this->nm_new_label['cant_prima']; ?></span></span><br>
<?php if ($bTestReadOnly && ($this->nmgp_opcao != "novo" && $this->nmgp_opc_ant != "incluir") || (isset($this->nmgp_cmp_readonly["cant_prima"]) &&  $this->nmgp_cmp_readonly["cant_prima"] == "on")) { 

 ?>
<input type="hidden" name="cant_prima" value="<?php echo $this->form_encode_input($cant_prima) . "\"><span id=\"id_ajax_label_cant_prima\">" . $cant_prima . "</span>"; ?>
<?php } else { ?>
<span id="id_read_on_cant_prima" class="sc-ui-readonly-cant_prima css_cant_prima_line" style="<?php echo $sStyleReadLab_cant_prima; ?>"><?php echo $this->form_format_readonly("cant_prima", $this->form_encode_input($this->cant_prima)); ?></span><span id="id_read_off_cant_prima" class="css_read_off_cant_prima<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_cant_prima; ?>">
 <input class="sc-js-input scFormObjectOdd css_cant_prima_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_cant_prima" type=text name="cant_prima" value="<?php echo $this->form_encode_input($cant_prima) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=11"; } ?> alt="{datatype: 'decimal', maxLength: 11, precision: 2, decimalSep: '<?php echo str_replace("'", "\'", $this->field_config['cant_prima']['symbol_dec']); ?>', thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['cant_prima']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['cant_prima']['symbol_fmt']; ?>, manualDecimals: false, allowNegative: false, onlyNegative: false, negativePos: <?php echo (4 == $this->field_config['cant_prima']['format_neg'] ? "'suffix'" : "'prefix'") ?>, alignment: 'left', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_cant_prima_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_cant_prima_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>
<?php
           if ('novo' != $this->nmgp_opcao && !isset($this->nmgp_cmp_readonly['sld_base_vaca']))
           {
               $this->nmgp_cmp_readonly['sld_base_vaca'] = 'on';
           }
?>


   <?php
    if (!isset($this->nm_new_label['prima']))
    {
        $this->nm_new_label['prima'] = "Prima";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $prima = $this->prima;
   $sStyleHidden_prima = '';
   if (isset($this->nmgp_cmp_hidden['prima']) && $this->nmgp_cmp_hidden['prima'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['prima']);
       $sStyleHidden_prima = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_prima = 'display: none;';
   $sStyleReadInp_prima = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['prima']) && $this->nmgp_cmp_readonly['prima'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['prima']);
       $sStyleReadLab_prima = '';
       $sStyleReadInp_prima = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['prima']) && $this->nmgp_cmp_hidden['prima'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="prima" value="<?php echo $this->form_encode_input($prima) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_prima_line" id="hidden_field_data_prima" style="<?php echo $sStyleHidden_prima; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_prima_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_prima_label" style=""><span id="id_label_prima"><?php echo $this->nm_new_label['prima']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["prima"]) &&  $this->nmgp_cmp_readonly["prima"] == "on") { 

 ?>
<input type="hidden" name="prima" value="<?php echo $this->form_encode_input($prima) . "\">" . $prima . ""; ?>
<?php } else { ?>
<span id="id_read_on_prima" class="sc-ui-readonly-prima css_prima_line" style="<?php echo $sStyleReadLab_prima; ?>"><?php echo $this->form_format_readonly("prima", $this->form_encode_input($this->prima)); ?></span><span id="id_read_off_prima" class="css_read_off_prima<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_prima; ?>">
 <input class="sc-js-input scFormObjectOdd css_prima_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_prima" type=text name="prima" value="<?php echo $this->form_encode_input($prima) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=11"; } ?> alt="{datatype: 'decimal', maxLength: 11, precision: 2, decimalSep: '<?php echo str_replace("'", "\'", $this->field_config['prima']['symbol_dec']); ?>', thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['prima']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['prima']['symbol_fmt']; ?>, manualDecimals: false, allowNegative: false, onlyNegative: false, negativePos: <?php echo (4 == $this->field_config['prima']['format_neg'] ? "'suffix'" : "'prefix'") ?>, alignment: 'left', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_prima_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_prima_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>
<?php
           if ('novo' != $this->nmgp_opcao && !isset($this->nmgp_cmp_readonly['cant_vacas']))
           {
               $this->nmgp_cmp_readonly['cant_vacas'] = 'on';
           }
?>


   <?php
    if (!isset($this->nm_new_label['sld_base_vaca']))
    {
        $this->nm_new_label['sld_base_vaca'] = "Sueldo Base Vacaciones";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $sld_base_vaca = $this->sld_base_vaca;
   $sStyleHidden_sld_base_vaca = '';
   if (isset($this->nmgp_cmp_hidden['sld_base_vaca']) && $this->nmgp_cmp_hidden['sld_base_vaca'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['sld_base_vaca']);
       $sStyleHidden_sld_base_vaca = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_sld_base_vaca = 'display: none;';
   $sStyleReadInp_sld_base_vaca = '';
   if (/*($this->nmgp_opcao != "novo" && $this->nmgp_opc_ant != "incluir") || */(isset($this->nmgp_cmp_readonly["sld_base_vaca"]) &&  $this->nmgp_cmp_readonly["sld_base_vaca"] == "on"))
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['sld_base_vaca']);
       $sStyleReadLab_sld_base_vaca = '';
       $sStyleReadInp_sld_base_vaca = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['sld_base_vaca']) && $this->nmgp_cmp_hidden['sld_base_vaca'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="sld_base_vaca" value="<?php echo $this->form_encode_input($sld_base_vaca) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_sld_base_vaca_line" id="hidden_field_data_sld_base_vaca" style="<?php echo $sStyleHidden_sld_base_vaca; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_sld_base_vaca_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_sld_base_vaca_label" style=""><span id="id_label_sld_base_vaca"><?php echo $this->nm_new_label['sld_base_vaca']; ?></span></span><br>
<?php if ($bTestReadOnly && ($this->nmgp_opcao != "novo" && $this->nmgp_opc_ant != "incluir") || (isset($this->nmgp_cmp_readonly["sld_base_vaca"]) &&  $this->nmgp_cmp_readonly["sld_base_vaca"] == "on")) { 

 ?>
<input type="hidden" name="sld_base_vaca" value="<?php echo $this->form_encode_input($sld_base_vaca) . "\"><span id=\"id_ajax_label_sld_base_vaca\">" . $sld_base_vaca . "</span>"; ?>
<?php } else { ?>
<span id="id_read_on_sld_base_vaca" class="sc-ui-readonly-sld_base_vaca css_sld_base_vaca_line" style="<?php echo $sStyleReadLab_sld_base_vaca; ?>"><?php echo $this->form_format_readonly("sld_base_vaca", $this->form_encode_input($this->sld_base_vaca)); ?></span><span id="id_read_off_sld_base_vaca" class="css_read_off_sld_base_vaca<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_sld_base_vaca; ?>">
 <input class="sc-js-input scFormObjectOdd css_sld_base_vaca_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_sld_base_vaca" type=text name="sld_base_vaca" value="<?php echo $this->form_encode_input($sld_base_vaca) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=11"; } ?> alt="{datatype: 'decimal', maxLength: 11, precision: 2, decimalSep: '<?php echo str_replace("'", "\'", $this->field_config['sld_base_vaca']['symbol_dec']); ?>', thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['sld_base_vaca']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['sld_base_vaca']['symbol_fmt']; ?>, manualDecimals: false, allowNegative: false, onlyNegative: false, negativePos: <?php echo (4 == $this->field_config['sld_base_vaca']['format_neg'] ? "'suffix'" : "'prefix'") ?>, alignment: 'left', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_sld_base_vaca_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_sld_base_vaca_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['cant_vacas']))
    {
        $this->nm_new_label['cant_vacas'] = "Cant. Vacas";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $cant_vacas = $this->cant_vacas;
   $sStyleHidden_cant_vacas = '';
   if (isset($this->nmgp_cmp_hidden['cant_vacas']) && $this->nmgp_cmp_hidden['cant_vacas'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['cant_vacas']);
       $sStyleHidden_cant_vacas = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_cant_vacas = 'display: none;';
   $sStyleReadInp_cant_vacas = '';
   if (/*($this->nmgp_opcao != "novo" && $this->nmgp_opc_ant != "incluir") || */(isset($this->nmgp_cmp_readonly["cant_vacas"]) &&  $this->nmgp_cmp_readonly["cant_vacas"] == "on"))
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['cant_vacas']);
       $sStyleReadLab_cant_vacas = '';
       $sStyleReadInp_cant_vacas = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['cant_vacas']) && $this->nmgp_cmp_hidden['cant_vacas'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="cant_vacas" value="<?php echo $this->form_encode_input($cant_vacas) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_cant_vacas_line" id="hidden_field_data_cant_vacas" style="<?php echo $sStyleHidden_cant_vacas; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_cant_vacas_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_cant_vacas_label" style=""><span id="id_label_cant_vacas"><?php echo $this->nm_new_label['cant_vacas']; ?></span></span><br>
<?php if ($bTestReadOnly && ($this->nmgp_opcao != "novo" && $this->nmgp_opc_ant != "incluir") || (isset($this->nmgp_cmp_readonly["cant_vacas"]) &&  $this->nmgp_cmp_readonly["cant_vacas"] == "on")) { 

 ?>
<input type="hidden" name="cant_vacas" value="<?php echo $this->form_encode_input($cant_vacas) . "\"><span id=\"id_ajax_label_cant_vacas\">" . $cant_vacas . "</span>"; ?>
<?php } else { ?>
<span id="id_read_on_cant_vacas" class="sc-ui-readonly-cant_vacas css_cant_vacas_line" style="<?php echo $sStyleReadLab_cant_vacas; ?>"><?php echo $this->form_format_readonly("cant_vacas", $this->form_encode_input($this->cant_vacas)); ?></span><span id="id_read_off_cant_vacas" class="css_read_off_cant_vacas<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_cant_vacas; ?>">
 <input class="sc-js-input scFormObjectOdd css_cant_vacas_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_cant_vacas" type=text name="cant_vacas" value="<?php echo $this->form_encode_input($cant_vacas) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=11"; } ?> alt="{datatype: 'decimal', maxLength: 11, precision: 2, decimalSep: '<?php echo str_replace("'", "\'", $this->field_config['cant_vacas']['symbol_dec']); ?>', thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['cant_vacas']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['cant_vacas']['symbol_fmt']; ?>, manualDecimals: false, allowNegative: false, onlyNegative: false, negativePos: <?php echo (4 == $this->field_config['cant_vacas']['format_neg'] ? "'suffix'" : "'prefix'") ?>, alignment: 'left', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_cant_vacas_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_cant_vacas_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['vacaciones']))
    {
        $this->nm_new_label['vacaciones'] = "Vacaciones";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $vacaciones = $this->vacaciones;
   $sStyleHidden_vacaciones = '';
   if (isset($this->nmgp_cmp_hidden['vacaciones']) && $this->nmgp_cmp_hidden['vacaciones'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['vacaciones']);
       $sStyleHidden_vacaciones = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_vacaciones = 'display: none;';
   $sStyleReadInp_vacaciones = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['vacaciones']) && $this->nmgp_cmp_readonly['vacaciones'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['vacaciones']);
       $sStyleReadLab_vacaciones = '';
       $sStyleReadInp_vacaciones = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['vacaciones']) && $this->nmgp_cmp_hidden['vacaciones'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="vacaciones" value="<?php echo $this->form_encode_input($vacaciones) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_vacaciones_line" id="hidden_field_data_vacaciones" style="<?php echo $sStyleHidden_vacaciones; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_vacaciones_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_vacaciones_label" style=""><span id="id_label_vacaciones"><?php echo $this->nm_new_label['vacaciones']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["vacaciones"]) &&  $this->nmgp_cmp_readonly["vacaciones"] == "on") { 

 ?>
<input type="hidden" name="vacaciones" value="<?php echo $this->form_encode_input($vacaciones) . "\">" . $vacaciones . ""; ?>
<?php } else { ?>
<span id="id_read_on_vacaciones" class="sc-ui-readonly-vacaciones css_vacaciones_line" style="<?php echo $sStyleReadLab_vacaciones; ?>"><?php echo $this->form_format_readonly("vacaciones", $this->form_encode_input($this->vacaciones)); ?></span><span id="id_read_off_vacaciones" class="css_read_off_vacaciones<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_vacaciones; ?>">
 <input class="sc-js-input scFormObjectOdd css_vacaciones_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_vacaciones" type=text name="vacaciones" value="<?php echo $this->form_encode_input($vacaciones) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=11"; } ?> alt="{datatype: 'decimal', maxLength: 11, precision: 2, decimalSep: '<?php echo str_replace("'", "\'", $this->field_config['vacaciones']['symbol_dec']); ?>', thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['vacaciones']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['vacaciones']['symbol_fmt']; ?>, manualDecimals: true, allowNegative: false, onlyNegative: false, negativePos: <?php echo (4 == $this->field_config['vacaciones']['format_neg'] ? "'suffix'" : "'prefix'") ?>, alignment: 'left', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_vacaciones_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_vacaciones_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['dif_vacas']))
    {
        $this->nm_new_label['dif_vacas'] = "Dif Vacas";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $dif_vacas = $this->dif_vacas;
   if (!isset($this->nmgp_cmp_hidden['dif_vacas']))
   {
       $this->nmgp_cmp_hidden['dif_vacas'] = 'off';
   }
   $sStyleHidden_dif_vacas = '';
   if (isset($this->nmgp_cmp_hidden['dif_vacas']) && $this->nmgp_cmp_hidden['dif_vacas'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['dif_vacas']);
       $sStyleHidden_dif_vacas = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_dif_vacas = 'display: none;';
   $sStyleReadInp_dif_vacas = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['dif_vacas']) && $this->nmgp_cmp_readonly['dif_vacas'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['dif_vacas']);
       $sStyleReadLab_dif_vacas = '';
       $sStyleReadInp_dif_vacas = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['dif_vacas']) && $this->nmgp_cmp_hidden['dif_vacas'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="dif_vacas" value="<?php echo $this->form_encode_input($dif_vacas) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_dif_vacas_line" id="hidden_field_data_dif_vacas" style="<?php echo $sStyleHidden_dif_vacas; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_dif_vacas_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_dif_vacas_label" style=""><span id="id_label_dif_vacas"><?php echo $this->nm_new_label['dif_vacas']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["dif_vacas"]) &&  $this->nmgp_cmp_readonly["dif_vacas"] == "on") { 

 ?>
<input type="hidden" name="dif_vacas" value="<?php echo $this->form_encode_input($dif_vacas) . "\">" . $dif_vacas . ""; ?>
<?php } else { ?>
<span id="id_read_on_dif_vacas" class="sc-ui-readonly-dif_vacas css_dif_vacas_line" style="<?php echo $sStyleReadLab_dif_vacas; ?>"><?php echo $this->form_format_readonly("dif_vacas", $this->form_encode_input($this->dif_vacas)); ?></span><span id="id_read_off_dif_vacas" class="css_read_off_dif_vacas<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_dif_vacas; ?>">
 <input class="sc-js-input scFormObjectOdd css_dif_vacas_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_dif_vacas" type=text name="dif_vacas" value="<?php echo $this->form_encode_input($dif_vacas) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=13"; } ?> alt="{datatype: 'decimal', maxLength: 13, precision: 4, decimalSep: '<?php echo str_replace("'", "\'", $this->field_config['dif_vacas']['symbol_dec']); ?>', thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['dif_vacas']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['dif_vacas']['symbol_fmt']; ?>, manualDecimals: false, allowNegative: true, onlyNegative: false, negativePos: <?php echo (4 == $this->field_config['dif_vacas']['format_neg'] ? "'suffix'" : "'prefix'") ?>, alignment: 'left', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_dif_vacas_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_dif_vacas_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['intereses_cesantias']))
    {
        $this->nm_new_label['intereses_cesantias'] = "Int. Cesantias";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $intereses_cesantias = $this->intereses_cesantias;
   $sStyleHidden_intereses_cesantias = '';
   if (isset($this->nmgp_cmp_hidden['intereses_cesantias']) && $this->nmgp_cmp_hidden['intereses_cesantias'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['intereses_cesantias']);
       $sStyleHidden_intereses_cesantias = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_intereses_cesantias = 'display: none;';
   $sStyleReadInp_intereses_cesantias = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['intereses_cesantias']) && $this->nmgp_cmp_readonly['intereses_cesantias'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['intereses_cesantias']);
       $sStyleReadLab_intereses_cesantias = '';
       $sStyleReadInp_intereses_cesantias = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['intereses_cesantias']) && $this->nmgp_cmp_hidden['intereses_cesantias'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="intereses_cesantias" value="<?php echo $this->form_encode_input($intereses_cesantias) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_intereses_cesantias_line" id="hidden_field_data_intereses_cesantias" style="<?php echo $sStyleHidden_intereses_cesantias; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_intereses_cesantias_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_intereses_cesantias_label" style=""><span id="id_label_intereses_cesantias"><?php echo $this->nm_new_label['intereses_cesantias']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["intereses_cesantias"]) &&  $this->nmgp_cmp_readonly["intereses_cesantias"] == "on") { 

 ?>
<input type="hidden" name="intereses_cesantias" value="<?php echo $this->form_encode_input($intereses_cesantias) . "\">" . $intereses_cesantias . ""; ?>
<?php } else { ?>
<span id="id_read_on_intereses_cesantias" class="sc-ui-readonly-intereses_cesantias css_intereses_cesantias_line" style="<?php echo $sStyleReadLab_intereses_cesantias; ?>"><?php echo $this->form_format_readonly("intereses_cesantias", $this->form_encode_input($this->intereses_cesantias)); ?></span><span id="id_read_off_intereses_cesantias" class="css_read_off_intereses_cesantias<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_intereses_cesantias; ?>">
 <input class="sc-js-input scFormObjectOdd css_intereses_cesantias_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_intereses_cesantias" type=text name="intereses_cesantias" value="<?php echo $this->form_encode_input($intereses_cesantias) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=11"; } ?> alt="{datatype: 'decimal', maxLength: 11, precision: 2, decimalSep: '<?php echo str_replace("'", "\'", $this->field_config['intereses_cesantias']['symbol_dec']); ?>', thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['intereses_cesantias']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['intereses_cesantias']['symbol_fmt']; ?>, manualDecimals: false, allowNegative: false, onlyNegative: false, negativePos: <?php echo (4 == $this->field_config['intereses_cesantias']['format_neg'] ? "'suffix'" : "'prefix'") ?>, alignment: 'left', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_intereses_cesantias_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_intereses_cesantias_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['indemnizacion']))
    {
        $this->nm_new_label['indemnizacion'] = "Indemnización";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $indemnizacion = $this->indemnizacion;
   $sStyleHidden_indemnizacion = '';
   if (isset($this->nmgp_cmp_hidden['indemnizacion']) && $this->nmgp_cmp_hidden['indemnizacion'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['indemnizacion']);
       $sStyleHidden_indemnizacion = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_indemnizacion = 'display: none;';
   $sStyleReadInp_indemnizacion = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['indemnizacion']) && $this->nmgp_cmp_readonly['indemnizacion'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['indemnizacion']);
       $sStyleReadLab_indemnizacion = '';
       $sStyleReadInp_indemnizacion = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['indemnizacion']) && $this->nmgp_cmp_hidden['indemnizacion'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="indemnizacion" value="<?php echo $this->form_encode_input($indemnizacion) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_indemnizacion_line" id="hidden_field_data_indemnizacion" style="<?php echo $sStyleHidden_indemnizacion; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_indemnizacion_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_indemnizacion_label" style=""><span id="id_label_indemnizacion"><?php echo $this->nm_new_label['indemnizacion']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["indemnizacion"]) &&  $this->nmgp_cmp_readonly["indemnizacion"] == "on") { 

 ?>
<input type="hidden" name="indemnizacion" value="<?php echo $this->form_encode_input($indemnizacion) . "\">" . $indemnizacion . ""; ?>
<?php } else { ?>
<span id="id_read_on_indemnizacion" class="sc-ui-readonly-indemnizacion css_indemnizacion_line" style="<?php echo $sStyleReadLab_indemnizacion; ?>"><?php echo $this->form_format_readonly("indemnizacion", $this->form_encode_input($this->indemnizacion)); ?></span><span id="id_read_off_indemnizacion" class="css_read_off_indemnizacion<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_indemnizacion; ?>">
 <input class="sc-js-input scFormObjectOdd css_indemnizacion_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_indemnizacion" type=text name="indemnizacion" value="<?php echo $this->form_encode_input($indemnizacion) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=11"; } ?> alt="{datatype: 'decimal', maxLength: 11, precision: 2, decimalSep: '<?php echo str_replace("'", "\'", $this->field_config['indemnizacion']['symbol_dec']); ?>', thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['indemnizacion']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['indemnizacion']['symbol_fmt']; ?>, manualDecimals: true, allowNegative: false, onlyNegative: false, negativePos: <?php echo (4 == $this->field_config['indemnizacion']['format_neg'] ? "'suffix'" : "'prefix'") ?>, alignment: 'left', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_indemnizacion_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_indemnizacion_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['cesa_x_pagar']))
    {
        $this->nm_new_label['cesa_x_pagar'] = "Cesantias x Pagar";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $cesa_x_pagar = $this->cesa_x_pagar;
   $sStyleHidden_cesa_x_pagar = '';
   if (isset($this->nmgp_cmp_hidden['cesa_x_pagar']) && $this->nmgp_cmp_hidden['cesa_x_pagar'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['cesa_x_pagar']);
       $sStyleHidden_cesa_x_pagar = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_cesa_x_pagar = 'display: none;';
   $sStyleReadInp_cesa_x_pagar = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['cesa_x_pagar']) && $this->nmgp_cmp_readonly['cesa_x_pagar'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['cesa_x_pagar']);
       $sStyleReadLab_cesa_x_pagar = '';
       $sStyleReadInp_cesa_x_pagar = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['cesa_x_pagar']) && $this->nmgp_cmp_hidden['cesa_x_pagar'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="cesa_x_pagar" value="<?php echo $this->form_encode_input($cesa_x_pagar) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_cesa_x_pagar_line" id="hidden_field_data_cesa_x_pagar" style="<?php echo $sStyleHidden_cesa_x_pagar; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_cesa_x_pagar_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_cesa_x_pagar_label" style=""><span id="id_label_cesa_x_pagar"><?php echo $this->nm_new_label['cesa_x_pagar']; ?></span></span><br><input type="hidden" name="cesa_x_pagar" value="<?php echo $this->form_encode_input($cesa_x_pagar); ?>"><span id="id_ajax_label_cesa_x_pagar"><?php echo nl2br($cesa_x_pagar); ?></span>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_cesa_x_pagar_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_cesa_x_pagar_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['int_x_pagar']))
    {
        $this->nm_new_label['int_x_pagar'] = "Int. Cesantias  X Pagar";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $int_x_pagar = $this->int_x_pagar;
   $sStyleHidden_int_x_pagar = '';
   if (isset($this->nmgp_cmp_hidden['int_x_pagar']) && $this->nmgp_cmp_hidden['int_x_pagar'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['int_x_pagar']);
       $sStyleHidden_int_x_pagar = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_int_x_pagar = 'display: none;';
   $sStyleReadInp_int_x_pagar = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['int_x_pagar']) && $this->nmgp_cmp_readonly['int_x_pagar'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['int_x_pagar']);
       $sStyleReadLab_int_x_pagar = '';
       $sStyleReadInp_int_x_pagar = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['int_x_pagar']) && $this->nmgp_cmp_hidden['int_x_pagar'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="int_x_pagar" value="<?php echo $this->form_encode_input($int_x_pagar) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_int_x_pagar_line" id="hidden_field_data_int_x_pagar" style="<?php echo $sStyleHidden_int_x_pagar; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_int_x_pagar_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_int_x_pagar_label" style=""><span id="id_label_int_x_pagar"><?php echo $this->nm_new_label['int_x_pagar']; ?></span></span><br><input type="hidden" name="int_x_pagar" value="<?php echo $this->form_encode_input($int_x_pagar); ?>"><span id="id_ajax_label_int_x_pagar"><?php echo nl2br($int_x_pagar); ?></span>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_int_x_pagar_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_int_x_pagar_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 






   </tr>
</TABLE></div><!-- bloco_f -->
   </td></tr></table>
   </div>
