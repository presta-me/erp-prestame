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
 <TITLE><?php if ('novo' == $this->nmgp_opcao) { echo strip_tags("" . $this->Ini->Nm_lang['lang_othr_frmi_title'] . " rh_empleados_solicitud"); } else { echo strip_tags("" . $this->Ini->Nm_lang['lang_othr_frmu_title'] . " rh_empleados_solicitud"); } ?></TITLE>
 <META http-equiv="Content-Type" content="text/html; charset=<?php echo $_SESSION['scriptcase']['charset_html'] ?>" />
 <META http-equiv="Expires" content="Fri, Jan 01 1900 00:00:00 GMT" />
 <META http-equiv="Last-Modified" content="<?php echo gmdate('D, d M Y H:i:s') ?> GMT" />
 <META http-equiv="Cache-Control" content="no-store, no-cache, must-revalidate" />
 <META http-equiv="Cache-Control" content="post-check=0, pre-check=0" />
 <META http-equiv="Pragma" content="no-cache" />
 <link rel="shortcut icon" href="../_lib/img/scriptcase__NM__ico__NM__favicon.ico">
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
 if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_empleados_solicitud_inline']['embutida_pdf']))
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
 <link rel="stylesheet" type="text/css" href="<?php echo $this->Ini->path_link ?>form_rh_empleados_solicitud/form_rh_empleados_solicitud_<?php echo strtolower($_SESSION['scriptcase']['reg_conf']['css_dir']) ?>.css" />

<script>
var scFocusFirstErrorField = false;
var scFocusFirstErrorName  = "<?php echo $this->scFormFocusErrorName; ?>";
</script>

<?php
include_once("form_rh_empleados_solicitud_inline_sajax_js.php");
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
}
function navpage_atualiza(str_navpage)
{
}
<?php

include_once('form_rh_empleados_solicitud_inline_jquery.php');

?>
var applicationKeys = "";

var hotkeyList = "";

function execHotKey(e, h) {
    var hotkey_fired = false;
  switch (true) {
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
    return false;
}

 var Dyn_Ini  = true;
 $(function() {

  setTimeout(function() {
  scJQElementsAdd('');

  scJQGeneralAdd();

  }, 50);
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

</script>
</HEAD>
<?php
$str_iframe_body = 'margin-left: 0px; margin-right: 0px; margin-top: 0px; margin-bottom: 0px;';
 if (isset($_SESSION['nm_aba_bg_color']))
 {
     $this->Ini->cor_bg_grid = $_SESSION['nm_aba_bg_color'];
     $this->Ini->img_fun_pag = $_SESSION['nm_aba_bg_img'];
 }
if ($GLOBALS["erro_incl"] == 1)
{
    $this->nmgp_opcao = "novo";
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_empleados_solicitud_inline']['opc_ant'] = "novo";
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_empleados_solicitud_inline']['recarga'] = "novo";
}
if (empty($_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_empleados_solicitud_inline']['recarga']))
{
    $opcao_botoes = $this->nmgp_opcao;
}
else
{
    $opcao_botoes = $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_empleados_solicitud_inline']['recarga'];
}
    $remove_margin = isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_empleados_solicitud_inline']['dashboard_info']['remove_margin']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_empleados_solicitud_inline']['dashboard_info']['remove_margin'] ? 'margin: 0; ' : '';
    $remove_border = '';
    $vertical_center = '';
?>
<body class="scFormPage" style="<?php echo $remove_margin . $str_iframe_body . $vertical_center; ?>">
<?php

if (isset($_SESSION['scriptcase']['form_rh_empleados_solicitud']['error_buffer']) && '' != $_SESSION['scriptcase']['form_rh_empleados_solicitud']['error_buffer'])
{
    echo $_SESSION['scriptcase']['form_rh_empleados_solicitud']['error_buffer'];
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
 include_once("form_rh_empleados_solicitud_inline_js0.php");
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
               action="form_rh_empleados_solicitud_inline.php" 
               onsubmit="return false;" 
               target="_self">
<input type="hidden" name="nmgp_url_saida" value="">
<?php
if ('novo' == $this->nmgp_opcao || 'incluir' == $this->nmgp_opcao)
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_empleados_solicitud_inline']['insert_validation'] = md5(time() . rand(1, 99999));
?>
<input type="hidden" name="nmgp_ins_valid" value="<?php echo $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_empleados_solicitud_inline']['insert_validation']; ?>">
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
<input type="hidden" name="id_" value="<?php  echo $this->form_encode_input($this->id_) ?>">
<?php
$_SESSION['scriptcase']['error_span_title']['form_rh_empleados_solicitud_inline'] = $this->Ini->Error_icon_span;
$_SESSION['scriptcase']['error_icon_title']['form_rh_empleados_solicitud_inline'] = '' != $this->Ini->Err_ico_title ? $this->Ini->path_icones . '/' . $this->Ini->Err_ico_title : '';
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
<tr><td>
<?php
if (($this->Embutida_form || !$this->Embutida_call || $this->Grid_editavel || $this->Embutida_multi || ($this->Embutida_call && 'on' == $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_empleados_solicitud_inline']['embutida_liga_form_btn_nav'])) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_empleados_solicitud_inline']['run_iframe'] != "F" && $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_empleados_solicitud_inline']['run_iframe'] != "R")
{
?>
    <table style="border-collapse: collapse; border-width: 0px; width: 100%"><tr><td class="scFormToolbar" style="padding: 0px; spacing: 0px">
    <table style="border-collapse: collapse; border-width: 0px; width: 100%">
    <tr> 
     <td nowrap align="left" valign="middle" width="33%" class="scFormToolbarPadding"> 
<?php
}
if (($this->Embutida_form || !$this->Embutida_call || $this->Grid_editavel || $this->Embutida_multi || ($this->Embutida_call && 'on' == $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_empleados_solicitud_inline']['embutida_liga_form_btn_nav'])) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_empleados_solicitud_inline']['run_iframe'] != "F" && $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_empleados_solicitud_inline']['run_iframe'] != "R")
{
    $NM_btn = false;
?> 
     </td> 
     <td nowrap align="center" valign="middle" width="33%" class="scFormToolbarPadding"> 
<?php 
    if ($opcao_botoes != "novo") {
        $sCondStyle = ($this->nmgp_botoes['update'] == "on") ? '' : 'display: none;';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "balterar", "scBtnFn_sys_format_alt()", "scBtnFn_sys_format_alt()", "sc_b_upd_t", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "", "sc-unique-btn-9", "", "");?>
 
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
       <?php echo nmButtonOutput($this->arr_buttons, "bhelp", "scBtnFn_sys_format_hlp()", "scBtnFn_sys_format_hlp()", "sc_b_hlp_t", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "", "", "", "");?>
 
<?php
        $NM_btn = true;
    }
    if ((!$this->Embutida_call) && ((!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_empleados_solicitud_inline']['dashboard_info']['under_dashboard']) || !$_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_empleados_solicitud_inline']['dashboard_info']['under_dashboard'] || (isset($this->is_calendar_app) && $this->is_calendar_app)))) {
        $sCondStyle = (isset($_SESSION['scriptcase']['nm_sc_retorno']) && !empty($_SESSION['scriptcase']['nm_sc_retorno']) && $nm_apl_dependente != 1 && $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_empleados_solicitud_inline']['run_iframe'] != "F" && $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_empleados_solicitud_inline']['run_iframe'] != "R" && !$this->aba_iframe && $this->nmgp_botoes['exit'] == "on") ? '' : 'display: none;';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "bsair", "scBtnFn_sys_format_sai()", "scBtnFn_sys_format_sai()", "sc_b_sai_t", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "", "sc-unique-btn-10", "", "");?>
 
<?php
        $NM_btn = true;
    }
    if ((!$this->Embutida_call) && ((!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_empleados_solicitud_inline']['dashboard_info']['under_dashboard']) || !$_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_empleados_solicitud_inline']['dashboard_info']['under_dashboard'] || (isset($this->is_calendar_app) && $this->is_calendar_app)))) {
        $sCondStyle = (!isset($_SESSION['scriptcase']['nm_sc_retorno']) || empty($_SESSION['scriptcase']['nm_sc_retorno']) || $nm_apl_dependente == 1 || $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_empleados_solicitud_inline']['run_iframe'] == "F" || $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_empleados_solicitud_inline']['run_iframe'] == "R" || $this->aba_iframe || $this->nmgp_botoes['exit'] != "on") && ($_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_empleados_solicitud_inline']['run_iframe'] != "R" && $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_empleados_solicitud_inline']['run_iframe'] != "F" && $this->nmgp_botoes['exit'] == "on") && ($nm_apl_dependente == 1 && $this->nmgp_botoes['exit'] == "on") ? '' : 'display: none;';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "bvoltar", "scBtnFn_sys_format_sai()", "scBtnFn_sys_format_sai()", "sc_b_sai_t", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "", "sc-unique-btn-11", "", "");?>
 
<?php
        $NM_btn = true;
    }
    if ((!$this->Embutida_call) && ((!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_empleados_solicitud_inline']['dashboard_info']['under_dashboard']) || !$_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_empleados_solicitud_inline']['dashboard_info']['under_dashboard'] || (isset($this->is_calendar_app) && $this->is_calendar_app)))) {
        $sCondStyle = (!isset($_SESSION['scriptcase']['nm_sc_retorno']) || empty($_SESSION['scriptcase']['nm_sc_retorno']) || $nm_apl_dependente == 1 || $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_empleados_solicitud_inline']['run_iframe'] == "F" || $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_empleados_solicitud_inline']['run_iframe'] == "R" || $this->aba_iframe || $this->nmgp_botoes['exit'] != "on") && ($_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_empleados_solicitud_inline']['run_iframe'] != "R" && $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_empleados_solicitud_inline']['run_iframe'] != "F" && $this->nmgp_botoes['exit'] == "on") && ($nm_apl_dependente != 1 || $this->nmgp_botoes['exit'] != "on") && ((!$this->aba_iframe || $this->is_calendar_app) && $this->nmgp_botoes['exit'] == "on") ? '' : 'display: none;';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "bsair", "scBtnFn_sys_format_sai()", "scBtnFn_sys_format_sai()", "sc_b_sai_t", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "", "sc-unique-btn-12", "", "");?>
 
<?php
        $NM_btn = true;
    }
}
if (($this->Embutida_form || !$this->Embutida_call || $this->Grid_editavel || $this->Embutida_multi || ($this->Embutida_call && 'on' == $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_empleados_solicitud_inline']['embutida_liga_form_btn_nav'])) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_empleados_solicitud_inline']['run_iframe'] != "F" && $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_empleados_solicitud_inline']['run_iframe'] != "R")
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
       if (!empty($_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_empleados_solicitud_inline']['where_filter']))
       {
           $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_empleados_solicitud_inline']['empty_filter'] = true;
       }
  }
?>
<?php $sc_hidden_no = 1; $sc_hidden_yes = 0; ?>
   <a name="bloco_0"></a>
   <table width="100%" height="100%" cellpadding="0" cellspacing=0><tr valign="top"><td width="100%" height="">
<div id="div_hidden_bloco_0"><!-- bloco_c -->
<?php
   if (!isset($this->nmgp_cmp_hidden['id_']))
   {
       $this->nmgp_cmp_hidden['id_'] = 'off';
   }
   if (!isset($this->nmgp_cmp_hidden['rh_solicitud_empleado_id_']))
   {
       $this->nmgp_cmp_hidden['rh_solicitud_empleado_id_'] = 'off';
   }
?>
<TABLE align="center" id="hidden_bloco_0" class="scFormTable<?php echo $this->classes_100perc_fields['table'] ?>" width="100%" style="height: 100%;"><?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['identificacion_']))
    {
        $this->nm_new_label['identificacion_'] = "Identificacion";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $identificacion_ = $this->identificacion_;
   $sStyleHidden_identificacion_ = '';
   if (isset($this->nmgp_cmp_hidden['identificacion_']) && $this->nmgp_cmp_hidden['identificacion_'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['identificacion_']);
       $sStyleHidden_identificacion_ = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_identificacion_ = 'display: none;';
   $sStyleReadInp_identificacion_ = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['identificacion_']) && $this->nmgp_cmp_readonly['identificacion_'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['identificacion_']);
       $sStyleReadLab_identificacion_ = '';
       $sStyleReadInp_identificacion_ = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['identificacion_']) && $this->nmgp_cmp_hidden['identificacion_'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="identificacion_" value="<?php echo $this->form_encode_input($identificacion_) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormLabelOdd scUiLabelWidthFix css_identificacion__label" id="hidden_field_label_identificacion_" style="<?php echo $sStyleHidden_identificacion_; ?>"><span id="id_label_identificacion_"><?php echo $this->nm_new_label['identificacion_']; ?></span><?php if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_empleados_solicitud_inline']['php_cmp_required']['identificacion_']) || $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_empleados_solicitud_inline']['php_cmp_required']['identificacion_'] == "on") { ?> <span class="scFormRequiredOdd">*</span> <?php }?></TD>
    <TD class="scFormDataOdd css_identificacion__line" id="hidden_field_data_identificacion_" style="<?php echo $sStyleHidden_identificacion_; ?>"><table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_identificacion__line" style="vertical-align: top;padding: 0px">
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["identificacion_"]) &&  $this->nmgp_cmp_readonly["identificacion_"] == "on") { 

 ?>
<input type="hidden" name="identificacion_" value="<?php echo $this->form_encode_input($identificacion_) . "\">" . $identificacion_ . ""; ?>
<?php } else { ?>
<span id="id_read_on_identificacion_" class="sc-ui-readonly-identificacion_ css_identificacion__line" style="<?php echo $sStyleReadLab_identificacion_; ?>"><?php echo $this->form_format_readonly("identificacion_", $this->form_encode_input($this->identificacion_)); ?></span><span id="id_read_off_identificacion_" class="css_read_off_identificacion_<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_identificacion_; ?>">
 <input class="sc-js-input scFormObjectOdd css_identificacion__obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_identificacion_" type=text name="identificacion_" value="<?php echo $this->form_encode_input($identificacion_) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=50"; } ?> maxlength=50 alt="{datatype: 'text', maxLength: 50, allowedChars: '<?php echo $this->allowedCharsCharset("0123456789") ?>', lettersCase: '', enterTab: true, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_identificacion__frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_identificacion__text"></span></td></tr></table></td></tr></table></TD>
   <?php }?>

<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 2; ?>" >&nbsp;</TD>
<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['nombre_']))
    {
        $this->nm_new_label['nombre_'] = "Nombre";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $nombre_ = $this->nombre_;
   $sStyleHidden_nombre_ = '';
   if (isset($this->nmgp_cmp_hidden['nombre_']) && $this->nmgp_cmp_hidden['nombre_'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['nombre_']);
       $sStyleHidden_nombre_ = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_nombre_ = 'display: none;';
   $sStyleReadInp_nombre_ = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['nombre_']) && $this->nmgp_cmp_readonly['nombre_'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['nombre_']);
       $sStyleReadLab_nombre_ = '';
       $sStyleReadInp_nombre_ = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['nombre_']) && $this->nmgp_cmp_hidden['nombre_'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="nombre_" value="<?php echo $this->form_encode_input($nombre_) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormLabelOdd scUiLabelWidthFix css_nombre__label" id="hidden_field_label_nombre_" style="<?php echo $sStyleHidden_nombre_; ?>"><span id="id_label_nombre_"><?php echo $this->nm_new_label['nombre_']; ?></span><?php if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_empleados_solicitud_inline']['php_cmp_required']['nombre_']) || $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_empleados_solicitud_inline']['php_cmp_required']['nombre_'] == "on") { ?> <span class="scFormRequiredOdd">*</span> <?php }?></TD>
    <TD class="scFormDataOdd css_nombre__line" id="hidden_field_data_nombre_" style="<?php echo $sStyleHidden_nombre_; ?>"><table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_nombre__line" style="vertical-align: top;padding: 0px">
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["nombre_"]) &&  $this->nmgp_cmp_readonly["nombre_"] == "on") { 

 ?>
<input type="hidden" name="nombre_" value="<?php echo $this->form_encode_input($nombre_) . "\">" . $nombre_ . ""; ?>
<?php } else { ?>
<span id="id_read_on_nombre_" class="sc-ui-readonly-nombre_ css_nombre__line" style="<?php echo $sStyleReadLab_nombre_; ?>"><?php echo $this->form_format_readonly("nombre_", $this->form_encode_input($this->nombre_)); ?></span><span id="id_read_off_nombre_" class="css_read_off_nombre_<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_nombre_; ?>">
 <input class="sc-js-input scFormObjectOdd css_nombre__obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_nombre_" type=text name="nombre_" value="<?php echo $this->form_encode_input($nombre_) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=50"; } ?> maxlength=255 alt="{datatype: 'text', maxLength: 255, allowedChars: '<?php echo $this->allowedCharsCharset("") ?>', lettersCase: '', enterTab: true, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_nombre__frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_nombre__text"></span></td></tr></table></td></tr></table></TD>
   <?php }?>

<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 2; ?>" >&nbsp;</TD>
<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
   if (!isset($this->nm_new_label['motivo_']))
   {
       $this->nm_new_label['motivo_'] = "Motivo";
   }
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $motivo_ = $this->motivo_;
   $sStyleHidden_motivo_ = '';
   if (isset($this->nmgp_cmp_hidden['motivo_']) && $this->nmgp_cmp_hidden['motivo_'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['motivo_']);
       $sStyleHidden_motivo_ = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_motivo_ = 'display: none;';
   $sStyleReadInp_motivo_ = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['motivo_']) && $this->nmgp_cmp_readonly['motivo_'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['motivo_']);
       $sStyleReadLab_motivo_ = '';
       $sStyleReadInp_motivo_ = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['motivo_']) && $this->nmgp_cmp_hidden['motivo_'] == 'off') { $sc_hidden_yes++; ?>
<input type=hidden name="motivo_" value="<?php echo $this->form_encode_input($this->motivo_) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormLabelOdd scUiLabelWidthFix css_motivo__label" id="hidden_field_label_motivo_" style="<?php echo $sStyleHidden_motivo_; ?>"><span id="id_label_motivo_"><?php echo $this->nm_new_label['motivo_']; ?></span><?php if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_empleados_solicitud_inline']['php_cmp_required']['motivo_']) || $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_empleados_solicitud_inline']['php_cmp_required']['motivo_'] == "on") { ?> <span class="scFormRequiredOdd">*</span> <?php }?></TD>
    <TD class="scFormDataOdd css_motivo__line" id="hidden_field_data_motivo_" style="<?php echo $sStyleHidden_motivo_; ?>"><table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_motivo__line" style="vertical-align: top;padding: 0px">
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["motivo_"]) &&  $this->nmgp_cmp_readonly["motivo_"] == "on") { 

$motivo__look = "";
 if ($this->motivo_ == "1") { $motivo__look .= "CARGO NUEVO" ;} 
 if ($this->motivo_ == "2") { $motivo__look .= "REEMPLAZO POR LICENCIA O INCAPACIDAD" ;} 
 if ($this->motivo_ == "3") { $motivo__look .= "REEMPLAZO POR VACACIONES" ;} 
 if ($this->motivo_ == "4") { $motivo__look .= "REEMPLAZO POR VACANTE" ;} 
 if (empty($motivo__look)) { $motivo__look = $this->motivo_; }
?>
<input type="hidden" name="motivo_" value="<?php echo $this->form_encode_input($motivo_) . "\">" . $motivo__look . ""; ?>
<?php } else { ?>
<?php

$motivo__look = "";
 if ($this->motivo_ == "1") { $motivo__look .= "CARGO NUEVO" ;} 
 if ($this->motivo_ == "2") { $motivo__look .= "REEMPLAZO POR LICENCIA O INCAPACIDAD" ;} 
 if ($this->motivo_ == "3") { $motivo__look .= "REEMPLAZO POR VACACIONES" ;} 
 if ($this->motivo_ == "4") { $motivo__look .= "REEMPLAZO POR VACANTE" ;} 
 if (empty($motivo__look)) { $motivo__look = $this->motivo_; }
?>
<span id="id_read_on_motivo_" class="css_motivo__line"  style="<?php echo $sStyleReadLab_motivo_; ?>"><?php echo $this->form_format_readonly("motivo_", $this->form_encode_input($motivo__look)); ?></span><span id="id_read_off_motivo_" class="css_read_off_motivo_<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap; <?php echo $sStyleReadInp_motivo_; ?>">
 <span id="idAjaxSelect_motivo_" class="<?php echo $this->classes_100perc_fields['span_select'] ?>"><select class="sc-js-input scFormObjectOdd css_motivo__obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_motivo_" name="motivo_" size="1" alt="{type: 'select', enterTab: true}">
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_empleados_solicitud_inline']['Lookup_motivo_'][] = ''; ?>
 <option value=""></option>
 <option  value="1" <?php  if ($this->motivo_ == "1") { echo " selected" ;} ?>>CARGO NUEVO</option>
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_empleados_solicitud_inline']['Lookup_motivo_'][] = '1'; ?>
 <option  value="2" <?php  if ($this->motivo_ == "2") { echo " selected" ;} ?>>REEMPLAZO POR LICENCIA O INCAPACIDAD</option>
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_empleados_solicitud_inline']['Lookup_motivo_'][] = '2'; ?>
 <option  value="3" <?php  if ($this->motivo_ == "3") { echo " selected" ;} ?>>REEMPLAZO POR VACACIONES</option>
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_empleados_solicitud_inline']['Lookup_motivo_'][] = '3'; ?>
 <option  value="4" <?php  if ($this->motivo_ == "4") { echo " selected" ;} ?>>REEMPLAZO POR VACANTE</option>
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_empleados_solicitud_inline']['Lookup_motivo_'][] = '4'; ?>
 </select></span>
</span><?php  }?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_motivo__frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_motivo__text"></span></td></tr></table></td></tr></table></TD>
   <?php }?>

<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 2; ?>" >&nbsp;</TD>
<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
   if (!isset($this->nm_new_label['cargo_']))
   {
       $this->nm_new_label['cargo_'] = "Cargo";
   }
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $cargo_ = $this->cargo_;
   $sStyleHidden_cargo_ = '';
   if (isset($this->nmgp_cmp_hidden['cargo_']) && $this->nmgp_cmp_hidden['cargo_'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['cargo_']);
       $sStyleHidden_cargo_ = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_cargo_ = 'display: none;';
   $sStyleReadInp_cargo_ = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['cargo_']) && $this->nmgp_cmp_readonly['cargo_'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['cargo_']);
       $sStyleReadLab_cargo_ = '';
       $sStyleReadInp_cargo_ = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['cargo_']) && $this->nmgp_cmp_hidden['cargo_'] == 'off') { $sc_hidden_yes++; ?>
<input type=hidden name="cargo_" value="<?php echo $this->form_encode_input($this->cargo_) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormLabelOdd scUiLabelWidthFix css_cargo__label" id="hidden_field_label_cargo_" style="<?php echo $sStyleHidden_cargo_; ?>"><span id="id_label_cargo_"><?php echo $this->nm_new_label['cargo_']; ?></span><?php if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_empleados_solicitud_inline']['php_cmp_required']['cargo_']) || $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_empleados_solicitud_inline']['php_cmp_required']['cargo_'] == "on") { ?> <span class="scFormRequiredOdd">*</span> <?php }?></TD>
    <TD class="scFormDataOdd css_cargo__line" id="hidden_field_data_cargo_" style="<?php echo $sStyleHidden_cargo_; ?>"><table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_cargo__line" style="vertical-align: top;padding: 0px">
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["cargo_"]) &&  $this->nmgp_cmp_readonly["cargo_"] == "on") { 
 
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_empleados_solicitud_inline']['Lookup_cargo_']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_empleados_solicitud_inline']['Lookup_cargo_'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_empleados_solicitud_inline']['Lookup_cargo_']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_empleados_solicitud_inline']['Lookup_cargo_'] = array(); 
}
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_empleados_solicitud_inline']['Lookup_cargo_']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_empleados_solicitud_inline']['Lookup_cargo_'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_empleados_solicitud_inline']['Lookup_cargo_']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_empleados_solicitud_inline']['Lookup_cargo_'] = array(); 
    }

   $old_value_salario_ = $this->salario_;
   $old_value_experiencia_ = $this->experiencia_;
   $old_value_rh_solicitud_empleado_id_ = $this->rh_solicitud_empleado_id_;
   $old_value_id_ = $this->id_;
   $this->nm_tira_formatacao();


   $unformatted_value_salario_ = $this->salario_;
   $unformatted_value_experiencia_ = $this->experiencia_;
   $unformatted_value_rh_solicitud_empleado_id_ = $this->rh_solicitud_empleado_id_;
   $unformatted_value_id_ = $this->id_;

   $aux_transporte__val_str = "";
   if (!empty($this->aux_transporte_))
   {
       if (is_array($this->aux_transporte_))
       {
           $Tmp_array = $this->aux_transporte_;
       }
       else
       {
           $Tmp_array = explode(";", $this->aux_transporte_);
       }
       $aux_transporte__val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $aux_transporte__val_str)
          {
             $aux_transporte__val_str .= ", ";
          }
          $aux_transporte__val_str .= $Tmp_val_cmp;
       }
   }
   $dotacion__val_str = "";
   if (!empty($this->dotacion_))
   {
       if (is_array($this->dotacion_))
       {
           $Tmp_array = $this->dotacion_;
       }
       else
       {
           $Tmp_array = explode(";", $this->dotacion_);
       }
       $dotacion__val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $dotacion__val_str)
          {
             $dotacion__val_str .= ", ";
          }
          $dotacion__val_str .= $Tmp_val_cmp;
       }
   }
   $aux_gastos_familiares__val_str = "''";
   if (!empty($this->aux_gastos_familiares_))
   {
       if (is_array($this->aux_gastos_familiares_))
       {
           $Tmp_array = $this->aux_gastos_familiares_;
       }
       else
       {
           $Tmp_array = explode(";", $this->aux_gastos_familiares_);
       }
       $aux_gastos_familiares__val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $aux_gastos_familiares__val_str)
          {
             $aux_gastos_familiares__val_str .= ", ";
          }
          $aux_gastos_familiares__val_str .= "'$Tmp_val_cmp'";
       }
   }
   $computador__val_str = "''";
   if (!empty($this->computador_))
   {
       if (is_array($this->computador_))
       {
           $Tmp_array = $this->computador_;
       }
       else
       {
           $Tmp_array = explode(";", $this->computador_);
       }
       $computador__val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $computador__val_str)
          {
             $computador__val_str .= ", ";
          }
          $computador__val_str .= "'$Tmp_val_cmp'";
       }
   }
   $celular__val_str = "''";
   if (!empty($this->celular_))
   {
       if (is_array($this->celular_))
       {
           $Tmp_array = $this->celular_;
       }
       else
       {
           $Tmp_array = explode(";", $this->celular_);
       }
       $celular__val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $celular__val_str)
          {
             $celular__val_str .= ", ";
          }
          $celular__val_str .= "'$Tmp_val_cmp'";
       }
   }
   $correo_corporativo__val_str = "''";
   if (!empty($this->correo_corporativo_))
   {
       if (is_array($this->correo_corporativo_))
       {
           $Tmp_array = $this->correo_corporativo_;
       }
       else
       {
           $Tmp_array = explode(";", $this->correo_corporativo_);
       }
       $correo_corporativo__val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $correo_corporativo__val_str)
          {
             $correo_corporativo__val_str .= ", ";
          }
          $correo_corporativo__val_str .= "'$Tmp_val_cmp'";
       }
   }
   $nm_comando = "SELECT id_cargo, Nombre  FROM cargos  ORDER BY Nombre";

   $this->salario_ = $old_value_salario_;
   $this->experiencia_ = $old_value_experiencia_;
   $this->rh_solicitud_empleado_id_ = $old_value_rh_solicitud_empleado_id_;
   $this->id_ = $old_value_id_;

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
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_empleados_solicitud_inline']['Lookup_cargo_'][] = $rs->fields[0];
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
   $cargo__look = ""; 
   $todox = str_replace("?#?@?#?", "?#?@ ?#?", trim($nmgp_def_dados)) ; 
   $todo  = explode("?@?", $todox) ; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->cargo__1))
          {
              foreach ($this->cargo__1 as $tmp_cargo_)
              {
                  if (trim($tmp_cargo_) === trim($cadaselect[1])) { $cargo__look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->cargo_) === trim($cadaselect[1])) { $cargo__look .= $cadaselect[0]; } 
          $x++; 
   }

?>
<input type="hidden" name="cargo_" value="<?php echo $this->form_encode_input($cargo_) . "\">" . $cargo__look . ""; ?>
<?php } else { ?>
<?php
   $todo = $this->Form_lookup_cargo_();
   $x = 0 ; 
   $cargo__look = ""; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->cargo__1))
          {
              foreach ($this->cargo__1 as $tmp_cargo_)
              {
                  if (trim($tmp_cargo_) === trim($cadaselect[1])) { $cargo__look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->cargo_) === trim($cadaselect[1])) { $cargo__look .= $cadaselect[0]; } 
          $x++; 
   }
          if (empty($cargo__look))
          {
              $cargo__look = $this->cargo_;
          }
   $x = 0; 
   echo "<span id=\"id_read_on_cargo_\" class=\"css_cargo__line\" style=\"" .  $sStyleReadLab_cargo_ . "\">" . $this->form_format_readonly("cargo_", $this->form_encode_input($cargo__look)) . "</span><span id=\"id_read_off_cargo_\" class=\"css_read_off_cargo_" . $this->classes_100perc_fields['span_input'] . "\" style=\"white-space: nowrap; " . $sStyleReadInp_cargo_ . "\">";
   echo " <span id=\"idAjaxSelect_cargo_\" class=\"" . $this->classes_100perc_fields['span_select'] . "\"><select class=\"sc-js-input scFormObjectOdd css_cargo__obj" . $this->classes_100perc_fields['input'] . "\" style=\"\" id=\"id_sc_field_cargo_\" name=\"cargo_\" size=\"1\" alt=\"{type: 'select', enterTab: true}\">" ; 
   echo "\r" ; 
   $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_empleados_solicitud_inline']['Lookup_cargo_'][] = ''; 
   echo "  <option value=\"\">" . str_replace("<", "&lt;"," ") . "</option>" ; 
   while (!empty($todo[$x]) && !$nm_nao_carga) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          echo "  <option value=\"$cadaselect[1]\"" ; 
          if (trim($this->cargo_) === trim($cadaselect[1])) 
          {
              echo " selected" ; 
          }
          if (strtoupper($cadaselect[2]) == "S") 
          {
              if (empty($this->cargo_)) 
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
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_cargo__frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_cargo__text"></span></td></tr></table></td></tr></table></TD>
   <?php }?>

<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 2; ?>" >&nbsp;</TD>
<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
   if (!isset($this->nm_new_label['tipo_contrato_']))
   {
       $this->nm_new_label['tipo_contrato_'] = "Tipo Contrato";
   }
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $tipo_contrato_ = $this->tipo_contrato_;
   $sStyleHidden_tipo_contrato_ = '';
   if (isset($this->nmgp_cmp_hidden['tipo_contrato_']) && $this->nmgp_cmp_hidden['tipo_contrato_'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['tipo_contrato_']);
       $sStyleHidden_tipo_contrato_ = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_tipo_contrato_ = 'display: none;';
   $sStyleReadInp_tipo_contrato_ = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['tipo_contrato_']) && $this->nmgp_cmp_readonly['tipo_contrato_'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['tipo_contrato_']);
       $sStyleReadLab_tipo_contrato_ = '';
       $sStyleReadInp_tipo_contrato_ = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['tipo_contrato_']) && $this->nmgp_cmp_hidden['tipo_contrato_'] == 'off') { $sc_hidden_yes++; ?>
<input type=hidden name="tipo_contrato_" value="<?php echo $this->form_encode_input($this->tipo_contrato_) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormLabelOdd scUiLabelWidthFix css_tipo_contrato__label" id="hidden_field_label_tipo_contrato_" style="<?php echo $sStyleHidden_tipo_contrato_; ?>"><span id="id_label_tipo_contrato_"><?php echo $this->nm_new_label['tipo_contrato_']; ?></span><?php if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_empleados_solicitud_inline']['php_cmp_required']['tipo_contrato_']) || $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_empleados_solicitud_inline']['php_cmp_required']['tipo_contrato_'] == "on") { ?> <span class="scFormRequiredOdd">*</span> <?php }?></TD>
    <TD class="scFormDataOdd css_tipo_contrato__line" id="hidden_field_data_tipo_contrato_" style="<?php echo $sStyleHidden_tipo_contrato_; ?>"><table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_tipo_contrato__line" style="vertical-align: top;padding: 0px">
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["tipo_contrato_"]) &&  $this->nmgp_cmp_readonly["tipo_contrato_"] == "on") { 
 
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_empleados_solicitud_inline']['Lookup_tipo_contrato_']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_empleados_solicitud_inline']['Lookup_tipo_contrato_'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_empleados_solicitud_inline']['Lookup_tipo_contrato_']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_empleados_solicitud_inline']['Lookup_tipo_contrato_'] = array(); 
}
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_empleados_solicitud_inline']['Lookup_tipo_contrato_']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_empleados_solicitud_inline']['Lookup_tipo_contrato_'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_empleados_solicitud_inline']['Lookup_tipo_contrato_']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_empleados_solicitud_inline']['Lookup_tipo_contrato_'] = array(); 
    }

   $old_value_salario_ = $this->salario_;
   $old_value_experiencia_ = $this->experiencia_;
   $old_value_rh_solicitud_empleado_id_ = $this->rh_solicitud_empleado_id_;
   $old_value_id_ = $this->id_;
   $this->nm_tira_formatacao();


   $unformatted_value_salario_ = $this->salario_;
   $unformatted_value_experiencia_ = $this->experiencia_;
   $unformatted_value_rh_solicitud_empleado_id_ = $this->rh_solicitud_empleado_id_;
   $unformatted_value_id_ = $this->id_;

   $aux_transporte__val_str = "";
   if (!empty($this->aux_transporte_))
   {
       if (is_array($this->aux_transporte_))
       {
           $Tmp_array = $this->aux_transporte_;
       }
       else
       {
           $Tmp_array = explode(";", $this->aux_transporte_);
       }
       $aux_transporte__val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $aux_transporte__val_str)
          {
             $aux_transporte__val_str .= ", ";
          }
          $aux_transporte__val_str .= $Tmp_val_cmp;
       }
   }
   $dotacion__val_str = "";
   if (!empty($this->dotacion_))
   {
       if (is_array($this->dotacion_))
       {
           $Tmp_array = $this->dotacion_;
       }
       else
       {
           $Tmp_array = explode(";", $this->dotacion_);
       }
       $dotacion__val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $dotacion__val_str)
          {
             $dotacion__val_str .= ", ";
          }
          $dotacion__val_str .= $Tmp_val_cmp;
       }
   }
   $aux_gastos_familiares__val_str = "''";
   if (!empty($this->aux_gastos_familiares_))
   {
       if (is_array($this->aux_gastos_familiares_))
       {
           $Tmp_array = $this->aux_gastos_familiares_;
       }
       else
       {
           $Tmp_array = explode(";", $this->aux_gastos_familiares_);
       }
       $aux_gastos_familiares__val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $aux_gastos_familiares__val_str)
          {
             $aux_gastos_familiares__val_str .= ", ";
          }
          $aux_gastos_familiares__val_str .= "'$Tmp_val_cmp'";
       }
   }
   $computador__val_str = "''";
   if (!empty($this->computador_))
   {
       if (is_array($this->computador_))
       {
           $Tmp_array = $this->computador_;
       }
       else
       {
           $Tmp_array = explode(";", $this->computador_);
       }
       $computador__val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $computador__val_str)
          {
             $computador__val_str .= ", ";
          }
          $computador__val_str .= "'$Tmp_val_cmp'";
       }
   }
   $celular__val_str = "''";
   if (!empty($this->celular_))
   {
       if (is_array($this->celular_))
       {
           $Tmp_array = $this->celular_;
       }
       else
       {
           $Tmp_array = explode(";", $this->celular_);
       }
       $celular__val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $celular__val_str)
          {
             $celular__val_str .= ", ";
          }
          $celular__val_str .= "'$Tmp_val_cmp'";
       }
   }
   $correo_corporativo__val_str = "''";
   if (!empty($this->correo_corporativo_))
   {
       if (is_array($this->correo_corporativo_))
       {
           $Tmp_array = $this->correo_corporativo_;
       }
       else
       {
           $Tmp_array = explode(";", $this->correo_corporativo_);
       }
       $correo_corporativo__val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $correo_corporativo__val_str)
          {
             $correo_corporativo__val_str .= ", ";
          }
          $correo_corporativo__val_str .= "'$Tmp_val_cmp'";
       }
   }
   $nm_comando = "SELECT id, titulo  FROM rh_plantillas_tipo_contrato_laboral  ORDER BY titulo";

   $this->salario_ = $old_value_salario_;
   $this->experiencia_ = $old_value_experiencia_;
   $this->rh_solicitud_empleado_id_ = $old_value_rh_solicitud_empleado_id_;
   $this->id_ = $old_value_id_;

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
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_empleados_solicitud_inline']['Lookup_tipo_contrato_'][] = $rs->fields[0];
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
   $tipo_contrato__look = ""; 
   $todox = str_replace("?#?@?#?", "?#?@ ?#?", trim($nmgp_def_dados)) ; 
   $todo  = explode("?@?", $todox) ; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->tipo_contrato__1))
          {
              foreach ($this->tipo_contrato__1 as $tmp_tipo_contrato_)
              {
                  if (trim($tmp_tipo_contrato_) === trim($cadaselect[1])) { $tipo_contrato__look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->tipo_contrato_) === trim($cadaselect[1])) { $tipo_contrato__look .= $cadaselect[0]; } 
          $x++; 
   }

?>
<input type="hidden" name="tipo_contrato_" value="<?php echo $this->form_encode_input($tipo_contrato_) . "\">" . $tipo_contrato__look . ""; ?>
<?php } else { ?>
<?php
   $todo = $this->Form_lookup_tipo_contrato_();
   $x = 0 ; 
   $tipo_contrato__look = ""; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->tipo_contrato__1))
          {
              foreach ($this->tipo_contrato__1 as $tmp_tipo_contrato_)
              {
                  if (trim($tmp_tipo_contrato_) === trim($cadaselect[1])) { $tipo_contrato__look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->tipo_contrato_) === trim($cadaselect[1])) { $tipo_contrato__look .= $cadaselect[0]; } 
          $x++; 
   }
          if (empty($tipo_contrato__look))
          {
              $tipo_contrato__look = $this->tipo_contrato_;
          }
   $x = 0; 
   echo "<span id=\"id_read_on_tipo_contrato_\" class=\"css_tipo_contrato__line\" style=\"" .  $sStyleReadLab_tipo_contrato_ . "\">" . $this->form_format_readonly("tipo_contrato_", $this->form_encode_input($tipo_contrato__look)) . "</span><span id=\"id_read_off_tipo_contrato_\" class=\"css_read_off_tipo_contrato_" . $this->classes_100perc_fields['span_input'] . "\" style=\"white-space: nowrap; " . $sStyleReadInp_tipo_contrato_ . "\">";
   echo " <span id=\"idAjaxSelect_tipo_contrato_\" class=\"" . $this->classes_100perc_fields['span_select'] . "\"><select class=\"sc-js-input scFormObjectOdd css_tipo_contrato__obj" . $this->classes_100perc_fields['input'] . "\" style=\"\" id=\"id_sc_field_tipo_contrato_\" name=\"tipo_contrato_\" size=\"1\" alt=\"{type: 'select', enterTab: true}\">" ; 
   echo "\r" ; 
   $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_empleados_solicitud_inline']['Lookup_tipo_contrato_'][] = ''; 
   echo "  <option value=\"\">" . str_replace("<", "&lt;"," ") . "</option>" ; 
   while (!empty($todo[$x]) && !$nm_nao_carga) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          echo "  <option value=\"$cadaselect[1]\"" ; 
          if (trim($this->tipo_contrato_) === trim($cadaselect[1])) 
          {
              echo " selected" ; 
          }
          if (strtoupper($cadaselect[2]) == "S") 
          {
              if (empty($this->tipo_contrato_)) 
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
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_tipo_contrato__frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_tipo_contrato__text"></span></td></tr></table></td></tr></table></TD>
   <?php }?>

<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 2; ?>" >&nbsp;</TD>
<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['salario_']))
    {
        $this->nm_new_label['salario_'] = "Salario";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $salario_ = $this->salario_;
   $sStyleHidden_salario_ = '';
   if (isset($this->nmgp_cmp_hidden['salario_']) && $this->nmgp_cmp_hidden['salario_'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['salario_']);
       $sStyleHidden_salario_ = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_salario_ = 'display: none;';
   $sStyleReadInp_salario_ = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['salario_']) && $this->nmgp_cmp_readonly['salario_'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['salario_']);
       $sStyleReadLab_salario_ = '';
       $sStyleReadInp_salario_ = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['salario_']) && $this->nmgp_cmp_hidden['salario_'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="salario_" value="<?php echo $this->form_encode_input($salario_) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormLabelOdd scUiLabelWidthFix css_salario__label" id="hidden_field_label_salario_" style="<?php echo $sStyleHidden_salario_; ?>"><span id="id_label_salario_"><?php echo $this->nm_new_label['salario_']; ?></span><?php if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_empleados_solicitud_inline']['php_cmp_required']['salario_']) || $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_empleados_solicitud_inline']['php_cmp_required']['salario_'] == "on") { ?> <span class="scFormRequiredOdd">*</span> <?php }?></TD>
    <TD class="scFormDataOdd css_salario__line" id="hidden_field_data_salario_" style="<?php echo $sStyleHidden_salario_; ?>"><table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_salario__line" style="vertical-align: top;padding: 0px">
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["salario_"]) &&  $this->nmgp_cmp_readonly["salario_"] == "on") { 

 ?>
<input type="hidden" name="salario_" value="<?php echo $this->form_encode_input($salario_) . "\">" . $salario_ . ""; ?>
<?php } else { ?>
<span id="id_read_on_salario_" class="sc-ui-readonly-salario_ css_salario__line" style="<?php echo $sStyleReadLab_salario_; ?>"><?php echo $this->form_format_readonly("salario_", $this->form_encode_input($this->salario_)); ?></span><span id="id_read_off_salario_" class="css_read_off_salario_<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_salario_; ?>">
 <input class="sc-js-input scFormObjectOdd css_salario__obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_salario_" type=text name="salario_" value="<?php echo $this->form_encode_input($salario_) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=20"; } ?> alt="{datatype: 'decimal', maxLength: 20, precision: 2, decimalSep: '<?php echo str_replace("'", "\'", $this->field_config['salario_']['symbol_dec']); ?>', thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['salario_']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['salario_']['symbol_fmt']; ?>, manualDecimals: false, allowNegative: false, onlyNegative: false, negativePos: <?php echo (4 == $this->field_config['salario_']['format_neg'] ? "'suffix'" : "'prefix'") ?>, alignment: 'left', enterTab: true, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_salario__frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_salario__text"></span></td></tr></table></td></tr></table></TD>
   <?php }?>

<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 2; ?>" >&nbsp;</TD>
<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['experiencia_']))
    {
        $this->nm_new_label['experiencia_'] = "Experiencia (AÑOS)";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $experiencia_ = $this->experiencia_;
   $sStyleHidden_experiencia_ = '';
   if (isset($this->nmgp_cmp_hidden['experiencia_']) && $this->nmgp_cmp_hidden['experiencia_'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['experiencia_']);
       $sStyleHidden_experiencia_ = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_experiencia_ = 'display: none;';
   $sStyleReadInp_experiencia_ = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['experiencia_']) && $this->nmgp_cmp_readonly['experiencia_'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['experiencia_']);
       $sStyleReadLab_experiencia_ = '';
       $sStyleReadInp_experiencia_ = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['experiencia_']) && $this->nmgp_cmp_hidden['experiencia_'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="experiencia_" value="<?php echo $this->form_encode_input($experiencia_) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormLabelOdd scUiLabelWidthFix css_experiencia__label" id="hidden_field_label_experiencia_" style="<?php echo $sStyleHidden_experiencia_; ?>"><span id="id_label_experiencia_"><?php echo $this->nm_new_label['experiencia_']; ?></span></TD>
    <TD class="scFormDataOdd css_experiencia__line" id="hidden_field_data_experiencia_" style="<?php echo $sStyleHidden_experiencia_; ?>"><table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_experiencia__line" style="vertical-align: top;padding: 0px">
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["experiencia_"]) &&  $this->nmgp_cmp_readonly["experiencia_"] == "on") { 

 ?>
<input type="hidden" name="experiencia_" value="<?php echo $this->form_encode_input($experiencia_) . "\">" . $experiencia_ . ""; ?>
<?php } else { ?>
<span id="id_read_on_experiencia_" class="sc-ui-readonly-experiencia_ css_experiencia__line" style="<?php echo $sStyleReadLab_experiencia_; ?>"><?php echo $this->form_format_readonly("experiencia_", $this->form_encode_input($this->experiencia_)); ?></span><span id="id_read_off_experiencia_" class="css_read_off_experiencia_<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_experiencia_; ?>">
 <input class="sc-js-input scFormObjectOdd css_experiencia__obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_experiencia_" type=text name="experiencia_" value="<?php echo $this->form_encode_input($experiencia_) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=11"; } ?> alt="{datatype: 'integer', maxLength: 5, thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['experiencia_']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['experiencia_']['symbol_fmt']; ?>, allowNegative: false, onlyNegative: false, negativePos: <?php echo (4 == $this->field_config['experiencia_']['format_neg'] ? "'suffix'" : "'prefix'") ?>, alignment: 'left', enterTab: true, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_experiencia__frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_experiencia__text"></span></td></tr></table></td></tr></table></TD>
   <?php }?>

<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 2; ?>" >&nbsp;</TD>
<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
   if (!isset($this->nm_new_label['aux_transporte_']))
   {
       $this->nm_new_label['aux_transporte_'] = "Aux Transporte";
   }
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $aux_transporte_ = $this->aux_transporte_;
   $sStyleHidden_aux_transporte_ = '';
   if (isset($this->nmgp_cmp_hidden['aux_transporte_']) && $this->nmgp_cmp_hidden['aux_transporte_'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['aux_transporte_']);
       $sStyleHidden_aux_transporte_ = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_aux_transporte_ = 'display: none;';
   $sStyleReadInp_aux_transporte_ = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['aux_transporte_']) && $this->nmgp_cmp_readonly['aux_transporte_'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['aux_transporte_']);
       $sStyleReadLab_aux_transporte_ = '';
       $sStyleReadInp_aux_transporte_ = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['aux_transporte_']) && $this->nmgp_cmp_hidden['aux_transporte_'] == 'off') { $sc_hidden_yes++; ?>
<input type=hidden name="aux_transporte_" value="<?php echo $this->form_encode_input($this->aux_transporte_) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>
<?php 
  if ($this->nmgp_opcao != "recarga") 
  {
      $this->aux_transporte__1 = explode(";", trim($this->aux_transporte_));
  } 
  else
  {
      if (empty($this->aux_transporte_))
      {
          $this->aux_transporte__1= array(); 
          $this->aux_transporte_= "";
      } 
      else
      {
          $this->aux_transporte__1= $this->aux_transporte_; 
          $this->aux_transporte_= ""; 
          foreach ($this->aux_transporte__1 as $cada_aux_transporte_)
          {
             if (!empty($aux_transporte_))
             {
                 $this->aux_transporte_.= ";"; 
             } 
             $this->aux_transporte_.= $cada_aux_transporte_; 
          } 
      } 
  } 
?> 

    <TD class="scFormLabelOdd scUiLabelWidthFix css_aux_transporte__label" id="hidden_field_label_aux_transporte_" style="<?php echo $sStyleHidden_aux_transporte_; ?>"><span id="id_label_aux_transporte_"><?php echo $this->nm_new_label['aux_transporte_']; ?></span></TD>
    <TD class="scFormDataOdd css_aux_transporte__line" id="hidden_field_data_aux_transporte_" style="<?php echo $sStyleHidden_aux_transporte_; ?>"><table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_aux_transporte__line" style="vertical-align: top;padding: 0px">
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["aux_transporte_"]) &&  $this->nmgp_cmp_readonly["aux_transporte_"] == "on") { 

$aux_transporte__look = "";
 if ($this->aux_transporte_ == "1") { $aux_transporte__look .= "SI" ;} 
 if ($this->aux_transporte_ == "0") { $aux_transporte__look .= "NO" ;} 
 if (empty($aux_transporte__look)) { $aux_transporte__look = $this->aux_transporte_; }
?>
<input type="hidden" name="aux_transporte_" value="<?php echo $this->form_encode_input($aux_transporte_) . "\">" . $aux_transporte__look . ""; ?>
<?php } else { ?>

<?php

$aux_transporte__look = "";
 if ($this->aux_transporte_ == "1") { $aux_transporte__look .= "SI" ;} 
 if ($this->aux_transporte_ == "0") { $aux_transporte__look .= "NO" ;} 
 if (empty($aux_transporte__look)) { $aux_transporte__look = $this->aux_transporte_; }
?>
<span id="id_read_on_aux_transporte_" class="css_aux_transporte__line" style="<?php echo $sStyleReadLab_aux_transporte_; ?>"><?php echo $this->form_format_readonly("aux_transporte_", $this->form_encode_input($aux_transporte__look)); ?></span><span id="id_read_off_aux_transporte_" class="css_read_off_aux_transporte_ css_aux_transporte__line" style="<?php echo $sStyleReadInp_aux_transporte_; ?>"><?php echo "<div id=\"idAjaxCheckbox_aux_transporte_\" style=\"display: inline-block\" class=\"css_aux_transporte__line\">\r\n"; ?><TABLE cellspacing=0 cellpadding=0 border=0><TR>
  <TD class="scFormDataFontOdd css_aux_transporte__line"><?php $tempOptionId = "id-opt-aux_transporte_" . $sc_seq_vert . "-1"; ?>
 <div class="sc switch">
 <input type=checkbox id="<?php echo $tempOptionId ?>" class="sc-ui-checkbox-aux_transporte_ sc-ui-checkbox-aux_transporte_ sc-js-input" name="aux_transporte_[]" value="1"
 alt="{type: 'checkbox', enterTab: true}"<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_empleados_solicitud_inline']['Lookup_aux_transporte_'][] = '1'; ?>
<?php  if (in_array("1", $this->aux_transporte__1))  { echo " checked" ;} ?> onClick="" ><span></span>
<label for="<?php echo $tempOptionId ?>">SI</label> </div>
</TD>
</TR>
<TR>
  <TD class="scFormDataFontOdd css_aux_transporte__line"><?php $tempOptionId = "id-opt-aux_transporte_" . $sc_seq_vert . "-2"; ?>
 <div class="sc switch">
 <input type=checkbox id="<?php echo $tempOptionId ?>" class="sc-ui-checkbox-aux_transporte_ sc-ui-checkbox-aux_transporte_ sc-js-input" name="aux_transporte_[]" value="0"
 alt="{type: 'checkbox', enterTab: true}"<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_empleados_solicitud_inline']['Lookup_aux_transporte_'][] = '0'; ?>
<?php  if (in_array("0", $this->aux_transporte__1))  { echo " checked" ;} ?> onClick="" ><span></span>
<label for="<?php echo $tempOptionId ?>">NO</label> </div>
</TD>
</TR></TABLE>
<?php echo "</div>\r\n"; ?></span><?php  }?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_aux_transporte__frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_aux_transporte__text"></span></td></tr></table></td></tr></table></TD>
   <?php }?>

<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 2; ?>" >&nbsp;</TD>
<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
   if (!isset($this->nm_new_label['dotacion_']))
   {
       $this->nm_new_label['dotacion_'] = "Dotación";
   }
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $dotacion_ = $this->dotacion_;
   $sStyleHidden_dotacion_ = '';
   if (isset($this->nmgp_cmp_hidden['dotacion_']) && $this->nmgp_cmp_hidden['dotacion_'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['dotacion_']);
       $sStyleHidden_dotacion_ = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_dotacion_ = 'display: none;';
   $sStyleReadInp_dotacion_ = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['dotacion_']) && $this->nmgp_cmp_readonly['dotacion_'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['dotacion_']);
       $sStyleReadLab_dotacion_ = '';
       $sStyleReadInp_dotacion_ = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['dotacion_']) && $this->nmgp_cmp_hidden['dotacion_'] == 'off') { $sc_hidden_yes++; ?>
<input type=hidden name="dotacion_" value="<?php echo $this->form_encode_input($this->dotacion_) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>
<?php 
  if ($this->nmgp_opcao != "recarga") 
  {
      $this->dotacion__1 = explode(";", trim($this->dotacion_));
  } 
  else
  {
      if (empty($this->dotacion_))
      {
          $this->dotacion__1= array(); 
          $this->dotacion_= "";
      } 
      else
      {
          $this->dotacion__1= $this->dotacion_; 
          $this->dotacion_= ""; 
          foreach ($this->dotacion__1 as $cada_dotacion_)
          {
             if (!empty($dotacion_))
             {
                 $this->dotacion_.= ";"; 
             } 
             $this->dotacion_.= $cada_dotacion_; 
          } 
      } 
  } 
?> 

    <TD class="scFormLabelOdd scUiLabelWidthFix css_dotacion__label" id="hidden_field_label_dotacion_" style="<?php echo $sStyleHidden_dotacion_; ?>"><span id="id_label_dotacion_"><?php echo $this->nm_new_label['dotacion_']; ?></span></TD>
    <TD class="scFormDataOdd css_dotacion__line" id="hidden_field_data_dotacion_" style="<?php echo $sStyleHidden_dotacion_; ?>"><table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_dotacion__line" style="vertical-align: top;padding: 0px">
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["dotacion_"]) &&  $this->nmgp_cmp_readonly["dotacion_"] == "on") { 

$dotacion__look = "";
 if ($this->dotacion_ == "1") { $dotacion__look .= "SI" ;} 
 if ($this->dotacion_ == "0") { $dotacion__look .= "NO" ;} 
 if (empty($dotacion__look)) { $dotacion__look = $this->dotacion_; }
?>
<input type="hidden" name="dotacion_" value="<?php echo $this->form_encode_input($dotacion_) . "\">" . $dotacion__look . ""; ?>
<?php } else { ?>

<?php

$dotacion__look = "";
 if ($this->dotacion_ == "1") { $dotacion__look .= "SI" ;} 
 if ($this->dotacion_ == "0") { $dotacion__look .= "NO" ;} 
 if (empty($dotacion__look)) { $dotacion__look = $this->dotacion_; }
?>
<span id="id_read_on_dotacion_" class="css_dotacion__line" style="<?php echo $sStyleReadLab_dotacion_; ?>"><?php echo $this->form_format_readonly("dotacion_", $this->form_encode_input($dotacion__look)); ?></span><span id="id_read_off_dotacion_" class="css_read_off_dotacion_ css_dotacion__line" style="<?php echo $sStyleReadInp_dotacion_; ?>"><?php echo "<div id=\"idAjaxCheckbox_dotacion_\" style=\"display: inline-block\" class=\"css_dotacion__line\">\r\n"; ?><TABLE cellspacing=0 cellpadding=0 border=0><TR>
  <TD class="scFormDataFontOdd css_dotacion__line"><?php $tempOptionId = "id-opt-dotacion_" . $sc_seq_vert . "-1"; ?>
 <div class="sc switch">
 <input type=checkbox id="<?php echo $tempOptionId ?>" class="sc-ui-checkbox-dotacion_ sc-ui-checkbox-dotacion_ sc-js-input" name="dotacion_[]" value="1"
 alt="{type: 'checkbox', enterTab: true}"<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_empleados_solicitud_inline']['Lookup_dotacion_'][] = '1'; ?>
<?php  if (in_array("1", $this->dotacion__1))  { echo " checked" ;} ?> onClick="" ><span></span>
<label for="<?php echo $tempOptionId ?>">SI</label> </div>
</TD>
</TR>
<TR>
  <TD class="scFormDataFontOdd css_dotacion__line"><?php $tempOptionId = "id-opt-dotacion_" . $sc_seq_vert . "-2"; ?>
 <div class="sc switch">
 <input type=checkbox id="<?php echo $tempOptionId ?>" class="sc-ui-checkbox-dotacion_ sc-ui-checkbox-dotacion_ sc-js-input" name="dotacion_[]" value="0"
 alt="{type: 'checkbox', enterTab: true}"<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_empleados_solicitud_inline']['Lookup_dotacion_'][] = '0'; ?>
<?php  if (in_array("0", $this->dotacion__1))  { echo " checked" ;} ?> onClick="" ><span></span>
<label for="<?php echo $tempOptionId ?>">NO</label> </div>
</TD>
</TR></TABLE>
<?php echo "</div>\r\n"; ?></span><?php  }?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_dotacion__frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_dotacion__text"></span></td></tr></table></td></tr></table></TD>
   <?php }?>

<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 2; ?>" >&nbsp;</TD>
<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
   if (!isset($this->nm_new_label['aux_gastos_familiares_']))
   {
       $this->nm_new_label['aux_gastos_familiares_'] = "Aux. Extralegal";
   }
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $aux_gastos_familiares_ = $this->aux_gastos_familiares_;
   $sStyleHidden_aux_gastos_familiares_ = '';
   if (isset($this->nmgp_cmp_hidden['aux_gastos_familiares_']) && $this->nmgp_cmp_hidden['aux_gastos_familiares_'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['aux_gastos_familiares_']);
       $sStyleHidden_aux_gastos_familiares_ = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_aux_gastos_familiares_ = 'display: none;';
   $sStyleReadInp_aux_gastos_familiares_ = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['aux_gastos_familiares_']) && $this->nmgp_cmp_readonly['aux_gastos_familiares_'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['aux_gastos_familiares_']);
       $sStyleReadLab_aux_gastos_familiares_ = '';
       $sStyleReadInp_aux_gastos_familiares_ = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['aux_gastos_familiares_']) && $this->nmgp_cmp_hidden['aux_gastos_familiares_'] == 'off') { $sc_hidden_yes++; ?>
<input type=hidden name="aux_gastos_familiares_" value="<?php echo $this->form_encode_input($this->aux_gastos_familiares_) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>
<?php 
  if ($this->nmgp_opcao != "recarga") 
  {
      $this->aux_gastos_familiares__1 = explode(";", trim($this->aux_gastos_familiares_));
  } 
  else
  {
      if (empty($this->aux_gastos_familiares_))
      {
          $this->aux_gastos_familiares__1 = array(); 
      } 
      else
      {
          $this->aux_gastos_familiares__1 = $this->aux_gastos_familiares_; 
          $this->aux_gastos_familiares_= ""; 
          foreach ($this->aux_gastos_familiares__1 as $cada_aux_gastos_familiares_)
          {
             if (!empty($this->aux_gastos_familiares_))
             {
                 $this->aux_gastos_familiares_.= ";"; 
             } 
             $this->aux_gastos_familiares_.= $cada_aux_gastos_familiares_; 
          } 
      } 
  } 
?> 

    <TD class="scFormLabelOdd scUiLabelWidthFix css_aux_gastos_familiares__label" id="hidden_field_label_aux_gastos_familiares_" style="<?php echo $sStyleHidden_aux_gastos_familiares_; ?>"><span id="id_label_aux_gastos_familiares_"><?php echo $this->nm_new_label['aux_gastos_familiares_']; ?></span></TD>
    <TD class="scFormDataOdd css_aux_gastos_familiares__line" id="hidden_field_data_aux_gastos_familiares_" style="<?php echo $sStyleHidden_aux_gastos_familiares_; ?>"><table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_aux_gastos_familiares__line" style="vertical-align: top;padding: 0px">
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["aux_gastos_familiares_"]) &&  $this->nmgp_cmp_readonly["aux_gastos_familiares_"] == "on") { 
 
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_empleados_solicitud_inline']['Lookup_aux_gastos_familiares_']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_empleados_solicitud_inline']['Lookup_aux_gastos_familiares_'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_empleados_solicitud_inline']['Lookup_aux_gastos_familiares_']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_empleados_solicitud_inline']['Lookup_aux_gastos_familiares_'] = array(); 
}
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_empleados_solicitud_inline']['Lookup_aux_gastos_familiares_']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_empleados_solicitud_inline']['Lookup_aux_gastos_familiares_'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_empleados_solicitud_inline']['Lookup_aux_gastos_familiares_']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_empleados_solicitud_inline']['Lookup_aux_gastos_familiares_'] = array(); 
    }

   $old_value_salario_ = $this->salario_;
   $old_value_experiencia_ = $this->experiencia_;
   $old_value_rh_solicitud_empleado_id_ = $this->rh_solicitud_empleado_id_;
   $old_value_id_ = $this->id_;
   $this->nm_tira_formatacao();


   $unformatted_value_salario_ = $this->salario_;
   $unformatted_value_experiencia_ = $this->experiencia_;
   $unformatted_value_rh_solicitud_empleado_id_ = $this->rh_solicitud_empleado_id_;
   $unformatted_value_id_ = $this->id_;

   $aux_transporte__val_str = "";
   if (!empty($this->aux_transporte_))
   {
       if (is_array($this->aux_transporte_))
       {
           $Tmp_array = $this->aux_transporte_;
       }
       else
       {
           $Tmp_array = explode(";", $this->aux_transporte_);
       }
       $aux_transporte__val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $aux_transporte__val_str)
          {
             $aux_transporte__val_str .= ", ";
          }
          $aux_transporte__val_str .= $Tmp_val_cmp;
       }
   }
   $dotacion__val_str = "";
   if (!empty($this->dotacion_))
   {
       if (is_array($this->dotacion_))
       {
           $Tmp_array = $this->dotacion_;
       }
       else
       {
           $Tmp_array = explode(";", $this->dotacion_);
       }
       $dotacion__val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $dotacion__val_str)
          {
             $dotacion__val_str .= ", ";
          }
          $dotacion__val_str .= $Tmp_val_cmp;
       }
   }
   $aux_gastos_familiares__val_str = "''";
   if (!empty($this->aux_gastos_familiares_))
   {
       if (is_array($this->aux_gastos_familiares_))
       {
           $Tmp_array = $this->aux_gastos_familiares_;
       }
       else
       {
           $Tmp_array = explode(";", $this->aux_gastos_familiares_);
       }
       $aux_gastos_familiares__val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $aux_gastos_familiares__val_str)
          {
             $aux_gastos_familiares__val_str .= ", ";
          }
          $aux_gastos_familiares__val_str .= "'$Tmp_val_cmp'";
       }
   }
   $computador__val_str = "''";
   if (!empty($this->computador_))
   {
       if (is_array($this->computador_))
       {
           $Tmp_array = $this->computador_;
       }
       else
       {
           $Tmp_array = explode(";", $this->computador_);
       }
       $computador__val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $computador__val_str)
          {
             $computador__val_str .= ", ";
          }
          $computador__val_str .= "'$Tmp_val_cmp'";
       }
   }
   $celular__val_str = "''";
   if (!empty($this->celular_))
   {
       if (is_array($this->celular_))
       {
           $Tmp_array = $this->celular_;
       }
       else
       {
           $Tmp_array = explode(";", $this->celular_);
       }
       $celular__val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $celular__val_str)
          {
             $celular__val_str .= ", ";
          }
          $celular__val_str .= "'$Tmp_val_cmp'";
       }
   }
   $correo_corporativo__val_str = "''";
   if (!empty($this->correo_corporativo_))
   {
       if (is_array($this->correo_corporativo_))
       {
           $Tmp_array = $this->correo_corporativo_;
       }
       else
       {
           $Tmp_array = explode(";", $this->correo_corporativo_);
       }
       $correo_corporativo__val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $correo_corporativo__val_str)
          {
             $correo_corporativo__val_str .= ", ";
          }
          $correo_corporativo__val_str .= "'$Tmp_val_cmp'";
       }
   }
   $nm_comando = "SELECT id, descripcion  FROM aux_gastos_familiares  ORDER BY descripcion";

   $this->salario_ = $old_value_salario_;
   $this->experiencia_ = $old_value_experiencia_;
   $this->rh_solicitud_empleado_id_ = $old_value_rh_solicitud_empleado_id_;
   $this->id_ = $old_value_id_;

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
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_empleados_solicitud_inline']['Lookup_aux_gastos_familiares_'][] = $rs->fields[0];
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
   $aux_gastos_familiares__look = ""; 
   $todox = str_replace("?#?@?#?", "?#?@ ?#?", trim($nmgp_def_dados)) ; 
   $todo  = explode("?@?", $todox) ; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          foreach ($this->aux_gastos_familiares__1 as $Dados)
          {
              if ($Dados === $cadaselect[1])
              {
                  $aux_gastos_familiares__look .= $cadaselect[0] . "&nbsp;";
                  break;
              }
          }
          $x++; 
   }

?>
<input type="hidden" name="aux_gastos_familiares_" value="<?php echo $this->form_encode_input($aux_gastos_familiares_) . "\">" . $aux_gastos_familiares__look . ""; ?>
<?php } else { ?>
<?php
   $todo = $this->Form_lookup_aux_gastos_familiares_();
   $x = 0 ; 
   $aux_gastos_familiares__look = ""; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          foreach ($this->aux_gastos_familiares__1 as $Dados)
          {
              if ($Dados === $cadaselect[1])
              {
                  $aux_gastos_familiares__look .= $cadaselect[0] . "<br>";
                  break;
              }
          }
          $x++; 
   }
   $x = 0; 
   echo "<span id=\"id_read_on_aux_gastos_familiares_\" class=\"css_aux_gastos_familiares__line\" style=\"" .  $sStyleReadLab_aux_gastos_familiares_ . "\">" . $this->form_format_readonly("aux_gastos_familiares_", $this->form_encode_input($aux_gastos_familiares__look)) . "</span><span id=\"id_read_off_aux_gastos_familiares_\" class=\"css_read_off_aux_gastos_familiares_ css_aux_gastos_familiares__line\" style=\"" . $sStyleReadInp_aux_gastos_familiares_ . "\">";
   echo "<div id=\"idAjaxCheckbox_aux_gastos_familiares_\" class=\"css_aux_gastos_familiares__line\" style=\"display: inline-block\">\r\n";
   $y = 0 ; 
   echo "<table cellspacing=0 cellpadding=0 border=0>\r\n";
   echo " <tr>\r\n";
   unset($cadacheck); 
   while (!empty($todo[$x])) 
   {
          $cadacheck = explode("?#?", $todo[$x]) ; 
          if ($y == 2)
          {
              echo " </tr>\r\n";
              echo " <tr>\r\n";
              $y = 0;
          }
          echo "  <td class=\"scFormDataFontOdd  css_aux_gastos_familiares__line\">\r\n";
          echo "      <div class=\"sc switch\">";
          $tempOptionId = "id-opt-aux_gastos_familiares_-" . $x;
          echo "      <input type=checkbox id=\"" . $tempOptionId . "\" class=\"sc-ui-checkbox-aux_gastos_familiares_ sc-ui-checkbox-aux_gastos_familiares_ sc-js-input\" name=\"aux_gastos_familiares_[]\" value=\"$cadacheck[1]\"" ; 
          echo " alt=\"{type: 'checkbox', enterTab: true}\"";
          foreach ($this->aux_gastos_familiares__1 as $Dados)
          {
              if ($Dados === $cadacheck[1])
              {
                  echo " checked" ; 
                  break;
              }
          }
          if (strtoupper($cadacheck[2]) == "S") 
          {
              if (empty($this->aux_gastos_familiares_)) 
              {
                  echo " checked" ; 
              } 
          } 
          echo "  onClick=\"\" >" ; 
          echo "<span></span>";
          echo "<label for=\"" . $tempOptionId . "\">" . $cadacheck[0] . "</label>";
          echo "      </div>";
          $x++ ; 
          $y++ ; 
          echo "  </td>\r\n";
   } 
   echo " </tr>\r\n";
   echo "</table>";
   echo "</div>\r\n";
   echo "</span>";
?> 
<?php  }?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_aux_gastos_familiares__frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_aux_gastos_familiares__text"></span></td></tr></table></td></tr></table></TD>
   <?php }?>

<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 2; ?>" >&nbsp;</TD>
<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
   if (!isset($this->nm_new_label['computador_']))
   {
       $this->nm_new_label['computador_'] = "Computador";
   }
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $computador_ = $this->computador_;
   $sStyleHidden_computador_ = '';
   if (isset($this->nmgp_cmp_hidden['computador_']) && $this->nmgp_cmp_hidden['computador_'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['computador_']);
       $sStyleHidden_computador_ = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_computador_ = 'display: none;';
   $sStyleReadInp_computador_ = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['computador_']) && $this->nmgp_cmp_readonly['computador_'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['computador_']);
       $sStyleReadLab_computador_ = '';
       $sStyleReadInp_computador_ = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['computador_']) && $this->nmgp_cmp_hidden['computador_'] == 'off') { $sc_hidden_yes++; ?>
<input type=hidden name="computador_" value="<?php echo $this->form_encode_input($this->computador_) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>
<?php 
  if ($this->nmgp_opcao != "recarga") 
  {
      $this->computador__1 = explode(";", trim($this->computador_));
  } 
  else
  {
      if (empty($this->computador_))
      {
          $this->computador__1= array(); 
      } 
      else
      {
          $this->computador__1= $this->computador_; 
          $this->computador_= ""; 
          foreach ($this->computador__1 as $cada_computador_)
          {
             if (!empty($computador_))
             {
                 $this->computador_.= ";"; 
             } 
             $this->computador_.= $cada_computador_; 
          } 
      } 
  } 
?> 

    <TD class="scFormLabelOdd scUiLabelWidthFix css_computador__label" id="hidden_field_label_computador_" style="<?php echo $sStyleHidden_computador_; ?>"><span id="id_label_computador_"><?php echo $this->nm_new_label['computador_']; ?></span></TD>
    <TD class="scFormDataOdd css_computador__line" id="hidden_field_data_computador_" style="<?php echo $sStyleHidden_computador_; ?>"><table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_computador__line" style="vertical-align: top;padding: 0px">
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["computador_"]) &&  $this->nmgp_cmp_readonly["computador_"] == "on") { 

$computador__look = "";
 if (in_array("1", $this->computador__1))  { $computador__look .= "Equipo<br />";} 
 if (in_array("2", $this->computador__1))  { $computador__look .= "Aux. Tecnológico<br />";} 
?>
<input type="hidden" name="computador_" value="<?php echo $this->form_encode_input($computador_) . "\">" . $computador__look . ""; ?>
<?php } else { ?>

<?php

$computador__look = "";
 if (in_array("1", $this->computador__1))  { $computador__look .= "Equipo<br />";} 
 if (in_array("2", $this->computador__1))  { $computador__look .= "Aux. Tecnológico<br />";} 
?>
<span id="id_read_on_computador_" class="css_computador__line" style="<?php echo $sStyleReadLab_computador_; ?>"><?php echo $this->form_format_readonly("computador_", $this->form_encode_input($computador__look)); ?></span><span id="id_read_off_computador_" class="css_read_off_computador_ css_computador__line" style="<?php echo $sStyleReadInp_computador_; ?>"><?php echo "<div id=\"idAjaxCheckbox_computador_\" style=\"display: inline-block\" class=\"css_computador__line\">\r\n"; ?><TABLE cellspacing=0 cellpadding=0 border=0><TR>
  <TD class="scFormDataFontOdd css_computador__line"><?php $tempOptionId = "id-opt-computador_" . $sc_seq_vert . "-1"; ?>
 <input type=checkbox id="<?php echo $tempOptionId ?>" class="sc-ui-checkbox-computador_ sc-ui-checkbox-computador_ sc-js-input" name="computador_[]" value="1"
 alt="{type: 'checkbox', enterTab: true}"<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_empleados_solicitud_inline']['Lookup_computador_'][] = '1'; ?>
<?php  if (in_array("1", $this->computador__1))  { echo " checked" ;} ?> onClick="" ><label for="<?php echo $tempOptionId ?>">Equipo</label></TD>
</TR>
<TR>
  <TD class="scFormDataFontOdd css_computador__line"><?php $tempOptionId = "id-opt-computador_" . $sc_seq_vert . "-2"; ?>
 <input type=checkbox id="<?php echo $tempOptionId ?>" class="sc-ui-checkbox-computador_ sc-ui-checkbox-computador_ sc-js-input" name="computador_[]" value="2"
 alt="{type: 'checkbox', enterTab: true}"<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_empleados_solicitud_inline']['Lookup_computador_'][] = '2'; ?>
<?php  if (in_array("2", $this->computador__1))  { echo " checked" ;} ?> onClick="" ><label for="<?php echo $tempOptionId ?>">Aux. Tecnológico</label></TD>
</TR></TABLE>
<?php echo "</div>\r\n"; ?></span><?php  }?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_computador__frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_computador__text"></span></td></tr></table></td></tr></table></TD>
   <?php }?>

<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 2; ?>" >&nbsp;</TD>
<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
   if (!isset($this->nm_new_label['celular_']))
   {
       $this->nm_new_label['celular_'] = "Celular";
   }
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $celular_ = $this->celular_;
   $sStyleHidden_celular_ = '';
   if (isset($this->nmgp_cmp_hidden['celular_']) && $this->nmgp_cmp_hidden['celular_'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['celular_']);
       $sStyleHidden_celular_ = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_celular_ = 'display: none;';
   $sStyleReadInp_celular_ = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['celular_']) && $this->nmgp_cmp_readonly['celular_'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['celular_']);
       $sStyleReadLab_celular_ = '';
       $sStyleReadInp_celular_ = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['celular_']) && $this->nmgp_cmp_hidden['celular_'] == 'off') { $sc_hidden_yes++; ?>
<input type=hidden name="celular_" value="<?php echo $this->form_encode_input($this->celular_) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>
<?php 
  if ($this->nmgp_opcao != "recarga") 
  {
      $this->celular__1 = explode(";", trim($this->celular_));
  } 
  else
  {
      if (empty($this->celular_))
      {
          $this->celular__1= array(); 
      } 
      else
      {
          $this->celular__1= $this->celular_; 
          $this->celular_= ""; 
          foreach ($this->celular__1 as $cada_celular_)
          {
             if (!empty($celular_))
             {
                 $this->celular_.= ";"; 
             } 
             $this->celular_.= $cada_celular_; 
          } 
      } 
  } 
?> 

    <TD class="scFormLabelOdd scUiLabelWidthFix css_celular__label" id="hidden_field_label_celular_" style="<?php echo $sStyleHidden_celular_; ?>"><span id="id_label_celular_"><?php echo $this->nm_new_label['celular_']; ?></span></TD>
    <TD class="scFormDataOdd css_celular__line" id="hidden_field_data_celular_" style="<?php echo $sStyleHidden_celular_; ?>"><table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_celular__line" style="vertical-align: top;padding: 0px">
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["celular_"]) &&  $this->nmgp_cmp_readonly["celular_"] == "on") { 

$celular__look = "";
 if (in_array("1", $this->celular__1))  { $celular__look .= "Equipo y Linea<br />";} 
 if (in_array("2", $this->celular__1))  { $celular__look .= "Linea<br />";} 
?>
<input type="hidden" name="celular_" value="<?php echo $this->form_encode_input($celular_) . "\">" . $celular__look . ""; ?>
<?php } else { ?>

<?php

$celular__look = "";
 if (in_array("1", $this->celular__1))  { $celular__look .= "Equipo y Linea<br />";} 
 if (in_array("2", $this->celular__1))  { $celular__look .= "Linea<br />";} 
?>
<span id="id_read_on_celular_" class="css_celular__line" style="<?php echo $sStyleReadLab_celular_; ?>"><?php echo $this->form_format_readonly("celular_", $this->form_encode_input($celular__look)); ?></span><span id="id_read_off_celular_" class="css_read_off_celular_ css_celular__line" style="<?php echo $sStyleReadInp_celular_; ?>"><?php echo "<div id=\"idAjaxCheckbox_celular_\" style=\"display: inline-block\" class=\"css_celular__line\">\r\n"; ?><TABLE cellspacing=0 cellpadding=0 border=0><TR>
  <TD class="scFormDataFontOdd css_celular__line"><?php $tempOptionId = "id-opt-celular_" . $sc_seq_vert . "-1"; ?>
 <input type=checkbox id="<?php echo $tempOptionId ?>" class="sc-ui-checkbox-celular_ sc-ui-checkbox-celular_ sc-js-input" name="celular_[]" value="1"
 alt="{type: 'checkbox', enterTab: true}"<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_empleados_solicitud_inline']['Lookup_celular_'][] = '1'; ?>
<?php  if (in_array("1", $this->celular__1))  { echo " checked" ;} ?> onClick="" ><label for="<?php echo $tempOptionId ?>">Equipo y Linea</label></TD>
</TR>
<TR>
  <TD class="scFormDataFontOdd css_celular__line"><?php $tempOptionId = "id-opt-celular_" . $sc_seq_vert . "-2"; ?>
 <input type=checkbox id="<?php echo $tempOptionId ?>" class="sc-ui-checkbox-celular_ sc-ui-checkbox-celular_ sc-js-input" name="celular_[]" value="2"
 alt="{type: 'checkbox', enterTab: true}"<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_empleados_solicitud_inline']['Lookup_celular_'][] = '2'; ?>
<?php  if (in_array("2", $this->celular__1))  { echo " checked" ;} ?> onClick="" ><label for="<?php echo $tempOptionId ?>">Linea</label></TD>
</TR></TABLE>
<?php echo "</div>\r\n"; ?></span><?php  }?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_celular__frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_celular__text"></span></td></tr></table></td></tr></table></TD>
   <?php }?>

<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 2; ?>" >&nbsp;</TD>
<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
   if (!isset($this->nm_new_label['correo_corporativo_']))
   {
       $this->nm_new_label['correo_corporativo_'] = "Correo Corporativo";
   }
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $correo_corporativo_ = $this->correo_corporativo_;
   $sStyleHidden_correo_corporativo_ = '';
   if (isset($this->nmgp_cmp_hidden['correo_corporativo_']) && $this->nmgp_cmp_hidden['correo_corporativo_'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['correo_corporativo_']);
       $sStyleHidden_correo_corporativo_ = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_correo_corporativo_ = 'display: none;';
   $sStyleReadInp_correo_corporativo_ = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['correo_corporativo_']) && $this->nmgp_cmp_readonly['correo_corporativo_'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['correo_corporativo_']);
       $sStyleReadLab_correo_corporativo_ = '';
       $sStyleReadInp_correo_corporativo_ = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['correo_corporativo_']) && $this->nmgp_cmp_hidden['correo_corporativo_'] == 'off') { $sc_hidden_yes++; ?>
<input type=hidden name="correo_corporativo_" value="<?php echo $this->form_encode_input($this->correo_corporativo_) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>
<?php 
  if ($this->nmgp_opcao != "recarga") 
  {
      $this->correo_corporativo__1 = explode(";", trim($this->correo_corporativo_));
  } 
  else
  {
      if (empty($this->correo_corporativo_))
      {
          $this->correo_corporativo__1= array(); 
      } 
      else
      {
          $this->correo_corporativo__1= $this->correo_corporativo_; 
          $this->correo_corporativo_= ""; 
          foreach ($this->correo_corporativo__1 as $cada_correo_corporativo_)
          {
             if (!empty($correo_corporativo_))
             {
                 $this->correo_corporativo_.= ";"; 
             } 
             $this->correo_corporativo_.= $cada_correo_corporativo_; 
          } 
      } 
  } 
?> 

    <TD class="scFormLabelOdd scUiLabelWidthFix css_correo_corporativo__label" id="hidden_field_label_correo_corporativo_" style="<?php echo $sStyleHidden_correo_corporativo_; ?>"><span id="id_label_correo_corporativo_"><?php echo $this->nm_new_label['correo_corporativo_']; ?></span></TD>
    <TD class="scFormDataOdd css_correo_corporativo__line" id="hidden_field_data_correo_corporativo_" style="<?php echo $sStyleHidden_correo_corporativo_; ?>"><table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_correo_corporativo__line" style="vertical-align: top;padding: 0px">
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["correo_corporativo_"]) &&  $this->nmgp_cmp_readonly["correo_corporativo_"] == "on") { 

$correo_corporativo__look = "";
 if (in_array("1", $this->correo_corporativo__1))  { $correo_corporativo__look .= "Requiere<br />";} 
 if (in_array("2", $this->correo_corporativo__1))  { $correo_corporativo__look .= "No Requiere<br />";} 
?>
<input type="hidden" name="correo_corporativo_" value="<?php echo $this->form_encode_input($correo_corporativo_) . "\">" . $correo_corporativo__look . ""; ?>
<?php } else { ?>

<?php

$correo_corporativo__look = "";
 if (in_array("1", $this->correo_corporativo__1))  { $correo_corporativo__look .= "Requiere<br />";} 
 if (in_array("2", $this->correo_corporativo__1))  { $correo_corporativo__look .= "No Requiere<br />";} 
?>
<span id="id_read_on_correo_corporativo_" class="css_correo_corporativo__line" style="<?php echo $sStyleReadLab_correo_corporativo_; ?>"><?php echo $this->form_format_readonly("correo_corporativo_", $this->form_encode_input($correo_corporativo__look)); ?></span><span id="id_read_off_correo_corporativo_" class="css_read_off_correo_corporativo_ css_correo_corporativo__line" style="<?php echo $sStyleReadInp_correo_corporativo_; ?>"><?php echo "<div id=\"idAjaxCheckbox_correo_corporativo_\" style=\"display: inline-block\" class=\"css_correo_corporativo__line\">\r\n"; ?><TABLE cellspacing=0 cellpadding=0 border=0><TR>
  <TD class="scFormDataFontOdd css_correo_corporativo__line"><?php $tempOptionId = "id-opt-correo_corporativo_" . $sc_seq_vert . "-1"; ?>
 <input type=checkbox id="<?php echo $tempOptionId ?>" class="sc-ui-checkbox-correo_corporativo_ sc-ui-checkbox-correo_corporativo_ sc-js-input" name="correo_corporativo_[]" value="1"
 alt="{type: 'checkbox', enterTab: true}"<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_empleados_solicitud_inline']['Lookup_correo_corporativo_'][] = '1'; ?>
<?php  if (in_array("1", $this->correo_corporativo__1))  { echo " checked" ;} ?> onClick="" ><label for="<?php echo $tempOptionId ?>">Requiere</label></TD>
</TR>
<TR>
  <TD class="scFormDataFontOdd css_correo_corporativo__line"><?php $tempOptionId = "id-opt-correo_corporativo_" . $sc_seq_vert . "-2"; ?>
 <input type=checkbox id="<?php echo $tempOptionId ?>" class="sc-ui-checkbox-correo_corporativo_ sc-ui-checkbox-correo_corporativo_ sc-js-input" name="correo_corporativo_[]" value="2"
 alt="{type: 'checkbox', enterTab: true}"<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_empleados_solicitud_inline']['Lookup_correo_corporativo_'][] = '2'; ?>
<?php  if (in_array("2", $this->correo_corporativo__1))  { echo " checked" ;} ?> onClick="" ><label for="<?php echo $tempOptionId ?>">No Requiere</label></TD>
</TR></TABLE>
<?php echo "</div>\r\n"; ?></span><?php  }?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_correo_corporativo__frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_correo_corporativo__text"></span></td></tr></table></td></tr></table></TD>
   <?php }?>

<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 2; ?>" >&nbsp;</TD>
<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['obs_']))
    {
        $this->nm_new_label['obs_'] = "Obs";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $obs_ = $this->obs_;
   $sStyleHidden_obs_ = '';
   if (isset($this->nmgp_cmp_hidden['obs_']) && $this->nmgp_cmp_hidden['obs_'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['obs_']);
       $sStyleHidden_obs_ = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_obs_ = 'display: none;';
   $sStyleReadInp_obs_ = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['obs_']) && $this->nmgp_cmp_readonly['obs_'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['obs_']);
       $sStyleReadLab_obs_ = '';
       $sStyleReadInp_obs_ = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['obs_']) && $this->nmgp_cmp_hidden['obs_'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="obs_" value="<?php echo $this->form_encode_input($obs_) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormLabelOdd scUiLabelWidthFix css_obs__label" id="hidden_field_label_obs_" style="<?php echo $sStyleHidden_obs_; ?>"><span id="id_label_obs_"><?php echo $this->nm_new_label['obs_']; ?></span></TD>
    <TD class="scFormDataOdd css_obs__line" id="hidden_field_data_obs_" style="<?php echo $sStyleHidden_obs_; ?>"><table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_obs__line" style="vertical-align: top;padding: 0px">
<?php
$obs__val = str_replace('<br />', '__SC_BREAK_LINE__', nl2br($obs_));

?>

<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["obs_"]) &&  $this->nmgp_cmp_readonly["obs_"] == "on") { 

 ?>
<input type="hidden" name="obs_" value="<?php echo $this->form_encode_input($obs_) . "\">" . $obs__val . ""; ?>
<?php } else { ?>
<span id="id_read_on_obs_" class="sc-ui-readonly-obs_ css_obs__line" style="<?php echo $sStyleReadLab_obs_; ?>"><?php echo $this->form_format_readonly("obs_", $this->form_encode_input($obs__val)); ?></span><span id="id_read_off_obs_" class="css_read_off_obs_<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_obs_; ?>">
 <textarea class="sc-js-input scFormObjectOdd css_obs__obj<?php echo $this->classes_100perc_fields['input'] ?>" style="white-space: pre-wrap;" name="obs_" id="id_sc_field_obs_" rows="2" cols="50"
 alt="{datatype: 'text', maxLength: 32767, allowedChars: '<?php echo $this->allowedCharsCharset("") ?>', lettersCase: '', enterTab: true, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" >
<?php echo $obs_; ?>
</textarea>
</span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_obs__frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_obs__text"></span></td></tr></table></td></tr></table></TD>
   <?php }?>

<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 2; ?>" >&nbsp;</TD>
<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>
<?php
           if ('novo' != $this->nmgp_opcao && !isset($this->nmgp_cmp_readonly['id_']))
           {
               $this->nmgp_cmp_readonly['id_'] = 'on';
           }
?>


   <?php
    if (!isset($this->nm_new_label['rh_solicitud_empleado_id_']))
    {
        $this->nm_new_label['rh_solicitud_empleado_id_'] = "Rh Solicitud Empleado Id";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $rh_solicitud_empleado_id_ = $this->rh_solicitud_empleado_id_;
   if (!isset($this->nmgp_cmp_hidden['rh_solicitud_empleado_id_']))
   {
       $this->nmgp_cmp_hidden['rh_solicitud_empleado_id_'] = 'off';
   }
   $sStyleHidden_rh_solicitud_empleado_id_ = '';
   if (isset($this->nmgp_cmp_hidden['rh_solicitud_empleado_id_']) && $this->nmgp_cmp_hidden['rh_solicitud_empleado_id_'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['rh_solicitud_empleado_id_']);
       $sStyleHidden_rh_solicitud_empleado_id_ = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_rh_solicitud_empleado_id_ = 'display: none;';
   $sStyleReadInp_rh_solicitud_empleado_id_ = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['rh_solicitud_empleado_id_']) && $this->nmgp_cmp_readonly['rh_solicitud_empleado_id_'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['rh_solicitud_empleado_id_']);
       $sStyleReadLab_rh_solicitud_empleado_id_ = '';
       $sStyleReadInp_rh_solicitud_empleado_id_ = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['rh_solicitud_empleado_id_']) && $this->nmgp_cmp_hidden['rh_solicitud_empleado_id_'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="rh_solicitud_empleado_id_" value="<?php echo $this->form_encode_input($rh_solicitud_empleado_id_) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormLabelOdd scUiLabelWidthFix css_rh_solicitud_empleado_id__label" id="hidden_field_label_rh_solicitud_empleado_id_" style="<?php echo $sStyleHidden_rh_solicitud_empleado_id_; ?>"><span id="id_label_rh_solicitud_empleado_id_"><?php echo $this->nm_new_label['rh_solicitud_empleado_id_']; ?></span><?php if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_empleados_solicitud_inline']['php_cmp_required']['rh_solicitud_empleado_id_']) || $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_empleados_solicitud_inline']['php_cmp_required']['rh_solicitud_empleado_id_'] == "on") { ?> <span class="scFormRequiredOdd">*</span> <?php }?></TD>
    <TD class="scFormDataOdd css_rh_solicitud_empleado_id__line" id="hidden_field_data_rh_solicitud_empleado_id_" style="<?php echo $sStyleHidden_rh_solicitud_empleado_id_; ?>"><table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_rh_solicitud_empleado_id__line" style="vertical-align: top;padding: 0px">
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["rh_solicitud_empleado_id_"]) &&  $this->nmgp_cmp_readonly["rh_solicitud_empleado_id_"] == "on") { 

 ?>
<input type="hidden" name="rh_solicitud_empleado_id_" value="<?php echo $this->form_encode_input($rh_solicitud_empleado_id_) . "\">" . $rh_solicitud_empleado_id_ . ""; ?>
<?php } else { ?>
<span id="id_read_on_rh_solicitud_empleado_id_" class="sc-ui-readonly-rh_solicitud_empleado_id_ css_rh_solicitud_empleado_id__line" style="<?php echo $sStyleReadLab_rh_solicitud_empleado_id_; ?>"><?php echo $this->form_format_readonly("rh_solicitud_empleado_id_", $this->form_encode_input($this->rh_solicitud_empleado_id_)); ?></span><span id="id_read_off_rh_solicitud_empleado_id_" class="css_read_off_rh_solicitud_empleado_id_<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_rh_solicitud_empleado_id_; ?>">
 <input class="sc-js-input scFormObjectOdd css_rh_solicitud_empleado_id__obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_rh_solicitud_empleado_id_" type=text name="rh_solicitud_empleado_id_" value="<?php echo $this->form_encode_input($rh_solicitud_empleado_id_) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=11"; } ?> alt="{datatype: 'integer', maxLength: 11, thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['rh_solicitud_empleado_id_']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['rh_solicitud_empleado_id_']['symbol_fmt']; ?>, allowNegative: false, onlyNegative: false, negativePos: <?php echo (4 == $this->field_config['rh_solicitud_empleado_id_']['format_neg'] ? "'suffix'" : "'prefix'") ?>, alignment: 'left', enterTab: true, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_rh_solicitud_empleado_id__frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_rh_solicitud_empleado_id__text"></span></td></tr></table></td></tr></table></TD>
   <?php }?>

<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 2; ?>" >&nbsp;</TD>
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
if (($this->Embutida_form || !$this->Embutida_call || $this->Grid_editavel || $this->Embutida_multi || ($this->Embutida_call && 'on' == $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_empleados_solicitud_inline']['embutida_liga_form_btn_nav'])) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_empleados_solicitud_inline']['run_iframe'] != "F" && $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_empleados_solicitud_inline']['run_iframe'] != "R")
{
?>
    <table style="border-collapse: collapse; border-width: 0px; width: 100%"><tr><td class="scFormToolbar" style="padding: 0px; spacing: 0px">
    <table style="border-collapse: collapse; border-width: 0px; width: 100%">
    <tr> 
     <td nowrap align="left" valign="middle" width="33%" class="scFormToolbarPadding"> 
<?php
}
if (($this->Embutida_form || !$this->Embutida_call || $this->Grid_editavel || $this->Embutida_multi || ($this->Embutida_call && 'on' == $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_empleados_solicitud_inline']['embutida_liga_form_btn_nav'])) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_empleados_solicitud_inline']['run_iframe'] != "F" && $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_empleados_solicitud_inline']['run_iframe'] != "R")
{
    $NM_btn = false;
?> 
     </td> 
     <td nowrap align="center" valign="middle" width="33%" class="scFormToolbarPadding"> 
<?php 
?> 
     </td> 
     <td nowrap align="right" valign="middle" width="33%" class="scFormToolbarPadding"> 
<?php 
}
if (($this->Embutida_form || !$this->Embutida_call || $this->Grid_editavel || $this->Embutida_multi || ($this->Embutida_call && 'on' == $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_empleados_solicitud_inline']['embutida_liga_form_btn_nav'])) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_empleados_solicitud_inline']['run_iframe'] != "F" && $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_empleados_solicitud_inline']['run_iframe'] != "R")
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
<?php if (('novo' != $this->nmgp_opcao || $this->Embutida_form) && !$this->nmgp_form_empty && $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_empleados_solicitud_inline']['run_iframe'] != "R" && $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_empleados_solicitud_inline']['run_iframe'] != "F") { if ('parcial' == $this->form_paginacao) {?><script>summary_atualiza(<?php echo ($_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_empleados_solicitud_inline']['reg_start'] + 1). ", " . $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_empleados_solicitud_inline']['reg_qtd'] . ", " . ($_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_empleados_solicitud_inline']['total'] + 1)?>);</script><?php }} ?>
<?php if (('novo' != $this->nmgp_opcao || $this->Embutida_form) && !$this->nmgp_form_empty && $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_empleados_solicitud_inline']['run_iframe'] != "R" && $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_empleados_solicitud_inline']['run_iframe'] != "F") { if ('total' == $this->form_paginacao) {?><script>summary_atualiza(1, <?php echo $this->sc_max_reg . ", " . $this->sc_max_reg?>);</script><?php }} ?>
<?php if (('novo' != $this->nmgp_opcao || $this->Embutida_form) && !$this->nmgp_form_empty && $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_empleados_solicitud_inline']['run_iframe'] != "R" && $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_empleados_solicitud_inline']['run_iframe'] != "F") { ?><script>navpage_atualiza('<?php echo $this->SC_nav_page ?>');</script><?php } ?>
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
  $nm_sc_blocos_da_pag = array(0);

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
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_empleados_solicitud_inline']['masterValue']))
{
    if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_empleados_solicitud_inline']['dashboard_info']['under_dashboard']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_empleados_solicitud_inline']['dashboard_info']['under_dashboard']) {
?>
var dbParentFrame = $(parent.document).find("[name='<?php echo $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_empleados_solicitud_inline']['dashboard_info']['parent_widget']; ?>']");
if (dbParentFrame && dbParentFrame[0] && dbParentFrame[0].contentWindow.scAjaxDetailValue)
{
<?php
        foreach ($_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_empleados_solicitud_inline']['masterValue'] as $cmp_master => $val_master)
        {
?>
    dbParentFrame[0].contentWindow.scAjaxDetailValue('<?php echo $cmp_master ?>', '<?php echo $val_master ?>');
<?php
        }
        unset($_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_empleados_solicitud_inline']['masterValue']);
?>
}
<?php
    }
    else {
?>
if (parent && parent.scAjaxDetailValue)
{
<?php
        foreach ($_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_empleados_solicitud_inline']['masterValue'] as $cmp_master => $val_master)
        {
?>
    parent.scAjaxDetailValue('<?php echo $cmp_master ?>', '<?php echo $val_master ?>');
<?php
        }
        unset($_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_empleados_solicitud_inline']['masterValue']);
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
    if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_empleados_solicitud_inline']['dashboard_info']['under_dashboard']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_empleados_solicitud_inline']['dashboard_info']['under_dashboard']) {
?>
<script>
 var dbParentFrame = $(parent.document).find("[name='<?php echo $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_empleados_solicitud_inline']['dashboard_info']['parent_widget']; ?>']");
 dbParentFrame[0].contentWindow.scAjaxDetailStatus("form_rh_empleados_solicitud_inline");
</script>
<?php
    }
    else {
        $sTamanhoIframe = isset($_POST['sc_ifr_height']) && '' != $_POST['sc_ifr_height'] ? '"' . $_POST['sc_ifr_height'] . '"' : '$(document).innerHeight()';
?>
<script>
 parent.scAjaxDetailStatus("form_rh_empleados_solicitud_inline");
 parent.scAjaxDetailHeight("form_rh_empleados_solicitud_inline", <?php echo $sTamanhoIframe; ?>);
</script>
<?php
    }
}
elseif (isset($_GET['script_case_detail']) && 'Y' == $_GET['script_case_detail'])
{
    if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_empleados_solicitud_inline']['dashboard_info']['under_dashboard']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_empleados_solicitud_inline']['dashboard_info']['under_dashboard']) {
    }
    else {
    $sTamanhoIframe = isset($_GET['sc_ifr_height']) && '' != $_GET['sc_ifr_height'] ? '"' . $_GET['sc_ifr_height'] . '"' : '$(document).innerHeight()';
?>
<script>
 if (0 == <?php echo $sTamanhoIframe; ?>) {
  setTimeout(function() {
   parent.scAjaxDetailHeight("form_rh_empleados_solicitud_inline", <?php echo $sTamanhoIframe; ?>);
  }, 100);
 }
 else {
  parent.scAjaxDetailHeight("form_rh_empleados_solicitud_inline", <?php echo $sTamanhoIframe; ?>);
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
if ($this->lig_edit_lookup && isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_empleados_solicitud_inline']['sc_modal']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_empleados_solicitud_inline']['sc_modal'])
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
	function scBtnFn_sys_format_alt() {
		if ($("#sc_b_upd_t.sc-unique-btn-1").length && $("#sc_b_upd_t.sc-unique-btn-1").is(":visible")) {
			nm_atualiza ('alterar');
			 return;
		}
		if ($("#sc_b_upd_t.sc-unique-btn-9").length && $("#sc_b_upd_t.sc-unique-btn-9").is(":visible")) {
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
		if ($("#sc_b_sai_t.sc-unique-btn-2").length && $("#sc_b_sai_t.sc-unique-btn-2").is(":visible")) {
			scFormClose_F6('<?php echo $nm_url_saida; ?>'); return false;
			 return;
		}
		if ($("#sc_b_sai_t.sc-unique-btn-3").length && $("#sc_b_sai_t.sc-unique-btn-3").is(":visible")) {
			scFormClose_F6('<?php echo $nm_url_saida; ?>'); return false;
			 return;
		}
		if ($("#sc_b_sai_t.sc-unique-btn-4").length && $("#sc_b_sai_t.sc-unique-btn-4").is(":visible")) {
			scFormClose_F6('<?php echo $nm_url_saida; ?>'); return false;
			 return;
		}
		if ($("#sc_b_sai_t.sc-unique-btn-10").length && $("#sc_b_sai_t.sc-unique-btn-10").is(":visible")) {
			scFormClose_F6('<?php echo $nm_url_saida; ?>'); return false;
			 return;
		}
		if ($("#sc_b_sai_t.sc-unique-btn-11").length && $("#sc_b_sai_t.sc-unique-btn-11").is(":visible")) {
			scFormClose_F6('<?php echo $nm_url_saida; ?>'); return false;
			 return;
		}
		if ($("#sc_b_sai_t.sc-unique-btn-12").length && $("#sc_b_sai_t.sc-unique-btn-12").is(":visible")) {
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
		if ($("#sc_b_ini_b.sc-unique-btn-5").length && $("#sc_b_ini_b.sc-unique-btn-5").is(":visible")) {
			nm_move ('inicio');
			 return;
		}
	}
	function scBtnFn_sys_format_ret() {
		if ($("#sc_b_ret_b.sc-unique-btn-6").length && $("#sc_b_ret_b.sc-unique-btn-6").is(":visible")) {
			nm_move ('retorna');
			 return;
		}
	}
	function scBtnFn_sys_format_ava() {
		if ($("#sc_b_avc_b.sc-unique-btn-7").length && $("#sc_b_avc_b.sc-unique-btn-7").is(":visible")) {
			nm_move ('avanca');
			 return;
		}
	}
	function scBtnFn_sys_format_fim() {
		if ($("#sc_b_fim_b.sc-unique-btn-8").length && $("#sc_b_fim_b.sc-unique-btn-8").is(":visible")) {
			nm_move ('final');
			 return;
		}
	}
</script>
<?php
$_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_empleados_solicitud_inline']['buttonStatus'] = $this->nmgp_botoes;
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
