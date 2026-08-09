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
 <TITLE><?php if ('novo' == $this->nmgp_opcao) { echo strip_tags("Registrar resolución DIAN"); } else { echo strip_tags("Modificar resolución DIAN"); } ?></TITLE>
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
.css_read_off_fecha_exp button {
	background-color: transparent;
	border: 0;
	padding: 0
}
.css_read_off_fecha_vence button {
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
 if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_resoluciones_mob']['embutida_pdf']))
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
 <link rel="stylesheet" type="text/css" href="<?php echo $this->Ini->path_link ?>form_resoluciones/form_resoluciones_<?php echo strtolower($_SESSION['scriptcase']['reg_conf']['css_dir']) ?>.css" />

<script>
var scFocusFirstErrorField = false;
var scFocusFirstErrorName  = "<?php echo $this->scFormFocusErrorName; ?>";
</script>

<?php
include_once("form_resoluciones_mob_sajax_js.php");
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
     if (F_name == "vigencia")
     {
        $('input[name="vigencia"]').prop("disabled", F_opc);
        if (F_opc == "disabled" || F_opc == true) {
            $('input[name="vigencia"]').addClass("scFormInputDisabled");
        }
        else {
            $('input[name="vigencia"]').removeClass("scFormInputDisabled");
        }
     }
     if (F_name == "id_cloudx")
     {
        $('input[name="id_cloudx[]"]').prop("disabled", F_opc);
        if (F_opc == "disabled" || F_opc == true) {
            $('input[name="id_cloudx[]"]').addClass("scFormInputDisabled");
        }
        else {
            $('input[name="id_cloudx[]"]').removeClass("scFormInputDisabled");
        }
     }
     if (F_name == "conse_temp")
     {
        $('input[name="conse_temp"]').prop("disabled", F_opc);
        if (F_opc == "disabled" || F_opc == true) {
            $('input[name="conse_temp"]').addClass("scFormInputDisabled");
        }
        else {
            $('input[name="conse_temp"]').removeClass("scFormInputDisabled");
        }
     }
  }
 } // nm_field_disabled
<?php

include_once('form_resoluciones_mob_jquery.php');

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

  $("#hidden_bloco_0,#hidden_bloco_2,#hidden_bloco_3,#hidden_bloco_4").each(function() {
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
    "hidden_bloco_0": true,
    "hidden_bloco_2": true,
    "hidden_bloco_3": true,
    "hidden_bloco_4": true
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
$str_iframe_body = ('F' == $_SESSION['sc_session'][$this->Ini->sc_page]['form_resoluciones_mob']['run_iframe'] || 'R' == $_SESSION['sc_session'][$this->Ini->sc_page]['form_resoluciones_mob']['run_iframe']) ? 'margin: 2px;' : '';
 if (isset($_SESSION['nm_aba_bg_color']))
 {
     $this->Ini->cor_bg_grid = $_SESSION['nm_aba_bg_color'];
     $this->Ini->img_fun_pag = $_SESSION['nm_aba_bg_img'];
 }
if ($GLOBALS["erro_incl"] == 1)
{
    $this->nmgp_opcao = "novo";
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_resoluciones_mob']['opc_ant'] = "novo";
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_resoluciones_mob']['recarga'] = "novo";
}
if (empty($_SESSION['sc_session'][$this->Ini->sc_page]['form_resoluciones_mob']['recarga']))
{
    $opcao_botoes = $this->nmgp_opcao;
}
else
{
    $opcao_botoes = $_SESSION['sc_session'][$this->Ini->sc_page]['form_resoluciones_mob']['recarga'];
}
    $remove_margin = isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_resoluciones_mob']['dashboard_info']['remove_margin']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_resoluciones_mob']['dashboard_info']['remove_margin'] ? 'margin: 0; ' : '';
    $remove_border = '';
    $vertical_center = '';
?>
<body class="scFormPage" style="<?php echo $remove_margin . $str_iframe_body . $vertical_center; ?>">
<?php

if (isset($_SESSION['scriptcase']['form_resoluciones']['error_buffer']) && '' != $_SESSION['scriptcase']['form_resoluciones']['error_buffer'])
{
    echo $_SESSION['scriptcase']['form_resoluciones']['error_buffer'];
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
 include_once("form_resoluciones_mob_js0.php");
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
               action="form_resoluciones_mob.php" 
               target="_self">
<input type="hidden" name="nmgp_url_saida" value="">
<?php
if ('novo' == $this->nmgp_opcao || 'incluir' == $this->nmgp_opcao)
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_resoluciones_mob']['insert_validation'] = md5(time() . rand(1, 99999));
?>
<input type="hidden" name="nmgp_ins_valid" value="<?php echo $_SESSION['sc_session'][$this->Ini->sc_page]['form_resoluciones_mob']['insert_validation']; ?>">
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
<input type="hidden" name="id_factp" value="<?php  echo $this->form_encode_input($this->id_factp) ?>">
<input type="hidden" name="_sc_force_mobile" id="sc-id-mobile-control" value="" />
<?php
$_SESSION['scriptcase']['error_span_title']['form_resoluciones_mob'] = $this->Ini->Error_icon_span;
$_SESSION['scriptcase']['error_icon_title']['form_resoluciones_mob'] = '' != $this->Ini->Err_ico_title ? $this->Ini->path_icones . '/' . $this->Ini->Err_ico_title : '';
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
  if (!$this->Embutida_call && (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_resoluciones_mob']['mostra_cab']) || $_SESSION['sc_session'][$this->Ini->sc_page]['form_resoluciones_mob']['mostra_cab'] != "N") && (!$_SESSION['sc_session'][$this->Ini->sc_page]['form_resoluciones_mob']['dashboard_info']['under_dashboard'] || !$_SESSION['sc_session'][$this->Ini->sc_page]['form_resoluciones_mob']['dashboard_info']['compact_mode'] || $_SESSION['sc_session'][$this->Ini->sc_page]['form_resoluciones_mob']['dashboard_info']['maximized']))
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
        	<td id="lin1_col1" class="scFormHeaderFont"><span><?php if ($this->nmgp_opcao == "novo") { echo "Registrar resolución DIAN"; } else { echo "Modificar resolución DIAN"; } ?></span></td>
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
if (($this->Embutida_form || !$this->Embutida_call || $this->Grid_editavel || $this->Embutida_multi || ($this->Embutida_call && 'on' == $_SESSION['sc_session'][$this->Ini->sc_page]['form_resoluciones_mob']['embutida_liga_form_btn_nav'])) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_resoluciones_mob']['run_iframe'] != "F" && $_SESSION['sc_session'][$this->Ini->sc_page]['form_resoluciones_mob']['run_iframe'] != "R")
{
?>
    <table style="border-collapse: collapse; border-width: 0px; width: 100%"><tr><td class="scFormToolbar" style="padding: 0px; spacing: 0px">
    <table style="border-collapse: collapse; border-width: 0px; width: 100%">
    <tr> 
     <td nowrap align="left" valign="middle" width="33%" class="scFormToolbarPadding"> 
<?php
}
if (($this->Embutida_form || !$this->Embutida_call || $this->Grid_editavel || $this->Embutida_multi || ($this->Embutida_call && 'on' == $_SESSION['sc_session'][$this->Ini->sc_page]['form_resoluciones_mob']['embutida_liga_form_btn_nav'])) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_resoluciones_mob']['run_iframe'] != "F" && $_SESSION['sc_session'][$this->Ini->sc_page]['form_resoluciones_mob']['run_iframe'] != "R")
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
    if ('' != $this->url_webhelp) {
        $sCondStyle = '';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "bhelp", "scBtnFn_sys_format_hlp()", "scBtnFn_sys_format_hlp()", "sc_b_hlp_t", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "__NM_HINT__ (F1)", "", "", "");?>
 
<?php
        $NM_btn = true;
    }
    if (($opcao_botoes == "novo") && (isset($_SESSION['scriptcase']['nm_sc_retorno']) && !empty($_SESSION['scriptcase']['nm_sc_retorno']) && ($nm_apl_dependente != 1 || $this->nm_Start_new) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_resoluciones_mob']['run_iframe'] != "F" && $_SESSION['sc_session'][$this->Ini->sc_page]['form_resoluciones_mob']['run_iframe'] != "R") && (!$this->Embutida_call) && ((!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_resoluciones_mob']['dashboard_info']['under_dashboard']) || !$_SESSION['sc_session'][$this->Ini->sc_page]['form_resoluciones_mob']['dashboard_info']['under_dashboard']))) {
        $sCondStyle = (($this->nm_flag_saida_novo == "S" || ($this->nm_Start_new && !$this->aba_iframe)) && $this->nmgp_botoes['exit'] == "on") ? '' : 'display: none;';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "bvoltar", "scBtnFn_sys_format_sai()", "scBtnFn_sys_format_sai()", "sc_b_sai_t", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "", "sc-unique-btn-20", "", "");?>
 
<?php
        $NM_btn = true;
    }
    if (($opcao_botoes == "novo") && (!isset($_SESSION['scriptcase']['nm_sc_retorno']) || empty($_SESSION['scriptcase']['nm_sc_retorno']) || $nm_apl_dependente == 1 || $_SESSION['sc_session'][$this->Ini->sc_page]['form_resoluciones_mob']['run_iframe'] == "F" || $_SESSION['sc_session'][$this->Ini->sc_page]['form_resoluciones_mob']['run_iframe'] == "R") && (!$this->Embutida_call) && ((!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_resoluciones_mob']['dashboard_info']['under_dashboard']) || !$_SESSION['sc_session'][$this->Ini->sc_page]['form_resoluciones_mob']['dashboard_info']['under_dashboard']))) {
        $sCondStyle = ($this->nm_flag_saida_novo == "S" && $this->nmgp_botoes['exit'] == "on") ? '' : 'display: none;';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "bvoltar", "scBtnFn_sys_format_sai()", "scBtnFn_sys_format_sai()", "sc_b_sai_t", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "", "sc-unique-btn-21", "", "");?>
 
<?php
        $NM_btn = true;
    }
    if (($opcao_botoes != "novo") && (!$this->Embutida_call) && ((!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_resoluciones_mob']['dashboard_info']['under_dashboard']) || !$_SESSION['sc_session'][$this->Ini->sc_page]['form_resoluciones_mob']['dashboard_info']['under_dashboard'] || (isset($this->is_calendar_app) && $this->is_calendar_app)))) {
        $sCondStyle = (isset($_SESSION['scriptcase']['nm_sc_retorno']) && !empty($_SESSION['scriptcase']['nm_sc_retorno']) && $nm_apl_dependente != 1 && $_SESSION['sc_session'][$this->Ini->sc_page]['form_resoluciones_mob']['run_iframe'] != "F" && $_SESSION['sc_session'][$this->Ini->sc_page]['form_resoluciones_mob']['run_iframe'] != "R" && !$this->aba_iframe && $this->nmgp_botoes['exit'] == "on") ? '' : 'display: none;';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "bsair", "scBtnFn_sys_format_sai()", "scBtnFn_sys_format_sai()", "sc_b_sai_t", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "__NM_HINT__ (Alt + Q)", "sc-unique-btn-22", "", "");?>
 
<?php
        $NM_btn = true;
    }
    if (($opcao_botoes != "novo") && (!$this->Embutida_call) && ((!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_resoluciones_mob']['dashboard_info']['under_dashboard']) || !$_SESSION['sc_session'][$this->Ini->sc_page]['form_resoluciones_mob']['dashboard_info']['under_dashboard'] || (isset($this->is_calendar_app) && $this->is_calendar_app)))) {
        $sCondStyle = (!isset($_SESSION['scriptcase']['nm_sc_retorno']) || empty($_SESSION['scriptcase']['nm_sc_retorno']) || $nm_apl_dependente == 1 || $_SESSION['sc_session'][$this->Ini->sc_page]['form_resoluciones_mob']['run_iframe'] == "F" || $_SESSION['sc_session'][$this->Ini->sc_page]['form_resoluciones_mob']['run_iframe'] == "R" || $this->aba_iframe || $this->nmgp_botoes['exit'] != "on") && ($_SESSION['sc_session'][$this->Ini->sc_page]['form_resoluciones_mob']['run_iframe'] != "R" && $_SESSION['sc_session'][$this->Ini->sc_page]['form_resoluciones_mob']['run_iframe'] != "F" && $this->nmgp_botoes['exit'] == "on") && ($nm_apl_dependente == 1 && $this->nmgp_botoes['exit'] == "on") ? '' : 'display: none;';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "bvoltar", "scBtnFn_sys_format_sai()", "scBtnFn_sys_format_sai()", "sc_b_sai_t", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "", "sc-unique-btn-23", "", "");?>
 
<?php
        $NM_btn = true;
    }
    if (($opcao_botoes != "novo") && (!$this->Embutida_call) && ((!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_resoluciones_mob']['dashboard_info']['under_dashboard']) || !$_SESSION['sc_session'][$this->Ini->sc_page]['form_resoluciones_mob']['dashboard_info']['under_dashboard'] || (isset($this->is_calendar_app) && $this->is_calendar_app)))) {
        $sCondStyle = (!isset($_SESSION['scriptcase']['nm_sc_retorno']) || empty($_SESSION['scriptcase']['nm_sc_retorno']) || $nm_apl_dependente == 1 || $_SESSION['sc_session'][$this->Ini->sc_page]['form_resoluciones_mob']['run_iframe'] == "F" || $_SESSION['sc_session'][$this->Ini->sc_page]['form_resoluciones_mob']['run_iframe'] == "R" || $this->aba_iframe || $this->nmgp_botoes['exit'] != "on") && ($_SESSION['sc_session'][$this->Ini->sc_page]['form_resoluciones_mob']['run_iframe'] != "R" && $_SESSION['sc_session'][$this->Ini->sc_page]['form_resoluciones_mob']['run_iframe'] != "F" && $this->nmgp_botoes['exit'] == "on") && ($nm_apl_dependente != 1 || $this->nmgp_botoes['exit'] != "on") && ((!$this->aba_iframe || $this->is_calendar_app) && $this->nmgp_botoes['exit'] == "on") ? '' : 'display: none;';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "bsair", "scBtnFn_sys_format_sai()", "scBtnFn_sys_format_sai()", "sc_b_sai_t", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "__NM_HINT__ (Alt + Q)", "sc-unique-btn-24", "", "");?>
 
<?php
        $NM_btn = true;
    }
}
if (($this->Embutida_form || !$this->Embutida_call || $this->Grid_editavel || $this->Embutida_multi || ($this->Embutida_call && 'on' == $_SESSION['sc_session'][$this->Ini->sc_page]['form_resoluciones_mob']['embutida_liga_form_btn_nav'])) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_resoluciones_mob']['run_iframe'] != "F" && $_SESSION['sc_session'][$this->Ini->sc_page]['form_resoluciones_mob']['run_iframe'] != "R")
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
       if (!empty($_SESSION['sc_session'][$this->Ini->sc_page]['form_resoluciones_mob']['where_filter']))
       {
           $_SESSION['sc_session'][$this->Ini->sc_page]['form_resoluciones_mob']['empty_filter'] = true;
       }
  }
?>
<?php $sc_hidden_no = 1; $sc_hidden_yes = 0; ?>
   <a name="bloco_0"></a>
   <table width="100%" height="100%" cellpadding="0" cellspacing=0><tr valign="top"><td width="100%" height="">
<div id="div_hidden_bloco_0"><!-- bloco_c -->
<?php
?>
<TABLE align="center" id="hidden_bloco_0" class="scFormTable<?php echo $this->classes_100perc_fields['table'] ?>" width="100%" style="height: 100%;">   <tr>


    <TD colspan="1" height="20" class="scFormBlock">
     <TABLE style="padding: 0px; spacing: 0px; border-width: 0px;" width="100%" height="100%">
      <TR>
       <TD align="" valign="" class="scFormBlockFont"><?php if ('' != $this->Ini->Block_img_exp && '' != $this->Ini->Block_img_col && !$this->Ini->Export_img_zip) { echo "<table style=\"border-collapse: collapse; height: 100%; width: 100%\"><tr><td style=\"vertical-align: middle; border-width: 0px; padding: 0px 2px 0px 0px\"><img id=\"SC_blk_pdf0\" src=\"" . $this->Ini->path_icones . "/" . $this->Ini->Block_img_col . "\" style=\"border: 0px; float: left\" class=\"sc-ui-block-control\"></td><td style=\"border-width: 0px; padding: 0px; width: 100%;\" class=\"scFormBlockAlign\">"; } ?>Información DIAN<?php if ('' != $this->Ini->Block_img_exp && '' != $this->Ini->Block_img_col && !$this->Ini->Export_img_zip) { echo "</td></tr></table>"; } ?></TD>
       
      </TR>
     </TABLE>
    </TD>




   </tr>
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['prefijo']))
    {
        $this->nm_new_label['prefijo'] = "Prefijo";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $prefijo = $this->prefijo;
   $sStyleHidden_prefijo = '';
   if (isset($this->nmgp_cmp_hidden['prefijo']) && $this->nmgp_cmp_hidden['prefijo'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['prefijo']);
       $sStyleHidden_prefijo = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_prefijo = 'display: none;';
   $sStyleReadInp_prefijo = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['prefijo']) && $this->nmgp_cmp_readonly['prefijo'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['prefijo']);
       $sStyleReadLab_prefijo = '';
       $sStyleReadInp_prefijo = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['prefijo']) && $this->nmgp_cmp_hidden['prefijo'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="prefijo" value="<?php echo $this->form_encode_input($prefijo) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_prefijo_line" id="hidden_field_data_prefijo" style="<?php echo $sStyleHidden_prefijo; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_prefijo_line" style="padding: 0px"><span class="scFormLabelOddFormat css_prefijo_label" style=""><span id="id_label_prefijo"><?php echo $this->nm_new_label['prefijo']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["prefijo"]) &&  $this->nmgp_cmp_readonly["prefijo"] == "on") { 

 ?>
<input type="hidden" name="prefijo" value="<?php echo $this->form_encode_input($prefijo) . "\">" . $prefijo . ""; ?>
<?php } else { ?>
<span id="id_read_on_prefijo" class="sc-ui-readonly-prefijo css_prefijo_line" style="<?php echo $sStyleReadLab_prefijo; ?>"><?php echo $this->form_format_readonly("prefijo", $this->form_encode_input($this->prefijo)); ?></span><span id="id_read_off_prefijo" class="css_read_off_prefijo<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_prefijo; ?>">
 <input class="sc-js-input scFormObjectOdd css_prefijo_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_prefijo" type=text name="prefijo" value="<?php echo $this->form_encode_input($prefijo) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=7"; } ?> maxlength=30 alt="{datatype: 'text', maxLength: 30, allowedChars: '<?php echo $this->allowedCharsCharset("") ?>', lettersCase: '', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_prefijo_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_prefijo_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['resolucion']))
    {
        $this->nm_new_label['resolucion'] = "Descripción de la resolución";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $resolucion = $this->resolucion;
   $sStyleHidden_resolucion = '';
   if (isset($this->nmgp_cmp_hidden['resolucion']) && $this->nmgp_cmp_hidden['resolucion'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['resolucion']);
       $sStyleHidden_resolucion = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_resolucion = 'display: none;';
   $sStyleReadInp_resolucion = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['resolucion']) && $this->nmgp_cmp_readonly['resolucion'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['resolucion']);
       $sStyleReadLab_resolucion = '';
       $sStyleReadInp_resolucion = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['resolucion']) && $this->nmgp_cmp_hidden['resolucion'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="resolucion" value="<?php echo $this->form_encode_input($resolucion) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_resolucion_line" id="hidden_field_data_resolucion" style="<?php echo $sStyleHidden_resolucion; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_resolucion_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_resolucion_label" style=""><span id="id_label_resolucion"><?php echo $this->nm_new_label['resolucion']; ?></span></span><br>
<?php
$resolucion_val = str_replace('<br />', '__SC_BREAK_LINE__', nl2br($resolucion));

?>

<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["resolucion"]) &&  $this->nmgp_cmp_readonly["resolucion"] == "on") { 

 ?>
<input type="hidden" name="resolucion" value="<?php echo $this->form_encode_input($resolucion) . "\">" . $resolucion_val . ""; ?>
<?php } else { ?>
<span id="id_read_on_resolucion" class="sc-ui-readonly-resolucion css_resolucion_line" style="<?php echo $sStyleReadLab_resolucion; ?>"><?php echo $this->form_format_readonly("resolucion", $this->form_encode_input($resolucion_val)); ?></span><span id="id_read_off_resolucion" class="css_read_off_resolucion<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_resolucion; ?>">
 <textarea class="sc-js-input scFormObjectOdd css_resolucion_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="white-space: pre-wrap;" name="resolucion" id="id_sc_field_resolucion" rows="4" cols="50"
 alt="{datatype: 'text', maxLength: 32767, allowedChars: '<?php echo $this->allowedCharsCharset("") ?>', lettersCase: '', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" >
<?php echo $resolucion; ?>
</textarea>
</span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_resolucion_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_resolucion_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['n_resolucion']))
    {
        $this->nm_new_label['n_resolucion'] = "N° Resolucion";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $n_resolucion = $this->n_resolucion;
   $sStyleHidden_n_resolucion = '';
   if (isset($this->nmgp_cmp_hidden['n_resolucion']) && $this->nmgp_cmp_hidden['n_resolucion'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['n_resolucion']);
       $sStyleHidden_n_resolucion = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_n_resolucion = 'display: none;';
   $sStyleReadInp_n_resolucion = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['n_resolucion']) && $this->nmgp_cmp_readonly['n_resolucion'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['n_resolucion']);
       $sStyleReadLab_n_resolucion = '';
       $sStyleReadInp_n_resolucion = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['n_resolucion']) && $this->nmgp_cmp_hidden['n_resolucion'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="n_resolucion" value="<?php echo $this->form_encode_input($n_resolucion) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_n_resolucion_line" id="hidden_field_data_n_resolucion" style="<?php echo $sStyleHidden_n_resolucion; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_n_resolucion_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_n_resolucion_label" style=""><span id="id_label_n_resolucion"><?php echo $this->nm_new_label['n_resolucion']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["n_resolucion"]) &&  $this->nmgp_cmp_readonly["n_resolucion"] == "on") { 

 ?>
<input type="hidden" name="n_resolucion" value="<?php echo $this->form_encode_input($n_resolucion) . "\">" . $n_resolucion . ""; ?>
<?php } else { ?>
<span id="id_read_on_n_resolucion" class="sc-ui-readonly-n_resolucion css_n_resolucion_line" style="<?php echo $sStyleReadLab_n_resolucion; ?>"><?php echo $this->form_format_readonly("n_resolucion", $this->form_encode_input($this->n_resolucion)); ?></span><span id="id_read_off_n_resolucion" class="css_read_off_n_resolucion<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_n_resolucion; ?>">
 <input class="sc-js-input scFormObjectOdd css_n_resolucion_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_n_resolucion" type=text name="n_resolucion" value="<?php echo $this->form_encode_input($n_resolucion) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=20"; } ?> maxlength=20 alt="{datatype: 'text', maxLength: 20, allowedChars: '<?php echo $this->allowedCharsCharset("0123456789") ?>', lettersCase: '', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_n_resolucion_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_n_resolucion_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['fecha_exp']))
    {
        $this->nm_new_label['fecha_exp'] = "Fecha de Expedición";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $fecha_exp = $this->fecha_exp;
   $sStyleHidden_fecha_exp = '';
   if (isset($this->nmgp_cmp_hidden['fecha_exp']) && $this->nmgp_cmp_hidden['fecha_exp'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['fecha_exp']);
       $sStyleHidden_fecha_exp = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_fecha_exp = 'display: none;';
   $sStyleReadInp_fecha_exp = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['fecha_exp']) && $this->nmgp_cmp_readonly['fecha_exp'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['fecha_exp']);
       $sStyleReadLab_fecha_exp = '';
       $sStyleReadInp_fecha_exp = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['fecha_exp']) && $this->nmgp_cmp_hidden['fecha_exp'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="fecha_exp" value="<?php echo $this->form_encode_input($fecha_exp) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_fecha_exp_line" id="hidden_field_data_fecha_exp" style="<?php echo $sStyleHidden_fecha_exp; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_fecha_exp_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_fecha_exp_label" style=""><span id="id_label_fecha_exp"><?php echo $this->nm_new_label['fecha_exp']; ?></span><?php if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_resoluciones_mob']['php_cmp_required']['fecha_exp']) || $_SESSION['sc_session'][$this->Ini->sc_page]['form_resoluciones_mob']['php_cmp_required']['fecha_exp'] == "on") { ?> <span class="scFormRequiredOdd">*</span> <?php }?></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["fecha_exp"]) &&  $this->nmgp_cmp_readonly["fecha_exp"] == "on") { 

 ?>
<input type="hidden" name="fecha_exp" value="<?php echo $this->form_encode_input($fecha_exp) . "\">" . $fecha_exp . ""; ?>
<?php } else { ?>
<span id="id_read_on_fecha_exp" class="sc-ui-readonly-fecha_exp css_fecha_exp_line" style="<?php echo $sStyleReadLab_fecha_exp; ?>"><?php echo $this->form_format_readonly("fecha_exp", $this->form_encode_input($fecha_exp)); ?></span><span id="id_read_off_fecha_exp" class="css_read_off_fecha_exp<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_fecha_exp; ?>"><?php
$tmp_form_data = $this->field_config['fecha_exp']['date_format'];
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

 <input class="sc-js-input scFormObjectOdd css_fecha_exp_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_fecha_exp" type=text name="fecha_exp" value="<?php echo $this->form_encode_input($fecha_exp) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=10"; } ?> alt="{datatype: 'date', dateSep: '<?php echo $this->field_config['fecha_exp']['date_sep']; ?>', dateFormat: '<?php echo $this->field_config['fecha_exp']['date_format']; ?>', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span>
</span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_fecha_exp_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_fecha_exp_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['vigencia']))
    {
        $this->nm_new_label['vigencia'] = "Vigencia en Meses";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $vigencia = $this->vigencia;
   $sStyleHidden_vigencia = '';
   if (isset($this->nmgp_cmp_hidden['vigencia']) && $this->nmgp_cmp_hidden['vigencia'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['vigencia']);
       $sStyleHidden_vigencia = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_vigencia = 'display: none;';
   $sStyleReadInp_vigencia = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['vigencia']) && $this->nmgp_cmp_readonly['vigencia'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['vigencia']);
       $sStyleReadLab_vigencia = '';
       $sStyleReadInp_vigencia = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['vigencia']) && $this->nmgp_cmp_hidden['vigencia'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="vigencia" value="<?php echo $this->form_encode_input($vigencia) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_vigencia_line" id="hidden_field_data_vigencia" style="<?php echo $sStyleHidden_vigencia; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_vigencia_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_vigencia_label" style=""><span id="id_label_vigencia"><?php echo $this->nm_new_label['vigencia']; ?></span><?php if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_resoluciones_mob']['php_cmp_required']['vigencia']) || $_SESSION['sc_session'][$this->Ini->sc_page]['form_resoluciones_mob']['php_cmp_required']['vigencia'] == "on") { ?> <span class="scFormRequiredOdd">*</span> <?php }?></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["vigencia"]) &&  $this->nmgp_cmp_readonly["vigencia"] == "on") { 

 ?>
<input type="hidden" name="vigencia" value="<?php echo $this->form_encode_input($vigencia) . "\">" . $vigencia . ""; ?>
<?php } else { ?>
<span id="id_read_on_vigencia" class="sc-ui-readonly-vigencia css_vigencia_line" style="<?php echo $sStyleReadLab_vigencia; ?>"><?php echo $this->form_format_readonly("vigencia", $this->form_encode_input($this->vigencia)); ?></span><span id="id_read_off_vigencia" class="css_read_off_vigencia<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_vigencia; ?>">
 <input class="sc-js-input scFormObjectOdd css_vigencia_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_vigencia" type=text name="vigencia" value="<?php echo $this->form_encode_input($vigencia) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=11"; } ?> alt="{datatype: 'integer', maxLength: 11, thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['vigencia']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['vigencia']['symbol_fmt']; ?>, allowNegative: false, onlyNegative: false, negativePos: <?php echo (4 == $this->field_config['vigencia']['format_neg'] ? "'suffix'" : "'prefix'") ?>, alignment: 'left', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_vigencia_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_vigencia_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['fecha_vence']))
    {
        $this->nm_new_label['fecha_vence'] = "Fecha de vencimiento";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $fecha_vence = $this->fecha_vence;
   $sStyleHidden_fecha_vence = '';
   if (isset($this->nmgp_cmp_hidden['fecha_vence']) && $this->nmgp_cmp_hidden['fecha_vence'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['fecha_vence']);
       $sStyleHidden_fecha_vence = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_fecha_vence = 'display: none;';
   $sStyleReadInp_fecha_vence = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['fecha_vence']) && $this->nmgp_cmp_readonly['fecha_vence'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['fecha_vence']);
       $sStyleReadLab_fecha_vence = '';
       $sStyleReadInp_fecha_vence = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['fecha_vence']) && $this->nmgp_cmp_hidden['fecha_vence'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="fecha_vence" value="<?php echo $this->form_encode_input($fecha_vence) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_fecha_vence_line" id="hidden_field_data_fecha_vence" style="<?php echo $sStyleHidden_fecha_vence; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_fecha_vence_line" style="padding: 0px"><span class="scFormLabelOddFormat css_fecha_vence_label" style=""><span id="id_label_fecha_vence"><?php echo $this->nm_new_label['fecha_vence']; ?></span><?php if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_resoluciones_mob']['php_cmp_required']['fecha_vence']) || $_SESSION['sc_session'][$this->Ini->sc_page]['form_resoluciones_mob']['php_cmp_required']['fecha_vence'] == "on") { ?> <span class="scFormRequiredOdd">*</span> <?php }?></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["fecha_vence"]) &&  $this->nmgp_cmp_readonly["fecha_vence"] == "on") { 

 ?>
<input type="hidden" name="fecha_vence" value="<?php echo $this->form_encode_input($fecha_vence) . "\">" . $fecha_vence . ""; ?>
<?php } else { ?>
<span id="id_read_on_fecha_vence" class="sc-ui-readonly-fecha_vence css_fecha_vence_line" style="<?php echo $sStyleReadLab_fecha_vence; ?>"><?php echo $this->form_format_readonly("fecha_vence", $this->form_encode_input($fecha_vence)); ?></span><span id="id_read_off_fecha_vence" class="css_read_off_fecha_vence<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_fecha_vence; ?>"><?php
$tmp_form_data = $this->field_config['fecha_vence']['date_format'];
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

 <input class="sc-js-input scFormObjectOdd css_fecha_vence_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_fecha_vence" type=text name="fecha_vence" value="<?php echo $this->form_encode_input($fecha_vence) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=10"; } ?> alt="{datatype: 'date', dateSep: '<?php echo $this->field_config['fecha_vence']['date_sep']; ?>', dateFormat: '<?php echo $this->field_config['fecha_vence']['date_format']; ?>', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span>
</span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_fecha_vence_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_fecha_vence_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
   if (!isset($this->nm_new_label['res_electronica']))
   {
       $this->nm_new_label['res_electronica'] = "Tipo Resolución";
   }
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $res_electronica = $this->res_electronica;
   $sStyleHidden_res_electronica = '';
   if (isset($this->nmgp_cmp_hidden['res_electronica']) && $this->nmgp_cmp_hidden['res_electronica'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['res_electronica']);
       $sStyleHidden_res_electronica = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_res_electronica = 'display: none;';
   $sStyleReadInp_res_electronica = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['res_electronica']) && $this->nmgp_cmp_readonly['res_electronica'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['res_electronica']);
       $sStyleReadLab_res_electronica = '';
       $sStyleReadInp_res_electronica = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['res_electronica']) && $this->nmgp_cmp_hidden['res_electronica'] == 'off') { $sc_hidden_yes++; ?>
<input type=hidden name="res_electronica" value="<?php echo $this->form_encode_input($this->res_electronica) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_res_electronica_line" id="hidden_field_data_res_electronica" style="<?php echo $sStyleHidden_res_electronica; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_res_electronica_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_res_electronica_label" style=""><span id="id_label_res_electronica"><?php echo $this->nm_new_label['res_electronica']; ?></span><?php if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_resoluciones_mob']['php_cmp_required']['res_electronica']) || $_SESSION['sc_session'][$this->Ini->sc_page]['form_resoluciones_mob']['php_cmp_required']['res_electronica'] == "on") { ?> <span class="scFormRequiredOdd">*</span> <?php }?></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["res_electronica"]) &&  $this->nmgp_cmp_readonly["res_electronica"] == "on") { 

$res_electronica_look = "";
 if ($this->res_electronica == "1") { $res_electronica_look .= "DOC. ELECTRONICO" ;} 
 if ($this->res_electronica == "2") { $res_electronica_look .= "POS" ;} 
 if ($this->res_electronica == "3") { $res_electronica_look .= "POR COMPUTADOR" ;} 
 if ($this->res_electronica == "4") { $res_electronica_look .= "PAPEL" ;} 
 if (empty($res_electronica_look)) { $res_electronica_look = $this->res_electronica; }
?>
<input type="hidden" name="res_electronica" value="<?php echo $this->form_encode_input($res_electronica) . "\">" . $res_electronica_look . ""; ?>
<?php } else { ?>
<?php

$res_electronica_look = "";
 if ($this->res_electronica == "1") { $res_electronica_look .= "DOC. ELECTRONICO" ;} 
 if ($this->res_electronica == "2") { $res_electronica_look .= "POS" ;} 
 if ($this->res_electronica == "3") { $res_electronica_look .= "POR COMPUTADOR" ;} 
 if ($this->res_electronica == "4") { $res_electronica_look .= "PAPEL" ;} 
 if (empty($res_electronica_look)) { $res_electronica_look = $this->res_electronica; }
?>
<span id="id_read_on_res_electronica" class="css_res_electronica_line"  style="<?php echo $sStyleReadLab_res_electronica; ?>"><?php echo $this->form_format_readonly("res_electronica", $this->form_encode_input($res_electronica_look)); ?></span><span id="id_read_off_res_electronica" class="css_read_off_res_electronica<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap; <?php echo $sStyleReadInp_res_electronica; ?>">
 <span id="idAjaxSelect_res_electronica" class="<?php echo $this->classes_100perc_fields['span_select'] ?>"><select class="sc-js-input scFormObjectOdd css_res_electronica_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_res_electronica" name="res_electronica" size="1" alt="{type: 'select', enterTab: false}">
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_resoluciones_mob']['Lookup_res_electronica'][] = ''; ?>
 <option value=""></option>
 <option  value="1" <?php  if ($this->res_electronica == "1") { echo " selected" ;} ?>>DOC. ELECTRONICO</option>
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_resoluciones_mob']['Lookup_res_electronica'][] = '1'; ?>
 <option  value="2" <?php  if ($this->res_electronica == "2") { echo " selected" ;} ?>>POS</option>
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_resoluciones_mob']['Lookup_res_electronica'][] = '2'; ?>
 <option  value="3" <?php  if ($this->res_electronica == "3") { echo " selected" ;} ?>>POR COMPUTADOR</option>
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_resoluciones_mob']['Lookup_res_electronica'][] = '3'; ?>
 <option  value="4" <?php  if ($this->res_electronica == "4") { echo " selected" ;} ?>>PAPEL</option>
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_resoluciones_mob']['Lookup_res_electronica'][] = '4'; ?>
 </select></span>
</span><?php  }?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_res_electronica_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_res_electronica_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['es_pos_electronico']))
    {
        $this->nm_new_label['es_pos_electronico'] = "¿Es POS ELECTRÓNICO?";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $es_pos_electronico = $this->es_pos_electronico;
   $sStyleHidden_es_pos_electronico = '';
   if (isset($this->nmgp_cmp_hidden['es_pos_electronico']) && $this->nmgp_cmp_hidden['es_pos_electronico'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['es_pos_electronico']);
       $sStyleHidden_es_pos_electronico = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_es_pos_electronico = 'display: none;';
   $sStyleReadInp_es_pos_electronico = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['es_pos_electronico']) && $this->nmgp_cmp_readonly['es_pos_electronico'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['es_pos_electronico']);
       $sStyleReadLab_es_pos_electronico = '';
       $sStyleReadInp_es_pos_electronico = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['es_pos_electronico']) && $this->nmgp_cmp_hidden['es_pos_electronico'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="es_pos_electronico" value="<?php echo $this->form_encode_input($es_pos_electronico) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_es_pos_electronico_line" id="hidden_field_data_es_pos_electronico" style="<?php echo $sStyleHidden_es_pos_electronico; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_es_pos_electronico_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_es_pos_electronico_label" style=""><span id="id_label_es_pos_electronico"><?php echo $this->nm_new_label['es_pos_electronico']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["es_pos_electronico"]) &&  $this->nmgp_cmp_readonly["es_pos_electronico"] == "on") { 

 if ("1" == $this->es_pos_electronico) { $es_pos_electronico_look = "SI";} 
 if ("0" == $this->es_pos_electronico) { $es_pos_electronico_look = "NO";} 
?>
<input type="hidden" name="es_pos_electronico" value="<?php echo $this->form_encode_input($es_pos_electronico) . "\">" . $es_pos_electronico_look . ""; ?>
<?php } else { ?>

<?php

 if ("1" == $this->es_pos_electronico) { $es_pos_electronico_look = "SI";} 
 if ("0" == $this->es_pos_electronico) { $es_pos_electronico_look = "NO";} 
?>
<span id="id_read_on_es_pos_electronico"  class="css_es_pos_electronico_line" style="<?php echo $sStyleReadLab_es_pos_electronico; ?>"><?php echo $this->form_format_readonly("es_pos_electronico", $this->form_encode_input($es_pos_electronico_look)); ?></span><span id="id_read_off_es_pos_electronico" class="css_read_off_es_pos_electronico css_es_pos_electronico_line" style="<?php echo $sStyleReadInp_es_pos_electronico; ?>"><div id="idAjaxRadio_es_pos_electronico" style="display: inline-block"  class="css_es_pos_electronico_line">
<TABLE cellspacing=0 cellpadding=0 border=0><TR>
  <TD class="scFormDataFontOdd css_es_pos_electronico_line"><?php $tempOptionId = "id-opt-es_pos_electronico" . $sc_seq_vert . "-1"; ?>
    <input id="<?php echo $tempOptionId ?>"  class="sc-ui-radio-es_pos_electronico sc-ui-radio-es_pos_electronico" type=radio name="es_pos_electronico" value="1"
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_resoluciones_mob']['Lookup_es_pos_electronico'][] = '1'; ?>
<?php  if ("1" == $this->es_pos_electronico)  { echo " checked" ;} ?>  onClick="" ><label for="<?php echo $tempOptionId ?>">SI</label></TD>
  <TD class="scFormDataFontOdd css_es_pos_electronico_line"><?php $tempOptionId = "id-opt-es_pos_electronico" . $sc_seq_vert . "-2"; ?>
    <input id="<?php echo $tempOptionId ?>"  class="sc-ui-radio-es_pos_electronico sc-ui-radio-es_pos_electronico" type=radio name="es_pos_electronico" value="0"
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_resoluciones_mob']['Lookup_es_pos_electronico'][] = '0'; ?>
<?php  if ("0" == $this->es_pos_electronico)  { echo " checked" ;} ?>  onClick="" ><label for="<?php echo $tempOptionId ?>">NO</label></TD>
</TR></TABLE>
</div>
</span><?php  }?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_es_pos_electronico_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_es_pos_electronico_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
   if (!isset($this->nm_new_label['id_cloudx']))
   {
       $this->nm_new_label['id_cloudx'] = "Sync DIAN";
   }
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $id_cloudx = $this->id_cloudx;
   $sStyleHidden_id_cloudx = '';
   if (isset($this->nmgp_cmp_hidden['id_cloudx']) && $this->nmgp_cmp_hidden['id_cloudx'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['id_cloudx']);
       $sStyleHidden_id_cloudx = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_id_cloudx = 'display: none;';
   $sStyleReadInp_id_cloudx = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['id_cloudx']) && $this->nmgp_cmp_readonly['id_cloudx'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['id_cloudx']);
       $sStyleReadLab_id_cloudx = '';
       $sStyleReadInp_id_cloudx = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['id_cloudx']) && $this->nmgp_cmp_hidden['id_cloudx'] == 'off') { $sc_hidden_yes++; ?>
<input type=hidden name="id_cloudx" value="<?php echo $this->form_encode_input($this->id_cloudx) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>
<?php 
  if ($this->nmgp_opcao != "recarga") 
  {
      $this->id_cloudx_1 = explode(";", trim($this->id_cloudx));
  } 
  else
  {
      if (empty($this->id_cloudx))
      {
          $this->id_cloudx_1= array(); 
      } 
      else
      {
          $this->id_cloudx_1= $this->id_cloudx; 
          $this->id_cloudx= ""; 
          foreach ($this->id_cloudx_1 as $cada_id_cloudx)
          {
             if (!empty($id_cloudx))
             {
                 $this->id_cloudx.= ";"; 
             } 
             $this->id_cloudx.= $cada_id_cloudx; 
          } 
      } 
  } 
?> 

    <TD class="scFormDataOdd css_id_cloudx_line" id="hidden_field_data_id_cloudx" style="<?php echo $sStyleHidden_id_cloudx; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_id_cloudx_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_id_cloudx_label" style=""><span id="id_label_id_cloudx"><?php echo $this->nm_new_label['id_cloudx']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["id_cloudx"]) &&  $this->nmgp_cmp_readonly["id_cloudx"] == "on") { 

$id_cloudx_look = "";
 if (in_array("1", $this->id_cloudx_1))  { $id_cloudx_look .= "<br />";} 
?>
<input type="hidden" name="id_cloudx" value="<?php echo $this->form_encode_input($id_cloudx) . "\">" . $id_cloudx_look . ""; ?>
<?php } else { ?>

<?php

$id_cloudx_look = "";
 if (in_array("1", $this->id_cloudx_1))  { $id_cloudx_look .= "<br />";} 
?>
<span id="id_read_on_id_cloudx" class="css_id_cloudx_line" style="<?php echo $sStyleReadLab_id_cloudx; ?>"><?php echo $this->form_format_readonly("id_cloudx", $this->form_encode_input($id_cloudx_look)); ?></span><span id="id_read_off_id_cloudx" class="css_read_off_id_cloudx css_id_cloudx_line" style="<?php echo $sStyleReadInp_id_cloudx; ?>"><?php echo "<div id=\"idAjaxCheckbox_id_cloudx\" style=\"display: inline-block\" class=\"css_id_cloudx_line\">\r\n"; ?><TABLE cellspacing=0 cellpadding=0 border=0><TR>
  <TD class="scFormDataFontOdd css_id_cloudx_line"><?php $tempOptionId = "id-opt-id_cloudx" . $sc_seq_vert . "-1"; ?>
 <div class="sc switch">
 <input type=checkbox id="<?php echo $tempOptionId ?>" class="sc-ui-checkbox-id_cloudx sc-ui-checkbox-id_cloudx" name="id_cloudx[]" value="1"
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_resoluciones_mob']['Lookup_id_cloudx'][] = '1'; ?>
<?php  if (in_array("1", $this->id_cloudx_1))  { echo " checked" ;} ?> onClick="" ><span></span>
<label for="<?php echo $tempOptionId ?>"></label> </div>
</TD>
</TR></TABLE>
<?php echo "</div>\r\n"; ?></span><?php  }?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_id_cloudx_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_id_cloudx_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['cant_doc']))
    {
        $this->nm_new_label['cant_doc'] = "Doc. Generados";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $cant_doc = $this->cant_doc;
   $sStyleHidden_cant_doc = '';
   if (isset($this->nmgp_cmp_hidden['cant_doc']) && $this->nmgp_cmp_hidden['cant_doc'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['cant_doc']);
       $sStyleHidden_cant_doc = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_cant_doc = 'display: none;';
   $sStyleReadInp_cant_doc = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['cant_doc']) && $this->nmgp_cmp_readonly['cant_doc'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['cant_doc']);
       $sStyleReadLab_cant_doc = '';
       $sStyleReadInp_cant_doc = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['cant_doc']) && $this->nmgp_cmp_hidden['cant_doc'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="cant_doc" value="<?php echo $this->form_encode_input($cant_doc) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_cant_doc_line" id="hidden_field_data_cant_doc" style="<?php echo $sStyleHidden_cant_doc; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_cant_doc_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_cant_doc_label" style=""><span id="id_label_cant_doc"><?php echo $this->nm_new_label['cant_doc']; ?></span></span><br><input type="hidden" name="cant_doc" value="<?php echo $this->form_encode_input($cant_doc); ?>"><span id="id_ajax_label_cant_doc"><?php echo nl2br($cant_doc); ?></span>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_cant_doc_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_cant_doc_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 






<?php $sStyleHidden_cant_doc_dumb = ('' == $sStyleHidden_cant_doc) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_cant_doc_dumb" style="<?php echo $sStyleHidden_cant_doc_dumb; ?>"></TD>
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
   if (!isset($this->nm_new_label['parametro_cont']))
   {
       $this->nm_new_label['parametro_cont'] = "Validar prefijo";
   }
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $parametro_cont = $this->parametro_cont;
   $sStyleHidden_parametro_cont = '';
   if (isset($this->nmgp_cmp_hidden['parametro_cont']) && $this->nmgp_cmp_hidden['parametro_cont'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['parametro_cont']);
       $sStyleHidden_parametro_cont = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_parametro_cont = 'display: none;';
   $sStyleReadInp_parametro_cont = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['parametro_cont']) && $this->nmgp_cmp_readonly['parametro_cont'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['parametro_cont']);
       $sStyleReadLab_parametro_cont = '';
       $sStyleReadInp_parametro_cont = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['parametro_cont']) && $this->nmgp_cmp_hidden['parametro_cont'] == 'off') { $sc_hidden_yes++; ?>
<input type=hidden name="parametro_cont" value="<?php echo $this->form_encode_input($this->parametro_cont) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>
<?php 
  if ($this->nmgp_opcao != "recarga") 
  {
      $this->parametro_cont_1 = explode(";", trim($this->parametro_cont));
  } 
  else
  {
      if (empty($this->parametro_cont))
      {
          $this->parametro_cont_1= array(); 
          $this->parametro_cont= "";
      } 
      else
      {
          $this->parametro_cont_1= $this->parametro_cont; 
          $this->parametro_cont= ""; 
          foreach ($this->parametro_cont_1 as $cada_parametro_cont)
          {
             if (!empty($parametro_cont))
             {
                 $this->parametro_cont.= ";"; 
             } 
             $this->parametro_cont.= $cada_parametro_cont; 
          } 
      } 
  } 
?> 

    <TD class="scFormDataOdd css_parametro_cont_line" id="hidden_field_data_parametro_cont" style="<?php echo $sStyleHidden_parametro_cont; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_parametro_cont_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_parametro_cont_label" style=""><span id="id_label_parametro_cont"><?php echo $this->nm_new_label['parametro_cont']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["parametro_cont"]) &&  $this->nmgp_cmp_readonly["parametro_cont"] == "on") { 

$parametro_cont_look = "";
 if ($this->parametro_cont == "1") { $parametro_cont_look .= "SI" ;} 
 if (empty($parametro_cont_look)) { $parametro_cont_look = $this->parametro_cont; }
?>
<input type="hidden" name="parametro_cont" value="<?php echo $this->form_encode_input($parametro_cont) . "\">" . $parametro_cont_look . ""; ?>
<?php } else { ?>

<?php

$parametro_cont_look = "";
 if ($this->parametro_cont == "1") { $parametro_cont_look .= "SI" ;} 
 if (empty($parametro_cont_look)) { $parametro_cont_look = $this->parametro_cont; }
?>
<span id="id_read_on_parametro_cont" class="css_parametro_cont_line" style="<?php echo $sStyleReadLab_parametro_cont; ?>"><?php echo $this->form_format_readonly("parametro_cont", $this->form_encode_input($parametro_cont_look)); ?></span><span id="id_read_off_parametro_cont" class="css_read_off_parametro_cont css_parametro_cont_line" style="<?php echo $sStyleReadInp_parametro_cont; ?>"><?php echo "<div id=\"idAjaxCheckbox_parametro_cont\" style=\"display: inline-block\" class=\"css_parametro_cont_line\">\r\n"; ?><TABLE cellspacing=0 cellpadding=0 border=0><TR>
  <TD class="scFormDataFontOdd css_parametro_cont_line"><?php $tempOptionId = "id-opt-parametro_cont" . $sc_seq_vert . "-1"; ?>
 <div class="sc switch">
 <input type=checkbox id="<?php echo $tempOptionId ?>" class="sc-ui-checkbox-parametro_cont sc-ui-checkbox-parametro_cont" name="parametro_cont[]" value="1"
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_resoluciones_mob']['Lookup_parametro_cont'][] = '1'; ?>
<?php  if (in_array("1", $this->parametro_cont_1))  { echo " checked" ;} ?> onClick="" ><span></span>
<label for="<?php echo $tempOptionId ?>">SI</label> </div>
</TD>
</TR></TABLE>
<?php echo "</div>\r\n"; ?></span><?php  }?>
<span style="display: inline-block"><?php echo nmButtonOutput($this->arr_buttons, "bfieldhelp", "nm_mostra_mens('parametro_cont')", "nm_mostra_mens('parametro_cont')", "", "", "", "", "", "", "", $this->Ini->path_botoes, "", "", "", "", "");?>
</span></td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_parametro_cont_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_parametro_cont_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
   if (!isset($this->nm_new_label['pc_usar_automaticamente']))
   {
       $this->nm_new_label['pc_usar_automaticamente'] = "¿Usar automáticamente en venta?";
   }
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $pc_usar_automaticamente = $this->pc_usar_automaticamente;
   $sStyleHidden_pc_usar_automaticamente = '';
   if (isset($this->nmgp_cmp_hidden['pc_usar_automaticamente']) && $this->nmgp_cmp_hidden['pc_usar_automaticamente'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['pc_usar_automaticamente']);
       $sStyleHidden_pc_usar_automaticamente = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_pc_usar_automaticamente = 'display: none;';
   $sStyleReadInp_pc_usar_automaticamente = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['pc_usar_automaticamente']) && $this->nmgp_cmp_readonly['pc_usar_automaticamente'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['pc_usar_automaticamente']);
       $sStyleReadLab_pc_usar_automaticamente = '';
       $sStyleReadInp_pc_usar_automaticamente = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['pc_usar_automaticamente']) && $this->nmgp_cmp_hidden['pc_usar_automaticamente'] == 'off') { $sc_hidden_yes++; ?>
<input type=hidden name="pc_usar_automaticamente" value="<?php echo $this->form_encode_input($this->pc_usar_automaticamente) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>
<?php 
  if ($this->nmgp_opcao != "recarga") 
  {
      $this->pc_usar_automaticamente_1 = explode(";", trim($this->pc_usar_automaticamente));
  } 
  else
  {
      if (empty($this->pc_usar_automaticamente))
      {
          $this->pc_usar_automaticamente_1= array(); 
      } 
      else
      {
          $this->pc_usar_automaticamente_1= $this->pc_usar_automaticamente; 
          $this->pc_usar_automaticamente= ""; 
          foreach ($this->pc_usar_automaticamente_1 as $cada_pc_usar_automaticamente)
          {
             if (!empty($pc_usar_automaticamente))
             {
                 $this->pc_usar_automaticamente.= ";"; 
             } 
             $this->pc_usar_automaticamente.= $cada_pc_usar_automaticamente; 
          } 
      } 
  } 
?> 

    <TD class="scFormDataOdd css_pc_usar_automaticamente_line" id="hidden_field_data_pc_usar_automaticamente" style="<?php echo $sStyleHidden_pc_usar_automaticamente; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_pc_usar_automaticamente_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_pc_usar_automaticamente_label" style=""><span id="id_label_pc_usar_automaticamente"><?php echo $this->nm_new_label['pc_usar_automaticamente']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["pc_usar_automaticamente"]) &&  $this->nmgp_cmp_readonly["pc_usar_automaticamente"] == "on") { 

$pc_usar_automaticamente_look = "";
 if (in_array("1", $this->pc_usar_automaticamente_1))  { $pc_usar_automaticamente_look .= "<br />";} 
?>
<input type="hidden" name="pc_usar_automaticamente" value="<?php echo $this->form_encode_input($pc_usar_automaticamente) . "\">" . $pc_usar_automaticamente_look . ""; ?>
<?php } else { ?>

<?php

$pc_usar_automaticamente_look = "";
 if (in_array("1", $this->pc_usar_automaticamente_1))  { $pc_usar_automaticamente_look .= "<br />";} 
?>
<span id="id_read_on_pc_usar_automaticamente" class="css_pc_usar_automaticamente_line" style="<?php echo $sStyleReadLab_pc_usar_automaticamente; ?>"><?php echo $this->form_format_readonly("pc_usar_automaticamente", $this->form_encode_input($pc_usar_automaticamente_look)); ?></span><span id="id_read_off_pc_usar_automaticamente" class="css_read_off_pc_usar_automaticamente css_pc_usar_automaticamente_line" style="<?php echo $sStyleReadInp_pc_usar_automaticamente; ?>"><?php echo "<div id=\"idAjaxCheckbox_pc_usar_automaticamente\" style=\"display: inline-block\" class=\"css_pc_usar_automaticamente_line\">\r\n"; ?><TABLE cellspacing=0 cellpadding=0 border=0><TR>
  <TD class="scFormDataFontOdd css_pc_usar_automaticamente_line"><?php $tempOptionId = "id-opt-pc_usar_automaticamente" . $sc_seq_vert . "-1"; ?>
 <div class="sc switch">
 <input type=checkbox id="<?php echo $tempOptionId ?>" class="sc-ui-checkbox-pc_usar_automaticamente sc-ui-checkbox-pc_usar_automaticamente" name="pc_usar_automaticamente[]" value="1"
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_resoluciones_mob']['Lookup_pc_usar_automaticamente'][] = '1'; ?>
<?php  if (in_array("1", $this->pc_usar_automaticamente_1))  { echo " checked" ;} ?> onClick="" ><span></span>
<label for="<?php echo $tempOptionId ?>"></label> </div>
</TD>
</TR></TABLE>
<?php echo "</div>\r\n"; ?></span><?php  }?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_pc_usar_automaticamente_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_pc_usar_automaticamente_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
   if (!isset($this->nm_new_label['pc_mostrar_impresion']))
   {
       $this->nm_new_label['pc_mostrar_impresion'] = "¿Ocultar diálogo de impresion en venta?";
   }
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $pc_mostrar_impresion = $this->pc_mostrar_impresion;
   $sStyleHidden_pc_mostrar_impresion = '';
   if (isset($this->nmgp_cmp_hidden['pc_mostrar_impresion']) && $this->nmgp_cmp_hidden['pc_mostrar_impresion'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['pc_mostrar_impresion']);
       $sStyleHidden_pc_mostrar_impresion = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_pc_mostrar_impresion = 'display: none;';
   $sStyleReadInp_pc_mostrar_impresion = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['pc_mostrar_impresion']) && $this->nmgp_cmp_readonly['pc_mostrar_impresion'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['pc_mostrar_impresion']);
       $sStyleReadLab_pc_mostrar_impresion = '';
       $sStyleReadInp_pc_mostrar_impresion = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['pc_mostrar_impresion']) && $this->nmgp_cmp_hidden['pc_mostrar_impresion'] == 'off') { $sc_hidden_yes++; ?>
<input type=hidden name="pc_mostrar_impresion" value="<?php echo $this->form_encode_input($this->pc_mostrar_impresion) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>
<?php 
  if ($this->nmgp_opcao != "recarga") 
  {
      $this->pc_mostrar_impresion_1 = explode(";", trim($this->pc_mostrar_impresion));
  } 
  else
  {
      if (empty($this->pc_mostrar_impresion))
      {
          $this->pc_mostrar_impresion_1= array(); 
      } 
      else
      {
          $this->pc_mostrar_impresion_1= $this->pc_mostrar_impresion; 
          $this->pc_mostrar_impresion= ""; 
          foreach ($this->pc_mostrar_impresion_1 as $cada_pc_mostrar_impresion)
          {
             if (!empty($pc_mostrar_impresion))
             {
                 $this->pc_mostrar_impresion.= ";"; 
             } 
             $this->pc_mostrar_impresion.= $cada_pc_mostrar_impresion; 
          } 
      } 
  } 
?> 

    <TD class="scFormDataOdd css_pc_mostrar_impresion_line" id="hidden_field_data_pc_mostrar_impresion" style="<?php echo $sStyleHidden_pc_mostrar_impresion; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_pc_mostrar_impresion_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_pc_mostrar_impresion_label" style=""><span id="id_label_pc_mostrar_impresion"><?php echo $this->nm_new_label['pc_mostrar_impresion']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["pc_mostrar_impresion"]) &&  $this->nmgp_cmp_readonly["pc_mostrar_impresion"] == "on") { 

$pc_mostrar_impresion_look = "";
 if (in_array("1", $this->pc_mostrar_impresion_1))  { $pc_mostrar_impresion_look .= "<br />";} 
?>
<input type="hidden" name="pc_mostrar_impresion" value="<?php echo $this->form_encode_input($pc_mostrar_impresion) . "\">" . $pc_mostrar_impresion_look . ""; ?>
<?php } else { ?>

<?php

$pc_mostrar_impresion_look = "";
 if (in_array("1", $this->pc_mostrar_impresion_1))  { $pc_mostrar_impresion_look .= "<br />";} 
?>
<span id="id_read_on_pc_mostrar_impresion" class="css_pc_mostrar_impresion_line" style="<?php echo $sStyleReadLab_pc_mostrar_impresion; ?>"><?php echo $this->form_format_readonly("pc_mostrar_impresion", $this->form_encode_input($pc_mostrar_impresion_look)); ?></span><span id="id_read_off_pc_mostrar_impresion" class="css_read_off_pc_mostrar_impresion css_pc_mostrar_impresion_line" style="<?php echo $sStyleReadInp_pc_mostrar_impresion; ?>"><?php echo "<div id=\"idAjaxCheckbox_pc_mostrar_impresion\" style=\"display: inline-block\" class=\"css_pc_mostrar_impresion_line\">\r\n"; ?><TABLE cellspacing=0 cellpadding=0 border=0><TR>
  <TD class="scFormDataFontOdd css_pc_mostrar_impresion_line"><?php $tempOptionId = "id-opt-pc_mostrar_impresion" . $sc_seq_vert . "-1"; ?>
 <div class="sc switch">
 <input type=checkbox id="<?php echo $tempOptionId ?>" class="sc-ui-checkbox-pc_mostrar_impresion sc-ui-checkbox-pc_mostrar_impresion" name="pc_mostrar_impresion[]" value="1"
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_resoluciones_mob']['Lookup_pc_mostrar_impresion'][] = '1'; ?>
<?php  if (in_array("1", $this->pc_mostrar_impresion_1))  { echo " checked" ;} ?> onClick="" ><span></span>
<label for="<?php echo $tempOptionId ?>"></label> </div>
</TD>
</TR></TABLE>
<?php echo "</div>\r\n"; ?></span><?php  }?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_pc_mostrar_impresion_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_pc_mostrar_impresion_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
   if (!isset($this->nm_new_label['pc_qr_pos_a_fel']))
   {
       $this->nm_new_label['pc_qr_pos_a_fel'] = "¿Convertir POS  a FEL usando QR?";
   }
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $pc_qr_pos_a_fel = $this->pc_qr_pos_a_fel;
   $sStyleHidden_pc_qr_pos_a_fel = '';
   if (isset($this->nmgp_cmp_hidden['pc_qr_pos_a_fel']) && $this->nmgp_cmp_hidden['pc_qr_pos_a_fel'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['pc_qr_pos_a_fel']);
       $sStyleHidden_pc_qr_pos_a_fel = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_pc_qr_pos_a_fel = 'display: none;';
   $sStyleReadInp_pc_qr_pos_a_fel = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['pc_qr_pos_a_fel']) && $this->nmgp_cmp_readonly['pc_qr_pos_a_fel'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['pc_qr_pos_a_fel']);
       $sStyleReadLab_pc_qr_pos_a_fel = '';
       $sStyleReadInp_pc_qr_pos_a_fel = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['pc_qr_pos_a_fel']) && $this->nmgp_cmp_hidden['pc_qr_pos_a_fel'] == 'off') { $sc_hidden_yes++; ?>
<input type=hidden name="pc_qr_pos_a_fel" value="<?php echo $this->form_encode_input($this->pc_qr_pos_a_fel) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>
<?php 
  if ($this->nmgp_opcao != "recarga") 
  {
      $this->pc_qr_pos_a_fel_1 = explode(";", trim($this->pc_qr_pos_a_fel));
  } 
  else
  {
      if (empty($this->pc_qr_pos_a_fel))
      {
          $this->pc_qr_pos_a_fel_1= array(); 
      } 
      else
      {
          $this->pc_qr_pos_a_fel_1= $this->pc_qr_pos_a_fel; 
          $this->pc_qr_pos_a_fel= ""; 
          foreach ($this->pc_qr_pos_a_fel_1 as $cada_pc_qr_pos_a_fel)
          {
             if (!empty($pc_qr_pos_a_fel))
             {
                 $this->pc_qr_pos_a_fel.= ";"; 
             } 
             $this->pc_qr_pos_a_fel.= $cada_pc_qr_pos_a_fel; 
          } 
      } 
  } 
?> 

    <TD class="scFormDataOdd css_pc_qr_pos_a_fel_line" id="hidden_field_data_pc_qr_pos_a_fel" style="<?php echo $sStyleHidden_pc_qr_pos_a_fel; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_pc_qr_pos_a_fel_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_pc_qr_pos_a_fel_label" style=""><span id="id_label_pc_qr_pos_a_fel"><?php echo $this->nm_new_label['pc_qr_pos_a_fel']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["pc_qr_pos_a_fel"]) &&  $this->nmgp_cmp_readonly["pc_qr_pos_a_fel"] == "on") { 

$pc_qr_pos_a_fel_look = "";
 if (in_array("1", $this->pc_qr_pos_a_fel_1))  { $pc_qr_pos_a_fel_look .= "<br />";} 
?>
<input type="hidden" name="pc_qr_pos_a_fel" value="<?php echo $this->form_encode_input($pc_qr_pos_a_fel) . "\">" . $pc_qr_pos_a_fel_look . ""; ?>
<?php } else { ?>

<?php

$pc_qr_pos_a_fel_look = "";
 if (in_array("1", $this->pc_qr_pos_a_fel_1))  { $pc_qr_pos_a_fel_look .= "<br />";} 
?>
<span id="id_read_on_pc_qr_pos_a_fel" class="css_pc_qr_pos_a_fel_line" style="<?php echo $sStyleReadLab_pc_qr_pos_a_fel; ?>"><?php echo $this->form_format_readonly("pc_qr_pos_a_fel", $this->form_encode_input($pc_qr_pos_a_fel_look)); ?></span><span id="id_read_off_pc_qr_pos_a_fel" class="css_read_off_pc_qr_pos_a_fel css_pc_qr_pos_a_fel_line" style="<?php echo $sStyleReadInp_pc_qr_pos_a_fel; ?>"><?php echo "<div id=\"idAjaxCheckbox_pc_qr_pos_a_fel\" style=\"display: inline-block\" class=\"css_pc_qr_pos_a_fel_line\">\r\n"; ?><TABLE cellspacing=0 cellpadding=0 border=0><TR>
  <TD class="scFormDataFontOdd css_pc_qr_pos_a_fel_line"><?php $tempOptionId = "id-opt-pc_qr_pos_a_fel" . $sc_seq_vert . "-1"; ?>
 <div class="sc switch">
 <input type=checkbox id="<?php echo $tempOptionId ?>" class="sc-ui-checkbox-pc_qr_pos_a_fel sc-ui-checkbox-pc_qr_pos_a_fel" name="pc_qr_pos_a_fel[]" value="1"
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_resoluciones_mob']['Lookup_pc_qr_pos_a_fel'][] = '1'; ?>
<?php  if (in_array("1", $this->pc_qr_pos_a_fel_1))  { echo " checked" ;} ?> onClick="" ><span></span>
<label for="<?php echo $tempOptionId ?>"></label> </div>
</TD>
</TR></TABLE>
<?php echo "</div>\r\n"; ?></span><?php  }?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_pc_qr_pos_a_fel_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_pc_qr_pos_a_fel_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 






<?php $sStyleHidden_pc_qr_pos_a_fel_dumb = ('' == $sStyleHidden_pc_qr_pos_a_fel) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_pc_qr_pos_a_fel_dumb" style="<?php echo $sStyleHidden_pc_qr_pos_a_fel_dumb; ?>"></TD>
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
       <TD align="" valign="" class="scFormBlockFont"><?php if ('' != $this->Ini->Block_img_exp && '' != $this->Ini->Block_img_col && !$this->Ini->Export_img_zip) { echo "<table style=\"border-collapse: collapse; height: 100%; width: 100%\"><tr><td style=\"vertical-align: middle; border-width: 0px; padding: 0px 2px 0px 0px\"><img id=\"SC_blk_pdf2\" src=\"" . $this->Ini->path_icones . "/" . $this->Ini->Block_img_col . "\" style=\"border: 0px; float: left\" class=\"sc-ui-block-control\"></td><td style=\"border-width: 0px; padding: 0px; width: 100%;\" class=\"scFormBlockAlign\">"; } ?>Rango numeración<?php if ('' != $this->Ini->Block_img_exp && '' != $this->Ini->Block_img_col && !$this->Ini->Export_img_zip) { echo "</td></tr></table>"; } ?></TD>
       
      </TR>
     </TABLE>
    </TD>




   </tr>
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['valor_inicial']))
    {
        $this->nm_new_label['valor_inicial'] = "Numeración inicial";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $valor_inicial = $this->valor_inicial;
   $sStyleHidden_valor_inicial = '';
   if (isset($this->nmgp_cmp_hidden['valor_inicial']) && $this->nmgp_cmp_hidden['valor_inicial'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['valor_inicial']);
       $sStyleHidden_valor_inicial = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_valor_inicial = 'display: none;';
   $sStyleReadInp_valor_inicial = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['valor_inicial']) && $this->nmgp_cmp_readonly['valor_inicial'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['valor_inicial']);
       $sStyleReadLab_valor_inicial = '';
       $sStyleReadInp_valor_inicial = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['valor_inicial']) && $this->nmgp_cmp_hidden['valor_inicial'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="valor_inicial" value="<?php echo $this->form_encode_input($valor_inicial) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_valor_inicial_line" id="hidden_field_data_valor_inicial" style="<?php echo $sStyleHidden_valor_inicial; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_valor_inicial_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_valor_inicial_label" style=""><span id="id_label_valor_inicial"><?php echo $this->nm_new_label['valor_inicial']; ?></span><?php if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_resoluciones_mob']['php_cmp_required']['valor_inicial']) || $_SESSION['sc_session'][$this->Ini->sc_page]['form_resoluciones_mob']['php_cmp_required']['valor_inicial'] == "on") { ?> <span class="scFormRequiredOdd">*</span> <?php }?></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["valor_inicial"]) &&  $this->nmgp_cmp_readonly["valor_inicial"] == "on") { 

 ?>
<input type="hidden" name="valor_inicial" value="<?php echo $this->form_encode_input($valor_inicial) . "\">" . $valor_inicial . ""; ?>
<?php } else { ?>
<span id="id_read_on_valor_inicial" class="sc-ui-readonly-valor_inicial css_valor_inicial_line" style="<?php echo $sStyleReadLab_valor_inicial; ?>"><?php echo $this->form_format_readonly("valor_inicial", $this->form_encode_input($this->valor_inicial)); ?></span><span id="id_read_off_valor_inicial" class="css_read_off_valor_inicial<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_valor_inicial; ?>">
 <input class="sc-js-input scFormObjectOdd css_valor_inicial_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_valor_inicial" type=text name="valor_inicial" value="<?php echo $this->form_encode_input($valor_inicial) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=12"; } ?> maxlength=45 alt="{datatype: 'text', maxLength: 45, allowedChars: '<?php echo $this->allowedCharsCharset("") ?>', lettersCase: '', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_valor_inicial_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_valor_inicial_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['valor_final']))
    {
        $this->nm_new_label['valor_final'] = "Numeración final";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $valor_final = $this->valor_final;
   $sStyleHidden_valor_final = '';
   if (isset($this->nmgp_cmp_hidden['valor_final']) && $this->nmgp_cmp_hidden['valor_final'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['valor_final']);
       $sStyleHidden_valor_final = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_valor_final = 'display: none;';
   $sStyleReadInp_valor_final = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['valor_final']) && $this->nmgp_cmp_readonly['valor_final'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['valor_final']);
       $sStyleReadLab_valor_final = '';
       $sStyleReadInp_valor_final = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['valor_final']) && $this->nmgp_cmp_hidden['valor_final'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="valor_final" value="<?php echo $this->form_encode_input($valor_final) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_valor_final_line" id="hidden_field_data_valor_final" style="<?php echo $sStyleHidden_valor_final; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_valor_final_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_valor_final_label" style=""><span id="id_label_valor_final"><?php echo $this->nm_new_label['valor_final']; ?></span><?php if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_resoluciones_mob']['php_cmp_required']['valor_final']) || $_SESSION['sc_session'][$this->Ini->sc_page]['form_resoluciones_mob']['php_cmp_required']['valor_final'] == "on") { ?> <span class="scFormRequiredOdd">*</span> <?php }?></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["valor_final"]) &&  $this->nmgp_cmp_readonly["valor_final"] == "on") { 

 ?>
<input type="hidden" name="valor_final" value="<?php echo $this->form_encode_input($valor_final) . "\">" . $valor_final . ""; ?>
<?php } else { ?>
<span id="id_read_on_valor_final" class="sc-ui-readonly-valor_final css_valor_final_line" style="<?php echo $sStyleReadLab_valor_final; ?>"><?php echo $this->form_format_readonly("valor_final", $this->form_encode_input($this->valor_final)); ?></span><span id="id_read_off_valor_final" class="css_read_off_valor_final<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_valor_final; ?>">
 <input class="sc-js-input scFormObjectOdd css_valor_final_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_valor_final" type=text name="valor_final" value="<?php echo $this->form_encode_input($valor_final) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=12"; } ?> maxlength=45 alt="{datatype: 'text', maxLength: 45, allowedChars: '<?php echo $this->allowedCharsCharset("") ?>', lettersCase: '', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_valor_final_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_valor_final_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['conse_temp']))
    {
        $this->nm_new_label['conse_temp'] = "Consecutivo";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $conse_temp = $this->conse_temp;
   $sStyleHidden_conse_temp = '';
   if (isset($this->nmgp_cmp_hidden['conse_temp']) && $this->nmgp_cmp_hidden['conse_temp'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['conse_temp']);
       $sStyleHidden_conse_temp = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_conse_temp = 'display: none;';
   $sStyleReadInp_conse_temp = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['conse_temp']) && $this->nmgp_cmp_readonly['conse_temp'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['conse_temp']);
       $sStyleReadLab_conse_temp = '';
       $sStyleReadInp_conse_temp = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['conse_temp']) && $this->nmgp_cmp_hidden['conse_temp'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="conse_temp" value="<?php echo $this->form_encode_input($conse_temp) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_conse_temp_line" id="hidden_field_data_conse_temp" style="<?php echo $sStyleHidden_conse_temp; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_conse_temp_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_conse_temp_label" style=""><span id="id_label_conse_temp"><?php echo $this->nm_new_label['conse_temp']; ?></span><?php if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_resoluciones_mob']['php_cmp_required']['conse_temp']) || $_SESSION['sc_session'][$this->Ini->sc_page]['form_resoluciones_mob']['php_cmp_required']['conse_temp'] == "on") { ?> <span class="scFormRequiredOdd">*</span> <?php }?></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["conse_temp"]) &&  $this->nmgp_cmp_readonly["conse_temp"] == "on") { 

 ?>
<input type="hidden" name="conse_temp" value="<?php echo $this->form_encode_input($conse_temp) . "\">" . $conse_temp . ""; ?>
<?php } else { ?>
<span id="id_read_on_conse_temp" class="sc-ui-readonly-conse_temp css_conse_temp_line" style="<?php echo $sStyleReadLab_conse_temp; ?>"><?php echo $this->form_format_readonly("conse_temp", $this->form_encode_input($this->conse_temp)); ?></span><span id="id_read_off_conse_temp" class="css_read_off_conse_temp<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_conse_temp; ?>">
 <input class="sc-js-input scFormObjectOdd css_conse_temp_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_conse_temp" type=text name="conse_temp" value="<?php echo $this->form_encode_input($conse_temp) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=10"; } ?> maxlength=20 alt="{datatype: 'text', maxLength: 20, allowedChars: '<?php echo $this->allowedCharsCharset("") ?>', lettersCase: '', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_conse_temp_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_conse_temp_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 






<?php $sStyleHidden_conse_temp_dumb = ('' == $sStyleHidden_conse_temp) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_conse_temp_dumb" style="<?php echo $sStyleHidden_conse_temp_dumb; ?>"></TD>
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
       <TD align="" valign="" class="scFormBlockFont"><?php if ('' != $this->Ini->Block_img_exp && '' != $this->Ini->Block_img_col && !$this->Ini->Export_img_zip) { echo "<table style=\"border-collapse: collapse; height: 100%; width: 100%\"><tr><td style=\"vertical-align: middle; border-width: 0px; padding: 0px 2px 0px 0px\"><img id=\"SC_blk_pdf3\" src=\"" . $this->Ini->path_icones . "/" . $this->Ini->Block_img_col . "\" style=\"border: 0px; float: left\" class=\"sc-ui-block-control\"></td><td style=\"border-width: 0px; padding: 0px; width: 100%;\" class=\"scFormBlockAlign\">"; } ?>Notificación de vencimiento <?php if ('' != $this->Ini->Block_img_exp && '' != $this->Ini->Block_img_col && !$this->Ini->Export_img_zip) { echo "</td></tr></table>"; } ?></TD>
       
      </TR>
     </TABLE>
    </TD>




   </tr>
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['noti_dias']))
    {
        $this->nm_new_label['noti_dias'] = "Numero de días antes del vencimiento";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $noti_dias = $this->noti_dias;
   $sStyleHidden_noti_dias = '';
   if (isset($this->nmgp_cmp_hidden['noti_dias']) && $this->nmgp_cmp_hidden['noti_dias'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['noti_dias']);
       $sStyleHidden_noti_dias = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_noti_dias = 'display: none;';
   $sStyleReadInp_noti_dias = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['noti_dias']) && $this->nmgp_cmp_readonly['noti_dias'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['noti_dias']);
       $sStyleReadLab_noti_dias = '';
       $sStyleReadInp_noti_dias = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['noti_dias']) && $this->nmgp_cmp_hidden['noti_dias'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="noti_dias" value="<?php echo $this->form_encode_input($noti_dias) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_noti_dias_line" id="hidden_field_data_noti_dias" style="<?php echo $sStyleHidden_noti_dias; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_noti_dias_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_noti_dias_label" style=""><span id="id_label_noti_dias"><?php echo $this->nm_new_label['noti_dias']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["noti_dias"]) &&  $this->nmgp_cmp_readonly["noti_dias"] == "on") { 

 ?>
<input type="hidden" name="noti_dias" value="<?php echo $this->form_encode_input($noti_dias) . "\">" . $noti_dias . ""; ?>
<?php } else { ?>
<span id="id_read_on_noti_dias" class="sc-ui-readonly-noti_dias css_noti_dias_line" style="<?php echo $sStyleReadLab_noti_dias; ?>"><?php echo $this->form_format_readonly("noti_dias", $this->form_encode_input($this->noti_dias)); ?></span><span id="id_read_off_noti_dias" class="css_read_off_noti_dias<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_noti_dias; ?>">
 <input class="sc-js-input scFormObjectOdd css_noti_dias_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_noti_dias" type=text name="noti_dias" value="<?php echo $this->form_encode_input($noti_dias) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=3"; } ?> alt="{datatype: 'integer', maxLength: 3, thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['noti_dias']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['noti_dias']['symbol_fmt']; ?>, allowNegative: false, onlyNegative: false, negativePos: <?php echo (4 == $this->field_config['noti_dias']['format_neg'] ? "'suffix'" : "'prefix'") ?>, alignment: 'left', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_noti_dias_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_noti_dias_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['noti_consecu']))
    {
        $this->nm_new_label['noti_consecu'] = "Numero de consecutivos antes del vencimiento";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $noti_consecu = $this->noti_consecu;
   $sStyleHidden_noti_consecu = '';
   if (isset($this->nmgp_cmp_hidden['noti_consecu']) && $this->nmgp_cmp_hidden['noti_consecu'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['noti_consecu']);
       $sStyleHidden_noti_consecu = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_noti_consecu = 'display: none;';
   $sStyleReadInp_noti_consecu = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['noti_consecu']) && $this->nmgp_cmp_readonly['noti_consecu'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['noti_consecu']);
       $sStyleReadLab_noti_consecu = '';
       $sStyleReadInp_noti_consecu = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['noti_consecu']) && $this->nmgp_cmp_hidden['noti_consecu'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="noti_consecu" value="<?php echo $this->form_encode_input($noti_consecu) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_noti_consecu_line" id="hidden_field_data_noti_consecu" style="<?php echo $sStyleHidden_noti_consecu; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_noti_consecu_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_noti_consecu_label" style=""><span id="id_label_noti_consecu"><?php echo $this->nm_new_label['noti_consecu']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["noti_consecu"]) &&  $this->nmgp_cmp_readonly["noti_consecu"] == "on") { 

 ?>
<input type="hidden" name="noti_consecu" value="<?php echo $this->form_encode_input($noti_consecu) . "\">" . $noti_consecu . ""; ?>
<?php } else { ?>
<span id="id_read_on_noti_consecu" class="sc-ui-readonly-noti_consecu css_noti_consecu_line" style="<?php echo $sStyleReadLab_noti_consecu; ?>"><?php echo $this->form_format_readonly("noti_consecu", $this->form_encode_input($this->noti_consecu)); ?></span><span id="id_read_off_noti_consecu" class="css_read_off_noti_consecu<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_noti_consecu; ?>">
 <input class="sc-js-input scFormObjectOdd css_noti_consecu_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_noti_consecu" type=text name="noti_consecu" value="<?php echo $this->form_encode_input($noti_consecu) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=11"; } ?> alt="{datatype: 'integer', maxLength: 11, thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['noti_consecu']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['noti_consecu']['symbol_fmt']; ?>, allowNegative: false, onlyNegative: false, negativePos: <?php echo (4 == $this->field_config['noti_consecu']['format_neg'] ? "'suffix'" : "'prefix'") ?>, alignment: 'left', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_noti_consecu_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_noti_consecu_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 






<?php $sStyleHidden_noti_consecu_dumb = ('' == $sStyleHidden_noti_consecu) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_noti_consecu_dumb" style="<?php echo $sStyleHidden_noti_consecu_dumb; ?>"></TD>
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
       <TD align="" valign="" class="scFormBlockFont"><?php if ('' != $this->Ini->Block_img_exp && '' != $this->Ini->Block_img_col && !$this->Ini->Export_img_zip) { echo "<table style=\"border-collapse: collapse; height: 100%; width: 100%\"><tr><td style=\"vertical-align: middle; border-width: 0px; padding: 0px 2px 0px 0px\"><img id=\"SC_blk_pdf4\" src=\"" . $this->Ini->path_icones . "/" . $this->Ini->Block_img_col . "\" style=\"border: 0px; float: left\" class=\"sc-ui-block-control\"></td><td style=\"border-width: 0px; padding: 0px; width: 100%;\" class=\"scFormBlockAlign\">"; } ?>Detalles de operación<?php if ('' != $this->Ini->Block_img_exp && '' != $this->Ini->Block_img_col && !$this->Ini->Export_img_zip) { echo "</td></tr></table>"; } ?></TD>
       
      </TR>
     </TABLE>
    </TD>




   </tr>
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['movimiento']))
    {
        $this->nm_new_label['movimiento'] = "Tipo Documento";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $movimiento = $this->movimiento;
   $sStyleHidden_movimiento = '';
   if (isset($this->nmgp_cmp_hidden['movimiento']) && $this->nmgp_cmp_hidden['movimiento'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['movimiento']);
       $sStyleHidden_movimiento = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_movimiento = 'display: none;';
   $sStyleReadInp_movimiento = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['movimiento']) && $this->nmgp_cmp_readonly['movimiento'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['movimiento']);
       $sStyleReadLab_movimiento = '';
       $sStyleReadInp_movimiento = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['movimiento']) && $this->nmgp_cmp_hidden['movimiento'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="movimiento" value="<?php echo $this->form_encode_input($movimiento) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_movimiento_line" id="hidden_field_data_movimiento" style="<?php echo $sStyleHidden_movimiento; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_movimiento_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_movimiento_label" style=""><span id="id_label_movimiento"><?php echo $this->nm_new_label['movimiento']; ?></span><?php if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_resoluciones_mob']['php_cmp_required']['movimiento']) || $_SESSION['sc_session'][$this->Ini->sc_page]['form_resoluciones_mob']['php_cmp_required']['movimiento'] == "on") { ?> <span class="scFormRequiredOdd">*</span> <?php }?></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["movimiento"]) &&  $this->nmgp_cmp_readonly["movimiento"] == "on") { 

 if ("99" == $this->movimiento) { $movimiento_look = "AMBAS VENTAS";} 
 if ("5" == $this->movimiento) { $movimiento_look = "VENTA CONTADO";} 
 if ("6" == $this->movimiento) { $movimiento_look = "VENTA CREDITO";} 
 if ("3" == $this->movimiento) { $movimiento_look = "NOTA CREDITO";} 
 if ("4" == $this->movimiento) { $movimiento_look = "NOTA DEBITO";} 
 if ("7" == $this->movimiento) { $movimiento_look = "CONTINGENCIA";} 
 if ("8" == $this->movimiento) { $movimiento_look = "DOC. SOPORTE (COMPRA)";} 
 if ("9" == $this->movimiento) { $movimiento_look = "EVENTOS RECEPCIÓN";} 
 if ("10" == $this->movimiento) { $movimiento_look = "NOTA AJUSTE DOC. SOPORTE ";} 
?>
<input type="hidden" name="movimiento" value="<?php echo $this->form_encode_input($movimiento) . "\">" . $movimiento_look . ""; ?>
<?php } else { ?>

<?php

 if ("99" == $this->movimiento) { $movimiento_look = "AMBAS VENTAS";} 
 if ("5" == $this->movimiento) { $movimiento_look = "VENTA CONTADO";} 
 if ("6" == $this->movimiento) { $movimiento_look = "VENTA CREDITO";} 
 if ("3" == $this->movimiento) { $movimiento_look = "NOTA CREDITO";} 
 if ("4" == $this->movimiento) { $movimiento_look = "NOTA DEBITO";} 
 if ("7" == $this->movimiento) { $movimiento_look = "CONTINGENCIA";} 
 if ("8" == $this->movimiento) { $movimiento_look = "DOC. SOPORTE (COMPRA)";} 
 if ("9" == $this->movimiento) { $movimiento_look = "EVENTOS RECEPCIÓN";} 
 if ("10" == $this->movimiento) { $movimiento_look = "NOTA AJUSTE DOC. SOPORTE ";} 
?>
<span id="id_read_on_movimiento"  class="css_movimiento_line" style="<?php echo $sStyleReadLab_movimiento; ?>"><?php echo $this->form_format_readonly("movimiento", $this->form_encode_input($movimiento_look)); ?></span><span id="id_read_off_movimiento" class="css_read_off_movimiento css_movimiento_line" style="<?php echo $sStyleReadInp_movimiento; ?>"><div id="idAjaxRadio_movimiento" style="display: inline-block"  class="css_movimiento_line">
<TABLE cellspacing=0 cellpadding=0 border=0><TR>
  <TD class="scFormDataFontOdd css_movimiento_line"> <div class="sc radio">
<?php $tempOptionId = "id-opt-movimiento" . $sc_seq_vert . "-1"; ?>
    <input id="<?php echo $tempOptionId ?>"  class="sc-ui-radio-movimiento sc-ui-radio-movimiento" type=radio name="movimiento" value="99"
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_resoluciones_mob']['Lookup_movimiento'][] = '99'; ?>
<?php  if ("99" == $this->movimiento)  { echo " checked" ;} ?>  onClick="" ><span></span>
<label for="<?php echo $tempOptionId ?>">AMBAS VENTAS</label> </div>
</TD>
  <TD class="scFormDataFontOdd css_movimiento_line"> <div class="sc radio">
<?php $tempOptionId = "id-opt-movimiento" . $sc_seq_vert . "-2"; ?>
    <input id="<?php echo $tempOptionId ?>"  class="sc-ui-radio-movimiento sc-ui-radio-movimiento" type=radio name="movimiento" value="5"
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_resoluciones_mob']['Lookup_movimiento'][] = '5'; ?>
<?php  if ("5" == $this->movimiento)  { echo " checked" ;} ?>  onClick="" ><span></span>
<label for="<?php echo $tempOptionId ?>">VENTA CONTADO</label> </div>
</TD>
  <TD class="scFormDataFontOdd css_movimiento_line"> <div class="sc radio">
<?php $tempOptionId = "id-opt-movimiento" . $sc_seq_vert . "-3"; ?>
    <input id="<?php echo $tempOptionId ?>"  class="sc-ui-radio-movimiento sc-ui-radio-movimiento" type=radio name="movimiento" value="6"
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_resoluciones_mob']['Lookup_movimiento'][] = '6'; ?>
<?php  if ("6" == $this->movimiento)  { echo " checked" ;} ?>  onClick="" ><span></span>
<label for="<?php echo $tempOptionId ?>">VENTA CREDITO</label> </div>
</TD>
</TR>
<TR>
  <TD class="scFormDataFontOdd css_movimiento_line"> <div class="sc radio">
<?php $tempOptionId = "id-opt-movimiento" . $sc_seq_vert . "-4"; ?>
    <input id="<?php echo $tempOptionId ?>"  class="sc-ui-radio-movimiento sc-ui-radio-movimiento" type=radio name="movimiento" value="3"
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_resoluciones_mob']['Lookup_movimiento'][] = '3'; ?>
<?php  if ("3" == $this->movimiento)  { echo " checked" ;} ?>  onClick="" ><span></span>
<label for="<?php echo $tempOptionId ?>">NOTA CREDITO</label> </div>
</TD>
  <TD class="scFormDataFontOdd css_movimiento_line"> <div class="sc radio">
<?php $tempOptionId = "id-opt-movimiento" . $sc_seq_vert . "-5"; ?>
    <input id="<?php echo $tempOptionId ?>"  class="sc-ui-radio-movimiento sc-ui-radio-movimiento" type=radio name="movimiento" value="4"
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_resoluciones_mob']['Lookup_movimiento'][] = '4'; ?>
<?php  if ("4" == $this->movimiento)  { echo " checked" ;} ?>  onClick="" ><span></span>
<label for="<?php echo $tempOptionId ?>">NOTA DEBITO</label> </div>
</TD>
  <TD class="scFormDataFontOdd css_movimiento_line"> <div class="sc radio">
<?php $tempOptionId = "id-opt-movimiento" . $sc_seq_vert . "-6"; ?>
    <input id="<?php echo $tempOptionId ?>"  class="sc-ui-radio-movimiento sc-ui-radio-movimiento" type=radio name="movimiento" value="7"
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_resoluciones_mob']['Lookup_movimiento'][] = '7'; ?>
<?php  if ("7" == $this->movimiento)  { echo " checked" ;} ?>  onClick="" ><span></span>
<label for="<?php echo $tempOptionId ?>">CONTINGENCIA</label> </div>
</TD>
</TR>
<TR>
  <TD class="scFormDataFontOdd css_movimiento_line"> <div class="sc radio">
<?php $tempOptionId = "id-opt-movimiento" . $sc_seq_vert . "-7"; ?>
    <input id="<?php echo $tempOptionId ?>"  class="sc-ui-radio-movimiento sc-ui-radio-movimiento" type=radio name="movimiento" value="8"
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_resoluciones_mob']['Lookup_movimiento'][] = '8'; ?>
<?php  if ("8" == $this->movimiento)  { echo " checked" ;} ?>  onClick="" ><span></span>
<label for="<?php echo $tempOptionId ?>">DOC. SOPORTE (COMPRA)</label> </div>
</TD>
  <TD class="scFormDataFontOdd css_movimiento_line"> <div class="sc radio">
<?php $tempOptionId = "id-opt-movimiento" . $sc_seq_vert . "-8"; ?>
    <input id="<?php echo $tempOptionId ?>"  class="sc-ui-radio-movimiento sc-ui-radio-movimiento" type=radio name="movimiento" value="9"
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_resoluciones_mob']['Lookup_movimiento'][] = '9'; ?>
<?php  if ("9" == $this->movimiento)  { echo " checked" ;} ?>  onClick="" ><span></span>
<label for="<?php echo $tempOptionId ?>">EVENTOS RECEPCIÓN</label> </div>
</TD>
  <TD class="scFormDataFontOdd css_movimiento_line"> <div class="sc radio">
<?php $tempOptionId = "id-opt-movimiento" . $sc_seq_vert . "-9"; ?>
    <input id="<?php echo $tempOptionId ?>"  class="sc-ui-radio-movimiento sc-ui-radio-movimiento" type=radio name="movimiento" value="10"
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_resoluciones_mob']['Lookup_movimiento'][] = '10'; ?>
<?php  if ("10" == $this->movimiento)  { echo " checked" ;} ?>  onClick="" ><span></span>
<label for="<?php echo $tempOptionId ?>">NOTA AJUSTE DOC. SOPORTE </label> </div>
</TD>
</TR></TABLE>
</div>
</span><?php  }?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_movimiento_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_movimiento_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
   if (!isset($this->nm_new_label['idcentrocosto']))
   {
       $this->nm_new_label['idcentrocosto'] = "Sede de operación";
   }
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $idcentrocosto = $this->idcentrocosto;
   $sStyleHidden_idcentrocosto = '';
   if (isset($this->nmgp_cmp_hidden['idcentrocosto']) && $this->nmgp_cmp_hidden['idcentrocosto'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['idcentrocosto']);
       $sStyleHidden_idcentrocosto = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_idcentrocosto = 'display: none;';
   $sStyleReadInp_idcentrocosto = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['idcentrocosto']) && $this->nmgp_cmp_readonly['idcentrocosto'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['idcentrocosto']);
       $sStyleReadLab_idcentrocosto = '';
       $sStyleReadInp_idcentrocosto = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['idcentrocosto']) && $this->nmgp_cmp_hidden['idcentrocosto'] == 'off') { $sc_hidden_yes++; ?>
<input type=hidden name="idcentrocosto" value="<?php echo $this->form_encode_input($this->idcentrocosto) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_idcentrocosto_line" id="hidden_field_data_idcentrocosto" style="<?php echo $sStyleHidden_idcentrocosto; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_idcentrocosto_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_idcentrocosto_label" style=""><span id="id_label_idcentrocosto"><?php echo $this->nm_new_label['idcentrocosto']; ?></span><?php if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_resoluciones_mob']['php_cmp_required']['idcentrocosto']) || $_SESSION['sc_session'][$this->Ini->sc_page]['form_resoluciones_mob']['php_cmp_required']['idcentrocosto'] == "on") { ?> <span class="scFormRequiredOdd">*</span> <?php }?></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["idcentrocosto"]) &&  $this->nmgp_cmp_readonly["idcentrocosto"] == "on") { 
 
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_resoluciones_mob']['Lookup_idcentrocosto']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_resoluciones_mob']['Lookup_idcentrocosto'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_resoluciones_mob']['Lookup_idcentrocosto']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_resoluciones_mob']['Lookup_idcentrocosto'] = array(); 
}
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_resoluciones_mob']['Lookup_idcentrocosto']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_resoluciones_mob']['Lookup_idcentrocosto'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_resoluciones_mob']['Lookup_idcentrocosto']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_resoluciones_mob']['Lookup_idcentrocosto'] = array(); 
    }

   $old_value_fecha_exp = $this->fecha_exp;
   $old_value_vigencia = $this->vigencia;
   $old_value_fecha_vence = $this->fecha_vence;
   $old_value_cant_doc = $this->cant_doc;
   $old_value_noti_dias = $this->noti_dias;
   $old_value_noti_consecu = $this->noti_consecu;
   $this->nm_tira_formatacao();
   $this->nm_converte_datas(false);


   $unformatted_value_fecha_exp = $this->fecha_exp;
   $unformatted_value_vigencia = $this->vigencia;
   $unformatted_value_fecha_vence = $this->fecha_vence;
   $unformatted_value_cant_doc = $this->cant_doc;
   $unformatted_value_noti_dias = $this->noti_dias;
   $unformatted_value_noti_consecu = $this->noti_consecu;

   $parametro_cont_val_str = "";
   if (!empty($this->parametro_cont))
   {
       if (is_array($this->parametro_cont))
       {
           $Tmp_array = $this->parametro_cont;
       }
       else
       {
           $Tmp_array = explode(";", $this->parametro_cont);
       }
       $parametro_cont_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $parametro_cont_val_str)
          {
             $parametro_cont_val_str .= ", ";
          }
          $parametro_cont_val_str .= $Tmp_val_cmp;
       }
   }
   $id_cloud_val_str = "";
   if (!empty($this->id_cloud))
   {
       if (is_array($this->id_cloud))
       {
           $Tmp_array = $this->id_cloud;
       }
       else
       {
           $Tmp_array = explode(";", $this->id_cloud);
       }
       $id_cloud_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $id_cloud_val_str)
          {
             $id_cloud_val_str .= ", ";
          }
          $id_cloud_val_str .= $Tmp_val_cmp;
       }
   }
   $pc_usar_automaticamente_val_str = "";
   if (!empty($this->pc_usar_automaticamente))
   {
       if (is_array($this->pc_usar_automaticamente))
       {
           $Tmp_array = $this->pc_usar_automaticamente;
       }
       else
       {
           $Tmp_array = explode(";", $this->pc_usar_automaticamente);
       }
       $pc_usar_automaticamente_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $pc_usar_automaticamente_val_str)
          {
             $pc_usar_automaticamente_val_str .= ", ";
          }
          $pc_usar_automaticamente_val_str .= $Tmp_val_cmp;
       }
   }
   $pc_mostrar_impresion_val_str = "";
   if (!empty($this->pc_mostrar_impresion))
   {
       if (is_array($this->pc_mostrar_impresion))
       {
           $Tmp_array = $this->pc_mostrar_impresion;
       }
       else
       {
           $Tmp_array = explode(";", $this->pc_mostrar_impresion);
       }
       $pc_mostrar_impresion_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $pc_mostrar_impresion_val_str)
          {
             $pc_mostrar_impresion_val_str .= ", ";
          }
          $pc_mostrar_impresion_val_str .= $Tmp_val_cmp;
       }
   }
   $pc_qr_pos_a_fel_val_str = "";
   if (!empty($this->pc_qr_pos_a_fel))
   {
       if (is_array($this->pc_qr_pos_a_fel))
       {
           $Tmp_array = $this->pc_qr_pos_a_fel;
       }
       else
       {
           $Tmp_array = explode(";", $this->pc_qr_pos_a_fel);
       }
       $pc_qr_pos_a_fel_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $pc_qr_pos_a_fel_val_str)
          {
             $pc_qr_pos_a_fel_val_str .= ", ";
          }
          $pc_qr_pos_a_fel_val_str .= $Tmp_val_cmp;
       }
   }
   $id_cloudx_val_str = "''";
   if (!empty($this->id_cloudx))
   {
       if (is_array($this->id_cloudx))
       {
           $Tmp_array = $this->id_cloudx;
       }
       else
       {
           $Tmp_array = explode(";", $this->id_cloudx);
       }
       $id_cloudx_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $id_cloudx_val_str)
          {
             $id_cloudx_val_str .= ", ";
          }
          $id_cloudx_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $nm_comando = "SELECT codigoempresa, razonsocial  FROM centrocostos  ORDER BY razonsocial";

   $this->fecha_exp = $old_value_fecha_exp;
   $this->vigencia = $old_value_vigencia;
   $this->fecha_vence = $old_value_fecha_vence;
   $this->cant_doc = $old_value_cant_doc;
   $this->noti_dias = $old_value_noti_dias;
   $this->noti_consecu = $old_value_noti_consecu;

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
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_resoluciones_mob']['Lookup_idcentrocosto'][] = $rs->fields[0];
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
   $idcentrocosto_look = ""; 
   $todox = str_replace("?#?@?#?", "?#?@ ?#?", trim($nmgp_def_dados)) ; 
   $todo  = explode("?@?", $todox) ; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->idcentrocosto_1))
          {
              foreach ($this->idcentrocosto_1 as $tmp_idcentrocosto)
              {
                  if (trim($tmp_idcentrocosto) === trim($cadaselect[1])) { $idcentrocosto_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->idcentrocosto) === trim($cadaselect[1])) { $idcentrocosto_look .= $cadaselect[0]; } 
          $x++; 
   }

?>
<input type="hidden" name="idcentrocosto" value="<?php echo $this->form_encode_input($idcentrocosto) . "\">" . $idcentrocosto_look . ""; ?>
<?php } else { ?>
<?php
   $todo = $this->Form_lookup_idcentrocosto();
   $x = 0 ; 
   $idcentrocosto_look = ""; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->idcentrocosto_1))
          {
              foreach ($this->idcentrocosto_1 as $tmp_idcentrocosto)
              {
                  if (trim($tmp_idcentrocosto) === trim($cadaselect[1])) { $idcentrocosto_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->idcentrocosto) === trim($cadaselect[1])) { $idcentrocosto_look .= $cadaselect[0]; } 
          $x++; 
   }
          if (empty($idcentrocosto_look))
          {
              $idcentrocosto_look = $this->idcentrocosto;
          }
   $x = 0; 
   echo "<span id=\"id_read_on_idcentrocosto\" class=\"css_idcentrocosto_line\" style=\"" .  $sStyleReadLab_idcentrocosto . "\">" . $this->form_format_readonly("idcentrocosto", $this->form_encode_input($idcentrocosto_look)) . "</span><span id=\"id_read_off_idcentrocosto\" class=\"css_read_off_idcentrocosto" . $this->classes_100perc_fields['span_input'] . "\" style=\"white-space: nowrap; " . $sStyleReadInp_idcentrocosto . "\">";
   echo " <span id=\"idAjaxSelect_idcentrocosto\" class=\"" . $this->classes_100perc_fields['span_select'] . "\"><select class=\"sc-js-input scFormObjectOdd css_idcentrocosto_obj" . $this->classes_100perc_fields['input'] . "\" style=\"\" id=\"id_sc_field_idcentrocosto\" name=\"idcentrocosto\" size=\"1\" alt=\"{type: 'select', enterTab: false}\">" ; 
   echo "\r" ; 
   $_SESSION['sc_session'][$this->Ini->sc_page]['form_resoluciones_mob']['Lookup_idcentrocosto'][] = '0'; 
   echo "  <option value=\"0\">" . str_replace("<", "&lt;","Todos") . "</option>" ; 
   while (!empty($todo[$x]) && !$nm_nao_carga) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          echo "  <option value=\"$cadaselect[1]\"" ; 
          if (trim($this->idcentrocosto) === trim($cadaselect[1])) 
          {
              echo " selected" ; 
          }
          if (strtoupper($cadaselect[2]) == "S") 
          {
              if (empty($this->idcentrocosto)) 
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
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_idcentrocosto_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_idcentrocosto_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['observacion']))
    {
        $this->nm_new_label['observacion'] = "Observación";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $observacion = $this->observacion;
   $sStyleHidden_observacion = '';
   if (isset($this->nmgp_cmp_hidden['observacion']) && $this->nmgp_cmp_hidden['observacion'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['observacion']);
       $sStyleHidden_observacion = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_observacion = 'display: none;';
   $sStyleReadInp_observacion = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['observacion']) && $this->nmgp_cmp_readonly['observacion'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['observacion']);
       $sStyleReadLab_observacion = '';
       $sStyleReadInp_observacion = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['observacion']) && $this->nmgp_cmp_hidden['observacion'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="observacion" value="<?php echo $this->form_encode_input($observacion) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_observacion_line" id="hidden_field_data_observacion" style="<?php echo $sStyleHidden_observacion; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_observacion_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_observacion_label" style=""><span id="id_label_observacion"><?php echo $this->nm_new_label['observacion']; ?></span></span><br>
<?php
$observacion_val = str_replace('<br />', '__SC_BREAK_LINE__', nl2br($observacion));

?>

<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["observacion"]) &&  $this->nmgp_cmp_readonly["observacion"] == "on") { 

 ?>
<input type="hidden" name="observacion" value="<?php echo $this->form_encode_input($observacion) . "\">" . $observacion_val . ""; ?>
<?php } else { ?>
<span id="id_read_on_observacion" class="sc-ui-readonly-observacion css_observacion_line" style="<?php echo $sStyleReadLab_observacion; ?>"><?php echo $this->form_format_readonly("observacion", $this->form_encode_input($observacion_val)); ?></span><span id="id_read_off_observacion" class="css_read_off_observacion<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_observacion; ?>">
 <textarea class="sc-js-input scFormObjectOdd css_observacion_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="white-space: pre-wrap;" name="observacion" id="id_sc_field_observacion" rows="4" cols="50"
 alt="{datatype: 'text', maxLength: 255, allowedChars: '<?php echo $this->allowedCharsCharset("") ?>', lettersCase: '', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" >
<?php echo $observacion; ?>
</textarea>
</span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_observacion_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_observacion_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 






   </td></tr></table>
   </tr>
</TABLE></div><!-- bloco_f -->
</td></tr>
<tr id="sc-id-required-row"><td class="scFormPageText">
<span class="scFormRequiredOddColor">* <?php echo $this->Ini->Nm_lang['lang_othr_reqr']; ?></span>
</td></tr> 
<tr><td>
<?php
if (($this->Embutida_form || !$this->Embutida_call || $this->Grid_editavel || $this->Embutida_multi || ($this->Embutida_call && 'on' == $_SESSION['sc_session'][$this->Ini->sc_page]['form_resoluciones_mob']['embutida_liga_form_btn_nav'])) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_resoluciones_mob']['run_iframe'] != "F" && $_SESSION['sc_session'][$this->Ini->sc_page]['form_resoluciones_mob']['run_iframe'] != "R")
{
?>
    <table style="border-collapse: collapse; border-width: 0px; width: 100%"><tr><td class="scFormToolbar" style="padding: 0px; spacing: 0px">
    <table style="border-collapse: collapse; border-width: 0px; width: 100%">
    <tr> 
     <td nowrap align="left" valign="middle" width="33%" class="scFormToolbarPadding"> 
<?php
}
if (($this->Embutida_form || !$this->Embutida_call || $this->Grid_editavel || $this->Embutida_multi || ($this->Embutida_call && 'on' == $_SESSION['sc_session'][$this->Ini->sc_page]['form_resoluciones_mob']['embutida_liga_form_btn_nav'])) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_resoluciones_mob']['run_iframe'] != "F" && $_SESSION['sc_session'][$this->Ini->sc_page]['form_resoluciones_mob']['run_iframe'] != "R")
{
    $NM_btn = false;
      if ($opcao_botoes != "novo" && $this->nmgp_botoes['goto'] == "on")
      {
        $sCondStyle = '';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "birpara", "scBtnFn_sys_GridPermiteSeq()", "scBtnFn_sys_GridPermiteSeq()", "brec_b", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "", "", "", "");?>
 
<?php
?> 
   <input type="text" class="scFormToolbarInput" name="nmgp_rec_b" value="" style="width:25px;vertical-align: middle;"/> 
<?php 
      }
?> 
     </td> 
     <td nowrap align="center" valign="middle" width="33%" class="scFormToolbarPadding"> 
<?php 
    if ($opcao_botoes != "novo") {
        $sCondStyle = ($this->nmgp_botoes['first'] == "on") ? '' : 'display: none;';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "binicio", "scBtnFn_sys_format_ini()", "scBtnFn_sys_format_ini()", "sc_b_ini_b", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "__NM_HINT__ (Ctrl + Shift + &#8592;)", "sc-unique-btn-25", "", "");?>
 
<?php
        $NM_btn = true;
    }
    if ($opcao_botoes != "novo") {
        $sCondStyle = ($this->nmgp_botoes['back'] == "on") ? '' : 'display: none;';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "bretorna", "scBtnFn_sys_format_ret()", "scBtnFn_sys_format_ret()", "sc_b_ret_b", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "__NM_HINT__ (Ctrl + &#8592;)", "sc-unique-btn-26", "", "");?>
 
<?php
        $NM_btn = true;
    }
if ($opcao_botoes != "novo" && $this->nmgp_botoes['navpage'] == "on")
{
?> 
     <span nowrap id="sc_b_navpage_b" class="scFormToolbarPadding"></span> 
<?php 
}
    if ($opcao_botoes != "novo") {
        $sCondStyle = ($this->nmgp_botoes['forward'] == "on") ? '' : 'display: none;';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "bavanca", "scBtnFn_sys_format_ava()", "scBtnFn_sys_format_ava()", "sc_b_avc_b", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "__NM_HINT__ (Ctrl + &#8594;)", "sc-unique-btn-27", "", "");?>
 
<?php
        $NM_btn = true;
    }
    if ($opcao_botoes != "novo") {
        $sCondStyle = ($this->nmgp_botoes['last'] == "on") ? '' : 'display: none;';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "bfinal", "scBtnFn_sys_format_fim()", "scBtnFn_sys_format_fim()", "sc_b_fim_b", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "__NM_HINT__ (Ctrl + Shift + &#8594;)", "sc-unique-btn-28", "", "");?>
 
<?php
        $NM_btn = true;
    }
?> 
     </td> 
     <td nowrap align="right" valign="middle" width="33%" class="scFormToolbarPadding"> 
<?php 
if ($opcao_botoes != "novo" && $this->nmgp_botoes['summary'] == "on")
{
?> 
     <span nowrap id="sc_b_summary_b" class="scFormToolbarPadding"></span> 
<?php 
}
}
if (($this->Embutida_form || !$this->Embutida_call || $this->Grid_editavel || $this->Embutida_multi || ($this->Embutida_call && 'on' == $_SESSION['sc_session'][$this->Ini->sc_page]['form_resoluciones_mob']['embutida_liga_form_btn_nav'])) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_resoluciones_mob']['run_iframe'] != "F" && $_SESSION['sc_session'][$this->Ini->sc_page]['form_resoluciones_mob']['run_iframe'] != "R")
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
<?php if ('novo' != $this->nmgp_opcao || $this->Embutida_form) { ?><script>nav_atualiza(Nav_permite_ret, Nav_permite_ava, 'b');</script><?php } ?>
<?php if (('novo' != $this->nmgp_opcao || $this->Embutida_form) && !$this->nmgp_form_empty && $_SESSION['sc_session'][$this->Ini->sc_page]['form_resoluciones_mob']['run_iframe'] != "R" && $_SESSION['sc_session'][$this->Ini->sc_page]['form_resoluciones_mob']['run_iframe'] != "F") { if ('parcial' == $this->form_paginacao) {?><script>summary_atualiza(<?php echo ($_SESSION['sc_session'][$this->Ini->sc_page]['form_resoluciones_mob']['reg_start'] + 1). ", " . $_SESSION['sc_session'][$this->Ini->sc_page]['form_resoluciones_mob']['reg_qtd'] . ", " . ($_SESSION['sc_session'][$this->Ini->sc_page]['form_resoluciones_mob']['total'] + 1)?>);</script><?php }} ?>
<?php if (('novo' != $this->nmgp_opcao || $this->Embutida_form) && !$this->nmgp_form_empty && $_SESSION['sc_session'][$this->Ini->sc_page]['form_resoluciones_mob']['run_iframe'] != "R" && $_SESSION['sc_session'][$this->Ini->sc_page]['form_resoluciones_mob']['run_iframe'] != "F") { if ('total' == $this->form_paginacao) {?><script>summary_atualiza(1, <?php echo $this->sc_max_reg . ", " . $this->sc_max_reg?>);</script><?php }} ?>
<?php if (('novo' != $this->nmgp_opcao || $this->Embutida_form) && !$this->nmgp_form_empty && $_SESSION['sc_session'][$this->Ini->sc_page]['form_resoluciones_mob']['run_iframe'] != "R" && $_SESSION['sc_session'][$this->Ini->sc_page]['form_resoluciones_mob']['run_iframe'] != "F") { ?><script>navpage_atualiza('<?php echo $this->SC_nav_page ?>');</script><?php } ?>
</td></tr> 
</table> 
</div> 
</td> 
</tr> 
</table> 

<div id="id_debug_window" style="display: none; position: absolute; left: 50px; top: 50px"><table class="scFormMessageTable">
<tr><td class="scFormMessageTitle"><?php echo nmButtonOutput($this->arr_buttons, "berrm_clse", "scAjaxHideDebug()", "scAjaxHideDebug()", "", "", "", "", "", "", "", $this->Ini->path_botoes, "", "", "", "", "");?>
&nbsp;&nbsp;Output</td></tr>
<tr><td class="scFormMessageMessage" style="padding: 0px; vertical-align: top"><div style="padding: 2px; height: 200px; width: 350px; overflow: auto" id="id_debug_text"></div></td></tr>
</table></div>

</form> 
<script> 
<?php
  $nm_sc_blocos_da_pag = array(0,1,2,3,4);

  foreach ($this->Ini->nm_hidden_blocos as $bloco => $hidden)
  {
      if ($hidden == "off" && in_array($bloco, $nm_sc_blocos_da_pag))
      {
          echo "document.getElementById('hidden_bloco_" . $bloco . "').style.display = 'none';";
          if (isset($nm_sc_blocos_aba[$bloco]))
          {
               echo "document.getElementById('id_tabs_" . $nm_sc_blocos_aba[$bloco] . "_" . $bloco . "').style.display = 'none';";
          }
      }
  }
?>
</script> 
<script>
<?php
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_resoluciones_mob']['masterValue']))
{
    if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_resoluciones_mob']['dashboard_info']['under_dashboard']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_resoluciones_mob']['dashboard_info']['under_dashboard']) {
?>
var dbParentFrame = $(parent.document).find("[name='<?php echo $_SESSION['sc_session'][$this->Ini->sc_page]['form_resoluciones_mob']['dashboard_info']['parent_widget']; ?>']");
if (dbParentFrame && dbParentFrame[0] && dbParentFrame[0].contentWindow.scAjaxDetailValue)
{
<?php
        foreach ($_SESSION['sc_session'][$this->Ini->sc_page]['form_resoluciones_mob']['masterValue'] as $cmp_master => $val_master)
        {
?>
    dbParentFrame[0].contentWindow.scAjaxDetailValue('<?php echo $cmp_master ?>', '<?php echo $val_master ?>');
<?php
        }
        unset($_SESSION['sc_session'][$this->Ini->sc_page]['form_resoluciones_mob']['masterValue']);
?>
}
<?php
    }
    else {
?>
if (parent && parent.scAjaxDetailValue)
{
<?php
        foreach ($_SESSION['sc_session'][$this->Ini->sc_page]['form_resoluciones_mob']['masterValue'] as $cmp_master => $val_master)
        {
?>
    parent.scAjaxDetailValue('<?php echo $cmp_master ?>', '<?php echo $val_master ?>');
<?php
        }
        unset($_SESSION['sc_session'][$this->Ini->sc_page]['form_resoluciones_mob']['masterValue']);
?>
}
<?php
    }
}
?>
function updateHeaderFooter(sFldName, sFldValue)
{
  if (sFldValue[0] && sFldValue[0]["value"])
  {
    sFldValue = sFldValue[0]["value"];
  }
}
</script>
<?php
if (isset($_POST['master_nav']) && 'on' == $_POST['master_nav'])
{
    if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_resoluciones_mob']['dashboard_info']['under_dashboard']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_resoluciones_mob']['dashboard_info']['under_dashboard']) {
?>
<script>
 var dbParentFrame = $(parent.document).find("[name='<?php echo $_SESSION['sc_session'][$this->Ini->sc_page]['form_resoluciones_mob']['dashboard_info']['parent_widget']; ?>']");
 dbParentFrame[0].contentWindow.scAjaxDetailStatus("form_resoluciones_mob");
</script>
<?php
    }
    else {
        $sTamanhoIframe = isset($_POST['sc_ifr_height']) && '' != $_POST['sc_ifr_height'] ? '"' . $_POST['sc_ifr_height'] . '"' : '$(document).innerHeight()';
?>
<script>
 parent.scAjaxDetailStatus("form_resoluciones_mob");
 parent.scAjaxDetailHeight("form_resoluciones_mob", <?php echo $sTamanhoIframe; ?>);
</script>
<?php
    }
}
elseif (isset($_GET['script_case_detail']) && 'Y' == $_GET['script_case_detail'])
{
    if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_resoluciones_mob']['dashboard_info']['under_dashboard']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_resoluciones_mob']['dashboard_info']['under_dashboard']) {
    }
    else {
    $sTamanhoIframe = isset($_GET['sc_ifr_height']) && '' != $_GET['sc_ifr_height'] ? '"' . $_GET['sc_ifr_height'] . '"' : '$(document).innerHeight()';
?>
<script>
 if (0 == <?php echo $sTamanhoIframe; ?>) {
  setTimeout(function() {
   parent.scAjaxDetailHeight("form_resoluciones_mob", <?php echo $sTamanhoIframe; ?>);
  }, 100);
 }
 else {
  parent.scAjaxDetailHeight("form_resoluciones_mob", <?php echo $sTamanhoIframe; ?>);
 }
</script>
<?php
    }
}
?>
<?php
if (isset($this->NM_ajax_info['displayMsg']) && $this->NM_ajax_info['displayMsg'])
{
    $isToast   = isset($this->NM_ajax_info['displayMsgToast']) && $this->NM_ajax_info['displayMsgToast'] ? 'true' : 'false';
    $toastType = $isToast && isset($this->NM_ajax_info['displayMsgToastType']) ? $this->NM_ajax_info['displayMsgToastType'] : '';
?>
<script type="text/javascript">
_scAjaxShowMessage({title: scMsgDefTitle, message: "<?php echo $this->NM_ajax_info['displayMsgTxt']; ?>", isModal: false, timeout: sc_ajaxMsgTime, showButton: false, buttonLabel: "Ok", topPos: 0, leftPos: 0, width: 0, height: 0, redirUrl: "", redirTarget: "", redirParam: "", showClose: false, showBodyIcon: true, isToast: <?php echo $isToast ?>, toastPos: "", type: "<?php echo $toastType ?>"});
</script>
<?php
}
?>
<?php
if ('' != $this->scFormFocusErrorName)
{
?>
<script>
scAjaxFocusError();
</script>
<?php
}
?>
<script type='text/javascript'>
bLigEditLookupCall = <?php if ($this->lig_edit_lookup_call) { ?>true<?php } else { ?>false<?php } ?>;
function scLigEditLookupCall()
{
<?php
if ($this->lig_edit_lookup && isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_resoluciones_mob']['sc_modal']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_resoluciones_mob']['sc_modal'])
{
?>
  parent.<?php echo $this->lig_edit_lookup_cb; ?>(<?php echo $this->lig_edit_lookup_row; ?>);
<?php
}
elseif ($this->lig_edit_lookup)
{
?>
  opener.<?php echo $this->lig_edit_lookup_cb; ?>(<?php echo $this->lig_edit_lookup_row; ?>);
<?php
}
?>
}
if (bLigEditLookupCall)
{
  scLigEditLookupCall();
}
<?php
if (isset($this->redir_modal) && !empty($this->redir_modal))
{
    echo $this->redir_modal;
}
?>
</script>
<?php
if ($this->nmgp_form_empty) {
?>
<script type="text/javascript">
scAjax_displayEmptyForm();
</script>
<?php
}
?>
<script type="text/javascript">
	function scBtnFn_sys_format_exc() {
		if ($("#sc_b_del_t.sc-unique-btn-1").length && $("#sc_b_del_t.sc-unique-btn-1").is(":visible")) {
			nm_atualiza ('excluir');
			 return;
		}
		if ($("#sc_b_del_t.sc-unique-btn-15").length && $("#sc_b_del_t.sc-unique-btn-15").is(":visible")) {
			nm_atualiza ('excluir');
			 return;
		}
	}
	function scBtnFn_sys_format_inc() {
		if ($("#sc_b_new_t.sc-unique-btn-2").length && $("#sc_b_new_t.sc-unique-btn-2").is(":visible")) {
			nm_move ('novo');
			 return;
		}
		if ($("#sc_b_ins_t.sc-unique-btn-3").length && $("#sc_b_ins_t.sc-unique-btn-3").is(":visible")) {
			nm_atualiza ('incluir');
			 return;
		}
		if ($("#sc_b_new_t.sc-unique-btn-16").length && $("#sc_b_new_t.sc-unique-btn-16").is(":visible")) {
			nm_move ('novo');
			 return;
		}
		if ($("#sc_b_ins_t.sc-unique-btn-17").length && $("#sc_b_ins_t.sc-unique-btn-17").is(":visible")) {
			nm_atualiza ('incluir');
			 return;
		}
	}
	function scBtnFn_sys_format_cnl() {
		if ($("#sc_b_sai_t.sc-unique-btn-4").length && $("#sc_b_sai_t.sc-unique-btn-4").is(":visible")) {
			<?php echo $this->NM_cancel_insert_new ?> document.F5.submit();
			 return;
		}
		if ($("#sc_b_sai_t.sc-unique-btn-18").length && $("#sc_b_sai_t.sc-unique-btn-18").is(":visible")) {
			<?php echo $this->NM_cancel_insert_new ?> document.F5.submit();
			 return;
		}
	}
	function scBtnFn_sys_format_alt() {
		if ($("#sc_b_upd_t.sc-unique-btn-5").length && $("#sc_b_upd_t.sc-unique-btn-5").is(":visible")) {
			nm_atualiza ('alterar');
			 return;
		}
		if ($("#sc_b_upd_t.sc-unique-btn-19").length && $("#sc_b_upd_t.sc-unique-btn-19").is(":visible")) {
			nm_atualiza ('alterar');
			 return;
		}
	}
	function scBtnFn_sys_format_hlp() {
		if ($("#sc_b_hlp_t").length && $("#sc_b_hlp_t").is(":visible")) {
			window.open('<?php echo $this->url_webhelp; ?>', '', 'resizable, scrollbars'); 
			 return;
		}
	}
	function scBtnFn_sys_format_sai() {
		if ($("#sc_b_sai_t.sc-unique-btn-6").length && $("#sc_b_sai_t.sc-unique-btn-6").is(":visible")) {
			scFormClose_F5('<?php echo $nm_url_saida; ?>');
			 return;
		}
		if ($("#sc_b_sai_t.sc-unique-btn-7").length && $("#sc_b_sai_t.sc-unique-btn-7").is(":visible")) {
			scFormClose_F5('<?php echo $nm_url_saida; ?>');
			 return;
		}
		if ($("#sc_b_sai_t.sc-unique-btn-8").length && $("#sc_b_sai_t.sc-unique-btn-8").is(":visible")) {
			scFormClose_F6('<?php echo $nm_url_saida; ?>'); return false;
			 return;
		}
		if ($("#sc_b_sai_t.sc-unique-btn-9").length && $("#sc_b_sai_t.sc-unique-btn-9").is(":visible")) {
			scFormClose_F6('<?php echo $nm_url_saida; ?>'); return false;
			 return;
		}
		if ($("#sc_b_sai_t.sc-unique-btn-10").length && $("#sc_b_sai_t.sc-unique-btn-10").is(":visible")) {
			scFormClose_F6('<?php echo $nm_url_saida; ?>'); return false;
			 return;
		}
		if ($("#sc_b_sai_t.sc-unique-btn-20").length && $("#sc_b_sai_t.sc-unique-btn-20").is(":visible")) {
			scFormClose_F5('<?php echo $nm_url_saida; ?>');
			 return;
		}
		if ($("#sc_b_sai_t.sc-unique-btn-21").length && $("#sc_b_sai_t.sc-unique-btn-21").is(":visible")) {
			scFormClose_F5('<?php echo $nm_url_saida; ?>');
			 return;
		}
		if ($("#sc_b_sai_t.sc-unique-btn-22").length && $("#sc_b_sai_t.sc-unique-btn-22").is(":visible")) {
			scFormClose_F6('<?php echo $nm_url_saida; ?>'); return false;
			 return;
		}
		if ($("#sc_b_sai_t.sc-unique-btn-23").length && $("#sc_b_sai_t.sc-unique-btn-23").is(":visible")) {
			scFormClose_F6('<?php echo $nm_url_saida; ?>'); return false;
			 return;
		}
		if ($("#sc_b_sai_t.sc-unique-btn-24").length && $("#sc_b_sai_t.sc-unique-btn-24").is(":visible")) {
			scFormClose_F6('<?php echo $nm_url_saida; ?>'); return false;
			 return;
		}
	}
	function scBtnFn_sys_GridPermiteSeq() {
		if ($("#brec_b").length && $("#brec_b").is(":visible")) {
			nm_navpage(document.F1.nmgp_rec_b.value, 'P'); document.F1.nmgp_rec_b.value = '';
			 return;
		}
	}
	function scBtnFn_sys_format_ini() {
		if ($("#sc_b_ini_b.sc-unique-btn-11").length && $("#sc_b_ini_b.sc-unique-btn-11").is(":visible")) {
			nm_move ('inicio');
			 return;
		}
		if ($("#sc_b_ini_b.sc-unique-btn-25").length && $("#sc_b_ini_b.sc-unique-btn-25").is(":visible")) {
			nm_move ('inicio');
			 return;
		}
	}
	function scBtnFn_sys_format_ret() {
		if ($("#sc_b_ret_b.sc-unique-btn-12").length && $("#sc_b_ret_b.sc-unique-btn-12").is(":visible")) {
			nm_move ('retorna');
			 return;
		}
		if ($("#sc_b_ret_b.sc-unique-btn-26").length && $("#sc_b_ret_b.sc-unique-btn-26").is(":visible")) {
			nm_move ('retorna');
			 return;
		}
	}
	function scBtnFn_sys_format_ava() {
		if ($("#sc_b_avc_b.sc-unique-btn-13").length && $("#sc_b_avc_b.sc-unique-btn-13").is(":visible")) {
			nm_move ('avanca');
			 return;
		}
		if ($("#sc_b_avc_b.sc-unique-btn-27").length && $("#sc_b_avc_b.sc-unique-btn-27").is(":visible")) {
			nm_move ('avanca');
			 return;
		}
	}
	function scBtnFn_sys_format_fim() {
		if ($("#sc_b_fim_b.sc-unique-btn-14").length && $("#sc_b_fim_b.sc-unique-btn-14").is(":visible")) {
			nm_move ('final');
			 return;
		}
		if ($("#sc_b_fim_b.sc-unique-btn-28").length && $("#sc_b_fim_b.sc-unique-btn-28").is(":visible")) {
			nm_move ('final');
			 return;
		}
	}
</script>
<script type="text/javascript">
$(function() {
 $("#sc-id-mobile-in").mouseover(function() {
  $(this).css("cursor", "pointer");
 }).click(function() {
  scMobileDisplayControl("in");
 });
 $("#sc-id-mobile-out").mouseover(function() {
  $(this).css("cursor", "pointer");
 }).click(function() {
  scMobileDisplayControl("out");
 });
});
function scMobileDisplayControl(sOption) {
 $("#sc-id-mobile-control").val(sOption);
 nm_atualiza("recarga_mobile");
}
</script>
<?php
       if (isset($_SESSION['scriptcase']['device_mobile']) && $_SESSION['scriptcase']['device_mobile'])
       {
?>
<span id="sc-id-mobile-out"><?php echo $this->Ini->Nm_lang['lang_version_web']; ?></span>
<?php
       }
?>
<?php
$_SESSION['sc_session'][$this->Ini->sc_page]['form_resoluciones_mob']['buttonStatus'] = $this->nmgp_botoes;
?>
<script type="text/javascript">
   function sc_session_redir(url_redir)
   {
       if (window.parent && window.parent.document != window.document && typeof window.parent.sc_session_redir === 'function')
       {
           window.parent.sc_session_redir(url_redir);
       }
       else
       {
           if (window.opener && typeof window.opener.sc_session_redir === 'function')
           {
               window.close();
               window.opener.sc_session_redir(url_redir);
           }
           else
           {
               window.location = url_redir;
           }
       }
   }
</script>
</body> 
</html> 
