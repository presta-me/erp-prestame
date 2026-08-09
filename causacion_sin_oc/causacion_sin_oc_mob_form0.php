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
 <TITLE><?php if ('novo' == $this->nmgp_opcao) { echo strip_tags("FACTURA DE COMPRA"); } else { echo strip_tags("FACTURA DE COMPRA"); } ?></TITLE>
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
  var sc_img_mupload_pending = '<?php echo $this->Ini->path_icones; ?>/<?php echo $this->Ini->Img_mupload_pending; ?>';
  var sc_img_mupload_finished = '<?php echo $this->Ini->path_icones; ?>/<?php echo $this->Ini->Img_mupload_finished; ?>';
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
.css_read_off_fecha_facturap button {
	background-color: transparent;
	border: 0;
	padding: 0
}
.css_read_off_virtual_fechav button {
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
 if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['causacion_sin_oc_mob']['embutida_pdf']))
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
 <link rel="stylesheet" type="text/css" href="<?php echo $this->Ini->path_link ?>_lib/css/<?php echo $this->Ini->str_schema_all ?>_progressbar.css" />
 <link rel="stylesheet" type="text/css" href="<?php echo $this->Ini->path_link ?>_lib/css/<?php echo $this->Ini->str_schema_all ?>_progressbar<?php echo $_SESSION['scriptcase']['reg_conf']['css_dir'] ?>.css" />
<?php
   include_once("../_lib/css/" . $this->Ini->str_schema_all . "_tab.php");
 }
?>
 <link rel="stylesheet" type="text/css" href="<?php echo $this->Ini->path_link ?>causacion_sin_oc/causacion_sin_oc_<?php echo strtolower($_SESSION['scriptcase']['reg_conf']['css_dir']) ?>.css" />

<script>
var scFocusFirstErrorField = false;
var scFocusFirstErrorName  = "<?php echo $this->scFormFocusErrorName; ?>";
</script>

<?php
include_once("causacion_sin_oc_mob_sajax_js.php");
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

 function guardar_js() {
  nm_atualiza('alterar');
  return false;
 } // guardar_js

 function limpiar_modal_atributos() {
  // Obtén todos los elementos del DOM que tienen "items" en su ID
  const elementsToRemove = document.querySelectorAll('[id*="rowNum"]');
  
  // Itera sobre los elementos y elimínalos uno por uno
  elementsToRemove.forEach(element => {
      element.remove();
  });
  
  const elementsToRemoveVehi = document.querySelectorAll('[id*="rowVehiNum"]');
  
  elementsToRemoveVehi.forEach(element => {
      element.remove();
  });
  
  $('#btn_art_atributos').removeClass('btn-info').addClass('btn-default');
  $('#btn_art_atributos_vehiculos').removeClass('btn-info').addClass('btn-default');
  
  compraArtCantidad = 0;
  compraArtCantidadRestante = 0;
 } // limpiar_modal_atributos

 function recargar(identifica) {
  document.getElementById('nmsc_iframe_liga_'+identifica).contentDocument.location.reload(true);
 } // recargar

 function refresh_productos() {
  // {
  // var fram = document.getElementById('nmsc_iframe_liga_detalle_causacion_sin_oc_rename');
  // var srcant = fram.src;
  // fram.src='';
  // fram.src=srcant
  // }
  document.getElementById('nmsc_iframe_liga_detalle_causacion_sin_oc_rename').contentDocument.location.reload(true);
 } // refresh_productos

 function refresh_productos_oc() {
  // {
  // var fram = document.getElementById('nmsc_iframe_liga_form__tmp_detalle_orden_compra');
  // var srcant = fram.src;
  // fram.src='';
  // fram.src=srcant
  // }
  document.getElementById('nmsc_iframe_liga_form__tmp_detalle_orden_compra').contentDocument.location.reload(true);
  
 } // refresh_productos_oc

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
     if (F_name == "compras_multisede")
     {
        $('input[name="compras_multisede[]"]').prop("disabled", F_opc);
        if (F_opc == "disabled" || F_opc == true) {
            $('input[name="compras_multisede[]"]').addClass("scFormInputDisabled");
        }
        else {
            $('input[name="compras_multisede[]"]').removeClass("scFormInputDisabled");
        }
     }
     if (F_name == "estado")
     {
        $('input[name="estado"]').prop("disabled", F_opc);
        if (F_opc == "disabled" || F_opc == true) {
            $('input[name="estado"]').addClass("scFormInputDisabled");
        }
        else {
            $('input[name="estado"]').removeClass("scFormInputDisabled");
        }
     }
  }
 } // nm_field_disabled
<?php

include_once('causacion_sin_oc_mob_jquery.php');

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

  $("#hidden_bloco_2,#hidden_bloco_4,#hidden_bloco_7").each(function() {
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
 if($(".sc-ui-block-control").length) {
  preloadBlock = new Image();
  preloadBlock.src = "<?php echo $this->Ini->path_icones; ?>/" + sc_blockExp;
 }

 var show_block = {
    "hidden_bloco_2": true,
    "hidden_bloco_4": true,
    "hidden_bloco_7": true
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
    if ("hidden_bloco_5" == block_id) {
      scAjaxDetailHeight("detalle_causacion_sin_oc_rename", "500");
    }
    if ("hidden_bloco_6" == block_id) {
      scAjaxDetailHeight("form__tmp_detalle_orden_compra", $($("#nmsc_iframe_liga_form__tmp_detalle_orden_compra")[0].contentWindow.document).innerHeight());
    }
    if ("hidden_bloco_8" == block_id) {
      scAjaxDetailHeight("form_cruce_anticipos_prov", $($("#nmsc_iframe_liga_form_cruce_anticipos_prov")[0].contentWindow.document).innerHeight());
    }
    if ("hidden_bloco_9" == block_id) {
      scAjaxDetailHeight("form__tmp_prorratear", "600");
    }
    if ("hidden_bloco_11" == block_id) {
      scAjaxDetailHeight("form_af_causacion", "600");
    }
    if ("hidden_bloco_12" == block_id) {
      scAjaxDetailHeight("form_asientos_detalle_causacion", "800");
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


  $(".sc-ui-autocomp-proveedorid", elem).on("focus", function() {
   var sId = $(this).attr("id").substr(6);
   scEventControl_data[sId]["autocomp"] = true;
  }).on("blur", function() {
   var sId = $(this).attr("id").substr(6), sRow = "proveedorid" != sId ? sId.substr(11) : "";
   if ("" == $(this).val()) {
    var hasChanged = "" != $("#id_sc_field_" + sId).val();
    $("#id_sc_field_" + sId).val("");
    if (hasChanged) {
     do_ajax_causacion_sin_oc_mob_refresh_proveedorid(sRow);
     if ('function' == typeof do_ajax_causacion_sin_oc_mob_event_proveedorid_onchange) { do_ajax_causacion_sin_oc_mob_event_proveedorid_onchange(sRow); }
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
   minLength: 3,
   source: function (request, response) {
    $.ajax({
     url: "causacion_sin_oc_mob.php",
     dataType: "json",
     data: {
      term: request.term,
      nmgp_opcao: "ajax_autocomp",
      nmgp_parms: "NM_ajax_opcao?#?autocomp_proveedorid",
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
    var sId = $(this).attr("id").substr(6), sRow = 'proveedorid' != sId ? sId.substr(11) : '';
    if ("" == $(this).val()) {
     do_ajax_causacion_sin_oc_mob_event_proveedorid_onchange(sRow);
    }
   },
   focus: function (event, ui) {
    var sId = $(this).attr("id").substr(6), sRow = 'proveedorid' != sId ? sId.substr(11) : '';
    $("#id_sc_field_" + sId).val(ui.item.value);
    $(this).val(ui.item.label);
    event.preventDefault();
   },
   select: function (event, ui) {
    var sId = $(this).attr("id").substr(6), sRow = 'proveedorid' != sId ? sId.substr(11) : '';
    $("#id_sc_field_" + sId).val(ui.item.value);
    $(this).val(ui.item.label);
    do_ajax_causacion_sin_oc_mob_event_proveedorid_onchange(sRow);
    do_ajax_causacion_sin_oc_mob_refresh_proveedorid(sRow);
    event.preventDefault();
    $("#id_sc_field_" + sId).trigger("focus");
   }
  });
  $("#id_ac_proveedorid", elem).on("focus", function() {
    $("#id_sc_field_proveedorid").trigger("focus");
  }).on("blur", function() {
    $("#id_sc_field_proveedorid").trigger("blur");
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
     if ('function' == typeof do_ajax_causacion_sin_oc_mob_event_prefijo_onchange) { do_ajax_causacion_sin_oc_mob_event_prefijo_onchange(sRow); }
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
     url: "causacion_sin_oc_mob.php",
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
    ui.item.value = ui.item.value.toUpperCase();
    ui.item.label = ui.item.label.toUpperCase();
    $("#id_sc_field_" + sId).val(ui.item.value);
    $(this).val(ui.item.label);
    event.preventDefault();
   },
   select: function (event, ui) {
    var sId = $(this).attr("id").substr(6), sRow = 'prefijo' != sId ? sId.substr(7) : '';
    ui.item.value = ui.item.value.toUpperCase();
    ui.item.label = ui.item.label.toUpperCase();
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

  $(".sc-ui-autocomp-prov_mandante", elem).on("focus", function() {
   var sId = $(this).attr("id").substr(6);
   scEventControl_data[sId]["autocomp"] = true;
  }).on("blur", function() {
   var sId = $(this).attr("id").substr(6), sRow = "prov_mandante" != sId ? sId.substr(13) : "";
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
   width: "300px",
   ajax: {
    url: "causacion_sin_oc_mob.php",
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
      nmgp_parms: "NM_ajax_opcao?#?autocomp_prov_mandante",
      script_case_init: document.F2.script_case_init.value
     }
     return query;
    }
   }
  }).on("change", function(e) {
   var sId = $(this).attr("id").substr(6);
   $("#id_sc_field_" + sId).trigger("change");
  }).on("select2:open", function(e) {
   var sId = $(this).attr("id").substr(6), sRow = "prov_mandante" != sId ? sId.substr(13) : "";
   sc_causacion_sin_oc_mob_prov_mandante_onfocus("id_sc_field_" + sId, sRow);
  }).on("select2:close", function(e) {
   var sId = $(this).attr("id").substr(6);
   $("#id_sc_field_" + sId).trigger("blur");
  }).on("select2:select", function(e) {
   var sId = $(this).attr("id").substr(6);
   $("#id_sc_field_" + sId).val(e.params.data.id);
  });

  $(".sc-ui-autocomp-virtual_art", elem).on("focus", function() {
   var sId = $(this).attr("id").substr(6);
   scEventControl_data[sId]["autocomp"] = true;
  }).on("blur", function() {
   var sId = $(this).attr("id").substr(6), sRow = "virtual_art" != sId ? sId.substr(11) : "";
   if ("" == $(this).val()) {
    var hasChanged = "" != $("#id_sc_field_" + sId).val();
    $("#id_sc_field_" + sId).val("");
    if (hasChanged) {
     do_ajax_causacion_sin_oc_mob_refresh_virtual_art(sRow);
     if ('function' == typeof do_ajax_causacion_sin_oc_mob_event_virtual_art_onchange) { do_ajax_causacion_sin_oc_mob_event_virtual_art_onchange(sRow); }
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
   minLength: 3,
   source: function (request, response) {
    $.ajax({
     url: "causacion_sin_oc_mob.php",
     dataType: "json",
     data: {
      term: request.term,
      nmgp_opcao: "ajax_autocomp",
      nmgp_parms: "NM_ajax_opcao?#?autocomp_virtual_art",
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
    var sId = $(this).attr("id").substr(6), sRow = 'virtual_art' != sId ? sId.substr(11) : '';
    if ("" == $(this).val()) {
     do_ajax_causacion_sin_oc_mob_event_virtual_art_onchange(sRow);
    }
   },
   focus: function (event, ui) {
    var sId = $(this).attr("id").substr(6), sRow = 'virtual_art' != sId ? sId.substr(11) : '';
    $("#id_sc_field_" + sId).val(ui.item.value);
    $(this).val(ui.item.label);
    event.preventDefault();
   },
   select: function (event, ui) {
    var sId = $(this).attr("id").substr(6), sRow = 'virtual_art' != sId ? sId.substr(11) : '';
    $("#id_sc_field_" + sId).val(ui.item.value);
    $(this).val(ui.item.label);
    do_ajax_causacion_sin_oc_mob_event_virtual_art_onchange(sRow);
    do_ajax_causacion_sin_oc_mob_refresh_virtual_art(sRow);
    event.preventDefault();
    $("#id_sc_field_" + sId).trigger("focus");
   }
  });
  $("#id_ac_virtual_art", elem).on("focus", function() {
    $("#id_sc_field_virtual_art").trigger("focus");
  }).on("blur", function() {
    $("#id_sc_field_virtual_art").trigger("blur");
  });
}
</script>
</HEAD>
<?php
$str_iframe_body = ('F' == $_SESSION['sc_session'][$this->Ini->sc_page]['causacion_sin_oc_mob']['run_iframe'] || 'R' == $_SESSION['sc_session'][$this->Ini->sc_page]['causacion_sin_oc_mob']['run_iframe']) ? 'margin: 2px;' : '';
 if (isset($_SESSION['nm_aba_bg_color']))
 {
     $this->Ini->cor_bg_grid = $_SESSION['nm_aba_bg_color'];
     $this->Ini->img_fun_pag = $_SESSION['nm_aba_bg_img'];
 }
if ($GLOBALS["erro_incl"] == 1)
{
    $this->nmgp_opcao = "novo";
    $_SESSION['sc_session'][$this->Ini->sc_page]['causacion_sin_oc_mob']['opc_ant'] = "novo";
    $_SESSION['sc_session'][$this->Ini->sc_page]['causacion_sin_oc_mob']['recarga'] = "novo";
}
if (empty($_SESSION['sc_session'][$this->Ini->sc_page]['causacion_sin_oc_mob']['recarga']))
{
    $opcao_botoes = $this->nmgp_opcao;
}
else
{
    $opcao_botoes = $_SESSION['sc_session'][$this->Ini->sc_page]['causacion_sin_oc_mob']['recarga'];
}
if ('' != $this->ccostos)
{
    $this->lookup_ccostos($look_rpc_ccostos);
    $look_rpc_ccostos =  str_replace('<', '&lt;', $look_rpc_ccostos);
}
    $remove_margin = isset($_SESSION['sc_session'][$this->Ini->sc_page]['causacion_sin_oc_mob']['dashboard_info']['remove_margin']) && $_SESSION['sc_session'][$this->Ini->sc_page]['causacion_sin_oc_mob']['dashboard_info']['remove_margin'] ? 'margin: 0; ' : '';
    $remove_border = '';
    $vertical_center = '';
?>
<body class="scFormPage" style="<?php echo $remove_margin . $str_iframe_body . $vertical_center; ?>">
<?php

if (isset($_SESSION['scriptcase']['causacion_sin_oc']['error_buffer']) && '' != $_SESSION['scriptcase']['causacion_sin_oc']['error_buffer'])
{
    echo $_SESSION['scriptcase']['causacion_sin_oc']['error_buffer'];
}
elseif (!isset($this->NM_ajax_info['param']['buffer_output']) || !$this->NM_ajax_info['param']['buffer_output'])
{
    echo $sOBContents;
}

?>
<script type="text/javascript" src="<?php  echo $this->Ini->path_js . "/nm_rpc.js" ?>"> 
</script> 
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
 include_once("causacion_sin_oc_mob_js0.php");
?>
<script type="text/javascript" src="<?php  echo $this->Ini->path_js . "/nm_rpc.js" ?>"> 
</script> 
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
               action="causacion_sin_oc_mob.php" 
               onsubmit="return false;" 
               target="_self">
<input type="hidden" name="nmgp_url_saida" value="">
<?php
if ('novo' == $this->nmgp_opcao || 'incluir' == $this->nmgp_opcao)
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['causacion_sin_oc_mob']['insert_validation'] = md5(time() . rand(1, 99999));
?>
<input type="hidden" name="nmgp_ins_valid" value="<?php echo $_SESSION['sc_session'][$this->Ini->sc_page]['causacion_sin_oc_mob']['insert_validation']; ?>">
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
$_SESSION['scriptcase']['error_span_title']['causacion_sin_oc_mob'] = $this->Ini->Error_icon_span;
$_SESSION['scriptcase']['error_icon_title']['causacion_sin_oc_mob'] = '' != $this->Ini->Err_ico_title ? $this->Ini->path_icones . '/' . $this->Ini->Err_ico_title : '';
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
<table id="main_table_form"  align="center" cellpadding=0 cellspacing=0  width="100%%">
 <tr>
  <td>
  <div class="scFormBorder" style="<?php echo (isset($remove_border) ? $remove_border : ''); ?>">
   <table width='100%' cellspacing=0 cellpadding=0>
<?php
  if (!$this->Embutida_call && (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['causacion_sin_oc_mob']['mostra_cab']) || $_SESSION['sc_session'][$this->Ini->sc_page]['causacion_sin_oc_mob']['mostra_cab'] != "N") && (!$_SESSION['sc_session'][$this->Ini->sc_page]['causacion_sin_oc_mob']['dashboard_info']['under_dashboard'] || !$_SESSION['sc_session'][$this->Ini->sc_page]['causacion_sin_oc_mob']['dashboard_info']['compact_mode'] || $_SESSION['sc_session'][$this->Ini->sc_page]['causacion_sin_oc_mob']['dashboard_info']['maximized']))
  {
?>
<tr><td>
<TABLE width="100%" style="padding: 0px; border-spacing: 0px; border-width: 0px;" cellpadding="0" cellspacing="0">
<TR align="center">
 <TD colspan="3">
     <table  style="padding: 0px; border-spacing: 0px; border-width: 0px;" width="100%" cellpadding="0" cellspacing="0">
       <tr valign="middle">
         <td align="left" ><span class="scFormHeaderFont"> <?php if ($this->nmgp_opcao == "novo") { echo "FACTURA DE COMPRA"; } else { echo "FACTURA DE COMPRA"; } ?> </span></td>
         <td style="font-size: 5px">&nbsp; &nbsp; </td>
         <td align="center" ><span class="scFormHeaderFont">  </span></td>
         <td style="font-size: 5px">&nbsp; &nbsp; </td>
         <td align="right" ><span class="scFormHeaderFont"> <?php echo "" . $_SESSION['encabezado'] . "" ?> &nbsp;&nbsp;</span></td>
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
if (($this->Embutida_form || !$this->Embutida_call || $this->Grid_editavel || $this->Embutida_multi || ($this->Embutida_call && 'on' == $_SESSION['sc_session'][$this->Ini->sc_page]['causacion_sin_oc_mob']['embutida_liga_form_btn_nav'])) && $_SESSION['sc_session'][$this->Ini->sc_page]['causacion_sin_oc_mob']['run_iframe'] != "F" && $_SESSION['sc_session'][$this->Ini->sc_page]['causacion_sin_oc_mob']['run_iframe'] != "R")
{
?>
    <table style="border-collapse: collapse; border-width: 0px; width: 100%"><tr><td class="scFormToolbar" style="padding: 0px; spacing: 0px">
    <table style="border-collapse: collapse; border-width: 0px; width: 100%">
    <tr> 
     <td nowrap align="left" valign="middle" width="33%" class="scFormToolbarPadding"> 
<?php
}
if (($this->Embutida_form || !$this->Embutida_call || $this->Grid_editavel || $this->Embutida_multi || ($this->Embutida_call && 'on' == $_SESSION['sc_session'][$this->Ini->sc_page]['causacion_sin_oc_mob']['embutida_liga_form_btn_nav'])) && $_SESSION['sc_session'][$this->Ini->sc_page]['causacion_sin_oc_mob']['run_iframe'] != "F" && $_SESSION['sc_session'][$this->Ini->sc_page]['causacion_sin_oc_mob']['run_iframe'] != "R")
{
    $NM_btn = false;
    if ($opcao_botoes != "novo") {
        $sCondStyle = ($this->nmgp_botoes['delete'] == "on") ? '' : 'display: none;';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "bexcluir", "scBtnFn_sys_format_exc()", "scBtnFn_sys_format_exc()", "sc_b_del_t", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "__NM_HINT__ (Ctrl + Delete)", "sc-unique-btn-8", "", "");?>
 
<?php
        $NM_btn = true;
    }
?> 
     </td> 
     <td nowrap align="center" valign="middle" width="33%" class="scFormToolbarPadding"> 
<?php 
    if ($opcao_botoes != "novo") {
        $sCondStyle = ($this->nmgp_botoes['imprimir'] == "on") ? '' : 'display: none;';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "imprimir", "scBtnFn_imprimir()", "scBtnFn_imprimir()", "sc_imprimir_top", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "", "", "", "");?>
 
<?php
        $NM_btn = true;
    }
    if (false) {
        $sCondStyle = ($this->nmgp_botoes['boton_prod'] == "on") ? '' : 'display: none;';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "boton_prod", "scBtnFn_boton_prod()", "scBtnFn_boton_prod()", "sc_boton_prod_top", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "", "", "", "");?>
 
<?php
        $NM_btn = true;
    }
?> 
     </td> 
     <td nowrap align="right" valign="middle" width="33%" class="scFormToolbarPadding"> 
<?php 
    if ($opcao_botoes != "novo") {
        $sCondStyle = ($this->nmgp_botoes['new'] == "on") ? '' : 'display: none;';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "bnovo", "scBtnFn_sys_format_inc()", "scBtnFn_sys_format_inc()", "sc_b_new_t", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "__NM_HINT__ (Ctrl + Enter)", "sc-unique-btn-9", "", "");?>
 
<?php
        $NM_btn = true;
    }
    if (($opcao_botoes == "novo") && (!$this->Embutida_call || $this->sc_evento == "novo" || $this->sc_evento == "insert" || $this->sc_evento == "incluir")) {
        $sCondStyle = ($this->nmgp_botoes['insert'] == "on") ? '' : 'display: none;';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "bincluir", "scBtnFn_sys_format_inc()", "scBtnFn_sys_format_inc()", "sc_b_ins_t", "", "Guardar y Continuar", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "__NM_HINT__ (Ctrl + Enter)", "sc-unique-btn-10", "", "");?>
 
<?php
        $NM_btn = true;
    }
    if ($opcao_botoes != "novo") {
        $sCondStyle = ($this->nmgp_botoes['update'] == "on") ? '' : 'display: none;';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "balterar", "scBtnFn_sys_format_alt()", "scBtnFn_sys_format_alt()", "sc_b_upd_t", "", "Actualizar", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "__NM_HINT__ (Ctrl + S)", "sc-unique-btn-11", "", "");?>
 
<?php
        $NM_btn = true;
    }
    if ($opcao_botoes != "novo") {
        $sCondStyle = ($this->nmgp_botoes['copy'] == "on") ? '' : 'display: none;';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "bcopy", "scBtnFn_sys_format_copy()", "scBtnFn_sys_format_copy()", "sc_b_clone_t", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "__NM_HINT__ (Ctrl + Shift + C)", "sc-unique-btn-12", "", "");?>
 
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
    if ($opcao_botoes != "novo") {
        $sCondStyle = ($this->nmgp_botoes['Finalizar'] == "on") ? '' : 'display: none;';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "finalizar", "scBtnFn_Finalizar()", "scBtnFn_Finalizar()", "sc_Finalizar_top", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "", "", "", "");?>
 
<?php
        $NM_btn = true;
    }
        $sCondStyle = ($this->nmgp_botoes['salir'] == "on") ? '' : 'display: none;';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "salir", "scBtnFn_salir()", "scBtnFn_salir()", "sc_salir_top", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "", "", "", "");?>
 
<?php
        $NM_btn = true;
    if (isset($this->NMSC_modal) && $this->NMSC_modal == "ok") {
        $sCondStyle = '';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "bsair", "scBtnFn_sys_format_sai_modal()", "scBtnFn_sys_format_sai_modal()", "sc_b_sai_t", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "__NM_HINT__ (Alt + Q)", "sc-unique-btn-14", "", "");?>
 
<?php
        $NM_btn = true;
    }
}
if (($this->Embutida_form || !$this->Embutida_call || $this->Grid_editavel || $this->Embutida_multi || ($this->Embutida_call && 'on' == $_SESSION['sc_session'][$this->Ini->sc_page]['causacion_sin_oc_mob']['embutida_liga_form_btn_nav'])) && $_SESSION['sc_session'][$this->Ini->sc_page]['causacion_sin_oc_mob']['run_iframe'] != "F" && $_SESSION['sc_session'][$this->Ini->sc_page]['causacion_sin_oc_mob']['run_iframe'] != "R")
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
       if (!empty($_SESSION['sc_session'][$this->Ini->sc_page]['causacion_sin_oc_mob']['where_filter']))
       {
           $_SESSION['sc_session'][$this->Ini->sc_page]['causacion_sin_oc_mob']['empty_filter'] = true;
       }
  }
?>
<script type="text/javascript">
var pag_ativa = "causacion_sin_oc_mob_form0";
</script>
<ul class="scTabLine sc-ui-page-tab-line">
<?php
    $this->tabCssClass = array(
        'causacion_sin_oc_mob_form0' => array(
            'title' => "FACTURA DE COMPRA",
            'class' => $nmgp_num_form == "causacion_sin_oc_mob_form0" ? "scTabActive" : "scTabInactive",
        ),
        'causacion_sin_oc_mob_form1' => array(
            'title' => "FLETES - SEGUROS - ACARREOS",
            'class' => $nmgp_num_form == "causacion_sin_oc_mob_form1" ? "scTabActive" : "scTabInactive",
        ),
        'causacion_sin_oc_mob_form2' => array(
            'title' => "SELECCIONAR ANTICIPOS PARA CRUZAR",
            'class' => $nmgp_num_form == "causacion_sin_oc_mob_form2" ? "scTabActive" : "scTabInactive",
        ),
        'causacion_sin_oc_mob_form3' => array(
            'title' => "PRORRATEAR",
            'class' => $nmgp_num_form == "causacion_sin_oc_mob_form3" ? "scTabActive" : "scTabInactive",
        ),
        'causacion_sin_oc_mob_form4' => array(
            'title' => "DOCUMENTOS ESCANEADOS",
            'class' => $nmgp_num_form == "causacion_sin_oc_mob_form4" ? "scTabActive" : "scTabInactive",
        ),
        'causacion_sin_oc_mob_form5' => array(
            'title' => "ACTIVOS FIJOS",
            'class' => $nmgp_num_form == "causacion_sin_oc_mob_form5" ? "scTabActive" : "scTabInactive",
        ),
        'causacion_sin_oc_mob_form6' => array(
            'title' => "ASIENTOS MANUALES",
            'class' => $nmgp_num_form == "causacion_sin_oc_mob_form6" ? "scTabActive" : "scTabInactive",
        ),
    );
        if (!empty($this->Ini->nm_hidden_pages)) {
                foreach ($this->Ini->nm_hidden_pages as $pageName => $pageStatus) {
                        if ('FACTURA DE COMPRA' == $pageName && 'off' == $pageStatus) {
                                $this->tabCssClass['causacion_sin_oc_mob_form0']['class'] = 'scTabInactive';
                        }
                        if ('FLETES - SEGUROS - ACARREOS' == $pageName && 'off' == $pageStatus) {
                                $this->tabCssClass['causacion_sin_oc_mob_form1']['class'] = 'scTabInactive';
                        }
                        if ('SELECCIONAR ANTICIPOS PARA CRUZAR' == $pageName && 'off' == $pageStatus) {
                                $this->tabCssClass['causacion_sin_oc_mob_form2']['class'] = 'scTabInactive';
                        }
                        if ('PRORRATEAR' == $pageName && 'off' == $pageStatus) {
                                $this->tabCssClass['causacion_sin_oc_mob_form3']['class'] = 'scTabInactive';
                        }
                        if ('DOCUMENTOS ESCANEADOS' == $pageName && 'off' == $pageStatus) {
                                $this->tabCssClass['causacion_sin_oc_mob_form4']['class'] = 'scTabInactive';
                        }
                        if ('ACTIVOS FIJOS' == $pageName && 'off' == $pageStatus) {
                                $this->tabCssClass['causacion_sin_oc_mob_form5']['class'] = 'scTabInactive';
                        }
                        if ('ASIENTOS MANUALES' == $pageName && 'off' == $pageStatus) {
                                $this->tabCssClass['causacion_sin_oc_mob_form6']['class'] = 'scTabInactive';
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
    $css_celula = $this->tabCssClass["causacion_sin_oc_mob_form0"]['class'];
?>
   <li id="id_causacion_sin_oc_mob_form0" class="<?php echo $css_celula; ?> sc-form-page">
    <a href="javascript: sc_exib_ocult_pag ('causacion_sin_oc_mob_form0')">
     FACTURA DE COMPRA
    </a>
   </li>
<?php
    $css_celula = $this->tabCssClass["causacion_sin_oc_mob_form1"]['class'];
?>
   <li id="id_causacion_sin_oc_mob_form1" class="<?php echo $css_celula; ?> sc-form-page">
    <a href="javascript: sc_exib_ocult_pag ('causacion_sin_oc_mob_form1')">
     FLETES - SEGUROS - ACARREOS
    </a>
   </li>
<?php
    $css_celula = $this->tabCssClass["causacion_sin_oc_mob_form2"]['class'];
?>
   <li id="id_causacion_sin_oc_mob_form2" class="<?php echo $css_celula; ?> sc-form-page">
    <a href="javascript: sc_exib_ocult_pag ('causacion_sin_oc_mob_form2')">
     SELECCIONAR ANTICIPOS PARA CRUZAR
    </a>
   </li>
<?php
    $css_celula = $this->tabCssClass["causacion_sin_oc_mob_form3"]['class'];
?>
   <li id="id_causacion_sin_oc_mob_form3" class="<?php echo $css_celula; ?> sc-form-page">
    <a href="javascript: sc_exib_ocult_pag ('causacion_sin_oc_mob_form3')">
     PRORRATEAR
    </a>
   </li>
<?php
    $css_celula = $this->tabCssClass["causacion_sin_oc_mob_form4"]['class'];
?>
   <li id="id_causacion_sin_oc_mob_form4" class="<?php echo $css_celula; ?> sc-form-page">
    <a href="javascript: sc_exib_ocult_pag ('causacion_sin_oc_mob_form4')">
     DOCUMENTOS ESCANEADOS
    </a>
   </li>
<?php
    $css_celula = $this->tabCssClass["causacion_sin_oc_mob_form5"]['class'];
?>
   <li id="id_causacion_sin_oc_mob_form5" class="<?php echo $css_celula; ?> sc-form-page">
    <a href="javascript: sc_exib_ocult_pag ('causacion_sin_oc_mob_form5')">
     ACTIVOS FIJOS
    </a>
   </li>
<?php
    $css_celula = $this->tabCssClass["causacion_sin_oc_mob_form6"]['class'];
?>
   <li id="id_causacion_sin_oc_mob_form6" class="<?php echo $css_celula; ?> sc-form-page">
    <a href="javascript: sc_exib_ocult_pag ('causacion_sin_oc_mob_form6')">
     ASIENTOS MANUALES
    </a>
   </li>
</ul>
<div style='clear:both'></div>
</td></tr> 
<tr><td style="padding: 0px">
<div id="causacion_sin_oc_mob_form0" style='display: none; width: 1px; height: 0px; overflow: scroll'>
<?php $sc_hidden_no = 1; $sc_hidden_yes = 0; ?>
   <a name="bloco_0"></a>
   <table width="100%" height="100%" cellpadding="0" cellspacing=0><tr valign="top"><td width="100%" height="">
<div id="div_hidden_bloco_0"><!-- bloco_c -->
<?php
   if (!isset($this->nmgp_cmp_hidden['id']))
   {
       $this->nmgp_cmp_hidden['id'] = 'off';
   }
   if (!isset($this->nmgp_cmp_hidden['ccostos']))
   {
       $this->nmgp_cmp_hidden['ccostos'] = 'off';
   }
   if (!isset($this->nmgp_cmp_hidden['pedido']))
   {
       $this->nmgp_cmp_hidden['pedido'] = 'off';
   }
   if (!isset($this->nmgp_cmp_hidden['usuario']))
   {
       $this->nmgp_cmp_hidden['usuario'] = 'off';
   }
   if (!isset($this->nmgp_cmp_hidden['estado']))
   {
       $this->nmgp_cmp_hidden['estado'] = 'off';
   }
   if (!isset($this->nmgp_cmp_hidden['identificaoc']))
   {
       $this->nmgp_cmp_hidden['identificaoc'] = 'off';
   }
   if (!isset($this->nmgp_cmp_hidden['usuariocausacion']))
   {
       $this->nmgp_cmp_hidden['usuariocausacion'] = 'off';
   }
   if (!isset($this->nmgp_cmp_hidden['ofsolicita']))
   {
       $this->nmgp_cmp_hidden['ofsolicita'] = 'off';
   }
   if (!isset($this->nmgp_cmp_hidden['state']))
   {
       $this->nmgp_cmp_hidden['state'] = 'off';
   }
   if (!isset($this->nmgp_cmp_hidden['dpp']))
   {
       $this->nmgp_cmp_hidden['dpp'] = 'off';
   }
   if (!isset($this->nmgp_cmp_hidden['saldo_credito']))
   {
       $this->nmgp_cmp_hidden['saldo_credito'] = 'off';
   }
   if (!isset($this->nmgp_cmp_hidden['prefijo']))
   {
       $this->nmgp_cmp_hidden['prefijo'] = 'off';
   }
   if (!isset($this->nmgp_cmp_hidden['virtual_color']))
   {
       $this->nmgp_cmp_hidden['virtual_color'] = 'off';
   }
?>
<TABLE align="center" id="hidden_bloco_0" class="scFormTable<?php echo $this->classes_100perc_fields['table'] ?>" width="100%" style="height: 100%; border-style: none; border-collapse: inherit;"><?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['serial']))
    {
        $this->nm_new_label['serial'] = "Documento N°";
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
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=50"; } ?> maxlength=255 alt="{datatype: 'text', maxLength: 255, allowedChars: '<?php echo $this->allowedCharsCharset("") ?>', lettersCase: '', enterTab: true, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_serial_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_serial_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['doc_equivalente']))
    {
        $this->nm_new_label['doc_equivalente'] = "Doc. Soporte";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $doc_equivalente = $this->doc_equivalente;
   $sStyleHidden_doc_equivalente = '';
   if (isset($this->nmgp_cmp_hidden['doc_equivalente']) && $this->nmgp_cmp_hidden['doc_equivalente'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['doc_equivalente']);
       $sStyleHidden_doc_equivalente = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_doc_equivalente = 'display: none;';
   $sStyleReadInp_doc_equivalente = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['doc_equivalente']) && $this->nmgp_cmp_readonly['doc_equivalente'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['doc_equivalente']);
       $sStyleReadLab_doc_equivalente = '';
       $sStyleReadInp_doc_equivalente = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['doc_equivalente']) && $this->nmgp_cmp_hidden['doc_equivalente'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="doc_equivalente" value="<?php echo $this->form_encode_input($doc_equivalente) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_doc_equivalente_line" id="hidden_field_data_doc_equivalente" style="<?php echo $sStyleHidden_doc_equivalente; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_doc_equivalente_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_doc_equivalente_label" style=""><span id="id_label_doc_equivalente"><?php echo $this->nm_new_label['doc_equivalente']; ?></span><?php if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['causacion_sin_oc_mob']['php_cmp_required']['doc_equivalente']) || $_SESSION['sc_session'][$this->Ini->sc_page]['causacion_sin_oc_mob']['php_cmp_required']['doc_equivalente'] == "on") { ?> <span class="scFormRequiredOdd">*</span> <?php }?></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["doc_equivalente"]) &&  $this->nmgp_cmp_readonly["doc_equivalente"] == "on") { 

 if ("1" == $this->doc_equivalente) { $doc_equivalente_look = "SI";} 
 if ("2" == $this->doc_equivalente) { $doc_equivalente_look = "NO";} 
?>
<input type="hidden" name="doc_equivalente" value="<?php echo $this->form_encode_input($doc_equivalente) . "\">" . $doc_equivalente_look . ""; ?>
<?php } else { ?>

<?php

 if ("1" == $this->doc_equivalente) { $doc_equivalente_look = "SI";} 
 if ("2" == $this->doc_equivalente) { $doc_equivalente_look = "NO";} 
?>
<span id="id_read_on_doc_equivalente"  class="css_doc_equivalente_line" style="<?php echo $sStyleReadLab_doc_equivalente; ?>"><?php echo $this->form_format_readonly("doc_equivalente", $this->form_encode_input($doc_equivalente_look)); ?></span><span id="id_read_off_doc_equivalente" class="css_read_off_doc_equivalente css_doc_equivalente_line" style="<?php echo $sStyleReadInp_doc_equivalente; ?>"><div id="idAjaxRadio_doc_equivalente" style="display: inline-block"  class="css_doc_equivalente_line">
<TABLE cellspacing=0 cellpadding=0 border=0><TR>
  <TD class="scFormDataFontOdd css_doc_equivalente_line"> <div class="sc radio">
<?php $tempOptionId = "id-opt-doc_equivalente" . $sc_seq_vert . "-1"; ?>
    <input id="<?php echo $tempOptionId ?>"  class="sc-ui-radio-doc_equivalente sc-ui-radio-doc_equivalente sc-js-input" type=radio name="doc_equivalente" value="1"
 alt="{type: 'radio', enterTab: true}"<?php $_SESSION['sc_session'][$this->Ini->sc_page]['causacion_sin_oc_mob']['Lookup_doc_equivalente'][] = '1'; ?>
<?php  if ("1" == $this->doc_equivalente)  { echo " checked" ;} ?>  onClick="" ><span></span>
<label for="<?php echo $tempOptionId ?>">SI</label> </div>
</TD>
</TR>
<TR>
  <TD class="scFormDataFontOdd css_doc_equivalente_line"> <div class="sc radio">
<?php $tempOptionId = "id-opt-doc_equivalente" . $sc_seq_vert . "-2"; ?>
    <input id="<?php echo $tempOptionId ?>"  class="sc-ui-radio-doc_equivalente sc-ui-radio-doc_equivalente sc-js-input" type=radio name="doc_equivalente" value="2"
 alt="{type: 'radio', enterTab: true}"<?php $_SESSION['sc_session'][$this->Ini->sc_page]['causacion_sin_oc_mob']['Lookup_doc_equivalente'][] = '2'; ?>
<?php  if ("2" == $this->doc_equivalente)  { echo " checked" ;} ?><?php  if (empty($this->doc_equivalente)) { echo " checked" ;} ?>  onClick="" ><span></span>
<label for="<?php echo $tempOptionId ?>">NO</label> </div>
</TD>
</TR></TABLE>
</div>
</span><?php  }?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_doc_equivalente_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_doc_equivalente_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['fechacausacion']))
    {
        $this->nm_new_label['fechacausacion'] = "Fecha causación";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $old_dt_fechacausacion = $this->fechacausacion;
   if (strlen($this->fechacausacion_hora) > 8 ) {$this->fechacausacion_hora = substr($this->fechacausacion_hora, 0, 8);}
   $this->fechacausacion .= ' ' . $this->fechacausacion_hora;
   $this->fechacausacion  = trim($this->fechacausacion);
   $fechacausacion = $this->fechacausacion;
   $sStyleHidden_fechacausacion = '';
   if (isset($this->nmgp_cmp_hidden['fechacausacion']) && $this->nmgp_cmp_hidden['fechacausacion'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['fechacausacion']);
       $sStyleHidden_fechacausacion = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_fechacausacion = 'display: none;';
   $sStyleReadInp_fechacausacion = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['fechacausacion']) && $this->nmgp_cmp_readonly['fechacausacion'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['fechacausacion']);
       $sStyleReadLab_fechacausacion = '';
       $sStyleReadInp_fechacausacion = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['fechacausacion']) && $this->nmgp_cmp_hidden['fechacausacion'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="fechacausacion" value="<?php echo $this->form_encode_input($fechacausacion) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_fechacausacion_line" id="hidden_field_data_fechacausacion" style="<?php echo $sStyleHidden_fechacausacion; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_fechacausacion_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_fechacausacion_label" style=""><span id="id_label_fechacausacion"><?php echo $this->nm_new_label['fechacausacion']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["fechacausacion"]) &&  $this->nmgp_cmp_readonly["fechacausacion"] == "on") { 

 ?>
<input type="hidden" name="fechacausacion" value="<?php echo $this->form_encode_input($fechacausacion) . "\">" . $fechacausacion . ""; ?>
<?php } else { ?>
<span id="id_read_on_fechacausacion" class="sc-ui-readonly-fechacausacion css_fechacausacion_line" style="<?php echo $sStyleReadLab_fechacausacion; ?>"><?php echo $this->form_format_readonly("fechacausacion", $this->form_encode_input($fechacausacion)); ?></span><span id="id_read_off_fechacausacion" class="css_read_off_fechacausacion<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_fechacausacion; ?>"><?php
$tmp_form_data = $this->field_config['fechacausacion']['date_format'];
$tmp_form_data = str_replace('aaaa', 'yyyy', $tmp_form_data);
$tmp_form_data = str_replace('dd'  , $this->Ini->Nm_lang['lang_othr_date_days'], $tmp_form_data);
$tmp_form_data = str_replace('mm'  , $this->Ini->Nm_lang['lang_othr_date_mnth'], $tmp_form_data);
$tmp_form_data = str_replace('yyyy', $this->Ini->Nm_lang['lang_othr_date_year'], $tmp_form_data);
$tmp_form_data = str_replace('hh'  , $this->Ini->Nm_lang['lang_othr_date_hour'], $tmp_form_data);
$tmp_form_data = str_replace('ii'  , $this->Ini->Nm_lang['lang_othr_date_mint'], $tmp_form_data);
$tmp_form_data = str_replace('ss'  , $this->Ini->Nm_lang['lang_othr_date_scnd'], $tmp_form_data);
$tmp_form_data = str_replace(';'   , ' '                                       , $tmp_form_data);
?>

 <input class="sc-js-input scFormObjectOdd css_fechacausacion_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_fechacausacion" type=text name="fechacausacion" value="<?php echo $this->form_encode_input($fechacausacion) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=18"; } ?> alt="{datatype: 'datetime', dateSep: '<?php echo $this->field_config['fechacausacion']['date_sep']; ?>', dateFormat: '<?php echo $this->field_config['fechacausacion']['date_format']; ?>', timeSep: '<?php echo $this->field_config['fechacausacion']['time_sep']; ?>', enterTab: true, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_fechacausacion_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_fechacausacion_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>
<?php
   $this->fechacausacion = $old_dt_fechacausacion;
?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['fecha_limite']))
    {
        $this->nm_new_label['fecha_limite'] = "Fecha vencimiento";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $fecha_limite = $this->fecha_limite;
   $sStyleHidden_fecha_limite = '';
   if (isset($this->nmgp_cmp_hidden['fecha_limite']) && $this->nmgp_cmp_hidden['fecha_limite'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['fecha_limite']);
       $sStyleHidden_fecha_limite = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_fecha_limite = 'display: none;';
   $sStyleReadInp_fecha_limite = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['fecha_limite']) && $this->nmgp_cmp_readonly['fecha_limite'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['fecha_limite']);
       $sStyleReadLab_fecha_limite = '';
       $sStyleReadInp_fecha_limite = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['fecha_limite']) && $this->nmgp_cmp_hidden['fecha_limite'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="fecha_limite" value="<?php echo $this->form_encode_input($fecha_limite) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_fecha_limite_line" id="hidden_field_data_fecha_limite" style="<?php echo $sStyleHidden_fecha_limite; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_fecha_limite_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_fecha_limite_label" style=""><span id="id_label_fecha_limite"><?php echo $this->nm_new_label['fecha_limite']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["fecha_limite"]) &&  $this->nmgp_cmp_readonly["fecha_limite"] == "on") { 

 ?>
<input type="hidden" name="fecha_limite" value="<?php echo $this->form_encode_input($fecha_limite) . "\">" . $fecha_limite . ""; ?>
<?php } else { ?>
<span id="id_read_on_fecha_limite" class="sc-ui-readonly-fecha_limite css_fecha_limite_line" style="<?php echo $sStyleReadLab_fecha_limite; ?>"><?php echo $this->form_format_readonly("fecha_limite", $this->form_encode_input($fecha_limite)); ?></span><span id="id_read_off_fecha_limite" class="css_read_off_fecha_limite<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_fecha_limite; ?>"><?php
$tmp_form_data = $this->field_config['fecha_limite']['date_format'];
$tmp_form_data = str_replace('aaaa', 'yyyy', $tmp_form_data);
$tmp_form_data = str_replace('dd'  , $this->Ini->Nm_lang['lang_othr_date_days'], $tmp_form_data);
$tmp_form_data = str_replace('mm'  , $this->Ini->Nm_lang['lang_othr_date_mnth'], $tmp_form_data);
$tmp_form_data = str_replace('yyyy', $this->Ini->Nm_lang['lang_othr_date_year'], $tmp_form_data);
$tmp_form_data = str_replace('hh'  , $this->Ini->Nm_lang['lang_othr_date_hour'], $tmp_form_data);
$tmp_form_data = str_replace('ii'  , $this->Ini->Nm_lang['lang_othr_date_mint'], $tmp_form_data);
$tmp_form_data = str_replace('ss'  , $this->Ini->Nm_lang['lang_othr_date_scnd'], $tmp_form_data);
$tmp_form_data = str_replace(';'   , ' '                                       , $tmp_form_data);
?>

 <input class="sc-js-input scFormObjectOdd css_fecha_limite_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_fecha_limite" type=text name="fecha_limite" value="<?php echo $this->form_encode_input($fecha_limite) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=10"; } ?> alt="{datatype: 'date', dateSep: '<?php echo $this->field_config['fecha_limite']['date_sep']; ?>', dateFormat: '<?php echo $this->field_config['fecha_limite']['date_format']; ?>', enterTab: true, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_fecha_limite_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_fecha_limite_text"></span></td></tr></table></td></tr></table> </TD>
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

    <TD class="scFormDataOdd css_subcentro_line" id="hidden_field_data_subcentro" style="<?php echo $sStyleHidden_subcentro; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_subcentro_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_subcentro_label" style=""><span id="id_label_subcentro"><?php echo $this->nm_new_label['subcentro']; ?></span><?php if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['causacion_sin_oc_mob']['php_cmp_required']['subcentro']) || $_SESSION['sc_session'][$this->Ini->sc_page]['causacion_sin_oc_mob']['php_cmp_required']['subcentro'] == "on") { ?> <span class="scFormRequiredOdd">*</span> <?php }?></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["subcentro"]) &&  $this->nmgp_cmp_readonly["subcentro"] == "on") { 
 
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['causacion_sin_oc_mob']['Lookup_subcentro']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['causacion_sin_oc_mob']['Lookup_subcentro'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['causacion_sin_oc_mob']['Lookup_subcentro']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['causacion_sin_oc_mob']['Lookup_subcentro'] = array(); 
}
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['causacion_sin_oc_mob']['Lookup_subcentro']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['causacion_sin_oc_mob']['Lookup_subcentro'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['causacion_sin_oc_mob']['Lookup_subcentro']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['causacion_sin_oc_mob']['Lookup_subcentro'] = array(); 
    }

   $old_value_fechacausacion = $this->fechacausacion;
   $old_value_fechacausacion_hora = $this->fechacausacion_hora;
   $old_value_fecha_limite = $this->fecha_limite;
   $old_value_proveedorid = $this->proveedorid;
   $old_value_fecha_facturap = $this->fecha_facturap;
   $old_value_cond_pago = $this->cond_pago;
   $old_value_dpp_porcentaje = $this->dpp_porcentaje;
   $old_value_por_dsctogeneral = $this->por_dsctogeneral;
   $old_value_prov_mandante = $this->prov_mandante;
   $old_value_anticipos_pendientes = $this->anticipos_pendientes;
   $old_value_anticipo = $this->anticipo;
   $old_value_rete_laboral = $this->rete_laboral;
   $old_value_cant_items = $this->cant_items;
   $old_value_retefuente = $this->retefuente;
   $old_value_reteiva = $this->reteiva;
   $old_value_reteica = $this->reteica;
   $old_value_valorbruto = $this->valorbruto;
   $old_value_descuento = $this->descuento;
   $old_value_base_calculo = $this->base_calculo;
   $old_value_iva = $this->iva;
   $old_value_imp_consumo = $this->imp_consumo;
   $old_value_sobretasa = $this->sobretasa;
   $old_value_dscto_condicionado = $this->dscto_condicionado;
   $old_value_total = $this->total;
   $old_value_total_debito = $this->total_debito;
   $old_value_total_credito = $this->total_credito;
   $old_value_ajuste_pos = $this->ajuste_pos;
   $old_value_ajuste_neg = $this->ajuste_neg;
   $old_value_virtual_art = $this->virtual_art;
   $old_value_exs = $this->exs;
   $old_value_virtual_valor = $this->virtual_valor;
   $old_value_virtual_dscto = $this->virtual_dscto;
   $old_value_virtual_fechav = $this->virtual_fechav;
   $old_value_flete = $this->flete;
   $old_value_flete_contra = $this->flete_contra;
   $old_value_identificaoc = $this->identificaoc;
   $old_value_seguro = $this->seguro;
   $old_value_dpp = $this->dpp;
   $old_value_state = $this->state;
   $old_value_acarreos = $this->acarreos;
   $old_value_id = $this->id;
   $old_value_estado = $this->estado;
   $old_value_saldo_credito = $this->saldo_credito;
   $old_value_ccostos = $this->ccostos;
   $old_value_pedido = $this->pedido;
   $this->nm_tira_formatacao();
   $this->nm_converte_datas(false);


   $unformatted_value_fechacausacion = $this->fechacausacion;
   $unformatted_value_fechacausacion_hora = $this->fechacausacion_hora;
   $unformatted_value_fecha_limite = $this->fecha_limite;
   $unformatted_value_proveedorid = $this->proveedorid;
   $unformatted_value_fecha_facturap = $this->fecha_facturap;
   $unformatted_value_cond_pago = $this->cond_pago;
   $unformatted_value_dpp_porcentaje = $this->dpp_porcentaje;
   $unformatted_value_por_dsctogeneral = $this->por_dsctogeneral;
   $unformatted_value_prov_mandante = $this->prov_mandante;
   $unformatted_value_anticipos_pendientes = $this->anticipos_pendientes;
   $unformatted_value_anticipo = $this->anticipo;
   $unformatted_value_rete_laboral = $this->rete_laboral;
   $unformatted_value_cant_items = $this->cant_items;
   $unformatted_value_retefuente = $this->retefuente;
   $unformatted_value_reteiva = $this->reteiva;
   $unformatted_value_reteica = $this->reteica;
   $unformatted_value_valorbruto = $this->valorbruto;
   $unformatted_value_descuento = $this->descuento;
   $unformatted_value_base_calculo = $this->base_calculo;
   $unformatted_value_iva = $this->iva;
   $unformatted_value_imp_consumo = $this->imp_consumo;
   $unformatted_value_sobretasa = $this->sobretasa;
   $unformatted_value_dscto_condicionado = $this->dscto_condicionado;
   $unformatted_value_total = $this->total;
   $unformatted_value_total_debito = $this->total_debito;
   $unformatted_value_total_credito = $this->total_credito;
   $unformatted_value_ajuste_pos = $this->ajuste_pos;
   $unformatted_value_ajuste_neg = $this->ajuste_neg;
   $unformatted_value_virtual_art = $this->virtual_art;
   $unformatted_value_exs = $this->exs;
   $unformatted_value_virtual_valor = $this->virtual_valor;
   $unformatted_value_virtual_dscto = $this->virtual_dscto;
   $unformatted_value_virtual_fechav = $this->virtual_fechav;
   $unformatted_value_flete = $this->flete;
   $unformatted_value_flete_contra = $this->flete_contra;
   $unformatted_value_identificaoc = $this->identificaoc;
   $unformatted_value_seguro = $this->seguro;
   $unformatted_value_dpp = $this->dpp;
   $unformatted_value_state = $this->state;
   $unformatted_value_acarreos = $this->acarreos;
   $unformatted_value_id = $this->id;
   $unformatted_value_estado = $this->estado;
   $unformatted_value_saldo_credito = $this->saldo_credito;
   $unformatted_value_ccostos = $this->ccostos;
   $unformatted_value_pedido = $this->pedido;

   $nm_comando = "SELECT      SCC.id, concat(SCC.codigo, '  ',SCC.nombre)  FROM      empresa_subcentrocosto as SCC where estado=0 ORDER BY SCC.nombre";

   $this->fechacausacion = $old_value_fechacausacion;
   $this->fechacausacion_hora = $old_value_fechacausacion_hora;
   $this->fecha_limite = $old_value_fecha_limite;
   $this->proveedorid = $old_value_proveedorid;
   $this->fecha_facturap = $old_value_fecha_facturap;
   $this->cond_pago = $old_value_cond_pago;
   $this->dpp_porcentaje = $old_value_dpp_porcentaje;
   $this->por_dsctogeneral = $old_value_por_dsctogeneral;
   $this->prov_mandante = $old_value_prov_mandante;
   $this->anticipos_pendientes = $old_value_anticipos_pendientes;
   $this->anticipo = $old_value_anticipo;
   $this->rete_laboral = $old_value_rete_laboral;
   $this->cant_items = $old_value_cant_items;
   $this->retefuente = $old_value_retefuente;
   $this->reteiva = $old_value_reteiva;
   $this->reteica = $old_value_reteica;
   $this->valorbruto = $old_value_valorbruto;
   $this->descuento = $old_value_descuento;
   $this->base_calculo = $old_value_base_calculo;
   $this->iva = $old_value_iva;
   $this->imp_consumo = $old_value_imp_consumo;
   $this->sobretasa = $old_value_sobretasa;
   $this->dscto_condicionado = $old_value_dscto_condicionado;
   $this->total = $old_value_total;
   $this->total_debito = $old_value_total_debito;
   $this->total_credito = $old_value_total_credito;
   $this->ajuste_pos = $old_value_ajuste_pos;
   $this->ajuste_neg = $old_value_ajuste_neg;
   $this->virtual_art = $old_value_virtual_art;
   $this->exs = $old_value_exs;
   $this->virtual_valor = $old_value_virtual_valor;
   $this->virtual_dscto = $old_value_virtual_dscto;
   $this->virtual_fechav = $old_value_virtual_fechav;
   $this->flete = $old_value_flete;
   $this->flete_contra = $old_value_flete_contra;
   $this->identificaoc = $old_value_identificaoc;
   $this->seguro = $old_value_seguro;
   $this->dpp = $old_value_dpp;
   $this->state = $old_value_state;
   $this->acarreos = $old_value_acarreos;
   $this->id = $old_value_id;
   $this->estado = $old_value_estado;
   $this->saldo_credito = $old_value_saldo_credito;
   $this->ccostos = $old_value_ccostos;
   $this->pedido = $old_value_pedido;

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
              $_SESSION['sc_session'][$this->Ini->sc_page]['causacion_sin_oc_mob']['Lookup_subcentro'][] = $rs->fields[0];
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
   $_SESSION['sc_session'][$this->Ini->sc_page]['causacion_sin_oc_mob']['Lookup_subcentro'][] = ''; 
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

    <TD class="scFormDataOdd css_mov_dinamico_line" id="hidden_field_data_mov_dinamico" style="<?php echo $sStyleHidden_mov_dinamico; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_mov_dinamico_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_mov_dinamico_label" style=""><span id="id_label_mov_dinamico"><?php echo $this->nm_new_label['mov_dinamico']; ?></span><?php if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['causacion_sin_oc_mob']['php_cmp_required']['mov_dinamico']) || $_SESSION['sc_session'][$this->Ini->sc_page]['causacion_sin_oc_mob']['php_cmp_required']['mov_dinamico'] == "on") { ?> <span class="scFormRequiredOdd">*</span> <?php }?></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["mov_dinamico"]) &&  $this->nmgp_cmp_readonly["mov_dinamico"] == "on") { 
 
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['causacion_sin_oc_mob']['Lookup_mov_dinamico']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['causacion_sin_oc_mob']['Lookup_mov_dinamico'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['causacion_sin_oc_mob']['Lookup_mov_dinamico']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['causacion_sin_oc_mob']['Lookup_mov_dinamico'] = array(); 
}
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['causacion_sin_oc_mob']['Lookup_mov_dinamico']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['causacion_sin_oc_mob']['Lookup_mov_dinamico'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['causacion_sin_oc_mob']['Lookup_mov_dinamico']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['causacion_sin_oc_mob']['Lookup_mov_dinamico'] = array(); 
    }

   $old_value_fechacausacion = $this->fechacausacion;
   $old_value_fechacausacion_hora = $this->fechacausacion_hora;
   $old_value_fecha_limite = $this->fecha_limite;
   $old_value_proveedorid = $this->proveedorid;
   $old_value_fecha_facturap = $this->fecha_facturap;
   $old_value_cond_pago = $this->cond_pago;
   $old_value_dpp_porcentaje = $this->dpp_porcentaje;
   $old_value_por_dsctogeneral = $this->por_dsctogeneral;
   $old_value_prov_mandante = $this->prov_mandante;
   $old_value_anticipos_pendientes = $this->anticipos_pendientes;
   $old_value_anticipo = $this->anticipo;
   $old_value_rete_laboral = $this->rete_laboral;
   $old_value_cant_items = $this->cant_items;
   $old_value_retefuente = $this->retefuente;
   $old_value_reteiva = $this->reteiva;
   $old_value_reteica = $this->reteica;
   $old_value_valorbruto = $this->valorbruto;
   $old_value_descuento = $this->descuento;
   $old_value_base_calculo = $this->base_calculo;
   $old_value_iva = $this->iva;
   $old_value_imp_consumo = $this->imp_consumo;
   $old_value_sobretasa = $this->sobretasa;
   $old_value_dscto_condicionado = $this->dscto_condicionado;
   $old_value_total = $this->total;
   $old_value_total_debito = $this->total_debito;
   $old_value_total_credito = $this->total_credito;
   $old_value_ajuste_pos = $this->ajuste_pos;
   $old_value_ajuste_neg = $this->ajuste_neg;
   $old_value_virtual_art = $this->virtual_art;
   $old_value_exs = $this->exs;
   $old_value_virtual_valor = $this->virtual_valor;
   $old_value_virtual_dscto = $this->virtual_dscto;
   $old_value_virtual_fechav = $this->virtual_fechav;
   $old_value_flete = $this->flete;
   $old_value_flete_contra = $this->flete_contra;
   $old_value_identificaoc = $this->identificaoc;
   $old_value_seguro = $this->seguro;
   $old_value_dpp = $this->dpp;
   $old_value_state = $this->state;
   $old_value_acarreos = $this->acarreos;
   $old_value_id = $this->id;
   $old_value_estado = $this->estado;
   $old_value_saldo_credito = $this->saldo_credito;
   $old_value_ccostos = $this->ccostos;
   $old_value_pedido = $this->pedido;
   $this->nm_tira_formatacao();
   $this->nm_converte_datas(false);


   $unformatted_value_fechacausacion = $this->fechacausacion;
   $unformatted_value_fechacausacion_hora = $this->fechacausacion_hora;
   $unformatted_value_fecha_limite = $this->fecha_limite;
   $unformatted_value_proveedorid = $this->proveedorid;
   $unformatted_value_fecha_facturap = $this->fecha_facturap;
   $unformatted_value_cond_pago = $this->cond_pago;
   $unformatted_value_dpp_porcentaje = $this->dpp_porcentaje;
   $unformatted_value_por_dsctogeneral = $this->por_dsctogeneral;
   $unformatted_value_prov_mandante = $this->prov_mandante;
   $unformatted_value_anticipos_pendientes = $this->anticipos_pendientes;
   $unformatted_value_anticipo = $this->anticipo;
   $unformatted_value_rete_laboral = $this->rete_laboral;
   $unformatted_value_cant_items = $this->cant_items;
   $unformatted_value_retefuente = $this->retefuente;
   $unformatted_value_reteiva = $this->reteiva;
   $unformatted_value_reteica = $this->reteica;
   $unformatted_value_valorbruto = $this->valorbruto;
   $unformatted_value_descuento = $this->descuento;
   $unformatted_value_base_calculo = $this->base_calculo;
   $unformatted_value_iva = $this->iva;
   $unformatted_value_imp_consumo = $this->imp_consumo;
   $unformatted_value_sobretasa = $this->sobretasa;
   $unformatted_value_dscto_condicionado = $this->dscto_condicionado;
   $unformatted_value_total = $this->total;
   $unformatted_value_total_debito = $this->total_debito;
   $unformatted_value_total_credito = $this->total_credito;
   $unformatted_value_ajuste_pos = $this->ajuste_pos;
   $unformatted_value_ajuste_neg = $this->ajuste_neg;
   $unformatted_value_virtual_art = $this->virtual_art;
   $unformatted_value_exs = $this->exs;
   $unformatted_value_virtual_valor = $this->virtual_valor;
   $unformatted_value_virtual_dscto = $this->virtual_dscto;
   $unformatted_value_virtual_fechav = $this->virtual_fechav;
   $unformatted_value_flete = $this->flete;
   $unformatted_value_flete_contra = $this->flete_contra;
   $unformatted_value_identificaoc = $this->identificaoc;
   $unformatted_value_seguro = $this->seguro;
   $unformatted_value_dpp = $this->dpp;
   $unformatted_value_state = $this->state;
   $unformatted_value_acarreos = $this->acarreos;
   $unformatted_value_id = $this->id;
   $unformatted_value_estado = $this->estado;
   $unformatted_value_saldo_credito = $this->saldo_credito;
   $unformatted_value_ccostos = $this->ccostos;
   $unformatted_value_pedido = $this->pedido;

   $nm_comando = "SELECT id, CONCAT(IF(pref <> '',CONCAT(pref,' - '),''),'',descripcion)  FROM movimientos_form where formulario=1 ORDER BY descripcion";

   $this->fechacausacion = $old_value_fechacausacion;
   $this->fechacausacion_hora = $old_value_fechacausacion_hora;
   $this->fecha_limite = $old_value_fecha_limite;
   $this->proveedorid = $old_value_proveedorid;
   $this->fecha_facturap = $old_value_fecha_facturap;
   $this->cond_pago = $old_value_cond_pago;
   $this->dpp_porcentaje = $old_value_dpp_porcentaje;
   $this->por_dsctogeneral = $old_value_por_dsctogeneral;
   $this->prov_mandante = $old_value_prov_mandante;
   $this->anticipos_pendientes = $old_value_anticipos_pendientes;
   $this->anticipo = $old_value_anticipo;
   $this->rete_laboral = $old_value_rete_laboral;
   $this->cant_items = $old_value_cant_items;
   $this->retefuente = $old_value_retefuente;
   $this->reteiva = $old_value_reteiva;
   $this->reteica = $old_value_reteica;
   $this->valorbruto = $old_value_valorbruto;
   $this->descuento = $old_value_descuento;
   $this->base_calculo = $old_value_base_calculo;
   $this->iva = $old_value_iva;
   $this->imp_consumo = $old_value_imp_consumo;
   $this->sobretasa = $old_value_sobretasa;
   $this->dscto_condicionado = $old_value_dscto_condicionado;
   $this->total = $old_value_total;
   $this->total_debito = $old_value_total_debito;
   $this->total_credito = $old_value_total_credito;
   $this->ajuste_pos = $old_value_ajuste_pos;
   $this->ajuste_neg = $old_value_ajuste_neg;
   $this->virtual_art = $old_value_virtual_art;
   $this->exs = $old_value_exs;
   $this->virtual_valor = $old_value_virtual_valor;
   $this->virtual_dscto = $old_value_virtual_dscto;
   $this->virtual_fechav = $old_value_virtual_fechav;
   $this->flete = $old_value_flete;
   $this->flete_contra = $old_value_flete_contra;
   $this->identificaoc = $old_value_identificaoc;
   $this->seguro = $old_value_seguro;
   $this->dpp = $old_value_dpp;
   $this->state = $old_value_state;
   $this->acarreos = $old_value_acarreos;
   $this->id = $old_value_id;
   $this->estado = $old_value_estado;
   $this->saldo_credito = $old_value_saldo_credito;
   $this->ccostos = $old_value_ccostos;
   $this->pedido = $old_value_pedido;

   $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_comando;
   $_SESSION['scriptcase']['sc_sql_ult_conexao'] = '';
   if ($nm_comando != "" && $rs = $this->Db->Execute($nm_comando))
   {
       while (!$rs->EOF) 
       { 
              $nmgp_def_dados .= $rs->fields[1] . "?#?" ; 
              $nmgp_def_dados .= $rs->fields[0] . "?#?N?@?" ; 
              $_SESSION['sc_session'][$this->Ini->sc_page]['causacion_sin_oc_mob']['Lookup_mov_dinamico'][] = $rs->fields[0];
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
   echo " <span id=\"idAjaxSelect_mov_dinamico\" class=\"" . $this->classes_100perc_fields['span_select'] . "\"><select class=\"sc-js-input scFormObjectOdd css_mov_dinamico_obj" . $this->classes_100perc_fields['input'] . "\" style=\"\" id=\"id_sc_field_mov_dinamico\" name=\"mov_dinamico\" size=\"1\" alt=\"{type: 'select', enterTab: true}\">" ; 
   echo "\r" ; 
   $_SESSION['sc_session'][$this->Ini->sc_page]['causacion_sin_oc_mob']['Lookup_mov_dinamico'][] = ''; 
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
   if (!isset($this->nm_new_label['compras_multisede']))
   {
       $this->nm_new_label['compras_multisede'] = "Utiliza varios subcentros";
   }
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $compras_multisede = $this->compras_multisede;
   $sStyleHidden_compras_multisede = '';
   if (isset($this->nmgp_cmp_hidden['compras_multisede']) && $this->nmgp_cmp_hidden['compras_multisede'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['compras_multisede']);
       $sStyleHidden_compras_multisede = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_compras_multisede = 'display: none;';
   $sStyleReadInp_compras_multisede = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['compras_multisede']) && $this->nmgp_cmp_readonly['compras_multisede'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['compras_multisede']);
       $sStyleReadLab_compras_multisede = '';
       $sStyleReadInp_compras_multisede = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['compras_multisede']) && $this->nmgp_cmp_hidden['compras_multisede'] == 'off') { $sc_hidden_yes++; ?>
<input type=hidden name="compras_multisede" value="<?php echo $this->form_encode_input($this->compras_multisede) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>
<?php 
  if ($this->nmgp_opcao != "recarga") 
  {
      $this->compras_multisede_1 = explode(";", trim($this->compras_multisede));
  } 
  else
  {
      if (empty($this->compras_multisede))
      {
          $this->compras_multisede_1= array(); 
      } 
      else
      {
          $this->compras_multisede_1= $this->compras_multisede; 
          $this->compras_multisede= ""; 
          foreach ($this->compras_multisede_1 as $cada_compras_multisede)
          {
             if (!empty($compras_multisede))
             {
                 $this->compras_multisede.= ";"; 
             } 
             $this->compras_multisede.= $cada_compras_multisede; 
          } 
      } 
  } 
?> 

    <TD class="scFormDataOdd css_compras_multisede_line" id="hidden_field_data_compras_multisede" style="<?php echo $sStyleHidden_compras_multisede; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_compras_multisede_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_compras_multisede_label" style=""><span id="id_label_compras_multisede"><?php echo $this->nm_new_label['compras_multisede']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["compras_multisede"]) &&  $this->nmgp_cmp_readonly["compras_multisede"] == "on") { 

$compras_multisede_look = "";
 if (in_array("1", $this->compras_multisede_1))  { $compras_multisede_look .= "<br />";} 
?>
<input type="hidden" name="compras_multisede" value="<?php echo $this->form_encode_input($compras_multisede) . "\">" . $compras_multisede_look . ""; ?>
<?php } else { ?>

<?php

$compras_multisede_look = "";
 if (in_array("1", $this->compras_multisede_1))  { $compras_multisede_look .= "<br />";} 
?>
<span id="id_read_on_compras_multisede" class="css_compras_multisede_line" style="<?php echo $sStyleReadLab_compras_multisede; ?>"><?php echo $this->form_format_readonly("compras_multisede", $this->form_encode_input($compras_multisede_look)); ?></span><span id="id_read_off_compras_multisede" class="css_read_off_compras_multisede css_compras_multisede_line" style="<?php echo $sStyleReadInp_compras_multisede; ?>"><?php echo "<div id=\"idAjaxCheckbox_compras_multisede\" style=\"display: inline-block\" class=\"css_compras_multisede_line\">\r\n"; ?><TABLE cellspacing=0 cellpadding=0 border=0><TR>
  <TD class="scFormDataFontOdd css_compras_multisede_line"><?php $tempOptionId = "id-opt-compras_multisede" . $sc_seq_vert . "-1"; ?>
 <div class="sc switch">
 <input type=checkbox id="<?php echo $tempOptionId ?>" class="sc-ui-checkbox-compras_multisede sc-ui-checkbox-compras_multisede sc-js-input" name="compras_multisede[]" value="1"
 alt="{type: 'checkbox', enterTab: true}"<?php $_SESSION['sc_session'][$this->Ini->sc_page]['causacion_sin_oc_mob']['Lookup_compras_multisede'][] = '1'; ?>
<?php  if (in_array("1", $this->compras_multisede_1))  { echo " checked" ;} ?> onClick="" ><span></span>
<label for="<?php echo $tempOptionId ?>"></label> </div>
</TD>
</TR></TABLE>
<?php echo "</div>\r\n"; ?></span><?php  }?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_compras_multisede_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_compras_multisede_text"></span></td></tr></table></td></tr></table> </TD>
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
        $this->nm_new_label['observacion'] = "Observación";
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
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["observacion"]) &&  $this->nmgp_cmp_readonly["observacion"] == "on") { 

 ?>
<input type="hidden" name="observacion" value="<?php echo $this->form_encode_input($observacion) . "\">" . $observacion . ""; ?>
<?php } else { ?>
<span id="id_read_on_observacion" class="sc-ui-readonly-observacion css_observacion_line" style="<?php echo $sStyleReadLab_observacion; ?>"><?php echo $this->form_format_readonly("observacion", $this->form_encode_input($this->observacion)); ?></span><span id="id_read_off_observacion" class="css_read_off_observacion<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_observacion; ?>">
 <input class="sc-js-input scFormObjectOdd css_observacion_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_observacion" type=text name="observacion" value="<?php echo $this->form_encode_input($observacion) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=35"; } ?> maxlength=32767 alt="{datatype: 'text', maxLength: 32767, allowedChars: '<?php echo $this->allowedCharsCharset("") ?>', lettersCase: '', enterTab: true, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_observacion_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_observacion_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
   if (!isset($this->nm_new_label['redondear_total']))
   {
       $this->nm_new_label['redondear_total'] = "No Redondear Total";
   }
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $redondear_total = $this->redondear_total;
   $sStyleHidden_redondear_total = '';
   if (isset($this->nmgp_cmp_hidden['redondear_total']) && $this->nmgp_cmp_hidden['redondear_total'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['redondear_total']);
       $sStyleHidden_redondear_total = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_redondear_total = 'display: none;';
   $sStyleReadInp_redondear_total = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['redondear_total']) && $this->nmgp_cmp_readonly['redondear_total'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['redondear_total']);
       $sStyleReadLab_redondear_total = '';
       $sStyleReadInp_redondear_total = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['redondear_total']) && $this->nmgp_cmp_hidden['redondear_total'] == 'off') { $sc_hidden_yes++; ?>
<input type=hidden name="redondear_total" value="<?php echo $this->form_encode_input($this->redondear_total) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>
<?php 
  if ($this->nmgp_opcao != "recarga") 
  {
      $this->redondear_total_1 = explode(";", trim($this->redondear_total));
  } 
  else
  {
      if (empty($this->redondear_total))
      {
          $this->redondear_total_1= array(); 
      } 
      else
      {
          $this->redondear_total_1= $this->redondear_total; 
          $this->redondear_total= ""; 
          foreach ($this->redondear_total_1 as $cada_redondear_total)
          {
             if (!empty($redondear_total))
             {
                 $this->redondear_total.= ";"; 
             } 
             $this->redondear_total.= $cada_redondear_total; 
          } 
      } 
  } 
?> 

    <TD class="scFormDataOdd css_redondear_total_line" id="hidden_field_data_redondear_total" style="<?php echo $sStyleHidden_redondear_total; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_redondear_total_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_redondear_total_label" style=""><span id="id_label_redondear_total"><?php echo $this->nm_new_label['redondear_total']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["redondear_total"]) &&  $this->nmgp_cmp_readonly["redondear_total"] == "on") { 

$redondear_total_look = "";
 if (in_array("1", $this->redondear_total_1))  { $redondear_total_look .= "<br />";} 
?>
<input type="hidden" name="redondear_total" value="<?php echo $this->form_encode_input($redondear_total) . "\">" . $redondear_total_look . ""; ?>
<?php } else { ?>

<?php

$redondear_total_look = "";
 if (in_array("1", $this->redondear_total_1))  { $redondear_total_look .= "<br />";} 
?>
<span id="id_read_on_redondear_total" class="css_redondear_total_line" style="<?php echo $sStyleReadLab_redondear_total; ?>"><?php echo $this->form_format_readonly("redondear_total", $this->form_encode_input($redondear_total_look)); ?></span><span id="id_read_off_redondear_total" class="css_read_off_redondear_total css_redondear_total_line" style="<?php echo $sStyleReadInp_redondear_total; ?>"><?php echo "<div id=\"idAjaxCheckbox_redondear_total\" style=\"display: inline-block\" class=\"css_redondear_total_line\">\r\n"; ?><TABLE cellspacing=0 cellpadding=0 border=0><TR>
  <TD class="scFormDataFontOdd css_redondear_total_line"><?php $tempOptionId = "id-opt-redondear_total" . $sc_seq_vert . "-1"; ?>
 <div class="sc switch">
 <input type=checkbox id="<?php echo $tempOptionId ?>" class="sc-ui-checkbox-redondear_total sc-ui-checkbox-redondear_total sc-js-input" name="redondear_total[]" value="1"
 alt="{type: 'checkbox', enterTab: true}"<?php $_SESSION['sc_session'][$this->Ini->sc_page]['causacion_sin_oc_mob']['Lookup_redondear_total'][] = '1'; ?>
<?php  if (in_array("1", $this->redondear_total_1))  { echo " checked" ;} ?> onClick="" ><span></span>
<label for="<?php echo $tempOptionId ?>"></label> </div>
</TD>
</TR></TABLE>
<?php echo "</div>\r\n"; ?></span><?php  }?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_redondear_total_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_redondear_total_text"></span></td></tr></table></td></tr></table> </TD>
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
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['causacion_sin_oc_mob']['Lookup_prefijo_man']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['causacion_sin_oc_mob']['Lookup_prefijo_man'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['causacion_sin_oc_mob']['Lookup_prefijo_man']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['causacion_sin_oc_mob']['Lookup_prefijo_man'] = array(); 
}
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['causacion_sin_oc_mob']['Lookup_prefijo_man']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['causacion_sin_oc_mob']['Lookup_prefijo_man'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['causacion_sin_oc_mob']['Lookup_prefijo_man']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['causacion_sin_oc_mob']['Lookup_prefijo_man'] = array(); 
    }

   $old_value_fechacausacion = $this->fechacausacion;
   $old_value_fechacausacion_hora = $this->fechacausacion_hora;
   $old_value_fecha_limite = $this->fecha_limite;
   $old_value_proveedorid = $this->proveedorid;
   $old_value_fecha_facturap = $this->fecha_facturap;
   $old_value_cond_pago = $this->cond_pago;
   $old_value_dpp_porcentaje = $this->dpp_porcentaje;
   $old_value_por_dsctogeneral = $this->por_dsctogeneral;
   $old_value_prov_mandante = $this->prov_mandante;
   $old_value_anticipos_pendientes = $this->anticipos_pendientes;
   $old_value_anticipo = $this->anticipo;
   $old_value_rete_laboral = $this->rete_laboral;
   $old_value_cant_items = $this->cant_items;
   $old_value_retefuente = $this->retefuente;
   $old_value_reteiva = $this->reteiva;
   $old_value_reteica = $this->reteica;
   $old_value_valorbruto = $this->valorbruto;
   $old_value_descuento = $this->descuento;
   $old_value_base_calculo = $this->base_calculo;
   $old_value_iva = $this->iva;
   $old_value_imp_consumo = $this->imp_consumo;
   $old_value_sobretasa = $this->sobretasa;
   $old_value_dscto_condicionado = $this->dscto_condicionado;
   $old_value_total = $this->total;
   $old_value_total_debito = $this->total_debito;
   $old_value_total_credito = $this->total_credito;
   $old_value_ajuste_pos = $this->ajuste_pos;
   $old_value_ajuste_neg = $this->ajuste_neg;
   $old_value_virtual_art = $this->virtual_art;
   $old_value_exs = $this->exs;
   $old_value_virtual_valor = $this->virtual_valor;
   $old_value_virtual_dscto = $this->virtual_dscto;
   $old_value_virtual_fechav = $this->virtual_fechav;
   $old_value_flete = $this->flete;
   $old_value_flete_contra = $this->flete_contra;
   $old_value_identificaoc = $this->identificaoc;
   $old_value_seguro = $this->seguro;
   $old_value_dpp = $this->dpp;
   $old_value_state = $this->state;
   $old_value_acarreos = $this->acarreos;
   $old_value_id = $this->id;
   $old_value_estado = $this->estado;
   $old_value_saldo_credito = $this->saldo_credito;
   $old_value_ccostos = $this->ccostos;
   $old_value_pedido = $this->pedido;
   $this->nm_tira_formatacao();
   $this->nm_converte_datas(false);


   $unformatted_value_fechacausacion = $this->fechacausacion;
   $unformatted_value_fechacausacion_hora = $this->fechacausacion_hora;
   $unformatted_value_fecha_limite = $this->fecha_limite;
   $unformatted_value_proveedorid = $this->proveedorid;
   $unformatted_value_fecha_facturap = $this->fecha_facturap;
   $unformatted_value_cond_pago = $this->cond_pago;
   $unformatted_value_dpp_porcentaje = $this->dpp_porcentaje;
   $unformatted_value_por_dsctogeneral = $this->por_dsctogeneral;
   $unformatted_value_prov_mandante = $this->prov_mandante;
   $unformatted_value_anticipos_pendientes = $this->anticipos_pendientes;
   $unformatted_value_anticipo = $this->anticipo;
   $unformatted_value_rete_laboral = $this->rete_laboral;
   $unformatted_value_cant_items = $this->cant_items;
   $unformatted_value_retefuente = $this->retefuente;
   $unformatted_value_reteiva = $this->reteiva;
   $unformatted_value_reteica = $this->reteica;
   $unformatted_value_valorbruto = $this->valorbruto;
   $unformatted_value_descuento = $this->descuento;
   $unformatted_value_base_calculo = $this->base_calculo;
   $unformatted_value_iva = $this->iva;
   $unformatted_value_imp_consumo = $this->imp_consumo;
   $unformatted_value_sobretasa = $this->sobretasa;
   $unformatted_value_dscto_condicionado = $this->dscto_condicionado;
   $unformatted_value_total = $this->total;
   $unformatted_value_total_debito = $this->total_debito;
   $unformatted_value_total_credito = $this->total_credito;
   $unformatted_value_ajuste_pos = $this->ajuste_pos;
   $unformatted_value_ajuste_neg = $this->ajuste_neg;
   $unformatted_value_virtual_art = $this->virtual_art;
   $unformatted_value_exs = $this->exs;
   $unformatted_value_virtual_valor = $this->virtual_valor;
   $unformatted_value_virtual_dscto = $this->virtual_dscto;
   $unformatted_value_virtual_fechav = $this->virtual_fechav;
   $unformatted_value_flete = $this->flete;
   $unformatted_value_flete_contra = $this->flete_contra;
   $unformatted_value_identificaoc = $this->identificaoc;
   $unformatted_value_seguro = $this->seguro;
   $unformatted_value_dpp = $this->dpp;
   $unformatted_value_state = $this->state;
   $unformatted_value_acarreos = $this->acarreos;
   $unformatted_value_id = $this->id;
   $unformatted_value_estado = $this->estado;
   $unformatted_value_saldo_credito = $this->saldo_credito;
   $unformatted_value_ccostos = $this->ccostos;
   $unformatted_value_pedido = $this->pedido;

   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_sybase))
   {
       $nm_comando = "SELECT id_pref,prefijo + '  ' + descripcion  FROM tipo_formulario_prefijo  where id_formulario=  1 and mov_inventario = 5000 ORDER BY prefijo";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mysql))
   {
       $nm_comando = "SELECT id_pref,concat(prefijo, '  ', descripcion)  FROM tipo_formulario_prefijo  where id_formulario=  1 and mov_inventario = 5000 ORDER BY prefijo";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))
   {
       $nm_comando = "SELECT id_pref,prefijo&'  '&descripcion  FROM tipo_formulario_prefijo  where id_formulario=  1 and mov_inventario = 5000 ORDER BY prefijo";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_postgres))
   {
       $nm_comando = "SELECT id_pref,prefijo||'  '||descripcion  FROM tipo_formulario_prefijo  where id_formulario=  1 and mov_inventario = 5000 ORDER BY prefijo";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
   {
       $nm_comando = "SELECT id_pref,prefijo + '  ' + descripcion  FROM tipo_formulario_prefijo  where id_formulario=  1 and mov_inventario = 5000 ORDER BY prefijo";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_db2))
   {
       $nm_comando = "SELECT id_pref,prefijo||'  '||descripcion  FROM tipo_formulario_prefijo  where id_formulario=  1 and mov_inventario = 5000 ORDER BY prefijo";
   }
   else
   {
       $nm_comando = "SELECT id_pref,prefijo||'  '||descripcion  FROM tipo_formulario_prefijo  where id_formulario=  1 and mov_inventario = 5000 ORDER BY prefijo";
   }

   $this->fechacausacion = $old_value_fechacausacion;
   $this->fechacausacion_hora = $old_value_fechacausacion_hora;
   $this->fecha_limite = $old_value_fecha_limite;
   $this->proveedorid = $old_value_proveedorid;
   $this->fecha_facturap = $old_value_fecha_facturap;
   $this->cond_pago = $old_value_cond_pago;
   $this->dpp_porcentaje = $old_value_dpp_porcentaje;
   $this->por_dsctogeneral = $old_value_por_dsctogeneral;
   $this->prov_mandante = $old_value_prov_mandante;
   $this->anticipos_pendientes = $old_value_anticipos_pendientes;
   $this->anticipo = $old_value_anticipo;
   $this->rete_laboral = $old_value_rete_laboral;
   $this->cant_items = $old_value_cant_items;
   $this->retefuente = $old_value_retefuente;
   $this->reteiva = $old_value_reteiva;
   $this->reteica = $old_value_reteica;
   $this->valorbruto = $old_value_valorbruto;
   $this->descuento = $old_value_descuento;
   $this->base_calculo = $old_value_base_calculo;
   $this->iva = $old_value_iva;
   $this->imp_consumo = $old_value_imp_consumo;
   $this->sobretasa = $old_value_sobretasa;
   $this->dscto_condicionado = $old_value_dscto_condicionado;
   $this->total = $old_value_total;
   $this->total_debito = $old_value_total_debito;
   $this->total_credito = $old_value_total_credito;
   $this->ajuste_pos = $old_value_ajuste_pos;
   $this->ajuste_neg = $old_value_ajuste_neg;
   $this->virtual_art = $old_value_virtual_art;
   $this->exs = $old_value_exs;
   $this->virtual_valor = $old_value_virtual_valor;
   $this->virtual_dscto = $old_value_virtual_dscto;
   $this->virtual_fechav = $old_value_virtual_fechav;
   $this->flete = $old_value_flete;
   $this->flete_contra = $old_value_flete_contra;
   $this->identificaoc = $old_value_identificaoc;
   $this->seguro = $old_value_seguro;
   $this->dpp = $old_value_dpp;
   $this->state = $old_value_state;
   $this->acarreos = $old_value_acarreos;
   $this->id = $old_value_id;
   $this->estado = $old_value_estado;
   $this->saldo_credito = $old_value_saldo_credito;
   $this->ccostos = $old_value_ccostos;
   $this->pedido = $old_value_pedido;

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
              $_SESSION['sc_session'][$this->Ini->sc_page]['causacion_sin_oc_mob']['Lookup_prefijo_man'][] = $rs->fields[0];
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
   echo " <span id=\"idAjaxSelect_prefijo_man\" class=\"" . $this->classes_100perc_fields['span_select'] . "\"><select class=\"sc-js-input scFormObjectOdd css_prefijo_man_obj" . $this->classes_100perc_fields['input'] . "\" style=\"\" id=\"id_sc_field_prefijo_man\" name=\"prefijo_man\" size=\"1\" alt=\"{type: 'select', enterTab: true}\">" ; 
   echo "\r" ; 
   $_SESSION['sc_session'][$this->Ini->sc_page]['causacion_sin_oc_mob']['Lookup_prefijo_man'][] = ''; 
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






<?php $sStyleHidden_prefijo_man_dumb = ('' == $sStyleHidden_prefijo_man) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_prefijo_man_dumb" style="<?php echo $sStyleHidden_prefijo_man_dumb; ?>"></TD>
   </tr>
<?php $sc_hidden_no = 1; ?>
</TABLE></div><!-- bloco_f -->
   </td>
   </tr></table>
   <a name="bloco_1"></a>
   <table width="100%" height="100%" cellpadding="0" cellspacing=0><tr valign="top"><td width="100%" height="">
<div id="div_hidden_bloco_1"><!-- bloco_c -->
<TABLE align="center" id="hidden_bloco_1" class="scFormTable<?php echo $this->classes_100perc_fields['table'] ?>" width="100%" style="height: 100%; border-width: 3px; border-style: none; border-collapse: inherit;">   <tr>


    <TD colspan="1" height="20" class="scFormBlock">
     <TABLE style="padding: 0px; spacing: 0px; border-width: 0px;" width="100%" height="100%">
      <TR>
       <TD align="" valign="" class="scFormBlockFont">TERCERO / DATOS COMERCIALES</TD>
       
      </TR>
     </TABLE>
    </TD>




   </tr>
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['proveedorid']))
    {
        $this->nm_new_label['proveedorid'] = "Proveedor";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $proveedorid = $this->proveedorid;
   $sStyleHidden_proveedorid = '';
   if (isset($this->nmgp_cmp_hidden['proveedorid']) && $this->nmgp_cmp_hidden['proveedorid'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['proveedorid']);
       $sStyleHidden_proveedorid = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_proveedorid = 'display: none;';
   $sStyleReadInp_proveedorid = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['proveedorid']) && $this->nmgp_cmp_readonly['proveedorid'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['proveedorid']);
       $sStyleReadLab_proveedorid = '';
       $sStyleReadInp_proveedorid = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['proveedorid']) && $this->nmgp_cmp_hidden['proveedorid'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="proveedorid" value="<?php echo $this->form_encode_input($proveedorid) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_proveedorid_line" id="hidden_field_data_proveedorid" style="<?php echo $sStyleHidden_proveedorid; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_proveedorid_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_proveedorid_label" style=""><span id="id_label_proveedorid"><?php echo $this->nm_new_label['proveedorid']; ?></span><?php if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['causacion_sin_oc_mob']['php_cmp_required']['proveedorid']) || $_SESSION['sc_session'][$this->Ini->sc_page]['causacion_sin_oc_mob']['php_cmp_required']['proveedorid'] == "on") { ?> <span class="scFormRequiredOdd">*</span> <?php }?></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["proveedorid"]) &&  $this->nmgp_cmp_readonly["proveedorid"] == "on") { 

 ?>
<input type="hidden" name="proveedorid" value="<?php echo $this->form_encode_input($proveedorid) . "\">" . $proveedorid . ""; ?>
<?php } else { ?>

<?php
$aRecData['proveedorid'] = $this->proveedorid;
$aLookup = array();
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['causacion_sin_oc_mob']['Lookup_proveedorid']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['causacion_sin_oc_mob']['Lookup_proveedorid'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['causacion_sin_oc_mob']['Lookup_proveedorid']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['causacion_sin_oc_mob']['Lookup_proveedorid'] = array(); 
    }

   $old_value_fechacausacion = $this->fechacausacion;
   $old_value_fechacausacion_hora = $this->fechacausacion_hora;
   $old_value_fecha_limite = $this->fecha_limite;
   $old_value_proveedorid = $this->proveedorid;
   $old_value_fecha_facturap = $this->fecha_facturap;
   $old_value_cond_pago = $this->cond_pago;
   $old_value_dpp_porcentaje = $this->dpp_porcentaje;
   $old_value_por_dsctogeneral = $this->por_dsctogeneral;
   $old_value_prov_mandante = $this->prov_mandante;
   $old_value_anticipos_pendientes = $this->anticipos_pendientes;
   $old_value_anticipo = $this->anticipo;
   $old_value_rete_laboral = $this->rete_laboral;
   $old_value_cant_items = $this->cant_items;
   $old_value_retefuente = $this->retefuente;
   $old_value_reteiva = $this->reteiva;
   $old_value_reteica = $this->reteica;
   $old_value_valorbruto = $this->valorbruto;
   $old_value_descuento = $this->descuento;
   $old_value_base_calculo = $this->base_calculo;
   $old_value_iva = $this->iva;
   $old_value_imp_consumo = $this->imp_consumo;
   $old_value_sobretasa = $this->sobretasa;
   $old_value_dscto_condicionado = $this->dscto_condicionado;
   $old_value_total = $this->total;
   $old_value_total_debito = $this->total_debito;
   $old_value_total_credito = $this->total_credito;
   $old_value_ajuste_pos = $this->ajuste_pos;
   $old_value_ajuste_neg = $this->ajuste_neg;
   $old_value_virtual_art = $this->virtual_art;
   $old_value_exs = $this->exs;
   $old_value_virtual_valor = $this->virtual_valor;
   $old_value_virtual_dscto = $this->virtual_dscto;
   $old_value_virtual_fechav = $this->virtual_fechav;
   $old_value_flete = $this->flete;
   $old_value_flete_contra = $this->flete_contra;
   $old_value_identificaoc = $this->identificaoc;
   $old_value_seguro = $this->seguro;
   $old_value_dpp = $this->dpp;
   $old_value_state = $this->state;
   $old_value_acarreos = $this->acarreos;
   $old_value_id = $this->id;
   $old_value_estado = $this->estado;
   $old_value_saldo_credito = $this->saldo_credito;
   $old_value_ccostos = $this->ccostos;
   $old_value_pedido = $this->pedido;
   $this->nm_tira_formatacao();
   $this->nm_converte_datas(false);

   $this->nm_clear_val("proveedorid");

   $unformatted_value_fechacausacion = $this->fechacausacion;
   $unformatted_value_fechacausacion_hora = $this->fechacausacion_hora;
   $unformatted_value_fecha_limite = $this->fecha_limite;
   $unformatted_value_proveedorid = $this->proveedorid;
   $unformatted_value_fecha_facturap = $this->fecha_facturap;
   $unformatted_value_cond_pago = $this->cond_pago;
   $unformatted_value_dpp_porcentaje = $this->dpp_porcentaje;
   $unformatted_value_por_dsctogeneral = $this->por_dsctogeneral;
   $unformatted_value_prov_mandante = $this->prov_mandante;
   $unformatted_value_anticipos_pendientes = $this->anticipos_pendientes;
   $unformatted_value_anticipo = $this->anticipo;
   $unformatted_value_rete_laboral = $this->rete_laboral;
   $unformatted_value_cant_items = $this->cant_items;
   $unformatted_value_retefuente = $this->retefuente;
   $unformatted_value_reteiva = $this->reteiva;
   $unformatted_value_reteica = $this->reteica;
   $unformatted_value_valorbruto = $this->valorbruto;
   $unformatted_value_descuento = $this->descuento;
   $unformatted_value_base_calculo = $this->base_calculo;
   $unformatted_value_iva = $this->iva;
   $unformatted_value_imp_consumo = $this->imp_consumo;
   $unformatted_value_sobretasa = $this->sobretasa;
   $unformatted_value_dscto_condicionado = $this->dscto_condicionado;
   $unformatted_value_total = $this->total;
   $unformatted_value_total_debito = $this->total_debito;
   $unformatted_value_total_credito = $this->total_credito;
   $unformatted_value_ajuste_pos = $this->ajuste_pos;
   $unformatted_value_ajuste_neg = $this->ajuste_neg;
   $unformatted_value_virtual_art = $this->virtual_art;
   $unformatted_value_exs = $this->exs;
   $unformatted_value_virtual_valor = $this->virtual_valor;
   $unformatted_value_virtual_dscto = $this->virtual_dscto;
   $unformatted_value_virtual_fechav = $this->virtual_fechav;
   $unformatted_value_flete = $this->flete;
   $unformatted_value_flete_contra = $this->flete_contra;
   $unformatted_value_identificaoc = $this->identificaoc;
   $unformatted_value_seguro = $this->seguro;
   $unformatted_value_dpp = $this->dpp;
   $unformatted_value_state = $this->state;
   $unformatted_value_acarreos = $this->acarreos;
   $unformatted_value_id = $this->id;
   $unformatted_value_estado = $this->estado;
   $unformatted_value_saldo_credito = $this->saldo_credito;
   $unformatted_value_ccostos = $this->ccostos;
   $unformatted_value_pedido = $this->pedido;

   $nm_comando = "SELECT idproveedores, concat(identificacion ,' ',razon_social) FROM proveedores WHERE (estado=0) AND idproveedores = " . substr($this->Db->qstr($this->proveedorid), 1, -1) . " ORDER BY razon_social";
   if ($this->NM_case_insensitive)
   {
       if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_postgres) && strpos($nm_comando, " LIKE ") !== false) {
           $nm_comando = str_replace(array(" LIKE ","#upperI#","#upperF#"), array(" ilike ","",""), $nm_comando);
       }
       if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access)) {
           $nm_comando = str_replace("#upperI#", "UCase(", $nm_comando);
       }
       $nm_comando = str_replace("#upperI#", "Upper(", $nm_comando);
       $nm_comando = str_replace("#upperF#", ")", $nm_comando);
   }
   else
   {
       $nm_comando = str_replace("#upperI#", "", $nm_comando);
       $nm_comando = str_replace("#upperF#", "", $nm_comando);
   }

   $this->fechacausacion = $old_value_fechacausacion;
   $this->fechacausacion_hora = $old_value_fechacausacion_hora;
   $this->fecha_limite = $old_value_fecha_limite;
   $this->proveedorid = $old_value_proveedorid;
   $this->fecha_facturap = $old_value_fecha_facturap;
   $this->cond_pago = $old_value_cond_pago;
   $this->dpp_porcentaje = $old_value_dpp_porcentaje;
   $this->por_dsctogeneral = $old_value_por_dsctogeneral;
   $this->prov_mandante = $old_value_prov_mandante;
   $this->anticipos_pendientes = $old_value_anticipos_pendientes;
   $this->anticipo = $old_value_anticipo;
   $this->rete_laboral = $old_value_rete_laboral;
   $this->cant_items = $old_value_cant_items;
   $this->retefuente = $old_value_retefuente;
   $this->reteiva = $old_value_reteiva;
   $this->reteica = $old_value_reteica;
   $this->valorbruto = $old_value_valorbruto;
   $this->descuento = $old_value_descuento;
   $this->base_calculo = $old_value_base_calculo;
   $this->iva = $old_value_iva;
   $this->imp_consumo = $old_value_imp_consumo;
   $this->sobretasa = $old_value_sobretasa;
   $this->dscto_condicionado = $old_value_dscto_condicionado;
   $this->total = $old_value_total;
   $this->total_debito = $old_value_total_debito;
   $this->total_credito = $old_value_total_credito;
   $this->ajuste_pos = $old_value_ajuste_pos;
   $this->ajuste_neg = $old_value_ajuste_neg;
   $this->virtual_art = $old_value_virtual_art;
   $this->exs = $old_value_exs;
   $this->virtual_valor = $old_value_virtual_valor;
   $this->virtual_dscto = $old_value_virtual_dscto;
   $this->virtual_fechav = $old_value_virtual_fechav;
   $this->flete = $old_value_flete;
   $this->flete_contra = $old_value_flete_contra;
   $this->identificaoc = $old_value_identificaoc;
   $this->seguro = $old_value_seguro;
   $this->dpp = $old_value_dpp;
   $this->state = $old_value_state;
   $this->acarreos = $old_value_acarreos;
   $this->id = $old_value_id;
   $this->estado = $old_value_estado;
   $this->saldo_credito = $old_value_saldo_credito;
   $this->ccostos = $old_value_ccostos;
   $this->pedido = $old_value_pedido;

   if ('' != $this->proveedorid)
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
              $_SESSION['sc_session'][$this->Ini->sc_page]['causacion_sin_oc_mob']['Lookup_proveedorid'][] = $rs->fields[0];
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
$sAutocompValue = (isset($aLookup[0][$unformatted_value_proveedorid])) ? $aLookup[0][$unformatted_value_proveedorid] : $this->proveedorid;
$proveedorid_look = (isset($aLookup[0][$unformatted_value_proveedorid])) ? $aLookup[0][$unformatted_value_proveedorid] : $this->proveedorid;
?>
<span id="id_read_on_proveedorid" class="sc-ui-readonly-proveedorid css_proveedorid_line" style="<?php echo $sStyleReadLab_proveedorid; ?>"><?php echo $this->form_format_readonly("proveedorid", str_replace("<", "&lt;", $proveedorid_look)); ?></span><span id="id_read_off_proveedorid" class="css_read_off_proveedorid<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_proveedorid; ?>">
 <input class="sc-js-input scFormObjectOdd css_proveedorid_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="display: none;" id="id_sc_field_proveedorid" type=text name="proveedorid" value="<?php echo $this->form_encode_input($proveedorid) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=40"; } ?> style="display: none" alt="{datatype: 'integer', maxLength: 11, thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['proveedorid']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['proveedorid']['symbol_fmt']; ?>, allowNegative: false, onlyNegative: false, negativePos: <?php echo (4 == $this->field_config['proveedorid']['format_neg'] ? "'suffix'" : "'prefix'") ?>, enterTab: true, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" >
<?php
$aRecData['proveedorid'] = $this->proveedorid;
$aLookup = array();
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['causacion_sin_oc_mob']['Lookup_proveedorid']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['causacion_sin_oc_mob']['Lookup_proveedorid'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['causacion_sin_oc_mob']['Lookup_proveedorid']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['causacion_sin_oc_mob']['Lookup_proveedorid'] = array(); 
    }

   $old_value_fechacausacion = $this->fechacausacion;
   $old_value_fechacausacion_hora = $this->fechacausacion_hora;
   $old_value_fecha_limite = $this->fecha_limite;
   $old_value_proveedorid = $this->proveedorid;
   $old_value_fecha_facturap = $this->fecha_facturap;
   $old_value_cond_pago = $this->cond_pago;
   $old_value_dpp_porcentaje = $this->dpp_porcentaje;
   $old_value_por_dsctogeneral = $this->por_dsctogeneral;
   $old_value_prov_mandante = $this->prov_mandante;
   $old_value_anticipos_pendientes = $this->anticipos_pendientes;
   $old_value_anticipo = $this->anticipo;
   $old_value_rete_laboral = $this->rete_laboral;
   $old_value_cant_items = $this->cant_items;
   $old_value_retefuente = $this->retefuente;
   $old_value_reteiva = $this->reteiva;
   $old_value_reteica = $this->reteica;
   $old_value_valorbruto = $this->valorbruto;
   $old_value_descuento = $this->descuento;
   $old_value_base_calculo = $this->base_calculo;
   $old_value_iva = $this->iva;
   $old_value_imp_consumo = $this->imp_consumo;
   $old_value_sobretasa = $this->sobretasa;
   $old_value_dscto_condicionado = $this->dscto_condicionado;
   $old_value_total = $this->total;
   $old_value_total_debito = $this->total_debito;
   $old_value_total_credito = $this->total_credito;
   $old_value_ajuste_pos = $this->ajuste_pos;
   $old_value_ajuste_neg = $this->ajuste_neg;
   $old_value_virtual_art = $this->virtual_art;
   $old_value_exs = $this->exs;
   $old_value_virtual_valor = $this->virtual_valor;
   $old_value_virtual_dscto = $this->virtual_dscto;
   $old_value_virtual_fechav = $this->virtual_fechav;
   $old_value_flete = $this->flete;
   $old_value_flete_contra = $this->flete_contra;
   $old_value_identificaoc = $this->identificaoc;
   $old_value_seguro = $this->seguro;
   $old_value_dpp = $this->dpp;
   $old_value_state = $this->state;
   $old_value_acarreos = $this->acarreos;
   $old_value_id = $this->id;
   $old_value_estado = $this->estado;
   $old_value_saldo_credito = $this->saldo_credito;
   $old_value_ccostos = $this->ccostos;
   $old_value_pedido = $this->pedido;
   $this->nm_tira_formatacao();
   $this->nm_converte_datas(false);

   $this->nm_clear_val("proveedorid");

   $unformatted_value_fechacausacion = $this->fechacausacion;
   $unformatted_value_fechacausacion_hora = $this->fechacausacion_hora;
   $unformatted_value_fecha_limite = $this->fecha_limite;
   $unformatted_value_proveedorid = $this->proveedorid;
   $unformatted_value_fecha_facturap = $this->fecha_facturap;
   $unformatted_value_cond_pago = $this->cond_pago;
   $unformatted_value_dpp_porcentaje = $this->dpp_porcentaje;
   $unformatted_value_por_dsctogeneral = $this->por_dsctogeneral;
   $unformatted_value_prov_mandante = $this->prov_mandante;
   $unformatted_value_anticipos_pendientes = $this->anticipos_pendientes;
   $unformatted_value_anticipo = $this->anticipo;
   $unformatted_value_rete_laboral = $this->rete_laboral;
   $unformatted_value_cant_items = $this->cant_items;
   $unformatted_value_retefuente = $this->retefuente;
   $unformatted_value_reteiva = $this->reteiva;
   $unformatted_value_reteica = $this->reteica;
   $unformatted_value_valorbruto = $this->valorbruto;
   $unformatted_value_descuento = $this->descuento;
   $unformatted_value_base_calculo = $this->base_calculo;
   $unformatted_value_iva = $this->iva;
   $unformatted_value_imp_consumo = $this->imp_consumo;
   $unformatted_value_sobretasa = $this->sobretasa;
   $unformatted_value_dscto_condicionado = $this->dscto_condicionado;
   $unformatted_value_total = $this->total;
   $unformatted_value_total_debito = $this->total_debito;
   $unformatted_value_total_credito = $this->total_credito;
   $unformatted_value_ajuste_pos = $this->ajuste_pos;
   $unformatted_value_ajuste_neg = $this->ajuste_neg;
   $unformatted_value_virtual_art = $this->virtual_art;
   $unformatted_value_exs = $this->exs;
   $unformatted_value_virtual_valor = $this->virtual_valor;
   $unformatted_value_virtual_dscto = $this->virtual_dscto;
   $unformatted_value_virtual_fechav = $this->virtual_fechav;
   $unformatted_value_flete = $this->flete;
   $unformatted_value_flete_contra = $this->flete_contra;
   $unformatted_value_identificaoc = $this->identificaoc;
   $unformatted_value_seguro = $this->seguro;
   $unformatted_value_dpp = $this->dpp;
   $unformatted_value_state = $this->state;
   $unformatted_value_acarreos = $this->acarreos;
   $unformatted_value_id = $this->id;
   $unformatted_value_estado = $this->estado;
   $unformatted_value_saldo_credito = $this->saldo_credito;
   $unformatted_value_ccostos = $this->ccostos;
   $unformatted_value_pedido = $this->pedido;

   $nm_comando = "SELECT idproveedores, concat(identificacion ,' ',razon_social) FROM proveedores WHERE (estado=0) AND idproveedores = " . substr($this->Db->qstr($this->proveedorid), 1, -1) . " ORDER BY razon_social";
   if ($this->NM_case_insensitive)
   {
       if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_postgres) && strpos($nm_comando, " LIKE ") !== false) {
           $nm_comando = str_replace(array(" LIKE ","#upperI#","#upperF#"), array(" ilike ","",""), $nm_comando);
       }
       if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access)) {
           $nm_comando = str_replace("#upperI#", "UCase(", $nm_comando);
       }
       $nm_comando = str_replace("#upperI#", "Upper(", $nm_comando);
       $nm_comando = str_replace("#upperF#", ")", $nm_comando);
   }
   else
   {
       $nm_comando = str_replace("#upperI#", "", $nm_comando);
       $nm_comando = str_replace("#upperF#", "", $nm_comando);
   }

   $this->fechacausacion = $old_value_fechacausacion;
   $this->fechacausacion_hora = $old_value_fechacausacion_hora;
   $this->fecha_limite = $old_value_fecha_limite;
   $this->proveedorid = $old_value_proveedorid;
   $this->fecha_facturap = $old_value_fecha_facturap;
   $this->cond_pago = $old_value_cond_pago;
   $this->dpp_porcentaje = $old_value_dpp_porcentaje;
   $this->por_dsctogeneral = $old_value_por_dsctogeneral;
   $this->prov_mandante = $old_value_prov_mandante;
   $this->anticipos_pendientes = $old_value_anticipos_pendientes;
   $this->anticipo = $old_value_anticipo;
   $this->rete_laboral = $old_value_rete_laboral;
   $this->cant_items = $old_value_cant_items;
   $this->retefuente = $old_value_retefuente;
   $this->reteiva = $old_value_reteiva;
   $this->reteica = $old_value_reteica;
   $this->valorbruto = $old_value_valorbruto;
   $this->descuento = $old_value_descuento;
   $this->base_calculo = $old_value_base_calculo;
   $this->iva = $old_value_iva;
   $this->imp_consumo = $old_value_imp_consumo;
   $this->sobretasa = $old_value_sobretasa;
   $this->dscto_condicionado = $old_value_dscto_condicionado;
   $this->total = $old_value_total;
   $this->total_debito = $old_value_total_debito;
   $this->total_credito = $old_value_total_credito;
   $this->ajuste_pos = $old_value_ajuste_pos;
   $this->ajuste_neg = $old_value_ajuste_neg;
   $this->virtual_art = $old_value_virtual_art;
   $this->exs = $old_value_exs;
   $this->virtual_valor = $old_value_virtual_valor;
   $this->virtual_dscto = $old_value_virtual_dscto;
   $this->virtual_fechav = $old_value_virtual_fechav;
   $this->flete = $old_value_flete;
   $this->flete_contra = $old_value_flete_contra;
   $this->identificaoc = $old_value_identificaoc;
   $this->seguro = $old_value_seguro;
   $this->dpp = $old_value_dpp;
   $this->state = $old_value_state;
   $this->acarreos = $old_value_acarreos;
   $this->id = $old_value_id;
   $this->estado = $old_value_estado;
   $this->saldo_credito = $old_value_saldo_credito;
   $this->ccostos = $old_value_ccostos;
   $this->pedido = $old_value_pedido;

   if ('' != $this->proveedorid)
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
              $_SESSION['sc_session'][$this->Ini->sc_page]['causacion_sin_oc_mob']['Lookup_proveedorid'][] = $rs->fields[0];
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
$sAutocompValue = (isset($aLookup[0][$unformatted_value_proveedorid])) ? $aLookup[0][$unformatted_value_proveedorid] : '';
$proveedorid_look = (isset($aLookup[0][$unformatted_value_proveedorid])) ? $aLookup[0][$unformatted_value_proveedorid] : '';
?>
<input type="text" id="id_ac_proveedorid" name="proveedorid_autocomp" class="scFormObjectOdd sc-ui-autocomp-proveedorid sc-js-input css_proveedorid_obj<?php echo $this->classes_100perc_fields['input'] ?>" size="35" value="<?php echo $sAutocompValue; ?>" alt="{type: 'checkbox', enterTab: true}" />
<?php
   if (isset($this->Ini->sc_lig_md5["form_suppliers"]) && $this->Ini->sc_lig_md5["form_suppliers"] == "S") {
       $Parms_Lig  = "nm_evt_ret_edit*scindo_ajax_causacion_sin_oc_mob_lkpedt_refresh_proveedorid*scoutnmgp_url_saida*scin*scoutsc_redir_atualiz*scinok*scout";
       $Md5_Lig    = "@SC_par@" . $this->form_encode_input($this->Ini->sc_page) . "@SC_par@causacion_sin_oc_mob@SC_par@" . md5($Parms_Lig);
       $_SESSION['sc_session'][$this->Ini->sc_page]['causacion_sin_oc_mob']['Lig_Md5'][md5($Parms_Lig)] = $Parms_Lig;
   } else {
       $Md5_Lig  = "nm_evt_ret_edit*scindo_ajax_causacion_sin_oc_mob_lkpedt_refresh_proveedorid*scoutnmgp_url_saida*scin*scoutsc_redir_atualiz*scinok*scout";
   }
?>
<?php if (!$this->Ini->Export_img_zip) { ?><?php echo nmButtonOutput($this->arr_buttons, "bform_lookuplink", "nm_submit_cap('" . $this->Ini->link_form_suppliers_edit. "', '" . $Md5_Lig . "')", "nm_submit_cap('" . $this->Ini->link_form_suppliers_edit. "', '" . $Md5_Lig . "')", "fldedt_proveedorid", "", "", "", "", "", "", $this->Ini->path_botoes, "", "", "", "", "");?>
<?php } ?></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_proveedorid_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_proveedorid_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['factura_proveedor']))
    {
        $this->nm_new_label['factura_proveedor'] = "Factura Proveedor";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $factura_proveedor = $this->factura_proveedor;
   $sStyleHidden_factura_proveedor = '';
   if (isset($this->nmgp_cmp_hidden['factura_proveedor']) && $this->nmgp_cmp_hidden['factura_proveedor'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['factura_proveedor']);
       $sStyleHidden_factura_proveedor = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_factura_proveedor = 'display: none;';
   $sStyleReadInp_factura_proveedor = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['factura_proveedor']) && $this->nmgp_cmp_readonly['factura_proveedor'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['factura_proveedor']);
       $sStyleReadLab_factura_proveedor = '';
       $sStyleReadInp_factura_proveedor = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['factura_proveedor']) && $this->nmgp_cmp_hidden['factura_proveedor'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="factura_proveedor" value="<?php echo $this->form_encode_input($factura_proveedor) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_factura_proveedor_line" id="hidden_field_data_factura_proveedor" style="<?php echo $sStyleHidden_factura_proveedor; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_factura_proveedor_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_factura_proveedor_label" style=""><span id="id_label_factura_proveedor"><?php echo $this->nm_new_label['factura_proveedor']; ?></span><?php if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['causacion_sin_oc_mob']['php_cmp_required']['factura_proveedor']) || $_SESSION['sc_session'][$this->Ini->sc_page]['causacion_sin_oc_mob']['php_cmp_required']['factura_proveedor'] == "on") { ?> <span class="scFormRequiredOdd">*</span> <?php }?></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["factura_proveedor"]) &&  $this->nmgp_cmp_readonly["factura_proveedor"] == "on") { 

 ?>
<input type="hidden" name="factura_proveedor" value="<?php echo $this->form_encode_input($factura_proveedor) . "\">" . $factura_proveedor . ""; ?>
<?php } else { ?>
<span id="id_read_on_factura_proveedor" class="sc-ui-readonly-factura_proveedor css_factura_proveedor_line" style="<?php echo $sStyleReadLab_factura_proveedor; ?>"><?php echo $this->form_format_readonly("factura_proveedor", $this->form_encode_input($this->factura_proveedor)); ?></span><span id="id_read_off_factura_proveedor" class="css_read_off_factura_proveedor<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_factura_proveedor; ?>">
 <input class="sc-js-input scFormObjectOdd css_factura_proveedor_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_factura_proveedor" type=text name="factura_proveedor" value="<?php echo $this->form_encode_input($factura_proveedor) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=21"; } ?> maxlength=255 alt="{datatype: 'text', maxLength: 255, allowedChars: '<?php echo $this->allowedCharsCharset("") ?>', lettersCase: '', enterTab: true, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_factura_proveedor_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_factura_proveedor_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['fecha_facturap']))
    {
        $this->nm_new_label['fecha_facturap'] = "Fecha Factura";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $fecha_facturap = $this->fecha_facturap;
   $sStyleHidden_fecha_facturap = '';
   if (isset($this->nmgp_cmp_hidden['fecha_facturap']) && $this->nmgp_cmp_hidden['fecha_facturap'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['fecha_facturap']);
       $sStyleHidden_fecha_facturap = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_fecha_facturap = 'display: none;';
   $sStyleReadInp_fecha_facturap = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['fecha_facturap']) && $this->nmgp_cmp_readonly['fecha_facturap'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['fecha_facturap']);
       $sStyleReadLab_fecha_facturap = '';
       $sStyleReadInp_fecha_facturap = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['fecha_facturap']) && $this->nmgp_cmp_hidden['fecha_facturap'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="fecha_facturap" value="<?php echo $this->form_encode_input($fecha_facturap) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_fecha_facturap_line" id="hidden_field_data_fecha_facturap" style="<?php echo $sStyleHidden_fecha_facturap; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_fecha_facturap_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_fecha_facturap_label" style=""><span id="id_label_fecha_facturap"><?php echo $this->nm_new_label['fecha_facturap']; ?></span><?php if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['causacion_sin_oc_mob']['php_cmp_required']['fecha_facturap']) || $_SESSION['sc_session'][$this->Ini->sc_page]['causacion_sin_oc_mob']['php_cmp_required']['fecha_facturap'] == "on") { ?> <span class="scFormRequiredOdd">*</span> <?php }?></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["fecha_facturap"]) &&  $this->nmgp_cmp_readonly["fecha_facturap"] == "on") { 

 ?>
<input type="hidden" name="fecha_facturap" value="<?php echo $this->form_encode_input($fecha_facturap) . "\">" . $fecha_facturap . ""; ?>
<?php } else { ?>
<span id="id_read_on_fecha_facturap" class="sc-ui-readonly-fecha_facturap css_fecha_facturap_line" style="<?php echo $sStyleReadLab_fecha_facturap; ?>"><?php echo $this->form_format_readonly("fecha_facturap", $this->form_encode_input($fecha_facturap)); ?></span><span id="id_read_off_fecha_facturap" class="css_read_off_fecha_facturap<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_fecha_facturap; ?>"><?php
$tmp_form_data = $this->field_config['fecha_facturap']['date_format'];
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

 <input class="sc-js-input scFormObjectOdd css_fecha_facturap_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_fecha_facturap" type=text name="fecha_facturap" value="<?php echo $this->form_encode_input($fecha_facturap) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=10"; } ?> alt="{datatype: 'date', dateSep: '<?php echo $this->field_config['fecha_facturap']['date_sep']; ?>', dateFormat: '<?php echo $this->field_config['fecha_facturap']['date_format']; ?>', enterTab: true, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span>
</span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_fecha_facturap_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_fecha_facturap_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
   if (!isset($this->nm_new_label['cuenta']))
   {
       $this->nm_new_label['cuenta'] = "Parámetro Contable";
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

    <TD class="scFormDataOdd css_cuenta_line" id="hidden_field_data_cuenta" style="<?php echo $sStyleHidden_cuenta; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_cuenta_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_cuenta_label" style=""><span id="id_label_cuenta"><?php echo $this->nm_new_label['cuenta']; ?></span><?php if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['causacion_sin_oc_mob']['php_cmp_required']['cuenta']) || $_SESSION['sc_session'][$this->Ini->sc_page]['causacion_sin_oc_mob']['php_cmp_required']['cuenta'] == "on") { ?> <span class="scFormRequiredOdd">*</span> <?php }?></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["cuenta"]) &&  $this->nmgp_cmp_readonly["cuenta"] == "on") { 
 
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['causacion_sin_oc_mob']['Lookup_cuenta']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['causacion_sin_oc_mob']['Lookup_cuenta'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['causacion_sin_oc_mob']['Lookup_cuenta']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['causacion_sin_oc_mob']['Lookup_cuenta'] = array(); 
}
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['causacion_sin_oc_mob']['Lookup_cuenta']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['causacion_sin_oc_mob']['Lookup_cuenta'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['causacion_sin_oc_mob']['Lookup_cuenta']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['causacion_sin_oc_mob']['Lookup_cuenta'] = array(); 
    }

   $old_value_fechacausacion = $this->fechacausacion;
   $old_value_fechacausacion_hora = $this->fechacausacion_hora;
   $old_value_fecha_limite = $this->fecha_limite;
   $old_value_proveedorid = $this->proveedorid;
   $old_value_fecha_facturap = $this->fecha_facturap;
   $old_value_cond_pago = $this->cond_pago;
   $old_value_dpp_porcentaje = $this->dpp_porcentaje;
   $old_value_por_dsctogeneral = $this->por_dsctogeneral;
   $old_value_prov_mandante = $this->prov_mandante;
   $old_value_anticipos_pendientes = $this->anticipos_pendientes;
   $old_value_anticipo = $this->anticipo;
   $old_value_rete_laboral = $this->rete_laboral;
   $old_value_cant_items = $this->cant_items;
   $old_value_retefuente = $this->retefuente;
   $old_value_reteiva = $this->reteiva;
   $old_value_reteica = $this->reteica;
   $old_value_valorbruto = $this->valorbruto;
   $old_value_descuento = $this->descuento;
   $old_value_base_calculo = $this->base_calculo;
   $old_value_iva = $this->iva;
   $old_value_imp_consumo = $this->imp_consumo;
   $old_value_sobretasa = $this->sobretasa;
   $old_value_dscto_condicionado = $this->dscto_condicionado;
   $old_value_total = $this->total;
   $old_value_total_debito = $this->total_debito;
   $old_value_total_credito = $this->total_credito;
   $old_value_ajuste_pos = $this->ajuste_pos;
   $old_value_ajuste_neg = $this->ajuste_neg;
   $old_value_virtual_art = $this->virtual_art;
   $old_value_exs = $this->exs;
   $old_value_virtual_valor = $this->virtual_valor;
   $old_value_virtual_dscto = $this->virtual_dscto;
   $old_value_virtual_fechav = $this->virtual_fechav;
   $old_value_flete = $this->flete;
   $old_value_flete_contra = $this->flete_contra;
   $old_value_identificaoc = $this->identificaoc;
   $old_value_seguro = $this->seguro;
   $old_value_dpp = $this->dpp;
   $old_value_state = $this->state;
   $old_value_acarreos = $this->acarreos;
   $old_value_id = $this->id;
   $old_value_estado = $this->estado;
   $old_value_saldo_credito = $this->saldo_credito;
   $old_value_ccostos = $this->ccostos;
   $old_value_pedido = $this->pedido;
   $this->nm_tira_formatacao();
   $this->nm_converte_datas(false);


   $unformatted_value_fechacausacion = $this->fechacausacion;
   $unformatted_value_fechacausacion_hora = $this->fechacausacion_hora;
   $unformatted_value_fecha_limite = $this->fecha_limite;
   $unformatted_value_proveedorid = $this->proveedorid;
   $unformatted_value_fecha_facturap = $this->fecha_facturap;
   $unformatted_value_cond_pago = $this->cond_pago;
   $unformatted_value_dpp_porcentaje = $this->dpp_porcentaje;
   $unformatted_value_por_dsctogeneral = $this->por_dsctogeneral;
   $unformatted_value_prov_mandante = $this->prov_mandante;
   $unformatted_value_anticipos_pendientes = $this->anticipos_pendientes;
   $unformatted_value_anticipo = $this->anticipo;
   $unformatted_value_rete_laboral = $this->rete_laboral;
   $unformatted_value_cant_items = $this->cant_items;
   $unformatted_value_retefuente = $this->retefuente;
   $unformatted_value_reteiva = $this->reteiva;
   $unformatted_value_reteica = $this->reteica;
   $unformatted_value_valorbruto = $this->valorbruto;
   $unformatted_value_descuento = $this->descuento;
   $unformatted_value_base_calculo = $this->base_calculo;
   $unformatted_value_iva = $this->iva;
   $unformatted_value_imp_consumo = $this->imp_consumo;
   $unformatted_value_sobretasa = $this->sobretasa;
   $unformatted_value_dscto_condicionado = $this->dscto_condicionado;
   $unformatted_value_total = $this->total;
   $unformatted_value_total_debito = $this->total_debito;
   $unformatted_value_total_credito = $this->total_credito;
   $unformatted_value_ajuste_pos = $this->ajuste_pos;
   $unformatted_value_ajuste_neg = $this->ajuste_neg;
   $unformatted_value_virtual_art = $this->virtual_art;
   $unformatted_value_exs = $this->exs;
   $unformatted_value_virtual_valor = $this->virtual_valor;
   $unformatted_value_virtual_dscto = $this->virtual_dscto;
   $unformatted_value_virtual_fechav = $this->virtual_fechav;
   $unformatted_value_flete = $this->flete;
   $unformatted_value_flete_contra = $this->flete_contra;
   $unformatted_value_identificaoc = $this->identificaoc;
   $unformatted_value_seguro = $this->seguro;
   $unformatted_value_dpp = $this->dpp;
   $unformatted_value_state = $this->state;
   $unformatted_value_acarreos = $this->acarreos;
   $unformatted_value_id = $this->id;
   $unformatted_value_estado = $this->estado;
   $unformatted_value_saldo_credito = $this->saldo_credito;
   $unformatted_value_ccostos = $this->ccostos;
   $unformatted_value_pedido = $this->pedido;

   $nm_comando = "SELECT DISTINCT(tipo_cuenta), (SELECT tipo FROM tipo_cuenta WHERE id_t=tipo_cuenta)  FROM relacion_tcuenta_tmovimiento WHERE movimiento=1 ORDER BY tipo_cuenta";

   $this->fechacausacion = $old_value_fechacausacion;
   $this->fechacausacion_hora = $old_value_fechacausacion_hora;
   $this->fecha_limite = $old_value_fecha_limite;
   $this->proveedorid = $old_value_proveedorid;
   $this->fecha_facturap = $old_value_fecha_facturap;
   $this->cond_pago = $old_value_cond_pago;
   $this->dpp_porcentaje = $old_value_dpp_porcentaje;
   $this->por_dsctogeneral = $old_value_por_dsctogeneral;
   $this->prov_mandante = $old_value_prov_mandante;
   $this->anticipos_pendientes = $old_value_anticipos_pendientes;
   $this->anticipo = $old_value_anticipo;
   $this->rete_laboral = $old_value_rete_laboral;
   $this->cant_items = $old_value_cant_items;
   $this->retefuente = $old_value_retefuente;
   $this->reteiva = $old_value_reteiva;
   $this->reteica = $old_value_reteica;
   $this->valorbruto = $old_value_valorbruto;
   $this->descuento = $old_value_descuento;
   $this->base_calculo = $old_value_base_calculo;
   $this->iva = $old_value_iva;
   $this->imp_consumo = $old_value_imp_consumo;
   $this->sobretasa = $old_value_sobretasa;
   $this->dscto_condicionado = $old_value_dscto_condicionado;
   $this->total = $old_value_total;
   $this->total_debito = $old_value_total_debito;
   $this->total_credito = $old_value_total_credito;
   $this->ajuste_pos = $old_value_ajuste_pos;
   $this->ajuste_neg = $old_value_ajuste_neg;
   $this->virtual_art = $old_value_virtual_art;
   $this->exs = $old_value_exs;
   $this->virtual_valor = $old_value_virtual_valor;
   $this->virtual_dscto = $old_value_virtual_dscto;
   $this->virtual_fechav = $old_value_virtual_fechav;
   $this->flete = $old_value_flete;
   $this->flete_contra = $old_value_flete_contra;
   $this->identificaoc = $old_value_identificaoc;
   $this->seguro = $old_value_seguro;
   $this->dpp = $old_value_dpp;
   $this->state = $old_value_state;
   $this->acarreos = $old_value_acarreos;
   $this->id = $old_value_id;
   $this->estado = $old_value_estado;
   $this->saldo_credito = $old_value_saldo_credito;
   $this->ccostos = $old_value_ccostos;
   $this->pedido = $old_value_pedido;

   $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_comando;
   $_SESSION['scriptcase']['sc_sql_ult_conexao'] = '';
   if ($nm_comando != "" && $rs = $this->Db->Execute($nm_comando))
   {
       while (!$rs->EOF) 
       { 
              $nmgp_def_dados .= $rs->fields[1] . "?#?" ; 
              $nmgp_def_dados .= $rs->fields[0] . "?#?N?@?" ; 
              $_SESSION['sc_session'][$this->Ini->sc_page]['causacion_sin_oc_mob']['Lookup_cuenta'][] = $rs->fields[0];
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
   echo " <span id=\"idAjaxSelect_cuenta\" class=\"" . $this->classes_100perc_fields['span_select'] . "\"><select class=\"sc-js-input scFormObjectOdd css_cuenta_obj" . $this->classes_100perc_fields['input'] . "\" style=\"\" id=\"id_sc_field_cuenta\" name=\"cuenta\" size=\"1\" alt=\"{type: 'select', enterTab: true}\">" ; 
   echo "\r" ; 
   $_SESSION['sc_session'][$this->Ini->sc_page]['causacion_sin_oc_mob']['Lookup_cuenta'][] = '0'; 
   echo "  <option value=\"0\">" . str_replace("<", "&lt;","Elija una opción") . "</option>" ; 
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





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['cond_pago']))
    {
        $this->nm_new_label['cond_pago'] = "Plazo pago (Días)";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $cond_pago = $this->cond_pago;
   $sStyleHidden_cond_pago = '';
   if (isset($this->nmgp_cmp_hidden['cond_pago']) && $this->nmgp_cmp_hidden['cond_pago'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['cond_pago']);
       $sStyleHidden_cond_pago = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_cond_pago = 'display: none;';
   $sStyleReadInp_cond_pago = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['cond_pago']) && $this->nmgp_cmp_readonly['cond_pago'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['cond_pago']);
       $sStyleReadLab_cond_pago = '';
       $sStyleReadInp_cond_pago = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['cond_pago']) && $this->nmgp_cmp_hidden['cond_pago'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="cond_pago" value="<?php echo $this->form_encode_input($cond_pago) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_cond_pago_line" id="hidden_field_data_cond_pago" style="<?php echo $sStyleHidden_cond_pago; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_cond_pago_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_cond_pago_label" style=""><span id="id_label_cond_pago"><?php echo $this->nm_new_label['cond_pago']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["cond_pago"]) &&  $this->nmgp_cmp_readonly["cond_pago"] == "on") { 

 ?>
<input type="hidden" name="cond_pago" value="<?php echo $this->form_encode_input($cond_pago) . "\">" . $cond_pago . ""; ?>
<?php } else { ?>
<span id="id_read_on_cond_pago" class="sc-ui-readonly-cond_pago css_cond_pago_line" style="<?php echo $sStyleReadLab_cond_pago; ?>"><?php echo $this->form_format_readonly("cond_pago", $this->form_encode_input($this->cond_pago)); ?></span><span id="id_read_off_cond_pago" class="css_read_off_cond_pago<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_cond_pago; ?>">
 <input class="sc-js-input scFormObjectOdd css_cond_pago_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_cond_pago" type=text name="cond_pago" value="<?php echo $this->form_encode_input($cond_pago) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=10"; } ?> alt="{datatype: 'integer', maxLength: 11, thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['cond_pago']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['cond_pago']['symbol_fmt']; ?>, allowNegative: false, onlyNegative: false, negativePos: <?php echo (4 == $this->field_config['cond_pago']['format_neg'] ? "'suffix'" : "'prefix'") ?>, alignment: 'left', enterTab: true, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_cond_pago_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_cond_pago_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['dpp_porcentaje']))
    {
        $this->nm_new_label['dpp_porcentaje'] = "Dscto. por Pronto Pago (%)";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $dpp_porcentaje = $this->dpp_porcentaje;
   $sStyleHidden_dpp_porcentaje = '';
   if (isset($this->nmgp_cmp_hidden['dpp_porcentaje']) && $this->nmgp_cmp_hidden['dpp_porcentaje'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['dpp_porcentaje']);
       $sStyleHidden_dpp_porcentaje = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_dpp_porcentaje = 'display: none;';
   $sStyleReadInp_dpp_porcentaje = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['dpp_porcentaje']) && $this->nmgp_cmp_readonly['dpp_porcentaje'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['dpp_porcentaje']);
       $sStyleReadLab_dpp_porcentaje = '';
       $sStyleReadInp_dpp_porcentaje = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['dpp_porcentaje']) && $this->nmgp_cmp_hidden['dpp_porcentaje'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="dpp_porcentaje" value="<?php echo $this->form_encode_input($dpp_porcentaje) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_dpp_porcentaje_line" id="hidden_field_data_dpp_porcentaje" style="<?php echo $sStyleHidden_dpp_porcentaje; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_dpp_porcentaje_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_dpp_porcentaje_label" style=""><span id="id_label_dpp_porcentaje"><?php echo $this->nm_new_label['dpp_porcentaje']; ?></span><?php if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['causacion_sin_oc_mob']['php_cmp_required']['dpp_porcentaje']) || $_SESSION['sc_session'][$this->Ini->sc_page]['causacion_sin_oc_mob']['php_cmp_required']['dpp_porcentaje'] == "on") { ?> <span class="scFormRequiredOdd">*</span> <?php }?></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["dpp_porcentaje"]) &&  $this->nmgp_cmp_readonly["dpp_porcentaje"] == "on") { 

 ?>
<input type="hidden" name="dpp_porcentaje" value="<?php echo $this->form_encode_input($dpp_porcentaje) . "\">" . $dpp_porcentaje . ""; ?>
<?php } else { ?>
<span id="id_read_on_dpp_porcentaje" class="sc-ui-readonly-dpp_porcentaje css_dpp_porcentaje_line" style="<?php echo $sStyleReadLab_dpp_porcentaje; ?>"><?php echo $this->form_format_readonly("dpp_porcentaje", $this->form_encode_input($this->dpp_porcentaje)); ?></span><span id="id_read_off_dpp_porcentaje" class="css_read_off_dpp_porcentaje<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_dpp_porcentaje; ?>">
 <input class="sc-js-input scFormObjectOdd css_dpp_porcentaje_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_dpp_porcentaje" type=text name="dpp_porcentaje" value="<?php echo $this->form_encode_input($dpp_porcentaje) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=10"; } ?> alt="{datatype: 'decimal', maxLength: 11, precision: 2, decimalSep: '<?php echo str_replace("'", "\'", $this->field_config['dpp_porcentaje']['symbol_dec']); ?>', thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['dpp_porcentaje']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['dpp_porcentaje']['symbol_fmt']; ?>, manualDecimals: true, allowNegative: false, onlyNegative: false, negativePos: <?php echo (4 == $this->field_config['dpp_porcentaje']['format_neg'] ? "'suffix'" : "'prefix'") ?>, alignment: 'left', enterTab: true, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_dpp_porcentaje_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_dpp_porcentaje_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['por_dsctogeneral']))
    {
        $this->nm_new_label['por_dsctogeneral'] = "Dscto. aplicado (%)";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $por_dsctogeneral = $this->por_dsctogeneral;
   $sStyleHidden_por_dsctogeneral = '';
   if (isset($this->nmgp_cmp_hidden['por_dsctogeneral']) && $this->nmgp_cmp_hidden['por_dsctogeneral'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['por_dsctogeneral']);
       $sStyleHidden_por_dsctogeneral = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_por_dsctogeneral = 'display: none;';
   $sStyleReadInp_por_dsctogeneral = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['por_dsctogeneral']) && $this->nmgp_cmp_readonly['por_dsctogeneral'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['por_dsctogeneral']);
       $sStyleReadLab_por_dsctogeneral = '';
       $sStyleReadInp_por_dsctogeneral = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['por_dsctogeneral']) && $this->nmgp_cmp_hidden['por_dsctogeneral'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="por_dsctogeneral" value="<?php echo $this->form_encode_input($por_dsctogeneral) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_por_dsctogeneral_line" id="hidden_field_data_por_dsctogeneral" style="<?php echo $sStyleHidden_por_dsctogeneral; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_por_dsctogeneral_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_por_dsctogeneral_label" style=""><span id="id_label_por_dsctogeneral"><?php echo $this->nm_new_label['por_dsctogeneral']; ?></span><?php if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['causacion_sin_oc_mob']['php_cmp_required']['por_dsctogeneral']) || $_SESSION['sc_session'][$this->Ini->sc_page]['causacion_sin_oc_mob']['php_cmp_required']['por_dsctogeneral'] == "on") { ?> <span class="scFormRequiredOdd">*</span> <?php }?></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["por_dsctogeneral"]) &&  $this->nmgp_cmp_readonly["por_dsctogeneral"] == "on") { 

 ?>
<input type="hidden" name="por_dsctogeneral" value="<?php echo $this->form_encode_input($por_dsctogeneral) . "\">" . $por_dsctogeneral . ""; ?>
<?php } else { ?>
<span id="id_read_on_por_dsctogeneral" class="sc-ui-readonly-por_dsctogeneral css_por_dsctogeneral_line" style="<?php echo $sStyleReadLab_por_dsctogeneral; ?>"><?php echo $this->form_format_readonly("por_dsctogeneral", $this->form_encode_input($this->por_dsctogeneral)); ?></span><span id="id_read_off_por_dsctogeneral" class="css_read_off_por_dsctogeneral<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_por_dsctogeneral; ?>">
 <input class="sc-js-input scFormObjectOdd css_por_dsctogeneral_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_por_dsctogeneral" type=text name="por_dsctogeneral" value="<?php echo $this->form_encode_input($por_dsctogeneral) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=10"; } ?> alt="{datatype: 'decimal', maxLength: 5, precision: 2, decimalSep: '<?php echo str_replace("'", "\'", $this->field_config['por_dsctogeneral']['symbol_dec']); ?>', thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['por_dsctogeneral']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['por_dsctogeneral']['symbol_fmt']; ?>, manualDecimals: true, allowNegative: false, onlyNegative: false, negativePos: <?php echo (4 == $this->field_config['por_dsctogeneral']['format_neg'] ? "'suffix'" : "'prefix'") ?>, alignment: 'left', enterTab: true, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_por_dsctogeneral_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_por_dsctogeneral_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
   if (!isset($this->nm_new_label['reteica_new']))
   {
       $this->nm_new_label['reteica_new'] = "Reteica";
   }
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $reteica_new = $this->reteica_new;
   $sStyleHidden_reteica_new = '';
   if (isset($this->nmgp_cmp_hidden['reteica_new']) && $this->nmgp_cmp_hidden['reteica_new'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['reteica_new']);
       $sStyleHidden_reteica_new = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_reteica_new = 'display: none;';
   $sStyleReadInp_reteica_new = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['reteica_new']) && $this->nmgp_cmp_readonly['reteica_new'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['reteica_new']);
       $sStyleReadLab_reteica_new = '';
       $sStyleReadInp_reteica_new = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['reteica_new']) && $this->nmgp_cmp_hidden['reteica_new'] == 'off') { $sc_hidden_yes++; ?>
<input type=hidden name="reteica_new" value="<?php echo $this->form_encode_input($this->reteica_new) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_reteica_new_line" id="hidden_field_data_reteica_new" style="<?php echo $sStyleHidden_reteica_new; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_reteica_new_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_reteica_new_label" style=""><span id="id_label_reteica_new"><?php echo $this->nm_new_label['reteica_new']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["reteica_new"]) &&  $this->nmgp_cmp_readonly["reteica_new"] == "on") { 
 
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['causacion_sin_oc_mob']['Lookup_reteica_new']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['causacion_sin_oc_mob']['Lookup_reteica_new'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['causacion_sin_oc_mob']['Lookup_reteica_new']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['causacion_sin_oc_mob']['Lookup_reteica_new'] = array(); 
}
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['causacion_sin_oc_mob']['Lookup_reteica_new']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['causacion_sin_oc_mob']['Lookup_reteica_new'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['causacion_sin_oc_mob']['Lookup_reteica_new']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['causacion_sin_oc_mob']['Lookup_reteica_new'] = array(); 
    }

   $old_value_fechacausacion = $this->fechacausacion;
   $old_value_fechacausacion_hora = $this->fechacausacion_hora;
   $old_value_fecha_limite = $this->fecha_limite;
   $old_value_proveedorid = $this->proveedorid;
   $old_value_fecha_facturap = $this->fecha_facturap;
   $old_value_cond_pago = $this->cond_pago;
   $old_value_dpp_porcentaje = $this->dpp_porcentaje;
   $old_value_por_dsctogeneral = $this->por_dsctogeneral;
   $old_value_prov_mandante = $this->prov_mandante;
   $old_value_anticipos_pendientes = $this->anticipos_pendientes;
   $old_value_anticipo = $this->anticipo;
   $old_value_rete_laboral = $this->rete_laboral;
   $old_value_cant_items = $this->cant_items;
   $old_value_retefuente = $this->retefuente;
   $old_value_reteiva = $this->reteiva;
   $old_value_reteica = $this->reteica;
   $old_value_valorbruto = $this->valorbruto;
   $old_value_descuento = $this->descuento;
   $old_value_base_calculo = $this->base_calculo;
   $old_value_iva = $this->iva;
   $old_value_imp_consumo = $this->imp_consumo;
   $old_value_sobretasa = $this->sobretasa;
   $old_value_dscto_condicionado = $this->dscto_condicionado;
   $old_value_total = $this->total;
   $old_value_total_debito = $this->total_debito;
   $old_value_total_credito = $this->total_credito;
   $old_value_ajuste_pos = $this->ajuste_pos;
   $old_value_ajuste_neg = $this->ajuste_neg;
   $old_value_virtual_art = $this->virtual_art;
   $old_value_exs = $this->exs;
   $old_value_virtual_valor = $this->virtual_valor;
   $old_value_virtual_dscto = $this->virtual_dscto;
   $old_value_virtual_fechav = $this->virtual_fechav;
   $old_value_flete = $this->flete;
   $old_value_flete_contra = $this->flete_contra;
   $old_value_identificaoc = $this->identificaoc;
   $old_value_seguro = $this->seguro;
   $old_value_dpp = $this->dpp;
   $old_value_state = $this->state;
   $old_value_acarreos = $this->acarreos;
   $old_value_id = $this->id;
   $old_value_estado = $this->estado;
   $old_value_saldo_credito = $this->saldo_credito;
   $old_value_ccostos = $this->ccostos;
   $old_value_pedido = $this->pedido;
   $this->nm_tira_formatacao();
   $this->nm_converte_datas(false);


   $unformatted_value_fechacausacion = $this->fechacausacion;
   $unformatted_value_fechacausacion_hora = $this->fechacausacion_hora;
   $unformatted_value_fecha_limite = $this->fecha_limite;
   $unformatted_value_proveedorid = $this->proveedorid;
   $unformatted_value_fecha_facturap = $this->fecha_facturap;
   $unformatted_value_cond_pago = $this->cond_pago;
   $unformatted_value_dpp_porcentaje = $this->dpp_porcentaje;
   $unformatted_value_por_dsctogeneral = $this->por_dsctogeneral;
   $unformatted_value_prov_mandante = $this->prov_mandante;
   $unformatted_value_anticipos_pendientes = $this->anticipos_pendientes;
   $unformatted_value_anticipo = $this->anticipo;
   $unformatted_value_rete_laboral = $this->rete_laboral;
   $unformatted_value_cant_items = $this->cant_items;
   $unformatted_value_retefuente = $this->retefuente;
   $unformatted_value_reteiva = $this->reteiva;
   $unformatted_value_reteica = $this->reteica;
   $unformatted_value_valorbruto = $this->valorbruto;
   $unformatted_value_descuento = $this->descuento;
   $unformatted_value_base_calculo = $this->base_calculo;
   $unformatted_value_iva = $this->iva;
   $unformatted_value_imp_consumo = $this->imp_consumo;
   $unformatted_value_sobretasa = $this->sobretasa;
   $unformatted_value_dscto_condicionado = $this->dscto_condicionado;
   $unformatted_value_total = $this->total;
   $unformatted_value_total_debito = $this->total_debito;
   $unformatted_value_total_credito = $this->total_credito;
   $unformatted_value_ajuste_pos = $this->ajuste_pos;
   $unformatted_value_ajuste_neg = $this->ajuste_neg;
   $unformatted_value_virtual_art = $this->virtual_art;
   $unformatted_value_exs = $this->exs;
   $unformatted_value_virtual_valor = $this->virtual_valor;
   $unformatted_value_virtual_dscto = $this->virtual_dscto;
   $unformatted_value_virtual_fechav = $this->virtual_fechav;
   $unformatted_value_flete = $this->flete;
   $unformatted_value_flete_contra = $this->flete_contra;
   $unformatted_value_identificaoc = $this->identificaoc;
   $unformatted_value_seguro = $this->seguro;
   $unformatted_value_dpp = $this->dpp;
   $unformatted_value_state = $this->state;
   $unformatted_value_acarreos = $this->acarreos;
   $unformatted_value_id = $this->id;
   $unformatted_value_estado = $this->estado;
   $unformatted_value_saldo_credito = $this->saldo_credito;
   $unformatted_value_ccostos = $this->ccostos;
   $unformatted_value_pedido = $this->pedido;

   $redondear_total_val_str = "";
   if (!empty($this->redondear_total))
   {
       if (is_array($this->redondear_total))
       {
           $Tmp_array = $this->redondear_total;
       }
       else
       {
           $Tmp_array = explode(";", $this->redondear_total);
       }
       $redondear_total_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $redondear_total_val_str)
          {
             $redondear_total_val_str .= ", ";
          }
          $redondear_total_val_str .= $Tmp_val_cmp;
       }
   }
   $compras_multisede_val_str = "";
   if (!empty($this->compras_multisede))
   {
       if (is_array($this->compras_multisede))
       {
           $Tmp_array = $this->compras_multisede;
       }
       else
       {
           $Tmp_array = explode(";", $this->compras_multisede);
       }
       $compras_multisede_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $compras_multisede_val_str)
          {
             $compras_multisede_val_str .= ", ";
          }
          $compras_multisede_val_str .= $Tmp_val_cmp;
       }
   }
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_sybase))
   {
       $nm_comando = "SELECT id, porcentaje + ' ' + concepto  FROM tabla_otros_impuestos  ORDER BY porcentaje, concepto";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mysql))
   {
       $nm_comando = "SELECT id, concat(porcentaje,' ', concepto)  FROM tabla_otros_impuestos  ORDER BY porcentaje, concepto";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))
   {
       $nm_comando = "SELECT id, porcentaje&' '&concepto  FROM tabla_otros_impuestos  ORDER BY porcentaje, concepto";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_postgres))
   {
       $nm_comando = "SELECT id, porcentaje||' '||concepto  FROM tabla_otros_impuestos  ORDER BY porcentaje, concepto";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
   {
       $nm_comando = "SELECT id, porcentaje + ' ' + concepto  FROM tabla_otros_impuestos  ORDER BY porcentaje, concepto";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_db2))
   {
       $nm_comando = "SELECT id, porcentaje||' '||concepto  FROM tabla_otros_impuestos  ORDER BY porcentaje, concepto";
   }
   else
   {
       $nm_comando = "SELECT id, porcentaje||' '||concepto  FROM tabla_otros_impuestos  ORDER BY porcentaje, concepto";
   }

   $this->fechacausacion = $old_value_fechacausacion;
   $this->fechacausacion_hora = $old_value_fechacausacion_hora;
   $this->fecha_limite = $old_value_fecha_limite;
   $this->proveedorid = $old_value_proveedorid;
   $this->fecha_facturap = $old_value_fecha_facturap;
   $this->cond_pago = $old_value_cond_pago;
   $this->dpp_porcentaje = $old_value_dpp_porcentaje;
   $this->por_dsctogeneral = $old_value_por_dsctogeneral;
   $this->prov_mandante = $old_value_prov_mandante;
   $this->anticipos_pendientes = $old_value_anticipos_pendientes;
   $this->anticipo = $old_value_anticipo;
   $this->rete_laboral = $old_value_rete_laboral;
   $this->cant_items = $old_value_cant_items;
   $this->retefuente = $old_value_retefuente;
   $this->reteiva = $old_value_reteiva;
   $this->reteica = $old_value_reteica;
   $this->valorbruto = $old_value_valorbruto;
   $this->descuento = $old_value_descuento;
   $this->base_calculo = $old_value_base_calculo;
   $this->iva = $old_value_iva;
   $this->imp_consumo = $old_value_imp_consumo;
   $this->sobretasa = $old_value_sobretasa;
   $this->dscto_condicionado = $old_value_dscto_condicionado;
   $this->total = $old_value_total;
   $this->total_debito = $old_value_total_debito;
   $this->total_credito = $old_value_total_credito;
   $this->ajuste_pos = $old_value_ajuste_pos;
   $this->ajuste_neg = $old_value_ajuste_neg;
   $this->virtual_art = $old_value_virtual_art;
   $this->exs = $old_value_exs;
   $this->virtual_valor = $old_value_virtual_valor;
   $this->virtual_dscto = $old_value_virtual_dscto;
   $this->virtual_fechav = $old_value_virtual_fechav;
   $this->flete = $old_value_flete;
   $this->flete_contra = $old_value_flete_contra;
   $this->identificaoc = $old_value_identificaoc;
   $this->seguro = $old_value_seguro;
   $this->dpp = $old_value_dpp;
   $this->state = $old_value_state;
   $this->acarreos = $old_value_acarreos;
   $this->id = $old_value_id;
   $this->estado = $old_value_estado;
   $this->saldo_credito = $old_value_saldo_credito;
   $this->ccostos = $old_value_ccostos;
   $this->pedido = $old_value_pedido;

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
              $_SESSION['sc_session'][$this->Ini->sc_page]['causacion_sin_oc_mob']['Lookup_reteica_new'][] = $rs->fields[0];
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
   $reteica_new_look = ""; 
   $todox = str_replace("?#?@?#?", "?#?@ ?#?", trim($nmgp_def_dados)) ; 
   $todo  = explode("?@?", $todox) ; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->reteica_new_1))
          {
              foreach ($this->reteica_new_1 as $tmp_reteica_new)
              {
                  if (trim($tmp_reteica_new) === trim($cadaselect[1])) { $reteica_new_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->reteica_new) === trim($cadaselect[1])) { $reteica_new_look .= $cadaselect[0]; } 
          $x++; 
   }

?>
<input type="hidden" name="reteica_new" value="<?php echo $this->form_encode_input($reteica_new) . "\">" . $reteica_new_look . ""; ?>
<?php } else { ?>
<?php
   $todo = $this->Form_lookup_reteica_new();
   $x = 0 ; 
   $reteica_new_look = ""; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->reteica_new_1))
          {
              foreach ($this->reteica_new_1 as $tmp_reteica_new)
              {
                  if (trim($tmp_reteica_new) === trim($cadaselect[1])) { $reteica_new_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->reteica_new) === trim($cadaselect[1])) { $reteica_new_look .= $cadaselect[0]; } 
          $x++; 
   }
          if (empty($reteica_new_look))
          {
              $reteica_new_look = $this->reteica_new;
          }
   $x = 0; 
   echo "<span id=\"id_read_on_reteica_new\" class=\"css_reteica_new_line\" style=\"" .  $sStyleReadLab_reteica_new . "\">" . $this->form_format_readonly("reteica_new", $this->form_encode_input($reteica_new_look)) . "</span><span id=\"id_read_off_reteica_new\" class=\"css_read_off_reteica_new" . $this->classes_100perc_fields['span_input'] . "\" style=\"white-space: nowrap; " . $sStyleReadInp_reteica_new . "\">";
   echo " <span id=\"idAjaxSelect_reteica_new\" class=\"" . $this->classes_100perc_fields['span_select'] . "\"><select class=\"sc-js-input scFormObjectOdd css_reteica_new_obj" . $this->classes_100perc_fields['input'] . "\" style=\"\" id=\"id_sc_field_reteica_new\" name=\"reteica_new\" size=\"1\" alt=\"{type: 'select', enterTab: true}\">" ; 
   echo "\r" ; 
   $_SESSION['sc_session'][$this->Ini->sc_page]['causacion_sin_oc_mob']['Lookup_reteica_new'][] = '0'; 
   echo "  <option value=\"0\">" . str_replace("<", "&lt;","NO APLICA") . "</option>" ; 
   while (!empty($todo[$x]) && !$nm_nao_carga) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          echo "  <option value=\"$cadaselect[1]\"" ; 
          if (trim($this->reteica_new) === trim($cadaselect[1])) 
          {
              echo " selected" ; 
          }
          if (strtoupper($cadaselect[2]) == "S") 
          {
              if (empty($this->reteica_new)) 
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
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_reteica_new_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_reteica_new_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['flat_mandatario']))
    {
        $this->nm_new_label['flat_mandatario'] = "¿Intermediario o Mandatario?";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $flat_mandatario = $this->flat_mandatario;
   $sStyleHidden_flat_mandatario = '';
   if (isset($this->nmgp_cmp_hidden['flat_mandatario']) && $this->nmgp_cmp_hidden['flat_mandatario'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['flat_mandatario']);
       $sStyleHidden_flat_mandatario = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_flat_mandatario = 'display: none;';
   $sStyleReadInp_flat_mandatario = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['flat_mandatario']) && $this->nmgp_cmp_readonly['flat_mandatario'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['flat_mandatario']);
       $sStyleReadLab_flat_mandatario = '';
       $sStyleReadInp_flat_mandatario = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['flat_mandatario']) && $this->nmgp_cmp_hidden['flat_mandatario'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="flat_mandatario" value="<?php echo $this->form_encode_input($flat_mandatario) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_flat_mandatario_line" id="hidden_field_data_flat_mandatario" style="<?php echo $sStyleHidden_flat_mandatario; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_flat_mandatario_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_flat_mandatario_label" style=""><span id="id_label_flat_mandatario"><?php echo $this->nm_new_label['flat_mandatario']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["flat_mandatario"]) &&  $this->nmgp_cmp_readonly["flat_mandatario"] == "on") { 

 if ("1" == $this->flat_mandatario) { $flat_mandatario_look = "SI";} 
 if ("0" == $this->flat_mandatario) { $flat_mandatario_look = "NO";} 
?>
<input type="hidden" name="flat_mandatario" value="<?php echo $this->form_encode_input($flat_mandatario) . "\">" . $flat_mandatario_look . ""; ?>
<?php } else { ?>

<?php

 if ("1" == $this->flat_mandatario) { $flat_mandatario_look = "SI";} 
 if ("0" == $this->flat_mandatario) { $flat_mandatario_look = "NO";} 
?>
<span id="id_read_on_flat_mandatario"  class="css_flat_mandatario_line" style="<?php echo $sStyleReadLab_flat_mandatario; ?>"><?php echo $this->form_format_readonly("flat_mandatario", $this->form_encode_input($flat_mandatario_look)); ?></span><span id="id_read_off_flat_mandatario" class="css_read_off_flat_mandatario css_flat_mandatario_line" style="<?php echo $sStyleReadInp_flat_mandatario; ?>"><div id="idAjaxRadio_flat_mandatario" style="display: inline-block"  class="css_flat_mandatario_line">
<TABLE cellspacing=0 cellpadding=0 border=0><TR>
  <TD class="scFormDataFontOdd css_flat_mandatario_line"> <div class="sc radio">
<?php $tempOptionId = "id-opt-flat_mandatario" . $sc_seq_vert . "-1"; ?>
    <input id="<?php echo $tempOptionId ?>"  class="sc-ui-radio-flat_mandatario sc-ui-radio-flat_mandatario sc-js-input" type=radio name="flat_mandatario" value="1"
 alt="{type: 'radio', enterTab: true}"<?php $_SESSION['sc_session'][$this->Ini->sc_page]['causacion_sin_oc_mob']['Lookup_flat_mandatario'][] = '1'; ?>
<?php  if ("1" == $this->flat_mandatario)  { echo " checked" ;} ?>  onClick="do_ajax_causacion_sin_oc_mob_event_flat_mandatario_onclick();" ><span></span>
<label for="<?php echo $tempOptionId ?>">SI</label> </div>
</TD>
  <TD class="scFormDataFontOdd css_flat_mandatario_line"> <div class="sc radio">
<?php $tempOptionId = "id-opt-flat_mandatario" . $sc_seq_vert . "-2"; ?>
    <input id="<?php echo $tempOptionId ?>"  class="sc-ui-radio-flat_mandatario sc-ui-radio-flat_mandatario sc-js-input" type=radio name="flat_mandatario" value="0"
 alt="{type: 'radio', enterTab: true}"<?php $_SESSION['sc_session'][$this->Ini->sc_page]['causacion_sin_oc_mob']['Lookup_flat_mandatario'][] = '0'; ?>
<?php  if ("0" == $this->flat_mandatario)  { echo " checked" ;} ?><?php  if (empty($this->flat_mandatario)) { echo " checked" ;} ?>  onClick="do_ajax_causacion_sin_oc_mob_event_flat_mandatario_onclick();" ><span></span>
<label for="<?php echo $tempOptionId ?>">NO</label> </div>
</TD>
</TR></TABLE>
</div>
</span><?php  }?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_flat_mandatario_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_flat_mandatario_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['prov_mandante']))
    {
        $this->nm_new_label['prov_mandante'] = "Proveedor mandante";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $prov_mandante = $this->prov_mandante;
   $sStyleHidden_prov_mandante = '';
   if (isset($this->nmgp_cmp_hidden['prov_mandante']) && $this->nmgp_cmp_hidden['prov_mandante'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['prov_mandante']);
       $sStyleHidden_prov_mandante = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_prov_mandante = 'display: none;';
   $sStyleReadInp_prov_mandante = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['prov_mandante']) && $this->nmgp_cmp_readonly['prov_mandante'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['prov_mandante']);
       $sStyleReadLab_prov_mandante = '';
       $sStyleReadInp_prov_mandante = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['prov_mandante']) && $this->nmgp_cmp_hidden['prov_mandante'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="prov_mandante" value="<?php echo $this->form_encode_input($prov_mandante) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_prov_mandante_line" id="hidden_field_data_prov_mandante" style="<?php echo $sStyleHidden_prov_mandante; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_prov_mandante_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_prov_mandante_label" style=""><span id="id_label_prov_mandante"><?php echo $this->nm_new_label['prov_mandante']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["prov_mandante"]) &&  $this->nmgp_cmp_readonly["prov_mandante"] == "on") { 

 ?>
<input type="hidden" name="prov_mandante" value="<?php echo $this->form_encode_input($prov_mandante) . "\">" . $prov_mandante . ""; ?>
<?php } else { ?>

<?php
$aRecData['prov_mandante'] = $this->prov_mandante;
$aLookup = array();
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['causacion_sin_oc_mob']['Lookup_prov_mandante']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['causacion_sin_oc_mob']['Lookup_prov_mandante'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['causacion_sin_oc_mob']['Lookup_prov_mandante']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['causacion_sin_oc_mob']['Lookup_prov_mandante'] = array(); 
    }

   $old_value_fechacausacion = $this->fechacausacion;
   $old_value_fechacausacion_hora = $this->fechacausacion_hora;
   $old_value_fecha_limite = $this->fecha_limite;
   $old_value_proveedorid = $this->proveedorid;
   $old_value_fecha_facturap = $this->fecha_facturap;
   $old_value_cond_pago = $this->cond_pago;
   $old_value_dpp_porcentaje = $this->dpp_porcentaje;
   $old_value_por_dsctogeneral = $this->por_dsctogeneral;
   $old_value_prov_mandante = $this->prov_mandante;
   $old_value_anticipos_pendientes = $this->anticipos_pendientes;
   $old_value_anticipo = $this->anticipo;
   $old_value_rete_laboral = $this->rete_laboral;
   $old_value_cant_items = $this->cant_items;
   $old_value_retefuente = $this->retefuente;
   $old_value_reteiva = $this->reteiva;
   $old_value_reteica = $this->reteica;
   $old_value_valorbruto = $this->valorbruto;
   $old_value_descuento = $this->descuento;
   $old_value_base_calculo = $this->base_calculo;
   $old_value_iva = $this->iva;
   $old_value_imp_consumo = $this->imp_consumo;
   $old_value_sobretasa = $this->sobretasa;
   $old_value_dscto_condicionado = $this->dscto_condicionado;
   $old_value_total = $this->total;
   $old_value_total_debito = $this->total_debito;
   $old_value_total_credito = $this->total_credito;
   $old_value_ajuste_pos = $this->ajuste_pos;
   $old_value_ajuste_neg = $this->ajuste_neg;
   $old_value_virtual_art = $this->virtual_art;
   $old_value_exs = $this->exs;
   $old_value_virtual_valor = $this->virtual_valor;
   $old_value_virtual_dscto = $this->virtual_dscto;
   $old_value_virtual_fechav = $this->virtual_fechav;
   $old_value_flete = $this->flete;
   $old_value_flete_contra = $this->flete_contra;
   $old_value_identificaoc = $this->identificaoc;
   $old_value_seguro = $this->seguro;
   $old_value_dpp = $this->dpp;
   $old_value_state = $this->state;
   $old_value_acarreos = $this->acarreos;
   $old_value_id = $this->id;
   $old_value_estado = $this->estado;
   $old_value_saldo_credito = $this->saldo_credito;
   $old_value_ccostos = $this->ccostos;
   $old_value_pedido = $this->pedido;
   $this->nm_tira_formatacao();
   $this->nm_converte_datas(false);

   $this->nm_clear_val("prov_mandante");

   $unformatted_value_fechacausacion = $this->fechacausacion;
   $unformatted_value_fechacausacion_hora = $this->fechacausacion_hora;
   $unformatted_value_fecha_limite = $this->fecha_limite;
   $unformatted_value_proveedorid = $this->proveedorid;
   $unformatted_value_fecha_facturap = $this->fecha_facturap;
   $unformatted_value_cond_pago = $this->cond_pago;
   $unformatted_value_dpp_porcentaje = $this->dpp_porcentaje;
   $unformatted_value_por_dsctogeneral = $this->por_dsctogeneral;
   $unformatted_value_prov_mandante = $this->prov_mandante;
   $unformatted_value_anticipos_pendientes = $this->anticipos_pendientes;
   $unformatted_value_anticipo = $this->anticipo;
   $unformatted_value_rete_laboral = $this->rete_laboral;
   $unformatted_value_cant_items = $this->cant_items;
   $unformatted_value_retefuente = $this->retefuente;
   $unformatted_value_reteiva = $this->reteiva;
   $unformatted_value_reteica = $this->reteica;
   $unformatted_value_valorbruto = $this->valorbruto;
   $unformatted_value_descuento = $this->descuento;
   $unformatted_value_base_calculo = $this->base_calculo;
   $unformatted_value_iva = $this->iva;
   $unformatted_value_imp_consumo = $this->imp_consumo;
   $unformatted_value_sobretasa = $this->sobretasa;
   $unformatted_value_dscto_condicionado = $this->dscto_condicionado;
   $unformatted_value_total = $this->total;
   $unformatted_value_total_debito = $this->total_debito;
   $unformatted_value_total_credito = $this->total_credito;
   $unformatted_value_ajuste_pos = $this->ajuste_pos;
   $unformatted_value_ajuste_neg = $this->ajuste_neg;
   $unformatted_value_virtual_art = $this->virtual_art;
   $unformatted_value_exs = $this->exs;
   $unformatted_value_virtual_valor = $this->virtual_valor;
   $unformatted_value_virtual_dscto = $this->virtual_dscto;
   $unformatted_value_virtual_fechav = $this->virtual_fechav;
   $unformatted_value_flete = $this->flete;
   $unformatted_value_flete_contra = $this->flete_contra;
   $unformatted_value_identificaoc = $this->identificaoc;
   $unformatted_value_seguro = $this->seguro;
   $unformatted_value_dpp = $this->dpp;
   $unformatted_value_state = $this->state;
   $unformatted_value_acarreos = $this->acarreos;
   $unformatted_value_id = $this->id;
   $unformatted_value_estado = $this->estado;
   $unformatted_value_saldo_credito = $this->saldo_credito;
   $unformatted_value_ccostos = $this->ccostos;
   $unformatted_value_pedido = $this->pedido;

   $redondear_total_val_str = "";
   if (!empty($this->redondear_total))
   {
       if (is_array($this->redondear_total))
       {
           $Tmp_array = $this->redondear_total;
       }
       else
       {
           $Tmp_array = explode(";", $this->redondear_total);
       }
       $redondear_total_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $redondear_total_val_str)
          {
             $redondear_total_val_str .= ", ";
          }
          $redondear_total_val_str .= $Tmp_val_cmp;
       }
   }
   $compras_multisede_val_str = "";
   if (!empty($this->compras_multisede))
   {
       if (is_array($this->compras_multisede))
       {
           $Tmp_array = $this->compras_multisede;
       }
       else
       {
           $Tmp_array = explode(";", $this->compras_multisede);
       }
       $compras_multisede_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $compras_multisede_val_str)
          {
             $compras_multisede_val_str .= ", ";
          }
          $compras_multisede_val_str .= $Tmp_val_cmp;
       }
   }
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_sybase))
   {
       $nm_comando = "SELECT idproveedores, identificacion + ' ' + razon_social FROM proveedores WHERE idproveedores = " . substr($this->Db->qstr($this->prov_mandante), 1, -1) . " ORDER BY razon_social";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mysql))
   {
       $nm_comando = "SELECT idproveedores, concat(identificacion ,' ',razon_social) FROM proveedores WHERE idproveedores = " . substr($this->Db->qstr($this->prov_mandante), 1, -1) . " ORDER BY razon_social";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))
   {
       $nm_comando = "SELECT idproveedores, identificacion&' '&razon_social FROM proveedores WHERE idproveedores = " . substr($this->Db->qstr($this->prov_mandante), 1, -1) . " ORDER BY razon_social";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_postgres))
   {
       $nm_comando = "SELECT idproveedores, identificacion||' '||razon_social FROM proveedores WHERE idproveedores = " . substr($this->Db->qstr($this->prov_mandante), 1, -1) . " ORDER BY razon_social";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
   {
       $nm_comando = "SELECT idproveedores, identificacion + ' ' + razon_social FROM proveedores WHERE idproveedores = " . substr($this->Db->qstr($this->prov_mandante), 1, -1) . " ORDER BY razon_social";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_db2))
   {
       $nm_comando = "SELECT idproveedores, identificacion||' '||razon_social FROM proveedores WHERE idproveedores = " . substr($this->Db->qstr($this->prov_mandante), 1, -1) . " ORDER BY razon_social";
   }
   else
   {
       $nm_comando = "SELECT idproveedores, identificacion||' '||razon_social FROM proveedores WHERE idproveedores = " . substr($this->Db->qstr($this->prov_mandante), 1, -1) . " ORDER BY razon_social";
   }
   if ($this->NM_case_insensitive)
   {
       if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_postgres) && strpos($nm_comando, " LIKE ") !== false) {
           $nm_comando = str_replace(array(" LIKE ","#upperI#","#upperF#"), array(" ilike ","",""), $nm_comando);
       }
       if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access)) {
           $nm_comando = str_replace("#upperI#", "UCase(", $nm_comando);
       }
       $nm_comando = str_replace("#upperI#", "Upper(", $nm_comando);
       $nm_comando = str_replace("#upperF#", ")", $nm_comando);
   }
   else
   {
       $nm_comando = str_replace("#upperI#", "", $nm_comando);
       $nm_comando = str_replace("#upperF#", "", $nm_comando);
   }

   $this->fechacausacion = $old_value_fechacausacion;
   $this->fechacausacion_hora = $old_value_fechacausacion_hora;
   $this->fecha_limite = $old_value_fecha_limite;
   $this->proveedorid = $old_value_proveedorid;
   $this->fecha_facturap = $old_value_fecha_facturap;
   $this->cond_pago = $old_value_cond_pago;
   $this->dpp_porcentaje = $old_value_dpp_porcentaje;
   $this->por_dsctogeneral = $old_value_por_dsctogeneral;
   $this->prov_mandante = $old_value_prov_mandante;
   $this->anticipos_pendientes = $old_value_anticipos_pendientes;
   $this->anticipo = $old_value_anticipo;
   $this->rete_laboral = $old_value_rete_laboral;
   $this->cant_items = $old_value_cant_items;
   $this->retefuente = $old_value_retefuente;
   $this->reteiva = $old_value_reteiva;
   $this->reteica = $old_value_reteica;
   $this->valorbruto = $old_value_valorbruto;
   $this->descuento = $old_value_descuento;
   $this->base_calculo = $old_value_base_calculo;
   $this->iva = $old_value_iva;
   $this->imp_consumo = $old_value_imp_consumo;
   $this->sobretasa = $old_value_sobretasa;
   $this->dscto_condicionado = $old_value_dscto_condicionado;
   $this->total = $old_value_total;
   $this->total_debito = $old_value_total_debito;
   $this->total_credito = $old_value_total_credito;
   $this->ajuste_pos = $old_value_ajuste_pos;
   $this->ajuste_neg = $old_value_ajuste_neg;
   $this->virtual_art = $old_value_virtual_art;
   $this->exs = $old_value_exs;
   $this->virtual_valor = $old_value_virtual_valor;
   $this->virtual_dscto = $old_value_virtual_dscto;
   $this->virtual_fechav = $old_value_virtual_fechav;
   $this->flete = $old_value_flete;
   $this->flete_contra = $old_value_flete_contra;
   $this->identificaoc = $old_value_identificaoc;
   $this->seguro = $old_value_seguro;
   $this->dpp = $old_value_dpp;
   $this->state = $old_value_state;
   $this->acarreos = $old_value_acarreos;
   $this->id = $old_value_id;
   $this->estado = $old_value_estado;
   $this->saldo_credito = $old_value_saldo_credito;
   $this->ccostos = $old_value_ccostos;
   $this->pedido = $old_value_pedido;

   if ('' != $this->prov_mandante && '' != $this->prov_mandante && '' != $this->prov_mandante && '' != $this->prov_mandante && '' != $this->prov_mandante && '' != $this->prov_mandante && '' != $this->prov_mandante)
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
              $_SESSION['sc_session'][$this->Ini->sc_page]['causacion_sin_oc_mob']['Lookup_prov_mandante'][] = $rs->fields[0];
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
$sAutocompValue = (isset($aLookup[0][$unformatted_value_prov_mandante])) ? $aLookup[0][$unformatted_value_prov_mandante] : $this->prov_mandante;
$prov_mandante_look = (isset($aLookup[0][$unformatted_value_prov_mandante])) ? $aLookup[0][$unformatted_value_prov_mandante] : $this->prov_mandante;
?>
<span id="id_read_on_prov_mandante" class="sc-ui-readonly-prov_mandante css_prov_mandante_line" style="<?php echo $sStyleReadLab_prov_mandante; ?>"><?php echo $this->form_format_readonly("prov_mandante", str_replace("<", "&lt;", $prov_mandante_look)); ?></span><span id="id_read_off_prov_mandante" class="css_read_off_prov_mandante<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_prov_mandante; ?>">
 <input class="sc-js-input scFormObjectOdd css_prov_mandante_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="display: none;" id="id_sc_field_prov_mandante" type=text name="prov_mandante" value="<?php echo $this->form_encode_input($prov_mandante) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=21"; } ?> style="display: none" alt="{datatype: 'integer', maxLength: 11, thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['prov_mandante']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['prov_mandante']['symbol_fmt']; ?>, allowNegative: false, onlyNegative: false, negativePos: <?php echo (4 == $this->field_config['prov_mandante']['format_neg'] ? "'suffix'" : "'prefix'") ?>, alignment: 'left', enterTab: true, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" >
<?php
$aRecData['prov_mandante'] = $this->prov_mandante;
$aLookup = array();
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['causacion_sin_oc_mob']['Lookup_prov_mandante']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['causacion_sin_oc_mob']['Lookup_prov_mandante'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['causacion_sin_oc_mob']['Lookup_prov_mandante']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['causacion_sin_oc_mob']['Lookup_prov_mandante'] = array(); 
    }

   $old_value_fechacausacion = $this->fechacausacion;
   $old_value_fechacausacion_hora = $this->fechacausacion_hora;
   $old_value_fecha_limite = $this->fecha_limite;
   $old_value_proveedorid = $this->proveedorid;
   $old_value_fecha_facturap = $this->fecha_facturap;
   $old_value_cond_pago = $this->cond_pago;
   $old_value_dpp_porcentaje = $this->dpp_porcentaje;
   $old_value_por_dsctogeneral = $this->por_dsctogeneral;
   $old_value_prov_mandante = $this->prov_mandante;
   $old_value_anticipos_pendientes = $this->anticipos_pendientes;
   $old_value_anticipo = $this->anticipo;
   $old_value_rete_laboral = $this->rete_laboral;
   $old_value_cant_items = $this->cant_items;
   $old_value_retefuente = $this->retefuente;
   $old_value_reteiva = $this->reteiva;
   $old_value_reteica = $this->reteica;
   $old_value_valorbruto = $this->valorbruto;
   $old_value_descuento = $this->descuento;
   $old_value_base_calculo = $this->base_calculo;
   $old_value_iva = $this->iva;
   $old_value_imp_consumo = $this->imp_consumo;
   $old_value_sobretasa = $this->sobretasa;
   $old_value_dscto_condicionado = $this->dscto_condicionado;
   $old_value_total = $this->total;
   $old_value_total_debito = $this->total_debito;
   $old_value_total_credito = $this->total_credito;
   $old_value_ajuste_pos = $this->ajuste_pos;
   $old_value_ajuste_neg = $this->ajuste_neg;
   $old_value_virtual_art = $this->virtual_art;
   $old_value_exs = $this->exs;
   $old_value_virtual_valor = $this->virtual_valor;
   $old_value_virtual_dscto = $this->virtual_dscto;
   $old_value_virtual_fechav = $this->virtual_fechav;
   $old_value_flete = $this->flete;
   $old_value_flete_contra = $this->flete_contra;
   $old_value_identificaoc = $this->identificaoc;
   $old_value_seguro = $this->seguro;
   $old_value_dpp = $this->dpp;
   $old_value_state = $this->state;
   $old_value_acarreos = $this->acarreos;
   $old_value_id = $this->id;
   $old_value_estado = $this->estado;
   $old_value_saldo_credito = $this->saldo_credito;
   $old_value_ccostos = $this->ccostos;
   $old_value_pedido = $this->pedido;
   $this->nm_tira_formatacao();
   $this->nm_converte_datas(false);

   $this->nm_clear_val("prov_mandante");

   $unformatted_value_fechacausacion = $this->fechacausacion;
   $unformatted_value_fechacausacion_hora = $this->fechacausacion_hora;
   $unformatted_value_fecha_limite = $this->fecha_limite;
   $unformatted_value_proveedorid = $this->proveedorid;
   $unformatted_value_fecha_facturap = $this->fecha_facturap;
   $unformatted_value_cond_pago = $this->cond_pago;
   $unformatted_value_dpp_porcentaje = $this->dpp_porcentaje;
   $unformatted_value_por_dsctogeneral = $this->por_dsctogeneral;
   $unformatted_value_prov_mandante = $this->prov_mandante;
   $unformatted_value_anticipos_pendientes = $this->anticipos_pendientes;
   $unformatted_value_anticipo = $this->anticipo;
   $unformatted_value_rete_laboral = $this->rete_laboral;
   $unformatted_value_cant_items = $this->cant_items;
   $unformatted_value_retefuente = $this->retefuente;
   $unformatted_value_reteiva = $this->reteiva;
   $unformatted_value_reteica = $this->reteica;
   $unformatted_value_valorbruto = $this->valorbruto;
   $unformatted_value_descuento = $this->descuento;
   $unformatted_value_base_calculo = $this->base_calculo;
   $unformatted_value_iva = $this->iva;
   $unformatted_value_imp_consumo = $this->imp_consumo;
   $unformatted_value_sobretasa = $this->sobretasa;
   $unformatted_value_dscto_condicionado = $this->dscto_condicionado;
   $unformatted_value_total = $this->total;
   $unformatted_value_total_debito = $this->total_debito;
   $unformatted_value_total_credito = $this->total_credito;
   $unformatted_value_ajuste_pos = $this->ajuste_pos;
   $unformatted_value_ajuste_neg = $this->ajuste_neg;
   $unformatted_value_virtual_art = $this->virtual_art;
   $unformatted_value_exs = $this->exs;
   $unformatted_value_virtual_valor = $this->virtual_valor;
   $unformatted_value_virtual_dscto = $this->virtual_dscto;
   $unformatted_value_virtual_fechav = $this->virtual_fechav;
   $unformatted_value_flete = $this->flete;
   $unformatted_value_flete_contra = $this->flete_contra;
   $unformatted_value_identificaoc = $this->identificaoc;
   $unformatted_value_seguro = $this->seguro;
   $unformatted_value_dpp = $this->dpp;
   $unformatted_value_state = $this->state;
   $unformatted_value_acarreos = $this->acarreos;
   $unformatted_value_id = $this->id;
   $unformatted_value_estado = $this->estado;
   $unformatted_value_saldo_credito = $this->saldo_credito;
   $unformatted_value_ccostos = $this->ccostos;
   $unformatted_value_pedido = $this->pedido;

   $redondear_total_val_str = "";
   if (!empty($this->redondear_total))
   {
       if (is_array($this->redondear_total))
       {
           $Tmp_array = $this->redondear_total;
       }
       else
       {
           $Tmp_array = explode(";", $this->redondear_total);
       }
       $redondear_total_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $redondear_total_val_str)
          {
             $redondear_total_val_str .= ", ";
          }
          $redondear_total_val_str .= $Tmp_val_cmp;
       }
   }
   $compras_multisede_val_str = "";
   if (!empty($this->compras_multisede))
   {
       if (is_array($this->compras_multisede))
       {
           $Tmp_array = $this->compras_multisede;
       }
       else
       {
           $Tmp_array = explode(";", $this->compras_multisede);
       }
       $compras_multisede_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $compras_multisede_val_str)
          {
             $compras_multisede_val_str .= ", ";
          }
          $compras_multisede_val_str .= $Tmp_val_cmp;
       }
   }
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_sybase))
   {
       $nm_comando = "SELECT idproveedores, identificacion + ' ' + razon_social FROM proveedores WHERE idproveedores = " . substr($this->Db->qstr($this->prov_mandante), 1, -1) . " ORDER BY razon_social";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mysql))
   {
       $nm_comando = "SELECT idproveedores, concat(identificacion ,' ',razon_social) FROM proveedores WHERE idproveedores = " . substr($this->Db->qstr($this->prov_mandante), 1, -1) . " ORDER BY razon_social";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))
   {
       $nm_comando = "SELECT idproveedores, identificacion&' '&razon_social FROM proveedores WHERE idproveedores = " . substr($this->Db->qstr($this->prov_mandante), 1, -1) . " ORDER BY razon_social";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_postgres))
   {
       $nm_comando = "SELECT idproveedores, identificacion||' '||razon_social FROM proveedores WHERE idproveedores = " . substr($this->Db->qstr($this->prov_mandante), 1, -1) . " ORDER BY razon_social";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
   {
       $nm_comando = "SELECT idproveedores, identificacion + ' ' + razon_social FROM proveedores WHERE idproveedores = " . substr($this->Db->qstr($this->prov_mandante), 1, -1) . " ORDER BY razon_social";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_db2))
   {
       $nm_comando = "SELECT idproveedores, identificacion||' '||razon_social FROM proveedores WHERE idproveedores = " . substr($this->Db->qstr($this->prov_mandante), 1, -1) . " ORDER BY razon_social";
   }
   else
   {
       $nm_comando = "SELECT idproveedores, identificacion||' '||razon_social FROM proveedores WHERE idproveedores = " . substr($this->Db->qstr($this->prov_mandante), 1, -1) . " ORDER BY razon_social";
   }
   if ($this->NM_case_insensitive)
   {
       if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_postgres) && strpos($nm_comando, " LIKE ") !== false) {
           $nm_comando = str_replace(array(" LIKE ","#upperI#","#upperF#"), array(" ilike ","",""), $nm_comando);
       }
       if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access)) {
           $nm_comando = str_replace("#upperI#", "UCase(", $nm_comando);
       }
       $nm_comando = str_replace("#upperI#", "Upper(", $nm_comando);
       $nm_comando = str_replace("#upperF#", ")", $nm_comando);
   }
   else
   {
       $nm_comando = str_replace("#upperI#", "", $nm_comando);
       $nm_comando = str_replace("#upperF#", "", $nm_comando);
   }

   $this->fechacausacion = $old_value_fechacausacion;
   $this->fechacausacion_hora = $old_value_fechacausacion_hora;
   $this->fecha_limite = $old_value_fecha_limite;
   $this->proveedorid = $old_value_proveedorid;
   $this->fecha_facturap = $old_value_fecha_facturap;
   $this->cond_pago = $old_value_cond_pago;
   $this->dpp_porcentaje = $old_value_dpp_porcentaje;
   $this->por_dsctogeneral = $old_value_por_dsctogeneral;
   $this->prov_mandante = $old_value_prov_mandante;
   $this->anticipos_pendientes = $old_value_anticipos_pendientes;
   $this->anticipo = $old_value_anticipo;
   $this->rete_laboral = $old_value_rete_laboral;
   $this->cant_items = $old_value_cant_items;
   $this->retefuente = $old_value_retefuente;
   $this->reteiva = $old_value_reteiva;
   $this->reteica = $old_value_reteica;
   $this->valorbruto = $old_value_valorbruto;
   $this->descuento = $old_value_descuento;
   $this->base_calculo = $old_value_base_calculo;
   $this->iva = $old_value_iva;
   $this->imp_consumo = $old_value_imp_consumo;
   $this->sobretasa = $old_value_sobretasa;
   $this->dscto_condicionado = $old_value_dscto_condicionado;
   $this->total = $old_value_total;
   $this->total_debito = $old_value_total_debito;
   $this->total_credito = $old_value_total_credito;
   $this->ajuste_pos = $old_value_ajuste_pos;
   $this->ajuste_neg = $old_value_ajuste_neg;
   $this->virtual_art = $old_value_virtual_art;
   $this->exs = $old_value_exs;
   $this->virtual_valor = $old_value_virtual_valor;
   $this->virtual_dscto = $old_value_virtual_dscto;
   $this->virtual_fechav = $old_value_virtual_fechav;
   $this->flete = $old_value_flete;
   $this->flete_contra = $old_value_flete_contra;
   $this->identificaoc = $old_value_identificaoc;
   $this->seguro = $old_value_seguro;
   $this->dpp = $old_value_dpp;
   $this->state = $old_value_state;
   $this->acarreos = $old_value_acarreos;
   $this->id = $old_value_id;
   $this->estado = $old_value_estado;
   $this->saldo_credito = $old_value_saldo_credito;
   $this->ccostos = $old_value_ccostos;
   $this->pedido = $old_value_pedido;

   if ('' != $this->prov_mandante && '' != $this->prov_mandante && '' != $this->prov_mandante && '' != $this->prov_mandante && '' != $this->prov_mandante && '' != $this->prov_mandante && '' != $this->prov_mandante)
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
              $_SESSION['sc_session'][$this->Ini->sc_page]['causacion_sin_oc_mob']['Lookup_prov_mandante'][] = $rs->fields[0];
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
$sAutocompValue = (isset($aLookup[0][$unformatted_value_prov_mandante])) ? $aLookup[0][$unformatted_value_prov_mandante] : '';
$prov_mandante_look = (isset($aLookup[0][$unformatted_value_prov_mandante])) ? $aLookup[0][$unformatted_value_prov_mandante] : '';
?>
<select id="id_ac_prov_mandante" class="scFormObjectOdd sc-ui-autocomp-prov_mandante css_prov_mandante_obj sc-js-input"><?php if ('' != $unformatted_value_prov_mandante) { ?><option value="<?php echo $unformatted_value_prov_mandante ?>" selected><?php echo $sAutocompValue ?></option><?php } ?></select></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_prov_mandante_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_prov_mandante_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
   if (!isset($this->nm_new_label['cta_banc']))
   {
       $this->nm_new_label['cta_banc'] = "Productos Bancarios";
   }
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $cta_banc = $this->cta_banc;
   $sStyleHidden_cta_banc = '';
   if (isset($this->nmgp_cmp_hidden['cta_banc']) && $this->nmgp_cmp_hidden['cta_banc'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['cta_banc']);
       $sStyleHidden_cta_banc = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_cta_banc = 'display: none;';
   $sStyleReadInp_cta_banc = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['cta_banc']) && $this->nmgp_cmp_readonly['cta_banc'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['cta_banc']);
       $sStyleReadLab_cta_banc = '';
       $sStyleReadInp_cta_banc = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['cta_banc']) && $this->nmgp_cmp_hidden['cta_banc'] == 'off') { $sc_hidden_yes++; ?>
<input type=hidden name="cta_banc" value="<?php echo $this->form_encode_input($this->cta_banc) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_cta_banc_line" id="hidden_field_data_cta_banc" style="<?php echo $sStyleHidden_cta_banc; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_cta_banc_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_cta_banc_label" style=""><span id="id_label_cta_banc"><?php echo $this->nm_new_label['cta_banc']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["cta_banc"]) &&  $this->nmgp_cmp_readonly["cta_banc"] == "on") { 
 
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['causacion_sin_oc_mob']['Lookup_cta_banc']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['causacion_sin_oc_mob']['Lookup_cta_banc'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['causacion_sin_oc_mob']['Lookup_cta_banc']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['causacion_sin_oc_mob']['Lookup_cta_banc'] = array(); 
}
if ($this->proveedorid != "")
{ 
   $this->nm_clear_val("proveedorid");
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['causacion_sin_oc_mob']['Lookup_cta_banc']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['causacion_sin_oc_mob']['Lookup_cta_banc'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['causacion_sin_oc_mob']['Lookup_cta_banc']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['causacion_sin_oc_mob']['Lookup_cta_banc'] = array(); 
    }

   $old_value_fechacausacion = $this->fechacausacion;
   $old_value_fechacausacion_hora = $this->fechacausacion_hora;
   $old_value_fecha_limite = $this->fecha_limite;
   $old_value_proveedorid = $this->proveedorid;
   $old_value_fecha_facturap = $this->fecha_facturap;
   $old_value_cond_pago = $this->cond_pago;
   $old_value_dpp_porcentaje = $this->dpp_porcentaje;
   $old_value_por_dsctogeneral = $this->por_dsctogeneral;
   $old_value_prov_mandante = $this->prov_mandante;
   $old_value_anticipos_pendientes = $this->anticipos_pendientes;
   $old_value_anticipo = $this->anticipo;
   $old_value_rete_laboral = $this->rete_laboral;
   $old_value_cant_items = $this->cant_items;
   $old_value_retefuente = $this->retefuente;
   $old_value_reteiva = $this->reteiva;
   $old_value_reteica = $this->reteica;
   $old_value_valorbruto = $this->valorbruto;
   $old_value_descuento = $this->descuento;
   $old_value_base_calculo = $this->base_calculo;
   $old_value_iva = $this->iva;
   $old_value_imp_consumo = $this->imp_consumo;
   $old_value_sobretasa = $this->sobretasa;
   $old_value_dscto_condicionado = $this->dscto_condicionado;
   $old_value_total = $this->total;
   $old_value_total_debito = $this->total_debito;
   $old_value_total_credito = $this->total_credito;
   $old_value_ajuste_pos = $this->ajuste_pos;
   $old_value_ajuste_neg = $this->ajuste_neg;
   $old_value_virtual_art = $this->virtual_art;
   $old_value_exs = $this->exs;
   $old_value_virtual_valor = $this->virtual_valor;
   $old_value_virtual_dscto = $this->virtual_dscto;
   $old_value_virtual_fechav = $this->virtual_fechav;
   $old_value_flete = $this->flete;
   $old_value_flete_contra = $this->flete_contra;
   $old_value_identificaoc = $this->identificaoc;
   $old_value_seguro = $this->seguro;
   $old_value_dpp = $this->dpp;
   $old_value_state = $this->state;
   $old_value_acarreos = $this->acarreos;
   $old_value_id = $this->id;
   $old_value_estado = $this->estado;
   $old_value_saldo_credito = $this->saldo_credito;
   $old_value_ccostos = $this->ccostos;
   $old_value_pedido = $this->pedido;
   $this->nm_tira_formatacao();
   $this->nm_converte_datas(false);


   $unformatted_value_fechacausacion = $this->fechacausacion;
   $unformatted_value_fechacausacion_hora = $this->fechacausacion_hora;
   $unformatted_value_fecha_limite = $this->fecha_limite;
   $unformatted_value_proveedorid = $this->proveedorid;
   $unformatted_value_fecha_facturap = $this->fecha_facturap;
   $unformatted_value_cond_pago = $this->cond_pago;
   $unformatted_value_dpp_porcentaje = $this->dpp_porcentaje;
   $unformatted_value_por_dsctogeneral = $this->por_dsctogeneral;
   $unformatted_value_prov_mandante = $this->prov_mandante;
   $unformatted_value_anticipos_pendientes = $this->anticipos_pendientes;
   $unformatted_value_anticipo = $this->anticipo;
   $unformatted_value_rete_laboral = $this->rete_laboral;
   $unformatted_value_cant_items = $this->cant_items;
   $unformatted_value_retefuente = $this->retefuente;
   $unformatted_value_reteiva = $this->reteiva;
   $unformatted_value_reteica = $this->reteica;
   $unformatted_value_valorbruto = $this->valorbruto;
   $unformatted_value_descuento = $this->descuento;
   $unformatted_value_base_calculo = $this->base_calculo;
   $unformatted_value_iva = $this->iva;
   $unformatted_value_imp_consumo = $this->imp_consumo;
   $unformatted_value_sobretasa = $this->sobretasa;
   $unformatted_value_dscto_condicionado = $this->dscto_condicionado;
   $unformatted_value_total = $this->total;
   $unformatted_value_total_debito = $this->total_debito;
   $unformatted_value_total_credito = $this->total_credito;
   $unformatted_value_ajuste_pos = $this->ajuste_pos;
   $unformatted_value_ajuste_neg = $this->ajuste_neg;
   $unformatted_value_virtual_art = $this->virtual_art;
   $unformatted_value_exs = $this->exs;
   $unformatted_value_virtual_valor = $this->virtual_valor;
   $unformatted_value_virtual_dscto = $this->virtual_dscto;
   $unformatted_value_virtual_fechav = $this->virtual_fechav;
   $unformatted_value_flete = $this->flete;
   $unformatted_value_flete_contra = $this->flete_contra;
   $unformatted_value_identificaoc = $this->identificaoc;
   $unformatted_value_seguro = $this->seguro;
   $unformatted_value_dpp = $this->dpp;
   $unformatted_value_state = $this->state;
   $unformatted_value_acarreos = $this->acarreos;
   $unformatted_value_id = $this->id;
   $unformatted_value_estado = $this->estado;
   $unformatted_value_saldo_credito = $this->saldo_credito;
   $unformatted_value_ccostos = $this->ccostos;
   $unformatted_value_pedido = $this->pedido;

   $nm_comando = "SELECT id_cuenta, concat(nombre,' ',numero_cuenta)  FROM cuentas_bancarias  where banco = (select id from entidad_banco where trim(identificacion) =(select trim(identificacion) from  proveedores where idproveedores=$this->proveedorid) ) and tipo_cuenta >=3 ORDER BY numero_cuenta, nombre";

   $this->fechacausacion = $old_value_fechacausacion;
   $this->fechacausacion_hora = $old_value_fechacausacion_hora;
   $this->fecha_limite = $old_value_fecha_limite;
   $this->proveedorid = $old_value_proveedorid;
   $this->fecha_facturap = $old_value_fecha_facturap;
   $this->cond_pago = $old_value_cond_pago;
   $this->dpp_porcentaje = $old_value_dpp_porcentaje;
   $this->por_dsctogeneral = $old_value_por_dsctogeneral;
   $this->prov_mandante = $old_value_prov_mandante;
   $this->anticipos_pendientes = $old_value_anticipos_pendientes;
   $this->anticipo = $old_value_anticipo;
   $this->rete_laboral = $old_value_rete_laboral;
   $this->cant_items = $old_value_cant_items;
   $this->retefuente = $old_value_retefuente;
   $this->reteiva = $old_value_reteiva;
   $this->reteica = $old_value_reteica;
   $this->valorbruto = $old_value_valorbruto;
   $this->descuento = $old_value_descuento;
   $this->base_calculo = $old_value_base_calculo;
   $this->iva = $old_value_iva;
   $this->imp_consumo = $old_value_imp_consumo;
   $this->sobretasa = $old_value_sobretasa;
   $this->dscto_condicionado = $old_value_dscto_condicionado;
   $this->total = $old_value_total;
   $this->total_debito = $old_value_total_debito;
   $this->total_credito = $old_value_total_credito;
   $this->ajuste_pos = $old_value_ajuste_pos;
   $this->ajuste_neg = $old_value_ajuste_neg;
   $this->virtual_art = $old_value_virtual_art;
   $this->exs = $old_value_exs;
   $this->virtual_valor = $old_value_virtual_valor;
   $this->virtual_dscto = $old_value_virtual_dscto;
   $this->virtual_fechav = $old_value_virtual_fechav;
   $this->flete = $old_value_flete;
   $this->flete_contra = $old_value_flete_contra;
   $this->identificaoc = $old_value_identificaoc;
   $this->seguro = $old_value_seguro;
   $this->dpp = $old_value_dpp;
   $this->state = $old_value_state;
   $this->acarreos = $old_value_acarreos;
   $this->id = $old_value_id;
   $this->estado = $old_value_estado;
   $this->saldo_credito = $old_value_saldo_credito;
   $this->ccostos = $old_value_ccostos;
   $this->pedido = $old_value_pedido;

   $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_comando;
   $_SESSION['scriptcase']['sc_sql_ult_conexao'] = '';
   if ($nm_comando != "" && $rs = $this->Db->Execute($nm_comando))
   {
       while (!$rs->EOF) 
       { 
              $nmgp_def_dados .= $rs->fields[1] . "?#?" ; 
              $nmgp_def_dados .= $rs->fields[0] . "?#?N?@?" ; 
              $_SESSION['sc_session'][$this->Ini->sc_page]['causacion_sin_oc_mob']['Lookup_cta_banc'][] = $rs->fields[0];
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
   $cta_banc_look = ""; 
   $todox = str_replace("?#?@?#?", "?#?@ ?#?", trim($nmgp_def_dados)) ; 
   $todo  = explode("?@?", $todox) ; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->cta_banc_1))
          {
              foreach ($this->cta_banc_1 as $tmp_cta_banc)
              {
                  if (trim($tmp_cta_banc) === trim($cadaselect[1])) { $cta_banc_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->cta_banc) === trim($cadaselect[1])) { $cta_banc_look .= $cadaselect[0]; } 
          $x++; 
   }

?>
<input type="hidden" name="cta_banc" value="<?php echo $this->form_encode_input($cta_banc) . "\">" . $cta_banc_look . ""; ?>
<?php } else { ?>
<?php
   $todo = $this->Form_lookup_cta_banc();
   $x = 0 ; 
   $cta_banc_look = ""; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->cta_banc_1))
          {
              foreach ($this->cta_banc_1 as $tmp_cta_banc)
              {
                  if (trim($tmp_cta_banc) === trim($cadaselect[1])) { $cta_banc_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->cta_banc) === trim($cadaselect[1])) { $cta_banc_look .= $cadaselect[0]; } 
          $x++; 
   }
          if (empty($cta_banc_look))
          {
              $cta_banc_look = $this->cta_banc;
          }
   $x = 0; 
   echo "<span id=\"id_read_on_cta_banc\" class=\"css_cta_banc_line\" style=\"" .  $sStyleReadLab_cta_banc . "\">" . $this->form_format_readonly("cta_banc", $this->form_encode_input($cta_banc_look)) . "</span><span id=\"id_read_off_cta_banc\" class=\"css_read_off_cta_banc" . $this->classes_100perc_fields['span_input'] . "\" style=\"white-space: nowrap; " . $sStyleReadInp_cta_banc . "\">";
   echo " <span id=\"idAjaxSelect_cta_banc\" class=\"" . $this->classes_100perc_fields['span_select'] . "\"><select class=\"sc-js-input scFormObjectOdd css_cta_banc_obj" . $this->classes_100perc_fields['input'] . "\" style=\"\" id=\"id_sc_field_cta_banc\" name=\"cta_banc\" size=\"1\" alt=\"{type: 'select', enterTab: true}\">" ; 
   echo "\r" ; 
   $_SESSION['sc_session'][$this->Ini->sc_page]['causacion_sin_oc_mob']['Lookup_cta_banc'][] = ''; 
   echo "  <option value=\"\">" . str_replace("<", "&lt;"," ") . "</option>" ; 
   while (!empty($todo[$x]) && !$nm_nao_carga) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          echo "  <option value=\"$cadaselect[1]\"" ; 
          if (trim($this->cta_banc) === trim($cadaselect[1])) 
          {
              echo " selected" ; 
          }
          if (strtoupper($cadaselect[2]) == "S") 
          {
              if (empty($this->cta_banc)) 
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
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_cta_banc_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_cta_banc_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['anticipos_pendientes']))
    {
        $this->nm_new_label['anticipos_pendientes'] = "Anticipos ";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $anticipos_pendientes = $this->anticipos_pendientes;
   $sStyleHidden_anticipos_pendientes = '';
   if (isset($this->nmgp_cmp_hidden['anticipos_pendientes']) && $this->nmgp_cmp_hidden['anticipos_pendientes'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['anticipos_pendientes']);
       $sStyleHidden_anticipos_pendientes = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_anticipos_pendientes = 'display: none;';
   $sStyleReadInp_anticipos_pendientes = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['anticipos_pendientes']) && $this->nmgp_cmp_readonly['anticipos_pendientes'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['anticipos_pendientes']);
       $sStyleReadLab_anticipos_pendientes = '';
       $sStyleReadInp_anticipos_pendientes = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['anticipos_pendientes']) && $this->nmgp_cmp_hidden['anticipos_pendientes'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="anticipos_pendientes" value="<?php echo $this->form_encode_input($anticipos_pendientes) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_anticipos_pendientes_line" id="hidden_field_data_anticipos_pendientes" style="<?php echo $sStyleHidden_anticipos_pendientes; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_anticipos_pendientes_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_anticipos_pendientes_label" style=""><span id="id_label_anticipos_pendientes"><?php echo $this->nm_new_label['anticipos_pendientes']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["anticipos_pendientes"]) &&  $this->nmgp_cmp_readonly["anticipos_pendientes"] == "on") { 

 ?>
<input type="hidden" name="anticipos_pendientes" value="<?php echo $this->form_encode_input($anticipos_pendientes) . "\">" . $anticipos_pendientes . ""; ?>
<?php } else { ?>
<span id="id_read_on_anticipos_pendientes" class="sc-ui-readonly-anticipos_pendientes css_anticipos_pendientes_line" style="<?php echo $sStyleReadLab_anticipos_pendientes; ?>"><?php echo $this->form_format_readonly("anticipos_pendientes", $this->form_encode_input($this->anticipos_pendientes)); ?></span><span id="id_read_off_anticipos_pendientes" class="css_read_off_anticipos_pendientes<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_anticipos_pendientes; ?>">
 <input class="sc-js-input scFormObjectOdd css_anticipos_pendientes_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_anticipos_pendientes" type=text name="anticipos_pendientes" value="<?php echo $this->form_encode_input($anticipos_pendientes) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=20"; } ?> alt="{datatype: 'decimal', maxLength: 20, precision: 2, decimalSep: '<?php echo str_replace("'", "\'", $this->field_config['anticipos_pendientes']['symbol_dec']); ?>', thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['anticipos_pendientes']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['anticipos_pendientes']['symbol_fmt']; ?>, manualDecimals: false, allowNegative: false, onlyNegative: false, negativePos: <?php echo (4 == $this->field_config['anticipos_pendientes']['format_neg'] ? "'suffix'" : "'prefix'") ?>, alignment: 'left', enterTab: true, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_anticipos_pendientes_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_anticipos_pendientes_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['anticipo']))
    {
        $this->nm_new_label['anticipo'] = "Anticipos Autorizados";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $anticipo = $this->anticipo;
   $sStyleHidden_anticipo = '';
   if (isset($this->nmgp_cmp_hidden['anticipo']) && $this->nmgp_cmp_hidden['anticipo'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['anticipo']);
       $sStyleHidden_anticipo = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_anticipo = 'display: none;';
   $sStyleReadInp_anticipo = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['anticipo']) && $this->nmgp_cmp_readonly['anticipo'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['anticipo']);
       $sStyleReadLab_anticipo = '';
       $sStyleReadInp_anticipo = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['anticipo']) && $this->nmgp_cmp_hidden['anticipo'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="anticipo" value="<?php echo $this->form_encode_input($anticipo) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_anticipo_line" id="hidden_field_data_anticipo" style="<?php echo $sStyleHidden_anticipo; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_anticipo_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_anticipo_label" style=""><span id="id_label_anticipo"><?php echo $this->nm_new_label['anticipo']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["anticipo"]) &&  $this->nmgp_cmp_readonly["anticipo"] == "on") { 

 ?>
<input type="hidden" name="anticipo" value="<?php echo $this->form_encode_input($anticipo) . "\">" . $anticipo . ""; ?>
<?php } else { ?>
<span id="id_read_on_anticipo" class="sc-ui-readonly-anticipo css_anticipo_line" style="<?php echo $sStyleReadLab_anticipo; ?>"><?php echo $this->form_format_readonly("anticipo", $this->form_encode_input($this->anticipo)); ?></span><span id="id_read_off_anticipo" class="css_read_off_anticipo<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_anticipo; ?>">
 <input class="sc-js-input scFormObjectOdd css_anticipo_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_anticipo" type=text name="anticipo" value="<?php echo $this->form_encode_input($anticipo) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=20"; } ?> alt="{datatype: 'currency', currencySymbol: '<?php echo $this->field_config['anticipo']['symbol_mon']; ?>', currencyPosition: '<?php echo ((1 == $this->field_config['anticipo']['format_pos'] || 3 == $this->field_config['anticipo']['format_pos']) ? 'left' : 'right'); ?>', maxLength: 20, precision: 2, decimalSep: '<?php echo str_replace("'", "\'", $this->field_config['anticipo']['symbol_dec']); ?>', thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['anticipo']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['anticipo']['symbol_fmt']; ?>, manualDecimals: true, allowNegative: false, onlyNegative: false, negativePos: <?php echo (4 == $this->field_config['anticipo']['format_neg'] ? "'suffix'" : "'prefix'") ?>, alignment: 'left', enterTab: true, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_anticipo_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_anticipo_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['rete_laboral']))
    {
        $this->nm_new_label['rete_laboral'] = "Rete Laboral";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $rete_laboral = $this->rete_laboral;
   $sStyleHidden_rete_laboral = '';
   if (isset($this->nmgp_cmp_hidden['rete_laboral']) && $this->nmgp_cmp_hidden['rete_laboral'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['rete_laboral']);
       $sStyleHidden_rete_laboral = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_rete_laboral = 'display: none;';
   $sStyleReadInp_rete_laboral = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['rete_laboral']) && $this->nmgp_cmp_readonly['rete_laboral'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['rete_laboral']);
       $sStyleReadLab_rete_laboral = '';
       $sStyleReadInp_rete_laboral = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['rete_laboral']) && $this->nmgp_cmp_hidden['rete_laboral'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="rete_laboral" value="<?php echo $this->form_encode_input($rete_laboral) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_rete_laboral_line" id="hidden_field_data_rete_laboral" style="<?php echo $sStyleHidden_rete_laboral; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_rete_laboral_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_rete_laboral_label" style=""><span id="id_label_rete_laboral"><?php echo $this->nm_new_label['rete_laboral']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["rete_laboral"]) &&  $this->nmgp_cmp_readonly["rete_laboral"] == "on") { 

 ?>
<input type="hidden" name="rete_laboral" value="<?php echo $this->form_encode_input($rete_laboral) . "\">" . $rete_laboral . ""; ?>
<?php } else { ?>
<span id="id_read_on_rete_laboral" class="sc-ui-readonly-rete_laboral css_rete_laboral_line" style="<?php echo $sStyleReadLab_rete_laboral; ?>"><?php echo $this->form_format_readonly("rete_laboral", $this->form_encode_input($this->rete_laboral)); ?></span><span id="id_read_off_rete_laboral" class="css_read_off_rete_laboral<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_rete_laboral; ?>">
 <input class="sc-js-input scFormObjectOdd css_rete_laboral_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_rete_laboral" type=text name="rete_laboral" value="<?php echo $this->form_encode_input($rete_laboral) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=13"; } ?> alt="{datatype: 'decimal', maxLength: 13, precision: 2, decimalSep: '<?php echo str_replace("'", "\'", $this->field_config['rete_laboral']['symbol_dec']); ?>', thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['rete_laboral']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['rete_laboral']['symbol_fmt']; ?>, manualDecimals: true, allowNegative: false, onlyNegative: false, negativePos: <?php echo (4 == $this->field_config['rete_laboral']['format_neg'] ? "'suffix'" : "'prefix'") ?>, alignment: 'left', enterTab: true, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_rete_laboral_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_rete_laboral_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['iva_costo']))
    {
        $this->nm_new_label['iva_costo'] = "¿Incluir IVA en costo del producto?";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $iva_costo = $this->iva_costo;
   $sStyleHidden_iva_costo = '';
   if (isset($this->nmgp_cmp_hidden['iva_costo']) && $this->nmgp_cmp_hidden['iva_costo'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['iva_costo']);
       $sStyleHidden_iva_costo = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_iva_costo = 'display: none;';
   $sStyleReadInp_iva_costo = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['iva_costo']) && $this->nmgp_cmp_readonly['iva_costo'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['iva_costo']);
       $sStyleReadLab_iva_costo = '';
       $sStyleReadInp_iva_costo = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['iva_costo']) && $this->nmgp_cmp_hidden['iva_costo'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="iva_costo" value="<?php echo $this->form_encode_input($iva_costo) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_iva_costo_line" id="hidden_field_data_iva_costo" style="<?php echo $sStyleHidden_iva_costo; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_iva_costo_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_iva_costo_label" style=""><span id="id_label_iva_costo"><?php echo $this->nm_new_label['iva_costo']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["iva_costo"]) &&  $this->nmgp_cmp_readonly["iva_costo"] == "on") { 

 if ("1" == $this->iva_costo) { $iva_costo_look = "SI";} 
 if ("0" == $this->iva_costo) { $iva_costo_look = "NO";} 
?>
<input type="hidden" name="iva_costo" value="<?php echo $this->form_encode_input($iva_costo) . "\">" . $iva_costo_look . ""; ?>
<?php } else { ?>

<?php

 if ("1" == $this->iva_costo) { $iva_costo_look = "SI";} 
 if ("0" == $this->iva_costo) { $iva_costo_look = "NO";} 
?>
<span id="id_read_on_iva_costo"  class="css_iva_costo_line" style="<?php echo $sStyleReadLab_iva_costo; ?>"><?php echo $this->form_format_readonly("iva_costo", $this->form_encode_input($iva_costo_look)); ?></span><span id="id_read_off_iva_costo" class="css_read_off_iva_costo css_iva_costo_line" style="<?php echo $sStyleReadInp_iva_costo; ?>"><div id="idAjaxRadio_iva_costo" style="display: inline-block"  class="css_iva_costo_line">
<TABLE cellspacing=0 cellpadding=0 border=0><TR>
  <TD class="scFormDataFontOdd css_iva_costo_line"> <div class="sc radio">
<?php $tempOptionId = "id-opt-iva_costo" . $sc_seq_vert . "-1"; ?>
    <input id="<?php echo $tempOptionId ?>"  class="sc-ui-radio-iva_costo sc-ui-radio-iva_costo sc-js-input" type=radio name="iva_costo" value="1"
 alt="{type: 'radio', enterTab: true}"<?php $_SESSION['sc_session'][$this->Ini->sc_page]['causacion_sin_oc_mob']['Lookup_iva_costo'][] = '1'; ?>
<?php  if ("1" == $this->iva_costo)  { echo " checked" ;} ?>  onClick="" ><span></span>
<label for="<?php echo $tempOptionId ?>">SI</label> </div>
</TD>
  <TD class="scFormDataFontOdd css_iva_costo_line"> <div class="sc radio">
<?php $tempOptionId = "id-opt-iva_costo" . $sc_seq_vert . "-2"; ?>
    <input id="<?php echo $tempOptionId ?>"  class="sc-ui-radio-iva_costo sc-ui-radio-iva_costo sc-js-input" type=radio name="iva_costo" value="0"
 alt="{type: 'radio', enterTab: true}"<?php $_SESSION['sc_session'][$this->Ini->sc_page]['causacion_sin_oc_mob']['Lookup_iva_costo'][] = '0'; ?>
<?php  if ("0" == $this->iva_costo)  { echo " checked" ;} ?><?php  if (empty($this->iva_costo)) { echo " checked" ;} ?>  onClick="" ><span></span>
<label for="<?php echo $tempOptionId ?>">NO</label> </div>
</TD>
</TR></TABLE>
</div>
</span><?php  }?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_iva_costo_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_iva_costo_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 






<?php $sStyleHidden_iva_costo_dumb = ('' == $sStyleHidden_iva_costo) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_iva_costo_dumb" style="<?php echo $sStyleHidden_iva_costo_dumb; ?>"></TD>
   </tr>
<?php $sc_hidden_no = 1; ?>
</TABLE></div><!-- bloco_f -->
   </td>
   </tr></table>
   <a name="bloco_2"></a>
   <table width="100%" height="100%" cellpadding="0" cellspacing=0><tr valign="top"><td width="100%" height="">
<div id="div_hidden_bloco_2"><!-- bloco_c -->
<TABLE align="center" id="hidden_bloco_2" class="scFormTable<?php echo $this->classes_100perc_fields['table'] ?>" width="100%" style="height: 100%; border-style: none;">   <tr>


    <TD colspan="1" height="20" class="scFormBlock">
     <TABLE style="padding: 0px; spacing: 0px; border-width: 0px;" width="100%" height="100%">
      <TR>
       <TD align="" valign="" class="scFormBlockFont"><?php if ('' != $this->Ini->Block_img_exp && '' != $this->Ini->Block_img_col && !$this->Ini->Export_img_zip) { echo "<table style=\"border-collapse: collapse; height: 100%; width: 100%\"><tr><td style=\"vertical-align: middle; border-width: 0px; padding: 0px 2px 0px 0px\"><img id=\"SC_blk_pdf2\" src=\"" . $this->Ini->path_icones . "/" . $this->Ini->Block_img_col . "\" style=\"border: 0px; float: left\" class=\"sc-ui-block-control\"></td><td style=\"border-width: 0px; padding: 0px; width: 100%;\" class=\"scFormBlockAlign\">"; } ?>VALORES FINALES<?php if ('' != $this->Ini->Block_img_exp && '' != $this->Ini->Block_img_col && !$this->Ini->Export_img_zip) { echo "</td></tr></table>"; } ?></TD>
       
      </TR>
     </TABLE>
    </TD>




   </tr>
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['cant_items']))
    {
        $this->nm_new_label['cant_items'] = "Cant Items";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $cant_items = $this->cant_items;
   $sStyleHidden_cant_items = '';
   if (isset($this->nmgp_cmp_hidden['cant_items']) && $this->nmgp_cmp_hidden['cant_items'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['cant_items']);
       $sStyleHidden_cant_items = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_cant_items = 'display: none;';
   $sStyleReadInp_cant_items = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['cant_items']) && $this->nmgp_cmp_readonly['cant_items'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['cant_items']);
       $sStyleReadLab_cant_items = '';
       $sStyleReadInp_cant_items = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['cant_items']) && $this->nmgp_cmp_hidden['cant_items'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="cant_items" value="<?php echo $this->form_encode_input($cant_items) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_cant_items_line" id="hidden_field_data_cant_items" style="<?php echo $sStyleHidden_cant_items; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_cant_items_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_cant_items_label" style=""><span id="id_label_cant_items"><?php echo $this->nm_new_label['cant_items']; ?></span></span><br><input type="hidden" name="cant_items" value="<?php echo $this->form_encode_input($cant_items); ?>"><span id="id_ajax_label_cant_items"><?php echo nl2br($cant_items); ?></span>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_cant_items_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_cant_items_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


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

    <TD class="scFormDataOdd css_retefuente_line" id="hidden_field_data_retefuente" style="<?php echo $sStyleHidden_retefuente; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_retefuente_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_retefuente_label" style=""><span id="id_label_retefuente"><?php echo $this->nm_new_label['retefuente']; ?></span></span><br><input type="hidden" name="retefuente" value="<?php echo $this->form_encode_input($retefuente); ?>"><span id="id_ajax_label_retefuente"><?php echo nl2br($retefuente); ?></span>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_retefuente_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_retefuente_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['reteiva']))
    {
        $this->nm_new_label['reteiva'] = "Reteiva";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $reteiva = $this->reteiva;
   $sStyleHidden_reteiva = '';
   if (isset($this->nmgp_cmp_hidden['reteiva']) && $this->nmgp_cmp_hidden['reteiva'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['reteiva']);
       $sStyleHidden_reteiva = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_reteiva = 'display: none;';
   $sStyleReadInp_reteiva = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['reteiva']) && $this->nmgp_cmp_readonly['reteiva'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['reteiva']);
       $sStyleReadLab_reteiva = '';
       $sStyleReadInp_reteiva = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['reteiva']) && $this->nmgp_cmp_hidden['reteiva'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="reteiva" value="<?php echo $this->form_encode_input($reteiva) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_reteiva_line" id="hidden_field_data_reteiva" style="<?php echo $sStyleHidden_reteiva; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_reteiva_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_reteiva_label" style=""><span id="id_label_reteiva"><?php echo $this->nm_new_label['reteiva']; ?></span></span><br><input type="hidden" name="reteiva" value="<?php echo $this->form_encode_input($reteiva); ?>"><span id="id_ajax_label_reteiva"><?php echo nl2br($reteiva); ?></span>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_reteiva_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_reteiva_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['reteica']))
    {
        $this->nm_new_label['reteica'] = "Reteica";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $reteica = $this->reteica;
   $sStyleHidden_reteica = '';
   if (isset($this->nmgp_cmp_hidden['reteica']) && $this->nmgp_cmp_hidden['reteica'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['reteica']);
       $sStyleHidden_reteica = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_reteica = 'display: none;';
   $sStyleReadInp_reteica = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['reteica']) && $this->nmgp_cmp_readonly['reteica'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['reteica']);
       $sStyleReadLab_reteica = '';
       $sStyleReadInp_reteica = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['reteica']) && $this->nmgp_cmp_hidden['reteica'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="reteica" value="<?php echo $this->form_encode_input($reteica) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_reteica_line" id="hidden_field_data_reteica" style="<?php echo $sStyleHidden_reteica; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_reteica_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_reteica_label" style=""><span id="id_label_reteica"><?php echo $this->nm_new_label['reteica']; ?></span></span><br><input type="hidden" name="reteica" value="<?php echo $this->form_encode_input($reteica); ?>"><span id="id_ajax_label_reteica"><?php echo nl2br($reteica); ?></span>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_reteica_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_reteica_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['valorbruto']))
    {
        $this->nm_new_label['valorbruto'] = "Valor Bruto";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $valorbruto = $this->valorbruto;
   $sStyleHidden_valorbruto = '';
   if (isset($this->nmgp_cmp_hidden['valorbruto']) && $this->nmgp_cmp_hidden['valorbruto'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['valorbruto']);
       $sStyleHidden_valorbruto = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_valorbruto = 'display: none;';
   $sStyleReadInp_valorbruto = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['valorbruto']) && $this->nmgp_cmp_readonly['valorbruto'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['valorbruto']);
       $sStyleReadLab_valorbruto = '';
       $sStyleReadInp_valorbruto = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['valorbruto']) && $this->nmgp_cmp_hidden['valorbruto'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="valorbruto" value="<?php echo $this->form_encode_input($valorbruto) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_valorbruto_line" id="hidden_field_data_valorbruto" style="<?php echo $sStyleHidden_valorbruto; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_valorbruto_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_valorbruto_label" style=""><span id="id_label_valorbruto"><?php echo $this->nm_new_label['valorbruto']; ?></span></span><br><input type="hidden" name="valorbruto" value="<?php echo $this->form_encode_input($valorbruto); ?>"><span id="id_ajax_label_valorbruto"><?php echo nl2br($valorbruto); ?></span>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_valorbruto_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_valorbruto_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['descuento']))
    {
        $this->nm_new_label['descuento'] = "Descuento";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $descuento = $this->descuento;
   $sStyleHidden_descuento = '';
   if (isset($this->nmgp_cmp_hidden['descuento']) && $this->nmgp_cmp_hidden['descuento'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['descuento']);
       $sStyleHidden_descuento = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_descuento = 'display: none;';
   $sStyleReadInp_descuento = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['descuento']) && $this->nmgp_cmp_readonly['descuento'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['descuento']);
       $sStyleReadLab_descuento = '';
       $sStyleReadInp_descuento = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['descuento']) && $this->nmgp_cmp_hidden['descuento'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="descuento" value="<?php echo $this->form_encode_input($descuento) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_descuento_line" id="hidden_field_data_descuento" style="<?php echo $sStyleHidden_descuento; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_descuento_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_descuento_label" style=""><span id="id_label_descuento"><?php echo $this->nm_new_label['descuento']; ?></span></span><br><input type="hidden" name="descuento" value="<?php echo $this->form_encode_input($descuento); ?>"><span id="id_ajax_label_descuento"><?php echo nl2br($descuento); ?></span>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_descuento_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_descuento_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['base_calculo']))
    {
        $this->nm_new_label['base_calculo'] = "Base Calculo";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $base_calculo = $this->base_calculo;
   $sStyleHidden_base_calculo = '';
   if (isset($this->nmgp_cmp_hidden['base_calculo']) && $this->nmgp_cmp_hidden['base_calculo'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['base_calculo']);
       $sStyleHidden_base_calculo = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_base_calculo = 'display: none;';
   $sStyleReadInp_base_calculo = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['base_calculo']) && $this->nmgp_cmp_readonly['base_calculo'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['base_calculo']);
       $sStyleReadLab_base_calculo = '';
       $sStyleReadInp_base_calculo = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['base_calculo']) && $this->nmgp_cmp_hidden['base_calculo'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="base_calculo" value="<?php echo $this->form_encode_input($base_calculo) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_base_calculo_line" id="hidden_field_data_base_calculo" style="<?php echo $sStyleHidden_base_calculo; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_base_calculo_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_base_calculo_label" style=""><span id="id_label_base_calculo"><?php echo $this->nm_new_label['base_calculo']; ?></span></span><br><input type="hidden" name="base_calculo" value="<?php echo $this->form_encode_input($base_calculo); ?>"><span id="id_ajax_label_base_calculo"><?php echo nl2br($base_calculo); ?></span>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_base_calculo_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_base_calculo_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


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

    <TD class="scFormDataOdd css_iva_line" id="hidden_field_data_iva" style="<?php echo $sStyleHidden_iva; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_iva_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_iva_label" style=""><span id="id_label_iva"><?php echo $this->nm_new_label['iva']; ?></span></span><br><input type="hidden" name="iva" value="<?php echo $this->form_encode_input($iva); ?>"><span id="id_ajax_label_iva"><?php echo nl2br($iva); ?></span>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_iva_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_iva_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['imp_consumo']))
    {
        $this->nm_new_label['imp_consumo'] = "INC";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $imp_consumo = $this->imp_consumo;
   $sStyleHidden_imp_consumo = '';
   if (isset($this->nmgp_cmp_hidden['imp_consumo']) && $this->nmgp_cmp_hidden['imp_consumo'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['imp_consumo']);
       $sStyleHidden_imp_consumo = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_imp_consumo = 'display: none;';
   $sStyleReadInp_imp_consumo = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['imp_consumo']) && $this->nmgp_cmp_readonly['imp_consumo'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['imp_consumo']);
       $sStyleReadLab_imp_consumo = '';
       $sStyleReadInp_imp_consumo = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['imp_consumo']) && $this->nmgp_cmp_hidden['imp_consumo'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="imp_consumo" value="<?php echo $this->form_encode_input($imp_consumo) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_imp_consumo_line" id="hidden_field_data_imp_consumo" style="<?php echo $sStyleHidden_imp_consumo; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_imp_consumo_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_imp_consumo_label" style=""><span id="id_label_imp_consumo"><?php echo $this->nm_new_label['imp_consumo']; ?></span></span><br><input type="hidden" name="imp_consumo" value="<?php echo $this->form_encode_input($imp_consumo); ?>"><span id="id_ajax_label_imp_consumo"><?php echo nl2br($imp_consumo); ?></span>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_imp_consumo_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_imp_consumo_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['sobretasa']))
    {
        $this->nm_new_label['sobretasa'] = "Otros IMP.";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $sobretasa = $this->sobretasa;
   $sStyleHidden_sobretasa = '';
   if (isset($this->nmgp_cmp_hidden['sobretasa']) && $this->nmgp_cmp_hidden['sobretasa'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['sobretasa']);
       $sStyleHidden_sobretasa = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_sobretasa = 'display: none;';
   $sStyleReadInp_sobretasa = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['sobretasa']) && $this->nmgp_cmp_readonly['sobretasa'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['sobretasa']);
       $sStyleReadLab_sobretasa = '';
       $sStyleReadInp_sobretasa = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['sobretasa']) && $this->nmgp_cmp_hidden['sobretasa'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="sobretasa" value="<?php echo $this->form_encode_input($sobretasa) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_sobretasa_line" id="hidden_field_data_sobretasa" style="<?php echo $sStyleHidden_sobretasa; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_sobretasa_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_sobretasa_label" style=""><span id="id_label_sobretasa"><?php echo $this->nm_new_label['sobretasa']; ?></span></span><br><input type="hidden" name="sobretasa" value="<?php echo $this->form_encode_input($sobretasa); ?>"><span id="id_ajax_label_sobretasa"><?php echo nl2br($sobretasa); ?></span>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_sobretasa_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_sobretasa_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['dscto_condicionado']))
    {
        $this->nm_new_label['dscto_condicionado'] = "Otros Descuentos";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $dscto_condicionado = $this->dscto_condicionado;
   $sStyleHidden_dscto_condicionado = '';
   if (isset($this->nmgp_cmp_hidden['dscto_condicionado']) && $this->nmgp_cmp_hidden['dscto_condicionado'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['dscto_condicionado']);
       $sStyleHidden_dscto_condicionado = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_dscto_condicionado = 'display: none;';
   $sStyleReadInp_dscto_condicionado = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['dscto_condicionado']) && $this->nmgp_cmp_readonly['dscto_condicionado'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['dscto_condicionado']);
       $sStyleReadLab_dscto_condicionado = '';
       $sStyleReadInp_dscto_condicionado = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['dscto_condicionado']) && $this->nmgp_cmp_hidden['dscto_condicionado'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="dscto_condicionado" value="<?php echo $this->form_encode_input($dscto_condicionado) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_dscto_condicionado_line" id="hidden_field_data_dscto_condicionado" style="<?php echo $sStyleHidden_dscto_condicionado; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_dscto_condicionado_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_dscto_condicionado_label" style=""><span id="id_label_dscto_condicionado"><?php echo $this->nm_new_label['dscto_condicionado']; ?></span></span><br><input type="hidden" name="dscto_condicionado" value="<?php echo $this->form_encode_input($dscto_condicionado); ?>"><span id="id_ajax_label_dscto_condicionado"><?php echo nl2br($dscto_condicionado); ?></span>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_dscto_condicionado_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_dscto_condicionado_text"></span></td></tr></table></td></tr></table> </TD>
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






<?php $sStyleHidden_total_dumb = ('' == $sStyleHidden_total) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_total_dumb" style="<?php echo $sStyleHidden_total_dumb; ?>"></TD>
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
    if (!isset($this->nm_new_label['letras']))
    {
        $this->nm_new_label['letras'] = "Son:";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $letras = $this->letras;
   $sStyleHidden_letras = '';
   if (isset($this->nmgp_cmp_hidden['letras']) && $this->nmgp_cmp_hidden['letras'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['letras']);
       $sStyleHidden_letras = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_letras = 'display: none;';
   $sStyleReadInp_letras = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['letras']) && $this->nmgp_cmp_readonly['letras'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['letras']);
       $sStyleReadLab_letras = '';
       $sStyleReadInp_letras = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['letras']) && $this->nmgp_cmp_hidden['letras'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="letras" value="<?php echo $this->form_encode_input($letras) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_letras_line" id="hidden_field_data_letras" style="<?php echo $sStyleHidden_letras; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_letras_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_letras_label" style=""><span id="id_label_letras"><?php echo $this->nm_new_label['letras']; ?></span></span><br><input type="hidden" name="letras" value="<?php echo $this->form_encode_input($letras); ?>"><span id="id_ajax_label_letras"><?php echo nl2br($letras); ?></span>

<?php
$letras_val = str_replace('<br />', '__SC_BREAK_LINE__', nl2br($letras));

?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_letras_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_letras_text"></span></td></tr></table></td></tr></table> </TD>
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
    if (!isset($this->nm_new_label['detalle_contables']))
    {
        $this->nm_new_label['detalle_contables'] = "";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $detalle_contables = $this->detalle_contables;
   $sStyleHidden_detalle_contables = '';
   if (isset($this->nmgp_cmp_hidden['detalle_contables']) && $this->nmgp_cmp_hidden['detalle_contables'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['detalle_contables']);
       $sStyleHidden_detalle_contables = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_detalle_contables = 'display: none;';
   $sStyleReadInp_detalle_contables = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['detalle_contables']) && $this->nmgp_cmp_readonly['detalle_contables'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['detalle_contables']);
       $sStyleReadLab_detalle_contables = '';
       $sStyleReadInp_detalle_contables = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['detalle_contables']) && $this->nmgp_cmp_hidden['detalle_contables'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="detalle_contables" value="<?php echo $this->form_encode_input($detalle_contables) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_detalle_contables_line" id="hidden_field_data_detalle_contables" style="<?php echo $sStyleHidden_detalle_contables; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_detalle_contables_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_detalle_contables_label" style=""><span id="id_label_detalle_contables"><?php echo $this->nm_new_label['detalle_contables']; ?></span></span><br><span id="id_read_on_detalle_contables css_detalle_contables_line" style="<?php echo $sStyleReadLab_detalle_contables; ?>"><?php echo $fieldContent; ?></span><span id="id_read_off_detalle_contables" class="css_read_off_detalle_contables" style="<?php echo $sStyleReadInp_detalle_contables; ?>">&nbsp;<a class="scFormLinkOdd" href="javascript:nm_gp_submit('<?php echo $this->Ini->link_grid_asientos_detalles_formularios_cons . "', '$this->nm_location', 'maestro_asi*scin" . $this->nmgp_dados_form['id'] . "*scoutformulario_asi*scin1*scoutNMSC_inicial*scininicio*scoutNMSC_paginacao*scinFULL*scoutNMSC_nav*scinN*scout', 'inicio', '_blank', '0', '0', 'grid_asientos_detalles_formularios')\">"  ; ?><?php echo $detalle_contables?></a></span><input type="hidden" name="detalle_contables" value="<?php echo $this->form_encode_input($detalle_contables); ?>">
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_detalle_contables_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_detalle_contables_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['ajuste_auto']))
    {
        $this->nm_new_label['ajuste_auto'] = "Ajuste Automatico";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $ajuste_auto = $this->ajuste_auto;
   $sStyleHidden_ajuste_auto = '';
   if (isset($this->nmgp_cmp_hidden['ajuste_auto']) && $this->nmgp_cmp_hidden['ajuste_auto'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['ajuste_auto']);
       $sStyleHidden_ajuste_auto = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_ajuste_auto = 'display: none;';
   $sStyleReadInp_ajuste_auto = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['ajuste_auto']) && $this->nmgp_cmp_readonly['ajuste_auto'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['ajuste_auto']);
       $sStyleReadLab_ajuste_auto = '';
       $sStyleReadInp_ajuste_auto = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['ajuste_auto']) && $this->nmgp_cmp_hidden['ajuste_auto'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="ajuste_auto" value="<?php echo $this->form_encode_input($ajuste_auto) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_ajuste_auto_line" id="hidden_field_data_ajuste_auto" style="<?php echo $sStyleHidden_ajuste_auto; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_ajuste_auto_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_ajuste_auto_label" style=""><span id="id_label_ajuste_auto"><?php echo $this->nm_new_label['ajuste_auto']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["ajuste_auto"]) &&  $this->nmgp_cmp_readonly["ajuste_auto"] == "on") { 

 if ("0" == $this->ajuste_auto) { $ajuste_auto_look = "SI";} 
 if ("1" == $this->ajuste_auto) { $ajuste_auto_look = "NO";} 
?>
<input type="hidden" name="ajuste_auto" value="<?php echo $this->form_encode_input($ajuste_auto) . "\">" . $ajuste_auto_look . ""; ?>
<?php } else { ?>

<?php

 if ("0" == $this->ajuste_auto) { $ajuste_auto_look = "SI";} 
 if ("1" == $this->ajuste_auto) { $ajuste_auto_look = "NO";} 
?>
<span id="id_read_on_ajuste_auto"  class="css_ajuste_auto_line" style="<?php echo $sStyleReadLab_ajuste_auto; ?>"><?php echo $this->form_format_readonly("ajuste_auto", $this->form_encode_input($ajuste_auto_look)); ?></span><span id="id_read_off_ajuste_auto" class="css_read_off_ajuste_auto css_ajuste_auto_line" style="<?php echo $sStyleReadInp_ajuste_auto; ?>"><div id="idAjaxRadio_ajuste_auto" style="display: inline-block"  class="css_ajuste_auto_line">
<TABLE cellspacing=0 cellpadding=0 border=0><TR>
  <TD class="scFormDataFontOdd css_ajuste_auto_line"> <div class="sc radio">
<?php $tempOptionId = "id-opt-ajuste_auto" . $sc_seq_vert . "-1"; ?>
    <input id="<?php echo $tempOptionId ?>"  class="sc-ui-radio-ajuste_auto sc-ui-radio-ajuste_auto sc-js-input" type=radio name="ajuste_auto" value="0"
 alt="{type: 'radio', enterTab: true}"<?php $_SESSION['sc_session'][$this->Ini->sc_page]['causacion_sin_oc_mob']['Lookup_ajuste_auto'][] = '0'; ?>
<?php  if ("0" == $this->ajuste_auto)  { echo " checked" ;} ?>  onClick="" ><span></span>
<label for="<?php echo $tempOptionId ?>">SI</label> </div>
</TD>
  <TD class="scFormDataFontOdd css_ajuste_auto_line"> <div class="sc radio">
<?php $tempOptionId = "id-opt-ajuste_auto" . $sc_seq_vert . "-2"; ?>
    <input id="<?php echo $tempOptionId ?>"  class="sc-ui-radio-ajuste_auto sc-ui-radio-ajuste_auto sc-js-input" type=radio name="ajuste_auto" value="1"
 alt="{type: 'radio', enterTab: true}"<?php $_SESSION['sc_session'][$this->Ini->sc_page]['causacion_sin_oc_mob']['Lookup_ajuste_auto'][] = '1'; ?>
<?php  if ("1" == $this->ajuste_auto)  { echo " checked" ;} ?>  onClick="" ><span></span>
<label for="<?php echo $tempOptionId ?>">NO</label> </div>
</TD>
</TR></TABLE>
</div>
</span><?php  }?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_ajuste_auto_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_ajuste_auto_text"></span></td></tr></table></td></tr></table> </TD>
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
        $this->nm_new_label['ajuste_pos'] = "Ajuste Pos";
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

    <TD class="scFormDataOdd css_ajuste_pos_line" id="hidden_field_data_ajuste_pos" style="<?php echo $sStyleHidden_ajuste_pos; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_ajuste_pos_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_ajuste_pos_label" style=""><span id="id_label_ajuste_pos"><?php echo $this->nm_new_label['ajuste_pos']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["ajuste_pos"]) &&  $this->nmgp_cmp_readonly["ajuste_pos"] == "on") { 

 ?>
<input type="hidden" name="ajuste_pos" value="<?php echo $this->form_encode_input($ajuste_pos) . "\">" . $ajuste_pos . ""; ?>
<?php } else { ?>
<span id="id_read_on_ajuste_pos" class="sc-ui-readonly-ajuste_pos css_ajuste_pos_line" style="<?php echo $sStyleReadLab_ajuste_pos; ?>"><?php echo $this->form_format_readonly("ajuste_pos", $this->form_encode_input($this->ajuste_pos)); ?></span><span id="id_read_off_ajuste_pos" class="css_read_off_ajuste_pos<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_ajuste_pos; ?>">
 <input class="sc-js-input scFormObjectOdd css_ajuste_pos_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_ajuste_pos" type=text name="ajuste_pos" value="<?php echo $this->form_encode_input($ajuste_pos) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=11"; } ?> alt="{datatype: 'decimal', maxLength: 11, precision: 4, decimalSep: '<?php echo str_replace("'", "\'", $this->field_config['ajuste_pos']['symbol_dec']); ?>', thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['ajuste_pos']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['ajuste_pos']['symbol_fmt']; ?>, manualDecimals: true, allowNegative: false, onlyNegative: false, negativePos: <?php echo (4 == $this->field_config['ajuste_pos']['format_neg'] ? "'suffix'" : "'prefix'") ?>, alignment: 'left', enterTab: true, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_ajuste_pos_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_ajuste_pos_text"></span></td></tr></table></td></tr></table> </TD>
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
        $this->nm_new_label['ajuste_neg'] = "Ajuste Neg";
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

    <TD class="scFormDataOdd css_ajuste_neg_line" id="hidden_field_data_ajuste_neg" style="<?php echo $sStyleHidden_ajuste_neg; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_ajuste_neg_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_ajuste_neg_label" style=""><span id="id_label_ajuste_neg"><?php echo $this->nm_new_label['ajuste_neg']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["ajuste_neg"]) &&  $this->nmgp_cmp_readonly["ajuste_neg"] == "on") { 

 ?>
<input type="hidden" name="ajuste_neg" value="<?php echo $this->form_encode_input($ajuste_neg) . "\">" . $ajuste_neg . ""; ?>
<?php } else { ?>
<span id="id_read_on_ajuste_neg" class="sc-ui-readonly-ajuste_neg css_ajuste_neg_line" style="<?php echo $sStyleReadLab_ajuste_neg; ?>"><?php echo $this->form_format_readonly("ajuste_neg", $this->form_encode_input($this->ajuste_neg)); ?></span><span id="id_read_off_ajuste_neg" class="css_read_off_ajuste_neg<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_ajuste_neg; ?>">
 <input class="sc-js-input scFormObjectOdd css_ajuste_neg_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_ajuste_neg" type=text name="ajuste_neg" value="<?php echo $this->form_encode_input($ajuste_neg) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=11"; } ?> alt="{datatype: 'decimal', maxLength: 11, precision: 4, decimalSep: '<?php echo str_replace("'", "\'", $this->field_config['ajuste_neg']['symbol_dec']); ?>', thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['ajuste_neg']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['ajuste_neg']['symbol_fmt']; ?>, manualDecimals: true, allowNegative: false, onlyNegative: false, negativePos: <?php echo (4 == $this->field_config['ajuste_neg']['format_neg'] ? "'suffix'" : "'prefix'") ?>, alignment: 'left', enterTab: true, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_ajuste_neg_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_ajuste_neg_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 






<?php $sStyleHidden_ajuste_neg_dumb = ('' == $sStyleHidden_ajuste_neg) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_ajuste_neg_dumb" style="<?php echo $sStyleHidden_ajuste_neg_dumb; ?>"></TD>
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
       <TD align="" valign="" class="scFormBlockFont"><?php if ('' != $this->Ini->Block_img_exp && '' != $this->Ini->Block_img_col && !$this->Ini->Export_img_zip) { echo "<table style=\"border-collapse: collapse; height: 100%; width: 100%\"><tr><td style=\"vertical-align: middle; border-width: 0px; padding: 0px 2px 0px 0px\"><img id=\"SC_blk_pdf4\" src=\"" . $this->Ini->path_icones . "/" . $this->Ini->Block_img_col . "\" style=\"border: 0px; float: left\" class=\"sc-ui-block-control\"></td><td style=\"border-width: 0px; padding: 0px; width: 100%;\" class=\"scFormBlockAlign\">"; } ?>PRODUCTOS<?php if ('' != $this->Ini->Block_img_exp && '' != $this->Ini->Block_img_col && !$this->Ini->Export_img_zip) { echo "</td></tr></table>"; } ?></TD>
       
      </TR>
     </TABLE>
    </TD>




   </tr>
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['virtual_art']))
    {
        $this->nm_new_label['virtual_art'] = "Articulo (Busqueda avanzada <b>(F9)</b>)";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $virtual_art = $this->virtual_art;
   $sStyleHidden_virtual_art = '';
   if (isset($this->nmgp_cmp_hidden['virtual_art']) && $this->nmgp_cmp_hidden['virtual_art'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['virtual_art']);
       $sStyleHidden_virtual_art = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_virtual_art = 'display: none;';
   $sStyleReadInp_virtual_art = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['virtual_art']) && $this->nmgp_cmp_readonly['virtual_art'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['virtual_art']);
       $sStyleReadLab_virtual_art = '';
       $sStyleReadInp_virtual_art = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['virtual_art']) && $this->nmgp_cmp_hidden['virtual_art'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="virtual_art" value="<?php echo $this->form_encode_input($virtual_art) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_virtual_art_line" id="hidden_field_data_virtual_art" style="<?php echo $sStyleHidden_virtual_art; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_virtual_art_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_virtual_art_label" style=""><span id="id_label_virtual_art"><?php echo $this->nm_new_label['virtual_art']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["virtual_art"]) &&  $this->nmgp_cmp_readonly["virtual_art"] == "on") { 

 ?>
<input type="hidden" name="virtual_art" value="<?php echo $this->form_encode_input($virtual_art) . "\">" . $virtual_art . ""; ?>
<?php } else { ?>

<?php
$aRecData['virtual_art'] = $this->virtual_art;
$aLookup = array();
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['causacion_sin_oc_mob']['Lookup_virtual_art']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['causacion_sin_oc_mob']['Lookup_virtual_art'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['causacion_sin_oc_mob']['Lookup_virtual_art']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['causacion_sin_oc_mob']['Lookup_virtual_art'] = array(); 
    }

   $old_value_fechacausacion = $this->fechacausacion;
   $old_value_fechacausacion_hora = $this->fechacausacion_hora;
   $old_value_fecha_limite = $this->fecha_limite;
   $old_value_proveedorid = $this->proveedorid;
   $old_value_fecha_facturap = $this->fecha_facturap;
   $old_value_cond_pago = $this->cond_pago;
   $old_value_dpp_porcentaje = $this->dpp_porcentaje;
   $old_value_por_dsctogeneral = $this->por_dsctogeneral;
   $old_value_prov_mandante = $this->prov_mandante;
   $old_value_anticipos_pendientes = $this->anticipos_pendientes;
   $old_value_anticipo = $this->anticipo;
   $old_value_rete_laboral = $this->rete_laboral;
   $old_value_cant_items = $this->cant_items;
   $old_value_retefuente = $this->retefuente;
   $old_value_reteiva = $this->reteiva;
   $old_value_reteica = $this->reteica;
   $old_value_valorbruto = $this->valorbruto;
   $old_value_descuento = $this->descuento;
   $old_value_base_calculo = $this->base_calculo;
   $old_value_iva = $this->iva;
   $old_value_imp_consumo = $this->imp_consumo;
   $old_value_sobretasa = $this->sobretasa;
   $old_value_dscto_condicionado = $this->dscto_condicionado;
   $old_value_total = $this->total;
   $old_value_total_debito = $this->total_debito;
   $old_value_total_credito = $this->total_credito;
   $old_value_ajuste_pos = $this->ajuste_pos;
   $old_value_ajuste_neg = $this->ajuste_neg;
   $old_value_virtual_art = $this->virtual_art;
   $old_value_exs = $this->exs;
   $old_value_virtual_valor = $this->virtual_valor;
   $old_value_virtual_dscto = $this->virtual_dscto;
   $old_value_virtual_fechav = $this->virtual_fechav;
   $old_value_flete = $this->flete;
   $old_value_flete_contra = $this->flete_contra;
   $old_value_identificaoc = $this->identificaoc;
   $old_value_seguro = $this->seguro;
   $old_value_dpp = $this->dpp;
   $old_value_state = $this->state;
   $old_value_acarreos = $this->acarreos;
   $old_value_id = $this->id;
   $old_value_estado = $this->estado;
   $old_value_saldo_credito = $this->saldo_credito;
   $old_value_ccostos = $this->ccostos;
   $old_value_pedido = $this->pedido;
   $this->nm_tira_formatacao();
   $this->nm_converte_datas(false);

   $this->nm_clear_val("virtual_art");

   $unformatted_value_fechacausacion = $this->fechacausacion;
   $unformatted_value_fechacausacion_hora = $this->fechacausacion_hora;
   $unformatted_value_fecha_limite = $this->fecha_limite;
   $unformatted_value_proveedorid = $this->proveedorid;
   $unformatted_value_fecha_facturap = $this->fecha_facturap;
   $unformatted_value_cond_pago = $this->cond_pago;
   $unformatted_value_dpp_porcentaje = $this->dpp_porcentaje;
   $unformatted_value_por_dsctogeneral = $this->por_dsctogeneral;
   $unformatted_value_prov_mandante = $this->prov_mandante;
   $unformatted_value_anticipos_pendientes = $this->anticipos_pendientes;
   $unformatted_value_anticipo = $this->anticipo;
   $unformatted_value_rete_laboral = $this->rete_laboral;
   $unformatted_value_cant_items = $this->cant_items;
   $unformatted_value_retefuente = $this->retefuente;
   $unformatted_value_reteiva = $this->reteiva;
   $unformatted_value_reteica = $this->reteica;
   $unformatted_value_valorbruto = $this->valorbruto;
   $unformatted_value_descuento = $this->descuento;
   $unformatted_value_base_calculo = $this->base_calculo;
   $unformatted_value_iva = $this->iva;
   $unformatted_value_imp_consumo = $this->imp_consumo;
   $unformatted_value_sobretasa = $this->sobretasa;
   $unformatted_value_dscto_condicionado = $this->dscto_condicionado;
   $unformatted_value_total = $this->total;
   $unformatted_value_total_debito = $this->total_debito;
   $unformatted_value_total_credito = $this->total_credito;
   $unformatted_value_ajuste_pos = $this->ajuste_pos;
   $unformatted_value_ajuste_neg = $this->ajuste_neg;
   $unformatted_value_virtual_art = $this->virtual_art;
   $unformatted_value_exs = $this->exs;
   $unformatted_value_virtual_valor = $this->virtual_valor;
   $unformatted_value_virtual_dscto = $this->virtual_dscto;
   $unformatted_value_virtual_fechav = $this->virtual_fechav;
   $unformatted_value_flete = $this->flete;
   $unformatted_value_flete_contra = $this->flete_contra;
   $unformatted_value_identificaoc = $this->identificaoc;
   $unformatted_value_seguro = $this->seguro;
   $unformatted_value_dpp = $this->dpp;
   $unformatted_value_state = $this->state;
   $unformatted_value_acarreos = $this->acarreos;
   $unformatted_value_id = $this->id;
   $unformatted_value_estado = $this->estado;
   $unformatted_value_saldo_credito = $this->saldo_credito;
   $unformatted_value_ccostos = $this->ccostos;
   $unformatted_value_pedido = $this->pedido;

   $redondear_total_val_str = "";
   if (!empty($this->redondear_total))
   {
       if (is_array($this->redondear_total))
       {
           $Tmp_array = $this->redondear_total;
       }
       else
       {
           $Tmp_array = explode(";", $this->redondear_total);
       }
       $redondear_total_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $redondear_total_val_str)
          {
             $redondear_total_val_str .= ", ";
          }
          $redondear_total_val_str .= $Tmp_val_cmp;
       }
   }
   $compras_multisede_val_str = "";
   if (!empty($this->compras_multisede))
   {
       if (is_array($this->compras_multisede))
       {
           $Tmp_array = $this->compras_multisede;
       }
       else
       {
           $Tmp_array = explode(";", $this->compras_multisede);
       }
       $compras_multisede_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $compras_multisede_val_str)
          {
             $compras_multisede_val_str .= ", ";
          }
          $compras_multisede_val_str .= $Tmp_val_cmp;
       }
   }
   $nm_comando = "SELECT idarticulo, Name_exp_2 FROM buscar_articulos WHERE (1 " . $_SESSION['busqueda'] . ") AND idarticulo = " . substr($this->Db->qstr($this->virtual_art), 1, -1) . " ORDER BY Name_exp_2";
   if ($this->NM_case_insensitive)
   {
       if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_postgres) && strpos($nm_comando, " LIKE ") !== false) {
           $nm_comando = str_replace(array(" LIKE ","#upperI#","#upperF#"), array(" ilike ","",""), $nm_comando);
       }
       if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access)) {
           $nm_comando = str_replace("#upperI#", "UCase(", $nm_comando);
       }
       $nm_comando = str_replace("#upperI#", "Upper(", $nm_comando);
       $nm_comando = str_replace("#upperF#", ")", $nm_comando);
   }
   else
   {
       $nm_comando = str_replace("#upperI#", "", $nm_comando);
       $nm_comando = str_replace("#upperF#", "", $nm_comando);
   }

   $this->fechacausacion = $old_value_fechacausacion;
   $this->fechacausacion_hora = $old_value_fechacausacion_hora;
   $this->fecha_limite = $old_value_fecha_limite;
   $this->proveedorid = $old_value_proveedorid;
   $this->fecha_facturap = $old_value_fecha_facturap;
   $this->cond_pago = $old_value_cond_pago;
   $this->dpp_porcentaje = $old_value_dpp_porcentaje;
   $this->por_dsctogeneral = $old_value_por_dsctogeneral;
   $this->prov_mandante = $old_value_prov_mandante;
   $this->anticipos_pendientes = $old_value_anticipos_pendientes;
   $this->anticipo = $old_value_anticipo;
   $this->rete_laboral = $old_value_rete_laboral;
   $this->cant_items = $old_value_cant_items;
   $this->retefuente = $old_value_retefuente;
   $this->reteiva = $old_value_reteiva;
   $this->reteica = $old_value_reteica;
   $this->valorbruto = $old_value_valorbruto;
   $this->descuento = $old_value_descuento;
   $this->base_calculo = $old_value_base_calculo;
   $this->iva = $old_value_iva;
   $this->imp_consumo = $old_value_imp_consumo;
   $this->sobretasa = $old_value_sobretasa;
   $this->dscto_condicionado = $old_value_dscto_condicionado;
   $this->total = $old_value_total;
   $this->total_debito = $old_value_total_debito;
   $this->total_credito = $old_value_total_credito;
   $this->ajuste_pos = $old_value_ajuste_pos;
   $this->ajuste_neg = $old_value_ajuste_neg;
   $this->virtual_art = $old_value_virtual_art;
   $this->exs = $old_value_exs;
   $this->virtual_valor = $old_value_virtual_valor;
   $this->virtual_dscto = $old_value_virtual_dscto;
   $this->virtual_fechav = $old_value_virtual_fechav;
   $this->flete = $old_value_flete;
   $this->flete_contra = $old_value_flete_contra;
   $this->identificaoc = $old_value_identificaoc;
   $this->seguro = $old_value_seguro;
   $this->dpp = $old_value_dpp;
   $this->state = $old_value_state;
   $this->acarreos = $old_value_acarreos;
   $this->id = $old_value_id;
   $this->estado = $old_value_estado;
   $this->saldo_credito = $old_value_saldo_credito;
   $this->ccostos = $old_value_ccostos;
   $this->pedido = $old_value_pedido;

   if ('' != $this->virtual_art)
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
              $_SESSION['sc_session'][$this->Ini->sc_page]['causacion_sin_oc_mob']['Lookup_virtual_art'][] = $rs->fields[0];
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
$sAutocompValue = (isset($aLookup[0][$unformatted_value_virtual_art])) ? $aLookup[0][$unformatted_value_virtual_art] : $this->virtual_art;
$virtual_art_look = (isset($aLookup[0][$unformatted_value_virtual_art])) ? $aLookup[0][$unformatted_value_virtual_art] : $this->virtual_art;
?>
<span id="id_read_on_virtual_art" class="sc-ui-readonly-virtual_art css_virtual_art_line" style="<?php echo $sStyleReadLab_virtual_art; ?>"><?php echo $this->form_format_readonly("virtual_art", str_replace("<", "&lt;", $virtual_art_look)); ?></span><span id="id_read_off_virtual_art" class="css_read_off_virtual_art<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_virtual_art; ?>">
 <input class="sc-js-input scFormObjectOdd css_virtual_art_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="display: none;" id="id_sc_field_virtual_art" type=text name="virtual_art" value="<?php echo $this->form_encode_input($virtual_art) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=20"; } ?> style="display: none" alt="{datatype: 'integer', maxLength: 20, thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['virtual_art']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['virtual_art']['symbol_fmt']; ?>, allowNegative: false, onlyNegative: false, negativePos: <?php echo (4 == $this->field_config['virtual_art']['format_neg'] ? "'suffix'" : "'prefix'") ?>, alignment: 'left', enterTab: true, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" >
<?php
$aRecData['virtual_art'] = $this->virtual_art;
$aLookup = array();
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['causacion_sin_oc_mob']['Lookup_virtual_art']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['causacion_sin_oc_mob']['Lookup_virtual_art'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['causacion_sin_oc_mob']['Lookup_virtual_art']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['causacion_sin_oc_mob']['Lookup_virtual_art'] = array(); 
    }

   $old_value_fechacausacion = $this->fechacausacion;
   $old_value_fechacausacion_hora = $this->fechacausacion_hora;
   $old_value_fecha_limite = $this->fecha_limite;
   $old_value_proveedorid = $this->proveedorid;
   $old_value_fecha_facturap = $this->fecha_facturap;
   $old_value_cond_pago = $this->cond_pago;
   $old_value_dpp_porcentaje = $this->dpp_porcentaje;
   $old_value_por_dsctogeneral = $this->por_dsctogeneral;
   $old_value_prov_mandante = $this->prov_mandante;
   $old_value_anticipos_pendientes = $this->anticipos_pendientes;
   $old_value_anticipo = $this->anticipo;
   $old_value_rete_laboral = $this->rete_laboral;
   $old_value_cant_items = $this->cant_items;
   $old_value_retefuente = $this->retefuente;
   $old_value_reteiva = $this->reteiva;
   $old_value_reteica = $this->reteica;
   $old_value_valorbruto = $this->valorbruto;
   $old_value_descuento = $this->descuento;
   $old_value_base_calculo = $this->base_calculo;
   $old_value_iva = $this->iva;
   $old_value_imp_consumo = $this->imp_consumo;
   $old_value_sobretasa = $this->sobretasa;
   $old_value_dscto_condicionado = $this->dscto_condicionado;
   $old_value_total = $this->total;
   $old_value_total_debito = $this->total_debito;
   $old_value_total_credito = $this->total_credito;
   $old_value_ajuste_pos = $this->ajuste_pos;
   $old_value_ajuste_neg = $this->ajuste_neg;
   $old_value_virtual_art = $this->virtual_art;
   $old_value_exs = $this->exs;
   $old_value_virtual_valor = $this->virtual_valor;
   $old_value_virtual_dscto = $this->virtual_dscto;
   $old_value_virtual_fechav = $this->virtual_fechav;
   $old_value_flete = $this->flete;
   $old_value_flete_contra = $this->flete_contra;
   $old_value_identificaoc = $this->identificaoc;
   $old_value_seguro = $this->seguro;
   $old_value_dpp = $this->dpp;
   $old_value_state = $this->state;
   $old_value_acarreos = $this->acarreos;
   $old_value_id = $this->id;
   $old_value_estado = $this->estado;
   $old_value_saldo_credito = $this->saldo_credito;
   $old_value_ccostos = $this->ccostos;
   $old_value_pedido = $this->pedido;
   $this->nm_tira_formatacao();
   $this->nm_converte_datas(false);

   $this->nm_clear_val("virtual_art");

   $unformatted_value_fechacausacion = $this->fechacausacion;
   $unformatted_value_fechacausacion_hora = $this->fechacausacion_hora;
   $unformatted_value_fecha_limite = $this->fecha_limite;
   $unformatted_value_proveedorid = $this->proveedorid;
   $unformatted_value_fecha_facturap = $this->fecha_facturap;
   $unformatted_value_cond_pago = $this->cond_pago;
   $unformatted_value_dpp_porcentaje = $this->dpp_porcentaje;
   $unformatted_value_por_dsctogeneral = $this->por_dsctogeneral;
   $unformatted_value_prov_mandante = $this->prov_mandante;
   $unformatted_value_anticipos_pendientes = $this->anticipos_pendientes;
   $unformatted_value_anticipo = $this->anticipo;
   $unformatted_value_rete_laboral = $this->rete_laboral;
   $unformatted_value_cant_items = $this->cant_items;
   $unformatted_value_retefuente = $this->retefuente;
   $unformatted_value_reteiva = $this->reteiva;
   $unformatted_value_reteica = $this->reteica;
   $unformatted_value_valorbruto = $this->valorbruto;
   $unformatted_value_descuento = $this->descuento;
   $unformatted_value_base_calculo = $this->base_calculo;
   $unformatted_value_iva = $this->iva;
   $unformatted_value_imp_consumo = $this->imp_consumo;
   $unformatted_value_sobretasa = $this->sobretasa;
   $unformatted_value_dscto_condicionado = $this->dscto_condicionado;
   $unformatted_value_total = $this->total;
   $unformatted_value_total_debito = $this->total_debito;
   $unformatted_value_total_credito = $this->total_credito;
   $unformatted_value_ajuste_pos = $this->ajuste_pos;
   $unformatted_value_ajuste_neg = $this->ajuste_neg;
   $unformatted_value_virtual_art = $this->virtual_art;
   $unformatted_value_exs = $this->exs;
   $unformatted_value_virtual_valor = $this->virtual_valor;
   $unformatted_value_virtual_dscto = $this->virtual_dscto;
   $unformatted_value_virtual_fechav = $this->virtual_fechav;
   $unformatted_value_flete = $this->flete;
   $unformatted_value_flete_contra = $this->flete_contra;
   $unformatted_value_identificaoc = $this->identificaoc;
   $unformatted_value_seguro = $this->seguro;
   $unformatted_value_dpp = $this->dpp;
   $unformatted_value_state = $this->state;
   $unformatted_value_acarreos = $this->acarreos;
   $unformatted_value_id = $this->id;
   $unformatted_value_estado = $this->estado;
   $unformatted_value_saldo_credito = $this->saldo_credito;
   $unformatted_value_ccostos = $this->ccostos;
   $unformatted_value_pedido = $this->pedido;

   $redondear_total_val_str = "";
   if (!empty($this->redondear_total))
   {
       if (is_array($this->redondear_total))
       {
           $Tmp_array = $this->redondear_total;
       }
       else
       {
           $Tmp_array = explode(";", $this->redondear_total);
       }
       $redondear_total_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $redondear_total_val_str)
          {
             $redondear_total_val_str .= ", ";
          }
          $redondear_total_val_str .= $Tmp_val_cmp;
       }
   }
   $compras_multisede_val_str = "";
   if (!empty($this->compras_multisede))
   {
       if (is_array($this->compras_multisede))
       {
           $Tmp_array = $this->compras_multisede;
       }
       else
       {
           $Tmp_array = explode(";", $this->compras_multisede);
       }
       $compras_multisede_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $compras_multisede_val_str)
          {
             $compras_multisede_val_str .= ", ";
          }
          $compras_multisede_val_str .= $Tmp_val_cmp;
       }
   }
   $nm_comando = "SELECT idarticulo, Name_exp_2 FROM buscar_articulos WHERE (1 " . $_SESSION['busqueda'] . ") AND idarticulo = " . substr($this->Db->qstr($this->virtual_art), 1, -1) . " ORDER BY Name_exp_2";
   if ($this->NM_case_insensitive)
   {
       if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_postgres) && strpos($nm_comando, " LIKE ") !== false) {
           $nm_comando = str_replace(array(" LIKE ","#upperI#","#upperF#"), array(" ilike ","",""), $nm_comando);
       }
       if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access)) {
           $nm_comando = str_replace("#upperI#", "UCase(", $nm_comando);
       }
       $nm_comando = str_replace("#upperI#", "Upper(", $nm_comando);
       $nm_comando = str_replace("#upperF#", ")", $nm_comando);
   }
   else
   {
       $nm_comando = str_replace("#upperI#", "", $nm_comando);
       $nm_comando = str_replace("#upperF#", "", $nm_comando);
   }

   $this->fechacausacion = $old_value_fechacausacion;
   $this->fechacausacion_hora = $old_value_fechacausacion_hora;
   $this->fecha_limite = $old_value_fecha_limite;
   $this->proveedorid = $old_value_proveedorid;
   $this->fecha_facturap = $old_value_fecha_facturap;
   $this->cond_pago = $old_value_cond_pago;
   $this->dpp_porcentaje = $old_value_dpp_porcentaje;
   $this->por_dsctogeneral = $old_value_por_dsctogeneral;
   $this->prov_mandante = $old_value_prov_mandante;
   $this->anticipos_pendientes = $old_value_anticipos_pendientes;
   $this->anticipo = $old_value_anticipo;
   $this->rete_laboral = $old_value_rete_laboral;
   $this->cant_items = $old_value_cant_items;
   $this->retefuente = $old_value_retefuente;
   $this->reteiva = $old_value_reteiva;
   $this->reteica = $old_value_reteica;
   $this->valorbruto = $old_value_valorbruto;
   $this->descuento = $old_value_descuento;
   $this->base_calculo = $old_value_base_calculo;
   $this->iva = $old_value_iva;
   $this->imp_consumo = $old_value_imp_consumo;
   $this->sobretasa = $old_value_sobretasa;
   $this->dscto_condicionado = $old_value_dscto_condicionado;
   $this->total = $old_value_total;
   $this->total_debito = $old_value_total_debito;
   $this->total_credito = $old_value_total_credito;
   $this->ajuste_pos = $old_value_ajuste_pos;
   $this->ajuste_neg = $old_value_ajuste_neg;
   $this->virtual_art = $old_value_virtual_art;
   $this->exs = $old_value_exs;
   $this->virtual_valor = $old_value_virtual_valor;
   $this->virtual_dscto = $old_value_virtual_dscto;
   $this->virtual_fechav = $old_value_virtual_fechav;
   $this->flete = $old_value_flete;
   $this->flete_contra = $old_value_flete_contra;
   $this->identificaoc = $old_value_identificaoc;
   $this->seguro = $old_value_seguro;
   $this->dpp = $old_value_dpp;
   $this->state = $old_value_state;
   $this->acarreos = $old_value_acarreos;
   $this->id = $old_value_id;
   $this->estado = $old_value_estado;
   $this->saldo_credito = $old_value_saldo_credito;
   $this->ccostos = $old_value_ccostos;
   $this->pedido = $old_value_pedido;

   if ('' != $this->virtual_art)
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
              $_SESSION['sc_session'][$this->Ini->sc_page]['causacion_sin_oc_mob']['Lookup_virtual_art'][] = $rs->fields[0];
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
$sAutocompValue = (isset($aLookup[0][$unformatted_value_virtual_art])) ? $aLookup[0][$unformatted_value_virtual_art] : '';
$virtual_art_look = (isset($aLookup[0][$unformatted_value_virtual_art])) ? $aLookup[0][$unformatted_value_virtual_art] : '';
?>
<input type="text" id="id_ac_virtual_art" name="virtual_art_autocomp" class="scFormObjectOdd sc-ui-autocomp-virtual_art sc-js-input css_virtual_art_obj<?php echo $this->classes_100perc_fields['input'] ?>" size="55" value="<?php echo $sAutocompValue; ?>" alt="{type: 'checkbox', enterTab: true}" /></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_virtual_art_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_virtual_art_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['exs']))
    {
        $this->nm_new_label['exs'] = "Cant. Exist.";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $exs = $this->exs;
   $sStyleHidden_exs = '';
   if (isset($this->nmgp_cmp_hidden['exs']) && $this->nmgp_cmp_hidden['exs'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['exs']);
       $sStyleHidden_exs = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_exs = 'display: none;';
   $sStyleReadInp_exs = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['exs']) && $this->nmgp_cmp_readonly['exs'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['exs']);
       $sStyleReadLab_exs = '';
       $sStyleReadInp_exs = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['exs']) && $this->nmgp_cmp_hidden['exs'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="exs" value="<?php echo $this->form_encode_input($exs) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_exs_line" id="hidden_field_data_exs" style="<?php echo $sStyleHidden_exs; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_exs_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_exs_label" style=""><span id="id_label_exs"><?php echo $this->nm_new_label['exs']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["exs"]) &&  $this->nmgp_cmp_readonly["exs"] == "on") { 

 ?>
<input type="hidden" name="exs" value="<?php echo $this->form_encode_input($exs) . "\">" . $exs . ""; ?>
<?php } else { ?>
<span id="id_read_on_exs" class="sc-ui-readonly-exs css_exs_line" style="<?php echo $sStyleReadLab_exs; ?>"><?php echo $this->form_format_readonly("exs", $this->form_encode_input($this->exs)); ?></span><span id="id_read_off_exs" class="css_read_off_exs<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_exs; ?>">
 <input class="sc-js-input scFormObjectOdd css_exs_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_exs" type=text name="exs" value="<?php echo $this->form_encode_input($exs) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=10"; } ?> alt="{datatype: 'decimal', maxLength: 20, precision: 2, decimalSep: '<?php echo str_replace("'", "\'", $this->field_config['exs']['symbol_dec']); ?>', thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['exs']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['exs']['symbol_fmt']; ?>, manualDecimals: true, allowNegative: true, onlyNegative: false, negativePos: <?php echo (4 == $this->field_config['exs']['format_neg'] ? "'suffix'" : "'prefix'") ?>, enterTab: true, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_exs_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_exs_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
   if (!isset($this->nm_new_label['und_virtual']))
   {
       $this->nm_new_label['und_virtual'] = "Und.";
   }
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $und_virtual = $this->und_virtual;
   $sStyleHidden_und_virtual = '';
   if (isset($this->nmgp_cmp_hidden['und_virtual']) && $this->nmgp_cmp_hidden['und_virtual'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['und_virtual']);
       $sStyleHidden_und_virtual = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_und_virtual = 'display: none;';
   $sStyleReadInp_und_virtual = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['und_virtual']) && $this->nmgp_cmp_readonly['und_virtual'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['und_virtual']);
       $sStyleReadLab_und_virtual = '';
       $sStyleReadInp_und_virtual = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['und_virtual']) && $this->nmgp_cmp_hidden['und_virtual'] == 'off') { $sc_hidden_yes++; ?>
<input type=hidden name="und_virtual" value="<?php echo $this->form_encode_input($this->und_virtual) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_und_virtual_line" id="hidden_field_data_und_virtual" style="<?php echo $sStyleHidden_und_virtual; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_und_virtual_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_und_virtual_label" style=""><span id="id_label_und_virtual"><?php echo $this->nm_new_label['und_virtual']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["und_virtual"]) &&  $this->nmgp_cmp_readonly["und_virtual"] == "on") { 
 
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['causacion_sin_oc_mob']['Lookup_und_virtual']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['causacion_sin_oc_mob']['Lookup_und_virtual'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['causacion_sin_oc_mob']['Lookup_und_virtual']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['causacion_sin_oc_mob']['Lookup_und_virtual'] = array(); 
}
if ($this->virtual_art != "" && $this->virtual_art != "")
{ 
   $this->nm_clear_val("virtual_art");
   $this->nm_clear_val("virtual_art");
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['causacion_sin_oc_mob']['Lookup_und_virtual']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['causacion_sin_oc_mob']['Lookup_und_virtual'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['causacion_sin_oc_mob']['Lookup_und_virtual']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['causacion_sin_oc_mob']['Lookup_und_virtual'] = array(); 
    }

   $old_value_fechacausacion = $this->fechacausacion;
   $old_value_fechacausacion_hora = $this->fechacausacion_hora;
   $old_value_fecha_limite = $this->fecha_limite;
   $old_value_proveedorid = $this->proveedorid;
   $old_value_fecha_facturap = $this->fecha_facturap;
   $old_value_cond_pago = $this->cond_pago;
   $old_value_dpp_porcentaje = $this->dpp_porcentaje;
   $old_value_por_dsctogeneral = $this->por_dsctogeneral;
   $old_value_prov_mandante = $this->prov_mandante;
   $old_value_anticipos_pendientes = $this->anticipos_pendientes;
   $old_value_anticipo = $this->anticipo;
   $old_value_rete_laboral = $this->rete_laboral;
   $old_value_cant_items = $this->cant_items;
   $old_value_retefuente = $this->retefuente;
   $old_value_reteiva = $this->reteiva;
   $old_value_reteica = $this->reteica;
   $old_value_valorbruto = $this->valorbruto;
   $old_value_descuento = $this->descuento;
   $old_value_base_calculo = $this->base_calculo;
   $old_value_iva = $this->iva;
   $old_value_imp_consumo = $this->imp_consumo;
   $old_value_sobretasa = $this->sobretasa;
   $old_value_dscto_condicionado = $this->dscto_condicionado;
   $old_value_total = $this->total;
   $old_value_total_debito = $this->total_debito;
   $old_value_total_credito = $this->total_credito;
   $old_value_ajuste_pos = $this->ajuste_pos;
   $old_value_ajuste_neg = $this->ajuste_neg;
   $old_value_virtual_art = $this->virtual_art;
   $old_value_exs = $this->exs;
   $old_value_virtual_valor = $this->virtual_valor;
   $old_value_virtual_dscto = $this->virtual_dscto;
   $old_value_virtual_fechav = $this->virtual_fechav;
   $old_value_flete = $this->flete;
   $old_value_flete_contra = $this->flete_contra;
   $old_value_identificaoc = $this->identificaoc;
   $old_value_seguro = $this->seguro;
   $old_value_dpp = $this->dpp;
   $old_value_state = $this->state;
   $old_value_acarreos = $this->acarreos;
   $old_value_id = $this->id;
   $old_value_estado = $this->estado;
   $old_value_saldo_credito = $this->saldo_credito;
   $old_value_ccostos = $this->ccostos;
   $old_value_pedido = $this->pedido;
   $this->nm_tira_formatacao();
   $this->nm_converte_datas(false);


   $unformatted_value_fechacausacion = $this->fechacausacion;
   $unformatted_value_fechacausacion_hora = $this->fechacausacion_hora;
   $unformatted_value_fecha_limite = $this->fecha_limite;
   $unformatted_value_proveedorid = $this->proveedorid;
   $unformatted_value_fecha_facturap = $this->fecha_facturap;
   $unformatted_value_cond_pago = $this->cond_pago;
   $unformatted_value_dpp_porcentaje = $this->dpp_porcentaje;
   $unformatted_value_por_dsctogeneral = $this->por_dsctogeneral;
   $unformatted_value_prov_mandante = $this->prov_mandante;
   $unformatted_value_anticipos_pendientes = $this->anticipos_pendientes;
   $unformatted_value_anticipo = $this->anticipo;
   $unformatted_value_rete_laboral = $this->rete_laboral;
   $unformatted_value_cant_items = $this->cant_items;
   $unformatted_value_retefuente = $this->retefuente;
   $unformatted_value_reteiva = $this->reteiva;
   $unformatted_value_reteica = $this->reteica;
   $unformatted_value_valorbruto = $this->valorbruto;
   $unformatted_value_descuento = $this->descuento;
   $unformatted_value_base_calculo = $this->base_calculo;
   $unformatted_value_iva = $this->iva;
   $unformatted_value_imp_consumo = $this->imp_consumo;
   $unformatted_value_sobretasa = $this->sobretasa;
   $unformatted_value_dscto_condicionado = $this->dscto_condicionado;
   $unformatted_value_total = $this->total;
   $unformatted_value_total_debito = $this->total_debito;
   $unformatted_value_total_credito = $this->total_credito;
   $unformatted_value_ajuste_pos = $this->ajuste_pos;
   $unformatted_value_ajuste_neg = $this->ajuste_neg;
   $unformatted_value_virtual_art = $this->virtual_art;
   $unformatted_value_exs = $this->exs;
   $unformatted_value_virtual_valor = $this->virtual_valor;
   $unformatted_value_virtual_dscto = $this->virtual_dscto;
   $unformatted_value_virtual_fechav = $this->virtual_fechav;
   $unformatted_value_flete = $this->flete;
   $unformatted_value_flete_contra = $this->flete_contra;
   $unformatted_value_identificaoc = $this->identificaoc;
   $unformatted_value_seguro = $this->seguro;
   $unformatted_value_dpp = $this->dpp;
   $unformatted_value_state = $this->state;
   $unformatted_value_acarreos = $this->acarreos;
   $unformatted_value_id = $this->id;
   $unformatted_value_estado = $this->estado;
   $unformatted_value_saldo_credito = $this->saldo_credito;
   $unformatted_value_ccostos = $this->ccostos;
   $unformatted_value_pedido = $this->pedido;

   $nm_comando = "(SELECT unidad, (SELECT CONCAT(descripcion, ' (', nemonico,')') FROM medidas WHERE id = unidad) as descripcion FROM articulo where idarticulo = $this->virtual_art AND unidad != '')  UNION  (SELECT un_medida, (SELECT CONCAT(descripcion, ' (', nemonico,')') FROM medidas  WHERE id = un_medida) FROM articulo_presenta where arti_id = $this->virtual_art AND un_medida != '')";

   $this->fechacausacion = $old_value_fechacausacion;
   $this->fechacausacion_hora = $old_value_fechacausacion_hora;
   $this->fecha_limite = $old_value_fecha_limite;
   $this->proveedorid = $old_value_proveedorid;
   $this->fecha_facturap = $old_value_fecha_facturap;
   $this->cond_pago = $old_value_cond_pago;
   $this->dpp_porcentaje = $old_value_dpp_porcentaje;
   $this->por_dsctogeneral = $old_value_por_dsctogeneral;
   $this->prov_mandante = $old_value_prov_mandante;
   $this->anticipos_pendientes = $old_value_anticipos_pendientes;
   $this->anticipo = $old_value_anticipo;
   $this->rete_laboral = $old_value_rete_laboral;
   $this->cant_items = $old_value_cant_items;
   $this->retefuente = $old_value_retefuente;
   $this->reteiva = $old_value_reteiva;
   $this->reteica = $old_value_reteica;
   $this->valorbruto = $old_value_valorbruto;
   $this->descuento = $old_value_descuento;
   $this->base_calculo = $old_value_base_calculo;
   $this->iva = $old_value_iva;
   $this->imp_consumo = $old_value_imp_consumo;
   $this->sobretasa = $old_value_sobretasa;
   $this->dscto_condicionado = $old_value_dscto_condicionado;
   $this->total = $old_value_total;
   $this->total_debito = $old_value_total_debito;
   $this->total_credito = $old_value_total_credito;
   $this->ajuste_pos = $old_value_ajuste_pos;
   $this->ajuste_neg = $old_value_ajuste_neg;
   $this->virtual_art = $old_value_virtual_art;
   $this->exs = $old_value_exs;
   $this->virtual_valor = $old_value_virtual_valor;
   $this->virtual_dscto = $old_value_virtual_dscto;
   $this->virtual_fechav = $old_value_virtual_fechav;
   $this->flete = $old_value_flete;
   $this->flete_contra = $old_value_flete_contra;
   $this->identificaoc = $old_value_identificaoc;
   $this->seguro = $old_value_seguro;
   $this->dpp = $old_value_dpp;
   $this->state = $old_value_state;
   $this->acarreos = $old_value_acarreos;
   $this->id = $old_value_id;
   $this->estado = $old_value_estado;
   $this->saldo_credito = $old_value_saldo_credito;
   $this->ccostos = $old_value_ccostos;
   $this->pedido = $old_value_pedido;

   $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_comando;
   $_SESSION['scriptcase']['sc_sql_ult_conexao'] = '';
   if ($nm_comando != "" && $rs = $this->Db->Execute($nm_comando))
   {
       while (!$rs->EOF) 
       { 
              $nmgp_def_dados .= $rs->fields[1] . "?#?" ; 
              $nmgp_def_dados .= $rs->fields[0] . "?#?N?@?" ; 
              $_SESSION['sc_session'][$this->Ini->sc_page]['causacion_sin_oc_mob']['Lookup_und_virtual'][] = $rs->fields[0];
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
   $und_virtual_look = ""; 
   $todox = str_replace("?#?@?#?", "?#?@ ?#?", trim($nmgp_def_dados)) ; 
   $todo  = explode("?@?", $todox) ; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->und_virtual_1))
          {
              foreach ($this->und_virtual_1 as $tmp_und_virtual)
              {
                  if (trim($tmp_und_virtual) === trim($cadaselect[1])) { $und_virtual_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->und_virtual) === trim($cadaselect[1])) { $und_virtual_look .= $cadaselect[0]; } 
          $x++; 
   }

?>
<input type="hidden" name="und_virtual" value="<?php echo $this->form_encode_input($und_virtual) . "\">" . $und_virtual_look . ""; ?>
<?php } else { ?>
<?php
   $todo = $this->Form_lookup_und_virtual();
   $x = 0 ; 
   $und_virtual_look = ""; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->und_virtual_1))
          {
              foreach ($this->und_virtual_1 as $tmp_und_virtual)
              {
                  if (trim($tmp_und_virtual) === trim($cadaselect[1])) { $und_virtual_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->und_virtual) === trim($cadaselect[1])) { $und_virtual_look .= $cadaselect[0]; } 
          $x++; 
   }
          if (empty($und_virtual_look))
          {
              $und_virtual_look = $this->und_virtual;
          }
   $x = 0; 
   echo "<span id=\"id_read_on_und_virtual\" class=\"css_und_virtual_line\" style=\"" .  $sStyleReadLab_und_virtual . "\">" . $this->form_format_readonly("und_virtual", $this->form_encode_input($und_virtual_look)) . "</span><span id=\"id_read_off_und_virtual\" class=\"css_read_off_und_virtual" . $this->classes_100perc_fields['span_input'] . "\" style=\"white-space: nowrap; " . $sStyleReadInp_und_virtual . "\">";
   echo " <span id=\"idAjaxSelect_und_virtual\" class=\"" . $this->classes_100perc_fields['span_select'] . "\"><select class=\"sc-js-input scFormObjectOdd css_und_virtual_obj" . $this->classes_100perc_fields['input'] . "\" style=\"\" id=\"id_sc_field_und_virtual\" name=\"und_virtual\" size=\"1\" alt=\"{type: 'select', enterTab: true}\">" ; 
   echo "\r" ; 
   while (!empty($todo[$x]) && !$nm_nao_carga) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          echo "  <option value=\"$cadaselect[1]\"" ; 
          if (trim($this->und_virtual) === trim($cadaselect[1])) 
          {
              echo " selected" ; 
          }
          if (strtoupper($cadaselect[2]) == "S") 
          {
              if (empty($this->und_virtual)) 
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
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_und_virtual_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_und_virtual_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['virtual_cant']))
    {
        $this->nm_new_label['virtual_cant'] = "Cant.";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $virtual_cant = $this->virtual_cant;
   $sStyleHidden_virtual_cant = '';
   if (isset($this->nmgp_cmp_hidden['virtual_cant']) && $this->nmgp_cmp_hidden['virtual_cant'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['virtual_cant']);
       $sStyleHidden_virtual_cant = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_virtual_cant = 'display: none;';
   $sStyleReadInp_virtual_cant = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['virtual_cant']) && $this->nmgp_cmp_readonly['virtual_cant'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['virtual_cant']);
       $sStyleReadLab_virtual_cant = '';
       $sStyleReadInp_virtual_cant = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['virtual_cant']) && $this->nmgp_cmp_hidden['virtual_cant'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="virtual_cant" value="<?php echo $this->form_encode_input($virtual_cant) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_virtual_cant_line" id="hidden_field_data_virtual_cant" style="<?php echo $sStyleHidden_virtual_cant; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_virtual_cant_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_virtual_cant_label" style=""><span id="id_label_virtual_cant"><?php echo $this->nm_new_label['virtual_cant']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["virtual_cant"]) &&  $this->nmgp_cmp_readonly["virtual_cant"] == "on") { 

 ?>
<input type="hidden" name="virtual_cant" value="<?php echo $this->form_encode_input($virtual_cant) . "\">" . $virtual_cant . ""; ?>
<?php } else { ?>
<span id="id_read_on_virtual_cant" class="sc-ui-readonly-virtual_cant css_virtual_cant_line" style="<?php echo $sStyleReadLab_virtual_cant; ?>"><?php echo $this->form_format_readonly("virtual_cant", $this->form_encode_input($this->virtual_cant)); ?></span><span id="id_read_off_virtual_cant" class="css_read_off_virtual_cant<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_virtual_cant; ?>">
 <input class="sc-js-input scFormObjectOdd css_virtual_cant_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_virtual_cant" type=text name="virtual_cant" value="<?php echo $this->form_encode_input($virtual_cant) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=6"; } ?> maxlength=11 alt="{datatype: 'text', maxLength: 11, allowedChars: '<?php echo $this->allowedCharsCharset("0123456789.") ?>', lettersCase: '', enterTab: true, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_virtual_cant_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_virtual_cant_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['virtual_valor']))
    {
        $this->nm_new_label['virtual_valor'] = "Valor";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $virtual_valor = $this->virtual_valor;
   $sStyleHidden_virtual_valor = '';
   if (isset($this->nmgp_cmp_hidden['virtual_valor']) && $this->nmgp_cmp_hidden['virtual_valor'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['virtual_valor']);
       $sStyleHidden_virtual_valor = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_virtual_valor = 'display: none;';
   $sStyleReadInp_virtual_valor = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['virtual_valor']) && $this->nmgp_cmp_readonly['virtual_valor'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['virtual_valor']);
       $sStyleReadLab_virtual_valor = '';
       $sStyleReadInp_virtual_valor = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['virtual_valor']) && $this->nmgp_cmp_hidden['virtual_valor'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="virtual_valor" value="<?php echo $this->form_encode_input($virtual_valor) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_virtual_valor_line" id="hidden_field_data_virtual_valor" style="<?php echo $sStyleHidden_virtual_valor; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_virtual_valor_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_virtual_valor_label" style=""><span id="id_label_virtual_valor"><?php echo $this->nm_new_label['virtual_valor']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["virtual_valor"]) &&  $this->nmgp_cmp_readonly["virtual_valor"] == "on") { 

 ?>
<input type="hidden" name="virtual_valor" value="<?php echo $this->form_encode_input($virtual_valor) . "\">" . $virtual_valor . ""; ?>
<?php } else { ?>
<span id="id_read_on_virtual_valor" class="sc-ui-readonly-virtual_valor css_virtual_valor_line" style="<?php echo $sStyleReadLab_virtual_valor; ?>"><?php echo $this->form_format_readonly("virtual_valor", $this->form_encode_input($this->virtual_valor)); ?></span><span id="id_read_off_virtual_valor" class="css_read_off_virtual_valor<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_virtual_valor; ?>">
 <input class="sc-js-input scFormObjectOdd css_virtual_valor_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_virtual_valor" type=text name="virtual_valor" value="<?php echo $this->form_encode_input($virtual_valor) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=10"; } ?> alt="{datatype: 'decimal', maxLength: 11, precision: 2, decimalSep: '<?php echo str_replace("'", "\'", $this->field_config['virtual_valor']['symbol_dec']); ?>', thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['virtual_valor']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['virtual_valor']['symbol_fmt']; ?>, manualDecimals: true, allowNegative: true, onlyNegative: false, negativePos: <?php echo (4 == $this->field_config['virtual_valor']['format_neg'] ? "'suffix'" : "'prefix'") ?>, enterTab: true, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_virtual_valor_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_virtual_valor_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['virtual_dscto']))
    {
        $this->nm_new_label['virtual_dscto'] = "Dscto. (%)";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $virtual_dscto = $this->virtual_dscto;
   $sStyleHidden_virtual_dscto = '';
   if (isset($this->nmgp_cmp_hidden['virtual_dscto']) && $this->nmgp_cmp_hidden['virtual_dscto'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['virtual_dscto']);
       $sStyleHidden_virtual_dscto = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_virtual_dscto = 'display: none;';
   $sStyleReadInp_virtual_dscto = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['virtual_dscto']) && $this->nmgp_cmp_readonly['virtual_dscto'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['virtual_dscto']);
       $sStyleReadLab_virtual_dscto = '';
       $sStyleReadInp_virtual_dscto = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['virtual_dscto']) && $this->nmgp_cmp_hidden['virtual_dscto'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="virtual_dscto" value="<?php echo $this->form_encode_input($virtual_dscto) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_virtual_dscto_line" id="hidden_field_data_virtual_dscto" style="<?php echo $sStyleHidden_virtual_dscto; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_virtual_dscto_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_virtual_dscto_label" style=""><span id="id_label_virtual_dscto"><?php echo $this->nm_new_label['virtual_dscto']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["virtual_dscto"]) &&  $this->nmgp_cmp_readonly["virtual_dscto"] == "on") { 

 ?>
<input type="hidden" name="virtual_dscto" value="<?php echo $this->form_encode_input($virtual_dscto) . "\">" . $virtual_dscto . ""; ?>
<?php } else { ?>
<span id="id_read_on_virtual_dscto" class="sc-ui-readonly-virtual_dscto css_virtual_dscto_line" style="<?php echo $sStyleReadLab_virtual_dscto; ?>"><?php echo $this->form_format_readonly("virtual_dscto", $this->form_encode_input($this->virtual_dscto)); ?></span><span id="id_read_off_virtual_dscto" class="css_read_off_virtual_dscto<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_virtual_dscto; ?>">
 <input class="sc-js-input scFormObjectOdd css_virtual_dscto_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_virtual_dscto" type=text name="virtual_dscto" value="<?php echo $this->form_encode_input($virtual_dscto) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=10"; } ?> alt="{datatype: 'decimal', maxLength: 11, precision: 2, decimalSep: '<?php echo str_replace("'", "\'", $this->field_config['virtual_dscto']['symbol_dec']); ?>', thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['virtual_dscto']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['virtual_dscto']['symbol_fmt']; ?>, manualDecimals: true, allowNegative: true, onlyNegative: false, negativePos: <?php echo (4 == $this->field_config['virtual_dscto']['format_neg'] ? "'suffix'" : "'prefix'") ?>, enterTab: true, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_virtual_dscto_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_virtual_dscto_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
   if (!isset($this->nm_new_label['vehiculo_placa']))
   {
       $this->nm_new_label['vehiculo_placa'] = "Vehículo";
   }
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $vehiculo_placa = $this->vehiculo_placa;
   $sStyleHidden_vehiculo_placa = '';
   if (isset($this->nmgp_cmp_hidden['vehiculo_placa']) && $this->nmgp_cmp_hidden['vehiculo_placa'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['vehiculo_placa']);
       $sStyleHidden_vehiculo_placa = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_vehiculo_placa = 'display: none;';
   $sStyleReadInp_vehiculo_placa = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['vehiculo_placa']) && $this->nmgp_cmp_readonly['vehiculo_placa'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['vehiculo_placa']);
       $sStyleReadLab_vehiculo_placa = '';
       $sStyleReadInp_vehiculo_placa = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['vehiculo_placa']) && $this->nmgp_cmp_hidden['vehiculo_placa'] == 'off') { $sc_hidden_yes++; ?>
<input type=hidden name="vehiculo_placa" value="<?php echo $this->form_encode_input($this->vehiculo_placa) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_vehiculo_placa_line" id="hidden_field_data_vehiculo_placa" style="<?php echo $sStyleHidden_vehiculo_placa; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_vehiculo_placa_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_vehiculo_placa_label" style=""><span id="id_label_vehiculo_placa"><?php echo $this->nm_new_label['vehiculo_placa']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["vehiculo_placa"]) &&  $this->nmgp_cmp_readonly["vehiculo_placa"] == "on") { 
 
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['causacion_sin_oc_mob']['Lookup_vehiculo_placa']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['causacion_sin_oc_mob']['Lookup_vehiculo_placa'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['causacion_sin_oc_mob']['Lookup_vehiculo_placa']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['causacion_sin_oc_mob']['Lookup_vehiculo_placa'] = array(); 
}
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['causacion_sin_oc_mob']['Lookup_vehiculo_placa']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['causacion_sin_oc_mob']['Lookup_vehiculo_placa'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['causacion_sin_oc_mob']['Lookup_vehiculo_placa']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['causacion_sin_oc_mob']['Lookup_vehiculo_placa'] = array(); 
    }

   $old_value_fechacausacion = $this->fechacausacion;
   $old_value_fechacausacion_hora = $this->fechacausacion_hora;
   $old_value_fecha_limite = $this->fecha_limite;
   $old_value_proveedorid = $this->proveedorid;
   $old_value_fecha_facturap = $this->fecha_facturap;
   $old_value_cond_pago = $this->cond_pago;
   $old_value_dpp_porcentaje = $this->dpp_porcentaje;
   $old_value_por_dsctogeneral = $this->por_dsctogeneral;
   $old_value_prov_mandante = $this->prov_mandante;
   $old_value_anticipos_pendientes = $this->anticipos_pendientes;
   $old_value_anticipo = $this->anticipo;
   $old_value_rete_laboral = $this->rete_laboral;
   $old_value_cant_items = $this->cant_items;
   $old_value_retefuente = $this->retefuente;
   $old_value_reteiva = $this->reteiva;
   $old_value_reteica = $this->reteica;
   $old_value_valorbruto = $this->valorbruto;
   $old_value_descuento = $this->descuento;
   $old_value_base_calculo = $this->base_calculo;
   $old_value_iva = $this->iva;
   $old_value_imp_consumo = $this->imp_consumo;
   $old_value_sobretasa = $this->sobretasa;
   $old_value_dscto_condicionado = $this->dscto_condicionado;
   $old_value_total = $this->total;
   $old_value_total_debito = $this->total_debito;
   $old_value_total_credito = $this->total_credito;
   $old_value_ajuste_pos = $this->ajuste_pos;
   $old_value_ajuste_neg = $this->ajuste_neg;
   $old_value_virtual_art = $this->virtual_art;
   $old_value_exs = $this->exs;
   $old_value_virtual_valor = $this->virtual_valor;
   $old_value_virtual_dscto = $this->virtual_dscto;
   $old_value_virtual_fechav = $this->virtual_fechav;
   $old_value_flete = $this->flete;
   $old_value_flete_contra = $this->flete_contra;
   $old_value_identificaoc = $this->identificaoc;
   $old_value_seguro = $this->seguro;
   $old_value_dpp = $this->dpp;
   $old_value_state = $this->state;
   $old_value_acarreos = $this->acarreos;
   $old_value_id = $this->id;
   $old_value_estado = $this->estado;
   $old_value_saldo_credito = $this->saldo_credito;
   $old_value_ccostos = $this->ccostos;
   $old_value_pedido = $this->pedido;
   $this->nm_tira_formatacao();
   $this->nm_converte_datas(false);


   $unformatted_value_fechacausacion = $this->fechacausacion;
   $unformatted_value_fechacausacion_hora = $this->fechacausacion_hora;
   $unformatted_value_fecha_limite = $this->fecha_limite;
   $unformatted_value_proveedorid = $this->proveedorid;
   $unformatted_value_fecha_facturap = $this->fecha_facturap;
   $unformatted_value_cond_pago = $this->cond_pago;
   $unformatted_value_dpp_porcentaje = $this->dpp_porcentaje;
   $unformatted_value_por_dsctogeneral = $this->por_dsctogeneral;
   $unformatted_value_prov_mandante = $this->prov_mandante;
   $unformatted_value_anticipos_pendientes = $this->anticipos_pendientes;
   $unformatted_value_anticipo = $this->anticipo;
   $unformatted_value_rete_laboral = $this->rete_laboral;
   $unformatted_value_cant_items = $this->cant_items;
   $unformatted_value_retefuente = $this->retefuente;
   $unformatted_value_reteiva = $this->reteiva;
   $unformatted_value_reteica = $this->reteica;
   $unformatted_value_valorbruto = $this->valorbruto;
   $unformatted_value_descuento = $this->descuento;
   $unformatted_value_base_calculo = $this->base_calculo;
   $unformatted_value_iva = $this->iva;
   $unformatted_value_imp_consumo = $this->imp_consumo;
   $unformatted_value_sobretasa = $this->sobretasa;
   $unformatted_value_dscto_condicionado = $this->dscto_condicionado;
   $unformatted_value_total = $this->total;
   $unformatted_value_total_debito = $this->total_debito;
   $unformatted_value_total_credito = $this->total_credito;
   $unformatted_value_ajuste_pos = $this->ajuste_pos;
   $unformatted_value_ajuste_neg = $this->ajuste_neg;
   $unformatted_value_virtual_art = $this->virtual_art;
   $unformatted_value_exs = $this->exs;
   $unformatted_value_virtual_valor = $this->virtual_valor;
   $unformatted_value_virtual_dscto = $this->virtual_dscto;
   $unformatted_value_virtual_fechav = $this->virtual_fechav;
   $unformatted_value_flete = $this->flete;
   $unformatted_value_flete_contra = $this->flete_contra;
   $unformatted_value_identificaoc = $this->identificaoc;
   $unformatted_value_seguro = $this->seguro;
   $unformatted_value_dpp = $this->dpp;
   $unformatted_value_state = $this->state;
   $unformatted_value_acarreos = $this->acarreos;
   $unformatted_value_id = $this->id;
   $unformatted_value_estado = $this->estado;
   $unformatted_value_saldo_credito = $this->saldo_credito;
   $unformatted_value_ccostos = $this->ccostos;
   $unformatted_value_pedido = $this->pedido;

   $redondear_total_val_str = "";
   if (!empty($this->redondear_total))
   {
       if (is_array($this->redondear_total))
       {
           $Tmp_array = $this->redondear_total;
       }
       else
       {
           $Tmp_array = explode(";", $this->redondear_total);
       }
       $redondear_total_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $redondear_total_val_str)
          {
             $redondear_total_val_str .= ", ";
          }
          $redondear_total_val_str .= $Tmp_val_cmp;
       }
   }
   $compras_multisede_val_str = "";
   if (!empty($this->compras_multisede))
   {
       if (is_array($this->compras_multisede))
       {
           $Tmp_array = $this->compras_multisede;
       }
       else
       {
           $Tmp_array = explode(";", $this->compras_multisede);
       }
       $compras_multisede_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $compras_multisede_val_str)
          {
             $compras_multisede_val_str .= ", ";
          }
          $compras_multisede_val_str .= $Tmp_val_cmp;
       }
   }
   $nm_comando = "SELECT id_vehiculo, placa  FROM vehiculos  ORDER BY placa";

   $this->fechacausacion = $old_value_fechacausacion;
   $this->fechacausacion_hora = $old_value_fechacausacion_hora;
   $this->fecha_limite = $old_value_fecha_limite;
   $this->proveedorid = $old_value_proveedorid;
   $this->fecha_facturap = $old_value_fecha_facturap;
   $this->cond_pago = $old_value_cond_pago;
   $this->dpp_porcentaje = $old_value_dpp_porcentaje;
   $this->por_dsctogeneral = $old_value_por_dsctogeneral;
   $this->prov_mandante = $old_value_prov_mandante;
   $this->anticipos_pendientes = $old_value_anticipos_pendientes;
   $this->anticipo = $old_value_anticipo;
   $this->rete_laboral = $old_value_rete_laboral;
   $this->cant_items = $old_value_cant_items;
   $this->retefuente = $old_value_retefuente;
   $this->reteiva = $old_value_reteiva;
   $this->reteica = $old_value_reteica;
   $this->valorbruto = $old_value_valorbruto;
   $this->descuento = $old_value_descuento;
   $this->base_calculo = $old_value_base_calculo;
   $this->iva = $old_value_iva;
   $this->imp_consumo = $old_value_imp_consumo;
   $this->sobretasa = $old_value_sobretasa;
   $this->dscto_condicionado = $old_value_dscto_condicionado;
   $this->total = $old_value_total;
   $this->total_debito = $old_value_total_debito;
   $this->total_credito = $old_value_total_credito;
   $this->ajuste_pos = $old_value_ajuste_pos;
   $this->ajuste_neg = $old_value_ajuste_neg;
   $this->virtual_art = $old_value_virtual_art;
   $this->exs = $old_value_exs;
   $this->virtual_valor = $old_value_virtual_valor;
   $this->virtual_dscto = $old_value_virtual_dscto;
   $this->virtual_fechav = $old_value_virtual_fechav;
   $this->flete = $old_value_flete;
   $this->flete_contra = $old_value_flete_contra;
   $this->identificaoc = $old_value_identificaoc;
   $this->seguro = $old_value_seguro;
   $this->dpp = $old_value_dpp;
   $this->state = $old_value_state;
   $this->acarreos = $old_value_acarreos;
   $this->id = $old_value_id;
   $this->estado = $old_value_estado;
   $this->saldo_credito = $old_value_saldo_credito;
   $this->ccostos = $old_value_ccostos;
   $this->pedido = $old_value_pedido;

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
              $_SESSION['sc_session'][$this->Ini->sc_page]['causacion_sin_oc_mob']['Lookup_vehiculo_placa'][] = $rs->fields[0];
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
   $vehiculo_placa_look = ""; 
   $todox = str_replace("?#?@?#?", "?#?@ ?#?", trim($nmgp_def_dados)) ; 
   $todo  = explode("?@?", $todox) ; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->vehiculo_placa_1))
          {
              foreach ($this->vehiculo_placa_1 as $tmp_vehiculo_placa)
              {
                  if (trim($tmp_vehiculo_placa) === trim($cadaselect[1])) { $vehiculo_placa_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->vehiculo_placa) === trim($cadaselect[1])) { $vehiculo_placa_look .= $cadaselect[0]; } 
          $x++; 
   }

?>
<input type="hidden" name="vehiculo_placa" value="<?php echo $this->form_encode_input($vehiculo_placa) . "\">" . $vehiculo_placa_look . ""; ?>
<?php } else { ?>
<?php
   $todo = $this->Form_lookup_vehiculo_placa();
   $x = 0 ; 
   $vehiculo_placa_look = ""; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->vehiculo_placa_1))
          {
              foreach ($this->vehiculo_placa_1 as $tmp_vehiculo_placa)
              {
                  if (trim($tmp_vehiculo_placa) === trim($cadaselect[1])) { $vehiculo_placa_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->vehiculo_placa) === trim($cadaselect[1])) { $vehiculo_placa_look .= $cadaselect[0]; } 
          $x++; 
   }
          if (empty($vehiculo_placa_look))
          {
              $vehiculo_placa_look = $this->vehiculo_placa;
          }
   $x = 0; 
   echo "<span id=\"id_read_on_vehiculo_placa\" class=\"css_vehiculo_placa_line\" style=\"" .  $sStyleReadLab_vehiculo_placa . "\">" . $this->form_format_readonly("vehiculo_placa", $this->form_encode_input($vehiculo_placa_look)) . "</span><span id=\"id_read_off_vehiculo_placa\" class=\"css_read_off_vehiculo_placa" . $this->classes_100perc_fields['span_input'] . "\" style=\"white-space: nowrap; " . $sStyleReadInp_vehiculo_placa . "\">";
   echo " <span id=\"idAjaxSelect_vehiculo_placa\" class=\"" . $this->classes_100perc_fields['span_select'] . "\"><select class=\"sc-js-input scFormObjectOdd css_vehiculo_placa_obj" . $this->classes_100perc_fields['input'] . "\" style=\"\" id=\"id_sc_field_vehiculo_placa\" name=\"vehiculo_placa\" size=\"1\" alt=\"{type: 'select', enterTab: true}\">" ; 
   echo "\r" ; 
   $_SESSION['sc_session'][$this->Ini->sc_page]['causacion_sin_oc_mob']['Lookup_vehiculo_placa'][] = ''; 
   echo "  <option value=\"\">" . str_replace("<", "&lt;"," ") . "</option>" ; 
   while (!empty($todo[$x]) && !$nm_nao_carga) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          echo "  <option value=\"$cadaselect[1]\"" ; 
          if (trim($this->vehiculo_placa) === trim($cadaselect[1])) 
          {
              echo " selected" ; 
          }
          if (strtoupper($cadaselect[2]) == "S") 
          {
              if (empty($this->vehiculo_placa)) 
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
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_vehiculo_placa_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_vehiculo_placa_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['btn_articulo_atributos']))
    {
        $this->nm_new_label['btn_articulo_atributos'] = "";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $btn_articulo_atributos = $this->btn_articulo_atributos;
   $sStyleHidden_btn_articulo_atributos = '';
   if (isset($this->nmgp_cmp_hidden['btn_articulo_atributos']) && $this->nmgp_cmp_hidden['btn_articulo_atributos'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['btn_articulo_atributos']);
       $sStyleHidden_btn_articulo_atributos = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_btn_articulo_atributos = 'display: none;';
   $sStyleReadInp_btn_articulo_atributos = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['btn_articulo_atributos']) && $this->nmgp_cmp_readonly['btn_articulo_atributos'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['btn_articulo_atributos']);
       $sStyleReadLab_btn_articulo_atributos = '';
       $sStyleReadInp_btn_articulo_atributos = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['btn_articulo_atributos']) && $this->nmgp_cmp_hidden['btn_articulo_atributos'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="btn_articulo_atributos" value="<?php echo $this->form_encode_input($btn_articulo_atributos) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_btn_articulo_atributos_line" id="hidden_field_data_btn_articulo_atributos" style="<?php echo $sStyleHidden_btn_articulo_atributos; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_btn_articulo_atributos_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_btn_articulo_atributos_label" style=""><span id="id_label_btn_articulo_atributos"><?php echo $this->nm_new_label['btn_articulo_atributos']; ?></span></span><br><span id="id_read_on_btn_articulo_atributos css_btn_articulo_atributos_line" style="<?php echo $sStyleReadLab_btn_articulo_atributos; ?>"><?php echo $fieldContent; ?></span><span id="id_read_off_btn_articulo_atributos" class="css_read_off_btn_articulo_atributos" style="<?php echo $sStyleReadInp_btn_articulo_atributos; ?>"><span id="id_ajax_label_btn_articulo_atributos"><?php echo $btn_articulo_atributos?></span>
</span><input type="hidden" name="btn_articulo_atributos" value="<?php echo $this->form_encode_input($btn_articulo_atributos); ?>">
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_btn_articulo_atributos_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_btn_articulo_atributos_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['btn_articulo_atributos_vehiculo']))
    {
        $this->nm_new_label['btn_articulo_atributos_vehiculo'] = "";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $btn_articulo_atributos_vehiculo = $this->btn_articulo_atributos_vehiculo;
   $sStyleHidden_btn_articulo_atributos_vehiculo = '';
   if (isset($this->nmgp_cmp_hidden['btn_articulo_atributos_vehiculo']) && $this->nmgp_cmp_hidden['btn_articulo_atributos_vehiculo'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['btn_articulo_atributos_vehiculo']);
       $sStyleHidden_btn_articulo_atributos_vehiculo = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_btn_articulo_atributos_vehiculo = 'display: none;';
   $sStyleReadInp_btn_articulo_atributos_vehiculo = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['btn_articulo_atributos_vehiculo']) && $this->nmgp_cmp_readonly['btn_articulo_atributos_vehiculo'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['btn_articulo_atributos_vehiculo']);
       $sStyleReadLab_btn_articulo_atributos_vehiculo = '';
       $sStyleReadInp_btn_articulo_atributos_vehiculo = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['btn_articulo_atributos_vehiculo']) && $this->nmgp_cmp_hidden['btn_articulo_atributos_vehiculo'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="btn_articulo_atributos_vehiculo" value="<?php echo $this->form_encode_input($btn_articulo_atributos_vehiculo) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_btn_articulo_atributos_vehiculo_line" id="hidden_field_data_btn_articulo_atributos_vehiculo" style="<?php echo $sStyleHidden_btn_articulo_atributos_vehiculo; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_btn_articulo_atributos_vehiculo_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_btn_articulo_atributos_vehiculo_label" style=""><span id="id_label_btn_articulo_atributos_vehiculo"><?php echo $this->nm_new_label['btn_articulo_atributos_vehiculo']; ?></span></span><br><span id="id_read_on_btn_articulo_atributos_vehiculo css_btn_articulo_atributos_vehiculo_line" style="<?php echo $sStyleReadLab_btn_articulo_atributos_vehiculo; ?>"><?php echo $fieldContent; ?></span><span id="id_read_off_btn_articulo_atributos_vehiculo" class="css_read_off_btn_articulo_atributos_vehiculo" style="<?php echo $sStyleReadInp_btn_articulo_atributos_vehiculo; ?>"><span id="id_ajax_label_btn_articulo_atributos_vehiculo"><?php echo $btn_articulo_atributos_vehiculo?></span>
</span><input type="hidden" name="btn_articulo_atributos_vehiculo" value="<?php echo $this->form_encode_input($btn_articulo_atributos_vehiculo); ?>">
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_btn_articulo_atributos_vehiculo_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_btn_articulo_atributos_vehiculo_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['virtual_lote']))
    {
        $this->nm_new_label['virtual_lote'] = "Lote / Serie No.";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $virtual_lote = $this->virtual_lote;
   $sStyleHidden_virtual_lote = '';
   if (isset($this->nmgp_cmp_hidden['virtual_lote']) && $this->nmgp_cmp_hidden['virtual_lote'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['virtual_lote']);
       $sStyleHidden_virtual_lote = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_virtual_lote = 'display: none;';
   $sStyleReadInp_virtual_lote = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['virtual_lote']) && $this->nmgp_cmp_readonly['virtual_lote'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['virtual_lote']);
       $sStyleReadLab_virtual_lote = '';
       $sStyleReadInp_virtual_lote = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['virtual_lote']) && $this->nmgp_cmp_hidden['virtual_lote'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="virtual_lote" value="<?php echo $this->form_encode_input($virtual_lote) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_virtual_lote_line" id="hidden_field_data_virtual_lote" style="<?php echo $sStyleHidden_virtual_lote; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_virtual_lote_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_virtual_lote_label" style=""><span id="id_label_virtual_lote"><?php echo $this->nm_new_label['virtual_lote']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["virtual_lote"]) &&  $this->nmgp_cmp_readonly["virtual_lote"] == "on") { 

 ?>
<input type="hidden" name="virtual_lote" value="<?php echo $this->form_encode_input($virtual_lote) . "\">" . $virtual_lote . ""; ?>
<?php } else { ?>
<span id="id_read_on_virtual_lote" class="sc-ui-readonly-virtual_lote css_virtual_lote_line" style="<?php echo $sStyleReadLab_virtual_lote; ?>"><?php echo $this->form_format_readonly("virtual_lote", $this->form_encode_input($this->virtual_lote)); ?></span><span id="id_read_off_virtual_lote" class="css_read_off_virtual_lote<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_virtual_lote; ?>">
 <input class="sc-js-input scFormObjectOdd css_virtual_lote_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_virtual_lote" type=text name="virtual_lote" value="<?php echo $this->form_encode_input($virtual_lote) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=10"; } ?> maxlength=20 alt="{datatype: 'text', maxLength: 20, allowedChars: '<?php echo $this->allowedCharsCharset("") ?>', lettersCase: '', enterTab: true, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_virtual_lote_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_virtual_lote_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['virtual_fechav']))
    {
        $this->nm_new_label['virtual_fechav'] = "Fecha Vence";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $virtual_fechav = $this->virtual_fechav;
   $sStyleHidden_virtual_fechav = '';
   if (isset($this->nmgp_cmp_hidden['virtual_fechav']) && $this->nmgp_cmp_hidden['virtual_fechav'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['virtual_fechav']);
       $sStyleHidden_virtual_fechav = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_virtual_fechav = 'display: none;';
   $sStyleReadInp_virtual_fechav = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['virtual_fechav']) && $this->nmgp_cmp_readonly['virtual_fechav'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['virtual_fechav']);
       $sStyleReadLab_virtual_fechav = '';
       $sStyleReadInp_virtual_fechav = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['virtual_fechav']) && $this->nmgp_cmp_hidden['virtual_fechav'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="virtual_fechav" value="<?php echo $this->form_encode_input($virtual_fechav) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_virtual_fechav_line" id="hidden_field_data_virtual_fechav" style="<?php echo $sStyleHidden_virtual_fechav; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_virtual_fechav_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_virtual_fechav_label" style=""><span id="id_label_virtual_fechav"><?php echo $this->nm_new_label['virtual_fechav']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["virtual_fechav"]) &&  $this->nmgp_cmp_readonly["virtual_fechav"] == "on") { 

 ?>
<input type="hidden" name="virtual_fechav" value="<?php echo $this->form_encode_input($virtual_fechav) . "\">" . $virtual_fechav . ""; ?>
<?php } else { ?>
<span id="id_read_on_virtual_fechav" class="sc-ui-readonly-virtual_fechav css_virtual_fechav_line" style="<?php echo $sStyleReadLab_virtual_fechav; ?>"><?php echo $this->form_format_readonly("virtual_fechav", $this->form_encode_input($virtual_fechav)); ?></span><span id="id_read_off_virtual_fechav" class="css_read_off_virtual_fechav<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_virtual_fechav; ?>"><?php
$tmp_form_data = $this->field_config['virtual_fechav']['date_format'];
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

 <input class="sc-js-input scFormObjectOdd css_virtual_fechav_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_virtual_fechav" type=text name="virtual_fechav" value="<?php echo $this->form_encode_input($virtual_fechav) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=10"; } ?> alt="{datatype: 'date', dateSep: '<?php echo $this->field_config['virtual_fechav']['date_sep']; ?>', dateFormat: '<?php echo $this->field_config['virtual_fechav']['date_format']; ?>', enterTab: true, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span>
</span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_virtual_fechav_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_virtual_fechav_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
   if (!isset($this->nm_new_label['virtual_sub']))
   {
       $this->nm_new_label['virtual_sub'] = "Sub C.";
   }
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $virtual_sub = $this->virtual_sub;
   $sStyleHidden_virtual_sub = '';
   if (isset($this->nmgp_cmp_hidden['virtual_sub']) && $this->nmgp_cmp_hidden['virtual_sub'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['virtual_sub']);
       $sStyleHidden_virtual_sub = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_virtual_sub = 'display: none;';
   $sStyleReadInp_virtual_sub = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['virtual_sub']) && $this->nmgp_cmp_readonly['virtual_sub'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['virtual_sub']);
       $sStyleReadLab_virtual_sub = '';
       $sStyleReadInp_virtual_sub = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['virtual_sub']) && $this->nmgp_cmp_hidden['virtual_sub'] == 'off') { $sc_hidden_yes++; ?>
<input type=hidden name="virtual_sub" value="<?php echo $this->form_encode_input($this->virtual_sub) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_virtual_sub_line" id="hidden_field_data_virtual_sub" style="<?php echo $sStyleHidden_virtual_sub; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_virtual_sub_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_virtual_sub_label" style=""><span id="id_label_virtual_sub"><?php echo $this->nm_new_label['virtual_sub']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["virtual_sub"]) &&  $this->nmgp_cmp_readonly["virtual_sub"] == "on") { 
 
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['causacion_sin_oc_mob']['Lookup_virtual_sub']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['causacion_sin_oc_mob']['Lookup_virtual_sub'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['causacion_sin_oc_mob']['Lookup_virtual_sub']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['causacion_sin_oc_mob']['Lookup_virtual_sub'] = array(); 
}
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['causacion_sin_oc_mob']['Lookup_virtual_sub']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['causacion_sin_oc_mob']['Lookup_virtual_sub'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['causacion_sin_oc_mob']['Lookup_virtual_sub']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['causacion_sin_oc_mob']['Lookup_virtual_sub'] = array(); 
    }

   $old_value_fechacausacion = $this->fechacausacion;
   $old_value_fechacausacion_hora = $this->fechacausacion_hora;
   $old_value_fecha_limite = $this->fecha_limite;
   $old_value_proveedorid = $this->proveedorid;
   $old_value_fecha_facturap = $this->fecha_facturap;
   $old_value_cond_pago = $this->cond_pago;
   $old_value_dpp_porcentaje = $this->dpp_porcentaje;
   $old_value_por_dsctogeneral = $this->por_dsctogeneral;
   $old_value_prov_mandante = $this->prov_mandante;
   $old_value_anticipos_pendientes = $this->anticipos_pendientes;
   $old_value_anticipo = $this->anticipo;
   $old_value_rete_laboral = $this->rete_laboral;
   $old_value_cant_items = $this->cant_items;
   $old_value_retefuente = $this->retefuente;
   $old_value_reteiva = $this->reteiva;
   $old_value_reteica = $this->reteica;
   $old_value_valorbruto = $this->valorbruto;
   $old_value_descuento = $this->descuento;
   $old_value_base_calculo = $this->base_calculo;
   $old_value_iva = $this->iva;
   $old_value_imp_consumo = $this->imp_consumo;
   $old_value_sobretasa = $this->sobretasa;
   $old_value_dscto_condicionado = $this->dscto_condicionado;
   $old_value_total = $this->total;
   $old_value_total_debito = $this->total_debito;
   $old_value_total_credito = $this->total_credito;
   $old_value_ajuste_pos = $this->ajuste_pos;
   $old_value_ajuste_neg = $this->ajuste_neg;
   $old_value_virtual_art = $this->virtual_art;
   $old_value_exs = $this->exs;
   $old_value_virtual_valor = $this->virtual_valor;
   $old_value_virtual_dscto = $this->virtual_dscto;
   $old_value_virtual_fechav = $this->virtual_fechav;
   $old_value_flete = $this->flete;
   $old_value_flete_contra = $this->flete_contra;
   $old_value_identificaoc = $this->identificaoc;
   $old_value_seguro = $this->seguro;
   $old_value_dpp = $this->dpp;
   $old_value_state = $this->state;
   $old_value_acarreos = $this->acarreos;
   $old_value_id = $this->id;
   $old_value_estado = $this->estado;
   $old_value_saldo_credito = $this->saldo_credito;
   $old_value_ccostos = $this->ccostos;
   $old_value_pedido = $this->pedido;
   $this->nm_tira_formatacao();
   $this->nm_converte_datas(false);


   $unformatted_value_fechacausacion = $this->fechacausacion;
   $unformatted_value_fechacausacion_hora = $this->fechacausacion_hora;
   $unformatted_value_fecha_limite = $this->fecha_limite;
   $unformatted_value_proveedorid = $this->proveedorid;
   $unformatted_value_fecha_facturap = $this->fecha_facturap;
   $unformatted_value_cond_pago = $this->cond_pago;
   $unformatted_value_dpp_porcentaje = $this->dpp_porcentaje;
   $unformatted_value_por_dsctogeneral = $this->por_dsctogeneral;
   $unformatted_value_prov_mandante = $this->prov_mandante;
   $unformatted_value_anticipos_pendientes = $this->anticipos_pendientes;
   $unformatted_value_anticipo = $this->anticipo;
   $unformatted_value_rete_laboral = $this->rete_laboral;
   $unformatted_value_cant_items = $this->cant_items;
   $unformatted_value_retefuente = $this->retefuente;
   $unformatted_value_reteiva = $this->reteiva;
   $unformatted_value_reteica = $this->reteica;
   $unformatted_value_valorbruto = $this->valorbruto;
   $unformatted_value_descuento = $this->descuento;
   $unformatted_value_base_calculo = $this->base_calculo;
   $unformatted_value_iva = $this->iva;
   $unformatted_value_imp_consumo = $this->imp_consumo;
   $unformatted_value_sobretasa = $this->sobretasa;
   $unformatted_value_dscto_condicionado = $this->dscto_condicionado;
   $unformatted_value_total = $this->total;
   $unformatted_value_total_debito = $this->total_debito;
   $unformatted_value_total_credito = $this->total_credito;
   $unformatted_value_ajuste_pos = $this->ajuste_pos;
   $unformatted_value_ajuste_neg = $this->ajuste_neg;
   $unformatted_value_virtual_art = $this->virtual_art;
   $unformatted_value_exs = $this->exs;
   $unformatted_value_virtual_valor = $this->virtual_valor;
   $unformatted_value_virtual_dscto = $this->virtual_dscto;
   $unformatted_value_virtual_fechav = $this->virtual_fechav;
   $unformatted_value_flete = $this->flete;
   $unformatted_value_flete_contra = $this->flete_contra;
   $unformatted_value_identificaoc = $this->identificaoc;
   $unformatted_value_seguro = $this->seguro;
   $unformatted_value_dpp = $this->dpp;
   $unformatted_value_state = $this->state;
   $unformatted_value_acarreos = $this->acarreos;
   $unformatted_value_id = $this->id;
   $unformatted_value_estado = $this->estado;
   $unformatted_value_saldo_credito = $this->saldo_credito;
   $unformatted_value_ccostos = $this->ccostos;
   $unformatted_value_pedido = $this->pedido;

   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_sybase))
   {
       $nm_comando = "SELECT id, codigo + '  ' + nombre  FROM empresa_subcentrocosto  where estado=0 ORDER BY codigo, nombre";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mysql))
   {
       $nm_comando = "SELECT id, concat(codigo,'  ', nombre)  FROM empresa_subcentrocosto  where estado=0 ORDER BY codigo, nombre";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))
   {
       $nm_comando = "SELECT id, codigo&'  '&nombre  FROM empresa_subcentrocosto  where estado=0 ORDER BY codigo, nombre";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_postgres))
   {
       $nm_comando = "SELECT id, codigo||'  '||nombre  FROM empresa_subcentrocosto  where estado=0 ORDER BY codigo, nombre";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
   {
       $nm_comando = "SELECT id, codigo + '  ' + nombre  FROM empresa_subcentrocosto  where estado=0 ORDER BY codigo, nombre";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_db2))
   {
       $nm_comando = "SELECT id, codigo||'  '||nombre  FROM empresa_subcentrocosto  where estado=0 ORDER BY codigo, nombre";
   }
   else
   {
       $nm_comando = "SELECT id, codigo||'  '||nombre  FROM empresa_subcentrocosto  where estado=0 ORDER BY codigo, nombre";
   }

   $this->fechacausacion = $old_value_fechacausacion;
   $this->fechacausacion_hora = $old_value_fechacausacion_hora;
   $this->fecha_limite = $old_value_fecha_limite;
   $this->proveedorid = $old_value_proveedorid;
   $this->fecha_facturap = $old_value_fecha_facturap;
   $this->cond_pago = $old_value_cond_pago;
   $this->dpp_porcentaje = $old_value_dpp_porcentaje;
   $this->por_dsctogeneral = $old_value_por_dsctogeneral;
   $this->prov_mandante = $old_value_prov_mandante;
   $this->anticipos_pendientes = $old_value_anticipos_pendientes;
   $this->anticipo = $old_value_anticipo;
   $this->rete_laboral = $old_value_rete_laboral;
   $this->cant_items = $old_value_cant_items;
   $this->retefuente = $old_value_retefuente;
   $this->reteiva = $old_value_reteiva;
   $this->reteica = $old_value_reteica;
   $this->valorbruto = $old_value_valorbruto;
   $this->descuento = $old_value_descuento;
   $this->base_calculo = $old_value_base_calculo;
   $this->iva = $old_value_iva;
   $this->imp_consumo = $old_value_imp_consumo;
   $this->sobretasa = $old_value_sobretasa;
   $this->dscto_condicionado = $old_value_dscto_condicionado;
   $this->total = $old_value_total;
   $this->total_debito = $old_value_total_debito;
   $this->total_credito = $old_value_total_credito;
   $this->ajuste_pos = $old_value_ajuste_pos;
   $this->ajuste_neg = $old_value_ajuste_neg;
   $this->virtual_art = $old_value_virtual_art;
   $this->exs = $old_value_exs;
   $this->virtual_valor = $old_value_virtual_valor;
   $this->virtual_dscto = $old_value_virtual_dscto;
   $this->virtual_fechav = $old_value_virtual_fechav;
   $this->flete = $old_value_flete;
   $this->flete_contra = $old_value_flete_contra;
   $this->identificaoc = $old_value_identificaoc;
   $this->seguro = $old_value_seguro;
   $this->dpp = $old_value_dpp;
   $this->state = $old_value_state;
   $this->acarreos = $old_value_acarreos;
   $this->id = $old_value_id;
   $this->estado = $old_value_estado;
   $this->saldo_credito = $old_value_saldo_credito;
   $this->ccostos = $old_value_ccostos;
   $this->pedido = $old_value_pedido;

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
              $_SESSION['sc_session'][$this->Ini->sc_page]['causacion_sin_oc_mob']['Lookup_virtual_sub'][] = $rs->fields[0];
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
   $virtual_sub_look = ""; 
   $todox = str_replace("?#?@?#?", "?#?@ ?#?", trim($nmgp_def_dados)) ; 
   $todo  = explode("?@?", $todox) ; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->virtual_sub_1))
          {
              foreach ($this->virtual_sub_1 as $tmp_virtual_sub)
              {
                  if (trim($tmp_virtual_sub) === trim($cadaselect[1])) { $virtual_sub_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->virtual_sub) === trim($cadaselect[1])) { $virtual_sub_look .= $cadaselect[0]; } 
          $x++; 
   }

?>
<input type="hidden" name="virtual_sub" value="<?php echo $this->form_encode_input($virtual_sub) . "\">" . $virtual_sub_look . ""; ?>
<?php } else { ?>
<?php
   $todo = $this->Form_lookup_virtual_sub();
   $x = 0 ; 
   $virtual_sub_look = ""; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->virtual_sub_1))
          {
              foreach ($this->virtual_sub_1 as $tmp_virtual_sub)
              {
                  if (trim($tmp_virtual_sub) === trim($cadaselect[1])) { $virtual_sub_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->virtual_sub) === trim($cadaselect[1])) { $virtual_sub_look .= $cadaselect[0]; } 
          $x++; 
   }
          if (empty($virtual_sub_look))
          {
              $virtual_sub_look = $this->virtual_sub;
          }
   $x = 0; 
   echo "<span id=\"id_read_on_virtual_sub\" class=\"css_virtual_sub_line\" style=\"" .  $sStyleReadLab_virtual_sub . "\">" . $this->form_format_readonly("virtual_sub", $this->form_encode_input($virtual_sub_look)) . "</span><span id=\"id_read_off_virtual_sub\" class=\"css_read_off_virtual_sub" . $this->classes_100perc_fields['span_input'] . "\" style=\"white-space: nowrap; " . $sStyleReadInp_virtual_sub . "\">";
   echo " <span id=\"idAjaxSelect_virtual_sub\" class=\"" . $this->classes_100perc_fields['span_select'] . "\"><select class=\"sc-js-input scFormObjectOdd css_virtual_sub_obj" . $this->classes_100perc_fields['input'] . "\" style=\"\" id=\"id_sc_field_virtual_sub\" name=\"virtual_sub\" size=\"1\" alt=\"{type: 'select', enterTab: true}\">" ; 
   echo "\r" ; 
   $_SESSION['sc_session'][$this->Ini->sc_page]['causacion_sin_oc_mob']['Lookup_virtual_sub'][] = '0'; 
   echo "  <option value=\"0\">" . str_replace("<", "&lt;"," ") . "</option>" ; 
   while (!empty($todo[$x]) && !$nm_nao_carga) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          echo "  <option value=\"$cadaselect[1]\"" ; 
          if (trim($this->virtual_sub) === trim($cadaselect[1])) 
          {
              echo " selected" ; 
          }
          if (strtoupper($cadaselect[2]) == "S") 
          {
              if (empty($this->virtual_sub)) 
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
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_virtual_sub_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_virtual_sub_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['boton_insertar']))
    {
        $this->nm_new_label['boton_insertar'] = "";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $boton_insertar = $this->boton_insertar;
   $sStyleHidden_boton_insertar = '';
   if (isset($this->nmgp_cmp_hidden['boton_insertar']) && $this->nmgp_cmp_hidden['boton_insertar'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['boton_insertar']);
       $sStyleHidden_boton_insertar = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_boton_insertar = 'display: none;';
   $sStyleReadInp_boton_insertar = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['boton_insertar']) && $this->nmgp_cmp_readonly['boton_insertar'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['boton_insertar']);
       $sStyleReadLab_boton_insertar = '';
       $sStyleReadInp_boton_insertar = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['boton_insertar']) && $this->nmgp_cmp_hidden['boton_insertar'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="boton_insertar" value="<?php echo $this->form_encode_input($boton_insertar) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_boton_insertar_line" id="hidden_field_data_boton_insertar" style="<?php echo $sStyleHidden_boton_insertar; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_boton_insertar_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_boton_insertar_label" style=""><span id="id_label_boton_insertar"><?php echo $this->nm_new_label['boton_insertar']; ?></span></span><br><span id="id_ajax_label_boton_insertar"><?php echo $boton_insertar?></span>
<input type="hidden" name="boton_insertar" value="<?php echo $this->form_encode_input($boton_insertar); ?>">
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_boton_insertar_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_boton_insertar_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['virtual_color']))
    {
        $this->nm_new_label['virtual_color'] = "Atributos Color";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $virtual_color = $this->virtual_color;
   if (!isset($this->nmgp_cmp_hidden['virtual_color']))
   {
       $this->nmgp_cmp_hidden['virtual_color'] = 'off';
   }
   $sStyleHidden_virtual_color = '';
   if (isset($this->nmgp_cmp_hidden['virtual_color']) && $this->nmgp_cmp_hidden['virtual_color'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['virtual_color']);
       $sStyleHidden_virtual_color = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_virtual_color = 'display: none;';
   $sStyleReadInp_virtual_color = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['virtual_color']) && $this->nmgp_cmp_readonly['virtual_color'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['virtual_color']);
       $sStyleReadLab_virtual_color = '';
       $sStyleReadInp_virtual_color = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['virtual_color']) && $this->nmgp_cmp_hidden['virtual_color'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="virtual_color" value="<?php echo $this->form_encode_input($virtual_color) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_virtual_color_line" id="hidden_field_data_virtual_color" style="<?php echo $sStyleHidden_virtual_color; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_virtual_color_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_virtual_color_label" style=""><span id="id_label_virtual_color"><?php echo $this->nm_new_label['virtual_color']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["virtual_color"]) &&  $this->nmgp_cmp_readonly["virtual_color"] == "on") { 

 ?>
<input type="hidden" name="virtual_color" value="<?php echo $this->form_encode_input($virtual_color) . "\">" . $virtual_color . ""; ?>
<?php } else { ?>
<span id="id_read_on_virtual_color" class="sc-ui-readonly-virtual_color css_virtual_color_line" style="<?php echo $sStyleReadLab_virtual_color; ?>"><?php echo $this->form_format_readonly("virtual_color", $this->form_encode_input($this->virtual_color)); ?></span><span id="id_read_off_virtual_color" class="css_read_off_virtual_color<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_virtual_color; ?>">
 <input class="sc-js-input scFormObjectOdd css_virtual_color_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_virtual_color" type=text name="virtual_color" value="<?php echo $this->form_encode_input($virtual_color) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=10"; } ?> maxlength=20 alt="{datatype: 'text', maxLength: 20, allowedChars: '<?php echo $this->allowedCharsCharset("") ?>', lettersCase: '', enterTab: true, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_virtual_color_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_virtual_color_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 






<?php $sStyleHidden_virtual_color_dumb = ('' == $sStyleHidden_virtual_color) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_virtual_color_dumb" style="<?php echo $sStyleHidden_virtual_color_dumb; ?>"></TD>
   </tr>
<?php $sc_hidden_no = 1; ?>
</TABLE></div><!-- bloco_f -->
   </td>
   </tr></table>
   <a name="bloco_5"></a>
   <table width="100%" height="100%" cellpadding="0" cellspacing=0><tr valign="top"><td width="100%" height="">
<div id="div_hidden_bloco_5"><!-- bloco_c -->
<TABLE align="center" id="hidden_bloco_5" class="scFormTable<?php echo $this->classes_100perc_fields['table'] ?>" width="100%" style="height: 100%; border-style: none;"><?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['detalle_causa']))
    {
        $this->nm_new_label['detalle_causa'] = "";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $detalle_causa = $this->detalle_causa;
   $sStyleHidden_detalle_causa = '';
   if (isset($this->nmgp_cmp_hidden['detalle_causa']) && $this->nmgp_cmp_hidden['detalle_causa'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['detalle_causa']);
       $sStyleHidden_detalle_causa = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_detalle_causa = 'display: none;';
   $sStyleReadInp_detalle_causa = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['detalle_causa']) && $this->nmgp_cmp_readonly['detalle_causa'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['detalle_causa']);
       $sStyleReadLab_detalle_causa = '';
       $sStyleReadInp_detalle_causa = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['detalle_causa']) && $this->nmgp_cmp_hidden['detalle_causa'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="detalle_causa" value="<?php echo $this->form_encode_input($detalle_causa) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_detalle_causa_line" id="hidden_field_data_detalle_causa" style="<?php echo $sStyleHidden_detalle_causa; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td width="100%" class="scFormDataFontOdd css_detalle_causa_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_detalle_causa_label" style=""><span id="id_label_detalle_causa"><?php echo $this->nm_new_label['detalle_causa']; ?></span></span><br>
<?php
 if (isset($_SESSION['scriptcase']['dashboard_scinit'][ $_SESSION['sc_session'][$this->Ini->sc_page]['causacion_sin_oc_mob']['dashboard_info']['dashboard_app'] ][ $this->Ini->sc_lig_target['C_@scinf_detalle_causa'] ]) && '' != $_SESSION['scriptcase']['dashboard_scinit'][ $_SESSION['sc_session'][$this->Ini->sc_page]['causacion_sin_oc_mob']['dashboard_info']['dashboard_app'] ][ $this->Ini->sc_lig_target['C_@scinf_detalle_causa'] ]) {
     $_SESSION['sc_session'][$this->Ini->sc_page]['causacion_sin_oc_mob']['detalle_causacion_sin_oc_rename_mob_script_case_init'] = $_SESSION['scriptcase']['dashboard_scinit'][ $_SESSION['sc_session'][$this->Ini->sc_page]['causacion_sin_oc_mob']['dashboard_info']['dashboard_app'] ][ $this->Ini->sc_lig_target['C_@scinf_detalle_causa'] ];
 }
 else {
     $_SESSION['sc_session'][$this->Ini->sc_page]['causacion_sin_oc_mob']['detalle_causacion_sin_oc_rename_mob_script_case_init'] = $this->Ini->sc_page;
 }
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['causacion_sin_oc_mob']['detalle_causacion_sin_oc_rename_mob_script_case_init'] ]['detalle_causacion_sin_oc_rename_mob']['embutida_proc']  = false;
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['causacion_sin_oc_mob']['detalle_causacion_sin_oc_rename_mob_script_case_init'] ]['detalle_causacion_sin_oc_rename_mob']['embutida_form']  = true;
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['causacion_sin_oc_mob']['detalle_causacion_sin_oc_rename_mob_script_case_init'] ]['detalle_causacion_sin_oc_rename_mob']['embutida_call']  = true;
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['causacion_sin_oc_mob']['detalle_causacion_sin_oc_rename_mob_script_case_init'] ]['detalle_causacion_sin_oc_rename_mob']['embutida_multi'] = false;
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['causacion_sin_oc_mob']['detalle_causacion_sin_oc_rename_mob_script_case_init'] ]['detalle_causacion_sin_oc_rename_mob']['embutida_liga_form_insert'] = 'on';
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['causacion_sin_oc_mob']['detalle_causacion_sin_oc_rename_mob_script_case_init'] ]['detalle_causacion_sin_oc_rename_mob']['embutida_liga_form_update'] = 'on';
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['causacion_sin_oc_mob']['detalle_causacion_sin_oc_rename_mob_script_case_init'] ]['detalle_causacion_sin_oc_rename_mob']['embutida_liga_form_delete'] = 'on';
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['causacion_sin_oc_mob']['detalle_causacion_sin_oc_rename_mob_script_case_init'] ]['detalle_causacion_sin_oc_rename_mob']['embutida_liga_form_btn_nav'] = 'off';
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['causacion_sin_oc_mob']['detalle_causacion_sin_oc_rename_mob_script_case_init'] ]['detalle_causacion_sin_oc_rename_mob']['embutida_liga_grid_edit'] = 'on';
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['causacion_sin_oc_mob']['detalle_causacion_sin_oc_rename_mob_script_case_init'] ]['detalle_causacion_sin_oc_rename_mob']['embutida_liga_grid_edit_link'] = 'on';
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['causacion_sin_oc_mob']['detalle_causacion_sin_oc_rename_mob_script_case_init'] ]['detalle_causacion_sin_oc_rename_mob']['embutida_liga_qtd_reg'] = '80';
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['causacion_sin_oc_mob']['detalle_causacion_sin_oc_rename_mob_script_case_init'] ]['detalle_causacion_sin_oc_rename_mob']['embutida_liga_tp_pag'] = 'total';
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['causacion_sin_oc_mob']['detalle_causacion_sin_oc_rename_mob_script_case_init'] ]['detalle_causacion_sin_oc_rename_mob']['embutida_parms'] = "NM_btn_insert*scinS*scoutNM_btn_update*scinS*scoutNM_btn_delete*scinS*scoutNM_btn_navega*scinN*scout";
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['causacion_sin_oc_mob']['detalle_causacion_sin_oc_rename_mob_script_case_init'] ]['detalle_causacion_sin_oc_rename_mob']['foreign_key']['idcausacion'] = $this->nmgp_dados_form['id'];
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['causacion_sin_oc_mob']['detalle_causacion_sin_oc_rename_mob_script_case_init'] ]['detalle_causacion_sin_oc_rename_mob']['where_filter'] = "idcausacion = " . $this->nmgp_dados_form['id'] . "";
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['causacion_sin_oc_mob']['detalle_causacion_sin_oc_rename_mob_script_case_init'] ]['detalle_causacion_sin_oc_rename_mob']['where_detal']  = "idcausacion = " . $this->nmgp_dados_form['id'] . "";
 if ($_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['causacion_sin_oc_mob']['detalle_causacion_sin_oc_rename_mob_script_case_init'] ]['causacion_sin_oc_mob']['total'] < 0)
 {
     $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['causacion_sin_oc_mob']['detalle_causacion_sin_oc_rename_mob_script_case_init'] ]['detalle_causacion_sin_oc_rename_mob']['where_filter'] = "1 <> 1";
 }
 $sDetailSrc = ('novo' == $this->nmgp_opcao) ? 'causacion_sin_oc_mob_empty.htm' : $this->Ini->link_detalle_causacion_sin_oc_rename_mob_edit . '?script_case_init=' . $this->form_encode_input($this->Ini->sc_page) . '&script_case_detail=Y&sc_ifr_height=500';
 foreach ($_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['causacion_sin_oc_mob']['detalle_causacion_sin_oc_rename_mob_script_case_init'] ]['detalle_causacion_sin_oc_rename_mob'] as $i => $v)
 {
     $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['causacion_sin_oc_mob']['detalle_causacion_sin_oc_rename_mob_script_case_init'] ]['detalle_causacion_sin_oc_rename'][$i] = $v;
 }
if (isset($this->Ini->sc_lig_target['C_@scinf_detalle_causa']) && 'nmsc_iframe_liga_detalle_causacion_sin_oc_rename_mob' != $this->Ini->sc_lig_target['C_@scinf_detalle_causa'])
{
    if ('novo' != $this->nmgp_opcao)
    {
        $sDetailSrc .= '&under_dashboard=1&dashboard_app=' . $_SESSION['sc_session'][$this->Ini->sc_page]['causacion_sin_oc_mob']['dashboard_info']['dashboard_app'] . '&own_widget=' . $this->Ini->sc_lig_target['C_@scinf_detalle_causa'] . '&parent_widget=' . $_SESSION['sc_session'][$this->Ini->sc_page]['causacion_sin_oc_mob']['dashboard_info']['own_widget'];
        $sDetailSrc  = $this->addUrlParam($sDetailSrc, 'script_case_init', $_SESSION['sc_session'][$this->Ini->sc_page]['causacion_sin_oc_mob']['detalle_causacion_sin_oc_rename_mob_script_case_init']);
    }
?>
<script type="text/javascript">
$(function() {
    scOpenMasterDetail("<?php echo $this->Ini->sc_lig_target['C_@scinf_detalle_causa'] ?>", "<?php echo $sDetailSrc; ?>");
});
</script>
<?php
}
else
{
?>
<iframe border="0" id="nmsc_iframe_liga_detalle_causacion_sin_oc_rename_mob"  marginWidth="0" marginHeight="0" frameborder="0" valign="top" height="500" width="100%" name="nmsc_iframe_liga_detalle_causacion_sin_oc_rename_mob"  scrolling="auto" src="<?php echo $sDetailSrc; ?>"></iframe>
<?php
}
?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_detalle_causa_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_detalle_causa_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 






<?php $sStyleHidden_detalle_causa_dumb = ('' == $sStyleHidden_detalle_causa) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_detalle_causa_dumb" style="<?php echo $sStyleHidden_detalle_causa_dumb; ?>"></TD>
   </tr>
<?php $sc_hidden_no = 1; ?>
</TABLE></div><!-- bloco_f -->
   </td>
   </tr></table>
   <a name="bloco_6"></a>
   <table width="100%" height="100%" cellpadding="0" cellspacing=0><tr valign="top"><td width="100%" height="">
<div id="div_hidden_bloco_6"><!-- bloco_c -->
<TABLE align="center" id="hidden_bloco_6" class="scFormTable<?php echo $this->classes_100perc_fields['table'] ?>" width="100%" style="height: 100%; border-style: none;"><?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['det_conorden']))
    {
        $this->nm_new_label['det_conorden'] = "";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $det_conorden = $this->det_conorden;
   $sStyleHidden_det_conorden = '';
   if (isset($this->nmgp_cmp_hidden['det_conorden']) && $this->nmgp_cmp_hidden['det_conorden'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['det_conorden']);
       $sStyleHidden_det_conorden = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_det_conorden = 'display: none;';
   $sStyleReadInp_det_conorden = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['det_conorden']) && $this->nmgp_cmp_readonly['det_conorden'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['det_conorden']);
       $sStyleReadLab_det_conorden = '';
       $sStyleReadInp_det_conorden = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['det_conorden']) && $this->nmgp_cmp_hidden['det_conorden'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="det_conorden" value="<?php echo $this->form_encode_input($det_conorden) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_det_conorden_line" id="hidden_field_data_det_conorden" style="<?php echo $sStyleHidden_det_conorden; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td width="100%" class="scFormDataFontOdd css_det_conorden_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_det_conorden_label" style=""><span id="id_label_det_conorden"><?php echo $this->nm_new_label['det_conorden']; ?></span></span><br>
<?php
 if (isset($_SESSION['scriptcase']['dashboard_scinit'][ $_SESSION['sc_session'][$this->Ini->sc_page]['causacion_sin_oc_mob']['dashboard_info']['dashboard_app'] ][ $this->Ini->sc_lig_target['C_@scinf_det_conorden'] ]) && '' != $_SESSION['scriptcase']['dashboard_scinit'][ $_SESSION['sc_session'][$this->Ini->sc_page]['causacion_sin_oc_mob']['dashboard_info']['dashboard_app'] ][ $this->Ini->sc_lig_target['C_@scinf_det_conorden'] ]) {
     $_SESSION['sc_session'][$this->Ini->sc_page]['causacion_sin_oc_mob']['form__tmp_detalle_orden_compra_mob_script_case_init'] = $_SESSION['scriptcase']['dashboard_scinit'][ $_SESSION['sc_session'][$this->Ini->sc_page]['causacion_sin_oc_mob']['dashboard_info']['dashboard_app'] ][ $this->Ini->sc_lig_target['C_@scinf_det_conorden'] ];
 }
 else {
     $_SESSION['sc_session'][$this->Ini->sc_page]['causacion_sin_oc_mob']['form__tmp_detalle_orden_compra_mob_script_case_init'] = $this->Ini->sc_page;
 }
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['causacion_sin_oc_mob']['form__tmp_detalle_orden_compra_mob_script_case_init'] ]['form__tmp_detalle_orden_compra_mob']['embutida_proc']  = false;
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['causacion_sin_oc_mob']['form__tmp_detalle_orden_compra_mob_script_case_init'] ]['form__tmp_detalle_orden_compra_mob']['embutida_form']  = true;
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['causacion_sin_oc_mob']['form__tmp_detalle_orden_compra_mob_script_case_init'] ]['form__tmp_detalle_orden_compra_mob']['embutida_call']  = true;
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['causacion_sin_oc_mob']['form__tmp_detalle_orden_compra_mob_script_case_init'] ]['form__tmp_detalle_orden_compra_mob']['embutida_multi'] = true;
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['causacion_sin_oc_mob']['form__tmp_detalle_orden_compra_mob_script_case_init'] ]['form__tmp_detalle_orden_compra_mob']['embutida_liga_form_insert'] = 'off';
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['causacion_sin_oc_mob']['form__tmp_detalle_orden_compra_mob_script_case_init'] ]['form__tmp_detalle_orden_compra_mob']['embutida_liga_form_update'] = 'on';
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['causacion_sin_oc_mob']['form__tmp_detalle_orden_compra_mob_script_case_init'] ]['form__tmp_detalle_orden_compra_mob']['embutida_liga_form_delete'] = 'off';
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['causacion_sin_oc_mob']['form__tmp_detalle_orden_compra_mob_script_case_init'] ]['form__tmp_detalle_orden_compra_mob']['embutida_liga_form_btn_nav'] = 'off';
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['causacion_sin_oc_mob']['form__tmp_detalle_orden_compra_mob_script_case_init'] ]['form__tmp_detalle_orden_compra_mob']['embutida_liga_grid_edit'] = '';
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['causacion_sin_oc_mob']['form__tmp_detalle_orden_compra_mob_script_case_init'] ]['form__tmp_detalle_orden_compra_mob']['embutida_liga_grid_edit_link'] = '';
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['causacion_sin_oc_mob']['form__tmp_detalle_orden_compra_mob_script_case_init'] ]['form__tmp_detalle_orden_compra_mob']['embutida_liga_qtd_reg'] = '80';
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['causacion_sin_oc_mob']['form__tmp_detalle_orden_compra_mob_script_case_init'] ]['form__tmp_detalle_orden_compra_mob']['embutida_liga_tp_pag'] = 'total';
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['causacion_sin_oc_mob']['form__tmp_detalle_orden_compra_mob_script_case_init'] ]['form__tmp_detalle_orden_compra_mob']['embutida_parms'] = "NM_btn_insert*scinN*scoutNM_btn_update*scinS*scoutNM_btn_delete*scinN*scoutNM_btn_navega*scinN*scout";
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['causacion_sin_oc_mob']['form__tmp_detalle_orden_compra_mob_script_case_init'] ]['form__tmp_detalle_orden_compra_mob']['foreign_key']['idcausacion'] = $this->nmgp_dados_form['id'];
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['causacion_sin_oc_mob']['form__tmp_detalle_orden_compra_mob_script_case_init'] ]['form__tmp_detalle_orden_compra_mob']['where_filter'] = "idcausacion = " . $this->nmgp_dados_form['id'] . "";
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['causacion_sin_oc_mob']['form__tmp_detalle_orden_compra_mob_script_case_init'] ]['form__tmp_detalle_orden_compra_mob']['where_detal']  = "idcausacion = " . $this->nmgp_dados_form['id'] . "";
 if ($_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['causacion_sin_oc_mob']['form__tmp_detalle_orden_compra_mob_script_case_init'] ]['causacion_sin_oc_mob']['total'] < 0)
 {
     $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['causacion_sin_oc_mob']['form__tmp_detalle_orden_compra_mob_script_case_init'] ]['form__tmp_detalle_orden_compra_mob']['where_filter'] = "1 <> 1";
 }
 $sDetailSrc = ('novo' == $this->nmgp_opcao) ? 'causacion_sin_oc_mob_empty.htm' : $this->Ini->link_form__tmp_detalle_orden_compra_mob_edit . '?script_case_init=' . $this->form_encode_input($this->Ini->sc_page) . '&script_case_detail=Y';
 foreach ($_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['causacion_sin_oc_mob']['form__tmp_detalle_orden_compra_mob_script_case_init'] ]['form__tmp_detalle_orden_compra_mob'] as $i => $v)
 {
     $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['causacion_sin_oc_mob']['form__tmp_detalle_orden_compra_mob_script_case_init'] ]['form__tmp_detalle_orden_compra'][$i] = $v;
 }
if (isset($this->Ini->sc_lig_target['C_@scinf_det_conorden']) && 'nmsc_iframe_liga_form__tmp_detalle_orden_compra_mob' != $this->Ini->sc_lig_target['C_@scinf_det_conorden'])
{
    if ('novo' != $this->nmgp_opcao)
    {
        $sDetailSrc .= '&under_dashboard=1&dashboard_app=' . $_SESSION['sc_session'][$this->Ini->sc_page]['causacion_sin_oc_mob']['dashboard_info']['dashboard_app'] . '&own_widget=' . $this->Ini->sc_lig_target['C_@scinf_det_conorden'] . '&parent_widget=' . $_SESSION['sc_session'][$this->Ini->sc_page]['causacion_sin_oc_mob']['dashboard_info']['own_widget'];
        $sDetailSrc  = $this->addUrlParam($sDetailSrc, 'script_case_init', $_SESSION['sc_session'][$this->Ini->sc_page]['causacion_sin_oc_mob']['form__tmp_detalle_orden_compra_mob_script_case_init']);
    }
?>
<script type="text/javascript">
$(function() {
    scOpenMasterDetail("<?php echo $this->Ini->sc_lig_target['C_@scinf_det_conorden'] ?>", "<?php echo $sDetailSrc; ?>");
});
</script>
<?php
}
else
{
?>
<iframe border="0" id="nmsc_iframe_liga_form__tmp_detalle_orden_compra_mob"  marginWidth="0" marginHeight="0" frameborder="0" valign="top" height="100" width="100%" name="nmsc_iframe_liga_form__tmp_detalle_orden_compra_mob"  scrolling="auto" src="<?php echo $sDetailSrc; ?>"></iframe>
<?php
}
?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_det_conorden_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_det_conorden_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php
           if ('novo' != $this->nmgp_opcao && !isset($this->nmgp_cmp_readonly['id']))
           {
               $this->nmgp_cmp_readonly['id'] = 'on';
           }
?>






   </tr>
</TABLE></div><!-- bloco_f -->
   </td></tr></table>
   </div>
