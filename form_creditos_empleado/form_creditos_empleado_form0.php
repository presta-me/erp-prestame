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
 <TITLE><?php if ('novo' == $this->nmgp_opcao) { echo strip_tags("Créditos"); } else { echo strip_tags("Créditos"); } ?></TITLE>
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
.css_read_off_fecha button {
	background-color: transparent;
	border: 0;
	padding: 0
}
.css_read_off_fecha_add button {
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
 if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_creditos_empleado']['embutida_pdf']))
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
 <link rel="stylesheet" type="text/css" href="<?php echo $this->Ini->path_link ?>form_creditos_empleado/form_creditos_empleado_<?php echo strtolower($_SESSION['scriptcase']['reg_conf']['css_dir']) ?>.css" />

<script>
var scFocusFirstErrorField = false;
var scFocusFirstErrorName  = "<?php echo $this->scFormFocusErrorName; ?>";
</script>

<?php
include_once("form_creditos_empleado_sajax_js.php");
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

include_once('form_creditos_empleado_jquery.php');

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

  $("#hidden_bloco_0,#hidden_bloco_1,#hidden_bloco_2,#hidden_bloco_3,#hidden_bloco_4,#hidden_bloco_5").each(function() {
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
    "hidden_bloco_0": true,
    "hidden_bloco_1": true,
    "hidden_bloco_2": true,
    "hidden_bloco_3": true,
    "hidden_bloco_4": true,
    "hidden_bloco_5": true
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
    if ("hidden_bloco_3" == block_id) {
      scAjaxDetailHeight("form_creditos_banco_detalle", $($("#nmsc_iframe_liga_form_creditos_banco_detalle")[0].contentWindow.document).innerHeight());
    }
    if ("hidden_bloco_4" == block_id) {
      scAjaxDetailHeight("grid_creditos_banco_detalle", $($("#nmsc_iframe_liga_grid_creditos_banco_detalle")[0].contentWindow.document).innerHeight());
    }
    if ("hidden_bloco_5" == block_id) {
      scAjaxDetailHeight("grid_creditos_banco_detalle2", $($("#nmsc_iframe_liga_grid_creditos_banco_detalle2")[0].contentWindow.document).innerHeight());
    }
    if ("hidden_bloco_6" == block_id) {
      scAjaxDetailHeight("form_creditos_adicionales", $($("#nmsc_iframe_liga_form_creditos_adicionales")[0].contentWindow.document).innerHeight());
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


  $(".sc-ui-autocomp-concep_nomina", elem).on("focus", function() {
   var sId = $(this).attr("id").substr(6);
   scEventControl_data[sId]["autocomp"] = true;
  }).on("blur", function() {
   var sId = $(this).attr("id").substr(6), sRow = "concep_nomina" != sId ? sId.substr(13) : "";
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
    url: "form_creditos_empleado.php",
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
      nmgp_parms: "NM_ajax_opcao?#?autocomp_concep_nomina",
      script_case_init: document.F2.script_case_init.value
     }
     return query;
    }
   }
  }).on("change", function(e) {
   var sId = $(this).attr("id").substr(6);
   $("#id_sc_field_" + sId).trigger("change");
  }).on("select2:open", function(e) {
   var sId = $(this).attr("id").substr(6), sRow = "concep_nomina" != sId ? sId.substr(13) : "";
   sc_form_creditos_empleado_concep_nomina_onfocus("id_sc_field_" + sId, sRow);
  }).on("select2:close", function(e) {
   var sId = $(this).attr("id").substr(6);
   $("#id_sc_field_" + sId).trigger("blur");
  }).on("select2:select", function(e) {
   var sId = $(this).attr("id").substr(6);
   $("#id_sc_field_" + sId).val(e.params.data.id);
  });

  $(".sc-ui-autocomp-empleado", elem).on("focus", function() {
   var sId = $(this).attr("id").substr(6);
   scEventControl_data[sId]["autocomp"] = true;
  }).on("blur", function() {
   var sId = $(this).attr("id").substr(6), sRow = "empleado" != sId ? sId.substr(8) : "";
   if ("" == $(this).val()) {
    var hasChanged = "" != $("#id_sc_field_" + sId).val();
    $("#id_sc_field_" + sId).val("");
    if (hasChanged) {
     if ('function' == typeof do_ajax_form_creditos_empleado_event_empleado_onchange) { do_ajax_form_creditos_empleado_event_empleado_onchange(sRow); }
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
     url: "form_creditos_empleado.php",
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
$str_iframe_body = ('F' == $_SESSION['sc_session'][$this->Ini->sc_page]['form_creditos_empleado']['run_iframe'] || 'R' == $_SESSION['sc_session'][$this->Ini->sc_page]['form_creditos_empleado']['run_iframe']) ? 'margin: 2px;' : '';
 if (isset($_SESSION['nm_aba_bg_color']))
 {
     $this->Ini->cor_bg_grid = $_SESSION['nm_aba_bg_color'];
     $this->Ini->img_fun_pag = $_SESSION['nm_aba_bg_img'];
 }
if ($GLOBALS["erro_incl"] == 1)
{
    $this->nmgp_opcao = "novo";
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_creditos_empleado']['opc_ant'] = "novo";
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_creditos_empleado']['recarga'] = "novo";
}
if (empty($_SESSION['sc_session'][$this->Ini->sc_page]['form_creditos_empleado']['recarga']))
{
    $opcao_botoes = $this->nmgp_opcao;
}
else
{
    $opcao_botoes = $_SESSION['sc_session'][$this->Ini->sc_page]['form_creditos_empleado']['recarga'];
}
    $remove_margin = isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_creditos_empleado']['dashboard_info']['remove_margin']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_creditos_empleado']['dashboard_info']['remove_margin'] ? 'margin: 0; ' : '';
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
 include_once("form_creditos_empleado_js0.php");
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
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_creditos_empleado']['insert_validation'] = md5(time() . rand(1, 99999));
?>
<input type="hidden" name="nmgp_ins_valid" value="<?php echo $_SESSION['sc_session'][$this->Ini->sc_page]['form_creditos_empleado']['insert_validation']; ?>">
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
$_SESSION['scriptcase']['error_span_title']['form_creditos_empleado'] = $this->Ini->Error_icon_span;
$_SESSION['scriptcase']['error_icon_title']['form_creditos_empleado'] = '' != $this->Ini->Err_ico_title ? $this->Ini->path_icones . '/' . $this->Ini->Err_ico_title : '';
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
<table id="main_table_form"  align="center" cellpadding=0 cellspacing=0  width="98%">
 <tr>
  <td>
  <div class="scFormBorder" style="<?php echo (isset($remove_border) ? $remove_border : ''); ?>">
   <table width='100%' cellspacing=0 cellpadding=0>
<?php
  if (!$this->Embutida_call && (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_creditos_empleado']['mostra_cab']) || $_SESSION['sc_session'][$this->Ini->sc_page]['form_creditos_empleado']['mostra_cab'] != "N") && (!$_SESSION['sc_session'][$this->Ini->sc_page]['form_creditos_empleado']['dashboard_info']['under_dashboard'] || !$_SESSION['sc_session'][$this->Ini->sc_page]['form_creditos_empleado']['dashboard_info']['compact_mode'] || $_SESSION['sc_session'][$this->Ini->sc_page]['form_creditos_empleado']['dashboard_info']['maximized']))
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
        	<td id="lin1_col1" class="scFormHeaderFont"><span><?php if ($this->nmgp_opcao == "novo") { echo "Créditos"; } else { echo "Créditos"; } ?></span></td>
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
if (($this->Embutida_form || !$this->Embutida_call || $this->Grid_editavel || $this->Embutida_multi || ($this->Embutida_call && 'on' == $_SESSION['sc_session'][$this->Ini->sc_page]['form_creditos_empleado']['embutida_liga_form_btn_nav'])) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_creditos_empleado']['run_iframe'] != "F" && $_SESSION['sc_session'][$this->Ini->sc_page]['form_creditos_empleado']['run_iframe'] != "R")
{
?>
    <table style="border-collapse: collapse; border-width: 0px; width: 100%"><tr><td class="scFormToolbar" style="padding: 0px; spacing: 0px">
    <table style="border-collapse: collapse; border-width: 0px; width: 100%">
    <tr> 
     <td nowrap align="left" valign="middle" width="33%" class="scFormToolbarPadding"> 
<?php
}
if (($this->Embutida_form || !$this->Embutida_call || $this->Grid_editavel || $this->Embutida_multi || ($this->Embutida_call && 'on' == $_SESSION['sc_session'][$this->Ini->sc_page]['form_creditos_empleado']['embutida_liga_form_btn_nav'])) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_creditos_empleado']['run_iframe'] != "F" && $_SESSION['sc_session'][$this->Ini->sc_page]['form_creditos_empleado']['run_iframe'] != "R")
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
    if (($opcao_botoes != "novo") && ($opcao_botoes != "novo")) {
        $sCondStyle = ($this->nmgp_botoes['add_abono'] == "on") ? '' : 'display: none;';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "add_abono", "scBtnFn_add_abono()", "scBtnFn_add_abono()", "sc_add_abono_top", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "", "", "", "");?>
 
<?php
        $NM_btn = true;
    }
    if (($opcao_botoes == "novo") && ($opcao_botoes != "novo")) {
        $sCondStyle = ($this->nmgp_botoes['add_abono'] == "on") ? '' : 'display: none;';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "add_abono", "scBtnFn_add_abono()", "scBtnFn_add_abono()", "sc_add_abono_top", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "", "", "", "");?>
 
<?php
        $NM_btn = true;
    }
    if (($opcao_botoes != "novo") && ($opcao_botoes != "novo")) {
        $sCondStyle = ($this->nmgp_botoes['cancel_apro'] == "on") ? '' : 'display: none;';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "cancel_apro", "scBtnFn_cancel_apro()", "scBtnFn_cancel_apro()", "sc_cancel_apro_top", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "", "", "", "");?>
 
<?php
        $NM_btn = true;
    }
    if (($opcao_botoes == "novo") && ($opcao_botoes != "novo")) {
        $sCondStyle = ($this->nmgp_botoes['cancel_apro'] == "on") ? '' : 'display: none;';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "cancel_apro", "scBtnFn_cancel_apro()", "scBtnFn_cancel_apro()", "sc_cancel_apro_top", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "", "", "", "");?>
 
<?php
        $NM_btn = true;
    }
?> 
     </td> 
     <td nowrap align="right" valign="middle" width="33%" class="scFormToolbarPadding"> 
<?php 
    if (($opcao_botoes != "novo") && ($opcao_botoes != "novo")) {
        $sCondStyle = ($this->nmgp_botoes['desembolso'] == "on") ? '' : 'display: none;';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "desembolso", "scBtnFn_desembolso()", "scBtnFn_desembolso()", "sc_desembolso_top", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "", "", "", "");?>
 
<?php
        $NM_btn = true;
    }
    if (($opcao_botoes == "novo") && ($opcao_botoes != "novo")) {
        $sCondStyle = ($this->nmgp_botoes['desembolso'] == "on") ? '' : 'display: none;';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "desembolso", "scBtnFn_desembolso()", "scBtnFn_desembolso()", "sc_desembolso_top", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "", "", "", "");?>
 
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
    if (($opcao_botoes != "novo") && ($opcao_botoes != "novo")) {
        $sCondStyle = ($this->nmgp_botoes['aprobado'] == "on") ? '' : 'display: none;';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "aprobado", "scBtnFn_aprobado()", "scBtnFn_aprobado()", "sc_aprobado_top", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "", "", "", "");?>
 
<?php
        $NM_btn = true;
    }
    if (($opcao_botoes == "novo") && ($opcao_botoes != "novo")) {
        $sCondStyle = ($this->nmgp_botoes['aprobado'] == "on") ? '' : 'display: none;';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "aprobado", "scBtnFn_aprobado()", "scBtnFn_aprobado()", "sc_aprobado_top", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "", "", "", "");?>
 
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
    if (($opcao_botoes != "novo") && ($opcao_botoes != "novo")) {
        $sCondStyle = ($this->nmgp_botoes['sc_btn_0'] == "on") ? '' : 'display: none;';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "sc_btn_0", "scBtnFn_sc_btn_0()", "scBtnFn_sc_btn_0()", "sc_sc_btn_0_top", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "", "", "", "");?>
 
<?php
        $NM_btn = true;
    }
    if (($opcao_botoes == "novo") && ($opcao_botoes != "novo")) {
        $sCondStyle = ($this->nmgp_botoes['sc_btn_0'] == "on") ? '' : 'display: none;';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "sc_btn_0", "scBtnFn_sc_btn_0()", "scBtnFn_sc_btn_0()", "sc_sc_btn_0_top", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "", "", "", "");?>
 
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
    if (($opcao_botoes == "novo") && (isset($_SESSION['scriptcase']['nm_sc_retorno']) && !empty($_SESSION['scriptcase']['nm_sc_retorno']) && ($nm_apl_dependente != 1 || $this->nm_Start_new) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_creditos_empleado']['run_iframe'] != "F" && $_SESSION['sc_session'][$this->Ini->sc_page]['form_creditos_empleado']['run_iframe'] != "R") && (!$this->Embutida_call) && ((!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_creditos_empleado']['dashboard_info']['under_dashboard']) || !$_SESSION['sc_session'][$this->Ini->sc_page]['form_creditos_empleado']['dashboard_info']['under_dashboard']))) {
        $sCondStyle = (($this->nm_flag_saida_novo == "S" || ($this->nm_Start_new && !$this->aba_iframe)) && $this->nmgp_botoes['exit'] == "on") ? '' : 'display: none;';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "bvoltar", "scBtnFn_sys_format_sai()", "scBtnFn_sys_format_sai()", "sc_b_sai_t", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "", "sc-unique-btn-8", "", "");?>
 
<?php
        $NM_btn = true;
    }
    if (($opcao_botoes == "novo") && (!isset($_SESSION['scriptcase']['nm_sc_retorno']) || empty($_SESSION['scriptcase']['nm_sc_retorno']) || $nm_apl_dependente == 1 || $_SESSION['sc_session'][$this->Ini->sc_page]['form_creditos_empleado']['run_iframe'] == "F" || $_SESSION['sc_session'][$this->Ini->sc_page]['form_creditos_empleado']['run_iframe'] == "R") && (!$this->Embutida_call) && ((!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_creditos_empleado']['dashboard_info']['under_dashboard']) || !$_SESSION['sc_session'][$this->Ini->sc_page]['form_creditos_empleado']['dashboard_info']['under_dashboard']))) {
        $sCondStyle = ($this->nm_flag_saida_novo == "S" && $this->nmgp_botoes['exit'] == "on") ? '' : 'display: none;';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "bvoltar", "scBtnFn_sys_format_sai()", "scBtnFn_sys_format_sai()", "sc_b_sai_t", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "", "sc-unique-btn-9", "", "");?>
 
<?php
        $NM_btn = true;
    }
    if (($opcao_botoes != "novo") && (!$this->Embutida_call) && ((!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_creditos_empleado']['dashboard_info']['under_dashboard']) || !$_SESSION['sc_session'][$this->Ini->sc_page]['form_creditos_empleado']['dashboard_info']['under_dashboard'] || (isset($this->is_calendar_app) && $this->is_calendar_app)))) {
        $sCondStyle = (isset($_SESSION['scriptcase']['nm_sc_retorno']) && !empty($_SESSION['scriptcase']['nm_sc_retorno']) && $nm_apl_dependente != 1 && $_SESSION['sc_session'][$this->Ini->sc_page]['form_creditos_empleado']['run_iframe'] != "F" && $_SESSION['sc_session'][$this->Ini->sc_page]['form_creditos_empleado']['run_iframe'] != "R" && !$this->aba_iframe && $this->nmgp_botoes['exit'] == "on") ? '' : 'display: none;';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "bsair", "scBtnFn_sys_format_sai()", "scBtnFn_sys_format_sai()", "sc_b_sai_t", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "__NM_HINT__ (Alt + Q)", "sc-unique-btn-10", "", "");?>
 
<?php
        $NM_btn = true;
    }
    if (($opcao_botoes != "novo") && (!$this->Embutida_call) && ((!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_creditos_empleado']['dashboard_info']['under_dashboard']) || !$_SESSION['sc_session'][$this->Ini->sc_page]['form_creditos_empleado']['dashboard_info']['under_dashboard'] || (isset($this->is_calendar_app) && $this->is_calendar_app)))) {
        $sCondStyle = (!isset($_SESSION['scriptcase']['nm_sc_retorno']) || empty($_SESSION['scriptcase']['nm_sc_retorno']) || $nm_apl_dependente == 1 || $_SESSION['sc_session'][$this->Ini->sc_page]['form_creditos_empleado']['run_iframe'] == "F" || $_SESSION['sc_session'][$this->Ini->sc_page]['form_creditos_empleado']['run_iframe'] == "R" || $this->aba_iframe || $this->nmgp_botoes['exit'] != "on") && ($_SESSION['sc_session'][$this->Ini->sc_page]['form_creditos_empleado']['run_iframe'] != "R" && $_SESSION['sc_session'][$this->Ini->sc_page]['form_creditos_empleado']['run_iframe'] != "F" && $this->nmgp_botoes['exit'] == "on") && ($nm_apl_dependente == 1 && $this->nmgp_botoes['exit'] == "on") ? '' : 'display: none;';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "bvoltar", "scBtnFn_sys_format_sai()", "scBtnFn_sys_format_sai()", "sc_b_sai_t", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "", "sc-unique-btn-11", "", "");?>
 
<?php
        $NM_btn = true;
    }
    if (($opcao_botoes != "novo") && (!$this->Embutida_call) && ((!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_creditos_empleado']['dashboard_info']['under_dashboard']) || !$_SESSION['sc_session'][$this->Ini->sc_page]['form_creditos_empleado']['dashboard_info']['under_dashboard'] || (isset($this->is_calendar_app) && $this->is_calendar_app)))) {
        $sCondStyle = (!isset($_SESSION['scriptcase']['nm_sc_retorno']) || empty($_SESSION['scriptcase']['nm_sc_retorno']) || $nm_apl_dependente == 1 || $_SESSION['sc_session'][$this->Ini->sc_page]['form_creditos_empleado']['run_iframe'] == "F" || $_SESSION['sc_session'][$this->Ini->sc_page]['form_creditos_empleado']['run_iframe'] == "R" || $this->aba_iframe || $this->nmgp_botoes['exit'] != "on") && ($_SESSION['sc_session'][$this->Ini->sc_page]['form_creditos_empleado']['run_iframe'] != "R" && $_SESSION['sc_session'][$this->Ini->sc_page]['form_creditos_empleado']['run_iframe'] != "F" && $this->nmgp_botoes['exit'] == "on") && ($nm_apl_dependente != 1 || $this->nmgp_botoes['exit'] != "on") && ((!$this->aba_iframe || $this->is_calendar_app) && $this->nmgp_botoes['exit'] == "on") ? '' : 'display: none;';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "bsair", "scBtnFn_sys_format_sai()", "scBtnFn_sys_format_sai()", "sc_b_sai_t", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "__NM_HINT__ (Alt + Q)", "sc-unique-btn-12", "", "");?>
 
<?php
        $NM_btn = true;
    }
}
if (($this->Embutida_form || !$this->Embutida_call || $this->Grid_editavel || $this->Embutida_multi || ($this->Embutida_call && 'on' == $_SESSION['sc_session'][$this->Ini->sc_page]['form_creditos_empleado']['embutida_liga_form_btn_nav'])) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_creditos_empleado']['run_iframe'] != "F" && $_SESSION['sc_session'][$this->Ini->sc_page]['form_creditos_empleado']['run_iframe'] != "R")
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
       if (!empty($_SESSION['sc_session'][$this->Ini->sc_page]['form_creditos_empleado']['where_filter']))
       {
           $_SESSION['sc_session'][$this->Ini->sc_page]['form_creditos_empleado']['empty_filter'] = true;
       }
  }
?>
<script type="text/javascript">
var pag_ativa = "form_creditos_empleado_form0";
</script>
<ul class="scTabLine sc-ui-page-tab-line">
<?php
    $this->tabCssClass = array(
        'form_creditos_empleado_form0' => array(
            'title' => "Datos principales",
            'class' => empty($nmgp_num_form) || $nmgp_num_form == "form_creditos_empleado_form0" ? "scTabActive" : "scTabInactive",
        ),
        'form_creditos_empleado_form1' => array(
            'title' => "Proyeccion",
            'class' => $nmgp_num_form == "form_creditos_empleado_form1" ? "scTabActive" : "scTabInactive",
        ),
        'form_creditos_empleado_form2' => array(
            'title' => "Adiciones al credito principal",
            'class' => $nmgp_num_form == "form_creditos_empleado_form2" ? "scTabActive" : "scTabInactive",
        ),
    );
        if (!empty($this->Ini->nm_hidden_pages)) {
                foreach ($this->Ini->nm_hidden_pages as $pageName => $pageStatus) {
                        if ('Datos principales' == $pageName && 'off' == $pageStatus) {
                                $this->tabCssClass['form_creditos_empleado_form0']['class'] = 'scTabInactive';
                        }
                        if ('Proyeccion' == $pageName && 'off' == $pageStatus) {
                                $this->tabCssClass['form_creditos_empleado_form1']['class'] = 'scTabInactive';
                        }
                        if ('Adiciones al credito principal' == $pageName && 'off' == $pageStatus) {
                                $this->tabCssClass['form_creditos_empleado_form2']['class'] = 'scTabInactive';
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
    $css_celula = $this->tabCssClass["form_creditos_empleado_form0"]['class'];
?>
   <li id="id_form_creditos_empleado_form0" class="<?php echo $css_celula; ?> sc-form-page">
    <a href="javascript: sc_exib_ocult_pag ('form_creditos_empleado_form0')">
     Datos principales
    </a>
   </li>
<?php
    $css_celula = $this->tabCssClass["form_creditos_empleado_form1"]['class'];
?>
   <li id="id_form_creditos_empleado_form1" class="<?php echo $css_celula; ?> sc-form-page">
    <a href="javascript: sc_exib_ocult_pag ('form_creditos_empleado_form1')">
     Proyeccion
    </a>
   </li>
<?php
    $css_celula = $this->tabCssClass["form_creditos_empleado_form2"]['class'];
?>
   <li id="id_form_creditos_empleado_form2" class="<?php echo $css_celula; ?> sc-form-page">
    <a href="javascript: sc_exib_ocult_pag ('form_creditos_empleado_form2')">
     Adiciones al credito principal
    </a>
   </li>
</ul>
<div style='clear:both'></div>
</td></tr> 
<tr><td style="padding: 0px">
<div id="form_creditos_empleado_form0" style='display: none; width: 1px; height: 0px; overflow: scroll'>
<?php $sc_hidden_no = 1; $sc_hidden_yes = 0; ?>
   <a name="bloco_0"></a>
   <table width="100%" height="100%" cellpadding="0" cellspacing=0><tr valign="top"><td width="50%" height="">
<div id="div_hidden_bloco_0"><!-- bloco_c -->
<?php
   if (!isset($this->nmgp_cmp_hidden['id']))
   {
       $this->nmgp_cmp_hidden['id'] = 'off';
   }
   if (!isset($this->nmgp_cmp_hidden['banco']))
   {
       $this->nmgp_cmp_hidden['banco'] = 'off';
   }
   if (!isset($this->nmgp_cmp_hidden['tipo_interes']))
   {
       $this->nmgp_cmp_hidden['tipo_interes'] = 'off';
   }
?>
<TABLE align="center" id="hidden_bloco_0" class="scFormTable<?php echo $this->classes_100perc_fields['table'] ?>" width="100%" style="height: 100%; border-style: inset; border-collapse: inherit;">   <tr>


    <TD colspan="2" height="20" class="scFormBlock">
     <TABLE style="padding: 0px; spacing: 0px; border-width: 0px;" width="100%" height="100%">
      <TR>
       <TD align="" valign="" class="scFormBlockFont"><?php if ('' != $this->Ini->Block_img_exp && '' != $this->Ini->Block_img_col && !$this->Ini->Export_img_zip) { echo "<table style=\"border-collapse: collapse; height: 100%; width: 100%\"><tr><td style=\"vertical-align: middle; border-width: 0px; padding: 0px 2px 0px 0px\"><img id=\"SC_blk_pdf0\" src=\"" . $this->Ini->path_icones . "/" . $this->Ini->Block_img_col . "\" style=\"border: 0px; float: left\" class=\"sc-ui-block-control\"></td><td style=\"border-width: 0px; padding: 0px; width: 100%;\" class=\"scFormBlockAlign\">"; } ?>Infomacion General<?php if ('' != $this->Ini->Block_img_exp && '' != $this->Ini->Block_img_col && !$this->Ini->Export_img_zip) { echo "</td></tr></table>"; } ?></TD>
       
      </TR>
     </TABLE>
    </TD>




   </tr>
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['serial']))
    {
        $this->nm_new_label['serial'] = "Serial";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $serial = $this->serial;
   $sStyleHidden_serial = '';
   if (isset($this->nmgp_cmp_hidden['serial']) && $this->nmgp_cmp_hidden['serial'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['serial']);
       $sStyleHidden_serial = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_serial = 'display: none;';
   $sStyleReadInp_serial = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['serial']) && $this->nmgp_cmp_readonly['serial'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['serial']);
       $sStyleReadLab_serial = '';
       $sStyleReadInp_serial = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['serial']) && $this->nmgp_cmp_hidden['serial'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="serial" value="<?php echo $this->form_encode_input($serial) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_serial_line" id="hidden_field_data_serial" style="<?php echo $sStyleHidden_serial; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_serial_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_serial_label" style=""><span id="id_label_serial"><?php echo $this->nm_new_label['serial']; ?></span></span><br><span id="id_ajax_label_serial"><?php echo $serial?></span>
<input type="hidden" name="serial" value="<?php echo $this->form_encode_input($serial); ?>">
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_serial_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_serial_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>

   <?php
    if (!isset($this->nm_new_label['fecha']))
    {
        $this->nm_new_label['fecha'] = "Fecha";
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

    <TD class="scFormDataOdd css_fecha_line" id="hidden_field_data_fecha" style="<?php echo $sStyleHidden_fecha; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_fecha_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_fecha_label" style=""><span id="id_label_fecha"><?php echo $this->nm_new_label['fecha']; ?></span><?php if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_creditos_empleado']['php_cmp_required']['fecha']) || $_SESSION['sc_session'][$this->Ini->sc_page]['form_creditos_empleado']['php_cmp_required']['fecha'] == "on") { ?> <span class="scFormRequiredOdd">*</span> <?php }?></span><br>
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
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_fecha_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_fecha_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php $sStyleHidden_serial_dumb = ('' == $sStyleHidden_serial) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_serial_dumb" style="<?php echo $sStyleHidden_serial_dumb; ?>"></TD>
<?php $sStyleHidden_fecha_dumb = ('' == $sStyleHidden_fecha) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_fecha_dumb" style="<?php echo $sStyleHidden_fecha_dumb; ?>"></TD>
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
   if (!isset($this->nm_new_label['subcentro']))
   {
       $this->nm_new_label['subcentro'] = "Subcentro";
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

    <TD class="scFormDataOdd css_subcentro_line" id="hidden_field_data_subcentro" style="<?php echo $sStyleHidden_subcentro; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_subcentro_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_subcentro_label" style=""><span id="id_label_subcentro"><?php echo $this->nm_new_label['subcentro']; ?></span><?php if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_creditos_empleado']['php_cmp_required']['subcentro']) || $_SESSION['sc_session'][$this->Ini->sc_page]['form_creditos_empleado']['php_cmp_required']['subcentro'] == "on") { ?> <span class="scFormRequiredOdd">*</span> <?php }?></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["subcentro"]) &&  $this->nmgp_cmp_readonly["subcentro"] == "on") { 
 
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_creditos_empleado']['Lookup_subcentro']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_creditos_empleado']['Lookup_subcentro'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_creditos_empleado']['Lookup_subcentro']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_creditos_empleado']['Lookup_subcentro'] = array(); 
}
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_creditos_empleado']['Lookup_subcentro']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_creditos_empleado']['Lookup_subcentro'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_creditos_empleado']['Lookup_subcentro']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_creditos_empleado']['Lookup_subcentro'] = array(); 
    }

   $old_value_fecha = $this->fecha;
   $old_value_empleado = $this->empleado;
   $old_value_concep_nomina = $this->concep_nomina;
   $old_value_banco = $this->banco;
   $old_value_plazo = $this->plazo;
   $old_value_num_credito = $this->num_credito;
   $old_value_tasa_interes = $this->tasa_interes;
   $old_value_tasa_pactada = $this->tasa_pactada;
   $old_value_tir = $this->tir;
   $old_value_monto = $this->monto;
   $old_value_addi = $this->addi;
   $old_value_gastos = $this->gastos;
   $old_value_seguro = $this->seguro;
   $old_value_iva = $this->iva;
   $old_value_retefuente = $this->retefuente;
   $old_value_saldo = $this->saldo;
   $old_value_gmf = $this->gmf;
   $old_value_interes = $this->interes;
   $old_value_ahorro = $this->ahorro;
   $old_value_fecha_add = $this->fecha_add;
   $old_value_adicion = $this->adicion;
   $old_value_id = $this->id;
   $this->nm_tira_formatacao();
   $this->nm_converte_datas(false);


   $unformatted_value_fecha = $this->fecha;
   $unformatted_value_empleado = $this->empleado;
   $unformatted_value_concep_nomina = $this->concep_nomina;
   $unformatted_value_banco = $this->banco;
   $unformatted_value_plazo = $this->plazo;
   $unformatted_value_num_credito = $this->num_credito;
   $unformatted_value_tasa_interes = $this->tasa_interes;
   $unformatted_value_tasa_pactada = $this->tasa_pactada;
   $unformatted_value_tir = $this->tir;
   $unformatted_value_monto = $this->monto;
   $unformatted_value_addi = $this->addi;
   $unformatted_value_gastos = $this->gastos;
   $unformatted_value_seguro = $this->seguro;
   $unformatted_value_iva = $this->iva;
   $unformatted_value_retefuente = $this->retefuente;
   $unformatted_value_saldo = $this->saldo;
   $unformatted_value_gmf = $this->gmf;
   $unformatted_value_interes = $this->interes;
   $unformatted_value_ahorro = $this->ahorro;
   $unformatted_value_fecha_add = $this->fecha_add;
   $unformatted_value_adicion = $this->adicion;
   $unformatted_value_id = $this->id;

   $nm_comando = "SELECT id, nombre  FROM empresa_subcentrocosto  ORDER BY nombre";

   $this->fecha = $old_value_fecha;
   $this->empleado = $old_value_empleado;
   $this->concep_nomina = $old_value_concep_nomina;
   $this->banco = $old_value_banco;
   $this->plazo = $old_value_plazo;
   $this->num_credito = $old_value_num_credito;
   $this->tasa_interes = $old_value_tasa_interes;
   $this->tasa_pactada = $old_value_tasa_pactada;
   $this->tir = $old_value_tir;
   $this->monto = $old_value_monto;
   $this->addi = $old_value_addi;
   $this->gastos = $old_value_gastos;
   $this->seguro = $old_value_seguro;
   $this->iva = $old_value_iva;
   $this->retefuente = $old_value_retefuente;
   $this->saldo = $old_value_saldo;
   $this->gmf = $old_value_gmf;
   $this->interes = $old_value_interes;
   $this->ahorro = $old_value_ahorro;
   $this->fecha_add = $old_value_fecha_add;
   $this->adicion = $old_value_adicion;
   $this->id = $old_value_id;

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
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_creditos_empleado']['Lookup_subcentro'][] = $rs->fields[0];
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
   $_SESSION['sc_session'][$this->Ini->sc_page]['form_creditos_empleado']['Lookup_subcentro'][] = ''; 
   echo "  <option value=\"\">" . str_replace("<", "&lt;"," ") . "</option>" ; 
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

   <?php
   if (!isset($this->nm_new_label['mov_dinamico']))
   {
       $this->nm_new_label['mov_dinamico'] = "Tipo Movimiento";
   }
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $mov_dinamico = $this->mov_dinamico;
   $sStyleHidden_mov_dinamico = '';
   if (isset($this->nmgp_cmp_hidden['mov_dinamico']) && $this->nmgp_cmp_hidden['mov_dinamico'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['mov_dinamico']);
       $sStyleHidden_mov_dinamico = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_mov_dinamico = 'display: none;';
   $sStyleReadInp_mov_dinamico = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['mov_dinamico']) && $this->nmgp_cmp_readonly['mov_dinamico'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['mov_dinamico']);
       $sStyleReadLab_mov_dinamico = '';
       $sStyleReadInp_mov_dinamico = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['mov_dinamico']) && $this->nmgp_cmp_hidden['mov_dinamico'] == 'off') { $sc_hidden_yes++; ?>
<input type=hidden name="mov_dinamico" value="<?php echo $this->form_encode_input($this->mov_dinamico) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_mov_dinamico_line" id="hidden_field_data_mov_dinamico" style="<?php echo $sStyleHidden_mov_dinamico; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_mov_dinamico_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_mov_dinamico_label" style=""><span id="id_label_mov_dinamico"><?php echo $this->nm_new_label['mov_dinamico']; ?></span><?php if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_creditos_empleado']['php_cmp_required']['mov_dinamico']) || $_SESSION['sc_session'][$this->Ini->sc_page]['form_creditos_empleado']['php_cmp_required']['mov_dinamico'] == "on") { ?> <span class="scFormRequiredOdd">*</span> <?php }?></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["mov_dinamico"]) &&  $this->nmgp_cmp_readonly["mov_dinamico"] == "on") { 
 
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_creditos_empleado']['Lookup_mov_dinamico']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_creditos_empleado']['Lookup_mov_dinamico'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_creditos_empleado']['Lookup_mov_dinamico']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_creditos_empleado']['Lookup_mov_dinamico'] = array(); 
}
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_creditos_empleado']['Lookup_mov_dinamico']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_creditos_empleado']['Lookup_mov_dinamico'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_creditos_empleado']['Lookup_mov_dinamico']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_creditos_empleado']['Lookup_mov_dinamico'] = array(); 
    }

   $old_value_fecha = $this->fecha;
   $old_value_empleado = $this->empleado;
   $old_value_concep_nomina = $this->concep_nomina;
   $old_value_banco = $this->banco;
   $old_value_plazo = $this->plazo;
   $old_value_num_credito = $this->num_credito;
   $old_value_tasa_interes = $this->tasa_interes;
   $old_value_tasa_pactada = $this->tasa_pactada;
   $old_value_tir = $this->tir;
   $old_value_monto = $this->monto;
   $old_value_addi = $this->addi;
   $old_value_gastos = $this->gastos;
   $old_value_seguro = $this->seguro;
   $old_value_iva = $this->iva;
   $old_value_retefuente = $this->retefuente;
   $old_value_saldo = $this->saldo;
   $old_value_gmf = $this->gmf;
   $old_value_interes = $this->interes;
   $old_value_ahorro = $this->ahorro;
   $old_value_fecha_add = $this->fecha_add;
   $old_value_adicion = $this->adicion;
   $old_value_id = $this->id;
   $this->nm_tira_formatacao();
   $this->nm_converte_datas(false);


   $unformatted_value_fecha = $this->fecha;
   $unformatted_value_empleado = $this->empleado;
   $unformatted_value_concep_nomina = $this->concep_nomina;
   $unformatted_value_banco = $this->banco;
   $unformatted_value_plazo = $this->plazo;
   $unformatted_value_num_credito = $this->num_credito;
   $unformatted_value_tasa_interes = $this->tasa_interes;
   $unformatted_value_tasa_pactada = $this->tasa_pactada;
   $unformatted_value_tir = $this->tir;
   $unformatted_value_monto = $this->monto;
   $unformatted_value_addi = $this->addi;
   $unformatted_value_gastos = $this->gastos;
   $unformatted_value_seguro = $this->seguro;
   $unformatted_value_iva = $this->iva;
   $unformatted_value_retefuente = $this->retefuente;
   $unformatted_value_saldo = $this->saldo;
   $unformatted_value_gmf = $this->gmf;
   $unformatted_value_interes = $this->interes;
   $unformatted_value_ahorro = $this->ahorro;
   $unformatted_value_fecha_add = $this->fecha_add;
   $unformatted_value_adicion = $this->adicion;
   $unformatted_value_id = $this->id;

   $nm_comando = "SELECT id, CONCAT(IF(pref <> '',CONCAT(pref,' - '),''),'',descripcion)  FROM movimientos_form where (formulario=21 and  subcentrocosto='' and mov_inventario=72) ORDER BY descripcion";

   $this->fecha = $old_value_fecha;
   $this->empleado = $old_value_empleado;
   $this->concep_nomina = $old_value_concep_nomina;
   $this->banco = $old_value_banco;
   $this->plazo = $old_value_plazo;
   $this->num_credito = $old_value_num_credito;
   $this->tasa_interes = $old_value_tasa_interes;
   $this->tasa_pactada = $old_value_tasa_pactada;
   $this->tir = $old_value_tir;
   $this->monto = $old_value_monto;
   $this->addi = $old_value_addi;
   $this->gastos = $old_value_gastos;
   $this->seguro = $old_value_seguro;
   $this->iva = $old_value_iva;
   $this->retefuente = $old_value_retefuente;
   $this->saldo = $old_value_saldo;
   $this->gmf = $old_value_gmf;
   $this->interes = $old_value_interes;
   $this->ahorro = $old_value_ahorro;
   $this->fecha_add = $old_value_fecha_add;
   $this->adicion = $old_value_adicion;
   $this->id = $old_value_id;

   $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_comando;
   $_SESSION['scriptcase']['sc_sql_ult_conexao'] = '';
   if ($nm_comando != "" && $rs = $this->Db->Execute($nm_comando))
   {
       while (!$rs->EOF) 
       { 
              $nmgp_def_dados .= $rs->fields[1] . "?#?" ; 
              $nmgp_def_dados .= $rs->fields[0] . "?#?N?@?" ; 
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_creditos_empleado']['Lookup_mov_dinamico'][] = $rs->fields[0];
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
   $mov_dinamico_look = ""; 
   $todox = str_replace("?#?@?#?", "?#?@ ?#?", trim($nmgp_def_dados)) ; 
   $todo  = explode("?@?", $todox) ; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->mov_dinamico_1))
          {
              foreach ($this->mov_dinamico_1 as $tmp_mov_dinamico)
              {
                  if (trim($tmp_mov_dinamico) === trim($cadaselect[1])) { $mov_dinamico_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->mov_dinamico) === trim($cadaselect[1])) { $mov_dinamico_look .= $cadaselect[0]; } 
          $x++; 
   }

?>
<input type="hidden" name="mov_dinamico" value="<?php echo $this->form_encode_input($mov_dinamico) . "\">" . $mov_dinamico_look . ""; ?>
<?php } else { ?>
<?php
   $todo = $this->Form_lookup_mov_dinamico();
   $x = 0 ; 
   $mov_dinamico_look = ""; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->mov_dinamico_1))
          {
              foreach ($this->mov_dinamico_1 as $tmp_mov_dinamico)
              {
                  if (trim($tmp_mov_dinamico) === trim($cadaselect[1])) { $mov_dinamico_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->mov_dinamico) === trim($cadaselect[1])) { $mov_dinamico_look .= $cadaselect[0]; } 
          $x++; 
   }
          if (empty($mov_dinamico_look))
          {
              $mov_dinamico_look = $this->mov_dinamico;
          }
   $x = 0; 
   echo "<span id=\"id_read_on_mov_dinamico\" class=\"css_mov_dinamico_line\" style=\"" .  $sStyleReadLab_mov_dinamico . "\">" . $this->form_format_readonly("mov_dinamico", $this->form_encode_input($mov_dinamico_look)) . "</span><span id=\"id_read_off_mov_dinamico\" class=\"css_read_off_mov_dinamico" . $this->classes_100perc_fields['span_input'] . "\" style=\"white-space: nowrap; " . $sStyleReadInp_mov_dinamico . "\">";
   echo " <span id=\"idAjaxSelect_mov_dinamico\" class=\"" . $this->classes_100perc_fields['span_select'] . "\"><select class=\"sc-js-input scFormObjectOdd css_mov_dinamico_obj" . $this->classes_100perc_fields['input'] . "\" style=\"\" id=\"id_sc_field_mov_dinamico\" name=\"mov_dinamico\" size=\"1\" alt=\"{type: 'select', enterTab: false}\">" ; 
   echo "\r" ; 
   while (!empty($todo[$x]) && !$nm_nao_carga) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          echo "  <option value=\"$cadaselect[1]\"" ; 
          if (trim($this->mov_dinamico) === trim($cadaselect[1])) 
          {
              echo " selected" ; 
          }
          if (strtoupper($cadaselect[2]) == "S") 
          {
              if (empty($this->mov_dinamico)) 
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
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_mov_dinamico_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_mov_dinamico_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php $sStyleHidden_subcentro_dumb = ('' == $sStyleHidden_subcentro) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_subcentro_dumb" style="<?php echo $sStyleHidden_subcentro_dumb; ?>"></TD>
<?php $sStyleHidden_mov_dinamico_dumb = ('' == $sStyleHidden_mov_dinamico) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_mov_dinamico_dumb" style="<?php echo $sStyleHidden_mov_dinamico_dumb; ?>"></TD>
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
   if (!isset($this->nm_new_label['cuenta']))
   {
       $this->nm_new_label['cuenta'] = "Parametro Contable";
   }
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $cuenta = $this->cuenta;
   $sStyleHidden_cuenta = '';
   if (isset($this->nmgp_cmp_hidden['cuenta']) && $this->nmgp_cmp_hidden['cuenta'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['cuenta']);
       $sStyleHidden_cuenta = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_cuenta = 'display: none;';
   $sStyleReadInp_cuenta = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['cuenta']) && $this->nmgp_cmp_readonly['cuenta'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['cuenta']);
       $sStyleReadLab_cuenta = '';
       $sStyleReadInp_cuenta = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['cuenta']) && $this->nmgp_cmp_hidden['cuenta'] == 'off') { $sc_hidden_yes++; ?>
<input type=hidden name="cuenta" value="<?php echo $this->form_encode_input($this->cuenta) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_cuenta_line" id="hidden_field_data_cuenta" style="<?php echo $sStyleHidden_cuenta; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_cuenta_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_cuenta_label" style=""><span id="id_label_cuenta"><?php echo $this->nm_new_label['cuenta']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["cuenta"]) &&  $this->nmgp_cmp_readonly["cuenta"] == "on") { 
 
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_creditos_empleado']['Lookup_cuenta']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_creditos_empleado']['Lookup_cuenta'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_creditos_empleado']['Lookup_cuenta']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_creditos_empleado']['Lookup_cuenta'] = array(); 
}
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_creditos_empleado']['Lookup_cuenta']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_creditos_empleado']['Lookup_cuenta'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_creditos_empleado']['Lookup_cuenta']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_creditos_empleado']['Lookup_cuenta'] = array(); 
    }

   $old_value_fecha = $this->fecha;
   $old_value_empleado = $this->empleado;
   $old_value_concep_nomina = $this->concep_nomina;
   $old_value_banco = $this->banco;
   $old_value_plazo = $this->plazo;
   $old_value_num_credito = $this->num_credito;
   $old_value_tasa_interes = $this->tasa_interes;
   $old_value_tasa_pactada = $this->tasa_pactada;
   $old_value_tir = $this->tir;
   $old_value_monto = $this->monto;
   $old_value_addi = $this->addi;
   $old_value_gastos = $this->gastos;
   $old_value_seguro = $this->seguro;
   $old_value_iva = $this->iva;
   $old_value_retefuente = $this->retefuente;
   $old_value_saldo = $this->saldo;
   $old_value_gmf = $this->gmf;
   $old_value_interes = $this->interes;
   $old_value_ahorro = $this->ahorro;
   $old_value_fecha_add = $this->fecha_add;
   $old_value_adicion = $this->adicion;
   $old_value_id = $this->id;
   $this->nm_tira_formatacao();
   $this->nm_converte_datas(false);


   $unformatted_value_fecha = $this->fecha;
   $unformatted_value_empleado = $this->empleado;
   $unformatted_value_concep_nomina = $this->concep_nomina;
   $unformatted_value_banco = $this->banco;
   $unformatted_value_plazo = $this->plazo;
   $unformatted_value_num_credito = $this->num_credito;
   $unformatted_value_tasa_interes = $this->tasa_interes;
   $unformatted_value_tasa_pactada = $this->tasa_pactada;
   $unformatted_value_tir = $this->tir;
   $unformatted_value_monto = $this->monto;
   $unformatted_value_addi = $this->addi;
   $unformatted_value_gastos = $this->gastos;
   $unformatted_value_seguro = $this->seguro;
   $unformatted_value_iva = $this->iva;
   $unformatted_value_retefuente = $this->retefuente;
   $unformatted_value_saldo = $this->saldo;
   $unformatted_value_gmf = $this->gmf;
   $unformatted_value_interes = $this->interes;
   $unformatted_value_ahorro = $this->ahorro;
   $unformatted_value_fecha_add = $this->fecha_add;
   $unformatted_value_adicion = $this->adicion;
   $unformatted_value_id = $this->id;

   $nm_comando = "SELECT DISTINCT(tipo_cuenta), (SELECT tipo FROM tipo_cuenta WHERE id_t=tipo_cuenta)  FROM relacion_tcuenta_tmovimiento WHERE movimiento=21 ORDER BY tipo_cuenta";

   $this->fecha = $old_value_fecha;
   $this->empleado = $old_value_empleado;
   $this->concep_nomina = $old_value_concep_nomina;
   $this->banco = $old_value_banco;
   $this->plazo = $old_value_plazo;
   $this->num_credito = $old_value_num_credito;
   $this->tasa_interes = $old_value_tasa_interes;
   $this->tasa_pactada = $old_value_tasa_pactada;
   $this->tir = $old_value_tir;
   $this->monto = $old_value_monto;
   $this->addi = $old_value_addi;
   $this->gastos = $old_value_gastos;
   $this->seguro = $old_value_seguro;
   $this->iva = $old_value_iva;
   $this->retefuente = $old_value_retefuente;
   $this->saldo = $old_value_saldo;
   $this->gmf = $old_value_gmf;
   $this->interes = $old_value_interes;
   $this->ahorro = $old_value_ahorro;
   $this->fecha_add = $old_value_fecha_add;
   $this->adicion = $old_value_adicion;
   $this->id = $old_value_id;

   $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_comando;
   $_SESSION['scriptcase']['sc_sql_ult_conexao'] = '';
   if ($nm_comando != "" && $rs = $this->Db->Execute($nm_comando))
   {
       while (!$rs->EOF) 
       { 
              $nmgp_def_dados .= $rs->fields[1] . "?#?" ; 
              $nmgp_def_dados .= $rs->fields[0] . "?#?N?@?" ; 
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_creditos_empleado']['Lookup_cuenta'][] = $rs->fields[0];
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
   $cuenta_look = ""; 
   $todox = str_replace("?#?@?#?", "?#?@ ?#?", trim($nmgp_def_dados)) ; 
   $todo  = explode("?@?", $todox) ; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->cuenta_1))
          {
              foreach ($this->cuenta_1 as $tmp_cuenta)
              {
                  if (trim($tmp_cuenta) === trim($cadaselect[1])) { $cuenta_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->cuenta) === trim($cadaselect[1])) { $cuenta_look .= $cadaselect[0]; } 
          $x++; 
   }

?>
<input type="hidden" name="cuenta" value="<?php echo $this->form_encode_input($cuenta) . "\">" . $cuenta_look . ""; ?>
<?php } else { ?>
<?php
   $todo = $this->Form_lookup_cuenta();
   $x = 0 ; 
   $cuenta_look = ""; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->cuenta_1))
          {
              foreach ($this->cuenta_1 as $tmp_cuenta)
              {
                  if (trim($tmp_cuenta) === trim($cadaselect[1])) { $cuenta_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->cuenta) === trim($cadaselect[1])) { $cuenta_look .= $cadaselect[0]; } 
          $x++; 
   }
          if (empty($cuenta_look))
          {
              $cuenta_look = $this->cuenta;
          }
   $x = 0; 
   echo "<span id=\"id_read_on_cuenta\" class=\"css_cuenta_line\" style=\"" .  $sStyleReadLab_cuenta . "\">" . $this->form_format_readonly("cuenta", $this->form_encode_input($cuenta_look)) . "</span><span id=\"id_read_off_cuenta\" class=\"css_read_off_cuenta" . $this->classes_100perc_fields['span_input'] . "\" style=\"white-space: nowrap; " . $sStyleReadInp_cuenta . "\">";
   echo " <span id=\"idAjaxSelect_cuenta\" class=\"" . $this->classes_100perc_fields['span_select'] . "\"><select class=\"sc-js-input scFormObjectOdd css_cuenta_obj" . $this->classes_100perc_fields['input'] . "\" style=\"\" id=\"id_sc_field_cuenta\" name=\"cuenta\" size=\"1\" alt=\"{type: 'select', enterTab: false}\">" ; 
   echo "\r" ; 
   $_SESSION['sc_session'][$this->Ini->sc_page]['form_creditos_empleado']['Lookup_cuenta'][] = ''; 
   echo "  <option value=\"\">" . str_replace("<", "&lt;"," ") . "</option>" ; 
   while (!empty($todo[$x]) && !$nm_nao_carga) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          echo "  <option value=\"$cadaselect[1]\"" ; 
          if (trim($this->cuenta) === trim($cadaselect[1])) 
          {
              echo " selected" ; 
          }
          if (strtoupper($cadaselect[2]) == "S") 
          {
              if (empty($this->cuenta)) 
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
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_cuenta_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_cuenta_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>

   <?php
    if (!isset($this->nm_new_label['empleado']))
    {
        $this->nm_new_label['empleado'] = "Tercero";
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

    <TD class="scFormDataOdd css_empleado_line" id="hidden_field_data_empleado" style="<?php echo $sStyleHidden_empleado; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_empleado_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_empleado_label" style=""><span id="id_label_empleado"><?php echo $this->nm_new_label['empleado']; ?></span><?php if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_creditos_empleado']['php_cmp_required']['empleado']) || $_SESSION['sc_session'][$this->Ini->sc_page]['form_creditos_empleado']['php_cmp_required']['empleado'] == "on") { ?> <span class="scFormRequiredOdd">*</span> <?php }?></span><br>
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
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_creditos_empleado']['Lookup_empleado']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_creditos_empleado']['Lookup_empleado'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_creditos_empleado']['Lookup_empleado']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_creditos_empleado']['Lookup_empleado'] = array(); 
    }

   $old_value_fecha = $this->fecha;
   $old_value_empleado = $this->empleado;
   $old_value_concep_nomina = $this->concep_nomina;
   $old_value_banco = $this->banco;
   $old_value_plazo = $this->plazo;
   $old_value_num_credito = $this->num_credito;
   $old_value_tasa_interes = $this->tasa_interes;
   $old_value_tasa_pactada = $this->tasa_pactada;
   $old_value_tir = $this->tir;
   $old_value_monto = $this->monto;
   $old_value_addi = $this->addi;
   $old_value_gastos = $this->gastos;
   $old_value_seguro = $this->seguro;
   $old_value_iva = $this->iva;
   $old_value_retefuente = $this->retefuente;
   $old_value_saldo = $this->saldo;
   $old_value_gmf = $this->gmf;
   $old_value_interes = $this->interes;
   $old_value_ahorro = $this->ahorro;
   $old_value_fecha_add = $this->fecha_add;
   $old_value_adicion = $this->adicion;
   $old_value_id = $this->id;
   $this->nm_tira_formatacao();
   $this->nm_converte_datas(false);

   $this->nm_clear_val("empleado");

   $unformatted_value_fecha = $this->fecha;
   $unformatted_value_empleado = $this->empleado;
   $unformatted_value_concep_nomina = $this->concep_nomina;
   $unformatted_value_banco = $this->banco;
   $unformatted_value_plazo = $this->plazo;
   $unformatted_value_num_credito = $this->num_credito;
   $unformatted_value_tasa_interes = $this->tasa_interes;
   $unformatted_value_tasa_pactada = $this->tasa_pactada;
   $unformatted_value_tir = $this->tir;
   $unformatted_value_monto = $this->monto;
   $unformatted_value_addi = $this->addi;
   $unformatted_value_gastos = $this->gastos;
   $unformatted_value_seguro = $this->seguro;
   $unformatted_value_iva = $this->iva;
   $unformatted_value_retefuente = $this->retefuente;
   $unformatted_value_saldo = $this->saldo;
   $unformatted_value_gmf = $this->gmf;
   $unformatted_value_interes = $this->interes;
   $unformatted_value_ahorro = $this->ahorro;
   $unformatted_value_fecha_add = $this->fecha_add;
   $unformatted_value_adicion = $this->adicion;
   $unformatted_value_id = $this->id;

   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_sybase))
   {
       $nm_comando = "SELECT id_t, primer_nombre + ' ' + segundo_nombre + ' ' + primer_apellido + ' ' + segundo_apellido + ' ' + id_empleado FROM empleados WHERE (activo=1) AND id_t = " . substr($this->Db->qstr($this->empleado), 1, -1) . " ORDER BY id_empleado";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mysql))
   {
       $nm_comando = "SELECT id_t, concat(primer_nombre,' ',segundo_nombre,' ',primer_apellido,' ',segundo_apellido,' ', id_empleado) FROM empleados WHERE (activo=1) AND id_t = " . substr($this->Db->qstr($this->empleado), 1, -1) . " ORDER BY id_empleado";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))
   {
       $nm_comando = "SELECT id_t, primer_nombre&' '&segundo_nombre&' '&primer_apellido&' '&segundo_apellido&' '&id_empleado FROM empleados WHERE (activo=1) AND id_t = " . substr($this->Db->qstr($this->empleado), 1, -1) . " ORDER BY id_empleado";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_postgres))
   {
       $nm_comando = "SELECT id_t, primer_nombre||' '||segundo_nombre||' '||primer_apellido||' '||segundo_apellido||' '||id_empleado FROM empleados WHERE (activo=1) AND id_t = " . substr($this->Db->qstr($this->empleado), 1, -1) . " ORDER BY id_empleado";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
   {
       $nm_comando = "SELECT id_t, primer_nombre + ' ' + segundo_nombre + ' ' + primer_apellido + ' ' + segundo_apellido + ' ' + id_empleado FROM empleados WHERE (activo=1) AND id_t = " . substr($this->Db->qstr($this->empleado), 1, -1) . " ORDER BY id_empleado";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_db2))
   {
       $nm_comando = "SELECT id_t, primer_nombre||' '||segundo_nombre||' '||primer_apellido||' '||segundo_apellido||' '||id_empleado FROM empleados WHERE (activo=1) AND id_t = " . substr($this->Db->qstr($this->empleado), 1, -1) . " ORDER BY id_empleado";
   }
   else
   {
       $nm_comando = "SELECT id_t, primer_nombre||' '||segundo_nombre||' '||primer_apellido||' '||segundo_apellido||' '||id_empleado FROM empleados WHERE (activo=1) AND id_t = " . substr($this->Db->qstr($this->empleado), 1, -1) . " ORDER BY id_empleado";
   }

   $this->fecha = $old_value_fecha;
   $this->empleado = $old_value_empleado;
   $this->concep_nomina = $old_value_concep_nomina;
   $this->banco = $old_value_banco;
   $this->plazo = $old_value_plazo;
   $this->num_credito = $old_value_num_credito;
   $this->tasa_interes = $old_value_tasa_interes;
   $this->tasa_pactada = $old_value_tasa_pactada;
   $this->tir = $old_value_tir;
   $this->monto = $old_value_monto;
   $this->addi = $old_value_addi;
   $this->gastos = $old_value_gastos;
   $this->seguro = $old_value_seguro;
   $this->iva = $old_value_iva;
   $this->retefuente = $old_value_retefuente;
   $this->saldo = $old_value_saldo;
   $this->gmf = $old_value_gmf;
   $this->interes = $old_value_interes;
   $this->ahorro = $old_value_ahorro;
   $this->fecha_add = $old_value_fecha_add;
   $this->adicion = $old_value_adicion;
   $this->id = $old_value_id;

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
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_creditos_empleado']['Lookup_empleado'][] = $rs->fields[0];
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
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=11"; } ?> style="display: none" alt="{datatype: 'integer', maxLength: 11, thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['empleado']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['empleado']['symbol_fmt']; ?>, allowNegative: false, onlyNegative: false, negativePos: <?php echo (4 == $this->field_config['empleado']['format_neg'] ? "'suffix'" : "'prefix'") ?>, enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" >
<?php
$aRecData['empleado'] = $this->empleado;
$aLookup = array();
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_creditos_empleado']['Lookup_empleado']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_creditos_empleado']['Lookup_empleado'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_creditos_empleado']['Lookup_empleado']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_creditos_empleado']['Lookup_empleado'] = array(); 
    }

   $old_value_fecha = $this->fecha;
   $old_value_empleado = $this->empleado;
   $old_value_concep_nomina = $this->concep_nomina;
   $old_value_banco = $this->banco;
   $old_value_plazo = $this->plazo;
   $old_value_num_credito = $this->num_credito;
   $old_value_tasa_interes = $this->tasa_interes;
   $old_value_tasa_pactada = $this->tasa_pactada;
   $old_value_tir = $this->tir;
   $old_value_monto = $this->monto;
   $old_value_addi = $this->addi;
   $old_value_gastos = $this->gastos;
   $old_value_seguro = $this->seguro;
   $old_value_iva = $this->iva;
   $old_value_retefuente = $this->retefuente;
   $old_value_saldo = $this->saldo;
   $old_value_gmf = $this->gmf;
   $old_value_interes = $this->interes;
   $old_value_ahorro = $this->ahorro;
   $old_value_fecha_add = $this->fecha_add;
   $old_value_adicion = $this->adicion;
   $old_value_id = $this->id;
   $this->nm_tira_formatacao();
   $this->nm_converte_datas(false);

   $this->nm_clear_val("empleado");

   $unformatted_value_fecha = $this->fecha;
   $unformatted_value_empleado = $this->empleado;
   $unformatted_value_concep_nomina = $this->concep_nomina;
   $unformatted_value_banco = $this->banco;
   $unformatted_value_plazo = $this->plazo;
   $unformatted_value_num_credito = $this->num_credito;
   $unformatted_value_tasa_interes = $this->tasa_interes;
   $unformatted_value_tasa_pactada = $this->tasa_pactada;
   $unformatted_value_tir = $this->tir;
   $unformatted_value_monto = $this->monto;
   $unformatted_value_addi = $this->addi;
   $unformatted_value_gastos = $this->gastos;
   $unformatted_value_seguro = $this->seguro;
   $unformatted_value_iva = $this->iva;
   $unformatted_value_retefuente = $this->retefuente;
   $unformatted_value_saldo = $this->saldo;
   $unformatted_value_gmf = $this->gmf;
   $unformatted_value_interes = $this->interes;
   $unformatted_value_ahorro = $this->ahorro;
   $unformatted_value_fecha_add = $this->fecha_add;
   $unformatted_value_adicion = $this->adicion;
   $unformatted_value_id = $this->id;

   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_sybase))
   {
       $nm_comando = "SELECT id_t, primer_nombre + ' ' + segundo_nombre + ' ' + primer_apellido + ' ' + segundo_apellido + ' ' + id_empleado FROM empleados WHERE (activo=1) AND id_t = " . substr($this->Db->qstr($this->empleado), 1, -1) . " ORDER BY id_empleado";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mysql))
   {
       $nm_comando = "SELECT id_t, concat(primer_nombre,' ',segundo_nombre,' ',primer_apellido,' ',segundo_apellido,' ', id_empleado) FROM empleados WHERE (activo=1) AND id_t = " . substr($this->Db->qstr($this->empleado), 1, -1) . " ORDER BY id_empleado";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))
   {
       $nm_comando = "SELECT id_t, primer_nombre&' '&segundo_nombre&' '&primer_apellido&' '&segundo_apellido&' '&id_empleado FROM empleados WHERE (activo=1) AND id_t = " . substr($this->Db->qstr($this->empleado), 1, -1) . " ORDER BY id_empleado";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_postgres))
   {
       $nm_comando = "SELECT id_t, primer_nombre||' '||segundo_nombre||' '||primer_apellido||' '||segundo_apellido||' '||id_empleado FROM empleados WHERE (activo=1) AND id_t = " . substr($this->Db->qstr($this->empleado), 1, -1) . " ORDER BY id_empleado";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
   {
       $nm_comando = "SELECT id_t, primer_nombre + ' ' + segundo_nombre + ' ' + primer_apellido + ' ' + segundo_apellido + ' ' + id_empleado FROM empleados WHERE (activo=1) AND id_t = " . substr($this->Db->qstr($this->empleado), 1, -1) . " ORDER BY id_empleado";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_db2))
   {
       $nm_comando = "SELECT id_t, primer_nombre||' '||segundo_nombre||' '||primer_apellido||' '||segundo_apellido||' '||id_empleado FROM empleados WHERE (activo=1) AND id_t = " . substr($this->Db->qstr($this->empleado), 1, -1) . " ORDER BY id_empleado";
   }
   else
   {
       $nm_comando = "SELECT id_t, primer_nombre||' '||segundo_nombre||' '||primer_apellido||' '||segundo_apellido||' '||id_empleado FROM empleados WHERE (activo=1) AND id_t = " . substr($this->Db->qstr($this->empleado), 1, -1) . " ORDER BY id_empleado";
   }

   $this->fecha = $old_value_fecha;
   $this->empleado = $old_value_empleado;
   $this->concep_nomina = $old_value_concep_nomina;
   $this->banco = $old_value_banco;
   $this->plazo = $old_value_plazo;
   $this->num_credito = $old_value_num_credito;
   $this->tasa_interes = $old_value_tasa_interes;
   $this->tasa_pactada = $old_value_tasa_pactada;
   $this->tir = $old_value_tir;
   $this->monto = $old_value_monto;
   $this->addi = $old_value_addi;
   $this->gastos = $old_value_gastos;
   $this->seguro = $old_value_seguro;
   $this->iva = $old_value_iva;
   $this->retefuente = $old_value_retefuente;
   $this->saldo = $old_value_saldo;
   $this->gmf = $old_value_gmf;
   $this->interes = $old_value_interes;
   $this->ahorro = $old_value_ahorro;
   $this->fecha_add = $old_value_fecha_add;
   $this->adicion = $old_value_adicion;
   $this->id = $old_value_id;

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
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_creditos_empleado']['Lookup_empleado'][] = $rs->fields[0];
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
<input type="text" id="id_ac_empleado" name="empleado_autocomp" class="scFormObjectOdd sc-ui-autocomp-empleado css_empleado_obj<?php echo $this->classes_100perc_fields['input'] ?>" size="30" value="<?php echo $sAutocompValue; ?>" alt="{datatype: 'integer', maxLength: 11, thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['empleado']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['empleado']['symbol_fmt']; ?>, allowNegative: false, onlyNegative: false, negativePos: <?php echo (4 == $this->field_config['empleado']['format_neg'] ? "'suffix'" : "'prefix'") ?>, enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}"  /></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_empleado_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_empleado_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php $sStyleHidden_cuenta_dumb = ('' == $sStyleHidden_cuenta) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_cuenta_dumb" style="<?php echo $sStyleHidden_cuenta_dumb; ?>"></TD>
<?php $sStyleHidden_empleado_dumb = ('' == $sStyleHidden_empleado) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_empleado_dumb" style="<?php echo $sStyleHidden_empleado_dumb; ?>"></TD>
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['concep_nomina']))
    {
        $this->nm_new_label['concep_nomina'] = "Concepto Nomina";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $concep_nomina = $this->concep_nomina;
   $sStyleHidden_concep_nomina = '';
   if (isset($this->nmgp_cmp_hidden['concep_nomina']) && $this->nmgp_cmp_hidden['concep_nomina'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['concep_nomina']);
       $sStyleHidden_concep_nomina = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_concep_nomina = 'display: none;';
   $sStyleReadInp_concep_nomina = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['concep_nomina']) && $this->nmgp_cmp_readonly['concep_nomina'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['concep_nomina']);
       $sStyleReadLab_concep_nomina = '';
       $sStyleReadInp_concep_nomina = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['concep_nomina']) && $this->nmgp_cmp_hidden['concep_nomina'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="concep_nomina" value="<?php echo $this->form_encode_input($concep_nomina) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_concep_nomina_line" id="hidden_field_data_concep_nomina" style="<?php echo $sStyleHidden_concep_nomina; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_concep_nomina_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_concep_nomina_label" style=""><span id="id_label_concep_nomina"><?php echo $this->nm_new_label['concep_nomina']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["concep_nomina"]) &&  $this->nmgp_cmp_readonly["concep_nomina"] == "on") { 

 ?>
<input type="hidden" name="concep_nomina" value="<?php echo $this->form_encode_input($concep_nomina) . "\">" . $concep_nomina . ""; ?>
<?php } else { ?>

<?php
$aRecData['concep_nomina'] = $this->concep_nomina;
$aLookup = array();
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_creditos_empleado']['Lookup_concep_nomina']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_creditos_empleado']['Lookup_concep_nomina'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_creditos_empleado']['Lookup_concep_nomina']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_creditos_empleado']['Lookup_concep_nomina'] = array(); 
    }

   $old_value_fecha = $this->fecha;
   $old_value_empleado = $this->empleado;
   $old_value_concep_nomina = $this->concep_nomina;
   $old_value_banco = $this->banco;
   $old_value_plazo = $this->plazo;
   $old_value_num_credito = $this->num_credito;
   $old_value_tasa_interes = $this->tasa_interes;
   $old_value_tasa_pactada = $this->tasa_pactada;
   $old_value_tir = $this->tir;
   $old_value_monto = $this->monto;
   $old_value_addi = $this->addi;
   $old_value_gastos = $this->gastos;
   $old_value_seguro = $this->seguro;
   $old_value_iva = $this->iva;
   $old_value_retefuente = $this->retefuente;
   $old_value_saldo = $this->saldo;
   $old_value_gmf = $this->gmf;
   $old_value_interes = $this->interes;
   $old_value_ahorro = $this->ahorro;
   $old_value_fecha_add = $this->fecha_add;
   $old_value_adicion = $this->adicion;
   $old_value_id = $this->id;
   $this->nm_tira_formatacao();
   $this->nm_converte_datas(false);

   $this->nm_clear_val("concep_nomina");

   $unformatted_value_fecha = $this->fecha;
   $unformatted_value_empleado = $this->empleado;
   $unformatted_value_concep_nomina = $this->concep_nomina;
   $unformatted_value_banco = $this->banco;
   $unformatted_value_plazo = $this->plazo;
   $unformatted_value_num_credito = $this->num_credito;
   $unformatted_value_tasa_interes = $this->tasa_interes;
   $unformatted_value_tasa_pactada = $this->tasa_pactada;
   $unformatted_value_tir = $this->tir;
   $unformatted_value_monto = $this->monto;
   $unformatted_value_addi = $this->addi;
   $unformatted_value_gastos = $this->gastos;
   $unformatted_value_seguro = $this->seguro;
   $unformatted_value_iva = $this->iva;
   $unformatted_value_retefuente = $this->retefuente;
   $unformatted_value_saldo = $this->saldo;
   $unformatted_value_gmf = $this->gmf;
   $unformatted_value_interes = $this->interes;
   $unformatted_value_ahorro = $this->ahorro;
   $unformatted_value_fecha_add = $this->fecha_add;
   $unformatted_value_adicion = $this->adicion;
   $unformatted_value_id = $this->id;

   $nm_comando = "SELECT idnovedades, nombre FROM rh_novedades WHERE idnovedades = " . substr($this->Db->qstr($this->concep_nomina), 1, -1) . " ORDER BY nombre";

   $this->fecha = $old_value_fecha;
   $this->empleado = $old_value_empleado;
   $this->concep_nomina = $old_value_concep_nomina;
   $this->banco = $old_value_banco;
   $this->plazo = $old_value_plazo;
   $this->num_credito = $old_value_num_credito;
   $this->tasa_interes = $old_value_tasa_interes;
   $this->tasa_pactada = $old_value_tasa_pactada;
   $this->tir = $old_value_tir;
   $this->monto = $old_value_monto;
   $this->addi = $old_value_addi;
   $this->gastos = $old_value_gastos;
   $this->seguro = $old_value_seguro;
   $this->iva = $old_value_iva;
   $this->retefuente = $old_value_retefuente;
   $this->saldo = $old_value_saldo;
   $this->gmf = $old_value_gmf;
   $this->interes = $old_value_interes;
   $this->ahorro = $old_value_ahorro;
   $this->fecha_add = $old_value_fecha_add;
   $this->adicion = $old_value_adicion;
   $this->id = $old_value_id;

   if ('' != $this->concep_nomina)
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
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_creditos_empleado']['Lookup_concep_nomina'][] = $rs->fields[0];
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
$sAutocompValue = (isset($aLookup[0][$unformatted_value_concep_nomina])) ? $aLookup[0][$unformatted_value_concep_nomina] : $this->concep_nomina;
$concep_nomina_look = (isset($aLookup[0][$unformatted_value_concep_nomina])) ? $aLookup[0][$unformatted_value_concep_nomina] : $this->concep_nomina;
?>
<span id="id_read_on_concep_nomina" class="sc-ui-readonly-concep_nomina css_concep_nomina_line" style="<?php echo $sStyleReadLab_concep_nomina; ?>"><?php echo $this->form_format_readonly("concep_nomina", str_replace("<", "&lt;", $concep_nomina_look)); ?></span><span id="id_read_off_concep_nomina" class="css_read_off_concep_nomina<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_concep_nomina; ?>">
 <input class="sc-js-input scFormObjectOdd css_concep_nomina_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="display: none;" id="id_sc_field_concep_nomina" type=text name="concep_nomina" value="<?php echo $this->form_encode_input($concep_nomina) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=11"; } ?> style="display: none" alt="{datatype: 'integer', maxLength: 11, thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['concep_nomina']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['concep_nomina']['symbol_fmt']; ?>, allowNegative: false, onlyNegative: false, negativePos: <?php echo (4 == $this->field_config['concep_nomina']['format_neg'] ? "'suffix'" : "'prefix'") ?>, alignment: 'left', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" >
<?php
$aRecData['concep_nomina'] = $this->concep_nomina;
$aLookup = array();
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_creditos_empleado']['Lookup_concep_nomina']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_creditos_empleado']['Lookup_concep_nomina'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_creditos_empleado']['Lookup_concep_nomina']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_creditos_empleado']['Lookup_concep_nomina'] = array(); 
    }

   $old_value_fecha = $this->fecha;
   $old_value_empleado = $this->empleado;
   $old_value_concep_nomina = $this->concep_nomina;
   $old_value_banco = $this->banco;
   $old_value_plazo = $this->plazo;
   $old_value_num_credito = $this->num_credito;
   $old_value_tasa_interes = $this->tasa_interes;
   $old_value_tasa_pactada = $this->tasa_pactada;
   $old_value_tir = $this->tir;
   $old_value_monto = $this->monto;
   $old_value_addi = $this->addi;
   $old_value_gastos = $this->gastos;
   $old_value_seguro = $this->seguro;
   $old_value_iva = $this->iva;
   $old_value_retefuente = $this->retefuente;
   $old_value_saldo = $this->saldo;
   $old_value_gmf = $this->gmf;
   $old_value_interes = $this->interes;
   $old_value_ahorro = $this->ahorro;
   $old_value_fecha_add = $this->fecha_add;
   $old_value_adicion = $this->adicion;
   $old_value_id = $this->id;
   $this->nm_tira_formatacao();
   $this->nm_converte_datas(false);

   $this->nm_clear_val("concep_nomina");

   $unformatted_value_fecha = $this->fecha;
   $unformatted_value_empleado = $this->empleado;
   $unformatted_value_concep_nomina = $this->concep_nomina;
   $unformatted_value_banco = $this->banco;
   $unformatted_value_plazo = $this->plazo;
   $unformatted_value_num_credito = $this->num_credito;
   $unformatted_value_tasa_interes = $this->tasa_interes;
   $unformatted_value_tasa_pactada = $this->tasa_pactada;
   $unformatted_value_tir = $this->tir;
   $unformatted_value_monto = $this->monto;
   $unformatted_value_addi = $this->addi;
   $unformatted_value_gastos = $this->gastos;
   $unformatted_value_seguro = $this->seguro;
   $unformatted_value_iva = $this->iva;
   $unformatted_value_retefuente = $this->retefuente;
   $unformatted_value_saldo = $this->saldo;
   $unformatted_value_gmf = $this->gmf;
   $unformatted_value_interes = $this->interes;
   $unformatted_value_ahorro = $this->ahorro;
   $unformatted_value_fecha_add = $this->fecha_add;
   $unformatted_value_adicion = $this->adicion;
   $unformatted_value_id = $this->id;

   $nm_comando = "SELECT idnovedades, nombre FROM rh_novedades WHERE idnovedades = " . substr($this->Db->qstr($this->concep_nomina), 1, -1) . " ORDER BY nombre";

   $this->fecha = $old_value_fecha;
   $this->empleado = $old_value_empleado;
   $this->concep_nomina = $old_value_concep_nomina;
   $this->banco = $old_value_banco;
   $this->plazo = $old_value_plazo;
   $this->num_credito = $old_value_num_credito;
   $this->tasa_interes = $old_value_tasa_interes;
   $this->tasa_pactada = $old_value_tasa_pactada;
   $this->tir = $old_value_tir;
   $this->monto = $old_value_monto;
   $this->addi = $old_value_addi;
   $this->gastos = $old_value_gastos;
   $this->seguro = $old_value_seguro;
   $this->iva = $old_value_iva;
   $this->retefuente = $old_value_retefuente;
   $this->saldo = $old_value_saldo;
   $this->gmf = $old_value_gmf;
   $this->interes = $old_value_interes;
   $this->ahorro = $old_value_ahorro;
   $this->fecha_add = $old_value_fecha_add;
   $this->adicion = $old_value_adicion;
   $this->id = $old_value_id;

   if ('' != $this->concep_nomina)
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
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_creditos_empleado']['Lookup_concep_nomina'][] = $rs->fields[0];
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
$sAutocompValue = (isset($aLookup[0][$unformatted_value_concep_nomina])) ? $aLookup[0][$unformatted_value_concep_nomina] : '';
$concep_nomina_look = (isset($aLookup[0][$unformatted_value_concep_nomina])) ? $aLookup[0][$unformatted_value_concep_nomina] : '';
?>
<select id="id_ac_concep_nomina" class="scFormObjectOdd sc-ui-autocomp-concep_nomina css_concep_nomina_obj"><?php if ('' != $unformatted_value_concep_nomina) { ?><option value="<?php echo $unformatted_value_concep_nomina ?>" selected><?php echo $sAutocompValue ?></option><?php } ?></select></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_concep_nomina_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_concep_nomina_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>

   <?php
    if (!isset($this->nm_new_label['banco']))
    {
        $this->nm_new_label['banco'] = "Tercero";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $banco = $this->banco;
   if (!isset($this->nmgp_cmp_hidden['banco']))
   {
       $this->nmgp_cmp_hidden['banco'] = 'off';
   }
   $sStyleHidden_banco = '';
   if (isset($this->nmgp_cmp_hidden['banco']) && $this->nmgp_cmp_hidden['banco'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['banco']);
       $sStyleHidden_banco = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_banco = 'display: none;';
   $sStyleReadInp_banco = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['banco']) && $this->nmgp_cmp_readonly['banco'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['banco']);
       $sStyleReadLab_banco = '';
       $sStyleReadInp_banco = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['banco']) && $this->nmgp_cmp_hidden['banco'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="banco" value="<?php echo $this->form_encode_input($banco) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_banco_line" id="hidden_field_data_banco" style="<?php echo $sStyleHidden_banco; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_banco_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_banco_label" style=""><span id="id_label_banco"><?php echo $this->nm_new_label['banco']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["banco"]) &&  $this->nmgp_cmp_readonly["banco"] == "on") { 

 ?>
<input type="hidden" name="banco" value="<?php echo $this->form_encode_input($banco) . "\">" . $banco . ""; ?>
<?php } else { ?>
<span id="id_read_on_banco" class="sc-ui-readonly-banco css_banco_line" style="<?php echo $sStyleReadLab_banco; ?>"><?php echo $this->form_format_readonly("banco", $this->form_encode_input($this->banco)); ?></span><span id="id_read_off_banco" class="css_read_off_banco<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_banco; ?>">
 <input class="sc-js-input scFormObjectOdd css_banco_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_banco" type=text name="banco" value="<?php echo $this->form_encode_input($banco) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=11"; } ?> alt="{datatype: 'integer', maxLength: 11, thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['banco']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['banco']['symbol_fmt']; ?>, allowNegative: false, onlyNegative: false, negativePos: <?php echo (4 == $this->field_config['banco']['format_neg'] ? "'suffix'" : "'prefix'") ?>, alignment: 'left', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_banco_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_banco_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 






<?php $sStyleHidden_concep_nomina_dumb = ('' == $sStyleHidden_concep_nomina) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_concep_nomina_dumb" style="<?php echo $sStyleHidden_concep_nomina_dumb; ?>"></TD>
<?php $sStyleHidden_banco_dumb = ('' == $sStyleHidden_banco) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_banco_dumb" style="<?php echo $sStyleHidden_banco_dumb; ?>"></TD>
   </tr>
<?php $sc_hidden_no = 1; ?>
</TABLE></div><!-- bloco_f -->
   </td>
   <td width="50%" height="">
   <a name="bloco_1"></a>
<div id="div_hidden_bloco_1"><!-- bloco_c -->
<TABLE align="center" id="hidden_bloco_1" class="scFormTable<?php echo $this->classes_100perc_fields['table'] ?>" width="100%" style="height: 100%; border-style: inset; border-collapse: inherit;">   <tr>


    <TD colspan="3" height="20" class="scFormBlock">
     <TABLE style="padding: 0px; spacing: 0px; border-width: 0px;" width="100%" height="100%">
      <TR>
       <TD align="" valign="" class="scFormBlockFont"><?php if ('' != $this->Ini->Block_img_exp && '' != $this->Ini->Block_img_col && !$this->Ini->Export_img_zip) { echo "<table style=\"border-collapse: collapse; height: 100%; width: 100%\"><tr><td style=\"vertical-align: middle; border-width: 0px; padding: 0px 2px 0px 0px\"><img id=\"SC_blk_pdf1\" src=\"" . $this->Ini->path_icones . "/" . $this->Ini->Block_img_col . "\" style=\"border: 0px; float: left\" class=\"sc-ui-block-control\"></td><td style=\"border-width: 0px; padding: 0px; width: 100%;\" class=\"scFormBlockAlign\">"; } ?>Infomacion Credito<?php if ('' != $this->Ini->Block_img_exp && '' != $this->Ini->Block_img_col && !$this->Ini->Export_img_zip) { echo "</td></tr></table>"; } ?></TD>
       
      </TR>
     </TABLE>
    </TD>




   </tr>
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
   if (!isset($this->nm_new_label['mod_credito']))
   {
       $this->nm_new_label['mod_credito'] = "Mod. Credito";
   }
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $mod_credito = $this->mod_credito;
   $sStyleHidden_mod_credito = '';
   if (isset($this->nmgp_cmp_hidden['mod_credito']) && $this->nmgp_cmp_hidden['mod_credito'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['mod_credito']);
       $sStyleHidden_mod_credito = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_mod_credito = 'display: none;';
   $sStyleReadInp_mod_credito = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['mod_credito']) && $this->nmgp_cmp_readonly['mod_credito'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['mod_credito']);
       $sStyleReadLab_mod_credito = '';
       $sStyleReadInp_mod_credito = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['mod_credito']) && $this->nmgp_cmp_hidden['mod_credito'] == 'off') { $sc_hidden_yes++; ?>
<input type=hidden name="mod_credito" value="<?php echo $this->form_encode_input($this->mod_credito) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_mod_credito_line" id="hidden_field_data_mod_credito" style="<?php echo $sStyleHidden_mod_credito; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_mod_credito_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_mod_credito_label" style=""><span id="id_label_mod_credito"><?php echo $this->nm_new_label['mod_credito']; ?></span><?php if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_creditos_empleado']['php_cmp_required']['mod_credito']) || $_SESSION['sc_session'][$this->Ini->sc_page]['form_creditos_empleado']['php_cmp_required']['mod_credito'] == "on") { ?> <span class="scFormRequiredOdd">*</span> <?php }?></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["mod_credito"]) &&  $this->nmgp_cmp_readonly["mod_credito"] == "on") { 

$mod_credito_look = "";
 if ($this->mod_credito == "1") { $mod_credito_look .= "Implicito" ;} 
 if ($this->mod_credito == "2") { $mod_credito_look .= "Explicito" ;} 
 if (empty($mod_credito_look)) { $mod_credito_look = $this->mod_credito; }
?>
<input type="hidden" name="mod_credito" value="<?php echo $this->form_encode_input($mod_credito) . "\">" . $mod_credito_look . ""; ?>
<?php } else { ?>
<?php

$mod_credito_look = "";
 if ($this->mod_credito == "1") { $mod_credito_look .= "Implicito" ;} 
 if ($this->mod_credito == "2") { $mod_credito_look .= "Explicito" ;} 
 if (empty($mod_credito_look)) { $mod_credito_look = $this->mod_credito; }
?>
<span id="id_read_on_mod_credito" class="css_mod_credito_line"  style="<?php echo $sStyleReadLab_mod_credito; ?>"><?php echo $this->form_format_readonly("mod_credito", $this->form_encode_input($mod_credito_look)); ?></span><span id="id_read_off_mod_credito" class="css_read_off_mod_credito<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap; <?php echo $sStyleReadInp_mod_credito; ?>">
 <span id="idAjaxSelect_mod_credito" class="<?php echo $this->classes_100perc_fields['span_select'] ?>"><select class="sc-js-input scFormObjectOdd css_mod_credito_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_mod_credito" name="mod_credito" size="1" alt="{type: 'select', enterTab: false}">
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_creditos_empleado']['Lookup_mod_credito'][] = '0'; ?>
 <option value="0"></option>
 <option  value="1" <?php  if ($this->mod_credito == "1") { echo " selected" ;} ?>>Implicito</option>
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_creditos_empleado']['Lookup_mod_credito'][] = '1'; ?>
 <option  value="2" <?php  if ($this->mod_credito == "2") { echo " selected" ;} ?>>Explicito</option>
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_creditos_empleado']['Lookup_mod_credito'][] = '2'; ?>
 </select></span>
</span><?php  }?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_mod_credito_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_mod_credito_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>

   <?php
   if (!isset($this->nm_new_label['modalidad']))
   {
       $this->nm_new_label['modalidad'] = "Mod. Interes";
   }
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $modalidad = $this->modalidad;
   $sStyleHidden_modalidad = '';
   if (isset($this->nmgp_cmp_hidden['modalidad']) && $this->nmgp_cmp_hidden['modalidad'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['modalidad']);
       $sStyleHidden_modalidad = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_modalidad = 'display: none;';
   $sStyleReadInp_modalidad = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['modalidad']) && $this->nmgp_cmp_readonly['modalidad'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['modalidad']);
       $sStyleReadLab_modalidad = '';
       $sStyleReadInp_modalidad = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['modalidad']) && $this->nmgp_cmp_hidden['modalidad'] == 'off') { $sc_hidden_yes++; ?>
<input type=hidden name="modalidad" value="<?php echo $this->form_encode_input($this->modalidad) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_modalidad_line" id="hidden_field_data_modalidad" style="<?php echo $sStyleHidden_modalidad; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_modalidad_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_modalidad_label" style=""><span id="id_label_modalidad"><?php echo $this->nm_new_label['modalidad']; ?></span><?php if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_creditos_empleado']['php_cmp_required']['modalidad']) || $_SESSION['sc_session'][$this->Ini->sc_page]['form_creditos_empleado']['php_cmp_required']['modalidad'] == "on") { ?> <span class="scFormRequiredOdd">*</span> <?php }?></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["modalidad"]) &&  $this->nmgp_cmp_readonly["modalidad"] == "on") { 

$modalidad_look = "";
 if ($this->modalidad == "1") { $modalidad_look .= "MENSUAL" ;} 
 if ($this->modalidad == "2") { $modalidad_look .= "TRIMESTRAL" ;} 
 if ($this->modalidad == "3") { $modalidad_look .= "SEMESTRAL" ;} 
 if ($this->modalidad == "4") { $modalidad_look .= "ANUAL" ;} 
 if (empty($modalidad_look)) { $modalidad_look = $this->modalidad; }
?>
<input type="hidden" name="modalidad" value="<?php echo $this->form_encode_input($modalidad) . "\">" . $modalidad_look . ""; ?>
<?php } else { ?>
<?php

$modalidad_look = "";
 if ($this->modalidad == "1") { $modalidad_look .= "MENSUAL" ;} 
 if ($this->modalidad == "2") { $modalidad_look .= "TRIMESTRAL" ;} 
 if ($this->modalidad == "3") { $modalidad_look .= "SEMESTRAL" ;} 
 if ($this->modalidad == "4") { $modalidad_look .= "ANUAL" ;} 
 if (empty($modalidad_look)) { $modalidad_look = $this->modalidad; }
?>
<span id="id_read_on_modalidad" class="css_modalidad_line"  style="<?php echo $sStyleReadLab_modalidad; ?>"><?php echo $this->form_format_readonly("modalidad", $this->form_encode_input($modalidad_look)); ?></span><span id="id_read_off_modalidad" class="css_read_off_modalidad<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap; <?php echo $sStyleReadInp_modalidad; ?>">
 <span id="idAjaxSelect_modalidad" class="<?php echo $this->classes_100perc_fields['span_select'] ?>"><select class="sc-js-input scFormObjectOdd css_modalidad_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_modalidad" name="modalidad" size="1" alt="{type: 'select', enterTab: false}">
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_creditos_empleado']['Lookup_modalidad'][] = '0'; ?>
 <option value="0"></option>
 <option  value="1" <?php  if ($this->modalidad == "1") { echo " selected" ;} ?>>MENSUAL</option>
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_creditos_empleado']['Lookup_modalidad'][] = '1'; ?>
 <option  value="2" <?php  if ($this->modalidad == "2") { echo " selected" ;} ?>>TRIMESTRAL</option>
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_creditos_empleado']['Lookup_modalidad'][] = '2'; ?>
 <option  value="3" <?php  if ($this->modalidad == "3") { echo " selected" ;} ?>>SEMESTRAL</option>
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_creditos_empleado']['Lookup_modalidad'][] = '3'; ?>
 <option  value="4" <?php  if ($this->modalidad == "4") { echo " selected" ;} ?>>ANUAL</option>
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_creditos_empleado']['Lookup_modalidad'][] = '4'; ?>
 </select></span>
</span><?php  }?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_modalidad_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_modalidad_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>

   <?php
    if (!isset($this->nm_new_label['plazo']))
    {
        $this->nm_new_label['plazo'] = "Plazo (Meses)";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $plazo = $this->plazo;
   $sStyleHidden_plazo = '';
   if (isset($this->nmgp_cmp_hidden['plazo']) && $this->nmgp_cmp_hidden['plazo'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['plazo']);
       $sStyleHidden_plazo = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_plazo = 'display: none;';
   $sStyleReadInp_plazo = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['plazo']) && $this->nmgp_cmp_readonly['plazo'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['plazo']);
       $sStyleReadLab_plazo = '';
       $sStyleReadInp_plazo = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['plazo']) && $this->nmgp_cmp_hidden['plazo'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="plazo" value="<?php echo $this->form_encode_input($plazo) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_plazo_line" id="hidden_field_data_plazo" style="<?php echo $sStyleHidden_plazo; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_plazo_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_plazo_label" style=""><span id="id_label_plazo"><?php echo $this->nm_new_label['plazo']; ?></span><?php if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_creditos_empleado']['php_cmp_required']['plazo']) || $_SESSION['sc_session'][$this->Ini->sc_page]['form_creditos_empleado']['php_cmp_required']['plazo'] == "on") { ?> <span class="scFormRequiredOdd">*</span> <?php }?></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["plazo"]) &&  $this->nmgp_cmp_readonly["plazo"] == "on") { 

 ?>
<input type="hidden" name="plazo" value="<?php echo $this->form_encode_input($plazo) . "\">" . $plazo . ""; ?>
<?php } else { ?>
<span id="id_read_on_plazo" class="sc-ui-readonly-plazo css_plazo_line" style="<?php echo $sStyleReadLab_plazo; ?>"><?php echo $this->form_format_readonly("plazo", $this->form_encode_input($this->plazo)); ?></span><span id="id_read_off_plazo" class="css_read_off_plazo<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_plazo; ?>">
 <input class="sc-js-input scFormObjectOdd css_plazo_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_plazo" type=text name="plazo" value="<?php echo $this->form_encode_input($plazo) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=5"; } ?> alt="{datatype: 'integer', maxLength: 5, thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['plazo']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['plazo']['symbol_fmt']; ?>, allowNegative: false, onlyNegative: false, negativePos: <?php echo (4 == $this->field_config['plazo']['format_neg'] ? "'suffix'" : "'prefix'") ?>, alignment: 'left', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_plazo_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_plazo_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php $sStyleHidden_mod_credito_dumb = ('' == $sStyleHidden_mod_credito) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_mod_credito_dumb" style="<?php echo $sStyleHidden_mod_credito_dumb; ?>"></TD>
<?php $sStyleHidden_modalidad_dumb = ('' == $sStyleHidden_modalidad) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_modalidad_dumb" style="<?php echo $sStyleHidden_modalidad_dumb; ?>"></TD>
<?php $sStyleHidden_plazo_dumb = ('' == $sStyleHidden_plazo) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_plazo_dumb" style="<?php echo $sStyleHidden_plazo_dumb; ?>"></TD>
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
   if (!isset($this->nm_new_label['tipo_cuota']))
   {
       $this->nm_new_label['tipo_cuota'] = "Tipo Cuota";
   }
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $tipo_cuota = $this->tipo_cuota;
   $sStyleHidden_tipo_cuota = '';
   if (isset($this->nmgp_cmp_hidden['tipo_cuota']) && $this->nmgp_cmp_hidden['tipo_cuota'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['tipo_cuota']);
       $sStyleHidden_tipo_cuota = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_tipo_cuota = 'display: none;';
   $sStyleReadInp_tipo_cuota = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['tipo_cuota']) && $this->nmgp_cmp_readonly['tipo_cuota'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['tipo_cuota']);
       $sStyleReadLab_tipo_cuota = '';
       $sStyleReadInp_tipo_cuota = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['tipo_cuota']) && $this->nmgp_cmp_hidden['tipo_cuota'] == 'off') { $sc_hidden_yes++; ?>
<input type=hidden name="tipo_cuota" value="<?php echo $this->form_encode_input($this->tipo_cuota) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_tipo_cuota_line" id="hidden_field_data_tipo_cuota" style="<?php echo $sStyleHidden_tipo_cuota; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_tipo_cuota_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_tipo_cuota_label" style=""><span id="id_label_tipo_cuota"><?php echo $this->nm_new_label['tipo_cuota']; ?></span><?php if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_creditos_empleado']['php_cmp_required']['tipo_cuota']) || $_SESSION['sc_session'][$this->Ini->sc_page]['form_creditos_empleado']['php_cmp_required']['tipo_cuota'] == "on") { ?> <span class="scFormRequiredOdd">*</span> <?php }?></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["tipo_cuota"]) &&  $this->nmgp_cmp_readonly["tipo_cuota"] == "on") { 

$tipo_cuota_look = "";
 if ($this->tipo_cuota == "1") { $tipo_cuota_look .= "Fija" ;} 
 if ($this->tipo_cuota == "2") { $tipo_cuota_look .= "Variable " ;} 
 if (empty($tipo_cuota_look)) { $tipo_cuota_look = $this->tipo_cuota; }
?>
<input type="hidden" name="tipo_cuota" value="<?php echo $this->form_encode_input($tipo_cuota) . "\">" . $tipo_cuota_look . ""; ?>
<?php } else { ?>
<?php

$tipo_cuota_look = "";
 if ($this->tipo_cuota == "1") { $tipo_cuota_look .= "Fija" ;} 
 if ($this->tipo_cuota == "2") { $tipo_cuota_look .= "Variable " ;} 
 if (empty($tipo_cuota_look)) { $tipo_cuota_look = $this->tipo_cuota; }
?>
<span id="id_read_on_tipo_cuota" class="css_tipo_cuota_line"  style="<?php echo $sStyleReadLab_tipo_cuota; ?>"><?php echo $this->form_format_readonly("tipo_cuota", $this->form_encode_input($tipo_cuota_look)); ?></span><span id="id_read_off_tipo_cuota" class="css_read_off_tipo_cuota<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap; <?php echo $sStyleReadInp_tipo_cuota; ?>">
 <span id="idAjaxSelect_tipo_cuota" class="<?php echo $this->classes_100perc_fields['span_select'] ?>"><select class="sc-js-input scFormObjectOdd css_tipo_cuota_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_tipo_cuota" name="tipo_cuota" size="1" alt="{type: 'select', enterTab: false}">
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_creditos_empleado']['Lookup_tipo_cuota'][] = ''; ?>
 <option value=""></option>
 <option  value="1" <?php  if ($this->tipo_cuota == "1") { echo " selected" ;} ?>>Fija</option>
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_creditos_empleado']['Lookup_tipo_cuota'][] = '1'; ?>
 <option  value="2" <?php  if ($this->tipo_cuota == "2") { echo " selected" ;} ?>>Variable </option>
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_creditos_empleado']['Lookup_tipo_cuota'][] = '2'; ?>
 </select></span>
</span><?php  }?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_tipo_cuota_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_tipo_cuota_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>

   <?php
    if (!isset($this->nm_new_label['num_credito']))
    {
        $this->nm_new_label['num_credito'] = "Nª Credito";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $num_credito = $this->num_credito;
   $sStyleHidden_num_credito = '';
   if (isset($this->nmgp_cmp_hidden['num_credito']) && $this->nmgp_cmp_hidden['num_credito'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['num_credito']);
       $sStyleHidden_num_credito = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_num_credito = 'display: none;';
   $sStyleReadInp_num_credito = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['num_credito']) && $this->nmgp_cmp_readonly['num_credito'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['num_credito']);
       $sStyleReadLab_num_credito = '';
       $sStyleReadInp_num_credito = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['num_credito']) && $this->nmgp_cmp_hidden['num_credito'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="num_credito" value="<?php echo $this->form_encode_input($num_credito) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_num_credito_line" id="hidden_field_data_num_credito" style="<?php echo $sStyleHidden_num_credito; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_num_credito_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_num_credito_label" style=""><span id="id_label_num_credito"><?php echo $this->nm_new_label['num_credito']; ?></span><?php if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_creditos_empleado']['php_cmp_required']['num_credito']) || $_SESSION['sc_session'][$this->Ini->sc_page]['form_creditos_empleado']['php_cmp_required']['num_credito'] == "on") { ?> <span class="scFormRequiredOdd">*</span> <?php }?></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["num_credito"]) &&  $this->nmgp_cmp_readonly["num_credito"] == "on") { 

 ?>
<input type="hidden" name="num_credito" value="<?php echo $this->form_encode_input($num_credito) . "\">" . $num_credito . ""; ?>
<?php } else { ?>
<span id="id_read_on_num_credito" class="sc-ui-readonly-num_credito css_num_credito_line" style="<?php echo $sStyleReadLab_num_credito; ?>"><?php echo $this->form_format_readonly("num_credito", $this->form_encode_input($this->num_credito)); ?></span><span id="id_read_off_num_credito" class="css_read_off_num_credito<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_num_credito; ?>">
 <input class="sc-js-input scFormObjectOdd css_num_credito_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_num_credito" type=text name="num_credito" value="<?php echo $this->form_encode_input($num_credito) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=11"; } ?> alt="{datatype: 'integer', maxLength: 11, thousandsSep: '', thousandsFormat: <?php echo $this->field_config['num_credito']['symbol_fmt']; ?>, allowNegative: false, onlyNegative: false, negativePos: <?php echo (4 == $this->field_config['num_credito']['format_neg'] ? "'suffix'" : "'prefix'") ?>, alignment: 'left', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_num_credito_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_num_credito_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>

   <?php
   if (!isset($this->nm_new_label['tipo_des']))
   {
       $this->nm_new_label['tipo_des'] = "Modalidad de pago";
   }
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $tipo_des = $this->tipo_des;
   $sStyleHidden_tipo_des = '';
   if (isset($this->nmgp_cmp_hidden['tipo_des']) && $this->nmgp_cmp_hidden['tipo_des'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['tipo_des']);
       $sStyleHidden_tipo_des = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_tipo_des = 'display: none;';
   $sStyleReadInp_tipo_des = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['tipo_des']) && $this->nmgp_cmp_readonly['tipo_des'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['tipo_des']);
       $sStyleReadLab_tipo_des = '';
       $sStyleReadInp_tipo_des = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['tipo_des']) && $this->nmgp_cmp_hidden['tipo_des'] == 'off') { $sc_hidden_yes++; ?>
<input type=hidden name="tipo_des" value="<?php echo $this->form_encode_input($this->tipo_des) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_tipo_des_line" id="hidden_field_data_tipo_des" style="<?php echo $sStyleHidden_tipo_des; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_tipo_des_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_tipo_des_label" style=""><span id="id_label_tipo_des"><?php echo $this->nm_new_label['tipo_des']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["tipo_des"]) &&  $this->nmgp_cmp_readonly["tipo_des"] == "on") { 

$tipo_des_look = "";
 if ($this->tipo_des == "1") { $tipo_des_look .= "Quincenal" ;} 
 if ($this->tipo_des == "2") { $tipo_des_look .= "Mensual" ;} 
 if (empty($tipo_des_look)) { $tipo_des_look = $this->tipo_des; }
?>
<input type="hidden" name="tipo_des" value="<?php echo $this->form_encode_input($tipo_des) . "\">" . $tipo_des_look . ""; ?>
<?php } else { ?>
<?php

$tipo_des_look = "";
 if ($this->tipo_des == "1") { $tipo_des_look .= "Quincenal" ;} 
 if ($this->tipo_des == "2") { $tipo_des_look .= "Mensual" ;} 
 if (empty($tipo_des_look)) { $tipo_des_look = $this->tipo_des; }
?>
<span id="id_read_on_tipo_des" class="css_tipo_des_line"  style="<?php echo $sStyleReadLab_tipo_des; ?>"><?php echo $this->form_format_readonly("tipo_des", $this->form_encode_input($tipo_des_look)); ?></span><span id="id_read_off_tipo_des" class="css_read_off_tipo_des<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap; <?php echo $sStyleReadInp_tipo_des; ?>">
 <span id="idAjaxSelect_tipo_des" class="<?php echo $this->classes_100perc_fields['span_select'] ?>"><select class="sc-js-input scFormObjectOdd css_tipo_des_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_tipo_des" name="tipo_des" size="1" alt="{type: 'select', enterTab: false}">
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_creditos_empleado']['Lookup_tipo_des'][] = '0'; ?>
 <option value="0">Seleccione</option>
 <option  value="1" <?php  if ($this->tipo_des == "1") { echo " selected" ;} ?>>Quincenal</option>
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_creditos_empleado']['Lookup_tipo_des'][] = '1'; ?>
 <option  value="2" <?php  if ($this->tipo_des == "2") { echo " selected" ;} ?>>Mensual</option>
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_creditos_empleado']['Lookup_tipo_des'][] = '2'; ?>
 </select></span>
</span><?php  }?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_tipo_des_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_tipo_des_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php $sStyleHidden_tipo_cuota_dumb = ('' == $sStyleHidden_tipo_cuota) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_tipo_cuota_dumb" style="<?php echo $sStyleHidden_tipo_cuota_dumb; ?>"></TD>
<?php $sStyleHidden_num_credito_dumb = ('' == $sStyleHidden_num_credito) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_num_credito_dumb" style="<?php echo $sStyleHidden_num_credito_dumb; ?>"></TD>
<?php $sStyleHidden_tipo_des_dumb = ('' == $sStyleHidden_tipo_des) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_tipo_des_dumb" style="<?php echo $sStyleHidden_tipo_des_dumb; ?>"></TD>
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['tasa_interes']))
    {
        $this->nm_new_label['tasa_interes'] = "Tasa Oportunidad (%)";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $tasa_interes = $this->tasa_interes;
   $sStyleHidden_tasa_interes = '';
   if (isset($this->nmgp_cmp_hidden['tasa_interes']) && $this->nmgp_cmp_hidden['tasa_interes'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['tasa_interes']);
       $sStyleHidden_tasa_interes = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_tasa_interes = 'display: none;';
   $sStyleReadInp_tasa_interes = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['tasa_interes']) && $this->nmgp_cmp_readonly['tasa_interes'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['tasa_interes']);
       $sStyleReadLab_tasa_interes = '';
       $sStyleReadInp_tasa_interes = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['tasa_interes']) && $this->nmgp_cmp_hidden['tasa_interes'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="tasa_interes" value="<?php echo $this->form_encode_input($tasa_interes) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_tasa_interes_line" id="hidden_field_data_tasa_interes" style="<?php echo $sStyleHidden_tasa_interes; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_tasa_interes_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_tasa_interes_label" style=""><span id="id_label_tasa_interes"><?php echo $this->nm_new_label['tasa_interes']; ?></span><?php if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_creditos_empleado']['php_cmp_required']['tasa_interes']) || $_SESSION['sc_session'][$this->Ini->sc_page]['form_creditos_empleado']['php_cmp_required']['tasa_interes'] == "on") { ?> <span class="scFormRequiredOdd">*</span> <?php }?></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["tasa_interes"]) &&  $this->nmgp_cmp_readonly["tasa_interes"] == "on") { 

 ?>
<input type="hidden" name="tasa_interes" value="<?php echo $this->form_encode_input($tasa_interes) . "\">" . $tasa_interes . ""; ?>
<?php } else { ?>
<span id="id_read_on_tasa_interes" class="sc-ui-readonly-tasa_interes css_tasa_interes_line" style="<?php echo $sStyleReadLab_tasa_interes; ?>"><?php echo $this->form_format_readonly("tasa_interes", $this->form_encode_input($this->tasa_interes)); ?></span><span id="id_read_off_tasa_interes" class="css_read_off_tasa_interes<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_tasa_interes; ?>">
 <input class="sc-js-input scFormObjectOdd css_tasa_interes_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_tasa_interes" type=text name="tasa_interes" value="<?php echo $this->form_encode_input($tasa_interes) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=11"; } ?> alt="{datatype: 'decimal', maxLength: 12, precision: 5, decimalSep: '<?php echo str_replace("'", "\'", $this->field_config['tasa_interes']['symbol_dec']); ?>', thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['tasa_interes']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['tasa_interes']['symbol_fmt']; ?>, manualDecimals: false, allowNegative: false, onlyNegative: false, negativePos: <?php echo (4 == $this->field_config['tasa_interes']['format_neg'] ? "'suffix'" : "'prefix'") ?>, alignment: 'left', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_tasa_interes_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_tasa_interes_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>

   <?php
    if (!isset($this->nm_new_label['tasa_pactada']))
    {
        $this->nm_new_label['tasa_pactada'] = "Tasa Pactada (%)";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $tasa_pactada = $this->tasa_pactada;
   $sStyleHidden_tasa_pactada = '';
   if (isset($this->nmgp_cmp_hidden['tasa_pactada']) && $this->nmgp_cmp_hidden['tasa_pactada'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['tasa_pactada']);
       $sStyleHidden_tasa_pactada = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_tasa_pactada = 'display: none;';
   $sStyleReadInp_tasa_pactada = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['tasa_pactada']) && $this->nmgp_cmp_readonly['tasa_pactada'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['tasa_pactada']);
       $sStyleReadLab_tasa_pactada = '';
       $sStyleReadInp_tasa_pactada = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['tasa_pactada']) && $this->nmgp_cmp_hidden['tasa_pactada'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="tasa_pactada" value="<?php echo $this->form_encode_input($tasa_pactada) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_tasa_pactada_line" id="hidden_field_data_tasa_pactada" style="<?php echo $sStyleHidden_tasa_pactada; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_tasa_pactada_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_tasa_pactada_label" style=""><span id="id_label_tasa_pactada"><?php echo $this->nm_new_label['tasa_pactada']; ?></span><?php if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_creditos_empleado']['php_cmp_required']['tasa_pactada']) || $_SESSION['sc_session'][$this->Ini->sc_page]['form_creditos_empleado']['php_cmp_required']['tasa_pactada'] == "on") { ?> <span class="scFormRequiredOdd">*</span> <?php }?></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["tasa_pactada"]) &&  $this->nmgp_cmp_readonly["tasa_pactada"] == "on") { 

 ?>
<input type="hidden" name="tasa_pactada" value="<?php echo $this->form_encode_input($tasa_pactada) . "\">" . $tasa_pactada . ""; ?>
<?php } else { ?>
<span id="id_read_on_tasa_pactada" class="sc-ui-readonly-tasa_pactada css_tasa_pactada_line" style="<?php echo $sStyleReadLab_tasa_pactada; ?>"><?php echo $this->form_format_readonly("tasa_pactada", $this->form_encode_input($this->tasa_pactada)); ?></span><span id="id_read_off_tasa_pactada" class="css_read_off_tasa_pactada<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_tasa_pactada; ?>">
 <input class="sc-js-input scFormObjectOdd css_tasa_pactada_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_tasa_pactada" type=text name="tasa_pactada" value="<?php echo $this->form_encode_input($tasa_pactada) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=11"; } ?> alt="{datatype: 'decimal', maxLength: 11, precision: 3, decimalSep: '<?php echo str_replace("'", "\'", $this->field_config['tasa_pactada']['symbol_dec']); ?>', thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['tasa_pactada']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['tasa_pactada']['symbol_fmt']; ?>, manualDecimals: true, allowNegative: false, onlyNegative: false, negativePos: <?php echo (4 == $this->field_config['tasa_pactada']['format_neg'] ? "'suffix'" : "'prefix'") ?>, alignment: 'left', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_tasa_pactada_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_tasa_pactada_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>

   <?php
    if (!isset($this->nm_new_label['tir']))
    {
        $this->nm_new_label['tir'] = "TIR (%)";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $tir = $this->tir;
   $sStyleHidden_tir = '';
   if (isset($this->nmgp_cmp_hidden['tir']) && $this->nmgp_cmp_hidden['tir'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['tir']);
       $sStyleHidden_tir = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_tir = 'display: none;';
   $sStyleReadInp_tir = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['tir']) && $this->nmgp_cmp_readonly['tir'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['tir']);
       $sStyleReadLab_tir = '';
       $sStyleReadInp_tir = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['tir']) && $this->nmgp_cmp_hidden['tir'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="tir" value="<?php echo $this->form_encode_input($tir) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_tir_line" id="hidden_field_data_tir" style="<?php echo $sStyleHidden_tir; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_tir_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_tir_label" style=""><span id="id_label_tir"><?php echo $this->nm_new_label['tir']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["tir"]) &&  $this->nmgp_cmp_readonly["tir"] == "on") { 

 ?>
<input type="hidden" name="tir" value="<?php echo $this->form_encode_input($tir) . "\">" . $tir . ""; ?>
<?php } else { ?>
<span id="id_read_on_tir" class="sc-ui-readonly-tir css_tir_line" style="<?php echo $sStyleReadLab_tir; ?>"><?php echo $this->form_format_readonly("tir", $this->form_encode_input($this->tir)); ?></span><span id="id_read_off_tir" class="css_read_off_tir<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_tir; ?>">
 <input class="sc-js-input scFormObjectOdd css_tir_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_tir" type=text name="tir" value="<?php echo $this->form_encode_input($tir) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=11"; } ?> alt="{datatype: 'decimal', maxLength: 11, precision: 2, decimalSep: '<?php echo str_replace("'", "\'", $this->field_config['tir']['symbol_dec']); ?>', thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['tir']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['tir']['symbol_fmt']; ?>, manualDecimals: true, allowNegative: false, onlyNegative: false, negativePos: <?php echo (4 == $this->field_config['tir']['format_neg'] ? "'suffix'" : "'prefix'") ?>, alignment: 'left', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_tir_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_tir_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php $sStyleHidden_tasa_interes_dumb = ('' == $sStyleHidden_tasa_interes) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_tasa_interes_dumb" style="<?php echo $sStyleHidden_tasa_interes_dumb; ?>"></TD>
<?php $sStyleHidden_tasa_pactada_dumb = ('' == $sStyleHidden_tasa_pactada) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_tasa_pactada_dumb" style="<?php echo $sStyleHidden_tasa_pactada_dumb; ?>"></TD>
<?php $sStyleHidden_tir_dumb = ('' == $sStyleHidden_tir) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_tir_dumb" style="<?php echo $sStyleHidden_tir_dumb; ?>"></TD>
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['proyec']))
    {
        $this->nm_new_label['proyec'] = "¿Aplicar proyección?";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $proyec = $this->proyec;
   $sStyleHidden_proyec = '';
   if (isset($this->nmgp_cmp_hidden['proyec']) && $this->nmgp_cmp_hidden['proyec'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['proyec']);
       $sStyleHidden_proyec = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_proyec = 'display: none;';
   $sStyleReadInp_proyec = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['proyec']) && $this->nmgp_cmp_readonly['proyec'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['proyec']);
       $sStyleReadLab_proyec = '';
       $sStyleReadInp_proyec = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['proyec']) && $this->nmgp_cmp_hidden['proyec'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="proyec" value="<?php echo $this->form_encode_input($proyec) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_proyec_line" id="hidden_field_data_proyec" style="<?php echo $sStyleHidden_proyec; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_proyec_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_proyec_label" style=""><span id="id_label_proyec"><?php echo $this->nm_new_label['proyec']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["proyec"]) &&  $this->nmgp_cmp_readonly["proyec"] == "on") { 

 if ("1" == $this->proyec) { $proyec_look = "SI";} 
 if ("0" == $this->proyec) { $proyec_look = "NO";} 
?>
<input type="hidden" name="proyec" value="<?php echo $this->form_encode_input($proyec) . "\">" . $proyec_look . ""; ?>
<?php } else { ?>

<?php

 if ("1" == $this->proyec) { $proyec_look = "SI";} 
 if ("0" == $this->proyec) { $proyec_look = "NO";} 
?>
<span id="id_read_on_proyec"  class="css_proyec_line" style="<?php echo $sStyleReadLab_proyec; ?>"><?php echo $this->form_format_readonly("proyec", $this->form_encode_input($proyec_look)); ?></span><span id="id_read_off_proyec" class="css_read_off_proyec css_proyec_line" style="<?php echo $sStyleReadInp_proyec; ?>"><div id="idAjaxRadio_proyec" style="display: inline-block"  class="css_proyec_line">
<TABLE cellspacing=0 cellpadding=0 border=0><TR>
  <TD class="scFormDataFontOdd css_proyec_line"> <div class="sc radio">
<?php $tempOptionId = "id-opt-proyec" . $sc_seq_vert . "-1"; ?>
    <input id="<?php echo $tempOptionId ?>"  class="sc-ui-radio-proyec sc-ui-radio-proyec" type=radio name="proyec" value="1"
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_creditos_empleado']['Lookup_proyec'][] = '1'; ?>
<?php  if ("1" == $this->proyec)  { echo " checked" ;} ?><?php  if (empty($this->proyec)) { echo " checked" ;} ?>  onClick="" ><span></span>
<label for="<?php echo $tempOptionId ?>">SI</label> </div>
</TD>
  <TD class="scFormDataFontOdd css_proyec_line"> <div class="sc radio">
<?php $tempOptionId = "id-opt-proyec" . $sc_seq_vert . "-2"; ?>
    <input id="<?php echo $tempOptionId ?>"  class="sc-ui-radio-proyec sc-ui-radio-proyec" type=radio name="proyec" value="0"
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_creditos_empleado']['Lookup_proyec'][] = '0'; ?>
<?php  if ("0" == $this->proyec)  { echo " checked" ;} ?>  onClick="" ><span></span>
<label for="<?php echo $tempOptionId ?>">NO</label> </div>
</TD>
</TR></TABLE>
</div>
</span><?php  }?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_proyec_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_proyec_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>

   <?php
    if (!isset($this->nm_new_label['vista1']))
    {
        $this->nm_new_label['vista1'] = "Proyeccion";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $vista1 = $this->vista1;
   $sStyleHidden_vista1 = '';
   if (isset($this->nmgp_cmp_hidden['vista1']) && $this->nmgp_cmp_hidden['vista1'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['vista1']);
       $sStyleHidden_vista1 = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_vista1 = 'display: none;';
   $sStyleReadInp_vista1 = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['vista1']) && $this->nmgp_cmp_readonly['vista1'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['vista1']);
       $sStyleReadLab_vista1 = '';
       $sStyleReadInp_vista1 = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['vista1']) && $this->nmgp_cmp_hidden['vista1'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="vista1" value="<?php echo $this->form_encode_input($vista1) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_vista1_line" id="hidden_field_data_vista1" style="<?php echo $sStyleHidden_vista1; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_vista1_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_vista1_label" style=""><span id="id_label_vista1"><?php echo $this->nm_new_label['vista1']; ?></span></span><br><?php
          if (!is_file($this->Ini->root  . $this->Ini->path_imag_cab . "/scriptcase__NM__ico__NM__document_32.png"))
          { 
              $vista1 = "&nbsp;" ;  
          } 
          else 
          { 
              if ($this->Ini->Export_img_zip) {
                  $this->Ini->Img_export_zip[] = $this->Ini->root . $this->Ini->path_imag_cab . "/scriptcase__NM__ico__NM__document_32.png";
                  $vista1 = "<img border=\"0\" src=\"scriptcase__NM__ico__NM__document_32.png\"/>" ; 
              }
              else {
                  $vista1 = "<img border=\"0\" src=\"" . $this->Ini->path_imag_cab . "/scriptcase__NM__ico__NM__document_32.png\"/>" ; 
              }
          } 
?>
<span id="id_imghtml_vista1"><a href="javascript:nm_gp_submit('<?php echo $this->Ini->link_grid_creditos_banco_detalle_cons . "', '$this->nm_location', 'idma*scin" . $this->nmgp_dados_form['id'] . "*scoutNMSC_inicial*scininicio*scoutNMSC_paginacao*scinFULL*scoutNMSC_cab*scinN*scoutNMSC_nav*scinN*scout', 'inicio', '_blank', '0', '0', 'grid_creditos_banco_detalle')\"><font color=\"" . $this->Ini->cor_link_dados . "\">" . $vista1 ; ?></font></a></span>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["vista1"]) &&  $this->nmgp_cmp_readonly["vista1"] == "on") { 

 ?>
<input type="hidden" name="vista1" value="<?php echo $this->form_encode_input($vista1) . "\">" . $vista1 . ""; ?>
<?php } else { ?>
<span id="id_read_on_vista1" class="sc-ui-readonly-vista1 css_vista1_line" style="<?php echo $sStyleReadLab_vista1; ?>"><?php echo $this->form_format_readonly("vista1", $this->form_encode_input($this->vista1)); ?></span><span id="id_read_off_vista1" class="css_read_off_vista1<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_vista1; ?>"></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_vista1_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_vista1_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>

   <?php
    if (!isset($this->nm_new_label['vista2']))
    {
        $this->nm_new_label['vista2'] = "Proyeccion";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $vista2 = $this->vista2;
   $sStyleHidden_vista2 = '';
   if (isset($this->nmgp_cmp_hidden['vista2']) && $this->nmgp_cmp_hidden['vista2'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['vista2']);
       $sStyleHidden_vista2 = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_vista2 = 'display: none;';
   $sStyleReadInp_vista2 = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['vista2']) && $this->nmgp_cmp_readonly['vista2'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['vista2']);
       $sStyleReadLab_vista2 = '';
       $sStyleReadInp_vista2 = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['vista2']) && $this->nmgp_cmp_hidden['vista2'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="vista2" value="<?php echo $this->form_encode_input($vista2) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_vista2_line" id="hidden_field_data_vista2" style="<?php echo $sStyleHidden_vista2; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_vista2_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_vista2_label" style=""><span id="id_label_vista2"><?php echo $this->nm_new_label['vista2']; ?></span></span><br><?php
          if (!is_file($this->Ini->root  . $this->Ini->path_imag_cab . "/scriptcase__NM__ico__NM__document_32.png"))
          { 
              $vista2 = "&nbsp;" ;  
          } 
          else 
          { 
              if ($this->Ini->Export_img_zip) {
                  $this->Ini->Img_export_zip[] = $this->Ini->root . $this->Ini->path_imag_cab . "/scriptcase__NM__ico__NM__document_32.png";
                  $vista2 = "<img border=\"0\" src=\"scriptcase__NM__ico__NM__document_32.png\"/>" ; 
              }
              else {
                  $vista2 = "<img border=\"0\" src=\"" . $this->Ini->path_imag_cab . "/scriptcase__NM__ico__NM__document_32.png\"/>" ; 
              }
          } 
?>
<span id="id_imghtml_vista2"><a href="javascript:nm_gp_submit('<?php echo $this->Ini->link_grid_creditos_banco_detalle2_cons . "', '$this->nm_location', 'idma*scin" . $this->nmgp_dados_form['id'] . "*scoutNMSC_inicial*scininicio*scoutNMSC_paginacao*scinFULL*scoutNMSC_cab*scinN*scoutNMSC_nav*scinN*scout', 'inicio', '_blank', '0', '0', 'grid_creditos_banco_detalle2')\"><font color=\"" . $this->Ini->cor_link_dados . "\">" . $vista2 ; ?></font></a></span>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["vista2"]) &&  $this->nmgp_cmp_readonly["vista2"] == "on") { 

 ?>
<input type="hidden" name="vista2" value="<?php echo $this->form_encode_input($vista2) . "\">" . $vista2 . ""; ?>
<?php } else { ?>
<span id="id_read_on_vista2" class="sc-ui-readonly-vista2 css_vista2_line" style="<?php echo $sStyleReadLab_vista2; ?>"><?php echo $this->form_format_readonly("vista2", $this->form_encode_input($this->vista2)); ?></span><span id="id_read_off_vista2" class="css_read_off_vista2<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_vista2; ?>"></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_vista2_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_vista2_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php $sStyleHidden_proyec_dumb = ('' == $sStyleHidden_proyec) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_proyec_dumb" style="<?php echo $sStyleHidden_proyec_dumb; ?>"></TD>
<?php $sStyleHidden_vista1_dumb = ('' == $sStyleHidden_vista1) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_vista1_dumb" style="<?php echo $sStyleHidden_vista1_dumb; ?>"></TD>
<?php $sStyleHidden_vista2_dumb = ('' == $sStyleHidden_vista2) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_vista2_dumb" style="<?php echo $sStyleHidden_vista2_dumb; ?>"></TD>
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
   if (!isset($this->nm_new_label['tipo_interes']))
   {
       $this->nm_new_label['tipo_interes'] = "Tipo Interes";
   }
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $tipo_interes = $this->tipo_interes;
   if (!isset($this->nmgp_cmp_hidden['tipo_interes']))
   {
       $this->nmgp_cmp_hidden['tipo_interes'] = 'off';
   }
   $sStyleHidden_tipo_interes = '';
   if (isset($this->nmgp_cmp_hidden['tipo_interes']) && $this->nmgp_cmp_hidden['tipo_interes'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['tipo_interes']);
       $sStyleHidden_tipo_interes = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_tipo_interes = 'display: none;';
   $sStyleReadInp_tipo_interes = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['tipo_interes']) && $this->nmgp_cmp_readonly['tipo_interes'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['tipo_interes']);
       $sStyleReadLab_tipo_interes = '';
       $sStyleReadInp_tipo_interes = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['tipo_interes']) && $this->nmgp_cmp_hidden['tipo_interes'] == 'off') { $sc_hidden_yes++; ?>
<input type=hidden name="tipo_interes" value="<?php echo $this->form_encode_input($this->tipo_interes) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_tipo_interes_line" id="hidden_field_data_tipo_interes" style="<?php echo $sStyleHidden_tipo_interes; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_tipo_interes_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_tipo_interes_label" style=""><span id="id_label_tipo_interes"><?php echo $this->nm_new_label['tipo_interes']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["tipo_interes"]) &&  $this->nmgp_cmp_readonly["tipo_interes"] == "on") { 
 
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_creditos_empleado']['Lookup_tipo_interes']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_creditos_empleado']['Lookup_tipo_interes'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_creditos_empleado']['Lookup_tipo_interes']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_creditos_empleado']['Lookup_tipo_interes'] = array(); 
}
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_creditos_empleado']['Lookup_tipo_interes']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_creditos_empleado']['Lookup_tipo_interes'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_creditos_empleado']['Lookup_tipo_interes']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_creditos_empleado']['Lookup_tipo_interes'] = array(); 
    }

   $old_value_fecha = $this->fecha;
   $old_value_empleado = $this->empleado;
   $old_value_concep_nomina = $this->concep_nomina;
   $old_value_banco = $this->banco;
   $old_value_plazo = $this->plazo;
   $old_value_num_credito = $this->num_credito;
   $old_value_tasa_interes = $this->tasa_interes;
   $old_value_tasa_pactada = $this->tasa_pactada;
   $old_value_tir = $this->tir;
   $old_value_monto = $this->monto;
   $old_value_addi = $this->addi;
   $old_value_gastos = $this->gastos;
   $old_value_seguro = $this->seguro;
   $old_value_iva = $this->iva;
   $old_value_retefuente = $this->retefuente;
   $old_value_saldo = $this->saldo;
   $old_value_gmf = $this->gmf;
   $old_value_interes = $this->interes;
   $old_value_ahorro = $this->ahorro;
   $old_value_fecha_add = $this->fecha_add;
   $old_value_adicion = $this->adicion;
   $old_value_id = $this->id;
   $this->nm_tira_formatacao();
   $this->nm_converte_datas(false);


   $unformatted_value_fecha = $this->fecha;
   $unformatted_value_empleado = $this->empleado;
   $unformatted_value_concep_nomina = $this->concep_nomina;
   $unformatted_value_banco = $this->banco;
   $unformatted_value_plazo = $this->plazo;
   $unformatted_value_num_credito = $this->num_credito;
   $unformatted_value_tasa_interes = $this->tasa_interes;
   $unformatted_value_tasa_pactada = $this->tasa_pactada;
   $unformatted_value_tir = $this->tir;
   $unformatted_value_monto = $this->monto;
   $unformatted_value_addi = $this->addi;
   $unformatted_value_gastos = $this->gastos;
   $unformatted_value_seguro = $this->seguro;
   $unformatted_value_iva = $this->iva;
   $unformatted_value_retefuente = $this->retefuente;
   $unformatted_value_saldo = $this->saldo;
   $unformatted_value_gmf = $this->gmf;
   $unformatted_value_interes = $this->interes;
   $unformatted_value_ahorro = $this->ahorro;
   $unformatted_value_fecha_add = $this->fecha_add;
   $unformatted_value_adicion = $this->adicion;
   $unformatted_value_id = $this->id;

   $nm_comando = "SELECT id, descripcion FROM tipo_interes ORDER BY descripcion";

   $this->fecha = $old_value_fecha;
   $this->empleado = $old_value_empleado;
   $this->concep_nomina = $old_value_concep_nomina;
   $this->banco = $old_value_banco;
   $this->plazo = $old_value_plazo;
   $this->num_credito = $old_value_num_credito;
   $this->tasa_interes = $old_value_tasa_interes;
   $this->tasa_pactada = $old_value_tasa_pactada;
   $this->tir = $old_value_tir;
   $this->monto = $old_value_monto;
   $this->addi = $old_value_addi;
   $this->gastos = $old_value_gastos;
   $this->seguro = $old_value_seguro;
   $this->iva = $old_value_iva;
   $this->retefuente = $old_value_retefuente;
   $this->saldo = $old_value_saldo;
   $this->gmf = $old_value_gmf;
   $this->interes = $old_value_interes;
   $this->ahorro = $old_value_ahorro;
   $this->fecha_add = $old_value_fecha_add;
   $this->adicion = $old_value_adicion;
   $this->id = $old_value_id;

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
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_creditos_empleado']['Lookup_tipo_interes'][] = $rs->fields[0];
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
   $tipo_interes_look = ""; 
   $todox = str_replace("?#?@?#?", "?#?@ ?#?", trim($nmgp_def_dados)) ; 
   $todo  = explode("?@?", $todox) ; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->tipo_interes_1))
          {
              foreach ($this->tipo_interes_1 as $tmp_tipo_interes)
              {
                  if (trim($tmp_tipo_interes) === trim($cadaselect[1])) { $tipo_interes_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->tipo_interes) === trim($cadaselect[1])) { $tipo_interes_look .= $cadaselect[0]; } 
          $x++; 
   }

?>
<input type="hidden" name="tipo_interes" value="<?php echo $this->form_encode_input($tipo_interes) . "\">" . $tipo_interes_look . ""; ?>
<?php } else { ?>
<?php
   $todo = $this->Form_lookup_tipo_interes();
   $x = 0 ; 
   $tipo_interes_look = ""; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->tipo_interes_1))
          {
              foreach ($this->tipo_interes_1 as $tmp_tipo_interes)
              {
                  if (trim($tmp_tipo_interes) === trim($cadaselect[1])) { $tipo_interes_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->tipo_interes) === trim($cadaselect[1])) { $tipo_interes_look .= $cadaselect[0]; } 
          $x++; 
   }
          if (empty($tipo_interes_look))
          {
              $tipo_interes_look = $this->tipo_interes;
          }
   $x = 0; 
   echo "<span id=\"id_read_on_tipo_interes\" class=\"css_tipo_interes_line\" style=\"" .  $sStyleReadLab_tipo_interes . "\">" . $this->form_format_readonly("tipo_interes", $this->form_encode_input($tipo_interes_look)) . "</span><span id=\"id_read_off_tipo_interes\" class=\"css_read_off_tipo_interes" . $this->classes_100perc_fields['span_input'] . "\" style=\"white-space: nowrap; " . $sStyleReadInp_tipo_interes . "\">";
   echo " <span id=\"idAjaxSelect_tipo_interes\" class=\"" . $this->classes_100perc_fields['span_select'] . "\"><select class=\"sc-js-input scFormObjectOdd css_tipo_interes_obj" . $this->classes_100perc_fields['input'] . "\" style=\"\" id=\"id_sc_field_tipo_interes\" name=\"tipo_interes\" size=\"1\" alt=\"{type: 'select', enterTab: false}\">" ; 
   echo "\r" ; 
   $_SESSION['sc_session'][$this->Ini->sc_page]['form_creditos_empleado']['Lookup_tipo_interes'][] = '0'; 
   echo "  <option value=\"0\">" . str_replace("<", "&lt;"," ") . "</option>" ; 
   while (!empty($todo[$x]) && !$nm_nao_carga) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          echo "  <option value=\"$cadaselect[1]\"" ; 
          if (trim($this->tipo_interes) === trim($cadaselect[1])) 
          {
              echo " selected" ; 
          }
          if (strtoupper($cadaselect[2]) == "S") 
          {
              if (empty($this->tipo_interes)) 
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
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_tipo_interes_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_tipo_interes_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>

    <TD class="scFormDataOdd" colspan="2" >&nbsp;</TD>




<?php if ($sc_hidden_yes > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } ?>
<?php $sStyleHidden_tipo_interes_dumb = ('' == $sStyleHidden_tipo_interes) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_tipo_interes_dumb" style="<?php echo $sStyleHidden_tipo_interes_dumb; ?>"></TD>
   </tr>
<?php $sc_hidden_no = 1; ?>
</TABLE></div><!-- bloco_f -->
   </td>
   </tr></table>
   <a name="bloco_2"></a>
   <table width="100%" height="100%" cellpadding="0" cellspacing=0><tr valign="top"><td width="100%" height="">
<div id="div_hidden_bloco_2"><!-- bloco_c -->
<TABLE align="center" id="hidden_bloco_2" class="scFormTable<?php echo $this->classes_100perc_fields['table'] ?>" width="100%" style="height: 100%; border-style: inset; border-collapse: inherit;">   <tr>


    <TD colspan="6" height="20" class="scFormBlock">
     <TABLE style="padding: 0px; spacing: 0px; border-width: 0px;" width="100%" height="100%">
      <TR>
       <TD align="" valign="" class="scFormBlockFont"><?php if ('' != $this->Ini->Block_img_exp && '' != $this->Ini->Block_img_col && !$this->Ini->Export_img_zip) { echo "<table style=\"border-collapse: collapse; height: 100%; width: 100%\"><tr><td style=\"vertical-align: middle; border-width: 0px; padding: 0px 2px 0px 0px\"><img id=\"SC_blk_pdf2\" src=\"" . $this->Ini->path_icones . "/" . $this->Ini->Block_img_col . "\" style=\"border: 0px; float: left\" class=\"sc-ui-block-control\"></td><td style=\"border-width: 0px; padding: 0px; width: 100%;\" class=\"scFormBlockAlign\">"; } ?>Valores<?php if ('' != $this->Ini->Block_img_exp && '' != $this->Ini->Block_img_col && !$this->Ini->Export_img_zip) { echo "</td></tr></table>"; } ?></TD>
       
      </TR>
     </TABLE>
    </TD>




   </tr>
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['monto']))
    {
        $this->nm_new_label['monto'] = "Monto";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $monto = $this->monto;
   $sStyleHidden_monto = '';
   if (isset($this->nmgp_cmp_hidden['monto']) && $this->nmgp_cmp_hidden['monto'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['monto']);
       $sStyleHidden_monto = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_monto = 'display: none;';
   $sStyleReadInp_monto = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['monto']) && $this->nmgp_cmp_readonly['monto'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['monto']);
       $sStyleReadLab_monto = '';
       $sStyleReadInp_monto = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['monto']) && $this->nmgp_cmp_hidden['monto'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="monto" value="<?php echo $this->form_encode_input($monto) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_monto_line" id="hidden_field_data_monto" style="<?php echo $sStyleHidden_monto; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_monto_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_monto_label" style=""><span id="id_label_monto"><?php echo $this->nm_new_label['monto']; ?></span><?php if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_creditos_empleado']['php_cmp_required']['monto']) || $_SESSION['sc_session'][$this->Ini->sc_page]['form_creditos_empleado']['php_cmp_required']['monto'] == "on") { ?> <span class="scFormRequiredOdd">*</span> <?php }?></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["monto"]) &&  $this->nmgp_cmp_readonly["monto"] == "on") { 

 ?>
<input type="hidden" name="monto" value="<?php echo $this->form_encode_input($monto) . "\">" . $monto . ""; ?>
<?php } else { ?>
<span id="id_read_on_monto" class="sc-ui-readonly-monto css_monto_line" style="<?php echo $sStyleReadLab_monto; ?>"><?php echo $this->form_format_readonly("monto", $this->form_encode_input($this->monto)); ?></span><span id="id_read_off_monto" class="css_read_off_monto<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_monto; ?>">
 <input class="sc-js-input scFormObjectOdd css_monto_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_monto" type=text name="monto" value="<?php echo $this->form_encode_input($monto) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=11"; } ?> alt="{datatype: 'currency', currencySymbol: '<?php echo $this->field_config['monto']['symbol_mon']; ?>', currencyPosition: '<?php echo ((1 == $this->field_config['monto']['format_pos'] || 3 == $this->field_config['monto']['format_pos']) ? 'left' : 'right'); ?>', maxLength: 11, precision: 2, decimalSep: '<?php echo str_replace("'", "\'", $this->field_config['monto']['symbol_dec']); ?>', thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['monto']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['monto']['symbol_fmt']; ?>, manualDecimals: true, allowNegative: false, onlyNegative: false, negativePos: <?php echo (4 == $this->field_config['monto']['format_neg'] ? "'suffix'" : "'prefix'") ?>, alignment: 'left', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_monto_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_monto_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>

   <?php
    if (!isset($this->nm_new_label['addi']))
    {
        $this->nm_new_label['addi'] = "Adiciones";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $addi = $this->addi;
   $sStyleHidden_addi = '';
   if (isset($this->nmgp_cmp_hidden['addi']) && $this->nmgp_cmp_hidden['addi'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['addi']);
       $sStyleHidden_addi = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_addi = 'display: none;';
   $sStyleReadInp_addi = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['addi']) && $this->nmgp_cmp_readonly['addi'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['addi']);
       $sStyleReadLab_addi = '';
       $sStyleReadInp_addi = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['addi']) && $this->nmgp_cmp_hidden['addi'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="addi" value="<?php echo $this->form_encode_input($addi) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_addi_line" id="hidden_field_data_addi" style="<?php echo $sStyleHidden_addi; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_addi_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_addi_label" style=""><span id="id_label_addi"><?php echo $this->nm_new_label['addi']; ?></span></span><br><input type="hidden" name="addi" value="<?php echo $this->form_encode_input($addi); ?>"><span id="id_ajax_label_addi"><?php echo nl2br($addi); ?></span>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_addi_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_addi_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>

   <?php
    if (!isset($this->nm_new_label['gastos']))
    {
        $this->nm_new_label['gastos'] = "Gastos";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $gastos = $this->gastos;
   $sStyleHidden_gastos = '';
   if (isset($this->nmgp_cmp_hidden['gastos']) && $this->nmgp_cmp_hidden['gastos'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['gastos']);
       $sStyleHidden_gastos = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_gastos = 'display: none;';
   $sStyleReadInp_gastos = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['gastos']) && $this->nmgp_cmp_readonly['gastos'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['gastos']);
       $sStyleReadLab_gastos = '';
       $sStyleReadInp_gastos = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['gastos']) && $this->nmgp_cmp_hidden['gastos'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="gastos" value="<?php echo $this->form_encode_input($gastos) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_gastos_line" id="hidden_field_data_gastos" style="<?php echo $sStyleHidden_gastos; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_gastos_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_gastos_label" style=""><span id="id_label_gastos"><?php echo $this->nm_new_label['gastos']; ?></span><?php if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_creditos_empleado']['php_cmp_required']['gastos']) || $_SESSION['sc_session'][$this->Ini->sc_page]['form_creditos_empleado']['php_cmp_required']['gastos'] == "on") { ?> <span class="scFormRequiredOdd">*</span> <?php }?></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["gastos"]) &&  $this->nmgp_cmp_readonly["gastos"] == "on") { 

 ?>
<input type="hidden" name="gastos" value="<?php echo $this->form_encode_input($gastos) . "\">" . $gastos . ""; ?>
<?php } else { ?>
<span id="id_read_on_gastos" class="sc-ui-readonly-gastos css_gastos_line" style="<?php echo $sStyleReadLab_gastos; ?>"><?php echo $this->form_format_readonly("gastos", $this->form_encode_input($this->gastos)); ?></span><span id="id_read_off_gastos" class="css_read_off_gastos<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_gastos; ?>">
 <input class="sc-js-input scFormObjectOdd css_gastos_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_gastos" type=text name="gastos" value="<?php echo $this->form_encode_input($gastos) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=11"; } ?> alt="{datatype: 'currency', currencySymbol: '<?php echo $this->field_config['gastos']['symbol_mon']; ?>', currencyPosition: '<?php echo ((1 == $this->field_config['gastos']['format_pos'] || 3 == $this->field_config['gastos']['format_pos']) ? 'left' : 'right'); ?>', maxLength: 11, precision: 0, decimalSep: '<?php echo str_replace("'", "\'", $this->field_config['gastos']['symbol_dec']); ?>', thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['gastos']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['gastos']['symbol_fmt']; ?>, manualDecimals: true, allowNegative: false, onlyNegative: false, negativePos: <?php echo (4 == $this->field_config['gastos']['format_neg'] ? "'suffix'" : "'prefix'") ?>, alignment: 'left', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_gastos_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_gastos_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>

   <?php
    if (!isset($this->nm_new_label['seguro']))
    {
        $this->nm_new_label['seguro'] = "Seguro";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $seguro = $this->seguro;
   $sStyleHidden_seguro = '';
   if (isset($this->nmgp_cmp_hidden['seguro']) && $this->nmgp_cmp_hidden['seguro'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['seguro']);
       $sStyleHidden_seguro = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_seguro = 'display: none;';
   $sStyleReadInp_seguro = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['seguro']) && $this->nmgp_cmp_readonly['seguro'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['seguro']);
       $sStyleReadLab_seguro = '';
       $sStyleReadInp_seguro = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['seguro']) && $this->nmgp_cmp_hidden['seguro'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="seguro" value="<?php echo $this->form_encode_input($seguro) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_seguro_line" id="hidden_field_data_seguro" style="<?php echo $sStyleHidden_seguro; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_seguro_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_seguro_label" style=""><span id="id_label_seguro"><?php echo $this->nm_new_label['seguro']; ?></span><?php if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_creditos_empleado']['php_cmp_required']['seguro']) || $_SESSION['sc_session'][$this->Ini->sc_page]['form_creditos_empleado']['php_cmp_required']['seguro'] == "on") { ?> <span class="scFormRequiredOdd">*</span> <?php }?></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["seguro"]) &&  $this->nmgp_cmp_readonly["seguro"] == "on") { 

 ?>
<input type="hidden" name="seguro" value="<?php echo $this->form_encode_input($seguro) . "\">" . $seguro . ""; ?>
<?php } else { ?>
<span id="id_read_on_seguro" class="sc-ui-readonly-seguro css_seguro_line" style="<?php echo $sStyleReadLab_seguro; ?>"><?php echo $this->form_format_readonly("seguro", $this->form_encode_input($this->seguro)); ?></span><span id="id_read_off_seguro" class="css_read_off_seguro<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_seguro; ?>">
 <input class="sc-js-input scFormObjectOdd css_seguro_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_seguro" type=text name="seguro" value="<?php echo $this->form_encode_input($seguro) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=11"; } ?> alt="{datatype: 'currency', currencySymbol: '<?php echo $this->field_config['seguro']['symbol_mon']; ?>', currencyPosition: '<?php echo ((1 == $this->field_config['seguro']['format_pos'] || 3 == $this->field_config['seguro']['format_pos']) ? 'left' : 'right'); ?>', maxLength: 11, precision: 0, decimalSep: '<?php echo str_replace("'", "\'", $this->field_config['seguro']['symbol_dec']); ?>', thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['seguro']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['seguro']['symbol_fmt']; ?>, manualDecimals: true, allowNegative: false, onlyNegative: false, negativePos: <?php echo (4 == $this->field_config['seguro']['format_neg'] ? "'suffix'" : "'prefix'") ?>, alignment: 'left', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_seguro_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_seguro_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>

   <?php
    if (!isset($this->nm_new_label['iva']))
    {
        $this->nm_new_label['iva'] = "Iva";
    }
?>
<?php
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
<?php if (isset($this->nmgp_cmp_hidden['iva']) && $this->nmgp_cmp_hidden['iva'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="iva" value="<?php echo $this->form_encode_input($iva) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_iva_line" id="hidden_field_data_iva" style="<?php echo $sStyleHidden_iva; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_iva_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_iva_label" style=""><span id="id_label_iva"><?php echo $this->nm_new_label['iva']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["iva"]) &&  $this->nmgp_cmp_readonly["iva"] == "on") { 

 ?>
<input type="hidden" name="iva" value="<?php echo $this->form_encode_input($iva) . "\">" . $iva . ""; ?>
<?php } else { ?>
<span id="id_read_on_iva" class="sc-ui-readonly-iva css_iva_line" style="<?php echo $sStyleReadLab_iva; ?>"><?php echo $this->form_format_readonly("iva", $this->form_encode_input($this->iva)); ?></span><span id="id_read_off_iva" class="css_read_off_iva<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_iva; ?>">
 <input class="sc-js-input scFormObjectOdd css_iva_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_iva" type=text name="iva" value="<?php echo $this->form_encode_input($iva) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=11"; } ?> alt="{datatype: 'currency', currencySymbol: '<?php echo $this->field_config['iva']['symbol_mon']; ?>', currencyPosition: '<?php echo ((1 == $this->field_config['iva']['format_pos'] || 3 == $this->field_config['iva']['format_pos']) ? 'left' : 'right'); ?>', maxLength: 11, precision: 2, decimalSep: '<?php echo str_replace("'", "\'", $this->field_config['iva']['symbol_dec']); ?>', thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['iva']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['iva']['symbol_fmt']; ?>, manualDecimals: true, allowNegative: false, onlyNegative: false, negativePos: <?php echo (4 == $this->field_config['iva']['format_neg'] ? "'suffix'" : "'prefix'") ?>, alignment: 'left', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_iva_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_iva_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>

   <?php
    if (!isset($this->nm_new_label['retefuente']))
    {
        $this->nm_new_label['retefuente'] = "Retefuente";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $retefuente = $this->retefuente;
   $sStyleHidden_retefuente = '';
   if (isset($this->nmgp_cmp_hidden['retefuente']) && $this->nmgp_cmp_hidden['retefuente'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['retefuente']);
       $sStyleHidden_retefuente = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_retefuente = 'display: none;';
   $sStyleReadInp_retefuente = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['retefuente']) && $this->nmgp_cmp_readonly['retefuente'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['retefuente']);
       $sStyleReadLab_retefuente = '';
       $sStyleReadInp_retefuente = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['retefuente']) && $this->nmgp_cmp_hidden['retefuente'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="retefuente" value="<?php echo $this->form_encode_input($retefuente) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_retefuente_line" id="hidden_field_data_retefuente" style="<?php echo $sStyleHidden_retefuente; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_retefuente_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_retefuente_label" style=""><span id="id_label_retefuente"><?php echo $this->nm_new_label['retefuente']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["retefuente"]) &&  $this->nmgp_cmp_readonly["retefuente"] == "on") { 

 ?>
<input type="hidden" name="retefuente" value="<?php echo $this->form_encode_input($retefuente) . "\">" . $retefuente . ""; ?>
<?php } else { ?>
<span id="id_read_on_retefuente" class="sc-ui-readonly-retefuente css_retefuente_line" style="<?php echo $sStyleReadLab_retefuente; ?>"><?php echo $this->form_format_readonly("retefuente", $this->form_encode_input($this->retefuente)); ?></span><span id="id_read_off_retefuente" class="css_read_off_retefuente<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_retefuente; ?>">
 <input class="sc-js-input scFormObjectOdd css_retefuente_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_retefuente" type=text name="retefuente" value="<?php echo $this->form_encode_input($retefuente) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=11"; } ?> alt="{datatype: 'currency', currencySymbol: '<?php echo $this->field_config['retefuente']['symbol_mon']; ?>', currencyPosition: '<?php echo ((1 == $this->field_config['retefuente']['format_pos'] || 3 == $this->field_config['retefuente']['format_pos']) ? 'left' : 'right'); ?>', maxLength: 11, precision: 2, decimalSep: '<?php echo str_replace("'", "\'", $this->field_config['retefuente']['symbol_dec']); ?>', thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['retefuente']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['retefuente']['symbol_fmt']; ?>, manualDecimals: true, allowNegative: false, onlyNegative: false, negativePos: <?php echo (4 == $this->field_config['retefuente']['format_neg'] ? "'suffix'" : "'prefix'") ?>, alignment: 'left', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_retefuente_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_retefuente_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php $sStyleHidden_monto_dumb = ('' == $sStyleHidden_monto) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_monto_dumb" style="<?php echo $sStyleHidden_monto_dumb; ?>"></TD>
<?php $sStyleHidden_addi_dumb = ('' == $sStyleHidden_addi) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_addi_dumb" style="<?php echo $sStyleHidden_addi_dumb; ?>"></TD>
<?php $sStyleHidden_gastos_dumb = ('' == $sStyleHidden_gastos) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_gastos_dumb" style="<?php echo $sStyleHidden_gastos_dumb; ?>"></TD>
<?php $sStyleHidden_seguro_dumb = ('' == $sStyleHidden_seguro) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_seguro_dumb" style="<?php echo $sStyleHidden_seguro_dumb; ?>"></TD>
<?php $sStyleHidden_iva_dumb = ('' == $sStyleHidden_iva) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_iva_dumb" style="<?php echo $sStyleHidden_iva_dumb; ?>"></TD>
<?php $sStyleHidden_retefuente_dumb = ('' == $sStyleHidden_retefuente) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_retefuente_dumb" style="<?php echo $sStyleHidden_retefuente_dumb; ?>"></TD>
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>
<?php
           if ('novo' != $this->nmgp_opcao && !isset($this->nmgp_cmp_readonly['id']))
           {
               $this->nmgp_cmp_readonly['id'] = 'on';
           }
?>


   <?php
    if (!isset($this->nm_new_label['saldo']))
    {
        $this->nm_new_label['saldo'] = "Saldo Actual";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $saldo = $this->saldo;
   $sStyleHidden_saldo = '';
   if (isset($this->nmgp_cmp_hidden['saldo']) && $this->nmgp_cmp_hidden['saldo'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['saldo']);
       $sStyleHidden_saldo = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_saldo = 'display: none;';
   $sStyleReadInp_saldo = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['saldo']) && $this->nmgp_cmp_readonly['saldo'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['saldo']);
       $sStyleReadLab_saldo = '';
       $sStyleReadInp_saldo = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['saldo']) && $this->nmgp_cmp_hidden['saldo'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="saldo" value="<?php echo $this->form_encode_input($saldo) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_saldo_line" id="hidden_field_data_saldo" style="<?php echo $sStyleHidden_saldo; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_saldo_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_saldo_label" style=""><span id="id_label_saldo"><?php echo $this->nm_new_label['saldo']; ?></span></span><br><input type="hidden" name="saldo" value="<?php echo $this->form_encode_input($saldo); ?>"><span id="id_ajax_label_saldo"><?php echo nl2br($saldo); ?></span>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_saldo_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_saldo_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>

   <?php
    if (!isset($this->nm_new_label['gmf']))
    {
        $this->nm_new_label['gmf'] = "Gmf";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $gmf = $this->gmf;
   $sStyleHidden_gmf = '';
   if (isset($this->nmgp_cmp_hidden['gmf']) && $this->nmgp_cmp_hidden['gmf'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['gmf']);
       $sStyleHidden_gmf = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_gmf = 'display: none;';
   $sStyleReadInp_gmf = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['gmf']) && $this->nmgp_cmp_readonly['gmf'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['gmf']);
       $sStyleReadLab_gmf = '';
       $sStyleReadInp_gmf = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['gmf']) && $this->nmgp_cmp_hidden['gmf'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="gmf" value="<?php echo $this->form_encode_input($gmf) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_gmf_line" id="hidden_field_data_gmf" style="<?php echo $sStyleHidden_gmf; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_gmf_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_gmf_label" style=""><span id="id_label_gmf"><?php echo $this->nm_new_label['gmf']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["gmf"]) &&  $this->nmgp_cmp_readonly["gmf"] == "on") { 

 ?>
<input type="hidden" name="gmf" value="<?php echo $this->form_encode_input($gmf) . "\">" . $gmf . ""; ?>
<?php } else { ?>
<span id="id_read_on_gmf" class="sc-ui-readonly-gmf css_gmf_line" style="<?php echo $sStyleReadLab_gmf; ?>"><?php echo $this->form_format_readonly("gmf", $this->form_encode_input($this->gmf)); ?></span><span id="id_read_off_gmf" class="css_read_off_gmf<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_gmf; ?>">
 <input class="sc-js-input scFormObjectOdd css_gmf_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_gmf" type=text name="gmf" value="<?php echo $this->form_encode_input($gmf) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=11"; } ?> alt="{datatype: 'currency', currencySymbol: '<?php echo $this->field_config['gmf']['symbol_mon']; ?>', currencyPosition: '<?php echo ((1 == $this->field_config['gmf']['format_pos'] || 3 == $this->field_config['gmf']['format_pos']) ? 'left' : 'right'); ?>', maxLength: 11, precision: 2, decimalSep: '<?php echo str_replace("'", "\'", $this->field_config['gmf']['symbol_dec']); ?>', thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['gmf']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['gmf']['symbol_fmt']; ?>, manualDecimals: true, allowNegative: false, onlyNegative: false, negativePos: <?php echo (4 == $this->field_config['gmf']['format_neg'] ? "'suffix'" : "'prefix'") ?>, alignment: 'left', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_gmf_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_gmf_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>

   <?php
    if (!isset($this->nm_new_label['interes']))
    {
        $this->nm_new_label['interes'] = "Saldo Interes";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $interes = $this->interes;
   $sStyleHidden_interes = '';
   if (isset($this->nmgp_cmp_hidden['interes']) && $this->nmgp_cmp_hidden['interes'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['interes']);
       $sStyleHidden_interes = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_interes = 'display: none;';
   $sStyleReadInp_interes = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['interes']) && $this->nmgp_cmp_readonly['interes'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['interes']);
       $sStyleReadLab_interes = '';
       $sStyleReadInp_interes = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['interes']) && $this->nmgp_cmp_hidden['interes'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="interes" value="<?php echo $this->form_encode_input($interes) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_interes_line" id="hidden_field_data_interes" style="<?php echo $sStyleHidden_interes; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_interes_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_interes_label" style=""><span id="id_label_interes"><?php echo $this->nm_new_label['interes']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["interes"]) &&  $this->nmgp_cmp_readonly["interes"] == "on") { 

 ?>
<input type="hidden" name="interes" value="<?php echo $this->form_encode_input($interes) . "\">" . $interes . ""; ?>
<?php } else { ?>
<span id="id_read_on_interes" class="sc-ui-readonly-interes css_interes_line" style="<?php echo $sStyleReadLab_interes; ?>"><?php echo $this->form_format_readonly("interes", $this->form_encode_input($this->interes)); ?></span><span id="id_read_off_interes" class="css_read_off_interes<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_interes; ?>">
 <input class="sc-js-input scFormObjectOdd css_interes_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_interes" type=text name="interes" value="<?php echo $this->form_encode_input($interes) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=11"; } ?> alt="{datatype: 'currency', currencySymbol: '<?php echo $this->field_config['interes']['symbol_mon']; ?>', currencyPosition: '<?php echo ((1 == $this->field_config['interes']['format_pos'] || 3 == $this->field_config['interes']['format_pos']) ? 'left' : 'right'); ?>', maxLength: 11, precision: 2, decimalSep: '<?php echo str_replace("'", "\'", $this->field_config['interes']['symbol_dec']); ?>', thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['interes']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['interes']['symbol_fmt']; ?>, manualDecimals: false, allowNegative: false, onlyNegative: false, negativePos: <?php echo (4 == $this->field_config['interes']['format_neg'] ? "'suffix'" : "'prefix'") ?>, alignment: 'left', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_interes_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_interes_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>

   <?php
    if (!isset($this->nm_new_label['ahorro']))
    {
        $this->nm_new_label['ahorro'] = "Ahorro";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $ahorro = $this->ahorro;
   $sStyleHidden_ahorro = '';
   if (isset($this->nmgp_cmp_hidden['ahorro']) && $this->nmgp_cmp_hidden['ahorro'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['ahorro']);
       $sStyleHidden_ahorro = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_ahorro = 'display: none;';
   $sStyleReadInp_ahorro = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['ahorro']) && $this->nmgp_cmp_readonly['ahorro'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['ahorro']);
       $sStyleReadLab_ahorro = '';
       $sStyleReadInp_ahorro = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['ahorro']) && $this->nmgp_cmp_hidden['ahorro'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="ahorro" value="<?php echo $this->form_encode_input($ahorro) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_ahorro_line" id="hidden_field_data_ahorro" style="<?php echo $sStyleHidden_ahorro; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_ahorro_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_ahorro_label" style=""><span id="id_label_ahorro"><?php echo $this->nm_new_label['ahorro']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["ahorro"]) &&  $this->nmgp_cmp_readonly["ahorro"] == "on") { 

 ?>
<input type="hidden" name="ahorro" value="<?php echo $this->form_encode_input($ahorro) . "\">" . $ahorro . ""; ?>
<?php } else { ?>
<span id="id_read_on_ahorro" class="sc-ui-readonly-ahorro css_ahorro_line" style="<?php echo $sStyleReadLab_ahorro; ?>"><?php echo $this->form_format_readonly("ahorro", $this->form_encode_input($this->ahorro)); ?></span><span id="id_read_off_ahorro" class="css_read_off_ahorro<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_ahorro; ?>">
 <input class="sc-js-input scFormObjectOdd css_ahorro_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_ahorro" type=text name="ahorro" value="<?php echo $this->form_encode_input($ahorro) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=11"; } ?> alt="{datatype: 'currency', currencySymbol: '<?php echo $this->field_config['ahorro']['symbol_mon']; ?>', currencyPosition: '<?php echo ((1 == $this->field_config['ahorro']['format_pos'] || 3 == $this->field_config['ahorro']['format_pos']) ? 'left' : 'right'); ?>', maxLength: 11, precision: 2, decimalSep: '<?php echo str_replace("'", "\'", $this->field_config['ahorro']['symbol_dec']); ?>', thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['ahorro']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['ahorro']['symbol_fmt']; ?>, manualDecimals: true, allowNegative: false, onlyNegative: false, negativePos: <?php echo (4 == $this->field_config['ahorro']['format_neg'] ? "'suffix'" : "'prefix'") ?>, alignment: 'left', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_ahorro_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_ahorro_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>

   <?php
    if (!isset($this->nm_new_label['fecha_add']))
    {
        $this->nm_new_label['fecha_add'] = "Fecha Adicion";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $fecha_add = $this->fecha_add;
   $sStyleHidden_fecha_add = '';
   if (isset($this->nmgp_cmp_hidden['fecha_add']) && $this->nmgp_cmp_hidden['fecha_add'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['fecha_add']);
       $sStyleHidden_fecha_add = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_fecha_add = 'display: none;';
   $sStyleReadInp_fecha_add = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['fecha_add']) && $this->nmgp_cmp_readonly['fecha_add'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['fecha_add']);
       $sStyleReadLab_fecha_add = '';
       $sStyleReadInp_fecha_add = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['fecha_add']) && $this->nmgp_cmp_hidden['fecha_add'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="fecha_add" value="<?php echo $this->form_encode_input($fecha_add) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_fecha_add_line" id="hidden_field_data_fecha_add" style="<?php echo $sStyleHidden_fecha_add; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_fecha_add_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_fecha_add_label" style=""><span id="id_label_fecha_add"><?php echo $this->nm_new_label['fecha_add']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["fecha_add"]) &&  $this->nmgp_cmp_readonly["fecha_add"] == "on") { 

 ?>
<input type="hidden" name="fecha_add" value="<?php echo $this->form_encode_input($fecha_add) . "\">" . $fecha_add . ""; ?>
<?php } else { ?>
<span id="id_read_on_fecha_add" class="sc-ui-readonly-fecha_add css_fecha_add_line" style="<?php echo $sStyleReadLab_fecha_add; ?>"><?php echo $this->form_format_readonly("fecha_add", $this->form_encode_input($fecha_add)); ?></span><span id="id_read_off_fecha_add" class="css_read_off_fecha_add<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_fecha_add; ?>"><?php
$tmp_form_data = $this->field_config['fecha_add']['date_format'];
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

 <input class="sc-js-input scFormObjectOdd css_fecha_add_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_fecha_add" type=text name="fecha_add" value="<?php echo $this->form_encode_input($fecha_add) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=10"; } ?> alt="{datatype: 'date', dateSep: '<?php echo $this->field_config['fecha_add']['date_sep']; ?>', dateFormat: '<?php echo $this->field_config['fecha_add']['date_format']; ?>', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span>
</span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_fecha_add_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_fecha_add_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>

   <?php
    if (!isset($this->nm_new_label['adicion']))
    {
        $this->nm_new_label['adicion'] = "Adicionar Monto";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $adicion = $this->adicion;
   $sStyleHidden_adicion = '';
   if (isset($this->nmgp_cmp_hidden['adicion']) && $this->nmgp_cmp_hidden['adicion'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['adicion']);
       $sStyleHidden_adicion = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_adicion = 'display: none;';
   $sStyleReadInp_adicion = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['adicion']) && $this->nmgp_cmp_readonly['adicion'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['adicion']);
       $sStyleReadLab_adicion = '';
       $sStyleReadInp_adicion = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['adicion']) && $this->nmgp_cmp_hidden['adicion'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="adicion" value="<?php echo $this->form_encode_input($adicion) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_adicion_line" id="hidden_field_data_adicion" style="<?php echo $sStyleHidden_adicion; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_adicion_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_adicion_label" style=""><span id="id_label_adicion"><?php echo $this->nm_new_label['adicion']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["adicion"]) &&  $this->nmgp_cmp_readonly["adicion"] == "on") { 

 ?>
<input type="hidden" name="adicion" value="<?php echo $this->form_encode_input($adicion) . "\">" . $adicion . ""; ?>
<?php } else { ?>
<span id="id_read_on_adicion" class="sc-ui-readonly-adicion css_adicion_line" style="<?php echo $sStyleReadLab_adicion; ?>"><?php echo $this->form_format_readonly("adicion", $this->form_encode_input($this->adicion)); ?></span><span id="id_read_off_adicion" class="css_read_off_adicion<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_adicion; ?>">
 <input class="sc-js-input scFormObjectOdd css_adicion_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_adicion" type=text name="adicion" value="<?php echo $this->form_encode_input($adicion) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=10"; } ?> alt="{datatype: 'decimal', maxLength: 20, precision: 2, decimalSep: '<?php echo str_replace("'", "\'", $this->field_config['adicion']['symbol_dec']); ?>', thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['adicion']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['adicion']['symbol_fmt']; ?>, manualDecimals: true, allowNegative: false, onlyNegative: false, negativePos: <?php echo (4 == $this->field_config['adicion']['format_neg'] ? "'suffix'" : "'prefix'") ?>, enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_adicion_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_adicion_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php $sStyleHidden_saldo_dumb = ('' == $sStyleHidden_saldo) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_saldo_dumb" style="<?php echo $sStyleHidden_saldo_dumb; ?>"></TD>
<?php $sStyleHidden_gmf_dumb = ('' == $sStyleHidden_gmf) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_gmf_dumb" style="<?php echo $sStyleHidden_gmf_dumb; ?>"></TD>
<?php $sStyleHidden_interes_dumb = ('' == $sStyleHidden_interes) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_interes_dumb" style="<?php echo $sStyleHidden_interes_dumb; ?>"></TD>
<?php $sStyleHidden_ahorro_dumb = ('' == $sStyleHidden_ahorro) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_ahorro_dumb" style="<?php echo $sStyleHidden_ahorro_dumb; ?>"></TD>
<?php $sStyleHidden_fecha_add_dumb = ('' == $sStyleHidden_fecha_add) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_fecha_add_dumb" style="<?php echo $sStyleHidden_fecha_add_dumb; ?>"></TD>
<?php $sStyleHidden_adicion_dumb = ('' == $sStyleHidden_adicion) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_adicion_dumb" style="<?php echo $sStyleHidden_adicion_dumb; ?>"></TD>
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['id']))
    {
        $this->nm_new_label['id'] = "#";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $id = $this->id;
   if (!isset($this->nmgp_cmp_hidden['id']))
   {
       $this->nmgp_cmp_hidden['id'] = 'off';
   }
   $sStyleHidden_id = '';
   if (isset($this->nmgp_cmp_hidden['id']) && $this->nmgp_cmp_hidden['id'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['id']);
       $sStyleHidden_id = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_id = 'display: none;';
   $sStyleReadInp_id = '';
   if (/*($this->nmgp_opcao != "novo" && $this->nmgp_opc_ant != "incluir") || */(isset($this->nmgp_cmp_readonly["id"]) &&  $this->nmgp_cmp_readonly["id"] == "on"))
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['id']);
       $sStyleReadLab_id = '';
       $sStyleReadInp_id = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['id']) && $this->nmgp_cmp_hidden['id'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="id" value="<?php echo $this->form_encode_input($id) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_id_line" id="hidden_field_data_id" style="<?php echo $sStyleHidden_id; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_id_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_id_label" style=""><span id="id_label_id"><?php echo $this->nm_new_label['id']; ?></span></span><br>
<?php if ((isset($this->Embutida_form) && $this->Embutida_form) || ($this->nmgp_opcao != "novo" && $this->nmgp_opc_ant != "incluir")) { 
 ?>
<span id="id_read_on_id" css_id_line" style="<?php echo $sStyleReadLab_id; ?>"><?php echo $this->form_format_readonly("id", $this->form_encode_input($this->id)); ?></span><span id="id_read_off_id" class="css_read_off_id" style="<?php echo $sStyleReadInp_id; ?>"><input type="hidden" name="id" value="<?php echo $this->form_encode_input($id) . "\">"?><span id="id_ajax_label_id"><?php echo nl2br($id); ?></span>
</span><?php } else { ?>
&nbsp;
<?php } ?>
</span></td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_id_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_id_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>

    <TD class="scFormDataOdd" colspan="5" >&nbsp;</TD>




<?php if ($sc_hidden_yes > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } ?>
<?php $sStyleHidden_id_dumb = ('' == $sStyleHidden_id) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_id_dumb" style="<?php echo $sStyleHidden_id_dumb; ?>"></TD>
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
       <TD align="" valign="" class="scFormBlockFont"><?php if ('' != $this->Ini->Block_img_exp && '' != $this->Ini->Block_img_col && !$this->Ini->Export_img_zip) { echo "<table style=\"border-collapse: collapse; height: 100%; width: 100%\"><tr><td style=\"vertical-align: middle; border-width: 0px; padding: 0px 2px 0px 0px\"><img id=\"SC_blk_pdf3\" src=\"" . $this->Ini->path_icones . "/" . $this->Ini->Block_img_col . "\" style=\"border: 0px; float: left\" class=\"sc-ui-block-control\"></td><td style=\"border-width: 0px; padding: 0px; width: 100%;\" class=\"scFormBlockAlign\">"; } ?>Plan de Pago<?php if ('' != $this->Ini->Block_img_exp && '' != $this->Ini->Block_img_col && !$this->Ini->Export_img_zip) { echo "</td></tr></table>"; } ?></TD>
       
      </TR>
     </TABLE>
    </TD>




   </tr>
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['det']))
    {
        $this->nm_new_label['det'] = "";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $det = $this->det;
   $sStyleHidden_det = '';
   if (isset($this->nmgp_cmp_hidden['det']) && $this->nmgp_cmp_hidden['det'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['det']);
       $sStyleHidden_det = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_det = 'display: none;';
   $sStyleReadInp_det = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['det']) && $this->nmgp_cmp_readonly['det'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['det']);
       $sStyleReadLab_det = '';
       $sStyleReadInp_det = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['det']) && $this->nmgp_cmp_hidden['det'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="det" value="<?php echo $this->form_encode_input($det) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_det_line" id="hidden_field_data_det" style="<?php echo $sStyleHidden_det; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td width="100%" class="scFormDataFontOdd css_det_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_det_label" style=""><span id="id_label_det"><?php echo $this->nm_new_label['det']; ?></span></span><br>
<?php
 if (isset($_SESSION['scriptcase']['dashboard_scinit'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_creditos_empleado']['dashboard_info']['dashboard_app'] ][ $this->Ini->sc_lig_target['C_@scinf_det'] ]) && '' != $_SESSION['scriptcase']['dashboard_scinit'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_creditos_empleado']['dashboard_info']['dashboard_app'] ][ $this->Ini->sc_lig_target['C_@scinf_det'] ]) {
     $_SESSION['sc_session'][$this->Ini->sc_page]['form_creditos_empleado']['form_creditos_banco_detalle_script_case_init'] = $_SESSION['scriptcase']['dashboard_scinit'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_creditos_empleado']['dashboard_info']['dashboard_app'] ][ $this->Ini->sc_lig_target['C_@scinf_det'] ];
 }
 else {
     $_SESSION['sc_session'][$this->Ini->sc_page]['form_creditos_empleado']['form_creditos_banco_detalle_script_case_init'] = $this->Ini->sc_page;
 }
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_creditos_empleado']['form_creditos_banco_detalle_script_case_init'] ]['form_creditos_banco_detalle']['embutida_proc']  = false;
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_creditos_empleado']['form_creditos_banco_detalle_script_case_init'] ]['form_creditos_banco_detalle']['embutida_form']  = true;
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_creditos_empleado']['form_creditos_banco_detalle_script_case_init'] ]['form_creditos_banco_detalle']['embutida_call']  = true;
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_creditos_empleado']['form_creditos_banco_detalle_script_case_init'] ]['form_creditos_banco_detalle']['embutida_multi'] = false;
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_creditos_empleado']['form_creditos_banco_detalle_script_case_init'] ]['form_creditos_banco_detalle']['embutida_liga_form_insert'] = 'off';
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_creditos_empleado']['form_creditos_banco_detalle_script_case_init'] ]['form_creditos_banco_detalle']['embutida_liga_form_update'] = 'on';
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_creditos_empleado']['form_creditos_banco_detalle_script_case_init'] ]['form_creditos_banco_detalle']['embutida_liga_form_delete'] = 'off';
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_creditos_empleado']['form_creditos_banco_detalle_script_case_init'] ]['form_creditos_banco_detalle']['embutida_liga_form_btn_nav'] = 'off';
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_creditos_empleado']['form_creditos_banco_detalle_script_case_init'] ]['form_creditos_banco_detalle']['embutida_liga_grid_edit'] = 'on';
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_creditos_empleado']['form_creditos_banco_detalle_script_case_init'] ]['form_creditos_banco_detalle']['embutida_liga_grid_edit_link'] = 'on';
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_creditos_empleado']['form_creditos_banco_detalle_script_case_init'] ]['form_creditos_banco_detalle']['embutida_liga_qtd_reg'] = '10';
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_creditos_empleado']['form_creditos_banco_detalle_script_case_init'] ]['form_creditos_banco_detalle']['embutida_liga_tp_pag'] = 'total';
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_creditos_empleado']['form_creditos_banco_detalle_script_case_init'] ]['form_creditos_banco_detalle']['embutida_parms'] = "estt*scin" . $this->nmgp_dados_form['estado'] . "*scoutNM_btn_insert*scinN*scoutNM_btn_update*scinS*scoutNM_btn_delete*scinN*scoutNM_btn_navega*scinN*scout";
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_creditos_empleado']['form_creditos_banco_detalle_script_case_init'] ]['form_creditos_banco_detalle']['foreign_key']['id_cre'] = $this->nmgp_dados_form['id'];
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_creditos_empleado']['form_creditos_banco_detalle_script_case_init'] ]['form_creditos_banco_detalle']['where_filter'] = "id_cre = " . $this->nmgp_dados_form['id'] . "";
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_creditos_empleado']['form_creditos_banco_detalle_script_case_init'] ]['form_creditos_banco_detalle']['where_detal']  = "id_cre = " . $this->nmgp_dados_form['id'] . "";
 if ($_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_creditos_empleado']['form_creditos_banco_detalle_script_case_init'] ]['form_creditos_empleado']['total'] < 0)
 {
     $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_creditos_empleado']['form_creditos_banco_detalle_script_case_init'] ]['form_creditos_banco_detalle']['where_filter'] = "1 <> 1";
 }
 $sDetailSrc = ('novo' == $this->nmgp_opcao) ? 'form_creditos_empleado_empty.htm' : $this->Ini->link_form_creditos_banco_detalle_edit . '?script_case_init=' . $this->form_encode_input($this->Ini->sc_page) . '&script_case_detail=Y';
if (isset($this->Ini->sc_lig_target['C_@scinf_det']) && 'nmsc_iframe_liga_form_creditos_banco_detalle' != $this->Ini->sc_lig_target['C_@scinf_det'])
{
    if ('novo' != $this->nmgp_opcao)
    {
        $sDetailSrc .= '&under_dashboard=1&dashboard_app=' . $_SESSION['sc_session'][$this->Ini->sc_page]['form_creditos_empleado']['dashboard_info']['dashboard_app'] . '&own_widget=' . $this->Ini->sc_lig_target['C_@scinf_det'] . '&parent_widget=' . $_SESSION['sc_session'][$this->Ini->sc_page]['form_creditos_empleado']['dashboard_info']['own_widget'];
        $sDetailSrc  = $this->addUrlParam($sDetailSrc, 'script_case_init', $_SESSION['sc_session'][$this->Ini->sc_page]['form_creditos_empleado']['form_creditos_banco_detalle_script_case_init']);
    }
?>
<script type="text/javascript">
$(function() {
    scOpenMasterDetail("<?php echo $this->Ini->sc_lig_target['C_@scinf_det'] ?>", "<?php echo $sDetailSrc; ?>");
});
</script>
<?php
}
else
{
?>
<iframe border="0" id="nmsc_iframe_liga_form_creditos_banco_detalle"  marginWidth="0" marginHeight="0" frameborder="0" valign="top" height="100" width="1200" name="nmsc_iframe_liga_form_creditos_banco_detalle"  scrolling="auto" src="<?php echo $sDetailSrc; ?>"></iframe>
<?php
}
?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_det_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_det_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 






   </tr>
</TABLE></div><!-- bloco_f -->
   </td></tr></table>
   </div>
