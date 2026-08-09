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
 <TITLE><?php if ('novo' == $this->nmgp_opcao) { echo strip_tags("" . $this->Ini->Nm_lang['lang_othr_frmi_titl'] . " - ARTICULO"); } else { echo strip_tags("" . $this->Ini->Nm_lang['lang_othr_frmu_titl'] . " - ARTICULO"); } ?></TITLE>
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
  .scSpin_garantia_obj {
   border: 0 !important;
   margin: 0 20px 0 0 !important;
  }
 </style>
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
 if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_articulo_mob']['embutida_pdf']))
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
 <link rel="stylesheet" type="text/css" href="<?php echo $this->Ini->path_link ?>form_articulo/form_articulo_<?php echo strtolower($_SESSION['scriptcase']['reg_conf']['css_dir']) ?>.css" />

<script>
var scFocusFirstErrorField = false;
var scFocusFirstErrorName  = "<?php echo $this->scFormFocusErrorName; ?>";
</script>

<?php
include_once("form_articulo_mob_sajax_js.php");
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
     if (F_name == "referencia_anter")
     {
        $('input[name="referencia_anter"]').prop("disabled", F_opc);
        if (F_opc == "disabled" || F_opc == true) {
            $('input[name="referencia_anter"]').addClass("scFormInputDisabled");
        }
        else {
            $('input[name="referencia_anter"]').removeClass("scFormInputDisabled");
        }
     }
     if (F_name == "codigo_bar")
     {
        $('input[name="codigo_bar"]').prop("disabled", F_opc);
        if (F_opc == "disabled" || F_opc == true) {
            $('input[name="codigo_bar"]').addClass("scFormInputDisabled");
        }
        else {
            $('input[name="codigo_bar"]').removeClass("scFormInputDisabled");
        }
     }
  }
 } // nm_field_disabled
<?php

include_once('form_articulo_mob_jquery.php');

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

  $("#hidden_bloco_16").each(function() {
   $(this.rows[0]).bind("click", {block: this}, toggleBlock)
                  .mouseover(function() { $(this).css("cursor", "pointer"); })
                  .mouseout(function() { $(this).css("cursor", ""); });
  });

  sc_form_onload();

  $(document).bind('drop dragover', function (e) {
      e.preventDefault();
  });

  $(".scUiLabelWidthFix").css("width", "");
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
    "hidden_bloco_16": true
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
    if ("hidden_bloco_6" == block_id) {
      scAjaxDetailHeight("form_kit_det_articulo", $($("#nmsc_iframe_liga_form_kit_det_articulo")[0].contentWindow.document).innerHeight());
    }
    if ("hidden_bloco_12" == block_id) {
      scAjaxDetailHeight("form_lista_precios_x_art", $($("#nmsc_iframe_liga_form_lista_precios_x_art")[0].contentWindow.document).innerHeight());
    }
    if ("hidden_bloco_13" == block_id) {
      scAjaxDetailHeight("form_articuloprov", $($("#nmsc_iframe_liga_form_articuloprov")[0].contentWindow.document).innerHeight());
    }
    if ("hidden_bloco_14" == block_id) {
      scAjaxDetailHeight("form_articulo_equivalente", $($("#nmsc_iframe_liga_form_articulo_equivalente")[0].contentWindow.document).innerHeight());
    }
    if ("hidden_bloco_15" == block_id) {
      scAjaxDetailHeight("form_articulo_presenta", "500");
    }
    if ("hidden_bloco_17" == block_id) {
      scAjaxDetailHeight("form_rangos_dscto_articulo", "600");
    }
    if ("hidden_bloco_18" == block_id) {
      scAjaxDetailHeight("form_articulo_stock", $($("#nmsc_iframe_liga_form_articulo_stock")[0].contentWindow.document).innerHeight());
    }
    if ("hidden_bloco_19" == block_id) {
      scAjaxDetailHeight("form_exist_lote_consolidado", $($("#nmsc_iframe_liga_form_exist_lote_consolidado")[0].contentWindow.document).innerHeight());
    }
    if ("hidden_bloco_21" == block_id) {
      scAjaxDetailHeight("form_etiquetas", $($("#nmsc_iframe_liga_form_etiquetas")[0].contentWindow.document).innerHeight());
    }
    if ("hidden_bloco_22" == block_id) {
      scAjaxDetailHeight("form_articulo_vehiculo", $($("#nmsc_iframe_liga_form_articulo_vehiculo")[0].contentWindow.document).innerHeight());
    }
  }
 }

 function changeImgName(imgOld, imgNew) {
   var aOld = imgOld.split("/");
   aOld.pop();
   aOld.push(imgNew);
   return aOld.join("/");
 }

</script>
</HEAD>
<?php
$str_iframe_body = ('F' == $_SESSION['sc_session'][$this->Ini->sc_page]['form_articulo_mob']['run_iframe'] || 'R' == $_SESSION['sc_session'][$this->Ini->sc_page]['form_articulo_mob']['run_iframe']) ? 'margin: 2px;' : '';
 if (isset($_SESSION['nm_aba_bg_color']))
 {
     $this->Ini->cor_bg_grid = $_SESSION['nm_aba_bg_color'];
     $this->Ini->img_fun_pag = $_SESSION['nm_aba_bg_img'];
 }
if ($GLOBALS["erro_incl"] == 1)
{
    $this->nmgp_opcao = "novo";
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_articulo_mob']['opc_ant'] = "novo";
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_articulo_mob']['recarga'] = "novo";
}
if (empty($_SESSION['sc_session'][$this->Ini->sc_page]['form_articulo_mob']['recarga']))
{
    $opcao_botoes = $this->nmgp_opcao;
}
else
{
    $opcao_botoes = $_SESSION['sc_session'][$this->Ini->sc_page]['form_articulo_mob']['recarga'];
}
    $remove_margin = isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_articulo_mob']['dashboard_info']['remove_margin']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_articulo_mob']['dashboard_info']['remove_margin'] ? 'margin: 0; ' : '';
    $remove_border = '';
    $vertical_center = '';
?>
<body class="scFormPage" style="<?php echo $remove_margin . $str_iframe_body . $vertical_center; ?>">
<?php

if (isset($_SESSION['scriptcase']['form_articulo']['error_buffer']) && '' != $_SESSION['scriptcase']['form_articulo']['error_buffer'])
{
    echo $_SESSION['scriptcase']['form_articulo']['error_buffer'];
}
elseif (!isset($this->NM_ajax_info['param']['buffer_output']) || !$this->NM_ajax_info['param']['buffer_output'])
{
    echo $sOBContents;
}

?>
<script type="text/javascript" src="<?php  echo $this->Ini->path_js . "/nm_rpc.js" ?>"> 
</script> 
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
 include_once("form_articulo_mob_js0.php");
?>
<script type="text/javascript" src="<?php  echo $this->Ini->path_js . "/nm_rpc.js" ?>"> 
</script> 
<script type="text/javascript"> 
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
               action="form_articulo_mob.php" 
               target="_self">
<input type="hidden" name="nmgp_url_saida" value="">
<?php
if ('novo' == $this->nmgp_opcao || 'incluir' == $this->nmgp_opcao)
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_articulo_mob']['insert_validation'] = md5(time() . rand(1, 99999));
?>
<input type="hidden" name="nmgp_ins_valid" value="<?php echo $_SESSION['sc_session'][$this->Ini->sc_page]['form_articulo_mob']['insert_validation']; ?>">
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
<input type="hidden" name="idarticulo" value="<?php  echo $this->form_encode_input($this->idarticulo) ?>">
<input type="hidden" name="_sc_force_mobile" id="sc-id-mobile-control" value="" />
<?php
$_SESSION['scriptcase']['error_span_title']['form_articulo_mob'] = $this->Ini->Error_icon_span;
$_SESSION['scriptcase']['error_icon_title']['form_articulo_mob'] = '' != $this->Ini->Err_ico_title ? $this->Ini->path_icones . '/' . $this->Ini->Err_ico_title : '';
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
<table id="main_table_form"  align="center" cellpadding=0 cellspacing=0  width="100%">
 <tr>
  <td>
  <div class="scFormBorder" style="<?php echo (isset($remove_border) ? $remove_border : ''); ?>">
   <table width='100%' cellspacing=0 cellpadding=0>
<?php
  if (!$this->Embutida_call && (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_articulo_mob']['mostra_cab']) || $_SESSION['sc_session'][$this->Ini->sc_page]['form_articulo_mob']['mostra_cab'] != "N") && (!$_SESSION['sc_session'][$this->Ini->sc_page]['form_articulo_mob']['dashboard_info']['under_dashboard'] || !$_SESSION['sc_session'][$this->Ini->sc_page]['form_articulo_mob']['dashboard_info']['compact_mode'] || $_SESSION['sc_session'][$this->Ini->sc_page]['form_articulo_mob']['dashboard_info']['maximized']))
  {
?>
<tr><td>
<TABLE width="100%" style="padding: 0px; border-spacing: 0px; border-width: 0px;" cellpadding="0" cellspacing="0">
<TR align="center">
 <TD colspan="3">
     <table  style="padding: 0px; border-spacing: 0px; border-width: 0px;" width="100%" cellpadding="0" cellspacing="0">
       <tr valign="middle">
         <td align="left" ><span class="scFormHeaderFont"> <?php if ($this->nmgp_opcao == "novo") { echo "" . $this->Ini->Nm_lang['lang_othr_frmi_titl'] . " - ARTICULO"; } else { echo "" . $this->Ini->Nm_lang['lang_othr_frmu_titl'] . " - ARTICULO"; } ?> </span></td>
         <td style="font-size: 5px">&nbsp; &nbsp; </td>
         <td align="center" ><span class="scFormHeaderFont">  </span></td>
         <td style="font-size: 5px">&nbsp; &nbsp; </td>
         <td align="right" ><span class="scFormHeaderFont"> <?php echo "" . $_SESSION['encabezadoart'] . "" ?> &nbsp;&nbsp;</span></td>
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
if (($this->Embutida_form || !$this->Embutida_call || $this->Grid_editavel || $this->Embutida_multi || ($this->Embutida_call && 'on' == $_SESSION['sc_session'][$this->Ini->sc_page]['form_articulo_mob']['embutida_liga_form_btn_nav'])) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_articulo_mob']['run_iframe'] != "F" && $_SESSION['sc_session'][$this->Ini->sc_page]['form_articulo_mob']['run_iframe'] != "R")
{
?>
    <table style="border-collapse: collapse; border-width: 0px; width: 100%"><tr><td class="scFormToolbar" style="padding: 0px; spacing: 0px">
    <table style="border-collapse: collapse; border-width: 0px; width: 100%">
    <tr> 
     <td nowrap align="left" valign="middle" width="33%" class="scFormToolbarPadding"> 
<?php
}
if (($this->Embutida_form || !$this->Embutida_call || $this->Grid_editavel || $this->Embutida_multi || ($this->Embutida_call && 'on' == $_SESSION['sc_session'][$this->Ini->sc_page]['form_articulo_mob']['embutida_liga_form_btn_nav'])) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_articulo_mob']['run_iframe'] != "F" && $_SESSION['sc_session'][$this->Ini->sc_page]['form_articulo_mob']['run_iframe'] != "R")
{
    $NM_btn = false;
    if ($opcao_botoes != "novo") {
        $sCondStyle = ($this->nmgp_botoes['delete'] == "on") ? '' : 'display: none;';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "bexcluir", "scBtnFn_sys_format_exc()", "scBtnFn_sys_format_exc()", "sc_b_del_t", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "__NM_HINT__ (Ctrl + Delete)", "sc-unique-btn-16", "", "");?>
 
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
       <?php echo nmButtonOutput($this->arr_buttons, "bnovo", "scBtnFn_sys_format_inc()", "scBtnFn_sys_format_inc()", "sc_b_new_t", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "__NM_HINT__ (Ctrl + Enter)", "sc-unique-btn-17", "", "");?>
 
<?php
        $NM_btn = true;
    }
    if (($opcao_botoes == "novo") && (!$this->Embutida_call || $this->sc_evento == "novo" || $this->sc_evento == "insert" || $this->sc_evento == "incluir")) {
        $sCondStyle = ($this->nmgp_botoes['insert'] == "on") ? '' : 'display: none;';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "bincluir", "scBtnFn_sys_format_inc()", "scBtnFn_sys_format_inc()", "sc_b_ins_t", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "__NM_HINT__ (Ctrl + Enter)", "sc-unique-btn-18", "", "");?>
 
<?php
        $NM_btn = true;
    }
    if (($opcao_botoes == "novo") && (!$this->Embutida_call || $this->sc_evento == "novo" || $this->sc_evento == "insert" || $this->sc_evento == "incluir")) {
        $sCondStyle = ($this->nmgp_botoes['insert'] == "on" && $this->nmgp_botoes['cancel'] == "on") && ($this->nm_flag_saida_novo != "S" || $this->nmgp_botoes['exit'] != "on") ? '' : 'display: none;';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "bcancelar", "scBtnFn_sys_format_cnl()", "scBtnFn_sys_format_cnl()", "sc_b_sai_t", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "__NM_HINT__ (Escape)", "sc-unique-btn-19", "", "");?>
 
<?php
        $NM_btn = true;
    }
    if ($opcao_botoes != "novo") {
        $sCondStyle = ($this->nmgp_botoes['update'] == "on") ? '' : 'display: none;';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "balterar", "scBtnFn_sys_format_alt()", "scBtnFn_sys_format_alt()", "sc_b_upd_t", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "__NM_HINT__ (Ctrl + S)", "sc-unique-btn-20", "", "");?>
 
<?php
        $NM_btn = true;
    }
        $sCondStyle = '';
?>
       <?php
if (is_file($this->Ini->root . $this->Ini->path_img_global . $this->Ini->Img_sep_form))
{
    if ($NM_btn)
    {
        $NM_btn = false;
        $NM_ult_sep = "NM_sep_2";
        echo "<img id=\"NM_sep_2\" style=\"vertical-align: middle\" src=\"" . $this->Ini->path_botoes . $this->Ini->Img_sep_form . "\" />";
    }
}
?>
 
<?php
    if ($opcao_botoes != "novo") {
        $sCondStyle = ($this->nmgp_botoes['first'] == "on") ? '' : 'display: none;';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "binicio", "scBtnFn_sys_format_ini()", "scBtnFn_sys_format_ini()", "sc_b_ini_t", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "__NM_HINT__ (Ctrl + Shift + &#8592;)", "sc-unique-btn-22", "", "");?>
 
<?php
        $NM_btn = true;
    }
    if ($opcao_botoes != "novo") {
        $sCondStyle = ($this->nmgp_botoes['back'] == "on") ? '' : 'display: none;';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "bretorna", "scBtnFn_sys_format_ret()", "scBtnFn_sys_format_ret()", "sc_b_ret_t", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "__NM_HINT__ (Ctrl + &#8592;)", "sc-unique-btn-23", "", "");?>
 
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
       <?php echo nmButtonOutput($this->arr_buttons, "bavanca", "scBtnFn_sys_format_ava()", "scBtnFn_sys_format_ava()", "sc_b_avc_t", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "__NM_HINT__ (Ctrl + &#8594;)", "sc-unique-btn-24", "", "");?>
 
<?php
        $NM_btn = true;
    }
    if ($opcao_botoes != "novo") {
        $sCondStyle = ($this->nmgp_botoes['last'] == "on") ? '' : 'display: none;';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "bfinal", "scBtnFn_sys_format_fim()", "scBtnFn_sys_format_fim()", "sc_b_fim_t", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "__NM_HINT__ (Ctrl + Shift + &#8594;)", "sc-unique-btn-25", "", "");?>
 
<?php
        $NM_btn = true;
    }
?> 
     </td> 
     <td nowrap align="right" valign="middle" width="33%" class="scFormToolbarPadding"> 
<?php 
    if ($opcao_botoes != "novo") {
        $sCondStyle = ($this->nmgp_botoes['copy'] == "on") ? '' : 'display: none;';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "bcopy", "scBtnFn_sys_format_copy()", "scBtnFn_sys_format_copy()", "sc_b_clone_t", "", "Duplicar articulo", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "Crea una copia del articulo seleccionado (Ctrl + Shift + C)", "sc-unique-btn-26", "", "");?>
 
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
    if (($opcao_botoes == "novo") && (isset($_SESSION['scriptcase']['nm_sc_retorno']) && !empty($_SESSION['scriptcase']['nm_sc_retorno']) && ($nm_apl_dependente != 1 || $this->nm_Start_new) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_articulo_mob']['run_iframe'] != "F" && $_SESSION['sc_session'][$this->Ini->sc_page]['form_articulo_mob']['run_iframe'] != "R") && (!$this->Embutida_call) && ((!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_articulo_mob']['dashboard_info']['under_dashboard']) || !$_SESSION['sc_session'][$this->Ini->sc_page]['form_articulo_mob']['dashboard_info']['under_dashboard']))) {
        $sCondStyle = (($this->nm_flag_saida_novo == "S" || ($this->nm_Start_new && !$this->aba_iframe)) && $this->nmgp_botoes['exit'] == "on") ? '' : 'display: none;';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "bvoltar", "scBtnFn_sys_format_sai()", "scBtnFn_sys_format_sai()", "sc_b_sai_t", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "", "sc-unique-btn-27", "", "");?>
 
<?php
        $NM_btn = true;
    }
    if (($opcao_botoes == "novo") && (!isset($_SESSION['scriptcase']['nm_sc_retorno']) || empty($_SESSION['scriptcase']['nm_sc_retorno']) || $nm_apl_dependente == 1 || $_SESSION['sc_session'][$this->Ini->sc_page]['form_articulo_mob']['run_iframe'] == "F" || $_SESSION['sc_session'][$this->Ini->sc_page]['form_articulo_mob']['run_iframe'] == "R") && (!$this->Embutida_call) && ((!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_articulo_mob']['dashboard_info']['under_dashboard']) || !$_SESSION['sc_session'][$this->Ini->sc_page]['form_articulo_mob']['dashboard_info']['under_dashboard']))) {
        $sCondStyle = ($this->nm_flag_saida_novo == "S" && $this->nmgp_botoes['exit'] == "on") ? '' : 'display: none;';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "bvoltar", "scBtnFn_sys_format_sai()", "scBtnFn_sys_format_sai()", "sc_b_sai_t", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "", "sc-unique-btn-28", "", "");?>
 
<?php
        $NM_btn = true;
    }
    if (($opcao_botoes != "novo") && (!$this->Embutida_call) && ((!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_articulo_mob']['dashboard_info']['under_dashboard']) || !$_SESSION['sc_session'][$this->Ini->sc_page]['form_articulo_mob']['dashboard_info']['under_dashboard'] || (isset($this->is_calendar_app) && $this->is_calendar_app)))) {
        $sCondStyle = (isset($_SESSION['scriptcase']['nm_sc_retorno']) && !empty($_SESSION['scriptcase']['nm_sc_retorno']) && $nm_apl_dependente != 1 && $_SESSION['sc_session'][$this->Ini->sc_page]['form_articulo_mob']['run_iframe'] != "F" && $_SESSION['sc_session'][$this->Ini->sc_page]['form_articulo_mob']['run_iframe'] != "R" && !$this->aba_iframe && $this->nmgp_botoes['exit'] == "on") ? '' : 'display: none;';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "bsair", "scBtnFn_sys_format_sai()", "scBtnFn_sys_format_sai()", "sc_b_sai_t", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "__NM_HINT__ (Alt + Q)", "sc-unique-btn-29", "", "");?>
 
<?php
        $NM_btn = true;
    }
    if (($opcao_botoes != "novo") && (!$this->Embutida_call) && ((!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_articulo_mob']['dashboard_info']['under_dashboard']) || !$_SESSION['sc_session'][$this->Ini->sc_page]['form_articulo_mob']['dashboard_info']['under_dashboard'] || (isset($this->is_calendar_app) && $this->is_calendar_app)))) {
        $sCondStyle = (!isset($_SESSION['scriptcase']['nm_sc_retorno']) || empty($_SESSION['scriptcase']['nm_sc_retorno']) || $nm_apl_dependente == 1 || $_SESSION['sc_session'][$this->Ini->sc_page]['form_articulo_mob']['run_iframe'] == "F" || $_SESSION['sc_session'][$this->Ini->sc_page]['form_articulo_mob']['run_iframe'] == "R" || $this->aba_iframe || $this->nmgp_botoes['exit'] != "on") && ($_SESSION['sc_session'][$this->Ini->sc_page]['form_articulo_mob']['run_iframe'] != "R" && $_SESSION['sc_session'][$this->Ini->sc_page]['form_articulo_mob']['run_iframe'] != "F" && $this->nmgp_botoes['exit'] == "on") && ($nm_apl_dependente == 1 && $this->nmgp_botoes['exit'] == "on") ? '' : 'display: none;';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "bvoltar", "scBtnFn_sys_format_sai()", "scBtnFn_sys_format_sai()", "sc_b_sai_t", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "", "sc-unique-btn-30", "", "");?>
 
<?php
        $NM_btn = true;
    }
    if (($opcao_botoes != "novo") && (!$this->Embutida_call) && ((!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_articulo_mob']['dashboard_info']['under_dashboard']) || !$_SESSION['sc_session'][$this->Ini->sc_page]['form_articulo_mob']['dashboard_info']['under_dashboard'] || (isset($this->is_calendar_app) && $this->is_calendar_app)))) {
        $sCondStyle = (!isset($_SESSION['scriptcase']['nm_sc_retorno']) || empty($_SESSION['scriptcase']['nm_sc_retorno']) || $nm_apl_dependente == 1 || $_SESSION['sc_session'][$this->Ini->sc_page]['form_articulo_mob']['run_iframe'] == "F" || $_SESSION['sc_session'][$this->Ini->sc_page]['form_articulo_mob']['run_iframe'] == "R" || $this->aba_iframe || $this->nmgp_botoes['exit'] != "on") && ($_SESSION['sc_session'][$this->Ini->sc_page]['form_articulo_mob']['run_iframe'] != "R" && $_SESSION['sc_session'][$this->Ini->sc_page]['form_articulo_mob']['run_iframe'] != "F" && $this->nmgp_botoes['exit'] == "on") && ($nm_apl_dependente != 1 || $this->nmgp_botoes['exit'] != "on") && ((!$this->aba_iframe || $this->is_calendar_app) && $this->nmgp_botoes['exit'] == "on") ? '' : 'display: none;';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "bsair", "scBtnFn_sys_format_sai()", "scBtnFn_sys_format_sai()", "sc_b_sai_t", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "__NM_HINT__ (Alt + Q)", "sc-unique-btn-31", "", "");?>
 
<?php
        $NM_btn = true;
    }
}
if (($this->Embutida_form || !$this->Embutida_call || $this->Grid_editavel || $this->Embutida_multi || ($this->Embutida_call && 'on' == $_SESSION['sc_session'][$this->Ini->sc_page]['form_articulo_mob']['embutida_liga_form_btn_nav'])) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_articulo_mob']['run_iframe'] != "F" && $_SESSION['sc_session'][$this->Ini->sc_page]['form_articulo_mob']['run_iframe'] != "R")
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
       if (!empty($_SESSION['sc_session'][$this->Ini->sc_page]['form_articulo_mob']['where_filter']))
       {
           $_SESSION['sc_session'][$this->Ini->sc_page]['form_articulo_mob']['empty_filter'] = true;
       }
  }
?>
<script type="text/javascript">
var pag_ativa = "form_articulo_mob_form0";
</script>
<ul class="scTabLine sc-ui-page-tab-line">
<?php
    $this->tabCssClass = array(
        'form_articulo_mob_form0' => array(
            'title' => "Articulo",
            'class' => $nmgp_num_form == "form_articulo_mob_form0" ? "scTabActive" : "scTabInactive",
        ),
        'form_articulo_mob_form1' => array(
            'title' => "Items Transformación",
            'class' => $nmgp_num_form == "form_articulo_mob_form1" ? "scTabActive" : "scTabInactive",
        ),
        'form_articulo_mob_form2' => array(
            'title' => "Lista de precios",
            'class' => $nmgp_num_form == "form_articulo_mob_form2" ? "scTabActive" : "scTabInactive",
        ),
        'form_articulo_mob_form3' => array(
            'title' => "Listado de descuentos",
            'class' => $nmgp_num_form == "form_articulo_mob_form3" ? "scTabActive" : "scTabInactive",
        ),
        'form_articulo_mob_form4' => array(
            'title' => "Proveedores del Articulo",
            'class' => $nmgp_num_form == "form_articulo_mob_form4" ? "scTabActive" : "scTabInactive",
        ),
        'form_articulo_mob_form5' => array(
            'title' => "Equivalencias",
            'class' => $nmgp_num_form == "form_articulo_mob_form5" ? "scTabActive" : "scTabInactive",
        ),
        'form_articulo_mob_form6' => array(
            'title' => "Presentación de venta",
            'class' => $nmgp_num_form == "form_articulo_mob_form6" ? "scTabActive" : "scTabInactive",
        ),
        'form_articulo_mob_form7' => array(
            'title' => "Modelos",
            'class' => $nmgp_num_form == "form_articulo_mob_form7" ? "scTabActive" : "scTabInactive",
        ),
        'form_articulo_mob_form8' => array(
            'title' => "Rangos para Ventas",
            'class' => $nmgp_num_form == "form_articulo_mob_form8" ? "scTabActive" : "scTabInactive",
        ),
        'form_articulo_mob_form9' => array(
            'title' => "Stock MIn. / Max.",
            'class' => $nmgp_num_form == "form_articulo_mob_form9" ? "scTabActive" : "scTabInactive",
        ),
        'form_articulo_mob_form10' => array(
            'title' => "Lotes / Codigos",
            'class' => $nmgp_num_form == "form_articulo_mob_form10" ? "scTabActive" : "scTabInactive",
        ),
        'form_articulo_mob_form11' => array(
            'title' => "Fotografía",
            'class' => $nmgp_num_form == "form_articulo_mob_form11" ? "scTabActive" : "scTabInactive",
        ),
        'form_articulo_mob_form12' => array(
            'title' => "Etiquetas",
            'class' => $nmgp_num_form == "form_articulo_mob_form12" ? "scTabActive" : "scTabInactive",
        ),
        'form_articulo_mob_form13' => array(
            'title' => "Ficha Vehiculo",
            'class' => $nmgp_num_form == "form_articulo_mob_form13" ? "scTabActive" : "scTabInactive",
        ),
    );
        if (!empty($this->Ini->nm_hidden_pages)) {
                foreach ($this->Ini->nm_hidden_pages as $pageName => $pageStatus) {
                        if ('Articulo' == $pageName && 'off' == $pageStatus) {
                                $this->tabCssClass['form_articulo_mob_form0']['class'] = 'scTabInactive';
                        }
                        if ('Items Transformación' == $pageName && 'off' == $pageStatus) {
                                $this->tabCssClass['form_articulo_mob_form1']['class'] = 'scTabInactive';
                        }
                        if ('Lista de precios' == $pageName && 'off' == $pageStatus) {
                                $this->tabCssClass['form_articulo_mob_form2']['class'] = 'scTabInactive';
                        }
                        if ('Listado de descuentos' == $pageName && 'off' == $pageStatus) {
                                $this->tabCssClass['form_articulo_mob_form3']['class'] = 'scTabInactive';
                        }
                        if ('Proveedores del Articulo' == $pageName && 'off' == $pageStatus) {
                                $this->tabCssClass['form_articulo_mob_form4']['class'] = 'scTabInactive';
                        }
                        if ('Equivalencias' == $pageName && 'off' == $pageStatus) {
                                $this->tabCssClass['form_articulo_mob_form5']['class'] = 'scTabInactive';
                        }
                        if ('Presentación de venta' == $pageName && 'off' == $pageStatus) {
                                $this->tabCssClass['form_articulo_mob_form6']['class'] = 'scTabInactive';
                        }
                        if ('Modelos' == $pageName && 'off' == $pageStatus) {
                                $this->tabCssClass['form_articulo_mob_form7']['class'] = 'scTabInactive';
                        }
                        if ('Rangos para Ventas' == $pageName && 'off' == $pageStatus) {
                                $this->tabCssClass['form_articulo_mob_form8']['class'] = 'scTabInactive';
                        }
                        if ('Stock MIn. / Max.' == $pageName && 'off' == $pageStatus) {
                                $this->tabCssClass['form_articulo_mob_form9']['class'] = 'scTabInactive';
                        }
                        if ('Lotes / Codigos' == $pageName && 'off' == $pageStatus) {
                                $this->tabCssClass['form_articulo_mob_form10']['class'] = 'scTabInactive';
                        }
                        if ('Fotografía' == $pageName && 'off' == $pageStatus) {
                                $this->tabCssClass['form_articulo_mob_form11']['class'] = 'scTabInactive';
                        }
                        if ('Etiquetas' == $pageName && 'off' == $pageStatus) {
                                $this->tabCssClass['form_articulo_mob_form12']['class'] = 'scTabInactive';
                        }
                        if ('Ficha Vehiculo' == $pageName && 'off' == $pageStatus) {
                                $this->tabCssClass['form_articulo_mob_form13']['class'] = 'scTabInactive';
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
    $css_celula = $this->tabCssClass["form_articulo_mob_form0"]['class'];
?>
   <li id="id_form_articulo_mob_form0" class="<?php echo $css_celula; ?> sc-form-page">
    <a href="javascript: sc_exib_ocult_pag ('form_articulo_mob_form0')">
     Articulo
    </a>
   </li>
<?php
    $css_celula = $this->tabCssClass["form_articulo_mob_form1"]['class'];
?>
   <li id="id_form_articulo_mob_form1" class="<?php echo $css_celula; ?> sc-form-page">
    <a href="javascript: sc_exib_ocult_pag ('form_articulo_mob_form1')">
     Items Transformación
    </a>
   </li>
<?php
    $css_celula = $this->tabCssClass["form_articulo_mob_form2"]['class'];
?>
   <li id="id_form_articulo_mob_form2" class="<?php echo $css_celula; ?> sc-form-page">
    <a href="javascript: sc_exib_ocult_pag ('form_articulo_mob_form2')">
     Lista de precios
    </a>
   </li>
<?php
    $css_celula = $this->tabCssClass["form_articulo_mob_form3"]['class'];
?>
   <li id="id_form_articulo_mob_form3" class="<?php echo $css_celula; ?> sc-form-page">
    <a href="javascript: sc_exib_ocult_pag ('form_articulo_mob_form3')">
     Listado de descuentos
    </a>
   </li>
<?php
    $css_celula = $this->tabCssClass["form_articulo_mob_form4"]['class'];
?>
   <li id="id_form_articulo_mob_form4" class="<?php echo $css_celula; ?> sc-form-page">
    <a href="javascript: sc_exib_ocult_pag ('form_articulo_mob_form4')">
     Proveedores del Articulo
    </a>
   </li>
<?php
    $css_celula = $this->tabCssClass["form_articulo_mob_form5"]['class'];
?>
   <li id="id_form_articulo_mob_form5" class="<?php echo $css_celula; ?> sc-form-page">
    <a href="javascript: sc_exib_ocult_pag ('form_articulo_mob_form5')">
     Equivalencias
    </a>
   </li>
<?php
    $css_celula = $this->tabCssClass["form_articulo_mob_form6"]['class'];
?>
   <li id="id_form_articulo_mob_form6" class="<?php echo $css_celula; ?> sc-form-page">
    <a href="javascript: sc_exib_ocult_pag ('form_articulo_mob_form6')">
     Presentación de venta
    </a>
   </li>
<?php
    $css_celula = $this->tabCssClass["form_articulo_mob_form7"]['class'];
?>
   <li id="id_form_articulo_mob_form7" class="<?php echo $css_celula; ?> sc-form-page">
    <a href="javascript: sc_exib_ocult_pag ('form_articulo_mob_form7')">
     Modelos
    </a>
   </li>
<?php
    $css_celula = $this->tabCssClass["form_articulo_mob_form8"]['class'];
?>
   <li id="id_form_articulo_mob_form8" class="<?php echo $css_celula; ?> sc-form-page">
    <a href="javascript: sc_exib_ocult_pag ('form_articulo_mob_form8')">
     Rangos para Ventas
    </a>
   </li>
<?php
    $css_celula = $this->tabCssClass["form_articulo_mob_form9"]['class'];
?>
   <li id="id_form_articulo_mob_form9" class="<?php echo $css_celula; ?> sc-form-page">
    <a href="javascript: sc_exib_ocult_pag ('form_articulo_mob_form9')">
     Stock MIn. / Max.
    </a>
   </li>
<?php
    $css_celula = $this->tabCssClass["form_articulo_mob_form10"]['class'];
?>
   <li id="id_form_articulo_mob_form10" class="<?php echo $css_celula; ?> sc-form-page">
    <a href="javascript: sc_exib_ocult_pag ('form_articulo_mob_form10')">
     Lotes / Codigos
    </a>
   </li>
<?php
    $css_celula = $this->tabCssClass["form_articulo_mob_form11"]['class'];
?>
   <li id="id_form_articulo_mob_form11" class="<?php echo $css_celula; ?> sc-form-page">
    <a href="javascript: sc_exib_ocult_pag ('form_articulo_mob_form11')">
     Fotografía
    </a>
   </li>
<?php
    $css_celula = $this->tabCssClass["form_articulo_mob_form12"]['class'];
?>
   <li id="id_form_articulo_mob_form12" class="<?php echo $css_celula; ?> sc-form-page">
    <a href="javascript: sc_exib_ocult_pag ('form_articulo_mob_form12')">
     Etiquetas
    </a>
   </li>
<?php
    $css_celula = $this->tabCssClass["form_articulo_mob_form13"]['class'];
?>
   <li id="id_form_articulo_mob_form13" class="<?php echo $css_celula; ?> sc-form-page">
    <a href="javascript: sc_exib_ocult_pag ('form_articulo_mob_form13')">
     Ficha Vehiculo
    </a>
   </li>
</ul>
<div style='clear:both'></div>
</td></tr> 
<tr><td style="padding: 0px">
<div id="form_articulo_mob_form0" style='display: none; width: 1px; height: 0px; overflow: scroll'>
<?php $sc_hidden_no = 1; $sc_hidden_yes = 0; ?>
   <a name="bloco_0"></a>
   <table width="100%" height="100%" cellpadding="0" cellspacing=0><tr valign="top"><td width="100%" height="">
<div id="div_hidden_bloco_0"><!-- bloco_c -->
<?php
   if (!isset($this->nmgp_cmp_hidden['centrocost']))
   {
       $this->nmgp_cmp_hidden['centrocost'] = 'off';
   }
?>
<TABLE align="center" id="hidden_bloco_0" class="scFormTable<?php echo $this->classes_100perc_fields['table'] ?>" width="100%" style="height: 100%;">   <tr>


    <TD colspan="1" height="20" class="scFormBlock">
     <TABLE style="padding: 0px; spacing: 0px; border-width: 0px;" width="100%" height="100%">
      <TR>
       <TD align="" valign="" class="scFormBlockFont">Producto</TD>
       
      </TR>
     </TABLE>
    </TD>




   </tr>
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['fecha']))
    {
        $this->nm_new_label['fecha'] = "Fecha Ingreso";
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

    <TD class="scFormDataOdd css_fecha_line" id="hidden_field_data_fecha" style="<?php echo $sStyleHidden_fecha; ?>vertical-align: top;"> <span class="scFormLabelOddFormat css_fecha_label" style=""><span id="id_label_fecha"><?php echo $this->nm_new_label['fecha']; ?></span></span><br>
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
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=10"; } ?> alt="{datatype: 'date', dateSep: '<?php echo $this->field_config['fecha']['date_sep']; ?>', dateFormat: '<?php echo $this->field_config['fecha']['date_format']; ?>', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span>
</span><?php } ?>
 </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
   if (!isset($this->nm_new_label['tipo_articulo']))
   {
       $this->nm_new_label['tipo_articulo'] = "Tipo Articulo";
   }
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $tipo_articulo = $this->tipo_articulo;
   $sStyleHidden_tipo_articulo = '';
   if (isset($this->nmgp_cmp_hidden['tipo_articulo']) && $this->nmgp_cmp_hidden['tipo_articulo'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['tipo_articulo']);
       $sStyleHidden_tipo_articulo = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_tipo_articulo = 'display: none;';
   $sStyleReadInp_tipo_articulo = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['tipo_articulo']) && $this->nmgp_cmp_readonly['tipo_articulo'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['tipo_articulo']);
       $sStyleReadLab_tipo_articulo = '';
       $sStyleReadInp_tipo_articulo = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['tipo_articulo']) && $this->nmgp_cmp_hidden['tipo_articulo'] == 'off') { $sc_hidden_yes++; ?>
<input type=hidden name="tipo_articulo" value="<?php echo $this->form_encode_input($this->tipo_articulo) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_tipo_articulo_line" id="hidden_field_data_tipo_articulo" style="<?php echo $sStyleHidden_tipo_articulo; ?>vertical-align: top;"> <span class="scFormLabelOddFormat css_tipo_articulo_label" style=""><span id="id_label_tipo_articulo"><?php echo $this->nm_new_label['tipo_articulo']; ?></span><?php if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_articulo_mob']['php_cmp_required']['tipo_articulo']) || $_SESSION['sc_session'][$this->Ini->sc_page]['form_articulo_mob']['php_cmp_required']['tipo_articulo'] == "on") { ?> <span class="scFormRequiredOdd">*</span> <?php }?></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["tipo_articulo"]) &&  $this->nmgp_cmp_readonly["tipo_articulo"] == "on") { 
 
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_articulo_mob']['Lookup_tipo_articulo']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_articulo_mob']['Lookup_tipo_articulo'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_articulo_mob']['Lookup_tipo_articulo']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_articulo_mob']['Lookup_tipo_articulo'] = array(); 
}
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_articulo_mob']['Lookup_tipo_articulo']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_articulo_mob']['Lookup_tipo_articulo'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_articulo_mob']['Lookup_tipo_articulo']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_articulo_mob']['Lookup_tipo_articulo'] = array(); 
    }

   $old_value_fecha = $this->fecha;
   $old_value_fecha_compra = $this->fecha_compra;
   $old_value_ultimo_costo = $this->ultimo_costo;
   $old_value_cant_tmp = $this->cant_tmp;
   $old_value_referencia_anter = $this->referencia_anter;
   $old_value_inc_valor = $this->inc_valor;
   $old_value_inc_porcentaje = $this->inc_porcentaje;
   $old_value_sobretasa = $this->sobretasa;
   $old_value_garantia = $this->garantia;
   $old_value_peso = $this->peso;
   $old_value_centrocost = $this->centrocost;
   $this->nm_tira_formatacao();
   $this->nm_converte_datas(false);


   $unformatted_value_fecha = $this->fecha;
   $unformatted_value_fecha_compra = $this->fecha_compra;
   $unformatted_value_ultimo_costo = $this->ultimo_costo;
   $unformatted_value_cant_tmp = $this->cant_tmp;
   $unformatted_value_referencia_anter = $this->referencia_anter;
   $unformatted_value_inc_valor = $this->inc_valor;
   $unformatted_value_inc_porcentaje = $this->inc_porcentaje;
   $unformatted_value_sobretasa = $this->sobretasa;
   $unformatted_value_garantia = $this->garantia;
   $unformatted_value_peso = $this->peso;
   $unformatted_value_centrocost = $this->centrocost;

   $kit_inventario_val_str = "";
   if (!empty($this->kit_inventario))
   {
       if (is_array($this->kit_inventario))
       {
           $Tmp_array = $this->kit_inventario;
       }
       else
       {
           $Tmp_array = explode(";", $this->kit_inventario);
       }
       $kit_inventario_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $kit_inventario_val_str)
          {
             $kit_inventario_val_str .= ", ";
          }
          $kit_inventario_val_str .= $Tmp_val_cmp;
       }
   }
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
   $modelo_val_str = "''";
   if (!empty($this->modelo))
   {
       if (is_array($this->modelo))
       {
           $Tmp_array = $this->modelo;
       }
       else
       {
           $Tmp_array = explode(",", $this->modelo);
       }
       $modelo_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $modelo_val_str)
          {
             $modelo_val_str .= ", ";
          }
          $modelo_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $prioritario_val_str = "";
   if (!empty($this->prioritario))
   {
       if (is_array($this->prioritario))
       {
           $Tmp_array = $this->prioritario;
       }
       else
       {
           $Tmp_array = explode(";", $this->prioritario);
       }
       $prioritario_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $prioritario_val_str)
          {
             $prioritario_val_str .= ", ";
          }
          $prioritario_val_str .= $Tmp_val_cmp;
       }
   }
   $es_equivalente_val_str = "";
   if (!empty($this->es_equivalente))
   {
       if (is_array($this->es_equivalente))
       {
           $Tmp_array = $this->es_equivalente;
       }
       else
       {
           $Tmp_array = explode(";", $this->es_equivalente);
       }
       $es_equivalente_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $es_equivalente_val_str)
          {
             $es_equivalente_val_str .= ", ";
          }
          $es_equivalente_val_str .= $Tmp_val_cmp;
       }
   }
   $color_val_str = "''";
   if (!empty($this->color))
   {
       if (is_array($this->color))
       {
           $Tmp_array = $this->color;
       }
       else
       {
           $Tmp_array = explode(";", $this->color);
       }
       $color_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $color_val_str)
          {
             $color_val_str .= ", ";
          }
          $color_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $aplica_conv_val_str = "";
   if (!empty($this->aplica_conv))
   {
       if (is_array($this->aplica_conv))
       {
           $Tmp_array = $this->aplica_conv;
       }
       else
       {
           $Tmp_array = explode(";", $this->aplica_conv);
       }
       $aplica_conv_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $aplica_conv_val_str)
          {
             $aplica_conv_val_str .= ", ";
          }
          $aplica_conv_val_str .= $Tmp_val_cmp;
       }
   }
   $art_descontinuado_val_str = "";
   if (!empty($this->art_descontinuado))
   {
       if (is_array($this->art_descontinuado))
       {
           $Tmp_array = $this->art_descontinuado;
       }
       else
       {
           $Tmp_array = explode(";", $this->art_descontinuado);
       }
       $art_descontinuado_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $art_descontinuado_val_str)
          {
             $art_descontinuado_val_str .= ", ";
          }
          $art_descontinuado_val_str .= $Tmp_val_cmp;
       }
   }
   $caracteristica_cotizacion_val_str = "";
   if (!empty($this->caracteristica_cotizacion))
   {
       if (is_array($this->caracteristica_cotizacion))
       {
           $Tmp_array = $this->caracteristica_cotizacion;
       }
       else
       {
           $Tmp_array = explode(";", $this->caracteristica_cotizacion);
       }
       $caracteristica_cotizacion_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $caracteristica_cotizacion_val_str)
          {
             $caracteristica_cotizacion_val_str .= ", ";
          }
          $caracteristica_cotizacion_val_str .= $Tmp_val_cmp;
       }
   }
   $nm_comando = "SELECT id, descripcion  FROM tipo_articulo  ORDER BY descripcion";

   $this->fecha = $old_value_fecha;
   $this->fecha_compra = $old_value_fecha_compra;
   $this->ultimo_costo = $old_value_ultimo_costo;
   $this->cant_tmp = $old_value_cant_tmp;
   $this->referencia_anter = $old_value_referencia_anter;
   $this->inc_valor = $old_value_inc_valor;
   $this->inc_porcentaje = $old_value_inc_porcentaje;
   $this->sobretasa = $old_value_sobretasa;
   $this->garantia = $old_value_garantia;
   $this->peso = $old_value_peso;
   $this->centrocost = $old_value_centrocost;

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
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_articulo_mob']['Lookup_tipo_articulo'][] = $rs->fields[0];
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
   $tipo_articulo_look = ""; 
   $todox = str_replace("?#?@?#?", "?#?@ ?#?", trim($nmgp_def_dados)) ; 
   $todo  = explode("?@?", $todox) ; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->tipo_articulo_1))
          {
              foreach ($this->tipo_articulo_1 as $tmp_tipo_articulo)
              {
                  if (trim($tmp_tipo_articulo) === trim($cadaselect[1])) { $tipo_articulo_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->tipo_articulo) === trim($cadaselect[1])) { $tipo_articulo_look .= $cadaselect[0]; } 
          $x++; 
   }

?>
<input type="hidden" name="tipo_articulo" value="<?php echo $this->form_encode_input($tipo_articulo) . "\">" . $tipo_articulo_look . ""; ?>
<?php } else { ?>
<?php
   $todo = $this->Form_lookup_tipo_articulo();
   $x = 0 ; 
   $tipo_articulo_look = ""; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->tipo_articulo_1))
          {
              foreach ($this->tipo_articulo_1 as $tmp_tipo_articulo)
              {
                  if (trim($tmp_tipo_articulo) === trim($cadaselect[1])) { $tipo_articulo_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->tipo_articulo) === trim($cadaselect[1])) { $tipo_articulo_look .= $cadaselect[0]; } 
          $x++; 
   }
          if (empty($tipo_articulo_look))
          {
              $tipo_articulo_look = $this->tipo_articulo;
          }
   $x = 0; 
   echo "<span id=\"id_read_on_tipo_articulo\" class=\"css_tipo_articulo_line\" style=\"" .  $sStyleReadLab_tipo_articulo . "\">" . $this->form_format_readonly("tipo_articulo", $this->form_encode_input($tipo_articulo_look)) . "</span><span id=\"id_read_off_tipo_articulo\" class=\"css_read_off_tipo_articulo" . $this->classes_100perc_fields['span_input'] . "\" style=\"white-space: nowrap; " . $sStyleReadInp_tipo_articulo . "\">";
   echo " <span id=\"idAjaxSelect_tipo_articulo\" class=\"" . $this->classes_100perc_fields['span_select'] . "\"><select class=\"sc-js-input scFormObjectOdd css_tipo_articulo_obj" . $this->classes_100perc_fields['input'] . "\" style=\"\" id=\"id_sc_field_tipo_articulo\" name=\"tipo_articulo\" size=\"1\" alt=\"{type: 'select', enterTab: false}\">" ; 
   echo "\r" ; 
   $_SESSION['sc_session'][$this->Ini->sc_page]['form_articulo_mob']['Lookup_tipo_articulo'][] = ''; 
   echo "  <option value=\"\">" . str_replace("<", "&lt;"," ") . "</option>" ; 
   while (!empty($todo[$x]) && !$nm_nao_carga) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          echo "  <option value=\"$cadaselect[1]\"" ; 
          if (trim($this->tipo_articulo) === trim($cadaselect[1])) 
          {
              echo " selected" ; 
          }
          if (strtoupper($cadaselect[2]) == "S") 
          {
              if (empty($this->tipo_articulo)) 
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
 </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
   if (!isset($this->nm_new_label['unidad']))
   {
       $this->nm_new_label['unidad'] = "Unidad de medida";
   }
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $unidad = $this->unidad;
   $sStyleHidden_unidad = '';
   if (isset($this->nmgp_cmp_hidden['unidad']) && $this->nmgp_cmp_hidden['unidad'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['unidad']);
       $sStyleHidden_unidad = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_unidad = 'display: none;';
   $sStyleReadInp_unidad = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['unidad']) && $this->nmgp_cmp_readonly['unidad'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['unidad']);
       $sStyleReadLab_unidad = '';
       $sStyleReadInp_unidad = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['unidad']) && $this->nmgp_cmp_hidden['unidad'] == 'off') { $sc_hidden_yes++; ?>
<input type=hidden name="unidad" value="<?php echo $this->form_encode_input($this->unidad) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_unidad_line" id="hidden_field_data_unidad" style="<?php echo $sStyleHidden_unidad; ?>vertical-align: top;"> <span class="scFormLabelOddFormat css_unidad_label" style=""><span id="id_label_unidad"><?php echo $this->nm_new_label['unidad']; ?></span><?php if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_articulo_mob']['php_cmp_required']['unidad']) || $_SESSION['sc_session'][$this->Ini->sc_page]['form_articulo_mob']['php_cmp_required']['unidad'] == "on") { ?> <span class="scFormRequiredOdd">*</span> <?php }?></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["unidad"]) &&  $this->nmgp_cmp_readonly["unidad"] == "on") { 
 
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_articulo_mob']['Lookup_unidad']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_articulo_mob']['Lookup_unidad'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_articulo_mob']['Lookup_unidad']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_articulo_mob']['Lookup_unidad'] = array(); 
}
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_articulo_mob']['Lookup_unidad']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_articulo_mob']['Lookup_unidad'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_articulo_mob']['Lookup_unidad']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_articulo_mob']['Lookup_unidad'] = array(); 
    }

   $old_value_fecha = $this->fecha;
   $old_value_fecha_compra = $this->fecha_compra;
   $old_value_ultimo_costo = $this->ultimo_costo;
   $old_value_cant_tmp = $this->cant_tmp;
   $old_value_referencia_anter = $this->referencia_anter;
   $old_value_inc_valor = $this->inc_valor;
   $old_value_inc_porcentaje = $this->inc_porcentaje;
   $old_value_sobretasa = $this->sobretasa;
   $old_value_garantia = $this->garantia;
   $old_value_peso = $this->peso;
   $old_value_centrocost = $this->centrocost;
   $this->nm_tira_formatacao();
   $this->nm_converte_datas(false);


   $unformatted_value_fecha = $this->fecha;
   $unformatted_value_fecha_compra = $this->fecha_compra;
   $unformatted_value_ultimo_costo = $this->ultimo_costo;
   $unformatted_value_cant_tmp = $this->cant_tmp;
   $unformatted_value_referencia_anter = $this->referencia_anter;
   $unformatted_value_inc_valor = $this->inc_valor;
   $unformatted_value_inc_porcentaje = $this->inc_porcentaje;
   $unformatted_value_sobretasa = $this->sobretasa;
   $unformatted_value_garantia = $this->garantia;
   $unformatted_value_peso = $this->peso;
   $unformatted_value_centrocost = $this->centrocost;

   $nm_comando = "SELECT id, CONCAT(descripcion, \" (\", nemonico,\")\")  FROM medidas  WHERE nemonico != '' ORDER BY descripcion";

   $this->fecha = $old_value_fecha;
   $this->fecha_compra = $old_value_fecha_compra;
   $this->ultimo_costo = $old_value_ultimo_costo;
   $this->cant_tmp = $old_value_cant_tmp;
   $this->referencia_anter = $old_value_referencia_anter;
   $this->inc_valor = $old_value_inc_valor;
   $this->inc_porcentaje = $old_value_inc_porcentaje;
   $this->sobretasa = $old_value_sobretasa;
   $this->garantia = $old_value_garantia;
   $this->peso = $old_value_peso;
   $this->centrocost = $old_value_centrocost;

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
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_articulo_mob']['Lookup_unidad'][] = $rs->fields[0];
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
   $unidad_look = ""; 
   $todox = str_replace("?#?@?#?", "?#?@ ?#?", trim($nmgp_def_dados)) ; 
   $todo  = explode("?@?", $todox) ; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->unidad_1))
          {
              foreach ($this->unidad_1 as $tmp_unidad)
              {
                  if (trim($tmp_unidad) === trim($cadaselect[1])) { $unidad_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->unidad) === trim($cadaselect[1])) { $unidad_look .= $cadaselect[0]; } 
          $x++; 
   }

?>
<input type="hidden" name="unidad" value="<?php echo $this->form_encode_input($unidad) . "\">" . $unidad_look . ""; ?>
<?php } else { ?>
<?php
   $todo = $this->Form_lookup_unidad();
   $x = 0 ; 
   $unidad_look = ""; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->unidad_1))
          {
              foreach ($this->unidad_1 as $tmp_unidad)
              {
                  if (trim($tmp_unidad) === trim($cadaselect[1])) { $unidad_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->unidad) === trim($cadaselect[1])) { $unidad_look .= $cadaselect[0]; } 
          $x++; 
   }
          if (empty($unidad_look))
          {
              $unidad_look = $this->unidad;
          }
   $x = 0; 
   echo "<span id=\"id_read_on_unidad\" class=\"css_unidad_line\" style=\"" .  $sStyleReadLab_unidad . "\">" . $this->form_format_readonly("unidad", $this->form_encode_input($unidad_look)) . "</span><span id=\"id_read_off_unidad\" class=\"css_read_off_unidad" . $this->classes_100perc_fields['span_input'] . "\" style=\"white-space: nowrap; " . $sStyleReadInp_unidad . "\">";
   echo " <span id=\"idAjaxSelect_unidad\" class=\"" . $this->classes_100perc_fields['span_select'] . "\"><select class=\"sc-js-input scFormObjectOdd css_unidad_obj" . $this->classes_100perc_fields['input'] . "\" style=\"\" id=\"id_sc_field_unidad\" name=\"unidad\" size=\"1\" alt=\"{type: 'select', enterTab: false}\">" ; 
   echo "\r" ; 
   $_SESSION['sc_session'][$this->Ini->sc_page]['form_articulo_mob']['Lookup_unidad'][] = ''; 
   echo "  <option value=\"\">" . str_replace("<", "&lt;","Elija una opción") . "</option>" ; 
   while (!empty($todo[$x]) && !$nm_nao_carga) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          echo "  <option value=\"$cadaselect[1]\"" ; 
          if (trim($this->unidad) === trim($cadaselect[1])) 
          {
              echo " selected" ; 
          }
          if (strtoupper($cadaselect[2]) == "S") 
          {
              if (empty($this->unidad)) 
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
   if (isset($this->Ini->sc_lig_md5["form_unidades"]) && $this->Ini->sc_lig_md5["form_unidades"] == "S") {
       $Parms_Lig  = "nm_evt_ret_edit*scindo_ajax_form_articulo_mob_lkpedt_refresh_unidad*scoutnmgp_url_saida*scinmodal*scoutnmgp_outra_jan*scintrue*scoutsc_redir_atualiz*scinok*scout";
       $Md5_Lig    = "@SC_par@" . $this->form_encode_input($this->Ini->sc_page) . "@SC_par@form_articulo_mob@SC_par@" . md5($Parms_Lig);
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_articulo_mob']['Lig_Md5'][md5($Parms_Lig)] = $Parms_Lig;
   } else {
       $Md5_Lig  = "nm_evt_ret_edit*scindo_ajax_form_articulo_mob_lkpedt_refresh_unidad*scoutnmgp_url_saida*scinmodal*scoutnmgp_outra_jan*scintrue*scoutsc_redir_atualiz*scinok*scout";
   }
 ?><?php echo nmButtonOutput($this->arr_buttons, "bform_lookuplink", "", "", "fldedt_unidad", "", "", "", "", "", "", $this->Ini->path_botoes, "", "", "thickbox", "" . $this->Ini->link_form_unidades_edit . "?script_case_init=" . $this->Ini->sc_page . "&nmgp_parms=" . $Md5_Lig . "&SC_lig_apl_orig=form_articulo_mob&KeepThis=true&TB_iframe=true&height=680&width=700&modal=true", "");?>
<?php    echo "</span>";
?> 
<?php  }?>
 </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
   if (!isset($this->nm_new_label['estado']))
   {
       $this->nm_new_label['estado'] = "";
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

    <TD class="scFormDataOdd css_estado_line" id="hidden_field_data_estado" style="<?php echo $sStyleHidden_estado; ?>vertical-align: top;"> <span class="scFormLabelOddFormat css_estado_label" style=""><span id="id_label_estado"><?php echo $this->nm_new_label['estado']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["estado"]) &&  $this->nmgp_cmp_readonly["estado"] == "on") { 

$estado_look = "";
 if ($this->estado == "1") { $estado_look .= "REFERENCIA INACTIVA" ;} 
 if (empty($estado_look)) { $estado_look = $this->estado; }
?>
<input type="hidden" name="estado" value="<?php echo $this->form_encode_input($estado) . "\">" . $estado_look . ""; ?>
<?php } else { ?>

<?php

$estado_look = "";
 if ($this->estado == "1") { $estado_look .= "REFERENCIA INACTIVA" ;} 
 if (empty($estado_look)) { $estado_look = $this->estado; }
?>
<span id="id_read_on_estado" class="css_estado_line" style="<?php echo $sStyleReadLab_estado; ?>"><?php echo $this->form_format_readonly("estado", $this->form_encode_input($estado_look)); ?></span><span id="id_read_off_estado" class="css_read_off_estado css_estado_line" style="<?php echo $sStyleReadInp_estado; ?>"><?php echo "<div id=\"idAjaxCheckbox_estado\" style=\"display: inline-block\" class=\"css_estado_line\">\r\n"; ?><TABLE cellspacing=0 cellpadding=0 border=0><TR>
  <TD class="scFormDataFontOdd css_estado_line"><?php $tempOptionId = "id-opt-estado" . $sc_seq_vert . "-1"; ?>
 <div class="sc switch">
 <input type=checkbox id="<?php echo $tempOptionId ?>" class="sc-ui-checkbox-estado sc-ui-checkbox-estado" name="estado[]" value="1"
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_articulo_mob']['Lookup_estado'][] = '1'; ?>
<?php  if (in_array("1", $this->estado_1))  { echo " checked" ;} ?> onClick="" ><span></span>
<label for="<?php echo $tempOptionId ?>">REFERENCIA INACTIVA</label> </div>
</TD>
</TR></TABLE>
<?php echo "</div>\r\n"; ?></span><?php  }?>
 </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['fecha_compra']))
    {
        $this->nm_new_label['fecha_compra'] = "Ultima compra";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $fecha_compra = $this->fecha_compra;
   $sStyleHidden_fecha_compra = '';
   if (isset($this->nmgp_cmp_hidden['fecha_compra']) && $this->nmgp_cmp_hidden['fecha_compra'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['fecha_compra']);
       $sStyleHidden_fecha_compra = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_fecha_compra = 'display: none;';
   $sStyleReadInp_fecha_compra = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['fecha_compra']) && $this->nmgp_cmp_readonly['fecha_compra'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['fecha_compra']);
       $sStyleReadLab_fecha_compra = '';
       $sStyleReadInp_fecha_compra = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['fecha_compra']) && $this->nmgp_cmp_hidden['fecha_compra'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="fecha_compra" value="<?php echo $this->form_encode_input($fecha_compra) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_fecha_compra_line" id="hidden_field_data_fecha_compra" style="<?php echo $sStyleHidden_fecha_compra; ?>vertical-align: top;"> <span class="scFormLabelOddFormat css_fecha_compra_label" style=""><span id="id_label_fecha_compra"><?php echo $this->nm_new_label['fecha_compra']; ?></span></span><br><input type="hidden" name="fecha_compra" value="<?php echo $this->form_encode_input($fecha_compra); ?>"><span id="id_ajax_label_fecha_compra"><?php echo nl2br($fecha_compra); ?></span>
<?php
$tmp_form_data = $this->field_config['fecha_compra']['date_format'];
$tmp_form_data = str_replace('aaaa', 'yyyy', $tmp_form_data);
$tmp_form_data = str_replace('dd'  , $this->Ini->Nm_lang['lang_othr_date_days'], $tmp_form_data);
$tmp_form_data = str_replace('mm'  , $this->Ini->Nm_lang['lang_othr_date_mnth'], $tmp_form_data);
$tmp_form_data = str_replace('yyyy', $this->Ini->Nm_lang['lang_othr_date_year'], $tmp_form_data);
$tmp_form_data = str_replace('hh'  , $this->Ini->Nm_lang['lang_othr_date_hour'], $tmp_form_data);
$tmp_form_data = str_replace('ii'  , $this->Ini->Nm_lang['lang_othr_date_mint'], $tmp_form_data);
$tmp_form_data = str_replace('ss'  , $this->Ini->Nm_lang['lang_othr_date_scnd'], $tmp_form_data);
$tmp_form_data = str_replace(';'   , ' '                                       , $tmp_form_data);
?>
 </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['ultimo_costo']))
    {
        $this->nm_new_label['ultimo_costo'] = "Vr. ultima compra";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $ultimo_costo = $this->ultimo_costo;
   $sStyleHidden_ultimo_costo = '';
   if (isset($this->nmgp_cmp_hidden['ultimo_costo']) && $this->nmgp_cmp_hidden['ultimo_costo'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['ultimo_costo']);
       $sStyleHidden_ultimo_costo = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_ultimo_costo = 'display: none;';
   $sStyleReadInp_ultimo_costo = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['ultimo_costo']) && $this->nmgp_cmp_readonly['ultimo_costo'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['ultimo_costo']);
       $sStyleReadLab_ultimo_costo = '';
       $sStyleReadInp_ultimo_costo = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['ultimo_costo']) && $this->nmgp_cmp_hidden['ultimo_costo'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="ultimo_costo" value="<?php echo $this->form_encode_input($ultimo_costo) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_ultimo_costo_line" id="hidden_field_data_ultimo_costo" style="<?php echo $sStyleHidden_ultimo_costo; ?>vertical-align: top;"> <span class="scFormLabelOddFormat css_ultimo_costo_label" style=""><span id="id_label_ultimo_costo"><?php echo $this->nm_new_label['ultimo_costo']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["ultimo_costo"]) &&  $this->nmgp_cmp_readonly["ultimo_costo"] == "on") { 

 ?>
<input type="hidden" name="ultimo_costo" value="<?php echo $this->form_encode_input($ultimo_costo) . "\">" . $ultimo_costo . ""; ?>
<?php } else { ?>
<span id="id_read_on_ultimo_costo" class="sc-ui-readonly-ultimo_costo css_ultimo_costo_line" style="<?php echo $sStyleReadLab_ultimo_costo; ?>"><?php echo $this->form_format_readonly("ultimo_costo", $this->form_encode_input($this->ultimo_costo)); ?></span><span id="id_read_off_ultimo_costo" class="css_read_off_ultimo_costo<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_ultimo_costo; ?>">
 <input class="sc-js-input scFormObjectOdd css_ultimo_costo_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_ultimo_costo" type=text name="ultimo_costo" value="<?php echo $this->form_encode_input($ultimo_costo) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=11"; } ?> alt="{datatype: 'currency', currencySymbol: '<?php echo $this->field_config['ultimo_costo']['symbol_mon']; ?>', currencyPosition: '<?php echo ((1 == $this->field_config['ultimo_costo']['format_pos'] || 3 == $this->field_config['ultimo_costo']['format_pos']) ? 'left' : 'right'); ?>', maxLength: 11, precision: 2, decimalSep: '<?php echo str_replace("'", "\'", $this->field_config['ultimo_costo']['symbol_dec']); ?>', thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['ultimo_costo']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['ultimo_costo']['symbol_fmt']; ?>, manualDecimals: true, allowNegative: false, onlyNegative: false, negativePos: <?php echo (4 == $this->field_config['ultimo_costo']['format_neg'] ? "'suffix'" : "'prefix'") ?>, alignment: 'left', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
 </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
   if (!isset($this->nm_new_label['kit_inventario']))
   {
       $this->nm_new_label['kit_inventario'] = "Kit Inventario";
   }
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $kit_inventario = $this->kit_inventario;
   $sStyleHidden_kit_inventario = '';
   if (isset($this->nmgp_cmp_hidden['kit_inventario']) && $this->nmgp_cmp_hidden['kit_inventario'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['kit_inventario']);
       $sStyleHidden_kit_inventario = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_kit_inventario = 'display: none;';
   $sStyleReadInp_kit_inventario = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['kit_inventario']) && $this->nmgp_cmp_readonly['kit_inventario'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['kit_inventario']);
       $sStyleReadLab_kit_inventario = '';
       $sStyleReadInp_kit_inventario = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['kit_inventario']) && $this->nmgp_cmp_hidden['kit_inventario'] == 'off') { $sc_hidden_yes++; ?>
<input type=hidden name="kit_inventario" value="<?php echo $this->form_encode_input($this->kit_inventario) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>
<?php 
  if ($this->nmgp_opcao != "recarga") 
  {
      $this->kit_inventario_1 = explode(";", trim($this->kit_inventario));
  } 
  else
  {
      if (empty($this->kit_inventario))
      {
          $this->kit_inventario_1= array(); 
      } 
      else
      {
          $this->kit_inventario_1= $this->kit_inventario; 
          $this->kit_inventario= ""; 
          foreach ($this->kit_inventario_1 as $cada_kit_inventario)
          {
             if (!empty($kit_inventario))
             {
                 $this->kit_inventario.= ";"; 
             } 
             $this->kit_inventario.= $cada_kit_inventario; 
          } 
      } 
  } 
?> 

    <TD class="scFormDataOdd css_kit_inventario_line" id="hidden_field_data_kit_inventario" style="<?php echo $sStyleHidden_kit_inventario; ?>vertical-align: top;"> <span class="scFormLabelOddFormat css_kit_inventario_label" style=""><span id="id_label_kit_inventario"><?php echo $this->nm_new_label['kit_inventario']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["kit_inventario"]) &&  $this->nmgp_cmp_readonly["kit_inventario"] == "on") { 

$kit_inventario_look = "";
 if (in_array("1", $this->kit_inventario_1))  { $kit_inventario_look .= "SI<br />";} 
?>
<input type="hidden" name="kit_inventario" value="<?php echo $this->form_encode_input($kit_inventario) . "\">" . $kit_inventario_look . ""; ?>
<?php } else { ?>

<?php

$kit_inventario_look = "";
 if (in_array("1", $this->kit_inventario_1))  { $kit_inventario_look .= "SI<br />";} 
?>
<span id="id_read_on_kit_inventario" class="css_kit_inventario_line" style="<?php echo $sStyleReadLab_kit_inventario; ?>"><?php echo $this->form_format_readonly("kit_inventario", $this->form_encode_input($kit_inventario_look)); ?></span><span id="id_read_off_kit_inventario" class="css_read_off_kit_inventario css_kit_inventario_line" style="<?php echo $sStyleReadInp_kit_inventario; ?>"><?php echo "<div id=\"idAjaxCheckbox_kit_inventario\" style=\"display: inline-block\" class=\"css_kit_inventario_line\">\r\n"; ?><TABLE cellspacing=0 cellpadding=0 border=0><TR>
  <TD class="scFormDataFontOdd css_kit_inventario_line"><?php $tempOptionId = "id-opt-kit_inventario" . $sc_seq_vert . "-1"; ?>
 <div class="sc switch">
 <input type=checkbox id="<?php echo $tempOptionId ?>" class="sc-ui-checkbox-kit_inventario sc-ui-checkbox-kit_inventario" name="kit_inventario[]" value="1"
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_articulo_mob']['Lookup_kit_inventario'][] = '1'; ?>
<?php  if (in_array("1", $this->kit_inventario_1))  { echo " checked" ;} ?> onClick="" ><span></span>
<label for="<?php echo $tempOptionId ?>">SI</label> </div>
</TD>
</TR></TABLE>
<?php echo "</div>\r\n"; ?></span><?php  }?>
<span style="display: inline-block"><?php echo nmButtonOutput($this->arr_buttons, "bfieldhelp", "nm_mostra_mens('kit_inventario')", "nm_mostra_mens('kit_inventario')", "", "", "", "", "", "", "", $this->Ini->path_botoes, "", "", "", "", "");?>
</span> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
   if (!isset($this->nm_new_label['es_equivalente']))
   {
       $this->nm_new_label['es_equivalente'] = "¿Es equivalente?";
   }
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $es_equivalente = $this->es_equivalente;
   $sStyleHidden_es_equivalente = '';
   if (isset($this->nmgp_cmp_hidden['es_equivalente']) && $this->nmgp_cmp_hidden['es_equivalente'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['es_equivalente']);
       $sStyleHidden_es_equivalente = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_es_equivalente = 'display: none;';
   $sStyleReadInp_es_equivalente = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['es_equivalente']) && $this->nmgp_cmp_readonly['es_equivalente'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['es_equivalente']);
       $sStyleReadLab_es_equivalente = '';
       $sStyleReadInp_es_equivalente = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['es_equivalente']) && $this->nmgp_cmp_hidden['es_equivalente'] == 'off') { $sc_hidden_yes++; ?>
<input type=hidden name="es_equivalente" value="<?php echo $this->form_encode_input($this->es_equivalente) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>
<?php 
  if ($this->nmgp_opcao != "recarga") 
  {
      $this->es_equivalente_1 = explode(";", trim($this->es_equivalente));
  } 
  else
  {
      if (empty($this->es_equivalente))
      {
          $this->es_equivalente_1= array(); 
          $this->es_equivalente= "";
      } 
      else
      {
          $this->es_equivalente_1= $this->es_equivalente; 
          $this->es_equivalente= ""; 
          foreach ($this->es_equivalente_1 as $cada_es_equivalente)
          {
             if (!empty($es_equivalente))
             {
                 $this->es_equivalente.= ";"; 
             } 
             $this->es_equivalente.= $cada_es_equivalente; 
          } 
      } 
  } 
?> 

    <TD class="scFormDataOdd css_es_equivalente_line" id="hidden_field_data_es_equivalente" style="<?php echo $sStyleHidden_es_equivalente; ?>vertical-align: top;"> <span class="scFormLabelOddFormat css_es_equivalente_label" style=""><span id="id_label_es_equivalente"><?php echo $this->nm_new_label['es_equivalente']; ?></span><span style="display: inline-block"><?php echo nmButtonOutput($this->arr_buttons, "bfieldhelp", "nm_mostra_mens('es_equivalente')", "nm_mostra_mens('es_equivalente')", "", "", "", "", "", "", "", $this->Ini->path_botoes, "", "", "", "", "");?>
</span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["es_equivalente"]) &&  $this->nmgp_cmp_readonly["es_equivalente"] == "on") { 

$es_equivalente_look = "";
 if ($this->es_equivalente == "1") { $es_equivalente_look .= "Si" ;} 
 if (empty($es_equivalente_look)) { $es_equivalente_look = $this->es_equivalente; }
?>
<input type="hidden" name="es_equivalente" value="<?php echo $this->form_encode_input($es_equivalente) . "\">" . $es_equivalente_look . ""; ?>
<?php } else { ?>

<?php

$es_equivalente_look = "";
 if ($this->es_equivalente == "1") { $es_equivalente_look .= "Si" ;} 
 if (empty($es_equivalente_look)) { $es_equivalente_look = $this->es_equivalente; }
?>
<span id="id_read_on_es_equivalente" class="css_es_equivalente_line" style="<?php echo $sStyleReadLab_es_equivalente; ?>"><?php echo $this->form_format_readonly("es_equivalente", $this->form_encode_input($es_equivalente_look)); ?></span><span id="id_read_off_es_equivalente" class="css_read_off_es_equivalente css_es_equivalente_line" style="<?php echo $sStyleReadInp_es_equivalente; ?>"><?php echo "<div id=\"idAjaxCheckbox_es_equivalente\" style=\"display: inline-block\" class=\"css_es_equivalente_line\">\r\n"; ?><TABLE cellspacing=0 cellpadding=0 border=0><TR>
  <TD class="scFormDataFontOdd css_es_equivalente_line"><?php $tempOptionId = "id-opt-es_equivalente" . $sc_seq_vert . "-1"; ?>
 <div class="sc switch">
 <input type=checkbox id="<?php echo $tempOptionId ?>" class="sc-ui-checkbox-es_equivalente sc-ui-checkbox-es_equivalente" name="es_equivalente[]" value="1"
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_articulo_mob']['Lookup_es_equivalente'][] = '1'; ?>
<?php  if (in_array("1", $this->es_equivalente_1))  { echo " checked" ;} ?> onClick="" ><span></span>
<label for="<?php echo $tempOptionId ?>">Si</label> </div>
</TD>
</TR></TABLE>
<?php echo "</div>\r\n"; ?></span><?php  }?>
 </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
   if (!isset($this->nm_new_label['prioritario']))
   {
       $this->nm_new_label['prioritario'] = "Clasificación";
   }
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $prioritario = $this->prioritario;
   $sStyleHidden_prioritario = '';
   if (isset($this->nmgp_cmp_hidden['prioritario']) && $this->nmgp_cmp_hidden['prioritario'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['prioritario']);
       $sStyleHidden_prioritario = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_prioritario = 'display: none;';
   $sStyleReadInp_prioritario = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['prioritario']) && $this->nmgp_cmp_readonly['prioritario'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['prioritario']);
       $sStyleReadLab_prioritario = '';
       $sStyleReadInp_prioritario = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['prioritario']) && $this->nmgp_cmp_hidden['prioritario'] == 'off') { $sc_hidden_yes++; ?>
<input type=hidden name="prioritario" value="<?php echo $this->form_encode_input($this->prioritario) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>
<?php 
  if ($this->nmgp_opcao != "recarga") 
  {
      $this->prioritario_1 = explode(";", trim($this->prioritario));
  } 
  else
  {
      if (empty($this->prioritario))
      {
          $this->prioritario_1= array(); 
      } 
      else
      {
          $this->prioritario_1= $this->prioritario; 
          $this->prioritario= ""; 
          foreach ($this->prioritario_1 as $cada_prioritario)
          {
             if (!empty($prioritario))
             {
                 $this->prioritario.= ";"; 
             } 
             $this->prioritario.= $cada_prioritario; 
          } 
      } 
  } 
?> 

    <TD class="scFormDataOdd css_prioritario_line" id="hidden_field_data_prioritario" style="<?php echo $sStyleHidden_prioritario; ?>vertical-align: top;"> <span class="scFormLabelOddFormat css_prioritario_label" style=""><span id="id_label_prioritario"><?php echo $this->nm_new_label['prioritario']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["prioritario"]) &&  $this->nmgp_cmp_readonly["prioritario"] == "on") { 

$prioritario_look = "";
 if (in_array("1", $this->prioritario_1))  { $prioritario_look .= "Prioritario<br />";} 
?>
<input type="hidden" name="prioritario" value="<?php echo $this->form_encode_input($prioritario) . "\">" . $prioritario_look . ""; ?>
<?php } else { ?>

<?php

$prioritario_look = "";
 if (in_array("1", $this->prioritario_1))  { $prioritario_look .= "Prioritario<br />";} 
?>
<span id="id_read_on_prioritario" class="css_prioritario_line" style="<?php echo $sStyleReadLab_prioritario; ?>"><?php echo $this->form_format_readonly("prioritario", $this->form_encode_input($prioritario_look)); ?></span><span id="id_read_off_prioritario" class="css_read_off_prioritario css_prioritario_line" style="<?php echo $sStyleReadInp_prioritario; ?>"><?php echo "<div id=\"idAjaxCheckbox_prioritario\" style=\"display: inline-block\" class=\"css_prioritario_line\">\r\n"; ?><TABLE cellspacing=0 cellpadding=0 border=0><TR>
  <TD class="scFormDataFontOdd css_prioritario_line"><?php $tempOptionId = "id-opt-prioritario" . $sc_seq_vert . "-1"; ?>
 <div class="sc switch">
 <input type=checkbox id="<?php echo $tempOptionId ?>" class="sc-ui-checkbox-prioritario sc-ui-checkbox-prioritario" name="prioritario[]" value="1"
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_articulo_mob']['Lookup_prioritario'][] = '1'; ?>
<?php  if (in_array("1", $this->prioritario_1))  { echo " checked" ;} ?> onClick="" ><span></span>
<label for="<?php echo $tempOptionId ?>">Prioritario</label> </div>
</TD>
</TR></TABLE>
<?php echo "</div>\r\n"; ?></span><?php  }?>
 </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
   if (!isset($this->nm_new_label['art_descontinuado']))
   {
       $this->nm_new_label['art_descontinuado'] = "Ref. Descontinuada";
   }
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $art_descontinuado = $this->art_descontinuado;
   $sStyleHidden_art_descontinuado = '';
   if (isset($this->nmgp_cmp_hidden['art_descontinuado']) && $this->nmgp_cmp_hidden['art_descontinuado'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['art_descontinuado']);
       $sStyleHidden_art_descontinuado = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_art_descontinuado = 'display: none;';
   $sStyleReadInp_art_descontinuado = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['art_descontinuado']) && $this->nmgp_cmp_readonly['art_descontinuado'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['art_descontinuado']);
       $sStyleReadLab_art_descontinuado = '';
       $sStyleReadInp_art_descontinuado = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['art_descontinuado']) && $this->nmgp_cmp_hidden['art_descontinuado'] == 'off') { $sc_hidden_yes++; ?>
<input type=hidden name="art_descontinuado" value="<?php echo $this->form_encode_input($this->art_descontinuado) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>
<?php 
  if ($this->nmgp_opcao != "recarga") 
  {
      $this->art_descontinuado_1 = explode(";", trim($this->art_descontinuado));
  } 
  else
  {
      if (empty($this->art_descontinuado))
      {
          $this->art_descontinuado_1= array(); 
          $this->art_descontinuado= "";
      } 
      else
      {
          $this->art_descontinuado_1= $this->art_descontinuado; 
          $this->art_descontinuado= ""; 
          foreach ($this->art_descontinuado_1 as $cada_art_descontinuado)
          {
             if (!empty($art_descontinuado))
             {
                 $this->art_descontinuado.= ";"; 
             } 
             $this->art_descontinuado.= $cada_art_descontinuado; 
          } 
      } 
  } 
?> 

    <TD class="scFormDataOdd css_art_descontinuado_line" id="hidden_field_data_art_descontinuado" style="<?php echo $sStyleHidden_art_descontinuado; ?>vertical-align: top;"> <span class="scFormLabelOddFormat css_art_descontinuado_label" style=""><span id="id_label_art_descontinuado"><?php echo $this->nm_new_label['art_descontinuado']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["art_descontinuado"]) &&  $this->nmgp_cmp_readonly["art_descontinuado"] == "on") { 

$art_descontinuado_look = "";
 if ($this->art_descontinuado == "1") { $art_descontinuado_look .= "SI" ;} 
 if (empty($art_descontinuado_look)) { $art_descontinuado_look = $this->art_descontinuado; }
?>
<input type="hidden" name="art_descontinuado" value="<?php echo $this->form_encode_input($art_descontinuado) . "\">" . $art_descontinuado_look . ""; ?>
<?php } else { ?>

<?php

$art_descontinuado_look = "";
 if ($this->art_descontinuado == "1") { $art_descontinuado_look .= "SI" ;} 
 if (empty($art_descontinuado_look)) { $art_descontinuado_look = $this->art_descontinuado; }
?>
<span id="id_read_on_art_descontinuado" class="css_art_descontinuado_line" style="<?php echo $sStyleReadLab_art_descontinuado; ?>"><?php echo $this->form_format_readonly("art_descontinuado", $this->form_encode_input($art_descontinuado_look)); ?></span><span id="id_read_off_art_descontinuado" class="css_read_off_art_descontinuado css_art_descontinuado_line" style="<?php echo $sStyleReadInp_art_descontinuado; ?>"><?php echo "<div id=\"idAjaxCheckbox_art_descontinuado\" style=\"display: inline-block\" class=\"css_art_descontinuado_line\">\r\n"; ?><TABLE cellspacing=0 cellpadding=0 border=0><TR>
  <TD class="scFormDataFontOdd css_art_descontinuado_line"><?php $tempOptionId = "id-opt-art_descontinuado" . $sc_seq_vert . "-1"; ?>
 <div class="sc switch">
 <input type=checkbox id="<?php echo $tempOptionId ?>" class="sc-ui-checkbox-art_descontinuado sc-ui-checkbox-art_descontinuado" name="art_descontinuado[]" value="1"
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_articulo_mob']['Lookup_art_descontinuado'][] = '1'; ?>
<?php  if (in_array("1", $this->art_descontinuado_1))  { echo " checked" ;} ?> onClick="" ><span></span>
<label for="<?php echo $tempOptionId ?>">SI</label> </div>
</TD>
</TR></TABLE>
<?php echo "</div>\r\n"; ?></span><?php  }?>
<span style="display: inline-block"><?php echo nmButtonOutput($this->arr_buttons, "bfieldhelp", "nm_mostra_mens('art_descontinuado')", "nm_mostra_mens('art_descontinuado')", "", "", "", "", "", "", "", $this->Ini->path_botoes, "", "", "", "", "");?>
</span> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['cant_tmp']))
    {
        $this->nm_new_label['cant_tmp'] = "Cant. en la empresa";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $cant_tmp = $this->cant_tmp;
   $sStyleHidden_cant_tmp = '';
   if (isset($this->nmgp_cmp_hidden['cant_tmp']) && $this->nmgp_cmp_hidden['cant_tmp'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['cant_tmp']);
       $sStyleHidden_cant_tmp = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_cant_tmp = 'display: none;';
   $sStyleReadInp_cant_tmp = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['cant_tmp']) && $this->nmgp_cmp_readonly['cant_tmp'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['cant_tmp']);
       $sStyleReadLab_cant_tmp = '';
       $sStyleReadInp_cant_tmp = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['cant_tmp']) && $this->nmgp_cmp_hidden['cant_tmp'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="cant_tmp" value="<?php echo $this->form_encode_input($cant_tmp) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_cant_tmp_line" id="hidden_field_data_cant_tmp" style="<?php echo $sStyleHidden_cant_tmp; ?>vertical-align: top;"> <span class="scFormLabelOddFormat css_cant_tmp_label" style=""><span id="id_label_cant_tmp"><?php echo $this->nm_new_label['cant_tmp']; ?></span></span><br><input type="hidden" name="cant_tmp" value="<?php echo $this->form_encode_input($cant_tmp); ?>"><span id="id_ajax_label_cant_tmp"><?php echo nl2br($cant_tmp); ?></span>
<span style="display: inline-block"><?php echo nmButtonOutput($this->arr_buttons, "bfieldhelp", "nm_mostra_mens('cant_tmp')", "nm_mostra_mens('cant_tmp')", "", "", "", "", "", "", "", $this->Ini->path_botoes, "", "", "", "", "");?>
</span> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['ultima_ref']))
    {
        $this->nm_new_label['ultima_ref'] = "Ultima Referencia creada";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $ultima_ref = $this->ultima_ref;
   $sStyleHidden_ultima_ref = '';
   if (isset($this->nmgp_cmp_hidden['ultima_ref']) && $this->nmgp_cmp_hidden['ultima_ref'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['ultima_ref']);
       $sStyleHidden_ultima_ref = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_ultima_ref = 'display: none;';
   $sStyleReadInp_ultima_ref = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['ultima_ref']) && $this->nmgp_cmp_readonly['ultima_ref'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['ultima_ref']);
       $sStyleReadLab_ultima_ref = '';
       $sStyleReadInp_ultima_ref = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['ultima_ref']) && $this->nmgp_cmp_hidden['ultima_ref'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="ultima_ref" value="<?php echo $this->form_encode_input($ultima_ref) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_ultima_ref_line" id="hidden_field_data_ultima_ref" style="<?php echo $sStyleHidden_ultima_ref; ?>vertical-align: top;"> <span class="scFormLabelOddFormat css_ultima_ref_label" style=""><span id="id_label_ultima_ref"><?php echo $this->nm_new_label['ultima_ref']; ?></span></span><br><input type="hidden" name="ultima_ref" value="<?php echo $this->form_encode_input($ultima_ref); ?>"><span id="id_ajax_label_ultima_ref"><?php echo nl2br($ultima_ref); ?></span>
<span class="scFormPopupBubble" style="display: inline-block"><span class="scFormPopupTrigger"><?php echo nmButtonOutput($this->arr_buttons, "bfieldhelp", "return false;", "return false;", "", "", "", "", "", "", "", $this->Ini->path_botoes, "", "", "", "", "");?>
</span><table class="scFormPopup"><tbody><?php
if (isset($_SESSION['scriptcase']['reg_conf']['html_dir']) && $_SESSION['scriptcase']['reg_conf']['html_dir'] == " DIR='RTL'") {
?>
<tr><td class="scFormPopupTopRight scFormPopupCorner"></td><td class="scFormPopupTop"></td><td class="scFormPopupTopLeft scFormPopupCorner"></td></tr><tr><td class="scFormPopupRight"></td><td class="scFormPopupContent">Ultima referencia creada en el sistema, no olvide que el campo referencia obligatorio.</td><td class="scFormPopupLeft"></td></tr><tr><td class="scFormPopupBottomRight scFormPopupCorner"></td><td class="scFormPopupBottom"><img src="<?php echo $this->Ini->path_icones . '/' . $this->Ini->Bubble_tail; ?>" /></td><td class="scFormPopupBottomLeft scFormPopupCorner"></td></tr><?php
} else {
?>
<tr><td class="scFormPopupTopLeft scFormPopupCorner"></td><td class="scFormPopupTop"></td><td class="scFormPopupTopRight scFormPopupCorner"></td></tr><tr><td class="scFormPopupLeft"></td><td class="scFormPopupContent">Ultima referencia creada en el sistema, no olvide que el campo referencia obligatorio.</td><td class="scFormPopupRight"></td></tr><tr><td class="scFormPopupBottomLeft scFormPopupCorner"></td><td class="scFormPopupBottom"><img src="<?php echo $this->Ini->path_icones . '/' . $this->Ini->Bubble_tail; ?>" /></td><td class="scFormPopupBottomRight scFormPopupCorner"></td></tr><?php
}
?>
</tbody></table></span> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 






<?php $sStyleHidden_ultima_ref_dumb = ('' == $sStyleHidden_ultima_ref) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_ultima_ref_dumb" style="<?php echo $sStyleHidden_ultima_ref_dumb; ?>"></TD>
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
       <TD align="" valign="" class="scFormBlockFont">Datos básicos</TD>
       
      </TR>
     </TABLE>
    </TD>




   </tr>
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['referencia_anter']))
    {
        $this->nm_new_label['referencia_anter'] = "Referencia";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $referencia_anter = $this->referencia_anter;
   $sStyleHidden_referencia_anter = '';
   if (isset($this->nmgp_cmp_hidden['referencia_anter']) && $this->nmgp_cmp_hidden['referencia_anter'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['referencia_anter']);
       $sStyleHidden_referencia_anter = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_referencia_anter = 'display: none;';
   $sStyleReadInp_referencia_anter = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['referencia_anter']) && $this->nmgp_cmp_readonly['referencia_anter'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['referencia_anter']);
       $sStyleReadLab_referencia_anter = '';
       $sStyleReadInp_referencia_anter = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['referencia_anter']) && $this->nmgp_cmp_hidden['referencia_anter'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="referencia_anter" value="<?php echo $this->form_encode_input($referencia_anter) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_referencia_anter_line" id="hidden_field_data_referencia_anter" style="<?php echo $sStyleHidden_referencia_anter; ?>vertical-align: top;"> <span class="scFormLabelOddFormat css_referencia_anter_label" style=""><span id="id_label_referencia_anter"><?php echo $this->nm_new_label['referencia_anter']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["referencia_anter"]) &&  $this->nmgp_cmp_readonly["referencia_anter"] == "on") { 

 ?>
<input type="hidden" name="referencia_anter" value="<?php echo $this->form_encode_input($referencia_anter) . "\">" . $referencia_anter . ""; ?>
<?php } else { ?>
<span id="id_read_on_referencia_anter" class="sc-ui-readonly-referencia_anter css_referencia_anter_line" style="<?php echo $sStyleReadLab_referencia_anter; ?>"><?php echo $this->form_format_readonly("referencia_anter", $this->form_encode_input($this->referencia_anter)); ?></span><span id="id_read_off_referencia_anter" class="css_read_off_referencia_anter<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_referencia_anter; ?>">
 <input class="sc-js-input scFormObjectOdd css_referencia_anter_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_referencia_anter" type=text name="referencia_anter" value="<?php echo $this->form_encode_input($referencia_anter) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=45"; } ?> alt="{datatype: 'integer', maxLength: 45, thousandsSep: '', thousandsFormat: <?php echo $this->field_config['referencia_anter']['symbol_fmt']; ?>, allowNegative: false, onlyNegative: false, negativePos: <?php echo (4 == $this->field_config['referencia_anter']['format_neg'] ? "'suffix'" : "'prefix'") ?>, enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
 </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['nombre']))
    {
        $this->nm_new_label['nombre'] = "Nombre";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $nombre = $this->nombre;
   $sStyleHidden_nombre = '';
   if (isset($this->nmgp_cmp_hidden['nombre']) && $this->nmgp_cmp_hidden['nombre'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['nombre']);
       $sStyleHidden_nombre = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_nombre = 'display: none;';
   $sStyleReadInp_nombre = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['nombre']) && $this->nmgp_cmp_readonly['nombre'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['nombre']);
       $sStyleReadLab_nombre = '';
       $sStyleReadInp_nombre = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['nombre']) && $this->nmgp_cmp_hidden['nombre'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="nombre" value="<?php echo $this->form_encode_input($nombre) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_nombre_line" id="hidden_field_data_nombre" style="<?php echo $sStyleHidden_nombre; ?>vertical-align: top;"> <span class="scFormLabelOddFormat css_nombre_label" style=""><span id="id_label_nombre"><?php echo $this->nm_new_label['nombre']; ?></span><?php if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_articulo_mob']['php_cmp_required']['nombre']) || $_SESSION['sc_session'][$this->Ini->sc_page]['form_articulo_mob']['php_cmp_required']['nombre'] == "on") { ?> <span class="scFormRequiredOdd">*</span> <?php }?></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["nombre"]) &&  $this->nmgp_cmp_readonly["nombre"] == "on") { 

 ?>
<input type="hidden" name="nombre" value="<?php echo $this->form_encode_input($nombre) . "\">" . $nombre . ""; ?>
<?php } else { ?>
<span id="id_read_on_nombre" class="sc-ui-readonly-nombre css_nombre_line" style="<?php echo $sStyleReadLab_nombre; ?>"><?php echo $this->form_format_readonly("nombre", $this->form_encode_input($this->nombre)); ?></span><span id="id_read_off_nombre" class="css_read_off_nombre<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_nombre; ?>">
 <input class="sc-js-input scFormObjectOdd css_nombre_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_nombre" type=text name="nombre" value="<?php echo $this->form_encode_input($nombre) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=45"; } ?> maxlength=255 alt="{datatype: 'text', maxLength: 255, allowedChars: '<?php echo $this->allowedCharsCharset("") ?>', lettersCase: 'upper', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
 </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['codigo_bar']))
    {
        $this->nm_new_label['codigo_bar'] = "Código de Barras";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $codigo_bar = $this->codigo_bar;
   $sStyleHidden_codigo_bar = '';
   if (isset($this->nmgp_cmp_hidden['codigo_bar']) && $this->nmgp_cmp_hidden['codigo_bar'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['codigo_bar']);
       $sStyleHidden_codigo_bar = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_codigo_bar = 'display: none;';
   $sStyleReadInp_codigo_bar = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['codigo_bar']) && $this->nmgp_cmp_readonly['codigo_bar'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['codigo_bar']);
       $sStyleReadLab_codigo_bar = '';
       $sStyleReadInp_codigo_bar = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['codigo_bar']) && $this->nmgp_cmp_hidden['codigo_bar'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="codigo_bar" value="<?php echo $this->form_encode_input($codigo_bar) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_codigo_bar_line" id="hidden_field_data_codigo_bar" style="<?php echo $sStyleHidden_codigo_bar; ?>vertical-align: top;"> <span class="scFormLabelOddFormat css_codigo_bar_label" style=""><span id="id_label_codigo_bar"><?php echo $this->nm_new_label['codigo_bar']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["codigo_bar"]) &&  $this->nmgp_cmp_readonly["codigo_bar"] == "on") { 

 ?>
<input type="hidden" name="codigo_bar" value="<?php echo $this->form_encode_input($codigo_bar) . "\">" . $codigo_bar . ""; ?>
<?php } else { ?>
<span id="id_read_on_codigo_bar" class="sc-ui-readonly-codigo_bar css_codigo_bar_line" style="<?php echo $sStyleReadLab_codigo_bar; ?>"><?php echo $this->form_format_readonly("codigo_bar", $this->form_encode_input($this->codigo_bar)); ?></span><span id="id_read_off_codigo_bar" class="css_read_off_codigo_bar<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_codigo_bar; ?>">
 <input class="sc-js-input scFormObjectOdd css_codigo_bar_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_codigo_bar" type=text name="codigo_bar" value="<?php echo $this->form_encode_input($codigo_bar) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=20"; } ?> maxlength=20 alt="{enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
 </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['parte_numero']))
    {
        $this->nm_new_label['parte_numero'] = "Parte Numero";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $parte_numero = $this->parte_numero;
   $sStyleHidden_parte_numero = '';
   if (isset($this->nmgp_cmp_hidden['parte_numero']) && $this->nmgp_cmp_hidden['parte_numero'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['parte_numero']);
       $sStyleHidden_parte_numero = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_parte_numero = 'display: none;';
   $sStyleReadInp_parte_numero = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['parte_numero']) && $this->nmgp_cmp_readonly['parte_numero'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['parte_numero']);
       $sStyleReadLab_parte_numero = '';
       $sStyleReadInp_parte_numero = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['parte_numero']) && $this->nmgp_cmp_hidden['parte_numero'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="parte_numero" value="<?php echo $this->form_encode_input($parte_numero) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_parte_numero_line" id="hidden_field_data_parte_numero" style="<?php echo $sStyleHidden_parte_numero; ?>vertical-align: top;"> <span class="scFormLabelOddFormat css_parte_numero_label" style=""><span id="id_label_parte_numero"><?php echo $this->nm_new_label['parte_numero']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["parte_numero"]) &&  $this->nmgp_cmp_readonly["parte_numero"] == "on") { 

 ?>
<input type="hidden" name="parte_numero" value="<?php echo $this->form_encode_input($parte_numero) . "\">" . $parte_numero . ""; ?>
<?php } else { ?>
<span id="id_read_on_parte_numero" class="sc-ui-readonly-parte_numero css_parte_numero_line" style="<?php echo $sStyleReadLab_parte_numero; ?>"><?php echo $this->form_format_readonly("parte_numero", $this->form_encode_input($this->parte_numero)); ?></span><span id="id_read_off_parte_numero" class="css_read_off_parte_numero<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_parte_numero; ?>">
 <input class="sc-js-input scFormObjectOdd css_parte_numero_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_parte_numero" type=text name="parte_numero" value="<?php echo $this->form_encode_input($parte_numero) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=45"; } ?> maxlength=50 alt="{datatype: 'text', maxLength: 50, allowedChars: '<?php echo $this->allowedCharsCharset("") ?>', lettersCase: '', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
 </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 






<?php $sStyleHidden_parte_numero_dumb = ('' == $sStyleHidden_parte_numero) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_parte_numero_dumb" style="<?php echo $sStyleHidden_parte_numero_dumb; ?>"></TD>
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
       <TD align="" valign="" class="scFormBlockFont">Categoría</TD>
       
      </TR>
     </TABLE>
    </TD>




   </tr>
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
   if (!isset($this->nm_new_label['categoria']))
   {
       $this->nm_new_label['categoria'] = "Categoria";
   }
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $categoria = $this->categoria;
   $sStyleHidden_categoria = '';
   if (isset($this->nmgp_cmp_hidden['categoria']) && $this->nmgp_cmp_hidden['categoria'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['categoria']);
       $sStyleHidden_categoria = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_categoria = 'display: none;';
   $sStyleReadInp_categoria = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['categoria']) && $this->nmgp_cmp_readonly['categoria'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['categoria']);
       $sStyleReadLab_categoria = '';
       $sStyleReadInp_categoria = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['categoria']) && $this->nmgp_cmp_hidden['categoria'] == 'off') { $sc_hidden_yes++; ?>
<input type=hidden name="categoria" value="<?php echo $this->form_encode_input($this->categoria) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_categoria_line" id="hidden_field_data_categoria" style="<?php echo $sStyleHidden_categoria; ?>vertical-align: top;"> <span class="scFormLabelOddFormat css_categoria_label" style=""><span id="id_label_categoria"><?php echo $this->nm_new_label['categoria']; ?></span><?php if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_articulo_mob']['php_cmp_required']['categoria']) || $_SESSION['sc_session'][$this->Ini->sc_page]['form_articulo_mob']['php_cmp_required']['categoria'] == "on") { ?> <span class="scFormRequiredOdd">*</span> <?php }?></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["categoria"]) &&  $this->nmgp_cmp_readonly["categoria"] == "on") { 
 
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_articulo_mob']['Lookup_categoria']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_articulo_mob']['Lookup_categoria'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_articulo_mob']['Lookup_categoria']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_articulo_mob']['Lookup_categoria'] = array(); 
}
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_articulo_mob']['Lookup_categoria']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_articulo_mob']['Lookup_categoria'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_articulo_mob']['Lookup_categoria']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_articulo_mob']['Lookup_categoria'] = array(); 
    }

   $old_value_fecha = $this->fecha;
   $old_value_fecha_compra = $this->fecha_compra;
   $old_value_ultimo_costo = $this->ultimo_costo;
   $old_value_cant_tmp = $this->cant_tmp;
   $old_value_referencia_anter = $this->referencia_anter;
   $old_value_inc_valor = $this->inc_valor;
   $old_value_inc_porcentaje = $this->inc_porcentaje;
   $old_value_sobretasa = $this->sobretasa;
   $old_value_garantia = $this->garantia;
   $old_value_peso = $this->peso;
   $old_value_centrocost = $this->centrocost;
   $this->nm_tira_formatacao();
   $this->nm_converte_datas(false);


   $unformatted_value_fecha = $this->fecha;
   $unformatted_value_fecha_compra = $this->fecha_compra;
   $unformatted_value_ultimo_costo = $this->ultimo_costo;
   $unformatted_value_cant_tmp = $this->cant_tmp;
   $unformatted_value_referencia_anter = $this->referencia_anter;
   $unformatted_value_inc_valor = $this->inc_valor;
   $unformatted_value_inc_porcentaje = $this->inc_porcentaje;
   $unformatted_value_sobretasa = $this->sobretasa;
   $unformatted_value_garantia = $this->garantia;
   $unformatted_value_peso = $this->peso;
   $unformatted_value_centrocost = $this->centrocost;

   $kit_inventario_val_str = "";
   if (!empty($this->kit_inventario))
   {
       if (is_array($this->kit_inventario))
       {
           $Tmp_array = $this->kit_inventario;
       }
       else
       {
           $Tmp_array = explode(";", $this->kit_inventario);
       }
       $kit_inventario_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $kit_inventario_val_str)
          {
             $kit_inventario_val_str .= ", ";
          }
          $kit_inventario_val_str .= $Tmp_val_cmp;
       }
   }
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
   $modelo_val_str = "''";
   if (!empty($this->modelo))
   {
       if (is_array($this->modelo))
       {
           $Tmp_array = $this->modelo;
       }
       else
       {
           $Tmp_array = explode(",", $this->modelo);
       }
       $modelo_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $modelo_val_str)
          {
             $modelo_val_str .= ", ";
          }
          $modelo_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $prioritario_val_str = "";
   if (!empty($this->prioritario))
   {
       if (is_array($this->prioritario))
       {
           $Tmp_array = $this->prioritario;
       }
       else
       {
           $Tmp_array = explode(";", $this->prioritario);
       }
       $prioritario_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $prioritario_val_str)
          {
             $prioritario_val_str .= ", ";
          }
          $prioritario_val_str .= $Tmp_val_cmp;
       }
   }
   $es_equivalente_val_str = "";
   if (!empty($this->es_equivalente))
   {
       if (is_array($this->es_equivalente))
       {
           $Tmp_array = $this->es_equivalente;
       }
       else
       {
           $Tmp_array = explode(";", $this->es_equivalente);
       }
       $es_equivalente_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $es_equivalente_val_str)
          {
             $es_equivalente_val_str .= ", ";
          }
          $es_equivalente_val_str .= $Tmp_val_cmp;
       }
   }
   $color_val_str = "''";
   if (!empty($this->color))
   {
       if (is_array($this->color))
       {
           $Tmp_array = $this->color;
       }
       else
       {
           $Tmp_array = explode(";", $this->color);
       }
       $color_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $color_val_str)
          {
             $color_val_str .= ", ";
          }
          $color_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $aplica_conv_val_str = "";
   if (!empty($this->aplica_conv))
   {
       if (is_array($this->aplica_conv))
       {
           $Tmp_array = $this->aplica_conv;
       }
       else
       {
           $Tmp_array = explode(";", $this->aplica_conv);
       }
       $aplica_conv_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $aplica_conv_val_str)
          {
             $aplica_conv_val_str .= ", ";
          }
          $aplica_conv_val_str .= $Tmp_val_cmp;
       }
   }
   $art_descontinuado_val_str = "";
   if (!empty($this->art_descontinuado))
   {
       if (is_array($this->art_descontinuado))
       {
           $Tmp_array = $this->art_descontinuado;
       }
       else
       {
           $Tmp_array = explode(";", $this->art_descontinuado);
       }
       $art_descontinuado_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $art_descontinuado_val_str)
          {
             $art_descontinuado_val_str .= ", ";
          }
          $art_descontinuado_val_str .= $Tmp_val_cmp;
       }
   }
   $caracteristica_cotizacion_val_str = "";
   if (!empty($this->caracteristica_cotizacion))
   {
       if (is_array($this->caracteristica_cotizacion))
       {
           $Tmp_array = $this->caracteristica_cotizacion;
       }
       else
       {
           $Tmp_array = explode(";", $this->caracteristica_cotizacion);
       }
       $caracteristica_cotizacion_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $caracteristica_cotizacion_val_str)
          {
             $caracteristica_cotizacion_val_str .= ", ";
          }
          $caracteristica_cotizacion_val_str .= $Tmp_val_cmp;
       }
   }
   $nm_comando = "SELECT idgrupocat, nombre  FROM grupo_categoria  ORDER BY nombre";

   $this->fecha = $old_value_fecha;
   $this->fecha_compra = $old_value_fecha_compra;
   $this->ultimo_costo = $old_value_ultimo_costo;
   $this->cant_tmp = $old_value_cant_tmp;
   $this->referencia_anter = $old_value_referencia_anter;
   $this->inc_valor = $old_value_inc_valor;
   $this->inc_porcentaje = $old_value_inc_porcentaje;
   $this->sobretasa = $old_value_sobretasa;
   $this->garantia = $old_value_garantia;
   $this->peso = $old_value_peso;
   $this->centrocost = $old_value_centrocost;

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
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_articulo_mob']['Lookup_categoria'][] = $rs->fields[0];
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
   $categoria_look = ""; 
   $todox = str_replace("?#?@?#?", "?#?@ ?#?", trim($nmgp_def_dados)) ; 
   $todo  = explode("?@?", $todox) ; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->categoria_1))
          {
              foreach ($this->categoria_1 as $tmp_categoria)
              {
                  if (trim($tmp_categoria) === trim($cadaselect[1])) { $categoria_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->categoria) === trim($cadaselect[1])) { $categoria_look .= $cadaselect[0]; } 
          $x++; 
   }

?>
<input type="hidden" name="categoria" value="<?php echo $this->form_encode_input($categoria) . "\">" . $categoria_look . ""; ?>
<?php } else { ?>
<?php
   $todo = $this->Form_lookup_categoria();
   $x = 0 ; 
   $categoria_look = ""; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->categoria_1))
          {
              foreach ($this->categoria_1 as $tmp_categoria)
              {
                  if (trim($tmp_categoria) === trim($cadaselect[1])) { $categoria_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->categoria) === trim($cadaselect[1])) { $categoria_look .= $cadaselect[0]; } 
          $x++; 
   }
          if (empty($categoria_look))
          {
              $categoria_look = $this->categoria;
          }
   $x = 0; 
   echo "<span id=\"id_read_on_categoria\" class=\"css_categoria_line\" style=\"" .  $sStyleReadLab_categoria . "\">" . $this->form_format_readonly("categoria", $this->form_encode_input($categoria_look)) . "</span><span id=\"id_read_off_categoria\" class=\"css_read_off_categoria" . $this->classes_100perc_fields['span_input'] . "\" style=\"white-space: nowrap; " . $sStyleReadInp_categoria . "\">";
   echo " <span id=\"idAjaxSelect_categoria\" class=\"" . $this->classes_100perc_fields['span_select'] . "\"><select class=\"sc-js-input scFormObjectOdd css_categoria_obj" . $this->classes_100perc_fields['input'] . "\" style=\"\" id=\"id_sc_field_categoria\" name=\"categoria\" size=\"1\" alt=\"{type: 'select', enterTab: false}\">" ; 
   echo "\r" ; 
   $_SESSION['sc_session'][$this->Ini->sc_page]['form_articulo_mob']['Lookup_categoria'][] = ''; 
   echo "  <option value=\"\">" . str_replace("<", "&lt;"," ") . "</option>" ; 
   while (!empty($todo[$x]) && !$nm_nao_carga) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          echo "  <option value=\"$cadaselect[1]\"" ; 
          if (trim($this->categoria) === trim($cadaselect[1])) 
          {
              echo " selected" ; 
          }
          if (strtoupper($cadaselect[2]) == "S") 
          {
              if (empty($this->categoria)) 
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
   if (isset($this->Ini->sc_lig_md5["form_grupo_categoria"]) && $this->Ini->sc_lig_md5["form_grupo_categoria"] == "S") {
       $Parms_Lig  = "nm_evt_ret_edit*scindo_ajax_form_articulo_mob_lkpedt_refresh_categoria*scoutnmgp_url_saida*scinmodal*scoutnmgp_outra_jan*scintrue*scoutsc_redir_atualiz*scinok*scout";
       $Md5_Lig    = "@SC_par@" . $this->form_encode_input($this->Ini->sc_page) . "@SC_par@form_articulo_mob@SC_par@" . md5($Parms_Lig);
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_articulo_mob']['Lig_Md5'][md5($Parms_Lig)] = $Parms_Lig;
   } else {
       $Md5_Lig  = "nm_evt_ret_edit*scindo_ajax_form_articulo_mob_lkpedt_refresh_categoria*scoutnmgp_url_saida*scinmodal*scoutnmgp_outra_jan*scintrue*scoutsc_redir_atualiz*scinok*scout";
   }
 ?><?php echo nmButtonOutput($this->arr_buttons, "bform_lookuplink", "", "", "fldedt_categoria", "", "", "", "", "", "", $this->Ini->path_botoes, "", "", "thickbox", "" . $this->Ini->link_form_grupo_categoria_edit . "?script_case_init=" . $this->Ini->sc_page . "&nmgp_parms=" . $Md5_Lig . "&SC_lig_apl_orig=form_articulo_mob&KeepThis=true&TB_iframe=true&height=550&width=800&modal=true", "");?>
<?php    echo "</span>";
?> 
<?php  }?>
 </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
   if (!isset($this->nm_new_label['subgrupo']))
   {
       $this->nm_new_label['subgrupo'] = "Subcategoria";
   }
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $subgrupo = $this->subgrupo;
   $sStyleHidden_subgrupo = '';
   if (isset($this->nmgp_cmp_hidden['subgrupo']) && $this->nmgp_cmp_hidden['subgrupo'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['subgrupo']);
       $sStyleHidden_subgrupo = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_subgrupo = 'display: none;';
   $sStyleReadInp_subgrupo = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['subgrupo']) && $this->nmgp_cmp_readonly['subgrupo'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['subgrupo']);
       $sStyleReadLab_subgrupo = '';
       $sStyleReadInp_subgrupo = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['subgrupo']) && $this->nmgp_cmp_hidden['subgrupo'] == 'off') { $sc_hidden_yes++; ?>
<input type=hidden name="subgrupo" value="<?php echo $this->form_encode_input($this->subgrupo) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_subgrupo_line" id="hidden_field_data_subgrupo" style="<?php echo $sStyleHidden_subgrupo; ?>vertical-align: top;"> <span class="scFormLabelOddFormat css_subgrupo_label" style=""><span id="id_label_subgrupo"><?php echo $this->nm_new_label['subgrupo']; ?></span><?php if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_articulo_mob']['php_cmp_required']['subgrupo']) || $_SESSION['sc_session'][$this->Ini->sc_page]['form_articulo_mob']['php_cmp_required']['subgrupo'] == "on") { ?> <span class="scFormRequiredOdd">*</span> <?php }?></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["subgrupo"]) &&  $this->nmgp_cmp_readonly["subgrupo"] == "on") { 
 
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_articulo_mob']['Lookup_subgrupo']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_articulo_mob']['Lookup_subgrupo'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_articulo_mob']['Lookup_subgrupo']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_articulo_mob']['Lookup_subgrupo'] = array(); 
}
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_articulo_mob']['Lookup_subgrupo']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_articulo_mob']['Lookup_subgrupo'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_articulo_mob']['Lookup_subgrupo']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_articulo_mob']['Lookup_subgrupo'] = array(); 
    }

   $old_value_fecha = $this->fecha;
   $old_value_fecha_compra = $this->fecha_compra;
   $old_value_ultimo_costo = $this->ultimo_costo;
   $old_value_cant_tmp = $this->cant_tmp;
   $old_value_referencia_anter = $this->referencia_anter;
   $old_value_inc_valor = $this->inc_valor;
   $old_value_inc_porcentaje = $this->inc_porcentaje;
   $old_value_sobretasa = $this->sobretasa;
   $old_value_garantia = $this->garantia;
   $old_value_peso = $this->peso;
   $old_value_centrocost = $this->centrocost;
   $this->nm_tira_formatacao();
   $this->nm_converte_datas(false);


   $unformatted_value_fecha = $this->fecha;
   $unformatted_value_fecha_compra = $this->fecha_compra;
   $unformatted_value_ultimo_costo = $this->ultimo_costo;
   $unformatted_value_cant_tmp = $this->cant_tmp;
   $unformatted_value_referencia_anter = $this->referencia_anter;
   $unformatted_value_inc_valor = $this->inc_valor;
   $unformatted_value_inc_porcentaje = $this->inc_porcentaje;
   $unformatted_value_sobretasa = $this->sobretasa;
   $unformatted_value_garantia = $this->garantia;
   $unformatted_value_peso = $this->peso;
   $unformatted_value_centrocost = $this->centrocost;

   $kit_inventario_val_str = "";
   if (!empty($this->kit_inventario))
   {
       if (is_array($this->kit_inventario))
       {
           $Tmp_array = $this->kit_inventario;
       }
       else
       {
           $Tmp_array = explode(";", $this->kit_inventario);
       }
       $kit_inventario_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $kit_inventario_val_str)
          {
             $kit_inventario_val_str .= ", ";
          }
          $kit_inventario_val_str .= $Tmp_val_cmp;
       }
   }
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
   $modelo_val_str = "''";
   if (!empty($this->modelo))
   {
       if (is_array($this->modelo))
       {
           $Tmp_array = $this->modelo;
       }
       else
       {
           $Tmp_array = explode(",", $this->modelo);
       }
       $modelo_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $modelo_val_str)
          {
             $modelo_val_str .= ", ";
          }
          $modelo_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $prioritario_val_str = "";
   if (!empty($this->prioritario))
   {
       if (is_array($this->prioritario))
       {
           $Tmp_array = $this->prioritario;
       }
       else
       {
           $Tmp_array = explode(";", $this->prioritario);
       }
       $prioritario_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $prioritario_val_str)
          {
             $prioritario_val_str .= ", ";
          }
          $prioritario_val_str .= $Tmp_val_cmp;
       }
   }
   $es_equivalente_val_str = "";
   if (!empty($this->es_equivalente))
   {
       if (is_array($this->es_equivalente))
       {
           $Tmp_array = $this->es_equivalente;
       }
       else
       {
           $Tmp_array = explode(";", $this->es_equivalente);
       }
       $es_equivalente_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $es_equivalente_val_str)
          {
             $es_equivalente_val_str .= ", ";
          }
          $es_equivalente_val_str .= $Tmp_val_cmp;
       }
   }
   $color_val_str = "''";
   if (!empty($this->color))
   {
       if (is_array($this->color))
       {
           $Tmp_array = $this->color;
       }
       else
       {
           $Tmp_array = explode(";", $this->color);
       }
       $color_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $color_val_str)
          {
             $color_val_str .= ", ";
          }
          $color_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $aplica_conv_val_str = "";
   if (!empty($this->aplica_conv))
   {
       if (is_array($this->aplica_conv))
       {
           $Tmp_array = $this->aplica_conv;
       }
       else
       {
           $Tmp_array = explode(";", $this->aplica_conv);
       }
       $aplica_conv_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $aplica_conv_val_str)
          {
             $aplica_conv_val_str .= ", ";
          }
          $aplica_conv_val_str .= $Tmp_val_cmp;
       }
   }
   $art_descontinuado_val_str = "";
   if (!empty($this->art_descontinuado))
   {
       if (is_array($this->art_descontinuado))
       {
           $Tmp_array = $this->art_descontinuado;
       }
       else
       {
           $Tmp_array = explode(";", $this->art_descontinuado);
       }
       $art_descontinuado_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $art_descontinuado_val_str)
          {
             $art_descontinuado_val_str .= ", ";
          }
          $art_descontinuado_val_str .= $Tmp_val_cmp;
       }
   }
   $caracteristica_cotizacion_val_str = "";
   if (!empty($this->caracteristica_cotizacion))
   {
       if (is_array($this->caracteristica_cotizacion))
       {
           $Tmp_array = $this->caracteristica_cotizacion;
       }
       else
       {
           $Tmp_array = explode(";", $this->caracteristica_cotizacion);
       }
       $caracteristica_cotizacion_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $caracteristica_cotizacion_val_str)
          {
             $caracteristica_cotizacion_val_str .= ", ";
          }
          $caracteristica_cotizacion_val_str .= $Tmp_val_cmp;
       }
   }
   $nm_comando = "SELECT idsubgrupo, nombre  FROM subgrupo  ORDER BY nombre";

   $this->fecha = $old_value_fecha;
   $this->fecha_compra = $old_value_fecha_compra;
   $this->ultimo_costo = $old_value_ultimo_costo;
   $this->cant_tmp = $old_value_cant_tmp;
   $this->referencia_anter = $old_value_referencia_anter;
   $this->inc_valor = $old_value_inc_valor;
   $this->inc_porcentaje = $old_value_inc_porcentaje;
   $this->sobretasa = $old_value_sobretasa;
   $this->garantia = $old_value_garantia;
   $this->peso = $old_value_peso;
   $this->centrocost = $old_value_centrocost;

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
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_articulo_mob']['Lookup_subgrupo'][] = $rs->fields[0];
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
   $subgrupo_look = ""; 
   $todox = str_replace("?#?@?#?", "?#?@ ?#?", trim($nmgp_def_dados)) ; 
   $todo  = explode("?@?", $todox) ; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->subgrupo_1))
          {
              foreach ($this->subgrupo_1 as $tmp_subgrupo)
              {
                  if (trim($tmp_subgrupo) === trim($cadaselect[1])) { $subgrupo_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->subgrupo) === trim($cadaselect[1])) { $subgrupo_look .= $cadaselect[0]; } 
          $x++; 
   }

?>
<input type="hidden" name="subgrupo" value="<?php echo $this->form_encode_input($subgrupo) . "\">" . $subgrupo_look . ""; ?>
<?php } else { ?>
<?php
   $todo = $this->Form_lookup_subgrupo();
   $x = 0 ; 
   $subgrupo_look = ""; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->subgrupo_1))
          {
              foreach ($this->subgrupo_1 as $tmp_subgrupo)
              {
                  if (trim($tmp_subgrupo) === trim($cadaselect[1])) { $subgrupo_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->subgrupo) === trim($cadaselect[1])) { $subgrupo_look .= $cadaselect[0]; } 
          $x++; 
   }
          if (empty($subgrupo_look))
          {
              $subgrupo_look = $this->subgrupo;
          }
   $x = 0; 
   echo "<span id=\"id_read_on_subgrupo\" class=\"css_subgrupo_line\" style=\"" .  $sStyleReadLab_subgrupo . "\">" . $this->form_format_readonly("subgrupo", $this->form_encode_input($subgrupo_look)) . "</span><span id=\"id_read_off_subgrupo\" class=\"css_read_off_subgrupo" . $this->classes_100perc_fields['span_input'] . "\" style=\"white-space: nowrap; " . $sStyleReadInp_subgrupo . "\">";
   echo " <span id=\"idAjaxSelect_subgrupo\" class=\"" . $this->classes_100perc_fields['span_select'] . "\"><select class=\"sc-js-input scFormObjectOdd css_subgrupo_obj" . $this->classes_100perc_fields['input'] . "\" style=\"\" id=\"id_sc_field_subgrupo\" name=\"subgrupo\" size=\"1\" alt=\"{type: 'select', enterTab: false}\">" ; 
   echo "\r" ; 
   $_SESSION['sc_session'][$this->Ini->sc_page]['form_articulo_mob']['Lookup_subgrupo'][] = ''; 
   echo "  <option value=\"\">" . str_replace("<", "&lt;"," ") . "</option>" ; 
   while (!empty($todo[$x]) && !$nm_nao_carga) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          echo "  <option value=\"$cadaselect[1]\"" ; 
          if (trim($this->subgrupo) === trim($cadaselect[1])) 
          {
              echo " selected" ; 
          }
          if (strtoupper($cadaselect[2]) == "S") 
          {
              if (empty($this->subgrupo)) 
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
   if (isset($this->Ini->sc_lig_md5["form_subgrupo"]) && $this->Ini->sc_lig_md5["form_subgrupo"] == "S") {
       $Parms_Lig  = "nm_evt_ret_edit*scindo_ajax_form_articulo_mob_lkpedt_refresh_subgrupo*scoutnmgp_url_saida*scinmodal*scoutnmgp_outra_jan*scintrue*scoutsc_redir_atualiz*scinok*scout";
       $Md5_Lig    = "@SC_par@" . $this->form_encode_input($this->Ini->sc_page) . "@SC_par@form_articulo_mob@SC_par@" . md5($Parms_Lig);
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_articulo_mob']['Lig_Md5'][md5($Parms_Lig)] = $Parms_Lig;
   } else {
       $Md5_Lig  = "nm_evt_ret_edit*scindo_ajax_form_articulo_mob_lkpedt_refresh_subgrupo*scoutnmgp_url_saida*scinmodal*scoutnmgp_outra_jan*scintrue*scoutsc_redir_atualiz*scinok*scout";
   }
 ?><?php echo nmButtonOutput($this->arr_buttons, "bform_lookuplink", "", "", "fldedt_subgrupo", "", "", "", "", "", "", $this->Ini->path_botoes, "", "", "thickbox", "" . $this->Ini->link_form_subgrupo_edit . "?script_case_init=" . $this->Ini->sc_page . "&nmgp_parms=" . $Md5_Lig . "&SC_lig_apl_orig=form_articulo_mob&KeepThis=true&TB_iframe=true&height=550&width=850&modal=true", "");?>
<?php    echo "</span>";
?> 
<?php  }?>
 </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
   if (!isset($this->nm_new_label['marca']))
   {
       $this->nm_new_label['marca'] = "Marca";
   }
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $marca = $this->marca;
   $sStyleHidden_marca = '';
   if (isset($this->nmgp_cmp_hidden['marca']) && $this->nmgp_cmp_hidden['marca'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['marca']);
       $sStyleHidden_marca = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_marca = 'display: none;';
   $sStyleReadInp_marca = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['marca']) && $this->nmgp_cmp_readonly['marca'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['marca']);
       $sStyleReadLab_marca = '';
       $sStyleReadInp_marca = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['marca']) && $this->nmgp_cmp_hidden['marca'] == 'off') { $sc_hidden_yes++; ?>
<input type=hidden name="marca" value="<?php echo $this->form_encode_input($this->marca) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_marca_line" id="hidden_field_data_marca" style="<?php echo $sStyleHidden_marca; ?>vertical-align: top;"> <span class="scFormLabelOddFormat css_marca_label" style=""><span id="id_label_marca"><?php echo $this->nm_new_label['marca']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["marca"]) &&  $this->nmgp_cmp_readonly["marca"] == "on") { 
 
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_articulo_mob']['Lookup_marca']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_articulo_mob']['Lookup_marca'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_articulo_mob']['Lookup_marca']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_articulo_mob']['Lookup_marca'] = array(); 
}
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_articulo_mob']['Lookup_marca']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_articulo_mob']['Lookup_marca'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_articulo_mob']['Lookup_marca']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_articulo_mob']['Lookup_marca'] = array(); 
    }

   $old_value_fecha = $this->fecha;
   $old_value_fecha_compra = $this->fecha_compra;
   $old_value_ultimo_costo = $this->ultimo_costo;
   $old_value_cant_tmp = $this->cant_tmp;
   $old_value_referencia_anter = $this->referencia_anter;
   $old_value_inc_valor = $this->inc_valor;
   $old_value_inc_porcentaje = $this->inc_porcentaje;
   $old_value_sobretasa = $this->sobretasa;
   $old_value_garantia = $this->garantia;
   $old_value_peso = $this->peso;
   $old_value_centrocost = $this->centrocost;
   $this->nm_tira_formatacao();
   $this->nm_converte_datas(false);


   $unformatted_value_fecha = $this->fecha;
   $unformatted_value_fecha_compra = $this->fecha_compra;
   $unformatted_value_ultimo_costo = $this->ultimo_costo;
   $unformatted_value_cant_tmp = $this->cant_tmp;
   $unformatted_value_referencia_anter = $this->referencia_anter;
   $unformatted_value_inc_valor = $this->inc_valor;
   $unformatted_value_inc_porcentaje = $this->inc_porcentaje;
   $unformatted_value_sobretasa = $this->sobretasa;
   $unformatted_value_garantia = $this->garantia;
   $unformatted_value_peso = $this->peso;
   $unformatted_value_centrocost = $this->centrocost;

   $kit_inventario_val_str = "";
   if (!empty($this->kit_inventario))
   {
       if (is_array($this->kit_inventario))
       {
           $Tmp_array = $this->kit_inventario;
       }
       else
       {
           $Tmp_array = explode(";", $this->kit_inventario);
       }
       $kit_inventario_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $kit_inventario_val_str)
          {
             $kit_inventario_val_str .= ", ";
          }
          $kit_inventario_val_str .= $Tmp_val_cmp;
       }
   }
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
   $modelo_val_str = "''";
   if (!empty($this->modelo))
   {
       if (is_array($this->modelo))
       {
           $Tmp_array = $this->modelo;
       }
       else
       {
           $Tmp_array = explode(",", $this->modelo);
       }
       $modelo_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $modelo_val_str)
          {
             $modelo_val_str .= ", ";
          }
          $modelo_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $prioritario_val_str = "";
   if (!empty($this->prioritario))
   {
       if (is_array($this->prioritario))
       {
           $Tmp_array = $this->prioritario;
       }
       else
       {
           $Tmp_array = explode(";", $this->prioritario);
       }
       $prioritario_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $prioritario_val_str)
          {
             $prioritario_val_str .= ", ";
          }
          $prioritario_val_str .= $Tmp_val_cmp;
       }
   }
   $es_equivalente_val_str = "";
   if (!empty($this->es_equivalente))
   {
       if (is_array($this->es_equivalente))
       {
           $Tmp_array = $this->es_equivalente;
       }
       else
       {
           $Tmp_array = explode(";", $this->es_equivalente);
       }
       $es_equivalente_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $es_equivalente_val_str)
          {
             $es_equivalente_val_str .= ", ";
          }
          $es_equivalente_val_str .= $Tmp_val_cmp;
       }
   }
   $color_val_str = "''";
   if (!empty($this->color))
   {
       if (is_array($this->color))
       {
           $Tmp_array = $this->color;
       }
       else
       {
           $Tmp_array = explode(";", $this->color);
       }
       $color_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $color_val_str)
          {
             $color_val_str .= ", ";
          }
          $color_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $aplica_conv_val_str = "";
   if (!empty($this->aplica_conv))
   {
       if (is_array($this->aplica_conv))
       {
           $Tmp_array = $this->aplica_conv;
       }
       else
       {
           $Tmp_array = explode(";", $this->aplica_conv);
       }
       $aplica_conv_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $aplica_conv_val_str)
          {
             $aplica_conv_val_str .= ", ";
          }
          $aplica_conv_val_str .= $Tmp_val_cmp;
       }
   }
   $art_descontinuado_val_str = "";
   if (!empty($this->art_descontinuado))
   {
       if (is_array($this->art_descontinuado))
       {
           $Tmp_array = $this->art_descontinuado;
       }
       else
       {
           $Tmp_array = explode(";", $this->art_descontinuado);
       }
       $art_descontinuado_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $art_descontinuado_val_str)
          {
             $art_descontinuado_val_str .= ", ";
          }
          $art_descontinuado_val_str .= $Tmp_val_cmp;
       }
   }
   $caracteristica_cotizacion_val_str = "";
   if (!empty($this->caracteristica_cotizacion))
   {
       if (is_array($this->caracteristica_cotizacion))
       {
           $Tmp_array = $this->caracteristica_cotizacion;
       }
       else
       {
           $Tmp_array = explode(";", $this->caracteristica_cotizacion);
       }
       $caracteristica_cotizacion_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $caracteristica_cotizacion_val_str)
          {
             $caracteristica_cotizacion_val_str .= ", ";
          }
          $caracteristica_cotizacion_val_str .= $Tmp_val_cmp;
       }
   }
   $nm_comando = "SELECT id_marcas, marca  FROM marcas  ORDER BY marca";

   $this->fecha = $old_value_fecha;
   $this->fecha_compra = $old_value_fecha_compra;
   $this->ultimo_costo = $old_value_ultimo_costo;
   $this->cant_tmp = $old_value_cant_tmp;
   $this->referencia_anter = $old_value_referencia_anter;
   $this->inc_valor = $old_value_inc_valor;
   $this->inc_porcentaje = $old_value_inc_porcentaje;
   $this->sobretasa = $old_value_sobretasa;
   $this->garantia = $old_value_garantia;
   $this->peso = $old_value_peso;
   $this->centrocost = $old_value_centrocost;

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
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_articulo_mob']['Lookup_marca'][] = $rs->fields[0];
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
   $marca_look = ""; 
   $todox = str_replace("?#?@?#?", "?#?@ ?#?", trim($nmgp_def_dados)) ; 
   $todo  = explode("?@?", $todox) ; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->marca_1))
          {
              foreach ($this->marca_1 as $tmp_marca)
              {
                  if (trim($tmp_marca) === trim($cadaselect[1])) { $marca_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->marca) === trim($cadaselect[1])) { $marca_look .= $cadaselect[0]; } 
          $x++; 
   }

?>
<input type="hidden" name="marca" value="<?php echo $this->form_encode_input($marca) . "\">" . $marca_look . ""; ?>
<?php } else { ?>
<?php
   $todo = $this->Form_lookup_marca();
   $x = 0 ; 
   $marca_look = ""; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->marca_1))
          {
              foreach ($this->marca_1 as $tmp_marca)
              {
                  if (trim($tmp_marca) === trim($cadaselect[1])) { $marca_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->marca) === trim($cadaselect[1])) { $marca_look .= $cadaselect[0]; } 
          $x++; 
   }
          if (empty($marca_look))
          {
              $marca_look = $this->marca;
          }
   $x = 0; 
   echo "<span id=\"id_read_on_marca\" class=\"css_marca_line\" style=\"" .  $sStyleReadLab_marca . "\">" . $this->form_format_readonly("marca", $this->form_encode_input($marca_look)) . "</span><span id=\"id_read_off_marca\" class=\"css_read_off_marca" . $this->classes_100perc_fields['span_input'] . "\" style=\"white-space: nowrap; " . $sStyleReadInp_marca . "\">";
   echo " <span id=\"idAjaxSelect_marca\" class=\"" . $this->classes_100perc_fields['span_select'] . "\"><select class=\"sc-js-input scFormObjectOdd css_marca_obj" . $this->classes_100perc_fields['input'] . "\" style=\"\" id=\"id_sc_field_marca\" name=\"marca\" size=\"1\" alt=\"{type: 'select', enterTab: false}\">" ; 
   echo "\r" ; 
   $_SESSION['sc_session'][$this->Ini->sc_page]['form_articulo_mob']['Lookup_marca'][] = ''; 
   echo "  <option value=\"\">" . str_replace("<", "&lt;"," ") . "</option>" ; 
   while (!empty($todo[$x]) && !$nm_nao_carga) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          echo "  <option value=\"$cadaselect[1]\"" ; 
          if (trim($this->marca) === trim($cadaselect[1])) 
          {
              echo " selected" ; 
          }
          if (strtoupper($cadaselect[2]) == "S") 
          {
              if (empty($this->marca)) 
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
   if (isset($this->Ini->sc_lig_md5["form_marcas"]) && $this->Ini->sc_lig_md5["form_marcas"] == "S") {
       $Parms_Lig  = "nm_evt_ret_edit*scindo_ajax_form_articulo_mob_lkpedt_refresh_marca*scoutnmgp_url_saida*scinmodal*scoutnmgp_outra_jan*scintrue*scoutsc_redir_atualiz*scinok*scout";
       $Md5_Lig    = "@SC_par@" . $this->form_encode_input($this->Ini->sc_page) . "@SC_par@form_articulo_mob@SC_par@" . md5($Parms_Lig);
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_articulo_mob']['Lig_Md5'][md5($Parms_Lig)] = $Parms_Lig;
   } else {
       $Md5_Lig  = "nm_evt_ret_edit*scindo_ajax_form_articulo_mob_lkpedt_refresh_marca*scoutnmgp_url_saida*scinmodal*scoutnmgp_outra_jan*scintrue*scoutsc_redir_atualiz*scinok*scout";
   }
 ?><?php echo nmButtonOutput($this->arr_buttons, "bform_lookuplink", "", "", "fldedt_marca", "", "", "", "", "", "", $this->Ini->path_botoes, "", "", "thickbox", "" . $this->Ini->link_form_marcas_edit . "?script_case_init=" . $this->Ini->sc_page . "&nmgp_parms=" . $Md5_Lig . "&SC_lig_apl_orig=form_articulo_mob&KeepThis=true&TB_iframe=true&height=550&width=800&modal=true", "");?>
<?php    echo "</span>";
?> 
<?php  }?>
 </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['ano_modelo']))
    {
        $this->nm_new_label['ano_modelo'] = "Año Fabricación";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $ano_modelo = $this->ano_modelo;
   $sStyleHidden_ano_modelo = '';
   if (isset($this->nmgp_cmp_hidden['ano_modelo']) && $this->nmgp_cmp_hidden['ano_modelo'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['ano_modelo']);
       $sStyleHidden_ano_modelo = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_ano_modelo = 'display: none;';
   $sStyleReadInp_ano_modelo = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['ano_modelo']) && $this->nmgp_cmp_readonly['ano_modelo'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['ano_modelo']);
       $sStyleReadLab_ano_modelo = '';
       $sStyleReadInp_ano_modelo = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['ano_modelo']) && $this->nmgp_cmp_hidden['ano_modelo'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="ano_modelo" value="<?php echo $this->form_encode_input($ano_modelo) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_ano_modelo_line" id="hidden_field_data_ano_modelo" style="<?php echo $sStyleHidden_ano_modelo; ?>vertical-align: top;"> <span class="scFormLabelOddFormat css_ano_modelo_label" style=""><span id="id_label_ano_modelo"><?php echo $this->nm_new_label['ano_modelo']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["ano_modelo"]) &&  $this->nmgp_cmp_readonly["ano_modelo"] == "on") { 

 ?>
<input type="hidden" name="ano_modelo" value="<?php echo $this->form_encode_input($ano_modelo) . "\">" . $ano_modelo . ""; ?>
<?php } else { ?>
<span id="id_read_on_ano_modelo" class="sc-ui-readonly-ano_modelo css_ano_modelo_line" style="<?php echo $sStyleReadLab_ano_modelo; ?>"><?php echo $this->form_format_readonly("ano_modelo", $this->form_encode_input($this->ano_modelo)); ?></span><span id="id_read_off_ano_modelo" class="css_read_off_ano_modelo<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_ano_modelo; ?>">
 <input class="sc-js-input scFormObjectOdd css_ano_modelo_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_ano_modelo" type=text name="ano_modelo" value="<?php echo $this->form_encode_input($ano_modelo) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=10"; } ?> maxlength=4 alt="{datatype: 'text', maxLength: 4, allowedChars: '<?php echo $this->allowedCharsCharset("0123456789") ?>', lettersCase: '', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
 </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 






<?php $sStyleHidden_ano_modelo_dumb = ('' == $sStyleHidden_ano_modelo) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_ano_modelo_dumb" style="<?php echo $sStyleHidden_ano_modelo_dumb; ?>"></TD>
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
       <TD align="" valign="" class="scFormBlockFont">Grupo contable / Impuestos</TD>
       
      </TR>
     </TABLE>
    </TD>




   </tr>
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
   if (!isset($this->nm_new_label['grupo']))
   {
       $this->nm_new_label['grupo'] = "Grupo Contable";
   }
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $grupo = $this->grupo;
   $sStyleHidden_grupo = '';
   if (isset($this->nmgp_cmp_hidden['grupo']) && $this->nmgp_cmp_hidden['grupo'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['grupo']);
       $sStyleHidden_grupo = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_grupo = 'display: none;';
   $sStyleReadInp_grupo = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['grupo']) && $this->nmgp_cmp_readonly['grupo'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['grupo']);
       $sStyleReadLab_grupo = '';
       $sStyleReadInp_grupo = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['grupo']) && $this->nmgp_cmp_hidden['grupo'] == 'off') { $sc_hidden_yes++; ?>
<input type=hidden name="grupo" value="<?php echo $this->form_encode_input($this->grupo) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_grupo_line" id="hidden_field_data_grupo" style="<?php echo $sStyleHidden_grupo; ?>vertical-align: top;"> <span class="scFormLabelOddFormat css_grupo_label" style=""><span id="id_label_grupo"><?php echo $this->nm_new_label['grupo']; ?></span><?php if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_articulo_mob']['php_cmp_required']['grupo']) || $_SESSION['sc_session'][$this->Ini->sc_page]['form_articulo_mob']['php_cmp_required']['grupo'] == "on") { ?> <span class="scFormRequiredOdd">*</span> <?php }?></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["grupo"]) &&  $this->nmgp_cmp_readonly["grupo"] == "on") { 
 
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_articulo_mob']['Lookup_grupo']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_articulo_mob']['Lookup_grupo'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_articulo_mob']['Lookup_grupo']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_articulo_mob']['Lookup_grupo'] = array(); 
}
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_articulo_mob']['Lookup_grupo']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_articulo_mob']['Lookup_grupo'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_articulo_mob']['Lookup_grupo']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_articulo_mob']['Lookup_grupo'] = array(); 
    }

   $old_value_fecha = $this->fecha;
   $old_value_fecha_compra = $this->fecha_compra;
   $old_value_ultimo_costo = $this->ultimo_costo;
   $old_value_cant_tmp = $this->cant_tmp;
   $old_value_referencia_anter = $this->referencia_anter;
   $old_value_inc_valor = $this->inc_valor;
   $old_value_inc_porcentaje = $this->inc_porcentaje;
   $old_value_sobretasa = $this->sobretasa;
   $old_value_garantia = $this->garantia;
   $old_value_peso = $this->peso;
   $old_value_centrocost = $this->centrocost;
   $this->nm_tira_formatacao();
   $this->nm_converte_datas(false);


   $unformatted_value_fecha = $this->fecha;
   $unformatted_value_fecha_compra = $this->fecha_compra;
   $unformatted_value_ultimo_costo = $this->ultimo_costo;
   $unformatted_value_cant_tmp = $this->cant_tmp;
   $unformatted_value_referencia_anter = $this->referencia_anter;
   $unformatted_value_inc_valor = $this->inc_valor;
   $unformatted_value_inc_porcentaje = $this->inc_porcentaje;
   $unformatted_value_sobretasa = $this->sobretasa;
   $unformatted_value_garantia = $this->garantia;
   $unformatted_value_peso = $this->peso;
   $unformatted_value_centrocost = $this->centrocost;

   $kit_inventario_val_str = "";
   if (!empty($this->kit_inventario))
   {
       if (is_array($this->kit_inventario))
       {
           $Tmp_array = $this->kit_inventario;
       }
       else
       {
           $Tmp_array = explode(";", $this->kit_inventario);
       }
       $kit_inventario_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $kit_inventario_val_str)
          {
             $kit_inventario_val_str .= ", ";
          }
          $kit_inventario_val_str .= $Tmp_val_cmp;
       }
   }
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
   $modelo_val_str = "''";
   if (!empty($this->modelo))
   {
       if (is_array($this->modelo))
       {
           $Tmp_array = $this->modelo;
       }
       else
       {
           $Tmp_array = explode(",", $this->modelo);
       }
       $modelo_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $modelo_val_str)
          {
             $modelo_val_str .= ", ";
          }
          $modelo_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $prioritario_val_str = "";
   if (!empty($this->prioritario))
   {
       if (is_array($this->prioritario))
       {
           $Tmp_array = $this->prioritario;
       }
       else
       {
           $Tmp_array = explode(";", $this->prioritario);
       }
       $prioritario_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $prioritario_val_str)
          {
             $prioritario_val_str .= ", ";
          }
          $prioritario_val_str .= $Tmp_val_cmp;
       }
   }
   $es_equivalente_val_str = "";
   if (!empty($this->es_equivalente))
   {
       if (is_array($this->es_equivalente))
       {
           $Tmp_array = $this->es_equivalente;
       }
       else
       {
           $Tmp_array = explode(";", $this->es_equivalente);
       }
       $es_equivalente_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $es_equivalente_val_str)
          {
             $es_equivalente_val_str .= ", ";
          }
          $es_equivalente_val_str .= $Tmp_val_cmp;
       }
   }
   $color_val_str = "''";
   if (!empty($this->color))
   {
       if (is_array($this->color))
       {
           $Tmp_array = $this->color;
       }
       else
       {
           $Tmp_array = explode(";", $this->color);
       }
       $color_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $color_val_str)
          {
             $color_val_str .= ", ";
          }
          $color_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $aplica_conv_val_str = "";
   if (!empty($this->aplica_conv))
   {
       if (is_array($this->aplica_conv))
       {
           $Tmp_array = $this->aplica_conv;
       }
       else
       {
           $Tmp_array = explode(";", $this->aplica_conv);
       }
       $aplica_conv_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $aplica_conv_val_str)
          {
             $aplica_conv_val_str .= ", ";
          }
          $aplica_conv_val_str .= $Tmp_val_cmp;
       }
   }
   $art_descontinuado_val_str = "";
   if (!empty($this->art_descontinuado))
   {
       if (is_array($this->art_descontinuado))
       {
           $Tmp_array = $this->art_descontinuado;
       }
       else
       {
           $Tmp_array = explode(";", $this->art_descontinuado);
       }
       $art_descontinuado_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $art_descontinuado_val_str)
          {
             $art_descontinuado_val_str .= ", ";
          }
          $art_descontinuado_val_str .= $Tmp_val_cmp;
       }
   }
   $caracteristica_cotizacion_val_str = "";
   if (!empty($this->caracteristica_cotizacion))
   {
       if (is_array($this->caracteristica_cotizacion))
       {
           $Tmp_array = $this->caracteristica_cotizacion;
       }
       else
       {
           $Tmp_array = explode(";", $this->caracteristica_cotizacion);
       }
       $caracteristica_cotizacion_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $caracteristica_cotizacion_val_str)
          {
             $caracteristica_cotizacion_val_str .= ", ";
          }
          $caracteristica_cotizacion_val_str .= $Tmp_val_cmp;
       }
   }
   $nm_comando = "SELECT idgrupo, concat(nombre,' - ','Cod ',idgrupo)  FROM grupo where 1 " . $_SESSION['consulgr'] . " ORDER BY nombre";

   $this->fecha = $old_value_fecha;
   $this->fecha_compra = $old_value_fecha_compra;
   $this->ultimo_costo = $old_value_ultimo_costo;
   $this->cant_tmp = $old_value_cant_tmp;
   $this->referencia_anter = $old_value_referencia_anter;
   $this->inc_valor = $old_value_inc_valor;
   $this->inc_porcentaje = $old_value_inc_porcentaje;
   $this->sobretasa = $old_value_sobretasa;
   $this->garantia = $old_value_garantia;
   $this->peso = $old_value_peso;
   $this->centrocost = $old_value_centrocost;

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
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_articulo_mob']['Lookup_grupo'][] = $rs->fields[0];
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
   $grupo_look = ""; 
   $todox = str_replace("?#?@?#?", "?#?@ ?#?", trim($nmgp_def_dados)) ; 
   $todo  = explode("?@?", $todox) ; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->grupo_1))
          {
              foreach ($this->grupo_1 as $tmp_grupo)
              {
                  if (trim($tmp_grupo) === trim($cadaselect[1])) { $grupo_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->grupo) === trim($cadaselect[1])) { $grupo_look .= $cadaselect[0]; } 
          $x++; 
   }

?>
<input type="hidden" name="grupo" value="<?php echo $this->form_encode_input($grupo) . "\">" . $grupo_look . ""; ?>
<?php } else { ?>
<?php
   $todo = $this->Form_lookup_grupo();
   $x = 0 ; 
   $grupo_look = ""; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->grupo_1))
          {
              foreach ($this->grupo_1 as $tmp_grupo)
              {
                  if (trim($tmp_grupo) === trim($cadaselect[1])) { $grupo_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->grupo) === trim($cadaselect[1])) { $grupo_look .= $cadaselect[0]; } 
          $x++; 
   }
          if (empty($grupo_look))
          {
              $grupo_look = $this->grupo;
          }
   $x = 0; 
   echo "<span id=\"id_read_on_grupo\" class=\"css_grupo_line\" style=\"" .  $sStyleReadLab_grupo . "\">" . $this->form_format_readonly("grupo", $this->form_encode_input($grupo_look)) . "</span><span id=\"id_read_off_grupo\" class=\"css_read_off_grupo" . $this->classes_100perc_fields['span_input'] . "\" style=\"white-space: nowrap; " . $sStyleReadInp_grupo . "\">";
   echo " <span id=\"idAjaxSelect_grupo\" class=\"" . $this->classes_100perc_fields['span_select'] . "\"><select class=\"sc-js-input scFormObjectOdd css_grupo_obj" . $this->classes_100perc_fields['input'] . "\" style=\"\" id=\"id_sc_field_grupo\" name=\"grupo\" size=\"1\" alt=\"{type: 'select', enterTab: false}\">" ; 
   echo "\r" ; 
   $_SESSION['sc_session'][$this->Ini->sc_page]['form_articulo_mob']['Lookup_grupo'][] = ''; 
   echo "  <option value=\"\">" . str_replace("<", "&lt;"," ") . "</option>" ; 
   while (!empty($todo[$x]) && !$nm_nao_carga) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          echo "  <option value=\"$cadaselect[1]\"" ; 
          if (trim($this->grupo) === trim($cadaselect[1])) 
          {
              echo " selected" ; 
          }
          if (strtoupper($cadaselect[2]) == "S") 
          {
              if (empty($this->grupo)) 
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
 </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['inc_valor']))
    {
        $this->nm_new_label['inc_valor'] = "Valor INC ( $ )";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $inc_valor = $this->inc_valor;
   $sStyleHidden_inc_valor = '';
   if (isset($this->nmgp_cmp_hidden['inc_valor']) && $this->nmgp_cmp_hidden['inc_valor'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['inc_valor']);
       $sStyleHidden_inc_valor = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_inc_valor = 'display: none;';
   $sStyleReadInp_inc_valor = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['inc_valor']) && $this->nmgp_cmp_readonly['inc_valor'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['inc_valor']);
       $sStyleReadLab_inc_valor = '';
       $sStyleReadInp_inc_valor = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['inc_valor']) && $this->nmgp_cmp_hidden['inc_valor'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="inc_valor" value="<?php echo $this->form_encode_input($inc_valor) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_inc_valor_line" id="hidden_field_data_inc_valor" style="<?php echo $sStyleHidden_inc_valor; ?>vertical-align: top;"> <span class="scFormLabelOddFormat css_inc_valor_label" style=""><span id="id_label_inc_valor"><?php echo $this->nm_new_label['inc_valor']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["inc_valor"]) &&  $this->nmgp_cmp_readonly["inc_valor"] == "on") { 

 ?>
<input type="hidden" name="inc_valor" value="<?php echo $this->form_encode_input($inc_valor) . "\">" . $inc_valor . ""; ?>
<?php } else { ?>
<span id="id_read_on_inc_valor" class="sc-ui-readonly-inc_valor css_inc_valor_line" style="<?php echo $sStyleReadLab_inc_valor; ?>"><?php echo $this->form_format_readonly("inc_valor", $this->form_encode_input($this->inc_valor)); ?></span><span id="id_read_off_inc_valor" class="css_read_off_inc_valor<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_inc_valor; ?>">
 <input class="sc-js-input scFormObjectOdd css_inc_valor_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_inc_valor" type=text name="inc_valor" value="<?php echo $this->form_encode_input($inc_valor) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=20"; } ?> alt="{datatype: 'decimal', maxLength: 20, precision: 2, decimalSep: '<?php echo str_replace("'", "\'", $this->field_config['inc_valor']['symbol_dec']); ?>', thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['inc_valor']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['inc_valor']['symbol_fmt']; ?>, manualDecimals: true, allowNegative: false, onlyNegative: false, negativePos: <?php echo (4 == $this->field_config['inc_valor']['format_neg'] ? "'suffix'" : "'prefix'") ?>, alignment: 'left', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
 </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['inc_porcentaje']))
    {
        $this->nm_new_label['inc_porcentaje'] = "INC (%)";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $inc_porcentaje = $this->inc_porcentaje;
   $sStyleHidden_inc_porcentaje = '';
   if (isset($this->nmgp_cmp_hidden['inc_porcentaje']) && $this->nmgp_cmp_hidden['inc_porcentaje'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['inc_porcentaje']);
       $sStyleHidden_inc_porcentaje = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_inc_porcentaje = 'display: none;';
   $sStyleReadInp_inc_porcentaje = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['inc_porcentaje']) && $this->nmgp_cmp_readonly['inc_porcentaje'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['inc_porcentaje']);
       $sStyleReadLab_inc_porcentaje = '';
       $sStyleReadInp_inc_porcentaje = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['inc_porcentaje']) && $this->nmgp_cmp_hidden['inc_porcentaje'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="inc_porcentaje" value="<?php echo $this->form_encode_input($inc_porcentaje) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_inc_porcentaje_line" id="hidden_field_data_inc_porcentaje" style="<?php echo $sStyleHidden_inc_porcentaje; ?>vertical-align: top;"> <span class="scFormLabelOddFormat css_inc_porcentaje_label" style=""><span id="id_label_inc_porcentaje"><?php echo $this->nm_new_label['inc_porcentaje']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["inc_porcentaje"]) &&  $this->nmgp_cmp_readonly["inc_porcentaje"] == "on") { 

 ?>
<input type="hidden" name="inc_porcentaje" value="<?php echo $this->form_encode_input($inc_porcentaje) . "\">" . $inc_porcentaje . ""; ?>
<?php } else { ?>
<span id="id_read_on_inc_porcentaje" class="sc-ui-readonly-inc_porcentaje css_inc_porcentaje_line" style="<?php echo $sStyleReadLab_inc_porcentaje; ?>"><?php echo $this->form_format_readonly("inc_porcentaje", $this->form_encode_input($this->inc_porcentaje)); ?></span><span id="id_read_off_inc_porcentaje" class="css_read_off_inc_porcentaje<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_inc_porcentaje; ?>">
 <input class="sc-js-input scFormObjectOdd css_inc_porcentaje_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_inc_porcentaje" type=text name="inc_porcentaje" value="<?php echo $this->form_encode_input($inc_porcentaje) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=10"; } ?> alt="{datatype: 'decimal', maxLength: 10, precision: 2, decimalSep: '<?php echo str_replace("'", "\'", $this->field_config['inc_porcentaje']['symbol_dec']); ?>', thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['inc_porcentaje']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['inc_porcentaje']['symbol_fmt']; ?>, manualDecimals: true, allowNegative: false, onlyNegative: false, negativePos: <?php echo (4 == $this->field_config['inc_porcentaje']['format_neg'] ? "'suffix'" : "'prefix'") ?>, alignment: 'left', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
 </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['sobretasa']))
    {
        $this->nm_new_label['sobretasa'] = "Vr. Otros imp.";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $sobretasa = $this->sobretasa;
   $sStyleHidden_sobretasa = '';
   if (isset($this->nmgp_cmp_hidden['sobretasa']) && $this->nmgp_cmp_hidden['sobretasa'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['sobretasa']);
       $sStyleHidden_sobretasa = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_sobretasa = 'display: none;';
   $sStyleReadInp_sobretasa = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['sobretasa']) && $this->nmgp_cmp_readonly['sobretasa'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['sobretasa']);
       $sStyleReadLab_sobretasa = '';
       $sStyleReadInp_sobretasa = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['sobretasa']) && $this->nmgp_cmp_hidden['sobretasa'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="sobretasa" value="<?php echo $this->form_encode_input($sobretasa) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_sobretasa_line" id="hidden_field_data_sobretasa" style="<?php echo $sStyleHidden_sobretasa; ?>vertical-align: top;"> <span class="scFormLabelOddFormat css_sobretasa_label" style=""><span id="id_label_sobretasa"><?php echo $this->nm_new_label['sobretasa']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["sobretasa"]) &&  $this->nmgp_cmp_readonly["sobretasa"] == "on") { 

 ?>
<input type="hidden" name="sobretasa" value="<?php echo $this->form_encode_input($sobretasa) . "\">" . $sobretasa . ""; ?>
<?php } else { ?>
<span id="id_read_on_sobretasa" class="sc-ui-readonly-sobretasa css_sobretasa_line" style="<?php echo $sStyleReadLab_sobretasa; ?>"><?php echo $this->form_format_readonly("sobretasa", $this->form_encode_input($this->sobretasa)); ?></span><span id="id_read_off_sobretasa" class="css_read_off_sobretasa<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_sobretasa; ?>">
 <input class="sc-js-input scFormObjectOdd css_sobretasa_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_sobretasa" type=text name="sobretasa" value="<?php echo $this->form_encode_input($sobretasa) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=20"; } ?> alt="{datatype: 'decimal', maxLength: 20, precision: 2, decimalSep: '<?php echo str_replace("'", "\'", $this->field_config['sobretasa']['symbol_dec']); ?>', thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['sobretasa']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['sobretasa']['symbol_fmt']; ?>, manualDecimals: true, allowNegative: false, onlyNegative: false, negativePos: <?php echo (4 == $this->field_config['sobretasa']['format_neg'] ? "'suffix'" : "'prefix'") ?>, alignment: 'left', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
 </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 






<?php $sStyleHidden_sobretasa_dumb = ('' == $sStyleHidden_sobretasa) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_sobretasa_dumb" style="<?php echo $sStyleHidden_sobretasa_dumb; ?>"></TD>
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
       <TD align="" valign="" class="scFormBlockFont">Atributos del artículo</TD>
       
      </TR>
     </TABLE>
    </TD>




   </tr>
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
   if (!isset($this->nm_new_label['color']))
   {
       $this->nm_new_label['color'] = "¿Maneja inventario de atributos?";
   }
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $color = $this->color;
   $sStyleHidden_color = '';
   if (isset($this->nmgp_cmp_hidden['color']) && $this->nmgp_cmp_hidden['color'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['color']);
       $sStyleHidden_color = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_color = 'display: none;';
   $sStyleReadInp_color = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['color']) && $this->nmgp_cmp_readonly['color'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['color']);
       $sStyleReadLab_color = '';
       $sStyleReadInp_color = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['color']) && $this->nmgp_cmp_hidden['color'] == 'off') { $sc_hidden_yes++; ?>
<input type=hidden name="color" value="<?php echo $this->form_encode_input($this->color) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>
<?php 
  if ($this->nmgp_opcao != "recarga") 
  {
      $this->color_1 = explode(";", trim($this->color));
  } 
  else
  {
      if (empty($this->color))
      {
          $this->color_1= array(); 
      } 
      else
      {
          $this->color_1= $this->color; 
          $this->color= ""; 
          foreach ($this->color_1 as $cada_color)
          {
             if (!empty($color))
             {
                 $this->color.= ";"; 
             } 
             $this->color.= $cada_color; 
          } 
      } 
  } 
?> 

    <TD class="scFormDataOdd css_color_line" id="hidden_field_data_color" style="<?php echo $sStyleHidden_color; ?>vertical-align: top;"> <span class="scFormLabelOddFormat css_color_label" style=""><span id="id_label_color"><?php echo $this->nm_new_label['color']; ?></span><span class="scFormPopupBubble" style="display: inline-block"><span class="scFormPopupTrigger"><?php echo nmButtonOutput($this->arr_buttons, "bfieldhelp", "return false;", "return false;", "", "", "", "", "", "", "", $this->Ini->path_botoes, "", "", "", "", "");?>
</span><table class="scFormPopup"><tbody><?php
if (isset($_SESSION['scriptcase']['reg_conf']['html_dir']) && $_SESSION['scriptcase']['reg_conf']['html_dir'] == " DIR='RTL'") {
?>
<tr><td class="scFormPopupTopRight scFormPopupCorner"></td><td class="scFormPopupTop"></td><td class="scFormPopupTopLeft scFormPopupCorner"></td></tr><tr><td class="scFormPopupRight"></td><td class="scFormPopupContent">Permite manejar inventario individual de cada atributo. Ej: Color, Talla, etc...</td><td class="scFormPopupLeft"></td></tr><tr><td class="scFormPopupBottomRight scFormPopupCorner"></td><td class="scFormPopupBottom"><img src="<?php echo $this->Ini->path_icones . '/' . $this->Ini->Bubble_tail; ?>" /></td><td class="scFormPopupBottomLeft scFormPopupCorner"></td></tr><?php
} else {
?>
<tr><td class="scFormPopupTopLeft scFormPopupCorner"></td><td class="scFormPopupTop"></td><td class="scFormPopupTopRight scFormPopupCorner"></td></tr><tr><td class="scFormPopupLeft"></td><td class="scFormPopupContent">Permite manejar inventario individual de cada atributo. Ej: Color, Talla, etc...</td><td class="scFormPopupRight"></td></tr><tr><td class="scFormPopupBottomLeft scFormPopupCorner"></td><td class="scFormPopupBottom"><img src="<?php echo $this->Ini->path_icones . '/' . $this->Ini->Bubble_tail; ?>" /></td><td class="scFormPopupBottomRight scFormPopupCorner"></td></tr><?php
}
?>
</tbody></table></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["color"]) &&  $this->nmgp_cmp_readonly["color"] == "on") { 

$color_look = "";
 if (in_array("C", $this->color_1))  { $color_look .= "Si<br />";} 
?>
<input type="hidden" name="color" value="<?php echo $this->form_encode_input($color) . "\">" . $color_look . ""; ?>
<?php } else { ?>

<?php

$color_look = "";
 if (in_array("C", $this->color_1))  { $color_look .= "Si<br />";} 
?>
<span id="id_read_on_color" class="css_color_line" style="<?php echo $sStyleReadLab_color; ?>"><?php echo $this->form_format_readonly("color", $this->form_encode_input($color_look)); ?></span><span id="id_read_off_color" class="css_read_off_color css_color_line" style="<?php echo $sStyleReadInp_color; ?>"><?php echo "<div id=\"idAjaxCheckbox_color\" style=\"display: inline-block\" class=\"css_color_line\">\r\n"; ?><TABLE cellspacing=0 cellpadding=0 border=0><TR>
  <TD class="scFormDataFontOdd css_color_line"><?php $tempOptionId = "id-opt-color" . $sc_seq_vert . "-1"; ?>
 <div class="sc switch">
 <input type=checkbox id="<?php echo $tempOptionId ?>" class="sc-ui-checkbox-color sc-ui-checkbox-color" name="color[]" value="C"
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_articulo_mob']['Lookup_color'][] = 'C'; ?>
<?php  if (in_array("C", $this->color_1))  { echo " checked" ;} ?> onClick="" ><span></span>
<label for="<?php echo $tempOptionId ?>">Si</label> </div>
</TD>
</TR></TABLE>
<?php echo "</div>\r\n"; ?></span><?php  }?>
 </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
   if (!isset($this->nm_new_label['tipo_atributo']))
   {
       $this->nm_new_label['tipo_atributo'] = "Tipo Atributo";
   }
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $tipo_atributo = $this->tipo_atributo;
   $sStyleHidden_tipo_atributo = '';
   if (isset($this->nmgp_cmp_hidden['tipo_atributo']) && $this->nmgp_cmp_hidden['tipo_atributo'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['tipo_atributo']);
       $sStyleHidden_tipo_atributo = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_tipo_atributo = 'display: none;';
   $sStyleReadInp_tipo_atributo = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['tipo_atributo']) && $this->nmgp_cmp_readonly['tipo_atributo'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['tipo_atributo']);
       $sStyleReadLab_tipo_atributo = '';
       $sStyleReadInp_tipo_atributo = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['tipo_atributo']) && $this->nmgp_cmp_hidden['tipo_atributo'] == 'off') { $sc_hidden_yes++; ?>
<input type=hidden name="tipo_atributo" value="<?php echo $this->form_encode_input($this->tipo_atributo) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_tipo_atributo_line" id="hidden_field_data_tipo_atributo" style="<?php echo $sStyleHidden_tipo_atributo; ?>vertical-align: top;"> <span class="scFormLabelOddFormat css_tipo_atributo_label" style=""><span id="id_label_tipo_atributo"><?php echo $this->nm_new_label['tipo_atributo']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["tipo_atributo"]) &&  $this->nmgp_cmp_readonly["tipo_atributo"] == "on") { 

$tipo_atributo_look = "";
 if ($this->tipo_atributo == "0") { $tipo_atributo_look .= "GENERAL" ;} 
 if ($this->tipo_atributo == "1") { $tipo_atributo_look .= "VEHICULOS" ;} 
 if ($this->tipo_atributo == "2") { $tipo_atributo_look .= "MEDICAMENTOS" ;} 
 if (empty($tipo_atributo_look)) { $tipo_atributo_look = $this->tipo_atributo; }
?>
<input type="hidden" name="tipo_atributo" value="<?php echo $this->form_encode_input($tipo_atributo) . "\">" . $tipo_atributo_look . ""; ?>
<?php } else { ?>
<?php

$tipo_atributo_look = "";
 if ($this->tipo_atributo == "0") { $tipo_atributo_look .= "GENERAL" ;} 
 if ($this->tipo_atributo == "1") { $tipo_atributo_look .= "VEHICULOS" ;} 
 if ($this->tipo_atributo == "2") { $tipo_atributo_look .= "MEDICAMENTOS" ;} 
 if (empty($tipo_atributo_look)) { $tipo_atributo_look = $this->tipo_atributo; }
?>
<span id="id_read_on_tipo_atributo" class="css_tipo_atributo_line"  style="<?php echo $sStyleReadLab_tipo_atributo; ?>"><?php echo $this->form_format_readonly("tipo_atributo", $this->form_encode_input($tipo_atributo_look)); ?></span><span id="id_read_off_tipo_atributo" class="css_read_off_tipo_atributo<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap; <?php echo $sStyleReadInp_tipo_atributo; ?>">
 <span id="idAjaxSelect_tipo_atributo" class="<?php echo $this->classes_100perc_fields['span_select'] ?>"><select class="sc-js-input scFormObjectOdd css_tipo_atributo_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_tipo_atributo" name="tipo_atributo" size="1" alt="{type: 'select', enterTab: false}">
 <option  value="0" <?php  if ($this->tipo_atributo == "0") { echo " selected" ;} ?>>GENERAL</option>
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_articulo_mob']['Lookup_tipo_atributo'][] = '0'; ?>
 <option  value="1" <?php  if ($this->tipo_atributo == "1") { echo " selected" ;} ?>>VEHICULOS</option>
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_articulo_mob']['Lookup_tipo_atributo'][] = '1'; ?>
 <option  value="2" <?php  if ($this->tipo_atributo == "2") { echo " selected" ;} ?>>MEDICAMENTOS</option>
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_articulo_mob']['Lookup_tipo_atributo'][] = '2'; ?>
 </select></span>
</span><?php  }?>
 </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['garantia']))
    {
        $this->nm_new_label['garantia'] = "Garantía (Meses)";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $garantia = $this->garantia;
   $sStyleHidden_garantia = '';
   if (isset($this->nmgp_cmp_hidden['garantia']) && $this->nmgp_cmp_hidden['garantia'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['garantia']);
       $sStyleHidden_garantia = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_garantia = 'display: none;';
   $sStyleReadInp_garantia = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['garantia']) && $this->nmgp_cmp_readonly['garantia'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['garantia']);
       $sStyleReadLab_garantia = '';
       $sStyleReadInp_garantia = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['garantia']) && $this->nmgp_cmp_hidden['garantia'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="garantia" value="<?php echo $this->form_encode_input($garantia) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_garantia_line" id="hidden_field_data_garantia" style="<?php echo $sStyleHidden_garantia; ?>vertical-align: top;"> <span class="scFormLabelOddFormat css_garantia_label" style=""><span id="id_label_garantia"><?php echo $this->nm_new_label['garantia']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["garantia"]) &&  $this->nmgp_cmp_readonly["garantia"] == "on") { 

 ?>
<input type="hidden" name="garantia" value="<?php echo $this->form_encode_input($garantia) . "\">" . $garantia . ""; ?>
<?php } else { ?>
<span id="id_read_on_garantia" class="sc-ui-readonly-garantia css_garantia_line" style="<?php echo $sStyleReadLab_garantia; ?>"><?php echo $this->form_format_readonly("garantia", $this->form_encode_input($this->garantia)); ?></span><span id="id_read_off_garantia" class="css_read_off_garantia<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_garantia; ?>">
 <input class="sc-js-input scFormObjectOdd scFormObjectOddSpin scSpin_garantia_obj css_garantia_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_garantia" type=text name="garantia" value="<?php echo $this->form_encode_input($garantia) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=11"; } ?> alt="{datatype: 'integer', maxLength: 11, thousandsSep: '', thousandsFormat: <?php echo $this->field_config['garantia']['symbol_fmt']; ?>, allowNegative: false, onlyNegative: false, negativePos: <?php echo (4 == $this->field_config['garantia']['format_neg'] ? "'suffix'" : "'prefix'") ?>, alignment: 'left', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
 </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['peso']))
    {
        $this->nm_new_label['peso'] = "Peso (Kgs)";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $peso = $this->peso;
   $sStyleHidden_peso = '';
   if (isset($this->nmgp_cmp_hidden['peso']) && $this->nmgp_cmp_hidden['peso'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['peso']);
       $sStyleHidden_peso = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_peso = 'display: none;';
   $sStyleReadInp_peso = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['peso']) && $this->nmgp_cmp_readonly['peso'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['peso']);
       $sStyleReadLab_peso = '';
       $sStyleReadInp_peso = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['peso']) && $this->nmgp_cmp_hidden['peso'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="peso" value="<?php echo $this->form_encode_input($peso) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_peso_line" id="hidden_field_data_peso" style="<?php echo $sStyleHidden_peso; ?>vertical-align: top;"> <span class="scFormLabelOddFormat css_peso_label" style=""><span id="id_label_peso"><?php echo $this->nm_new_label['peso']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["peso"]) &&  $this->nmgp_cmp_readonly["peso"] == "on") { 

 ?>
<input type="hidden" name="peso" value="<?php echo $this->form_encode_input($peso) . "\">" . $peso . ""; ?>
<?php } else { ?>
<span id="id_read_on_peso" class="sc-ui-readonly-peso css_peso_line" style="<?php echo $sStyleReadLab_peso; ?>"><?php echo $this->form_format_readonly("peso", $this->form_encode_input($this->peso)); ?></span><span id="id_read_off_peso" class="css_read_off_peso<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_peso; ?>">
 <input class="sc-js-input scFormObjectOdd css_peso_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_peso" type=text name="peso" value="<?php echo $this->form_encode_input($peso) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=11"; } ?> alt="{datatype: 'decimal', maxLength: 12, precision: 3, decimalSep: '<?php echo str_replace("'", "\'", $this->field_config['peso']['symbol_dec']); ?>', thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['peso']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['peso']['symbol_fmt']; ?>, manualDecimals: true, allowNegative: false, onlyNegative: false, negativePos: <?php echo (4 == $this->field_config['peso']['format_neg'] ? "'suffix'" : "'prefix'") ?>, alignment: 'left', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
 </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['talla']))
    {
        $this->nm_new_label['talla'] = "Talla";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $talla = $this->talla;
   $sStyleHidden_talla = '';
   if (isset($this->nmgp_cmp_hidden['talla']) && $this->nmgp_cmp_hidden['talla'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['talla']);
       $sStyleHidden_talla = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_talla = 'display: none;';
   $sStyleReadInp_talla = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['talla']) && $this->nmgp_cmp_readonly['talla'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['talla']);
       $sStyleReadLab_talla = '';
       $sStyleReadInp_talla = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['talla']) && $this->nmgp_cmp_hidden['talla'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="talla" value="<?php echo $this->form_encode_input($talla) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_talla_line" id="hidden_field_data_talla" style="<?php echo $sStyleHidden_talla; ?>vertical-align: top;"> <span class="scFormLabelOddFormat css_talla_label" style=""><span id="id_label_talla"><?php echo $this->nm_new_label['talla']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["talla"]) &&  $this->nmgp_cmp_readonly["talla"] == "on") { 

 ?>
<input type="hidden" name="talla" value="<?php echo $this->form_encode_input($talla) . "\">" . $talla . ""; ?>
<?php } else { ?>
<span id="id_read_on_talla" class="sc-ui-readonly-talla css_talla_line" style="<?php echo $sStyleReadLab_talla; ?>"><?php echo $this->form_format_readonly("talla", $this->form_encode_input($this->talla)); ?></span><span id="id_read_off_talla" class="css_read_off_talla<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_talla; ?>">
 <input class="sc-js-input scFormObjectOdd css_talla_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_talla" type=text name="talla" value="<?php echo $this->form_encode_input($talla) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=11"; } ?> maxlength=20 alt="{datatype: 'text', maxLength: 20, allowedChars: '<?php echo $this->allowedCharsCharset("") ?>', lettersCase: '', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
 </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 






<?php $sStyleHidden_talla_dumb = ('' == $sStyleHidden_talla) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_talla_dumb" style="<?php echo $sStyleHidden_talla_dumb; ?>"></TD>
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
       <TD align="" valign="" class="scFormBlockFont">Datos adicionales</TD>
       
      </TR>
     </TABLE>
    </TD>




   </tr>
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['cacteristicas']))
    {
        $this->nm_new_label['cacteristicas'] = "Caracteristicas";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $cacteristicas = $this->cacteristicas;
   $sStyleHidden_cacteristicas = '';
   if (isset($this->nmgp_cmp_hidden['cacteristicas']) && $this->nmgp_cmp_hidden['cacteristicas'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['cacteristicas']);
       $sStyleHidden_cacteristicas = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_cacteristicas = 'display: none;';
   $sStyleReadInp_cacteristicas = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['cacteristicas']) && $this->nmgp_cmp_readonly['cacteristicas'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['cacteristicas']);
       $sStyleReadLab_cacteristicas = '';
       $sStyleReadInp_cacteristicas = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['cacteristicas']) && $this->nmgp_cmp_hidden['cacteristicas'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="cacteristicas" value="<?php echo $this->form_encode_input($cacteristicas) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_cacteristicas_line" id="hidden_field_data_cacteristicas" style="<?php echo $sStyleHidden_cacteristicas; ?>vertical-align: top;"> <span class="scFormLabelOddFormat css_cacteristicas_label" style=""><span id="id_label_cacteristicas"><?php echo $this->nm_new_label['cacteristicas']; ?></span></span><br>
<?php
$cacteristicas_val = str_replace('<br />', '__SC_BREAK_LINE__', nl2br($cacteristicas));

?>

<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["cacteristicas"]) &&  $this->nmgp_cmp_readonly["cacteristicas"] == "on") { 

 ?>
<input type="hidden" name="cacteristicas" value="<?php echo $this->form_encode_input($cacteristicas) . "\">" . $cacteristicas_val . ""; ?>
<?php } else { ?>
<span id="id_read_on_cacteristicas" class="sc-ui-readonly-cacteristicas css_cacteristicas_line" style="<?php echo $sStyleReadLab_cacteristicas; ?>"><?php echo $this->form_format_readonly("cacteristicas", $this->form_encode_input($cacteristicas_val)); ?></span><span id="id_read_off_cacteristicas" class="css_read_off_cacteristicas<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_cacteristicas; ?>">
 <textarea class="sc-js-input scFormObjectOdd css_cacteristicas_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="white-space: pre-wrap;" name="cacteristicas" id="id_sc_field_cacteristicas" rows="1" cols="70"
 alt="{datatype: 'text', maxLength: 32767, allowedChars: '<?php echo $this->allowedCharsCharset("") ?>', lettersCase: '', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" >
<?php echo $cacteristicas; ?>
</textarea>
</span><?php } ?>
 </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
   if (!isset($this->nm_new_label['caracteristica_cotizacion']))
   {
       $this->nm_new_label['caracteristica_cotizacion'] = "¿Mostrar característica Cotización?";
   }
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $caracteristica_cotizacion = $this->caracteristica_cotizacion;
   $sStyleHidden_caracteristica_cotizacion = '';
   if (isset($this->nmgp_cmp_hidden['caracteristica_cotizacion']) && $this->nmgp_cmp_hidden['caracteristica_cotizacion'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['caracteristica_cotizacion']);
       $sStyleHidden_caracteristica_cotizacion = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_caracteristica_cotizacion = 'display: none;';
   $sStyleReadInp_caracteristica_cotizacion = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['caracteristica_cotizacion']) && $this->nmgp_cmp_readonly['caracteristica_cotizacion'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['caracteristica_cotizacion']);
       $sStyleReadLab_caracteristica_cotizacion = '';
       $sStyleReadInp_caracteristica_cotizacion = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['caracteristica_cotizacion']) && $this->nmgp_cmp_hidden['caracteristica_cotizacion'] == 'off') { $sc_hidden_yes++; ?>
<input type=hidden name="caracteristica_cotizacion" value="<?php echo $this->form_encode_input($this->caracteristica_cotizacion) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>
<?php 
  if ($this->nmgp_opcao != "recarga") 
  {
      $this->caracteristica_cotizacion_1 = explode(";", trim($this->caracteristica_cotizacion));
  } 
  else
  {
      if (empty($this->caracteristica_cotizacion))
      {
          $this->caracteristica_cotizacion_1= array(); 
      } 
      else
      {
          $this->caracteristica_cotizacion_1= $this->caracteristica_cotizacion; 
          $this->caracteristica_cotizacion= ""; 
          foreach ($this->caracteristica_cotizacion_1 as $cada_caracteristica_cotizacion)
          {
             if (!empty($caracteristica_cotizacion))
             {
                 $this->caracteristica_cotizacion.= ";"; 
             } 
             $this->caracteristica_cotizacion.= $cada_caracteristica_cotizacion; 
          } 
      } 
  } 
?> 

    <TD class="scFormDataOdd css_caracteristica_cotizacion_line" id="hidden_field_data_caracteristica_cotizacion" style="<?php echo $sStyleHidden_caracteristica_cotizacion; ?>vertical-align: top;"> <span class="scFormLabelOddFormat css_caracteristica_cotizacion_label" style=""><span id="id_label_caracteristica_cotizacion"><?php echo $this->nm_new_label['caracteristica_cotizacion']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["caracteristica_cotizacion"]) &&  $this->nmgp_cmp_readonly["caracteristica_cotizacion"] == "on") { 

$caracteristica_cotizacion_look = "";
 if (in_array("1", $this->caracteristica_cotizacion_1))  { $caracteristica_cotizacion_look .= "SI<br />";} 
?>
<input type="hidden" name="caracteristica_cotizacion" value="<?php echo $this->form_encode_input($caracteristica_cotizacion) . "\">" . $caracteristica_cotizacion_look . ""; ?>
<?php } else { ?>

<?php

$caracteristica_cotizacion_look = "";
 if (in_array("1", $this->caracteristica_cotizacion_1))  { $caracteristica_cotizacion_look .= "SI<br />";} 
?>
<span id="id_read_on_caracteristica_cotizacion" class="css_caracteristica_cotizacion_line" style="<?php echo $sStyleReadLab_caracteristica_cotizacion; ?>"><?php echo $this->form_format_readonly("caracteristica_cotizacion", $this->form_encode_input($caracteristica_cotizacion_look)); ?></span><span id="id_read_off_caracteristica_cotizacion" class="css_read_off_caracteristica_cotizacion css_caracteristica_cotizacion_line" style="<?php echo $sStyleReadInp_caracteristica_cotizacion; ?>"><?php echo "<div id=\"idAjaxCheckbox_caracteristica_cotizacion\" style=\"display: inline-block\" class=\"css_caracteristica_cotizacion_line\">\r\n"; ?><TABLE cellspacing=0 cellpadding=0 border=0><TR>
  <TD class="scFormDataFontOdd css_caracteristica_cotizacion_line"><?php $tempOptionId = "id-opt-caracteristica_cotizacion" . $sc_seq_vert . "-1"; ?>
 <div class="sc switch">
 <input type=checkbox id="<?php echo $tempOptionId ?>" class="sc-ui-checkbox-caracteristica_cotizacion sc-ui-checkbox-caracteristica_cotizacion" name="caracteristica_cotizacion[]" value="1"
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_articulo_mob']['Lookup_caracteristica_cotizacion'][] = '1'; ?>
<?php  if (in_array("1", $this->caracteristica_cotizacion_1))  { echo " checked" ;} ?> onClick="" ><span></span>
<label for="<?php echo $tempOptionId ?>">SI</label> </div>
</TD>
</TR></TABLE>
<?php echo "</div>\r\n"; ?></span><?php  }?>
 </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['pagina']))
    {
        $this->nm_new_label['pagina'] = "Dirección web";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $pagina = $this->pagina;
   $sStyleHidden_pagina = '';
   if (isset($this->nmgp_cmp_hidden['pagina']) && $this->nmgp_cmp_hidden['pagina'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['pagina']);
       $sStyleHidden_pagina = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_pagina = 'display: none;';
   $sStyleReadInp_pagina = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['pagina']) && $this->nmgp_cmp_readonly['pagina'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['pagina']);
       $sStyleReadLab_pagina = '';
       $sStyleReadInp_pagina = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['pagina']) && $this->nmgp_cmp_hidden['pagina'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="pagina" value="<?php echo $this->form_encode_input($pagina) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_pagina_line" id="hidden_field_data_pagina" style="<?php echo $sStyleHidden_pagina; ?>vertical-align: top;"> <span class="scFormLabelOddFormat css_pagina_label" style=""><span id="id_label_pagina"><?php echo $this->nm_new_label['pagina']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["pagina"]) &&  $this->nmgp_cmp_readonly["pagina"] == "on") { 

 ?>
<input type="hidden" name="pagina" value="<?php echo $this->form_encode_input($pagina) . "\">" . $pagina . ""; ?>
<?php } else { ?>
<span id="id_read_on_pagina" class="sc-ui-readonly-pagina css_pagina_line" style="<?php echo $sStyleReadLab_pagina; ?>"><?php echo $this->form_format_readonly("pagina", $this->form_encode_input($this->pagina)); ?></span><span id="id_read_off_pagina" class="css_read_off_pagina<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_pagina; ?>">
 <input class="sc-js-input scFormObjectOdd css_pagina_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_pagina" type=text name="pagina" value="<?php echo $this->form_encode_input($pagina) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=30"; } ?> maxlength=32767 alt="{enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" >&nbsp;<?php echo nmButtonOutput($this->arr_buttons, "blink", "window.open(nm_link_url(document.F1.pagina.value), '_blank')", "window.open(nm_link_url(document.F1.pagina.value), '_blank')", "pagina_url", "", "", "", "", "", "", $this->Ini->path_botoes, "", "", "", "", "");?>

</span><?php } ?>
 </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['video']))
    {
        $this->nm_new_label['video'] = "URL youtube (video)";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $video = $this->video;
   $sStyleHidden_video = '';
   if (isset($this->nmgp_cmp_hidden['video']) && $this->nmgp_cmp_hidden['video'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['video']);
       $sStyleHidden_video = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_video = 'display: none;';
   $sStyleReadInp_video = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['video']) && $this->nmgp_cmp_readonly['video'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['video']);
       $sStyleReadLab_video = '';
       $sStyleReadInp_video = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['video']) && $this->nmgp_cmp_hidden['video'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="video" value="<?php echo $this->form_encode_input($video) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_video_line" id="hidden_field_data_video" style="<?php echo $sStyleHidden_video; ?>vertical-align: top;"> <span class="scFormLabelOddFormat css_video_label" style=""><span id="id_label_video"><?php echo $this->nm_new_label['video']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["video"]) &&  $this->nmgp_cmp_readonly["video"] == "on") { 

 ?>
<input type="hidden" name="video" value="<?php echo $this->form_encode_input($video) . "\">" . $video . ""; ?>
<?php } else { ?>
<span id="id_read_on_video" class="sc-ui-readonly-video css_video_line" style="<?php echo $sStyleReadLab_video; ?>"><?php echo $this->form_format_readonly("video", $this->form_encode_input($this->video)); ?></span><span id="id_read_off_video" class="css_read_off_video<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_video; ?>">
 <input class="sc-js-input scFormObjectOdd css_video_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_video" type=text name="video" value="<?php echo $this->form_encode_input($video) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=30"; } ?> maxlength=600 alt="{enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" >&nbsp;<?php echo nmButtonOutput($this->arr_buttons, "byoutube", "nm_display_youtube(document.F1.video.value, 'modal', 480, 385)", "nm_display_youtube(document.F1.video.value, 'modal', 480, 385)", "video_youtub", "", "", "", "", "", "", $this->Ini->path_botoes, "", "", "", "", "");?>

</span><?php } ?>
 </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['uti_gen']))
    {
        $this->nm_new_label['uti_gen'] = "";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $uti_gen = $this->uti_gen;
   $sStyleHidden_uti_gen = '';
   if (isset($this->nmgp_cmp_hidden['uti_gen']) && $this->nmgp_cmp_hidden['uti_gen'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['uti_gen']);
       $sStyleHidden_uti_gen = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_uti_gen = 'display: none;';
   $sStyleReadInp_uti_gen = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['uti_gen']) && $this->nmgp_cmp_readonly['uti_gen'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['uti_gen']);
       $sStyleReadLab_uti_gen = '';
       $sStyleReadInp_uti_gen = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['uti_gen']) && $this->nmgp_cmp_hidden['uti_gen'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="uti_gen" value="<?php echo $this->form_encode_input($uti_gen) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_uti_gen_line" id="hidden_field_data_uti_gen" style="<?php echo $sStyleHidden_uti_gen; ?>vertical-align: top;"> <span class="scFormLabelOddFormat css_uti_gen_label" style=""><span id="id_label_uti_gen"><?php echo $this->nm_new_label['uti_gen']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["uti_gen"]) &&  $this->nmgp_cmp_readonly["uti_gen"] == "on") { 

 ?>
<input type="hidden" name="uti_gen" value="<?php echo $this->form_encode_input($uti_gen) . "\">" . $uti_gen . ""; ?>
<?php } else { ?>
<span id="id_read_on_uti_gen" class="sc-ui-readonly-uti_gen css_uti_gen_line" style="<?php echo $sStyleReadLab_uti_gen; ?>"><?php echo $this->form_format_readonly("uti_gen", $this->form_encode_input($this->uti_gen)); ?></span><span id="id_read_off_uti_gen" class="css_read_off_uti_gen<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_uti_gen; ?>">
 <input class="sc-js-input scFormObjectOdd css_uti_gen_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_uti_gen" type=text name="uti_gen" value="<?php echo $this->form_encode_input($uti_gen) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=10"; } ?> maxlength=20 alt="{datatype: 'text', maxLength: 20, allowedChars: '<?php echo $this->allowedCharsCharset("") ?>', lettersCase: '', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
 </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['centrocost']))
    {
        $this->nm_new_label['centrocost'] = "Centrocost";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $centrocost = $this->centrocost;
   if (!isset($this->nmgp_cmp_hidden['centrocost']))
   {
       $this->nmgp_cmp_hidden['centrocost'] = 'off';
   }
   $sStyleHidden_centrocost = '';
   if (isset($this->nmgp_cmp_hidden['centrocost']) && $this->nmgp_cmp_hidden['centrocost'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['centrocost']);
       $sStyleHidden_centrocost = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_centrocost = 'display: none;';
   $sStyleReadInp_centrocost = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['centrocost']) && $this->nmgp_cmp_readonly['centrocost'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['centrocost']);
       $sStyleReadLab_centrocost = '';
       $sStyleReadInp_centrocost = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['centrocost']) && $this->nmgp_cmp_hidden['centrocost'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="centrocost" value="<?php echo $this->form_encode_input($centrocost) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_centrocost_line" id="hidden_field_data_centrocost" style="<?php echo $sStyleHidden_centrocost; ?>vertical-align: top;"> <span class="scFormLabelOddFormat css_centrocost_label" style=""><span id="id_label_centrocost"><?php echo $this->nm_new_label['centrocost']; ?></span></span><br><input type="hidden" name="centrocost" value="<?php echo $this->form_encode_input($centrocost); ?>"><span id="id_ajax_label_centrocost"><?php echo nl2br($centrocost); ?></span>
 </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 






   </tr>
</TABLE></div><!-- bloco_f -->
   </td></tr></table>
   </div>
