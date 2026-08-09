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
 <TITLE><?php if ('novo' == $this->nmgp_opcao) { echo strip_tags("CREAR LINEA DE NEGOCIO"); } else { echo strip_tags("ACTUALIZAR LINEA DE NEGOCIO"); } ?></TITLE>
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
 if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa']['embutida_pdf']))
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
 <link rel="stylesheet" type="text/css" href="<?php echo $this->Ini->path_link ?>_lib/css/<?php echo $this->Ini->str_schema_all ?>_progressbar.css" />
 <link rel="stylesheet" type="text/css" href="<?php echo $this->Ini->path_link ?>_lib/css/<?php echo $this->Ini->str_schema_all ?>_progressbar<?php echo $_SESSION['scriptcase']['reg_conf']['css_dir'] ?>.css" />
<?php
   include_once("../_lib/css/" . $this->Ini->str_schema_all . "_tab.php");
 }
?>
 <link rel="stylesheet" type="text/css" href="<?php echo $this->Ini->path_link ?>form_empresa/form_empresa_<?php echo strtolower($_SESSION['scriptcase']['reg_conf']['css_dir']) ?>.css" />

<script>
var scFocusFirstErrorField = false;
var scFocusFirstErrorName  = "<?php echo $this->scFormFocusErrorName; ?>";
</script>

<?php
include_once("form_empresa_sajax_js.php");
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

include_once('form_empresa_jquery.php');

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

  $("#hidden_bloco_2,#hidden_bloco_3,#hidden_bloco_4,#hidden_bloco_13,#hidden_bloco_14,#hidden_bloco_15,#hidden_bloco_16").each(function() {
   $(this.rows[0]).bind("click", {block: this}, toggleBlock)
                  .mouseover(function() { $(this).css("cursor", "pointer"); })
                  .mouseout(function() { $(this).css("cursor", ""); });
  });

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
    "hidden_bloco_2": true,
    "hidden_bloco_3": true,
    "hidden_bloco_4": true,
    "hidden_bloco_13": true,
    "hidden_bloco_14": true,
    "hidden_bloco_15": true,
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
  }
 }

 function changeImgName(imgOld, imgNew) {
   var aOld = imgOld.split("/");
   aOld.pop();
   aOld.push(imgNew);
   return aOld.join("/");
 }

 function addAutocomplete(elem) {


  $(".sc-ui-autocomp-municipio", elem).on("focus", function() {
   var sId = $(this).attr("id").substr(6);
   scEventControl_data[sId]["autocomp"] = true;
  }).on("blur", function() {
   var sId = $(this).attr("id").substr(6), sRow = "municipio" != sId ? sId.substr(9) : "";
   if ("" == $(this).val()) {
    var hasChanged = "" != $("#id_sc_field_" + sId).val();
    $("#id_sc_field_" + sId).val("");
    if (hasChanged) {
     if ('function' == typeof do_ajax_form_empresa_event_municipio_onchange) { do_ajax_form_empresa_event_municipio_onchange(sRow); }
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
     url: "form_empresa.php",
     dataType: "json",
     data: {
      term: request.term,
      nmgp_opcao: "ajax_autocomp",
      nmgp_parms: "NM_ajax_opcao?#?autocomp_municipio?@?departamento?#?" + scAjaxGetFieldText("departamento") + "",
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
    var sId = $(this).attr("id").substr(6), sRow = 'municipio' != sId ? sId.substr(9) : '';
    $("#id_sc_field_" + sId).val(ui.item.value);
    $(this).val(ui.item.label);
    event.preventDefault();
   },
   select: function (event, ui) {
    var sId = $(this).attr("id").substr(6), sRow = 'municipio' != sId ? sId.substr(9) : '';
    $("#id_sc_field_" + sId).val(ui.item.value);
    $(this).val(ui.item.label);
    event.preventDefault();
    $("#id_sc_field_" + sId).trigger("focus");
   }
  });
  $("#id_ac_municipio", elem).on("focus", function() {
    $("#id_sc_field_municipio").trigger("focus");
  }).on("blur", function() {
    $("#id_sc_field_municipio").trigger("blur");
  });

  $(".sc-ui-autocomp-departamento", elem).on("focus", function() {
   var sId = $(this).attr("id").substr(6);
   scEventControl_data[sId]["autocomp"] = true;
  }).on("blur", function() {
   var sId = $(this).attr("id").substr(6), sRow = "departamento" != sId ? sId.substr(12) : "";
   if ("" == $(this).val()) {
    var hasChanged = "" != $("#id_sc_field_" + sId).val();
    $("#id_sc_field_" + sId).val("");
    if (hasChanged) {
     if ('function' == typeof do_ajax_form_empresa_event_departamento_onchange) { do_ajax_form_empresa_event_departamento_onchange(sRow); }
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
     url: "form_empresa.php",
     dataType: "json",
     data: {
      term: request.term,
      nmgp_opcao: "ajax_autocomp",
      nmgp_parms: "NM_ajax_opcao?#?autocomp_departamento",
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
    var sId = $(this).attr("id").substr(6), sRow = 'departamento' != sId ? sId.substr(12) : '';
    $("#id_sc_field_" + sId).val(ui.item.value);
    $(this).val(ui.item.label);
    event.preventDefault();
   },
   select: function (event, ui) {
    var sId = $(this).attr("id").substr(6), sRow = 'departamento' != sId ? sId.substr(12) : '';
    $("#id_sc_field_" + sId).val(ui.item.value);
    $(this).val(ui.item.label);
    event.preventDefault();
    $("#id_sc_field_" + sId).trigger("focus");
   }
  });
  $("#id_ac_departamento", elem).on("focus", function() {
    $("#id_sc_field_departamento").trigger("focus");
  }).on("blur", function() {
    $("#id_sc_field_departamento").trigger("blur");
  });

  $(".sc-ui-autocomp-nombrecompra", elem).on("focus", function() {
   var sId = $(this).attr("id").substr(6);
   scEventControl_data[sId]["autocomp"] = true;
  }).on("blur", function() {
   var sId = $(this).attr("id").substr(6), sRow = "nombrecompra" != sId ? sId.substr(12) : "";
   if ("" == $(this).val()) {
    var hasChanged = "" != $("#id_sc_field_" + sId).val();
    $("#id_sc_field_" + sId).val("");
    if (hasChanged) {
     if ('function' == typeof do_ajax_form_empresa_event_nombrecompra_onchange) { do_ajax_form_empresa_event_nombrecompra_onchange(sRow); }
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
     url: "form_empresa.php",
     dataType: "json",
     data: {
      term: request.term,
      nmgp_opcao: "ajax_autocomp",
      nmgp_parms: "NM_ajax_opcao?#?autocomp_nombrecompra",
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
    var sId = $(this).attr("id").substr(6), sRow = 'nombrecompra' != sId ? sId.substr(12) : '';
    if ("" == $(this).val()) {
     do_ajax_form_empresa_event_nombrecompra_onchange(sRow);
    }
   },
   focus: function (event, ui) {
    var sId = $(this).attr("id").substr(6), sRow = 'nombrecompra' != sId ? sId.substr(12) : '';
    $("#id_sc_field_" + sId).val(ui.item.value);
    $(this).val(ui.item.label);
    event.preventDefault();
   },
   select: function (event, ui) {
    var sId = $(this).attr("id").substr(6), sRow = 'nombrecompra' != sId ? sId.substr(12) : '';
    $("#id_sc_field_" + sId).val(ui.item.value);
    $(this).val(ui.item.label);
    do_ajax_form_empresa_event_nombrecompra_onchange(sRow);
    event.preventDefault();
    $("#id_sc_field_" + sId).trigger("focus");
   }
  });
  $("#id_ac_nombrecompra", elem).on("focus", function() {
    $("#id_sc_field_nombrecompra").trigger("focus");
  }).on("blur", function() {
    $("#id_sc_field_nombrecompra").trigger("blur");
  });

  $(".sc-ui-autocomp-compras_consumo", elem).on("focus", function() {
   var sId = $(this).attr("id").substr(6);
   scEventControl_data[sId]["autocomp"] = true;
  }).on("blur", function() {
   var sId = $(this).attr("id").substr(6), sRow = "compras_consumo" != sId ? sId.substr(15) : "";
   if ("" == $(this).val()) {
    var hasChanged = "" != $("#id_sc_field_" + sId).val();
    $("#id_sc_field_" + sId).val("");
    if (hasChanged) {
     if ('function' == typeof do_ajax_form_empresa_event_compras_consumo_onchange) { do_ajax_form_empresa_event_compras_consumo_onchange(sRow); }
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
     url: "form_empresa.php",
     dataType: "json",
     data: {
      term: request.term,
      nmgp_opcao: "ajax_autocomp",
      nmgp_parms: "NM_ajax_opcao?#?autocomp_compras_consumo",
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
    var sId = $(this).attr("id").substr(6), sRow = 'compras_consumo' != sId ? sId.substr(15) : '';
    if ("" == $(this).val()) {
     do_ajax_form_empresa_event_compras_consumo_onchange(sRow);
    }
   },
   focus: function (event, ui) {
    var sId = $(this).attr("id").substr(6), sRow = 'compras_consumo' != sId ? sId.substr(15) : '';
    $("#id_sc_field_" + sId).val(ui.item.value);
    $(this).val(ui.item.label);
    event.preventDefault();
   },
   select: function (event, ui) {
    var sId = $(this).attr("id").substr(6), sRow = 'compras_consumo' != sId ? sId.substr(15) : '';
    $("#id_sc_field_" + sId).val(ui.item.value);
    $(this).val(ui.item.label);
    do_ajax_form_empresa_event_compras_consumo_onchange(sRow);
    event.preventDefault();
    $("#id_sc_field_" + sId).trigger("focus");
   }
  });
  $("#id_ac_compras_consumo", elem).on("focus", function() {
    $("#id_sc_field_compras_consumo").trigger("focus");
  }).on("blur", function() {
    $("#id_sc_field_compras_consumo").trigger("blur");
  });

  $(".sc-ui-autocomp-actividad_economica", elem).on("focus", function() {
   var sId = $(this).attr("id").substr(6);
   scEventControl_data[sId]["autocomp"] = true;
  }).on("blur", function() {
   var sId = $(this).attr("id").substr(6), sRow = "actividad_economica" != sId ? sId.substr(19) : "";
   if ("" == $(this).val()) {
    var hasChanged = "" != $("#id_sc_field_" + sId).val();
    $("#id_sc_field_" + sId).val("");
    if (hasChanged) {
     if ('function' == typeof do_ajax_form_empresa_event_actividad_economica_onchange) { do_ajax_form_empresa_event_actividad_economica_onchange(sRow); }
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
     url: "form_empresa.php",
     dataType: "json",
     data: {
      term: request.term,
      nmgp_opcao: "ajax_autocomp",
      nmgp_parms: "NM_ajax_opcao?#?autocomp_actividad_economica",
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
    var sId = $(this).attr("id").substr(6), sRow = 'actividad_economica' != sId ? sId.substr(19) : '';
    $("#id_sc_field_" + sId).val(ui.item.value);
    $(this).val(ui.item.label);
    event.preventDefault();
   },
   select: function (event, ui) {
    var sId = $(this).attr("id").substr(6), sRow = 'actividad_economica' != sId ? sId.substr(19) : '';
    $("#id_sc_field_" + sId).val(ui.item.value);
    $(this).val(ui.item.label);
    event.preventDefault();
    $("#id_sc_field_" + sId).trigger("focus");
   }
  });
  $("#id_ac_actividad_economica", elem).on("focus", function() {
    $("#id_sc_field_actividad_economica").trigger("focus");
  }).on("blur", function() {
    $("#id_sc_field_actividad_economica").trigger("blur");
  });
}
</script>
</HEAD>
<?php
$str_iframe_body = ('F' == $_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa']['run_iframe'] || 'R' == $_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa']['run_iframe']) ? 'margin: 2px;' : '';
 if (isset($_SESSION['nm_aba_bg_color']))
 {
     $this->Ini->cor_bg_grid = $_SESSION['nm_aba_bg_color'];
     $this->Ini->img_fun_pag = $_SESSION['nm_aba_bg_img'];
 }
if ($GLOBALS["erro_incl"] == 1)
{
    $this->nmgp_opcao = "novo";
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa']['opc_ant'] = "novo";
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa']['recarga'] = "novo";
}
if (empty($_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa']['recarga']))
{
    $opcao_botoes = $this->nmgp_opcao;
}
else
{
    $opcao_botoes = $_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa']['recarga'];
}
    $remove_margin = isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa']['dashboard_info']['remove_margin']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa']['dashboard_info']['remove_margin'] ? 'margin: 0; ' : '';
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
 include_once("form_empresa_js0.php");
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
<form  name="F1" method="post" enctype="multipart/form-data" 
               action="./" 
               target="_self">
<input type="hidden" name="nmgp_url_saida" value="">
<?php
if ('novo' == $this->nmgp_opcao || 'incluir' == $this->nmgp_opcao)
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa']['insert_validation'] = md5(time() . rand(1, 99999));
?>
<input type="hidden" name="nmgp_ins_valid" value="<?php echo $_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa']['insert_validation']; ?>">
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
<input type="hidden" name="upload_file_flag" value="">
<input type="hidden" name="upload_file_check" value="">
<input type="hidden" name="upload_file_name" value="">
<input type="hidden" name="upload_file_temp" value="">
<input type="hidden" name="upload_file_libs" value="">
<input type="hidden" name="upload_file_height" value="">
<input type="hidden" name="upload_file_width" value="">
<input type="hidden" name="upload_file_aspect" value="">
<input type="hidden" name="upload_file_type" value="">
<input type="hidden" name="logo_salva" value="<?php  echo $this->form_encode_input($this->logo) ?>">
<input type="hidden" name="_sc_force_mobile" id="sc-id-mobile-control" value="" />
<?php
$_SESSION['scriptcase']['error_span_title']['form_empresa'] = $this->Ini->Error_icon_span;
$_SESSION['scriptcase']['error_icon_title']['form_empresa'] = '' != $this->Ini->Err_ico_title ? $this->Ini->path_icones . '/' . $this->Ini->Err_ico_title : '';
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
  if (!$this->Embutida_call && (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa']['mostra_cab']) || $_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa']['mostra_cab'] != "N") && (!$_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa']['dashboard_info']['under_dashboard'] || !$_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa']['dashboard_info']['compact_mode'] || $_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa']['dashboard_info']['maximized']))
  {
?>
<tr><td>
<TABLE width="100%" style="padding: 0px; border-spacing: 0px; border-width: 0px;" cellpadding="0" cellspacing="0">
<TR align="center">
 <TD colspan="3">
     <table  style="padding: 0px; border-spacing: 0px; border-width: 0px;" width="100%" cellpadding="0" cellspacing="0">
       <tr valign="middle">
         <td align="left" ><span class="scFormHeaderFont"> <?php if ($this->nmgp_opcao == "novo") { echo "CREAR LINEA DE NEGOCIO"; } else { echo "ACTUALIZAR LINEA DE NEGOCIO"; } ?> </span></td>
         <td style="font-size: 5px">&nbsp; &nbsp; </td>
         <td align="center" ><span class="scFormHeaderFont">  </span></td>
         <td style="font-size: 5px">&nbsp; &nbsp; </td>
         <td align="right" ><span class="scFormHeaderFont"> <span id="head_mark_nomcomercial_0"><?php echo $this->nomcomercial ?></span> &nbsp;&nbsp;</span></td>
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
if (($this->Embutida_form || !$this->Embutida_call || $this->Grid_editavel || $this->Embutida_multi || ($this->Embutida_call && 'on' == $_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa']['embutida_liga_form_btn_nav'])) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa']['run_iframe'] != "F" && $_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa']['run_iframe'] != "R")
{
?>
    <table style="border-collapse: collapse; border-width: 0px; width: 100%"><tr><td class="scFormToolbar" style="padding: 0px; spacing: 0px">
    <table style="border-collapse: collapse; border-width: 0px; width: 100%">
    <tr> 
     <td nowrap align="left" valign="middle" width="33%" class="scFormToolbarPadding"> 
<?php
}
if (($this->Embutida_form || !$this->Embutida_call || $this->Grid_editavel || $this->Embutida_multi || ($this->Embutida_call && 'on' == $_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa']['embutida_liga_form_btn_nav'])) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa']['run_iframe'] != "F" && $_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa']['run_iframe'] != "R")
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
    if ('' != $this->url_webhelp) {
        $sCondStyle = '';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "bhelp", "scBtnFn_sys_format_hlp()", "scBtnFn_sys_format_hlp()", "sc_b_hlp_t", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "__NM_HINT__ (F1)", "", "", "");?>
 
<?php
        $NM_btn = true;
    }
    if (($opcao_botoes == "novo") && (isset($_SESSION['scriptcase']['nm_sc_retorno']) && !empty($_SESSION['scriptcase']['nm_sc_retorno']) && ($nm_apl_dependente != 1 || $this->nm_Start_new) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa']['run_iframe'] != "F" && $_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa']['run_iframe'] != "R") && (!$this->Embutida_call) && ((!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa']['dashboard_info']['under_dashboard']) || !$_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa']['dashboard_info']['under_dashboard']))) {
        $sCondStyle = (($this->nm_flag_saida_novo == "S" || ($this->nm_Start_new && !$this->aba_iframe)) && $this->nmgp_botoes['exit'] == "on") ? '' : 'display: none;';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "bvoltar", "scBtnFn_sys_format_sai()", "scBtnFn_sys_format_sai()", "sc_b_sai_t", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "", "sc-unique-btn-6", "", "");?>
 
<?php
        $NM_btn = true;
    }
    if (($opcao_botoes == "novo") && (!isset($_SESSION['scriptcase']['nm_sc_retorno']) || empty($_SESSION['scriptcase']['nm_sc_retorno']) || $nm_apl_dependente == 1 || $_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa']['run_iframe'] == "F" || $_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa']['run_iframe'] == "R") && (!$this->Embutida_call) && ((!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa']['dashboard_info']['under_dashboard']) || !$_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa']['dashboard_info']['under_dashboard']))) {
        $sCondStyle = ($this->nm_flag_saida_novo == "S" && $this->nmgp_botoes['exit'] == "on") ? '' : 'display: none;';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "bvoltar", "scBtnFn_sys_format_sai()", "scBtnFn_sys_format_sai()", "sc_b_sai_t", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "", "sc-unique-btn-7", "", "");?>
 
<?php
        $NM_btn = true;
    }
    if (($opcao_botoes != "novo") && (!$this->Embutida_call) && ((!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa']['dashboard_info']['under_dashboard']) || !$_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa']['dashboard_info']['under_dashboard'] || (isset($this->is_calendar_app) && $this->is_calendar_app)))) {
        $sCondStyle = (isset($_SESSION['scriptcase']['nm_sc_retorno']) && !empty($_SESSION['scriptcase']['nm_sc_retorno']) && $nm_apl_dependente != 1 && $_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa']['run_iframe'] != "F" && $_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa']['run_iframe'] != "R" && !$this->aba_iframe && $this->nmgp_botoes['exit'] == "on") ? '' : 'display: none;';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "bsair", "scBtnFn_sys_format_sai()", "scBtnFn_sys_format_sai()", "sc_b_sai_t", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "__NM_HINT__ (Alt + Q)", "sc-unique-btn-8", "", "");?>
 
<?php
        $NM_btn = true;
    }
    if (($opcao_botoes != "novo") && (!$this->Embutida_call) && ((!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa']['dashboard_info']['under_dashboard']) || !$_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa']['dashboard_info']['under_dashboard'] || (isset($this->is_calendar_app) && $this->is_calendar_app)))) {
        $sCondStyle = (!isset($_SESSION['scriptcase']['nm_sc_retorno']) || empty($_SESSION['scriptcase']['nm_sc_retorno']) || $nm_apl_dependente == 1 || $_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa']['run_iframe'] == "F" || $_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa']['run_iframe'] == "R" || $this->aba_iframe || $this->nmgp_botoes['exit'] != "on") && ($_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa']['run_iframe'] != "R" && $_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa']['run_iframe'] != "F" && $this->nmgp_botoes['exit'] == "on") && ($nm_apl_dependente == 1 && $this->nmgp_botoes['exit'] == "on") ? '' : 'display: none;';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "bvoltar", "scBtnFn_sys_format_sai()", "scBtnFn_sys_format_sai()", "sc_b_sai_t", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "", "sc-unique-btn-9", "", "");?>
 
<?php
        $NM_btn = true;
    }
    if (($opcao_botoes != "novo") && (!$this->Embutida_call) && ((!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa']['dashboard_info']['under_dashboard']) || !$_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa']['dashboard_info']['under_dashboard'] || (isset($this->is_calendar_app) && $this->is_calendar_app)))) {
        $sCondStyle = (!isset($_SESSION['scriptcase']['nm_sc_retorno']) || empty($_SESSION['scriptcase']['nm_sc_retorno']) || $nm_apl_dependente == 1 || $_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa']['run_iframe'] == "F" || $_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa']['run_iframe'] == "R" || $this->aba_iframe || $this->nmgp_botoes['exit'] != "on") && ($_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa']['run_iframe'] != "R" && $_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa']['run_iframe'] != "F" && $this->nmgp_botoes['exit'] == "on") && ($nm_apl_dependente != 1 || $this->nmgp_botoes['exit'] != "on") && ((!$this->aba_iframe || $this->is_calendar_app) && $this->nmgp_botoes['exit'] == "on") ? '' : 'display: none;';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "bsair", "scBtnFn_sys_format_sai()", "scBtnFn_sys_format_sai()", "sc_b_sai_t", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "__NM_HINT__ (Alt + Q)", "sc-unique-btn-10", "", "");?>
 
<?php
        $NM_btn = true;
    }
}
if (($this->Embutida_form || !$this->Embutida_call || $this->Grid_editavel || $this->Embutida_multi || ($this->Embutida_call && 'on' == $_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa']['embutida_liga_form_btn_nav'])) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa']['run_iframe'] != "F" && $_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa']['run_iframe'] != "R")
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
       if (!empty($_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa']['where_filter']))
       {
           $_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa']['empty_filter'] = true;
       }
  }
?>
<script type="text/javascript">
var pag_ativa = "form_empresa_form0";
</script>
<ul class="scTabLine sc-ui-page-tab-line">
<?php
    $this->tabCssClass = array(
        'form_empresa_form0' => array(
            'title' => "Datos Principales",
            'class' => empty($nmgp_num_form) || $nmgp_num_form == "form_empresa_form0" ? "scTabActive" : "scTabInactive",
        ),
        'form_empresa_form1' => array(
            'title' => "Parámetros Básicos",
            'class' => $nmgp_num_form == "form_empresa_form1" ? "scTabActive" : "scTabInactive",
        ),
        'form_empresa_form2' => array(
            'title' => "Dpto. Compras y CREE",
            'class' => $nmgp_num_form == "form_empresa_form2" ? "scTabActive" : "scTabInactive",
        ),
    );
        if (!empty($this->Ini->nm_hidden_pages)) {
                foreach ($this->Ini->nm_hidden_pages as $pageName => $pageStatus) {
                        if ('Datos Principales' == $pageName && 'off' == $pageStatus) {
                                $this->tabCssClass['form_empresa_form0']['class'] = 'scTabInactive';
                        }
                        if ('Parámetros Básicos' == $pageName && 'off' == $pageStatus) {
                                $this->tabCssClass['form_empresa_form1']['class'] = 'scTabInactive';
                        }
                        if ('Dpto. Compras y CREE' == $pageName && 'off' == $pageStatus) {
                                $this->tabCssClass['form_empresa_form2']['class'] = 'scTabInactive';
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
    $css_celula = $this->tabCssClass["form_empresa_form0"]['class'];
?>
   <li id="id_form_empresa_form0" class="<?php echo $css_celula; ?> sc-form-page">
    <a href="javascript: sc_exib_ocult_pag ('form_empresa_form0')">
     Datos Principales
    </a>
   </li>
<?php
    $css_celula = $this->tabCssClass["form_empresa_form1"]['class'];
?>
   <li id="id_form_empresa_form1" class="<?php echo $css_celula; ?> sc-form-page">
    <a href="javascript: sc_exib_ocult_pag ('form_empresa_form1')">
     Parámetros Básicos
    </a>
   </li>
<?php
    $css_celula = $this->tabCssClass["form_empresa_form2"]['class'];
?>
   <li id="id_form_empresa_form2" class="<?php echo $css_celula; ?> sc-form-page">
    <a href="javascript: sc_exib_ocult_pag ('form_empresa_form2')">
     Dpto. Compras y CREE
    </a>
   </li>
</ul>
<div style='clear:both'></div>
</td></tr> 
<tr><td style="padding: 0px">
<div id="form_empresa_form0" style='display: none; width: 1px; height: 0px; overflow: scroll'>
<?php $sc_hidden_no = 1; $sc_hidden_yes = 0; ?>
   <a name="bloco_0"></a>
   <table width="100%" height="100%" cellpadding="0" cellspacing=0><tr valign="top"><td width="100%" height="">
<div id="div_hidden_bloco_0"><!-- bloco_c -->
<?php
   if (!isset($this->nmgp_cmp_hidden['codigoempresa']))
   {
       $this->nmgp_cmp_hidden['codigoempresa'] = 'off';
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
<input type="hidden" name="logo_ul_name" id="id_sc_field_logo_ul_name" value="<?php echo $this->form_encode_input($this->logo_ul_name);?>">
<input type="hidden" name="logo_ul_type" id="id_sc_field_logo_ul_type" value="<?php echo $this->form_encode_input($this->logo_ul_type);?>">
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
   if (!isset($this->nm_new_label['id_matriz']))
   {
       $this->nm_new_label['id_matriz'] = "Empresa matriz";
   }
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $id_matriz = $this->id_matriz;
   $sStyleHidden_id_matriz = '';
   if (isset($this->nmgp_cmp_hidden['id_matriz']) && $this->nmgp_cmp_hidden['id_matriz'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['id_matriz']);
       $sStyleHidden_id_matriz = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_id_matriz = 'display: none;';
   $sStyleReadInp_id_matriz = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['id_matriz']) && $this->nmgp_cmp_readonly['id_matriz'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['id_matriz']);
       $sStyleReadLab_id_matriz = '';
       $sStyleReadInp_id_matriz = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['id_matriz']) && $this->nmgp_cmp_hidden['id_matriz'] == 'off') { $sc_hidden_yes++; ?>
<input type=hidden name="id_matriz" value="<?php echo $this->form_encode_input($this->id_matriz) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_id_matriz_line" id="hidden_field_data_id_matriz" style="<?php echo $sStyleHidden_id_matriz; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_id_matriz_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_id_matriz_label" style=""><span id="id_label_id_matriz"><?php echo $this->nm_new_label['id_matriz']; ?></span><?php if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa']['php_cmp_required']['id_matriz']) || $_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa']['php_cmp_required']['id_matriz'] == "on") { ?> <span class="scFormRequiredOdd">*</span> <?php }?></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["id_matriz"]) &&  $this->nmgp_cmp_readonly["id_matriz"] == "on") { 
 
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa']['Lookup_id_matriz']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa']['Lookup_id_matriz'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa']['Lookup_id_matriz']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa']['Lookup_id_matriz'] = array(); 
}
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa']['Lookup_id_matriz']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa']['Lookup_id_matriz'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa']['Lookup_id_matriz']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa']['Lookup_id_matriz'] = array(); 
    }

   $old_value_actividad_economica = $this->actividad_economica;
   $old_value_departamento = $this->departamento;
   $old_value_municipio = $this->municipio;
   $old_value_vigencia_coti = $this->vigencia_coti;
   $old_value_vig_fact_credito = $this->vig_fact_credito;
   $old_value_propina = $this->propina;
   $old_value_nombrecompra = $this->nombrecompra;
   $old_value_compras_consumo = $this->compras_consumo;
   $old_value_anticipo_cree = $this->anticipo_cree;
   $old_value_codigoempresa = $this->codigoempresa;
   $this->nm_tira_formatacao();


   $unformatted_value_actividad_economica = $this->actividad_economica;
   $unformatted_value_departamento = $this->departamento;
   $unformatted_value_municipio = $this->municipio;
   $unformatted_value_vigencia_coti = $this->vigencia_coti;
   $unformatted_value_vig_fact_credito = $this->vig_fact_credito;
   $unformatted_value_propina = $this->propina;
   $unformatted_value_nombrecompra = $this->nombrecompra;
   $unformatted_value_compras_consumo = $this->compras_consumo;
   $unformatted_value_anticipo_cree = $this->anticipo_cree;
   $unformatted_value_codigoempresa = $this->codigoempresa;

   $traslado_sin_exi_val_str = "''";
   if (!empty($this->traslado_sin_exi))
   {
       if (is_array($this->traslado_sin_exi))
       {
           $Tmp_array = $this->traslado_sin_exi;
       }
       else
       {
           $Tmp_array = explode(";", $this->traslado_sin_exi);
       }
       $traslado_sin_exi_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $traslado_sin_exi_val_str)
          {
             $traslado_sin_exi_val_str .= ", ";
          }
          $traslado_sin_exi_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $precio_notadebito_prov_val_str = "";
   if (!empty($this->precio_notadebito_prov))
   {
       if (is_array($this->precio_notadebito_prov))
       {
           $Tmp_array = $this->precio_notadebito_prov;
       }
       else
       {
           $Tmp_array = explode(";", $this->precio_notadebito_prov);
       }
       $precio_notadebito_prov_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $precio_notadebito_prov_val_str)
          {
             $precio_notadebito_prov_val_str .= ", ";
          }
          $precio_notadebito_prov_val_str .= $Tmp_val_cmp;
       }
   }
   $parametro_devolucion_val_str = "''";
   if (!empty($this->parametro_devolucion))
   {
       if (is_array($this->parametro_devolucion))
       {
           $Tmp_array = $this->parametro_devolucion;
       }
       else
       {
           $Tmp_array = explode(",", $this->parametro_devolucion);
       }
       $parametro_devolucion_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $parametro_devolucion_val_str)
          {
             $parametro_devolucion_val_str .= ", ";
          }
          $parametro_devolucion_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $refe_art_val_str = "''";
   if (!empty($this->refe_art))
   {
       if (is_array($this->refe_art))
       {
           $Tmp_array = $this->refe_art;
       }
       else
       {
           $Tmp_array = explode(";", $this->refe_art);
       }
       $refe_art_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $refe_art_val_str)
          {
             $refe_art_val_str .= ", ";
          }
          $refe_art_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $lista_proveedor_val_str = "";
   if (!empty($this->lista_proveedor))
   {
       if (is_array($this->lista_proveedor))
       {
           $Tmp_array = $this->lista_proveedor;
       }
       else
       {
           $Tmp_array = explode(";", $this->lista_proveedor);
       }
       $lista_proveedor_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $lista_proveedor_val_str)
          {
             $lista_proveedor_val_str .= ", ";
          }
          $lista_proveedor_val_str .= $Tmp_val_cmp;
       }
   }
   $rentabilidad_con_impuestos_val_str = "";
   if (!empty($this->rentabilidad_con_impuestos))
   {
       if (is_array($this->rentabilidad_con_impuestos))
       {
           $Tmp_array = $this->rentabilidad_con_impuestos;
       }
       else
       {
           $Tmp_array = explode(";", $this->rentabilidad_con_impuestos);
       }
       $rentabilidad_con_impuestos_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $rentabilidad_con_impuestos_val_str)
          {
             $rentabilidad_con_impuestos_val_str .= ", ";
          }
          $rentabilidad_con_impuestos_val_str .= $Tmp_val_cmp;
       }
   }
   $inv_precio_venta_unico_val_str = "";
   if (!empty($this->inv_precio_venta_unico))
   {
       if (is_array($this->inv_precio_venta_unico))
       {
           $Tmp_array = $this->inv_precio_venta_unico;
       }
       else
       {
           $Tmp_array = explode(";", $this->inv_precio_venta_unico);
       }
       $inv_precio_venta_unico_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $inv_precio_venta_unico_val_str)
          {
             $inv_precio_venta_unico_val_str .= ", ";
          }
          $inv_precio_venta_unico_val_str .= $Tmp_val_cmp;
       }
   }
   $sol_bodegasal_val_str = "";
   if (!empty($this->sol_bodegasal))
   {
       if (is_array($this->sol_bodegasal))
       {
           $Tmp_array = $this->sol_bodegasal;
       }
       else
       {
           $Tmp_array = explode(";", $this->sol_bodegasal);
       }
       $sol_bodegasal_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $sol_bodegasal_val_str)
          {
             $sol_bodegasal_val_str .= ", ";
          }
          $sol_bodegasal_val_str .= $Tmp_val_cmp;
       }
   }
   $firma_salida_val_str = "";
   if (!empty($this->firma_salida))
   {
       if (is_array($this->firma_salida))
       {
           $Tmp_array = $this->firma_salida;
       }
       else
       {
           $Tmp_array = explode(";", $this->firma_salida);
       }
       $firma_salida_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $firma_salida_val_str)
          {
             $firma_salida_val_str .= ", ";
          }
          $firma_salida_val_str .= $Tmp_val_cmp;
       }
   }
   $cont_manual_val_str = "";
   if (!empty($this->cont_manual))
   {
       if (is_array($this->cont_manual))
       {
           $Tmp_array = $this->cont_manual;
       }
       else
       {
           $Tmp_array = explode(";", $this->cont_manual);
       }
       $cont_manual_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $cont_manual_val_str)
          {
             $cont_manual_val_str .= ", ";
          }
          $cont_manual_val_str .= $Tmp_val_cmp;
       }
   }
   $nm_comando = "SELECT codigoempresa, razonsocial  FROM empresa_matriz  ORDER BY razonsocial";

   $this->actividad_economica = $old_value_actividad_economica;
   $this->departamento = $old_value_departamento;
   $this->municipio = $old_value_municipio;
   $this->vigencia_coti = $old_value_vigencia_coti;
   $this->vig_fact_credito = $old_value_vig_fact_credito;
   $this->propina = $old_value_propina;
   $this->nombrecompra = $old_value_nombrecompra;
   $this->compras_consumo = $old_value_compras_consumo;
   $this->anticipo_cree = $old_value_anticipo_cree;
   $this->codigoempresa = $old_value_codigoempresa;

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
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa']['Lookup_id_matriz'][] = $rs->fields[0];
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
   $id_matriz_look = ""; 
   $todox = str_replace("?#?@?#?", "?#?@ ?#?", trim($nmgp_def_dados)) ; 
   $todo  = explode("?@?", $todox) ; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->id_matriz_1))
          {
              foreach ($this->id_matriz_1 as $tmp_id_matriz)
              {
                  if (trim($tmp_id_matriz) === trim($cadaselect[1])) { $id_matriz_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->id_matriz) === trim($cadaselect[1])) { $id_matriz_look .= $cadaselect[0]; } 
          $x++; 
   }

?>
<input type="hidden" name="id_matriz" value="<?php echo $this->form_encode_input($id_matriz) . "\">" . $id_matriz_look . ""; ?>
<?php } else { ?>
<?php
   $todo = $this->Form_lookup_id_matriz();
   $x = 0 ; 
   $id_matriz_look = ""; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->id_matriz_1))
          {
              foreach ($this->id_matriz_1 as $tmp_id_matriz)
              {
                  if (trim($tmp_id_matriz) === trim($cadaselect[1])) { $id_matriz_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->id_matriz) === trim($cadaselect[1])) { $id_matriz_look .= $cadaselect[0]; } 
          $x++; 
   }
          if (empty($id_matriz_look))
          {
              $id_matriz_look = $this->id_matriz;
          }
   $x = 0; 
   echo "<span id=\"id_read_on_id_matriz\" class=\"css_id_matriz_line\" style=\"" .  $sStyleReadLab_id_matriz . "\">" . $this->form_format_readonly("id_matriz", $this->form_encode_input($id_matriz_look)) . "</span><span id=\"id_read_off_id_matriz\" class=\"css_read_off_id_matriz" . $this->classes_100perc_fields['span_input'] . "\" style=\"white-space: nowrap; " . $sStyleReadInp_id_matriz . "\">";
   echo " <span id=\"idAjaxSelect_id_matriz\" class=\"" . $this->classes_100perc_fields['span_select'] . "\"><select class=\"sc-js-input scFormObjectOdd css_id_matriz_obj" . $this->classes_100perc_fields['input'] . "\" style=\"\" id=\"id_sc_field_id_matriz\" name=\"id_matriz\" size=\"1\" alt=\"{type: 'select', enterTab: false}\">" ; 
   echo "\r" ; 
   $_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa']['Lookup_id_matriz'][] = ''; 
   echo "  <option value=\"\">" . str_replace("<", "&lt;"," ") . "</option>" ; 
   while (!empty($todo[$x]) && !$nm_nao_carga) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          echo "  <option value=\"$cadaselect[1]\"" ; 
          if (trim($this->id_matriz) === trim($cadaselect[1])) 
          {
              echo " selected" ; 
          }
          if (strtoupper($cadaselect[2]) == "S") 
          {
              if (empty($this->id_matriz)) 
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
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_id_matriz_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_id_matriz_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>

   <?php
    if (!isset($this->nm_new_label['actividad_economica']))
    {
        $this->nm_new_label['actividad_economica'] = "Actividad Económica";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $actividad_economica = $this->actividad_economica;
   $sStyleHidden_actividad_economica = '';
   if (isset($this->nmgp_cmp_hidden['actividad_economica']) && $this->nmgp_cmp_hidden['actividad_economica'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['actividad_economica']);
       $sStyleHidden_actividad_economica = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_actividad_economica = 'display: none;';
   $sStyleReadInp_actividad_economica = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['actividad_economica']) && $this->nmgp_cmp_readonly['actividad_economica'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['actividad_economica']);
       $sStyleReadLab_actividad_economica = '';
       $sStyleReadInp_actividad_economica = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['actividad_economica']) && $this->nmgp_cmp_hidden['actividad_economica'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="actividad_economica" value="<?php echo $this->form_encode_input($actividad_economica) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_actividad_economica_line" id="hidden_field_data_actividad_economica" style="<?php echo $sStyleHidden_actividad_economica; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_actividad_economica_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_actividad_economica_label" style=""><span id="id_label_actividad_economica"><?php echo $this->nm_new_label['actividad_economica']; ?></span><?php if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa']['php_cmp_required']['actividad_economica']) || $_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa']['php_cmp_required']['actividad_economica'] == "on") { ?> <span class="scFormRequiredOdd">*</span> <?php }?></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["actividad_economica"]) &&  $this->nmgp_cmp_readonly["actividad_economica"] == "on") { 

 ?>
<input type="hidden" name="actividad_economica" value="<?php echo $this->form_encode_input($actividad_economica) . "\">" . $actividad_economica . ""; ?>
<?php } else { ?>

<?php
$aRecData['actividad_economica'] = $this->actividad_economica;
$aLookup = array();
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa']['Lookup_actividad_economica']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa']['Lookup_actividad_economica'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa']['Lookup_actividad_economica']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa']['Lookup_actividad_economica'] = array(); 
    }

   $old_value_actividad_economica = $this->actividad_economica;
   $old_value_departamento = $this->departamento;
   $old_value_municipio = $this->municipio;
   $old_value_vigencia_coti = $this->vigencia_coti;
   $old_value_vig_fact_credito = $this->vig_fact_credito;
   $old_value_propina = $this->propina;
   $old_value_nombrecompra = $this->nombrecompra;
   $old_value_compras_consumo = $this->compras_consumo;
   $old_value_anticipo_cree = $this->anticipo_cree;
   $old_value_codigoempresa = $this->codigoempresa;
   $this->nm_tira_formatacao();

   $this->nm_clear_val("actividad_economica");

   $unformatted_value_actividad_economica = $this->actividad_economica;
   $unformatted_value_departamento = $this->departamento;
   $unformatted_value_municipio = $this->municipio;
   $unformatted_value_vigencia_coti = $this->vigencia_coti;
   $unformatted_value_vig_fact_credito = $this->vig_fact_credito;
   $unformatted_value_propina = $this->propina;
   $unformatted_value_nombrecompra = $this->nombrecompra;
   $unformatted_value_compras_consumo = $this->compras_consumo;
   $unformatted_value_anticipo_cree = $this->anticipo_cree;
   $unformatted_value_codigoempresa = $this->codigoempresa;

   $traslado_sin_exi_val_str = "''";
   if (!empty($this->traslado_sin_exi))
   {
       if (is_array($this->traslado_sin_exi))
       {
           $Tmp_array = $this->traslado_sin_exi;
       }
       else
       {
           $Tmp_array = explode(";", $this->traslado_sin_exi);
       }
       $traslado_sin_exi_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $traslado_sin_exi_val_str)
          {
             $traslado_sin_exi_val_str .= ", ";
          }
          $traslado_sin_exi_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $precio_notadebito_prov_val_str = "";
   if (!empty($this->precio_notadebito_prov))
   {
       if (is_array($this->precio_notadebito_prov))
       {
           $Tmp_array = $this->precio_notadebito_prov;
       }
       else
       {
           $Tmp_array = explode(";", $this->precio_notadebito_prov);
       }
       $precio_notadebito_prov_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $precio_notadebito_prov_val_str)
          {
             $precio_notadebito_prov_val_str .= ", ";
          }
          $precio_notadebito_prov_val_str .= $Tmp_val_cmp;
       }
   }
   $parametro_devolucion_val_str = "''";
   if (!empty($this->parametro_devolucion))
   {
       if (is_array($this->parametro_devolucion))
       {
           $Tmp_array = $this->parametro_devolucion;
       }
       else
       {
           $Tmp_array = explode(",", $this->parametro_devolucion);
       }
       $parametro_devolucion_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $parametro_devolucion_val_str)
          {
             $parametro_devolucion_val_str .= ", ";
          }
          $parametro_devolucion_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $refe_art_val_str = "''";
   if (!empty($this->refe_art))
   {
       if (is_array($this->refe_art))
       {
           $Tmp_array = $this->refe_art;
       }
       else
       {
           $Tmp_array = explode(";", $this->refe_art);
       }
       $refe_art_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $refe_art_val_str)
          {
             $refe_art_val_str .= ", ";
          }
          $refe_art_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $lista_proveedor_val_str = "";
   if (!empty($this->lista_proveedor))
   {
       if (is_array($this->lista_proveedor))
       {
           $Tmp_array = $this->lista_proveedor;
       }
       else
       {
           $Tmp_array = explode(";", $this->lista_proveedor);
       }
       $lista_proveedor_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $lista_proveedor_val_str)
          {
             $lista_proveedor_val_str .= ", ";
          }
          $lista_proveedor_val_str .= $Tmp_val_cmp;
       }
   }
   $rentabilidad_con_impuestos_val_str = "";
   if (!empty($this->rentabilidad_con_impuestos))
   {
       if (is_array($this->rentabilidad_con_impuestos))
       {
           $Tmp_array = $this->rentabilidad_con_impuestos;
       }
       else
       {
           $Tmp_array = explode(";", $this->rentabilidad_con_impuestos);
       }
       $rentabilidad_con_impuestos_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $rentabilidad_con_impuestos_val_str)
          {
             $rentabilidad_con_impuestos_val_str .= ", ";
          }
          $rentabilidad_con_impuestos_val_str .= $Tmp_val_cmp;
       }
   }
   $inv_precio_venta_unico_val_str = "";
   if (!empty($this->inv_precio_venta_unico))
   {
       if (is_array($this->inv_precio_venta_unico))
       {
           $Tmp_array = $this->inv_precio_venta_unico;
       }
       else
       {
           $Tmp_array = explode(";", $this->inv_precio_venta_unico);
       }
       $inv_precio_venta_unico_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $inv_precio_venta_unico_val_str)
          {
             $inv_precio_venta_unico_val_str .= ", ";
          }
          $inv_precio_venta_unico_val_str .= $Tmp_val_cmp;
       }
   }
   $sol_bodegasal_val_str = "";
   if (!empty($this->sol_bodegasal))
   {
       if (is_array($this->sol_bodegasal))
       {
           $Tmp_array = $this->sol_bodegasal;
       }
       else
       {
           $Tmp_array = explode(";", $this->sol_bodegasal);
       }
       $sol_bodegasal_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $sol_bodegasal_val_str)
          {
             $sol_bodegasal_val_str .= ", ";
          }
          $sol_bodegasal_val_str .= $Tmp_val_cmp;
       }
   }
   $firma_salida_val_str = "";
   if (!empty($this->firma_salida))
   {
       if (is_array($this->firma_salida))
       {
           $Tmp_array = $this->firma_salida;
       }
       else
       {
           $Tmp_array = explode(";", $this->firma_salida);
       }
       $firma_salida_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $firma_salida_val_str)
          {
             $firma_salida_val_str .= ", ";
          }
          $firma_salida_val_str .= $Tmp_val_cmp;
       }
   }
   $cont_manual_val_str = "";
   if (!empty($this->cont_manual))
   {
       if (is_array($this->cont_manual))
       {
           $Tmp_array = $this->cont_manual;
       }
       else
       {
           $Tmp_array = explode(";", $this->cont_manual);
       }
       $cont_manual_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $cont_manual_val_str)
          {
             $cont_manual_val_str .= ", ";
          }
          $cont_manual_val_str .= $Tmp_val_cmp;
       }
   }
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_sybase))
   {
       $nm_comando = "SELECT idactividad, codigo_ciiu + ' ' + descripcion_ciiu FROM actividad_economica WHERE idactividad = " . substr($this->Db->qstr($this->actividad_economica), 1, -1) . " ORDER BY codigo_ciiu, descripcion_ciiu";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mysql))
   {
       $nm_comando = "SELECT idactividad, concat(codigo_ciiu,' ', descripcion_ciiu) FROM actividad_economica WHERE idactividad = " . substr($this->Db->qstr($this->actividad_economica), 1, -1) . " ORDER BY codigo_ciiu, descripcion_ciiu";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))
   {
       $nm_comando = "SELECT idactividad, codigo_ciiu&' '&descripcion_ciiu FROM actividad_economica WHERE idactividad = " . substr($this->Db->qstr($this->actividad_economica), 1, -1) . " ORDER BY codigo_ciiu, descripcion_ciiu";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_postgres))
   {
       $nm_comando = "SELECT idactividad, codigo_ciiu||' '||descripcion_ciiu FROM actividad_economica WHERE idactividad = " . substr($this->Db->qstr($this->actividad_economica), 1, -1) . " ORDER BY codigo_ciiu, descripcion_ciiu";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
   {
       $nm_comando = "SELECT idactividad, codigo_ciiu + ' ' + descripcion_ciiu FROM actividad_economica WHERE idactividad = " . substr($this->Db->qstr($this->actividad_economica), 1, -1) . " ORDER BY codigo_ciiu, descripcion_ciiu";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_db2))
   {
       $nm_comando = "SELECT idactividad, codigo_ciiu||' '||descripcion_ciiu FROM actividad_economica WHERE idactividad = " . substr($this->Db->qstr($this->actividad_economica), 1, -1) . " ORDER BY codigo_ciiu, descripcion_ciiu";
   }
   else
   {
       $nm_comando = "SELECT idactividad, codigo_ciiu||' '||descripcion_ciiu FROM actividad_economica WHERE idactividad = " . substr($this->Db->qstr($this->actividad_economica), 1, -1) . " ORDER BY codigo_ciiu, descripcion_ciiu";
   }

   $this->actividad_economica = $old_value_actividad_economica;
   $this->departamento = $old_value_departamento;
   $this->municipio = $old_value_municipio;
   $this->vigencia_coti = $old_value_vigencia_coti;
   $this->vig_fact_credito = $old_value_vig_fact_credito;
   $this->propina = $old_value_propina;
   $this->nombrecompra = $old_value_nombrecompra;
   $this->compras_consumo = $old_value_compras_consumo;
   $this->anticipo_cree = $old_value_anticipo_cree;
   $this->codigoempresa = $old_value_codigoempresa;

   if ('' != $this->actividad_economica && '' != $this->actividad_economica && '' != $this->actividad_economica && '' != $this->actividad_economica && '' != $this->actividad_economica && '' != $this->actividad_economica && '' != $this->actividad_economica)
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
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa']['Lookup_actividad_economica'][] = $rs->fields[0];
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
$sAutocompValue = (isset($aLookup[0][$unformatted_value_actividad_economica])) ? $aLookup[0][$unformatted_value_actividad_economica] : $this->actividad_economica;
$actividad_economica_look = (isset($aLookup[0][$unformatted_value_actividad_economica])) ? $aLookup[0][$unformatted_value_actividad_economica] : $this->actividad_economica;
?>
<span id="id_read_on_actividad_economica" class="sc-ui-readonly-actividad_economica css_actividad_economica_line" style="<?php echo $sStyleReadLab_actividad_economica; ?>"><?php echo $this->form_format_readonly("actividad_economica", str_replace("<", "&lt;", $actividad_economica_look)); ?></span><span id="id_read_off_actividad_economica" class="css_read_off_actividad_economica<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_actividad_economica; ?>">
 <input class="sc-js-input scFormObjectOdd css_actividad_economica_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="display: none;" id="id_sc_field_actividad_economica" type=text name="actividad_economica" value="<?php echo $this->form_encode_input($actividad_economica) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=11"; } ?> style="display: none" alt="{datatype: 'integer', maxLength: 11, thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['actividad_economica']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['actividad_economica']['symbol_fmt']; ?>, allowNegative: false, onlyNegative: false, negativePos: <?php echo (4 == $this->field_config['actividad_economica']['format_neg'] ? "'suffix'" : "'prefix'") ?>, alignment: 'left', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" >
<?php
$aRecData['actividad_economica'] = $this->actividad_economica;
$aLookup = array();
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa']['Lookup_actividad_economica']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa']['Lookup_actividad_economica'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa']['Lookup_actividad_economica']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa']['Lookup_actividad_economica'] = array(); 
    }

   $old_value_actividad_economica = $this->actividad_economica;
   $old_value_departamento = $this->departamento;
   $old_value_municipio = $this->municipio;
   $old_value_vigencia_coti = $this->vigencia_coti;
   $old_value_vig_fact_credito = $this->vig_fact_credito;
   $old_value_propina = $this->propina;
   $old_value_nombrecompra = $this->nombrecompra;
   $old_value_compras_consumo = $this->compras_consumo;
   $old_value_anticipo_cree = $this->anticipo_cree;
   $old_value_codigoempresa = $this->codigoempresa;
   $this->nm_tira_formatacao();

   $this->nm_clear_val("actividad_economica");

   $unformatted_value_actividad_economica = $this->actividad_economica;
   $unformatted_value_departamento = $this->departamento;
   $unformatted_value_municipio = $this->municipio;
   $unformatted_value_vigencia_coti = $this->vigencia_coti;
   $unformatted_value_vig_fact_credito = $this->vig_fact_credito;
   $unformatted_value_propina = $this->propina;
   $unformatted_value_nombrecompra = $this->nombrecompra;
   $unformatted_value_compras_consumo = $this->compras_consumo;
   $unformatted_value_anticipo_cree = $this->anticipo_cree;
   $unformatted_value_codigoempresa = $this->codigoempresa;

   $traslado_sin_exi_val_str = "''";
   if (!empty($this->traslado_sin_exi))
   {
       if (is_array($this->traslado_sin_exi))
       {
           $Tmp_array = $this->traslado_sin_exi;
       }
       else
       {
           $Tmp_array = explode(";", $this->traslado_sin_exi);
       }
       $traslado_sin_exi_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $traslado_sin_exi_val_str)
          {
             $traslado_sin_exi_val_str .= ", ";
          }
          $traslado_sin_exi_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $precio_notadebito_prov_val_str = "";
   if (!empty($this->precio_notadebito_prov))
   {
       if (is_array($this->precio_notadebito_prov))
       {
           $Tmp_array = $this->precio_notadebito_prov;
       }
       else
       {
           $Tmp_array = explode(";", $this->precio_notadebito_prov);
       }
       $precio_notadebito_prov_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $precio_notadebito_prov_val_str)
          {
             $precio_notadebito_prov_val_str .= ", ";
          }
          $precio_notadebito_prov_val_str .= $Tmp_val_cmp;
       }
   }
   $parametro_devolucion_val_str = "''";
   if (!empty($this->parametro_devolucion))
   {
       if (is_array($this->parametro_devolucion))
       {
           $Tmp_array = $this->parametro_devolucion;
       }
       else
       {
           $Tmp_array = explode(",", $this->parametro_devolucion);
       }
       $parametro_devolucion_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $parametro_devolucion_val_str)
          {
             $parametro_devolucion_val_str .= ", ";
          }
          $parametro_devolucion_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $refe_art_val_str = "''";
   if (!empty($this->refe_art))
   {
       if (is_array($this->refe_art))
       {
           $Tmp_array = $this->refe_art;
       }
       else
       {
           $Tmp_array = explode(";", $this->refe_art);
       }
       $refe_art_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $refe_art_val_str)
          {
             $refe_art_val_str .= ", ";
          }
          $refe_art_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $lista_proveedor_val_str = "";
   if (!empty($this->lista_proveedor))
   {
       if (is_array($this->lista_proveedor))
       {
           $Tmp_array = $this->lista_proveedor;
       }
       else
       {
           $Tmp_array = explode(";", $this->lista_proveedor);
       }
       $lista_proveedor_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $lista_proveedor_val_str)
          {
             $lista_proveedor_val_str .= ", ";
          }
          $lista_proveedor_val_str .= $Tmp_val_cmp;
       }
   }
   $rentabilidad_con_impuestos_val_str = "";
   if (!empty($this->rentabilidad_con_impuestos))
   {
       if (is_array($this->rentabilidad_con_impuestos))
       {
           $Tmp_array = $this->rentabilidad_con_impuestos;
       }
       else
       {
           $Tmp_array = explode(";", $this->rentabilidad_con_impuestos);
       }
       $rentabilidad_con_impuestos_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $rentabilidad_con_impuestos_val_str)
          {
             $rentabilidad_con_impuestos_val_str .= ", ";
          }
          $rentabilidad_con_impuestos_val_str .= $Tmp_val_cmp;
       }
   }
   $inv_precio_venta_unico_val_str = "";
   if (!empty($this->inv_precio_venta_unico))
   {
       if (is_array($this->inv_precio_venta_unico))
       {
           $Tmp_array = $this->inv_precio_venta_unico;
       }
       else
       {
           $Tmp_array = explode(";", $this->inv_precio_venta_unico);
       }
       $inv_precio_venta_unico_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $inv_precio_venta_unico_val_str)
          {
             $inv_precio_venta_unico_val_str .= ", ";
          }
          $inv_precio_venta_unico_val_str .= $Tmp_val_cmp;
       }
   }
   $sol_bodegasal_val_str = "";
   if (!empty($this->sol_bodegasal))
   {
       if (is_array($this->sol_bodegasal))
       {
           $Tmp_array = $this->sol_bodegasal;
       }
       else
       {
           $Tmp_array = explode(";", $this->sol_bodegasal);
       }
       $sol_bodegasal_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $sol_bodegasal_val_str)
          {
             $sol_bodegasal_val_str .= ", ";
          }
          $sol_bodegasal_val_str .= $Tmp_val_cmp;
       }
   }
   $firma_salida_val_str = "";
   if (!empty($this->firma_salida))
   {
       if (is_array($this->firma_salida))
       {
           $Tmp_array = $this->firma_salida;
       }
       else
       {
           $Tmp_array = explode(";", $this->firma_salida);
       }
       $firma_salida_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $firma_salida_val_str)
          {
             $firma_salida_val_str .= ", ";
          }
          $firma_salida_val_str .= $Tmp_val_cmp;
       }
   }
   $cont_manual_val_str = "";
   if (!empty($this->cont_manual))
   {
       if (is_array($this->cont_manual))
       {
           $Tmp_array = $this->cont_manual;
       }
       else
       {
           $Tmp_array = explode(";", $this->cont_manual);
       }
       $cont_manual_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $cont_manual_val_str)
          {
             $cont_manual_val_str .= ", ";
          }
          $cont_manual_val_str .= $Tmp_val_cmp;
       }
   }
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_sybase))
   {
       $nm_comando = "SELECT idactividad, codigo_ciiu + ' ' + descripcion_ciiu FROM actividad_economica WHERE idactividad = " . substr($this->Db->qstr($this->actividad_economica), 1, -1) . " ORDER BY codigo_ciiu, descripcion_ciiu";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mysql))
   {
       $nm_comando = "SELECT idactividad, concat(codigo_ciiu,' ', descripcion_ciiu) FROM actividad_economica WHERE idactividad = " . substr($this->Db->qstr($this->actividad_economica), 1, -1) . " ORDER BY codigo_ciiu, descripcion_ciiu";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))
   {
       $nm_comando = "SELECT idactividad, codigo_ciiu&' '&descripcion_ciiu FROM actividad_economica WHERE idactividad = " . substr($this->Db->qstr($this->actividad_economica), 1, -1) . " ORDER BY codigo_ciiu, descripcion_ciiu";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_postgres))
   {
       $nm_comando = "SELECT idactividad, codigo_ciiu||' '||descripcion_ciiu FROM actividad_economica WHERE idactividad = " . substr($this->Db->qstr($this->actividad_economica), 1, -1) . " ORDER BY codigo_ciiu, descripcion_ciiu";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
   {
       $nm_comando = "SELECT idactividad, codigo_ciiu + ' ' + descripcion_ciiu FROM actividad_economica WHERE idactividad = " . substr($this->Db->qstr($this->actividad_economica), 1, -1) . " ORDER BY codigo_ciiu, descripcion_ciiu";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_db2))
   {
       $nm_comando = "SELECT idactividad, codigo_ciiu||' '||descripcion_ciiu FROM actividad_economica WHERE idactividad = " . substr($this->Db->qstr($this->actividad_economica), 1, -1) . " ORDER BY codigo_ciiu, descripcion_ciiu";
   }
   else
   {
       $nm_comando = "SELECT idactividad, codigo_ciiu||' '||descripcion_ciiu FROM actividad_economica WHERE idactividad = " . substr($this->Db->qstr($this->actividad_economica), 1, -1) . " ORDER BY codigo_ciiu, descripcion_ciiu";
   }

   $this->actividad_economica = $old_value_actividad_economica;
   $this->departamento = $old_value_departamento;
   $this->municipio = $old_value_municipio;
   $this->vigencia_coti = $old_value_vigencia_coti;
   $this->vig_fact_credito = $old_value_vig_fact_credito;
   $this->propina = $old_value_propina;
   $this->nombrecompra = $old_value_nombrecompra;
   $this->compras_consumo = $old_value_compras_consumo;
   $this->anticipo_cree = $old_value_anticipo_cree;
   $this->codigoempresa = $old_value_codigoempresa;

   if ('' != $this->actividad_economica && '' != $this->actividad_economica && '' != $this->actividad_economica && '' != $this->actividad_economica && '' != $this->actividad_economica && '' != $this->actividad_economica && '' != $this->actividad_economica)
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
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa']['Lookup_actividad_economica'][] = $rs->fields[0];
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
$sAutocompValue = (isset($aLookup[0][$unformatted_value_actividad_economica])) ? $aLookup[0][$unformatted_value_actividad_economica] : '';
$actividad_economica_look = (isset($aLookup[0][$unformatted_value_actividad_economica])) ? $aLookup[0][$unformatted_value_actividad_economica] : '';
?>
<input type="text" id="id_ac_actividad_economica" name="actividad_economica_autocomp" class="scFormObjectOdd sc-ui-autocomp-actividad_economica css_actividad_economica_obj<?php echo $this->classes_100perc_fields['input'] ?>" size="45" value="<?php echo $sAutocompValue; ?>" alt="{datatype: 'integer', maxLength: 11, thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['actividad_economica']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['actividad_economica']['symbol_fmt']; ?>, allowNegative: false, onlyNegative: false, negativePos: <?php echo (4 == $this->field_config['actividad_economica']['format_neg'] ? "'suffix'" : "'prefix'") ?>, alignment: 'left', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}"  />
<?php
   if (isset($this->Ini->sc_lig_md5["form_actividad_economica"]) && $this->Ini->sc_lig_md5["form_actividad_economica"] == "S") {
       $Parms_Lig  = "nm_evt_ret_edit*scindo_ajax_form_empresa_lkpedt_refresh_actividad_economica*scoutnmgp_url_saida*scin*scoutsc_redir_atualiz*scinok*scout";
       $Md5_Lig    = "@SC_par@" . $this->form_encode_input($this->Ini->sc_page) . "@SC_par@form_empresa@SC_par@" . md5($Parms_Lig);
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa']['Lig_Md5'][md5($Parms_Lig)] = $Parms_Lig;
   } else {
       $Md5_Lig  = "nm_evt_ret_edit*scindo_ajax_form_empresa_lkpedt_refresh_actividad_economica*scoutnmgp_url_saida*scin*scoutsc_redir_atualiz*scinok*scout";
   }
?>
<?php if (!$this->Ini->Export_img_zip) { ?><?php echo nmButtonOutput($this->arr_buttons, "bform_lookuplink", "nm_submit_cap('" . $this->Ini->link_form_actividad_economica_edit. "', '" . $Md5_Lig . "')", "nm_submit_cap('" . $this->Ini->link_form_actividad_economica_edit. "', '" . $Md5_Lig . "')", "fldedt_actividad_economica", "", "", "", "", "", "", $this->Ini->path_botoes, "", "", "", "", "");?>
<?php } ?></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_actividad_economica_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_actividad_economica_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php $sStyleHidden_id_matriz_dumb = ('' == $sStyleHidden_id_matriz) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_id_matriz_dumb" style="<?php echo $sStyleHidden_id_matriz_dumb; ?>"></TD>
<?php $sStyleHidden_actividad_economica_dumb = ('' == $sStyleHidden_actividad_economica) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_actividad_economica_dumb" style="<?php echo $sStyleHidden_actividad_economica_dumb; ?>"></TD>
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['razonsocial']))
    {
        $this->nm_new_label['razonsocial'] = "Razón Social";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $razonsocial = $this->razonsocial;
   $sStyleHidden_razonsocial = '';
   if (isset($this->nmgp_cmp_hidden['razonsocial']) && $this->nmgp_cmp_hidden['razonsocial'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['razonsocial']);
       $sStyleHidden_razonsocial = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_razonsocial = 'display: none;';
   $sStyleReadInp_razonsocial = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['razonsocial']) && $this->nmgp_cmp_readonly['razonsocial'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['razonsocial']);
       $sStyleReadLab_razonsocial = '';
       $sStyleReadInp_razonsocial = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['razonsocial']) && $this->nmgp_cmp_hidden['razonsocial'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="razonsocial" value="<?php echo $this->form_encode_input($razonsocial) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_razonsocial_line" id="hidden_field_data_razonsocial" style="<?php echo $sStyleHidden_razonsocial; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_razonsocial_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_razonsocial_label" style=""><span id="id_label_razonsocial"><?php echo $this->nm_new_label['razonsocial']; ?></span><?php if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa']['php_cmp_required']['razonsocial']) || $_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa']['php_cmp_required']['razonsocial'] == "on") { ?> <span class="scFormRequiredOdd">*</span> <?php }?></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["razonsocial"]) &&  $this->nmgp_cmp_readonly["razonsocial"] == "on") { 

 ?>
<input type="hidden" name="razonsocial" value="<?php echo $this->form_encode_input($razonsocial) . "\">" . $razonsocial . ""; ?>
<?php } else { ?>
<span id="id_read_on_razonsocial" class="sc-ui-readonly-razonsocial css_razonsocial_line" style="<?php echo $sStyleReadLab_razonsocial; ?>"><?php echo $this->form_format_readonly("razonsocial", $this->form_encode_input($this->razonsocial)); ?></span><span id="id_read_off_razonsocial" class="css_read_off_razonsocial<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_razonsocial; ?>">
 <input class="sc-js-input scFormObjectOdd css_razonsocial_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_razonsocial" type=text name="razonsocial" value="<?php echo $this->form_encode_input($razonsocial) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=40"; } ?> maxlength=100 alt="{datatype: 'text', maxLength: 100, allowedChars: '<?php echo $this->allowedCharsCharset("") ?>', lettersCase: '', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_razonsocial_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_razonsocial_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>

   <?php
    if (!isset($this->nm_new_label['nomcomercial']))
    {
        $this->nm_new_label['nomcomercial'] = "Nombre Comercial";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $nomcomercial = $this->nomcomercial;
   $sStyleHidden_nomcomercial = '';
   if (isset($this->nmgp_cmp_hidden['nomcomercial']) && $this->nmgp_cmp_hidden['nomcomercial'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['nomcomercial']);
       $sStyleHidden_nomcomercial = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_nomcomercial = 'display: none;';
   $sStyleReadInp_nomcomercial = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['nomcomercial']) && $this->nmgp_cmp_readonly['nomcomercial'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['nomcomercial']);
       $sStyleReadLab_nomcomercial = '';
       $sStyleReadInp_nomcomercial = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['nomcomercial']) && $this->nmgp_cmp_hidden['nomcomercial'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="nomcomercial" value="<?php echo $this->form_encode_input($nomcomercial) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_nomcomercial_line" id="hidden_field_data_nomcomercial" style="<?php echo $sStyleHidden_nomcomercial; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_nomcomercial_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_nomcomercial_label" style=""><span id="id_label_nomcomercial"><?php echo $this->nm_new_label['nomcomercial']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["nomcomercial"]) &&  $this->nmgp_cmp_readonly["nomcomercial"] == "on") { 

 ?>
<input type="hidden" name="nomcomercial" value="<?php echo $this->form_encode_input($nomcomercial) . "\">" . $nomcomercial . ""; ?>
<?php } else { ?>
<span id="id_read_on_nomcomercial" class="sc-ui-readonly-nomcomercial css_nomcomercial_line" style="<?php echo $sStyleReadLab_nomcomercial; ?>"><?php echo $this->form_format_readonly("nomcomercial", $this->form_encode_input($this->nomcomercial)); ?></span><span id="id_read_off_nomcomercial" class="css_read_off_nomcomercial<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_nomcomercial; ?>">
 <input class="sc-js-input scFormObjectOdd css_nomcomercial_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_nomcomercial" type=text name="nomcomercial" value="<?php echo $this->form_encode_input($nomcomercial) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=40"; } ?> maxlength=40 alt="{datatype: 'text', maxLength: 40, allowedChars: '<?php echo $this->allowedCharsCharset("") ?>', lettersCase: '', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_nomcomercial_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_nomcomercial_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php $sStyleHidden_razonsocial_dumb = ('' == $sStyleHidden_razonsocial) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_razonsocial_dumb" style="<?php echo $sStyleHidden_razonsocial_dumb; ?>"></TD>
<?php $sStyleHidden_nomcomercial_dumb = ('' == $sStyleHidden_nomcomercial) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_nomcomercial_dumb" style="<?php echo $sStyleHidden_nomcomercial_dumb; ?>"></TD>
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['direccion']))
    {
        $this->nm_new_label['direccion'] = "Dirección";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $direccion = $this->direccion;
   $sStyleHidden_direccion = '';
   if (isset($this->nmgp_cmp_hidden['direccion']) && $this->nmgp_cmp_hidden['direccion'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['direccion']);
       $sStyleHidden_direccion = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_direccion = 'display: none;';
   $sStyleReadInp_direccion = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['direccion']) && $this->nmgp_cmp_readonly['direccion'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['direccion']);
       $sStyleReadLab_direccion = '';
       $sStyleReadInp_direccion = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['direccion']) && $this->nmgp_cmp_hidden['direccion'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="direccion" value="<?php echo $this->form_encode_input($direccion) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_direccion_line" id="hidden_field_data_direccion" style="<?php echo $sStyleHidden_direccion; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_direccion_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_direccion_label" style=""><span id="id_label_direccion"><?php echo $this->nm_new_label['direccion']; ?></span><?php if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa']['php_cmp_required']['direccion']) || $_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa']['php_cmp_required']['direccion'] == "on") { ?> <span class="scFormRequiredOdd">*</span> <?php }?></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["direccion"]) &&  $this->nmgp_cmp_readonly["direccion"] == "on") { 

 ?>
<input type="hidden" name="direccion" value="<?php echo $this->form_encode_input($direccion) . "\">" . $direccion . ""; ?>
<?php } else { ?>
<span id="id_read_on_direccion" class="sc-ui-readonly-direccion css_direccion_line" style="<?php echo $sStyleReadLab_direccion; ?>"><?php echo $this->form_format_readonly("direccion", $this->form_encode_input($this->direccion)); ?></span><span id="id_read_off_direccion" class="css_read_off_direccion<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_direccion; ?>">
 <input class="sc-js-input scFormObjectOdd css_direccion_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_direccion" type=text name="direccion" value="<?php echo $this->form_encode_input($direccion) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=40"; } ?> maxlength=40 alt="{datatype: 'text', maxLength: 40, allowedChars: '<?php echo $this->allowedCharsCharset("") ?>', lettersCase: '', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_direccion_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_direccion_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>

   <?php
    if (!isset($this->nm_new_label['telempresa']))
    {
        $this->nm_new_label['telempresa'] = "Teléfono";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $telempresa = $this->telempresa;
   $sStyleHidden_telempresa = '';
   if (isset($this->nmgp_cmp_hidden['telempresa']) && $this->nmgp_cmp_hidden['telempresa'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['telempresa']);
       $sStyleHidden_telempresa = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_telempresa = 'display: none;';
   $sStyleReadInp_telempresa = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['telempresa']) && $this->nmgp_cmp_readonly['telempresa'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['telempresa']);
       $sStyleReadLab_telempresa = '';
       $sStyleReadInp_telempresa = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['telempresa']) && $this->nmgp_cmp_hidden['telempresa'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="telempresa" value="<?php echo $this->form_encode_input($telempresa) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_telempresa_line" id="hidden_field_data_telempresa" style="<?php echo $sStyleHidden_telempresa; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_telempresa_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_telempresa_label" style=""><span id="id_label_telempresa"><?php echo $this->nm_new_label['telempresa']; ?></span><?php if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa']['php_cmp_required']['telempresa']) || $_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa']['php_cmp_required']['telempresa'] == "on") { ?> <span class="scFormRequiredOdd">*</span> <?php }?></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["telempresa"]) &&  $this->nmgp_cmp_readonly["telempresa"] == "on") { 

 ?>
<input type="hidden" name="telempresa" value="<?php echo $this->form_encode_input($telempresa) . "\">" . $telempresa . ""; ?>
<?php } else { ?>
<span id="id_read_on_telempresa" class="sc-ui-readonly-telempresa css_telempresa_line" style="<?php echo $sStyleReadLab_telempresa; ?>"><?php echo $this->form_format_readonly("telempresa", $this->form_encode_input($this->telempresa)); ?></span><span id="id_read_off_telempresa" class="css_read_off_telempresa<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_telempresa; ?>">
 <input class="sc-js-input scFormObjectOdd css_telempresa_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_telempresa" type=text name="telempresa" value="<?php echo $this->form_encode_input($telempresa) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=10"; } ?> maxlength=12 alt="{datatype: 'text', maxLength: 12, allowedChars: '<?php echo $this->allowedCharsCharset("0123456789") ?>', lettersCase: '', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_telempresa_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_telempresa_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php $sStyleHidden_direccion_dumb = ('' == $sStyleHidden_direccion) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_direccion_dumb" style="<?php echo $sStyleHidden_direccion_dumb; ?>"></TD>
<?php $sStyleHidden_telempresa_dumb = ('' == $sStyleHidden_telempresa) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_telempresa_dumb" style="<?php echo $sStyleHidden_telempresa_dumb; ?>"></TD>
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['movil']))
    {
        $this->nm_new_label['movil'] = "Móvil";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $movil = $this->movil;
   $sStyleHidden_movil = '';
   if (isset($this->nmgp_cmp_hidden['movil']) && $this->nmgp_cmp_hidden['movil'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['movil']);
       $sStyleHidden_movil = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_movil = 'display: none;';
   $sStyleReadInp_movil = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['movil']) && $this->nmgp_cmp_readonly['movil'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['movil']);
       $sStyleReadLab_movil = '';
       $sStyleReadInp_movil = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['movil']) && $this->nmgp_cmp_hidden['movil'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="movil" value="<?php echo $this->form_encode_input($movil) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_movil_line" id="hidden_field_data_movil" style="<?php echo $sStyleHidden_movil; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_movil_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_movil_label" style=""><span id="id_label_movil"><?php echo $this->nm_new_label['movil']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["movil"]) &&  $this->nmgp_cmp_readonly["movil"] == "on") { 

 ?>
<input type="hidden" name="movil" value="<?php echo $this->form_encode_input($movil) . "\">" . $movil . ""; ?>
<?php } else { ?>
<span id="id_read_on_movil" class="sc-ui-readonly-movil css_movil_line" style="<?php echo $sStyleReadLab_movil; ?>"><?php echo $this->form_format_readonly("movil", $this->form_encode_input($this->movil)); ?></span><span id="id_read_off_movil" class="css_read_off_movil<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_movil; ?>">
 <input class="sc-js-input scFormObjectOdd css_movil_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_movil" type=text name="movil" value="<?php echo $this->form_encode_input($movil) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=15"; } ?> maxlength=15 alt="{datatype: 'text', maxLength: 15, allowedChars: '<?php echo $this->allowedCharsCharset("") ?>', lettersCase: '', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_movil_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_movil_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>

   <?php
    if (!isset($this->nm_new_label['replegal']))
    {
        $this->nm_new_label['replegal'] = "Responsable";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $replegal = $this->replegal;
   $sStyleHidden_replegal = '';
   if (isset($this->nmgp_cmp_hidden['replegal']) && $this->nmgp_cmp_hidden['replegal'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['replegal']);
       $sStyleHidden_replegal = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_replegal = 'display: none;';
   $sStyleReadInp_replegal = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['replegal']) && $this->nmgp_cmp_readonly['replegal'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['replegal']);
       $sStyleReadLab_replegal = '';
       $sStyleReadInp_replegal = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['replegal']) && $this->nmgp_cmp_hidden['replegal'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="replegal" value="<?php echo $this->form_encode_input($replegal) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_replegal_line" id="hidden_field_data_replegal" style="<?php echo $sStyleHidden_replegal; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_replegal_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_replegal_label" style=""><span id="id_label_replegal"><?php echo $this->nm_new_label['replegal']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["replegal"]) &&  $this->nmgp_cmp_readonly["replegal"] == "on") { 

 ?>
<input type="hidden" name="replegal" value="<?php echo $this->form_encode_input($replegal) . "\">" . $replegal . ""; ?>
<?php } else { ?>
<span id="id_read_on_replegal" class="sc-ui-readonly-replegal css_replegal_line" style="<?php echo $sStyleReadLab_replegal; ?>"><?php echo $this->form_format_readonly("replegal", $this->form_encode_input($this->replegal)); ?></span><span id="id_read_off_replegal" class="css_read_off_replegal<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_replegal; ?>">
 <input class="sc-js-input scFormObjectOdd css_replegal_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_replegal" type=text name="replegal" value="<?php echo $this->form_encode_input($replegal) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=40"; } ?> maxlength=255 alt="{datatype: 'text', maxLength: 255, allowedChars: '<?php echo $this->allowedCharsCharset("") ?>', lettersCase: 'upper', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_replegal_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_replegal_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php $sStyleHidden_movil_dumb = ('' == $sStyleHidden_movil) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_movil_dumb" style="<?php echo $sStyleHidden_movil_dumb; ?>"></TD>
<?php $sStyleHidden_replegal_dumb = ('' == $sStyleHidden_replegal) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_replegal_dumb" style="<?php echo $sStyleHidden_replegal_dumb; ?>"></TD>
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['correo']))
    {
        $this->nm_new_label['correo'] = "E-mail";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $correo = $this->correo;
   $sStyleHidden_correo = '';
   if (isset($this->nmgp_cmp_hidden['correo']) && $this->nmgp_cmp_hidden['correo'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['correo']);
       $sStyleHidden_correo = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_correo = 'display: none;';
   $sStyleReadInp_correo = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['correo']) && $this->nmgp_cmp_readonly['correo'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['correo']);
       $sStyleReadLab_correo = '';
       $sStyleReadInp_correo = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['correo']) && $this->nmgp_cmp_hidden['correo'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="correo" value="<?php echo $this->form_encode_input($correo) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_correo_line" id="hidden_field_data_correo" style="<?php echo $sStyleHidden_correo; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_correo_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_correo_label" style=""><span id="id_label_correo"><?php echo $this->nm_new_label['correo']; ?></span><?php if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa']['php_cmp_required']['correo']) || $_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa']['php_cmp_required']['correo'] == "on") { ?> <span class="scFormRequiredOdd">*</span> <?php }?></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["correo"]) &&  $this->nmgp_cmp_readonly["correo"] == "on") { 

 ?>
<input type="hidden" name="correo" value="<?php echo $this->form_encode_input($correo) . "\">" . $correo . ""; ?>
<?php } else { ?>
<span id="id_read_on_correo" class="sc-ui-readonly-correo css_correo_line" style="<?php echo $sStyleReadLab_correo; ?>"><?php echo $this->form_format_readonly("correo", $this->form_encode_input($this->correo)); ?></span><span id="id_read_off_correo" class="css_read_off_correo<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_correo; ?>">
 <input class="sc-js-input scFormObjectOdd css_correo_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_correo" type=text name="correo" value="<?php echo $this->form_encode_input($correo) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=30"; } ?> maxlength=50 alt="{enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" >&nbsp;<?php if ($this->nmgp_opcao != "novo"){ ?><?php echo nmButtonOutput($this->arr_buttons, "bemail", "if (document.F1.correo.value != '') {window.open('mailto:' + document.F1.correo.value); }", "if (document.F1.correo.value != '') {window.open('mailto:' + document.F1.correo.value); }", "correo_mail", "", "", "", "", "", "", $this->Ini->path_botoes, "", "", "", "", "");?>
<?php } ?>
</span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_correo_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_correo_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>

   <?php
    if (!isset($this->nm_new_label['pagina']))
    {
        $this->nm_new_label['pagina'] = "Pagina";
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

    <TD class="scFormDataOdd css_pagina_line" id="hidden_field_data_pagina" style="<?php echo $sStyleHidden_pagina; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_pagina_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_pagina_label" style=""><span id="id_label_pagina"><?php echo $this->nm_new_label['pagina']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["pagina"]) &&  $this->nmgp_cmp_readonly["pagina"] == "on") { 

 ?>
<input type="hidden" name="pagina" value="<?php echo $this->form_encode_input($pagina) . "\">" . $pagina . ""; ?>
<?php } else { ?>
<span id="id_read_on_pagina" class="sc-ui-readonly-pagina css_pagina_line" style="<?php echo $sStyleReadLab_pagina; ?>"><?php echo $this->form_format_readonly("pagina", $this->form_encode_input($this->pagina)); ?></span><span id="id_read_off_pagina" class="css_read_off_pagina<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_pagina; ?>">
 <input class="sc-js-input scFormObjectOdd css_pagina_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_pagina" type=text name="pagina" value="<?php echo $this->form_encode_input($pagina) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=40"; } ?> maxlength=50 alt="{enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" >&nbsp;<?php echo nmButtonOutput($this->arr_buttons, "blink", "window.open(nm_link_url(document.F1.pagina.value), '_blank')", "window.open(nm_link_url(document.F1.pagina.value), '_blank')", "pagina_url", "", "", "", "", "", "", $this->Ini->path_botoes, "", "", "", "", "");?>

</span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_pagina_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_pagina_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php $sStyleHidden_correo_dumb = ('' == $sStyleHidden_correo) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_correo_dumb" style="<?php echo $sStyleHidden_correo_dumb; ?>"></TD>
<?php $sStyleHidden_pagina_dumb = ('' == $sStyleHidden_pagina) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_pagina_dumb" style="<?php echo $sStyleHidden_pagina_dumb; ?>"></TD>
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['departamento']))
    {
        $this->nm_new_label['departamento'] = "Departamento";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $departamento = $this->departamento;
   $sStyleHidden_departamento = '';
   if (isset($this->nmgp_cmp_hidden['departamento']) && $this->nmgp_cmp_hidden['departamento'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['departamento']);
       $sStyleHidden_departamento = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_departamento = 'display: none;';
   $sStyleReadInp_departamento = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['departamento']) && $this->nmgp_cmp_readonly['departamento'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['departamento']);
       $sStyleReadLab_departamento = '';
       $sStyleReadInp_departamento = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['departamento']) && $this->nmgp_cmp_hidden['departamento'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="departamento" value="<?php echo $this->form_encode_input($departamento) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_departamento_line" id="hidden_field_data_departamento" style="<?php echo $sStyleHidden_departamento; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_departamento_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_departamento_label" style=""><span id="id_label_departamento"><?php echo $this->nm_new_label['departamento']; ?></span><?php if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa']['php_cmp_required']['departamento']) || $_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa']['php_cmp_required']['departamento'] == "on") { ?> <span class="scFormRequiredOdd">*</span> <?php }?></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["departamento"]) &&  $this->nmgp_cmp_readonly["departamento"] == "on") { 

 ?>
<input type="hidden" name="departamento" value="<?php echo $this->form_encode_input($departamento) . "\">" . $departamento . ""; ?>
<?php } else { ?>

<?php
$aRecData['departamento'] = $this->departamento;
$aLookup = array();
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa']['Lookup_departamento']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa']['Lookup_departamento'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa']['Lookup_departamento']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa']['Lookup_departamento'] = array(); 
    }

   $old_value_actividad_economica = $this->actividad_economica;
   $old_value_departamento = $this->departamento;
   $old_value_municipio = $this->municipio;
   $old_value_vigencia_coti = $this->vigencia_coti;
   $old_value_vig_fact_credito = $this->vig_fact_credito;
   $old_value_propina = $this->propina;
   $old_value_nombrecompra = $this->nombrecompra;
   $old_value_compras_consumo = $this->compras_consumo;
   $old_value_anticipo_cree = $this->anticipo_cree;
   $old_value_codigoempresa = $this->codigoempresa;
   $this->nm_tira_formatacao();

   $this->nm_clear_val("departamento");

   $unformatted_value_actividad_economica = $this->actividad_economica;
   $unformatted_value_departamento = $this->departamento;
   $unformatted_value_municipio = $this->municipio;
   $unformatted_value_vigencia_coti = $this->vigencia_coti;
   $unformatted_value_vig_fact_credito = $this->vig_fact_credito;
   $unformatted_value_propina = $this->propina;
   $unformatted_value_nombrecompra = $this->nombrecompra;
   $unformatted_value_compras_consumo = $this->compras_consumo;
   $unformatted_value_anticipo_cree = $this->anticipo_cree;
   $unformatted_value_codigoempresa = $this->codigoempresa;

   $traslado_sin_exi_val_str = "''";
   if (!empty($this->traslado_sin_exi))
   {
       if (is_array($this->traslado_sin_exi))
       {
           $Tmp_array = $this->traslado_sin_exi;
       }
       else
       {
           $Tmp_array = explode(";", $this->traslado_sin_exi);
       }
       $traslado_sin_exi_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $traslado_sin_exi_val_str)
          {
             $traslado_sin_exi_val_str .= ", ";
          }
          $traslado_sin_exi_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $precio_notadebito_prov_val_str = "";
   if (!empty($this->precio_notadebito_prov))
   {
       if (is_array($this->precio_notadebito_prov))
       {
           $Tmp_array = $this->precio_notadebito_prov;
       }
       else
       {
           $Tmp_array = explode(";", $this->precio_notadebito_prov);
       }
       $precio_notadebito_prov_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $precio_notadebito_prov_val_str)
          {
             $precio_notadebito_prov_val_str .= ", ";
          }
          $precio_notadebito_prov_val_str .= $Tmp_val_cmp;
       }
   }
   $parametro_devolucion_val_str = "''";
   if (!empty($this->parametro_devolucion))
   {
       if (is_array($this->parametro_devolucion))
       {
           $Tmp_array = $this->parametro_devolucion;
       }
       else
       {
           $Tmp_array = explode(",", $this->parametro_devolucion);
       }
       $parametro_devolucion_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $parametro_devolucion_val_str)
          {
             $parametro_devolucion_val_str .= ", ";
          }
          $parametro_devolucion_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $refe_art_val_str = "''";
   if (!empty($this->refe_art))
   {
       if (is_array($this->refe_art))
       {
           $Tmp_array = $this->refe_art;
       }
       else
       {
           $Tmp_array = explode(";", $this->refe_art);
       }
       $refe_art_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $refe_art_val_str)
          {
             $refe_art_val_str .= ", ";
          }
          $refe_art_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $lista_proveedor_val_str = "";
   if (!empty($this->lista_proveedor))
   {
       if (is_array($this->lista_proveedor))
       {
           $Tmp_array = $this->lista_proveedor;
       }
       else
       {
           $Tmp_array = explode(";", $this->lista_proveedor);
       }
       $lista_proveedor_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $lista_proveedor_val_str)
          {
             $lista_proveedor_val_str .= ", ";
          }
          $lista_proveedor_val_str .= $Tmp_val_cmp;
       }
   }
   $rentabilidad_con_impuestos_val_str = "";
   if (!empty($this->rentabilidad_con_impuestos))
   {
       if (is_array($this->rentabilidad_con_impuestos))
       {
           $Tmp_array = $this->rentabilidad_con_impuestos;
       }
       else
       {
           $Tmp_array = explode(";", $this->rentabilidad_con_impuestos);
       }
       $rentabilidad_con_impuestos_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $rentabilidad_con_impuestos_val_str)
          {
             $rentabilidad_con_impuestos_val_str .= ", ";
          }
          $rentabilidad_con_impuestos_val_str .= $Tmp_val_cmp;
       }
   }
   $inv_precio_venta_unico_val_str = "";
   if (!empty($this->inv_precio_venta_unico))
   {
       if (is_array($this->inv_precio_venta_unico))
       {
           $Tmp_array = $this->inv_precio_venta_unico;
       }
       else
       {
           $Tmp_array = explode(";", $this->inv_precio_venta_unico);
       }
       $inv_precio_venta_unico_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $inv_precio_venta_unico_val_str)
          {
             $inv_precio_venta_unico_val_str .= ", ";
          }
          $inv_precio_venta_unico_val_str .= $Tmp_val_cmp;
       }
   }
   $sol_bodegasal_val_str = "";
   if (!empty($this->sol_bodegasal))
   {
       if (is_array($this->sol_bodegasal))
       {
           $Tmp_array = $this->sol_bodegasal;
       }
       else
       {
           $Tmp_array = explode(";", $this->sol_bodegasal);
       }
       $sol_bodegasal_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $sol_bodegasal_val_str)
          {
             $sol_bodegasal_val_str .= ", ";
          }
          $sol_bodegasal_val_str .= $Tmp_val_cmp;
       }
   }
   $firma_salida_val_str = "";
   if (!empty($this->firma_salida))
   {
       if (is_array($this->firma_salida))
       {
           $Tmp_array = $this->firma_salida;
       }
       else
       {
           $Tmp_array = explode(";", $this->firma_salida);
       }
       $firma_salida_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $firma_salida_val_str)
          {
             $firma_salida_val_str .= ", ";
          }
          $firma_salida_val_str .= $Tmp_val_cmp;
       }
   }
   $cont_manual_val_str = "";
   if (!empty($this->cont_manual))
   {
       if (is_array($this->cont_manual))
       {
           $Tmp_array = $this->cont_manual;
       }
       else
       {
           $Tmp_array = explode(";", $this->cont_manual);
       }
       $cont_manual_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $cont_manual_val_str)
          {
             $cont_manual_val_str .= ", ";
          }
          $cont_manual_val_str .= $Tmp_val_cmp;
       }
   }
   $nm_comando = "SELECT iddepartamento, nombre FROM departamento WHERE iddepartamento = '" . substr($this->Db->qstr($this->departamento), 1, -1) . "' ORDER BY nombre";

   $this->actividad_economica = $old_value_actividad_economica;
   $this->departamento = $old_value_departamento;
   $this->municipio = $old_value_municipio;
   $this->vigencia_coti = $old_value_vigencia_coti;
   $this->vig_fact_credito = $old_value_vig_fact_credito;
   $this->propina = $old_value_propina;
   $this->nombrecompra = $old_value_nombrecompra;
   $this->compras_consumo = $old_value_compras_consumo;
   $this->anticipo_cree = $old_value_anticipo_cree;
   $this->codigoempresa = $old_value_codigoempresa;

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
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa']['Lookup_departamento'][] = $rs->fields[0];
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
$sAutocompValue = (isset($aLookup[0][$unformatted_value_departamento])) ? $aLookup[0][$unformatted_value_departamento] : $this->departamento;
$departamento_look = (isset($aLookup[0][$unformatted_value_departamento])) ? $aLookup[0][$unformatted_value_departamento] : $this->departamento;
?>
<span id="id_read_on_departamento" class="sc-ui-readonly-departamento css_departamento_line" style="<?php echo $sStyleReadLab_departamento; ?>"><?php echo $this->form_format_readonly("departamento", str_replace("<", "&lt;", $departamento_look)); ?></span><span id="id_read_off_departamento" class="css_read_off_departamento<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_departamento; ?>">
 <input class="sc-js-input scFormObjectOdd css_departamento_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="display: none;" id="id_sc_field_departamento" type=text name="departamento" value="<?php echo $this->form_encode_input($departamento) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=40"; } ?> style="display: none" alt="{datatype: 'integer', maxLength: 40, thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['departamento']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['departamento']['symbol_fmt']; ?>, allowNegative: false, onlyNegative: false, negativePos: <?php echo (4 == $this->field_config['departamento']['format_neg'] ? "'suffix'" : "'prefix'") ?>, enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" >
<?php
$aRecData['departamento'] = $this->departamento;
$aLookup = array();
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa']['Lookup_departamento']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa']['Lookup_departamento'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa']['Lookup_departamento']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa']['Lookup_departamento'] = array(); 
    }

   $old_value_actividad_economica = $this->actividad_economica;
   $old_value_departamento = $this->departamento;
   $old_value_municipio = $this->municipio;
   $old_value_vigencia_coti = $this->vigencia_coti;
   $old_value_vig_fact_credito = $this->vig_fact_credito;
   $old_value_propina = $this->propina;
   $old_value_nombrecompra = $this->nombrecompra;
   $old_value_compras_consumo = $this->compras_consumo;
   $old_value_anticipo_cree = $this->anticipo_cree;
   $old_value_codigoempresa = $this->codigoempresa;
   $this->nm_tira_formatacao();

   $this->nm_clear_val("departamento");

   $unformatted_value_actividad_economica = $this->actividad_economica;
   $unformatted_value_departamento = $this->departamento;
   $unformatted_value_municipio = $this->municipio;
   $unformatted_value_vigencia_coti = $this->vigencia_coti;
   $unformatted_value_vig_fact_credito = $this->vig_fact_credito;
   $unformatted_value_propina = $this->propina;
   $unformatted_value_nombrecompra = $this->nombrecompra;
   $unformatted_value_compras_consumo = $this->compras_consumo;
   $unformatted_value_anticipo_cree = $this->anticipo_cree;
   $unformatted_value_codigoempresa = $this->codigoempresa;

   $traslado_sin_exi_val_str = "''";
   if (!empty($this->traslado_sin_exi))
   {
       if (is_array($this->traslado_sin_exi))
       {
           $Tmp_array = $this->traslado_sin_exi;
       }
       else
       {
           $Tmp_array = explode(";", $this->traslado_sin_exi);
       }
       $traslado_sin_exi_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $traslado_sin_exi_val_str)
          {
             $traslado_sin_exi_val_str .= ", ";
          }
          $traslado_sin_exi_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $precio_notadebito_prov_val_str = "";
   if (!empty($this->precio_notadebito_prov))
   {
       if (is_array($this->precio_notadebito_prov))
       {
           $Tmp_array = $this->precio_notadebito_prov;
       }
       else
       {
           $Tmp_array = explode(";", $this->precio_notadebito_prov);
       }
       $precio_notadebito_prov_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $precio_notadebito_prov_val_str)
          {
             $precio_notadebito_prov_val_str .= ", ";
          }
          $precio_notadebito_prov_val_str .= $Tmp_val_cmp;
       }
   }
   $parametro_devolucion_val_str = "''";
   if (!empty($this->parametro_devolucion))
   {
       if (is_array($this->parametro_devolucion))
       {
           $Tmp_array = $this->parametro_devolucion;
       }
       else
       {
           $Tmp_array = explode(",", $this->parametro_devolucion);
       }
       $parametro_devolucion_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $parametro_devolucion_val_str)
          {
             $parametro_devolucion_val_str .= ", ";
          }
          $parametro_devolucion_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $refe_art_val_str = "''";
   if (!empty($this->refe_art))
   {
       if (is_array($this->refe_art))
       {
           $Tmp_array = $this->refe_art;
       }
       else
       {
           $Tmp_array = explode(";", $this->refe_art);
       }
       $refe_art_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $refe_art_val_str)
          {
             $refe_art_val_str .= ", ";
          }
          $refe_art_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $lista_proveedor_val_str = "";
   if (!empty($this->lista_proveedor))
   {
       if (is_array($this->lista_proveedor))
       {
           $Tmp_array = $this->lista_proveedor;
       }
       else
       {
           $Tmp_array = explode(";", $this->lista_proveedor);
       }
       $lista_proveedor_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $lista_proveedor_val_str)
          {
             $lista_proveedor_val_str .= ", ";
          }
          $lista_proveedor_val_str .= $Tmp_val_cmp;
       }
   }
   $rentabilidad_con_impuestos_val_str = "";
   if (!empty($this->rentabilidad_con_impuestos))
   {
       if (is_array($this->rentabilidad_con_impuestos))
       {
           $Tmp_array = $this->rentabilidad_con_impuestos;
       }
       else
       {
           $Tmp_array = explode(";", $this->rentabilidad_con_impuestos);
       }
       $rentabilidad_con_impuestos_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $rentabilidad_con_impuestos_val_str)
          {
             $rentabilidad_con_impuestos_val_str .= ", ";
          }
          $rentabilidad_con_impuestos_val_str .= $Tmp_val_cmp;
       }
   }
   $inv_precio_venta_unico_val_str = "";
   if (!empty($this->inv_precio_venta_unico))
   {
       if (is_array($this->inv_precio_venta_unico))
       {
           $Tmp_array = $this->inv_precio_venta_unico;
       }
       else
       {
           $Tmp_array = explode(";", $this->inv_precio_venta_unico);
       }
       $inv_precio_venta_unico_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $inv_precio_venta_unico_val_str)
          {
             $inv_precio_venta_unico_val_str .= ", ";
          }
          $inv_precio_venta_unico_val_str .= $Tmp_val_cmp;
       }
   }
   $sol_bodegasal_val_str = "";
   if (!empty($this->sol_bodegasal))
   {
       if (is_array($this->sol_bodegasal))
       {
           $Tmp_array = $this->sol_bodegasal;
       }
       else
       {
           $Tmp_array = explode(";", $this->sol_bodegasal);
       }
       $sol_bodegasal_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $sol_bodegasal_val_str)
          {
             $sol_bodegasal_val_str .= ", ";
          }
          $sol_bodegasal_val_str .= $Tmp_val_cmp;
       }
   }
   $firma_salida_val_str = "";
   if (!empty($this->firma_salida))
   {
       if (is_array($this->firma_salida))
       {
           $Tmp_array = $this->firma_salida;
       }
       else
       {
           $Tmp_array = explode(";", $this->firma_salida);
       }
       $firma_salida_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $firma_salida_val_str)
          {
             $firma_salida_val_str .= ", ";
          }
          $firma_salida_val_str .= $Tmp_val_cmp;
       }
   }
   $cont_manual_val_str = "";
   if (!empty($this->cont_manual))
   {
       if (is_array($this->cont_manual))
       {
           $Tmp_array = $this->cont_manual;
       }
       else
       {
           $Tmp_array = explode(";", $this->cont_manual);
       }
       $cont_manual_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $cont_manual_val_str)
          {
             $cont_manual_val_str .= ", ";
          }
          $cont_manual_val_str .= $Tmp_val_cmp;
       }
   }
   $nm_comando = "SELECT iddepartamento, nombre FROM departamento WHERE iddepartamento = '" . substr($this->Db->qstr($this->departamento), 1, -1) . "' ORDER BY nombre";

   $this->actividad_economica = $old_value_actividad_economica;
   $this->departamento = $old_value_departamento;
   $this->municipio = $old_value_municipio;
   $this->vigencia_coti = $old_value_vigencia_coti;
   $this->vig_fact_credito = $old_value_vig_fact_credito;
   $this->propina = $old_value_propina;
   $this->nombrecompra = $old_value_nombrecompra;
   $this->compras_consumo = $old_value_compras_consumo;
   $this->anticipo_cree = $old_value_anticipo_cree;
   $this->codigoempresa = $old_value_codigoempresa;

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
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa']['Lookup_departamento'][] = $rs->fields[0];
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
$sAutocompValue = (isset($aLookup[0][$unformatted_value_departamento])) ? $aLookup[0][$unformatted_value_departamento] : '';
$departamento_look = (isset($aLookup[0][$unformatted_value_departamento])) ? $aLookup[0][$unformatted_value_departamento] : '';
?>
<input type="text" id="id_ac_departamento" name="departamento_autocomp" class="scFormObjectOdd sc-ui-autocomp-departamento css_departamento_obj<?php echo $this->classes_100perc_fields['input'] ?>" size="30" value="<?php echo $sAutocompValue; ?>" alt="{datatype: 'integer', maxLength: 40, thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['departamento']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['departamento']['symbol_fmt']; ?>, allowNegative: false, onlyNegative: false, negativePos: <?php echo (4 == $this->field_config['departamento']['format_neg'] ? "'suffix'" : "'prefix'") ?>, enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}"  /></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_departamento_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_departamento_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>

   <?php
    if (!isset($this->nm_new_label['municipio']))
    {
        $this->nm_new_label['municipio'] = "Municipio";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $municipio = $this->municipio;
   $sStyleHidden_municipio = '';
   if (isset($this->nmgp_cmp_hidden['municipio']) && $this->nmgp_cmp_hidden['municipio'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['municipio']);
       $sStyleHidden_municipio = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_municipio = 'display: none;';
   $sStyleReadInp_municipio = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['municipio']) && $this->nmgp_cmp_readonly['municipio'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['municipio']);
       $sStyleReadLab_municipio = '';
       $sStyleReadInp_municipio = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['municipio']) && $this->nmgp_cmp_hidden['municipio'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="municipio" value="<?php echo $this->form_encode_input($municipio) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_municipio_line" id="hidden_field_data_municipio" style="<?php echo $sStyleHidden_municipio; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_municipio_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_municipio_label" style=""><span id="id_label_municipio"><?php echo $this->nm_new_label['municipio']; ?></span><?php if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa']['php_cmp_required']['municipio']) || $_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa']['php_cmp_required']['municipio'] == "on") { ?> <span class="scFormRequiredOdd">*</span> <?php }?></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["municipio"]) &&  $this->nmgp_cmp_readonly["municipio"] == "on") { 

 ?>
<input type="hidden" name="municipio" value="<?php echo $this->form_encode_input($municipio) . "\">" . $municipio . ""; ?>
<?php } else { ?>

<?php
$aRecData['municipio'] = $this->municipio;
$aLookup = array();
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa']['Lookup_municipio']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa']['Lookup_municipio'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa']['Lookup_municipio']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa']['Lookup_municipio'] = array(); 
    }

   $old_value_actividad_economica = $this->actividad_economica;
   $old_value_departamento = $this->departamento;
   $old_value_municipio = $this->municipio;
   $old_value_vigencia_coti = $this->vigencia_coti;
   $old_value_vig_fact_credito = $this->vig_fact_credito;
   $old_value_propina = $this->propina;
   $old_value_nombrecompra = $this->nombrecompra;
   $old_value_compras_consumo = $this->compras_consumo;
   $old_value_anticipo_cree = $this->anticipo_cree;
   $old_value_codigoempresa = $this->codigoempresa;
   $this->nm_tira_formatacao();

   $this->nm_clear_val("municipio");

   $unformatted_value_actividad_economica = $this->actividad_economica;
   $unformatted_value_departamento = $this->departamento;
   $unformatted_value_municipio = $this->municipio;
   $unformatted_value_vigencia_coti = $this->vigencia_coti;
   $unformatted_value_vig_fact_credito = $this->vig_fact_credito;
   $unformatted_value_propina = $this->propina;
   $unformatted_value_nombrecompra = $this->nombrecompra;
   $unformatted_value_compras_consumo = $this->compras_consumo;
   $unformatted_value_anticipo_cree = $this->anticipo_cree;
   $unformatted_value_codigoempresa = $this->codigoempresa;

   $nm_comando = "SELECT idmunicipios, nombremunicipio FROM municipio WHERE (iddepartamento='$this->departamento') AND idmunicipios = '" . substr($this->Db->qstr($this->municipio), 1, -1) . "' ORDER BY nombremunicipio";

   $this->actividad_economica = $old_value_actividad_economica;
   $this->departamento = $old_value_departamento;
   $this->municipio = $old_value_municipio;
   $this->vigencia_coti = $old_value_vigencia_coti;
   $this->vig_fact_credito = $old_value_vig_fact_credito;
   $this->propina = $old_value_propina;
   $this->nombrecompra = $old_value_nombrecompra;
   $this->compras_consumo = $old_value_compras_consumo;
   $this->anticipo_cree = $old_value_anticipo_cree;
   $this->codigoempresa = $old_value_codigoempresa;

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
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa']['Lookup_municipio'][] = $rs->fields[0];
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
$sAutocompValue = (isset($aLookup[0][$unformatted_value_municipio])) ? $aLookup[0][$unformatted_value_municipio] : $this->municipio;
$municipio_look = (isset($aLookup[0][$unformatted_value_municipio])) ? $aLookup[0][$unformatted_value_municipio] : $this->municipio;
?>
<span id="id_read_on_municipio" class="sc-ui-readonly-municipio css_municipio_line" style="<?php echo $sStyleReadLab_municipio; ?>"><?php echo $this->form_format_readonly("municipio", str_replace("<", "&lt;", $municipio_look)); ?></span><span id="id_read_off_municipio" class="css_read_off_municipio<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_municipio; ?>">
 <input class="sc-js-input scFormObjectOdd css_municipio_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="display: none;" id="id_sc_field_municipio" type=text name="municipio" value="<?php echo $this->form_encode_input($municipio) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=40"; } ?> style="display: none" alt="{datatype: 'integer', maxLength: 40, thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['municipio']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['municipio']['symbol_fmt']; ?>, allowNegative: false, onlyNegative: false, negativePos: <?php echo (4 == $this->field_config['municipio']['format_neg'] ? "'suffix'" : "'prefix'") ?>, enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" >
<?php
$aRecData['municipio'] = $this->municipio;
$aLookup = array();
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa']['Lookup_municipio']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa']['Lookup_municipio'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa']['Lookup_municipio']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa']['Lookup_municipio'] = array(); 
    }

   $old_value_actividad_economica = $this->actividad_economica;
   $old_value_departamento = $this->departamento;
   $old_value_municipio = $this->municipio;
   $old_value_vigencia_coti = $this->vigencia_coti;
   $old_value_vig_fact_credito = $this->vig_fact_credito;
   $old_value_propina = $this->propina;
   $old_value_nombrecompra = $this->nombrecompra;
   $old_value_compras_consumo = $this->compras_consumo;
   $old_value_anticipo_cree = $this->anticipo_cree;
   $old_value_codigoempresa = $this->codigoempresa;
   $this->nm_tira_formatacao();

   $this->nm_clear_val("municipio");

   $unformatted_value_actividad_economica = $this->actividad_economica;
   $unformatted_value_departamento = $this->departamento;
   $unformatted_value_municipio = $this->municipio;
   $unformatted_value_vigencia_coti = $this->vigencia_coti;
   $unformatted_value_vig_fact_credito = $this->vig_fact_credito;
   $unformatted_value_propina = $this->propina;
   $unformatted_value_nombrecompra = $this->nombrecompra;
   $unformatted_value_compras_consumo = $this->compras_consumo;
   $unformatted_value_anticipo_cree = $this->anticipo_cree;
   $unformatted_value_codigoempresa = $this->codigoempresa;

   $nm_comando = "SELECT idmunicipios, nombremunicipio FROM municipio WHERE (iddepartamento='$this->departamento') AND idmunicipios = '" . substr($this->Db->qstr($this->municipio), 1, -1) . "' ORDER BY nombremunicipio";

   $this->actividad_economica = $old_value_actividad_economica;
   $this->departamento = $old_value_departamento;
   $this->municipio = $old_value_municipio;
   $this->vigencia_coti = $old_value_vigencia_coti;
   $this->vig_fact_credito = $old_value_vig_fact_credito;
   $this->propina = $old_value_propina;
   $this->nombrecompra = $old_value_nombrecompra;
   $this->compras_consumo = $old_value_compras_consumo;
   $this->anticipo_cree = $old_value_anticipo_cree;
   $this->codigoempresa = $old_value_codigoempresa;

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
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa']['Lookup_municipio'][] = $rs->fields[0];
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
$sAutocompValue = (isset($aLookup[0][$unformatted_value_municipio])) ? $aLookup[0][$unformatted_value_municipio] : '';
$municipio_look = (isset($aLookup[0][$unformatted_value_municipio])) ? $aLookup[0][$unformatted_value_municipio] : '';
?>
<input type="text" id="id_ac_municipio" name="municipio_autocomp" class="scFormObjectOdd sc-ui-autocomp-municipio css_municipio_obj<?php echo $this->classes_100perc_fields['input'] ?>" size="30" value="<?php echo $sAutocompValue; ?>" alt="{datatype: 'integer', maxLength: 40, thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['municipio']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['municipio']['symbol_fmt']; ?>, allowNegative: false, onlyNegative: false, negativePos: <?php echo (4 == $this->field_config['municipio']['format_neg'] ? "'suffix'" : "'prefix'") ?>, enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}"  /></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_municipio_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_municipio_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 






<?php $sStyleHidden_departamento_dumb = ('' == $sStyleHidden_departamento) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_departamento_dumb" style="<?php echo $sStyleHidden_departamento_dumb; ?>"></TD>
<?php $sStyleHidden_municipio_dumb = ('' == $sStyleHidden_municipio) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_municipio_dumb" style="<?php echo $sStyleHidden_municipio_dumb; ?>"></TD>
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

    <TD class="scFormDataOdd css_prefijo_line" id="hidden_field_data_prefijo" style="<?php echo $sStyleHidden_prefijo; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_prefijo_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_prefijo_label" style=""><span id="id_label_prefijo"><?php echo $this->nm_new_label['prefijo']; ?></span><?php if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa']['php_cmp_required']['prefijo']) || $_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa']['php_cmp_required']['prefijo'] == "on") { ?> <span class="scFormRequiredOdd">*</span> <?php }?></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["prefijo"]) &&  $this->nmgp_cmp_readonly["prefijo"] == "on") { 

 ?>
<input type="hidden" name="prefijo" value="<?php echo $this->form_encode_input($prefijo) . "\">" . $prefijo . ""; ?>
<?php } else { ?>
<span id="id_read_on_prefijo" class="sc-ui-readonly-prefijo css_prefijo_line" style="<?php echo $sStyleReadLab_prefijo; ?>"><?php echo $this->form_format_readonly("prefijo", $this->form_encode_input($this->prefijo)); ?></span><span id="id_read_off_prefijo" class="css_read_off_prefijo<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_prefijo; ?>">
 <input class="sc-js-input scFormObjectOdd css_prefijo_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_prefijo" type=text name="prefijo" value="<?php echo $this->form_encode_input($prefijo) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=2"; } ?> maxlength=2 alt="{datatype: 'text', maxLength: 2, allowedChars: '<?php echo $this->allowedCharsCharset("abcdefghijklmnopqrstuvwxyz") ?>', lettersCase: 'upper', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
<span class="scFormPopupBubble" style="display: inline-block"><span class="scFormPopupTrigger"><?php echo nmButtonOutput($this->arr_buttons, "bfieldhelp", "return false;", "return false;", "", "", "", "", "", "", "", $this->Ini->path_botoes, "", "", "", "", "");?>
</span><table class="scFormPopup"><tbody><?php
if (isset($_SESSION['scriptcase']['reg_conf']['html_dir']) && $_SESSION['scriptcase']['reg_conf']['html_dir'] == " DIR='RTL'") {
?>
<tr><td class="scFormPopupTopRight scFormPopupCorner"></td><td class="scFormPopupTop"></td><td class="scFormPopupTopLeft scFormPopupCorner"></td></tr><tr><td class="scFormPopupRight"></td><td class="scFormPopupContent">Campo  de 2 caracteres Alfabéticos, el cual se colocara de prefijo en los códigos maestros. Ejemplo:<br />
TA de la Empresa TerApps.<br />
Los códigos de las ordenes de compra se le antepondrá el prefijo TA Ejm.<br />
TA-OC-001.<br />
<br />
</td><td class="scFormPopupLeft"></td></tr><tr><td class="scFormPopupBottomRight scFormPopupCorner"></td><td class="scFormPopupBottom"><img src="<?php echo $this->Ini->path_icones . '/' . $this->Ini->Bubble_tail; ?>" /></td><td class="scFormPopupBottomLeft scFormPopupCorner"></td></tr><?php
} else {
?>
<tr><td class="scFormPopupTopLeft scFormPopupCorner"></td><td class="scFormPopupTop"></td><td class="scFormPopupTopRight scFormPopupCorner"></td></tr><tr><td class="scFormPopupLeft"></td><td class="scFormPopupContent">Campo  de 2 caracteres Alfabéticos, el cual se colocara de prefijo en los códigos maestros. Ejemplo:<br />
TA de la Empresa TerApps.<br />
Los códigos de las ordenes de compra se le antepondrá el prefijo TA Ejm.<br />
TA-OC-001.<br />
<br />
</td><td class="scFormPopupRight"></td></tr><tr><td class="scFormPopupBottomLeft scFormPopupCorner"></td><td class="scFormPopupBottom"><img src="<?php echo $this->Ini->path_icones . '/' . $this->Ini->Bubble_tail; ?>" /></td><td class="scFormPopupBottomRight scFormPopupCorner"></td></tr><?php
}
?>
</tbody></table></span></td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_prefijo_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_prefijo_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>

    <TD class="scFormDataOdd" colspan="2" >&nbsp;</TD>




<?php if ($sc_hidden_yes > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } ?>
<?php $sStyleHidden_prefijo_dumb = ('' == $sStyleHidden_prefijo) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_prefijo_dumb" style="<?php echo $sStyleHidden_prefijo_dumb; ?>"></TD>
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
       <TD align="" valign="" class="scFormBlockFont"><?php if ('' != $this->Ini->Block_img_exp && '' != $this->Ini->Block_img_col && !$this->Ini->Export_img_zip) { echo "<table style=\"border-collapse: collapse; height: 100%; width: 100%\"><tr><td style=\"vertical-align: middle; border-width: 0px; padding: 0px 2px 0px 0px\"><img id=\"SC_blk_pdf2\" src=\"" . $this->Ini->path_icones . "/" . $this->Ini->Block_img_col . "\" style=\"border: 0px; float: left\" class=\"sc-ui-block-control\"></td><td style=\"border-width: 0px; padding: 0px; width: 100%;\" class=\"scFormBlockAlign\">"; } ?>LOGO<?php if ('' != $this->Ini->Block_img_exp && '' != $this->Ini->Block_img_col && !$this->Ini->Export_img_zip) { echo "</td></tr></table>"; } ?></TD>
       
      </TR>
     </TABLE>
    </TD>




   </tr>
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['logo']))
    {
        $this->nm_new_label['logo'] = "Logo";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $logo = $this->logo;
   $sStyleHidden_logo = '';
   if (isset($this->nmgp_cmp_hidden['logo']) && $this->nmgp_cmp_hidden['logo'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['logo']);
       $sStyleHidden_logo = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_logo = 'display: none;';
   $sStyleReadInp_logo = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['logo']) && $this->nmgp_cmp_readonly['logo'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['logo']);
       $sStyleReadLab_logo = '';
       $sStyleReadInp_logo = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['logo']) && $this->nmgp_cmp_hidden['logo'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="logo" value="<?php echo $this->form_encode_input($logo) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_logo_line" id="hidden_field_data_logo" style="<?php echo $sStyleHidden_logo; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_logo_line" style="vertical-align: top;padding: 0px">
 <?php $this->NM_ajax_info['varList'][] = array("var_ajax_img_logo" => $out1_logo); ?><script>var var_ajax_img_logo = '<?php echo $out1_logo; ?>';</script><?php if (!empty($out_logo)){ echo "<a  href=\"javascript:nm_mostra_img(var_ajax_img_logo, '" . $this->nmgp_return_img['logo'][0] . "', '" . $this->nmgp_return_img['logo'][1] . "')\"><img id=\"id_ajax_img_logo\" border=\"0\" src=\"$out_logo\"></a> &nbsp;" . "<span id=\"txt_ajax_img_logo\" style=\"display: none\">" . $this->form_format_readonly("logo", $logo) . "</span>"; if (!empty($logo)){ echo "<br>";} } else { echo "<img id=\"id_ajax_img_logo\" border=\"0\" style=\"display: none\"> &nbsp;<span id=\"txt_ajax_img_logo\"></span><br />"; } ?>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["logo"]) &&  $this->nmgp_cmp_readonly["logo"] == "on") { 

 ?>
<img id=\"logo_img_uploading\" style=\"display: none\" border=\"0\" src=\"" . $this->Ini->path_icones . "/scriptcase__NM__ajax_load.gif\" align=\"absmiddle\" /><input type="hidden" name="logo" value="<?php echo $this->form_encode_input($logo) . "\">" . $logo . ""; ?>
<?php } else { ?>
<span id="id_read_off_logo" class="css_read_off_logo<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_logo; ?>"><span style="display:inline-block"><span id="sc-id-upload-select-logo" class="fileinput-button fileinput-button-padding scButton_default">
 <span><?php echo $this->Ini->Nm_lang['lang_select_file'] ?></span>

 <input class="sc-js-input scFormObjectOdd css_logo_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" title="<?php echo $this->Ini->Nm_lang['lang_select_file'] ?>" type="file" name="logo[]" id="id_sc_field_logo" onchange="<?php if ($this->nmgp_opcao == "novo") {echo "if (document.F1.elements['sc_check_vert[" . $sc_seq_vert . "]']) { document.F1.elements['sc_check_vert[" . $sc_seq_vert . "]'].checked = true }"; }?>"></span></span>
<?php
   $sCheckInsert = "";
?>
<span id="chk_ajax_img_logo"<?php if ($this->nmgp_opcao == "novo" || empty($logo)) { echo " style=\"display: none\""; } ?>> <input type=checkbox name="logo_limpa" value="<?php echo $logo_limpa . '" '; if ($logo_limpa == "S"){echo "checked ";} ?> onclick="this.value = ''; if (this.checked){ this.value = 'S'};<?php echo $sCheckInsert ?>"><?php echo $this->Ini->Nm_lang['lang_btns_dele_hint']; ?> &nbsp;</span><img id="logo_img_uploading" style="display: none" border="0" src="<?php echo $this->Ini->path_icones; ?>/scriptcase__NM__ajax_load.gif" align="absmiddle" /><div id="id_img_loader_logo" class="progress progress-success progress-striped active scProgressBarStart" role="progressbar" aria-valuemin="0" aria-valuemax="100" aria-valuenow="0" style="display: none"><div class="bar scProgressBarLoading">&nbsp;</div></div><img id="id_ajax_loader_logo" src="<?php echo $this->Ini->path_icones ?>/scriptcase__NM__ajax_load.gif" style="display: none" /></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_logo_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_logo_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php
           if ('novo' != $this->nmgp_opcao && !isset($this->nmgp_cmp_readonly['codigoempresa']))
           {
               $this->nmgp_cmp_readonly['codigoempresa'] = 'on';
           }
?>






   </tr>
</TABLE></div><!-- bloco_f -->
   </td></tr></table>
   </div>
