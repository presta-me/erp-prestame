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
 <TITLE><?php if ('novo' == $this->nmgp_opcao) { echo strip_tags("Ventas por Articulo"); } else { echo strip_tags("Ventas por Articulo"); } ?></TITLE>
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
.css_read_off_fecha1 button {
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
 if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['control_ventas_x_articulo']['embutida_pdf']))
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
 <link rel="stylesheet" type="text/css" href="<?php echo $this->Ini->path_link ?>control_ventas_x_articulo/control_ventas_x_articulo_<?php echo strtolower($_SESSION['scriptcase']['reg_conf']['css_dir']) ?>.css" />

<script>
var scFocusFirstErrorField = false;
var scFocusFirstErrorName  = "<?php echo $this->scFormFocusErrorName; ?>";
</script>

<?php
include_once("control_ventas_x_articulo_sajax_js.php");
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

include_once('control_ventas_x_articulo_jquery.php');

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

  $("#hidden_bloco_4").each(function() {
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
    "hidden_bloco_4": false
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


  $(".sc-ui-autocomp-artic", elem).on("focus", function() {
   var sId = $(this).attr("id").substr(6);
   scEventControl_data[sId]["autocomp"] = true;
  }).on("blur", function() {
   var sId = $(this).attr("id").substr(6), sRow = "artic" != sId ? sId.substr(5) : "";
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
    url: "control_ventas_x_articulo.php",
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
      nmgp_parms: "NM_ajax_opcao?#?autocomp_artic",
      script_case_init: document.F2.script_case_init.value
     }
     return query;
    }
   }
  }).on("change", function(e) {
   var sId = $(this).attr("id").substr(6);
   $("#id_sc_field_" + sId).trigger("change");
  }).on("select2:open", function(e) {
   var sId = $(this).attr("id").substr(6), sRow = "artic" != sId ? sId.substr(5) : "";
   sc_control_ventas_x_articulo_artic_onfocus("id_sc_field_" + sId, sRow);
  }).on("select2:close", function(e) {
   var sId = $(this).attr("id").substr(6);
   $("#id_sc_field_" + sId).trigger("blur");
  }).on("select2:select", function(e) {
   var sId = $(this).attr("id").substr(6);
   $("#id_sc_field_" + sId).val(e.params.data.id);
  });

  $(".sc-ui-autocomp-vendedor", elem).on("focus", function() {
   var sId = $(this).attr("id").substr(6);
   scEventControl_data[sId]["autocomp"] = true;
  }).on("blur", function() {
   var sId = $(this).attr("id").substr(6), sRow = "vendedor" != sId ? sId.substr(8) : "";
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
    url: "control_ventas_x_articulo.php",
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
      nmgp_parms: "NM_ajax_opcao?#?autocomp_vendedor",
      script_case_init: document.F2.script_case_init.value
     }
     return query;
    }
   }
  }).on("change", function(e) {
   var sId = $(this).attr("id").substr(6);
   $("#id_sc_field_" + sId).trigger("change");
  }).on("select2:open", function(e) {
   var sId = $(this).attr("id").substr(6), sRow = "vendedor" != sId ? sId.substr(8) : "";
   sc_control_ventas_x_articulo_vendedor_onfocus("id_sc_field_" + sId, sRow);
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
$str_iframe_body = ('F' == $_SESSION['sc_session'][$this->Ini->sc_page]['control_ventas_x_articulo']['run_iframe'] || 'R' == $_SESSION['sc_session'][$this->Ini->sc_page]['control_ventas_x_articulo']['run_iframe']) ? 'margin: 2px;' : '';
 if (isset($_SESSION['nm_aba_bg_color']))
 {
     $this->Ini->cor_bg_grid = $_SESSION['nm_aba_bg_color'];
     $this->Ini->img_fun_pag = $_SESSION['nm_aba_bg_img'];
 }
if ($GLOBALS["erro_incl"] == 1)
{
    $this->nmgp_opcao = "novo";
    $_SESSION['sc_session'][$this->Ini->sc_page]['control_ventas_x_articulo']['opc_ant'] = "novo";
    $_SESSION['sc_session'][$this->Ini->sc_page]['control_ventas_x_articulo']['recarga'] = "novo";
}
if (empty($_SESSION['sc_session'][$this->Ini->sc_page]['control_ventas_x_articulo']['recarga']))
{
    $opcao_botoes = $this->nmgp_opcao;
}
else
{
    $opcao_botoes = $_SESSION['sc_session'][$this->Ini->sc_page]['control_ventas_x_articulo']['recarga'];
}
    $remove_margin = isset($_SESSION['sc_session'][$this->Ini->sc_page]['control_ventas_x_articulo']['dashboard_info']['remove_margin']) && $_SESSION['sc_session'][$this->Ini->sc_page]['control_ventas_x_articulo']['dashboard_info']['remove_margin'] ? 'margin: 0; ' : '';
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
 include_once("control_ventas_x_articulo_js0.php");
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
<input type="hidden" name="nm_form_submit" value="1">
<input type="hidden" name="nmgp_idioma_novo" value="">
<input type="hidden" name="nmgp_schema_f" value="">
<input type="hidden" name="nmgp_url_saida" value="<?php echo $this->form_encode_input($nmgp_url_saida); ?>">
<input type="hidden" name="bok" value="OK">
<input type="hidden" name="nmgp_opcao" value="">
<input type="hidden" name="nmgp_ancora" value="">
<input type="hidden" name="nmgp_num_form" value="<?php  echo $this->form_encode_input($nmgp_num_form); ?>">
<input type="hidden" name="nmgp_parms" value="">
<input type="hidden" name="script_case_init" value="<?php  echo $this->form_encode_input($this->Ini->sc_page); ?>">
<input type="hidden" name="NM_cancel_return_new" value="<?php echo $this->NM_cancel_return_new ?>">
<input type="hidden" name="csrf_token" value="<?php echo $this->scCsrfGetToken() ?>" />
<input type="hidden" name="_sc_force_mobile" id="sc-id-mobile-control" value="" />
<?php
$_SESSION['scriptcase']['error_span_title']['control_ventas_x_articulo'] = $this->Ini->Error_icon_span;
$_SESSION['scriptcase']['error_icon_title']['control_ventas_x_articulo'] = '' != $this->Ini->Err_ico_title ? $this->Ini->path_icones . '/' . $this->Ini->Err_ico_title : '';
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
<table id="main_table_form"  align="center" cellpadding=0 cellspacing=0  width="35%">
 <tr>
  <td>
  <div class="scFormBorder" style="<?php echo (isset($remove_border) ? $remove_border : ''); ?>">
   <table width='100%' cellspacing=0 cellpadding=0>
<?php
  if (!$this->Embutida_call && (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['control_ventas_x_articulo']['mostra_cab']) || $_SESSION['sc_session'][$this->Ini->sc_page]['control_ventas_x_articulo']['mostra_cab'] != "N") && (!$_SESSION['sc_session'][$this->Ini->sc_page]['control_ventas_x_articulo']['dashboard_info']['under_dashboard'] || !$_SESSION['sc_session'][$this->Ini->sc_page]['control_ventas_x_articulo']['dashboard_info']['compact_mode'] || $_SESSION['sc_session'][$this->Ini->sc_page]['control_ventas_x_articulo']['dashboard_info']['maximized']))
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
        	<td id="lin1_col1" class="scFormHeaderFont"><span><?php if ($this->nmgp_opcao == "novo") { echo "Ventas por Articulo"; } else { echo "Ventas por Articulo"; } ?></span></td>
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
       echo "<div id=\"sc-ui-empty-form\" class=\"scFormPageText\" style=\"padding: 10px; text-align: center; font-weight: bold" . ($this->nmgp_form_empty ? '' : '; display: none') . "\">";
       echo $this->Ini->Nm_lang['lang_errm_empt'];
       echo "</div>";
  if ($this->nmgp_form_empty)
  {
       if (!empty($_SESSION['sc_session'][$this->Ini->sc_page]['control_ventas_x_articulo']['where_filter']))
       {
           $_SESSION['sc_session'][$this->Ini->sc_page]['control_ventas_x_articulo']['empty_filter'] = true;
       }
  }
?>
<?php $sc_hidden_no = 1; $sc_hidden_yes = 0; ?>
   <a name="bloco_0"></a>
   <table width="100%" height="100%" cellpadding="0" cellspacing=0><tr valign="top"><td width="25%" height="">
<div id="div_hidden_bloco_0"><!-- bloco_c -->
<?php
?>
<TABLE align="center" id="hidden_bloco_0" class="scFormTable<?php echo $this->classes_100perc_fields['table'] ?>" width="100%" style="height: 100%;"><?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['nom']))
    {
        $this->nm_new_label['nom'] = "Fecha";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $nom = $this->nom;
   $sStyleHidden_nom = '';
   if (isset($this->nmgp_cmp_hidden['nom']) && $this->nmgp_cmp_hidden['nom'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['nom']);
       $sStyleHidden_nom = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_nom = 'display: none;';
   $sStyleReadInp_nom = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['nom']) && $this->nmgp_cmp_readonly['nom'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['nom']);
       $sStyleReadLab_nom = '';
       $sStyleReadInp_nom = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['nom']) && $this->nmgp_cmp_hidden['nom'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="nom" value="<?php echo $this->form_encode_input($nom) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormLabelOdd scUiLabelWidthFix css_nom_label" id="hidden_field_label_nom" style="<?php echo $sStyleHidden_nom; ?>"><span id="id_label_nom"><?php echo $this->nm_new_label['nom']; ?></span></TD>
    <TD class="scFormDataOdd css_nom_line" id="hidden_field_data_nom" style="<?php echo $sStyleHidden_nom; ?>"><span id="id_ajax_label_nom"><?php echo $nom?></span>
<input type="hidden" name="nom" value="<?php echo $this->form_encode_input($nom); ?>">
</TD>
   <?php }?>

<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 2; ?>" >&nbsp;</TD>
<?php } 
?> 


   </tr>
<?php $sc_hidden_no = 1; ?>
</TABLE></div><!-- bloco_f -->
   </td>
   <td width="15%" height="">
   <a name="bloco_1"></a>
<div id="div_hidden_bloco_1"><!-- bloco_c -->
<TABLE align="center" id="hidden_bloco_1" class="scFormTable<?php echo $this->classes_100perc_fields['table'] ?>" width="100%" style="height: 100%;"><?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
   if (!isset($this->nm_new_label['cond']))
   {
       $this->nm_new_label['cond'] = "";
   }
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $cond = $this->cond;
   $sStyleHidden_cond = '';
   if (isset($this->nmgp_cmp_hidden['cond']) && $this->nmgp_cmp_hidden['cond'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['cond']);
       $sStyleHidden_cond = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_cond = 'display: none;';
   $sStyleReadInp_cond = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['cond']) && $this->nmgp_cmp_readonly['cond'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['cond']);
       $sStyleReadLab_cond = '';
       $sStyleReadInp_cond = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['cond']) && $this->nmgp_cmp_hidden['cond'] == 'off') { $sc_hidden_yes++; ?>
<input type=hidden name="cond" value="<?php echo $this->form_encode_input($this->cond) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormLabelOdd scUiLabelWidthFix css_cond_label" id="hidden_field_label_cond" style="<?php echo $sStyleHidden_cond; ?>"><span id="id_label_cond"><?php echo $this->nm_new_label['cond']; ?></span></TD>
    <TD class="scFormDataOdd css_cond_line" id="hidden_field_data_cond" style="<?php echo $sStyleHidden_cond; ?>">
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["cond"]) &&  $this->nmgp_cmp_readonly["cond"] == "on") { 

$cond_look = "";
 if ($this->cond == "1") { $cond_look .= "Exactamente Igual" ;} 
 if ($this->cond == "2") { $cond_look .= "Entre" ;} 
 if (empty($cond_look)) { $cond_look = $this->cond; }
?>
<input type="hidden" name="cond" value="<?php echo $this->form_encode_input($cond) . "\">" . $cond_look . ""; ?>
<?php } else { ?>
<?php

$cond_look = "";
 if ($this->cond == "1") { $cond_look .= "Exactamente Igual" ;} 
 if ($this->cond == "2") { $cond_look .= "Entre" ;} 
 if (empty($cond_look)) { $cond_look = $this->cond; }
?>
<span id="id_read_on_cond" class="css_cond_line"  style="<?php echo $sStyleReadLab_cond; ?>"><?php echo $this->form_format_readonly("cond", $this->form_encode_input($cond_look)); ?></span><span id="id_read_off_cond" class="css_read_off_cond<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap; <?php echo $sStyleReadInp_cond; ?>">
 <span id="idAjaxSelect_cond" class="<?php echo $this->classes_100perc_fields['span_select'] ?>"><select class="sc-js-input scFormObjectOdd css_cond_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_cond" name="cond" size="1" alt="{type: 'select', enterTab: false}">
 <option  value="1" <?php  if ($this->cond == "1") { echo " selected" ;} ?>>Exactamente Igual</option>
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['control_ventas_x_articulo']['Lookup_cond'][] = '1'; ?>
 <option  value="2" <?php  if ($this->cond == "2") { echo " selected" ;} ?>>Entre</option>
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['control_ventas_x_articulo']['Lookup_cond'][] = '2'; ?>
 </select></span>
</span><?php  }?>
</TD>
   <?php }?>

<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 2; ?>" >&nbsp;</TD>
<?php } 
?> 


   </tr>
<?php $sc_hidden_no = 1; ?>
</TABLE></div><!-- bloco_f -->
   </td>
   <td width="60%" height="">
   <a name="bloco_2"></a>
<div id="div_hidden_bloco_2"><!-- bloco_c -->
<TABLE align="center" id="hidden_bloco_2" class="scFormTable<?php echo $this->classes_100perc_fields['table'] ?>" width="100%" style="height: 100%;"><?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['fecha']))
    {
        $this->nm_new_label['fecha'] = "";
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

    <TD class="scFormLabelOdd scUiLabelWidthFix css_fecha_label" id="hidden_field_label_fecha" style="<?php echo $sStyleHidden_fecha; ?>"><span id="id_label_fecha"><?php echo $this->nm_new_label['fecha']; ?></span></TD>
    <TD class="scFormDataOdd css_fecha_line" id="hidden_field_data_fecha" style="<?php echo $sStyleHidden_fecha; ?>">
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


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 2; ?>" >&nbsp;</TD>
<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['fecha1']))
    {
        $this->nm_new_label['fecha1'] = "";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $fecha1 = $this->fecha1;
   $sStyleHidden_fecha1 = '';
   if (isset($this->nmgp_cmp_hidden['fecha1']) && $this->nmgp_cmp_hidden['fecha1'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['fecha1']);
       $sStyleHidden_fecha1 = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_fecha1 = 'display: none;';
   $sStyleReadInp_fecha1 = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['fecha1']) && $this->nmgp_cmp_readonly['fecha1'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['fecha1']);
       $sStyleReadLab_fecha1 = '';
       $sStyleReadInp_fecha1 = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['fecha1']) && $this->nmgp_cmp_hidden['fecha1'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="fecha1" value="<?php echo $this->form_encode_input($fecha1) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormLabelOdd scUiLabelWidthFix css_fecha1_label" id="hidden_field_label_fecha1" style="<?php echo $sStyleHidden_fecha1; ?>"><span id="id_label_fecha1"><?php echo $this->nm_new_label['fecha1']; ?></span></TD>
    <TD class="scFormDataOdd css_fecha1_line" id="hidden_field_data_fecha1" style="<?php echo $sStyleHidden_fecha1; ?>">
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["fecha1"]) &&  $this->nmgp_cmp_readonly["fecha1"] == "on") { 

 ?>
<input type="hidden" name="fecha1" value="<?php echo $this->form_encode_input($fecha1) . "\">" . $fecha1 . ""; ?>
<?php } else { ?>
<span id="id_read_on_fecha1" class="sc-ui-readonly-fecha1 css_fecha1_line" style="<?php echo $sStyleReadLab_fecha1; ?>"><?php echo $this->form_format_readonly("fecha1", $this->form_encode_input($fecha1)); ?></span><span id="id_read_off_fecha1" class="css_read_off_fecha1<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_fecha1; ?>"><?php
$tmp_form_data = $this->field_config['fecha1']['date_format'];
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

 <input class="sc-js-input scFormObjectOdd css_fecha1_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_fecha1" type=text name="fecha1" value="<?php echo $this->form_encode_input($fecha1) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=10"; } ?> alt="{datatype: 'date', dateSep: '<?php echo $this->field_config['fecha1']['date_sep']; ?>', dateFormat: '<?php echo $this->field_config['fecha1']['date_format']; ?>', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span>
</span><?php } ?>
</TD>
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
<TABLE align="center" id="hidden_bloco_3" class="scFormTable<?php echo $this->classes_100perc_fields['table'] ?>" width="100%" style="height: 100%;"><?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
   if (!isset($this->nm_new_label['linea_n']))
   {
       $this->nm_new_label['linea_n'] = "Linea Negocio";
   }
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $linea_n = $this->linea_n;
   $sStyleHidden_linea_n = '';
   if (isset($this->nmgp_cmp_hidden['linea_n']) && $this->nmgp_cmp_hidden['linea_n'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['linea_n']);
       $sStyleHidden_linea_n = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_linea_n = 'display: none;';
   $sStyleReadInp_linea_n = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['linea_n']) && $this->nmgp_cmp_readonly['linea_n'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['linea_n']);
       $sStyleReadLab_linea_n = '';
       $sStyleReadInp_linea_n = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['linea_n']) && $this->nmgp_cmp_hidden['linea_n'] == 'off') { $sc_hidden_yes++; ?>
<input type=hidden name="linea_n" value="<?php echo $this->form_encode_input($this->linea_n) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormLabelOdd scUiLabelWidthFix css_linea_n_label" id="hidden_field_label_linea_n" style="<?php echo $sStyleHidden_linea_n; ?>"><span id="id_label_linea_n"><?php echo $this->nm_new_label['linea_n']; ?></span></TD>
    <TD class="scFormDataOdd css_linea_n_line" id="hidden_field_data_linea_n" style="<?php echo $sStyleHidden_linea_n; ?>">
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["linea_n"]) &&  $this->nmgp_cmp_readonly["linea_n"] == "on") { 
 
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['control_ventas_x_articulo']['Lookup_linea_n']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['control_ventas_x_articulo']['Lookup_linea_n'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['control_ventas_x_articulo']['Lookup_linea_n']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['control_ventas_x_articulo']['Lookup_linea_n'] = array(); 
}
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['control_ventas_x_articulo']['Lookup_linea_n']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['control_ventas_x_articulo']['Lookup_linea_n'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['control_ventas_x_articulo']['Lookup_linea_n']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['control_ventas_x_articulo']['Lookup_linea_n'] = array(); 
    }

   $old_value_fecha = $this->fecha;
   $old_value_fecha1 = $this->fecha1;
   $old_value_artic = $this->artic;
   $this->nm_tira_formatacao();
   $this->nm_converte_datas(false);


   $unformatted_value_fecha = $this->fecha;
   $unformatted_value_fecha1 = $this->fecha1;
   $unformatted_value_artic = $this->artic;

   $grupo_val_str = "''";
   if (!empty($this->grupo))
   {
       if (is_array($this->grupo))
       {
           $Tmp_array = $this->grupo;
       }
       else
       {
           $Tmp_array = explode(";", $this->grupo);
       }
       $grupo_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $grupo_val_str)
          {
             $grupo_val_str .= ", ";
          }
          $grupo_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $subgrupo_val_str = "''";
   if (!empty($this->subgrupo))
   {
       if (is_array($this->subgrupo))
       {
           $Tmp_array = $this->subgrupo;
       }
       else
       {
           $Tmp_array = explode(";", $this->subgrupo);
       }
       $subgrupo_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $subgrupo_val_str)
          {
             $subgrupo_val_str .= ", ";
          }
          $subgrupo_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $marca_val_str = "''";
   if (!empty($this->marca))
   {
       if (is_array($this->marca))
       {
           $Tmp_array = $this->marca;
       }
       else
       {
           $Tmp_array = explode(";", $this->marca);
       }
       $marca_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $marca_val_str)
          {
             $marca_val_str .= ", ";
          }
          $marca_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $nm_comando = "SELECT codigoempresa, nomcomercial  FROM empresa  ORDER BY nomcomercial";

   $this->fecha = $old_value_fecha;
   $this->fecha1 = $old_value_fecha1;
   $this->artic = $old_value_artic;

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
              $_SESSION['sc_session'][$this->Ini->sc_page]['control_ventas_x_articulo']['Lookup_linea_n'][] = $rs->fields[0];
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
   $linea_n_look = ""; 
   $todox = str_replace("?#?@?#?", "?#?@ ?#?", trim($nmgp_def_dados)) ; 
   $todo  = explode("?@?", $todox) ; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->linea_n_1))
          {
              foreach ($this->linea_n_1 as $tmp_linea_n)
              {
                  if (trim($tmp_linea_n) === trim($cadaselect[1])) { $linea_n_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->linea_n) === trim($cadaselect[1])) { $linea_n_look .= $cadaselect[0]; } 
          $x++; 
   }

?>
<input type="hidden" name="linea_n" value="<?php echo $this->form_encode_input($linea_n) . "\">" . $linea_n_look . ""; ?>
<?php } else { ?>
<?php
   $todo = $this->Form_lookup_linea_n();
   $x = 0 ; 
   $linea_n_look = ""; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->linea_n_1))
          {
              foreach ($this->linea_n_1 as $tmp_linea_n)
              {
                  if (trim($tmp_linea_n) === trim($cadaselect[1])) { $linea_n_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->linea_n) === trim($cadaselect[1])) { $linea_n_look .= $cadaselect[0]; } 
          $x++; 
   }
          if (empty($linea_n_look))
          {
              $linea_n_look = $this->linea_n;
          }
   $x = 0; 
   echo "<span id=\"id_read_on_linea_n\" class=\"css_linea_n_line\" style=\"" .  $sStyleReadLab_linea_n . "\">" . $this->form_format_readonly("linea_n", $this->form_encode_input($linea_n_look)) . "</span><span id=\"id_read_off_linea_n\" class=\"css_read_off_linea_n" . $this->classes_100perc_fields['span_input'] . "\" style=\"white-space: nowrap; " . $sStyleReadInp_linea_n . "\">";
   echo " <span id=\"idAjaxSelect_linea_n\" class=\"" . $this->classes_100perc_fields['span_select'] . "\"><select class=\"sc-js-input scFormObjectOdd css_linea_n_obj" . $this->classes_100perc_fields['input'] . "\" style=\"\" id=\"id_sc_field_linea_n\" name=\"linea_n\" size=\"1\" alt=\"{type: 'select', enterTab: false}\">" ; 
   echo "\r" ; 
   $_SESSION['sc_session'][$this->Ini->sc_page]['control_ventas_x_articulo']['Lookup_linea_n'][] = ''; 
   echo "  <option value=\"\">" . str_replace("<", "&lt;"," ") . "</option>" ; 
   while (!empty($todo[$x]) && !$nm_nao_carga) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          echo "  <option value=\"$cadaselect[1]\"" ; 
          if (trim($this->linea_n) === trim($cadaselect[1])) 
          {
              echo " selected" ; 
          }
          if (strtoupper($cadaselect[2]) == "S") 
          {
              if (empty($this->linea_n)) 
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


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 2; ?>" >&nbsp;</TD>
<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
   if (!isset($this->nm_new_label['ccosto']))
   {
       $this->nm_new_label['ccosto'] = "Centro de Costo";
   }
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $ccosto = $this->ccosto;
   $sStyleHidden_ccosto = '';
   if (isset($this->nmgp_cmp_hidden['ccosto']) && $this->nmgp_cmp_hidden['ccosto'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['ccosto']);
       $sStyleHidden_ccosto = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_ccosto = 'display: none;';
   $sStyleReadInp_ccosto = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['ccosto']) && $this->nmgp_cmp_readonly['ccosto'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['ccosto']);
       $sStyleReadLab_ccosto = '';
       $sStyleReadInp_ccosto = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['ccosto']) && $this->nmgp_cmp_hidden['ccosto'] == 'off') { $sc_hidden_yes++; ?>
<input type=hidden name="ccosto" value="<?php echo $this->form_encode_input($this->ccosto) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormLabelOdd scUiLabelWidthFix css_ccosto_label" id="hidden_field_label_ccosto" style="<?php echo $sStyleHidden_ccosto; ?>"><span id="id_label_ccosto"><?php echo $this->nm_new_label['ccosto']; ?></span></TD>
    <TD class="scFormDataOdd css_ccosto_line" id="hidden_field_data_ccosto" style="<?php echo $sStyleHidden_ccosto; ?>">
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["ccosto"]) &&  $this->nmgp_cmp_readonly["ccosto"] == "on") { 
 
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['control_ventas_x_articulo']['Lookup_ccosto']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['control_ventas_x_articulo']['Lookup_ccosto'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['control_ventas_x_articulo']['Lookup_ccosto']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['control_ventas_x_articulo']['Lookup_ccosto'] = array(); 
}
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['control_ventas_x_articulo']['Lookup_ccosto']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['control_ventas_x_articulo']['Lookup_ccosto'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['control_ventas_x_articulo']['Lookup_ccosto']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['control_ventas_x_articulo']['Lookup_ccosto'] = array(); 
    }

   $old_value_fecha = $this->fecha;
   $old_value_fecha1 = $this->fecha1;
   $old_value_artic = $this->artic;
   $this->nm_tira_formatacao();
   $this->nm_converte_datas(false);


   $unformatted_value_fecha = $this->fecha;
   $unformatted_value_fecha1 = $this->fecha1;
   $unformatted_value_artic = $this->artic;

   $grupo_val_str = "''";
   if (!empty($this->grupo))
   {
       if (is_array($this->grupo))
       {
           $Tmp_array = $this->grupo;
       }
       else
       {
           $Tmp_array = explode(";", $this->grupo);
       }
       $grupo_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $grupo_val_str)
          {
             $grupo_val_str .= ", ";
          }
          $grupo_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $subgrupo_val_str = "''";
   if (!empty($this->subgrupo))
   {
       if (is_array($this->subgrupo))
       {
           $Tmp_array = $this->subgrupo;
       }
       else
       {
           $Tmp_array = explode(";", $this->subgrupo);
       }
       $subgrupo_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $subgrupo_val_str)
          {
             $subgrupo_val_str .= ", ";
          }
          $subgrupo_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $marca_val_str = "''";
   if (!empty($this->marca))
   {
       if (is_array($this->marca))
       {
           $Tmp_array = $this->marca;
       }
       else
       {
           $Tmp_array = explode(";", $this->marca);
       }
       $marca_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $marca_val_str)
          {
             $marca_val_str .= ", ";
          }
          $marca_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $nm_comando = "SELECT codigoempresa, razonsocial  FROM centrocostos  ORDER BY razonsocial";

   $this->fecha = $old_value_fecha;
   $this->fecha1 = $old_value_fecha1;
   $this->artic = $old_value_artic;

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
              $_SESSION['sc_session'][$this->Ini->sc_page]['control_ventas_x_articulo']['Lookup_ccosto'][] = $rs->fields[0];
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
   $ccosto_look = ""; 
   $todox = str_replace("?#?@?#?", "?#?@ ?#?", trim($nmgp_def_dados)) ; 
   $todo  = explode("?@?", $todox) ; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->ccosto_1))
          {
              foreach ($this->ccosto_1 as $tmp_ccosto)
              {
                  if (trim($tmp_ccosto) === trim($cadaselect[1])) { $ccosto_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->ccosto) === trim($cadaselect[1])) { $ccosto_look .= $cadaselect[0]; } 
          $x++; 
   }

?>
<input type="hidden" name="ccosto" value="<?php echo $this->form_encode_input($ccosto) . "\">" . $ccosto_look . ""; ?>
<?php } else { ?>
<?php
   $todo = $this->Form_lookup_ccosto();
   $x = 0 ; 
   $ccosto_look = ""; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->ccosto_1))
          {
              foreach ($this->ccosto_1 as $tmp_ccosto)
              {
                  if (trim($tmp_ccosto) === trim($cadaselect[1])) { $ccosto_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->ccosto) === trim($cadaselect[1])) { $ccosto_look .= $cadaselect[0]; } 
          $x++; 
   }
          if (empty($ccosto_look))
          {
              $ccosto_look = $this->ccosto;
          }
   $x = 0; 
   echo "<span id=\"id_read_on_ccosto\" class=\"css_ccosto_line\" style=\"" .  $sStyleReadLab_ccosto . "\">" . $this->form_format_readonly("ccosto", $this->form_encode_input($ccosto_look)) . "</span><span id=\"id_read_off_ccosto\" class=\"css_read_off_ccosto" . $this->classes_100perc_fields['span_input'] . "\" style=\"white-space: nowrap; " . $sStyleReadInp_ccosto . "\">";
   echo " <span id=\"idAjaxSelect_ccosto\" class=\"" . $this->classes_100perc_fields['span_select'] . "\"><select class=\"sc-js-input scFormObjectOdd css_ccosto_obj" . $this->classes_100perc_fields['input'] . "\" style=\"\" id=\"id_sc_field_ccosto\" name=\"ccosto\" size=\"1\" alt=\"{type: 'select', enterTab: false}\">" ; 
   echo "\r" ; 
   $_SESSION['sc_session'][$this->Ini->sc_page]['control_ventas_x_articulo']['Lookup_ccosto'][] = '0'; 
   echo "  <option value=\"0\">" . str_replace("<", "&lt;","TODOS") . "</option>" ; 
   while (!empty($todo[$x]) && !$nm_nao_carga) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          echo "  <option value=\"$cadaselect[1]\"" ; 
          if (trim($this->ccosto) === trim($cadaselect[1])) 
          {
              echo " selected" ; 
          }
          if (strtoupper($cadaselect[2]) == "S") 
          {
              if (empty($this->ccosto)) 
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


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 2; ?>" >&nbsp;</TD>
<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['vendedor']))
    {
        $this->nm_new_label['vendedor'] = "Vendedor";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $vendedor = $this->vendedor;
   $sStyleHidden_vendedor = '';
   if (isset($this->nmgp_cmp_hidden['vendedor']) && $this->nmgp_cmp_hidden['vendedor'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['vendedor']);
       $sStyleHidden_vendedor = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_vendedor = 'display: none;';
   $sStyleReadInp_vendedor = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['vendedor']) && $this->nmgp_cmp_readonly['vendedor'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['vendedor']);
       $sStyleReadLab_vendedor = '';
       $sStyleReadInp_vendedor = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['vendedor']) && $this->nmgp_cmp_hidden['vendedor'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="vendedor" value="<?php echo $this->form_encode_input($vendedor) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormLabelOdd scUiLabelWidthFix css_vendedor_label" id="hidden_field_label_vendedor" style="<?php echo $sStyleHidden_vendedor; ?>"><span id="id_label_vendedor"><?php echo $this->nm_new_label['vendedor']; ?></span></TD>
    <TD class="scFormDataOdd css_vendedor_line" id="hidden_field_data_vendedor" style="<?php echo $sStyleHidden_vendedor; ?>">
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["vendedor"]) &&  $this->nmgp_cmp_readonly["vendedor"] == "on") { 

 ?>
<input type="hidden" name="vendedor" value="<?php echo $this->form_encode_input($vendedor) . "\">" . $vendedor . ""; ?>
<?php } else { ?>

<?php
$aRecData['vendedor'] = $this->vendedor;
$aLookup = array();
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['control_ventas_x_articulo']['Lookup_vendedor']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['control_ventas_x_articulo']['Lookup_vendedor'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['control_ventas_x_articulo']['Lookup_vendedor']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['control_ventas_x_articulo']['Lookup_vendedor'] = array(); 
    }

   $old_value_fecha = $this->fecha;
   $old_value_fecha1 = $this->fecha1;
   $old_value_artic = $this->artic;
   $this->nm_tira_formatacao();
   $this->nm_converte_datas(false);


   $unformatted_value_fecha = $this->fecha;
   $unformatted_value_fecha1 = $this->fecha1;
   $unformatted_value_artic = $this->artic;

   $nm_comando = "SELECT u.login, UPPER(CONCAT(e.primer_nombre,' ',e.segundo_nombre,' ',e.primer_apellido,' ',e.segundo_apellido)) FROM sec_users u join empleados e on(e.id_t=u.name) WHERE (u.name REGEXP \"^[0-9]+$\") AND u.login = '" . substr($this->Db->qstr($this->vendedor), 1, -1) . "' ORDER BY u.name";

   $this->fecha = $old_value_fecha;
   $this->fecha1 = $old_value_fecha1;
   $this->artic = $old_value_artic;

   $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_comando;
   $_SESSION['scriptcase']['sc_sql_ult_conexao'] = '';
   if ($nm_comando != "" && $rs = $this->Db->SelectLimit($nm_comando, 10, 0))
   {
       while (!$rs->EOF) 
       { 
              $aLookup[] = array($rs->fields[0] => $rs->fields[1]);
              $nmgp_def_dados .= $rs->fields[1] . "?#?" ; 
              $nmgp_def_dados .= $rs->fields[0] . "?#?N?@?" ; 
              $_SESSION['sc_session'][$this->Ini->sc_page]['control_ventas_x_articulo']['Lookup_vendedor'][] = $rs->fields[0];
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
$sAutocompValue = (isset($aLookup[0][$this->vendedor])) ? $aLookup[0][$this->vendedor] : $this->vendedor;
$vendedor_look = (isset($aLookup[0][$this->vendedor])) ? $aLookup[0][$this->vendedor] : $this->vendedor;
?>
<span id="id_read_on_vendedor" class="sc-ui-readonly-vendedor css_vendedor_line" style="<?php echo $sStyleReadLab_vendedor; ?>"><?php echo $this->form_format_readonly("vendedor", str_replace("<", "&lt;", $vendedor_look)); ?></span><span id="id_read_off_vendedor" class="css_read_off_vendedor<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_vendedor; ?>">
 <input class="sc-js-input scFormObjectOdd css_vendedor_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="display: none;" id="id_sc_field_vendedor" type=text name="vendedor" value="<?php echo $this->form_encode_input($vendedor) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=10"; } ?> maxlength=20 style="display: none" alt="{datatype: 'text', maxLength: 20, allowedChars: '<?php echo $this->allowedCharsCharset("") ?>', lettersCase: '', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" >
<?php
$aRecData['vendedor'] = $this->vendedor;
$aLookup = array();
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['control_ventas_x_articulo']['Lookup_vendedor']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['control_ventas_x_articulo']['Lookup_vendedor'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['control_ventas_x_articulo']['Lookup_vendedor']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['control_ventas_x_articulo']['Lookup_vendedor'] = array(); 
    }

   $old_value_fecha = $this->fecha;
   $old_value_fecha1 = $this->fecha1;
   $old_value_artic = $this->artic;
   $this->nm_tira_formatacao();
   $this->nm_converte_datas(false);


   $unformatted_value_fecha = $this->fecha;
   $unformatted_value_fecha1 = $this->fecha1;
   $unformatted_value_artic = $this->artic;

   $nm_comando = "SELECT u.login, UPPER(CONCAT(e.primer_nombre,' ',e.segundo_nombre,' ',e.primer_apellido,' ',e.segundo_apellido)) FROM sec_users u join empleados e on(e.id_t=u.name) WHERE (u.name REGEXP \"^[0-9]+$\") AND u.login = '" . substr($this->Db->qstr($this->vendedor), 1, -1) . "' ORDER BY u.name";

   $this->fecha = $old_value_fecha;
   $this->fecha1 = $old_value_fecha1;
   $this->artic = $old_value_artic;

   $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_comando;
   $_SESSION['scriptcase']['sc_sql_ult_conexao'] = '';
   if ($nm_comando != "" && $rs = $this->Db->SelectLimit($nm_comando, 10, 0))
   {
       while (!$rs->EOF) 
       { 
              $aLookup[] = array($rs->fields[0] => $rs->fields[1]);
              $nmgp_def_dados .= $rs->fields[1] . "?#?" ; 
              $nmgp_def_dados .= $rs->fields[0] . "?#?N?@?" ; 
              $_SESSION['sc_session'][$this->Ini->sc_page]['control_ventas_x_articulo']['Lookup_vendedor'][] = $rs->fields[0];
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
$sAutocompValue = (isset($aLookup[0][$this->vendedor])) ? $aLookup[0][$this->vendedor] : '';
$vendedor_look = (isset($aLookup[0][$this->vendedor])) ? $aLookup[0][$this->vendedor] : '';
?>
<select id="id_ac_vendedor" class="scFormObjectOdd sc-ui-autocomp-vendedor css_vendedor_obj"><?php if ('' != $this->vendedor) { ?><option value="<?php echo $this->vendedor ?>" selected><?php echo $sAutocompValue ?></option><?php } ?></select></span><?php } ?>
</TD>
   <?php }?>

<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 2; ?>" >&nbsp;</TD>
<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['artic']))
    {
        $this->nm_new_label['artic'] = "Articulo";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $artic = $this->artic;
   $sStyleHidden_artic = '';
   if (isset($this->nmgp_cmp_hidden['artic']) && $this->nmgp_cmp_hidden['artic'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['artic']);
       $sStyleHidden_artic = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_artic = 'display: none;';
   $sStyleReadInp_artic = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['artic']) && $this->nmgp_cmp_readonly['artic'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['artic']);
       $sStyleReadLab_artic = '';
       $sStyleReadInp_artic = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['artic']) && $this->nmgp_cmp_hidden['artic'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="artic" value="<?php echo $this->form_encode_input($artic) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormLabelOdd scUiLabelWidthFix css_artic_label" id="hidden_field_label_artic" style="<?php echo $sStyleHidden_artic; ?>"><span id="id_label_artic"><?php echo $this->nm_new_label['artic']; ?></span></TD>
    <TD class="scFormDataOdd css_artic_line" id="hidden_field_data_artic" style="<?php echo $sStyleHidden_artic; ?>">
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["artic"]) &&  $this->nmgp_cmp_readonly["artic"] == "on") { 

 ?>
<input type="hidden" name="artic" value="<?php echo $this->form_encode_input($artic) . "\">" . $artic . ""; ?>
<?php } else { ?>

<?php
$aRecData['artic'] = $this->artic;
$aLookup = array();
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['control_ventas_x_articulo']['Lookup_artic']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['control_ventas_x_articulo']['Lookup_artic'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['control_ventas_x_articulo']['Lookup_artic']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['control_ventas_x_articulo']['Lookup_artic'] = array(); 
    }

   $old_value_fecha = $this->fecha;
   $old_value_fecha1 = $this->fecha1;
   $old_value_artic = $this->artic;
   $this->nm_tira_formatacao();
   $this->nm_converte_datas(false);

   $this->nm_clear_val("artic");

   $unformatted_value_fecha = $this->fecha;
   $unformatted_value_fecha1 = $this->fecha1;
   $unformatted_value_artic = $this->artic;

   $grupo_val_str = "''";
   if (!empty($this->grupo))
   {
       if (is_array($this->grupo))
       {
           $Tmp_array = $this->grupo;
       }
       else
       {
           $Tmp_array = explode(";", $this->grupo);
       }
       $grupo_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $grupo_val_str)
          {
             $grupo_val_str .= ", ";
          }
          $grupo_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $subgrupo_val_str = "''";
   if (!empty($this->subgrupo))
   {
       if (is_array($this->subgrupo))
       {
           $Tmp_array = $this->subgrupo;
       }
       else
       {
           $Tmp_array = explode(";", $this->subgrupo);
       }
       $subgrupo_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $subgrupo_val_str)
          {
             $subgrupo_val_str .= ", ";
          }
          $subgrupo_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $marca_val_str = "''";
   if (!empty($this->marca))
   {
       if (is_array($this->marca))
       {
           $Tmp_array = $this->marca;
       }
       else
       {
           $Tmp_array = explode(";", $this->marca);
       }
       $marca_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $marca_val_str)
          {
             $marca_val_str .= ", ";
          }
          $marca_val_str .= "'$Tmp_val_cmp'";
       }
   }
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_sybase))
   {
       $nm_comando = "SELECT idarticulo, referencia_anter + ' - ' + nombre FROM articulo WHERE idarticulo = " . substr($this->Db->qstr($this->artic), 1, -1) . " ORDER BY referencia_anter, nombre";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mysql))
   {
       $nm_comando = "SELECT idarticulo, concat(referencia_anter, ' - ',nombre) FROM articulo WHERE idarticulo = " . substr($this->Db->qstr($this->artic), 1, -1) . " ORDER BY referencia_anter, nombre";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))
   {
       $nm_comando = "SELECT idarticulo, referencia_anter&' - '&nombre FROM articulo WHERE idarticulo = " . substr($this->Db->qstr($this->artic), 1, -1) . " ORDER BY referencia_anter, nombre";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_postgres))
   {
       $nm_comando = "SELECT idarticulo, referencia_anter||' - '||nombre FROM articulo WHERE idarticulo = " . substr($this->Db->qstr($this->artic), 1, -1) . " ORDER BY referencia_anter, nombre";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
   {
       $nm_comando = "SELECT idarticulo, referencia_anter + ' - ' + nombre FROM articulo WHERE idarticulo = " . substr($this->Db->qstr($this->artic), 1, -1) . " ORDER BY referencia_anter, nombre";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_db2))
   {
       $nm_comando = "SELECT idarticulo, referencia_anter||' - '||nombre FROM articulo WHERE idarticulo = " . substr($this->Db->qstr($this->artic), 1, -1) . " ORDER BY referencia_anter, nombre";
   }
   else
   {
       $nm_comando = "SELECT idarticulo, referencia_anter||' - '||nombre FROM articulo WHERE idarticulo = " . substr($this->Db->qstr($this->artic), 1, -1) . " ORDER BY referencia_anter, nombre";
   }

   $this->fecha = $old_value_fecha;
   $this->fecha1 = $old_value_fecha1;
   $this->artic = $old_value_artic;

   if ('' != $this->artic && '' != $this->artic && '' != $this->artic && '' != $this->artic && '' != $this->artic && '' != $this->artic && '' != $this->artic)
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
              $_SESSION['sc_session'][$this->Ini->sc_page]['control_ventas_x_articulo']['Lookup_artic'][] = $rs->fields[0];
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
$sAutocompValue = (isset($aLookup[0][$unformatted_value_artic])) ? $aLookup[0][$unformatted_value_artic] : $this->artic;
$artic_look = (isset($aLookup[0][$unformatted_value_artic])) ? $aLookup[0][$unformatted_value_artic] : $this->artic;
?>
<span id="id_read_on_artic" class="sc-ui-readonly-artic css_artic_line" style="<?php echo $sStyleReadLab_artic; ?>"><?php echo $this->form_format_readonly("artic", str_replace("<", "&lt;", $artic_look)); ?></span><span id="id_read_off_artic" class="css_read_off_artic<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_artic; ?>">
 <input class="sc-js-input scFormObjectOdd css_artic_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="display: none;" id="id_sc_field_artic" type=text name="artic" value="<?php echo $this->form_encode_input($artic) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=10"; } ?> style="display: none" alt="{datatype: 'integer', maxLength: 20, thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['artic']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['artic']['symbol_fmt']; ?>, allowNegative: false, onlyNegative: false, negativePos: <?php echo (4 == $this->field_config['artic']['format_neg'] ? "'suffix'" : "'prefix'") ?>, enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" >
<?php
$aRecData['artic'] = $this->artic;
$aLookup = array();
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['control_ventas_x_articulo']['Lookup_artic']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['control_ventas_x_articulo']['Lookup_artic'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['control_ventas_x_articulo']['Lookup_artic']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['control_ventas_x_articulo']['Lookup_artic'] = array(); 
    }

   $old_value_fecha = $this->fecha;
   $old_value_fecha1 = $this->fecha1;
   $old_value_artic = $this->artic;
   $this->nm_tira_formatacao();
   $this->nm_converte_datas(false);

   $this->nm_clear_val("artic");

   $unformatted_value_fecha = $this->fecha;
   $unformatted_value_fecha1 = $this->fecha1;
   $unformatted_value_artic = $this->artic;

   $grupo_val_str = "''";
   if (!empty($this->grupo))
   {
       if (is_array($this->grupo))
       {
           $Tmp_array = $this->grupo;
       }
       else
       {
           $Tmp_array = explode(";", $this->grupo);
       }
       $grupo_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $grupo_val_str)
          {
             $grupo_val_str .= ", ";
          }
          $grupo_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $subgrupo_val_str = "''";
   if (!empty($this->subgrupo))
   {
       if (is_array($this->subgrupo))
       {
           $Tmp_array = $this->subgrupo;
       }
       else
       {
           $Tmp_array = explode(";", $this->subgrupo);
       }
       $subgrupo_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $subgrupo_val_str)
          {
             $subgrupo_val_str .= ", ";
          }
          $subgrupo_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $marca_val_str = "''";
   if (!empty($this->marca))
   {
       if (is_array($this->marca))
       {
           $Tmp_array = $this->marca;
       }
       else
       {
           $Tmp_array = explode(";", $this->marca);
       }
       $marca_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $marca_val_str)
          {
             $marca_val_str .= ", ";
          }
          $marca_val_str .= "'$Tmp_val_cmp'";
       }
   }
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_sybase))
   {
       $nm_comando = "SELECT idarticulo, referencia_anter + ' - ' + nombre FROM articulo WHERE idarticulo = " . substr($this->Db->qstr($this->artic), 1, -1) . " ORDER BY referencia_anter, nombre";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mysql))
   {
       $nm_comando = "SELECT idarticulo, concat(referencia_anter, ' - ',nombre) FROM articulo WHERE idarticulo = " . substr($this->Db->qstr($this->artic), 1, -1) . " ORDER BY referencia_anter, nombre";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))
   {
       $nm_comando = "SELECT idarticulo, referencia_anter&' - '&nombre FROM articulo WHERE idarticulo = " . substr($this->Db->qstr($this->artic), 1, -1) . " ORDER BY referencia_anter, nombre";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_postgres))
   {
       $nm_comando = "SELECT idarticulo, referencia_anter||' - '||nombre FROM articulo WHERE idarticulo = " . substr($this->Db->qstr($this->artic), 1, -1) . " ORDER BY referencia_anter, nombre";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
   {
       $nm_comando = "SELECT idarticulo, referencia_anter + ' - ' + nombre FROM articulo WHERE idarticulo = " . substr($this->Db->qstr($this->artic), 1, -1) . " ORDER BY referencia_anter, nombre";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_db2))
   {
       $nm_comando = "SELECT idarticulo, referencia_anter||' - '||nombre FROM articulo WHERE idarticulo = " . substr($this->Db->qstr($this->artic), 1, -1) . " ORDER BY referencia_anter, nombre";
   }
   else
   {
       $nm_comando = "SELECT idarticulo, referencia_anter||' - '||nombre FROM articulo WHERE idarticulo = " . substr($this->Db->qstr($this->artic), 1, -1) . " ORDER BY referencia_anter, nombre";
   }

   $this->fecha = $old_value_fecha;
   $this->fecha1 = $old_value_fecha1;
   $this->artic = $old_value_artic;

   if ('' != $this->artic && '' != $this->artic && '' != $this->artic && '' != $this->artic && '' != $this->artic && '' != $this->artic && '' != $this->artic)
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
              $_SESSION['sc_session'][$this->Ini->sc_page]['control_ventas_x_articulo']['Lookup_artic'][] = $rs->fields[0];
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
$sAutocompValue = (isset($aLookup[0][$unformatted_value_artic])) ? $aLookup[0][$unformatted_value_artic] : '';
$artic_look = (isset($aLookup[0][$unformatted_value_artic])) ? $aLookup[0][$unformatted_value_artic] : '';
?>
<select id="id_ac_artic" class="scFormObjectOdd sc-ui-autocomp-artic css_artic_obj"><?php if ('' != $unformatted_value_artic) { ?><option value="<?php echo $unformatted_value_artic ?>" selected><?php echo $sAutocompValue ?></option><?php } ?></select></span><?php } ?>
</TD>
   <?php }?>

<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 2; ?>" >&nbsp;</TD>
<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
   if (!isset($this->nm_new_label['lista_de_precios']))
   {
       $this->nm_new_label['lista_de_precios'] = "Lista de precios";
   }
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $lista_de_precios = $this->lista_de_precios;
   $sStyleHidden_lista_de_precios = '';
   if (isset($this->nmgp_cmp_hidden['lista_de_precios']) && $this->nmgp_cmp_hidden['lista_de_precios'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['lista_de_precios']);
       $sStyleHidden_lista_de_precios = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_lista_de_precios = 'display: none;';
   $sStyleReadInp_lista_de_precios = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['lista_de_precios']) && $this->nmgp_cmp_readonly['lista_de_precios'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['lista_de_precios']);
       $sStyleReadLab_lista_de_precios = '';
       $sStyleReadInp_lista_de_precios = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['lista_de_precios']) && $this->nmgp_cmp_hidden['lista_de_precios'] == 'off') { $sc_hidden_yes++; ?>
<input type=hidden name="lista_de_precios" value="<?php echo $this->form_encode_input($this->lista_de_precios) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormLabelOdd scUiLabelWidthFix css_lista_de_precios_label" id="hidden_field_label_lista_de_precios" style="<?php echo $sStyleHidden_lista_de_precios; ?>"><span id="id_label_lista_de_precios"><?php echo $this->nm_new_label['lista_de_precios']; ?></span></TD>
    <TD class="scFormDataOdd css_lista_de_precios_line" id="hidden_field_data_lista_de_precios" style="<?php echo $sStyleHidden_lista_de_precios; ?>">
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["lista_de_precios"]) &&  $this->nmgp_cmp_readonly["lista_de_precios"] == "on") { 

$lista_de_precios_look = "";
 if ($this->lista_de_precios == "1") { $lista_de_precios_look .= "LISTA 1" ;} 
 if ($this->lista_de_precios == "2") { $lista_de_precios_look .= "LISTA 2" ;} 
 if ($this->lista_de_precios == "3") { $lista_de_precios_look .= "LISTA 3" ;} 
 if ($this->lista_de_precios == "4") { $lista_de_precios_look .= "LISTA 4" ;} 
 if ($this->lista_de_precios == "5") { $lista_de_precios_look .= "LISTA 5" ;} 
 if (empty($lista_de_precios_look)) { $lista_de_precios_look = $this->lista_de_precios; }
?>
<input type="hidden" name="lista_de_precios" value="<?php echo $this->form_encode_input($lista_de_precios) . "\">" . $lista_de_precios_look . ""; ?>
<?php } else { ?>
<?php

$lista_de_precios_look = "";
 if ($this->lista_de_precios == "1") { $lista_de_precios_look .= "LISTA 1" ;} 
 if ($this->lista_de_precios == "2") { $lista_de_precios_look .= "LISTA 2" ;} 
 if ($this->lista_de_precios == "3") { $lista_de_precios_look .= "LISTA 3" ;} 
 if ($this->lista_de_precios == "4") { $lista_de_precios_look .= "LISTA 4" ;} 
 if ($this->lista_de_precios == "5") { $lista_de_precios_look .= "LISTA 5" ;} 
 if (empty($lista_de_precios_look)) { $lista_de_precios_look = $this->lista_de_precios; }
?>
<span id="id_read_on_lista_de_precios" class="css_lista_de_precios_line"  style="<?php echo $sStyleReadLab_lista_de_precios; ?>"><?php echo $this->form_format_readonly("lista_de_precios", $this->form_encode_input($lista_de_precios_look)); ?></span><span id="id_read_off_lista_de_precios" class="css_read_off_lista_de_precios<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap; <?php echo $sStyleReadInp_lista_de_precios; ?>">
 <span id="idAjaxSelect_lista_de_precios" class="<?php echo $this->classes_100perc_fields['span_select'] ?>"><select class="sc-js-input scFormObjectOdd css_lista_de_precios_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_lista_de_precios" name="lista_de_precios" size="1" alt="{type: 'select', enterTab: false}">
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['control_ventas_x_articulo']['Lookup_lista_de_precios'][] = ''; ?>
 <option value=""></option>
 <option  value="1" <?php  if ($this->lista_de_precios == "1") { echo " selected" ;} ?>>LISTA 1</option>
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['control_ventas_x_articulo']['Lookup_lista_de_precios'][] = '1'; ?>
 <option  value="2" <?php  if ($this->lista_de_precios == "2") { echo " selected" ;} ?>>LISTA 2</option>
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['control_ventas_x_articulo']['Lookup_lista_de_precios'][] = '2'; ?>
 <option  value="3" <?php  if ($this->lista_de_precios == "3") { echo " selected" ;} ?>>LISTA 3</option>
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['control_ventas_x_articulo']['Lookup_lista_de_precios'][] = '3'; ?>
 <option  value="4" <?php  if ($this->lista_de_precios == "4") { echo " selected" ;} ?>>LISTA 4</option>
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['control_ventas_x_articulo']['Lookup_lista_de_precios'][] = '4'; ?>
 <option  value="5" <?php  if ($this->lista_de_precios == "5") { echo " selected" ;} ?>>LISTA 5</option>
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['control_ventas_x_articulo']['Lookup_lista_de_precios'][] = '5'; ?>
 </select></span>
</span><?php  }?>
</TD>
   <?php }?>

<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 2; ?>" >&nbsp;</TD>
<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['agrupacion']))
    {
        $this->nm_new_label['agrupacion'] = "Agrupar por:";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $agrupacion = $this->agrupacion;
   $sStyleHidden_agrupacion = '';
   if (isset($this->nmgp_cmp_hidden['agrupacion']) && $this->nmgp_cmp_hidden['agrupacion'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['agrupacion']);
       $sStyleHidden_agrupacion = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_agrupacion = 'display: none;';
   $sStyleReadInp_agrupacion = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['agrupacion']) && $this->nmgp_cmp_readonly['agrupacion'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['agrupacion']);
       $sStyleReadLab_agrupacion = '';
       $sStyleReadInp_agrupacion = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['agrupacion']) && $this->nmgp_cmp_hidden['agrupacion'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="agrupacion" value="<?php echo $this->form_encode_input($agrupacion) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormLabelOdd scUiLabelWidthFix css_agrupacion_label" id="hidden_field_label_agrupacion" style="<?php echo $sStyleHidden_agrupacion; ?>"><span id="id_label_agrupacion"><?php echo $this->nm_new_label['agrupacion']; ?></span></TD>
    <TD class="scFormDataOdd css_agrupacion_line" id="hidden_field_data_agrupacion" style="<?php echo $sStyleHidden_agrupacion; ?>">
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["agrupacion"]) &&  $this->nmgp_cmp_readonly["agrupacion"] == "on") { 

 if ("1" == $this->agrupacion) { $agrupacion_look = "CATEGORIA";} 
 if ("2" == $this->agrupacion) { $agrupacion_look = "SUBCATEGORIA";} 
 if ("3" == $this->agrupacion) { $agrupacion_look = "MARCA";} 
 if ("4" == $this->agrupacion) { $agrupacion_look = "SEDE";} 
?>
<input type="hidden" name="agrupacion" value="<?php echo $this->form_encode_input($agrupacion) . "\">" . $agrupacion_look . ""; ?>
<?php } else { ?>

<?php

 if ("1" == $this->agrupacion) { $agrupacion_look = "CATEGORIA";} 
 if ("2" == $this->agrupacion) { $agrupacion_look = "SUBCATEGORIA";} 
 if ("3" == $this->agrupacion) { $agrupacion_look = "MARCA";} 
 if ("4" == $this->agrupacion) { $agrupacion_look = "SEDE";} 
?>
<span id="id_read_on_agrupacion"  class="css_agrupacion_line" style="<?php echo $sStyleReadLab_agrupacion; ?>"><?php echo $this->form_format_readonly("agrupacion", $this->form_encode_input($agrupacion_look)); ?></span><span id="id_read_off_agrupacion" class="css_read_off_agrupacion css_agrupacion_line" style="<?php echo $sStyleReadInp_agrupacion; ?>"><div id="idAjaxRadio_agrupacion" style="display: inline-block"  class="css_agrupacion_line">
<TABLE cellspacing=0 cellpadding=0 border=0><TR>
  <TD class="scFormDataFontOdd css_agrupacion_line"> <div class="sc radio">
<?php $tempOptionId = "id-opt-agrupacion" . $sc_seq_vert . "-1"; ?>
    <input id="<?php echo $tempOptionId ?>"  class="sc-ui-radio-agrupacion sc-ui-radio-agrupacion" type=radio name="agrupacion" value="1"
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['control_ventas_x_articulo']['Lookup_agrupacion'][] = '1'; ?>
<?php  if ("1" == $this->agrupacion)  { echo " checked" ;} ?>  onClick="" ><span></span>
<label for="<?php echo $tempOptionId ?>">CATEGORIA</label> </div>
</TD>
</TR>
<TR>
  <TD class="scFormDataFontOdd css_agrupacion_line"> <div class="sc radio">
<?php $tempOptionId = "id-opt-agrupacion" . $sc_seq_vert . "-2"; ?>
    <input id="<?php echo $tempOptionId ?>"  class="sc-ui-radio-agrupacion sc-ui-radio-agrupacion" type=radio name="agrupacion" value="2"
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['control_ventas_x_articulo']['Lookup_agrupacion'][] = '2'; ?>
<?php  if ("2" == $this->agrupacion)  { echo " checked" ;} ?>  onClick="" ><span></span>
<label for="<?php echo $tempOptionId ?>">SUBCATEGORIA</label> </div>
</TD>
</TR>
<TR>
  <TD class="scFormDataFontOdd css_agrupacion_line"> <div class="sc radio">
<?php $tempOptionId = "id-opt-agrupacion" . $sc_seq_vert . "-3"; ?>
    <input id="<?php echo $tempOptionId ?>"  class="sc-ui-radio-agrupacion sc-ui-radio-agrupacion" type=radio name="agrupacion" value="3"
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['control_ventas_x_articulo']['Lookup_agrupacion'][] = '3'; ?>
<?php  if ("3" == $this->agrupacion)  { echo " checked" ;} ?>  onClick="" ><span></span>
<label for="<?php echo $tempOptionId ?>">MARCA</label> </div>
</TD>
</TR>
<TR>
  <TD class="scFormDataFontOdd css_agrupacion_line"> <div class="sc radio">
<?php $tempOptionId = "id-opt-agrupacion" . $sc_seq_vert . "-4"; ?>
    <input id="<?php echo $tempOptionId ?>"  class="sc-ui-radio-agrupacion sc-ui-radio-agrupacion" type=radio name="agrupacion" value="4"
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['control_ventas_x_articulo']['Lookup_agrupacion'][] = '4'; ?>
<?php  if ("4" == $this->agrupacion)  { echo " checked" ;} ?>  onClick="" ><span></span>
<label for="<?php echo $tempOptionId ?>">SEDE</label> </div>
</TD>
</TR></TABLE>
</div>
</span><?php  }?>
</TD>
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
   <a name="bloco_4"></a>
   <table width="100%" height="100%" cellpadding="0" cellspacing=0><tr valign="top"><td width="100%" height="">
<div id="div_hidden_bloco_4"><!-- bloco_c -->
<TABLE align="center" id="hidden_bloco_4" class="scFormTable<?php echo $this->classes_100perc_fields['table'] ?>" width="100%" style="height: 100%;">   <tr>


    <TD colspan="2" height="20" class="scFormBlock">
     <TABLE style="padding: 0px; spacing: 0px; border-width: 0px;" width="100%" height="100%">
      <TR>
       <TD align="" valign="" class="scFormBlockFont"><?php if ('' != $this->Ini->Block_img_exp && '' != $this->Ini->Block_img_col && !$this->Ini->Export_img_zip) { echo "<table style=\"border-collapse: collapse; height: 100%; width: 100%\"><tr><td style=\"vertical-align: middle; border-width: 0px; padding: 0px 2px 0px 0px\"><img id=\"SC_blk_pdf4\" src=\"" . $this->Ini->path_icones . "/" . $this->Ini->Block_img_exp . "\" style=\"border: 0px; float: left\" class=\"sc-ui-block-control\"></td><td style=\"border-width: 0px; padding: 0px; width: 100%;\" class=\"scFormBlockAlign\">"; } ?>GRUPOS, SUBGRUPOS Y MARCAS<?php if ('' != $this->Ini->Block_img_exp && '' != $this->Ini->Block_img_col && !$this->Ini->Export_img_zip) { echo "</td></tr></table>"; } ?></TD>
       
      </TR>
     </TABLE>
    </TD>




   </tr>
<?php if ($sc_hidden_no > 0) { echo "<tr style=\"display: none;\">"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
   if (!isset($this->nm_new_label['grupo']))
   {
       $this->nm_new_label['grupo'] = "CATEGORIA";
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
<?php  $this->grupo_1 = explode(";", trim($this->grupo)) ; ?>
    <TD class="scFormDataOdd css_grupo_line" id="hidden_field_data_grupo" style="<?php echo $sStyleHidden_grupo; ?>"> <span class="scFormLabelOddFormat css_grupo_label" style=""><span id="id_label_grupo"><?php echo $this->nm_new_label['grupo']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["grupo"]) &&  $this->nmgp_cmp_readonly["grupo"] == "on") { 
 
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['control_ventas_x_articulo']['Lookup_grupo']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['control_ventas_x_articulo']['Lookup_grupo'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['control_ventas_x_articulo']['Lookup_grupo']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['control_ventas_x_articulo']['Lookup_grupo'] = array(); 
}
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['control_ventas_x_articulo']['Lookup_grupo']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['control_ventas_x_articulo']['Lookup_grupo'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['control_ventas_x_articulo']['Lookup_grupo']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['control_ventas_x_articulo']['Lookup_grupo'] = array(); 
    }

   $old_value_fecha = $this->fecha;
   $old_value_fecha1 = $this->fecha1;
   $old_value_artic = $this->artic;
   $this->nm_tira_formatacao();
   $this->nm_converte_datas(false);


   $unformatted_value_fecha = $this->fecha;
   $unformatted_value_fecha1 = $this->fecha1;
   $unformatted_value_artic = $this->artic;

   $grupo_val_str = "''";
   if (!empty($this->grupo))
   {
       if (is_array($this->grupo))
       {
           $Tmp_array = $this->grupo;
       }
       else
       {
           $Tmp_array = explode(";", $this->grupo);
       }
       $grupo_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $grupo_val_str)
          {
             $grupo_val_str .= ", ";
          }
          $grupo_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $subgrupo_val_str = "''";
   if (!empty($this->subgrupo))
   {
       if (is_array($this->subgrupo))
       {
           $Tmp_array = $this->subgrupo;
       }
       else
       {
           $Tmp_array = explode(";", $this->subgrupo);
       }
       $subgrupo_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $subgrupo_val_str)
          {
             $subgrupo_val_str .= ", ";
          }
          $subgrupo_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $marca_val_str = "''";
   if (!empty($this->marca))
   {
       if (is_array($this->marca))
       {
           $Tmp_array = $this->marca;
       }
       else
       {
           $Tmp_array = explode(";", $this->marca);
       }
       $marca_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $marca_val_str)
          {
             $marca_val_str .= ", ";
          }
          $marca_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $nm_comando = "SELECT idgrupocat, nombre  FROM grupo_categoria ORDER BY nombre";

   $this->fecha = $old_value_fecha;
   $this->fecha1 = $old_value_fecha1;
   $this->artic = $old_value_artic;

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
              $_SESSION['sc_session'][$this->Ini->sc_page]['control_ventas_x_articulo']['Lookup_grupo'][] = $rs->fields[0];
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
   echo "<table style=\"display: inline-block\"><tr><td>" ; 
   echo " <span id=\"idAjaxSelect_grupo\" class=\"" . $this->classes_100perc_fields['span_select'] . "\"><select class=\"sc-js-input scFormObjectOdd css_grupo_obj" . $this->classes_100perc_fields['input'] . "\" style=\"\" id=\"id_sc_field_grupo\" name=\"grupo_orig\" size=\"7\" multiple onDblClick=\"nm_add_sel('grupo_orig', 'grupo_dest', null); do_ajax_control_ventas_x_articulo_refresh_grupo(); \" alt=\"{type: 'select', enterTab: false}\">" ; 
   echo "\r" ; 
   while (!empty($todo[$x]) && !$nm_nao_carga) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          echo "  <option value=\"$cadaselect[1]\"" ; 
          foreach ($this->grupo_1 as $Dados)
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
   echo "<div class='scBtnPassField' id='grupo_all_right'>";
   echo 
        $sCondStyle = '';

        echo nmButtonOutput($this->arr_buttons, "bpassfld_rightall", "nm_add_all('grupo_orig', 'grupo_dest', null);  do_ajax_control_ventas_x_articulo_refresh_grupo();  return false;", "nm_add_all('grupo_orig', 'grupo_dest', null);  do_ajax_control_ventas_x_articulo_refresh_grupo();  return false;", "Bbpassfld_rightall", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "", "", "", "");
;
   echo "</div>";
   echo "<div class='scBtnPassField'>";
   echo 
        $sCondStyle = '';

        echo nmButtonOutput($this->arr_buttons, "bpassfld_right", "nm_add_sel('grupo_orig', 'grupo_dest', null);  do_ajax_control_ventas_x_articulo_refresh_grupo();  return false;", "nm_add_sel('grupo_orig', 'grupo_dest', null);  do_ajax_control_ventas_x_articulo_refresh_grupo();  return false;", "Bbpassfld_righ", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "", "", "", "");
;
   echo "</div>";
   echo "<div class='scBtnPassField'>";
   echo 
        $sCondStyle = '';

        echo nmButtonOutput($this->arr_buttons, "bpassfld_left", "nm_del_sel('grupo_dest', 'grupo_orig', null);  do_ajax_control_ventas_x_articulo_refresh_grupo();  return false;", "nm_del_sel('grupo_dest', 'grupo_orig', null);  do_ajax_control_ventas_x_articulo_refresh_grupo();  return false;", "Bbpassfld_left", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "", "", "", "");
;
   echo "</div>";
   echo "<div class='scBtnPassField' id='grupo_all_left'>";
   echo 
        $sCondStyle = '';

        echo nmButtonOutput($this->arr_buttons, "bpassfld_leftall", "nm_del_all('grupo_dest', 'grupo_orig', null);  do_ajax_control_ventas_x_articulo_refresh_grupo();  return false;", "nm_del_all('grupo_dest', 'grupo_orig', null);  do_ajax_control_ventas_x_articulo_refresh_grupo();  return false;", "Bbpassfld_leftall", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "", "", "", "");
;
   echo "</div>";
   echo "</td>";
   echo "<td>";
   echo " <select class=\"sc-js-input scFormObjectOdd css_grupo_obj" . $this->classes_100perc_fields['input'] . "\" style=\"\" name=\"grupo_dest\"  onBlur=\"scCssBlur(this);\"  onFocus=\"scCssFocus(this);\"  size=7 multiple onDblClick=\"nm_del_sel('grupo_dest', 'grupo_orig', null); do_ajax_control_ventas_x_articulo_refresh_grupo(); \" alt=\"{type: 'select', enterTab: false}\">";
   $x = 0 ; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          foreach ($this->grupo_1 as $Dados)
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
   echo " <input type=\"hidden\" name=\"grupo\" value=\"\">" ; 
   echo "</td></tr></table>";
   echo " <script>document.F1.grupo_dest.selectedIndex = -1;</script>" ; 
   echo "\r" ; 
   echo "</span>";
?> 
<?php  }?>
 </TD>
   <?php }?>

   <?php
   if (!isset($this->nm_new_label['subgrupo']))
   {
       $this->nm_new_label['subgrupo'] = "SUBGRUPO";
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
<?php  $this->subgrupo_1 = explode(";", trim($this->subgrupo)) ; ?>
    <TD class="scFormDataOdd css_subgrupo_line" id="hidden_field_data_subgrupo" style="<?php echo $sStyleHidden_subgrupo; ?>"> <span class="scFormLabelOddFormat css_subgrupo_label" style=""><span id="id_label_subgrupo"><?php echo $this->nm_new_label['subgrupo']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["subgrupo"]) &&  $this->nmgp_cmp_readonly["subgrupo"] == "on") { 
 
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['control_ventas_x_articulo']['Lookup_subgrupo']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['control_ventas_x_articulo']['Lookup_subgrupo'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['control_ventas_x_articulo']['Lookup_subgrupo']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['control_ventas_x_articulo']['Lookup_subgrupo'] = array(); 
}
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['control_ventas_x_articulo']['Lookup_subgrupo']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['control_ventas_x_articulo']['Lookup_subgrupo'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['control_ventas_x_articulo']['Lookup_subgrupo']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['control_ventas_x_articulo']['Lookup_subgrupo'] = array(); 
    }

   $old_value_fecha = $this->fecha;
   $old_value_fecha1 = $this->fecha1;
   $old_value_artic = $this->artic;
   $this->nm_tira_formatacao();
   $this->nm_converte_datas(false);


   $unformatted_value_fecha = $this->fecha;
   $unformatted_value_fecha1 = $this->fecha1;
   $unformatted_value_artic = $this->artic;

   $grupo_val_str = "''";
   if (!empty($this->grupo))
   {
       if (is_array($this->grupo))
       {
           $Tmp_array = $this->grupo;
       }
       else
       {
           $Tmp_array = explode(";", $this->grupo);
       }
       $grupo_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $grupo_val_str)
          {
             $grupo_val_str .= ", ";
          }
          $grupo_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $subgrupo_val_str = "''";
   if (!empty($this->subgrupo))
   {
       if (is_array($this->subgrupo))
       {
           $Tmp_array = $this->subgrupo;
       }
       else
       {
           $Tmp_array = explode(";", $this->subgrupo);
       }
       $subgrupo_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $subgrupo_val_str)
          {
             $subgrupo_val_str .= ", ";
          }
          $subgrupo_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $marca_val_str = "''";
   if (!empty($this->marca))
   {
       if (is_array($this->marca))
       {
           $Tmp_array = $this->marca;
       }
       else
       {
           $Tmp_array = explode(";", $this->marca);
       }
       $marca_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $marca_val_str)
          {
             $marca_val_str .= ", ";
          }
          $marca_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $nm_comando = "SELECT idsubgrupo, nombre  FROM subgrupo where id_grupo IN ($grupo_val_str) ORDER BY nombre";

   $this->fecha = $old_value_fecha;
   $this->fecha1 = $old_value_fecha1;
   $this->artic = $old_value_artic;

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
              $_SESSION['sc_session'][$this->Ini->sc_page]['control_ventas_x_articulo']['Lookup_subgrupo'][] = $rs->fields[0];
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
   echo "<table style=\"display: inline-block\"><tr><td>" ; 
   echo " <span id=\"idAjaxSelect_subgrupo\" class=\"" . $this->classes_100perc_fields['span_select'] . "\"><select class=\"sc-js-input scFormObjectOdd css_subgrupo_obj" . $this->classes_100perc_fields['input'] . "\" style=\"\" id=\"id_sc_field_subgrupo\" name=\"subgrupo_orig\" size=\"7\" multiple onDblClick=\"nm_add_sel('subgrupo_orig', 'subgrupo_dest', null);  \" alt=\"{type: 'select', enterTab: false}\">" ; 
   echo "\r" ; 
   while (!empty($todo[$x]) && !$nm_nao_carga) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          echo "  <option value=\"$cadaselect[1]\"" ; 
          foreach ($this->subgrupo_1 as $Dados)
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
   echo "<div class='scBtnPassField' id='subgrupo_all_right'>";
   echo 
        $sCondStyle = '';

        echo nmButtonOutput($this->arr_buttons, "bpassfld_rightall", "nm_add_all('subgrupo_orig', 'subgrupo_dest', null);    return false;", "nm_add_all('subgrupo_orig', 'subgrupo_dest', null);    return false;", "Bbpassfld_rightall", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "", "", "", "");
;
   echo "</div>";
   echo "<div class='scBtnPassField'>";
   echo 
        $sCondStyle = '';

        echo nmButtonOutput($this->arr_buttons, "bpassfld_right", "nm_add_sel('subgrupo_orig', 'subgrupo_dest', null);    return false;", "nm_add_sel('subgrupo_orig', 'subgrupo_dest', null);    return false;", "Bbpassfld_righ", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "", "", "", "");
;
   echo "</div>";
   echo "<div class='scBtnPassField'>";
   echo 
        $sCondStyle = '';

        echo nmButtonOutput($this->arr_buttons, "bpassfld_left", "nm_del_sel('subgrupo_dest', 'subgrupo_orig', null);    return false;", "nm_del_sel('subgrupo_dest', 'subgrupo_orig', null);    return false;", "Bbpassfld_left", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "", "", "", "");
;
   echo "</div>";
   echo "<div class='scBtnPassField' id='subgrupo_all_left'>";
   echo 
        $sCondStyle = '';

        echo nmButtonOutput($this->arr_buttons, "bpassfld_leftall", "nm_del_all('subgrupo_dest', 'subgrupo_orig', null);    return false;", "nm_del_all('subgrupo_dest', 'subgrupo_orig', null);    return false;", "Bbpassfld_leftall", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "", "", "", "");
;
   echo "</div>";
   echo "</td>";
   echo "<td>";
   echo " <select class=\"sc-js-input scFormObjectOdd css_subgrupo_obj" . $this->classes_100perc_fields['input'] . "\" style=\"\" name=\"subgrupo_dest\"  onBlur=\"scCssBlur(this);\"  onFocus=\"scCssFocus(this);\"  size=7 multiple onDblClick=\"nm_del_sel('subgrupo_dest', 'subgrupo_orig', null);  \" alt=\"{type: 'select', enterTab: false}\">";
   $x = 0 ; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          foreach ($this->subgrupo_1 as $Dados)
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
   echo " <input type=\"hidden\" name=\"subgrupo\" value=\"\">" ; 
   echo "</td></tr></table>";
   echo " <script>document.F1.subgrupo_dest.selectedIndex = -1;</script>" ; 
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
<?php $sStyleHidden_grupo_dumb = ('' == $sStyleHidden_grupo) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_grupo_dumb" style="<?php echo $sStyleHidden_grupo_dumb; ?>"></TD>
<?php $sStyleHidden_subgrupo_dumb = ('' == $sStyleHidden_subgrupo) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_subgrupo_dumb" style="<?php echo $sStyleHidden_subgrupo_dumb; ?>"></TD>
<?php if ($sc_hidden_no > 0) { echo "<tr style=\"display: none;\">"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
   if (!isset($this->nm_new_label['marca']))
   {
       $this->nm_new_label['marca'] = "MARCA";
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
<?php  $this->marca_1 = explode(";", trim($this->marca)) ; ?>
    <TD class="scFormDataOdd css_marca_line" id="hidden_field_data_marca" style="<?php echo $sStyleHidden_marca; ?>"> <span class="scFormLabelOddFormat css_marca_label" style=""><span id="id_label_marca"><?php echo $this->nm_new_label['marca']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["marca"]) &&  $this->nmgp_cmp_readonly["marca"] == "on") { 
 
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['control_ventas_x_articulo']['Lookup_marca']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['control_ventas_x_articulo']['Lookup_marca'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['control_ventas_x_articulo']['Lookup_marca']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['control_ventas_x_articulo']['Lookup_marca'] = array(); 
}
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['control_ventas_x_articulo']['Lookup_marca']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['control_ventas_x_articulo']['Lookup_marca'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['control_ventas_x_articulo']['Lookup_marca']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['control_ventas_x_articulo']['Lookup_marca'] = array(); 
    }

   $old_value_fecha = $this->fecha;
   $old_value_fecha1 = $this->fecha1;
   $old_value_artic = $this->artic;
   $this->nm_tira_formatacao();
   $this->nm_converte_datas(false);


   $unformatted_value_fecha = $this->fecha;
   $unformatted_value_fecha1 = $this->fecha1;
   $unformatted_value_artic = $this->artic;

   $grupo_val_str = "''";
   if (!empty($this->grupo))
   {
       if (is_array($this->grupo))
       {
           $Tmp_array = $this->grupo;
       }
       else
       {
           $Tmp_array = explode(";", $this->grupo);
       }
       $grupo_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $grupo_val_str)
          {
             $grupo_val_str .= ", ";
          }
          $grupo_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $subgrupo_val_str = "''";
   if (!empty($this->subgrupo))
   {
       if (is_array($this->subgrupo))
       {
           $Tmp_array = $this->subgrupo;
       }
       else
       {
           $Tmp_array = explode(";", $this->subgrupo);
       }
       $subgrupo_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $subgrupo_val_str)
          {
             $subgrupo_val_str .= ", ";
          }
          $subgrupo_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $marca_val_str = "''";
   if (!empty($this->marca))
   {
       if (is_array($this->marca))
       {
           $Tmp_array = $this->marca;
       }
       else
       {
           $Tmp_array = explode(";", $this->marca);
       }
       $marca_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $marca_val_str)
          {
             $marca_val_str .= ", ";
          }
          $marca_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $nm_comando = "SELECT id_marcas, marca  FROM marcas  ORDER BY marca";

   $this->fecha = $old_value_fecha;
   $this->fecha1 = $old_value_fecha1;
   $this->artic = $old_value_artic;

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
              $_SESSION['sc_session'][$this->Ini->sc_page]['control_ventas_x_articulo']['Lookup_marca'][] = $rs->fields[0];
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
   echo "<table style=\"display: inline-block\"><tr><td>" ; 
   echo " <span id=\"idAjaxSelect_marca\" class=\"" . $this->classes_100perc_fields['span_select'] . "\"><select class=\"sc-js-input scFormObjectOdd css_marca_obj" . $this->classes_100perc_fields['input'] . "\" style=\"\" id=\"id_sc_field_marca\" name=\"marca_orig\" size=\"7\" multiple onDblClick=\"nm_add_sel('marca_orig', 'marca_dest', null);  \" alt=\"{type: 'select', enterTab: false}\">" ; 
   echo "\r" ; 
   while (!empty($todo[$x]) && !$nm_nao_carga) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          echo "  <option value=\"$cadaselect[1]\"" ; 
          foreach ($this->marca_1 as $Dados)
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
   echo "<div class='scBtnPassField' id='marca_all_right'>";
   echo 
        $sCondStyle = '';

        echo nmButtonOutput($this->arr_buttons, "bpassfld_rightall", "nm_add_all('marca_orig', 'marca_dest', null);    return false;", "nm_add_all('marca_orig', 'marca_dest', null);    return false;", "Bbpassfld_rightall", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "", "", "", "");
;
   echo "</div>";
   echo "<div class='scBtnPassField'>";
   echo 
        $sCondStyle = '';

        echo nmButtonOutput($this->arr_buttons, "bpassfld_right", "nm_add_sel('marca_orig', 'marca_dest', null);    return false;", "nm_add_sel('marca_orig', 'marca_dest', null);    return false;", "Bbpassfld_righ", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "", "", "", "");
;
   echo "</div>";
   echo "<div class='scBtnPassField'>";
   echo 
        $sCondStyle = '';

        echo nmButtonOutput($this->arr_buttons, "bpassfld_left", "nm_del_sel('marca_dest', 'marca_orig', null);    return false;", "nm_del_sel('marca_dest', 'marca_orig', null);    return false;", "Bbpassfld_left", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "", "", "", "");
;
   echo "</div>";
   echo "<div class='scBtnPassField' id='marca_all_left'>";
   echo 
        $sCondStyle = '';

        echo nmButtonOutput($this->arr_buttons, "bpassfld_leftall", "nm_del_all('marca_dest', 'marca_orig', null);    return false;", "nm_del_all('marca_dest', 'marca_orig', null);    return false;", "Bbpassfld_leftall", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "", "", "", "");
;
   echo "</div>";
   echo "</td>";
   echo "<td>";
   echo " <select class=\"sc-js-input scFormObjectOdd css_marca_obj" . $this->classes_100perc_fields['input'] . "\" style=\"\" name=\"marca_dest\"  onBlur=\"scCssBlur(this);\"  onFocus=\"scCssFocus(this);\"  size=7 multiple onDblClick=\"nm_del_sel('marca_dest', 'marca_orig', null);  \" alt=\"{type: 'select', enterTab: false}\">";
   $x = 0 ; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          foreach ($this->marca_1 as $Dados)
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
   echo " <input type=\"hidden\" name=\"marca\" value=\"\">" ; 
   echo "</td></tr></table>";
   echo " <script>document.F1.marca_dest.selectedIndex = -1;</script>" ; 
   echo "\r" ; 
   echo "</span>";
?> 
<?php  }?>
 </TD>
   <?php }?>

    <TD class="scFormDataOdd" colspan="1" >&nbsp;</TD>




<?php if ($sc_hidden_yes > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } ?>
   </td></tr></table>
   </tr>
</TABLE></div><!-- bloco_f -->
</td></tr> 
<tr><td>
    <table style="border-collapse: collapse; border-width: 0px; width: 100%"><tr><td class="scFormToolbar" style="padding: 0px; spacing: 0px">
    <table style="border-collapse: collapse; border-width: 0px; width: 100%">
    <tr> 
     <td nowrap align="left" valign="middle" width="33%" class="scFormToolbarPadding"> 
<?php
    $NM_btn = false;
?>
     </td> 
     <td nowrap align="center" valign="middle" width="33%" class="scFormToolbarPadding"> 
<?php
        $sCondStyle = ($this->nmgp_botoes['ok'] == "on") ? '' : 'display: none;';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "bok", "scBtnFn_sys_format_ok()", "scBtnFn_sys_format_ok()", "sub_form_b", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "", "sc-unique-btn-1", "", "");?>
 
<?php
        $NM_btn = true;
?>
            </td> 
     <td nowrap align="right" valign="middle" width="33%" class="scFormToolbarPadding"> 
   </td></tr> 
   </table> 
   </td></tr></table> 
<?php
if (!$NM_btn && isset($NM_ult_sep))
{
    echo "    <script language=\"javascript\">";
    echo "      document.getElementById('" .  $NM_ult_sep . "').style.display='none';";
    echo "    </script>";
}
unset($NM_ult_sep);
?>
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
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['control_ventas_x_articulo']['masterValue']))
{
    if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['control_ventas_x_articulo']['dashboard_info']['under_dashboard']) && $_SESSION['sc_session'][$this->Ini->sc_page]['control_ventas_x_articulo']['dashboard_info']['under_dashboard']) {
?>
var dbParentFrame = $(parent.document).find("[name='<?php echo $_SESSION['sc_session'][$this->Ini->sc_page]['control_ventas_x_articulo']['dashboard_info']['parent_widget']; ?>']");
if (dbParentFrame && dbParentFrame[0] && dbParentFrame[0].contentWindow.scAjaxDetailValue)
{
<?php
        foreach ($_SESSION['sc_session'][$this->Ini->sc_page]['control_ventas_x_articulo']['masterValue'] as $cmp_master => $val_master)
        {
?>
    dbParentFrame[0].contentWindow.scAjaxDetailValue('<?php echo $cmp_master ?>', '<?php echo $val_master ?>');
<?php
        }
        unset($_SESSION['sc_session'][$this->Ini->sc_page]['control_ventas_x_articulo']['masterValue']);
?>
}
<?php
    }
    else {
?>
if (parent && parent.scAjaxDetailValue)
{
<?php
        foreach ($_SESSION['sc_session'][$this->Ini->sc_page]['control_ventas_x_articulo']['masterValue'] as $cmp_master => $val_master)
        {
?>
    parent.scAjaxDetailValue('<?php echo $cmp_master ?>', '<?php echo $val_master ?>');
<?php
        }
        unset($_SESSION['sc_session'][$this->Ini->sc_page]['control_ventas_x_articulo']['masterValue']);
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
    if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['control_ventas_x_articulo']['dashboard_info']['under_dashboard']) && $_SESSION['sc_session'][$this->Ini->sc_page]['control_ventas_x_articulo']['dashboard_info']['under_dashboard']) {
?>
<script>
 var dbParentFrame = $(parent.document).find("[name='<?php echo $_SESSION['sc_session'][$this->Ini->sc_page]['control_ventas_x_articulo']['dashboard_info']['parent_widget']; ?>']");
 dbParentFrame[0].contentWindow.scAjaxDetailStatus("control_ventas_x_articulo");
</script>
<?php
    }
    else {
        $sTamanhoIframe = isset($_POST['sc_ifr_height']) && '' != $_POST['sc_ifr_height'] ? '"' . $_POST['sc_ifr_height'] . '"' : '$(document).innerHeight()';
?>
<script>
 parent.scAjaxDetailStatus("control_ventas_x_articulo");
 parent.scAjaxDetailHeight("control_ventas_x_articulo", <?php echo $sTamanhoIframe; ?>);
</script>
<?php
    }
}
elseif (isset($_GET['script_case_detail']) && 'Y' == $_GET['script_case_detail'])
{
    if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['control_ventas_x_articulo']['dashboard_info']['under_dashboard']) && $_SESSION['sc_session'][$this->Ini->sc_page]['control_ventas_x_articulo']['dashboard_info']['under_dashboard']) {
    }
    else {
    $sTamanhoIframe = isset($_GET['sc_ifr_height']) && '' != $_GET['sc_ifr_height'] ? '"' . $_GET['sc_ifr_height'] . '"' : '$(document).innerHeight()';
?>
<script>
 if (0 == <?php echo $sTamanhoIframe; ?>) {
  setTimeout(function() {
   parent.scAjaxDetailHeight("control_ventas_x_articulo", <?php echo $sTamanhoIframe; ?>);
  }, 100);
 }
 else {
  parent.scAjaxDetailHeight("control_ventas_x_articulo", <?php echo $sTamanhoIframe; ?>);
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
if ($this->lig_edit_lookup && isset($_SESSION['sc_session'][$this->Ini->sc_page]['control_ventas_x_articulo']['sc_modal']) && $_SESSION['sc_session'][$this->Ini->sc_page]['control_ventas_x_articulo']['sc_modal'])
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
	function scBtnFn_sys_format_ok() {
		if ($("#sub_form_b.sc-unique-btn-1").length && $("#sub_form_b.sc-unique-btn-1").is(":visible")) {
			nm_atualiza('alterar');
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
$_SESSION['sc_session'][$this->Ini->sc_page]['control_ventas_x_articulo']['buttonStatus'] = $this->nmgp_botoes;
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
