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
 <TITLE><?php if ('novo' == $this->nmgp_opcao) { echo strip_tags("Gestión Contratos"); } else { echo strip_tags("Gestión Contratos"); } ?></TITLE>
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
.css_read_off_fecha_asignacion button {
	background-color: transparent;
	border: 0;
	padding: 0
}
.css_read_off_fecha_inicio button {
	background-color: transparent;
	border: 0;
	padding: 0
}
.css_read_off_fecha_final button {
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
 if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos']['embutida_pdf']))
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
 <link rel="stylesheet" type="text/css" href="<?php echo $this->Ini->path_link ?>form_gestion_contratos/form_gestion_contratos_<?php echo strtolower($_SESSION['scriptcase']['reg_conf']['css_dir']) ?>.css" />

<script>
var scFocusFirstErrorField = false;
var scFocusFirstErrorName  = "<?php echo $this->scFormFocusErrorName; ?>";
</script>

<?php
include_once("form_gestion_contratos_sajax_js.php");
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
<?php

include_once('form_gestion_contratos_jquery.php');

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

  $("#hidden_bloco_1").each(function() {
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
    "hidden_bloco_1": true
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
      scAjaxDetailHeight("form_gestion_polizas", "600");
    }
    if ("hidden_bloco_10" == block_id) {
      scAjaxDetailHeight("form_servic_produc_contrato", "600");
    }
    if ("hidden_bloco_11" == block_id) {
      scAjaxDetailHeight("form_gestion_otro_si", "600");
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


  $(".sc-ui-autocomp-contratante", elem).on("focus", function() {
   var sId = $(this).attr("id").substr(6);
   scEventControl_data[sId]["autocomp"] = true;
  }).on("blur", function() {
   var sId = $(this).attr("id").substr(6), sRow = "contratante" != sId ? sId.substr(11) : "";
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
    url: "form_gestion_contratos.php",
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
      nmgp_parms: "NM_ajax_opcao?#?autocomp_contratante",
      script_case_init: document.F2.script_case_init.value
     }
     return query;
    }
   }
  }).on("change", function(e) {
   var sId = $(this).attr("id").substr(6);
   $("#id_sc_field_" + sId).trigger("change");
  }).on("select2:open", function(e) {
   var sId = $(this).attr("id").substr(6), sRow = "contratante" != sId ? sId.substr(11) : "";
   sc_form_gestion_contratos_contratante_onfocus("id_sc_field_" + sId, sRow);
  }).on("select2:close", function(e) {
   var sId = $(this).attr("id").substr(6);
   $("#id_sc_field_" + sId).trigger("blur");
  }).on("select2:select", function(e) {
   var sId = $(this).attr("id").substr(6);
   $("#id_sc_field_" + sId).val(e.params.data.id);
  });

  $(".sc-ui-autocomp-item_pago_periodico", elem).on("focus", function() {
   var sId = $(this).attr("id").substr(6);
   scEventControl_data[sId]["autocomp"] = true;
  }).on("blur", function() {
   var sId = $(this).attr("id").substr(6), sRow = "item_pago_periodico" != sId ? sId.substr(19) : "";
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
    url: "form_gestion_contratos.php",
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
      nmgp_parms: "NM_ajax_opcao?#?autocomp_item_pago_periodico",
      script_case_init: document.F2.script_case_init.value
     }
     return query;
    }
   }
  }).on("change", function(e) {
   var sId = $(this).attr("id").substr(6);
   $("#id_sc_field_" + sId).trigger("change");
  }).on("select2:open", function(e) {
   var sId = $(this).attr("id").substr(6), sRow = "item_pago_periodico" != sId ? sId.substr(19) : "";
   sc_form_gestion_contratos_item_pago_periodico_onfocus("id_sc_field_" + sId, sRow);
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
$str_iframe_body = ('F' == $_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos']['run_iframe'] || 'R' == $_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos']['run_iframe']) ? 'margin: 2px;' : '';
 if (isset($_SESSION['nm_aba_bg_color']))
 {
     $this->Ini->cor_bg_grid = $_SESSION['nm_aba_bg_color'];
     $this->Ini->img_fun_pag = $_SESSION['nm_aba_bg_img'];
 }
if ($GLOBALS["erro_incl"] == 1)
{
    $this->nmgp_opcao = "novo";
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos']['opc_ant'] = "novo";
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos']['recarga'] = "novo";
}
if (empty($_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos']['recarga']))
{
    $opcao_botoes = $this->nmgp_opcao;
}
else
{
    $opcao_botoes = $_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos']['recarga'];
}
    $remove_margin = isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos']['dashboard_info']['remove_margin']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos']['dashboard_info']['remove_margin'] ? 'margin: 0; ' : '';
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
 include_once("form_gestion_contratos_js0.php");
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
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos']['insert_validation'] = md5(time() . rand(1, 99999));
?>
<input type="hidden" name="nmgp_ins_valid" value="<?php echo $_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos']['insert_validation']; ?>">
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
$_SESSION['scriptcase']['error_span_title']['form_gestion_contratos'] = $this->Ini->Error_icon_span;
$_SESSION['scriptcase']['error_icon_title']['form_gestion_contratos'] = '' != $this->Ini->Err_ico_title ? $this->Ini->path_icones . '/' . $this->Ini->Err_ico_title : '';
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
  if (!$this->Embutida_call && (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos']['mostra_cab']) || $_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos']['mostra_cab'] != "N") && (!$_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos']['dashboard_info']['under_dashboard'] || !$_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos']['dashboard_info']['compact_mode'] || $_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos']['dashboard_info']['maximized']))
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
        	<td id="lin1_col1" class="scFormHeaderFont"><span><?php if ($this->nmgp_opcao == "novo") { echo "Gestión Contratos"; } else { echo "Gestión Contratos"; } ?></span></td>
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
if (($this->Embutida_form || !$this->Embutida_call || $this->Grid_editavel || $this->Embutida_multi || ($this->Embutida_call && 'on' == $_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos']['embutida_liga_form_btn_nav'])) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos']['run_iframe'] != "F" && $_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos']['run_iframe'] != "R")
{
?>
    <table style="border-collapse: collapse; border-width: 0px; width: 100%"><tr><td class="scFormToolbar" style="padding: 0px; spacing: 0px">
    <table style="border-collapse: collapse; border-width: 0px; width: 100%">
    <tr> 
     <td nowrap align="left" valign="middle" width="33%" class="scFormToolbarPadding"> 
<?php
}
if (($this->Embutida_form || !$this->Embutida_call || $this->Grid_editavel || $this->Embutida_multi || ($this->Embutida_call && 'on' == $_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos']['embutida_liga_form_btn_nav'])) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos']['run_iframe'] != "F" && $_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos']['run_iframe'] != "R")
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
    if ($opcao_botoes != "novo") {
        $sCondStyle = ($this->nmgp_botoes['update'] == "on") ? '' : 'display: none;';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "balterar", "scBtnFn_sys_format_alt()", "scBtnFn_sys_format_alt()", "sc_b_upd_t", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "__NM_HINT__ (Ctrl + S)", "sc-unique-btn-4", "", "");?>
 
<?php
        $NM_btn = true;
    }
    if ($opcao_botoes != "novo") {
        $sCondStyle = ($this->nmgp_botoes['importar'] == "on") ? '' : 'display: none;';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "importar", "scBtnFn_importar()", "scBtnFn_importar()", "sc_importar_top", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "", "", "", "");?>
 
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
    if ((!$this->Embutida_call) && ((!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos']['dashboard_info']['under_dashboard']) || !$_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos']['dashboard_info']['under_dashboard'] || (isset($this->is_calendar_app) && $this->is_calendar_app)))) {
        $sCondStyle = (isset($_SESSION['scriptcase']['nm_sc_retorno']) && !empty($_SESSION['scriptcase']['nm_sc_retorno']) && $nm_apl_dependente != 1 && $_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos']['run_iframe'] != "F" && $_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos']['run_iframe'] != "R" && !$this->aba_iframe && $this->nmgp_botoes['exit'] == "on") ? '' : 'display: none;';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "bsair", "scBtnFn_sys_format_sai()", "scBtnFn_sys_format_sai()", "sc_b_sai_t", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "__NM_HINT__ (Alt + Q)", "sc-unique-btn-5", "", "");?>
 
<?php
        $NM_btn = true;
    }
    if ((!$this->Embutida_call) && ((!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos']['dashboard_info']['under_dashboard']) || !$_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos']['dashboard_info']['under_dashboard'] || (isset($this->is_calendar_app) && $this->is_calendar_app)))) {
        $sCondStyle = (!isset($_SESSION['scriptcase']['nm_sc_retorno']) || empty($_SESSION['scriptcase']['nm_sc_retorno']) || $nm_apl_dependente == 1 || $_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos']['run_iframe'] == "F" || $_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos']['run_iframe'] == "R" || $this->aba_iframe || $this->nmgp_botoes['exit'] != "on") && ($_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos']['run_iframe'] != "R" && $_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos']['run_iframe'] != "F" && $this->nmgp_botoes['exit'] == "on") && ($nm_apl_dependente == 1 && $this->nmgp_botoes['exit'] == "on") ? '' : 'display: none;';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "bvoltar", "scBtnFn_sys_format_sai()", "scBtnFn_sys_format_sai()", "sc_b_sai_t", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "", "sc-unique-btn-6", "", "");?>
 
<?php
        $NM_btn = true;
    }
    if ((!$this->Embutida_call) && ((!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos']['dashboard_info']['under_dashboard']) || !$_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos']['dashboard_info']['under_dashboard'] || (isset($this->is_calendar_app) && $this->is_calendar_app)))) {
        $sCondStyle = (!isset($_SESSION['scriptcase']['nm_sc_retorno']) || empty($_SESSION['scriptcase']['nm_sc_retorno']) || $nm_apl_dependente == 1 || $_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos']['run_iframe'] == "F" || $_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos']['run_iframe'] == "R" || $this->aba_iframe || $this->nmgp_botoes['exit'] != "on") && ($_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos']['run_iframe'] != "R" && $_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos']['run_iframe'] != "F" && $this->nmgp_botoes['exit'] == "on") && ($nm_apl_dependente != 1 || $this->nmgp_botoes['exit'] != "on") && ((!$this->aba_iframe || $this->is_calendar_app) && $this->nmgp_botoes['exit'] == "on") ? '' : 'display: none;';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "bsair", "scBtnFn_sys_format_sai()", "scBtnFn_sys_format_sai()", "sc_b_sai_t", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "__NM_HINT__ (Alt + Q)", "sc-unique-btn-7", "", "");?>
 
<?php
        $NM_btn = true;
    }
}
if (($this->Embutida_form || !$this->Embutida_call || $this->Grid_editavel || $this->Embutida_multi || ($this->Embutida_call && 'on' == $_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos']['embutida_liga_form_btn_nav'])) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos']['run_iframe'] != "F" && $_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos']['run_iframe'] != "R")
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
       if (!empty($_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos']['where_filter']))
       {
           $_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos']['empty_filter'] = true;
       }
  }
?>
<script type="text/javascript">
var pag_ativa = "form_gestion_contratos_form0";
</script>
<ul class="scTabLine sc-ui-page-tab-line">
<?php
    $this->tabCssClass = array(
        'form_gestion_contratos_form0' => array(
            'title' => "INFORMACIÓN GENERAL",
            'class' => empty($nmgp_num_form) || $nmgp_num_form == "form_gestion_contratos_form0" ? "scTabActive" : "scTabInactive",
        ),
        'form_gestion_contratos_form1' => array(
            'title' => "POLIZA",
            'class' => $nmgp_num_form == "form_gestion_contratos_form1" ? "scTabActive" : "scTabInactive",
        ),
        'form_gestion_contratos_form2' => array(
            'title' => "A.P.U.",
            'class' => $nmgp_num_form == "form_gestion_contratos_form2" ? "scTabActive" : "scTabInactive",
        ),
        'form_gestion_contratos_form3' => array(
            'title' => "OTRO SI",
            'class' => $nmgp_num_form == "form_gestion_contratos_form3" ? "scTabActive" : "scTabInactive",
        ),
    );
        if (!empty($this->Ini->nm_hidden_pages)) {
                foreach ($this->Ini->nm_hidden_pages as $pageName => $pageStatus) {
                        if ('INFORMACIÓN GENERAL' == $pageName && 'off' == $pageStatus) {
                                $this->tabCssClass['form_gestion_contratos_form0']['class'] = 'scTabInactive';
                        }
                        if ('POLIZA' == $pageName && 'off' == $pageStatus) {
                                $this->tabCssClass['form_gestion_contratos_form1']['class'] = 'scTabInactive';
                        }
                        if ('A.P.U.' == $pageName && 'off' == $pageStatus) {
                                $this->tabCssClass['form_gestion_contratos_form2']['class'] = 'scTabInactive';
                        }
                        if ('OTRO SI' == $pageName && 'off' == $pageStatus) {
                                $this->tabCssClass['form_gestion_contratos_form3']['class'] = 'scTabInactive';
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
    $css_celula = $this->tabCssClass["form_gestion_contratos_form0"]['class'];
?>
   <li id="id_form_gestion_contratos_form0" class="<?php echo $css_celula; ?> sc-form-page">
    <a href="javascript: sc_exib_ocult_pag ('form_gestion_contratos_form0')">
     INFORMACIÓN GENERAL
    </a>
   </li>
<?php
    $css_celula = $this->tabCssClass["form_gestion_contratos_form1"]['class'];
?>
   <li id="id_form_gestion_contratos_form1" class="<?php echo $css_celula; ?> sc-form-page">
    <a href="javascript: sc_exib_ocult_pag ('form_gestion_contratos_form1')">
     POLIZA
    </a>
   </li>
<?php
    $css_celula = $this->tabCssClass["form_gestion_contratos_form2"]['class'];
?>
   <li id="id_form_gestion_contratos_form2" class="<?php echo $css_celula; ?> sc-form-page">
    <a href="javascript: sc_exib_ocult_pag ('form_gestion_contratos_form2')">
     A.P.U.
    </a>
   </li>
<?php
    $css_celula = $this->tabCssClass["form_gestion_contratos_form3"]['class'];
?>
   <li id="id_form_gestion_contratos_form3" class="<?php echo $css_celula; ?> sc-form-page">
    <a href="javascript: sc_exib_ocult_pag ('form_gestion_contratos_form3')">
     OTRO SI
    </a>
   </li>
</ul>
<div style='clear:both'></div>
</td></tr> 
<tr><td style="padding: 0px">
<div id="form_gestion_contratos_form0" style='display: none; width: 1px; height: 0px; overflow: scroll'>
<?php $sc_hidden_no = 1; $sc_hidden_yes = 0; ?>
   <a name="bloco_0"></a>
   <table width="100%" height="100%" cellpadding="0" cellspacing=0><tr valign="top"><td width="100%" height="">
<div id="div_hidden_bloco_0"><!-- bloco_c -->
<?php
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
    if (!isset($this->nm_new_label['fecha_asignacion']))
    {
        $this->nm_new_label['fecha_asignacion'] = "Fecha Creación";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $fecha_asignacion = $this->fecha_asignacion;
   $sStyleHidden_fecha_asignacion = '';
   if (isset($this->nmgp_cmp_hidden['fecha_asignacion']) && $this->nmgp_cmp_hidden['fecha_asignacion'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['fecha_asignacion']);
       $sStyleHidden_fecha_asignacion = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_fecha_asignacion = 'display: none;';
   $sStyleReadInp_fecha_asignacion = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['fecha_asignacion']) && $this->nmgp_cmp_readonly['fecha_asignacion'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['fecha_asignacion']);
       $sStyleReadLab_fecha_asignacion = '';
       $sStyleReadInp_fecha_asignacion = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['fecha_asignacion']) && $this->nmgp_cmp_hidden['fecha_asignacion'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="fecha_asignacion" value="<?php echo $this->form_encode_input($fecha_asignacion) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_fecha_asignacion_line" id="hidden_field_data_fecha_asignacion" style="<?php echo $sStyleHidden_fecha_asignacion; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_fecha_asignacion_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_fecha_asignacion_label" style=""><span id="id_label_fecha_asignacion"><?php echo $this->nm_new_label['fecha_asignacion']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["fecha_asignacion"]) &&  $this->nmgp_cmp_readonly["fecha_asignacion"] == "on") { 

 ?>
<input type="hidden" name="fecha_asignacion" value="<?php echo $this->form_encode_input($fecha_asignacion) . "\">" . $fecha_asignacion . ""; ?>
<?php } else { ?>
<span id="id_read_on_fecha_asignacion" class="sc-ui-readonly-fecha_asignacion css_fecha_asignacion_line" style="<?php echo $sStyleReadLab_fecha_asignacion; ?>"><?php echo $this->form_format_readonly("fecha_asignacion", $this->form_encode_input($fecha_asignacion)); ?></span><span id="id_read_off_fecha_asignacion" class="css_read_off_fecha_asignacion<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_fecha_asignacion; ?>"><?php
$tmp_form_data = $this->field_config['fecha_asignacion']['date_format'];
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

 <input class="sc-js-input scFormObjectOdd css_fecha_asignacion_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_fecha_asignacion" type=text name="fecha_asignacion" value="<?php echo $this->form_encode_input($fecha_asignacion) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=10"; } ?> alt="{datatype: 'date', dateSep: '<?php echo $this->field_config['fecha_asignacion']['date_sep']; ?>', dateFormat: '<?php echo $this->field_config['fecha_asignacion']['date_format']; ?>', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span>
</span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_fecha_asignacion_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_fecha_asignacion_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>

   <?php
    if (!isset($this->nm_new_label['numero_contrato']))
    {
        $this->nm_new_label['numero_contrato'] = "Codigo";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $numero_contrato = $this->numero_contrato;
   $sStyleHidden_numero_contrato = '';
   if (isset($this->nmgp_cmp_hidden['numero_contrato']) && $this->nmgp_cmp_hidden['numero_contrato'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['numero_contrato']);
       $sStyleHidden_numero_contrato = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_numero_contrato = 'display: none;';
   $sStyleReadInp_numero_contrato = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['numero_contrato']) && $this->nmgp_cmp_readonly['numero_contrato'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['numero_contrato']);
       $sStyleReadLab_numero_contrato = '';
       $sStyleReadInp_numero_contrato = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['numero_contrato']) && $this->nmgp_cmp_hidden['numero_contrato'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="numero_contrato" value="<?php echo $this->form_encode_input($numero_contrato) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_numero_contrato_line" id="hidden_field_data_numero_contrato" style="<?php echo $sStyleHidden_numero_contrato; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_numero_contrato_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_numero_contrato_label" style=""><span id="id_label_numero_contrato"><?php echo $this->nm_new_label['numero_contrato']; ?></span><?php if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos']['php_cmp_required']['numero_contrato']) || $_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos']['php_cmp_required']['numero_contrato'] == "on") { ?> <span class="scFormRequiredOdd">*</span> <?php }?></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["numero_contrato"]) &&  $this->nmgp_cmp_readonly["numero_contrato"] == "on") { 

 ?>
<input type="hidden" name="numero_contrato" value="<?php echo $this->form_encode_input($numero_contrato) . "\">" . $numero_contrato . ""; ?>
<?php } else { ?>
<span id="id_read_on_numero_contrato" class="sc-ui-readonly-numero_contrato css_numero_contrato_line" style="<?php echo $sStyleReadLab_numero_contrato; ?>"><?php echo $this->form_format_readonly("numero_contrato", $this->form_encode_input($this->numero_contrato)); ?></span><span id="id_read_off_numero_contrato" class="css_read_off_numero_contrato<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_numero_contrato; ?>">
 <input class="sc-js-input scFormObjectOdd css_numero_contrato_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_numero_contrato" type=text name="numero_contrato" value="<?php echo $this->form_encode_input($numero_contrato) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=20"; } ?> maxlength=100 alt="{datatype: 'text', maxLength: 100, allowedChars: '<?php echo $this->allowedCharsCharset("") ?>', lettersCase: '', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_numero_contrato_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_numero_contrato_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>

   <?php
   if (!isset($this->nm_new_label['tipo_contrato']))
   {
       $this->nm_new_label['tipo_contrato'] = "Tipo Contrato";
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

    <TD class="scFormDataOdd css_tipo_contrato_line" id="hidden_field_data_tipo_contrato" style="<?php echo $sStyleHidden_tipo_contrato; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_tipo_contrato_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_tipo_contrato_label" style=""><span id="id_label_tipo_contrato"><?php echo $this->nm_new_label['tipo_contrato']; ?></span><?php if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos']['php_cmp_required']['tipo_contrato']) || $_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos']['php_cmp_required']['tipo_contrato'] == "on") { ?> <span class="scFormRequiredOdd">*</span> <?php }?></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["tipo_contrato"]) &&  $this->nmgp_cmp_readonly["tipo_contrato"] == "on") { 
 
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos']['Lookup_tipo_contrato']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos']['Lookup_tipo_contrato'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos']['Lookup_tipo_contrato']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos']['Lookup_tipo_contrato'] = array(); 
}
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos']['Lookup_tipo_contrato']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos']['Lookup_tipo_contrato'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos']['Lookup_tipo_contrato']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos']['Lookup_tipo_contrato'] = array(); 
    }

   $old_value_fecha_asignacion = $this->fecha_asignacion;
   $old_value_contratante = $this->contratante;
   $old_value_valor_facturado = $this->valor_facturado;
   $old_value_fecha_inicio = $this->fecha_inicio;
   $old_value_fecha_final = $this->fecha_final;
   $old_value_presupuesto_asignado = $this->presupuesto_asignado;
   $old_value_vlr_pago_periodico = $this->vlr_pago_periodico;
   $old_value_item_pago_periodico = $this->item_pago_periodico;
   $old_value_tiempo_entrega_mat = $this->tiempo_entrega_mat;
   $old_value_val_iva = $this->val_iva;
   $old_value_admin = $this->admin;
   $old_value_imprevistos = $this->imprevistos;
   $old_value_utilidad = $this->utilidad;
   $old_value_retegarantias = $this->retegarantias;
   $old_value_tiempo_meses = $this->tiempo_meses;
   $this->nm_tira_formatacao();
   $this->nm_converte_datas(false);


   $unformatted_value_fecha_asignacion = $this->fecha_asignacion;
   $unformatted_value_contratante = $this->contratante;
   $unformatted_value_valor_facturado = $this->valor_facturado;
   $unformatted_value_fecha_inicio = $this->fecha_inicio;
   $unformatted_value_fecha_final = $this->fecha_final;
   $unformatted_value_presupuesto_asignado = $this->presupuesto_asignado;
   $unformatted_value_vlr_pago_periodico = $this->vlr_pago_periodico;
   $unformatted_value_item_pago_periodico = $this->item_pago_periodico;
   $unformatted_value_tiempo_entrega_mat = $this->tiempo_entrega_mat;
   $unformatted_value_val_iva = $this->val_iva;
   $unformatted_value_admin = $this->admin;
   $unformatted_value_imprevistos = $this->imprevistos;
   $unformatted_value_utilidad = $this->utilidad;
   $unformatted_value_retegarantias = $this->retegarantias;
   $unformatted_value_tiempo_meses = $this->tiempo_meses;

   $aiu_val_str = "";
   if (!empty($this->aiu))
   {
       if (is_array($this->aiu))
       {
           $Tmp_array = $this->aiu;
       }
       else
       {
           $Tmp_array = explode(";", $this->aiu);
       }
       $aiu_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $aiu_val_str)
          {
             $aiu_val_str .= ", ";
          }
          $aiu_val_str .= $Tmp_val_cmp;
       }
   }
   $renovacion_val_str = "";
   if (!empty($this->renovacion))
   {
       if (is_array($this->renovacion))
       {
           $Tmp_array = $this->renovacion;
       }
       else
       {
           $Tmp_array = explode(";", $this->renovacion);
       }
       $renovacion_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $renovacion_val_str)
          {
             $renovacion_val_str .= ", ";
          }
          $renovacion_val_str .= $Tmp_val_cmp;
       }
   }
   $crea_req_val_str = "''";
   if (!empty($this->crea_req))
   {
       if (is_array($this->crea_req))
       {
           $Tmp_array = $this->crea_req;
       }
       else
       {
           $Tmp_array = explode(",", $this->crea_req);
       }
       $crea_req_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $crea_req_val_str)
          {
             $crea_req_val_str .= ", ";
          }
          $crea_req_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $crea_ods_val_str = "''";
   if (!empty($this->crea_ods))
   {
       if (is_array($this->crea_ods))
       {
           $Tmp_array = $this->crea_ods;
       }
       else
       {
           $Tmp_array = explode(",", $this->crea_ods);
       }
       $crea_ods_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $crea_ods_val_str)
          {
             $crea_ods_val_str .= ", ";
          }
          $crea_ods_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $personal_compras_val_str = "''";
   if (!empty($this->personal_compras))
   {
       if (is_array($this->personal_compras))
       {
           $Tmp_array = $this->personal_compras;
       }
       else
       {
           $Tmp_array = explode(",", $this->personal_compras);
       }
       $personal_compras_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $personal_compras_val_str)
          {
             $personal_compras_val_str .= ", ";
          }
          $personal_compras_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $autoriza_rq_val_str = "''";
   if (!empty($this->autoriza_rq))
   {
       if (is_array($this->autoriza_rq))
       {
           $Tmp_array = $this->autoriza_rq;
       }
       else
       {
           $Tmp_array = explode(",", $this->autoriza_rq);
       }
       $autoriza_rq_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $autoriza_rq_val_str)
          {
             $autoriza_rq_val_str .= ", ";
          }
          $autoriza_rq_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $aprobadores_rq_val_str = "''";
   if (!empty($this->aprobadores_rq))
   {
       if (is_array($this->aprobadores_rq))
       {
           $Tmp_array = $this->aprobadores_rq;
       }
       else
       {
           $Tmp_array = explode(",", $this->aprobadores_rq);
       }
       $aprobadores_rq_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $aprobadores_rq_val_str)
          {
             $aprobadores_rq_val_str .= ", ";
          }
          $aprobadores_rq_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $activar_val_str = "";
   if (!empty($this->activar))
   {
       if (is_array($this->activar))
       {
           $Tmp_array = $this->activar;
       }
       else
       {
           $Tmp_array = explode(";", $this->activar);
       }
       $activar_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $activar_val_str)
          {
             $activar_val_str .= ", ";
          }
          $activar_val_str .= $Tmp_val_cmp;
       }
   }
   $personal_solicitudes_val_str = "''";
   if (!empty($this->personal_solicitudes))
   {
       if (is_array($this->personal_solicitudes))
       {
           $Tmp_array = $this->personal_solicitudes;
       }
       else
       {
           $Tmp_array = explode(",", $this->personal_solicitudes);
       }
       $personal_solicitudes_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $personal_solicitudes_val_str)
          {
             $personal_solicitudes_val_str .= ", ";
          }
          $personal_solicitudes_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $nm_comando = "SELECT id, titulo  FROM tipos_gestion_contrato  ORDER BY titulo";

   $this->fecha_asignacion = $old_value_fecha_asignacion;
   $this->contratante = $old_value_contratante;
   $this->valor_facturado = $old_value_valor_facturado;
   $this->fecha_inicio = $old_value_fecha_inicio;
   $this->fecha_final = $old_value_fecha_final;
   $this->presupuesto_asignado = $old_value_presupuesto_asignado;
   $this->vlr_pago_periodico = $old_value_vlr_pago_periodico;
   $this->item_pago_periodico = $old_value_item_pago_periodico;
   $this->tiempo_entrega_mat = $old_value_tiempo_entrega_mat;
   $this->val_iva = $old_value_val_iva;
   $this->admin = $old_value_admin;
   $this->imprevistos = $old_value_imprevistos;
   $this->utilidad = $old_value_utilidad;
   $this->retegarantias = $old_value_retegarantias;
   $this->tiempo_meses = $old_value_tiempo_meses;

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
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos']['Lookup_tipo_contrato'][] = $rs->fields[0];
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
   $_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos']['Lookup_tipo_contrato'][] = '0'; 
   echo "  <option value=\"0\">" . str_replace("<", "&lt;","Elija una opción") . "</option>" ; 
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
   if (isset($this->Ini->sc_lig_md5["form_tipos_gestion_contrato"]) && $this->Ini->sc_lig_md5["form_tipos_gestion_contrato"] == "S") {
       $Parms_Lig  = "nm_evt_ret_edit*scindo_ajax_form_gestion_contratos_lkpedt_refresh_tipo_contrato*scoutnmgp_url_saida*scinmodal*scoutnmgp_outra_jan*scintrue*scoutsc_redir_atualiz*scinok*scout";
       $Md5_Lig    = "@SC_par@" . $this->form_encode_input($this->Ini->sc_page) . "@SC_par@form_gestion_contratos@SC_par@" . md5($Parms_Lig);
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos']['Lig_Md5'][md5($Parms_Lig)] = $Parms_Lig;
   } else {
       $Md5_Lig  = "nm_evt_ret_edit*scindo_ajax_form_gestion_contratos_lkpedt_refresh_tipo_contrato*scoutnmgp_url_saida*scinmodal*scoutnmgp_outra_jan*scintrue*scoutsc_redir_atualiz*scinok*scout";
   }
 ?><?php echo nmButtonOutput($this->arr_buttons, "bform_lookuplink", "", "", "fldedt_tipo_contrato", "", "", "", "", "", "", $this->Ini->path_botoes, "", "", "thickbox", "" . $this->Ini->link_form_tipos_gestion_contrato_edit . "?script_case_init=" . $this->Ini->sc_page . "&nmgp_parms=" . $Md5_Lig . "&SC_lig_apl_orig=form_gestion_contratos&KeepThis=true&TB_iframe=true&height=300&width=700&modal=true", "");?>
<?php    echo "</span>";
?> 
<?php  }?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_tipo_contrato_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_tipo_contrato_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php $sStyleHidden_fecha_asignacion_dumb = ('' == $sStyleHidden_fecha_asignacion) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_fecha_asignacion_dumb" style="<?php echo $sStyleHidden_fecha_asignacion_dumb; ?>"></TD>
<?php $sStyleHidden_numero_contrato_dumb = ('' == $sStyleHidden_numero_contrato) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_numero_contrato_dumb" style="<?php echo $sStyleHidden_numero_contrato_dumb; ?>"></TD>
<?php $sStyleHidden_tipo_contrato_dumb = ('' == $sStyleHidden_tipo_contrato) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_tipo_contrato_dumb" style="<?php echo $sStyleHidden_tipo_contrato_dumb; ?>"></TD>
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['contratante']))
    {
        $this->nm_new_label['contratante'] = "Cliente";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $contratante = $this->contratante;
   $sStyleHidden_contratante = '';
   if (isset($this->nmgp_cmp_hidden['contratante']) && $this->nmgp_cmp_hidden['contratante'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['contratante']);
       $sStyleHidden_contratante = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_contratante = 'display: none;';
   $sStyleReadInp_contratante = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['contratante']) && $this->nmgp_cmp_readonly['contratante'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['contratante']);
       $sStyleReadLab_contratante = '';
       $sStyleReadInp_contratante = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['contratante']) && $this->nmgp_cmp_hidden['contratante'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="contratante" value="<?php echo $this->form_encode_input($contratante) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_contratante_line" id="hidden_field_data_contratante" style="<?php echo $sStyleHidden_contratante; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_contratante_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_contratante_label" style=""><span id="id_label_contratante"><?php echo $this->nm_new_label['contratante']; ?></span><?php if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos']['php_cmp_required']['contratante']) || $_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos']['php_cmp_required']['contratante'] == "on") { ?> <span class="scFormRequiredOdd">*</span> <?php }?></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["contratante"]) &&  $this->nmgp_cmp_readonly["contratante"] == "on") { 

 ?>
<input type="hidden" name="contratante" value="<?php echo $this->form_encode_input($contratante) . "\">" . $contratante . ""; ?>
<?php } else { ?>

<?php
$aRecData['contratante'] = $this->contratante;
$aLookup = array();
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos']['Lookup_contratante']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos']['Lookup_contratante'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos']['Lookup_contratante']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos']['Lookup_contratante'] = array(); 
    }

   $old_value_fecha_asignacion = $this->fecha_asignacion;
   $old_value_contratante = $this->contratante;
   $old_value_valor_facturado = $this->valor_facturado;
   $old_value_fecha_inicio = $this->fecha_inicio;
   $old_value_fecha_final = $this->fecha_final;
   $old_value_presupuesto_asignado = $this->presupuesto_asignado;
   $old_value_vlr_pago_periodico = $this->vlr_pago_periodico;
   $old_value_item_pago_periodico = $this->item_pago_periodico;
   $old_value_tiempo_entrega_mat = $this->tiempo_entrega_mat;
   $old_value_val_iva = $this->val_iva;
   $old_value_admin = $this->admin;
   $old_value_imprevistos = $this->imprevistos;
   $old_value_utilidad = $this->utilidad;
   $old_value_retegarantias = $this->retegarantias;
   $old_value_tiempo_meses = $this->tiempo_meses;
   $this->nm_tira_formatacao();
   $this->nm_converte_datas(false);

   $this->nm_clear_val("contratante");

   $unformatted_value_fecha_asignacion = $this->fecha_asignacion;
   $unformatted_value_contratante = $this->contratante;
   $unformatted_value_valor_facturado = $this->valor_facturado;
   $unformatted_value_fecha_inicio = $this->fecha_inicio;
   $unformatted_value_fecha_final = $this->fecha_final;
   $unformatted_value_presupuesto_asignado = $this->presupuesto_asignado;
   $unformatted_value_vlr_pago_periodico = $this->vlr_pago_periodico;
   $unformatted_value_item_pago_periodico = $this->item_pago_periodico;
   $unformatted_value_tiempo_entrega_mat = $this->tiempo_entrega_mat;
   $unformatted_value_val_iva = $this->val_iva;
   $unformatted_value_admin = $this->admin;
   $unformatted_value_imprevistos = $this->imprevistos;
   $unformatted_value_utilidad = $this->utilidad;
   $unformatted_value_retegarantias = $this->retegarantias;
   $unformatted_value_tiempo_meses = $this->tiempo_meses;

   $aiu_val_str = "";
   if (!empty($this->aiu))
   {
       if (is_array($this->aiu))
       {
           $Tmp_array = $this->aiu;
       }
       else
       {
           $Tmp_array = explode(";", $this->aiu);
       }
       $aiu_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $aiu_val_str)
          {
             $aiu_val_str .= ", ";
          }
          $aiu_val_str .= $Tmp_val_cmp;
       }
   }
   $renovacion_val_str = "";
   if (!empty($this->renovacion))
   {
       if (is_array($this->renovacion))
       {
           $Tmp_array = $this->renovacion;
       }
       else
       {
           $Tmp_array = explode(";", $this->renovacion);
       }
       $renovacion_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $renovacion_val_str)
          {
             $renovacion_val_str .= ", ";
          }
          $renovacion_val_str .= $Tmp_val_cmp;
       }
   }
   $crea_req_val_str = "''";
   if (!empty($this->crea_req))
   {
       if (is_array($this->crea_req))
       {
           $Tmp_array = $this->crea_req;
       }
       else
       {
           $Tmp_array = explode(",", $this->crea_req);
       }
       $crea_req_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $crea_req_val_str)
          {
             $crea_req_val_str .= ", ";
          }
          $crea_req_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $crea_ods_val_str = "''";
   if (!empty($this->crea_ods))
   {
       if (is_array($this->crea_ods))
       {
           $Tmp_array = $this->crea_ods;
       }
       else
       {
           $Tmp_array = explode(",", $this->crea_ods);
       }
       $crea_ods_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $crea_ods_val_str)
          {
             $crea_ods_val_str .= ", ";
          }
          $crea_ods_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $personal_compras_val_str = "''";
   if (!empty($this->personal_compras))
   {
       if (is_array($this->personal_compras))
       {
           $Tmp_array = $this->personal_compras;
       }
       else
       {
           $Tmp_array = explode(",", $this->personal_compras);
       }
       $personal_compras_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $personal_compras_val_str)
          {
             $personal_compras_val_str .= ", ";
          }
          $personal_compras_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $autoriza_rq_val_str = "''";
   if (!empty($this->autoriza_rq))
   {
       if (is_array($this->autoriza_rq))
       {
           $Tmp_array = $this->autoriza_rq;
       }
       else
       {
           $Tmp_array = explode(",", $this->autoriza_rq);
       }
       $autoriza_rq_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $autoriza_rq_val_str)
          {
             $autoriza_rq_val_str .= ", ";
          }
          $autoriza_rq_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $aprobadores_rq_val_str = "''";
   if (!empty($this->aprobadores_rq))
   {
       if (is_array($this->aprobadores_rq))
       {
           $Tmp_array = $this->aprobadores_rq;
       }
       else
       {
           $Tmp_array = explode(",", $this->aprobadores_rq);
       }
       $aprobadores_rq_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $aprobadores_rq_val_str)
          {
             $aprobadores_rq_val_str .= ", ";
          }
          $aprobadores_rq_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $activar_val_str = "";
   if (!empty($this->activar))
   {
       if (is_array($this->activar))
       {
           $Tmp_array = $this->activar;
       }
       else
       {
           $Tmp_array = explode(";", $this->activar);
       }
       $activar_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $activar_val_str)
          {
             $activar_val_str .= ", ";
          }
          $activar_val_str .= $Tmp_val_cmp;
       }
   }
   $personal_solicitudes_val_str = "''";
   if (!empty($this->personal_solicitudes))
   {
       if (is_array($this->personal_solicitudes))
       {
           $Tmp_array = $this->personal_solicitudes;
       }
       else
       {
           $Tmp_array = explode(",", $this->personal_solicitudes);
       }
       $personal_solicitudes_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $personal_solicitudes_val_str)
          {
             $personal_solicitudes_val_str .= ", ";
          }
          $personal_solicitudes_val_str .= "'$Tmp_val_cmp'";
       }
   }
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_sybase))
   {
       $nm_comando = "SELECT id_cliente, identificacion + '  ' + razon_social FROM clientes WHERE id_cliente = " . substr($this->Db->qstr($this->contratante), 1, -1) . " ORDER BY identificacion, razon_social";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mysql))
   {
       $nm_comando = "SELECT id_cliente, concat(identificacion, '  ' , razon_social) FROM clientes WHERE id_cliente = " . substr($this->Db->qstr($this->contratante), 1, -1) . " ORDER BY identificacion, razon_social";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))
   {
       $nm_comando = "SELECT id_cliente, identificacion&'  '&razon_social FROM clientes WHERE id_cliente = " . substr($this->Db->qstr($this->contratante), 1, -1) . " ORDER BY identificacion, razon_social";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_postgres))
   {
       $nm_comando = "SELECT id_cliente, identificacion||'  '||razon_social FROM clientes WHERE id_cliente = " . substr($this->Db->qstr($this->contratante), 1, -1) . " ORDER BY identificacion, razon_social";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
   {
       $nm_comando = "SELECT id_cliente, identificacion + '  ' + razon_social FROM clientes WHERE id_cliente = " . substr($this->Db->qstr($this->contratante), 1, -1) . " ORDER BY identificacion, razon_social";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_db2))
   {
       $nm_comando = "SELECT id_cliente, identificacion||'  '||razon_social FROM clientes WHERE id_cliente = " . substr($this->Db->qstr($this->contratante), 1, -1) . " ORDER BY identificacion, razon_social";
   }
   else
   {
       $nm_comando = "SELECT id_cliente, identificacion||'  '||razon_social FROM clientes WHERE id_cliente = " . substr($this->Db->qstr($this->contratante), 1, -1) . " ORDER BY identificacion, razon_social";
   }

   $this->fecha_asignacion = $old_value_fecha_asignacion;
   $this->contratante = $old_value_contratante;
   $this->valor_facturado = $old_value_valor_facturado;
   $this->fecha_inicio = $old_value_fecha_inicio;
   $this->fecha_final = $old_value_fecha_final;
   $this->presupuesto_asignado = $old_value_presupuesto_asignado;
   $this->vlr_pago_periodico = $old_value_vlr_pago_periodico;
   $this->item_pago_periodico = $old_value_item_pago_periodico;
   $this->tiempo_entrega_mat = $old_value_tiempo_entrega_mat;
   $this->val_iva = $old_value_val_iva;
   $this->admin = $old_value_admin;
   $this->imprevistos = $old_value_imprevistos;
   $this->utilidad = $old_value_utilidad;
   $this->retegarantias = $old_value_retegarantias;
   $this->tiempo_meses = $old_value_tiempo_meses;

   if ('' != $this->contratante && '' != $this->contratante && '' != $this->contratante && '' != $this->contratante && '' != $this->contratante && '' != $this->contratante && '' != $this->contratante)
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
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos']['Lookup_contratante'][] = $rs->fields[0];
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
$sAutocompValue = (isset($aLookup[0][$unformatted_value_contratante])) ? $aLookup[0][$unformatted_value_contratante] : $this->contratante;
$contratante_look = (isset($aLookup[0][$unformatted_value_contratante])) ? $aLookup[0][$unformatted_value_contratante] : $this->contratante;
?>
<span id="id_read_on_contratante" class="sc-ui-readonly-contratante css_contratante_line" style="<?php echo $sStyleReadLab_contratante; ?>"><?php echo $this->form_format_readonly("contratante", str_replace("<", "&lt;", $contratante_look)); ?></span><span id="id_read_off_contratante" class="css_read_off_contratante<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_contratante; ?>">
 <input class="sc-js-input scFormObjectOdd css_contratante_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="display: none;" id="id_sc_field_contratante" type=text name="contratante" value="<?php echo $this->form_encode_input($contratante) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=11"; } ?> style="display: none" alt="{datatype: 'integer', maxLength: 11, thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['contratante']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['contratante']['symbol_fmt']; ?>, allowNegative: false, onlyNegative: false, negativePos: <?php echo (4 == $this->field_config['contratante']['format_neg'] ? "'suffix'" : "'prefix'") ?>, alignment: 'left', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" >
<?php
$aRecData['contratante'] = $this->contratante;
$aLookup = array();
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos']['Lookup_contratante']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos']['Lookup_contratante'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos']['Lookup_contratante']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos']['Lookup_contratante'] = array(); 
    }

   $old_value_fecha_asignacion = $this->fecha_asignacion;
   $old_value_contratante = $this->contratante;
   $old_value_valor_facturado = $this->valor_facturado;
   $old_value_fecha_inicio = $this->fecha_inicio;
   $old_value_fecha_final = $this->fecha_final;
   $old_value_presupuesto_asignado = $this->presupuesto_asignado;
   $old_value_vlr_pago_periodico = $this->vlr_pago_periodico;
   $old_value_item_pago_periodico = $this->item_pago_periodico;
   $old_value_tiempo_entrega_mat = $this->tiempo_entrega_mat;
   $old_value_val_iva = $this->val_iva;
   $old_value_admin = $this->admin;
   $old_value_imprevistos = $this->imprevistos;
   $old_value_utilidad = $this->utilidad;
   $old_value_retegarantias = $this->retegarantias;
   $old_value_tiempo_meses = $this->tiempo_meses;
   $this->nm_tira_formatacao();
   $this->nm_converte_datas(false);

   $this->nm_clear_val("contratante");

   $unformatted_value_fecha_asignacion = $this->fecha_asignacion;
   $unformatted_value_contratante = $this->contratante;
   $unformatted_value_valor_facturado = $this->valor_facturado;
   $unformatted_value_fecha_inicio = $this->fecha_inicio;
   $unformatted_value_fecha_final = $this->fecha_final;
   $unformatted_value_presupuesto_asignado = $this->presupuesto_asignado;
   $unformatted_value_vlr_pago_periodico = $this->vlr_pago_periodico;
   $unformatted_value_item_pago_periodico = $this->item_pago_periodico;
   $unformatted_value_tiempo_entrega_mat = $this->tiempo_entrega_mat;
   $unformatted_value_val_iva = $this->val_iva;
   $unformatted_value_admin = $this->admin;
   $unformatted_value_imprevistos = $this->imprevistos;
   $unformatted_value_utilidad = $this->utilidad;
   $unformatted_value_retegarantias = $this->retegarantias;
   $unformatted_value_tiempo_meses = $this->tiempo_meses;

   $aiu_val_str = "";
   if (!empty($this->aiu))
   {
       if (is_array($this->aiu))
       {
           $Tmp_array = $this->aiu;
       }
       else
       {
           $Tmp_array = explode(";", $this->aiu);
       }
       $aiu_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $aiu_val_str)
          {
             $aiu_val_str .= ", ";
          }
          $aiu_val_str .= $Tmp_val_cmp;
       }
   }
   $renovacion_val_str = "";
   if (!empty($this->renovacion))
   {
       if (is_array($this->renovacion))
       {
           $Tmp_array = $this->renovacion;
       }
       else
       {
           $Tmp_array = explode(";", $this->renovacion);
       }
       $renovacion_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $renovacion_val_str)
          {
             $renovacion_val_str .= ", ";
          }
          $renovacion_val_str .= $Tmp_val_cmp;
       }
   }
   $crea_req_val_str = "''";
   if (!empty($this->crea_req))
   {
       if (is_array($this->crea_req))
       {
           $Tmp_array = $this->crea_req;
       }
       else
       {
           $Tmp_array = explode(",", $this->crea_req);
       }
       $crea_req_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $crea_req_val_str)
          {
             $crea_req_val_str .= ", ";
          }
          $crea_req_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $crea_ods_val_str = "''";
   if (!empty($this->crea_ods))
   {
       if (is_array($this->crea_ods))
       {
           $Tmp_array = $this->crea_ods;
       }
       else
       {
           $Tmp_array = explode(",", $this->crea_ods);
       }
       $crea_ods_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $crea_ods_val_str)
          {
             $crea_ods_val_str .= ", ";
          }
          $crea_ods_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $personal_compras_val_str = "''";
   if (!empty($this->personal_compras))
   {
       if (is_array($this->personal_compras))
       {
           $Tmp_array = $this->personal_compras;
       }
       else
       {
           $Tmp_array = explode(",", $this->personal_compras);
       }
       $personal_compras_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $personal_compras_val_str)
          {
             $personal_compras_val_str .= ", ";
          }
          $personal_compras_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $autoriza_rq_val_str = "''";
   if (!empty($this->autoriza_rq))
   {
       if (is_array($this->autoriza_rq))
       {
           $Tmp_array = $this->autoriza_rq;
       }
       else
       {
           $Tmp_array = explode(",", $this->autoriza_rq);
       }
       $autoriza_rq_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $autoriza_rq_val_str)
          {
             $autoriza_rq_val_str .= ", ";
          }
          $autoriza_rq_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $aprobadores_rq_val_str = "''";
   if (!empty($this->aprobadores_rq))
   {
       if (is_array($this->aprobadores_rq))
       {
           $Tmp_array = $this->aprobadores_rq;
       }
       else
       {
           $Tmp_array = explode(",", $this->aprobadores_rq);
       }
       $aprobadores_rq_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $aprobadores_rq_val_str)
          {
             $aprobadores_rq_val_str .= ", ";
          }
          $aprobadores_rq_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $activar_val_str = "";
   if (!empty($this->activar))
   {
       if (is_array($this->activar))
       {
           $Tmp_array = $this->activar;
       }
       else
       {
           $Tmp_array = explode(";", $this->activar);
       }
       $activar_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $activar_val_str)
          {
             $activar_val_str .= ", ";
          }
          $activar_val_str .= $Tmp_val_cmp;
       }
   }
   $personal_solicitudes_val_str = "''";
   if (!empty($this->personal_solicitudes))
   {
       if (is_array($this->personal_solicitudes))
       {
           $Tmp_array = $this->personal_solicitudes;
       }
       else
       {
           $Tmp_array = explode(",", $this->personal_solicitudes);
       }
       $personal_solicitudes_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $personal_solicitudes_val_str)
          {
             $personal_solicitudes_val_str .= ", ";
          }
          $personal_solicitudes_val_str .= "'$Tmp_val_cmp'";
       }
   }
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_sybase))
   {
       $nm_comando = "SELECT id_cliente, identificacion + '  ' + razon_social FROM clientes WHERE id_cliente = " . substr($this->Db->qstr($this->contratante), 1, -1) . " ORDER BY identificacion, razon_social";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mysql))
   {
       $nm_comando = "SELECT id_cliente, concat(identificacion, '  ' , razon_social) FROM clientes WHERE id_cliente = " . substr($this->Db->qstr($this->contratante), 1, -1) . " ORDER BY identificacion, razon_social";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))
   {
       $nm_comando = "SELECT id_cliente, identificacion&'  '&razon_social FROM clientes WHERE id_cliente = " . substr($this->Db->qstr($this->contratante), 1, -1) . " ORDER BY identificacion, razon_social";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_postgres))
   {
       $nm_comando = "SELECT id_cliente, identificacion||'  '||razon_social FROM clientes WHERE id_cliente = " . substr($this->Db->qstr($this->contratante), 1, -1) . " ORDER BY identificacion, razon_social";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
   {
       $nm_comando = "SELECT id_cliente, identificacion + '  ' + razon_social FROM clientes WHERE id_cliente = " . substr($this->Db->qstr($this->contratante), 1, -1) . " ORDER BY identificacion, razon_social";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_db2))
   {
       $nm_comando = "SELECT id_cliente, identificacion||'  '||razon_social FROM clientes WHERE id_cliente = " . substr($this->Db->qstr($this->contratante), 1, -1) . " ORDER BY identificacion, razon_social";
   }
   else
   {
       $nm_comando = "SELECT id_cliente, identificacion||'  '||razon_social FROM clientes WHERE id_cliente = " . substr($this->Db->qstr($this->contratante), 1, -1) . " ORDER BY identificacion, razon_social";
   }

   $this->fecha_asignacion = $old_value_fecha_asignacion;
   $this->contratante = $old_value_contratante;
   $this->valor_facturado = $old_value_valor_facturado;
   $this->fecha_inicio = $old_value_fecha_inicio;
   $this->fecha_final = $old_value_fecha_final;
   $this->presupuesto_asignado = $old_value_presupuesto_asignado;
   $this->vlr_pago_periodico = $old_value_vlr_pago_periodico;
   $this->item_pago_periodico = $old_value_item_pago_periodico;
   $this->tiempo_entrega_mat = $old_value_tiempo_entrega_mat;
   $this->val_iva = $old_value_val_iva;
   $this->admin = $old_value_admin;
   $this->imprevistos = $old_value_imprevistos;
   $this->utilidad = $old_value_utilidad;
   $this->retegarantias = $old_value_retegarantias;
   $this->tiempo_meses = $old_value_tiempo_meses;

   if ('' != $this->contratante && '' != $this->contratante && '' != $this->contratante && '' != $this->contratante && '' != $this->contratante && '' != $this->contratante && '' != $this->contratante)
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
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos']['Lookup_contratante'][] = $rs->fields[0];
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
$sAutocompValue = (isset($aLookup[0][$unformatted_value_contratante])) ? $aLookup[0][$unformatted_value_contratante] : '';
$contratante_look = (isset($aLookup[0][$unformatted_value_contratante])) ? $aLookup[0][$unformatted_value_contratante] : '';
?>
<select id="id_ac_contratante" class="scFormObjectOdd sc-ui-autocomp-contratante css_contratante_obj"><?php if ('' != $unformatted_value_contratante) { ?><option value="<?php echo $unformatted_value_contratante ?>" selected><?php echo $sAutocompValue ?></option><?php } ?></select></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_contratante_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_contratante_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>

   <?php
   if (!isset($this->nm_new_label['sede']))
   {
       $this->nm_new_label['sede'] = "Sede";
   }
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $sede = $this->sede;
   $sStyleHidden_sede = '';
   if (isset($this->nmgp_cmp_hidden['sede']) && $this->nmgp_cmp_hidden['sede'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['sede']);
       $sStyleHidden_sede = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_sede = 'display: none;';
   $sStyleReadInp_sede = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['sede']) && $this->nmgp_cmp_readonly['sede'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['sede']);
       $sStyleReadLab_sede = '';
       $sStyleReadInp_sede = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['sede']) && $this->nmgp_cmp_hidden['sede'] == 'off') { $sc_hidden_yes++; ?>
<input type=hidden name="sede" value="<?php echo $this->form_encode_input($this->sede) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_sede_line" id="hidden_field_data_sede" style="<?php echo $sStyleHidden_sede; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_sede_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_sede_label" style=""><span id="id_label_sede"><?php echo $this->nm_new_label['sede']; ?></span><?php if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos']['php_cmp_required']['sede']) || $_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos']['php_cmp_required']['sede'] == "on") { ?> <span class="scFormRequiredOdd">*</span> <?php }?></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["sede"]) &&  $this->nmgp_cmp_readonly["sede"] == "on") { 
 
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos']['Lookup_sede']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos']['Lookup_sede'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos']['Lookup_sede']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos']['Lookup_sede'] = array(); 
}
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos']['Lookup_sede']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos']['Lookup_sede'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos']['Lookup_sede']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos']['Lookup_sede'] = array(); 
    }

   $old_value_fecha_asignacion = $this->fecha_asignacion;
   $old_value_contratante = $this->contratante;
   $old_value_valor_facturado = $this->valor_facturado;
   $old_value_fecha_inicio = $this->fecha_inicio;
   $old_value_fecha_final = $this->fecha_final;
   $old_value_presupuesto_asignado = $this->presupuesto_asignado;
   $old_value_vlr_pago_periodico = $this->vlr_pago_periodico;
   $old_value_item_pago_periodico = $this->item_pago_periodico;
   $old_value_tiempo_entrega_mat = $this->tiempo_entrega_mat;
   $old_value_val_iva = $this->val_iva;
   $old_value_admin = $this->admin;
   $old_value_imprevistos = $this->imprevistos;
   $old_value_utilidad = $this->utilidad;
   $old_value_retegarantias = $this->retegarantias;
   $old_value_tiempo_meses = $this->tiempo_meses;
   $this->nm_tira_formatacao();
   $this->nm_converte_datas(false);


   $unformatted_value_fecha_asignacion = $this->fecha_asignacion;
   $unformatted_value_contratante = $this->contratante;
   $unformatted_value_valor_facturado = $this->valor_facturado;
   $unformatted_value_fecha_inicio = $this->fecha_inicio;
   $unformatted_value_fecha_final = $this->fecha_final;
   $unformatted_value_presupuesto_asignado = $this->presupuesto_asignado;
   $unformatted_value_vlr_pago_periodico = $this->vlr_pago_periodico;
   $unformatted_value_item_pago_periodico = $this->item_pago_periodico;
   $unformatted_value_tiempo_entrega_mat = $this->tiempo_entrega_mat;
   $unformatted_value_val_iva = $this->val_iva;
   $unformatted_value_admin = $this->admin;
   $unformatted_value_imprevistos = $this->imprevistos;
   $unformatted_value_utilidad = $this->utilidad;
   $unformatted_value_retegarantias = $this->retegarantias;
   $unformatted_value_tiempo_meses = $this->tiempo_meses;

   $aiu_val_str = "";
   if (!empty($this->aiu))
   {
       if (is_array($this->aiu))
       {
           $Tmp_array = $this->aiu;
       }
       else
       {
           $Tmp_array = explode(";", $this->aiu);
       }
       $aiu_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $aiu_val_str)
          {
             $aiu_val_str .= ", ";
          }
          $aiu_val_str .= $Tmp_val_cmp;
       }
   }
   $renovacion_val_str = "";
   if (!empty($this->renovacion))
   {
       if (is_array($this->renovacion))
       {
           $Tmp_array = $this->renovacion;
       }
       else
       {
           $Tmp_array = explode(";", $this->renovacion);
       }
       $renovacion_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $renovacion_val_str)
          {
             $renovacion_val_str .= ", ";
          }
          $renovacion_val_str .= $Tmp_val_cmp;
       }
   }
   $crea_req_val_str = "''";
   if (!empty($this->crea_req))
   {
       if (is_array($this->crea_req))
       {
           $Tmp_array = $this->crea_req;
       }
       else
       {
           $Tmp_array = explode(",", $this->crea_req);
       }
       $crea_req_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $crea_req_val_str)
          {
             $crea_req_val_str .= ", ";
          }
          $crea_req_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $crea_ods_val_str = "''";
   if (!empty($this->crea_ods))
   {
       if (is_array($this->crea_ods))
       {
           $Tmp_array = $this->crea_ods;
       }
       else
       {
           $Tmp_array = explode(",", $this->crea_ods);
       }
       $crea_ods_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $crea_ods_val_str)
          {
             $crea_ods_val_str .= ", ";
          }
          $crea_ods_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $personal_compras_val_str = "''";
   if (!empty($this->personal_compras))
   {
       if (is_array($this->personal_compras))
       {
           $Tmp_array = $this->personal_compras;
       }
       else
       {
           $Tmp_array = explode(",", $this->personal_compras);
       }
       $personal_compras_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $personal_compras_val_str)
          {
             $personal_compras_val_str .= ", ";
          }
          $personal_compras_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $autoriza_rq_val_str = "''";
   if (!empty($this->autoriza_rq))
   {
       if (is_array($this->autoriza_rq))
       {
           $Tmp_array = $this->autoriza_rq;
       }
       else
       {
           $Tmp_array = explode(",", $this->autoriza_rq);
       }
       $autoriza_rq_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $autoriza_rq_val_str)
          {
             $autoriza_rq_val_str .= ", ";
          }
          $autoriza_rq_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $aprobadores_rq_val_str = "''";
   if (!empty($this->aprobadores_rq))
   {
       if (is_array($this->aprobadores_rq))
       {
           $Tmp_array = $this->aprobadores_rq;
       }
       else
       {
           $Tmp_array = explode(",", $this->aprobadores_rq);
       }
       $aprobadores_rq_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $aprobadores_rq_val_str)
          {
             $aprobadores_rq_val_str .= ", ";
          }
          $aprobadores_rq_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $activar_val_str = "";
   if (!empty($this->activar))
   {
       if (is_array($this->activar))
       {
           $Tmp_array = $this->activar;
       }
       else
       {
           $Tmp_array = explode(";", $this->activar);
       }
       $activar_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $activar_val_str)
          {
             $activar_val_str .= ", ";
          }
          $activar_val_str .= $Tmp_val_cmp;
       }
   }
   $personal_solicitudes_val_str = "''";
   if (!empty($this->personal_solicitudes))
   {
       if (is_array($this->personal_solicitudes))
       {
           $Tmp_array = $this->personal_solicitudes;
       }
       else
       {
           $Tmp_array = explode(",", $this->personal_solicitudes);
       }
       $personal_solicitudes_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $personal_solicitudes_val_str)
          {
             $personal_solicitudes_val_str .= ", ";
          }
          $personal_solicitudes_val_str .= "'$Tmp_val_cmp'";
       }
   }
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_sybase))
   {
       $nm_comando = "SELECT codigoempresa, centrocostos + '  ' + razonsocial  FROM centrocostos  ORDER BY centrocostos, razonsocial";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mysql))
   {
       $nm_comando = "SELECT codigoempresa, concat(centrocostos, '  ',razonsocial)  FROM centrocostos  ORDER BY centrocostos, razonsocial";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))
   {
       $nm_comando = "SELECT codigoempresa, centrocostos&'  '&razonsocial  FROM centrocostos  ORDER BY centrocostos, razonsocial";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_postgres))
   {
       $nm_comando = "SELECT codigoempresa, centrocostos||'  '||razonsocial  FROM centrocostos  ORDER BY centrocostos, razonsocial";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
   {
       $nm_comando = "SELECT codigoempresa, centrocostos + '  ' + razonsocial  FROM centrocostos  ORDER BY centrocostos, razonsocial";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_db2))
   {
       $nm_comando = "SELECT codigoempresa, centrocostos||'  '||razonsocial  FROM centrocostos  ORDER BY centrocostos, razonsocial";
   }
   else
   {
       $nm_comando = "SELECT codigoempresa, centrocostos||'  '||razonsocial  FROM centrocostos  ORDER BY centrocostos, razonsocial";
   }

   $this->fecha_asignacion = $old_value_fecha_asignacion;
   $this->contratante = $old_value_contratante;
   $this->valor_facturado = $old_value_valor_facturado;
   $this->fecha_inicio = $old_value_fecha_inicio;
   $this->fecha_final = $old_value_fecha_final;
   $this->presupuesto_asignado = $old_value_presupuesto_asignado;
   $this->vlr_pago_periodico = $old_value_vlr_pago_periodico;
   $this->item_pago_periodico = $old_value_item_pago_periodico;
   $this->tiempo_entrega_mat = $old_value_tiempo_entrega_mat;
   $this->val_iva = $old_value_val_iva;
   $this->admin = $old_value_admin;
   $this->imprevistos = $old_value_imprevistos;
   $this->utilidad = $old_value_utilidad;
   $this->retegarantias = $old_value_retegarantias;
   $this->tiempo_meses = $old_value_tiempo_meses;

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
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos']['Lookup_sede'][] = $rs->fields[0];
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
   $sede_look = ""; 
   $todox = str_replace("?#?@?#?", "?#?@ ?#?", trim($nmgp_def_dados)) ; 
   $todo  = explode("?@?", $todox) ; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->sede_1))
          {
              foreach ($this->sede_1 as $tmp_sede)
              {
                  if (trim($tmp_sede) === trim($cadaselect[1])) { $sede_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->sede) === trim($cadaselect[1])) { $sede_look .= $cadaselect[0]; } 
          $x++; 
   }

?>
<input type="hidden" name="sede" value="<?php echo $this->form_encode_input($sede) . "\">" . $sede_look . ""; ?>
<?php } else { ?>
<?php
   $todo = $this->Form_lookup_sede();
   $x = 0 ; 
   $sede_look = ""; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->sede_1))
          {
              foreach ($this->sede_1 as $tmp_sede)
              {
                  if (trim($tmp_sede) === trim($cadaselect[1])) { $sede_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->sede) === trim($cadaselect[1])) { $sede_look .= $cadaselect[0]; } 
          $x++; 
   }
          if (empty($sede_look))
          {
              $sede_look = $this->sede;
          }
   $x = 0; 
   echo "<span id=\"id_read_on_sede\" class=\"css_sede_line\" style=\"" .  $sStyleReadLab_sede . "\">" . $this->form_format_readonly("sede", $this->form_encode_input($sede_look)) . "</span><span id=\"id_read_off_sede\" class=\"css_read_off_sede" . $this->classes_100perc_fields['span_input'] . "\" style=\"white-space: nowrap; " . $sStyleReadInp_sede . "\">";
   echo " <span id=\"idAjaxSelect_sede\" class=\"" . $this->classes_100perc_fields['span_select'] . "\"><select class=\"sc-js-input scFormObjectOdd css_sede_obj" . $this->classes_100perc_fields['input'] . "\" style=\"\" id=\"id_sc_field_sede\" name=\"sede\" size=\"1\" alt=\"{type: 'select', enterTab: false}\">" ; 
   echo "\r" ; 
   $_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos']['Lookup_sede'][] = ''; 
   echo "  <option value=\"\">" . str_replace("<", "&lt;"," ") . "</option>" ; 
   while (!empty($todo[$x]) && !$nm_nao_carga) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          echo "  <option value=\"$cadaselect[1]\"" ; 
          if (trim($this->sede) === trim($cadaselect[1])) 
          {
              echo " selected" ; 
          }
          if (strtoupper($cadaselect[2]) == "S") 
          {
              if (empty($this->sede)) 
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
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_sede_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_sede_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>

   <?php
   if (!isset($this->nm_new_label['gestor_contrato']))
   {
       $this->nm_new_label['gestor_contrato'] = "Administrador del contrato";
   }
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $gestor_contrato = $this->gestor_contrato;
   $sStyleHidden_gestor_contrato = '';
   if (isset($this->nmgp_cmp_hidden['gestor_contrato']) && $this->nmgp_cmp_hidden['gestor_contrato'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['gestor_contrato']);
       $sStyleHidden_gestor_contrato = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_gestor_contrato = 'display: none;';
   $sStyleReadInp_gestor_contrato = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['gestor_contrato']) && $this->nmgp_cmp_readonly['gestor_contrato'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['gestor_contrato']);
       $sStyleReadLab_gestor_contrato = '';
       $sStyleReadInp_gestor_contrato = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['gestor_contrato']) && $this->nmgp_cmp_hidden['gestor_contrato'] == 'off') { $sc_hidden_yes++; ?>
<input type=hidden name="gestor_contrato" value="<?php echo $this->form_encode_input($this->gestor_contrato) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_gestor_contrato_line" id="hidden_field_data_gestor_contrato" style="<?php echo $sStyleHidden_gestor_contrato; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_gestor_contrato_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_gestor_contrato_label" style=""><span id="id_label_gestor_contrato"><?php echo $this->nm_new_label['gestor_contrato']; ?></span><?php if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos']['php_cmp_required']['gestor_contrato']) || $_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos']['php_cmp_required']['gestor_contrato'] == "on") { ?> <span class="scFormRequiredOdd">*</span> <?php }?></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["gestor_contrato"]) &&  $this->nmgp_cmp_readonly["gestor_contrato"] == "on") { 
 
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos']['Lookup_gestor_contrato']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos']['Lookup_gestor_contrato'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos']['Lookup_gestor_contrato']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos']['Lookup_gestor_contrato'] = array(); 
}
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos']['Lookup_gestor_contrato']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos']['Lookup_gestor_contrato'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos']['Lookup_gestor_contrato']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos']['Lookup_gestor_contrato'] = array(); 
    }

   $old_value_fecha_asignacion = $this->fecha_asignacion;
   $old_value_contratante = $this->contratante;
   $old_value_valor_facturado = $this->valor_facturado;
   $old_value_fecha_inicio = $this->fecha_inicio;
   $old_value_fecha_final = $this->fecha_final;
   $old_value_presupuesto_asignado = $this->presupuesto_asignado;
   $old_value_vlr_pago_periodico = $this->vlr_pago_periodico;
   $old_value_item_pago_periodico = $this->item_pago_periodico;
   $old_value_tiempo_entrega_mat = $this->tiempo_entrega_mat;
   $old_value_val_iva = $this->val_iva;
   $old_value_admin = $this->admin;
   $old_value_imprevistos = $this->imprevistos;
   $old_value_utilidad = $this->utilidad;
   $old_value_retegarantias = $this->retegarantias;
   $old_value_tiempo_meses = $this->tiempo_meses;
   $this->nm_tira_formatacao();
   $this->nm_converte_datas(false);


   $unformatted_value_fecha_asignacion = $this->fecha_asignacion;
   $unformatted_value_contratante = $this->contratante;
   $unformatted_value_valor_facturado = $this->valor_facturado;
   $unformatted_value_fecha_inicio = $this->fecha_inicio;
   $unformatted_value_fecha_final = $this->fecha_final;
   $unformatted_value_presupuesto_asignado = $this->presupuesto_asignado;
   $unformatted_value_vlr_pago_periodico = $this->vlr_pago_periodico;
   $unformatted_value_item_pago_periodico = $this->item_pago_periodico;
   $unformatted_value_tiempo_entrega_mat = $this->tiempo_entrega_mat;
   $unformatted_value_val_iva = $this->val_iva;
   $unformatted_value_admin = $this->admin;
   $unformatted_value_imprevistos = $this->imprevistos;
   $unformatted_value_utilidad = $this->utilidad;
   $unformatted_value_retegarantias = $this->retegarantias;
   $unformatted_value_tiempo_meses = $this->tiempo_meses;

   $nm_comando = "SELECT  	s.login, 	(SELECT CONCAT(p.primer_nombre,' ', p.segundo_nombre, ' ', p.primer_apellido, ' ',p.segundo_apellido) FROM empleados p WHERE p.id_t = s.name) AS emp FROM sec_users s WHERE s.priv_admin != 'Y' ORDER BY s.login";

   $this->fecha_asignacion = $old_value_fecha_asignacion;
   $this->contratante = $old_value_contratante;
   $this->valor_facturado = $old_value_valor_facturado;
   $this->fecha_inicio = $old_value_fecha_inicio;
   $this->fecha_final = $old_value_fecha_final;
   $this->presupuesto_asignado = $old_value_presupuesto_asignado;
   $this->vlr_pago_periodico = $old_value_vlr_pago_periodico;
   $this->item_pago_periodico = $old_value_item_pago_periodico;
   $this->tiempo_entrega_mat = $old_value_tiempo_entrega_mat;
   $this->val_iva = $old_value_val_iva;
   $this->admin = $old_value_admin;
   $this->imprevistos = $old_value_imprevistos;
   $this->utilidad = $old_value_utilidad;
   $this->retegarantias = $old_value_retegarantias;
   $this->tiempo_meses = $old_value_tiempo_meses;

   $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_comando;
   $_SESSION['scriptcase']['sc_sql_ult_conexao'] = '';
   if ($nm_comando != "" && $rs = $this->Db->Execute($nm_comando))
   {
       while (!$rs->EOF) 
       { 
              $nmgp_def_dados .= $rs->fields[1] . "?#?" ; 
              $nmgp_def_dados .= $rs->fields[0] . "?#?N?@?" ; 
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos']['Lookup_gestor_contrato'][] = $rs->fields[0];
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
   $gestor_contrato_look = ""; 
   $todox = str_replace("?#?@?#?", "?#?@ ?#?", trim($nmgp_def_dados)) ; 
   $todo  = explode("?@?", $todox) ; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->gestor_contrato_1))
          {
              foreach ($this->gestor_contrato_1 as $tmp_gestor_contrato)
              {
                  if (trim($tmp_gestor_contrato) === trim($cadaselect[1])) { $gestor_contrato_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->gestor_contrato) === trim($cadaselect[1])) { $gestor_contrato_look .= $cadaselect[0]; } 
          $x++; 
   }

?>
<input type="hidden" name="gestor_contrato" value="<?php echo $this->form_encode_input($gestor_contrato) . "\">" . $gestor_contrato_look . ""; ?>
<?php } else { ?>
<?php
   $todo = $this->Form_lookup_gestor_contrato();
   $x = 0 ; 
   $gestor_contrato_look = ""; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->gestor_contrato_1))
          {
              foreach ($this->gestor_contrato_1 as $tmp_gestor_contrato)
              {
                  if (trim($tmp_gestor_contrato) === trim($cadaselect[1])) { $gestor_contrato_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->gestor_contrato) === trim($cadaselect[1])) { $gestor_contrato_look .= $cadaselect[0]; } 
          $x++; 
   }
          if (empty($gestor_contrato_look))
          {
              $gestor_contrato_look = $this->gestor_contrato;
          }
   $x = 0; 
   echo "<span id=\"id_read_on_gestor_contrato\" class=\"css_gestor_contrato_line\" style=\"" .  $sStyleReadLab_gestor_contrato . "\">" . $this->form_format_readonly("gestor_contrato", $this->form_encode_input($gestor_contrato_look)) . "</span><span id=\"id_read_off_gestor_contrato\" class=\"css_read_off_gestor_contrato" . $this->classes_100perc_fields['span_input'] . "\" style=\"white-space: nowrap; " . $sStyleReadInp_gestor_contrato . "\">";
   echo " <span id=\"idAjaxSelect_gestor_contrato\" class=\"" . $this->classes_100perc_fields['span_select'] . "\"><select class=\"sc-js-input scFormObjectOdd css_gestor_contrato_obj" . $this->classes_100perc_fields['input'] . "\" style=\"\" id=\"id_sc_field_gestor_contrato\" name=\"gestor_contrato\" size=\"1\" alt=\"{type: 'select', enterTab: false}\">" ; 
   echo "\r" ; 
   $_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos']['Lookup_gestor_contrato'][] = ''; 
   echo "  <option value=\"\">" . str_replace("<", "&lt;"," ") . "</option>" ; 
   while (!empty($todo[$x]) && !$nm_nao_carga) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          echo "  <option value=\"$cadaselect[1]\"" ; 
          if (trim($this->gestor_contrato) === trim($cadaselect[1])) 
          {
              echo " selected" ; 
          }
          if (strtoupper($cadaselect[2]) == "S") 
          {
              if (empty($this->gestor_contrato)) 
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
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_gestor_contrato_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_gestor_contrato_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php $sStyleHidden_contratante_dumb = ('' == $sStyleHidden_contratante) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_contratante_dumb" style="<?php echo $sStyleHidden_contratante_dumb; ?>"></TD>
<?php $sStyleHidden_sede_dumb = ('' == $sStyleHidden_sede) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_sede_dumb" style="<?php echo $sStyleHidden_sede_dumb; ?>"></TD>
<?php $sStyleHidden_gestor_contrato_dumb = ('' == $sStyleHidden_gestor_contrato) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_gestor_contrato_dumb" style="<?php echo $sStyleHidden_gestor_contrato_dumb; ?>"></TD>
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['valor_facturado']))
    {
        $this->nm_new_label['valor_facturado'] = "Valor Facturado";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $valor_facturado = $this->valor_facturado;
   $sStyleHidden_valor_facturado = '';
   if (isset($this->nmgp_cmp_hidden['valor_facturado']) && $this->nmgp_cmp_hidden['valor_facturado'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['valor_facturado']);
       $sStyleHidden_valor_facturado = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_valor_facturado = 'display: none;';
   $sStyleReadInp_valor_facturado = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['valor_facturado']) && $this->nmgp_cmp_readonly['valor_facturado'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['valor_facturado']);
       $sStyleReadLab_valor_facturado = '';
       $sStyleReadInp_valor_facturado = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['valor_facturado']) && $this->nmgp_cmp_hidden['valor_facturado'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="valor_facturado" value="<?php echo $this->form_encode_input($valor_facturado) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_valor_facturado_line" id="hidden_field_data_valor_facturado" style="<?php echo $sStyleHidden_valor_facturado; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_valor_facturado_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_valor_facturado_label" style=""><span id="id_label_valor_facturado"><?php echo $this->nm_new_label['valor_facturado']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["valor_facturado"]) &&  $this->nmgp_cmp_readonly["valor_facturado"] == "on") { 

 ?>
<input type="hidden" name="valor_facturado" value="<?php echo $this->form_encode_input($valor_facturado) . "\">" . $valor_facturado . ""; ?>
<?php } else { ?>
<span id="id_read_on_valor_facturado" class="sc-ui-readonly-valor_facturado css_valor_facturado_line" style="<?php echo $sStyleReadLab_valor_facturado; ?>"><?php echo $this->form_format_readonly("valor_facturado", $this->form_encode_input($this->valor_facturado)); ?></span><span id="id_read_off_valor_facturado" class="css_read_off_valor_facturado<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_valor_facturado; ?>">
 <input class="sc-js-input scFormObjectOdd css_valor_facturado_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_valor_facturado" type=text name="valor_facturado" value="<?php echo $this->form_encode_input($valor_facturado) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=20"; } ?> alt="{datatype: 'decimal', maxLength: 20, precision: 2, decimalSep: '<?php echo str_replace("'", "\'", $this->field_config['valor_facturado']['symbol_dec']); ?>', thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['valor_facturado']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['valor_facturado']['symbol_fmt']; ?>, manualDecimals: false, allowNegative: false, onlyNegative: false, negativePos: <?php echo (4 == $this->field_config['valor_facturado']['format_neg'] ? "'suffix'" : "'prefix'") ?>, alignment: 'left', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_valor_facturado_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_valor_facturado_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>

   <?php
    if (!isset($this->nm_new_label['titulo']))
    {
        $this->nm_new_label['titulo'] = "Titulo";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $titulo = $this->titulo;
   $sStyleHidden_titulo = '';
   if (isset($this->nmgp_cmp_hidden['titulo']) && $this->nmgp_cmp_hidden['titulo'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['titulo']);
       $sStyleHidden_titulo = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_titulo = 'display: none;';
   $sStyleReadInp_titulo = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['titulo']) && $this->nmgp_cmp_readonly['titulo'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['titulo']);
       $sStyleReadLab_titulo = '';
       $sStyleReadInp_titulo = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['titulo']) && $this->nmgp_cmp_hidden['titulo'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="titulo" value="<?php echo $this->form_encode_input($titulo) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_titulo_line" id="hidden_field_data_titulo" style="<?php echo $sStyleHidden_titulo; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_titulo_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_titulo_label" style=""><span id="id_label_titulo"><?php echo $this->nm_new_label['titulo']; ?></span><?php if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos']['php_cmp_required']['titulo']) || $_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos']['php_cmp_required']['titulo'] == "on") { ?> <span class="scFormRequiredOdd">*</span> <?php }?></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["titulo"]) &&  $this->nmgp_cmp_readonly["titulo"] == "on") { 

 ?>
<input type="hidden" name="titulo" value="<?php echo $this->form_encode_input($titulo) . "\">" . $titulo . ""; ?>
<?php } else { ?>
<span id="id_read_on_titulo" class="sc-ui-readonly-titulo css_titulo_line" style="<?php echo $sStyleReadLab_titulo; ?>"><?php echo $this->form_format_readonly("titulo", $this->form_encode_input($this->titulo)); ?></span><span id="id_read_off_titulo" class="css_read_off_titulo<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_titulo; ?>">
 <input class="sc-js-input scFormObjectOdd css_titulo_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_titulo" type=text name="titulo" value="<?php echo $this->form_encode_input($titulo) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=50"; } ?> maxlength=255 alt="{datatype: 'text', maxLength: 255, allowedChars: '<?php echo $this->allowedCharsCharset("") ?>', lettersCase: '', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_titulo_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_titulo_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>

   <?php
   if (!isset($this->nm_new_label['activar']))
   {
       $this->nm_new_label['activar'] = "Desactivar Contrato";
   }
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $activar = $this->activar;
   $sStyleHidden_activar = '';
   if (isset($this->nmgp_cmp_hidden['activar']) && $this->nmgp_cmp_hidden['activar'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['activar']);
       $sStyleHidden_activar = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_activar = 'display: none;';
   $sStyleReadInp_activar = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['activar']) && $this->nmgp_cmp_readonly['activar'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['activar']);
       $sStyleReadLab_activar = '';
       $sStyleReadInp_activar = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['activar']) && $this->nmgp_cmp_hidden['activar'] == 'off') { $sc_hidden_yes++; ?>
<input type=hidden name="activar" value="<?php echo $this->form_encode_input($this->activar) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>
<?php 
  if ($this->nmgp_opcao != "recarga") 
  {
      $this->activar_1 = explode(";", trim($this->activar));
  } 
  else
  {
      if (empty($this->activar))
      {
          $this->activar_1= array(); 
      } 
      else
      {
          $this->activar_1= $this->activar; 
          $this->activar= ""; 
          foreach ($this->activar_1 as $cada_activar)
          {
             if (!empty($activar))
             {
                 $this->activar.= ";"; 
             } 
             $this->activar.= $cada_activar; 
          } 
      } 
  } 
?> 

    <TD class="scFormDataOdd css_activar_line" id="hidden_field_data_activar" style="<?php echo $sStyleHidden_activar; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_activar_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_activar_label" style=""><span id="id_label_activar"><?php echo $this->nm_new_label['activar']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["activar"]) &&  $this->nmgp_cmp_readonly["activar"] == "on") { 

$activar_look = "";
 if (in_array("1", $this->activar_1))  { $activar_look .= "<br />";} 
?>
<input type="hidden" name="activar" value="<?php echo $this->form_encode_input($activar) . "\">" . $activar_look . ""; ?>
<?php } else { ?>

<?php

$activar_look = "";
 if (in_array("1", $this->activar_1))  { $activar_look .= "<br />";} 
?>
<span id="id_read_on_activar" class="css_activar_line" style="<?php echo $sStyleReadLab_activar; ?>"><?php echo $this->form_format_readonly("activar", $this->form_encode_input($activar_look)); ?></span><span id="id_read_off_activar" class="css_read_off_activar css_activar_line" style="<?php echo $sStyleReadInp_activar; ?>"><?php echo "<div id=\"idAjaxCheckbox_activar\" style=\"display: inline-block\" class=\"css_activar_line\">\r\n"; ?><TABLE cellspacing=0 cellpadding=0 border=0><TR>
  <TD class="scFormDataFontOdd css_activar_line"><?php $tempOptionId = "id-opt-activar" . $sc_seq_vert . "-1"; ?>
 <div class="sc switch">
 <input type=checkbox id="<?php echo $tempOptionId ?>" class="sc-ui-checkbox-activar sc-ui-checkbox-activar" name="activar[]" value="1"
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos']['Lookup_activar'][] = '1'; ?>
<?php  if (in_array("1", $this->activar_1))  { echo " checked" ;} ?> onClick="" ><span></span>
<label for="<?php echo $tempOptionId ?>"></label> </div>
</TD>
</TR></TABLE>
<?php echo "</div>\r\n"; ?></span><?php  }?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_activar_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_activar_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 






<?php $sStyleHidden_valor_facturado_dumb = ('' == $sStyleHidden_valor_facturado) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_valor_facturado_dumb" style="<?php echo $sStyleHidden_valor_facturado_dumb; ?>"></TD>
<?php $sStyleHidden_titulo_dumb = ('' == $sStyleHidden_titulo) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_titulo_dumb" style="<?php echo $sStyleHidden_titulo_dumb; ?>"></TD>
<?php $sStyleHidden_activar_dumb = ('' == $sStyleHidden_activar) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_activar_dumb" style="<?php echo $sStyleHidden_activar_dumb; ?>"></TD>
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
       <TD align="" valign="" class="scFormBlockFont" style="color: #FFFFFF"><?php if ('' != $this->Ini->Block_img_exp && '' != $this->Ini->Block_img_col && !$this->Ini->Export_img_zip) { echo "<table style=\"border-collapse: collapse; height: 100%; width: 100%\"><tr><td style=\"vertical-align: middle; border-width: 0px; padding: 0px 2px 0px 0px\"><img id=\"SC_blk_pdf1\" src=\"" . $this->Ini->path_icones . "/" . $this->Ini->Block_img_col . "\" style=\"border: 0px; float: left\" class=\"sc-ui-block-control\"></td><td style=\"border-width: 0px; padding: 0px; width: 100%;color: #FFFFFF; \" class=\"scFormBlockAlign\">"; } ?>INFORMACIÓN DEL CONTRATO<?php if ('' != $this->Ini->Block_img_exp && '' != $this->Ini->Block_img_col && !$this->Ini->Export_img_zip) { echo "</td></tr></table>"; } ?></TD>
       
      </TR>
     </TABLE>
    </TD>




   </tr>
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['objeto']))
    {
        $this->nm_new_label['objeto'] = "Objeto";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $objeto = $this->objeto;
   $sStyleHidden_objeto = '';
   if (isset($this->nmgp_cmp_hidden['objeto']) && $this->nmgp_cmp_hidden['objeto'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['objeto']);
       $sStyleHidden_objeto = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_objeto = 'display: none;';
   $sStyleReadInp_objeto = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['objeto']) && $this->nmgp_cmp_readonly['objeto'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['objeto']);
       $sStyleReadLab_objeto = '';
       $sStyleReadInp_objeto = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['objeto']) && $this->nmgp_cmp_hidden['objeto'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="objeto" value="<?php echo $this->form_encode_input($objeto) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_objeto_line" id="hidden_field_data_objeto" style="<?php echo $sStyleHidden_objeto; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_objeto_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_objeto_label" style=""><span id="id_label_objeto"><?php echo $this->nm_new_label['objeto']; ?></span><?php if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos']['php_cmp_required']['objeto']) || $_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos']['php_cmp_required']['objeto'] == "on") { ?> <span class="scFormRequiredOdd">*</span> <?php }?></span><br>
<?php
$objeto_val = str_replace('<br />', '__SC_BREAK_LINE__', nl2br($objeto));

?>

<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["objeto"]) &&  $this->nmgp_cmp_readonly["objeto"] == "on") { 

 ?>
<input type="hidden" name="objeto" value="<?php echo $this->form_encode_input($objeto) . "\">" . $objeto_val . ""; ?>
<?php } else { ?>
<span id="id_read_on_objeto" class="sc-ui-readonly-objeto css_objeto_line" style="<?php echo $sStyleReadLab_objeto; ?>"><?php echo $this->form_format_readonly("objeto", $this->form_encode_input($objeto_val)); ?></span><span id="id_read_off_objeto" class="css_read_off_objeto<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_objeto; ?>">
 <textarea class="sc-js-input scFormObjectOdd css_objeto_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="white-space: pre-wrap;" name="objeto" id="id_sc_field_objeto" rows="2" cols="50"
 alt="{datatype: 'text', maxLength: 32767, allowedChars: '<?php echo $this->allowedCharsCharset("") ?>', lettersCase: '', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" >
<?php echo $objeto; ?>
</textarea>
</span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_objeto_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_objeto_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>

   <?php
    if (!isset($this->nm_new_label['fecha_inicio']))
    {
        $this->nm_new_label['fecha_inicio'] = "Fecha Inicio";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $fecha_inicio = $this->fecha_inicio;
   $sStyleHidden_fecha_inicio = '';
   if (isset($this->nmgp_cmp_hidden['fecha_inicio']) && $this->nmgp_cmp_hidden['fecha_inicio'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['fecha_inicio']);
       $sStyleHidden_fecha_inicio = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_fecha_inicio = 'display: none;';
   $sStyleReadInp_fecha_inicio = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['fecha_inicio']) && $this->nmgp_cmp_readonly['fecha_inicio'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['fecha_inicio']);
       $sStyleReadLab_fecha_inicio = '';
       $sStyleReadInp_fecha_inicio = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['fecha_inicio']) && $this->nmgp_cmp_hidden['fecha_inicio'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="fecha_inicio" value="<?php echo $this->form_encode_input($fecha_inicio) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_fecha_inicio_line" id="hidden_field_data_fecha_inicio" style="<?php echo $sStyleHidden_fecha_inicio; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_fecha_inicio_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_fecha_inicio_label" style=""><span id="id_label_fecha_inicio"><?php echo $this->nm_new_label['fecha_inicio']; ?></span><?php if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos']['php_cmp_required']['fecha_inicio']) || $_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos']['php_cmp_required']['fecha_inicio'] == "on") { ?> <span class="scFormRequiredOdd">*</span> <?php }?></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["fecha_inicio"]) &&  $this->nmgp_cmp_readonly["fecha_inicio"] == "on") { 

 ?>
<input type="hidden" name="fecha_inicio" value="<?php echo $this->form_encode_input($fecha_inicio) . "\">" . $fecha_inicio . ""; ?>
<?php } else { ?>
<span id="id_read_on_fecha_inicio" class="sc-ui-readonly-fecha_inicio css_fecha_inicio_line" style="<?php echo $sStyleReadLab_fecha_inicio; ?>"><?php echo $this->form_format_readonly("fecha_inicio", $this->form_encode_input($fecha_inicio)); ?></span><span id="id_read_off_fecha_inicio" class="css_read_off_fecha_inicio<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_fecha_inicio; ?>"><?php
$tmp_form_data = $this->field_config['fecha_inicio']['date_format'];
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

 <input class="sc-js-input scFormObjectOdd css_fecha_inicio_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_fecha_inicio" type=text name="fecha_inicio" value="<?php echo $this->form_encode_input($fecha_inicio) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=10"; } ?> alt="{datatype: 'date', dateSep: '<?php echo $this->field_config['fecha_inicio']['date_sep']; ?>', dateFormat: '<?php echo $this->field_config['fecha_inicio']['date_format']; ?>', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span>
</span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_fecha_inicio_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_fecha_inicio_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>

   <?php
    if (!isset($this->nm_new_label['fecha_final']))
    {
        $this->nm_new_label['fecha_final'] = "Fecha Final";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $fecha_final = $this->fecha_final;
   $sStyleHidden_fecha_final = '';
   if (isset($this->nmgp_cmp_hidden['fecha_final']) && $this->nmgp_cmp_hidden['fecha_final'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['fecha_final']);
       $sStyleHidden_fecha_final = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_fecha_final = 'display: none;';
   $sStyleReadInp_fecha_final = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['fecha_final']) && $this->nmgp_cmp_readonly['fecha_final'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['fecha_final']);
       $sStyleReadLab_fecha_final = '';
       $sStyleReadInp_fecha_final = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['fecha_final']) && $this->nmgp_cmp_hidden['fecha_final'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="fecha_final" value="<?php echo $this->form_encode_input($fecha_final) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_fecha_final_line" id="hidden_field_data_fecha_final" style="<?php echo $sStyleHidden_fecha_final; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_fecha_final_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_fecha_final_label" style=""><span id="id_label_fecha_final"><?php echo $this->nm_new_label['fecha_final']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["fecha_final"]) &&  $this->nmgp_cmp_readonly["fecha_final"] == "on") { 

 ?>
<input type="hidden" name="fecha_final" value="<?php echo $this->form_encode_input($fecha_final) . "\">" . $fecha_final . ""; ?>
<?php } else { ?>
<span id="id_read_on_fecha_final" class="sc-ui-readonly-fecha_final css_fecha_final_line" style="<?php echo $sStyleReadLab_fecha_final; ?>"><?php echo $this->form_format_readonly("fecha_final", $this->form_encode_input($fecha_final)); ?></span><span id="id_read_off_fecha_final" class="css_read_off_fecha_final<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_fecha_final; ?>"><?php
$tmp_form_data = $this->field_config['fecha_final']['date_format'];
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

 <input class="sc-js-input scFormObjectOdd css_fecha_final_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_fecha_final" type=text name="fecha_final" value="<?php echo $this->form_encode_input($fecha_final) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=10"; } ?> alt="{datatype: 'date', dateSep: '<?php echo $this->field_config['fecha_final']['date_sep']; ?>', dateFormat: '<?php echo $this->field_config['fecha_final']['date_format']; ?>', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span>
</span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_fecha_final_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_fecha_final_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php $sStyleHidden_objeto_dumb = ('' == $sStyleHidden_objeto) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_objeto_dumb" style="<?php echo $sStyleHidden_objeto_dumb; ?>"></TD>
<?php $sStyleHidden_fecha_inicio_dumb = ('' == $sStyleHidden_fecha_inicio) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_fecha_inicio_dumb" style="<?php echo $sStyleHidden_fecha_inicio_dumb; ?>"></TD>
<?php $sStyleHidden_fecha_final_dumb = ('' == $sStyleHidden_fecha_final) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_fecha_final_dumb" style="<?php echo $sStyleHidden_fecha_final_dumb; ?>"></TD>
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['presupuesto_asignado']))
    {
        $this->nm_new_label['presupuesto_asignado'] = "Monto del Contrato";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $presupuesto_asignado = $this->presupuesto_asignado;
   $sStyleHidden_presupuesto_asignado = '';
   if (isset($this->nmgp_cmp_hidden['presupuesto_asignado']) && $this->nmgp_cmp_hidden['presupuesto_asignado'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['presupuesto_asignado']);
       $sStyleHidden_presupuesto_asignado = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_presupuesto_asignado = 'display: none;';
   $sStyleReadInp_presupuesto_asignado = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['presupuesto_asignado']) && $this->nmgp_cmp_readonly['presupuesto_asignado'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['presupuesto_asignado']);
       $sStyleReadLab_presupuesto_asignado = '';
       $sStyleReadInp_presupuesto_asignado = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['presupuesto_asignado']) && $this->nmgp_cmp_hidden['presupuesto_asignado'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="presupuesto_asignado" value="<?php echo $this->form_encode_input($presupuesto_asignado) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_presupuesto_asignado_line" id="hidden_field_data_presupuesto_asignado" style="<?php echo $sStyleHidden_presupuesto_asignado; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_presupuesto_asignado_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_presupuesto_asignado_label" style=""><span id="id_label_presupuesto_asignado"><?php echo $this->nm_new_label['presupuesto_asignado']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["presupuesto_asignado"]) &&  $this->nmgp_cmp_readonly["presupuesto_asignado"] == "on") { 

 ?>
<input type="hidden" name="presupuesto_asignado" value="<?php echo $this->form_encode_input($presupuesto_asignado) . "\">" . $presupuesto_asignado . ""; ?>
<?php } else { ?>
<span id="id_read_on_presupuesto_asignado" class="sc-ui-readonly-presupuesto_asignado css_presupuesto_asignado_line" style="<?php echo $sStyleReadLab_presupuesto_asignado; ?>"><?php echo $this->form_format_readonly("presupuesto_asignado", $this->form_encode_input($this->presupuesto_asignado)); ?></span><span id="id_read_off_presupuesto_asignado" class="css_read_off_presupuesto_asignado<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_presupuesto_asignado; ?>">
 <input class="sc-js-input scFormObjectOdd css_presupuesto_asignado_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_presupuesto_asignado" type=text name="presupuesto_asignado" value="<?php echo $this->form_encode_input($presupuesto_asignado) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=20"; } ?> alt="{datatype: 'currency', currencySymbol: '<?php echo $this->field_config['presupuesto_asignado']['symbol_mon']; ?>', currencyPosition: '<?php echo ((1 == $this->field_config['presupuesto_asignado']['format_pos'] || 3 == $this->field_config['presupuesto_asignado']['format_pos']) ? 'left' : 'right'); ?>', maxLength: 20, precision: 2, decimalSep: '<?php echo str_replace("'", "\'", $this->field_config['presupuesto_asignado']['symbol_dec']); ?>', thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['presupuesto_asignado']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['presupuesto_asignado']['symbol_fmt']; ?>, manualDecimals: true, allowNegative: false, onlyNegative: false, negativePos: <?php echo (4 == $this->field_config['presupuesto_asignado']['format_neg'] ? "'suffix'" : "'prefix'") ?>, alignment: 'left', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_presupuesto_asignado_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_presupuesto_asignado_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>

   <?php
    if (!isset($this->nm_new_label['vlr_pago_periodico']))
    {
        $this->nm_new_label['vlr_pago_periodico'] = "Valor pago periodico";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $vlr_pago_periodico = $this->vlr_pago_periodico;
   $sStyleHidden_vlr_pago_periodico = '';
   if (isset($this->nmgp_cmp_hidden['vlr_pago_periodico']) && $this->nmgp_cmp_hidden['vlr_pago_periodico'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['vlr_pago_periodico']);
       $sStyleHidden_vlr_pago_periodico = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_vlr_pago_periodico = 'display: none;';
   $sStyleReadInp_vlr_pago_periodico = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['vlr_pago_periodico']) && $this->nmgp_cmp_readonly['vlr_pago_periodico'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['vlr_pago_periodico']);
       $sStyleReadLab_vlr_pago_periodico = '';
       $sStyleReadInp_vlr_pago_periodico = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['vlr_pago_periodico']) && $this->nmgp_cmp_hidden['vlr_pago_periodico'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="vlr_pago_periodico" value="<?php echo $this->form_encode_input($vlr_pago_periodico) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_vlr_pago_periodico_line" id="hidden_field_data_vlr_pago_periodico" style="<?php echo $sStyleHidden_vlr_pago_periodico; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_vlr_pago_periodico_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_vlr_pago_periodico_label" style=""><span id="id_label_vlr_pago_periodico"><?php echo $this->nm_new_label['vlr_pago_periodico']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["vlr_pago_periodico"]) &&  $this->nmgp_cmp_readonly["vlr_pago_periodico"] == "on") { 

 ?>
<input type="hidden" name="vlr_pago_periodico" value="<?php echo $this->form_encode_input($vlr_pago_periodico) . "\">" . $vlr_pago_periodico . ""; ?>
<?php } else { ?>
<span id="id_read_on_vlr_pago_periodico" class="sc-ui-readonly-vlr_pago_periodico css_vlr_pago_periodico_line" style="<?php echo $sStyleReadLab_vlr_pago_periodico; ?>"><?php echo $this->form_format_readonly("vlr_pago_periodico", $this->form_encode_input($this->vlr_pago_periodico)); ?></span><span id="id_read_off_vlr_pago_periodico" class="css_read_off_vlr_pago_periodico<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_vlr_pago_periodico; ?>">
 <input class="sc-js-input scFormObjectOdd css_vlr_pago_periodico_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_vlr_pago_periodico" type=text name="vlr_pago_periodico" value="<?php echo $this->form_encode_input($vlr_pago_periodico) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=20"; } ?> alt="{datatype: 'decimal', maxLength: 20, precision: 2, decimalSep: '<?php echo str_replace("'", "\'", $this->field_config['vlr_pago_periodico']['symbol_dec']); ?>', thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['vlr_pago_periodico']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['vlr_pago_periodico']['symbol_fmt']; ?>, manualDecimals: true, allowNegative: false, onlyNegative: false, negativePos: <?php echo (4 == $this->field_config['vlr_pago_periodico']['format_neg'] ? "'suffix'" : "'prefix'") ?>, alignment: 'left', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_vlr_pago_periodico_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_vlr_pago_periodico_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>

   <?php
   if (!isset($this->nm_new_label['periodicidad_pago']))
   {
       $this->nm_new_label['periodicidad_pago'] = "Periodicidad de pago";
   }
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $periodicidad_pago = $this->periodicidad_pago;
   $sStyleHidden_periodicidad_pago = '';
   if (isset($this->nmgp_cmp_hidden['periodicidad_pago']) && $this->nmgp_cmp_hidden['periodicidad_pago'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['periodicidad_pago']);
       $sStyleHidden_periodicidad_pago = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_periodicidad_pago = 'display: none;';
   $sStyleReadInp_periodicidad_pago = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['periodicidad_pago']) && $this->nmgp_cmp_readonly['periodicidad_pago'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['periodicidad_pago']);
       $sStyleReadLab_periodicidad_pago = '';
       $sStyleReadInp_periodicidad_pago = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['periodicidad_pago']) && $this->nmgp_cmp_hidden['periodicidad_pago'] == 'off') { $sc_hidden_yes++; ?>
<input type=hidden name="periodicidad_pago" value="<?php echo $this->form_encode_input($this->periodicidad_pago) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_periodicidad_pago_line" id="hidden_field_data_periodicidad_pago" style="<?php echo $sStyleHidden_periodicidad_pago; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_periodicidad_pago_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_periodicidad_pago_label" style=""><span id="id_label_periodicidad_pago"><?php echo $this->nm_new_label['periodicidad_pago']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["periodicidad_pago"]) &&  $this->nmgp_cmp_readonly["periodicidad_pago"] == "on") { 

$periodicidad_pago_look = "";
 if ($this->periodicidad_pago == "1") { $periodicidad_pago_look .= "Diario" ;} 
 if ($this->periodicidad_pago == "2") { $periodicidad_pago_look .= "Semanal" ;} 
 if ($this->periodicidad_pago == "3") { $periodicidad_pago_look .= "Quincenal" ;} 
 if ($this->periodicidad_pago == "4") { $periodicidad_pago_look .= "Mensual" ;} 
 if ($this->periodicidad_pago == "5") { $periodicidad_pago_look .= "Bimensual" ;} 
 if ($this->periodicidad_pago == "6") { $periodicidad_pago_look .= "Semestral" ;} 
 if ($this->periodicidad_pago == "7") { $periodicidad_pago_look .= "Anual" ;} 
 if (empty($periodicidad_pago_look)) { $periodicidad_pago_look = $this->periodicidad_pago; }
?>
<input type="hidden" name="periodicidad_pago" value="<?php echo $this->form_encode_input($periodicidad_pago) . "\">" . $periodicidad_pago_look . ""; ?>
<?php } else { ?>
<?php

$periodicidad_pago_look = "";
 if ($this->periodicidad_pago == "1") { $periodicidad_pago_look .= "Diario" ;} 
 if ($this->periodicidad_pago == "2") { $periodicidad_pago_look .= "Semanal" ;} 
 if ($this->periodicidad_pago == "3") { $periodicidad_pago_look .= "Quincenal" ;} 
 if ($this->periodicidad_pago == "4") { $periodicidad_pago_look .= "Mensual" ;} 
 if ($this->periodicidad_pago == "5") { $periodicidad_pago_look .= "Bimensual" ;} 
 if ($this->periodicidad_pago == "6") { $periodicidad_pago_look .= "Semestral" ;} 
 if ($this->periodicidad_pago == "7") { $periodicidad_pago_look .= "Anual" ;} 
 if (empty($periodicidad_pago_look)) { $periodicidad_pago_look = $this->periodicidad_pago; }
?>
<span id="id_read_on_periodicidad_pago" class="css_periodicidad_pago_line"  style="<?php echo $sStyleReadLab_periodicidad_pago; ?>"><?php echo $this->form_format_readonly("periodicidad_pago", $this->form_encode_input($periodicidad_pago_look)); ?></span><span id="id_read_off_periodicidad_pago" class="css_read_off_periodicidad_pago<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap; <?php echo $sStyleReadInp_periodicidad_pago; ?>">
 <span id="idAjaxSelect_periodicidad_pago" class="<?php echo $this->classes_100perc_fields['span_select'] ?>"><select class="sc-js-input scFormObjectOdd css_periodicidad_pago_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_periodicidad_pago" name="periodicidad_pago" size="1" alt="{type: 'select', enterTab: false}">
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos']['Lookup_periodicidad_pago'][] = '0'; ?>
 <option value="0">Elija una opción</option>
 <option  value="1" <?php  if ($this->periodicidad_pago == "1") { echo " selected" ;} ?>>Diario</option>
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos']['Lookup_periodicidad_pago'][] = '1'; ?>
 <option  value="2" <?php  if ($this->periodicidad_pago == "2") { echo " selected" ;} ?>>Semanal</option>
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos']['Lookup_periodicidad_pago'][] = '2'; ?>
 <option  value="3" <?php  if ($this->periodicidad_pago == "3") { echo " selected" ;} ?>>Quincenal</option>
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos']['Lookup_periodicidad_pago'][] = '3'; ?>
 <option  value="4" <?php  if ($this->periodicidad_pago == "4") { echo " selected" ;} ?>>Mensual</option>
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos']['Lookup_periodicidad_pago'][] = '4'; ?>
 <option  value="5" <?php  if ($this->periodicidad_pago == "5") { echo " selected" ;} ?>>Bimensual</option>
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos']['Lookup_periodicidad_pago'][] = '5'; ?>
 <option  value="6" <?php  if ($this->periodicidad_pago == "6") { echo " selected" ;} ?>>Semestral</option>
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos']['Lookup_periodicidad_pago'][] = '6'; ?>
 <option  value="7" <?php  if ($this->periodicidad_pago == "7") { echo " selected" ;} ?>>Anual</option>
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos']['Lookup_periodicidad_pago'][] = '7'; ?>
 </select></span>
</span><?php  }?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_periodicidad_pago_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_periodicidad_pago_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php $sStyleHidden_presupuesto_asignado_dumb = ('' == $sStyleHidden_presupuesto_asignado) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_presupuesto_asignado_dumb" style="<?php echo $sStyleHidden_presupuesto_asignado_dumb; ?>"></TD>
<?php $sStyleHidden_vlr_pago_periodico_dumb = ('' == $sStyleHidden_vlr_pago_periodico) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_vlr_pago_periodico_dumb" style="<?php echo $sStyleHidden_vlr_pago_periodico_dumb; ?>"></TD>
<?php $sStyleHidden_periodicidad_pago_dumb = ('' == $sStyleHidden_periodicidad_pago) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_periodicidad_pago_dumb" style="<?php echo $sStyleHidden_periodicidad_pago_dumb; ?>"></TD>
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['item_pago_periodico']))
    {
        $this->nm_new_label['item_pago_periodico'] = "Item Pago Periodico";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $item_pago_periodico = $this->item_pago_periodico;
   $sStyleHidden_item_pago_periodico = '';
   if (isset($this->nmgp_cmp_hidden['item_pago_periodico']) && $this->nmgp_cmp_hidden['item_pago_periodico'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['item_pago_periodico']);
       $sStyleHidden_item_pago_periodico = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_item_pago_periodico = 'display: none;';
   $sStyleReadInp_item_pago_periodico = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['item_pago_periodico']) && $this->nmgp_cmp_readonly['item_pago_periodico'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['item_pago_periodico']);
       $sStyleReadLab_item_pago_periodico = '';
       $sStyleReadInp_item_pago_periodico = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['item_pago_periodico']) && $this->nmgp_cmp_hidden['item_pago_periodico'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="item_pago_periodico" value="<?php echo $this->form_encode_input($item_pago_periodico) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_item_pago_periodico_line" id="hidden_field_data_item_pago_periodico" style="<?php echo $sStyleHidden_item_pago_periodico; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_item_pago_periodico_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_item_pago_periodico_label" style=""><span id="id_label_item_pago_periodico"><?php echo $this->nm_new_label['item_pago_periodico']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["item_pago_periodico"]) &&  $this->nmgp_cmp_readonly["item_pago_periodico"] == "on") { 

 ?>
<input type="hidden" name="item_pago_periodico" value="<?php echo $this->form_encode_input($item_pago_periodico) . "\">" . $item_pago_periodico . ""; ?>
<?php } else { ?>

<?php
$aRecData['item_pago_periodico'] = $this->item_pago_periodico;
$aLookup = array();
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos']['Lookup_item_pago_periodico']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos']['Lookup_item_pago_periodico'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos']['Lookup_item_pago_periodico']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos']['Lookup_item_pago_periodico'] = array(); 
    }

   $old_value_fecha_asignacion = $this->fecha_asignacion;
   $old_value_contratante = $this->contratante;
   $old_value_valor_facturado = $this->valor_facturado;
   $old_value_fecha_inicio = $this->fecha_inicio;
   $old_value_fecha_final = $this->fecha_final;
   $old_value_presupuesto_asignado = $this->presupuesto_asignado;
   $old_value_vlr_pago_periodico = $this->vlr_pago_periodico;
   $old_value_item_pago_periodico = $this->item_pago_periodico;
   $old_value_tiempo_entrega_mat = $this->tiempo_entrega_mat;
   $old_value_val_iva = $this->val_iva;
   $old_value_admin = $this->admin;
   $old_value_imprevistos = $this->imprevistos;
   $old_value_utilidad = $this->utilidad;
   $old_value_retegarantias = $this->retegarantias;
   $old_value_tiempo_meses = $this->tiempo_meses;
   $this->nm_tira_formatacao();
   $this->nm_converte_datas(false);

   $this->nm_clear_val("item_pago_periodico");

   $unformatted_value_fecha_asignacion = $this->fecha_asignacion;
   $unformatted_value_contratante = $this->contratante;
   $unformatted_value_valor_facturado = $this->valor_facturado;
   $unformatted_value_fecha_inicio = $this->fecha_inicio;
   $unformatted_value_fecha_final = $this->fecha_final;
   $unformatted_value_presupuesto_asignado = $this->presupuesto_asignado;
   $unformatted_value_vlr_pago_periodico = $this->vlr_pago_periodico;
   $unformatted_value_item_pago_periodico = $this->item_pago_periodico;
   $unformatted_value_tiempo_entrega_mat = $this->tiempo_entrega_mat;
   $unformatted_value_val_iva = $this->val_iva;
   $unformatted_value_admin = $this->admin;
   $unformatted_value_imprevistos = $this->imprevistos;
   $unformatted_value_utilidad = $this->utilidad;
   $unformatted_value_retegarantias = $this->retegarantias;
   $unformatted_value_tiempo_meses = $this->tiempo_meses;

   $aiu_val_str = "";
   if (!empty($this->aiu))
   {
       if (is_array($this->aiu))
       {
           $Tmp_array = $this->aiu;
       }
       else
       {
           $Tmp_array = explode(";", $this->aiu);
       }
       $aiu_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $aiu_val_str)
          {
             $aiu_val_str .= ", ";
          }
          $aiu_val_str .= $Tmp_val_cmp;
       }
   }
   $renovacion_val_str = "";
   if (!empty($this->renovacion))
   {
       if (is_array($this->renovacion))
       {
           $Tmp_array = $this->renovacion;
       }
       else
       {
           $Tmp_array = explode(";", $this->renovacion);
       }
       $renovacion_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $renovacion_val_str)
          {
             $renovacion_val_str .= ", ";
          }
          $renovacion_val_str .= $Tmp_val_cmp;
       }
   }
   $crea_req_val_str = "''";
   if (!empty($this->crea_req))
   {
       if (is_array($this->crea_req))
       {
           $Tmp_array = $this->crea_req;
       }
       else
       {
           $Tmp_array = explode(",", $this->crea_req);
       }
       $crea_req_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $crea_req_val_str)
          {
             $crea_req_val_str .= ", ";
          }
          $crea_req_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $crea_ods_val_str = "''";
   if (!empty($this->crea_ods))
   {
       if (is_array($this->crea_ods))
       {
           $Tmp_array = $this->crea_ods;
       }
       else
       {
           $Tmp_array = explode(",", $this->crea_ods);
       }
       $crea_ods_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $crea_ods_val_str)
          {
             $crea_ods_val_str .= ", ";
          }
          $crea_ods_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $personal_compras_val_str = "''";
   if (!empty($this->personal_compras))
   {
       if (is_array($this->personal_compras))
       {
           $Tmp_array = $this->personal_compras;
       }
       else
       {
           $Tmp_array = explode(",", $this->personal_compras);
       }
       $personal_compras_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $personal_compras_val_str)
          {
             $personal_compras_val_str .= ", ";
          }
          $personal_compras_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $autoriza_rq_val_str = "''";
   if (!empty($this->autoriza_rq))
   {
       if (is_array($this->autoriza_rq))
       {
           $Tmp_array = $this->autoriza_rq;
       }
       else
       {
           $Tmp_array = explode(",", $this->autoriza_rq);
       }
       $autoriza_rq_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $autoriza_rq_val_str)
          {
             $autoriza_rq_val_str .= ", ";
          }
          $autoriza_rq_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $aprobadores_rq_val_str = "''";
   if (!empty($this->aprobadores_rq))
   {
       if (is_array($this->aprobadores_rq))
       {
           $Tmp_array = $this->aprobadores_rq;
       }
       else
       {
           $Tmp_array = explode(",", $this->aprobadores_rq);
       }
       $aprobadores_rq_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $aprobadores_rq_val_str)
          {
             $aprobadores_rq_val_str .= ", ";
          }
          $aprobadores_rq_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $activar_val_str = "";
   if (!empty($this->activar))
   {
       if (is_array($this->activar))
       {
           $Tmp_array = $this->activar;
       }
       else
       {
           $Tmp_array = explode(";", $this->activar);
       }
       $activar_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $activar_val_str)
          {
             $activar_val_str .= ", ";
          }
          $activar_val_str .= $Tmp_val_cmp;
       }
   }
   $personal_solicitudes_val_str = "''";
   if (!empty($this->personal_solicitudes))
   {
       if (is_array($this->personal_solicitudes))
       {
           $Tmp_array = $this->personal_solicitudes;
       }
       else
       {
           $Tmp_array = explode(",", $this->personal_solicitudes);
       }
       $personal_solicitudes_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $personal_solicitudes_val_str)
          {
             $personal_solicitudes_val_str .= ", ";
          }
          $personal_solicitudes_val_str .= "'$Tmp_val_cmp'";
       }
   }
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_sybase))
   {
       $nm_comando = "SELECT idarticulo, referencia_anter + nombre FROM articulo WHERE idarticulo = " . substr($this->Db->qstr($this->item_pago_periodico), 1, -1) . " ORDER BY referencia_anter, nombre";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mysql))
   {
       $nm_comando = "SELECT idarticulo, concat(referencia_anter, nombre) FROM articulo WHERE idarticulo = " . substr($this->Db->qstr($this->item_pago_periodico), 1, -1) . " ORDER BY referencia_anter, nombre";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))
   {
       $nm_comando = "SELECT idarticulo, referencia_anter&nombre FROM articulo WHERE idarticulo = " . substr($this->Db->qstr($this->item_pago_periodico), 1, -1) . " ORDER BY referencia_anter, nombre";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_postgres))
   {
       $nm_comando = "SELECT idarticulo, referencia_anter||nombre FROM articulo WHERE idarticulo = " . substr($this->Db->qstr($this->item_pago_periodico), 1, -1) . " ORDER BY referencia_anter, nombre";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
   {
       $nm_comando = "SELECT idarticulo, referencia_anter + nombre FROM articulo WHERE idarticulo = " . substr($this->Db->qstr($this->item_pago_periodico), 1, -1) . " ORDER BY referencia_anter, nombre";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_db2))
   {
       $nm_comando = "SELECT idarticulo, referencia_anter||nombre FROM articulo WHERE idarticulo = " . substr($this->Db->qstr($this->item_pago_periodico), 1, -1) . " ORDER BY referencia_anter, nombre";
   }
   else
   {
       $nm_comando = "SELECT idarticulo, referencia_anter||nombre FROM articulo WHERE idarticulo = " . substr($this->Db->qstr($this->item_pago_periodico), 1, -1) . " ORDER BY referencia_anter, nombre";
   }

   $this->fecha_asignacion = $old_value_fecha_asignacion;
   $this->contratante = $old_value_contratante;
   $this->valor_facturado = $old_value_valor_facturado;
   $this->fecha_inicio = $old_value_fecha_inicio;
   $this->fecha_final = $old_value_fecha_final;
   $this->presupuesto_asignado = $old_value_presupuesto_asignado;
   $this->vlr_pago_periodico = $old_value_vlr_pago_periodico;
   $this->item_pago_periodico = $old_value_item_pago_periodico;
   $this->tiempo_entrega_mat = $old_value_tiempo_entrega_mat;
   $this->val_iva = $old_value_val_iva;
   $this->admin = $old_value_admin;
   $this->imprevistos = $old_value_imprevistos;
   $this->utilidad = $old_value_utilidad;
   $this->retegarantias = $old_value_retegarantias;
   $this->tiempo_meses = $old_value_tiempo_meses;

   if ('' != $this->item_pago_periodico && '' != $this->item_pago_periodico && '' != $this->item_pago_periodico && '' != $this->item_pago_periodico && '' != $this->item_pago_periodico && '' != $this->item_pago_periodico && '' != $this->item_pago_periodico)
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
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos']['Lookup_item_pago_periodico'][] = $rs->fields[0];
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
$sAutocompValue = (isset($aLookup[0][$unformatted_value_item_pago_periodico])) ? $aLookup[0][$unformatted_value_item_pago_periodico] : $this->item_pago_periodico;
$item_pago_periodico_look = (isset($aLookup[0][$unformatted_value_item_pago_periodico])) ? $aLookup[0][$unformatted_value_item_pago_periodico] : $this->item_pago_periodico;
?>
<span id="id_read_on_item_pago_periodico" class="sc-ui-readonly-item_pago_periodico css_item_pago_periodico_line" style="<?php echo $sStyleReadLab_item_pago_periodico; ?>"><?php echo $this->form_format_readonly("item_pago_periodico", str_replace("<", "&lt;", $item_pago_periodico_look)); ?></span><span id="id_read_off_item_pago_periodico" class="css_read_off_item_pago_periodico<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_item_pago_periodico; ?>">
 <input class="sc-js-input scFormObjectOdd css_item_pago_periodico_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="display: none;" id="id_sc_field_item_pago_periodico" type=text name="item_pago_periodico" value="<?php echo $this->form_encode_input($item_pago_periodico) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=11"; } ?> style="display: none" alt="{datatype: 'integer', maxLength: 11, thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['item_pago_periodico']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['item_pago_periodico']['symbol_fmt']; ?>, allowNegative: false, onlyNegative: false, negativePos: <?php echo (4 == $this->field_config['item_pago_periodico']['format_neg'] ? "'suffix'" : "'prefix'") ?>, alignment: 'left', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" >
<?php
$aRecData['item_pago_periodico'] = $this->item_pago_periodico;
$aLookup = array();
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos']['Lookup_item_pago_periodico']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos']['Lookup_item_pago_periodico'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos']['Lookup_item_pago_periodico']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos']['Lookup_item_pago_periodico'] = array(); 
    }

   $old_value_fecha_asignacion = $this->fecha_asignacion;
   $old_value_contratante = $this->contratante;
   $old_value_valor_facturado = $this->valor_facturado;
   $old_value_fecha_inicio = $this->fecha_inicio;
   $old_value_fecha_final = $this->fecha_final;
   $old_value_presupuesto_asignado = $this->presupuesto_asignado;
   $old_value_vlr_pago_periodico = $this->vlr_pago_periodico;
   $old_value_item_pago_periodico = $this->item_pago_periodico;
   $old_value_tiempo_entrega_mat = $this->tiempo_entrega_mat;
   $old_value_val_iva = $this->val_iva;
   $old_value_admin = $this->admin;
   $old_value_imprevistos = $this->imprevistos;
   $old_value_utilidad = $this->utilidad;
   $old_value_retegarantias = $this->retegarantias;
   $old_value_tiempo_meses = $this->tiempo_meses;
   $this->nm_tira_formatacao();
   $this->nm_converte_datas(false);

   $this->nm_clear_val("item_pago_periodico");

   $unformatted_value_fecha_asignacion = $this->fecha_asignacion;
   $unformatted_value_contratante = $this->contratante;
   $unformatted_value_valor_facturado = $this->valor_facturado;
   $unformatted_value_fecha_inicio = $this->fecha_inicio;
   $unformatted_value_fecha_final = $this->fecha_final;
   $unformatted_value_presupuesto_asignado = $this->presupuesto_asignado;
   $unformatted_value_vlr_pago_periodico = $this->vlr_pago_periodico;
   $unformatted_value_item_pago_periodico = $this->item_pago_periodico;
   $unformatted_value_tiempo_entrega_mat = $this->tiempo_entrega_mat;
   $unformatted_value_val_iva = $this->val_iva;
   $unformatted_value_admin = $this->admin;
   $unformatted_value_imprevistos = $this->imprevistos;
   $unformatted_value_utilidad = $this->utilidad;
   $unformatted_value_retegarantias = $this->retegarantias;
   $unformatted_value_tiempo_meses = $this->tiempo_meses;

   $aiu_val_str = "";
   if (!empty($this->aiu))
   {
       if (is_array($this->aiu))
       {
           $Tmp_array = $this->aiu;
       }
       else
       {
           $Tmp_array = explode(";", $this->aiu);
       }
       $aiu_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $aiu_val_str)
          {
             $aiu_val_str .= ", ";
          }
          $aiu_val_str .= $Tmp_val_cmp;
       }
   }
   $renovacion_val_str = "";
   if (!empty($this->renovacion))
   {
       if (is_array($this->renovacion))
       {
           $Tmp_array = $this->renovacion;
       }
       else
       {
           $Tmp_array = explode(";", $this->renovacion);
       }
       $renovacion_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $renovacion_val_str)
          {
             $renovacion_val_str .= ", ";
          }
          $renovacion_val_str .= $Tmp_val_cmp;
       }
   }
   $crea_req_val_str = "''";
   if (!empty($this->crea_req))
   {
       if (is_array($this->crea_req))
       {
           $Tmp_array = $this->crea_req;
       }
       else
       {
           $Tmp_array = explode(",", $this->crea_req);
       }
       $crea_req_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $crea_req_val_str)
          {
             $crea_req_val_str .= ", ";
          }
          $crea_req_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $crea_ods_val_str = "''";
   if (!empty($this->crea_ods))
   {
       if (is_array($this->crea_ods))
       {
           $Tmp_array = $this->crea_ods;
       }
       else
       {
           $Tmp_array = explode(",", $this->crea_ods);
       }
       $crea_ods_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $crea_ods_val_str)
          {
             $crea_ods_val_str .= ", ";
          }
          $crea_ods_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $personal_compras_val_str = "''";
   if (!empty($this->personal_compras))
   {
       if (is_array($this->personal_compras))
       {
           $Tmp_array = $this->personal_compras;
       }
       else
       {
           $Tmp_array = explode(",", $this->personal_compras);
       }
       $personal_compras_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $personal_compras_val_str)
          {
             $personal_compras_val_str .= ", ";
          }
          $personal_compras_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $autoriza_rq_val_str = "''";
   if (!empty($this->autoriza_rq))
   {
       if (is_array($this->autoriza_rq))
       {
           $Tmp_array = $this->autoriza_rq;
       }
       else
       {
           $Tmp_array = explode(",", $this->autoriza_rq);
       }
       $autoriza_rq_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $autoriza_rq_val_str)
          {
             $autoriza_rq_val_str .= ", ";
          }
          $autoriza_rq_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $aprobadores_rq_val_str = "''";
   if (!empty($this->aprobadores_rq))
   {
       if (is_array($this->aprobadores_rq))
       {
           $Tmp_array = $this->aprobadores_rq;
       }
       else
       {
           $Tmp_array = explode(",", $this->aprobadores_rq);
       }
       $aprobadores_rq_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $aprobadores_rq_val_str)
          {
             $aprobadores_rq_val_str .= ", ";
          }
          $aprobadores_rq_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $activar_val_str = "";
   if (!empty($this->activar))
   {
       if (is_array($this->activar))
       {
           $Tmp_array = $this->activar;
       }
       else
       {
           $Tmp_array = explode(";", $this->activar);
       }
       $activar_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $activar_val_str)
          {
             $activar_val_str .= ", ";
          }
          $activar_val_str .= $Tmp_val_cmp;
       }
   }
   $personal_solicitudes_val_str = "''";
   if (!empty($this->personal_solicitudes))
   {
       if (is_array($this->personal_solicitudes))
       {
           $Tmp_array = $this->personal_solicitudes;
       }
       else
       {
           $Tmp_array = explode(",", $this->personal_solicitudes);
       }
       $personal_solicitudes_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $personal_solicitudes_val_str)
          {
             $personal_solicitudes_val_str .= ", ";
          }
          $personal_solicitudes_val_str .= "'$Tmp_val_cmp'";
       }
   }
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_sybase))
   {
       $nm_comando = "SELECT idarticulo, referencia_anter + nombre FROM articulo WHERE idarticulo = " . substr($this->Db->qstr($this->item_pago_periodico), 1, -1) . " ORDER BY referencia_anter, nombre";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mysql))
   {
       $nm_comando = "SELECT idarticulo, concat(referencia_anter, nombre) FROM articulo WHERE idarticulo = " . substr($this->Db->qstr($this->item_pago_periodico), 1, -1) . " ORDER BY referencia_anter, nombre";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))
   {
       $nm_comando = "SELECT idarticulo, referencia_anter&nombre FROM articulo WHERE idarticulo = " . substr($this->Db->qstr($this->item_pago_periodico), 1, -1) . " ORDER BY referencia_anter, nombre";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_postgres))
   {
       $nm_comando = "SELECT idarticulo, referencia_anter||nombre FROM articulo WHERE idarticulo = " . substr($this->Db->qstr($this->item_pago_periodico), 1, -1) . " ORDER BY referencia_anter, nombre";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
   {
       $nm_comando = "SELECT idarticulo, referencia_anter + nombre FROM articulo WHERE idarticulo = " . substr($this->Db->qstr($this->item_pago_periodico), 1, -1) . " ORDER BY referencia_anter, nombre";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_db2))
   {
       $nm_comando = "SELECT idarticulo, referencia_anter||nombre FROM articulo WHERE idarticulo = " . substr($this->Db->qstr($this->item_pago_periodico), 1, -1) . " ORDER BY referencia_anter, nombre";
   }
   else
   {
       $nm_comando = "SELECT idarticulo, referencia_anter||nombre FROM articulo WHERE idarticulo = " . substr($this->Db->qstr($this->item_pago_periodico), 1, -1) . " ORDER BY referencia_anter, nombre";
   }

   $this->fecha_asignacion = $old_value_fecha_asignacion;
   $this->contratante = $old_value_contratante;
   $this->valor_facturado = $old_value_valor_facturado;
   $this->fecha_inicio = $old_value_fecha_inicio;
   $this->fecha_final = $old_value_fecha_final;
   $this->presupuesto_asignado = $old_value_presupuesto_asignado;
   $this->vlr_pago_periodico = $old_value_vlr_pago_periodico;
   $this->item_pago_periodico = $old_value_item_pago_periodico;
   $this->tiempo_entrega_mat = $old_value_tiempo_entrega_mat;
   $this->val_iva = $old_value_val_iva;
   $this->admin = $old_value_admin;
   $this->imprevistos = $old_value_imprevistos;
   $this->utilidad = $old_value_utilidad;
   $this->retegarantias = $old_value_retegarantias;
   $this->tiempo_meses = $old_value_tiempo_meses;

   if ('' != $this->item_pago_periodico && '' != $this->item_pago_periodico && '' != $this->item_pago_periodico && '' != $this->item_pago_periodico && '' != $this->item_pago_periodico && '' != $this->item_pago_periodico && '' != $this->item_pago_periodico)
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
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos']['Lookup_item_pago_periodico'][] = $rs->fields[0];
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
$sAutocompValue = (isset($aLookup[0][$unformatted_value_item_pago_periodico])) ? $aLookup[0][$unformatted_value_item_pago_periodico] : '';
$item_pago_periodico_look = (isset($aLookup[0][$unformatted_value_item_pago_periodico])) ? $aLookup[0][$unformatted_value_item_pago_periodico] : '';
?>
<select id="id_ac_item_pago_periodico" class="scFormObjectOdd sc-ui-autocomp-item_pago_periodico css_item_pago_periodico_obj"><?php if ('' != $unformatted_value_item_pago_periodico) { ?><option value="<?php echo $unformatted_value_item_pago_periodico ?>" selected><?php echo $sAutocompValue ?></option><?php } ?></select></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_item_pago_periodico_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_item_pago_periodico_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>

   <?php
    if (!isset($this->nm_new_label['observa']))
    {
        $this->nm_new_label['observa'] = "Observación";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $observa = $this->observa;
   $sStyleHidden_observa = '';
   if (isset($this->nmgp_cmp_hidden['observa']) && $this->nmgp_cmp_hidden['observa'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['observa']);
       $sStyleHidden_observa = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_observa = 'display: none;';
   $sStyleReadInp_observa = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['observa']) && $this->nmgp_cmp_readonly['observa'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['observa']);
       $sStyleReadLab_observa = '';
       $sStyleReadInp_observa = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['observa']) && $this->nmgp_cmp_hidden['observa'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="observa" value="<?php echo $this->form_encode_input($observa) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_observa_line" id="hidden_field_data_observa" style="<?php echo $sStyleHidden_observa; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_observa_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_observa_label" style=""><span id="id_label_observa"><?php echo $this->nm_new_label['observa']; ?></span></span><br>
<?php
$observa_val = str_replace('<br />', '__SC_BREAK_LINE__', nl2br($observa));

?>

<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["observa"]) &&  $this->nmgp_cmp_readonly["observa"] == "on") { 

 ?>
<input type="hidden" name="observa" value="<?php echo $this->form_encode_input($observa) . "\">" . $observa_val . ""; ?>
<?php } else { ?>
<span id="id_read_on_observa" class="sc-ui-readonly-observa css_observa_line" style="<?php echo $sStyleReadLab_observa; ?>"><?php echo $this->form_format_readonly("observa", $this->form_encode_input($observa_val)); ?></span><span id="id_read_off_observa" class="css_read_off_observa<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_observa; ?>">
 <textarea class="sc-js-input scFormObjectOdd css_observa_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="white-space: pre-wrap;" name="observa" id="id_sc_field_observa" rows="2" cols="50"
 alt="{datatype: 'text', maxLength: 32767, allowedChars: '<?php echo $this->allowedCharsCharset("") ?>', lettersCase: '', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" >
<?php echo $observa; ?>
</textarea>
</span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_observa_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_observa_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>

   <?php
    if (!isset($this->nm_new_label['tiempo_entrega_mat']))
    {
        $this->nm_new_label['tiempo_entrega_mat'] = "Tiempo para entrega de materiales (días)";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $tiempo_entrega_mat = $this->tiempo_entrega_mat;
   $sStyleHidden_tiempo_entrega_mat = '';
   if (isset($this->nmgp_cmp_hidden['tiempo_entrega_mat']) && $this->nmgp_cmp_hidden['tiempo_entrega_mat'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['tiempo_entrega_mat']);
       $sStyleHidden_tiempo_entrega_mat = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_tiempo_entrega_mat = 'display: none;';
   $sStyleReadInp_tiempo_entrega_mat = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['tiempo_entrega_mat']) && $this->nmgp_cmp_readonly['tiempo_entrega_mat'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['tiempo_entrega_mat']);
       $sStyleReadLab_tiempo_entrega_mat = '';
       $sStyleReadInp_tiempo_entrega_mat = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['tiempo_entrega_mat']) && $this->nmgp_cmp_hidden['tiempo_entrega_mat'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="tiempo_entrega_mat" value="<?php echo $this->form_encode_input($tiempo_entrega_mat) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_tiempo_entrega_mat_line" id="hidden_field_data_tiempo_entrega_mat" style="<?php echo $sStyleHidden_tiempo_entrega_mat; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_tiempo_entrega_mat_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_tiempo_entrega_mat_label" style=""><span id="id_label_tiempo_entrega_mat"><?php echo $this->nm_new_label['tiempo_entrega_mat']; ?></span><?php if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos']['php_cmp_required']['tiempo_entrega_mat']) || $_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos']['php_cmp_required']['tiempo_entrega_mat'] == "on") { ?> <span class="scFormRequiredOdd">*</span> <?php }?></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["tiempo_entrega_mat"]) &&  $this->nmgp_cmp_readonly["tiempo_entrega_mat"] == "on") { 

 ?>
<input type="hidden" name="tiempo_entrega_mat" value="<?php echo $this->form_encode_input($tiempo_entrega_mat) . "\">" . $tiempo_entrega_mat . ""; ?>
<?php } else { ?>
<span id="id_read_on_tiempo_entrega_mat" class="sc-ui-readonly-tiempo_entrega_mat css_tiempo_entrega_mat_line" style="<?php echo $sStyleReadLab_tiempo_entrega_mat; ?>"><?php echo $this->form_format_readonly("tiempo_entrega_mat", $this->form_encode_input($this->tiempo_entrega_mat)); ?></span><span id="id_read_off_tiempo_entrega_mat" class="css_read_off_tiempo_entrega_mat<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_tiempo_entrega_mat; ?>">
 <input class="sc-js-input scFormObjectOdd css_tiempo_entrega_mat_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_tiempo_entrega_mat" type=text name="tiempo_entrega_mat" value="<?php echo $this->form_encode_input($tiempo_entrega_mat) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=11"; } ?> alt="{datatype: 'integer', maxLength: 11, thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['tiempo_entrega_mat']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['tiempo_entrega_mat']['symbol_fmt']; ?>, allowNegative: false, onlyNegative: false, negativePos: <?php echo (4 == $this->field_config['tiempo_entrega_mat']['format_neg'] ? "'suffix'" : "'prefix'") ?>, alignment: 'left', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
<span style="display: inline-block"><?php echo nmButtonOutput($this->arr_buttons, "bfieldhelp", "nm_mostra_mens('tiempo_entrega_mat')", "nm_mostra_mens('tiempo_entrega_mat')", "", "", "", "", "", "", "", $this->Ini->path_botoes, "", "", "", "", "");?>
</span></td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_tiempo_entrega_mat_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_tiempo_entrega_mat_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 






<?php $sStyleHidden_item_pago_periodico_dumb = ('' == $sStyleHidden_item_pago_periodico) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_item_pago_periodico_dumb" style="<?php echo $sStyleHidden_item_pago_periodico_dumb; ?>"></TD>
<?php $sStyleHidden_observa_dumb = ('' == $sStyleHidden_observa) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_observa_dumb" style="<?php echo $sStyleHidden_observa_dumb; ?>"></TD>
<?php $sStyleHidden_tiempo_entrega_mat_dumb = ('' == $sStyleHidden_tiempo_entrega_mat) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_tiempo_entrega_mat_dumb" style="<?php echo $sStyleHidden_tiempo_entrega_mat_dumb; ?>"></TD>
   </tr>
<?php $sc_hidden_no = 1; ?>
</TABLE></div><!-- bloco_f -->
   </td>
   </tr></table>
   <a name="bloco_2"></a>
<script type="text/javascript">
function sc_control_tabs_2(iTabIndex)
{
  sc_change_tabs(iTabIndex == 2, 'hidden_bloco_2', 'id_tabs_2_2');
  if (iTabIndex == 2) {
    displayChange_block("2", "on");
  }
  sc_change_tabs(iTabIndex == 3, 'hidden_bloco_3', 'id_tabs_2_3');
  if (iTabIndex == 3) {
    displayChange_block("3", "on");
  }
  sc_change_tabs(iTabIndex == 4, 'hidden_bloco_4', 'id_tabs_2_4');
  if (iTabIndex == 4) {
    displayChange_block("4", "on");
  }
  sc_change_tabs(iTabIndex == 5, 'hidden_bloco_5', 'id_tabs_2_5');
  if (iTabIndex == 5) {
    displayChange_block("5", "on");
  }
  sc_change_tabs(iTabIndex == 6, 'hidden_bloco_6', 'id_tabs_2_6');
  if (iTabIndex == 6) {
    displayChange_block("6", "on");
  }
  sc_change_tabs(iTabIndex == 7, 'hidden_bloco_7', 'id_tabs_2_7');
  if (iTabIndex == 7) {
    displayChange_block("7", "on");
  }
  sc_change_tabs(iTabIndex == 8, 'hidden_bloco_8', 'id_tabs_2_8');
  if (iTabIndex == 8) {
    displayChange_block("8", "on");
  }
}
</script>
<ul class="scTabLine">
<li id="id_tabs_2_2" class="scTabActive" style="color: #FFFFFF"><a href="javascript: sc_control_tabs_2(2)">PORCENTAJES A.I.U</a></li>
<li id="id_tabs_2_3" class="scTabInactive"><a href="javascript: sc_control_tabs_2(3)">PERSONAL SOLICITUDES</a></li>
<li id="id_tabs_2_4" class="scTabInactive"><a href="javascript: sc_control_tabs_2(4)">PERSONAL ORDEN DE SERVICIOS</a></li>
<li id="id_tabs_2_5" class="scTabInactive"><a href="javascript: sc_control_tabs_2(5)">PERSONAL REQUISICIONES</a></li>
<li id="id_tabs_2_6" class="scTabInactive"><a href="javascript: sc_control_tabs_2(6)">APROBADORES RQ</a></li>
<li id="id_tabs_2_7" class="scTabInactive"><a href="javascript: sc_control_tabs_2(7)">AUTORIZADORES RQ</a></li>
<li id="id_tabs_2_8" class="scTabInactive"><a href="javascript: sc_control_tabs_2(8)">PERSONAL COMPRAS</a></li>
</ul>
<div style='clear:both'></div>
<div id="div_hidden_bloco_2"><!-- bloco_c -->
<TABLE align="center" id="hidden_bloco_2" class="scFormTable<?php echo $this->classes_100perc_fields['table'] ?>" width="100%" style="height: 100%;"><?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['val_iva']))
    {
        $this->nm_new_label['val_iva'] = "I.V.A (%)";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $val_iva = $this->val_iva;
   $sStyleHidden_val_iva = '';
   if (isset($this->nmgp_cmp_hidden['val_iva']) && $this->nmgp_cmp_hidden['val_iva'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['val_iva']);
       $sStyleHidden_val_iva = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_val_iva = 'display: none;';
   $sStyleReadInp_val_iva = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['val_iva']) && $this->nmgp_cmp_readonly['val_iva'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['val_iva']);
       $sStyleReadLab_val_iva = '';
       $sStyleReadInp_val_iva = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['val_iva']) && $this->nmgp_cmp_hidden['val_iva'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="val_iva" value="<?php echo $this->form_encode_input($val_iva) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_val_iva_line" id="hidden_field_data_val_iva" style="<?php echo $sStyleHidden_val_iva; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_val_iva_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_val_iva_label" style=""><span id="id_label_val_iva"><?php echo $this->nm_new_label['val_iva']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["val_iva"]) &&  $this->nmgp_cmp_readonly["val_iva"] == "on") { 

 ?>
<input type="hidden" name="val_iva" value="<?php echo $this->form_encode_input($val_iva) . "\">" . $val_iva . ""; ?>
<?php } else { ?>
<span id="id_read_on_val_iva" class="sc-ui-readonly-val_iva css_val_iva_line" style="<?php echo $sStyleReadLab_val_iva; ?>"><?php echo $this->form_format_readonly("val_iva", $this->form_encode_input($this->val_iva)); ?></span><span id="id_read_off_val_iva" class="css_read_off_val_iva<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_val_iva; ?>">
 <input class="sc-js-input scFormObjectOdd css_val_iva_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_val_iva" type=text name="val_iva" value="<?php echo $this->form_encode_input($val_iva) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=11"; } ?> alt="{datatype: 'decimal', maxLength: 11, precision: 2, decimalSep: '<?php echo str_replace("'", "\'", $this->field_config['val_iva']['symbol_dec']); ?>', thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['val_iva']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['val_iva']['symbol_fmt']; ?>, manualDecimals: false, allowNegative: false, onlyNegative: false, negativePos: <?php echo (4 == $this->field_config['val_iva']['format_neg'] ? "'suffix'" : "'prefix'") ?>, alignment: 'left', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_val_iva_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_val_iva_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>

   <?php
    if (!isset($this->nm_new_label['admin']))
    {
        $this->nm_new_label['admin'] = "Administración (%)";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $admin = $this->admin;
   $sStyleHidden_admin = '';
   if (isset($this->nmgp_cmp_hidden['admin']) && $this->nmgp_cmp_hidden['admin'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['admin']);
       $sStyleHidden_admin = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_admin = 'display: none;';
   $sStyleReadInp_admin = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['admin']) && $this->nmgp_cmp_readonly['admin'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['admin']);
       $sStyleReadLab_admin = '';
       $sStyleReadInp_admin = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['admin']) && $this->nmgp_cmp_hidden['admin'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="admin" value="<?php echo $this->form_encode_input($admin) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_admin_line" id="hidden_field_data_admin" style="<?php echo $sStyleHidden_admin; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_admin_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_admin_label" style=""><span id="id_label_admin"><?php echo $this->nm_new_label['admin']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["admin"]) &&  $this->nmgp_cmp_readonly["admin"] == "on") { 

 ?>
<input type="hidden" name="admin" value="<?php echo $this->form_encode_input($admin) . "\">" . $admin . ""; ?>
<?php } else { ?>
<span id="id_read_on_admin" class="sc-ui-readonly-admin css_admin_line" style="<?php echo $sStyleReadLab_admin; ?>"><?php echo $this->form_format_readonly("admin", $this->form_encode_input($this->admin)); ?></span><span id="id_read_off_admin" class="css_read_off_admin<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_admin; ?>">
 <input class="sc-js-input scFormObjectOdd css_admin_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_admin" type=text name="admin" value="<?php echo $this->form_encode_input($admin) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=11"; } ?> alt="{datatype: 'decimal', maxLength: 11, precision: 2, decimalSep: '<?php echo str_replace("'", "\'", $this->field_config['admin']['symbol_dec']); ?>', thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['admin']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['admin']['symbol_fmt']; ?>, manualDecimals: false, allowNegative: false, onlyNegative: false, negativePos: <?php echo (4 == $this->field_config['admin']['format_neg'] ? "'suffix'" : "'prefix'") ?>, alignment: 'left', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_admin_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_admin_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>

   <?php
    if (!isset($this->nm_new_label['imprevistos']))
    {
        $this->nm_new_label['imprevistos'] = "Imprevistos (%)";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $imprevistos = $this->imprevistos;
   $sStyleHidden_imprevistos = '';
   if (isset($this->nmgp_cmp_hidden['imprevistos']) && $this->nmgp_cmp_hidden['imprevistos'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['imprevistos']);
       $sStyleHidden_imprevistos = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_imprevistos = 'display: none;';
   $sStyleReadInp_imprevistos = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['imprevistos']) && $this->nmgp_cmp_readonly['imprevistos'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['imprevistos']);
       $sStyleReadLab_imprevistos = '';
       $sStyleReadInp_imprevistos = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['imprevistos']) && $this->nmgp_cmp_hidden['imprevistos'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="imprevistos" value="<?php echo $this->form_encode_input($imprevistos) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_imprevistos_line" id="hidden_field_data_imprevistos" style="<?php echo $sStyleHidden_imprevistos; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_imprevistos_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_imprevistos_label" style=""><span id="id_label_imprevistos"><?php echo $this->nm_new_label['imprevistos']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["imprevistos"]) &&  $this->nmgp_cmp_readonly["imprevistos"] == "on") { 

 ?>
<input type="hidden" name="imprevistos" value="<?php echo $this->form_encode_input($imprevistos) . "\">" . $imprevistos . ""; ?>
<?php } else { ?>
<span id="id_read_on_imprevistos" class="sc-ui-readonly-imprevistos css_imprevistos_line" style="<?php echo $sStyleReadLab_imprevistos; ?>"><?php echo $this->form_format_readonly("imprevistos", $this->form_encode_input($this->imprevistos)); ?></span><span id="id_read_off_imprevistos" class="css_read_off_imprevistos<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_imprevistos; ?>">
 <input class="sc-js-input scFormObjectOdd css_imprevistos_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_imprevistos" type=text name="imprevistos" value="<?php echo $this->form_encode_input($imprevistos) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=11"; } ?> alt="{datatype: 'decimal', maxLength: 11, precision: 2, decimalSep: '<?php echo str_replace("'", "\'", $this->field_config['imprevistos']['symbol_dec']); ?>', thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['imprevistos']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['imprevistos']['symbol_fmt']; ?>, manualDecimals: false, allowNegative: false, onlyNegative: false, negativePos: <?php echo (4 == $this->field_config['imprevistos']['format_neg'] ? "'suffix'" : "'prefix'") ?>, alignment: 'left', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_imprevistos_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_imprevistos_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php $sStyleHidden_val_iva_dumb = ('' == $sStyleHidden_val_iva) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_val_iva_dumb" style="<?php echo $sStyleHidden_val_iva_dumb; ?>"></TD>
<?php $sStyleHidden_admin_dumb = ('' == $sStyleHidden_admin) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_admin_dumb" style="<?php echo $sStyleHidden_admin_dumb; ?>"></TD>
<?php $sStyleHidden_imprevistos_dumb = ('' == $sStyleHidden_imprevistos) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_imprevistos_dumb" style="<?php echo $sStyleHidden_imprevistos_dumb; ?>"></TD>
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['utilidad']))
    {
        $this->nm_new_label['utilidad'] = "Utilidad (%)";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $utilidad = $this->utilidad;
   $sStyleHidden_utilidad = '';
   if (isset($this->nmgp_cmp_hidden['utilidad']) && $this->nmgp_cmp_hidden['utilidad'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['utilidad']);
       $sStyleHidden_utilidad = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_utilidad = 'display: none;';
   $sStyleReadInp_utilidad = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['utilidad']) && $this->nmgp_cmp_readonly['utilidad'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['utilidad']);
       $sStyleReadLab_utilidad = '';
       $sStyleReadInp_utilidad = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['utilidad']) && $this->nmgp_cmp_hidden['utilidad'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="utilidad" value="<?php echo $this->form_encode_input($utilidad) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_utilidad_line" id="hidden_field_data_utilidad" style="<?php echo $sStyleHidden_utilidad; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_utilidad_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_utilidad_label" style=""><span id="id_label_utilidad"><?php echo $this->nm_new_label['utilidad']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["utilidad"]) &&  $this->nmgp_cmp_readonly["utilidad"] == "on") { 

 ?>
<input type="hidden" name="utilidad" value="<?php echo $this->form_encode_input($utilidad) . "\">" . $utilidad . ""; ?>
<?php } else { ?>
<span id="id_read_on_utilidad" class="sc-ui-readonly-utilidad css_utilidad_line" style="<?php echo $sStyleReadLab_utilidad; ?>"><?php echo $this->form_format_readonly("utilidad", $this->form_encode_input($this->utilidad)); ?></span><span id="id_read_off_utilidad" class="css_read_off_utilidad<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_utilidad; ?>">
 <input class="sc-js-input scFormObjectOdd css_utilidad_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_utilidad" type=text name="utilidad" value="<?php echo $this->form_encode_input($utilidad) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=11"; } ?> alt="{datatype: 'decimal', maxLength: 11, precision: 2, decimalSep: '<?php echo str_replace("'", "\'", $this->field_config['utilidad']['symbol_dec']); ?>', thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['utilidad']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['utilidad']['symbol_fmt']; ?>, manualDecimals: false, allowNegative: false, onlyNegative: false, negativePos: <?php echo (4 == $this->field_config['utilidad']['format_neg'] ? "'suffix'" : "'prefix'") ?>, alignment: 'left', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_utilidad_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_utilidad_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>

   <?php
    if (!isset($this->nm_new_label['retegarantias']))
    {
        $this->nm_new_label['retegarantias'] = "Retegarantias (%)";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $retegarantias = $this->retegarantias;
   $sStyleHidden_retegarantias = '';
   if (isset($this->nmgp_cmp_hidden['retegarantias']) && $this->nmgp_cmp_hidden['retegarantias'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['retegarantias']);
       $sStyleHidden_retegarantias = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_retegarantias = 'display: none;';
   $sStyleReadInp_retegarantias = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['retegarantias']) && $this->nmgp_cmp_readonly['retegarantias'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['retegarantias']);
       $sStyleReadLab_retegarantias = '';
       $sStyleReadInp_retegarantias = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['retegarantias']) && $this->nmgp_cmp_hidden['retegarantias'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="retegarantias" value="<?php echo $this->form_encode_input($retegarantias) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_retegarantias_line" id="hidden_field_data_retegarantias" style="<?php echo $sStyleHidden_retegarantias; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_retegarantias_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_retegarantias_label" style=""><span id="id_label_retegarantias"><?php echo $this->nm_new_label['retegarantias']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["retegarantias"]) &&  $this->nmgp_cmp_readonly["retegarantias"] == "on") { 

 ?>
<input type="hidden" name="retegarantias" value="<?php echo $this->form_encode_input($retegarantias) . "\">" . $retegarantias . ""; ?>
<?php } else { ?>
<span id="id_read_on_retegarantias" class="sc-ui-readonly-retegarantias css_retegarantias_line" style="<?php echo $sStyleReadLab_retegarantias; ?>"><?php echo $this->form_format_readonly("retegarantias", $this->form_encode_input($this->retegarantias)); ?></span><span id="id_read_off_retegarantias" class="css_read_off_retegarantias<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_retegarantias; ?>">
 <input class="sc-js-input scFormObjectOdd css_retegarantias_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_retegarantias" type=text name="retegarantias" value="<?php echo $this->form_encode_input($retegarantias) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=11"; } ?> alt="{datatype: 'decimal', maxLength: 11, precision: 2, decimalSep: '<?php echo str_replace("'", "\'", $this->field_config['retegarantias']['symbol_dec']); ?>', thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['retegarantias']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['retegarantias']['symbol_fmt']; ?>, manualDecimals: false, allowNegative: false, onlyNegative: false, negativePos: <?php echo (4 == $this->field_config['retegarantias']['format_neg'] ? "'suffix'" : "'prefix'") ?>, alignment: 'left', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_retegarantias_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_retegarantias_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>

   <?php
    if (!isset($this->nm_new_label['tiempo_meses']))
    {
        $this->nm_new_label['tiempo_meses'] = "Tiempo Meses";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $tiempo_meses = $this->tiempo_meses;
   $sStyleHidden_tiempo_meses = '';
   if (isset($this->nmgp_cmp_hidden['tiempo_meses']) && $this->nmgp_cmp_hidden['tiempo_meses'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['tiempo_meses']);
       $sStyleHidden_tiempo_meses = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_tiempo_meses = 'display: none;';
   $sStyleReadInp_tiempo_meses = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['tiempo_meses']) && $this->nmgp_cmp_readonly['tiempo_meses'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['tiempo_meses']);
       $sStyleReadLab_tiempo_meses = '';
       $sStyleReadInp_tiempo_meses = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['tiempo_meses']) && $this->nmgp_cmp_hidden['tiempo_meses'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="tiempo_meses" value="<?php echo $this->form_encode_input($tiempo_meses) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_tiempo_meses_line" id="hidden_field_data_tiempo_meses" style="<?php echo $sStyleHidden_tiempo_meses; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_tiempo_meses_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_tiempo_meses_label" style=""><span id="id_label_tiempo_meses"><?php echo $this->nm_new_label['tiempo_meses']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["tiempo_meses"]) &&  $this->nmgp_cmp_readonly["tiempo_meses"] == "on") { 

 ?>
<input type="hidden" name="tiempo_meses" value="<?php echo $this->form_encode_input($tiempo_meses) . "\">" . $tiempo_meses . ""; ?>
<?php } else { ?>
<span id="id_read_on_tiempo_meses" class="sc-ui-readonly-tiempo_meses css_tiempo_meses_line" style="<?php echo $sStyleReadLab_tiempo_meses; ?>"><?php echo $this->form_format_readonly("tiempo_meses", $this->form_encode_input($this->tiempo_meses)); ?></span><span id="id_read_off_tiempo_meses" class="css_read_off_tiempo_meses<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_tiempo_meses; ?>">
 <input class="sc-js-input scFormObjectOdd css_tiempo_meses_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_tiempo_meses" type=text name="tiempo_meses" value="<?php echo $this->form_encode_input($tiempo_meses) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=11"; } ?> alt="{datatype: 'integer', maxLength: 11, thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['tiempo_meses']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['tiempo_meses']['symbol_fmt']; ?>, allowNegative: false, onlyNegative: false, negativePos: <?php echo (4 == $this->field_config['tiempo_meses']['format_neg'] ? "'suffix'" : "'prefix'") ?>, alignment: 'left', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_tiempo_meses_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_tiempo_meses_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 






<?php $sStyleHidden_utilidad_dumb = ('' == $sStyleHidden_utilidad) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_utilidad_dumb" style="<?php echo $sStyleHidden_utilidad_dumb; ?>"></TD>
<?php $sStyleHidden_retegarantias_dumb = ('' == $sStyleHidden_retegarantias) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_retegarantias_dumb" style="<?php echo $sStyleHidden_retegarantias_dumb; ?>"></TD>
<?php $sStyleHidden_tiempo_meses_dumb = ('' == $sStyleHidden_tiempo_meses) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_tiempo_meses_dumb" style="<?php echo $sStyleHidden_tiempo_meses_dumb; ?>"></TD>
   </tr>
<?php $sc_hidden_no = 1; ?>
</TABLE></div><!-- bloco_f -->
   <a name="bloco_3"></a>
<div id="div_hidden_bloco_3" style="display: none; width: 1px; height: 0px; overflow: scroll"><!-- bloco_c -->
<TABLE align="center" id="hidden_bloco_3" class="scFormTable<?php echo $this->classes_100perc_fields['table'] ?>" width="100%" style="height: 100%;"><?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
   if (!isset($this->nm_new_label['personal_solicitudes']))
   {
       $this->nm_new_label['personal_solicitudes'] = "Personal Encargado para solicitar materiales";
   }
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $personal_solicitudes = $this->personal_solicitudes;
   $sStyleHidden_personal_solicitudes = '';
   if (isset($this->nmgp_cmp_hidden['personal_solicitudes']) && $this->nmgp_cmp_hidden['personal_solicitudes'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['personal_solicitudes']);
       $sStyleHidden_personal_solicitudes = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_personal_solicitudes = 'display: none;';
   $sStyleReadInp_personal_solicitudes = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['personal_solicitudes']) && $this->nmgp_cmp_readonly['personal_solicitudes'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['personal_solicitudes']);
       $sStyleReadLab_personal_solicitudes = '';
       $sStyleReadInp_personal_solicitudes = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['personal_solicitudes']) && $this->nmgp_cmp_hidden['personal_solicitudes'] == 'off') { $sc_hidden_yes++; ?>
<input type=hidden name="personal_solicitudes" value="<?php echo $this->form_encode_input($this->personal_solicitudes) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>
<?php  $this->personal_solicitudes_1 = explode(",", trim($this->personal_solicitudes)) ; ?>
    <TD class="scFormDataOdd css_personal_solicitudes_line" id="hidden_field_data_personal_solicitudes" style="<?php echo $sStyleHidden_personal_solicitudes; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_personal_solicitudes_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_personal_solicitudes_label" style=""><span id="id_label_personal_solicitudes"><?php echo $this->nm_new_label['personal_solicitudes']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["personal_solicitudes"]) &&  $this->nmgp_cmp_readonly["personal_solicitudes"] == "on") { 
 
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos']['Lookup_personal_solicitudes']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos']['Lookup_personal_solicitudes'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos']['Lookup_personal_solicitudes']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos']['Lookup_personal_solicitudes'] = array(); 
}
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos']['Lookup_personal_solicitudes']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos']['Lookup_personal_solicitudes'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos']['Lookup_personal_solicitudes']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos']['Lookup_personal_solicitudes'] = array(); 
    }

   $old_value_fecha_asignacion = $this->fecha_asignacion;
   $old_value_contratante = $this->contratante;
   $old_value_valor_facturado = $this->valor_facturado;
   $old_value_fecha_inicio = $this->fecha_inicio;
   $old_value_fecha_final = $this->fecha_final;
   $old_value_presupuesto_asignado = $this->presupuesto_asignado;
   $old_value_vlr_pago_periodico = $this->vlr_pago_periodico;
   $old_value_item_pago_periodico = $this->item_pago_periodico;
   $old_value_tiempo_entrega_mat = $this->tiempo_entrega_mat;
   $old_value_val_iva = $this->val_iva;
   $old_value_admin = $this->admin;
   $old_value_imprevistos = $this->imprevistos;
   $old_value_utilidad = $this->utilidad;
   $old_value_retegarantias = $this->retegarantias;
   $old_value_tiempo_meses = $this->tiempo_meses;
   $this->nm_tira_formatacao();
   $this->nm_converte_datas(false);


   $unformatted_value_fecha_asignacion = $this->fecha_asignacion;
   $unformatted_value_contratante = $this->contratante;
   $unformatted_value_valor_facturado = $this->valor_facturado;
   $unformatted_value_fecha_inicio = $this->fecha_inicio;
   $unformatted_value_fecha_final = $this->fecha_final;
   $unformatted_value_presupuesto_asignado = $this->presupuesto_asignado;
   $unformatted_value_vlr_pago_periodico = $this->vlr_pago_periodico;
   $unformatted_value_item_pago_periodico = $this->item_pago_periodico;
   $unformatted_value_tiempo_entrega_mat = $this->tiempo_entrega_mat;
   $unformatted_value_val_iva = $this->val_iva;
   $unformatted_value_admin = $this->admin;
   $unformatted_value_imprevistos = $this->imprevistos;
   $unformatted_value_utilidad = $this->utilidad;
   $unformatted_value_retegarantias = $this->retegarantias;
   $unformatted_value_tiempo_meses = $this->tiempo_meses;

   $nm_comando = "SELECT  	s.login, 	(SELECT CONCAT(p.primer_nombre,' ', p.segundo_nombre, ' ', p.primer_apellido, ' ',p.segundo_apellido) FROM empleados p WHERE p.id_t = s.name) AS emp FROM sec_users s WHERE s.priv_admin != 'Y' ORDER BY s.login";

   $this->fecha_asignacion = $old_value_fecha_asignacion;
   $this->contratante = $old_value_contratante;
   $this->valor_facturado = $old_value_valor_facturado;
   $this->fecha_inicio = $old_value_fecha_inicio;
   $this->fecha_final = $old_value_fecha_final;
   $this->presupuesto_asignado = $old_value_presupuesto_asignado;
   $this->vlr_pago_periodico = $old_value_vlr_pago_periodico;
   $this->item_pago_periodico = $old_value_item_pago_periodico;
   $this->tiempo_entrega_mat = $old_value_tiempo_entrega_mat;
   $this->val_iva = $old_value_val_iva;
   $this->admin = $old_value_admin;
   $this->imprevistos = $old_value_imprevistos;
   $this->utilidad = $old_value_utilidad;
   $this->retegarantias = $old_value_retegarantias;
   $this->tiempo_meses = $old_value_tiempo_meses;

   $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_comando;
   $_SESSION['scriptcase']['sc_sql_ult_conexao'] = '';
   if ($nm_comando != "" && $rs = $this->Db->Execute($nm_comando))
   {
       while (!$rs->EOF) 
       { 
              $nmgp_def_dados .= $rs->fields[1] . "?#?" ; 
              $nmgp_def_dados .= $rs->fields[0] . "?#?N?@?" ; 
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos']['Lookup_personal_solicitudes'][] = $rs->fields[0];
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
   $personal_solicitudes_look = ""; 
   $todox = str_replace("?#?@?#?", "?#?@ ?#?", trim($nmgp_def_dados)) ; 
   $todo  = explode("?@?", $todox) ; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->personal_solicitudes_1))
          {
              foreach ($this->personal_solicitudes_1 as $tmp_personal_solicitudes)
              {
                  if (trim($tmp_personal_solicitudes) === trim($cadaselect[1])) { $personal_solicitudes_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->personal_solicitudes) === trim($cadaselect[1])) { $personal_solicitudes_look .= $cadaselect[0]; } 
          $x++; 
   }

?>
<input type="hidden" name="personal_solicitudes" value="<?php echo $this->form_encode_input($personal_solicitudes) . "\">" . $personal_solicitudes_look . ""; ?>
<?php } else { ?>
<?php
   $todo = $this->Form_lookup_personal_solicitudes();
   $x = 0 ; 
   $personal_solicitudes_look = ""; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->personal_solicitudes_1))
          {
              foreach ($this->personal_solicitudes_1 as $tmp_personal_solicitudes)
              {
                  if (trim($tmp_personal_solicitudes) === trim($cadaselect[1])) { $personal_solicitudes_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->personal_solicitudes) === trim($cadaselect[1])) { $personal_solicitudes_look .= $cadaselect[0]; } 
          $x++; 
   }
          if (empty($personal_solicitudes_look))
          {
              $personal_solicitudes_look = $this->personal_solicitudes;
          }
   $x = 0; 
   echo "<span id=\"id_read_on_personal_solicitudes\" class=\"css_personal_solicitudes_line\" style=\"" .  $sStyleReadLab_personal_solicitudes . "\">" . $this->form_format_readonly("personal_solicitudes", $this->form_encode_input($personal_solicitudes_look)) . "</span><span id=\"id_read_off_personal_solicitudes\" class=\"css_read_off_personal_solicitudes" . $this->classes_100perc_fields['span_input'] . "\" style=\"white-space: nowrap; " . $sStyleReadInp_personal_solicitudes . "\">";
   echo "<table style=\"display: inline-block\"><tr><td>" ; 
   echo " <span id=\"idAjaxSelect_personal_solicitudes\" class=\"" . $this->classes_100perc_fields['span_select'] . "\"><select class=\"sc-js-input scFormObjectOdd css_personal_solicitudes_obj" . $this->classes_100perc_fields['input'] . "\" style=\"\" id=\"id_sc_field_personal_solicitudes\" name=\"personal_solicitudes_orig\" size=\"7\" multiple onDblClick=\"nm_add_sel('personal_solicitudes_orig', 'personal_solicitudes_dest', null);  \" alt=\"{type: 'select', enterTab: false}\">" ; 
   echo "\r" ; 
   while (!empty($todo[$x]) && !$nm_nao_carga) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          echo "  <option value=\"$cadaselect[1]\"" ; 
          foreach ($this->personal_solicitudes_1 as $Dados)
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
   echo "<div class='scBtnPassField' id='personal_solicitudes_all_right'>";
   echo         $sCondStyle = '';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "bpassfld_rightall", "nm_add_all('personal_solicitudes_orig', 'personal_solicitudes_dest', null);    return false;", "nm_add_all('personal_solicitudes_orig', 'personal_solicitudes_dest', null);    return false;", "Bbpassfld_rightall", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "", "", "", "");?>
 
<?php
;
   echo "</div>";
   echo "<div class='scBtnPassField'>";
   echo         $sCondStyle = '';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "bpassfld_right", "nm_add_sel('personal_solicitudes_orig', 'personal_solicitudes_dest', null);    return false;", "nm_add_sel('personal_solicitudes_orig', 'personal_solicitudes_dest', null);    return false;", "Bbpassfld_righ", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "", "", "", "");?>
 
<?php
;
   echo "</div>";
   echo "<div class='scBtnPassField'>";
   echo         $sCondStyle = '';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "bpassfld_left", "nm_del_sel('personal_solicitudes_dest', 'personal_solicitudes_orig', null);    return false;", "nm_del_sel('personal_solicitudes_dest', 'personal_solicitudes_orig', null);    return false;", "Bbpassfld_left", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "", "", "", "");?>
 
<?php
;
   echo "</div>";
   echo "<div class='scBtnPassField' id='personal_solicitudes_all_left'>";
   echo         $sCondStyle = '';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "bpassfld_leftall", "nm_del_all('personal_solicitudes_dest', 'personal_solicitudes_orig', null);    return false;", "nm_del_all('personal_solicitudes_dest', 'personal_solicitudes_orig', null);    return false;", "Bbpassfld_leftall", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "", "", "", "");?>
 
<?php
;
   echo "</div>";
   echo "</td>";
   echo "<td>";
   echo " <select class=\"sc-js-input scFormObjectOdd css_personal_solicitudes_obj" . $this->classes_100perc_fields['input'] . "\" style=\"\" name=\"personal_solicitudes_dest\"  onBlur=\"scCssBlur(this);\"  onFocus=\"scCssFocus(this);\"  size=7 multiple onDblClick=\"nm_del_sel('personal_solicitudes_dest', 'personal_solicitudes_orig', null);  \" alt=\"{type: 'select', enterTab: false}\">";
   $x = 0 ; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          foreach ($this->personal_solicitudes_1 as $Dados)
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
   echo " <input type=\"hidden\" name=\"personal_solicitudes\" value=\"\">" ; 
   echo "</td></tr></table>";
   echo " <script>document.F1.personal_solicitudes_dest.selectedIndex = -1;</script>" ; 
   echo "\r" ; 
   echo "</span>";
?> 
<?php  }?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_personal_solicitudes_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_personal_solicitudes_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 






<?php $sStyleHidden_personal_solicitudes_dumb = ('' == $sStyleHidden_personal_solicitudes) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_personal_solicitudes_dumb" style="<?php echo $sStyleHidden_personal_solicitudes_dumb; ?>"></TD>
   </tr>
<?php $sc_hidden_no = 1; ?>
</TABLE></div><!-- bloco_f -->
   <a name="bloco_4"></a>
<div id="div_hidden_bloco_4" style="display: none; width: 1px; height: 0px; overflow: scroll"><!-- bloco_c -->
<TABLE align="center" id="hidden_bloco_4" class="scFormTable<?php echo $this->classes_100perc_fields['table'] ?>" width="100%" style="height: 100%;"><?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
   if (!isset($this->nm_new_label['crea_ods']))
   {
       $this->nm_new_label['crea_ods'] = "Autorizado para crear ordenes de servicio";
   }
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $crea_ods = $this->crea_ods;
   $sStyleHidden_crea_ods = '';
   if (isset($this->nmgp_cmp_hidden['crea_ods']) && $this->nmgp_cmp_hidden['crea_ods'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['crea_ods']);
       $sStyleHidden_crea_ods = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_crea_ods = 'display: none;';
   $sStyleReadInp_crea_ods = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['crea_ods']) && $this->nmgp_cmp_readonly['crea_ods'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['crea_ods']);
       $sStyleReadLab_crea_ods = '';
       $sStyleReadInp_crea_ods = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['crea_ods']) && $this->nmgp_cmp_hidden['crea_ods'] == 'off') { $sc_hidden_yes++; ?>
<input type=hidden name="crea_ods" value="<?php echo $this->form_encode_input($this->crea_ods) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>
<?php  $this->crea_ods_1 = explode(",", trim($this->crea_ods)) ; ?>
    <TD class="scFormDataOdd css_crea_ods_line" id="hidden_field_data_crea_ods" style="<?php echo $sStyleHidden_crea_ods; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_crea_ods_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_crea_ods_label" style=""><span id="id_label_crea_ods"><?php echo $this->nm_new_label['crea_ods']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["crea_ods"]) &&  $this->nmgp_cmp_readonly["crea_ods"] == "on") { 
 
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos']['Lookup_crea_ods']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos']['Lookup_crea_ods'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos']['Lookup_crea_ods']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos']['Lookup_crea_ods'] = array(); 
}
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos']['Lookup_crea_ods']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos']['Lookup_crea_ods'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos']['Lookup_crea_ods']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos']['Lookup_crea_ods'] = array(); 
    }

   $old_value_fecha_asignacion = $this->fecha_asignacion;
   $old_value_contratante = $this->contratante;
   $old_value_valor_facturado = $this->valor_facturado;
   $old_value_fecha_inicio = $this->fecha_inicio;
   $old_value_fecha_final = $this->fecha_final;
   $old_value_presupuesto_asignado = $this->presupuesto_asignado;
   $old_value_vlr_pago_periodico = $this->vlr_pago_periodico;
   $old_value_item_pago_periodico = $this->item_pago_periodico;
   $old_value_tiempo_entrega_mat = $this->tiempo_entrega_mat;
   $old_value_val_iva = $this->val_iva;
   $old_value_admin = $this->admin;
   $old_value_imprevistos = $this->imprevistos;
   $old_value_utilidad = $this->utilidad;
   $old_value_retegarantias = $this->retegarantias;
   $old_value_tiempo_meses = $this->tiempo_meses;
   $this->nm_tira_formatacao();
   $this->nm_converte_datas(false);


   $unformatted_value_fecha_asignacion = $this->fecha_asignacion;
   $unformatted_value_contratante = $this->contratante;
   $unformatted_value_valor_facturado = $this->valor_facturado;
   $unformatted_value_fecha_inicio = $this->fecha_inicio;
   $unformatted_value_fecha_final = $this->fecha_final;
   $unformatted_value_presupuesto_asignado = $this->presupuesto_asignado;
   $unformatted_value_vlr_pago_periodico = $this->vlr_pago_periodico;
   $unformatted_value_item_pago_periodico = $this->item_pago_periodico;
   $unformatted_value_tiempo_entrega_mat = $this->tiempo_entrega_mat;
   $unformatted_value_val_iva = $this->val_iva;
   $unformatted_value_admin = $this->admin;
   $unformatted_value_imprevistos = $this->imprevistos;
   $unformatted_value_utilidad = $this->utilidad;
   $unformatted_value_retegarantias = $this->retegarantias;
   $unformatted_value_tiempo_meses = $this->tiempo_meses;

   $nm_comando = "SELECT  	s.login, 	(SELECT CONCAT(p.primer_nombre,' ', p.segundo_nombre, ' ', p.primer_apellido, ' ',p.segundo_apellido) FROM empleados p WHERE p.id_t = s.name) AS emp FROM sec_users s WHERE s.priv_admin != 'Y' ORDER BY s.login";

   $this->fecha_asignacion = $old_value_fecha_asignacion;
   $this->contratante = $old_value_contratante;
   $this->valor_facturado = $old_value_valor_facturado;
   $this->fecha_inicio = $old_value_fecha_inicio;
   $this->fecha_final = $old_value_fecha_final;
   $this->presupuesto_asignado = $old_value_presupuesto_asignado;
   $this->vlr_pago_periodico = $old_value_vlr_pago_periodico;
   $this->item_pago_periodico = $old_value_item_pago_periodico;
   $this->tiempo_entrega_mat = $old_value_tiempo_entrega_mat;
   $this->val_iva = $old_value_val_iva;
   $this->admin = $old_value_admin;
   $this->imprevistos = $old_value_imprevistos;
   $this->utilidad = $old_value_utilidad;
   $this->retegarantias = $old_value_retegarantias;
   $this->tiempo_meses = $old_value_tiempo_meses;

   $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_comando;
   $_SESSION['scriptcase']['sc_sql_ult_conexao'] = '';
   if ($nm_comando != "" && $rs = $this->Db->Execute($nm_comando))
   {
       while (!$rs->EOF) 
       { 
              $nmgp_def_dados .= $rs->fields[1] . "?#?" ; 
              $nmgp_def_dados .= $rs->fields[0] . "?#?N?@?" ; 
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos']['Lookup_crea_ods'][] = $rs->fields[0];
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
   $crea_ods_look = ""; 
   $todox = str_replace("?#?@?#?", "?#?@ ?#?", trim($nmgp_def_dados)) ; 
   $todo  = explode("?@?", $todox) ; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->crea_ods_1))
          {
              foreach ($this->crea_ods_1 as $tmp_crea_ods)
              {
                  if (trim($tmp_crea_ods) === trim($cadaselect[1])) { $crea_ods_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->crea_ods) === trim($cadaselect[1])) { $crea_ods_look .= $cadaselect[0]; } 
          $x++; 
   }

?>
<input type="hidden" name="crea_ods" value="<?php echo $this->form_encode_input($crea_ods) . "\">" . $crea_ods_look . ""; ?>
<?php } else { ?>
<?php
   $todo = $this->Form_lookup_crea_ods();
   $x = 0 ; 
   $crea_ods_look = ""; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->crea_ods_1))
          {
              foreach ($this->crea_ods_1 as $tmp_crea_ods)
              {
                  if (trim($tmp_crea_ods) === trim($cadaselect[1])) { $crea_ods_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->crea_ods) === trim($cadaselect[1])) { $crea_ods_look .= $cadaselect[0]; } 
          $x++; 
   }
          if (empty($crea_ods_look))
          {
              $crea_ods_look = $this->crea_ods;
          }
   $x = 0; 
   echo "<span id=\"id_read_on_crea_ods\" class=\"css_crea_ods_line\" style=\"" .  $sStyleReadLab_crea_ods . "\">" . $this->form_format_readonly("crea_ods", $this->form_encode_input($crea_ods_look)) . "</span><span id=\"id_read_off_crea_ods\" class=\"css_read_off_crea_ods" . $this->classes_100perc_fields['span_input'] . "\" style=\"white-space: nowrap; " . $sStyleReadInp_crea_ods . "\">";
   echo "<table style=\"display: inline-block\"><tr><td>" ; 
   echo " <span id=\"idAjaxSelect_crea_ods\" class=\"" . $this->classes_100perc_fields['span_select'] . "\"><select class=\"sc-js-input scFormObjectOdd css_crea_ods_obj" . $this->classes_100perc_fields['input'] . "\" style=\"\" id=\"id_sc_field_crea_ods\" name=\"crea_ods_orig\" size=\"7\" multiple onDblClick=\"nm_add_sel('crea_ods_orig', 'crea_ods_dest', null);  \" alt=\"{type: 'select', enterTab: false}\">" ; 
   echo "\r" ; 
   while (!empty($todo[$x]) && !$nm_nao_carga) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          echo "  <option value=\"$cadaselect[1]\"" ; 
          foreach ($this->crea_ods_1 as $Dados)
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
   echo "<div class='scBtnPassField' id='crea_ods_all_right'>";
   echo         $sCondStyle = '';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "bpassfld_rightall", "nm_add_all('crea_ods_orig', 'crea_ods_dest', null);    return false;", "nm_add_all('crea_ods_orig', 'crea_ods_dest', null);    return false;", "Bbpassfld_rightall", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "", "", "", "");?>
 
<?php
;
   echo "</div>";
   echo "<div class='scBtnPassField'>";
   echo         $sCondStyle = '';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "bpassfld_right", "nm_add_sel('crea_ods_orig', 'crea_ods_dest', null);    return false;", "nm_add_sel('crea_ods_orig', 'crea_ods_dest', null);    return false;", "Bbpassfld_righ", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "", "", "", "");?>
 
<?php
;
   echo "</div>";
   echo "<div class='scBtnPassField'>";
   echo         $sCondStyle = '';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "bpassfld_left", "nm_del_sel('crea_ods_dest', 'crea_ods_orig', null);    return false;", "nm_del_sel('crea_ods_dest', 'crea_ods_orig', null);    return false;", "Bbpassfld_left", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "", "", "", "");?>
 
<?php
;
   echo "</div>";
   echo "<div class='scBtnPassField' id='crea_ods_all_left'>";
   echo         $sCondStyle = '';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "bpassfld_leftall", "nm_del_all('crea_ods_dest', 'crea_ods_orig', null);    return false;", "nm_del_all('crea_ods_dest', 'crea_ods_orig', null);    return false;", "Bbpassfld_leftall", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "", "", "", "");?>
 
<?php
;
   echo "</div>";
   echo "</td>";
   echo "<td>";
   echo " <select class=\"sc-js-input scFormObjectOdd css_crea_ods_obj" . $this->classes_100perc_fields['input'] . "\" style=\"\" name=\"crea_ods_dest\"  onBlur=\"scCssBlur(this);\"  onFocus=\"scCssFocus(this);\"  size=7 multiple onDblClick=\"nm_del_sel('crea_ods_dest', 'crea_ods_orig', null);  \" alt=\"{type: 'select', enterTab: false}\">";
   $x = 0 ; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          foreach ($this->crea_ods_1 as $Dados)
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
   echo " <input type=\"hidden\" name=\"crea_ods\" value=\"\">" ; 
   echo "</td></tr></table>";
   echo " <script>document.F1.crea_ods_dest.selectedIndex = -1;</script>" ; 
   echo "\r" ; 
   echo "</span>";
?> 
<?php  }?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_crea_ods_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_crea_ods_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 






<?php $sStyleHidden_crea_ods_dumb = ('' == $sStyleHidden_crea_ods) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_crea_ods_dumb" style="<?php echo $sStyleHidden_crea_ods_dumb; ?>"></TD>
   </tr>
<?php $sc_hidden_no = 1; ?>
</TABLE></div><!-- bloco_f -->
   <a name="bloco_5"></a>
<div id="div_hidden_bloco_5" style="display: none; width: 1px; height: 0px; overflow: scroll"><!-- bloco_c -->
<TABLE align="center" id="hidden_bloco_5" class="scFormTable<?php echo $this->classes_100perc_fields['table'] ?>" width="100%" style="height: 100%;"><?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
   if (!isset($this->nm_new_label['crea_req']))
   {
       $this->nm_new_label['crea_req'] = "Personal encargado de crear requisiciones";
   }
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $crea_req = $this->crea_req;
   $sStyleHidden_crea_req = '';
   if (isset($this->nmgp_cmp_hidden['crea_req']) && $this->nmgp_cmp_hidden['crea_req'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['crea_req']);
       $sStyleHidden_crea_req = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_crea_req = 'display: none;';
   $sStyleReadInp_crea_req = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['crea_req']) && $this->nmgp_cmp_readonly['crea_req'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['crea_req']);
       $sStyleReadLab_crea_req = '';
       $sStyleReadInp_crea_req = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['crea_req']) && $this->nmgp_cmp_hidden['crea_req'] == 'off') { $sc_hidden_yes++; ?>
<input type=hidden name="crea_req" value="<?php echo $this->form_encode_input($this->crea_req) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>
<?php  $this->crea_req_1 = explode(",", trim($this->crea_req)) ; ?>
    <TD class="scFormDataOdd css_crea_req_line" id="hidden_field_data_crea_req" style="<?php echo $sStyleHidden_crea_req; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_crea_req_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_crea_req_label" style=""><span id="id_label_crea_req"><?php echo $this->nm_new_label['crea_req']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["crea_req"]) &&  $this->nmgp_cmp_readonly["crea_req"] == "on") { 
 
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos']['Lookup_crea_req']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos']['Lookup_crea_req'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos']['Lookup_crea_req']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos']['Lookup_crea_req'] = array(); 
}
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos']['Lookup_crea_req']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos']['Lookup_crea_req'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos']['Lookup_crea_req']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos']['Lookup_crea_req'] = array(); 
    }

   $old_value_fecha_asignacion = $this->fecha_asignacion;
   $old_value_contratante = $this->contratante;
   $old_value_valor_facturado = $this->valor_facturado;
   $old_value_fecha_inicio = $this->fecha_inicio;
   $old_value_fecha_final = $this->fecha_final;
   $old_value_presupuesto_asignado = $this->presupuesto_asignado;
   $old_value_vlr_pago_periodico = $this->vlr_pago_periodico;
   $old_value_item_pago_periodico = $this->item_pago_periodico;
   $old_value_tiempo_entrega_mat = $this->tiempo_entrega_mat;
   $old_value_val_iva = $this->val_iva;
   $old_value_admin = $this->admin;
   $old_value_imprevistos = $this->imprevistos;
   $old_value_utilidad = $this->utilidad;
   $old_value_retegarantias = $this->retegarantias;
   $old_value_tiempo_meses = $this->tiempo_meses;
   $this->nm_tira_formatacao();
   $this->nm_converte_datas(false);


   $unformatted_value_fecha_asignacion = $this->fecha_asignacion;
   $unformatted_value_contratante = $this->contratante;
   $unformatted_value_valor_facturado = $this->valor_facturado;
   $unformatted_value_fecha_inicio = $this->fecha_inicio;
   $unformatted_value_fecha_final = $this->fecha_final;
   $unformatted_value_presupuesto_asignado = $this->presupuesto_asignado;
   $unformatted_value_vlr_pago_periodico = $this->vlr_pago_periodico;
   $unformatted_value_item_pago_periodico = $this->item_pago_periodico;
   $unformatted_value_tiempo_entrega_mat = $this->tiempo_entrega_mat;
   $unformatted_value_val_iva = $this->val_iva;
   $unformatted_value_admin = $this->admin;
   $unformatted_value_imprevistos = $this->imprevistos;
   $unformatted_value_utilidad = $this->utilidad;
   $unformatted_value_retegarantias = $this->retegarantias;
   $unformatted_value_tiempo_meses = $this->tiempo_meses;

   $nm_comando = "SELECT  	s.login, 	(SELECT CONCAT(p.primer_nombre,' ', p.segundo_nombre, ' ', p.primer_apellido, ' ',p.segundo_apellido) FROM empleados p WHERE p.id_t = s.name) AS emp FROM sec_users s WHERE s.priv_admin != 'Y' ORDER BY s.login";

   $this->fecha_asignacion = $old_value_fecha_asignacion;
   $this->contratante = $old_value_contratante;
   $this->valor_facturado = $old_value_valor_facturado;
   $this->fecha_inicio = $old_value_fecha_inicio;
   $this->fecha_final = $old_value_fecha_final;
   $this->presupuesto_asignado = $old_value_presupuesto_asignado;
   $this->vlr_pago_periodico = $old_value_vlr_pago_periodico;
   $this->item_pago_periodico = $old_value_item_pago_periodico;
   $this->tiempo_entrega_mat = $old_value_tiempo_entrega_mat;
   $this->val_iva = $old_value_val_iva;
   $this->admin = $old_value_admin;
   $this->imprevistos = $old_value_imprevistos;
   $this->utilidad = $old_value_utilidad;
   $this->retegarantias = $old_value_retegarantias;
   $this->tiempo_meses = $old_value_tiempo_meses;

   $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_comando;
   $_SESSION['scriptcase']['sc_sql_ult_conexao'] = '';
   if ($nm_comando != "" && $rs = $this->Db->Execute($nm_comando))
   {
       while (!$rs->EOF) 
       { 
              $nmgp_def_dados .= $rs->fields[1] . "?#?" ; 
              $nmgp_def_dados .= $rs->fields[0] . "?#?N?@?" ; 
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos']['Lookup_crea_req'][] = $rs->fields[0];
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
   $crea_req_look = ""; 
   $todox = str_replace("?#?@?#?", "?#?@ ?#?", trim($nmgp_def_dados)) ; 
   $todo  = explode("?@?", $todox) ; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->crea_req_1))
          {
              foreach ($this->crea_req_1 as $tmp_crea_req)
              {
                  if (trim($tmp_crea_req) === trim($cadaselect[1])) { $crea_req_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->crea_req) === trim($cadaselect[1])) { $crea_req_look .= $cadaselect[0]; } 
          $x++; 
   }

?>
<input type="hidden" name="crea_req" value="<?php echo $this->form_encode_input($crea_req) . "\">" . $crea_req_look . ""; ?>
<?php } else { ?>
<?php
   $todo = $this->Form_lookup_crea_req();
   $x = 0 ; 
   $crea_req_look = ""; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->crea_req_1))
          {
              foreach ($this->crea_req_1 as $tmp_crea_req)
              {
                  if (trim($tmp_crea_req) === trim($cadaselect[1])) { $crea_req_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->crea_req) === trim($cadaselect[1])) { $crea_req_look .= $cadaselect[0]; } 
          $x++; 
   }
          if (empty($crea_req_look))
          {
              $crea_req_look = $this->crea_req;
          }
   $x = 0; 
   echo "<span id=\"id_read_on_crea_req\" class=\"css_crea_req_line\" style=\"" .  $sStyleReadLab_crea_req . "\">" . $this->form_format_readonly("crea_req", $this->form_encode_input($crea_req_look)) . "</span><span id=\"id_read_off_crea_req\" class=\"css_read_off_crea_req" . $this->classes_100perc_fields['span_input'] . "\" style=\"white-space: nowrap; " . $sStyleReadInp_crea_req . "\">";
   echo "<table style=\"display: inline-block\"><tr><td>" ; 
   echo " <span id=\"idAjaxSelect_crea_req\" class=\"" . $this->classes_100perc_fields['span_select'] . "\"><select class=\"sc-js-input scFormObjectOdd css_crea_req_obj" . $this->classes_100perc_fields['input'] . "\" style=\"\" id=\"id_sc_field_crea_req\" name=\"crea_req_orig\" size=\"7\" multiple onDblClick=\"nm_add_sel('crea_req_orig', 'crea_req_dest', null);  \" alt=\"{type: 'select', enterTab: false}\">" ; 
   echo "\r" ; 
   while (!empty($todo[$x]) && !$nm_nao_carga) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          echo "  <option value=\"$cadaselect[1]\"" ; 
          foreach ($this->crea_req_1 as $Dados)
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
   echo "<div class='scBtnPassField' id='crea_req_all_right'>";
   echo         $sCondStyle = '';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "bpassfld_rightall", "nm_add_all('crea_req_orig', 'crea_req_dest', null);    return false;", "nm_add_all('crea_req_orig', 'crea_req_dest', null);    return false;", "Bbpassfld_rightall", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "", "", "", "");?>
 
<?php
;
   echo "</div>";
   echo "<div class='scBtnPassField'>";
   echo         $sCondStyle = '';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "bpassfld_right", "nm_add_sel('crea_req_orig', 'crea_req_dest', null);    return false;", "nm_add_sel('crea_req_orig', 'crea_req_dest', null);    return false;", "Bbpassfld_righ", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "", "", "", "");?>
 
<?php
;
   echo "</div>";
   echo "<div class='scBtnPassField'>";
   echo         $sCondStyle = '';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "bpassfld_left", "nm_del_sel('crea_req_dest', 'crea_req_orig', null);    return false;", "nm_del_sel('crea_req_dest', 'crea_req_orig', null);    return false;", "Bbpassfld_left", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "", "", "", "");?>
 
<?php
;
   echo "</div>";
   echo "<div class='scBtnPassField' id='crea_req_all_left'>";
   echo         $sCondStyle = '';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "bpassfld_leftall", "nm_del_all('crea_req_dest', 'crea_req_orig', null);    return false;", "nm_del_all('crea_req_dest', 'crea_req_orig', null);    return false;", "Bbpassfld_leftall", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "", "", "", "");?>
 
<?php
;
   echo "</div>";
   echo "</td>";
   echo "<td>";
   echo " <select class=\"sc-js-input scFormObjectOdd css_crea_req_obj" . $this->classes_100perc_fields['input'] . "\" style=\"\" name=\"crea_req_dest\"  onBlur=\"scCssBlur(this);\"  onFocus=\"scCssFocus(this);\"  size=7 multiple onDblClick=\"nm_del_sel('crea_req_dest', 'crea_req_orig', null);  \" alt=\"{type: 'select', enterTab: false}\">";
   $x = 0 ; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          foreach ($this->crea_req_1 as $Dados)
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
   echo " <input type=\"hidden\" name=\"crea_req\" value=\"\">" ; 
   echo "</td></tr></table>";
   echo " <script>document.F1.crea_req_dest.selectedIndex = -1;</script>" ; 
   echo "\r" ; 
   echo "</span>";
?> 
<?php  }?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_crea_req_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_crea_req_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 






<?php $sStyleHidden_crea_req_dumb = ('' == $sStyleHidden_crea_req) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_crea_req_dumb" style="<?php echo $sStyleHidden_crea_req_dumb; ?>"></TD>
   </tr>
<?php $sc_hidden_no = 1; ?>
</TABLE></div><!-- bloco_f -->
   <a name="bloco_6"></a>
<div id="div_hidden_bloco_6" style="display: none; width: 1px; height: 0px; overflow: scroll"><!-- bloco_c -->
<TABLE align="center" id="hidden_bloco_6" class="scFormTable<?php echo $this->classes_100perc_fields['table'] ?>" width="100%" style="height: 100%;"><?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
   if (!isset($this->nm_new_label['aprobadores_rq']))
   {
       $this->nm_new_label['aprobadores_rq'] = "Personal autorizado para aprobar requisiciones";
   }
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $aprobadores_rq = $this->aprobadores_rq;
   $sStyleHidden_aprobadores_rq = '';
   if (isset($this->nmgp_cmp_hidden['aprobadores_rq']) && $this->nmgp_cmp_hidden['aprobadores_rq'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['aprobadores_rq']);
       $sStyleHidden_aprobadores_rq = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_aprobadores_rq = 'display: none;';
   $sStyleReadInp_aprobadores_rq = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['aprobadores_rq']) && $this->nmgp_cmp_readonly['aprobadores_rq'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['aprobadores_rq']);
       $sStyleReadLab_aprobadores_rq = '';
       $sStyleReadInp_aprobadores_rq = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['aprobadores_rq']) && $this->nmgp_cmp_hidden['aprobadores_rq'] == 'off') { $sc_hidden_yes++; ?>
<input type=hidden name="aprobadores_rq" value="<?php echo $this->form_encode_input($this->aprobadores_rq) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>
<?php  $this->aprobadores_rq_1 = explode(",", trim($this->aprobadores_rq)) ; ?>
    <TD class="scFormDataOdd css_aprobadores_rq_line" id="hidden_field_data_aprobadores_rq" style="<?php echo $sStyleHidden_aprobadores_rq; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_aprobadores_rq_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_aprobadores_rq_label" style=""><span id="id_label_aprobadores_rq"><?php echo $this->nm_new_label['aprobadores_rq']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["aprobadores_rq"]) &&  $this->nmgp_cmp_readonly["aprobadores_rq"] == "on") { 
 
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos']['Lookup_aprobadores_rq']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos']['Lookup_aprobadores_rq'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos']['Lookup_aprobadores_rq']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos']['Lookup_aprobadores_rq'] = array(); 
}
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos']['Lookup_aprobadores_rq']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos']['Lookup_aprobadores_rq'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos']['Lookup_aprobadores_rq']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos']['Lookup_aprobadores_rq'] = array(); 
    }

   $old_value_fecha_asignacion = $this->fecha_asignacion;
   $old_value_contratante = $this->contratante;
   $old_value_valor_facturado = $this->valor_facturado;
   $old_value_fecha_inicio = $this->fecha_inicio;
   $old_value_fecha_final = $this->fecha_final;
   $old_value_presupuesto_asignado = $this->presupuesto_asignado;
   $old_value_vlr_pago_periodico = $this->vlr_pago_periodico;
   $old_value_item_pago_periodico = $this->item_pago_periodico;
   $old_value_tiempo_entrega_mat = $this->tiempo_entrega_mat;
   $old_value_val_iva = $this->val_iva;
   $old_value_admin = $this->admin;
   $old_value_imprevistos = $this->imprevistos;
   $old_value_utilidad = $this->utilidad;
   $old_value_retegarantias = $this->retegarantias;
   $old_value_tiempo_meses = $this->tiempo_meses;
   $this->nm_tira_formatacao();
   $this->nm_converte_datas(false);


   $unformatted_value_fecha_asignacion = $this->fecha_asignacion;
   $unformatted_value_contratante = $this->contratante;
   $unformatted_value_valor_facturado = $this->valor_facturado;
   $unformatted_value_fecha_inicio = $this->fecha_inicio;
   $unformatted_value_fecha_final = $this->fecha_final;
   $unformatted_value_presupuesto_asignado = $this->presupuesto_asignado;
   $unformatted_value_vlr_pago_periodico = $this->vlr_pago_periodico;
   $unformatted_value_item_pago_periodico = $this->item_pago_periodico;
   $unformatted_value_tiempo_entrega_mat = $this->tiempo_entrega_mat;
   $unformatted_value_val_iva = $this->val_iva;
   $unformatted_value_admin = $this->admin;
   $unformatted_value_imprevistos = $this->imprevistos;
   $unformatted_value_utilidad = $this->utilidad;
   $unformatted_value_retegarantias = $this->retegarantias;
   $unformatted_value_tiempo_meses = $this->tiempo_meses;

   $nm_comando = "SELECT  	s.login, 	(SELECT CONCAT(p.primer_nombre,' ', p.segundo_nombre, ' ', p.primer_apellido, ' ',p.segundo_apellido) FROM empleados p WHERE p.id_t = s.name) AS emp FROM sec_users s WHERE s.priv_admin != 'Y' ORDER BY s.login";

   $this->fecha_asignacion = $old_value_fecha_asignacion;
   $this->contratante = $old_value_contratante;
   $this->valor_facturado = $old_value_valor_facturado;
   $this->fecha_inicio = $old_value_fecha_inicio;
   $this->fecha_final = $old_value_fecha_final;
   $this->presupuesto_asignado = $old_value_presupuesto_asignado;
   $this->vlr_pago_periodico = $old_value_vlr_pago_periodico;
   $this->item_pago_periodico = $old_value_item_pago_periodico;
   $this->tiempo_entrega_mat = $old_value_tiempo_entrega_mat;
   $this->val_iva = $old_value_val_iva;
   $this->admin = $old_value_admin;
   $this->imprevistos = $old_value_imprevistos;
   $this->utilidad = $old_value_utilidad;
   $this->retegarantias = $old_value_retegarantias;
   $this->tiempo_meses = $old_value_tiempo_meses;

   $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_comando;
   $_SESSION['scriptcase']['sc_sql_ult_conexao'] = '';
   if ($nm_comando != "" && $rs = $this->Db->Execute($nm_comando))
   {
       while (!$rs->EOF) 
       { 
              $nmgp_def_dados .= $rs->fields[1] . "?#?" ; 
              $nmgp_def_dados .= $rs->fields[0] . "?#?N?@?" ; 
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos']['Lookup_aprobadores_rq'][] = $rs->fields[0];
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
   $aprobadores_rq_look = ""; 
   $todox = str_replace("?#?@?#?", "?#?@ ?#?", trim($nmgp_def_dados)) ; 
   $todo  = explode("?@?", $todox) ; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->aprobadores_rq_1))
          {
              foreach ($this->aprobadores_rq_1 as $tmp_aprobadores_rq)
              {
                  if (trim($tmp_aprobadores_rq) === trim($cadaselect[1])) { $aprobadores_rq_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->aprobadores_rq) === trim($cadaselect[1])) { $aprobadores_rq_look .= $cadaselect[0]; } 
          $x++; 
   }

?>
<input type="hidden" name="aprobadores_rq" value="<?php echo $this->form_encode_input($aprobadores_rq) . "\">" . $aprobadores_rq_look . ""; ?>
<?php } else { ?>
<?php
   $todo = $this->Form_lookup_aprobadores_rq();
   $x = 0 ; 
   $aprobadores_rq_look = ""; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->aprobadores_rq_1))
          {
              foreach ($this->aprobadores_rq_1 as $tmp_aprobadores_rq)
              {
                  if (trim($tmp_aprobadores_rq) === trim($cadaselect[1])) { $aprobadores_rq_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->aprobadores_rq) === trim($cadaselect[1])) { $aprobadores_rq_look .= $cadaselect[0]; } 
          $x++; 
   }
          if (empty($aprobadores_rq_look))
          {
              $aprobadores_rq_look = $this->aprobadores_rq;
          }
   $x = 0; 
   echo "<span id=\"id_read_on_aprobadores_rq\" class=\"css_aprobadores_rq_line\" style=\"" .  $sStyleReadLab_aprobadores_rq . "\">" . $this->form_format_readonly("aprobadores_rq", $this->form_encode_input($aprobadores_rq_look)) . "</span><span id=\"id_read_off_aprobadores_rq\" class=\"css_read_off_aprobadores_rq" . $this->classes_100perc_fields['span_input'] . "\" style=\"white-space: nowrap; " . $sStyleReadInp_aprobadores_rq . "\">";
   echo "<table style=\"display: inline-block\"><tr><td>" ; 
   echo " <span id=\"idAjaxSelect_aprobadores_rq\" class=\"" . $this->classes_100perc_fields['span_select'] . "\"><select class=\"sc-js-input scFormObjectOdd css_aprobadores_rq_obj" . $this->classes_100perc_fields['input'] . "\" style=\"\" id=\"id_sc_field_aprobadores_rq\" name=\"aprobadores_rq_orig\" size=\"7\" multiple onDblClick=\"nm_add_sel('aprobadores_rq_orig', 'aprobadores_rq_dest', null);  \" alt=\"{type: 'select', enterTab: false}\">" ; 
   echo "\r" ; 
   while (!empty($todo[$x]) && !$nm_nao_carga) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          echo "  <option value=\"$cadaselect[1]\"" ; 
          foreach ($this->aprobadores_rq_1 as $Dados)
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
   echo "<div class='scBtnPassField' id='aprobadores_rq_all_right'>";
   echo         $sCondStyle = '';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "bpassfld_rightall", "nm_add_all('aprobadores_rq_orig', 'aprobadores_rq_dest', null);    return false;", "nm_add_all('aprobadores_rq_orig', 'aprobadores_rq_dest', null);    return false;", "Bbpassfld_rightall", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "", "", "", "");?>
 
<?php
;
   echo "</div>";
   echo "<div class='scBtnPassField'>";
   echo         $sCondStyle = '';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "bpassfld_right", "nm_add_sel('aprobadores_rq_orig', 'aprobadores_rq_dest', null);    return false;", "nm_add_sel('aprobadores_rq_orig', 'aprobadores_rq_dest', null);    return false;", "Bbpassfld_righ", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "", "", "", "");?>
 
<?php
;
   echo "</div>";
   echo "<div class='scBtnPassField'>";
   echo         $sCondStyle = '';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "bpassfld_left", "nm_del_sel('aprobadores_rq_dest', 'aprobadores_rq_orig', null);    return false;", "nm_del_sel('aprobadores_rq_dest', 'aprobadores_rq_orig', null);    return false;", "Bbpassfld_left", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "", "", "", "");?>
 
<?php
;
   echo "</div>";
   echo "<div class='scBtnPassField' id='aprobadores_rq_all_left'>";
   echo         $sCondStyle = '';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "bpassfld_leftall", "nm_del_all('aprobadores_rq_dest', 'aprobadores_rq_orig', null);    return false;", "nm_del_all('aprobadores_rq_dest', 'aprobadores_rq_orig', null);    return false;", "Bbpassfld_leftall", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "", "", "", "");?>
 
<?php
;
   echo "</div>";
   echo "</td>";
   echo "<td>";
   echo " <select class=\"sc-js-input scFormObjectOdd css_aprobadores_rq_obj" . $this->classes_100perc_fields['input'] . "\" style=\"\" name=\"aprobadores_rq_dest\"  onBlur=\"scCssBlur(this);\"  onFocus=\"scCssFocus(this);\"  size=7 multiple onDblClick=\"nm_del_sel('aprobadores_rq_dest', 'aprobadores_rq_orig', null);  \" alt=\"{type: 'select', enterTab: false}\">";
   $x = 0 ; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          foreach ($this->aprobadores_rq_1 as $Dados)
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
   echo " <input type=\"hidden\" name=\"aprobadores_rq\" value=\"\">" ; 
   echo "</td></tr></table>";
   echo " <script>document.F1.aprobadores_rq_dest.selectedIndex = -1;</script>" ; 
   echo "\r" ; 
   echo "</span>";
?> 
<?php  }?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_aprobadores_rq_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_aprobadores_rq_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 






<?php $sStyleHidden_aprobadores_rq_dumb = ('' == $sStyleHidden_aprobadores_rq) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_aprobadores_rq_dumb" style="<?php echo $sStyleHidden_aprobadores_rq_dumb; ?>"></TD>
   </tr>
<?php $sc_hidden_no = 1; ?>
</TABLE></div><!-- bloco_f -->
   <a name="bloco_7"></a>
<div id="div_hidden_bloco_7" style="display: none; width: 1px; height: 0px; overflow: scroll"><!-- bloco_c -->
<TABLE align="center" id="hidden_bloco_7" class="scFormTable<?php echo $this->classes_100perc_fields['table'] ?>" width="100%" style="height: 100%;"><?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
   if (!isset($this->nm_new_label['autoriza_rq']))
   {
       $this->nm_new_label['autoriza_rq'] = "Personal autorizado para requisiciones";
   }
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $autoriza_rq = $this->autoriza_rq;
   $sStyleHidden_autoriza_rq = '';
   if (isset($this->nmgp_cmp_hidden['autoriza_rq']) && $this->nmgp_cmp_hidden['autoriza_rq'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['autoriza_rq']);
       $sStyleHidden_autoriza_rq = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_autoriza_rq = 'display: none;';
   $sStyleReadInp_autoriza_rq = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['autoriza_rq']) && $this->nmgp_cmp_readonly['autoriza_rq'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['autoriza_rq']);
       $sStyleReadLab_autoriza_rq = '';
       $sStyleReadInp_autoriza_rq = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['autoriza_rq']) && $this->nmgp_cmp_hidden['autoriza_rq'] == 'off') { $sc_hidden_yes++; ?>
<input type=hidden name="autoriza_rq" value="<?php echo $this->form_encode_input($this->autoriza_rq) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>
<?php  $this->autoriza_rq_1 = explode(",", trim($this->autoriza_rq)) ; ?>
    <TD class="scFormDataOdd css_autoriza_rq_line" id="hidden_field_data_autoriza_rq" style="<?php echo $sStyleHidden_autoriza_rq; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_autoriza_rq_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_autoriza_rq_label" style=""><span id="id_label_autoriza_rq"><?php echo $this->nm_new_label['autoriza_rq']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["autoriza_rq"]) &&  $this->nmgp_cmp_readonly["autoriza_rq"] == "on") { 
 
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos']['Lookup_autoriza_rq']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos']['Lookup_autoriza_rq'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos']['Lookup_autoriza_rq']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos']['Lookup_autoriza_rq'] = array(); 
}
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos']['Lookup_autoriza_rq']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos']['Lookup_autoriza_rq'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos']['Lookup_autoriza_rq']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos']['Lookup_autoriza_rq'] = array(); 
    }

   $old_value_fecha_asignacion = $this->fecha_asignacion;
   $old_value_contratante = $this->contratante;
   $old_value_valor_facturado = $this->valor_facturado;
   $old_value_fecha_inicio = $this->fecha_inicio;
   $old_value_fecha_final = $this->fecha_final;
   $old_value_presupuesto_asignado = $this->presupuesto_asignado;
   $old_value_vlr_pago_periodico = $this->vlr_pago_periodico;
   $old_value_item_pago_periodico = $this->item_pago_periodico;
   $old_value_tiempo_entrega_mat = $this->tiempo_entrega_mat;
   $old_value_val_iva = $this->val_iva;
   $old_value_admin = $this->admin;
   $old_value_imprevistos = $this->imprevistos;
   $old_value_utilidad = $this->utilidad;
   $old_value_retegarantias = $this->retegarantias;
   $old_value_tiempo_meses = $this->tiempo_meses;
   $this->nm_tira_formatacao();
   $this->nm_converte_datas(false);


   $unformatted_value_fecha_asignacion = $this->fecha_asignacion;
   $unformatted_value_contratante = $this->contratante;
   $unformatted_value_valor_facturado = $this->valor_facturado;
   $unformatted_value_fecha_inicio = $this->fecha_inicio;
   $unformatted_value_fecha_final = $this->fecha_final;
   $unformatted_value_presupuesto_asignado = $this->presupuesto_asignado;
   $unformatted_value_vlr_pago_periodico = $this->vlr_pago_periodico;
   $unformatted_value_item_pago_periodico = $this->item_pago_periodico;
   $unformatted_value_tiempo_entrega_mat = $this->tiempo_entrega_mat;
   $unformatted_value_val_iva = $this->val_iva;
   $unformatted_value_admin = $this->admin;
   $unformatted_value_imprevistos = $this->imprevistos;
   $unformatted_value_utilidad = $this->utilidad;
   $unformatted_value_retegarantias = $this->retegarantias;
   $unformatted_value_tiempo_meses = $this->tiempo_meses;

   $nm_comando = "SELECT  	s.login, 	(SELECT CONCAT(p.primer_nombre,' ', p.segundo_nombre, ' ', p.primer_apellido, ' ',p.segundo_apellido) FROM empleados p WHERE p.id_t = s.name) AS emp FROM sec_users s WHERE s.priv_admin != 'Y' ORDER BY s.login";

   $this->fecha_asignacion = $old_value_fecha_asignacion;
   $this->contratante = $old_value_contratante;
   $this->valor_facturado = $old_value_valor_facturado;
   $this->fecha_inicio = $old_value_fecha_inicio;
   $this->fecha_final = $old_value_fecha_final;
   $this->presupuesto_asignado = $old_value_presupuesto_asignado;
   $this->vlr_pago_periodico = $old_value_vlr_pago_periodico;
   $this->item_pago_periodico = $old_value_item_pago_periodico;
   $this->tiempo_entrega_mat = $old_value_tiempo_entrega_mat;
   $this->val_iva = $old_value_val_iva;
   $this->admin = $old_value_admin;
   $this->imprevistos = $old_value_imprevistos;
   $this->utilidad = $old_value_utilidad;
   $this->retegarantias = $old_value_retegarantias;
   $this->tiempo_meses = $old_value_tiempo_meses;

   $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_comando;
   $_SESSION['scriptcase']['sc_sql_ult_conexao'] = '';
   if ($nm_comando != "" && $rs = $this->Db->Execute($nm_comando))
   {
       while (!$rs->EOF) 
       { 
              $nmgp_def_dados .= $rs->fields[1] . "?#?" ; 
              $nmgp_def_dados .= $rs->fields[0] . "?#?N?@?" ; 
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos']['Lookup_autoriza_rq'][] = $rs->fields[0];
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
   $autoriza_rq_look = ""; 
   $todox = str_replace("?#?@?#?", "?#?@ ?#?", trim($nmgp_def_dados)) ; 
   $todo  = explode("?@?", $todox) ; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->autoriza_rq_1))
          {
              foreach ($this->autoriza_rq_1 as $tmp_autoriza_rq)
              {
                  if (trim($tmp_autoriza_rq) === trim($cadaselect[1])) { $autoriza_rq_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->autoriza_rq) === trim($cadaselect[1])) { $autoriza_rq_look .= $cadaselect[0]; } 
          $x++; 
   }

?>
<input type="hidden" name="autoriza_rq" value="<?php echo $this->form_encode_input($autoriza_rq) . "\">" . $autoriza_rq_look . ""; ?>
<?php } else { ?>
<?php
   $todo = $this->Form_lookup_autoriza_rq();
   $x = 0 ; 
   $autoriza_rq_look = ""; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->autoriza_rq_1))
          {
              foreach ($this->autoriza_rq_1 as $tmp_autoriza_rq)
              {
                  if (trim($tmp_autoriza_rq) === trim($cadaselect[1])) { $autoriza_rq_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->autoriza_rq) === trim($cadaselect[1])) { $autoriza_rq_look .= $cadaselect[0]; } 
          $x++; 
   }
          if (empty($autoriza_rq_look))
          {
              $autoriza_rq_look = $this->autoriza_rq;
          }
   $x = 0; 
   echo "<span id=\"id_read_on_autoriza_rq\" class=\"css_autoriza_rq_line\" style=\"" .  $sStyleReadLab_autoriza_rq . "\">" . $this->form_format_readonly("autoriza_rq", $this->form_encode_input($autoriza_rq_look)) . "</span><span id=\"id_read_off_autoriza_rq\" class=\"css_read_off_autoriza_rq" . $this->classes_100perc_fields['span_input'] . "\" style=\"white-space: nowrap; " . $sStyleReadInp_autoriza_rq . "\">";
   echo "<table style=\"display: inline-block\"><tr><td>" ; 
   echo " <span id=\"idAjaxSelect_autoriza_rq\" class=\"" . $this->classes_100perc_fields['span_select'] . "\"><select class=\"sc-js-input scFormObjectOdd css_autoriza_rq_obj" . $this->classes_100perc_fields['input'] . "\" style=\"\" id=\"id_sc_field_autoriza_rq\" name=\"autoriza_rq_orig\" size=\"7\" multiple onDblClick=\"nm_add_sel('autoriza_rq_orig', 'autoriza_rq_dest', null);  \" alt=\"{type: 'select', enterTab: false}\">" ; 
   echo "\r" ; 
   while (!empty($todo[$x]) && !$nm_nao_carga) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          echo "  <option value=\"$cadaselect[1]\"" ; 
          foreach ($this->autoriza_rq_1 as $Dados)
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
   echo "<div class='scBtnPassField' id='autoriza_rq_all_right'>";
   echo         $sCondStyle = '';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "bpassfld_rightall", "nm_add_all('autoriza_rq_orig', 'autoriza_rq_dest', null);    return false;", "nm_add_all('autoriza_rq_orig', 'autoriza_rq_dest', null);    return false;", "Bbpassfld_rightall", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "", "", "", "");?>
 
<?php
;
   echo "</div>";
   echo "<div class='scBtnPassField'>";
   echo         $sCondStyle = '';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "bpassfld_right", "nm_add_sel('autoriza_rq_orig', 'autoriza_rq_dest', null);    return false;", "nm_add_sel('autoriza_rq_orig', 'autoriza_rq_dest', null);    return false;", "Bbpassfld_righ", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "", "", "", "");?>
 
<?php
;
   echo "</div>";
   echo "<div class='scBtnPassField'>";
   echo         $sCondStyle = '';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "bpassfld_left", "nm_del_sel('autoriza_rq_dest', 'autoriza_rq_orig', null);    return false;", "nm_del_sel('autoriza_rq_dest', 'autoriza_rq_orig', null);    return false;", "Bbpassfld_left", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "", "", "", "");?>
 
<?php
;
   echo "</div>";
   echo "<div class='scBtnPassField' id='autoriza_rq_all_left'>";
   echo         $sCondStyle = '';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "bpassfld_leftall", "nm_del_all('autoriza_rq_dest', 'autoriza_rq_orig', null);    return false;", "nm_del_all('autoriza_rq_dest', 'autoriza_rq_orig', null);    return false;", "Bbpassfld_leftall", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "", "", "", "");?>
 
<?php
;
   echo "</div>";
   echo "</td>";
   echo "<td>";
   echo " <select class=\"sc-js-input scFormObjectOdd css_autoriza_rq_obj" . $this->classes_100perc_fields['input'] . "\" style=\"\" name=\"autoriza_rq_dest\"  onBlur=\"scCssBlur(this);\"  onFocus=\"scCssFocus(this);\"  size=7 multiple onDblClick=\"nm_del_sel('autoriza_rq_dest', 'autoriza_rq_orig', null);  \" alt=\"{type: 'select', enterTab: false}\">";
   $x = 0 ; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          foreach ($this->autoriza_rq_1 as $Dados)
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
   echo " <input type=\"hidden\" name=\"autoriza_rq\" value=\"\">" ; 
   echo "</td></tr></table>";
   echo " <script>document.F1.autoriza_rq_dest.selectedIndex = -1;</script>" ; 
   echo "\r" ; 
   echo "</span>";
?> 
<?php  }?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_autoriza_rq_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_autoriza_rq_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 






<?php $sStyleHidden_autoriza_rq_dumb = ('' == $sStyleHidden_autoriza_rq) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_autoriza_rq_dumb" style="<?php echo $sStyleHidden_autoriza_rq_dumb; ?>"></TD>
   </tr>
<?php $sc_hidden_no = 1; ?>
</TABLE></div><!-- bloco_f -->
   <a name="bloco_8"></a>
<div id="div_hidden_bloco_8" style="display: none; width: 1px; height: 0px; overflow: scroll"><!-- bloco_c -->
<TABLE align="center" id="hidden_bloco_8" class="scFormTable<?php echo $this->classes_100perc_fields['table'] ?>" width="100%" style="height: 100%;"><?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
   if (!isset($this->nm_new_label['personal_compras']))
   {
       $this->nm_new_label['personal_compras'] = "Personal  encargado para realizar compras";
   }
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $personal_compras = $this->personal_compras;
   $sStyleHidden_personal_compras = '';
   if (isset($this->nmgp_cmp_hidden['personal_compras']) && $this->nmgp_cmp_hidden['personal_compras'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['personal_compras']);
       $sStyleHidden_personal_compras = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_personal_compras = 'display: none;';
   $sStyleReadInp_personal_compras = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['personal_compras']) && $this->nmgp_cmp_readonly['personal_compras'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['personal_compras']);
       $sStyleReadLab_personal_compras = '';
       $sStyleReadInp_personal_compras = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['personal_compras']) && $this->nmgp_cmp_hidden['personal_compras'] == 'off') { $sc_hidden_yes++; ?>
<input type=hidden name="personal_compras" value="<?php echo $this->form_encode_input($this->personal_compras) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>
<?php  $this->personal_compras_1 = explode(",", trim($this->personal_compras)) ; ?>
    <TD class="scFormDataOdd css_personal_compras_line" id="hidden_field_data_personal_compras" style="<?php echo $sStyleHidden_personal_compras; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_personal_compras_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_personal_compras_label" style=""><span id="id_label_personal_compras"><?php echo $this->nm_new_label['personal_compras']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["personal_compras"]) &&  $this->nmgp_cmp_readonly["personal_compras"] == "on") { 
 
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos']['Lookup_personal_compras']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos']['Lookup_personal_compras'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos']['Lookup_personal_compras']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos']['Lookup_personal_compras'] = array(); 
}
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos']['Lookup_personal_compras']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos']['Lookup_personal_compras'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos']['Lookup_personal_compras']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos']['Lookup_personal_compras'] = array(); 
    }

   $old_value_fecha_asignacion = $this->fecha_asignacion;
   $old_value_contratante = $this->contratante;
   $old_value_valor_facturado = $this->valor_facturado;
   $old_value_fecha_inicio = $this->fecha_inicio;
   $old_value_fecha_final = $this->fecha_final;
   $old_value_presupuesto_asignado = $this->presupuesto_asignado;
   $old_value_vlr_pago_periodico = $this->vlr_pago_periodico;
   $old_value_item_pago_periodico = $this->item_pago_periodico;
   $old_value_tiempo_entrega_mat = $this->tiempo_entrega_mat;
   $old_value_val_iva = $this->val_iva;
   $old_value_admin = $this->admin;
   $old_value_imprevistos = $this->imprevistos;
   $old_value_utilidad = $this->utilidad;
   $old_value_retegarantias = $this->retegarantias;
   $old_value_tiempo_meses = $this->tiempo_meses;
   $this->nm_tira_formatacao();
   $this->nm_converte_datas(false);


   $unformatted_value_fecha_asignacion = $this->fecha_asignacion;
   $unformatted_value_contratante = $this->contratante;
   $unformatted_value_valor_facturado = $this->valor_facturado;
   $unformatted_value_fecha_inicio = $this->fecha_inicio;
   $unformatted_value_fecha_final = $this->fecha_final;
   $unformatted_value_presupuesto_asignado = $this->presupuesto_asignado;
   $unformatted_value_vlr_pago_periodico = $this->vlr_pago_periodico;
   $unformatted_value_item_pago_periodico = $this->item_pago_periodico;
   $unformatted_value_tiempo_entrega_mat = $this->tiempo_entrega_mat;
   $unformatted_value_val_iva = $this->val_iva;
   $unformatted_value_admin = $this->admin;
   $unformatted_value_imprevistos = $this->imprevistos;
   $unformatted_value_utilidad = $this->utilidad;
   $unformatted_value_retegarantias = $this->retegarantias;
   $unformatted_value_tiempo_meses = $this->tiempo_meses;

   $nm_comando = "SELECT  	s.login, 	(SELECT CONCAT(p.primer_nombre,' ', p.segundo_nombre, ' ', p.primer_apellido, ' ',p.segundo_apellido) FROM empleados p WHERE p.id_t = s.name) AS emp FROM sec_users s WHERE s.priv_admin != 'Y' ORDER BY s.login";

   $this->fecha_asignacion = $old_value_fecha_asignacion;
   $this->contratante = $old_value_contratante;
   $this->valor_facturado = $old_value_valor_facturado;
   $this->fecha_inicio = $old_value_fecha_inicio;
   $this->fecha_final = $old_value_fecha_final;
   $this->presupuesto_asignado = $old_value_presupuesto_asignado;
   $this->vlr_pago_periodico = $old_value_vlr_pago_periodico;
   $this->item_pago_periodico = $old_value_item_pago_periodico;
   $this->tiempo_entrega_mat = $old_value_tiempo_entrega_mat;
   $this->val_iva = $old_value_val_iva;
   $this->admin = $old_value_admin;
   $this->imprevistos = $old_value_imprevistos;
   $this->utilidad = $old_value_utilidad;
   $this->retegarantias = $old_value_retegarantias;
   $this->tiempo_meses = $old_value_tiempo_meses;

   $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_comando;
   $_SESSION['scriptcase']['sc_sql_ult_conexao'] = '';
   if ($nm_comando != "" && $rs = $this->Db->Execute($nm_comando))
   {
       while (!$rs->EOF) 
       { 
              $nmgp_def_dados .= $rs->fields[1] . "?#?" ; 
              $nmgp_def_dados .= $rs->fields[0] . "?#?N?@?" ; 
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_gestion_contratos']['Lookup_personal_compras'][] = $rs->fields[0];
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
   $personal_compras_look = ""; 
   $todox = str_replace("?#?@?#?", "?#?@ ?#?", trim($nmgp_def_dados)) ; 
   $todo  = explode("?@?", $todox) ; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->personal_compras_1))
          {
              foreach ($this->personal_compras_1 as $tmp_personal_compras)
              {
                  if (trim($tmp_personal_compras) === trim($cadaselect[1])) { $personal_compras_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->personal_compras) === trim($cadaselect[1])) { $personal_compras_look .= $cadaselect[0]; } 
          $x++; 
   }

?>
<input type="hidden" name="personal_compras" value="<?php echo $this->form_encode_input($personal_compras) . "\">" . $personal_compras_look . ""; ?>
<?php } else { ?>
<?php
   $todo = $this->Form_lookup_personal_compras();
   $x = 0 ; 
   $personal_compras_look = ""; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->personal_compras_1))
          {
              foreach ($this->personal_compras_1 as $tmp_personal_compras)
              {
                  if (trim($tmp_personal_compras) === trim($cadaselect[1])) { $personal_compras_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->personal_compras) === trim($cadaselect[1])) { $personal_compras_look .= $cadaselect[0]; } 
          $x++; 
   }
          if (empty($personal_compras_look))
          {
              $personal_compras_look = $this->personal_compras;
          }
   $x = 0; 
   echo "<span id=\"id_read_on_personal_compras\" class=\"css_personal_compras_line\" style=\"" .  $sStyleReadLab_personal_compras . "\">" . $this->form_format_readonly("personal_compras", $this->form_encode_input($personal_compras_look)) . "</span><span id=\"id_read_off_personal_compras\" class=\"css_read_off_personal_compras" . $this->classes_100perc_fields['span_input'] . "\" style=\"white-space: nowrap; " . $sStyleReadInp_personal_compras . "\">";
   echo "<table style=\"display: inline-block\"><tr><td>" ; 
   echo " <span id=\"idAjaxSelect_personal_compras\" class=\"" . $this->classes_100perc_fields['span_select'] . "\"><select class=\"sc-js-input scFormObjectOdd css_personal_compras_obj" . $this->classes_100perc_fields['input'] . "\" style=\"\" id=\"id_sc_field_personal_compras\" name=\"personal_compras_orig\" size=\"7\" multiple onDblClick=\"nm_add_sel('personal_compras_orig', 'personal_compras_dest', null);  \" alt=\"{type: 'select', enterTab: false}\">" ; 
   echo "\r" ; 
   while (!empty($todo[$x]) && !$nm_nao_carga) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          echo "  <option value=\"$cadaselect[1]\"" ; 
          foreach ($this->personal_compras_1 as $Dados)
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
   echo "<div class='scBtnPassField' id='personal_compras_all_right'>";
   echo         $sCondStyle = '';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "bpassfld_rightall", "nm_add_all('personal_compras_orig', 'personal_compras_dest', null);    return false;", "nm_add_all('personal_compras_orig', 'personal_compras_dest', null);    return false;", "Bbpassfld_rightall", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "", "", "", "");?>
 
<?php
;
   echo "</div>";
   echo "<div class='scBtnPassField'>";
   echo         $sCondStyle = '';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "bpassfld_right", "nm_add_sel('personal_compras_orig', 'personal_compras_dest', null);    return false;", "nm_add_sel('personal_compras_orig', 'personal_compras_dest', null);    return false;", "Bbpassfld_righ", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "", "", "", "");?>
 
<?php
;
   echo "</div>";
   echo "<div class='scBtnPassField'>";
   echo         $sCondStyle = '';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "bpassfld_left", "nm_del_sel('personal_compras_dest', 'personal_compras_orig', null);    return false;", "nm_del_sel('personal_compras_dest', 'personal_compras_orig', null);    return false;", "Bbpassfld_left", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "", "", "", "");?>
 
<?php
;
   echo "</div>";
   echo "<div class='scBtnPassField' id='personal_compras_all_left'>";
   echo         $sCondStyle = '';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "bpassfld_leftall", "nm_del_all('personal_compras_dest', 'personal_compras_orig', null);    return false;", "nm_del_all('personal_compras_dest', 'personal_compras_orig', null);    return false;", "Bbpassfld_leftall", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "", "", "", "");?>
 
<?php
;
   echo "</div>";
   echo "</td>";
   echo "<td>";
   echo " <select class=\"sc-js-input scFormObjectOdd css_personal_compras_obj" . $this->classes_100perc_fields['input'] . "\" style=\"\" name=\"personal_compras_dest\"  onBlur=\"scCssBlur(this);\"  onFocus=\"scCssFocus(this);\"  size=7 multiple onDblClick=\"nm_del_sel('personal_compras_dest', 'personal_compras_orig', null);  \" alt=\"{type: 'select', enterTab: false}\">";
   $x = 0 ; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          foreach ($this->personal_compras_1 as $Dados)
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
   echo " <input type=\"hidden\" name=\"personal_compras\" value=\"\">" ; 
   echo "</td></tr></table>";
   echo " <script>document.F1.personal_compras_dest.selectedIndex = -1;</script>" ; 
   echo "\r" ; 
   echo "</span>";
?> 
<?php  }?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_personal_compras_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_personal_compras_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 






</TABLE></div><!-- bloco_f -->
   </div>
