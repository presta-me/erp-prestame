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
 <TITLE><?php if ('novo' == $this->nmgp_opcao) { echo strip_tags("Crear ingreso de caja"); } else { echo strip_tags("Nuevo ingreso de caja"); } ?></TITLE>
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
 if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_io_caja_ingreso_mob']['embutida_pdf']))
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
<?php
   include_once("../_lib/css/" . $this->Ini->str_schema_all . "_tab.php");
 }
?>
 <link rel="stylesheet" type="text/css" href="<?php echo $this->Ini->path_link ?>form_io_caja_ingreso/form_io_caja_ingreso_<?php echo strtolower($_SESSION['scriptcase']['reg_conf']['css_dir']) ?>.css" />

<script>
var scFocusFirstErrorField = false;
var scFocusFirstErrorName  = "<?php echo $this->scFormFocusErrorName; ?>";
</script>

<?php
include_once("form_io_caja_ingreso_mob_sajax_js.php");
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
 } // recargar_detalles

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
     if (F_name == "cre_terceros")
     {
        $('select[name="cre_terceros"]').prop("disabled", F_opc);
        if (F_opc == "disabled" || F_opc == true) {
            $('select[name="cre_terceros"]').addClass("scFormInputDisabled");
        }
        else {
            $('select[name="cre_terceros"]').removeClass("scFormInputDisabled");
        }
     }
  }
 } // nm_field_disabled
<?php

include_once('form_io_caja_ingreso_mob_jquery.php');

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

<?php
if ('' == $this->scFormFocusErrorName)
{
?>
  scFocusField('fecha');

<?php
}
?>
  addAutocomplete(this);

  $("#hidden_bloco_2,#hidden_bloco_3,#hidden_bloco_4,#hidden_bloco_5").each(function() {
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
   function SC_btn_grp_text() {
      $(".scBtnGrpText").mouseover(function() { $(this).addClass("scBtnGrpTextOver"); }).mouseout(function() { $(this).removeClass("scBtnGrpTextOver"); });
   };
 if($(".sc-ui-block-control").length) {
  preloadBlock = new Image();
  preloadBlock.src = "<?php echo $this->Ini->path_icones; ?>/" + sc_blockExp;
 }

 var show_block = {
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
    if ("hidden_bloco_2" == block_id) {
      scAjaxDetailHeight("form_io_caja_asiento_manual", $($("#nmsc_iframe_liga_form_io_caja_asiento_manual")[0].contentWindow.document).innerHeight());
    }
    if ("hidden_bloco_3" == block_id) {
      scAjaxDetailHeight("form_io_caja_detalle", $($("#nmsc_iframe_liga_form_io_caja_detalle")[0].contentWindow.document).innerHeight());
    }
    if ("hidden_bloco_5" == block_id) {
      scAjaxDetailHeight("form_io_caja_pagos", $($("#nmsc_iframe_liga_form_io_caja_pagos")[0].contentWindow.document).innerHeight());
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


  $(".sc-ui-autocomp-centro_costo", elem).on("focus", function() {
   var sId = $(this).attr("id").substr(6);
   scEventControl_data[sId]["autocomp"] = true;
  }).on("blur", function() {
   var sId = $(this).attr("id").substr(6), sRow = "centro_costo" != sId ? sId.substr(12) : "";
   if ("" == $(this).val()) {
    var hasChanged = "" != $("#id_sc_field_" + sId).val();
    $("#id_sc_field_" + sId).val("");
    if (hasChanged) {
     if ('function' == typeof do_ajax_form_io_caja_ingreso_mob_event_centro_costo_onchange) { do_ajax_form_io_caja_ingreso_mob_event_centro_costo_onchange(sRow); }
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
     url: "form_io_caja_ingreso_mob.php",
     dataType: "json",
     data: {
      term: request.term,
      nmgp_opcao: "ajax_autocomp",
      nmgp_parms: "NM_ajax_opcao?#?autocomp_centro_costo",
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
    var sId = $(this).attr("id").substr(6), sRow = 'centro_costo' != sId ? sId.substr(12) : '';
    $("#id_sc_field_" + sId).val(ui.item.value);
    $(this).val(ui.item.label);
    event.preventDefault();
   },
   select: function (event, ui) {
    var sId = $(this).attr("id").substr(6), sRow = 'centro_costo' != sId ? sId.substr(12) : '';
    $("#id_sc_field_" + sId).val(ui.item.value);
    $(this).val(ui.item.label);
    event.preventDefault();
    $("#id_sc_field_" + sId).trigger("focus");
   }
  });
  $("#id_ac_centro_costo", elem).on("focus", function() {
    $("#id_sc_field_centro_costo").trigger("focus");
  }).on("blur", function() {
    $("#id_sc_field_centro_costo").trigger("blur");
  });

  $(".sc-ui-autocomp-tercero", elem).on("focus", function() {
   var sId = $(this).attr("id").substr(6);
   scEventControl_data[sId]["autocomp"] = true;
  }).on("blur", function() {
   var sId = $(this).attr("id").substr(6), sRow = "tercero" != sId ? sId.substr(7) : "";
   if ("" == $(this).val()) {
    var hasChanged = "" != $("#id_sc_field_" + sId).val();
    $("#id_sc_field_" + sId).val("");
    if (hasChanged) {
     do_ajax_form_io_caja_ingreso_mob_refresh_tercero(sRow);
     if ('function' == typeof do_ajax_form_io_caja_ingreso_mob_event_tercero_onchange) { do_ajax_form_io_caja_ingreso_mob_event_tercero_onchange(sRow); }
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
     url: "form_io_caja_ingreso_mob.php",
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
   change: function (event, ui) {
    var sId = $(this).attr("id").substr(6), sRow = 'tercero' != sId ? sId.substr(7) : '';
    if ("" == $(this).val()) {
     do_ajax_form_io_caja_ingreso_mob_event_tercero_onchange(sRow);
    }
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
    do_ajax_form_io_caja_ingreso_mob_event_tercero_onchange(sRow);
    do_ajax_form_io_caja_ingreso_mob_refresh_tercero(sRow);
    event.preventDefault();
    $("#id_sc_field_" + sId).trigger("focus");
   }
  });
  $("#id_ac_tercero", elem).on("focus", function() {
    $("#id_sc_field_tercero").trigger("focus");
  }).on("blur", function() {
    $("#id_sc_field_tercero").trigger("blur");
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
     if ('function' == typeof do_ajax_form_io_caja_ingreso_mob_event_prefijo_onchange) { do_ajax_form_io_caja_ingreso_mob_event_prefijo_onchange(sRow); }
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
     url: "form_io_caja_ingreso_mob.php",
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
}
</script>
</HEAD>
<?php
$str_iframe_body = ('F' == $_SESSION['sc_session'][$this->Ini->sc_page]['form_io_caja_ingreso_mob']['run_iframe'] || 'R' == $_SESSION['sc_session'][$this->Ini->sc_page]['form_io_caja_ingreso_mob']['run_iframe']) ? 'margin: 2px;' : '';
 if (isset($_SESSION['nm_aba_bg_color']))
 {
     $this->Ini->cor_bg_grid = $_SESSION['nm_aba_bg_color'];
     $this->Ini->img_fun_pag = $_SESSION['nm_aba_bg_img'];
 }
if ($GLOBALS["erro_incl"] == 1)
{
    $this->nmgp_opcao = "novo";
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_io_caja_ingreso_mob']['opc_ant'] = "novo";
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_io_caja_ingreso_mob']['recarga'] = "novo";
}
if (empty($_SESSION['sc_session'][$this->Ini->sc_page]['form_io_caja_ingreso_mob']['recarga']))
{
    $opcao_botoes = $this->nmgp_opcao;
}
else
{
    $opcao_botoes = $_SESSION['sc_session'][$this->Ini->sc_page]['form_io_caja_ingreso_mob']['recarga'];
}
    $remove_margin = isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_io_caja_ingreso_mob']['dashboard_info']['remove_margin']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_io_caja_ingreso_mob']['dashboard_info']['remove_margin'] ? 'margin: 0; ' : '';
    $remove_border = '';
    $vertical_center = '';
?>
<body class="scFormPage" style="<?php echo $remove_margin . $str_iframe_body . $vertical_center; ?>">
<?php

if (isset($_SESSION['scriptcase']['form_io_caja_ingreso']['error_buffer']) && '' != $_SESSION['scriptcase']['form_io_caja_ingreso']['error_buffer'])
{
    echo $_SESSION['scriptcase']['form_io_caja_ingreso']['error_buffer'];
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
 include_once("form_io_caja_ingreso_mob_js0.php");
?>
<script type="text/javascript"> 
nmdg_enter_tab = true;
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
               action="form_io_caja_ingreso_mob.php" 
               onsubmit="return false;" 
               target="_self">
<input type="hidden" name="nmgp_url_saida" value="">
<?php
if ('novo' == $this->nmgp_opcao || 'incluir' == $this->nmgp_opcao)
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_io_caja_ingreso_mob']['insert_validation'] = md5(time() . rand(1, 99999));
?>
<input type="hidden" name="nmgp_ins_valid" value="<?php echo $_SESSION['sc_session'][$this->Ini->sc_page]['form_io_caja_ingreso_mob']['insert_validation']; ?>">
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
<input type="hidden" name="id_caja" value="<?php  echo $this->form_encode_input($this->id_caja) ?>">
<input type="hidden" name="_sc_force_mobile" id="sc-id-mobile-control" value="" />
<?php
$_SESSION['scriptcase']['error_span_title']['form_io_caja_ingreso_mob'] = $this->Ini->Error_icon_span;
$_SESSION['scriptcase']['error_icon_title']['form_io_caja_ingreso_mob'] = '' != $this->Ini->Err_ico_title ? $this->Ini->path_icones . '/' . $this->Ini->Err_ico_title : '';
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
  if (!$this->Embutida_call && (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_io_caja_ingreso_mob']['mostra_cab']) || $_SESSION['sc_session'][$this->Ini->sc_page]['form_io_caja_ingreso_mob']['mostra_cab'] != "N") && (!$_SESSION['sc_session'][$this->Ini->sc_page]['form_io_caja_ingreso_mob']['dashboard_info']['under_dashboard'] || !$_SESSION['sc_session'][$this->Ini->sc_page]['form_io_caja_ingreso_mob']['dashboard_info']['compact_mode'] || $_SESSION['sc_session'][$this->Ini->sc_page]['form_io_caja_ingreso_mob']['dashboard_info']['maximized']))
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
        	<td id="lin1_col1" class="scFormHeaderFont"><span><?php if ($this->nmgp_opcao == "novo") { echo "Crear ingreso de caja"; } else { echo "Nuevo ingreso de caja"; } ?></span></td>
            <td id="lin1_col2" class="scFormHeaderFont"><span><span id="head_mark_serial_0"><?php echo $this->serial ?></span></span></td>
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
if (($this->Embutida_form || !$this->Embutida_call || $this->Grid_editavel || $this->Embutida_multi || ($this->Embutida_call && 'on' == $_SESSION['sc_session'][$this->Ini->sc_page]['form_io_caja_ingreso_mob']['embutida_liga_form_btn_nav'])) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_io_caja_ingreso_mob']['run_iframe'] != "F" && $_SESSION['sc_session'][$this->Ini->sc_page]['form_io_caja_ingreso_mob']['run_iframe'] != "R")
{
?>
    <table style="border-collapse: collapse; border-width: 0px; width: 100%"><tr><td class="scFormToolbar" style="padding: 0px; spacing: 0px">
    <table style="border-collapse: collapse; border-width: 0px; width: 100%">
    <tr> 
     <td nowrap align="left" valign="middle" width="33%" class="scFormToolbarPadding"> 
<?php
}
if (($this->Embutida_form || !$this->Embutida_call || $this->Grid_editavel || $this->Embutida_multi || ($this->Embutida_call && 'on' == $_SESSION['sc_session'][$this->Ini->sc_page]['form_io_caja_ingreso_mob']['embutida_liga_form_btn_nav'])) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_io_caja_ingreso_mob']['run_iframe'] != "F" && $_SESSION['sc_session'][$this->Ini->sc_page]['form_io_caja_ingreso_mob']['run_iframe'] != "R")
{
    $NM_btn = false;
    if ($opcao_botoes != "novo") {
        $sCondStyle = ($this->nmgp_botoes['delete'] == "on") ? '' : 'display: none;';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "bexcluir", "scBtnFn_sys_format_exc()", "scBtnFn_sys_format_exc()", "sc_b_del_t", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "__NM_HINT__ (Ctrl + Delete)", "sc-unique-btn-9", "", "");?>
 
<?php
        $NM_btn = true;
    }
?> 
     </td> 
     <td nowrap align="center" valign="middle" width="33%" class="scFormToolbarPadding"> 
<?php 
        $sCondStyle = '';
?>
       <?php
if (is_file($this->Ini->root . $this->Ini->path_img_global . $this->Ini->Img_sep_form))
{
    if ($NM_btn)
    {
        $NM_btn = false;
        $NM_ult_sep = "NM_sep_4";
        echo "<img id=\"NM_sep_4\" style=\"vertical-align: middle\" src=\"" . $this->Ini->path_botoes . $this->Ini->Img_sep_form . "\" />";
    }
}
?>
 
<?php
        $sCondStyle = '';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "group_group_1", "scBtnGrpShow('group_1_t')", "scBtnGrpShow('group_1_t')", "sc_btgp_btn_group_1_t", "", "Imprimir", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "Imprimir ingreso", "", "", "__sc_grp__");?>
 
<?php
echo nmButtonGroupTableOutput($this->arr_buttons, "group_group_1", 'group_1', 't', 'button', 'ini');
    if ($opcao_botoes != "novo") {
        $sCondStyle = ($this->nmgp_botoes['btn_imprimir'] == "on") ? '' : 'display: none;';
?>
         <div class="scBtnGrpText scBtnGrpClick"  style="<?php echo $sCondStyle; ?>" id="gbl_sc_btn_imprimir_top">
<?php echo nmButtonOutput($this->arr_buttons, "btn_imprimir", "scBtnFn_btn_imprimir()", "scBtnFn_btn_imprimir()", "sc_btn_imprimir_top", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "", "", "", "group_1");?>
  </div>
 
<?php
        $NM_btn = true;
    }
    if ($opcao_botoes != "novo") {
        $sCondStyle = ($this->nmgp_botoes['imprimir_tiquete'] == "on") ? '' : 'display: none;';
?>
         <div class="scBtnGrpText scBtnGrpClick"  style="<?php echo $sCondStyle; ?>" id="gbl_sc_imprimir_tiquete_top">
<?php echo nmButtonOutput($this->arr_buttons, "imprimir_tiquete", "scBtnFn_imprimir_tiquete()", "scBtnFn_imprimir_tiquete()", "sc_imprimir_tiquete_top", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "", "", "", "group_1");?>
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
        $NM_ult_sep = "NM_sep_5";
        echo "<img id=\"NM_sep_5\" style=\"vertical-align: middle\" src=\"" . $this->Ini->path_botoes . $this->Ini->Img_sep_form . "\" />";
    }
}
?>
 
<?php
?> 
     </td> 
     <td nowrap align="right" valign="middle" width="33%" class="scFormToolbarPadding"> 
<?php 
    if ($opcao_botoes != "novo") {
        $sCondStyle = ($this->nmgp_botoes['new'] == "on") ? '' : 'display: none;';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "bnovo", "scBtnFn_sys_format_inc()", "scBtnFn_sys_format_inc()", "sc_b_new_t", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "__NM_HINT__ (Ctrl + Enter)", "sc-unique-btn-12", "", "");?>
 
<?php
        $NM_btn = true;
    }
    if (($opcao_botoes == "novo") && (!$this->Embutida_call || $this->sc_evento == "novo" || $this->sc_evento == "insert" || $this->sc_evento == "incluir")) {
        $sCondStyle = ($this->nmgp_botoes['insert'] == "on") ? '' : 'display: none;';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "bincluir", "scBtnFn_sys_format_inc()", "scBtnFn_sys_format_inc()", "sc_b_ins_t", "", "Guardar y Continuar", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "__NM_HINT__ (Ctrl + Enter)", "sc-unique-btn-13", "", "");?>
 
<?php
        $NM_btn = true;
    }
    if ($opcao_botoes != "novo") {
        $sCondStyle = ($this->nmgp_botoes['update'] == "on") ? '' : 'display: none;';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "balterar", "scBtnFn_sys_format_alt()", "scBtnFn_sys_format_alt()", "sc_b_upd_t", "", "Actualizar", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "__NM_HINT__ (Ctrl + S)", "sc-unique-btn-14", "", "");?>
 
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
    if ($opcao_botoes != "novo") {
        $sCondStyle = ($this->nmgp_botoes['btn_finalizar'] == "on") ? '' : 'display: none;';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "btn_finalizar", "scBtnFn_btn_finalizar()", "scBtnFn_btn_finalizar()", "sc_btn_finalizar_top", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "", "", "", "");?>
 
<?php
        $NM_btn = true;
    }
    if ($opcao_botoes != "novo") {
        $sCondStyle = ($this->nmgp_botoes['Atras'] == "on") ? '' : 'display: none;';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "atras", "scBtnFn_Atras()", "scBtnFn_Atras()", "sc_Atras_top", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "", "", "", "");?>
 
<?php
        $NM_btn = true;
    }
    if (isset($this->NMSC_modal) && $this->NMSC_modal == "ok") {
        $sCondStyle = '';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "bsair", "scBtnFn_sys_format_sai_modal()", "scBtnFn_sys_format_sai_modal()", "sc_b_sai_t", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "__NM_HINT__ (Alt + Q)", "sc-unique-btn-16", "", "");?>
 
<?php
        $NM_btn = true;
    }
}
if (($this->Embutida_form || !$this->Embutida_call || $this->Grid_editavel || $this->Embutida_multi || ($this->Embutida_call && 'on' == $_SESSION['sc_session'][$this->Ini->sc_page]['form_io_caja_ingreso_mob']['embutida_liga_form_btn_nav'])) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_io_caja_ingreso_mob']['run_iframe'] != "F" && $_SESSION['sc_session'][$this->Ini->sc_page]['form_io_caja_ingreso_mob']['run_iframe'] != "R")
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
       if (!empty($_SESSION['sc_session'][$this->Ini->sc_page]['form_io_caja_ingreso_mob']['where_filter']))
       {
           $_SESSION['sc_session'][$this->Ini->sc_page]['form_io_caja_ingreso_mob']['empty_filter'] = true;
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
   if (!isset($this->nmgp_cmp_hidden['mov_inventario']))
   {
       $this->nmgp_cmp_hidden['mov_inventario'] = 'off';
   }
   if (!isset($this->nmgp_cmp_hidden['prefijo']))
   {
       $this->nmgp_cmp_hidden['prefijo'] = 'off';
   }
   if (!isset($this->nmgp_cmp_hidden['movimiento']))
   {
       $this->nmgp_cmp_hidden['movimiento'] = 'off';
   }
?>
<TABLE align="center" id="hidden_bloco_0" class="scFormTable<?php echo $this->classes_100perc_fields['table'] ?>" width="100%" style="height: 100%; border-collapse: inherit;">   <tr>


    <TD colspan="1" height="20" class="scFormBlock">
     <TABLE style="padding: 0px; spacing: 0px; border-width: 0px;" width="100%" height="100%">
      <TR>
       <TD align="" valign="" class="scFormBlockFont">Informacion general</TD>
       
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

    <TD class="scFormDataOdd css_serial_line" id="hidden_field_data_serial" style="<?php echo $sStyleHidden_serial; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_serial_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_serial_label" style=""><span id="id_label_serial"><?php echo $this->nm_new_label['serial']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["serial"]) &&  $this->nmgp_cmp_readonly["serial"] == "on") { 

 ?>
<input type="hidden" name="serial" value="<?php echo $this->form_encode_input($serial) . "\">" . $serial . ""; ?>
<?php } else { ?>
<span id="id_read_on_serial" class="sc-ui-readonly-serial css_serial_line" style="<?php echo $sStyleReadLab_serial; ?>"><?php echo $this->form_format_readonly("serial", $this->form_encode_input($this->serial)); ?></span><span id="id_read_off_serial" class="css_read_off_serial<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_serial; ?>">
 <input class="sc-js-input scFormObjectOdd css_serial_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_serial" type=text name="serial" value="<?php echo $this->form_encode_input($serial) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=50"; } ?> maxlength=100 alt="{datatype: 'text', maxLength: 100, allowedChars: '<?php echo $this->allowedCharsCharset("") ?>', lettersCase: '', enterTab: true, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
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
   $old_dt_fecha = $this->fecha;
   if (strlen($this->fecha_hora) > 8 ) {$this->fecha_hora = substr($this->fecha_hora, 0, 8);}
   $this->fecha .= ' ' . $this->fecha_hora;
   $this->fecha  = trim($this->fecha);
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

    <TD class="scFormDataOdd css_fecha_line" id="hidden_field_data_fecha" style="<?php echo $sStyleHidden_fecha; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_fecha_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_fecha_label" style=""><span id="id_label_fecha"><?php echo $this->nm_new_label['fecha']; ?></span><?php if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_io_caja_ingreso_mob']['php_cmp_required']['fecha']) || $_SESSION['sc_session'][$this->Ini->sc_page]['form_io_caja_ingreso_mob']['php_cmp_required']['fecha'] == "on") { ?> <span class="scFormRequiredOdd">*</span> <?php }?></span><br>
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
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=20"; } ?> alt="{datatype: 'datetime', dateSep: '<?php echo $this->field_config['fecha']['date_sep']; ?>', dateFormat: '<?php echo $this->field_config['fecha']['date_format']; ?>', timeSep: '<?php echo $this->field_config['fecha']['time_sep']; ?>', enterTab: true, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span>
</span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_fecha_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_fecha_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>
<?php
   $this->fecha = $old_dt_fecha;
?>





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

    <TD class="scFormDataOdd css_subcentro_line" id="hidden_field_data_subcentro" style="<?php echo $sStyleHidden_subcentro; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_subcentro_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_subcentro_label" style=""><span id="id_label_subcentro"><?php echo $this->nm_new_label['subcentro']; ?></span><?php if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_io_caja_ingreso_mob']['php_cmp_required']['subcentro']) || $_SESSION['sc_session'][$this->Ini->sc_page]['form_io_caja_ingreso_mob']['php_cmp_required']['subcentro'] == "on") { ?> <span class="scFormRequiredOdd">*</span> <?php }?></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["subcentro"]) &&  $this->nmgp_cmp_readonly["subcentro"] == "on") { 
 
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_io_caja_ingreso_mob']['Lookup_subcentro']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_io_caja_ingreso_mob']['Lookup_subcentro'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_io_caja_ingreso_mob']['Lookup_subcentro']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_io_caja_ingreso_mob']['Lookup_subcentro'] = array(); 
}
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_io_caja_ingreso_mob']['Lookup_subcentro']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_io_caja_ingreso_mob']['Lookup_subcentro'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_io_caja_ingreso_mob']['Lookup_subcentro']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_io_caja_ingreso_mob']['Lookup_subcentro'] = array(); 
    }

   $old_value_fecha = $this->fecha;
   $old_value_fecha_hora = $this->fecha_hora;
   $old_value_tercero = $this->tercero;
   $old_value_valor = $this->valor;
   $old_value_mov_inventario = $this->mov_inventario;
   $old_value_saldo_actual = $this->saldo_actual;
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
   $old_value_dife = $this->dife;
   $old_value_total = $this->total;
   $old_value_tot_saldo = $this->tot_saldo;
   $old_value_centro_costo = $this->centro_costo;
   $old_value_movimiento = $this->movimiento;
   $this->nm_tira_formatacao();
   $this->nm_converte_datas(false);


   $unformatted_value_fecha = $this->fecha;
   $unformatted_value_fecha_hora = $this->fecha_hora;
   $unformatted_value_tercero = $this->tercero;
   $unformatted_value_valor = $this->valor;
   $unformatted_value_mov_inventario = $this->mov_inventario;
   $unformatted_value_saldo_actual = $this->saldo_actual;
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
   $unformatted_value_dife = $this->dife;
   $unformatted_value_total = $this->total;
   $unformatted_value_tot_saldo = $this->tot_saldo;
   $unformatted_value_centro_costo = $this->centro_costo;
   $unformatted_value_movimiento = $this->movimiento;

   $nm_comando = "select SC.id, concat(SC.codigo,'   ', SC.nombre)  FROM empresa_subcentrocosto as SC  WHERE SC.estado=0  order by SC.nombre";

   $this->fecha = $old_value_fecha;
   $this->fecha_hora = $old_value_fecha_hora;
   $this->tercero = $old_value_tercero;
   $this->valor = $old_value_valor;
   $this->mov_inventario = $old_value_mov_inventario;
   $this->saldo_actual = $old_value_saldo_actual;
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
   $this->dife = $old_value_dife;
   $this->total = $old_value_total;
   $this->tot_saldo = $old_value_tot_saldo;
   $this->centro_costo = $old_value_centro_costo;
   $this->movimiento = $old_value_movimiento;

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
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_io_caja_ingreso_mob']['Lookup_subcentro'][] = $rs->fields[0];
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
   echo " <span id=\"idAjaxSelect_subcentro\" class=\"" . $this->classes_100perc_fields['span_select'] . "\"><select class=\"sc-js-input scFormObjectOdd css_subcentro_obj" . $this->classes_100perc_fields['input'] . "\" style=\"\" id=\"id_sc_field_subcentro\" name=\"subcentro\" size=\"1\" alt=\"{type: 'select', enterTab: true}\">" ; 
   echo "\r" ; 
   $_SESSION['sc_session'][$this->Ini->sc_page]['form_io_caja_ingreso_mob']['Lookup_subcentro'][] = ''; 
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

    <TD class="scFormDataOdd css_mov_dinamico_line" id="hidden_field_data_mov_dinamico" style="<?php echo $sStyleHidden_mov_dinamico; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_mov_dinamico_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_mov_dinamico_label" style=""><span id="id_label_mov_dinamico"><?php echo $this->nm_new_label['mov_dinamico']; ?></span><?php if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_io_caja_ingreso_mob']['php_cmp_required']['mov_dinamico']) || $_SESSION['sc_session'][$this->Ini->sc_page]['form_io_caja_ingreso_mob']['php_cmp_required']['mov_dinamico'] == "on") { ?> <span class="scFormRequiredOdd">*</span> <?php }?></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["mov_dinamico"]) &&  $this->nmgp_cmp_readonly["mov_dinamico"] == "on") { 
 
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_io_caja_ingreso_mob']['Lookup_mov_dinamico']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_io_caja_ingreso_mob']['Lookup_mov_dinamico'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_io_caja_ingreso_mob']['Lookup_mov_dinamico']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_io_caja_ingreso_mob']['Lookup_mov_dinamico'] = array(); 
}
if ($this->subcentro != "")
{ 
   $this->nm_clear_val("subcentro");
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_io_caja_ingreso_mob']['Lookup_mov_dinamico']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_io_caja_ingreso_mob']['Lookup_mov_dinamico'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_io_caja_ingreso_mob']['Lookup_mov_dinamico']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_io_caja_ingreso_mob']['Lookup_mov_dinamico'] = array(); 
    }

   $old_value_fecha = $this->fecha;
   $old_value_fecha_hora = $this->fecha_hora;
   $old_value_tercero = $this->tercero;
   $old_value_valor = $this->valor;
   $old_value_mov_inventario = $this->mov_inventario;
   $old_value_saldo_actual = $this->saldo_actual;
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
   $old_value_dife = $this->dife;
   $old_value_total = $this->total;
   $old_value_tot_saldo = $this->tot_saldo;
   $old_value_centro_costo = $this->centro_costo;
   $old_value_movimiento = $this->movimiento;
   $this->nm_tira_formatacao();
   $this->nm_converte_datas(false);


   $unformatted_value_fecha = $this->fecha;
   $unformatted_value_fecha_hora = $this->fecha_hora;
   $unformatted_value_tercero = $this->tercero;
   $unformatted_value_valor = $this->valor;
   $unformatted_value_mov_inventario = $this->mov_inventario;
   $unformatted_value_saldo_actual = $this->saldo_actual;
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
   $unformatted_value_dife = $this->dife;
   $unformatted_value_total = $this->total;
   $unformatted_value_tot_saldo = $this->tot_saldo;
   $unformatted_value_centro_costo = $this->centro_costo;
   $unformatted_value_movimiento = $this->movimiento;

   $nm_comando = "SELECT id, CONCAT(IF(pref <> '',CONCAT(pref,' - '),''),'',descripcion)  FROM movimientos_form where (formulario=9 and (subcentrocosto=$this->subcentro or subcentrocosto='')) and id IN (199,209,729,959,1039,1059,1129)  ORDER BY descripcion";

   $this->fecha = $old_value_fecha;
   $this->fecha_hora = $old_value_fecha_hora;
   $this->tercero = $old_value_tercero;
   $this->valor = $old_value_valor;
   $this->mov_inventario = $old_value_mov_inventario;
   $this->saldo_actual = $old_value_saldo_actual;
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
   $this->dife = $old_value_dife;
   $this->total = $old_value_total;
   $this->tot_saldo = $old_value_tot_saldo;
   $this->centro_costo = $old_value_centro_costo;
   $this->movimiento = $old_value_movimiento;

   $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_comando;
   $_SESSION['scriptcase']['sc_sql_ult_conexao'] = '';
   if ($nm_comando != "" && $rs = $this->Db->Execute($nm_comando))
   {
       while (!$rs->EOF) 
       { 
              $nmgp_def_dados .= $rs->fields[1] . "?#?" ; 
              $nmgp_def_dados .= $rs->fields[0] . "?#?N?@?" ; 
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_io_caja_ingreso_mob']['Lookup_mov_dinamico'][] = $rs->fields[0];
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
   echo " <span id=\"idAjaxSelect_mov_dinamico\" class=\"" . $this->classes_100perc_fields['span_select'] . "\"><select class=\"sc-js-input scFormObjectOdd css_mov_dinamico_obj" . $this->classes_100perc_fields['input'] . "\" style=\"\" id=\"id_sc_field_mov_dinamico\" name=\"mov_dinamico\" size=\"1\" alt=\"{type: 'select', enterTab: true}\">" ; 
   echo "\r" ; 
   $_SESSION['sc_session'][$this->Ini->sc_page]['form_io_caja_ingreso_mob']['Lookup_mov_dinamico'][] = ''; 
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

    <TD class="scFormDataOdd css_tercero_line" id="hidden_field_data_tercero" style="<?php echo $sStyleHidden_tercero; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_tercero_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_tercero_label" style=""><span id="id_label_tercero"><?php echo $this->nm_new_label['tercero']; ?></span><?php if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_io_caja_ingreso_mob']['php_cmp_required']['tercero']) || $_SESSION['sc_session'][$this->Ini->sc_page]['form_io_caja_ingreso_mob']['php_cmp_required']['tercero'] == "on") { ?> <span class="scFormRequiredOdd">*</span> <?php }?></span><br>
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
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_io_caja_ingreso_mob']['Lookup_tercero']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_io_caja_ingreso_mob']['Lookup_tercero'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_io_caja_ingreso_mob']['Lookup_tercero']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_io_caja_ingreso_mob']['Lookup_tercero'] = array(); 
    }

   $old_value_fecha = $this->fecha;
   $old_value_fecha_hora = $this->fecha_hora;
   $old_value_tercero = $this->tercero;
   $old_value_valor = $this->valor;
   $old_value_mov_inventario = $this->mov_inventario;
   $old_value_saldo_actual = $this->saldo_actual;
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
   $old_value_dife = $this->dife;
   $old_value_total = $this->total;
   $old_value_tot_saldo = $this->tot_saldo;
   $old_value_centro_costo = $this->centro_costo;
   $old_value_movimiento = $this->movimiento;
   $this->nm_tira_formatacao();
   $this->nm_converte_datas(false);

   $this->nm_clear_val("tercero");

   $unformatted_value_fecha = $this->fecha;
   $unformatted_value_fecha_hora = $this->fecha_hora;
   $unformatted_value_tercero = $this->tercero;
   $unformatted_value_valor = $this->valor;
   $unformatted_value_mov_inventario = $this->mov_inventario;
   $unformatted_value_saldo_actual = $this->saldo_actual;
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
   $unformatted_value_dife = $this->dife;
   $unformatted_value_total = $this->total;
   $unformatted_value_tot_saldo = $this->tot_saldo;
   $unformatted_value_centro_costo = $this->centro_costo;
   $unformatted_value_movimiento = $this->movimiento;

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
   $aliado_anticipo_ing_val_str = "";
   if (!empty($this->aliado_anticipo_ing))
   {
       if (is_array($this->aliado_anticipo_ing))
       {
           $Tmp_array = $this->aliado_anticipo_ing;
       }
       else
       {
           $Tmp_array = explode(";", $this->aliado_anticipo_ing);
       }
       $aliado_anticipo_ing_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $aliado_anticipo_ing_val_str)
          {
             $aliado_anticipo_ing_val_str .= ", ";
          }
          $aliado_anticipo_ing_val_str .= $Tmp_val_cmp;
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
   $this->tercero = $old_value_tercero;
   $this->valor = $old_value_valor;
   $this->mov_inventario = $old_value_mov_inventario;
   $this->saldo_actual = $old_value_saldo_actual;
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
   $this->dife = $old_value_dife;
   $this->total = $old_value_total;
   $this->tot_saldo = $old_value_tot_saldo;
   $this->centro_costo = $old_value_centro_costo;
   $this->movimiento = $old_value_movimiento;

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
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_io_caja_ingreso_mob']['Lookup_tercero'][] = $rs->fields[0];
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
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=60"; } ?> style="display: none" alt="{datatype: 'integer', maxLength: 11, thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['tercero']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['tercero']['symbol_fmt']; ?>, allowNegative: false, onlyNegative: false, negativePos: <?php echo (4 == $this->field_config['tercero']['format_neg'] ? "'suffix'" : "'prefix'") ?>, alignment: 'left', enterTab: true, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" >
<?php
$aRecData['tercero'] = $this->tercero;
$aLookup = array();
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_io_caja_ingreso_mob']['Lookup_tercero']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_io_caja_ingreso_mob']['Lookup_tercero'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_io_caja_ingreso_mob']['Lookup_tercero']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_io_caja_ingreso_mob']['Lookup_tercero'] = array(); 
    }

   $old_value_fecha = $this->fecha;
   $old_value_fecha_hora = $this->fecha_hora;
   $old_value_tercero = $this->tercero;
   $old_value_valor = $this->valor;
   $old_value_mov_inventario = $this->mov_inventario;
   $old_value_saldo_actual = $this->saldo_actual;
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
   $old_value_dife = $this->dife;
   $old_value_total = $this->total;
   $old_value_tot_saldo = $this->tot_saldo;
   $old_value_centro_costo = $this->centro_costo;
   $old_value_movimiento = $this->movimiento;
   $this->nm_tira_formatacao();
   $this->nm_converte_datas(false);

   $this->nm_clear_val("tercero");

   $unformatted_value_fecha = $this->fecha;
   $unformatted_value_fecha_hora = $this->fecha_hora;
   $unformatted_value_tercero = $this->tercero;
   $unformatted_value_valor = $this->valor;
   $unformatted_value_mov_inventario = $this->mov_inventario;
   $unformatted_value_saldo_actual = $this->saldo_actual;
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
   $unformatted_value_dife = $this->dife;
   $unformatted_value_total = $this->total;
   $unformatted_value_tot_saldo = $this->tot_saldo;
   $unformatted_value_centro_costo = $this->centro_costo;
   $unformatted_value_movimiento = $this->movimiento;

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
   $aliado_anticipo_ing_val_str = "";
   if (!empty($this->aliado_anticipo_ing))
   {
       if (is_array($this->aliado_anticipo_ing))
       {
           $Tmp_array = $this->aliado_anticipo_ing;
       }
       else
       {
           $Tmp_array = explode(";", $this->aliado_anticipo_ing);
       }
       $aliado_anticipo_ing_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $aliado_anticipo_ing_val_str)
          {
             $aliado_anticipo_ing_val_str .= ", ";
          }
          $aliado_anticipo_ing_val_str .= $Tmp_val_cmp;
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
   $this->tercero = $old_value_tercero;
   $this->valor = $old_value_valor;
   $this->mov_inventario = $old_value_mov_inventario;
   $this->saldo_actual = $old_value_saldo_actual;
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
   $this->dife = $old_value_dife;
   $this->total = $old_value_total;
   $this->tot_saldo = $old_value_tot_saldo;
   $this->centro_costo = $old_value_centro_costo;
   $this->movimiento = $old_value_movimiento;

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
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_io_caja_ingreso_mob']['Lookup_tercero'][] = $rs->fields[0];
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
<input type="text" id="id_ac_tercero" name="tercero_autocomp" class="scFormObjectOdd sc-ui-autocomp-tercero sc-js-input css_tercero_obj<?php echo $this->classes_100perc_fields['input'] ?>" size="45" value="<?php echo $sAutocompValue; ?>" alt="{type: 'checkbox', enterTab: true}" /></span><?php } ?>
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
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_io_caja_ingreso_mob']['Lookup_tipo_cuenta']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_io_caja_ingreso_mob']['Lookup_tipo_cuenta'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_io_caja_ingreso_mob']['Lookup_tipo_cuenta']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_io_caja_ingreso_mob']['Lookup_tipo_cuenta'] = array(); 
}
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_io_caja_ingreso_mob']['Lookup_tipo_cuenta']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_io_caja_ingreso_mob']['Lookup_tipo_cuenta'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_io_caja_ingreso_mob']['Lookup_tipo_cuenta']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_io_caja_ingreso_mob']['Lookup_tipo_cuenta'] = array(); 
    }

   $old_value_fecha = $this->fecha;
   $old_value_fecha_hora = $this->fecha_hora;
   $old_value_tercero = $this->tercero;
   $old_value_valor = $this->valor;
   $old_value_mov_inventario = $this->mov_inventario;
   $old_value_saldo_actual = $this->saldo_actual;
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
   $old_value_dife = $this->dife;
   $old_value_total = $this->total;
   $old_value_tot_saldo = $this->tot_saldo;
   $old_value_centro_costo = $this->centro_costo;
   $old_value_movimiento = $this->movimiento;
   $this->nm_tira_formatacao();
   $this->nm_converte_datas(false);


   $unformatted_value_fecha = $this->fecha;
   $unformatted_value_fecha_hora = $this->fecha_hora;
   $unformatted_value_tercero = $this->tercero;
   $unformatted_value_valor = $this->valor;
   $unformatted_value_mov_inventario = $this->mov_inventario;
   $unformatted_value_saldo_actual = $this->saldo_actual;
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
   $unformatted_value_dife = $this->dife;
   $unformatted_value_total = $this->total;
   $unformatted_value_tot_saldo = $this->tot_saldo;
   $unformatted_value_centro_costo = $this->centro_costo;
   $unformatted_value_movimiento = $this->movimiento;

   $nm_comando = "SELECT DISTINCT(tipo_cuenta), (SELECT tipo FROM tipo_cuenta WHERE id_t=tipo_cuenta)  FROM relacion_tcuenta_tmovimiento  WHERE movimiento = 9 ORDER BY tipo_cuenta";

   $this->fecha = $old_value_fecha;
   $this->fecha_hora = $old_value_fecha_hora;
   $this->tercero = $old_value_tercero;
   $this->valor = $old_value_valor;
   $this->mov_inventario = $old_value_mov_inventario;
   $this->saldo_actual = $old_value_saldo_actual;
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
   $this->dife = $old_value_dife;
   $this->total = $old_value_total;
   $this->tot_saldo = $old_value_tot_saldo;
   $this->centro_costo = $old_value_centro_costo;
   $this->movimiento = $old_value_movimiento;

   $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_comando;
   $_SESSION['scriptcase']['sc_sql_ult_conexao'] = '';
   if ($nm_comando != "" && $rs = $this->Db->Execute($nm_comando))
   {
       while (!$rs->EOF) 
       { 
              $nmgp_def_dados .= $rs->fields[1] . "?#?" ; 
              $nmgp_def_dados .= $rs->fields[0] . "?#?N?@?" ; 
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_io_caja_ingreso_mob']['Lookup_tipo_cuenta'][] = $rs->fields[0];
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
   echo " <span id=\"idAjaxSelect_tipo_cuenta\" class=\"" . $this->classes_100perc_fields['span_select'] . "\"><select class=\"sc-js-input scFormObjectOdd css_tipo_cuenta_obj" . $this->classes_100perc_fields['input'] . "\" style=\"\" id=\"id_sc_field_tipo_cuenta\" name=\"tipo_cuenta\" size=\"1\" alt=\"{type: 'select', enterTab: true}\">" ; 
   echo "\r" ; 
   $_SESSION['sc_session'][$this->Ini->sc_page]['form_io_caja_ingreso_mob']['Lookup_tipo_cuenta'][] = '0'; 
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
    if (!isset($this->nm_new_label['valor']))
    {
        $this->nm_new_label['valor'] = "Valor ingreso";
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

    <TD class="scFormDataOdd css_valor_line" id="hidden_field_data_valor" style="<?php echo $sStyleHidden_valor; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_valor_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_valor_label" style=""><span id="id_label_valor"><?php echo $this->nm_new_label['valor']; ?></span><?php if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_io_caja_ingreso_mob']['php_cmp_required']['valor']) || $_SESSION['sc_session'][$this->Ini->sc_page]['form_io_caja_ingreso_mob']['php_cmp_required']['valor'] == "on") { ?> <span class="scFormRequiredOdd">*</span> <?php }?></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["valor"]) &&  $this->nmgp_cmp_readonly["valor"] == "on") { 

 ?>
<input type="hidden" name="valor" value="<?php echo $this->form_encode_input($valor) . "\">" . $valor . ""; ?>
<?php } else { ?>
<span id="id_read_on_valor" class="sc-ui-readonly-valor css_valor_line" style="<?php echo $sStyleReadLab_valor; ?>"><?php echo $this->form_format_readonly("valor", $this->form_encode_input($this->valor)); ?></span><span id="id_read_off_valor" class="css_read_off_valor<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_valor; ?>">
 <input class="sc-js-input scFormObjectOdd css_valor_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_valor" type=text name="valor" value="<?php echo $this->form_encode_input($valor) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=17"; } ?> alt="{datatype: 'currency', currencySymbol: '<?php echo $this->field_config['valor']['symbol_mon']; ?>', currencyPosition: '<?php echo ((1 == $this->field_config['valor']['format_pos'] || 3 == $this->field_config['valor']['format_pos']) ? 'left' : 'right'); ?>', maxLength: 20, precision: 2, decimalSep: '<?php echo str_replace("'", "\'", $this->field_config['valor']['symbol_dec']); ?>', thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['valor']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['valor']['symbol_fmt']; ?>, manualDecimals: true, allowNegative: false, onlyNegative: false, negativePos: <?php echo (4 == $this->field_config['valor']['format_neg'] ? "'suffix'" : "'prefix'") ?>, alignment: 'left', enterTab: true, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_valor_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_valor_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['pago_mix_efec']))
    {
        $this->nm_new_label['pago_mix_efec'] = "Medio de pago";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $pago_mix_efec = $this->pago_mix_efec;
   $sStyleHidden_pago_mix_efec = '';
   if (isset($this->nmgp_cmp_hidden['pago_mix_efec']) && $this->nmgp_cmp_hidden['pago_mix_efec'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['pago_mix_efec']);
       $sStyleHidden_pago_mix_efec = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_pago_mix_efec = 'display: none;';
   $sStyleReadInp_pago_mix_efec = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['pago_mix_efec']) && $this->nmgp_cmp_readonly['pago_mix_efec'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['pago_mix_efec']);
       $sStyleReadLab_pago_mix_efec = '';
       $sStyleReadInp_pago_mix_efec = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['pago_mix_efec']) && $this->nmgp_cmp_hidden['pago_mix_efec'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="pago_mix_efec" value="<?php echo $this->form_encode_input($pago_mix_efec) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_pago_mix_efec_line" id="hidden_field_data_pago_mix_efec" style="<?php echo $sStyleHidden_pago_mix_efec; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_pago_mix_efec_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_pago_mix_efec_label" style=""><span id="id_label_pago_mix_efec"><?php echo $this->nm_new_label['pago_mix_efec']; ?></span><?php if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_io_caja_ingreso_mob']['php_cmp_required']['pago_mix_efec']) || $_SESSION['sc_session'][$this->Ini->sc_page]['form_io_caja_ingreso_mob']['php_cmp_required']['pago_mix_efec'] == "on") { ?> <span class="scFormRequiredOdd">*</span> <?php }?><span style="display: inline-block"><?php echo nmButtonOutput($this->arr_buttons, "bfieldhelp", "nm_mostra_mens('pago_mix_efec')", "nm_mostra_mens('pago_mix_efec')", "", "", "", "", "", "", "", $this->Ini->path_botoes, "", "", "", "", "");?>
</span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["pago_mix_efec"]) &&  $this->nmgp_cmp_readonly["pago_mix_efec"] == "on") { 

 if ("1" == $this->pago_mix_efec) { $pago_mix_efec_look = "EFECTIVO";} 
 if ("2" == $this->pago_mix_efec) { $pago_mix_efec_look = "MIXTO";} 
?>
<input type="hidden" name="pago_mix_efec" value="<?php echo $this->form_encode_input($pago_mix_efec) . "\">" . $pago_mix_efec_look . ""; ?>
<?php } else { ?>

<?php

 if ("1" == $this->pago_mix_efec) { $pago_mix_efec_look = "EFECTIVO";} 
 if ("2" == $this->pago_mix_efec) { $pago_mix_efec_look = "MIXTO";} 
?>
<span id="id_read_on_pago_mix_efec"  class="css_pago_mix_efec_line" style="<?php echo $sStyleReadLab_pago_mix_efec; ?>"><?php echo $this->form_format_readonly("pago_mix_efec", $this->form_encode_input($pago_mix_efec_look)); ?></span><span id="id_read_off_pago_mix_efec" class="css_read_off_pago_mix_efec css_pago_mix_efec_line" style="<?php echo $sStyleReadInp_pago_mix_efec; ?>"><div id="idAjaxRadio_pago_mix_efec" style="display: inline-block"  class="css_pago_mix_efec_line">
<TABLE cellspacing=0 cellpadding=0 border=0><TR>
  <TD class="scFormDataFontOdd css_pago_mix_efec_line"> <div class="sc radio">
<?php $tempOptionId = "id-opt-pago_mix_efec" . $sc_seq_vert . "-1"; ?>
    <input id="<?php echo $tempOptionId ?>"  class="sc-ui-radio-pago_mix_efec sc-ui-radio-pago_mix_efec sc-js-input" type=radio name="pago_mix_efec" value="1"
 alt="{type: 'radio', enterTab: true}"<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_io_caja_ingreso_mob']['Lookup_pago_mix_efec'][] = '1'; ?>
<?php  if ("1" == $this->pago_mix_efec)  { echo " checked" ;} ?><?php  if (empty($this->pago_mix_efec)) { echo " checked" ;} ?>  onClick="do_ajax_form_io_caja_ingreso_mob_event_pago_mix_efec_onclick();" ><span></span>
<label for="<?php echo $tempOptionId ?>">EFECTIVO</label> </div>
</TD>
  <TD class="scFormDataFontOdd css_pago_mix_efec_line"> <div class="sc radio">
<?php $tempOptionId = "id-opt-pago_mix_efec" . $sc_seq_vert . "-2"; ?>
    <input id="<?php echo $tempOptionId ?>"  class="sc-ui-radio-pago_mix_efec sc-ui-radio-pago_mix_efec sc-js-input" type=radio name="pago_mix_efec" value="2"
 alt="{type: 'radio', enterTab: true}"<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_io_caja_ingreso_mob']['Lookup_pago_mix_efec'][] = '2'; ?>
<?php  if ("2" == $this->pago_mix_efec)  { echo " checked" ;} ?>  onClick="do_ajax_form_io_caja_ingreso_mob_event_pago_mix_efec_onclick();" ><span></span>
<label for="<?php echo $tempOptionId ?>">MIXTO</label> </div>
</TD>
</TR></TABLE>
</div>
</span><?php  }?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_pago_mix_efec_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_pago_mix_efec_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['mov_inventario']))
    {
        $this->nm_new_label['mov_inventario'] = "Mov Inventario";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $mov_inventario = $this->mov_inventario;
   if (!isset($this->nmgp_cmp_hidden['mov_inventario']))
   {
       $this->nmgp_cmp_hidden['mov_inventario'] = 'off';
   }
   $sStyleHidden_mov_inventario = '';
   if (isset($this->nmgp_cmp_hidden['mov_inventario']) && $this->nmgp_cmp_hidden['mov_inventario'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['mov_inventario']);
       $sStyleHidden_mov_inventario = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_mov_inventario = 'display: none;';
   $sStyleReadInp_mov_inventario = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['mov_inventario']) && $this->nmgp_cmp_readonly['mov_inventario'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['mov_inventario']);
       $sStyleReadLab_mov_inventario = '';
       $sStyleReadInp_mov_inventario = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['mov_inventario']) && $this->nmgp_cmp_hidden['mov_inventario'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="mov_inventario" value="<?php echo $this->form_encode_input($mov_inventario) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_mov_inventario_line" id="hidden_field_data_mov_inventario" style="<?php echo $sStyleHidden_mov_inventario; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_mov_inventario_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_mov_inventario_label" style=""><span id="id_label_mov_inventario"><?php echo $this->nm_new_label['mov_inventario']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["mov_inventario"]) &&  $this->nmgp_cmp_readonly["mov_inventario"] == "on") { 

 ?>
<input type="hidden" name="mov_inventario" value="<?php echo $this->form_encode_input($mov_inventario) . "\">" . $mov_inventario . ""; ?>
<?php } else { ?>
<span id="id_read_on_mov_inventario" class="sc-ui-readonly-mov_inventario css_mov_inventario_line" style="<?php echo $sStyleReadLab_mov_inventario; ?>"><?php echo $this->form_format_readonly("mov_inventario", $this->form_encode_input($this->mov_inventario)); ?></span><span id="id_read_off_mov_inventario" class="css_read_off_mov_inventario<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_mov_inventario; ?>">
 <input class="sc-js-input scFormObjectOdd css_mov_inventario_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_mov_inventario" type=text name="mov_inventario" value="<?php echo $this->form_encode_input($mov_inventario) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=11"; } ?> alt="{datatype: 'integer', maxLength: 11, thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['mov_inventario']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['mov_inventario']['symbol_fmt']; ?>, allowNegative: false, onlyNegative: false, negativePos: <?php echo (4 == $this->field_config['mov_inventario']['format_neg'] ? "'suffix'" : "'prefix'") ?>, alignment: 'left', enterTab: true, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_mov_inventario_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_mov_inventario_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['saldo_actual']))
    {
        $this->nm_new_label['saldo_actual'] = "Saldo Actual";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $saldo_actual = $this->saldo_actual;
   $sStyleHidden_saldo_actual = '';
   if (isset($this->nmgp_cmp_hidden['saldo_actual']) && $this->nmgp_cmp_hidden['saldo_actual'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['saldo_actual']);
       $sStyleHidden_saldo_actual = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_saldo_actual = 'display: none;';
   $sStyleReadInp_saldo_actual = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['saldo_actual']) && $this->nmgp_cmp_readonly['saldo_actual'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['saldo_actual']);
       $sStyleReadLab_saldo_actual = '';
       $sStyleReadInp_saldo_actual = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['saldo_actual']) && $this->nmgp_cmp_hidden['saldo_actual'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="saldo_actual" value="<?php echo $this->form_encode_input($saldo_actual) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_saldo_actual_line" id="hidden_field_data_saldo_actual" style="<?php echo $sStyleHidden_saldo_actual; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_saldo_actual_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_saldo_actual_label" style=""><span id="id_label_saldo_actual"><?php echo $this->nm_new_label['saldo_actual']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["saldo_actual"]) &&  $this->nmgp_cmp_readonly["saldo_actual"] == "on") { 

 ?>
<input type="hidden" name="saldo_actual" value="<?php echo $this->form_encode_input($saldo_actual) . "\">" . $saldo_actual . ""; ?>
<?php } else { ?>
<span id="id_read_on_saldo_actual" class="sc-ui-readonly-saldo_actual css_saldo_actual_line" style="<?php echo $sStyleReadLab_saldo_actual; ?>"><?php echo $this->form_format_readonly("saldo_actual", $this->form_encode_input($this->saldo_actual)); ?></span><span id="id_read_off_saldo_actual" class="css_read_off_saldo_actual<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_saldo_actual; ?>">
 <input class="sc-js-input scFormObjectOdd css_saldo_actual_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_saldo_actual" type=text name="saldo_actual" value="<?php echo $this->form_encode_input($saldo_actual) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=20"; } ?> alt="{datatype: 'decimal', maxLength: 20, precision: 2, decimalSep: '<?php echo str_replace("'", "\'", $this->field_config['saldo_actual']['symbol_dec']); ?>', thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['saldo_actual']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['saldo_actual']['symbol_fmt']; ?>, manualDecimals: true, allowNegative: false, onlyNegative: false, negativePos: <?php echo (4 == $this->field_config['saldo_actual']['format_neg'] ? "'suffix'" : "'prefix'") ?>, alignment: 'left', enterTab: true, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_saldo_actual_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_saldo_actual_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['pagar']))
    {
        $this->nm_new_label['pagar'] = "Registrar cant. a pagar";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $pagar = $this->pagar;
   $sStyleHidden_pagar = '';
   if (isset($this->nmgp_cmp_hidden['pagar']) && $this->nmgp_cmp_hidden['pagar'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['pagar']);
       $sStyleHidden_pagar = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_pagar = 'display: none;';
   $sStyleReadInp_pagar = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['pagar']) && $this->nmgp_cmp_readonly['pagar'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['pagar']);
       $sStyleReadLab_pagar = '';
       $sStyleReadInp_pagar = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['pagar']) && $this->nmgp_cmp_hidden['pagar'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="pagar" value="<?php echo $this->form_encode_input($pagar) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_pagar_line" id="hidden_field_data_pagar" style="<?php echo $sStyleHidden_pagar; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_pagar_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_pagar_label" style=""><span id="id_label_pagar"><?php echo $this->nm_new_label['pagar']; ?></span><span style="display: inline-block"><?php echo nmButtonOutput($this->arr_buttons, "bfieldhelp", "nm_mostra_mens('pagar')", "nm_mostra_mens('pagar')", "", "", "", "", "", "", "", $this->Ini->path_botoes, "", "", "", "", "");?>
</span></span><br><?php
          if (!is_file($this->Ini->root  . $this->Ini->path_imag_cab . "/scriptcase__NM__ico__NM__money_bill_32.png"))
          { 
              $pagar = "&nbsp;" ;  
          } 
          elseif ($this->Ini->Gd_missing) 
          { 
              $pagar = "<span class=\"scFormErrorMessage scFormToastMessage\">" . $this->Ini->Nm_lang['lang_errm_gd'] . "</span>"; 
          } 
          else 
          { 
              $in_pagar = $this->Ini->root  . $this->Ini->path_imag_cab . "/scriptcase__NM__ico__NM__money_bill_32.png"; 
              $img_time = filemtime($this->Ini->root . $this->Ini->path_imag_cab . "/scriptcase__NM__ico__NM__money_bill_32.png"); 
              $out_pagar = str_replace("/", "_", $this->Ini->path_imag_cab); 
              $prt_pagar = "sc_" . $out_pagar . "_pagar_4040_" . $img_time . "_scriptcase__NM__ico__NM__money_bill_32.png";
              $out_pagar = $this->Ini->path_imag_temp . "/sc_" . $out_pagar . "_pagar_4040_" . $img_time . "_scriptcase__NM__ico__NM__money_bill_32.png";
              if (!is_file($this->Ini->root . $out_pagar)) 
              {  
                  $sc_obj_img = new nm_trata_img($in_pagar, true);
                  $sc_obj_img->setWidth(40);
                  $sc_obj_img->setHeight(40);
                  $sc_obj_img->setManterAspecto(true);
                  $sc_obj_img->createImg($this->Ini->root . $out_pagar);
              } 
              if ($this->Ini->Export_img_zip) {
                  $this->Ini->Img_export_zip[] = $this->Ini->root . $out_pagar;
                  $pagar = "<img  border=\"0\" src=\"" . $prt_pagar . "\"/>" ; 
              }
              else {
                  $pagar = "<img  border=\"0\" src=\"" . $out_pagar . "\"/>" ; 
              }
          } 
?>
<span id="id_imghtml_pagar"><a href="javascript:nm_gp_submit('<?php echo $this->Ini->link_form_io_pagos_edit . "', '$this->nm_location', 'variable_caja*scin" . $this->nmgp_dados_form['id_caja'] . "*scoutcaja_global*scin" . $this->nmgp_dados_form['id_caja'] . "*scoutNM_btn_insert*scinN*scoutNM_btn_update*scinN*scoutNM_btn_delete*scinN*scoutNM_btn_navega*scinN*scout', '', '_self', '0', '0', 'form_io_pagos')\"><font color=\"" . $this->Ini->cor_link_dados . "\">" . $pagar ; ?></font></a></span>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["pagar"]) &&  $this->nmgp_cmp_readonly["pagar"] == "on") { 

 ?>
<input type="hidden" name="pagar" value="<?php echo $this->form_encode_input($pagar) . "\">" . $pagar . ""; ?>
<?php } else { ?>
<span id="id_read_on_pagar" class="sc-ui-readonly-pagar css_pagar_line" style="<?php echo $sStyleReadLab_pagar; ?>"><?php echo $this->form_format_readonly("pagar", $this->form_encode_input($this->pagar)); ?></span><span id="id_read_off_pagar" class="css_read_off_pagar<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_pagar; ?>"></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_pagar_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_pagar_text"></span></td></tr></table></td></tr></table> </TD>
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
       $this->nm_new_label['excedente_anti'] = "¿Excedente anticipo?";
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

    <TD class="scFormDataOdd css_excedente_anti_line" id="hidden_field_data_excedente_anti" style="<?php echo $sStyleHidden_excedente_anti; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_excedente_anti_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_excedente_anti_label" style=""><span id="id_label_excedente_anti"><?php echo $this->nm_new_label['excedente_anti']; ?></span><span class="scFormPopupBubble" style="display: inline-block"><span class="scFormPopupTrigger"><?php echo nmButtonOutput($this->arr_buttons, "bfieldhelp", "return false;", "return false;", "", "", "", "", "", "", "", $this->Ini->path_botoes, "", "", "", "", "");?>
</span><table class="scFormPopup"><tbody><?php
if (isset($_SESSION['scriptcase']['reg_conf']['html_dir']) && $_SESSION['scriptcase']['reg_conf']['html_dir'] == " DIR='RTL'") {
?>
<tr><td class="scFormPopupTopRight scFormPopupCorner"></td><td class="scFormPopupTop"></td><td class="scFormPopupTopLeft scFormPopupCorner"></td></tr><tr><td class="scFormPopupRight"></td><td class="scFormPopupContent">Elegir que el excedente del ingreso se lleve a un anticipo a favor del tercero</td><td class="scFormPopupLeft"></td></tr><tr><td class="scFormPopupBottomRight scFormPopupCorner"></td><td class="scFormPopupBottom"><img src="<?php echo $this->Ini->path_icones . '/' . $this->Ini->Bubble_tail; ?>" /></td><td class="scFormPopupBottomLeft scFormPopupCorner"></td></tr><?php
} else {
?>
<tr><td class="scFormPopupTopLeft scFormPopupCorner"></td><td class="scFormPopupTop"></td><td class="scFormPopupTopRight scFormPopupCorner"></td></tr><tr><td class="scFormPopupLeft"></td><td class="scFormPopupContent">Elegir que el excedente del ingreso se lleve a un anticipo a favor del tercero</td><td class="scFormPopupRight"></td></tr><tr><td class="scFormPopupBottomLeft scFormPopupCorner"></td><td class="scFormPopupBottom"><img src="<?php echo $this->Ini->path_icones . '/' . $this->Ini->Bubble_tail; ?>" /></td><td class="scFormPopupBottomRight scFormPopupCorner"></td></tr><?php
}
?>
</tbody></table></span></span><br>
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
 <input type=checkbox id="<?php echo $tempOptionId ?>" class="sc-ui-checkbox-excedente_anti sc-ui-checkbox-excedente_anti sc-js-input" name="excedente_anti[]" value="1"
 alt="{type: 'checkbox', enterTab: true}"<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_io_caja_ingreso_mob']['Lookup_excedente_anti'][] = '1'; ?>
<?php  if (in_array("1", $this->excedente_anti_1))  { echo " checked" ;} ?> onClick="do_ajax_form_io_caja_ingreso_mob_event_excedente_anti_onclick();" ><span></span>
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
   if (!isset($this->nm_new_label['aliado_anticipo_ing']))
   {
       $this->nm_new_label['aliado_anticipo_ing'] = "Dinero para Terceros";
   }
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $aliado_anticipo_ing = $this->aliado_anticipo_ing;
   $sStyleHidden_aliado_anticipo_ing = '';
   if (isset($this->nmgp_cmp_hidden['aliado_anticipo_ing']) && $this->nmgp_cmp_hidden['aliado_anticipo_ing'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['aliado_anticipo_ing']);
       $sStyleHidden_aliado_anticipo_ing = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_aliado_anticipo_ing = 'display: none;';
   $sStyleReadInp_aliado_anticipo_ing = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['aliado_anticipo_ing']) && $this->nmgp_cmp_readonly['aliado_anticipo_ing'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['aliado_anticipo_ing']);
       $sStyleReadLab_aliado_anticipo_ing = '';
       $sStyleReadInp_aliado_anticipo_ing = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['aliado_anticipo_ing']) && $this->nmgp_cmp_hidden['aliado_anticipo_ing'] == 'off') { $sc_hidden_yes++; ?>
<input type=hidden name="aliado_anticipo_ing" value="<?php echo $this->form_encode_input($this->aliado_anticipo_ing) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>
<?php 
  if ($this->nmgp_opcao != "recarga") 
  {
      $this->aliado_anticipo_ing_1 = explode(";", trim($this->aliado_anticipo_ing));
  } 
  else
  {
      if (empty($this->aliado_anticipo_ing))
      {
          $this->aliado_anticipo_ing_1= array(); 
      } 
      else
      {
          $this->aliado_anticipo_ing_1= $this->aliado_anticipo_ing; 
          $this->aliado_anticipo_ing= ""; 
          foreach ($this->aliado_anticipo_ing_1 as $cada_aliado_anticipo_ing)
          {
             if (!empty($aliado_anticipo_ing))
             {
                 $this->aliado_anticipo_ing.= ";"; 
             } 
             $this->aliado_anticipo_ing.= $cada_aliado_anticipo_ing; 
          } 
      } 
  } 
?> 

    <TD class="scFormDataOdd css_aliado_anticipo_ing_line" id="hidden_field_data_aliado_anticipo_ing" style="<?php echo $sStyleHidden_aliado_anticipo_ing; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_aliado_anticipo_ing_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_aliado_anticipo_ing_label" style=""><span id="id_label_aliado_anticipo_ing"><?php echo $this->nm_new_label['aliado_anticipo_ing']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["aliado_anticipo_ing"]) &&  $this->nmgp_cmp_readonly["aliado_anticipo_ing"] == "on") { 

$aliado_anticipo_ing_look = "";
 if (in_array("1", $this->aliado_anticipo_ing_1))  { $aliado_anticipo_ing_look .= "<br />";} 
?>
<input type="hidden" name="aliado_anticipo_ing" value="<?php echo $this->form_encode_input($aliado_anticipo_ing) . "\">" . $aliado_anticipo_ing_look . ""; ?>
<?php } else { ?>

<?php

$aliado_anticipo_ing_look = "";
 if (in_array("1", $this->aliado_anticipo_ing_1))  { $aliado_anticipo_ing_look .= "<br />";} 
?>
<span id="id_read_on_aliado_anticipo_ing" class="css_aliado_anticipo_ing_line" style="<?php echo $sStyleReadLab_aliado_anticipo_ing; ?>"><?php echo $this->form_format_readonly("aliado_anticipo_ing", $this->form_encode_input($aliado_anticipo_ing_look)); ?></span><span id="id_read_off_aliado_anticipo_ing" class="css_read_off_aliado_anticipo_ing css_aliado_anticipo_ing_line" style="<?php echo $sStyleReadInp_aliado_anticipo_ing; ?>"><?php echo "<div id=\"idAjaxCheckbox_aliado_anticipo_ing\" style=\"display: inline-block\" class=\"css_aliado_anticipo_ing_line\">\r\n"; ?><TABLE cellspacing=0 cellpadding=0 border=0><TR>
  <TD class="scFormDataFontOdd css_aliado_anticipo_ing_line"><?php $tempOptionId = "id-opt-aliado_anticipo_ing" . $sc_seq_vert . "-1"; ?>
 <div class="sc switch">
 <input type=checkbox id="<?php echo $tempOptionId ?>" class="sc-ui-checkbox-aliado_anticipo_ing sc-ui-checkbox-aliado_anticipo_ing sc-js-input" name="aliado_anticipo_ing[]" value="1"
 alt="{type: 'checkbox', enterTab: true}"<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_io_caja_ingreso_mob']['Lookup_aliado_anticipo_ing'][] = '1'; ?>
<?php  if (in_array("1", $this->aliado_anticipo_ing_1))  { echo " checked" ;} ?> onClick="" ><span></span>
<label for="<?php echo $tempOptionId ?>"></label> </div>
</TD>
</TR></TABLE>
<?php echo "</div>\r\n"; ?></span><?php  }?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_aliado_anticipo_ing_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_aliado_anticipo_ing_text"></span></td></tr></table></td></tr></table> </TD>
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
        $this->nm_new_label['observacion'] = "Observacion";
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

    <TD class="scFormDataOdd css_observacion_line" id="hidden_field_data_observacion" style="<?php echo $sStyleHidden_observacion; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_observacion_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_observacion_label" style=""><span id="id_label_observacion"><?php echo $this->nm_new_label['observacion']; ?></span></span><br>
<?php
$observacion_val = str_replace('<br />', '__SC_BREAK_LINE__', nl2br($observacion));

?>

<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["observacion"]) &&  $this->nmgp_cmp_readonly["observacion"] == "on") { 

 ?>
<input type="hidden" name="observacion" value="<?php echo $this->form_encode_input($observacion) . "\">" . $observacion_val . ""; ?>
<?php } else { ?>
<span id="id_read_on_observacion" class="sc-ui-readonly-observacion css_observacion_line" style="<?php echo $sStyleReadLab_observacion; ?>"><?php echo $this->form_format_readonly("observacion", $this->form_encode_input($observacion_val)); ?></span><span id="id_read_off_observacion" class="css_read_off_observacion<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_observacion; ?>">
 <textarea class="sc-js-input scFormObjectOdd css_observacion_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="white-space: pre-wrap;" name="observacion" id="id_sc_field_observacion" rows="2" cols="50"
 alt="{datatype: 'text', maxLength: 32767, allowedChars: '<?php echo $this->allowedCharsCharset("") ?>', lettersCase: '', enterTab: true, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" >
<?php echo $observacion; ?>
</textarea>
</span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_observacion_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_observacion_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
   if (!isset($this->nm_new_label['cre_terceros']))
   {
       $this->nm_new_label['cre_terceros'] = "Número de Crédito";
   }
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $cre_terceros = $this->cre_terceros;
   $sStyleHidden_cre_terceros = '';
   if (isset($this->nmgp_cmp_hidden['cre_terceros']) && $this->nmgp_cmp_hidden['cre_terceros'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['cre_terceros']);
       $sStyleHidden_cre_terceros = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_cre_terceros = 'display: none;';
   $sStyleReadInp_cre_terceros = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['cre_terceros']) && $this->nmgp_cmp_readonly['cre_terceros'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['cre_terceros']);
       $sStyleReadLab_cre_terceros = '';
       $sStyleReadInp_cre_terceros = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['cre_terceros']) && $this->nmgp_cmp_hidden['cre_terceros'] == 'off') { $sc_hidden_yes++; ?>
<input type=hidden name="cre_terceros" value="<?php echo $this->form_encode_input($this->cre_terceros) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_cre_terceros_line" id="hidden_field_data_cre_terceros" style="<?php echo $sStyleHidden_cre_terceros; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_cre_terceros_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_cre_terceros_label" style=""><span id="id_label_cre_terceros"><?php echo $this->nm_new_label['cre_terceros']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["cre_terceros"]) &&  $this->nmgp_cmp_readonly["cre_terceros"] == "on") { 
 
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_io_caja_ingreso_mob']['Lookup_cre_terceros']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_io_caja_ingreso_mob']['Lookup_cre_terceros'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_io_caja_ingreso_mob']['Lookup_cre_terceros']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_io_caja_ingreso_mob']['Lookup_cre_terceros'] = array(); 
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
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_io_caja_ingreso_mob']['Lookup_cre_terceros']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_io_caja_ingreso_mob']['Lookup_cre_terceros'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_io_caja_ingreso_mob']['Lookup_cre_terceros']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_io_caja_ingreso_mob']['Lookup_cre_terceros'] = array(); 
    }

   $old_value_fecha = $this->fecha;
   $old_value_fecha_hora = $this->fecha_hora;
   $old_value_tercero = $this->tercero;
   $old_value_valor = $this->valor;
   $old_value_mov_inventario = $this->mov_inventario;
   $old_value_saldo_actual = $this->saldo_actual;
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
   $old_value_dife = $this->dife;
   $old_value_total = $this->total;
   $old_value_tot_saldo = $this->tot_saldo;
   $old_value_centro_costo = $this->centro_costo;
   $old_value_movimiento = $this->movimiento;
   $this->nm_tira_formatacao();
   $this->nm_converte_datas(false);


   $unformatted_value_fecha = $this->fecha;
   $unformatted_value_fecha_hora = $this->fecha_hora;
   $unformatted_value_tercero = $this->tercero;
   $unformatted_value_valor = $this->valor;
   $unformatted_value_mov_inventario = $this->mov_inventario;
   $unformatted_value_saldo_actual = $this->saldo_actual;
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
   $unformatted_value_dife = $this->dife;
   $unformatted_value_total = $this->total;
   $unformatted_value_tot_saldo = $this->tot_saldo;
   $unformatted_value_centro_costo = $this->centro_costo;
   $unformatted_value_movimiento = $this->movimiento;

   $nm_comando = "SELECT id, serial  FROM creditos_banco  where  mov_dinamico='10353' and saldo >0 and banco =$this->tercero ORDER BY num_credito";

   $this->fecha = $old_value_fecha;
   $this->fecha_hora = $old_value_fecha_hora;
   $this->tercero = $old_value_tercero;
   $this->valor = $old_value_valor;
   $this->mov_inventario = $old_value_mov_inventario;
   $this->saldo_actual = $old_value_saldo_actual;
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
   $this->dife = $old_value_dife;
   $this->total = $old_value_total;
   $this->tot_saldo = $old_value_tot_saldo;
   $this->centro_costo = $old_value_centro_costo;
   $this->movimiento = $old_value_movimiento;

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
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_io_caja_ingreso_mob']['Lookup_cre_terceros'][] = $rs->fields[0];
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
   $cre_terceros_look = ""; 
   $todox = str_replace("?#?@?#?", "?#?@ ?#?", trim($nmgp_def_dados)) ; 
   $todo  = explode("?@?", $todox) ; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->cre_terceros_1))
          {
              foreach ($this->cre_terceros_1 as $tmp_cre_terceros)
              {
                  if (trim($tmp_cre_terceros) === trim($cadaselect[1])) { $cre_terceros_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->cre_terceros) === trim($cadaselect[1])) { $cre_terceros_look .= $cadaselect[0]; } 
          $x++; 
   }

?>
<input type="hidden" name="cre_terceros" value="<?php echo $this->form_encode_input($cre_terceros) . "\">" . $cre_terceros_look . ""; ?>
<?php } else { ?>
<?php
   $todo = $this->Form_lookup_cre_terceros();
   $x = 0 ; 
   $cre_terceros_look = ""; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->cre_terceros_1))
          {
              foreach ($this->cre_terceros_1 as $tmp_cre_terceros)
              {
                  if (trim($tmp_cre_terceros) === trim($cadaselect[1])) { $cre_terceros_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->cre_terceros) === trim($cadaselect[1])) { $cre_terceros_look .= $cadaselect[0]; } 
          $x++; 
   }
          if (empty($cre_terceros_look))
          {
              $cre_terceros_look = $this->cre_terceros;
          }
   $x = 0; 
   echo "<span id=\"id_read_on_cre_terceros\" class=\"css_cre_terceros_line\" style=\"" .  $sStyleReadLab_cre_terceros . "\">" . $this->form_format_readonly("cre_terceros", $this->form_encode_input($cre_terceros_look)) . "</span><span id=\"id_read_off_cre_terceros\" class=\"css_read_off_cre_terceros" . $this->classes_100perc_fields['span_input'] . "\" style=\"white-space: nowrap; " . $sStyleReadInp_cre_terceros . "\">";
   echo " <span id=\"idAjaxSelect_cre_terceros\" class=\"" . $this->classes_100perc_fields['span_select'] . "\"><select class=\"sc-js-input scFormObjectOdd css_cre_terceros_obj" . $this->classes_100perc_fields['input'] . "\" style=\"\" id=\"id_sc_field_cre_terceros\" name=\"cre_terceros\" size=\"1\" alt=\"{type: 'select', enterTab: true}\">" ; 
   echo "\r" ; 
   $_SESSION['sc_session'][$this->Ini->sc_page]['form_io_caja_ingreso_mob']['Lookup_cre_terceros'][] = ''; 
   echo "  <option value=\"\">" . str_replace("<", "&lt;"," ") . "</option>" ; 
   while (!empty($todo[$x]) && !$nm_nao_carga) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          echo "  <option value=\"$cadaselect[1]\"" ; 
          if (trim($this->cre_terceros) === trim($cadaselect[1])) 
          {
              echo " selected" ; 
          }
          if (strtoupper($cadaselect[2]) == "S") 
          {
              if (empty($this->cre_terceros)) 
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
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_cre_terceros_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_cre_terceros_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 






<?php $sStyleHidden_cre_terceros_dumb = ('' == $sStyleHidden_cre_terceros) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_cre_terceros_dumb" style="<?php echo $sStyleHidden_cre_terceros_dumb; ?>"></TD>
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
       <TD align="" valign="" class="scFormBlockFont">Detalle de datos</TD>
       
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
    if (!isset($this->nm_new_label['ver_asientos']))
    {
        $this->nm_new_label['ver_asientos'] = "";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $ver_asientos = $this->ver_asientos;
   $sStyleHidden_ver_asientos = '';
   if (isset($this->nmgp_cmp_hidden['ver_asientos']) && $this->nmgp_cmp_hidden['ver_asientos'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['ver_asientos']);
       $sStyleHidden_ver_asientos = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_ver_asientos = 'display: none;';
   $sStyleReadInp_ver_asientos = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['ver_asientos']) && $this->nmgp_cmp_readonly['ver_asientos'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['ver_asientos']);
       $sStyleReadLab_ver_asientos = '';
       $sStyleReadInp_ver_asientos = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['ver_asientos']) && $this->nmgp_cmp_hidden['ver_asientos'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="ver_asientos" value="<?php echo $this->form_encode_input($ver_asientos) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_ver_asientos_line" id="hidden_field_data_ver_asientos" style="<?php echo $sStyleHidden_ver_asientos; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_ver_asientos_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_ver_asientos_label" style=""><span id="id_label_ver_asientos"><?php echo $this->nm_new_label['ver_asientos']; ?></span></span><br><span id="id_read_on_ver_asientos css_ver_asientos_line" style="<?php echo $sStyleReadLab_ver_asientos; ?>"><?php echo $fieldContent; ?></span><span id="id_read_off_ver_asientos" class="css_read_off_ver_asientos" style="<?php echo $sStyleReadInp_ver_asientos; ?>">&nbsp;<a class="scFormLinkOdd" href="javascript:nm_gp_submit('<?php echo $this->Ini->link_grid_asientos_detalles_formularios_cons . "', '$this->nm_location', 'maestro_asi*scin" . $this->nmgp_dados_form['id_caja'] . "*scoutformulario_asi*scin9*scout', 'inicio', 'modal', '550', '700', 'grid_asientos_detalles_formularios')\">"  ; ?><?php echo $ver_asientos?></a></span><input type="hidden" name="ver_asientos" value="<?php echo $this->form_encode_input($ver_asientos); ?>">
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_ver_asientos_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_ver_asientos_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 






<?php $sStyleHidden_ver_asientos_dumb = ('' == $sStyleHidden_ver_asientos) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_ver_asientos_dumb" style="<?php echo $sStyleHidden_ver_asientos_dumb; ?>"></TD>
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
       <TD align="" valign="" class="scFormBlockFont"><?php if ('' != $this->Ini->Block_img_exp && '' != $this->Ini->Block_img_col && !$this->Ini->Export_img_zip) { echo "<table style=\"border-collapse: collapse; height: 100%; width: 100%\"><tr><td style=\"vertical-align: middle; border-width: 0px; padding: 0px 2px 0px 0px\"><img id=\"SC_blk_pdf2\" src=\"" . $this->Ini->path_icones . "/" . $this->Ini->Block_img_col . "\" style=\"border: 0px; float: left\" class=\"sc-ui-block-control\"></td><td style=\"border-width: 0px; padding: 0px; width: 100%;\" class=\"scFormBlockAlign\">"; } ?>Detalles asientos<?php if ('' != $this->Ini->Block_img_exp && '' != $this->Ini->Block_img_col && !$this->Ini->Export_img_zip) { echo "</td></tr></table>"; } ?></TD>
       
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
 if (isset($_SESSION['scriptcase']['dashboard_scinit'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_io_caja_ingreso_mob']['dashboard_info']['dashboard_app'] ][ $this->Ini->sc_lig_target['C_@scinf_asiento_manual'] ]) && '' != $_SESSION['scriptcase']['dashboard_scinit'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_io_caja_ingreso_mob']['dashboard_info']['dashboard_app'] ][ $this->Ini->sc_lig_target['C_@scinf_asiento_manual'] ]) {
     $_SESSION['sc_session'][$this->Ini->sc_page]['form_io_caja_ingreso_mob']['form_io_caja_asiento_manual_mob_script_case_init'] = $_SESSION['scriptcase']['dashboard_scinit'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_io_caja_ingreso_mob']['dashboard_info']['dashboard_app'] ][ $this->Ini->sc_lig_target['C_@scinf_asiento_manual'] ];
 }
 else {
     $_SESSION['sc_session'][$this->Ini->sc_page]['form_io_caja_ingreso_mob']['form_io_caja_asiento_manual_mob_script_case_init'] = $this->Ini->sc_page;
 }
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_io_caja_ingreso_mob']['form_io_caja_asiento_manual_mob_script_case_init'] ]['form_io_caja_asiento_manual_mob']['embutida_proc']  = false;
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_io_caja_ingreso_mob']['form_io_caja_asiento_manual_mob_script_case_init'] ]['form_io_caja_asiento_manual_mob']['embutida_form']  = true;
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_io_caja_ingreso_mob']['form_io_caja_asiento_manual_mob_script_case_init'] ]['form_io_caja_asiento_manual_mob']['embutida_call']  = true;
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_io_caja_ingreso_mob']['form_io_caja_asiento_manual_mob_script_case_init'] ]['form_io_caja_asiento_manual_mob']['embutida_multi'] = false;
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_io_caja_ingreso_mob']['form_io_caja_asiento_manual_mob_script_case_init'] ]['form_io_caja_asiento_manual_mob']['embutida_liga_form_insert'] = 'on';
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_io_caja_ingreso_mob']['form_io_caja_asiento_manual_mob_script_case_init'] ]['form_io_caja_asiento_manual_mob']['embutida_liga_form_update'] = 'on';
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_io_caja_ingreso_mob']['form_io_caja_asiento_manual_mob_script_case_init'] ]['form_io_caja_asiento_manual_mob']['embutida_liga_form_delete'] = 'on';
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_io_caja_ingreso_mob']['form_io_caja_asiento_manual_mob_script_case_init'] ]['form_io_caja_asiento_manual_mob']['embutida_liga_form_btn_nav'] = 'off';
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_io_caja_ingreso_mob']['form_io_caja_asiento_manual_mob_script_case_init'] ]['form_io_caja_asiento_manual_mob']['embutida_liga_grid_edit'] = 'on';
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_io_caja_ingreso_mob']['form_io_caja_asiento_manual_mob_script_case_init'] ]['form_io_caja_asiento_manual_mob']['embutida_liga_grid_edit_link'] = 'on';
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_io_caja_ingreso_mob']['form_io_caja_asiento_manual_mob_script_case_init'] ]['form_io_caja_asiento_manual_mob']['embutida_liga_qtd_reg'] = '10';
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_io_caja_ingreso_mob']['form_io_caja_asiento_manual_mob_script_case_init'] ]['form_io_caja_asiento_manual_mob']['embutida_liga_tp_pag'] = 'parcial';
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_io_caja_ingreso_mob']['form_io_caja_asiento_manual_mob_script_case_init'] ]['form_io_caja_asiento_manual_mob']['embutida_parms'] = "NM_btn_insert*scinS*scoutNM_btn_update*scinS*scoutNM_btn_delete*scinS*scoutNM_btn_navega*scinN*scout";
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_io_caja_ingreso_mob']['form_io_caja_asiento_manual_mob_script_case_init'] ]['form_io_caja_asiento_manual_mob']['foreign_key']['id_maestro'] = $this->nmgp_dados_form['id_caja'];
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_io_caja_ingreso_mob']['form_io_caja_asiento_manual_mob_script_case_init'] ]['form_io_caja_asiento_manual_mob']['where_filter'] = "id_maestro = " . $this->nmgp_dados_form['id_caja'] . "";
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_io_caja_ingreso_mob']['form_io_caja_asiento_manual_mob_script_case_init'] ]['form_io_caja_asiento_manual_mob']['where_detal']  = "id_maestro = " . $this->nmgp_dados_form['id_caja'] . "";
 if ($_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_io_caja_ingreso_mob']['form_io_caja_asiento_manual_mob_script_case_init'] ]['form_io_caja_ingreso_mob']['total'] < 0)
 {
     $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_io_caja_ingreso_mob']['form_io_caja_asiento_manual_mob_script_case_init'] ]['form_io_caja_asiento_manual_mob']['where_filter'] = "1 <> 1";
 }
 $sDetailSrc = ('novo' == $this->nmgp_opcao) ? 'form_io_caja_ingreso_mob_empty.htm' : $this->Ini->link_form_io_caja_asiento_manual_mob_edit . '?script_case_init=' . $this->form_encode_input($this->Ini->sc_page) . '&script_case_detail=Y';
 foreach ($_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_io_caja_ingreso_mob']['form_io_caja_asiento_manual_mob_script_case_init'] ]['form_io_caja_asiento_manual_mob'] as $i => $v)
 {
     $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_io_caja_ingreso_mob']['form_io_caja_asiento_manual_mob_script_case_init'] ]['form_io_caja_asiento_manual'][$i] = $v;
 }
if (isset($this->Ini->sc_lig_target['C_@scinf_asiento_manual']) && 'nmsc_iframe_liga_form_io_caja_asiento_manual_mob' != $this->Ini->sc_lig_target['C_@scinf_asiento_manual'])
{
    if ('novo' != $this->nmgp_opcao)
    {
        $sDetailSrc .= '&under_dashboard=1&dashboard_app=' . $_SESSION['sc_session'][$this->Ini->sc_page]['form_io_caja_ingreso_mob']['dashboard_info']['dashboard_app'] . '&own_widget=' . $this->Ini->sc_lig_target['C_@scinf_asiento_manual'] . '&parent_widget=' . $_SESSION['sc_session'][$this->Ini->sc_page]['form_io_caja_ingreso_mob']['dashboard_info']['own_widget'];
        $sDetailSrc  = $this->addUrlParam($sDetailSrc, 'script_case_init', $_SESSION['sc_session'][$this->Ini->sc_page]['form_io_caja_ingreso_mob']['form_io_caja_asiento_manual_mob_script_case_init']);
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
<iframe border="0" id="nmsc_iframe_liga_form_io_caja_asiento_manual_mob"  marginWidth="0" marginHeight="0" frameborder="0" valign="top" height="100" width="100%" name="nmsc_iframe_liga_form_io_caja_asiento_manual_mob"  scrolling="auto" src="<?php echo $sDetailSrc; ?>"></iframe>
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
   <a name="bloco_3"></a>
   <table width="100%" height="100%" cellpadding="0" cellspacing=0><tr valign="top"><td width="100%" height="">
<div id="div_hidden_bloco_3"><!-- bloco_c -->
<TABLE align="center" id="hidden_bloco_3" class="scFormTable<?php echo $this->classes_100perc_fields['table'] ?>" width="100%" style="height: 100%;">   <tr>


    <TD colspan="1" height="20" class="scFormBlock">
     <TABLE style="padding: 0px; spacing: 0px; border-width: 0px;" width="100%" height="100%">
      <TR>
       <TD align="" valign="" class="scFormBlockFont"><?php if ('' != $this->Ini->Block_img_exp && '' != $this->Ini->Block_img_col && !$this->Ini->Export_img_zip) { echo "<table style=\"border-collapse: collapse; height: 100%; width: 100%\"><tr><td style=\"vertical-align: middle; border-width: 0px; padding: 0px 2px 0px 0px\"><img id=\"SC_blk_pdf3\" src=\"" . $this->Ini->path_icones . "/" . $this->Ini->Block_img_col . "\" style=\"border: 0px; float: left\" class=\"sc-ui-block-control\"></td><td style=\"border-width: 0px; padding: 0px; width: 100%;\" class=\"scFormBlockAlign\">"; } ?>Detalles de abono<?php if ('' != $this->Ini->Block_img_exp && '' != $this->Ini->Block_img_col && !$this->Ini->Export_img_zip) { echo "</td></tr></table>"; } ?></TD>
       
      </TR>
     </TABLE>
    </TD>




   </tr>
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['caja_detalle']))
    {
        $this->nm_new_label['caja_detalle'] = "";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $caja_detalle = $this->caja_detalle;
   $sStyleHidden_caja_detalle = '';
   if (isset($this->nmgp_cmp_hidden['caja_detalle']) && $this->nmgp_cmp_hidden['caja_detalle'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['caja_detalle']);
       $sStyleHidden_caja_detalle = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_caja_detalle = 'display: none;';
   $sStyleReadInp_caja_detalle = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['caja_detalle']) && $this->nmgp_cmp_readonly['caja_detalle'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['caja_detalle']);
       $sStyleReadLab_caja_detalle = '';
       $sStyleReadInp_caja_detalle = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['caja_detalle']) && $this->nmgp_cmp_hidden['caja_detalle'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="caja_detalle" value="<?php echo $this->form_encode_input($caja_detalle) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_caja_detalle_line" id="hidden_field_data_caja_detalle" style="<?php echo $sStyleHidden_caja_detalle; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td width="100%" class="scFormDataFontOdd css_caja_detalle_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_caja_detalle_label" style=""><span id="id_label_caja_detalle"><?php echo $this->nm_new_label['caja_detalle']; ?></span></span><br>
<?php
 if (isset($_SESSION['scriptcase']['dashboard_scinit'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_io_caja_ingreso_mob']['dashboard_info']['dashboard_app'] ][ $this->Ini->sc_lig_target['C_@scinf_caja_detalle'] ]) && '' != $_SESSION['scriptcase']['dashboard_scinit'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_io_caja_ingreso_mob']['dashboard_info']['dashboard_app'] ][ $this->Ini->sc_lig_target['C_@scinf_caja_detalle'] ]) {
     $_SESSION['sc_session'][$this->Ini->sc_page]['form_io_caja_ingreso_mob']['form_io_caja_detalle_mob_script_case_init'] = $_SESSION['scriptcase']['dashboard_scinit'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_io_caja_ingreso_mob']['dashboard_info']['dashboard_app'] ][ $this->Ini->sc_lig_target['C_@scinf_caja_detalle'] ];
 }
 else {
     $_SESSION['sc_session'][$this->Ini->sc_page]['form_io_caja_ingreso_mob']['form_io_caja_detalle_mob_script_case_init'] = $this->Ini->sc_page;
 }
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_io_caja_ingreso_mob']['form_io_caja_detalle_mob_script_case_init'] ]['form_io_caja_detalle_mob']['embutida_proc']  = false;
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_io_caja_ingreso_mob']['form_io_caja_detalle_mob_script_case_init'] ]['form_io_caja_detalle_mob']['embutida_form']  = true;
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_io_caja_ingreso_mob']['form_io_caja_detalle_mob_script_case_init'] ]['form_io_caja_detalle_mob']['embutida_call']  = true;
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_io_caja_ingreso_mob']['form_io_caja_detalle_mob_script_case_init'] ]['form_io_caja_detalle_mob']['embutida_multi'] = true;
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_io_caja_ingreso_mob']['form_io_caja_detalle_mob_script_case_init'] ]['form_io_caja_detalle_mob']['embutida_liga_form_insert'] = 'off';
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_io_caja_ingreso_mob']['form_io_caja_detalle_mob_script_case_init'] ]['form_io_caja_detalle_mob']['embutida_liga_form_update'] = 'off';
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_io_caja_ingreso_mob']['form_io_caja_detalle_mob_script_case_init'] ]['form_io_caja_detalle_mob']['embutida_liga_form_delete'] = 'off';
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_io_caja_ingreso_mob']['form_io_caja_detalle_mob_script_case_init'] ]['form_io_caja_detalle_mob']['embutida_liga_form_btn_nav'] = 'off';
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_io_caja_ingreso_mob']['form_io_caja_detalle_mob_script_case_init'] ]['form_io_caja_detalle_mob']['embutida_liga_grid_edit'] = '';
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_io_caja_ingreso_mob']['form_io_caja_detalle_mob_script_case_init'] ]['form_io_caja_detalle_mob']['embutida_liga_grid_edit_link'] = '';
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_io_caja_ingreso_mob']['form_io_caja_detalle_mob_script_case_init'] ]['form_io_caja_detalle_mob']['embutida_liga_qtd_reg'] = '10';
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_io_caja_ingreso_mob']['form_io_caja_detalle_mob_script_case_init'] ]['form_io_caja_detalle_mob']['embutida_liga_tp_pag'] = 'total';
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_io_caja_ingreso_mob']['form_io_caja_detalle_mob_script_case_init'] ]['form_io_caja_detalle_mob']['embutida_parms'] = "NM_btn_insert*scinN*scoutNM_btn_update*scinN*scoutNM_btn_delete*scinN*scoutNM_btn_navega*scinN*scout";
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_io_caja_ingreso_mob']['form_io_caja_detalle_mob_script_case_init'] ]['form_io_caja_detalle_mob']['foreign_key']['id_caja'] = $this->nmgp_dados_form['id_caja'];
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_io_caja_ingreso_mob']['form_io_caja_detalle_mob_script_case_init'] ]['form_io_caja_detalle_mob']['where_filter'] = "id_caja = " . $this->nmgp_dados_form['id_caja'] . "";
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_io_caja_ingreso_mob']['form_io_caja_detalle_mob_script_case_init'] ]['form_io_caja_detalle_mob']['where_detal']  = "id_caja = " . $this->nmgp_dados_form['id_caja'] . "";
 if ($_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_io_caja_ingreso_mob']['form_io_caja_detalle_mob_script_case_init'] ]['form_io_caja_ingreso_mob']['total'] < 0)
 {
     $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_io_caja_ingreso_mob']['form_io_caja_detalle_mob_script_case_init'] ]['form_io_caja_detalle_mob']['where_filter'] = "1 <> 1";
 }
 $sDetailSrc = ('novo' == $this->nmgp_opcao) ? 'form_io_caja_ingreso_mob_empty.htm' : $this->Ini->link_form_io_caja_detalle_mob_edit . '?script_case_init=' . $this->form_encode_input($this->Ini->sc_page) . '&script_case_detail=Y';
 foreach ($_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_io_caja_ingreso_mob']['form_io_caja_detalle_mob_script_case_init'] ]['form_io_caja_detalle_mob'] as $i => $v)
 {
     $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_io_caja_ingreso_mob']['form_io_caja_detalle_mob_script_case_init'] ]['form_io_caja_detalle'][$i] = $v;
 }
if (isset($this->Ini->sc_lig_target['C_@scinf_caja_detalle']) && 'nmsc_iframe_liga_form_io_caja_detalle_mob' != $this->Ini->sc_lig_target['C_@scinf_caja_detalle'])
{
    if ('novo' != $this->nmgp_opcao)
    {
        $sDetailSrc .= '&under_dashboard=1&dashboard_app=' . $_SESSION['sc_session'][$this->Ini->sc_page]['form_io_caja_ingreso_mob']['dashboard_info']['dashboard_app'] . '&own_widget=' . $this->Ini->sc_lig_target['C_@scinf_caja_detalle'] . '&parent_widget=' . $_SESSION['sc_session'][$this->Ini->sc_page]['form_io_caja_ingreso_mob']['dashboard_info']['own_widget'];
        $sDetailSrc  = $this->addUrlParam($sDetailSrc, 'script_case_init', $_SESSION['sc_session'][$this->Ini->sc_page]['form_io_caja_ingreso_mob']['form_io_caja_detalle_mob_script_case_init']);
    }
?>
<script type="text/javascript">
$(function() {
    scOpenMasterDetail("<?php echo $this->Ini->sc_lig_target['C_@scinf_caja_detalle'] ?>", "<?php echo $sDetailSrc; ?>");
});
</script>
<?php
}
else
{
?>
<iframe border="0" id="nmsc_iframe_liga_form_io_caja_detalle_mob"  marginWidth="0" marginHeight="0" frameborder="0" valign="top" height="100" width="100%" name="nmsc_iframe_liga_form_io_caja_detalle_mob"  scrolling="auto" src="<?php echo $sDetailSrc; ?>"></iframe>
<?php
}
?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_caja_detalle_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_caja_detalle_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 






<?php $sStyleHidden_caja_detalle_dumb = ('' == $sStyleHidden_caja_detalle) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_caja_detalle_dumb" style="<?php echo $sStyleHidden_caja_detalle_dumb; ?>"></TD>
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
       <TD align="" valign="" class="scFormBlockFont"><?php if ('' != $this->Ini->Block_img_exp && '' != $this->Ini->Block_img_col && !$this->Ini->Export_img_zip) { echo "<table style=\"border-collapse: collapse; height: 100%; width: 100%\"><tr><td style=\"vertical-align: middle; border-width: 0px; padding: 0px 2px 0px 0px\"><img id=\"SC_blk_pdf4\" src=\"" . $this->Ini->path_icones . "/" . $this->Ini->Block_img_col . "\" style=\"border: 0px; float: left\" class=\"sc-ui-block-control\"></td><td style=\"border-width: 0px; padding: 0px; width: 100%;\" class=\"scFormBlockAlign\">"; } ?>Resumen<?php if ('' != $this->Ini->Block_img_exp && '' != $this->Ini->Block_img_col && !$this->Ini->Export_img_zip) { echo "</td></tr></table>"; } ?></TD>
       
      </TR>
     </TABLE>
    </TD>




   </tr>
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['tot_retefuente']))
    {
        $this->nm_new_label['tot_retefuente'] = "Tot Retefuente:";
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
        $this->nm_new_label['tot_reteiva'] = "Tot Reteiva:";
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
        $this->nm_new_label['tot_reteica'] = "Tot Reteica:";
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
        $this->nm_new_label['tot_desc'] = "Total Descuento:";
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
        $this->nm_new_label['tot_abono'] = "Total abonado:";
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
        $this->nm_new_label['total'] = "Total transacción:";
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

    <TD class="scFormDataOdd css_tot_saldo_line" id="hidden_field_data_tot_saldo" style="<?php echo $sStyleHidden_tot_saldo; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_tot_saldo_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_tot_saldo_label" style=""><span id="id_label_tot_saldo"><?php echo $this->nm_new_label['tot_saldo']; ?></span></span><br><input type="hidden" name="tot_saldo" value="<?php echo $this->form_encode_input($tot_saldo); ?>"><span id="id_ajax_label_tot_saldo"><?php echo nl2br($tot_saldo); ?></span>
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
   <a name="bloco_5"></a>
   <table width="100%" height="100%" cellpadding="0" cellspacing=0><tr valign="top"><td width="100%" height="">
<div id="div_hidden_bloco_5"><!-- bloco_c -->
<TABLE align="center" id="hidden_bloco_5" class="scFormTable<?php echo $this->classes_100perc_fields['table'] ?>" width="100%" style="height: 100%;">   <tr>


    <TD colspan="1" height="20" class="scFormBlock">
     <TABLE style="padding: 0px; spacing: 0px; border-width: 0px;" width="100%" height="100%">
      <TR>
       <TD align="" valign="" class="scFormBlockFont"><?php if ('' != $this->Ini->Block_img_exp && '' != $this->Ini->Block_img_col && !$this->Ini->Export_img_zip) { echo "<table style=\"border-collapse: collapse; height: 100%; width: 100%\"><tr><td style=\"vertical-align: middle; border-width: 0px; padding: 0px 2px 0px 0px\"><img id=\"SC_blk_pdf5\" src=\"" . $this->Ini->path_icones . "/" . $this->Ini->Block_img_col . "\" style=\"border: 0px; float: left\" class=\"sc-ui-block-control\"></td><td style=\"border-width: 0px; padding: 0px; width: 100%;\" class=\"scFormBlockAlign\">"; } ?>Detalles de pago<?php if ('' != $this->Ini->Block_img_exp && '' != $this->Ini->Block_img_col && !$this->Ini->Export_img_zip) { echo "</td></tr></table>"; } ?></TD>
       
      </TR>
     </TABLE>
    </TD>




   </tr>
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['caja_pagos']))
    {
        $this->nm_new_label['caja_pagos'] = "";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $caja_pagos = $this->caja_pagos;
   $sStyleHidden_caja_pagos = '';
   if (isset($this->nmgp_cmp_hidden['caja_pagos']) && $this->nmgp_cmp_hidden['caja_pagos'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['caja_pagos']);
       $sStyleHidden_caja_pagos = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_caja_pagos = 'display: none;';
   $sStyleReadInp_caja_pagos = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['caja_pagos']) && $this->nmgp_cmp_readonly['caja_pagos'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['caja_pagos']);
       $sStyleReadLab_caja_pagos = '';
       $sStyleReadInp_caja_pagos = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['caja_pagos']) && $this->nmgp_cmp_hidden['caja_pagos'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="caja_pagos" value="<?php echo $this->form_encode_input($caja_pagos) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_caja_pagos_line" id="hidden_field_data_caja_pagos" style="<?php echo $sStyleHidden_caja_pagos; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td width="100%" class="scFormDataFontOdd css_caja_pagos_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_caja_pagos_label" style=""><span id="id_label_caja_pagos"><?php echo $this->nm_new_label['caja_pagos']; ?></span></span><br>
<?php
 if (isset($_SESSION['scriptcase']['dashboard_scinit'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_io_caja_ingreso_mob']['dashboard_info']['dashboard_app'] ][ $this->Ini->sc_lig_target['C_@scinf_caja_pagos'] ]) && '' != $_SESSION['scriptcase']['dashboard_scinit'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_io_caja_ingreso_mob']['dashboard_info']['dashboard_app'] ][ $this->Ini->sc_lig_target['C_@scinf_caja_pagos'] ]) {
     $_SESSION['sc_session'][$this->Ini->sc_page]['form_io_caja_ingreso_mob']['form_io_caja_pagos_mob_script_case_init'] = $_SESSION['scriptcase']['dashboard_scinit'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_io_caja_ingreso_mob']['dashboard_info']['dashboard_app'] ][ $this->Ini->sc_lig_target['C_@scinf_caja_pagos'] ];
 }
 else {
     $_SESSION['sc_session'][$this->Ini->sc_page]['form_io_caja_ingreso_mob']['form_io_caja_pagos_mob_script_case_init'] = $this->Ini->sc_page;
 }
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_io_caja_ingreso_mob']['form_io_caja_pagos_mob_script_case_init'] ]['form_io_caja_pagos_mob']['embutida_proc']  = false;
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_io_caja_ingreso_mob']['form_io_caja_pagos_mob_script_case_init'] ]['form_io_caja_pagos_mob']['embutida_form']  = true;
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_io_caja_ingreso_mob']['form_io_caja_pagos_mob_script_case_init'] ]['form_io_caja_pagos_mob']['embutida_call']  = true;
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_io_caja_ingreso_mob']['form_io_caja_pagos_mob_script_case_init'] ]['form_io_caja_pagos_mob']['embutida_multi'] = false;
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_io_caja_ingreso_mob']['form_io_caja_pagos_mob_script_case_init'] ]['form_io_caja_pagos_mob']['embutida_liga_form_insert'] = 'off';
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_io_caja_ingreso_mob']['form_io_caja_pagos_mob_script_case_init'] ]['form_io_caja_pagos_mob']['embutida_liga_form_update'] = 'off';
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_io_caja_ingreso_mob']['form_io_caja_pagos_mob_script_case_init'] ]['form_io_caja_pagos_mob']['embutida_liga_form_delete'] = 'off';
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_io_caja_ingreso_mob']['form_io_caja_pagos_mob_script_case_init'] ]['form_io_caja_pagos_mob']['embutida_liga_form_btn_nav'] = 'off';
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_io_caja_ingreso_mob']['form_io_caja_pagos_mob_script_case_init'] ]['form_io_caja_pagos_mob']['embutida_liga_grid_edit'] = 'off';
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_io_caja_ingreso_mob']['form_io_caja_pagos_mob_script_case_init'] ]['form_io_caja_pagos_mob']['embutida_liga_grid_edit_link'] = 'off';
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_io_caja_ingreso_mob']['form_io_caja_pagos_mob_script_case_init'] ]['form_io_caja_pagos_mob']['embutida_liga_qtd_reg'] = '10';
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_io_caja_ingreso_mob']['form_io_caja_pagos_mob_script_case_init'] ]['form_io_caja_pagos_mob']['embutida_liga_tp_pag'] = 'total';
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_io_caja_ingreso_mob']['form_io_caja_pagos_mob_script_case_init'] ]['form_io_caja_pagos_mob']['embutida_parms'] = "variable_caja*scin" . $this->nmgp_dados_form['id_caja'] . "*scoutNM_btn_insert*scinN*scoutNM_btn_update*scinN*scoutNM_btn_delete*scinN*scoutNM_btn_navega*scinN*scout";
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_io_caja_ingreso_mob']['form_io_caja_pagos_mob_script_case_init'] ]['form_io_caja_pagos_mob']['foreign_key']['id_caja'] = $this->nmgp_dados_form['id_caja'];
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_io_caja_ingreso_mob']['form_io_caja_pagos_mob_script_case_init'] ]['form_io_caja_pagos_mob']['where_filter'] = "id_caja = " . $this->nmgp_dados_form['id_caja'] . "";
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_io_caja_ingreso_mob']['form_io_caja_pagos_mob_script_case_init'] ]['form_io_caja_pagos_mob']['where_detal']  = "id_caja = " . $this->nmgp_dados_form['id_caja'] . "";
 if ($_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_io_caja_ingreso_mob']['form_io_caja_pagos_mob_script_case_init'] ]['form_io_caja_ingreso_mob']['total'] < 0)
 {
     $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_io_caja_ingreso_mob']['form_io_caja_pagos_mob_script_case_init'] ]['form_io_caja_pagos_mob']['where_filter'] = "1 <> 1";
 }
 $sDetailSrc = ('novo' == $this->nmgp_opcao) ? 'form_io_caja_ingreso_mob_empty.htm' : $this->Ini->link_form_io_caja_pagos_mob_edit . '?script_case_init=' . $this->form_encode_input($this->Ini->sc_page) . '&script_case_detail=Y';
 foreach ($_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_io_caja_ingreso_mob']['form_io_caja_pagos_mob_script_case_init'] ]['form_io_caja_pagos_mob'] as $i => $v)
 {
     $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_io_caja_ingreso_mob']['form_io_caja_pagos_mob_script_case_init'] ]['form_io_caja_pagos'][$i] = $v;
 }
if (isset($this->Ini->sc_lig_target['C_@scinf_caja_pagos']) && 'nmsc_iframe_liga_form_io_caja_pagos_mob' != $this->Ini->sc_lig_target['C_@scinf_caja_pagos'])
{
    if ('novo' != $this->nmgp_opcao)
    {
        $sDetailSrc .= '&under_dashboard=1&dashboard_app=' . $_SESSION['sc_session'][$this->Ini->sc_page]['form_io_caja_ingreso_mob']['dashboard_info']['dashboard_app'] . '&own_widget=' . $this->Ini->sc_lig_target['C_@scinf_caja_pagos'] . '&parent_widget=' . $_SESSION['sc_session'][$this->Ini->sc_page]['form_io_caja_ingreso_mob']['dashboard_info']['own_widget'];
        $sDetailSrc  = $this->addUrlParam($sDetailSrc, 'script_case_init', $_SESSION['sc_session'][$this->Ini->sc_page]['form_io_caja_ingreso_mob']['form_io_caja_pagos_mob_script_case_init']);
    }
?>
<script type="text/javascript">
$(function() {
    scOpenMasterDetail("<?php echo $this->Ini->sc_lig_target['C_@scinf_caja_pagos'] ?>", "<?php echo $sDetailSrc; ?>");
});
</script>
<?php
}
else
{
?>
<iframe border="0" id="nmsc_iframe_liga_form_io_caja_pagos_mob"  marginWidth="0" marginHeight="0" frameborder="0" valign="top" height="100" width="100%" name="nmsc_iframe_liga_form_io_caja_pagos_mob"  scrolling="auto" src="<?php echo $sDetailSrc; ?>"></iframe>
<?php
}
?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_caja_pagos_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_caja_pagos_text"></span></td></tr></table></td></tr></table> </TD>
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
        $this->nm_new_label['centro_costo'] = "Centro de costo";
    }
?>
<?php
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
<?php if (isset($this->nmgp_cmp_hidden['centro_costo']) && $this->nmgp_cmp_hidden['centro_costo'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="centro_costo" value="<?php echo $this->form_encode_input($centro_costo) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_centro_costo_line" id="hidden_field_data_centro_costo" style="<?php echo $sStyleHidden_centro_costo; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_centro_costo_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_centro_costo_label" style=""><span id="id_label_centro_costo"><?php echo $this->nm_new_label['centro_costo']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["centro_costo"]) &&  $this->nmgp_cmp_readonly["centro_costo"] == "on") { 

 ?>
<input type="hidden" name="centro_costo" value="<?php echo $this->form_encode_input($centro_costo) . "\">" . $centro_costo . ""; ?>
<?php } else { ?>

<?php
$aRecData['centro_costo'] = $this->centro_costo;
$aLookup = array();
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_io_caja_ingreso_mob']['Lookup_centro_costo']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_io_caja_ingreso_mob']['Lookup_centro_costo'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_io_caja_ingreso_mob']['Lookup_centro_costo']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_io_caja_ingreso_mob']['Lookup_centro_costo'] = array(); 
    }

   $old_value_fecha = $this->fecha;
   $old_value_fecha_hora = $this->fecha_hora;
   $old_value_tercero = $this->tercero;
   $old_value_valor = $this->valor;
   $old_value_mov_inventario = $this->mov_inventario;
   $old_value_saldo_actual = $this->saldo_actual;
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
   $old_value_dife = $this->dife;
   $old_value_total = $this->total;
   $old_value_tot_saldo = $this->tot_saldo;
   $old_value_centro_costo = $this->centro_costo;
   $old_value_movimiento = $this->movimiento;
   $this->nm_tira_formatacao();
   $this->nm_converte_datas(false);

   $this->nm_clear_val("centro_costo");

   $unformatted_value_fecha = $this->fecha;
   $unformatted_value_fecha_hora = $this->fecha_hora;
   $unformatted_value_tercero = $this->tercero;
   $unformatted_value_valor = $this->valor;
   $unformatted_value_mov_inventario = $this->mov_inventario;
   $unformatted_value_saldo_actual = $this->saldo_actual;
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
   $unformatted_value_dife = $this->dife;
   $unformatted_value_total = $this->total;
   $unformatted_value_tot_saldo = $this->tot_saldo;
   $unformatted_value_centro_costo = $this->centro_costo;
   $unformatted_value_movimiento = $this->movimiento;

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
   $aliado_anticipo_ing_val_str = "";
   if (!empty($this->aliado_anticipo_ing))
   {
       if (is_array($this->aliado_anticipo_ing))
       {
           $Tmp_array = $this->aliado_anticipo_ing;
       }
       else
       {
           $Tmp_array = explode(";", $this->aliado_anticipo_ing);
       }
       $aliado_anticipo_ing_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $aliado_anticipo_ing_val_str)
          {
             $aliado_anticipo_ing_val_str .= ", ";
          }
          $aliado_anticipo_ing_val_str .= $Tmp_val_cmp;
       }
   }
   $nm_comando = "SELECT codigoempresa, razonsocial FROM centrocostos WHERE codigoempresa = " . substr($this->Db->qstr($this->centro_costo), 1, -1) . " ORDER BY razonsocial";

   $this->fecha = $old_value_fecha;
   $this->fecha_hora = $old_value_fecha_hora;
   $this->tercero = $old_value_tercero;
   $this->valor = $old_value_valor;
   $this->mov_inventario = $old_value_mov_inventario;
   $this->saldo_actual = $old_value_saldo_actual;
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
   $this->dife = $old_value_dife;
   $this->total = $old_value_total;
   $this->tot_saldo = $old_value_tot_saldo;
   $this->centro_costo = $old_value_centro_costo;
   $this->movimiento = $old_value_movimiento;

   if ('' != $this->centro_costo)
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
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_io_caja_ingreso_mob']['Lookup_centro_costo'][] = $rs->fields[0];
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
$sAutocompValue = (isset($aLookup[0][$unformatted_value_centro_costo])) ? $aLookup[0][$unformatted_value_centro_costo] : $this->centro_costo;
$centro_costo_look = (isset($aLookup[0][$unformatted_value_centro_costo])) ? $aLookup[0][$unformatted_value_centro_costo] : $this->centro_costo;
?>
<span id="id_read_on_centro_costo" class="sc-ui-readonly-centro_costo css_centro_costo_line" style="<?php echo $sStyleReadLab_centro_costo; ?>"><?php echo $this->form_format_readonly("centro_costo", str_replace("<", "&lt;", $centro_costo_look)); ?></span><span id="id_read_off_centro_costo" class="css_read_off_centro_costo<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_centro_costo; ?>">
 <input class="sc-js-input scFormObjectOdd css_centro_costo_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="display: none;" id="id_sc_field_centro_costo" type=text name="centro_costo" value="<?php echo $this->form_encode_input($centro_costo) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=15"; } ?> style="display: none" alt="{datatype: 'integer', maxLength: 11, thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['centro_costo']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['centro_costo']['symbol_fmt']; ?>, allowNegative: false, onlyNegative: false, negativePos: <?php echo (4 == $this->field_config['centro_costo']['format_neg'] ? "'suffix'" : "'prefix'") ?>, alignment: 'left', enterTab: true, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" >
<?php
$aRecData['centro_costo'] = $this->centro_costo;
$aLookup = array();
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_io_caja_ingreso_mob']['Lookup_centro_costo']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_io_caja_ingreso_mob']['Lookup_centro_costo'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_io_caja_ingreso_mob']['Lookup_centro_costo']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_io_caja_ingreso_mob']['Lookup_centro_costo'] = array(); 
    }

   $old_value_fecha = $this->fecha;
   $old_value_fecha_hora = $this->fecha_hora;
   $old_value_tercero = $this->tercero;
   $old_value_valor = $this->valor;
   $old_value_mov_inventario = $this->mov_inventario;
   $old_value_saldo_actual = $this->saldo_actual;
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
   $old_value_dife = $this->dife;
   $old_value_total = $this->total;
   $old_value_tot_saldo = $this->tot_saldo;
   $old_value_centro_costo = $this->centro_costo;
   $old_value_movimiento = $this->movimiento;
   $this->nm_tira_formatacao();
   $this->nm_converte_datas(false);

   $this->nm_clear_val("centro_costo");

   $unformatted_value_fecha = $this->fecha;
   $unformatted_value_fecha_hora = $this->fecha_hora;
   $unformatted_value_tercero = $this->tercero;
   $unformatted_value_valor = $this->valor;
   $unformatted_value_mov_inventario = $this->mov_inventario;
   $unformatted_value_saldo_actual = $this->saldo_actual;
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
   $unformatted_value_dife = $this->dife;
   $unformatted_value_total = $this->total;
   $unformatted_value_tot_saldo = $this->tot_saldo;
   $unformatted_value_centro_costo = $this->centro_costo;
   $unformatted_value_movimiento = $this->movimiento;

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
   $aliado_anticipo_ing_val_str = "";
   if (!empty($this->aliado_anticipo_ing))
   {
       if (is_array($this->aliado_anticipo_ing))
       {
           $Tmp_array = $this->aliado_anticipo_ing;
       }
       else
       {
           $Tmp_array = explode(";", $this->aliado_anticipo_ing);
       }
       $aliado_anticipo_ing_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $aliado_anticipo_ing_val_str)
          {
             $aliado_anticipo_ing_val_str .= ", ";
          }
          $aliado_anticipo_ing_val_str .= $Tmp_val_cmp;
       }
   }
   $nm_comando = "SELECT codigoempresa, razonsocial FROM centrocostos WHERE codigoempresa = " . substr($this->Db->qstr($this->centro_costo), 1, -1) . " ORDER BY razonsocial";

   $this->fecha = $old_value_fecha;
   $this->fecha_hora = $old_value_fecha_hora;
   $this->tercero = $old_value_tercero;
   $this->valor = $old_value_valor;
   $this->mov_inventario = $old_value_mov_inventario;
   $this->saldo_actual = $old_value_saldo_actual;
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
   $this->dife = $old_value_dife;
   $this->total = $old_value_total;
   $this->tot_saldo = $old_value_tot_saldo;
   $this->centro_costo = $old_value_centro_costo;
   $this->movimiento = $old_value_movimiento;

   if ('' != $this->centro_costo)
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
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_io_caja_ingreso_mob']['Lookup_centro_costo'][] = $rs->fields[0];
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
$sAutocompValue = (isset($aLookup[0][$unformatted_value_centro_costo])) ? $aLookup[0][$unformatted_value_centro_costo] : '';
$centro_costo_look = (isset($aLookup[0][$unformatted_value_centro_costo])) ? $aLookup[0][$unformatted_value_centro_costo] : '';
?>
<input type="text" id="id_ac_centro_costo" name="centro_costo_autocomp" class="scFormObjectOdd sc-ui-autocomp-centro_costo sc-js-input css_centro_costo_obj<?php echo $this->classes_100perc_fields['input'] ?>" size="30" value="<?php echo $sAutocompValue; ?>" alt="{type: 'checkbox', enterTab: true}" /></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_centro_costo_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_centro_costo_text"></span></td></tr></table></td></tr></table> </TD>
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
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_io_caja_ingreso_mob']['Lookup_prefijo']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_io_caja_ingreso_mob']['Lookup_prefijo'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_io_caja_ingreso_mob']['Lookup_prefijo']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_io_caja_ingreso_mob']['Lookup_prefijo'] = array(); 
    }

   $old_value_fecha = $this->fecha;
   $old_value_fecha_hora = $this->fecha_hora;
   $old_value_tercero = $this->tercero;
   $old_value_valor = $this->valor;
   $old_value_mov_inventario = $this->mov_inventario;
   $old_value_saldo_actual = $this->saldo_actual;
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
   $old_value_dife = $this->dife;
   $old_value_total = $this->total;
   $old_value_tot_saldo = $this->tot_saldo;
   $old_value_centro_costo = $this->centro_costo;
   $old_value_movimiento = $this->movimiento;
   $this->nm_tira_formatacao();
   $this->nm_converte_datas(false);


   $unformatted_value_fecha = $this->fecha;
   $unformatted_value_fecha_hora = $this->fecha_hora;
   $unformatted_value_tercero = $this->tercero;
   $unformatted_value_valor = $this->valor;
   $unformatted_value_mov_inventario = $this->mov_inventario;
   $unformatted_value_saldo_actual = $this->saldo_actual;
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
   $unformatted_value_dife = $this->dife;
   $unformatted_value_total = $this->total;
   $unformatted_value_tot_saldo = $this->tot_saldo;
   $unformatted_value_centro_costo = $this->centro_costo;
   $unformatted_value_movimiento = $this->movimiento;

   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_sybase))
   {
       $nm_comando = "SELECT prefijo, prefijo + ' - ' + descripcion FROM tipo_formulario_prefijo WHERE (id_formulario=9) AND prefijo = '" . substr($this->Db->qstr($this->prefijo), 1, -1) . "' ORDER BY prefijo, descripcion";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mysql))
   {
       $nm_comando = "SELECT prefijo, concat(prefijo,' - ',descripcion) FROM tipo_formulario_prefijo WHERE (id_formulario=9) AND prefijo = '" . substr($this->Db->qstr($this->prefijo), 1, -1) . "' ORDER BY prefijo, descripcion";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))
   {
       $nm_comando = "SELECT prefijo, prefijo&' - '&descripcion FROM tipo_formulario_prefijo WHERE (id_formulario=9) AND prefijo = '" . substr($this->Db->qstr($this->prefijo), 1, -1) . "' ORDER BY prefijo, descripcion";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_postgres))
   {
       $nm_comando = "SELECT prefijo, prefijo||' - '||descripcion FROM tipo_formulario_prefijo WHERE (id_formulario=9) AND prefijo = '" . substr($this->Db->qstr($this->prefijo), 1, -1) . "' ORDER BY prefijo, descripcion";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
   {
       $nm_comando = "SELECT prefijo, prefijo + ' - ' + descripcion FROM tipo_formulario_prefijo WHERE (id_formulario=9) AND prefijo = '" . substr($this->Db->qstr($this->prefijo), 1, -1) . "' ORDER BY prefijo, descripcion";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_db2))
   {
       $nm_comando = "SELECT prefijo, prefijo||' - '||descripcion FROM tipo_formulario_prefijo WHERE (id_formulario=9) AND prefijo = '" . substr($this->Db->qstr($this->prefijo), 1, -1) . "' ORDER BY prefijo, descripcion";
   }
   else
   {
       $nm_comando = "SELECT prefijo, prefijo||' - '||descripcion FROM tipo_formulario_prefijo WHERE (id_formulario=9) AND prefijo = '" . substr($this->Db->qstr($this->prefijo), 1, -1) . "' ORDER BY prefijo, descripcion";
   }

   $this->fecha = $old_value_fecha;
   $this->fecha_hora = $old_value_fecha_hora;
   $this->tercero = $old_value_tercero;
   $this->valor = $old_value_valor;
   $this->mov_inventario = $old_value_mov_inventario;
   $this->saldo_actual = $old_value_saldo_actual;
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
   $this->dife = $old_value_dife;
   $this->total = $old_value_total;
   $this->tot_saldo = $old_value_tot_saldo;
   $this->centro_costo = $old_value_centro_costo;
   $this->movimiento = $old_value_movimiento;

   $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_comando;
   $_SESSION['scriptcase']['sc_sql_ult_conexao'] = '';
   if ($nm_comando != "" && $rs = $this->Db->SelectLimit($nm_comando, 10, 0))
   {
       while (!$rs->EOF) 
       { 
              $aLookup[] = array($rs->fields[0] => $rs->fields[1]);
              $nmgp_def_dados .= $rs->fields[1] . "?#?" ; 
              $nmgp_def_dados .= $rs->fields[0] . "?#?N?@?" ; 
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_io_caja_ingreso_mob']['Lookup_prefijo'][] = $rs->fields[0];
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
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=40"; } ?> maxlength=5 style="display: none" alt="{datatype: 'text', maxLength: 5, allowedChars: '<?php echo $this->allowedCharsCharset("") ?>', lettersCase: '', enterTab: true, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" >
<?php
$aRecData['prefijo'] = $this->prefijo;
$aLookup = array();
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_io_caja_ingreso_mob']['Lookup_prefijo']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_io_caja_ingreso_mob']['Lookup_prefijo'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_io_caja_ingreso_mob']['Lookup_prefijo']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_io_caja_ingreso_mob']['Lookup_prefijo'] = array(); 
    }

   $old_value_fecha = $this->fecha;
   $old_value_fecha_hora = $this->fecha_hora;
   $old_value_tercero = $this->tercero;
   $old_value_valor = $this->valor;
   $old_value_mov_inventario = $this->mov_inventario;
   $old_value_saldo_actual = $this->saldo_actual;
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
   $old_value_dife = $this->dife;
   $old_value_total = $this->total;
   $old_value_tot_saldo = $this->tot_saldo;
   $old_value_centro_costo = $this->centro_costo;
   $old_value_movimiento = $this->movimiento;
   $this->nm_tira_formatacao();
   $this->nm_converte_datas(false);


   $unformatted_value_fecha = $this->fecha;
   $unformatted_value_fecha_hora = $this->fecha_hora;
   $unformatted_value_tercero = $this->tercero;
   $unformatted_value_valor = $this->valor;
   $unformatted_value_mov_inventario = $this->mov_inventario;
   $unformatted_value_saldo_actual = $this->saldo_actual;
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
   $unformatted_value_dife = $this->dife;
   $unformatted_value_total = $this->total;
   $unformatted_value_tot_saldo = $this->tot_saldo;
   $unformatted_value_centro_costo = $this->centro_costo;
   $unformatted_value_movimiento = $this->movimiento;

   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_sybase))
   {
       $nm_comando = "SELECT prefijo, prefijo + ' - ' + descripcion FROM tipo_formulario_prefijo WHERE (id_formulario=9) AND prefijo = '" . substr($this->Db->qstr($this->prefijo), 1, -1) . "' ORDER BY prefijo, descripcion";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mysql))
   {
       $nm_comando = "SELECT prefijo, concat(prefijo,' - ',descripcion) FROM tipo_formulario_prefijo WHERE (id_formulario=9) AND prefijo = '" . substr($this->Db->qstr($this->prefijo), 1, -1) . "' ORDER BY prefijo, descripcion";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))
   {
       $nm_comando = "SELECT prefijo, prefijo&' - '&descripcion FROM tipo_formulario_prefijo WHERE (id_formulario=9) AND prefijo = '" . substr($this->Db->qstr($this->prefijo), 1, -1) . "' ORDER BY prefijo, descripcion";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_postgres))
   {
       $nm_comando = "SELECT prefijo, prefijo||' - '||descripcion FROM tipo_formulario_prefijo WHERE (id_formulario=9) AND prefijo = '" . substr($this->Db->qstr($this->prefijo), 1, -1) . "' ORDER BY prefijo, descripcion";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
   {
       $nm_comando = "SELECT prefijo, prefijo + ' - ' + descripcion FROM tipo_formulario_prefijo WHERE (id_formulario=9) AND prefijo = '" . substr($this->Db->qstr($this->prefijo), 1, -1) . "' ORDER BY prefijo, descripcion";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_db2))
   {
       $nm_comando = "SELECT prefijo, prefijo||' - '||descripcion FROM tipo_formulario_prefijo WHERE (id_formulario=9) AND prefijo = '" . substr($this->Db->qstr($this->prefijo), 1, -1) . "' ORDER BY prefijo, descripcion";
   }
   else
   {
       $nm_comando = "SELECT prefijo, prefijo||' - '||descripcion FROM tipo_formulario_prefijo WHERE (id_formulario=9) AND prefijo = '" . substr($this->Db->qstr($this->prefijo), 1, -1) . "' ORDER BY prefijo, descripcion";
   }

   $this->fecha = $old_value_fecha;
   $this->fecha_hora = $old_value_fecha_hora;
   $this->tercero = $old_value_tercero;
   $this->valor = $old_value_valor;
   $this->mov_inventario = $old_value_mov_inventario;
   $this->saldo_actual = $old_value_saldo_actual;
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
   $this->dife = $old_value_dife;
   $this->total = $old_value_total;
   $this->tot_saldo = $old_value_tot_saldo;
   $this->centro_costo = $old_value_centro_costo;
   $this->movimiento = $old_value_movimiento;

   $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_comando;
   $_SESSION['scriptcase']['sc_sql_ult_conexao'] = '';
   if ($nm_comando != "" && $rs = $this->Db->SelectLimit($nm_comando, 10, 0))
   {
       while (!$rs->EOF) 
       { 
              $aLookup[] = array($rs->fields[0] => $rs->fields[1]);
              $nmgp_def_dados .= $rs->fields[1] . "?#?" ; 
              $nmgp_def_dados .= $rs->fields[0] . "?#?N?@?" ; 
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_io_caja_ingreso_mob']['Lookup_prefijo'][] = $rs->fields[0];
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
<input type="text" id="id_ac_prefijo" name="prefijo_autocomp" class="scFormObjectOdd sc-ui-autocomp-prefijo sc-js-input css_prefijo_obj<?php echo $this->classes_100perc_fields['input'] ?>" size="30" value="<?php echo $sAutocompValue; ?>" alt="{type: 'checkbox', enterTab: true}" /></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_prefijo_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_prefijo_text"></span></td></tr></table></td></tr></table> </TD>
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

    <TD class="scFormDataOdd css_movimiento_line" id="hidden_field_data_movimiento" style="<?php echo $sStyleHidden_movimiento; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_movimiento_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_movimiento_label" style=""><span id="id_label_movimiento"><?php echo $this->nm_new_label['movimiento']; ?></span><?php if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_io_caja_ingreso_mob']['php_cmp_required']['movimiento']) || $_SESSION['sc_session'][$this->Ini->sc_page]['form_io_caja_ingreso_mob']['php_cmp_required']['movimiento'] == "on") { ?> <span class="scFormRequiredOdd">*</span> <?php }?></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["movimiento"]) &&  $this->nmgp_cmp_readonly["movimiento"] == "on") { 

 ?>
<input type="hidden" name="movimiento" value="<?php echo $this->form_encode_input($movimiento) . "\">" . $movimiento . ""; ?>
<?php } else { ?>
<span id="id_read_on_movimiento" class="sc-ui-readonly-movimiento css_movimiento_line" style="<?php echo $sStyleReadLab_movimiento; ?>"><?php echo $this->form_format_readonly("movimiento", $this->form_encode_input($this->movimiento)); ?></span><span id="id_read_off_movimiento" class="css_read_off_movimiento<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_movimiento; ?>">
 <input class="sc-js-input scFormObjectOdd css_movimiento_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_movimiento" type=text name="movimiento" value="<?php echo $this->form_encode_input($movimiento) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=11"; } ?> alt="{datatype: 'integer', maxLength: 11, thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['movimiento']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['movimiento']['symbol_fmt']; ?>, allowNegative: false, onlyNegative: false, negativePos: <?php echo (4 == $this->field_config['movimiento']['format_neg'] ? "'suffix'" : "'prefix'") ?>, alignment: 'left', enterTab: true, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_movimiento_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_movimiento_text"></span></td></tr></table></td></tr></table> </TD>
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
  $nm_sc_blocos_da_pag = array(0,1,2,3,4,5);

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
  $nm_sc_blocos_da_pag = array(0,1,2,3,4,5);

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
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_io_caja_ingreso_mob']['masterValue']))
{
    if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_io_caja_ingreso_mob']['dashboard_info']['under_dashboard']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_io_caja_ingreso_mob']['dashboard_info']['under_dashboard']) {
?>
var dbParentFrame = $(parent.document).find("[name='<?php echo $_SESSION['sc_session'][$this->Ini->sc_page]['form_io_caja_ingreso_mob']['dashboard_info']['parent_widget']; ?>']");
if (dbParentFrame && dbParentFrame[0] && dbParentFrame[0].contentWindow.scAjaxDetailValue)
{
<?php
        foreach ($_SESSION['sc_session'][$this->Ini->sc_page]['form_io_caja_ingreso_mob']['masterValue'] as $cmp_master => $val_master)
        {
?>
    dbParentFrame[0].contentWindow.scAjaxDetailValue('<?php echo $cmp_master ?>', '<?php echo $val_master ?>');
<?php
        }
        unset($_SESSION['sc_session'][$this->Ini->sc_page]['form_io_caja_ingreso_mob']['masterValue']);
?>
}
<?php
    }
    else {
?>
if (parent && parent.scAjaxDetailValue)
{
<?php
        foreach ($_SESSION['sc_session'][$this->Ini->sc_page]['form_io_caja_ingreso_mob']['masterValue'] as $cmp_master => $val_master)
        {
?>
    parent.scAjaxDetailValue('<?php echo $cmp_master ?>', '<?php echo $val_master ?>');
<?php
        }
        unset($_SESSION['sc_session'][$this->Ini->sc_page]['form_io_caja_ingreso_mob']['masterValue']);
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
  if ("serial" == sFldName)
  {
    document.getElementById("head_mark_serial_0").innerHTML = sFldValue;
  }
}
</script>
<?php
if (isset($_POST['master_nav']) && 'on' == $_POST['master_nav'])
{
    if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_io_caja_ingreso_mob']['dashboard_info']['under_dashboard']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_io_caja_ingreso_mob']['dashboard_info']['under_dashboard']) {
?>
<script>
 var dbParentFrame = $(parent.document).find("[name='<?php echo $_SESSION['sc_session'][$this->Ini->sc_page]['form_io_caja_ingreso_mob']['dashboard_info']['parent_widget']; ?>']");
 dbParentFrame[0].contentWindow.scAjaxDetailStatus("form_io_caja_ingreso_mob");
</script>
<?php
    }
    else {
        $sTamanhoIframe = isset($_POST['sc_ifr_height']) && '' != $_POST['sc_ifr_height'] ? '"' . $_POST['sc_ifr_height'] . '"' : '$(document).innerHeight()';
?>
<script>
 parent.scAjaxDetailStatus("form_io_caja_ingreso_mob");
 parent.scAjaxDetailHeight("form_io_caja_ingreso_mob", <?php echo $sTamanhoIframe; ?>);
</script>
<?php
    }
}
elseif (isset($_GET['script_case_detail']) && 'Y' == $_GET['script_case_detail'])
{
    if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_io_caja_ingreso_mob']['dashboard_info']['under_dashboard']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_io_caja_ingreso_mob']['dashboard_info']['under_dashboard']) {
    }
    else {
    $sTamanhoIframe = isset($_GET['sc_ifr_height']) && '' != $_GET['sc_ifr_height'] ? '"' . $_GET['sc_ifr_height'] . '"' : '$(document).innerHeight()';
?>
<script>
 if (0 == <?php echo $sTamanhoIframe; ?>) {
  setTimeout(function() {
   parent.scAjaxDetailHeight("form_io_caja_ingreso_mob", <?php echo $sTamanhoIframe; ?>);
  }, 100);
 }
 else {
  parent.scAjaxDetailHeight("form_io_caja_ingreso_mob", <?php echo $sTamanhoIframe; ?>);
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
if ($this->lig_edit_lookup && isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_io_caja_ingreso_mob']['sc_modal']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_io_caja_ingreso_mob']['sc_modal'])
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
		if ($("#sc_b_del_t.sc-unique-btn-9").length && $("#sc_b_del_t.sc-unique-btn-9").is(":visible")) {
			nm_atualiza ('excluir');
			 return;
		}
	}
	function scBtnFn_sys_separator() {
		if ($("#sys_separator.sc-unique-btn-2").length && $("#sys_separator.sc-unique-btn-2").is(":visible")) {
			return false;
			 return;
		}
		if ($("#sys_separator.sc-unique-btn-3").length && $("#sys_separator.sc-unique-btn-3").is(":visible")) {
			return false;
			 return;
		}
		if ($("#sys_separator.sc-unique-btn-7").length && $("#sys_separator.sc-unique-btn-7").is(":visible")) {
			return false;
			 return;
		}
		if ($("#sys_separator.sc-unique-btn-10").length && $("#sys_separator.sc-unique-btn-10").is(":visible")) {
			return false;
			 return;
		}
		if ($("#sys_separator.sc-unique-btn-11").length && $("#sys_separator.sc-unique-btn-11").is(":visible")) {
			return false;
			 return;
		}
		if ($("#sys_separator.sc-unique-btn-15").length && $("#sys_separator.sc-unique-btn-15").is(":visible")) {
			return false;
			 return;
		}
	}
	function scBtnFn_btn_imprimir() {
		if ($("#sc_btn_imprimir_top").length && $("#sc_btn_imprimir_top").is(":visible")) {
			sc_btn_btn_imprimir()
			 return;
		}
	}
	function scBtnFn_imprimir_tiquete() {
		if ($("#sc_imprimir_tiquete_top").length && $("#sc_imprimir_tiquete_top").is(":visible")) {
			sc_btn_imprimir_tiquete()
			 return;
		}
	}
	function scBtnFn_sys_format_inc() {
		if ($("#sc_b_new_t.sc-unique-btn-4").length && $("#sc_b_new_t.sc-unique-btn-4").is(":visible")) {
			nm_move ('novo');
			 return;
		}
		if ($("#sc_b_ins_t.sc-unique-btn-5").length && $("#sc_b_ins_t.sc-unique-btn-5").is(":visible")) {
			nm_atualiza ('incluir');
			 return;
		}
		if ($("#sc_b_new_t.sc-unique-btn-12").length && $("#sc_b_new_t.sc-unique-btn-12").is(":visible")) {
			nm_move ('novo');
			 return;
		}
		if ($("#sc_b_ins_t.sc-unique-btn-13").length && $("#sc_b_ins_t.sc-unique-btn-13").is(":visible")) {
			nm_atualiza ('incluir');
			 return;
		}
	}
	function scBtnFn_sys_format_alt() {
		if ($("#sc_b_upd_t.sc-unique-btn-6").length && $("#sc_b_upd_t.sc-unique-btn-6").is(":visible")) {
			nm_atualiza ('alterar');
			 return;
		}
		if ($("#sc_b_upd_t.sc-unique-btn-14").length && $("#sc_b_upd_t.sc-unique-btn-14").is(":visible")) {
			nm_atualiza ('alterar');
			 return;
		}
	}
	function scBtnFn_btn_finalizar() {
		if ($("#sc_btn_finalizar_top").length && $("#sc_btn_finalizar_top").is(":visible")) {
			sc_btn_btn_finalizar()
			 return;
		}
	}
	function scBtnFn_Atras() {
		if ($("#sc_Atras_top").length && $("#sc_Atras_top").is(":visible")) {
			sc_btn_Atras()
			 return;
		}
	}
	function scBtnFn_sys_format_sai_modal() {
		if ($("#sc_b_sai_t.sc-unique-btn-8").length && $("#sc_b_sai_t.sc-unique-btn-8").is(":visible")) {
			scFormClose_F6('<?php echo $nm_url_saida; ?>'); return false;
			 return;
		}
		if ($("#sc_b_sai_t.sc-unique-btn-16").length && $("#sc_b_sai_t.sc-unique-btn-16").is(":visible")) {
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
<?php
$_SESSION['sc_session'][$this->Ini->sc_page]['form_io_caja_ingreso_mob']['buttonStatus'] = $this->nmgp_botoes;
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
