<?php
class form_rh_empleados_solicitud_form extends form_rh_empleados_solicitud_apl
{
function Form_Init()
{
   global $sc_seq_vert, $nm_apl_dependente, $opcao_botoes, $nm_url_saida; 
?>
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
<?php
if ($this->Embutida_form && isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_empleados_solicitud']['sc_modal']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_empleados_solicitud']['sc_modal'] && isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_empleados_solicitud']['sc_redir_atualiz']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_empleados_solicitud']['sc_redir_atualiz'] == 'ok')
{
?>
  var sc_closeChange = true;
<?php
}
else
{
?>
  var sc_closeChange = false;
<?php
}
?>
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
   .scFormLabelOddMult a img[src$='<?php echo $this->Ini->Label_sort_desc ?>'], 
   .scFormLabelOddMult a img[src$='<?php echo $this->Ini->Label_sort_asc ?>']{opacity:1!important;} 
   .scFormLabelOddMult a img{opacity:0;transition:all .2s;} 
   .scFormLabelOddMult:HOVER a img{opacity:1;transition:all .2s;} 
 </style>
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
 if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_empleados_solicitud']['embutida_pdf']))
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
include_once("form_rh_empleados_solicitud_sajax_js.php");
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
    nm_sumario = "[<?php echo $this->Ini->Nm_lang['lang_othr_smry_info']?>]";
    nm_sumario = nm_sumario.replace("?start?", reg_ini);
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

include_once('form_rh_empleados_solicitud_jquery.php');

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


  scJQGeneralAdd();

  $(document).bind('drop dragover', function (e) {
      e.preventDefault();
  });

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
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_empleados_solicitud']['opc_ant'] = "novo";
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_empleados_solicitud']['recarga'] = "novo";
}
if (empty($_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_empleados_solicitud']['recarga']))
{
    $opcao_botoes = $this->nmgp_opcao;
}
else
{
    $opcao_botoes = $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_empleados_solicitud']['recarga'];
}
if ('novo' == $opcao_botoes && $this->Embutida_form)
{
    $opcao_botoes = 'inicio';
}
    $remove_margin = isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_empleados_solicitud']['dashboard_info']['remove_margin']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_empleados_solicitud']['dashboard_info']['remove_margin'] ? 'margin: 0; ' : '';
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
 include_once("form_rh_empleados_solicitud_js0.php");
?>
<script type="text/javascript"> 
nmdg_enter_tab = true;
  sc_quant_excl = <?php if (!isset($sc_check_excl)) {$sc_check_excl = array();} echo count($sc_check_excl); ?>; 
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
<?php
$_SESSION['scriptcase']['error_span_title']['form_rh_empleados_solicitud'] = $this->Ini->Error_icon_span;
$_SESSION['scriptcase']['error_icon_title']['form_rh_empleados_solicitud'] = '' != $this->Ini->Err_ico_title ? $this->Ini->path_icones . '/' . $this->Ini->Err_ico_title : '';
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
  if (!$this->Embutida_call && (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_empleados_solicitud']['mostra_cab']) || $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_empleados_solicitud']['mostra_cab'] != "N") && (!$_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_empleados_solicitud']['dashboard_info']['under_dashboard'] || !$_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_empleados_solicitud']['dashboard_info']['compact_mode'] || $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_empleados_solicitud']['dashboard_info']['maximized']))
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
        	<td id="lin1_col1" class="scFormHeaderFont"><span><?php if ($this->nmgp_opcao == "novo") { echo "" . $this->Ini->Nm_lang['lang_othr_frmi_title'] . " rh_empleados_solicitud"; } else { echo "" . $this->Ini->Nm_lang['lang_othr_frmu_title'] . " rh_empleados_solicitud"; } ?></span></td>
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
if (($this->Embutida_form || !$this->Embutida_call || $this->Grid_editavel || $this->Embutida_multi || ($this->Embutida_call && 'on' == $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_empleados_solicitud']['embutida_liga_form_btn_nav'])) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_empleados_solicitud']['run_iframe'] != "F" && $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_empleados_solicitud']['run_iframe'] != "R")
{
?>
    <table style="border-collapse: collapse; border-width: 0px; width: 100%"><tr><td class="scFormToolbar" style="padding: 0px; spacing: 0px">
    <table style="border-collapse: collapse; border-width: 0px; width: 100%">
    <tr> 
     <td nowrap align="left" valign="middle" width="33%" class="scFormToolbarPadding"> 
<?php
}
if (($this->Embutida_form || !$this->Embutida_call || $this->Grid_editavel || $this->Embutida_multi || ($this->Embutida_call && 'on' == $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_empleados_solicitud']['embutida_liga_form_btn_nav'])) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_empleados_solicitud']['run_iframe'] != "F" && $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_empleados_solicitud']['run_iframe'] != "R")
{
    $NM_btn = false;
?> 
     </td> 
     <td nowrap align="center" valign="middle" width="33%" class="scFormToolbarPadding"> 
<?php 
    if (($opcao_botoes != "novo") && (!isset($this->Grid_editavel) || !$this->Grid_editavel) && (!$this->Embutida_form) && (!$this->Embutida_call || $this->Embutida_multi)) {
        $sCondStyle = ($this->nmgp_botoes['update'] == "on") ? '' : 'display: none;';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "balterar", "scBtnFn_sys_format_alt()", "scBtnFn_sys_format_alt()", "sc_b_upd_t", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "", "sc-unique-btn-1", "", "");?>
 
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
    if ((!$this->Embutida_call) && ((!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_empleados_solicitud']['dashboard_info']['under_dashboard']) || !$_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_empleados_solicitud']['dashboard_info']['under_dashboard'] || (isset($this->is_calendar_app) && $this->is_calendar_app)))) {
        $sCondStyle = (isset($_SESSION['scriptcase']['nm_sc_retorno']) && !empty($_SESSION['scriptcase']['nm_sc_retorno']) && $nm_apl_dependente != 1 && $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_empleados_solicitud']['run_iframe'] != "F" && $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_empleados_solicitud']['run_iframe'] != "R" && !$this->aba_iframe && $this->nmgp_botoes['exit'] == "on") ? '' : 'display: none;';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "bsair", "scBtnFn_sys_format_sai()", "scBtnFn_sys_format_sai()", "sc_b_sai_t", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "", "sc-unique-btn-2", "", "");?>
 
<?php
        $NM_btn = true;
    }
    if ((!$this->Embutida_call) && ((!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_empleados_solicitud']['dashboard_info']['under_dashboard']) || !$_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_empleados_solicitud']['dashboard_info']['under_dashboard'] || (isset($this->is_calendar_app) && $this->is_calendar_app)))) {
        $sCondStyle = (!isset($_SESSION['scriptcase']['nm_sc_retorno']) || empty($_SESSION['scriptcase']['nm_sc_retorno']) || $nm_apl_dependente == 1 || $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_empleados_solicitud']['run_iframe'] == "F" || $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_empleados_solicitud']['run_iframe'] == "R" || $this->aba_iframe || $this->nmgp_botoes['exit'] != "on") && ($_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_empleados_solicitud']['run_iframe'] != "R" && $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_empleados_solicitud']['run_iframe'] != "F" && $this->nmgp_botoes['exit'] == "on") && ($nm_apl_dependente == 1 && $this->nmgp_botoes['exit'] == "on") ? '' : 'display: none;';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "bvoltar", "scBtnFn_sys_format_sai()", "scBtnFn_sys_format_sai()", "sc_b_sai_t", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "", "sc-unique-btn-3", "", "");?>
 
<?php
        $NM_btn = true;
    }
    if ((!$this->Embutida_call) && ((!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_empleados_solicitud']['dashboard_info']['under_dashboard']) || !$_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_empleados_solicitud']['dashboard_info']['under_dashboard'] || (isset($this->is_calendar_app) && $this->is_calendar_app)))) {
        $sCondStyle = (!isset($_SESSION['scriptcase']['nm_sc_retorno']) || empty($_SESSION['scriptcase']['nm_sc_retorno']) || $nm_apl_dependente == 1 || $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_empleados_solicitud']['run_iframe'] == "F" || $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_empleados_solicitud']['run_iframe'] == "R" || $this->aba_iframe || $this->nmgp_botoes['exit'] != "on") && ($_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_empleados_solicitud']['run_iframe'] != "R" && $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_empleados_solicitud']['run_iframe'] != "F" && $this->nmgp_botoes['exit'] == "on") && ($nm_apl_dependente != 1 || $this->nmgp_botoes['exit'] != "on") && ((!$this->aba_iframe || $this->is_calendar_app) && $this->nmgp_botoes['exit'] == "on") ? '' : 'display: none;';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "bsair", "scBtnFn_sys_format_sai()", "scBtnFn_sys_format_sai()", "sc_b_sai_t", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "", "sc-unique-btn-4", "", "");?>
 
<?php
        $NM_btn = true;
    }
}
if (($this->Embutida_form || !$this->Embutida_call || $this->Grid_editavel || $this->Embutida_multi || ($this->Embutida_call && 'on' == $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_empleados_solicitud']['embutida_liga_form_btn_nav'])) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_empleados_solicitud']['run_iframe'] != "F" && $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_empleados_solicitud']['run_iframe'] != "R")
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
  if ($this->nmgp_form_empty)
  {
       if (!empty($_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_empleados_solicitud']['where_filter']))
       {
           $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_empleados_solicitud']['empty_filter'] = true;
       }
       echo "<tr><td>";
  }
?>
<?php $sc_hidden_no = 1; $sc_hidden_yes = 0; ?>
   <a name="bloco_0"></a>
   <table width="100%" height="100%" cellpadding="0" cellspacing=0><tr valign="top"><td width="100%" height="">
<div id="div_hidden_bloco_0"><!-- bloco_c -->
     <div id="SC_tab_mult_reg">
<?php
}

function Form_Table($Table_refresh = false)
{
   global $sc_seq_vert, $nm_apl_dependente, $opcao_botoes, $nm_url_saida; 
   if ($Table_refresh) 
   { 
       ob_start();
   }
?>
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
<TABLE align="center" id="hidden_bloco_0" class="scFormTable<?php echo $this->classes_100perc_fields['table'] ?>" width="100%" style="height: 100%;"><?php
$labelRowCount = 0;
?>
   <tr class="sc-ui-header-row" id="sc-id-fixed-headers-row-<?php echo $labelRowCount++ ?>">
<?php
$orderColName = '';
$orderColOrient = '';
?>
    <script type="text/javascript">
     var orderImgAsc = "<?php echo $this->Ini->path_img_global . "/" . $this->Ini->Label_sort_asc ?>";
     var orderImgDesc = "<?php echo $this->Ini->path_img_global . "/" . $this->Ini->Label_sort_desc ?>";
     var orderImgNone = "<?php echo $this->Ini->path_img_global . "/" . $this->Ini->Label_sort ?>";
     var orderColName = "";
     function scSetOrderColumn(clickedColumn) {
      $(".sc-ui-img-order-column").attr("src", orderImgNone);
      if (clickedColumn != orderColName) {
       orderColName = clickedColumn;
       orderColOrient = orderImgAsc;
      }
      else if ("" != orderColName) {
       orderColOrient = orderColOrient == orderImgAsc ? orderImgDesc : orderImgAsc;
      }
      else {
       orderColName = "";
       orderColOrient = "";
      }
      $("#sc-id-img-order-" + orderColName).attr("src", orderColOrient);
     }
    </script>
<?php
     $Col_span = "";


       if (!$this->Embutida_form && $this->nmgp_opcao != "novo" && $this->nmgp_botoes['delete'] == "on") { $Col_span = " colspan=2"; }
 ?>

    <TD class="scFormLabelOddMult" style="display: none;" <?php echo $Col_span ?>> &nbsp; </TD>
   
   <?php if ($this->Embutida_form && $this->nmgp_botoes['insert'] == "on") {?>
    <TD class="scFormLabelOddMult"  width="10">  </TD>
   <?php }?>
   <?php if ($this->Embutida_form && $this->nmgp_botoes['insert'] != "on") {?>
    <TD class="scFormLabelOddMult"  width="10"> &nbsp; </TD>
   <?php }?>
   <?php if (isset($this->nmgp_cmp_hidden['identificacion_']) && $this->nmgp_cmp_hidden['identificacion_'] == 'off') { $sStyleHidden_identificacion_ = 'display: none'; }
      if (1 || !isset($this->nmgp_cmp_hidden['identificacion_']) || $this->nmgp_cmp_hidden['identificacion_'] == 'on') {
      if (!isset($this->nm_new_label['identificacion_'])) {
          $this->nm_new_label['identificacion_'] = "Identificacion"; } ?>

    <TD class="scFormLabelOddMult css_identificacion__label" id="hidden_field_label_identificacion_" style="<?php echo $sStyleHidden_identificacion_; ?>" > <?php echo $this->nm_new_label['identificacion_'] ?> <span class="scFormRequiredOddMult">*</span> </TD>
   <?php } ?>

   <?php if (isset($this->nmgp_cmp_hidden['nombre_']) && $this->nmgp_cmp_hidden['nombre_'] == 'off') { $sStyleHidden_nombre_ = 'display: none'; }
      if (1 || !isset($this->nmgp_cmp_hidden['nombre_']) || $this->nmgp_cmp_hidden['nombre_'] == 'on') {
      if (!isset($this->nm_new_label['nombre_'])) {
          $this->nm_new_label['nombre_'] = "Nombre"; } ?>

    <TD class="scFormLabelOddMult css_nombre__label" id="hidden_field_label_nombre_" style="<?php echo $sStyleHidden_nombre_; ?>" > <?php echo $this->nm_new_label['nombre_'] ?> <span class="scFormRequiredOddMult">*</span> </TD>
   <?php } ?>

   <?php if (isset($this->nmgp_cmp_hidden['motivo_']) && $this->nmgp_cmp_hidden['motivo_'] == 'off') { $sStyleHidden_motivo_ = 'display: none'; }
      if (1 || !isset($this->nmgp_cmp_hidden['motivo_']) || $this->nmgp_cmp_hidden['motivo_'] == 'on') {
      if (!isset($this->nm_new_label['motivo_'])) {
          $this->nm_new_label['motivo_'] = "Motivo"; } ?>

    <TD class="scFormLabelOddMult css_motivo__label" id="hidden_field_label_motivo_" style="<?php echo $sStyleHidden_motivo_; ?>" > <?php echo $this->nm_new_label['motivo_'] ?> <span class="scFormRequiredOddMult">*</span> </TD>
   <?php } ?>

   <?php if (isset($this->nmgp_cmp_hidden['cargo_']) && $this->nmgp_cmp_hidden['cargo_'] == 'off') { $sStyleHidden_cargo_ = 'display: none'; }
      if (1 || !isset($this->nmgp_cmp_hidden['cargo_']) || $this->nmgp_cmp_hidden['cargo_'] == 'on') {
      if (!isset($this->nm_new_label['cargo_'])) {
          $this->nm_new_label['cargo_'] = "Cargo"; } ?>

    <TD class="scFormLabelOddMult css_cargo__label" id="hidden_field_label_cargo_" style="<?php echo $sStyleHidden_cargo_; ?>" > <?php echo $this->nm_new_label['cargo_'] ?> <span class="scFormRequiredOddMult">*</span> </TD>
   <?php } ?>

   <?php if (isset($this->nmgp_cmp_hidden['tipo_contrato_']) && $this->nmgp_cmp_hidden['tipo_contrato_'] == 'off') { $sStyleHidden_tipo_contrato_ = 'display: none'; }
      if (1 || !isset($this->nmgp_cmp_hidden['tipo_contrato_']) || $this->nmgp_cmp_hidden['tipo_contrato_'] == 'on') {
      if (!isset($this->nm_new_label['tipo_contrato_'])) {
          $this->nm_new_label['tipo_contrato_'] = "Tipo Contrato"; } ?>

    <TD class="scFormLabelOddMult css_tipo_contrato__label" id="hidden_field_label_tipo_contrato_" style="<?php echo $sStyleHidden_tipo_contrato_; ?>" > <?php echo $this->nm_new_label['tipo_contrato_'] ?> <span class="scFormRequiredOddMult">*</span> </TD>
   <?php } ?>

   <?php if (isset($this->nmgp_cmp_hidden['salario_']) && $this->nmgp_cmp_hidden['salario_'] == 'off') { $sStyleHidden_salario_ = 'display: none'; }
      if (1 || !isset($this->nmgp_cmp_hidden['salario_']) || $this->nmgp_cmp_hidden['salario_'] == 'on') {
      if (!isset($this->nm_new_label['salario_'])) {
          $this->nm_new_label['salario_'] = "Salario"; } ?>

    <TD class="scFormLabelOddMult css_salario__label" id="hidden_field_label_salario_" style="<?php echo $sStyleHidden_salario_; ?>" > <?php echo $this->nm_new_label['salario_'] ?> <span class="scFormRequiredOddMult">*</span> </TD>
   <?php } ?>

   <?php if (isset($this->nmgp_cmp_hidden['experiencia_']) && $this->nmgp_cmp_hidden['experiencia_'] == 'off') { $sStyleHidden_experiencia_ = 'display: none'; }
      if (1 || !isset($this->nmgp_cmp_hidden['experiencia_']) || $this->nmgp_cmp_hidden['experiencia_'] == 'on') {
      if (!isset($this->nm_new_label['experiencia_'])) {
          $this->nm_new_label['experiencia_'] = "Experiencia (AÑOS)"; } ?>

    <TD class="scFormLabelOddMult css_experiencia__label" id="hidden_field_label_experiencia_" style="<?php echo $sStyleHidden_experiencia_; ?>" > <?php echo $this->nm_new_label['experiencia_'] ?> </TD>
   <?php } ?>

   <?php if (isset($this->nmgp_cmp_hidden['aux_transporte_']) && $this->nmgp_cmp_hidden['aux_transporte_'] == 'off') { $sStyleHidden_aux_transporte_ = 'display: none'; }
      if (1 || !isset($this->nmgp_cmp_hidden['aux_transporte_']) || $this->nmgp_cmp_hidden['aux_transporte_'] == 'on') {
      if (!isset($this->nm_new_label['aux_transporte_'])) {
          $this->nm_new_label['aux_transporte_'] = "Aux Transporte"; } ?>

    <TD class="scFormLabelOddMult css_aux_transporte__label" id="hidden_field_label_aux_transporte_" style="<?php echo $sStyleHidden_aux_transporte_; ?>" > <?php echo $this->nm_new_label['aux_transporte_'] ?> </TD>
   <?php } ?>

   <?php if (isset($this->nmgp_cmp_hidden['dotacion_']) && $this->nmgp_cmp_hidden['dotacion_'] == 'off') { $sStyleHidden_dotacion_ = 'display: none'; }
      if (1 || !isset($this->nmgp_cmp_hidden['dotacion_']) || $this->nmgp_cmp_hidden['dotacion_'] == 'on') {
      if (!isset($this->nm_new_label['dotacion_'])) {
          $this->nm_new_label['dotacion_'] = "Dotación"; } ?>

    <TD class="scFormLabelOddMult css_dotacion__label" id="hidden_field_label_dotacion_" style="<?php echo $sStyleHidden_dotacion_; ?>" > <?php echo $this->nm_new_label['dotacion_'] ?> </TD>
   <?php } ?>

   <?php if (isset($this->nmgp_cmp_hidden['aux_gastos_familiares_']) && $this->nmgp_cmp_hidden['aux_gastos_familiares_'] == 'off') { $sStyleHidden_aux_gastos_familiares_ = 'display: none'; }
      if (1 || !isset($this->nmgp_cmp_hidden['aux_gastos_familiares_']) || $this->nmgp_cmp_hidden['aux_gastos_familiares_'] == 'on') {
      if (!isset($this->nm_new_label['aux_gastos_familiares_'])) {
          $this->nm_new_label['aux_gastos_familiares_'] = "Aux. Extralegal"; } ?>

    <TD class="scFormLabelOddMult css_aux_gastos_familiares__label" id="hidden_field_label_aux_gastos_familiares_" style="<?php echo $sStyleHidden_aux_gastos_familiares_; ?>" > <?php echo $this->nm_new_label['aux_gastos_familiares_'] ?> </TD>
   <?php } ?>

   <?php if (isset($this->nmgp_cmp_hidden['computador_']) && $this->nmgp_cmp_hidden['computador_'] == 'off') { $sStyleHidden_computador_ = 'display: none'; }
      if (1 || !isset($this->nmgp_cmp_hidden['computador_']) || $this->nmgp_cmp_hidden['computador_'] == 'on') {
      if (!isset($this->nm_new_label['computador_'])) {
          $this->nm_new_label['computador_'] = "Computador"; } ?>

    <TD class="scFormLabelOddMult css_computador__label" id="hidden_field_label_computador_" style="<?php echo $sStyleHidden_computador_; ?>" > <?php echo $this->nm_new_label['computador_'] ?> </TD>
   <?php } ?>

   <?php if (isset($this->nmgp_cmp_hidden['celular_']) && $this->nmgp_cmp_hidden['celular_'] == 'off') { $sStyleHidden_celular_ = 'display: none'; }
      if (1 || !isset($this->nmgp_cmp_hidden['celular_']) || $this->nmgp_cmp_hidden['celular_'] == 'on') {
      if (!isset($this->nm_new_label['celular_'])) {
          $this->nm_new_label['celular_'] = "Celular"; } ?>

    <TD class="scFormLabelOddMult css_celular__label" id="hidden_field_label_celular_" style="<?php echo $sStyleHidden_celular_; ?>" > <?php echo $this->nm_new_label['celular_'] ?> </TD>
   <?php } ?>

   <?php if (isset($this->nmgp_cmp_hidden['correo_corporativo_']) && $this->nmgp_cmp_hidden['correo_corporativo_'] == 'off') { $sStyleHidden_correo_corporativo_ = 'display: none'; }
      if (1 || !isset($this->nmgp_cmp_hidden['correo_corporativo_']) || $this->nmgp_cmp_hidden['correo_corporativo_'] == 'on') {
      if (!isset($this->nm_new_label['correo_corporativo_'])) {
          $this->nm_new_label['correo_corporativo_'] = "Correo Corporativo"; } ?>

    <TD class="scFormLabelOddMult css_correo_corporativo__label" id="hidden_field_label_correo_corporativo_" style="<?php echo $sStyleHidden_correo_corporativo_; ?>" > <?php echo $this->nm_new_label['correo_corporativo_'] ?> </TD>
   <?php } ?>

   <?php if (isset($this->nmgp_cmp_hidden['obs_']) && $this->nmgp_cmp_hidden['obs_'] == 'off') { $sStyleHidden_obs_ = 'display: none'; }
      if (1 || !isset($this->nmgp_cmp_hidden['obs_']) || $this->nmgp_cmp_hidden['obs_'] == 'on') {
      if (!isset($this->nm_new_label['obs_'])) {
          $this->nm_new_label['obs_'] = "Obs"; } ?>

    <TD class="scFormLabelOddMult css_obs__label" id="hidden_field_label_obs_" style="<?php echo $sStyleHidden_obs_; ?>" > <?php echo $this->nm_new_label['obs_'] ?> </TD>
   <?php } ?>

   <?php if (isset($this->nmgp_cmp_hidden['rh_solicitud_empleado_id_']) && $this->nmgp_cmp_hidden['rh_solicitud_empleado_id_'] == 'off') { $sStyleHidden_rh_solicitud_empleado_id_ = 'display: none'; }
      if (1 || !isset($this->nmgp_cmp_hidden['rh_solicitud_empleado_id_']) || $this->nmgp_cmp_hidden['rh_solicitud_empleado_id_'] == 'on') {
      if (!isset($this->nm_new_label['rh_solicitud_empleado_id_'])) {
          $this->nm_new_label['rh_solicitud_empleado_id_'] = "Rh Solicitud Empleado Id"; } ?>

    <TD class="scFormLabelOddMult css_rh_solicitud_empleado_id__label" id="hidden_field_label_rh_solicitud_empleado_id_" style="<?php echo $sStyleHidden_rh_solicitud_empleado_id_; ?>" > <?php echo $this->nm_new_label['rh_solicitud_empleado_id_'] ?> <span class="scFormRequiredOddMult">*</span> </TD>
   <?php } ?>

   <?php if ((!isset($this->nmgp_cmp_hidden['id_']) || $this->nmgp_cmp_hidden['id_'] == 'on') && ((isset($this->Embutida_form) && $this->Embutida_form) || ($this->nmgp_opcao != "novo" && $this->nmgp_opc_ant != "incluir"))) { 
      if (!isset($this->nm_new_label['id_'])) {
          $this->nm_new_label['id_'] = "Id"; } ?>

    <TD class="scFormLabelOddMult css_id__label" id="hidden_field_label_id_" style="<?php echo $sStyleHidden_id_; ?>" > <?php echo $this->nm_new_label['id_'] ?> </TD>
   <?php }?>





    <script type="text/javascript">
     var orderColOrient = "<?php echo $orderColOrient ?>";
     scSetOrderColumn("<?php echo $orderColName ?>");
    </script>
   </tr>
<?php   
} 
function Form_Corpo($Line_Add = false, $Table_refresh = false) 
{ 
   global $sc_seq_vert; 
   $sc_hidden_no = 1; $sc_hidden_yes = 0;
   if ($Line_Add) 
   { 
       ob_start();
       $iStart = sizeof($this->form_vert_form_rh_empleados_solicitud);
       $guarda_nmgp_opcao = $this->nmgp_opcao;
       $guarda_form_vert_form_rh_empleados_solicitud = $this->form_vert_form_rh_empleados_solicitud;
       $this->nmgp_opcao = 'novo';
   } 
   if ($this->Embutida_form && empty($this->form_vert_form_rh_empleados_solicitud))
   {
       $sc_seq_vert = 0;
   }
           if ('novo' != $this->nmgp_opcao && !isset($this->nmgp_cmp_readonly['id_']))
           {
               $this->nmgp_cmp_readonly['id_'] = 'on';
           }
   foreach ($this->form_vert_form_rh_empleados_solicitud as $sc_seq_vert => $sc_lixo)
   {
       $this->loadRecordState($sc_seq_vert);
       if (isset($this->Embutida_ronly) && $this->Embutida_ronly && !$Line_Add)
       {
           $this->nmgp_cmp_readonly['identificacion_'] = true;
           $this->nmgp_cmp_readonly['nombre_'] = true;
           $this->nmgp_cmp_readonly['motivo_'] = true;
           $this->nmgp_cmp_readonly['cargo_'] = true;
           $this->nmgp_cmp_readonly['tipo_contrato_'] = true;
           $this->nmgp_cmp_readonly['salario_'] = true;
           $this->nmgp_cmp_readonly['experiencia_'] = true;
           $this->nmgp_cmp_readonly['aux_transporte_'] = true;
           $this->nmgp_cmp_readonly['dotacion_'] = true;
           $this->nmgp_cmp_readonly['aux_gastos_familiares_'] = true;
           $this->nmgp_cmp_readonly['computador_'] = true;
           $this->nmgp_cmp_readonly['celular_'] = true;
           $this->nmgp_cmp_readonly['correo_corporativo_'] = true;
           $this->nmgp_cmp_readonly['obs_'] = true;
           $this->nmgp_cmp_readonly['rh_solicitud_empleado_id_'] = true;
           $this->nmgp_cmp_readonly['id_'] = true;
       }
       elseif ($Line_Add)
       {
           if (!isset($this->nmgp_cmp_readonly['identificacion_']) || $this->nmgp_cmp_readonly['identificacion_'] != "on") {$this->nmgp_cmp_readonly['identificacion_'] = false;}
           if (!isset($this->nmgp_cmp_readonly['nombre_']) || $this->nmgp_cmp_readonly['nombre_'] != "on") {$this->nmgp_cmp_readonly['nombre_'] = false;}
           if (!isset($this->nmgp_cmp_readonly['motivo_']) || $this->nmgp_cmp_readonly['motivo_'] != "on") {$this->nmgp_cmp_readonly['motivo_'] = false;}
           if (!isset($this->nmgp_cmp_readonly['cargo_']) || $this->nmgp_cmp_readonly['cargo_'] != "on") {$this->nmgp_cmp_readonly['cargo_'] = false;}
           if (!isset($this->nmgp_cmp_readonly['tipo_contrato_']) || $this->nmgp_cmp_readonly['tipo_contrato_'] != "on") {$this->nmgp_cmp_readonly['tipo_contrato_'] = false;}
           if (!isset($this->nmgp_cmp_readonly['salario_']) || $this->nmgp_cmp_readonly['salario_'] != "on") {$this->nmgp_cmp_readonly['salario_'] = false;}
           if (!isset($this->nmgp_cmp_readonly['experiencia_']) || $this->nmgp_cmp_readonly['experiencia_'] != "on") {$this->nmgp_cmp_readonly['experiencia_'] = false;}
           if (!isset($this->nmgp_cmp_readonly['aux_transporte_']) || $this->nmgp_cmp_readonly['aux_transporte_'] != "on") {$this->nmgp_cmp_readonly['aux_transporte_'] = false;}
           if (!isset($this->nmgp_cmp_readonly['dotacion_']) || $this->nmgp_cmp_readonly['dotacion_'] != "on") {$this->nmgp_cmp_readonly['dotacion_'] = false;}
           if (!isset($this->nmgp_cmp_readonly['aux_gastos_familiares_']) || $this->nmgp_cmp_readonly['aux_gastos_familiares_'] != "on") {$this->nmgp_cmp_readonly['aux_gastos_familiares_'] = false;}
           if (!isset($this->nmgp_cmp_readonly['computador_']) || $this->nmgp_cmp_readonly['computador_'] != "on") {$this->nmgp_cmp_readonly['computador_'] = false;}
           if (!isset($this->nmgp_cmp_readonly['celular_']) || $this->nmgp_cmp_readonly['celular_'] != "on") {$this->nmgp_cmp_readonly['celular_'] = false;}
           if (!isset($this->nmgp_cmp_readonly['correo_corporativo_']) || $this->nmgp_cmp_readonly['correo_corporativo_'] != "on") {$this->nmgp_cmp_readonly['correo_corporativo_'] = false;}
           if (!isset($this->nmgp_cmp_readonly['obs_']) || $this->nmgp_cmp_readonly['obs_'] != "on") {$this->nmgp_cmp_readonly['obs_'] = false;}
           if (!isset($this->nmgp_cmp_readonly['rh_solicitud_empleado_id_']) || $this->nmgp_cmp_readonly['rh_solicitud_empleado_id_'] != "on") {$this->nmgp_cmp_readonly['rh_solicitud_empleado_id_'] = false;}
           if (!isset($this->nmgp_cmp_readonly['id_']) || $this->nmgp_cmp_readonly['id_'] != "on") {$this->nmgp_cmp_readonly['id_'] = false;}
       }
            if (isset($this->form_vert_form_preenchimento[$sc_seq_vert])) {
              foreach ($this->form_vert_form_preenchimento[$sc_seq_vert] as $sCmpNome => $mCmpVal)
              {
                  eval("\$this->" . $sCmpNome . " = \$mCmpVal;");
              }
            }
        $this->identificacion_ = $this->form_vert_form_rh_empleados_solicitud[$sc_seq_vert]['identificacion_']; 
       $identificacion_ = $this->identificacion_; 
       $sStyleHidden_identificacion_ = '';
       if (isset($sCheckRead_identificacion_))
       {
           unset($sCheckRead_identificacion_);
       }
       if (isset($this->nmgp_cmp_readonly['identificacion_']))
       {
           $sCheckRead_identificacion_ = $this->nmgp_cmp_readonly['identificacion_'];
       }
       if (isset($this->nmgp_cmp_hidden['identificacion_']) && $this->nmgp_cmp_hidden['identificacion_'] == 'off')
       {
           unset($this->nmgp_cmp_hidden['identificacion_']);
           $sStyleHidden_identificacion_ = 'display: none;';
       }
       $bTestReadOnly_identificacion_ = true;
       $sStyleReadLab_identificacion_ = 'display: none;';
       $sStyleReadInp_identificacion_ = '';
       if (isset($this->nmgp_cmp_readonly['identificacion_']) && $this->nmgp_cmp_readonly['identificacion_'] == 'on')
       {
           $bTestReadOnly_identificacion_ = false;
           unset($this->nmgp_cmp_readonly['identificacion_']);
           $sStyleReadLab_identificacion_ = '';
           $sStyleReadInp_identificacion_ = 'display: none;';
       }
       $this->nombre_ = $this->form_vert_form_rh_empleados_solicitud[$sc_seq_vert]['nombre_']; 
       $nombre_ = $this->nombre_; 
       $sStyleHidden_nombre_ = '';
       if (isset($sCheckRead_nombre_))
       {
           unset($sCheckRead_nombre_);
       }
       if (isset($this->nmgp_cmp_readonly['nombre_']))
       {
           $sCheckRead_nombre_ = $this->nmgp_cmp_readonly['nombre_'];
       }
       if (isset($this->nmgp_cmp_hidden['nombre_']) && $this->nmgp_cmp_hidden['nombre_'] == 'off')
       {
           unset($this->nmgp_cmp_hidden['nombre_']);
           $sStyleHidden_nombre_ = 'display: none;';
       }
       $bTestReadOnly_nombre_ = true;
       $sStyleReadLab_nombre_ = 'display: none;';
       $sStyleReadInp_nombre_ = '';
       if (isset($this->nmgp_cmp_readonly['nombre_']) && $this->nmgp_cmp_readonly['nombre_'] == 'on')
       {
           $bTestReadOnly_nombre_ = false;
           unset($this->nmgp_cmp_readonly['nombre_']);
           $sStyleReadLab_nombre_ = '';
           $sStyleReadInp_nombre_ = 'display: none;';
       }
       $this->motivo_ = $this->form_vert_form_rh_empleados_solicitud[$sc_seq_vert]['motivo_']; 
       $motivo_ = $this->motivo_; 
       $sStyleHidden_motivo_ = '';
       if (isset($sCheckRead_motivo_))
       {
           unset($sCheckRead_motivo_);
       }
       if (isset($this->nmgp_cmp_readonly['motivo_']))
       {
           $sCheckRead_motivo_ = $this->nmgp_cmp_readonly['motivo_'];
       }
       if (isset($this->nmgp_cmp_hidden['motivo_']) && $this->nmgp_cmp_hidden['motivo_'] == 'off')
       {
           unset($this->nmgp_cmp_hidden['motivo_']);
           $sStyleHidden_motivo_ = 'display: none;';
       }
       $bTestReadOnly_motivo_ = true;
       $sStyleReadLab_motivo_ = 'display: none;';
       $sStyleReadInp_motivo_ = '';
       if (isset($this->nmgp_cmp_readonly['motivo_']) && $this->nmgp_cmp_readonly['motivo_'] == 'on')
       {
           $bTestReadOnly_motivo_ = false;
           unset($this->nmgp_cmp_readonly['motivo_']);
           $sStyleReadLab_motivo_ = '';
           $sStyleReadInp_motivo_ = 'display: none;';
       }
       $this->cargo_ = $this->form_vert_form_rh_empleados_solicitud[$sc_seq_vert]['cargo_']; 
       $cargo_ = $this->cargo_; 
       $sStyleHidden_cargo_ = '';
       if (isset($sCheckRead_cargo_))
       {
           unset($sCheckRead_cargo_);
       }
       if (isset($this->nmgp_cmp_readonly['cargo_']))
       {
           $sCheckRead_cargo_ = $this->nmgp_cmp_readonly['cargo_'];
       }
       if (isset($this->nmgp_cmp_hidden['cargo_']) && $this->nmgp_cmp_hidden['cargo_'] == 'off')
       {
           unset($this->nmgp_cmp_hidden['cargo_']);
           $sStyleHidden_cargo_ = 'display: none;';
       }
       $bTestReadOnly_cargo_ = true;
       $sStyleReadLab_cargo_ = 'display: none;';
       $sStyleReadInp_cargo_ = '';
       if (isset($this->nmgp_cmp_readonly['cargo_']) && $this->nmgp_cmp_readonly['cargo_'] == 'on')
       {
           $bTestReadOnly_cargo_ = false;
           unset($this->nmgp_cmp_readonly['cargo_']);
           $sStyleReadLab_cargo_ = '';
           $sStyleReadInp_cargo_ = 'display: none;';
       }
       $this->tipo_contrato_ = $this->form_vert_form_rh_empleados_solicitud[$sc_seq_vert]['tipo_contrato_']; 
       $tipo_contrato_ = $this->tipo_contrato_; 
       $sStyleHidden_tipo_contrato_ = '';
       if (isset($sCheckRead_tipo_contrato_))
       {
           unset($sCheckRead_tipo_contrato_);
       }
       if (isset($this->nmgp_cmp_readonly['tipo_contrato_']))
       {
           $sCheckRead_tipo_contrato_ = $this->nmgp_cmp_readonly['tipo_contrato_'];
       }
       if (isset($this->nmgp_cmp_hidden['tipo_contrato_']) && $this->nmgp_cmp_hidden['tipo_contrato_'] == 'off')
       {
           unset($this->nmgp_cmp_hidden['tipo_contrato_']);
           $sStyleHidden_tipo_contrato_ = 'display: none;';
       }
       $bTestReadOnly_tipo_contrato_ = true;
       $sStyleReadLab_tipo_contrato_ = 'display: none;';
       $sStyleReadInp_tipo_contrato_ = '';
       if (isset($this->nmgp_cmp_readonly['tipo_contrato_']) && $this->nmgp_cmp_readonly['tipo_contrato_'] == 'on')
       {
           $bTestReadOnly_tipo_contrato_ = false;
           unset($this->nmgp_cmp_readonly['tipo_contrato_']);
           $sStyleReadLab_tipo_contrato_ = '';
           $sStyleReadInp_tipo_contrato_ = 'display: none;';
       }
       $this->salario_ = $this->form_vert_form_rh_empleados_solicitud[$sc_seq_vert]['salario_']; 
       $salario_ = $this->salario_; 
       $sStyleHidden_salario_ = '';
       if (isset($sCheckRead_salario_))
       {
           unset($sCheckRead_salario_);
       }
       if (isset($this->nmgp_cmp_readonly['salario_']))
       {
           $sCheckRead_salario_ = $this->nmgp_cmp_readonly['salario_'];
       }
       if (isset($this->nmgp_cmp_hidden['salario_']) && $this->nmgp_cmp_hidden['salario_'] == 'off')
       {
           unset($this->nmgp_cmp_hidden['salario_']);
           $sStyleHidden_salario_ = 'display: none;';
       }
       $bTestReadOnly_salario_ = true;
       $sStyleReadLab_salario_ = 'display: none;';
       $sStyleReadInp_salario_ = '';
       if (isset($this->nmgp_cmp_readonly['salario_']) && $this->nmgp_cmp_readonly['salario_'] == 'on')
       {
           $bTestReadOnly_salario_ = false;
           unset($this->nmgp_cmp_readonly['salario_']);
           $sStyleReadLab_salario_ = '';
           $sStyleReadInp_salario_ = 'display: none;';
       }
       $this->experiencia_ = $this->form_vert_form_rh_empleados_solicitud[$sc_seq_vert]['experiencia_']; 
       $experiencia_ = $this->experiencia_; 
       $sStyleHidden_experiencia_ = '';
       if (isset($sCheckRead_experiencia_))
       {
           unset($sCheckRead_experiencia_);
       }
       if (isset($this->nmgp_cmp_readonly['experiencia_']))
       {
           $sCheckRead_experiencia_ = $this->nmgp_cmp_readonly['experiencia_'];
       }
       if (isset($this->nmgp_cmp_hidden['experiencia_']) && $this->nmgp_cmp_hidden['experiencia_'] == 'off')
       {
           unset($this->nmgp_cmp_hidden['experiencia_']);
           $sStyleHidden_experiencia_ = 'display: none;';
       }
       $bTestReadOnly_experiencia_ = true;
       $sStyleReadLab_experiencia_ = 'display: none;';
       $sStyleReadInp_experiencia_ = '';
       if (isset($this->nmgp_cmp_readonly['experiencia_']) && $this->nmgp_cmp_readonly['experiencia_'] == 'on')
       {
           $bTestReadOnly_experiencia_ = false;
           unset($this->nmgp_cmp_readonly['experiencia_']);
           $sStyleReadLab_experiencia_ = '';
           $sStyleReadInp_experiencia_ = 'display: none;';
       }
       $this->aux_transporte_ = $this->form_vert_form_rh_empleados_solicitud[$sc_seq_vert]['aux_transporte_']; 
       $aux_transporte_ = $this->aux_transporte_; 
       $sStyleHidden_aux_transporte_ = '';
       if (isset($sCheckRead_aux_transporte_))
       {
           unset($sCheckRead_aux_transporte_);
       }
       if (isset($this->nmgp_cmp_readonly['aux_transporte_']))
       {
           $sCheckRead_aux_transporte_ = $this->nmgp_cmp_readonly['aux_transporte_'];
       }
       if (isset($this->nmgp_cmp_hidden['aux_transporte_']) && $this->nmgp_cmp_hidden['aux_transporte_'] == 'off')
       {
           unset($this->nmgp_cmp_hidden['aux_transporte_']);
           $sStyleHidden_aux_transporte_ = 'display: none;';
       }
       $bTestReadOnly_aux_transporte_ = true;
       $sStyleReadLab_aux_transporte_ = 'display: none;';
       $sStyleReadInp_aux_transporte_ = '';
       if (isset($this->nmgp_cmp_readonly['aux_transporte_']) && $this->nmgp_cmp_readonly['aux_transporte_'] == 'on')
       {
           $bTestReadOnly_aux_transporte_ = false;
           unset($this->nmgp_cmp_readonly['aux_transporte_']);
           $sStyleReadLab_aux_transporte_ = '';
           $sStyleReadInp_aux_transporte_ = 'display: none;';
       }
       $this->dotacion_ = $this->form_vert_form_rh_empleados_solicitud[$sc_seq_vert]['dotacion_']; 
       $dotacion_ = $this->dotacion_; 
       $sStyleHidden_dotacion_ = '';
       if (isset($sCheckRead_dotacion_))
       {
           unset($sCheckRead_dotacion_);
       }
       if (isset($this->nmgp_cmp_readonly['dotacion_']))
       {
           $sCheckRead_dotacion_ = $this->nmgp_cmp_readonly['dotacion_'];
       }
       if (isset($this->nmgp_cmp_hidden['dotacion_']) && $this->nmgp_cmp_hidden['dotacion_'] == 'off')
       {
           unset($this->nmgp_cmp_hidden['dotacion_']);
           $sStyleHidden_dotacion_ = 'display: none;';
       }
       $bTestReadOnly_dotacion_ = true;
       $sStyleReadLab_dotacion_ = 'display: none;';
       $sStyleReadInp_dotacion_ = '';
       if (isset($this->nmgp_cmp_readonly['dotacion_']) && $this->nmgp_cmp_readonly['dotacion_'] == 'on')
       {
           $bTestReadOnly_dotacion_ = false;
           unset($this->nmgp_cmp_readonly['dotacion_']);
           $sStyleReadLab_dotacion_ = '';
           $sStyleReadInp_dotacion_ = 'display: none;';
       }
       $this->aux_gastos_familiares_ = $this->form_vert_form_rh_empleados_solicitud[$sc_seq_vert]['aux_gastos_familiares_']; 
       $aux_gastos_familiares_ = $this->aux_gastos_familiares_; 
       $sStyleHidden_aux_gastos_familiares_ = '';
       if (isset($sCheckRead_aux_gastos_familiares_))
       {
           unset($sCheckRead_aux_gastos_familiares_);
       }
       if (isset($this->nmgp_cmp_readonly['aux_gastos_familiares_']))
       {
           $sCheckRead_aux_gastos_familiares_ = $this->nmgp_cmp_readonly['aux_gastos_familiares_'];
       }
       if (isset($this->nmgp_cmp_hidden['aux_gastos_familiares_']) && $this->nmgp_cmp_hidden['aux_gastos_familiares_'] == 'off')
       {
           unset($this->nmgp_cmp_hidden['aux_gastos_familiares_']);
           $sStyleHidden_aux_gastos_familiares_ = 'display: none;';
       }
       $bTestReadOnly_aux_gastos_familiares_ = true;
       $sStyleReadLab_aux_gastos_familiares_ = 'display: none;';
       $sStyleReadInp_aux_gastos_familiares_ = '';
       if (isset($this->nmgp_cmp_readonly['aux_gastos_familiares_']) && $this->nmgp_cmp_readonly['aux_gastos_familiares_'] == 'on')
       {
           $bTestReadOnly_aux_gastos_familiares_ = false;
           unset($this->nmgp_cmp_readonly['aux_gastos_familiares_']);
           $sStyleReadLab_aux_gastos_familiares_ = '';
           $sStyleReadInp_aux_gastos_familiares_ = 'display: none;';
       }
       $this->computador_ = $this->form_vert_form_rh_empleados_solicitud[$sc_seq_vert]['computador_']; 
       $computador_ = $this->computador_; 
       $sStyleHidden_computador_ = '';
       if (isset($sCheckRead_computador_))
       {
           unset($sCheckRead_computador_);
       }
       if (isset($this->nmgp_cmp_readonly['computador_']))
       {
           $sCheckRead_computador_ = $this->nmgp_cmp_readonly['computador_'];
       }
       if (isset($this->nmgp_cmp_hidden['computador_']) && $this->nmgp_cmp_hidden['computador_'] == 'off')
       {
           unset($this->nmgp_cmp_hidden['computador_']);
           $sStyleHidden_computador_ = 'display: none;';
       }
       $bTestReadOnly_computador_ = true;
       $sStyleReadLab_computador_ = 'display: none;';
       $sStyleReadInp_computador_ = '';
       if (isset($this->nmgp_cmp_readonly['computador_']) && $this->nmgp_cmp_readonly['computador_'] == 'on')
       {
           $bTestReadOnly_computador_ = false;
           unset($this->nmgp_cmp_readonly['computador_']);
           $sStyleReadLab_computador_ = '';
           $sStyleReadInp_computador_ = 'display: none;';
       }
       $this->celular_ = $this->form_vert_form_rh_empleados_solicitud[$sc_seq_vert]['celular_']; 
       $celular_ = $this->celular_; 
       $sStyleHidden_celular_ = '';
       if (isset($sCheckRead_celular_))
       {
           unset($sCheckRead_celular_);
       }
       if (isset($this->nmgp_cmp_readonly['celular_']))
       {
           $sCheckRead_celular_ = $this->nmgp_cmp_readonly['celular_'];
       }
       if (isset($this->nmgp_cmp_hidden['celular_']) && $this->nmgp_cmp_hidden['celular_'] == 'off')
       {
           unset($this->nmgp_cmp_hidden['celular_']);
           $sStyleHidden_celular_ = 'display: none;';
       }
       $bTestReadOnly_celular_ = true;
       $sStyleReadLab_celular_ = 'display: none;';
       $sStyleReadInp_celular_ = '';
       if (isset($this->nmgp_cmp_readonly['celular_']) && $this->nmgp_cmp_readonly['celular_'] == 'on')
       {
           $bTestReadOnly_celular_ = false;
           unset($this->nmgp_cmp_readonly['celular_']);
           $sStyleReadLab_celular_ = '';
           $sStyleReadInp_celular_ = 'display: none;';
       }
       $this->correo_corporativo_ = $this->form_vert_form_rh_empleados_solicitud[$sc_seq_vert]['correo_corporativo_']; 
       $correo_corporativo_ = $this->correo_corporativo_; 
       $sStyleHidden_correo_corporativo_ = '';
       if (isset($sCheckRead_correo_corporativo_))
       {
           unset($sCheckRead_correo_corporativo_);
       }
       if (isset($this->nmgp_cmp_readonly['correo_corporativo_']))
       {
           $sCheckRead_correo_corporativo_ = $this->nmgp_cmp_readonly['correo_corporativo_'];
       }
       if (isset($this->nmgp_cmp_hidden['correo_corporativo_']) && $this->nmgp_cmp_hidden['correo_corporativo_'] == 'off')
       {
           unset($this->nmgp_cmp_hidden['correo_corporativo_']);
           $sStyleHidden_correo_corporativo_ = 'display: none;';
       }
       $bTestReadOnly_correo_corporativo_ = true;
       $sStyleReadLab_correo_corporativo_ = 'display: none;';
       $sStyleReadInp_correo_corporativo_ = '';
       if (isset($this->nmgp_cmp_readonly['correo_corporativo_']) && $this->nmgp_cmp_readonly['correo_corporativo_'] == 'on')
       {
           $bTestReadOnly_correo_corporativo_ = false;
           unset($this->nmgp_cmp_readonly['correo_corporativo_']);
           $sStyleReadLab_correo_corporativo_ = '';
           $sStyleReadInp_correo_corporativo_ = 'display: none;';
       }
       $this->obs_ = $this->form_vert_form_rh_empleados_solicitud[$sc_seq_vert]['obs_']; 
       $obs_ = $this->obs_; 
       $obs__tmp = str_replace(array('\r\n', '\n\r', '\n', '\r'), array("\r\n", "\n\r", "\n", "\r"), $obs_);
       $obs__val = $obs__tmp;
       $sStyleHidden_obs_ = '';
       if (isset($sCheckRead_obs_))
       {
           unset($sCheckRead_obs_);
       }
       if (isset($this->nmgp_cmp_readonly['obs_']))
       {
           $sCheckRead_obs_ = $this->nmgp_cmp_readonly['obs_'];
       }
       if (isset($this->nmgp_cmp_hidden['obs_']) && $this->nmgp_cmp_hidden['obs_'] == 'off')
       {
           unset($this->nmgp_cmp_hidden['obs_']);
           $sStyleHidden_obs_ = 'display: none;';
       }
       $bTestReadOnly_obs_ = true;
       $sStyleReadLab_obs_ = 'display: none;';
       $sStyleReadInp_obs_ = '';
       if (isset($this->nmgp_cmp_readonly['obs_']) && $this->nmgp_cmp_readonly['obs_'] == 'on')
       {
           $bTestReadOnly_obs_ = false;
           unset($this->nmgp_cmp_readonly['obs_']);
           $sStyleReadLab_obs_ = '';
           $sStyleReadInp_obs_ = 'display: none;';
       }
       $this->rh_solicitud_empleado_id_ = $this->form_vert_form_rh_empleados_solicitud[$sc_seq_vert]['rh_solicitud_empleado_id_']; 
       $rh_solicitud_empleado_id_ = $this->rh_solicitud_empleado_id_; 
       if (!isset($this->nmgp_cmp_hidden['rh_solicitud_empleado_id_']))
       {
           $this->nmgp_cmp_hidden['rh_solicitud_empleado_id_'] = 'off';
       }
       $sStyleHidden_rh_solicitud_empleado_id_ = '';
       if (isset($sCheckRead_rh_solicitud_empleado_id_))
       {
           unset($sCheckRead_rh_solicitud_empleado_id_);
       }
       if (isset($this->nmgp_cmp_readonly['rh_solicitud_empleado_id_']))
       {
           $sCheckRead_rh_solicitud_empleado_id_ = $this->nmgp_cmp_readonly['rh_solicitud_empleado_id_'];
       }
       if (isset($this->nmgp_cmp_hidden['rh_solicitud_empleado_id_']) && $this->nmgp_cmp_hidden['rh_solicitud_empleado_id_'] == 'off')
       {
           unset($this->nmgp_cmp_hidden['rh_solicitud_empleado_id_']);
           $sStyleHidden_rh_solicitud_empleado_id_ = 'display: none;';
       }
       $bTestReadOnly_rh_solicitud_empleado_id_ = true;
       $sStyleReadLab_rh_solicitud_empleado_id_ = 'display: none;';
       $sStyleReadInp_rh_solicitud_empleado_id_ = '';
       if (isset($this->nmgp_cmp_readonly['rh_solicitud_empleado_id_']) && $this->nmgp_cmp_readonly['rh_solicitud_empleado_id_'] == 'on')
       {
           $bTestReadOnly_rh_solicitud_empleado_id_ = false;
           unset($this->nmgp_cmp_readonly['rh_solicitud_empleado_id_']);
           $sStyleReadLab_rh_solicitud_empleado_id_ = '';
           $sStyleReadInp_rh_solicitud_empleado_id_ = 'display: none;';
       }
       $this->id_ = $this->form_vert_form_rh_empleados_solicitud[$sc_seq_vert]['id_']; 
       $id_ = $this->id_; 
       if (!isset($this->nmgp_cmp_hidden['id_']))
       {
           $this->nmgp_cmp_hidden['id_'] = 'off';
       }
       $sStyleHidden_id_ = '';
       if (isset($sCheckRead_id_))
       {
           unset($sCheckRead_id_);
       }
       if (isset($this->nmgp_cmp_readonly['id_']))
       {
           $sCheckRead_id_ = $this->nmgp_cmp_readonly['id_'];
       }
       if (isset($this->nmgp_cmp_hidden['id_']) && $this->nmgp_cmp_hidden['id_'] == 'off')
       {
           unset($this->nmgp_cmp_hidden['id_']);
           $sStyleHidden_id_ = 'display: none;';
       }
       $bTestReadOnly_id_ = true;
       $sStyleReadLab_id_ = 'display: none;';
       $sStyleReadInp_id_ = '';
       if (/*($this->nmgp_opcao != "novo" && $this->nmgp_opc_ant != "incluir") || */(isset($this->nmgp_cmp_readonly["id_"]) &&  $this->nmgp_cmp_readonly["id_"] == "on"))
       {
           $bTestReadOnly_id_ = false;
           unset($this->nmgp_cmp_readonly['id_']);
           $sStyleReadLab_id_ = '';
           $sStyleReadInp_id_ = 'display: none;';
       }

       $nm_cor_fun_vert = (isset($nm_cor_fun_vert) && $nm_cor_fun_vert == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
       $nm_img_fun_cel  = (isset($nm_img_fun_cel)  && $nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);

       $sHideNewLine = '';
?>   
   <tr id="idVertRow<?php echo $sc_seq_vert; ?>"<?php echo $sHideNewLine; ?>>


   
    <TD class="scFormDataOddMult"  id="hidden_field_data_sc_seq<?php echo $sc_seq_vert; ?>"  style="display: none;"> <?php echo $sc_seq_vert; ?> </TD>
   
   <?php if (!$this->Embutida_form && $this->nmgp_opcao != "novo" && $this->nmgp_botoes['delete'] == "on") {?>
    <TD class="scFormDataOddMult" > 
<input type="checkbox" name="sc_check_vert[<?php echo $sc_seq_vert ?>]" value="<?php echo $sc_seq_vert . "\""; if (in_array($sc_seq_vert, $sc_check_excl)) { echo " checked";} ?> onclick="if (this.checked) {sc_quant_excl++; } else {sc_quant_excl--; }" class="sc-js-input" alt="{type: 'checkbox', enterTab: true}"> </TD>
   <?php }?>
   <?php if ($this->Embutida_form) {?>
    <TD class="scFormDataOddMult"  id="hidden_field_data_sc_actions<?php echo $sc_seq_vert; ?>" NOWRAP> <?php if ($this->nmgp_opcao != "novo") {
    if ($this->nmgp_botoes['delete'] == "off") {
        $sDisplayDelete = 'display: none';
    }
    else {
        $sDisplayDelete = '';
    }
?>
<?php echo nmButtonOutput($this->arr_buttons, "bmd_excluir", "nm_atualiza_line('excluir', " . $sc_seq_vert . ")", "nm_atualiza_line('excluir', " . $sc_seq_vert . ")", "sc_exc_line_" . $sc_seq_vert . "", "", "", "" . $sDisplayDelete. "", "", "", "", $this->Ini->path_botoes, "", "", "", "", "");?>
<?php }?>

<?php
if ($this->nmgp_opcao != "novo") {
    if ($this->nmgp_botoes['update'] == "off") {
        $sDisplayUpdate = 'display: none';
    }
    else {
        $sDisplayUpdate = '';
    }
    if ($this->Embutida_ronly) {
?>
<?php echo nmButtonOutput($this->arr_buttons, "bmd_edit", "sc_inline_form(" . $sc_seq_vert . ", 'id_', 500, 450)", "sc_inline_form(" . $sc_seq_vert . ", 'id_', 500, 450)", "sc_open_line_" . $sc_seq_vert . "", "", "", "" . $sDisplayUpdate. "", "", "", "", $this->Ini->path_botoes, "", "", "", "", "");?>
<?php
        $sButDisp = 'display: none';
    }
    else
    {
        $sButDisp = $sDisplayUpdate;
    }
?>
<?php echo nmButtonOutput($this->arr_buttons, "bmd_alterar", "findPos(this); nm_atualiza_line('alterar', " . $sc_seq_vert . ")", "findPos(this); nm_atualiza_line('alterar', " . $sc_seq_vert . ")", "sc_upd_line_" . $sc_seq_vert . "", "", "", "" . $sButDisp. "", "", "", "", $this->Ini->path_botoes, "", "", "", "", "");?>
<?php
}
?>

<?php if ($this->nmgp_botoes['insert'] == "on" && $this->nmgp_opcao == "novo") {?>
<?php echo nmButtonOutput($this->arr_buttons, "bmd_incluir", "findPos(this); nm_atualiza_line('incluir', " . $sc_seq_vert . ")", "findPos(this); nm_atualiza_line('incluir', " . $sc_seq_vert . ")", "sc_ins_line_" . $sc_seq_vert . "", "", "", "display: ''", "", "", "", $this->Ini->path_botoes, "", "", "", "", "");?>
<?php if ($this->nmgp_botoes['delete'] == "on") {?>
<?php echo nmButtonOutput($this->arr_buttons, "bmd_excluir", "nm_atualiza_line('excluir', " . $sc_seq_vert . ")", "nm_atualiza_line('excluir', " . $sc_seq_vert . ")", "sc_exc_line_" . $sc_seq_vert . "", "", "", "display: none", "", "", "", $this->Ini->path_botoes, "", "", "", "", "");?>
<?php }?>

<?php if ($Line_Add && $this->Embutida_ronly) {?>
<?php echo nmButtonOutput($this->arr_buttons, "bmd_edit", "sc_inline_form(" . $sc_seq_vert . ", 'id_', 500, 450)", "sc_inline_form(" . $sc_seq_vert . ", 'id_', 500, 450)", "sc_open_line_" . $sc_seq_vert . "", "", "", "display: none", "", "", "", $this->Ini->path_botoes, "", "", "", "", "");?>
<?php }?>

<?php if ($this->nmgp_botoes['update'] == "on") {?>
<?php echo nmButtonOutput($this->arr_buttons, "bmd_alterar", "findPos(this); nm_atualiza_line('alterar', " . $sc_seq_vert . ")", "findPos(this); nm_atualiza_line('alterar', " . $sc_seq_vert . ")", "sc_upd_line_" . $sc_seq_vert . "", "", "", "display: none", "", "", "", $this->Ini->path_botoes, "", "", "", "", "");?>
<?php }?>
<?php }?>
<?php if ($this->nmgp_botoes['insert'] == "on") {?>
<?php echo nmButtonOutput($this->arr_buttons, "bmd_novo", "do_ajax_form_rh_empleados_solicitud_add_new_line(" . $sc_seq_vert . ")", "do_ajax_form_rh_empleados_solicitud_add_new_line(" . $sc_seq_vert . ")", "sc_new_line_" . $sc_seq_vert . "", "", "", "display: none", "", "", "", $this->Ini->path_botoes, "", "", "", "", "");?>
<?php }?>
<?php
  $Style_add_line = (!$Line_Add) ? "display: none" : "";
?>
<?php echo nmButtonOutput($this->arr_buttons, "bmd_cancelar", "do_ajax_form_rh_empleados_solicitud_cancel_insert(" . $sc_seq_vert . ")", "do_ajax_form_rh_empleados_solicitud_cancel_insert(" . $sc_seq_vert . ")", "sc_canceli_line_" . $sc_seq_vert . "", "", "", "" . $Style_add_line . "", "", "", "", $this->Ini->path_botoes, "", "", "", "", "");?>
<?php echo nmButtonOutput($this->arr_buttons, "bmd_cancelar", "do_ajax_form_rh_empleados_solicitud_cancel_update(" . $sc_seq_vert . ")", "do_ajax_form_rh_empleados_solicitud_cancel_update(" . $sc_seq_vert . ")", "sc_cancelu_line_" . $sc_seq_vert . "", "", "", "display: none", "", "", "", $this->Ini->path_botoes, "", "", "", "", "");?>
 </TD>
   <?php }?>
   <?php if (isset($this->nmgp_cmp_hidden['identificacion_']) && $this->nmgp_cmp_hidden['identificacion_'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="identificacion_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($identificacion_) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOddMult css_identificacion__line" id="hidden_field_data_identificacion_<?php echo $sc_seq_vert; ?>" style="<?php echo $sStyleHidden_identificacion_; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOddMult css_identificacion__line" style="vertical-align: top;padding: 0px">
<?php if ($bTestReadOnly_identificacion_ && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["identificacion_"]) &&  $this->nmgp_cmp_readonly["identificacion_"] == "on") { 

 ?>
<input type="hidden" name="identificacion_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($identificacion_) . "\">" . $identificacion_ . ""; ?>
<?php } else { ?>
<span id="id_read_on_identificacion_<?php echo $sc_seq_vert ?>" class="sc-ui-readonly-identificacion_<?php echo $sc_seq_vert ?> css_identificacion__line" style="<?php echo $sStyleReadLab_identificacion_; ?>"><?php echo $this->form_format_readonly("identificacion_", $this->form_encode_input($this->identificacion_)); ?></span><span id="id_read_off_identificacion_<?php echo $sc_seq_vert ?>" class="css_read_off_identificacion_<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_identificacion_; ?>">
 <input class="sc-js-input scFormObjectOddMult css_identificacion__obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_identificacion_<?php echo $sc_seq_vert ?>" type=text name="identificacion_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($identificacion_) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=50"; } ?> maxlength=50 alt="{datatype: 'text', maxLength: 50, allowedChars: '<?php echo $this->allowedCharsCharset("0123456789") ?>', lettersCase: '', enterTab: true, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddMultWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_identificacion_<?php echo $sc_seq_vert; ?>_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_identificacion_<?php echo $sc_seq_vert; ?>_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>

   <?php if (isset($this->nmgp_cmp_hidden['nombre_']) && $this->nmgp_cmp_hidden['nombre_'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="nombre_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($nombre_) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOddMult css_nombre__line" id="hidden_field_data_nombre_<?php echo $sc_seq_vert; ?>" style="<?php echo $sStyleHidden_nombre_; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOddMult css_nombre__line" style="vertical-align: top;padding: 0px">
<?php if ($bTestReadOnly_nombre_ && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["nombre_"]) &&  $this->nmgp_cmp_readonly["nombre_"] == "on") { 

 ?>
<input type="hidden" name="nombre_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($nombre_) . "\">" . $nombre_ . ""; ?>
<?php } else { ?>
<span id="id_read_on_nombre_<?php echo $sc_seq_vert ?>" class="sc-ui-readonly-nombre_<?php echo $sc_seq_vert ?> css_nombre__line" style="<?php echo $sStyleReadLab_nombre_; ?>"><?php echo $this->form_format_readonly("nombre_", $this->form_encode_input($this->nombre_)); ?></span><span id="id_read_off_nombre_<?php echo $sc_seq_vert ?>" class="css_read_off_nombre_<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_nombre_; ?>">
 <input class="sc-js-input scFormObjectOddMult css_nombre__obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_nombre_<?php echo $sc_seq_vert ?>" type=text name="nombre_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($nombre_) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=50"; } ?> maxlength=255 alt="{datatype: 'text', maxLength: 255, allowedChars: '<?php echo $this->allowedCharsCharset("") ?>', lettersCase: '', enterTab: true, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddMultWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_nombre_<?php echo $sc_seq_vert; ?>_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_nombre_<?php echo $sc_seq_vert; ?>_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>

   <?php if (isset($this->nmgp_cmp_hidden['motivo_']) && $this->nmgp_cmp_hidden['motivo_'] == 'off') { $sc_hidden_yes++; ?>
<input type=hidden name="motivo_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($this->motivo_) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOddMult css_motivo__line" id="hidden_field_data_motivo_<?php echo $sc_seq_vert; ?>" style="<?php echo $sStyleHidden_motivo_; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOddMult css_motivo__line" style="vertical-align: top;padding: 0px">
<?php if ($bTestReadOnly_motivo_ && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["motivo_"]) &&  $this->nmgp_cmp_readonly["motivo_"] == "on") { 

$motivo__look = "";
 if ($this->motivo_ == "1") { $motivo__look .= "CARGO NUEVO" ;} 
 if ($this->motivo_ == "2") { $motivo__look .= "REEMPLAZO POR LICENCIA O INCAPACIDAD" ;} 
 if ($this->motivo_ == "3") { $motivo__look .= "REEMPLAZO POR VACACIONES" ;} 
 if ($this->motivo_ == "4") { $motivo__look .= "REEMPLAZO POR VACANTE" ;} 
 if (empty($motivo__look)) { $motivo__look = $this->motivo_; }
?>
<input type="hidden" name="motivo_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($motivo_) . "\">" . $motivo__look . ""; ?>
<?php } else { ?>
<?php

$motivo__look = "";
 if ($this->motivo_ == "1") { $motivo__look .= "CARGO NUEVO" ;} 
 if ($this->motivo_ == "2") { $motivo__look .= "REEMPLAZO POR LICENCIA O INCAPACIDAD" ;} 
 if ($this->motivo_ == "3") { $motivo__look .= "REEMPLAZO POR VACACIONES" ;} 
 if ($this->motivo_ == "4") { $motivo__look .= "REEMPLAZO POR VACANTE" ;} 
 if (empty($motivo__look)) { $motivo__look = $this->motivo_; }
?>
<span id="id_read_on_motivo_<?php echo $sc_seq_vert ; ?>" class="css_motivo__line"  style="<?php echo $sStyleReadLab_motivo_; ?>"><?php echo $this->form_format_readonly("motivo_", $this->form_encode_input($motivo__look)); ?></span><span id="id_read_off_motivo_<?php echo $sc_seq_vert ; ?>" class="css_read_off_motivo_<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap; <?php echo $sStyleReadInp_motivo_; ?>">
 <span id="idAjaxSelect_motivo_<?php echo $sc_seq_vert ?>" class="<?php echo $this->classes_100perc_fields['span_select'] ?>"><select class="sc-js-input scFormObjectOddMult css_motivo__obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_motivo_<?php echo $sc_seq_vert ?>" name="motivo_<?php echo $sc_seq_vert ?>" size="1" alt="{type: 'select', enterTab: true}">
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_empleados_solicitud']['Lookup_motivo_'][] = ''; ?>
 <option value=""></option>
 <option  value="1" <?php  if ($this->motivo_ == "1") { echo " selected" ;} ?>>CARGO NUEVO</option>
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_empleados_solicitud']['Lookup_motivo_'][] = '1'; ?>
 <option  value="2" <?php  if ($this->motivo_ == "2") { echo " selected" ;} ?>>REEMPLAZO POR LICENCIA O INCAPACIDAD</option>
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_empleados_solicitud']['Lookup_motivo_'][] = '2'; ?>
 <option  value="3" <?php  if ($this->motivo_ == "3") { echo " selected" ;} ?>>REEMPLAZO POR VACACIONES</option>
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_empleados_solicitud']['Lookup_motivo_'][] = '3'; ?>
 <option  value="4" <?php  if ($this->motivo_ == "4") { echo " selected" ;} ?>>REEMPLAZO POR VACANTE</option>
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_empleados_solicitud']['Lookup_motivo_'][] = '4'; ?>
 </select></span>
</span><?php  }?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_motivo_<?php echo $sc_seq_vert; ?>_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_motivo_<?php echo $sc_seq_vert; ?>_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>

   <?php if (isset($this->nmgp_cmp_hidden['cargo_']) && $this->nmgp_cmp_hidden['cargo_'] == 'off') { $sc_hidden_yes++; ?>
<input type=hidden name="cargo_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($this->cargo_) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOddMult css_cargo__line" id="hidden_field_data_cargo_<?php echo $sc_seq_vert; ?>" style="<?php echo $sStyleHidden_cargo_; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOddMult css_cargo__line" style="vertical-align: top;padding: 0px">
<?php if ($bTestReadOnly_cargo_ && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["cargo_"]) &&  $this->nmgp_cmp_readonly["cargo_"] == "on") { 
 
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_empleados_solicitud']['Lookup_cargo_']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_empleados_solicitud']['Lookup_cargo_'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_empleados_solicitud']['Lookup_cargo_']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_empleados_solicitud']['Lookup_cargo_'] = array(); 
}
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_empleados_solicitud']['Lookup_cargo_']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_empleados_solicitud']['Lookup_cargo_'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_empleados_solicitud']['Lookup_cargo_']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_empleados_solicitud']['Lookup_cargo_'] = array(); 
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
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_empleados_solicitud']['Lookup_cargo_'][] = $rs->fields[0];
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
<input type="hidden" name="cargo_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($cargo_) . "\">" . $cargo__look . ""; ?>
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
   echo "<span id=\"id_read_on_cargo_" . $sc_seq_vert . "\" class=\"css_cargo__line\" style=\"" .  $sStyleReadLab_cargo_ . "\">" . $this->form_format_readonly("cargo_", $this->form_encode_input($cargo__look)) . "</span><span id=\"id_read_off_cargo_" . $sc_seq_vert . "\" class=\"css_read_off_cargo_" . $this->classes_100perc_fields['span_input'] . "\" style=\"white-space: nowrap; " . $sStyleReadInp_cargo_ . "\">";
   echo " <span id=\"idAjaxSelect_cargo_" .  $sc_seq_vert . "\" class=\"" . $this->classes_100perc_fields['span_select'] . "\"><select class=\"sc-js-input scFormObjectOddMult css_cargo__obj" . $this->classes_100perc_fields['input'] . "\" style=\"\" id=\"id_sc_field_cargo_" . $sc_seq_vert . "\" name=\"cargo_" . $sc_seq_vert . "\" size=\"1\" alt=\"{type: 'select', enterTab: true}\">" ; 
   echo "\r" ; 
   $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_empleados_solicitud']['Lookup_cargo_'][] = ''; 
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
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_cargo_<?php echo $sc_seq_vert; ?>_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_cargo_<?php echo $sc_seq_vert; ?>_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>

   <?php if (isset($this->nmgp_cmp_hidden['tipo_contrato_']) && $this->nmgp_cmp_hidden['tipo_contrato_'] == 'off') { $sc_hidden_yes++; ?>
<input type=hidden name="tipo_contrato_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($this->tipo_contrato_) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOddMult css_tipo_contrato__line" id="hidden_field_data_tipo_contrato_<?php echo $sc_seq_vert; ?>" style="<?php echo $sStyleHidden_tipo_contrato_; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOddMult css_tipo_contrato__line" style="vertical-align: top;padding: 0px">
<?php if ($bTestReadOnly_tipo_contrato_ && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["tipo_contrato_"]) &&  $this->nmgp_cmp_readonly["tipo_contrato_"] == "on") { 
 
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_empleados_solicitud']['Lookup_tipo_contrato_']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_empleados_solicitud']['Lookup_tipo_contrato_'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_empleados_solicitud']['Lookup_tipo_contrato_']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_empleados_solicitud']['Lookup_tipo_contrato_'] = array(); 
}
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_empleados_solicitud']['Lookup_tipo_contrato_']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_empleados_solicitud']['Lookup_tipo_contrato_'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_empleados_solicitud']['Lookup_tipo_contrato_']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_empleados_solicitud']['Lookup_tipo_contrato_'] = array(); 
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
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_empleados_solicitud']['Lookup_tipo_contrato_'][] = $rs->fields[0];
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
<input type="hidden" name="tipo_contrato_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($tipo_contrato_) . "\">" . $tipo_contrato__look . ""; ?>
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
   echo "<span id=\"id_read_on_tipo_contrato_" . $sc_seq_vert . "\" class=\"css_tipo_contrato__line\" style=\"" .  $sStyleReadLab_tipo_contrato_ . "\">" . $this->form_format_readonly("tipo_contrato_", $this->form_encode_input($tipo_contrato__look)) . "</span><span id=\"id_read_off_tipo_contrato_" . $sc_seq_vert . "\" class=\"css_read_off_tipo_contrato_" . $this->classes_100perc_fields['span_input'] . "\" style=\"white-space: nowrap; " . $sStyleReadInp_tipo_contrato_ . "\">";
   echo " <span id=\"idAjaxSelect_tipo_contrato_" .  $sc_seq_vert . "\" class=\"" . $this->classes_100perc_fields['span_select'] . "\"><select class=\"sc-js-input scFormObjectOddMult css_tipo_contrato__obj" . $this->classes_100perc_fields['input'] . "\" style=\"\" id=\"id_sc_field_tipo_contrato_" . $sc_seq_vert . "\" name=\"tipo_contrato_" . $sc_seq_vert . "\" size=\"1\" alt=\"{type: 'select', enterTab: true}\">" ; 
   echo "\r" ; 
   $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_empleados_solicitud']['Lookup_tipo_contrato_'][] = ''; 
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
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_tipo_contrato_<?php echo $sc_seq_vert; ?>_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_tipo_contrato_<?php echo $sc_seq_vert; ?>_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>

   <?php if (isset($this->nmgp_cmp_hidden['salario_']) && $this->nmgp_cmp_hidden['salario_'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="salario_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($salario_) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOddMult css_salario__line" id="hidden_field_data_salario_<?php echo $sc_seq_vert; ?>" style="<?php echo $sStyleHidden_salario_; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOddMult css_salario__line" style="vertical-align: top;padding: 0px">
<?php if ($bTestReadOnly_salario_ && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["salario_"]) &&  $this->nmgp_cmp_readonly["salario_"] == "on") { 

 ?>
<input type="hidden" name="salario_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($salario_) . "\">" . $salario_ . ""; ?>
<?php } else { ?>
<span id="id_read_on_salario_<?php echo $sc_seq_vert ?>" class="sc-ui-readonly-salario_<?php echo $sc_seq_vert ?> css_salario__line" style="<?php echo $sStyleReadLab_salario_; ?>"><?php echo $this->form_format_readonly("salario_", $this->form_encode_input($this->salario_)); ?></span><span id="id_read_off_salario_<?php echo $sc_seq_vert ?>" class="css_read_off_salario_<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_salario_; ?>">
 <input class="sc-js-input scFormObjectOddMult css_salario__obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_salario_<?php echo $sc_seq_vert ?>" type=text name="salario_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($salario_) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=20"; } ?> alt="{datatype: 'decimal', maxLength: 20, precision: 2, decimalSep: '<?php echo str_replace("'", "\'", $this->field_config['salario_']['symbol_dec']); ?>', thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['salario_']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['salario_']['symbol_fmt']; ?>, manualDecimals: false, allowNegative: false, onlyNegative: false, negativePos: <?php echo (4 == $this->field_config['salario_']['format_neg'] ? "'suffix'" : "'prefix'") ?>, alignment: 'left', enterTab: true, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddMultWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_salario_<?php echo $sc_seq_vert; ?>_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_salario_<?php echo $sc_seq_vert; ?>_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>

   <?php if (isset($this->nmgp_cmp_hidden['experiencia_']) && $this->nmgp_cmp_hidden['experiencia_'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="experiencia_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($experiencia_) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOddMult css_experiencia__line" id="hidden_field_data_experiencia_<?php echo $sc_seq_vert; ?>" style="<?php echo $sStyleHidden_experiencia_; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOddMult css_experiencia__line" style="vertical-align: top;padding: 0px">
<?php if ($bTestReadOnly_experiencia_ && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["experiencia_"]) &&  $this->nmgp_cmp_readonly["experiencia_"] == "on") { 

 ?>
<input type="hidden" name="experiencia_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($experiencia_) . "\">" . $experiencia_ . ""; ?>
<?php } else { ?>
<span id="id_read_on_experiencia_<?php echo $sc_seq_vert ?>" class="sc-ui-readonly-experiencia_<?php echo $sc_seq_vert ?> css_experiencia__line" style="<?php echo $sStyleReadLab_experiencia_; ?>"><?php echo $this->form_format_readonly("experiencia_", $this->form_encode_input($this->experiencia_)); ?></span><span id="id_read_off_experiencia_<?php echo $sc_seq_vert ?>" class="css_read_off_experiencia_<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_experiencia_; ?>">
 <input class="sc-js-input scFormObjectOddMult css_experiencia__obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_experiencia_<?php echo $sc_seq_vert ?>" type=text name="experiencia_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($experiencia_) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=11"; } ?> alt="{datatype: 'integer', maxLength: 5, thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['experiencia_']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['experiencia_']['symbol_fmt']; ?>, allowNegative: false, onlyNegative: false, negativePos: <?php echo (4 == $this->field_config['experiencia_']['format_neg'] ? "'suffix'" : "'prefix'") ?>, alignment: 'left', enterTab: true, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddMultWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_experiencia_<?php echo $sc_seq_vert; ?>_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_experiencia_<?php echo $sc_seq_vert; ?>_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>

   <?php if (isset($this->nmgp_cmp_hidden['aux_transporte_']) && $this->nmgp_cmp_hidden['aux_transporte_'] == 'off') { $sc_hidden_yes++; ?>
<input type=hidden name="aux_transporte_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($this->aux_transporte_) . "\">"; ?>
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

    <TD class="scFormDataOddMult css_aux_transporte__line" id="hidden_field_data_aux_transporte_<?php echo $sc_seq_vert; ?>" style="<?php echo $sStyleHidden_aux_transporte_; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOddMult css_aux_transporte__line" style="vertical-align: top;padding: 0px">
<?php if ($bTestReadOnly_aux_transporte_ && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["aux_transporte_"]) &&  $this->nmgp_cmp_readonly["aux_transporte_"] == "on") { 

$aux_transporte__look = "";
 if ($this->aux_transporte_ == "1") { $aux_transporte__look .= "SI" ;} 
 if ($this->aux_transporte_ == "0") { $aux_transporte__look .= "NO" ;} 
 if (empty($aux_transporte__look)) { $aux_transporte__look = $this->aux_transporte_; }
?>
<input type="hidden" name="aux_transporte_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($aux_transporte_) . "\">" . $aux_transporte__look . ""; ?>
<?php } else { ?>

<?php

$aux_transporte__look = "";
 if ($this->aux_transporte_ == "1") { $aux_transporte__look .= "SI" ;} 
 if ($this->aux_transporte_ == "0") { $aux_transporte__look .= "NO" ;} 
 if (empty($aux_transporte__look)) { $aux_transporte__look = $this->aux_transporte_; }
?>
<span id="id_read_on_aux_transporte_<?php echo $sc_seq_vert ; ?>" class="css_aux_transporte__line" style="<?php echo $sStyleReadLab_aux_transporte_; ?>"><?php echo $this->form_format_readonly("aux_transporte_", $this->form_encode_input($aux_transporte__look)); ?></span><span id="id_read_off_aux_transporte_<?php echo $sc_seq_vert ; ?>" class="css_read_off_aux_transporte_ css_aux_transporte__line" style="<?php echo $sStyleReadInp_aux_transporte_; ?>"><?php echo "<div id=\"idAjaxCheckbox_aux_transporte_" . $sc_seq_vert . "\" style=\"display: inline-block\" class=\"css_aux_transporte__line\">\r\n"; ?><TABLE cellspacing=0 cellpadding=0 border=0><TR>
  <TD class="scFormDataFontOddMult css_aux_transporte__line"><?php $tempOptionId = "id-opt-aux_transporte_" . $sc_seq_vert . "-1"; ?>
 <div class="sc switch">
 <input type=checkbox id="<?php echo $tempOptionId ?>" class="sc-ui-checkbox-aux_transporte_ sc-ui-checkbox-aux_transporte_<?php echo $sc_seq_vert ?> sc-js-input" name="aux_transporte_<?php echo $sc_seq_vert ?>[]" value="1"
 alt="{type: 'checkbox', enterTab: true}"<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_empleados_solicitud']['Lookup_aux_transporte_'][] = '1'; ?>
<?php  if (in_array("1", $this->aux_transporte__1))  { echo " checked" ;} ?> onClick="nm_check_insert(<?php echo $sc_seq_vert ?>);" ><span></span>
<label for="<?php echo $tempOptionId ?>">SI</label> </div>
</TD>
</TR>
<TR>
  <TD class="scFormDataFontOddMult css_aux_transporte__line"><?php $tempOptionId = "id-opt-aux_transporte_" . $sc_seq_vert . "-2"; ?>
 <div class="sc switch">
 <input type=checkbox id="<?php echo $tempOptionId ?>" class="sc-ui-checkbox-aux_transporte_ sc-ui-checkbox-aux_transporte_<?php echo $sc_seq_vert ?> sc-js-input" name="aux_transporte_<?php echo $sc_seq_vert ?>[]" value="0"
 alt="{type: 'checkbox', enterTab: true}"<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_empleados_solicitud']['Lookup_aux_transporte_'][] = '0'; ?>
<?php  if (in_array("0", $this->aux_transporte__1))  { echo " checked" ;} ?> onClick="nm_check_insert(<?php echo $sc_seq_vert ?>);" ><span></span>
<label for="<?php echo $tempOptionId ?>">NO</label> </div>
</TD>
</TR></TABLE>
<?php echo "</div>\r\n"; ?></span><?php  }?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_aux_transporte_<?php echo $sc_seq_vert; ?>_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_aux_transporte_<?php echo $sc_seq_vert; ?>_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>

   <?php if (isset($this->nmgp_cmp_hidden['dotacion_']) && $this->nmgp_cmp_hidden['dotacion_'] == 'off') { $sc_hidden_yes++; ?>
<input type=hidden name="dotacion_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($this->dotacion_) . "\">"; ?>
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

    <TD class="scFormDataOddMult css_dotacion__line" id="hidden_field_data_dotacion_<?php echo $sc_seq_vert; ?>" style="<?php echo $sStyleHidden_dotacion_; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOddMult css_dotacion__line" style="vertical-align: top;padding: 0px">
<?php if ($bTestReadOnly_dotacion_ && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["dotacion_"]) &&  $this->nmgp_cmp_readonly["dotacion_"] == "on") { 

$dotacion__look = "";
 if ($this->dotacion_ == "1") { $dotacion__look .= "SI" ;} 
 if ($this->dotacion_ == "0") { $dotacion__look .= "NO" ;} 
 if (empty($dotacion__look)) { $dotacion__look = $this->dotacion_; }
?>
<input type="hidden" name="dotacion_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($dotacion_) . "\">" . $dotacion__look . ""; ?>
<?php } else { ?>

<?php

$dotacion__look = "";
 if ($this->dotacion_ == "1") { $dotacion__look .= "SI" ;} 
 if ($this->dotacion_ == "0") { $dotacion__look .= "NO" ;} 
 if (empty($dotacion__look)) { $dotacion__look = $this->dotacion_; }
?>
<span id="id_read_on_dotacion_<?php echo $sc_seq_vert ; ?>" class="css_dotacion__line" style="<?php echo $sStyleReadLab_dotacion_; ?>"><?php echo $this->form_format_readonly("dotacion_", $this->form_encode_input($dotacion__look)); ?></span><span id="id_read_off_dotacion_<?php echo $sc_seq_vert ; ?>" class="css_read_off_dotacion_ css_dotacion__line" style="<?php echo $sStyleReadInp_dotacion_; ?>"><?php echo "<div id=\"idAjaxCheckbox_dotacion_" . $sc_seq_vert . "\" style=\"display: inline-block\" class=\"css_dotacion__line\">\r\n"; ?><TABLE cellspacing=0 cellpadding=0 border=0><TR>
  <TD class="scFormDataFontOddMult css_dotacion__line"><?php $tempOptionId = "id-opt-dotacion_" . $sc_seq_vert . "-1"; ?>
 <div class="sc switch">
 <input type=checkbox id="<?php echo $tempOptionId ?>" class="sc-ui-checkbox-dotacion_ sc-ui-checkbox-dotacion_<?php echo $sc_seq_vert ?> sc-js-input" name="dotacion_<?php echo $sc_seq_vert ?>[]" value="1"
 alt="{type: 'checkbox', enterTab: true}"<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_empleados_solicitud']['Lookup_dotacion_'][] = '1'; ?>
<?php  if (in_array("1", $this->dotacion__1))  { echo " checked" ;} ?> onClick="nm_check_insert(<?php echo $sc_seq_vert ?>);" ><span></span>
<label for="<?php echo $tempOptionId ?>">SI</label> </div>
</TD>
</TR>
<TR>
  <TD class="scFormDataFontOddMult css_dotacion__line"><?php $tempOptionId = "id-opt-dotacion_" . $sc_seq_vert . "-2"; ?>
 <div class="sc switch">
 <input type=checkbox id="<?php echo $tempOptionId ?>" class="sc-ui-checkbox-dotacion_ sc-ui-checkbox-dotacion_<?php echo $sc_seq_vert ?> sc-js-input" name="dotacion_<?php echo $sc_seq_vert ?>[]" value="0"
 alt="{type: 'checkbox', enterTab: true}"<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_empleados_solicitud']['Lookup_dotacion_'][] = '0'; ?>
<?php  if (in_array("0", $this->dotacion__1))  { echo " checked" ;} ?> onClick="nm_check_insert(<?php echo $sc_seq_vert ?>);" ><span></span>
<label for="<?php echo $tempOptionId ?>">NO</label> </div>
</TD>
</TR></TABLE>
<?php echo "</div>\r\n"; ?></span><?php  }?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_dotacion_<?php echo $sc_seq_vert; ?>_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_dotacion_<?php echo $sc_seq_vert; ?>_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>

   <?php if (isset($this->nmgp_cmp_hidden['aux_gastos_familiares_']) && $this->nmgp_cmp_hidden['aux_gastos_familiares_'] == 'off') { $sc_hidden_yes++; ?>
<input type=hidden name="aux_gastos_familiares_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($this->aux_gastos_familiares_) . "\">"; ?>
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

    <TD class="scFormDataOddMult css_aux_gastos_familiares__line" id="hidden_field_data_aux_gastos_familiares_<?php echo $sc_seq_vert; ?>" style="<?php echo $sStyleHidden_aux_gastos_familiares_; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOddMult css_aux_gastos_familiares__line" style="vertical-align: top;padding: 0px">
<?php if ($bTestReadOnly_aux_gastos_familiares_ && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["aux_gastos_familiares_"]) &&  $this->nmgp_cmp_readonly["aux_gastos_familiares_"] == "on") { 
 
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_empleados_solicitud']['Lookup_aux_gastos_familiares_']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_empleados_solicitud']['Lookup_aux_gastos_familiares_'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_empleados_solicitud']['Lookup_aux_gastos_familiares_']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_empleados_solicitud']['Lookup_aux_gastos_familiares_'] = array(); 
}
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_empleados_solicitud']['Lookup_aux_gastos_familiares_']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_empleados_solicitud']['Lookup_aux_gastos_familiares_'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_empleados_solicitud']['Lookup_aux_gastos_familiares_']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_empleados_solicitud']['Lookup_aux_gastos_familiares_'] = array(); 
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
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_empleados_solicitud']['Lookup_aux_gastos_familiares_'][] = $rs->fields[0];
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
<input type="hidden" name="aux_gastos_familiares_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($aux_gastos_familiares_) . "\">" . $aux_gastos_familiares__look . ""; ?>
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
   echo "<span id=\"id_read_on_aux_gastos_familiares_" . $sc_seq_vert . "\" class=\"css_aux_gastos_familiares__line\" style=\"" .  $sStyleReadLab_aux_gastos_familiares_ . "\">" . $this->form_format_readonly("aux_gastos_familiares_", $this->form_encode_input($aux_gastos_familiares__look)) . "</span><span id=\"id_read_off_aux_gastos_familiares_" . $sc_seq_vert . "\" class=\"css_read_off_aux_gastos_familiares_ css_aux_gastos_familiares__line\" style=\"" . $sStyleReadInp_aux_gastos_familiares_ . "\">";
   echo "<div id=\"idAjaxCheckbox_aux_gastos_familiares_" . $sc_seq_vert . "\" class=\"css_aux_gastos_familiares__line\" style=\"display: inline-block\">\r\n";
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
          echo "  <td class=\"scFormDataFontOddMult  css_aux_gastos_familiares__line\">\r\n";
          echo "      <div class=\"sc switch\">";
          $tempOptionId = "id-opt-aux_gastos_familiares_" . $sc_seq_vert . "-" . $x;
          echo "      <input type=checkbox id=\"" . $tempOptionId . "\" class=\"sc-ui-checkbox-aux_gastos_familiares_ sc-ui-checkbox-aux_gastos_familiares_" . $sc_seq_vert . " sc-js-input\" name=\"aux_gastos_familiares_" . $sc_seq_vert . "[]\" value=\"$cadacheck[1]\"" ; 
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
          echo "  onClick=\"nm_check_insert(" . $sc_seq_vert . ");\" >" ; 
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
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_aux_gastos_familiares_<?php echo $sc_seq_vert; ?>_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_aux_gastos_familiares_<?php echo $sc_seq_vert; ?>_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>

   <?php if (isset($this->nmgp_cmp_hidden['computador_']) && $this->nmgp_cmp_hidden['computador_'] == 'off') { $sc_hidden_yes++; ?>
<input type=hidden name="computador_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($this->computador_) . "\">"; ?>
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

    <TD class="scFormDataOddMult css_computador__line" id="hidden_field_data_computador_<?php echo $sc_seq_vert; ?>" style="<?php echo $sStyleHidden_computador_; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOddMult css_computador__line" style="vertical-align: top;padding: 0px">
<?php if ($bTestReadOnly_computador_ && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["computador_"]) &&  $this->nmgp_cmp_readonly["computador_"] == "on") { 

$computador__look = "";
 if (in_array("1", $this->computador__1))  { $computador__look .= "Equipo<br />";} 
 if (in_array("2", $this->computador__1))  { $computador__look .= "Aux. Tecnológico<br />";} 
?>
<input type="hidden" name="computador_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($computador_) . "\">" . $computador__look . ""; ?>
<?php } else { ?>

<?php

$computador__look = "";
 if (in_array("1", $this->computador__1))  { $computador__look .= "Equipo<br />";} 
 if (in_array("2", $this->computador__1))  { $computador__look .= "Aux. Tecnológico<br />";} 
?>
<span id="id_read_on_computador_<?php echo $sc_seq_vert ; ?>" class="css_computador__line" style="<?php echo $sStyleReadLab_computador_; ?>"><?php echo $this->form_format_readonly("computador_", $this->form_encode_input($computador__look)); ?></span><span id="id_read_off_computador_<?php echo $sc_seq_vert ; ?>" class="css_read_off_computador_ css_computador__line" style="<?php echo $sStyleReadInp_computador_; ?>"><?php echo "<div id=\"idAjaxCheckbox_computador_" . $sc_seq_vert . "\" style=\"display: inline-block\" class=\"css_computador__line\">\r\n"; ?><TABLE cellspacing=0 cellpadding=0 border=0><TR>
  <TD class="scFormDataFontOddMult css_computador__line"><?php $tempOptionId = "id-opt-computador_" . $sc_seq_vert . "-1"; ?>
 <input type=checkbox id="<?php echo $tempOptionId ?>" class="sc-ui-checkbox-computador_ sc-ui-checkbox-computador_<?php echo $sc_seq_vert ?> sc-js-input" name="computador_<?php echo $sc_seq_vert ?>[]" value="1"
 alt="{type: 'checkbox', enterTab: true}"<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_empleados_solicitud']['Lookup_computador_'][] = '1'; ?>
<?php  if (in_array("1", $this->computador__1))  { echo " checked" ;} ?> onClick="nm_check_insert(<?php echo $sc_seq_vert ?>);" ><label for="<?php echo $tempOptionId ?>">Equipo</label></TD>
</TR>
<TR>
  <TD class="scFormDataFontOddMult css_computador__line"><?php $tempOptionId = "id-opt-computador_" . $sc_seq_vert . "-2"; ?>
 <input type=checkbox id="<?php echo $tempOptionId ?>" class="sc-ui-checkbox-computador_ sc-ui-checkbox-computador_<?php echo $sc_seq_vert ?> sc-js-input" name="computador_<?php echo $sc_seq_vert ?>[]" value="2"
 alt="{type: 'checkbox', enterTab: true}"<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_empleados_solicitud']['Lookup_computador_'][] = '2'; ?>
<?php  if (in_array("2", $this->computador__1))  { echo " checked" ;} ?> onClick="nm_check_insert(<?php echo $sc_seq_vert ?>);" ><label for="<?php echo $tempOptionId ?>">Aux. Tecnológico</label></TD>
</TR></TABLE>
<?php echo "</div>\r\n"; ?></span><?php  }?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_computador_<?php echo $sc_seq_vert; ?>_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_computador_<?php echo $sc_seq_vert; ?>_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>

   <?php if (isset($this->nmgp_cmp_hidden['celular_']) && $this->nmgp_cmp_hidden['celular_'] == 'off') { $sc_hidden_yes++; ?>
<input type=hidden name="celular_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($this->celular_) . "\">"; ?>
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

    <TD class="scFormDataOddMult css_celular__line" id="hidden_field_data_celular_<?php echo $sc_seq_vert; ?>" style="<?php echo $sStyleHidden_celular_; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOddMult css_celular__line" style="vertical-align: top;padding: 0px">
<?php if ($bTestReadOnly_celular_ && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["celular_"]) &&  $this->nmgp_cmp_readonly["celular_"] == "on") { 

$celular__look = "";
 if (in_array("1", $this->celular__1))  { $celular__look .= "Equipo y Linea<br />";} 
 if (in_array("2", $this->celular__1))  { $celular__look .= "Linea<br />";} 
?>
<input type="hidden" name="celular_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($celular_) . "\">" . $celular__look . ""; ?>
<?php } else { ?>

<?php

$celular__look = "";
 if (in_array("1", $this->celular__1))  { $celular__look .= "Equipo y Linea<br />";} 
 if (in_array("2", $this->celular__1))  { $celular__look .= "Linea<br />";} 
?>
<span id="id_read_on_celular_<?php echo $sc_seq_vert ; ?>" class="css_celular__line" style="<?php echo $sStyleReadLab_celular_; ?>"><?php echo $this->form_format_readonly("celular_", $this->form_encode_input($celular__look)); ?></span><span id="id_read_off_celular_<?php echo $sc_seq_vert ; ?>" class="css_read_off_celular_ css_celular__line" style="<?php echo $sStyleReadInp_celular_; ?>"><?php echo "<div id=\"idAjaxCheckbox_celular_" . $sc_seq_vert . "\" style=\"display: inline-block\" class=\"css_celular__line\">\r\n"; ?><TABLE cellspacing=0 cellpadding=0 border=0><TR>
  <TD class="scFormDataFontOddMult css_celular__line"><?php $tempOptionId = "id-opt-celular_" . $sc_seq_vert . "-1"; ?>
 <input type=checkbox id="<?php echo $tempOptionId ?>" class="sc-ui-checkbox-celular_ sc-ui-checkbox-celular_<?php echo $sc_seq_vert ?> sc-js-input" name="celular_<?php echo $sc_seq_vert ?>[]" value="1"
 alt="{type: 'checkbox', enterTab: true}"<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_empleados_solicitud']['Lookup_celular_'][] = '1'; ?>
<?php  if (in_array("1", $this->celular__1))  { echo " checked" ;} ?> onClick="nm_check_insert(<?php echo $sc_seq_vert ?>);" ><label for="<?php echo $tempOptionId ?>">Equipo y Linea</label></TD>
</TR>
<TR>
  <TD class="scFormDataFontOddMult css_celular__line"><?php $tempOptionId = "id-opt-celular_" . $sc_seq_vert . "-2"; ?>
 <input type=checkbox id="<?php echo $tempOptionId ?>" class="sc-ui-checkbox-celular_ sc-ui-checkbox-celular_<?php echo $sc_seq_vert ?> sc-js-input" name="celular_<?php echo $sc_seq_vert ?>[]" value="2"
 alt="{type: 'checkbox', enterTab: true}"<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_empleados_solicitud']['Lookup_celular_'][] = '2'; ?>
<?php  if (in_array("2", $this->celular__1))  { echo " checked" ;} ?> onClick="nm_check_insert(<?php echo $sc_seq_vert ?>);" ><label for="<?php echo $tempOptionId ?>">Linea</label></TD>
</TR></TABLE>
<?php echo "</div>\r\n"; ?></span><?php  }?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_celular_<?php echo $sc_seq_vert; ?>_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_celular_<?php echo $sc_seq_vert; ?>_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>

   <?php if (isset($this->nmgp_cmp_hidden['correo_corporativo_']) && $this->nmgp_cmp_hidden['correo_corporativo_'] == 'off') { $sc_hidden_yes++; ?>
<input type=hidden name="correo_corporativo_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($this->correo_corporativo_) . "\">"; ?>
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

    <TD class="scFormDataOddMult css_correo_corporativo__line" id="hidden_field_data_correo_corporativo_<?php echo $sc_seq_vert; ?>" style="<?php echo $sStyleHidden_correo_corporativo_; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOddMult css_correo_corporativo__line" style="vertical-align: top;padding: 0px">
<?php if ($bTestReadOnly_correo_corporativo_ && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["correo_corporativo_"]) &&  $this->nmgp_cmp_readonly["correo_corporativo_"] == "on") { 

$correo_corporativo__look = "";
 if (in_array("1", $this->correo_corporativo__1))  { $correo_corporativo__look .= "Requiere<br />";} 
 if (in_array("2", $this->correo_corporativo__1))  { $correo_corporativo__look .= "No Requiere<br />";} 
?>
<input type="hidden" name="correo_corporativo_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($correo_corporativo_) . "\">" . $correo_corporativo__look . ""; ?>
<?php } else { ?>

<?php

$correo_corporativo__look = "";
 if (in_array("1", $this->correo_corporativo__1))  { $correo_corporativo__look .= "Requiere<br />";} 
 if (in_array("2", $this->correo_corporativo__1))  { $correo_corporativo__look .= "No Requiere<br />";} 
?>
<span id="id_read_on_correo_corporativo_<?php echo $sc_seq_vert ; ?>" class="css_correo_corporativo__line" style="<?php echo $sStyleReadLab_correo_corporativo_; ?>"><?php echo $this->form_format_readonly("correo_corporativo_", $this->form_encode_input($correo_corporativo__look)); ?></span><span id="id_read_off_correo_corporativo_<?php echo $sc_seq_vert ; ?>" class="css_read_off_correo_corporativo_ css_correo_corporativo__line" style="<?php echo $sStyleReadInp_correo_corporativo_; ?>"><?php echo "<div id=\"idAjaxCheckbox_correo_corporativo_" . $sc_seq_vert . "\" style=\"display: inline-block\" class=\"css_correo_corporativo__line\">\r\n"; ?><TABLE cellspacing=0 cellpadding=0 border=0><TR>
  <TD class="scFormDataFontOddMult css_correo_corporativo__line"><?php $tempOptionId = "id-opt-correo_corporativo_" . $sc_seq_vert . "-1"; ?>
 <input type=checkbox id="<?php echo $tempOptionId ?>" class="sc-ui-checkbox-correo_corporativo_ sc-ui-checkbox-correo_corporativo_<?php echo $sc_seq_vert ?> sc-js-input" name="correo_corporativo_<?php echo $sc_seq_vert ?>[]" value="1"
 alt="{type: 'checkbox', enterTab: true}"<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_empleados_solicitud']['Lookup_correo_corporativo_'][] = '1'; ?>
<?php  if (in_array("1", $this->correo_corporativo__1))  { echo " checked" ;} ?> onClick="nm_check_insert(<?php echo $sc_seq_vert ?>);" ><label for="<?php echo $tempOptionId ?>">Requiere</label></TD>
</TR>
<TR>
  <TD class="scFormDataFontOddMult css_correo_corporativo__line"><?php $tempOptionId = "id-opt-correo_corporativo_" . $sc_seq_vert . "-2"; ?>
 <input type=checkbox id="<?php echo $tempOptionId ?>" class="sc-ui-checkbox-correo_corporativo_ sc-ui-checkbox-correo_corporativo_<?php echo $sc_seq_vert ?> sc-js-input" name="correo_corporativo_<?php echo $sc_seq_vert ?>[]" value="2"
 alt="{type: 'checkbox', enterTab: true}"<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_empleados_solicitud']['Lookup_correo_corporativo_'][] = '2'; ?>
<?php  if (in_array("2", $this->correo_corporativo__1))  { echo " checked" ;} ?> onClick="nm_check_insert(<?php echo $sc_seq_vert ?>);" ><label for="<?php echo $tempOptionId ?>">No Requiere</label></TD>
</TR></TABLE>
<?php echo "</div>\r\n"; ?></span><?php  }?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_correo_corporativo_<?php echo $sc_seq_vert; ?>_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_correo_corporativo_<?php echo $sc_seq_vert; ?>_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>

   <?php if (isset($this->nmgp_cmp_hidden['obs_']) && $this->nmgp_cmp_hidden['obs_'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="obs_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($obs_) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOddMult css_obs__line" id="hidden_field_data_obs_<?php echo $sc_seq_vert; ?>" style="<?php echo $sStyleHidden_obs_; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOddMult css_obs__line" style="vertical-align: top;padding: 0px">
<?php
$obs__val = nl2br($obs_);

?>

<?php if ($bTestReadOnly_obs_ && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["obs_"]) &&  $this->nmgp_cmp_readonly["obs_"] == "on") { 

 ?>
<input type="hidden" name="obs_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($obs_) . "\">" . $obs__val . ""; ?>
<?php } else { ?>
<span id="id_read_on_obs_<?php echo $sc_seq_vert ?>" class="sc-ui-readonly-obs_<?php echo $sc_seq_vert ?> css_obs__line" style="<?php echo $sStyleReadLab_obs_; ?>"><?php echo $this->form_format_readonly("obs_", $this->form_encode_input($obs__val)); ?></span><span id="id_read_off_obs_<?php echo $sc_seq_vert ?>" class="css_read_off_obs_<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_obs_; ?>">
 <textarea class="sc-js-input scFormObjectOddMult css_obs__obj<?php echo $this->classes_100perc_fields['input'] ?>" style="white-space: pre-wrap;" name="obs_<?php echo $sc_seq_vert ?>" id="id_sc_field_obs_<?php echo $sc_seq_vert ?>" rows="2" cols="50"
 alt="{datatype: 'text', maxLength: 32767, allowedChars: '<?php echo $this->allowedCharsCharset("") ?>', lettersCase: '', enterTab: true, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddMultWm', maskChars: '(){}[].,;:-+/ '}" >
<?php echo $obs_; ?>
</textarea>
</span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_obs_<?php echo $sc_seq_vert; ?>_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_obs_<?php echo $sc_seq_vert; ?>_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>

   <?php if (isset($this->nmgp_cmp_hidden['rh_solicitud_empleado_id_']) && $this->nmgp_cmp_hidden['rh_solicitud_empleado_id_'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="rh_solicitud_empleado_id_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($rh_solicitud_empleado_id_) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOddMult css_rh_solicitud_empleado_id__line" id="hidden_field_data_rh_solicitud_empleado_id_<?php echo $sc_seq_vert; ?>" style="<?php echo $sStyleHidden_rh_solicitud_empleado_id_; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOddMult css_rh_solicitud_empleado_id__line" style="vertical-align: top;padding: 0px">
<?php if ($bTestReadOnly_rh_solicitud_empleado_id_ && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["rh_solicitud_empleado_id_"]) &&  $this->nmgp_cmp_readonly["rh_solicitud_empleado_id_"] == "on") { 

 ?>
<input type="hidden" name="rh_solicitud_empleado_id_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($rh_solicitud_empleado_id_) . "\">" . $rh_solicitud_empleado_id_ . ""; ?>
<?php } else { ?>
<span id="id_read_on_rh_solicitud_empleado_id_<?php echo $sc_seq_vert ?>" class="sc-ui-readonly-rh_solicitud_empleado_id_<?php echo $sc_seq_vert ?> css_rh_solicitud_empleado_id__line" style="<?php echo $sStyleReadLab_rh_solicitud_empleado_id_; ?>"><?php echo $this->form_format_readonly("rh_solicitud_empleado_id_", $this->form_encode_input($this->rh_solicitud_empleado_id_)); ?></span><span id="id_read_off_rh_solicitud_empleado_id_<?php echo $sc_seq_vert ?>" class="css_read_off_rh_solicitud_empleado_id_<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_rh_solicitud_empleado_id_; ?>">
 <input class="sc-js-input scFormObjectOddMult css_rh_solicitud_empleado_id__obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_rh_solicitud_empleado_id_<?php echo $sc_seq_vert ?>" type=text name="rh_solicitud_empleado_id_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($rh_solicitud_empleado_id_) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=11"; } ?> alt="{datatype: 'integer', maxLength: 11, thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['rh_solicitud_empleado_id_']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['rh_solicitud_empleado_id_']['symbol_fmt']; ?>, allowNegative: false, onlyNegative: false, negativePos: <?php echo (4 == $this->field_config['rh_solicitud_empleado_id_']['format_neg'] ? "'suffix'" : "'prefix'") ?>, alignment: 'left', enterTab: true, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddMultWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_rh_solicitud_empleado_id_<?php echo $sc_seq_vert; ?>_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_rh_solicitud_empleado_id_<?php echo $sc_seq_vert; ?>_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>

   <?php if (isset($this->nmgp_cmp_hidden['id_']) && $this->nmgp_cmp_hidden['id_'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="id_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($id_) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>
<?php if ((isset($this->Embutida_form) && $this->Embutida_form) || ($this->nmgp_opcao != "novo" && $this->nmgp_opc_ant != "incluir")) { ?>

    <TD class="scFormDataOddMult css_id__line" id="hidden_field_data_id_<?php echo $sc_seq_vert; ?>" style="<?php echo $sStyleHidden_id_; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOddMult css_id__line" style="vertical-align: top;padding: 0px"><span id="id_read_on_id_<?php echo $sc_seq_vert ?>" class="css_id__line" style="<?php echo $sStyleReadLab_id_; ?>"><?php echo $this->form_format_readonly("id_", $this->form_encode_input($this->id_)); ?></span><span id="id_read_off_id_<?php echo $sc_seq_vert ?>" class="css_read_off_id_" style="<?php echo $sStyleReadInp_id_; ?>"><input type="hidden" id="id_sc_field_id_<?php echo $sc_seq_vert ?>" name="id_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($id_) . "\">"?>
<span id="id_ajax_label_id_<?php echo $sc_seq_vert; ?>"><?php echo nl2br($id_); ?></span>
</span></span></td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_id_<?php echo $sc_seq_vert; ?>_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_id_<?php echo $sc_seq_vert; ?>_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>
<?php }?>





   </tr>
<?php   
        if (isset($sCheckRead_identificacion_))
       {
           $this->nmgp_cmp_readonly['identificacion_'] = $sCheckRead_identificacion_;
       }
       if ('display: none;' == $sStyleHidden_identificacion_)
       {
           $this->nmgp_cmp_hidden['identificacion_'] = 'off';
       }
       if (isset($sCheckRead_nombre_))
       {
           $this->nmgp_cmp_readonly['nombre_'] = $sCheckRead_nombre_;
       }
       if ('display: none;' == $sStyleHidden_nombre_)
       {
           $this->nmgp_cmp_hidden['nombre_'] = 'off';
       }
       if (isset($sCheckRead_motivo_))
       {
           $this->nmgp_cmp_readonly['motivo_'] = $sCheckRead_motivo_;
       }
       if ('display: none;' == $sStyleHidden_motivo_)
       {
           $this->nmgp_cmp_hidden['motivo_'] = 'off';
       }
       if (isset($sCheckRead_cargo_))
       {
           $this->nmgp_cmp_readonly['cargo_'] = $sCheckRead_cargo_;
       }
       if ('display: none;' == $sStyleHidden_cargo_)
       {
           $this->nmgp_cmp_hidden['cargo_'] = 'off';
       }
       if (isset($sCheckRead_tipo_contrato_))
       {
           $this->nmgp_cmp_readonly['tipo_contrato_'] = $sCheckRead_tipo_contrato_;
       }
       if ('display: none;' == $sStyleHidden_tipo_contrato_)
       {
           $this->nmgp_cmp_hidden['tipo_contrato_'] = 'off';
       }
       if (isset($sCheckRead_salario_))
       {
           $this->nmgp_cmp_readonly['salario_'] = $sCheckRead_salario_;
       }
       if ('display: none;' == $sStyleHidden_salario_)
       {
           $this->nmgp_cmp_hidden['salario_'] = 'off';
       }
       if (isset($sCheckRead_experiencia_))
       {
           $this->nmgp_cmp_readonly['experiencia_'] = $sCheckRead_experiencia_;
       }
       if ('display: none;' == $sStyleHidden_experiencia_)
       {
           $this->nmgp_cmp_hidden['experiencia_'] = 'off';
       }
       if (isset($sCheckRead_aux_transporte_))
       {
           $this->nmgp_cmp_readonly['aux_transporte_'] = $sCheckRead_aux_transporte_;
       }
       if ('display: none;' == $sStyleHidden_aux_transporte_)
       {
           $this->nmgp_cmp_hidden['aux_transporte_'] = 'off';
       }
       if (isset($sCheckRead_dotacion_))
       {
           $this->nmgp_cmp_readonly['dotacion_'] = $sCheckRead_dotacion_;
       }
       if ('display: none;' == $sStyleHidden_dotacion_)
       {
           $this->nmgp_cmp_hidden['dotacion_'] = 'off';
       }
       if (isset($sCheckRead_aux_gastos_familiares_))
       {
           $this->nmgp_cmp_readonly['aux_gastos_familiares_'] = $sCheckRead_aux_gastos_familiares_;
       }
       if ('display: none;' == $sStyleHidden_aux_gastos_familiares_)
       {
           $this->nmgp_cmp_hidden['aux_gastos_familiares_'] = 'off';
       }
       if (isset($sCheckRead_computador_))
       {
           $this->nmgp_cmp_readonly['computador_'] = $sCheckRead_computador_;
       }
       if ('display: none;' == $sStyleHidden_computador_)
       {
           $this->nmgp_cmp_hidden['computador_'] = 'off';
       }
       if (isset($sCheckRead_celular_))
       {
           $this->nmgp_cmp_readonly['celular_'] = $sCheckRead_celular_;
       }
       if ('display: none;' == $sStyleHidden_celular_)
       {
           $this->nmgp_cmp_hidden['celular_'] = 'off';
       }
       if (isset($sCheckRead_correo_corporativo_))
       {
           $this->nmgp_cmp_readonly['correo_corporativo_'] = $sCheckRead_correo_corporativo_;
       }
       if ('display: none;' == $sStyleHidden_correo_corporativo_)
       {
           $this->nmgp_cmp_hidden['correo_corporativo_'] = 'off';
       }
       if (isset($sCheckRead_obs_))
       {
           $this->nmgp_cmp_readonly['obs_'] = $sCheckRead_obs_;
       }
       if ('display: none;' == $sStyleHidden_obs_)
       {
           $this->nmgp_cmp_hidden['obs_'] = 'off';
       }
       if (isset($sCheckRead_rh_solicitud_empleado_id_))
       {
           $this->nmgp_cmp_readonly['rh_solicitud_empleado_id_'] = $sCheckRead_rh_solicitud_empleado_id_;
       }
       if ('display: none;' == $sStyleHidden_rh_solicitud_empleado_id_)
       {
           $this->nmgp_cmp_hidden['rh_solicitud_empleado_id_'] = 'off';
       }
       if (isset($sCheckRead_id_))
       {
           $this->nmgp_cmp_readonly['id_'] = $sCheckRead_id_;
       }
       if ('display: none;' == $sStyleHidden_id_)
       {
           $this->nmgp_cmp_hidden['id_'] = 'off';
       }

   }
   if ($Line_Add) 
   { 
       $this->New_Line = ob_get_contents();
       ob_end_clean();
       $this->nmgp_opcao = $guarda_nmgp_opcao;
       $this->form_vert_form_rh_empleados_solicitud = $guarda_form_vert_form_rh_empleados_solicitud;
   } 
   if ($Table_refresh) 
   { 
       $this->Table_refresh = ob_get_contents();
       ob_end_clean();
   } 
}

function Form_Fim() 
{
   global $sc_seq_vert, $opcao_botoes, $nm_url_saida; 
?>   
</TABLE></div><!-- bloco_f -->
 </div>
 <div id="sc-id-fixedheaders-placeholder" style="display: none; position: fixed; top: 0; z-index: 500"></div>
<?php
$iContrVert = $this->Embutida_form ? $sc_seq_vert + 1 : $sc_seq_vert + 1;
if ($sc_seq_vert < $this->sc_max_reg)
{
    echo " <script type=\"text/javascript\">";
    echo "    bRefreshTable = true;";
    echo "</script>";
}
?>
<input type="hidden" name="sc_contr_vert" value="<?php echo $this->form_encode_input($iContrVert); ?>">
<?php
    $sEmptyStyle = 0 == $sc_seq_vert ? '' : 'display: none;';
?>
</td></tr>
<tr id="sc-ui-empty-form" style="<?php echo $sEmptyStyle; ?>"><td class="scFormPageText" style="padding: 10px; text-align: center; font-weight: bold">
<?php echo $this->Ini->Nm_lang['lang_errm_empt'];
?>
</td></tr>
<tr id="sc-id-required-row"><td class="scFormPageText">
<span class="scFormRequiredOddColorMult">* <?php echo $this->Ini->Nm_lang['lang_othr_reqr']; ?></span>
</td></tr> 
<tr><td>
<?php
if (($this->Embutida_form || !$this->Embutida_call || $this->Grid_editavel || $this->Embutida_multi || ($this->Embutida_call && 'on' == $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_empleados_solicitud']['embutida_liga_form_btn_nav'])) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_empleados_solicitud']['run_iframe'] != "F" && $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_empleados_solicitud']['run_iframe'] != "R")
{
?>
    <table style="border-collapse: collapse; border-width: 0px; width: 100%"><tr><td class="scFormToolbar" style="padding: 0px; spacing: 0px">
    <table style="border-collapse: collapse; border-width: 0px; width: 100%">
    <tr> 
     <td nowrap align="left" valign="middle" width="33%" class="scFormToolbarPadding"> 
<?php
}
if (($this->Embutida_form || !$this->Embutida_call || $this->Grid_editavel || $this->Embutida_multi || ($this->Embutida_call && 'on' == $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_empleados_solicitud']['embutida_liga_form_btn_nav'])) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_empleados_solicitud']['run_iframe'] != "F" && $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_empleados_solicitud']['run_iframe'] != "R")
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
      if ($opcao_botoes != "novo" && $this->nmgp_botoes['qtline'] == "on")
      {
?> 
          <span class="<?php echo $this->css_css_toolbar_obj ?>" style="border: 0px;"><?php echo $this->Ini->Nm_lang['lang_btns_rows'] ?></span>
          <select class="scFormToolbarInput" name="nmgp_quant_linhas_b" onchange="document.F7.nmgp_max_line.value = this.value; document.F7.submit();"> 
<?php 
              $obj_sel = ($this->sc_max_reg == '10') ? " selected" : "";
?> 
           <option value="10" <?php echo $obj_sel ?>>10</option>
<?php 
              $obj_sel = ($this->sc_max_reg == '20') ? " selected" : "";
?> 
           <option value="20" <?php echo $obj_sel ?>>20</option>
<?php 
              $obj_sel = ($this->sc_max_reg == '50') ? " selected" : "";
?> 
           <option value="50" <?php echo $obj_sel ?>>50</option>
          </select>
<?php 
      }
?> 
     </td> 
     <td nowrap align="center" valign="middle" width="33%" class="scFormToolbarPadding"> 
<?php 
    if (($opcao_botoes != "novo") && ('total' != $this->form_paginacao)) {
        $sCondStyle = ($this->nmgp_botoes['first'] == "on") ? '' : 'display: none;';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "binicio", "scBtnFn_sys_format_ini()", "scBtnFn_sys_format_ini()", "sc_b_ini_b", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "", "sc-unique-btn-5", "", "");?>
 
<?php
        $NM_btn = true;
    }
    if (($opcao_botoes != "novo") && ('total' != $this->form_paginacao)) {
        $sCondStyle = ($this->nmgp_botoes['back'] == "on") ? '' : 'display: none;';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "bretorna", "scBtnFn_sys_format_ret()", "scBtnFn_sys_format_ret()", "sc_b_ret_b", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "", "sc-unique-btn-6", "", "");?>
 
<?php
        $NM_btn = true;
    }
if ($opcao_botoes != "novo" && $this->nmgp_botoes['navpage'] == "on")
{
?> 
     <span nowrap id="sc_b_navpage_b" class="scFormToolbarPadding"></span> 
<?php 
}
    if (($opcao_botoes != "novo") && ('total' != $this->form_paginacao)) {
        $sCondStyle = ($this->nmgp_botoes['forward'] == "on") ? '' : 'display: none;';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "bavanca", "scBtnFn_sys_format_ava()", "scBtnFn_sys_format_ava()", "sc_b_avc_b", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "", "sc-unique-btn-7", "", "");?>
 
<?php
        $NM_btn = true;
    }
    if (($opcao_botoes != "novo") && ('total' != $this->form_paginacao)) {
        $sCondStyle = ($this->nmgp_botoes['last'] == "on") ? '' : 'display: none;';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "bfinal", "scBtnFn_sys_format_fim()", "scBtnFn_sys_format_fim()", "sc_b_fim_b", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "", "sc-unique-btn-8", "", "");?>
 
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
if (($this->Embutida_form || !$this->Embutida_call || $this->Grid_editavel || $this->Embutida_multi || ($this->Embutida_call && 'on' == $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_empleados_solicitud']['embutida_liga_form_btn_nav'])) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_empleados_solicitud']['run_iframe'] != "F" && $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_empleados_solicitud']['run_iframe'] != "R")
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
<?php if (('novo' != $this->nmgp_opcao || $this->Embutida_form) && !$this->nmgp_form_empty && $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_empleados_solicitud']['run_iframe'] != "R" && $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_empleados_solicitud']['run_iframe'] != "F") { if ('parcial' == $this->form_paginacao) {?><script>summary_atualiza(<?php echo ($_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_empleados_solicitud']['reg_start'] + 1). ", " . $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_empleados_solicitud']['reg_qtd'] . ", " . ($_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_empleados_solicitud']['total'] + 1)?>);</script><?php }} ?>
<?php if (('novo' != $this->nmgp_opcao || $this->Embutida_form) && !$this->nmgp_form_empty && $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_empleados_solicitud']['run_iframe'] != "R" && $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_empleados_solicitud']['run_iframe'] != "F") { if ('total' == $this->form_paginacao) {?><script>summary_atualiza(1, <?php echo $this->sc_max_reg . ", " . $this->sc_max_reg?>);</script><?php }} ?>
<?php if (('novo' != $this->nmgp_opcao || $this->Embutida_form) && !$this->nmgp_form_empty && $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_empleados_solicitud']['run_iframe'] != "R" && $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_empleados_solicitud']['run_iframe'] != "F") { ?><script>navpage_atualiza('<?php echo $this->SC_nav_page ?>');</script><?php } ?>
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
<script>
 var iAjaxNewLine = <?php echo $sc_seq_vert; ?>;
<?php
if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_empleados_solicitud']['run_modal']) || !$_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_empleados_solicitud']['run_modal'])
{
?>
 for (var iLine = 1; iLine <= iAjaxNewLine; iLine++) {
  scJQElementsAdd(iLine);
 }
<?php
}
else
{
?>
 $(function() {
  setTimeout(function() { for (var iLine = 1; iLine <= iAjaxNewLine; iLine++) { scJQElementsAdd(iLine); } }, 250);
 });
<?php
}
?>
</script>
<div id="new_line_dummy" style="display: none">
</div>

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
   </td></tr></table>
<script>
<?php
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_empleados_solicitud']['masterValue']))
{
    if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_empleados_solicitud']['dashboard_info']['under_dashboard']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_empleados_solicitud']['dashboard_info']['under_dashboard']) {
?>
var dbParentFrame = $(parent.document).find("[name='<?php echo $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_empleados_solicitud']['dashboard_info']['parent_widget']; ?>']");
if (dbParentFrame && dbParentFrame[0] && dbParentFrame[0].contentWindow.scAjaxDetailValue)
{
<?php
        foreach ($_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_empleados_solicitud']['masterValue'] as $cmp_master => $val_master)
        {
?>
    dbParentFrame[0].contentWindow.scAjaxDetailValue('<?php echo $cmp_master ?>', '<?php echo $val_master ?>');
<?php
        }
        unset($_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_empleados_solicitud']['masterValue']);
?>
}
<?php
    }
    else {
?>
if (parent && parent.scAjaxDetailValue)
{
<?php
        foreach ($_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_empleados_solicitud']['masterValue'] as $cmp_master => $val_master)
        {
?>
    parent.scAjaxDetailValue('<?php echo $cmp_master ?>', '<?php echo $val_master ?>');
<?php
        }
        unset($_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_empleados_solicitud']['masterValue']);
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
    if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_empleados_solicitud']['dashboard_info']['under_dashboard']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_empleados_solicitud']['dashboard_info']['under_dashboard']) {
?>
<script>
 var dbParentFrame = $(parent.document).find("[name='<?php echo $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_empleados_solicitud']['dashboard_info']['parent_widget']; ?>']");
 dbParentFrame[0].contentWindow.scAjaxDetailStatus("form_rh_empleados_solicitud");
</script>
<?php
    }
    else {
        $sTamanhoIframe = isset($_POST['sc_ifr_height']) && '' != $_POST['sc_ifr_height'] ? '"' . $_POST['sc_ifr_height'] . '"' : '$(document).innerHeight()';
?>
<script>
 parent.scAjaxDetailStatus("form_rh_empleados_solicitud");
 parent.scAjaxDetailHeight("form_rh_empleados_solicitud", <?php echo $sTamanhoIframe; ?>);
</script>
<?php
    }
}
elseif (isset($_GET['script_case_detail']) && 'Y' == $_GET['script_case_detail'])
{
    if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_empleados_solicitud']['dashboard_info']['under_dashboard']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_empleados_solicitud']['dashboard_info']['under_dashboard']) {
    }
    else {
    $sTamanhoIframe = isset($_GET['sc_ifr_height']) && '' != $_GET['sc_ifr_height'] ? '"' . $_GET['sc_ifr_height'] . '"' : '$(document).innerHeight()';
?>
<script>
 if (0 == <?php echo $sTamanhoIframe; ?>) {
  setTimeout(function() {
   parent.scAjaxDetailHeight("form_rh_empleados_solicitud", <?php echo $sTamanhoIframe; ?>);
  }, 100);
 }
 else {
  parent.scAjaxDetailHeight("form_rh_empleados_solicitud", <?php echo $sTamanhoIframe; ?>);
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
if ($this->lig_edit_lookup && isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_empleados_solicitud']['sc_modal']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_empleados_solicitud']['sc_modal'])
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
$_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_empleados_solicitud']['buttonStatus'] = $this->nmgp_botoes;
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
<?php 
 } 
} 
?> 
