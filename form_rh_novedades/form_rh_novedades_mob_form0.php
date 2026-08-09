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
 <TITLE><?php if ('novo' == $this->nmgp_opcao) { echo strip_tags("CREACION DEL CONCEPTO"); } else { echo strip_tags("ACTUALIZACION DEL CONCEPTO"); } ?></TITLE>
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
 if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_novedades_mob']['embutida_pdf']))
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
 <link rel="stylesheet" type="text/css" href="<?php echo $this->Ini->path_link ?>form_rh_novedades/form_rh_novedades_<?php echo strtolower($_SESSION['scriptcase']['reg_conf']['css_dir']) ?>.css" />

<script>
var scFocusFirstErrorField = false;
var scFocusFirstErrorName  = "<?php echo $this->scFormFocusErrorName; ?>";
</script>

<?php
include_once("form_rh_novedades_mob_sajax_js.php");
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

include_once('form_rh_novedades_mob_jquery.php');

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

  $("#hidden_bloco_1,#hidden_bloco_2,#hidden_bloco_3").each(function() {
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


  $(".sc-ui-autocomp-proveedor_nov", elem).on("focus", function() {
   var sId = $(this).attr("id").substr(6);
   scEventControl_data[sId]["autocomp"] = true;
  }).on("blur", function() {
   var sId = $(this).attr("id").substr(6), sRow = "proveedor_nov" != sId ? sId.substr(13) : "";
   if ("" == $(this).val()) {
    var hasChanged = "" != $("#id_sc_field_" + sId).val();
    $("#id_sc_field_" + sId).val("");
    if (hasChanged) {
     if ('function' == typeof do_ajax_form_rh_novedades_mob_event_proveedor_nov_onchange) { do_ajax_form_rh_novedades_mob_event_proveedor_nov_onchange(sRow); }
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
     url: "form_rh_novedades_mob.php",
     dataType: "json",
     data: {
      term: request.term,
      nmgp_opcao: "ajax_autocomp",
      nmgp_parms: "NM_ajax_opcao?#?autocomp_proveedor_nov",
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
    var sId = $(this).attr("id").substr(6), sRow = 'proveedor_nov' != sId ? sId.substr(13) : '';
    $("#id_sc_field_" + sId).val(ui.item.value);
    $(this).val(ui.item.label);
    event.preventDefault();
   },
   select: function (event, ui) {
    var sId = $(this).attr("id").substr(6), sRow = 'proveedor_nov' != sId ? sId.substr(13) : '';
    $("#id_sc_field_" + sId).val(ui.item.value);
    $(this).val(ui.item.label);
    event.preventDefault();
    $("#id_sc_field_" + sId).trigger("focus");
   }
  });
  $("#id_ac_proveedor_nov", elem).on("focus", function() {
    $("#id_sc_field_proveedor_nov").trigger("focus");
  }).on("blur", function() {
    $("#id_sc_field_proveedor_nov").trigger("blur");
  });
}
</script>
</HEAD>
<?php
$str_iframe_body = ('F' == $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_novedades_mob']['run_iframe'] || 'R' == $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_novedades_mob']['run_iframe']) ? 'margin: 2px;' : '';
 if (isset($_SESSION['nm_aba_bg_color']))
 {
     $this->Ini->cor_bg_grid = $_SESSION['nm_aba_bg_color'];
     $this->Ini->img_fun_pag = $_SESSION['nm_aba_bg_img'];
 }
if ($GLOBALS["erro_incl"] == 1)
{
    $this->nmgp_opcao = "novo";
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_novedades_mob']['opc_ant'] = "novo";
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_novedades_mob']['recarga'] = "novo";
}
if (empty($_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_novedades_mob']['recarga']))
{
    $opcao_botoes = $this->nmgp_opcao;
}
else
{
    $opcao_botoes = $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_novedades_mob']['recarga'];
}
    $remove_margin = isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_novedades_mob']['dashboard_info']['remove_margin']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_novedades_mob']['dashboard_info']['remove_margin'] ? 'margin: 0; ' : '';
    $remove_border = '';
    $vertical_center = '';
?>
<body class="scFormPage" style="<?php echo $remove_margin . $str_iframe_body . $vertical_center; ?>">
<?php

if (isset($_SESSION['scriptcase']['form_rh_novedades']['error_buffer']) && '' != $_SESSION['scriptcase']['form_rh_novedades']['error_buffer'])
{
    echo $_SESSION['scriptcase']['form_rh_novedades']['error_buffer'];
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
 include_once("form_rh_novedades_mob_js0.php");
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
               action="form_rh_novedades_mob.php" 
               target="_self">
<input type="hidden" name="nmgp_url_saida" value="">
<?php
if ('novo' == $this->nmgp_opcao || 'incluir' == $this->nmgp_opcao)
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_novedades_mob']['insert_validation'] = md5(time() . rand(1, 99999));
?>
<input type="hidden" name="nmgp_ins_valid" value="<?php echo $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_novedades_mob']['insert_validation']; ?>">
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
<input type="hidden" name="idnovedades" value="<?php  echo $this->form_encode_input($this->idnovedades) ?>">
<input type="hidden" name="_sc_force_mobile" id="sc-id-mobile-control" value="" />
<?php
$_SESSION['scriptcase']['error_span_title']['form_rh_novedades_mob'] = $this->Ini->Error_icon_span;
$_SESSION['scriptcase']['error_icon_title']['form_rh_novedades_mob'] = '' != $this->Ini->Err_ico_title ? $this->Ini->path_icones . '/' . $this->Ini->Err_ico_title : '';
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
  if (!$this->Embutida_call && (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_novedades_mob']['mostra_cab']) || $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_novedades_mob']['mostra_cab'] != "N") && (!$_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_novedades_mob']['dashboard_info']['under_dashboard'] || !$_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_novedades_mob']['dashboard_info']['compact_mode'] || $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_novedades_mob']['dashboard_info']['maximized']))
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
        	<td id="lin1_col1" class="scFormHeaderFont"><span><?php if ($this->nmgp_opcao == "novo") { echo "CREACION DEL CONCEPTO"; } else { echo "ACTUALIZACION DEL CONCEPTO"; } ?></span></td>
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
if (($this->Embutida_form || !$this->Embutida_call || $this->Grid_editavel || $this->Embutida_multi || ($this->Embutida_call && 'on' == $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_novedades_mob']['embutida_liga_form_btn_nav'])) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_novedades_mob']['run_iframe'] != "F" && $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_novedades_mob']['run_iframe'] != "R")
{
?>
    <table style="border-collapse: collapse; border-width: 0px; width: 100%"><tr><td class="scFormToolbar" style="padding: 0px; spacing: 0px">
    <table style="border-collapse: collapse; border-width: 0px; width: 100%">
    <tr> 
     <td nowrap align="left" valign="middle" width="33%" class="scFormToolbarPadding"> 
<?php
}
if (($this->Embutida_form || !$this->Embutida_call || $this->Grid_editavel || $this->Embutida_multi || ($this->Embutida_call && 'on' == $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_novedades_mob']['embutida_liga_form_btn_nav'])) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_novedades_mob']['run_iframe'] != "F" && $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_novedades_mob']['run_iframe'] != "R")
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
    if (($opcao_botoes == "novo") && (isset($_SESSION['scriptcase']['nm_sc_retorno']) && !empty($_SESSION['scriptcase']['nm_sc_retorno']) && ($nm_apl_dependente != 1 || $this->nm_Start_new) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_novedades_mob']['run_iframe'] != "F" && $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_novedades_mob']['run_iframe'] != "R") && (!$this->Embutida_call) && ((!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_novedades_mob']['dashboard_info']['under_dashboard']) || !$_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_novedades_mob']['dashboard_info']['under_dashboard']))) {
        $sCondStyle = (($this->nm_flag_saida_novo == "S" || ($this->nm_Start_new && !$this->aba_iframe)) && $this->nmgp_botoes['exit'] == "on") ? '' : 'display: none;';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "bvoltar", "scBtnFn_sys_format_sai()", "scBtnFn_sys_format_sai()", "sc_b_sai_t", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "", "sc-unique-btn-20", "", "");?>
 
<?php
        $NM_btn = true;
    }
    if (($opcao_botoes == "novo") && (!isset($_SESSION['scriptcase']['nm_sc_retorno']) || empty($_SESSION['scriptcase']['nm_sc_retorno']) || $nm_apl_dependente == 1 || $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_novedades_mob']['run_iframe'] == "F" || $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_novedades_mob']['run_iframe'] == "R") && (!$this->Embutida_call) && ((!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_novedades_mob']['dashboard_info']['under_dashboard']) || !$_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_novedades_mob']['dashboard_info']['under_dashboard']))) {
        $sCondStyle = ($this->nm_flag_saida_novo == "S" && $this->nmgp_botoes['exit'] == "on") ? '' : 'display: none;';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "bvoltar", "scBtnFn_sys_format_sai()", "scBtnFn_sys_format_sai()", "sc_b_sai_t", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "", "sc-unique-btn-21", "", "");?>
 
<?php
        $NM_btn = true;
    }
    if (($opcao_botoes != "novo") && (!$this->Embutida_call) && ((!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_novedades_mob']['dashboard_info']['under_dashboard']) || !$_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_novedades_mob']['dashboard_info']['under_dashboard'] || (isset($this->is_calendar_app) && $this->is_calendar_app)))) {
        $sCondStyle = (isset($_SESSION['scriptcase']['nm_sc_retorno']) && !empty($_SESSION['scriptcase']['nm_sc_retorno']) && $nm_apl_dependente != 1 && $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_novedades_mob']['run_iframe'] != "F" && $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_novedades_mob']['run_iframe'] != "R" && !$this->aba_iframe && $this->nmgp_botoes['exit'] == "on") ? '' : 'display: none;';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "bsair", "scBtnFn_sys_format_sai()", "scBtnFn_sys_format_sai()", "sc_b_sai_t", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "__NM_HINT__ (Alt + Q)", "sc-unique-btn-22", "", "");?>
 
<?php
        $NM_btn = true;
    }
    if (($opcao_botoes != "novo") && (!$this->Embutida_call) && ((!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_novedades_mob']['dashboard_info']['under_dashboard']) || !$_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_novedades_mob']['dashboard_info']['under_dashboard'] || (isset($this->is_calendar_app) && $this->is_calendar_app)))) {
        $sCondStyle = (!isset($_SESSION['scriptcase']['nm_sc_retorno']) || empty($_SESSION['scriptcase']['nm_sc_retorno']) || $nm_apl_dependente == 1 || $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_novedades_mob']['run_iframe'] == "F" || $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_novedades_mob']['run_iframe'] == "R" || $this->aba_iframe || $this->nmgp_botoes['exit'] != "on") && ($_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_novedades_mob']['run_iframe'] != "R" && $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_novedades_mob']['run_iframe'] != "F" && $this->nmgp_botoes['exit'] == "on") && ($nm_apl_dependente == 1 && $this->nmgp_botoes['exit'] == "on") ? '' : 'display: none;';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "bvoltar", "scBtnFn_sys_format_sai()", "scBtnFn_sys_format_sai()", "sc_b_sai_t", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "", "sc-unique-btn-23", "", "");?>
 
<?php
        $NM_btn = true;
    }
    if (($opcao_botoes != "novo") && (!$this->Embutida_call) && ((!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_novedades_mob']['dashboard_info']['under_dashboard']) || !$_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_novedades_mob']['dashboard_info']['under_dashboard'] || (isset($this->is_calendar_app) && $this->is_calendar_app)))) {
        $sCondStyle = (!isset($_SESSION['scriptcase']['nm_sc_retorno']) || empty($_SESSION['scriptcase']['nm_sc_retorno']) || $nm_apl_dependente == 1 || $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_novedades_mob']['run_iframe'] == "F" || $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_novedades_mob']['run_iframe'] == "R" || $this->aba_iframe || $this->nmgp_botoes['exit'] != "on") && ($_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_novedades_mob']['run_iframe'] != "R" && $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_novedades_mob']['run_iframe'] != "F" && $this->nmgp_botoes['exit'] == "on") && ($nm_apl_dependente != 1 || $this->nmgp_botoes['exit'] != "on") && ((!$this->aba_iframe || $this->is_calendar_app) && $this->nmgp_botoes['exit'] == "on") ? '' : 'display: none;';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "bsair", "scBtnFn_sys_format_sai()", "scBtnFn_sys_format_sai()", "sc_b_sai_t", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "__NM_HINT__ (Alt + Q)", "sc-unique-btn-24", "", "");?>
 
<?php
        $NM_btn = true;
    }
}
if (($this->Embutida_form || !$this->Embutida_call || $this->Grid_editavel || $this->Embutida_multi || ($this->Embutida_call && 'on' == $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_novedades_mob']['embutida_liga_form_btn_nav'])) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_novedades_mob']['run_iframe'] != "F" && $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_novedades_mob']['run_iframe'] != "R")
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
       if (!empty($_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_novedades_mob']['where_filter']))
       {
           $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_novedades_mob']['empty_filter'] = true;
       }
  }
?>
<?php $sc_hidden_no = 1; $sc_hidden_yes = 0; ?>
   <a name="bloco_0"></a>
   <table width="100%" height="100%" cellpadding="0" cellspacing=0><tr valign="top"><td width="100%" height="">
<div id="div_hidden_bloco_0"><!-- bloco_c -->
<?php
   if (!isset($this->nmgp_cmp_hidden['periodicidad']))
   {
       $this->nmgp_cmp_hidden['periodicidad'] = 'off';
   }
   if (!isset($this->nmgp_cmp_hidden['novpermanente']))
   {
       $this->nmgp_cmp_hidden['novpermanente'] = 'off';
   }
?>
<TABLE align="center" id="hidden_bloco_0" class="scFormTable<?php echo $this->classes_100perc_fields['table'] ?>" width="100%" style="height: 100%;"><?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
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

    <TD class="scFormDataOdd css_nombre_line" id="hidden_field_data_nombre" style="<?php echo $sStyleHidden_nombre; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_nombre_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_nombre_label" style=""><span id="id_label_nombre"><?php echo $this->nm_new_label['nombre']; ?></span></span><br>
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
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['nconcepto']))
    {
        $this->nm_new_label['nconcepto'] = "Unidad";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $nconcepto = $this->nconcepto;
   $sStyleHidden_nconcepto = '';
   if (isset($this->nmgp_cmp_hidden['nconcepto']) && $this->nmgp_cmp_hidden['nconcepto'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['nconcepto']);
       $sStyleHidden_nconcepto = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_nconcepto = 'display: none;';
   $sStyleReadInp_nconcepto = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['nconcepto']) && $this->nmgp_cmp_readonly['nconcepto'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['nconcepto']);
       $sStyleReadLab_nconcepto = '';
       $sStyleReadInp_nconcepto = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['nconcepto']) && $this->nmgp_cmp_hidden['nconcepto'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="nconcepto" value="<?php echo $this->form_encode_input($nconcepto) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_nconcepto_line" id="hidden_field_data_nconcepto" style="<?php echo $sStyleHidden_nconcepto; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_nconcepto_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_nconcepto_label" style=""><span id="id_label_nconcepto"><?php echo $this->nm_new_label['nconcepto']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["nconcepto"]) &&  $this->nmgp_cmp_readonly["nconcepto"] == "on") { 

 if ("1" == $this->nconcepto) { $nconcepto_look = "Horas";} 
 if ("2" == $this->nconcepto) { $nconcepto_look = "Dias";} 
 if ("3" == $this->nconcepto) { $nconcepto_look = "Pesos (COP)";} 
?>
<input type="hidden" name="nconcepto" value="<?php echo $this->form_encode_input($nconcepto) . "\">" . $nconcepto_look . ""; ?>
<?php } else { ?>

<?php

 if ("1" == $this->nconcepto) { $nconcepto_look = "Horas";} 
 if ("2" == $this->nconcepto) { $nconcepto_look = "Dias";} 
 if ("3" == $this->nconcepto) { $nconcepto_look = "Pesos (COP)";} 
?>
<span id="id_read_on_nconcepto"  class="css_nconcepto_line" style="<?php echo $sStyleReadLab_nconcepto; ?>"><?php echo $this->form_format_readonly("nconcepto", $this->form_encode_input($nconcepto_look)); ?></span><span id="id_read_off_nconcepto" class="css_read_off_nconcepto css_nconcepto_line" style="<?php echo $sStyleReadInp_nconcepto; ?>"><div id="idAjaxRadio_nconcepto" style="display: inline-block"  class="css_nconcepto_line">
<TABLE cellspacing=0 cellpadding=0 border=0><TR>
  <TD class="scFormDataFontOdd css_nconcepto_line"> <div class="sc radio">
<?php $tempOptionId = "id-opt-nconcepto" . $sc_seq_vert . "-1"; ?>
    <input id="<?php echo $tempOptionId ?>"  class="sc-ui-radio-nconcepto sc-ui-radio-nconcepto" type=radio name="nconcepto" value="1"
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_novedades_mob']['Lookup_nconcepto'][] = '1'; ?>
<?php  if ("1" == $this->nconcepto)  { echo " checked" ;} ?>  onClick="" ><span></span>
<label for="<?php echo $tempOptionId ?>">Horas</label> </div>
</TD>
  <TD class="scFormDataFontOdd css_nconcepto_line"> <div class="sc radio">
<?php $tempOptionId = "id-opt-nconcepto" . $sc_seq_vert . "-2"; ?>
    <input id="<?php echo $tempOptionId ?>"  class="sc-ui-radio-nconcepto sc-ui-radio-nconcepto" type=radio name="nconcepto" value="2"
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_novedades_mob']['Lookup_nconcepto'][] = '2'; ?>
<?php  if ("2" == $this->nconcepto)  { echo " checked" ;} ?>  onClick="" ><span></span>
<label for="<?php echo $tempOptionId ?>">Dias</label> </div>
</TD>
  <TD class="scFormDataFontOdd css_nconcepto_line"> <div class="sc radio">
<?php $tempOptionId = "id-opt-nconcepto" . $sc_seq_vert . "-3"; ?>
    <input id="<?php echo $tempOptionId ?>"  class="sc-ui-radio-nconcepto sc-ui-radio-nconcepto" type=radio name="nconcepto" value="3"
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_novedades_mob']['Lookup_nconcepto'][] = '3'; ?>
<?php  if ("3" == $this->nconcepto)  { echo " checked" ;} ?>  onClick="" ><span></span>
<label for="<?php echo $tempOptionId ?>">Pesos (COP)</label> </div>
</TD>
</TR></TABLE>
</div>
</span><?php  }?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_nconcepto_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_nconcepto_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
   if (!isset($this->nm_new_label['factor__multiplicador']))
   {
       $this->nm_new_label['factor__multiplicador'] = "Parámetro vigente";
   }
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $factor__multiplicador = $this->factor__multiplicador;
   $sStyleHidden_factor__multiplicador = '';
   if (isset($this->nmgp_cmp_hidden['factor__multiplicador']) && $this->nmgp_cmp_hidden['factor__multiplicador'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['factor__multiplicador']);
       $sStyleHidden_factor__multiplicador = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_factor__multiplicador = 'display: none;';
   $sStyleReadInp_factor__multiplicador = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['factor__multiplicador']) && $this->nmgp_cmp_readonly['factor__multiplicador'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['factor__multiplicador']);
       $sStyleReadLab_factor__multiplicador = '';
       $sStyleReadInp_factor__multiplicador = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['factor__multiplicador']) && $this->nmgp_cmp_hidden['factor__multiplicador'] == 'off') { $sc_hidden_yes++; ?>
<input type=hidden name="factor__multiplicador" value="<?php echo $this->form_encode_input($this->factor__multiplicador) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_factor__multiplicador_line" id="hidden_field_data_factor__multiplicador" style="<?php echo $sStyleHidden_factor__multiplicador; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_factor__multiplicador_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_factor__multiplicador_label" style=""><span id="id_label_factor__multiplicador"><?php echo $this->nm_new_label['factor__multiplicador']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["factor__multiplicador"]) &&  $this->nmgp_cmp_readonly["factor__multiplicador"] == "on") { 
 
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_novedades_mob']['Lookup_factor__multiplicador']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_novedades_mob']['Lookup_factor__multiplicador'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_novedades_mob']['Lookup_factor__multiplicador']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_novedades_mob']['Lookup_factor__multiplicador'] = array(); 
}
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_novedades_mob']['Lookup_factor__multiplicador']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_novedades_mob']['Lookup_factor__multiplicador'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_novedades_mob']['Lookup_factor__multiplicador']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_novedades_mob']['Lookup_factor__multiplicador'] = array(); 
    }

   $old_value_proveedor_nov = $this->proveedor_nov;
   $old_value_novpermanente = $this->novpermanente;
   $old_value_periodicidad = $this->periodicidad;
   $this->nm_tira_formatacao();


   $unformatted_value_proveedor_nov = $this->proveedor_nov;
   $unformatted_value_novpermanente = $this->novpermanente;
   $unformatted_value_periodicidad = $this->periodicidad;

   $nm_comando = "SELECT id_para, concat(concepto,' - ', factor, if(tipo=1,' %',' $'))  FROM rh_parafiscales  ORDER BY concepto, factor";

   $this->proveedor_nov = $old_value_proveedor_nov;
   $this->novpermanente = $old_value_novpermanente;
   $this->periodicidad = $old_value_periodicidad;

   $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_comando;
   $_SESSION['scriptcase']['sc_sql_ult_conexao'] = '';
   if ($nm_comando != "" && $rs = $this->Db->Execute($nm_comando))
   {
       while (!$rs->EOF) 
       { 
              $nmgp_def_dados .= $rs->fields[1] . "?#?" ; 
              $nmgp_def_dados .= $rs->fields[0] . "?#?N?@?" ; 
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_novedades_mob']['Lookup_factor__multiplicador'][] = $rs->fields[0];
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
   $factor__multiplicador_look = ""; 
   $todox = str_replace("?#?@?#?", "?#?@ ?#?", trim($nmgp_def_dados)) ; 
   $todo  = explode("?@?", $todox) ; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->factor__multiplicador_1))
          {
              foreach ($this->factor__multiplicador_1 as $tmp_factor__multiplicador)
              {
                  if (trim($tmp_factor__multiplicador) === trim($cadaselect[1])) { $factor__multiplicador_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->factor__multiplicador) === trim($cadaselect[1])) { $factor__multiplicador_look .= $cadaselect[0]; } 
          $x++; 
   }

?>
<input type="hidden" name="factor__multiplicador" value="<?php echo $this->form_encode_input($factor__multiplicador) . "\">" . $factor__multiplicador_look . ""; ?>
<?php } else { ?>
<?php
   $todo = $this->Form_lookup_factor__multiplicador();
   $x = 0 ; 
   $factor__multiplicador_look = ""; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->factor__multiplicador_1))
          {
              foreach ($this->factor__multiplicador_1 as $tmp_factor__multiplicador)
              {
                  if (trim($tmp_factor__multiplicador) === trim($cadaselect[1])) { $factor__multiplicador_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->factor__multiplicador) === trim($cadaselect[1])) { $factor__multiplicador_look .= $cadaselect[0]; } 
          $x++; 
   }
          if (empty($factor__multiplicador_look))
          {
              $factor__multiplicador_look = $this->factor__multiplicador;
          }
   $x = 0; 
   echo "<span id=\"id_read_on_factor__multiplicador\" class=\"css_factor__multiplicador_line\" style=\"" .  $sStyleReadLab_factor__multiplicador . "\">" . $this->form_format_readonly("factor__multiplicador", $this->form_encode_input($factor__multiplicador_look)) . "</span><span id=\"id_read_off_factor__multiplicador\" class=\"css_read_off_factor__multiplicador" . $this->classes_100perc_fields['span_input'] . "\" style=\"white-space: nowrap; " . $sStyleReadInp_factor__multiplicador . "\">";
   echo " <span id=\"idAjaxSelect_factor__multiplicador\" class=\"" . $this->classes_100perc_fields['span_select'] . "\"><select class=\"sc-js-input scFormObjectOdd css_factor__multiplicador_obj" . $this->classes_100perc_fields['input'] . "\" style=\"\" id=\"id_sc_field_factor__multiplicador\" name=\"factor__multiplicador\" size=\"1\" alt=\"{type: 'select', enterTab: false}\">" ; 
   echo "\r" ; 
   $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_novedades_mob']['Lookup_factor__multiplicador'][] = ''; 
   echo "  <option value=\"\">" . str_replace("<", "&lt;"," ") . "</option>" ; 
   while (!empty($todo[$x]) && !$nm_nao_carga) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          echo "  <option value=\"$cadaselect[1]\"" ; 
          if (trim($this->factor__multiplicador) === trim($cadaselect[1])) 
          {
              echo " selected" ; 
          }
          if (strtoupper($cadaselect[2]) == "S") 
          {
              if (empty($this->factor__multiplicador)) 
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
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_factor__multiplicador_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_factor__multiplicador_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['tipo_novedad']))
    {
        $this->nm_new_label['tipo_novedad'] = "Tipo";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $tipo_novedad = $this->tipo_novedad;
   $sStyleHidden_tipo_novedad = '';
   if (isset($this->nmgp_cmp_hidden['tipo_novedad']) && $this->nmgp_cmp_hidden['tipo_novedad'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['tipo_novedad']);
       $sStyleHidden_tipo_novedad = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_tipo_novedad = 'display: none;';
   $sStyleReadInp_tipo_novedad = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['tipo_novedad']) && $this->nmgp_cmp_readonly['tipo_novedad'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['tipo_novedad']);
       $sStyleReadLab_tipo_novedad = '';
       $sStyleReadInp_tipo_novedad = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['tipo_novedad']) && $this->nmgp_cmp_hidden['tipo_novedad'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="tipo_novedad" value="<?php echo $this->form_encode_input($tipo_novedad) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_tipo_novedad_line" id="hidden_field_data_tipo_novedad" style="<?php echo $sStyleHidden_tipo_novedad; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_tipo_novedad_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_tipo_novedad_label" style=""><span id="id_label_tipo_novedad"><?php echo $this->nm_new_label['tipo_novedad']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["tipo_novedad"]) &&  $this->nmgp_cmp_readonly["tipo_novedad"] == "on") { 

 if ("1" == $this->tipo_novedad) { $tipo_novedad_look = "Devengado";} 
 if ("2" == $this->tipo_novedad) { $tipo_novedad_look = "Deducción";} 
?>
<input type="hidden" name="tipo_novedad" value="<?php echo $this->form_encode_input($tipo_novedad) . "\">" . $tipo_novedad_look . ""; ?>
<?php } else { ?>

<?php

 if ("1" == $this->tipo_novedad) { $tipo_novedad_look = "Devengado";} 
 if ("2" == $this->tipo_novedad) { $tipo_novedad_look = "Deducción";} 
?>
<span id="id_read_on_tipo_novedad"  class="css_tipo_novedad_line" style="<?php echo $sStyleReadLab_tipo_novedad; ?>"><?php echo $this->form_format_readonly("tipo_novedad", $this->form_encode_input($tipo_novedad_look)); ?></span><span id="id_read_off_tipo_novedad" class="css_read_off_tipo_novedad css_tipo_novedad_line" style="<?php echo $sStyleReadInp_tipo_novedad; ?>"><div id="idAjaxRadio_tipo_novedad" style="display: inline-block"  class="css_tipo_novedad_line">
<TABLE cellspacing=0 cellpadding=0 border=0><TR>
  <TD class="scFormDataFontOdd css_tipo_novedad_line"> <div class="sc radio">
<?php $tempOptionId = "id-opt-tipo_novedad" . $sc_seq_vert . "-1"; ?>
    <input id="<?php echo $tempOptionId ?>"  class="sc-ui-radio-tipo_novedad sc-ui-radio-tipo_novedad" type=radio name="tipo_novedad" value="1"
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_novedades_mob']['Lookup_tipo_novedad'][] = '1'; ?>
<?php  if ("1" == $this->tipo_novedad)  { echo " checked" ;} ?>  onClick="do_ajax_form_rh_novedades_mob_refresh_tipo_novedad();do_ajax_form_rh_novedades_mob_event_tipo_novedad_onclick();" ><span></span>
<label for="<?php echo $tempOptionId ?>">Devengado</label> </div>
</TD>
  <TD class="scFormDataFontOdd css_tipo_novedad_line"> <div class="sc radio">
<?php $tempOptionId = "id-opt-tipo_novedad" . $sc_seq_vert . "-2"; ?>
    <input id="<?php echo $tempOptionId ?>"  class="sc-ui-radio-tipo_novedad sc-ui-radio-tipo_novedad" type=radio name="tipo_novedad" value="2"
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_novedades_mob']['Lookup_tipo_novedad'][] = '2'; ?>
<?php  if ("2" == $this->tipo_novedad)  { echo " checked" ;} ?>  onClick="do_ajax_form_rh_novedades_mob_refresh_tipo_novedad();do_ajax_form_rh_novedades_mob_event_tipo_novedad_onclick();" ><span></span>
<label for="<?php echo $tempOptionId ?>">Deducción</label> </div>
</TD>
</TR></TABLE>
</div>
</span><?php  }?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_tipo_novedad_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_tipo_novedad_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
   if (!isset($this->nm_new_label['con_dian']))
   {
       $this->nm_new_label['con_dian'] = "Concepto Dian";
   }
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $con_dian = $this->con_dian;
   $sStyleHidden_con_dian = '';
   if (isset($this->nmgp_cmp_hidden['con_dian']) && $this->nmgp_cmp_hidden['con_dian'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['con_dian']);
       $sStyleHidden_con_dian = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_con_dian = 'display: none;';
   $sStyleReadInp_con_dian = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['con_dian']) && $this->nmgp_cmp_readonly['con_dian'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['con_dian']);
       $sStyleReadLab_con_dian = '';
       $sStyleReadInp_con_dian = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['con_dian']) && $this->nmgp_cmp_hidden['con_dian'] == 'off') { $sc_hidden_yes++; ?>
<input type=hidden name="con_dian" value="<?php echo $this->form_encode_input($this->con_dian) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_con_dian_line" id="hidden_field_data_con_dian" style="<?php echo $sStyleHidden_con_dian; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_con_dian_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_con_dian_label" style=""><span id="id_label_con_dian"><?php echo $this->nm_new_label['con_dian']; ?></span><?php if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_novedades_mob']['php_cmp_required']['con_dian']) || $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_novedades_mob']['php_cmp_required']['con_dian'] == "on") { ?> <span class="scFormRequiredOdd">*</span> <?php }?></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["con_dian"]) &&  $this->nmgp_cmp_readonly["con_dian"] == "on") { 
 
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_novedades_mob']['Lookup_con_dian']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_novedades_mob']['Lookup_con_dian'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_novedades_mob']['Lookup_con_dian']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_novedades_mob']['Lookup_con_dian'] = array(); 
}
if ($this->tipo_novedad != "")
{ 
   $this->nm_clear_val("tipo_novedad");
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_novedades_mob']['Lookup_con_dian']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_novedades_mob']['Lookup_con_dian'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_novedades_mob']['Lookup_con_dian']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_novedades_mob']['Lookup_con_dian'] = array(); 
    }

   $old_value_proveedor_nov = $this->proveedor_nov;
   $old_value_novpermanente = $this->novpermanente;
   $old_value_periodicidad = $this->periodicidad;
   $this->nm_tira_formatacao();


   $unformatted_value_proveedor_nov = $this->proveedor_nov;
   $unformatted_value_novpermanente = $this->novpermanente;
   $unformatted_value_periodicidad = $this->periodicidad;

   $nm_comando = "SELECT id, descripcion  FROM rh_novedades_dian  where tipoerp = $this->tipo_novedad ORDER BY descripcion";

   $this->proveedor_nov = $old_value_proveedor_nov;
   $this->novpermanente = $old_value_novpermanente;
   $this->periodicidad = $old_value_periodicidad;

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
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_novedades_mob']['Lookup_con_dian'][] = $rs->fields[0];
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
} 
   $x = 0; 
   $con_dian_look = ""; 
   $todox = str_replace("?#?@?#?", "?#?@ ?#?", trim($nmgp_def_dados)) ; 
   $todo  = explode("?@?", $todox) ; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->con_dian_1))
          {
              foreach ($this->con_dian_1 as $tmp_con_dian)
              {
                  if (trim($tmp_con_dian) === trim($cadaselect[1])) { $con_dian_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->con_dian) === trim($cadaselect[1])) { $con_dian_look .= $cadaselect[0]; } 
          $x++; 
   }

?>
<input type="hidden" name="con_dian" value="<?php echo $this->form_encode_input($con_dian) . "\">" . $con_dian_look . ""; ?>
<?php } else { ?>
<?php
   $todo = $this->Form_lookup_con_dian();
   $x = 0 ; 
   $con_dian_look = ""; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->con_dian_1))
          {
              foreach ($this->con_dian_1 as $tmp_con_dian)
              {
                  if (trim($tmp_con_dian) === trim($cadaselect[1])) { $con_dian_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->con_dian) === trim($cadaselect[1])) { $con_dian_look .= $cadaselect[0]; } 
          $x++; 
   }
          if (empty($con_dian_look))
          {
              $con_dian_look = $this->con_dian;
          }
   $x = 0; 
   echo "<span id=\"id_read_on_con_dian\" class=\"css_con_dian_line\" style=\"" .  $sStyleReadLab_con_dian . "\">" . $this->form_format_readonly("con_dian", $this->form_encode_input($con_dian_look)) . "</span><span id=\"id_read_off_con_dian\" class=\"css_read_off_con_dian" . $this->classes_100perc_fields['span_input'] . "\" style=\"white-space: nowrap; " . $sStyleReadInp_con_dian . "\">";
   echo " <span id=\"idAjaxSelect_con_dian\" class=\"" . $this->classes_100perc_fields['span_select'] . "\"><select class=\"sc-js-input scFormObjectOdd css_con_dian_obj" . $this->classes_100perc_fields['input'] . "\" style=\"\" id=\"id_sc_field_con_dian\" name=\"con_dian\" size=\"1\" alt=\"{type: 'select', enterTab: false}\">" ; 
   echo "\r" ; 
   $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_novedades_mob']['Lookup_con_dian'][] = ''; 
   echo "  <option value=\"\">" . str_replace("<", "&lt;"," ") . "</option>" ; 
   while (!empty($todo[$x]) && !$nm_nao_carga) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          echo "  <option value=\"$cadaselect[1]\"" ; 
          if (trim($this->con_dian) === trim($cadaselect[1])) 
          {
              echo " selected" ; 
          }
          if (strtoupper($cadaselect[2]) == "S") 
          {
              if (empty($this->con_dian)) 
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
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_con_dian_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_con_dian_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 






<?php $sStyleHidden_con_dian_dumb = ('' == $sStyleHidden_con_dian) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_con_dian_dumb" style="<?php echo $sStyleHidden_con_dian_dumb; ?>"></TD>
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
       <TD align="" valign="" class="scFormBlockFont"><?php if ('' != $this->Ini->Block_img_exp && '' != $this->Ini->Block_img_col && !$this->Ini->Export_img_zip) { echo "<table style=\"border-collapse: collapse; height: 100%; width: 100%\"><tr><td style=\"vertical-align: middle; border-width: 0px; padding: 0px 2px 0px 0px\"><img id=\"SC_blk_pdf1\" src=\"" . $this->Ini->path_icones . "/" . $this->Ini->Block_img_col . "\" style=\"border: 0px; float: left\" class=\"sc-ui-block-control\"></td><td style=\"border-width: 0px; padding: 0px; width: 100%;\" class=\"scFormBlockAlign\">"; } ?>CARACTERISTICAS DEL DEVENGADO<?php if ('' != $this->Ini->Block_img_exp && '' != $this->Ini->Block_img_col && !$this->Ini->Export_img_zip) { echo "</td></tr></table>"; } ?></TD>
       
      </TR>
     </TABLE>
    </TD>




   </tr>
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
   if (!isset($this->nm_new_label['const_salario']))
   {
       $this->nm_new_label['const_salario'] = "Aplica para IBC ?";
   }
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $const_salario = $this->const_salario;
   $sStyleHidden_const_salario = '';
   if (isset($this->nmgp_cmp_hidden['const_salario']) && $this->nmgp_cmp_hidden['const_salario'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['const_salario']);
       $sStyleHidden_const_salario = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_const_salario = 'display: none;';
   $sStyleReadInp_const_salario = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['const_salario']) && $this->nmgp_cmp_readonly['const_salario'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['const_salario']);
       $sStyleReadLab_const_salario = '';
       $sStyleReadInp_const_salario = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['const_salario']) && $this->nmgp_cmp_hidden['const_salario'] == 'off') { $sc_hidden_yes++; ?>
<input type=hidden name="const_salario" value="<?php echo $this->form_encode_input($this->const_salario) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_const_salario_line" id="hidden_field_data_const_salario" style="<?php echo $sStyleHidden_const_salario; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_const_salario_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_const_salario_label" style=""><span id="id_label_const_salario"><?php echo $this->nm_new_label['const_salario']; ?></span><?php if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_novedades_mob']['php_cmp_required']['const_salario']) || $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_novedades_mob']['php_cmp_required']['const_salario'] == "on") { ?> <span class="scFormRequiredOdd">*</span> <?php }?></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["const_salario"]) &&  $this->nmgp_cmp_readonly["const_salario"] == "on") { 

$const_salario_look = "";
 if ($this->const_salario == "1") { $const_salario_look .= "SI" ;} 
 if ($this->const_salario == "2") { $const_salario_look .= "NO" ;} 
 if (empty($const_salario_look)) { $const_salario_look = $this->const_salario; }
?>
<input type="hidden" name="const_salario" value="<?php echo $this->form_encode_input($const_salario) . "\">" . $const_salario_look . ""; ?>
<?php } else { ?>
<?php

$const_salario_look = "";
 if ($this->const_salario == "1") { $const_salario_look .= "SI" ;} 
 if ($this->const_salario == "2") { $const_salario_look .= "NO" ;} 
 if (empty($const_salario_look)) { $const_salario_look = $this->const_salario; }
?>
<span id="id_read_on_const_salario" class="css_const_salario_line"  style="<?php echo $sStyleReadLab_const_salario; ?>"><?php echo $this->form_format_readonly("const_salario", $this->form_encode_input($const_salario_look)); ?></span><span id="id_read_off_const_salario" class="css_read_off_const_salario<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap; <?php echo $sStyleReadInp_const_salario; ?>">
 <span id="idAjaxSelect_const_salario" class="<?php echo $this->classes_100perc_fields['span_select'] ?>"><select class="sc-js-input scFormObjectOdd css_const_salario_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_const_salario" name="const_salario" size="1" alt="{type: 'select', enterTab: false}">
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_novedades_mob']['Lookup_const_salario'][] = ''; ?>
 <option value=""></option>
 <option  value="1" <?php  if ($this->const_salario == "1") { echo " selected" ;} ?>>SI</option>
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_novedades_mob']['Lookup_const_salario'][] = '1'; ?>
 <option  value="2" <?php  if ($this->const_salario == "2") { echo " selected" ;} ?>>NO</option>
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_novedades_mob']['Lookup_const_salario'][] = '2'; ?>
 </select></span>
</span><?php  }?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_const_salario_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_const_salario_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
   if (!isset($this->nm_new_label['tipo_pago']))
   {
       $this->nm_new_label['tipo_pago'] = "Tipo Pago";
   }
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $tipo_pago = $this->tipo_pago;
   $sStyleHidden_tipo_pago = '';
   if (isset($this->nmgp_cmp_hidden['tipo_pago']) && $this->nmgp_cmp_hidden['tipo_pago'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['tipo_pago']);
       $sStyleHidden_tipo_pago = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_tipo_pago = 'display: none;';
   $sStyleReadInp_tipo_pago = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['tipo_pago']) && $this->nmgp_cmp_readonly['tipo_pago'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['tipo_pago']);
       $sStyleReadLab_tipo_pago = '';
       $sStyleReadInp_tipo_pago = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['tipo_pago']) && $this->nmgp_cmp_hidden['tipo_pago'] == 'off') { $sc_hidden_yes++; ?>
<input type=hidden name="tipo_pago" value="<?php echo $this->form_encode_input($this->tipo_pago) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_tipo_pago_line" id="hidden_field_data_tipo_pago" style="<?php echo $sStyleHidden_tipo_pago; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_tipo_pago_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_tipo_pago_label" style=""><span id="id_label_tipo_pago"><?php echo $this->nm_new_label['tipo_pago']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["tipo_pago"]) &&  $this->nmgp_cmp_readonly["tipo_pago"] == "on") { 

$tipo_pago_look = "";
 if ($this->tipo_pago == "3") { $tipo_pago_look .= "LICENCIAS" ;} 
 if ($this->tipo_pago == "4") { $tipo_pago_look .= "INCAPACIDAD" ;} 
 if ($this->tipo_pago == "5") { $tipo_pago_look .= "VACACIONES" ;} 
 if ($this->tipo_pago == "6") { $tipo_pago_look .= "SUELDO X DIAS" ;} 
 if (empty($tipo_pago_look)) { $tipo_pago_look = $this->tipo_pago; }
?>
<input type="hidden" name="tipo_pago" value="<?php echo $this->form_encode_input($tipo_pago) . "\">" . $tipo_pago_look . ""; ?>
<?php } else { ?>
<?php

$tipo_pago_look = "";
 if ($this->tipo_pago == "3") { $tipo_pago_look .= "LICENCIAS" ;} 
 if ($this->tipo_pago == "4") { $tipo_pago_look .= "INCAPACIDAD" ;} 
 if ($this->tipo_pago == "5") { $tipo_pago_look .= "VACACIONES" ;} 
 if ($this->tipo_pago == "6") { $tipo_pago_look .= "SUELDO X DIAS" ;} 
 if (empty($tipo_pago_look)) { $tipo_pago_look = $this->tipo_pago; }
?>
<span id="id_read_on_tipo_pago" class="css_tipo_pago_line"  style="<?php echo $sStyleReadLab_tipo_pago; ?>"><?php echo $this->form_format_readonly("tipo_pago", $this->form_encode_input($tipo_pago_look)); ?></span><span id="id_read_off_tipo_pago" class="css_read_off_tipo_pago<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap; <?php echo $sStyleReadInp_tipo_pago; ?>">
 <span id="idAjaxSelect_tipo_pago" class="<?php echo $this->classes_100perc_fields['span_select'] ?>"><select class="sc-js-input scFormObjectOdd css_tipo_pago_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_tipo_pago" name="tipo_pago" size="1" alt="{type: 'select', enterTab: false}">
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_novedades_mob']['Lookup_tipo_pago'][] = ''; ?>
 <option value=""></option>
 <option  value="3" <?php  if ($this->tipo_pago == "3") { echo " selected" ;} ?>>LICENCIAS</option>
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_novedades_mob']['Lookup_tipo_pago'][] = '3'; ?>
 <option  value="4" <?php  if ($this->tipo_pago == "4") { echo " selected" ;} ?>>INCAPACIDAD</option>
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_novedades_mob']['Lookup_tipo_pago'][] = '4'; ?>
 <option  value="5" <?php  if ($this->tipo_pago == "5") { echo " selected" ;} ?>>VACACIONES</option>
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_novedades_mob']['Lookup_tipo_pago'][] = '5'; ?>
 <option  value="6" <?php  if ($this->tipo_pago == "6") { echo " selected" ;} ?>>SUELDO X DIAS</option>
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_novedades_mob']['Lookup_tipo_pago'][] = '6'; ?>
 </select></span>
</span><?php  }?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_tipo_pago_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_tipo_pago_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 






<?php $sStyleHidden_tipo_pago_dumb = ('' == $sStyleHidden_tipo_pago) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_tipo_pago_dumb" style="<?php echo $sStyleHidden_tipo_pago_dumb; ?>"></TD>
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
       <TD align="" valign="" class="scFormBlockFont"><?php if ('' != $this->Ini->Block_img_exp && '' != $this->Ini->Block_img_col && !$this->Ini->Export_img_zip) { echo "<table style=\"border-collapse: collapse; height: 100%; width: 100%\"><tr><td style=\"vertical-align: middle; border-width: 0px; padding: 0px 2px 0px 0px\"><img id=\"SC_blk_pdf2\" src=\"" . $this->Ini->path_icones . "/" . $this->Ini->Block_img_col . "\" style=\"border: 0px; float: left\" class=\"sc-ui-block-control\"></td><td style=\"border-width: 0px; padding: 0px; width: 100%;\" class=\"scFormBlockAlign\">"; } ?>CARACTERISTICAS DE LA DEDUCCION<?php if ('' != $this->Ini->Block_img_exp && '' != $this->Ini->Block_img_col && !$this->Ini->Export_img_zip) { echo "</td></tr></table>"; } ?></TD>
       
      </TR>
     </TABLE>
    </TD>




   </tr>
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['tipo_descuento']))
    {
        $this->nm_new_label['tipo_descuento'] = "Tipo Descuento";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $tipo_descuento = $this->tipo_descuento;
   $sStyleHidden_tipo_descuento = '';
   if (isset($this->nmgp_cmp_hidden['tipo_descuento']) && $this->nmgp_cmp_hidden['tipo_descuento'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['tipo_descuento']);
       $sStyleHidden_tipo_descuento = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_tipo_descuento = 'display: none;';
   $sStyleReadInp_tipo_descuento = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['tipo_descuento']) && $this->nmgp_cmp_readonly['tipo_descuento'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['tipo_descuento']);
       $sStyleReadLab_tipo_descuento = '';
       $sStyleReadInp_tipo_descuento = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['tipo_descuento']) && $this->nmgp_cmp_hidden['tipo_descuento'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="tipo_descuento" value="<?php echo $this->form_encode_input($tipo_descuento) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_tipo_descuento_line" id="hidden_field_data_tipo_descuento" style="<?php echo $sStyleHidden_tipo_descuento; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_tipo_descuento_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_tipo_descuento_label" style=""><span id="id_label_tipo_descuento"><?php echo $this->nm_new_label['tipo_descuento']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["tipo_descuento"]) &&  $this->nmgp_cmp_readonly["tipo_descuento"] == "on") { 

 if ("3" == $this->tipo_descuento) { $tipo_descuento_look = "Pagos a Terceros";} 
 if ("4" == $this->tipo_descuento) { $tipo_descuento_look = "Descuentos";} 
?>
<input type="hidden" name="tipo_descuento" value="<?php echo $this->form_encode_input($tipo_descuento) . "\">" . $tipo_descuento_look . ""; ?>
<?php } else { ?>

<?php

 if ("3" == $this->tipo_descuento) { $tipo_descuento_look = "Pagos a Terceros";} 
 if ("4" == $this->tipo_descuento) { $tipo_descuento_look = "Descuentos";} 
?>
<span id="id_read_on_tipo_descuento"  class="css_tipo_descuento_line" style="<?php echo $sStyleReadLab_tipo_descuento; ?>"><?php echo $this->form_format_readonly("tipo_descuento", $this->form_encode_input($tipo_descuento_look)); ?></span><span id="id_read_off_tipo_descuento" class="css_read_off_tipo_descuento css_tipo_descuento_line" style="<?php echo $sStyleReadInp_tipo_descuento; ?>"><div id="idAjaxRadio_tipo_descuento" style="display: inline-block"  class="css_tipo_descuento_line">
<TABLE cellspacing=0 cellpadding=0 border=0><TR>
  <TD class="scFormDataFontOdd css_tipo_descuento_line"> <div class="sc radio">
<?php $tempOptionId = "id-opt-tipo_descuento" . $sc_seq_vert . "-1"; ?>
    <input id="<?php echo $tempOptionId ?>"  class="sc-ui-radio-tipo_descuento sc-ui-radio-tipo_descuento" type=radio name="tipo_descuento" value="3"
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_novedades_mob']['Lookup_tipo_descuento'][] = '3'; ?>
<?php  if ("3" == $this->tipo_descuento)  { echo " checked" ;} ?>  onClick="" ><span></span>
<label for="<?php echo $tempOptionId ?>">Pagos a Terceros</label> </div>
</TD>
  <TD class="scFormDataFontOdd css_tipo_descuento_line"> <div class="sc radio">
<?php $tempOptionId = "id-opt-tipo_descuento" . $sc_seq_vert . "-2"; ?>
    <input id="<?php echo $tempOptionId ?>"  class="sc-ui-radio-tipo_descuento sc-ui-radio-tipo_descuento" type=radio name="tipo_descuento" value="4"
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_novedades_mob']['Lookup_tipo_descuento'][] = '4'; ?>
<?php  if ("4" == $this->tipo_descuento)  { echo " checked" ;} ?>  onClick="" ><span></span>
<label for="<?php echo $tempOptionId ?>">Descuentos</label> </div>
</TD>
</TR></TABLE>
</div>
</span><?php  }?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_tipo_descuento_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_tipo_descuento_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['proveedor_nov']))
    {
        $this->nm_new_label['proveedor_nov'] = "Tercero";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $proveedor_nov = $this->proveedor_nov;
   $sStyleHidden_proveedor_nov = '';
   if (isset($this->nmgp_cmp_hidden['proveedor_nov']) && $this->nmgp_cmp_hidden['proveedor_nov'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['proveedor_nov']);
       $sStyleHidden_proveedor_nov = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_proveedor_nov = 'display: none;';
   $sStyleReadInp_proveedor_nov = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['proveedor_nov']) && $this->nmgp_cmp_readonly['proveedor_nov'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['proveedor_nov']);
       $sStyleReadLab_proveedor_nov = '';
       $sStyleReadInp_proveedor_nov = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['proveedor_nov']) && $this->nmgp_cmp_hidden['proveedor_nov'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="proveedor_nov" value="<?php echo $this->form_encode_input($proveedor_nov) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_proveedor_nov_line" id="hidden_field_data_proveedor_nov" style="<?php echo $sStyleHidden_proveedor_nov; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_proveedor_nov_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_proveedor_nov_label" style=""><span id="id_label_proveedor_nov"><?php echo $this->nm_new_label['proveedor_nov']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["proveedor_nov"]) &&  $this->nmgp_cmp_readonly["proveedor_nov"] == "on") { 

 ?>
<input type="hidden" name="proveedor_nov" value="<?php echo $this->form_encode_input($proveedor_nov) . "\">" . $proveedor_nov . ""; ?>
<?php } else { ?>

<?php
$aRecData['proveedor_nov'] = $this->proveedor_nov;
$aLookup = array();
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_novedades_mob']['Lookup_proveedor_nov']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_novedades_mob']['Lookup_proveedor_nov'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_novedades_mob']['Lookup_proveedor_nov']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_novedades_mob']['Lookup_proveedor_nov'] = array(); 
    }

   $old_value_proveedor_nov = $this->proveedor_nov;
   $old_value_novpermanente = $this->novpermanente;
   $old_value_periodicidad = $this->periodicidad;
   $this->nm_tira_formatacao();

   $this->nm_clear_val("proveedor_nov");

   $unformatted_value_proveedor_nov = $this->proveedor_nov;
   $unformatted_value_novpermanente = $this->novpermanente;
   $unformatted_value_periodicidad = $this->periodicidad;

   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_sybase))
   {
       $nm_comando = "SELECT idproveedores, identificacion + ' ' + razon_social FROM proveedores WHERE idproveedores = " . substr($this->Db->qstr($this->proveedor_nov), 1, -1) . " ORDER BY identificacion, razon_social";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mysql))
   {
       $nm_comando = "SELECT idproveedores, concat(identificacion,' ', razon_social) FROM proveedores WHERE idproveedores = " . substr($this->Db->qstr($this->proveedor_nov), 1, -1) . " ORDER BY identificacion, razon_social";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))
   {
       $nm_comando = "SELECT idproveedores, identificacion&' '&razon_social FROM proveedores WHERE idproveedores = " . substr($this->Db->qstr($this->proveedor_nov), 1, -1) . " ORDER BY identificacion, razon_social";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_postgres))
   {
       $nm_comando = "SELECT idproveedores, identificacion||' '||razon_social FROM proveedores WHERE idproveedores = " . substr($this->Db->qstr($this->proveedor_nov), 1, -1) . " ORDER BY identificacion, razon_social";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
   {
       $nm_comando = "SELECT idproveedores, identificacion + ' ' + razon_social FROM proveedores WHERE idproveedores = " . substr($this->Db->qstr($this->proveedor_nov), 1, -1) . " ORDER BY identificacion, razon_social";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_db2))
   {
       $nm_comando = "SELECT idproveedores, identificacion||' '||razon_social FROM proveedores WHERE idproveedores = " . substr($this->Db->qstr($this->proveedor_nov), 1, -1) . " ORDER BY identificacion, razon_social";
   }
   else
   {
       $nm_comando = "SELECT idproveedores, identificacion||' '||razon_social FROM proveedores WHERE idproveedores = " . substr($this->Db->qstr($this->proveedor_nov), 1, -1) . " ORDER BY identificacion, razon_social";
   }

   $this->proveedor_nov = $old_value_proveedor_nov;
   $this->novpermanente = $old_value_novpermanente;
   $this->periodicidad = $old_value_periodicidad;

   if ('' != $this->proveedor_nov && '' != $this->proveedor_nov && '' != $this->proveedor_nov && '' != $this->proveedor_nov && '' != $this->proveedor_nov && '' != $this->proveedor_nov && '' != $this->proveedor_nov)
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
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_novedades_mob']['Lookup_proveedor_nov'][] = $rs->fields[0];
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
$sAutocompValue = (isset($aLookup[0][$unformatted_value_proveedor_nov])) ? $aLookup[0][$unformatted_value_proveedor_nov] : $this->proveedor_nov;
$proveedor_nov_look = (isset($aLookup[0][$unformatted_value_proveedor_nov])) ? $aLookup[0][$unformatted_value_proveedor_nov] : $this->proveedor_nov;
?>
<span id="id_read_on_proveedor_nov" class="sc-ui-readonly-proveedor_nov css_proveedor_nov_line" style="<?php echo $sStyleReadLab_proveedor_nov; ?>"><?php echo $this->form_format_readonly("proveedor_nov", str_replace("<", "&lt;", $proveedor_nov_look)); ?></span><span id="id_read_off_proveedor_nov" class="css_read_off_proveedor_nov<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_proveedor_nov; ?>">
 <input class="sc-js-input scFormObjectOdd css_proveedor_nov_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="display: none;" id="id_sc_field_proveedor_nov" type=text name="proveedor_nov" value="<?php echo $this->form_encode_input($proveedor_nov) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=11"; } ?> style="display: none" alt="{datatype: 'integer', maxLength: 11, thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['proveedor_nov']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['proveedor_nov']['symbol_fmt']; ?>, allowNegative: false, onlyNegative: false, negativePos: <?php echo (4 == $this->field_config['proveedor_nov']['format_neg'] ? "'suffix'" : "'prefix'") ?>, alignment: 'left', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" >
<?php
$aRecData['proveedor_nov'] = $this->proveedor_nov;
$aLookup = array();
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_novedades_mob']['Lookup_proveedor_nov']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_novedades_mob']['Lookup_proveedor_nov'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_novedades_mob']['Lookup_proveedor_nov']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_novedades_mob']['Lookup_proveedor_nov'] = array(); 
    }

   $old_value_proveedor_nov = $this->proveedor_nov;
   $old_value_novpermanente = $this->novpermanente;
   $old_value_periodicidad = $this->periodicidad;
   $this->nm_tira_formatacao();

   $this->nm_clear_val("proveedor_nov");

   $unformatted_value_proveedor_nov = $this->proveedor_nov;
   $unformatted_value_novpermanente = $this->novpermanente;
   $unformatted_value_periodicidad = $this->periodicidad;

   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_sybase))
   {
       $nm_comando = "SELECT idproveedores, identificacion + ' ' + razon_social FROM proveedores WHERE idproveedores = " . substr($this->Db->qstr($this->proveedor_nov), 1, -1) . " ORDER BY identificacion, razon_social";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mysql))
   {
       $nm_comando = "SELECT idproveedores, concat(identificacion,' ', razon_social) FROM proveedores WHERE idproveedores = " . substr($this->Db->qstr($this->proveedor_nov), 1, -1) . " ORDER BY identificacion, razon_social";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))
   {
       $nm_comando = "SELECT idproveedores, identificacion&' '&razon_social FROM proveedores WHERE idproveedores = " . substr($this->Db->qstr($this->proveedor_nov), 1, -1) . " ORDER BY identificacion, razon_social";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_postgres))
   {
       $nm_comando = "SELECT idproveedores, identificacion||' '||razon_social FROM proveedores WHERE idproveedores = " . substr($this->Db->qstr($this->proveedor_nov), 1, -1) . " ORDER BY identificacion, razon_social";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
   {
       $nm_comando = "SELECT idproveedores, identificacion + ' ' + razon_social FROM proveedores WHERE idproveedores = " . substr($this->Db->qstr($this->proveedor_nov), 1, -1) . " ORDER BY identificacion, razon_social";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_db2))
   {
       $nm_comando = "SELECT idproveedores, identificacion||' '||razon_social FROM proveedores WHERE idproveedores = " . substr($this->Db->qstr($this->proveedor_nov), 1, -1) . " ORDER BY identificacion, razon_social";
   }
   else
   {
       $nm_comando = "SELECT idproveedores, identificacion||' '||razon_social FROM proveedores WHERE idproveedores = " . substr($this->Db->qstr($this->proveedor_nov), 1, -1) . " ORDER BY identificacion, razon_social";
   }

   $this->proveedor_nov = $old_value_proveedor_nov;
   $this->novpermanente = $old_value_novpermanente;
   $this->periodicidad = $old_value_periodicidad;

   if ('' != $this->proveedor_nov && '' != $this->proveedor_nov && '' != $this->proveedor_nov && '' != $this->proveedor_nov && '' != $this->proveedor_nov && '' != $this->proveedor_nov && '' != $this->proveedor_nov)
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
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_novedades_mob']['Lookup_proveedor_nov'][] = $rs->fields[0];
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
$sAutocompValue = (isset($aLookup[0][$unformatted_value_proveedor_nov])) ? $aLookup[0][$unformatted_value_proveedor_nov] : '';
$proveedor_nov_look = (isset($aLookup[0][$unformatted_value_proveedor_nov])) ? $aLookup[0][$unformatted_value_proveedor_nov] : '';
?>
<input type="text" id="id_ac_proveedor_nov" name="proveedor_nov_autocomp" class="scFormObjectOdd sc-ui-autocomp-proveedor_nov css_proveedor_nov_obj<?php echo $this->classes_100perc_fields['input'] ?>" size="30" value="<?php echo $sAutocompValue; ?>" alt="{datatype: 'integer', maxLength: 11, thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['proveedor_nov']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['proveedor_nov']['symbol_fmt']; ?>, allowNegative: false, onlyNegative: false, negativePos: <?php echo (4 == $this->field_config['proveedor_nov']['format_neg'] ? "'suffix'" : "'prefix'") ?>, alignment: 'left', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}"  /></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_proveedor_nov_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_proveedor_nov_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 






<?php $sStyleHidden_proveedor_nov_dumb = ('' == $sStyleHidden_proveedor_nov) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_proveedor_nov_dumb" style="<?php echo $sStyleHidden_proveedor_nov_dumb; ?>"></TD>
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
       <TD align="" valign="" class="scFormBlockFont"><?php if ('' != $this->Ini->Block_img_exp && '' != $this->Ini->Block_img_col && !$this->Ini->Export_img_zip) { echo "<table style=\"border-collapse: collapse; height: 100%; width: 100%\"><tr><td style=\"vertical-align: middle; border-width: 0px; padding: 0px 2px 0px 0px\"><img id=\"SC_blk_pdf3\" src=\"" . $this->Ini->path_icones . "/" . $this->Ini->Block_img_col . "\" style=\"border: 0px; float: left\" class=\"sc-ui-block-control\"></td><td style=\"border-width: 0px; padding: 0px; width: 100%;\" class=\"scFormBlockAlign\">"; } ?>BASE GRAVABLE<?php if ('' != $this->Ini->Block_img_exp && '' != $this->Ini->Block_img_col && !$this->Ini->Export_img_zip) { echo "</td></tr></table>"; } ?></TD>
       
      </TR>
     </TABLE>
    </TD>




   </tr>
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
   if (!isset($this->nm_new_label['renta_excenta']))
   {
       $this->nm_new_label['renta_excenta'] = "Aplica para Base Gravable";
   }
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $renta_excenta = $this->renta_excenta;
   $sStyleHidden_renta_excenta = '';
   if (isset($this->nmgp_cmp_hidden['renta_excenta']) && $this->nmgp_cmp_hidden['renta_excenta'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['renta_excenta']);
       $sStyleHidden_renta_excenta = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_renta_excenta = 'display: none;';
   $sStyleReadInp_renta_excenta = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['renta_excenta']) && $this->nmgp_cmp_readonly['renta_excenta'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['renta_excenta']);
       $sStyleReadLab_renta_excenta = '';
       $sStyleReadInp_renta_excenta = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['renta_excenta']) && $this->nmgp_cmp_hidden['renta_excenta'] == 'off') { $sc_hidden_yes++; ?>
<input type=hidden name="renta_excenta" value="<?php echo $this->form_encode_input($this->renta_excenta) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_renta_excenta_line" id="hidden_field_data_renta_excenta" style="<?php echo $sStyleHidden_renta_excenta; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_renta_excenta_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_renta_excenta_label" style=""><span id="id_label_renta_excenta"><?php echo $this->nm_new_label['renta_excenta']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["renta_excenta"]) &&  $this->nmgp_cmp_readonly["renta_excenta"] == "on") { 

$renta_excenta_look = "";
 if ($this->renta_excenta == "1") { $renta_excenta_look .= "Renta exenta" ;} 
 if ($this->renta_excenta == "2") { $renta_excenta_look .= "Deducción" ;} 
 if ($this->renta_excenta == "3") { $renta_excenta_look .= "No constituye renta" ;} 
 if (empty($renta_excenta_look)) { $renta_excenta_look = $this->renta_excenta; }
?>
<input type="hidden" name="renta_excenta" value="<?php echo $this->form_encode_input($renta_excenta) . "\">" . $renta_excenta_look . ""; ?>
<?php } else { ?>
<?php

$renta_excenta_look = "";
 if ($this->renta_excenta == "1") { $renta_excenta_look .= "Renta exenta" ;} 
 if ($this->renta_excenta == "2") { $renta_excenta_look .= "Deducción" ;} 
 if ($this->renta_excenta == "3") { $renta_excenta_look .= "No constituye renta" ;} 
 if (empty($renta_excenta_look)) { $renta_excenta_look = $this->renta_excenta; }
?>
<span id="id_read_on_renta_excenta" class="css_renta_excenta_line"  style="<?php echo $sStyleReadLab_renta_excenta; ?>"><?php echo $this->form_format_readonly("renta_excenta", $this->form_encode_input($renta_excenta_look)); ?></span><span id="id_read_off_renta_excenta" class="css_read_off_renta_excenta<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap; <?php echo $sStyleReadInp_renta_excenta; ?>">
 <span id="idAjaxSelect_renta_excenta" class="<?php echo $this->classes_100perc_fields['span_select'] ?>"><select class="sc-js-input scFormObjectOdd css_renta_excenta_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_renta_excenta" name="renta_excenta" size="1" alt="{type: 'select', enterTab: false}">
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_novedades_mob']['Lookup_renta_excenta'][] = ''; ?>
 <option value=""></option>
 <option  value="1" <?php  if ($this->renta_excenta == "1") { echo " selected" ;} ?>>Renta exenta</option>
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_novedades_mob']['Lookup_renta_excenta'][] = '1'; ?>
 <option  value="2" <?php  if ($this->renta_excenta == "2") { echo " selected" ;} ?>>Deducción</option>
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_novedades_mob']['Lookup_renta_excenta'][] = '2'; ?>
 <option  value="3" <?php  if ($this->renta_excenta == "3") { echo " selected" ;} ?>>No constituye renta</option>
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_novedades_mob']['Lookup_renta_excenta'][] = '3'; ?>
 </select></span>
</span><?php  }?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_renta_excenta_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_renta_excenta_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
   if (!isset($this->nm_new_label['tope_rentaexcenta']))
   {
       $this->nm_new_label['tope_rentaexcenta'] = "Topes materia tributaria";
   }
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $tope_rentaexcenta = $this->tope_rentaexcenta;
   $sStyleHidden_tope_rentaexcenta = '';
   if (isset($this->nmgp_cmp_hidden['tope_rentaexcenta']) && $this->nmgp_cmp_hidden['tope_rentaexcenta'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['tope_rentaexcenta']);
       $sStyleHidden_tope_rentaexcenta = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_tope_rentaexcenta = 'display: none;';
   $sStyleReadInp_tope_rentaexcenta = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['tope_rentaexcenta']) && $this->nmgp_cmp_readonly['tope_rentaexcenta'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['tope_rentaexcenta']);
       $sStyleReadLab_tope_rentaexcenta = '';
       $sStyleReadInp_tope_rentaexcenta = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['tope_rentaexcenta']) && $this->nmgp_cmp_hidden['tope_rentaexcenta'] == 'off') { $sc_hidden_yes++; ?>
<input type=hidden name="tope_rentaexcenta" value="<?php echo $this->form_encode_input($this->tope_rentaexcenta) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_tope_rentaexcenta_line" id="hidden_field_data_tope_rentaexcenta" style="<?php echo $sStyleHidden_tope_rentaexcenta; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_tope_rentaexcenta_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_tope_rentaexcenta_label" style=""><span id="id_label_tope_rentaexcenta"><?php echo $this->nm_new_label['tope_rentaexcenta']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["tope_rentaexcenta"]) &&  $this->nmgp_cmp_readonly["tope_rentaexcenta"] == "on") { 
 
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_novedades_mob']['Lookup_tope_rentaexcenta']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_novedades_mob']['Lookup_tope_rentaexcenta'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_novedades_mob']['Lookup_tope_rentaexcenta']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_novedades_mob']['Lookup_tope_rentaexcenta'] = array(); 
}
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_novedades_mob']['Lookup_tope_rentaexcenta']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_novedades_mob']['Lookup_tope_rentaexcenta'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_novedades_mob']['Lookup_tope_rentaexcenta']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_novedades_mob']['Lookup_tope_rentaexcenta'] = array(); 
    }

   $old_value_proveedor_nov = $this->proveedor_nov;
   $old_value_novpermanente = $this->novpermanente;
   $old_value_periodicidad = $this->periodicidad;
   $this->nm_tira_formatacao();


   $unformatted_value_proveedor_nov = $this->proveedor_nov;
   $unformatted_value_novpermanente = $this->novpermanente;
   $unformatted_value_periodicidad = $this->periodicidad;

   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_sybase))
   {
       $nm_comando = "SELECT id, concepto + ' - ' + uvt + ' UVT'  FROM rh_materia_trib  ORDER BY concepto, uvt";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mysql))
   {
       $nm_comando = "SELECT id, concat(concepto,' - ', uvt, ' UVT')  FROM rh_materia_trib  ORDER BY concepto, uvt";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))
   {
       $nm_comando = "SELECT id, concepto&' - '&uvt&' UVT'  FROM rh_materia_trib  ORDER BY concepto, uvt";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_postgres))
   {
       $nm_comando = "SELECT id, concepto||' - '||uvt||' UVT'  FROM rh_materia_trib  ORDER BY concepto, uvt";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
   {
       $nm_comando = "SELECT id, concepto + ' - ' + uvt + ' UVT'  FROM rh_materia_trib  ORDER BY concepto, uvt";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_db2))
   {
       $nm_comando = "SELECT id, concepto||' - '||uvt||' UVT'  FROM rh_materia_trib  ORDER BY concepto, uvt";
   }
   else
   {
       $nm_comando = "SELECT id, concepto||' - '||uvt||' UVT'  FROM rh_materia_trib  ORDER BY concepto, uvt";
   }

   $this->proveedor_nov = $old_value_proveedor_nov;
   $this->novpermanente = $old_value_novpermanente;
   $this->periodicidad = $old_value_periodicidad;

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
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_novedades_mob']['Lookup_tope_rentaexcenta'][] = $rs->fields[0];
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
   $tope_rentaexcenta_look = ""; 
   $todox = str_replace("?#?@?#?", "?#?@ ?#?", trim($nmgp_def_dados)) ; 
   $todo  = explode("?@?", $todox) ; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->tope_rentaexcenta_1))
          {
              foreach ($this->tope_rentaexcenta_1 as $tmp_tope_rentaexcenta)
              {
                  if (trim($tmp_tope_rentaexcenta) === trim($cadaselect[1])) { $tope_rentaexcenta_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->tope_rentaexcenta) === trim($cadaselect[1])) { $tope_rentaexcenta_look .= $cadaselect[0]; } 
          $x++; 
   }

?>
<input type="hidden" name="tope_rentaexcenta" value="<?php echo $this->form_encode_input($tope_rentaexcenta) . "\">" . $tope_rentaexcenta_look . ""; ?>
<?php } else { ?>
<?php
   $todo = $this->Form_lookup_tope_rentaexcenta();
   $x = 0 ; 
   $tope_rentaexcenta_look = ""; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->tope_rentaexcenta_1))
          {
              foreach ($this->tope_rentaexcenta_1 as $tmp_tope_rentaexcenta)
              {
                  if (trim($tmp_tope_rentaexcenta) === trim($cadaselect[1])) { $tope_rentaexcenta_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->tope_rentaexcenta) === trim($cadaselect[1])) { $tope_rentaexcenta_look .= $cadaselect[0]; } 
          $x++; 
   }
          if (empty($tope_rentaexcenta_look))
          {
              $tope_rentaexcenta_look = $this->tope_rentaexcenta;
          }
   $x = 0; 
   echo "<span id=\"id_read_on_tope_rentaexcenta\" class=\"css_tope_rentaexcenta_line\" style=\"" .  $sStyleReadLab_tope_rentaexcenta . "\">" . $this->form_format_readonly("tope_rentaexcenta", $this->form_encode_input($tope_rentaexcenta_look)) . "</span><span id=\"id_read_off_tope_rentaexcenta\" class=\"css_read_off_tope_rentaexcenta" . $this->classes_100perc_fields['span_input'] . "\" style=\"white-space: nowrap; " . $sStyleReadInp_tope_rentaexcenta . "\">";
   echo " <span id=\"idAjaxSelect_tope_rentaexcenta\" class=\"" . $this->classes_100perc_fields['span_select'] . "\"><select class=\"sc-js-input scFormObjectOdd css_tope_rentaexcenta_obj" . $this->classes_100perc_fields['input'] . "\" style=\"\" id=\"id_sc_field_tope_rentaexcenta\" name=\"tope_rentaexcenta\" size=\"1\" alt=\"{type: 'select', enterTab: false}\">" ; 
   echo "\r" ; 
   $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_novedades_mob']['Lookup_tope_rentaexcenta'][] = ''; 
   echo "  <option value=\"\">" . str_replace("<", "&lt;"," ") . "</option>" ; 
   while (!empty($todo[$x]) && !$nm_nao_carga) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          echo "  <option value=\"$cadaselect[1]\"" ; 
          if (trim($this->tope_rentaexcenta) === trim($cadaselect[1])) 
          {
              echo " selected" ; 
          }
          if (strtoupper($cadaselect[2]) == "S") 
          {
              if (empty($this->tope_rentaexcenta)) 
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
   if (isset($this->Ini->sc_lig_md5["form_rh_materia_trib"]) && $this->Ini->sc_lig_md5["form_rh_materia_trib"] == "S") {
       $Parms_Lig  = "nm_evt_ret_edit*scindo_ajax_form_rh_novedades_mob_lkpedt_refresh_tope_rentaexcenta*scoutnmgp_url_saida*scin*scoutsc_redir_atualiz*scinok*scout";
       $Md5_Lig    = "@SC_par@" . $this->form_encode_input($this->Ini->sc_page) . "@SC_par@form_rh_novedades_mob@SC_par@" . md5($Parms_Lig);
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_novedades_mob']['Lig_Md5'][md5($Parms_Lig)] = $Parms_Lig;
   } else {
       $Md5_Lig  = "nm_evt_ret_edit*scindo_ajax_form_rh_novedades_mob_lkpedt_refresh_tope_rentaexcenta*scoutnmgp_url_saida*scin*scoutsc_redir_atualiz*scinok*scout";
   }
 ?><?php echo nmButtonOutput($this->arr_buttons, "bform_lookuplink", "nm_submit_cap('" . $this->Ini->link_form_rh_materia_trib_edit. "', '" . $Md5_Lig . "')", "nm_submit_cap('" . $this->Ini->link_form_rh_materia_trib_edit. "', '" . $Md5_Lig . "')", "fldedt_tope_rentaexcenta", "", "", "", "", "", "", $this->Ini->path_botoes, "", "", "", "", "");?>
<?php    echo "</span>";
?> 
<?php  }?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_tope_rentaexcenta_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_tope_rentaexcenta_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['novpermanente']))
    {
        $this->nm_new_label['novpermanente'] = "Novpermanente";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $novpermanente = $this->novpermanente;
   if (!isset($this->nmgp_cmp_hidden['novpermanente']))
   {
       $this->nmgp_cmp_hidden['novpermanente'] = 'off';
   }
   $sStyleHidden_novpermanente = '';
   if (isset($this->nmgp_cmp_hidden['novpermanente']) && $this->nmgp_cmp_hidden['novpermanente'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['novpermanente']);
       $sStyleHidden_novpermanente = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_novpermanente = 'display: none;';
   $sStyleReadInp_novpermanente = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['novpermanente']) && $this->nmgp_cmp_readonly['novpermanente'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['novpermanente']);
       $sStyleReadLab_novpermanente = '';
       $sStyleReadInp_novpermanente = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['novpermanente']) && $this->nmgp_cmp_hidden['novpermanente'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="novpermanente" value="<?php echo $this->form_encode_input($novpermanente) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_novpermanente_line" id="hidden_field_data_novpermanente" style="<?php echo $sStyleHidden_novpermanente; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_novpermanente_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_novpermanente_label" style=""><span id="id_label_novpermanente"><?php echo $this->nm_new_label['novpermanente']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["novpermanente"]) &&  $this->nmgp_cmp_readonly["novpermanente"] == "on") { 

 ?>
<input type="hidden" name="novpermanente" value="<?php echo $this->form_encode_input($novpermanente) . "\">" . $novpermanente . ""; ?>
<?php } else { ?>
<span id="id_read_on_novpermanente" class="sc-ui-readonly-novpermanente css_novpermanente_line" style="<?php echo $sStyleReadLab_novpermanente; ?>"><?php echo $this->form_format_readonly("novpermanente", $this->form_encode_input($this->novpermanente)); ?></span><span id="id_read_off_novpermanente" class="css_read_off_novpermanente<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_novpermanente; ?>">
 <input class="sc-js-input scFormObjectOdd css_novpermanente_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_novpermanente" type=text name="novpermanente" value="<?php echo $this->form_encode_input($novpermanente) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=3"; } ?> alt="{datatype: 'integer', maxLength: 3, thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['novpermanente']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['novpermanente']['symbol_fmt']; ?>, allowNegative: false, onlyNegative: false, negativePos: <?php echo (4 == $this->field_config['novpermanente']['format_neg'] ? "'suffix'" : "'prefix'") ?>, alignment: 'left', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_novpermanente_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_novpermanente_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['periodicidad']))
    {
        $this->nm_new_label['periodicidad'] = "Periodicidad";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $periodicidad = $this->periodicidad;
   if (!isset($this->nmgp_cmp_hidden['periodicidad']))
   {
       $this->nmgp_cmp_hidden['periodicidad'] = 'off';
   }
   $sStyleHidden_periodicidad = '';
   if (isset($this->nmgp_cmp_hidden['periodicidad']) && $this->nmgp_cmp_hidden['periodicidad'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['periodicidad']);
       $sStyleHidden_periodicidad = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_periodicidad = 'display: none;';
   $sStyleReadInp_periodicidad = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['periodicidad']) && $this->nmgp_cmp_readonly['periodicidad'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['periodicidad']);
       $sStyleReadLab_periodicidad = '';
       $sStyleReadInp_periodicidad = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['periodicidad']) && $this->nmgp_cmp_hidden['periodicidad'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="periodicidad" value="<?php echo $this->form_encode_input($periodicidad) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_periodicidad_line" id="hidden_field_data_periodicidad" style="<?php echo $sStyleHidden_periodicidad; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_periodicidad_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_periodicidad_label" style=""><span id="id_label_periodicidad"><?php echo $this->nm_new_label['periodicidad']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["periodicidad"]) &&  $this->nmgp_cmp_readonly["periodicidad"] == "on") { 

 ?>
<input type="hidden" name="periodicidad" value="<?php echo $this->form_encode_input($periodicidad) . "\">" . $periodicidad . ""; ?>
<?php } else { ?>
<span id="id_read_on_periodicidad" class="sc-ui-readonly-periodicidad css_periodicidad_line" style="<?php echo $sStyleReadLab_periodicidad; ?>"><?php echo $this->form_format_readonly("periodicidad", $this->form_encode_input($this->periodicidad)); ?></span><span id="id_read_off_periodicidad" class="css_read_off_periodicidad<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_periodicidad; ?>">
 <input class="sc-js-input scFormObjectOdd css_periodicidad_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_periodicidad" type=text name="periodicidad" value="<?php echo $this->form_encode_input($periodicidad) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=3"; } ?> alt="{datatype: 'integer', maxLength: 3, thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['periodicidad']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['periodicidad']['symbol_fmt']; ?>, allowNegative: false, onlyNegative: false, negativePos: <?php echo (4 == $this->field_config['periodicidad']['format_neg'] ? "'suffix'" : "'prefix'") ?>, alignment: 'left', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_periodicidad_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_periodicidad_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['colilla']))
    {
        $this->nm_new_label['colilla'] = "Mostrar en desprendible?";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $colilla = $this->colilla;
   $sStyleHidden_colilla = '';
   if (isset($this->nmgp_cmp_hidden['colilla']) && $this->nmgp_cmp_hidden['colilla'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['colilla']);
       $sStyleHidden_colilla = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_colilla = 'display: none;';
   $sStyleReadInp_colilla = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['colilla']) && $this->nmgp_cmp_readonly['colilla'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['colilla']);
       $sStyleReadLab_colilla = '';
       $sStyleReadInp_colilla = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['colilla']) && $this->nmgp_cmp_hidden['colilla'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="colilla" value="<?php echo $this->form_encode_input($colilla) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_colilla_line" id="hidden_field_data_colilla" style="<?php echo $sStyleHidden_colilla; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_colilla_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_colilla_label" style=""><span id="id_label_colilla"><?php echo $this->nm_new_label['colilla']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["colilla"]) &&  $this->nmgp_cmp_readonly["colilla"] == "on") { 

 if ("0" == $this->colilla) { $colilla_look = "SI";} 
 if ("1" == $this->colilla) { $colilla_look = "NO";} 
?>
<input type="hidden" name="colilla" value="<?php echo $this->form_encode_input($colilla) . "\">" . $colilla_look . ""; ?>
<?php } else { ?>

<?php

 if ("0" == $this->colilla) { $colilla_look = "SI";} 
 if ("1" == $this->colilla) { $colilla_look = "NO";} 
?>
<span id="id_read_on_colilla"  class="css_colilla_line" style="<?php echo $sStyleReadLab_colilla; ?>"><?php echo $this->form_format_readonly("colilla", $this->form_encode_input($colilla_look)); ?></span><span id="id_read_off_colilla" class="css_read_off_colilla css_colilla_line" style="<?php echo $sStyleReadInp_colilla; ?>"><div id="idAjaxRadio_colilla" style="display: inline-block"  class="css_colilla_line">
<TABLE cellspacing=0 cellpadding=0 border=0><TR>
  <TD class="scFormDataFontOdd css_colilla_line"><?php $tempOptionId = "id-opt-colilla" . $sc_seq_vert . "-1"; ?>
    <input id="<?php echo $tempOptionId ?>"  class="sc-ui-radio-colilla sc-ui-radio-colilla" type=radio name="colilla" value="0"
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_novedades_mob']['Lookup_colilla'][] = '0'; ?>
<?php  if ("0" == $this->colilla)  { echo " checked" ;} ?><?php  if (empty($this->colilla)) { echo " checked" ;} ?>  onClick="" ><label for="<?php echo $tempOptionId ?>">SI</label></TD>
  <TD class="scFormDataFontOdd css_colilla_line"><?php $tempOptionId = "id-opt-colilla" . $sc_seq_vert . "-2"; ?>
    <input id="<?php echo $tempOptionId ?>"  class="sc-ui-radio-colilla sc-ui-radio-colilla" type=radio name="colilla" value="1"
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_novedades_mob']['Lookup_colilla'][] = '1'; ?>
<?php  if ("1" == $this->colilla)  { echo " checked" ;} ?>  onClick="" ><label for="<?php echo $tempOptionId ?>">NO</label></TD>
</TR></TABLE>
</div>
</span><?php  }?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_colilla_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_colilla_text"></span></td></tr></table></td></tr></table> </TD>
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
if (($this->Embutida_form || !$this->Embutida_call || $this->Grid_editavel || $this->Embutida_multi || ($this->Embutida_call && 'on' == $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_novedades_mob']['embutida_liga_form_btn_nav'])) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_novedades_mob']['run_iframe'] != "F" && $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_novedades_mob']['run_iframe'] != "R")
{
?>
    <table style="border-collapse: collapse; border-width: 0px; width: 100%"><tr><td class="scFormToolbar" style="padding: 0px; spacing: 0px">
    <table style="border-collapse: collapse; border-width: 0px; width: 100%">
    <tr> 
     <td nowrap align="left" valign="middle" width="33%" class="scFormToolbarPadding"> 
<?php
}
if (($this->Embutida_form || !$this->Embutida_call || $this->Grid_editavel || $this->Embutida_multi || ($this->Embutida_call && 'on' == $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_novedades_mob']['embutida_liga_form_btn_nav'])) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_novedades_mob']['run_iframe'] != "F" && $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_novedades_mob']['run_iframe'] != "R")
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
if (($this->Embutida_form || !$this->Embutida_call || $this->Grid_editavel || $this->Embutida_multi || ($this->Embutida_call && 'on' == $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_novedades_mob']['embutida_liga_form_btn_nav'])) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_novedades_mob']['run_iframe'] != "F" && $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_novedades_mob']['run_iframe'] != "R")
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
<?php if (('novo' != $this->nmgp_opcao || $this->Embutida_form) && !$this->nmgp_form_empty && $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_novedades_mob']['run_iframe'] != "R" && $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_novedades_mob']['run_iframe'] != "F") { if ('parcial' == $this->form_paginacao) {?><script>summary_atualiza(<?php echo ($_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_novedades_mob']['reg_start'] + 1). ", " . $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_novedades_mob']['reg_qtd'] . ", " . ($_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_novedades_mob']['total'] + 1)?>);</script><?php }} ?>
<?php if (('novo' != $this->nmgp_opcao || $this->Embutida_form) && !$this->nmgp_form_empty && $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_novedades_mob']['run_iframe'] != "R" && $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_novedades_mob']['run_iframe'] != "F") { if ('total' == $this->form_paginacao) {?><script>summary_atualiza(1, <?php echo $this->sc_max_reg . ", " . $this->sc_max_reg?>);</script><?php }} ?>
<?php if (('novo' != $this->nmgp_opcao || $this->Embutida_form) && !$this->nmgp_form_empty && $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_novedades_mob']['run_iframe'] != "R" && $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_novedades_mob']['run_iframe'] != "F") { ?><script>navpage_atualiza('<?php echo $this->SC_nav_page ?>');</script><?php } ?>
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
  $nm_sc_blocos_da_pag = array(0,1,2,3);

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
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_novedades_mob']['masterValue']))
{
    if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_novedades_mob']['dashboard_info']['under_dashboard']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_novedades_mob']['dashboard_info']['under_dashboard']) {
?>
var dbParentFrame = $(parent.document).find("[name='<?php echo $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_novedades_mob']['dashboard_info']['parent_widget']; ?>']");
if (dbParentFrame && dbParentFrame[0] && dbParentFrame[0].contentWindow.scAjaxDetailValue)
{
<?php
        foreach ($_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_novedades_mob']['masterValue'] as $cmp_master => $val_master)
        {
?>
    dbParentFrame[0].contentWindow.scAjaxDetailValue('<?php echo $cmp_master ?>', '<?php echo $val_master ?>');
<?php
        }
        unset($_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_novedades_mob']['masterValue']);
?>
}
<?php
    }
    else {
?>
if (parent && parent.scAjaxDetailValue)
{
<?php
        foreach ($_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_novedades_mob']['masterValue'] as $cmp_master => $val_master)
        {
?>
    parent.scAjaxDetailValue('<?php echo $cmp_master ?>', '<?php echo $val_master ?>');
<?php
        }
        unset($_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_novedades_mob']['masterValue']);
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
    if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_novedades_mob']['dashboard_info']['under_dashboard']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_novedades_mob']['dashboard_info']['under_dashboard']) {
?>
<script>
 var dbParentFrame = $(parent.document).find("[name='<?php echo $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_novedades_mob']['dashboard_info']['parent_widget']; ?>']");
 dbParentFrame[0].contentWindow.scAjaxDetailStatus("form_rh_novedades_mob");
</script>
<?php
    }
    else {
        $sTamanhoIframe = isset($_POST['sc_ifr_height']) && '' != $_POST['sc_ifr_height'] ? '"' . $_POST['sc_ifr_height'] . '"' : '$(document).innerHeight()';
?>
<script>
 parent.scAjaxDetailStatus("form_rh_novedades_mob");
 parent.scAjaxDetailHeight("form_rh_novedades_mob", <?php echo $sTamanhoIframe; ?>);
</script>
<?php
    }
}
elseif (isset($_GET['script_case_detail']) && 'Y' == $_GET['script_case_detail'])
{
    if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_novedades_mob']['dashboard_info']['under_dashboard']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_novedades_mob']['dashboard_info']['under_dashboard']) {
    }
    else {
    $sTamanhoIframe = isset($_GET['sc_ifr_height']) && '' != $_GET['sc_ifr_height'] ? '"' . $_GET['sc_ifr_height'] . '"' : '$(document).innerHeight()';
?>
<script>
 if (0 == <?php echo $sTamanhoIframe; ?>) {
  setTimeout(function() {
   parent.scAjaxDetailHeight("form_rh_novedades_mob", <?php echo $sTamanhoIframe; ?>);
  }, 100);
 }
 else {
  parent.scAjaxDetailHeight("form_rh_novedades_mob", <?php echo $sTamanhoIframe; ?>);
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
if ($this->lig_edit_lookup && isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_novedades_mob']['sc_modal']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_novedades_mob']['sc_modal'])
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
$_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_novedades_mob']['buttonStatus'] = $this->nmgp_botoes;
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
