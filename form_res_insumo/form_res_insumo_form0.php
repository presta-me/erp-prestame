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
 <TITLE><?php if ('novo' == $this->nmgp_opcao) { echo strip_tags("PRODUCTO"); } else { echo strip_tags("PRODUCTO"); } ?></TITLE>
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
.css_read_off_fecha_compra button {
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
 if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo']['embutida_pdf']))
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
 <link rel="stylesheet" type="text/css" href="<?php echo $this->Ini->path_link ?>form_res_insumo/form_res_insumo_<?php echo strtolower($_SESSION['scriptcase']['reg_conf']['css_dir']) ?>.css" />

<script>
var scFocusFirstErrorField = false;
var scFocusFirstErrorName  = "<?php echo $this->scFormFocusErrorName; ?>";
</script>

<?php
include_once("form_res_insumo_sajax_js.php");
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
     if (F_name == "nombre")
     {
        $('input[name="nombre"]').prop("disabled", F_opc);
        if (F_opc == "disabled" || F_opc == true) {
            $('input[name="nombre"]').addClass("scFormInputDisabled");
        }
        else {
            $('input[name="nombre"]').removeClass("scFormInputDisabled");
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
     }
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
  }
 } // nm_field_disabled
<?php

include_once('form_res_insumo_jquery.php');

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

  $("#hidden_bloco_1,#hidden_bloco_2,#hidden_bloco_3").each(function() {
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
    "hidden_bloco_1": true,
    "hidden_bloco_2": true,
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
      scAjaxDetailHeight("form_res_detalle_consumible", $($("#nmsc_iframe_liga_form_res_detalle_consumible")[0].contentWindow.document).innerHeight());
    }
    if ("hidden_bloco_5" == block_id) {
      scAjaxDetailHeight("form_res_detalle_combo", $($("#nmsc_iframe_liga_form_res_detalle_combo")[0].contentWindow.document).innerHeight());
    }
    if ("hidden_bloco_6" == block_id) {
      scAjaxDetailHeight("form_res_detalle_comerciales_1", $($("#nmsc_iframe_liga_form_res_detalle_comerciales_1")[0].contentWindow.document).innerHeight());
    }
    if ("hidden_bloco_7" == block_id) {
      scAjaxDetailHeight("form_lista_precios_venta", "400");
    }
    if ("hidden_bloco_8" == block_id) {
      scAjaxDetailHeight("form_lista_precios_venta_2", $($("#nmsc_iframe_liga_form_lista_precios_venta_2")[0].contentWindow.document).innerHeight());
    }
    if ("hidden_bloco_9" == block_id) {
      scAjaxDetailHeight("form_lista_precios_venta_3", $($("#nmsc_iframe_liga_form_lista_precios_venta_3")[0].contentWindow.document).innerHeight());
    }
    if ("hidden_bloco_10" == block_id) {
      scAjaxDetailHeight("form_lista_precios_venta_4", $($("#nmsc_iframe_liga_form_lista_precios_venta_4")[0].contentWindow.document).innerHeight());
    }
    if ("hidden_bloco_11" == block_id) {
      scAjaxDetailHeight("form_lista_precios_venta_5", $($("#nmsc_iframe_liga_form_lista_precios_venta_5")[0].contentWindow.document).innerHeight());
    }
    if ("hidden_bloco_12" == block_id) {
      scAjaxDetailHeight("form_lista_precios_x_art", "300");
    }
    if ("hidden_bloco_14" == block_id) {
      scAjaxDetailHeight("form_articuloprov", "400");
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
$str_iframe_body = ('F' == $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo']['run_iframe'] || 'R' == $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo']['run_iframe']) ? 'margin: 2px;' : '';
 if (isset($_SESSION['nm_aba_bg_color']))
 {
     $this->Ini->cor_bg_grid = $_SESSION['nm_aba_bg_color'];
     $this->Ini->img_fun_pag = $_SESSION['nm_aba_bg_img'];
 }
if ($GLOBALS["erro_incl"] == 1)
{
    $this->nmgp_opcao = "novo";
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo']['opc_ant'] = "novo";
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo']['recarga'] = "novo";
}
if (empty($_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo']['recarga']))
{
    $opcao_botoes = $this->nmgp_opcao;
}
else
{
    $opcao_botoes = $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo']['recarga'];
}
    $remove_margin = isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo']['dashboard_info']['remove_margin']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo']['dashboard_info']['remove_margin'] ? 'margin: 0; ' : '';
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
 include_once("form_res_insumo_js0.php");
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
               action="./" 
               target="_self">
<input type="hidden" name="nmgp_url_saida" value="">
<?php
if ('novo' == $this->nmgp_opcao || 'incluir' == $this->nmgp_opcao)
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo']['insert_validation'] = md5(time() . rand(1, 99999));
?>
<input type="hidden" name="nmgp_ins_valid" value="<?php echo $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo']['insert_validation']; ?>">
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
$_SESSION['scriptcase']['error_span_title']['form_res_insumo'] = $this->Ini->Error_icon_span;
$_SESSION['scriptcase']['error_icon_title']['form_res_insumo'] = '' != $this->Ini->Err_ico_title ? $this->Ini->path_icones . '/' . $this->Ini->Err_ico_title : '';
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
<table id="main_table_form"  align="center" cellpadding=0 cellspacing=0  width="80%">
 <tr>
  <td>
  <div class="scFormBorder" style="<?php echo (isset($remove_border) ? $remove_border : ''); ?>">
   <table width='100%' cellspacing=0 cellpadding=0>
<?php
  if (!$this->Embutida_call && (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo']['mostra_cab']) || $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo']['mostra_cab'] != "N") && (!$_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo']['dashboard_info']['under_dashboard'] || !$_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo']['dashboard_info']['compact_mode'] || $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo']['dashboard_info']['maximized']))
  {
?>
<tr><td>
<TABLE width="100%" style="padding: 0px; border-spacing: 0px; border-width: 0px;" cellpadding="0" cellspacing="0">
<TR align="center">
 <TD colspan="3">
     <table  style="padding: 0px; border-spacing: 0px; border-width: 0px;" width="100%" cellpadding="0" cellspacing="0">
       <tr valign="middle">
         <td align="left" ><span class="scFormHeaderFont"> <?php if ($this->nmgp_opcao == "novo") { echo "PRODUCTO"; } else { echo "PRODUCTO"; } ?> </span></td>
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
if (($this->Embutida_form || !$this->Embutida_call || $this->Grid_editavel || $this->Embutida_multi || ($this->Embutida_call && 'on' == $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo']['embutida_liga_form_btn_nav'])) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo']['run_iframe'] != "F" && $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo']['run_iframe'] != "R")
{
?>
    <table style="border-collapse: collapse; border-width: 0px; width: 100%"><tr><td class="scFormToolbar" style="padding: 0px; spacing: 0px">
    <table style="border-collapse: collapse; border-width: 0px; width: 100%">
    <tr> 
     <td nowrap align="left" valign="middle" width="33%" class="scFormToolbarPadding"> 
<?php
}
if (($this->Embutida_form || !$this->Embutida_call || $this->Grid_editavel || $this->Embutida_multi || ($this->Embutida_call && 'on' == $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo']['embutida_liga_form_btn_nav'])) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo']['run_iframe'] != "F" && $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo']['run_iframe'] != "R")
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
        $sCondStyle = '';
?>
       <?php
if (is_file($this->Ini->root . $this->Ini->path_img_global . $this->Ini->Img_sep_form))
{
    if ($NM_btn)
    {
        $NM_btn = false;
        $NM_ult_sep = "NM_sep_1";
        echo "<img id=\"NM_sep_1\" style=\"vertical-align: middle\" src=\"" . $this->Ini->path_botoes . $this->Ini->Img_sep_form . "\" />";
    }
}
?>
 
<?php
    if ($opcao_botoes != "novo") {
        $sCondStyle = ($this->nmgp_botoes['first'] == "on") ? '' : 'display: none;';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "binicio", "scBtnFn_sys_format_ini()", "scBtnFn_sys_format_ini()", "sc_b_ini_t", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "__NM_HINT__ (Ctrl + Shift + &#8592;)", "sc-unique-btn-7", "", "");?>
 
<?php
        $NM_btn = true;
    }
    if ($opcao_botoes != "novo") {
        $sCondStyle = ($this->nmgp_botoes['back'] == "on") ? '' : 'display: none;';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "bretorna", "scBtnFn_sys_format_ret()", "scBtnFn_sys_format_ret()", "sc_b_ret_t", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "__NM_HINT__ (Ctrl + &#8592;)", "sc-unique-btn-8", "", "");?>
 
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
       <?php echo nmButtonOutput($this->arr_buttons, "bavanca", "scBtnFn_sys_format_ava()", "scBtnFn_sys_format_ava()", "sc_b_avc_t", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "__NM_HINT__ (Ctrl + &#8594;)", "sc-unique-btn-9", "", "");?>
 
<?php
        $NM_btn = true;
    }
    if ($opcao_botoes != "novo") {
        $sCondStyle = ($this->nmgp_botoes['last'] == "on") ? '' : 'display: none;';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "bfinal", "scBtnFn_sys_format_fim()", "scBtnFn_sys_format_fim()", "sc_b_fim_t", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "__NM_HINT__ (Ctrl + Shift + &#8594;)", "sc-unique-btn-10", "", "");?>
 
<?php
        $NM_btn = true;
    }
    if (($opcao_botoes != "novo") && ($opcao_botoes != "novo")) {
        $sCondStyle = ($this->nmgp_botoes['enviar_a_ecommerce'] == "on") ? '' : 'display: none;';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "enviar_a_ecommerce", "scBtnFn_enviar_a_ecommerce()", "scBtnFn_enviar_a_ecommerce()", "sc_enviar_a_ecommerce_top", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "", "", "", "");?>
 
<?php
        $NM_btn = true;
    }
    if (($opcao_botoes == "novo") && ($opcao_botoes != "novo")) {
        $sCondStyle = ($this->nmgp_botoes['enviar_a_ecommerce'] == "on") ? '' : 'display: none;';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "enviar_a_ecommerce", "scBtnFn_enviar_a_ecommerce()", "scBtnFn_enviar_a_ecommerce()", "sc_enviar_a_ecommerce_top", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "", "", "", "");?>
 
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
    if (($opcao_botoes == "novo") && (isset($_SESSION['scriptcase']['nm_sc_retorno']) && !empty($_SESSION['scriptcase']['nm_sc_retorno']) && ($nm_apl_dependente != 1 || $this->nm_Start_new) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo']['run_iframe'] != "F" && $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo']['run_iframe'] != "R") && (!$this->Embutida_call) && ((!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo']['dashboard_info']['under_dashboard']) || !$_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo']['dashboard_info']['under_dashboard']))) {
        $sCondStyle = (($this->nm_flag_saida_novo == "S" || ($this->nm_Start_new && !$this->aba_iframe)) && $this->nmgp_botoes['exit'] == "on") ? '' : 'display: none;';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "bvoltar", "scBtnFn_sys_format_sai()", "scBtnFn_sys_format_sai()", "sc_b_sai_t", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "", "sc-unique-btn-11", "", "");?>
 
<?php
        $NM_btn = true;
    }
    if (($opcao_botoes == "novo") && (!isset($_SESSION['scriptcase']['nm_sc_retorno']) || empty($_SESSION['scriptcase']['nm_sc_retorno']) || $nm_apl_dependente == 1 || $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo']['run_iframe'] == "F" || $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo']['run_iframe'] == "R") && (!$this->Embutida_call) && ((!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo']['dashboard_info']['under_dashboard']) || !$_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo']['dashboard_info']['under_dashboard']))) {
        $sCondStyle = ($this->nm_flag_saida_novo == "S" && $this->nmgp_botoes['exit'] == "on") ? '' : 'display: none;';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "bvoltar", "scBtnFn_sys_format_sai()", "scBtnFn_sys_format_sai()", "sc_b_sai_t", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "", "sc-unique-btn-12", "", "");?>
 
<?php
        $NM_btn = true;
    }
    if (($opcao_botoes != "novo") && (!$this->Embutida_call) && ((!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo']['dashboard_info']['under_dashboard']) || !$_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo']['dashboard_info']['under_dashboard'] || (isset($this->is_calendar_app) && $this->is_calendar_app)))) {
        $sCondStyle = (isset($_SESSION['scriptcase']['nm_sc_retorno']) && !empty($_SESSION['scriptcase']['nm_sc_retorno']) && $nm_apl_dependente != 1 && $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo']['run_iframe'] != "F" && $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo']['run_iframe'] != "R" && !$this->aba_iframe && $this->nmgp_botoes['exit'] == "on") ? '' : 'display: none;';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "bsair", "scBtnFn_sys_format_sai()", "scBtnFn_sys_format_sai()", "sc_b_sai_t", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "__NM_HINT__ (Alt + Q)", "sc-unique-btn-13", "", "");?>
 
<?php
        $NM_btn = true;
    }
    if (($opcao_botoes != "novo") && (!$this->Embutida_call) && ((!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo']['dashboard_info']['under_dashboard']) || !$_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo']['dashboard_info']['under_dashboard'] || (isset($this->is_calendar_app) && $this->is_calendar_app)))) {
        $sCondStyle = (!isset($_SESSION['scriptcase']['nm_sc_retorno']) || empty($_SESSION['scriptcase']['nm_sc_retorno']) || $nm_apl_dependente == 1 || $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo']['run_iframe'] == "F" || $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo']['run_iframe'] == "R" || $this->aba_iframe || $this->nmgp_botoes['exit'] != "on") && ($_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo']['run_iframe'] != "R" && $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo']['run_iframe'] != "F" && $this->nmgp_botoes['exit'] == "on") && ($nm_apl_dependente == 1 && $this->nmgp_botoes['exit'] == "on") ? '' : 'display: none;';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "bvoltar", "scBtnFn_sys_format_sai()", "scBtnFn_sys_format_sai()", "sc_b_sai_t", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "", "sc-unique-btn-14", "", "");?>
 
<?php
        $NM_btn = true;
    }
    if (($opcao_botoes != "novo") && (!$this->Embutida_call) && ((!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo']['dashboard_info']['under_dashboard']) || !$_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo']['dashboard_info']['under_dashboard'] || (isset($this->is_calendar_app) && $this->is_calendar_app)))) {
        $sCondStyle = (!isset($_SESSION['scriptcase']['nm_sc_retorno']) || empty($_SESSION['scriptcase']['nm_sc_retorno']) || $nm_apl_dependente == 1 || $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo']['run_iframe'] == "F" || $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo']['run_iframe'] == "R" || $this->aba_iframe || $this->nmgp_botoes['exit'] != "on") && ($_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo']['run_iframe'] != "R" && $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo']['run_iframe'] != "F" && $this->nmgp_botoes['exit'] == "on") && ($nm_apl_dependente != 1 || $this->nmgp_botoes['exit'] != "on") && ((!$this->aba_iframe || $this->is_calendar_app) && $this->nmgp_botoes['exit'] == "on") ? '' : 'display: none;';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "bsair", "scBtnFn_sys_format_sai()", "scBtnFn_sys_format_sai()", "sc_b_sai_t", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "__NM_HINT__ (Alt + Q)", "sc-unique-btn-15", "", "");?>
 
<?php
        $NM_btn = true;
    }
}
if (($this->Embutida_form || !$this->Embutida_call || $this->Grid_editavel || $this->Embutida_multi || ($this->Embutida_call && 'on' == $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo']['embutida_liga_form_btn_nav'])) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo']['run_iframe'] != "F" && $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo']['run_iframe'] != "R")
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
       if (!empty($_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo']['where_filter']))
       {
           $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo']['empty_filter'] = true;
       }
  }
?>
<script type="text/javascript">
var pag_ativa = "form_res_insumo_form0";
</script>
<ul class="scTabLine sc-ui-page-tab-line">
<?php
    $this->tabCssClass = array(
        'form_res_insumo_form0' => array(
            'title' => "Articulo",
            'class' => empty($nmgp_num_form) || $nmgp_num_form == "form_res_insumo_form0" ? "scTabActive" : "scTabInactive",
        ),
        'form_res_insumo_form1' => array(
            'title' => "Consumible",
            'class' => $nmgp_num_form == "form_res_insumo_form1" ? "scTabActive" : "scTabInactive",
        ),
        'form_res_insumo_form2' => array(
            'title' => "Composicion del Combo",
            'class' => $nmgp_num_form == "form_res_insumo_form2" ? "scTabActive" : "scTabInactive",
        ),
        'form_res_insumo_form3' => array(
            'title' => "Composicion del Plato",
            'class' => $nmgp_num_form == "form_res_insumo_form3" ? "scTabActive" : "scTabInactive",
        ),
        'form_res_insumo_form4' => array(
            'title' => "Listas de precios",
            'class' => $nmgp_num_form == "form_res_insumo_form4" ? "scTabActive" : "scTabInactive",
        ),
        'form_res_insumo_form5' => array(
            'title' => "Listado de Descuentos",
            'class' => $nmgp_num_form == "form_res_insumo_form5" ? "scTabActive" : "scTabInactive",
        ),
        'form_res_insumo_form6' => array(
            'title' => "Fotografia",
            'class' => $nmgp_num_form == "form_res_insumo_form6" ? "scTabActive" : "scTabInactive",
        ),
        'form_res_insumo_form7' => array(
            'title' => "Proveedores del Articulo",
            'class' => $nmgp_num_form == "form_res_insumo_form7" ? "scTabActive" : "scTabInactive",
        ),
    );
        if (!empty($this->Ini->nm_hidden_pages)) {
                foreach ($this->Ini->nm_hidden_pages as $pageName => $pageStatus) {
                        if ('Articulo' == $pageName && 'off' == $pageStatus) {
                                $this->tabCssClass['form_res_insumo_form0']['class'] = 'scTabInactive';
                        }
                        if ('Consumible' == $pageName && 'off' == $pageStatus) {
                                $this->tabCssClass['form_res_insumo_form1']['class'] = 'scTabInactive';
                        }
                        if ('Composicion del Combo' == $pageName && 'off' == $pageStatus) {
                                $this->tabCssClass['form_res_insumo_form2']['class'] = 'scTabInactive';
                        }
                        if ('Composicion del Plato' == $pageName && 'off' == $pageStatus) {
                                $this->tabCssClass['form_res_insumo_form3']['class'] = 'scTabInactive';
                        }
                        if ('Listas de precios' == $pageName && 'off' == $pageStatus) {
                                $this->tabCssClass['form_res_insumo_form4']['class'] = 'scTabInactive';
                        }
                        if ('Listado de Descuentos' == $pageName && 'off' == $pageStatus) {
                                $this->tabCssClass['form_res_insumo_form5']['class'] = 'scTabInactive';
                        }
                        if ('Fotografia' == $pageName && 'off' == $pageStatus) {
                                $this->tabCssClass['form_res_insumo_form6']['class'] = 'scTabInactive';
                        }
                        if ('Proveedores del Articulo' == $pageName && 'off' == $pageStatus) {
                                $this->tabCssClass['form_res_insumo_form7']['class'] = 'scTabInactive';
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
    $css_celula = $this->tabCssClass["form_res_insumo_form0"]['class'];
?>
   <li id="id_form_res_insumo_form0" class="<?php echo $css_celula; ?> sc-form-page">
    <a href="javascript: sc_exib_ocult_pag ('form_res_insumo_form0')">
     Articulo
    </a>
   </li>
<?php
    $css_celula = $this->tabCssClass["form_res_insumo_form1"]['class'];
?>
   <li id="id_form_res_insumo_form1" class="<?php echo $css_celula; ?> sc-form-page">
    <a href="javascript: sc_exib_ocult_pag ('form_res_insumo_form1')">
     Consumible
    </a>
   </li>
<?php
    $css_celula = $this->tabCssClass["form_res_insumo_form2"]['class'];
?>
   <li id="id_form_res_insumo_form2" class="<?php echo $css_celula; ?> sc-form-page">
    <a href="javascript: sc_exib_ocult_pag ('form_res_insumo_form2')">
     Composicion del Combo
    </a>
   </li>
<?php
    $css_celula = $this->tabCssClass["form_res_insumo_form3"]['class'];
?>
   <li id="id_form_res_insumo_form3" class="<?php echo $css_celula; ?> sc-form-page">
    <a href="javascript: sc_exib_ocult_pag ('form_res_insumo_form3')">
     Composicion del Plato
    </a>
   </li>
<?php
    $css_celula = $this->tabCssClass["form_res_insumo_form4"]['class'];
?>
   <li id="id_form_res_insumo_form4" class="<?php echo $css_celula; ?> sc-form-page">
    <a href="javascript: sc_exib_ocult_pag ('form_res_insumo_form4')">
     Listas de precios
    </a>
   </li>
<?php
    $css_celula = $this->tabCssClass["form_res_insumo_form5"]['class'];
?>
   <li id="id_form_res_insumo_form5" class="<?php echo $css_celula; ?> sc-form-page">
    <a href="javascript: sc_exib_ocult_pag ('form_res_insumo_form5')">
     Listado de Descuentos
    </a>
   </li>
<?php
    $css_celula = $this->tabCssClass["form_res_insumo_form6"]['class'];
?>
   <li id="id_form_res_insumo_form6" class="<?php echo $css_celula; ?> sc-form-page">
    <a href="javascript: sc_exib_ocult_pag ('form_res_insumo_form6')">
     Fotografia
    </a>
   </li>
<?php
    $css_celula = $this->tabCssClass["form_res_insumo_form7"]['class'];
?>
   <li id="id_form_res_insumo_form7" class="<?php echo $css_celula; ?> sc-form-page">
    <a href="javascript: sc_exib_ocult_pag ('form_res_insumo_form7')">
     Proveedores del Articulo
    </a>
   </li>
</ul>
<div style='clear:both'></div>
</td></tr> 
<tr><td style="padding: 0px">
<div id="form_res_insumo_form0" style='display: none; width: 1px; height: 0px; overflow: scroll'>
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
<TABLE align="center" id="hidden_bloco_0" class="scFormTable<?php echo $this->classes_100perc_fields['table'] ?>" width="100%" style="height: 100%;"><script type="text/javascript">
function sc_change_tabs(bTabDisp, sTabId, sTabParts)
{
  if (document.getElementById(sTabId)) {
    if (bTabDisp) {
      document.getElementById("div_" + sTabId).style.width = "";
      document.getElementById("div_" + sTabId).style.height = "";
      document.getElementById("div_" + sTabId).style.display = "";
      document.getElementById("div_" + sTabId).style.overflow = "visible";
      document.getElementById(sTabParts).className = "scTabActive";
      if ("hidden_bloco_7" == sTabId) {
        scAjaxDetailHeight("form_lista_precios_venta", "400");
      }
      if ("hidden_bloco_8" == sTabId) {
        scAjaxDetailHeight("form_lista_precios_venta_2", $($("#nmsc_iframe_liga_form_lista_precios_venta_2")[0].contentWindow.document).innerHeight());
      }
      if ("hidden_bloco_9" == sTabId) {
        scAjaxDetailHeight("form_lista_precios_venta_3", $($("#nmsc_iframe_liga_form_lista_precios_venta_3")[0].contentWindow.document).innerHeight());
      }
      if ("hidden_bloco_10" == sTabId) {
        scAjaxDetailHeight("form_lista_precios_venta_4", $($("#nmsc_iframe_liga_form_lista_precios_venta_4")[0].contentWindow.document).innerHeight());
      }
      if ("hidden_bloco_11" == sTabId) {
        scAjaxDetailHeight("form_lista_precios_venta_5", $($("#nmsc_iframe_liga_form_lista_precios_venta_5")[0].contentWindow.document).innerHeight());
      }
    }
    else {
      document.getElementById("div_" + sTabId).style.width = "1px";
      document.getElementById("div_" + sTabId).style.height = "0px";
      document.getElementById("div_" + sTabId).style.display = "none";
      document.getElementById("div_" + sTabId).style.overflow = "scroll";
      document.getElementById(sTabParts).className = "scTabInactive";
    }
  }
}
</script>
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

    <TD class="scFormDataOdd css_fecha_line" id="hidden_field_data_fecha" style="<?php echo $sStyleHidden_fecha; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_fecha_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_fecha_label" style=""><span id="id_label_fecha"><?php echo $this->nm_new_label['fecha']; ?></span></span><br><input type="hidden" name="fecha" value="<?php echo $this->form_encode_input($fecha); ?>"><span id="id_ajax_label_fecha"><?php echo nl2br($fecha); ?></span>
<?php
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
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_fecha_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_fecha_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>

   <?php
   if (!isset($this->nm_new_label['tipo_articulo']))
   {
       $this->nm_new_label['tipo_articulo'] = "Tipo Producto";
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

    <TD class="scFormDataOdd css_tipo_articulo_line" id="hidden_field_data_tipo_articulo" style="<?php echo $sStyleHidden_tipo_articulo; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_tipo_articulo_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_tipo_articulo_label" style=""><span id="id_label_tipo_articulo"><?php echo $this->nm_new_label['tipo_articulo']; ?></span><?php if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo']['php_cmp_required']['tipo_articulo']) || $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo']['php_cmp_required']['tipo_articulo'] == "on") { ?> <span class="scFormRequiredOdd">*</span> <?php }?></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["tipo_articulo"]) &&  $this->nmgp_cmp_readonly["tipo_articulo"] == "on") { 
 
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo']['Lookup_tipo_articulo']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo']['Lookup_tipo_articulo'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo']['Lookup_tipo_articulo']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo']['Lookup_tipo_articulo'] = array(); 
}
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo']['Lookup_tipo_articulo']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo']['Lookup_tipo_articulo'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo']['Lookup_tipo_articulo']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo']['Lookup_tipo_articulo'] = array(); 
    }

   $old_value_fecha = $this->fecha;
   $old_value_peso = $this->peso;
   $old_value_ultimo_costo = $this->ultimo_costo;
   $old_value_cantidad = $this->cantidad;
   $old_value_centrocost = $this->centrocost;
   $old_value_inc_valor = $this->inc_valor;
   $old_value_inc_porcentaje = $this->inc_porcentaje;
   $old_value_sobretasa = $this->sobretasa;
   $old_value_tipo_atributo = $this->tipo_atributo;
   $old_value_color_aux = $this->color_aux;
   $old_value_caracteristica_cotizacion = $this->caracteristica_cotizacion;
   $this->nm_tira_formatacao();
   $this->nm_converte_datas(false);


   $unformatted_value_fecha = $this->fecha;
   $unformatted_value_peso = $this->peso;
   $unformatted_value_ultimo_costo = $this->ultimo_costo;
   $unformatted_value_cantidad = $this->cantidad;
   $unformatted_value_centrocost = $this->centrocost;
   $unformatted_value_inc_valor = $this->inc_valor;
   $unformatted_value_inc_porcentaje = $this->inc_porcentaje;
   $unformatted_value_sobretasa = $this->sobretasa;
   $unformatted_value_tipo_atributo = $this->tipo_atributo;
   $unformatted_value_color_aux = $this->color_aux;
   $unformatted_value_caracteristica_cotizacion = $this->caracteristica_cotizacion;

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
   $video_val_str = "''";
   if (!empty($this->video))
   {
       if (is_array($this->video))
       {
           $Tmp_array = $this->video;
       }
       else
       {
           $Tmp_array = explode(";", $this->video);
       }
       $video_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $video_val_str)
          {
             $video_val_str .= ", ";
          }
          $video_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $opc_res_val_str = "";
   if (!empty($this->opc_res))
   {
       if (is_array($this->opc_res))
       {
           $Tmp_array = $this->opc_res;
       }
       else
       {
           $Tmp_array = explode(";", $this->opc_res);
       }
       $opc_res_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $opc_res_val_str)
          {
             $opc_res_val_str .= ", ";
          }
          $opc_res_val_str .= $Tmp_val_cmp;
       }
   }
   $nm_comando = "SELECT id, descripcion  FROM tipo_articulo  ORDER BY id";

   $this->fecha = $old_value_fecha;
   $this->peso = $old_value_peso;
   $this->ultimo_costo = $old_value_ultimo_costo;
   $this->cantidad = $old_value_cantidad;
   $this->centrocost = $old_value_centrocost;
   $this->inc_valor = $old_value_inc_valor;
   $this->inc_porcentaje = $old_value_inc_porcentaje;
   $this->sobretasa = $old_value_sobretasa;
   $this->tipo_atributo = $old_value_tipo_atributo;
   $this->color_aux = $old_value_color_aux;
   $this->caracteristica_cotizacion = $old_value_caracteristica_cotizacion;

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
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo']['Lookup_tipo_articulo'][] = $rs->fields[0];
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
   $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo']['Lookup_tipo_articulo'][] = ''; 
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
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_tipo_articulo_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_tipo_articulo_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>

   <?php
   if (!isset($this->nm_new_label['tipo_art_restaurante']))
   {
       $this->nm_new_label['tipo_art_restaurante'] = "Tipo Restaurante";
   }
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $tipo_art_restaurante = $this->tipo_art_restaurante;
   $sStyleHidden_tipo_art_restaurante = '';
   if (isset($this->nmgp_cmp_hidden['tipo_art_restaurante']) && $this->nmgp_cmp_hidden['tipo_art_restaurante'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['tipo_art_restaurante']);
       $sStyleHidden_tipo_art_restaurante = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_tipo_art_restaurante = 'display: none;';
   $sStyleReadInp_tipo_art_restaurante = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['tipo_art_restaurante']) && $this->nmgp_cmp_readonly['tipo_art_restaurante'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['tipo_art_restaurante']);
       $sStyleReadLab_tipo_art_restaurante = '';
       $sStyleReadInp_tipo_art_restaurante = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['tipo_art_restaurante']) && $this->nmgp_cmp_hidden['tipo_art_restaurante'] == 'off') { $sc_hidden_yes++; ?>
<input type=hidden name="tipo_art_restaurante" value="<?php echo $this->form_encode_input($this->tipo_art_restaurante) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_tipo_art_restaurante_line" id="hidden_field_data_tipo_art_restaurante" style="<?php echo $sStyleHidden_tipo_art_restaurante; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_tipo_art_restaurante_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_tipo_art_restaurante_label" style=""><span id="id_label_tipo_art_restaurante"><?php echo $this->nm_new_label['tipo_art_restaurante']; ?></span><?php if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo']['php_cmp_required']['tipo_art_restaurante']) || $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo']['php_cmp_required']['tipo_art_restaurante'] == "on") { ?> <span class="scFormRequiredOdd">*</span> <?php }?></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["tipo_art_restaurante"]) &&  $this->nmgp_cmp_readonly["tipo_art_restaurante"] == "on") { 

$tipo_art_restaurante_look = "";
 if ($this->tipo_art_restaurante == "1") { $tipo_art_restaurante_look .= "INSUMO" ;} 
 if ($this->tipo_art_restaurante == "2") { $tipo_art_restaurante_look .= "MENU" ;} 
 if ($this->tipo_art_restaurante == "4") { $tipo_art_restaurante_look .= "PROCESADO" ;} 
 if ($this->tipo_art_restaurante == "3") { $tipo_art_restaurante_look .= "NO APLICA" ;} 
 if (empty($tipo_art_restaurante_look)) { $tipo_art_restaurante_look = $this->tipo_art_restaurante; }
?>
<input type="hidden" name="tipo_art_restaurante" value="<?php echo $this->form_encode_input($tipo_art_restaurante) . "\">" . $tipo_art_restaurante_look . ""; ?>
<?php } else { ?>
<?php

$tipo_art_restaurante_look = "";
 if ($this->tipo_art_restaurante == "1") { $tipo_art_restaurante_look .= "INSUMO" ;} 
 if ($this->tipo_art_restaurante == "2") { $tipo_art_restaurante_look .= "MENU" ;} 
 if ($this->tipo_art_restaurante == "4") { $tipo_art_restaurante_look .= "PROCESADO" ;} 
 if ($this->tipo_art_restaurante == "3") { $tipo_art_restaurante_look .= "NO APLICA" ;} 
 if (empty($tipo_art_restaurante_look)) { $tipo_art_restaurante_look = $this->tipo_art_restaurante; }
?>
<span id="id_read_on_tipo_art_restaurante" class="css_tipo_art_restaurante_line"  style="<?php echo $sStyleReadLab_tipo_art_restaurante; ?>"><?php echo $this->form_format_readonly("tipo_art_restaurante", $this->form_encode_input($tipo_art_restaurante_look)); ?></span><span id="id_read_off_tipo_art_restaurante" class="css_read_off_tipo_art_restaurante<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap; <?php echo $sStyleReadInp_tipo_art_restaurante; ?>">
 <span id="idAjaxSelect_tipo_art_restaurante" class="<?php echo $this->classes_100perc_fields['span_select'] ?>"><select class="sc-js-input scFormObjectOdd css_tipo_art_restaurante_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_tipo_art_restaurante" name="tipo_art_restaurante" size="1" alt="{type: 'select', enterTab: false}">
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo']['Lookup_tipo_art_restaurante'][] = ''; ?>
 <option value=""></option>
 <option  value="1" <?php  if ($this->tipo_art_restaurante == "1") { echo " selected" ;} ?>>INSUMO</option>
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo']['Lookup_tipo_art_restaurante'][] = '1'; ?>
 <option  value="2" <?php  if ($this->tipo_art_restaurante == "2") { echo " selected" ;} ?>>MENU</option>
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo']['Lookup_tipo_art_restaurante'][] = '2'; ?>
 <option  value="4" <?php  if ($this->tipo_art_restaurante == "4") { echo " selected" ;} ?>>PROCESADO</option>
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo']['Lookup_tipo_art_restaurante'][] = '4'; ?>
 <option  value="3" <?php  if ($this->tipo_art_restaurante == "3") { echo " selected" ;} ?>>NO APLICA</option>
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo']['Lookup_tipo_art_restaurante'][] = '3'; ?>
 </select></span>
</span><?php  }?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_tipo_art_restaurante_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_tipo_art_restaurante_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php $sStyleHidden_fecha_dumb = ('' == $sStyleHidden_fecha) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_fecha_dumb" style="<?php echo $sStyleHidden_fecha_dumb; ?>"></TD>
<?php $sStyleHidden_tipo_articulo_dumb = ('' == $sStyleHidden_tipo_articulo) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_tipo_articulo_dumb" style="<?php echo $sStyleHidden_tipo_articulo_dumb; ?>"></TD>
<?php $sStyleHidden_tipo_art_restaurante_dumb = ('' == $sStyleHidden_tipo_art_restaurante) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_tipo_art_restaurante_dumb" style="<?php echo $sStyleHidden_tipo_art_restaurante_dumb; ?>"></TD>
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
   if (!isset($this->nm_new_label['tipo_grup']))
   {
       $this->nm_new_label['tipo_grup'] = "Tipo Grupo";
   }
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $tipo_grup = $this->tipo_grup;
   $sStyleHidden_tipo_grup = '';
   if (isset($this->nmgp_cmp_hidden['tipo_grup']) && $this->nmgp_cmp_hidden['tipo_grup'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['tipo_grup']);
       $sStyleHidden_tipo_grup = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_tipo_grup = 'display: none;';
   $sStyleReadInp_tipo_grup = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['tipo_grup']) && $this->nmgp_cmp_readonly['tipo_grup'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['tipo_grup']);
       $sStyleReadLab_tipo_grup = '';
       $sStyleReadInp_tipo_grup = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['tipo_grup']) && $this->nmgp_cmp_hidden['tipo_grup'] == 'off') { $sc_hidden_yes++; ?>
<input type=hidden name="tipo_grup" value="<?php echo $this->form_encode_input($this->tipo_grup) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_tipo_grup_line" id="hidden_field_data_tipo_grup" style="<?php echo $sStyleHidden_tipo_grup; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_tipo_grup_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_tipo_grup_label" style=""><span id="id_label_tipo_grup"><?php echo $this->nm_new_label['tipo_grup']; ?></span><?php if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo']['php_cmp_required']['tipo_grup']) || $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo']['php_cmp_required']['tipo_grup'] == "on") { ?> <span class="scFormRequiredOdd">*</span> <?php }?></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["tipo_grup"]) &&  $this->nmgp_cmp_readonly["tipo_grup"] == "on") { 

$tipo_grup_look = "";
 if ($this->tipo_grup == "0") { $tipo_grup_look .= "NINGUNO" ;} 
 if ($this->tipo_grup == "1") { $tipo_grup_look .= "VENTAS (BEBIDAS,OTROS)" ;} 
 if ($this->tipo_grup == "2") { $tipo_grup_look .= "CONSUMIBLE" ;} 
 if (empty($tipo_grup_look)) { $tipo_grup_look = $this->tipo_grup; }
?>
<input type="hidden" name="tipo_grup" value="<?php echo $this->form_encode_input($tipo_grup) . "\">" . $tipo_grup_look . ""; ?>
<?php } else { ?>
<?php

$tipo_grup_look = "";
 if ($this->tipo_grup == "0") { $tipo_grup_look .= "NINGUNO" ;} 
 if ($this->tipo_grup == "1") { $tipo_grup_look .= "VENTAS (BEBIDAS,OTROS)" ;} 
 if ($this->tipo_grup == "2") { $tipo_grup_look .= "CONSUMIBLE" ;} 
 if (empty($tipo_grup_look)) { $tipo_grup_look = $this->tipo_grup; }
?>
<span id="id_read_on_tipo_grup" class="css_tipo_grup_line"  style="<?php echo $sStyleReadLab_tipo_grup; ?>"><?php echo $this->form_format_readonly("tipo_grup", $this->form_encode_input($tipo_grup_look)); ?></span><span id="id_read_off_tipo_grup" class="css_read_off_tipo_grup<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap; <?php echo $sStyleReadInp_tipo_grup; ?>">
 <span id="idAjaxSelect_tipo_grup" class="<?php echo $this->classes_100perc_fields['span_select'] ?>"><select class="sc-js-input scFormObjectOdd css_tipo_grup_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_tipo_grup" name="tipo_grup" size="1" alt="{type: 'select', enterTab: false}">
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo']['Lookup_tipo_grup'][] = ''; ?>
 <option value=""></option>
 <option  value="0" <?php  if ($this->tipo_grup == "0") { echo " selected" ;} ?>>NINGUNO</option>
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo']['Lookup_tipo_grup'][] = '0'; ?>
 <option  value="1" <?php  if ($this->tipo_grup == "1") { echo " selected" ;} ?>>VENTAS (BEBIDAS,OTROS)</option>
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo']['Lookup_tipo_grup'][] = '1'; ?>
 <option  value="2" <?php  if ($this->tipo_grup == "2") { echo " selected" ;} ?>>CONSUMIBLE</option>
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo']['Lookup_tipo_grup'][] = '2'; ?>
 </select></span>
</span><?php  }?>
<span style="display: inline-block"><?php echo nmButtonOutput($this->arr_buttons, "bfieldhelp", "nm_mostra_mens('tipo_grup')", "nm_mostra_mens('tipo_grup')", "", "", "", "", "", "", "", $this->Ini->path_botoes, "", "", "", "", "");?>
</span></td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_tipo_grup_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_tipo_grup_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>

   <?php
   if (!isset($this->nm_new_label['menu_res']))
   {
       $this->nm_new_label['menu_res'] = "Categoria Menu";
   }
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $menu_res = $this->menu_res;
   $sStyleHidden_menu_res = '';
   if (isset($this->nmgp_cmp_hidden['menu_res']) && $this->nmgp_cmp_hidden['menu_res'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['menu_res']);
       $sStyleHidden_menu_res = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_menu_res = 'display: none;';
   $sStyleReadInp_menu_res = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['menu_res']) && $this->nmgp_cmp_readonly['menu_res'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['menu_res']);
       $sStyleReadLab_menu_res = '';
       $sStyleReadInp_menu_res = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['menu_res']) && $this->nmgp_cmp_hidden['menu_res'] == 'off') { $sc_hidden_yes++; ?>
<input type=hidden name="menu_res" value="<?php echo $this->form_encode_input($this->menu_res) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_menu_res_line" id="hidden_field_data_menu_res" style="<?php echo $sStyleHidden_menu_res; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_menu_res_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_menu_res_label" style=""><span id="id_label_menu_res"><?php echo $this->nm_new_label['menu_res']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["menu_res"]) &&  $this->nmgp_cmp_readonly["menu_res"] == "on") { 
 
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo']['Lookup_menu_res']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo']['Lookup_menu_res'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo']['Lookup_menu_res']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo']['Lookup_menu_res'] = array(); 
}
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo']['Lookup_menu_res']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo']['Lookup_menu_res'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo']['Lookup_menu_res']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo']['Lookup_menu_res'] = array(); 
    }

   $old_value_fecha = $this->fecha;
   $old_value_peso = $this->peso;
   $old_value_ultimo_costo = $this->ultimo_costo;
   $old_value_cantidad = $this->cantidad;
   $old_value_centrocost = $this->centrocost;
   $old_value_inc_valor = $this->inc_valor;
   $old_value_inc_porcentaje = $this->inc_porcentaje;
   $old_value_sobretasa = $this->sobretasa;
   $old_value_tipo_atributo = $this->tipo_atributo;
   $old_value_color_aux = $this->color_aux;
   $old_value_caracteristica_cotizacion = $this->caracteristica_cotizacion;
   $this->nm_tira_formatacao();
   $this->nm_converte_datas(false);


   $unformatted_value_fecha = $this->fecha;
   $unformatted_value_peso = $this->peso;
   $unformatted_value_ultimo_costo = $this->ultimo_costo;
   $unformatted_value_cantidad = $this->cantidad;
   $unformatted_value_centrocost = $this->centrocost;
   $unformatted_value_inc_valor = $this->inc_valor;
   $unformatted_value_inc_porcentaje = $this->inc_porcentaje;
   $unformatted_value_sobretasa = $this->sobretasa;
   $unformatted_value_tipo_atributo = $this->tipo_atributo;
   $unformatted_value_color_aux = $this->color_aux;
   $unformatted_value_caracteristica_cotizacion = $this->caracteristica_cotizacion;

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
   $video_val_str = "''";
   if (!empty($this->video))
   {
       if (is_array($this->video))
       {
           $Tmp_array = $this->video;
       }
       else
       {
           $Tmp_array = explode(";", $this->video);
       }
       $video_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $video_val_str)
          {
             $video_val_str .= ", ";
          }
          $video_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $opc_res_val_str = "";
   if (!empty($this->opc_res))
   {
       if (is_array($this->opc_res))
       {
           $Tmp_array = $this->opc_res;
       }
       else
       {
           $Tmp_array = explode(";", $this->opc_res);
       }
       $opc_res_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $opc_res_val_str)
          {
             $opc_res_val_str .= ", ";
          }
          $opc_res_val_str .= $Tmp_val_cmp;
       }
   }
   $nm_comando = "SELECT id, descripcion  FROM res_categoria_menu  ORDER BY descripcion";

   $this->fecha = $old_value_fecha;
   $this->peso = $old_value_peso;
   $this->ultimo_costo = $old_value_ultimo_costo;
   $this->cantidad = $old_value_cantidad;
   $this->centrocost = $old_value_centrocost;
   $this->inc_valor = $old_value_inc_valor;
   $this->inc_porcentaje = $old_value_inc_porcentaje;
   $this->sobretasa = $old_value_sobretasa;
   $this->tipo_atributo = $old_value_tipo_atributo;
   $this->color_aux = $old_value_color_aux;
   $this->caracteristica_cotizacion = $old_value_caracteristica_cotizacion;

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
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo']['Lookup_menu_res'][] = $rs->fields[0];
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
   $menu_res_look = ""; 
   $todox = str_replace("?#?@?#?", "?#?@ ?#?", trim($nmgp_def_dados)) ; 
   $todo  = explode("?@?", $todox) ; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->menu_res_1))
          {
              foreach ($this->menu_res_1 as $tmp_menu_res)
              {
                  if (trim($tmp_menu_res) === trim($cadaselect[1])) { $menu_res_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->menu_res) === trim($cadaselect[1])) { $menu_res_look .= $cadaselect[0]; } 
          $x++; 
   }

?>
<input type="hidden" name="menu_res" value="<?php echo $this->form_encode_input($menu_res) . "\">" . $menu_res_look . ""; ?>
<?php } else { ?>
<?php
   $todo = $this->Form_lookup_menu_res();
   $x = 0 ; 
   $menu_res_look = ""; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->menu_res_1))
          {
              foreach ($this->menu_res_1 as $tmp_menu_res)
              {
                  if (trim($tmp_menu_res) === trim($cadaselect[1])) { $menu_res_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->menu_res) === trim($cadaselect[1])) { $menu_res_look .= $cadaselect[0]; } 
          $x++; 
   }
          if (empty($menu_res_look))
          {
              $menu_res_look = $this->menu_res;
          }
   $x = 0; 
   echo "<span id=\"id_read_on_menu_res\" class=\"css_menu_res_line\" style=\"" .  $sStyleReadLab_menu_res . "\">" . $this->form_format_readonly("menu_res", $this->form_encode_input($menu_res_look)) . "</span><span id=\"id_read_off_menu_res\" class=\"css_read_off_menu_res" . $this->classes_100perc_fields['span_input'] . "\" style=\"white-space: nowrap; " . $sStyleReadInp_menu_res . "\">";
   echo " <span id=\"idAjaxSelect_menu_res\" class=\"" . $this->classes_100perc_fields['span_select'] . "\"><select class=\"sc-js-input scFormObjectOdd css_menu_res_obj" . $this->classes_100perc_fields['input'] . "\" style=\"\" id=\"id_sc_field_menu_res\" name=\"menu_res\" size=\"1\" alt=\"{type: 'select', enterTab: false}\">" ; 
   echo "\r" ; 
   $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo']['Lookup_menu_res'][] = '0'; 
   echo "  <option value=\"0\">" . str_replace("<", "&lt;","NINGUNO") . "</option>" ; 
   while (!empty($todo[$x]) && !$nm_nao_carga) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          echo "  <option value=\"$cadaselect[1]\"" ; 
          if (trim($this->menu_res) === trim($cadaselect[1])) 
          {
              echo " selected" ; 
          }
          if (strtoupper($cadaselect[2]) == "S") 
          {
              if (empty($this->menu_res)) 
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
   if (isset($this->Ini->sc_lig_md5["form_res_categoria_menu"]) && $this->Ini->sc_lig_md5["form_res_categoria_menu"] == "S") {
       $Parms_Lig  = "nm_evt_ret_edit*scindo_ajax_form_res_insumo_lkpedt_refresh_menu_res*scoutnmgp_url_saida*scin*scoutsc_redir_atualiz*scinok*scout";
       $Md5_Lig    = "@SC_par@" . $this->form_encode_input($this->Ini->sc_page) . "@SC_par@form_res_insumo@SC_par@" . md5($Parms_Lig);
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo']['Lig_Md5'][md5($Parms_Lig)] = $Parms_Lig;
   } else {
       $Md5_Lig  = "nm_evt_ret_edit*scindo_ajax_form_res_insumo_lkpedt_refresh_menu_res*scoutnmgp_url_saida*scin*scoutsc_redir_atualiz*scinok*scout";
   }
 ?><?php echo nmButtonOutput($this->arr_buttons, "bform_lookuplink", "nm_submit_cap('" . $this->Ini->link_form_res_categoria_menu_edit. "', '" . $Md5_Lig . "')", "nm_submit_cap('" . $this->Ini->link_form_res_categoria_menu_edit. "', '" . $Md5_Lig . "')", "fldedt_menu_res", "", "", "", "", "", "", $this->Ini->path_botoes, "", "", "", "", "");?>
<?php    echo "</span>";
?> 
<?php  }?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_menu_res_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_menu_res_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>

   <?php
   if (!isset($this->nm_new_label['opc_res']))
   {
       $this->nm_new_label['opc_res'] = "Producto Especial";
   }
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $opc_res = $this->opc_res;
   $sStyleHidden_opc_res = '';
   if (isset($this->nmgp_cmp_hidden['opc_res']) && $this->nmgp_cmp_hidden['opc_res'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['opc_res']);
       $sStyleHidden_opc_res = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_opc_res = 'display: none;';
   $sStyleReadInp_opc_res = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['opc_res']) && $this->nmgp_cmp_readonly['opc_res'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['opc_res']);
       $sStyleReadLab_opc_res = '';
       $sStyleReadInp_opc_res = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['opc_res']) && $this->nmgp_cmp_hidden['opc_res'] == 'off') { $sc_hidden_yes++; ?>
<input type=hidden name="opc_res" value="<?php echo $this->form_encode_input($this->opc_res) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>
<?php 
  if ($this->nmgp_opcao != "recarga") 
  {
      $this->opc_res_1 = explode(";", trim($this->opc_res));
  } 
  else
  {
      if (empty($this->opc_res))
      {
          $this->opc_res_1= array(); 
      } 
      else
      {
          $this->opc_res_1= $this->opc_res; 
          $this->opc_res= ""; 
          foreach ($this->opc_res_1 as $cada_opc_res)
          {
             if (!empty($opc_res))
             {
                 $this->opc_res.= ";"; 
             } 
             $this->opc_res.= $cada_opc_res; 
          } 
      } 
  } 
?> 

    <TD class="scFormDataOdd css_opc_res_line" id="hidden_field_data_opc_res" style="<?php echo $sStyleHidden_opc_res; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_opc_res_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_opc_res_label" style=""><span id="id_label_opc_res"><?php echo $this->nm_new_label['opc_res']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["opc_res"]) &&  $this->nmgp_cmp_readonly["opc_res"] == "on") { 

$opc_res_look = "";
 if (in_array("1", $this->opc_res_1))  { $opc_res_look .= "SI<br />";} 
?>
<input type="hidden" name="opc_res" value="<?php echo $this->form_encode_input($opc_res) . "\">" . $opc_res_look . ""; ?>
<?php } else { ?>

<?php

$opc_res_look = "";
 if (in_array("1", $this->opc_res_1))  { $opc_res_look .= "SI<br />";} 
?>
<span id="id_read_on_opc_res" class="css_opc_res_line" style="<?php echo $sStyleReadLab_opc_res; ?>"><?php echo $this->form_format_readonly("opc_res", $this->form_encode_input($opc_res_look)); ?></span><span id="id_read_off_opc_res" class="css_read_off_opc_res css_opc_res_line" style="<?php echo $sStyleReadInp_opc_res; ?>"><?php echo "<div id=\"idAjaxCheckbox_opc_res\" style=\"display: inline-block\" class=\"css_opc_res_line\">\r\n"; ?><TABLE cellspacing=0 cellpadding=0 border=0><TR>
  <TD class="scFormDataFontOdd css_opc_res_line"><?php $tempOptionId = "id-opt-opc_res" . $sc_seq_vert . "-1"; ?>
 <div class="sc switch">
 <input type=checkbox id="<?php echo $tempOptionId ?>" class="sc-ui-checkbox-opc_res sc-ui-checkbox-opc_res" name="opc_res[]" value="1"
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo']['Lookup_opc_res'][] = '1'; ?>
<?php  if (in_array("1", $this->opc_res_1))  { echo " checked" ;} ?> onClick="" ><span></span>
<label for="<?php echo $tempOptionId ?>">SI</label> </div>
</TD>
</TR></TABLE>
<?php echo "</div>\r\n"; ?></span><?php  }?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_opc_res_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_opc_res_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php $sStyleHidden_tipo_grup_dumb = ('' == $sStyleHidden_tipo_grup) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_tipo_grup_dumb" style="<?php echo $sStyleHidden_tipo_grup_dumb; ?>"></TD>
<?php $sStyleHidden_menu_res_dumb = ('' == $sStyleHidden_menu_res) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_menu_res_dumb" style="<?php echo $sStyleHidden_menu_res_dumb; ?>"></TD>
<?php $sStyleHidden_opc_res_dumb = ('' == $sStyleHidden_opc_res) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_opc_res_dumb" style="<?php echo $sStyleHidden_opc_res_dumb; ?>"></TD>
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
   if (!isset($this->nm_new_label['prioritario']))
   {
       $this->nm_new_label['prioritario'] = "Clasificacion";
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

    <TD class="scFormDataOdd css_prioritario_line" id="hidden_field_data_prioritario" style="<?php echo $sStyleHidden_prioritario; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_prioritario_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_prioritario_label" style=""><span id="id_label_prioritario"><?php echo $this->nm_new_label['prioritario']; ?></span></span><br>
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
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo']['Lookup_prioritario'][] = '1'; ?>
<?php  if (in_array("1", $this->prioritario_1))  { echo " checked" ;} ?> onClick="" ><span></span>
<label for="<?php echo $tempOptionId ?>">Prioritario</label> </div>
</TD>
</TR></TABLE>
<?php echo "</div>\r\n"; ?></span><?php  }?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_prioritario_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_prioritario_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>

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

    <TD class="scFormDataOdd css_estado_line" id="hidden_field_data_estado" style="<?php echo $sStyleHidden_estado; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_estado_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_estado_label" style=""><span id="id_label_estado"><?php echo $this->nm_new_label['estado']; ?></span></span><br>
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
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo']['Lookup_estado'][] = '1'; ?>
<?php  if (in_array("1", $this->estado_1))  { echo " checked" ;} ?> onClick="" ><span></span>
<label for="<?php echo $tempOptionId ?>">REFERENCIA INACTIVA</label> </div>
</TD>
</TR></TABLE>
<?php echo "</div>\r\n"; ?></span><?php  }?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_estado_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_estado_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>

    <TD class="scFormDataOdd" colspan="1" >&nbsp;</TD>




<?php if ($sc_hidden_yes > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } ?>
<?php $sStyleHidden_prioritario_dumb = ('' == $sStyleHidden_prioritario) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_prioritario_dumb" style="<?php echo $sStyleHidden_prioritario_dumb; ?>"></TD>
<?php $sStyleHidden_estado_dumb = ('' == $sStyleHidden_estado) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_estado_dumb" style="<?php echo $sStyleHidden_estado_dumb; ?>"></TD>
   </tr>
<?php $sc_hidden_no = 1; ?>
</TABLE></div><!-- bloco_f -->
   </td>
   </tr></table>
   <a name="bloco_1"></a>
   <table width="100%" height="100%" cellpadding="0" cellspacing=0><tr valign="top"><td width="100%" height="">
<div id="div_hidden_bloco_1"><!-- bloco_c -->
<TABLE align="center" id="hidden_bloco_1" class="scFormTable<?php echo $this->classes_100perc_fields['table'] ?>" width="100%" style="height: 100%;">   <tr>


    <TD colspan="3" height="20" class="scFormBlock">
     <TABLE style="padding: 0px; spacing: 0px; border-width: 0px;" width="100%" height="100%">
      <TR>
       <TD align="" valign="" class="scFormBlockFont"><?php if ('' != $this->Ini->Block_img_exp && '' != $this->Ini->Block_img_col && !$this->Ini->Export_img_zip) { echo "<table style=\"border-collapse: collapse; height: 100%; width: 100%\"><tr><td style=\"vertical-align: middle; border-width: 0px; padding: 0px 2px 0px 0px\"><img id=\"SC_blk_pdf1\" src=\"" . $this->Ini->path_icones . "/" . $this->Ini->Block_img_col . "\" style=\"border: 0px; float: left\" class=\"sc-ui-block-control\"></td><td style=\"border-width: 0px; padding: 0px; width: 100%;\" class=\"scFormBlockAlign\">"; } ?>Clasificacion<?php if ('' != $this->Ini->Block_img_exp && '' != $this->Ini->Block_img_col && !$this->Ini->Export_img_zip) { echo "</td></tr></table>"; } ?></TD>
       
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

    <TD class="scFormDataOdd css_referencia_anter_line" id="hidden_field_data_referencia_anter" style="<?php echo $sStyleHidden_referencia_anter; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_referencia_anter_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_referencia_anter_label" style=""><span id="id_label_referencia_anter"><?php echo $this->nm_new_label['referencia_anter']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["referencia_anter"]) &&  $this->nmgp_cmp_readonly["referencia_anter"] == "on") { 

 ?>
<input type="hidden" name="referencia_anter" value="<?php echo $this->form_encode_input($referencia_anter) . "\">" . $referencia_anter . ""; ?>
<?php } else { ?>
<span id="id_read_on_referencia_anter" class="sc-ui-readonly-referencia_anter css_referencia_anter_line" style="<?php echo $sStyleReadLab_referencia_anter; ?>"><?php echo $this->form_format_readonly("referencia_anter", $this->form_encode_input($this->referencia_anter)); ?></span><span id="id_read_off_referencia_anter" class="css_read_off_referencia_anter<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_referencia_anter; ?>">
 <input class="sc-js-input scFormObjectOdd css_referencia_anter_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_referencia_anter" type=text name="referencia_anter" value="<?php echo $this->form_encode_input($referencia_anter) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=10"; } ?> maxlength=45 alt="{datatype: 'text', maxLength: 45, allowedChars: '<?php echo $this->allowedCharsCharset("") ?>', lettersCase: '', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_referencia_anter_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_referencia_anter_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>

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

    <TD class="scFormDataOdd css_nombre_line" id="hidden_field_data_nombre" style="<?php echo $sStyleHidden_nombre; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_nombre_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_nombre_label" style=""><span id="id_label_nombre"><?php echo $this->nm_new_label['nombre']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["nombre"]) &&  $this->nmgp_cmp_readonly["nombre"] == "on") { 

 ?>
<input type="hidden" name="nombre" value="<?php echo $this->form_encode_input($nombre) . "\">" . $nombre . ""; ?>
<?php } else { ?>
<span id="id_read_on_nombre" class="sc-ui-readonly-nombre css_nombre_line" style="<?php echo $sStyleReadLab_nombre; ?>"><?php echo $this->form_format_readonly("nombre", $this->form_encode_input($this->nombre)); ?></span><span id="id_read_off_nombre" class="css_read_off_nombre<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_nombre; ?>">
 <input class="sc-js-input scFormObjectOdd css_nombre_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_nombre" type=text name="nombre" value="<?php echo $this->form_encode_input($nombre) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=45"; } ?> maxlength=255 alt="{datatype: 'text', maxLength: 255, allowedChars: '<?php echo $this->allowedCharsCharset("") ?>', lettersCase: 'upper', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_nombre_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_nombre_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>

   <?php
   if (!isset($this->nm_new_label['unidad']))
   {
       $this->nm_new_label['unidad'] = "Unidad";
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

    <TD class="scFormDataOdd css_unidad_line" id="hidden_field_data_unidad" style="<?php echo $sStyleHidden_unidad; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_unidad_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_unidad_label" style=""><span id="id_label_unidad"><?php echo $this->nm_new_label['unidad']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["unidad"]) &&  $this->nmgp_cmp_readonly["unidad"] == "on") { 
 
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo']['Lookup_unidad']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo']['Lookup_unidad'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo']['Lookup_unidad']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo']['Lookup_unidad'] = array(); 
}
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo']['Lookup_unidad']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo']['Lookup_unidad'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo']['Lookup_unidad']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo']['Lookup_unidad'] = array(); 
    }

   $old_value_fecha = $this->fecha;
   $old_value_peso = $this->peso;
   $old_value_ultimo_costo = $this->ultimo_costo;
   $old_value_cantidad = $this->cantidad;
   $old_value_centrocost = $this->centrocost;
   $old_value_inc_valor = $this->inc_valor;
   $old_value_inc_porcentaje = $this->inc_porcentaje;
   $old_value_sobretasa = $this->sobretasa;
   $old_value_tipo_atributo = $this->tipo_atributo;
   $old_value_color_aux = $this->color_aux;
   $old_value_caracteristica_cotizacion = $this->caracteristica_cotizacion;
   $this->nm_tira_formatacao();
   $this->nm_converte_datas(false);


   $unformatted_value_fecha = $this->fecha;
   $unformatted_value_peso = $this->peso;
   $unformatted_value_ultimo_costo = $this->ultimo_costo;
   $unformatted_value_cantidad = $this->cantidad;
   $unformatted_value_centrocost = $this->centrocost;
   $unformatted_value_inc_valor = $this->inc_valor;
   $unformatted_value_inc_porcentaje = $this->inc_porcentaje;
   $unformatted_value_sobretasa = $this->sobretasa;
   $unformatted_value_tipo_atributo = $this->tipo_atributo;
   $unformatted_value_color_aux = $this->color_aux;
   $unformatted_value_caracteristica_cotizacion = $this->caracteristica_cotizacion;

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
   $video_val_str = "''";
   if (!empty($this->video))
   {
       if (is_array($this->video))
       {
           $Tmp_array = $this->video;
       }
       else
       {
           $Tmp_array = explode(";", $this->video);
       }
       $video_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $video_val_str)
          {
             $video_val_str .= ", ";
          }
          $video_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $opc_res_val_str = "";
   if (!empty($this->opc_res))
   {
       if (is_array($this->opc_res))
       {
           $Tmp_array = $this->opc_res;
       }
       else
       {
           $Tmp_array = explode(";", $this->opc_res);
       }
       $opc_res_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $opc_res_val_str)
          {
             $opc_res_val_str .= ", ";
          }
          $opc_res_val_str .= $Tmp_val_cmp;
       }
   }
   $nm_comando = "SELECT id, CONCAT(descripcion, \" (\", nemonico,\")\")  FROM medidas  ORDER BY descripcion";

   $this->fecha = $old_value_fecha;
   $this->peso = $old_value_peso;
   $this->ultimo_costo = $old_value_ultimo_costo;
   $this->cantidad = $old_value_cantidad;
   $this->centrocost = $old_value_centrocost;
   $this->inc_valor = $old_value_inc_valor;
   $this->inc_porcentaje = $old_value_inc_porcentaje;
   $this->sobretasa = $old_value_sobretasa;
   $this->tipo_atributo = $old_value_tipo_atributo;
   $this->color_aux = $old_value_color_aux;
   $this->caracteristica_cotizacion = $old_value_caracteristica_cotizacion;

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
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo']['Lookup_unidad'][] = $rs->fields[0];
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
   $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo']['Lookup_unidad'][] = ''; 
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
       $Parms_Lig  = "nm_evt_ret_edit*scindo_ajax_form_res_insumo_lkpedt_refresh_unidad*scoutnmgp_url_saida*scinmodal*scoutnmgp_outra_jan*scintrue*scoutsc_redir_atualiz*scinok*scout";
       $Md5_Lig    = "@SC_par@" . $this->form_encode_input($this->Ini->sc_page) . "@SC_par@form_res_insumo@SC_par@" . md5($Parms_Lig);
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo']['Lig_Md5'][md5($Parms_Lig)] = $Parms_Lig;
   } else {
       $Md5_Lig  = "nm_evt_ret_edit*scindo_ajax_form_res_insumo_lkpedt_refresh_unidad*scoutnmgp_url_saida*scinmodal*scoutnmgp_outra_jan*scintrue*scoutsc_redir_atualiz*scinok*scout";
   }
 ?><?php echo nmButtonOutput($this->arr_buttons, "bform_lookuplink", "", "", "fldedt_unidad", "", "", "", "", "", "", $this->Ini->path_botoes, "", "", "thickbox", "" . $this->Ini->link_form_unidades_edit . "?script_case_init=" . $this->Ini->sc_page . "&nmgp_parms=" . $Md5_Lig . "&SC_lig_apl_orig=form_res_insumo&KeepThis=true&TB_iframe=true&height=680&width=700&modal=true", "");?>
<?php    echo "</span>";
?> 
<?php  }?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_unidad_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_unidad_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php $sStyleHidden_referencia_anter_dumb = ('' == $sStyleHidden_referencia_anter) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_referencia_anter_dumb" style="<?php echo $sStyleHidden_referencia_anter_dumb; ?>"></TD>
<?php $sStyleHidden_nombre_dumb = ('' == $sStyleHidden_nombre) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_nombre_dumb" style="<?php echo $sStyleHidden_nombre_dumb; ?>"></TD>
<?php $sStyleHidden_unidad_dumb = ('' == $sStyleHidden_unidad) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_unidad_dumb" style="<?php echo $sStyleHidden_unidad_dumb; ?>"></TD>
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
   if (!isset($this->nm_new_label['categoria']))
   {
       $this->nm_new_label['categoria'] = "Categoría";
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

    <TD class="scFormDataOdd css_categoria_line" id="hidden_field_data_categoria" style="<?php echo $sStyleHidden_categoria; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_categoria_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_categoria_label" style=""><span id="id_label_categoria"><?php echo $this->nm_new_label['categoria']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["categoria"]) &&  $this->nmgp_cmp_readonly["categoria"] == "on") { 
 
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo']['Lookup_categoria']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo']['Lookup_categoria'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo']['Lookup_categoria']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo']['Lookup_categoria'] = array(); 
}
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo']['Lookup_categoria']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo']['Lookup_categoria'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo']['Lookup_categoria']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo']['Lookup_categoria'] = array(); 
    }

   $old_value_fecha = $this->fecha;
   $old_value_peso = $this->peso;
   $old_value_ultimo_costo = $this->ultimo_costo;
   $old_value_cantidad = $this->cantidad;
   $old_value_centrocost = $this->centrocost;
   $old_value_inc_valor = $this->inc_valor;
   $old_value_inc_porcentaje = $this->inc_porcentaje;
   $old_value_sobretasa = $this->sobretasa;
   $old_value_tipo_atributo = $this->tipo_atributo;
   $old_value_color_aux = $this->color_aux;
   $old_value_caracteristica_cotizacion = $this->caracteristica_cotizacion;
   $this->nm_tira_formatacao();
   $this->nm_converte_datas(false);


   $unformatted_value_fecha = $this->fecha;
   $unformatted_value_peso = $this->peso;
   $unformatted_value_ultimo_costo = $this->ultimo_costo;
   $unformatted_value_cantidad = $this->cantidad;
   $unformatted_value_centrocost = $this->centrocost;
   $unformatted_value_inc_valor = $this->inc_valor;
   $unformatted_value_inc_porcentaje = $this->inc_porcentaje;
   $unformatted_value_sobretasa = $this->sobretasa;
   $unformatted_value_tipo_atributo = $this->tipo_atributo;
   $unformatted_value_color_aux = $this->color_aux;
   $unformatted_value_caracteristica_cotizacion = $this->caracteristica_cotizacion;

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
   $video_val_str = "''";
   if (!empty($this->video))
   {
       if (is_array($this->video))
       {
           $Tmp_array = $this->video;
       }
       else
       {
           $Tmp_array = explode(";", $this->video);
       }
       $video_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $video_val_str)
          {
             $video_val_str .= ", ";
          }
          $video_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $opc_res_val_str = "";
   if (!empty($this->opc_res))
   {
       if (is_array($this->opc_res))
       {
           $Tmp_array = $this->opc_res;
       }
       else
       {
           $Tmp_array = explode(";", $this->opc_res);
       }
       $opc_res_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $opc_res_val_str)
          {
             $opc_res_val_str .= ", ";
          }
          $opc_res_val_str .= $Tmp_val_cmp;
       }
   }
   $nm_comando = "SELECT idgrupocat, nombre  FROM grupo_categoria  ORDER BY nombre";

   $this->fecha = $old_value_fecha;
   $this->peso = $old_value_peso;
   $this->ultimo_costo = $old_value_ultimo_costo;
   $this->cantidad = $old_value_cantidad;
   $this->centrocost = $old_value_centrocost;
   $this->inc_valor = $old_value_inc_valor;
   $this->inc_porcentaje = $old_value_inc_porcentaje;
   $this->sobretasa = $old_value_sobretasa;
   $this->tipo_atributo = $old_value_tipo_atributo;
   $this->color_aux = $old_value_color_aux;
   $this->caracteristica_cotizacion = $old_value_caracteristica_cotizacion;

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
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo']['Lookup_categoria'][] = $rs->fields[0];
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
   $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo']['Lookup_categoria'][] = ''; 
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
       $Parms_Lig  = "nm_evt_ret_edit*scindo_ajax_form_res_insumo_lkpedt_refresh_categoria*scoutnmgp_url_saida*scin*scoutsc_redir_atualiz*scinok*scout";
       $Md5_Lig    = "@SC_par@" . $this->form_encode_input($this->Ini->sc_page) . "@SC_par@form_res_insumo@SC_par@" . md5($Parms_Lig);
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo']['Lig_Md5'][md5($Parms_Lig)] = $Parms_Lig;
   } else {
       $Md5_Lig  = "nm_evt_ret_edit*scindo_ajax_form_res_insumo_lkpedt_refresh_categoria*scoutnmgp_url_saida*scin*scoutsc_redir_atualiz*scinok*scout";
   }
 ?><?php echo nmButtonOutput($this->arr_buttons, "bform_lookuplink", "nm_submit_cap('" . $this->Ini->link_form_grupo_categoria_edit. "', '" . $Md5_Lig . "')", "nm_submit_cap('" . $this->Ini->link_form_grupo_categoria_edit. "', '" . $Md5_Lig . "')", "fldedt_categoria", "", "", "", "", "", "", $this->Ini->path_botoes, "", "", "", "", "");?>
<?php    echo "</span>";
?> 
<?php  }?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_categoria_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_categoria_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>

   <?php
   if (!isset($this->nm_new_label['subgrupo']))
   {
       $this->nm_new_label['subgrupo'] = "Subcategoría";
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

    <TD class="scFormDataOdd css_subgrupo_line" id="hidden_field_data_subgrupo" style="<?php echo $sStyleHidden_subgrupo; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_subgrupo_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_subgrupo_label" style=""><span id="id_label_subgrupo"><?php echo $this->nm_new_label['subgrupo']; ?></span><?php if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo']['php_cmp_required']['subgrupo']) || $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo']['php_cmp_required']['subgrupo'] == "on") { ?> <span class="scFormRequiredOdd">*</span> <?php }?></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["subgrupo"]) &&  $this->nmgp_cmp_readonly["subgrupo"] == "on") { 
 
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo']['Lookup_subgrupo']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo']['Lookup_subgrupo'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo']['Lookup_subgrupo']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo']['Lookup_subgrupo'] = array(); 
}
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo']['Lookup_subgrupo']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo']['Lookup_subgrupo'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo']['Lookup_subgrupo']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo']['Lookup_subgrupo'] = array(); 
    }

   $old_value_fecha = $this->fecha;
   $old_value_peso = $this->peso;
   $old_value_ultimo_costo = $this->ultimo_costo;
   $old_value_cantidad = $this->cantidad;
   $old_value_centrocost = $this->centrocost;
   $old_value_inc_valor = $this->inc_valor;
   $old_value_inc_porcentaje = $this->inc_porcentaje;
   $old_value_sobretasa = $this->sobretasa;
   $old_value_tipo_atributo = $this->tipo_atributo;
   $old_value_color_aux = $this->color_aux;
   $old_value_caracteristica_cotizacion = $this->caracteristica_cotizacion;
   $this->nm_tira_formatacao();
   $this->nm_converte_datas(false);


   $unformatted_value_fecha = $this->fecha;
   $unformatted_value_peso = $this->peso;
   $unformatted_value_ultimo_costo = $this->ultimo_costo;
   $unformatted_value_cantidad = $this->cantidad;
   $unformatted_value_centrocost = $this->centrocost;
   $unformatted_value_inc_valor = $this->inc_valor;
   $unformatted_value_inc_porcentaje = $this->inc_porcentaje;
   $unformatted_value_sobretasa = $this->sobretasa;
   $unformatted_value_tipo_atributo = $this->tipo_atributo;
   $unformatted_value_color_aux = $this->color_aux;
   $unformatted_value_caracteristica_cotizacion = $this->caracteristica_cotizacion;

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
   $video_val_str = "''";
   if (!empty($this->video))
   {
       if (is_array($this->video))
       {
           $Tmp_array = $this->video;
       }
       else
       {
           $Tmp_array = explode(";", $this->video);
       }
       $video_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $video_val_str)
          {
             $video_val_str .= ", ";
          }
          $video_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $opc_res_val_str = "";
   if (!empty($this->opc_res))
   {
       if (is_array($this->opc_res))
       {
           $Tmp_array = $this->opc_res;
       }
       else
       {
           $Tmp_array = explode(";", $this->opc_res);
       }
       $opc_res_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $opc_res_val_str)
          {
             $opc_res_val_str .= ", ";
          }
          $opc_res_val_str .= $Tmp_val_cmp;
       }
   }
   $nm_comando = "SELECT idsubgrupo, nombre  FROM subgrupo  ORDER BY nombre";

   $this->fecha = $old_value_fecha;
   $this->peso = $old_value_peso;
   $this->ultimo_costo = $old_value_ultimo_costo;
   $this->cantidad = $old_value_cantidad;
   $this->centrocost = $old_value_centrocost;
   $this->inc_valor = $old_value_inc_valor;
   $this->inc_porcentaje = $old_value_inc_porcentaje;
   $this->sobretasa = $old_value_sobretasa;
   $this->tipo_atributo = $old_value_tipo_atributo;
   $this->color_aux = $old_value_color_aux;
   $this->caracteristica_cotizacion = $old_value_caracteristica_cotizacion;

   $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_comando;
   $_SESSION['scriptcase']['sc_sql_ult_conexao'] = '';
   if ($nm_comando != "" && $rs = $this->Db->Execute($nm_comando))
   {
       while (!$rs->EOF) 
       { 
              $rs->fields[0] = str_replace(',', '.', $rs->fields[0]);
              $rs->fields[0] = (strpos(strtolower($rs->fields[0]), "e")) ? (float)$rs->fields[0] : $rs->fields[0];
              $rs->fields[0] = (string)$rs->fields[0];
              $nmgp_def_dados .= $rs->fields[0] . " - " . $rs->fields[1] . "?#?" ; 
              $nmgp_def_dados .= $rs->fields[0] . "?#?N?@?" ; 
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo']['Lookup_subgrupo'][] = $rs->fields[0];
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
   $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo']['Lookup_subgrupo'][] = ''; 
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
       $Parms_Lig  = "nm_evt_ret_edit*scindo_ajax_form_res_insumo_lkpedt_refresh_subgrupo*scoutnmgp_url_saida*scinmodal*scoutnmgp_outra_jan*scintrue*scoutsc_redir_atualiz*scinok*scout";
       $Md5_Lig    = "@SC_par@" . $this->form_encode_input($this->Ini->sc_page) . "@SC_par@form_res_insumo@SC_par@" . md5($Parms_Lig);
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo']['Lig_Md5'][md5($Parms_Lig)] = $Parms_Lig;
   } else {
       $Md5_Lig  = "nm_evt_ret_edit*scindo_ajax_form_res_insumo_lkpedt_refresh_subgrupo*scoutnmgp_url_saida*scinmodal*scoutnmgp_outra_jan*scintrue*scoutsc_redir_atualiz*scinok*scout";
   }
 ?><?php echo nmButtonOutput($this->arr_buttons, "bform_lookuplink", "", "", "fldedt_subgrupo", "", "", "", "", "", "", $this->Ini->path_botoes, "", "", "thickbox", "" . $this->Ini->link_form_subgrupo_edit . "?script_case_init=" . $this->Ini->sc_page . "&nmgp_parms=" . $Md5_Lig . "&SC_lig_apl_orig=form_res_insumo&KeepThis=true&TB_iframe=true&height=550&width=850&modal=true", "");?>
<?php    echo "</span>";
?> 
<?php  }?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_subgrupo_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_subgrupo_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>

   <?php
    if (!isset($this->nm_new_label['peso']))
    {
        $this->nm_new_label['peso'] = "Peso (Gramos)";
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

    <TD class="scFormDataOdd css_peso_line" id="hidden_field_data_peso" style="<?php echo $sStyleHidden_peso; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_peso_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_peso_label" style=""><span id="id_label_peso"><?php echo $this->nm_new_label['peso']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["peso"]) &&  $this->nmgp_cmp_readonly["peso"] == "on") { 

 ?>
<input type="hidden" name="peso" value="<?php echo $this->form_encode_input($peso) . "\">" . $peso . ""; ?>
<?php } else { ?>
<span id="id_read_on_peso" class="sc-ui-readonly-peso css_peso_line" style="<?php echo $sStyleReadLab_peso; ?>"><?php echo $this->form_format_readonly("peso", $this->form_encode_input($this->peso)); ?></span><span id="id_read_off_peso" class="css_read_off_peso<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_peso; ?>">
 <input class="sc-js-input scFormObjectOdd css_peso_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_peso" type=text name="peso" value="<?php echo $this->form_encode_input($peso) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=8"; } ?> alt="{datatype: 'integer', maxLength: 12, thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['peso']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['peso']['symbol_fmt']; ?>, allowNegative: false, onlyNegative: false, negativePos: <?php echo (4 == $this->field_config['peso']['format_neg'] ? "'suffix'" : "'prefix'") ?>, alignment: 'left', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_peso_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_peso_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php $sStyleHidden_categoria_dumb = ('' == $sStyleHidden_categoria) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_categoria_dumb" style="<?php echo $sStyleHidden_categoria_dumb; ?>"></TD>
<?php $sStyleHidden_subgrupo_dumb = ('' == $sStyleHidden_subgrupo) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_subgrupo_dumb" style="<?php echo $sStyleHidden_subgrupo_dumb; ?>"></TD>
<?php $sStyleHidden_peso_dumb = ('' == $sStyleHidden_peso) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_peso_dumb" style="<?php echo $sStyleHidden_peso_dumb; ?>"></TD>
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>
<?php
           if ('novo' != $this->nmgp_opcao && !isset($this->nmgp_cmp_readonly['video']))
           {
               $this->nmgp_cmp_readonly['video'] = 'on';
           }
?>


   <?php
    if (!isset($this->nm_new_label['ultimo_costo']))
    {
        $this->nm_new_label['ultimo_costo'] = "Ultimo Costo";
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

    <TD class="scFormDataOdd css_ultimo_costo_line" id="hidden_field_data_ultimo_costo" style="<?php echo $sStyleHidden_ultimo_costo; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_ultimo_costo_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_ultimo_costo_label" style=""><span id="id_label_ultimo_costo"><?php echo $this->nm_new_label['ultimo_costo']; ?></span></span><br><input type="hidden" name="ultimo_costo" value="<?php echo $this->form_encode_input($ultimo_costo); ?>"><span id="id_ajax_label_ultimo_costo"><?php echo nl2br($ultimo_costo); ?></span>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_ultimo_costo_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_ultimo_costo_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>

   <?php
    if (!isset($this->nm_new_label['cantidad']))
    {
        $this->nm_new_label['cantidad'] = "Cantidad Existente";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $cantidad = $this->cantidad;
   $sStyleHidden_cantidad = '';
   if (isset($this->nmgp_cmp_hidden['cantidad']) && $this->nmgp_cmp_hidden['cantidad'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['cantidad']);
       $sStyleHidden_cantidad = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_cantidad = 'display: none;';
   $sStyleReadInp_cantidad = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['cantidad']) && $this->nmgp_cmp_readonly['cantidad'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['cantidad']);
       $sStyleReadLab_cantidad = '';
       $sStyleReadInp_cantidad = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['cantidad']) && $this->nmgp_cmp_hidden['cantidad'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="cantidad" value="<?php echo $this->form_encode_input($cantidad) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_cantidad_line" id="hidden_field_data_cantidad" style="<?php echo $sStyleHidden_cantidad; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_cantidad_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_cantidad_label" style=""><span id="id_label_cantidad"><?php echo $this->nm_new_label['cantidad']; ?></span></span><br><input type="hidden" name="cantidad" value="<?php echo $this->form_encode_input($cantidad); ?>"><span id="id_ajax_label_cantidad"><?php echo nl2br($cantidad); ?></span>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_cantidad_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_cantidad_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>

   <?php
   if (!isset($this->nm_new_label['video']))
   {
       $this->nm_new_label['video'] = "¿Producto en E-Commerce?";
   }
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
   if (/*($this->nmgp_opcao != "novo" && $this->nmgp_opc_ant != "incluir") || */(isset($this->nmgp_cmp_readonly["video"]) &&  $this->nmgp_cmp_readonly["video"] == "on"))
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['video']);
       $sStyleReadLab_video = '';
       $sStyleReadInp_video = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['video']) && $this->nmgp_cmp_hidden['video'] == 'off') { $sc_hidden_yes++; ?>
<input type=hidden name="video" value="<?php echo $this->form_encode_input($this->video) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>
<?php 
  if ($this->nmgp_opcao != "recarga") 
  {
      $this->video_1 = explode(";", trim($this->video));
  } 
  else
  {
      if (empty($this->video))
      {
          $this->video_1= array(); 
      } 
      else
      {
          $this->video_1= $this->video; 
          $this->video= ""; 
          foreach ($this->video_1 as $cada_video)
          {
             if (!empty($video))
             {
                 $this->video.= ";"; 
             } 
             $this->video.= $cada_video; 
          } 
      } 
  } 
?> 

    <TD class="scFormDataOdd css_video_line" id="hidden_field_data_video" style="<?php echo $sStyleHidden_video; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_video_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_video_label" style=""><span id="id_label_video"><?php echo $this->nm_new_label['video']; ?></span></span><br>
<?php if ($bTestReadOnly && ($this->nmgp_opcao != "novo" && $this->nmgp_opc_ant != "incluir") || (isset($this->nmgp_cmp_readonly["video"]) &&  $this->nmgp_cmp_readonly["video"] == "on")) { 

$video_look = "";
 if (in_array("1", $this->video_1))  { $video_look .= "SI<br />";} 
?>
<input type="hidden" name="video" value="<?php echo $this->form_encode_input($video) . "\"><span id=\"id_ajax_label_video\">" . $video_look . "</span>"; ?>
<?php } else { ?>

<?php

$video_look = "";
 if (in_array("1", $this->video_1))  { $video_look .= "SI<br />";} 
?>
<span id="id_read_on_video" class="css_video_line" style="<?php echo $sStyleReadLab_video; ?>"><?php echo $this->form_format_readonly("video", $this->form_encode_input($video_look)); ?></span><span id="id_read_off_video" class="css_read_off_video css_video_line" style="<?php echo $sStyleReadInp_video; ?>"><?php echo "<div id=\"idAjaxCheckbox_video\" style=\"display: inline-block\" class=\"css_video_line\">\r\n"; ?><TABLE cellspacing=0 cellpadding=0 border=0><TR>
  <TD class="scFormDataFontOdd css_video_line"><?php $tempOptionId = "id-opt-video" . $sc_seq_vert . "-1"; ?>
 <div class="sc switch">
 <input type=checkbox id="<?php echo $tempOptionId ?>" class="sc-ui-checkbox-video sc-ui-checkbox-video" name="video[]" value="1"
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo']['Lookup_video'][] = '1'; ?>
<?php  if (in_array("1", $this->video_1))  { echo " checked" ;} ?> onClick="" ><span></span>
<label for="<?php echo $tempOptionId ?>">SI</label> </div>
</TD>
</TR></TABLE>
<?php echo "</div>\r\n"; ?></span><?php  }?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_video_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_video_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php $sStyleHidden_ultimo_costo_dumb = ('' == $sStyleHidden_ultimo_costo) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_ultimo_costo_dumb" style="<?php echo $sStyleHidden_ultimo_costo_dumb; ?>"></TD>
<?php $sStyleHidden_cantidad_dumb = ('' == $sStyleHidden_cantidad) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_cantidad_dumb" style="<?php echo $sStyleHidden_cantidad_dumb; ?>"></TD>
<?php $sStyleHidden_video_dumb = ('' == $sStyleHidden_video) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_video_dumb" style="<?php echo $sStyleHidden_video_dumb; ?>"></TD>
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

    <TD class="scFormDataOdd css_centrocost_line" id="hidden_field_data_centrocost" style="<?php echo $sStyleHidden_centrocost; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_centrocost_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_centrocost_label" style=""><span id="id_label_centrocost"><?php echo $this->nm_new_label['centrocost']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["centrocost"]) &&  $this->nmgp_cmp_readonly["centrocost"] == "on") { 

 ?>
<input type="hidden" name="centrocost" value="<?php echo $this->form_encode_input($centrocost) . "\">" . $centrocost . ""; ?>
<?php } else { ?>
<span id="id_read_on_centrocost" class="sc-ui-readonly-centrocost css_centrocost_line" style="<?php echo $sStyleReadLab_centrocost; ?>"><?php echo $this->form_format_readonly("centrocost", $this->form_encode_input($this->centrocost)); ?></span><span id="id_read_off_centrocost" class="css_read_off_centrocost<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_centrocost; ?>">
 <input class="sc-js-input scFormObjectOdd css_centrocost_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_centrocost" type=text name="centrocost" value="<?php echo $this->form_encode_input($centrocost) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=11"; } ?> alt="{datatype: 'integer', maxLength: 11, thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['centrocost']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['centrocost']['symbol_fmt']; ?>, allowNegative: false, onlyNegative: false, negativePos: <?php echo (4 == $this->field_config['centrocost']['format_neg'] ? "'suffix'" : "'prefix'") ?>, alignment: 'left', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_centrocost_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_centrocost_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>

    <TD class="scFormDataOdd" colspan="2" >&nbsp;</TD>




<?php if ($sc_hidden_yes > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } ?>
<?php $sStyleHidden_centrocost_dumb = ('' == $sStyleHidden_centrocost) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_centrocost_dumb" style="<?php echo $sStyleHidden_centrocost_dumb; ?>"></TD>
   </tr>
<?php $sc_hidden_no = 1; ?>
</TABLE></div><!-- bloco_f -->
   </td>
   </tr></table>
   <a name="bloco_2"></a>
   <table width="100%" height="100%" cellpadding="0" cellspacing=0><tr valign="top"><td width="100%" height="">
<div id="div_hidden_bloco_2"><!-- bloco_c -->
<TABLE align="center" id="hidden_bloco_2" class="scFormTable<?php echo $this->classes_100perc_fields['table'] ?>" width="100%" style="height: 100%;">   <tr>


    <TD colspan="8" height="20" class="scFormBlock">
     <TABLE style="padding: 0px; spacing: 0px; border-width: 0px;" width="100%" height="100%">
      <TR>
       <TD align="" valign="" class="scFormBlockFont"><?php if ('' != $this->Ini->Block_img_exp && '' != $this->Ini->Block_img_col && !$this->Ini->Export_img_zip) { echo "<table style=\"border-collapse: collapse; height: 100%; width: 100%\"><tr><td style=\"vertical-align: middle; border-width: 0px; padding: 0px 2px 0px 0px\"><img id=\"SC_blk_pdf2\" src=\"" . $this->Ini->path_icones . "/" . $this->Ini->Block_img_col . "\" style=\"border: 0px; float: left\" class=\"sc-ui-block-control\"></td><td style=\"border-width: 0px; padding: 0px; width: 100%;\" class=\"scFormBlockAlign\">"; } ?>Grupo contable / Impuestos<?php if ('' != $this->Ini->Block_img_exp && '' != $this->Ini->Block_img_col && !$this->Ini->Export_img_zip) { echo "</td></tr></table>"; } ?></TD>
       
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

    <TD class="scFormLabelOdd scUiLabelWidthFix css_grupo_label" id="hidden_field_label_grupo" style="<?php echo $sStyleHidden_grupo; ?>"><span id="id_label_grupo"><?php echo $this->nm_new_label['grupo']; ?></span><?php if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo']['php_cmp_required']['grupo']) || $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo']['php_cmp_required']['grupo'] == "on") { ?> <span class="scFormRequiredOdd">*</span> <?php }?></TD>
    <TD class="scFormDataOdd css_grupo_line" id="hidden_field_data_grupo" style="<?php echo $sStyleHidden_grupo; ?>vertical-align: top;"><table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_grupo_line" style="vertical-align: top;padding: 0px">
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["grupo"]) &&  $this->nmgp_cmp_readonly["grupo"] == "on") { 
 
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo']['Lookup_grupo']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo']['Lookup_grupo'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo']['Lookup_grupo']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo']['Lookup_grupo'] = array(); 
}
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo']['Lookup_grupo']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo']['Lookup_grupo'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo']['Lookup_grupo']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo']['Lookup_grupo'] = array(); 
    }

   $old_value_fecha = $this->fecha;
   $old_value_peso = $this->peso;
   $old_value_ultimo_costo = $this->ultimo_costo;
   $old_value_cantidad = $this->cantidad;
   $old_value_centrocost = $this->centrocost;
   $old_value_inc_valor = $this->inc_valor;
   $old_value_inc_porcentaje = $this->inc_porcentaje;
   $old_value_sobretasa = $this->sobretasa;
   $old_value_tipo_atributo = $this->tipo_atributo;
   $old_value_color_aux = $this->color_aux;
   $old_value_caracteristica_cotizacion = $this->caracteristica_cotizacion;
   $this->nm_tira_formatacao();
   $this->nm_converte_datas(false);


   $unformatted_value_fecha = $this->fecha;
   $unformatted_value_peso = $this->peso;
   $unformatted_value_ultimo_costo = $this->ultimo_costo;
   $unformatted_value_cantidad = $this->cantidad;
   $unformatted_value_centrocost = $this->centrocost;
   $unformatted_value_inc_valor = $this->inc_valor;
   $unformatted_value_inc_porcentaje = $this->inc_porcentaje;
   $unformatted_value_sobretasa = $this->sobretasa;
   $unformatted_value_tipo_atributo = $this->tipo_atributo;
   $unformatted_value_color_aux = $this->color_aux;
   $unformatted_value_caracteristica_cotizacion = $this->caracteristica_cotizacion;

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
   $video_val_str = "''";
   if (!empty($this->video))
   {
       if (is_array($this->video))
       {
           $Tmp_array = $this->video;
       }
       else
       {
           $Tmp_array = explode(";", $this->video);
       }
       $video_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $video_val_str)
          {
             $video_val_str .= ", ";
          }
          $video_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $opc_res_val_str = "";
   if (!empty($this->opc_res))
   {
       if (is_array($this->opc_res))
       {
           $Tmp_array = $this->opc_res;
       }
       else
       {
           $Tmp_array = explode(";", $this->opc_res);
       }
       $opc_res_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $opc_res_val_str)
          {
             $opc_res_val_str .= ", ";
          }
          $opc_res_val_str .= $Tmp_val_cmp;
       }
   }
   $nm_comando = "SELECT idgrupo, concat(nombre,' - ','Cod ',idgrupo)  FROM grupo where 1 " . $_SESSION['consulgr'] . " ORDER BY nombre";

   $this->fecha = $old_value_fecha;
   $this->peso = $old_value_peso;
   $this->ultimo_costo = $old_value_ultimo_costo;
   $this->cantidad = $old_value_cantidad;
   $this->centrocost = $old_value_centrocost;
   $this->inc_valor = $old_value_inc_valor;
   $this->inc_porcentaje = $old_value_inc_porcentaje;
   $this->sobretasa = $old_value_sobretasa;
   $this->tipo_atributo = $old_value_tipo_atributo;
   $this->color_aux = $old_value_color_aux;
   $this->caracteristica_cotizacion = $old_value_caracteristica_cotizacion;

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
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo']['Lookup_grupo'][] = $rs->fields[0];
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
   $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo']['Lookup_grupo'][] = ''; 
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
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_grupo_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_grupo_text"></span></td></tr></table></td></tr></table></TD>
   <?php }?>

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

    <TD class="scFormLabelOdd scUiLabelWidthFix css_inc_valor_label" id="hidden_field_label_inc_valor" style="<?php echo $sStyleHidden_inc_valor; ?>"><span id="id_label_inc_valor"><?php echo $this->nm_new_label['inc_valor']; ?></span></TD>
    <TD class="scFormDataOdd css_inc_valor_line" id="hidden_field_data_inc_valor" style="<?php echo $sStyleHidden_inc_valor; ?>vertical-align: top;"><table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_inc_valor_line" style="vertical-align: top;padding: 0px">
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["inc_valor"]) &&  $this->nmgp_cmp_readonly["inc_valor"] == "on") { 

 ?>
<input type="hidden" name="inc_valor" value="<?php echo $this->form_encode_input($inc_valor) . "\">" . $inc_valor . ""; ?>
<?php } else { ?>
<span id="id_read_on_inc_valor" class="sc-ui-readonly-inc_valor css_inc_valor_line" style="<?php echo $sStyleReadLab_inc_valor; ?>"><?php echo $this->form_format_readonly("inc_valor", $this->form_encode_input($this->inc_valor)); ?></span><span id="id_read_off_inc_valor" class="css_read_off_inc_valor<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_inc_valor; ?>">
 <input class="sc-js-input scFormObjectOdd css_inc_valor_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_inc_valor" type=text name="inc_valor" value="<?php echo $this->form_encode_input($inc_valor) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=20"; } ?> alt="{datatype: 'decimal', maxLength: 20, precision: 2, decimalSep: '<?php echo str_replace("'", "\'", $this->field_config['inc_valor']['symbol_dec']); ?>', thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['inc_valor']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['inc_valor']['symbol_fmt']; ?>, manualDecimals: false, allowNegative: false, onlyNegative: false, negativePos: <?php echo (4 == $this->field_config['inc_valor']['format_neg'] ? "'suffix'" : "'prefix'") ?>, alignment: 'left', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_inc_valor_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_inc_valor_text"></span></td></tr></table></td></tr></table></TD>
   <?php }?>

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

    <TD class="scFormLabelOdd scUiLabelWidthFix css_inc_porcentaje_label" id="hidden_field_label_inc_porcentaje" style="<?php echo $sStyleHidden_inc_porcentaje; ?>"><span id="id_label_inc_porcentaje"><?php echo $this->nm_new_label['inc_porcentaje']; ?></span></TD>
    <TD class="scFormDataOdd css_inc_porcentaje_line" id="hidden_field_data_inc_porcentaje" style="<?php echo $sStyleHidden_inc_porcentaje; ?>vertical-align: top;"><table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_inc_porcentaje_line" style="vertical-align: top;padding: 0px">
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["inc_porcentaje"]) &&  $this->nmgp_cmp_readonly["inc_porcentaje"] == "on") { 

 ?>
<input type="hidden" name="inc_porcentaje" value="<?php echo $this->form_encode_input($inc_porcentaje) . "\">" . $inc_porcentaje . ""; ?>
<?php } else { ?>
<span id="id_read_on_inc_porcentaje" class="sc-ui-readonly-inc_porcentaje css_inc_porcentaje_line" style="<?php echo $sStyleReadLab_inc_porcentaje; ?>"><?php echo $this->form_format_readonly("inc_porcentaje", $this->form_encode_input($this->inc_porcentaje)); ?></span><span id="id_read_off_inc_porcentaje" class="css_read_off_inc_porcentaje<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_inc_porcentaje; ?>">
 <input class="sc-js-input scFormObjectOdd css_inc_porcentaje_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_inc_porcentaje" type=text name="inc_porcentaje" value="<?php echo $this->form_encode_input($inc_porcentaje) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=10"; } ?> alt="{datatype: 'decimal', maxLength: 10, precision: 2, decimalSep: '<?php echo str_replace("'", "\'", $this->field_config['inc_porcentaje']['symbol_dec']); ?>', thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['inc_porcentaje']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['inc_porcentaje']['symbol_fmt']; ?>, manualDecimals: false, allowNegative: false, onlyNegative: false, negativePos: <?php echo (4 == $this->field_config['inc_porcentaje']['format_neg'] ? "'suffix'" : "'prefix'") ?>, alignment: 'left', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_inc_porcentaje_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_inc_porcentaje_text"></span></td></tr></table></td></tr></table></TD>
   <?php }?>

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

    <TD class="scFormLabelOdd scUiLabelWidthFix css_sobretasa_label" id="hidden_field_label_sobretasa" style="<?php echo $sStyleHidden_sobretasa; ?>"><span id="id_label_sobretasa"><?php echo $this->nm_new_label['sobretasa']; ?></span></TD>
    <TD class="scFormDataOdd css_sobretasa_line" id="hidden_field_data_sobretasa" style="<?php echo $sStyleHidden_sobretasa; ?>vertical-align: top;"><table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_sobretasa_line" style="vertical-align: top;padding: 0px">
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["sobretasa"]) &&  $this->nmgp_cmp_readonly["sobretasa"] == "on") { 

 ?>
<input type="hidden" name="sobretasa" value="<?php echo $this->form_encode_input($sobretasa) . "\">" . $sobretasa . ""; ?>
<?php } else { ?>
<span id="id_read_on_sobretasa" class="sc-ui-readonly-sobretasa css_sobretasa_line" style="<?php echo $sStyleReadLab_sobretasa; ?>"><?php echo $this->form_format_readonly("sobretasa", $this->form_encode_input($this->sobretasa)); ?></span><span id="id_read_off_sobretasa" class="css_read_off_sobretasa<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_sobretasa; ?>">
 <input class="sc-js-input scFormObjectOdd css_sobretasa_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_sobretasa" type=text name="sobretasa" value="<?php echo $this->form_encode_input($sobretasa) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=20"; } ?> alt="{datatype: 'decimal', maxLength: 20, precision: 2, decimalSep: '<?php echo str_replace("'", "\'", $this->field_config['sobretasa']['symbol_dec']); ?>', thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['sobretasa']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['sobretasa']['symbol_fmt']; ?>, manualDecimals: false, allowNegative: false, onlyNegative: false, negativePos: <?php echo (4 == $this->field_config['sobretasa']['format_neg'] ? "'suffix'" : "'prefix'") ?>, alignment: 'left', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_sobretasa_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_sobretasa_text"></span></td></tr></table></td></tr></table></TD>
   <?php }?>

<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 2; ?>" >&nbsp;</TD>
<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['ano_modelo']))
    {
        $this->nm_new_label['ano_modelo'] = "Ano Modelo";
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

    <TD class="scFormLabelOdd scUiLabelWidthFix css_ano_modelo_label" id="hidden_field_label_ano_modelo" style="<?php echo $sStyleHidden_ano_modelo; ?>"><span id="id_label_ano_modelo"><?php echo $this->nm_new_label['ano_modelo']; ?></span></TD>
    <TD class="scFormDataOdd css_ano_modelo_line" id="hidden_field_data_ano_modelo" style="<?php echo $sStyleHidden_ano_modelo; ?>vertical-align: top;"><table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_ano_modelo_line" style="vertical-align: top;padding: 0px">
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["ano_modelo"]) &&  $this->nmgp_cmp_readonly["ano_modelo"] == "on") { 

 ?>
<input type="hidden" name="ano_modelo" value="<?php echo $this->form_encode_input($ano_modelo) . "\">" . $ano_modelo . ""; ?>
<?php } else { ?>
<span id="id_read_on_ano_modelo" class="sc-ui-readonly-ano_modelo css_ano_modelo_line" style="<?php echo $sStyleReadLab_ano_modelo; ?>"><?php echo $this->form_format_readonly("ano_modelo", $this->form_encode_input($this->ano_modelo)); ?></span><span id="id_read_off_ano_modelo" class="css_read_off_ano_modelo<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_ano_modelo; ?>">
 <input class="sc-js-input scFormObjectOdd css_ano_modelo_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_ano_modelo" type=text name="ano_modelo" value="<?php echo $this->form_encode_input($ano_modelo) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=4"; } ?> maxlength=4 alt="{datatype: 'text', maxLength: 4, allowedChars: '<?php echo $this->allowedCharsCharset("") ?>', lettersCase: '', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_ano_modelo_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_ano_modelo_text"></span></td></tr></table></td></tr></table></TD>
   <?php }?>

   <?php
    if (!isset($this->nm_new_label['tipo_atributo']))
    {
        $this->nm_new_label['tipo_atributo'] = "Tipo Atributo";
    }
?>
<?php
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
<?php if (isset($this->nmgp_cmp_hidden['tipo_atributo']) && $this->nmgp_cmp_hidden['tipo_atributo'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="tipo_atributo" value="<?php echo $this->form_encode_input($tipo_atributo) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormLabelOdd scUiLabelWidthFix css_tipo_atributo_label" id="hidden_field_label_tipo_atributo" style="<?php echo $sStyleHidden_tipo_atributo; ?>"><span id="id_label_tipo_atributo"><?php echo $this->nm_new_label['tipo_atributo']; ?></span></TD>
    <TD class="scFormDataOdd css_tipo_atributo_line" id="hidden_field_data_tipo_atributo" style="<?php echo $sStyleHidden_tipo_atributo; ?>vertical-align: top;"><table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_tipo_atributo_line" style="vertical-align: top;padding: 0px">
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["tipo_atributo"]) &&  $this->nmgp_cmp_readonly["tipo_atributo"] == "on") { 

 ?>
<input type="hidden" name="tipo_atributo" value="<?php echo $this->form_encode_input($tipo_atributo) . "\">" . $tipo_atributo . ""; ?>
<?php } else { ?>
<span id="id_read_on_tipo_atributo" class="sc-ui-readonly-tipo_atributo css_tipo_atributo_line" style="<?php echo $sStyleReadLab_tipo_atributo; ?>"><?php echo $this->form_format_readonly("tipo_atributo", $this->form_encode_input($this->tipo_atributo)); ?></span><span id="id_read_off_tipo_atributo" class="css_read_off_tipo_atributo<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_tipo_atributo; ?>">
 <input class="sc-js-input scFormObjectOdd css_tipo_atributo_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_tipo_atributo" type=text name="tipo_atributo" value="<?php echo $this->form_encode_input($tipo_atributo) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=3"; } ?> alt="{datatype: 'integer', maxLength: 3, thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['tipo_atributo']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['tipo_atributo']['symbol_fmt']; ?>, allowNegative: false, onlyNegative: false, negativePos: <?php echo (4 == $this->field_config['tipo_atributo']['format_neg'] ? "'suffix'" : "'prefix'") ?>, alignment: 'left', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_tipo_atributo_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_tipo_atributo_text"></span></td></tr></table></td></tr></table></TD>
   <?php }?>

   <?php
    if (!isset($this->nm_new_label['color_aux']))
    {
        $this->nm_new_label['color_aux'] = "Color Aux";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $color_aux = $this->color_aux;
   $sStyleHidden_color_aux = '';
   if (isset($this->nmgp_cmp_hidden['color_aux']) && $this->nmgp_cmp_hidden['color_aux'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['color_aux']);
       $sStyleHidden_color_aux = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_color_aux = 'display: none;';
   $sStyleReadInp_color_aux = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['color_aux']) && $this->nmgp_cmp_readonly['color_aux'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['color_aux']);
       $sStyleReadLab_color_aux = '';
       $sStyleReadInp_color_aux = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['color_aux']) && $this->nmgp_cmp_hidden['color_aux'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="color_aux" value="<?php echo $this->form_encode_input($color_aux) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormLabelOdd scUiLabelWidthFix css_color_aux_label" id="hidden_field_label_color_aux" style="<?php echo $sStyleHidden_color_aux; ?>"><span id="id_label_color_aux"><?php echo $this->nm_new_label['color_aux']; ?></span></TD>
    <TD class="scFormDataOdd css_color_aux_line" id="hidden_field_data_color_aux" style="<?php echo $sStyleHidden_color_aux; ?>vertical-align: top;"><table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_color_aux_line" style="vertical-align: top;padding: 0px">
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["color_aux"]) &&  $this->nmgp_cmp_readonly["color_aux"] == "on") { 

 ?>
<input type="hidden" name="color_aux" value="<?php echo $this->form_encode_input($color_aux) . "\">" . $color_aux . ""; ?>
<?php } else { ?>
<span id="id_read_on_color_aux" class="sc-ui-readonly-color_aux css_color_aux_line" style="<?php echo $sStyleReadLab_color_aux; ?>"><?php echo $this->form_format_readonly("color_aux", $this->form_encode_input($this->color_aux)); ?></span><span id="id_read_off_color_aux" class="css_read_off_color_aux<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_color_aux; ?>">
 <input class="sc-js-input scFormObjectOdd css_color_aux_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_color_aux" type=text name="color_aux" value="<?php echo $this->form_encode_input($color_aux) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=11"; } ?> alt="{datatype: 'integer', maxLength: 11, thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['color_aux']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['color_aux']['symbol_fmt']; ?>, allowNegative: false, onlyNegative: false, negativePos: <?php echo (4 == $this->field_config['color_aux']['format_neg'] ? "'suffix'" : "'prefix'") ?>, alignment: 'left', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_color_aux_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_color_aux_text"></span></td></tr></table></td></tr></table></TD>
   <?php }?>

   <?php
    if (!isset($this->nm_new_label['caracteristica_cotizacion']))
    {
        $this->nm_new_label['caracteristica_cotizacion'] = "Caracteristica Cotizacion";
    }
?>
<?php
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
<?php if (isset($this->nmgp_cmp_hidden['caracteristica_cotizacion']) && $this->nmgp_cmp_hidden['caracteristica_cotizacion'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="caracteristica_cotizacion" value="<?php echo $this->form_encode_input($caracteristica_cotizacion) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormLabelOdd scUiLabelWidthFix css_caracteristica_cotizacion_label" id="hidden_field_label_caracteristica_cotizacion" style="<?php echo $sStyleHidden_caracteristica_cotizacion; ?>"><span id="id_label_caracteristica_cotizacion"><?php echo $this->nm_new_label['caracteristica_cotizacion']; ?></span></TD>
    <TD class="scFormDataOdd css_caracteristica_cotizacion_line" id="hidden_field_data_caracteristica_cotizacion" style="<?php echo $sStyleHidden_caracteristica_cotizacion; ?>vertical-align: top;"><table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_caracteristica_cotizacion_line" style="vertical-align: top;padding: 0px">
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["caracteristica_cotizacion"]) &&  $this->nmgp_cmp_readonly["caracteristica_cotizacion"] == "on") { 

 ?>
<input type="hidden" name="caracteristica_cotizacion" value="<?php echo $this->form_encode_input($caracteristica_cotizacion) . "\">" . $caracteristica_cotizacion . ""; ?>
<?php } else { ?>
<span id="id_read_on_caracteristica_cotizacion" class="sc-ui-readonly-caracteristica_cotizacion css_caracteristica_cotizacion_line" style="<?php echo $sStyleReadLab_caracteristica_cotizacion; ?>"><?php echo $this->form_format_readonly("caracteristica_cotizacion", $this->form_encode_input($this->caracteristica_cotizacion)); ?></span><span id="id_read_off_caracteristica_cotizacion" class="css_read_off_caracteristica_cotizacion<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_caracteristica_cotizacion; ?>">
 <input class="sc-js-input scFormObjectOdd css_caracteristica_cotizacion_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_caracteristica_cotizacion" type=text name="caracteristica_cotizacion" value="<?php echo $this->form_encode_input($caracteristica_cotizacion) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=11"; } ?> alt="{datatype: 'integer', maxLength: 11, thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['caracteristica_cotizacion']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['caracteristica_cotizacion']['symbol_fmt']; ?>, allowNegative: false, onlyNegative: false, negativePos: <?php echo (4 == $this->field_config['caracteristica_cotizacion']['format_neg'] ? "'suffix'" : "'prefix'") ?>, alignment: 'left', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_caracteristica_cotizacion_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_caracteristica_cotizacion_text"></span></td></tr></table></td></tr></table></TD>
   <?php }?>

<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 2; ?>" >&nbsp;</TD>
<?php } 
?> 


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
       <TD align="" valign="" class="scFormBlockFont"><?php if ('' != $this->Ini->Block_img_exp && '' != $this->Ini->Block_img_col && !$this->Ini->Export_img_zip) { echo "<table style=\"border-collapse: collapse; height: 100%; width: 100%\"><tr><td style=\"vertical-align: middle; border-width: 0px; padding: 0px 2px 0px 0px\"><img id=\"SC_blk_pdf3\" src=\"" . $this->Ini->path_icones . "/" . $this->Ini->Block_img_col . "\" style=\"border: 0px; float: left\" class=\"sc-ui-block-control\"></td><td style=\"border-width: 0px; padding: 0px; width: 100%;\" class=\"scFormBlockAlign\">"; } ?>Caracteristicas<?php if ('' != $this->Ini->Block_img_exp && '' != $this->Ini->Block_img_col && !$this->Ini->Export_img_zip) { echo "</td></tr></table>"; } ?></TD>
       
      </TR>
     </TABLE>
    </TD>




   </tr>
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['cacteristicas']))
    {
        $this->nm_new_label['cacteristicas'] = "";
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

    <TD class="scFormDataOdd css_cacteristicas_line" id="hidden_field_data_cacteristicas" style="<?php echo $sStyleHidden_cacteristicas; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_cacteristicas_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_cacteristicas_label" style=""><span id="id_label_cacteristicas"><?php echo $this->nm_new_label['cacteristicas']; ?></span></span><br>
<?php
$cacteristicas_val = str_replace('<br />', '__SC_BREAK_LINE__', nl2br($cacteristicas));

?>

<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["cacteristicas"]) &&  $this->nmgp_cmp_readonly["cacteristicas"] == "on") { 

 ?>
<input type="hidden" name="cacteristicas" value="<?php echo $this->form_encode_input($cacteristicas) . "\">" . $cacteristicas_val . ""; ?>
<?php } else { ?>
<span id="id_read_on_cacteristicas" class="sc-ui-readonly-cacteristicas css_cacteristicas_line" style="<?php echo $sStyleReadLab_cacteristicas; ?>"><?php echo $this->form_format_readonly("cacteristicas", $this->form_encode_input($cacteristicas_val)); ?></span><span id="id_read_off_cacteristicas" class="css_read_off_cacteristicas<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_cacteristicas; ?>">
 <textarea class="sc-js-input scFormObjectOdd css_cacteristicas_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="white-space: pre-wrap;" name="cacteristicas" id="id_sc_field_cacteristicas" rows="5" cols="50"
 alt="{datatype: 'text', maxLength: 32767, allowedChars: '<?php echo $this->allowedCharsCharset("") ?>', lettersCase: '', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" >
<?php echo $cacteristicas; ?>
</textarea>
</span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_cacteristicas_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_cacteristicas_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 






   </tr>
</TABLE></div><!-- bloco_f -->
   </td></tr></table>
   </div>
