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
 <TITLE><?php if ('novo' == $this->nmgp_opcao) { echo strip_tags("Nuevo egreso"); } else { echo strip_tags("Modificar egreso"); } ?></TITLE>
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
.css_read_off_fecha_cheque button {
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
 if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_egreso_mob']['embutida_pdf']))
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
 <link rel="stylesheet" type="text/css" href="<?php echo $this->Ini->path_link ?>_lib/css/<?php echo $this->Ini->str_schema_all ?>_btngrp.css" />
 <link rel="stylesheet" type="text/css" href="<?php echo $this->Ini->path_link ?>_lib/css/<?php echo $this->Ini->str_schema_all ?>_btngrp<?php echo $_SESSION['scriptcase']['reg_conf']['css_dir'] ?>.css" media="screen" />
 <link rel="stylesheet" type="text/css" href="<?php echo $this->Ini->path_link ?>_lib/css/<?php echo $this->Ini->str_schema_all ?>_progressbar.css" />
 <link rel="stylesheet" type="text/css" href="<?php echo $this->Ini->path_link ?>_lib/css/<?php echo $this->Ini->str_schema_all ?>_progressbar<?php echo $_SESSION['scriptcase']['reg_conf']['css_dir'] ?>.css" />
<?php
   include_once("../_lib/css/" . $this->Ini->str_schema_all . "_tab.php");
 }
?>
 <link rel="stylesheet" type="text/css" href="<?php echo $this->Ini->path_link ?>form_bancos_egreso/form_bancos_egreso_<?php echo strtolower($_SESSION['scriptcase']['reg_conf']['css_dir']) ?>.css" />

<script>
var scFocusFirstErrorField = false;
var scFocusFirstErrorName  = "<?php echo $this->scFormFocusErrorName; ?>";
</script>

<?php
include_once("form_bancos_egreso_mob_sajax_js.php");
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

 function recargar_detalles(nombre_form) {
  document.getElementById('nmsc_iframe_liga_'+nombre_form).contentDocument.location.reload(true);
  saludar("Se ha cambiado el tercero y se han cambiado los detalles de la factura, por favor modifique los nuevas cantidades a pagar");
 } // recargar_detalles
<?php

include_once('form_bancos_egreso_mob_jquery.php');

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

  $(".scBtnGrpText").mouseover(function() { $(this).addClass("scBtnGrpTextOver"); }).mouseout(function() { $(this).removeClass("scBtnGrpTextOver"); });
     $(".scBtnGrpClick").mouseup(function(){
          event.preventDefault();
          if(event.target !== event.currentTarget) return;
          if($(this).find("a").prop('href') != '')
          {
              $(this).find("a").click();
          }
          else
          {
              eval($(this).find("a").prop('onclick'));
          }
  });
  scJQElementsAdd('');

  scJQGeneralAdd();

  addAutocomplete(this);

  $("#hidden_bloco_6,#hidden_bloco_7,#hidden_bloco_9").each(function() {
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
   function SC_btn_grp_text() {
      $(".scBtnGrpText").mouseover(function() { $(this).addClass("scBtnGrpTextOver"); }).mouseout(function() { $(this).removeClass("scBtnGrpTextOver"); });
   };
 if($(".sc-ui-block-control").length) {
  preloadBlock = new Image();
  preloadBlock.src = "<?php echo $this->Ini->path_icones; ?>/" + sc_blockExp;
 }

 var show_block = {
    "hidden_bloco_6": true,
    "hidden_bloco_7": true,
    "hidden_bloco_9": true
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
    if ("hidden_bloco_6" == block_id) {
      scAjaxDetailHeight("form_bancos_asiento_manual", $($("#nmsc_iframe_liga_form_bancos_asiento_manual")[0].contentWindow.document).innerHeight());
    }
    if ("hidden_bloco_7" == block_id) {
      scAjaxDetailHeight("form_egreso_detalle", $($("#nmsc_iframe_liga_form_egreso_detalle")[0].contentWindow.document).innerHeight());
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


  $(".sc-ui-autocomp-tercero", elem).on("focus", function() {
   var sId = $(this).attr("id").substr(6);
   scEventControl_data[sId]["autocomp"] = true;
  }).on("blur", function() {
   var sId = $(this).attr("id").substr(6), sRow = "tercero" != sId ? sId.substr(7) : "";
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
   minimumInputLength: 3,
   language: {
    inputTooShort: function() {
     return "<?php echo sprintf($this->Ini->Nm_lang['lang_autocomp_tooshort'], 3) ?>";
    },
    noResults: function() {
     return "<?php echo $this->Ini->Nm_lang['lang_autocomp_notfound'] ?>";
    },
    searching: function() {
     return "<?php echo $this->Ini->Nm_lang['lang_autocomp_searching'] ?>";
    }
   },
   ajax: {
    url: "form_bancos_egreso_mob.php",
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
      nmgp_parms: "NM_ajax_opcao?#?autocomp_tercero",
      script_case_init: document.F2.script_case_init.value
     }
     return query;
    }
   }
  }).on("change", function(e) {
   var sId = $(this).attr("id").substr(6);
   $("#id_sc_field_" + sId).trigger("change");
  }).on("select2:open", function(e) {
   var sId = $(this).attr("id").substr(6), sRow = "tercero" != sId ? sId.substr(7) : "";
   sc_form_bancos_egreso_mob_tercero_onfocus("id_sc_field_" + sId, sRow);
  }).on("select2:close", function(e) {
   var sId = $(this).attr("id").substr(6);
   $("#id_sc_field_" + sId).trigger("blur");
  }).on("select2:select", function(e) {
   var sId = $(this).attr("id").substr(6);
   $("#id_sc_field_" + sId).val(e.params.data.id);
  });

  $(".sc-ui-autocomp-num_cuenta", elem).on("focus", function() {
   var sId = $(this).attr("id").substr(6);
   scEventControl_data[sId]["autocomp"] = true;
  }).on("blur", function() {
   var sId = $(this).attr("id").substr(6), sRow = "num_cuenta" != sId ? sId.substr(10) : "";
   if ("" == $(this).val()) {
    var hasChanged = "" != $("#id_sc_field_" + sId).val();
    $("#id_sc_field_" + sId).val("");
    if (hasChanged) {
     if ('function' == typeof do_ajax_form_bancos_egreso_mob_event_num_cuenta_onchange) { do_ajax_form_bancos_egreso_mob_event_num_cuenta_onchange(sRow); }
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
     url: "form_bancos_egreso_mob.php",
     dataType: "json",
     data: {
      term: request.term,
      nmgp_opcao: "ajax_autocomp",
      nmgp_parms: "NM_ajax_opcao?#?autocomp_num_cuenta",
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
    var sId = $(this).attr("id").substr(6), sRow = 'num_cuenta' != sId ? sId.substr(10) : '';
    if ("" == $(this).val()) {
     do_ajax_form_bancos_egreso_mob_event_num_cuenta_onchange(sRow);
    }
   },
   focus: function (event, ui) {
    var sId = $(this).attr("id").substr(6), sRow = 'num_cuenta' != sId ? sId.substr(10) : '';
    $("#id_sc_field_" + sId).val(ui.item.value);
    $(this).val(ui.item.label);
    event.preventDefault();
   },
   select: function (event, ui) {
    var sId = $(this).attr("id").substr(6), sRow = 'num_cuenta' != sId ? sId.substr(10) : '';
    $("#id_sc_field_" + sId).val(ui.item.value);
    $(this).val(ui.item.label);
    do_ajax_form_bancos_egreso_mob_event_num_cuenta_onchange(sRow);
    event.preventDefault();
    $("#id_sc_field_" + sId).trigger("focus");
   }
  });
  $("#id_ac_num_cuenta", elem).on("focus", function() {
    $("#id_sc_field_num_cuenta").trigger("focus");
  }).on("blur", function() {
    $("#id_sc_field_num_cuenta").trigger("blur");
  });

  $(".sc-ui-autocomp-prefijo", elem).on("focus", function() {
   var sId = $(this).attr("id").substr(6);
   scEventControl_data[sId]["autocomp"] = true;
  }).on("blur", function() {
   var sId = $(this).attr("id").substr(6), sRow = "prefijo" != sId ? sId.substr(7) : "";
   if ("" == $(this).val()) {
    var hasChanged = "" != $("#id_sc_field_" + sId).val();
    $("#id_sc_field_" + sId).val("");
    if (hasChanged) {
     if ('function' == typeof do_ajax_form_bancos_egreso_mob_event_prefijo_onchange) { do_ajax_form_bancos_egreso_mob_event_prefijo_onchange(sRow); }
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
     url: "form_bancos_egreso_mob.php",
     dataType: "json",
     data: {
      term: request.term,
      nmgp_opcao: "ajax_autocomp",
      nmgp_parms: "NM_ajax_opcao?#?autocomp_prefijo",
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
    var sId = $(this).attr("id").substr(6), sRow = 'prefijo' != sId ? sId.substr(7) : '';
    $("#id_sc_field_" + sId).val(ui.item.value);
    $(this).val(ui.item.label);
    event.preventDefault();
   },
   select: function (event, ui) {
    var sId = $(this).attr("id").substr(6), sRow = 'prefijo' != sId ? sId.substr(7) : '';
    $("#id_sc_field_" + sId).val(ui.item.value);
    $(this).val(ui.item.label);
    event.preventDefault();
    $("#id_sc_field_" + sId).trigger("focus");
   }
  });
  $("#id_ac_prefijo", elem).on("focus", function() {
    $("#id_sc_field_prefijo").trigger("focus");
  }).on("blur", function() {
    $("#id_sc_field_prefijo").trigger("blur");
  });

  $(".sc-ui-autocomp-novedad_nom", elem).on("focus", function() {
   var sId = $(this).attr("id").substr(6);
   scEventControl_data[sId]["autocomp"] = true;
  }).on("blur", function() {
   var sId = $(this).attr("id").substr(6), sRow = "novedad_nom" != sId ? sId.substr(11) : "";
   if ("" == $(this).val()) {
    var hasChanged = "" != $("#id_sc_field_" + sId).val();
    $("#id_sc_field_" + sId).val("");
    if (hasChanged) {
     if ('function' == typeof do_ajax_form_bancos_egreso_mob_event_novedad_nom_onchange) { do_ajax_form_bancos_egreso_mob_event_novedad_nom_onchange(sRow); }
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
     url: "form_bancos_egreso_mob.php",
     dataType: "json",
     data: {
      term: request.term,
      nmgp_opcao: "ajax_autocomp",
      nmgp_parms: "NM_ajax_opcao?#?autocomp_novedad_nom",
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
    var sId = $(this).attr("id").substr(6), sRow = 'novedad_nom' != sId ? sId.substr(11) : '';
    $("#id_sc_field_" + sId).val(ui.item.value);
    $(this).val(ui.item.label);
    event.preventDefault();
   },
   select: function (event, ui) {
    var sId = $(this).attr("id").substr(6), sRow = 'novedad_nom' != sId ? sId.substr(11) : '';
    $("#id_sc_field_" + sId).val(ui.item.value);
    $(this).val(ui.item.label);
    event.preventDefault();
    $("#id_sc_field_" + sId).trigger("focus");
   }
  });
  $("#id_ac_novedad_nom", elem).on("focus", function() {
    $("#id_sc_field_novedad_nom").trigger("focus");
  }).on("blur", function() {
    $("#id_sc_field_novedad_nom").trigger("blur");
  });
}
</script>
</HEAD>
<?php
$str_iframe_body = ('F' == $_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_egreso_mob']['run_iframe'] || 'R' == $_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_egreso_mob']['run_iframe']) ? 'margin: 2px;' : '';
 if (isset($_SESSION['nm_aba_bg_color']))
 {
     $this->Ini->cor_bg_grid = $_SESSION['nm_aba_bg_color'];
     $this->Ini->img_fun_pag = $_SESSION['nm_aba_bg_img'];
 }
if ($GLOBALS["erro_incl"] == 1)
{
    $this->nmgp_opcao = "novo";
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_egreso_mob']['opc_ant'] = "novo";
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_egreso_mob']['recarga'] = "novo";
}
if (empty($_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_egreso_mob']['recarga']))
{
    $opcao_botoes = $this->nmgp_opcao;
}
else
{
    $opcao_botoes = $_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_egreso_mob']['recarga'];
}
    $remove_margin = isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_egreso_mob']['dashboard_info']['remove_margin']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_egreso_mob']['dashboard_info']['remove_margin'] ? 'margin: 0; ' : '';
    $remove_border = '';
    $vertical_center = '';
?>
<body class="scFormPage" style="<?php echo $remove_margin . $str_iframe_body . $vertical_center; ?>">
<?php

if (isset($_SESSION['scriptcase']['form_bancos_egreso']['error_buffer']) && '' != $_SESSION['scriptcase']['form_bancos_egreso']['error_buffer'])
{
    echo $_SESSION['scriptcase']['form_bancos_egreso']['error_buffer'];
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
 include_once("form_bancos_egreso_mob_js0.php");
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
               action="form_bancos_egreso_mob.php" 
               target="_self">
<input type="hidden" name="nmgp_url_saida" value="">
<?php
if ('novo' == $this->nmgp_opcao || 'incluir' == $this->nmgp_opcao)
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_egreso_mob']['insert_validation'] = md5(time() . rand(1, 99999));
?>
<input type="hidden" name="nmgp_ins_valid" value="<?php echo $_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_egreso_mob']['insert_validation']; ?>">
<?php
}
?>
<input type="hidden" name="MAX_FILE_SIZE" value="2M" />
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
<input type="hidden" name="id_banco" value="<?php  echo $this->form_encode_input($this->id_banco) ?>">
<input type="hidden" name="adjunto_salva" value="<?php  echo $this->form_encode_input($this->adjunto) ?>">
<input type="hidden" name="_sc_force_mobile" id="sc-id-mobile-control" value="" />
<?php
$_SESSION['scriptcase']['error_span_title']['form_bancos_egreso_mob'] = $this->Ini->Error_icon_span;
$_SESSION['scriptcase']['error_icon_title']['form_bancos_egreso_mob'] = '' != $this->Ini->Err_ico_title ? $this->Ini->path_icones . '/' . $this->Ini->Err_ico_title : '';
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
<table id="main_table_form"  align="center" cellpadding=0 cellspacing=0  width="100%">
 <tr>
  <td>
  <div class="scFormBorder" style="<?php echo (isset($remove_border) ? $remove_border : ''); ?>">
   <table width='100%' cellspacing=0 cellpadding=0>
<?php
  if (!$this->Embutida_call && (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_egreso_mob']['mostra_cab']) || $_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_egreso_mob']['mostra_cab'] != "N") && (!$_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_egreso_mob']['dashboard_info']['under_dashboard'] || !$_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_egreso_mob']['dashboard_info']['compact_mode'] || $_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_egreso_mob']['dashboard_info']['maximized']))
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
        	<td id="lin1_col1" class="scFormHeaderFont"><span><?php if ($this->nmgp_opcao == "novo") { echo "Nuevo egreso"; } else { echo "Modificar egreso"; } ?></span></td>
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
if (($this->Embutida_form || !$this->Embutida_call || $this->Grid_editavel || $this->Embutida_multi || ($this->Embutida_call && 'on' == $_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_egreso_mob']['embutida_liga_form_btn_nav'])) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_egreso_mob']['run_iframe'] != "F" && $_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_egreso_mob']['run_iframe'] != "R")
{
?>
    <table style="border-collapse: collapse; border-width: 0px; width: 100%"><tr><td class="scFormToolbar" style="padding: 0px; spacing: 0px">
    <table style="border-collapse: collapse; border-width: 0px; width: 100%">
    <tr> 
     <td nowrap align="left" valign="middle" width="33%" class="scFormToolbarPadding"> 
<?php
}
if (($this->Embutida_form || !$this->Embutida_call || $this->Grid_editavel || $this->Embutida_multi || ($this->Embutida_call && 'on' == $_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_egreso_mob']['embutida_liga_form_btn_nav'])) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_egreso_mob']['run_iframe'] != "F" && $_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_egreso_mob']['run_iframe'] != "R")
{
    $NM_btn = false;
    if ($opcao_botoes != "novo") {
        $sCondStyle = ($this->nmgp_botoes['delete'] == "on") ? '' : 'display: none;';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "bexcluir", "scBtnFn_sys_format_exc()", "scBtnFn_sys_format_exc()", "sc_b_del_t", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "__NM_HINT__ (Ctrl + Delete)", "sc-unique-btn-12", "", "");?>
 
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
       <?php echo nmButtonOutput($this->arr_buttons, "bnovo", "scBtnFn_sys_format_inc()", "scBtnFn_sys_format_inc()", "sc_b_new_t", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "__NM_HINT__ (Ctrl + Enter)", "sc-unique-btn-13", "", "");?>
 
<?php
        $NM_btn = true;
    }
    if (($opcao_botoes == "novo") && (!$this->Embutida_call || $this->sc_evento == "novo" || $this->sc_evento == "insert" || $this->sc_evento == "incluir")) {
        $sCondStyle = ($this->nmgp_botoes['insert'] == "on") ? '' : 'display: none;';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "bincluir", "scBtnFn_sys_format_inc()", "scBtnFn_sys_format_inc()", "sc_b_ins_t", "", "Agregar", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "__NM_HINT__ (Ctrl + Enter)", "sc-unique-btn-14", "", "");?>
 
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
        $NM_ult_sep = "NM_sep_5";
        echo "<img id=\"NM_sep_5\" style=\"vertical-align: middle\" src=\"" . $this->Ini->path_botoes . $this->Ini->Img_sep_form . "\" />";
    }
}
?>
 
<?php
    if ($opcao_botoes != "novo") {
        $sCondStyle = ($this->nmgp_botoes['update'] == "on") ? '' : 'display: none;';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "balterar", "scBtnFn_sys_format_alt()", "scBtnFn_sys_format_alt()", "sc_b_upd_t", "", "Guardar cambios", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "__NM_HINT__ (Ctrl + S)", "sc-unique-btn-16", "", "");?>
 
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
        $NM_ult_sep = "NM_sep_6";
        echo "<img id=\"NM_sep_6\" style=\"vertical-align: middle\" src=\"" . $this->Ini->path_botoes . $this->Ini->Img_sep_form . "\" />";
    }
}
?>
 
<?php
    if (($opcao_botoes == "novo") && (!$this->Embutida_call || $this->sc_evento == "novo" || $this->sc_evento == "insert" || $this->sc_evento == "incluir")) {
        $sCondStyle = ($this->nmgp_botoes['insert'] == "on" && $this->nmgp_botoes['cancel'] == "on") && ($this->nm_flag_saida_novo != "S" || $this->nmgp_botoes['exit'] != "on") ? '' : 'display: none;';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "bcancelar", "scBtnFn_sys_format_cnl()", "scBtnFn_sys_format_cnl()", "sc_b_sai_t", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "__NM_HINT__ (Escape)", "sc-unique-btn-18", "", "");?>
 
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
        $NM_ult_sep = "NM_sep_7";
        echo "<img id=\"NM_sep_7\" style=\"vertical-align: middle\" src=\"" . $this->Ini->path_botoes . $this->Ini->Img_sep_form . "\" />";
    }
}
?>
 
<?php
        $sCondStyle = '';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "group_group_1", "scBtnGrpShow('group_1_t')", "scBtnGrpShow('group_1_t')", "sc_btgp_btn_group_1_t", "", "Imprimir", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "Imprimir egreso", "", "", "__sc_grp__");?>
 
<?php
echo nmButtonGroupTableOutput($this->arr_buttons, "group_group_1", 'group_1', 't', 'app', 'ini');
    if (($opcao_botoes != "novo") && ($opcao_botoes != "novo")) {
        $sCondStyle = ($this->nmgp_botoes['btn_imprimir'] == "on") ? '' : 'display: none;';
?>
         <div class="scBtnGrpText scBtnGrpClick"  style="<?php echo $sCondStyle; ?>" id="gbl_sc_btn_imprimir_top">
<?php echo nmButtonOutput($this->arr_buttons, "btn_imprimir", "scBtnFn_btn_imprimir()", "scBtnFn_btn_imprimir()", "sc_btn_imprimir_top", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "", "", "", "group_1");?>
  </div>
 
<?php
        $NM_btn = true;
    }
    if (($opcao_botoes == "novo") && ($opcao_botoes != "novo")) {
        $sCondStyle = ($this->nmgp_botoes['btn_imprimir'] == "on") ? '' : 'display: none;';
?>
         <div class="scBtnGrpText scBtnGrpClick"  style="<?php echo $sCondStyle; ?>" id="gbl_sc_btn_imprimir_top">
<?php echo nmButtonOutput($this->arr_buttons, "btn_imprimir", "scBtnFn_btn_imprimir()", "scBtnFn_btn_imprimir()", "sc_btn_imprimir_top", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "", "", "", "group_1");?>
  </div>
 
<?php
        $NM_btn = true;
    }
    if (($opcao_botoes != "novo") && ($opcao_botoes != "novo")) {
        $sCondStyle = ($this->nmgp_botoes['btn_imprimir_media_carta'] == "on") ? '' : 'display: none;';
?>
         <div class="scBtnGrpText scBtnGrpClick"  style="<?php echo $sCondStyle; ?>" id="gbl_sc_btn_imprimir_media_carta_top">
<?php echo nmButtonOutput($this->arr_buttons, "btn_imprimir_media_carta", "scBtnFn_btn_imprimir_media_carta()", "scBtnFn_btn_imprimir_media_carta()", "sc_btn_imprimir_media_carta_top", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "", "", "", "group_1");?>
  </div>
 
<?php
        $NM_btn = true;
    }
    if (($opcao_botoes == "novo") && ($opcao_botoes != "novo")) {
        $sCondStyle = ($this->nmgp_botoes['btn_imprimir_media_carta'] == "on") ? '' : 'display: none;';
?>
         <div class="scBtnGrpText scBtnGrpClick"  style="<?php echo $sCondStyle; ?>" id="gbl_sc_btn_imprimir_media_carta_top">
<?php echo nmButtonOutput($this->arr_buttons, "btn_imprimir_media_carta", "scBtnFn_btn_imprimir_media_carta()", "scBtnFn_btn_imprimir_media_carta()", "sc_btn_imprimir_media_carta_top", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "", "", "", "group_1");?>
  </div>
 
<?php
        $NM_btn = true;
    }
echo nmButtonGroupTableOutput($this->arr_buttons, "", '', '', '', 'fim');
        $sCondStyle = '';
?>
       <?php
if (is_file($this->Ini->root . $this->Ini->path_img_global . $this->Ini->Img_sep_form))
{
    if ($NM_btn)
    {
        $NM_btn = false;
        $NM_ult_sep = "NM_sep_8";
        echo "<img id=\"NM_sep_8\" style=\"vertical-align: middle\" src=\"" . $this->Ini->path_botoes . $this->Ini->Img_sep_form . "\" />";
    }
}
?>
 
<?php
?> 
     </td> 
     <td nowrap align="right" valign="middle" width="33%" class="scFormToolbarPadding"> 
<?php 
    if (($opcao_botoes != "novo") && ($opcao_botoes != "novo")) {
        $sCondStyle = ($this->nmgp_botoes['btn_terminar'] == "on") ? '' : 'display: none;';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "btn_terminar", "scBtnFn_btn_terminar()", "scBtnFn_btn_terminar()", "sc_btn_terminar_top", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "", "", "", "");?>
 
<?php
        $NM_btn = true;
    }
    if (($opcao_botoes == "novo") && ($opcao_botoes != "novo")) {
        $sCondStyle = ($this->nmgp_botoes['btn_terminar'] == "on") ? '' : 'display: none;';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "btn_terminar", "scBtnFn_btn_terminar()", "scBtnFn_btn_terminar()", "sc_btn_terminar_top", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "", "", "", "");?>
 
<?php
        $NM_btn = true;
    }
    if (($opcao_botoes != "novo") && ($opcao_botoes != "novo")) {
        $sCondStyle = ($this->nmgp_botoes['btn_volver'] == "on") ? '' : 'display: none;';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "btn_volver", "scBtnFn_btn_volver()", "scBtnFn_btn_volver()", "sc_btn_volver_top", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "", "", "", "");?>
 
<?php
        $NM_btn = true;
    }
    if (($opcao_botoes == "novo") && ($opcao_botoes != "novo")) {
        $sCondStyle = ($this->nmgp_botoes['btn_volver'] == "on") ? '' : 'display: none;';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "btn_volver", "scBtnFn_btn_volver()", "scBtnFn_btn_volver()", "sc_btn_volver_top", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "", "", "", "");?>
 
<?php
        $NM_btn = true;
    }
}
if (($this->Embutida_form || !$this->Embutida_call || $this->Grid_editavel || $this->Embutida_multi || ($this->Embutida_call && 'on' == $_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_egreso_mob']['embutida_liga_form_btn_nav'])) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_egreso_mob']['run_iframe'] != "F" && $_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_egreso_mob']['run_iframe'] != "R")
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
       if (!empty($_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_egreso_mob']['where_filter']))
       {
           $_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_egreso_mob']['empty_filter'] = true;
       }
  }
?>
<?php $sc_hidden_no = 1; $sc_hidden_yes = 0; ?>
   <a name="bloco_0"></a>
   <table width="100%" height="100%" cellpadding="0" cellspacing=0><tr valign="top"><td width="100%" height="">
<div id="div_hidden_bloco_0"><!-- bloco_c -->
<?php
   if (!isset($this->nmgp_cmp_hidden['centro_costo']))
   {
       $this->nmgp_cmp_hidden['centro_costo'] = 'off';
   }
   if (!isset($this->nmgp_cmp_hidden['num_cheque']))
   {
       $this->nmgp_cmp_hidden['num_cheque'] = 'off';
   }
   if (!isset($this->nmgp_cmp_hidden['prefijo']))
   {
       $this->nmgp_cmp_hidden['prefijo'] = 'off';
   }
   if (!isset($this->nmgp_cmp_hidden['movimiento']))
   {
       $this->nmgp_cmp_hidden['movimiento'] = 'off';
   }
   if (!isset($this->nmgp_cmp_hidden['usuario']))
   {
       $this->nmgp_cmp_hidden['usuario'] = 'off';
   }
   if (!isset($this->nmgp_cmp_hidden['tot_saldo']))
   {
       $this->nmgp_cmp_hidden['tot_saldo'] = 'off';
   }
   if (!isset($this->nmgp_cmp_hidden['notificacion']))
   {
       $this->nmgp_cmp_hidden['notificacion'] = 'off';
   }
?>
<TABLE align="center" id="hidden_bloco_0" class="scFormTable<?php echo $this->classes_100perc_fields['table'] ?>" width="100%" style="height: 100%; border-width: 3px; border-style: inset; border-collapse: inherit;"><input type="hidden" name="adjunto_ul_name" id="id_sc_field_adjunto_ul_name" value="<?php echo $this->form_encode_input($this->adjunto_ul_name);?>">
<input type="hidden" name="adjunto_ul_type" id="id_sc_field_adjunto_ul_type" value="<?php echo $this->form_encode_input($this->adjunto_ul_type);?>">
   <tr>


    <TD colspan="1" height="20" class="scFormBlock">
     <TABLE style="padding: 0px; spacing: 0px; border-width: 0px;" width="100%" height="100%">
      <TR>
       <TD align="" valign="" class="scFormBlockFont">Información general</TD>
       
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

    <TD class="scFormDataOdd css_serial_line" id="hidden_field_data_serial" style="<?php echo $sStyleHidden_serial; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_serial_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_serial_label" style=""><span id="id_label_serial"><?php echo $this->nm_new_label['serial']; ?></span></span><br><input type="hidden" name="serial" value="<?php echo $this->form_encode_input($serial); ?>"><span id="id_ajax_label_serial"><?php echo nl2br($serial); ?></span>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_serial_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_serial_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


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
   $fecha_hora = $this->fecha_hora;
   $guarda_datahora = $this->field_config['fecha']['date_format'];
   $this->field_config['fecha']['date_format'] = substr($guarda_datahora, 0, strpos($guarda_datahora, ';'));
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

    <TD class="scFormDataOdd css_fecha_hora_line" id="hidden_field_data_fecha" style="<?php echo $sStyleHidden_fecha; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_fecha_hora_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_fecha_label" style=""><span id="id_label_fecha"><?php echo $this->nm_new_label['fecha']; ?></span></span><br><input type="hidden" name="fecha" value="<?php echo $this->form_encode_input($fecha); ?>"><span id="id_ajax_label_fecha"><?php echo nl2br($fecha); ?></span>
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

<input type="hidden" name="fecha_hora" value="<?php echo $this->form_encode_input($fecha_hora); ?>"><span id="id_ajax_label_fecha_hora"><?php echo nl2br($fecha_hora); ?></span>
<?php
$tmp_form_data = $this->field_config['fecha_hora']['date_format'];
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





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
   if (!isset($this->nm_new_label['subcentro']))
   {
       $this->nm_new_label['subcentro'] = "Subcentro de costos";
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

    <TD class="scFormDataOdd css_subcentro_line" id="hidden_field_data_subcentro" style="<?php echo $sStyleHidden_subcentro; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_subcentro_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_subcentro_label" style=""><span id="id_label_subcentro"><?php echo $this->nm_new_label['subcentro']; ?></span><?php if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_egreso_mob']['php_cmp_required']['subcentro']) || $_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_egreso_mob']['php_cmp_required']['subcentro'] == "on") { ?> <span class="scFormRequiredOdd">*</span> <?php }?></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["subcentro"]) &&  $this->nmgp_cmp_readonly["subcentro"] == "on") { 
 
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_egreso_mob']['Lookup_subcentro']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_egreso_mob']['Lookup_subcentro'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_egreso_mob']['Lookup_subcentro']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_egreso_mob']['Lookup_subcentro'] = array(); 
}
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_egreso_mob']['Lookup_subcentro']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_egreso_mob']['Lookup_subcentro'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_egreso_mob']['Lookup_subcentro']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_egreso_mob']['Lookup_subcentro'] = array(); 
    }

   $old_value_fecha = $this->fecha;
   $old_value_fecha_hora = $this->fecha_hora;
   $old_value_num_cheque = $this->num_cheque;
   $old_value_novedad_nom = $this->novedad_nom;
   $old_value_tercero = $this->tercero;
   $old_value_num_cuenta = $this->num_cuenta;
   $old_value_movimiento = $this->movimiento;
   $old_value_fecha_cheque = $this->fecha_cheque;
   $old_value_valor = $this->valor;
   $old_value_anticipo_pend = $this->anticipo_pend;
   $old_value_anticipo_auto = $this->anticipo_auto;
   $old_value_nota_pen = $this->nota_pen;
   $old_value_nota_auto = $this->nota_auto;
   $old_value_ajuste_neg = $this->ajuste_neg;
   $old_value_ajuste_pos = $this->ajuste_pos;
   $old_value_total_debito = $this->total_debito;
   $old_value_total_credito = $this->total_credito;
   $old_value_tot_retefuente = $this->tot_retefuente;
   $old_value_tot_reteiva = $this->tot_reteiva;
   $old_value_tot_reteica = $this->tot_reteica;
   $old_value_tot_desc = $this->tot_desc;
   $old_value_tot_abono = $this->tot_abono;
   $old_value_tot_gmf = $this->tot_gmf;
   $old_value_dife = $this->dife;
   $old_value_total = $this->total;
   $old_value_tot_saldo = $this->tot_saldo;
   $this->nm_tira_formatacao();
   $this->nm_converte_datas(false);


   $unformatted_value_fecha = $this->fecha;
   $unformatted_value_fecha_hora = $this->fecha_hora;
   $unformatted_value_num_cheque = $this->num_cheque;
   $unformatted_value_novedad_nom = $this->novedad_nom;
   $unformatted_value_tercero = $this->tercero;
   $unformatted_value_num_cuenta = $this->num_cuenta;
   $unformatted_value_movimiento = $this->movimiento;
   $unformatted_value_fecha_cheque = $this->fecha_cheque;
   $unformatted_value_valor = $this->valor;
   $unformatted_value_anticipo_pend = $this->anticipo_pend;
   $unformatted_value_anticipo_auto = $this->anticipo_auto;
   $unformatted_value_nota_pen = $this->nota_pen;
   $unformatted_value_nota_auto = $this->nota_auto;
   $unformatted_value_ajuste_neg = $this->ajuste_neg;
   $unformatted_value_ajuste_pos = $this->ajuste_pos;
   $unformatted_value_total_debito = $this->total_debito;
   $unformatted_value_total_credito = $this->total_credito;
   $unformatted_value_tot_retefuente = $this->tot_retefuente;
   $unformatted_value_tot_reteiva = $this->tot_reteiva;
   $unformatted_value_tot_reteica = $this->tot_reteica;
   $unformatted_value_tot_desc = $this->tot_desc;
   $unformatted_value_tot_abono = $this->tot_abono;
   $unformatted_value_tot_gmf = $this->tot_gmf;
   $unformatted_value_dife = $this->dife;
   $unformatted_value_total = $this->total;
   $unformatted_value_tot_saldo = $this->tot_saldo;

   $nm_comando = "select SC.id, concat(SC.codigo,'   ', SC.nombre)  FROM empresa_subcentrocosto as SC  WHERE SC.estado=0  order by SC.nombre";

   $this->fecha = $old_value_fecha;
   $this->fecha_hora = $old_value_fecha_hora;
   $this->num_cheque = $old_value_num_cheque;
   $this->novedad_nom = $old_value_novedad_nom;
   $this->tercero = $old_value_tercero;
   $this->num_cuenta = $old_value_num_cuenta;
   $this->movimiento = $old_value_movimiento;
   $this->fecha_cheque = $old_value_fecha_cheque;
   $this->valor = $old_value_valor;
   $this->anticipo_pend = $old_value_anticipo_pend;
   $this->anticipo_auto = $old_value_anticipo_auto;
   $this->nota_pen = $old_value_nota_pen;
   $this->nota_auto = $old_value_nota_auto;
   $this->ajuste_neg = $old_value_ajuste_neg;
   $this->ajuste_pos = $old_value_ajuste_pos;
   $this->total_debito = $old_value_total_debito;
   $this->total_credito = $old_value_total_credito;
   $this->tot_retefuente = $old_value_tot_retefuente;
   $this->tot_reteiva = $old_value_tot_reteiva;
   $this->tot_reteica = $old_value_tot_reteica;
   $this->tot_desc = $old_value_tot_desc;
   $this->tot_abono = $old_value_tot_abono;
   $this->tot_gmf = $old_value_tot_gmf;
   $this->dife = $old_value_dife;
   $this->total = $old_value_total;
   $this->tot_saldo = $old_value_tot_saldo;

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
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_egreso_mob']['Lookup_subcentro'][] = $rs->fields[0];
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
   $_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_egreso_mob']['Lookup_subcentro'][] = ''; 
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





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
   if (!isset($this->nm_new_label['mov_dinamico']))
   {
       $this->nm_new_label['mov_dinamico'] = "Tipo de movimiento";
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

    <TD class="scFormDataOdd css_mov_dinamico_line" id="hidden_field_data_mov_dinamico" style="<?php echo $sStyleHidden_mov_dinamico; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_mov_dinamico_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_mov_dinamico_label" style=""><span id="id_label_mov_dinamico"><?php echo $this->nm_new_label['mov_dinamico']; ?></span><?php if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_egreso_mob']['php_cmp_required']['mov_dinamico']) || $_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_egreso_mob']['php_cmp_required']['mov_dinamico'] == "on") { ?> <span class="scFormRequiredOdd">*</span> <?php }?></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["mov_dinamico"]) &&  $this->nmgp_cmp_readonly["mov_dinamico"] == "on") { 
 
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_egreso_mob']['Lookup_mov_dinamico']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_egreso_mob']['Lookup_mov_dinamico'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_egreso_mob']['Lookup_mov_dinamico']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_egreso_mob']['Lookup_mov_dinamico'] = array(); 
}
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_egreso_mob']['Lookup_mov_dinamico']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_egreso_mob']['Lookup_mov_dinamico'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_egreso_mob']['Lookup_mov_dinamico']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_egreso_mob']['Lookup_mov_dinamico'] = array(); 
    }

   $old_value_fecha = $this->fecha;
   $old_value_fecha_hora = $this->fecha_hora;
   $old_value_num_cheque = $this->num_cheque;
   $old_value_novedad_nom = $this->novedad_nom;
   $old_value_tercero = $this->tercero;
   $old_value_num_cuenta = $this->num_cuenta;
   $old_value_movimiento = $this->movimiento;
   $old_value_fecha_cheque = $this->fecha_cheque;
   $old_value_valor = $this->valor;
   $old_value_anticipo_pend = $this->anticipo_pend;
   $old_value_anticipo_auto = $this->anticipo_auto;
   $old_value_nota_pen = $this->nota_pen;
   $old_value_nota_auto = $this->nota_auto;
   $old_value_ajuste_neg = $this->ajuste_neg;
   $old_value_ajuste_pos = $this->ajuste_pos;
   $old_value_total_debito = $this->total_debito;
   $old_value_total_credito = $this->total_credito;
   $old_value_tot_retefuente = $this->tot_retefuente;
   $old_value_tot_reteiva = $this->tot_reteiva;
   $old_value_tot_reteica = $this->tot_reteica;
   $old_value_tot_desc = $this->tot_desc;
   $old_value_tot_abono = $this->tot_abono;
   $old_value_tot_gmf = $this->tot_gmf;
   $old_value_dife = $this->dife;
   $old_value_total = $this->total;
   $old_value_tot_saldo = $this->tot_saldo;
   $this->nm_tira_formatacao();
   $this->nm_converte_datas(false);


   $unformatted_value_fecha = $this->fecha;
   $unformatted_value_fecha_hora = $this->fecha_hora;
   $unformatted_value_num_cheque = $this->num_cheque;
   $unformatted_value_novedad_nom = $this->novedad_nom;
   $unformatted_value_tercero = $this->tercero;
   $unformatted_value_num_cuenta = $this->num_cuenta;
   $unformatted_value_movimiento = $this->movimiento;
   $unformatted_value_fecha_cheque = $this->fecha_cheque;
   $unformatted_value_valor = $this->valor;
   $unformatted_value_anticipo_pend = $this->anticipo_pend;
   $unformatted_value_anticipo_auto = $this->anticipo_auto;
   $unformatted_value_nota_pen = $this->nota_pen;
   $unformatted_value_nota_auto = $this->nota_auto;
   $unformatted_value_ajuste_neg = $this->ajuste_neg;
   $unformatted_value_ajuste_pos = $this->ajuste_pos;
   $unformatted_value_total_debito = $this->total_debito;
   $unformatted_value_total_credito = $this->total_credito;
   $unformatted_value_tot_retefuente = $this->tot_retefuente;
   $unformatted_value_tot_reteiva = $this->tot_reteiva;
   $unformatted_value_tot_reteica = $this->tot_reteica;
   $unformatted_value_tot_desc = $this->tot_desc;
   $unformatted_value_tot_abono = $this->tot_abono;
   $unformatted_value_tot_gmf = $this->tot_gmf;
   $unformatted_value_dife = $this->dife;
   $unformatted_value_total = $this->total;
   $unformatted_value_tot_saldo = $this->tot_saldo;

   $nm_comando = "SELECT id, CONCAT(IF(pref <> '',CONCAT(pref,' - '),''),'',descripcion) FROM movimientos_form  where formulario=7 and id != 77 and id != 327 ORDER BY descripcion";

   $this->fecha = $old_value_fecha;
   $this->fecha_hora = $old_value_fecha_hora;
   $this->num_cheque = $old_value_num_cheque;
   $this->novedad_nom = $old_value_novedad_nom;
   $this->tercero = $old_value_tercero;
   $this->num_cuenta = $old_value_num_cuenta;
   $this->movimiento = $old_value_movimiento;
   $this->fecha_cheque = $old_value_fecha_cheque;
   $this->valor = $old_value_valor;
   $this->anticipo_pend = $old_value_anticipo_pend;
   $this->anticipo_auto = $old_value_anticipo_auto;
   $this->nota_pen = $old_value_nota_pen;
   $this->nota_auto = $old_value_nota_auto;
   $this->ajuste_neg = $old_value_ajuste_neg;
   $this->ajuste_pos = $old_value_ajuste_pos;
   $this->total_debito = $old_value_total_debito;
   $this->total_credito = $old_value_total_credito;
   $this->tot_retefuente = $old_value_tot_retefuente;
   $this->tot_reteiva = $old_value_tot_reteiva;
   $this->tot_reteica = $old_value_tot_reteica;
   $this->tot_desc = $old_value_tot_desc;
   $this->tot_abono = $old_value_tot_abono;
   $this->tot_gmf = $old_value_tot_gmf;
   $this->dife = $old_value_dife;
   $this->total = $old_value_total;
   $this->tot_saldo = $old_value_tot_saldo;

   $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_comando;
   $_SESSION['scriptcase']['sc_sql_ult_conexao'] = '';
   if ($nm_comando != "" && $rs = $this->Db->Execute($nm_comando))
   {
       while (!$rs->EOF) 
       { 
              $nmgp_def_dados .= $rs->fields[1] . "?#?" ; 
              $nmgp_def_dados .= $rs->fields[0] . "?#?N?@?" ; 
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_egreso_mob']['Lookup_mov_dinamico'][] = $rs->fields[0];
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
   $_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_egreso_mob']['Lookup_mov_dinamico'][] = ''; 
   echo "  <option value=\"\">" . str_replace("<", "&lt;"," ") . "</option>" ; 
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
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['descripcion']))
    {
        $this->nm_new_label['descripcion'] = "Tipo de movimiento";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $descripcion = $this->descripcion;
   $sStyleHidden_descripcion = '';
   if (isset($this->nmgp_cmp_hidden['descripcion']) && $this->nmgp_cmp_hidden['descripcion'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['descripcion']);
       $sStyleHidden_descripcion = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_descripcion = 'display: none;';
   $sStyleReadInp_descripcion = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['descripcion']) && $this->nmgp_cmp_readonly['descripcion'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['descripcion']);
       $sStyleReadLab_descripcion = '';
       $sStyleReadInp_descripcion = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['descripcion']) && $this->nmgp_cmp_hidden['descripcion'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="descripcion" value="<?php echo $this->form_encode_input($descripcion) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_descripcion_line" id="hidden_field_data_descripcion" style="<?php echo $sStyleHidden_descripcion; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_descripcion_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_descripcion_label" style=""><span id="id_label_descripcion"><?php echo $this->nm_new_label['descripcion']; ?></span></span><br><input type="hidden" name="descripcion" value="<?php echo $this->form_encode_input($descripcion); ?>"><span id="id_ajax_label_descripcion"><?php echo nl2br($descripcion); ?></span>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_descripcion_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_descripcion_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
   if (!isset($this->nm_new_label['prefijo_man']))
   {
       $this->nm_new_label['prefijo_man'] = "Prefijo Man";
   }
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $prefijo_man = $this->prefijo_man;
   $sStyleHidden_prefijo_man = '';
   if (isset($this->nmgp_cmp_hidden['prefijo_man']) && $this->nmgp_cmp_hidden['prefijo_man'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['prefijo_man']);
       $sStyleHidden_prefijo_man = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_prefijo_man = 'display: none;';
   $sStyleReadInp_prefijo_man = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['prefijo_man']) && $this->nmgp_cmp_readonly['prefijo_man'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['prefijo_man']);
       $sStyleReadLab_prefijo_man = '';
       $sStyleReadInp_prefijo_man = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['prefijo_man']) && $this->nmgp_cmp_hidden['prefijo_man'] == 'off') { $sc_hidden_yes++; ?>
<input type=hidden name="prefijo_man" value="<?php echo $this->form_encode_input($this->prefijo_man) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_prefijo_man_line" id="hidden_field_data_prefijo_man" style="<?php echo $sStyleHidden_prefijo_man; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_prefijo_man_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_prefijo_man_label" style=""><span id="id_label_prefijo_man"><?php echo $this->nm_new_label['prefijo_man']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["prefijo_man"]) &&  $this->nmgp_cmp_readonly["prefijo_man"] == "on") { 
 
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_egreso_mob']['Lookup_prefijo_man']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_egreso_mob']['Lookup_prefijo_man'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_egreso_mob']['Lookup_prefijo_man']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_egreso_mob']['Lookup_prefijo_man'] = array(); 
}
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_egreso_mob']['Lookup_prefijo_man']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_egreso_mob']['Lookup_prefijo_man'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_egreso_mob']['Lookup_prefijo_man']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_egreso_mob']['Lookup_prefijo_man'] = array(); 
    }

   $old_value_fecha = $this->fecha;
   $old_value_fecha_hora = $this->fecha_hora;
   $old_value_num_cheque = $this->num_cheque;
   $old_value_novedad_nom = $this->novedad_nom;
   $old_value_tercero = $this->tercero;
   $old_value_num_cuenta = $this->num_cuenta;
   $old_value_movimiento = $this->movimiento;
   $old_value_fecha_cheque = $this->fecha_cheque;
   $old_value_valor = $this->valor;
   $old_value_anticipo_pend = $this->anticipo_pend;
   $old_value_anticipo_auto = $this->anticipo_auto;
   $old_value_nota_pen = $this->nota_pen;
   $old_value_nota_auto = $this->nota_auto;
   $old_value_ajuste_neg = $this->ajuste_neg;
   $old_value_ajuste_pos = $this->ajuste_pos;
   $old_value_total_debito = $this->total_debito;
   $old_value_total_credito = $this->total_credito;
   $old_value_tot_retefuente = $this->tot_retefuente;
   $old_value_tot_reteiva = $this->tot_reteiva;
   $old_value_tot_reteica = $this->tot_reteica;
   $old_value_tot_desc = $this->tot_desc;
   $old_value_tot_abono = $this->tot_abono;
   $old_value_tot_gmf = $this->tot_gmf;
   $old_value_dife = $this->dife;
   $old_value_total = $this->total;
   $old_value_tot_saldo = $this->tot_saldo;
   $this->nm_tira_formatacao();
   $this->nm_converte_datas(false);


   $unformatted_value_fecha = $this->fecha;
   $unformatted_value_fecha_hora = $this->fecha_hora;
   $unformatted_value_num_cheque = $this->num_cheque;
   $unformatted_value_novedad_nom = $this->novedad_nom;
   $unformatted_value_tercero = $this->tercero;
   $unformatted_value_num_cuenta = $this->num_cuenta;
   $unformatted_value_movimiento = $this->movimiento;
   $unformatted_value_fecha_cheque = $this->fecha_cheque;
   $unformatted_value_valor = $this->valor;
   $unformatted_value_anticipo_pend = $this->anticipo_pend;
   $unformatted_value_anticipo_auto = $this->anticipo_auto;
   $unformatted_value_nota_pen = $this->nota_pen;
   $unformatted_value_nota_auto = $this->nota_auto;
   $unformatted_value_ajuste_neg = $this->ajuste_neg;
   $unformatted_value_ajuste_pos = $this->ajuste_pos;
   $unformatted_value_total_debito = $this->total_debito;
   $unformatted_value_total_credito = $this->total_credito;
   $unformatted_value_tot_retefuente = $this->tot_retefuente;
   $unformatted_value_tot_reteiva = $this->tot_reteiva;
   $unformatted_value_tot_reteica = $this->tot_reteica;
   $unformatted_value_tot_desc = $this->tot_desc;
   $unformatted_value_tot_abono = $this->tot_abono;
   $unformatted_value_tot_gmf = $this->tot_gmf;
   $unformatted_value_dife = $this->dife;
   $unformatted_value_total = $this->total;
   $unformatted_value_tot_saldo = $this->tot_saldo;

   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_sybase))
   {
       $nm_comando = "SELECT id_pref,prefijo + '  ' + descripcion  FROM tipo_formulario_prefijo  where id_formulario=  7 ORDER BY prefijo";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mysql))
   {
       $nm_comando = "SELECT id_pref,concat(prefijo, '  ', descripcion)  FROM tipo_formulario_prefijo  where id_formulario=  7 ORDER BY prefijo";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))
   {
       $nm_comando = "SELECT id_pref,prefijo&'  '&descripcion  FROM tipo_formulario_prefijo  where id_formulario=  7 ORDER BY prefijo";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_postgres))
   {
       $nm_comando = "SELECT id_pref,prefijo||'  '||descripcion  FROM tipo_formulario_prefijo  where id_formulario=  7 ORDER BY prefijo";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
   {
       $nm_comando = "SELECT id_pref,prefijo + '  ' + descripcion  FROM tipo_formulario_prefijo  where id_formulario=  7 ORDER BY prefijo";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_db2))
   {
       $nm_comando = "SELECT id_pref,prefijo||'  '||descripcion  FROM tipo_formulario_prefijo  where id_formulario=  7 ORDER BY prefijo";
   }
   else
   {
       $nm_comando = "SELECT id_pref,prefijo||'  '||descripcion  FROM tipo_formulario_prefijo  where id_formulario=  7 ORDER BY prefijo";
   }

   $this->fecha = $old_value_fecha;
   $this->fecha_hora = $old_value_fecha_hora;
   $this->num_cheque = $old_value_num_cheque;
   $this->novedad_nom = $old_value_novedad_nom;
   $this->tercero = $old_value_tercero;
   $this->num_cuenta = $old_value_num_cuenta;
   $this->movimiento = $old_value_movimiento;
   $this->fecha_cheque = $old_value_fecha_cheque;
   $this->valor = $old_value_valor;
   $this->anticipo_pend = $old_value_anticipo_pend;
   $this->anticipo_auto = $old_value_anticipo_auto;
   $this->nota_pen = $old_value_nota_pen;
   $this->nota_auto = $old_value_nota_auto;
   $this->ajuste_neg = $old_value_ajuste_neg;
   $this->ajuste_pos = $old_value_ajuste_pos;
   $this->total_debito = $old_value_total_debito;
   $this->total_credito = $old_value_total_credito;
   $this->tot_retefuente = $old_value_tot_retefuente;
   $this->tot_reteiva = $old_value_tot_reteiva;
   $this->tot_reteica = $old_value_tot_reteica;
   $this->tot_desc = $old_value_tot_desc;
   $this->tot_abono = $old_value_tot_abono;
   $this->tot_gmf = $old_value_tot_gmf;
   $this->dife = $old_value_dife;
   $this->total = $old_value_total;
   $this->tot_saldo = $old_value_tot_saldo;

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
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_egreso_mob']['Lookup_prefijo_man'][] = $rs->fields[0];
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
   $prefijo_man_look = ""; 
   $todox = str_replace("?#?@?#?", "?#?@ ?#?", trim($nmgp_def_dados)) ; 
   $todo  = explode("?@?", $todox) ; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->prefijo_man_1))
          {
              foreach ($this->prefijo_man_1 as $tmp_prefijo_man)
              {
                  if (trim($tmp_prefijo_man) === trim($cadaselect[1])) { $prefijo_man_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->prefijo_man) === trim($cadaselect[1])) { $prefijo_man_look .= $cadaselect[0]; } 
          $x++; 
   }

?>
<input type="hidden" name="prefijo_man" value="<?php echo $this->form_encode_input($prefijo_man) . "\">" . $prefijo_man_look . ""; ?>
<?php } else { ?>
<?php
   $todo = $this->Form_lookup_prefijo_man();
   $x = 0 ; 
   $prefijo_man_look = ""; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->prefijo_man_1))
          {
              foreach ($this->prefijo_man_1 as $tmp_prefijo_man)
              {
                  if (trim($tmp_prefijo_man) === trim($cadaselect[1])) { $prefijo_man_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->prefijo_man) === trim($cadaselect[1])) { $prefijo_man_look .= $cadaselect[0]; } 
          $x++; 
   }
          if (empty($prefijo_man_look))
          {
              $prefijo_man_look = $this->prefijo_man;
          }
   $x = 0; 
   echo "<span id=\"id_read_on_prefijo_man\" class=\"css_prefijo_man_line\" style=\"" .  $sStyleReadLab_prefijo_man . "\">" . $this->form_format_readonly("prefijo_man", $this->form_encode_input($prefijo_man_look)) . "</span><span id=\"id_read_off_prefijo_man\" class=\"css_read_off_prefijo_man" . $this->classes_100perc_fields['span_input'] . "\" style=\"white-space: nowrap; " . $sStyleReadInp_prefijo_man . "\">";
   echo " <span id=\"idAjaxSelect_prefijo_man\" class=\"" . $this->classes_100perc_fields['span_select'] . "\"><select class=\"sc-js-input scFormObjectOdd css_prefijo_man_obj" . $this->classes_100perc_fields['input'] . "\" style=\"\" id=\"id_sc_field_prefijo_man\" name=\"prefijo_man\" size=\"1\" alt=\"{type: 'select', enterTab: false}\">" ; 
   echo "\r" ; 
   $_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_egreso_mob']['Lookup_prefijo_man'][] = ''; 
   echo "  <option value=\"\">" . str_replace("<", "&lt;"," ") . "</option>" ; 
   while (!empty($todo[$x]) && !$nm_nao_carga) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          echo "  <option value=\"$cadaselect[1]\"" ; 
          if (trim($this->prefijo_man) === trim($cadaselect[1])) 
          {
              echo " selected" ; 
          }
          if (strtoupper($cadaselect[2]) == "S") 
          {
              if (empty($this->prefijo_man)) 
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
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_prefijo_man_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_prefijo_man_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['num_cheque']))
    {
        $this->nm_new_label['num_cheque'] = "Tipo de movimiento";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $num_cheque = $this->num_cheque;
   if (!isset($this->nmgp_cmp_hidden['num_cheque']))
   {
       $this->nmgp_cmp_hidden['num_cheque'] = 'off';
   }
   $sStyleHidden_num_cheque = '';
   if (isset($this->nmgp_cmp_hidden['num_cheque']) && $this->nmgp_cmp_hidden['num_cheque'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['num_cheque']);
       $sStyleHidden_num_cheque = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_num_cheque = 'display: none;';
   $sStyleReadInp_num_cheque = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['num_cheque']) && $this->nmgp_cmp_readonly['num_cheque'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['num_cheque']);
       $sStyleReadLab_num_cheque = '';
       $sStyleReadInp_num_cheque = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['num_cheque']) && $this->nmgp_cmp_hidden['num_cheque'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="num_cheque" value="<?php echo $this->form_encode_input($num_cheque) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_num_cheque_line" id="hidden_field_data_num_cheque" style="<?php echo $sStyleHidden_num_cheque; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_num_cheque_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_num_cheque_label" style=""><span id="id_label_num_cheque"><?php echo $this->nm_new_label['num_cheque']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["num_cheque"]) &&  $this->nmgp_cmp_readonly["num_cheque"] == "on") { 

 ?>
<input type="hidden" name="num_cheque" value="<?php echo $this->form_encode_input($num_cheque) . "\">" . $num_cheque . ""; ?>
<?php } else { ?>
<span id="id_read_on_num_cheque" class="sc-ui-readonly-num_cheque css_num_cheque_line" style="<?php echo $sStyleReadLab_num_cheque; ?>"><?php echo $this->form_format_readonly("num_cheque", $this->form_encode_input($this->num_cheque)); ?></span><span id="id_read_off_num_cheque" class="css_read_off_num_cheque<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_num_cheque; ?>">
 <input class="sc-js-input scFormObjectOdd css_num_cheque_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_num_cheque" type=text name="num_cheque" value="<?php echo $this->form_encode_input($num_cheque) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=20"; } ?> alt="{datatype: 'integer', maxLength: 100, thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['num_cheque']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['num_cheque']['symbol_fmt']; ?>, allowNegative: false, onlyNegative: false, negativePos: <?php echo (4 == $this->field_config['num_cheque']['format_neg'] ? "'suffix'" : "'prefix'") ?>, alignment: 'left', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_num_cheque_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_num_cheque_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['prefijo']))
    {
        $this->nm_new_label['prefijo'] = "Tipo de movimiento";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $prefijo = $this->prefijo;
   if (!isset($this->nmgp_cmp_hidden['prefijo']))
   {
       $this->nmgp_cmp_hidden['prefijo'] = 'off';
   }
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

    <TD class="scFormDataOdd css_prefijo_line" id="hidden_field_data_prefijo" style="<?php echo $sStyleHidden_prefijo; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_prefijo_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_prefijo_label" style=""><span id="id_label_prefijo"><?php echo $this->nm_new_label['prefijo']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["prefijo"]) &&  $this->nmgp_cmp_readonly["prefijo"] == "on") { 

 ?>
<input type="hidden" name="prefijo" value="<?php echo $this->form_encode_input($prefijo) . "\">" . $prefijo . ""; ?>
<?php } else { ?>

<?php
$aRecData['prefijo'] = $this->prefijo;
$aLookup = array();
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_egreso_mob']['Lookup_prefijo']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_egreso_mob']['Lookup_prefijo'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_egreso_mob']['Lookup_prefijo']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_egreso_mob']['Lookup_prefijo'] = array(); 
    }

   $old_value_fecha = $this->fecha;
   $old_value_fecha_hora = $this->fecha_hora;
   $old_value_num_cheque = $this->num_cheque;
   $old_value_novedad_nom = $this->novedad_nom;
   $old_value_tercero = $this->tercero;
   $old_value_num_cuenta = $this->num_cuenta;
   $old_value_movimiento = $this->movimiento;
   $old_value_fecha_cheque = $this->fecha_cheque;
   $old_value_valor = $this->valor;
   $old_value_anticipo_pend = $this->anticipo_pend;
   $old_value_anticipo_auto = $this->anticipo_auto;
   $old_value_nota_pen = $this->nota_pen;
   $old_value_nota_auto = $this->nota_auto;
   $old_value_ajuste_neg = $this->ajuste_neg;
   $old_value_ajuste_pos = $this->ajuste_pos;
   $old_value_total_debito = $this->total_debito;
   $old_value_total_credito = $this->total_credito;
   $old_value_tot_retefuente = $this->tot_retefuente;
   $old_value_tot_reteiva = $this->tot_reteiva;
   $old_value_tot_reteica = $this->tot_reteica;
   $old_value_tot_desc = $this->tot_desc;
   $old_value_tot_abono = $this->tot_abono;
   $old_value_tot_gmf = $this->tot_gmf;
   $old_value_dife = $this->dife;
   $old_value_total = $this->total;
   $old_value_tot_saldo = $this->tot_saldo;
   $this->nm_tira_formatacao();
   $this->nm_converte_datas(false);


   $unformatted_value_fecha = $this->fecha;
   $unformatted_value_fecha_hora = $this->fecha_hora;
   $unformatted_value_num_cheque = $this->num_cheque;
   $unformatted_value_novedad_nom = $this->novedad_nom;
   $unformatted_value_tercero = $this->tercero;
   $unformatted_value_num_cuenta = $this->num_cuenta;
   $unformatted_value_movimiento = $this->movimiento;
   $unformatted_value_fecha_cheque = $this->fecha_cheque;
   $unformatted_value_valor = $this->valor;
   $unformatted_value_anticipo_pend = $this->anticipo_pend;
   $unformatted_value_anticipo_auto = $this->anticipo_auto;
   $unformatted_value_nota_pen = $this->nota_pen;
   $unformatted_value_nota_auto = $this->nota_auto;
   $unformatted_value_ajuste_neg = $this->ajuste_neg;
   $unformatted_value_ajuste_pos = $this->ajuste_pos;
   $unformatted_value_total_debito = $this->total_debito;
   $unformatted_value_total_credito = $this->total_credito;
   $unformatted_value_tot_retefuente = $this->tot_retefuente;
   $unformatted_value_tot_reteiva = $this->tot_reteiva;
   $unformatted_value_tot_reteica = $this->tot_reteica;
   $unformatted_value_tot_desc = $this->tot_desc;
   $unformatted_value_tot_abono = $this->tot_abono;
   $unformatted_value_tot_gmf = $this->tot_gmf;
   $unformatted_value_dife = $this->dife;
   $unformatted_value_total = $this->total;
   $unformatted_value_tot_saldo = $this->tot_saldo;

   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_sybase))
   {
       $nm_comando = "SELECT prefijo, prefijo + ' - ' + descripcion FROM tipo_formulario_prefijo WHERE (id_formulario=7) AND prefijo = '" . substr($this->Db->qstr($this->prefijo), 1, -1) . "' ORDER BY prefijo, descripcion";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mysql))
   {
       $nm_comando = "SELECT prefijo, concat(prefijo,' - ',descripcion) FROM tipo_formulario_prefijo WHERE (id_formulario=7) AND prefijo = '" . substr($this->Db->qstr($this->prefijo), 1, -1) . "' ORDER BY prefijo, descripcion";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))
   {
       $nm_comando = "SELECT prefijo, prefijo&' - '&descripcion FROM tipo_formulario_prefijo WHERE (id_formulario=7) AND prefijo = '" . substr($this->Db->qstr($this->prefijo), 1, -1) . "' ORDER BY prefijo, descripcion";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_postgres))
   {
       $nm_comando = "SELECT prefijo, prefijo||' - '||descripcion FROM tipo_formulario_prefijo WHERE (id_formulario=7) AND prefijo = '" . substr($this->Db->qstr($this->prefijo), 1, -1) . "' ORDER BY prefijo, descripcion";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
   {
       $nm_comando = "SELECT prefijo, prefijo + ' - ' + descripcion FROM tipo_formulario_prefijo WHERE (id_formulario=7) AND prefijo = '" . substr($this->Db->qstr($this->prefijo), 1, -1) . "' ORDER BY prefijo, descripcion";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_db2))
   {
       $nm_comando = "SELECT prefijo, prefijo||' - '||descripcion FROM tipo_formulario_prefijo WHERE (id_formulario=7) AND prefijo = '" . substr($this->Db->qstr($this->prefijo), 1, -1) . "' ORDER BY prefijo, descripcion";
   }
   else
   {
       $nm_comando = "SELECT prefijo, prefijo||' - '||descripcion FROM tipo_formulario_prefijo WHERE (id_formulario=7) AND prefijo = '" . substr($this->Db->qstr($this->prefijo), 1, -1) . "' ORDER BY prefijo, descripcion";
   }

   $this->fecha = $old_value_fecha;
   $this->fecha_hora = $old_value_fecha_hora;
   $this->num_cheque = $old_value_num_cheque;
   $this->novedad_nom = $old_value_novedad_nom;
   $this->tercero = $old_value_tercero;
   $this->num_cuenta = $old_value_num_cuenta;
   $this->movimiento = $old_value_movimiento;
   $this->fecha_cheque = $old_value_fecha_cheque;
   $this->valor = $old_value_valor;
   $this->anticipo_pend = $old_value_anticipo_pend;
   $this->anticipo_auto = $old_value_anticipo_auto;
   $this->nota_pen = $old_value_nota_pen;
   $this->nota_auto = $old_value_nota_auto;
   $this->ajuste_neg = $old_value_ajuste_neg;
   $this->ajuste_pos = $old_value_ajuste_pos;
   $this->total_debito = $old_value_total_debito;
   $this->total_credito = $old_value_total_credito;
   $this->tot_retefuente = $old_value_tot_retefuente;
   $this->tot_reteiva = $old_value_tot_reteiva;
   $this->tot_reteica = $old_value_tot_reteica;
   $this->tot_desc = $old_value_tot_desc;
   $this->tot_abono = $old_value_tot_abono;
   $this->tot_gmf = $old_value_tot_gmf;
   $this->dife = $old_value_dife;
   $this->total = $old_value_total;
   $this->tot_saldo = $old_value_tot_saldo;

   $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_comando;
   $_SESSION['scriptcase']['sc_sql_ult_conexao'] = '';
   if ($nm_comando != "" && $rs = $this->Db->SelectLimit($nm_comando, 10, 0))
   {
       while (!$rs->EOF) 
       { 
              $aLookup[] = array($rs->fields[0] => $rs->fields[1]);
              $nmgp_def_dados .= $rs->fields[1] . "?#?" ; 
              $nmgp_def_dados .= $rs->fields[0] . "?#?N?@?" ; 
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_egreso_mob']['Lookup_prefijo'][] = $rs->fields[0];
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
$sAutocompValue = (isset($aLookup[0][$this->prefijo])) ? $aLookup[0][$this->prefijo] : $this->prefijo;
$prefijo_look = (isset($aLookup[0][$this->prefijo])) ? $aLookup[0][$this->prefijo] : $this->prefijo;
?>
<span id="id_read_on_prefijo" class="sc-ui-readonly-prefijo css_prefijo_line" style="<?php echo $sStyleReadLab_prefijo; ?>"><?php echo $this->form_format_readonly("prefijo", str_replace("<", "&lt;", $prefijo_look)); ?></span><span id="id_read_off_prefijo" class="css_read_off_prefijo<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_prefijo; ?>">
 <input class="sc-js-input scFormObjectOdd css_prefijo_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="display: none;" id="id_sc_field_prefijo" type=text name="prefijo" value="<?php echo $this->form_encode_input($prefijo) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=5"; } ?> maxlength=5 style="display: none" alt="{datatype: 'text', maxLength: 5, allowedChars: '<?php echo $this->allowedCharsCharset("") ?>', lettersCase: '', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" >
<?php
$aRecData['prefijo'] = $this->prefijo;
$aLookup = array();
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_egreso_mob']['Lookup_prefijo']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_egreso_mob']['Lookup_prefijo'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_egreso_mob']['Lookup_prefijo']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_egreso_mob']['Lookup_prefijo'] = array(); 
    }

   $old_value_fecha = $this->fecha;
   $old_value_fecha_hora = $this->fecha_hora;
   $old_value_num_cheque = $this->num_cheque;
   $old_value_novedad_nom = $this->novedad_nom;
   $old_value_tercero = $this->tercero;
   $old_value_num_cuenta = $this->num_cuenta;
   $old_value_movimiento = $this->movimiento;
   $old_value_fecha_cheque = $this->fecha_cheque;
   $old_value_valor = $this->valor;
   $old_value_anticipo_pend = $this->anticipo_pend;
   $old_value_anticipo_auto = $this->anticipo_auto;
   $old_value_nota_pen = $this->nota_pen;
   $old_value_nota_auto = $this->nota_auto;
   $old_value_ajuste_neg = $this->ajuste_neg;
   $old_value_ajuste_pos = $this->ajuste_pos;
   $old_value_total_debito = $this->total_debito;
   $old_value_total_credito = $this->total_credito;
   $old_value_tot_retefuente = $this->tot_retefuente;
   $old_value_tot_reteiva = $this->tot_reteiva;
   $old_value_tot_reteica = $this->tot_reteica;
   $old_value_tot_desc = $this->tot_desc;
   $old_value_tot_abono = $this->tot_abono;
   $old_value_tot_gmf = $this->tot_gmf;
   $old_value_dife = $this->dife;
   $old_value_total = $this->total;
   $old_value_tot_saldo = $this->tot_saldo;
   $this->nm_tira_formatacao();
   $this->nm_converte_datas(false);


   $unformatted_value_fecha = $this->fecha;
   $unformatted_value_fecha_hora = $this->fecha_hora;
   $unformatted_value_num_cheque = $this->num_cheque;
   $unformatted_value_novedad_nom = $this->novedad_nom;
   $unformatted_value_tercero = $this->tercero;
   $unformatted_value_num_cuenta = $this->num_cuenta;
   $unformatted_value_movimiento = $this->movimiento;
   $unformatted_value_fecha_cheque = $this->fecha_cheque;
   $unformatted_value_valor = $this->valor;
   $unformatted_value_anticipo_pend = $this->anticipo_pend;
   $unformatted_value_anticipo_auto = $this->anticipo_auto;
   $unformatted_value_nota_pen = $this->nota_pen;
   $unformatted_value_nota_auto = $this->nota_auto;
   $unformatted_value_ajuste_neg = $this->ajuste_neg;
   $unformatted_value_ajuste_pos = $this->ajuste_pos;
   $unformatted_value_total_debito = $this->total_debito;
   $unformatted_value_total_credito = $this->total_credito;
   $unformatted_value_tot_retefuente = $this->tot_retefuente;
   $unformatted_value_tot_reteiva = $this->tot_reteiva;
   $unformatted_value_tot_reteica = $this->tot_reteica;
   $unformatted_value_tot_desc = $this->tot_desc;
   $unformatted_value_tot_abono = $this->tot_abono;
   $unformatted_value_tot_gmf = $this->tot_gmf;
   $unformatted_value_dife = $this->dife;
   $unformatted_value_total = $this->total;
   $unformatted_value_tot_saldo = $this->tot_saldo;

   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_sybase))
   {
       $nm_comando = "SELECT prefijo, prefijo + ' - ' + descripcion FROM tipo_formulario_prefijo WHERE (id_formulario=7) AND prefijo = '" . substr($this->Db->qstr($this->prefijo), 1, -1) . "' ORDER BY prefijo, descripcion";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mysql))
   {
       $nm_comando = "SELECT prefijo, concat(prefijo,' - ',descripcion) FROM tipo_formulario_prefijo WHERE (id_formulario=7) AND prefijo = '" . substr($this->Db->qstr($this->prefijo), 1, -1) . "' ORDER BY prefijo, descripcion";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))
   {
       $nm_comando = "SELECT prefijo, prefijo&' - '&descripcion FROM tipo_formulario_prefijo WHERE (id_formulario=7) AND prefijo = '" . substr($this->Db->qstr($this->prefijo), 1, -1) . "' ORDER BY prefijo, descripcion";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_postgres))
   {
       $nm_comando = "SELECT prefijo, prefijo||' - '||descripcion FROM tipo_formulario_prefijo WHERE (id_formulario=7) AND prefijo = '" . substr($this->Db->qstr($this->prefijo), 1, -1) . "' ORDER BY prefijo, descripcion";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
   {
       $nm_comando = "SELECT prefijo, prefijo + ' - ' + descripcion FROM tipo_formulario_prefijo WHERE (id_formulario=7) AND prefijo = '" . substr($this->Db->qstr($this->prefijo), 1, -1) . "' ORDER BY prefijo, descripcion";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_db2))
   {
       $nm_comando = "SELECT prefijo, prefijo||' - '||descripcion FROM tipo_formulario_prefijo WHERE (id_formulario=7) AND prefijo = '" . substr($this->Db->qstr($this->prefijo), 1, -1) . "' ORDER BY prefijo, descripcion";
   }
   else
   {
       $nm_comando = "SELECT prefijo, prefijo||' - '||descripcion FROM tipo_formulario_prefijo WHERE (id_formulario=7) AND prefijo = '" . substr($this->Db->qstr($this->prefijo), 1, -1) . "' ORDER BY prefijo, descripcion";
   }

   $this->fecha = $old_value_fecha;
   $this->fecha_hora = $old_value_fecha_hora;
   $this->num_cheque = $old_value_num_cheque;
   $this->novedad_nom = $old_value_novedad_nom;
   $this->tercero = $old_value_tercero;
   $this->num_cuenta = $old_value_num_cuenta;
   $this->movimiento = $old_value_movimiento;
   $this->fecha_cheque = $old_value_fecha_cheque;
   $this->valor = $old_value_valor;
   $this->anticipo_pend = $old_value_anticipo_pend;
   $this->anticipo_auto = $old_value_anticipo_auto;
   $this->nota_pen = $old_value_nota_pen;
   $this->nota_auto = $old_value_nota_auto;
   $this->ajuste_neg = $old_value_ajuste_neg;
   $this->ajuste_pos = $old_value_ajuste_pos;
   $this->total_debito = $old_value_total_debito;
   $this->total_credito = $old_value_total_credito;
   $this->tot_retefuente = $old_value_tot_retefuente;
   $this->tot_reteiva = $old_value_tot_reteiva;
   $this->tot_reteica = $old_value_tot_reteica;
   $this->tot_desc = $old_value_tot_desc;
   $this->tot_abono = $old_value_tot_abono;
   $this->tot_gmf = $old_value_tot_gmf;
   $this->dife = $old_value_dife;
   $this->total = $old_value_total;
   $this->tot_saldo = $old_value_tot_saldo;

   $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_comando;
   $_SESSION['scriptcase']['sc_sql_ult_conexao'] = '';
   if ($nm_comando != "" && $rs = $this->Db->SelectLimit($nm_comando, 10, 0))
   {
       while (!$rs->EOF) 
       { 
              $aLookup[] = array($rs->fields[0] => $rs->fields[1]);
              $nmgp_def_dados .= $rs->fields[1] . "?#?" ; 
              $nmgp_def_dados .= $rs->fields[0] . "?#?N?@?" ; 
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_egreso_mob']['Lookup_prefijo'][] = $rs->fields[0];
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
$sAutocompValue = (isset($aLookup[0][$this->prefijo])) ? $aLookup[0][$this->prefijo] : '';
$prefijo_look = (isset($aLookup[0][$this->prefijo])) ? $aLookup[0][$this->prefijo] : '';
?>
<input type="text" id="id_ac_prefijo" name="prefijo_autocomp" class="scFormObjectOdd sc-ui-autocomp-prefijo css_prefijo_obj<?php echo $this->classes_100perc_fields['input'] ?>" size="50" value="<?php echo $sAutocompValue; ?>" alt="{datatype: 'text', maxLength: 5, allowedChars: '<?php echo $this->allowedCharsCharset("") ?>', lettersCase: '', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}"  /></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_prefijo_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_prefijo_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 






<?php $sStyleHidden_prefijo_dumb = ('' == $sStyleHidden_prefijo) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_prefijo_dumb" style="<?php echo $sStyleHidden_prefijo_dumb; ?>"></TD>
   </tr>
<?php $sc_hidden_no = 1; ?>
</TABLE></div><!-- bloco_f -->
   </td>
   </tr></table>
   <a name="bloco_1"></a>
   <table width="100%" height="100%" cellpadding="0" cellspacing=0><tr valign="top"><td width="100%" height="">
<div id="div_hidden_bloco_1"><!-- bloco_c -->
<TABLE align="center" id="hidden_bloco_1" class="scFormTable<?php echo $this->classes_100perc_fields['table'] ?>" width="100%" style="height: 100%; border-width: 3px; border-style: inset; border-collapse: inherit;">   <tr>


    <TD colspan="1" height="20" class="scFormBlock">
     <TABLE style="padding: 0px; spacing: 0px; border-width: 0px;" width="100%" height="100%">
      <TR>
       <TD align="" valign="" class="scFormBlockFont">Tercero y cuentas bancarias</TD>
       
      </TR>
     </TABLE>
    </TD>




   </tr>
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['novedad_nom']))
    {
        $this->nm_new_label['novedad_nom'] = "Concepto Nomina";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $novedad_nom = $this->novedad_nom;
   $sStyleHidden_novedad_nom = '';
   if (isset($this->nmgp_cmp_hidden['novedad_nom']) && $this->nmgp_cmp_hidden['novedad_nom'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['novedad_nom']);
       $sStyleHidden_novedad_nom = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_novedad_nom = 'display: none;';
   $sStyleReadInp_novedad_nom = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['novedad_nom']) && $this->nmgp_cmp_readonly['novedad_nom'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['novedad_nom']);
       $sStyleReadLab_novedad_nom = '';
       $sStyleReadInp_novedad_nom = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['novedad_nom']) && $this->nmgp_cmp_hidden['novedad_nom'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="novedad_nom" value="<?php echo $this->form_encode_input($novedad_nom) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_novedad_nom_line" id="hidden_field_data_novedad_nom" style="<?php echo $sStyleHidden_novedad_nom; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_novedad_nom_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_novedad_nom_label" style=""><span id="id_label_novedad_nom"><?php echo $this->nm_new_label['novedad_nom']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["novedad_nom"]) &&  $this->nmgp_cmp_readonly["novedad_nom"] == "on") { 

 ?>
<input type="hidden" name="novedad_nom" value="<?php echo $this->form_encode_input($novedad_nom) . "\">" . $novedad_nom . ""; ?>
<?php } else { ?>

<?php
$aRecData['novedad_nom'] = $this->novedad_nom;
$aLookup = array();
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_egreso_mob']['Lookup_novedad_nom']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_egreso_mob']['Lookup_novedad_nom'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_egreso_mob']['Lookup_novedad_nom']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_egreso_mob']['Lookup_novedad_nom'] = array(); 
    }

   $old_value_fecha = $this->fecha;
   $old_value_fecha_hora = $this->fecha_hora;
   $old_value_num_cheque = $this->num_cheque;
   $old_value_novedad_nom = $this->novedad_nom;
   $old_value_tercero = $this->tercero;
   $old_value_num_cuenta = $this->num_cuenta;
   $old_value_movimiento = $this->movimiento;
   $old_value_fecha_cheque = $this->fecha_cheque;
   $old_value_valor = $this->valor;
   $old_value_anticipo_pend = $this->anticipo_pend;
   $old_value_anticipo_auto = $this->anticipo_auto;
   $old_value_nota_pen = $this->nota_pen;
   $old_value_nota_auto = $this->nota_auto;
   $old_value_ajuste_neg = $this->ajuste_neg;
   $old_value_ajuste_pos = $this->ajuste_pos;
   $old_value_total_debito = $this->total_debito;
   $old_value_total_credito = $this->total_credito;
   $old_value_tot_retefuente = $this->tot_retefuente;
   $old_value_tot_reteiva = $this->tot_reteiva;
   $old_value_tot_reteica = $this->tot_reteica;
   $old_value_tot_desc = $this->tot_desc;
   $old_value_tot_abono = $this->tot_abono;
   $old_value_tot_gmf = $this->tot_gmf;
   $old_value_dife = $this->dife;
   $old_value_total = $this->total;
   $old_value_tot_saldo = $this->tot_saldo;
   $this->nm_tira_formatacao();
   $this->nm_converte_datas(false);

   $this->nm_clear_val("novedad_nom");

   $unformatted_value_fecha = $this->fecha;
   $unformatted_value_fecha_hora = $this->fecha_hora;
   $unformatted_value_num_cheque = $this->num_cheque;
   $unformatted_value_novedad_nom = $this->novedad_nom;
   $unformatted_value_tercero = $this->tercero;
   $unformatted_value_num_cuenta = $this->num_cuenta;
   $unformatted_value_movimiento = $this->movimiento;
   $unformatted_value_fecha_cheque = $this->fecha_cheque;
   $unformatted_value_valor = $this->valor;
   $unformatted_value_anticipo_pend = $this->anticipo_pend;
   $unformatted_value_anticipo_auto = $this->anticipo_auto;
   $unformatted_value_nota_pen = $this->nota_pen;
   $unformatted_value_nota_auto = $this->nota_auto;
   $unformatted_value_ajuste_neg = $this->ajuste_neg;
   $unformatted_value_ajuste_pos = $this->ajuste_pos;
   $unformatted_value_total_debito = $this->total_debito;
   $unformatted_value_total_credito = $this->total_credito;
   $unformatted_value_tot_retefuente = $this->tot_retefuente;
   $unformatted_value_tot_reteiva = $this->tot_reteiva;
   $unformatted_value_tot_reteica = $this->tot_reteica;
   $unformatted_value_tot_desc = $this->tot_desc;
   $unformatted_value_tot_abono = $this->tot_abono;
   $unformatted_value_tot_gmf = $this->tot_gmf;
   $unformatted_value_dife = $this->dife;
   $unformatted_value_total = $this->total;
   $unformatted_value_tot_saldo = $this->tot_saldo;

   $excedente_anti_val_str = "";
   if (!empty($this->excedente_anti))
   {
       if (is_array($this->excedente_anti))
       {
           $Tmp_array = $this->excedente_anti;
       }
       else
       {
           $Tmp_array = explode(";", $this->excedente_anti);
       }
       $excedente_anti_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $excedente_anti_val_str)
          {
             $excedente_anti_val_str .= ", ";
          }
          $excedente_anti_val_str .= $Tmp_val_cmp;
       }
   }
   $nm_comando = "SELECT idnovedades, nombre FROM rh_novedades WHERE idnovedades = " . substr($this->Db->qstr($this->novedad_nom), 1, -1) . " ORDER BY nombre";

   $this->fecha = $old_value_fecha;
   $this->fecha_hora = $old_value_fecha_hora;
   $this->num_cheque = $old_value_num_cheque;
   $this->novedad_nom = $old_value_novedad_nom;
   $this->tercero = $old_value_tercero;
   $this->num_cuenta = $old_value_num_cuenta;
   $this->movimiento = $old_value_movimiento;
   $this->fecha_cheque = $old_value_fecha_cheque;
   $this->valor = $old_value_valor;
   $this->anticipo_pend = $old_value_anticipo_pend;
   $this->anticipo_auto = $old_value_anticipo_auto;
   $this->nota_pen = $old_value_nota_pen;
   $this->nota_auto = $old_value_nota_auto;
   $this->ajuste_neg = $old_value_ajuste_neg;
   $this->ajuste_pos = $old_value_ajuste_pos;
   $this->total_debito = $old_value_total_debito;
   $this->total_credito = $old_value_total_credito;
   $this->tot_retefuente = $old_value_tot_retefuente;
   $this->tot_reteiva = $old_value_tot_reteiva;
   $this->tot_reteica = $old_value_tot_reteica;
   $this->tot_desc = $old_value_tot_desc;
   $this->tot_abono = $old_value_tot_abono;
   $this->tot_gmf = $old_value_tot_gmf;
   $this->dife = $old_value_dife;
   $this->total = $old_value_total;
   $this->tot_saldo = $old_value_tot_saldo;

   if ('' != $this->novedad_nom)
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
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_egreso_mob']['Lookup_novedad_nom'][] = $rs->fields[0];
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
$sAutocompValue = (isset($aLookup[0][$unformatted_value_novedad_nom])) ? $aLookup[0][$unformatted_value_novedad_nom] : $this->novedad_nom;
$novedad_nom_look = (isset($aLookup[0][$unformatted_value_novedad_nom])) ? $aLookup[0][$unformatted_value_novedad_nom] : $this->novedad_nom;
?>
<span id="id_read_on_novedad_nom" class="sc-ui-readonly-novedad_nom css_novedad_nom_line" style="<?php echo $sStyleReadLab_novedad_nom; ?>"><?php echo $this->form_format_readonly("novedad_nom", str_replace("<", "&lt;", $novedad_nom_look)); ?></span><span id="id_read_off_novedad_nom" class="css_read_off_novedad_nom<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_novedad_nom; ?>">
 <input class="sc-js-input scFormObjectOdd css_novedad_nom_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="display: none;" id="id_sc_field_novedad_nom" type=text name="novedad_nom" value="<?php echo $this->form_encode_input($novedad_nom) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=11"; } ?> style="display: none" alt="{datatype: 'integer', maxLength: 11, thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['novedad_nom']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['novedad_nom']['symbol_fmt']; ?>, allowNegative: false, onlyNegative: false, negativePos: <?php echo (4 == $this->field_config['novedad_nom']['format_neg'] ? "'suffix'" : "'prefix'") ?>, alignment: 'left', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" >
<?php
$aRecData['novedad_nom'] = $this->novedad_nom;
$aLookup = array();
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_egreso_mob']['Lookup_novedad_nom']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_egreso_mob']['Lookup_novedad_nom'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_egreso_mob']['Lookup_novedad_nom']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_egreso_mob']['Lookup_novedad_nom'] = array(); 
    }

   $old_value_fecha = $this->fecha;
   $old_value_fecha_hora = $this->fecha_hora;
   $old_value_num_cheque = $this->num_cheque;
   $old_value_novedad_nom = $this->novedad_nom;
   $old_value_tercero = $this->tercero;
   $old_value_num_cuenta = $this->num_cuenta;
   $old_value_movimiento = $this->movimiento;
   $old_value_fecha_cheque = $this->fecha_cheque;
   $old_value_valor = $this->valor;
   $old_value_anticipo_pend = $this->anticipo_pend;
   $old_value_anticipo_auto = $this->anticipo_auto;
   $old_value_nota_pen = $this->nota_pen;
   $old_value_nota_auto = $this->nota_auto;
   $old_value_ajuste_neg = $this->ajuste_neg;
   $old_value_ajuste_pos = $this->ajuste_pos;
   $old_value_total_debito = $this->total_debito;
   $old_value_total_credito = $this->total_credito;
   $old_value_tot_retefuente = $this->tot_retefuente;
   $old_value_tot_reteiva = $this->tot_reteiva;
   $old_value_tot_reteica = $this->tot_reteica;
   $old_value_tot_desc = $this->tot_desc;
   $old_value_tot_abono = $this->tot_abono;
   $old_value_tot_gmf = $this->tot_gmf;
   $old_value_dife = $this->dife;
   $old_value_total = $this->total;
   $old_value_tot_saldo = $this->tot_saldo;
   $this->nm_tira_formatacao();
   $this->nm_converte_datas(false);

   $this->nm_clear_val("novedad_nom");

   $unformatted_value_fecha = $this->fecha;
   $unformatted_value_fecha_hora = $this->fecha_hora;
   $unformatted_value_num_cheque = $this->num_cheque;
   $unformatted_value_novedad_nom = $this->novedad_nom;
   $unformatted_value_tercero = $this->tercero;
   $unformatted_value_num_cuenta = $this->num_cuenta;
   $unformatted_value_movimiento = $this->movimiento;
   $unformatted_value_fecha_cheque = $this->fecha_cheque;
   $unformatted_value_valor = $this->valor;
   $unformatted_value_anticipo_pend = $this->anticipo_pend;
   $unformatted_value_anticipo_auto = $this->anticipo_auto;
   $unformatted_value_nota_pen = $this->nota_pen;
   $unformatted_value_nota_auto = $this->nota_auto;
   $unformatted_value_ajuste_neg = $this->ajuste_neg;
   $unformatted_value_ajuste_pos = $this->ajuste_pos;
   $unformatted_value_total_debito = $this->total_debito;
   $unformatted_value_total_credito = $this->total_credito;
   $unformatted_value_tot_retefuente = $this->tot_retefuente;
   $unformatted_value_tot_reteiva = $this->tot_reteiva;
   $unformatted_value_tot_reteica = $this->tot_reteica;
   $unformatted_value_tot_desc = $this->tot_desc;
   $unformatted_value_tot_abono = $this->tot_abono;
   $unformatted_value_tot_gmf = $this->tot_gmf;
   $unformatted_value_dife = $this->dife;
   $unformatted_value_total = $this->total;
   $unformatted_value_tot_saldo = $this->tot_saldo;

   $excedente_anti_val_str = "";
   if (!empty($this->excedente_anti))
   {
       if (is_array($this->excedente_anti))
       {
           $Tmp_array = $this->excedente_anti;
       }
       else
       {
           $Tmp_array = explode(";", $this->excedente_anti);
       }
       $excedente_anti_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $excedente_anti_val_str)
          {
             $excedente_anti_val_str .= ", ";
          }
          $excedente_anti_val_str .= $Tmp_val_cmp;
       }
   }
   $nm_comando = "SELECT idnovedades, nombre FROM rh_novedades WHERE idnovedades = " . substr($this->Db->qstr($this->novedad_nom), 1, -1) . " ORDER BY nombre";

   $this->fecha = $old_value_fecha;
   $this->fecha_hora = $old_value_fecha_hora;
   $this->num_cheque = $old_value_num_cheque;
   $this->novedad_nom = $old_value_novedad_nom;
   $this->tercero = $old_value_tercero;
   $this->num_cuenta = $old_value_num_cuenta;
   $this->movimiento = $old_value_movimiento;
   $this->fecha_cheque = $old_value_fecha_cheque;
   $this->valor = $old_value_valor;
   $this->anticipo_pend = $old_value_anticipo_pend;
   $this->anticipo_auto = $old_value_anticipo_auto;
   $this->nota_pen = $old_value_nota_pen;
   $this->nota_auto = $old_value_nota_auto;
   $this->ajuste_neg = $old_value_ajuste_neg;
   $this->ajuste_pos = $old_value_ajuste_pos;
   $this->total_debito = $old_value_total_debito;
   $this->total_credito = $old_value_total_credito;
   $this->tot_retefuente = $old_value_tot_retefuente;
   $this->tot_reteiva = $old_value_tot_reteiva;
   $this->tot_reteica = $old_value_tot_reteica;
   $this->tot_desc = $old_value_tot_desc;
   $this->tot_abono = $old_value_tot_abono;
   $this->tot_gmf = $old_value_tot_gmf;
   $this->dife = $old_value_dife;
   $this->total = $old_value_total;
   $this->tot_saldo = $old_value_tot_saldo;

   if ('' != $this->novedad_nom)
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
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_egreso_mob']['Lookup_novedad_nom'][] = $rs->fields[0];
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
$sAutocompValue = (isset($aLookup[0][$unformatted_value_novedad_nom])) ? $aLookup[0][$unformatted_value_novedad_nom] : '';
$novedad_nom_look = (isset($aLookup[0][$unformatted_value_novedad_nom])) ? $aLookup[0][$unformatted_value_novedad_nom] : '';
?>
<input type="text" id="id_ac_novedad_nom" name="novedad_nom_autocomp" class="scFormObjectOdd sc-ui-autocomp-novedad_nom css_novedad_nom_obj<?php echo $this->classes_100perc_fields['input'] ?>" size="30" value="<?php echo $sAutocompValue; ?>" alt="{datatype: 'integer', maxLength: 11, thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['novedad_nom']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['novedad_nom']['symbol_fmt']; ?>, allowNegative: false, onlyNegative: false, negativePos: <?php echo (4 == $this->field_config['novedad_nom']['format_neg'] ? "'suffix'" : "'prefix'") ?>, alignment: 'left', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}"  /></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_novedad_nom_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_novedad_nom_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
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

    <TD class="scFormDataOdd css_tercero_line" id="hidden_field_data_tercero" style="<?php echo $sStyleHidden_tercero; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_tercero_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_tercero_label" style=""><span id="id_label_tercero"><?php echo $this->nm_new_label['tercero']; ?></span><?php if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_egreso_mob']['php_cmp_required']['tercero']) || $_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_egreso_mob']['php_cmp_required']['tercero'] == "on") { ?> <span class="scFormRequiredOdd">*</span> <?php }?></span><br>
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
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_egreso_mob']['Lookup_tercero']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_egreso_mob']['Lookup_tercero'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_egreso_mob']['Lookup_tercero']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_egreso_mob']['Lookup_tercero'] = array(); 
    }

   $old_value_fecha = $this->fecha;
   $old_value_fecha_hora = $this->fecha_hora;
   $old_value_num_cheque = $this->num_cheque;
   $old_value_novedad_nom = $this->novedad_nom;
   $old_value_tercero = $this->tercero;
   $old_value_num_cuenta = $this->num_cuenta;
   $old_value_movimiento = $this->movimiento;
   $old_value_fecha_cheque = $this->fecha_cheque;
   $old_value_valor = $this->valor;
   $old_value_anticipo_pend = $this->anticipo_pend;
   $old_value_anticipo_auto = $this->anticipo_auto;
   $old_value_nota_pen = $this->nota_pen;
   $old_value_nota_auto = $this->nota_auto;
   $old_value_ajuste_neg = $this->ajuste_neg;
   $old_value_ajuste_pos = $this->ajuste_pos;
   $old_value_total_debito = $this->total_debito;
   $old_value_total_credito = $this->total_credito;
   $old_value_tot_retefuente = $this->tot_retefuente;
   $old_value_tot_reteiva = $this->tot_reteiva;
   $old_value_tot_reteica = $this->tot_reteica;
   $old_value_tot_desc = $this->tot_desc;
   $old_value_tot_abono = $this->tot_abono;
   $old_value_tot_gmf = $this->tot_gmf;
   $old_value_dife = $this->dife;
   $old_value_total = $this->total;
   $old_value_tot_saldo = $this->tot_saldo;
   $this->nm_tira_formatacao();
   $this->nm_converte_datas(false);

   $this->nm_clear_val("tercero");

   $unformatted_value_fecha = $this->fecha;
   $unformatted_value_fecha_hora = $this->fecha_hora;
   $unformatted_value_num_cheque = $this->num_cheque;
   $unformatted_value_novedad_nom = $this->novedad_nom;
   $unformatted_value_tercero = $this->tercero;
   $unformatted_value_num_cuenta = $this->num_cuenta;
   $unformatted_value_movimiento = $this->movimiento;
   $unformatted_value_fecha_cheque = $this->fecha_cheque;
   $unformatted_value_valor = $this->valor;
   $unformatted_value_anticipo_pend = $this->anticipo_pend;
   $unformatted_value_anticipo_auto = $this->anticipo_auto;
   $unformatted_value_nota_pen = $this->nota_pen;
   $unformatted_value_nota_auto = $this->nota_auto;
   $unformatted_value_ajuste_neg = $this->ajuste_neg;
   $unformatted_value_ajuste_pos = $this->ajuste_pos;
   $unformatted_value_total_debito = $this->total_debito;
   $unformatted_value_total_credito = $this->total_credito;
   $unformatted_value_tot_retefuente = $this->tot_retefuente;
   $unformatted_value_tot_reteiva = $this->tot_reteiva;
   $unformatted_value_tot_reteica = $this->tot_reteica;
   $unformatted_value_tot_desc = $this->tot_desc;
   $unformatted_value_tot_abono = $this->tot_abono;
   $unformatted_value_tot_gmf = $this->tot_gmf;
   $unformatted_value_dife = $this->dife;
   $unformatted_value_total = $this->total;
   $unformatted_value_tot_saldo = $this->tot_saldo;

   $excedente_anti_val_str = "";
   if (!empty($this->excedente_anti))
   {
       if (is_array($this->excedente_anti))
       {
           $Tmp_array = $this->excedente_anti;
       }
       else
       {
           $Tmp_array = explode(";", $this->excedente_anti);
       }
       $excedente_anti_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $excedente_anti_val_str)
          {
             $excedente_anti_val_str .= ", ";
          }
          $excedente_anti_val_str .= $Tmp_val_cmp;
       }
   }
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_sybase))
   {
       $nm_comando = "SELECT id, identificacion + ' - ' + razonsocial FROM terceros WHERE id = " . substr($this->Db->qstr($this->tercero), 1, -1) . " ORDER BY identificacion, razonsocial";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mysql))
   {
       $nm_comando = "SELECT id, concat(identificacion,' - ', razonsocial) FROM terceros WHERE id = " . substr($this->Db->qstr($this->tercero), 1, -1) . " ORDER BY identificacion, razonsocial";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))
   {
       $nm_comando = "SELECT id, identificacion&' - '&razonsocial FROM terceros WHERE id = " . substr($this->Db->qstr($this->tercero), 1, -1) . " ORDER BY identificacion, razonsocial";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_postgres))
   {
       $nm_comando = "SELECT id, identificacion||' - '||razonsocial FROM terceros WHERE id = " . substr($this->Db->qstr($this->tercero), 1, -1) . " ORDER BY identificacion, razonsocial";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
   {
       $nm_comando = "SELECT id, identificacion + ' - ' + razonsocial FROM terceros WHERE id = " . substr($this->Db->qstr($this->tercero), 1, -1) . " ORDER BY identificacion, razonsocial";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_db2))
   {
       $nm_comando = "SELECT id, identificacion||' - '||razonsocial FROM terceros WHERE id = " . substr($this->Db->qstr($this->tercero), 1, -1) . " ORDER BY identificacion, razonsocial";
   }
   else
   {
       $nm_comando = "SELECT id, identificacion||' - '||razonsocial FROM terceros WHERE id = " . substr($this->Db->qstr($this->tercero), 1, -1) . " ORDER BY identificacion, razonsocial";
   }

   $this->fecha = $old_value_fecha;
   $this->fecha_hora = $old_value_fecha_hora;
   $this->num_cheque = $old_value_num_cheque;
   $this->novedad_nom = $old_value_novedad_nom;
   $this->tercero = $old_value_tercero;
   $this->num_cuenta = $old_value_num_cuenta;
   $this->movimiento = $old_value_movimiento;
   $this->fecha_cheque = $old_value_fecha_cheque;
   $this->valor = $old_value_valor;
   $this->anticipo_pend = $old_value_anticipo_pend;
   $this->anticipo_auto = $old_value_anticipo_auto;
   $this->nota_pen = $old_value_nota_pen;
   $this->nota_auto = $old_value_nota_auto;
   $this->ajuste_neg = $old_value_ajuste_neg;
   $this->ajuste_pos = $old_value_ajuste_pos;
   $this->total_debito = $old_value_total_debito;
   $this->total_credito = $old_value_total_credito;
   $this->tot_retefuente = $old_value_tot_retefuente;
   $this->tot_reteiva = $old_value_tot_reteiva;
   $this->tot_reteica = $old_value_tot_reteica;
   $this->tot_desc = $old_value_tot_desc;
   $this->tot_abono = $old_value_tot_abono;
   $this->tot_gmf = $old_value_tot_gmf;
   $this->dife = $old_value_dife;
   $this->total = $old_value_total;
   $this->tot_saldo = $old_value_tot_saldo;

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
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_egreso_mob']['Lookup_tercero'][] = $rs->fields[0];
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
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=13"; } ?> style="display: none" alt="{datatype: 'integer', maxLength: 11, thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['tercero']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['tercero']['symbol_fmt']; ?>, allowNegative: false, onlyNegative: false, negativePos: <?php echo (4 == $this->field_config['tercero']['format_neg'] ? "'suffix'" : "'prefix'") ?>, alignment: 'left', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" >
<?php
$aRecData['tercero'] = $this->tercero;
$aLookup = array();
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_egreso_mob']['Lookup_tercero']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_egreso_mob']['Lookup_tercero'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_egreso_mob']['Lookup_tercero']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_egreso_mob']['Lookup_tercero'] = array(); 
    }

   $old_value_fecha = $this->fecha;
   $old_value_fecha_hora = $this->fecha_hora;
   $old_value_num_cheque = $this->num_cheque;
   $old_value_novedad_nom = $this->novedad_nom;
   $old_value_tercero = $this->tercero;
   $old_value_num_cuenta = $this->num_cuenta;
   $old_value_movimiento = $this->movimiento;
   $old_value_fecha_cheque = $this->fecha_cheque;
   $old_value_valor = $this->valor;
   $old_value_anticipo_pend = $this->anticipo_pend;
   $old_value_anticipo_auto = $this->anticipo_auto;
   $old_value_nota_pen = $this->nota_pen;
   $old_value_nota_auto = $this->nota_auto;
   $old_value_ajuste_neg = $this->ajuste_neg;
   $old_value_ajuste_pos = $this->ajuste_pos;
   $old_value_total_debito = $this->total_debito;
   $old_value_total_credito = $this->total_credito;
   $old_value_tot_retefuente = $this->tot_retefuente;
   $old_value_tot_reteiva = $this->tot_reteiva;
   $old_value_tot_reteica = $this->tot_reteica;
   $old_value_tot_desc = $this->tot_desc;
   $old_value_tot_abono = $this->tot_abono;
   $old_value_tot_gmf = $this->tot_gmf;
   $old_value_dife = $this->dife;
   $old_value_total = $this->total;
   $old_value_tot_saldo = $this->tot_saldo;
   $this->nm_tira_formatacao();
   $this->nm_converte_datas(false);

   $this->nm_clear_val("tercero");

   $unformatted_value_fecha = $this->fecha;
   $unformatted_value_fecha_hora = $this->fecha_hora;
   $unformatted_value_num_cheque = $this->num_cheque;
   $unformatted_value_novedad_nom = $this->novedad_nom;
   $unformatted_value_tercero = $this->tercero;
   $unformatted_value_num_cuenta = $this->num_cuenta;
   $unformatted_value_movimiento = $this->movimiento;
   $unformatted_value_fecha_cheque = $this->fecha_cheque;
   $unformatted_value_valor = $this->valor;
   $unformatted_value_anticipo_pend = $this->anticipo_pend;
   $unformatted_value_anticipo_auto = $this->anticipo_auto;
   $unformatted_value_nota_pen = $this->nota_pen;
   $unformatted_value_nota_auto = $this->nota_auto;
   $unformatted_value_ajuste_neg = $this->ajuste_neg;
   $unformatted_value_ajuste_pos = $this->ajuste_pos;
   $unformatted_value_total_debito = $this->total_debito;
   $unformatted_value_total_credito = $this->total_credito;
   $unformatted_value_tot_retefuente = $this->tot_retefuente;
   $unformatted_value_tot_reteiva = $this->tot_reteiva;
   $unformatted_value_tot_reteica = $this->tot_reteica;
   $unformatted_value_tot_desc = $this->tot_desc;
   $unformatted_value_tot_abono = $this->tot_abono;
   $unformatted_value_tot_gmf = $this->tot_gmf;
   $unformatted_value_dife = $this->dife;
   $unformatted_value_total = $this->total;
   $unformatted_value_tot_saldo = $this->tot_saldo;

   $excedente_anti_val_str = "";
   if (!empty($this->excedente_anti))
   {
       if (is_array($this->excedente_anti))
       {
           $Tmp_array = $this->excedente_anti;
       }
       else
       {
           $Tmp_array = explode(";", $this->excedente_anti);
       }
       $excedente_anti_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $excedente_anti_val_str)
          {
             $excedente_anti_val_str .= ", ";
          }
          $excedente_anti_val_str .= $Tmp_val_cmp;
       }
   }
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_sybase))
   {
       $nm_comando = "SELECT id, identificacion + ' - ' + razonsocial FROM terceros WHERE id = " . substr($this->Db->qstr($this->tercero), 1, -1) . " ORDER BY identificacion, razonsocial";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mysql))
   {
       $nm_comando = "SELECT id, concat(identificacion,' - ', razonsocial) FROM terceros WHERE id = " . substr($this->Db->qstr($this->tercero), 1, -1) . " ORDER BY identificacion, razonsocial";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))
   {
       $nm_comando = "SELECT id, identificacion&' - '&razonsocial FROM terceros WHERE id = " . substr($this->Db->qstr($this->tercero), 1, -1) . " ORDER BY identificacion, razonsocial";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_postgres))
   {
       $nm_comando = "SELECT id, identificacion||' - '||razonsocial FROM terceros WHERE id = " . substr($this->Db->qstr($this->tercero), 1, -1) . " ORDER BY identificacion, razonsocial";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
   {
       $nm_comando = "SELECT id, identificacion + ' - ' + razonsocial FROM terceros WHERE id = " . substr($this->Db->qstr($this->tercero), 1, -1) . " ORDER BY identificacion, razonsocial";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_db2))
   {
       $nm_comando = "SELECT id, identificacion||' - '||razonsocial FROM terceros WHERE id = " . substr($this->Db->qstr($this->tercero), 1, -1) . " ORDER BY identificacion, razonsocial";
   }
   else
   {
       $nm_comando = "SELECT id, identificacion||' - '||razonsocial FROM terceros WHERE id = " . substr($this->Db->qstr($this->tercero), 1, -1) . " ORDER BY identificacion, razonsocial";
   }

   $this->fecha = $old_value_fecha;
   $this->fecha_hora = $old_value_fecha_hora;
   $this->num_cheque = $old_value_num_cheque;
   $this->novedad_nom = $old_value_novedad_nom;
   $this->tercero = $old_value_tercero;
   $this->num_cuenta = $old_value_num_cuenta;
   $this->movimiento = $old_value_movimiento;
   $this->fecha_cheque = $old_value_fecha_cheque;
   $this->valor = $old_value_valor;
   $this->anticipo_pend = $old_value_anticipo_pend;
   $this->anticipo_auto = $old_value_anticipo_auto;
   $this->nota_pen = $old_value_nota_pen;
   $this->nota_auto = $old_value_nota_auto;
   $this->ajuste_neg = $old_value_ajuste_neg;
   $this->ajuste_pos = $old_value_ajuste_pos;
   $this->total_debito = $old_value_total_debito;
   $this->total_credito = $old_value_total_credito;
   $this->tot_retefuente = $old_value_tot_retefuente;
   $this->tot_reteiva = $old_value_tot_reteiva;
   $this->tot_reteica = $old_value_tot_reteica;
   $this->tot_desc = $old_value_tot_desc;
   $this->tot_abono = $old_value_tot_abono;
   $this->tot_gmf = $old_value_tot_gmf;
   $this->dife = $old_value_dife;
   $this->total = $old_value_total;
   $this->tot_saldo = $old_value_tot_saldo;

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
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_egreso_mob']['Lookup_tercero'][] = $rs->fields[0];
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
<select id="id_ac_tercero" class="scFormObjectOdd sc-ui-autocomp-tercero css_tercero_obj"><?php if ('' != $unformatted_value_tercero) { ?><option value="<?php echo $unformatted_value_tercero ?>" selected><?php echo $sAutocompValue ?></option><?php } ?></select></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_tercero_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_tercero_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
   if (!isset($this->nm_new_label['tipo_cuenta']))
   {
       $this->nm_new_label['tipo_cuenta'] = "Parámetro Contable";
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

    <TD class="scFormDataOdd css_tipo_cuenta_line" id="hidden_field_data_tipo_cuenta" style="<?php echo $sStyleHidden_tipo_cuenta; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_tipo_cuenta_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_tipo_cuenta_label" style=""><span id="id_label_tipo_cuenta"><?php echo $this->nm_new_label['tipo_cuenta']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["tipo_cuenta"]) &&  $this->nmgp_cmp_readonly["tipo_cuenta"] == "on") { 
 
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_egreso_mob']['Lookup_tipo_cuenta']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_egreso_mob']['Lookup_tipo_cuenta'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_egreso_mob']['Lookup_tipo_cuenta']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_egreso_mob']['Lookup_tipo_cuenta'] = array(); 
}
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_egreso_mob']['Lookup_tipo_cuenta']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_egreso_mob']['Lookup_tipo_cuenta'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_egreso_mob']['Lookup_tipo_cuenta']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_egreso_mob']['Lookup_tipo_cuenta'] = array(); 
    }

   $old_value_fecha = $this->fecha;
   $old_value_fecha_hora = $this->fecha_hora;
   $old_value_num_cheque = $this->num_cheque;
   $old_value_novedad_nom = $this->novedad_nom;
   $old_value_tercero = $this->tercero;
   $old_value_num_cuenta = $this->num_cuenta;
   $old_value_movimiento = $this->movimiento;
   $old_value_fecha_cheque = $this->fecha_cheque;
   $old_value_valor = $this->valor;
   $old_value_anticipo_pend = $this->anticipo_pend;
   $old_value_anticipo_auto = $this->anticipo_auto;
   $old_value_nota_pen = $this->nota_pen;
   $old_value_nota_auto = $this->nota_auto;
   $old_value_ajuste_neg = $this->ajuste_neg;
   $old_value_ajuste_pos = $this->ajuste_pos;
   $old_value_total_debito = $this->total_debito;
   $old_value_total_credito = $this->total_credito;
   $old_value_tot_retefuente = $this->tot_retefuente;
   $old_value_tot_reteiva = $this->tot_reteiva;
   $old_value_tot_reteica = $this->tot_reteica;
   $old_value_tot_desc = $this->tot_desc;
   $old_value_tot_abono = $this->tot_abono;
   $old_value_tot_gmf = $this->tot_gmf;
   $old_value_dife = $this->dife;
   $old_value_total = $this->total;
   $old_value_tot_saldo = $this->tot_saldo;
   $this->nm_tira_formatacao();
   $this->nm_converte_datas(false);


   $unformatted_value_fecha = $this->fecha;
   $unformatted_value_fecha_hora = $this->fecha_hora;
   $unformatted_value_num_cheque = $this->num_cheque;
   $unformatted_value_novedad_nom = $this->novedad_nom;
   $unformatted_value_tercero = $this->tercero;
   $unformatted_value_num_cuenta = $this->num_cuenta;
   $unformatted_value_movimiento = $this->movimiento;
   $unformatted_value_fecha_cheque = $this->fecha_cheque;
   $unformatted_value_valor = $this->valor;
   $unformatted_value_anticipo_pend = $this->anticipo_pend;
   $unformatted_value_anticipo_auto = $this->anticipo_auto;
   $unformatted_value_nota_pen = $this->nota_pen;
   $unformatted_value_nota_auto = $this->nota_auto;
   $unformatted_value_ajuste_neg = $this->ajuste_neg;
   $unformatted_value_ajuste_pos = $this->ajuste_pos;
   $unformatted_value_total_debito = $this->total_debito;
   $unformatted_value_total_credito = $this->total_credito;
   $unformatted_value_tot_retefuente = $this->tot_retefuente;
   $unformatted_value_tot_reteiva = $this->tot_reteiva;
   $unformatted_value_tot_reteica = $this->tot_reteica;
   $unformatted_value_tot_desc = $this->tot_desc;
   $unformatted_value_tot_abono = $this->tot_abono;
   $unformatted_value_tot_gmf = $this->tot_gmf;
   $unformatted_value_dife = $this->dife;
   $unformatted_value_total = $this->total;
   $unformatted_value_tot_saldo = $this->tot_saldo;

   $nm_comando = "SELECT DISTINCT(tipo_cuenta), (SELECT tipo FROM tipo_cuenta WHERE id_t=tipo_cuenta) as d FROM relacion_tcuenta_tmovimiento where movimiento = 7  ORDER BY d";

   $this->fecha = $old_value_fecha;
   $this->fecha_hora = $old_value_fecha_hora;
   $this->num_cheque = $old_value_num_cheque;
   $this->novedad_nom = $old_value_novedad_nom;
   $this->tercero = $old_value_tercero;
   $this->num_cuenta = $old_value_num_cuenta;
   $this->movimiento = $old_value_movimiento;
   $this->fecha_cheque = $old_value_fecha_cheque;
   $this->valor = $old_value_valor;
   $this->anticipo_pend = $old_value_anticipo_pend;
   $this->anticipo_auto = $old_value_anticipo_auto;
   $this->nota_pen = $old_value_nota_pen;
   $this->nota_auto = $old_value_nota_auto;
   $this->ajuste_neg = $old_value_ajuste_neg;
   $this->ajuste_pos = $old_value_ajuste_pos;
   $this->total_debito = $old_value_total_debito;
   $this->total_credito = $old_value_total_credito;
   $this->tot_retefuente = $old_value_tot_retefuente;
   $this->tot_reteiva = $old_value_tot_reteiva;
   $this->tot_reteica = $old_value_tot_reteica;
   $this->tot_desc = $old_value_tot_desc;
   $this->tot_abono = $old_value_tot_abono;
   $this->tot_gmf = $old_value_tot_gmf;
   $this->dife = $old_value_dife;
   $this->total = $old_value_total;
   $this->tot_saldo = $old_value_tot_saldo;

   $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_comando;
   $_SESSION['scriptcase']['sc_sql_ult_conexao'] = '';
   if ($nm_comando != "" && $rs = $this->Db->Execute($nm_comando))
   {
       while (!$rs->EOF) 
       { 
              $nmgp_def_dados .= $rs->fields[1] . "?#?" ; 
              $nmgp_def_dados .= $rs->fields[0] . "?#?N?@?" ; 
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_egreso_mob']['Lookup_tipo_cuenta'][] = $rs->fields[0];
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
   $tipo_cuenta_look = ""; 
   $todox = str_replace("?#?@?#?", "?#?@ ?#?", trim($nmgp_def_dados)) ; 
   $todo  = explode("?@?", $todox) ; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->tipo_cuenta_1))
          {
              foreach ($this->tipo_cuenta_1 as $tmp_tipo_cuenta)
              {
                  if (trim($tmp_tipo_cuenta) === trim($cadaselect[1])) { $tipo_cuenta_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->tipo_cuenta) === trim($cadaselect[1])) { $tipo_cuenta_look .= $cadaselect[0]; } 
          $x++; 
   }

?>
<input type="hidden" name="tipo_cuenta" value="<?php echo $this->form_encode_input($tipo_cuenta) . "\">" . $tipo_cuenta_look . ""; ?>
<?php } else { ?>
<?php
   $todo = $this->Form_lookup_tipo_cuenta();
   $x = 0 ; 
   $tipo_cuenta_look = ""; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->tipo_cuenta_1))
          {
              foreach ($this->tipo_cuenta_1 as $tmp_tipo_cuenta)
              {
                  if (trim($tmp_tipo_cuenta) === trim($cadaselect[1])) { $tipo_cuenta_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->tipo_cuenta) === trim($cadaselect[1])) { $tipo_cuenta_look .= $cadaselect[0]; } 
          $x++; 
   }
          if (empty($tipo_cuenta_look))
          {
              $tipo_cuenta_look = $this->tipo_cuenta;
          }
   $x = 0; 
   echo "<span id=\"id_read_on_tipo_cuenta\" class=\"css_tipo_cuenta_line\" style=\"" .  $sStyleReadLab_tipo_cuenta . "\">" . $this->form_format_readonly("tipo_cuenta", $this->form_encode_input($tipo_cuenta_look)) . "</span><span id=\"id_read_off_tipo_cuenta\" class=\"css_read_off_tipo_cuenta" . $this->classes_100perc_fields['span_input'] . "\" style=\"white-space: nowrap; " . $sStyleReadInp_tipo_cuenta . "\">";
   echo " <span id=\"idAjaxSelect_tipo_cuenta\" class=\"" . $this->classes_100perc_fields['span_select'] . "\"><select class=\"sc-js-input scFormObjectOdd css_tipo_cuenta_obj" . $this->classes_100perc_fields['input'] . "\" style=\"\" id=\"id_sc_field_tipo_cuenta\" name=\"tipo_cuenta\" size=\"1\" alt=\"{type: 'select', enterTab: false}\">" ; 
   echo "\r" ; 
   $_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_egreso_mob']['Lookup_tipo_cuenta'][] = '0'; 
   echo "  <option value=\"0\">" . str_replace("<", "&lt;","Elija una opción") . "</option>" ; 
   while (!empty($todo[$x]) && !$nm_nao_carga) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          echo "  <option value=\"$cadaselect[1]\"" ; 
          if (trim($this->tipo_cuenta) === trim($cadaselect[1])) 
          {
              echo " selected" ; 
          }
          if (strtoupper($cadaselect[2]) == "S") 
          {
              if (empty($this->tipo_cuenta)) 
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
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_tipo_cuenta_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_tipo_cuenta_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['num_cuenta']))
    {
        $this->nm_new_label['num_cuenta'] = "Cuenta ó Tarjeta Bancaria origen";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $num_cuenta = $this->num_cuenta;
   $sStyleHidden_num_cuenta = '';
   if (isset($this->nmgp_cmp_hidden['num_cuenta']) && $this->nmgp_cmp_hidden['num_cuenta'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['num_cuenta']);
       $sStyleHidden_num_cuenta = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_num_cuenta = 'display: none;';
   $sStyleReadInp_num_cuenta = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['num_cuenta']) && $this->nmgp_cmp_readonly['num_cuenta'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['num_cuenta']);
       $sStyleReadLab_num_cuenta = '';
       $sStyleReadInp_num_cuenta = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['num_cuenta']) && $this->nmgp_cmp_hidden['num_cuenta'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="num_cuenta" value="<?php echo $this->form_encode_input($num_cuenta) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_num_cuenta_line" id="hidden_field_data_num_cuenta" style="<?php echo $sStyleHidden_num_cuenta; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_num_cuenta_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_num_cuenta_label" style=""><span id="id_label_num_cuenta"><?php echo $this->nm_new_label['num_cuenta']; ?></span><?php if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_egreso_mob']['php_cmp_required']['num_cuenta']) || $_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_egreso_mob']['php_cmp_required']['num_cuenta'] == "on") { ?> <span class="scFormRequiredOdd">*</span> <?php }?></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["num_cuenta"]) &&  $this->nmgp_cmp_readonly["num_cuenta"] == "on") { 

 ?>
<input type="hidden" name="num_cuenta" value="<?php echo $this->form_encode_input($num_cuenta) . "\">" . $num_cuenta . ""; ?>
<?php } else { ?>

<?php
$aRecData['num_cuenta'] = $this->num_cuenta;
$aLookup = array();
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_egreso_mob']['Lookup_num_cuenta']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_egreso_mob']['Lookup_num_cuenta'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_egreso_mob']['Lookup_num_cuenta']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_egreso_mob']['Lookup_num_cuenta'] = array(); 
    }

   $old_value_fecha = $this->fecha;
   $old_value_fecha_hora = $this->fecha_hora;
   $old_value_num_cheque = $this->num_cheque;
   $old_value_novedad_nom = $this->novedad_nom;
   $old_value_tercero = $this->tercero;
   $old_value_num_cuenta = $this->num_cuenta;
   $old_value_movimiento = $this->movimiento;
   $old_value_fecha_cheque = $this->fecha_cheque;
   $old_value_valor = $this->valor;
   $old_value_anticipo_pend = $this->anticipo_pend;
   $old_value_anticipo_auto = $this->anticipo_auto;
   $old_value_nota_pen = $this->nota_pen;
   $old_value_nota_auto = $this->nota_auto;
   $old_value_ajuste_neg = $this->ajuste_neg;
   $old_value_ajuste_pos = $this->ajuste_pos;
   $old_value_total_debito = $this->total_debito;
   $old_value_total_credito = $this->total_credito;
   $old_value_tot_retefuente = $this->tot_retefuente;
   $old_value_tot_reteiva = $this->tot_reteiva;
   $old_value_tot_reteica = $this->tot_reteica;
   $old_value_tot_desc = $this->tot_desc;
   $old_value_tot_abono = $this->tot_abono;
   $old_value_tot_gmf = $this->tot_gmf;
   $old_value_dife = $this->dife;
   $old_value_total = $this->total;
   $old_value_tot_saldo = $this->tot_saldo;
   $this->nm_tira_formatacao();
   $this->nm_converte_datas(false);

   $this->nm_clear_val("num_cuenta");

   $unformatted_value_fecha = $this->fecha;
   $unformatted_value_fecha_hora = $this->fecha_hora;
   $unformatted_value_num_cheque = $this->num_cheque;
   $unformatted_value_novedad_nom = $this->novedad_nom;
   $unformatted_value_tercero = $this->tercero;
   $unformatted_value_num_cuenta = $this->num_cuenta;
   $unformatted_value_movimiento = $this->movimiento;
   $unformatted_value_fecha_cheque = $this->fecha_cheque;
   $unformatted_value_valor = $this->valor;
   $unformatted_value_anticipo_pend = $this->anticipo_pend;
   $unformatted_value_anticipo_auto = $this->anticipo_auto;
   $unformatted_value_nota_pen = $this->nota_pen;
   $unformatted_value_nota_auto = $this->nota_auto;
   $unformatted_value_ajuste_neg = $this->ajuste_neg;
   $unformatted_value_ajuste_pos = $this->ajuste_pos;
   $unformatted_value_total_debito = $this->total_debito;
   $unformatted_value_total_credito = $this->total_credito;
   $unformatted_value_tot_retefuente = $this->tot_retefuente;
   $unformatted_value_tot_reteiva = $this->tot_reteiva;
   $unformatted_value_tot_reteica = $this->tot_reteica;
   $unformatted_value_tot_desc = $this->tot_desc;
   $unformatted_value_tot_abono = $this->tot_abono;
   $unformatted_value_tot_gmf = $this->tot_gmf;
   $unformatted_value_dife = $this->dife;
   $unformatted_value_total = $this->total;
   $unformatted_value_tot_saldo = $this->tot_saldo;

   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_sybase))
   {
       $nm_comando = "SELECT id_cuenta, numero_cuenta + '-' + nombre FROM cuentas_bancarias WHERE (activa = 1 and band!=1) AND id_cuenta = " . substr($this->Db->qstr($this->num_cuenta), 1, -1) . " ORDER BY numero_cuenta, nombre";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mysql))
   {
       $nm_comando = "SELECT id_cuenta, concat(numero_cuenta,'-',nombre) FROM cuentas_bancarias WHERE (activa = 1 and band!=1) AND id_cuenta = " . substr($this->Db->qstr($this->num_cuenta), 1, -1) . " ORDER BY numero_cuenta, nombre";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))
   {
       $nm_comando = "SELECT id_cuenta, numero_cuenta&'-'&nombre FROM cuentas_bancarias WHERE (activa = 1 and band!=1) AND id_cuenta = " . substr($this->Db->qstr($this->num_cuenta), 1, -1) . " ORDER BY numero_cuenta, nombre";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_postgres))
   {
       $nm_comando = "SELECT id_cuenta, numero_cuenta||'-'||nombre FROM cuentas_bancarias WHERE (activa = 1 and band!=1) AND id_cuenta = " . substr($this->Db->qstr($this->num_cuenta), 1, -1) . " ORDER BY numero_cuenta, nombre";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
   {
       $nm_comando = "SELECT id_cuenta, numero_cuenta + '-' + nombre FROM cuentas_bancarias WHERE (activa = 1 and band!=1) AND id_cuenta = " . substr($this->Db->qstr($this->num_cuenta), 1, -1) . " ORDER BY numero_cuenta, nombre";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_db2))
   {
       $nm_comando = "SELECT id_cuenta, numero_cuenta||'-'||nombre FROM cuentas_bancarias WHERE (activa = 1 and band!=1) AND id_cuenta = " . substr($this->Db->qstr($this->num_cuenta), 1, -1) . " ORDER BY numero_cuenta, nombre";
   }
   else
   {
       $nm_comando = "SELECT id_cuenta, numero_cuenta||'-'||nombre FROM cuentas_bancarias WHERE (activa = 1 and band!=1) AND id_cuenta = " . substr($this->Db->qstr($this->num_cuenta), 1, -1) . " ORDER BY numero_cuenta, nombre";
   }

   $this->fecha = $old_value_fecha;
   $this->fecha_hora = $old_value_fecha_hora;
   $this->num_cheque = $old_value_num_cheque;
   $this->novedad_nom = $old_value_novedad_nom;
   $this->tercero = $old_value_tercero;
   $this->num_cuenta = $old_value_num_cuenta;
   $this->movimiento = $old_value_movimiento;
   $this->fecha_cheque = $old_value_fecha_cheque;
   $this->valor = $old_value_valor;
   $this->anticipo_pend = $old_value_anticipo_pend;
   $this->anticipo_auto = $old_value_anticipo_auto;
   $this->nota_pen = $old_value_nota_pen;
   $this->nota_auto = $old_value_nota_auto;
   $this->ajuste_neg = $old_value_ajuste_neg;
   $this->ajuste_pos = $old_value_ajuste_pos;
   $this->total_debito = $old_value_total_debito;
   $this->total_credito = $old_value_total_credito;
   $this->tot_retefuente = $old_value_tot_retefuente;
   $this->tot_reteiva = $old_value_tot_reteiva;
   $this->tot_reteica = $old_value_tot_reteica;
   $this->tot_desc = $old_value_tot_desc;
   $this->tot_abono = $old_value_tot_abono;
   $this->tot_gmf = $old_value_tot_gmf;
   $this->dife = $old_value_dife;
   $this->total = $old_value_total;
   $this->tot_saldo = $old_value_tot_saldo;

   if ('' != $this->num_cuenta && '' != $this->num_cuenta && '' != $this->num_cuenta && '' != $this->num_cuenta && '' != $this->num_cuenta && '' != $this->num_cuenta && '' != $this->num_cuenta)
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
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_egreso_mob']['Lookup_num_cuenta'][] = $rs->fields[0];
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
$sAutocompValue = (isset($aLookup[0][$unformatted_value_num_cuenta])) ? $aLookup[0][$unformatted_value_num_cuenta] : $this->num_cuenta;
$num_cuenta_look = (isset($aLookup[0][$unformatted_value_num_cuenta])) ? $aLookup[0][$unformatted_value_num_cuenta] : $this->num_cuenta;
?>
<span id="id_read_on_num_cuenta" class="sc-ui-readonly-num_cuenta css_num_cuenta_line" style="<?php echo $sStyleReadLab_num_cuenta; ?>"><?php echo $this->form_format_readonly("num_cuenta", str_replace("<", "&lt;", $num_cuenta_look)); ?></span><span id="id_read_off_num_cuenta" class="css_read_off_num_cuenta<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_num_cuenta; ?>">
 <input class="sc-js-input scFormObjectOdd css_num_cuenta_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="display: none;" id="id_sc_field_num_cuenta" type=text name="num_cuenta" value="<?php echo $this->form_encode_input($num_cuenta) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=50"; } ?> style="display: none" alt="{datatype: 'integer', maxLength: 100, thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['num_cuenta']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['num_cuenta']['symbol_fmt']; ?>, allowNegative: false, onlyNegative: false, negativePos: <?php echo (4 == $this->field_config['num_cuenta']['format_neg'] ? "'suffix'" : "'prefix'") ?>, enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" >
<?php
$aRecData['num_cuenta'] = $this->num_cuenta;
$aLookup = array();
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_egreso_mob']['Lookup_num_cuenta']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_egreso_mob']['Lookup_num_cuenta'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_egreso_mob']['Lookup_num_cuenta']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_egreso_mob']['Lookup_num_cuenta'] = array(); 
    }

   $old_value_fecha = $this->fecha;
   $old_value_fecha_hora = $this->fecha_hora;
   $old_value_num_cheque = $this->num_cheque;
   $old_value_novedad_nom = $this->novedad_nom;
   $old_value_tercero = $this->tercero;
   $old_value_num_cuenta = $this->num_cuenta;
   $old_value_movimiento = $this->movimiento;
   $old_value_fecha_cheque = $this->fecha_cheque;
   $old_value_valor = $this->valor;
   $old_value_anticipo_pend = $this->anticipo_pend;
   $old_value_anticipo_auto = $this->anticipo_auto;
   $old_value_nota_pen = $this->nota_pen;
   $old_value_nota_auto = $this->nota_auto;
   $old_value_ajuste_neg = $this->ajuste_neg;
   $old_value_ajuste_pos = $this->ajuste_pos;
   $old_value_total_debito = $this->total_debito;
   $old_value_total_credito = $this->total_credito;
   $old_value_tot_retefuente = $this->tot_retefuente;
   $old_value_tot_reteiva = $this->tot_reteiva;
   $old_value_tot_reteica = $this->tot_reteica;
   $old_value_tot_desc = $this->tot_desc;
   $old_value_tot_abono = $this->tot_abono;
   $old_value_tot_gmf = $this->tot_gmf;
   $old_value_dife = $this->dife;
   $old_value_total = $this->total;
   $old_value_tot_saldo = $this->tot_saldo;
   $this->nm_tira_formatacao();
   $this->nm_converte_datas(false);

   $this->nm_clear_val("num_cuenta");

   $unformatted_value_fecha = $this->fecha;
   $unformatted_value_fecha_hora = $this->fecha_hora;
   $unformatted_value_num_cheque = $this->num_cheque;
   $unformatted_value_novedad_nom = $this->novedad_nom;
   $unformatted_value_tercero = $this->tercero;
   $unformatted_value_num_cuenta = $this->num_cuenta;
   $unformatted_value_movimiento = $this->movimiento;
   $unformatted_value_fecha_cheque = $this->fecha_cheque;
   $unformatted_value_valor = $this->valor;
   $unformatted_value_anticipo_pend = $this->anticipo_pend;
   $unformatted_value_anticipo_auto = $this->anticipo_auto;
   $unformatted_value_nota_pen = $this->nota_pen;
   $unformatted_value_nota_auto = $this->nota_auto;
   $unformatted_value_ajuste_neg = $this->ajuste_neg;
   $unformatted_value_ajuste_pos = $this->ajuste_pos;
   $unformatted_value_total_debito = $this->total_debito;
   $unformatted_value_total_credito = $this->total_credito;
   $unformatted_value_tot_retefuente = $this->tot_retefuente;
   $unformatted_value_tot_reteiva = $this->tot_reteiva;
   $unformatted_value_tot_reteica = $this->tot_reteica;
   $unformatted_value_tot_desc = $this->tot_desc;
   $unformatted_value_tot_abono = $this->tot_abono;
   $unformatted_value_tot_gmf = $this->tot_gmf;
   $unformatted_value_dife = $this->dife;
   $unformatted_value_total = $this->total;
   $unformatted_value_tot_saldo = $this->tot_saldo;

   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_sybase))
   {
       $nm_comando = "SELECT id_cuenta, numero_cuenta + '-' + nombre FROM cuentas_bancarias WHERE (activa = 1 and band!=1) AND id_cuenta = " . substr($this->Db->qstr($this->num_cuenta), 1, -1) . " ORDER BY numero_cuenta, nombre";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mysql))
   {
       $nm_comando = "SELECT id_cuenta, concat(numero_cuenta,'-',nombre) FROM cuentas_bancarias WHERE (activa = 1 and band!=1) AND id_cuenta = " . substr($this->Db->qstr($this->num_cuenta), 1, -1) . " ORDER BY numero_cuenta, nombre";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))
   {
       $nm_comando = "SELECT id_cuenta, numero_cuenta&'-'&nombre FROM cuentas_bancarias WHERE (activa = 1 and band!=1) AND id_cuenta = " . substr($this->Db->qstr($this->num_cuenta), 1, -1) . " ORDER BY numero_cuenta, nombre";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_postgres))
   {
       $nm_comando = "SELECT id_cuenta, numero_cuenta||'-'||nombre FROM cuentas_bancarias WHERE (activa = 1 and band!=1) AND id_cuenta = " . substr($this->Db->qstr($this->num_cuenta), 1, -1) . " ORDER BY numero_cuenta, nombre";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
   {
       $nm_comando = "SELECT id_cuenta, numero_cuenta + '-' + nombre FROM cuentas_bancarias WHERE (activa = 1 and band!=1) AND id_cuenta = " . substr($this->Db->qstr($this->num_cuenta), 1, -1) . " ORDER BY numero_cuenta, nombre";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_db2))
   {
       $nm_comando = "SELECT id_cuenta, numero_cuenta||'-'||nombre FROM cuentas_bancarias WHERE (activa = 1 and band!=1) AND id_cuenta = " . substr($this->Db->qstr($this->num_cuenta), 1, -1) . " ORDER BY numero_cuenta, nombre";
   }
   else
   {
       $nm_comando = "SELECT id_cuenta, numero_cuenta||'-'||nombre FROM cuentas_bancarias WHERE (activa = 1 and band!=1) AND id_cuenta = " . substr($this->Db->qstr($this->num_cuenta), 1, -1) . " ORDER BY numero_cuenta, nombre";
   }

   $this->fecha = $old_value_fecha;
   $this->fecha_hora = $old_value_fecha_hora;
   $this->num_cheque = $old_value_num_cheque;
   $this->novedad_nom = $old_value_novedad_nom;
   $this->tercero = $old_value_tercero;
   $this->num_cuenta = $old_value_num_cuenta;
   $this->movimiento = $old_value_movimiento;
   $this->fecha_cheque = $old_value_fecha_cheque;
   $this->valor = $old_value_valor;
   $this->anticipo_pend = $old_value_anticipo_pend;
   $this->anticipo_auto = $old_value_anticipo_auto;
   $this->nota_pen = $old_value_nota_pen;
   $this->nota_auto = $old_value_nota_auto;
   $this->ajuste_neg = $old_value_ajuste_neg;
   $this->ajuste_pos = $old_value_ajuste_pos;
   $this->total_debito = $old_value_total_debito;
   $this->total_credito = $old_value_total_credito;
   $this->tot_retefuente = $old_value_tot_retefuente;
   $this->tot_reteiva = $old_value_tot_reteiva;
   $this->tot_reteica = $old_value_tot_reteica;
   $this->tot_desc = $old_value_tot_desc;
   $this->tot_abono = $old_value_tot_abono;
   $this->tot_gmf = $old_value_tot_gmf;
   $this->dife = $old_value_dife;
   $this->total = $old_value_total;
   $this->tot_saldo = $old_value_tot_saldo;

   if ('' != $this->num_cuenta && '' != $this->num_cuenta && '' != $this->num_cuenta && '' != $this->num_cuenta && '' != $this->num_cuenta && '' != $this->num_cuenta && '' != $this->num_cuenta)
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
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_egreso_mob']['Lookup_num_cuenta'][] = $rs->fields[0];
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
$sAutocompValue = (isset($aLookup[0][$unformatted_value_num_cuenta])) ? $aLookup[0][$unformatted_value_num_cuenta] : '';
$num_cuenta_look = (isset($aLookup[0][$unformatted_value_num_cuenta])) ? $aLookup[0][$unformatted_value_num_cuenta] : '';
?>
<input type="text" id="id_ac_num_cuenta" name="num_cuenta_autocomp" class="scFormObjectOdd sc-ui-autocomp-num_cuenta css_num_cuenta_obj<?php echo $this->classes_100perc_fields['input'] ?>" size="60" value="<?php echo $sAutocompValue; ?>" alt="{datatype: 'integer', maxLength: 100, thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['num_cuenta']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['num_cuenta']['symbol_fmt']; ?>, allowNegative: false, onlyNegative: false, negativePos: <?php echo (4 == $this->field_config['num_cuenta']['format_neg'] ? "'suffix'" : "'prefix'") ?>, enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}"  /></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_num_cuenta_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_num_cuenta_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
   if (!isset($this->nm_new_label['tercero_cuenta']))
   {
       $this->nm_new_label['tercero_cuenta'] = "Cuenta bancaria destino";
   }
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $tercero_cuenta = $this->tercero_cuenta;
   $sStyleHidden_tercero_cuenta = '';
   if (isset($this->nmgp_cmp_hidden['tercero_cuenta']) && $this->nmgp_cmp_hidden['tercero_cuenta'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['tercero_cuenta']);
       $sStyleHidden_tercero_cuenta = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_tercero_cuenta = 'display: none;';
   $sStyleReadInp_tercero_cuenta = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['tercero_cuenta']) && $this->nmgp_cmp_readonly['tercero_cuenta'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['tercero_cuenta']);
       $sStyleReadLab_tercero_cuenta = '';
       $sStyleReadInp_tercero_cuenta = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['tercero_cuenta']) && $this->nmgp_cmp_hidden['tercero_cuenta'] == 'off') { $sc_hidden_yes++; ?>
<input type=hidden name="tercero_cuenta" value="<?php echo $this->form_encode_input($this->tercero_cuenta) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_tercero_cuenta_line" id="hidden_field_data_tercero_cuenta" style="<?php echo $sStyleHidden_tercero_cuenta; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_tercero_cuenta_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_tercero_cuenta_label" style=""><span id="id_label_tercero_cuenta"><?php echo $this->nm_new_label['tercero_cuenta']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["tercero_cuenta"]) &&  $this->nmgp_cmp_readonly["tercero_cuenta"] == "on") { 
 
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_egreso_mob']['Lookup_tercero_cuenta']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_egreso_mob']['Lookup_tercero_cuenta'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_egreso_mob']['Lookup_tercero_cuenta']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_egreso_mob']['Lookup_tercero_cuenta'] = array(); 
}
if ($this->tercero != "")
{ 
   $this->nm_clear_val("tercero");
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_egreso_mob']['Lookup_tercero_cuenta']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_egreso_mob']['Lookup_tercero_cuenta'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_egreso_mob']['Lookup_tercero_cuenta']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_egreso_mob']['Lookup_tercero_cuenta'] = array(); 
    }

   $old_value_fecha = $this->fecha;
   $old_value_fecha_hora = $this->fecha_hora;
   $old_value_num_cheque = $this->num_cheque;
   $old_value_novedad_nom = $this->novedad_nom;
   $old_value_tercero = $this->tercero;
   $old_value_num_cuenta = $this->num_cuenta;
   $old_value_movimiento = $this->movimiento;
   $old_value_fecha_cheque = $this->fecha_cheque;
   $old_value_valor = $this->valor;
   $old_value_anticipo_pend = $this->anticipo_pend;
   $old_value_anticipo_auto = $this->anticipo_auto;
   $old_value_nota_pen = $this->nota_pen;
   $old_value_nota_auto = $this->nota_auto;
   $old_value_ajuste_neg = $this->ajuste_neg;
   $old_value_ajuste_pos = $this->ajuste_pos;
   $old_value_total_debito = $this->total_debito;
   $old_value_total_credito = $this->total_credito;
   $old_value_tot_retefuente = $this->tot_retefuente;
   $old_value_tot_reteiva = $this->tot_reteiva;
   $old_value_tot_reteica = $this->tot_reteica;
   $old_value_tot_desc = $this->tot_desc;
   $old_value_tot_abono = $this->tot_abono;
   $old_value_tot_gmf = $this->tot_gmf;
   $old_value_dife = $this->dife;
   $old_value_total = $this->total;
   $old_value_tot_saldo = $this->tot_saldo;
   $this->nm_tira_formatacao();
   $this->nm_converte_datas(false);


   $unformatted_value_fecha = $this->fecha;
   $unformatted_value_fecha_hora = $this->fecha_hora;
   $unformatted_value_num_cheque = $this->num_cheque;
   $unformatted_value_novedad_nom = $this->novedad_nom;
   $unformatted_value_tercero = $this->tercero;
   $unformatted_value_num_cuenta = $this->num_cuenta;
   $unformatted_value_movimiento = $this->movimiento;
   $unformatted_value_fecha_cheque = $this->fecha_cheque;
   $unformatted_value_valor = $this->valor;
   $unformatted_value_anticipo_pend = $this->anticipo_pend;
   $unformatted_value_anticipo_auto = $this->anticipo_auto;
   $unformatted_value_nota_pen = $this->nota_pen;
   $unformatted_value_nota_auto = $this->nota_auto;
   $unformatted_value_ajuste_neg = $this->ajuste_neg;
   $unformatted_value_ajuste_pos = $this->ajuste_pos;
   $unformatted_value_total_debito = $this->total_debito;
   $unformatted_value_total_credito = $this->total_credito;
   $unformatted_value_tot_retefuente = $this->tot_retefuente;
   $unformatted_value_tot_reteiva = $this->tot_reteiva;
   $unformatted_value_tot_reteica = $this->tot_reteica;
   $unformatted_value_tot_desc = $this->tot_desc;
   $unformatted_value_tot_abono = $this->tot_abono;
   $unformatted_value_tot_gmf = $this->tot_gmf;
   $unformatted_value_dife = $this->dife;
   $unformatted_value_total = $this->total;
   $unformatted_value_tot_saldo = $this->tot_saldo;

   $nm_comando = "SELECT CBP.id_cuenta, CONCAT(IF(CBP.tipo_cuenta=1,\"CTA AHORROS.\", \"CTA. CRRTE.\"),' - ',CBP.numero_cuenta,' ',COALESCE((SELECT CDB.nombre_banco FROM codigos_bancos as CDB WHERE CDB.id=CBP.id_banco),\"\")) FROM cuentas_banc_provee as CBP WHERE  CBP.id_provee = (SELECT idtipo FROM terceros WHERE id=$this->tercero)";

   $this->fecha = $old_value_fecha;
   $this->fecha_hora = $old_value_fecha_hora;
   $this->num_cheque = $old_value_num_cheque;
   $this->novedad_nom = $old_value_novedad_nom;
   $this->tercero = $old_value_tercero;
   $this->num_cuenta = $old_value_num_cuenta;
   $this->movimiento = $old_value_movimiento;
   $this->fecha_cheque = $old_value_fecha_cheque;
   $this->valor = $old_value_valor;
   $this->anticipo_pend = $old_value_anticipo_pend;
   $this->anticipo_auto = $old_value_anticipo_auto;
   $this->nota_pen = $old_value_nota_pen;
   $this->nota_auto = $old_value_nota_auto;
   $this->ajuste_neg = $old_value_ajuste_neg;
   $this->ajuste_pos = $old_value_ajuste_pos;
   $this->total_debito = $old_value_total_debito;
   $this->total_credito = $old_value_total_credito;
   $this->tot_retefuente = $old_value_tot_retefuente;
   $this->tot_reteiva = $old_value_tot_reteiva;
   $this->tot_reteica = $old_value_tot_reteica;
   $this->tot_desc = $old_value_tot_desc;
   $this->tot_abono = $old_value_tot_abono;
   $this->tot_gmf = $old_value_tot_gmf;
   $this->dife = $old_value_dife;
   $this->total = $old_value_total;
   $this->tot_saldo = $old_value_tot_saldo;

   $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_comando;
   $_SESSION['scriptcase']['sc_sql_ult_conexao'] = '';
   if ($nm_comando != "" && $rs = $this->Db->Execute($nm_comando))
   {
       while (!$rs->EOF) 
       { 
              $nmgp_def_dados .= $rs->fields[1] . "?#?" ; 
              $nmgp_def_dados .= $rs->fields[0] . "?#?N?@?" ; 
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_egreso_mob']['Lookup_tercero_cuenta'][] = $rs->fields[0];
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
   $tercero_cuenta_look = ""; 
   $todox = str_replace("?#?@?#?", "?#?@ ?#?", trim($nmgp_def_dados)) ; 
   $todo  = explode("?@?", $todox) ; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->tercero_cuenta_1))
          {
              foreach ($this->tercero_cuenta_1 as $tmp_tercero_cuenta)
              {
                  if (trim($tmp_tercero_cuenta) === trim($cadaselect[1])) { $tercero_cuenta_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->tercero_cuenta) === trim($cadaselect[1])) { $tercero_cuenta_look .= $cadaselect[0]; } 
          $x++; 
   }

?>
<input type="hidden" name="tercero_cuenta" value="<?php echo $this->form_encode_input($tercero_cuenta) . "\">" . $tercero_cuenta_look . ""; ?>
<?php } else { ?>
<?php
   $todo = $this->Form_lookup_tercero_cuenta();
   $x = 0 ; 
   $tercero_cuenta_look = ""; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->tercero_cuenta_1))
          {
              foreach ($this->tercero_cuenta_1 as $tmp_tercero_cuenta)
              {
                  if (trim($tmp_tercero_cuenta) === trim($cadaselect[1])) { $tercero_cuenta_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->tercero_cuenta) === trim($cadaselect[1])) { $tercero_cuenta_look .= $cadaselect[0]; } 
          $x++; 
   }
          if (empty($tercero_cuenta_look))
          {
              $tercero_cuenta_look = $this->tercero_cuenta;
          }
   $x = 0; 
   echo "<span id=\"id_read_on_tercero_cuenta\" class=\"css_tercero_cuenta_line\" style=\"" .  $sStyleReadLab_tercero_cuenta . "\">" . $this->form_format_readonly("tercero_cuenta", $this->form_encode_input($tercero_cuenta_look)) . "</span><span id=\"id_read_off_tercero_cuenta\" class=\"css_read_off_tercero_cuenta" . $this->classes_100perc_fields['span_input'] . "\" style=\"white-space: nowrap; " . $sStyleReadInp_tercero_cuenta . "\">";
   echo " <span id=\"idAjaxSelect_tercero_cuenta\" class=\"" . $this->classes_100perc_fields['span_select'] . "\"><select class=\"sc-js-input scFormObjectOdd css_tercero_cuenta_obj" . $this->classes_100perc_fields['input'] . "\" style=\"\" id=\"id_sc_field_tercero_cuenta\" name=\"tercero_cuenta\" size=\"1\" alt=\"{type: 'select', enterTab: false}\">" ; 
   echo "\r" ; 
   $_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_egreso_mob']['Lookup_tercero_cuenta'][] = '0'; 
   echo "  <option value=\"0\">" . str_replace("<", "&lt;"," ") . "</option>" ; 
   while (!empty($todo[$x]) && !$nm_nao_carga) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          echo "  <option value=\"$cadaselect[1]\"" ; 
          if (trim($this->tercero_cuenta) === trim($cadaselect[1])) 
          {
              echo " selected" ; 
          }
          if (strtoupper($cadaselect[2]) == "S") 
          {
              if (empty($this->tercero_cuenta)) 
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
   if (isset($this->Ini->sc_lig_md5["cuentas_banc_prop_add"]) && $this->Ini->sc_lig_md5["cuentas_banc_prop_add"] == "S") {
       $Parms_Lig  = "nm_evt_ret_edit*scindo_ajax_form_bancos_egreso_mob_lkpedt_refresh_tercero_cuenta*scoutnmgp_url_saida*scin*scoutsc_redir_atualiz*scinok*scout";
       $Md5_Lig    = "@SC_par@" . $this->form_encode_input($this->Ini->sc_page) . "@SC_par@form_bancos_egreso_mob@SC_par@" . md5($Parms_Lig);
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_egreso_mob']['Lig_Md5'][md5($Parms_Lig)] = $Parms_Lig;
   } else {
       $Md5_Lig  = "nm_evt_ret_edit*scindo_ajax_form_bancos_egreso_mob_lkpedt_refresh_tercero_cuenta*scoutnmgp_url_saida*scin*scoutsc_redir_atualiz*scinok*scout";
   }
 ?><?php echo nmButtonOutput($this->arr_buttons, "bform_lookuplink", "nm_submit_cap('" . $this->Ini->link_cuentas_banc_prop_add_edit. "', '" . $Md5_Lig . "')", "nm_submit_cap('" . $this->Ini->link_cuentas_banc_prop_add_edit. "', '" . $Md5_Lig . "')", "fldedt_tercero_cuenta", "", "", "", "", "", "", $this->Ini->path_botoes, "", "", "", "", "");?>
<?php    echo "</span>";
?> 
<?php  }?>
<span class="scFormPopupBubble" style="display: inline-block"><span class="scFormPopupTrigger"><?php echo nmButtonOutput($this->arr_buttons, "bfieldhelp", "return false;", "return false;", "", "", "", "", "", "", "", $this->Ini->path_botoes, "", "", "", "", "");?>
</span><table class="scFormPopup"><tbody><?php
if (isset($_SESSION['scriptcase']['reg_conf']['html_dir']) && $_SESSION['scriptcase']['reg_conf']['html_dir'] == " DIR='RTL'") {
?>
<tr><td class="scFormPopupTopRight scFormPopupCorner"></td><td class="scFormPopupTop"></td><td class="scFormPopupTopLeft scFormPopupCorner"></td></tr><tr><td class="scFormPopupRight"></td><td class="scFormPopupContent">Adiciona cuentas bancarias.</td><td class="scFormPopupLeft"></td></tr><tr><td class="scFormPopupBottomRight scFormPopupCorner"></td><td class="scFormPopupBottom"><img src="<?php echo $this->Ini->path_icones . '/' . $this->Ini->Bubble_tail; ?>" /></td><td class="scFormPopupBottomLeft scFormPopupCorner"></td></tr><?php
} else {
?>
<tr><td class="scFormPopupTopLeft scFormPopupCorner"></td><td class="scFormPopupTop"></td><td class="scFormPopupTopRight scFormPopupCorner"></td></tr><tr><td class="scFormPopupLeft"></td><td class="scFormPopupContent">Adiciona cuentas bancarias.</td><td class="scFormPopupRight"></td></tr><tr><td class="scFormPopupBottomLeft scFormPopupCorner"></td><td class="scFormPopupBottom"><img src="<?php echo $this->Ini->path_icones . '/' . $this->Ini->Bubble_tail; ?>" /></td><td class="scFormPopupBottomRight scFormPopupCorner"></td></tr><?php
}
?>
</tbody></table></span></td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_tercero_cuenta_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_tercero_cuenta_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
   if (!isset($this->nm_new_label['credito_tarje_tercero']))
   {
       $this->nm_new_label['credito_tarje_tercero'] = "Crédito ó Tarjeta Tercero";
   }
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $credito_tarje_tercero = $this->credito_tarje_tercero;
   $sStyleHidden_credito_tarje_tercero = '';
   if (isset($this->nmgp_cmp_hidden['credito_tarje_tercero']) && $this->nmgp_cmp_hidden['credito_tarje_tercero'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['credito_tarje_tercero']);
       $sStyleHidden_credito_tarje_tercero = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_credito_tarje_tercero = 'display: none;';
   $sStyleReadInp_credito_tarje_tercero = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['credito_tarje_tercero']) && $this->nmgp_cmp_readonly['credito_tarje_tercero'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['credito_tarje_tercero']);
       $sStyleReadLab_credito_tarje_tercero = '';
       $sStyleReadInp_credito_tarje_tercero = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['credito_tarje_tercero']) && $this->nmgp_cmp_hidden['credito_tarje_tercero'] == 'off') { $sc_hidden_yes++; ?>
<input type=hidden name="credito_tarje_tercero" value="<?php echo $this->form_encode_input($this->credito_tarje_tercero) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_credito_tarje_tercero_line" id="hidden_field_data_credito_tarje_tercero" style="<?php echo $sStyleHidden_credito_tarje_tercero; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_credito_tarje_tercero_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_credito_tarje_tercero_label" style=""><span id="id_label_credito_tarje_tercero"><?php echo $this->nm_new_label['credito_tarje_tercero']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["credito_tarje_tercero"]) &&  $this->nmgp_cmp_readonly["credito_tarje_tercero"] == "on") { 
 
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_egreso_mob']['Lookup_credito_tarje_tercero']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_egreso_mob']['Lookup_credito_tarje_tercero'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_egreso_mob']['Lookup_credito_tarje_tercero']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_egreso_mob']['Lookup_credito_tarje_tercero'] = array(); 
}
if ($this->tercero != "")
{ 
   $this->nm_clear_val("tercero");
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_egreso_mob']['Lookup_credito_tarje_tercero']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_egreso_mob']['Lookup_credito_tarje_tercero'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_egreso_mob']['Lookup_credito_tarje_tercero']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_egreso_mob']['Lookup_credito_tarje_tercero'] = array(); 
    }

   $old_value_fecha = $this->fecha;
   $old_value_fecha_hora = $this->fecha_hora;
   $old_value_num_cheque = $this->num_cheque;
   $old_value_novedad_nom = $this->novedad_nom;
   $old_value_tercero = $this->tercero;
   $old_value_num_cuenta = $this->num_cuenta;
   $old_value_movimiento = $this->movimiento;
   $old_value_fecha_cheque = $this->fecha_cheque;
   $old_value_valor = $this->valor;
   $old_value_anticipo_pend = $this->anticipo_pend;
   $old_value_anticipo_auto = $this->anticipo_auto;
   $old_value_nota_pen = $this->nota_pen;
   $old_value_nota_auto = $this->nota_auto;
   $old_value_ajuste_neg = $this->ajuste_neg;
   $old_value_ajuste_pos = $this->ajuste_pos;
   $old_value_total_debito = $this->total_debito;
   $old_value_total_credito = $this->total_credito;
   $old_value_tot_retefuente = $this->tot_retefuente;
   $old_value_tot_reteiva = $this->tot_reteiva;
   $old_value_tot_reteica = $this->tot_reteica;
   $old_value_tot_desc = $this->tot_desc;
   $old_value_tot_abono = $this->tot_abono;
   $old_value_tot_gmf = $this->tot_gmf;
   $old_value_dife = $this->dife;
   $old_value_total = $this->total;
   $old_value_tot_saldo = $this->tot_saldo;
   $this->nm_tira_formatacao();
   $this->nm_converte_datas(false);


   $unformatted_value_fecha = $this->fecha;
   $unformatted_value_fecha_hora = $this->fecha_hora;
   $unformatted_value_num_cheque = $this->num_cheque;
   $unformatted_value_novedad_nom = $this->novedad_nom;
   $unformatted_value_tercero = $this->tercero;
   $unformatted_value_num_cuenta = $this->num_cuenta;
   $unformatted_value_movimiento = $this->movimiento;
   $unformatted_value_fecha_cheque = $this->fecha_cheque;
   $unformatted_value_valor = $this->valor;
   $unformatted_value_anticipo_pend = $this->anticipo_pend;
   $unformatted_value_anticipo_auto = $this->anticipo_auto;
   $unformatted_value_nota_pen = $this->nota_pen;
   $unformatted_value_nota_auto = $this->nota_auto;
   $unformatted_value_ajuste_neg = $this->ajuste_neg;
   $unformatted_value_ajuste_pos = $this->ajuste_pos;
   $unformatted_value_total_debito = $this->total_debito;
   $unformatted_value_total_credito = $this->total_credito;
   $unformatted_value_tot_retefuente = $this->tot_retefuente;
   $unformatted_value_tot_reteiva = $this->tot_reteiva;
   $unformatted_value_tot_reteica = $this->tot_reteica;
   $unformatted_value_tot_desc = $this->tot_desc;
   $unformatted_value_tot_abono = $this->tot_abono;
   $unformatted_value_tot_gmf = $this->tot_gmf;
   $unformatted_value_dife = $this->dife;
   $unformatted_value_total = $this->total;
   $unformatted_value_tot_saldo = $this->tot_saldo;

   $nm_comando = "SELECT id_cuenta, concat(numero_cuenta,' ',nombre)  FROM cuentas_bancarias  where (tipo_cuenta=3 or tipo_cuenta=4) and banco=(select id from entidad_banco where trim(identificacion) = (select trim(identificacion) from terceros where id=$this->tercero)) ORDER BY id_cuenta";

   $this->fecha = $old_value_fecha;
   $this->fecha_hora = $old_value_fecha_hora;
   $this->num_cheque = $old_value_num_cheque;
   $this->novedad_nom = $old_value_novedad_nom;
   $this->tercero = $old_value_tercero;
   $this->num_cuenta = $old_value_num_cuenta;
   $this->movimiento = $old_value_movimiento;
   $this->fecha_cheque = $old_value_fecha_cheque;
   $this->valor = $old_value_valor;
   $this->anticipo_pend = $old_value_anticipo_pend;
   $this->anticipo_auto = $old_value_anticipo_auto;
   $this->nota_pen = $old_value_nota_pen;
   $this->nota_auto = $old_value_nota_auto;
   $this->ajuste_neg = $old_value_ajuste_neg;
   $this->ajuste_pos = $old_value_ajuste_pos;
   $this->total_debito = $old_value_total_debito;
   $this->total_credito = $old_value_total_credito;
   $this->tot_retefuente = $old_value_tot_retefuente;
   $this->tot_reteiva = $old_value_tot_reteiva;
   $this->tot_reteica = $old_value_tot_reteica;
   $this->tot_desc = $old_value_tot_desc;
   $this->tot_abono = $old_value_tot_abono;
   $this->tot_gmf = $old_value_tot_gmf;
   $this->dife = $old_value_dife;
   $this->total = $old_value_total;
   $this->tot_saldo = $old_value_tot_saldo;

   $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_comando;
   $_SESSION['scriptcase']['sc_sql_ult_conexao'] = '';
   if ($nm_comando != "" && $rs = $this->Db->Execute($nm_comando))
   {
       while (!$rs->EOF) 
       { 
              $nmgp_def_dados .= $rs->fields[1] . "?#?" ; 
              $nmgp_def_dados .= $rs->fields[0] . "?#?N?@?" ; 
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_egreso_mob']['Lookup_credito_tarje_tercero'][] = $rs->fields[0];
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
   $credito_tarje_tercero_look = ""; 
   $todox = str_replace("?#?@?#?", "?#?@ ?#?", trim($nmgp_def_dados)) ; 
   $todo  = explode("?@?", $todox) ; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->credito_tarje_tercero_1))
          {
              foreach ($this->credito_tarje_tercero_1 as $tmp_credito_tarje_tercero)
              {
                  if (trim($tmp_credito_tarje_tercero) === trim($cadaselect[1])) { $credito_tarje_tercero_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->credito_tarje_tercero) === trim($cadaselect[1])) { $credito_tarje_tercero_look .= $cadaselect[0]; } 
          $x++; 
   }

?>
<input type="hidden" name="credito_tarje_tercero" value="<?php echo $this->form_encode_input($credito_tarje_tercero) . "\">" . $credito_tarje_tercero_look . ""; ?>
<?php } else { ?>
<?php
   $todo = $this->Form_lookup_credito_tarje_tercero();
   $x = 0 ; 
   $credito_tarje_tercero_look = ""; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->credito_tarje_tercero_1))
          {
              foreach ($this->credito_tarje_tercero_1 as $tmp_credito_tarje_tercero)
              {
                  if (trim($tmp_credito_tarje_tercero) === trim($cadaselect[1])) { $credito_tarje_tercero_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->credito_tarje_tercero) === trim($cadaselect[1])) { $credito_tarje_tercero_look .= $cadaselect[0]; } 
          $x++; 
   }
          if (empty($credito_tarje_tercero_look))
          {
              $credito_tarje_tercero_look = $this->credito_tarje_tercero;
          }
   $x = 0; 
   echo "<span id=\"id_read_on_credito_tarje_tercero\" class=\"css_credito_tarje_tercero_line\" style=\"" .  $sStyleReadLab_credito_tarje_tercero . "\">" . $this->form_format_readonly("credito_tarje_tercero", $this->form_encode_input($credito_tarje_tercero_look)) . "</span><span id=\"id_read_off_credito_tarje_tercero\" class=\"css_read_off_credito_tarje_tercero" . $this->classes_100perc_fields['span_input'] . "\" style=\"white-space: nowrap; " . $sStyleReadInp_credito_tarje_tercero . "\">";
   echo " <span id=\"idAjaxSelect_credito_tarje_tercero\" class=\"" . $this->classes_100perc_fields['span_select'] . "\"><select class=\"sc-js-input scFormObjectOdd css_credito_tarje_tercero_obj" . $this->classes_100perc_fields['input'] . "\" style=\"\" id=\"id_sc_field_credito_tarje_tercero\" name=\"credito_tarje_tercero\" size=\"1\" alt=\"{type: 'select', enterTab: false}\">" ; 
   echo "\r" ; 
   $_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_egreso_mob']['Lookup_credito_tarje_tercero'][] = '0'; 
   echo "  <option value=\"0\">" . str_replace("<", "&lt;"," ") . "</option>" ; 
   while (!empty($todo[$x]) && !$nm_nao_carga) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          echo "  <option value=\"$cadaselect[1]\"" ; 
          if (trim($this->credito_tarje_tercero) === trim($cadaselect[1])) 
          {
              echo " selected" ; 
          }
          if (strtoupper($cadaselect[2]) == "S") 
          {
              if (empty($this->credito_tarje_tercero)) 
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
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_credito_tarje_tercero_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_credito_tarje_tercero_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
   if (!isset($this->nm_new_label['centro_costo']))
   {
       $this->nm_new_label['centro_costo'] = "Sede";
   }
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $centro_costo = $this->centro_costo;
   if (!isset($this->nmgp_cmp_hidden['centro_costo']))
   {
       $this->nmgp_cmp_hidden['centro_costo'] = 'off';
   }
   $sStyleHidden_centro_costo = '';
   if (isset($this->nmgp_cmp_hidden['centro_costo']) && $this->nmgp_cmp_hidden['centro_costo'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['centro_costo']);
       $sStyleHidden_centro_costo = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_centro_costo = 'display: none;';
   $sStyleReadInp_centro_costo = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['centro_costo']) && $this->nmgp_cmp_readonly['centro_costo'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['centro_costo']);
       $sStyleReadLab_centro_costo = '';
       $sStyleReadInp_centro_costo = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['centro_costo']) && $this->nmgp_cmp_hidden['centro_costo'] == 'off') { $sc_hidden_yes++; ?>
<input type=hidden name="centro_costo" value="<?php echo $this->form_encode_input($this->centro_costo) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_centro_costo_line" id="hidden_field_data_centro_costo" style="<?php echo $sStyleHidden_centro_costo; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_centro_costo_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_centro_costo_label" style=""><span id="id_label_centro_costo"><?php echo $this->nm_new_label['centro_costo']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["centro_costo"]) &&  $this->nmgp_cmp_readonly["centro_costo"] == "on") { 
 
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_egreso_mob']['Lookup_centro_costo']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_egreso_mob']['Lookup_centro_costo'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_egreso_mob']['Lookup_centro_costo']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_egreso_mob']['Lookup_centro_costo'] = array(); 
}
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_egreso_mob']['Lookup_centro_costo']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_egreso_mob']['Lookup_centro_costo'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_egreso_mob']['Lookup_centro_costo']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_egreso_mob']['Lookup_centro_costo'] = array(); 
    }

   $old_value_fecha = $this->fecha;
   $old_value_fecha_hora = $this->fecha_hora;
   $old_value_num_cheque = $this->num_cheque;
   $old_value_novedad_nom = $this->novedad_nom;
   $old_value_tercero = $this->tercero;
   $old_value_num_cuenta = $this->num_cuenta;
   $old_value_movimiento = $this->movimiento;
   $old_value_fecha_cheque = $this->fecha_cheque;
   $old_value_valor = $this->valor;
   $old_value_anticipo_pend = $this->anticipo_pend;
   $old_value_anticipo_auto = $this->anticipo_auto;
   $old_value_nota_pen = $this->nota_pen;
   $old_value_nota_auto = $this->nota_auto;
   $old_value_ajuste_neg = $this->ajuste_neg;
   $old_value_ajuste_pos = $this->ajuste_pos;
   $old_value_total_debito = $this->total_debito;
   $old_value_total_credito = $this->total_credito;
   $old_value_tot_retefuente = $this->tot_retefuente;
   $old_value_tot_reteiva = $this->tot_reteiva;
   $old_value_tot_reteica = $this->tot_reteica;
   $old_value_tot_desc = $this->tot_desc;
   $old_value_tot_abono = $this->tot_abono;
   $old_value_tot_gmf = $this->tot_gmf;
   $old_value_dife = $this->dife;
   $old_value_total = $this->total;
   $old_value_tot_saldo = $this->tot_saldo;
   $this->nm_tira_formatacao();
   $this->nm_converte_datas(false);


   $unformatted_value_fecha = $this->fecha;
   $unformatted_value_fecha_hora = $this->fecha_hora;
   $unformatted_value_num_cheque = $this->num_cheque;
   $unformatted_value_novedad_nom = $this->novedad_nom;
   $unformatted_value_tercero = $this->tercero;
   $unformatted_value_num_cuenta = $this->num_cuenta;
   $unformatted_value_movimiento = $this->movimiento;
   $unformatted_value_fecha_cheque = $this->fecha_cheque;
   $unformatted_value_valor = $this->valor;
   $unformatted_value_anticipo_pend = $this->anticipo_pend;
   $unformatted_value_anticipo_auto = $this->anticipo_auto;
   $unformatted_value_nota_pen = $this->nota_pen;
   $unformatted_value_nota_auto = $this->nota_auto;
   $unformatted_value_ajuste_neg = $this->ajuste_neg;
   $unformatted_value_ajuste_pos = $this->ajuste_pos;
   $unformatted_value_total_debito = $this->total_debito;
   $unformatted_value_total_credito = $this->total_credito;
   $unformatted_value_tot_retefuente = $this->tot_retefuente;
   $unformatted_value_tot_reteiva = $this->tot_reteiva;
   $unformatted_value_tot_reteica = $this->tot_reteica;
   $unformatted_value_tot_desc = $this->tot_desc;
   $unformatted_value_tot_abono = $this->tot_abono;
   $unformatted_value_tot_gmf = $this->tot_gmf;
   $unformatted_value_dife = $this->dife;
   $unformatted_value_total = $this->total;
   $unformatted_value_tot_saldo = $this->tot_saldo;

   $excedente_anti_val_str = "";
   if (!empty($this->excedente_anti))
   {
       if (is_array($this->excedente_anti))
       {
           $Tmp_array = $this->excedente_anti;
       }
       else
       {
           $Tmp_array = explode(";", $this->excedente_anti);
       }
       $excedente_anti_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $excedente_anti_val_str)
          {
             $excedente_anti_val_str .= ", ";
          }
          $excedente_anti_val_str .= $Tmp_val_cmp;
       }
   }
   $nm_comando = "SELECT codigoempresa, razonsocial  FROM centrocostos  ORDER BY razonsocial";

   $this->fecha = $old_value_fecha;
   $this->fecha_hora = $old_value_fecha_hora;
   $this->num_cheque = $old_value_num_cheque;
   $this->novedad_nom = $old_value_novedad_nom;
   $this->tercero = $old_value_tercero;
   $this->num_cuenta = $old_value_num_cuenta;
   $this->movimiento = $old_value_movimiento;
   $this->fecha_cheque = $old_value_fecha_cheque;
   $this->valor = $old_value_valor;
   $this->anticipo_pend = $old_value_anticipo_pend;
   $this->anticipo_auto = $old_value_anticipo_auto;
   $this->nota_pen = $old_value_nota_pen;
   $this->nota_auto = $old_value_nota_auto;
   $this->ajuste_neg = $old_value_ajuste_neg;
   $this->ajuste_pos = $old_value_ajuste_pos;
   $this->total_debito = $old_value_total_debito;
   $this->total_credito = $old_value_total_credito;
   $this->tot_retefuente = $old_value_tot_retefuente;
   $this->tot_reteiva = $old_value_tot_reteiva;
   $this->tot_reteica = $old_value_tot_reteica;
   $this->tot_desc = $old_value_tot_desc;
   $this->tot_abono = $old_value_tot_abono;
   $this->tot_gmf = $old_value_tot_gmf;
   $this->dife = $old_value_dife;
   $this->total = $old_value_total;
   $this->tot_saldo = $old_value_tot_saldo;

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
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_egreso_mob']['Lookup_centro_costo'][] = $rs->fields[0];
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
   $centro_costo_look = ""; 
   $todox = str_replace("?#?@?#?", "?#?@ ?#?", trim($nmgp_def_dados)) ; 
   $todo  = explode("?@?", $todox) ; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->centro_costo_1))
          {
              foreach ($this->centro_costo_1 as $tmp_centro_costo)
              {
                  if (trim($tmp_centro_costo) === trim($cadaselect[1])) { $centro_costo_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->centro_costo) === trim($cadaselect[1])) { $centro_costo_look .= $cadaselect[0]; } 
          $x++; 
   }

?>
<input type="hidden" name="centro_costo" value="<?php echo $this->form_encode_input($centro_costo) . "\">" . $centro_costo_look . ""; ?>
<?php } else { ?>
<?php
   $todo = $this->Form_lookup_centro_costo();
   $x = 0 ; 
   $centro_costo_look = ""; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->centro_costo_1))
          {
              foreach ($this->centro_costo_1 as $tmp_centro_costo)
              {
                  if (trim($tmp_centro_costo) === trim($cadaselect[1])) { $centro_costo_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->centro_costo) === trim($cadaselect[1])) { $centro_costo_look .= $cadaselect[0]; } 
          $x++; 
   }
          if (empty($centro_costo_look))
          {
              $centro_costo_look = $this->centro_costo;
          }
   $x = 0; 
   echo "<span id=\"id_read_on_centro_costo\" class=\"css_centro_costo_line\" style=\"" .  $sStyleReadLab_centro_costo . "\">" . $this->form_format_readonly("centro_costo", $this->form_encode_input($centro_costo_look)) . "</span><span id=\"id_read_off_centro_costo\" class=\"css_read_off_centro_costo" . $this->classes_100perc_fields['span_input'] . "\" style=\"white-space: nowrap; " . $sStyleReadInp_centro_costo . "\">";
   echo " <span id=\"idAjaxSelect_centro_costo\" class=\"" . $this->classes_100perc_fields['span_select'] . "\"><select class=\"sc-js-input scFormObjectOdd css_centro_costo_obj" . $this->classes_100perc_fields['input'] . "\" style=\"\" id=\"id_sc_field_centro_costo\" name=\"centro_costo\" size=\"1\" alt=\"{type: 'select', enterTab: false}\">" ; 
   echo "\r" ; 
   $_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_egreso_mob']['Lookup_centro_costo'][] = ''; 
   echo "  <option value=\"\">" . str_replace("<", "&lt;"," ") . "</option>" ; 
   while (!empty($todo[$x]) && !$nm_nao_carga) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          echo "  <option value=\"$cadaselect[1]\"" ; 
          if (trim($this->centro_costo) === trim($cadaselect[1])) 
          {
              echo " selected" ; 
          }
          if (strtoupper($cadaselect[2]) == "S") 
          {
              if (empty($this->centro_costo)) 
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
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_centro_costo_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_centro_costo_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['movimiento']))
    {
        $this->nm_new_label['movimiento'] = "Movimiento";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $movimiento = $this->movimiento;
   if (!isset($this->nmgp_cmp_hidden['movimiento']))
   {
       $this->nmgp_cmp_hidden['movimiento'] = 'off';
   }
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

    <TD class="scFormDataOdd css_movimiento_line" id="hidden_field_data_movimiento" style="<?php echo $sStyleHidden_movimiento; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_movimiento_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_movimiento_label" style=""><span id="id_label_movimiento"><?php echo $this->nm_new_label['movimiento']; ?></span><?php if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_egreso_mob']['php_cmp_required']['movimiento']) || $_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_egreso_mob']['php_cmp_required']['movimiento'] == "on") { ?> <span class="scFormRequiredOdd">*</span> <?php }?></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["movimiento"]) &&  $this->nmgp_cmp_readonly["movimiento"] == "on") { 

 ?>
<input type="hidden" name="movimiento" value="<?php echo $this->form_encode_input($movimiento) . "\">" . $movimiento . ""; ?>
<?php } else { ?>
<span id="id_read_on_movimiento" class="sc-ui-readonly-movimiento css_movimiento_line" style="<?php echo $sStyleReadLab_movimiento; ?>"><?php echo $this->form_format_readonly("movimiento", $this->form_encode_input($this->movimiento)); ?></span><span id="id_read_off_movimiento" class="css_read_off_movimiento<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_movimiento; ?>">
 <input class="sc-js-input scFormObjectOdd css_movimiento_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_movimiento" type=text name="movimiento" value="<?php echo $this->form_encode_input($movimiento) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=11"; } ?> alt="{datatype: 'integer', maxLength: 11, thousandsSep: '', thousandsFormat: <?php echo $this->field_config['movimiento']['symbol_fmt']; ?>, allowNegative: false, onlyNegative: false, negativePos: <?php echo (4 == $this->field_config['movimiento']['format_neg'] ? "'suffix'" : "'prefix'") ?>, alignment: 'left', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_movimiento_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_movimiento_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 






<?php $sStyleHidden_movimiento_dumb = ('' == $sStyleHidden_movimiento) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_movimiento_dumb" style="<?php echo $sStyleHidden_movimiento_dumb; ?>"></TD>
   </tr>
<?php $sc_hidden_no = 1; ?>
</TABLE></div><!-- bloco_f -->
   </td>
   </tr></table>
   <a name="bloco_2"></a>
   <table width="100%" height="100%" cellpadding="0" cellspacing=0><tr valign="top"><td width="100%" height="">
<div id="div_hidden_bloco_2"><!-- bloco_c -->
<TABLE align="center" id="hidden_bloco_2" class="scFormTable<?php echo $this->classes_100perc_fields['table'] ?>" width="100%" style="height: 100%; border-width: 3px; border-style: inset; border-collapse: inherit;">   <tr>


    <TD colspan="1" height="20" class="scFormBlock">
     <TABLE style="padding: 0px; spacing: 0px; border-width: 0px;" width="100%" height="100%">
      <TR>
       <TD align="" valign="" class="scFormBlockFont">Información de pago</TD>
       
      </TR>
     </TABLE>
    </TD>




   </tr>
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['es_cheque']))
    {
        $this->nm_new_label['es_cheque'] = "Medio";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $es_cheque = $this->es_cheque;
   $sStyleHidden_es_cheque = '';
   if (isset($this->nmgp_cmp_hidden['es_cheque']) && $this->nmgp_cmp_hidden['es_cheque'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['es_cheque']);
       $sStyleHidden_es_cheque = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_es_cheque = 'display: none;';
   $sStyleReadInp_es_cheque = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['es_cheque']) && $this->nmgp_cmp_readonly['es_cheque'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['es_cheque']);
       $sStyleReadLab_es_cheque = '';
       $sStyleReadInp_es_cheque = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['es_cheque']) && $this->nmgp_cmp_hidden['es_cheque'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="es_cheque" value="<?php echo $this->form_encode_input($es_cheque) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_es_cheque_line" id="hidden_field_data_es_cheque" style="<?php echo $sStyleHidden_es_cheque; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_es_cheque_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_es_cheque_label" style=""><span id="id_label_es_cheque"><?php echo $this->nm_new_label['es_cheque']; ?></span><?php if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_egreso_mob']['php_cmp_required']['es_cheque']) || $_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_egreso_mob']['php_cmp_required']['es_cheque'] == "on") { ?> <span class="scFormRequiredOdd">*</span> <?php }?></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["es_cheque"]) &&  $this->nmgp_cmp_readonly["es_cheque"] == "on") { 

 if ("1" == $this->es_cheque) { $es_cheque_look = "Trans. Electrónica";} 
 if ("2" == $this->es_cheque) { $es_cheque_look = "Cheque";} 
 if ("5" == $this->es_cheque) { $es_cheque_look = "Efectivo directo";} 
 if ("4" == $this->es_cheque) { $es_cheque_look = "Canales Financieros";} 
 if ("3" == $this->es_cheque) { $es_cheque_look = "Otro";} 
?>
<input type="hidden" name="es_cheque" value="<?php echo $this->form_encode_input($es_cheque) . "\">" . $es_cheque_look . ""; ?>
<?php } else { ?>

<?php

 if ("1" == $this->es_cheque) { $es_cheque_look = "Trans. Electrónica";} 
 if ("2" == $this->es_cheque) { $es_cheque_look = "Cheque";} 
 if ("5" == $this->es_cheque) { $es_cheque_look = "Efectivo directo";} 
 if ("4" == $this->es_cheque) { $es_cheque_look = "Canales Financieros";} 
 if ("3" == $this->es_cheque) { $es_cheque_look = "Otro";} 
?>
<span id="id_read_on_es_cheque"  class="css_es_cheque_line" style="<?php echo $sStyleReadLab_es_cheque; ?>"><?php echo $this->form_format_readonly("es_cheque", $this->form_encode_input($es_cheque_look)); ?></span><span id="id_read_off_es_cheque" class="css_read_off_es_cheque css_es_cheque_line" style="<?php echo $sStyleReadInp_es_cheque; ?>"><div id="idAjaxRadio_es_cheque" style="display: inline-block"  class="css_es_cheque_line">
<TABLE cellspacing=0 cellpadding=0 border=0><TR>
  <TD class="scFormDataFontOdd css_es_cheque_line"><?php $tempOptionId = "id-opt-es_cheque" . $sc_seq_vert . "-1"; ?>
    <input id="<?php echo $tempOptionId ?>"  class="sc-ui-radio-es_cheque sc-ui-radio-es_cheque" type=radio name="es_cheque" value="1"
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_egreso_mob']['Lookup_es_cheque'][] = '1'; ?>
<?php  if ("1" == $this->es_cheque)  { echo " checked" ;} ?>  onClick="do_ajax_form_bancos_egreso_mob_event_es_cheque_onclick();" ><label for="<?php echo $tempOptionId ?>">Trans. Electrónica</label></TD>
  <TD class="scFormDataFontOdd css_es_cheque_line"><?php $tempOptionId = "id-opt-es_cheque" . $sc_seq_vert . "-2"; ?>
    <input id="<?php echo $tempOptionId ?>"  class="sc-ui-radio-es_cheque sc-ui-radio-es_cheque" type=radio name="es_cheque" value="2"
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_egreso_mob']['Lookup_es_cheque'][] = '2'; ?>
<?php  if ("2" == $this->es_cheque)  { echo " checked" ;} ?>  onClick="do_ajax_form_bancos_egreso_mob_event_es_cheque_onclick();" ><label for="<?php echo $tempOptionId ?>">Cheque</label></TD>
  <TD class="scFormDataFontOdd css_es_cheque_line"><?php $tempOptionId = "id-opt-es_cheque" . $sc_seq_vert . "-3"; ?>
    <input id="<?php echo $tempOptionId ?>"  class="sc-ui-radio-es_cheque sc-ui-radio-es_cheque" type=radio name="es_cheque" value="5"
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_egreso_mob']['Lookup_es_cheque'][] = '5'; ?>
<?php  if ("5" == $this->es_cheque)  { echo " checked" ;} ?>  onClick="do_ajax_form_bancos_egreso_mob_event_es_cheque_onclick();" ><label for="<?php echo $tempOptionId ?>">Efectivo directo</label></TD>
</TR>
<TR>
  <TD class="scFormDataFontOdd css_es_cheque_line"><?php $tempOptionId = "id-opt-es_cheque" . $sc_seq_vert . "-4"; ?>
    <input id="<?php echo $tempOptionId ?>"  class="sc-ui-radio-es_cheque sc-ui-radio-es_cheque" type=radio name="es_cheque" value="4"
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_egreso_mob']['Lookup_es_cheque'][] = '4'; ?>
<?php  if ("4" == $this->es_cheque)  { echo " checked" ;} ?>  onClick="do_ajax_form_bancos_egreso_mob_event_es_cheque_onclick();" ><label for="<?php echo $tempOptionId ?>">Canales Financieros</label></TD>
  <TD class="scFormDataFontOdd css_es_cheque_line"><?php $tempOptionId = "id-opt-es_cheque" . $sc_seq_vert . "-5"; ?>
    <input id="<?php echo $tempOptionId ?>"  class="sc-ui-radio-es_cheque sc-ui-radio-es_cheque" type=radio name="es_cheque" value="3"
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_egreso_mob']['Lookup_es_cheque'][] = '3'; ?>
<?php  if ("3" == $this->es_cheque)  { echo " checked" ;} ?>  onClick="do_ajax_form_bancos_egreso_mob_event_es_cheque_onclick();" ><label for="<?php echo $tempOptionId ?>">Otro</label></TD>
</TR></TABLE>
</div>
</span><?php  }?>
<span class="scFormPopupBubble" style="display: inline-block"><span class="scFormPopupTrigger"><?php echo nmButtonOutput($this->arr_buttons, "bfieldhelp", "return false;", "return false;", "", "", "", "", "", "", "", $this->Ini->path_botoes, "", "", "", "", "");?>
</span><table class="scFormPopup"><tbody><?php
if (isset($_SESSION['scriptcase']['reg_conf']['html_dir']) && $_SESSION['scriptcase']['reg_conf']['html_dir'] == " DIR='RTL'") {
?>
<tr><td class="scFormPopupTopRight scFormPopupCorner"></td><td class="scFormPopupTop"></td><td class="scFormPopupTopLeft scFormPopupCorner"></td></tr><tr><td class="scFormPopupRight"></td><td class="scFormPopupContent">Efectivo directo: Pago que se realiza directamente con efectivo al tercero.<br />
<br />
Canales Financieros : Pago que se realiza a través de canales financieros Ejm. Consignación, giro electrónico, corresponsales bancarias, etc. <br />
  </td><td class="scFormPopupLeft"></td></tr><tr><td class="scFormPopupBottomRight scFormPopupCorner"></td><td class="scFormPopupBottom"><img src="<?php echo $this->Ini->path_icones . '/' . $this->Ini->Bubble_tail; ?>" /></td><td class="scFormPopupBottomLeft scFormPopupCorner"></td></tr><?php
} else {
?>
<tr><td class="scFormPopupTopLeft scFormPopupCorner"></td><td class="scFormPopupTop"></td><td class="scFormPopupTopRight scFormPopupCorner"></td></tr><tr><td class="scFormPopupLeft"></td><td class="scFormPopupContent">Efectivo directo: Pago que se realiza directamente con efectivo al tercero.<br />
<br />
Canales Financieros : Pago que se realiza a través de canales financieros Ejm. Consignación, giro electrónico, corresponsales bancarias, etc. <br />
  </td><td class="scFormPopupRight"></td></tr><tr><td class="scFormPopupBottomLeft scFormPopupCorner"></td><td class="scFormPopupBottom"><img src="<?php echo $this->Ini->path_icones . '/' . $this->Ini->Bubble_tail; ?>" /></td><td class="scFormPopupBottomRight scFormPopupCorner"></td></tr><?php
}
?>
</tbody></table></span></td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_es_cheque_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_es_cheque_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['fecha_cheque']))
    {
        $this->nm_new_label['fecha_cheque'] = "Fecha de pago";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $fecha_cheque = $this->fecha_cheque;
   $sStyleHidden_fecha_cheque = '';
   if (isset($this->nmgp_cmp_hidden['fecha_cheque']) && $this->nmgp_cmp_hidden['fecha_cheque'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['fecha_cheque']);
       $sStyleHidden_fecha_cheque = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_fecha_cheque = 'display: none;';
   $sStyleReadInp_fecha_cheque = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['fecha_cheque']) && $this->nmgp_cmp_readonly['fecha_cheque'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['fecha_cheque']);
       $sStyleReadLab_fecha_cheque = '';
       $sStyleReadInp_fecha_cheque = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['fecha_cheque']) && $this->nmgp_cmp_hidden['fecha_cheque'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="fecha_cheque" value="<?php echo $this->form_encode_input($fecha_cheque) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_fecha_cheque_line" id="hidden_field_data_fecha_cheque" style="<?php echo $sStyleHidden_fecha_cheque; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_fecha_cheque_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_fecha_cheque_label" style=""><span id="id_label_fecha_cheque"><?php echo $this->nm_new_label['fecha_cheque']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["fecha_cheque"]) &&  $this->nmgp_cmp_readonly["fecha_cheque"] == "on") { 

 ?>
<input type="hidden" name="fecha_cheque" value="<?php echo $this->form_encode_input($fecha_cheque) . "\">" . $fecha_cheque . ""; ?>
<?php } else { ?>
<span id="id_read_on_fecha_cheque" class="sc-ui-readonly-fecha_cheque css_fecha_cheque_line" style="<?php echo $sStyleReadLab_fecha_cheque; ?>"><?php echo $this->form_format_readonly("fecha_cheque", $this->form_encode_input($fecha_cheque)); ?></span><span id="id_read_off_fecha_cheque" class="css_read_off_fecha_cheque<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_fecha_cheque; ?>"><?php
$tmp_form_data = $this->field_config['fecha_cheque']['date_format'];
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

 <input class="sc-js-input scFormObjectOdd css_fecha_cheque_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_fecha_cheque" type=text name="fecha_cheque" value="<?php echo $this->form_encode_input($fecha_cheque) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=10"; } ?> alt="{datatype: 'date', dateSep: '<?php echo $this->field_config['fecha_cheque']['date_sep']; ?>', dateFormat: '<?php echo $this->field_config['fecha_cheque']['date_format']; ?>', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span>
</span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_fecha_cheque_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_fecha_cheque_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['valor']))
    {
        $this->nm_new_label['valor'] = "Valor a pagar";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $valor = $this->valor;
   $sStyleHidden_valor = '';
   if (isset($this->nmgp_cmp_hidden['valor']) && $this->nmgp_cmp_hidden['valor'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['valor']);
       $sStyleHidden_valor = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_valor = 'display: none;';
   $sStyleReadInp_valor = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['valor']) && $this->nmgp_cmp_readonly['valor'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['valor']);
       $sStyleReadLab_valor = '';
       $sStyleReadInp_valor = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['valor']) && $this->nmgp_cmp_hidden['valor'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="valor" value="<?php echo $this->form_encode_input($valor) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_valor_line" id="hidden_field_data_valor" style="<?php echo $sStyleHidden_valor; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_valor_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_valor_label" style=""><span id="id_label_valor"><?php echo $this->nm_new_label['valor']; ?></span><?php if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_egreso_mob']['php_cmp_required']['valor']) || $_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_egreso_mob']['php_cmp_required']['valor'] == "on") { ?> <span class="scFormRequiredOdd">*</span> <?php }?></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["valor"]) &&  $this->nmgp_cmp_readonly["valor"] == "on") { 

 ?>
<input type="hidden" name="valor" value="<?php echo $this->form_encode_input($valor) . "\">" . $valor . ""; ?>
<?php } else { ?>
<span id="id_read_on_valor" class="sc-ui-readonly-valor css_valor_line" style="<?php echo $sStyleReadLab_valor; ?>"><?php echo $this->form_format_readonly("valor", $this->form_encode_input($this->valor)); ?></span><span id="id_read_off_valor" class="css_read_off_valor<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_valor; ?>">
 <input class="sc-js-input scFormObjectOdd css_valor_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_valor" type=text name="valor" value="<?php echo $this->form_encode_input($valor) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=20"; } ?> alt="{datatype: 'currency', currencySymbol: '<?php echo $this->field_config['valor']['symbol_mon']; ?>', currencyPosition: '<?php echo ((1 == $this->field_config['valor']['format_pos'] || 3 == $this->field_config['valor']['format_pos']) ? 'left' : 'right'); ?>', maxLength: 20, precision: 2, decimalSep: '<?php echo str_replace("'", "\'", $this->field_config['valor']['symbol_dec']); ?>', thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['valor']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['valor']['symbol_fmt']; ?>, manualDecimals: true, allowNegative: false, onlyNegative: false, negativePos: <?php echo (4 == $this->field_config['valor']['format_neg'] ? "'suffix'" : "'prefix'") ?>, enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_valor_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_valor_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
   if (!isset($this->nm_new_label['excedente_anti']))
   {
       $this->nm_new_label['excedente_anti'] = "Excedente Anticipo ?";
   }
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $excedente_anti = $this->excedente_anti;
   $sStyleHidden_excedente_anti = '';
   if (isset($this->nmgp_cmp_hidden['excedente_anti']) && $this->nmgp_cmp_hidden['excedente_anti'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['excedente_anti']);
       $sStyleHidden_excedente_anti = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_excedente_anti = 'display: none;';
   $sStyleReadInp_excedente_anti = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['excedente_anti']) && $this->nmgp_cmp_readonly['excedente_anti'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['excedente_anti']);
       $sStyleReadLab_excedente_anti = '';
       $sStyleReadInp_excedente_anti = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['excedente_anti']) && $this->nmgp_cmp_hidden['excedente_anti'] == 'off') { $sc_hidden_yes++; ?>
<input type=hidden name="excedente_anti" value="<?php echo $this->form_encode_input($this->excedente_anti) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>
<?php 
  if ($this->nmgp_opcao != "recarga") 
  {
      $this->excedente_anti_1 = explode(";", trim($this->excedente_anti));
  } 
  else
  {
      if (empty($this->excedente_anti))
      {
          $this->excedente_anti_1= array(); 
          $this->excedente_anti= "";
      } 
      else
      {
          $this->excedente_anti_1= $this->excedente_anti; 
          $this->excedente_anti= ""; 
          foreach ($this->excedente_anti_1 as $cada_excedente_anti)
          {
             if (!empty($excedente_anti))
             {
                 $this->excedente_anti.= ";"; 
             } 
             $this->excedente_anti.= $cada_excedente_anti; 
          } 
      } 
  } 
?> 

    <TD class="scFormDataOdd css_excedente_anti_line" id="hidden_field_data_excedente_anti" style="<?php echo $sStyleHidden_excedente_anti; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_excedente_anti_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_excedente_anti_label" style=""><span id="id_label_excedente_anti"><?php echo $this->nm_new_label['excedente_anti']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["excedente_anti"]) &&  $this->nmgp_cmp_readonly["excedente_anti"] == "on") { 

$excedente_anti_look = "";
 if ($this->excedente_anti == "1") { $excedente_anti_look .= "SI" ;} 
 if (empty($excedente_anti_look)) { $excedente_anti_look = $this->excedente_anti; }
?>
<input type="hidden" name="excedente_anti" value="<?php echo $this->form_encode_input($excedente_anti) . "\">" . $excedente_anti_look . ""; ?>
<?php } else { ?>

<?php

$excedente_anti_look = "";
 if ($this->excedente_anti == "1") { $excedente_anti_look .= "SI" ;} 
 if (empty($excedente_anti_look)) { $excedente_anti_look = $this->excedente_anti; }
?>
<span id="id_read_on_excedente_anti" class="css_excedente_anti_line" style="<?php echo $sStyleReadLab_excedente_anti; ?>"><?php echo $this->form_format_readonly("excedente_anti", $this->form_encode_input($excedente_anti_look)); ?></span><span id="id_read_off_excedente_anti" class="css_read_off_excedente_anti css_excedente_anti_line" style="<?php echo $sStyleReadInp_excedente_anti; ?>"><?php echo "<div id=\"idAjaxCheckbox_excedente_anti\" style=\"display: inline-block\" class=\"css_excedente_anti_line\">\r\n"; ?><TABLE cellspacing=0 cellpadding=0 border=0><TR>
  <TD class="scFormDataFontOdd css_excedente_anti_line"><?php $tempOptionId = "id-opt-excedente_anti" . $sc_seq_vert . "-1"; ?>
 <div class="sc switch">
 <input type=checkbox id="<?php echo $tempOptionId ?>" class="sc-ui-checkbox-excedente_anti sc-ui-checkbox-excedente_anti" name="excedente_anti[]" value="1"
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_egreso_mob']['Lookup_excedente_anti'][] = '1'; ?>
<?php  if (in_array("1", $this->excedente_anti_1))  { echo " checked" ;} ?> onClick="do_ajax_form_bancos_egreso_mob_event_excedente_anti_onclick();" ><span></span>
<label for="<?php echo $tempOptionId ?>">SI</label> </div>
</TD>
</TR></TABLE>
<?php echo "</div>\r\n"; ?></span><?php  }?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_excedente_anti_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_excedente_anti_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['ref_pago']))
    {
        $this->nm_new_label['ref_pago'] = "N° Cheque";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $ref_pago = $this->ref_pago;
   $sStyleHidden_ref_pago = '';
   if (isset($this->nmgp_cmp_hidden['ref_pago']) && $this->nmgp_cmp_hidden['ref_pago'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['ref_pago']);
       $sStyleHidden_ref_pago = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_ref_pago = 'display: none;';
   $sStyleReadInp_ref_pago = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['ref_pago']) && $this->nmgp_cmp_readonly['ref_pago'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['ref_pago']);
       $sStyleReadLab_ref_pago = '';
       $sStyleReadInp_ref_pago = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['ref_pago']) && $this->nmgp_cmp_hidden['ref_pago'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="ref_pago" value="<?php echo $this->form_encode_input($ref_pago) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_ref_pago_line" id="hidden_field_data_ref_pago" style="<?php echo $sStyleHidden_ref_pago; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_ref_pago_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_ref_pago_label" style=""><span id="id_label_ref_pago"><?php echo $this->nm_new_label['ref_pago']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["ref_pago"]) &&  $this->nmgp_cmp_readonly["ref_pago"] == "on") { 

 ?>
<input type="hidden" name="ref_pago" value="<?php echo $this->form_encode_input($ref_pago) . "\">" . $ref_pago . ""; ?>
<?php } else { ?>
<span id="id_read_on_ref_pago" class="sc-ui-readonly-ref_pago css_ref_pago_line" style="<?php echo $sStyleReadLab_ref_pago; ?>"><?php echo $this->form_format_readonly("ref_pago", $this->form_encode_input($this->ref_pago)); ?></span><span id="id_read_off_ref_pago" class="css_read_off_ref_pago<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_ref_pago; ?>">
 <input class="sc-js-input scFormObjectOdd css_ref_pago_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_ref_pago" type=text name="ref_pago" value="<?php echo $this->form_encode_input($ref_pago) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=15"; } ?> maxlength=100 alt="{datatype: 'text', maxLength: 100, allowedChars: '<?php echo $this->allowedCharsCharset("") ?>', lettersCase: '', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_ref_pago_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_ref_pago_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 






<?php $sStyleHidden_ref_pago_dumb = ('' == $sStyleHidden_ref_pago) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_ref_pago_dumb" style="<?php echo $sStyleHidden_ref_pago_dumb; ?>"></TD>
   </tr>
<?php $sc_hidden_no = 1; ?>
</TABLE></div><!-- bloco_f -->
   </td>
   </tr></table>
   <a name="bloco_3"></a>
   <table width="100%" height="100%" cellpadding="0" cellspacing=0><tr valign="top"><td width="100%" height="">
<div id="div_hidden_bloco_3"><!-- bloco_c -->
<TABLE align="center" id="hidden_bloco_3" class="scFormTable<?php echo $this->classes_100perc_fields['table'] ?>" width="100%" style="height: 100%; border-width: 3px; border-style: inset; border-collapse: inherit;">   <tr>


    <TD colspan="1" height="20" class="scFormBlock">
     <TABLE style="padding: 0px; spacing: 0px; border-width: 0px;" width="100%" height="100%">
      <TR>
       <TD align="" valign="" class="scFormBlockFont">Anticipos / Notas</TD>
       
      </TR>
     </TABLE>
    </TD>




   </tr>
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['anticipo_pend']))
    {
        $this->nm_new_label['anticipo_pend'] = "Anticipo Pendiente";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $anticipo_pend = $this->anticipo_pend;
   $sStyleHidden_anticipo_pend = '';
   if (isset($this->nmgp_cmp_hidden['anticipo_pend']) && $this->nmgp_cmp_hidden['anticipo_pend'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['anticipo_pend']);
       $sStyleHidden_anticipo_pend = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_anticipo_pend = 'display: none;';
   $sStyleReadInp_anticipo_pend = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['anticipo_pend']) && $this->nmgp_cmp_readonly['anticipo_pend'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['anticipo_pend']);
       $sStyleReadLab_anticipo_pend = '';
       $sStyleReadInp_anticipo_pend = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['anticipo_pend']) && $this->nmgp_cmp_hidden['anticipo_pend'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="anticipo_pend" value="<?php echo $this->form_encode_input($anticipo_pend) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_anticipo_pend_line" id="hidden_field_data_anticipo_pend" style="<?php echo $sStyleHidden_anticipo_pend; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_anticipo_pend_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_anticipo_pend_label" style=""><span id="id_label_anticipo_pend"><?php echo $this->nm_new_label['anticipo_pend']; ?></span></span><br><input type="hidden" name="anticipo_pend" value="<?php echo $this->form_encode_input($anticipo_pend); ?>"><span id="id_ajax_label_anticipo_pend"><?php echo nl2br($anticipo_pend); ?></span>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_anticipo_pend_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_anticipo_pend_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['anticipo_auto']))
    {
        $this->nm_new_label['anticipo_auto'] = "Anticipo Utilizado";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $anticipo_auto = $this->anticipo_auto;
   $sStyleHidden_anticipo_auto = '';
   if (isset($this->nmgp_cmp_hidden['anticipo_auto']) && $this->nmgp_cmp_hidden['anticipo_auto'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['anticipo_auto']);
       $sStyleHidden_anticipo_auto = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_anticipo_auto = 'display: none;';
   $sStyleReadInp_anticipo_auto = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['anticipo_auto']) && $this->nmgp_cmp_readonly['anticipo_auto'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['anticipo_auto']);
       $sStyleReadLab_anticipo_auto = '';
       $sStyleReadInp_anticipo_auto = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['anticipo_auto']) && $this->nmgp_cmp_hidden['anticipo_auto'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="anticipo_auto" value="<?php echo $this->form_encode_input($anticipo_auto) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_anticipo_auto_line" id="hidden_field_data_anticipo_auto" style="<?php echo $sStyleHidden_anticipo_auto; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_anticipo_auto_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_anticipo_auto_label" style=""><span id="id_label_anticipo_auto"><?php echo $this->nm_new_label['anticipo_auto']; ?></span></span><br><input type="hidden" name="anticipo_auto" value="<?php echo $this->form_encode_input($anticipo_auto); ?>"><span id="id_ajax_label_anticipo_auto"><?php echo nl2br($anticipo_auto); ?></span>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_anticipo_auto_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_anticipo_auto_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['nota_pen']))
    {
        $this->nm_new_label['nota_pen'] = "Nota Cre. Pendiente";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $nota_pen = $this->nota_pen;
   $sStyleHidden_nota_pen = '';
   if (isset($this->nmgp_cmp_hidden['nota_pen']) && $this->nmgp_cmp_hidden['nota_pen'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['nota_pen']);
       $sStyleHidden_nota_pen = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_nota_pen = 'display: none;';
   $sStyleReadInp_nota_pen = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['nota_pen']) && $this->nmgp_cmp_readonly['nota_pen'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['nota_pen']);
       $sStyleReadLab_nota_pen = '';
       $sStyleReadInp_nota_pen = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['nota_pen']) && $this->nmgp_cmp_hidden['nota_pen'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="nota_pen" value="<?php echo $this->form_encode_input($nota_pen) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_nota_pen_line" id="hidden_field_data_nota_pen" style="<?php echo $sStyleHidden_nota_pen; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_nota_pen_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_nota_pen_label" style=""><span id="id_label_nota_pen"><?php echo $this->nm_new_label['nota_pen']; ?></span></span><br><input type="hidden" name="nota_pen" value="<?php echo $this->form_encode_input($nota_pen); ?>"><span id="id_ajax_label_nota_pen"><?php echo nl2br($nota_pen); ?></span>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_nota_pen_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_nota_pen_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['nota_auto']))
    {
        $this->nm_new_label['nota_auto'] = "Nota Cre. Utilizado";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $nota_auto = $this->nota_auto;
   $sStyleHidden_nota_auto = '';
   if (isset($this->nmgp_cmp_hidden['nota_auto']) && $this->nmgp_cmp_hidden['nota_auto'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['nota_auto']);
       $sStyleHidden_nota_auto = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_nota_auto = 'display: none;';
   $sStyleReadInp_nota_auto = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['nota_auto']) && $this->nmgp_cmp_readonly['nota_auto'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['nota_auto']);
       $sStyleReadLab_nota_auto = '';
       $sStyleReadInp_nota_auto = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['nota_auto']) && $this->nmgp_cmp_hidden['nota_auto'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="nota_auto" value="<?php echo $this->form_encode_input($nota_auto) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_nota_auto_line" id="hidden_field_data_nota_auto" style="<?php echo $sStyleHidden_nota_auto; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_nota_auto_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_nota_auto_label" style=""><span id="id_label_nota_auto"><?php echo $this->nm_new_label['nota_auto']; ?></span></span><br><input type="hidden" name="nota_auto" value="<?php echo $this->form_encode_input($nota_auto); ?>"><span id="id_ajax_label_nota_auto"><?php echo nl2br($nota_auto); ?></span>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_nota_auto_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_nota_auto_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['ajuste_neg']))
    {
        $this->nm_new_label['ajuste_neg'] = "Ajuste Negativo";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $ajuste_neg = $this->ajuste_neg;
   $sStyleHidden_ajuste_neg = '';
   if (isset($this->nmgp_cmp_hidden['ajuste_neg']) && $this->nmgp_cmp_hidden['ajuste_neg'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['ajuste_neg']);
       $sStyleHidden_ajuste_neg = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_ajuste_neg = 'display: none;';
   $sStyleReadInp_ajuste_neg = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['ajuste_neg']) && $this->nmgp_cmp_readonly['ajuste_neg'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['ajuste_neg']);
       $sStyleReadLab_ajuste_neg = '';
       $sStyleReadInp_ajuste_neg = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['ajuste_neg']) && $this->nmgp_cmp_hidden['ajuste_neg'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="ajuste_neg" value="<?php echo $this->form_encode_input($ajuste_neg) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_ajuste_neg_line" id="hidden_field_data_ajuste_neg" style="<?php echo $sStyleHidden_ajuste_neg; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_ajuste_neg_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_ajuste_neg_label" style=""><span id="id_label_ajuste_neg"><?php echo $this->nm_new_label['ajuste_neg']; ?></span></span><br><input type="hidden" name="ajuste_neg" value="<?php echo $this->form_encode_input($ajuste_neg); ?>"><span id="id_ajax_label_ajuste_neg"><?php echo nl2br($ajuste_neg); ?></span>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_ajuste_neg_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_ajuste_neg_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['ajuste_pos']))
    {
        $this->nm_new_label['ajuste_pos'] = "Ajuste Positivo";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $ajuste_pos = $this->ajuste_pos;
   $sStyleHidden_ajuste_pos = '';
   if (isset($this->nmgp_cmp_hidden['ajuste_pos']) && $this->nmgp_cmp_hidden['ajuste_pos'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['ajuste_pos']);
       $sStyleHidden_ajuste_pos = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_ajuste_pos = 'display: none;';
   $sStyleReadInp_ajuste_pos = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['ajuste_pos']) && $this->nmgp_cmp_readonly['ajuste_pos'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['ajuste_pos']);
       $sStyleReadLab_ajuste_pos = '';
       $sStyleReadInp_ajuste_pos = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['ajuste_pos']) && $this->nmgp_cmp_hidden['ajuste_pos'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="ajuste_pos" value="<?php echo $this->form_encode_input($ajuste_pos) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_ajuste_pos_line" id="hidden_field_data_ajuste_pos" style="<?php echo $sStyleHidden_ajuste_pos; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_ajuste_pos_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_ajuste_pos_label" style=""><span id="id_label_ajuste_pos"><?php echo $this->nm_new_label['ajuste_pos']; ?></span></span><br><input type="hidden" name="ajuste_pos" value="<?php echo $this->form_encode_input($ajuste_pos); ?>"><span id="id_ajax_label_ajuste_pos"><?php echo nl2br($ajuste_pos); ?></span>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_ajuste_pos_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_ajuste_pos_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 






<?php $sStyleHidden_ajuste_pos_dumb = ('' == $sStyleHidden_ajuste_pos) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_ajuste_pos_dumb" style="<?php echo $sStyleHidden_ajuste_pos_dumb; ?>"></TD>
   </tr>
<?php $sc_hidden_no = 1; ?>
</TABLE></div><!-- bloco_f -->
   </td>
   </tr></table>
   <a name="bloco_4"></a>
   <table width="100%" height="100%" cellpadding="0" cellspacing=0><tr valign="top"><td width="100%" height="">
<div id="div_hidden_bloco_4"><!-- bloco_c -->
<TABLE align="center" id="hidden_bloco_4" class="scFormTable<?php echo $this->classes_100perc_fields['table'] ?>" width="100%" style="height: 100%; border-width: 3px; border-style: inset; border-collapse: inherit;">   <tr>


    <TD colspan="1" height="20" class="scFormBlock">
     <TABLE style="padding: 0px; spacing: 0px; border-width: 0px;" width="100%" height="100%">
      <TR>
       <TD align="" valign="" class="scFormBlockFont">Observación</TD>
       
      </TR>
     </TABLE>
    </TD>




   </tr>
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['observacion']))
    {
        $this->nm_new_label['observacion'] = "";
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

    <TD class="scFormDataOdd css_observacion_line" id="hidden_field_data_observacion" style="<?php echo $sStyleHidden_observacion; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_observacion_line" style="vertical-align: top;padding: 0px">
<?php
$observacion_val = str_replace('<br />', '__SC_BREAK_LINE__', nl2br($observacion));

?>

<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["observacion"]) &&  $this->nmgp_cmp_readonly["observacion"] == "on") { 

 ?>
<input type="hidden" name="observacion" value="<?php echo $this->form_encode_input($observacion) . "\">" . $observacion_val . ""; ?>
<?php } else { ?>
<span id="id_read_on_observacion" class="sc-ui-readonly-observacion css_observacion_line" style="<?php echo $sStyleReadLab_observacion; ?>"><?php echo $this->form_format_readonly("observacion", $this->form_encode_input($observacion_val)); ?></span><span id="id_read_off_observacion" class="css_read_off_observacion<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_observacion; ?>">
 <textarea class="sc-js-input scFormObjectOdd css_observacion_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="white-space: pre-wrap;" name="observacion" id="id_sc_field_observacion" rows="2" cols="50"
 alt="{datatype: 'text', maxLength: 32767, allowedChars: '<?php echo $this->allowedCharsCharset("") ?>', lettersCase: '', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" >
<?php echo $observacion; ?>
</textarea>
</span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_observacion_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_observacion_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 






<?php $sStyleHidden_observacion_dumb = ('' == $sStyleHidden_observacion) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_observacion_dumb" style="<?php echo $sStyleHidden_observacion_dumb; ?>"></TD>
   </tr>
<?php $sc_hidden_no = 1; ?>
</TABLE></div><!-- bloco_f -->
   </td>
   </tr></table>
   <a name="bloco_5"></a>
   <table width="100%" height="100%" cellpadding="0" cellspacing=0><tr valign="top"><td width="100%" height="50">
<div id="div_hidden_bloco_5"><!-- bloco_c -->
<TABLE align="center" id="hidden_bloco_5" class="scFormTable<?php echo $this->classes_100perc_fields['table'] ?>" width="100%" style="height: 100%; border-width: 3px; border-style: inset; border-collapse: inherit;">   <tr>


    <TD colspan="1" height="20" class="scFormBlock">
     <TABLE style="padding: 0px; spacing: 0px; border-width: 0px;" width="100%" height="100%">
      <TR>
       <TD align="" valign="" class="scFormBlockFont">Contabilidad</TD>
       
      </TR>
     </TABLE>
    </TD>




   </tr>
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

    <TD class="scFormDataOdd css_total_debito_line" id="hidden_field_data_total_debito" style="<?php echo $sStyleHidden_total_debito; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_total_debito_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_total_debito_label" style=""><span id="id_label_total_debito"><?php echo $this->nm_new_label['total_debito']; ?></span></span><br><input type="hidden" name="total_debito" value="<?php echo $this->form_encode_input($total_debito); ?>"><span id="id_ajax_label_total_debito"><?php echo nl2br($total_debito); ?></span>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_total_debito_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_total_debito_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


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

    <TD class="scFormDataOdd css_total_credito_line" id="hidden_field_data_total_credito" style="<?php echo $sStyleHidden_total_credito; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_total_credito_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_total_credito_label" style=""><span id="id_label_total_credito"><?php echo $this->nm_new_label['total_credito']; ?></span></span><br><input type="hidden" name="total_credito" value="<?php echo $this->form_encode_input($total_credito); ?>"><span id="id_ajax_label_total_credito"><?php echo nl2br($total_credito); ?></span>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_total_credito_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_total_credito_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['detalles_contables']))
    {
        $this->nm_new_label['detalles_contables'] = "";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $detalles_contables = $this->detalles_contables;
   $sStyleHidden_detalles_contables = '';
   if (isset($this->nmgp_cmp_hidden['detalles_contables']) && $this->nmgp_cmp_hidden['detalles_contables'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['detalles_contables']);
       $sStyleHidden_detalles_contables = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_detalles_contables = 'display: none;';
   $sStyleReadInp_detalles_contables = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['detalles_contables']) && $this->nmgp_cmp_readonly['detalles_contables'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['detalles_contables']);
       $sStyleReadLab_detalles_contables = '';
       $sStyleReadInp_detalles_contables = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['detalles_contables']) && $this->nmgp_cmp_hidden['detalles_contables'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="detalles_contables" value="<?php echo $this->form_encode_input($detalles_contables) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_detalles_contables_line" id="hidden_field_data_detalles_contables" style="<?php echo $sStyleHidden_detalles_contables; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_detalles_contables_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_detalles_contables_label" style=""><span id="id_label_detalles_contables"><?php echo $this->nm_new_label['detalles_contables']; ?></span></span><br><span id="id_read_on_detalles_contables css_detalles_contables_line" style="<?php echo $sStyleReadLab_detalles_contables; ?>"><?php echo $fieldContent; ?></span><span id="id_read_off_detalles_contables" class="css_read_off_detalles_contables" style="<?php echo $sStyleReadInp_detalles_contables; ?>">&nbsp;<a class="scFormLinkOdd" href="javascript:nm_gp_submit('<?php echo $this->Ini->link_grid_asientos_detalles_formularios_cons . "', '$this->nm_location', 'maestro_asi*scin" . $this->nmgp_dados_form['id_banco'] . "*scoutformulario_asi*scin7*scout', 'inicio', '_blank', '0', '0', 'grid_asientos_detalles_formularios')\">"  ; ?><?php echo $detalles_contables?></a></span><input type="hidden" name="detalles_contables" value="<?php echo $this->form_encode_input($detalles_contables); ?>">
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_detalles_contables_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_detalles_contables_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 






<?php $sStyleHidden_detalles_contables_dumb = ('' == $sStyleHidden_detalles_contables) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_detalles_contables_dumb" style="<?php echo $sStyleHidden_detalles_contables_dumb; ?>"></TD>
   </tr>
<?php $sc_hidden_no = 1; ?>
</TABLE></div><!-- bloco_f -->
   </td>
   </tr></table>
   <a name="bloco_6"></a>
   <table width="100%" height="100%" cellpadding="0" cellspacing=0><tr valign="top"><td width="100%" height="">
<div id="div_hidden_bloco_6"><!-- bloco_c -->
<TABLE align="center" id="hidden_bloco_6" class="scFormTable<?php echo $this->classes_100perc_fields['table'] ?>" width="100%" style="height: 100%;">   <tr>


    <TD colspan="1" height="20" class="scFormBlock">
     <TABLE style="padding: 0px; spacing: 0px; border-width: 0px;" width="100%" height="100%">
      <TR>
       <TD align="" valign="" class="scFormBlockFont"><?php if ('' != $this->Ini->Block_img_exp && '' != $this->Ini->Block_img_col && !$this->Ini->Export_img_zip) { echo "<table style=\"border-collapse: collapse; height: 100%; width: 100%\"><tr><td style=\"vertical-align: middle; border-width: 0px; padding: 0px 2px 0px 0px\"><img id=\"SC_blk_pdf6\" src=\"" . $this->Ini->path_icones . "/" . $this->Ini->Block_img_col . "\" style=\"border: 0px; float: left\" class=\"sc-ui-block-control\"></td><td style=\"border-width: 0px; padding: 0px; width: 100%;\" class=\"scFormBlockAlign\">"; } ?>Detalle asientos<?php if ('' != $this->Ini->Block_img_exp && '' != $this->Ini->Block_img_col && !$this->Ini->Export_img_zip) { echo "</td></tr></table>"; } ?></TD>
       
      </TR>
     </TABLE>
    </TD>




   </tr>
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['asiento_manual']))
    {
        $this->nm_new_label['asiento_manual'] = "";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $asiento_manual = $this->asiento_manual;
   $sStyleHidden_asiento_manual = '';
   if (isset($this->nmgp_cmp_hidden['asiento_manual']) && $this->nmgp_cmp_hidden['asiento_manual'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['asiento_manual']);
       $sStyleHidden_asiento_manual = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_asiento_manual = 'display: none;';
   $sStyleReadInp_asiento_manual = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['asiento_manual']) && $this->nmgp_cmp_readonly['asiento_manual'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['asiento_manual']);
       $sStyleReadLab_asiento_manual = '';
       $sStyleReadInp_asiento_manual = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['asiento_manual']) && $this->nmgp_cmp_hidden['asiento_manual'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="asiento_manual" value="<?php echo $this->form_encode_input($asiento_manual) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_asiento_manual_line" id="hidden_field_data_asiento_manual" style="<?php echo $sStyleHidden_asiento_manual; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td width="100%" class="scFormDataFontOdd css_asiento_manual_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_asiento_manual_label" style=""><span id="id_label_asiento_manual"><?php echo $this->nm_new_label['asiento_manual']; ?></span></span><br>
<?php
 if (isset($_SESSION['scriptcase']['dashboard_scinit'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_egreso_mob']['dashboard_info']['dashboard_app'] ][ $this->Ini->sc_lig_target['C_@scinf_asiento_manual'] ]) && '' != $_SESSION['scriptcase']['dashboard_scinit'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_egreso_mob']['dashboard_info']['dashboard_app'] ][ $this->Ini->sc_lig_target['C_@scinf_asiento_manual'] ]) {
     $_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_egreso_mob']['form_bancos_asiento_manual_mob_script_case_init'] = $_SESSION['scriptcase']['dashboard_scinit'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_egreso_mob']['dashboard_info']['dashboard_app'] ][ $this->Ini->sc_lig_target['C_@scinf_asiento_manual'] ];
 }
 else {
     $_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_egreso_mob']['form_bancos_asiento_manual_mob_script_case_init'] = $this->Ini->sc_page;
 }
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_egreso_mob']['form_bancos_asiento_manual_mob_script_case_init'] ]['form_bancos_asiento_manual_mob']['embutida_proc']  = false;
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_egreso_mob']['form_bancos_asiento_manual_mob_script_case_init'] ]['form_bancos_asiento_manual_mob']['embutida_form']  = true;
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_egreso_mob']['form_bancos_asiento_manual_mob_script_case_init'] ]['form_bancos_asiento_manual_mob']['embutida_call']  = true;
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_egreso_mob']['form_bancos_asiento_manual_mob_script_case_init'] ]['form_bancos_asiento_manual_mob']['embutida_multi'] = false;
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_egreso_mob']['form_bancos_asiento_manual_mob_script_case_init'] ]['form_bancos_asiento_manual_mob']['embutida_liga_form_insert'] = 'on';
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_egreso_mob']['form_bancos_asiento_manual_mob_script_case_init'] ]['form_bancos_asiento_manual_mob']['embutida_liga_form_update'] = 'on';
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_egreso_mob']['form_bancos_asiento_manual_mob_script_case_init'] ]['form_bancos_asiento_manual_mob']['embutida_liga_form_delete'] = 'on';
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_egreso_mob']['form_bancos_asiento_manual_mob_script_case_init'] ]['form_bancos_asiento_manual_mob']['embutida_liga_form_btn_nav'] = 'off';
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_egreso_mob']['form_bancos_asiento_manual_mob_script_case_init'] ]['form_bancos_asiento_manual_mob']['embutida_liga_grid_edit'] = 'on';
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_egreso_mob']['form_bancos_asiento_manual_mob_script_case_init'] ]['form_bancos_asiento_manual_mob']['embutida_liga_grid_edit_link'] = 'on';
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_egreso_mob']['form_bancos_asiento_manual_mob_script_case_init'] ]['form_bancos_asiento_manual_mob']['embutida_liga_qtd_reg'] = '10';
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_egreso_mob']['form_bancos_asiento_manual_mob_script_case_init'] ]['form_bancos_asiento_manual_mob']['embutida_liga_tp_pag'] = 'parcial';
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_egreso_mob']['form_bancos_asiento_manual_mob_script_case_init'] ]['form_bancos_asiento_manual_mob']['embutida_parms'] = "NM_btn_insert*scinS*scoutNM_btn_update*scinS*scoutNM_btn_delete*scinS*scoutNM_btn_navega*scinN*scout";
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_egreso_mob']['form_bancos_asiento_manual_mob_script_case_init'] ]['form_bancos_asiento_manual_mob']['foreign_key']['id_maestro'] = $this->nmgp_dados_form['id_banco'];
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_egreso_mob']['form_bancos_asiento_manual_mob_script_case_init'] ]['form_bancos_asiento_manual_mob']['where_filter'] = "id_maestro = " . $this->nmgp_dados_form['id_banco'] . "";
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_egreso_mob']['form_bancos_asiento_manual_mob_script_case_init'] ]['form_bancos_asiento_manual_mob']['where_detal']  = "id_maestro = " . $this->nmgp_dados_form['id_banco'] . "";
 if ($_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_egreso_mob']['form_bancos_asiento_manual_mob_script_case_init'] ]['form_bancos_egreso_mob']['total'] < 0)
 {
     $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_egreso_mob']['form_bancos_asiento_manual_mob_script_case_init'] ]['form_bancos_asiento_manual_mob']['where_filter'] = "1 <> 1";
 }
 $sDetailSrc = ('novo' == $this->nmgp_opcao) ? 'form_bancos_egreso_mob_empty.htm' : $this->Ini->link_form_bancos_asiento_manual_mob_edit . '?script_case_init=' . $this->form_encode_input($this->Ini->sc_page) . '&script_case_detail=Y';
 foreach ($_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_egreso_mob']['form_bancos_asiento_manual_mob_script_case_init'] ]['form_bancos_asiento_manual_mob'] as $i => $v)
 {
     $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_egreso_mob']['form_bancos_asiento_manual_mob_script_case_init'] ]['form_bancos_asiento_manual'][$i] = $v;
 }
if (isset($this->Ini->sc_lig_target['C_@scinf_asiento_manual']) && 'nmsc_iframe_liga_form_bancos_asiento_manual_mob' != $this->Ini->sc_lig_target['C_@scinf_asiento_manual'])
{
    if ('novo' != $this->nmgp_opcao)
    {
        $sDetailSrc .= '&under_dashboard=1&dashboard_app=' . $_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_egreso_mob']['dashboard_info']['dashboard_app'] . '&own_widget=' . $this->Ini->sc_lig_target['C_@scinf_asiento_manual'] . '&parent_widget=' . $_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_egreso_mob']['dashboard_info']['own_widget'];
        $sDetailSrc  = $this->addUrlParam($sDetailSrc, 'script_case_init', $_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_egreso_mob']['form_bancos_asiento_manual_mob_script_case_init']);
    }
?>
<script type="text/javascript">
$(function() {
    scOpenMasterDetail("<?php echo $this->Ini->sc_lig_target['C_@scinf_asiento_manual'] ?>", "<?php echo $sDetailSrc; ?>");
});
</script>
<?php
}
else
{
?>
<iframe border="0" id="nmsc_iframe_liga_form_bancos_asiento_manual_mob"  marginWidth="0" marginHeight="0" frameborder="0" valign="top" height="100" width="100%" name="nmsc_iframe_liga_form_bancos_asiento_manual_mob"  scrolling="auto" src="<?php echo $sDetailSrc; ?>"></iframe>
<?php
}
?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_asiento_manual_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_asiento_manual_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 






<?php $sStyleHidden_asiento_manual_dumb = ('' == $sStyleHidden_asiento_manual) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_asiento_manual_dumb" style="<?php echo $sStyleHidden_asiento_manual_dumb; ?>"></TD>
   </tr>
<?php $sc_hidden_no = 1; ?>
</TABLE></div><!-- bloco_f -->
   </td>
   </tr></table>
   <a name="bloco_7"></a>
   <table width="100%" height="100%" cellpadding="0" cellspacing=0><tr valign="top"><td width="100%" height="">
<div id="div_hidden_bloco_7"><!-- bloco_c -->
<TABLE align="center" id="hidden_bloco_7" class="scFormTable<?php echo $this->classes_100perc_fields['table'] ?>" width="100%" style="height: 100%;">   <tr>


    <TD colspan="1" height="20" class="scFormBlock">
     <TABLE style="padding: 0px; spacing: 0px; border-width: 0px;" width="100%" height="100%">
      <TR>
       <TD align="" valign="" class="scFormBlockFont"><?php if ('' != $this->Ini->Block_img_exp && '' != $this->Ini->Block_img_col && !$this->Ini->Export_img_zip) { echo "<table style=\"border-collapse: collapse; height: 100%; width: 100%\"><tr><td style=\"vertical-align: middle; border-width: 0px; padding: 0px 2px 0px 0px\"><img id=\"SC_blk_pdf7\" src=\"" . $this->Ini->path_icones . "/" . $this->Ini->Block_img_col . "\" style=\"border: 0px; float: left\" class=\"sc-ui-block-control\"></td><td style=\"border-width: 0px; padding: 0px; width: 100%;\" class=\"scFormBlockAlign\">"; } ?>Detalles de abono<?php if ('' != $this->Ini->Block_img_exp && '' != $this->Ini->Block_img_col && !$this->Ini->Export_img_zip) { echo "</td></tr></table>"; } ?></TD>
       
      </TR>
     </TABLE>
    </TD>




   </tr>
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['egreso_detalle']))
    {
        $this->nm_new_label['egreso_detalle'] = "";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $egreso_detalle = $this->egreso_detalle;
   $sStyleHidden_egreso_detalle = '';
   if (isset($this->nmgp_cmp_hidden['egreso_detalle']) && $this->nmgp_cmp_hidden['egreso_detalle'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['egreso_detalle']);
       $sStyleHidden_egreso_detalle = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_egreso_detalle = 'display: none;';
   $sStyleReadInp_egreso_detalle = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['egreso_detalle']) && $this->nmgp_cmp_readonly['egreso_detalle'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['egreso_detalle']);
       $sStyleReadLab_egreso_detalle = '';
       $sStyleReadInp_egreso_detalle = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['egreso_detalle']) && $this->nmgp_cmp_hidden['egreso_detalle'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="egreso_detalle" value="<?php echo $this->form_encode_input($egreso_detalle) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_egreso_detalle_line" id="hidden_field_data_egreso_detalle" style="<?php echo $sStyleHidden_egreso_detalle; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td width="100%" class="scFormDataFontOdd css_egreso_detalle_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_egreso_detalle_label" style=""><span id="id_label_egreso_detalle"><?php echo $this->nm_new_label['egreso_detalle']; ?></span></span><br>
<?php
 if (isset($_SESSION['scriptcase']['dashboard_scinit'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_egreso_mob']['dashboard_info']['dashboard_app'] ][ $this->Ini->sc_lig_target['C_@scinf_egreso_detalle'] ]) && '' != $_SESSION['scriptcase']['dashboard_scinit'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_egreso_mob']['dashboard_info']['dashboard_app'] ][ $this->Ini->sc_lig_target['C_@scinf_egreso_detalle'] ]) {
     $_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_egreso_mob']['form_egreso_detalle_mob_script_case_init'] = $_SESSION['scriptcase']['dashboard_scinit'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_egreso_mob']['dashboard_info']['dashboard_app'] ][ $this->Ini->sc_lig_target['C_@scinf_egreso_detalle'] ];
 }
 else {
     $_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_egreso_mob']['form_egreso_detalle_mob_script_case_init'] = $this->Ini->sc_page;
 }
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_egreso_mob']['form_egreso_detalle_mob_script_case_init'] ]['form_egreso_detalle_mob']['embutida_proc']  = false;
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_egreso_mob']['form_egreso_detalle_mob_script_case_init'] ]['form_egreso_detalle_mob']['embutida_form']  = true;
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_egreso_mob']['form_egreso_detalle_mob_script_case_init'] ]['form_egreso_detalle_mob']['embutida_call']  = true;
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_egreso_mob']['form_egreso_detalle_mob_script_case_init'] ]['form_egreso_detalle_mob']['embutida_multi'] = true;
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_egreso_mob']['form_egreso_detalle_mob_script_case_init'] ]['form_egreso_detalle_mob']['embutida_liga_form_insert'] = 'off';
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_egreso_mob']['form_egreso_detalle_mob_script_case_init'] ]['form_egreso_detalle_mob']['embutida_liga_form_update'] = 'on';
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_egreso_mob']['form_egreso_detalle_mob_script_case_init'] ]['form_egreso_detalle_mob']['embutida_liga_form_delete'] = 'off';
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_egreso_mob']['form_egreso_detalle_mob_script_case_init'] ]['form_egreso_detalle_mob']['embutida_liga_form_btn_nav'] = 'on';
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_egreso_mob']['form_egreso_detalle_mob_script_case_init'] ]['form_egreso_detalle_mob']['embutida_liga_grid_edit'] = '';
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_egreso_mob']['form_egreso_detalle_mob_script_case_init'] ]['form_egreso_detalle_mob']['embutida_liga_grid_edit_link'] = '';
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_egreso_mob']['form_egreso_detalle_mob_script_case_init'] ]['form_egreso_detalle_mob']['embutida_liga_qtd_reg'] = '50';
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_egreso_mob']['form_egreso_detalle_mob_script_case_init'] ]['form_egreso_detalle_mob']['embutida_liga_tp_pag'] = 'parcial';
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_egreso_mob']['form_egreso_detalle_mob_script_case_init'] ]['form_egreso_detalle_mob']['embutida_parms'] = "NM_btn_insert*scinN*scoutNM_btn_update*scinS*scoutNM_btn_delete*scinN*scoutNM_btn_navega*scinS*scout";
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_egreso_mob']['form_egreso_detalle_mob_script_case_init'] ]['form_egreso_detalle_mob']['foreign_key']['id_bancos'] = $this->nmgp_dados_form['id_banco'];
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_egreso_mob']['form_egreso_detalle_mob_script_case_init'] ]['form_egreso_detalle_mob']['where_filter'] = "id_bancos = " . $this->nmgp_dados_form['id_banco'] . "";
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_egreso_mob']['form_egreso_detalle_mob_script_case_init'] ]['form_egreso_detalle_mob']['where_detal']  = "id_bancos = " . $this->nmgp_dados_form['id_banco'] . "";
 if ($_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_egreso_mob']['form_egreso_detalle_mob_script_case_init'] ]['form_bancos_egreso_mob']['total'] < 0)
 {
     $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_egreso_mob']['form_egreso_detalle_mob_script_case_init'] ]['form_egreso_detalle_mob']['where_filter'] = "1 <> 1";
 }
 $sDetailSrc = ('novo' == $this->nmgp_opcao) ? 'form_bancos_egreso_mob_empty.htm' : $this->Ini->link_form_egreso_detalle_mob_edit . '?script_case_init=' . $this->form_encode_input($this->Ini->sc_page) . '&script_case_detail=Y';
 foreach ($_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_egreso_mob']['form_egreso_detalle_mob_script_case_init'] ]['form_egreso_detalle_mob'] as $i => $v)
 {
     $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_egreso_mob']['form_egreso_detalle_mob_script_case_init'] ]['form_egreso_detalle'][$i] = $v;
 }
if (isset($this->Ini->sc_lig_target['C_@scinf_egreso_detalle']) && 'nmsc_iframe_liga_form_egreso_detalle_mob' != $this->Ini->sc_lig_target['C_@scinf_egreso_detalle'])
{
    if ('novo' != $this->nmgp_opcao)
    {
        $sDetailSrc .= '&under_dashboard=1&dashboard_app=' . $_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_egreso_mob']['dashboard_info']['dashboard_app'] . '&own_widget=' . $this->Ini->sc_lig_target['C_@scinf_egreso_detalle'] . '&parent_widget=' . $_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_egreso_mob']['dashboard_info']['own_widget'];
        $sDetailSrc  = $this->addUrlParam($sDetailSrc, 'script_case_init', $_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_egreso_mob']['form_egreso_detalle_mob_script_case_init']);
    }
?>
<script type="text/javascript">
$(function() {
    scOpenMasterDetail("<?php echo $this->Ini->sc_lig_target['C_@scinf_egreso_detalle'] ?>", "<?php echo $sDetailSrc; ?>");
});
</script>
<?php
}
else
{
?>
<iframe border="0" id="nmsc_iframe_liga_form_egreso_detalle_mob"  marginWidth="0" marginHeight="0" frameborder="0" valign="top" height="100" width="100%" name="nmsc_iframe_liga_form_egreso_detalle_mob"  scrolling="auto" src="<?php echo $sDetailSrc; ?>"></iframe>
<?php
}
?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_egreso_detalle_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_egreso_detalle_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['notificacion']))
    {
        $this->nm_new_label['notificacion'] = "";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $notificacion = $this->notificacion;
   if (!isset($this->nmgp_cmp_hidden['notificacion']))
   {
       $this->nmgp_cmp_hidden['notificacion'] = 'off';
   }
   $sStyleHidden_notificacion = '';
   if (isset($this->nmgp_cmp_hidden['notificacion']) && $this->nmgp_cmp_hidden['notificacion'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['notificacion']);
       $sStyleHidden_notificacion = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_notificacion = 'display: none;';
   $sStyleReadInp_notificacion = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['notificacion']) && $this->nmgp_cmp_readonly['notificacion'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['notificacion']);
       $sStyleReadLab_notificacion = '';
       $sStyleReadInp_notificacion = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['notificacion']) && $this->nmgp_cmp_hidden['notificacion'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="notificacion" value="<?php echo $this->form_encode_input($notificacion) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_notificacion_line" id="hidden_field_data_notificacion" style="<?php echo $sStyleHidden_notificacion; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_notificacion_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_notificacion_label" style=""><span id="id_label_notificacion"><?php echo $this->nm_new_label['notificacion']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["notificacion"]) &&  $this->nmgp_cmp_readonly["notificacion"] == "on") { 

 ?>
<input type="hidden" name="notificacion" value="<?php echo $this->form_encode_input($notificacion) . "\">" . $notificacion . ""; ?>
<?php } else { ?>
<span id="id_read_on_notificacion" class="sc-ui-readonly-notificacion css_notificacion_line" style="<?php echo $sStyleReadLab_notificacion; ?>"><?php echo $this->form_format_readonly("notificacion", $this->form_encode_input($this->notificacion)); ?></span><span id="id_read_off_notificacion" class="css_read_off_notificacion<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_notificacion; ?>">
 <input class="sc-js-input scFormObjectOdd css_notificacion_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_notificacion" type=text name="notificacion" value="<?php echo $this->form_encode_input($notificacion) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=10"; } ?> maxlength=30000 alt="{datatype: 'text', maxLength: 30000, allowedChars: '<?php echo $this->allowedCharsCharset("") ?>', lettersCase: '', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_notificacion_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_notificacion_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 






<?php $sStyleHidden_notificacion_dumb = ('' == $sStyleHidden_notificacion) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_notificacion_dumb" style="<?php echo $sStyleHidden_notificacion_dumb; ?>"></TD>
   </tr>
<?php $sc_hidden_no = 1; ?>
</TABLE></div><!-- bloco_f -->
   </td>
   </tr></table>
   <a name="bloco_8"></a>
   <table width="100%" height="100%" cellpadding="0" cellspacing=0><tr valign="top"><td width="100%" height="">
<div id="div_hidden_bloco_8"><!-- bloco_c -->
<TABLE align="center" id="hidden_bloco_8" class="scFormTable<?php echo $this->classes_100perc_fields['table'] ?>" width="100%" style="height: 100%;"><?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['tot_retefuente']))
    {
        $this->nm_new_label['tot_retefuente'] = "Total Rete. Fuente";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $tot_retefuente = $this->tot_retefuente;
   $sStyleHidden_tot_retefuente = '';
   if (isset($this->nmgp_cmp_hidden['tot_retefuente']) && $this->nmgp_cmp_hidden['tot_retefuente'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['tot_retefuente']);
       $sStyleHidden_tot_retefuente = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_tot_retefuente = 'display: none;';
   $sStyleReadInp_tot_retefuente = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['tot_retefuente']) && $this->nmgp_cmp_readonly['tot_retefuente'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['tot_retefuente']);
       $sStyleReadLab_tot_retefuente = '';
       $sStyleReadInp_tot_retefuente = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['tot_retefuente']) && $this->nmgp_cmp_hidden['tot_retefuente'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="tot_retefuente" value="<?php echo $this->form_encode_input($tot_retefuente) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_tot_retefuente_line" id="hidden_field_data_tot_retefuente" style="<?php echo $sStyleHidden_tot_retefuente; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_tot_retefuente_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_tot_retefuente_label" style=""><span id="id_label_tot_retefuente"><?php echo $this->nm_new_label['tot_retefuente']; ?></span></span><br><input type="hidden" name="tot_retefuente" value="<?php echo $this->form_encode_input($tot_retefuente); ?>"><span id="id_ajax_label_tot_retefuente"><?php echo nl2br($tot_retefuente); ?></span>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_tot_retefuente_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_tot_retefuente_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['tot_reteiva']))
    {
        $this->nm_new_label['tot_reteiva'] = "Total Rete. IVA";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $tot_reteiva = $this->tot_reteiva;
   $sStyleHidden_tot_reteiva = '';
   if (isset($this->nmgp_cmp_hidden['tot_reteiva']) && $this->nmgp_cmp_hidden['tot_reteiva'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['tot_reteiva']);
       $sStyleHidden_tot_reteiva = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_tot_reteiva = 'display: none;';
   $sStyleReadInp_tot_reteiva = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['tot_reteiva']) && $this->nmgp_cmp_readonly['tot_reteiva'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['tot_reteiva']);
       $sStyleReadLab_tot_reteiva = '';
       $sStyleReadInp_tot_reteiva = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['tot_reteiva']) && $this->nmgp_cmp_hidden['tot_reteiva'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="tot_reteiva" value="<?php echo $this->form_encode_input($tot_reteiva) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_tot_reteiva_line" id="hidden_field_data_tot_reteiva" style="<?php echo $sStyleHidden_tot_reteiva; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_tot_reteiva_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_tot_reteiva_label" style=""><span id="id_label_tot_reteiva"><?php echo $this->nm_new_label['tot_reteiva']; ?></span></span><br><input type="hidden" name="tot_reteiva" value="<?php echo $this->form_encode_input($tot_reteiva); ?>"><span id="id_ajax_label_tot_reteiva"><?php echo nl2br($tot_reteiva); ?></span>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_tot_reteiva_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_tot_reteiva_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['tot_reteica']))
    {
        $this->nm_new_label['tot_reteica'] = "Tot Rete. ICA";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $tot_reteica = $this->tot_reteica;
   $sStyleHidden_tot_reteica = '';
   if (isset($this->nmgp_cmp_hidden['tot_reteica']) && $this->nmgp_cmp_hidden['tot_reteica'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['tot_reteica']);
       $sStyleHidden_tot_reteica = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_tot_reteica = 'display: none;';
   $sStyleReadInp_tot_reteica = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['tot_reteica']) && $this->nmgp_cmp_readonly['tot_reteica'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['tot_reteica']);
       $sStyleReadLab_tot_reteica = '';
       $sStyleReadInp_tot_reteica = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['tot_reteica']) && $this->nmgp_cmp_hidden['tot_reteica'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="tot_reteica" value="<?php echo $this->form_encode_input($tot_reteica) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_tot_reteica_line" id="hidden_field_data_tot_reteica" style="<?php echo $sStyleHidden_tot_reteica; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_tot_reteica_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_tot_reteica_label" style=""><span id="id_label_tot_reteica"><?php echo $this->nm_new_label['tot_reteica']; ?></span></span><br><input type="hidden" name="tot_reteica" value="<?php echo $this->form_encode_input($tot_reteica); ?>"><span id="id_ajax_label_tot_reteica"><?php echo nl2br($tot_reteica); ?></span>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_tot_reteica_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_tot_reteica_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['tot_desc']))
    {
        $this->nm_new_label['tot_desc'] = "Total Descuento";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $tot_desc = $this->tot_desc;
   $sStyleHidden_tot_desc = '';
   if (isset($this->nmgp_cmp_hidden['tot_desc']) && $this->nmgp_cmp_hidden['tot_desc'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['tot_desc']);
       $sStyleHidden_tot_desc = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_tot_desc = 'display: none;';
   $sStyleReadInp_tot_desc = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['tot_desc']) && $this->nmgp_cmp_readonly['tot_desc'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['tot_desc']);
       $sStyleReadLab_tot_desc = '';
       $sStyleReadInp_tot_desc = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['tot_desc']) && $this->nmgp_cmp_hidden['tot_desc'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="tot_desc" value="<?php echo $this->form_encode_input($tot_desc) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_tot_desc_line" id="hidden_field_data_tot_desc" style="<?php echo $sStyleHidden_tot_desc; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_tot_desc_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_tot_desc_label" style=""><span id="id_label_tot_desc"><?php echo $this->nm_new_label['tot_desc']; ?></span></span><br><input type="hidden" name="tot_desc" value="<?php echo $this->form_encode_input($tot_desc); ?>"><span id="id_ajax_label_tot_desc"><?php echo nl2br($tot_desc); ?></span>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_tot_desc_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_tot_desc_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['tot_abono']))
    {
        $this->nm_new_label['tot_abono'] = "Total Abonado";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $tot_abono = $this->tot_abono;
   $sStyleHidden_tot_abono = '';
   if (isset($this->nmgp_cmp_hidden['tot_abono']) && $this->nmgp_cmp_hidden['tot_abono'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['tot_abono']);
       $sStyleHidden_tot_abono = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_tot_abono = 'display: none;';
   $sStyleReadInp_tot_abono = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['tot_abono']) && $this->nmgp_cmp_readonly['tot_abono'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['tot_abono']);
       $sStyleReadLab_tot_abono = '';
       $sStyleReadInp_tot_abono = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['tot_abono']) && $this->nmgp_cmp_hidden['tot_abono'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="tot_abono" value="<?php echo $this->form_encode_input($tot_abono) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_tot_abono_line" id="hidden_field_data_tot_abono" style="<?php echo $sStyleHidden_tot_abono; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_tot_abono_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_tot_abono_label" style=""><span id="id_label_tot_abono"><?php echo $this->nm_new_label['tot_abono']; ?></span></span><br><input type="hidden" name="tot_abono" value="<?php echo $this->form_encode_input($tot_abono); ?>"><span id="id_ajax_label_tot_abono"><?php echo nl2br($tot_abono); ?></span>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_tot_abono_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_tot_abono_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['tot_gmf']))
    {
        $this->nm_new_label['tot_gmf'] = "Total GMF";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $tot_gmf = $this->tot_gmf;
   $sStyleHidden_tot_gmf = '';
   if (isset($this->nmgp_cmp_hidden['tot_gmf']) && $this->nmgp_cmp_hidden['tot_gmf'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['tot_gmf']);
       $sStyleHidden_tot_gmf = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_tot_gmf = 'display: none;';
   $sStyleReadInp_tot_gmf = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['tot_gmf']) && $this->nmgp_cmp_readonly['tot_gmf'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['tot_gmf']);
       $sStyleReadLab_tot_gmf = '';
       $sStyleReadInp_tot_gmf = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['tot_gmf']) && $this->nmgp_cmp_hidden['tot_gmf'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="tot_gmf" value="<?php echo $this->form_encode_input($tot_gmf) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_tot_gmf_line" id="hidden_field_data_tot_gmf" style="<?php echo $sStyleHidden_tot_gmf; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_tot_gmf_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_tot_gmf_label" style=""><span id="id_label_tot_gmf"><?php echo $this->nm_new_label['tot_gmf']; ?></span></span><br><input type="hidden" name="tot_gmf" value="<?php echo $this->form_encode_input($tot_gmf); ?>"><span id="id_ajax_label_tot_gmf"><?php echo nl2br($tot_gmf); ?></span>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_tot_gmf_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_tot_gmf_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['dife']))
    {
        $this->nm_new_label['dife'] = "Diferencia";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $dife = $this->dife;
   $sStyleHidden_dife = '';
   if (isset($this->nmgp_cmp_hidden['dife']) && $this->nmgp_cmp_hidden['dife'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['dife']);
       $sStyleHidden_dife = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_dife = 'display: none;';
   $sStyleReadInp_dife = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['dife']) && $this->nmgp_cmp_readonly['dife'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['dife']);
       $sStyleReadLab_dife = '';
       $sStyleReadInp_dife = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['dife']) && $this->nmgp_cmp_hidden['dife'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="dife" value="<?php echo $this->form_encode_input($dife) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_dife_line" id="hidden_field_data_dife" style="<?php echo $sStyleHidden_dife; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_dife_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_dife_label" style=""><span id="id_label_dife"><?php echo $this->nm_new_label['dife']; ?></span></span><br><input type="hidden" name="dife" value="<?php echo $this->form_encode_input($dife); ?>"><span id="id_ajax_label_dife"><?php echo nl2br($dife); ?></span>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_dife_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_dife_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['total']))
    {
        $this->nm_new_label['total'] = "Total";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $total = $this->total;
   $sStyleHidden_total = '';
   if (isset($this->nmgp_cmp_hidden['total']) && $this->nmgp_cmp_hidden['total'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['total']);
       $sStyleHidden_total = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_total = 'display: none;';
   $sStyleReadInp_total = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['total']) && $this->nmgp_cmp_readonly['total'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['total']);
       $sStyleReadLab_total = '';
       $sStyleReadInp_total = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['total']) && $this->nmgp_cmp_hidden['total'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="total" value="<?php echo $this->form_encode_input($total) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_total_line" id="hidden_field_data_total" style="<?php echo $sStyleHidden_total; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_total_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_total_label" style=""><span id="id_label_total"><?php echo $this->nm_new_label['total']; ?></span></span><br><input type="hidden" name="total" value="<?php echo $this->form_encode_input($total); ?>"><span id="id_ajax_label_total"><?php echo nl2br($total); ?></span>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_total_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_total_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['tot_saldo']))
    {
        $this->nm_new_label['tot_saldo'] = "Saldo pendiente estimado";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $tot_saldo = $this->tot_saldo;
   if (!isset($this->nmgp_cmp_hidden['tot_saldo']))
   {
       $this->nmgp_cmp_hidden['tot_saldo'] = 'off';
   }
   $sStyleHidden_tot_saldo = '';
   if (isset($this->nmgp_cmp_hidden['tot_saldo']) && $this->nmgp_cmp_hidden['tot_saldo'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['tot_saldo']);
       $sStyleHidden_tot_saldo = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_tot_saldo = 'display: none;';
   $sStyleReadInp_tot_saldo = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['tot_saldo']) && $this->nmgp_cmp_readonly['tot_saldo'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['tot_saldo']);
       $sStyleReadLab_tot_saldo = '';
       $sStyleReadInp_tot_saldo = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['tot_saldo']) && $this->nmgp_cmp_hidden['tot_saldo'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="tot_saldo" value="<?php echo $this->form_encode_input($tot_saldo) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_tot_saldo_line" id="hidden_field_data_tot_saldo" style="<?php echo $sStyleHidden_tot_saldo; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_tot_saldo_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_tot_saldo_label" style=""><span id="id_label_tot_saldo"><?php echo $this->nm_new_label['tot_saldo']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["tot_saldo"]) &&  $this->nmgp_cmp_readonly["tot_saldo"] == "on") { 

 ?>
<input type="hidden" name="tot_saldo" value="<?php echo $this->form_encode_input($tot_saldo) . "\">" . $tot_saldo . ""; ?>
<?php } else { ?>
<span id="id_read_on_tot_saldo" class="sc-ui-readonly-tot_saldo css_tot_saldo_line" style="<?php echo $sStyleReadLab_tot_saldo; ?>"><?php echo $this->form_format_readonly("tot_saldo", $this->form_encode_input($this->tot_saldo)); ?></span><span id="id_read_off_tot_saldo" class="css_read_off_tot_saldo<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_tot_saldo; ?>">
 <input class="sc-js-input scFormObjectOdd css_tot_saldo_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_tot_saldo" type=text name="tot_saldo" value="<?php echo $this->form_encode_input($tot_saldo) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=20"; } ?> alt="{datatype: 'currency', currencySymbol: '<?php echo $this->field_config['tot_saldo']['symbol_mon']; ?>', currencyPosition: '<?php echo ((1 == $this->field_config['tot_saldo']['format_pos'] || 3 == $this->field_config['tot_saldo']['format_pos']) ? 'left' : 'right'); ?>', maxLength: 20, precision: 2, decimalSep: '<?php echo str_replace("'", "\'", $this->field_config['tot_saldo']['symbol_dec']); ?>', thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['tot_saldo']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['tot_saldo']['symbol_fmt']; ?>, manualDecimals: false, allowNegative: false, onlyNegative: false, negativePos: <?php echo (4 == $this->field_config['tot_saldo']['format_neg'] ? "'suffix'" : "'prefix'") ?>, enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_tot_saldo_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_tot_saldo_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 






<?php $sStyleHidden_tot_saldo_dumb = ('' == $sStyleHidden_tot_saldo) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_tot_saldo_dumb" style="<?php echo $sStyleHidden_tot_saldo_dumb; ?>"></TD>
   </tr>
<?php $sc_hidden_no = 1; ?>
</TABLE></div><!-- bloco_f -->
   </td>
   </tr></table>
   <a name="bloco_9"></a>
   <table width="100%" height="100%" cellpadding="0" cellspacing=0><tr valign="top"><td width="100%" height="">
<div id="div_hidden_bloco_9"><!-- bloco_c -->
<TABLE align="center" id="hidden_bloco_9" class="scFormTable<?php echo $this->classes_100perc_fields['table'] ?>" width="100%" style="height: 100%;">   <tr>


    <TD colspan="1" height="20" class="scFormBlock">
     <TABLE style="padding: 0px; spacing: 0px; border-width: 0px;" width="100%" height="100%">
      <TR>
       <TD align="" valign="" class="scFormBlockFont"><?php if ('' != $this->Ini->Block_img_exp && '' != $this->Ini->Block_img_col && !$this->Ini->Export_img_zip) { echo "<table style=\"border-collapse: collapse; height: 100%; width: 100%\"><tr><td style=\"vertical-align: middle; border-width: 0px; padding: 0px 2px 0px 0px\"><img id=\"SC_blk_pdf9\" src=\"" . $this->Ini->path_icones . "/" . $this->Ini->Block_img_col . "\" style=\"border: 0px; float: left\" class=\"sc-ui-block-control\"></td><td style=\"border-width: 0px; padding: 0px; width: 100%;\" class=\"scFormBlockAlign\">"; } ?>Adjunto<?php if ('' != $this->Ini->Block_img_exp && '' != $this->Ini->Block_img_col && !$this->Ini->Export_img_zip) { echo "</td></tr></table>"; } ?></TD>
       
      </TR>
     </TABLE>
    </TD>




   </tr>
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['adjunto']))
    {
        $this->nm_new_label['adjunto'] = "Adjunto (PDF - Tamaño máx. 2M)";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $adjunto = $this->adjunto;
   $sStyleHidden_adjunto = '';
   if (isset($this->nmgp_cmp_hidden['adjunto']) && $this->nmgp_cmp_hidden['adjunto'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['adjunto']);
       $sStyleHidden_adjunto = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_adjunto = 'display: none;';
   $sStyleReadInp_adjunto = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['adjunto']) && $this->nmgp_cmp_readonly['adjunto'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['adjunto']);
       $sStyleReadLab_adjunto = '';
       $sStyleReadInp_adjunto = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['adjunto']) && $this->nmgp_cmp_hidden['adjunto'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="adjunto" value="<?php echo $this->form_encode_input($adjunto) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_adjunto_line" id="hidden_field_data_adjunto" style="<?php echo $sStyleHidden_adjunto; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_adjunto_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_adjunto_label" style=""><span id="id_label_adjunto"><?php echo $this->nm_new_label['adjunto']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["adjunto"]) &&  $this->nmgp_cmp_readonly["adjunto"] == "on") { 

 ?>
<input type="hidden" name="adjunto" value="<?php echo $this->form_encode_input($adjunto) . "\"><img id=\"adjunto_img_uploading\" style=\"display: none\" border=\"0\" src=\"" . $this->Ini->path_icones . "/scriptcase__NM__ajax_load.gif\" align=\"absmiddle\" /><span id=\"id_ajax_doc_adjunto\"><a href=\"javascript:nm_mostra_doc('0', '" . str_replace(array("'", '%'), array("\'", '**Perc**'), substr($sTmpFile_adjunto, 3)) . "', 'form_bancos_egreso')\">" . $adjunto . "</a></span>"; ?>
<?php } else { ?>
<span id="id_read_on_adjunto" class="scFormLinkOdd sc-ui-readonly-adjunto css_adjunto_line" style="<?php echo $sStyleReadLab_adjunto; ?>"><?php echo $this->form_format_readonly("adjunto", $this->adjunto) ?></span><span id="id_read_off_adjunto" class="css_read_off_adjunto" style="white-space: nowrap;<?php echo $sStyleReadInp_adjunto; ?>"><span style="display:inline-block"><span id="sc-id-upload-select-adjunto" class="fileinput-button fileinput-button-padding scButton_default">
 <span><?php echo $this->Ini->Nm_lang['lang_select_file'] ?></span>

 <input class="sc-js-input scFormObjectOdd css_adjunto_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" title="<?php echo $this->Ini->Nm_lang['lang_select_file'] ?>" type="file" name="adjunto[]" id="id_sc_field_adjunto" ></span></span>
<?php
   $sCheckInsert = "";
?>
<span id="chk_ajax_img_adjunto"<?php if ($this->nmgp_opcao == "novo" || empty($adjunto)) { echo " style=\"display: none\""; } ?>> <input type=checkbox name="adjunto_limpa" value="<?php echo $adjunto_limpa . '" '; if ($adjunto_limpa == "S"){echo "checked ";} ?> onclick="this.value = ''; if (this.checked){ this.value = 'S'};<?php echo $sCheckInsert ?>"><?php echo $this->Ini->Nm_lang['lang_btns_dele_hint']; ?> &nbsp;</span>
<?php 
   $adjunto = trim($adjunto); 
   if (!empty($adjunto)) 
   { 
       $nm_img_icone = $this->gera_icone($adjunto); 
       if (!empty($nm_img_icone)) 
       { 
           $nm_img_icone = "<img src=\"$nm_img_icone\" id=\"id_ajax_doc_icon_adjunto\">&nbsp;";
       } 
       echo  $nm_img_icone;
   } 
?> 
<img id="adjunto_img_uploading" style="display: none" border="0" src="<?php echo $this->Ini->path_icones; ?>/scriptcase__NM__ajax_load.gif" align="absmiddle" /><span id="id_ajax_doc_adjunto"><a href="javascript:nm_mostra_doc('0', '<?php echo str_replace(array("'", '%'), array("\'", '**Perc**'), substr($sTmpFile_adjunto, 3)); ?>', 'form_bancos_egreso')"><?php echo $adjunto ?></a></span><div id="id_img_loader_adjunto" class="progress progress-success progress-striped active scProgressBarStart" role="progressbar" aria-valuemin="0" aria-valuemax="100" aria-valuenow="0" style="display: none"><div class="bar scProgressBarLoading">&nbsp;</div></div><img id="id_ajax_loader_adjunto" src="<?php echo $this->Ini->path_icones ?>/scriptcase__NM__ajax_load.gif" style="display: none" /></span><?php } ?>
<div id="id_sc_dragdrop_adjunto" class="scFormDataDragNDrop"  style="<?php echo $sStyleReadInp_adjunto ?>"><?php echo $this->Ini->Nm_lang['lang_errm_mu_dragfile'] ?></div>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_adjunto_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_adjunto_text"></span></td></tr></table></td></tr></table> </TD>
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

    <TD class="scFormDataOdd css_usuario_line" id="hidden_field_data_usuario" style="<?php echo $sStyleHidden_usuario; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_usuario_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_usuario_label" style=""><span id="id_label_usuario"><?php echo $this->nm_new_label['usuario']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["usuario"]) &&  $this->nmgp_cmp_readonly["usuario"] == "on") { 

 ?>
<input type="hidden" name="usuario" value="<?php echo $this->form_encode_input($usuario) . "\">" . $usuario . ""; ?>
<?php } else { ?>
<span id="id_read_on_usuario" class="sc-ui-readonly-usuario css_usuario_line" style="<?php echo $sStyleReadLab_usuario; ?>"><?php echo $this->form_format_readonly("usuario", $this->form_encode_input($this->usuario)); ?></span><span id="id_read_off_usuario" class="css_read_off_usuario<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_usuario; ?>">
 <input class="sc-js-input scFormObjectOdd css_usuario_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_usuario" type=text name="usuario" value="<?php echo $this->form_encode_input($usuario) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=50"; } ?> maxlength=100 alt="{datatype: 'text', maxLength: 100, allowedChars: '<?php echo $this->allowedCharsCharset("") ?>', lettersCase: '', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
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
if (($this->Embutida_form || !$this->Embutida_call || $this->Grid_editavel || $this->Embutida_multi || ($this->Embutida_call && 'on' == $_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_egreso_mob']['embutida_liga_form_btn_nav'])) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_egreso_mob']['run_iframe'] != "F" && $_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_egreso_mob']['run_iframe'] != "R")
{
?>
    <table style="border-collapse: collapse; border-width: 0px; width: 100%"><tr><td class="scFormToolbar" style="padding: 0px; spacing: 0px">
    <table style="border-collapse: collapse; border-width: 0px; width: 100%">
    <tr> 
     <td nowrap align="left" valign="middle" width="33%" class="scFormToolbarPadding"> 
<?php
}
if (($this->Embutida_form || !$this->Embutida_call || $this->Grid_editavel || $this->Embutida_multi || ($this->Embutida_call && 'on' == $_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_egreso_mob']['embutida_liga_form_btn_nav'])) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_egreso_mob']['run_iframe'] != "F" && $_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_egreso_mob']['run_iframe'] != "R")
{
    $NM_btn = false;
?> 
     </td> 
     <td nowrap align="center" valign="middle" width="33%" class="scFormToolbarPadding"> 
<?php 
    if ($opcao_botoes != "novo") {
        $sCondStyle = ($this->nmgp_botoes['last'] == "on") ? '' : 'display: none;';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "bfinal", "scBtnFn_sys_format_fim()", "scBtnFn_sys_format_fim()", "sc_b_fim_b", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "__NM_HINT__ (Ctrl + Shift + &#8594;)", "sc-unique-btn-21", "", "");?>
 
<?php
        $NM_btn = true;
    }
?> 
     </td> 
     <td nowrap align="right" valign="middle" width="33%" class="scFormToolbarPadding"> 
<?php 
    if (isset($this->NMSC_modal) && $this->NMSC_modal == "ok") {
        $sCondStyle = '';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "bsair", "scBtnFn_sys_format_sai_modal()", "scBtnFn_sys_format_sai_modal()", "sc_b_sai_b", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "__NM_HINT__ (Alt + Q)", "sc-unique-btn-22", "", "");?>
 
<?php
        $NM_btn = true;
    }
}
if (($this->Embutida_form || !$this->Embutida_call || $this->Grid_editavel || $this->Embutida_multi || ($this->Embutida_call && 'on' == $_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_egreso_mob']['embutida_liga_form_btn_nav'])) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_egreso_mob']['run_iframe'] != "F" && $_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_egreso_mob']['run_iframe'] != "R")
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
</td></tr> 
<?php
  if (!$this->Embutida_call && (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_egreso_mob']['mostra_cab']) || $_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_egreso_mob']['mostra_cab'] != "N") && (!$_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_egreso_mob']['dashboard_info']['under_dashboard'] || !$_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_egreso_mob']['dashboard_info']['compact_mode'] || $_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_egreso_mob']['dashboard_info']['maximized']))
  {
?>
</td></tr> 
<tr><td><table width="100%"> 
<style>
#rod_col1 { margin:0px; padding: 3px 0 0 5px; float:left; overflow:hidden;}
#rod_col2 { margin:0px; padding: 3px 5px 0 0; float:right; overflow:hidden; text-align:right;}

</style>

<table style="width: 100%; height:20px;" cellpadding="0px" cellspacing="0px" class="scFormFooter">
    <tr>
        <td>
            <span class="scFormFooterFont" id="rod_col1"><?php echo date($this->dateDefaultFormat()); ?></span>
        </td>
        <td>
            <span class="scFormFooterFont" id="rod_col2"><span id="head_mark_id_banco_0"><?php echo $this->id_banco ?></span></span>
        </td>
    </tr>
</table><?php
  }
?>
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
<?php
      $Tzone = ini_get('date.timezone');
      if (empty($Tzone))
      {
?>
<script> 
  _scAjaxShowMessage({title: '', message: "<?php echo $this->Ini->Nm_lang['lang_errm_tz']; ?>", isModal: false, timeout: 0, showButton: false, buttonLabel: "Ok", topPos: 0, leftPos: 0, width: 0, height: 0, redirUrl: "", redirTarget: "", redirParam: "", showClose: true, showBodyIcon: false, isToast: false, toastPos: ""});
</script> 
<?php
      }
?>
<script> 
<?php
  $nm_sc_blocos_da_pag = array(0,1,2,3,4,5,6,7,8,9);

  foreach ($this->Ini->nm_hidden_blocos as $bloco => $hidden)
  {
      if ($hidden == "off" && in_array($bloco, $nm_sc_blocos_da_pag))
      {
          echo "document.getElementById('hidden_bloco_" . $bloco . "').style.visibility = 'hidden';";
          if (isset($nm_sc_blocos_aba[$bloco]))
          {
               echo "document.getElementById('id_tabs_" . $nm_sc_blocos_aba[$bloco] . "_" . $bloco . "').style.display = 'none';";
          }
      }
  }
?>
$(window).bind("load", function() {
<?php
  $nm_sc_blocos_da_pag = array(0,1,2,3,4,5,6,7,8,9);

  foreach ($this->Ini->nm_hidden_blocos as $bloco => $hidden)
  {
      if ($hidden == "off" && in_array($bloco, $nm_sc_blocos_da_pag))
      {
          echo "document.getElementById('hidden_bloco_" . $bloco . "').style.display = 'none';";
          echo "document.getElementById('hidden_bloco_" . $bloco . "').style.visibility = '';";
      }
  }
?>
});
</script> 
<script>
<?php
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_egreso_mob']['masterValue']))
{
    if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_egreso_mob']['dashboard_info']['under_dashboard']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_egreso_mob']['dashboard_info']['under_dashboard']) {
?>
var dbParentFrame = $(parent.document).find("[name='<?php echo $_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_egreso_mob']['dashboard_info']['parent_widget']; ?>']");
if (dbParentFrame && dbParentFrame[0] && dbParentFrame[0].contentWindow.scAjaxDetailValue)
{
<?php
        foreach ($_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_egreso_mob']['masterValue'] as $cmp_master => $val_master)
        {
?>
    dbParentFrame[0].contentWindow.scAjaxDetailValue('<?php echo $cmp_master ?>', '<?php echo $val_master ?>');
<?php
        }
        unset($_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_egreso_mob']['masterValue']);
?>
}
<?php
    }
    else {
?>
if (parent && parent.scAjaxDetailValue)
{
<?php
        foreach ($_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_egreso_mob']['masterValue'] as $cmp_master => $val_master)
        {
?>
    parent.scAjaxDetailValue('<?php echo $cmp_master ?>', '<?php echo $val_master ?>');
<?php
        }
        unset($_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_egreso_mob']['masterValue']);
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
  if ("id_banco" == sFldName)
  {
    document.getElementById("head_mark_id_banco_0").innerHTML = sFldValue;
  }
}
</script>
<?php
if (isset($_POST['master_nav']) && 'on' == $_POST['master_nav'])
{
    if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_egreso_mob']['dashboard_info']['under_dashboard']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_egreso_mob']['dashboard_info']['under_dashboard']) {
?>
<script>
 var dbParentFrame = $(parent.document).find("[name='<?php echo $_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_egreso_mob']['dashboard_info']['parent_widget']; ?>']");
 dbParentFrame[0].contentWindow.scAjaxDetailStatus("form_bancos_egreso_mob");
</script>
<?php
    }
    else {
        $sTamanhoIframe = isset($_POST['sc_ifr_height']) && '' != $_POST['sc_ifr_height'] ? '"' . $_POST['sc_ifr_height'] . '"' : '$(document).innerHeight()';
?>
<script>
 parent.scAjaxDetailStatus("form_bancos_egreso_mob");
 parent.scAjaxDetailHeight("form_bancos_egreso_mob", <?php echo $sTamanhoIframe; ?>);
</script>
<?php
    }
}
elseif (isset($_GET['script_case_detail']) && 'Y' == $_GET['script_case_detail'])
{
    if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_egreso_mob']['dashboard_info']['under_dashboard']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_egreso_mob']['dashboard_info']['under_dashboard']) {
    }
    else {
    $sTamanhoIframe = isset($_GET['sc_ifr_height']) && '' != $_GET['sc_ifr_height'] ? '"' . $_GET['sc_ifr_height'] . '"' : '$(document).innerHeight()';
?>
<script>
 if (0 == <?php echo $sTamanhoIframe; ?>) {
  setTimeout(function() {
   parent.scAjaxDetailHeight("form_bancos_egreso_mob", <?php echo $sTamanhoIframe; ?>);
  }, 100);
 }
 else {
  parent.scAjaxDetailHeight("form_bancos_egreso_mob", <?php echo $sTamanhoIframe; ?>);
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
if ($this->lig_edit_lookup && isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_egreso_mob']['sc_modal']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_egreso_mob']['sc_modal'])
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
		if ($("#sc_b_del_t.sc-unique-btn-12").length && $("#sc_b_del_t.sc-unique-btn-12").is(":visible")) {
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
		if ($("#sc_b_new_t.sc-unique-btn-13").length && $("#sc_b_new_t.sc-unique-btn-13").is(":visible")) {
			nm_move ('novo');
			 return;
		}
		if ($("#sc_b_ins_t.sc-unique-btn-14").length && $("#sc_b_ins_t.sc-unique-btn-14").is(":visible")) {
			nm_atualiza ('incluir');
			 return;
		}
	}
	function scBtnFn_sys_separator() {
		if ($("#sys_separator.sc-unique-btn-4").length && $("#sys_separator.sc-unique-btn-4").is(":visible")) {
			return false;
			 return;
		}
		if ($("#sys_separator.sc-unique-btn-6").length && $("#sys_separator.sc-unique-btn-6").is(":visible")) {
			return false;
			 return;
		}
		if ($("#sys_separator.sc-unique-btn-8").length && $("#sys_separator.sc-unique-btn-8").is(":visible")) {
			return false;
			 return;
		}
		if ($("#sys_separator.sc-unique-btn-9").length && $("#sys_separator.sc-unique-btn-9").is(":visible")) {
			return false;
			 return;
		}
		if ($("#sys_separator.sc-unique-btn-15").length && $("#sys_separator.sc-unique-btn-15").is(":visible")) {
			return false;
			 return;
		}
		if ($("#sys_separator.sc-unique-btn-17").length && $("#sys_separator.sc-unique-btn-17").is(":visible")) {
			return false;
			 return;
		}
		if ($("#sys_separator.sc-unique-btn-19").length && $("#sys_separator.sc-unique-btn-19").is(":visible")) {
			return false;
			 return;
		}
		if ($("#sys_separator.sc-unique-btn-20").length && $("#sys_separator.sc-unique-btn-20").is(":visible")) {
			return false;
			 return;
		}
	}
	function scBtnFn_sys_format_alt() {
		if ($("#sc_b_upd_t.sc-unique-btn-5").length && $("#sc_b_upd_t.sc-unique-btn-5").is(":visible")) {
			nm_atualiza ('alterar');
			 return;
		}
		if ($("#sc_b_upd_t.sc-unique-btn-16").length && $("#sc_b_upd_t.sc-unique-btn-16").is(":visible")) {
			nm_atualiza ('alterar');
			 return;
		}
	}
	function scBtnFn_sys_format_cnl() {
		if ($("#sc_b_sai_t.sc-unique-btn-7").length && $("#sc_b_sai_t.sc-unique-btn-7").is(":visible")) {
			<?php echo $this->NM_cancel_insert_new ?> document.F5.submit();
			 return;
		}
		if ($("#sc_b_sai_t.sc-unique-btn-18").length && $("#sc_b_sai_t.sc-unique-btn-18").is(":visible")) {
			<?php echo $this->NM_cancel_insert_new ?> document.F5.submit();
			 return;
		}
	}
	function scBtnFn_btn_imprimir() {
		if ($("#sc_btn_imprimir_top").length && $("#sc_btn_imprimir_top").is(":visible")) {
			sc_btn_btn_imprimir()
			 return;
		}
	}
	function scBtnFn_btn_imprimir_media_carta() {
		if ($("#sc_btn_imprimir_media_carta_top").length && $("#sc_btn_imprimir_media_carta_top").is(":visible")) {
			sc_btn_btn_imprimir_media_carta()
			 return;
		}
	}
	function scBtnFn_btn_terminar() {
		if ($("#sc_btn_terminar_top").length && $("#sc_btn_terminar_top").is(":visible")) {
			sc_btn_btn_terminar()
			 return;
		}
	}
	function scBtnFn_btn_volver() {
		if ($("#sc_btn_volver_top").length && $("#sc_btn_volver_top").is(":visible")) {
			sc_btn_btn_volver()
			 return;
		}
	}
	function scBtnFn_sys_format_fim() {
		if ($("#sc_b_fim_b.sc-unique-btn-10").length && $("#sc_b_fim_b.sc-unique-btn-10").is(":visible")) {
			nm_move ('final');
			 return;
		}
		if ($("#sc_b_fim_b.sc-unique-btn-21").length && $("#sc_b_fim_b.sc-unique-btn-21").is(":visible")) {
			nm_move ('final');
			 return;
		}
	}
	function scBtnFn_sys_format_sai_modal() {
		if ($("#sc_b_sai_b.sc-unique-btn-11").length && $("#sc_b_sai_b.sc-unique-btn-11").is(":visible")) {
			scFormClose_F6('<?php echo $nm_url_saida; ?>'); return false;
			 return;
		}
		if ($("#sc_b_sai_b.sc-unique-btn-22").length && $("#sc_b_sai_b.sc-unique-btn-22").is(":visible")) {
			scFormClose_F6('<?php echo $nm_url_saida; ?>'); return false;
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
<iframe id="sc-id-download-iframe" name="sc_name_download_iframe" style="display: none"></iframe>
<?php
$_SESSION['sc_session'][$this->Ini->sc_page]['form_bancos_egreso_mob']['buttonStatus'] = $this->nmgp_botoes;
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
