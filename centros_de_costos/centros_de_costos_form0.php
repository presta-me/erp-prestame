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
 <TITLE><?php if ('novo' == $this->nmgp_opcao) { echo strip_tags("NUEVA SEDE"); } else { echo strip_tags("ACTUALIZAR SEDE"); } ?></TITLE>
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
 if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos']['embutida_pdf']))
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
 <link rel="stylesheet" type="text/css" href="<?php echo $this->Ini->path_link ?>centros_de_costos/centros_de_costos_<?php echo strtolower($_SESSION['scriptcase']['reg_conf']['css_dir']) ?>.css" />

<script>
var scFocusFirstErrorField = false;
var scFocusFirstErrorName  = "<?php echo $this->scFormFocusErrorName; ?>";
</script>

<?php
include_once("centros_de_costos_sajax_js.php");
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

 function recargar_detalle() {
  document.getElementById('nmsc_iframe_liga_form_presupuesto_inventario').contentDocument.location.reload(true);
 } // recargar_detalle
<?php

include_once('centros_de_costos_jquery.php');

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

  $("#hidden_bloco_0,#hidden_bloco_1,#hidden_bloco_7,#hidden_bloco_8,#hidden_bloco_9,#hidden_bloco_10,#hidden_bloco_11,#hidden_bloco_12,#hidden_bloco_13,#hidden_bloco_14,#hidden_bloco_15").each(function() {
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
    "hidden_bloco_0": true,
    "hidden_bloco_1": true,
    "hidden_bloco_7": true,
    "hidden_bloco_8": true,
    "hidden_bloco_9": true,
    "hidden_bloco_10": true,
    "hidden_bloco_11": true,
    "hidden_bloco_12": true,
    "hidden_bloco_13": true,
    "hidden_bloco_14": true,
    "hidden_bloco_15": true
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
    if ("hidden_bloco_13" == block_id) {
      scAjaxDetailHeight("form_empresa_centrocosto", $($("#nmsc_iframe_liga_form_empresa_centrocosto")[0].contentWindow.document).innerHeight());
    }
    if ("hidden_bloco_14" == block_id) {
      scAjaxDetailHeight("form_empresa_subcentrocosto", $($("#nmsc_iframe_liga_form_empresa_subcentrocosto")[0].contentWindow.document).innerHeight());
    }
    if ("hidden_bloco_16" == block_id) {
      scAjaxDetailHeight("form_presupuesto_inventario", "500");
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


  $(".sc-ui-autocomp-municipio", elem).on("focus", function() {
   var sId = $(this).attr("id").substr(6);
   scEventControl_data[sId]["autocomp"] = true;
  }).on("blur", function() {
   var sId = $(this).attr("id").substr(6), sRow = "municipio" != sId ? sId.substr(9) : "";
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
    url: "centros_de_costos.php",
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
      nmgp_parms: "NM_ajax_opcao?#?autocomp_municipio?@?departamento?#?" + scAjaxGetFieldText("departamento") + "",
      script_case_init: document.F2.script_case_init.value
     }
     return query;
    }
   }
  }).on("change", function(e) {
   var sId = $(this).attr("id").substr(6);
   $("#id_sc_field_" + sId).trigger("change");
  }).on("select2:open", function(e) {
   var sId = $(this).attr("id").substr(6), sRow = "municipio" != sId ? sId.substr(9) : "";
   sc_centros_de_costos_municipio_onfocus("id_sc_field_" + sId, sRow);
  }).on("select2:close", function(e) {
   var sId = $(this).attr("id").substr(6);
   $("#id_sc_field_" + sId).trigger("blur");
  }).on("select2:select", function(e) {
   var sId = $(this).attr("id").substr(6);
   $("#id_sc_field_" + sId).val(e.params.data.id);
  });

  $(".sc-ui-autocomp-departamento", elem).on("focus", function() {
   var sId = $(this).attr("id").substr(6);
   scEventControl_data[sId]["autocomp"] = true;
  }).on("blur", function() {
   var sId = $(this).attr("id").substr(6), sRow = "departamento" != sId ? sId.substr(12) : "";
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
    url: "centros_de_costos.php",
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
      nmgp_parms: "NM_ajax_opcao?#?autocomp_departamento",
      script_case_init: document.F2.script_case_init.value
     }
     return query;
    }
   }
  }).on("change", function(e) {
   var sId = $(this).attr("id").substr(6);
   $("#id_sc_field_" + sId).trigger("change");
  }).on("select2:open", function(e) {
   var sId = $(this).attr("id").substr(6), sRow = "departamento" != sId ? sId.substr(12) : "";
   sc_centros_de_costos_departamento_onfocus("id_sc_field_" + sId, sRow);
  }).on("select2:close", function(e) {
   var sId = $(this).attr("id").substr(6);
   $("#id_sc_field_" + sId).trigger("blur");
  }).on("select2:select", function(e) {
   var sId = $(this).attr("id").substr(6);
   $("#id_sc_field_" + sId).val(e.params.data.id);
  });

  $(".sc-ui-autocomp-bodega_inv", elem).on("focus", function() {
   var sId = $(this).attr("id").substr(6);
   scEventControl_data[sId]["autocomp"] = true;
  }).on("blur", function() {
   var sId = $(this).attr("id").substr(6), sRow = "bodega_inv" != sId ? sId.substr(10) : "";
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
    url: "centros_de_costos.php",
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
      nmgp_parms: "NM_ajax_opcao?#?autocomp_bodega_inv",
      script_case_init: document.F2.script_case_init.value
     }
     return query;
    }
   }
  }).on("change", function(e) {
   var sId = $(this).attr("id").substr(6);
   $("#id_sc_field_" + sId).trigger("change");
  }).on("select2:open", function(e) {
   var sId = $(this).attr("id").substr(6), sRow = "bodega_inv" != sId ? sId.substr(10) : "";
   sc_centros_de_costos_bodega_inv_onfocus("id_sc_field_" + sId, sRow);
  }).on("select2:close", function(e) {
   var sId = $(this).attr("id").substr(6);
   $("#id_sc_field_" + sId).trigger("blur");
  }).on("select2:select", function(e) {
   var sId = $(this).attr("id").substr(6);
   $("#id_sc_field_" + sId).val(e.params.data.id);
  });

  $(".sc-ui-autocomp-bodega_con", elem).on("focus", function() {
   var sId = $(this).attr("id").substr(6);
   scEventControl_data[sId]["autocomp"] = true;
  }).on("blur", function() {
   var sId = $(this).attr("id").substr(6), sRow = "bodega_con" != sId ? sId.substr(10) : "";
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
    url: "centros_de_costos.php",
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
      nmgp_parms: "NM_ajax_opcao?#?autocomp_bodega_con",
      script_case_init: document.F2.script_case_init.value
     }
     return query;
    }
   }
  }).on("change", function(e) {
   var sId = $(this).attr("id").substr(6);
   $("#id_sc_field_" + sId).trigger("change");
  }).on("select2:open", function(e) {
   var sId = $(this).attr("id").substr(6), sRow = "bodega_con" != sId ? sId.substr(10) : "";
   sc_centros_de_costos_bodega_con_onfocus("id_sc_field_" + sId, sRow);
  }).on("select2:close", function(e) {
   var sId = $(this).attr("id").substr(6);
   $("#id_sc_field_" + sId).trigger("blur");
  }).on("select2:select", function(e) {
   var sId = $(this).attr("id").substr(6);
   $("#id_sc_field_" + sId).val(e.params.data.id);
  });

  $(".sc-ui-autocomp-resp_dev", elem).on("focus", function() {
   var sId = $(this).attr("id").substr(6);
   scEventControl_data[sId]["autocomp"] = true;
  }).on("blur", function() {
   var sId = $(this).attr("id").substr(6), sRow = "resp_dev" != sId ? sId.substr(8) : "";
   if ("" == $(this).val()) {
    var hasChanged = "" != $("#id_sc_field_" + sId).val();
    $("#id_sc_field_" + sId).val("");
    if (hasChanged) {
     if ('function' == typeof do_ajax_centros_de_costos_event_resp_dev_onchange) { do_ajax_centros_de_costos_event_resp_dev_onchange(sRow); }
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
   minLength: 4,
   source: function (request, response) {
    $.ajax({
     url: "centros_de_costos.php",
     dataType: "json",
     data: {
      term: request.term,
      nmgp_opcao: "ajax_autocomp",
      nmgp_parms: "NM_ajax_opcao?#?autocomp_resp_dev",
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
    var sId = $(this).attr("id").substr(6), sRow = 'resp_dev' != sId ? sId.substr(8) : '';
    $("#id_sc_field_" + sId).val(ui.item.value);
    $(this).val(ui.item.label);
    event.preventDefault();
   },
   select: function (event, ui) {
    var sId = $(this).attr("id").substr(6), sRow = 'resp_dev' != sId ? sId.substr(8) : '';
    $("#id_sc_field_" + sId).val(ui.item.value);
    $(this).val(ui.item.label);
    event.preventDefault();
    $("#id_sc_field_" + sId).trigger("focus");
   }
  });
  $("#id_ac_resp_dev", elem).on("focus", function() {
    $("#id_sc_field_resp_dev").trigger("focus");
  }).on("blur", function() {
    $("#id_sc_field_resp_dev").trigger("blur");
  });

  $(".sc-ui-autocomp-resp_dev1", elem).on("focus", function() {
   var sId = $(this).attr("id").substr(6);
   scEventControl_data[sId]["autocomp"] = true;
  }).on("blur", function() {
   var sId = $(this).attr("id").substr(6), sRow = "resp_dev1" != sId ? sId.substr(9) : "";
   if ("" == $(this).val()) {
    var hasChanged = "" != $("#id_sc_field_" + sId).val();
    $("#id_sc_field_" + sId).val("");
    if (hasChanged) {
     if ('function' == typeof do_ajax_centros_de_costos_event_resp_dev1_onchange) { do_ajax_centros_de_costos_event_resp_dev1_onchange(sRow); }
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
   minLength: 4,
   source: function (request, response) {
    $.ajax({
     url: "centros_de_costos.php",
     dataType: "json",
     data: {
      term: request.term,
      nmgp_opcao: "ajax_autocomp",
      nmgp_parms: "NM_ajax_opcao?#?autocomp_resp_dev1",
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
    var sId = $(this).attr("id").substr(6), sRow = 'resp_dev1' != sId ? sId.substr(9) : '';
    $("#id_sc_field_" + sId).val(ui.item.value);
    $(this).val(ui.item.label);
    event.preventDefault();
   },
   select: function (event, ui) {
    var sId = $(this).attr("id").substr(6), sRow = 'resp_dev1' != sId ? sId.substr(9) : '';
    $("#id_sc_field_" + sId).val(ui.item.value);
    $(this).val(ui.item.label);
    event.preventDefault();
    $("#id_sc_field_" + sId).trigger("focus");
   }
  });
  $("#id_ac_resp_dev1", elem).on("focus", function() {
    $("#id_sc_field_resp_dev1").trigger("focus");
  }).on("blur", function() {
    $("#id_sc_field_resp_dev1").trigger("blur");
  });

  $(".sc-ui-autocomp-resp_cupos", elem).on("focus", function() {
   var sId = $(this).attr("id").substr(6);
   scEventControl_data[sId]["autocomp"] = true;
  }).on("blur", function() {
   var sId = $(this).attr("id").substr(6), sRow = "resp_cupos" != sId ? sId.substr(10) : "";
   if ("" == $(this).val()) {
    var hasChanged = "" != $("#id_sc_field_" + sId).val();
    $("#id_sc_field_" + sId).val("");
    if (hasChanged) {
     if ('function' == typeof do_ajax_centros_de_costos_event_resp_cupos_onchange) { do_ajax_centros_de_costos_event_resp_cupos_onchange(sRow); }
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
   minLength: 4,
   source: function (request, response) {
    $.ajax({
     url: "centros_de_costos.php",
     dataType: "json",
     data: {
      term: request.term,
      nmgp_opcao: "ajax_autocomp",
      nmgp_parms: "NM_ajax_opcao?#?autocomp_resp_cupos",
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
    var sId = $(this).attr("id").substr(6), sRow = 'resp_cupos' != sId ? sId.substr(10) : '';
    $("#id_sc_field_" + sId).val(ui.item.value);
    $(this).val(ui.item.label);
    event.preventDefault();
   },
   select: function (event, ui) {
    var sId = $(this).attr("id").substr(6), sRow = 'resp_cupos' != sId ? sId.substr(10) : '';
    $("#id_sc_field_" + sId).val(ui.item.value);
    $(this).val(ui.item.label);
    event.preventDefault();
    $("#id_sc_field_" + sId).trigger("focus");
   }
  });
  $("#id_ac_resp_cupos", elem).on("focus", function() {
    $("#id_sc_field_resp_cupos").trigger("focus");
  }).on("blur", function() {
    $("#id_sc_field_resp_cupos").trigger("blur");
  });

  $(".sc-ui-autocomp-resp_cupos1", elem).on("focus", function() {
   var sId = $(this).attr("id").substr(6);
   scEventControl_data[sId]["autocomp"] = true;
  }).on("blur", function() {
   var sId = $(this).attr("id").substr(6), sRow = "resp_cupos1" != sId ? sId.substr(11) : "";
   if ("" == $(this).val()) {
    var hasChanged = "" != $("#id_sc_field_" + sId).val();
    $("#id_sc_field_" + sId).val("");
    if (hasChanged) {
     if ('function' == typeof do_ajax_centros_de_costos_event_resp_cupos1_onchange) { do_ajax_centros_de_costos_event_resp_cupos1_onchange(sRow); }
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
   minLength: 4,
   source: function (request, response) {
    $.ajax({
     url: "centros_de_costos.php",
     dataType: "json",
     data: {
      term: request.term,
      nmgp_opcao: "ajax_autocomp",
      nmgp_parms: "NM_ajax_opcao?#?autocomp_resp_cupos1",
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
    var sId = $(this).attr("id").substr(6), sRow = 'resp_cupos1' != sId ? sId.substr(11) : '';
    $("#id_sc_field_" + sId).val(ui.item.value);
    $(this).val(ui.item.label);
    event.preventDefault();
   },
   select: function (event, ui) {
    var sId = $(this).attr("id").substr(6), sRow = 'resp_cupos1' != sId ? sId.substr(11) : '';
    $("#id_sc_field_" + sId).val(ui.item.value);
    $(this).val(ui.item.label);
    event.preventDefault();
    $("#id_sc_field_" + sId).trigger("focus");
   }
  });
  $("#id_ac_resp_cupos1", elem).on("focus", function() {
    $("#id_sc_field_resp_cupos1").trigger("focus");
  }).on("blur", function() {
    $("#id_sc_field_resp_cupos1").trigger("blur");
  });
}
</script>
</HEAD>
<?php
$str_iframe_body = ('F' == $_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos']['run_iframe'] || 'R' == $_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos']['run_iframe']) ? 'margin: 2px;' : '';
 if (isset($_SESSION['nm_aba_bg_color']))
 {
     $this->Ini->cor_bg_grid = $_SESSION['nm_aba_bg_color'];
     $this->Ini->img_fun_pag = $_SESSION['nm_aba_bg_img'];
 }
if ($GLOBALS["erro_incl"] == 1)
{
    $this->nmgp_opcao = "novo";
    $_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos']['opc_ant'] = "novo";
    $_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos']['recarga'] = "novo";
}
if (empty($_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos']['recarga']))
{
    $opcao_botoes = $this->nmgp_opcao;
}
else
{
    $opcao_botoes = $_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos']['recarga'];
}
    $remove_margin = isset($_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos']['dashboard_info']['remove_margin']) && $_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos']['dashboard_info']['remove_margin'] ? 'margin: 0; ' : '';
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
 include_once("centros_de_costos_js0.php");
?>
<script type="text/javascript"> 
nmdg_enter_tab = true;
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
               onsubmit="return false;" 
               target="_self">
<input type="hidden" name="nmgp_url_saida" value="">
<?php
if ('novo' == $this->nmgp_opcao || 'incluir' == $this->nmgp_opcao)
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos']['insert_validation'] = md5(time() . rand(1, 99999));
?>
<input type="hidden" name="nmgp_ins_valid" value="<?php echo $_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos']['insert_validation']; ?>">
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
$_SESSION['scriptcase']['error_span_title']['centros_de_costos'] = $this->Ini->Error_icon_span;
$_SESSION['scriptcase']['error_icon_title']['centros_de_costos'] = '' != $this->Ini->Err_ico_title ? $this->Ini->path_icones . '/' . $this->Ini->Err_ico_title : '';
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
<table id="main_table_form"  align="center" cellpadding=0 cellspacing=0  width="90%">
 <tr>
  <td>
  <div class="scFormBorder" style="<?php echo (isset($remove_border) ? $remove_border : ''); ?>">
   <table width='100%' cellspacing=0 cellpadding=0>
<?php
  if (!$this->Embutida_call && (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos']['mostra_cab']) || $_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos']['mostra_cab'] != "N") && (!$_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos']['dashboard_info']['under_dashboard'] || !$_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos']['dashboard_info']['compact_mode'] || $_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos']['dashboard_info']['maximized']))
  {
?>
<tr><td>
<TABLE width="100%" style="padding: 0px; border-spacing: 0px; border-width: 0px;" cellpadding="0" cellspacing="0">
<TR align="center">
 <TD colspan="3">
     <table  style="padding: 0px; border-spacing: 0px; border-width: 0px;" width="100%" cellpadding="0" cellspacing="0">
       <tr valign="middle">
         <td align="left" ><span class="scFormHeaderFont"> <?php if ($this->nmgp_opcao == "novo") { echo "NUEVA SEDE"; } else { echo "ACTUALIZAR SEDE"; } ?> </span></td>
         <td style="font-size: 5px">&nbsp; &nbsp; </td>
         <td align="center" ><span class="scFormHeaderFont">  </span></td>
         <td style="font-size: 5px">&nbsp; &nbsp; </td>
         <td align="right" ><span class="scFormHeaderFont"> <span id="head_mark_razonsocial_0"><?php echo $this->razonsocial ?></span> &nbsp;&nbsp;</span></td>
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
if (($this->Embutida_form || !$this->Embutida_call || $this->Grid_editavel || $this->Embutida_multi || ($this->Embutida_call && 'on' == $_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos']['embutida_liga_form_btn_nav'])) && $_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos']['run_iframe'] != "F" && $_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos']['run_iframe'] != "R")
{
?>
    <table style="border-collapse: collapse; border-width: 0px; width: 100%"><tr><td class="scFormToolbar" style="padding: 0px; spacing: 0px">
    <table style="border-collapse: collapse; border-width: 0px; width: 100%">
    <tr> 
     <td nowrap align="left" valign="middle" width="33%" class="scFormToolbarPadding"> 
<?php
}
if (($this->Embutida_form || !$this->Embutida_call || $this->Grid_editavel || $this->Embutida_multi || ($this->Embutida_call && 'on' == $_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos']['embutida_liga_form_btn_nav'])) && $_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos']['run_iframe'] != "F" && $_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos']['run_iframe'] != "R")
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
    if (($opcao_botoes == "novo") && (isset($_SESSION['scriptcase']['nm_sc_retorno']) && !empty($_SESSION['scriptcase']['nm_sc_retorno']) && ($nm_apl_dependente != 1 || $this->nm_Start_new) && $_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos']['run_iframe'] != "F" && $_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos']['run_iframe'] != "R") && (!$this->Embutida_call) && ((!isset($_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos']['dashboard_info']['under_dashboard']) || !$_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos']['dashboard_info']['under_dashboard']))) {
        $sCondStyle = (($this->nm_flag_saida_novo == "S" || ($this->nm_Start_new && !$this->aba_iframe)) && $this->nmgp_botoes['exit'] == "on") ? '' : 'display: none;';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "bvoltar", "scBtnFn_sys_format_sai()", "scBtnFn_sys_format_sai()", "sc_b_sai_t", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "", "sc-unique-btn-6", "", "");?>
 
<?php
        $NM_btn = true;
    }
    if (($opcao_botoes == "novo") && (!isset($_SESSION['scriptcase']['nm_sc_retorno']) || empty($_SESSION['scriptcase']['nm_sc_retorno']) || $nm_apl_dependente == 1 || $_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos']['run_iframe'] == "F" || $_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos']['run_iframe'] == "R") && (!$this->Embutida_call) && ((!isset($_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos']['dashboard_info']['under_dashboard']) || !$_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos']['dashboard_info']['under_dashboard']))) {
        $sCondStyle = ($this->nm_flag_saida_novo == "S" && $this->nmgp_botoes['exit'] == "on") ? '' : 'display: none;';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "bvoltar", "scBtnFn_sys_format_sai()", "scBtnFn_sys_format_sai()", "sc_b_sai_t", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "", "sc-unique-btn-7", "", "");?>
 
<?php
        $NM_btn = true;
    }
    if (($opcao_botoes != "novo") && (!$this->Embutida_call) && ((!isset($_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos']['dashboard_info']['under_dashboard']) || !$_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos']['dashboard_info']['under_dashboard'] || (isset($this->is_calendar_app) && $this->is_calendar_app)))) {
        $sCondStyle = (isset($_SESSION['scriptcase']['nm_sc_retorno']) && !empty($_SESSION['scriptcase']['nm_sc_retorno']) && $nm_apl_dependente != 1 && $_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos']['run_iframe'] != "F" && $_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos']['run_iframe'] != "R" && !$this->aba_iframe && $this->nmgp_botoes['exit'] == "on") ? '' : 'display: none;';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "bsair", "scBtnFn_sys_format_sai()", "scBtnFn_sys_format_sai()", "sc_b_sai_t", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "__NM_HINT__ (Alt + Q)", "sc-unique-btn-8", "", "");?>
 
<?php
        $NM_btn = true;
    }
    if (($opcao_botoes != "novo") && (!$this->Embutida_call) && ((!isset($_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos']['dashboard_info']['under_dashboard']) || !$_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos']['dashboard_info']['under_dashboard'] || (isset($this->is_calendar_app) && $this->is_calendar_app)))) {
        $sCondStyle = (!isset($_SESSION['scriptcase']['nm_sc_retorno']) || empty($_SESSION['scriptcase']['nm_sc_retorno']) || $nm_apl_dependente == 1 || $_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos']['run_iframe'] == "F" || $_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos']['run_iframe'] == "R" || $this->aba_iframe || $this->nmgp_botoes['exit'] != "on") && ($_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos']['run_iframe'] != "R" && $_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos']['run_iframe'] != "F" && $this->nmgp_botoes['exit'] == "on") && ($nm_apl_dependente == 1 && $this->nmgp_botoes['exit'] == "on") ? '' : 'display: none;';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "bvoltar", "scBtnFn_sys_format_sai()", "scBtnFn_sys_format_sai()", "sc_b_sai_t", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "", "sc-unique-btn-9", "", "");?>
 
<?php
        $NM_btn = true;
    }
    if (($opcao_botoes != "novo") && (!$this->Embutida_call) && ((!isset($_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos']['dashboard_info']['under_dashboard']) || !$_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos']['dashboard_info']['under_dashboard'] || (isset($this->is_calendar_app) && $this->is_calendar_app)))) {
        $sCondStyle = (!isset($_SESSION['scriptcase']['nm_sc_retorno']) || empty($_SESSION['scriptcase']['nm_sc_retorno']) || $nm_apl_dependente == 1 || $_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos']['run_iframe'] == "F" || $_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos']['run_iframe'] == "R" || $this->aba_iframe || $this->nmgp_botoes['exit'] != "on") && ($_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos']['run_iframe'] != "R" && $_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos']['run_iframe'] != "F" && $this->nmgp_botoes['exit'] == "on") && ($nm_apl_dependente != 1 || $this->nmgp_botoes['exit'] != "on") && ((!$this->aba_iframe || $this->is_calendar_app) && $this->nmgp_botoes['exit'] == "on") ? '' : 'display: none;';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "bsair", "scBtnFn_sys_format_sai()", "scBtnFn_sys_format_sai()", "sc_b_sai_t", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "__NM_HINT__ (Alt + Q)", "sc-unique-btn-10", "", "");?>
 
<?php
        $NM_btn = true;
    }
}
if (($this->Embutida_form || !$this->Embutida_call || $this->Grid_editavel || $this->Embutida_multi || ($this->Embutida_call && 'on' == $_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos']['embutida_liga_form_btn_nav'])) && $_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos']['run_iframe'] != "F" && $_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos']['run_iframe'] != "R")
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
       if (!empty($_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos']['where_filter']))
       {
           $_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos']['empty_filter'] = true;
       }
  }
?>
<script type="text/javascript">
var pag_ativa = "centros_de_costos_form0";
</script>
<ul class="scTabLine sc-ui-page-tab-line">
<?php
    $this->tabCssClass = array(
        'centros_de_costos_form0' => array(
            'title' => "Sedes",
            'class' => empty($nmgp_num_form) || $nmgp_num_form == "centros_de_costos_form0" ? "scTabActive" : "scTabInactive",
        ),
        'centros_de_costos_form1' => array(
            'title' => "Datos bodega  - pie documento",
            'class' => $nmgp_num_form == "centros_de_costos_form1" ? "scTabActive" : "scTabInactive",
        ),
        'centros_de_costos_form2' => array(
            'title' => "Centro de costos",
            'class' => $nmgp_num_form == "centros_de_costos_form2" ? "scTabActive" : "scTabInactive",
        ),
        'centros_de_costos_form3' => array(
            'title' => "Sub - Centros de costos",
            'class' => $nmgp_num_form == "centros_de_costos_form3" ? "scTabActive" : "scTabInactive",
        ),
        'centros_de_costos_form4' => array(
            'title' => "Presupuesto inventario",
            'class' => $nmgp_num_form == "centros_de_costos_form4" ? "scTabActive" : "scTabInactive",
        ),
    );
        if (!empty($this->Ini->nm_hidden_pages)) {
                foreach ($this->Ini->nm_hidden_pages as $pageName => $pageStatus) {
                        if ('Sedes' == $pageName && 'off' == $pageStatus) {
                                $this->tabCssClass['centros_de_costos_form0']['class'] = 'scTabInactive';
                        }
                        if ('Datos bodega  - pie documento' == $pageName && 'off' == $pageStatus) {
                                $this->tabCssClass['centros_de_costos_form1']['class'] = 'scTabInactive';
                        }
                        if ('Centro de costos' == $pageName && 'off' == $pageStatus) {
                                $this->tabCssClass['centros_de_costos_form2']['class'] = 'scTabInactive';
                        }
                        if ('Sub - Centros de costos' == $pageName && 'off' == $pageStatus) {
                                $this->tabCssClass['centros_de_costos_form3']['class'] = 'scTabInactive';
                        }
                        if ('Presupuesto inventario' == $pageName && 'off' == $pageStatus) {
                                $this->tabCssClass['centros_de_costos_form4']['class'] = 'scTabInactive';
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
    $css_celula = $this->tabCssClass["centros_de_costos_form0"]['class'];
?>
   <li id="id_centros_de_costos_form0" class="<?php echo $css_celula; ?> sc-form-page">
    <a href="javascript: sc_exib_ocult_pag ('centros_de_costos_form0')">
     Sedes
    </a>
   </li>
<?php
    $css_celula = $this->tabCssClass["centros_de_costos_form1"]['class'];
?>
   <li id="id_centros_de_costos_form1" class="<?php echo $css_celula; ?> sc-form-page">
    <a href="javascript: sc_exib_ocult_pag ('centros_de_costos_form1')">
     Datos bodega  - pie documento
    </a>
   </li>
<?php
    $css_celula = $this->tabCssClass["centros_de_costos_form2"]['class'];
?>
   <li id="id_centros_de_costos_form2" class="<?php echo $css_celula; ?> sc-form-page">
    <a href="javascript: sc_exib_ocult_pag ('centros_de_costos_form2')">
     Centro de costos
    </a>
   </li>
<?php
    $css_celula = $this->tabCssClass["centros_de_costos_form3"]['class'];
?>
   <li id="id_centros_de_costos_form3" class="<?php echo $css_celula; ?> sc-form-page">
    <a href="javascript: sc_exib_ocult_pag ('centros_de_costos_form3')">
     Sub - Centros de costos
    </a>
   </li>
<?php
    $css_celula = $this->tabCssClass["centros_de_costos_form4"]['class'];
?>
   <li id="id_centros_de_costos_form4" class="<?php echo $css_celula; ?> sc-form-page">
    <a href="javascript: sc_exib_ocult_pag ('centros_de_costos_form4')">
     Presupuesto inventario
    </a>
   </li>
</ul>
<div style='clear:both'></div>
</td></tr> 
<tr><td style="padding: 0px">
<div id="centros_de_costos_form0" style='display: none; width: 1px; height: 0px; overflow: scroll'>
<?php $sc_hidden_no = 1; $sc_hidden_yes = 0; ?>
   <a name="bloco_0"></a>
   <table width="100%" height="100%" cellpadding="0" cellspacing=0><tr valign="top"><td width="100%" height="">
<div id="div_hidden_bloco_0"><!-- bloco_c -->
<?php
   if (!isset($this->nmgp_cmp_hidden['codigoempresa']))
   {
       $this->nmgp_cmp_hidden['codigoempresa'] = 'off';
   }
   if (!isset($this->nmgp_cmp_hidden['nit_oculto']))
   {
       $this->nmgp_cmp_hidden['nit_oculto'] = 'off';
   }
   if (!isset($this->nmgp_cmp_hidden['razon_oculto']))
   {
       $this->nmgp_cmp_hidden['razon_oculto'] = 'off';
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
   <tr>


    <TD colspan="4" height="20" class="scFormBlock">
     <TABLE style="padding: 0px; spacing: 0px; border-width: 0px;" width="100%" height="100%">
      <TR>
       <TD align="" valign="" class="scFormBlockFont"><?php if ('' != $this->Ini->Block_img_exp && '' != $this->Ini->Block_img_col && !$this->Ini->Export_img_zip) { echo "<table style=\"border-collapse: collapse; height: 100%; width: 100%\"><tr><td style=\"vertical-align: middle; border-width: 0px; padding: 0px 2px 0px 0px\"><img id=\"SC_blk_pdf0\" src=\"" . $this->Ini->path_icones . "/" . $this->Ini->Block_img_col . "\" style=\"border: 0px; float: left\" class=\"sc-ui-block-control\"></td><td style=\"border-width: 0px; padding: 0px; width: 100%;\" class=\"scFormBlockAlign\">"; } ?>DATOS BASICOS<?php if ('' != $this->Ini->Block_img_exp && '' != $this->Ini->Block_img_col && !$this->Ini->Export_img_zip) { echo "</td></tr></table>"; } ?></TD>
       
      </TR>
     </TABLE>
    </TD>




   </tr>
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['centrocostos']))
    {
        $this->nm_new_label['centrocostos'] = "Codigo";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $centrocostos = $this->centrocostos;
   $sStyleHidden_centrocostos = '';
   if (isset($this->nmgp_cmp_hidden['centrocostos']) && $this->nmgp_cmp_hidden['centrocostos'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['centrocostos']);
       $sStyleHidden_centrocostos = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_centrocostos = 'display: none;';
   $sStyleReadInp_centrocostos = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['centrocostos']) && $this->nmgp_cmp_readonly['centrocostos'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['centrocostos']);
       $sStyleReadLab_centrocostos = '';
       $sStyleReadInp_centrocostos = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['centrocostos']) && $this->nmgp_cmp_hidden['centrocostos'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="centrocostos" value="<?php echo $this->form_encode_input($centrocostos) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_centrocostos_line" id="hidden_field_data_centrocostos" style="<?php echo $sStyleHidden_centrocostos; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_centrocostos_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_centrocostos_label" style=""><span id="id_label_centrocostos"><?php echo $this->nm_new_label['centrocostos']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["centrocostos"]) &&  $this->nmgp_cmp_readonly["centrocostos"] == "on") { 

 ?>
<input type="hidden" name="centrocostos" value="<?php echo $this->form_encode_input($centrocostos) . "\">" . $centrocostos . ""; ?>
<?php } else { ?>
<span id="id_read_on_centrocostos" class="sc-ui-readonly-centrocostos css_centrocostos_line" style="<?php echo $sStyleReadLab_centrocostos; ?>"><?php echo $this->form_format_readonly("centrocostos", $this->form_encode_input($this->centrocostos)); ?></span><span id="id_read_off_centrocostos" class="css_read_off_centrocostos<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_centrocostos; ?>">
 <input class="sc-js-input scFormObjectOdd css_centrocostos_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_centrocostos" type=text name="centrocostos" value="<?php echo $this->form_encode_input($centrocostos) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=10"; } ?> maxlength=10 alt="{datatype: 'text', maxLength: 10, allowedChars: '<?php echo $this->allowedCharsCharset("") ?>', lettersCase: '', enterTab: true, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_centrocostos_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_centrocostos_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>

   <?php
   if (!isset($this->nm_new_label['idmatriz']))
   {
       $this->nm_new_label['idmatriz'] = "Linea de Negocio";
   }
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $idmatriz = $this->idmatriz;
   $sStyleHidden_idmatriz = '';
   if (isset($this->nmgp_cmp_hidden['idmatriz']) && $this->nmgp_cmp_hidden['idmatriz'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['idmatriz']);
       $sStyleHidden_idmatriz = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_idmatriz = 'display: none;';
   $sStyleReadInp_idmatriz = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['idmatriz']) && $this->nmgp_cmp_readonly['idmatriz'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['idmatriz']);
       $sStyleReadLab_idmatriz = '';
       $sStyleReadInp_idmatriz = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['idmatriz']) && $this->nmgp_cmp_hidden['idmatriz'] == 'off') { $sc_hidden_yes++; ?>
<input type=hidden name="idmatriz" value="<?php echo $this->form_encode_input($this->idmatriz) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_idmatriz_line" id="hidden_field_data_idmatriz" style="<?php echo $sStyleHidden_idmatriz; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_idmatriz_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_idmatriz_label" style=""><span id="id_label_idmatriz"><?php echo $this->nm_new_label['idmatriz']; ?></span><?php if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos']['php_cmp_required']['idmatriz']) || $_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos']['php_cmp_required']['idmatriz'] == "on") { ?> <span class="scFormRequiredOdd">*</span> <?php }?></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["idmatriz"]) &&  $this->nmgp_cmp_readonly["idmatriz"] == "on") { 
 
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos']['Lookup_idmatriz']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos']['Lookup_idmatriz'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos']['Lookup_idmatriz']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos']['Lookup_idmatriz'] = array(); 
}
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos']['Lookup_idmatriz']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos']['Lookup_idmatriz'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos']['Lookup_idmatriz']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos']['Lookup_idmatriz'] = array(); 
    }

   $old_value_dscto_gen = $this->dscto_gen;
   $old_value_valor_consignacion = $this->valor_consignacion;
   $old_value_departamento = $this->departamento;
   $old_value_municipio = $this->municipio;
   $old_value_ext = $this->ext;
   $old_value_num_personas = $this->num_personas;
   $old_value_bodega_inv = $this->bodega_inv;
   $old_value_bodega_con = $this->bodega_con;
   $old_value_resp_dev = $this->resp_dev;
   $old_value_resp_dev1 = $this->resp_dev1;
   $old_value_resp_cupos = $this->resp_cupos;
   $old_value_resp_cupos1 = $this->resp_cupos1;
   $old_value_vlr_max_inv = $this->vlr_max_inv;
   $old_value_margen_inv = $this->margen_inv;
   $old_value_codigoempresa = $this->codigoempresa;
   $this->nm_tira_formatacao();


   $unformatted_value_dscto_gen = $this->dscto_gen;
   $unformatted_value_valor_consignacion = $this->valor_consignacion;
   $unformatted_value_departamento = $this->departamento;
   $unformatted_value_municipio = $this->municipio;
   $unformatted_value_ext = $this->ext;
   $unformatted_value_num_personas = $this->num_personas;
   $unformatted_value_bodega_inv = $this->bodega_inv;
   $unformatted_value_bodega_con = $this->bodega_con;
   $unformatted_value_resp_dev = $this->resp_dev;
   $unformatted_value_resp_dev1 = $this->resp_dev1;
   $unformatted_value_resp_cupos = $this->resp_cupos;
   $unformatted_value_resp_cupos1 = $this->resp_cupos1;
   $unformatted_value_vlr_max_inv = $this->vlr_max_inv;
   $unformatted_value_margen_inv = $this->margen_inv;
   $unformatted_value_codigoempresa = $this->codigoempresa;

   $distribuir_val_str = "";
   if (!empty($this->distribuir))
   {
       if (is_array($this->distribuir))
       {
           $Tmp_array = $this->distribuir;
       }
       else
       {
           $Tmp_array = explode(";", $this->distribuir);
       }
       $distribuir_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $distribuir_val_str)
          {
             $distribuir_val_str .= ", ";
          }
          $distribuir_val_str .= $Tmp_val_cmp;
       }
   }
   $auto_turno_val_str = "";
   if (!empty($this->auto_turno))
   {
       if (is_array($this->auto_turno))
       {
           $Tmp_array = $this->auto_turno;
       }
       else
       {
           $Tmp_array = explode(";", $this->auto_turno);
       }
       $auto_turno_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $auto_turno_val_str)
          {
             $auto_turno_val_str .= ", ";
          }
          $auto_turno_val_str .= $Tmp_val_cmp;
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
   $autoriza_req_val_str = "''";
   if (!empty($this->autoriza_req))
   {
       if (is_array($this->autoriza_req))
       {
           $Tmp_array = $this->autoriza_req;
       }
       else
       {
           $Tmp_array = explode(",", $this->autoriza_req);
       }
       $autoriza_req_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $autoriza_req_val_str)
          {
             $autoriza_req_val_str .= ", ";
          }
          $autoriza_req_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $autoriza_val_str = "";
   if (!empty($this->autoriza))
   {
       if (is_array($this->autoriza))
       {
           $Tmp_array = $this->autoriza;
       }
       else
       {
           $Tmp_array = explode(";", $this->autoriza);
       }
       $autoriza_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $autoriza_val_str)
          {
             $autoriza_val_str .= ", ";
          }
          $autoriza_val_str .= $Tmp_val_cmp;
       }
   }
   $permiso_crear_req_val_str = "";
   if (!empty($this->permiso_crear_req))
   {
       if (is_array($this->permiso_crear_req))
       {
           $Tmp_array = $this->permiso_crear_req;
       }
       else
       {
           $Tmp_array = explode(";", $this->permiso_crear_req);
       }
       $permiso_crear_req_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $permiso_crear_req_val_str)
          {
             $permiso_crear_req_val_str .= ", ";
          }
          $permiso_crear_req_val_str .= $Tmp_val_cmp;
       }
   }
   $aprobador_rq_val_str = "''";
   if (!empty($this->aprobador_rq))
   {
       if (is_array($this->aprobador_rq))
       {
           $Tmp_array = $this->aprobador_rq;
       }
       else
       {
           $Tmp_array = explode(",", $this->aprobador_rq);
       }
       $aprobador_rq_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $aprobador_rq_val_str)
          {
             $aprobador_rq_val_str .= ", ";
          }
          $aprobador_rq_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $nm_comando = "SELECT codigoempresa, nomcomercial FROM empresa  ORDER BY razonsocial";

   $this->dscto_gen = $old_value_dscto_gen;
   $this->valor_consignacion = $old_value_valor_consignacion;
   $this->departamento = $old_value_departamento;
   $this->municipio = $old_value_municipio;
   $this->ext = $old_value_ext;
   $this->num_personas = $old_value_num_personas;
   $this->bodega_inv = $old_value_bodega_inv;
   $this->bodega_con = $old_value_bodega_con;
   $this->resp_dev = $old_value_resp_dev;
   $this->resp_dev1 = $old_value_resp_dev1;
   $this->resp_cupos = $old_value_resp_cupos;
   $this->resp_cupos1 = $old_value_resp_cupos1;
   $this->vlr_max_inv = $old_value_vlr_max_inv;
   $this->margen_inv = $old_value_margen_inv;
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
              $_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos']['Lookup_idmatriz'][] = $rs->fields[0];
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
   $idmatriz_look = ""; 
   $todox = str_replace("?#?@?#?", "?#?@ ?#?", trim($nmgp_def_dados)) ; 
   $todo  = explode("?@?", $todox) ; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->idmatriz_1))
          {
              foreach ($this->idmatriz_1 as $tmp_idmatriz)
              {
                  if (trim($tmp_idmatriz) === trim($cadaselect[1])) { $idmatriz_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->idmatriz) === trim($cadaselect[1])) { $idmatriz_look .= $cadaselect[0]; } 
          $x++; 
   }

?>
<input type="hidden" name="idmatriz" value="<?php echo $this->form_encode_input($idmatriz) . "\">" . $idmatriz_look . ""; ?>
<?php } else { ?>
<?php
   $todo = $this->Form_lookup_idmatriz();
   $x = 0 ; 
   $idmatriz_look = ""; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->idmatriz_1))
          {
              foreach ($this->idmatriz_1 as $tmp_idmatriz)
              {
                  if (trim($tmp_idmatriz) === trim($cadaselect[1])) { $idmatriz_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->idmatriz) === trim($cadaselect[1])) { $idmatriz_look .= $cadaselect[0]; } 
          $x++; 
   }
          if (empty($idmatriz_look))
          {
              $idmatriz_look = $this->idmatriz;
          }
   $x = 0; 
   echo "<span id=\"id_read_on_idmatriz\" class=\"css_idmatriz_line\" style=\"" .  $sStyleReadLab_idmatriz . "\">" . $this->form_format_readonly("idmatriz", $this->form_encode_input($idmatriz_look)) . "</span><span id=\"id_read_off_idmatriz\" class=\"css_read_off_idmatriz" . $this->classes_100perc_fields['span_input'] . "\" style=\"white-space: nowrap; " . $sStyleReadInp_idmatriz . "\">";
   echo " <span id=\"idAjaxSelect_idmatriz\" class=\"" . $this->classes_100perc_fields['span_select'] . "\"><select class=\"sc-js-input scFormObjectOdd css_idmatriz_obj" . $this->classes_100perc_fields['input'] . "\" style=\"\" id=\"id_sc_field_idmatriz\" name=\"idmatriz\" size=\"1\" alt=\"{type: 'select', enterTab: true}\">" ; 
   echo "\r" ; 
   $_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos']['Lookup_idmatriz'][] = ''; 
   echo "  <option value=\"\">" . str_replace("<", "&lt;"," ") . "</option>" ; 
   while (!empty($todo[$x]) && !$nm_nao_carga) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          echo "  <option value=\"$cadaselect[1]\"" ; 
          if (trim($this->idmatriz) === trim($cadaselect[1])) 
          {
              echo " selected" ; 
          }
          if (strtoupper($cadaselect[2]) == "S") 
          {
              if (empty($this->idmatriz)) 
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
   if (isset($this->Ini->sc_lig_md5["form_empresa"]) && $this->Ini->sc_lig_md5["form_empresa"] == "S") {
       $Parms_Lig  = "nm_evt_ret_edit*scindo_ajax_centros_de_costos_lkpedt_refresh_idmatriz*scoutnmgp_url_saida*scin*scoutsc_redir_atualiz*scinok*scout";
       $Md5_Lig    = "@SC_par@" . $this->form_encode_input($this->Ini->sc_page) . "@SC_par@centros_de_costos@SC_par@" . md5($Parms_Lig);
       $_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos']['Lig_Md5'][md5($Parms_Lig)] = $Parms_Lig;
   } else {
       $Md5_Lig  = "nm_evt_ret_edit*scindo_ajax_centros_de_costos_lkpedt_refresh_idmatriz*scoutnmgp_url_saida*scin*scoutsc_redir_atualiz*scinok*scout";
   }
 ?><?php echo nmButtonOutput($this->arr_buttons, "bform_lookuplink", "nm_submit_cap('" . $this->Ini->link_form_empresa_edit. "', '" . $Md5_Lig . "')", "nm_submit_cap('" . $this->Ini->link_form_empresa_edit. "', '" . $Md5_Lig . "')", "fldedt_idmatriz", "", "", "", "", "", "", $this->Ini->path_botoes, "", "", "", "", "");?>
<?php    echo "</span>";
?> 
<?php  }?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_idmatriz_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_idmatriz_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>

   <?php
    if (!isset($this->nm_new_label['razonsocial']))
    {
        $this->nm_new_label['razonsocial'] = "Nombre";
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

    <TD class="scFormDataOdd css_razonsocial_line" id="hidden_field_data_razonsocial" style="<?php echo $sStyleHidden_razonsocial; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_razonsocial_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_razonsocial_label" style=""><span id="id_label_razonsocial"><?php echo $this->nm_new_label['razonsocial']; ?></span><?php if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos']['php_cmp_required']['razonsocial']) || $_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos']['php_cmp_required']['razonsocial'] == "on") { ?> <span class="scFormRequiredOdd">*</span> <?php }?></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["razonsocial"]) &&  $this->nmgp_cmp_readonly["razonsocial"] == "on") { 

 ?>
<input type="hidden" name="razonsocial" value="<?php echo $this->form_encode_input($razonsocial) . "\">" . $razonsocial . ""; ?>
<?php } else { ?>
<span id="id_read_on_razonsocial" class="sc-ui-readonly-razonsocial css_razonsocial_line" style="<?php echo $sStyleReadLab_razonsocial; ?>"><?php echo $this->form_format_readonly("razonsocial", $this->form_encode_input($this->razonsocial)); ?></span><span id="id_read_off_razonsocial" class="css_read_off_razonsocial<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_razonsocial; ?>">
 <input class="sc-js-input scFormObjectOdd css_razonsocial_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_razonsocial" type=text name="razonsocial" value="<?php echo $this->form_encode_input($razonsocial) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=40"; } ?> maxlength=40 alt="{datatype: 'text', maxLength: 40, allowedChars: '<?php echo $this->allowedCharsCharset("") ?>', lettersCase: '', enterTab: true, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_razonsocial_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_razonsocial_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>

   <?php
    if (!isset($this->nm_new_label['es_bodega']))
    {
        $this->nm_new_label['es_bodega'] = "¿Maneja Inventario?";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $es_bodega = $this->es_bodega;
   $sStyleHidden_es_bodega = '';
   if (isset($this->nmgp_cmp_hidden['es_bodega']) && $this->nmgp_cmp_hidden['es_bodega'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['es_bodega']);
       $sStyleHidden_es_bodega = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_es_bodega = 'display: none;';
   $sStyleReadInp_es_bodega = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['es_bodega']) && $this->nmgp_cmp_readonly['es_bodega'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['es_bodega']);
       $sStyleReadLab_es_bodega = '';
       $sStyleReadInp_es_bodega = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['es_bodega']) && $this->nmgp_cmp_hidden['es_bodega'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="es_bodega" value="<?php echo $this->form_encode_input($es_bodega) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_es_bodega_line" id="hidden_field_data_es_bodega" style="<?php echo $sStyleHidden_es_bodega; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_es_bodega_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_es_bodega_label" style=""><span id="id_label_es_bodega"><?php echo $this->nm_new_label['es_bodega']; ?></span><?php if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos']['php_cmp_required']['es_bodega']) || $_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos']['php_cmp_required']['es_bodega'] == "on") { ?> <span class="scFormRequiredOdd">*</span> <?php }?><span class="scFormPopupBubble" style="display: inline-block"><span class="scFormPopupTrigger"><?php echo nmButtonOutput($this->arr_buttons, "bfieldhelp", "return false;", "return false;", "", "", "", "", "", "", "", $this->Ini->path_botoes, "", "", "", "", "");?>
</span><table class="scFormPopup"><tbody><?php
if (isset($_SESSION['scriptcase']['reg_conf']['html_dir']) && $_SESSION['scriptcase']['reg_conf']['html_dir'] == " DIR='RTL'") {
?>
<tr><td class="scFormPopupTopRight scFormPopupCorner"></td><td class="scFormPopupTop"></td><td class="scFormPopupTopLeft scFormPopupCorner"></td></tr><tr><td class="scFormPopupRight"></td><td class="scFormPopupContent"> Esta opción permitirá manejo de inventario de los subcentros asociados a esta sede.</td><td class="scFormPopupLeft"></td></tr><tr><td class="scFormPopupBottomRight scFormPopupCorner"></td><td class="scFormPopupBottom"><img src="<?php echo $this->Ini->path_icones . '/' . $this->Ini->Bubble_tail; ?>" /></td><td class="scFormPopupBottomLeft scFormPopupCorner"></td></tr><?php
} else {
?>
<tr><td class="scFormPopupTopLeft scFormPopupCorner"></td><td class="scFormPopupTop"></td><td class="scFormPopupTopRight scFormPopupCorner"></td></tr><tr><td class="scFormPopupLeft"></td><td class="scFormPopupContent"> Esta opción permitirá manejo de inventario de los subcentros asociados a esta sede.</td><td class="scFormPopupRight"></td></tr><tr><td class="scFormPopupBottomLeft scFormPopupCorner"></td><td class="scFormPopupBottom"><img src="<?php echo $this->Ini->path_icones . '/' . $this->Ini->Bubble_tail; ?>" /></td><td class="scFormPopupBottomRight scFormPopupCorner"></td></tr><?php
}
?>
</tbody></table></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["es_bodega"]) &&  $this->nmgp_cmp_readonly["es_bodega"] == "on") { 

 if ("1" == $this->es_bodega) { $es_bodega_look = "Si";} 
 if ("2" == $this->es_bodega) { $es_bodega_look = "NO";} 
?>
<input type="hidden" name="es_bodega" value="<?php echo $this->form_encode_input($es_bodega) . "\">" . $es_bodega_look . ""; ?>
<?php } else { ?>

<?php

 if ("1" == $this->es_bodega) { $es_bodega_look = "Si";} 
 if ("2" == $this->es_bodega) { $es_bodega_look = "NO";} 
?>
<span id="id_read_on_es_bodega"  class="css_es_bodega_line" style="<?php echo $sStyleReadLab_es_bodega; ?>"><?php echo $this->form_format_readonly("es_bodega", $this->form_encode_input($es_bodega_look)); ?></span><span id="id_read_off_es_bodega" class="css_read_off_es_bodega css_es_bodega_line" style="<?php echo $sStyleReadInp_es_bodega; ?>"><div id="idAjaxRadio_es_bodega" style="display: inline-block"  class="css_es_bodega_line">
<TABLE cellspacing=0 cellpadding=0 border=0><TR>
  <TD class="scFormDataFontOdd css_es_bodega_line"> <div class="sc radio">
<?php $tempOptionId = "id-opt-es_bodega" . $sc_seq_vert . "-1"; ?>
    <input id="<?php echo $tempOptionId ?>"  class="sc-ui-radio-es_bodega sc-ui-radio-es_bodega sc-js-input" type=radio name="es_bodega" value="1"
 alt="{type: 'radio', enterTab: true}"<?php $_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos']['Lookup_es_bodega'][] = '1'; ?>
<?php  if ("1" == $this->es_bodega)  { echo " checked" ;} ?>  onClick="do_ajax_centros_de_costos_event_es_bodega_onclick();" ><span></span>
<label for="<?php echo $tempOptionId ?>">Si</label> </div>
</TD>
  <TD class="scFormDataFontOdd css_es_bodega_line"> <div class="sc radio">
<?php $tempOptionId = "id-opt-es_bodega" . $sc_seq_vert . "-2"; ?>
    <input id="<?php echo $tempOptionId ?>"  class="sc-ui-radio-es_bodega sc-ui-radio-es_bodega sc-js-input" type=radio name="es_bodega" value="2"
 alt="{type: 'radio', enterTab: true}"<?php $_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos']['Lookup_es_bodega'][] = '2'; ?>
<?php  if ("2" == $this->es_bodega)  { echo " checked" ;} ?>  onClick="do_ajax_centros_de_costos_event_es_bodega_onclick();" ><span></span>
<label for="<?php echo $tempOptionId ?>">NO</label> </div>
</TD>
</TR></TABLE>
</div>
</span><?php  }?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_es_bodega_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_es_bodega_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php $sStyleHidden_centrocostos_dumb = ('' == $sStyleHidden_centrocostos) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_centrocostos_dumb" style="<?php echo $sStyleHidden_centrocostos_dumb; ?>"></TD>
<?php $sStyleHidden_idmatriz_dumb = ('' == $sStyleHidden_idmatriz) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_idmatriz_dumb" style="<?php echo $sStyleHidden_idmatriz_dumb; ?>"></TD>
<?php $sStyleHidden_razonsocial_dumb = ('' == $sStyleHidden_razonsocial) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_razonsocial_dumb" style="<?php echo $sStyleHidden_razonsocial_dumb; ?>"></TD>
<?php $sStyleHidden_es_bodega_dumb = ('' == $sStyleHidden_es_bodega) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_es_bodega_dumb" style="<?php echo $sStyleHidden_es_bodega_dumb; ?>"></TD>
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['reporte']))
    {
        $this->nm_new_label['reporte'] = "¿Aplica Para Reporte?";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $reporte = $this->reporte;
   $sStyleHidden_reporte = '';
   if (isset($this->nmgp_cmp_hidden['reporte']) && $this->nmgp_cmp_hidden['reporte'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['reporte']);
       $sStyleHidden_reporte = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_reporte = 'display: none;';
   $sStyleReadInp_reporte = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['reporte']) && $this->nmgp_cmp_readonly['reporte'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['reporte']);
       $sStyleReadLab_reporte = '';
       $sStyleReadInp_reporte = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['reporte']) && $this->nmgp_cmp_hidden['reporte'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="reporte" value="<?php echo $this->form_encode_input($reporte) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_reporte_line" id="hidden_field_data_reporte" style="<?php echo $sStyleHidden_reporte; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_reporte_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_reporte_label" style=""><span id="id_label_reporte"><?php echo $this->nm_new_label['reporte']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["reporte"]) &&  $this->nmgp_cmp_readonly["reporte"] == "on") { 

 if ("1" == $this->reporte) { $reporte_look = "SI";} 
 if ("0" == $this->reporte) { $reporte_look = "NO";} 
?>
<input type="hidden" name="reporte" value="<?php echo $this->form_encode_input($reporte) . "\">" . $reporte_look . ""; ?>
<?php } else { ?>

<?php

 if ("1" == $this->reporte) { $reporte_look = "SI";} 
 if ("0" == $this->reporte) { $reporte_look = "NO";} 
?>
<span id="id_read_on_reporte"  class="css_reporte_line" style="<?php echo $sStyleReadLab_reporte; ?>"><?php echo $this->form_format_readonly("reporte", $this->form_encode_input($reporte_look)); ?></span><span id="id_read_off_reporte" class="css_read_off_reporte css_reporte_line" style="<?php echo $sStyleReadInp_reporte; ?>"><div id="idAjaxRadio_reporte" style="display: inline-block"  class="css_reporte_line">
<TABLE cellspacing=0 cellpadding=0 border=0><TR>
  <TD class="scFormDataFontOdd css_reporte_line"> <div class="sc radio">
<?php $tempOptionId = "id-opt-reporte" . $sc_seq_vert . "-1"; ?>
    <input id="<?php echo $tempOptionId ?>"  class="sc-ui-radio-reporte sc-ui-radio-reporte sc-js-input" type=radio name="reporte" value="1"
 alt="{type: 'radio', enterTab: true}"<?php $_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos']['Lookup_reporte'][] = '1'; ?>
<?php  if ("1" == $this->reporte)  { echo " checked" ;} ?>  onClick="" ><span></span>
<label for="<?php echo $tempOptionId ?>">SI</label> </div>
</TD>
  <TD class="scFormDataFontOdd css_reporte_line"> <div class="sc radio">
<?php $tempOptionId = "id-opt-reporte" . $sc_seq_vert . "-2"; ?>
    <input id="<?php echo $tempOptionId ?>"  class="sc-ui-radio-reporte sc-ui-radio-reporte sc-js-input" type=radio name="reporte" value="0"
 alt="{type: 'radio', enterTab: true}"<?php $_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos']['Lookup_reporte'][] = '0'; ?>
<?php  if ("0" == $this->reporte)  { echo " checked" ;} ?>  onClick="" ><span></span>
<label for="<?php echo $tempOptionId ?>">NO</label> </div>
</TD>
</TR></TABLE>
</div>
</span><?php  }?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_reporte_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_reporte_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>

   <?php
   if (!isset($this->nm_new_label['auto_turno']))
   {
       $this->nm_new_label['auto_turno'] = "Autorizacion de Caja";
   }
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $auto_turno = $this->auto_turno;
   $sStyleHidden_auto_turno = '';
   if (isset($this->nmgp_cmp_hidden['auto_turno']) && $this->nmgp_cmp_hidden['auto_turno'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['auto_turno']);
       $sStyleHidden_auto_turno = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_auto_turno = 'display: none;';
   $sStyleReadInp_auto_turno = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['auto_turno']) && $this->nmgp_cmp_readonly['auto_turno'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['auto_turno']);
       $sStyleReadLab_auto_turno = '';
       $sStyleReadInp_auto_turno = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['auto_turno']) && $this->nmgp_cmp_hidden['auto_turno'] == 'off') { $sc_hidden_yes++; ?>
<input type=hidden name="auto_turno" value="<?php echo $this->form_encode_input($this->auto_turno) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>
<?php 
  if ($this->nmgp_opcao != "recarga") 
  {
      $this->auto_turno_1 = explode(";", trim($this->auto_turno));
  } 
  else
  {
      if (empty($this->auto_turno))
      {
          $this->auto_turno_1= array(); 
      } 
      else
      {
          $this->auto_turno_1= $this->auto_turno; 
          $this->auto_turno= ""; 
          foreach ($this->auto_turno_1 as $cada_auto_turno)
          {
             if (!empty($auto_turno))
             {
                 $this->auto_turno.= ";"; 
             } 
             $this->auto_turno.= $cada_auto_turno; 
          } 
      } 
  } 
?> 

    <TD class="scFormDataOdd css_auto_turno_line" id="hidden_field_data_auto_turno" style="<?php echo $sStyleHidden_auto_turno; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_auto_turno_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_auto_turno_label" style=""><span id="id_label_auto_turno"><?php echo $this->nm_new_label['auto_turno']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["auto_turno"]) &&  $this->nmgp_cmp_readonly["auto_turno"] == "on") { 

$auto_turno_look = "";
 if (in_array("1", $this->auto_turno_1))  { $auto_turno_look .= "<br />";} 
?>
<input type="hidden" name="auto_turno" value="<?php echo $this->form_encode_input($auto_turno) . "\">" . $auto_turno_look . ""; ?>
<?php } else { ?>

<?php

$auto_turno_look = "";
 if (in_array("1", $this->auto_turno_1))  { $auto_turno_look .= "<br />";} 
?>
<span id="id_read_on_auto_turno" class="css_auto_turno_line" style="<?php echo $sStyleReadLab_auto_turno; ?>"><?php echo $this->form_format_readonly("auto_turno", $this->form_encode_input($auto_turno_look)); ?></span><span id="id_read_off_auto_turno" class="css_read_off_auto_turno css_auto_turno_line" style="<?php echo $sStyleReadInp_auto_turno; ?>"><?php echo "<div id=\"idAjaxCheckbox_auto_turno\" style=\"display: inline-block\" class=\"css_auto_turno_line\">\r\n"; ?><TABLE cellspacing=0 cellpadding=0 border=0><TR>
  <TD class="scFormDataFontOdd css_auto_turno_line"><?php $tempOptionId = "id-opt-auto_turno" . $sc_seq_vert . "-1"; ?>
 <div class="sc switch">
 <input type=checkbox id="<?php echo $tempOptionId ?>" class="sc-ui-checkbox-auto_turno sc-ui-checkbox-auto_turno sc-js-input" name="auto_turno[]" value="1"
 alt="{type: 'checkbox', enterTab: true}"<?php $_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos']['Lookup_auto_turno'][] = '1'; ?>
<?php  if (in_array("1", $this->auto_turno_1))  { echo " checked" ;} ?> onClick="" ><span></span>
<label for="<?php echo $tempOptionId ?>"></label> </div>
</TD>
</TR></TABLE>
<?php echo "</div>\r\n"; ?></span><?php  }?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_auto_turno_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_auto_turno_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>

   <?php
    if (!isset($this->nm_new_label['dscto_gen']))
    {
        $this->nm_new_label['dscto_gen'] = "Max Dscto General (%)";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $dscto_gen = $this->dscto_gen;
   $sStyleHidden_dscto_gen = '';
   if (isset($this->nmgp_cmp_hidden['dscto_gen']) && $this->nmgp_cmp_hidden['dscto_gen'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['dscto_gen']);
       $sStyleHidden_dscto_gen = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_dscto_gen = 'display: none;';
   $sStyleReadInp_dscto_gen = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['dscto_gen']) && $this->nmgp_cmp_readonly['dscto_gen'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['dscto_gen']);
       $sStyleReadLab_dscto_gen = '';
       $sStyleReadInp_dscto_gen = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['dscto_gen']) && $this->nmgp_cmp_hidden['dscto_gen'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="dscto_gen" value="<?php echo $this->form_encode_input($dscto_gen) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_dscto_gen_line" id="hidden_field_data_dscto_gen" style="<?php echo $sStyleHidden_dscto_gen; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_dscto_gen_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_dscto_gen_label" style=""><span id="id_label_dscto_gen"><?php echo $this->nm_new_label['dscto_gen']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["dscto_gen"]) &&  $this->nmgp_cmp_readonly["dscto_gen"] == "on") { 

 ?>
<input type="hidden" name="dscto_gen" value="<?php echo $this->form_encode_input($dscto_gen) . "\">" . $dscto_gen . ""; ?>
<?php } else { ?>
<span id="id_read_on_dscto_gen" class="sc-ui-readonly-dscto_gen css_dscto_gen_line" style="<?php echo $sStyleReadLab_dscto_gen; ?>"><?php echo $this->form_format_readonly("dscto_gen", $this->form_encode_input($this->dscto_gen)); ?></span><span id="id_read_off_dscto_gen" class="css_read_off_dscto_gen<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_dscto_gen; ?>">
 <input class="sc-js-input scFormObjectOdd css_dscto_gen_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_dscto_gen" type=text name="dscto_gen" value="<?php echo $this->form_encode_input($dscto_gen) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=11"; } ?> alt="{datatype: 'integer', maxLength: 11, thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['dscto_gen']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['dscto_gen']['symbol_fmt']; ?>, allowNegative: false, onlyNegative: false, negativePos: <?php echo (4 == $this->field_config['dscto_gen']['format_neg'] ? "'suffix'" : "'prefix'") ?>, alignment: 'left', enterTab: true, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_dscto_gen_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_dscto_gen_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>

   <?php
    if (!isset($this->nm_new_label['valor_consignacion']))
    {
        $this->nm_new_label['valor_consignacion'] = "Valor Max en Caja";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $valor_consignacion = $this->valor_consignacion;
   $sStyleHidden_valor_consignacion = '';
   if (isset($this->nmgp_cmp_hidden['valor_consignacion']) && $this->nmgp_cmp_hidden['valor_consignacion'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['valor_consignacion']);
       $sStyleHidden_valor_consignacion = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_valor_consignacion = 'display: none;';
   $sStyleReadInp_valor_consignacion = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['valor_consignacion']) && $this->nmgp_cmp_readonly['valor_consignacion'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['valor_consignacion']);
       $sStyleReadLab_valor_consignacion = '';
       $sStyleReadInp_valor_consignacion = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['valor_consignacion']) && $this->nmgp_cmp_hidden['valor_consignacion'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="valor_consignacion" value="<?php echo $this->form_encode_input($valor_consignacion) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_valor_consignacion_line" id="hidden_field_data_valor_consignacion" style="<?php echo $sStyleHidden_valor_consignacion; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_valor_consignacion_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_valor_consignacion_label" style=""><span id="id_label_valor_consignacion"><?php echo $this->nm_new_label['valor_consignacion']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["valor_consignacion"]) &&  $this->nmgp_cmp_readonly["valor_consignacion"] == "on") { 

 ?>
<input type="hidden" name="valor_consignacion" value="<?php echo $this->form_encode_input($valor_consignacion) . "\">" . $valor_consignacion . ""; ?>
<?php } else { ?>
<span id="id_read_on_valor_consignacion" class="sc-ui-readonly-valor_consignacion css_valor_consignacion_line" style="<?php echo $sStyleReadLab_valor_consignacion; ?>"><?php echo $this->form_format_readonly("valor_consignacion", $this->form_encode_input($this->valor_consignacion)); ?></span><span id="id_read_off_valor_consignacion" class="css_read_off_valor_consignacion<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_valor_consignacion; ?>">
 <input class="sc-js-input scFormObjectOdd css_valor_consignacion_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_valor_consignacion" type=text name="valor_consignacion" value="<?php echo $this->form_encode_input($valor_consignacion) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=11"; } ?> alt="{datatype: 'integer', maxLength: 11, thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['valor_consignacion']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['valor_consignacion']['symbol_fmt']; ?>, allowNegative: false, onlyNegative: false, negativePos: <?php echo (4 == $this->field_config['valor_consignacion']['format_neg'] ? "'suffix'" : "'prefix'") ?>, alignment: 'left', enterTab: true, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
<span class="scFormPopupBubble" style="display: inline-block"><span class="scFormPopupTrigger"><?php echo nmButtonOutput($this->arr_buttons, "bfieldhelp", "return false;", "return false;", "", "", "", "", "", "", "", $this->Ini->path_botoes, "", "", "", "", "");?>
</span><table class="scFormPopup"><tbody><?php
if (isset($_SESSION['scriptcase']['reg_conf']['html_dir']) && $_SESSION['scriptcase']['reg_conf']['html_dir'] == " DIR='RTL'") {
?>
<tr><td class="scFormPopupTopRight scFormPopupCorner"></td><td class="scFormPopupTop"></td><td class="scFormPopupTopLeft scFormPopupCorner"></td></tr><tr><td class="scFormPopupRight"></td><td class="scFormPopupContent">Este valor permite controlar el monto máximo de Efectivo que puede tener un cajero.</td><td class="scFormPopupLeft"></td></tr><tr><td class="scFormPopupBottomRight scFormPopupCorner"></td><td class="scFormPopupBottom"><img src="<?php echo $this->Ini->path_icones . '/' . $this->Ini->Bubble_tail; ?>" /></td><td class="scFormPopupBottomLeft scFormPopupCorner"></td></tr><?php
} else {
?>
<tr><td class="scFormPopupTopLeft scFormPopupCorner"></td><td class="scFormPopupTop"></td><td class="scFormPopupTopRight scFormPopupCorner"></td></tr><tr><td class="scFormPopupLeft"></td><td class="scFormPopupContent">Este valor permite controlar el monto máximo de Efectivo que puede tener un cajero.</td><td class="scFormPopupRight"></td></tr><tr><td class="scFormPopupBottomLeft scFormPopupCorner"></td><td class="scFormPopupBottom"><img src="<?php echo $this->Ini->path_icones . '/' . $this->Ini->Bubble_tail; ?>" /></td><td class="scFormPopupBottomRight scFormPopupCorner"></td></tr><?php
}
?>
</tbody></table></span></td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_valor_consignacion_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_valor_consignacion_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 






<?php $sStyleHidden_reporte_dumb = ('' == $sStyleHidden_reporte) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_reporte_dumb" style="<?php echo $sStyleHidden_reporte_dumb; ?>"></TD>
<?php $sStyleHidden_auto_turno_dumb = ('' == $sStyleHidden_auto_turno) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_auto_turno_dumb" style="<?php echo $sStyleHidden_auto_turno_dumb; ?>"></TD>
<?php $sStyleHidden_dscto_gen_dumb = ('' == $sStyleHidden_dscto_gen) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_dscto_gen_dumb" style="<?php echo $sStyleHidden_dscto_gen_dumb; ?>"></TD>
<?php $sStyleHidden_valor_consignacion_dumb = ('' == $sStyleHidden_valor_consignacion) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_valor_consignacion_dumb" style="<?php echo $sStyleHidden_valor_consignacion_dumb; ?>"></TD>
   </tr>
<?php $sc_hidden_no = 1; ?>
</TABLE></div><!-- bloco_f -->
   </td>
   </tr></table>
   <a name="bloco_1"></a>
   <table width="100%" height="100%" cellpadding="0" cellspacing=0><tr valign="top"><td width="100%" height="">
<div id="div_hidden_bloco_1"><!-- bloco_c -->
<TABLE align="center" id="hidden_bloco_1" class="scFormTable<?php echo $this->classes_100perc_fields['table'] ?>" width="100%" style="height: 100%;">   <tr>


    <TD colspan="4" height="20" class="scFormBlock">
     <TABLE style="padding: 0px; spacing: 0px; border-width: 0px;" width="100%" height="100%">
      <TR>
       <TD align="" valign="" class="scFormBlockFont"><?php if ('' != $this->Ini->Block_img_exp && '' != $this->Ini->Block_img_col && !$this->Ini->Export_img_zip) { echo "<table style=\"border-collapse: collapse; height: 100%; width: 100%\"><tr><td style=\"vertical-align: middle; border-width: 0px; padding: 0px 2px 0px 0px\"><img id=\"SC_blk_pdf1\" src=\"" . $this->Ini->path_icones . "/" . $this->Ini->Block_img_col . "\" style=\"border: 0px; float: left\" class=\"sc-ui-block-control\"></td><td style=\"border-width: 0px; padding: 0px; width: 100%;\" class=\"scFormBlockAlign\">"; } ?>DATOS DE UBICACION Y CONTACTO<?php if ('' != $this->Ini->Block_img_exp && '' != $this->Ini->Block_img_col && !$this->Ini->Export_img_zip) { echo "</td></tr></table>"; } ?></TD>
       
      </TR>
     </TABLE>
    </TD>




   </tr>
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

    <TD class="scFormDataOdd css_departamento_line" id="hidden_field_data_departamento" style="<?php echo $sStyleHidden_departamento; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_departamento_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_departamento_label" style=""><span id="id_label_departamento"><?php echo $this->nm_new_label['departamento']; ?></span></span><br>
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
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos']['Lookup_departamento']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos']['Lookup_departamento'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos']['Lookup_departamento']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos']['Lookup_departamento'] = array(); 
    }

   $old_value_dscto_gen = $this->dscto_gen;
   $old_value_valor_consignacion = $this->valor_consignacion;
   $old_value_departamento = $this->departamento;
   $old_value_municipio = $this->municipio;
   $old_value_ext = $this->ext;
   $old_value_num_personas = $this->num_personas;
   $old_value_bodega_inv = $this->bodega_inv;
   $old_value_bodega_con = $this->bodega_con;
   $old_value_resp_dev = $this->resp_dev;
   $old_value_resp_dev1 = $this->resp_dev1;
   $old_value_resp_cupos = $this->resp_cupos;
   $old_value_resp_cupos1 = $this->resp_cupos1;
   $old_value_vlr_max_inv = $this->vlr_max_inv;
   $old_value_margen_inv = $this->margen_inv;
   $old_value_codigoempresa = $this->codigoempresa;
   $this->nm_tira_formatacao();

   $this->nm_clear_val("departamento");

   $unformatted_value_dscto_gen = $this->dscto_gen;
   $unformatted_value_valor_consignacion = $this->valor_consignacion;
   $unformatted_value_departamento = $this->departamento;
   $unformatted_value_municipio = $this->municipio;
   $unformatted_value_ext = $this->ext;
   $unformatted_value_num_personas = $this->num_personas;
   $unformatted_value_bodega_inv = $this->bodega_inv;
   $unformatted_value_bodega_con = $this->bodega_con;
   $unformatted_value_resp_dev = $this->resp_dev;
   $unformatted_value_resp_dev1 = $this->resp_dev1;
   $unformatted_value_resp_cupos = $this->resp_cupos;
   $unformatted_value_resp_cupos1 = $this->resp_cupos1;
   $unformatted_value_vlr_max_inv = $this->vlr_max_inv;
   $unformatted_value_margen_inv = $this->margen_inv;
   $unformatted_value_codigoempresa = $this->codigoempresa;

   $distribuir_val_str = "";
   if (!empty($this->distribuir))
   {
       if (is_array($this->distribuir))
       {
           $Tmp_array = $this->distribuir;
       }
       else
       {
           $Tmp_array = explode(";", $this->distribuir);
       }
       $distribuir_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $distribuir_val_str)
          {
             $distribuir_val_str .= ", ";
          }
          $distribuir_val_str .= $Tmp_val_cmp;
       }
   }
   $auto_turno_val_str = "";
   if (!empty($this->auto_turno))
   {
       if (is_array($this->auto_turno))
       {
           $Tmp_array = $this->auto_turno;
       }
       else
       {
           $Tmp_array = explode(";", $this->auto_turno);
       }
       $auto_turno_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $auto_turno_val_str)
          {
             $auto_turno_val_str .= ", ";
          }
          $auto_turno_val_str .= $Tmp_val_cmp;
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
   $autoriza_req_val_str = "''";
   if (!empty($this->autoriza_req))
   {
       if (is_array($this->autoriza_req))
       {
           $Tmp_array = $this->autoriza_req;
       }
       else
       {
           $Tmp_array = explode(",", $this->autoriza_req);
       }
       $autoriza_req_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $autoriza_req_val_str)
          {
             $autoriza_req_val_str .= ", ";
          }
          $autoriza_req_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $autoriza_val_str = "";
   if (!empty($this->autoriza))
   {
       if (is_array($this->autoriza))
       {
           $Tmp_array = $this->autoriza;
       }
       else
       {
           $Tmp_array = explode(";", $this->autoriza);
       }
       $autoriza_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $autoriza_val_str)
          {
             $autoriza_val_str .= ", ";
          }
          $autoriza_val_str .= $Tmp_val_cmp;
       }
   }
   $permiso_crear_req_val_str = "";
   if (!empty($this->permiso_crear_req))
   {
       if (is_array($this->permiso_crear_req))
       {
           $Tmp_array = $this->permiso_crear_req;
       }
       else
       {
           $Tmp_array = explode(";", $this->permiso_crear_req);
       }
       $permiso_crear_req_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $permiso_crear_req_val_str)
          {
             $permiso_crear_req_val_str .= ", ";
          }
          $permiso_crear_req_val_str .= $Tmp_val_cmp;
       }
   }
   $aprobador_rq_val_str = "''";
   if (!empty($this->aprobador_rq))
   {
       if (is_array($this->aprobador_rq))
       {
           $Tmp_array = $this->aprobador_rq;
       }
       else
       {
           $Tmp_array = explode(",", $this->aprobador_rq);
       }
       $aprobador_rq_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $aprobador_rq_val_str)
          {
             $aprobador_rq_val_str .= ", ";
          }
          $aprobador_rq_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $nm_comando = "SELECT iddepartamento, nombre FROM departamento WHERE iddepartamento = '" . substr($this->Db->qstr($this->departamento), 1, -1) . "' ORDER BY nombre";

   $this->dscto_gen = $old_value_dscto_gen;
   $this->valor_consignacion = $old_value_valor_consignacion;
   $this->departamento = $old_value_departamento;
   $this->municipio = $old_value_municipio;
   $this->ext = $old_value_ext;
   $this->num_personas = $old_value_num_personas;
   $this->bodega_inv = $old_value_bodega_inv;
   $this->bodega_con = $old_value_bodega_con;
   $this->resp_dev = $old_value_resp_dev;
   $this->resp_dev1 = $old_value_resp_dev1;
   $this->resp_cupos = $old_value_resp_cupos;
   $this->resp_cupos1 = $old_value_resp_cupos1;
   $this->vlr_max_inv = $old_value_vlr_max_inv;
   $this->margen_inv = $old_value_margen_inv;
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
              $_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos']['Lookup_departamento'][] = $rs->fields[0];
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
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=40"; } ?> style="display: none" alt="{datatype: 'integer', maxLength: 40, thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['departamento']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['departamento']['symbol_fmt']; ?>, allowNegative: false, onlyNegative: false, negativePos: <?php echo (4 == $this->field_config['departamento']['format_neg'] ? "'suffix'" : "'prefix'") ?>, enterTab: true, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" >
<?php
$aRecData['departamento'] = $this->departamento;
$aLookup = array();
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos']['Lookup_departamento']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos']['Lookup_departamento'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos']['Lookup_departamento']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos']['Lookup_departamento'] = array(); 
    }

   $old_value_dscto_gen = $this->dscto_gen;
   $old_value_valor_consignacion = $this->valor_consignacion;
   $old_value_departamento = $this->departamento;
   $old_value_municipio = $this->municipio;
   $old_value_ext = $this->ext;
   $old_value_num_personas = $this->num_personas;
   $old_value_bodega_inv = $this->bodega_inv;
   $old_value_bodega_con = $this->bodega_con;
   $old_value_resp_dev = $this->resp_dev;
   $old_value_resp_dev1 = $this->resp_dev1;
   $old_value_resp_cupos = $this->resp_cupos;
   $old_value_resp_cupos1 = $this->resp_cupos1;
   $old_value_vlr_max_inv = $this->vlr_max_inv;
   $old_value_margen_inv = $this->margen_inv;
   $old_value_codigoempresa = $this->codigoempresa;
   $this->nm_tira_formatacao();

   $this->nm_clear_val("departamento");

   $unformatted_value_dscto_gen = $this->dscto_gen;
   $unformatted_value_valor_consignacion = $this->valor_consignacion;
   $unformatted_value_departamento = $this->departamento;
   $unformatted_value_municipio = $this->municipio;
   $unformatted_value_ext = $this->ext;
   $unformatted_value_num_personas = $this->num_personas;
   $unformatted_value_bodega_inv = $this->bodega_inv;
   $unformatted_value_bodega_con = $this->bodega_con;
   $unformatted_value_resp_dev = $this->resp_dev;
   $unformatted_value_resp_dev1 = $this->resp_dev1;
   $unformatted_value_resp_cupos = $this->resp_cupos;
   $unformatted_value_resp_cupos1 = $this->resp_cupos1;
   $unformatted_value_vlr_max_inv = $this->vlr_max_inv;
   $unformatted_value_margen_inv = $this->margen_inv;
   $unformatted_value_codigoempresa = $this->codigoempresa;

   $distribuir_val_str = "";
   if (!empty($this->distribuir))
   {
       if (is_array($this->distribuir))
       {
           $Tmp_array = $this->distribuir;
       }
       else
       {
           $Tmp_array = explode(";", $this->distribuir);
       }
       $distribuir_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $distribuir_val_str)
          {
             $distribuir_val_str .= ", ";
          }
          $distribuir_val_str .= $Tmp_val_cmp;
       }
   }
   $auto_turno_val_str = "";
   if (!empty($this->auto_turno))
   {
       if (is_array($this->auto_turno))
       {
           $Tmp_array = $this->auto_turno;
       }
       else
       {
           $Tmp_array = explode(";", $this->auto_turno);
       }
       $auto_turno_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $auto_turno_val_str)
          {
             $auto_turno_val_str .= ", ";
          }
          $auto_turno_val_str .= $Tmp_val_cmp;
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
   $autoriza_req_val_str = "''";
   if (!empty($this->autoriza_req))
   {
       if (is_array($this->autoriza_req))
       {
           $Tmp_array = $this->autoriza_req;
       }
       else
       {
           $Tmp_array = explode(",", $this->autoriza_req);
       }
       $autoriza_req_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $autoriza_req_val_str)
          {
             $autoriza_req_val_str .= ", ";
          }
          $autoriza_req_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $autoriza_val_str = "";
   if (!empty($this->autoriza))
   {
       if (is_array($this->autoriza))
       {
           $Tmp_array = $this->autoriza;
       }
       else
       {
           $Tmp_array = explode(";", $this->autoriza);
       }
       $autoriza_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $autoriza_val_str)
          {
             $autoriza_val_str .= ", ";
          }
          $autoriza_val_str .= $Tmp_val_cmp;
       }
   }
   $permiso_crear_req_val_str = "";
   if (!empty($this->permiso_crear_req))
   {
       if (is_array($this->permiso_crear_req))
       {
           $Tmp_array = $this->permiso_crear_req;
       }
       else
       {
           $Tmp_array = explode(";", $this->permiso_crear_req);
       }
       $permiso_crear_req_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $permiso_crear_req_val_str)
          {
             $permiso_crear_req_val_str .= ", ";
          }
          $permiso_crear_req_val_str .= $Tmp_val_cmp;
       }
   }
   $aprobador_rq_val_str = "''";
   if (!empty($this->aprobador_rq))
   {
       if (is_array($this->aprobador_rq))
       {
           $Tmp_array = $this->aprobador_rq;
       }
       else
       {
           $Tmp_array = explode(",", $this->aprobador_rq);
       }
       $aprobador_rq_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $aprobador_rq_val_str)
          {
             $aprobador_rq_val_str .= ", ";
          }
          $aprobador_rq_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $nm_comando = "SELECT iddepartamento, nombre FROM departamento WHERE iddepartamento = '" . substr($this->Db->qstr($this->departamento), 1, -1) . "' ORDER BY nombre";

   $this->dscto_gen = $old_value_dscto_gen;
   $this->valor_consignacion = $old_value_valor_consignacion;
   $this->departamento = $old_value_departamento;
   $this->municipio = $old_value_municipio;
   $this->ext = $old_value_ext;
   $this->num_personas = $old_value_num_personas;
   $this->bodega_inv = $old_value_bodega_inv;
   $this->bodega_con = $old_value_bodega_con;
   $this->resp_dev = $old_value_resp_dev;
   $this->resp_dev1 = $old_value_resp_dev1;
   $this->resp_cupos = $old_value_resp_cupos;
   $this->resp_cupos1 = $old_value_resp_cupos1;
   $this->vlr_max_inv = $old_value_vlr_max_inv;
   $this->margen_inv = $old_value_margen_inv;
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
              $_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos']['Lookup_departamento'][] = $rs->fields[0];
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
<select id="id_ac_departamento" class="scFormObjectOdd sc-ui-autocomp-departamento css_departamento_obj sc-js-input"><?php if ('' != $unformatted_value_departamento) { ?><option value="<?php echo $unformatted_value_departamento ?>" selected><?php echo $sAutocompValue ?></option><?php } ?></select></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_departamento_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_departamento_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>

   <?php
    if (!isset($this->nm_new_label['cod_dane_dpto']))
    {
        $this->nm_new_label['cod_dane_dpto'] = "Cod Dane Dpto";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $cod_dane_dpto = $this->cod_dane_dpto;
   $sStyleHidden_cod_dane_dpto = '';
   if (isset($this->nmgp_cmp_hidden['cod_dane_dpto']) && $this->nmgp_cmp_hidden['cod_dane_dpto'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['cod_dane_dpto']);
       $sStyleHidden_cod_dane_dpto = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_cod_dane_dpto = 'display: none;';
   $sStyleReadInp_cod_dane_dpto = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['cod_dane_dpto']) && $this->nmgp_cmp_readonly['cod_dane_dpto'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['cod_dane_dpto']);
       $sStyleReadLab_cod_dane_dpto = '';
       $sStyleReadInp_cod_dane_dpto = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['cod_dane_dpto']) && $this->nmgp_cmp_hidden['cod_dane_dpto'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="cod_dane_dpto" value="<?php echo $this->form_encode_input($cod_dane_dpto) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_cod_dane_dpto_line" id="hidden_field_data_cod_dane_dpto" style="<?php echo $sStyleHidden_cod_dane_dpto; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_cod_dane_dpto_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_cod_dane_dpto_label" style=""><span id="id_label_cod_dane_dpto"><?php echo $this->nm_new_label['cod_dane_dpto']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["cod_dane_dpto"]) &&  $this->nmgp_cmp_readonly["cod_dane_dpto"] == "on") { 

 ?>
<input type="hidden" name="cod_dane_dpto" value="<?php echo $this->form_encode_input($cod_dane_dpto) . "\">" . $cod_dane_dpto . ""; ?>
<?php } else { ?>
<span id="id_read_on_cod_dane_dpto" class="sc-ui-readonly-cod_dane_dpto css_cod_dane_dpto_line" style="<?php echo $sStyleReadLab_cod_dane_dpto; ?>"><?php echo $this->form_format_readonly("cod_dane_dpto", $this->form_encode_input($this->cod_dane_dpto)); ?></span><span id="id_read_off_cod_dane_dpto" class="css_read_off_cod_dane_dpto<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_cod_dane_dpto; ?>">
 <input class="sc-js-input scFormObjectOdd css_cod_dane_dpto_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_cod_dane_dpto" type=text name="cod_dane_dpto" value="<?php echo $this->form_encode_input($cod_dane_dpto) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=11"; } ?> maxlength=11 alt="{datatype: 'text', maxLength: 11, allowedChars: '<?php echo $this->allowedCharsCharset("") ?>', lettersCase: '', enterTab: true, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_cod_dane_dpto_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_cod_dane_dpto_text"></span></td></tr></table></td></tr></table> </TD>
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

    <TD class="scFormDataOdd css_municipio_line" id="hidden_field_data_municipio" style="<?php echo $sStyleHidden_municipio; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_municipio_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_municipio_label" style=""><span id="id_label_municipio"><?php echo $this->nm_new_label['municipio']; ?></span></span><br>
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
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos']['Lookup_municipio']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos']['Lookup_municipio'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos']['Lookup_municipio']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos']['Lookup_municipio'] = array(); 
    }

   $old_value_dscto_gen = $this->dscto_gen;
   $old_value_valor_consignacion = $this->valor_consignacion;
   $old_value_departamento = $this->departamento;
   $old_value_municipio = $this->municipio;
   $old_value_ext = $this->ext;
   $old_value_num_personas = $this->num_personas;
   $old_value_bodega_inv = $this->bodega_inv;
   $old_value_bodega_con = $this->bodega_con;
   $old_value_resp_dev = $this->resp_dev;
   $old_value_resp_dev1 = $this->resp_dev1;
   $old_value_resp_cupos = $this->resp_cupos;
   $old_value_resp_cupos1 = $this->resp_cupos1;
   $old_value_vlr_max_inv = $this->vlr_max_inv;
   $old_value_margen_inv = $this->margen_inv;
   $old_value_codigoempresa = $this->codigoempresa;
   $this->nm_tira_formatacao();

   $this->nm_clear_val("municipio");

   $unformatted_value_dscto_gen = $this->dscto_gen;
   $unformatted_value_valor_consignacion = $this->valor_consignacion;
   $unformatted_value_departamento = $this->departamento;
   $unformatted_value_municipio = $this->municipio;
   $unformatted_value_ext = $this->ext;
   $unformatted_value_num_personas = $this->num_personas;
   $unformatted_value_bodega_inv = $this->bodega_inv;
   $unformatted_value_bodega_con = $this->bodega_con;
   $unformatted_value_resp_dev = $this->resp_dev;
   $unformatted_value_resp_dev1 = $this->resp_dev1;
   $unformatted_value_resp_cupos = $this->resp_cupos;
   $unformatted_value_resp_cupos1 = $this->resp_cupos1;
   $unformatted_value_vlr_max_inv = $this->vlr_max_inv;
   $unformatted_value_margen_inv = $this->margen_inv;
   $unformatted_value_codigoempresa = $this->codigoempresa;

   $nm_comando = "SELECT idmunicipios, nombremunicipio FROM municipio WHERE (iddepartamento='$this->departamento') AND idmunicipios = '" . substr($this->Db->qstr($this->municipio), 1, -1) . "' ORDER BY nombremunicipio";

   $this->dscto_gen = $old_value_dscto_gen;
   $this->valor_consignacion = $old_value_valor_consignacion;
   $this->departamento = $old_value_departamento;
   $this->municipio = $old_value_municipio;
   $this->ext = $old_value_ext;
   $this->num_personas = $old_value_num_personas;
   $this->bodega_inv = $old_value_bodega_inv;
   $this->bodega_con = $old_value_bodega_con;
   $this->resp_dev = $old_value_resp_dev;
   $this->resp_dev1 = $old_value_resp_dev1;
   $this->resp_cupos = $old_value_resp_cupos;
   $this->resp_cupos1 = $old_value_resp_cupos1;
   $this->vlr_max_inv = $old_value_vlr_max_inv;
   $this->margen_inv = $old_value_margen_inv;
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
              $_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos']['Lookup_municipio'][] = $rs->fields[0];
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
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=40"; } ?> style="display: none" alt="{datatype: 'integer', maxLength: 40, thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['municipio']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['municipio']['symbol_fmt']; ?>, allowNegative: false, onlyNegative: false, negativePos: <?php echo (4 == $this->field_config['municipio']['format_neg'] ? "'suffix'" : "'prefix'") ?>, enterTab: true, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" >
<?php
$aRecData['municipio'] = $this->municipio;
$aLookup = array();
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos']['Lookup_municipio']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos']['Lookup_municipio'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos']['Lookup_municipio']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos']['Lookup_municipio'] = array(); 
    }

   $old_value_dscto_gen = $this->dscto_gen;
   $old_value_valor_consignacion = $this->valor_consignacion;
   $old_value_departamento = $this->departamento;
   $old_value_municipio = $this->municipio;
   $old_value_ext = $this->ext;
   $old_value_num_personas = $this->num_personas;
   $old_value_bodega_inv = $this->bodega_inv;
   $old_value_bodega_con = $this->bodega_con;
   $old_value_resp_dev = $this->resp_dev;
   $old_value_resp_dev1 = $this->resp_dev1;
   $old_value_resp_cupos = $this->resp_cupos;
   $old_value_resp_cupos1 = $this->resp_cupos1;
   $old_value_vlr_max_inv = $this->vlr_max_inv;
   $old_value_margen_inv = $this->margen_inv;
   $old_value_codigoempresa = $this->codigoempresa;
   $this->nm_tira_formatacao();

   $this->nm_clear_val("municipio");

   $unformatted_value_dscto_gen = $this->dscto_gen;
   $unformatted_value_valor_consignacion = $this->valor_consignacion;
   $unformatted_value_departamento = $this->departamento;
   $unformatted_value_municipio = $this->municipio;
   $unformatted_value_ext = $this->ext;
   $unformatted_value_num_personas = $this->num_personas;
   $unformatted_value_bodega_inv = $this->bodega_inv;
   $unformatted_value_bodega_con = $this->bodega_con;
   $unformatted_value_resp_dev = $this->resp_dev;
   $unformatted_value_resp_dev1 = $this->resp_dev1;
   $unformatted_value_resp_cupos = $this->resp_cupos;
   $unformatted_value_resp_cupos1 = $this->resp_cupos1;
   $unformatted_value_vlr_max_inv = $this->vlr_max_inv;
   $unformatted_value_margen_inv = $this->margen_inv;
   $unformatted_value_codigoempresa = $this->codigoempresa;

   $nm_comando = "SELECT idmunicipios, nombremunicipio FROM municipio WHERE (iddepartamento='$this->departamento') AND idmunicipios = '" . substr($this->Db->qstr($this->municipio), 1, -1) . "' ORDER BY nombremunicipio";

   $this->dscto_gen = $old_value_dscto_gen;
   $this->valor_consignacion = $old_value_valor_consignacion;
   $this->departamento = $old_value_departamento;
   $this->municipio = $old_value_municipio;
   $this->ext = $old_value_ext;
   $this->num_personas = $old_value_num_personas;
   $this->bodega_inv = $old_value_bodega_inv;
   $this->bodega_con = $old_value_bodega_con;
   $this->resp_dev = $old_value_resp_dev;
   $this->resp_dev1 = $old_value_resp_dev1;
   $this->resp_cupos = $old_value_resp_cupos;
   $this->resp_cupos1 = $old_value_resp_cupos1;
   $this->vlr_max_inv = $old_value_vlr_max_inv;
   $this->margen_inv = $old_value_margen_inv;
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
              $_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos']['Lookup_municipio'][] = $rs->fields[0];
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
<select id="id_ac_municipio" class="scFormObjectOdd sc-ui-autocomp-municipio css_municipio_obj sc-js-input"><?php if ('' != $unformatted_value_municipio) { ?><option value="<?php echo $unformatted_value_municipio ?>" selected><?php echo $sAutocompValue ?></option><?php } ?></select></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_municipio_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_municipio_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>

   <?php
    if (!isset($this->nm_new_label['cod_dane_mun']))
    {
        $this->nm_new_label['cod_dane_mun'] = "Cod Dane Mun";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $cod_dane_mun = $this->cod_dane_mun;
   $sStyleHidden_cod_dane_mun = '';
   if (isset($this->nmgp_cmp_hidden['cod_dane_mun']) && $this->nmgp_cmp_hidden['cod_dane_mun'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['cod_dane_mun']);
       $sStyleHidden_cod_dane_mun = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_cod_dane_mun = 'display: none;';
   $sStyleReadInp_cod_dane_mun = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['cod_dane_mun']) && $this->nmgp_cmp_readonly['cod_dane_mun'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['cod_dane_mun']);
       $sStyleReadLab_cod_dane_mun = '';
       $sStyleReadInp_cod_dane_mun = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['cod_dane_mun']) && $this->nmgp_cmp_hidden['cod_dane_mun'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="cod_dane_mun" value="<?php echo $this->form_encode_input($cod_dane_mun) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_cod_dane_mun_line" id="hidden_field_data_cod_dane_mun" style="<?php echo $sStyleHidden_cod_dane_mun; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_cod_dane_mun_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_cod_dane_mun_label" style=""><span id="id_label_cod_dane_mun"><?php echo $this->nm_new_label['cod_dane_mun']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["cod_dane_mun"]) &&  $this->nmgp_cmp_readonly["cod_dane_mun"] == "on") { 

 ?>
<input type="hidden" name="cod_dane_mun" value="<?php echo $this->form_encode_input($cod_dane_mun) . "\">" . $cod_dane_mun . ""; ?>
<?php } else { ?>
<span id="id_read_on_cod_dane_mun" class="sc-ui-readonly-cod_dane_mun css_cod_dane_mun_line" style="<?php echo $sStyleReadLab_cod_dane_mun; ?>"><?php echo $this->form_format_readonly("cod_dane_mun", $this->form_encode_input($this->cod_dane_mun)); ?></span><span id="id_read_off_cod_dane_mun" class="css_read_off_cod_dane_mun<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_cod_dane_mun; ?>">
 <input class="sc-js-input scFormObjectOdd css_cod_dane_mun_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_cod_dane_mun" type=text name="cod_dane_mun" value="<?php echo $this->form_encode_input($cod_dane_mun) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=11"; } ?> maxlength=11 alt="{datatype: 'text', maxLength: 11, allowedChars: '<?php echo $this->allowedCharsCharset("") ?>', lettersCase: '', enterTab: true, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_cod_dane_mun_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_cod_dane_mun_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php $sStyleHidden_departamento_dumb = ('' == $sStyleHidden_departamento) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_departamento_dumb" style="<?php echo $sStyleHidden_departamento_dumb; ?>"></TD>
<?php $sStyleHidden_cod_dane_dpto_dumb = ('' == $sStyleHidden_cod_dane_dpto) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_cod_dane_dpto_dumb" style="<?php echo $sStyleHidden_cod_dane_dpto_dumb; ?>"></TD>
<?php $sStyleHidden_municipio_dumb = ('' == $sStyleHidden_municipio) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_municipio_dumb" style="<?php echo $sStyleHidden_municipio_dumb; ?>"></TD>
<?php $sStyleHidden_cod_dane_mun_dumb = ('' == $sStyleHidden_cod_dane_mun) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_cod_dane_mun_dumb" style="<?php echo $sStyleHidden_cod_dane_mun_dumb; ?>"></TD>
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

    <TD class="scFormDataOdd css_direccion_line" id="hidden_field_data_direccion" style="<?php echo $sStyleHidden_direccion; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_direccion_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_direccion_label" style=""><span id="id_label_direccion"><?php echo $this->nm_new_label['direccion']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["direccion"]) &&  $this->nmgp_cmp_readonly["direccion"] == "on") { 

 ?>
<input type="hidden" name="direccion" value="<?php echo $this->form_encode_input($direccion) . "\">" . $direccion . ""; ?>
<?php } else { ?>
<span id="id_read_on_direccion" class="sc-ui-readonly-direccion css_direccion_line" style="<?php echo $sStyleReadLab_direccion; ?>"><?php echo $this->form_format_readonly("direccion", $this->form_encode_input($this->direccion)); ?></span><span id="id_read_off_direccion" class="css_read_off_direccion<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_direccion; ?>">
 <input class="sc-js-input scFormObjectOdd css_direccion_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_direccion" type=text name="direccion" value="<?php echo $this->form_encode_input($direccion) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=40"; } ?> maxlength=40 alt="{datatype: 'text', maxLength: 40, allowedChars: '<?php echo $this->allowedCharsCharset("") ?>', lettersCase: '', enterTab: true, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_direccion_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_direccion_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>

   <?php
    if (!isset($this->nm_new_label['telempresa']))
    {
        $this->nm_new_label['telempresa'] = "Telefono";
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

    <TD class="scFormDataOdd css_telempresa_line" id="hidden_field_data_telempresa" style="<?php echo $sStyleHidden_telempresa; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_telempresa_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_telempresa_label" style=""><span id="id_label_telempresa"><?php echo $this->nm_new_label['telempresa']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["telempresa"]) &&  $this->nmgp_cmp_readonly["telempresa"] == "on") { 

 ?>
<input type="hidden" name="telempresa" value="<?php echo $this->form_encode_input($telempresa) . "\">" . $telempresa . ""; ?>
<?php } else { ?>
<span id="id_read_on_telempresa" class="sc-ui-readonly-telempresa css_telempresa_line" style="<?php echo $sStyleReadLab_telempresa; ?>"><?php echo $this->form_format_readonly("telempresa", $this->form_encode_input($this->telempresa)); ?></span><span id="id_read_off_telempresa" class="css_read_off_telempresa<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_telempresa; ?>">
 <input class="sc-js-input scFormObjectOdd css_telempresa_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_telempresa" type=text name="telempresa" value="<?php echo $this->form_encode_input($telempresa) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=30"; } ?> maxlength=12 alt="{datatype: 'text', maxLength: 12, allowedChars: '<?php echo $this->allowedCharsCharset("0123456789") ?>', lettersCase: '', enterTab: true, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_telempresa_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_telempresa_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>

   <?php
    if (!isset($this->nm_new_label['ext']))
    {
        $this->nm_new_label['ext'] = "Ext";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $ext = $this->ext;
   $sStyleHidden_ext = '';
   if (isset($this->nmgp_cmp_hidden['ext']) && $this->nmgp_cmp_hidden['ext'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['ext']);
       $sStyleHidden_ext = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_ext = 'display: none;';
   $sStyleReadInp_ext = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['ext']) && $this->nmgp_cmp_readonly['ext'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['ext']);
       $sStyleReadLab_ext = '';
       $sStyleReadInp_ext = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['ext']) && $this->nmgp_cmp_hidden['ext'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="ext" value="<?php echo $this->form_encode_input($ext) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_ext_line" id="hidden_field_data_ext" style="<?php echo $sStyleHidden_ext; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_ext_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_ext_label" style=""><span id="id_label_ext"><?php echo $this->nm_new_label['ext']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["ext"]) &&  $this->nmgp_cmp_readonly["ext"] == "on") { 

 ?>
<input type="hidden" name="ext" value="<?php echo $this->form_encode_input($ext) . "\">" . $ext . ""; ?>
<?php } else { ?>
<span id="id_read_on_ext" class="sc-ui-readonly-ext css_ext_line" style="<?php echo $sStyleReadLab_ext; ?>"><?php echo $this->form_format_readonly("ext", $this->form_encode_input($this->ext)); ?></span><span id="id_read_off_ext" class="css_read_off_ext<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_ext; ?>">
 <input class="sc-js-input scFormObjectOdd css_ext_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_ext" type=text name="ext" value="<?php echo $this->form_encode_input($ext) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=4"; } ?> alt="{datatype: 'integer', maxLength: 4, thousandsSep: '', thousandsFormat: <?php echo $this->field_config['ext']['symbol_fmt']; ?>, allowNegative: false, onlyNegative: false, negativePos: <?php echo (4 == $this->field_config['ext']['format_neg'] ? "'suffix'" : "'prefix'") ?>, alignment: 'left', enterTab: true, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_ext_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_ext_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>

   <?php
    if (!isset($this->nm_new_label['movil']))
    {
        $this->nm_new_label['movil'] = "Movil";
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

    <TD class="scFormDataOdd css_movil_line" id="hidden_field_data_movil" style="<?php echo $sStyleHidden_movil; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_movil_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_movil_label" style=""><span id="id_label_movil"><?php echo $this->nm_new_label['movil']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["movil"]) &&  $this->nmgp_cmp_readonly["movil"] == "on") { 

 ?>
<input type="hidden" name="movil" value="<?php echo $this->form_encode_input($movil) . "\">" . $movil . ""; ?>
<?php } else { ?>
<span id="id_read_on_movil" class="sc-ui-readonly-movil css_movil_line" style="<?php echo $sStyleReadLab_movil; ?>"><?php echo $this->form_format_readonly("movil", $this->form_encode_input($this->movil)); ?></span><span id="id_read_off_movil" class="css_read_off_movil<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_movil; ?>">
 <input class="sc-js-input scFormObjectOdd css_movil_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_movil" type=text name="movil" value="<?php echo $this->form_encode_input($movil) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=30"; } ?> maxlength=30 alt="{datatype: 'text', maxLength: 30, allowedChars: '<?php echo $this->allowedCharsCharset("") ?>', lettersCase: '', enterTab: true, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_movil_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_movil_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php $sStyleHidden_direccion_dumb = ('' == $sStyleHidden_direccion) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_direccion_dumb" style="<?php echo $sStyleHidden_direccion_dumb; ?>"></TD>
<?php $sStyleHidden_telempresa_dumb = ('' == $sStyleHidden_telempresa) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_telempresa_dumb" style="<?php echo $sStyleHidden_telempresa_dumb; ?>"></TD>
<?php $sStyleHidden_ext_dumb = ('' == $sStyleHidden_ext) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_ext_dumb" style="<?php echo $sStyleHidden_ext_dumb; ?>"></TD>
<?php $sStyleHidden_movil_dumb = ('' == $sStyleHidden_movil) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_movil_dumb" style="<?php echo $sStyleHidden_movil_dumb; ?>"></TD>
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
   if (!isset($this->nm_new_label['replegal']))
   {
       $this->nm_new_label['replegal'] = "Persona Responsable";
   }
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
<?php if (isset($this->nmgp_cmp_hidden['replegal']) && $this->nmgp_cmp_hidden['replegal'] == 'off') { $sc_hidden_yes++; ?>
<input type=hidden name="replegal" value="<?php echo $this->form_encode_input($this->replegal) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_replegal_line" id="hidden_field_data_replegal" style="<?php echo $sStyleHidden_replegal; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_replegal_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_replegal_label" style=""><span id="id_label_replegal"><?php echo $this->nm_new_label['replegal']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["replegal"]) &&  $this->nmgp_cmp_readonly["replegal"] == "on") { 
 
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos']['Lookup_replegal']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos']['Lookup_replegal'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos']['Lookup_replegal']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos']['Lookup_replegal'] = array(); 
}
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos']['Lookup_replegal']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos']['Lookup_replegal'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos']['Lookup_replegal']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos']['Lookup_replegal'] = array(); 
    }

   $old_value_dscto_gen = $this->dscto_gen;
   $old_value_valor_consignacion = $this->valor_consignacion;
   $old_value_departamento = $this->departamento;
   $old_value_municipio = $this->municipio;
   $old_value_ext = $this->ext;
   $old_value_num_personas = $this->num_personas;
   $old_value_bodega_inv = $this->bodega_inv;
   $old_value_bodega_con = $this->bodega_con;
   $old_value_resp_dev = $this->resp_dev;
   $old_value_resp_dev1 = $this->resp_dev1;
   $old_value_resp_cupos = $this->resp_cupos;
   $old_value_resp_cupos1 = $this->resp_cupos1;
   $old_value_vlr_max_inv = $this->vlr_max_inv;
   $old_value_margen_inv = $this->margen_inv;
   $old_value_codigoempresa = $this->codigoempresa;
   $this->nm_tira_formatacao();


   $unformatted_value_dscto_gen = $this->dscto_gen;
   $unformatted_value_valor_consignacion = $this->valor_consignacion;
   $unformatted_value_departamento = $this->departamento;
   $unformatted_value_municipio = $this->municipio;
   $unformatted_value_ext = $this->ext;
   $unformatted_value_num_personas = $this->num_personas;
   $unformatted_value_bodega_inv = $this->bodega_inv;
   $unformatted_value_bodega_con = $this->bodega_con;
   $unformatted_value_resp_dev = $this->resp_dev;
   $unformatted_value_resp_dev1 = $this->resp_dev1;
   $unformatted_value_resp_cupos = $this->resp_cupos;
   $unformatted_value_resp_cupos1 = $this->resp_cupos1;
   $unformatted_value_vlr_max_inv = $this->vlr_max_inv;
   $unformatted_value_margen_inv = $this->margen_inv;
   $unformatted_value_codigoempresa = $this->codigoempresa;

   $nm_comando = "SELECT  	s.login, 	(SELECT CONCAT(p.primer_nombre,' ', p.segundo_nombre, ' ', p.primer_apellido, ' ',p.segundo_apellido) FROM empleados p WHERE p.id_t = s.name) AS emp FROM sec_users s WHERE s.priv_admin != 'Y' ORDER BY s.login";

   $this->dscto_gen = $old_value_dscto_gen;
   $this->valor_consignacion = $old_value_valor_consignacion;
   $this->departamento = $old_value_departamento;
   $this->municipio = $old_value_municipio;
   $this->ext = $old_value_ext;
   $this->num_personas = $old_value_num_personas;
   $this->bodega_inv = $old_value_bodega_inv;
   $this->bodega_con = $old_value_bodega_con;
   $this->resp_dev = $old_value_resp_dev;
   $this->resp_dev1 = $old_value_resp_dev1;
   $this->resp_cupos = $old_value_resp_cupos;
   $this->resp_cupos1 = $old_value_resp_cupos1;
   $this->vlr_max_inv = $old_value_vlr_max_inv;
   $this->margen_inv = $old_value_margen_inv;
   $this->codigoempresa = $old_value_codigoempresa;

   $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_comando;
   $_SESSION['scriptcase']['sc_sql_ult_conexao'] = '';
   if ($nm_comando != "" && $rs = $this->Db->Execute($nm_comando))
   {
       while (!$rs->EOF) 
       { 
              $nmgp_def_dados .= $rs->fields[1] . "?#?" ; 
              $nmgp_def_dados .= $rs->fields[0] . "?#?N?@?" ; 
              $_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos']['Lookup_replegal'][] = $rs->fields[0];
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
   $replegal_look = ""; 
   $todox = str_replace("?#?@?#?", "?#?@ ?#?", trim($nmgp_def_dados)) ; 
   $todo  = explode("?@?", $todox) ; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->replegal_1))
          {
              foreach ($this->replegal_1 as $tmp_replegal)
              {
                  if (trim($tmp_replegal) === trim($cadaselect[1])) { $replegal_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->replegal) === trim($cadaselect[1])) { $replegal_look .= $cadaselect[0]; } 
          $x++; 
   }

?>
<input type="hidden" name="replegal" value="<?php echo $this->form_encode_input($replegal) . "\">" . $replegal_look . ""; ?>
<?php } else { ?>
<?php
   $todo = $this->Form_lookup_replegal();
   $x = 0 ; 
   $replegal_look = ""; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->replegal_1))
          {
              foreach ($this->replegal_1 as $tmp_replegal)
              {
                  if (trim($tmp_replegal) === trim($cadaselect[1])) { $replegal_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->replegal) === trim($cadaselect[1])) { $replegal_look .= $cadaselect[0]; } 
          $x++; 
   }
          if (empty($replegal_look))
          {
              $replegal_look = $this->replegal;
          }
   $x = 0; 
   echo "<span id=\"id_read_on_replegal\" class=\"css_replegal_line\" style=\"" .  $sStyleReadLab_replegal . "\">" . $this->form_format_readonly("replegal", $this->form_encode_input($replegal_look)) . "</span><span id=\"id_read_off_replegal\" class=\"css_read_off_replegal" . $this->classes_100perc_fields['span_input'] . "\" style=\"white-space: nowrap; " . $sStyleReadInp_replegal . "\">";
   echo " <span id=\"idAjaxSelect_replegal\" class=\"" . $this->classes_100perc_fields['span_select'] . "\"><select class=\"sc-js-input scFormObjectOdd css_replegal_obj" . $this->classes_100perc_fields['input'] . "\" style=\"\" id=\"id_sc_field_replegal\" name=\"replegal\" size=\"1\" alt=\"{type: 'select', enterTab: true}\">" ; 
   echo "\r" ; 
   $_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos']['Lookup_replegal'][] = ''; 
   echo "  <option value=\"\">" . str_replace("<", "&lt;"," ") . "</option>" ; 
   while (!empty($todo[$x]) && !$nm_nao_carga) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          echo "  <option value=\"$cadaselect[1]\"" ; 
          if (trim($this->replegal) === trim($cadaselect[1])) 
          {
              echo " selected" ; 
          }
          if (strtoupper($cadaselect[2]) == "S") 
          {
              if (empty($this->replegal)) 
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
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_replegal_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_replegal_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>

   <?php
    if (!isset($this->nm_new_label['num_personas']))
    {
        $this->nm_new_label['num_personas'] = "No. Personas";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $num_personas = $this->num_personas;
   $sStyleHidden_num_personas = '';
   if (isset($this->nmgp_cmp_hidden['num_personas']) && $this->nmgp_cmp_hidden['num_personas'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['num_personas']);
       $sStyleHidden_num_personas = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_num_personas = 'display: none;';
   $sStyleReadInp_num_personas = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['num_personas']) && $this->nmgp_cmp_readonly['num_personas'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['num_personas']);
       $sStyleReadLab_num_personas = '';
       $sStyleReadInp_num_personas = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['num_personas']) && $this->nmgp_cmp_hidden['num_personas'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="num_personas" value="<?php echo $this->form_encode_input($num_personas) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_num_personas_line" id="hidden_field_data_num_personas" style="<?php echo $sStyleHidden_num_personas; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_num_personas_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_num_personas_label" style=""><span id="id_label_num_personas"><?php echo $this->nm_new_label['num_personas']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["num_personas"]) &&  $this->nmgp_cmp_readonly["num_personas"] == "on") { 

 ?>
<input type="hidden" name="num_personas" value="<?php echo $this->form_encode_input($num_personas) . "\">" . $num_personas . ""; ?>
<?php } else { ?>
<span id="id_read_on_num_personas" class="sc-ui-readonly-num_personas css_num_personas_line" style="<?php echo $sStyleReadLab_num_personas; ?>"><?php echo $this->form_format_readonly("num_personas", $this->form_encode_input($this->num_personas)); ?></span><span id="id_read_off_num_personas" class="css_read_off_num_personas<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_num_personas; ?>">
 <input class="sc-js-input scFormObjectOdd css_num_personas_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_num_personas" type=text name="num_personas" value="<?php echo $this->form_encode_input($num_personas) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=11"; } ?> alt="{datatype: 'integer', maxLength: 11, thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['num_personas']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['num_personas']['symbol_fmt']; ?>, allowNegative: false, onlyNegative: false, negativePos: <?php echo (4 == $this->field_config['num_personas']['format_neg'] ? "'suffix'" : "'prefix'") ?>, alignment: 'left', enterTab: true, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_num_personas_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_num_personas_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>

   <?php
    if (!isset($this->nm_new_label['cod_autoriza']))
    {
        $this->nm_new_label['cod_autoriza'] = "Código de autorización";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $cod_autoriza = $this->cod_autoriza;
   $sStyleHidden_cod_autoriza = '';
   if (isset($this->nmgp_cmp_hidden['cod_autoriza']) && $this->nmgp_cmp_hidden['cod_autoriza'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['cod_autoriza']);
       $sStyleHidden_cod_autoriza = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_cod_autoriza = 'display: none;';
   $sStyleReadInp_cod_autoriza = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['cod_autoriza']) && $this->nmgp_cmp_readonly['cod_autoriza'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['cod_autoriza']);
       $sStyleReadLab_cod_autoriza = '';
       $sStyleReadInp_cod_autoriza = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['cod_autoriza']) && $this->nmgp_cmp_hidden['cod_autoriza'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="cod_autoriza" value="<?php echo $this->form_encode_input($cod_autoriza) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_cod_autoriza_line" id="hidden_field_data_cod_autoriza" style="<?php echo $sStyleHidden_cod_autoriza; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_cod_autoriza_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_cod_autoriza_label" style=""><span id="id_label_cod_autoriza"><?php echo $this->nm_new_label['cod_autoriza']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["cod_autoriza"]) &&  $this->nmgp_cmp_readonly["cod_autoriza"] == "on") { 

 ?>
<input type="hidden" name="cod_autoriza" value="<?php echo $this->form_encode_input($cod_autoriza) . "\">" . $cod_autoriza . ""; ?>
<?php } else { ?>
<span id="id_read_on_cod_autoriza" class="sc-ui-readonly-cod_autoriza css_cod_autoriza_line" style="<?php echo $sStyleReadLab_cod_autoriza; ?>"><?php echo $this->form_format_readonly("cod_autoriza", $this->form_encode_input($this->cod_autoriza)); ?></span><span id="id_read_off_cod_autoriza" class="css_read_off_cod_autoriza<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_cod_autoriza; ?>">
 <input class="sc-js-input scFormObjectOdd css_cod_autoriza_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_cod_autoriza" type=text name="cod_autoriza" value="<?php echo $this->form_encode_input($cod_autoriza) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=20"; } ?> maxlength=15 alt="{datatype: 'text', maxLength: 15, allowedChars: '<?php echo $this->allowedCharsCharset("") ?>', lettersCase: '', enterTab: true, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
<span style="display: inline-block"><?php echo nmButtonOutput($this->arr_buttons, "bfieldhelp", "nm_mostra_mens('cod_autoriza')", "nm_mostra_mens('cod_autoriza')", "", "", "", "", "", "", "", $this->Ini->path_botoes, "", "", "", "", "");?>
</span></td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_cod_autoriza_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_cod_autoriza_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>

   <?php
   if (!isset($this->nm_new_label['zona_id']))
   {
       $this->nm_new_label['zona_id'] = "Zona";
   }
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $zona_id = $this->zona_id;
   $sStyleHidden_zona_id = '';
   if (isset($this->nmgp_cmp_hidden['zona_id']) && $this->nmgp_cmp_hidden['zona_id'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['zona_id']);
       $sStyleHidden_zona_id = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_zona_id = 'display: none;';
   $sStyleReadInp_zona_id = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['zona_id']) && $this->nmgp_cmp_readonly['zona_id'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['zona_id']);
       $sStyleReadLab_zona_id = '';
       $sStyleReadInp_zona_id = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['zona_id']) && $this->nmgp_cmp_hidden['zona_id'] == 'off') { $sc_hidden_yes++; ?>
<input type=hidden name="zona_id" value="<?php echo $this->form_encode_input($this->zona_id) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_zona_id_line" id="hidden_field_data_zona_id" style="<?php echo $sStyleHidden_zona_id; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_zona_id_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_zona_id_label" style=""><span id="id_label_zona_id"><?php echo $this->nm_new_label['zona_id']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["zona_id"]) &&  $this->nmgp_cmp_readonly["zona_id"] == "on") { 
 
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos']['Lookup_zona_id']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos']['Lookup_zona_id'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos']['Lookup_zona_id']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos']['Lookup_zona_id'] = array(); 
}
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos']['Lookup_zona_id']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos']['Lookup_zona_id'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos']['Lookup_zona_id']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos']['Lookup_zona_id'] = array(); 
    }

   $old_value_dscto_gen = $this->dscto_gen;
   $old_value_valor_consignacion = $this->valor_consignacion;
   $old_value_departamento = $this->departamento;
   $old_value_municipio = $this->municipio;
   $old_value_ext = $this->ext;
   $old_value_num_personas = $this->num_personas;
   $old_value_bodega_inv = $this->bodega_inv;
   $old_value_bodega_con = $this->bodega_con;
   $old_value_resp_dev = $this->resp_dev;
   $old_value_resp_dev1 = $this->resp_dev1;
   $old_value_resp_cupos = $this->resp_cupos;
   $old_value_resp_cupos1 = $this->resp_cupos1;
   $old_value_vlr_max_inv = $this->vlr_max_inv;
   $old_value_margen_inv = $this->margen_inv;
   $old_value_codigoempresa = $this->codigoempresa;
   $this->nm_tira_formatacao();


   $unformatted_value_dscto_gen = $this->dscto_gen;
   $unformatted_value_valor_consignacion = $this->valor_consignacion;
   $unformatted_value_departamento = $this->departamento;
   $unformatted_value_municipio = $this->municipio;
   $unformatted_value_ext = $this->ext;
   $unformatted_value_num_personas = $this->num_personas;
   $unformatted_value_bodega_inv = $this->bodega_inv;
   $unformatted_value_bodega_con = $this->bodega_con;
   $unformatted_value_resp_dev = $this->resp_dev;
   $unformatted_value_resp_dev1 = $this->resp_dev1;
   $unformatted_value_resp_cupos = $this->resp_cupos;
   $unformatted_value_resp_cupos1 = $this->resp_cupos1;
   $unformatted_value_vlr_max_inv = $this->vlr_max_inv;
   $unformatted_value_margen_inv = $this->margen_inv;
   $unformatted_value_codigoempresa = $this->codigoempresa;

   $distribuir_val_str = "";
   if (!empty($this->distribuir))
   {
       if (is_array($this->distribuir))
       {
           $Tmp_array = $this->distribuir;
       }
       else
       {
           $Tmp_array = explode(";", $this->distribuir);
       }
       $distribuir_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $distribuir_val_str)
          {
             $distribuir_val_str .= ", ";
          }
          $distribuir_val_str .= $Tmp_val_cmp;
       }
   }
   $auto_turno_val_str = "";
   if (!empty($this->auto_turno))
   {
       if (is_array($this->auto_turno))
       {
           $Tmp_array = $this->auto_turno;
       }
       else
       {
           $Tmp_array = explode(";", $this->auto_turno);
       }
       $auto_turno_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $auto_turno_val_str)
          {
             $auto_turno_val_str .= ", ";
          }
          $auto_turno_val_str .= $Tmp_val_cmp;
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
   $autoriza_req_val_str = "''";
   if (!empty($this->autoriza_req))
   {
       if (is_array($this->autoriza_req))
       {
           $Tmp_array = $this->autoriza_req;
       }
       else
       {
           $Tmp_array = explode(",", $this->autoriza_req);
       }
       $autoriza_req_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $autoriza_req_val_str)
          {
             $autoriza_req_val_str .= ", ";
          }
          $autoriza_req_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $autoriza_val_str = "";
   if (!empty($this->autoriza))
   {
       if (is_array($this->autoriza))
       {
           $Tmp_array = $this->autoriza;
       }
       else
       {
           $Tmp_array = explode(";", $this->autoriza);
       }
       $autoriza_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $autoriza_val_str)
          {
             $autoriza_val_str .= ", ";
          }
          $autoriza_val_str .= $Tmp_val_cmp;
       }
   }
   $permiso_crear_req_val_str = "";
   if (!empty($this->permiso_crear_req))
   {
       if (is_array($this->permiso_crear_req))
       {
           $Tmp_array = $this->permiso_crear_req;
       }
       else
       {
           $Tmp_array = explode(";", $this->permiso_crear_req);
       }
       $permiso_crear_req_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $permiso_crear_req_val_str)
          {
             $permiso_crear_req_val_str .= ", ";
          }
          $permiso_crear_req_val_str .= $Tmp_val_cmp;
       }
   }
   $aprobador_rq_val_str = "''";
   if (!empty($this->aprobador_rq))
   {
       if (is_array($this->aprobador_rq))
       {
           $Tmp_array = $this->aprobador_rq;
       }
       else
       {
           $Tmp_array = explode(",", $this->aprobador_rq);
       }
       $aprobador_rq_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $aprobador_rq_val_str)
          {
             $aprobador_rq_val_str .= ", ";
          }
          $aprobador_rq_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $nm_comando = "SELECT id, nombre  FROM sede_zonas  ORDER BY nombre";

   $this->dscto_gen = $old_value_dscto_gen;
   $this->valor_consignacion = $old_value_valor_consignacion;
   $this->departamento = $old_value_departamento;
   $this->municipio = $old_value_municipio;
   $this->ext = $old_value_ext;
   $this->num_personas = $old_value_num_personas;
   $this->bodega_inv = $old_value_bodega_inv;
   $this->bodega_con = $old_value_bodega_con;
   $this->resp_dev = $old_value_resp_dev;
   $this->resp_dev1 = $old_value_resp_dev1;
   $this->resp_cupos = $old_value_resp_cupos;
   $this->resp_cupos1 = $old_value_resp_cupos1;
   $this->vlr_max_inv = $old_value_vlr_max_inv;
   $this->margen_inv = $old_value_margen_inv;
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
              $_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos']['Lookup_zona_id'][] = $rs->fields[0];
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
   $zona_id_look = ""; 
   $todox = str_replace("?#?@?#?", "?#?@ ?#?", trim($nmgp_def_dados)) ; 
   $todo  = explode("?@?", $todox) ; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->zona_id_1))
          {
              foreach ($this->zona_id_1 as $tmp_zona_id)
              {
                  if (trim($tmp_zona_id) === trim($cadaselect[1])) { $zona_id_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->zona_id) === trim($cadaselect[1])) { $zona_id_look .= $cadaselect[0]; } 
          $x++; 
   }

?>
<input type="hidden" name="zona_id" value="<?php echo $this->form_encode_input($zona_id) . "\">" . $zona_id_look . ""; ?>
<?php } else { ?>
<?php
   $todo = $this->Form_lookup_zona_id();
   $x = 0 ; 
   $zona_id_look = ""; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->zona_id_1))
          {
              foreach ($this->zona_id_1 as $tmp_zona_id)
              {
                  if (trim($tmp_zona_id) === trim($cadaselect[1])) { $zona_id_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->zona_id) === trim($cadaselect[1])) { $zona_id_look .= $cadaselect[0]; } 
          $x++; 
   }
          if (empty($zona_id_look))
          {
              $zona_id_look = $this->zona_id;
          }
   $x = 0; 
   echo "<span id=\"id_read_on_zona_id\" class=\"css_zona_id_line\" style=\"" .  $sStyleReadLab_zona_id . "\">" . $this->form_format_readonly("zona_id", $this->form_encode_input($zona_id_look)) . "</span><span id=\"id_read_off_zona_id\" class=\"css_read_off_zona_id" . $this->classes_100perc_fields['span_input'] . "\" style=\"white-space: nowrap; " . $sStyleReadInp_zona_id . "\">";
   echo " <span id=\"idAjaxSelect_zona_id\" class=\"" . $this->classes_100perc_fields['span_select'] . "\"><select class=\"sc-js-input scFormObjectOdd css_zona_id_obj" . $this->classes_100perc_fields['input'] . "\" style=\"\" id=\"id_sc_field_zona_id\" name=\"zona_id\" size=\"1\" alt=\"{type: 'select', enterTab: true}\">" ; 
   echo "\r" ; 
   $_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos']['Lookup_zona_id'][] = ''; 
   echo "  <option value=\"\">" . str_replace("<", "&lt;","Elige una zona") . "</option>" ; 
   while (!empty($todo[$x]) && !$nm_nao_carga) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          echo "  <option value=\"$cadaselect[1]\"" ; 
          if (trim($this->zona_id) === trim($cadaselect[1])) 
          {
              echo " selected" ; 
          }
          if (strtoupper($cadaselect[2]) == "S") 
          {
              if (empty($this->zona_id)) 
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
   if (isset($this->Ini->sc_lig_md5["form_sede_zonas"]) && $this->Ini->sc_lig_md5["form_sede_zonas"] == "S") {
       $Parms_Lig  = "nm_evt_ret_edit*scindo_ajax_centros_de_costos_lkpedt_refresh_zona_id*scoutnmgp_url_saida*scinmodal*scoutnmgp_outra_jan*scintrue*scoutsc_redir_atualiz*scinok*scout";
       $Md5_Lig    = "@SC_par@" . $this->form_encode_input($this->Ini->sc_page) . "@SC_par@centros_de_costos@SC_par@" . md5($Parms_Lig);
       $_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos']['Lig_Md5'][md5($Parms_Lig)] = $Parms_Lig;
   } else {
       $Md5_Lig  = "nm_evt_ret_edit*scindo_ajax_centros_de_costos_lkpedt_refresh_zona_id*scoutnmgp_url_saida*scinmodal*scoutnmgp_outra_jan*scintrue*scoutsc_redir_atualiz*scinok*scout";
   }
 ?><?php echo nmButtonOutput($this->arr_buttons, "bform_lookuplink", "", "", "fldedt_zona_id", "", "", "", "", "", "", $this->Ini->path_botoes, "", "", "thickbox", "" . $this->Ini->link_form_sede_zonas_edit . "?script_case_init=" . $this->Ini->sc_page . "&nmgp_parms=" . $Md5_Lig . "&SC_lig_apl_orig=centros_de_costos&KeepThis=true&TB_iframe=true&height=450&width=500&modal=true", "");?>
<?php    echo "</span>";
?> 
<?php  }?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_zona_id_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_zona_id_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php $sStyleHidden_replegal_dumb = ('' == $sStyleHidden_replegal) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_replegal_dumb" style="<?php echo $sStyleHidden_replegal_dumb; ?>"></TD>
<?php $sStyleHidden_num_personas_dumb = ('' == $sStyleHidden_num_personas) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_num_personas_dumb" style="<?php echo $sStyleHidden_num_personas_dumb; ?>"></TD>
<?php $sStyleHidden_cod_autoriza_dumb = ('' == $sStyleHidden_cod_autoriza) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_cod_autoriza_dumb" style="<?php echo $sStyleHidden_cod_autoriza_dumb; ?>"></TD>
<?php $sStyleHidden_zona_id_dumb = ('' == $sStyleHidden_zona_id) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_zona_id_dumb" style="<?php echo $sStyleHidden_zona_id_dumb; ?>"></TD>
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['cod']))
    {
        $this->nm_new_label['cod'] = "Imprimir código de autorización";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $cod = $this->cod;
   $sStyleHidden_cod = '';
   if (isset($this->nmgp_cmp_hidden['cod']) && $this->nmgp_cmp_hidden['cod'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['cod']);
       $sStyleHidden_cod = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_cod = 'display: none;';
   $sStyleReadInp_cod = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['cod']) && $this->nmgp_cmp_readonly['cod'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['cod']);
       $sStyleReadLab_cod = '';
       $sStyleReadInp_cod = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['cod']) && $this->nmgp_cmp_hidden['cod'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="cod" value="<?php echo $this->form_encode_input($cod) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_cod_line" id="hidden_field_data_cod" style="<?php echo $sStyleHidden_cod; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_cod_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_cod_label" style=""><span id="id_label_cod"><?php echo $this->nm_new_label['cod']; ?></span></span><br><?php
          if (!is_file($this->Ini->root  . $this->Ini->path_imag_cab . "/sys__NM__ico__NM__Barcode.png"))
          { 
              $cod = "&nbsp;" ;  
          } 
          else 
          { 
              if ($this->Ini->Export_img_zip) {
                  $this->Ini->Img_export_zip[] = $this->Ini->root . $this->Ini->path_imag_cab . "/sys__NM__ico__NM__Barcode.png";
                  $cod = "<img border=\"\" src=\"sys__NM__ico__NM__Barcode.png\"/>" ; 
              }
              else {
                  $cod = "<img border=\"\" src=\"" . $this->Ini->path_imag_cab . "/sys__NM__ico__NM__Barcode.png\"/>" ; 
              }
          } 
?>
<span id="id_imghtml_cod"><a href="javascript:nm_gp_submit('<?php echo $this->Ini->link_grid_centrocodbar_cons . "', '$this->nm_location', 'varbar*scin" . $this->nmgp_dados_form['codigoempresa'] . "*scout', 'inicio', '_blank', '0', '0', 'grid_centrocodbar')\"><font color=\"" . $this->Ini->cor_link_dados . "\">" . $cod ; ?></font></a></span>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["cod"]) &&  $this->nmgp_cmp_readonly["cod"] == "on") { 

 ?>
<input type="hidden" name="cod" value="<?php echo $this->form_encode_input($cod) . "\">" . $cod . ""; ?>
<?php } else { ?>
<span id="id_read_on_cod" class="sc-ui-readonly-cod css_cod_line" style="<?php echo $sStyleReadLab_cod; ?>"><?php echo $this->form_format_readonly("cod", $this->form_encode_input($this->cod)); ?></span><span id="id_read_off_cod" class="css_read_off_cod<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_cod; ?>"></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_cod_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_cod_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>

   <?php
   if (!isset($this->nm_new_label['autoriza']))
   {
       $this->nm_new_label['autoriza'] = "Requiere autorización para requisicion";
   }
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $autoriza = $this->autoriza;
   $sStyleHidden_autoriza = '';
   if (isset($this->nmgp_cmp_hidden['autoriza']) && $this->nmgp_cmp_hidden['autoriza'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['autoriza']);
       $sStyleHidden_autoriza = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_autoriza = 'display: none;';
   $sStyleReadInp_autoriza = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['autoriza']) && $this->nmgp_cmp_readonly['autoriza'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['autoriza']);
       $sStyleReadLab_autoriza = '';
       $sStyleReadInp_autoriza = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['autoriza']) && $this->nmgp_cmp_hidden['autoriza'] == 'off') { $sc_hidden_yes++; ?>
<input type=hidden name="autoriza" value="<?php echo $this->form_encode_input($this->autoriza) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>
<?php 
  if ($this->nmgp_opcao != "recarga") 
  {
      $this->autoriza_1 = explode(";", trim($this->autoriza));
  } 
  else
  {
      if (empty($this->autoriza))
      {
          $this->autoriza_1= array(); 
          $this->autoriza= "";
      } 
      else
      {
          $this->autoriza_1= $this->autoriza; 
          $this->autoriza= ""; 
          foreach ($this->autoriza_1 as $cada_autoriza)
          {
             if (!empty($autoriza))
             {
                 $this->autoriza.= ";"; 
             } 
             $this->autoriza.= $cada_autoriza; 
          } 
      } 
  } 
?> 

    <TD class="scFormDataOdd css_autoriza_line" id="hidden_field_data_autoriza" style="<?php echo $sStyleHidden_autoriza; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_autoriza_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_autoriza_label" style=""><span id="id_label_autoriza"><?php echo $this->nm_new_label['autoriza']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["autoriza"]) &&  $this->nmgp_cmp_readonly["autoriza"] == "on") { 

$autoriza_look = "";
 if ($this->autoriza == "1") { $autoriza_look .= "" ;} 
 if (empty($autoriza_look)) { $autoriza_look = $this->autoriza; }
?>
<input type="hidden" name="autoriza" value="<?php echo $this->form_encode_input($autoriza) . "\">" . $autoriza_look . ""; ?>
<?php } else { ?>

<?php

$autoriza_look = "";
 if ($this->autoriza == "1") { $autoriza_look .= "" ;} 
 if (empty($autoriza_look)) { $autoriza_look = $this->autoriza; }
?>
<span id="id_read_on_autoriza" class="css_autoriza_line" style="<?php echo $sStyleReadLab_autoriza; ?>"><?php echo $this->form_format_readonly("autoriza", $this->form_encode_input($autoriza_look)); ?></span><span id="id_read_off_autoriza" class="css_read_off_autoriza css_autoriza_line" style="<?php echo $sStyleReadInp_autoriza; ?>"><?php echo "<div id=\"idAjaxCheckbox_autoriza\" style=\"display: inline-block\" class=\"css_autoriza_line\">\r\n"; ?><TABLE cellspacing=0 cellpadding=0 border=0><TR>
  <TD class="scFormDataFontOdd css_autoriza_line"><?php $tempOptionId = "id-opt-autoriza" . $sc_seq_vert . "-1"; ?>
 <div class="sc switch">
 <input type=checkbox id="<?php echo $tempOptionId ?>" class="sc-ui-checkbox-autoriza sc-ui-checkbox-autoriza sc-js-input" name="autoriza[]" value="1"
 alt="{type: 'checkbox', enterTab: true}"<?php $_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos']['Lookup_autoriza'][] = '1'; ?>
<?php  if (in_array("1", $this->autoriza_1))  { echo " checked" ;} ?> onClick="" ><span></span>
<label for="<?php echo $tempOptionId ?>"></label> </div>
</TD>
</TR></TABLE>
<?php echo "</div>\r\n"; ?></span><?php  }?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_autoriza_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_autoriza_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>

   <?php
   if (!isset($this->nm_new_label['permiso_crear_req']))
   {
       $this->nm_new_label['permiso_crear_req'] = "Permiso para crear requisiciones";
   }
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $permiso_crear_req = $this->permiso_crear_req;
   $sStyleHidden_permiso_crear_req = '';
   if (isset($this->nmgp_cmp_hidden['permiso_crear_req']) && $this->nmgp_cmp_hidden['permiso_crear_req'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['permiso_crear_req']);
       $sStyleHidden_permiso_crear_req = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_permiso_crear_req = 'display: none;';
   $sStyleReadInp_permiso_crear_req = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['permiso_crear_req']) && $this->nmgp_cmp_readonly['permiso_crear_req'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['permiso_crear_req']);
       $sStyleReadLab_permiso_crear_req = '';
       $sStyleReadInp_permiso_crear_req = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['permiso_crear_req']) && $this->nmgp_cmp_hidden['permiso_crear_req'] == 'off') { $sc_hidden_yes++; ?>
<input type=hidden name="permiso_crear_req" value="<?php echo $this->form_encode_input($this->permiso_crear_req) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>
<?php 
  if ($this->nmgp_opcao != "recarga") 
  {
      $this->permiso_crear_req_1 = explode(";", trim($this->permiso_crear_req));
  } 
  else
  {
      if (empty($this->permiso_crear_req))
      {
          $this->permiso_crear_req_1= array(); 
      } 
      else
      {
          $this->permiso_crear_req_1= $this->permiso_crear_req; 
          $this->permiso_crear_req= ""; 
          foreach ($this->permiso_crear_req_1 as $cada_permiso_crear_req)
          {
             if (!empty($permiso_crear_req))
             {
                 $this->permiso_crear_req.= ";"; 
             } 
             $this->permiso_crear_req.= $cada_permiso_crear_req; 
          } 
      } 
  } 
?> 

    <TD class="scFormDataOdd css_permiso_crear_req_line" id="hidden_field_data_permiso_crear_req" style="<?php echo $sStyleHidden_permiso_crear_req; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_permiso_crear_req_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_permiso_crear_req_label" style=""><span id="id_label_permiso_crear_req"><?php echo $this->nm_new_label['permiso_crear_req']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["permiso_crear_req"]) &&  $this->nmgp_cmp_readonly["permiso_crear_req"] == "on") { 

$permiso_crear_req_look = "";
 if (in_array("1", $this->permiso_crear_req_1))  { $permiso_crear_req_look .= "<br />";} 
?>
<input type="hidden" name="permiso_crear_req" value="<?php echo $this->form_encode_input($permiso_crear_req) . "\">" . $permiso_crear_req_look . ""; ?>
<?php } else { ?>

<?php

$permiso_crear_req_look = "";
 if (in_array("1", $this->permiso_crear_req_1))  { $permiso_crear_req_look .= "<br />";} 
?>
<span id="id_read_on_permiso_crear_req" class="css_permiso_crear_req_line" style="<?php echo $sStyleReadLab_permiso_crear_req; ?>"><?php echo $this->form_format_readonly("permiso_crear_req", $this->form_encode_input($permiso_crear_req_look)); ?></span><span id="id_read_off_permiso_crear_req" class="css_read_off_permiso_crear_req css_permiso_crear_req_line" style="<?php echo $sStyleReadInp_permiso_crear_req; ?>"><?php echo "<div id=\"idAjaxCheckbox_permiso_crear_req\" style=\"display: inline-block\" class=\"css_permiso_crear_req_line\">\r\n"; ?><TABLE cellspacing=0 cellpadding=0 border=0><TR>
  <TD class="scFormDataFontOdd css_permiso_crear_req_line"><?php $tempOptionId = "id-opt-permiso_crear_req" . $sc_seq_vert . "-1"; ?>
 <div class="sc switch">
 <input type=checkbox id="<?php echo $tempOptionId ?>" class="sc-ui-checkbox-permiso_crear_req sc-ui-checkbox-permiso_crear_req sc-js-input" name="permiso_crear_req[]" value="1"
 alt="{type: 'checkbox', enterTab: true}"<?php $_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos']['Lookup_permiso_crear_req'][] = '1'; ?>
<?php  if (in_array("1", $this->permiso_crear_req_1))  { echo " checked" ;} ?> onClick="" ><span></span>
<label for="<?php echo $tempOptionId ?>"></label> </div>
</TD>
</TR></TABLE>
<?php echo "</div>\r\n"; ?></span><?php  }?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_permiso_crear_req_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_permiso_crear_req_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>

   <?php
    if (!isset($this->nm_new_label['autoica']))
    {
        $this->nm_new_label['autoica'] = "AUTORETENEDOR ICA";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $autoica = $this->autoica;
   $sStyleHidden_autoica = '';
   if (isset($this->nmgp_cmp_hidden['autoica']) && $this->nmgp_cmp_hidden['autoica'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['autoica']);
       $sStyleHidden_autoica = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_autoica = 'display: none;';
   $sStyleReadInp_autoica = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['autoica']) && $this->nmgp_cmp_readonly['autoica'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['autoica']);
       $sStyleReadLab_autoica = '';
       $sStyleReadInp_autoica = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['autoica']) && $this->nmgp_cmp_hidden['autoica'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="autoica" value="<?php echo $this->form_encode_input($autoica) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_autoica_line" id="hidden_field_data_autoica" style="<?php echo $sStyleHidden_autoica; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_autoica_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_autoica_label" style=""><span id="id_label_autoica"><?php echo $this->nm_new_label['autoica']; ?></span><span class="scFormPopupBubble" style="display: inline-block"><span class="scFormPopupTrigger"><?php echo nmButtonOutput($this->arr_buttons, "bfieldhelp", "return false;", "return false;", "", "", "", "", "", "", "", $this->Ini->path_botoes, "", "", "", "", "");?>
</span><table class="scFormPopup"><tbody><?php
if (isset($_SESSION['scriptcase']['reg_conf']['html_dir']) && $_SESSION['scriptcase']['reg_conf']['html_dir'] == " DIR='RTL'") {
?>
<tr><td class="scFormPopupTopRight scFormPopupCorner"></td><td class="scFormPopupTop"></td><td class="scFormPopupTopLeft scFormPopupCorner"></td></tr><tr><td class="scFormPopupRight"></td><td class="scFormPopupContent">Si selecciona esta opción saldrá el texto en la Factura de Venta.</td><td class="scFormPopupLeft"></td></tr><tr><td class="scFormPopupBottomRight scFormPopupCorner"></td><td class="scFormPopupBottom"><img src="<?php echo $this->Ini->path_icones . '/' . $this->Ini->Bubble_tail; ?>" /></td><td class="scFormPopupBottomLeft scFormPopupCorner"></td></tr><?php
} else {
?>
<tr><td class="scFormPopupTopLeft scFormPopupCorner"></td><td class="scFormPopupTop"></td><td class="scFormPopupTopRight scFormPopupCorner"></td></tr><tr><td class="scFormPopupLeft"></td><td class="scFormPopupContent">Si selecciona esta opción saldrá el texto en la Factura de Venta.</td><td class="scFormPopupRight"></td></tr><tr><td class="scFormPopupBottomLeft scFormPopupCorner"></td><td class="scFormPopupBottom"><img src="<?php echo $this->Ini->path_icones . '/' . $this->Ini->Bubble_tail; ?>" /></td><td class="scFormPopupBottomRight scFormPopupCorner"></td></tr><?php
}
?>
</tbody></table></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["autoica"]) &&  $this->nmgp_cmp_readonly["autoica"] == "on") { 

 if ("0" == $this->autoica) { $autoica_look = "NO APLICA";} 
 if ("1" == $this->autoica) { $autoica_look = "AUTORETENEDOR ICA";} 
 if ("2" == $this->autoica) { $autoica_look = "RETENEDOR ICA";} 
?>
<input type="hidden" name="autoica" value="<?php echo $this->form_encode_input($autoica) . "\">" . $autoica_look . ""; ?>
<?php } else { ?>

<?php

 if ("0" == $this->autoica) { $autoica_look = "NO APLICA";} 
 if ("1" == $this->autoica) { $autoica_look = "AUTORETENEDOR ICA";} 
 if ("2" == $this->autoica) { $autoica_look = "RETENEDOR ICA";} 
?>
<span id="id_read_on_autoica"  class="css_autoica_line" style="<?php echo $sStyleReadLab_autoica; ?>"><?php echo $this->form_format_readonly("autoica", $this->form_encode_input($autoica_look)); ?></span><span id="id_read_off_autoica" class="css_read_off_autoica css_autoica_line" style="<?php echo $sStyleReadInp_autoica; ?>"><div id="idAjaxRadio_autoica" style="display: inline-block"  class="css_autoica_line">
<TABLE cellspacing=0 cellpadding=0 border=0><TR>
  <TD class="scFormDataFontOdd css_autoica_line"> <div class="sc radio">
<?php $tempOptionId = "id-opt-autoica" . $sc_seq_vert . "-1"; ?>
    <input id="<?php echo $tempOptionId ?>"  class="sc-ui-radio-autoica sc-ui-radio-autoica sc-js-input" type=radio name="autoica" value="0"
 alt="{type: 'radio', enterTab: true}"<?php $_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos']['Lookup_autoica'][] = '0'; ?>
<?php  if ("0" == $this->autoica)  { echo " checked" ;} ?><?php  if (empty($this->autoica)) { echo " checked" ;} ?>  onClick="" ><span></span>
<label for="<?php echo $tempOptionId ?>">NO APLICA</label> </div>
</TD>
</TR>
<TR>
  <TD class="scFormDataFontOdd css_autoica_line"> <div class="sc radio">
<?php $tempOptionId = "id-opt-autoica" . $sc_seq_vert . "-2"; ?>
    <input id="<?php echo $tempOptionId ?>"  class="sc-ui-radio-autoica sc-ui-radio-autoica sc-js-input" type=radio name="autoica" value="1"
 alt="{type: 'radio', enterTab: true}"<?php $_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos']['Lookup_autoica'][] = '1'; ?>
<?php  if ("1" == $this->autoica)  { echo " checked" ;} ?>  onClick="" ><span></span>
<label for="<?php echo $tempOptionId ?>">AUTORETENEDOR ICA</label> </div>
</TD>
</TR>
<TR>
  <TD class="scFormDataFontOdd css_autoica_line"> <div class="sc radio">
<?php $tempOptionId = "id-opt-autoica" . $sc_seq_vert . "-3"; ?>
    <input id="<?php echo $tempOptionId ?>"  class="sc-ui-radio-autoica sc-ui-radio-autoica sc-js-input" type=radio name="autoica" value="2"
 alt="{type: 'radio', enterTab: true}"<?php $_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos']['Lookup_autoica'][] = '2'; ?>
<?php  if ("2" == $this->autoica)  { echo " checked" ;} ?>  onClick="" ><span></span>
<label for="<?php echo $tempOptionId ?>">RETENEDOR ICA</label> </div>
</TD>
</TR></TABLE>
</div>
</span><?php  }?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_autoica_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_autoica_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 






<?php $sStyleHidden_cod_dumb = ('' == $sStyleHidden_cod) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_cod_dumb" style="<?php echo $sStyleHidden_cod_dumb; ?>"></TD>
<?php $sStyleHidden_autoriza_dumb = ('' == $sStyleHidden_autoriza) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_autoriza_dumb" style="<?php echo $sStyleHidden_autoriza_dumb; ?>"></TD>
<?php $sStyleHidden_permiso_crear_req_dumb = ('' == $sStyleHidden_permiso_crear_req) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_permiso_crear_req_dumb" style="<?php echo $sStyleHidden_permiso_crear_req_dumb; ?>"></TD>
<?php $sStyleHidden_autoica_dumb = ('' == $sStyleHidden_autoica) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_autoica_dumb" style="<?php echo $sStyleHidden_autoica_dumb; ?>"></TD>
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
}
</script>
<ul class="scTabLine">
<li id="id_tabs_2_2" class="scTabActive"><a href="javascript: sc_control_tabs_2(2)">DATOS COMPLEMENTARIOS</a></li>
<li id="id_tabs_2_3" class="scTabInactive"><a href="javascript: sc_control_tabs_2(3)">PERSONAL REQUISICIONES</a></li>
<li id="id_tabs_2_4" class="scTabInactive"><a href="javascript: sc_control_tabs_2(4)">PERSONAL COMPRAS</a></li>
<li id="id_tabs_2_5" class="scTabInactive"><a href="javascript: sc_control_tabs_2(5)">APROBADORES RQ</a></li>
<li id="id_tabs_2_6" class="scTabInactive"><a href="javascript: sc_control_tabs_2(6)">AUTORIZADORES RQ</a></li>
</ul>
<div style='clear:both'></div>
<div id="div_hidden_bloco_2"><!-- bloco_c -->
<TABLE align="center" id="hidden_bloco_2" class="scFormTable<?php echo $this->classes_100perc_fields['table'] ?>" width="100%" style="height: 100%;"><?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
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

    <TD class="scFormDataOdd css_correo_line" id="hidden_field_data_correo" style="<?php echo $sStyleHidden_correo; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_correo_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_correo_label" style=""><span id="id_label_correo"><?php echo $this->nm_new_label['correo']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["correo"]) &&  $this->nmgp_cmp_readonly["correo"] == "on") { 

 ?>
<input type="hidden" name="correo" value="<?php echo $this->form_encode_input($correo) . "\">" . $correo . ""; ?>
<?php } else { ?>
<span id="id_read_on_correo" class="sc-ui-readonly-correo css_correo_line" style="<?php echo $sStyleReadLab_correo; ?>"><?php echo $this->form_format_readonly("correo", $this->form_encode_input($this->correo)); ?></span><span id="id_read_off_correo" class="css_read_off_correo<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_correo; ?>">
 <input class="sc-js-input scFormObjectOdd css_correo_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_correo" type=text name="correo" value="<?php echo $this->form_encode_input($correo) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=60"; } ?> maxlength=50 alt="{enterTab: true, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" >&nbsp;<?php if ($this->nmgp_opcao != "novo"){ ?><?php echo nmButtonOutput($this->arr_buttons, "bemail", "if (document.F1.correo.value != '') {window.open('mailto:' + document.F1.correo.value); }", "if (document.F1.correo.value != '') {window.open('mailto:' + document.F1.correo.value); }", "correo_mail", "", "", "", "", "", "", $this->Ini->path_botoes, "", "", "", "", "");?>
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

    <TD class="scFormDataOdd css_pagina_line" id="hidden_field_data_pagina" style="<?php echo $sStyleHidden_pagina; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_pagina_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_pagina_label" style=""><span id="id_label_pagina"><?php echo $this->nm_new_label['pagina']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["pagina"]) &&  $this->nmgp_cmp_readonly["pagina"] == "on") { 

 ?>
<input type="hidden" name="pagina" value="<?php echo $this->form_encode_input($pagina) . "\">" . $pagina . ""; ?>
<?php } else { ?>
<span id="id_read_on_pagina" class="sc-ui-readonly-pagina css_pagina_line" style="<?php echo $sStyleReadLab_pagina; ?>"><?php echo $this->form_format_readonly("pagina", $this->form_encode_input($this->pagina)); ?></span><span id="id_read_off_pagina" class="css_read_off_pagina<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_pagina; ?>">
 <input class="sc-js-input scFormObjectOdd css_pagina_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_pagina" type=text name="pagina" value="<?php echo $this->form_encode_input($pagina) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=40"; } ?> maxlength=50 alt="{enterTab: true, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" >&nbsp;<?php echo nmButtonOutput($this->arr_buttons, "blink", "window.open(nm_link_url(document.F1.pagina.value), '_blank')", "window.open(nm_link_url(document.F1.pagina.value), '_blank')", "pagina_url", "", "", "", "", "", "", $this->Ini->path_botoes, "", "", "", "", "");?>

</span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_pagina_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_pagina_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>

   <?php
    if (!isset($this->nm_new_label['whatsapp']))
    {
        $this->nm_new_label['whatsapp'] = "Whatsapp";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $whatsapp = $this->whatsapp;
   $sStyleHidden_whatsapp = '';
   if (isset($this->nmgp_cmp_hidden['whatsapp']) && $this->nmgp_cmp_hidden['whatsapp'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['whatsapp']);
       $sStyleHidden_whatsapp = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_whatsapp = 'display: none;';
   $sStyleReadInp_whatsapp = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['whatsapp']) && $this->nmgp_cmp_readonly['whatsapp'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['whatsapp']);
       $sStyleReadLab_whatsapp = '';
       $sStyleReadInp_whatsapp = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['whatsapp']) && $this->nmgp_cmp_hidden['whatsapp'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="whatsapp" value="<?php echo $this->form_encode_input($whatsapp) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_whatsapp_line" id="hidden_field_data_whatsapp" style="<?php echo $sStyleHidden_whatsapp; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_whatsapp_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_whatsapp_label" style=""><span id="id_label_whatsapp"><?php echo $this->nm_new_label['whatsapp']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["whatsapp"]) &&  $this->nmgp_cmp_readonly["whatsapp"] == "on") { 

 ?>
<input type="hidden" name="whatsapp" value="<?php echo $this->form_encode_input($whatsapp) . "\">" . $whatsapp . ""; ?>
<?php } else { ?>
<span id="id_read_on_whatsapp" class="sc-ui-readonly-whatsapp css_whatsapp_line" style="<?php echo $sStyleReadLab_whatsapp; ?>"><?php echo $this->form_format_readonly("whatsapp", $this->form_encode_input($this->whatsapp)); ?></span><span id="id_read_off_whatsapp" class="css_read_off_whatsapp<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_whatsapp; ?>">
 <input class="sc-js-input scFormObjectOdd css_whatsapp_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_whatsapp" type=text name="whatsapp" value="<?php echo $this->form_encode_input($whatsapp) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=20"; } ?> maxlength=20 alt="{datatype: 'text', maxLength: 20, allowedChars: '<?php echo $this->allowedCharsCharset("") ?>', lettersCase: '', enterTab: true, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_whatsapp_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_whatsapp_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 






<?php $sStyleHidden_correo_dumb = ('' == $sStyleHidden_correo) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_correo_dumb" style="<?php echo $sStyleHidden_correo_dumb; ?>"></TD>
<?php $sStyleHidden_pagina_dumb = ('' == $sStyleHidden_pagina) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_pagina_dumb" style="<?php echo $sStyleHidden_pagina_dumb; ?>"></TD>
<?php $sStyleHidden_whatsapp_dumb = ('' == $sStyleHidden_whatsapp) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_whatsapp_dumb" style="<?php echo $sStyleHidden_whatsapp_dumb; ?>"></TD>
   </tr>
<?php $sc_hidden_no = 1; ?>
</TABLE></div><!-- bloco_f -->
   <a name="bloco_3"></a>
<div id="div_hidden_bloco_3" style="display: none; width: 1px; height: 0px; overflow: scroll"><!-- bloco_c -->
<TABLE align="center" id="hidden_bloco_3" class="scFormTable<?php echo $this->classes_100perc_fields['table'] ?>" width="100%" style="height: 100%;"><?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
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
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos']['Lookup_crea_req']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos']['Lookup_crea_req'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos']['Lookup_crea_req']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos']['Lookup_crea_req'] = array(); 
}
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos']['Lookup_crea_req']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos']['Lookup_crea_req'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos']['Lookup_crea_req']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos']['Lookup_crea_req'] = array(); 
    }

   $old_value_dscto_gen = $this->dscto_gen;
   $old_value_valor_consignacion = $this->valor_consignacion;
   $old_value_departamento = $this->departamento;
   $old_value_municipio = $this->municipio;
   $old_value_ext = $this->ext;
   $old_value_num_personas = $this->num_personas;
   $old_value_bodega_inv = $this->bodega_inv;
   $old_value_bodega_con = $this->bodega_con;
   $old_value_resp_dev = $this->resp_dev;
   $old_value_resp_dev1 = $this->resp_dev1;
   $old_value_resp_cupos = $this->resp_cupos;
   $old_value_resp_cupos1 = $this->resp_cupos1;
   $old_value_vlr_max_inv = $this->vlr_max_inv;
   $old_value_margen_inv = $this->margen_inv;
   $old_value_codigoempresa = $this->codigoempresa;
   $this->nm_tira_formatacao();


   $unformatted_value_dscto_gen = $this->dscto_gen;
   $unformatted_value_valor_consignacion = $this->valor_consignacion;
   $unformatted_value_departamento = $this->departamento;
   $unformatted_value_municipio = $this->municipio;
   $unformatted_value_ext = $this->ext;
   $unformatted_value_num_personas = $this->num_personas;
   $unformatted_value_bodega_inv = $this->bodega_inv;
   $unformatted_value_bodega_con = $this->bodega_con;
   $unformatted_value_resp_dev = $this->resp_dev;
   $unformatted_value_resp_dev1 = $this->resp_dev1;
   $unformatted_value_resp_cupos = $this->resp_cupos;
   $unformatted_value_resp_cupos1 = $this->resp_cupos1;
   $unformatted_value_vlr_max_inv = $this->vlr_max_inv;
   $unformatted_value_margen_inv = $this->margen_inv;
   $unformatted_value_codigoempresa = $this->codigoempresa;

   $nm_comando = "SELECT      s.login,     CONCAT(p.primer_nombre, ' ', p.segundo_nombre, ' ', p.primer_apellido, ' ', p.segundo_apellido) AS emp FROM sec_users s JOIN empleados p ON s.name = p.id_t AND p.activo = 1 WHERE s.priv_admin != 'Y'   AND p.id_t IS NOT NULL ORDER BY s.login";

   $this->dscto_gen = $old_value_dscto_gen;
   $this->valor_consignacion = $old_value_valor_consignacion;
   $this->departamento = $old_value_departamento;
   $this->municipio = $old_value_municipio;
   $this->ext = $old_value_ext;
   $this->num_personas = $old_value_num_personas;
   $this->bodega_inv = $old_value_bodega_inv;
   $this->bodega_con = $old_value_bodega_con;
   $this->resp_dev = $old_value_resp_dev;
   $this->resp_dev1 = $old_value_resp_dev1;
   $this->resp_cupos = $old_value_resp_cupos;
   $this->resp_cupos1 = $old_value_resp_cupos1;
   $this->vlr_max_inv = $old_value_vlr_max_inv;
   $this->margen_inv = $old_value_margen_inv;
   $this->codigoempresa = $old_value_codigoempresa;

   $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_comando;
   $_SESSION['scriptcase']['sc_sql_ult_conexao'] = '';
   if ($nm_comando != "" && $rs = $this->Db->Execute($nm_comando))
   {
       while (!$rs->EOF) 
       { 
              $nmgp_def_dados .= $rs->fields[1] . "?#?" ; 
              $nmgp_def_dados .= $rs->fields[0] . "?#?N?@?" ; 
              $_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos']['Lookup_crea_req'][] = $rs->fields[0];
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
   echo " <span id=\"idAjaxSelect_crea_req\" class=\"" . $this->classes_100perc_fields['span_select'] . "\"><select class=\"sc-js-input scFormObjectOdd css_crea_req_obj" . $this->classes_100perc_fields['input'] . "\" style=\"\" id=\"id_sc_field_crea_req\" name=\"crea_req_orig\" size=\"7\" multiple onDblClick=\"nm_add_sel('crea_req_orig', 'crea_req_dest', null);  \" alt=\"{type: 'select', enterTab: true}\">" ; 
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
   echo " <select class=\"sc-js-input scFormObjectOdd css_crea_req_obj" . $this->classes_100perc_fields['input'] . "\" style=\"\" name=\"crea_req_dest\"  onBlur=\"scCssBlur(this);\"  onFocus=\"scCssFocus(this);\"  size=7 multiple onDblClick=\"nm_del_sel('crea_req_dest', 'crea_req_orig', null);  \" alt=\"{type: 'select', enterTab: true}\">";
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
   <a name="bloco_4"></a>
<div id="div_hidden_bloco_4" style="display: none; width: 1px; height: 0px; overflow: scroll"><!-- bloco_c -->
<TABLE align="center" id="hidden_bloco_4" class="scFormTable<?php echo $this->classes_100perc_fields['table'] ?>" width="100%" style="height: 100%;"><?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
   if (!isset($this->nm_new_label['personal_compras']))
   {
       $this->nm_new_label['personal_compras'] = " Personal encargado para realizar compras";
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
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos']['Lookup_personal_compras']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos']['Lookup_personal_compras'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos']['Lookup_personal_compras']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos']['Lookup_personal_compras'] = array(); 
}
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos']['Lookup_personal_compras']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos']['Lookup_personal_compras'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos']['Lookup_personal_compras']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos']['Lookup_personal_compras'] = array(); 
    }

   $old_value_dscto_gen = $this->dscto_gen;
   $old_value_valor_consignacion = $this->valor_consignacion;
   $old_value_departamento = $this->departamento;
   $old_value_municipio = $this->municipio;
   $old_value_ext = $this->ext;
   $old_value_num_personas = $this->num_personas;
   $old_value_bodega_inv = $this->bodega_inv;
   $old_value_bodega_con = $this->bodega_con;
   $old_value_resp_dev = $this->resp_dev;
   $old_value_resp_dev1 = $this->resp_dev1;
   $old_value_resp_cupos = $this->resp_cupos;
   $old_value_resp_cupos1 = $this->resp_cupos1;
   $old_value_vlr_max_inv = $this->vlr_max_inv;
   $old_value_margen_inv = $this->margen_inv;
   $old_value_codigoempresa = $this->codigoempresa;
   $this->nm_tira_formatacao();


   $unformatted_value_dscto_gen = $this->dscto_gen;
   $unformatted_value_valor_consignacion = $this->valor_consignacion;
   $unformatted_value_departamento = $this->departamento;
   $unformatted_value_municipio = $this->municipio;
   $unformatted_value_ext = $this->ext;
   $unformatted_value_num_personas = $this->num_personas;
   $unformatted_value_bodega_inv = $this->bodega_inv;
   $unformatted_value_bodega_con = $this->bodega_con;
   $unformatted_value_resp_dev = $this->resp_dev;
   $unformatted_value_resp_dev1 = $this->resp_dev1;
   $unformatted_value_resp_cupos = $this->resp_cupos;
   $unformatted_value_resp_cupos1 = $this->resp_cupos1;
   $unformatted_value_vlr_max_inv = $this->vlr_max_inv;
   $unformatted_value_margen_inv = $this->margen_inv;
   $unformatted_value_codigoempresa = $this->codigoempresa;

   $nm_comando = "SELECT      s.login,     CONCAT(p.primer_nombre, ' ', p.segundo_nombre, ' ', p.primer_apellido, ' ', p.segundo_apellido) AS emp FROM sec_users s JOIN empleados p ON s.name = p.id_t AND p.activo = 1 WHERE s.priv_admin != 'Y'   AND p.id_t IS NOT NULL ORDER BY s.login";

   $this->dscto_gen = $old_value_dscto_gen;
   $this->valor_consignacion = $old_value_valor_consignacion;
   $this->departamento = $old_value_departamento;
   $this->municipio = $old_value_municipio;
   $this->ext = $old_value_ext;
   $this->num_personas = $old_value_num_personas;
   $this->bodega_inv = $old_value_bodega_inv;
   $this->bodega_con = $old_value_bodega_con;
   $this->resp_dev = $old_value_resp_dev;
   $this->resp_dev1 = $old_value_resp_dev1;
   $this->resp_cupos = $old_value_resp_cupos;
   $this->resp_cupos1 = $old_value_resp_cupos1;
   $this->vlr_max_inv = $old_value_vlr_max_inv;
   $this->margen_inv = $old_value_margen_inv;
   $this->codigoempresa = $old_value_codigoempresa;

   $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_comando;
   $_SESSION['scriptcase']['sc_sql_ult_conexao'] = '';
   if ($nm_comando != "" && $rs = $this->Db->Execute($nm_comando))
   {
       while (!$rs->EOF) 
       { 
              $nmgp_def_dados .= $rs->fields[1] . "?#?" ; 
              $nmgp_def_dados .= $rs->fields[0] . "?#?N?@?" ; 
              $_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos']['Lookup_personal_compras'][] = $rs->fields[0];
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
   echo " <span id=\"idAjaxSelect_personal_compras\" class=\"" . $this->classes_100perc_fields['span_select'] . "\"><select class=\"sc-js-input scFormObjectOdd css_personal_compras_obj" . $this->classes_100perc_fields['input'] . "\" style=\"\" id=\"id_sc_field_personal_compras\" name=\"personal_compras_orig\" size=\"7\" multiple onDblClick=\"nm_add_sel('personal_compras_orig', 'personal_compras_dest', null);  \" alt=\"{type: 'select', enterTab: true}\">" ; 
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
   echo " <select class=\"sc-js-input scFormObjectOdd css_personal_compras_obj" . $this->classes_100perc_fields['input'] . "\" style=\"\" name=\"personal_compras_dest\"  onBlur=\"scCssBlur(this);\"  onFocus=\"scCssFocus(this);\"  size=7 multiple onDblClick=\"nm_del_sel('personal_compras_dest', 'personal_compras_orig', null);  \" alt=\"{type: 'select', enterTab: true}\">";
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






<?php $sStyleHidden_personal_compras_dumb = ('' == $sStyleHidden_personal_compras) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_personal_compras_dumb" style="<?php echo $sStyleHidden_personal_compras_dumb; ?>"></TD>
   </tr>
<?php $sc_hidden_no = 1; ?>
</TABLE></div><!-- bloco_f -->
   <a name="bloco_5"></a>
<div id="div_hidden_bloco_5" style="display: none; width: 1px; height: 0px; overflow: scroll"><!-- bloco_c -->
<TABLE align="center" id="hidden_bloco_5" class="scFormTable<?php echo $this->classes_100perc_fields['table'] ?>" width="100%" style="height: 100%;"><?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
   if (!isset($this->nm_new_label['aprobador_rq']))
   {
       $this->nm_new_label['aprobador_rq'] = "Aprobador Requisiciones";
   }
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $aprobador_rq = $this->aprobador_rq;
   $sStyleHidden_aprobador_rq = '';
   if (isset($this->nmgp_cmp_hidden['aprobador_rq']) && $this->nmgp_cmp_hidden['aprobador_rq'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['aprobador_rq']);
       $sStyleHidden_aprobador_rq = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_aprobador_rq = 'display: none;';
   $sStyleReadInp_aprobador_rq = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['aprobador_rq']) && $this->nmgp_cmp_readonly['aprobador_rq'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['aprobador_rq']);
       $sStyleReadLab_aprobador_rq = '';
       $sStyleReadInp_aprobador_rq = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['aprobador_rq']) && $this->nmgp_cmp_hidden['aprobador_rq'] == 'off') { $sc_hidden_yes++; ?>
<input type=hidden name="aprobador_rq" value="<?php echo $this->form_encode_input($this->aprobador_rq) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>
<?php  $this->aprobador_rq_1 = explode(",", trim($this->aprobador_rq)) ; ?>
    <TD class="scFormDataOdd css_aprobador_rq_line" id="hidden_field_data_aprobador_rq" style="<?php echo $sStyleHidden_aprobador_rq; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_aprobador_rq_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_aprobador_rq_label" style=""><span id="id_label_aprobador_rq"><?php echo $this->nm_new_label['aprobador_rq']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["aprobador_rq"]) &&  $this->nmgp_cmp_readonly["aprobador_rq"] == "on") { 
 
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos']['Lookup_aprobador_rq']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos']['Lookup_aprobador_rq'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos']['Lookup_aprobador_rq']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos']['Lookup_aprobador_rq'] = array(); 
}
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos']['Lookup_aprobador_rq']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos']['Lookup_aprobador_rq'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos']['Lookup_aprobador_rq']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos']['Lookup_aprobador_rq'] = array(); 
    }

   $old_value_dscto_gen = $this->dscto_gen;
   $old_value_valor_consignacion = $this->valor_consignacion;
   $old_value_departamento = $this->departamento;
   $old_value_municipio = $this->municipio;
   $old_value_ext = $this->ext;
   $old_value_num_personas = $this->num_personas;
   $old_value_bodega_inv = $this->bodega_inv;
   $old_value_bodega_con = $this->bodega_con;
   $old_value_resp_dev = $this->resp_dev;
   $old_value_resp_dev1 = $this->resp_dev1;
   $old_value_resp_cupos = $this->resp_cupos;
   $old_value_resp_cupos1 = $this->resp_cupos1;
   $old_value_vlr_max_inv = $this->vlr_max_inv;
   $old_value_margen_inv = $this->margen_inv;
   $old_value_codigoempresa = $this->codigoempresa;
   $this->nm_tira_formatacao();


   $unformatted_value_dscto_gen = $this->dscto_gen;
   $unformatted_value_valor_consignacion = $this->valor_consignacion;
   $unformatted_value_departamento = $this->departamento;
   $unformatted_value_municipio = $this->municipio;
   $unformatted_value_ext = $this->ext;
   $unformatted_value_num_personas = $this->num_personas;
   $unformatted_value_bodega_inv = $this->bodega_inv;
   $unformatted_value_bodega_con = $this->bodega_con;
   $unformatted_value_resp_dev = $this->resp_dev;
   $unformatted_value_resp_dev1 = $this->resp_dev1;
   $unformatted_value_resp_cupos = $this->resp_cupos;
   $unformatted_value_resp_cupos1 = $this->resp_cupos1;
   $unformatted_value_vlr_max_inv = $this->vlr_max_inv;
   $unformatted_value_margen_inv = $this->margen_inv;
   $unformatted_value_codigoempresa = $this->codigoempresa;

   $nm_comando = "SELECT      s.login,     CONCAT(p.primer_nombre, ' ', p.segundo_nombre, ' ', p.primer_apellido, ' ', p.segundo_apellido) AS emp FROM sec_users s JOIN empleados p ON s.name = p.id_t AND p.activo = 1 WHERE s.priv_admin != 'Y'   AND p.id_t IS NOT NULL ORDER BY s.login";

   $this->dscto_gen = $old_value_dscto_gen;
   $this->valor_consignacion = $old_value_valor_consignacion;
   $this->departamento = $old_value_departamento;
   $this->municipio = $old_value_municipio;
   $this->ext = $old_value_ext;
   $this->num_personas = $old_value_num_personas;
   $this->bodega_inv = $old_value_bodega_inv;
   $this->bodega_con = $old_value_bodega_con;
   $this->resp_dev = $old_value_resp_dev;
   $this->resp_dev1 = $old_value_resp_dev1;
   $this->resp_cupos = $old_value_resp_cupos;
   $this->resp_cupos1 = $old_value_resp_cupos1;
   $this->vlr_max_inv = $old_value_vlr_max_inv;
   $this->margen_inv = $old_value_margen_inv;
   $this->codigoempresa = $old_value_codigoempresa;

   $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_comando;
   $_SESSION['scriptcase']['sc_sql_ult_conexao'] = '';
   if ($nm_comando != "" && $rs = $this->Db->Execute($nm_comando))
   {
       while (!$rs->EOF) 
       { 
              $nmgp_def_dados .= $rs->fields[1] . "?#?" ; 
              $nmgp_def_dados .= $rs->fields[0] . "?#?N?@?" ; 
              $_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos']['Lookup_aprobador_rq'][] = $rs->fields[0];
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
   $aprobador_rq_look = ""; 
   $todox = str_replace("?#?@?#?", "?#?@ ?#?", trim($nmgp_def_dados)) ; 
   $todo  = explode("?@?", $todox) ; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->aprobador_rq_1))
          {
              foreach ($this->aprobador_rq_1 as $tmp_aprobador_rq)
              {
                  if (trim($tmp_aprobador_rq) === trim($cadaselect[1])) { $aprobador_rq_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->aprobador_rq) === trim($cadaselect[1])) { $aprobador_rq_look .= $cadaselect[0]; } 
          $x++; 
   }

?>
<input type="hidden" name="aprobador_rq" value="<?php echo $this->form_encode_input($aprobador_rq) . "\">" . $aprobador_rq_look . ""; ?>
<?php } else { ?>
<?php
   $todo = $this->Form_lookup_aprobador_rq();
   $x = 0 ; 
   $aprobador_rq_look = ""; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->aprobador_rq_1))
          {
              foreach ($this->aprobador_rq_1 as $tmp_aprobador_rq)
              {
                  if (trim($tmp_aprobador_rq) === trim($cadaselect[1])) { $aprobador_rq_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->aprobador_rq) === trim($cadaselect[1])) { $aprobador_rq_look .= $cadaselect[0]; } 
          $x++; 
   }
          if (empty($aprobador_rq_look))
          {
              $aprobador_rq_look = $this->aprobador_rq;
          }
   $x = 0; 
   echo "<span id=\"id_read_on_aprobador_rq\" class=\"css_aprobador_rq_line\" style=\"" .  $sStyleReadLab_aprobador_rq . "\">" . $this->form_format_readonly("aprobador_rq", $this->form_encode_input($aprobador_rq_look)) . "</span><span id=\"id_read_off_aprobador_rq\" class=\"css_read_off_aprobador_rq" . $this->classes_100perc_fields['span_input'] . "\" style=\"white-space: nowrap; " . $sStyleReadInp_aprobador_rq . "\">";
   echo "<table style=\"display: inline-block\"><tr><td>" ; 
   echo " <span id=\"idAjaxSelect_aprobador_rq\" class=\"" . $this->classes_100perc_fields['span_select'] . "\"><select class=\"sc-js-input scFormObjectOdd css_aprobador_rq_obj" . $this->classes_100perc_fields['input'] . "\" style=\"\" id=\"id_sc_field_aprobador_rq\" name=\"aprobador_rq_orig\" size=\"7\" multiple onDblClick=\"nm_add_sel('aprobador_rq_orig', 'aprobador_rq_dest', null);  \" alt=\"{type: 'select', enterTab: true}\">" ; 
   echo "\r" ; 
   while (!empty($todo[$x]) && !$nm_nao_carga) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          echo "  <option value=\"$cadaselect[1]\"" ; 
          foreach ($this->aprobador_rq_1 as $Dados)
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
   echo "<div class='scBtnPassField' id='aprobador_rq_all_right'>";
   echo         $sCondStyle = '';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "bpassfld_rightall", "nm_add_all('aprobador_rq_orig', 'aprobador_rq_dest', null);    return false;", "nm_add_all('aprobador_rq_orig', 'aprobador_rq_dest', null);    return false;", "Bbpassfld_rightall", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "", "", "", "");?>
 
<?php
;
   echo "</div>";
   echo "<div class='scBtnPassField'>";
   echo         $sCondStyle = '';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "bpassfld_right", "nm_add_sel('aprobador_rq_orig', 'aprobador_rq_dest', null);    return false;", "nm_add_sel('aprobador_rq_orig', 'aprobador_rq_dest', null);    return false;", "Bbpassfld_righ", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "", "", "", "");?>
 
<?php
;
   echo "</div>";
   echo "<div class='scBtnPassField'>";
   echo         $sCondStyle = '';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "bpassfld_left", "nm_del_sel('aprobador_rq_dest', 'aprobador_rq_orig', null);    return false;", "nm_del_sel('aprobador_rq_dest', 'aprobador_rq_orig', null);    return false;", "Bbpassfld_left", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "", "", "", "");?>
 
<?php
;
   echo "</div>";
   echo "<div class='scBtnPassField' id='aprobador_rq_all_left'>";
   echo         $sCondStyle = '';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "bpassfld_leftall", "nm_del_all('aprobador_rq_dest', 'aprobador_rq_orig', null);    return false;", "nm_del_all('aprobador_rq_dest', 'aprobador_rq_orig', null);    return false;", "Bbpassfld_leftall", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "", "", "", "");?>
 
<?php
;
   echo "</div>";
   echo "</td>";
   echo "<td>";
   echo " <select class=\"sc-js-input scFormObjectOdd css_aprobador_rq_obj" . $this->classes_100perc_fields['input'] . "\" style=\"\" name=\"aprobador_rq_dest\"  onBlur=\"scCssBlur(this);\"  onFocus=\"scCssFocus(this);\"  size=7 multiple onDblClick=\"nm_del_sel('aprobador_rq_dest', 'aprobador_rq_orig', null);  \" alt=\"{type: 'select', enterTab: true}\">";
   $x = 0 ; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          foreach ($this->aprobador_rq_1 as $Dados)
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
   echo " <input type=\"hidden\" name=\"aprobador_rq\" value=\"\">" ; 
   echo "</td></tr></table>";
   echo " <script>document.F1.aprobador_rq_dest.selectedIndex = -1;</script>" ; 
   echo "\r" ; 
   echo "</span>";
?> 
<?php  }?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_aprobador_rq_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_aprobador_rq_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 






<?php $sStyleHidden_aprobador_rq_dumb = ('' == $sStyleHidden_aprobador_rq) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_aprobador_rq_dumb" style="<?php echo $sStyleHidden_aprobador_rq_dumb; ?>"></TD>
   </tr>
<?php $sc_hidden_no = 1; ?>
</TABLE></div><!-- bloco_f -->
   <a name="bloco_6"></a>
<div id="div_hidden_bloco_6" style="display: none; width: 1px; height: 0px; overflow: scroll"><!-- bloco_c -->
<TABLE align="center" id="hidden_bloco_6" class="scFormTable<?php echo $this->classes_100perc_fields['table'] ?>" width="100%" style="height: 100%;"><?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
   if (!isset($this->nm_new_label['autoriza_req']))
   {
       $this->nm_new_label['autoriza_req'] = " Personal autorizado para requisiciones";
   }
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $autoriza_req = $this->autoriza_req;
   $sStyleHidden_autoriza_req = '';
   if (isset($this->nmgp_cmp_hidden['autoriza_req']) && $this->nmgp_cmp_hidden['autoriza_req'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['autoriza_req']);
       $sStyleHidden_autoriza_req = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_autoriza_req = 'display: none;';
   $sStyleReadInp_autoriza_req = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['autoriza_req']) && $this->nmgp_cmp_readonly['autoriza_req'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['autoriza_req']);
       $sStyleReadLab_autoriza_req = '';
       $sStyleReadInp_autoriza_req = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['autoriza_req']) && $this->nmgp_cmp_hidden['autoriza_req'] == 'off') { $sc_hidden_yes++; ?>
<input type=hidden name="autoriza_req" value="<?php echo $this->form_encode_input($this->autoriza_req) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>
<?php  $this->autoriza_req_1 = explode(",", trim($this->autoriza_req)) ; ?>
    <TD class="scFormDataOdd css_autoriza_req_line" id="hidden_field_data_autoriza_req" style="<?php echo $sStyleHidden_autoriza_req; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_autoriza_req_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_autoriza_req_label" style=""><span id="id_label_autoriza_req"><?php echo $this->nm_new_label['autoriza_req']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["autoriza_req"]) &&  $this->nmgp_cmp_readonly["autoriza_req"] == "on") { 
 
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos']['Lookup_autoriza_req']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos']['Lookup_autoriza_req'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos']['Lookup_autoriza_req']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos']['Lookup_autoriza_req'] = array(); 
}
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos']['Lookup_autoriza_req']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos']['Lookup_autoriza_req'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos']['Lookup_autoriza_req']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos']['Lookup_autoriza_req'] = array(); 
    }

   $old_value_dscto_gen = $this->dscto_gen;
   $old_value_valor_consignacion = $this->valor_consignacion;
   $old_value_departamento = $this->departamento;
   $old_value_municipio = $this->municipio;
   $old_value_ext = $this->ext;
   $old_value_num_personas = $this->num_personas;
   $old_value_bodega_inv = $this->bodega_inv;
   $old_value_bodega_con = $this->bodega_con;
   $old_value_resp_dev = $this->resp_dev;
   $old_value_resp_dev1 = $this->resp_dev1;
   $old_value_resp_cupos = $this->resp_cupos;
   $old_value_resp_cupos1 = $this->resp_cupos1;
   $old_value_vlr_max_inv = $this->vlr_max_inv;
   $old_value_margen_inv = $this->margen_inv;
   $old_value_codigoempresa = $this->codigoempresa;
   $this->nm_tira_formatacao();


   $unformatted_value_dscto_gen = $this->dscto_gen;
   $unformatted_value_valor_consignacion = $this->valor_consignacion;
   $unformatted_value_departamento = $this->departamento;
   $unformatted_value_municipio = $this->municipio;
   $unformatted_value_ext = $this->ext;
   $unformatted_value_num_personas = $this->num_personas;
   $unformatted_value_bodega_inv = $this->bodega_inv;
   $unformatted_value_bodega_con = $this->bodega_con;
   $unformatted_value_resp_dev = $this->resp_dev;
   $unformatted_value_resp_dev1 = $this->resp_dev1;
   $unformatted_value_resp_cupos = $this->resp_cupos;
   $unformatted_value_resp_cupos1 = $this->resp_cupos1;
   $unformatted_value_vlr_max_inv = $this->vlr_max_inv;
   $unformatted_value_margen_inv = $this->margen_inv;
   $unformatted_value_codigoempresa = $this->codigoempresa;

   $nm_comando = "SELECT      s.login,     CONCAT(p.primer_nombre, ' ', p.segundo_nombre, ' ', p.primer_apellido, ' ', p.segundo_apellido) AS emp FROM sec_users s JOIN empleados p ON s.name = p.id_t AND p.activo = 1 WHERE s.priv_admin != 'Y'   AND p.id_t IS NOT NULL ORDER BY s.login";

   $this->dscto_gen = $old_value_dscto_gen;
   $this->valor_consignacion = $old_value_valor_consignacion;
   $this->departamento = $old_value_departamento;
   $this->municipio = $old_value_municipio;
   $this->ext = $old_value_ext;
   $this->num_personas = $old_value_num_personas;
   $this->bodega_inv = $old_value_bodega_inv;
   $this->bodega_con = $old_value_bodega_con;
   $this->resp_dev = $old_value_resp_dev;
   $this->resp_dev1 = $old_value_resp_dev1;
   $this->resp_cupos = $old_value_resp_cupos;
   $this->resp_cupos1 = $old_value_resp_cupos1;
   $this->vlr_max_inv = $old_value_vlr_max_inv;
   $this->margen_inv = $old_value_margen_inv;
   $this->codigoempresa = $old_value_codigoempresa;

   $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_comando;
   $_SESSION['scriptcase']['sc_sql_ult_conexao'] = '';
   if ($nm_comando != "" && $rs = $this->Db->Execute($nm_comando))
   {
       while (!$rs->EOF) 
       { 
              $nmgp_def_dados .= $rs->fields[1] . "?#?" ; 
              $nmgp_def_dados .= $rs->fields[0] . "?#?N?@?" ; 
              $_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos']['Lookup_autoriza_req'][] = $rs->fields[0];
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
   $autoriza_req_look = ""; 
   $todox = str_replace("?#?@?#?", "?#?@ ?#?", trim($nmgp_def_dados)) ; 
   $todo  = explode("?@?", $todox) ; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->autoriza_req_1))
          {
              foreach ($this->autoriza_req_1 as $tmp_autoriza_req)
              {
                  if (trim($tmp_autoriza_req) === trim($cadaselect[1])) { $autoriza_req_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->autoriza_req) === trim($cadaselect[1])) { $autoriza_req_look .= $cadaselect[0]; } 
          $x++; 
   }

?>
<input type="hidden" name="autoriza_req" value="<?php echo $this->form_encode_input($autoriza_req) . "\">" . $autoriza_req_look . ""; ?>
<?php } else { ?>
<?php
   $todo = $this->Form_lookup_autoriza_req();
   $x = 0 ; 
   $autoriza_req_look = ""; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->autoriza_req_1))
          {
              foreach ($this->autoriza_req_1 as $tmp_autoriza_req)
              {
                  if (trim($tmp_autoriza_req) === trim($cadaselect[1])) { $autoriza_req_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->autoriza_req) === trim($cadaselect[1])) { $autoriza_req_look .= $cadaselect[0]; } 
          $x++; 
   }
          if (empty($autoriza_req_look))
          {
              $autoriza_req_look = $this->autoriza_req;
          }
   $x = 0; 
   echo "<span id=\"id_read_on_autoriza_req\" class=\"css_autoriza_req_line\" style=\"" .  $sStyleReadLab_autoriza_req . "\">" . $this->form_format_readonly("autoriza_req", $this->form_encode_input($autoriza_req_look)) . "</span><span id=\"id_read_off_autoriza_req\" class=\"css_read_off_autoriza_req" . $this->classes_100perc_fields['span_input'] . "\" style=\"white-space: nowrap; " . $sStyleReadInp_autoriza_req . "\">";
   echo "<table style=\"display: inline-block\"><tr><td>" ; 
   echo " <span id=\"idAjaxSelect_autoriza_req\" class=\"" . $this->classes_100perc_fields['span_select'] . "\"><select class=\"sc-js-input scFormObjectOdd css_autoriza_req_obj" . $this->classes_100perc_fields['input'] . "\" style=\"\" id=\"id_sc_field_autoriza_req\" name=\"autoriza_req_orig\" size=\"7\" multiple onDblClick=\"nm_add_sel('autoriza_req_orig', 'autoriza_req_dest', null);  \" alt=\"{type: 'select', enterTab: true}\">" ; 
   echo "\r" ; 
   while (!empty($todo[$x]) && !$nm_nao_carga) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          echo "  <option value=\"$cadaselect[1]\"" ; 
          foreach ($this->autoriza_req_1 as $Dados)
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
   echo "<div class='scBtnPassField' id='autoriza_req_all_right'>";
   echo         $sCondStyle = '';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "bpassfld_rightall", "nm_add_all('autoriza_req_orig', 'autoriza_req_dest', null);    return false;", "nm_add_all('autoriza_req_orig', 'autoriza_req_dest', null);    return false;", "Bbpassfld_rightall", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "", "", "", "");?>
 
<?php
;
   echo "</div>";
   echo "<div class='scBtnPassField'>";
   echo         $sCondStyle = '';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "bpassfld_right", "nm_add_sel('autoriza_req_orig', 'autoriza_req_dest', null);    return false;", "nm_add_sel('autoriza_req_orig', 'autoriza_req_dest', null);    return false;", "Bbpassfld_righ", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "", "", "", "");?>
 
<?php
;
   echo "</div>";
   echo "<div class='scBtnPassField'>";
   echo         $sCondStyle = '';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "bpassfld_left", "nm_del_sel('autoriza_req_dest', 'autoriza_req_orig', null);    return false;", "nm_del_sel('autoriza_req_dest', 'autoriza_req_orig', null);    return false;", "Bbpassfld_left", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "", "", "", "");?>
 
<?php
;
   echo "</div>";
   echo "<div class='scBtnPassField' id='autoriza_req_all_left'>";
   echo         $sCondStyle = '';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "bpassfld_leftall", "nm_del_all('autoriza_req_dest', 'autoriza_req_orig', null);    return false;", "nm_del_all('autoriza_req_dest', 'autoriza_req_orig', null);    return false;", "Bbpassfld_leftall", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "", "", "", "");?>
 
<?php
;
   echo "</div>";
   echo "</td>";
   echo "<td>";
   echo " <select class=\"sc-js-input scFormObjectOdd css_autoriza_req_obj" . $this->classes_100perc_fields['input'] . "\" style=\"\" name=\"autoriza_req_dest\"  onBlur=\"scCssBlur(this);\"  onFocus=\"scCssFocus(this);\"  size=7 multiple onDblClick=\"nm_del_sel('autoriza_req_dest', 'autoriza_req_orig', null);  \" alt=\"{type: 'select', enterTab: true}\">";
   $x = 0 ; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          foreach ($this->autoriza_req_1 as $Dados)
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
   echo " <input type=\"hidden\" name=\"autoriza_req\" value=\"\">" ; 
   echo "</td></tr></table>";
   echo " <script>document.F1.autoriza_req_dest.selectedIndex = -1;</script>" ; 
   echo "\r" ; 
   echo "</span>";
?> 
<?php  }?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_autoriza_req_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_autoriza_req_text"></span></td></tr></table></td></tr></table> </TD>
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






</TABLE></div><!-- bloco_f -->
   </div>
