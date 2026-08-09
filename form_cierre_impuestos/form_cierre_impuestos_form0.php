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
 <TITLE><?php if ('novo' == $this->nmgp_opcao) { echo strip_tags("CIERRE IMPUESTOS. (IVA - RETENCIONES)"); } else { echo strip_tags("CIERRE IMPUESTOS. (IVA - RETENCIONES)"); } ?></TITLE>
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
.css_read_off_fecha_cierre button {
	background-color: transparent;
	border: 0;
	padding: 0
}
.css_read_off_fecha_ini button {
	background-color: transparent;
	border: 0;
	padding: 0
}
.css_read_off_fecha_fin button {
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
 if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_cierre_impuestos']['embutida_pdf']))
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
 <link rel="stylesheet" type="text/css" href="<?php echo $this->Ini->path_link ?>form_cierre_impuestos/form_cierre_impuestos_<?php echo strtolower($_SESSION['scriptcase']['reg_conf']['css_dir']) ?>.css" />

<script>
var scFocusFirstErrorField = false;
var scFocusFirstErrorName  = "<?php echo $this->scFormFocusErrorName; ?>";
</script>

<?php
include_once("form_cierre_impuestos_sajax_js.php");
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
<?php

include_once('form_cierre_impuestos_jquery.php');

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

  $("#hidden_bloco_1,#hidden_bloco_2,#hidden_bloco_3,#hidden_bloco_4").each(function() {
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
    "hidden_bloco_1": true,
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

 function addAutocomplete(elem) {


  $(".sc-ui-autocomp-tercero", elem).on("focus", function() {
   var sId = $(this).attr("id").substr(6);
   scEventControl_data[sId]["autocomp"] = true;
  }).on("blur", function() {
   var sId = $(this).attr("id").substr(6), sRow = "tercero" != sId ? sId.substr(7) : "";
   if ("" == $(this).val()) {
    var hasChanged = "" != $("#id_sc_field_" + sId).val();
    $("#id_sc_field_" + sId).val("");
    if (hasChanged) {
     if ('function' == typeof do_ajax_form_cierre_impuestos_event_tercero_onchange) { do_ajax_form_cierre_impuestos_event_tercero_onchange(sRow); }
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
     url: "form_cierre_impuestos.php",
     dataType: "json",
     data: {
      term: request.term,
      nmgp_opcao: "ajax_autocomp",
      nmgp_parms: "NM_ajax_opcao?#?autocomp_tercero",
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
    var sId = $(this).attr("id").substr(6), sRow = 'tercero' != sId ? sId.substr(7) : '';
    $("#id_sc_field_" + sId).val(ui.item.value);
    $(this).val(ui.item.label);
    event.preventDefault();
   },
   select: function (event, ui) {
    var sId = $(this).attr("id").substr(6), sRow = 'tercero' != sId ? sId.substr(7) : '';
    $("#id_sc_field_" + sId).val(ui.item.value);
    $(this).val(ui.item.label);
    event.preventDefault();
    $("#id_sc_field_" + sId).trigger("focus");
   }
  });
  $("#id_ac_tercero", elem).on("focus", function() {
    $("#id_sc_field_tercero").trigger("focus");
  }).on("blur", function() {
    $("#id_sc_field_tercero").trigger("blur");
  });

  $(".sc-ui-autocomp-cta_cierre", elem).on("focus", function() {
   var sId = $(this).attr("id").substr(6);
   scEventControl_data[sId]["autocomp"] = true;
  }).on("blur", function() {
   var sId = $(this).attr("id").substr(6), sRow = "cta_cierre" != sId ? sId.substr(10) : "";
   if ("" == $(this).val()) {
    var hasChanged = "" != $("#id_sc_field_" + sId).val();
    $("#id_sc_field_" + sId).val("");
    if (hasChanged) {
     if ('function' == typeof do_ajax_form_cierre_impuestos_event_cta_cierre_onchange) { do_ajax_form_cierre_impuestos_event_cta_cierre_onchange(sRow); }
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
     url: "form_cierre_impuestos.php",
     dataType: "json",
     data: {
      term: request.term,
      nmgp_opcao: "ajax_autocomp",
      nmgp_parms: "NM_ajax_opcao?#?autocomp_cta_cierre",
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
    var sId = $(this).attr("id").substr(6), sRow = 'cta_cierre' != sId ? sId.substr(10) : '';
    $("#id_sc_field_" + sId).val(ui.item.value);
    $(this).val(ui.item.label);
    event.preventDefault();
   },
   select: function (event, ui) {
    var sId = $(this).attr("id").substr(6), sRow = 'cta_cierre' != sId ? sId.substr(10) : '';
    $("#id_sc_field_" + sId).val(ui.item.value);
    $(this).val(ui.item.label);
    event.preventDefault();
    $("#id_sc_field_" + sId).trigger("focus");
   }
  });
  $("#id_ac_cta_cierre", elem).on("focus", function() {
    $("#id_sc_field_cta_cierre").trigger("focus");
  }).on("blur", function() {
    $("#id_sc_field_cta_cierre").trigger("blur");
  });

  $(".sc-ui-autocomp-cta_contable_gastos", elem).on("focus", function() {
   var sId = $(this).attr("id").substr(6);
   scEventControl_data[sId]["autocomp"] = true;
  }).on("blur", function() {
   var sId = $(this).attr("id").substr(6), sRow = "cta_contable_gastos" != sId ? sId.substr(19) : "";
   if ("" == $(this).val()) {
    var hasChanged = "" != $("#id_sc_field_" + sId).val();
    $("#id_sc_field_" + sId).val("");
    if (hasChanged) {
     if ('function' == typeof do_ajax_form_cierre_impuestos_event_cta_contable_gastos_onchange) { do_ajax_form_cierre_impuestos_event_cta_contable_gastos_onchange(sRow); }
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
     url: "form_cierre_impuestos.php",
     dataType: "json",
     data: {
      term: request.term,
      nmgp_opcao: "ajax_autocomp",
      nmgp_parms: "NM_ajax_opcao?#?autocomp_cta_contable_gastos",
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
    var sId = $(this).attr("id").substr(6), sRow = 'cta_contable_gastos' != sId ? sId.substr(19) : '';
    $("#id_sc_field_" + sId).val(ui.item.value);
    $(this).val(ui.item.label);
    event.preventDefault();
   },
   select: function (event, ui) {
    var sId = $(this).attr("id").substr(6), sRow = 'cta_contable_gastos' != sId ? sId.substr(19) : '';
    $("#id_sc_field_" + sId).val(ui.item.value);
    $(this).val(ui.item.label);
    event.preventDefault();
    $("#id_sc_field_" + sId).trigger("focus");
   }
  });
  $("#id_ac_cta_contable_gastos", elem).on("focus", function() {
    $("#id_sc_field_cta_contable_gastos").trigger("focus");
  }).on("blur", function() {
    $("#id_sc_field_cta_contable_gastos").trigger("blur");
  });
}
</script>
</HEAD>
<?php
$str_iframe_body = ('F' == $_SESSION['sc_session'][$this->Ini->sc_page]['form_cierre_impuestos']['run_iframe'] || 'R' == $_SESSION['sc_session'][$this->Ini->sc_page]['form_cierre_impuestos']['run_iframe']) ? 'margin: 2px;' : '';
 if (isset($_SESSION['nm_aba_bg_color']))
 {
     $this->Ini->cor_bg_grid = $_SESSION['nm_aba_bg_color'];
     $this->Ini->img_fun_pag = $_SESSION['nm_aba_bg_img'];
 }
if ($GLOBALS["erro_incl"] == 1)
{
    $this->nmgp_opcao = "novo";
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_cierre_impuestos']['opc_ant'] = "novo";
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_cierre_impuestos']['recarga'] = "novo";
}
if (empty($_SESSION['sc_session'][$this->Ini->sc_page]['form_cierre_impuestos']['recarga']))
{
    $opcao_botoes = $this->nmgp_opcao;
}
else
{
    $opcao_botoes = $_SESSION['sc_session'][$this->Ini->sc_page]['form_cierre_impuestos']['recarga'];
}
    $remove_margin = isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_cierre_impuestos']['dashboard_info']['remove_margin']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_cierre_impuestos']['dashboard_info']['remove_margin'] ? 'margin: 0; ' : '';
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
 include_once("form_cierre_impuestos_js0.php");
?>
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
               action="./" 
               target="_self">
<input type="hidden" name="nmgp_url_saida" value="">
<?php
if ('novo' == $this->nmgp_opcao || 'incluir' == $this->nmgp_opcao)
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_cierre_impuestos']['insert_validation'] = md5(time() . rand(1, 99999));
?>
<input type="hidden" name="nmgp_ins_valid" value="<?php echo $_SESSION['sc_session'][$this->Ini->sc_page]['form_cierre_impuestos']['insert_validation']; ?>">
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
$_SESSION['scriptcase']['error_span_title']['form_cierre_impuestos'] = $this->Ini->Error_icon_span;
$_SESSION['scriptcase']['error_icon_title']['form_cierre_impuestos'] = '' != $this->Ini->Err_ico_title ? $this->Ini->path_icones . '/' . $this->Ini->Err_ico_title : '';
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
  if (!$this->Embutida_call && (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_cierre_impuestos']['mostra_cab']) || $_SESSION['sc_session'][$this->Ini->sc_page]['form_cierre_impuestos']['mostra_cab'] != "N") && (!$_SESSION['sc_session'][$this->Ini->sc_page]['form_cierre_impuestos']['dashboard_info']['under_dashboard'] || !$_SESSION['sc_session'][$this->Ini->sc_page]['form_cierre_impuestos']['dashboard_info']['compact_mode'] || $_SESSION['sc_session'][$this->Ini->sc_page]['form_cierre_impuestos']['dashboard_info']['maximized']))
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
        	<td id="lin1_col1" class="scFormHeaderFont"><span><?php if ($this->nmgp_opcao == "novo") { echo "CIERRE IMPUESTOS. (IVA - RETENCIONES)"; } else { echo "CIERRE IMPUESTOS. (IVA - RETENCIONES)"; } ?></span></td>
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
if (($this->Embutida_form || !$this->Embutida_call || $this->Grid_editavel || $this->Embutida_multi || ($this->Embutida_call && 'on' == $_SESSION['sc_session'][$this->Ini->sc_page]['form_cierre_impuestos']['embutida_liga_form_btn_nav'])) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_cierre_impuestos']['run_iframe'] != "F" && $_SESSION['sc_session'][$this->Ini->sc_page]['form_cierre_impuestos']['run_iframe'] != "R")
{
?>
    <table style="border-collapse: collapse; border-width: 0px; width: 100%"><tr><td class="scFormToolbar" style="padding: 0px; spacing: 0px">
    <table style="border-collapse: collapse; border-width: 0px; width: 100%">
    <tr> 
     <td nowrap align="left" valign="middle" width="33%" class="scFormToolbarPadding"> 
<?php
}
if (($this->Embutida_form || !$this->Embutida_call || $this->Grid_editavel || $this->Embutida_multi || ($this->Embutida_call && 'on' == $_SESSION['sc_session'][$this->Ini->sc_page]['form_cierre_impuestos']['embutida_liga_form_btn_nav'])) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_cierre_impuestos']['run_iframe'] != "F" && $_SESSION['sc_session'][$this->Ini->sc_page]['form_cierre_impuestos']['run_iframe'] != "R")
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
    if (($opcao_botoes == "novo") && (isset($_SESSION['scriptcase']['nm_sc_retorno']) && !empty($_SESSION['scriptcase']['nm_sc_retorno']) && ($nm_apl_dependente != 1 || $this->nm_Start_new) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_cierre_impuestos']['run_iframe'] != "F" && $_SESSION['sc_session'][$this->Ini->sc_page]['form_cierre_impuestos']['run_iframe'] != "R") && (!$this->Embutida_call) && ((!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_cierre_impuestos']['dashboard_info']['under_dashboard']) || !$_SESSION['sc_session'][$this->Ini->sc_page]['form_cierre_impuestos']['dashboard_info']['under_dashboard']))) {
        $sCondStyle = (($this->nm_flag_saida_novo == "S" || ($this->nm_Start_new && !$this->aba_iframe)) && $this->nmgp_botoes['exit'] == "on") ? '' : 'display: none;';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "bvoltar", "scBtnFn_sys_format_sai()", "scBtnFn_sys_format_sai()", "sc_b_sai_t", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "", "sc-unique-btn-6", "", "");?>
 
<?php
        $NM_btn = true;
    }
    if (($opcao_botoes == "novo") && (!isset($_SESSION['scriptcase']['nm_sc_retorno']) || empty($_SESSION['scriptcase']['nm_sc_retorno']) || $nm_apl_dependente == 1 || $_SESSION['sc_session'][$this->Ini->sc_page]['form_cierre_impuestos']['run_iframe'] == "F" || $_SESSION['sc_session'][$this->Ini->sc_page]['form_cierre_impuestos']['run_iframe'] == "R") && (!$this->Embutida_call) && ((!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_cierre_impuestos']['dashboard_info']['under_dashboard']) || !$_SESSION['sc_session'][$this->Ini->sc_page]['form_cierre_impuestos']['dashboard_info']['under_dashboard']))) {
        $sCondStyle = ($this->nm_flag_saida_novo == "S" && $this->nmgp_botoes['exit'] == "on") ? '' : 'display: none;';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "bvoltar", "scBtnFn_sys_format_sai()", "scBtnFn_sys_format_sai()", "sc_b_sai_t", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "", "sc-unique-btn-7", "", "");?>
 
<?php
        $NM_btn = true;
    }
    if (($opcao_botoes != "novo") && (!$this->Embutida_call) && ((!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_cierre_impuestos']['dashboard_info']['under_dashboard']) || !$_SESSION['sc_session'][$this->Ini->sc_page]['form_cierre_impuestos']['dashboard_info']['under_dashboard'] || (isset($this->is_calendar_app) && $this->is_calendar_app)))) {
        $sCondStyle = (isset($_SESSION['scriptcase']['nm_sc_retorno']) && !empty($_SESSION['scriptcase']['nm_sc_retorno']) && $nm_apl_dependente != 1 && $_SESSION['sc_session'][$this->Ini->sc_page]['form_cierre_impuestos']['run_iframe'] != "F" && $_SESSION['sc_session'][$this->Ini->sc_page]['form_cierre_impuestos']['run_iframe'] != "R" && !$this->aba_iframe && $this->nmgp_botoes['exit'] == "on") ? '' : 'display: none;';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "bsair", "scBtnFn_sys_format_sai()", "scBtnFn_sys_format_sai()", "sc_b_sai_t", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "__NM_HINT__ (Alt + Q)", "sc-unique-btn-8", "", "");?>
 
<?php
        $NM_btn = true;
    }
    if (($opcao_botoes != "novo") && (!$this->Embutida_call) && ((!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_cierre_impuestos']['dashboard_info']['under_dashboard']) || !$_SESSION['sc_session'][$this->Ini->sc_page]['form_cierre_impuestos']['dashboard_info']['under_dashboard'] || (isset($this->is_calendar_app) && $this->is_calendar_app)))) {
        $sCondStyle = (!isset($_SESSION['scriptcase']['nm_sc_retorno']) || empty($_SESSION['scriptcase']['nm_sc_retorno']) || $nm_apl_dependente == 1 || $_SESSION['sc_session'][$this->Ini->sc_page]['form_cierre_impuestos']['run_iframe'] == "F" || $_SESSION['sc_session'][$this->Ini->sc_page]['form_cierre_impuestos']['run_iframe'] == "R" || $this->aba_iframe || $this->nmgp_botoes['exit'] != "on") && ($_SESSION['sc_session'][$this->Ini->sc_page]['form_cierre_impuestos']['run_iframe'] != "R" && $_SESSION['sc_session'][$this->Ini->sc_page]['form_cierre_impuestos']['run_iframe'] != "F" && $this->nmgp_botoes['exit'] == "on") && ($nm_apl_dependente == 1 && $this->nmgp_botoes['exit'] == "on") ? '' : 'display: none;';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "bvoltar", "scBtnFn_sys_format_sai()", "scBtnFn_sys_format_sai()", "sc_b_sai_t", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "", "sc-unique-btn-9", "", "");?>
 
<?php
        $NM_btn = true;
    }
    if (($opcao_botoes != "novo") && (!$this->Embutida_call) && ((!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_cierre_impuestos']['dashboard_info']['under_dashboard']) || !$_SESSION['sc_session'][$this->Ini->sc_page]['form_cierre_impuestos']['dashboard_info']['under_dashboard'] || (isset($this->is_calendar_app) && $this->is_calendar_app)))) {
        $sCondStyle = (!isset($_SESSION['scriptcase']['nm_sc_retorno']) || empty($_SESSION['scriptcase']['nm_sc_retorno']) || $nm_apl_dependente == 1 || $_SESSION['sc_session'][$this->Ini->sc_page]['form_cierre_impuestos']['run_iframe'] == "F" || $_SESSION['sc_session'][$this->Ini->sc_page]['form_cierre_impuestos']['run_iframe'] == "R" || $this->aba_iframe || $this->nmgp_botoes['exit'] != "on") && ($_SESSION['sc_session'][$this->Ini->sc_page]['form_cierre_impuestos']['run_iframe'] != "R" && $_SESSION['sc_session'][$this->Ini->sc_page]['form_cierre_impuestos']['run_iframe'] != "F" && $this->nmgp_botoes['exit'] == "on") && ($nm_apl_dependente != 1 || $this->nmgp_botoes['exit'] != "on") && ((!$this->aba_iframe || $this->is_calendar_app) && $this->nmgp_botoes['exit'] == "on") ? '' : 'display: none;';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "bsair", "scBtnFn_sys_format_sai()", "scBtnFn_sys_format_sai()", "sc_b_sai_t", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "__NM_HINT__ (Alt + Q)", "sc-unique-btn-10", "", "");?>
 
<?php
        $NM_btn = true;
    }
}
if (($this->Embutida_form || !$this->Embutida_call || $this->Grid_editavel || $this->Embutida_multi || ($this->Embutida_call && 'on' == $_SESSION['sc_session'][$this->Ini->sc_page]['form_cierre_impuestos']['embutida_liga_form_btn_nav'])) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_cierre_impuestos']['run_iframe'] != "F" && $_SESSION['sc_session'][$this->Ini->sc_page]['form_cierre_impuestos']['run_iframe'] != "R")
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
       if (!empty($_SESSION['sc_session'][$this->Ini->sc_page]['form_cierre_impuestos']['where_filter']))
       {
           $_SESSION['sc_session'][$this->Ini->sc_page]['form_cierre_impuestos']['empty_filter'] = true;
       }
  }
?>
<?php $sc_hidden_no = 1; $sc_hidden_yes = 0; ?>
   <a name="bloco_0"></a>
   <table width="100%" height="100%" cellpadding="0" cellspacing=0><tr valign="top"><td width="100%" height="">
<div id="div_hidden_bloco_0"><!-- bloco_c -->
<?php
   if (!isset($this->nmgp_cmp_hidden['estado']))
   {
       $this->nmgp_cmp_hidden['estado'] = 'off';
   }
   if (!isset($this->nmgp_cmp_hidden['usuario']))
   {
       $this->nmgp_cmp_hidden['usuario'] = 'off';
   }
   if (!isset($this->nmgp_cmp_hidden['fecha_cierre']))
   {
       $this->nmgp_cmp_hidden['fecha_cierre'] = 'off';
   }
?>
<TABLE align="center" id="hidden_bloco_0" class="scFormTable<?php echo $this->classes_100perc_fields['table'] ?>" width="100%" style="height: 100%;"><?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['tipo_imp_cierre']))
    {
        $this->nm_new_label['tipo_imp_cierre'] = "Concepto cierre";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $tipo_imp_cierre = $this->tipo_imp_cierre;
   $sStyleHidden_tipo_imp_cierre = '';
   if (isset($this->nmgp_cmp_hidden['tipo_imp_cierre']) && $this->nmgp_cmp_hidden['tipo_imp_cierre'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['tipo_imp_cierre']);
       $sStyleHidden_tipo_imp_cierre = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_tipo_imp_cierre = 'display: none;';
   $sStyleReadInp_tipo_imp_cierre = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['tipo_imp_cierre']) && $this->nmgp_cmp_readonly['tipo_imp_cierre'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['tipo_imp_cierre']);
       $sStyleReadLab_tipo_imp_cierre = '';
       $sStyleReadInp_tipo_imp_cierre = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['tipo_imp_cierre']) && $this->nmgp_cmp_hidden['tipo_imp_cierre'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="tipo_imp_cierre" value="<?php echo $this->form_encode_input($tipo_imp_cierre) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_tipo_imp_cierre_line" id="hidden_field_data_tipo_imp_cierre" style="<?php echo $sStyleHidden_tipo_imp_cierre; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_tipo_imp_cierre_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_tipo_imp_cierre_label" style=""><span id="id_label_tipo_imp_cierre"><?php echo $this->nm_new_label['tipo_imp_cierre']; ?></span><?php if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_cierre_impuestos']['php_cmp_required']['tipo_imp_cierre']) || $_SESSION['sc_session'][$this->Ini->sc_page]['form_cierre_impuestos']['php_cmp_required']['tipo_imp_cierre'] == "on") { ?> <span class="scFormRequiredOdd">*</span> <?php }?></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["tipo_imp_cierre"]) &&  $this->nmgp_cmp_readonly["tipo_imp_cierre"] == "on") { 

 if ("1" == $this->tipo_imp_cierre) { $tipo_imp_cierre_look = "IVA";} 
 if ("2" == $this->tipo_imp_cierre) { $tipo_imp_cierre_look = "RETENCION";} 
 if ("3" == $this->tipo_imp_cierre) { $tipo_imp_cierre_look = "OTROS IMP.";} 
?>
<input type="hidden" name="tipo_imp_cierre" value="<?php echo $this->form_encode_input($tipo_imp_cierre) . "\">" . $tipo_imp_cierre_look . ""; ?>
<?php } else { ?>

<?php

 if ("1" == $this->tipo_imp_cierre) { $tipo_imp_cierre_look = "IVA";} 
 if ("2" == $this->tipo_imp_cierre) { $tipo_imp_cierre_look = "RETENCION";} 
 if ("3" == $this->tipo_imp_cierre) { $tipo_imp_cierre_look = "OTROS IMP.";} 
?>
<span id="id_read_on_tipo_imp_cierre"  class="css_tipo_imp_cierre_line" style="<?php echo $sStyleReadLab_tipo_imp_cierre; ?>"><?php echo $this->form_format_readonly("tipo_imp_cierre", $this->form_encode_input($tipo_imp_cierre_look)); ?></span><span id="id_read_off_tipo_imp_cierre" class="css_read_off_tipo_imp_cierre css_tipo_imp_cierre_line" style="<?php echo $sStyleReadInp_tipo_imp_cierre; ?>"><div id="idAjaxRadio_tipo_imp_cierre" style="display: inline-block"  class="css_tipo_imp_cierre_line">
<TABLE cellspacing=0 cellpadding=0 border=0><TR>
  <TD class="scFormDataFontOdd css_tipo_imp_cierre_line"> <div class="sc radio">
<?php $tempOptionId = "id-opt-tipo_imp_cierre" . $sc_seq_vert . "-1"; ?>
    <input id="<?php echo $tempOptionId ?>"  class="sc-ui-radio-tipo_imp_cierre sc-ui-radio-tipo_imp_cierre" type=radio name="tipo_imp_cierre" value="1"
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_cierre_impuestos']['Lookup_tipo_imp_cierre'][] = '1'; ?>
<?php  if ("1" == $this->tipo_imp_cierre)  { echo " checked" ;} ?>  onClick="do_ajax_form_cierre_impuestos_event_tipo_imp_cierre_onclick();" ><span></span>
<label for="<?php echo $tempOptionId ?>">IVA</label> </div>
</TD>
  <TD class="scFormDataFontOdd css_tipo_imp_cierre_line"> <div class="sc radio">
<?php $tempOptionId = "id-opt-tipo_imp_cierre" . $sc_seq_vert . "-2"; ?>
    <input id="<?php echo $tempOptionId ?>"  class="sc-ui-radio-tipo_imp_cierre sc-ui-radio-tipo_imp_cierre" type=radio name="tipo_imp_cierre" value="2"
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_cierre_impuestos']['Lookup_tipo_imp_cierre'][] = '2'; ?>
<?php  if ("2" == $this->tipo_imp_cierre)  { echo " checked" ;} ?>  onClick="do_ajax_form_cierre_impuestos_event_tipo_imp_cierre_onclick();" ><span></span>
<label for="<?php echo $tempOptionId ?>">RETENCION</label> </div>
</TD>
  <TD class="scFormDataFontOdd css_tipo_imp_cierre_line"> <div class="sc radio">
<?php $tempOptionId = "id-opt-tipo_imp_cierre" . $sc_seq_vert . "-3"; ?>
    <input id="<?php echo $tempOptionId ?>"  class="sc-ui-radio-tipo_imp_cierre sc-ui-radio-tipo_imp_cierre" type=radio name="tipo_imp_cierre" value="3"
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_cierre_impuestos']['Lookup_tipo_imp_cierre'][] = '3'; ?>
<?php  if ("3" == $this->tipo_imp_cierre)  { echo " checked" ;} ?>  onClick="do_ajax_form_cierre_impuestos_event_tipo_imp_cierre_onclick();" ><span></span>
<label for="<?php echo $tempOptionId ?>">OTROS IMP.</label> </div>
</TD>
</TR></TABLE>
</div>
</span><?php  }?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_tipo_imp_cierre_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_tipo_imp_cierre_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>

   <?php
    if (!isset($this->nm_new_label['fecha_cierre']))
    {
        $this->nm_new_label['fecha_cierre'] = "Fecha Cierre";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $fecha_cierre = $this->fecha_cierre;
   if (!isset($this->nmgp_cmp_hidden['fecha_cierre']))
   {
       $this->nmgp_cmp_hidden['fecha_cierre'] = 'off';
   }
   $sStyleHidden_fecha_cierre = '';
   if (isset($this->nmgp_cmp_hidden['fecha_cierre']) && $this->nmgp_cmp_hidden['fecha_cierre'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['fecha_cierre']);
       $sStyleHidden_fecha_cierre = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_fecha_cierre = 'display: none;';
   $sStyleReadInp_fecha_cierre = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['fecha_cierre']) && $this->nmgp_cmp_readonly['fecha_cierre'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['fecha_cierre']);
       $sStyleReadLab_fecha_cierre = '';
       $sStyleReadInp_fecha_cierre = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['fecha_cierre']) && $this->nmgp_cmp_hidden['fecha_cierre'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="fecha_cierre" value="<?php echo $this->form_encode_input($fecha_cierre) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_fecha_cierre_line" id="hidden_field_data_fecha_cierre" style="<?php echo $sStyleHidden_fecha_cierre; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_fecha_cierre_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_fecha_cierre_label" style=""><span id="id_label_fecha_cierre"><?php echo $this->nm_new_label['fecha_cierre']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["fecha_cierre"]) &&  $this->nmgp_cmp_readonly["fecha_cierre"] == "on") { 

 ?>
<input type="hidden" name="fecha_cierre" value="<?php echo $this->form_encode_input($fecha_cierre) . "\">" . $fecha_cierre . ""; ?>
<?php } else { ?>
<span id="id_read_on_fecha_cierre" class="sc-ui-readonly-fecha_cierre css_fecha_cierre_line" style="<?php echo $sStyleReadLab_fecha_cierre; ?>"><?php echo $this->form_format_readonly("fecha_cierre", $this->form_encode_input($fecha_cierre)); ?></span><span id="id_read_off_fecha_cierre" class="css_read_off_fecha_cierre<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_fecha_cierre; ?>"><?php
$tmp_form_data = $this->field_config['fecha_cierre']['date_format'];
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

 <input class="sc-js-input scFormObjectOdd css_fecha_cierre_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_fecha_cierre" type=text name="fecha_cierre" value="<?php echo $this->form_encode_input($fecha_cierre) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=10"; } ?> alt="{datatype: 'date', dateSep: '<?php echo $this->field_config['fecha_cierre']['date_sep']; ?>', dateFormat: '<?php echo $this->field_config['fecha_cierre']['date_format']; ?>', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span>
</span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_fecha_cierre_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_fecha_cierre_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>

   <?php
    if (!isset($this->nm_new_label['estado']))
    {
        $this->nm_new_label['estado'] = "Estado";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $estado = $this->estado;
   if (!isset($this->nmgp_cmp_hidden['estado']))
   {
       $this->nmgp_cmp_hidden['estado'] = 'off';
   }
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
<?php if (isset($this->nmgp_cmp_hidden['estado']) && $this->nmgp_cmp_hidden['estado'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="estado" value="<?php echo $this->form_encode_input($estado) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_estado_line" id="hidden_field_data_estado" style="<?php echo $sStyleHidden_estado; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_estado_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_estado_label" style=""><span id="id_label_estado"><?php echo $this->nm_new_label['estado']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["estado"]) &&  $this->nmgp_cmp_readonly["estado"] == "on") { 

 ?>
<input type="hidden" name="estado" value="<?php echo $this->form_encode_input($estado) . "\">" . $estado . ""; ?>
<?php } else { ?>
<span id="id_read_on_estado" class="sc-ui-readonly-estado css_estado_line" style="<?php echo $sStyleReadLab_estado; ?>"><?php echo $this->form_format_readonly("estado", $this->form_encode_input($this->estado)); ?></span><span id="id_read_off_estado" class="css_read_off_estado<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_estado; ?>">
 <input class="sc-js-input scFormObjectOdd css_estado_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_estado" type=text name="estado" value="<?php echo $this->form_encode_input($estado) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=11"; } ?> alt="{datatype: 'integer', maxLength: 11, thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['estado']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['estado']['symbol_fmt']; ?>, allowNegative: false, onlyNegative: false, negativePos: <?php echo (4 == $this->field_config['estado']['format_neg'] ? "'suffix'" : "'prefix'") ?>, alignment: 'left', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_estado_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_estado_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php $sStyleHidden_tipo_imp_cierre_dumb = ('' == $sStyleHidden_tipo_imp_cierre) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_tipo_imp_cierre_dumb" style="<?php echo $sStyleHidden_tipo_imp_cierre_dumb; ?>"></TD>
<?php $sStyleHidden_fecha_cierre_dumb = ('' == $sStyleHidden_fecha_cierre) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_fecha_cierre_dumb" style="<?php echo $sStyleHidden_fecha_cierre_dumb; ?>"></TD>
<?php $sStyleHidden_estado_dumb = ('' == $sStyleHidden_estado) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_estado_dumb" style="<?php echo $sStyleHidden_estado_dumb; ?>"></TD>
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['fecha_ini']))
    {
        $this->nm_new_label['fecha_ini'] = "Fecha Inicial";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $fecha_ini = $this->fecha_ini;
   $sStyleHidden_fecha_ini = '';
   if (isset($this->nmgp_cmp_hidden['fecha_ini']) && $this->nmgp_cmp_hidden['fecha_ini'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['fecha_ini']);
       $sStyleHidden_fecha_ini = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_fecha_ini = 'display: none;';
   $sStyleReadInp_fecha_ini = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['fecha_ini']) && $this->nmgp_cmp_readonly['fecha_ini'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['fecha_ini']);
       $sStyleReadLab_fecha_ini = '';
       $sStyleReadInp_fecha_ini = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['fecha_ini']) && $this->nmgp_cmp_hidden['fecha_ini'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="fecha_ini" value="<?php echo $this->form_encode_input($fecha_ini) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_fecha_ini_line" id="hidden_field_data_fecha_ini" style="<?php echo $sStyleHidden_fecha_ini; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_fecha_ini_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_fecha_ini_label" style=""><span id="id_label_fecha_ini"><?php echo $this->nm_new_label['fecha_ini']; ?></span><?php if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_cierre_impuestos']['php_cmp_required']['fecha_ini']) || $_SESSION['sc_session'][$this->Ini->sc_page]['form_cierre_impuestos']['php_cmp_required']['fecha_ini'] == "on") { ?> <span class="scFormRequiredOdd">*</span> <?php }?></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["fecha_ini"]) &&  $this->nmgp_cmp_readonly["fecha_ini"] == "on") { 

 ?>
<input type="hidden" name="fecha_ini" value="<?php echo $this->form_encode_input($fecha_ini) . "\">" . $fecha_ini . ""; ?>
<?php } else { ?>
<span id="id_read_on_fecha_ini" class="sc-ui-readonly-fecha_ini css_fecha_ini_line" style="<?php echo $sStyleReadLab_fecha_ini; ?>"><?php echo $this->form_format_readonly("fecha_ini", $this->form_encode_input($fecha_ini)); ?></span><span id="id_read_off_fecha_ini" class="css_read_off_fecha_ini<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_fecha_ini; ?>"><?php
$tmp_form_data = $this->field_config['fecha_ini']['date_format'];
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

 <input class="sc-js-input scFormObjectOdd css_fecha_ini_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_fecha_ini" type=text name="fecha_ini" value="<?php echo $this->form_encode_input($fecha_ini) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=10"; } ?> alt="{datatype: 'date', dateSep: '<?php echo $this->field_config['fecha_ini']['date_sep']; ?>', dateFormat: '<?php echo $this->field_config['fecha_ini']['date_format']; ?>', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span>
</span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_fecha_ini_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_fecha_ini_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>

   <?php
    if (!isset($this->nm_new_label['fecha_fin']))
    {
        $this->nm_new_label['fecha_fin'] = "Fecha Final";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $fecha_fin = $this->fecha_fin;
   $sStyleHidden_fecha_fin = '';
   if (isset($this->nmgp_cmp_hidden['fecha_fin']) && $this->nmgp_cmp_hidden['fecha_fin'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['fecha_fin']);
       $sStyleHidden_fecha_fin = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_fecha_fin = 'display: none;';
   $sStyleReadInp_fecha_fin = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['fecha_fin']) && $this->nmgp_cmp_readonly['fecha_fin'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['fecha_fin']);
       $sStyleReadLab_fecha_fin = '';
       $sStyleReadInp_fecha_fin = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['fecha_fin']) && $this->nmgp_cmp_hidden['fecha_fin'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="fecha_fin" value="<?php echo $this->form_encode_input($fecha_fin) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_fecha_fin_line" id="hidden_field_data_fecha_fin" style="<?php echo $sStyleHidden_fecha_fin; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_fecha_fin_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_fecha_fin_label" style=""><span id="id_label_fecha_fin"><?php echo $this->nm_new_label['fecha_fin']; ?></span><?php if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_cierre_impuestos']['php_cmp_required']['fecha_fin']) || $_SESSION['sc_session'][$this->Ini->sc_page]['form_cierre_impuestos']['php_cmp_required']['fecha_fin'] == "on") { ?> <span class="scFormRequiredOdd">*</span> <?php }?></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["fecha_fin"]) &&  $this->nmgp_cmp_readonly["fecha_fin"] == "on") { 

 ?>
<input type="hidden" name="fecha_fin" value="<?php echo $this->form_encode_input($fecha_fin) . "\">" . $fecha_fin . ""; ?>
<?php } else { ?>
<span id="id_read_on_fecha_fin" class="sc-ui-readonly-fecha_fin css_fecha_fin_line" style="<?php echo $sStyleReadLab_fecha_fin; ?>"><?php echo $this->form_format_readonly("fecha_fin", $this->form_encode_input($fecha_fin)); ?></span><span id="id_read_off_fecha_fin" class="css_read_off_fecha_fin<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_fecha_fin; ?>"><?php
$tmp_form_data = $this->field_config['fecha_fin']['date_format'];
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

 <input class="sc-js-input scFormObjectOdd css_fecha_fin_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_fecha_fin" type=text name="fecha_fin" value="<?php echo $this->form_encode_input($fecha_fin) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=10"; } ?> alt="{datatype: 'date', dateSep: '<?php echo $this->field_config['fecha_fin']['date_sep']; ?>', dateFormat: '<?php echo $this->field_config['fecha_fin']['date_format']; ?>', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span>
</span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_fecha_fin_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_fecha_fin_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>

   <?php
   if (!isset($this->nm_new_label['subcentro']))
   {
       $this->nm_new_label['subcentro'] = "Movimientos del Subcentro";
   }
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $subcentro = $this->subcentro;
   $sStyleHidden_subcentro = '';
   if (isset($this->nmgp_cmp_hidden['subcentro']) && $this->nmgp_cmp_hidden['subcentro'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['subcentro']);
       $sStyleHidden_subcentro = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_subcentro = 'display: none;';
   $sStyleReadInp_subcentro = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['subcentro']) && $this->nmgp_cmp_readonly['subcentro'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['subcentro']);
       $sStyleReadLab_subcentro = '';
       $sStyleReadInp_subcentro = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['subcentro']) && $this->nmgp_cmp_hidden['subcentro'] == 'off') { $sc_hidden_yes++; ?>
<input type=hidden name="subcentro" value="<?php echo $this->form_encode_input($this->subcentro) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_subcentro_line" id="hidden_field_data_subcentro" style="<?php echo $sStyleHidden_subcentro; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_subcentro_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_subcentro_label" style=""><span id="id_label_subcentro"><?php echo $this->nm_new_label['subcentro']; ?></span><?php if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_cierre_impuestos']['php_cmp_required']['subcentro']) || $_SESSION['sc_session'][$this->Ini->sc_page]['form_cierre_impuestos']['php_cmp_required']['subcentro'] == "on") { ?> <span class="scFormRequiredOdd">*</span> <?php }?></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["subcentro"]) &&  $this->nmgp_cmp_readonly["subcentro"] == "on") { 
 
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_cierre_impuestos']['Lookup_subcentro']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_cierre_impuestos']['Lookup_subcentro'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_cierre_impuestos']['Lookup_subcentro']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_cierre_impuestos']['Lookup_subcentro'] = array(); 
}
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_cierre_impuestos']['Lookup_subcentro']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_cierre_impuestos']['Lookup_subcentro'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_cierre_impuestos']['Lookup_subcentro']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_cierre_impuestos']['Lookup_subcentro'] = array(); 
    }

   $old_value_fecha_cierre = $this->fecha_cierre;
   $old_value_estado = $this->estado;
   $old_value_fecha_ini = $this->fecha_ini;
   $old_value_fecha_fin = $this->fecha_fin;
   $old_value_tercero = $this->tercero;
   $old_value_cta_cierre = $this->cta_cierre;
   $old_value_total_debito = $this->total_debito;
   $old_value_total_credito = $this->total_credito;
   $old_value_por_descontable = $this->por_descontable;
   $old_value_cta_contable_gastos = $this->cta_contable_gastos;
   $this->nm_tira_formatacao();
   $this->nm_converte_datas(false);


   $unformatted_value_fecha_cierre = $this->fecha_cierre;
   $unformatted_value_estado = $this->estado;
   $unformatted_value_fecha_ini = $this->fecha_ini;
   $unformatted_value_fecha_fin = $this->fecha_fin;
   $unformatted_value_tercero = $this->tercero;
   $unformatted_value_cta_cierre = $this->cta_cierre;
   $unformatted_value_total_debito = $this->total_debito;
   $unformatted_value_total_credito = $this->total_credito;
   $unformatted_value_por_descontable = $this->por_descontable;
   $unformatted_value_cta_contable_gastos = $this->cta_contable_gastos;

   $nm_comando = "select SCC.id, concat(SCC.nombre,' - ',COALESCE((SELECT CC.razonsocial FROM centrocostos as CC WHERE CC.codigoempresa=SCC.id_sede),'CC')) FROM empresa_subcentrocosto as SCC";

   $this->fecha_cierre = $old_value_fecha_cierre;
   $this->estado = $old_value_estado;
   $this->fecha_ini = $old_value_fecha_ini;
   $this->fecha_fin = $old_value_fecha_fin;
   $this->tercero = $old_value_tercero;
   $this->cta_cierre = $old_value_cta_cierre;
   $this->total_debito = $old_value_total_debito;
   $this->total_credito = $old_value_total_credito;
   $this->por_descontable = $old_value_por_descontable;
   $this->cta_contable_gastos = $old_value_cta_contable_gastos;

   $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_comando;
   $_SESSION['scriptcase']['sc_sql_ult_conexao'] = '';
   if ($nm_comando != "" && $rs = $this->Db->Execute($nm_comando))
   {
       while (!$rs->EOF) 
       { 
              $nmgp_def_dados .= $rs->fields[1] . "?#?" ; 
              $nmgp_def_dados .= $rs->fields[0] . "?#?N?@?" ; 
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_cierre_impuestos']['Lookup_subcentro'][] = $rs->fields[0];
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
   $subcentro_look = ""; 
   $todox = str_replace("?#?@?#?", "?#?@ ?#?", trim($nmgp_def_dados)) ; 
   $todo  = explode("?@?", $todox) ; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->subcentro_1))
          {
              foreach ($this->subcentro_1 as $tmp_subcentro)
              {
                  if (trim($tmp_subcentro) === trim($cadaselect[1])) { $subcentro_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->subcentro) === trim($cadaselect[1])) { $subcentro_look .= $cadaselect[0]; } 
          $x++; 
   }

?>
<input type="hidden" name="subcentro" value="<?php echo $this->form_encode_input($subcentro) . "\">" . $subcentro_look . ""; ?>
<?php } else { ?>
<?php
   $todo = $this->Form_lookup_subcentro();
   $x = 0 ; 
   $subcentro_look = ""; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->subcentro_1))
          {
              foreach ($this->subcentro_1 as $tmp_subcentro)
              {
                  if (trim($tmp_subcentro) === trim($cadaselect[1])) { $subcentro_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->subcentro) === trim($cadaselect[1])) { $subcentro_look .= $cadaselect[0]; } 
          $x++; 
   }
          if (empty($subcentro_look))
          {
              $subcentro_look = $this->subcentro;
          }
   $x = 0; 
   echo "<span id=\"id_read_on_subcentro\" class=\"css_subcentro_line\" style=\"" .  $sStyleReadLab_subcentro . "\">" . $this->form_format_readonly("subcentro", $this->form_encode_input($subcentro_look)) . "</span><span id=\"id_read_off_subcentro\" class=\"css_read_off_subcentro" . $this->classes_100perc_fields['span_input'] . "\" style=\"white-space: nowrap; " . $sStyleReadInp_subcentro . "\">";
   echo " <span id=\"idAjaxSelect_subcentro\" class=\"" . $this->classes_100perc_fields['span_select'] . "\"><select class=\"sc-js-input scFormObjectOdd css_subcentro_obj" . $this->classes_100perc_fields['input'] . "\" style=\"\" id=\"id_sc_field_subcentro\" name=\"subcentro\" size=\"1\" alt=\"{type: 'select', enterTab: false}\">" ; 
   echo "\r" ; 
   $_SESSION['sc_session'][$this->Ini->sc_page]['form_cierre_impuestos']['Lookup_subcentro'][] = '0'; 
   echo "  <option value=\"0\">" . str_replace("<", "&lt;","TODOS") . "</option>" ; 
   while (!empty($todo[$x]) && !$nm_nao_carga) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          echo "  <option value=\"$cadaselect[1]\"" ; 
          if (trim($this->subcentro) === trim($cadaselect[1])) 
          {
              echo " selected" ; 
          }
          if (strtoupper($cadaselect[2]) == "S") 
          {
              if (empty($this->subcentro)) 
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
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_subcentro_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_subcentro_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php $sStyleHidden_fecha_ini_dumb = ('' == $sStyleHidden_fecha_ini) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_fecha_ini_dumb" style="<?php echo $sStyleHidden_fecha_ini_dumb; ?>"></TD>
<?php $sStyleHidden_fecha_fin_dumb = ('' == $sStyleHidden_fecha_fin) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_fecha_fin_dumb" style="<?php echo $sStyleHidden_fecha_fin_dumb; ?>"></TD>
<?php $sStyleHidden_subcentro_dumb = ('' == $sStyleHidden_subcentro) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_subcentro_dumb" style="<?php echo $sStyleHidden_subcentro_dumb; ?>"></TD>
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['tercero']))
    {
        $this->nm_new_label['tercero'] = "Tercero";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $tercero = $this->tercero;
   $sStyleHidden_tercero = '';
   if (isset($this->nmgp_cmp_hidden['tercero']) && $this->nmgp_cmp_hidden['tercero'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['tercero']);
       $sStyleHidden_tercero = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_tercero = 'display: none;';
   $sStyleReadInp_tercero = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['tercero']) && $this->nmgp_cmp_readonly['tercero'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['tercero']);
       $sStyleReadLab_tercero = '';
       $sStyleReadInp_tercero = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['tercero']) && $this->nmgp_cmp_hidden['tercero'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="tercero" value="<?php echo $this->form_encode_input($tercero) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_tercero_line" id="hidden_field_data_tercero" style="<?php echo $sStyleHidden_tercero; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_tercero_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_tercero_label" style=""><span id="id_label_tercero"><?php echo $this->nm_new_label['tercero']; ?></span><?php if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_cierre_impuestos']['php_cmp_required']['tercero']) || $_SESSION['sc_session'][$this->Ini->sc_page]['form_cierre_impuestos']['php_cmp_required']['tercero'] == "on") { ?> <span class="scFormRequiredOdd">*</span> <?php }?></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["tercero"]) &&  $this->nmgp_cmp_readonly["tercero"] == "on") { 

 ?>
<input type="hidden" name="tercero" value="<?php echo $this->form_encode_input($tercero) . "\">" . $tercero . ""; ?>
<?php } else { ?>

<?php
$aRecData['tercero'] = $this->tercero;
$aLookup = array();
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_cierre_impuestos']['Lookup_tercero']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_cierre_impuestos']['Lookup_tercero'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_cierre_impuestos']['Lookup_tercero']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_cierre_impuestos']['Lookup_tercero'] = array(); 
    }

   $old_value_fecha_cierre = $this->fecha_cierre;
   $old_value_estado = $this->estado;
   $old_value_fecha_ini = $this->fecha_ini;
   $old_value_fecha_fin = $this->fecha_fin;
   $old_value_tercero = $this->tercero;
   $old_value_cta_cierre = $this->cta_cierre;
   $old_value_total_debito = $this->total_debito;
   $old_value_total_credito = $this->total_credito;
   $old_value_por_descontable = $this->por_descontable;
   $old_value_cta_contable_gastos = $this->cta_contable_gastos;
   $this->nm_tira_formatacao();
   $this->nm_converte_datas(false);

   $this->nm_clear_val("tercero");

   $unformatted_value_fecha_cierre = $this->fecha_cierre;
   $unformatted_value_estado = $this->estado;
   $unformatted_value_fecha_ini = $this->fecha_ini;
   $unformatted_value_fecha_fin = $this->fecha_fin;
   $unformatted_value_tercero = $this->tercero;
   $unformatted_value_cta_cierre = $this->cta_cierre;
   $unformatted_value_total_debito = $this->total_debito;
   $unformatted_value_total_credito = $this->total_credito;
   $unformatted_value_por_descontable = $this->por_descontable;
   $unformatted_value_cta_contable_gastos = $this->cta_contable_gastos;

   $iva_val_str = "''";
   if (!empty($this->iva))
   {
       if (is_array($this->iva))
       {
           $Tmp_array = $this->iva;
       }
       else
       {
           $Tmp_array = explode(",", $this->iva);
       }
       $iva_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $iva_val_str)
          {
             $iva_val_str .= ", ";
          }
          $iva_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $retenciones_val_str = "''";
   if (!empty($this->retenciones))
   {
       if (is_array($this->retenciones))
       {
           $Tmp_array = $this->retenciones;
       }
       else
       {
           $Tmp_array = explode(",", $this->retenciones);
       }
       $retenciones_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $retenciones_val_str)
          {
             $retenciones_val_str .= ", ";
          }
          $retenciones_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $otros_imp_val_str = "''";
   if (!empty($this->otros_imp))
   {
       if (is_array($this->otros_imp))
       {
           $Tmp_array = $this->otros_imp;
       }
       else
       {
           $Tmp_array = explode(",", $this->otros_imp);
       }
       $otros_imp_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $otros_imp_val_str)
          {
             $otros_imp_val_str .= ", ";
          }
          $otros_imp_val_str .= "'$Tmp_val_cmp'";
       }
   }
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_sybase))
   {
       $nm_comando = "SELECT id, identificacion + ' ' + razonsocial FROM terceros WHERE id = " . substr($this->Db->qstr($this->tercero), 1, -1) . " ORDER BY identificacion, razonsocial";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mysql))
   {
       $nm_comando = "SELECT id, concat(identificacion,' ', razonsocial) FROM terceros WHERE id = " . substr($this->Db->qstr($this->tercero), 1, -1) . " ORDER BY identificacion, razonsocial";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))
   {
       $nm_comando = "SELECT id, identificacion&' '&razonsocial FROM terceros WHERE id = " . substr($this->Db->qstr($this->tercero), 1, -1) . " ORDER BY identificacion, razonsocial";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_postgres))
   {
       $nm_comando = "SELECT id, identificacion||' '||razonsocial FROM terceros WHERE id = " . substr($this->Db->qstr($this->tercero), 1, -1) . " ORDER BY identificacion, razonsocial";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
   {
       $nm_comando = "SELECT id, identificacion + ' ' + razonsocial FROM terceros WHERE id = " . substr($this->Db->qstr($this->tercero), 1, -1) . " ORDER BY identificacion, razonsocial";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_db2))
   {
       $nm_comando = "SELECT id, identificacion||' '||razonsocial FROM terceros WHERE id = " . substr($this->Db->qstr($this->tercero), 1, -1) . " ORDER BY identificacion, razonsocial";
   }
   else
   {
       $nm_comando = "SELECT id, identificacion||' '||razonsocial FROM terceros WHERE id = " . substr($this->Db->qstr($this->tercero), 1, -1) . " ORDER BY identificacion, razonsocial";
   }

   $this->fecha_cierre = $old_value_fecha_cierre;
   $this->estado = $old_value_estado;
   $this->fecha_ini = $old_value_fecha_ini;
   $this->fecha_fin = $old_value_fecha_fin;
   $this->tercero = $old_value_tercero;
   $this->cta_cierre = $old_value_cta_cierre;
   $this->total_debito = $old_value_total_debito;
   $this->total_credito = $old_value_total_credito;
   $this->por_descontable = $old_value_por_descontable;
   $this->cta_contable_gastos = $old_value_cta_contable_gastos;

   if ('' != $this->tercero && '' != $this->tercero && '' != $this->tercero && '' != $this->tercero && '' != $this->tercero && '' != $this->tercero && '' != $this->tercero)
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
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_cierre_impuestos']['Lookup_tercero'][] = $rs->fields[0];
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
$sAutocompValue = (isset($aLookup[0][$unformatted_value_tercero])) ? $aLookup[0][$unformatted_value_tercero] : $this->tercero;
$tercero_look = (isset($aLookup[0][$unformatted_value_tercero])) ? $aLookup[0][$unformatted_value_tercero] : $this->tercero;
?>
<span id="id_read_on_tercero" class="sc-ui-readonly-tercero css_tercero_line" style="<?php echo $sStyleReadLab_tercero; ?>"><?php echo $this->form_format_readonly("tercero", str_replace("<", "&lt;", $tercero_look)); ?></span><span id="id_read_off_tercero" class="css_read_off_tercero<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_tercero; ?>">
 <input class="sc-js-input scFormObjectOdd css_tercero_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="display: none;" id="id_sc_field_tercero" type=text name="tercero" value="<?php echo $this->form_encode_input($tercero) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=11"; } ?> style="display: none" alt="{datatype: 'integer', maxLength: 11, thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['tercero']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['tercero']['symbol_fmt']; ?>, allowNegative: false, onlyNegative: false, negativePos: <?php echo (4 == $this->field_config['tercero']['format_neg'] ? "'suffix'" : "'prefix'") ?>, alignment: 'left', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" >
<?php
$aRecData['tercero'] = $this->tercero;
$aLookup = array();
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_cierre_impuestos']['Lookup_tercero']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_cierre_impuestos']['Lookup_tercero'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_cierre_impuestos']['Lookup_tercero']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_cierre_impuestos']['Lookup_tercero'] = array(); 
    }

   $old_value_fecha_cierre = $this->fecha_cierre;
   $old_value_estado = $this->estado;
   $old_value_fecha_ini = $this->fecha_ini;
   $old_value_fecha_fin = $this->fecha_fin;
   $old_value_tercero = $this->tercero;
   $old_value_cta_cierre = $this->cta_cierre;
   $old_value_total_debito = $this->total_debito;
   $old_value_total_credito = $this->total_credito;
   $old_value_por_descontable = $this->por_descontable;
   $old_value_cta_contable_gastos = $this->cta_contable_gastos;
   $this->nm_tira_formatacao();
   $this->nm_converte_datas(false);

   $this->nm_clear_val("tercero");

   $unformatted_value_fecha_cierre = $this->fecha_cierre;
   $unformatted_value_estado = $this->estado;
   $unformatted_value_fecha_ini = $this->fecha_ini;
   $unformatted_value_fecha_fin = $this->fecha_fin;
   $unformatted_value_tercero = $this->tercero;
   $unformatted_value_cta_cierre = $this->cta_cierre;
   $unformatted_value_total_debito = $this->total_debito;
   $unformatted_value_total_credito = $this->total_credito;
   $unformatted_value_por_descontable = $this->por_descontable;
   $unformatted_value_cta_contable_gastos = $this->cta_contable_gastos;

   $iva_val_str = "''";
   if (!empty($this->iva))
   {
       if (is_array($this->iva))
       {
           $Tmp_array = $this->iva;
       }
       else
       {
           $Tmp_array = explode(",", $this->iva);
       }
       $iva_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $iva_val_str)
          {
             $iva_val_str .= ", ";
          }
          $iva_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $retenciones_val_str = "''";
   if (!empty($this->retenciones))
   {
       if (is_array($this->retenciones))
       {
           $Tmp_array = $this->retenciones;
       }
       else
       {
           $Tmp_array = explode(",", $this->retenciones);
       }
       $retenciones_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $retenciones_val_str)
          {
             $retenciones_val_str .= ", ";
          }
          $retenciones_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $otros_imp_val_str = "''";
   if (!empty($this->otros_imp))
   {
       if (is_array($this->otros_imp))
       {
           $Tmp_array = $this->otros_imp;
       }
       else
       {
           $Tmp_array = explode(",", $this->otros_imp);
       }
       $otros_imp_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $otros_imp_val_str)
          {
             $otros_imp_val_str .= ", ";
          }
          $otros_imp_val_str .= "'$Tmp_val_cmp'";
       }
   }
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_sybase))
   {
       $nm_comando = "SELECT id, identificacion + ' ' + razonsocial FROM terceros WHERE id = " . substr($this->Db->qstr($this->tercero), 1, -1) . " ORDER BY identificacion, razonsocial";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mysql))
   {
       $nm_comando = "SELECT id, concat(identificacion,' ', razonsocial) FROM terceros WHERE id = " . substr($this->Db->qstr($this->tercero), 1, -1) . " ORDER BY identificacion, razonsocial";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))
   {
       $nm_comando = "SELECT id, identificacion&' '&razonsocial FROM terceros WHERE id = " . substr($this->Db->qstr($this->tercero), 1, -1) . " ORDER BY identificacion, razonsocial";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_postgres))
   {
       $nm_comando = "SELECT id, identificacion||' '||razonsocial FROM terceros WHERE id = " . substr($this->Db->qstr($this->tercero), 1, -1) . " ORDER BY identificacion, razonsocial";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
   {
       $nm_comando = "SELECT id, identificacion + ' ' + razonsocial FROM terceros WHERE id = " . substr($this->Db->qstr($this->tercero), 1, -1) . " ORDER BY identificacion, razonsocial";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_db2))
   {
       $nm_comando = "SELECT id, identificacion||' '||razonsocial FROM terceros WHERE id = " . substr($this->Db->qstr($this->tercero), 1, -1) . " ORDER BY identificacion, razonsocial";
   }
   else
   {
       $nm_comando = "SELECT id, identificacion||' '||razonsocial FROM terceros WHERE id = " . substr($this->Db->qstr($this->tercero), 1, -1) . " ORDER BY identificacion, razonsocial";
   }

   $this->fecha_cierre = $old_value_fecha_cierre;
   $this->estado = $old_value_estado;
   $this->fecha_ini = $old_value_fecha_ini;
   $this->fecha_fin = $old_value_fecha_fin;
   $this->tercero = $old_value_tercero;
   $this->cta_cierre = $old_value_cta_cierre;
   $this->total_debito = $old_value_total_debito;
   $this->total_credito = $old_value_total_credito;
   $this->por_descontable = $old_value_por_descontable;
   $this->cta_contable_gastos = $old_value_cta_contable_gastos;

   if ('' != $this->tercero && '' != $this->tercero && '' != $this->tercero && '' != $this->tercero && '' != $this->tercero && '' != $this->tercero && '' != $this->tercero)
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
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_cierre_impuestos']['Lookup_tercero'][] = $rs->fields[0];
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
$sAutocompValue = (isset($aLookup[0][$unformatted_value_tercero])) ? $aLookup[0][$unformatted_value_tercero] : '';
$tercero_look = (isset($aLookup[0][$unformatted_value_tercero])) ? $aLookup[0][$unformatted_value_tercero] : '';
?>
<input type="text" id="id_ac_tercero" name="tercero_autocomp" class="scFormObjectOdd sc-ui-autocomp-tercero css_tercero_obj<?php echo $this->classes_100perc_fields['input'] ?>" size="39" value="<?php echo $sAutocompValue; ?>" alt="{datatype: 'integer', maxLength: 11, thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['tercero']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['tercero']['symbol_fmt']; ?>, allowNegative: false, onlyNegative: false, negativePos: <?php echo (4 == $this->field_config['tercero']['format_neg'] ? "'suffix'" : "'prefix'") ?>, alignment: 'left', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}"  /></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_tercero_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_tercero_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>

   <?php
    if (!isset($this->nm_new_label['cta_cierre']))
    {
        $this->nm_new_label['cta_cierre'] = "Cuenta Contable de Cierre";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $cta_cierre = $this->cta_cierre;
   $sStyleHidden_cta_cierre = '';
   if (isset($this->nmgp_cmp_hidden['cta_cierre']) && $this->nmgp_cmp_hidden['cta_cierre'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['cta_cierre']);
       $sStyleHidden_cta_cierre = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_cta_cierre = 'display: none;';
   $sStyleReadInp_cta_cierre = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['cta_cierre']) && $this->nmgp_cmp_readonly['cta_cierre'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['cta_cierre']);
       $sStyleReadLab_cta_cierre = '';
       $sStyleReadInp_cta_cierre = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['cta_cierre']) && $this->nmgp_cmp_hidden['cta_cierre'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="cta_cierre" value="<?php echo $this->form_encode_input($cta_cierre) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_cta_cierre_line" id="hidden_field_data_cta_cierre" style="<?php echo $sStyleHidden_cta_cierre; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_cta_cierre_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_cta_cierre_label" style=""><span id="id_label_cta_cierre"><?php echo $this->nm_new_label['cta_cierre']; ?></span><?php if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_cierre_impuestos']['php_cmp_required']['cta_cierre']) || $_SESSION['sc_session'][$this->Ini->sc_page]['form_cierre_impuestos']['php_cmp_required']['cta_cierre'] == "on") { ?> <span class="scFormRequiredOdd">*</span> <?php }?></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["cta_cierre"]) &&  $this->nmgp_cmp_readonly["cta_cierre"] == "on") { 

 ?>
<input type="hidden" name="cta_cierre" value="<?php echo $this->form_encode_input($cta_cierre) . "\">" . $cta_cierre . ""; ?>
<?php } else { ?>

<?php
$aRecData['cta_cierre'] = $this->cta_cierre;
$aLookup = array();
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_cierre_impuestos']['Lookup_cta_cierre']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_cierre_impuestos']['Lookup_cta_cierre'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_cierre_impuestos']['Lookup_cta_cierre']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_cierre_impuestos']['Lookup_cta_cierre'] = array(); 
    }

   $old_value_fecha_cierre = $this->fecha_cierre;
   $old_value_estado = $this->estado;
   $old_value_fecha_ini = $this->fecha_ini;
   $old_value_fecha_fin = $this->fecha_fin;
   $old_value_tercero = $this->tercero;
   $old_value_cta_cierre = $this->cta_cierre;
   $old_value_total_debito = $this->total_debito;
   $old_value_total_credito = $this->total_credito;
   $old_value_por_descontable = $this->por_descontable;
   $old_value_cta_contable_gastos = $this->cta_contable_gastos;
   $this->nm_tira_formatacao();
   $this->nm_converte_datas(false);

   $this->nm_clear_val("cta_cierre");

   $unformatted_value_fecha_cierre = $this->fecha_cierre;
   $unformatted_value_estado = $this->estado;
   $unformatted_value_fecha_ini = $this->fecha_ini;
   $unformatted_value_fecha_fin = $this->fecha_fin;
   $unformatted_value_tercero = $this->tercero;
   $unformatted_value_cta_cierre = $this->cta_cierre;
   $unformatted_value_total_debito = $this->total_debito;
   $unformatted_value_total_credito = $this->total_credito;
   $unformatted_value_por_descontable = $this->por_descontable;
   $unformatted_value_cta_contable_gastos = $this->cta_contable_gastos;

   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_sybase))
   {
       $nm_comando = "SELECT id_puc, cuenta + ' - ' + descripcion FROM puc WHERE (length(cuenta) = 9) AND id_puc = " . substr($this->Db->qstr($this->cta_cierre), 1, -1) . " ORDER BY cuenta, descripcion";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mysql))
   {
       $nm_comando = "SELECT id_puc, concat(cuenta,' - ', descripcion) FROM puc WHERE (length(cuenta) = 9) AND id_puc = " . substr($this->Db->qstr($this->cta_cierre), 1, -1) . " ORDER BY cuenta, descripcion";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))
   {
       $nm_comando = "SELECT id_puc, cuenta&' - '&descripcion FROM puc WHERE (length(cuenta) = 9) AND id_puc = " . substr($this->Db->qstr($this->cta_cierre), 1, -1) . " ORDER BY cuenta, descripcion";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_postgres))
   {
       $nm_comando = "SELECT id_puc, cuenta||' - '||descripcion FROM puc WHERE (length(cuenta) = 9) AND id_puc = " . substr($this->Db->qstr($this->cta_cierre), 1, -1) . " ORDER BY cuenta, descripcion";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
   {
       $nm_comando = "SELECT id_puc, cuenta + ' - ' + descripcion FROM puc WHERE (length(cuenta) = 9) AND id_puc = " . substr($this->Db->qstr($this->cta_cierre), 1, -1) . " ORDER BY cuenta, descripcion";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_db2))
   {
       $nm_comando = "SELECT id_puc, cuenta||' - '||descripcion FROM puc WHERE (length(cuenta) = 9) AND id_puc = " . substr($this->Db->qstr($this->cta_cierre), 1, -1) . " ORDER BY cuenta, descripcion";
   }
   else
   {
       $nm_comando = "SELECT id_puc, cuenta||' - '||descripcion FROM puc WHERE (length(cuenta) = 9) AND id_puc = " . substr($this->Db->qstr($this->cta_cierre), 1, -1) . " ORDER BY cuenta, descripcion";
   }

   $this->fecha_cierre = $old_value_fecha_cierre;
   $this->estado = $old_value_estado;
   $this->fecha_ini = $old_value_fecha_ini;
   $this->fecha_fin = $old_value_fecha_fin;
   $this->tercero = $old_value_tercero;
   $this->cta_cierre = $old_value_cta_cierre;
   $this->total_debito = $old_value_total_debito;
   $this->total_credito = $old_value_total_credito;
   $this->por_descontable = $old_value_por_descontable;
   $this->cta_contable_gastos = $old_value_cta_contable_gastos;

   if ('' != $this->cta_cierre && '' != $this->cta_cierre && '' != $this->cta_cierre && '' != $this->cta_cierre && '' != $this->cta_cierre && '' != $this->cta_cierre && '' != $this->cta_cierre)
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
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_cierre_impuestos']['Lookup_cta_cierre'][] = $rs->fields[0];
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
$sAutocompValue = (isset($aLookup[0][$unformatted_value_cta_cierre])) ? $aLookup[0][$unformatted_value_cta_cierre] : $this->cta_cierre;
$cta_cierre_look = (isset($aLookup[0][$unformatted_value_cta_cierre])) ? $aLookup[0][$unformatted_value_cta_cierre] : $this->cta_cierre;
?>
<span id="id_read_on_cta_cierre" class="sc-ui-readonly-cta_cierre css_cta_cierre_line" style="<?php echo $sStyleReadLab_cta_cierre; ?>"><?php echo $this->form_format_readonly("cta_cierre", str_replace("<", "&lt;", $cta_cierre_look)); ?></span><span id="id_read_off_cta_cierre" class="css_read_off_cta_cierre<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_cta_cierre; ?>">
 <input class="sc-js-input scFormObjectOdd css_cta_cierre_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="display: none;" id="id_sc_field_cta_cierre" type=text name="cta_cierre" value="<?php echo $this->form_encode_input($cta_cierre) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=11"; } ?> style="display: none" alt="{datatype: 'integer', maxLength: 11, thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['cta_cierre']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['cta_cierre']['symbol_fmt']; ?>, allowNegative: false, onlyNegative: false, negativePos: <?php echo (4 == $this->field_config['cta_cierre']['format_neg'] ? "'suffix'" : "'prefix'") ?>, alignment: 'left', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" >
<?php
$aRecData['cta_cierre'] = $this->cta_cierre;
$aLookup = array();
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_cierre_impuestos']['Lookup_cta_cierre']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_cierre_impuestos']['Lookup_cta_cierre'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_cierre_impuestos']['Lookup_cta_cierre']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_cierre_impuestos']['Lookup_cta_cierre'] = array(); 
    }

   $old_value_fecha_cierre = $this->fecha_cierre;
   $old_value_estado = $this->estado;
   $old_value_fecha_ini = $this->fecha_ini;
   $old_value_fecha_fin = $this->fecha_fin;
   $old_value_tercero = $this->tercero;
   $old_value_cta_cierre = $this->cta_cierre;
   $old_value_total_debito = $this->total_debito;
   $old_value_total_credito = $this->total_credito;
   $old_value_por_descontable = $this->por_descontable;
   $old_value_cta_contable_gastos = $this->cta_contable_gastos;
   $this->nm_tira_formatacao();
   $this->nm_converte_datas(false);

   $this->nm_clear_val("cta_cierre");

   $unformatted_value_fecha_cierre = $this->fecha_cierre;
   $unformatted_value_estado = $this->estado;
   $unformatted_value_fecha_ini = $this->fecha_ini;
   $unformatted_value_fecha_fin = $this->fecha_fin;
   $unformatted_value_tercero = $this->tercero;
   $unformatted_value_cta_cierre = $this->cta_cierre;
   $unformatted_value_total_debito = $this->total_debito;
   $unformatted_value_total_credito = $this->total_credito;
   $unformatted_value_por_descontable = $this->por_descontable;
   $unformatted_value_cta_contable_gastos = $this->cta_contable_gastos;

   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_sybase))
   {
       $nm_comando = "SELECT id_puc, cuenta + ' - ' + descripcion FROM puc WHERE (length(cuenta) = 9) AND id_puc = " . substr($this->Db->qstr($this->cta_cierre), 1, -1) . " ORDER BY cuenta, descripcion";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mysql))
   {
       $nm_comando = "SELECT id_puc, concat(cuenta,' - ', descripcion) FROM puc WHERE (length(cuenta) = 9) AND id_puc = " . substr($this->Db->qstr($this->cta_cierre), 1, -1) . " ORDER BY cuenta, descripcion";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))
   {
       $nm_comando = "SELECT id_puc, cuenta&' - '&descripcion FROM puc WHERE (length(cuenta) = 9) AND id_puc = " . substr($this->Db->qstr($this->cta_cierre), 1, -1) . " ORDER BY cuenta, descripcion";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_postgres))
   {
       $nm_comando = "SELECT id_puc, cuenta||' - '||descripcion FROM puc WHERE (length(cuenta) = 9) AND id_puc = " . substr($this->Db->qstr($this->cta_cierre), 1, -1) . " ORDER BY cuenta, descripcion";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
   {
       $nm_comando = "SELECT id_puc, cuenta + ' - ' + descripcion FROM puc WHERE (length(cuenta) = 9) AND id_puc = " . substr($this->Db->qstr($this->cta_cierre), 1, -1) . " ORDER BY cuenta, descripcion";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_db2))
   {
       $nm_comando = "SELECT id_puc, cuenta||' - '||descripcion FROM puc WHERE (length(cuenta) = 9) AND id_puc = " . substr($this->Db->qstr($this->cta_cierre), 1, -1) . " ORDER BY cuenta, descripcion";
   }
   else
   {
       $nm_comando = "SELECT id_puc, cuenta||' - '||descripcion FROM puc WHERE (length(cuenta) = 9) AND id_puc = " . substr($this->Db->qstr($this->cta_cierre), 1, -1) . " ORDER BY cuenta, descripcion";
   }

   $this->fecha_cierre = $old_value_fecha_cierre;
   $this->estado = $old_value_estado;
   $this->fecha_ini = $old_value_fecha_ini;
   $this->fecha_fin = $old_value_fecha_fin;
   $this->tercero = $old_value_tercero;
   $this->cta_cierre = $old_value_cta_cierre;
   $this->total_debito = $old_value_total_debito;
   $this->total_credito = $old_value_total_credito;
   $this->por_descontable = $old_value_por_descontable;
   $this->cta_contable_gastos = $old_value_cta_contable_gastos;

   if ('' != $this->cta_cierre && '' != $this->cta_cierre && '' != $this->cta_cierre && '' != $this->cta_cierre && '' != $this->cta_cierre && '' != $this->cta_cierre && '' != $this->cta_cierre)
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
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_cierre_impuestos']['Lookup_cta_cierre'][] = $rs->fields[0];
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
$sAutocompValue = (isset($aLookup[0][$unformatted_value_cta_cierre])) ? $aLookup[0][$unformatted_value_cta_cierre] : '';
$cta_cierre_look = (isset($aLookup[0][$unformatted_value_cta_cierre])) ? $aLookup[0][$unformatted_value_cta_cierre] : '';
?>
<input type="text" id="id_ac_cta_cierre" name="cta_cierre_autocomp" class="scFormObjectOdd sc-ui-autocomp-cta_cierre css_cta_cierre_obj<?php echo $this->classes_100perc_fields['input'] ?>" size="39" value="<?php echo $sAutocompValue; ?>" alt="{datatype: 'integer', maxLength: 11, thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['cta_cierre']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['cta_cierre']['symbol_fmt']; ?>, allowNegative: false, onlyNegative: false, negativePos: <?php echo (4 == $this->field_config['cta_cierre']['format_neg'] ? "'suffix'" : "'prefix'") ?>, alignment: 'left', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}"  /></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_cta_cierre_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_cta_cierre_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>

   <?php
   if (!isset($this->nm_new_label['fuente']))
   {
       $this->nm_new_label['fuente'] = "Fuente Contable";
   }
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $fuente = $this->fuente;
   $sStyleHidden_fuente = '';
   if (isset($this->nmgp_cmp_hidden['fuente']) && $this->nmgp_cmp_hidden['fuente'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['fuente']);
       $sStyleHidden_fuente = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_fuente = 'display: none;';
   $sStyleReadInp_fuente = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['fuente']) && $this->nmgp_cmp_readonly['fuente'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['fuente']);
       $sStyleReadLab_fuente = '';
       $sStyleReadInp_fuente = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['fuente']) && $this->nmgp_cmp_hidden['fuente'] == 'off') { $sc_hidden_yes++; ?>
<input type=hidden name="fuente" value="<?php echo $this->form_encode_input($this->fuente) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_fuente_line" id="hidden_field_data_fuente" style="<?php echo $sStyleHidden_fuente; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_fuente_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_fuente_label" style=""><span id="id_label_fuente"><?php echo $this->nm_new_label['fuente']; ?></span><?php if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_cierre_impuestos']['php_cmp_required']['fuente']) || $_SESSION['sc_session'][$this->Ini->sc_page]['form_cierre_impuestos']['php_cmp_required']['fuente'] == "on") { ?> <span class="scFormRequiredOdd">*</span> <?php }?></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["fuente"]) &&  $this->nmgp_cmp_readonly["fuente"] == "on") { 
 
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_cierre_impuestos']['Lookup_fuente']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_cierre_impuestos']['Lookup_fuente'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_cierre_impuestos']['Lookup_fuente']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_cierre_impuestos']['Lookup_fuente'] = array(); 
}
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_cierre_impuestos']['Lookup_fuente']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_cierre_impuestos']['Lookup_fuente'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_cierre_impuestos']['Lookup_fuente']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_cierre_impuestos']['Lookup_fuente'] = array(); 
    }

   $old_value_fecha_cierre = $this->fecha_cierre;
   $old_value_estado = $this->estado;
   $old_value_fecha_ini = $this->fecha_ini;
   $old_value_fecha_fin = $this->fecha_fin;
   $old_value_tercero = $this->tercero;
   $old_value_cta_cierre = $this->cta_cierre;
   $old_value_total_debito = $this->total_debito;
   $old_value_total_credito = $this->total_credito;
   $old_value_por_descontable = $this->por_descontable;
   $old_value_cta_contable_gastos = $this->cta_contable_gastos;
   $this->nm_tira_formatacao();
   $this->nm_converte_datas(false);


   $unformatted_value_fecha_cierre = $this->fecha_cierre;
   $unformatted_value_estado = $this->estado;
   $unformatted_value_fecha_ini = $this->fecha_ini;
   $unformatted_value_fecha_fin = $this->fecha_fin;
   $unformatted_value_tercero = $this->tercero;
   $unformatted_value_cta_cierre = $this->cta_cierre;
   $unformatted_value_total_debito = $this->total_debito;
   $unformatted_value_total_credito = $this->total_credito;
   $unformatted_value_por_descontable = $this->por_descontable;
   $unformatted_value_cta_contable_gastos = $this->cta_contable_gastos;

   $iva_val_str = "''";
   if (!empty($this->iva))
   {
       if (is_array($this->iva))
       {
           $Tmp_array = $this->iva;
       }
       else
       {
           $Tmp_array = explode(",", $this->iva);
       }
       $iva_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $iva_val_str)
          {
             $iva_val_str .= ", ";
          }
          $iva_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $retenciones_val_str = "''";
   if (!empty($this->retenciones))
   {
       if (is_array($this->retenciones))
       {
           $Tmp_array = $this->retenciones;
       }
       else
       {
           $Tmp_array = explode(",", $this->retenciones);
       }
       $retenciones_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $retenciones_val_str)
          {
             $retenciones_val_str .= ", ";
          }
          $retenciones_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $otros_imp_val_str = "''";
   if (!empty($this->otros_imp))
   {
       if (is_array($this->otros_imp))
       {
           $Tmp_array = $this->otros_imp;
       }
       else
       {
           $Tmp_array = explode(",", $this->otros_imp);
       }
       $otros_imp_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $otros_imp_val_str)
          {
             $otros_imp_val_str .= ", ";
          }
          $otros_imp_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $nm_comando = "SELECT id, descripcion  FROM fuentes_contables  ORDER BY descripcion";

   $this->fecha_cierre = $old_value_fecha_cierre;
   $this->estado = $old_value_estado;
   $this->fecha_ini = $old_value_fecha_ini;
   $this->fecha_fin = $old_value_fecha_fin;
   $this->tercero = $old_value_tercero;
   $this->cta_cierre = $old_value_cta_cierre;
   $this->total_debito = $old_value_total_debito;
   $this->total_credito = $old_value_total_credito;
   $this->por_descontable = $old_value_por_descontable;
   $this->cta_contable_gastos = $old_value_cta_contable_gastos;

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
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_cierre_impuestos']['Lookup_fuente'][] = $rs->fields[0];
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
   $fuente_look = ""; 
   $todox = str_replace("?#?@?#?", "?#?@ ?#?", trim($nmgp_def_dados)) ; 
   $todo  = explode("?@?", $todox) ; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->fuente_1))
          {
              foreach ($this->fuente_1 as $tmp_fuente)
              {
                  if (trim($tmp_fuente) === trim($cadaselect[1])) { $fuente_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->fuente) === trim($cadaselect[1])) { $fuente_look .= $cadaselect[0]; } 
          $x++; 
   }

?>
<input type="hidden" name="fuente" value="<?php echo $this->form_encode_input($fuente) . "\">" . $fuente_look . ""; ?>
<?php } else { ?>
<?php
   $todo = $this->Form_lookup_fuente();
   $x = 0 ; 
   $fuente_look = ""; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->fuente_1))
          {
              foreach ($this->fuente_1 as $tmp_fuente)
              {
                  if (trim($tmp_fuente) === trim($cadaselect[1])) { $fuente_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->fuente) === trim($cadaselect[1])) { $fuente_look .= $cadaselect[0]; } 
          $x++; 
   }
          if (empty($fuente_look))
          {
              $fuente_look = $this->fuente;
          }
   $x = 0; 
   echo "<span id=\"id_read_on_fuente\" class=\"css_fuente_line\" style=\"" .  $sStyleReadLab_fuente . "\">" . $this->form_format_readonly("fuente", $this->form_encode_input($fuente_look)) . "</span><span id=\"id_read_off_fuente\" class=\"css_read_off_fuente" . $this->classes_100perc_fields['span_input'] . "\" style=\"white-space: nowrap; " . $sStyleReadInp_fuente . "\">";
   echo " <span id=\"idAjaxSelect_fuente\" class=\"" . $this->classes_100perc_fields['span_select'] . "\"><select class=\"sc-js-input scFormObjectOdd css_fuente_obj" . $this->classes_100perc_fields['input'] . "\" style=\"\" id=\"id_sc_field_fuente\" name=\"fuente\" size=\"1\" alt=\"{type: 'select', enterTab: false}\">" ; 
   echo "\r" ; 
   $_SESSION['sc_session'][$this->Ini->sc_page]['form_cierre_impuestos']['Lookup_fuente'][] = ''; 
   echo "  <option value=\"\">" . str_replace("<", "&lt;"," ") . "</option>" ; 
   while (!empty($todo[$x]) && !$nm_nao_carga) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          echo "  <option value=\"$cadaselect[1]\"" ; 
          if (trim($this->fuente) === trim($cadaselect[1])) 
          {
              echo " selected" ; 
          }
          if (strtoupper($cadaselect[2]) == "S") 
          {
              if (empty($this->fuente)) 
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
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_fuente_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_fuente_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php $sStyleHidden_tercero_dumb = ('' == $sStyleHidden_tercero) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_tercero_dumb" style="<?php echo $sStyleHidden_tercero_dumb; ?>"></TD>
<?php $sStyleHidden_cta_cierre_dumb = ('' == $sStyleHidden_cta_cierre) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_cta_cierre_dumb" style="<?php echo $sStyleHidden_cta_cierre_dumb; ?>"></TD>
<?php $sStyleHidden_fuente_dumb = ('' == $sStyleHidden_fuente) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_fuente_dumb" style="<?php echo $sStyleHidden_fuente_dumb; ?>"></TD>
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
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

    <TD class="scFormDataOdd css_total_debito_line" id="hidden_field_data_total_debito" style="<?php echo $sStyleHidden_total_debito; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_total_debito_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_total_debito_label" style=""><span id="id_label_total_debito"><?php echo $this->nm_new_label['total_debito']; ?></span></span><br><input type="hidden" name="total_debito" value="<?php echo $this->form_encode_input($total_debito); ?>"><span id="id_ajax_label_total_debito"><?php echo nl2br($total_debito); ?></span>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_total_debito_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_total_debito_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>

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

    <TD class="scFormDataOdd css_total_credito_line" id="hidden_field_data_total_credito" style="<?php echo $sStyleHidden_total_credito; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_total_credito_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_total_credito_label" style=""><span id="id_label_total_credito"><?php echo $this->nm_new_label['total_credito']; ?></span></span><br><input type="hidden" name="total_credito" value="<?php echo $this->form_encode_input($total_credito); ?>"><span id="id_ajax_label_total_credito"><?php echo nl2br($total_credito); ?></span>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_total_credito_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_total_credito_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>

   <?php
    if (!isset($this->nm_new_label['ver_c']))
    {
        $this->nm_new_label['ver_c'] = "";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $ver_c = $this->ver_c;
   $sStyleHidden_ver_c = '';
   if (isset($this->nmgp_cmp_hidden['ver_c']) && $this->nmgp_cmp_hidden['ver_c'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['ver_c']);
       $sStyleHidden_ver_c = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_ver_c = 'display: none;';
   $sStyleReadInp_ver_c = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['ver_c']) && $this->nmgp_cmp_readonly['ver_c'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['ver_c']);
       $sStyleReadLab_ver_c = '';
       $sStyleReadInp_ver_c = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['ver_c']) && $this->nmgp_cmp_hidden['ver_c'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="ver_c" value="<?php echo $this->form_encode_input($ver_c) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_ver_c_line" id="hidden_field_data_ver_c" style="<?php echo $sStyleHidden_ver_c; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_ver_c_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_ver_c_label" style=""><span id="id_label_ver_c"><?php echo $this->nm_new_label['ver_c']; ?></span></span><br><span id="id_read_on_ver_c css_ver_c_line" style="<?php echo $sStyleReadLab_ver_c; ?>"><?php echo $fieldContent; ?></span><span id="id_read_off_ver_c" class="css_read_off_ver_c" style="<?php echo $sStyleReadInp_ver_c; ?>">&nbsp;<a class="scFormLinkOdd" href="javascript:nm_gp_submit('<?php echo $this->Ini->link_grid_asientos_detalles_formularios_cons . "', '$this->nm_location', 'maestro_asi*scin" . $this->nmgp_dados_form['id'] . "*scoutformulario_asi*scin24*scout', 'inicio', '_blank', '0', '0', 'grid_asientos_detalles_formularios')\">"  ; ?><?php echo $ver_c?></a></span><input type="hidden" name="ver_c" value="<?php echo $this->form_encode_input($ver_c); ?>">
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_ver_c_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_ver_c_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php $sStyleHidden_total_debito_dumb = ('' == $sStyleHidden_total_debito) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_total_debito_dumb" style="<?php echo $sStyleHidden_total_debito_dumb; ?>"></TD>
<?php $sStyleHidden_total_credito_dumb = ('' == $sStyleHidden_total_credito) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_total_credito_dumb" style="<?php echo $sStyleHidden_total_credito_dumb; ?>"></TD>
<?php $sStyleHidden_ver_c_dumb = ('' == $sStyleHidden_ver_c) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_ver_c_dumb" style="<?php echo $sStyleHidden_ver_c_dumb; ?>"></TD>
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
   if (!isset($this->nm_new_label['subcentro_add']))
   {
       $this->nm_new_label['subcentro_add'] = "Subcentro para registro";
   }
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $subcentro_add = $this->subcentro_add;
   $sStyleHidden_subcentro_add = '';
   if (isset($this->nmgp_cmp_hidden['subcentro_add']) && $this->nmgp_cmp_hidden['subcentro_add'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['subcentro_add']);
       $sStyleHidden_subcentro_add = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_subcentro_add = 'display: none;';
   $sStyleReadInp_subcentro_add = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['subcentro_add']) && $this->nmgp_cmp_readonly['subcentro_add'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['subcentro_add']);
       $sStyleReadLab_subcentro_add = '';
       $sStyleReadInp_subcentro_add = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['subcentro_add']) && $this->nmgp_cmp_hidden['subcentro_add'] == 'off') { $sc_hidden_yes++; ?>
<input type=hidden name="subcentro_add" value="<?php echo $this->form_encode_input($this->subcentro_add) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_subcentro_add_line" id="hidden_field_data_subcentro_add" style="<?php echo $sStyleHidden_subcentro_add; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_subcentro_add_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_subcentro_add_label" style=""><span id="id_label_subcentro_add"><?php echo $this->nm_new_label['subcentro_add']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["subcentro_add"]) &&  $this->nmgp_cmp_readonly["subcentro_add"] == "on") { 
 
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_cierre_impuestos']['Lookup_subcentro_add']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_cierre_impuestos']['Lookup_subcentro_add'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_cierre_impuestos']['Lookup_subcentro_add']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_cierre_impuestos']['Lookup_subcentro_add'] = array(); 
}
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_cierre_impuestos']['Lookup_subcentro_add']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_cierre_impuestos']['Lookup_subcentro_add'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_cierre_impuestos']['Lookup_subcentro_add']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_cierre_impuestos']['Lookup_subcentro_add'] = array(); 
    }

   $old_value_fecha_cierre = $this->fecha_cierre;
   $old_value_estado = $this->estado;
   $old_value_fecha_ini = $this->fecha_ini;
   $old_value_fecha_fin = $this->fecha_fin;
   $old_value_tercero = $this->tercero;
   $old_value_cta_cierre = $this->cta_cierre;
   $old_value_total_debito = $this->total_debito;
   $old_value_total_credito = $this->total_credito;
   $old_value_por_descontable = $this->por_descontable;
   $old_value_cta_contable_gastos = $this->cta_contable_gastos;
   $this->nm_tira_formatacao();
   $this->nm_converte_datas(false);


   $unformatted_value_fecha_cierre = $this->fecha_cierre;
   $unformatted_value_estado = $this->estado;
   $unformatted_value_fecha_ini = $this->fecha_ini;
   $unformatted_value_fecha_fin = $this->fecha_fin;
   $unformatted_value_tercero = $this->tercero;
   $unformatted_value_cta_cierre = $this->cta_cierre;
   $unformatted_value_total_debito = $this->total_debito;
   $unformatted_value_total_credito = $this->total_credito;
   $unformatted_value_por_descontable = $this->por_descontable;
   $unformatted_value_cta_contable_gastos = $this->cta_contable_gastos;

   $nm_comando = "select SCC.id, concat(SCC.nombre,' - ',COALESCE((SELECT CC.razonsocial FROM centrocostos as CC WHERE CC.codigoempresa=SCC.id_sede),'CC')) FROM empresa_subcentrocosto as SCC";

   $this->fecha_cierre = $old_value_fecha_cierre;
   $this->estado = $old_value_estado;
   $this->fecha_ini = $old_value_fecha_ini;
   $this->fecha_fin = $old_value_fecha_fin;
   $this->tercero = $old_value_tercero;
   $this->cta_cierre = $old_value_cta_cierre;
   $this->total_debito = $old_value_total_debito;
   $this->total_credito = $old_value_total_credito;
   $this->por_descontable = $old_value_por_descontable;
   $this->cta_contable_gastos = $old_value_cta_contable_gastos;

   $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_comando;
   $_SESSION['scriptcase']['sc_sql_ult_conexao'] = '';
   if ($nm_comando != "" && $rs = $this->Db->Execute($nm_comando))
   {
       while (!$rs->EOF) 
       { 
              $nmgp_def_dados .= $rs->fields[1] . "?#?" ; 
              $nmgp_def_dados .= $rs->fields[0] . "?#?N?@?" ; 
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_cierre_impuestos']['Lookup_subcentro_add'][] = $rs->fields[0];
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
   $subcentro_add_look = ""; 
   $todox = str_replace("?#?@?#?", "?#?@ ?#?", trim($nmgp_def_dados)) ; 
   $todo  = explode("?@?", $todox) ; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->subcentro_add_1))
          {
              foreach ($this->subcentro_add_1 as $tmp_subcentro_add)
              {
                  if (trim($tmp_subcentro_add) === trim($cadaselect[1])) { $subcentro_add_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->subcentro_add) === trim($cadaselect[1])) { $subcentro_add_look .= $cadaselect[0]; } 
          $x++; 
   }

?>
<input type="hidden" name="subcentro_add" value="<?php echo $this->form_encode_input($subcentro_add) . "\">" . $subcentro_add_look . ""; ?>
<?php } else { ?>
<?php
   $todo = $this->Form_lookup_subcentro_add();
   $x = 0 ; 
   $subcentro_add_look = ""; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->subcentro_add_1))
          {
              foreach ($this->subcentro_add_1 as $tmp_subcentro_add)
              {
                  if (trim($tmp_subcentro_add) === trim($cadaselect[1])) { $subcentro_add_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->subcentro_add) === trim($cadaselect[1])) { $subcentro_add_look .= $cadaselect[0]; } 
          $x++; 
   }
          if (empty($subcentro_add_look))
          {
              $subcentro_add_look = $this->subcentro_add;
          }
   $x = 0; 
   echo "<span id=\"id_read_on_subcentro_add\" class=\"css_subcentro_add_line\" style=\"" .  $sStyleReadLab_subcentro_add . "\">" . $this->form_format_readonly("subcentro_add", $this->form_encode_input($subcentro_add_look)) . "</span><span id=\"id_read_off_subcentro_add\" class=\"css_read_off_subcentro_add" . $this->classes_100perc_fields['span_input'] . "\" style=\"white-space: nowrap; " . $sStyleReadInp_subcentro_add . "\">";
   echo " <span id=\"idAjaxSelect_subcentro_add\" class=\"" . $this->classes_100perc_fields['span_select'] . "\"><select class=\"sc-js-input scFormObjectOdd css_subcentro_add_obj" . $this->classes_100perc_fields['input'] . "\" style=\"\" id=\"id_sc_field_subcentro_add\" name=\"subcentro_add\" size=\"1\" alt=\"{type: 'select', enterTab: false}\">" ; 
   echo "\r" ; 
   $_SESSION['sc_session'][$this->Ini->sc_page]['form_cierre_impuestos']['Lookup_subcentro_add'][] = '0'; 
   echo "  <option value=\"0\">" . str_replace("<", "&lt;"," ") . "</option>" ; 
   while (!empty($todo[$x]) && !$nm_nao_carga) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          echo "  <option value=\"$cadaselect[1]\"" ; 
          if (trim($this->subcentro_add) === trim($cadaselect[1])) 
          {
              echo " selected" ; 
          }
          if (strtoupper($cadaselect[2]) == "S") 
          {
              if (empty($this->subcentro_add)) 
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
<span style="display: inline-block"><?php echo nmButtonOutput($this->arr_buttons, "bfieldhelp", "nm_mostra_mens('subcentro_add')", "nm_mostra_mens('subcentro_add')", "", "", "", "", "", "", "", $this->Ini->path_botoes, "", "", "", "", "");?>
</span></td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_subcentro_add_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_subcentro_add_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>

    <TD class="scFormDataOdd" colspan="2" >&nbsp;</TD>




<?php if ($sc_hidden_yes > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } ?>
<?php $sStyleHidden_subcentro_add_dumb = ('' == $sStyleHidden_subcentro_add) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_subcentro_add_dumb" style="<?php echo $sStyleHidden_subcentro_add_dumb; ?>"></TD>
   </tr>
<?php $sc_hidden_no = 1; ?>
</TABLE></div><!-- bloco_f -->
   </td>
   </tr></table>
   <a name="bloco_1"></a>
   <table width="100%" height="100%" cellpadding="0" cellspacing=0><tr valign="top"><td width="100%" height="">
<div id="div_hidden_bloco_1"><!-- bloco_c -->
<TABLE align="center" id="hidden_bloco_1" class="scFormTable<?php echo $this->classes_100perc_fields['table'] ?>" width="100%" style="height: 100%;">   <tr>


    <TD colspan="2" height="20" class="scFormBlock">
     <TABLE style="padding: 0px; spacing: 0px; border-width: 0px;" width="100%" height="100%">
      <TR>
       <TD align="" valign="" class="scFormBlockFont"><?php if ('' != $this->Ini->Block_img_exp && '' != $this->Ini->Block_img_col && !$this->Ini->Export_img_zip) { echo "<table style=\"border-collapse: collapse; height: 100%; width: 100%\"><tr><td style=\"vertical-align: middle; border-width: 0px; padding: 0px 2px 0px 0px\"><img id=\"SC_blk_pdf1\" src=\"" . $this->Ini->path_icones . "/" . $this->Ini->Block_img_col . "\" style=\"border: 0px; float: left\" class=\"sc-ui-block-control\"></td><td style=\"border-width: 0px; padding: 0px; width: 100%;\" class=\"scFormBlockAlign\">"; } ?>Aplica para calcular IVA transitorio<?php if ('' != $this->Ini->Block_img_exp && '' != $this->Ini->Block_img_col && !$this->Ini->Export_img_zip) { echo "</td></tr></table>"; } ?></TD>
       
      </TR>
     </TABLE>
    </TD>




   </tr>
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['por_descontable']))
    {
        $this->nm_new_label['por_descontable'] = "Porcentaje  IVA gastos (%)";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $por_descontable = $this->por_descontable;
   $sStyleHidden_por_descontable = '';
   if (isset($this->nmgp_cmp_hidden['por_descontable']) && $this->nmgp_cmp_hidden['por_descontable'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['por_descontable']);
       $sStyleHidden_por_descontable = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_por_descontable = 'display: none;';
   $sStyleReadInp_por_descontable = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['por_descontable']) && $this->nmgp_cmp_readonly['por_descontable'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['por_descontable']);
       $sStyleReadLab_por_descontable = '';
       $sStyleReadInp_por_descontable = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['por_descontable']) && $this->nmgp_cmp_hidden['por_descontable'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="por_descontable" value="<?php echo $this->form_encode_input($por_descontable) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_por_descontable_line" id="hidden_field_data_por_descontable" style="<?php echo $sStyleHidden_por_descontable; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_por_descontable_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_por_descontable_label" style=""><span id="id_label_por_descontable"><?php echo $this->nm_new_label['por_descontable']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["por_descontable"]) &&  $this->nmgp_cmp_readonly["por_descontable"] == "on") { 

 ?>
<input type="hidden" name="por_descontable" value="<?php echo $this->form_encode_input($por_descontable) . "\">" . $por_descontable . ""; ?>
<?php } else { ?>
<span id="id_read_on_por_descontable" class="sc-ui-readonly-por_descontable css_por_descontable_line" style="<?php echo $sStyleReadLab_por_descontable; ?>"><?php echo $this->form_format_readonly("por_descontable", $this->form_encode_input($this->por_descontable)); ?></span><span id="id_read_off_por_descontable" class="css_read_off_por_descontable<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_por_descontable; ?>">
 <input class="sc-js-input scFormObjectOdd css_por_descontable_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_por_descontable" type=text name="por_descontable" value="<?php echo $this->form_encode_input($por_descontable) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=11"; } ?> alt="{datatype: 'decimal', maxLength: 11, precision: 2, decimalSep: '<?php echo str_replace("'", "\'", $this->field_config['por_descontable']['symbol_dec']); ?>', thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['por_descontable']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['por_descontable']['symbol_fmt']; ?>, manualDecimals: true, allowNegative: false, onlyNegative: false, negativePos: <?php echo (4 == $this->field_config['por_descontable']['format_neg'] ? "'suffix'" : "'prefix'") ?>, alignment: 'left', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_por_descontable_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_por_descontable_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>

   <?php
    if (!isset($this->nm_new_label['cta_contable_gastos']))
    {
        $this->nm_new_label['cta_contable_gastos'] = "Cta Contable Gastos";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $cta_contable_gastos = $this->cta_contable_gastos;
   $sStyleHidden_cta_contable_gastos = '';
   if (isset($this->nmgp_cmp_hidden['cta_contable_gastos']) && $this->nmgp_cmp_hidden['cta_contable_gastos'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['cta_contable_gastos']);
       $sStyleHidden_cta_contable_gastos = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_cta_contable_gastos = 'display: none;';
   $sStyleReadInp_cta_contable_gastos = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['cta_contable_gastos']) && $this->nmgp_cmp_readonly['cta_contable_gastos'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['cta_contable_gastos']);
       $sStyleReadLab_cta_contable_gastos = '';
       $sStyleReadInp_cta_contable_gastos = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['cta_contable_gastos']) && $this->nmgp_cmp_hidden['cta_contable_gastos'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="cta_contable_gastos" value="<?php echo $this->form_encode_input($cta_contable_gastos) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_cta_contable_gastos_line" id="hidden_field_data_cta_contable_gastos" style="<?php echo $sStyleHidden_cta_contable_gastos; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_cta_contable_gastos_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_cta_contable_gastos_label" style=""><span id="id_label_cta_contable_gastos"><?php echo $this->nm_new_label['cta_contable_gastos']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["cta_contable_gastos"]) &&  $this->nmgp_cmp_readonly["cta_contable_gastos"] == "on") { 

 ?>
<input type="hidden" name="cta_contable_gastos" value="<?php echo $this->form_encode_input($cta_contable_gastos) . "\">" . $cta_contable_gastos . ""; ?>
<?php } else { ?>

<?php
$aRecData['cta_contable_gastos'] = $this->cta_contable_gastos;
$aLookup = array();
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_cierre_impuestos']['Lookup_cta_contable_gastos']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_cierre_impuestos']['Lookup_cta_contable_gastos'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_cierre_impuestos']['Lookup_cta_contable_gastos']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_cierre_impuestos']['Lookup_cta_contable_gastos'] = array(); 
    }

   $old_value_fecha_cierre = $this->fecha_cierre;
   $old_value_estado = $this->estado;
   $old_value_fecha_ini = $this->fecha_ini;
   $old_value_fecha_fin = $this->fecha_fin;
   $old_value_tercero = $this->tercero;
   $old_value_cta_cierre = $this->cta_cierre;
   $old_value_total_debito = $this->total_debito;
   $old_value_total_credito = $this->total_credito;
   $old_value_por_descontable = $this->por_descontable;
   $old_value_cta_contable_gastos = $this->cta_contable_gastos;
   $this->nm_tira_formatacao();
   $this->nm_converte_datas(false);

   $this->nm_clear_val("cta_contable_gastos");

   $unformatted_value_fecha_cierre = $this->fecha_cierre;
   $unformatted_value_estado = $this->estado;
   $unformatted_value_fecha_ini = $this->fecha_ini;
   $unformatted_value_fecha_fin = $this->fecha_fin;
   $unformatted_value_tercero = $this->tercero;
   $unformatted_value_cta_cierre = $this->cta_cierre;
   $unformatted_value_total_debito = $this->total_debito;
   $unformatted_value_total_credito = $this->total_credito;
   $unformatted_value_por_descontable = $this->por_descontable;
   $unformatted_value_cta_contable_gastos = $this->cta_contable_gastos;

   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_sybase))
   {
       $nm_comando = "SELECT id_puc, cuenta + ' - ' + descripcion FROM puc WHERE (length(cuenta) = 9) AND id_puc = " . substr($this->Db->qstr($this->cta_contable_gastos), 1, -1) . " ORDER BY cuenta, descripcion";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mysql))
   {
       $nm_comando = "SELECT id_puc, concat(cuenta,' - ', descripcion) FROM puc WHERE (length(cuenta) = 9) AND id_puc = " . substr($this->Db->qstr($this->cta_contable_gastos), 1, -1) . " ORDER BY cuenta, descripcion";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))
   {
       $nm_comando = "SELECT id_puc, cuenta&' - '&descripcion FROM puc WHERE (length(cuenta) = 9) AND id_puc = " . substr($this->Db->qstr($this->cta_contable_gastos), 1, -1) . " ORDER BY cuenta, descripcion";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_postgres))
   {
       $nm_comando = "SELECT id_puc, cuenta||' - '||descripcion FROM puc WHERE (length(cuenta) = 9) AND id_puc = " . substr($this->Db->qstr($this->cta_contable_gastos), 1, -1) . " ORDER BY cuenta, descripcion";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
   {
       $nm_comando = "SELECT id_puc, cuenta + ' - ' + descripcion FROM puc WHERE (length(cuenta) = 9) AND id_puc = " . substr($this->Db->qstr($this->cta_contable_gastos), 1, -1) . " ORDER BY cuenta, descripcion";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_db2))
   {
       $nm_comando = "SELECT id_puc, cuenta||' - '||descripcion FROM puc WHERE (length(cuenta) = 9) AND id_puc = " . substr($this->Db->qstr($this->cta_contable_gastos), 1, -1) . " ORDER BY cuenta, descripcion";
   }
   else
   {
       $nm_comando = "SELECT id_puc, cuenta||' - '||descripcion FROM puc WHERE (length(cuenta) = 9) AND id_puc = " . substr($this->Db->qstr($this->cta_contable_gastos), 1, -1) . " ORDER BY cuenta, descripcion";
   }

   $this->fecha_cierre = $old_value_fecha_cierre;
   $this->estado = $old_value_estado;
   $this->fecha_ini = $old_value_fecha_ini;
   $this->fecha_fin = $old_value_fecha_fin;
   $this->tercero = $old_value_tercero;
   $this->cta_cierre = $old_value_cta_cierre;
   $this->total_debito = $old_value_total_debito;
   $this->total_credito = $old_value_total_credito;
   $this->por_descontable = $old_value_por_descontable;
   $this->cta_contable_gastos = $old_value_cta_contable_gastos;

   if ('' != $this->cta_contable_gastos && '' != $this->cta_contable_gastos && '' != $this->cta_contable_gastos && '' != $this->cta_contable_gastos && '' != $this->cta_contable_gastos && '' != $this->cta_contable_gastos && '' != $this->cta_contable_gastos)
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
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_cierre_impuestos']['Lookup_cta_contable_gastos'][] = $rs->fields[0];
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
$sAutocompValue = (isset($aLookup[0][$unformatted_value_cta_contable_gastos])) ? $aLookup[0][$unformatted_value_cta_contable_gastos] : $this->cta_contable_gastos;
$cta_contable_gastos_look = (isset($aLookup[0][$unformatted_value_cta_contable_gastos])) ? $aLookup[0][$unformatted_value_cta_contable_gastos] : $this->cta_contable_gastos;
?>
<span id="id_read_on_cta_contable_gastos" class="sc-ui-readonly-cta_contable_gastos css_cta_contable_gastos_line" style="<?php echo $sStyleReadLab_cta_contable_gastos; ?>"><?php echo $this->form_format_readonly("cta_contable_gastos", str_replace("<", "&lt;", $cta_contable_gastos_look)); ?></span><span id="id_read_off_cta_contable_gastos" class="css_read_off_cta_contable_gastos<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_cta_contable_gastos; ?>">
 <input class="sc-js-input scFormObjectOdd css_cta_contable_gastos_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="display: none;" id="id_sc_field_cta_contable_gastos" type=text name="cta_contable_gastos" value="<?php echo $this->form_encode_input($cta_contable_gastos) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=11"; } ?> style="display: none" alt="{datatype: 'integer', maxLength: 11, thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['cta_contable_gastos']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['cta_contable_gastos']['symbol_fmt']; ?>, allowNegative: false, onlyNegative: false, negativePos: <?php echo (4 == $this->field_config['cta_contable_gastos']['format_neg'] ? "'suffix'" : "'prefix'") ?>, alignment: 'left', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" >
<?php
$aRecData['cta_contable_gastos'] = $this->cta_contable_gastos;
$aLookup = array();
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_cierre_impuestos']['Lookup_cta_contable_gastos']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_cierre_impuestos']['Lookup_cta_contable_gastos'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_cierre_impuestos']['Lookup_cta_contable_gastos']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_cierre_impuestos']['Lookup_cta_contable_gastos'] = array(); 
    }

   $old_value_fecha_cierre = $this->fecha_cierre;
   $old_value_estado = $this->estado;
   $old_value_fecha_ini = $this->fecha_ini;
   $old_value_fecha_fin = $this->fecha_fin;
   $old_value_tercero = $this->tercero;
   $old_value_cta_cierre = $this->cta_cierre;
   $old_value_total_debito = $this->total_debito;
   $old_value_total_credito = $this->total_credito;
   $old_value_por_descontable = $this->por_descontable;
   $old_value_cta_contable_gastos = $this->cta_contable_gastos;
   $this->nm_tira_formatacao();
   $this->nm_converte_datas(false);

   $this->nm_clear_val("cta_contable_gastos");

   $unformatted_value_fecha_cierre = $this->fecha_cierre;
   $unformatted_value_estado = $this->estado;
   $unformatted_value_fecha_ini = $this->fecha_ini;
   $unformatted_value_fecha_fin = $this->fecha_fin;
   $unformatted_value_tercero = $this->tercero;
   $unformatted_value_cta_cierre = $this->cta_cierre;
   $unformatted_value_total_debito = $this->total_debito;
   $unformatted_value_total_credito = $this->total_credito;
   $unformatted_value_por_descontable = $this->por_descontable;
   $unformatted_value_cta_contable_gastos = $this->cta_contable_gastos;

   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_sybase))
   {
       $nm_comando = "SELECT id_puc, cuenta + ' - ' + descripcion FROM puc WHERE (length(cuenta) = 9) AND id_puc = " . substr($this->Db->qstr($this->cta_contable_gastos), 1, -1) . " ORDER BY cuenta, descripcion";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mysql))
   {
       $nm_comando = "SELECT id_puc, concat(cuenta,' - ', descripcion) FROM puc WHERE (length(cuenta) = 9) AND id_puc = " . substr($this->Db->qstr($this->cta_contable_gastos), 1, -1) . " ORDER BY cuenta, descripcion";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))
   {
       $nm_comando = "SELECT id_puc, cuenta&' - '&descripcion FROM puc WHERE (length(cuenta) = 9) AND id_puc = " . substr($this->Db->qstr($this->cta_contable_gastos), 1, -1) . " ORDER BY cuenta, descripcion";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_postgres))
   {
       $nm_comando = "SELECT id_puc, cuenta||' - '||descripcion FROM puc WHERE (length(cuenta) = 9) AND id_puc = " . substr($this->Db->qstr($this->cta_contable_gastos), 1, -1) . " ORDER BY cuenta, descripcion";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
   {
       $nm_comando = "SELECT id_puc, cuenta + ' - ' + descripcion FROM puc WHERE (length(cuenta) = 9) AND id_puc = " . substr($this->Db->qstr($this->cta_contable_gastos), 1, -1) . " ORDER BY cuenta, descripcion";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_db2))
   {
       $nm_comando = "SELECT id_puc, cuenta||' - '||descripcion FROM puc WHERE (length(cuenta) = 9) AND id_puc = " . substr($this->Db->qstr($this->cta_contable_gastos), 1, -1) . " ORDER BY cuenta, descripcion";
   }
   else
   {
       $nm_comando = "SELECT id_puc, cuenta||' - '||descripcion FROM puc WHERE (length(cuenta) = 9) AND id_puc = " . substr($this->Db->qstr($this->cta_contable_gastos), 1, -1) . " ORDER BY cuenta, descripcion";
   }

   $this->fecha_cierre = $old_value_fecha_cierre;
   $this->estado = $old_value_estado;
   $this->fecha_ini = $old_value_fecha_ini;
   $this->fecha_fin = $old_value_fecha_fin;
   $this->tercero = $old_value_tercero;
   $this->cta_cierre = $old_value_cta_cierre;
   $this->total_debito = $old_value_total_debito;
   $this->total_credito = $old_value_total_credito;
   $this->por_descontable = $old_value_por_descontable;
   $this->cta_contable_gastos = $old_value_cta_contable_gastos;

   if ('' != $this->cta_contable_gastos && '' != $this->cta_contable_gastos && '' != $this->cta_contable_gastos && '' != $this->cta_contable_gastos && '' != $this->cta_contable_gastos && '' != $this->cta_contable_gastos && '' != $this->cta_contable_gastos)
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
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_cierre_impuestos']['Lookup_cta_contable_gastos'][] = $rs->fields[0];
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
$sAutocompValue = (isset($aLookup[0][$unformatted_value_cta_contable_gastos])) ? $aLookup[0][$unformatted_value_cta_contable_gastos] : '';
$cta_contable_gastos_look = (isset($aLookup[0][$unformatted_value_cta_contable_gastos])) ? $aLookup[0][$unformatted_value_cta_contable_gastos] : '';
?>
<input type="text" id="id_ac_cta_contable_gastos" name="cta_contable_gastos_autocomp" class="scFormObjectOdd sc-ui-autocomp-cta_contable_gastos css_cta_contable_gastos_obj<?php echo $this->classes_100perc_fields['input'] ?>" size="45" value="<?php echo $sAutocompValue; ?>" alt="{datatype: 'integer', maxLength: 11, thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['cta_contable_gastos']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['cta_contable_gastos']['symbol_fmt']; ?>, allowNegative: false, onlyNegative: false, negativePos: <?php echo (4 == $this->field_config['cta_contable_gastos']['format_neg'] ? "'suffix'" : "'prefix'") ?>, alignment: 'left', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}"  /></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_cta_contable_gastos_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_cta_contable_gastos_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 






<?php $sStyleHidden_por_descontable_dumb = ('' == $sStyleHidden_por_descontable) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_por_descontable_dumb" style="<?php echo $sStyleHidden_por_descontable_dumb; ?>"></TD>
<?php $sStyleHidden_cta_contable_gastos_dumb = ('' == $sStyleHidden_cta_contable_gastos) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_cta_contable_gastos_dumb" style="<?php echo $sStyleHidden_cta_contable_gastos_dumb; ?>"></TD>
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
       <TD align="" valign="" class="scFormBlockFont"><?php if ('' != $this->Ini->Block_img_exp && '' != $this->Ini->Block_img_col && !$this->Ini->Export_img_zip) { echo "<table style=\"border-collapse: collapse; height: 100%; width: 100%\"><tr><td style=\"vertical-align: middle; border-width: 0px; padding: 0px 2px 0px 0px\"><img id=\"SC_blk_pdf2\" src=\"" . $this->Ini->path_icones . "/" . $this->Ini->Block_img_col . "\" style=\"border: 0px; float: left\" class=\"sc-ui-block-control\"></td><td style=\"border-width: 0px; padding: 0px; width: 100%;\" class=\"scFormBlockAlign\">"; } ?>IVA<?php if ('' != $this->Ini->Block_img_exp && '' != $this->Ini->Block_img_col && !$this->Ini->Export_img_zip) { echo "</td></tr></table>"; } ?></TD>
       
      </TR>
     </TABLE>
    </TD>




   </tr>
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
   if (!isset($this->nm_new_label['iva']))
   {
       $this->nm_new_label['iva'] = "";
   }
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $iva = $this->iva;
   $sStyleHidden_iva = '';
   if (isset($this->nmgp_cmp_hidden['iva']) && $this->nmgp_cmp_hidden['iva'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['iva']);
       $sStyleHidden_iva = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_iva = 'display: none;';
   $sStyleReadInp_iva = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['iva']) && $this->nmgp_cmp_readonly['iva'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['iva']);
       $sStyleReadLab_iva = '';
       $sStyleReadInp_iva = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['iva']) && $this->nmgp_cmp_hidden['iva'] == 'off') { $sc_hidden_yes++; ?>
<input type=hidden name="iva" value="<?php echo $this->form_encode_input($this->iva) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>
<?php  $this->iva_1 = explode(",", trim($this->iva)) ; ?>
    <TD class="scFormDataOdd css_iva_line" id="hidden_field_data_iva" style="<?php echo $sStyleHidden_iva; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_iva_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_iva_label" style=""><span id="id_label_iva"><?php echo $this->nm_new_label['iva']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["iva"]) &&  $this->nmgp_cmp_readonly["iva"] == "on") { 
 
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_cierre_impuestos']['Lookup_iva']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_cierre_impuestos']['Lookup_iva'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_cierre_impuestos']['Lookup_iva']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_cierre_impuestos']['Lookup_iva'] = array(); 
}
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_cierre_impuestos']['Lookup_iva']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_cierre_impuestos']['Lookup_iva'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_cierre_impuestos']['Lookup_iva']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_cierre_impuestos']['Lookup_iva'] = array(); 
    }

   $old_value_fecha_cierre = $this->fecha_cierre;
   $old_value_estado = $this->estado;
   $old_value_fecha_ini = $this->fecha_ini;
   $old_value_fecha_fin = $this->fecha_fin;
   $old_value_tercero = $this->tercero;
   $old_value_cta_cierre = $this->cta_cierre;
   $old_value_total_debito = $this->total_debito;
   $old_value_total_credito = $this->total_credito;
   $old_value_por_descontable = $this->por_descontable;
   $old_value_cta_contable_gastos = $this->cta_contable_gastos;
   $this->nm_tira_formatacao();
   $this->nm_converte_datas(false);


   $unformatted_value_fecha_cierre = $this->fecha_cierre;
   $unformatted_value_estado = $this->estado;
   $unformatted_value_fecha_ini = $this->fecha_ini;
   $unformatted_value_fecha_fin = $this->fecha_fin;
   $unformatted_value_tercero = $this->tercero;
   $unformatted_value_cta_cierre = $this->cta_cierre;
   $unformatted_value_total_debito = $this->total_debito;
   $unformatted_value_total_credito = $this->total_credito;
   $unformatted_value_por_descontable = $this->por_descontable;
   $unformatted_value_cta_contable_gastos = $this->cta_contable_gastos;

   $nm_comando = "SELECT cta_contable, concat(porcentaje,' ', descripcion,' - ',(select cuenta from puc where id_puc=cta_contable))  FROM tabla_iva where aplica_cierre = 0 and cta_contable>0 ORDER BY porcentaje, descripcion";

   $this->fecha_cierre = $old_value_fecha_cierre;
   $this->estado = $old_value_estado;
   $this->fecha_ini = $old_value_fecha_ini;
   $this->fecha_fin = $old_value_fecha_fin;
   $this->tercero = $old_value_tercero;
   $this->cta_cierre = $old_value_cta_cierre;
   $this->total_debito = $old_value_total_debito;
   $this->total_credito = $old_value_total_credito;
   $this->por_descontable = $old_value_por_descontable;
   $this->cta_contable_gastos = $old_value_cta_contable_gastos;

   $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_comando;
   $_SESSION['scriptcase']['sc_sql_ult_conexao'] = '';
   if ($nm_comando != "" && $rs = $this->Db->Execute($nm_comando))
   {
       while (!$rs->EOF) 
       { 
              $nmgp_def_dados .= $rs->fields[1] . "?#?" ; 
              $nmgp_def_dados .= $rs->fields[0] . "?#?N?@?" ; 
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_cierre_impuestos']['Lookup_iva'][] = $rs->fields[0];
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
   $iva_look = ""; 
   $todox = str_replace("?#?@?#?", "?#?@ ?#?", trim($nmgp_def_dados)) ; 
   $todo  = explode("?@?", $todox) ; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->iva_1))
          {
              foreach ($this->iva_1 as $tmp_iva)
              {
                  if (trim($tmp_iva) === trim($cadaselect[1])) { $iva_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->iva) === trim($cadaselect[1])) { $iva_look .= $cadaselect[0]; } 
          $x++; 
   }

?>
<input type="hidden" name="iva" value="<?php echo $this->form_encode_input($iva) . "\">" . $iva_look . ""; ?>
<?php } else { ?>
<?php
   $todo = $this->Form_lookup_iva();
   $x = 0 ; 
   $iva_look = ""; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->iva_1))
          {
              foreach ($this->iva_1 as $tmp_iva)
              {
                  if (trim($tmp_iva) === trim($cadaselect[1])) { $iva_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->iva) === trim($cadaselect[1])) { $iva_look .= $cadaselect[0]; } 
          $x++; 
   }
          if (empty($iva_look))
          {
              $iva_look = $this->iva;
          }
   $x = 0; 
   echo "<span id=\"id_read_on_iva\" class=\"css_iva_line\" style=\"" .  $sStyleReadLab_iva . "\">" . $this->form_format_readonly("iva", $this->form_encode_input($iva_look)) . "</span><span id=\"id_read_off_iva\" class=\"css_read_off_iva" . $this->classes_100perc_fields['span_input'] . "\" style=\"white-space: nowrap; " . $sStyleReadInp_iva . "\">";
   echo "<table style=\"display: inline-block\"><tr><td>" ; 
   echo " <span id=\"idAjaxSelect_iva\" class=\"" . $this->classes_100perc_fields['span_select'] . "\"><select class=\"sc-js-input scFormObjectOdd css_iva_obj" . $this->classes_100perc_fields['input'] . "\" style=\"\" id=\"id_sc_field_iva\" name=\"iva_orig\" size=\"7\" multiple onDblClick=\"nm_add_sel('iva_orig', 'iva_dest', null);  \" alt=\"{type: 'select', enterTab: false}\">" ; 
   echo "\r" ; 
   while (!empty($todo[$x]) && !$nm_nao_carga) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          echo "  <option value=\"$cadaselect[1]\"" ; 
          foreach ($this->iva_1 as $Dados)
          {
              if ($Dados === $cadaselect[1])
              {
                  echo " disabled=\"disabled\" style=\"color: #A0A0A0\"";
                  break;
              }
          }
          echo ">" . str_replace('<', '&lt;',$cadaselect[0]) . "</option>" ; 
          echo "\r" ; 
          $x++ ; 
   }  ; 
   echo " </select></span>" ; 
   echo "</td>";
   echo "<td align=\"center\">";
   echo "<div class='scBtnPassField' id='iva_all_right'>";
   echo         $sCondStyle = '';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "bpassfld_rightall", "nm_add_all('iva_orig', 'iva_dest', null);    return false;", "nm_add_all('iva_orig', 'iva_dest', null);    return false;", "Bbpassfld_rightall", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "", "", "", "");?>
 
<?php
;
   echo "</div>";
   echo "<div class='scBtnPassField'>";
   echo         $sCondStyle = '';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "bpassfld_right", "nm_add_sel('iva_orig', 'iva_dest', null);    return false;", "nm_add_sel('iva_orig', 'iva_dest', null);    return false;", "Bbpassfld_righ", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "", "", "", "");?>
 
<?php
;
   echo "</div>";
   echo "<div class='scBtnPassField'>";
   echo         $sCondStyle = '';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "bpassfld_left", "nm_del_sel('iva_dest', 'iva_orig', null);    return false;", "nm_del_sel('iva_dest', 'iva_orig', null);    return false;", "Bbpassfld_left", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "", "", "", "");?>
 
<?php
;
   echo "</div>";
   echo "<div class='scBtnPassField' id='iva_all_left'>";
   echo         $sCondStyle = '';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "bpassfld_leftall", "nm_del_all('iva_dest', 'iva_orig', null);    return false;", "nm_del_all('iva_dest', 'iva_orig', null);    return false;", "Bbpassfld_leftall", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "", "", "", "");?>
 
<?php
;
   echo "</div>";
   echo "</td>";
   echo "<td>";
   echo " <select class=\"sc-js-input scFormObjectOdd css_iva_obj" . $this->classes_100perc_fields['input'] . "\" style=\"\" name=\"iva_dest\"  onBlur=\"scCssBlur(this);\"  onFocus=\"scCssFocus(this);\"  size=7 multiple onDblClick=\"nm_del_sel('iva_dest', 'iva_orig', null);  \" alt=\"{type: 'select', enterTab: false}\">";
   $x = 0 ; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          foreach ($this->iva_1 as $Dados)
          {
              if ($Dados === $cadaselect[1])
              {
                  echo "  <option value=\"$cadaselect[1]\" selected>" . str_replace('<', '&lt;',$cadaselect[0]) . "</option>"; 
                  break;
              }
          }
          $x++ ; 
   }  ; 
   echo " </select>" ; 
   echo " <input type=\"hidden\" name=\"iva\" value=\"\">" ; 
   echo "</td></tr></table>";
   echo " <script>document.F1.iva_dest.selectedIndex = -1;</script>" ; 
   echo "\r" ; 
   echo "</span>";
?> 
<?php  }?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_iva_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_iva_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 






<?php $sStyleHidden_iva_dumb = ('' == $sStyleHidden_iva) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_iva_dumb" style="<?php echo $sStyleHidden_iva_dumb; ?>"></TD>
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
       <TD align="" valign="" class="scFormBlockFont"><?php if ('' != $this->Ini->Block_img_exp && '' != $this->Ini->Block_img_col && !$this->Ini->Export_img_zip) { echo "<table style=\"border-collapse: collapse; height: 100%; width: 100%\"><tr><td style=\"vertical-align: middle; border-width: 0px; padding: 0px 2px 0px 0px\"><img id=\"SC_blk_pdf3\" src=\"" . $this->Ini->path_icones . "/" . $this->Ini->Block_img_col . "\" style=\"border: 0px; float: left\" class=\"sc-ui-block-control\"></td><td style=\"border-width: 0px; padding: 0px; width: 100%;\" class=\"scFormBlockAlign\">"; } ?>RETENCIONES<?php if ('' != $this->Ini->Block_img_exp && '' != $this->Ini->Block_img_col && !$this->Ini->Export_img_zip) { echo "</td></tr></table>"; } ?></TD>
       
      </TR>
     </TABLE>
    </TD>




   </tr>
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
   if (!isset($this->nm_new_label['retenciones']))
   {
       $this->nm_new_label['retenciones'] = "";
   }
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $retenciones = $this->retenciones;
   $sStyleHidden_retenciones = '';
   if (isset($this->nmgp_cmp_hidden['retenciones']) && $this->nmgp_cmp_hidden['retenciones'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['retenciones']);
       $sStyleHidden_retenciones = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_retenciones = 'display: none;';
   $sStyleReadInp_retenciones = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['retenciones']) && $this->nmgp_cmp_readonly['retenciones'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['retenciones']);
       $sStyleReadLab_retenciones = '';
       $sStyleReadInp_retenciones = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['retenciones']) && $this->nmgp_cmp_hidden['retenciones'] == 'off') { $sc_hidden_yes++; ?>
<input type=hidden name="retenciones" value="<?php echo $this->form_encode_input($this->retenciones) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>
<?php  $this->retenciones_1 = explode(",", trim($this->retenciones)) ; ?>
    <TD class="scFormDataOdd css_retenciones_line" id="hidden_field_data_retenciones" style="<?php echo $sStyleHidden_retenciones; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_retenciones_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_retenciones_label" style=""><span id="id_label_retenciones"><?php echo $this->nm_new_label['retenciones']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["retenciones"]) &&  $this->nmgp_cmp_readonly["retenciones"] == "on") { 
 
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_cierre_impuestos']['Lookup_retenciones']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_cierre_impuestos']['Lookup_retenciones'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_cierre_impuestos']['Lookup_retenciones']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_cierre_impuestos']['Lookup_retenciones'] = array(); 
}
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_cierre_impuestos']['Lookup_retenciones']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_cierre_impuestos']['Lookup_retenciones'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_cierre_impuestos']['Lookup_retenciones']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_cierre_impuestos']['Lookup_retenciones'] = array(); 
    }

   $old_value_fecha_cierre = $this->fecha_cierre;
   $old_value_estado = $this->estado;
   $old_value_fecha_ini = $this->fecha_ini;
   $old_value_fecha_fin = $this->fecha_fin;
   $old_value_tercero = $this->tercero;
   $old_value_cta_cierre = $this->cta_cierre;
   $old_value_total_debito = $this->total_debito;
   $old_value_total_credito = $this->total_credito;
   $old_value_por_descontable = $this->por_descontable;
   $old_value_cta_contable_gastos = $this->cta_contable_gastos;
   $this->nm_tira_formatacao();
   $this->nm_converte_datas(false);


   $unformatted_value_fecha_cierre = $this->fecha_cierre;
   $unformatted_value_estado = $this->estado;
   $unformatted_value_fecha_ini = $this->fecha_ini;
   $unformatted_value_fecha_fin = $this->fecha_fin;
   $unformatted_value_tercero = $this->tercero;
   $unformatted_value_cta_cierre = $this->cta_cierre;
   $unformatted_value_total_debito = $this->total_debito;
   $unformatted_value_total_credito = $this->total_credito;
   $unformatted_value_por_descontable = $this->por_descontable;
   $unformatted_value_cta_contable_gastos = $this->cta_contable_gastos;

   $nm_comando = "SELECT cta_contable, concat(porcentaje,' ', descripcion,' - ',(select cuenta from puc where id_puc=cta_contable))  FROM tipo_retenciones  where aplica_cierre = 0 and cta_contable>0 ORDER BY porcentaje, descripcion";

   $this->fecha_cierre = $old_value_fecha_cierre;
   $this->estado = $old_value_estado;
   $this->fecha_ini = $old_value_fecha_ini;
   $this->fecha_fin = $old_value_fecha_fin;
   $this->tercero = $old_value_tercero;
   $this->cta_cierre = $old_value_cta_cierre;
   $this->total_debito = $old_value_total_debito;
   $this->total_credito = $old_value_total_credito;
   $this->por_descontable = $old_value_por_descontable;
   $this->cta_contable_gastos = $old_value_cta_contable_gastos;

   $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_comando;
   $_SESSION['scriptcase']['sc_sql_ult_conexao'] = '';
   if ($nm_comando != "" && $rs = $this->Db->Execute($nm_comando))
   {
       while (!$rs->EOF) 
       { 
              $nmgp_def_dados .= $rs->fields[1] . "?#?" ; 
              $nmgp_def_dados .= $rs->fields[0] . "?#?N?@?" ; 
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_cierre_impuestos']['Lookup_retenciones'][] = $rs->fields[0];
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
   $retenciones_look = ""; 
   $todox = str_replace("?#?@?#?", "?#?@ ?#?", trim($nmgp_def_dados)) ; 
   $todo  = explode("?@?", $todox) ; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->retenciones_1))
          {
              foreach ($this->retenciones_1 as $tmp_retenciones)
              {
                  if (trim($tmp_retenciones) === trim($cadaselect[1])) { $retenciones_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->retenciones) === trim($cadaselect[1])) { $retenciones_look .= $cadaselect[0]; } 
          $x++; 
   }

?>
<input type="hidden" name="retenciones" value="<?php echo $this->form_encode_input($retenciones) . "\">" . $retenciones_look . ""; ?>
<?php } else { ?>
<?php
   $todo = $this->Form_lookup_retenciones();
   $x = 0 ; 
   $retenciones_look = ""; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->retenciones_1))
          {
              foreach ($this->retenciones_1 as $tmp_retenciones)
              {
                  if (trim($tmp_retenciones) === trim($cadaselect[1])) { $retenciones_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->retenciones) === trim($cadaselect[1])) { $retenciones_look .= $cadaselect[0]; } 
          $x++; 
   }
          if (empty($retenciones_look))
          {
              $retenciones_look = $this->retenciones;
          }
   $x = 0; 
   echo "<span id=\"id_read_on_retenciones\" class=\"css_retenciones_line\" style=\"" .  $sStyleReadLab_retenciones . "\">" . $this->form_format_readonly("retenciones", $this->form_encode_input($retenciones_look)) . "</span><span id=\"id_read_off_retenciones\" class=\"css_read_off_retenciones" . $this->classes_100perc_fields['span_input'] . "\" style=\"white-space: nowrap; " . $sStyleReadInp_retenciones . "\">";
   echo "<table style=\"display: inline-block\"><tr><td>" ; 
   echo " <span id=\"idAjaxSelect_retenciones\" class=\"" . $this->classes_100perc_fields['span_select'] . "\"><select class=\"sc-js-input scFormObjectOdd css_retenciones_obj" . $this->classes_100perc_fields['input'] . "\" style=\"\" id=\"id_sc_field_retenciones\" name=\"retenciones_orig\" size=\"7\" multiple onDblClick=\"nm_add_sel('retenciones_orig', 'retenciones_dest', null);  \" alt=\"{type: 'select', enterTab: false}\">" ; 
   echo "\r" ; 
   while (!empty($todo[$x]) && !$nm_nao_carga) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          echo "  <option value=\"$cadaselect[1]\"" ; 
          foreach ($this->retenciones_1 as $Dados)
          {
              if ($Dados === $cadaselect[1])
              {
                  echo " disabled=\"disabled\" style=\"color: #A0A0A0\"";
                  break;
              }
          }
          echo ">" . str_replace('<', '&lt;',$cadaselect[0]) . "</option>" ; 
          echo "\r" ; 
          $x++ ; 
   }  ; 
   echo " </select></span>" ; 
   echo "</td>";
   echo "<td align=\"center\">";
   echo "<div class='scBtnPassField' id='retenciones_all_right'>";
   echo         $sCondStyle = '';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "bpassfld_rightall", "nm_add_all('retenciones_orig', 'retenciones_dest', null);    return false;", "nm_add_all('retenciones_orig', 'retenciones_dest', null);    return false;", "Bbpassfld_rightall", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "", "", "", "");?>
 
<?php
;
   echo "</div>";
   echo "<div class='scBtnPassField'>";
   echo         $sCondStyle = '';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "bpassfld_right", "nm_add_sel('retenciones_orig', 'retenciones_dest', null);    return false;", "nm_add_sel('retenciones_orig', 'retenciones_dest', null);    return false;", "Bbpassfld_righ", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "", "", "", "");?>
 
<?php
;
   echo "</div>";
   echo "<div class='scBtnPassField'>";
   echo         $sCondStyle = '';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "bpassfld_left", "nm_del_sel('retenciones_dest', 'retenciones_orig', null);    return false;", "nm_del_sel('retenciones_dest', 'retenciones_orig', null);    return false;", "Bbpassfld_left", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "", "", "", "");?>
 
<?php
;
   echo "</div>";
   echo "<div class='scBtnPassField' id='retenciones_all_left'>";
   echo         $sCondStyle = '';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "bpassfld_leftall", "nm_del_all('retenciones_dest', 'retenciones_orig', null);    return false;", "nm_del_all('retenciones_dest', 'retenciones_orig', null);    return false;", "Bbpassfld_leftall", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "", "", "", "");?>
 
<?php
;
   echo "</div>";
   echo "</td>";
   echo "<td>";
   echo " <select class=\"sc-js-input scFormObjectOdd css_retenciones_obj" . $this->classes_100perc_fields['input'] . "\" style=\"\" name=\"retenciones_dest\"  onBlur=\"scCssBlur(this);\"  onFocus=\"scCssFocus(this);\"  size=7 multiple onDblClick=\"nm_del_sel('retenciones_dest', 'retenciones_orig', null);  \" alt=\"{type: 'select', enterTab: false}\">";
   $x = 0 ; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          foreach ($this->retenciones_1 as $Dados)
          {
              if ($Dados === $cadaselect[1])
              {
                  echo "  <option value=\"$cadaselect[1]\" selected>" . str_replace('<', '&lt;',$cadaselect[0]) . "</option>"; 
                  break;
              }
          }
          $x++ ; 
   }  ; 
   echo " </select>" ; 
   echo " <input type=\"hidden\" name=\"retenciones\" value=\"\">" ; 
   echo "</td></tr></table>";
   echo " <script>document.F1.retenciones_dest.selectedIndex = -1;</script>" ; 
   echo "\r" ; 
   echo "</span>";
?> 
<?php  }?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_retenciones_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_retenciones_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 






<?php $sStyleHidden_retenciones_dumb = ('' == $sStyleHidden_retenciones) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_retenciones_dumb" style="<?php echo $sStyleHidden_retenciones_dumb; ?>"></TD>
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
       <TD align="" valign="" class="scFormBlockFont"><?php if ('' != $this->Ini->Block_img_exp && '' != $this->Ini->Block_img_col && !$this->Ini->Export_img_zip) { echo "<table style=\"border-collapse: collapse; height: 100%; width: 100%\"><tr><td style=\"vertical-align: middle; border-width: 0px; padding: 0px 2px 0px 0px\"><img id=\"SC_blk_pdf4\" src=\"" . $this->Ini->path_icones . "/" . $this->Ini->Block_img_col . "\" style=\"border: 0px; float: left\" class=\"sc-ui-block-control\"></td><td style=\"border-width: 0px; padding: 0px; width: 100%;\" class=\"scFormBlockAlign\">"; } ?>OTROS IMPUESTOS<?php if ('' != $this->Ini->Block_img_exp && '' != $this->Ini->Block_img_col && !$this->Ini->Export_img_zip) { echo "</td></tr></table>"; } ?></TD>
       
      </TR>
     </TABLE>
    </TD>




   </tr>
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
   if (!isset($this->nm_new_label['otros_imp']))
   {
       $this->nm_new_label['otros_imp'] = "";
   }
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $otros_imp = $this->otros_imp;
   $sStyleHidden_otros_imp = '';
   if (isset($this->nmgp_cmp_hidden['otros_imp']) && $this->nmgp_cmp_hidden['otros_imp'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['otros_imp']);
       $sStyleHidden_otros_imp = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_otros_imp = 'display: none;';
   $sStyleReadInp_otros_imp = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['otros_imp']) && $this->nmgp_cmp_readonly['otros_imp'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['otros_imp']);
       $sStyleReadLab_otros_imp = '';
       $sStyleReadInp_otros_imp = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['otros_imp']) && $this->nmgp_cmp_hidden['otros_imp'] == 'off') { $sc_hidden_yes++; ?>
<input type=hidden name="otros_imp" value="<?php echo $this->form_encode_input($this->otros_imp) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>
<?php  $this->otros_imp_1 = explode(",", trim($this->otros_imp)) ; ?>
    <TD class="scFormDataOdd css_otros_imp_line" id="hidden_field_data_otros_imp" style="<?php echo $sStyleHidden_otros_imp; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_otros_imp_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_otros_imp_label" style=""><span id="id_label_otros_imp"><?php echo $this->nm_new_label['otros_imp']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["otros_imp"]) &&  $this->nmgp_cmp_readonly["otros_imp"] == "on") { 
 
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_cierre_impuestos']['Lookup_otros_imp']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_cierre_impuestos']['Lookup_otros_imp'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_cierre_impuestos']['Lookup_otros_imp']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_cierre_impuestos']['Lookup_otros_imp'] = array(); 
}
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_cierre_impuestos']['Lookup_otros_imp']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_cierre_impuestos']['Lookup_otros_imp'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_cierre_impuestos']['Lookup_otros_imp']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_cierre_impuestos']['Lookup_otros_imp'] = array(); 
    }

   $old_value_fecha_cierre = $this->fecha_cierre;
   $old_value_estado = $this->estado;
   $old_value_fecha_ini = $this->fecha_ini;
   $old_value_fecha_fin = $this->fecha_fin;
   $old_value_tercero = $this->tercero;
   $old_value_cta_cierre = $this->cta_cierre;
   $old_value_total_debito = $this->total_debito;
   $old_value_total_credito = $this->total_credito;
   $old_value_por_descontable = $this->por_descontable;
   $old_value_cta_contable_gastos = $this->cta_contable_gastos;
   $this->nm_tira_formatacao();
   $this->nm_converte_datas(false);


   $unformatted_value_fecha_cierre = $this->fecha_cierre;
   $unformatted_value_estado = $this->estado;
   $unformatted_value_fecha_ini = $this->fecha_ini;
   $unformatted_value_fecha_fin = $this->fecha_fin;
   $unformatted_value_tercero = $this->tercero;
   $unformatted_value_cta_cierre = $this->cta_cierre;
   $unformatted_value_total_debito = $this->total_debito;
   $unformatted_value_total_credito = $this->total_credito;
   $unformatted_value_por_descontable = $this->por_descontable;
   $unformatted_value_cta_contable_gastos = $this->cta_contable_gastos;

   $nm_comando = "SELECT cta_contable, concat(porcentaje,' ', concepto,' - ',(select cuenta from puc where id_puc=cta_contable))  FROM tabla_otros_impuestos  where aplica_cierre = 0 and cta_contable>0 ORDER BY porcentaje, concepto";

   $this->fecha_cierre = $old_value_fecha_cierre;
   $this->estado = $old_value_estado;
   $this->fecha_ini = $old_value_fecha_ini;
   $this->fecha_fin = $old_value_fecha_fin;
   $this->tercero = $old_value_tercero;
   $this->cta_cierre = $old_value_cta_cierre;
   $this->total_debito = $old_value_total_debito;
   $this->total_credito = $old_value_total_credito;
   $this->por_descontable = $old_value_por_descontable;
   $this->cta_contable_gastos = $old_value_cta_contable_gastos;

   $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_comando;
   $_SESSION['scriptcase']['sc_sql_ult_conexao'] = '';
   if ($nm_comando != "" && $rs = $this->Db->Execute($nm_comando))
   {
       while (!$rs->EOF) 
       { 
              $nmgp_def_dados .= $rs->fields[1] . "?#?" ; 
              $nmgp_def_dados .= $rs->fields[0] . "?#?N?@?" ; 
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_cierre_impuestos']['Lookup_otros_imp'][] = $rs->fields[0];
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
   $otros_imp_look = ""; 
   $todox = str_replace("?#?@?#?", "?#?@ ?#?", trim($nmgp_def_dados)) ; 
   $todo  = explode("?@?", $todox) ; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->otros_imp_1))
          {
              foreach ($this->otros_imp_1 as $tmp_otros_imp)
              {
                  if (trim($tmp_otros_imp) === trim($cadaselect[1])) { $otros_imp_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->otros_imp) === trim($cadaselect[1])) { $otros_imp_look .= $cadaselect[0]; } 
          $x++; 
   }

?>
<input type="hidden" name="otros_imp" value="<?php echo $this->form_encode_input($otros_imp) . "\">" . $otros_imp_look . ""; ?>
<?php } else { ?>
<?php
   $todo = $this->Form_lookup_otros_imp();
   $x = 0 ; 
   $otros_imp_look = ""; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->otros_imp_1))
          {
              foreach ($this->otros_imp_1 as $tmp_otros_imp)
              {
                  if (trim($tmp_otros_imp) === trim($cadaselect[1])) { $otros_imp_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->otros_imp) === trim($cadaselect[1])) { $otros_imp_look .= $cadaselect[0]; } 
          $x++; 
   }
          if (empty($otros_imp_look))
          {
              $otros_imp_look = $this->otros_imp;
          }
   $x = 0; 
   echo "<span id=\"id_read_on_otros_imp\" class=\"css_otros_imp_line\" style=\"" .  $sStyleReadLab_otros_imp . "\">" . $this->form_format_readonly("otros_imp", $this->form_encode_input($otros_imp_look)) . "</span><span id=\"id_read_off_otros_imp\" class=\"css_read_off_otros_imp" . $this->classes_100perc_fields['span_input'] . "\" style=\"white-space: nowrap; " . $sStyleReadInp_otros_imp . "\">";
   echo "<table style=\"display: inline-block\"><tr><td>" ; 
   echo " <span id=\"idAjaxSelect_otros_imp\" class=\"" . $this->classes_100perc_fields['span_select'] . "\"><select class=\"sc-js-input scFormObjectOdd css_otros_imp_obj" . $this->classes_100perc_fields['input'] . "\" style=\"\" id=\"id_sc_field_otros_imp\" name=\"otros_imp_orig\" size=\"7\" multiple onDblClick=\"nm_add_sel('otros_imp_orig', 'otros_imp_dest', null);  \" alt=\"{type: 'select', enterTab: false}\">" ; 
   echo "\r" ; 
   while (!empty($todo[$x]) && !$nm_nao_carga) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          echo "  <option value=\"$cadaselect[1]\"" ; 
          foreach ($this->otros_imp_1 as $Dados)
          {
              if ($Dados === $cadaselect[1])
              {
                  echo " disabled=\"disabled\" style=\"color: #A0A0A0\"";
                  break;
              }
          }
          echo ">" . str_replace('<', '&lt;',$cadaselect[0]) . "</option>" ; 
          echo "\r" ; 
          $x++ ; 
   }  ; 
   echo " </select></span>" ; 
   echo "</td>";
   echo "<td align=\"center\">";
   echo "<div class='scBtnPassField' id='otros_imp_all_right'>";
   echo         $sCondStyle = '';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "bpassfld_rightall", "nm_add_all('otros_imp_orig', 'otros_imp_dest', null);    return false;", "nm_add_all('otros_imp_orig', 'otros_imp_dest', null);    return false;", "Bbpassfld_rightall", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "", "", "", "");?>
 
<?php
;
   echo "</div>";
   echo "<div class='scBtnPassField'>";
   echo         $sCondStyle = '';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "bpassfld_right", "nm_add_sel('otros_imp_orig', 'otros_imp_dest', null);    return false;", "nm_add_sel('otros_imp_orig', 'otros_imp_dest', null);    return false;", "Bbpassfld_righ", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "", "", "", "");?>
 
<?php
;
   echo "</div>";
   echo "<div class='scBtnPassField'>";
   echo         $sCondStyle = '';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "bpassfld_left", "nm_del_sel('otros_imp_dest', 'otros_imp_orig', null);    return false;", "nm_del_sel('otros_imp_dest', 'otros_imp_orig', null);    return false;", "Bbpassfld_left", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "", "", "", "");?>
 
<?php
;
   echo "</div>";
   echo "<div class='scBtnPassField' id='otros_imp_all_left'>";
   echo         $sCondStyle = '';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "bpassfld_leftall", "nm_del_all('otros_imp_dest', 'otros_imp_orig', null);    return false;", "nm_del_all('otros_imp_dest', 'otros_imp_orig', null);    return false;", "Bbpassfld_leftall", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "", "", "", "");?>
 
<?php
;
   echo "</div>";
   echo "</td>";
   echo "<td>";
   echo " <select class=\"sc-js-input scFormObjectOdd css_otros_imp_obj" . $this->classes_100perc_fields['input'] . "\" style=\"\" name=\"otros_imp_dest\"  onBlur=\"scCssBlur(this);\"  onFocus=\"scCssFocus(this);\"  size=7 multiple onDblClick=\"nm_del_sel('otros_imp_dest', 'otros_imp_orig', null);  \" alt=\"{type: 'select', enterTab: false}\">";
   $x = 0 ; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          foreach ($this->otros_imp_1 as $Dados)
          {
              if ($Dados === $cadaselect[1])
              {
                  echo "  <option value=\"$cadaselect[1]\" selected>" . str_replace('<', '&lt;',$cadaselect[0]) . "</option>"; 
                  break;
              }
          }
          $x++ ; 
   }  ; 
   echo " </select>" ; 
   echo " <input type=\"hidden\" name=\"otros_imp\" value=\"\">" ; 
   echo "</td></tr></table>";
   echo " <script>document.F1.otros_imp_dest.selectedIndex = -1;</script>" ; 
   echo "\r" ; 
   echo "</span>";
?> 
<?php  }?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_otros_imp_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_otros_imp_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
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

    <TD class="scFormDataOdd css_usuario_line" id="hidden_field_data_usuario" style="<?php echo $sStyleHidden_usuario; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_usuario_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_usuario_label" style=""><span id="id_label_usuario"><?php echo $this->nm_new_label['usuario']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["usuario"]) &&  $this->nmgp_cmp_readonly["usuario"] == "on") { 

 ?>
<input type="hidden" name="usuario" value="<?php echo $this->form_encode_input($usuario) . "\">" . $usuario . ""; ?>
<?php } else { ?>
<span id="id_read_on_usuario" class="sc-ui-readonly-usuario css_usuario_line" style="<?php echo $sStyleReadLab_usuario; ?>"><?php echo $this->form_format_readonly("usuario", $this->form_encode_input($this->usuario)); ?></span><span id="id_read_off_usuario" class="css_read_off_usuario<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_usuario; ?>">
 <input class="sc-js-input scFormObjectOdd css_usuario_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_usuario" type=text name="usuario" value="<?php echo $this->form_encode_input($usuario) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=50"; } ?> maxlength=50 alt="{datatype: 'text', maxLength: 50, allowedChars: '<?php echo $this->allowedCharsCharset("") ?>', lettersCase: '', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_usuario_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_usuario_text"></span></td></tr></table></td></tr></table> </TD>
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
if (($this->Embutida_form || !$this->Embutida_call || $this->Grid_editavel || $this->Embutida_multi || ($this->Embutida_call && 'on' == $_SESSION['sc_session'][$this->Ini->sc_page]['form_cierre_impuestos']['embutida_liga_form_btn_nav'])) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_cierre_impuestos']['run_iframe'] != "F" && $_SESSION['sc_session'][$this->Ini->sc_page]['form_cierre_impuestos']['run_iframe'] != "R")
{
?>
    <table style="border-collapse: collapse; border-width: 0px; width: 100%"><tr><td class="scFormToolbar" style="padding: 0px; spacing: 0px">
    <table style="border-collapse: collapse; border-width: 0px; width: 100%">
    <tr> 
     <td nowrap align="left" valign="middle" width="33%" class="scFormToolbarPadding"> 
<?php
}
if (($this->Embutida_form || !$this->Embutida_call || $this->Grid_editavel || $this->Embutida_multi || ($this->Embutida_call && 'on' == $_SESSION['sc_session'][$this->Ini->sc_page]['form_cierre_impuestos']['embutida_liga_form_btn_nav'])) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_cierre_impuestos']['run_iframe'] != "F" && $_SESSION['sc_session'][$this->Ini->sc_page]['form_cierre_impuestos']['run_iframe'] != "R")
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
       <?php echo nmButtonOutput($this->arr_buttons, "binicio", "scBtnFn_sys_format_ini()", "scBtnFn_sys_format_ini()", "sc_b_ini_b", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "__NM_HINT__ (Ctrl + Shift + &#8592;)", "sc-unique-btn-11", "", "");?>
 
<?php
        $NM_btn = true;
    }
    if ($opcao_botoes != "novo") {
        $sCondStyle = ($this->nmgp_botoes['back'] == "on") ? '' : 'display: none;';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "bretorna", "scBtnFn_sys_format_ret()", "scBtnFn_sys_format_ret()", "sc_b_ret_b", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "__NM_HINT__ (Ctrl + &#8592;)", "sc-unique-btn-12", "", "");?>
 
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
       <?php echo nmButtonOutput($this->arr_buttons, "bavanca", "scBtnFn_sys_format_ava()", "scBtnFn_sys_format_ava()", "sc_b_avc_b", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "__NM_HINT__ (Ctrl + &#8594;)", "sc-unique-btn-13", "", "");?>
 
<?php
        $NM_btn = true;
    }
    if ($opcao_botoes != "novo") {
        $sCondStyle = ($this->nmgp_botoes['last'] == "on") ? '' : 'display: none;';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "bfinal", "scBtnFn_sys_format_fim()", "scBtnFn_sys_format_fim()", "sc_b_fim_b", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "__NM_HINT__ (Ctrl + Shift + &#8594;)", "sc-unique-btn-14", "", "");?>
 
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
if (($this->Embutida_form || !$this->Embutida_call || $this->Grid_editavel || $this->Embutida_multi || ($this->Embutida_call && 'on' == $_SESSION['sc_session'][$this->Ini->sc_page]['form_cierre_impuestos']['embutida_liga_form_btn_nav'])) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_cierre_impuestos']['run_iframe'] != "F" && $_SESSION['sc_session'][$this->Ini->sc_page]['form_cierre_impuestos']['run_iframe'] != "R")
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
<?php if (('novo' != $this->nmgp_opcao || $this->Embutida_form) && !$this->nmgp_form_empty && $_SESSION['sc_session'][$this->Ini->sc_page]['form_cierre_impuestos']['run_iframe'] != "R" && $_SESSION['sc_session'][$this->Ini->sc_page]['form_cierre_impuestos']['run_iframe'] != "F") { if ('parcial' == $this->form_paginacao) {?><script>summary_atualiza(<?php echo ($_SESSION['sc_session'][$this->Ini->sc_page]['form_cierre_impuestos']['reg_start'] + 1). ", " . $_SESSION['sc_session'][$this->Ini->sc_page]['form_cierre_impuestos']['reg_qtd'] . ", " . ($_SESSION['sc_session'][$this->Ini->sc_page]['form_cierre_impuestos']['total'] + 1)?>);</script><?php }} ?>
<?php if (('novo' != $this->nmgp_opcao || $this->Embutida_form) && !$this->nmgp_form_empty && $_SESSION['sc_session'][$this->Ini->sc_page]['form_cierre_impuestos']['run_iframe'] != "R" && $_SESSION['sc_session'][$this->Ini->sc_page]['form_cierre_impuestos']['run_iframe'] != "F") { if ('total' == $this->form_paginacao) {?><script>summary_atualiza(1, <?php echo $this->sc_max_reg . ", " . $this->sc_max_reg?>);</script><?php }} ?>
<?php if (('novo' != $this->nmgp_opcao || $this->Embutida_form) && !$this->nmgp_form_empty && $_SESSION['sc_session'][$this->Ini->sc_page]['form_cierre_impuestos']['run_iframe'] != "R" && $_SESSION['sc_session'][$this->Ini->sc_page]['form_cierre_impuestos']['run_iframe'] != "F") { ?><script>navpage_atualiza('<?php echo $this->SC_nav_page ?>');</script><?php } ?>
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
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_cierre_impuestos']['masterValue']))
{
    if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_cierre_impuestos']['dashboard_info']['under_dashboard']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_cierre_impuestos']['dashboard_info']['under_dashboard']) {
?>
var dbParentFrame = $(parent.document).find("[name='<?php echo $_SESSION['sc_session'][$this->Ini->sc_page]['form_cierre_impuestos']['dashboard_info']['parent_widget']; ?>']");
if (dbParentFrame && dbParentFrame[0] && dbParentFrame[0].contentWindow.scAjaxDetailValue)
{
<?php
        foreach ($_SESSION['sc_session'][$this->Ini->sc_page]['form_cierre_impuestos']['masterValue'] as $cmp_master => $val_master)
        {
?>
    dbParentFrame[0].contentWindow.scAjaxDetailValue('<?php echo $cmp_master ?>', '<?php echo $val_master ?>');
<?php
        }
        unset($_SESSION['sc_session'][$this->Ini->sc_page]['form_cierre_impuestos']['masterValue']);
?>
}
<?php
    }
    else {
?>
if (parent && parent.scAjaxDetailValue)
{
<?php
        foreach ($_SESSION['sc_session'][$this->Ini->sc_page]['form_cierre_impuestos']['masterValue'] as $cmp_master => $val_master)
        {
?>
    parent.scAjaxDetailValue('<?php echo $cmp_master ?>', '<?php echo $val_master ?>');
<?php
        }
        unset($_SESSION['sc_session'][$this->Ini->sc_page]['form_cierre_impuestos']['masterValue']);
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
    if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_cierre_impuestos']['dashboard_info']['under_dashboard']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_cierre_impuestos']['dashboard_info']['under_dashboard']) {
?>
<script>
 var dbParentFrame = $(parent.document).find("[name='<?php echo $_SESSION['sc_session'][$this->Ini->sc_page]['form_cierre_impuestos']['dashboard_info']['parent_widget']; ?>']");
 dbParentFrame[0].contentWindow.scAjaxDetailStatus("form_cierre_impuestos");
</script>
<?php
    }
    else {
        $sTamanhoIframe = isset($_POST['sc_ifr_height']) && '' != $_POST['sc_ifr_height'] ? '"' . $_POST['sc_ifr_height'] . '"' : '$(document).innerHeight()';
?>
<script>
 parent.scAjaxDetailStatus("form_cierre_impuestos");
 parent.scAjaxDetailHeight("form_cierre_impuestos", <?php echo $sTamanhoIframe; ?>);
</script>
<?php
    }
}
elseif (isset($_GET['script_case_detail']) && 'Y' == $_GET['script_case_detail'])
{
    if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_cierre_impuestos']['dashboard_info']['under_dashboard']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_cierre_impuestos']['dashboard_info']['under_dashboard']) {
    }
    else {
    $sTamanhoIframe = isset($_GET['sc_ifr_height']) && '' != $_GET['sc_ifr_height'] ? '"' . $_GET['sc_ifr_height'] . '"' : '$(document).innerHeight()';
?>
<script>
 if (0 == <?php echo $sTamanhoIframe; ?>) {
  setTimeout(function() {
   parent.scAjaxDetailHeight("form_cierre_impuestos", <?php echo $sTamanhoIframe; ?>);
  }, 100);
 }
 else {
  parent.scAjaxDetailHeight("form_cierre_impuestos", <?php echo $sTamanhoIframe; ?>);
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
if ($this->lig_edit_lookup && isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_cierre_impuestos']['sc_modal']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_cierre_impuestos']['sc_modal'])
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
	}
	function scBtnFn_sys_format_cnl() {
		if ($("#sc_b_sai_t.sc-unique-btn-4").length && $("#sc_b_sai_t.sc-unique-btn-4").is(":visible")) {
			<?php echo $this->NM_cancel_insert_new ?> document.F5.submit();
			 return;
		}
	}
	function scBtnFn_sys_format_alt() {
		if ($("#sc_b_upd_t.sc-unique-btn-5").length && $("#sc_b_upd_t.sc-unique-btn-5").is(":visible")) {
			nm_atualiza ('alterar');
			 return;
		}
	}
	function scBtnFn_fin() {
		if ($("#sc_fin_top").length && $("#sc_fin_top").is(":visible")) {
			sc_btn_fin()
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
	}
	function scBtnFn_sys_format_ret() {
		if ($("#sc_b_ret_b.sc-unique-btn-12").length && $("#sc_b_ret_b.sc-unique-btn-12").is(":visible")) {
			nm_move ('retorna');
			 return;
		}
	}
	function scBtnFn_sys_format_ava() {
		if ($("#sc_b_avc_b.sc-unique-btn-13").length && $("#sc_b_avc_b.sc-unique-btn-13").is(":visible")) {
			nm_move ('avanca');
			 return;
		}
	}
	function scBtnFn_sys_format_fim() {
		if ($("#sc_b_fim_b.sc-unique-btn-14").length && $("#sc_b_fim_b.sc-unique-btn-14").is(":visible")) {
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
<span id="sc-id-mobile-in"><?php echo $this->Ini->Nm_lang['lang_version_mobile']; ?></span>
<?php
       }
?>
<?php
$_SESSION['sc_session'][$this->Ini->sc_page]['form_cierre_impuestos']['buttonStatus'] = $this->nmgp_botoes;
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
