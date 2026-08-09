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
 <TITLE><?php if ('novo' == $this->nmgp_opcao) { echo strip_tags("PRODUCTOS BANCARIOS"); } else { echo strip_tags("PRODUCTOS BANCARIOS"); } ?></TITLE>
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
 if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_cuentas_bancarias_mob']['embutida_pdf']))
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
<?php
   include_once("../_lib/css/" . $this->Ini->str_schema_all . "_tab.php");
 }
?>
 <link rel="stylesheet" type="text/css" href="<?php echo $this->Ini->path_link ?>form_cuentas_bancarias/form_cuentas_bancarias_<?php echo strtolower($_SESSION['scriptcase']['reg_conf']['css_dir']) ?>.css" />

<script>
var scFocusFirstErrorField = false;
var scFocusFirstErrorName  = "<?php echo $this->scFormFocusErrorName; ?>";
</script>

<?php
include_once("form_cuentas_bancarias_mob_sajax_js.php");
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

include_once('form_cuentas_bancarias_mob_jquery.php');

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

  $("#hidden_bloco_0,#hidden_bloco_3").each(function() {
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
  }
 }

 function changeImgName(imgOld, imgNew) {
   var aOld = imgOld.split("/");
   aOld.pop();
   aOld.push(imgNew);
   return aOld.join("/");
 }

 function addAutocomplete(elem) {


  $(".sc-ui-autocomp-banco", elem).on("focus", function() {
   var sId = $(this).attr("id").substr(6);
   scEventControl_data[sId]["autocomp"] = true;
  }).on("blur", function() {
   var sId = $(this).attr("id").substr(6), sRow = "banco" != sId ? sId.substr(5) : "";
   if ("" == $(this).val()) {
    var hasChanged = "" != $("#id_sc_field_" + sId).val();
    $("#id_sc_field_" + sId).val("");
    if (hasChanged) {
     if ('function' == typeof do_ajax_form_cuentas_bancarias_mob_event_banco_onchange) { do_ajax_form_cuentas_bancarias_mob_event_banco_onchange(sRow); }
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
     url: "form_cuentas_bancarias_mob.php",
     dataType: "json",
     data: {
      term: request.term,
      nmgp_opcao: "ajax_autocomp",
      nmgp_parms: "NM_ajax_opcao?#?autocomp_banco",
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
    var sId = $(this).attr("id").substr(6), sRow = 'banco' != sId ? sId.substr(5) : '';
    $("#id_sc_field_" + sId).val(ui.item.value);
    $(this).val(ui.item.label);
    event.preventDefault();
   },
   select: function (event, ui) {
    var sId = $(this).attr("id").substr(6), sRow = 'banco' != sId ? sId.substr(5) : '';
    $("#id_sc_field_" + sId).val(ui.item.value);
    $(this).val(ui.item.label);
    event.preventDefault();
    $("#id_sc_field_" + sId).trigger("focus");
   }
  });
  $("#id_ac_banco", elem).on("focus", function() {
    $("#id_sc_field_banco").trigger("focus");
  }).on("blur", function() {
    $("#id_sc_field_banco").trigger("blur");
  });

  $(".sc-ui-autocomp-responsable", elem).on("focus", function() {
   var sId = $(this).attr("id").substr(6);
   scEventControl_data[sId]["autocomp"] = true;
  }).on("blur", function() {
   var sId = $(this).attr("id").substr(6), sRow = "responsable" != sId ? sId.substr(11) : "";
   if ("" == $(this).val()) {
    var hasChanged = "" != $("#id_sc_field_" + sId).val();
    $("#id_sc_field_" + sId).val("");
    if (hasChanged) {
     if ('function' == typeof do_ajax_form_cuentas_bancarias_mob_event_responsable_onchange) { do_ajax_form_cuentas_bancarias_mob_event_responsable_onchange(sRow); }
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
     url: "form_cuentas_bancarias_mob.php",
     dataType: "json",
     data: {
      term: request.term,
      nmgp_opcao: "ajax_autocomp",
      nmgp_parms: "NM_ajax_opcao?#?autocomp_responsable",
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
    var sId = $(this).attr("id").substr(6), sRow = 'responsable' != sId ? sId.substr(11) : '';
    $("#id_sc_field_" + sId).val(ui.item.value);
    $(this).val(ui.item.label);
    event.preventDefault();
   },
   select: function (event, ui) {
    var sId = $(this).attr("id").substr(6), sRow = 'responsable' != sId ? sId.substr(11) : '';
    $("#id_sc_field_" + sId).val(ui.item.value);
    $(this).val(ui.item.label);
    event.preventDefault();
    $("#id_sc_field_" + sId).trigger("focus");
   }
  });
  $("#id_ac_responsable", elem).on("focus", function() {
    $("#id_sc_field_responsable").trigger("focus");
  }).on("blur", function() {
    $("#id_sc_field_responsable").trigger("blur");
  });

  $(".sc-ui-autocomp-cuanta_contable", elem).on("focus", function() {
   var sId = $(this).attr("id").substr(6);
   scEventControl_data[sId]["autocomp"] = true;
  }).on("blur", function() {
   var sId = $(this).attr("id").substr(6), sRow = "cuanta_contable" != sId ? sId.substr(15) : "";
   if ("" == $(this).val()) {
    var hasChanged = "" != $("#id_sc_field_" + sId).val();
    $("#id_sc_field_" + sId).val("");
    if (hasChanged) {
     if ('function' == typeof do_ajax_form_cuentas_bancarias_mob_event_cuanta_contable_onchange) { do_ajax_form_cuentas_bancarias_mob_event_cuanta_contable_onchange(sRow); }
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
     url: "form_cuentas_bancarias_mob.php",
     dataType: "json",
     data: {
      term: request.term,
      nmgp_opcao: "ajax_autocomp",
      nmgp_parms: "NM_ajax_opcao?#?autocomp_cuanta_contable",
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
    var sId = $(this).attr("id").substr(6), sRow = 'cuanta_contable' != sId ? sId.substr(15) : '';
    $("#id_sc_field_" + sId).val(ui.item.value);
    $(this).val(ui.item.label);
    event.preventDefault();
   },
   select: function (event, ui) {
    var sId = $(this).attr("id").substr(6), sRow = 'cuanta_contable' != sId ? sId.substr(15) : '';
    $("#id_sc_field_" + sId).val(ui.item.value);
    $(this).val(ui.item.label);
    event.preventDefault();
    $("#id_sc_field_" + sId).trigger("focus");
   }
  });
  $("#id_ac_cuanta_contable", elem).on("focus", function() {
    $("#id_sc_field_cuanta_contable").trigger("focus");
  }).on("blur", function() {
    $("#id_sc_field_cuanta_contable").trigger("blur");
  });

  $(".sc-ui-autocomp-cta_contable_niff", elem).on("focus", function() {
   var sId = $(this).attr("id").substr(6);
   scEventControl_data[sId]["autocomp"] = true;
  }).on("blur", function() {
   var sId = $(this).attr("id").substr(6), sRow = "cta_contable_niff" != sId ? sId.substr(17) : "";
   if ("" == $(this).val()) {
    var hasChanged = "" != $("#id_sc_field_" + sId).val();
    $("#id_sc_field_" + sId).val("");
    if (hasChanged) {
     if ('function' == typeof do_ajax_form_cuentas_bancarias_mob_event_cta_contable_niff_onchange) { do_ajax_form_cuentas_bancarias_mob_event_cta_contable_niff_onchange(sRow); }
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
     url: "form_cuentas_bancarias_mob.php",
     dataType: "json",
     data: {
      term: request.term,
      nmgp_opcao: "ajax_autocomp",
      nmgp_parms: "NM_ajax_opcao?#?autocomp_cta_contable_niff",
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
    var sId = $(this).attr("id").substr(6), sRow = 'cta_contable_niff' != sId ? sId.substr(17) : '';
    $("#id_sc_field_" + sId).val(ui.item.value);
    $(this).val(ui.item.label);
    event.preventDefault();
   },
   select: function (event, ui) {
    var sId = $(this).attr("id").substr(6), sRow = 'cta_contable_niff' != sId ? sId.substr(17) : '';
    $("#id_sc_field_" + sId).val(ui.item.value);
    $(this).val(ui.item.label);
    event.preventDefault();
    $("#id_sc_field_" + sId).trigger("focus");
   }
  });
  $("#id_ac_cta_contable_niff", elem).on("focus", function() {
    $("#id_sc_field_cta_contable_niff").trigger("focus");
  }).on("blur", function() {
    $("#id_sc_field_cta_contable_niff").trigger("blur");
  });

  $(".sc-ui-autocomp-contable_sobregiro", elem).on("focus", function() {
   var sId = $(this).attr("id").substr(6);
   scEventControl_data[sId]["autocomp"] = true;
  }).on("blur", function() {
   var sId = $(this).attr("id").substr(6), sRow = "contable_sobregiro" != sId ? sId.substr(18) : "";
   if ("" == $(this).val()) {
    var hasChanged = "" != $("#id_sc_field_" + sId).val();
    $("#id_sc_field_" + sId).val("");
    if (hasChanged) {
     if ('function' == typeof do_ajax_form_cuentas_bancarias_mob_event_contable_sobregiro_onchange) { do_ajax_form_cuentas_bancarias_mob_event_contable_sobregiro_onchange(sRow); }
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
     url: "form_cuentas_bancarias_mob.php",
     dataType: "json",
     data: {
      term: request.term,
      nmgp_opcao: "ajax_autocomp",
      nmgp_parms: "NM_ajax_opcao?#?autocomp_contable_sobregiro",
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
    var sId = $(this).attr("id").substr(6), sRow = 'contable_sobregiro' != sId ? sId.substr(18) : '';
    $("#id_sc_field_" + sId).val(ui.item.value);
    $(this).val(ui.item.label);
    event.preventDefault();
   },
   select: function (event, ui) {
    var sId = $(this).attr("id").substr(6), sRow = 'contable_sobregiro' != sId ? sId.substr(18) : '';
    $("#id_sc_field_" + sId).val(ui.item.value);
    $(this).val(ui.item.label);
    event.preventDefault();
    $("#id_sc_field_" + sId).trigger("focus");
   }
  });
  $("#id_ac_contable_sobregiro", elem).on("focus", function() {
    $("#id_sc_field_contable_sobregiro").trigger("focus");
  }).on("blur", function() {
    $("#id_sc_field_contable_sobregiro").trigger("blur");
  });
}
</script>
</HEAD>
<?php
$str_iframe_body = ('F' == $_SESSION['sc_session'][$this->Ini->sc_page]['form_cuentas_bancarias_mob']['run_iframe'] || 'R' == $_SESSION['sc_session'][$this->Ini->sc_page]['form_cuentas_bancarias_mob']['run_iframe']) ? 'margin: 2px;' : '';
 if (isset($_SESSION['nm_aba_bg_color']))
 {
     $this->Ini->cor_bg_grid = $_SESSION['nm_aba_bg_color'];
     $this->Ini->img_fun_pag = $_SESSION['nm_aba_bg_img'];
 }
if ($GLOBALS["erro_incl"] == 1)
{
    $this->nmgp_opcao = "novo";
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_cuentas_bancarias_mob']['opc_ant'] = "novo";
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_cuentas_bancarias_mob']['recarga'] = "novo";
}
if (empty($_SESSION['sc_session'][$this->Ini->sc_page]['form_cuentas_bancarias_mob']['recarga']))
{
    $opcao_botoes = $this->nmgp_opcao;
}
else
{
    $opcao_botoes = $_SESSION['sc_session'][$this->Ini->sc_page]['form_cuentas_bancarias_mob']['recarga'];
}
    $remove_margin = isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_cuentas_bancarias_mob']['dashboard_info']['remove_margin']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_cuentas_bancarias_mob']['dashboard_info']['remove_margin'] ? 'margin: 0; ' : '';
    $remove_border = '';
    $vertical_center = '';
?>
<body class="scFormPage" style="<?php echo $remove_margin . $str_iframe_body . $vertical_center; ?>">
<?php

if (isset($_SESSION['scriptcase']['form_cuentas_bancarias']['error_buffer']) && '' != $_SESSION['scriptcase']['form_cuentas_bancarias']['error_buffer'])
{
    echo $_SESSION['scriptcase']['form_cuentas_bancarias']['error_buffer'];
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
 include_once("form_cuentas_bancarias_mob_js0.php");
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
               action="form_cuentas_bancarias_mob.php" 
               target="_self">
<input type="hidden" name="nmgp_url_saida" value="">
<?php
if ('novo' == $this->nmgp_opcao || 'incluir' == $this->nmgp_opcao)
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_cuentas_bancarias_mob']['insert_validation'] = md5(time() . rand(1, 99999));
?>
<input type="hidden" name="nmgp_ins_valid" value="<?php echo $_SESSION['sc_session'][$this->Ini->sc_page]['form_cuentas_bancarias_mob']['insert_validation']; ?>">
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
$_SESSION['scriptcase']['error_span_title']['form_cuentas_bancarias_mob'] = $this->Ini->Error_icon_span;
$_SESSION['scriptcase']['error_icon_title']['form_cuentas_bancarias_mob'] = '' != $this->Ini->Err_ico_title ? $this->Ini->path_icones . '/' . $this->Ini->Err_ico_title : '';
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
  if (!$this->Embutida_call && (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_cuentas_bancarias_mob']['mostra_cab']) || $_SESSION['sc_session'][$this->Ini->sc_page]['form_cuentas_bancarias_mob']['mostra_cab'] != "N") && (!$_SESSION['sc_session'][$this->Ini->sc_page]['form_cuentas_bancarias_mob']['dashboard_info']['under_dashboard'] || !$_SESSION['sc_session'][$this->Ini->sc_page]['form_cuentas_bancarias_mob']['dashboard_info']['compact_mode'] || $_SESSION['sc_session'][$this->Ini->sc_page]['form_cuentas_bancarias_mob']['dashboard_info']['maximized']))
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
        	<td id="lin1_col1" class="scFormHeaderFont"><span><?php if ($this->nmgp_opcao == "novo") { echo "PRODUCTOS BANCARIOS"; } else { echo "PRODUCTOS BANCARIOS"; } ?></span></td>
            <td id="lin1_col2" class="scFormHeaderFont"><span><?php echo "" . $_SESSION['nom_cuenta'] . "" ?></span></td>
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
if (($this->Embutida_form || !$this->Embutida_call || $this->Grid_editavel || $this->Embutida_multi || ($this->Embutida_call && 'on' == $_SESSION['sc_session'][$this->Ini->sc_page]['form_cuentas_bancarias_mob']['embutida_liga_form_btn_nav'])) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_cuentas_bancarias_mob']['run_iframe'] != "F" && $_SESSION['sc_session'][$this->Ini->sc_page]['form_cuentas_bancarias_mob']['run_iframe'] != "R")
{
?>
    <table style="border-collapse: collapse; border-width: 0px; width: 100%"><tr><td class="scFormToolbar" style="padding: 0px; spacing: 0px">
    <table style="border-collapse: collapse; border-width: 0px; width: 100%">
    <tr> 
     <td nowrap align="left" valign="middle" width="33%" class="scFormToolbarPadding"> 
<?php
}
if (($this->Embutida_form || !$this->Embutida_call || $this->Grid_editavel || $this->Embutida_multi || ($this->Embutida_call && 'on' == $_SESSION['sc_session'][$this->Ini->sc_page]['form_cuentas_bancarias_mob']['embutida_liga_form_btn_nav'])) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_cuentas_bancarias_mob']['run_iframe'] != "F" && $_SESSION['sc_session'][$this->Ini->sc_page]['form_cuentas_bancarias_mob']['run_iframe'] != "R")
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
    if (($opcao_botoes == "novo") && (isset($_SESSION['scriptcase']['nm_sc_retorno']) && !empty($_SESSION['scriptcase']['nm_sc_retorno']) && ($nm_apl_dependente != 1 || $this->nm_Start_new) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_cuentas_bancarias_mob']['run_iframe'] != "F" && $_SESSION['sc_session'][$this->Ini->sc_page]['form_cuentas_bancarias_mob']['run_iframe'] != "R") && (!$this->Embutida_call) && ((!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_cuentas_bancarias_mob']['dashboard_info']['under_dashboard']) || !$_SESSION['sc_session'][$this->Ini->sc_page]['form_cuentas_bancarias_mob']['dashboard_info']['under_dashboard']))) {
        $sCondStyle = (($this->nm_flag_saida_novo == "S" || ($this->nm_Start_new && !$this->aba_iframe)) && $this->nmgp_botoes['exit'] == "on") ? '' : 'display: none;';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "bvoltar", "scBtnFn_sys_format_sai()", "scBtnFn_sys_format_sai()", "sc_b_sai_t", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "", "sc-unique-btn-20", "", "");?>
 
<?php
        $NM_btn = true;
    }
    if (($opcao_botoes == "novo") && (!isset($_SESSION['scriptcase']['nm_sc_retorno']) || empty($_SESSION['scriptcase']['nm_sc_retorno']) || $nm_apl_dependente == 1 || $_SESSION['sc_session'][$this->Ini->sc_page]['form_cuentas_bancarias_mob']['run_iframe'] == "F" || $_SESSION['sc_session'][$this->Ini->sc_page]['form_cuentas_bancarias_mob']['run_iframe'] == "R") && (!$this->Embutida_call) && ((!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_cuentas_bancarias_mob']['dashboard_info']['under_dashboard']) || !$_SESSION['sc_session'][$this->Ini->sc_page]['form_cuentas_bancarias_mob']['dashboard_info']['under_dashboard']))) {
        $sCondStyle = ($this->nm_flag_saida_novo == "S" && $this->nmgp_botoes['exit'] == "on") ? '' : 'display: none;';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "bvoltar", "scBtnFn_sys_format_sai()", "scBtnFn_sys_format_sai()", "sc_b_sai_t", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "", "sc-unique-btn-21", "", "");?>
 
<?php
        $NM_btn = true;
    }
    if (($opcao_botoes != "novo") && (!$this->Embutida_call) && ((!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_cuentas_bancarias_mob']['dashboard_info']['under_dashboard']) || !$_SESSION['sc_session'][$this->Ini->sc_page]['form_cuentas_bancarias_mob']['dashboard_info']['under_dashboard'] || (isset($this->is_calendar_app) && $this->is_calendar_app)))) {
        $sCondStyle = (isset($_SESSION['scriptcase']['nm_sc_retorno']) && !empty($_SESSION['scriptcase']['nm_sc_retorno']) && $nm_apl_dependente != 1 && $_SESSION['sc_session'][$this->Ini->sc_page]['form_cuentas_bancarias_mob']['run_iframe'] != "F" && $_SESSION['sc_session'][$this->Ini->sc_page]['form_cuentas_bancarias_mob']['run_iframe'] != "R" && !$this->aba_iframe && $this->nmgp_botoes['exit'] == "on") ? '' : 'display: none;';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "bsair", "scBtnFn_sys_format_sai()", "scBtnFn_sys_format_sai()", "sc_b_sai_t", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "__NM_HINT__ (Alt + Q)", "sc-unique-btn-22", "", "");?>
 
<?php
        $NM_btn = true;
    }
    if (($opcao_botoes != "novo") && (!$this->Embutida_call) && ((!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_cuentas_bancarias_mob']['dashboard_info']['under_dashboard']) || !$_SESSION['sc_session'][$this->Ini->sc_page]['form_cuentas_bancarias_mob']['dashboard_info']['under_dashboard'] || (isset($this->is_calendar_app) && $this->is_calendar_app)))) {
        $sCondStyle = (!isset($_SESSION['scriptcase']['nm_sc_retorno']) || empty($_SESSION['scriptcase']['nm_sc_retorno']) || $nm_apl_dependente == 1 || $_SESSION['sc_session'][$this->Ini->sc_page]['form_cuentas_bancarias_mob']['run_iframe'] == "F" || $_SESSION['sc_session'][$this->Ini->sc_page]['form_cuentas_bancarias_mob']['run_iframe'] == "R" || $this->aba_iframe || $this->nmgp_botoes['exit'] != "on") && ($_SESSION['sc_session'][$this->Ini->sc_page]['form_cuentas_bancarias_mob']['run_iframe'] != "R" && $_SESSION['sc_session'][$this->Ini->sc_page]['form_cuentas_bancarias_mob']['run_iframe'] != "F" && $this->nmgp_botoes['exit'] == "on") && ($nm_apl_dependente == 1 && $this->nmgp_botoes['exit'] == "on") ? '' : 'display: none;';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "bvoltar", "scBtnFn_sys_format_sai()", "scBtnFn_sys_format_sai()", "sc_b_sai_t", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "", "sc-unique-btn-23", "", "");?>
 
<?php
        $NM_btn = true;
    }
    if (($opcao_botoes != "novo") && (!$this->Embutida_call) && ((!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_cuentas_bancarias_mob']['dashboard_info']['under_dashboard']) || !$_SESSION['sc_session'][$this->Ini->sc_page]['form_cuentas_bancarias_mob']['dashboard_info']['under_dashboard'] || (isset($this->is_calendar_app) && $this->is_calendar_app)))) {
        $sCondStyle = (!isset($_SESSION['scriptcase']['nm_sc_retorno']) || empty($_SESSION['scriptcase']['nm_sc_retorno']) || $nm_apl_dependente == 1 || $_SESSION['sc_session'][$this->Ini->sc_page]['form_cuentas_bancarias_mob']['run_iframe'] == "F" || $_SESSION['sc_session'][$this->Ini->sc_page]['form_cuentas_bancarias_mob']['run_iframe'] == "R" || $this->aba_iframe || $this->nmgp_botoes['exit'] != "on") && ($_SESSION['sc_session'][$this->Ini->sc_page]['form_cuentas_bancarias_mob']['run_iframe'] != "R" && $_SESSION['sc_session'][$this->Ini->sc_page]['form_cuentas_bancarias_mob']['run_iframe'] != "F" && $this->nmgp_botoes['exit'] == "on") && ($nm_apl_dependente != 1 || $this->nmgp_botoes['exit'] != "on") && ((!$this->aba_iframe || $this->is_calendar_app) && $this->nmgp_botoes['exit'] == "on") ? '' : 'display: none;';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "bsair", "scBtnFn_sys_format_sai()", "scBtnFn_sys_format_sai()", "sc_b_sai_t", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "__NM_HINT__ (Alt + Q)", "sc-unique-btn-24", "", "");?>
 
<?php
        $NM_btn = true;
    }
}
if (($this->Embutida_form || !$this->Embutida_call || $this->Grid_editavel || $this->Embutida_multi || ($this->Embutida_call && 'on' == $_SESSION['sc_session'][$this->Ini->sc_page]['form_cuentas_bancarias_mob']['embutida_liga_form_btn_nav'])) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_cuentas_bancarias_mob']['run_iframe'] != "F" && $_SESSION['sc_session'][$this->Ini->sc_page]['form_cuentas_bancarias_mob']['run_iframe'] != "R")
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
       if (!empty($_SESSION['sc_session'][$this->Ini->sc_page]['form_cuentas_bancarias_mob']['where_filter']))
       {
           $_SESSION['sc_session'][$this->Ini->sc_page]['form_cuentas_bancarias_mob']['empty_filter'] = true;
       }
  }
?>
<?php $sc_hidden_no = 1; $sc_hidden_yes = 0; ?>
   <a name="bloco_0"></a>
   <table width="100%" height="100%" cellpadding="0" cellspacing=0><tr valign="top"><td width="100%" height="">
<div id="div_hidden_bloco_0"><!-- bloco_c -->
<?php
   if (!isset($this->nmgp_cmp_hidden['id_cuenta']))
   {
       $this->nmgp_cmp_hidden['id_cuenta'] = 'off';
   }
?>
<TABLE align="center" id="hidden_bloco_0" class="scFormTable<?php echo $this->classes_100perc_fields['table'] ?>" width="100%" style="height: 100%;">   <tr>


    <TD colspan="1" height="20" class="scFormBlock">
     <TABLE style="padding: 0px; spacing: 0px; border-width: 0px;" width="100%" height="100%">
      <TR>
       <TD align="" valign="" class="scFormBlockFont"><?php if ('' != $this->Ini->Block_img_exp && '' != $this->Ini->Block_img_col && !$this->Ini->Export_img_zip) { echo "<table style=\"border-collapse: collapse; height: 100%; width: 100%\"><tr><td style=\"vertical-align: middle; border-width: 0px; padding: 0px 2px 0px 0px\"><img id=\"SC_blk_pdf0\" src=\"" . $this->Ini->path_icones . "/" . $this->Ini->Block_img_col . "\" style=\"border: 0px; float: left\" class=\"sc-ui-block-control\"></td><td style=\"border-width: 0px; padding: 0px; width: 100%;\" class=\"scFormBlockAlign\">"; } ?>Información general<?php if ('' != $this->Ini->Block_img_exp && '' != $this->Ini->Block_img_col && !$this->Ini->Export_img_zip) { echo "</td></tr></table>"; } ?></TD>
       
      </TR>
     </TABLE>
    </TD>




   </tr>
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['banco']))
    {
        $this->nm_new_label['banco'] = "Banco";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $banco = $this->banco;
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

    <TD class="scFormDataOdd css_banco_line" id="hidden_field_data_banco" style="<?php echo $sStyleHidden_banco; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_banco_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_banco_label" style=""><span id="id_label_banco"><?php echo $this->nm_new_label['banco']; ?></span><?php if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_cuentas_bancarias_mob']['php_cmp_required']['banco']) || $_SESSION['sc_session'][$this->Ini->sc_page]['form_cuentas_bancarias_mob']['php_cmp_required']['banco'] == "on") { ?> <span class="scFormRequiredOdd">*</span> <?php }?></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["banco"]) &&  $this->nmgp_cmp_readonly["banco"] == "on") { 

 ?>
<input type="hidden" name="banco" value="<?php echo $this->form_encode_input($banco) . "\">" . $banco . ""; ?>
<?php } else { ?>

<?php
$aRecData['banco'] = $this->banco;
$aLookup = array();
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_cuentas_bancarias_mob']['Lookup_banco']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_cuentas_bancarias_mob']['Lookup_banco'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_cuentas_bancarias_mob']['Lookup_banco']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_cuentas_bancarias_mob']['Lookup_banco'] = array(); 
    }

   $old_value_porcentaje_imp = $this->porcentaje_imp;
   $old_value_saldo = $this->saldo;
   $old_value_cupo = $this->cupo;
   $old_value_sobregiro = $this->sobregiro;
   $old_value_responsable = $this->responsable;
   $old_value_conse_actual = $this->conse_actual;
   $old_value_cta_contable_niff = $this->cta_contable_niff;
   $old_value_contable_sobregiro = $this->contable_sobregiro;
   $old_value_id_cuenta = $this->id_cuenta;
   $this->nm_tira_formatacao();


   $unformatted_value_porcentaje_imp = $this->porcentaje_imp;
   $unformatted_value_saldo = $this->saldo;
   $unformatted_value_cupo = $this->cupo;
   $unformatted_value_sobregiro = $this->sobregiro;
   $unformatted_value_responsable = $this->responsable;
   $unformatted_value_conse_actual = $this->conse_actual;
   $unformatted_value_cta_contable_niff = $this->cta_contable_niff;
   $unformatted_value_contable_sobregiro = $this->contable_sobregiro;
   $unformatted_value_id_cuenta = $this->id_cuenta;

   $nm_comando = "SELECT id, razon_social FROM entidad_banco WHERE id = " . substr($this->Db->qstr($this->banco), 1, -1) . " ORDER BY razon_social";

   $this->porcentaje_imp = $old_value_porcentaje_imp;
   $this->saldo = $old_value_saldo;
   $this->cupo = $old_value_cupo;
   $this->sobregiro = $old_value_sobregiro;
   $this->responsable = $old_value_responsable;
   $this->conse_actual = $old_value_conse_actual;
   $this->cta_contable_niff = $old_value_cta_contable_niff;
   $this->contable_sobregiro = $old_value_contable_sobregiro;
   $this->id_cuenta = $old_value_id_cuenta;

   if ('' != $this->banco)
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
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_cuentas_bancarias_mob']['Lookup_banco'][] = $rs->fields[0];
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
$sAutocompValue = (isset($aLookup[0][$this->banco])) ? $aLookup[0][$this->banco] : $this->banco;
$banco_look = (isset($aLookup[0][$this->banco])) ? $aLookup[0][$this->banco] : $this->banco;
?>
<span id="id_read_on_banco" class="sc-ui-readonly-banco css_banco_line" style="<?php echo $sStyleReadLab_banco; ?>"><?php echo $this->form_format_readonly("banco", str_replace("<", "&lt;", $banco_look)); ?></span><span id="id_read_off_banco" class="css_read_off_banco<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_banco; ?>">
 <input class="sc-js-input scFormObjectOdd css_banco_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="display: none;" id="id_sc_field_banco" type=text name="banco" value="<?php echo $this->form_encode_input($banco) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=11"; } ?> maxlength=11 style="display: none" alt="{datatype: 'text', maxLength: 11, allowedChars: '<?php echo $this->allowedCharsCharset("") ?>', lettersCase: '', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" >
<?php
$aRecData['banco'] = $this->banco;
$aLookup = array();
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_cuentas_bancarias_mob']['Lookup_banco']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_cuentas_bancarias_mob']['Lookup_banco'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_cuentas_bancarias_mob']['Lookup_banco']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_cuentas_bancarias_mob']['Lookup_banco'] = array(); 
    }

   $old_value_porcentaje_imp = $this->porcentaje_imp;
   $old_value_saldo = $this->saldo;
   $old_value_cupo = $this->cupo;
   $old_value_sobregiro = $this->sobregiro;
   $old_value_responsable = $this->responsable;
   $old_value_conse_actual = $this->conse_actual;
   $old_value_cta_contable_niff = $this->cta_contable_niff;
   $old_value_contable_sobregiro = $this->contable_sobregiro;
   $old_value_id_cuenta = $this->id_cuenta;
   $this->nm_tira_formatacao();


   $unformatted_value_porcentaje_imp = $this->porcentaje_imp;
   $unformatted_value_saldo = $this->saldo;
   $unformatted_value_cupo = $this->cupo;
   $unformatted_value_sobregiro = $this->sobregiro;
   $unformatted_value_responsable = $this->responsable;
   $unformatted_value_conse_actual = $this->conse_actual;
   $unformatted_value_cta_contable_niff = $this->cta_contable_niff;
   $unformatted_value_contable_sobregiro = $this->contable_sobregiro;
   $unformatted_value_id_cuenta = $this->id_cuenta;

   $nm_comando = "SELECT id, razon_social FROM entidad_banco WHERE id = " . substr($this->Db->qstr($this->banco), 1, -1) . " ORDER BY razon_social";

   $this->porcentaje_imp = $old_value_porcentaje_imp;
   $this->saldo = $old_value_saldo;
   $this->cupo = $old_value_cupo;
   $this->sobregiro = $old_value_sobregiro;
   $this->responsable = $old_value_responsable;
   $this->conse_actual = $old_value_conse_actual;
   $this->cta_contable_niff = $old_value_cta_contable_niff;
   $this->contable_sobregiro = $old_value_contable_sobregiro;
   $this->id_cuenta = $old_value_id_cuenta;

   if ('' != $this->banco)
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
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_cuentas_bancarias_mob']['Lookup_banco'][] = $rs->fields[0];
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
$sAutocompValue = (isset($aLookup[0][$this->banco])) ? $aLookup[0][$this->banco] : '';
$banco_look = (isset($aLookup[0][$this->banco])) ? $aLookup[0][$this->banco] : '';
?>
<input type="text" id="id_ac_banco" name="banco_autocomp" class="scFormObjectOdd sc-ui-autocomp-banco css_banco_obj<?php echo $this->classes_100perc_fields['input'] ?>" size="30" value="<?php echo $sAutocompValue; ?>" alt="{datatype: 'text', maxLength: 11, allowedChars: '<?php echo $this->allowedCharsCharset("") ?>', lettersCase: '', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}"  /></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_banco_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_banco_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['band']))
    {
        $this->nm_new_label['band'] = "Funcion";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $band = $this->band;
   $sStyleHidden_band = '';
   if (isset($this->nmgp_cmp_hidden['band']) && $this->nmgp_cmp_hidden['band'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['band']);
       $sStyleHidden_band = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_band = 'display: none;';
   $sStyleReadInp_band = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['band']) && $this->nmgp_cmp_readonly['band'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['band']);
       $sStyleReadLab_band = '';
       $sStyleReadInp_band = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['band']) && $this->nmgp_cmp_hidden['band'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="band" value="<?php echo $this->form_encode_input($band) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_band_line" id="hidden_field_data_band" style="<?php echo $sStyleHidden_band; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_band_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_band_label" style=""><span id="id_label_band"><?php echo $this->nm_new_label['band']; ?></span><?php if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_cuentas_bancarias_mob']['php_cmp_required']['band']) || $_SESSION['sc_session'][$this->Ini->sc_page]['form_cuentas_bancarias_mob']['php_cmp_required']['band'] == "on") { ?> <span class="scFormRequiredOdd">*</span> <?php }?></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["band"]) &&  $this->nmgp_cmp_readonly["band"] == "on") { 

 if ("0" == $this->band) { $band_look = "Banco";} 
 if ("1" == $this->band) { $band_look = "Caja";} 
?>
<input type="hidden" name="band" value="<?php echo $this->form_encode_input($band) . "\">" . $band_look . ""; ?>
<?php } else { ?>

<?php

 if ("0" == $this->band) { $band_look = "Banco";} 
 if ("1" == $this->band) { $band_look = "Caja";} 
?>
<span id="id_read_on_band"  class="css_band_line" style="<?php echo $sStyleReadLab_band; ?>"><?php echo $this->form_format_readonly("band", $this->form_encode_input($band_look)); ?></span><span id="id_read_off_band" class="css_read_off_band css_band_line" style="<?php echo $sStyleReadInp_band; ?>"><div id="idAjaxRadio_band" style="display: inline-block"  class="css_band_line">
<TABLE cellspacing=0 cellpadding=0 border=0><TR>
  <TD class="scFormDataFontOdd css_band_line"> <div class="sc radio">
<?php $tempOptionId = "id-opt-band" . $sc_seq_vert . "-1"; ?>
    <input id="<?php echo $tempOptionId ?>"  class="sc-ui-radio-band sc-ui-radio-band" type=radio name="band" value="0"
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_cuentas_bancarias_mob']['Lookup_band'][] = '0'; ?>
<?php  if ("0" == $this->band)  { echo " checked" ;} ?><?php  if (empty($this->band)) { echo " checked" ;} ?>  onClick="" ><span></span>
<label for="<?php echo $tempOptionId ?>">Banco</label> </div>
</TD>
  <TD class="scFormDataFontOdd css_band_line"> <div class="sc radio">
<?php $tempOptionId = "id-opt-band" . $sc_seq_vert . "-2"; ?>
    <input id="<?php echo $tempOptionId ?>"  class="sc-ui-radio-band sc-ui-radio-band" type=radio name="band" value="1"
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_cuentas_bancarias_mob']['Lookup_band'][] = '1'; ?>
<?php  if ("1" == $this->band)  { echo " checked" ;} ?>  onClick="" ><span></span>
<label for="<?php echo $tempOptionId ?>">Caja</label> </div>
</TD>
</TR></TABLE>
</div>
</span><?php  }?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_band_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_band_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
   if (!isset($this->nm_new_label['transfer']))
   {
       $this->nm_new_label['transfer'] = "Aplica Transferencia";
   }
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $transfer = $this->transfer;
   $sStyleHidden_transfer = '';
   if (isset($this->nmgp_cmp_hidden['transfer']) && $this->nmgp_cmp_hidden['transfer'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['transfer']);
       $sStyleHidden_transfer = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_transfer = 'display: none;';
   $sStyleReadInp_transfer = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['transfer']) && $this->nmgp_cmp_readonly['transfer'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['transfer']);
       $sStyleReadLab_transfer = '';
       $sStyleReadInp_transfer = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['transfer']) && $this->nmgp_cmp_hidden['transfer'] == 'off') { $sc_hidden_yes++; ?>
<input type=hidden name="transfer" value="<?php echo $this->form_encode_input($this->transfer) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_transfer_line" id="hidden_field_data_transfer" style="<?php echo $sStyleHidden_transfer; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_transfer_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_transfer_label" style=""><span id="id_label_transfer"><?php echo $this->nm_new_label['transfer']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["transfer"]) &&  $this->nmgp_cmp_readonly["transfer"] == "on") { 

$transfer_look = "";
 if ($this->transfer == "1") { $transfer_look .= "SI" ;} 
 if ($this->transfer == "0") { $transfer_look .= "NO" ;} 
 if (empty($transfer_look)) { $transfer_look = $this->transfer; }
?>
<input type="hidden" name="transfer" value="<?php echo $this->form_encode_input($transfer) . "\">" . $transfer_look . ""; ?>
<?php } else { ?>
<?php

$transfer_look = "";
 if ($this->transfer == "1") { $transfer_look .= "SI" ;} 
 if ($this->transfer == "0") { $transfer_look .= "NO" ;} 
 if (empty($transfer_look)) { $transfer_look = $this->transfer; }
?>
<span id="id_read_on_transfer" class="css_transfer_line"  style="<?php echo $sStyleReadLab_transfer; ?>"><?php echo $this->form_format_readonly("transfer", $this->form_encode_input($transfer_look)); ?></span><span id="id_read_off_transfer" class="css_read_off_transfer<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap; <?php echo $sStyleReadInp_transfer; ?>">
 <span id="idAjaxSelect_transfer" class="<?php echo $this->classes_100perc_fields['span_select'] ?>"><select class="sc-js-input scFormObjectOdd css_transfer_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_transfer" name="transfer" size="1" alt="{type: 'select', enterTab: false}">
 <option  value="1" <?php  if ($this->transfer == "1") { echo " selected" ;} ?>>SI</option>
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_cuentas_bancarias_mob']['Lookup_transfer'][] = '1'; ?>
 <option  value="0" <?php  if ($this->transfer == "0") { echo " selected" ;} ?>>NO</option>
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_cuentas_bancarias_mob']['Lookup_transfer'][] = '0'; ?>
 </select></span>
</span><?php  }?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_transfer_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_transfer_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
   if (!isset($this->nm_new_label['activa']))
   {
       $this->nm_new_label['activa'] = "Estado";
   }
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $activa = $this->activa;
   $sStyleHidden_activa = '';
   if (isset($this->nmgp_cmp_hidden['activa']) && $this->nmgp_cmp_hidden['activa'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['activa']);
       $sStyleHidden_activa = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_activa = 'display: none;';
   $sStyleReadInp_activa = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['activa']) && $this->nmgp_cmp_readonly['activa'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['activa']);
       $sStyleReadLab_activa = '';
       $sStyleReadInp_activa = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['activa']) && $this->nmgp_cmp_hidden['activa'] == 'off') { $sc_hidden_yes++; ?>
<input type=hidden name="activa" value="<?php echo $this->form_encode_input($this->activa) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_activa_line" id="hidden_field_data_activa" style="<?php echo $sStyleHidden_activa; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_activa_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_activa_label" style=""><span id="id_label_activa"><?php echo $this->nm_new_label['activa']; ?></span><?php if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_cuentas_bancarias_mob']['php_cmp_required']['activa']) || $_SESSION['sc_session'][$this->Ini->sc_page]['form_cuentas_bancarias_mob']['php_cmp_required']['activa'] == "on") { ?> <span class="scFormRequiredOdd">*</span> <?php }?></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["activa"]) &&  $this->nmgp_cmp_readonly["activa"] == "on") { 

$activa_look = "";
 if ($this->activa == "0") { $activa_look .= "INACTIVO" ;} 
 if ($this->activa == "1") { $activa_look .= "ACTIVO" ;} 
 if (empty($activa_look)) { $activa_look = $this->activa; }
?>
<input type="hidden" name="activa" value="<?php echo $this->form_encode_input($activa) . "\">" . $activa_look . ""; ?>
<?php } else { ?>
<?php

$activa_look = "";
 if ($this->activa == "0") { $activa_look .= "INACTIVO" ;} 
 if ($this->activa == "1") { $activa_look .= "ACTIVO" ;} 
 if (empty($activa_look)) { $activa_look = $this->activa; }
?>
<span id="id_read_on_activa" class="css_activa_line"  style="<?php echo $sStyleReadLab_activa; ?>"><?php echo $this->form_format_readonly("activa", $this->form_encode_input($activa_look)); ?></span><span id="id_read_off_activa" class="css_read_off_activa<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap; <?php echo $sStyleReadInp_activa; ?>">
 <span id="idAjaxSelect_activa" class="<?php echo $this->classes_100perc_fields['span_select'] ?>"><select class="sc-js-input scFormObjectOdd css_activa_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_activa" name="activa" size="1" alt="{type: 'select', enterTab: false}">
 <option  value="0" <?php  if ($this->activa == "0") { echo " selected" ;} ?><?php  if (empty($this->activa)) { echo " selected" ;} ?>>INACTIVO</option>
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_cuentas_bancarias_mob']['Lookup_activa'][] = '0'; ?>
 <option  value="1" <?php  if ($this->activa == "1") { echo " selected" ;} ?>>ACTIVO</option>
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_cuentas_bancarias_mob']['Lookup_activa'][] = '1'; ?>
 </select></span>
</span><?php  }?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_activa_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_activa_text"></span></td></tr></table></td></tr></table> </TD>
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

    <TD class="scFormDataOdd css_nombre_line" id="hidden_field_data_nombre" style="<?php echo $sStyleHidden_nombre; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_nombre_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_nombre_label" style=""><span id="id_label_nombre"><?php echo $this->nm_new_label['nombre']; ?></span><?php if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_cuentas_bancarias_mob']['php_cmp_required']['nombre']) || $_SESSION['sc_session'][$this->Ini->sc_page]['form_cuentas_bancarias_mob']['php_cmp_required']['nombre'] == "on") { ?> <span class="scFormRequiredOdd">*</span> <?php }?></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["nombre"]) &&  $this->nmgp_cmp_readonly["nombre"] == "on") { 

 ?>
<input type="hidden" name="nombre" value="<?php echo $this->form_encode_input($nombre) . "\">" . $nombre . ""; ?>
<?php } else { ?>
<span id="id_read_on_nombre" class="sc-ui-readonly-nombre css_nombre_line" style="<?php echo $sStyleReadLab_nombre; ?>"><?php echo $this->form_format_readonly("nombre", $this->form_encode_input($this->nombre)); ?></span><span id="id_read_off_nombre" class="css_read_off_nombre<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_nombre; ?>">
 <input class="sc-js-input scFormObjectOdd css_nombre_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_nombre" type=text name="nombre" value="<?php echo $this->form_encode_input($nombre) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=50"; } ?> maxlength=255 alt="{datatype: 'text', maxLength: 255, allowedChars: '<?php echo $this->allowedCharsCharset("") ?>', lettersCase: '', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_nombre_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_nombre_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 






<?php $sStyleHidden_nombre_dumb = ('' == $sStyleHidden_nombre) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_nombre_dumb" style="<?php echo $sStyleHidden_nombre_dumb; ?>"></TD>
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
   if (!isset($this->nm_new_label['tipo_cuenta']))
   {
       $this->nm_new_label['tipo_cuenta'] = "Producto";
   }
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $tipo_cuenta = $this->tipo_cuenta;
   $sStyleHidden_tipo_cuenta = '';
   if (isset($this->nmgp_cmp_hidden['tipo_cuenta']) && $this->nmgp_cmp_hidden['tipo_cuenta'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['tipo_cuenta']);
       $sStyleHidden_tipo_cuenta = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_tipo_cuenta = 'display: none;';
   $sStyleReadInp_tipo_cuenta = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['tipo_cuenta']) && $this->nmgp_cmp_readonly['tipo_cuenta'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['tipo_cuenta']);
       $sStyleReadLab_tipo_cuenta = '';
       $sStyleReadInp_tipo_cuenta = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['tipo_cuenta']) && $this->nmgp_cmp_hidden['tipo_cuenta'] == 'off') { $sc_hidden_yes++; ?>
<input type=hidden name="tipo_cuenta" value="<?php echo $this->form_encode_input($this->tipo_cuenta) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_tipo_cuenta_line" id="hidden_field_data_tipo_cuenta" style="<?php echo $sStyleHidden_tipo_cuenta; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_tipo_cuenta_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_tipo_cuenta_label" style=""><span id="id_label_tipo_cuenta"><?php echo $this->nm_new_label['tipo_cuenta']; ?></span><?php if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_cuentas_bancarias_mob']['php_cmp_required']['tipo_cuenta']) || $_SESSION['sc_session'][$this->Ini->sc_page]['form_cuentas_bancarias_mob']['php_cmp_required']['tipo_cuenta'] == "on") { ?> <span class="scFormRequiredOdd">*</span> <?php }?></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["tipo_cuenta"]) &&  $this->nmgp_cmp_readonly["tipo_cuenta"] == "on") { 

$tipo_cuenta_look = "";
 if ($this->tipo_cuenta == "1") { $tipo_cuenta_look .= "CTA AHORROS" ;} 
 if ($this->tipo_cuenta == "2") { $tipo_cuenta_look .= "CTA CRRTE" ;} 
 if ($this->tipo_cuenta == "3") { $tipo_cuenta_look .= "TARJETA DE CREDITO / FACTORING" ;} 
 if ($this->tipo_cuenta == "4") { $tipo_cuenta_look .= "CREDITO BANCARIO" ;} 
 if (empty($tipo_cuenta_look)) { $tipo_cuenta_look = $this->tipo_cuenta; }
?>
<input type="hidden" name="tipo_cuenta" value="<?php echo $this->form_encode_input($tipo_cuenta) . "\">" . $tipo_cuenta_look . ""; ?>
<?php } else { ?>
<?php

$tipo_cuenta_look = "";
 if ($this->tipo_cuenta == "1") { $tipo_cuenta_look .= "CTA AHORROS" ;} 
 if ($this->tipo_cuenta == "2") { $tipo_cuenta_look .= "CTA CRRTE" ;} 
 if ($this->tipo_cuenta == "3") { $tipo_cuenta_look .= "TARJETA DE CREDITO / FACTORING" ;} 
 if ($this->tipo_cuenta == "4") { $tipo_cuenta_look .= "CREDITO BANCARIO" ;} 
 if (empty($tipo_cuenta_look)) { $tipo_cuenta_look = $this->tipo_cuenta; }
?>
<span id="id_read_on_tipo_cuenta" class="css_tipo_cuenta_line"  style="<?php echo $sStyleReadLab_tipo_cuenta; ?>"><?php echo $this->form_format_readonly("tipo_cuenta", $this->form_encode_input($tipo_cuenta_look)); ?></span><span id="id_read_off_tipo_cuenta" class="css_read_off_tipo_cuenta<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap; <?php echo $sStyleReadInp_tipo_cuenta; ?>">
 <span id="idAjaxSelect_tipo_cuenta" class="<?php echo $this->classes_100perc_fields['span_select'] ?>"><select class="sc-js-input scFormObjectOdd css_tipo_cuenta_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_tipo_cuenta" name="tipo_cuenta" size="1" alt="{type: 'select', enterTab: false}">
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_cuentas_bancarias_mob']['Lookup_tipo_cuenta'][] = ''; ?>
 <option value=""></option>
 <option  value="1" <?php  if ($this->tipo_cuenta == "1") { echo " selected" ;} ?>>CTA AHORROS</option>
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_cuentas_bancarias_mob']['Lookup_tipo_cuenta'][] = '1'; ?>
 <option  value="2" <?php  if ($this->tipo_cuenta == "2") { echo " selected" ;} ?>>CTA CRRTE</option>
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_cuentas_bancarias_mob']['Lookup_tipo_cuenta'][] = '2'; ?>
 <option  value="3" <?php  if ($this->tipo_cuenta == "3") { echo " selected" ;} ?>>TARJETA DE CREDITO / FACTORING</option>
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_cuentas_bancarias_mob']['Lookup_tipo_cuenta'][] = '3'; ?>
 <option  value="4" <?php  if ($this->tipo_cuenta == "4") { echo " selected" ;} ?>>CREDITO BANCARIO</option>
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_cuentas_bancarias_mob']['Lookup_tipo_cuenta'][] = '4'; ?>
 </select></span>
</span><?php  }?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_tipo_cuenta_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_tipo_cuenta_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['numero_cuenta']))
    {
        $this->nm_new_label['numero_cuenta'] = "Numero";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $numero_cuenta = $this->numero_cuenta;
   $sStyleHidden_numero_cuenta = '';
   if (isset($this->nmgp_cmp_hidden['numero_cuenta']) && $this->nmgp_cmp_hidden['numero_cuenta'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['numero_cuenta']);
       $sStyleHidden_numero_cuenta = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_numero_cuenta = 'display: none;';
   $sStyleReadInp_numero_cuenta = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['numero_cuenta']) && $this->nmgp_cmp_readonly['numero_cuenta'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['numero_cuenta']);
       $sStyleReadLab_numero_cuenta = '';
       $sStyleReadInp_numero_cuenta = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['numero_cuenta']) && $this->nmgp_cmp_hidden['numero_cuenta'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="numero_cuenta" value="<?php echo $this->form_encode_input($numero_cuenta) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_numero_cuenta_line" id="hidden_field_data_numero_cuenta" style="<?php echo $sStyleHidden_numero_cuenta; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_numero_cuenta_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_numero_cuenta_label" style=""><span id="id_label_numero_cuenta"><?php echo $this->nm_new_label['numero_cuenta']; ?></span><?php if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_cuentas_bancarias_mob']['php_cmp_required']['numero_cuenta']) || $_SESSION['sc_session'][$this->Ini->sc_page]['form_cuentas_bancarias_mob']['php_cmp_required']['numero_cuenta'] == "on") { ?> <span class="scFormRequiredOdd">*</span> <?php }?></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["numero_cuenta"]) &&  $this->nmgp_cmp_readonly["numero_cuenta"] == "on") { 

 ?>
<input type="hidden" name="numero_cuenta" value="<?php echo $this->form_encode_input($numero_cuenta) . "\">" . $numero_cuenta . ""; ?>
<?php } else { ?>
<span id="id_read_on_numero_cuenta" class="sc-ui-readonly-numero_cuenta css_numero_cuenta_line" style="<?php echo $sStyleReadLab_numero_cuenta; ?>"><?php echo $this->form_format_readonly("numero_cuenta", $this->form_encode_input($this->numero_cuenta)); ?></span><span id="id_read_off_numero_cuenta" class="css_read_off_numero_cuenta<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_numero_cuenta; ?>">
 <input class="sc-js-input scFormObjectOdd css_numero_cuenta_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_numero_cuenta" type=text name="numero_cuenta" value="<?php echo $this->form_encode_input($numero_cuenta) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=50"; } ?> maxlength=45 alt="{datatype: 'text', maxLength: 45, allowedChars: '<?php echo $this->allowedCharsCharset("") ?>', lettersCase: '', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_numero_cuenta_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_numero_cuenta_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['excenta']))
    {
        $this->nm_new_label['excenta'] = "Excento GMF?";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $excenta = $this->excenta;
   $sStyleHidden_excenta = '';
   if (isset($this->nmgp_cmp_hidden['excenta']) && $this->nmgp_cmp_hidden['excenta'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['excenta']);
       $sStyleHidden_excenta = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_excenta = 'display: none;';
   $sStyleReadInp_excenta = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['excenta']) && $this->nmgp_cmp_readonly['excenta'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['excenta']);
       $sStyleReadLab_excenta = '';
       $sStyleReadInp_excenta = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['excenta']) && $this->nmgp_cmp_hidden['excenta'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="excenta" value="<?php echo $this->form_encode_input($excenta) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_excenta_line" id="hidden_field_data_excenta" style="<?php echo $sStyleHidden_excenta; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_excenta_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_excenta_label" style=""><span id="id_label_excenta"><?php echo $this->nm_new_label['excenta']; ?></span><?php if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_cuentas_bancarias_mob']['php_cmp_required']['excenta']) || $_SESSION['sc_session'][$this->Ini->sc_page]['form_cuentas_bancarias_mob']['php_cmp_required']['excenta'] == "on") { ?> <span class="scFormRequiredOdd">*</span> <?php }?></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["excenta"]) &&  $this->nmgp_cmp_readonly["excenta"] == "on") { 

 if ("0" == $this->excenta) { $excenta_look = "NO";} 
 if ("1" == $this->excenta) { $excenta_look = "SI";} 
?>
<input type="hidden" name="excenta" value="<?php echo $this->form_encode_input($excenta) . "\">" . $excenta_look . ""; ?>
<?php } else { ?>

<?php

 if ("0" == $this->excenta) { $excenta_look = "NO";} 
 if ("1" == $this->excenta) { $excenta_look = "SI";} 
?>
<span id="id_read_on_excenta"  class="css_excenta_line" style="<?php echo $sStyleReadLab_excenta; ?>"><?php echo $this->form_format_readonly("excenta", $this->form_encode_input($excenta_look)); ?></span><span id="id_read_off_excenta" class="css_read_off_excenta css_excenta_line" style="<?php echo $sStyleReadInp_excenta; ?>"><div id="idAjaxRadio_excenta" style="display: inline-block"  class="css_excenta_line">
<TABLE cellspacing=0 cellpadding=0 border=0><TR>
  <TD class="scFormDataFontOdd css_excenta_line"> <div class="sc radio">
<?php $tempOptionId = "id-opt-excenta" . $sc_seq_vert . "-1"; ?>
    <input id="<?php echo $tempOptionId ?>"  class="sc-ui-radio-excenta sc-ui-radio-excenta" type=radio name="excenta" value="0"
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_cuentas_bancarias_mob']['Lookup_excenta'][] = '0'; ?>
<?php  if ("0" == $this->excenta)  { echo " checked" ;} ?><?php  if (empty($this->excenta)) { echo " checked" ;} ?>  onClick="" ><span></span>
<label for="<?php echo $tempOptionId ?>">NO</label> </div>
</TD>
  <TD class="scFormDataFontOdd css_excenta_line"> <div class="sc radio">
<?php $tempOptionId = "id-opt-excenta" . $sc_seq_vert . "-2"; ?>
    <input id="<?php echo $tempOptionId ?>"  class="sc-ui-radio-excenta sc-ui-radio-excenta" type=radio name="excenta" value="1"
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_cuentas_bancarias_mob']['Lookup_excenta'][] = '1'; ?>
<?php  if ("1" == $this->excenta)  { echo " checked" ;} ?>  onClick="" ><span></span>
<label for="<?php echo $tempOptionId ?>">SI</label> </div>
</TD>
</TR></TABLE>
</div>
</span><?php  }?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_excenta_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_excenta_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['porcentaje_imp']))
    {
        $this->nm_new_label['porcentaje_imp'] = "Gravamen (GMF)";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $porcentaje_imp = $this->porcentaje_imp;
   $sStyleHidden_porcentaje_imp = '';
   if (isset($this->nmgp_cmp_hidden['porcentaje_imp']) && $this->nmgp_cmp_hidden['porcentaje_imp'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['porcentaje_imp']);
       $sStyleHidden_porcentaje_imp = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_porcentaje_imp = 'display: none;';
   $sStyleReadInp_porcentaje_imp = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['porcentaje_imp']) && $this->nmgp_cmp_readonly['porcentaje_imp'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['porcentaje_imp']);
       $sStyleReadLab_porcentaje_imp = '';
       $sStyleReadInp_porcentaje_imp = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['porcentaje_imp']) && $this->nmgp_cmp_hidden['porcentaje_imp'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="porcentaje_imp" value="<?php echo $this->form_encode_input($porcentaje_imp) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_porcentaje_imp_line" id="hidden_field_data_porcentaje_imp" style="<?php echo $sStyleHidden_porcentaje_imp; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_porcentaje_imp_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_porcentaje_imp_label" style=""><span id="id_label_porcentaje_imp"><?php echo $this->nm_new_label['porcentaje_imp']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["porcentaje_imp"]) &&  $this->nmgp_cmp_readonly["porcentaje_imp"] == "on") { 

 ?>
<input type="hidden" name="porcentaje_imp" value="<?php echo $this->form_encode_input($porcentaje_imp) . "\">" . $porcentaje_imp . ""; ?>
<?php } else { ?>
<span id="id_read_on_porcentaje_imp" class="sc-ui-readonly-porcentaje_imp css_porcentaje_imp_line" style="<?php echo $sStyleReadLab_porcentaje_imp; ?>"><?php echo $this->form_format_readonly("porcentaje_imp", $this->form_encode_input($this->porcentaje_imp)); ?></span><span id="id_read_off_porcentaje_imp" class="css_read_off_porcentaje_imp<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_porcentaje_imp; ?>">
 <input class="sc-js-input scFormObjectOdd css_porcentaje_imp_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_porcentaje_imp" type=text name="porcentaje_imp" value="<?php echo $this->form_encode_input($porcentaje_imp) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=3"; } ?> alt="{datatype: 'decimal', maxLength: 11, precision: 0, decimalSep: '<?php echo str_replace("'", "\'", $this->field_config['porcentaje_imp']['symbol_dec']); ?>', thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['porcentaje_imp']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['porcentaje_imp']['symbol_fmt']; ?>, manualDecimals: false, allowNegative: false, onlyNegative: false, negativePos: <?php echo (4 == $this->field_config['porcentaje_imp']['format_neg'] ? "'suffix'" : "'prefix'") ?>, alignment: 'left', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
<span class="scFormPopupBubble" style="display: inline-block"><span class="scFormPopupTrigger"><?php echo nmButtonOutput($this->arr_buttons, "bfieldhelp", "return false;", "return false;", "", "", "", "", "", "", "", $this->Ini->path_botoes, "", "", "", "", "");?>
</span><table class="scFormPopup"><tbody><?php
if (isset($_SESSION['scriptcase']['reg_conf']['html_dir']) && $_SESSION['scriptcase']['reg_conf']['html_dir'] == " DIR='RTL'") {
?>
<tr><td class="scFormPopupTopRight scFormPopupCorner"></td><td class="scFormPopupTop"></td><td class="scFormPopupTopLeft scFormPopupCorner"></td></tr><tr><td class="scFormPopupRight"></td><td class="scFormPopupContent">ESCRIBA EL DIGITO ENTERO QUE REPRESENTA LA CANTIDAD DE PESOS COBRADAS POR CADA MIL PESOS. Ej: 4 para el 4 X MIL</td><td class="scFormPopupLeft"></td></tr><tr><td class="scFormPopupBottomRight scFormPopupCorner"></td><td class="scFormPopupBottom"><img src="<?php echo $this->Ini->path_icones . '/' . $this->Ini->Bubble_tail; ?>" /></td><td class="scFormPopupBottomLeft scFormPopupCorner"></td></tr><?php
} else {
?>
<tr><td class="scFormPopupTopLeft scFormPopupCorner"></td><td class="scFormPopupTop"></td><td class="scFormPopupTopRight scFormPopupCorner"></td></tr><tr><td class="scFormPopupLeft"></td><td class="scFormPopupContent">ESCRIBA EL DIGITO ENTERO QUE REPRESENTA LA CANTIDAD DE PESOS COBRADAS POR CADA MIL PESOS. Ej: 4 para el 4 X MIL</td><td class="scFormPopupRight"></td></tr><tr><td class="scFormPopupBottomLeft scFormPopupCorner"></td><td class="scFormPopupBottom"><img src="<?php echo $this->Ini->path_icones . '/' . $this->Ini->Bubble_tail; ?>" /></td><td class="scFormPopupBottomRight scFormPopupCorner"></td></tr><?php
}
?>
</tbody></table></span></td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_porcentaje_imp_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_porcentaje_imp_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['saldo']))
    {
        $this->nm_new_label['saldo'] = "Saldo actual";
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

    <TD class="scFormDataOdd css_saldo_line" id="hidden_field_data_saldo" style="<?php echo $sStyleHidden_saldo; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_saldo_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_saldo_label" style=""><span id="id_label_saldo"><?php echo $this->nm_new_label['saldo']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["saldo"]) &&  $this->nmgp_cmp_readonly["saldo"] == "on") { 

 ?>
<input type="hidden" name="saldo" value="<?php echo $this->form_encode_input($saldo) . "\">" . $saldo . ""; ?>
<?php } else { ?>
<span id="id_read_on_saldo" class="sc-ui-readonly-saldo css_saldo_line" style="<?php echo $sStyleReadLab_saldo; ?>"><?php echo $this->form_format_readonly("saldo", $this->form_encode_input($this->saldo)); ?></span><span id="id_read_off_saldo" class="css_read_off_saldo<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_saldo; ?>">
 <input class="sc-js-input scFormObjectOdd css_saldo_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_saldo" type=text name="saldo" value="<?php echo $this->form_encode_input($saldo) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=20"; } ?> alt="{datatype: 'decimal', maxLength: 20, precision: 2, decimalSep: '<?php echo str_replace("'", "\'", $this->field_config['saldo']['symbol_dec']); ?>', thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['saldo']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['saldo']['symbol_fmt']; ?>, manualDecimals: true, allowNegative: true, onlyNegative: false, negativePos: <?php echo (4 == $this->field_config['saldo']['format_neg'] ? "'suffix'" : "'prefix'") ?>, alignment: 'left', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
<span style="display: inline-block"><?php echo nmButtonOutput($this->arr_buttons, "bfieldhelp", "nm_mostra_mens('saldo')", "nm_mostra_mens('saldo')", "", "", "", "", "", "", "", $this->Ini->path_botoes, "", "", "", "", "");?>
</span></td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_saldo_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_saldo_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['cupo']))
    {
        $this->nm_new_label['cupo'] = "Cupo";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $cupo = $this->cupo;
   $sStyleHidden_cupo = '';
   if (isset($this->nmgp_cmp_hidden['cupo']) && $this->nmgp_cmp_hidden['cupo'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['cupo']);
       $sStyleHidden_cupo = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_cupo = 'display: none;';
   $sStyleReadInp_cupo = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['cupo']) && $this->nmgp_cmp_readonly['cupo'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['cupo']);
       $sStyleReadLab_cupo = '';
       $sStyleReadInp_cupo = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['cupo']) && $this->nmgp_cmp_hidden['cupo'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="cupo" value="<?php echo $this->form_encode_input($cupo) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_cupo_line" id="hidden_field_data_cupo" style="<?php echo $sStyleHidden_cupo; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_cupo_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_cupo_label" style=""><span id="id_label_cupo"><?php echo $this->nm_new_label['cupo']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["cupo"]) &&  $this->nmgp_cmp_readonly["cupo"] == "on") { 

 ?>
<input type="hidden" name="cupo" value="<?php echo $this->form_encode_input($cupo) . "\">" . $cupo . ""; ?>
<?php } else { ?>
<span id="id_read_on_cupo" class="sc-ui-readonly-cupo css_cupo_line" style="<?php echo $sStyleReadLab_cupo; ?>"><?php echo $this->form_format_readonly("cupo", $this->form_encode_input($this->cupo)); ?></span><span id="id_read_off_cupo" class="css_read_off_cupo<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_cupo; ?>">
 <input class="sc-js-input scFormObjectOdd css_cupo_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_cupo" type=text name="cupo" value="<?php echo $this->form_encode_input($cupo) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=11"; } ?> alt="{datatype: 'decimal', maxLength: 11, precision: 0, decimalSep: '<?php echo str_replace("'", "\'", $this->field_config['cupo']['symbol_dec']); ?>', thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['cupo']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['cupo']['symbol_fmt']; ?>, manualDecimals: false, allowNegative: false, onlyNegative: false, negativePos: <?php echo (4 == $this->field_config['cupo']['format_neg'] ? "'suffix'" : "'prefix'") ?>, alignment: 'left', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_cupo_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_cupo_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['sobregiro']))
    {
        $this->nm_new_label['sobregiro'] = "Sobregiro";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $sobregiro = $this->sobregiro;
   $sStyleHidden_sobregiro = '';
   if (isset($this->nmgp_cmp_hidden['sobregiro']) && $this->nmgp_cmp_hidden['sobregiro'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['sobregiro']);
       $sStyleHidden_sobregiro = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_sobregiro = 'display: none;';
   $sStyleReadInp_sobregiro = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['sobregiro']) && $this->nmgp_cmp_readonly['sobregiro'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['sobregiro']);
       $sStyleReadLab_sobregiro = '';
       $sStyleReadInp_sobregiro = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['sobregiro']) && $this->nmgp_cmp_hidden['sobregiro'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="sobregiro" value="<?php echo $this->form_encode_input($sobregiro) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_sobregiro_line" id="hidden_field_data_sobregiro" style="<?php echo $sStyleHidden_sobregiro; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_sobregiro_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_sobregiro_label" style=""><span id="id_label_sobregiro"><?php echo $this->nm_new_label['sobregiro']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["sobregiro"]) &&  $this->nmgp_cmp_readonly["sobregiro"] == "on") { 

 ?>
<input type="hidden" name="sobregiro" value="<?php echo $this->form_encode_input($sobregiro) . "\">" . $sobregiro . ""; ?>
<?php } else { ?>
<span id="id_read_on_sobregiro" class="sc-ui-readonly-sobregiro css_sobregiro_line" style="<?php echo $sStyleReadLab_sobregiro; ?>"><?php echo $this->form_format_readonly("sobregiro", $this->form_encode_input($this->sobregiro)); ?></span><span id="id_read_off_sobregiro" class="css_read_off_sobregiro<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_sobregiro; ?>">
 <input class="sc-js-input scFormObjectOdd css_sobregiro_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_sobregiro" type=text name="sobregiro" value="<?php echo $this->form_encode_input($sobregiro) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=20"; } ?> alt="{datatype: 'decimal', maxLength: 20, precision: 2, decimalSep: '<?php echo str_replace("'", "\'", $this->field_config['sobregiro']['symbol_dec']); ?>', thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['sobregiro']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['sobregiro']['symbol_fmt']; ?>, manualDecimals: true, allowNegative: false, onlyNegative: false, negativePos: <?php echo (4 == $this->field_config['sobregiro']['format_neg'] ? "'suffix'" : "'prefix'") ?>, enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_sobregiro_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_sobregiro_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 






<?php $sStyleHidden_sobregiro_dumb = ('' == $sStyleHidden_sobregiro) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_sobregiro_dumb" style="<?php echo $sStyleHidden_sobregiro_dumb; ?>"></TD>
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
    if (!isset($this->nm_new_label['responsable']))
    {
        $this->nm_new_label['responsable'] = "Responsable";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $responsable = $this->responsable;
   $sStyleHidden_responsable = '';
   if (isset($this->nmgp_cmp_hidden['responsable']) && $this->nmgp_cmp_hidden['responsable'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['responsable']);
       $sStyleHidden_responsable = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_responsable = 'display: none;';
   $sStyleReadInp_responsable = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['responsable']) && $this->nmgp_cmp_readonly['responsable'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['responsable']);
       $sStyleReadLab_responsable = '';
       $sStyleReadInp_responsable = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['responsable']) && $this->nmgp_cmp_hidden['responsable'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="responsable" value="<?php echo $this->form_encode_input($responsable) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_responsable_line" id="hidden_field_data_responsable" style="<?php echo $sStyleHidden_responsable; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_responsable_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_responsable_label" style=""><span id="id_label_responsable"><?php echo $this->nm_new_label['responsable']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["responsable"]) &&  $this->nmgp_cmp_readonly["responsable"] == "on") { 

 ?>
<input type="hidden" name="responsable" value="<?php echo $this->form_encode_input($responsable) . "\">" . $responsable . ""; ?>
<?php } else { ?>

<?php
$aRecData['responsable'] = $this->responsable;
$aLookup = array();
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_cuentas_bancarias_mob']['Lookup_responsable']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_cuentas_bancarias_mob']['Lookup_responsable'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_cuentas_bancarias_mob']['Lookup_responsable']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_cuentas_bancarias_mob']['Lookup_responsable'] = array(); 
    }

   $old_value_porcentaje_imp = $this->porcentaje_imp;
   $old_value_saldo = $this->saldo;
   $old_value_cupo = $this->cupo;
   $old_value_sobregiro = $this->sobregiro;
   $old_value_responsable = $this->responsable;
   $old_value_conse_actual = $this->conse_actual;
   $old_value_cta_contable_niff = $this->cta_contable_niff;
   $old_value_contable_sobregiro = $this->contable_sobregiro;
   $old_value_id_cuenta = $this->id_cuenta;
   $this->nm_tira_formatacao();

   $this->nm_clear_val("responsable");

   $unformatted_value_porcentaje_imp = $this->porcentaje_imp;
   $unformatted_value_saldo = $this->saldo;
   $unformatted_value_cupo = $this->cupo;
   $unformatted_value_sobregiro = $this->sobregiro;
   $unformatted_value_responsable = $this->responsable;
   $unformatted_value_conse_actual = $this->conse_actual;
   $unformatted_value_cta_contable_niff = $this->cta_contable_niff;
   $unformatted_value_contable_sobregiro = $this->contable_sobregiro;
   $unformatted_value_id_cuenta = $this->id_cuenta;

   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_sybase))
   {
       $nm_comando = "SELECT id_t, primer_nombre + ' ' + segundo_nombre + ' ' + primer_apellido + ' ' + segundo_apellido FROM empleados WHERE id_t = " . substr($this->Db->qstr($this->responsable), 1, -1) . " ORDER BY primer_nombre, segundo_nombre, primer_apellido, segundo_apellido";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mysql))
   {
       $nm_comando = "SELECT id_t, concat(primer_nombre,' ', segundo_nombre,' ', primer_apellido, ' ',segundo_apellido) FROM empleados WHERE id_t = " . substr($this->Db->qstr($this->responsable), 1, -1) . " ORDER BY primer_nombre, segundo_nombre, primer_apellido, segundo_apellido";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))
   {
       $nm_comando = "SELECT id_t, primer_nombre&' '&segundo_nombre&' '&primer_apellido&' '&segundo_apellido FROM empleados WHERE id_t = " . substr($this->Db->qstr($this->responsable), 1, -1) . " ORDER BY primer_nombre, segundo_nombre, primer_apellido, segundo_apellido";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_postgres))
   {
       $nm_comando = "SELECT id_t, primer_nombre||' '||segundo_nombre||' '||primer_apellido||' '||segundo_apellido FROM empleados WHERE id_t = " . substr($this->Db->qstr($this->responsable), 1, -1) . " ORDER BY primer_nombre, segundo_nombre, primer_apellido, segundo_apellido";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
   {
       $nm_comando = "SELECT id_t, primer_nombre + ' ' + segundo_nombre + ' ' + primer_apellido + ' ' + segundo_apellido FROM empleados WHERE id_t = " . substr($this->Db->qstr($this->responsable), 1, -1) . " ORDER BY primer_nombre, segundo_nombre, primer_apellido, segundo_apellido";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_db2))
   {
       $nm_comando = "SELECT id_t, primer_nombre||' '||segundo_nombre||' '||primer_apellido||' '||segundo_apellido FROM empleados WHERE id_t = " . substr($this->Db->qstr($this->responsable), 1, -1) . " ORDER BY primer_nombre, segundo_nombre, primer_apellido, segundo_apellido";
   }
   else
   {
       $nm_comando = "SELECT id_t, primer_nombre||' '||segundo_nombre||' '||primer_apellido||' '||segundo_apellido FROM empleados WHERE id_t = " . substr($this->Db->qstr($this->responsable), 1, -1) . " ORDER BY primer_nombre, segundo_nombre, primer_apellido, segundo_apellido";
   }

   $this->porcentaje_imp = $old_value_porcentaje_imp;
   $this->saldo = $old_value_saldo;
   $this->cupo = $old_value_cupo;
   $this->sobregiro = $old_value_sobregiro;
   $this->responsable = $old_value_responsable;
   $this->conse_actual = $old_value_conse_actual;
   $this->cta_contable_niff = $old_value_cta_contable_niff;
   $this->contable_sobregiro = $old_value_contable_sobregiro;
   $this->id_cuenta = $old_value_id_cuenta;

   if ('' != $this->responsable && '' != $this->responsable && '' != $this->responsable && '' != $this->responsable && '' != $this->responsable && '' != $this->responsable && '' != $this->responsable)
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
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_cuentas_bancarias_mob']['Lookup_responsable'][] = $rs->fields[0];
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
$sAutocompValue = (isset($aLookup[0][$unformatted_value_responsable])) ? $aLookup[0][$unformatted_value_responsable] : $this->responsable;
$responsable_look = (isset($aLookup[0][$unformatted_value_responsable])) ? $aLookup[0][$unformatted_value_responsable] : $this->responsable;
?>
<span id="id_read_on_responsable" class="sc-ui-readonly-responsable css_responsable_line" style="<?php echo $sStyleReadLab_responsable; ?>"><?php echo $this->form_format_readonly("responsable", str_replace("<", "&lt;", $responsable_look)); ?></span><span id="id_read_off_responsable" class="css_read_off_responsable<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_responsable; ?>">
 <input class="sc-js-input scFormObjectOdd css_responsable_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="display: none;" id="id_sc_field_responsable" type=text name="responsable" value="<?php echo $this->form_encode_input($responsable) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=50"; } ?> style="display: none" alt="{datatype: 'integer', maxLength: 50, thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['responsable']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['responsable']['symbol_fmt']; ?>, allowNegative: false, onlyNegative: false, negativePos: <?php echo (4 == $this->field_config['responsable']['format_neg'] ? "'suffix'" : "'prefix'") ?>, enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" >
<?php
$aRecData['responsable'] = $this->responsable;
$aLookup = array();
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_cuentas_bancarias_mob']['Lookup_responsable']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_cuentas_bancarias_mob']['Lookup_responsable'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_cuentas_bancarias_mob']['Lookup_responsable']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_cuentas_bancarias_mob']['Lookup_responsable'] = array(); 
    }

   $old_value_porcentaje_imp = $this->porcentaje_imp;
   $old_value_saldo = $this->saldo;
   $old_value_cupo = $this->cupo;
   $old_value_sobregiro = $this->sobregiro;
   $old_value_responsable = $this->responsable;
   $old_value_conse_actual = $this->conse_actual;
   $old_value_cta_contable_niff = $this->cta_contable_niff;
   $old_value_contable_sobregiro = $this->contable_sobregiro;
   $old_value_id_cuenta = $this->id_cuenta;
   $this->nm_tira_formatacao();

   $this->nm_clear_val("responsable");

   $unformatted_value_porcentaje_imp = $this->porcentaje_imp;
   $unformatted_value_saldo = $this->saldo;
   $unformatted_value_cupo = $this->cupo;
   $unformatted_value_sobregiro = $this->sobregiro;
   $unformatted_value_responsable = $this->responsable;
   $unformatted_value_conse_actual = $this->conse_actual;
   $unformatted_value_cta_contable_niff = $this->cta_contable_niff;
   $unformatted_value_contable_sobregiro = $this->contable_sobregiro;
   $unformatted_value_id_cuenta = $this->id_cuenta;

   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_sybase))
   {
       $nm_comando = "SELECT id_t, primer_nombre + ' ' + segundo_nombre + ' ' + primer_apellido + ' ' + segundo_apellido FROM empleados WHERE id_t = " . substr($this->Db->qstr($this->responsable), 1, -1) . " ORDER BY primer_nombre, segundo_nombre, primer_apellido, segundo_apellido";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mysql))
   {
       $nm_comando = "SELECT id_t, concat(primer_nombre,' ', segundo_nombre,' ', primer_apellido, ' ',segundo_apellido) FROM empleados WHERE id_t = " . substr($this->Db->qstr($this->responsable), 1, -1) . " ORDER BY primer_nombre, segundo_nombre, primer_apellido, segundo_apellido";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))
   {
       $nm_comando = "SELECT id_t, primer_nombre&' '&segundo_nombre&' '&primer_apellido&' '&segundo_apellido FROM empleados WHERE id_t = " . substr($this->Db->qstr($this->responsable), 1, -1) . " ORDER BY primer_nombre, segundo_nombre, primer_apellido, segundo_apellido";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_postgres))
   {
       $nm_comando = "SELECT id_t, primer_nombre||' '||segundo_nombre||' '||primer_apellido||' '||segundo_apellido FROM empleados WHERE id_t = " . substr($this->Db->qstr($this->responsable), 1, -1) . " ORDER BY primer_nombre, segundo_nombre, primer_apellido, segundo_apellido";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
   {
       $nm_comando = "SELECT id_t, primer_nombre + ' ' + segundo_nombre + ' ' + primer_apellido + ' ' + segundo_apellido FROM empleados WHERE id_t = " . substr($this->Db->qstr($this->responsable), 1, -1) . " ORDER BY primer_nombre, segundo_nombre, primer_apellido, segundo_apellido";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_db2))
   {
       $nm_comando = "SELECT id_t, primer_nombre||' '||segundo_nombre||' '||primer_apellido||' '||segundo_apellido FROM empleados WHERE id_t = " . substr($this->Db->qstr($this->responsable), 1, -1) . " ORDER BY primer_nombre, segundo_nombre, primer_apellido, segundo_apellido";
   }
   else
   {
       $nm_comando = "SELECT id_t, primer_nombre||' '||segundo_nombre||' '||primer_apellido||' '||segundo_apellido FROM empleados WHERE id_t = " . substr($this->Db->qstr($this->responsable), 1, -1) . " ORDER BY primer_nombre, segundo_nombre, primer_apellido, segundo_apellido";
   }

   $this->porcentaje_imp = $old_value_porcentaje_imp;
   $this->saldo = $old_value_saldo;
   $this->cupo = $old_value_cupo;
   $this->sobregiro = $old_value_sobregiro;
   $this->responsable = $old_value_responsable;
   $this->conse_actual = $old_value_conse_actual;
   $this->cta_contable_niff = $old_value_cta_contable_niff;
   $this->contable_sobregiro = $old_value_contable_sobregiro;
   $this->id_cuenta = $old_value_id_cuenta;

   if ('' != $this->responsable && '' != $this->responsable && '' != $this->responsable && '' != $this->responsable && '' != $this->responsable && '' != $this->responsable && '' != $this->responsable)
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
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_cuentas_bancarias_mob']['Lookup_responsable'][] = $rs->fields[0];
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
$sAutocompValue = (isset($aLookup[0][$unformatted_value_responsable])) ? $aLookup[0][$unformatted_value_responsable] : '';
$responsable_look = (isset($aLookup[0][$unformatted_value_responsable])) ? $aLookup[0][$unformatted_value_responsable] : '';
?>
<input type="text" id="id_ac_responsable" name="responsable_autocomp" class="scFormObjectOdd sc-ui-autocomp-responsable css_responsable_obj<?php echo $this->classes_100perc_fields['input'] ?>" size="60" value="<?php echo $sAutocompValue; ?>" alt="{datatype: 'integer', maxLength: 50, thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['responsable']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['responsable']['symbol_fmt']; ?>, allowNegative: false, onlyNegative: false, negativePos: <?php echo (4 == $this->field_config['responsable']['format_neg'] ? "'suffix'" : "'prefix'") ?>, enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}"  /></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_responsable_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_responsable_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 






<?php $sStyleHidden_responsable_dumb = ('' == $sStyleHidden_responsable) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_responsable_dumb" style="<?php echo $sStyleHidden_responsable_dumb; ?>"></TD>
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
       <TD align="" valign="" class="scFormBlockFont"><?php if ('' != $this->Ini->Block_img_exp && '' != $this->Ini->Block_img_col && !$this->Ini->Export_img_zip) { echo "<table style=\"border-collapse: collapse; height: 100%; width: 100%\"><tr><td style=\"vertical-align: middle; border-width: 0px; padding: 0px 2px 0px 0px\"><img id=\"SC_blk_pdf3\" src=\"" . $this->Ini->path_icones . "/" . $this->Ini->Block_img_col . "\" style=\"border: 0px; float: left\" class=\"sc-ui-block-control\"></td><td style=\"border-width: 0px; padding: 0px; width: 100%;\" class=\"scFormBlockAlign\">"; } ?>Datos adicionales<?php if ('' != $this->Ini->Block_img_exp && '' != $this->Ini->Block_img_col && !$this->Ini->Export_img_zip) { echo "</td></tr></table>"; } ?></TD>
       
      </TR>
     </TABLE>
    </TD>




   </tr>
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['cheque_ini']))
    {
        $this->nm_new_label['cheque_ini'] = "Consecutivo inicio cheque";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $cheque_ini = $this->cheque_ini;
   $sStyleHidden_cheque_ini = '';
   if (isset($this->nmgp_cmp_hidden['cheque_ini']) && $this->nmgp_cmp_hidden['cheque_ini'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['cheque_ini']);
       $sStyleHidden_cheque_ini = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_cheque_ini = 'display: none;';
   $sStyleReadInp_cheque_ini = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['cheque_ini']) && $this->nmgp_cmp_readonly['cheque_ini'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['cheque_ini']);
       $sStyleReadLab_cheque_ini = '';
       $sStyleReadInp_cheque_ini = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['cheque_ini']) && $this->nmgp_cmp_hidden['cheque_ini'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="cheque_ini" value="<?php echo $this->form_encode_input($cheque_ini) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_cheque_ini_line" id="hidden_field_data_cheque_ini" style="<?php echo $sStyleHidden_cheque_ini; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_cheque_ini_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_cheque_ini_label" style=""><span id="id_label_cheque_ini"><?php echo $this->nm_new_label['cheque_ini']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["cheque_ini"]) &&  $this->nmgp_cmp_readonly["cheque_ini"] == "on") { 

 ?>
<input type="hidden" name="cheque_ini" value="<?php echo $this->form_encode_input($cheque_ini) . "\">" . $cheque_ini . ""; ?>
<?php } else { ?>
<span id="id_read_on_cheque_ini" class="sc-ui-readonly-cheque_ini css_cheque_ini_line" style="<?php echo $sStyleReadLab_cheque_ini; ?>"><?php echo $this->form_format_readonly("cheque_ini", $this->form_encode_input($this->cheque_ini)); ?></span><span id="id_read_off_cheque_ini" class="css_read_off_cheque_ini<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_cheque_ini; ?>">
 <input class="sc-js-input scFormObjectOdd css_cheque_ini_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_cheque_ini" type=text name="cheque_ini" value="<?php echo $this->form_encode_input($cheque_ini) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=20"; } ?> maxlength=20 alt="{datatype: 'text', maxLength: 20, allowedChars: '<?php echo $this->allowedCharsCharset("") ?>', lettersCase: '', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_cheque_ini_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_cheque_ini_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['cheque_fin']))
    {
        $this->nm_new_label['cheque_fin'] = "Consecutivo final cheque";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $cheque_fin = $this->cheque_fin;
   $sStyleHidden_cheque_fin = '';
   if (isset($this->nmgp_cmp_hidden['cheque_fin']) && $this->nmgp_cmp_hidden['cheque_fin'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['cheque_fin']);
       $sStyleHidden_cheque_fin = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_cheque_fin = 'display: none;';
   $sStyleReadInp_cheque_fin = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['cheque_fin']) && $this->nmgp_cmp_readonly['cheque_fin'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['cheque_fin']);
       $sStyleReadLab_cheque_fin = '';
       $sStyleReadInp_cheque_fin = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['cheque_fin']) && $this->nmgp_cmp_hidden['cheque_fin'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="cheque_fin" value="<?php echo $this->form_encode_input($cheque_fin) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_cheque_fin_line" id="hidden_field_data_cheque_fin" style="<?php echo $sStyleHidden_cheque_fin; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_cheque_fin_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_cheque_fin_label" style=""><span id="id_label_cheque_fin"><?php echo $this->nm_new_label['cheque_fin']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["cheque_fin"]) &&  $this->nmgp_cmp_readonly["cheque_fin"] == "on") { 

 ?>
<input type="hidden" name="cheque_fin" value="<?php echo $this->form_encode_input($cheque_fin) . "\">" . $cheque_fin . ""; ?>
<?php } else { ?>
<span id="id_read_on_cheque_fin" class="sc-ui-readonly-cheque_fin css_cheque_fin_line" style="<?php echo $sStyleReadLab_cheque_fin; ?>"><?php echo $this->form_format_readonly("cheque_fin", $this->form_encode_input($this->cheque_fin)); ?></span><span id="id_read_off_cheque_fin" class="css_read_off_cheque_fin<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_cheque_fin; ?>">
 <input class="sc-js-input scFormObjectOdd css_cheque_fin_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_cheque_fin" type=text name="cheque_fin" value="<?php echo $this->form_encode_input($cheque_fin) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=20"; } ?> maxlength=20 alt="{datatype: 'text', maxLength: 20, allowedChars: '<?php echo $this->allowedCharsCharset("") ?>', lettersCase: '', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_cheque_fin_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_cheque_fin_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['conse_actual']))
    {
        $this->nm_new_label['conse_actual'] = "Consecutivo actual cheque";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $conse_actual = $this->conse_actual;
   $sStyleHidden_conse_actual = '';
   if (isset($this->nmgp_cmp_hidden['conse_actual']) && $this->nmgp_cmp_hidden['conse_actual'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['conse_actual']);
       $sStyleHidden_conse_actual = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_conse_actual = 'display: none;';
   $sStyleReadInp_conse_actual = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['conse_actual']) && $this->nmgp_cmp_readonly['conse_actual'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['conse_actual']);
       $sStyleReadLab_conse_actual = '';
       $sStyleReadInp_conse_actual = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['conse_actual']) && $this->nmgp_cmp_hidden['conse_actual'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="conse_actual" value="<?php echo $this->form_encode_input($conse_actual) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_conse_actual_line" id="hidden_field_data_conse_actual" style="<?php echo $sStyleHidden_conse_actual; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_conse_actual_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_conse_actual_label" style=""><span id="id_label_conse_actual"><?php echo $this->nm_new_label['conse_actual']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["conse_actual"]) &&  $this->nmgp_cmp_readonly["conse_actual"] == "on") { 

 ?>
<input type="hidden" name="conse_actual" value="<?php echo $this->form_encode_input($conse_actual) . "\">" . $conse_actual . ""; ?>
<?php } else { ?>
<span id="id_read_on_conse_actual" class="sc-ui-readonly-conse_actual css_conse_actual_line" style="<?php echo $sStyleReadLab_conse_actual; ?>"><?php echo $this->form_format_readonly("conse_actual", $this->form_encode_input($this->conse_actual)); ?></span><span id="id_read_off_conse_actual" class="css_read_off_conse_actual<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_conse_actual; ?>">
 <input class="sc-js-input scFormObjectOdd css_conse_actual_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_conse_actual" type=text name="conse_actual" value="<?php echo $this->form_encode_input($conse_actual) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=11"; } ?> alt="{datatype: 'integer', maxLength: 11, thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['conse_actual']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['conse_actual']['symbol_fmt']; ?>, allowNegative: false, onlyNegative: false, negativePos: <?php echo (4 == $this->field_config['conse_actual']['format_neg'] ? "'suffix'" : "'prefix'") ?>, alignment: 'left', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_conse_actual_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_conse_actual_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 






<?php $sStyleHidden_conse_actual_dumb = ('' == $sStyleHidden_conse_actual) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_conse_actual_dumb" style="<?php echo $sStyleHidden_conse_actual_dumb; ?>"></TD>
   </tr>
<?php $sc_hidden_no = 1; ?>
</TABLE></div><!-- bloco_f -->
   </td>
   </tr></table>
   <a name="bloco_4"></a>
   <table width="100%" height="100%" cellpadding="0" cellspacing=0><tr valign="top"><td width="100%" height="">
<div id="div_hidden_bloco_4"><!-- bloco_c -->
<TABLE align="center" id="hidden_bloco_4" class="scFormTable<?php echo $this->classes_100perc_fields['table'] ?>" width="100%" style="height: 100%;"><?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['cuanta_contable']))
    {
        $this->nm_new_label['cuanta_contable'] = "Cta. Contable Basica";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $cuanta_contable = $this->cuanta_contable;
   $sStyleHidden_cuanta_contable = '';
   if (isset($this->nmgp_cmp_hidden['cuanta_contable']) && $this->nmgp_cmp_hidden['cuanta_contable'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['cuanta_contable']);
       $sStyleHidden_cuanta_contable = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_cuanta_contable = 'display: none;';
   $sStyleReadInp_cuanta_contable = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['cuanta_contable']) && $this->nmgp_cmp_readonly['cuanta_contable'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['cuanta_contable']);
       $sStyleReadLab_cuanta_contable = '';
       $sStyleReadInp_cuanta_contable = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['cuanta_contable']) && $this->nmgp_cmp_hidden['cuanta_contable'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="cuanta_contable" value="<?php echo $this->form_encode_input($cuanta_contable) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_cuanta_contable_line" id="hidden_field_data_cuanta_contable" style="<?php echo $sStyleHidden_cuanta_contable; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_cuanta_contable_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_cuanta_contable_label" style=""><span id="id_label_cuanta_contable"><?php echo $this->nm_new_label['cuanta_contable']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["cuanta_contable"]) &&  $this->nmgp_cmp_readonly["cuanta_contable"] == "on") { 

 ?>
<input type="hidden" name="cuanta_contable" value="<?php echo $this->form_encode_input($cuanta_contable) . "\">" . $cuanta_contable . ""; ?>
<?php } else { ?>

<?php
$aRecData['cuanta_contable'] = $this->cuanta_contable;
$aLookup = array();
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_cuentas_bancarias_mob']['Lookup_cuanta_contable']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_cuentas_bancarias_mob']['Lookup_cuanta_contable'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_cuentas_bancarias_mob']['Lookup_cuanta_contable']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_cuentas_bancarias_mob']['Lookup_cuanta_contable'] = array(); 
    }

   $old_value_porcentaje_imp = $this->porcentaje_imp;
   $old_value_saldo = $this->saldo;
   $old_value_cupo = $this->cupo;
   $old_value_sobregiro = $this->sobregiro;
   $old_value_responsable = $this->responsable;
   $old_value_conse_actual = $this->conse_actual;
   $old_value_cta_contable_niff = $this->cta_contable_niff;
   $old_value_contable_sobregiro = $this->contable_sobregiro;
   $old_value_id_cuenta = $this->id_cuenta;
   $this->nm_tira_formatacao();


   $unformatted_value_porcentaje_imp = $this->porcentaje_imp;
   $unformatted_value_saldo = $this->saldo;
   $unformatted_value_cupo = $this->cupo;
   $unformatted_value_sobregiro = $this->sobregiro;
   $unformatted_value_responsable = $this->responsable;
   $unformatted_value_conse_actual = $this->conse_actual;
   $unformatted_value_cta_contable_niff = $this->cta_contable_niff;
   $unformatted_value_contable_sobregiro = $this->contable_sobregiro;
   $unformatted_value_id_cuenta = $this->id_cuenta;

   $nm_comando = "SELECT cuenta, concat(cuenta,' ',descripcion) FROM puc WHERE (length(cuenta) = 9 and cuenta_cmp = '' and tipo=" . $_SESSION['tip_puc'] . ") AND cuenta = " . substr($this->Db->qstr($this->cuanta_contable), 1, -1) . " ORDER BY cuenta";

   $this->porcentaje_imp = $old_value_porcentaje_imp;
   $this->saldo = $old_value_saldo;
   $this->cupo = $old_value_cupo;
   $this->sobregiro = $old_value_sobregiro;
   $this->responsable = $old_value_responsable;
   $this->conse_actual = $old_value_conse_actual;
   $this->cta_contable_niff = $old_value_cta_contable_niff;
   $this->contable_sobregiro = $old_value_contable_sobregiro;
   $this->id_cuenta = $old_value_id_cuenta;

   if ('' != $this->cuanta_contable)
   {
   $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_comando;
   $_SESSION['scriptcase']['sc_sql_ult_conexao'] = '';
   if ($nm_comando != "" && $rs = $this->Db->SelectLimit($nm_comando, 10, 0))
   {
       while (!$rs->EOF) 
       { 
              $aLookup[] = array($rs->fields[0] => $rs->fields[1]);
              $nmgp_def_dados .= $rs->fields[1] . "?#?" ; 
              $nmgp_def_dados .= $rs->fields[0] . "?#?N?@?" ; 
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_cuentas_bancarias_mob']['Lookup_cuanta_contable'][] = $rs->fields[0];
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
$sAutocompValue = (isset($aLookup[0][$this->cuanta_contable])) ? $aLookup[0][$this->cuanta_contable] : $this->cuanta_contable;
$cuanta_contable_look = (isset($aLookup[0][$this->cuanta_contable])) ? $aLookup[0][$this->cuanta_contable] : $this->cuanta_contable;
?>
<span id="id_read_on_cuanta_contable" class="sc-ui-readonly-cuanta_contable css_cuanta_contable_line" style="<?php echo $sStyleReadLab_cuanta_contable; ?>"><?php echo $this->form_format_readonly("cuanta_contable", str_replace("<", "&lt;", $cuanta_contable_look)); ?></span><span id="id_read_off_cuanta_contable" class="css_read_off_cuanta_contable<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_cuanta_contable; ?>">
 <input class="sc-js-input scFormObjectOdd css_cuanta_contable_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="display: none;" id="id_sc_field_cuanta_contable" type=text name="cuanta_contable" value="<?php echo $this->form_encode_input($cuanta_contable) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=11"; } ?> maxlength=9 style="display: none" alt="{datatype: 'text', maxLength: 9, allowedChars: '<?php echo $this->allowedCharsCharset("0123456789") ?>', lettersCase: '', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" >
<?php
$aRecData['cuanta_contable'] = $this->cuanta_contable;
$aLookup = array();
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_cuentas_bancarias_mob']['Lookup_cuanta_contable']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_cuentas_bancarias_mob']['Lookup_cuanta_contable'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_cuentas_bancarias_mob']['Lookup_cuanta_contable']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_cuentas_bancarias_mob']['Lookup_cuanta_contable'] = array(); 
    }

   $old_value_porcentaje_imp = $this->porcentaje_imp;
   $old_value_saldo = $this->saldo;
   $old_value_cupo = $this->cupo;
   $old_value_sobregiro = $this->sobregiro;
   $old_value_responsable = $this->responsable;
   $old_value_conse_actual = $this->conse_actual;
   $old_value_cta_contable_niff = $this->cta_contable_niff;
   $old_value_contable_sobregiro = $this->contable_sobregiro;
   $old_value_id_cuenta = $this->id_cuenta;
   $this->nm_tira_formatacao();


   $unformatted_value_porcentaje_imp = $this->porcentaje_imp;
   $unformatted_value_saldo = $this->saldo;
   $unformatted_value_cupo = $this->cupo;
   $unformatted_value_sobregiro = $this->sobregiro;
   $unformatted_value_responsable = $this->responsable;
   $unformatted_value_conse_actual = $this->conse_actual;
   $unformatted_value_cta_contable_niff = $this->cta_contable_niff;
   $unformatted_value_contable_sobregiro = $this->contable_sobregiro;
   $unformatted_value_id_cuenta = $this->id_cuenta;

   $nm_comando = "SELECT cuenta, concat(cuenta,' ',descripcion) FROM puc WHERE (length(cuenta) = 9 and cuenta_cmp = '' and tipo=" . $_SESSION['tip_puc'] . ") AND cuenta = " . substr($this->Db->qstr($this->cuanta_contable), 1, -1) . " ORDER BY cuenta";

   $this->porcentaje_imp = $old_value_porcentaje_imp;
   $this->saldo = $old_value_saldo;
   $this->cupo = $old_value_cupo;
   $this->sobregiro = $old_value_sobregiro;
   $this->responsable = $old_value_responsable;
   $this->conse_actual = $old_value_conse_actual;
   $this->cta_contable_niff = $old_value_cta_contable_niff;
   $this->contable_sobregiro = $old_value_contable_sobregiro;
   $this->id_cuenta = $old_value_id_cuenta;

   if ('' != $this->cuanta_contable)
   {
   $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_comando;
   $_SESSION['scriptcase']['sc_sql_ult_conexao'] = '';
   if ($nm_comando != "" && $rs = $this->Db->SelectLimit($nm_comando, 10, 0))
   {
       while (!$rs->EOF) 
       { 
              $aLookup[] = array($rs->fields[0] => $rs->fields[1]);
              $nmgp_def_dados .= $rs->fields[1] . "?#?" ; 
              $nmgp_def_dados .= $rs->fields[0] . "?#?N?@?" ; 
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_cuentas_bancarias_mob']['Lookup_cuanta_contable'][] = $rs->fields[0];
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
$sAutocompValue = (isset($aLookup[0][$this->cuanta_contable])) ? $aLookup[0][$this->cuanta_contable] : '';
$cuanta_contable_look = (isset($aLookup[0][$this->cuanta_contable])) ? $aLookup[0][$this->cuanta_contable] : '';
?>
<input type="text" id="id_ac_cuanta_contable" name="cuanta_contable_autocomp" class="scFormObjectOdd sc-ui-autocomp-cuanta_contable css_cuanta_contable_obj<?php echo $this->classes_100perc_fields['input'] ?>" size="30" value="<?php echo $sAutocompValue; ?>" alt="{datatype: 'text', maxLength: 9, allowedChars: '<?php echo $this->allowedCharsCharset("0123456789") ?>', lettersCase: '', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}"  /></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_cuanta_contable_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_cuanta_contable_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['new']))
    {
        $this->nm_new_label['new'] = "";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $new = $this->new;
   $sStyleHidden_new = '';
   if (isset($this->nmgp_cmp_hidden['new']) && $this->nmgp_cmp_hidden['new'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['new']);
       $sStyleHidden_new = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_new = 'display: none;';
   $sStyleReadInp_new = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['new']) && $this->nmgp_cmp_readonly['new'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['new']);
       $sStyleReadLab_new = '';
       $sStyleReadInp_new = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['new']) && $this->nmgp_cmp_hidden['new'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="new" value="<?php echo $this->form_encode_input($new) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_new_line" id="hidden_field_data_new" style="<?php echo $sStyleHidden_new; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_new_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_new_label" style=""><span id="id_label_new"><?php echo $this->nm_new_label['new']; ?></span></span><br><?php
          if (!is_file($this->Ini->root  . $this->Ini->path_imag_cab . "/scriptcase__NM__ico__NM__form_red_add_16.png"))
          { 
              $new = "&nbsp;" ;  
          } 
          else 
          { 
              if ($this->Ini->Export_img_zip) {
                  $this->Ini->Img_export_zip[] = $this->Ini->root . $this->Ini->path_imag_cab . "/scriptcase__NM__ico__NM__form_red_add_16.png";
                  $new = "<img border=\"0\" src=\"scriptcase__NM__ico__NM__form_red_add_16.png\"/>" ; 
              }
              else {
                  $new = "<img border=\"0\" src=\"" . $this->Ini->path_imag_cab . "/scriptcase__NM__ico__NM__form_red_add_16.png\"/>" ; 
              }
          } 
?>
<span id="id_imghtml_new"><a href="javascript:nm_gp_submit('<?php echo $this->Ini->link_control_puc_edit . "', '$this->nm_location', 'NM_btn_insert*scinS*scoutNM_btn_update*scinS*scoutNM_btn_delete*scinS*scoutNM_btn_navega*scinN*scoutNMSC_modal*scinok*scoutsc_redir_insert*scinok*scout', '', 'modal', '550', '800', 'control_puc')\"><font color=\"" . $this->Ini->cor_link_dados . "\">" . $new ; ?></font></a></span>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["new"]) &&  $this->nmgp_cmp_readonly["new"] == "on") { 

 ?>
<input type="hidden" name="new" value="<?php echo $this->form_encode_input($new) . "\">" . $new . ""; ?>
<?php } else { ?>
<span id="id_read_on_new" class="sc-ui-readonly-new css_new_line" style="<?php echo $sStyleReadLab_new; ?>"><?php echo $this->form_format_readonly("new", $this->form_encode_input($this->new)); ?></span><span id="id_read_off_new" class="css_read_off_new<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_new; ?>"></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_new_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_new_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['cta_contable_niff']))
    {
        $this->nm_new_label['cta_contable_niff'] = "Cta. Contable NIIF";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $cta_contable_niff = $this->cta_contable_niff;
   $sStyleHidden_cta_contable_niff = '';
   if (isset($this->nmgp_cmp_hidden['cta_contable_niff']) && $this->nmgp_cmp_hidden['cta_contable_niff'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['cta_contable_niff']);
       $sStyleHidden_cta_contable_niff = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_cta_contable_niff = 'display: none;';
   $sStyleReadInp_cta_contable_niff = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['cta_contable_niff']) && $this->nmgp_cmp_readonly['cta_contable_niff'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['cta_contable_niff']);
       $sStyleReadLab_cta_contable_niff = '';
       $sStyleReadInp_cta_contable_niff = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['cta_contable_niff']) && $this->nmgp_cmp_hidden['cta_contable_niff'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="cta_contable_niff" value="<?php echo $this->form_encode_input($cta_contable_niff) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_cta_contable_niff_line" id="hidden_field_data_cta_contable_niff" style="<?php echo $sStyleHidden_cta_contable_niff; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_cta_contable_niff_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_cta_contable_niff_label" style=""><span id="id_label_cta_contable_niff"><?php echo $this->nm_new_label['cta_contable_niff']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["cta_contable_niff"]) &&  $this->nmgp_cmp_readonly["cta_contable_niff"] == "on") { 

 ?>
<input type="hidden" name="cta_contable_niff" value="<?php echo $this->form_encode_input($cta_contable_niff) . "\">" . $cta_contable_niff . ""; ?>
<?php } else { ?>

<?php
$aRecData['cta_contable_niff'] = $this->cta_contable_niff;
$aLookup = array();
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_cuentas_bancarias_mob']['Lookup_cta_contable_niff']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_cuentas_bancarias_mob']['Lookup_cta_contable_niff'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_cuentas_bancarias_mob']['Lookup_cta_contable_niff']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_cuentas_bancarias_mob']['Lookup_cta_contable_niff'] = array(); 
    }

   $old_value_porcentaje_imp = $this->porcentaje_imp;
   $old_value_saldo = $this->saldo;
   $old_value_cupo = $this->cupo;
   $old_value_sobregiro = $this->sobregiro;
   $old_value_responsable = $this->responsable;
   $old_value_conse_actual = $this->conse_actual;
   $old_value_cta_contable_niff = $this->cta_contable_niff;
   $old_value_contable_sobregiro = $this->contable_sobregiro;
   $old_value_id_cuenta = $this->id_cuenta;
   $this->nm_tira_formatacao();

   $this->nm_clear_val("cta_contable_niff");

   $unformatted_value_porcentaje_imp = $this->porcentaje_imp;
   $unformatted_value_saldo = $this->saldo;
   $unformatted_value_cupo = $this->cupo;
   $unformatted_value_sobregiro = $this->sobregiro;
   $unformatted_value_responsable = $this->responsable;
   $unformatted_value_conse_actual = $this->conse_actual;
   $unformatted_value_cta_contable_niff = $this->cta_contable_niff;
   $unformatted_value_contable_sobregiro = $this->contable_sobregiro;
   $unformatted_value_id_cuenta = $this->id_cuenta;

   $nm_comando = "SELECT id_puc, concat(cuenta_cmp,cuenta,' ',descripcion) FROM puc WHERE (length(cuenta) = 9) AND id_puc = " . substr($this->Db->qstr($this->cta_contable_niff), 1, -1) . " ORDER BY cuenta";

   $this->porcentaje_imp = $old_value_porcentaje_imp;
   $this->saldo = $old_value_saldo;
   $this->cupo = $old_value_cupo;
   $this->sobregiro = $old_value_sobregiro;
   $this->responsable = $old_value_responsable;
   $this->conse_actual = $old_value_conse_actual;
   $this->cta_contable_niff = $old_value_cta_contable_niff;
   $this->contable_sobregiro = $old_value_contable_sobregiro;
   $this->id_cuenta = $old_value_id_cuenta;

   if ('' != $this->cta_contable_niff)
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
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_cuentas_bancarias_mob']['Lookup_cta_contable_niff'][] = $rs->fields[0];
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
$sAutocompValue = (isset($aLookup[0][$unformatted_value_cta_contable_niff])) ? $aLookup[0][$unformatted_value_cta_contable_niff] : $this->cta_contable_niff;
$cta_contable_niff_look = (isset($aLookup[0][$unformatted_value_cta_contable_niff])) ? $aLookup[0][$unformatted_value_cta_contable_niff] : $this->cta_contable_niff;
?>
<span id="id_read_on_cta_contable_niff" class="sc-ui-readonly-cta_contable_niff css_cta_contable_niff_line" style="<?php echo $sStyleReadLab_cta_contable_niff; ?>"><?php echo $this->form_format_readonly("cta_contable_niff", str_replace("<", "&lt;", $cta_contable_niff_look)); ?></span><span id="id_read_off_cta_contable_niff" class="css_read_off_cta_contable_niff<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_cta_contable_niff; ?>">
 <input class="sc-js-input scFormObjectOdd css_cta_contable_niff_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="display: none;" id="id_sc_field_cta_contable_niff" type=text name="cta_contable_niff" value="<?php echo $this->form_encode_input($cta_contable_niff) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=11"; } ?> style="display: none" alt="{datatype: 'integer', maxLength: 11, thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['cta_contable_niff']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['cta_contable_niff']['symbol_fmt']; ?>, allowNegative: false, onlyNegative: false, negativePos: <?php echo (4 == $this->field_config['cta_contable_niff']['format_neg'] ? "'suffix'" : "'prefix'") ?>, alignment: 'left', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" >
<?php
$aRecData['cta_contable_niff'] = $this->cta_contable_niff;
$aLookup = array();
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_cuentas_bancarias_mob']['Lookup_cta_contable_niff']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_cuentas_bancarias_mob']['Lookup_cta_contable_niff'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_cuentas_bancarias_mob']['Lookup_cta_contable_niff']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_cuentas_bancarias_mob']['Lookup_cta_contable_niff'] = array(); 
    }

   $old_value_porcentaje_imp = $this->porcentaje_imp;
   $old_value_saldo = $this->saldo;
   $old_value_cupo = $this->cupo;
   $old_value_sobregiro = $this->sobregiro;
   $old_value_responsable = $this->responsable;
   $old_value_conse_actual = $this->conse_actual;
   $old_value_cta_contable_niff = $this->cta_contable_niff;
   $old_value_contable_sobregiro = $this->contable_sobregiro;
   $old_value_id_cuenta = $this->id_cuenta;
   $this->nm_tira_formatacao();

   $this->nm_clear_val("cta_contable_niff");

   $unformatted_value_porcentaje_imp = $this->porcentaje_imp;
   $unformatted_value_saldo = $this->saldo;
   $unformatted_value_cupo = $this->cupo;
   $unformatted_value_sobregiro = $this->sobregiro;
   $unformatted_value_responsable = $this->responsable;
   $unformatted_value_conse_actual = $this->conse_actual;
   $unformatted_value_cta_contable_niff = $this->cta_contable_niff;
   $unformatted_value_contable_sobregiro = $this->contable_sobregiro;
   $unformatted_value_id_cuenta = $this->id_cuenta;

   $nm_comando = "SELECT id_puc, concat(cuenta_cmp,cuenta,' ',descripcion) FROM puc WHERE (length(cuenta) = 9) AND id_puc = " . substr($this->Db->qstr($this->cta_contable_niff), 1, -1) . " ORDER BY cuenta";

   $this->porcentaje_imp = $old_value_porcentaje_imp;
   $this->saldo = $old_value_saldo;
   $this->cupo = $old_value_cupo;
   $this->sobregiro = $old_value_sobregiro;
   $this->responsable = $old_value_responsable;
   $this->conse_actual = $old_value_conse_actual;
   $this->cta_contable_niff = $old_value_cta_contable_niff;
   $this->contable_sobregiro = $old_value_contable_sobregiro;
   $this->id_cuenta = $old_value_id_cuenta;

   if ('' != $this->cta_contable_niff)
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
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_cuentas_bancarias_mob']['Lookup_cta_contable_niff'][] = $rs->fields[0];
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
$sAutocompValue = (isset($aLookup[0][$unformatted_value_cta_contable_niff])) ? $aLookup[0][$unformatted_value_cta_contable_niff] : '';
$cta_contable_niff_look = (isset($aLookup[0][$unformatted_value_cta_contable_niff])) ? $aLookup[0][$unformatted_value_cta_contable_niff] : '';
?>
<input type="text" id="id_ac_cta_contable_niff" name="cta_contable_niff_autocomp" class="scFormObjectOdd sc-ui-autocomp-cta_contable_niff css_cta_contable_niff_obj<?php echo $this->classes_100perc_fields['input'] ?>" size="30" value="<?php echo $sAutocompValue; ?>" alt="{datatype: 'integer', maxLength: 11, thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['cta_contable_niff']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['cta_contable_niff']['symbol_fmt']; ?>, allowNegative: false, onlyNegative: false, negativePos: <?php echo (4 == $this->field_config['cta_contable_niff']['format_neg'] ? "'suffix'" : "'prefix'") ?>, alignment: 'left', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}"  /></span><?php } ?>
<span style="display: inline-block"><?php echo nmButtonOutput($this->arr_buttons, "bfieldhelp", "nm_mostra_mens('cta_contable_niff')", "nm_mostra_mens('cta_contable_niff')", "", "", "", "", "", "", "", $this->Ini->path_botoes, "", "", "", "", "");?>
</span></td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_cta_contable_niff_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_cta_contable_niff_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>
<?php
           if ('novo' != $this->nmgp_opcao && !isset($this->nmgp_cmp_readonly['id_cuenta']))
           {
               $this->nmgp_cmp_readonly['id_cuenta'] = 'on';
           }
?>


   <?php
    if (!isset($this->nm_new_label['contable_sobregiro']))
    {
        $this->nm_new_label['contable_sobregiro'] = "Cta. Contable Sobregiro";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $contable_sobregiro = $this->contable_sobregiro;
   $sStyleHidden_contable_sobregiro = '';
   if (isset($this->nmgp_cmp_hidden['contable_sobregiro']) && $this->nmgp_cmp_hidden['contable_sobregiro'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['contable_sobregiro']);
       $sStyleHidden_contable_sobregiro = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_contable_sobregiro = 'display: none;';
   $sStyleReadInp_contable_sobregiro = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['contable_sobregiro']) && $this->nmgp_cmp_readonly['contable_sobregiro'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['contable_sobregiro']);
       $sStyleReadLab_contable_sobregiro = '';
       $sStyleReadInp_contable_sobregiro = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['contable_sobregiro']) && $this->nmgp_cmp_hidden['contable_sobregiro'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="contable_sobregiro" value="<?php echo $this->form_encode_input($contable_sobregiro) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_contable_sobregiro_line" id="hidden_field_data_contable_sobregiro" style="<?php echo $sStyleHidden_contable_sobregiro; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_contable_sobregiro_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_contable_sobregiro_label" style=""><span id="id_label_contable_sobregiro"><?php echo $this->nm_new_label['contable_sobregiro']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["contable_sobregiro"]) &&  $this->nmgp_cmp_readonly["contable_sobregiro"] == "on") { 

 ?>
<input type="hidden" name="contable_sobregiro" value="<?php echo $this->form_encode_input($contable_sobregiro) . "\">" . $contable_sobregiro . ""; ?>
<?php } else { ?>

<?php
$aRecData['contable_sobregiro'] = $this->contable_sobregiro;
$aLookup = array();
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_cuentas_bancarias_mob']['Lookup_contable_sobregiro']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_cuentas_bancarias_mob']['Lookup_contable_sobregiro'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_cuentas_bancarias_mob']['Lookup_contable_sobregiro']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_cuentas_bancarias_mob']['Lookup_contable_sobregiro'] = array(); 
    }

   $old_value_porcentaje_imp = $this->porcentaje_imp;
   $old_value_saldo = $this->saldo;
   $old_value_cupo = $this->cupo;
   $old_value_sobregiro = $this->sobregiro;
   $old_value_responsable = $this->responsable;
   $old_value_conse_actual = $this->conse_actual;
   $old_value_cta_contable_niff = $this->cta_contable_niff;
   $old_value_contable_sobregiro = $this->contable_sobregiro;
   $old_value_id_cuenta = $this->id_cuenta;
   $this->nm_tira_formatacao();

   $this->nm_clear_val("contable_sobregiro");

   $unformatted_value_porcentaje_imp = $this->porcentaje_imp;
   $unformatted_value_saldo = $this->saldo;
   $unformatted_value_cupo = $this->cupo;
   $unformatted_value_sobregiro = $this->sobregiro;
   $unformatted_value_responsable = $this->responsable;
   $unformatted_value_conse_actual = $this->conse_actual;
   $unformatted_value_cta_contable_niff = $this->cta_contable_niff;
   $unformatted_value_contable_sobregiro = $this->contable_sobregiro;
   $unformatted_value_id_cuenta = $this->id_cuenta;

   $nm_comando = "SELECT id_puc, concat(cuenta,' ',descripcion) FROM puc WHERE (length(cuenta) = 9 and cuenta_cmp = '' and tipo=" . $_SESSION['tip_puc'] . ") AND id_puc = " . substr($this->Db->qstr($this->contable_sobregiro), 1, -1) . " ORDER BY cuenta";

   $this->porcentaje_imp = $old_value_porcentaje_imp;
   $this->saldo = $old_value_saldo;
   $this->cupo = $old_value_cupo;
   $this->sobregiro = $old_value_sobregiro;
   $this->responsable = $old_value_responsable;
   $this->conse_actual = $old_value_conse_actual;
   $this->cta_contable_niff = $old_value_cta_contable_niff;
   $this->contable_sobregiro = $old_value_contable_sobregiro;
   $this->id_cuenta = $old_value_id_cuenta;

   if ('' != $this->contable_sobregiro)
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
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_cuentas_bancarias_mob']['Lookup_contable_sobregiro'][] = $rs->fields[0];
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
$sAutocompValue = (isset($aLookup[0][$unformatted_value_contable_sobregiro])) ? $aLookup[0][$unformatted_value_contable_sobregiro] : $this->contable_sobregiro;
$contable_sobregiro_look = (isset($aLookup[0][$unformatted_value_contable_sobregiro])) ? $aLookup[0][$unformatted_value_contable_sobregiro] : $this->contable_sobregiro;
?>
<span id="id_read_on_contable_sobregiro" class="sc-ui-readonly-contable_sobregiro css_contable_sobregiro_line" style="<?php echo $sStyleReadLab_contable_sobregiro; ?>"><?php echo $this->form_format_readonly("contable_sobregiro", str_replace("<", "&lt;", $contable_sobregiro_look)); ?></span><span id="id_read_off_contable_sobregiro" class="css_read_off_contable_sobregiro<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_contable_sobregiro; ?>">
 <input class="sc-js-input scFormObjectOdd css_contable_sobregiro_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="display: none;" id="id_sc_field_contable_sobregiro" type=text name="contable_sobregiro" value="<?php echo $this->form_encode_input($contable_sobregiro) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=11"; } ?> style="display: none" alt="{datatype: 'integer', maxLength: 11, thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['contable_sobregiro']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['contable_sobregiro']['symbol_fmt']; ?>, allowNegative: false, onlyNegative: false, negativePos: <?php echo (4 == $this->field_config['contable_sobregiro']['format_neg'] ? "'suffix'" : "'prefix'") ?>, alignment: 'left', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" >
<?php
$aRecData['contable_sobregiro'] = $this->contable_sobregiro;
$aLookup = array();
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_cuentas_bancarias_mob']['Lookup_contable_sobregiro']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_cuentas_bancarias_mob']['Lookup_contable_sobregiro'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_cuentas_bancarias_mob']['Lookup_contable_sobregiro']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_cuentas_bancarias_mob']['Lookup_contable_sobregiro'] = array(); 
    }

   $old_value_porcentaje_imp = $this->porcentaje_imp;
   $old_value_saldo = $this->saldo;
   $old_value_cupo = $this->cupo;
   $old_value_sobregiro = $this->sobregiro;
   $old_value_responsable = $this->responsable;
   $old_value_conse_actual = $this->conse_actual;
   $old_value_cta_contable_niff = $this->cta_contable_niff;
   $old_value_contable_sobregiro = $this->contable_sobregiro;
   $old_value_id_cuenta = $this->id_cuenta;
   $this->nm_tira_formatacao();

   $this->nm_clear_val("contable_sobregiro");

   $unformatted_value_porcentaje_imp = $this->porcentaje_imp;
   $unformatted_value_saldo = $this->saldo;
   $unformatted_value_cupo = $this->cupo;
   $unformatted_value_sobregiro = $this->sobregiro;
   $unformatted_value_responsable = $this->responsable;
   $unformatted_value_conse_actual = $this->conse_actual;
   $unformatted_value_cta_contable_niff = $this->cta_contable_niff;
   $unformatted_value_contable_sobregiro = $this->contable_sobregiro;
   $unformatted_value_id_cuenta = $this->id_cuenta;

   $nm_comando = "SELECT id_puc, concat(cuenta,' ',descripcion) FROM puc WHERE (length(cuenta) = 9 and cuenta_cmp = '' and tipo=" . $_SESSION['tip_puc'] . ") AND id_puc = " . substr($this->Db->qstr($this->contable_sobregiro), 1, -1) . " ORDER BY cuenta";

   $this->porcentaje_imp = $old_value_porcentaje_imp;
   $this->saldo = $old_value_saldo;
   $this->cupo = $old_value_cupo;
   $this->sobregiro = $old_value_sobregiro;
   $this->responsable = $old_value_responsable;
   $this->conse_actual = $old_value_conse_actual;
   $this->cta_contable_niff = $old_value_cta_contable_niff;
   $this->contable_sobregiro = $old_value_contable_sobregiro;
   $this->id_cuenta = $old_value_id_cuenta;

   if ('' != $this->contable_sobregiro)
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
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_cuentas_bancarias_mob']['Lookup_contable_sobregiro'][] = $rs->fields[0];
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
$sAutocompValue = (isset($aLookup[0][$unformatted_value_contable_sobregiro])) ? $aLookup[0][$unformatted_value_contable_sobregiro] : '';
$contable_sobregiro_look = (isset($aLookup[0][$unformatted_value_contable_sobregiro])) ? $aLookup[0][$unformatted_value_contable_sobregiro] : '';
?>
<input type="text" id="id_ac_contable_sobregiro" name="contable_sobregiro_autocomp" class="scFormObjectOdd sc-ui-autocomp-contable_sobregiro css_contable_sobregiro_obj<?php echo $this->classes_100perc_fields['input'] ?>" size="30" value="<?php echo $sAutocompValue; ?>" alt="{datatype: 'integer', maxLength: 11, thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['contable_sobregiro']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['contable_sobregiro']['symbol_fmt']; ?>, allowNegative: false, onlyNegative: false, negativePos: <?php echo (4 == $this->field_config['contable_sobregiro']['format_neg'] ? "'suffix'" : "'prefix'") ?>, alignment: 'left', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}"  /></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_contable_sobregiro_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_contable_sobregiro_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['id_cuenta']))
    {
        $this->nm_new_label['id_cuenta'] = "Id Cuenta";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $id_cuenta = $this->id_cuenta;
   if (!isset($this->nmgp_cmp_hidden['id_cuenta']))
   {
       $this->nmgp_cmp_hidden['id_cuenta'] = 'off';
   }
   $sStyleHidden_id_cuenta = '';
   if (isset($this->nmgp_cmp_hidden['id_cuenta']) && $this->nmgp_cmp_hidden['id_cuenta'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['id_cuenta']);
       $sStyleHidden_id_cuenta = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_id_cuenta = 'display: none;';
   $sStyleReadInp_id_cuenta = '';
   if (/*($this->nmgp_opcao != "novo" && $this->nmgp_opc_ant != "incluir") || */(isset($this->nmgp_cmp_readonly["id_cuenta"]) &&  $this->nmgp_cmp_readonly["id_cuenta"] == "on"))
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['id_cuenta']);
       $sStyleReadLab_id_cuenta = '';
       $sStyleReadInp_id_cuenta = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['id_cuenta']) && $this->nmgp_cmp_hidden['id_cuenta'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="id_cuenta" value="<?php echo $this->form_encode_input($id_cuenta) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>
<?php if ((isset($this->Embutida_form) && $this->Embutida_form) || ($this->nmgp_opcao != "novo" && $this->nmgp_opc_ant != "incluir")) { ?>

    <TD class="scFormDataOdd css_id_cuenta_line" id="hidden_field_data_id_cuenta" style="<?php echo $sStyleHidden_id_cuenta; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_id_cuenta_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_id_cuenta_label" style=""><span id="id_label_id_cuenta"><?php echo $this->nm_new_label['id_cuenta']; ?></span></span><br><span id="id_read_on_id_cuenta" class="css_id_cuenta_line" style="<?php echo $sStyleReadLab_id_cuenta; ?>"><?php echo $this->form_format_readonly("id_cuenta", $this->form_encode_input($this->id_cuenta)); ?></span><span id="id_read_off_id_cuenta" class="css_read_off_id_cuenta" style="<?php echo $sStyleReadInp_id_cuenta; ?>"><input type="hidden" name="id_cuenta" value="<?php echo $this->form_encode_input($id_cuenta) . "\">"?><span id="id_ajax_label_id_cuenta"><?php echo nl2br($id_cuenta); ?></span>
</span></span></td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_id_cuenta_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_id_cuenta_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }
      else
      {
         $sc_hidden_no--;
      }
?>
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
if (($this->Embutida_form || !$this->Embutida_call || $this->Grid_editavel || $this->Embutida_multi || ($this->Embutida_call && 'on' == $_SESSION['sc_session'][$this->Ini->sc_page]['form_cuentas_bancarias_mob']['embutida_liga_form_btn_nav'])) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_cuentas_bancarias_mob']['run_iframe'] != "F" && $_SESSION['sc_session'][$this->Ini->sc_page]['form_cuentas_bancarias_mob']['run_iframe'] != "R")
{
?>
    <table style="border-collapse: collapse; border-width: 0px; width: 100%"><tr><td class="scFormToolbar" style="padding: 0px; spacing: 0px">
    <table style="border-collapse: collapse; border-width: 0px; width: 100%">
    <tr> 
     <td nowrap align="left" valign="middle" width="33%" class="scFormToolbarPadding"> 
<?php
}
if (($this->Embutida_form || !$this->Embutida_call || $this->Grid_editavel || $this->Embutida_multi || ($this->Embutida_call && 'on' == $_SESSION['sc_session'][$this->Ini->sc_page]['form_cuentas_bancarias_mob']['embutida_liga_form_btn_nav'])) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_cuentas_bancarias_mob']['run_iframe'] != "F" && $_SESSION['sc_session'][$this->Ini->sc_page]['form_cuentas_bancarias_mob']['run_iframe'] != "R")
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
if (($this->Embutida_form || !$this->Embutida_call || $this->Grid_editavel || $this->Embutida_multi || ($this->Embutida_call && 'on' == $_SESSION['sc_session'][$this->Ini->sc_page]['form_cuentas_bancarias_mob']['embutida_liga_form_btn_nav'])) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_cuentas_bancarias_mob']['run_iframe'] != "F" && $_SESSION['sc_session'][$this->Ini->sc_page]['form_cuentas_bancarias_mob']['run_iframe'] != "R")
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
<?php if (('novo' != $this->nmgp_opcao || $this->Embutida_form) && !$this->nmgp_form_empty && $_SESSION['sc_session'][$this->Ini->sc_page]['form_cuentas_bancarias_mob']['run_iframe'] != "R" && $_SESSION['sc_session'][$this->Ini->sc_page]['form_cuentas_bancarias_mob']['run_iframe'] != "F") { if ('parcial' == $this->form_paginacao) {?><script>summary_atualiza(<?php echo ($_SESSION['sc_session'][$this->Ini->sc_page]['form_cuentas_bancarias_mob']['reg_start'] + 1). ", " . $_SESSION['sc_session'][$this->Ini->sc_page]['form_cuentas_bancarias_mob']['reg_qtd'] . ", " . ($_SESSION['sc_session'][$this->Ini->sc_page]['form_cuentas_bancarias_mob']['total'] + 1)?>);</script><?php }} ?>
<?php if (('novo' != $this->nmgp_opcao || $this->Embutida_form) && !$this->nmgp_form_empty && $_SESSION['sc_session'][$this->Ini->sc_page]['form_cuentas_bancarias_mob']['run_iframe'] != "R" && $_SESSION['sc_session'][$this->Ini->sc_page]['form_cuentas_bancarias_mob']['run_iframe'] != "F") { if ('total' == $this->form_paginacao) {?><script>summary_atualiza(1, <?php echo $this->sc_max_reg . ", " . $this->sc_max_reg?>);</script><?php }} ?>
<?php if (('novo' != $this->nmgp_opcao || $this->Embutida_form) && !$this->nmgp_form_empty && $_SESSION['sc_session'][$this->Ini->sc_page]['form_cuentas_bancarias_mob']['run_iframe'] != "R" && $_SESSION['sc_session'][$this->Ini->sc_page]['form_cuentas_bancarias_mob']['run_iframe'] != "F") { ?><script>navpage_atualiza('<?php echo $this->SC_nav_page ?>');</script><?php } ?>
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
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_cuentas_bancarias_mob']['masterValue']))
{
    if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_cuentas_bancarias_mob']['dashboard_info']['under_dashboard']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_cuentas_bancarias_mob']['dashboard_info']['under_dashboard']) {
?>
var dbParentFrame = $(parent.document).find("[name='<?php echo $_SESSION['sc_session'][$this->Ini->sc_page]['form_cuentas_bancarias_mob']['dashboard_info']['parent_widget']; ?>']");
if (dbParentFrame && dbParentFrame[0] && dbParentFrame[0].contentWindow.scAjaxDetailValue)
{
<?php
        foreach ($_SESSION['sc_session'][$this->Ini->sc_page]['form_cuentas_bancarias_mob']['masterValue'] as $cmp_master => $val_master)
        {
?>
    dbParentFrame[0].contentWindow.scAjaxDetailValue('<?php echo $cmp_master ?>', '<?php echo $val_master ?>');
<?php
        }
        unset($_SESSION['sc_session'][$this->Ini->sc_page]['form_cuentas_bancarias_mob']['masterValue']);
?>
}
<?php
    }
    else {
?>
if (parent && parent.scAjaxDetailValue)
{
<?php
        foreach ($_SESSION['sc_session'][$this->Ini->sc_page]['form_cuentas_bancarias_mob']['masterValue'] as $cmp_master => $val_master)
        {
?>
    parent.scAjaxDetailValue('<?php echo $cmp_master ?>', '<?php echo $val_master ?>');
<?php
        }
        unset($_SESSION['sc_session'][$this->Ini->sc_page]['form_cuentas_bancarias_mob']['masterValue']);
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
    if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_cuentas_bancarias_mob']['dashboard_info']['under_dashboard']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_cuentas_bancarias_mob']['dashboard_info']['under_dashboard']) {
?>
<script>
 var dbParentFrame = $(parent.document).find("[name='<?php echo $_SESSION['sc_session'][$this->Ini->sc_page]['form_cuentas_bancarias_mob']['dashboard_info']['parent_widget']; ?>']");
 dbParentFrame[0].contentWindow.scAjaxDetailStatus("form_cuentas_bancarias_mob");
</script>
<?php
    }
    else {
        $sTamanhoIframe = isset($_POST['sc_ifr_height']) && '' != $_POST['sc_ifr_height'] ? '"' . $_POST['sc_ifr_height'] . '"' : '$(document).innerHeight()';
?>
<script>
 parent.scAjaxDetailStatus("form_cuentas_bancarias_mob");
 parent.scAjaxDetailHeight("form_cuentas_bancarias_mob", <?php echo $sTamanhoIframe; ?>);
</script>
<?php
    }
}
elseif (isset($_GET['script_case_detail']) && 'Y' == $_GET['script_case_detail'])
{
    if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_cuentas_bancarias_mob']['dashboard_info']['under_dashboard']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_cuentas_bancarias_mob']['dashboard_info']['under_dashboard']) {
    }
    else {
    $sTamanhoIframe = isset($_GET['sc_ifr_height']) && '' != $_GET['sc_ifr_height'] ? '"' . $_GET['sc_ifr_height'] . '"' : '$(document).innerHeight()';
?>
<script>
 if (0 == <?php echo $sTamanhoIframe; ?>) {
  setTimeout(function() {
   parent.scAjaxDetailHeight("form_cuentas_bancarias_mob", <?php echo $sTamanhoIframe; ?>);
  }, 100);
 }
 else {
  parent.scAjaxDetailHeight("form_cuentas_bancarias_mob", <?php echo $sTamanhoIframe; ?>);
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
if ($this->lig_edit_lookup && isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_cuentas_bancarias_mob']['sc_modal']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_cuentas_bancarias_mob']['sc_modal'])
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
$_SESSION['sc_session'][$this->Ini->sc_page]['form_cuentas_bancarias_mob']['buttonStatus'] = $this->nmgp_botoes;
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
