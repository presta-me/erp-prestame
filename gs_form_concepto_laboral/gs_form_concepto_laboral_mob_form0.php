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
 <TITLE><?php if ('novo' == $this->nmgp_opcao) { echo strip_tags("" . $_SESSION['nombre_pac'] . ""); } else { echo strip_tags("" . $_SESSION['nombre_pac'] . ""); } ?></TITLE>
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
.css_read_off_fecha_retiro button {
	background-color: transparent;
	border: 0;
	padding: 0
}
</style>
<?php
}
?>
<link rel="stylesheet" href="<?php echo $this->Ini->path_prod ?>/third/jquery_plugin/select2/css/select2.min.css" type="text/css" />
<script type="text/javascript" src="<?php echo $this->Ini->path_prod ?>/third/jquery_plugin/select2/js/select2.full.min.js"></script>
 <SCRIPT type="text/javascript" src="<?php echo $this->Ini->url_lib_js; ?>scInput.js"></SCRIPT>
 <SCRIPT type="text/javascript" src="<?php echo $this->Ini->url_lib_js; ?>jquery.scInput.js"></SCRIPT>
 <SCRIPT type="text/javascript" src="<?php echo $this->Ini->url_lib_js; ?>jquery.scInput2.js"></SCRIPT>
 <SCRIPT type="text/javascript" src="<?php echo $this->Ini->url_lib_js; ?>jquery.fieldSelection.js"></SCRIPT>
 <?php
 if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_concepto_laboral_mob']['embutida_pdf']))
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
 <link rel="stylesheet" type="text/css" href="<?php echo $this->Ini->path_link ?>gs_form_concepto_laboral/gs_form_concepto_laboral_<?php echo strtolower($_SESSION['scriptcase']['reg_conf']['css_dir']) ?>.css" />

<script>
var scFocusFirstErrorField = false;
var scFocusFirstErrorName  = "<?php echo $this->scFormFocusErrorName; ?>";
</script>

<?php
include_once("gs_form_concepto_laboral_mob_sajax_js.php");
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
<?php

include_once('gs_form_concepto_laboral_mob_jquery.php');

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
$str_iframe_body = ('F' == $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_concepto_laboral_mob']['run_iframe'] || 'R' == $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_concepto_laboral_mob']['run_iframe']) ? 'margin: 2px;' : '';
 if (isset($_SESSION['nm_aba_bg_color']))
 {
     $this->Ini->cor_bg_grid = $_SESSION['nm_aba_bg_color'];
     $this->Ini->img_fun_pag = $_SESSION['nm_aba_bg_img'];
 }
if ($GLOBALS["erro_incl"] == 1)
{
    $this->nmgp_opcao = "novo";
    $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_concepto_laboral_mob']['opc_ant'] = "novo";
    $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_concepto_laboral_mob']['recarga'] = "novo";
}
if (empty($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_concepto_laboral_mob']['recarga']))
{
    $opcao_botoes = $this->nmgp_opcao;
}
else
{
    $opcao_botoes = $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_concepto_laboral_mob']['recarga'];
}
    $remove_margin = isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_concepto_laboral_mob']['dashboard_info']['remove_margin']) && $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_concepto_laboral_mob']['dashboard_info']['remove_margin'] ? 'margin: 0; ' : '';
    $remove_border = '';
    $vertical_center = '';
?>
<body class="scFormPage" style="<?php echo $remove_margin . $str_iframe_body . $vertical_center; ?>">
<?php

if (isset($_SESSION['scriptcase']['gs_form_concepto_laboral']['error_buffer']) && '' != $_SESSION['scriptcase']['gs_form_concepto_laboral']['error_buffer'])
{
    echo $_SESSION['scriptcase']['gs_form_concepto_laboral']['error_buffer'];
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
 include_once("gs_form_concepto_laboral_mob_js0.php");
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
               action="gs_form_concepto_laboral_mob.php" 
               target="_self">
<input type="hidden" name="nmgp_url_saida" value="">
<?php
if ('novo' == $this->nmgp_opcao || 'incluir' == $this->nmgp_opcao)
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_concepto_laboral_mob']['insert_validation'] = md5(time() . rand(1, 99999));
?>
<input type="hidden" name="nmgp_ins_valid" value="<?php echo $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_concepto_laboral_mob']['insert_validation']; ?>">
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
<input type="hidden" name="id_concepto" value="<?php  echo $this->form_encode_input($this->id_concepto) ?>">
<input type="hidden" name="_sc_force_mobile" id="sc-id-mobile-control" value="" />
<?php
$_SESSION['scriptcase']['error_span_title']['gs_form_concepto_laboral_mob'] = $this->Ini->Error_icon_span;
$_SESSION['scriptcase']['error_icon_title']['gs_form_concepto_laboral_mob'] = '' != $this->Ini->Err_ico_title ? $this->Ini->path_icones . '/' . $this->Ini->Err_ico_title : '';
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
<tr><td>
<?php
if (($this->Embutida_form || !$this->Embutida_call || $this->Grid_editavel || $this->Embutida_multi || ($this->Embutida_call && 'on' == $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_concepto_laboral_mob']['embutida_liga_form_btn_nav'])) && $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_concepto_laboral_mob']['run_iframe'] != "F" && $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_concepto_laboral_mob']['run_iframe'] != "R")
{
?>
    <table style="border-collapse: collapse; border-width: 0px; width: 100%"><tr><td class="scFormToolbar" style="padding: 0px; spacing: 0px">
    <table style="border-collapse: collapse; border-width: 0px; width: 100%">
    <tr> 
     <td nowrap align="left" valign="middle" width="33%" class="scFormToolbarPadding"> 
<?php
}
if (($this->Embutida_form || !$this->Embutida_call || $this->Grid_editavel || $this->Embutida_multi || ($this->Embutida_call && 'on' == $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_concepto_laboral_mob']['embutida_liga_form_btn_nav'])) && $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_concepto_laboral_mob']['run_iframe'] != "F" && $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_concepto_laboral_mob']['run_iframe'] != "R")
{
    $NM_btn = false;
      if ($this->nmgp_botoes['qsearch'] == "on" && $opcao_botoes != "novo")
      {
          $OPC_cmp = (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_concepto_laboral_mob']['fast_search'])) ? $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_concepto_laboral_mob']['fast_search'][0] : "";
          $OPC_arg = (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_concepto_laboral_mob']['fast_search'])) ? $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_concepto_laboral_mob']['fast_search'][1] : "";
          $OPC_dat = (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_concepto_laboral_mob']['fast_search'])) ? $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_concepto_laboral_mob']['fast_search'][2] : "";
          $stateSearchIconClose  = 'none';
          $stateSearchIconSearch = '';
          if(!empty($OPC_dat))
          {
              $stateSearchIconClose  = '';
              $stateSearchIconSearch = 'none';
          }
?> 
           <script type="text/javascript">var change_fast_t = "";</script>
          <input id='fast_search_f0_t' type="hidden" name="nmgp_fast_search_t" value="SC_all_Cmp">
          <select id='cond_fast_search_f0_t' class="scFormToolbarInput" style="vertical-align: middle;display:none;" name="nmgp_cond_fast_search_t" onChange="change_fast_t = 'CH';">
<?php 
          $OPC_sel = ("qp" == $OPC_arg) ? " selected" : "";
           echo "           <option value='qp'" . $OPC_sel . ">" . $this->Ini->Nm_lang['lang_srch_like'] . "</option>";
?> 
          </select>
          <span id="quicksearchph_t" class="scFormToolbarInput" style='display: inline-block; vertical-align: inherit'>
              <span>
                  <input type="text" id="SC_fast_search_t" class="scFormToolbarInputText" style="border-width: 0px;;" name="nmgp_arg_fast_search_t" value="<?php echo $this->form_encode_input($OPC_dat) ?>" size="10" onChange="change_fast_t = 'CH';" alt="{maxLength: 255}" placeholder="<?php echo $this->Ini->Nm_lang['lang_othr_qk_watermark'] ?>">&nbsp;
                  <img style="display: <?php echo $stateSearchIconSearch ?>; "  id="SC_fast_search_submit_t" class='css_toolbar_obj_qs_search_img' src="<?php echo $this->Ini->path_botoes ?>/<?php echo $this->Ini->Img_qs_search; ?>" onclick="scQuickSearchSubmit_t();">
                  <img style="display: <?php echo $stateSearchIconClose ?>; " id="SC_fast_search_close_t" class='css_toolbar_obj_qs_search_img' src="<?php echo $this->Ini->path_botoes ?>/<?php echo $this->Ini->Img_qs_clean; ?>" onclick="document.getElementById('SC_fast_search_t').value = '__Clear_Fast__'; nm_move('fast_search', 't');">
              </span>
          </span>  </div>
  <?php
      }
        $sCondStyle = ($this->nmgp_botoes['new'] != 'off' || $this->nmgp_botoes['insert'] != 'off' || $this->nmgp_botoes['exit'] != 'off' || $this->nmgp_botoes['update'] != 'off' || $this->nmgp_botoes['delete'] != 'off' || $this->nmgp_botoes['copy'] != 'off') ? '' : 'display: none;';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "group_group_2", "scBtnGrpShow('group_2_t')", "scBtnGrpShow('group_2_t')", "sc_btgp_btn_group_2_t", "", "" . $this->Ini->Nm_lang['lang_btns_options'] . "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "" . $this->Ini->Nm_lang['lang_btns_options'] . "", "", "", "__sc_grp__");?>
 
<?php
        $NM_btn = true;
echo nmButtonGroupTableOutput($this->arr_buttons, "group_group_2", 'group_2', 't', '', 'ini');
    if ($opcao_botoes != "novo") {
        $sCondStyle = ($this->nmgp_botoes['new'] == "on") ? '' : 'display: none;';
?>
         <div class="scBtnGrpText scBtnGrpClick"  style="<?php echo $sCondStyle; ?>" id="gbl_sc_b_new_t">
<?php echo nmButtonOutput($this->arr_buttons, "bnovo", "scBtnFn_sys_format_inc()", "scBtnFn_sys_format_inc()", "sc_b_new_t", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "", "sc-unique-btn-7", "", "group_2");?>
  </div>
 
<?php
        $NM_btn = true;
    }
    if (($opcao_botoes == "novo") && (!$this->Embutida_call || $this->sc_evento == "novo" || $this->sc_evento == "insert" || $this->sc_evento == "incluir")) {
        $sCondStyle = ($this->nmgp_botoes['insert'] == "on") ? '' : 'display: none;';
?>
         <div class="scBtnGrpText scBtnGrpClick"  style="<?php echo $sCondStyle; ?>" id="gbl_sc_b_ins_t">
<?php echo nmButtonOutput($this->arr_buttons, "bincluir", "scBtnFn_sys_format_inc()", "scBtnFn_sys_format_inc()", "sc_b_ins_t", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "", "sc-unique-btn-8", "", "group_2");?>
  </div>
 
<?php
        $NM_btn = true;
    }
    if (($opcao_botoes == "novo") && (!$this->Embutida_call || $this->sc_evento == "novo" || $this->sc_evento == "insert" || $this->sc_evento == "incluir")) {
        $sCondStyle = ($this->nmgp_botoes['insert'] == "on" && $this->nmgp_botoes['cancel'] == "on") && ($this->nm_flag_saida_novo != "S" || $this->nmgp_botoes['exit'] != "on") ? '' : 'display: none;';
?>
         <div class="scBtnGrpText scBtnGrpClick"  style="<?php echo $sCondStyle; ?>" id="gbl_sc_b_sai_t">
<?php echo nmButtonOutput($this->arr_buttons, "bcancelar", "scBtnFn_sys_format_cnl()", "scBtnFn_sys_format_cnl()", "sc_b_sai_t", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "", "sc-unique-btn-9", "", "group_2");?>
  </div>
 
<?php
        $NM_btn = true;
    }
    if ($opcao_botoes != "novo") {
        $sCondStyle = ($this->nmgp_botoes['update'] == "on") ? '' : 'display: none;';
?>
         <div class="scBtnGrpText scBtnGrpClick"  style="<?php echo $sCondStyle; ?>" id="gbl_sc_b_upd_t">
<?php echo nmButtonOutput($this->arr_buttons, "balterar", "scBtnFn_sys_format_alt()", "scBtnFn_sys_format_alt()", "sc_b_upd_t", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "", "sc-unique-btn-10", "", "group_2");?>
  </div>
 
<?php
        $NM_btn = true;
    }
    if ($opcao_botoes != "novo") {
        $sCondStyle = ($this->nmgp_botoes['delete'] == "on") ? '' : 'display: none;';
?>
         <div class="scBtnGrpText scBtnGrpClick"  style="<?php echo $sCondStyle; ?>" id="gbl_sc_b_del_t">
<?php echo nmButtonOutput($this->arr_buttons, "bexcluir", "scBtnFn_sys_format_exc()", "scBtnFn_sys_format_exc()", "sc_b_del_t", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "", "sc-unique-btn-11", "", "group_2");?>
  </div>
 
<?php
        $NM_btn = true;
    }
        $sCondStyle = '';
?>
         <div class="scBtnGrpText scBtnGrpClick"  style="<?php echo $sCondStyle; ?>" id="gbl_sys_separator">
 </td></tr><tr><td class="scBtnGrpBackground">
  </div>
 
<?php
    if ($opcao_botoes != "novo") {
        $sCondStyle = ($this->nmgp_botoes['copy'] == "on") ? '' : 'display: none;';
?>
         <div class="scBtnGrpText scBtnGrpClick"  style="<?php echo $sCondStyle; ?>" id="gbl_sc_b_clone_t">
<?php echo nmButtonOutput($this->arr_buttons, "bcopy", "scBtnFn_sys_format_copy()", "scBtnFn_sys_format_copy()", "sc_b_clone_t", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "", "sc-unique-btn-13", "", "group_2");?>
  </div>
 
<?php
        $NM_btn = true;
    }
echo nmButtonGroupTableOutput($this->arr_buttons, "", '', '', '', 'fim');
    if ('' != $this->url_webhelp) {
        $sCondStyle = '';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "bhelp", "scBtnFn_sys_format_hlp()", "scBtnFn_sys_format_hlp()", "sc_b_hlp_t", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "", "", "", "");?>
 
<?php
        $NM_btn = true;
    }
    if (($opcao_botoes == "novo") && (isset($_SESSION['scriptcase']['nm_sc_retorno']) && !empty($_SESSION['scriptcase']['nm_sc_retorno']) && ($nm_apl_dependente != 1 || $this->nm_Start_new) && $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_concepto_laboral_mob']['run_iframe'] != "F" && $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_concepto_laboral_mob']['run_iframe'] != "R") && (!$this->Embutida_call) && ((!isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_concepto_laboral_mob']['dashboard_info']['under_dashboard']) || !$_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_concepto_laboral_mob']['dashboard_info']['under_dashboard']))) {
        $sCondStyle = (($this->nm_flag_saida_novo == "S" || ($this->nm_Start_new && !$this->aba_iframe)) && $this->nmgp_botoes['exit'] == "on") ? '' : 'display: none;';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "bvoltar", "scBtnFn_sys_format_sai()", "scBtnFn_sys_format_sai()", "sc_b_sai_t", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "", "sc-unique-btn-14", "", "");?>
 
<?php
        $NM_btn = true;
    }
    if (($opcao_botoes == "novo") && (!isset($_SESSION['scriptcase']['nm_sc_retorno']) || empty($_SESSION['scriptcase']['nm_sc_retorno']) || $nm_apl_dependente == 1 || $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_concepto_laboral_mob']['run_iframe'] == "F" || $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_concepto_laboral_mob']['run_iframe'] == "R") && (!$this->Embutida_call) && ((!isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_concepto_laboral_mob']['dashboard_info']['under_dashboard']) || !$_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_concepto_laboral_mob']['dashboard_info']['under_dashboard']))) {
        $sCondStyle = ($this->nm_flag_saida_novo == "S" && $this->nmgp_botoes['exit'] == "on") ? '' : 'display: none;';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "bvoltar", "scBtnFn_sys_format_sai()", "scBtnFn_sys_format_sai()", "sc_b_sai_t", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "", "sc-unique-btn-15", "", "");?>
 
<?php
        $NM_btn = true;
    }
    if (($opcao_botoes != "novo") && (!$this->Embutida_call) && ((!isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_concepto_laboral_mob']['dashboard_info']['under_dashboard']) || !$_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_concepto_laboral_mob']['dashboard_info']['under_dashboard'] || (isset($this->is_calendar_app) && $this->is_calendar_app)))) {
        $sCondStyle = (isset($_SESSION['scriptcase']['nm_sc_retorno']) && !empty($_SESSION['scriptcase']['nm_sc_retorno']) && $nm_apl_dependente != 1 && $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_concepto_laboral_mob']['run_iframe'] != "F" && $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_concepto_laboral_mob']['run_iframe'] != "R" && !$this->aba_iframe && $this->nmgp_botoes['exit'] == "on") ? '' : 'display: none;';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "bsair", "scBtnFn_sys_format_sai()", "scBtnFn_sys_format_sai()", "sc_b_sai_t", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "", "sc-unique-btn-16", "", "");?>
 
<?php
        $NM_btn = true;
    }
    if (($opcao_botoes != "novo") && (!$this->Embutida_call) && ((!isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_concepto_laboral_mob']['dashboard_info']['under_dashboard']) || !$_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_concepto_laboral_mob']['dashboard_info']['under_dashboard'] || (isset($this->is_calendar_app) && $this->is_calendar_app)))) {
        $sCondStyle = (!isset($_SESSION['scriptcase']['nm_sc_retorno']) || empty($_SESSION['scriptcase']['nm_sc_retorno']) || $nm_apl_dependente == 1 || $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_concepto_laboral_mob']['run_iframe'] == "F" || $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_concepto_laboral_mob']['run_iframe'] == "R" || $this->aba_iframe || $this->nmgp_botoes['exit'] != "on") && ($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_concepto_laboral_mob']['run_iframe'] != "R" && $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_concepto_laboral_mob']['run_iframe'] != "F" && $this->nmgp_botoes['exit'] == "on") && ($nm_apl_dependente == 1 && $this->nmgp_botoes['exit'] == "on") ? '' : 'display: none;';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "bvoltar", "scBtnFn_sys_format_sai()", "scBtnFn_sys_format_sai()", "sc_b_sai_t", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "", "sc-unique-btn-17", "", "");?>
 
<?php
        $NM_btn = true;
    }
    if (($opcao_botoes != "novo") && (!$this->Embutida_call) && ((!isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_concepto_laboral_mob']['dashboard_info']['under_dashboard']) || !$_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_concepto_laboral_mob']['dashboard_info']['under_dashboard'] || (isset($this->is_calendar_app) && $this->is_calendar_app)))) {
        $sCondStyle = (!isset($_SESSION['scriptcase']['nm_sc_retorno']) || empty($_SESSION['scriptcase']['nm_sc_retorno']) || $nm_apl_dependente == 1 || $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_concepto_laboral_mob']['run_iframe'] == "F" || $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_concepto_laboral_mob']['run_iframe'] == "R" || $this->aba_iframe || $this->nmgp_botoes['exit'] != "on") && ($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_concepto_laboral_mob']['run_iframe'] != "R" && $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_concepto_laboral_mob']['run_iframe'] != "F" && $this->nmgp_botoes['exit'] == "on") && ($nm_apl_dependente != 1 || $this->nmgp_botoes['exit'] != "on") && ((!$this->aba_iframe || $this->is_calendar_app) && $this->nmgp_botoes['exit'] == "on") ? '' : 'display: none;';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "bsair", "scBtnFn_sys_format_sai()", "scBtnFn_sys_format_sai()", "sc_b_sai_t", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "", "sc-unique-btn-18", "", "");?>
 
<?php
        $NM_btn = true;
    }
?> 
     </td> 
     <td nowrap align="center" valign="middle" width="33%" class="scFormToolbarPadding"> 
<?php 
?> 
     </td> 
     <td nowrap align="right" valign="middle" width="33%" class="scFormToolbarPadding"> 
<?php 
}
if (($this->Embutida_form || !$this->Embutida_call || $this->Grid_editavel || $this->Embutida_multi || ($this->Embutida_call && 'on' == $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_concepto_laboral_mob']['embutida_liga_form_btn_nav'])) && $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_concepto_laboral_mob']['run_iframe'] != "F" && $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_concepto_laboral_mob']['run_iframe'] != "R")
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
       if (!empty($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_concepto_laboral_mob']['where_filter']))
       {
           $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_concepto_laboral_mob']['empty_filter'] = true;
       }
  }
?>
<?php $sc_hidden_no = 1; $sc_hidden_yes = 0; ?>
   <a name="bloco_0"></a>
   <table width="100%" height="100%" cellpadding="0" cellspacing=0><tr valign="top"><td width="100%" height="">
<div id="div_hidden_bloco_0"><!-- bloco_c -->
<?php
?>
<TABLE align="center" id="hidden_bloco_0" class="scFormTable<?php echo $this->classes_100perc_fields['table'] ?>" width="100%" style="height: 100%;">   <tr>


    <TD colspan="1" height="20" class="scFormBlock">
     <TABLE style="padding: 0px; spacing: 0px; border-width: 0px;" width="100%" height="100%">
      <TR>
       <TD align="" valign="" class="scFormBlockFont">Concepto Médico Ocupacional</TD>
       
      </TR>
     </TABLE>
    </TD>




   </tr>
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['restricciones']))
    {
        $this->nm_new_label['restricciones'] = "Restricciones";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $restricciones = $this->restricciones;
   $sStyleHidden_restricciones = '';
   if (isset($this->nmgp_cmp_hidden['restricciones']) && $this->nmgp_cmp_hidden['restricciones'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['restricciones']);
       $sStyleHidden_restricciones = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_restricciones = 'display: none;';
   $sStyleReadInp_restricciones = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['restricciones']) && $this->nmgp_cmp_readonly['restricciones'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['restricciones']);
       $sStyleReadLab_restricciones = '';
       $sStyleReadInp_restricciones = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['restricciones']) && $this->nmgp_cmp_hidden['restricciones'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="restricciones" value="<?php echo $this->form_encode_input($restricciones) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_restricciones_line" id="hidden_field_data_restricciones" style="<?php echo $sStyleHidden_restricciones; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_restricciones_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_restricciones_label" style=""><span id="id_label_restricciones"><?php echo $this->nm_new_label['restricciones']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["restricciones"]) &&  $this->nmgp_cmp_readonly["restricciones"] == "on") { 
 
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_concepto_laboral_mob']['Lookup_restricciones']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_concepto_laboral_mob']['Lookup_restricciones'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_concepto_laboral_mob']['Lookup_restricciones']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_concepto_laboral_mob']['Lookup_restricciones'] = array(); 
}
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_concepto_laboral_mob']['Lookup_restricciones']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_concepto_laboral_mob']['Lookup_restricciones'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_concepto_laboral_mob']['Lookup_restricciones']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_concepto_laboral_mob']['Lookup_restricciones'] = array(); 
    }

   $old_value_fecha_retiro = $this->fecha_retiro;
   $this->nm_tira_formatacao();
   $this->nm_converte_datas(false);


   $unformatted_value_fecha_retiro = $this->fecha_retiro;

   $dejar_fumar_val_str = "";
   if (!empty($this->dejar_fumar))
   {
       if (is_array($this->dejar_fumar))
       {
           $Tmp_array = $this->dejar_fumar;
       }
       else
       {
           $Tmp_array = explode(";", $this->dejar_fumar);
       }
       $dejar_fumar_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $dejar_fumar_val_str)
          {
             $dejar_fumar_val_str .= ", ";
          }
          $dejar_fumar_val_str .= $Tmp_val_cmp;
       }
   }
   $habitos_saludables_val_str = "";
   if (!empty($this->habitos_saludables))
   {
       if (is_array($this->habitos_saludables))
       {
           $Tmp_array = $this->habitos_saludables;
       }
       else
       {
           $Tmp_array = explode(";", $this->habitos_saludables);
       }
       $habitos_saludables_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $habitos_saludables_val_str)
          {
             $habitos_saludables_val_str .= ", ";
          }
          $habitos_saludables_val_str .= $Tmp_val_cmp;
       }
   }
   $fortaleci_muscular_val_str = "";
   if (!empty($this->fortaleci_muscular))
   {
       if (is_array($this->fortaleci_muscular))
       {
           $Tmp_array = $this->fortaleci_muscular;
       }
       else
       {
           $Tmp_array = explode(";", $this->fortaleci_muscular);
       }
       $fortaleci_muscular_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $fortaleci_muscular_val_str)
          {
             $fortaleci_muscular_val_str .= ", ";
          }
          $fortaleci_muscular_val_str .= $Tmp_val_cmp;
       }
   }
   $control_peso_val_str = "";
   if (!empty($this->control_peso))
   {
       if (is_array($this->control_peso))
       {
           $Tmp_array = $this->control_peso;
       }
       else
       {
           $Tmp_array = explode(";", $this->control_peso);
       }
       $control_peso_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $control_peso_val_str)
          {
             $control_peso_val_str .= ", ";
          }
          $control_peso_val_str .= $Tmp_val_cmp;
       }
   }
   $acti_fisica_val_str = "";
   if (!empty($this->acti_fisica))
   {
       if (is_array($this->acti_fisica))
       {
           $Tmp_array = $this->acti_fisica;
       }
       else
       {
           $Tmp_array = explode(";", $this->acti_fisica);
       }
       $acti_fisica_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $acti_fisica_val_str)
          {
             $acti_fisica_val_str .= ", ";
          }
          $acti_fisica_val_str .= $Tmp_val_cmp;
       }
   }
   $hacer_deporte_val_str = "";
   if (!empty($this->hacer_deporte))
   {
       if (is_array($this->hacer_deporte))
       {
           $Tmp_array = $this->hacer_deporte;
       }
       else
       {
           $Tmp_array = explode(";", $this->hacer_deporte);
       }
       $hacer_deporte_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $hacer_deporte_val_str)
          {
             $hacer_deporte_val_str .= ", ";
          }
          $hacer_deporte_val_str .= $Tmp_val_cmp;
       }
   }
   $dejar_alcohol_val_str = "";
   if (!empty($this->dejar_alcohol))
   {
       if (is_array($this->dejar_alcohol))
       {
           $Tmp_array = $this->dejar_alcohol;
       }
       else
       {
           $Tmp_array = explode(";", $this->dejar_alcohol);
       }
       $dejar_alcohol_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $dejar_alcohol_val_str)
          {
             $dejar_alcohol_val_str .= ", ";
          }
          $dejar_alcohol_val_str .= $Tmp_val_cmp;
       }
   }
   $dieta_val_str = "";
   if (!empty($this->dieta))
   {
       if (is_array($this->dieta))
       {
           $Tmp_array = $this->dieta;
       }
       else
       {
           $Tmp_array = explode(";", $this->dieta);
       }
       $dieta_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $dieta_val_str)
          {
             $dieta_val_str .= ", ";
          }
          $dieta_val_str .= $Tmp_val_cmp;
       }
   }
   $manejo_medico_val_str = "";
   if (!empty($this->manejo_medico))
   {
       if (is_array($this->manejo_medico))
       {
           $Tmp_array = $this->manejo_medico;
       }
       else
       {
           $Tmp_array = explode(";", $this->manejo_medico);
       }
       $manejo_medico_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $manejo_medico_val_str)
          {
             $manejo_medico_val_str .= ", ";
          }
          $manejo_medico_val_str .= $Tmp_val_cmp;
       }
   }
   $seguimiento_arp_val_str = "";
   if (!empty($this->seguimiento_arp))
   {
       if (is_array($this->seguimiento_arp))
       {
           $Tmp_array = $this->seguimiento_arp;
       }
       else
       {
           $Tmp_array = explode(";", $this->seguimiento_arp);
       }
       $seguimiento_arp_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $seguimiento_arp_val_str)
          {
             $seguimiento_arp_val_str .= ", ";
          }
          $seguimiento_arp_val_str .= $Tmp_val_cmp;
       }
   }
   $remision_eps_val_str = "";
   if (!empty($this->remision_eps))
   {
       if (is_array($this->remision_eps))
       {
           $Tmp_array = $this->remision_eps;
       }
       else
       {
           $Tmp_array = explode(";", $this->remision_eps);
       }
       $remision_eps_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $remision_eps_val_str)
          {
             $remision_eps_val_str .= ", ";
          }
          $remision_eps_val_str .= $Tmp_val_cmp;
       }
   }
   $medias_antivarices_val_str = "";
   if (!empty($this->medias_antivarices))
   {
       if (is_array($this->medias_antivarices))
       {
           $Tmp_array = $this->medias_antivarices;
       }
       else
       {
           $Tmp_array = explode(";", $this->medias_antivarices);
       }
       $medias_antivarices_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $medias_antivarices_val_str)
          {
             $medias_antivarices_val_str .= ", ";
          }
          $medias_antivarices_val_str .= $Tmp_val_cmp;
       }
   }
   $gafas_formuladas_val_str = "";
   if (!empty($this->gafas_formuladas))
   {
       if (is_array($this->gafas_formuladas))
       {
           $Tmp_array = $this->gafas_formuladas;
       }
       else
       {
           $Tmp_array = explode(";", $this->gafas_formuladas);
       }
       $gafas_formuladas_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $gafas_formuladas_val_str)
          {
             $gafas_formuladas_val_str .= ", ";
          }
          $gafas_formuladas_val_str .= $Tmp_val_cmp;
       }
   }
   $correccion_visual_val_str = "";
   if (!empty($this->correccion_visual))
   {
       if (is_array($this->correccion_visual))
       {
           $Tmp_array = $this->correccion_visual;
       }
       else
       {
           $Tmp_array = explode(";", $this->correccion_visual);
       }
       $correccion_visual_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $correccion_visual_val_str)
          {
             $correccion_visual_val_str .= ", ";
          }
          $correccion_visual_val_str .= $Tmp_val_cmp;
       }
   }
   $visual_control_val_str = "";
   if (!empty($this->visual_control))
   {
       if (is_array($this->visual_control))
       {
           $Tmp_array = $this->visual_control;
       }
       else
       {
           $Tmp_array = explode(";", $this->visual_control);
       }
       $visual_control_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $visual_control_val_str)
          {
             $visual_control_val_str .= ", ";
          }
          $visual_control_val_str .= $Tmp_val_cmp;
       }
   }
   $audio_control_val_str = "";
   if (!empty($this->audio_control))
   {
       if (is_array($this->audio_control))
       {
           $Tmp_array = $this->audio_control;
       }
       else
       {
           $Tmp_array = explode(";", $this->audio_control);
       }
       $audio_control_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $audio_control_val_str)
          {
             $audio_control_val_str .= ", ";
          }
          $audio_control_val_str .= $Tmp_val_cmp;
       }
   }
   $espriometria_control_val_str = "";
   if (!empty($this->espriometria_control))
   {
       if (is_array($this->espriometria_control))
       {
           $Tmp_array = $this->espriometria_control;
       }
       else
       {
           $Tmp_array = explode(";", $this->espriometria_control);
       }
       $espriometria_control_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $espriometria_control_val_str)
          {
             $espriometria_control_val_str .= ", ";
          }
          $espriometria_control_val_str .= $Tmp_val_cmp;
       }
   }
   $especialista_val_str = "";
   if (!empty($this->especialista))
   {
       if (is_array($this->especialista))
       {
           $Tmp_array = $this->especialista;
       }
       else
       {
           $Tmp_array = explode(";", $this->especialista);
       }
       $especialista_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $especialista_val_str)
          {
             $especialista_val_str .= ", ";
          }
          $especialista_val_str .= $Tmp_val_cmp;
       }
   }
   $uso_epp_val_str = "";
   if (!empty($this->uso_epp))
   {
       if (is_array($this->uso_epp))
       {
           $Tmp_array = $this->uso_epp;
       }
       else
       {
           $Tmp_array = explode(";", $this->uso_epp);
       }
       $uso_epp_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $uso_epp_val_str)
          {
             $uso_epp_val_str .= ", ";
          }
          $uso_epp_val_str .= $Tmp_val_cmp;
       }
   }
   $sve_visual_val_str = "";
   if (!empty($this->sve_visual))
   {
       if (is_array($this->sve_visual))
       {
           $Tmp_array = $this->sve_visual;
       }
       else
       {
           $Tmp_array = explode(";", $this->sve_visual);
       }
       $sve_visual_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $sve_visual_val_str)
          {
             $sve_visual_val_str .= ", ";
          }
          $sve_visual_val_str .= $Tmp_val_cmp;
       }
   }
   $sve_cardio_val_str = "";
   if (!empty($this->sve_cardio))
   {
       if (is_array($this->sve_cardio))
       {
           $Tmp_array = $this->sve_cardio;
       }
       else
       {
           $Tmp_array = explode(";", $this->sve_cardio);
       }
       $sve_cardio_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $sve_cardio_val_str)
          {
             $sve_cardio_val_str .= ", ";
          }
          $sve_cardio_val_str .= $Tmp_val_cmp;
       }
   }
   $pausa_activa_val_str = "";
   if (!empty($this->pausa_activa))
   {
       if (is_array($this->pausa_activa))
       {
           $Tmp_array = $this->pausa_activa;
       }
       else
       {
           $Tmp_array = explode(";", $this->pausa_activa);
       }
       $pausa_activa_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $pausa_activa_val_str)
          {
             $pausa_activa_val_str .= ", ";
          }
          $pausa_activa_val_str .= $Tmp_val_cmp;
       }
   }
   $sve_osteo_val_str = "";
   if (!empty($this->sve_osteo))
   {
       if (is_array($this->sve_osteo))
       {
           $Tmp_array = $this->sve_osteo;
       }
       else
       {
           $Tmp_array = explode(";", $this->sve_osteo);
       }
       $sve_osteo_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $sve_osteo_val_str)
          {
             $sve_osteo_val_str .= ", ";
          }
          $sve_osteo_val_str .= $Tmp_val_cmp;
       }
   }
   $doble_auditiva_val_str = "";
   if (!empty($this->doble_auditiva))
   {
       if (is_array($this->doble_auditiva))
       {
           $Tmp_array = $this->doble_auditiva;
       }
       else
       {
           $Tmp_array = explode(";", $this->doble_auditiva);
       }
       $doble_auditiva_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $doble_auditiva_val_str)
          {
             $doble_auditiva_val_str .= ", ";
          }
          $doble_auditiva_val_str .= $Tmp_val_cmp;
       }
   }
   $peso_mayor_val_str = "";
   if (!empty($this->peso_mayor))
   {
       if (is_array($this->peso_mayor))
       {
           $Tmp_array = $this->peso_mayor;
       }
       else
       {
           $Tmp_array = explode(";", $this->peso_mayor);
       }
       $peso_mayor_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $peso_mayor_val_str)
          {
             $peso_mayor_val_str .= ", ";
          }
          $peso_mayor_val_str .= $Tmp_val_cmp;
       }
   }
   $capacitacion_val_str = "";
   if (!empty($this->capacitacion))
   {
       if (is_array($this->capacitacion))
       {
           $Tmp_array = $this->capacitacion;
       }
       else
       {
           $Tmp_array = explode(";", $this->capacitacion);
       }
       $capacitacion_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $capacitacion_val_str)
          {
             $capacitacion_val_str .= ", ";
          }
          $capacitacion_val_str .= $Tmp_val_cmp;
       }
   }
   $revision_puesto_val_str = "";
   if (!empty($this->revision_puesto))
   {
       if (is_array($this->revision_puesto))
       {
           $Tmp_array = $this->revision_puesto;
       }
       else
       {
           $Tmp_array = explode(";", $this->revision_puesto);
       }
       $revision_puesto_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $revision_puesto_val_str)
          {
             $revision_puesto_val_str .= ", ";
          }
          $revision_puesto_val_str .= $Tmp_val_cmp;
       }
   }
   $reubicacion_val_str = "";
   if (!empty($this->reubicacion))
   {
       if (is_array($this->reubicacion))
       {
           $Tmp_array = $this->reubicacion;
       }
       else
       {
           $Tmp_array = explode(";", $this->reubicacion);
       }
       $reubicacion_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $reubicacion_val_str)
          {
             $reubicacion_val_str .= ", ";
          }
          $reubicacion_val_str .= $Tmp_val_cmp;
       }
   }
   $sve_auditivo_val_str = "";
   if (!empty($this->sve_auditivo))
   {
       if (is_array($this->sve_auditivo))
       {
           $Tmp_array = $this->sve_auditivo;
       }
       else
       {
           $Tmp_array = explode(";", $this->sve_auditivo);
       }
       $sve_auditivo_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $sve_auditivo_val_str)
          {
             $sve_auditivo_val_str .= ", ";
          }
          $sve_auditivo_val_str .= $Tmp_val_cmp;
       }
   }
   $otros_val_str = "";
   if (!empty($this->otros))
   {
       if (is_array($this->otros))
       {
           $Tmp_array = $this->otros;
       }
       else
       {
           $Tmp_array = explode(";", $this->otros);
       }
       $otros_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $otros_val_str)
          {
             $otros_val_str .= ", ";
          }
          $otros_val_str .= $Tmp_val_cmp;
       }
   }
   $nm_comando = "SELECT id_restricciones, restricciones FROM gs_list_restricciones ORDER BY id_restricciones";

   $this->fecha_retiro = $old_value_fecha_retiro;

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
              $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_concepto_laboral_mob']['Lookup_restricciones'][] = $rs->fields[0];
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
   $restricciones_look = ""; 
   $todox = str_replace("?#?@?#?", "?#?@ ?#?", trim($nmgp_def_dados)) ; 
   $todo  = explode("?@?", $todox) ; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->restricciones_1))
          {
              foreach ($this->restricciones_1 as $tmp_restricciones)
              {
                  if (trim($tmp_restricciones) === trim($cadaselect[1])) { $restricciones_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->restricciones) === trim($cadaselect[1])) { $restricciones_look .= $cadaselect[0]; } 
          $x++; 
   }

?>
<input type="hidden" name="restricciones" value="<?php echo $this->form_encode_input($restricciones) . "\">" . $restricciones_look . ""; ?>
<?php } else { ?>
<?php
   $todo = $this->Form_lookup_restricciones();
   $x = 0 ; 
   $restricciones_look = ""; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->restricciones_1))
          {
              foreach ($this->restricciones_1 as $tmp_restricciones)
              {
                  if (trim($tmp_restricciones) === trim($cadaselect[1])) { $restricciones_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->restricciones) === trim($cadaselect[1])) { $restricciones_look .= $cadaselect[0]; } 
          $x++; 
   }
   $x = 0; 
   echo "<span id=\"id_read_on_restricciones\" class=\"css_restricciones_line\" style=\"" .  $sStyleReadLab_restricciones . "\">" . $this->form_format_readonly("restricciones", $this->form_encode_input($restricciones_look)) . "</span><span id=\"id_read_off_restricciones\" class=\"css_read_off_restricciones css_restricciones_line\" style=\"" . $sStyleReadInp_restricciones . "\">";
   echo "<div id=\"idAjaxRadio_restricciones\" class=\"css_restricciones_line\" style=\"display: inline-block\">\r\n";
   $y = 0 ; 
   echo "<table cellspacing=0 cellpadding=0 border=0>\r\n";
   echo " <tr>\r\n";
   while (!empty($todo[$x])) 
   {
          $cadaradio = explode("?#?", $todo[$x]) ; 
          if ($cadaradio[1] == "@ ") {$cadaradio[1]= trim($cadaradio[1]); } ; 
          if ($y == 1)
          {
              echo " </tr>\r\n";
              echo " <tr>\r\n";
              $y = 0;
          }
          echo "  <td class=\"scFormDataFontOdd css_restricciones_line\">\r\n";
          $tempOptionId = "id-opt-restricciones-" . $x;
          echo "    <input id=\"" . $tempOptionId . "\" type=radio name=\"restricciones\" value=\"$cadaradio[1]\" class=\"sc-ui-radio-restricciones sc-ui-radio-restricciones\"";
          if (trim($this->restricciones) === trim($cadaradio[1])) 
          { 
              echo " checked" ; 
          } 
          if (strtoupper($cadaradio[2]) == "S") 
          { 
              if (empty($this->restricciones)) 
              { 
                  echo " checked" ; 
              } 
          } 
          echo "  onClick=\"" . $sCheckInsert . "\" >" ; 
          echo "<label for=\"" . $tempOptionId . "\">" . $cadaradio[0] . "</label>";
          $x++ ; 
          $y++ ; 
          echo "  </font></td>\r\n";
   } 
   echo " </tr>\r\n";
   echo "</table>";
   echo "</div>\r\n";
   echo "</span>";
?> 
<?php  }?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_restricciones_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_restricciones_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 






<?php $sStyleHidden_restricciones_dumb = ('' == $sStyleHidden_restricciones) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_restricciones_dumb" style="<?php echo $sStyleHidden_restricciones_dumb; ?>"></TD>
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
   if (!isset($this->nm_new_label['plantilla']))
   {
       $this->nm_new_label['plantilla'] = "Plantilla";
   }
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $plantilla = $this->plantilla;
   $sStyleHidden_plantilla = '';
   if (isset($this->nmgp_cmp_hidden['plantilla']) && $this->nmgp_cmp_hidden['plantilla'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['plantilla']);
       $sStyleHidden_plantilla = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_plantilla = 'display: none;';
   $sStyleReadInp_plantilla = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['plantilla']) && $this->nmgp_cmp_readonly['plantilla'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['plantilla']);
       $sStyleReadLab_plantilla = '';
       $sStyleReadInp_plantilla = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['plantilla']) && $this->nmgp_cmp_hidden['plantilla'] == 'off') { $sc_hidden_yes++; ?>
<input type=hidden name="plantilla" value="<?php echo $this->form_encode_input($this->plantilla) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_plantilla_line" id="hidden_field_data_plantilla" style="<?php echo $sStyleHidden_plantilla; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_plantilla_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_plantilla_label" style=""><span id="id_label_plantilla"><?php echo $this->nm_new_label['plantilla']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["plantilla"]) &&  $this->nmgp_cmp_readonly["plantilla"] == "on") { 
 
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_concepto_laboral_mob']['Lookup_plantilla']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_concepto_laboral_mob']['Lookup_plantilla'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_concepto_laboral_mob']['Lookup_plantilla']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_concepto_laboral_mob']['Lookup_plantilla'] = array(); 
}
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_concepto_laboral_mob']['Lookup_plantilla']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_concepto_laboral_mob']['Lookup_plantilla'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_concepto_laboral_mob']['Lookup_plantilla']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_concepto_laboral_mob']['Lookup_plantilla'] = array(); 
    }

   $old_value_fecha_retiro = $this->fecha_retiro;
   $this->nm_tira_formatacao();
   $this->nm_converte_datas(false);


   $unformatted_value_fecha_retiro = $this->fecha_retiro;

   $nm_comando = "SELECT id_template, nombre  FROM gs_plantillas  WHERE usuario = '" . $_SESSION['usr_login'] . "' AND tipo = 5 ORDER BY nombre";

   $this->fecha_retiro = $old_value_fecha_retiro;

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
              $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_concepto_laboral_mob']['Lookup_plantilla'][] = $rs->fields[0];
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
   $plantilla_look = ""; 
   $todox = str_replace("?#?@?#?", "?#?@ ?#?", trim($nmgp_def_dados)) ; 
   $todo  = explode("?@?", $todox) ; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->plantilla_1))
          {
              foreach ($this->plantilla_1 as $tmp_plantilla)
              {
                  if (trim($tmp_plantilla) === trim($cadaselect[1])) { $plantilla_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->plantilla) === trim($cadaselect[1])) { $plantilla_look .= $cadaselect[0]; } 
          $x++; 
   }

?>
<input type="hidden" name="plantilla" value="<?php echo $this->form_encode_input($plantilla) . "\">" . $plantilla_look . ""; ?>
<?php } else { ?>
<?php
   $todo = $this->Form_lookup_plantilla();
   $x = 0 ; 
   $plantilla_look = ""; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->plantilla_1))
          {
              foreach ($this->plantilla_1 as $tmp_plantilla)
              {
                  if (trim($tmp_plantilla) === trim($cadaselect[1])) { $plantilla_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->plantilla) === trim($cadaselect[1])) { $plantilla_look .= $cadaselect[0]; } 
          $x++; 
   }
          if (empty($plantilla_look))
          {
              $plantilla_look = $this->plantilla;
          }
   $x = 0; 
   echo "<span id=\"id_read_on_plantilla\" class=\"css_plantilla_line\" style=\"" .  $sStyleReadLab_plantilla . "\">" . $this->form_format_readonly("plantilla", $this->form_encode_input($plantilla_look)) . "</span><span id=\"id_read_off_plantilla\" class=\"css_read_off_plantilla" . $this->classes_100perc_fields['span_input'] . "\" style=\"white-space: nowrap; " . $sStyleReadInp_plantilla . "\">";
   echo " <span id=\"idAjaxSelect_plantilla\" class=\"" . $this->classes_100perc_fields['span_select'] . "\"><select class=\"sc-js-input scFormObjectOdd css_plantilla_obj" . $this->classes_100perc_fields['input'] . "\" style=\"\" id=\"id_sc_field_plantilla\" name=\"plantilla\" size=\"1\" alt=\"{type: 'select', enterTab: false}\">" ; 
   echo "\r" ; 
   $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_concepto_laboral_mob']['Lookup_plantilla'][] = '0'; 
   echo "  <option value=\"0\">" . str_replace("<", "&lt;","Seleccione la plantilla") . "</option>" ; 
   while (!empty($todo[$x]) && !$nm_nao_carga) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          echo "  <option value=\"$cadaselect[1]\"" ; 
          if (trim($this->plantilla) === trim($cadaselect[1])) 
          {
              echo " selected" ; 
          }
          if (strtoupper($cadaselect[2]) == "S") 
          {
              if (empty($this->plantilla)) 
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
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_plantilla_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_plantilla_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['obs_restricciones']))
    {
        $this->nm_new_label['obs_restricciones'] = "Restricciones Médico Ocupacionales";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $obs_restricciones = $this->obs_restricciones;
   $sStyleHidden_obs_restricciones = '';
   if (isset($this->nmgp_cmp_hidden['obs_restricciones']) && $this->nmgp_cmp_hidden['obs_restricciones'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['obs_restricciones']);
       $sStyleHidden_obs_restricciones = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_obs_restricciones = 'display: none;';
   $sStyleReadInp_obs_restricciones = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['obs_restricciones']) && $this->nmgp_cmp_readonly['obs_restricciones'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['obs_restricciones']);
       $sStyleReadLab_obs_restricciones = '';
       $sStyleReadInp_obs_restricciones = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['obs_restricciones']) && $this->nmgp_cmp_hidden['obs_restricciones'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="obs_restricciones" value="<?php echo $this->form_encode_input($obs_restricciones) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_obs_restricciones_line" id="hidden_field_data_obs_restricciones" style="<?php echo $sStyleHidden_obs_restricciones; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_obs_restricciones_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_obs_restricciones_label" style=""><span id="id_label_obs_restricciones"><?php echo $this->nm_new_label['obs_restricciones']; ?></span></span><br>
<?php
$obs_restricciones_val = str_replace('<br />', '__SC_BREAK_LINE__', nl2br($obs_restricciones));

?>

<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["obs_restricciones"]) &&  $this->nmgp_cmp_readonly["obs_restricciones"] == "on") { 

 ?>
<input type="hidden" name="obs_restricciones" value="<?php echo $this->form_encode_input($obs_restricciones) . "\">" . $obs_restricciones_val . ""; ?>
<?php } else { ?>
<span id="id_read_on_obs_restricciones" class="sc-ui-readonly-obs_restricciones css_obs_restricciones_line" style="<?php echo $sStyleReadLab_obs_restricciones; ?>"><?php echo $this->form_format_readonly("obs_restricciones", $this->form_encode_input($obs_restricciones_val)); ?></span><span id="id_read_off_obs_restricciones" class="css_read_off_obs_restricciones<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_obs_restricciones; ?>">
 <textarea class="sc-js-input scFormObjectOdd css_obs_restricciones_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="white-space: pre-wrap;" name="obs_restricciones" id="id_sc_field_obs_restricciones" rows="2" cols="50"
 alt="{datatype: 'text', maxLength: 32767, allowedChars: '<?php echo $this->allowedCharsCharset("") ?>', lettersCase: '', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" >
<?php echo $obs_restricciones; ?>
</textarea>
</span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_obs_restricciones_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_obs_restricciones_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 






<?php $sStyleHidden_obs_restricciones_dumb = ('' == $sStyleHidden_obs_restricciones) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_obs_restricciones_dumb" style="<?php echo $sStyleHidden_obs_restricciones_dumb; ?>"></TD>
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
    if (!isset($this->nm_new_label['concepto_medico']))
    {
        $this->nm_new_label['concepto_medico'] = "Concepto Médico Ocupacional";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $concepto_medico = $this->concepto_medico;
   $sStyleHidden_concepto_medico = '';
   if (isset($this->nmgp_cmp_hidden['concepto_medico']) && $this->nmgp_cmp_hidden['concepto_medico'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['concepto_medico']);
       $sStyleHidden_concepto_medico = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_concepto_medico = 'display: none;';
   $sStyleReadInp_concepto_medico = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['concepto_medico']) && $this->nmgp_cmp_readonly['concepto_medico'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['concepto_medico']);
       $sStyleReadLab_concepto_medico = '';
       $sStyleReadInp_concepto_medico = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['concepto_medico']) && $this->nmgp_cmp_hidden['concepto_medico'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="concepto_medico" value="<?php echo $this->form_encode_input($concepto_medico) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_concepto_medico_line" id="hidden_field_data_concepto_medico" style="<?php echo $sStyleHidden_concepto_medico; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_concepto_medico_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_concepto_medico_label" style=""><span id="id_label_concepto_medico"><?php echo $this->nm_new_label['concepto_medico']; ?></span><?php if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_concepto_laboral_mob']['php_cmp_required']['concepto_medico']) || $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_concepto_laboral_mob']['php_cmp_required']['concepto_medico'] == "on") { ?> <span class="scFormRequiredOdd">*</span> <?php }?></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["concepto_medico"]) &&  $this->nmgp_cmp_readonly["concepto_medico"] == "on") { 
 
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_concepto_laboral_mob']['Lookup_concepto_medico']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_concepto_laboral_mob']['Lookup_concepto_medico'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_concepto_laboral_mob']['Lookup_concepto_medico']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_concepto_laboral_mob']['Lookup_concepto_medico'] = array(); 
}
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_concepto_laboral_mob']['Lookup_concepto_medico']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_concepto_laboral_mob']['Lookup_concepto_medico'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_concepto_laboral_mob']['Lookup_concepto_medico']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_concepto_laboral_mob']['Lookup_concepto_medico'] = array(); 
    }

   $old_value_fecha_retiro = $this->fecha_retiro;
   $this->nm_tira_formatacao();
   $this->nm_converte_datas(false);


   $unformatted_value_fecha_retiro = $this->fecha_retiro;

   $dejar_fumar_val_str = "";
   if (!empty($this->dejar_fumar))
   {
       if (is_array($this->dejar_fumar))
       {
           $Tmp_array = $this->dejar_fumar;
       }
       else
       {
           $Tmp_array = explode(";", $this->dejar_fumar);
       }
       $dejar_fumar_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $dejar_fumar_val_str)
          {
             $dejar_fumar_val_str .= ", ";
          }
          $dejar_fumar_val_str .= $Tmp_val_cmp;
       }
   }
   $habitos_saludables_val_str = "";
   if (!empty($this->habitos_saludables))
   {
       if (is_array($this->habitos_saludables))
       {
           $Tmp_array = $this->habitos_saludables;
       }
       else
       {
           $Tmp_array = explode(";", $this->habitos_saludables);
       }
       $habitos_saludables_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $habitos_saludables_val_str)
          {
             $habitos_saludables_val_str .= ", ";
          }
          $habitos_saludables_val_str .= $Tmp_val_cmp;
       }
   }
   $fortaleci_muscular_val_str = "";
   if (!empty($this->fortaleci_muscular))
   {
       if (is_array($this->fortaleci_muscular))
       {
           $Tmp_array = $this->fortaleci_muscular;
       }
       else
       {
           $Tmp_array = explode(";", $this->fortaleci_muscular);
       }
       $fortaleci_muscular_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $fortaleci_muscular_val_str)
          {
             $fortaleci_muscular_val_str .= ", ";
          }
          $fortaleci_muscular_val_str .= $Tmp_val_cmp;
       }
   }
   $control_peso_val_str = "";
   if (!empty($this->control_peso))
   {
       if (is_array($this->control_peso))
       {
           $Tmp_array = $this->control_peso;
       }
       else
       {
           $Tmp_array = explode(";", $this->control_peso);
       }
       $control_peso_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $control_peso_val_str)
          {
             $control_peso_val_str .= ", ";
          }
          $control_peso_val_str .= $Tmp_val_cmp;
       }
   }
   $acti_fisica_val_str = "";
   if (!empty($this->acti_fisica))
   {
       if (is_array($this->acti_fisica))
       {
           $Tmp_array = $this->acti_fisica;
       }
       else
       {
           $Tmp_array = explode(";", $this->acti_fisica);
       }
       $acti_fisica_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $acti_fisica_val_str)
          {
             $acti_fisica_val_str .= ", ";
          }
          $acti_fisica_val_str .= $Tmp_val_cmp;
       }
   }
   $hacer_deporte_val_str = "";
   if (!empty($this->hacer_deporte))
   {
       if (is_array($this->hacer_deporte))
       {
           $Tmp_array = $this->hacer_deporte;
       }
       else
       {
           $Tmp_array = explode(";", $this->hacer_deporte);
       }
       $hacer_deporte_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $hacer_deporte_val_str)
          {
             $hacer_deporte_val_str .= ", ";
          }
          $hacer_deporte_val_str .= $Tmp_val_cmp;
       }
   }
   $dejar_alcohol_val_str = "";
   if (!empty($this->dejar_alcohol))
   {
       if (is_array($this->dejar_alcohol))
       {
           $Tmp_array = $this->dejar_alcohol;
       }
       else
       {
           $Tmp_array = explode(";", $this->dejar_alcohol);
       }
       $dejar_alcohol_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $dejar_alcohol_val_str)
          {
             $dejar_alcohol_val_str .= ", ";
          }
          $dejar_alcohol_val_str .= $Tmp_val_cmp;
       }
   }
   $dieta_val_str = "";
   if (!empty($this->dieta))
   {
       if (is_array($this->dieta))
       {
           $Tmp_array = $this->dieta;
       }
       else
       {
           $Tmp_array = explode(";", $this->dieta);
       }
       $dieta_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $dieta_val_str)
          {
             $dieta_val_str .= ", ";
          }
          $dieta_val_str .= $Tmp_val_cmp;
       }
   }
   $manejo_medico_val_str = "";
   if (!empty($this->manejo_medico))
   {
       if (is_array($this->manejo_medico))
       {
           $Tmp_array = $this->manejo_medico;
       }
       else
       {
           $Tmp_array = explode(";", $this->manejo_medico);
       }
       $manejo_medico_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $manejo_medico_val_str)
          {
             $manejo_medico_val_str .= ", ";
          }
          $manejo_medico_val_str .= $Tmp_val_cmp;
       }
   }
   $seguimiento_arp_val_str = "";
   if (!empty($this->seguimiento_arp))
   {
       if (is_array($this->seguimiento_arp))
       {
           $Tmp_array = $this->seguimiento_arp;
       }
       else
       {
           $Tmp_array = explode(";", $this->seguimiento_arp);
       }
       $seguimiento_arp_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $seguimiento_arp_val_str)
          {
             $seguimiento_arp_val_str .= ", ";
          }
          $seguimiento_arp_val_str .= $Tmp_val_cmp;
       }
   }
   $remision_eps_val_str = "";
   if (!empty($this->remision_eps))
   {
       if (is_array($this->remision_eps))
       {
           $Tmp_array = $this->remision_eps;
       }
       else
       {
           $Tmp_array = explode(";", $this->remision_eps);
       }
       $remision_eps_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $remision_eps_val_str)
          {
             $remision_eps_val_str .= ", ";
          }
          $remision_eps_val_str .= $Tmp_val_cmp;
       }
   }
   $medias_antivarices_val_str = "";
   if (!empty($this->medias_antivarices))
   {
       if (is_array($this->medias_antivarices))
       {
           $Tmp_array = $this->medias_antivarices;
       }
       else
       {
           $Tmp_array = explode(";", $this->medias_antivarices);
       }
       $medias_antivarices_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $medias_antivarices_val_str)
          {
             $medias_antivarices_val_str .= ", ";
          }
          $medias_antivarices_val_str .= $Tmp_val_cmp;
       }
   }
   $gafas_formuladas_val_str = "";
   if (!empty($this->gafas_formuladas))
   {
       if (is_array($this->gafas_formuladas))
       {
           $Tmp_array = $this->gafas_formuladas;
       }
       else
       {
           $Tmp_array = explode(";", $this->gafas_formuladas);
       }
       $gafas_formuladas_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $gafas_formuladas_val_str)
          {
             $gafas_formuladas_val_str .= ", ";
          }
          $gafas_formuladas_val_str .= $Tmp_val_cmp;
       }
   }
   $correccion_visual_val_str = "";
   if (!empty($this->correccion_visual))
   {
       if (is_array($this->correccion_visual))
       {
           $Tmp_array = $this->correccion_visual;
       }
       else
       {
           $Tmp_array = explode(";", $this->correccion_visual);
       }
       $correccion_visual_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $correccion_visual_val_str)
          {
             $correccion_visual_val_str .= ", ";
          }
          $correccion_visual_val_str .= $Tmp_val_cmp;
       }
   }
   $visual_control_val_str = "";
   if (!empty($this->visual_control))
   {
       if (is_array($this->visual_control))
       {
           $Tmp_array = $this->visual_control;
       }
       else
       {
           $Tmp_array = explode(";", $this->visual_control);
       }
       $visual_control_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $visual_control_val_str)
          {
             $visual_control_val_str .= ", ";
          }
          $visual_control_val_str .= $Tmp_val_cmp;
       }
   }
   $audio_control_val_str = "";
   if (!empty($this->audio_control))
   {
       if (is_array($this->audio_control))
       {
           $Tmp_array = $this->audio_control;
       }
       else
       {
           $Tmp_array = explode(";", $this->audio_control);
       }
       $audio_control_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $audio_control_val_str)
          {
             $audio_control_val_str .= ", ";
          }
          $audio_control_val_str .= $Tmp_val_cmp;
       }
   }
   $espriometria_control_val_str = "";
   if (!empty($this->espriometria_control))
   {
       if (is_array($this->espriometria_control))
       {
           $Tmp_array = $this->espriometria_control;
       }
       else
       {
           $Tmp_array = explode(";", $this->espriometria_control);
       }
       $espriometria_control_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $espriometria_control_val_str)
          {
             $espriometria_control_val_str .= ", ";
          }
          $espriometria_control_val_str .= $Tmp_val_cmp;
       }
   }
   $especialista_val_str = "";
   if (!empty($this->especialista))
   {
       if (is_array($this->especialista))
       {
           $Tmp_array = $this->especialista;
       }
       else
       {
           $Tmp_array = explode(";", $this->especialista);
       }
       $especialista_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $especialista_val_str)
          {
             $especialista_val_str .= ", ";
          }
          $especialista_val_str .= $Tmp_val_cmp;
       }
   }
   $uso_epp_val_str = "";
   if (!empty($this->uso_epp))
   {
       if (is_array($this->uso_epp))
       {
           $Tmp_array = $this->uso_epp;
       }
       else
       {
           $Tmp_array = explode(";", $this->uso_epp);
       }
       $uso_epp_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $uso_epp_val_str)
          {
             $uso_epp_val_str .= ", ";
          }
          $uso_epp_val_str .= $Tmp_val_cmp;
       }
   }
   $sve_visual_val_str = "";
   if (!empty($this->sve_visual))
   {
       if (is_array($this->sve_visual))
       {
           $Tmp_array = $this->sve_visual;
       }
       else
       {
           $Tmp_array = explode(";", $this->sve_visual);
       }
       $sve_visual_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $sve_visual_val_str)
          {
             $sve_visual_val_str .= ", ";
          }
          $sve_visual_val_str .= $Tmp_val_cmp;
       }
   }
   $sve_cardio_val_str = "";
   if (!empty($this->sve_cardio))
   {
       if (is_array($this->sve_cardio))
       {
           $Tmp_array = $this->sve_cardio;
       }
       else
       {
           $Tmp_array = explode(";", $this->sve_cardio);
       }
       $sve_cardio_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $sve_cardio_val_str)
          {
             $sve_cardio_val_str .= ", ";
          }
          $sve_cardio_val_str .= $Tmp_val_cmp;
       }
   }
   $pausa_activa_val_str = "";
   if (!empty($this->pausa_activa))
   {
       if (is_array($this->pausa_activa))
       {
           $Tmp_array = $this->pausa_activa;
       }
       else
       {
           $Tmp_array = explode(";", $this->pausa_activa);
       }
       $pausa_activa_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $pausa_activa_val_str)
          {
             $pausa_activa_val_str .= ", ";
          }
          $pausa_activa_val_str .= $Tmp_val_cmp;
       }
   }
   $sve_osteo_val_str = "";
   if (!empty($this->sve_osteo))
   {
       if (is_array($this->sve_osteo))
       {
           $Tmp_array = $this->sve_osteo;
       }
       else
       {
           $Tmp_array = explode(";", $this->sve_osteo);
       }
       $sve_osteo_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $sve_osteo_val_str)
          {
             $sve_osteo_val_str .= ", ";
          }
          $sve_osteo_val_str .= $Tmp_val_cmp;
       }
   }
   $doble_auditiva_val_str = "";
   if (!empty($this->doble_auditiva))
   {
       if (is_array($this->doble_auditiva))
       {
           $Tmp_array = $this->doble_auditiva;
       }
       else
       {
           $Tmp_array = explode(";", $this->doble_auditiva);
       }
       $doble_auditiva_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $doble_auditiva_val_str)
          {
             $doble_auditiva_val_str .= ", ";
          }
          $doble_auditiva_val_str .= $Tmp_val_cmp;
       }
   }
   $peso_mayor_val_str = "";
   if (!empty($this->peso_mayor))
   {
       if (is_array($this->peso_mayor))
       {
           $Tmp_array = $this->peso_mayor;
       }
       else
       {
           $Tmp_array = explode(";", $this->peso_mayor);
       }
       $peso_mayor_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $peso_mayor_val_str)
          {
             $peso_mayor_val_str .= ", ";
          }
          $peso_mayor_val_str .= $Tmp_val_cmp;
       }
   }
   $capacitacion_val_str = "";
   if (!empty($this->capacitacion))
   {
       if (is_array($this->capacitacion))
       {
           $Tmp_array = $this->capacitacion;
       }
       else
       {
           $Tmp_array = explode(";", $this->capacitacion);
       }
       $capacitacion_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $capacitacion_val_str)
          {
             $capacitacion_val_str .= ", ";
          }
          $capacitacion_val_str .= $Tmp_val_cmp;
       }
   }
   $revision_puesto_val_str = "";
   if (!empty($this->revision_puesto))
   {
       if (is_array($this->revision_puesto))
       {
           $Tmp_array = $this->revision_puesto;
       }
       else
       {
           $Tmp_array = explode(";", $this->revision_puesto);
       }
       $revision_puesto_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $revision_puesto_val_str)
          {
             $revision_puesto_val_str .= ", ";
          }
          $revision_puesto_val_str .= $Tmp_val_cmp;
       }
   }
   $reubicacion_val_str = "";
   if (!empty($this->reubicacion))
   {
       if (is_array($this->reubicacion))
       {
           $Tmp_array = $this->reubicacion;
       }
       else
       {
           $Tmp_array = explode(";", $this->reubicacion);
       }
       $reubicacion_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $reubicacion_val_str)
          {
             $reubicacion_val_str .= ", ";
          }
          $reubicacion_val_str .= $Tmp_val_cmp;
       }
   }
   $sve_auditivo_val_str = "";
   if (!empty($this->sve_auditivo))
   {
       if (is_array($this->sve_auditivo))
       {
           $Tmp_array = $this->sve_auditivo;
       }
       else
       {
           $Tmp_array = explode(";", $this->sve_auditivo);
       }
       $sve_auditivo_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $sve_auditivo_val_str)
          {
             $sve_auditivo_val_str .= ", ";
          }
          $sve_auditivo_val_str .= $Tmp_val_cmp;
       }
   }
   $otros_val_str = "";
   if (!empty($this->otros))
   {
       if (is_array($this->otros))
       {
           $Tmp_array = $this->otros;
       }
       else
       {
           $Tmp_array = explode(";", $this->otros);
       }
       $otros_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $otros_val_str)
          {
             $otros_val_str .= ", ";
          }
          $otros_val_str .= $Tmp_val_cmp;
       }
   }
   $nm_comando = "SELECT id_concepto, concepto FROM gs_list_concepto ORDER BY id_concepto";

   $this->fecha_retiro = $old_value_fecha_retiro;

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
              $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_concepto_laboral_mob']['Lookup_concepto_medico'][] = $rs->fields[0];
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
   $concepto_medico_look = ""; 
   $todox = str_replace("?#?@?#?", "?#?@ ?#?", trim($nmgp_def_dados)) ; 
   $todo  = explode("?@?", $todox) ; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->concepto_medico_1))
          {
              foreach ($this->concepto_medico_1 as $tmp_concepto_medico)
              {
                  if (trim($tmp_concepto_medico) === trim($cadaselect[1])) { $concepto_medico_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->concepto_medico) === trim($cadaselect[1])) { $concepto_medico_look .= $cadaselect[0]; } 
          $x++; 
   }

?>
<input type="hidden" name="concepto_medico" value="<?php echo $this->form_encode_input($concepto_medico) . "\">" . $concepto_medico_look . ""; ?>
<?php } else { ?>
<?php
   $todo = $this->Form_lookup_concepto_medico();
   $x = 0 ; 
   $concepto_medico_look = ""; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->concepto_medico_1))
          {
              foreach ($this->concepto_medico_1 as $tmp_concepto_medico)
              {
                  if (trim($tmp_concepto_medico) === trim($cadaselect[1])) { $concepto_medico_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->concepto_medico) === trim($cadaselect[1])) { $concepto_medico_look .= $cadaselect[0]; } 
          $x++; 
   }
   $x = 0; 
   echo "<span id=\"id_read_on_concepto_medico\" class=\"css_concepto_medico_line\" style=\"" .  $sStyleReadLab_concepto_medico . "\">" . $this->form_format_readonly("concepto_medico", $this->form_encode_input($concepto_medico_look)) . "</span><span id=\"id_read_off_concepto_medico\" class=\"css_read_off_concepto_medico css_concepto_medico_line\" style=\"" . $sStyleReadInp_concepto_medico . "\">";
   echo "<div id=\"idAjaxRadio_concepto_medico\" class=\"css_concepto_medico_line\" style=\"display: inline-block\">\r\n";
   $y = 0 ; 
   echo "<table cellspacing=0 cellpadding=0 border=0>\r\n";
   echo " <tr>\r\n";
   while (!empty($todo[$x])) 
   {
          $cadaradio = explode("?#?", $todo[$x]) ; 
          if ($cadaradio[1] == "@ ") {$cadaradio[1]= trim($cadaradio[1]); } ; 
          if ($y == 1)
          {
              echo " </tr>\r\n";
              echo " <tr>\r\n";
              $y = 0;
          }
          echo "  <td class=\"scFormDataFontOdd css_concepto_medico_line\">\r\n";
          $tempOptionId = "id-opt-concepto_medico-" . $x;
          echo "    <input id=\"" . $tempOptionId . "\" type=radio name=\"concepto_medico\" value=\"$cadaradio[1]\" class=\"sc-ui-radio-concepto_medico sc-ui-radio-concepto_medico\"";
          if (trim($this->concepto_medico) === trim($cadaradio[1])) 
          { 
              echo " checked" ; 
          } 
          if (strtoupper($cadaradio[2]) == "S") 
          { 
              if (empty($this->concepto_medico)) 
              { 
                  echo " checked" ; 
              } 
          } 
          echo "  onClick=\"" . $sCheckInsert . "\" >" ; 
          echo "<label for=\"" . $tempOptionId . "\">" . $cadaradio[0] . "</label>";
          $x++ ; 
          $y++ ; 
          echo "  </font></td>\r\n";
   } 
   echo " </tr>\r\n";
   echo "</table>";
   echo "</div>\r\n";
   echo "</span>";
?> 
<?php  }?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_concepto_medico_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_concepto_medico_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['concepto_otro']))
    {
        $this->nm_new_label['concepto_otro'] = "Cual otro?";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $concepto_otro = $this->concepto_otro;
   $sStyleHidden_concepto_otro = '';
   if (isset($this->nmgp_cmp_hidden['concepto_otro']) && $this->nmgp_cmp_hidden['concepto_otro'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['concepto_otro']);
       $sStyleHidden_concepto_otro = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_concepto_otro = 'display: none;';
   $sStyleReadInp_concepto_otro = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['concepto_otro']) && $this->nmgp_cmp_readonly['concepto_otro'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['concepto_otro']);
       $sStyleReadLab_concepto_otro = '';
       $sStyleReadInp_concepto_otro = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['concepto_otro']) && $this->nmgp_cmp_hidden['concepto_otro'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="concepto_otro" value="<?php echo $this->form_encode_input($concepto_otro) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_concepto_otro_line" id="hidden_field_data_concepto_otro" style="<?php echo $sStyleHidden_concepto_otro; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_concepto_otro_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_concepto_otro_label" style=""><span id="id_label_concepto_otro"><?php echo $this->nm_new_label['concepto_otro']; ?></span></span><br>
<?php
$concepto_otro_val = str_replace('<br />', '__SC_BREAK_LINE__', nl2br($concepto_otro));

?>

<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["concepto_otro"]) &&  $this->nmgp_cmp_readonly["concepto_otro"] == "on") { 

 ?>
<input type="hidden" name="concepto_otro" value="<?php echo $this->form_encode_input($concepto_otro) . "\">" . $concepto_otro_val . ""; ?>
<?php } else { ?>
<span id="id_read_on_concepto_otro" class="sc-ui-readonly-concepto_otro css_concepto_otro_line" style="<?php echo $sStyleReadLab_concepto_otro; ?>"><?php echo $this->form_format_readonly("concepto_otro", $this->form_encode_input($concepto_otro_val)); ?></span><span id="id_read_off_concepto_otro" class="css_read_off_concepto_otro<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_concepto_otro; ?>">
 <textarea class="sc-js-input scFormObjectOdd css_concepto_otro_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="white-space: pre-wrap;" name="concepto_otro" id="id_sc_field_concepto_otro" rows="2" cols="50"
 alt="{datatype: 'text', maxLength: 32767, allowedChars: '<?php echo $this->allowedCharsCharset("") ?>', lettersCase: '', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" >
<?php echo $concepto_otro; ?>
</textarea>
</span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_concepto_otro_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_concepto_otro_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 






<?php $sStyleHidden_concepto_otro_dumb = ('' == $sStyleHidden_concepto_otro) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_concepto_otro_dumb" style="<?php echo $sStyleHidden_concepto_otro_dumb; ?>"></TD>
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
       <TD align="" valign="" class="scFormBlockFont">Concepto para Retiro</TD>
       
      </TR>
     </TABLE>
    </TD>




   </tr>
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['presunta_enfermedad']))
    {
        $this->nm_new_label['presunta_enfermedad'] = "Hay evidencia de presunta enfermedad laboral";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $presunta_enfermedad = $this->presunta_enfermedad;
   $sStyleHidden_presunta_enfermedad = '';
   if (isset($this->nmgp_cmp_hidden['presunta_enfermedad']) && $this->nmgp_cmp_hidden['presunta_enfermedad'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['presunta_enfermedad']);
       $sStyleHidden_presunta_enfermedad = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_presunta_enfermedad = 'display: none;';
   $sStyleReadInp_presunta_enfermedad = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['presunta_enfermedad']) && $this->nmgp_cmp_readonly['presunta_enfermedad'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['presunta_enfermedad']);
       $sStyleReadLab_presunta_enfermedad = '';
       $sStyleReadInp_presunta_enfermedad = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['presunta_enfermedad']) && $this->nmgp_cmp_hidden['presunta_enfermedad'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="presunta_enfermedad" value="<?php echo $this->form_encode_input($presunta_enfermedad) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_presunta_enfermedad_line" id="hidden_field_data_presunta_enfermedad" style="<?php echo $sStyleHidden_presunta_enfermedad; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_presunta_enfermedad_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_presunta_enfermedad_label" style=""><span id="id_label_presunta_enfermedad"><?php echo $this->nm_new_label['presunta_enfermedad']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["presunta_enfermedad"]) &&  $this->nmgp_cmp_readonly["presunta_enfermedad"] == "on") { 
 
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_concepto_laboral_mob']['Lookup_presunta_enfermedad']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_concepto_laboral_mob']['Lookup_presunta_enfermedad'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_concepto_laboral_mob']['Lookup_presunta_enfermedad']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_concepto_laboral_mob']['Lookup_presunta_enfermedad'] = array(); 
}
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_concepto_laboral_mob']['Lookup_presunta_enfermedad']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_concepto_laboral_mob']['Lookup_presunta_enfermedad'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_concepto_laboral_mob']['Lookup_presunta_enfermedad']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_concepto_laboral_mob']['Lookup_presunta_enfermedad'] = array(); 
    }

   $old_value_fecha_retiro = $this->fecha_retiro;
   $this->nm_tira_formatacao();
   $this->nm_converte_datas(false);


   $unformatted_value_fecha_retiro = $this->fecha_retiro;

   $dejar_fumar_val_str = "";
   if (!empty($this->dejar_fumar))
   {
       if (is_array($this->dejar_fumar))
       {
           $Tmp_array = $this->dejar_fumar;
       }
       else
       {
           $Tmp_array = explode(";", $this->dejar_fumar);
       }
       $dejar_fumar_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $dejar_fumar_val_str)
          {
             $dejar_fumar_val_str .= ", ";
          }
          $dejar_fumar_val_str .= $Tmp_val_cmp;
       }
   }
   $habitos_saludables_val_str = "";
   if (!empty($this->habitos_saludables))
   {
       if (is_array($this->habitos_saludables))
       {
           $Tmp_array = $this->habitos_saludables;
       }
       else
       {
           $Tmp_array = explode(";", $this->habitos_saludables);
       }
       $habitos_saludables_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $habitos_saludables_val_str)
          {
             $habitos_saludables_val_str .= ", ";
          }
          $habitos_saludables_val_str .= $Tmp_val_cmp;
       }
   }
   $fortaleci_muscular_val_str = "";
   if (!empty($this->fortaleci_muscular))
   {
       if (is_array($this->fortaleci_muscular))
       {
           $Tmp_array = $this->fortaleci_muscular;
       }
       else
       {
           $Tmp_array = explode(";", $this->fortaleci_muscular);
       }
       $fortaleci_muscular_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $fortaleci_muscular_val_str)
          {
             $fortaleci_muscular_val_str .= ", ";
          }
          $fortaleci_muscular_val_str .= $Tmp_val_cmp;
       }
   }
   $control_peso_val_str = "";
   if (!empty($this->control_peso))
   {
       if (is_array($this->control_peso))
       {
           $Tmp_array = $this->control_peso;
       }
       else
       {
           $Tmp_array = explode(";", $this->control_peso);
       }
       $control_peso_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $control_peso_val_str)
          {
             $control_peso_val_str .= ", ";
          }
          $control_peso_val_str .= $Tmp_val_cmp;
       }
   }
   $acti_fisica_val_str = "";
   if (!empty($this->acti_fisica))
   {
       if (is_array($this->acti_fisica))
       {
           $Tmp_array = $this->acti_fisica;
       }
       else
       {
           $Tmp_array = explode(";", $this->acti_fisica);
       }
       $acti_fisica_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $acti_fisica_val_str)
          {
             $acti_fisica_val_str .= ", ";
          }
          $acti_fisica_val_str .= $Tmp_val_cmp;
       }
   }
   $hacer_deporte_val_str = "";
   if (!empty($this->hacer_deporte))
   {
       if (is_array($this->hacer_deporte))
       {
           $Tmp_array = $this->hacer_deporte;
       }
       else
       {
           $Tmp_array = explode(";", $this->hacer_deporte);
       }
       $hacer_deporte_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $hacer_deporte_val_str)
          {
             $hacer_deporte_val_str .= ", ";
          }
          $hacer_deporte_val_str .= $Tmp_val_cmp;
       }
   }
   $dejar_alcohol_val_str = "";
   if (!empty($this->dejar_alcohol))
   {
       if (is_array($this->dejar_alcohol))
       {
           $Tmp_array = $this->dejar_alcohol;
       }
       else
       {
           $Tmp_array = explode(";", $this->dejar_alcohol);
       }
       $dejar_alcohol_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $dejar_alcohol_val_str)
          {
             $dejar_alcohol_val_str .= ", ";
          }
          $dejar_alcohol_val_str .= $Tmp_val_cmp;
       }
   }
   $dieta_val_str = "";
   if (!empty($this->dieta))
   {
       if (is_array($this->dieta))
       {
           $Tmp_array = $this->dieta;
       }
       else
       {
           $Tmp_array = explode(";", $this->dieta);
       }
       $dieta_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $dieta_val_str)
          {
             $dieta_val_str .= ", ";
          }
          $dieta_val_str .= $Tmp_val_cmp;
       }
   }
   $manejo_medico_val_str = "";
   if (!empty($this->manejo_medico))
   {
       if (is_array($this->manejo_medico))
       {
           $Tmp_array = $this->manejo_medico;
       }
       else
       {
           $Tmp_array = explode(";", $this->manejo_medico);
       }
       $manejo_medico_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $manejo_medico_val_str)
          {
             $manejo_medico_val_str .= ", ";
          }
          $manejo_medico_val_str .= $Tmp_val_cmp;
       }
   }
   $seguimiento_arp_val_str = "";
   if (!empty($this->seguimiento_arp))
   {
       if (is_array($this->seguimiento_arp))
       {
           $Tmp_array = $this->seguimiento_arp;
       }
       else
       {
           $Tmp_array = explode(";", $this->seguimiento_arp);
       }
       $seguimiento_arp_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $seguimiento_arp_val_str)
          {
             $seguimiento_arp_val_str .= ", ";
          }
          $seguimiento_arp_val_str .= $Tmp_val_cmp;
       }
   }
   $remision_eps_val_str = "";
   if (!empty($this->remision_eps))
   {
       if (is_array($this->remision_eps))
       {
           $Tmp_array = $this->remision_eps;
       }
       else
       {
           $Tmp_array = explode(";", $this->remision_eps);
       }
       $remision_eps_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $remision_eps_val_str)
          {
             $remision_eps_val_str .= ", ";
          }
          $remision_eps_val_str .= $Tmp_val_cmp;
       }
   }
   $medias_antivarices_val_str = "";
   if (!empty($this->medias_antivarices))
   {
       if (is_array($this->medias_antivarices))
       {
           $Tmp_array = $this->medias_antivarices;
       }
       else
       {
           $Tmp_array = explode(";", $this->medias_antivarices);
       }
       $medias_antivarices_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $medias_antivarices_val_str)
          {
             $medias_antivarices_val_str .= ", ";
          }
          $medias_antivarices_val_str .= $Tmp_val_cmp;
       }
   }
   $gafas_formuladas_val_str = "";
   if (!empty($this->gafas_formuladas))
   {
       if (is_array($this->gafas_formuladas))
       {
           $Tmp_array = $this->gafas_formuladas;
       }
       else
       {
           $Tmp_array = explode(";", $this->gafas_formuladas);
       }
       $gafas_formuladas_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $gafas_formuladas_val_str)
          {
             $gafas_formuladas_val_str .= ", ";
          }
          $gafas_formuladas_val_str .= $Tmp_val_cmp;
       }
   }
   $correccion_visual_val_str = "";
   if (!empty($this->correccion_visual))
   {
       if (is_array($this->correccion_visual))
       {
           $Tmp_array = $this->correccion_visual;
       }
       else
       {
           $Tmp_array = explode(";", $this->correccion_visual);
       }
       $correccion_visual_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $correccion_visual_val_str)
          {
             $correccion_visual_val_str .= ", ";
          }
          $correccion_visual_val_str .= $Tmp_val_cmp;
       }
   }
   $visual_control_val_str = "";
   if (!empty($this->visual_control))
   {
       if (is_array($this->visual_control))
       {
           $Tmp_array = $this->visual_control;
       }
       else
       {
           $Tmp_array = explode(";", $this->visual_control);
       }
       $visual_control_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $visual_control_val_str)
          {
             $visual_control_val_str .= ", ";
          }
          $visual_control_val_str .= $Tmp_val_cmp;
       }
   }
   $audio_control_val_str = "";
   if (!empty($this->audio_control))
   {
       if (is_array($this->audio_control))
       {
           $Tmp_array = $this->audio_control;
       }
       else
       {
           $Tmp_array = explode(";", $this->audio_control);
       }
       $audio_control_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $audio_control_val_str)
          {
             $audio_control_val_str .= ", ";
          }
          $audio_control_val_str .= $Tmp_val_cmp;
       }
   }
   $espriometria_control_val_str = "";
   if (!empty($this->espriometria_control))
   {
       if (is_array($this->espriometria_control))
       {
           $Tmp_array = $this->espriometria_control;
       }
       else
       {
           $Tmp_array = explode(";", $this->espriometria_control);
       }
       $espriometria_control_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $espriometria_control_val_str)
          {
             $espriometria_control_val_str .= ", ";
          }
          $espriometria_control_val_str .= $Tmp_val_cmp;
       }
   }
   $especialista_val_str = "";
   if (!empty($this->especialista))
   {
       if (is_array($this->especialista))
       {
           $Tmp_array = $this->especialista;
       }
       else
       {
           $Tmp_array = explode(";", $this->especialista);
       }
       $especialista_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $especialista_val_str)
          {
             $especialista_val_str .= ", ";
          }
          $especialista_val_str .= $Tmp_val_cmp;
       }
   }
   $uso_epp_val_str = "";
   if (!empty($this->uso_epp))
   {
       if (is_array($this->uso_epp))
       {
           $Tmp_array = $this->uso_epp;
       }
       else
       {
           $Tmp_array = explode(";", $this->uso_epp);
       }
       $uso_epp_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $uso_epp_val_str)
          {
             $uso_epp_val_str .= ", ";
          }
          $uso_epp_val_str .= $Tmp_val_cmp;
       }
   }
   $sve_visual_val_str = "";
   if (!empty($this->sve_visual))
   {
       if (is_array($this->sve_visual))
       {
           $Tmp_array = $this->sve_visual;
       }
       else
       {
           $Tmp_array = explode(";", $this->sve_visual);
       }
       $sve_visual_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $sve_visual_val_str)
          {
             $sve_visual_val_str .= ", ";
          }
          $sve_visual_val_str .= $Tmp_val_cmp;
       }
   }
   $sve_cardio_val_str = "";
   if (!empty($this->sve_cardio))
   {
       if (is_array($this->sve_cardio))
       {
           $Tmp_array = $this->sve_cardio;
       }
       else
       {
           $Tmp_array = explode(";", $this->sve_cardio);
       }
       $sve_cardio_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $sve_cardio_val_str)
          {
             $sve_cardio_val_str .= ", ";
          }
          $sve_cardio_val_str .= $Tmp_val_cmp;
       }
   }
   $pausa_activa_val_str = "";
   if (!empty($this->pausa_activa))
   {
       if (is_array($this->pausa_activa))
       {
           $Tmp_array = $this->pausa_activa;
       }
       else
       {
           $Tmp_array = explode(";", $this->pausa_activa);
       }
       $pausa_activa_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $pausa_activa_val_str)
          {
             $pausa_activa_val_str .= ", ";
          }
          $pausa_activa_val_str .= $Tmp_val_cmp;
       }
   }
   $sve_osteo_val_str = "";
   if (!empty($this->sve_osteo))
   {
       if (is_array($this->sve_osteo))
       {
           $Tmp_array = $this->sve_osteo;
       }
       else
       {
           $Tmp_array = explode(";", $this->sve_osteo);
       }
       $sve_osteo_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $sve_osteo_val_str)
          {
             $sve_osteo_val_str .= ", ";
          }
          $sve_osteo_val_str .= $Tmp_val_cmp;
       }
   }
   $doble_auditiva_val_str = "";
   if (!empty($this->doble_auditiva))
   {
       if (is_array($this->doble_auditiva))
       {
           $Tmp_array = $this->doble_auditiva;
       }
       else
       {
           $Tmp_array = explode(";", $this->doble_auditiva);
       }
       $doble_auditiva_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $doble_auditiva_val_str)
          {
             $doble_auditiva_val_str .= ", ";
          }
          $doble_auditiva_val_str .= $Tmp_val_cmp;
       }
   }
   $peso_mayor_val_str = "";
   if (!empty($this->peso_mayor))
   {
       if (is_array($this->peso_mayor))
       {
           $Tmp_array = $this->peso_mayor;
       }
       else
       {
           $Tmp_array = explode(";", $this->peso_mayor);
       }
       $peso_mayor_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $peso_mayor_val_str)
          {
             $peso_mayor_val_str .= ", ";
          }
          $peso_mayor_val_str .= $Tmp_val_cmp;
       }
   }
   $capacitacion_val_str = "";
   if (!empty($this->capacitacion))
   {
       if (is_array($this->capacitacion))
       {
           $Tmp_array = $this->capacitacion;
       }
       else
       {
           $Tmp_array = explode(";", $this->capacitacion);
       }
       $capacitacion_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $capacitacion_val_str)
          {
             $capacitacion_val_str .= ", ";
          }
          $capacitacion_val_str .= $Tmp_val_cmp;
       }
   }
   $revision_puesto_val_str = "";
   if (!empty($this->revision_puesto))
   {
       if (is_array($this->revision_puesto))
       {
           $Tmp_array = $this->revision_puesto;
       }
       else
       {
           $Tmp_array = explode(";", $this->revision_puesto);
       }
       $revision_puesto_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $revision_puesto_val_str)
          {
             $revision_puesto_val_str .= ", ";
          }
          $revision_puesto_val_str .= $Tmp_val_cmp;
       }
   }
   $reubicacion_val_str = "";
   if (!empty($this->reubicacion))
   {
       if (is_array($this->reubicacion))
       {
           $Tmp_array = $this->reubicacion;
       }
       else
       {
           $Tmp_array = explode(";", $this->reubicacion);
       }
       $reubicacion_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $reubicacion_val_str)
          {
             $reubicacion_val_str .= ", ";
          }
          $reubicacion_val_str .= $Tmp_val_cmp;
       }
   }
   $sve_auditivo_val_str = "";
   if (!empty($this->sve_auditivo))
   {
       if (is_array($this->sve_auditivo))
       {
           $Tmp_array = $this->sve_auditivo;
       }
       else
       {
           $Tmp_array = explode(";", $this->sve_auditivo);
       }
       $sve_auditivo_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $sve_auditivo_val_str)
          {
             $sve_auditivo_val_str .= ", ";
          }
          $sve_auditivo_val_str .= $Tmp_val_cmp;
       }
   }
   $otros_val_str = "";
   if (!empty($this->otros))
   {
       if (is_array($this->otros))
       {
           $Tmp_array = $this->otros;
       }
       else
       {
           $Tmp_array = explode(";", $this->otros);
       }
       $otros_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $otros_val_str)
          {
             $otros_val_str .= ", ";
          }
          $otros_val_str .= $Tmp_val_cmp;
       }
   }
   $nm_comando = "SELECT id_sino, seleccion  FROM gs_list_sino  ORDER BY id_sino";

   $this->fecha_retiro = $old_value_fecha_retiro;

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
              $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_concepto_laboral_mob']['Lookup_presunta_enfermedad'][] = $rs->fields[0];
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
   $presunta_enfermedad_look = ""; 
   $todox = str_replace("?#?@?#?", "?#?@ ?#?", trim($nmgp_def_dados)) ; 
   $todo  = explode("?@?", $todox) ; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->presunta_enfermedad_1))
          {
              foreach ($this->presunta_enfermedad_1 as $tmp_presunta_enfermedad)
              {
                  if (trim($tmp_presunta_enfermedad) === trim($cadaselect[1])) { $presunta_enfermedad_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->presunta_enfermedad) === trim($cadaselect[1])) { $presunta_enfermedad_look .= $cadaselect[0]; } 
          $x++; 
   }

?>
<input type="hidden" name="presunta_enfermedad" value="<?php echo $this->form_encode_input($presunta_enfermedad) . "\">" . $presunta_enfermedad_look . ""; ?>
<?php } else { ?>
<?php
   $todo = $this->Form_lookup_presunta_enfermedad();
   $x = 0 ; 
   $presunta_enfermedad_look = ""; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->presunta_enfermedad_1))
          {
              foreach ($this->presunta_enfermedad_1 as $tmp_presunta_enfermedad)
              {
                  if (trim($tmp_presunta_enfermedad) === trim($cadaselect[1])) { $presunta_enfermedad_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->presunta_enfermedad) === trim($cadaselect[1])) { $presunta_enfermedad_look .= $cadaselect[0]; } 
          $x++; 
   }
   $x = 0; 
   echo "<span id=\"id_read_on_presunta_enfermedad\" class=\"css_presunta_enfermedad_line\" style=\"" .  $sStyleReadLab_presunta_enfermedad . "\">" . $this->form_format_readonly("presunta_enfermedad", $this->form_encode_input($presunta_enfermedad_look)) . "</span><span id=\"id_read_off_presunta_enfermedad\" class=\"css_read_off_presunta_enfermedad css_presunta_enfermedad_line\" style=\"" . $sStyleReadInp_presunta_enfermedad . "\">";
   echo "<div id=\"idAjaxRadio_presunta_enfermedad\" class=\"css_presunta_enfermedad_line\" style=\"display: inline-block\">\r\n";
   $y = 0 ; 
   echo "<table cellspacing=0 cellpadding=0 border=0>\r\n";
   echo " <tr>\r\n";
   while (!empty($todo[$x])) 
   {
          $cadaradio = explode("?#?", $todo[$x]) ; 
          if ($cadaradio[1] == "@ ") {$cadaradio[1]= trim($cadaradio[1]); } ; 
          if ($y == 3)
          {
              echo " </tr>\r\n";
              echo " <tr>\r\n";
              $y = 0;
          }
          echo "  <td class=\"scFormDataFontOdd css_presunta_enfermedad_line\">\r\n";
          $tempOptionId = "id-opt-presunta_enfermedad-" . $x;
          echo "    <input id=\"" . $tempOptionId . "\" type=radio name=\"presunta_enfermedad\" value=\"$cadaradio[1]\" class=\"sc-ui-radio-presunta_enfermedad sc-ui-radio-presunta_enfermedad\"";
          if (trim($this->presunta_enfermedad) === trim($cadaradio[1])) 
          { 
              echo " checked" ; 
          } 
          if (strtoupper($cadaradio[2]) == "S") 
          { 
              if (empty($this->presunta_enfermedad)) 
              { 
                  echo " checked" ; 
              } 
          } 
          echo "  onClick=\"" . $sCheckInsert . "\" >" ; 
          echo "<label for=\"" . $tempOptionId . "\">" . $cadaradio[0] . "</label>";
          $x++ ; 
          $y++ ; 
          echo "  </font></td>\r\n";
   } 
   echo " </tr>\r\n";
   echo "</table>";
   echo "</div>\r\n";
   echo "</span>";
?> 
<?php  }?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_presunta_enfermedad_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_presunta_enfermedad_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['obs_presunta']))
    {
        $this->nm_new_label['obs_presunta'] = "";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $obs_presunta = $this->obs_presunta;
   $sStyleHidden_obs_presunta = '';
   if (isset($this->nmgp_cmp_hidden['obs_presunta']) && $this->nmgp_cmp_hidden['obs_presunta'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['obs_presunta']);
       $sStyleHidden_obs_presunta = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_obs_presunta = 'display: none;';
   $sStyleReadInp_obs_presunta = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['obs_presunta']) && $this->nmgp_cmp_readonly['obs_presunta'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['obs_presunta']);
       $sStyleReadLab_obs_presunta = '';
       $sStyleReadInp_obs_presunta = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['obs_presunta']) && $this->nmgp_cmp_hidden['obs_presunta'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="obs_presunta" value="<?php echo $this->form_encode_input($obs_presunta) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_obs_presunta_line" id="hidden_field_data_obs_presunta" style="<?php echo $sStyleHidden_obs_presunta; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_obs_presunta_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_obs_presunta_label" style=""><span id="id_label_obs_presunta"><?php echo $this->nm_new_label['obs_presunta']; ?></span></span><br>
<?php
$obs_presunta_val = str_replace('<br />', '__SC_BREAK_LINE__', nl2br($obs_presunta));

?>

<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["obs_presunta"]) &&  $this->nmgp_cmp_readonly["obs_presunta"] == "on") { 

 ?>
<input type="hidden" name="obs_presunta" value="<?php echo $this->form_encode_input($obs_presunta) . "\">" . $obs_presunta_val . ""; ?>
<?php } else { ?>
<span id="id_read_on_obs_presunta" class="sc-ui-readonly-obs_presunta css_obs_presunta_line" style="<?php echo $sStyleReadLab_obs_presunta; ?>"><?php echo $this->form_format_readonly("obs_presunta", $this->form_encode_input($obs_presunta_val)); ?></span><span id="id_read_off_obs_presunta" class="css_read_off_obs_presunta<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_obs_presunta; ?>">
 <textarea class="sc-js-input scFormObjectOdd css_obs_presunta_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="white-space: pre-wrap;" name="obs_presunta" id="id_sc_field_obs_presunta" rows="2" cols="50"
 alt="{datatype: 'text', maxLength: 32767, allowedChars: '<?php echo $this->allowedCharsCharset("") ?>', lettersCase: '', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" >
<?php echo $obs_presunta; ?>
</textarea>
</span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_obs_presunta_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_obs_presunta_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['secuelas_accidente']))
    {
        $this->nm_new_label['secuelas_accidente'] = "Presenta secuelas por presunto accidente laboral";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $secuelas_accidente = $this->secuelas_accidente;
   $sStyleHidden_secuelas_accidente = '';
   if (isset($this->nmgp_cmp_hidden['secuelas_accidente']) && $this->nmgp_cmp_hidden['secuelas_accidente'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['secuelas_accidente']);
       $sStyleHidden_secuelas_accidente = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_secuelas_accidente = 'display: none;';
   $sStyleReadInp_secuelas_accidente = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['secuelas_accidente']) && $this->nmgp_cmp_readonly['secuelas_accidente'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['secuelas_accidente']);
       $sStyleReadLab_secuelas_accidente = '';
       $sStyleReadInp_secuelas_accidente = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['secuelas_accidente']) && $this->nmgp_cmp_hidden['secuelas_accidente'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="secuelas_accidente" value="<?php echo $this->form_encode_input($secuelas_accidente) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_secuelas_accidente_line" id="hidden_field_data_secuelas_accidente" style="<?php echo $sStyleHidden_secuelas_accidente; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_secuelas_accidente_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_secuelas_accidente_label" style=""><span id="id_label_secuelas_accidente"><?php echo $this->nm_new_label['secuelas_accidente']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["secuelas_accidente"]) &&  $this->nmgp_cmp_readonly["secuelas_accidente"] == "on") { 
 
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_concepto_laboral_mob']['Lookup_secuelas_accidente']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_concepto_laboral_mob']['Lookup_secuelas_accidente'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_concepto_laboral_mob']['Lookup_secuelas_accidente']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_concepto_laboral_mob']['Lookup_secuelas_accidente'] = array(); 
}
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_concepto_laboral_mob']['Lookup_secuelas_accidente']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_concepto_laboral_mob']['Lookup_secuelas_accidente'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_concepto_laboral_mob']['Lookup_secuelas_accidente']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_concepto_laboral_mob']['Lookup_secuelas_accidente'] = array(); 
    }

   $old_value_fecha_retiro = $this->fecha_retiro;
   $this->nm_tira_formatacao();
   $this->nm_converte_datas(false);


   $unformatted_value_fecha_retiro = $this->fecha_retiro;

   $dejar_fumar_val_str = "";
   if (!empty($this->dejar_fumar))
   {
       if (is_array($this->dejar_fumar))
       {
           $Tmp_array = $this->dejar_fumar;
       }
       else
       {
           $Tmp_array = explode(";", $this->dejar_fumar);
       }
       $dejar_fumar_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $dejar_fumar_val_str)
          {
             $dejar_fumar_val_str .= ", ";
          }
          $dejar_fumar_val_str .= $Tmp_val_cmp;
       }
   }
   $habitos_saludables_val_str = "";
   if (!empty($this->habitos_saludables))
   {
       if (is_array($this->habitos_saludables))
       {
           $Tmp_array = $this->habitos_saludables;
       }
       else
       {
           $Tmp_array = explode(";", $this->habitos_saludables);
       }
       $habitos_saludables_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $habitos_saludables_val_str)
          {
             $habitos_saludables_val_str .= ", ";
          }
          $habitos_saludables_val_str .= $Tmp_val_cmp;
       }
   }
   $fortaleci_muscular_val_str = "";
   if (!empty($this->fortaleci_muscular))
   {
       if (is_array($this->fortaleci_muscular))
       {
           $Tmp_array = $this->fortaleci_muscular;
       }
       else
       {
           $Tmp_array = explode(";", $this->fortaleci_muscular);
       }
       $fortaleci_muscular_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $fortaleci_muscular_val_str)
          {
             $fortaleci_muscular_val_str .= ", ";
          }
          $fortaleci_muscular_val_str .= $Tmp_val_cmp;
       }
   }
   $control_peso_val_str = "";
   if (!empty($this->control_peso))
   {
       if (is_array($this->control_peso))
       {
           $Tmp_array = $this->control_peso;
       }
       else
       {
           $Tmp_array = explode(";", $this->control_peso);
       }
       $control_peso_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $control_peso_val_str)
          {
             $control_peso_val_str .= ", ";
          }
          $control_peso_val_str .= $Tmp_val_cmp;
       }
   }
   $acti_fisica_val_str = "";
   if (!empty($this->acti_fisica))
   {
       if (is_array($this->acti_fisica))
       {
           $Tmp_array = $this->acti_fisica;
       }
       else
       {
           $Tmp_array = explode(";", $this->acti_fisica);
       }
       $acti_fisica_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $acti_fisica_val_str)
          {
             $acti_fisica_val_str .= ", ";
          }
          $acti_fisica_val_str .= $Tmp_val_cmp;
       }
   }
   $hacer_deporte_val_str = "";
   if (!empty($this->hacer_deporte))
   {
       if (is_array($this->hacer_deporte))
       {
           $Tmp_array = $this->hacer_deporte;
       }
       else
       {
           $Tmp_array = explode(";", $this->hacer_deporte);
       }
       $hacer_deporte_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $hacer_deporte_val_str)
          {
             $hacer_deporte_val_str .= ", ";
          }
          $hacer_deporte_val_str .= $Tmp_val_cmp;
       }
   }
   $dejar_alcohol_val_str = "";
   if (!empty($this->dejar_alcohol))
   {
       if (is_array($this->dejar_alcohol))
       {
           $Tmp_array = $this->dejar_alcohol;
       }
       else
       {
           $Tmp_array = explode(";", $this->dejar_alcohol);
       }
       $dejar_alcohol_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $dejar_alcohol_val_str)
          {
             $dejar_alcohol_val_str .= ", ";
          }
          $dejar_alcohol_val_str .= $Tmp_val_cmp;
       }
   }
   $dieta_val_str = "";
   if (!empty($this->dieta))
   {
       if (is_array($this->dieta))
       {
           $Tmp_array = $this->dieta;
       }
       else
       {
           $Tmp_array = explode(";", $this->dieta);
       }
       $dieta_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $dieta_val_str)
          {
             $dieta_val_str .= ", ";
          }
          $dieta_val_str .= $Tmp_val_cmp;
       }
   }
   $manejo_medico_val_str = "";
   if (!empty($this->manejo_medico))
   {
       if (is_array($this->manejo_medico))
       {
           $Tmp_array = $this->manejo_medico;
       }
       else
       {
           $Tmp_array = explode(";", $this->manejo_medico);
       }
       $manejo_medico_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $manejo_medico_val_str)
          {
             $manejo_medico_val_str .= ", ";
          }
          $manejo_medico_val_str .= $Tmp_val_cmp;
       }
   }
   $seguimiento_arp_val_str = "";
   if (!empty($this->seguimiento_arp))
   {
       if (is_array($this->seguimiento_arp))
       {
           $Tmp_array = $this->seguimiento_arp;
       }
       else
       {
           $Tmp_array = explode(";", $this->seguimiento_arp);
       }
       $seguimiento_arp_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $seguimiento_arp_val_str)
          {
             $seguimiento_arp_val_str .= ", ";
          }
          $seguimiento_arp_val_str .= $Tmp_val_cmp;
       }
   }
   $remision_eps_val_str = "";
   if (!empty($this->remision_eps))
   {
       if (is_array($this->remision_eps))
       {
           $Tmp_array = $this->remision_eps;
       }
       else
       {
           $Tmp_array = explode(";", $this->remision_eps);
       }
       $remision_eps_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $remision_eps_val_str)
          {
             $remision_eps_val_str .= ", ";
          }
          $remision_eps_val_str .= $Tmp_val_cmp;
       }
   }
   $medias_antivarices_val_str = "";
   if (!empty($this->medias_antivarices))
   {
       if (is_array($this->medias_antivarices))
       {
           $Tmp_array = $this->medias_antivarices;
       }
       else
       {
           $Tmp_array = explode(";", $this->medias_antivarices);
       }
       $medias_antivarices_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $medias_antivarices_val_str)
          {
             $medias_antivarices_val_str .= ", ";
          }
          $medias_antivarices_val_str .= $Tmp_val_cmp;
       }
   }
   $gafas_formuladas_val_str = "";
   if (!empty($this->gafas_formuladas))
   {
       if (is_array($this->gafas_formuladas))
       {
           $Tmp_array = $this->gafas_formuladas;
       }
       else
       {
           $Tmp_array = explode(";", $this->gafas_formuladas);
       }
       $gafas_formuladas_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $gafas_formuladas_val_str)
          {
             $gafas_formuladas_val_str .= ", ";
          }
          $gafas_formuladas_val_str .= $Tmp_val_cmp;
       }
   }
   $correccion_visual_val_str = "";
   if (!empty($this->correccion_visual))
   {
       if (is_array($this->correccion_visual))
       {
           $Tmp_array = $this->correccion_visual;
       }
       else
       {
           $Tmp_array = explode(";", $this->correccion_visual);
       }
       $correccion_visual_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $correccion_visual_val_str)
          {
             $correccion_visual_val_str .= ", ";
          }
          $correccion_visual_val_str .= $Tmp_val_cmp;
       }
   }
   $visual_control_val_str = "";
   if (!empty($this->visual_control))
   {
       if (is_array($this->visual_control))
       {
           $Tmp_array = $this->visual_control;
       }
       else
       {
           $Tmp_array = explode(";", $this->visual_control);
       }
       $visual_control_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $visual_control_val_str)
          {
             $visual_control_val_str .= ", ";
          }
          $visual_control_val_str .= $Tmp_val_cmp;
       }
   }
   $audio_control_val_str = "";
   if (!empty($this->audio_control))
   {
       if (is_array($this->audio_control))
       {
           $Tmp_array = $this->audio_control;
       }
       else
       {
           $Tmp_array = explode(";", $this->audio_control);
       }
       $audio_control_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $audio_control_val_str)
          {
             $audio_control_val_str .= ", ";
          }
          $audio_control_val_str .= $Tmp_val_cmp;
       }
   }
   $espriometria_control_val_str = "";
   if (!empty($this->espriometria_control))
   {
       if (is_array($this->espriometria_control))
       {
           $Tmp_array = $this->espriometria_control;
       }
       else
       {
           $Tmp_array = explode(";", $this->espriometria_control);
       }
       $espriometria_control_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $espriometria_control_val_str)
          {
             $espriometria_control_val_str .= ", ";
          }
          $espriometria_control_val_str .= $Tmp_val_cmp;
       }
   }
   $especialista_val_str = "";
   if (!empty($this->especialista))
   {
       if (is_array($this->especialista))
       {
           $Tmp_array = $this->especialista;
       }
       else
       {
           $Tmp_array = explode(";", $this->especialista);
       }
       $especialista_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $especialista_val_str)
          {
             $especialista_val_str .= ", ";
          }
          $especialista_val_str .= $Tmp_val_cmp;
       }
   }
   $uso_epp_val_str = "";
   if (!empty($this->uso_epp))
   {
       if (is_array($this->uso_epp))
       {
           $Tmp_array = $this->uso_epp;
       }
       else
       {
           $Tmp_array = explode(";", $this->uso_epp);
       }
       $uso_epp_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $uso_epp_val_str)
          {
             $uso_epp_val_str .= ", ";
          }
          $uso_epp_val_str .= $Tmp_val_cmp;
       }
   }
   $sve_visual_val_str = "";
   if (!empty($this->sve_visual))
   {
       if (is_array($this->sve_visual))
       {
           $Tmp_array = $this->sve_visual;
       }
       else
       {
           $Tmp_array = explode(";", $this->sve_visual);
       }
       $sve_visual_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $sve_visual_val_str)
          {
             $sve_visual_val_str .= ", ";
          }
          $sve_visual_val_str .= $Tmp_val_cmp;
       }
   }
   $sve_cardio_val_str = "";
   if (!empty($this->sve_cardio))
   {
       if (is_array($this->sve_cardio))
       {
           $Tmp_array = $this->sve_cardio;
       }
       else
       {
           $Tmp_array = explode(";", $this->sve_cardio);
       }
       $sve_cardio_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $sve_cardio_val_str)
          {
             $sve_cardio_val_str .= ", ";
          }
          $sve_cardio_val_str .= $Tmp_val_cmp;
       }
   }
   $pausa_activa_val_str = "";
   if (!empty($this->pausa_activa))
   {
       if (is_array($this->pausa_activa))
       {
           $Tmp_array = $this->pausa_activa;
       }
       else
       {
           $Tmp_array = explode(";", $this->pausa_activa);
       }
       $pausa_activa_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $pausa_activa_val_str)
          {
             $pausa_activa_val_str .= ", ";
          }
          $pausa_activa_val_str .= $Tmp_val_cmp;
       }
   }
   $sve_osteo_val_str = "";
   if (!empty($this->sve_osteo))
   {
       if (is_array($this->sve_osteo))
       {
           $Tmp_array = $this->sve_osteo;
       }
       else
       {
           $Tmp_array = explode(";", $this->sve_osteo);
       }
       $sve_osteo_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $sve_osteo_val_str)
          {
             $sve_osteo_val_str .= ", ";
          }
          $sve_osteo_val_str .= $Tmp_val_cmp;
       }
   }
   $doble_auditiva_val_str = "";
   if (!empty($this->doble_auditiva))
   {
       if (is_array($this->doble_auditiva))
       {
           $Tmp_array = $this->doble_auditiva;
       }
       else
       {
           $Tmp_array = explode(";", $this->doble_auditiva);
       }
       $doble_auditiva_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $doble_auditiva_val_str)
          {
             $doble_auditiva_val_str .= ", ";
          }
          $doble_auditiva_val_str .= $Tmp_val_cmp;
       }
   }
   $peso_mayor_val_str = "";
   if (!empty($this->peso_mayor))
   {
       if (is_array($this->peso_mayor))
       {
           $Tmp_array = $this->peso_mayor;
       }
       else
       {
           $Tmp_array = explode(";", $this->peso_mayor);
       }
       $peso_mayor_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $peso_mayor_val_str)
          {
             $peso_mayor_val_str .= ", ";
          }
          $peso_mayor_val_str .= $Tmp_val_cmp;
       }
   }
   $capacitacion_val_str = "";
   if (!empty($this->capacitacion))
   {
       if (is_array($this->capacitacion))
       {
           $Tmp_array = $this->capacitacion;
       }
       else
       {
           $Tmp_array = explode(";", $this->capacitacion);
       }
       $capacitacion_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $capacitacion_val_str)
          {
             $capacitacion_val_str .= ", ";
          }
          $capacitacion_val_str .= $Tmp_val_cmp;
       }
   }
   $revision_puesto_val_str = "";
   if (!empty($this->revision_puesto))
   {
       if (is_array($this->revision_puesto))
       {
           $Tmp_array = $this->revision_puesto;
       }
       else
       {
           $Tmp_array = explode(";", $this->revision_puesto);
       }
       $revision_puesto_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $revision_puesto_val_str)
          {
             $revision_puesto_val_str .= ", ";
          }
          $revision_puesto_val_str .= $Tmp_val_cmp;
       }
   }
   $reubicacion_val_str = "";
   if (!empty($this->reubicacion))
   {
       if (is_array($this->reubicacion))
       {
           $Tmp_array = $this->reubicacion;
       }
       else
       {
           $Tmp_array = explode(";", $this->reubicacion);
       }
       $reubicacion_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $reubicacion_val_str)
          {
             $reubicacion_val_str .= ", ";
          }
          $reubicacion_val_str .= $Tmp_val_cmp;
       }
   }
   $sve_auditivo_val_str = "";
   if (!empty($this->sve_auditivo))
   {
       if (is_array($this->sve_auditivo))
       {
           $Tmp_array = $this->sve_auditivo;
       }
       else
       {
           $Tmp_array = explode(";", $this->sve_auditivo);
       }
       $sve_auditivo_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $sve_auditivo_val_str)
          {
             $sve_auditivo_val_str .= ", ";
          }
          $sve_auditivo_val_str .= $Tmp_val_cmp;
       }
   }
   $otros_val_str = "";
   if (!empty($this->otros))
   {
       if (is_array($this->otros))
       {
           $Tmp_array = $this->otros;
       }
       else
       {
           $Tmp_array = explode(";", $this->otros);
       }
       $otros_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $otros_val_str)
          {
             $otros_val_str .= ", ";
          }
          $otros_val_str .= $Tmp_val_cmp;
       }
   }
   $nm_comando = "SELECT id_sino, seleccion  FROM gs_list_sino  ORDER BY id_sino";

   $this->fecha_retiro = $old_value_fecha_retiro;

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
              $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_concepto_laboral_mob']['Lookup_secuelas_accidente'][] = $rs->fields[0];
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
   $secuelas_accidente_look = ""; 
   $todox = str_replace("?#?@?#?", "?#?@ ?#?", trim($nmgp_def_dados)) ; 
   $todo  = explode("?@?", $todox) ; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->secuelas_accidente_1))
          {
              foreach ($this->secuelas_accidente_1 as $tmp_secuelas_accidente)
              {
                  if (trim($tmp_secuelas_accidente) === trim($cadaselect[1])) { $secuelas_accidente_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->secuelas_accidente) === trim($cadaselect[1])) { $secuelas_accidente_look .= $cadaselect[0]; } 
          $x++; 
   }

?>
<input type="hidden" name="secuelas_accidente" value="<?php echo $this->form_encode_input($secuelas_accidente) . "\">" . $secuelas_accidente_look . ""; ?>
<?php } else { ?>
<?php
   $todo = $this->Form_lookup_secuelas_accidente();
   $x = 0 ; 
   $secuelas_accidente_look = ""; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->secuelas_accidente_1))
          {
              foreach ($this->secuelas_accidente_1 as $tmp_secuelas_accidente)
              {
                  if (trim($tmp_secuelas_accidente) === trim($cadaselect[1])) { $secuelas_accidente_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->secuelas_accidente) === trim($cadaselect[1])) { $secuelas_accidente_look .= $cadaselect[0]; } 
          $x++; 
   }
   $x = 0; 
   echo "<span id=\"id_read_on_secuelas_accidente\" class=\"css_secuelas_accidente_line\" style=\"" .  $sStyleReadLab_secuelas_accidente . "\">" . $this->form_format_readonly("secuelas_accidente", $this->form_encode_input($secuelas_accidente_look)) . "</span><span id=\"id_read_off_secuelas_accidente\" class=\"css_read_off_secuelas_accidente css_secuelas_accidente_line\" style=\"" . $sStyleReadInp_secuelas_accidente . "\">";
   echo "<div id=\"idAjaxRadio_secuelas_accidente\" class=\"css_secuelas_accidente_line\" style=\"display: inline-block\">\r\n";
   $y = 0 ; 
   echo "<table cellspacing=0 cellpadding=0 border=0>\r\n";
   echo " <tr>\r\n";
   while (!empty($todo[$x])) 
   {
          $cadaradio = explode("?#?", $todo[$x]) ; 
          if ($cadaradio[1] == "@ ") {$cadaradio[1]= trim($cadaradio[1]); } ; 
          if ($y == 3)
          {
              echo " </tr>\r\n";
              echo " <tr>\r\n";
              $y = 0;
          }
          echo "  <td class=\"scFormDataFontOdd css_secuelas_accidente_line\">\r\n";
          $tempOptionId = "id-opt-secuelas_accidente-" . $x;
          echo "    <input id=\"" . $tempOptionId . "\" type=radio name=\"secuelas_accidente\" value=\"$cadaradio[1]\" class=\"sc-ui-radio-secuelas_accidente sc-ui-radio-secuelas_accidente\"";
          if (trim($this->secuelas_accidente) === trim($cadaradio[1])) 
          { 
              echo " checked" ; 
          } 
          if (strtoupper($cadaradio[2]) == "S") 
          { 
              if (empty($this->secuelas_accidente)) 
              { 
                  echo " checked" ; 
              } 
          } 
          echo "  onClick=\"" . $sCheckInsert . "\" >" ; 
          echo "<label for=\"" . $tempOptionId . "\">" . $cadaradio[0] . "</label>";
          $x++ ; 
          $y++ ; 
          echo "  </font></td>\r\n";
   } 
   echo " </tr>\r\n";
   echo "</table>";
   echo "</div>\r\n";
   echo "</span>";
?> 
<?php  }?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_secuelas_accidente_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_secuelas_accidente_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['obs_secuelas']))
    {
        $this->nm_new_label['obs_secuelas'] = "";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $obs_secuelas = $this->obs_secuelas;
   $sStyleHidden_obs_secuelas = '';
   if (isset($this->nmgp_cmp_hidden['obs_secuelas']) && $this->nmgp_cmp_hidden['obs_secuelas'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['obs_secuelas']);
       $sStyleHidden_obs_secuelas = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_obs_secuelas = 'display: none;';
   $sStyleReadInp_obs_secuelas = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['obs_secuelas']) && $this->nmgp_cmp_readonly['obs_secuelas'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['obs_secuelas']);
       $sStyleReadLab_obs_secuelas = '';
       $sStyleReadInp_obs_secuelas = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['obs_secuelas']) && $this->nmgp_cmp_hidden['obs_secuelas'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="obs_secuelas" value="<?php echo $this->form_encode_input($obs_secuelas) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_obs_secuelas_line" id="hidden_field_data_obs_secuelas" style="<?php echo $sStyleHidden_obs_secuelas; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_obs_secuelas_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_obs_secuelas_label" style=""><span id="id_label_obs_secuelas"><?php echo $this->nm_new_label['obs_secuelas']; ?></span></span><br>
<?php
$obs_secuelas_val = str_replace('<br />', '__SC_BREAK_LINE__', nl2br($obs_secuelas));

?>

<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["obs_secuelas"]) &&  $this->nmgp_cmp_readonly["obs_secuelas"] == "on") { 

 ?>
<input type="hidden" name="obs_secuelas" value="<?php echo $this->form_encode_input($obs_secuelas) . "\">" . $obs_secuelas_val . ""; ?>
<?php } else { ?>
<span id="id_read_on_obs_secuelas" class="sc-ui-readonly-obs_secuelas css_obs_secuelas_line" style="<?php echo $sStyleReadLab_obs_secuelas; ?>"><?php echo $this->form_format_readonly("obs_secuelas", $this->form_encode_input($obs_secuelas_val)); ?></span><span id="id_read_off_obs_secuelas" class="css_read_off_obs_secuelas<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_obs_secuelas; ?>">
 <textarea class="sc-js-input scFormObjectOdd css_obs_secuelas_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="white-space: pre-wrap;" name="obs_secuelas" id="id_sc_field_obs_secuelas" rows="2" cols="50"
 alt="{datatype: 'text', maxLength: 32767, allowedChars: '<?php echo $this->allowedCharsCharset("") ?>', lettersCase: '', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" >
<?php echo $obs_secuelas; ?>
</textarea>
</span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_obs_secuelas_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_obs_secuelas_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['enfermedad_calificada']))
    {
        $this->nm_new_label['enfermedad_calificada'] = "Presenta enfermedad laboral calificada";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $enfermedad_calificada = $this->enfermedad_calificada;
   $sStyleHidden_enfermedad_calificada = '';
   if (isset($this->nmgp_cmp_hidden['enfermedad_calificada']) && $this->nmgp_cmp_hidden['enfermedad_calificada'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['enfermedad_calificada']);
       $sStyleHidden_enfermedad_calificada = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_enfermedad_calificada = 'display: none;';
   $sStyleReadInp_enfermedad_calificada = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['enfermedad_calificada']) && $this->nmgp_cmp_readonly['enfermedad_calificada'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['enfermedad_calificada']);
       $sStyleReadLab_enfermedad_calificada = '';
       $sStyleReadInp_enfermedad_calificada = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['enfermedad_calificada']) && $this->nmgp_cmp_hidden['enfermedad_calificada'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="enfermedad_calificada" value="<?php echo $this->form_encode_input($enfermedad_calificada) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_enfermedad_calificada_line" id="hidden_field_data_enfermedad_calificada" style="<?php echo $sStyleHidden_enfermedad_calificada; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_enfermedad_calificada_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_enfermedad_calificada_label" style=""><span id="id_label_enfermedad_calificada"><?php echo $this->nm_new_label['enfermedad_calificada']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["enfermedad_calificada"]) &&  $this->nmgp_cmp_readonly["enfermedad_calificada"] == "on") { 
 
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_concepto_laboral_mob']['Lookup_enfermedad_calificada']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_concepto_laboral_mob']['Lookup_enfermedad_calificada'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_concepto_laboral_mob']['Lookup_enfermedad_calificada']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_concepto_laboral_mob']['Lookup_enfermedad_calificada'] = array(); 
}
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_concepto_laboral_mob']['Lookup_enfermedad_calificada']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_concepto_laboral_mob']['Lookup_enfermedad_calificada'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_concepto_laboral_mob']['Lookup_enfermedad_calificada']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_concepto_laboral_mob']['Lookup_enfermedad_calificada'] = array(); 
    }

   $old_value_fecha_retiro = $this->fecha_retiro;
   $this->nm_tira_formatacao();
   $this->nm_converte_datas(false);


   $unformatted_value_fecha_retiro = $this->fecha_retiro;

   $dejar_fumar_val_str = "";
   if (!empty($this->dejar_fumar))
   {
       if (is_array($this->dejar_fumar))
       {
           $Tmp_array = $this->dejar_fumar;
       }
       else
       {
           $Tmp_array = explode(";", $this->dejar_fumar);
       }
       $dejar_fumar_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $dejar_fumar_val_str)
          {
             $dejar_fumar_val_str .= ", ";
          }
          $dejar_fumar_val_str .= $Tmp_val_cmp;
       }
   }
   $habitos_saludables_val_str = "";
   if (!empty($this->habitos_saludables))
   {
       if (is_array($this->habitos_saludables))
       {
           $Tmp_array = $this->habitos_saludables;
       }
       else
       {
           $Tmp_array = explode(";", $this->habitos_saludables);
       }
       $habitos_saludables_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $habitos_saludables_val_str)
          {
             $habitos_saludables_val_str .= ", ";
          }
          $habitos_saludables_val_str .= $Tmp_val_cmp;
       }
   }
   $fortaleci_muscular_val_str = "";
   if (!empty($this->fortaleci_muscular))
   {
       if (is_array($this->fortaleci_muscular))
       {
           $Tmp_array = $this->fortaleci_muscular;
       }
       else
       {
           $Tmp_array = explode(";", $this->fortaleci_muscular);
       }
       $fortaleci_muscular_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $fortaleci_muscular_val_str)
          {
             $fortaleci_muscular_val_str .= ", ";
          }
          $fortaleci_muscular_val_str .= $Tmp_val_cmp;
       }
   }
   $control_peso_val_str = "";
   if (!empty($this->control_peso))
   {
       if (is_array($this->control_peso))
       {
           $Tmp_array = $this->control_peso;
       }
       else
       {
           $Tmp_array = explode(";", $this->control_peso);
       }
       $control_peso_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $control_peso_val_str)
          {
             $control_peso_val_str .= ", ";
          }
          $control_peso_val_str .= $Tmp_val_cmp;
       }
   }
   $acti_fisica_val_str = "";
   if (!empty($this->acti_fisica))
   {
       if (is_array($this->acti_fisica))
       {
           $Tmp_array = $this->acti_fisica;
       }
       else
       {
           $Tmp_array = explode(";", $this->acti_fisica);
       }
       $acti_fisica_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $acti_fisica_val_str)
          {
             $acti_fisica_val_str .= ", ";
          }
          $acti_fisica_val_str .= $Tmp_val_cmp;
       }
   }
   $hacer_deporte_val_str = "";
   if (!empty($this->hacer_deporte))
   {
       if (is_array($this->hacer_deporte))
       {
           $Tmp_array = $this->hacer_deporte;
       }
       else
       {
           $Tmp_array = explode(";", $this->hacer_deporte);
       }
       $hacer_deporte_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $hacer_deporte_val_str)
          {
             $hacer_deporte_val_str .= ", ";
          }
          $hacer_deporte_val_str .= $Tmp_val_cmp;
       }
   }
   $dejar_alcohol_val_str = "";
   if (!empty($this->dejar_alcohol))
   {
       if (is_array($this->dejar_alcohol))
       {
           $Tmp_array = $this->dejar_alcohol;
       }
       else
       {
           $Tmp_array = explode(";", $this->dejar_alcohol);
       }
       $dejar_alcohol_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $dejar_alcohol_val_str)
          {
             $dejar_alcohol_val_str .= ", ";
          }
          $dejar_alcohol_val_str .= $Tmp_val_cmp;
       }
   }
   $dieta_val_str = "";
   if (!empty($this->dieta))
   {
       if (is_array($this->dieta))
       {
           $Tmp_array = $this->dieta;
       }
       else
       {
           $Tmp_array = explode(";", $this->dieta);
       }
       $dieta_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $dieta_val_str)
          {
             $dieta_val_str .= ", ";
          }
          $dieta_val_str .= $Tmp_val_cmp;
       }
   }
   $manejo_medico_val_str = "";
   if (!empty($this->manejo_medico))
   {
       if (is_array($this->manejo_medico))
       {
           $Tmp_array = $this->manejo_medico;
       }
       else
       {
           $Tmp_array = explode(";", $this->manejo_medico);
       }
       $manejo_medico_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $manejo_medico_val_str)
          {
             $manejo_medico_val_str .= ", ";
          }
          $manejo_medico_val_str .= $Tmp_val_cmp;
       }
   }
   $seguimiento_arp_val_str = "";
   if (!empty($this->seguimiento_arp))
   {
       if (is_array($this->seguimiento_arp))
       {
           $Tmp_array = $this->seguimiento_arp;
       }
       else
       {
           $Tmp_array = explode(";", $this->seguimiento_arp);
       }
       $seguimiento_arp_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $seguimiento_arp_val_str)
          {
             $seguimiento_arp_val_str .= ", ";
          }
          $seguimiento_arp_val_str .= $Tmp_val_cmp;
       }
   }
   $remision_eps_val_str = "";
   if (!empty($this->remision_eps))
   {
       if (is_array($this->remision_eps))
       {
           $Tmp_array = $this->remision_eps;
       }
       else
       {
           $Tmp_array = explode(";", $this->remision_eps);
       }
       $remision_eps_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $remision_eps_val_str)
          {
             $remision_eps_val_str .= ", ";
          }
          $remision_eps_val_str .= $Tmp_val_cmp;
       }
   }
   $medias_antivarices_val_str = "";
   if (!empty($this->medias_antivarices))
   {
       if (is_array($this->medias_antivarices))
       {
           $Tmp_array = $this->medias_antivarices;
       }
       else
       {
           $Tmp_array = explode(";", $this->medias_antivarices);
       }
       $medias_antivarices_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $medias_antivarices_val_str)
          {
             $medias_antivarices_val_str .= ", ";
          }
          $medias_antivarices_val_str .= $Tmp_val_cmp;
       }
   }
   $gafas_formuladas_val_str = "";
   if (!empty($this->gafas_formuladas))
   {
       if (is_array($this->gafas_formuladas))
       {
           $Tmp_array = $this->gafas_formuladas;
       }
       else
       {
           $Tmp_array = explode(";", $this->gafas_formuladas);
       }
       $gafas_formuladas_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $gafas_formuladas_val_str)
          {
             $gafas_formuladas_val_str .= ", ";
          }
          $gafas_formuladas_val_str .= $Tmp_val_cmp;
       }
   }
   $correccion_visual_val_str = "";
   if (!empty($this->correccion_visual))
   {
       if (is_array($this->correccion_visual))
       {
           $Tmp_array = $this->correccion_visual;
       }
       else
       {
           $Tmp_array = explode(";", $this->correccion_visual);
       }
       $correccion_visual_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $correccion_visual_val_str)
          {
             $correccion_visual_val_str .= ", ";
          }
          $correccion_visual_val_str .= $Tmp_val_cmp;
       }
   }
   $visual_control_val_str = "";
   if (!empty($this->visual_control))
   {
       if (is_array($this->visual_control))
       {
           $Tmp_array = $this->visual_control;
       }
       else
       {
           $Tmp_array = explode(";", $this->visual_control);
       }
       $visual_control_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $visual_control_val_str)
          {
             $visual_control_val_str .= ", ";
          }
          $visual_control_val_str .= $Tmp_val_cmp;
       }
   }
   $audio_control_val_str = "";
   if (!empty($this->audio_control))
   {
       if (is_array($this->audio_control))
       {
           $Tmp_array = $this->audio_control;
       }
       else
       {
           $Tmp_array = explode(";", $this->audio_control);
       }
       $audio_control_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $audio_control_val_str)
          {
             $audio_control_val_str .= ", ";
          }
          $audio_control_val_str .= $Tmp_val_cmp;
       }
   }
   $espriometria_control_val_str = "";
   if (!empty($this->espriometria_control))
   {
       if (is_array($this->espriometria_control))
       {
           $Tmp_array = $this->espriometria_control;
       }
       else
       {
           $Tmp_array = explode(";", $this->espriometria_control);
       }
       $espriometria_control_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $espriometria_control_val_str)
          {
             $espriometria_control_val_str .= ", ";
          }
          $espriometria_control_val_str .= $Tmp_val_cmp;
       }
   }
   $especialista_val_str = "";
   if (!empty($this->especialista))
   {
       if (is_array($this->especialista))
       {
           $Tmp_array = $this->especialista;
       }
       else
       {
           $Tmp_array = explode(";", $this->especialista);
       }
       $especialista_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $especialista_val_str)
          {
             $especialista_val_str .= ", ";
          }
          $especialista_val_str .= $Tmp_val_cmp;
       }
   }
   $uso_epp_val_str = "";
   if (!empty($this->uso_epp))
   {
       if (is_array($this->uso_epp))
       {
           $Tmp_array = $this->uso_epp;
       }
       else
       {
           $Tmp_array = explode(";", $this->uso_epp);
       }
       $uso_epp_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $uso_epp_val_str)
          {
             $uso_epp_val_str .= ", ";
          }
          $uso_epp_val_str .= $Tmp_val_cmp;
       }
   }
   $sve_visual_val_str = "";
   if (!empty($this->sve_visual))
   {
       if (is_array($this->sve_visual))
       {
           $Tmp_array = $this->sve_visual;
       }
       else
       {
           $Tmp_array = explode(";", $this->sve_visual);
       }
       $sve_visual_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $sve_visual_val_str)
          {
             $sve_visual_val_str .= ", ";
          }
          $sve_visual_val_str .= $Tmp_val_cmp;
       }
   }
   $sve_cardio_val_str = "";
   if (!empty($this->sve_cardio))
   {
       if (is_array($this->sve_cardio))
       {
           $Tmp_array = $this->sve_cardio;
       }
       else
       {
           $Tmp_array = explode(";", $this->sve_cardio);
       }
       $sve_cardio_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $sve_cardio_val_str)
          {
             $sve_cardio_val_str .= ", ";
          }
          $sve_cardio_val_str .= $Tmp_val_cmp;
       }
   }
   $pausa_activa_val_str = "";
   if (!empty($this->pausa_activa))
   {
       if (is_array($this->pausa_activa))
       {
           $Tmp_array = $this->pausa_activa;
       }
       else
       {
           $Tmp_array = explode(";", $this->pausa_activa);
       }
       $pausa_activa_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $pausa_activa_val_str)
          {
             $pausa_activa_val_str .= ", ";
          }
          $pausa_activa_val_str .= $Tmp_val_cmp;
       }
   }
   $sve_osteo_val_str = "";
   if (!empty($this->sve_osteo))
   {
       if (is_array($this->sve_osteo))
       {
           $Tmp_array = $this->sve_osteo;
       }
       else
       {
           $Tmp_array = explode(";", $this->sve_osteo);
       }
       $sve_osteo_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $sve_osteo_val_str)
          {
             $sve_osteo_val_str .= ", ";
          }
          $sve_osteo_val_str .= $Tmp_val_cmp;
       }
   }
   $doble_auditiva_val_str = "";
   if (!empty($this->doble_auditiva))
   {
       if (is_array($this->doble_auditiva))
       {
           $Tmp_array = $this->doble_auditiva;
       }
       else
       {
           $Tmp_array = explode(";", $this->doble_auditiva);
       }
       $doble_auditiva_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $doble_auditiva_val_str)
          {
             $doble_auditiva_val_str .= ", ";
          }
          $doble_auditiva_val_str .= $Tmp_val_cmp;
       }
   }
   $peso_mayor_val_str = "";
   if (!empty($this->peso_mayor))
   {
       if (is_array($this->peso_mayor))
       {
           $Tmp_array = $this->peso_mayor;
       }
       else
       {
           $Tmp_array = explode(";", $this->peso_mayor);
       }
       $peso_mayor_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $peso_mayor_val_str)
          {
             $peso_mayor_val_str .= ", ";
          }
          $peso_mayor_val_str .= $Tmp_val_cmp;
       }
   }
   $capacitacion_val_str = "";
   if (!empty($this->capacitacion))
   {
       if (is_array($this->capacitacion))
       {
           $Tmp_array = $this->capacitacion;
       }
       else
       {
           $Tmp_array = explode(";", $this->capacitacion);
       }
       $capacitacion_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $capacitacion_val_str)
          {
             $capacitacion_val_str .= ", ";
          }
          $capacitacion_val_str .= $Tmp_val_cmp;
       }
   }
   $revision_puesto_val_str = "";
   if (!empty($this->revision_puesto))
   {
       if (is_array($this->revision_puesto))
       {
           $Tmp_array = $this->revision_puesto;
       }
       else
       {
           $Tmp_array = explode(";", $this->revision_puesto);
       }
       $revision_puesto_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $revision_puesto_val_str)
          {
             $revision_puesto_val_str .= ", ";
          }
          $revision_puesto_val_str .= $Tmp_val_cmp;
       }
   }
   $reubicacion_val_str = "";
   if (!empty($this->reubicacion))
   {
       if (is_array($this->reubicacion))
       {
           $Tmp_array = $this->reubicacion;
       }
       else
       {
           $Tmp_array = explode(";", $this->reubicacion);
       }
       $reubicacion_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $reubicacion_val_str)
          {
             $reubicacion_val_str .= ", ";
          }
          $reubicacion_val_str .= $Tmp_val_cmp;
       }
   }
   $sve_auditivo_val_str = "";
   if (!empty($this->sve_auditivo))
   {
       if (is_array($this->sve_auditivo))
       {
           $Tmp_array = $this->sve_auditivo;
       }
       else
       {
           $Tmp_array = explode(";", $this->sve_auditivo);
       }
       $sve_auditivo_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $sve_auditivo_val_str)
          {
             $sve_auditivo_val_str .= ", ";
          }
          $sve_auditivo_val_str .= $Tmp_val_cmp;
       }
   }
   $otros_val_str = "";
   if (!empty($this->otros))
   {
       if (is_array($this->otros))
       {
           $Tmp_array = $this->otros;
       }
       else
       {
           $Tmp_array = explode(";", $this->otros);
       }
       $otros_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $otros_val_str)
          {
             $otros_val_str .= ", ";
          }
          $otros_val_str .= $Tmp_val_cmp;
       }
   }
   $nm_comando = "SELECT id_sino, seleccion  FROM gs_list_sino  ORDER BY id_sino";

   $this->fecha_retiro = $old_value_fecha_retiro;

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
              $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_concepto_laboral_mob']['Lookup_enfermedad_calificada'][] = $rs->fields[0];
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
   $enfermedad_calificada_look = ""; 
   $todox = str_replace("?#?@?#?", "?#?@ ?#?", trim($nmgp_def_dados)) ; 
   $todo  = explode("?@?", $todox) ; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->enfermedad_calificada_1))
          {
              foreach ($this->enfermedad_calificada_1 as $tmp_enfermedad_calificada)
              {
                  if (trim($tmp_enfermedad_calificada) === trim($cadaselect[1])) { $enfermedad_calificada_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->enfermedad_calificada) === trim($cadaselect[1])) { $enfermedad_calificada_look .= $cadaselect[0]; } 
          $x++; 
   }

?>
<input type="hidden" name="enfermedad_calificada" value="<?php echo $this->form_encode_input($enfermedad_calificada) . "\">" . $enfermedad_calificada_look . ""; ?>
<?php } else { ?>
<?php
   $todo = $this->Form_lookup_enfermedad_calificada();
   $x = 0 ; 
   $enfermedad_calificada_look = ""; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->enfermedad_calificada_1))
          {
              foreach ($this->enfermedad_calificada_1 as $tmp_enfermedad_calificada)
              {
                  if (trim($tmp_enfermedad_calificada) === trim($cadaselect[1])) { $enfermedad_calificada_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->enfermedad_calificada) === trim($cadaselect[1])) { $enfermedad_calificada_look .= $cadaselect[0]; } 
          $x++; 
   }
   $x = 0; 
   echo "<span id=\"id_read_on_enfermedad_calificada\" class=\"css_enfermedad_calificada_line\" style=\"" .  $sStyleReadLab_enfermedad_calificada . "\">" . $this->form_format_readonly("enfermedad_calificada", $this->form_encode_input($enfermedad_calificada_look)) . "</span><span id=\"id_read_off_enfermedad_calificada\" class=\"css_read_off_enfermedad_calificada css_enfermedad_calificada_line\" style=\"" . $sStyleReadInp_enfermedad_calificada . "\">";
   echo "<div id=\"idAjaxRadio_enfermedad_calificada\" class=\"css_enfermedad_calificada_line\" style=\"display: inline-block\">\r\n";
   $y = 0 ; 
   echo "<table cellspacing=0 cellpadding=0 border=0>\r\n";
   echo " <tr>\r\n";
   while (!empty($todo[$x])) 
   {
          $cadaradio = explode("?#?", $todo[$x]) ; 
          if ($cadaradio[1] == "@ ") {$cadaradio[1]= trim($cadaradio[1]); } ; 
          if ($y == 3)
          {
              echo " </tr>\r\n";
              echo " <tr>\r\n";
              $y = 0;
          }
          echo "  <td class=\"scFormDataFontOdd css_enfermedad_calificada_line\">\r\n";
          $tempOptionId = "id-opt-enfermedad_calificada-" . $x;
          echo "    <input id=\"" . $tempOptionId . "\" type=radio name=\"enfermedad_calificada\" value=\"$cadaradio[1]\" class=\"sc-ui-radio-enfermedad_calificada sc-ui-radio-enfermedad_calificada\"";
          if (trim($this->enfermedad_calificada) === trim($cadaradio[1])) 
          { 
              echo " checked" ; 
          } 
          if (strtoupper($cadaradio[2]) == "S") 
          { 
              if (empty($this->enfermedad_calificada)) 
              { 
                  echo " checked" ; 
              } 
          } 
          echo "  onClick=\"" . $sCheckInsert . "\" >" ; 
          echo "<label for=\"" . $tempOptionId . "\">" . $cadaradio[0] . "</label>";
          $x++ ; 
          $y++ ; 
          echo "  </font></td>\r\n";
   } 
   echo " </tr>\r\n";
   echo "</table>";
   echo "</div>\r\n";
   echo "</span>";
?> 
<?php  }?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_enfermedad_calificada_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_enfermedad_calificada_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['obs_calificada']))
    {
        $this->nm_new_label['obs_calificada'] = "";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $obs_calificada = $this->obs_calificada;
   $sStyleHidden_obs_calificada = '';
   if (isset($this->nmgp_cmp_hidden['obs_calificada']) && $this->nmgp_cmp_hidden['obs_calificada'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['obs_calificada']);
       $sStyleHidden_obs_calificada = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_obs_calificada = 'display: none;';
   $sStyleReadInp_obs_calificada = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['obs_calificada']) && $this->nmgp_cmp_readonly['obs_calificada'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['obs_calificada']);
       $sStyleReadLab_obs_calificada = '';
       $sStyleReadInp_obs_calificada = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['obs_calificada']) && $this->nmgp_cmp_hidden['obs_calificada'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="obs_calificada" value="<?php echo $this->form_encode_input($obs_calificada) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_obs_calificada_line" id="hidden_field_data_obs_calificada" style="<?php echo $sStyleHidden_obs_calificada; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_obs_calificada_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_obs_calificada_label" style=""><span id="id_label_obs_calificada"><?php echo $this->nm_new_label['obs_calificada']; ?></span></span><br>
<?php
$obs_calificada_val = str_replace('<br />', '__SC_BREAK_LINE__', nl2br($obs_calificada));

?>

<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["obs_calificada"]) &&  $this->nmgp_cmp_readonly["obs_calificada"] == "on") { 

 ?>
<input type="hidden" name="obs_calificada" value="<?php echo $this->form_encode_input($obs_calificada) . "\">" . $obs_calificada_val . ""; ?>
<?php } else { ?>
<span id="id_read_on_obs_calificada" class="sc-ui-readonly-obs_calificada css_obs_calificada_line" style="<?php echo $sStyleReadLab_obs_calificada; ?>"><?php echo $this->form_format_readonly("obs_calificada", $this->form_encode_input($obs_calificada_val)); ?></span><span id="id_read_off_obs_calificada" class="css_read_off_obs_calificada<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_obs_calificada; ?>">
 <textarea class="sc-js-input scFormObjectOdd css_obs_calificada_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="white-space: pre-wrap;" name="obs_calificada" id="id_sc_field_obs_calificada" rows="2" cols="50"
 alt="{datatype: 'text', maxLength: 32767, allowedChars: '<?php echo $this->allowedCharsCharset("") ?>', lettersCase: '', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" >
<?php echo $obs_calificada; ?>
</textarea>
</span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_obs_calificada_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_obs_calificada_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['enfermedad_comun']))
    {
        $this->nm_new_label['enfermedad_comun'] = "Presenta enfermedad de muy probable origen común";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $enfermedad_comun = $this->enfermedad_comun;
   $sStyleHidden_enfermedad_comun = '';
   if (isset($this->nmgp_cmp_hidden['enfermedad_comun']) && $this->nmgp_cmp_hidden['enfermedad_comun'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['enfermedad_comun']);
       $sStyleHidden_enfermedad_comun = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_enfermedad_comun = 'display: none;';
   $sStyleReadInp_enfermedad_comun = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['enfermedad_comun']) && $this->nmgp_cmp_readonly['enfermedad_comun'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['enfermedad_comun']);
       $sStyleReadLab_enfermedad_comun = '';
       $sStyleReadInp_enfermedad_comun = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['enfermedad_comun']) && $this->nmgp_cmp_hidden['enfermedad_comun'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="enfermedad_comun" value="<?php echo $this->form_encode_input($enfermedad_comun) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_enfermedad_comun_line" id="hidden_field_data_enfermedad_comun" style="<?php echo $sStyleHidden_enfermedad_comun; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_enfermedad_comun_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_enfermedad_comun_label" style=""><span id="id_label_enfermedad_comun"><?php echo $this->nm_new_label['enfermedad_comun']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["enfermedad_comun"]) &&  $this->nmgp_cmp_readonly["enfermedad_comun"] == "on") { 
 
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_concepto_laboral_mob']['Lookup_enfermedad_comun']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_concepto_laboral_mob']['Lookup_enfermedad_comun'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_concepto_laboral_mob']['Lookup_enfermedad_comun']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_concepto_laboral_mob']['Lookup_enfermedad_comun'] = array(); 
}
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_concepto_laboral_mob']['Lookup_enfermedad_comun']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_concepto_laboral_mob']['Lookup_enfermedad_comun'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_concepto_laboral_mob']['Lookup_enfermedad_comun']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_concepto_laboral_mob']['Lookup_enfermedad_comun'] = array(); 
    }

   $old_value_fecha_retiro = $this->fecha_retiro;
   $this->nm_tira_formatacao();
   $this->nm_converte_datas(false);


   $unformatted_value_fecha_retiro = $this->fecha_retiro;

   $dejar_fumar_val_str = "";
   if (!empty($this->dejar_fumar))
   {
       if (is_array($this->dejar_fumar))
       {
           $Tmp_array = $this->dejar_fumar;
       }
       else
       {
           $Tmp_array = explode(";", $this->dejar_fumar);
       }
       $dejar_fumar_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $dejar_fumar_val_str)
          {
             $dejar_fumar_val_str .= ", ";
          }
          $dejar_fumar_val_str .= $Tmp_val_cmp;
       }
   }
   $habitos_saludables_val_str = "";
   if (!empty($this->habitos_saludables))
   {
       if (is_array($this->habitos_saludables))
       {
           $Tmp_array = $this->habitos_saludables;
       }
       else
       {
           $Tmp_array = explode(";", $this->habitos_saludables);
       }
       $habitos_saludables_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $habitos_saludables_val_str)
          {
             $habitos_saludables_val_str .= ", ";
          }
          $habitos_saludables_val_str .= $Tmp_val_cmp;
       }
   }
   $fortaleci_muscular_val_str = "";
   if (!empty($this->fortaleci_muscular))
   {
       if (is_array($this->fortaleci_muscular))
       {
           $Tmp_array = $this->fortaleci_muscular;
       }
       else
       {
           $Tmp_array = explode(";", $this->fortaleci_muscular);
       }
       $fortaleci_muscular_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $fortaleci_muscular_val_str)
          {
             $fortaleci_muscular_val_str .= ", ";
          }
          $fortaleci_muscular_val_str .= $Tmp_val_cmp;
       }
   }
   $control_peso_val_str = "";
   if (!empty($this->control_peso))
   {
       if (is_array($this->control_peso))
       {
           $Tmp_array = $this->control_peso;
       }
       else
       {
           $Tmp_array = explode(";", $this->control_peso);
       }
       $control_peso_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $control_peso_val_str)
          {
             $control_peso_val_str .= ", ";
          }
          $control_peso_val_str .= $Tmp_val_cmp;
       }
   }
   $acti_fisica_val_str = "";
   if (!empty($this->acti_fisica))
   {
       if (is_array($this->acti_fisica))
       {
           $Tmp_array = $this->acti_fisica;
       }
       else
       {
           $Tmp_array = explode(";", $this->acti_fisica);
       }
       $acti_fisica_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $acti_fisica_val_str)
          {
             $acti_fisica_val_str .= ", ";
          }
          $acti_fisica_val_str .= $Tmp_val_cmp;
       }
   }
   $hacer_deporte_val_str = "";
   if (!empty($this->hacer_deporte))
   {
       if (is_array($this->hacer_deporte))
       {
           $Tmp_array = $this->hacer_deporte;
       }
       else
       {
           $Tmp_array = explode(";", $this->hacer_deporte);
       }
       $hacer_deporte_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $hacer_deporte_val_str)
          {
             $hacer_deporte_val_str .= ", ";
          }
          $hacer_deporte_val_str .= $Tmp_val_cmp;
       }
   }
   $dejar_alcohol_val_str = "";
   if (!empty($this->dejar_alcohol))
   {
       if (is_array($this->dejar_alcohol))
       {
           $Tmp_array = $this->dejar_alcohol;
       }
       else
       {
           $Tmp_array = explode(";", $this->dejar_alcohol);
       }
       $dejar_alcohol_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $dejar_alcohol_val_str)
          {
             $dejar_alcohol_val_str .= ", ";
          }
          $dejar_alcohol_val_str .= $Tmp_val_cmp;
       }
   }
   $dieta_val_str = "";
   if (!empty($this->dieta))
   {
       if (is_array($this->dieta))
       {
           $Tmp_array = $this->dieta;
       }
       else
       {
           $Tmp_array = explode(";", $this->dieta);
       }
       $dieta_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $dieta_val_str)
          {
             $dieta_val_str .= ", ";
          }
          $dieta_val_str .= $Tmp_val_cmp;
       }
   }
   $manejo_medico_val_str = "";
   if (!empty($this->manejo_medico))
   {
       if (is_array($this->manejo_medico))
       {
           $Tmp_array = $this->manejo_medico;
       }
       else
       {
           $Tmp_array = explode(";", $this->manejo_medico);
       }
       $manejo_medico_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $manejo_medico_val_str)
          {
             $manejo_medico_val_str .= ", ";
          }
          $manejo_medico_val_str .= $Tmp_val_cmp;
       }
   }
   $seguimiento_arp_val_str = "";
   if (!empty($this->seguimiento_arp))
   {
       if (is_array($this->seguimiento_arp))
       {
           $Tmp_array = $this->seguimiento_arp;
       }
       else
       {
           $Tmp_array = explode(";", $this->seguimiento_arp);
       }
       $seguimiento_arp_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $seguimiento_arp_val_str)
          {
             $seguimiento_arp_val_str .= ", ";
          }
          $seguimiento_arp_val_str .= $Tmp_val_cmp;
       }
   }
   $remision_eps_val_str = "";
   if (!empty($this->remision_eps))
   {
       if (is_array($this->remision_eps))
       {
           $Tmp_array = $this->remision_eps;
       }
       else
       {
           $Tmp_array = explode(";", $this->remision_eps);
       }
       $remision_eps_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $remision_eps_val_str)
          {
             $remision_eps_val_str .= ", ";
          }
          $remision_eps_val_str .= $Tmp_val_cmp;
       }
   }
   $medias_antivarices_val_str = "";
   if (!empty($this->medias_antivarices))
   {
       if (is_array($this->medias_antivarices))
       {
           $Tmp_array = $this->medias_antivarices;
       }
       else
       {
           $Tmp_array = explode(";", $this->medias_antivarices);
       }
       $medias_antivarices_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $medias_antivarices_val_str)
          {
             $medias_antivarices_val_str .= ", ";
          }
          $medias_antivarices_val_str .= $Tmp_val_cmp;
       }
   }
   $gafas_formuladas_val_str = "";
   if (!empty($this->gafas_formuladas))
   {
       if (is_array($this->gafas_formuladas))
       {
           $Tmp_array = $this->gafas_formuladas;
       }
       else
       {
           $Tmp_array = explode(";", $this->gafas_formuladas);
       }
       $gafas_formuladas_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $gafas_formuladas_val_str)
          {
             $gafas_formuladas_val_str .= ", ";
          }
          $gafas_formuladas_val_str .= $Tmp_val_cmp;
       }
   }
   $correccion_visual_val_str = "";
   if (!empty($this->correccion_visual))
   {
       if (is_array($this->correccion_visual))
       {
           $Tmp_array = $this->correccion_visual;
       }
       else
       {
           $Tmp_array = explode(";", $this->correccion_visual);
       }
       $correccion_visual_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $correccion_visual_val_str)
          {
             $correccion_visual_val_str .= ", ";
          }
          $correccion_visual_val_str .= $Tmp_val_cmp;
       }
   }
   $visual_control_val_str = "";
   if (!empty($this->visual_control))
   {
       if (is_array($this->visual_control))
       {
           $Tmp_array = $this->visual_control;
       }
       else
       {
           $Tmp_array = explode(";", $this->visual_control);
       }
       $visual_control_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $visual_control_val_str)
          {
             $visual_control_val_str .= ", ";
          }
          $visual_control_val_str .= $Tmp_val_cmp;
       }
   }
   $audio_control_val_str = "";
   if (!empty($this->audio_control))
   {
       if (is_array($this->audio_control))
       {
           $Tmp_array = $this->audio_control;
       }
       else
       {
           $Tmp_array = explode(";", $this->audio_control);
       }
       $audio_control_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $audio_control_val_str)
          {
             $audio_control_val_str .= ", ";
          }
          $audio_control_val_str .= $Tmp_val_cmp;
       }
   }
   $espriometria_control_val_str = "";
   if (!empty($this->espriometria_control))
   {
       if (is_array($this->espriometria_control))
       {
           $Tmp_array = $this->espriometria_control;
       }
       else
       {
           $Tmp_array = explode(";", $this->espriometria_control);
       }
       $espriometria_control_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $espriometria_control_val_str)
          {
             $espriometria_control_val_str .= ", ";
          }
          $espriometria_control_val_str .= $Tmp_val_cmp;
       }
   }
   $especialista_val_str = "";
   if (!empty($this->especialista))
   {
       if (is_array($this->especialista))
       {
           $Tmp_array = $this->especialista;
       }
       else
       {
           $Tmp_array = explode(";", $this->especialista);
       }
       $especialista_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $especialista_val_str)
          {
             $especialista_val_str .= ", ";
          }
          $especialista_val_str .= $Tmp_val_cmp;
       }
   }
   $uso_epp_val_str = "";
   if (!empty($this->uso_epp))
   {
       if (is_array($this->uso_epp))
       {
           $Tmp_array = $this->uso_epp;
       }
       else
       {
           $Tmp_array = explode(";", $this->uso_epp);
       }
       $uso_epp_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $uso_epp_val_str)
          {
             $uso_epp_val_str .= ", ";
          }
          $uso_epp_val_str .= $Tmp_val_cmp;
       }
   }
   $sve_visual_val_str = "";
   if (!empty($this->sve_visual))
   {
       if (is_array($this->sve_visual))
       {
           $Tmp_array = $this->sve_visual;
       }
       else
       {
           $Tmp_array = explode(";", $this->sve_visual);
       }
       $sve_visual_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $sve_visual_val_str)
          {
             $sve_visual_val_str .= ", ";
          }
          $sve_visual_val_str .= $Tmp_val_cmp;
       }
   }
   $sve_cardio_val_str = "";
   if (!empty($this->sve_cardio))
   {
       if (is_array($this->sve_cardio))
       {
           $Tmp_array = $this->sve_cardio;
       }
       else
       {
           $Tmp_array = explode(";", $this->sve_cardio);
       }
       $sve_cardio_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $sve_cardio_val_str)
          {
             $sve_cardio_val_str .= ", ";
          }
          $sve_cardio_val_str .= $Tmp_val_cmp;
       }
   }
   $pausa_activa_val_str = "";
   if (!empty($this->pausa_activa))
   {
       if (is_array($this->pausa_activa))
       {
           $Tmp_array = $this->pausa_activa;
       }
       else
       {
           $Tmp_array = explode(";", $this->pausa_activa);
       }
       $pausa_activa_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $pausa_activa_val_str)
          {
             $pausa_activa_val_str .= ", ";
          }
          $pausa_activa_val_str .= $Tmp_val_cmp;
       }
   }
   $sve_osteo_val_str = "";
   if (!empty($this->sve_osteo))
   {
       if (is_array($this->sve_osteo))
       {
           $Tmp_array = $this->sve_osteo;
       }
       else
       {
           $Tmp_array = explode(";", $this->sve_osteo);
       }
       $sve_osteo_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $sve_osteo_val_str)
          {
             $sve_osteo_val_str .= ", ";
          }
          $sve_osteo_val_str .= $Tmp_val_cmp;
       }
   }
   $doble_auditiva_val_str = "";
   if (!empty($this->doble_auditiva))
   {
       if (is_array($this->doble_auditiva))
       {
           $Tmp_array = $this->doble_auditiva;
       }
       else
       {
           $Tmp_array = explode(";", $this->doble_auditiva);
       }
       $doble_auditiva_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $doble_auditiva_val_str)
          {
             $doble_auditiva_val_str .= ", ";
          }
          $doble_auditiva_val_str .= $Tmp_val_cmp;
       }
   }
   $peso_mayor_val_str = "";
   if (!empty($this->peso_mayor))
   {
       if (is_array($this->peso_mayor))
       {
           $Tmp_array = $this->peso_mayor;
       }
       else
       {
           $Tmp_array = explode(";", $this->peso_mayor);
       }
       $peso_mayor_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $peso_mayor_val_str)
          {
             $peso_mayor_val_str .= ", ";
          }
          $peso_mayor_val_str .= $Tmp_val_cmp;
       }
   }
   $capacitacion_val_str = "";
   if (!empty($this->capacitacion))
   {
       if (is_array($this->capacitacion))
       {
           $Tmp_array = $this->capacitacion;
       }
       else
       {
           $Tmp_array = explode(";", $this->capacitacion);
       }
       $capacitacion_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $capacitacion_val_str)
          {
             $capacitacion_val_str .= ", ";
          }
          $capacitacion_val_str .= $Tmp_val_cmp;
       }
   }
   $revision_puesto_val_str = "";
   if (!empty($this->revision_puesto))
   {
       if (is_array($this->revision_puesto))
       {
           $Tmp_array = $this->revision_puesto;
       }
       else
       {
           $Tmp_array = explode(";", $this->revision_puesto);
       }
       $revision_puesto_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $revision_puesto_val_str)
          {
             $revision_puesto_val_str .= ", ";
          }
          $revision_puesto_val_str .= $Tmp_val_cmp;
       }
   }
   $reubicacion_val_str = "";
   if (!empty($this->reubicacion))
   {
       if (is_array($this->reubicacion))
       {
           $Tmp_array = $this->reubicacion;
       }
       else
       {
           $Tmp_array = explode(";", $this->reubicacion);
       }
       $reubicacion_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $reubicacion_val_str)
          {
             $reubicacion_val_str .= ", ";
          }
          $reubicacion_val_str .= $Tmp_val_cmp;
       }
   }
   $sve_auditivo_val_str = "";
   if (!empty($this->sve_auditivo))
   {
       if (is_array($this->sve_auditivo))
       {
           $Tmp_array = $this->sve_auditivo;
       }
       else
       {
           $Tmp_array = explode(";", $this->sve_auditivo);
       }
       $sve_auditivo_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $sve_auditivo_val_str)
          {
             $sve_auditivo_val_str .= ", ";
          }
          $sve_auditivo_val_str .= $Tmp_val_cmp;
       }
   }
   $otros_val_str = "";
   if (!empty($this->otros))
   {
       if (is_array($this->otros))
       {
           $Tmp_array = $this->otros;
       }
       else
       {
           $Tmp_array = explode(";", $this->otros);
       }
       $otros_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $otros_val_str)
          {
             $otros_val_str .= ", ";
          }
          $otros_val_str .= $Tmp_val_cmp;
       }
   }
   $nm_comando = "SELECT id_sino, seleccion  FROM gs_list_sino  ORDER BY id_sino";

   $this->fecha_retiro = $old_value_fecha_retiro;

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
              $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_concepto_laboral_mob']['Lookup_enfermedad_comun'][] = $rs->fields[0];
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
   $enfermedad_comun_look = ""; 
   $todox = str_replace("?#?@?#?", "?#?@ ?#?", trim($nmgp_def_dados)) ; 
   $todo  = explode("?@?", $todox) ; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->enfermedad_comun_1))
          {
              foreach ($this->enfermedad_comun_1 as $tmp_enfermedad_comun)
              {
                  if (trim($tmp_enfermedad_comun) === trim($cadaselect[1])) { $enfermedad_comun_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->enfermedad_comun) === trim($cadaselect[1])) { $enfermedad_comun_look .= $cadaselect[0]; } 
          $x++; 
   }

?>
<input type="hidden" name="enfermedad_comun" value="<?php echo $this->form_encode_input($enfermedad_comun) . "\">" . $enfermedad_comun_look . ""; ?>
<?php } else { ?>
<?php
   $todo = $this->Form_lookup_enfermedad_comun();
   $x = 0 ; 
   $enfermedad_comun_look = ""; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->enfermedad_comun_1))
          {
              foreach ($this->enfermedad_comun_1 as $tmp_enfermedad_comun)
              {
                  if (trim($tmp_enfermedad_comun) === trim($cadaselect[1])) { $enfermedad_comun_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->enfermedad_comun) === trim($cadaselect[1])) { $enfermedad_comun_look .= $cadaselect[0]; } 
          $x++; 
   }
   $x = 0; 
   echo "<span id=\"id_read_on_enfermedad_comun\" class=\"css_enfermedad_comun_line\" style=\"" .  $sStyleReadLab_enfermedad_comun . "\">" . $this->form_format_readonly("enfermedad_comun", $this->form_encode_input($enfermedad_comun_look)) . "</span><span id=\"id_read_off_enfermedad_comun\" class=\"css_read_off_enfermedad_comun css_enfermedad_comun_line\" style=\"" . $sStyleReadInp_enfermedad_comun . "\">";
   echo "<div id=\"idAjaxRadio_enfermedad_comun\" class=\"css_enfermedad_comun_line\" style=\"display: inline-block\">\r\n";
   $y = 0 ; 
   echo "<table cellspacing=0 cellpadding=0 border=0>\r\n";
   echo " <tr>\r\n";
   while (!empty($todo[$x])) 
   {
          $cadaradio = explode("?#?", $todo[$x]) ; 
          if ($cadaradio[1] == "@ ") {$cadaradio[1]= trim($cadaradio[1]); } ; 
          if ($y == 3)
          {
              echo " </tr>\r\n";
              echo " <tr>\r\n";
              $y = 0;
          }
          echo "  <td class=\"scFormDataFontOdd css_enfermedad_comun_line\">\r\n";
          $tempOptionId = "id-opt-enfermedad_comun-" . $x;
          echo "    <input id=\"" . $tempOptionId . "\" type=radio name=\"enfermedad_comun\" value=\"$cadaradio[1]\" class=\"sc-ui-radio-enfermedad_comun sc-ui-radio-enfermedad_comun\"";
          if (trim($this->enfermedad_comun) === trim($cadaradio[1])) 
          { 
              echo " checked" ; 
          } 
          if (strtoupper($cadaradio[2]) == "S") 
          { 
              if (empty($this->enfermedad_comun)) 
              { 
                  echo " checked" ; 
              } 
          } 
          echo "  onClick=\"" . $sCheckInsert . "\" >" ; 
          echo "<label for=\"" . $tempOptionId . "\">" . $cadaradio[0] . "</label>";
          $x++ ; 
          $y++ ; 
          echo "  </font></td>\r\n";
   } 
   echo " </tr>\r\n";
   echo "</table>";
   echo "</div>\r\n";
   echo "</span>";
?> 
<?php  }?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_enfermedad_comun_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_enfermedad_comun_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['obs_comun']))
    {
        $this->nm_new_label['obs_comun'] = "";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $obs_comun = $this->obs_comun;
   $sStyleHidden_obs_comun = '';
   if (isset($this->nmgp_cmp_hidden['obs_comun']) && $this->nmgp_cmp_hidden['obs_comun'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['obs_comun']);
       $sStyleHidden_obs_comun = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_obs_comun = 'display: none;';
   $sStyleReadInp_obs_comun = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['obs_comun']) && $this->nmgp_cmp_readonly['obs_comun'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['obs_comun']);
       $sStyleReadLab_obs_comun = '';
       $sStyleReadInp_obs_comun = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['obs_comun']) && $this->nmgp_cmp_hidden['obs_comun'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="obs_comun" value="<?php echo $this->form_encode_input($obs_comun) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_obs_comun_line" id="hidden_field_data_obs_comun" style="<?php echo $sStyleHidden_obs_comun; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_obs_comun_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_obs_comun_label" style=""><span id="id_label_obs_comun"><?php echo $this->nm_new_label['obs_comun']; ?></span></span><br>
<?php
$obs_comun_val = str_replace('<br />', '__SC_BREAK_LINE__', nl2br($obs_comun));

?>

<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["obs_comun"]) &&  $this->nmgp_cmp_readonly["obs_comun"] == "on") { 

 ?>
<input type="hidden" name="obs_comun" value="<?php echo $this->form_encode_input($obs_comun) . "\">" . $obs_comun_val . ""; ?>
<?php } else { ?>
<span id="id_read_on_obs_comun" class="sc-ui-readonly-obs_comun css_obs_comun_line" style="<?php echo $sStyleReadLab_obs_comun; ?>"><?php echo $this->form_format_readonly("obs_comun", $this->form_encode_input($obs_comun_val)); ?></span><span id="id_read_off_obs_comun" class="css_read_off_obs_comun<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_obs_comun; ?>">
 <textarea class="sc-js-input scFormObjectOdd css_obs_comun_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="white-space: pre-wrap;" name="obs_comun" id="id_sc_field_obs_comun" rows="2" cols="50"
 alt="{datatype: 'text', maxLength: 32767, allowedChars: '<?php echo $this->allowedCharsCharset("") ?>', lettersCase: '', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" >
<?php echo $obs_comun; ?>
</textarea>
</span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_obs_comun_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_obs_comun_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['fecha_retiro']))
    {
        $this->nm_new_label['fecha_retiro'] = "Fecha Retiro";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $fecha_retiro = $this->fecha_retiro;
   $sStyleHidden_fecha_retiro = '';
   if (isset($this->nmgp_cmp_hidden['fecha_retiro']) && $this->nmgp_cmp_hidden['fecha_retiro'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['fecha_retiro']);
       $sStyleHidden_fecha_retiro = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_fecha_retiro = 'display: none;';
   $sStyleReadInp_fecha_retiro = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['fecha_retiro']) && $this->nmgp_cmp_readonly['fecha_retiro'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['fecha_retiro']);
       $sStyleReadLab_fecha_retiro = '';
       $sStyleReadInp_fecha_retiro = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['fecha_retiro']) && $this->nmgp_cmp_hidden['fecha_retiro'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="fecha_retiro" value="<?php echo $this->form_encode_input($fecha_retiro) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_fecha_retiro_line" id="hidden_field_data_fecha_retiro" style="<?php echo $sStyleHidden_fecha_retiro; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_fecha_retiro_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_fecha_retiro_label" style=""><span id="id_label_fecha_retiro"><?php echo $this->nm_new_label['fecha_retiro']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["fecha_retiro"]) &&  $this->nmgp_cmp_readonly["fecha_retiro"] == "on") { 

 ?>
<input type="hidden" name="fecha_retiro" value="<?php echo $this->form_encode_input($fecha_retiro) . "\">" . $fecha_retiro . ""; ?>
<?php } else { ?>
<span id="id_read_on_fecha_retiro" class="sc-ui-readonly-fecha_retiro css_fecha_retiro_line" style="<?php echo $sStyleReadLab_fecha_retiro; ?>"><?php echo $this->form_format_readonly("fecha_retiro", $this->form_encode_input($fecha_retiro)); ?></span><span id="id_read_off_fecha_retiro" class="css_read_off_fecha_retiro<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_fecha_retiro; ?>"><?php
$tmp_form_data = $this->field_config['fecha_retiro']['date_format'];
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

 <input class="sc-js-input scFormObjectOdd css_fecha_retiro_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_fecha_retiro" type=text name="fecha_retiro" value="<?php echo $this->form_encode_input($fecha_retiro) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=10"; } ?> alt="{datatype: 'date', dateSep: '<?php echo $this->field_config['fecha_retiro']['date_sep']; ?>', dateFormat: '<?php echo $this->field_config['fecha_retiro']['date_format']; ?>', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span>
&nbsp;<span class="scFormDataHelpOdd"><?php echo $tmp_form_data; ?></span></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_fecha_retiro_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_fecha_retiro_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 






<?php $sStyleHidden_fecha_retiro_dumb = ('' == $sStyleHidden_fecha_retiro) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_fecha_retiro_dumb" style="<?php echo $sStyleHidden_fecha_retiro_dumb; ?>"></TD>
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
    if (!isset($this->nm_new_label['observaciones_concepto']))
    {
        $this->nm_new_label['observaciones_concepto'] = "Observaciones al concepto médico ocupacional";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $observaciones_concepto = $this->observaciones_concepto;
   $sStyleHidden_observaciones_concepto = '';
   if (isset($this->nmgp_cmp_hidden['observaciones_concepto']) && $this->nmgp_cmp_hidden['observaciones_concepto'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['observaciones_concepto']);
       $sStyleHidden_observaciones_concepto = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_observaciones_concepto = 'display: none;';
   $sStyleReadInp_observaciones_concepto = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['observaciones_concepto']) && $this->nmgp_cmp_readonly['observaciones_concepto'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['observaciones_concepto']);
       $sStyleReadLab_observaciones_concepto = '';
       $sStyleReadInp_observaciones_concepto = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['observaciones_concepto']) && $this->nmgp_cmp_hidden['observaciones_concepto'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="observaciones_concepto" value="<?php echo $this->form_encode_input($observaciones_concepto) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_observaciones_concepto_line" id="hidden_field_data_observaciones_concepto" style="<?php echo $sStyleHidden_observaciones_concepto; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_observaciones_concepto_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_observaciones_concepto_label" style=""><span id="id_label_observaciones_concepto"><?php echo $this->nm_new_label['observaciones_concepto']; ?></span></span><br>
<?php
$observaciones_concepto_val = str_replace('<br />', '__SC_BREAK_LINE__', nl2br($observaciones_concepto));

?>

<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["observaciones_concepto"]) &&  $this->nmgp_cmp_readonly["observaciones_concepto"] == "on") { 

 ?>
<input type="hidden" name="observaciones_concepto" value="<?php echo $this->form_encode_input($observaciones_concepto) . "\">" . $observaciones_concepto_val . ""; ?>
<?php } else { ?>
<span id="id_read_on_observaciones_concepto" class="sc-ui-readonly-observaciones_concepto css_observaciones_concepto_line" style="<?php echo $sStyleReadLab_observaciones_concepto; ?>"><?php echo $this->form_format_readonly("observaciones_concepto", $this->form_encode_input($observaciones_concepto_val)); ?></span><span id="id_read_off_observaciones_concepto" class="css_read_off_observaciones_concepto<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_observaciones_concepto; ?>">
 <textarea class="sc-js-input scFormObjectOdd css_observaciones_concepto_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="white-space: pre-wrap;" name="observaciones_concepto" id="id_sc_field_observaciones_concepto" rows="2" cols="50"
 alt="{datatype: 'text', maxLength: 32767, allowedChars: '<?php echo $this->allowedCharsCharset("") ?>', lettersCase: '', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" >
<?php echo $observaciones_concepto; ?>
</textarea>
</span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_observaciones_concepto_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_observaciones_concepto_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 






<?php $sStyleHidden_observaciones_concepto_dumb = ('' == $sStyleHidden_observaciones_concepto) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_observaciones_concepto_dumb" style="<?php echo $sStyleHidden_observaciones_concepto_dumb; ?>"></TD>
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
       <TD align="" valign="" class="scFormBlockFont">Requisitos de Salud</TD>
       
      </TR>
     </TABLE>
    </TD>




   </tr>
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['requ_alturas']))
    {
        $this->nm_new_label['requ_alturas'] = "Para trabajar en alturas";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $requ_alturas = $this->requ_alturas;
   $sStyleHidden_requ_alturas = '';
   if (isset($this->nmgp_cmp_hidden['requ_alturas']) && $this->nmgp_cmp_hidden['requ_alturas'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['requ_alturas']);
       $sStyleHidden_requ_alturas = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_requ_alturas = 'display: none;';
   $sStyleReadInp_requ_alturas = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['requ_alturas']) && $this->nmgp_cmp_readonly['requ_alturas'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['requ_alturas']);
       $sStyleReadLab_requ_alturas = '';
       $sStyleReadInp_requ_alturas = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['requ_alturas']) && $this->nmgp_cmp_hidden['requ_alturas'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="requ_alturas" value="<?php echo $this->form_encode_input($requ_alturas) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_requ_alturas_line" id="hidden_field_data_requ_alturas" style="<?php echo $sStyleHidden_requ_alturas; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_requ_alturas_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_requ_alturas_label" style=""><span id="id_label_requ_alturas"><?php echo $this->nm_new_label['requ_alturas']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["requ_alturas"]) &&  $this->nmgp_cmp_readonly["requ_alturas"] == "on") { 
 
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_concepto_laboral_mob']['Lookup_requ_alturas']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_concepto_laboral_mob']['Lookup_requ_alturas'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_concepto_laboral_mob']['Lookup_requ_alturas']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_concepto_laboral_mob']['Lookup_requ_alturas'] = array(); 
}
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_concepto_laboral_mob']['Lookup_requ_alturas']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_concepto_laboral_mob']['Lookup_requ_alturas'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_concepto_laboral_mob']['Lookup_requ_alturas']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_concepto_laboral_mob']['Lookup_requ_alturas'] = array(); 
    }

   $old_value_fecha_retiro = $this->fecha_retiro;
   $this->nm_tira_formatacao();
   $this->nm_converte_datas(false);


   $unformatted_value_fecha_retiro = $this->fecha_retiro;

   $dejar_fumar_val_str = "";
   if (!empty($this->dejar_fumar))
   {
       if (is_array($this->dejar_fumar))
       {
           $Tmp_array = $this->dejar_fumar;
       }
       else
       {
           $Tmp_array = explode(";", $this->dejar_fumar);
       }
       $dejar_fumar_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $dejar_fumar_val_str)
          {
             $dejar_fumar_val_str .= ", ";
          }
          $dejar_fumar_val_str .= $Tmp_val_cmp;
       }
   }
   $habitos_saludables_val_str = "";
   if (!empty($this->habitos_saludables))
   {
       if (is_array($this->habitos_saludables))
       {
           $Tmp_array = $this->habitos_saludables;
       }
       else
       {
           $Tmp_array = explode(";", $this->habitos_saludables);
       }
       $habitos_saludables_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $habitos_saludables_val_str)
          {
             $habitos_saludables_val_str .= ", ";
          }
          $habitos_saludables_val_str .= $Tmp_val_cmp;
       }
   }
   $fortaleci_muscular_val_str = "";
   if (!empty($this->fortaleci_muscular))
   {
       if (is_array($this->fortaleci_muscular))
       {
           $Tmp_array = $this->fortaleci_muscular;
       }
       else
       {
           $Tmp_array = explode(";", $this->fortaleci_muscular);
       }
       $fortaleci_muscular_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $fortaleci_muscular_val_str)
          {
             $fortaleci_muscular_val_str .= ", ";
          }
          $fortaleci_muscular_val_str .= $Tmp_val_cmp;
       }
   }
   $control_peso_val_str = "";
   if (!empty($this->control_peso))
   {
       if (is_array($this->control_peso))
       {
           $Tmp_array = $this->control_peso;
       }
       else
       {
           $Tmp_array = explode(";", $this->control_peso);
       }
       $control_peso_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $control_peso_val_str)
          {
             $control_peso_val_str .= ", ";
          }
          $control_peso_val_str .= $Tmp_val_cmp;
       }
   }
   $acti_fisica_val_str = "";
   if (!empty($this->acti_fisica))
   {
       if (is_array($this->acti_fisica))
       {
           $Tmp_array = $this->acti_fisica;
       }
       else
       {
           $Tmp_array = explode(";", $this->acti_fisica);
       }
       $acti_fisica_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $acti_fisica_val_str)
          {
             $acti_fisica_val_str .= ", ";
          }
          $acti_fisica_val_str .= $Tmp_val_cmp;
       }
   }
   $hacer_deporte_val_str = "";
   if (!empty($this->hacer_deporte))
   {
       if (is_array($this->hacer_deporte))
       {
           $Tmp_array = $this->hacer_deporte;
       }
       else
       {
           $Tmp_array = explode(";", $this->hacer_deporte);
       }
       $hacer_deporte_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $hacer_deporte_val_str)
          {
             $hacer_deporte_val_str .= ", ";
          }
          $hacer_deporte_val_str .= $Tmp_val_cmp;
       }
   }
   $dejar_alcohol_val_str = "";
   if (!empty($this->dejar_alcohol))
   {
       if (is_array($this->dejar_alcohol))
       {
           $Tmp_array = $this->dejar_alcohol;
       }
       else
       {
           $Tmp_array = explode(";", $this->dejar_alcohol);
       }
       $dejar_alcohol_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $dejar_alcohol_val_str)
          {
             $dejar_alcohol_val_str .= ", ";
          }
          $dejar_alcohol_val_str .= $Tmp_val_cmp;
       }
   }
   $dieta_val_str = "";
   if (!empty($this->dieta))
   {
       if (is_array($this->dieta))
       {
           $Tmp_array = $this->dieta;
       }
       else
       {
           $Tmp_array = explode(";", $this->dieta);
       }
       $dieta_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $dieta_val_str)
          {
             $dieta_val_str .= ", ";
          }
          $dieta_val_str .= $Tmp_val_cmp;
       }
   }
   $manejo_medico_val_str = "";
   if (!empty($this->manejo_medico))
   {
       if (is_array($this->manejo_medico))
       {
           $Tmp_array = $this->manejo_medico;
       }
       else
       {
           $Tmp_array = explode(";", $this->manejo_medico);
       }
       $manejo_medico_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $manejo_medico_val_str)
          {
             $manejo_medico_val_str .= ", ";
          }
          $manejo_medico_val_str .= $Tmp_val_cmp;
       }
   }
   $seguimiento_arp_val_str = "";
   if (!empty($this->seguimiento_arp))
   {
       if (is_array($this->seguimiento_arp))
       {
           $Tmp_array = $this->seguimiento_arp;
       }
       else
       {
           $Tmp_array = explode(";", $this->seguimiento_arp);
       }
       $seguimiento_arp_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $seguimiento_arp_val_str)
          {
             $seguimiento_arp_val_str .= ", ";
          }
          $seguimiento_arp_val_str .= $Tmp_val_cmp;
       }
   }
   $remision_eps_val_str = "";
   if (!empty($this->remision_eps))
   {
       if (is_array($this->remision_eps))
       {
           $Tmp_array = $this->remision_eps;
       }
       else
       {
           $Tmp_array = explode(";", $this->remision_eps);
       }
       $remision_eps_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $remision_eps_val_str)
          {
             $remision_eps_val_str .= ", ";
          }
          $remision_eps_val_str .= $Tmp_val_cmp;
       }
   }
   $medias_antivarices_val_str = "";
   if (!empty($this->medias_antivarices))
   {
       if (is_array($this->medias_antivarices))
       {
           $Tmp_array = $this->medias_antivarices;
       }
       else
       {
           $Tmp_array = explode(";", $this->medias_antivarices);
       }
       $medias_antivarices_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $medias_antivarices_val_str)
          {
             $medias_antivarices_val_str .= ", ";
          }
          $medias_antivarices_val_str .= $Tmp_val_cmp;
       }
   }
   $gafas_formuladas_val_str = "";
   if (!empty($this->gafas_formuladas))
   {
       if (is_array($this->gafas_formuladas))
       {
           $Tmp_array = $this->gafas_formuladas;
       }
       else
       {
           $Tmp_array = explode(";", $this->gafas_formuladas);
       }
       $gafas_formuladas_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $gafas_formuladas_val_str)
          {
             $gafas_formuladas_val_str .= ", ";
          }
          $gafas_formuladas_val_str .= $Tmp_val_cmp;
       }
   }
   $correccion_visual_val_str = "";
   if (!empty($this->correccion_visual))
   {
       if (is_array($this->correccion_visual))
       {
           $Tmp_array = $this->correccion_visual;
       }
       else
       {
           $Tmp_array = explode(";", $this->correccion_visual);
       }
       $correccion_visual_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $correccion_visual_val_str)
          {
             $correccion_visual_val_str .= ", ";
          }
          $correccion_visual_val_str .= $Tmp_val_cmp;
       }
   }
   $visual_control_val_str = "";
   if (!empty($this->visual_control))
   {
       if (is_array($this->visual_control))
       {
           $Tmp_array = $this->visual_control;
       }
       else
       {
           $Tmp_array = explode(";", $this->visual_control);
       }
       $visual_control_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $visual_control_val_str)
          {
             $visual_control_val_str .= ", ";
          }
          $visual_control_val_str .= $Tmp_val_cmp;
       }
   }
   $audio_control_val_str = "";
   if (!empty($this->audio_control))
   {
       if (is_array($this->audio_control))
       {
           $Tmp_array = $this->audio_control;
       }
       else
       {
           $Tmp_array = explode(";", $this->audio_control);
       }
       $audio_control_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $audio_control_val_str)
          {
             $audio_control_val_str .= ", ";
          }
          $audio_control_val_str .= $Tmp_val_cmp;
       }
   }
   $espriometria_control_val_str = "";
   if (!empty($this->espriometria_control))
   {
       if (is_array($this->espriometria_control))
       {
           $Tmp_array = $this->espriometria_control;
       }
       else
       {
           $Tmp_array = explode(";", $this->espriometria_control);
       }
       $espriometria_control_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $espriometria_control_val_str)
          {
             $espriometria_control_val_str .= ", ";
          }
          $espriometria_control_val_str .= $Tmp_val_cmp;
       }
   }
   $especialista_val_str = "";
   if (!empty($this->especialista))
   {
       if (is_array($this->especialista))
       {
           $Tmp_array = $this->especialista;
       }
       else
       {
           $Tmp_array = explode(";", $this->especialista);
       }
       $especialista_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $especialista_val_str)
          {
             $especialista_val_str .= ", ";
          }
          $especialista_val_str .= $Tmp_val_cmp;
       }
   }
   $uso_epp_val_str = "";
   if (!empty($this->uso_epp))
   {
       if (is_array($this->uso_epp))
       {
           $Tmp_array = $this->uso_epp;
       }
       else
       {
           $Tmp_array = explode(";", $this->uso_epp);
       }
       $uso_epp_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $uso_epp_val_str)
          {
             $uso_epp_val_str .= ", ";
          }
          $uso_epp_val_str .= $Tmp_val_cmp;
       }
   }
   $sve_visual_val_str = "";
   if (!empty($this->sve_visual))
   {
       if (is_array($this->sve_visual))
       {
           $Tmp_array = $this->sve_visual;
       }
       else
       {
           $Tmp_array = explode(";", $this->sve_visual);
       }
       $sve_visual_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $sve_visual_val_str)
          {
             $sve_visual_val_str .= ", ";
          }
          $sve_visual_val_str .= $Tmp_val_cmp;
       }
   }
   $sve_cardio_val_str = "";
   if (!empty($this->sve_cardio))
   {
       if (is_array($this->sve_cardio))
       {
           $Tmp_array = $this->sve_cardio;
       }
       else
       {
           $Tmp_array = explode(";", $this->sve_cardio);
       }
       $sve_cardio_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $sve_cardio_val_str)
          {
             $sve_cardio_val_str .= ", ";
          }
          $sve_cardio_val_str .= $Tmp_val_cmp;
       }
   }
   $pausa_activa_val_str = "";
   if (!empty($this->pausa_activa))
   {
       if (is_array($this->pausa_activa))
       {
           $Tmp_array = $this->pausa_activa;
       }
       else
       {
           $Tmp_array = explode(";", $this->pausa_activa);
       }
       $pausa_activa_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $pausa_activa_val_str)
          {
             $pausa_activa_val_str .= ", ";
          }
          $pausa_activa_val_str .= $Tmp_val_cmp;
       }
   }
   $sve_osteo_val_str = "";
   if (!empty($this->sve_osteo))
   {
       if (is_array($this->sve_osteo))
       {
           $Tmp_array = $this->sve_osteo;
       }
       else
       {
           $Tmp_array = explode(";", $this->sve_osteo);
       }
       $sve_osteo_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $sve_osteo_val_str)
          {
             $sve_osteo_val_str .= ", ";
          }
          $sve_osteo_val_str .= $Tmp_val_cmp;
       }
   }
   $doble_auditiva_val_str = "";
   if (!empty($this->doble_auditiva))
   {
       if (is_array($this->doble_auditiva))
       {
           $Tmp_array = $this->doble_auditiva;
       }
       else
       {
           $Tmp_array = explode(";", $this->doble_auditiva);
       }
       $doble_auditiva_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $doble_auditiva_val_str)
          {
             $doble_auditiva_val_str .= ", ";
          }
          $doble_auditiva_val_str .= $Tmp_val_cmp;
       }
   }
   $peso_mayor_val_str = "";
   if (!empty($this->peso_mayor))
   {
       if (is_array($this->peso_mayor))
       {
           $Tmp_array = $this->peso_mayor;
       }
       else
       {
           $Tmp_array = explode(";", $this->peso_mayor);
       }
       $peso_mayor_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $peso_mayor_val_str)
          {
             $peso_mayor_val_str .= ", ";
          }
          $peso_mayor_val_str .= $Tmp_val_cmp;
       }
   }
   $capacitacion_val_str = "";
   if (!empty($this->capacitacion))
   {
       if (is_array($this->capacitacion))
       {
           $Tmp_array = $this->capacitacion;
       }
       else
       {
           $Tmp_array = explode(";", $this->capacitacion);
       }
       $capacitacion_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $capacitacion_val_str)
          {
             $capacitacion_val_str .= ", ";
          }
          $capacitacion_val_str .= $Tmp_val_cmp;
       }
   }
   $revision_puesto_val_str = "";
   if (!empty($this->revision_puesto))
   {
       if (is_array($this->revision_puesto))
       {
           $Tmp_array = $this->revision_puesto;
       }
       else
       {
           $Tmp_array = explode(";", $this->revision_puesto);
       }
       $revision_puesto_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $revision_puesto_val_str)
          {
             $revision_puesto_val_str .= ", ";
          }
          $revision_puesto_val_str .= $Tmp_val_cmp;
       }
   }
   $reubicacion_val_str = "";
   if (!empty($this->reubicacion))
   {
       if (is_array($this->reubicacion))
       {
           $Tmp_array = $this->reubicacion;
       }
       else
       {
           $Tmp_array = explode(";", $this->reubicacion);
       }
       $reubicacion_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $reubicacion_val_str)
          {
             $reubicacion_val_str .= ", ";
          }
          $reubicacion_val_str .= $Tmp_val_cmp;
       }
   }
   $sve_auditivo_val_str = "";
   if (!empty($this->sve_auditivo))
   {
       if (is_array($this->sve_auditivo))
       {
           $Tmp_array = $this->sve_auditivo;
       }
       else
       {
           $Tmp_array = explode(";", $this->sve_auditivo);
       }
       $sve_auditivo_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $sve_auditivo_val_str)
          {
             $sve_auditivo_val_str .= ", ";
          }
          $sve_auditivo_val_str .= $Tmp_val_cmp;
       }
   }
   $otros_val_str = "";
   if (!empty($this->otros))
   {
       if (is_array($this->otros))
       {
           $Tmp_array = $this->otros;
       }
       else
       {
           $Tmp_array = explode(";", $this->otros);
       }
       $otros_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $otros_val_str)
          {
             $otros_val_str .= ", ";
          }
          $otros_val_str .= $Tmp_val_cmp;
       }
   }
   $nm_comando = "SELECT id_sino, estado FROM gs_list_sinoaplazado ORDER BY id_sino";

   $this->fecha_retiro = $old_value_fecha_retiro;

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
              $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_concepto_laboral_mob']['Lookup_requ_alturas'][] = $rs->fields[0];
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
   $requ_alturas_look = ""; 
   $todox = str_replace("?#?@?#?", "?#?@ ?#?", trim($nmgp_def_dados)) ; 
   $todo  = explode("?@?", $todox) ; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->requ_alturas_1))
          {
              foreach ($this->requ_alturas_1 as $tmp_requ_alturas)
              {
                  if (trim($tmp_requ_alturas) === trim($cadaselect[1])) { $requ_alturas_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->requ_alturas) === trim($cadaselect[1])) { $requ_alturas_look .= $cadaselect[0]; } 
          $x++; 
   }

?>
<input type="hidden" name="requ_alturas" value="<?php echo $this->form_encode_input($requ_alturas) . "\">" . $requ_alturas_look . ""; ?>
<?php } else { ?>
<?php
   $todo = $this->Form_lookup_requ_alturas();
   $x = 0 ; 
   $requ_alturas_look = ""; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->requ_alturas_1))
          {
              foreach ($this->requ_alturas_1 as $tmp_requ_alturas)
              {
                  if (trim($tmp_requ_alturas) === trim($cadaselect[1])) { $requ_alturas_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->requ_alturas) === trim($cadaselect[1])) { $requ_alturas_look .= $cadaselect[0]; } 
          $x++; 
   }
   $x = 0; 
   echo "<span id=\"id_read_on_requ_alturas\" class=\"css_requ_alturas_line\" style=\"" .  $sStyleReadLab_requ_alturas . "\">" . $this->form_format_readonly("requ_alturas", $this->form_encode_input($requ_alturas_look)) . "</span><span id=\"id_read_off_requ_alturas\" class=\"css_read_off_requ_alturas css_requ_alturas_line\" style=\"" . $sStyleReadInp_requ_alturas . "\">";
   echo "<div id=\"idAjaxRadio_requ_alturas\" class=\"css_requ_alturas_line\" style=\"display: inline-block\">\r\n";
   $y = 0 ; 
   echo "<table cellspacing=0 cellpadding=0 border=0>\r\n";
   echo " <tr>\r\n";
   while (!empty($todo[$x])) 
   {
          $cadaradio = explode("?#?", $todo[$x]) ; 
          if ($cadaradio[1] == "@ ") {$cadaradio[1]= trim($cadaradio[1]); } ; 
          if ($y == 2)
          {
              echo " </tr>\r\n";
              echo " <tr>\r\n";
              $y = 0;
          }
          echo "  <td class=\"scFormDataFontOdd css_requ_alturas_line\">\r\n";
          $tempOptionId = "id-opt-requ_alturas-" . $x;
          echo "    <input id=\"" . $tempOptionId . "\" type=radio name=\"requ_alturas\" value=\"$cadaradio[1]\" class=\"sc-ui-radio-requ_alturas sc-ui-radio-requ_alturas\"";
          if (trim($this->requ_alturas) === trim($cadaradio[1])) 
          { 
              echo " checked" ; 
          } 
          if (strtoupper($cadaradio[2]) == "S") 
          { 
              if (empty($this->requ_alturas)) 
              { 
                  echo " checked" ; 
              } 
          } 
          echo "  onClick=\"" . $sCheckInsert . "\" >" ; 
          echo "<label for=\"" . $tempOptionId . "\">" . $cadaradio[0] . "</label>";
          $x++ ; 
          $y++ ; 
          echo "  </font></td>\r\n";
   } 
   echo " </tr>\r\n";
   echo "</table>";
   echo "</div>\r\n";
   echo "</span>";
?> 
<?php  }?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_requ_alturas_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_requ_alturas_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['obs_alturas']))
    {
        $this->nm_new_label['obs_alturas'] = "";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $obs_alturas = $this->obs_alturas;
   $sStyleHidden_obs_alturas = '';
   if (isset($this->nmgp_cmp_hidden['obs_alturas']) && $this->nmgp_cmp_hidden['obs_alturas'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['obs_alturas']);
       $sStyleHidden_obs_alturas = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_obs_alturas = 'display: none;';
   $sStyleReadInp_obs_alturas = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['obs_alturas']) && $this->nmgp_cmp_readonly['obs_alturas'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['obs_alturas']);
       $sStyleReadLab_obs_alturas = '';
       $sStyleReadInp_obs_alturas = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['obs_alturas']) && $this->nmgp_cmp_hidden['obs_alturas'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="obs_alturas" value="<?php echo $this->form_encode_input($obs_alturas) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_obs_alturas_line" id="hidden_field_data_obs_alturas" style="<?php echo $sStyleHidden_obs_alturas; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_obs_alturas_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_obs_alturas_label" style=""><span id="id_label_obs_alturas"><?php echo $this->nm_new_label['obs_alturas']; ?></span></span><br>
<?php
$obs_alturas_val = str_replace('<br />', '__SC_BREAK_LINE__', nl2br($obs_alturas));

?>

<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["obs_alturas"]) &&  $this->nmgp_cmp_readonly["obs_alturas"] == "on") { 

 ?>
<input type="hidden" name="obs_alturas" value="<?php echo $this->form_encode_input($obs_alturas) . "\">" . $obs_alturas_val . ""; ?>
<?php } else { ?>
<span id="id_read_on_obs_alturas" class="sc-ui-readonly-obs_alturas css_obs_alturas_line" style="<?php echo $sStyleReadLab_obs_alturas; ?>"><?php echo $this->form_format_readonly("obs_alturas", $this->form_encode_input($obs_alturas_val)); ?></span><span id="id_read_off_obs_alturas" class="css_read_off_obs_alturas<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_obs_alturas; ?>">
 <textarea class="sc-js-input scFormObjectOdd css_obs_alturas_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="white-space: pre-wrap;" name="obs_alturas" id="id_sc_field_obs_alturas" rows="2" cols="50"
 alt="{datatype: 'text', maxLength: 32767, allowedChars: '<?php echo $this->allowedCharsCharset("") ?>', lettersCase: '', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" >
<?php echo $obs_alturas; ?>
</textarea>
</span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_obs_alturas_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_obs_alturas_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['requ_confinados']))
    {
        $this->nm_new_label['requ_confinados'] = "Para trabajar en espacios confinados";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $requ_confinados = $this->requ_confinados;
   $sStyleHidden_requ_confinados = '';
   if (isset($this->nmgp_cmp_hidden['requ_confinados']) && $this->nmgp_cmp_hidden['requ_confinados'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['requ_confinados']);
       $sStyleHidden_requ_confinados = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_requ_confinados = 'display: none;';
   $sStyleReadInp_requ_confinados = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['requ_confinados']) && $this->nmgp_cmp_readonly['requ_confinados'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['requ_confinados']);
       $sStyleReadLab_requ_confinados = '';
       $sStyleReadInp_requ_confinados = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['requ_confinados']) && $this->nmgp_cmp_hidden['requ_confinados'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="requ_confinados" value="<?php echo $this->form_encode_input($requ_confinados) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_requ_confinados_line" id="hidden_field_data_requ_confinados" style="<?php echo $sStyleHidden_requ_confinados; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_requ_confinados_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_requ_confinados_label" style=""><span id="id_label_requ_confinados"><?php echo $this->nm_new_label['requ_confinados']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["requ_confinados"]) &&  $this->nmgp_cmp_readonly["requ_confinados"] == "on") { 
 
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_concepto_laboral_mob']['Lookup_requ_confinados']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_concepto_laboral_mob']['Lookup_requ_confinados'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_concepto_laboral_mob']['Lookup_requ_confinados']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_concepto_laboral_mob']['Lookup_requ_confinados'] = array(); 
}
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_concepto_laboral_mob']['Lookup_requ_confinados']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_concepto_laboral_mob']['Lookup_requ_confinados'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_concepto_laboral_mob']['Lookup_requ_confinados']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_concepto_laboral_mob']['Lookup_requ_confinados'] = array(); 
    }

   $old_value_fecha_retiro = $this->fecha_retiro;
   $this->nm_tira_formatacao();
   $this->nm_converte_datas(false);


   $unformatted_value_fecha_retiro = $this->fecha_retiro;

   $dejar_fumar_val_str = "";
   if (!empty($this->dejar_fumar))
   {
       if (is_array($this->dejar_fumar))
       {
           $Tmp_array = $this->dejar_fumar;
       }
       else
       {
           $Tmp_array = explode(";", $this->dejar_fumar);
       }
       $dejar_fumar_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $dejar_fumar_val_str)
          {
             $dejar_fumar_val_str .= ", ";
          }
          $dejar_fumar_val_str .= $Tmp_val_cmp;
       }
   }
   $habitos_saludables_val_str = "";
   if (!empty($this->habitos_saludables))
   {
       if (is_array($this->habitos_saludables))
       {
           $Tmp_array = $this->habitos_saludables;
       }
       else
       {
           $Tmp_array = explode(";", $this->habitos_saludables);
       }
       $habitos_saludables_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $habitos_saludables_val_str)
          {
             $habitos_saludables_val_str .= ", ";
          }
          $habitos_saludables_val_str .= $Tmp_val_cmp;
       }
   }
   $fortaleci_muscular_val_str = "";
   if (!empty($this->fortaleci_muscular))
   {
       if (is_array($this->fortaleci_muscular))
       {
           $Tmp_array = $this->fortaleci_muscular;
       }
       else
       {
           $Tmp_array = explode(";", $this->fortaleci_muscular);
       }
       $fortaleci_muscular_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $fortaleci_muscular_val_str)
          {
             $fortaleci_muscular_val_str .= ", ";
          }
          $fortaleci_muscular_val_str .= $Tmp_val_cmp;
       }
   }
   $control_peso_val_str = "";
   if (!empty($this->control_peso))
   {
       if (is_array($this->control_peso))
       {
           $Tmp_array = $this->control_peso;
       }
       else
       {
           $Tmp_array = explode(";", $this->control_peso);
       }
       $control_peso_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $control_peso_val_str)
          {
             $control_peso_val_str .= ", ";
          }
          $control_peso_val_str .= $Tmp_val_cmp;
       }
   }
   $acti_fisica_val_str = "";
   if (!empty($this->acti_fisica))
   {
       if (is_array($this->acti_fisica))
       {
           $Tmp_array = $this->acti_fisica;
       }
       else
       {
           $Tmp_array = explode(";", $this->acti_fisica);
       }
       $acti_fisica_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $acti_fisica_val_str)
          {
             $acti_fisica_val_str .= ", ";
          }
          $acti_fisica_val_str .= $Tmp_val_cmp;
       }
   }
   $hacer_deporte_val_str = "";
   if (!empty($this->hacer_deporte))
   {
       if (is_array($this->hacer_deporte))
       {
           $Tmp_array = $this->hacer_deporte;
       }
       else
       {
           $Tmp_array = explode(";", $this->hacer_deporte);
       }
       $hacer_deporte_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $hacer_deporte_val_str)
          {
             $hacer_deporte_val_str .= ", ";
          }
          $hacer_deporte_val_str .= $Tmp_val_cmp;
       }
   }
   $dejar_alcohol_val_str = "";
   if (!empty($this->dejar_alcohol))
   {
       if (is_array($this->dejar_alcohol))
       {
           $Tmp_array = $this->dejar_alcohol;
       }
       else
       {
           $Tmp_array = explode(";", $this->dejar_alcohol);
       }
       $dejar_alcohol_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $dejar_alcohol_val_str)
          {
             $dejar_alcohol_val_str .= ", ";
          }
          $dejar_alcohol_val_str .= $Tmp_val_cmp;
       }
   }
   $dieta_val_str = "";
   if (!empty($this->dieta))
   {
       if (is_array($this->dieta))
       {
           $Tmp_array = $this->dieta;
       }
       else
       {
           $Tmp_array = explode(";", $this->dieta);
       }
       $dieta_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $dieta_val_str)
          {
             $dieta_val_str .= ", ";
          }
          $dieta_val_str .= $Tmp_val_cmp;
       }
   }
   $manejo_medico_val_str = "";
   if (!empty($this->manejo_medico))
   {
       if (is_array($this->manejo_medico))
       {
           $Tmp_array = $this->manejo_medico;
       }
       else
       {
           $Tmp_array = explode(";", $this->manejo_medico);
       }
       $manejo_medico_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $manejo_medico_val_str)
          {
             $manejo_medico_val_str .= ", ";
          }
          $manejo_medico_val_str .= $Tmp_val_cmp;
       }
   }
   $seguimiento_arp_val_str = "";
   if (!empty($this->seguimiento_arp))
   {
       if (is_array($this->seguimiento_arp))
       {
           $Tmp_array = $this->seguimiento_arp;
       }
       else
       {
           $Tmp_array = explode(";", $this->seguimiento_arp);
       }
       $seguimiento_arp_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $seguimiento_arp_val_str)
          {
             $seguimiento_arp_val_str .= ", ";
          }
          $seguimiento_arp_val_str .= $Tmp_val_cmp;
       }
   }
   $remision_eps_val_str = "";
   if (!empty($this->remision_eps))
   {
       if (is_array($this->remision_eps))
       {
           $Tmp_array = $this->remision_eps;
       }
       else
       {
           $Tmp_array = explode(";", $this->remision_eps);
       }
       $remision_eps_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $remision_eps_val_str)
          {
             $remision_eps_val_str .= ", ";
          }
          $remision_eps_val_str .= $Tmp_val_cmp;
       }
   }
   $medias_antivarices_val_str = "";
   if (!empty($this->medias_antivarices))
   {
       if (is_array($this->medias_antivarices))
       {
           $Tmp_array = $this->medias_antivarices;
       }
       else
       {
           $Tmp_array = explode(";", $this->medias_antivarices);
       }
       $medias_antivarices_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $medias_antivarices_val_str)
          {
             $medias_antivarices_val_str .= ", ";
          }
          $medias_antivarices_val_str .= $Tmp_val_cmp;
       }
   }
   $gafas_formuladas_val_str = "";
   if (!empty($this->gafas_formuladas))
   {
       if (is_array($this->gafas_formuladas))
       {
           $Tmp_array = $this->gafas_formuladas;
       }
       else
       {
           $Tmp_array = explode(";", $this->gafas_formuladas);
       }
       $gafas_formuladas_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $gafas_formuladas_val_str)
          {
             $gafas_formuladas_val_str .= ", ";
          }
          $gafas_formuladas_val_str .= $Tmp_val_cmp;
       }
   }
   $correccion_visual_val_str = "";
   if (!empty($this->correccion_visual))
   {
       if (is_array($this->correccion_visual))
       {
           $Tmp_array = $this->correccion_visual;
       }
       else
       {
           $Tmp_array = explode(";", $this->correccion_visual);
       }
       $correccion_visual_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $correccion_visual_val_str)
          {
             $correccion_visual_val_str .= ", ";
          }
          $correccion_visual_val_str .= $Tmp_val_cmp;
       }
   }
   $visual_control_val_str = "";
   if (!empty($this->visual_control))
   {
       if (is_array($this->visual_control))
       {
           $Tmp_array = $this->visual_control;
       }
       else
       {
           $Tmp_array = explode(";", $this->visual_control);
       }
       $visual_control_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $visual_control_val_str)
          {
             $visual_control_val_str .= ", ";
          }
          $visual_control_val_str .= $Tmp_val_cmp;
       }
   }
   $audio_control_val_str = "";
   if (!empty($this->audio_control))
   {
       if (is_array($this->audio_control))
       {
           $Tmp_array = $this->audio_control;
       }
       else
       {
           $Tmp_array = explode(";", $this->audio_control);
       }
       $audio_control_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $audio_control_val_str)
          {
             $audio_control_val_str .= ", ";
          }
          $audio_control_val_str .= $Tmp_val_cmp;
       }
   }
   $espriometria_control_val_str = "";
   if (!empty($this->espriometria_control))
   {
       if (is_array($this->espriometria_control))
       {
           $Tmp_array = $this->espriometria_control;
       }
       else
       {
           $Tmp_array = explode(";", $this->espriometria_control);
       }
       $espriometria_control_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $espriometria_control_val_str)
          {
             $espriometria_control_val_str .= ", ";
          }
          $espriometria_control_val_str .= $Tmp_val_cmp;
       }
   }
   $especialista_val_str = "";
   if (!empty($this->especialista))
   {
       if (is_array($this->especialista))
       {
           $Tmp_array = $this->especialista;
       }
       else
       {
           $Tmp_array = explode(";", $this->especialista);
       }
       $especialista_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $especialista_val_str)
          {
             $especialista_val_str .= ", ";
          }
          $especialista_val_str .= $Tmp_val_cmp;
       }
   }
   $uso_epp_val_str = "";
   if (!empty($this->uso_epp))
   {
       if (is_array($this->uso_epp))
       {
           $Tmp_array = $this->uso_epp;
       }
       else
       {
           $Tmp_array = explode(";", $this->uso_epp);
       }
       $uso_epp_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $uso_epp_val_str)
          {
             $uso_epp_val_str .= ", ";
          }
          $uso_epp_val_str .= $Tmp_val_cmp;
       }
   }
   $sve_visual_val_str = "";
   if (!empty($this->sve_visual))
   {
       if (is_array($this->sve_visual))
       {
           $Tmp_array = $this->sve_visual;
       }
       else
       {
           $Tmp_array = explode(";", $this->sve_visual);
       }
       $sve_visual_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $sve_visual_val_str)
          {
             $sve_visual_val_str .= ", ";
          }
          $sve_visual_val_str .= $Tmp_val_cmp;
       }
   }
   $sve_cardio_val_str = "";
   if (!empty($this->sve_cardio))
   {
       if (is_array($this->sve_cardio))
       {
           $Tmp_array = $this->sve_cardio;
       }
       else
       {
           $Tmp_array = explode(";", $this->sve_cardio);
       }
       $sve_cardio_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $sve_cardio_val_str)
          {
             $sve_cardio_val_str .= ", ";
          }
          $sve_cardio_val_str .= $Tmp_val_cmp;
       }
   }
   $pausa_activa_val_str = "";
   if (!empty($this->pausa_activa))
   {
       if (is_array($this->pausa_activa))
       {
           $Tmp_array = $this->pausa_activa;
       }
       else
       {
           $Tmp_array = explode(";", $this->pausa_activa);
       }
       $pausa_activa_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $pausa_activa_val_str)
          {
             $pausa_activa_val_str .= ", ";
          }
          $pausa_activa_val_str .= $Tmp_val_cmp;
       }
   }
   $sve_osteo_val_str = "";
   if (!empty($this->sve_osteo))
   {
       if (is_array($this->sve_osteo))
       {
           $Tmp_array = $this->sve_osteo;
       }
       else
       {
           $Tmp_array = explode(";", $this->sve_osteo);
       }
       $sve_osteo_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $sve_osteo_val_str)
          {
             $sve_osteo_val_str .= ", ";
          }
          $sve_osteo_val_str .= $Tmp_val_cmp;
       }
   }
   $doble_auditiva_val_str = "";
   if (!empty($this->doble_auditiva))
   {
       if (is_array($this->doble_auditiva))
       {
           $Tmp_array = $this->doble_auditiva;
       }
       else
       {
           $Tmp_array = explode(";", $this->doble_auditiva);
       }
       $doble_auditiva_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $doble_auditiva_val_str)
          {
             $doble_auditiva_val_str .= ", ";
          }
          $doble_auditiva_val_str .= $Tmp_val_cmp;
       }
   }
   $peso_mayor_val_str = "";
   if (!empty($this->peso_mayor))
   {
       if (is_array($this->peso_mayor))
       {
           $Tmp_array = $this->peso_mayor;
       }
       else
       {
           $Tmp_array = explode(";", $this->peso_mayor);
       }
       $peso_mayor_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $peso_mayor_val_str)
          {
             $peso_mayor_val_str .= ", ";
          }
          $peso_mayor_val_str .= $Tmp_val_cmp;
       }
   }
   $capacitacion_val_str = "";
   if (!empty($this->capacitacion))
   {
       if (is_array($this->capacitacion))
       {
           $Tmp_array = $this->capacitacion;
       }
       else
       {
           $Tmp_array = explode(";", $this->capacitacion);
       }
       $capacitacion_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $capacitacion_val_str)
          {
             $capacitacion_val_str .= ", ";
          }
          $capacitacion_val_str .= $Tmp_val_cmp;
       }
   }
   $revision_puesto_val_str = "";
   if (!empty($this->revision_puesto))
   {
       if (is_array($this->revision_puesto))
       {
           $Tmp_array = $this->revision_puesto;
       }
       else
       {
           $Tmp_array = explode(";", $this->revision_puesto);
       }
       $revision_puesto_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $revision_puesto_val_str)
          {
             $revision_puesto_val_str .= ", ";
          }
          $revision_puesto_val_str .= $Tmp_val_cmp;
       }
   }
   $reubicacion_val_str = "";
   if (!empty($this->reubicacion))
   {
       if (is_array($this->reubicacion))
       {
           $Tmp_array = $this->reubicacion;
       }
       else
       {
           $Tmp_array = explode(";", $this->reubicacion);
       }
       $reubicacion_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $reubicacion_val_str)
          {
             $reubicacion_val_str .= ", ";
          }
          $reubicacion_val_str .= $Tmp_val_cmp;
       }
   }
   $sve_auditivo_val_str = "";
   if (!empty($this->sve_auditivo))
   {
       if (is_array($this->sve_auditivo))
       {
           $Tmp_array = $this->sve_auditivo;
       }
       else
       {
           $Tmp_array = explode(";", $this->sve_auditivo);
       }
       $sve_auditivo_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $sve_auditivo_val_str)
          {
             $sve_auditivo_val_str .= ", ";
          }
          $sve_auditivo_val_str .= $Tmp_val_cmp;
       }
   }
   $otros_val_str = "";
   if (!empty($this->otros))
   {
       if (is_array($this->otros))
       {
           $Tmp_array = $this->otros;
       }
       else
       {
           $Tmp_array = explode(";", $this->otros);
       }
       $otros_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $otros_val_str)
          {
             $otros_val_str .= ", ";
          }
          $otros_val_str .= $Tmp_val_cmp;
       }
   }
   $nm_comando = "SELECT id_sino, estado FROM gs_list_sinoaplazado ORDER BY id_sino";

   $this->fecha_retiro = $old_value_fecha_retiro;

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
              $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_concepto_laboral_mob']['Lookup_requ_confinados'][] = $rs->fields[0];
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
   $requ_confinados_look = ""; 
   $todox = str_replace("?#?@?#?", "?#?@ ?#?", trim($nmgp_def_dados)) ; 
   $todo  = explode("?@?", $todox) ; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->requ_confinados_1))
          {
              foreach ($this->requ_confinados_1 as $tmp_requ_confinados)
              {
                  if (trim($tmp_requ_confinados) === trim($cadaselect[1])) { $requ_confinados_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->requ_confinados) === trim($cadaselect[1])) { $requ_confinados_look .= $cadaselect[0]; } 
          $x++; 
   }

?>
<input type="hidden" name="requ_confinados" value="<?php echo $this->form_encode_input($requ_confinados) . "\">" . $requ_confinados_look . ""; ?>
<?php } else { ?>
<?php
   $todo = $this->Form_lookup_requ_confinados();
   $x = 0 ; 
   $requ_confinados_look = ""; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->requ_confinados_1))
          {
              foreach ($this->requ_confinados_1 as $tmp_requ_confinados)
              {
                  if (trim($tmp_requ_confinados) === trim($cadaselect[1])) { $requ_confinados_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->requ_confinados) === trim($cadaselect[1])) { $requ_confinados_look .= $cadaselect[0]; } 
          $x++; 
   }
   $x = 0; 
   echo "<span id=\"id_read_on_requ_confinados\" class=\"css_requ_confinados_line\" style=\"" .  $sStyleReadLab_requ_confinados . "\">" . $this->form_format_readonly("requ_confinados", $this->form_encode_input($requ_confinados_look)) . "</span><span id=\"id_read_off_requ_confinados\" class=\"css_read_off_requ_confinados css_requ_confinados_line\" style=\"" . $sStyleReadInp_requ_confinados . "\">";
   echo "<div id=\"idAjaxRadio_requ_confinados\" class=\"css_requ_confinados_line\" style=\"display: inline-block\">\r\n";
   $y = 0 ; 
   echo "<table cellspacing=0 cellpadding=0 border=0>\r\n";
   echo " <tr>\r\n";
   while (!empty($todo[$x])) 
   {
          $cadaradio = explode("?#?", $todo[$x]) ; 
          if ($cadaradio[1] == "@ ") {$cadaradio[1]= trim($cadaradio[1]); } ; 
          if ($y == 2)
          {
              echo " </tr>\r\n";
              echo " <tr>\r\n";
              $y = 0;
          }
          echo "  <td class=\"scFormDataFontOdd css_requ_confinados_line\">\r\n";
          $tempOptionId = "id-opt-requ_confinados-" . $x;
          echo "    <input id=\"" . $tempOptionId . "\" type=radio name=\"requ_confinados\" value=\"$cadaradio[1]\" class=\"sc-ui-radio-requ_confinados sc-ui-radio-requ_confinados\"";
          if (trim($this->requ_confinados) === trim($cadaradio[1])) 
          { 
              echo " checked" ; 
          } 
          if (strtoupper($cadaradio[2]) == "S") 
          { 
              if (empty($this->requ_confinados)) 
              { 
                  echo " checked" ; 
              } 
          } 
          echo "  onClick=\"" . $sCheckInsert . "\" >" ; 
          echo "<label for=\"" . $tempOptionId . "\">" . $cadaradio[0] . "</label>";
          $x++ ; 
          $y++ ; 
          echo "  </font></td>\r\n";
   } 
   echo " </tr>\r\n";
   echo "</table>";
   echo "</div>\r\n";
   echo "</span>";
?> 
<?php  }?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_requ_confinados_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_requ_confinados_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['obs_confinados']))
    {
        $this->nm_new_label['obs_confinados'] = "";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $obs_confinados = $this->obs_confinados;
   $sStyleHidden_obs_confinados = '';
   if (isset($this->nmgp_cmp_hidden['obs_confinados']) && $this->nmgp_cmp_hidden['obs_confinados'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['obs_confinados']);
       $sStyleHidden_obs_confinados = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_obs_confinados = 'display: none;';
   $sStyleReadInp_obs_confinados = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['obs_confinados']) && $this->nmgp_cmp_readonly['obs_confinados'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['obs_confinados']);
       $sStyleReadLab_obs_confinados = '';
       $sStyleReadInp_obs_confinados = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['obs_confinados']) && $this->nmgp_cmp_hidden['obs_confinados'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="obs_confinados" value="<?php echo $this->form_encode_input($obs_confinados) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_obs_confinados_line" id="hidden_field_data_obs_confinados" style="<?php echo $sStyleHidden_obs_confinados; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_obs_confinados_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_obs_confinados_label" style=""><span id="id_label_obs_confinados"><?php echo $this->nm_new_label['obs_confinados']; ?></span></span><br>
<?php
$obs_confinados_val = str_replace('<br />', '__SC_BREAK_LINE__', nl2br($obs_confinados));

?>

<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["obs_confinados"]) &&  $this->nmgp_cmp_readonly["obs_confinados"] == "on") { 

 ?>
<input type="hidden" name="obs_confinados" value="<?php echo $this->form_encode_input($obs_confinados) . "\">" . $obs_confinados_val . ""; ?>
<?php } else { ?>
<span id="id_read_on_obs_confinados" class="sc-ui-readonly-obs_confinados css_obs_confinados_line" style="<?php echo $sStyleReadLab_obs_confinados; ?>"><?php echo $this->form_format_readonly("obs_confinados", $this->form_encode_input($obs_confinados_val)); ?></span><span id="id_read_off_obs_confinados" class="css_read_off_obs_confinados<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_obs_confinados; ?>">
 <textarea class="sc-js-input scFormObjectOdd css_obs_confinados_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="white-space: pre-wrap;" name="obs_confinados" id="id_sc_field_obs_confinados" rows="2" cols="50"
 alt="{datatype: 'text', maxLength: 32767, allowedChars: '<?php echo $this->allowedCharsCharset("") ?>', lettersCase: '', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" >
<?php echo $obs_confinados; ?>
</textarea>
</span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_obs_confinados_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_obs_confinados_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['requ_alimentos']))
    {
        $this->nm_new_label['requ_alimentos'] = "Para manipulación de alimentos";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $requ_alimentos = $this->requ_alimentos;
   $sStyleHidden_requ_alimentos = '';
   if (isset($this->nmgp_cmp_hidden['requ_alimentos']) && $this->nmgp_cmp_hidden['requ_alimentos'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['requ_alimentos']);
       $sStyleHidden_requ_alimentos = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_requ_alimentos = 'display: none;';
   $sStyleReadInp_requ_alimentos = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['requ_alimentos']) && $this->nmgp_cmp_readonly['requ_alimentos'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['requ_alimentos']);
       $sStyleReadLab_requ_alimentos = '';
       $sStyleReadInp_requ_alimentos = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['requ_alimentos']) && $this->nmgp_cmp_hidden['requ_alimentos'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="requ_alimentos" value="<?php echo $this->form_encode_input($requ_alimentos) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_requ_alimentos_line" id="hidden_field_data_requ_alimentos" style="<?php echo $sStyleHidden_requ_alimentos; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_requ_alimentos_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_requ_alimentos_label" style=""><span id="id_label_requ_alimentos"><?php echo $this->nm_new_label['requ_alimentos']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["requ_alimentos"]) &&  $this->nmgp_cmp_readonly["requ_alimentos"] == "on") { 
 
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_concepto_laboral_mob']['Lookup_requ_alimentos']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_concepto_laboral_mob']['Lookup_requ_alimentos'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_concepto_laboral_mob']['Lookup_requ_alimentos']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_concepto_laboral_mob']['Lookup_requ_alimentos'] = array(); 
}
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_concepto_laboral_mob']['Lookup_requ_alimentos']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_concepto_laboral_mob']['Lookup_requ_alimentos'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_concepto_laboral_mob']['Lookup_requ_alimentos']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_concepto_laboral_mob']['Lookup_requ_alimentos'] = array(); 
    }

   $old_value_fecha_retiro = $this->fecha_retiro;
   $this->nm_tira_formatacao();
   $this->nm_converte_datas(false);


   $unformatted_value_fecha_retiro = $this->fecha_retiro;

   $dejar_fumar_val_str = "";
   if (!empty($this->dejar_fumar))
   {
       if (is_array($this->dejar_fumar))
       {
           $Tmp_array = $this->dejar_fumar;
       }
       else
       {
           $Tmp_array = explode(";", $this->dejar_fumar);
       }
       $dejar_fumar_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $dejar_fumar_val_str)
          {
             $dejar_fumar_val_str .= ", ";
          }
          $dejar_fumar_val_str .= $Tmp_val_cmp;
       }
   }
   $habitos_saludables_val_str = "";
   if (!empty($this->habitos_saludables))
   {
       if (is_array($this->habitos_saludables))
       {
           $Tmp_array = $this->habitos_saludables;
       }
       else
       {
           $Tmp_array = explode(";", $this->habitos_saludables);
       }
       $habitos_saludables_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $habitos_saludables_val_str)
          {
             $habitos_saludables_val_str .= ", ";
          }
          $habitos_saludables_val_str .= $Tmp_val_cmp;
       }
   }
   $fortaleci_muscular_val_str = "";
   if (!empty($this->fortaleci_muscular))
   {
       if (is_array($this->fortaleci_muscular))
       {
           $Tmp_array = $this->fortaleci_muscular;
       }
       else
       {
           $Tmp_array = explode(";", $this->fortaleci_muscular);
       }
       $fortaleci_muscular_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $fortaleci_muscular_val_str)
          {
             $fortaleci_muscular_val_str .= ", ";
          }
          $fortaleci_muscular_val_str .= $Tmp_val_cmp;
       }
   }
   $control_peso_val_str = "";
   if (!empty($this->control_peso))
   {
       if (is_array($this->control_peso))
       {
           $Tmp_array = $this->control_peso;
       }
       else
       {
           $Tmp_array = explode(";", $this->control_peso);
       }
       $control_peso_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $control_peso_val_str)
          {
             $control_peso_val_str .= ", ";
          }
          $control_peso_val_str .= $Tmp_val_cmp;
       }
   }
   $acti_fisica_val_str = "";
   if (!empty($this->acti_fisica))
   {
       if (is_array($this->acti_fisica))
       {
           $Tmp_array = $this->acti_fisica;
       }
       else
       {
           $Tmp_array = explode(";", $this->acti_fisica);
       }
       $acti_fisica_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $acti_fisica_val_str)
          {
             $acti_fisica_val_str .= ", ";
          }
          $acti_fisica_val_str .= $Tmp_val_cmp;
       }
   }
   $hacer_deporte_val_str = "";
   if (!empty($this->hacer_deporte))
   {
       if (is_array($this->hacer_deporte))
       {
           $Tmp_array = $this->hacer_deporte;
       }
       else
       {
           $Tmp_array = explode(";", $this->hacer_deporte);
       }
       $hacer_deporte_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $hacer_deporte_val_str)
          {
             $hacer_deporte_val_str .= ", ";
          }
          $hacer_deporte_val_str .= $Tmp_val_cmp;
       }
   }
   $dejar_alcohol_val_str = "";
   if (!empty($this->dejar_alcohol))
   {
       if (is_array($this->dejar_alcohol))
       {
           $Tmp_array = $this->dejar_alcohol;
       }
       else
       {
           $Tmp_array = explode(";", $this->dejar_alcohol);
       }
       $dejar_alcohol_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $dejar_alcohol_val_str)
          {
             $dejar_alcohol_val_str .= ", ";
          }
          $dejar_alcohol_val_str .= $Tmp_val_cmp;
       }
   }
   $dieta_val_str = "";
   if (!empty($this->dieta))
   {
       if (is_array($this->dieta))
       {
           $Tmp_array = $this->dieta;
       }
       else
       {
           $Tmp_array = explode(";", $this->dieta);
       }
       $dieta_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $dieta_val_str)
          {
             $dieta_val_str .= ", ";
          }
          $dieta_val_str .= $Tmp_val_cmp;
       }
   }
   $manejo_medico_val_str = "";
   if (!empty($this->manejo_medico))
   {
       if (is_array($this->manejo_medico))
       {
           $Tmp_array = $this->manejo_medico;
       }
       else
       {
           $Tmp_array = explode(";", $this->manejo_medico);
       }
       $manejo_medico_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $manejo_medico_val_str)
          {
             $manejo_medico_val_str .= ", ";
          }
          $manejo_medico_val_str .= $Tmp_val_cmp;
       }
   }
   $seguimiento_arp_val_str = "";
   if (!empty($this->seguimiento_arp))
   {
       if (is_array($this->seguimiento_arp))
       {
           $Tmp_array = $this->seguimiento_arp;
       }
       else
       {
           $Tmp_array = explode(";", $this->seguimiento_arp);
       }
       $seguimiento_arp_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $seguimiento_arp_val_str)
          {
             $seguimiento_arp_val_str .= ", ";
          }
          $seguimiento_arp_val_str .= $Tmp_val_cmp;
       }
   }
   $remision_eps_val_str = "";
   if (!empty($this->remision_eps))
   {
       if (is_array($this->remision_eps))
       {
           $Tmp_array = $this->remision_eps;
       }
       else
       {
           $Tmp_array = explode(";", $this->remision_eps);
       }
       $remision_eps_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $remision_eps_val_str)
          {
             $remision_eps_val_str .= ", ";
          }
          $remision_eps_val_str .= $Tmp_val_cmp;
       }
   }
   $medias_antivarices_val_str = "";
   if (!empty($this->medias_antivarices))
   {
       if (is_array($this->medias_antivarices))
       {
           $Tmp_array = $this->medias_antivarices;
       }
       else
       {
           $Tmp_array = explode(";", $this->medias_antivarices);
       }
       $medias_antivarices_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $medias_antivarices_val_str)
          {
             $medias_antivarices_val_str .= ", ";
          }
          $medias_antivarices_val_str .= $Tmp_val_cmp;
       }
   }
   $gafas_formuladas_val_str = "";
   if (!empty($this->gafas_formuladas))
   {
       if (is_array($this->gafas_formuladas))
       {
           $Tmp_array = $this->gafas_formuladas;
       }
       else
       {
           $Tmp_array = explode(";", $this->gafas_formuladas);
       }
       $gafas_formuladas_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $gafas_formuladas_val_str)
          {
             $gafas_formuladas_val_str .= ", ";
          }
          $gafas_formuladas_val_str .= $Tmp_val_cmp;
       }
   }
   $correccion_visual_val_str = "";
   if (!empty($this->correccion_visual))
   {
       if (is_array($this->correccion_visual))
       {
           $Tmp_array = $this->correccion_visual;
       }
       else
       {
           $Tmp_array = explode(";", $this->correccion_visual);
       }
       $correccion_visual_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $correccion_visual_val_str)
          {
             $correccion_visual_val_str .= ", ";
          }
          $correccion_visual_val_str .= $Tmp_val_cmp;
       }
   }
   $visual_control_val_str = "";
   if (!empty($this->visual_control))
   {
       if (is_array($this->visual_control))
       {
           $Tmp_array = $this->visual_control;
       }
       else
       {
           $Tmp_array = explode(";", $this->visual_control);
       }
       $visual_control_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $visual_control_val_str)
          {
             $visual_control_val_str .= ", ";
          }
          $visual_control_val_str .= $Tmp_val_cmp;
       }
   }
   $audio_control_val_str = "";
   if (!empty($this->audio_control))
   {
       if (is_array($this->audio_control))
       {
           $Tmp_array = $this->audio_control;
       }
       else
       {
           $Tmp_array = explode(";", $this->audio_control);
       }
       $audio_control_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $audio_control_val_str)
          {
             $audio_control_val_str .= ", ";
          }
          $audio_control_val_str .= $Tmp_val_cmp;
       }
   }
   $espriometria_control_val_str = "";
   if (!empty($this->espriometria_control))
   {
       if (is_array($this->espriometria_control))
       {
           $Tmp_array = $this->espriometria_control;
       }
       else
       {
           $Tmp_array = explode(";", $this->espriometria_control);
       }
       $espriometria_control_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $espriometria_control_val_str)
          {
             $espriometria_control_val_str .= ", ";
          }
          $espriometria_control_val_str .= $Tmp_val_cmp;
       }
   }
   $especialista_val_str = "";
   if (!empty($this->especialista))
   {
       if (is_array($this->especialista))
       {
           $Tmp_array = $this->especialista;
       }
       else
       {
           $Tmp_array = explode(";", $this->especialista);
       }
       $especialista_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $especialista_val_str)
          {
             $especialista_val_str .= ", ";
          }
          $especialista_val_str .= $Tmp_val_cmp;
       }
   }
   $uso_epp_val_str = "";
   if (!empty($this->uso_epp))
   {
       if (is_array($this->uso_epp))
       {
           $Tmp_array = $this->uso_epp;
       }
       else
       {
           $Tmp_array = explode(";", $this->uso_epp);
       }
       $uso_epp_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $uso_epp_val_str)
          {
             $uso_epp_val_str .= ", ";
          }
          $uso_epp_val_str .= $Tmp_val_cmp;
       }
   }
   $sve_visual_val_str = "";
   if (!empty($this->sve_visual))
   {
       if (is_array($this->sve_visual))
       {
           $Tmp_array = $this->sve_visual;
       }
       else
       {
           $Tmp_array = explode(";", $this->sve_visual);
       }
       $sve_visual_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $sve_visual_val_str)
          {
             $sve_visual_val_str .= ", ";
          }
          $sve_visual_val_str .= $Tmp_val_cmp;
       }
   }
   $sve_cardio_val_str = "";
   if (!empty($this->sve_cardio))
   {
       if (is_array($this->sve_cardio))
       {
           $Tmp_array = $this->sve_cardio;
       }
       else
       {
           $Tmp_array = explode(";", $this->sve_cardio);
       }
       $sve_cardio_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $sve_cardio_val_str)
          {
             $sve_cardio_val_str .= ", ";
          }
          $sve_cardio_val_str .= $Tmp_val_cmp;
       }
   }
   $pausa_activa_val_str = "";
   if (!empty($this->pausa_activa))
   {
       if (is_array($this->pausa_activa))
       {
           $Tmp_array = $this->pausa_activa;
       }
       else
       {
           $Tmp_array = explode(";", $this->pausa_activa);
       }
       $pausa_activa_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $pausa_activa_val_str)
          {
             $pausa_activa_val_str .= ", ";
          }
          $pausa_activa_val_str .= $Tmp_val_cmp;
       }
   }
   $sve_osteo_val_str = "";
   if (!empty($this->sve_osteo))
   {
       if (is_array($this->sve_osteo))
       {
           $Tmp_array = $this->sve_osteo;
       }
       else
       {
           $Tmp_array = explode(";", $this->sve_osteo);
       }
       $sve_osteo_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $sve_osteo_val_str)
          {
             $sve_osteo_val_str .= ", ";
          }
          $sve_osteo_val_str .= $Tmp_val_cmp;
       }
   }
   $doble_auditiva_val_str = "";
   if (!empty($this->doble_auditiva))
   {
       if (is_array($this->doble_auditiva))
       {
           $Tmp_array = $this->doble_auditiva;
       }
       else
       {
           $Tmp_array = explode(";", $this->doble_auditiva);
       }
       $doble_auditiva_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $doble_auditiva_val_str)
          {
             $doble_auditiva_val_str .= ", ";
          }
          $doble_auditiva_val_str .= $Tmp_val_cmp;
       }
   }
   $peso_mayor_val_str = "";
   if (!empty($this->peso_mayor))
   {
       if (is_array($this->peso_mayor))
       {
           $Tmp_array = $this->peso_mayor;
       }
       else
       {
           $Tmp_array = explode(";", $this->peso_mayor);
       }
       $peso_mayor_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $peso_mayor_val_str)
          {
             $peso_mayor_val_str .= ", ";
          }
          $peso_mayor_val_str .= $Tmp_val_cmp;
       }
   }
   $capacitacion_val_str = "";
   if (!empty($this->capacitacion))
   {
       if (is_array($this->capacitacion))
       {
           $Tmp_array = $this->capacitacion;
       }
       else
       {
           $Tmp_array = explode(";", $this->capacitacion);
       }
       $capacitacion_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $capacitacion_val_str)
          {
             $capacitacion_val_str .= ", ";
          }
          $capacitacion_val_str .= $Tmp_val_cmp;
       }
   }
   $revision_puesto_val_str = "";
   if (!empty($this->revision_puesto))
   {
       if (is_array($this->revision_puesto))
       {
           $Tmp_array = $this->revision_puesto;
       }
       else
       {
           $Tmp_array = explode(";", $this->revision_puesto);
       }
       $revision_puesto_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $revision_puesto_val_str)
          {
             $revision_puesto_val_str .= ", ";
          }
          $revision_puesto_val_str .= $Tmp_val_cmp;
       }
   }
   $reubicacion_val_str = "";
   if (!empty($this->reubicacion))
   {
       if (is_array($this->reubicacion))
       {
           $Tmp_array = $this->reubicacion;
       }
       else
       {
           $Tmp_array = explode(";", $this->reubicacion);
       }
       $reubicacion_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $reubicacion_val_str)
          {
             $reubicacion_val_str .= ", ";
          }
          $reubicacion_val_str .= $Tmp_val_cmp;
       }
   }
   $sve_auditivo_val_str = "";
   if (!empty($this->sve_auditivo))
   {
       if (is_array($this->sve_auditivo))
       {
           $Tmp_array = $this->sve_auditivo;
       }
       else
       {
           $Tmp_array = explode(";", $this->sve_auditivo);
       }
       $sve_auditivo_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $sve_auditivo_val_str)
          {
             $sve_auditivo_val_str .= ", ";
          }
          $sve_auditivo_val_str .= $Tmp_val_cmp;
       }
   }
   $otros_val_str = "";
   if (!empty($this->otros))
   {
       if (is_array($this->otros))
       {
           $Tmp_array = $this->otros;
       }
       else
       {
           $Tmp_array = explode(";", $this->otros);
       }
       $otros_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $otros_val_str)
          {
             $otros_val_str .= ", ";
          }
          $otros_val_str .= $Tmp_val_cmp;
       }
   }
   $nm_comando = "SELECT id_sino, estado FROM gs_list_sinoaplazado ORDER BY id_sino";

   $this->fecha_retiro = $old_value_fecha_retiro;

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
              $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_concepto_laboral_mob']['Lookup_requ_alimentos'][] = $rs->fields[0];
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
   $requ_alimentos_look = ""; 
   $todox = str_replace("?#?@?#?", "?#?@ ?#?", trim($nmgp_def_dados)) ; 
   $todo  = explode("?@?", $todox) ; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->requ_alimentos_1))
          {
              foreach ($this->requ_alimentos_1 as $tmp_requ_alimentos)
              {
                  if (trim($tmp_requ_alimentos) === trim($cadaselect[1])) { $requ_alimentos_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->requ_alimentos) === trim($cadaselect[1])) { $requ_alimentos_look .= $cadaselect[0]; } 
          $x++; 
   }

?>
<input type="hidden" name="requ_alimentos" value="<?php echo $this->form_encode_input($requ_alimentos) . "\">" . $requ_alimentos_look . ""; ?>
<?php } else { ?>
<?php
   $todo = $this->Form_lookup_requ_alimentos();
   $x = 0 ; 
   $requ_alimentos_look = ""; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->requ_alimentos_1))
          {
              foreach ($this->requ_alimentos_1 as $tmp_requ_alimentos)
              {
                  if (trim($tmp_requ_alimentos) === trim($cadaselect[1])) { $requ_alimentos_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->requ_alimentos) === trim($cadaselect[1])) { $requ_alimentos_look .= $cadaselect[0]; } 
          $x++; 
   }
   $x = 0; 
   echo "<span id=\"id_read_on_requ_alimentos\" class=\"css_requ_alimentos_line\" style=\"" .  $sStyleReadLab_requ_alimentos . "\">" . $this->form_format_readonly("requ_alimentos", $this->form_encode_input($requ_alimentos_look)) . "</span><span id=\"id_read_off_requ_alimentos\" class=\"css_read_off_requ_alimentos css_requ_alimentos_line\" style=\"" . $sStyleReadInp_requ_alimentos . "\">";
   echo "<div id=\"idAjaxRadio_requ_alimentos\" class=\"css_requ_alimentos_line\" style=\"display: inline-block\">\r\n";
   $y = 0 ; 
   echo "<table cellspacing=0 cellpadding=0 border=0>\r\n";
   echo " <tr>\r\n";
   while (!empty($todo[$x])) 
   {
          $cadaradio = explode("?#?", $todo[$x]) ; 
          if ($cadaradio[1] == "@ ") {$cadaradio[1]= trim($cadaradio[1]); } ; 
          if ($y == 2)
          {
              echo " </tr>\r\n";
              echo " <tr>\r\n";
              $y = 0;
          }
          echo "  <td class=\"scFormDataFontOdd css_requ_alimentos_line\">\r\n";
          $tempOptionId = "id-opt-requ_alimentos-" . $x;
          echo "    <input id=\"" . $tempOptionId . "\" type=radio name=\"requ_alimentos\" value=\"$cadaradio[1]\" class=\"sc-ui-radio-requ_alimentos sc-ui-radio-requ_alimentos\"";
          if (trim($this->requ_alimentos) === trim($cadaradio[1])) 
          { 
              echo " checked" ; 
          } 
          if (strtoupper($cadaradio[2]) == "S") 
          { 
              if (empty($this->requ_alimentos)) 
              { 
                  echo " checked" ; 
              } 
          } 
          echo "  onClick=\"" . $sCheckInsert . "\" >" ; 
          echo "<label for=\"" . $tempOptionId . "\">" . $cadaradio[0] . "</label>";
          $x++ ; 
          $y++ ; 
          echo "  </font></td>\r\n";
   } 
   echo " </tr>\r\n";
   echo "</table>";
   echo "</div>\r\n";
   echo "</span>";
?> 
<?php  }?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_requ_alimentos_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_requ_alimentos_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['obs_alimentos']))
    {
        $this->nm_new_label['obs_alimentos'] = "";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $obs_alimentos = $this->obs_alimentos;
   $sStyleHidden_obs_alimentos = '';
   if (isset($this->nmgp_cmp_hidden['obs_alimentos']) && $this->nmgp_cmp_hidden['obs_alimentos'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['obs_alimentos']);
       $sStyleHidden_obs_alimentos = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_obs_alimentos = 'display: none;';
   $sStyleReadInp_obs_alimentos = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['obs_alimentos']) && $this->nmgp_cmp_readonly['obs_alimentos'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['obs_alimentos']);
       $sStyleReadLab_obs_alimentos = '';
       $sStyleReadInp_obs_alimentos = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['obs_alimentos']) && $this->nmgp_cmp_hidden['obs_alimentos'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="obs_alimentos" value="<?php echo $this->form_encode_input($obs_alimentos) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_obs_alimentos_line" id="hidden_field_data_obs_alimentos" style="<?php echo $sStyleHidden_obs_alimentos; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_obs_alimentos_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_obs_alimentos_label" style=""><span id="id_label_obs_alimentos"><?php echo $this->nm_new_label['obs_alimentos']; ?></span></span><br>
<?php
$obs_alimentos_val = str_replace('<br />', '__SC_BREAK_LINE__', nl2br($obs_alimentos));

?>

<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["obs_alimentos"]) &&  $this->nmgp_cmp_readonly["obs_alimentos"] == "on") { 

 ?>
<input type="hidden" name="obs_alimentos" value="<?php echo $this->form_encode_input($obs_alimentos) . "\">" . $obs_alimentos_val . ""; ?>
<?php } else { ?>
<span id="id_read_on_obs_alimentos" class="sc-ui-readonly-obs_alimentos css_obs_alimentos_line" style="<?php echo $sStyleReadLab_obs_alimentos; ?>"><?php echo $this->form_format_readonly("obs_alimentos", $this->form_encode_input($obs_alimentos_val)); ?></span><span id="id_read_off_obs_alimentos" class="css_read_off_obs_alimentos<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_obs_alimentos; ?>">
 <textarea class="sc-js-input scFormObjectOdd css_obs_alimentos_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="white-space: pre-wrap;" name="obs_alimentos" id="id_sc_field_obs_alimentos" rows="2" cols="50"
 alt="{datatype: 'text', maxLength: 32767, allowedChars: '<?php echo $this->allowedCharsCharset("") ?>', lettersCase: '', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" >
<?php echo $obs_alimentos; ?>
</textarea>
</span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_obs_alimentos_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_obs_alimentos_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 






<?php $sStyleHidden_obs_alimentos_dumb = ('' == $sStyleHidden_obs_alimentos) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_obs_alimentos_dumb" style="<?php echo $sStyleHidden_obs_alimentos_dumb; ?>"></TD>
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
       <TD align="" valign="" class="scFormBlockFont">Recomendaciones Hábitos y Estilos de Vida Saludables</TD>
       
      </TR>
     </TABLE>
    </TD>




   </tr>
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
   if (!isset($this->nm_new_label['dejar_fumar']))
   {
       $this->nm_new_label['dejar_fumar'] = "Dejar  de  fumar";
   }
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $dejar_fumar = $this->dejar_fumar;
   $sStyleHidden_dejar_fumar = '';
   if (isset($this->nmgp_cmp_hidden['dejar_fumar']) && $this->nmgp_cmp_hidden['dejar_fumar'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['dejar_fumar']);
       $sStyleHidden_dejar_fumar = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_dejar_fumar = 'display: none;';
   $sStyleReadInp_dejar_fumar = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['dejar_fumar']) && $this->nmgp_cmp_readonly['dejar_fumar'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['dejar_fumar']);
       $sStyleReadLab_dejar_fumar = '';
       $sStyleReadInp_dejar_fumar = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['dejar_fumar']) && $this->nmgp_cmp_hidden['dejar_fumar'] == 'off') { $sc_hidden_yes++; ?>
<input type=hidden name="dejar_fumar" value="<?php echo $this->form_encode_input($this->dejar_fumar) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>
<?php 
  if ($this->nmgp_opcao != "recarga") 
  {
      $this->dejar_fumar_1 = explode(";", trim($this->dejar_fumar));
  } 
  else
  {
      if (empty($this->dejar_fumar))
      {
          $this->dejar_fumar_1= array(); 
          $this->dejar_fumar= "";
      } 
      else
      {
          $this->dejar_fumar_1= $this->dejar_fumar; 
          $this->dejar_fumar= ""; 
          foreach ($this->dejar_fumar_1 as $cada_dejar_fumar)
          {
             if (!empty($dejar_fumar))
             {
                 $this->dejar_fumar.= ";"; 
             } 
             $this->dejar_fumar.= $cada_dejar_fumar; 
          } 
      } 
  } 
?> 

    <TD class="scFormDataOdd css_dejar_fumar_line" id="hidden_field_data_dejar_fumar" style="<?php echo $sStyleHidden_dejar_fumar; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_dejar_fumar_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_dejar_fumar_label" style=""><span id="id_label_dejar_fumar"><?php echo $this->nm_new_label['dejar_fumar']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["dejar_fumar"]) &&  $this->nmgp_cmp_readonly["dejar_fumar"] == "on") { 

$dejar_fumar_look = "";
 if ($this->dejar_fumar == "1") { $dejar_fumar_look .= "" ;} 
 if (empty($dejar_fumar_look)) { $dejar_fumar_look = $this->dejar_fumar; }
?>
<input type="hidden" name="dejar_fumar" value="<?php echo $this->form_encode_input($dejar_fumar) . "\">" . $dejar_fumar_look . ""; ?>
<?php } else { ?>

<?php

$dejar_fumar_look = "";
 if ($this->dejar_fumar == "1") { $dejar_fumar_look .= "" ;} 
 if (empty($dejar_fumar_look)) { $dejar_fumar_look = $this->dejar_fumar; }
?>
<span id="id_read_on_dejar_fumar" class="css_dejar_fumar_line" style="<?php echo $sStyleReadLab_dejar_fumar; ?>"><?php echo $this->form_format_readonly("dejar_fumar", $this->form_encode_input($dejar_fumar_look)); ?></span><span id="id_read_off_dejar_fumar" class="css_read_off_dejar_fumar css_dejar_fumar_line" style="<?php echo $sStyleReadInp_dejar_fumar; ?>"><?php echo "<div id=\"idAjaxCheckbox_dejar_fumar\" style=\"display: inline-block\" class=\"css_dejar_fumar_line\">\r\n"; ?><TABLE cellspacing=0 cellpadding=0 border=0><TR>
  <TD class="scFormDataFontOdd css_dejar_fumar_line"><?php $tempOptionId = "id-opt-dejar_fumar" . $sc_seq_vert . "-1"; ?>
 <input type=checkbox id="<?php echo $tempOptionId ?>" class="sc-ui-checkbox-dejar_fumar sc-ui-checkbox-dejar_fumar" name="dejar_fumar[]" value="1"
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_concepto_laboral_mob']['Lookup_dejar_fumar'][] = '1'; ?>
<?php  if (in_array("1", $this->dejar_fumar_1))  { echo " checked" ;} ?> onClick="" ><label for="<?php echo $tempOptionId ?>"></label></TD>
</TR></TABLE>
<?php echo "</div>\r\n"; ?></span><?php  }?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_dejar_fumar_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_dejar_fumar_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['obs_dejarfumar']))
    {
        $this->nm_new_label['obs_dejarfumar'] = "";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $obs_dejarfumar = $this->obs_dejarfumar;
   $sStyleHidden_obs_dejarfumar = '';
   if (isset($this->nmgp_cmp_hidden['obs_dejarfumar']) && $this->nmgp_cmp_hidden['obs_dejarfumar'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['obs_dejarfumar']);
       $sStyleHidden_obs_dejarfumar = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_obs_dejarfumar = 'display: none;';
   $sStyleReadInp_obs_dejarfumar = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['obs_dejarfumar']) && $this->nmgp_cmp_readonly['obs_dejarfumar'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['obs_dejarfumar']);
       $sStyleReadLab_obs_dejarfumar = '';
       $sStyleReadInp_obs_dejarfumar = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['obs_dejarfumar']) && $this->nmgp_cmp_hidden['obs_dejarfumar'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="obs_dejarfumar" value="<?php echo $this->form_encode_input($obs_dejarfumar) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_obs_dejarfumar_line" id="hidden_field_data_obs_dejarfumar" style="<?php echo $sStyleHidden_obs_dejarfumar; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_obs_dejarfumar_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_obs_dejarfumar_label" style=""><span id="id_label_obs_dejarfumar"><?php echo $this->nm_new_label['obs_dejarfumar']; ?></span></span><br>
<?php
$obs_dejarfumar_val = str_replace('<br />', '__SC_BREAK_LINE__', nl2br($obs_dejarfumar));

?>

<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["obs_dejarfumar"]) &&  $this->nmgp_cmp_readonly["obs_dejarfumar"] == "on") { 

 ?>
<input type="hidden" name="obs_dejarfumar" value="<?php echo $this->form_encode_input($obs_dejarfumar) . "\">" . $obs_dejarfumar_val . ""; ?>
<?php } else { ?>
<span id="id_read_on_obs_dejarfumar" class="sc-ui-readonly-obs_dejarfumar css_obs_dejarfumar_line" style="<?php echo $sStyleReadLab_obs_dejarfumar; ?>"><?php echo $this->form_format_readonly("obs_dejarfumar", $this->form_encode_input($obs_dejarfumar_val)); ?></span><span id="id_read_off_obs_dejarfumar" class="css_read_off_obs_dejarfumar<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_obs_dejarfumar; ?>">
 <textarea class="sc-js-input scFormObjectOdd css_obs_dejarfumar_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="white-space: pre-wrap;" name="obs_dejarfumar" id="id_sc_field_obs_dejarfumar" rows="1" cols="50"
 alt="{datatype: 'text', maxLength: 32767, allowedChars: '<?php echo $this->allowedCharsCharset("") ?>', lettersCase: '', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" >
<?php echo $obs_dejarfumar; ?>
</textarea>
</span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_obs_dejarfumar_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_obs_dejarfumar_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
   if (!isset($this->nm_new_label['habitos_saludables']))
   {
       $this->nm_new_label['habitos_saludables'] = "Habitos saludables";
   }
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $habitos_saludables = $this->habitos_saludables;
   $sStyleHidden_habitos_saludables = '';
   if (isset($this->nmgp_cmp_hidden['habitos_saludables']) && $this->nmgp_cmp_hidden['habitos_saludables'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['habitos_saludables']);
       $sStyleHidden_habitos_saludables = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_habitos_saludables = 'display: none;';
   $sStyleReadInp_habitos_saludables = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['habitos_saludables']) && $this->nmgp_cmp_readonly['habitos_saludables'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['habitos_saludables']);
       $sStyleReadLab_habitos_saludables = '';
       $sStyleReadInp_habitos_saludables = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['habitos_saludables']) && $this->nmgp_cmp_hidden['habitos_saludables'] == 'off') { $sc_hidden_yes++; ?>
<input type=hidden name="habitos_saludables" value="<?php echo $this->form_encode_input($this->habitos_saludables) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>
<?php 
  if ($this->nmgp_opcao != "recarga") 
  {
      $this->habitos_saludables_1 = explode(";", trim($this->habitos_saludables));
  } 
  else
  {
      if (empty($this->habitos_saludables))
      {
          $this->habitos_saludables_1= array(); 
          $this->habitos_saludables= "0";
      } 
      else
      {
          $this->habitos_saludables_1= $this->habitos_saludables; 
          $this->habitos_saludables= ""; 
          foreach ($this->habitos_saludables_1 as $cada_habitos_saludables)
          {
             if (!empty($habitos_saludables))
             {
                 $this->habitos_saludables.= ";"; 
             } 
             $this->habitos_saludables.= $cada_habitos_saludables; 
          } 
      } 
  } 
?> 

    <TD class="scFormDataOdd css_habitos_saludables_line" id="hidden_field_data_habitos_saludables" style="<?php echo $sStyleHidden_habitos_saludables; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_habitos_saludables_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_habitos_saludables_label" style=""><span id="id_label_habitos_saludables"><?php echo $this->nm_new_label['habitos_saludables']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["habitos_saludables"]) &&  $this->nmgp_cmp_readonly["habitos_saludables"] == "on") { 

$habitos_saludables_look = "";
 if ($this->habitos_saludables == "1") { $habitos_saludables_look .= "" ;} 
 if (empty($habitos_saludables_look)) { $habitos_saludables_look = $this->habitos_saludables; }
?>
<input type="hidden" name="habitos_saludables" value="<?php echo $this->form_encode_input($habitos_saludables) . "\">" . $habitos_saludables_look . ""; ?>
<?php } else { ?>

<?php

$habitos_saludables_look = "";
 if ($this->habitos_saludables == "1") { $habitos_saludables_look .= "" ;} 
 if (empty($habitos_saludables_look)) { $habitos_saludables_look = $this->habitos_saludables; }
?>
<span id="id_read_on_habitos_saludables" class="css_habitos_saludables_line" style="<?php echo $sStyleReadLab_habitos_saludables; ?>"><?php echo $this->form_format_readonly("habitos_saludables", $this->form_encode_input($habitos_saludables_look)); ?></span><span id="id_read_off_habitos_saludables" class="css_read_off_habitos_saludables css_habitos_saludables_line" style="<?php echo $sStyleReadInp_habitos_saludables; ?>"><?php echo "<div id=\"idAjaxCheckbox_habitos_saludables\" style=\"display: inline-block\" class=\"css_habitos_saludables_line\">\r\n"; ?><TABLE cellspacing=0 cellpadding=0 border=0><TR>
  <TD class="scFormDataFontOdd css_habitos_saludables_line"><?php $tempOptionId = "id-opt-habitos_saludables" . $sc_seq_vert . "-1"; ?>
 <input type=checkbox id="<?php echo $tempOptionId ?>" class="sc-ui-checkbox-habitos_saludables sc-ui-checkbox-habitos_saludables" name="habitos_saludables[]" value="1"
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_concepto_laboral_mob']['Lookup_habitos_saludables'][] = '1'; ?>
<?php  if (in_array("1", $this->habitos_saludables_1))  { echo " checked" ;} ?> onClick="" ><label for="<?php echo $tempOptionId ?>"></label></TD>
</TR></TABLE>
<?php echo "</div>\r\n"; ?></span><?php  }?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_habitos_saludables_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_habitos_saludables_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['obs_habitos']))
    {
        $this->nm_new_label['obs_habitos'] = "";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $obs_habitos = $this->obs_habitos;
   $sStyleHidden_obs_habitos = '';
   if (isset($this->nmgp_cmp_hidden['obs_habitos']) && $this->nmgp_cmp_hidden['obs_habitos'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['obs_habitos']);
       $sStyleHidden_obs_habitos = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_obs_habitos = 'display: none;';
   $sStyleReadInp_obs_habitos = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['obs_habitos']) && $this->nmgp_cmp_readonly['obs_habitos'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['obs_habitos']);
       $sStyleReadLab_obs_habitos = '';
       $sStyleReadInp_obs_habitos = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['obs_habitos']) && $this->nmgp_cmp_hidden['obs_habitos'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="obs_habitos" value="<?php echo $this->form_encode_input($obs_habitos) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_obs_habitos_line" id="hidden_field_data_obs_habitos" style="<?php echo $sStyleHidden_obs_habitos; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_obs_habitos_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_obs_habitos_label" style=""><span id="id_label_obs_habitos"><?php echo $this->nm_new_label['obs_habitos']; ?></span></span><br>
<?php
$obs_habitos_val = str_replace('<br />', '__SC_BREAK_LINE__', nl2br($obs_habitos));

?>

<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["obs_habitos"]) &&  $this->nmgp_cmp_readonly["obs_habitos"] == "on") { 

 ?>
<input type="hidden" name="obs_habitos" value="<?php echo $this->form_encode_input($obs_habitos) . "\">" . $obs_habitos_val . ""; ?>
<?php } else { ?>
<span id="id_read_on_obs_habitos" class="sc-ui-readonly-obs_habitos css_obs_habitos_line" style="<?php echo $sStyleReadLab_obs_habitos; ?>"><?php echo $this->form_format_readonly("obs_habitos", $this->form_encode_input($obs_habitos_val)); ?></span><span id="id_read_off_obs_habitos" class="css_read_off_obs_habitos<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_obs_habitos; ?>">
 <textarea class="sc-js-input scFormObjectOdd css_obs_habitos_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="white-space: pre-wrap;" name="obs_habitos" id="id_sc_field_obs_habitos" rows="1" cols="50"
 alt="{datatype: 'text', maxLength: 32767, allowedChars: '<?php echo $this->allowedCharsCharset("") ?>', lettersCase: '', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" >
<?php echo $obs_habitos; ?>
</textarea>
</span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_obs_habitos_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_obs_habitos_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
   if (!isset($this->nm_new_label['fortaleci_muscular']))
   {
       $this->nm_new_label['fortaleci_muscular'] = "Fortalecimiento muscular";
   }
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $fortaleci_muscular = $this->fortaleci_muscular;
   $sStyleHidden_fortaleci_muscular = '';
   if (isset($this->nmgp_cmp_hidden['fortaleci_muscular']) && $this->nmgp_cmp_hidden['fortaleci_muscular'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['fortaleci_muscular']);
       $sStyleHidden_fortaleci_muscular = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_fortaleci_muscular = 'display: none;';
   $sStyleReadInp_fortaleci_muscular = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['fortaleci_muscular']) && $this->nmgp_cmp_readonly['fortaleci_muscular'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['fortaleci_muscular']);
       $sStyleReadLab_fortaleci_muscular = '';
       $sStyleReadInp_fortaleci_muscular = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['fortaleci_muscular']) && $this->nmgp_cmp_hidden['fortaleci_muscular'] == 'off') { $sc_hidden_yes++; ?>
<input type=hidden name="fortaleci_muscular" value="<?php echo $this->form_encode_input($this->fortaleci_muscular) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>
<?php 
  if ($this->nmgp_opcao != "recarga") 
  {
      $this->fortaleci_muscular_1 = explode(";", trim($this->fortaleci_muscular));
  } 
  else
  {
      if (empty($this->fortaleci_muscular))
      {
          $this->fortaleci_muscular_1= array(); 
          $this->fortaleci_muscular= "0";
      } 
      else
      {
          $this->fortaleci_muscular_1= $this->fortaleci_muscular; 
          $this->fortaleci_muscular= ""; 
          foreach ($this->fortaleci_muscular_1 as $cada_fortaleci_muscular)
          {
             if (!empty($fortaleci_muscular))
             {
                 $this->fortaleci_muscular.= ";"; 
             } 
             $this->fortaleci_muscular.= $cada_fortaleci_muscular; 
          } 
      } 
  } 
?> 

    <TD class="scFormDataOdd css_fortaleci_muscular_line" id="hidden_field_data_fortaleci_muscular" style="<?php echo $sStyleHidden_fortaleci_muscular; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_fortaleci_muscular_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_fortaleci_muscular_label" style=""><span id="id_label_fortaleci_muscular"><?php echo $this->nm_new_label['fortaleci_muscular']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["fortaleci_muscular"]) &&  $this->nmgp_cmp_readonly["fortaleci_muscular"] == "on") { 

$fortaleci_muscular_look = "";
 if ($this->fortaleci_muscular == "1") { $fortaleci_muscular_look .= "" ;} 
 if (empty($fortaleci_muscular_look)) { $fortaleci_muscular_look = $this->fortaleci_muscular; }
?>
<input type="hidden" name="fortaleci_muscular" value="<?php echo $this->form_encode_input($fortaleci_muscular) . "\">" . $fortaleci_muscular_look . ""; ?>
<?php } else { ?>

<?php

$fortaleci_muscular_look = "";
 if ($this->fortaleci_muscular == "1") { $fortaleci_muscular_look .= "" ;} 
 if (empty($fortaleci_muscular_look)) { $fortaleci_muscular_look = $this->fortaleci_muscular; }
?>
<span id="id_read_on_fortaleci_muscular" class="css_fortaleci_muscular_line" style="<?php echo $sStyleReadLab_fortaleci_muscular; ?>"><?php echo $this->form_format_readonly("fortaleci_muscular", $this->form_encode_input($fortaleci_muscular_look)); ?></span><span id="id_read_off_fortaleci_muscular" class="css_read_off_fortaleci_muscular css_fortaleci_muscular_line" style="<?php echo $sStyleReadInp_fortaleci_muscular; ?>"><?php echo "<div id=\"idAjaxCheckbox_fortaleci_muscular\" style=\"display: inline-block\" class=\"css_fortaleci_muscular_line\">\r\n"; ?><TABLE cellspacing=0 cellpadding=0 border=0><TR>
  <TD class="scFormDataFontOdd css_fortaleci_muscular_line"><?php $tempOptionId = "id-opt-fortaleci_muscular" . $sc_seq_vert . "-1"; ?>
 <input type=checkbox id="<?php echo $tempOptionId ?>" class="sc-ui-checkbox-fortaleci_muscular sc-ui-checkbox-fortaleci_muscular" name="fortaleci_muscular[]" value="1"
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_concepto_laboral_mob']['Lookup_fortaleci_muscular'][] = '1'; ?>
<?php  if (in_array("1", $this->fortaleci_muscular_1))  { echo " checked" ;} ?> onClick="" ><label for="<?php echo $tempOptionId ?>"></label></TD>
</TR></TABLE>
<?php echo "</div>\r\n"; ?></span><?php  }?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_fortaleci_muscular_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_fortaleci_muscular_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['obs_fortaleci']))
    {
        $this->nm_new_label['obs_fortaleci'] = "";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $obs_fortaleci = $this->obs_fortaleci;
   $sStyleHidden_obs_fortaleci = '';
   if (isset($this->nmgp_cmp_hidden['obs_fortaleci']) && $this->nmgp_cmp_hidden['obs_fortaleci'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['obs_fortaleci']);
       $sStyleHidden_obs_fortaleci = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_obs_fortaleci = 'display: none;';
   $sStyleReadInp_obs_fortaleci = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['obs_fortaleci']) && $this->nmgp_cmp_readonly['obs_fortaleci'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['obs_fortaleci']);
       $sStyleReadLab_obs_fortaleci = '';
       $sStyleReadInp_obs_fortaleci = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['obs_fortaleci']) && $this->nmgp_cmp_hidden['obs_fortaleci'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="obs_fortaleci" value="<?php echo $this->form_encode_input($obs_fortaleci) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_obs_fortaleci_line" id="hidden_field_data_obs_fortaleci" style="<?php echo $sStyleHidden_obs_fortaleci; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_obs_fortaleci_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_obs_fortaleci_label" style=""><span id="id_label_obs_fortaleci"><?php echo $this->nm_new_label['obs_fortaleci']; ?></span></span><br>
<?php
$obs_fortaleci_val = str_replace('<br />', '__SC_BREAK_LINE__', nl2br($obs_fortaleci));

?>

<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["obs_fortaleci"]) &&  $this->nmgp_cmp_readonly["obs_fortaleci"] == "on") { 

 ?>
<input type="hidden" name="obs_fortaleci" value="<?php echo $this->form_encode_input($obs_fortaleci) . "\">" . $obs_fortaleci_val . ""; ?>
<?php } else { ?>
<span id="id_read_on_obs_fortaleci" class="sc-ui-readonly-obs_fortaleci css_obs_fortaleci_line" style="<?php echo $sStyleReadLab_obs_fortaleci; ?>"><?php echo $this->form_format_readonly("obs_fortaleci", $this->form_encode_input($obs_fortaleci_val)); ?></span><span id="id_read_off_obs_fortaleci" class="css_read_off_obs_fortaleci<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_obs_fortaleci; ?>">
 <textarea class="sc-js-input scFormObjectOdd css_obs_fortaleci_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="white-space: pre-wrap;" name="obs_fortaleci" id="id_sc_field_obs_fortaleci" rows="1" cols="50"
 alt="{datatype: 'text', maxLength: 32767, allowedChars: '<?php echo $this->allowedCharsCharset("") ?>', lettersCase: '', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" >
<?php echo $obs_fortaleci; ?>
</textarea>
</span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_obs_fortaleci_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_obs_fortaleci_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
   if (!isset($this->nm_new_label['control_peso']))
   {
       $this->nm_new_label['control_peso'] = "Control de peso";
   }
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $control_peso = $this->control_peso;
   $sStyleHidden_control_peso = '';
   if (isset($this->nmgp_cmp_hidden['control_peso']) && $this->nmgp_cmp_hidden['control_peso'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['control_peso']);
       $sStyleHidden_control_peso = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_control_peso = 'display: none;';
   $sStyleReadInp_control_peso = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['control_peso']) && $this->nmgp_cmp_readonly['control_peso'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['control_peso']);
       $sStyleReadLab_control_peso = '';
       $sStyleReadInp_control_peso = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['control_peso']) && $this->nmgp_cmp_hidden['control_peso'] == 'off') { $sc_hidden_yes++; ?>
<input type=hidden name="control_peso" value="<?php echo $this->form_encode_input($this->control_peso) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>
<?php 
  if ($this->nmgp_opcao != "recarga") 
  {
      $this->control_peso_1 = explode(";", trim($this->control_peso));
  } 
  else
  {
      if (empty($this->control_peso))
      {
          $this->control_peso_1= array(); 
          $this->control_peso= "0";
      } 
      else
      {
          $this->control_peso_1= $this->control_peso; 
          $this->control_peso= ""; 
          foreach ($this->control_peso_1 as $cada_control_peso)
          {
             if (!empty($control_peso))
             {
                 $this->control_peso.= ";"; 
             } 
             $this->control_peso.= $cada_control_peso; 
          } 
      } 
  } 
?> 

    <TD class="scFormDataOdd css_control_peso_line" id="hidden_field_data_control_peso" style="<?php echo $sStyleHidden_control_peso; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_control_peso_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_control_peso_label" style=""><span id="id_label_control_peso"><?php echo $this->nm_new_label['control_peso']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["control_peso"]) &&  $this->nmgp_cmp_readonly["control_peso"] == "on") { 

$control_peso_look = "";
 if ($this->control_peso == "1") { $control_peso_look .= "" ;} 
 if (empty($control_peso_look)) { $control_peso_look = $this->control_peso; }
?>
<input type="hidden" name="control_peso" value="<?php echo $this->form_encode_input($control_peso) . "\">" . $control_peso_look . ""; ?>
<?php } else { ?>

<?php

$control_peso_look = "";
 if ($this->control_peso == "1") { $control_peso_look .= "" ;} 
 if (empty($control_peso_look)) { $control_peso_look = $this->control_peso; }
?>
<span id="id_read_on_control_peso" class="css_control_peso_line" style="<?php echo $sStyleReadLab_control_peso; ?>"><?php echo $this->form_format_readonly("control_peso", $this->form_encode_input($control_peso_look)); ?></span><span id="id_read_off_control_peso" class="css_read_off_control_peso css_control_peso_line" style="<?php echo $sStyleReadInp_control_peso; ?>"><?php echo "<div id=\"idAjaxCheckbox_control_peso\" style=\"display: inline-block\" class=\"css_control_peso_line\">\r\n"; ?><TABLE cellspacing=0 cellpadding=0 border=0><TR>
  <TD class="scFormDataFontOdd css_control_peso_line"><?php $tempOptionId = "id-opt-control_peso" . $sc_seq_vert . "-1"; ?>
 <input type=checkbox id="<?php echo $tempOptionId ?>" class="sc-ui-checkbox-control_peso sc-ui-checkbox-control_peso" name="control_peso[]" value="1"
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_concepto_laboral_mob']['Lookup_control_peso'][] = '1'; ?>
<?php  if (in_array("1", $this->control_peso_1))  { echo " checked" ;} ?> onClick="" ><label for="<?php echo $tempOptionId ?>"></label></TD>
</TR></TABLE>
<?php echo "</div>\r\n"; ?></span><?php  }?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_control_peso_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_control_peso_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['obs_controlpeso']))
    {
        $this->nm_new_label['obs_controlpeso'] = "";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $obs_controlpeso = $this->obs_controlpeso;
   $sStyleHidden_obs_controlpeso = '';
   if (isset($this->nmgp_cmp_hidden['obs_controlpeso']) && $this->nmgp_cmp_hidden['obs_controlpeso'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['obs_controlpeso']);
       $sStyleHidden_obs_controlpeso = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_obs_controlpeso = 'display: none;';
   $sStyleReadInp_obs_controlpeso = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['obs_controlpeso']) && $this->nmgp_cmp_readonly['obs_controlpeso'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['obs_controlpeso']);
       $sStyleReadLab_obs_controlpeso = '';
       $sStyleReadInp_obs_controlpeso = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['obs_controlpeso']) && $this->nmgp_cmp_hidden['obs_controlpeso'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="obs_controlpeso" value="<?php echo $this->form_encode_input($obs_controlpeso) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_obs_controlpeso_line" id="hidden_field_data_obs_controlpeso" style="<?php echo $sStyleHidden_obs_controlpeso; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_obs_controlpeso_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_obs_controlpeso_label" style=""><span id="id_label_obs_controlpeso"><?php echo $this->nm_new_label['obs_controlpeso']; ?></span></span><br>
<?php
$obs_controlpeso_val = str_replace('<br />', '__SC_BREAK_LINE__', nl2br($obs_controlpeso));

?>

<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["obs_controlpeso"]) &&  $this->nmgp_cmp_readonly["obs_controlpeso"] == "on") { 

 ?>
<input type="hidden" name="obs_controlpeso" value="<?php echo $this->form_encode_input($obs_controlpeso) . "\">" . $obs_controlpeso_val . ""; ?>
<?php } else { ?>
<span id="id_read_on_obs_controlpeso" class="sc-ui-readonly-obs_controlpeso css_obs_controlpeso_line" style="<?php echo $sStyleReadLab_obs_controlpeso; ?>"><?php echo $this->form_format_readonly("obs_controlpeso", $this->form_encode_input($obs_controlpeso_val)); ?></span><span id="id_read_off_obs_controlpeso" class="css_read_off_obs_controlpeso<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_obs_controlpeso; ?>">
 <textarea class="sc-js-input scFormObjectOdd css_obs_controlpeso_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="white-space: pre-wrap;" name="obs_controlpeso" id="id_sc_field_obs_controlpeso" rows="1" cols="50"
 alt="{datatype: 'text', maxLength: 32767, allowedChars: '<?php echo $this->allowedCharsCharset("") ?>', lettersCase: '', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" >
<?php echo $obs_controlpeso; ?>
</textarea>
</span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_obs_controlpeso_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_obs_controlpeso_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
   if (!isset($this->nm_new_label['acti_fisica']))
   {
       $this->nm_new_label['acti_fisica'] = "Actividad física aeróbica";
   }
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $acti_fisica = $this->acti_fisica;
   $sStyleHidden_acti_fisica = '';
   if (isset($this->nmgp_cmp_hidden['acti_fisica']) && $this->nmgp_cmp_hidden['acti_fisica'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['acti_fisica']);
       $sStyleHidden_acti_fisica = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_acti_fisica = 'display: none;';
   $sStyleReadInp_acti_fisica = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['acti_fisica']) && $this->nmgp_cmp_readonly['acti_fisica'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['acti_fisica']);
       $sStyleReadLab_acti_fisica = '';
       $sStyleReadInp_acti_fisica = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['acti_fisica']) && $this->nmgp_cmp_hidden['acti_fisica'] == 'off') { $sc_hidden_yes++; ?>
<input type=hidden name="acti_fisica" value="<?php echo $this->form_encode_input($this->acti_fisica) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>
<?php 
  if ($this->nmgp_opcao != "recarga") 
  {
      $this->acti_fisica_1 = explode(";", trim($this->acti_fisica));
  } 
  else
  {
      if (empty($this->acti_fisica))
      {
          $this->acti_fisica_1= array(); 
          $this->acti_fisica= "0";
      } 
      else
      {
          $this->acti_fisica_1= $this->acti_fisica; 
          $this->acti_fisica= ""; 
          foreach ($this->acti_fisica_1 as $cada_acti_fisica)
          {
             if (!empty($acti_fisica))
             {
                 $this->acti_fisica.= ";"; 
             } 
             $this->acti_fisica.= $cada_acti_fisica; 
          } 
      } 
  } 
?> 

    <TD class="scFormDataOdd css_acti_fisica_line" id="hidden_field_data_acti_fisica" style="<?php echo $sStyleHidden_acti_fisica; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_acti_fisica_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_acti_fisica_label" style=""><span id="id_label_acti_fisica"><?php echo $this->nm_new_label['acti_fisica']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["acti_fisica"]) &&  $this->nmgp_cmp_readonly["acti_fisica"] == "on") { 

$acti_fisica_look = "";
 if ($this->acti_fisica == "1") { $acti_fisica_look .= "" ;} 
 if (empty($acti_fisica_look)) { $acti_fisica_look = $this->acti_fisica; }
?>
<input type="hidden" name="acti_fisica" value="<?php echo $this->form_encode_input($acti_fisica) . "\">" . $acti_fisica_look . ""; ?>
<?php } else { ?>

<?php

$acti_fisica_look = "";
 if ($this->acti_fisica == "1") { $acti_fisica_look .= "" ;} 
 if (empty($acti_fisica_look)) { $acti_fisica_look = $this->acti_fisica; }
?>
<span id="id_read_on_acti_fisica" class="css_acti_fisica_line" style="<?php echo $sStyleReadLab_acti_fisica; ?>"><?php echo $this->form_format_readonly("acti_fisica", $this->form_encode_input($acti_fisica_look)); ?></span><span id="id_read_off_acti_fisica" class="css_read_off_acti_fisica css_acti_fisica_line" style="<?php echo $sStyleReadInp_acti_fisica; ?>"><?php echo "<div id=\"idAjaxCheckbox_acti_fisica\" style=\"display: inline-block\" class=\"css_acti_fisica_line\">\r\n"; ?><TABLE cellspacing=0 cellpadding=0 border=0><TR>
  <TD class="scFormDataFontOdd css_acti_fisica_line"><?php $tempOptionId = "id-opt-acti_fisica" . $sc_seq_vert . "-1"; ?>
 <input type=checkbox id="<?php echo $tempOptionId ?>" class="sc-ui-checkbox-acti_fisica sc-ui-checkbox-acti_fisica" name="acti_fisica[]" value="1"
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_concepto_laboral_mob']['Lookup_acti_fisica'][] = '1'; ?>
<?php  if (in_array("1", $this->acti_fisica_1))  { echo " checked" ;} ?> onClick="" ><label for="<?php echo $tempOptionId ?>"></label></TD>
</TR></TABLE>
<?php echo "</div>\r\n"; ?></span><?php  }?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_acti_fisica_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_acti_fisica_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['obs_acti']))
    {
        $this->nm_new_label['obs_acti'] = "";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $obs_acti = $this->obs_acti;
   $sStyleHidden_obs_acti = '';
   if (isset($this->nmgp_cmp_hidden['obs_acti']) && $this->nmgp_cmp_hidden['obs_acti'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['obs_acti']);
       $sStyleHidden_obs_acti = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_obs_acti = 'display: none;';
   $sStyleReadInp_obs_acti = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['obs_acti']) && $this->nmgp_cmp_readonly['obs_acti'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['obs_acti']);
       $sStyleReadLab_obs_acti = '';
       $sStyleReadInp_obs_acti = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['obs_acti']) && $this->nmgp_cmp_hidden['obs_acti'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="obs_acti" value="<?php echo $this->form_encode_input($obs_acti) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_obs_acti_line" id="hidden_field_data_obs_acti" style="<?php echo $sStyleHidden_obs_acti; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_obs_acti_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_obs_acti_label" style=""><span id="id_label_obs_acti"><?php echo $this->nm_new_label['obs_acti']; ?></span></span><br>
<?php
$obs_acti_val = str_replace('<br />', '__SC_BREAK_LINE__', nl2br($obs_acti));

?>

<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["obs_acti"]) &&  $this->nmgp_cmp_readonly["obs_acti"] == "on") { 

 ?>
<input type="hidden" name="obs_acti" value="<?php echo $this->form_encode_input($obs_acti) . "\">" . $obs_acti_val . ""; ?>
<?php } else { ?>
<span id="id_read_on_obs_acti" class="sc-ui-readonly-obs_acti css_obs_acti_line" style="<?php echo $sStyleReadLab_obs_acti; ?>"><?php echo $this->form_format_readonly("obs_acti", $this->form_encode_input($obs_acti_val)); ?></span><span id="id_read_off_obs_acti" class="css_read_off_obs_acti<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_obs_acti; ?>">
 <textarea class="sc-js-input scFormObjectOdd css_obs_acti_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="white-space: pre-wrap;" name="obs_acti" id="id_sc_field_obs_acti" rows="1" cols="50"
 alt="{datatype: 'text', maxLength: 32767, allowedChars: '<?php echo $this->allowedCharsCharset("") ?>', lettersCase: '', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" >
<?php echo $obs_acti; ?>
</textarea>
</span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_obs_acti_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_obs_acti_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
   if (!isset($this->nm_new_label['hacer_deporte']))
   {
       $this->nm_new_label['hacer_deporte'] = "Hacer deporte";
   }
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $hacer_deporte = $this->hacer_deporte;
   $sStyleHidden_hacer_deporte = '';
   if (isset($this->nmgp_cmp_hidden['hacer_deporte']) && $this->nmgp_cmp_hidden['hacer_deporte'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['hacer_deporte']);
       $sStyleHidden_hacer_deporte = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_hacer_deporte = 'display: none;';
   $sStyleReadInp_hacer_deporte = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['hacer_deporte']) && $this->nmgp_cmp_readonly['hacer_deporte'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['hacer_deporte']);
       $sStyleReadLab_hacer_deporte = '';
       $sStyleReadInp_hacer_deporte = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['hacer_deporte']) && $this->nmgp_cmp_hidden['hacer_deporte'] == 'off') { $sc_hidden_yes++; ?>
<input type=hidden name="hacer_deporte" value="<?php echo $this->form_encode_input($this->hacer_deporte) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>
<?php 
  if ($this->nmgp_opcao != "recarga") 
  {
      $this->hacer_deporte_1 = explode(";", trim($this->hacer_deporte));
  } 
  else
  {
      if (empty($this->hacer_deporte))
      {
          $this->hacer_deporte_1= array(); 
          $this->hacer_deporte= "0";
      } 
      else
      {
          $this->hacer_deporte_1= $this->hacer_deporte; 
          $this->hacer_deporte= ""; 
          foreach ($this->hacer_deporte_1 as $cada_hacer_deporte)
          {
             if (!empty($hacer_deporte))
             {
                 $this->hacer_deporte.= ";"; 
             } 
             $this->hacer_deporte.= $cada_hacer_deporte; 
          } 
      } 
  } 
?> 

    <TD class="scFormDataOdd css_hacer_deporte_line" id="hidden_field_data_hacer_deporte" style="<?php echo $sStyleHidden_hacer_deporte; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_hacer_deporte_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_hacer_deporte_label" style=""><span id="id_label_hacer_deporte"><?php echo $this->nm_new_label['hacer_deporte']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["hacer_deporte"]) &&  $this->nmgp_cmp_readonly["hacer_deporte"] == "on") { 

$hacer_deporte_look = "";
 if ($this->hacer_deporte == "1") { $hacer_deporte_look .= "" ;} 
 if (empty($hacer_deporte_look)) { $hacer_deporte_look = $this->hacer_deporte; }
?>
<input type="hidden" name="hacer_deporte" value="<?php echo $this->form_encode_input($hacer_deporte) . "\">" . $hacer_deporte_look . ""; ?>
<?php } else { ?>

<?php

$hacer_deporte_look = "";
 if ($this->hacer_deporte == "1") { $hacer_deporte_look .= "" ;} 
 if (empty($hacer_deporte_look)) { $hacer_deporte_look = $this->hacer_deporte; }
?>
<span id="id_read_on_hacer_deporte" class="css_hacer_deporte_line" style="<?php echo $sStyleReadLab_hacer_deporte; ?>"><?php echo $this->form_format_readonly("hacer_deporte", $this->form_encode_input($hacer_deporte_look)); ?></span><span id="id_read_off_hacer_deporte" class="css_read_off_hacer_deporte css_hacer_deporte_line" style="<?php echo $sStyleReadInp_hacer_deporte; ?>"><?php echo "<div id=\"idAjaxCheckbox_hacer_deporte\" style=\"display: inline-block\" class=\"css_hacer_deporte_line\">\r\n"; ?><TABLE cellspacing=0 cellpadding=0 border=0><TR>
  <TD class="scFormDataFontOdd css_hacer_deporte_line"><?php $tempOptionId = "id-opt-hacer_deporte" . $sc_seq_vert . "-1"; ?>
 <input type=checkbox id="<?php echo $tempOptionId ?>" class="sc-ui-checkbox-hacer_deporte sc-ui-checkbox-hacer_deporte" name="hacer_deporte[]" value="1"
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_concepto_laboral_mob']['Lookup_hacer_deporte'][] = '1'; ?>
<?php  if (in_array("1", $this->hacer_deporte_1))  { echo " checked" ;} ?> onClick="" ><label for="<?php echo $tempOptionId ?>"></label></TD>
</TR></TABLE>
<?php echo "</div>\r\n"; ?></span><?php  }?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_hacer_deporte_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_hacer_deporte_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['obs_deporte']))
    {
        $this->nm_new_label['obs_deporte'] = "";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $obs_deporte = $this->obs_deporte;
   $sStyleHidden_obs_deporte = '';
   if (isset($this->nmgp_cmp_hidden['obs_deporte']) && $this->nmgp_cmp_hidden['obs_deporte'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['obs_deporte']);
       $sStyleHidden_obs_deporte = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_obs_deporte = 'display: none;';
   $sStyleReadInp_obs_deporte = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['obs_deporte']) && $this->nmgp_cmp_readonly['obs_deporte'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['obs_deporte']);
       $sStyleReadLab_obs_deporte = '';
       $sStyleReadInp_obs_deporte = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['obs_deporte']) && $this->nmgp_cmp_hidden['obs_deporte'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="obs_deporte" value="<?php echo $this->form_encode_input($obs_deporte) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_obs_deporte_line" id="hidden_field_data_obs_deporte" style="<?php echo $sStyleHidden_obs_deporte; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_obs_deporte_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_obs_deporte_label" style=""><span id="id_label_obs_deporte"><?php echo $this->nm_new_label['obs_deporte']; ?></span></span><br>
<?php
$obs_deporte_val = str_replace('<br />', '__SC_BREAK_LINE__', nl2br($obs_deporte));

?>

<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["obs_deporte"]) &&  $this->nmgp_cmp_readonly["obs_deporte"] == "on") { 

 ?>
<input type="hidden" name="obs_deporte" value="<?php echo $this->form_encode_input($obs_deporte) . "\">" . $obs_deporte_val . ""; ?>
<?php } else { ?>
<span id="id_read_on_obs_deporte" class="sc-ui-readonly-obs_deporte css_obs_deporte_line" style="<?php echo $sStyleReadLab_obs_deporte; ?>"><?php echo $this->form_format_readonly("obs_deporte", $this->form_encode_input($obs_deporte_val)); ?></span><span id="id_read_off_obs_deporte" class="css_read_off_obs_deporte<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_obs_deporte; ?>">
 <textarea class="sc-js-input scFormObjectOdd css_obs_deporte_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="white-space: pre-wrap;" name="obs_deporte" id="id_sc_field_obs_deporte" rows="1" cols="50"
 alt="{datatype: 'text', maxLength: 32767, allowedChars: '<?php echo $this->allowedCharsCharset("") ?>', lettersCase: '', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" >
<?php echo $obs_deporte; ?>
</textarea>
</span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_obs_deporte_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_obs_deporte_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
   if (!isset($this->nm_new_label['dejar_alcohol']))
   {
       $this->nm_new_label['dejar_alcohol'] = "Dejar o reducir bebidas alcoholicas";
   }
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $dejar_alcohol = $this->dejar_alcohol;
   $sStyleHidden_dejar_alcohol = '';
   if (isset($this->nmgp_cmp_hidden['dejar_alcohol']) && $this->nmgp_cmp_hidden['dejar_alcohol'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['dejar_alcohol']);
       $sStyleHidden_dejar_alcohol = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_dejar_alcohol = 'display: none;';
   $sStyleReadInp_dejar_alcohol = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['dejar_alcohol']) && $this->nmgp_cmp_readonly['dejar_alcohol'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['dejar_alcohol']);
       $sStyleReadLab_dejar_alcohol = '';
       $sStyleReadInp_dejar_alcohol = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['dejar_alcohol']) && $this->nmgp_cmp_hidden['dejar_alcohol'] == 'off') { $sc_hidden_yes++; ?>
<input type=hidden name="dejar_alcohol" value="<?php echo $this->form_encode_input($this->dejar_alcohol) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>
<?php 
  if ($this->nmgp_opcao != "recarga") 
  {
      $this->dejar_alcohol_1 = explode(";", trim($this->dejar_alcohol));
  } 
  else
  {
      if (empty($this->dejar_alcohol))
      {
          $this->dejar_alcohol_1= array(); 
          $this->dejar_alcohol= "0";
      } 
      else
      {
          $this->dejar_alcohol_1= $this->dejar_alcohol; 
          $this->dejar_alcohol= ""; 
          foreach ($this->dejar_alcohol_1 as $cada_dejar_alcohol)
          {
             if (!empty($dejar_alcohol))
             {
                 $this->dejar_alcohol.= ";"; 
             } 
             $this->dejar_alcohol.= $cada_dejar_alcohol; 
          } 
      } 
  } 
?> 

    <TD class="scFormDataOdd css_dejar_alcohol_line" id="hidden_field_data_dejar_alcohol" style="<?php echo $sStyleHidden_dejar_alcohol; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_dejar_alcohol_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_dejar_alcohol_label" style=""><span id="id_label_dejar_alcohol"><?php echo $this->nm_new_label['dejar_alcohol']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["dejar_alcohol"]) &&  $this->nmgp_cmp_readonly["dejar_alcohol"] == "on") { 

$dejar_alcohol_look = "";
 if ($this->dejar_alcohol == "1") { $dejar_alcohol_look .= "" ;} 
 if (empty($dejar_alcohol_look)) { $dejar_alcohol_look = $this->dejar_alcohol; }
?>
<input type="hidden" name="dejar_alcohol" value="<?php echo $this->form_encode_input($dejar_alcohol) . "\">" . $dejar_alcohol_look . ""; ?>
<?php } else { ?>

<?php

$dejar_alcohol_look = "";
 if ($this->dejar_alcohol == "1") { $dejar_alcohol_look .= "" ;} 
 if (empty($dejar_alcohol_look)) { $dejar_alcohol_look = $this->dejar_alcohol; }
?>
<span id="id_read_on_dejar_alcohol" class="css_dejar_alcohol_line" style="<?php echo $sStyleReadLab_dejar_alcohol; ?>"><?php echo $this->form_format_readonly("dejar_alcohol", $this->form_encode_input($dejar_alcohol_look)); ?></span><span id="id_read_off_dejar_alcohol" class="css_read_off_dejar_alcohol css_dejar_alcohol_line" style="<?php echo $sStyleReadInp_dejar_alcohol; ?>"><?php echo "<div id=\"idAjaxCheckbox_dejar_alcohol\" style=\"display: inline-block\" class=\"css_dejar_alcohol_line\">\r\n"; ?><TABLE cellspacing=0 cellpadding=0 border=0><TR>
  <TD class="scFormDataFontOdd css_dejar_alcohol_line"><?php $tempOptionId = "id-opt-dejar_alcohol" . $sc_seq_vert . "-1"; ?>
 <input type=checkbox id="<?php echo $tempOptionId ?>" class="sc-ui-checkbox-dejar_alcohol sc-ui-checkbox-dejar_alcohol" name="dejar_alcohol[]" value="1"
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_concepto_laboral_mob']['Lookup_dejar_alcohol'][] = '1'; ?>
<?php  if (in_array("1", $this->dejar_alcohol_1))  { echo " checked" ;} ?> onClick="" ><label for="<?php echo $tempOptionId ?>"></label></TD>
</TR></TABLE>
<?php echo "</div>\r\n"; ?></span><?php  }?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_dejar_alcohol_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_dejar_alcohol_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['obs_alcohol']))
    {
        $this->nm_new_label['obs_alcohol'] = "";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $obs_alcohol = $this->obs_alcohol;
   $sStyleHidden_obs_alcohol = '';
   if (isset($this->nmgp_cmp_hidden['obs_alcohol']) && $this->nmgp_cmp_hidden['obs_alcohol'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['obs_alcohol']);
       $sStyleHidden_obs_alcohol = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_obs_alcohol = 'display: none;';
   $sStyleReadInp_obs_alcohol = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['obs_alcohol']) && $this->nmgp_cmp_readonly['obs_alcohol'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['obs_alcohol']);
       $sStyleReadLab_obs_alcohol = '';
       $sStyleReadInp_obs_alcohol = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['obs_alcohol']) && $this->nmgp_cmp_hidden['obs_alcohol'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="obs_alcohol" value="<?php echo $this->form_encode_input($obs_alcohol) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_obs_alcohol_line" id="hidden_field_data_obs_alcohol" style="<?php echo $sStyleHidden_obs_alcohol; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_obs_alcohol_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_obs_alcohol_label" style=""><span id="id_label_obs_alcohol"><?php echo $this->nm_new_label['obs_alcohol']; ?></span></span><br>
<?php
$obs_alcohol_val = str_replace('<br />', '__SC_BREAK_LINE__', nl2br($obs_alcohol));

?>

<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["obs_alcohol"]) &&  $this->nmgp_cmp_readonly["obs_alcohol"] == "on") { 

 ?>
<input type="hidden" name="obs_alcohol" value="<?php echo $this->form_encode_input($obs_alcohol) . "\">" . $obs_alcohol_val . ""; ?>
<?php } else { ?>
<span id="id_read_on_obs_alcohol" class="sc-ui-readonly-obs_alcohol css_obs_alcohol_line" style="<?php echo $sStyleReadLab_obs_alcohol; ?>"><?php echo $this->form_format_readonly("obs_alcohol", $this->form_encode_input($obs_alcohol_val)); ?></span><span id="id_read_off_obs_alcohol" class="css_read_off_obs_alcohol<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_obs_alcohol; ?>">
 <textarea class="sc-js-input scFormObjectOdd css_obs_alcohol_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="white-space: pre-wrap;" name="obs_alcohol" id="id_sc_field_obs_alcohol" rows="1" cols="50"
 alt="{datatype: 'text', maxLength: 32767, allowedChars: '<?php echo $this->allowedCharsCharset("") ?>', lettersCase: '', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" >
<?php echo $obs_alcohol; ?>
</textarea>
</span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_obs_alcohol_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_obs_alcohol_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
   if (!isset($this->nm_new_label['dieta']))
   {
       $this->nm_new_label['dieta'] = "Dieta balanceada";
   }
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $dieta = $this->dieta;
   $sStyleHidden_dieta = '';
   if (isset($this->nmgp_cmp_hidden['dieta']) && $this->nmgp_cmp_hidden['dieta'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['dieta']);
       $sStyleHidden_dieta = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_dieta = 'display: none;';
   $sStyleReadInp_dieta = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['dieta']) && $this->nmgp_cmp_readonly['dieta'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['dieta']);
       $sStyleReadLab_dieta = '';
       $sStyleReadInp_dieta = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['dieta']) && $this->nmgp_cmp_hidden['dieta'] == 'off') { $sc_hidden_yes++; ?>
<input type=hidden name="dieta" value="<?php echo $this->form_encode_input($this->dieta) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>
<?php 
  if ($this->nmgp_opcao != "recarga") 
  {
      $this->dieta_1 = explode(";", trim($this->dieta));
  } 
  else
  {
      if (empty($this->dieta))
      {
          $this->dieta_1= array(); 
          $this->dieta= "0";
      } 
      else
      {
          $this->dieta_1= $this->dieta; 
          $this->dieta= ""; 
          foreach ($this->dieta_1 as $cada_dieta)
          {
             if (!empty($dieta))
             {
                 $this->dieta.= ";"; 
             } 
             $this->dieta.= $cada_dieta; 
          } 
      } 
  } 
?> 

    <TD class="scFormDataOdd css_dieta_line" id="hidden_field_data_dieta" style="<?php echo $sStyleHidden_dieta; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_dieta_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_dieta_label" style=""><span id="id_label_dieta"><?php echo $this->nm_new_label['dieta']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["dieta"]) &&  $this->nmgp_cmp_readonly["dieta"] == "on") { 

$dieta_look = "";
 if ($this->dieta == "1") { $dieta_look .= "" ;} 
 if (empty($dieta_look)) { $dieta_look = $this->dieta; }
?>
<input type="hidden" name="dieta" value="<?php echo $this->form_encode_input($dieta) . "\">" . $dieta_look . ""; ?>
<?php } else { ?>

<?php

$dieta_look = "";
 if ($this->dieta == "1") { $dieta_look .= "" ;} 
 if (empty($dieta_look)) { $dieta_look = $this->dieta; }
?>
<span id="id_read_on_dieta" class="css_dieta_line" style="<?php echo $sStyleReadLab_dieta; ?>"><?php echo $this->form_format_readonly("dieta", $this->form_encode_input($dieta_look)); ?></span><span id="id_read_off_dieta" class="css_read_off_dieta css_dieta_line" style="<?php echo $sStyleReadInp_dieta; ?>"><?php echo "<div id=\"idAjaxCheckbox_dieta\" style=\"display: inline-block\" class=\"css_dieta_line\">\r\n"; ?><TABLE cellspacing=0 cellpadding=0 border=0><TR>
  <TD class="scFormDataFontOdd css_dieta_line"><?php $tempOptionId = "id-opt-dieta" . $sc_seq_vert . "-1"; ?>
 <input type=checkbox id="<?php echo $tempOptionId ?>" class="sc-ui-checkbox-dieta sc-ui-checkbox-dieta" name="dieta[]" value="1"
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_concepto_laboral_mob']['Lookup_dieta'][] = '1'; ?>
<?php  if (in_array("1", $this->dieta_1))  { echo " checked" ;} ?> onClick="" ><label for="<?php echo $tempOptionId ?>"></label></TD>
</TR></TABLE>
<?php echo "</div>\r\n"; ?></span><?php  }?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_dieta_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_dieta_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['obs_dieta']))
    {
        $this->nm_new_label['obs_dieta'] = "";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $obs_dieta = $this->obs_dieta;
   $sStyleHidden_obs_dieta = '';
   if (isset($this->nmgp_cmp_hidden['obs_dieta']) && $this->nmgp_cmp_hidden['obs_dieta'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['obs_dieta']);
       $sStyleHidden_obs_dieta = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_obs_dieta = 'display: none;';
   $sStyleReadInp_obs_dieta = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['obs_dieta']) && $this->nmgp_cmp_readonly['obs_dieta'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['obs_dieta']);
       $sStyleReadLab_obs_dieta = '';
       $sStyleReadInp_obs_dieta = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['obs_dieta']) && $this->nmgp_cmp_hidden['obs_dieta'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="obs_dieta" value="<?php echo $this->form_encode_input($obs_dieta) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_obs_dieta_line" id="hidden_field_data_obs_dieta" style="<?php echo $sStyleHidden_obs_dieta; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_obs_dieta_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_obs_dieta_label" style=""><span id="id_label_obs_dieta"><?php echo $this->nm_new_label['obs_dieta']; ?></span></span><br>
<?php
$obs_dieta_val = str_replace('<br />', '__SC_BREAK_LINE__', nl2br($obs_dieta));

?>

<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["obs_dieta"]) &&  $this->nmgp_cmp_readonly["obs_dieta"] == "on") { 

 ?>
<input type="hidden" name="obs_dieta" value="<?php echo $this->form_encode_input($obs_dieta) . "\">" . $obs_dieta_val . ""; ?>
<?php } else { ?>
<span id="id_read_on_obs_dieta" class="sc-ui-readonly-obs_dieta css_obs_dieta_line" style="<?php echo $sStyleReadLab_obs_dieta; ?>"><?php echo $this->form_format_readonly("obs_dieta", $this->form_encode_input($obs_dieta_val)); ?></span><span id="id_read_off_obs_dieta" class="css_read_off_obs_dieta<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_obs_dieta; ?>">
 <textarea class="sc-js-input scFormObjectOdd css_obs_dieta_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="white-space: pre-wrap;" name="obs_dieta" id="id_sc_field_obs_dieta" rows="1" cols="50"
 alt="{datatype: 'text', maxLength: 32767, allowedChars: '<?php echo $this->allowedCharsCharset("") ?>', lettersCase: '', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" >
<?php echo $obs_dieta; ?>
</textarea>
</span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_obs_dieta_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_obs_dieta_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 






<?php $sStyleHidden_obs_dieta_dumb = ('' == $sStyleHidden_obs_dieta) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_obs_dieta_dumb" style="<?php echo $sStyleHidden_obs_dieta_dumb; ?>"></TD>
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
       <TD align="" valign="" class="scFormBlockFont">Recomendaciones Médicas</TD>
       
      </TR>
     </TABLE>
    </TD>




   </tr>
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
   if (!isset($this->nm_new_label['manejo_medico']))
   {
       $this->nm_new_label['manejo_medico'] = "Continuar manejo médico";
   }
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $manejo_medico = $this->manejo_medico;
   $sStyleHidden_manejo_medico = '';
   if (isset($this->nmgp_cmp_hidden['manejo_medico']) && $this->nmgp_cmp_hidden['manejo_medico'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['manejo_medico']);
       $sStyleHidden_manejo_medico = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_manejo_medico = 'display: none;';
   $sStyleReadInp_manejo_medico = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['manejo_medico']) && $this->nmgp_cmp_readonly['manejo_medico'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['manejo_medico']);
       $sStyleReadLab_manejo_medico = '';
       $sStyleReadInp_manejo_medico = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['manejo_medico']) && $this->nmgp_cmp_hidden['manejo_medico'] == 'off') { $sc_hidden_yes++; ?>
<input type=hidden name="manejo_medico" value="<?php echo $this->form_encode_input($this->manejo_medico) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>
<?php 
  if ($this->nmgp_opcao != "recarga") 
  {
      $this->manejo_medico_1 = explode(";", trim($this->manejo_medico));
  } 
  else
  {
      if (empty($this->manejo_medico))
      {
          $this->manejo_medico_1= array(); 
          $this->manejo_medico= "0";
      } 
      else
      {
          $this->manejo_medico_1= $this->manejo_medico; 
          $this->manejo_medico= ""; 
          foreach ($this->manejo_medico_1 as $cada_manejo_medico)
          {
             if (!empty($manejo_medico))
             {
                 $this->manejo_medico.= ";"; 
             } 
             $this->manejo_medico.= $cada_manejo_medico; 
          } 
      } 
  } 
?> 

    <TD class="scFormDataOdd css_manejo_medico_line" id="hidden_field_data_manejo_medico" style="<?php echo $sStyleHidden_manejo_medico; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_manejo_medico_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_manejo_medico_label" style=""><span id="id_label_manejo_medico"><?php echo $this->nm_new_label['manejo_medico']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["manejo_medico"]) &&  $this->nmgp_cmp_readonly["manejo_medico"] == "on") { 

$manejo_medico_look = "";
 if ($this->manejo_medico == "1") { $manejo_medico_look .= "" ;} 
 if (empty($manejo_medico_look)) { $manejo_medico_look = $this->manejo_medico; }
?>
<input type="hidden" name="manejo_medico" value="<?php echo $this->form_encode_input($manejo_medico) . "\">" . $manejo_medico_look . ""; ?>
<?php } else { ?>

<?php

$manejo_medico_look = "";
 if ($this->manejo_medico == "1") { $manejo_medico_look .= "" ;} 
 if (empty($manejo_medico_look)) { $manejo_medico_look = $this->manejo_medico; }
?>
<span id="id_read_on_manejo_medico" class="css_manejo_medico_line" style="<?php echo $sStyleReadLab_manejo_medico; ?>"><?php echo $this->form_format_readonly("manejo_medico", $this->form_encode_input($manejo_medico_look)); ?></span><span id="id_read_off_manejo_medico" class="css_read_off_manejo_medico css_manejo_medico_line" style="<?php echo $sStyleReadInp_manejo_medico; ?>"><?php echo "<div id=\"idAjaxCheckbox_manejo_medico\" style=\"display: inline-block\" class=\"css_manejo_medico_line\">\r\n"; ?><TABLE cellspacing=0 cellpadding=0 border=0><TR>
  <TD class="scFormDataFontOdd css_manejo_medico_line"><?php $tempOptionId = "id-opt-manejo_medico" . $sc_seq_vert . "-1"; ?>
 <input type=checkbox id="<?php echo $tempOptionId ?>" class="sc-ui-checkbox-manejo_medico sc-ui-checkbox-manejo_medico" name="manejo_medico[]" value="1"
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_concepto_laboral_mob']['Lookup_manejo_medico'][] = '1'; ?>
<?php  if (in_array("1", $this->manejo_medico_1))  { echo " checked" ;} ?> onClick="" ><label for="<?php echo $tempOptionId ?>"></label></TD>
</TR></TABLE>
<?php echo "</div>\r\n"; ?></span><?php  }?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_manejo_medico_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_manejo_medico_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['obs_manejo']))
    {
        $this->nm_new_label['obs_manejo'] = " ";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $obs_manejo = $this->obs_manejo;
   $sStyleHidden_obs_manejo = '';
   if (isset($this->nmgp_cmp_hidden['obs_manejo']) && $this->nmgp_cmp_hidden['obs_manejo'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['obs_manejo']);
       $sStyleHidden_obs_manejo = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_obs_manejo = 'display: none;';
   $sStyleReadInp_obs_manejo = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['obs_manejo']) && $this->nmgp_cmp_readonly['obs_manejo'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['obs_manejo']);
       $sStyleReadLab_obs_manejo = '';
       $sStyleReadInp_obs_manejo = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['obs_manejo']) && $this->nmgp_cmp_hidden['obs_manejo'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="obs_manejo" value="<?php echo $this->form_encode_input($obs_manejo) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_obs_manejo_line" id="hidden_field_data_obs_manejo" style="<?php echo $sStyleHidden_obs_manejo; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_obs_manejo_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_obs_manejo_label" style=""><span id="id_label_obs_manejo"><?php echo $this->nm_new_label['obs_manejo']; ?></span></span><br>
<?php
$obs_manejo_val = str_replace('<br />', '__SC_BREAK_LINE__', nl2br($obs_manejo));

?>

<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["obs_manejo"]) &&  $this->nmgp_cmp_readonly["obs_manejo"] == "on") { 

 ?>
<input type="hidden" name="obs_manejo" value="<?php echo $this->form_encode_input($obs_manejo) . "\">" . $obs_manejo_val . ""; ?>
<?php } else { ?>
<span id="id_read_on_obs_manejo" class="sc-ui-readonly-obs_manejo css_obs_manejo_line" style="<?php echo $sStyleReadLab_obs_manejo; ?>"><?php echo $this->form_format_readonly("obs_manejo", $this->form_encode_input($obs_manejo_val)); ?></span><span id="id_read_off_obs_manejo" class="css_read_off_obs_manejo<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_obs_manejo; ?>">
 <textarea class="sc-js-input scFormObjectOdd css_obs_manejo_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="white-space: pre-wrap;" name="obs_manejo" id="id_sc_field_obs_manejo" rows="1" cols="50"
 alt="{datatype: 'text', maxLength: 32767, allowedChars: '<?php echo $this->allowedCharsCharset("") ?>', lettersCase: '', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" >
<?php echo $obs_manejo; ?>
</textarea>
</span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_obs_manejo_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_obs_manejo_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
   if (!isset($this->nm_new_label['seguimiento_arp']))
   {
       $this->nm_new_label['seguimiento_arp'] = "Seguimiento caso por ARL";
   }
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $seguimiento_arp = $this->seguimiento_arp;
   $sStyleHidden_seguimiento_arp = '';
   if (isset($this->nmgp_cmp_hidden['seguimiento_arp']) && $this->nmgp_cmp_hidden['seguimiento_arp'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['seguimiento_arp']);
       $sStyleHidden_seguimiento_arp = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_seguimiento_arp = 'display: none;';
   $sStyleReadInp_seguimiento_arp = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['seguimiento_arp']) && $this->nmgp_cmp_readonly['seguimiento_arp'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['seguimiento_arp']);
       $sStyleReadLab_seguimiento_arp = '';
       $sStyleReadInp_seguimiento_arp = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['seguimiento_arp']) && $this->nmgp_cmp_hidden['seguimiento_arp'] == 'off') { $sc_hidden_yes++; ?>
<input type=hidden name="seguimiento_arp" value="<?php echo $this->form_encode_input($this->seguimiento_arp) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>
<?php 
  if ($this->nmgp_opcao != "recarga") 
  {
      $this->seguimiento_arp_1 = explode(";", trim($this->seguimiento_arp));
  } 
  else
  {
      if (empty($this->seguimiento_arp))
      {
          $this->seguimiento_arp_1= array(); 
          $this->seguimiento_arp= "0";
      } 
      else
      {
          $this->seguimiento_arp_1= $this->seguimiento_arp; 
          $this->seguimiento_arp= ""; 
          foreach ($this->seguimiento_arp_1 as $cada_seguimiento_arp)
          {
             if (!empty($seguimiento_arp))
             {
                 $this->seguimiento_arp.= ";"; 
             } 
             $this->seguimiento_arp.= $cada_seguimiento_arp; 
          } 
      } 
  } 
?> 

    <TD class="scFormDataOdd css_seguimiento_arp_line" id="hidden_field_data_seguimiento_arp" style="<?php echo $sStyleHidden_seguimiento_arp; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_seguimiento_arp_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_seguimiento_arp_label" style=""><span id="id_label_seguimiento_arp"><?php echo $this->nm_new_label['seguimiento_arp']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["seguimiento_arp"]) &&  $this->nmgp_cmp_readonly["seguimiento_arp"] == "on") { 

$seguimiento_arp_look = "";
 if ($this->seguimiento_arp == "1") { $seguimiento_arp_look .= "" ;} 
 if (empty($seguimiento_arp_look)) { $seguimiento_arp_look = $this->seguimiento_arp; }
?>
<input type="hidden" name="seguimiento_arp" value="<?php echo $this->form_encode_input($seguimiento_arp) . "\">" . $seguimiento_arp_look . ""; ?>
<?php } else { ?>

<?php

$seguimiento_arp_look = "";
 if ($this->seguimiento_arp == "1") { $seguimiento_arp_look .= "" ;} 
 if (empty($seguimiento_arp_look)) { $seguimiento_arp_look = $this->seguimiento_arp; }
?>
<span id="id_read_on_seguimiento_arp" class="css_seguimiento_arp_line" style="<?php echo $sStyleReadLab_seguimiento_arp; ?>"><?php echo $this->form_format_readonly("seguimiento_arp", $this->form_encode_input($seguimiento_arp_look)); ?></span><span id="id_read_off_seguimiento_arp" class="css_read_off_seguimiento_arp css_seguimiento_arp_line" style="<?php echo $sStyleReadInp_seguimiento_arp; ?>"><?php echo "<div id=\"idAjaxCheckbox_seguimiento_arp\" style=\"display: inline-block\" class=\"css_seguimiento_arp_line\">\r\n"; ?><TABLE cellspacing=0 cellpadding=0 border=0><TR>
  <TD class="scFormDataFontOdd css_seguimiento_arp_line"><?php $tempOptionId = "id-opt-seguimiento_arp" . $sc_seq_vert . "-1"; ?>
 <input type=checkbox id="<?php echo $tempOptionId ?>" class="sc-ui-checkbox-seguimiento_arp sc-ui-checkbox-seguimiento_arp" name="seguimiento_arp[]" value="1"
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_concepto_laboral_mob']['Lookup_seguimiento_arp'][] = '1'; ?>
<?php  if (in_array("1", $this->seguimiento_arp_1))  { echo " checked" ;} ?> onClick="" ><label for="<?php echo $tempOptionId ?>"></label></TD>
</TR></TABLE>
<?php echo "</div>\r\n"; ?></span><?php  }?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_seguimiento_arp_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_seguimiento_arp_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['obs_seguimiento']))
    {
        $this->nm_new_label['obs_seguimiento'] = "";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $obs_seguimiento = $this->obs_seguimiento;
   $sStyleHidden_obs_seguimiento = '';
   if (isset($this->nmgp_cmp_hidden['obs_seguimiento']) && $this->nmgp_cmp_hidden['obs_seguimiento'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['obs_seguimiento']);
       $sStyleHidden_obs_seguimiento = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_obs_seguimiento = 'display: none;';
   $sStyleReadInp_obs_seguimiento = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['obs_seguimiento']) && $this->nmgp_cmp_readonly['obs_seguimiento'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['obs_seguimiento']);
       $sStyleReadLab_obs_seguimiento = '';
       $sStyleReadInp_obs_seguimiento = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['obs_seguimiento']) && $this->nmgp_cmp_hidden['obs_seguimiento'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="obs_seguimiento" value="<?php echo $this->form_encode_input($obs_seguimiento) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_obs_seguimiento_line" id="hidden_field_data_obs_seguimiento" style="<?php echo $sStyleHidden_obs_seguimiento; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_obs_seguimiento_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_obs_seguimiento_label" style=""><span id="id_label_obs_seguimiento"><?php echo $this->nm_new_label['obs_seguimiento']; ?></span></span><br>
<?php
$obs_seguimiento_val = str_replace('<br />', '__SC_BREAK_LINE__', nl2br($obs_seguimiento));

?>

<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["obs_seguimiento"]) &&  $this->nmgp_cmp_readonly["obs_seguimiento"] == "on") { 

 ?>
<input type="hidden" name="obs_seguimiento" value="<?php echo $this->form_encode_input($obs_seguimiento) . "\">" . $obs_seguimiento_val . ""; ?>
<?php } else { ?>
<span id="id_read_on_obs_seguimiento" class="sc-ui-readonly-obs_seguimiento css_obs_seguimiento_line" style="<?php echo $sStyleReadLab_obs_seguimiento; ?>"><?php echo $this->form_format_readonly("obs_seguimiento", $this->form_encode_input($obs_seguimiento_val)); ?></span><span id="id_read_off_obs_seguimiento" class="css_read_off_obs_seguimiento<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_obs_seguimiento; ?>">
 <textarea class="sc-js-input scFormObjectOdd css_obs_seguimiento_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="white-space: pre-wrap;" name="obs_seguimiento" id="id_sc_field_obs_seguimiento" rows="1" cols="50"
 alt="{datatype: 'text', maxLength: 32767, allowedChars: '<?php echo $this->allowedCharsCharset("") ?>', lettersCase: '', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" >
<?php echo $obs_seguimiento; ?>
</textarea>
</span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_obs_seguimiento_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_obs_seguimiento_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
   if (!isset($this->nm_new_label['remision_eps']))
   {
       $this->nm_new_label['remision_eps'] = "Remisión a EPS";
   }
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $remision_eps = $this->remision_eps;
   $sStyleHidden_remision_eps = '';
   if (isset($this->nmgp_cmp_hidden['remision_eps']) && $this->nmgp_cmp_hidden['remision_eps'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['remision_eps']);
       $sStyleHidden_remision_eps = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_remision_eps = 'display: none;';
   $sStyleReadInp_remision_eps = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['remision_eps']) && $this->nmgp_cmp_readonly['remision_eps'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['remision_eps']);
       $sStyleReadLab_remision_eps = '';
       $sStyleReadInp_remision_eps = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['remision_eps']) && $this->nmgp_cmp_hidden['remision_eps'] == 'off') { $sc_hidden_yes++; ?>
<input type=hidden name="remision_eps" value="<?php echo $this->form_encode_input($this->remision_eps) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>
<?php 
  if ($this->nmgp_opcao != "recarga") 
  {
      $this->remision_eps_1 = explode(";", trim($this->remision_eps));
  } 
  else
  {
      if (empty($this->remision_eps))
      {
          $this->remision_eps_1= array(); 
          $this->remision_eps= "0";
      } 
      else
      {
          $this->remision_eps_1= $this->remision_eps; 
          $this->remision_eps= ""; 
          foreach ($this->remision_eps_1 as $cada_remision_eps)
          {
             if (!empty($remision_eps))
             {
                 $this->remision_eps.= ";"; 
             } 
             $this->remision_eps.= $cada_remision_eps; 
          } 
      } 
  } 
?> 

    <TD class="scFormDataOdd css_remision_eps_line" id="hidden_field_data_remision_eps" style="<?php echo $sStyleHidden_remision_eps; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_remision_eps_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_remision_eps_label" style=""><span id="id_label_remision_eps"><?php echo $this->nm_new_label['remision_eps']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["remision_eps"]) &&  $this->nmgp_cmp_readonly["remision_eps"] == "on") { 

$remision_eps_look = "";
 if ($this->remision_eps == "1") { $remision_eps_look .= "" ;} 
 if (empty($remision_eps_look)) { $remision_eps_look = $this->remision_eps; }
?>
<input type="hidden" name="remision_eps" value="<?php echo $this->form_encode_input($remision_eps) . "\">" . $remision_eps_look . ""; ?>
<?php } else { ?>

<?php

$remision_eps_look = "";
 if ($this->remision_eps == "1") { $remision_eps_look .= "" ;} 
 if (empty($remision_eps_look)) { $remision_eps_look = $this->remision_eps; }
?>
<span id="id_read_on_remision_eps" class="css_remision_eps_line" style="<?php echo $sStyleReadLab_remision_eps; ?>"><?php echo $this->form_format_readonly("remision_eps", $this->form_encode_input($remision_eps_look)); ?></span><span id="id_read_off_remision_eps" class="css_read_off_remision_eps css_remision_eps_line" style="<?php echo $sStyleReadInp_remision_eps; ?>"><?php echo "<div id=\"idAjaxCheckbox_remision_eps\" style=\"display: inline-block\" class=\"css_remision_eps_line\">\r\n"; ?><TABLE cellspacing=0 cellpadding=0 border=0><TR>
  <TD class="scFormDataFontOdd css_remision_eps_line"><?php $tempOptionId = "id-opt-remision_eps" . $sc_seq_vert . "-1"; ?>
 <input type=checkbox id="<?php echo $tempOptionId ?>" class="sc-ui-checkbox-remision_eps sc-ui-checkbox-remision_eps" name="remision_eps[]" value="1"
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_concepto_laboral_mob']['Lookup_remision_eps'][] = '1'; ?>
<?php  if (in_array("1", $this->remision_eps_1))  { echo " checked" ;} ?> onClick="" ><label for="<?php echo $tempOptionId ?>"></label></TD>
</TR></TABLE>
<?php echo "</div>\r\n"; ?></span><?php  }?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_remision_eps_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_remision_eps_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['obs_remision']))
    {
        $this->nm_new_label['obs_remision'] = "";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $obs_remision = $this->obs_remision;
   $sStyleHidden_obs_remision = '';
   if (isset($this->nmgp_cmp_hidden['obs_remision']) && $this->nmgp_cmp_hidden['obs_remision'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['obs_remision']);
       $sStyleHidden_obs_remision = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_obs_remision = 'display: none;';
   $sStyleReadInp_obs_remision = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['obs_remision']) && $this->nmgp_cmp_readonly['obs_remision'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['obs_remision']);
       $sStyleReadLab_obs_remision = '';
       $sStyleReadInp_obs_remision = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['obs_remision']) && $this->nmgp_cmp_hidden['obs_remision'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="obs_remision" value="<?php echo $this->form_encode_input($obs_remision) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_obs_remision_line" id="hidden_field_data_obs_remision" style="<?php echo $sStyleHidden_obs_remision; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_obs_remision_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_obs_remision_label" style=""><span id="id_label_obs_remision"><?php echo $this->nm_new_label['obs_remision']; ?></span></span><br>
<?php
$obs_remision_val = str_replace('<br />', '__SC_BREAK_LINE__', nl2br($obs_remision));

?>

<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["obs_remision"]) &&  $this->nmgp_cmp_readonly["obs_remision"] == "on") { 

 ?>
<input type="hidden" name="obs_remision" value="<?php echo $this->form_encode_input($obs_remision) . "\">" . $obs_remision_val . ""; ?>
<?php } else { ?>
<span id="id_read_on_obs_remision" class="sc-ui-readonly-obs_remision css_obs_remision_line" style="<?php echo $sStyleReadLab_obs_remision; ?>"><?php echo $this->form_format_readonly("obs_remision", $this->form_encode_input($obs_remision_val)); ?></span><span id="id_read_off_obs_remision" class="css_read_off_obs_remision<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_obs_remision; ?>">
 <textarea class="sc-js-input scFormObjectOdd css_obs_remision_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="white-space: pre-wrap;" name="obs_remision" id="id_sc_field_obs_remision" rows="1" cols="50"
 alt="{datatype: 'text', maxLength: 32767, allowedChars: '<?php echo $this->allowedCharsCharset("") ?>', lettersCase: '', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" >
<?php echo $obs_remision; ?>
</textarea>
</span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_obs_remision_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_obs_remision_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
   if (!isset($this->nm_new_label['medias_antivarices']))
   {
       $this->nm_new_label['medias_antivarices'] = "Usar medias antivárices";
   }
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $medias_antivarices = $this->medias_antivarices;
   $sStyleHidden_medias_antivarices = '';
   if (isset($this->nmgp_cmp_hidden['medias_antivarices']) && $this->nmgp_cmp_hidden['medias_antivarices'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['medias_antivarices']);
       $sStyleHidden_medias_antivarices = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_medias_antivarices = 'display: none;';
   $sStyleReadInp_medias_antivarices = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['medias_antivarices']) && $this->nmgp_cmp_readonly['medias_antivarices'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['medias_antivarices']);
       $sStyleReadLab_medias_antivarices = '';
       $sStyleReadInp_medias_antivarices = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['medias_antivarices']) && $this->nmgp_cmp_hidden['medias_antivarices'] == 'off') { $sc_hidden_yes++; ?>
<input type=hidden name="medias_antivarices" value="<?php echo $this->form_encode_input($this->medias_antivarices) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>
<?php 
  if ($this->nmgp_opcao != "recarga") 
  {
      $this->medias_antivarices_1 = explode(";", trim($this->medias_antivarices));
  } 
  else
  {
      if (empty($this->medias_antivarices))
      {
          $this->medias_antivarices_1= array(); 
          $this->medias_antivarices= "0";
      } 
      else
      {
          $this->medias_antivarices_1= $this->medias_antivarices; 
          $this->medias_antivarices= ""; 
          foreach ($this->medias_antivarices_1 as $cada_medias_antivarices)
          {
             if (!empty($medias_antivarices))
             {
                 $this->medias_antivarices.= ";"; 
             } 
             $this->medias_antivarices.= $cada_medias_antivarices; 
          } 
      } 
  } 
?> 

    <TD class="scFormDataOdd css_medias_antivarices_line" id="hidden_field_data_medias_antivarices" style="<?php echo $sStyleHidden_medias_antivarices; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_medias_antivarices_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_medias_antivarices_label" style=""><span id="id_label_medias_antivarices"><?php echo $this->nm_new_label['medias_antivarices']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["medias_antivarices"]) &&  $this->nmgp_cmp_readonly["medias_antivarices"] == "on") { 

$medias_antivarices_look = "";
 if ($this->medias_antivarices == "1") { $medias_antivarices_look .= "" ;} 
 if (empty($medias_antivarices_look)) { $medias_antivarices_look = $this->medias_antivarices; }
?>
<input type="hidden" name="medias_antivarices" value="<?php echo $this->form_encode_input($medias_antivarices) . "\">" . $medias_antivarices_look . ""; ?>
<?php } else { ?>

<?php

$medias_antivarices_look = "";
 if ($this->medias_antivarices == "1") { $medias_antivarices_look .= "" ;} 
 if (empty($medias_antivarices_look)) { $medias_antivarices_look = $this->medias_antivarices; }
?>
<span id="id_read_on_medias_antivarices" class="css_medias_antivarices_line" style="<?php echo $sStyleReadLab_medias_antivarices; ?>"><?php echo $this->form_format_readonly("medias_antivarices", $this->form_encode_input($medias_antivarices_look)); ?></span><span id="id_read_off_medias_antivarices" class="css_read_off_medias_antivarices css_medias_antivarices_line" style="<?php echo $sStyleReadInp_medias_antivarices; ?>"><?php echo "<div id=\"idAjaxCheckbox_medias_antivarices\" style=\"display: inline-block\" class=\"css_medias_antivarices_line\">\r\n"; ?><TABLE cellspacing=0 cellpadding=0 border=0><TR>
  <TD class="scFormDataFontOdd css_medias_antivarices_line"><?php $tempOptionId = "id-opt-medias_antivarices" . $sc_seq_vert . "-1"; ?>
 <input type=checkbox id="<?php echo $tempOptionId ?>" class="sc-ui-checkbox-medias_antivarices sc-ui-checkbox-medias_antivarices" name="medias_antivarices[]" value="1"
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_concepto_laboral_mob']['Lookup_medias_antivarices'][] = '1'; ?>
<?php  if (in_array("1", $this->medias_antivarices_1))  { echo " checked" ;} ?> onClick="" ><label for="<?php echo $tempOptionId ?>"></label></TD>
</TR></TABLE>
<?php echo "</div>\r\n"; ?></span><?php  }?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_medias_antivarices_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_medias_antivarices_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['obs_medias']))
    {
        $this->nm_new_label['obs_medias'] = "";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $obs_medias = $this->obs_medias;
   $sStyleHidden_obs_medias = '';
   if (isset($this->nmgp_cmp_hidden['obs_medias']) && $this->nmgp_cmp_hidden['obs_medias'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['obs_medias']);
       $sStyleHidden_obs_medias = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_obs_medias = 'display: none;';
   $sStyleReadInp_obs_medias = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['obs_medias']) && $this->nmgp_cmp_readonly['obs_medias'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['obs_medias']);
       $sStyleReadLab_obs_medias = '';
       $sStyleReadInp_obs_medias = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['obs_medias']) && $this->nmgp_cmp_hidden['obs_medias'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="obs_medias" value="<?php echo $this->form_encode_input($obs_medias) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_obs_medias_line" id="hidden_field_data_obs_medias" style="<?php echo $sStyleHidden_obs_medias; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_obs_medias_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_obs_medias_label" style=""><span id="id_label_obs_medias"><?php echo $this->nm_new_label['obs_medias']; ?></span></span><br>
<?php
$obs_medias_val = str_replace('<br />', '__SC_BREAK_LINE__', nl2br($obs_medias));

?>

<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["obs_medias"]) &&  $this->nmgp_cmp_readonly["obs_medias"] == "on") { 

 ?>
<input type="hidden" name="obs_medias" value="<?php echo $this->form_encode_input($obs_medias) . "\">" . $obs_medias_val . ""; ?>
<?php } else { ?>
<span id="id_read_on_obs_medias" class="sc-ui-readonly-obs_medias css_obs_medias_line" style="<?php echo $sStyleReadLab_obs_medias; ?>"><?php echo $this->form_format_readonly("obs_medias", $this->form_encode_input($obs_medias_val)); ?></span><span id="id_read_off_obs_medias" class="css_read_off_obs_medias<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_obs_medias; ?>">
 <textarea class="sc-js-input scFormObjectOdd css_obs_medias_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="white-space: pre-wrap;" name="obs_medias" id="id_sc_field_obs_medias" rows="1" cols="50"
 alt="{datatype: 'text', maxLength: 32767, allowedChars: '<?php echo $this->allowedCharsCharset("") ?>', lettersCase: '', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" >
<?php echo $obs_medias; ?>
</textarea>
</span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_obs_medias_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_obs_medias_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
   if (!isset($this->nm_new_label['gafas_formuladas']))
   {
       $this->nm_new_label['gafas_formuladas'] = "Gafas de seguridad formuladas";
   }
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $gafas_formuladas = $this->gafas_formuladas;
   $sStyleHidden_gafas_formuladas = '';
   if (isset($this->nmgp_cmp_hidden['gafas_formuladas']) && $this->nmgp_cmp_hidden['gafas_formuladas'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['gafas_formuladas']);
       $sStyleHidden_gafas_formuladas = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_gafas_formuladas = 'display: none;';
   $sStyleReadInp_gafas_formuladas = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['gafas_formuladas']) && $this->nmgp_cmp_readonly['gafas_formuladas'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['gafas_formuladas']);
       $sStyleReadLab_gafas_formuladas = '';
       $sStyleReadInp_gafas_formuladas = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['gafas_formuladas']) && $this->nmgp_cmp_hidden['gafas_formuladas'] == 'off') { $sc_hidden_yes++; ?>
<input type=hidden name="gafas_formuladas" value="<?php echo $this->form_encode_input($this->gafas_formuladas) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>
<?php 
  if ($this->nmgp_opcao != "recarga") 
  {
      $this->gafas_formuladas_1 = explode(";", trim($this->gafas_formuladas));
  } 
  else
  {
      if (empty($this->gafas_formuladas))
      {
          $this->gafas_formuladas_1= array(); 
          $this->gafas_formuladas= "0";
      } 
      else
      {
          $this->gafas_formuladas_1= $this->gafas_formuladas; 
          $this->gafas_formuladas= ""; 
          foreach ($this->gafas_formuladas_1 as $cada_gafas_formuladas)
          {
             if (!empty($gafas_formuladas))
             {
                 $this->gafas_formuladas.= ";"; 
             } 
             $this->gafas_formuladas.= $cada_gafas_formuladas; 
          } 
      } 
  } 
?> 

    <TD class="scFormDataOdd css_gafas_formuladas_line" id="hidden_field_data_gafas_formuladas" style="<?php echo $sStyleHidden_gafas_formuladas; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_gafas_formuladas_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_gafas_formuladas_label" style=""><span id="id_label_gafas_formuladas"><?php echo $this->nm_new_label['gafas_formuladas']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["gafas_formuladas"]) &&  $this->nmgp_cmp_readonly["gafas_formuladas"] == "on") { 

$gafas_formuladas_look = "";
 if ($this->gafas_formuladas == "1") { $gafas_formuladas_look .= "" ;} 
 if (empty($gafas_formuladas_look)) { $gafas_formuladas_look = $this->gafas_formuladas; }
?>
<input type="hidden" name="gafas_formuladas" value="<?php echo $this->form_encode_input($gafas_formuladas) . "\">" . $gafas_formuladas_look . ""; ?>
<?php } else { ?>

<?php

$gafas_formuladas_look = "";
 if ($this->gafas_formuladas == "1") { $gafas_formuladas_look .= "" ;} 
 if (empty($gafas_formuladas_look)) { $gafas_formuladas_look = $this->gafas_formuladas; }
?>
<span id="id_read_on_gafas_formuladas" class="css_gafas_formuladas_line" style="<?php echo $sStyleReadLab_gafas_formuladas; ?>"><?php echo $this->form_format_readonly("gafas_formuladas", $this->form_encode_input($gafas_formuladas_look)); ?></span><span id="id_read_off_gafas_formuladas" class="css_read_off_gafas_formuladas css_gafas_formuladas_line" style="<?php echo $sStyleReadInp_gafas_formuladas; ?>"><?php echo "<div id=\"idAjaxCheckbox_gafas_formuladas\" style=\"display: inline-block\" class=\"css_gafas_formuladas_line\">\r\n"; ?><TABLE cellspacing=0 cellpadding=0 border=0><TR>
  <TD class="scFormDataFontOdd css_gafas_formuladas_line"><?php $tempOptionId = "id-opt-gafas_formuladas" . $sc_seq_vert . "-1"; ?>
 <input type=checkbox id="<?php echo $tempOptionId ?>" class="sc-ui-checkbox-gafas_formuladas sc-ui-checkbox-gafas_formuladas" name="gafas_formuladas[]" value="1"
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_concepto_laboral_mob']['Lookup_gafas_formuladas'][] = '1'; ?>
<?php  if (in_array("1", $this->gafas_formuladas_1))  { echo " checked" ;} ?> onClick="" ><label for="<?php echo $tempOptionId ?>"></label></TD>
</TR></TABLE>
<?php echo "</div>\r\n"; ?></span><?php  }?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_gafas_formuladas_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_gafas_formuladas_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['obs_gafas']))
    {
        $this->nm_new_label['obs_gafas'] = "";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $obs_gafas = $this->obs_gafas;
   $sStyleHidden_obs_gafas = '';
   if (isset($this->nmgp_cmp_hidden['obs_gafas']) && $this->nmgp_cmp_hidden['obs_gafas'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['obs_gafas']);
       $sStyleHidden_obs_gafas = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_obs_gafas = 'display: none;';
   $sStyleReadInp_obs_gafas = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['obs_gafas']) && $this->nmgp_cmp_readonly['obs_gafas'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['obs_gafas']);
       $sStyleReadLab_obs_gafas = '';
       $sStyleReadInp_obs_gafas = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['obs_gafas']) && $this->nmgp_cmp_hidden['obs_gafas'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="obs_gafas" value="<?php echo $this->form_encode_input($obs_gafas) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_obs_gafas_line" id="hidden_field_data_obs_gafas" style="<?php echo $sStyleHidden_obs_gafas; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_obs_gafas_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_obs_gafas_label" style=""><span id="id_label_obs_gafas"><?php echo $this->nm_new_label['obs_gafas']; ?></span></span><br>
<?php
$obs_gafas_val = str_replace('<br />', '__SC_BREAK_LINE__', nl2br($obs_gafas));

?>

<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["obs_gafas"]) &&  $this->nmgp_cmp_readonly["obs_gafas"] == "on") { 

 ?>
<input type="hidden" name="obs_gafas" value="<?php echo $this->form_encode_input($obs_gafas) . "\">" . $obs_gafas_val . ""; ?>
<?php } else { ?>
<span id="id_read_on_obs_gafas" class="sc-ui-readonly-obs_gafas css_obs_gafas_line" style="<?php echo $sStyleReadLab_obs_gafas; ?>"><?php echo $this->form_format_readonly("obs_gafas", $this->form_encode_input($obs_gafas_val)); ?></span><span id="id_read_off_obs_gafas" class="css_read_off_obs_gafas<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_obs_gafas; ?>">
 <textarea class="sc-js-input scFormObjectOdd css_obs_gafas_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="white-space: pre-wrap;" name="obs_gafas" id="id_sc_field_obs_gafas" rows="1" cols="50"
 alt="{datatype: 'text', maxLength: 32767, allowedChars: '<?php echo $this->allowedCharsCharset("") ?>', lettersCase: '', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" >
<?php echo $obs_gafas; ?>
</textarea>
</span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_obs_gafas_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_obs_gafas_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
   if (!isset($this->nm_new_label['correccion_visual']))
   {
       $this->nm_new_label['correccion_visual'] = "Usar corrección visual";
   }
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $correccion_visual = $this->correccion_visual;
   $sStyleHidden_correccion_visual = '';
   if (isset($this->nmgp_cmp_hidden['correccion_visual']) && $this->nmgp_cmp_hidden['correccion_visual'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['correccion_visual']);
       $sStyleHidden_correccion_visual = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_correccion_visual = 'display: none;';
   $sStyleReadInp_correccion_visual = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['correccion_visual']) && $this->nmgp_cmp_readonly['correccion_visual'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['correccion_visual']);
       $sStyleReadLab_correccion_visual = '';
       $sStyleReadInp_correccion_visual = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['correccion_visual']) && $this->nmgp_cmp_hidden['correccion_visual'] == 'off') { $sc_hidden_yes++; ?>
<input type=hidden name="correccion_visual" value="<?php echo $this->form_encode_input($this->correccion_visual) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>
<?php 
  if ($this->nmgp_opcao != "recarga") 
  {
      $this->correccion_visual_1 = explode(";", trim($this->correccion_visual));
  } 
  else
  {
      if (empty($this->correccion_visual))
      {
          $this->correccion_visual_1= array(); 
          $this->correccion_visual= "0";
      } 
      else
      {
          $this->correccion_visual_1= $this->correccion_visual; 
          $this->correccion_visual= ""; 
          foreach ($this->correccion_visual_1 as $cada_correccion_visual)
          {
             if (!empty($correccion_visual))
             {
                 $this->correccion_visual.= ";"; 
             } 
             $this->correccion_visual.= $cada_correccion_visual; 
          } 
      } 
  } 
?> 

    <TD class="scFormDataOdd css_correccion_visual_line" id="hidden_field_data_correccion_visual" style="<?php echo $sStyleHidden_correccion_visual; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_correccion_visual_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_correccion_visual_label" style=""><span id="id_label_correccion_visual"><?php echo $this->nm_new_label['correccion_visual']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["correccion_visual"]) &&  $this->nmgp_cmp_readonly["correccion_visual"] == "on") { 

$correccion_visual_look = "";
 if ($this->correccion_visual == "1") { $correccion_visual_look .= "" ;} 
 if (empty($correccion_visual_look)) { $correccion_visual_look = $this->correccion_visual; }
?>
<input type="hidden" name="correccion_visual" value="<?php echo $this->form_encode_input($correccion_visual) . "\">" . $correccion_visual_look . ""; ?>
<?php } else { ?>

<?php

$correccion_visual_look = "";
 if ($this->correccion_visual == "1") { $correccion_visual_look .= "" ;} 
 if (empty($correccion_visual_look)) { $correccion_visual_look = $this->correccion_visual; }
?>
<span id="id_read_on_correccion_visual" class="css_correccion_visual_line" style="<?php echo $sStyleReadLab_correccion_visual; ?>"><?php echo $this->form_format_readonly("correccion_visual", $this->form_encode_input($correccion_visual_look)); ?></span><span id="id_read_off_correccion_visual" class="css_read_off_correccion_visual css_correccion_visual_line" style="<?php echo $sStyleReadInp_correccion_visual; ?>"><?php echo "<div id=\"idAjaxCheckbox_correccion_visual\" style=\"display: inline-block\" class=\"css_correccion_visual_line\">\r\n"; ?><TABLE cellspacing=0 cellpadding=0 border=0><TR>
  <TD class="scFormDataFontOdd css_correccion_visual_line"><?php $tempOptionId = "id-opt-correccion_visual" . $sc_seq_vert . "-1"; ?>
 <input type=checkbox id="<?php echo $tempOptionId ?>" class="sc-ui-checkbox-correccion_visual sc-ui-checkbox-correccion_visual" name="correccion_visual[]" value="1"
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_concepto_laboral_mob']['Lookup_correccion_visual'][] = '1'; ?>
<?php  if (in_array("1", $this->correccion_visual_1))  { echo " checked" ;} ?> onClick="" ><label for="<?php echo $tempOptionId ?>"></label></TD>
</TR></TABLE>
<?php echo "</div>\r\n"; ?></span><?php  }?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_correccion_visual_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_correccion_visual_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['obs_visual']))
    {
        $this->nm_new_label['obs_visual'] = "";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $obs_visual = $this->obs_visual;
   $sStyleHidden_obs_visual = '';
   if (isset($this->nmgp_cmp_hidden['obs_visual']) && $this->nmgp_cmp_hidden['obs_visual'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['obs_visual']);
       $sStyleHidden_obs_visual = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_obs_visual = 'display: none;';
   $sStyleReadInp_obs_visual = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['obs_visual']) && $this->nmgp_cmp_readonly['obs_visual'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['obs_visual']);
       $sStyleReadLab_obs_visual = '';
       $sStyleReadInp_obs_visual = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['obs_visual']) && $this->nmgp_cmp_hidden['obs_visual'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="obs_visual" value="<?php echo $this->form_encode_input($obs_visual) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_obs_visual_line" id="hidden_field_data_obs_visual" style="<?php echo $sStyleHidden_obs_visual; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_obs_visual_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_obs_visual_label" style=""><span id="id_label_obs_visual"><?php echo $this->nm_new_label['obs_visual']; ?></span></span><br>
<?php
$obs_visual_val = str_replace('<br />', '__SC_BREAK_LINE__', nl2br($obs_visual));

?>

<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["obs_visual"]) &&  $this->nmgp_cmp_readonly["obs_visual"] == "on") { 

 ?>
<input type="hidden" name="obs_visual" value="<?php echo $this->form_encode_input($obs_visual) . "\">" . $obs_visual_val . ""; ?>
<?php } else { ?>
<span id="id_read_on_obs_visual" class="sc-ui-readonly-obs_visual css_obs_visual_line" style="<?php echo $sStyleReadLab_obs_visual; ?>"><?php echo $this->form_format_readonly("obs_visual", $this->form_encode_input($obs_visual_val)); ?></span><span id="id_read_off_obs_visual" class="css_read_off_obs_visual<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_obs_visual; ?>">
 <textarea class="sc-js-input scFormObjectOdd css_obs_visual_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="white-space: pre-wrap;" name="obs_visual" id="id_sc_field_obs_visual" rows="1" cols="50"
 alt="{datatype: 'text', maxLength: 32767, allowedChars: '<?php echo $this->allowedCharsCharset("") ?>', lettersCase: '', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" >
<?php echo $obs_visual; ?>
</textarea>
</span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_obs_visual_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_obs_visual_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
   if (!isset($this->nm_new_label['visual_control']))
   {
       $this->nm_new_label['visual_control'] = "Examen visual de control en un año";
   }
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $visual_control = $this->visual_control;
   $sStyleHidden_visual_control = '';
   if (isset($this->nmgp_cmp_hidden['visual_control']) && $this->nmgp_cmp_hidden['visual_control'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['visual_control']);
       $sStyleHidden_visual_control = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_visual_control = 'display: none;';
   $sStyleReadInp_visual_control = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['visual_control']) && $this->nmgp_cmp_readonly['visual_control'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['visual_control']);
       $sStyleReadLab_visual_control = '';
       $sStyleReadInp_visual_control = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['visual_control']) && $this->nmgp_cmp_hidden['visual_control'] == 'off') { $sc_hidden_yes++; ?>
<input type=hidden name="visual_control" value="<?php echo $this->form_encode_input($this->visual_control) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>
<?php 
  if ($this->nmgp_opcao != "recarga") 
  {
      $this->visual_control_1 = explode(";", trim($this->visual_control));
  } 
  else
  {
      if (empty($this->visual_control))
      {
          $this->visual_control_1= array(); 
          $this->visual_control= "0";
      } 
      else
      {
          $this->visual_control_1= $this->visual_control; 
          $this->visual_control= ""; 
          foreach ($this->visual_control_1 as $cada_visual_control)
          {
             if (!empty($visual_control))
             {
                 $this->visual_control.= ";"; 
             } 
             $this->visual_control.= $cada_visual_control; 
          } 
      } 
  } 
?> 

    <TD class="scFormDataOdd css_visual_control_line" id="hidden_field_data_visual_control" style="<?php echo $sStyleHidden_visual_control; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_visual_control_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_visual_control_label" style=""><span id="id_label_visual_control"><?php echo $this->nm_new_label['visual_control']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["visual_control"]) &&  $this->nmgp_cmp_readonly["visual_control"] == "on") { 

$visual_control_look = "";
 if ($this->visual_control == "1") { $visual_control_look .= "" ;} 
 if (empty($visual_control_look)) { $visual_control_look = $this->visual_control; }
?>
<input type="hidden" name="visual_control" value="<?php echo $this->form_encode_input($visual_control) . "\">" . $visual_control_look . ""; ?>
<?php } else { ?>

<?php

$visual_control_look = "";
 if ($this->visual_control == "1") { $visual_control_look .= "" ;} 
 if (empty($visual_control_look)) { $visual_control_look = $this->visual_control; }
?>
<span id="id_read_on_visual_control" class="css_visual_control_line" style="<?php echo $sStyleReadLab_visual_control; ?>"><?php echo $this->form_format_readonly("visual_control", $this->form_encode_input($visual_control_look)); ?></span><span id="id_read_off_visual_control" class="css_read_off_visual_control css_visual_control_line" style="<?php echo $sStyleReadInp_visual_control; ?>"><?php echo "<div id=\"idAjaxCheckbox_visual_control\" style=\"display: inline-block\" class=\"css_visual_control_line\">\r\n"; ?><TABLE cellspacing=0 cellpadding=0 border=0><TR>
  <TD class="scFormDataFontOdd css_visual_control_line"><?php $tempOptionId = "id-opt-visual_control" . $sc_seq_vert . "-1"; ?>
 <input type=checkbox id="<?php echo $tempOptionId ?>" class="sc-ui-checkbox-visual_control sc-ui-checkbox-visual_control" name="visual_control[]" value="1"
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_concepto_laboral_mob']['Lookup_visual_control'][] = '1'; ?>
<?php  if (in_array("1", $this->visual_control_1))  { echo " checked" ;} ?> onClick="" ><label for="<?php echo $tempOptionId ?>"></label></TD>
</TR></TABLE>
<?php echo "</div>\r\n"; ?></span><?php  }?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_visual_control_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_visual_control_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['obs_visualcontrol']))
    {
        $this->nm_new_label['obs_visualcontrol'] = "";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $obs_visualcontrol = $this->obs_visualcontrol;
   $sStyleHidden_obs_visualcontrol = '';
   if (isset($this->nmgp_cmp_hidden['obs_visualcontrol']) && $this->nmgp_cmp_hidden['obs_visualcontrol'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['obs_visualcontrol']);
       $sStyleHidden_obs_visualcontrol = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_obs_visualcontrol = 'display: none;';
   $sStyleReadInp_obs_visualcontrol = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['obs_visualcontrol']) && $this->nmgp_cmp_readonly['obs_visualcontrol'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['obs_visualcontrol']);
       $sStyleReadLab_obs_visualcontrol = '';
       $sStyleReadInp_obs_visualcontrol = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['obs_visualcontrol']) && $this->nmgp_cmp_hidden['obs_visualcontrol'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="obs_visualcontrol" value="<?php echo $this->form_encode_input($obs_visualcontrol) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_obs_visualcontrol_line" id="hidden_field_data_obs_visualcontrol" style="<?php echo $sStyleHidden_obs_visualcontrol; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_obs_visualcontrol_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_obs_visualcontrol_label" style=""><span id="id_label_obs_visualcontrol"><?php echo $this->nm_new_label['obs_visualcontrol']; ?></span></span><br>
<?php
$obs_visualcontrol_val = str_replace('<br />', '__SC_BREAK_LINE__', nl2br($obs_visualcontrol));

?>

<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["obs_visualcontrol"]) &&  $this->nmgp_cmp_readonly["obs_visualcontrol"] == "on") { 

 ?>
<input type="hidden" name="obs_visualcontrol" value="<?php echo $this->form_encode_input($obs_visualcontrol) . "\">" . $obs_visualcontrol_val . ""; ?>
<?php } else { ?>
<span id="id_read_on_obs_visualcontrol" class="sc-ui-readonly-obs_visualcontrol css_obs_visualcontrol_line" style="<?php echo $sStyleReadLab_obs_visualcontrol; ?>"><?php echo $this->form_format_readonly("obs_visualcontrol", $this->form_encode_input($obs_visualcontrol_val)); ?></span><span id="id_read_off_obs_visualcontrol" class="css_read_off_obs_visualcontrol<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_obs_visualcontrol; ?>">
 <textarea class="sc-js-input scFormObjectOdd css_obs_visualcontrol_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="white-space: pre-wrap;" name="obs_visualcontrol" id="id_sc_field_obs_visualcontrol" rows="1" cols="50"
 alt="{datatype: 'text', maxLength: 32767, allowedChars: '<?php echo $this->allowedCharsCharset("") ?>', lettersCase: '', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" >
<?php echo $obs_visualcontrol; ?>
</textarea>
</span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_obs_visualcontrol_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_obs_visualcontrol_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
   if (!isset($this->nm_new_label['audio_control']))
   {
       $this->nm_new_label['audio_control'] = "Audiometría de control en un año";
   }
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $audio_control = $this->audio_control;
   $sStyleHidden_audio_control = '';
   if (isset($this->nmgp_cmp_hidden['audio_control']) && $this->nmgp_cmp_hidden['audio_control'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['audio_control']);
       $sStyleHidden_audio_control = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_audio_control = 'display: none;';
   $sStyleReadInp_audio_control = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['audio_control']) && $this->nmgp_cmp_readonly['audio_control'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['audio_control']);
       $sStyleReadLab_audio_control = '';
       $sStyleReadInp_audio_control = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['audio_control']) && $this->nmgp_cmp_hidden['audio_control'] == 'off') { $sc_hidden_yes++; ?>
<input type=hidden name="audio_control" value="<?php echo $this->form_encode_input($this->audio_control) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>
<?php 
  if ($this->nmgp_opcao != "recarga") 
  {
      $this->audio_control_1 = explode(";", trim($this->audio_control));
  } 
  else
  {
      if (empty($this->audio_control))
      {
          $this->audio_control_1= array(); 
          $this->audio_control= "0";
      } 
      else
      {
          $this->audio_control_1= $this->audio_control; 
          $this->audio_control= ""; 
          foreach ($this->audio_control_1 as $cada_audio_control)
          {
             if (!empty($audio_control))
             {
                 $this->audio_control.= ";"; 
             } 
             $this->audio_control.= $cada_audio_control; 
          } 
      } 
  } 
?> 

    <TD class="scFormDataOdd css_audio_control_line" id="hidden_field_data_audio_control" style="<?php echo $sStyleHidden_audio_control; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_audio_control_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_audio_control_label" style=""><span id="id_label_audio_control"><?php echo $this->nm_new_label['audio_control']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["audio_control"]) &&  $this->nmgp_cmp_readonly["audio_control"] == "on") { 

$audio_control_look = "";
 if ($this->audio_control == "1") { $audio_control_look .= "" ;} 
 if (empty($audio_control_look)) { $audio_control_look = $this->audio_control; }
?>
<input type="hidden" name="audio_control" value="<?php echo $this->form_encode_input($audio_control) . "\">" . $audio_control_look . ""; ?>
<?php } else { ?>

<?php

$audio_control_look = "";
 if ($this->audio_control == "1") { $audio_control_look .= "" ;} 
 if (empty($audio_control_look)) { $audio_control_look = $this->audio_control; }
?>
<span id="id_read_on_audio_control" class="css_audio_control_line" style="<?php echo $sStyleReadLab_audio_control; ?>"><?php echo $this->form_format_readonly("audio_control", $this->form_encode_input($audio_control_look)); ?></span><span id="id_read_off_audio_control" class="css_read_off_audio_control css_audio_control_line" style="<?php echo $sStyleReadInp_audio_control; ?>"><?php echo "<div id=\"idAjaxCheckbox_audio_control\" style=\"display: inline-block\" class=\"css_audio_control_line\">\r\n"; ?><TABLE cellspacing=0 cellpadding=0 border=0><TR>
  <TD class="scFormDataFontOdd css_audio_control_line"><?php $tempOptionId = "id-opt-audio_control" . $sc_seq_vert . "-1"; ?>
 <input type=checkbox id="<?php echo $tempOptionId ?>" class="sc-ui-checkbox-audio_control sc-ui-checkbox-audio_control" name="audio_control[]" value="1"
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_concepto_laboral_mob']['Lookup_audio_control'][] = '1'; ?>
<?php  if (in_array("1", $this->audio_control_1))  { echo " checked" ;} ?> onClick="" ><label for="<?php echo $tempOptionId ?>"></label></TD>
</TR></TABLE>
<?php echo "</div>\r\n"; ?></span><?php  }?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_audio_control_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_audio_control_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['obs_audiocontrol']))
    {
        $this->nm_new_label['obs_audiocontrol'] = "";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $obs_audiocontrol = $this->obs_audiocontrol;
   $sStyleHidden_obs_audiocontrol = '';
   if (isset($this->nmgp_cmp_hidden['obs_audiocontrol']) && $this->nmgp_cmp_hidden['obs_audiocontrol'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['obs_audiocontrol']);
       $sStyleHidden_obs_audiocontrol = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_obs_audiocontrol = 'display: none;';
   $sStyleReadInp_obs_audiocontrol = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['obs_audiocontrol']) && $this->nmgp_cmp_readonly['obs_audiocontrol'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['obs_audiocontrol']);
       $sStyleReadLab_obs_audiocontrol = '';
       $sStyleReadInp_obs_audiocontrol = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['obs_audiocontrol']) && $this->nmgp_cmp_hidden['obs_audiocontrol'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="obs_audiocontrol" value="<?php echo $this->form_encode_input($obs_audiocontrol) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_obs_audiocontrol_line" id="hidden_field_data_obs_audiocontrol" style="<?php echo $sStyleHidden_obs_audiocontrol; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_obs_audiocontrol_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_obs_audiocontrol_label" style=""><span id="id_label_obs_audiocontrol"><?php echo $this->nm_new_label['obs_audiocontrol']; ?></span></span><br>
<?php
$obs_audiocontrol_val = str_replace('<br />', '__SC_BREAK_LINE__', nl2br($obs_audiocontrol));

?>

<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["obs_audiocontrol"]) &&  $this->nmgp_cmp_readonly["obs_audiocontrol"] == "on") { 

 ?>
<input type="hidden" name="obs_audiocontrol" value="<?php echo $this->form_encode_input($obs_audiocontrol) . "\">" . $obs_audiocontrol_val . ""; ?>
<?php } else { ?>
<span id="id_read_on_obs_audiocontrol" class="sc-ui-readonly-obs_audiocontrol css_obs_audiocontrol_line" style="<?php echo $sStyleReadLab_obs_audiocontrol; ?>"><?php echo $this->form_format_readonly("obs_audiocontrol", $this->form_encode_input($obs_audiocontrol_val)); ?></span><span id="id_read_off_obs_audiocontrol" class="css_read_off_obs_audiocontrol<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_obs_audiocontrol; ?>">
 <textarea class="sc-js-input scFormObjectOdd css_obs_audiocontrol_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="white-space: pre-wrap;" name="obs_audiocontrol" id="id_sc_field_obs_audiocontrol" rows="1" cols="50"
 alt="{datatype: 'text', maxLength: 32767, allowedChars: '<?php echo $this->allowedCharsCharset("") ?>', lettersCase: '', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" >
<?php echo $obs_audiocontrol; ?>
</textarea>
</span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_obs_audiocontrol_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_obs_audiocontrol_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
   if (!isset($this->nm_new_label['espriometria_control']))
   {
       $this->nm_new_label['espriometria_control'] = "Espriometría de control en un año";
   }
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $espriometria_control = $this->espriometria_control;
   $sStyleHidden_espriometria_control = '';
   if (isset($this->nmgp_cmp_hidden['espriometria_control']) && $this->nmgp_cmp_hidden['espriometria_control'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['espriometria_control']);
       $sStyleHidden_espriometria_control = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_espriometria_control = 'display: none;';
   $sStyleReadInp_espriometria_control = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['espriometria_control']) && $this->nmgp_cmp_readonly['espriometria_control'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['espriometria_control']);
       $sStyleReadLab_espriometria_control = '';
       $sStyleReadInp_espriometria_control = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['espriometria_control']) && $this->nmgp_cmp_hidden['espriometria_control'] == 'off') { $sc_hidden_yes++; ?>
<input type=hidden name="espriometria_control" value="<?php echo $this->form_encode_input($this->espriometria_control) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>
<?php 
  if ($this->nmgp_opcao != "recarga") 
  {
      $this->espriometria_control_1 = explode(";", trim($this->espriometria_control));
  } 
  else
  {
      if (empty($this->espriometria_control))
      {
          $this->espriometria_control_1= array(); 
          $this->espriometria_control= "0";
      } 
      else
      {
          $this->espriometria_control_1= $this->espriometria_control; 
          $this->espriometria_control= ""; 
          foreach ($this->espriometria_control_1 as $cada_espriometria_control)
          {
             if (!empty($espriometria_control))
             {
                 $this->espriometria_control.= ";"; 
             } 
             $this->espriometria_control.= $cada_espriometria_control; 
          } 
      } 
  } 
?> 

    <TD class="scFormDataOdd css_espriometria_control_line" id="hidden_field_data_espriometria_control" style="<?php echo $sStyleHidden_espriometria_control; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_espriometria_control_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_espriometria_control_label" style=""><span id="id_label_espriometria_control"><?php echo $this->nm_new_label['espriometria_control']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["espriometria_control"]) &&  $this->nmgp_cmp_readonly["espriometria_control"] == "on") { 

$espriometria_control_look = "";
 if ($this->espriometria_control == "1") { $espriometria_control_look .= "" ;} 
 if (empty($espriometria_control_look)) { $espriometria_control_look = $this->espriometria_control; }
?>
<input type="hidden" name="espriometria_control" value="<?php echo $this->form_encode_input($espriometria_control) . "\">" . $espriometria_control_look . ""; ?>
<?php } else { ?>

<?php

$espriometria_control_look = "";
 if ($this->espriometria_control == "1") { $espriometria_control_look .= "" ;} 
 if (empty($espriometria_control_look)) { $espriometria_control_look = $this->espriometria_control; }
?>
<span id="id_read_on_espriometria_control" class="css_espriometria_control_line" style="<?php echo $sStyleReadLab_espriometria_control; ?>"><?php echo $this->form_format_readonly("espriometria_control", $this->form_encode_input($espriometria_control_look)); ?></span><span id="id_read_off_espriometria_control" class="css_read_off_espriometria_control css_espriometria_control_line" style="<?php echo $sStyleReadInp_espriometria_control; ?>"><?php echo "<div id=\"idAjaxCheckbox_espriometria_control\" style=\"display: inline-block\" class=\"css_espriometria_control_line\">\r\n"; ?><TABLE cellspacing=0 cellpadding=0 border=0><TR>
  <TD class="scFormDataFontOdd css_espriometria_control_line"><?php $tempOptionId = "id-opt-espriometria_control" . $sc_seq_vert . "-1"; ?>
 <input type=checkbox id="<?php echo $tempOptionId ?>" class="sc-ui-checkbox-espriometria_control sc-ui-checkbox-espriometria_control" name="espriometria_control[]" value="1"
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_concepto_laboral_mob']['Lookup_espriometria_control'][] = '1'; ?>
<?php  if (in_array("1", $this->espriometria_control_1))  { echo " checked" ;} ?> onClick="" ><label for="<?php echo $tempOptionId ?>"></label></TD>
</TR></TABLE>
<?php echo "</div>\r\n"; ?></span><?php  }?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_espriometria_control_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_espriometria_control_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['obs_espirometria']))
    {
        $this->nm_new_label['obs_espirometria'] = "";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $obs_espirometria = $this->obs_espirometria;
   $sStyleHidden_obs_espirometria = '';
   if (isset($this->nmgp_cmp_hidden['obs_espirometria']) && $this->nmgp_cmp_hidden['obs_espirometria'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['obs_espirometria']);
       $sStyleHidden_obs_espirometria = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_obs_espirometria = 'display: none;';
   $sStyleReadInp_obs_espirometria = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['obs_espirometria']) && $this->nmgp_cmp_readonly['obs_espirometria'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['obs_espirometria']);
       $sStyleReadLab_obs_espirometria = '';
       $sStyleReadInp_obs_espirometria = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['obs_espirometria']) && $this->nmgp_cmp_hidden['obs_espirometria'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="obs_espirometria" value="<?php echo $this->form_encode_input($obs_espirometria) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_obs_espirometria_line" id="hidden_field_data_obs_espirometria" style="<?php echo $sStyleHidden_obs_espirometria; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_obs_espirometria_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_obs_espirometria_label" style=""><span id="id_label_obs_espirometria"><?php echo $this->nm_new_label['obs_espirometria']; ?></span></span><br>
<?php
$obs_espirometria_val = str_replace('<br />', '__SC_BREAK_LINE__', nl2br($obs_espirometria));

?>

<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["obs_espirometria"]) &&  $this->nmgp_cmp_readonly["obs_espirometria"] == "on") { 

 ?>
<input type="hidden" name="obs_espirometria" value="<?php echo $this->form_encode_input($obs_espirometria) . "\">" . $obs_espirometria_val . ""; ?>
<?php } else { ?>
<span id="id_read_on_obs_espirometria" class="sc-ui-readonly-obs_espirometria css_obs_espirometria_line" style="<?php echo $sStyleReadLab_obs_espirometria; ?>"><?php echo $this->form_format_readonly("obs_espirometria", $this->form_encode_input($obs_espirometria_val)); ?></span><span id="id_read_off_obs_espirometria" class="css_read_off_obs_espirometria<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_obs_espirometria; ?>">
 <textarea class="sc-js-input scFormObjectOdd css_obs_espirometria_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="white-space: pre-wrap;" name="obs_espirometria" id="id_sc_field_obs_espirometria" rows="1" cols="50"
 alt="{datatype: 'text', maxLength: 32767, allowedChars: '<?php echo $this->allowedCharsCharset("") ?>', lettersCase: '', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" >
<?php echo $obs_espirometria; ?>
</textarea>
</span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_obs_espirometria_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_obs_espirometria_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
   if (!isset($this->nm_new_label['especialista']))
   {
       $this->nm_new_label['especialista'] = "Remisión a Especialista";
   }
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $especialista = $this->especialista;
   $sStyleHidden_especialista = '';
   if (isset($this->nmgp_cmp_hidden['especialista']) && $this->nmgp_cmp_hidden['especialista'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['especialista']);
       $sStyleHidden_especialista = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_especialista = 'display: none;';
   $sStyleReadInp_especialista = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['especialista']) && $this->nmgp_cmp_readonly['especialista'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['especialista']);
       $sStyleReadLab_especialista = '';
       $sStyleReadInp_especialista = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['especialista']) && $this->nmgp_cmp_hidden['especialista'] == 'off') { $sc_hidden_yes++; ?>
<input type=hidden name="especialista" value="<?php echo $this->form_encode_input($this->especialista) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>
<?php 
  if ($this->nmgp_opcao != "recarga") 
  {
      $this->especialista_1 = explode(";", trim($this->especialista));
  } 
  else
  {
      if (empty($this->especialista))
      {
          $this->especialista_1= array(); 
          $this->especialista= "0";
      } 
      else
      {
          $this->especialista_1= $this->especialista; 
          $this->especialista= ""; 
          foreach ($this->especialista_1 as $cada_especialista)
          {
             if (!empty($especialista))
             {
                 $this->especialista.= ";"; 
             } 
             $this->especialista.= $cada_especialista; 
          } 
      } 
  } 
?> 

    <TD class="scFormDataOdd css_especialista_line" id="hidden_field_data_especialista" style="<?php echo $sStyleHidden_especialista; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_especialista_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_especialista_label" style=""><span id="id_label_especialista"><?php echo $this->nm_new_label['especialista']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["especialista"]) &&  $this->nmgp_cmp_readonly["especialista"] == "on") { 

$especialista_look = "";
 if ($this->especialista == "1") { $especialista_look .= "" ;} 
 if (empty($especialista_look)) { $especialista_look = $this->especialista; }
?>
<input type="hidden" name="especialista" value="<?php echo $this->form_encode_input($especialista) . "\">" . $especialista_look . ""; ?>
<?php } else { ?>

<?php

$especialista_look = "";
 if ($this->especialista == "1") { $especialista_look .= "" ;} 
 if (empty($especialista_look)) { $especialista_look = $this->especialista; }
?>
<span id="id_read_on_especialista" class="css_especialista_line" style="<?php echo $sStyleReadLab_especialista; ?>"><?php echo $this->form_format_readonly("especialista", $this->form_encode_input($especialista_look)); ?></span><span id="id_read_off_especialista" class="css_read_off_especialista css_especialista_line" style="<?php echo $sStyleReadInp_especialista; ?>"><?php echo "<div id=\"idAjaxCheckbox_especialista\" style=\"display: inline-block\" class=\"css_especialista_line\">\r\n"; ?><TABLE cellspacing=0 cellpadding=0 border=0><TR>
  <TD class="scFormDataFontOdd css_especialista_line"><?php $tempOptionId = "id-opt-especialista" . $sc_seq_vert . "-1"; ?>
 <input type=checkbox id="<?php echo $tempOptionId ?>" class="sc-ui-checkbox-especialista sc-ui-checkbox-especialista" name="especialista[]" value="1"
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_concepto_laboral_mob']['Lookup_especialista'][] = '1'; ?>
<?php  if (in_array("1", $this->especialista_1))  { echo " checked" ;} ?> onClick="" ><label for="<?php echo $tempOptionId ?>"></label></TD>
</TR></TABLE>
<?php echo "</div>\r\n"; ?></span><?php  }?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_especialista_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_especialista_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['obs_especialista']))
    {
        $this->nm_new_label['obs_especialista'] = "";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $obs_especialista = $this->obs_especialista;
   $sStyleHidden_obs_especialista = '';
   if (isset($this->nmgp_cmp_hidden['obs_especialista']) && $this->nmgp_cmp_hidden['obs_especialista'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['obs_especialista']);
       $sStyleHidden_obs_especialista = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_obs_especialista = 'display: none;';
   $sStyleReadInp_obs_especialista = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['obs_especialista']) && $this->nmgp_cmp_readonly['obs_especialista'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['obs_especialista']);
       $sStyleReadLab_obs_especialista = '';
       $sStyleReadInp_obs_especialista = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['obs_especialista']) && $this->nmgp_cmp_hidden['obs_especialista'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="obs_especialista" value="<?php echo $this->form_encode_input($obs_especialista) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_obs_especialista_line" id="hidden_field_data_obs_especialista" style="<?php echo $sStyleHidden_obs_especialista; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_obs_especialista_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_obs_especialista_label" style=""><span id="id_label_obs_especialista"><?php echo $this->nm_new_label['obs_especialista']; ?></span></span><br>
<?php
$obs_especialista_val = str_replace('<br />', '__SC_BREAK_LINE__', nl2br($obs_especialista));

?>

<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["obs_especialista"]) &&  $this->nmgp_cmp_readonly["obs_especialista"] == "on") { 

 ?>
<input type="hidden" name="obs_especialista" value="<?php echo $this->form_encode_input($obs_especialista) . "\">" . $obs_especialista_val . ""; ?>
<?php } else { ?>
<span id="id_read_on_obs_especialista" class="sc-ui-readonly-obs_especialista css_obs_especialista_line" style="<?php echo $sStyleReadLab_obs_especialista; ?>"><?php echo $this->form_format_readonly("obs_especialista", $this->form_encode_input($obs_especialista_val)); ?></span><span id="id_read_off_obs_especialista" class="css_read_off_obs_especialista<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_obs_especialista; ?>">
 <textarea class="sc-js-input scFormObjectOdd css_obs_especialista_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="white-space: pre-wrap;" name="obs_especialista" id="id_sc_field_obs_especialista" rows="1" cols="50"
 alt="{datatype: 'text', maxLength: 32767, allowedChars: '<?php echo $this->allowedCharsCharset("") ?>', lettersCase: '', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" >
<?php echo $obs_especialista; ?>
</textarea>
</span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_obs_especialista_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_obs_especialista_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 






<?php $sStyleHidden_obs_especialista_dumb = ('' == $sStyleHidden_obs_especialista) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_obs_especialista_dumb" style="<?php echo $sStyleHidden_obs_especialista_dumb; ?>"></TD>
   </tr>
<?php $sc_hidden_no = 1; ?>
</TABLE></div><!-- bloco_f -->
   </td>
   </tr></table>
   <a name="bloco_8"></a>
   <table width="100%" height="100%" cellpadding="0" cellspacing=0><tr valign="top"><td width="100%" height="">
<div id="div_hidden_bloco_8"><!-- bloco_c -->
<TABLE align="center" id="hidden_bloco_8" class="scFormTable<?php echo $this->classes_100perc_fields['table'] ?>" width="100%" style="height: 100%;">   <tr>


    <TD colspan="1" height="20" class="scFormBlock">
     <TABLE style="padding: 0px; spacing: 0px; border-width: 0px;" width="100%" height="100%">
      <TR>
       <TD align="" valign="" class="scFormBlockFont">Recomendaciones Ocupacionales</TD>
       
      </TR>
     </TABLE>
    </TD>




   </tr>
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
   if (!isset($this->nm_new_label['uso_epp']))
   {
       $this->nm_new_label['uso_epp'] = "Uso de EPP";
   }
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $uso_epp = $this->uso_epp;
   $sStyleHidden_uso_epp = '';
   if (isset($this->nmgp_cmp_hidden['uso_epp']) && $this->nmgp_cmp_hidden['uso_epp'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['uso_epp']);
       $sStyleHidden_uso_epp = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_uso_epp = 'display: none;';
   $sStyleReadInp_uso_epp = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['uso_epp']) && $this->nmgp_cmp_readonly['uso_epp'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['uso_epp']);
       $sStyleReadLab_uso_epp = '';
       $sStyleReadInp_uso_epp = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['uso_epp']) && $this->nmgp_cmp_hidden['uso_epp'] == 'off') { $sc_hidden_yes++; ?>
<input type=hidden name="uso_epp" value="<?php echo $this->form_encode_input($this->uso_epp) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>
<?php 
  if ($this->nmgp_opcao != "recarga") 
  {
      $this->uso_epp_1 = explode(";", trim($this->uso_epp));
  } 
  else
  {
      if (empty($this->uso_epp))
      {
          $this->uso_epp_1= array(); 
          $this->uso_epp= "0";
      } 
      else
      {
          $this->uso_epp_1= $this->uso_epp; 
          $this->uso_epp= ""; 
          foreach ($this->uso_epp_1 as $cada_uso_epp)
          {
             if (!empty($uso_epp))
             {
                 $this->uso_epp.= ";"; 
             } 
             $this->uso_epp.= $cada_uso_epp; 
          } 
      } 
  } 
?> 

    <TD class="scFormDataOdd css_uso_epp_line" id="hidden_field_data_uso_epp" style="<?php echo $sStyleHidden_uso_epp; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_uso_epp_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_uso_epp_label" style=""><span id="id_label_uso_epp"><?php echo $this->nm_new_label['uso_epp']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["uso_epp"]) &&  $this->nmgp_cmp_readonly["uso_epp"] == "on") { 

$uso_epp_look = "";
 if ($this->uso_epp == "1") { $uso_epp_look .= "" ;} 
 if (empty($uso_epp_look)) { $uso_epp_look = $this->uso_epp; }
?>
<input type="hidden" name="uso_epp" value="<?php echo $this->form_encode_input($uso_epp) . "\">" . $uso_epp_look . ""; ?>
<?php } else { ?>

<?php

$uso_epp_look = "";
 if ($this->uso_epp == "1") { $uso_epp_look .= "" ;} 
 if (empty($uso_epp_look)) { $uso_epp_look = $this->uso_epp; }
?>
<span id="id_read_on_uso_epp" class="css_uso_epp_line" style="<?php echo $sStyleReadLab_uso_epp; ?>"><?php echo $this->form_format_readonly("uso_epp", $this->form_encode_input($uso_epp_look)); ?></span><span id="id_read_off_uso_epp" class="css_read_off_uso_epp css_uso_epp_line" style="<?php echo $sStyleReadInp_uso_epp; ?>"><?php echo "<div id=\"idAjaxCheckbox_uso_epp\" style=\"display: inline-block\" class=\"css_uso_epp_line\">\r\n"; ?><TABLE cellspacing=0 cellpadding=0 border=0><TR>
  <TD class="scFormDataFontOdd css_uso_epp_line"><?php $tempOptionId = "id-opt-uso_epp" . $sc_seq_vert . "-1"; ?>
 <input type=checkbox id="<?php echo $tempOptionId ?>" class="sc-ui-checkbox-uso_epp sc-ui-checkbox-uso_epp" name="uso_epp[]" value="1"
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_concepto_laboral_mob']['Lookup_uso_epp'][] = '1'; ?>
<?php  if (in_array("1", $this->uso_epp_1))  { echo " checked" ;} ?> onClick="" ><label for="<?php echo $tempOptionId ?>"></label></TD>
</TR></TABLE>
<?php echo "</div>\r\n"; ?></span><?php  }?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_uso_epp_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_uso_epp_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['obs_epp']))
    {
        $this->nm_new_label['obs_epp'] = "";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $obs_epp = $this->obs_epp;
   $sStyleHidden_obs_epp = '';
   if (isset($this->nmgp_cmp_hidden['obs_epp']) && $this->nmgp_cmp_hidden['obs_epp'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['obs_epp']);
       $sStyleHidden_obs_epp = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_obs_epp = 'display: none;';
   $sStyleReadInp_obs_epp = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['obs_epp']) && $this->nmgp_cmp_readonly['obs_epp'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['obs_epp']);
       $sStyleReadLab_obs_epp = '';
       $sStyleReadInp_obs_epp = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['obs_epp']) && $this->nmgp_cmp_hidden['obs_epp'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="obs_epp" value="<?php echo $this->form_encode_input($obs_epp) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_obs_epp_line" id="hidden_field_data_obs_epp" style="<?php echo $sStyleHidden_obs_epp; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_obs_epp_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_obs_epp_label" style=""><span id="id_label_obs_epp"><?php echo $this->nm_new_label['obs_epp']; ?></span></span><br>
<?php
$obs_epp_val = str_replace('<br />', '__SC_BREAK_LINE__', nl2br($obs_epp));

?>

<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["obs_epp"]) &&  $this->nmgp_cmp_readonly["obs_epp"] == "on") { 

 ?>
<input type="hidden" name="obs_epp" value="<?php echo $this->form_encode_input($obs_epp) . "\">" . $obs_epp_val . ""; ?>
<?php } else { ?>
<span id="id_read_on_obs_epp" class="sc-ui-readonly-obs_epp css_obs_epp_line" style="<?php echo $sStyleReadLab_obs_epp; ?>"><?php echo $this->form_format_readonly("obs_epp", $this->form_encode_input($obs_epp_val)); ?></span><span id="id_read_off_obs_epp" class="css_read_off_obs_epp<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_obs_epp; ?>">
 <textarea class="sc-js-input scFormObjectOdd css_obs_epp_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="white-space: pre-wrap;" name="obs_epp" id="id_sc_field_obs_epp" rows="1" cols="50"
 alt="{datatype: 'text', maxLength: 32767, allowedChars: '<?php echo $this->allowedCharsCharset("") ?>', lettersCase: '', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" >
<?php echo $obs_epp; ?>
</textarea>
</span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_obs_epp_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_obs_epp_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
   if (!isset($this->nm_new_label['sve_visual']))
   {
       $this->nm_new_label['sve_visual'] = "SVE visual";
   }
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $sve_visual = $this->sve_visual;
   $sStyleHidden_sve_visual = '';
   if (isset($this->nmgp_cmp_hidden['sve_visual']) && $this->nmgp_cmp_hidden['sve_visual'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['sve_visual']);
       $sStyleHidden_sve_visual = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_sve_visual = 'display: none;';
   $sStyleReadInp_sve_visual = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['sve_visual']) && $this->nmgp_cmp_readonly['sve_visual'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['sve_visual']);
       $sStyleReadLab_sve_visual = '';
       $sStyleReadInp_sve_visual = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['sve_visual']) && $this->nmgp_cmp_hidden['sve_visual'] == 'off') { $sc_hidden_yes++; ?>
<input type=hidden name="sve_visual" value="<?php echo $this->form_encode_input($this->sve_visual) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>
<?php 
  if ($this->nmgp_opcao != "recarga") 
  {
      $this->sve_visual_1 = explode(";", trim($this->sve_visual));
  } 
  else
  {
      if (empty($this->sve_visual))
      {
          $this->sve_visual_1= array(); 
          $this->sve_visual= "0";
      } 
      else
      {
          $this->sve_visual_1= $this->sve_visual; 
          $this->sve_visual= ""; 
          foreach ($this->sve_visual_1 as $cada_sve_visual)
          {
             if (!empty($sve_visual))
             {
                 $this->sve_visual.= ";"; 
             } 
             $this->sve_visual.= $cada_sve_visual; 
          } 
      } 
  } 
?> 

    <TD class="scFormDataOdd css_sve_visual_line" id="hidden_field_data_sve_visual" style="<?php echo $sStyleHidden_sve_visual; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_sve_visual_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_sve_visual_label" style=""><span id="id_label_sve_visual"><?php echo $this->nm_new_label['sve_visual']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["sve_visual"]) &&  $this->nmgp_cmp_readonly["sve_visual"] == "on") { 

$sve_visual_look = "";
 if ($this->sve_visual == "1") { $sve_visual_look .= "" ;} 
 if (empty($sve_visual_look)) { $sve_visual_look = $this->sve_visual; }
?>
<input type="hidden" name="sve_visual" value="<?php echo $this->form_encode_input($sve_visual) . "\">" . $sve_visual_look . ""; ?>
<?php } else { ?>

<?php

$sve_visual_look = "";
 if ($this->sve_visual == "1") { $sve_visual_look .= "" ;} 
 if (empty($sve_visual_look)) { $sve_visual_look = $this->sve_visual; }
?>
<span id="id_read_on_sve_visual" class="css_sve_visual_line" style="<?php echo $sStyleReadLab_sve_visual; ?>"><?php echo $this->form_format_readonly("sve_visual", $this->form_encode_input($sve_visual_look)); ?></span><span id="id_read_off_sve_visual" class="css_read_off_sve_visual css_sve_visual_line" style="<?php echo $sStyleReadInp_sve_visual; ?>"><?php echo "<div id=\"idAjaxCheckbox_sve_visual\" style=\"display: inline-block\" class=\"css_sve_visual_line\">\r\n"; ?><TABLE cellspacing=0 cellpadding=0 border=0><TR>
  <TD class="scFormDataFontOdd css_sve_visual_line"><?php $tempOptionId = "id-opt-sve_visual" . $sc_seq_vert . "-1"; ?>
 <input type=checkbox id="<?php echo $tempOptionId ?>" class="sc-ui-checkbox-sve_visual sc-ui-checkbox-sve_visual" name="sve_visual[]" value="1"
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_concepto_laboral_mob']['Lookup_sve_visual'][] = '1'; ?>
<?php  if (in_array("1", $this->sve_visual_1))  { echo " checked" ;} ?> onClick="" ><label for="<?php echo $tempOptionId ?>"></label></TD>
</TR></TABLE>
<?php echo "</div>\r\n"; ?></span><?php  }?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_sve_visual_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_sve_visual_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['obs_svevisual']))
    {
        $this->nm_new_label['obs_svevisual'] = "";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $obs_svevisual = $this->obs_svevisual;
   $sStyleHidden_obs_svevisual = '';
   if (isset($this->nmgp_cmp_hidden['obs_svevisual']) && $this->nmgp_cmp_hidden['obs_svevisual'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['obs_svevisual']);
       $sStyleHidden_obs_svevisual = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_obs_svevisual = 'display: none;';
   $sStyleReadInp_obs_svevisual = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['obs_svevisual']) && $this->nmgp_cmp_readonly['obs_svevisual'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['obs_svevisual']);
       $sStyleReadLab_obs_svevisual = '';
       $sStyleReadInp_obs_svevisual = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['obs_svevisual']) && $this->nmgp_cmp_hidden['obs_svevisual'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="obs_svevisual" value="<?php echo $this->form_encode_input($obs_svevisual) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_obs_svevisual_line" id="hidden_field_data_obs_svevisual" style="<?php echo $sStyleHidden_obs_svevisual; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_obs_svevisual_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_obs_svevisual_label" style=""><span id="id_label_obs_svevisual"><?php echo $this->nm_new_label['obs_svevisual']; ?></span></span><br>
<?php
$obs_svevisual_val = str_replace('<br />', '__SC_BREAK_LINE__', nl2br($obs_svevisual));

?>

<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["obs_svevisual"]) &&  $this->nmgp_cmp_readonly["obs_svevisual"] == "on") { 

 ?>
<input type="hidden" name="obs_svevisual" value="<?php echo $this->form_encode_input($obs_svevisual) . "\">" . $obs_svevisual_val . ""; ?>
<?php } else { ?>
<span id="id_read_on_obs_svevisual" class="sc-ui-readonly-obs_svevisual css_obs_svevisual_line" style="<?php echo $sStyleReadLab_obs_svevisual; ?>"><?php echo $this->form_format_readonly("obs_svevisual", $this->form_encode_input($obs_svevisual_val)); ?></span><span id="id_read_off_obs_svevisual" class="css_read_off_obs_svevisual<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_obs_svevisual; ?>">
 <textarea class="sc-js-input scFormObjectOdd css_obs_svevisual_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="white-space: pre-wrap;" name="obs_svevisual" id="id_sc_field_obs_svevisual" rows="1" cols="50"
 alt="{datatype: 'text', maxLength: 32767, allowedChars: '<?php echo $this->allowedCharsCharset("") ?>', lettersCase: '', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" >
<?php echo $obs_svevisual; ?>
</textarea>
</span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_obs_svevisual_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_obs_svevisual_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
   if (!isset($this->nm_new_label['sve_auditivo']))
   {
       $this->nm_new_label['sve_auditivo'] = "SVE Auditivo";
   }
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $sve_auditivo = $this->sve_auditivo;
   $sStyleHidden_sve_auditivo = '';
   if (isset($this->nmgp_cmp_hidden['sve_auditivo']) && $this->nmgp_cmp_hidden['sve_auditivo'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['sve_auditivo']);
       $sStyleHidden_sve_auditivo = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_sve_auditivo = 'display: none;';
   $sStyleReadInp_sve_auditivo = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['sve_auditivo']) && $this->nmgp_cmp_readonly['sve_auditivo'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['sve_auditivo']);
       $sStyleReadLab_sve_auditivo = '';
       $sStyleReadInp_sve_auditivo = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['sve_auditivo']) && $this->nmgp_cmp_hidden['sve_auditivo'] == 'off') { $sc_hidden_yes++; ?>
<input type=hidden name="sve_auditivo" value="<?php echo $this->form_encode_input($this->sve_auditivo) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>
<?php 
  if ($this->nmgp_opcao != "recarga") 
  {
      $this->sve_auditivo_1 = explode(";", trim($this->sve_auditivo));
  } 
  else
  {
      if (empty($this->sve_auditivo))
      {
          $this->sve_auditivo_1= array(); 
          $this->sve_auditivo= "0";
      } 
      else
      {
          $this->sve_auditivo_1= $this->sve_auditivo; 
          $this->sve_auditivo= ""; 
          foreach ($this->sve_auditivo_1 as $cada_sve_auditivo)
          {
             if (!empty($sve_auditivo))
             {
                 $this->sve_auditivo.= ";"; 
             } 
             $this->sve_auditivo.= $cada_sve_auditivo; 
          } 
      } 
  } 
?> 

    <TD class="scFormDataOdd css_sve_auditivo_line" id="hidden_field_data_sve_auditivo" style="<?php echo $sStyleHidden_sve_auditivo; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_sve_auditivo_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_sve_auditivo_label" style=""><span id="id_label_sve_auditivo"><?php echo $this->nm_new_label['sve_auditivo']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["sve_auditivo"]) &&  $this->nmgp_cmp_readonly["sve_auditivo"] == "on") { 

$sve_auditivo_look = "";
 if ($this->sve_auditivo == "1") { $sve_auditivo_look .= "" ;} 
 if (empty($sve_auditivo_look)) { $sve_auditivo_look = $this->sve_auditivo; }
?>
<input type="hidden" name="sve_auditivo" value="<?php echo $this->form_encode_input($sve_auditivo) . "\">" . $sve_auditivo_look . ""; ?>
<?php } else { ?>

<?php

$sve_auditivo_look = "";
 if ($this->sve_auditivo == "1") { $sve_auditivo_look .= "" ;} 
 if (empty($sve_auditivo_look)) { $sve_auditivo_look = $this->sve_auditivo; }
?>
<span id="id_read_on_sve_auditivo" class="css_sve_auditivo_line" style="<?php echo $sStyleReadLab_sve_auditivo; ?>"><?php echo $this->form_format_readonly("sve_auditivo", $this->form_encode_input($sve_auditivo_look)); ?></span><span id="id_read_off_sve_auditivo" class="css_read_off_sve_auditivo css_sve_auditivo_line" style="<?php echo $sStyleReadInp_sve_auditivo; ?>"><?php echo "<div id=\"idAjaxCheckbox_sve_auditivo\" style=\"display: inline-block\" class=\"css_sve_auditivo_line\">\r\n"; ?><TABLE cellspacing=0 cellpadding=0 border=0><TR>
  <TD class="scFormDataFontOdd css_sve_auditivo_line"><?php $tempOptionId = "id-opt-sve_auditivo" . $sc_seq_vert . "-1"; ?>
 <input type=checkbox id="<?php echo $tempOptionId ?>" class="sc-ui-checkbox-sve_auditivo sc-ui-checkbox-sve_auditivo" name="sve_auditivo[]" value="1"
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_concepto_laboral_mob']['Lookup_sve_auditivo'][] = '1'; ?>
<?php  if (in_array("1", $this->sve_auditivo_1))  { echo " checked" ;} ?> onClick="" ><label for="<?php echo $tempOptionId ?>"></label></TD>
</TR></TABLE>
<?php echo "</div>\r\n"; ?></span><?php  }?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_sve_auditivo_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_sve_auditivo_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['obs_sveauditivo']))
    {
        $this->nm_new_label['obs_sveauditivo'] = "";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $obs_sveauditivo = $this->obs_sveauditivo;
   $sStyleHidden_obs_sveauditivo = '';
   if (isset($this->nmgp_cmp_hidden['obs_sveauditivo']) && $this->nmgp_cmp_hidden['obs_sveauditivo'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['obs_sveauditivo']);
       $sStyleHidden_obs_sveauditivo = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_obs_sveauditivo = 'display: none;';
   $sStyleReadInp_obs_sveauditivo = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['obs_sveauditivo']) && $this->nmgp_cmp_readonly['obs_sveauditivo'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['obs_sveauditivo']);
       $sStyleReadLab_obs_sveauditivo = '';
       $sStyleReadInp_obs_sveauditivo = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['obs_sveauditivo']) && $this->nmgp_cmp_hidden['obs_sveauditivo'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="obs_sveauditivo" value="<?php echo $this->form_encode_input($obs_sveauditivo) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_obs_sveauditivo_line" id="hidden_field_data_obs_sveauditivo" style="<?php echo $sStyleHidden_obs_sveauditivo; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_obs_sveauditivo_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_obs_sveauditivo_label" style=""><span id="id_label_obs_sveauditivo"><?php echo $this->nm_new_label['obs_sveauditivo']; ?></span></span><br>
<?php
$obs_sveauditivo_val = str_replace('<br />', '__SC_BREAK_LINE__', nl2br($obs_sveauditivo));

?>

<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["obs_sveauditivo"]) &&  $this->nmgp_cmp_readonly["obs_sveauditivo"] == "on") { 

 ?>
<input type="hidden" name="obs_sveauditivo" value="<?php echo $this->form_encode_input($obs_sveauditivo) . "\">" . $obs_sveauditivo_val . ""; ?>
<?php } else { ?>
<span id="id_read_on_obs_sveauditivo" class="sc-ui-readonly-obs_sveauditivo css_obs_sveauditivo_line" style="<?php echo $sStyleReadLab_obs_sveauditivo; ?>"><?php echo $this->form_format_readonly("obs_sveauditivo", $this->form_encode_input($obs_sveauditivo_val)); ?></span><span id="id_read_off_obs_sveauditivo" class="css_read_off_obs_sveauditivo<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_obs_sveauditivo; ?>">
 <textarea class="sc-js-input scFormObjectOdd css_obs_sveauditivo_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="white-space: pre-wrap;" name="obs_sveauditivo" id="id_sc_field_obs_sveauditivo" rows="1" cols="50"
 alt="{datatype: 'text', maxLength: 32767, allowedChars: '<?php echo $this->allowedCharsCharset("") ?>', lettersCase: '', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" >
<?php echo $obs_sveauditivo; ?>
</textarea>
</span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_obs_sveauditivo_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_obs_sveauditivo_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
   if (!isset($this->nm_new_label['sve_cardio']))
   {
       $this->nm_new_label['sve_cardio'] = "SVE Cardiovascular";
   }
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $sve_cardio = $this->sve_cardio;
   $sStyleHidden_sve_cardio = '';
   if (isset($this->nmgp_cmp_hidden['sve_cardio']) && $this->nmgp_cmp_hidden['sve_cardio'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['sve_cardio']);
       $sStyleHidden_sve_cardio = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_sve_cardio = 'display: none;';
   $sStyleReadInp_sve_cardio = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['sve_cardio']) && $this->nmgp_cmp_readonly['sve_cardio'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['sve_cardio']);
       $sStyleReadLab_sve_cardio = '';
       $sStyleReadInp_sve_cardio = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['sve_cardio']) && $this->nmgp_cmp_hidden['sve_cardio'] == 'off') { $sc_hidden_yes++; ?>
<input type=hidden name="sve_cardio" value="<?php echo $this->form_encode_input($this->sve_cardio) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>
<?php 
  if ($this->nmgp_opcao != "recarga") 
  {
      $this->sve_cardio_1 = explode(";", trim($this->sve_cardio));
  } 
  else
  {
      if (empty($this->sve_cardio))
      {
          $this->sve_cardio_1= array(); 
          $this->sve_cardio= "0";
      } 
      else
      {
          $this->sve_cardio_1= $this->sve_cardio; 
          $this->sve_cardio= ""; 
          foreach ($this->sve_cardio_1 as $cada_sve_cardio)
          {
             if (!empty($sve_cardio))
             {
                 $this->sve_cardio.= ";"; 
             } 
             $this->sve_cardio.= $cada_sve_cardio; 
          } 
      } 
  } 
?> 

    <TD class="scFormDataOdd css_sve_cardio_line" id="hidden_field_data_sve_cardio" style="<?php echo $sStyleHidden_sve_cardio; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_sve_cardio_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_sve_cardio_label" style=""><span id="id_label_sve_cardio"><?php echo $this->nm_new_label['sve_cardio']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["sve_cardio"]) &&  $this->nmgp_cmp_readonly["sve_cardio"] == "on") { 

$sve_cardio_look = "";
 if ($this->sve_cardio == "1") { $sve_cardio_look .= "" ;} 
 if (empty($sve_cardio_look)) { $sve_cardio_look = $this->sve_cardio; }
?>
<input type="hidden" name="sve_cardio" value="<?php echo $this->form_encode_input($sve_cardio) . "\">" . $sve_cardio_look . ""; ?>
<?php } else { ?>

<?php

$sve_cardio_look = "";
 if ($this->sve_cardio == "1") { $sve_cardio_look .= "" ;} 
 if (empty($sve_cardio_look)) { $sve_cardio_look = $this->sve_cardio; }
?>
<span id="id_read_on_sve_cardio" class="css_sve_cardio_line" style="<?php echo $sStyleReadLab_sve_cardio; ?>"><?php echo $this->form_format_readonly("sve_cardio", $this->form_encode_input($sve_cardio_look)); ?></span><span id="id_read_off_sve_cardio" class="css_read_off_sve_cardio css_sve_cardio_line" style="<?php echo $sStyleReadInp_sve_cardio; ?>"><?php echo "<div id=\"idAjaxCheckbox_sve_cardio\" style=\"display: inline-block\" class=\"css_sve_cardio_line\">\r\n"; ?><TABLE cellspacing=0 cellpadding=0 border=0><TR>
  <TD class="scFormDataFontOdd css_sve_cardio_line"><?php $tempOptionId = "id-opt-sve_cardio" . $sc_seq_vert . "-1"; ?>
 <input type=checkbox id="<?php echo $tempOptionId ?>" class="sc-ui-checkbox-sve_cardio sc-ui-checkbox-sve_cardio" name="sve_cardio[]" value="1"
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_concepto_laboral_mob']['Lookup_sve_cardio'][] = '1'; ?>
<?php  if (in_array("1", $this->sve_cardio_1))  { echo " checked" ;} ?> onClick="" ><label for="<?php echo $tempOptionId ?>"></label></TD>
</TR></TABLE>
<?php echo "</div>\r\n"; ?></span><?php  }?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_sve_cardio_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_sve_cardio_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['obs_cardio']))
    {
        $this->nm_new_label['obs_cardio'] = "";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $obs_cardio = $this->obs_cardio;
   $sStyleHidden_obs_cardio = '';
   if (isset($this->nmgp_cmp_hidden['obs_cardio']) && $this->nmgp_cmp_hidden['obs_cardio'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['obs_cardio']);
       $sStyleHidden_obs_cardio = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_obs_cardio = 'display: none;';
   $sStyleReadInp_obs_cardio = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['obs_cardio']) && $this->nmgp_cmp_readonly['obs_cardio'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['obs_cardio']);
       $sStyleReadLab_obs_cardio = '';
       $sStyleReadInp_obs_cardio = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['obs_cardio']) && $this->nmgp_cmp_hidden['obs_cardio'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="obs_cardio" value="<?php echo $this->form_encode_input($obs_cardio) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_obs_cardio_line" id="hidden_field_data_obs_cardio" style="<?php echo $sStyleHidden_obs_cardio; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_obs_cardio_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_obs_cardio_label" style=""><span id="id_label_obs_cardio"><?php echo $this->nm_new_label['obs_cardio']; ?></span></span><br>
<?php
$obs_cardio_val = str_replace('<br />', '__SC_BREAK_LINE__', nl2br($obs_cardio));

?>

<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["obs_cardio"]) &&  $this->nmgp_cmp_readonly["obs_cardio"] == "on") { 

 ?>
<input type="hidden" name="obs_cardio" value="<?php echo $this->form_encode_input($obs_cardio) . "\">" . $obs_cardio_val . ""; ?>
<?php } else { ?>
<span id="id_read_on_obs_cardio" class="sc-ui-readonly-obs_cardio css_obs_cardio_line" style="<?php echo $sStyleReadLab_obs_cardio; ?>"><?php echo $this->form_format_readonly("obs_cardio", $this->form_encode_input($obs_cardio_val)); ?></span><span id="id_read_off_obs_cardio" class="css_read_off_obs_cardio<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_obs_cardio; ?>">
 <textarea class="sc-js-input scFormObjectOdd css_obs_cardio_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="white-space: pre-wrap;" name="obs_cardio" id="id_sc_field_obs_cardio" rows="1" cols="50"
 alt="{datatype: 'text', maxLength: 32767, allowedChars: '<?php echo $this->allowedCharsCharset("") ?>', lettersCase: '', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" >
<?php echo $obs_cardio; ?>
</textarea>
</span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_obs_cardio_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_obs_cardio_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
   if (!isset($this->nm_new_label['pausa_activa']))
   {
       $this->nm_new_label['pausa_activa'] = "Pausas activas e higiene postural";
   }
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $pausa_activa = $this->pausa_activa;
   $sStyleHidden_pausa_activa = '';
   if (isset($this->nmgp_cmp_hidden['pausa_activa']) && $this->nmgp_cmp_hidden['pausa_activa'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['pausa_activa']);
       $sStyleHidden_pausa_activa = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_pausa_activa = 'display: none;';
   $sStyleReadInp_pausa_activa = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['pausa_activa']) && $this->nmgp_cmp_readonly['pausa_activa'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['pausa_activa']);
       $sStyleReadLab_pausa_activa = '';
       $sStyleReadInp_pausa_activa = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['pausa_activa']) && $this->nmgp_cmp_hidden['pausa_activa'] == 'off') { $sc_hidden_yes++; ?>
<input type=hidden name="pausa_activa" value="<?php echo $this->form_encode_input($this->pausa_activa) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>
<?php 
  if ($this->nmgp_opcao != "recarga") 
  {
      $this->pausa_activa_1 = explode(";", trim($this->pausa_activa));
  } 
  else
  {
      if (empty($this->pausa_activa))
      {
          $this->pausa_activa_1= array(); 
          $this->pausa_activa= "0";
      } 
      else
      {
          $this->pausa_activa_1= $this->pausa_activa; 
          $this->pausa_activa= ""; 
          foreach ($this->pausa_activa_1 as $cada_pausa_activa)
          {
             if (!empty($pausa_activa))
             {
                 $this->pausa_activa.= ";"; 
             } 
             $this->pausa_activa.= $cada_pausa_activa; 
          } 
      } 
  } 
?> 

    <TD class="scFormDataOdd css_pausa_activa_line" id="hidden_field_data_pausa_activa" style="<?php echo $sStyleHidden_pausa_activa; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_pausa_activa_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_pausa_activa_label" style=""><span id="id_label_pausa_activa"><?php echo $this->nm_new_label['pausa_activa']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["pausa_activa"]) &&  $this->nmgp_cmp_readonly["pausa_activa"] == "on") { 

$pausa_activa_look = "";
 if ($this->pausa_activa == "1") { $pausa_activa_look .= "" ;} 
 if (empty($pausa_activa_look)) { $pausa_activa_look = $this->pausa_activa; }
?>
<input type="hidden" name="pausa_activa" value="<?php echo $this->form_encode_input($pausa_activa) . "\">" . $pausa_activa_look . ""; ?>
<?php } else { ?>

<?php

$pausa_activa_look = "";
 if ($this->pausa_activa == "1") { $pausa_activa_look .= "" ;} 
 if (empty($pausa_activa_look)) { $pausa_activa_look = $this->pausa_activa; }
?>
<span id="id_read_on_pausa_activa" class="css_pausa_activa_line" style="<?php echo $sStyleReadLab_pausa_activa; ?>"><?php echo $this->form_format_readonly("pausa_activa", $this->form_encode_input($pausa_activa_look)); ?></span><span id="id_read_off_pausa_activa" class="css_read_off_pausa_activa css_pausa_activa_line" style="<?php echo $sStyleReadInp_pausa_activa; ?>"><?php echo "<div id=\"idAjaxCheckbox_pausa_activa\" style=\"display: inline-block\" class=\"css_pausa_activa_line\">\r\n"; ?><TABLE cellspacing=0 cellpadding=0 border=0><TR>
  <TD class="scFormDataFontOdd css_pausa_activa_line"><?php $tempOptionId = "id-opt-pausa_activa" . $sc_seq_vert . "-1"; ?>
 <input type=checkbox id="<?php echo $tempOptionId ?>" class="sc-ui-checkbox-pausa_activa sc-ui-checkbox-pausa_activa" name="pausa_activa[]" value="1"
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_concepto_laboral_mob']['Lookup_pausa_activa'][] = '1'; ?>
<?php  if (in_array("1", $this->pausa_activa_1))  { echo " checked" ;} ?> onClick="" ><label for="<?php echo $tempOptionId ?>"></label></TD>
</TR></TABLE>
<?php echo "</div>\r\n"; ?></span><?php  }?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_pausa_activa_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_pausa_activa_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['obs_pausa']))
    {
        $this->nm_new_label['obs_pausa'] = "";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $obs_pausa = $this->obs_pausa;
   $sStyleHidden_obs_pausa = '';
   if (isset($this->nmgp_cmp_hidden['obs_pausa']) && $this->nmgp_cmp_hidden['obs_pausa'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['obs_pausa']);
       $sStyleHidden_obs_pausa = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_obs_pausa = 'display: none;';
   $sStyleReadInp_obs_pausa = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['obs_pausa']) && $this->nmgp_cmp_readonly['obs_pausa'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['obs_pausa']);
       $sStyleReadLab_obs_pausa = '';
       $sStyleReadInp_obs_pausa = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['obs_pausa']) && $this->nmgp_cmp_hidden['obs_pausa'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="obs_pausa" value="<?php echo $this->form_encode_input($obs_pausa) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_obs_pausa_line" id="hidden_field_data_obs_pausa" style="<?php echo $sStyleHidden_obs_pausa; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_obs_pausa_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_obs_pausa_label" style=""><span id="id_label_obs_pausa"><?php echo $this->nm_new_label['obs_pausa']; ?></span></span><br>
<?php
$obs_pausa_val = str_replace('<br />', '__SC_BREAK_LINE__', nl2br($obs_pausa));

?>

<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["obs_pausa"]) &&  $this->nmgp_cmp_readonly["obs_pausa"] == "on") { 

 ?>
<input type="hidden" name="obs_pausa" value="<?php echo $this->form_encode_input($obs_pausa) . "\">" . $obs_pausa_val . ""; ?>
<?php } else { ?>
<span id="id_read_on_obs_pausa" class="sc-ui-readonly-obs_pausa css_obs_pausa_line" style="<?php echo $sStyleReadLab_obs_pausa; ?>"><?php echo $this->form_format_readonly("obs_pausa", $this->form_encode_input($obs_pausa_val)); ?></span><span id="id_read_off_obs_pausa" class="css_read_off_obs_pausa<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_obs_pausa; ?>">
 <textarea class="sc-js-input scFormObjectOdd css_obs_pausa_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="white-space: pre-wrap;" name="obs_pausa" id="id_sc_field_obs_pausa" rows="1" cols="50"
 alt="{datatype: 'text', maxLength: 32767, allowedChars: '<?php echo $this->allowedCharsCharset("") ?>', lettersCase: '', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" >
<?php echo $obs_pausa; ?>
</textarea>
</span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_obs_pausa_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_obs_pausa_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
   if (!isset($this->nm_new_label['sve_osteo']))
   {
       $this->nm_new_label['sve_osteo'] = "SVE Osteomuscular";
   }
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $sve_osteo = $this->sve_osteo;
   $sStyleHidden_sve_osteo = '';
   if (isset($this->nmgp_cmp_hidden['sve_osteo']) && $this->nmgp_cmp_hidden['sve_osteo'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['sve_osteo']);
       $sStyleHidden_sve_osteo = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_sve_osteo = 'display: none;';
   $sStyleReadInp_sve_osteo = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['sve_osteo']) && $this->nmgp_cmp_readonly['sve_osteo'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['sve_osteo']);
       $sStyleReadLab_sve_osteo = '';
       $sStyleReadInp_sve_osteo = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['sve_osteo']) && $this->nmgp_cmp_hidden['sve_osteo'] == 'off') { $sc_hidden_yes++; ?>
<input type=hidden name="sve_osteo" value="<?php echo $this->form_encode_input($this->sve_osteo) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>
<?php 
  if ($this->nmgp_opcao != "recarga") 
  {
      $this->sve_osteo_1 = explode(";", trim($this->sve_osteo));
  } 
  else
  {
      if (empty($this->sve_osteo))
      {
          $this->sve_osteo_1= array(); 
          $this->sve_osteo= "0";
      } 
      else
      {
          $this->sve_osteo_1= $this->sve_osteo; 
          $this->sve_osteo= ""; 
          foreach ($this->sve_osteo_1 as $cada_sve_osteo)
          {
             if (!empty($sve_osteo))
             {
                 $this->sve_osteo.= ";"; 
             } 
             $this->sve_osteo.= $cada_sve_osteo; 
          } 
      } 
  } 
?> 

    <TD class="scFormDataOdd css_sve_osteo_line" id="hidden_field_data_sve_osteo" style="<?php echo $sStyleHidden_sve_osteo; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_sve_osteo_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_sve_osteo_label" style=""><span id="id_label_sve_osteo"><?php echo $this->nm_new_label['sve_osteo']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["sve_osteo"]) &&  $this->nmgp_cmp_readonly["sve_osteo"] == "on") { 

$sve_osteo_look = "";
 if ($this->sve_osteo == "1") { $sve_osteo_look .= "" ;} 
 if (empty($sve_osteo_look)) { $sve_osteo_look = $this->sve_osteo; }
?>
<input type="hidden" name="sve_osteo" value="<?php echo $this->form_encode_input($sve_osteo) . "\">" . $sve_osteo_look . ""; ?>
<?php } else { ?>

<?php

$sve_osteo_look = "";
 if ($this->sve_osteo == "1") { $sve_osteo_look .= "" ;} 
 if (empty($sve_osteo_look)) { $sve_osteo_look = $this->sve_osteo; }
?>
<span id="id_read_on_sve_osteo" class="css_sve_osteo_line" style="<?php echo $sStyleReadLab_sve_osteo; ?>"><?php echo $this->form_format_readonly("sve_osteo", $this->form_encode_input($sve_osteo_look)); ?></span><span id="id_read_off_sve_osteo" class="css_read_off_sve_osteo css_sve_osteo_line" style="<?php echo $sStyleReadInp_sve_osteo; ?>"><?php echo "<div id=\"idAjaxCheckbox_sve_osteo\" style=\"display: inline-block\" class=\"css_sve_osteo_line\">\r\n"; ?><TABLE cellspacing=0 cellpadding=0 border=0><TR>
  <TD class="scFormDataFontOdd css_sve_osteo_line"><?php $tempOptionId = "id-opt-sve_osteo" . $sc_seq_vert . "-1"; ?>
 <input type=checkbox id="<?php echo $tempOptionId ?>" class="sc-ui-checkbox-sve_osteo sc-ui-checkbox-sve_osteo" name="sve_osteo[]" value="1"
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_concepto_laboral_mob']['Lookup_sve_osteo'][] = '1'; ?>
<?php  if (in_array("1", $this->sve_osteo_1))  { echo " checked" ;} ?> onClick="" ><label for="<?php echo $tempOptionId ?>"></label></TD>
</TR></TABLE>
<?php echo "</div>\r\n"; ?></span><?php  }?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_sve_osteo_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_sve_osteo_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['obs_sveosteo']))
    {
        $this->nm_new_label['obs_sveosteo'] = "";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $obs_sveosteo = $this->obs_sveosteo;
   $sStyleHidden_obs_sveosteo = '';
   if (isset($this->nmgp_cmp_hidden['obs_sveosteo']) && $this->nmgp_cmp_hidden['obs_sveosteo'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['obs_sveosteo']);
       $sStyleHidden_obs_sveosteo = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_obs_sveosteo = 'display: none;';
   $sStyleReadInp_obs_sveosteo = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['obs_sveosteo']) && $this->nmgp_cmp_readonly['obs_sveosteo'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['obs_sveosteo']);
       $sStyleReadLab_obs_sveosteo = '';
       $sStyleReadInp_obs_sveosteo = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['obs_sveosteo']) && $this->nmgp_cmp_hidden['obs_sveosteo'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="obs_sveosteo" value="<?php echo $this->form_encode_input($obs_sveosteo) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_obs_sveosteo_line" id="hidden_field_data_obs_sveosteo" style="<?php echo $sStyleHidden_obs_sveosteo; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_obs_sveosteo_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_obs_sveosteo_label" style=""><span id="id_label_obs_sveosteo"><?php echo $this->nm_new_label['obs_sveosteo']; ?></span></span><br>
<?php
$obs_sveosteo_val = str_replace('<br />', '__SC_BREAK_LINE__', nl2br($obs_sveosteo));

?>

<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["obs_sveosteo"]) &&  $this->nmgp_cmp_readonly["obs_sveosteo"] == "on") { 

 ?>
<input type="hidden" name="obs_sveosteo" value="<?php echo $this->form_encode_input($obs_sveosteo) . "\">" . $obs_sveosteo_val . ""; ?>
<?php } else { ?>
<span id="id_read_on_obs_sveosteo" class="sc-ui-readonly-obs_sveosteo css_obs_sveosteo_line" style="<?php echo $sStyleReadLab_obs_sveosteo; ?>"><?php echo $this->form_format_readonly("obs_sveosteo", $this->form_encode_input($obs_sveosteo_val)); ?></span><span id="id_read_off_obs_sveosteo" class="css_read_off_obs_sveosteo<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_obs_sveosteo; ?>">
 <textarea class="sc-js-input scFormObjectOdd css_obs_sveosteo_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="white-space: pre-wrap;" name="obs_sveosteo" id="id_sc_field_obs_sveosteo" rows="1" cols="50"
 alt="{datatype: 'text', maxLength: 32767, allowedChars: '<?php echo $this->allowedCharsCharset("") ?>', lettersCase: '', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" >
<?php echo $obs_sveosteo; ?>
</textarea>
</span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_obs_sveosteo_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_obs_sveosteo_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
   if (!isset($this->nm_new_label['doble_auditiva']))
   {
       $this->nm_new_label['doble_auditiva'] = "Doble protección auditiva";
   }
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $doble_auditiva = $this->doble_auditiva;
   $sStyleHidden_doble_auditiva = '';
   if (isset($this->nmgp_cmp_hidden['doble_auditiva']) && $this->nmgp_cmp_hidden['doble_auditiva'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['doble_auditiva']);
       $sStyleHidden_doble_auditiva = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_doble_auditiva = 'display: none;';
   $sStyleReadInp_doble_auditiva = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['doble_auditiva']) && $this->nmgp_cmp_readonly['doble_auditiva'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['doble_auditiva']);
       $sStyleReadLab_doble_auditiva = '';
       $sStyleReadInp_doble_auditiva = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['doble_auditiva']) && $this->nmgp_cmp_hidden['doble_auditiva'] == 'off') { $sc_hidden_yes++; ?>
<input type=hidden name="doble_auditiva" value="<?php echo $this->form_encode_input($this->doble_auditiva) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>
<?php 
  if ($this->nmgp_opcao != "recarga") 
  {
      $this->doble_auditiva_1 = explode(";", trim($this->doble_auditiva));
  } 
  else
  {
      if (empty($this->doble_auditiva))
      {
          $this->doble_auditiva_1= array(); 
          $this->doble_auditiva= "0";
      } 
      else
      {
          $this->doble_auditiva_1= $this->doble_auditiva; 
          $this->doble_auditiva= ""; 
          foreach ($this->doble_auditiva_1 as $cada_doble_auditiva)
          {
             if (!empty($doble_auditiva))
             {
                 $this->doble_auditiva.= ";"; 
             } 
             $this->doble_auditiva.= $cada_doble_auditiva; 
          } 
      } 
  } 
?> 

    <TD class="scFormDataOdd css_doble_auditiva_line" id="hidden_field_data_doble_auditiva" style="<?php echo $sStyleHidden_doble_auditiva; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_doble_auditiva_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_doble_auditiva_label" style=""><span id="id_label_doble_auditiva"><?php echo $this->nm_new_label['doble_auditiva']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["doble_auditiva"]) &&  $this->nmgp_cmp_readonly["doble_auditiva"] == "on") { 

$doble_auditiva_look = "";
 if ($this->doble_auditiva == "1") { $doble_auditiva_look .= "" ;} 
 if (empty($doble_auditiva_look)) { $doble_auditiva_look = $this->doble_auditiva; }
?>
<input type="hidden" name="doble_auditiva" value="<?php echo $this->form_encode_input($doble_auditiva) . "\">" . $doble_auditiva_look . ""; ?>
<?php } else { ?>

<?php

$doble_auditiva_look = "";
 if ($this->doble_auditiva == "1") { $doble_auditiva_look .= "" ;} 
 if (empty($doble_auditiva_look)) { $doble_auditiva_look = $this->doble_auditiva; }
?>
<span id="id_read_on_doble_auditiva" class="css_doble_auditiva_line" style="<?php echo $sStyleReadLab_doble_auditiva; ?>"><?php echo $this->form_format_readonly("doble_auditiva", $this->form_encode_input($doble_auditiva_look)); ?></span><span id="id_read_off_doble_auditiva" class="css_read_off_doble_auditiva css_doble_auditiva_line" style="<?php echo $sStyleReadInp_doble_auditiva; ?>"><?php echo "<div id=\"idAjaxCheckbox_doble_auditiva\" style=\"display: inline-block\" class=\"css_doble_auditiva_line\">\r\n"; ?><TABLE cellspacing=0 cellpadding=0 border=0><TR>
  <TD class="scFormDataFontOdd css_doble_auditiva_line"><?php $tempOptionId = "id-opt-doble_auditiva" . $sc_seq_vert . "-1"; ?>
 <input type=checkbox id="<?php echo $tempOptionId ?>" class="sc-ui-checkbox-doble_auditiva sc-ui-checkbox-doble_auditiva" name="doble_auditiva[]" value="1"
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_concepto_laboral_mob']['Lookup_doble_auditiva'][] = '1'; ?>
<?php  if (in_array("1", $this->doble_auditiva_1))  { echo " checked" ;} ?> onClick="" ><label for="<?php echo $tempOptionId ?>"></label></TD>
</TR></TABLE>
<?php echo "</div>\r\n"; ?></span><?php  }?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_doble_auditiva_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_doble_auditiva_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['obs_dobleauditiva']))
    {
        $this->nm_new_label['obs_dobleauditiva'] = "";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $obs_dobleauditiva = $this->obs_dobleauditiva;
   $sStyleHidden_obs_dobleauditiva = '';
   if (isset($this->nmgp_cmp_hidden['obs_dobleauditiva']) && $this->nmgp_cmp_hidden['obs_dobleauditiva'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['obs_dobleauditiva']);
       $sStyleHidden_obs_dobleauditiva = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_obs_dobleauditiva = 'display: none;';
   $sStyleReadInp_obs_dobleauditiva = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['obs_dobleauditiva']) && $this->nmgp_cmp_readonly['obs_dobleauditiva'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['obs_dobleauditiva']);
       $sStyleReadLab_obs_dobleauditiva = '';
       $sStyleReadInp_obs_dobleauditiva = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['obs_dobleauditiva']) && $this->nmgp_cmp_hidden['obs_dobleauditiva'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="obs_dobleauditiva" value="<?php echo $this->form_encode_input($obs_dobleauditiva) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_obs_dobleauditiva_line" id="hidden_field_data_obs_dobleauditiva" style="<?php echo $sStyleHidden_obs_dobleauditiva; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_obs_dobleauditiva_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_obs_dobleauditiva_label" style=""><span id="id_label_obs_dobleauditiva"><?php echo $this->nm_new_label['obs_dobleauditiva']; ?></span></span><br>
<?php
$obs_dobleauditiva_val = str_replace('<br />', '__SC_BREAK_LINE__', nl2br($obs_dobleauditiva));

?>

<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["obs_dobleauditiva"]) &&  $this->nmgp_cmp_readonly["obs_dobleauditiva"] == "on") { 

 ?>
<input type="hidden" name="obs_dobleauditiva" value="<?php echo $this->form_encode_input($obs_dobleauditiva) . "\">" . $obs_dobleauditiva_val . ""; ?>
<?php } else { ?>
<span id="id_read_on_obs_dobleauditiva" class="sc-ui-readonly-obs_dobleauditiva css_obs_dobleauditiva_line" style="<?php echo $sStyleReadLab_obs_dobleauditiva; ?>"><?php echo $this->form_format_readonly("obs_dobleauditiva", $this->form_encode_input($obs_dobleauditiva_val)); ?></span><span id="id_read_off_obs_dobleauditiva" class="css_read_off_obs_dobleauditiva<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_obs_dobleauditiva; ?>">
 <textarea class="sc-js-input scFormObjectOdd css_obs_dobleauditiva_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="white-space: pre-wrap;" name="obs_dobleauditiva" id="id_sc_field_obs_dobleauditiva" rows="1" cols="50"
 alt="{datatype: 'text', maxLength: 32767, allowedChars: '<?php echo $this->allowedCharsCharset("") ?>', lettersCase: '', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" >
<?php echo $obs_dobleauditiva; ?>
</textarea>
</span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_obs_dobleauditiva_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_obs_dobleauditiva_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
   if (!isset($this->nm_new_label['peso_mayor']))
   {
       $this->nm_new_label['peso_mayor'] = "No levantar peso mayor de";
   }
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $peso_mayor = $this->peso_mayor;
   $sStyleHidden_peso_mayor = '';
   if (isset($this->nmgp_cmp_hidden['peso_mayor']) && $this->nmgp_cmp_hidden['peso_mayor'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['peso_mayor']);
       $sStyleHidden_peso_mayor = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_peso_mayor = 'display: none;';
   $sStyleReadInp_peso_mayor = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['peso_mayor']) && $this->nmgp_cmp_readonly['peso_mayor'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['peso_mayor']);
       $sStyleReadLab_peso_mayor = '';
       $sStyleReadInp_peso_mayor = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['peso_mayor']) && $this->nmgp_cmp_hidden['peso_mayor'] == 'off') { $sc_hidden_yes++; ?>
<input type=hidden name="peso_mayor" value="<?php echo $this->form_encode_input($this->peso_mayor) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>
<?php 
  if ($this->nmgp_opcao != "recarga") 
  {
      $this->peso_mayor_1 = explode(";", trim($this->peso_mayor));
  } 
  else
  {
      if (empty($this->peso_mayor))
      {
          $this->peso_mayor_1= array(); 
          $this->peso_mayor= "0";
      } 
      else
      {
          $this->peso_mayor_1= $this->peso_mayor; 
          $this->peso_mayor= ""; 
          foreach ($this->peso_mayor_1 as $cada_peso_mayor)
          {
             if (!empty($peso_mayor))
             {
                 $this->peso_mayor.= ";"; 
             } 
             $this->peso_mayor.= $cada_peso_mayor; 
          } 
      } 
  } 
?> 

    <TD class="scFormDataOdd css_peso_mayor_line" id="hidden_field_data_peso_mayor" style="<?php echo $sStyleHidden_peso_mayor; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_peso_mayor_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_peso_mayor_label" style=""><span id="id_label_peso_mayor"><?php echo $this->nm_new_label['peso_mayor']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["peso_mayor"]) &&  $this->nmgp_cmp_readonly["peso_mayor"] == "on") { 

$peso_mayor_look = "";
 if ($this->peso_mayor == "1") { $peso_mayor_look .= "" ;} 
 if (empty($peso_mayor_look)) { $peso_mayor_look = $this->peso_mayor; }
?>
<input type="hidden" name="peso_mayor" value="<?php echo $this->form_encode_input($peso_mayor) . "\">" . $peso_mayor_look . ""; ?>
<?php } else { ?>

<?php

$peso_mayor_look = "";
 if ($this->peso_mayor == "1") { $peso_mayor_look .= "" ;} 
 if (empty($peso_mayor_look)) { $peso_mayor_look = $this->peso_mayor; }
?>
<span id="id_read_on_peso_mayor" class="css_peso_mayor_line" style="<?php echo $sStyleReadLab_peso_mayor; ?>"><?php echo $this->form_format_readonly("peso_mayor", $this->form_encode_input($peso_mayor_look)); ?></span><span id="id_read_off_peso_mayor" class="css_read_off_peso_mayor css_peso_mayor_line" style="<?php echo $sStyleReadInp_peso_mayor; ?>"><?php echo "<div id=\"idAjaxCheckbox_peso_mayor\" style=\"display: inline-block\" class=\"css_peso_mayor_line\">\r\n"; ?><TABLE cellspacing=0 cellpadding=0 border=0><TR>
  <TD class="scFormDataFontOdd css_peso_mayor_line"><?php $tempOptionId = "id-opt-peso_mayor" . $sc_seq_vert . "-1"; ?>
 <input type=checkbox id="<?php echo $tempOptionId ?>" class="sc-ui-checkbox-peso_mayor sc-ui-checkbox-peso_mayor" name="peso_mayor[]" value="1"
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_concepto_laboral_mob']['Lookup_peso_mayor'][] = '1'; ?>
<?php  if (in_array("1", $this->peso_mayor_1))  { echo " checked" ;} ?> onClick="" ><label for="<?php echo $tempOptionId ?>"></label></TD>
</TR></TABLE>
<?php echo "</div>\r\n"; ?></span><?php  }?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_peso_mayor_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_peso_mayor_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['obs_pesomayor']))
    {
        $this->nm_new_label['obs_pesomayor'] = "";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $obs_pesomayor = $this->obs_pesomayor;
   $sStyleHidden_obs_pesomayor = '';
   if (isset($this->nmgp_cmp_hidden['obs_pesomayor']) && $this->nmgp_cmp_hidden['obs_pesomayor'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['obs_pesomayor']);
       $sStyleHidden_obs_pesomayor = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_obs_pesomayor = 'display: none;';
   $sStyleReadInp_obs_pesomayor = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['obs_pesomayor']) && $this->nmgp_cmp_readonly['obs_pesomayor'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['obs_pesomayor']);
       $sStyleReadLab_obs_pesomayor = '';
       $sStyleReadInp_obs_pesomayor = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['obs_pesomayor']) && $this->nmgp_cmp_hidden['obs_pesomayor'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="obs_pesomayor" value="<?php echo $this->form_encode_input($obs_pesomayor) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_obs_pesomayor_line" id="hidden_field_data_obs_pesomayor" style="<?php echo $sStyleHidden_obs_pesomayor; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_obs_pesomayor_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_obs_pesomayor_label" style=""><span id="id_label_obs_pesomayor"><?php echo $this->nm_new_label['obs_pesomayor']; ?></span></span><br>
<?php
$obs_pesomayor_val = str_replace('<br />', '__SC_BREAK_LINE__', nl2br($obs_pesomayor));

?>

<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["obs_pesomayor"]) &&  $this->nmgp_cmp_readonly["obs_pesomayor"] == "on") { 

 ?>
<input type="hidden" name="obs_pesomayor" value="<?php echo $this->form_encode_input($obs_pesomayor) . "\">" . $obs_pesomayor_val . ""; ?>
<?php } else { ?>
<span id="id_read_on_obs_pesomayor" class="sc-ui-readonly-obs_pesomayor css_obs_pesomayor_line" style="<?php echo $sStyleReadLab_obs_pesomayor; ?>"><?php echo $this->form_format_readonly("obs_pesomayor", $this->form_encode_input($obs_pesomayor_val)); ?></span><span id="id_read_off_obs_pesomayor" class="css_read_off_obs_pesomayor<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_obs_pesomayor; ?>">
 <textarea class="sc-js-input scFormObjectOdd css_obs_pesomayor_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="white-space: pre-wrap;" name="obs_pesomayor" id="id_sc_field_obs_pesomayor" rows="1" cols="50"
 alt="{datatype: 'text', maxLength: 32767, allowedChars: '<?php echo $this->allowedCharsCharset("") ?>', lettersCase: '', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" >
<?php echo $obs_pesomayor; ?>
</textarea>
</span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_obs_pesomayor_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_obs_pesomayor_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
   if (!isset($this->nm_new_label['capacitacion']))
   {
       $this->nm_new_label['capacitacion'] = "Capacitación";
   }
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $capacitacion = $this->capacitacion;
   $sStyleHidden_capacitacion = '';
   if (isset($this->nmgp_cmp_hidden['capacitacion']) && $this->nmgp_cmp_hidden['capacitacion'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['capacitacion']);
       $sStyleHidden_capacitacion = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_capacitacion = 'display: none;';
   $sStyleReadInp_capacitacion = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['capacitacion']) && $this->nmgp_cmp_readonly['capacitacion'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['capacitacion']);
       $sStyleReadLab_capacitacion = '';
       $sStyleReadInp_capacitacion = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['capacitacion']) && $this->nmgp_cmp_hidden['capacitacion'] == 'off') { $sc_hidden_yes++; ?>
<input type=hidden name="capacitacion" value="<?php echo $this->form_encode_input($this->capacitacion) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>
<?php 
  if ($this->nmgp_opcao != "recarga") 
  {
      $this->capacitacion_1 = explode(";", trim($this->capacitacion));
  } 
  else
  {
      if (empty($this->capacitacion))
      {
          $this->capacitacion_1= array(); 
          $this->capacitacion= "0";
      } 
      else
      {
          $this->capacitacion_1= $this->capacitacion; 
          $this->capacitacion= ""; 
          foreach ($this->capacitacion_1 as $cada_capacitacion)
          {
             if (!empty($capacitacion))
             {
                 $this->capacitacion.= ";"; 
             } 
             $this->capacitacion.= $cada_capacitacion; 
          } 
      } 
  } 
?> 

    <TD class="scFormDataOdd css_capacitacion_line" id="hidden_field_data_capacitacion" style="<?php echo $sStyleHidden_capacitacion; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_capacitacion_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_capacitacion_label" style=""><span id="id_label_capacitacion"><?php echo $this->nm_new_label['capacitacion']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["capacitacion"]) &&  $this->nmgp_cmp_readonly["capacitacion"] == "on") { 

$capacitacion_look = "";
 if ($this->capacitacion == "1") { $capacitacion_look .= "" ;} 
 if (empty($capacitacion_look)) { $capacitacion_look = $this->capacitacion; }
?>
<input type="hidden" name="capacitacion" value="<?php echo $this->form_encode_input($capacitacion) . "\">" . $capacitacion_look . ""; ?>
<?php } else { ?>

<?php

$capacitacion_look = "";
 if ($this->capacitacion == "1") { $capacitacion_look .= "" ;} 
 if (empty($capacitacion_look)) { $capacitacion_look = $this->capacitacion; }
?>
<span id="id_read_on_capacitacion" class="css_capacitacion_line" style="<?php echo $sStyleReadLab_capacitacion; ?>"><?php echo $this->form_format_readonly("capacitacion", $this->form_encode_input($capacitacion_look)); ?></span><span id="id_read_off_capacitacion" class="css_read_off_capacitacion css_capacitacion_line" style="<?php echo $sStyleReadInp_capacitacion; ?>"><?php echo "<div id=\"idAjaxCheckbox_capacitacion\" style=\"display: inline-block\" class=\"css_capacitacion_line\">\r\n"; ?><TABLE cellspacing=0 cellpadding=0 border=0><TR>
  <TD class="scFormDataFontOdd css_capacitacion_line"><?php $tempOptionId = "id-opt-capacitacion" . $sc_seq_vert . "-1"; ?>
 <input type=checkbox id="<?php echo $tempOptionId ?>" class="sc-ui-checkbox-capacitacion sc-ui-checkbox-capacitacion" name="capacitacion[]" value="1"
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_concepto_laboral_mob']['Lookup_capacitacion'][] = '1'; ?>
<?php  if (in_array("1", $this->capacitacion_1))  { echo " checked" ;} ?> onClick="" ><label for="<?php echo $tempOptionId ?>"></label></TD>
</TR></TABLE>
<?php echo "</div>\r\n"; ?></span><?php  }?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_capacitacion_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_capacitacion_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['obs_capacitacion']))
    {
        $this->nm_new_label['obs_capacitacion'] = "";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $obs_capacitacion = $this->obs_capacitacion;
   $sStyleHidden_obs_capacitacion = '';
   if (isset($this->nmgp_cmp_hidden['obs_capacitacion']) && $this->nmgp_cmp_hidden['obs_capacitacion'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['obs_capacitacion']);
       $sStyleHidden_obs_capacitacion = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_obs_capacitacion = 'display: none;';
   $sStyleReadInp_obs_capacitacion = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['obs_capacitacion']) && $this->nmgp_cmp_readonly['obs_capacitacion'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['obs_capacitacion']);
       $sStyleReadLab_obs_capacitacion = '';
       $sStyleReadInp_obs_capacitacion = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['obs_capacitacion']) && $this->nmgp_cmp_hidden['obs_capacitacion'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="obs_capacitacion" value="<?php echo $this->form_encode_input($obs_capacitacion) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_obs_capacitacion_line" id="hidden_field_data_obs_capacitacion" style="<?php echo $sStyleHidden_obs_capacitacion; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_obs_capacitacion_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_obs_capacitacion_label" style=""><span id="id_label_obs_capacitacion"><?php echo $this->nm_new_label['obs_capacitacion']; ?></span></span><br>
<?php
$obs_capacitacion_val = str_replace('<br />', '__SC_BREAK_LINE__', nl2br($obs_capacitacion));

?>

<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["obs_capacitacion"]) &&  $this->nmgp_cmp_readonly["obs_capacitacion"] == "on") { 

 ?>
<input type="hidden" name="obs_capacitacion" value="<?php echo $this->form_encode_input($obs_capacitacion) . "\">" . $obs_capacitacion_val . ""; ?>
<?php } else { ?>
<span id="id_read_on_obs_capacitacion" class="sc-ui-readonly-obs_capacitacion css_obs_capacitacion_line" style="<?php echo $sStyleReadLab_obs_capacitacion; ?>"><?php echo $this->form_format_readonly("obs_capacitacion", $this->form_encode_input($obs_capacitacion_val)); ?></span><span id="id_read_off_obs_capacitacion" class="css_read_off_obs_capacitacion<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_obs_capacitacion; ?>">
 <textarea class="sc-js-input scFormObjectOdd css_obs_capacitacion_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="white-space: pre-wrap;" name="obs_capacitacion" id="id_sc_field_obs_capacitacion" rows="1" cols="50"
 alt="{datatype: 'text', maxLength: 32767, allowedChars: '<?php echo $this->allowedCharsCharset("") ?>', lettersCase: '', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" >
<?php echo $obs_capacitacion; ?>
</textarea>
</span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_obs_capacitacion_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_obs_capacitacion_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
   if (!isset($this->nm_new_label['revision_puesto']))
   {
       $this->nm_new_label['revision_puesto'] = "Revisión puesto de trabajo";
   }
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $revision_puesto = $this->revision_puesto;
   $sStyleHidden_revision_puesto = '';
   if (isset($this->nmgp_cmp_hidden['revision_puesto']) && $this->nmgp_cmp_hidden['revision_puesto'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['revision_puesto']);
       $sStyleHidden_revision_puesto = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_revision_puesto = 'display: none;';
   $sStyleReadInp_revision_puesto = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['revision_puesto']) && $this->nmgp_cmp_readonly['revision_puesto'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['revision_puesto']);
       $sStyleReadLab_revision_puesto = '';
       $sStyleReadInp_revision_puesto = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['revision_puesto']) && $this->nmgp_cmp_hidden['revision_puesto'] == 'off') { $sc_hidden_yes++; ?>
<input type=hidden name="revision_puesto" value="<?php echo $this->form_encode_input($this->revision_puesto) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>
<?php 
  if ($this->nmgp_opcao != "recarga") 
  {
      $this->revision_puesto_1 = explode(";", trim($this->revision_puesto));
  } 
  else
  {
      if (empty($this->revision_puesto))
      {
          $this->revision_puesto_1= array(); 
          $this->revision_puesto= "0";
      } 
      else
      {
          $this->revision_puesto_1= $this->revision_puesto; 
          $this->revision_puesto= ""; 
          foreach ($this->revision_puesto_1 as $cada_revision_puesto)
          {
             if (!empty($revision_puesto))
             {
                 $this->revision_puesto.= ";"; 
             } 
             $this->revision_puesto.= $cada_revision_puesto; 
          } 
      } 
  } 
?> 

    <TD class="scFormDataOdd css_revision_puesto_line" id="hidden_field_data_revision_puesto" style="<?php echo $sStyleHidden_revision_puesto; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_revision_puesto_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_revision_puesto_label" style=""><span id="id_label_revision_puesto"><?php echo $this->nm_new_label['revision_puesto']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["revision_puesto"]) &&  $this->nmgp_cmp_readonly["revision_puesto"] == "on") { 

$revision_puesto_look = "";
 if ($this->revision_puesto == "1") { $revision_puesto_look .= "" ;} 
 if (empty($revision_puesto_look)) { $revision_puesto_look = $this->revision_puesto; }
?>
<input type="hidden" name="revision_puesto" value="<?php echo $this->form_encode_input($revision_puesto) . "\">" . $revision_puesto_look . ""; ?>
<?php } else { ?>

<?php

$revision_puesto_look = "";
 if ($this->revision_puesto == "1") { $revision_puesto_look .= "" ;} 
 if (empty($revision_puesto_look)) { $revision_puesto_look = $this->revision_puesto; }
?>
<span id="id_read_on_revision_puesto" class="css_revision_puesto_line" style="<?php echo $sStyleReadLab_revision_puesto; ?>"><?php echo $this->form_format_readonly("revision_puesto", $this->form_encode_input($revision_puesto_look)); ?></span><span id="id_read_off_revision_puesto" class="css_read_off_revision_puesto css_revision_puesto_line" style="<?php echo $sStyleReadInp_revision_puesto; ?>"><?php echo "<div id=\"idAjaxCheckbox_revision_puesto\" style=\"display: inline-block\" class=\"css_revision_puesto_line\">\r\n"; ?><TABLE cellspacing=0 cellpadding=0 border=0><TR>
  <TD class="scFormDataFontOdd css_revision_puesto_line"><?php $tempOptionId = "id-opt-revision_puesto" . $sc_seq_vert . "-1"; ?>
 <input type=checkbox id="<?php echo $tempOptionId ?>" class="sc-ui-checkbox-revision_puesto sc-ui-checkbox-revision_puesto" name="revision_puesto[]" value="1"
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_concepto_laboral_mob']['Lookup_revision_puesto'][] = '1'; ?>
<?php  if (in_array("1", $this->revision_puesto_1))  { echo " checked" ;} ?> onClick="" ><label for="<?php echo $tempOptionId ?>"></label></TD>
</TR></TABLE>
<?php echo "</div>\r\n"; ?></span><?php  }?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_revision_puesto_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_revision_puesto_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['obs_puesto']))
    {
        $this->nm_new_label['obs_puesto'] = "";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $obs_puesto = $this->obs_puesto;
   $sStyleHidden_obs_puesto = '';
   if (isset($this->nmgp_cmp_hidden['obs_puesto']) && $this->nmgp_cmp_hidden['obs_puesto'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['obs_puesto']);
       $sStyleHidden_obs_puesto = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_obs_puesto = 'display: none;';
   $sStyleReadInp_obs_puesto = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['obs_puesto']) && $this->nmgp_cmp_readonly['obs_puesto'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['obs_puesto']);
       $sStyleReadLab_obs_puesto = '';
       $sStyleReadInp_obs_puesto = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['obs_puesto']) && $this->nmgp_cmp_hidden['obs_puesto'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="obs_puesto" value="<?php echo $this->form_encode_input($obs_puesto) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_obs_puesto_line" id="hidden_field_data_obs_puesto" style="<?php echo $sStyleHidden_obs_puesto; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_obs_puesto_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_obs_puesto_label" style=""><span id="id_label_obs_puesto"><?php echo $this->nm_new_label['obs_puesto']; ?></span></span><br>
<?php
$obs_puesto_val = str_replace('<br />', '__SC_BREAK_LINE__', nl2br($obs_puesto));

?>

<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["obs_puesto"]) &&  $this->nmgp_cmp_readonly["obs_puesto"] == "on") { 

 ?>
<input type="hidden" name="obs_puesto" value="<?php echo $this->form_encode_input($obs_puesto) . "\">" . $obs_puesto_val . ""; ?>
<?php } else { ?>
<span id="id_read_on_obs_puesto" class="sc-ui-readonly-obs_puesto css_obs_puesto_line" style="<?php echo $sStyleReadLab_obs_puesto; ?>"><?php echo $this->form_format_readonly("obs_puesto", $this->form_encode_input($obs_puesto_val)); ?></span><span id="id_read_off_obs_puesto" class="css_read_off_obs_puesto<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_obs_puesto; ?>">
 <textarea class="sc-js-input scFormObjectOdd css_obs_puesto_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="white-space: pre-wrap;" name="obs_puesto" id="id_sc_field_obs_puesto" rows="1" cols="50"
 alt="{datatype: 'text', maxLength: 32767, allowedChars: '<?php echo $this->allowedCharsCharset("") ?>', lettersCase: '', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" >
<?php echo $obs_puesto; ?>
</textarea>
</span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_obs_puesto_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_obs_puesto_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
   if (!isset($this->nm_new_label['reubicacion']))
   {
       $this->nm_new_label['reubicacion'] = "Reubicación";
   }
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $reubicacion = $this->reubicacion;
   $sStyleHidden_reubicacion = '';
   if (isset($this->nmgp_cmp_hidden['reubicacion']) && $this->nmgp_cmp_hidden['reubicacion'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['reubicacion']);
       $sStyleHidden_reubicacion = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_reubicacion = 'display: none;';
   $sStyleReadInp_reubicacion = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['reubicacion']) && $this->nmgp_cmp_readonly['reubicacion'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['reubicacion']);
       $sStyleReadLab_reubicacion = '';
       $sStyleReadInp_reubicacion = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['reubicacion']) && $this->nmgp_cmp_hidden['reubicacion'] == 'off') { $sc_hidden_yes++; ?>
<input type=hidden name="reubicacion" value="<?php echo $this->form_encode_input($this->reubicacion) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>
<?php 
  if ($this->nmgp_opcao != "recarga") 
  {
      $this->reubicacion_1 = explode(";", trim($this->reubicacion));
  } 
  else
  {
      if (empty($this->reubicacion))
      {
          $this->reubicacion_1= array(); 
          $this->reubicacion= "0";
      } 
      else
      {
          $this->reubicacion_1= $this->reubicacion; 
          $this->reubicacion= ""; 
          foreach ($this->reubicacion_1 as $cada_reubicacion)
          {
             if (!empty($reubicacion))
             {
                 $this->reubicacion.= ";"; 
             } 
             $this->reubicacion.= $cada_reubicacion; 
          } 
      } 
  } 
?> 

    <TD class="scFormDataOdd css_reubicacion_line" id="hidden_field_data_reubicacion" style="<?php echo $sStyleHidden_reubicacion; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_reubicacion_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_reubicacion_label" style=""><span id="id_label_reubicacion"><?php echo $this->nm_new_label['reubicacion']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["reubicacion"]) &&  $this->nmgp_cmp_readonly["reubicacion"] == "on") { 

$reubicacion_look = "";
 if ($this->reubicacion == "1") { $reubicacion_look .= "" ;} 
 if (empty($reubicacion_look)) { $reubicacion_look = $this->reubicacion; }
?>
<input type="hidden" name="reubicacion" value="<?php echo $this->form_encode_input($reubicacion) . "\">" . $reubicacion_look . ""; ?>
<?php } else { ?>

<?php

$reubicacion_look = "";
 if ($this->reubicacion == "1") { $reubicacion_look .= "" ;} 
 if (empty($reubicacion_look)) { $reubicacion_look = $this->reubicacion; }
?>
<span id="id_read_on_reubicacion" class="css_reubicacion_line" style="<?php echo $sStyleReadLab_reubicacion; ?>"><?php echo $this->form_format_readonly("reubicacion", $this->form_encode_input($reubicacion_look)); ?></span><span id="id_read_off_reubicacion" class="css_read_off_reubicacion css_reubicacion_line" style="<?php echo $sStyleReadInp_reubicacion; ?>"><?php echo "<div id=\"idAjaxCheckbox_reubicacion\" style=\"display: inline-block\" class=\"css_reubicacion_line\">\r\n"; ?><TABLE cellspacing=0 cellpadding=0 border=0><TR>
  <TD class="scFormDataFontOdd css_reubicacion_line"><?php $tempOptionId = "id-opt-reubicacion" . $sc_seq_vert . "-1"; ?>
 <input type=checkbox id="<?php echo $tempOptionId ?>" class="sc-ui-checkbox-reubicacion sc-ui-checkbox-reubicacion" name="reubicacion[]" value="1"
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_concepto_laboral_mob']['Lookup_reubicacion'][] = '1'; ?>
<?php  if (in_array("1", $this->reubicacion_1))  { echo " checked" ;} ?> onClick="" ><label for="<?php echo $tempOptionId ?>"></label></TD>
</TR></TABLE>
<?php echo "</div>\r\n"; ?></span><?php  }?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_reubicacion_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_reubicacion_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['obs_reubicacion']))
    {
        $this->nm_new_label['obs_reubicacion'] = "";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $obs_reubicacion = $this->obs_reubicacion;
   $sStyleHidden_obs_reubicacion = '';
   if (isset($this->nmgp_cmp_hidden['obs_reubicacion']) && $this->nmgp_cmp_hidden['obs_reubicacion'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['obs_reubicacion']);
       $sStyleHidden_obs_reubicacion = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_obs_reubicacion = 'display: none;';
   $sStyleReadInp_obs_reubicacion = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['obs_reubicacion']) && $this->nmgp_cmp_readonly['obs_reubicacion'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['obs_reubicacion']);
       $sStyleReadLab_obs_reubicacion = '';
       $sStyleReadInp_obs_reubicacion = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['obs_reubicacion']) && $this->nmgp_cmp_hidden['obs_reubicacion'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="obs_reubicacion" value="<?php echo $this->form_encode_input($obs_reubicacion) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_obs_reubicacion_line" id="hidden_field_data_obs_reubicacion" style="<?php echo $sStyleHidden_obs_reubicacion; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_obs_reubicacion_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_obs_reubicacion_label" style=""><span id="id_label_obs_reubicacion"><?php echo $this->nm_new_label['obs_reubicacion']; ?></span></span><br>
<?php
$obs_reubicacion_val = str_replace('<br />', '__SC_BREAK_LINE__', nl2br($obs_reubicacion));

?>

<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["obs_reubicacion"]) &&  $this->nmgp_cmp_readonly["obs_reubicacion"] == "on") { 

 ?>
<input type="hidden" name="obs_reubicacion" value="<?php echo $this->form_encode_input($obs_reubicacion) . "\">" . $obs_reubicacion_val . ""; ?>
<?php } else { ?>
<span id="id_read_on_obs_reubicacion" class="sc-ui-readonly-obs_reubicacion css_obs_reubicacion_line" style="<?php echo $sStyleReadLab_obs_reubicacion; ?>"><?php echo $this->form_format_readonly("obs_reubicacion", $this->form_encode_input($obs_reubicacion_val)); ?></span><span id="id_read_off_obs_reubicacion" class="css_read_off_obs_reubicacion<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_obs_reubicacion; ?>">
 <textarea class="sc-js-input scFormObjectOdd css_obs_reubicacion_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="white-space: pre-wrap;" name="obs_reubicacion" id="id_sc_field_obs_reubicacion" rows="1" cols="50"
 alt="{datatype: 'text', maxLength: 32767, allowedChars: '<?php echo $this->allowedCharsCharset("") ?>', lettersCase: '', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" >
<?php echo $obs_reubicacion; ?>
</textarea>
</span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_obs_reubicacion_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_obs_reubicacion_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
   if (!isset($this->nm_new_label['otros']))
   {
       $this->nm_new_label['otros'] = "Otras";
   }
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $otros = $this->otros;
   $sStyleHidden_otros = '';
   if (isset($this->nmgp_cmp_hidden['otros']) && $this->nmgp_cmp_hidden['otros'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['otros']);
       $sStyleHidden_otros = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_otros = 'display: none;';
   $sStyleReadInp_otros = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['otros']) && $this->nmgp_cmp_readonly['otros'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['otros']);
       $sStyleReadLab_otros = '';
       $sStyleReadInp_otros = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['otros']) && $this->nmgp_cmp_hidden['otros'] == 'off') { $sc_hidden_yes++; ?>
<input type=hidden name="otros" value="<?php echo $this->form_encode_input($this->otros) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>
<?php 
  if ($this->nmgp_opcao != "recarga") 
  {
      $this->otros_1 = explode(";", trim($this->otros));
  } 
  else
  {
      if (empty($this->otros))
      {
          $this->otros_1= array(); 
          $this->otros= "0";
      } 
      else
      {
          $this->otros_1= $this->otros; 
          $this->otros= ""; 
          foreach ($this->otros_1 as $cada_otros)
          {
             if (!empty($otros))
             {
                 $this->otros.= ";"; 
             } 
             $this->otros.= $cada_otros; 
          } 
      } 
  } 
?> 

    <TD class="scFormDataOdd css_otros_line" id="hidden_field_data_otros" style="<?php echo $sStyleHidden_otros; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_otros_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_otros_label" style=""><span id="id_label_otros"><?php echo $this->nm_new_label['otros']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["otros"]) &&  $this->nmgp_cmp_readonly["otros"] == "on") { 

$otros_look = "";
 if ($this->otros == "1") { $otros_look .= "" ;} 
 if (empty($otros_look)) { $otros_look = $this->otros; }
?>
<input type="hidden" name="otros" value="<?php echo $this->form_encode_input($otros) . "\">" . $otros_look . ""; ?>
<?php } else { ?>

<?php

$otros_look = "";
 if ($this->otros == "1") { $otros_look .= "" ;} 
 if (empty($otros_look)) { $otros_look = $this->otros; }
?>
<span id="id_read_on_otros" class="css_otros_line" style="<?php echo $sStyleReadLab_otros; ?>"><?php echo $this->form_format_readonly("otros", $this->form_encode_input($otros_look)); ?></span><span id="id_read_off_otros" class="css_read_off_otros css_otros_line" style="<?php echo $sStyleReadInp_otros; ?>"><?php echo "<div id=\"idAjaxCheckbox_otros\" style=\"display: inline-block\" class=\"css_otros_line\">\r\n"; ?><TABLE cellspacing=0 cellpadding=0 border=0><TR>
  <TD class="scFormDataFontOdd css_otros_line"><?php $tempOptionId = "id-opt-otros" . $sc_seq_vert . "-1"; ?>
 <input type=checkbox id="<?php echo $tempOptionId ?>" class="sc-ui-checkbox-otros sc-ui-checkbox-otros" name="otros[]" value="1"
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_concepto_laboral_mob']['Lookup_otros'][] = '1'; ?>
<?php  if (in_array("1", $this->otros_1))  { echo " checked" ;} ?> onClick="" ><label for="<?php echo $tempOptionId ?>"></label></TD>
</TR></TABLE>
<?php echo "</div>\r\n"; ?></span><?php  }?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_otros_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_otros_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['obs_otros']))
    {
        $this->nm_new_label['obs_otros'] = "";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $obs_otros = $this->obs_otros;
   $sStyleHidden_obs_otros = '';
   if (isset($this->nmgp_cmp_hidden['obs_otros']) && $this->nmgp_cmp_hidden['obs_otros'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['obs_otros']);
       $sStyleHidden_obs_otros = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_obs_otros = 'display: none;';
   $sStyleReadInp_obs_otros = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['obs_otros']) && $this->nmgp_cmp_readonly['obs_otros'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['obs_otros']);
       $sStyleReadLab_obs_otros = '';
       $sStyleReadInp_obs_otros = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['obs_otros']) && $this->nmgp_cmp_hidden['obs_otros'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="obs_otros" value="<?php echo $this->form_encode_input($obs_otros) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_obs_otros_line" id="hidden_field_data_obs_otros" style="<?php echo $sStyleHidden_obs_otros; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_obs_otros_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_obs_otros_label" style=""><span id="id_label_obs_otros"><?php echo $this->nm_new_label['obs_otros']; ?></span></span><br>
<?php
$obs_otros_val = str_replace('<br />', '__SC_BREAK_LINE__', nl2br($obs_otros));

?>

<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["obs_otros"]) &&  $this->nmgp_cmp_readonly["obs_otros"] == "on") { 

 ?>
<input type="hidden" name="obs_otros" value="<?php echo $this->form_encode_input($obs_otros) . "\">" . $obs_otros_val . ""; ?>
<?php } else { ?>
<span id="id_read_on_obs_otros" class="sc-ui-readonly-obs_otros css_obs_otros_line" style="<?php echo $sStyleReadLab_obs_otros; ?>"><?php echo $this->form_format_readonly("obs_otros", $this->form_encode_input($obs_otros_val)); ?></span><span id="id_read_off_obs_otros" class="css_read_off_obs_otros<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_obs_otros; ?>">
 <textarea class="sc-js-input scFormObjectOdd css_obs_otros_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="white-space: pre-wrap;" name="obs_otros" id="id_sc_field_obs_otros" rows="1" cols="50"
 alt="{datatype: 'text', maxLength: 32767, allowedChars: '<?php echo $this->allowedCharsCharset("") ?>', lettersCase: '', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" >
<?php echo $obs_otros; ?>
</textarea>
</span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_obs_otros_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_obs_otros_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 






<?php $sStyleHidden_obs_otros_dumb = ('' == $sStyleHidden_obs_otros) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_obs_otros_dumb" style="<?php echo $sStyleHidden_obs_otros_dumb; ?>"></TD>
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
       <TD align="" valign="" class="scFormBlockFont">Observaciones y Recomendaciones Adicionales</TD>
       
      </TR>
     </TABLE>
    </TD>




   </tr>
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
   if (!isset($this->nm_new_label['plantilla_rec']))
   {
       $this->nm_new_label['plantilla_rec'] = "Plantilla";
   }
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $plantilla_rec = $this->plantilla_rec;
   $sStyleHidden_plantilla_rec = '';
   if (isset($this->nmgp_cmp_hidden['plantilla_rec']) && $this->nmgp_cmp_hidden['plantilla_rec'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['plantilla_rec']);
       $sStyleHidden_plantilla_rec = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_plantilla_rec = 'display: none;';
   $sStyleReadInp_plantilla_rec = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['plantilla_rec']) && $this->nmgp_cmp_readonly['plantilla_rec'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['plantilla_rec']);
       $sStyleReadLab_plantilla_rec = '';
       $sStyleReadInp_plantilla_rec = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['plantilla_rec']) && $this->nmgp_cmp_hidden['plantilla_rec'] == 'off') { $sc_hidden_yes++; ?>
<input type=hidden name="plantilla_rec" value="<?php echo $this->form_encode_input($this->plantilla_rec) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_plantilla_rec_line" id="hidden_field_data_plantilla_rec" style="<?php echo $sStyleHidden_plantilla_rec; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_plantilla_rec_line" style="vertical-align: top;padding: 0px">
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["plantilla_rec"]) &&  $this->nmgp_cmp_readonly["plantilla_rec"] == "on") { 
 
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_concepto_laboral_mob']['Lookup_plantilla_rec']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_concepto_laboral_mob']['Lookup_plantilla_rec'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_concepto_laboral_mob']['Lookup_plantilla_rec']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_concepto_laboral_mob']['Lookup_plantilla_rec'] = array(); 
}
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_concepto_laboral_mob']['Lookup_plantilla_rec']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_concepto_laboral_mob']['Lookup_plantilla_rec'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_concepto_laboral_mob']['Lookup_plantilla_rec']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_concepto_laboral_mob']['Lookup_plantilla_rec'] = array(); 
    }

   $old_value_fecha_retiro = $this->fecha_retiro;
   $this->nm_tira_formatacao();
   $this->nm_converte_datas(false);


   $unformatted_value_fecha_retiro = $this->fecha_retiro;

   $nm_comando = "SELECT id_template, nombre  FROM gs_plantillas  WHERE usuario = '" . $_SESSION['usr_login'] . "' AND tipo = 3 ORDER BY nombre";

   $this->fecha_retiro = $old_value_fecha_retiro;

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
              $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_concepto_laboral_mob']['Lookup_plantilla_rec'][] = $rs->fields[0];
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
   $plantilla_rec_look = ""; 
   $todox = str_replace("?#?@?#?", "?#?@ ?#?", trim($nmgp_def_dados)) ; 
   $todo  = explode("?@?", $todox) ; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->plantilla_rec_1))
          {
              foreach ($this->plantilla_rec_1 as $tmp_plantilla_rec)
              {
                  if (trim($tmp_plantilla_rec) === trim($cadaselect[1])) { $plantilla_rec_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->plantilla_rec) === trim($cadaselect[1])) { $plantilla_rec_look .= $cadaselect[0]; } 
          $x++; 
   }

?>
<input type="hidden" name="plantilla_rec" value="<?php echo $this->form_encode_input($plantilla_rec) . "\">" . $plantilla_rec_look . ""; ?>
<?php } else { ?>
<?php
   $todo = $this->Form_lookup_plantilla_rec();
   $x = 0 ; 
   $plantilla_rec_look = ""; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->plantilla_rec_1))
          {
              foreach ($this->plantilla_rec_1 as $tmp_plantilla_rec)
              {
                  if (trim($tmp_plantilla_rec) === trim($cadaselect[1])) { $plantilla_rec_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->plantilla_rec) === trim($cadaselect[1])) { $plantilla_rec_look .= $cadaselect[0]; } 
          $x++; 
   }
          if (empty($plantilla_rec_look))
          {
              $plantilla_rec_look = $this->plantilla_rec;
          }
   $x = 0; 
   echo "<span id=\"id_read_on_plantilla_rec\" class=\"css_plantilla_rec_line\" style=\"" .  $sStyleReadLab_plantilla_rec . "\">" . $this->form_format_readonly("plantilla_rec", $this->form_encode_input($plantilla_rec_look)) . "</span><span id=\"id_read_off_plantilla_rec\" class=\"css_read_off_plantilla_rec" . $this->classes_100perc_fields['span_input'] . "\" style=\"white-space: nowrap; " . $sStyleReadInp_plantilla_rec . "\">";
   echo " <span id=\"idAjaxSelect_plantilla_rec\" class=\"" . $this->classes_100perc_fields['span_select'] . "\"><select class=\"sc-js-input scFormObjectOdd css_plantilla_rec_obj" . $this->classes_100perc_fields['input'] . "\" style=\"\" id=\"id_sc_field_plantilla_rec\" name=\"plantilla_rec\" size=\"1\" alt=\"{type: 'select', enterTab: false}\">" ; 
   echo "\r" ; 
   $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_concepto_laboral_mob']['Lookup_plantilla_rec'][] = '0'; 
   echo "  <option value=\"0\">" . str_replace("<", "&lt;","Seleccione plantilla") . "</option>" ; 
   while (!empty($todo[$x]) && !$nm_nao_carga) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          echo "  <option value=\"$cadaselect[1]\"" ; 
          if (trim($this->plantilla_rec) === trim($cadaselect[1])) 
          {
              echo " selected" ; 
          }
          if (strtoupper($cadaselect[2]) == "S") 
          {
              if (empty($this->plantilla_rec)) 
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
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_plantilla_rec_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_plantilla_rec_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['recomendaciones']))
    {
        $this->nm_new_label['recomendaciones'] = "";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $recomendaciones = $this->recomendaciones;
   $sStyleHidden_recomendaciones = '';
   if (isset($this->nmgp_cmp_hidden['recomendaciones']) && $this->nmgp_cmp_hidden['recomendaciones'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['recomendaciones']);
       $sStyleHidden_recomendaciones = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_recomendaciones = 'display: none;';
   $sStyleReadInp_recomendaciones = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['recomendaciones']) && $this->nmgp_cmp_readonly['recomendaciones'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['recomendaciones']);
       $sStyleReadLab_recomendaciones = '';
       $sStyleReadInp_recomendaciones = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['recomendaciones']) && $this->nmgp_cmp_hidden['recomendaciones'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="recomendaciones" value="<?php echo $this->form_encode_input($recomendaciones) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_recomendaciones_line" id="hidden_field_data_recomendaciones" style="<?php echo $sStyleHidden_recomendaciones; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_recomendaciones_line" style="vertical-align: top;padding: 0px">
<?php
$recomendaciones_val = str_replace('<br />', '__SC_BREAK_LINE__', nl2br($recomendaciones));

?>

<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["recomendaciones"]) &&  $this->nmgp_cmp_readonly["recomendaciones"] == "on") { 

 ?>
<input type="hidden" name="recomendaciones" value="<?php echo $this->form_encode_input($recomendaciones) . "\">" . $recomendaciones_val . ""; ?>
<?php } else { ?>
<span id="id_read_on_recomendaciones" class="sc-ui-readonly-recomendaciones css_recomendaciones_line" style="<?php echo $sStyleReadLab_recomendaciones; ?>"><?php echo $this->form_format_readonly("recomendaciones", $this->form_encode_input($recomendaciones_val)); ?></span><span id="id_read_off_recomendaciones" class="css_read_off_recomendaciones<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_recomendaciones; ?>">
 <textarea class="sc-js-input scFormObjectOdd css_recomendaciones_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="white-space: pre-wrap;" name="recomendaciones" id="id_sc_field_recomendaciones" rows="2" cols="50"
 alt="{datatype: 'text', maxLength: 32767, allowedChars: '<?php echo $this->allowedCharsCharset("") ?>', lettersCase: '', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" >
<?php echo $recomendaciones; ?>
</textarea>
</span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_recomendaciones_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_recomendaciones_text"></span></td></tr></table></td></tr></table> </TD>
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
if (($this->Embutida_form || !$this->Embutida_call || $this->Grid_editavel || $this->Embutida_multi || ($this->Embutida_call && 'on' == $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_concepto_laboral_mob']['embutida_liga_form_btn_nav'])) && $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_concepto_laboral_mob']['run_iframe'] != "F" && $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_concepto_laboral_mob']['run_iframe'] != "R")
{
?>
    <table style="border-collapse: collapse; border-width: 0px; width: 100%"><tr><td class="scFormToolbar" style="padding: 0px; spacing: 0px">
    <table style="border-collapse: collapse; border-width: 0px; width: 100%">
    <tr> 
     <td nowrap align="left" valign="middle" width="33%" class="scFormToolbarPadding"> 
<?php
}
if (($this->Embutida_form || !$this->Embutida_call || $this->Grid_editavel || $this->Embutida_multi || ($this->Embutida_call && 'on' == $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_concepto_laboral_mob']['embutida_liga_form_btn_nav'])) && $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_concepto_laboral_mob']['run_iframe'] != "F" && $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_concepto_laboral_mob']['run_iframe'] != "R")
{
    $NM_btn = false;
    if ($opcao_botoes != "novo") {
        $sCondStyle = ($this->nmgp_botoes['first'] == "on") ? '' : 'display: none;';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "binicio", "scBtnFn_sys_format_ini()", "scBtnFn_sys_format_ini()", "sc_b_ini_b", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "", "sc-unique-btn-19", "", "");?>
 
<?php
        $NM_btn = true;
    }
    if ($opcao_botoes != "novo") {
        $sCondStyle = ($this->nmgp_botoes['back'] == "on") ? '' : 'display: none;';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "bretorna", "scBtnFn_sys_format_ret()", "scBtnFn_sys_format_ret()", "sc_b_ret_b", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "", "sc-unique-btn-20", "", "");?>
 
<?php
        $NM_btn = true;
    }
if ($opcao_botoes != "novo" && $this->nmgp_botoes['summary'] == "on")
{
?> 
     <span nowrap id="sc_b_summary_b" class="scFormToolbarPadding"></span> 
<?php 
}
    if ($opcao_botoes != "novo") {
        $sCondStyle = ($this->nmgp_botoes['forward'] == "on") ? '' : 'display: none;';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "bavanca", "scBtnFn_sys_format_ava()", "scBtnFn_sys_format_ava()", "sc_b_avc_b", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "", "sc-unique-btn-21", "", "");?>
 
<?php
        $NM_btn = true;
    }
    if ($opcao_botoes != "novo") {
        $sCondStyle = ($this->nmgp_botoes['last'] == "on") ? '' : 'display: none;';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "bfinal", "scBtnFn_sys_format_fim()", "scBtnFn_sys_format_fim()", "sc_b_fim_b", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "", "sc-unique-btn-22", "", "");?>
 
<?php
        $NM_btn = true;
    }
?> 
     </td> 
     <td nowrap align="center" valign="middle" width="33%" class="scFormToolbarPadding"> 
<?php 
?> 
     </td> 
     <td nowrap align="right" valign="middle" width="33%" class="scFormToolbarPadding"> 
<?php 
}
if (($this->Embutida_form || !$this->Embutida_call || $this->Grid_editavel || $this->Embutida_multi || ($this->Embutida_call && 'on' == $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_concepto_laboral_mob']['embutida_liga_form_btn_nav'])) && $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_concepto_laboral_mob']['run_iframe'] != "F" && $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_concepto_laboral_mob']['run_iframe'] != "R")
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
<?php if (('novo' != $this->nmgp_opcao || $this->Embutida_form) && !$this->nmgp_form_empty && $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_concepto_laboral_mob']['run_iframe'] != "R" && $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_concepto_laboral_mob']['run_iframe'] != "F") { if ('parcial' == $this->form_paginacao) {?><script>summary_atualiza(<?php echo ($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_concepto_laboral_mob']['reg_start'] + 1). ", " . $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_concepto_laboral_mob']['reg_qtd'] . ", " . ($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_concepto_laboral_mob']['total'] + 1)?>);</script><?php }} ?>
<?php if (('novo' != $this->nmgp_opcao || $this->Embutida_form) && !$this->nmgp_form_empty && $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_concepto_laboral_mob']['run_iframe'] != "R" && $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_concepto_laboral_mob']['run_iframe'] != "F") { if ('total' == $this->form_paginacao) {?><script>summary_atualiza(1, <?php echo $this->sc_max_reg . ", " . $this->sc_max_reg?>);</script><?php }} ?>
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
  $nm_sc_blocos_da_pag = array(0,1,2,3,4,5,6,7,8,9);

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
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_concepto_laboral_mob']['masterValue']))
{
    if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_concepto_laboral_mob']['dashboard_info']['under_dashboard']) && $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_concepto_laboral_mob']['dashboard_info']['under_dashboard']) {
?>
var dbParentFrame = $(parent.document).find("[name='<?php echo $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_concepto_laboral_mob']['dashboard_info']['parent_widget']; ?>']");
if (dbParentFrame && dbParentFrame[0] && dbParentFrame[0].contentWindow.scAjaxDetailValue)
{
<?php
        foreach ($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_concepto_laboral_mob']['masterValue'] as $cmp_master => $val_master)
        {
?>
    dbParentFrame[0].contentWindow.scAjaxDetailValue('<?php echo $cmp_master ?>', '<?php echo $val_master ?>');
<?php
        }
        unset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_concepto_laboral_mob']['masterValue']);
?>
}
<?php
    }
    else {
?>
if (parent && parent.scAjaxDetailValue)
{
<?php
        foreach ($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_concepto_laboral_mob']['masterValue'] as $cmp_master => $val_master)
        {
?>
    parent.scAjaxDetailValue('<?php echo $cmp_master ?>', '<?php echo $val_master ?>');
<?php
        }
        unset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_concepto_laboral_mob']['masterValue']);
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
    if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_concepto_laboral_mob']['dashboard_info']['under_dashboard']) && $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_concepto_laboral_mob']['dashboard_info']['under_dashboard']) {
?>
<script>
 var dbParentFrame = $(parent.document).find("[name='<?php echo $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_concepto_laboral_mob']['dashboard_info']['parent_widget']; ?>']");
 dbParentFrame[0].contentWindow.scAjaxDetailStatus("gs_form_concepto_laboral_mob");
</script>
<?php
    }
    else {
        $sTamanhoIframe = isset($_POST['sc_ifr_height']) && '' != $_POST['sc_ifr_height'] ? '"' . $_POST['sc_ifr_height'] . '"' : '$(document).innerHeight()';
?>
<script>
 parent.scAjaxDetailStatus("gs_form_concepto_laboral_mob");
 parent.scAjaxDetailHeight("gs_form_concepto_laboral_mob", <?php echo $sTamanhoIframe; ?>);
</script>
<?php
    }
}
elseif (isset($_GET['script_case_detail']) && 'Y' == $_GET['script_case_detail'])
{
    if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_concepto_laboral_mob']['dashboard_info']['under_dashboard']) && $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_concepto_laboral_mob']['dashboard_info']['under_dashboard']) {
    }
    else {
    $sTamanhoIframe = isset($_GET['sc_ifr_height']) && '' != $_GET['sc_ifr_height'] ? '"' . $_GET['sc_ifr_height'] . '"' : '$(document).innerHeight()';
?>
<script>
 if (0 == <?php echo $sTamanhoIframe; ?>) {
  setTimeout(function() {
   parent.scAjaxDetailHeight("gs_form_concepto_laboral_mob", <?php echo $sTamanhoIframe; ?>);
  }, 100);
 }
 else {
  parent.scAjaxDetailHeight("gs_form_concepto_laboral_mob", <?php echo $sTamanhoIframe; ?>);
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
if ($this->lig_edit_lookup && isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_concepto_laboral_mob']['sc_modal']) && $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_concepto_laboral_mob']['sc_modal'])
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
	function scBtnFn_sys_format_ini() {
		if ($("#sc_b_ini_b.sc-unique-btn-1").length && $("#sc_b_ini_b.sc-unique-btn-1").is(":visible")) {
			nm_move ('inicio');
			 return;
		}
		if ($("#sc_b_ini_b.sc-unique-btn-19").length && $("#sc_b_ini_b.sc-unique-btn-19").is(":visible")) {
			nm_move ('inicio');
			 return;
		}
	}
	function scBtnFn_sys_format_ret() {
		if ($("#sc_b_ret_b.sc-unique-btn-2").length && $("#sc_b_ret_b.sc-unique-btn-2").is(":visible")) {
			nm_move ('retorna');
			 return;
		}
		if ($("#sc_b_ret_b.sc-unique-btn-20").length && $("#sc_b_ret_b.sc-unique-btn-20").is(":visible")) {
			nm_move ('retorna');
			 return;
		}
	}
	function scBtnFn_sys_format_ava() {
		if ($("#sc_b_avc_b.sc-unique-btn-3").length && $("#sc_b_avc_b.sc-unique-btn-3").is(":visible")) {
			nm_move ('avanca');
			 return;
		}
		if ($("#sc_b_avc_b.sc-unique-btn-21").length && $("#sc_b_avc_b.sc-unique-btn-21").is(":visible")) {
			nm_move ('avanca');
			 return;
		}
	}
	function scBtnFn_sys_format_fim() {
		if ($("#sc_b_fim_b.sc-unique-btn-4").length && $("#sc_b_fim_b.sc-unique-btn-4").is(":visible")) {
			nm_move ('final');
			 return;
		}
		if ($("#sc_b_fim_b.sc-unique-btn-22").length && $("#sc_b_fim_b.sc-unique-btn-22").is(":visible")) {
			nm_move ('final');
			 return;
		}
	}
	function scBtnFn_sys_format_alt() {
		if ($("#sc_b_upd_b.sc-unique-btn-5").length && $("#sc_b_upd_b.sc-unique-btn-5").is(":visible")) {
			nm_atualiza ('alterar');
			 return;
		}
		if ($("#sc_b_upd_t.sc-unique-btn-10").length && $("#sc_b_upd_t.sc-unique-btn-10").is(":visible")) {
			nm_atualiza ('alterar');
			 return;
		}
	}
	function scBtnFn_sys_format_sai_modal() {
		if ($("#sc_b_sai_b.sc-unique-btn-6").length && $("#sc_b_sai_b.sc-unique-btn-6").is(":visible")) {
			scFormClose_F6('<?php echo $nm_url_saida; ?>'); return false;
			 return;
		}
	}
	function scBtnFn_sys_format_inc() {
		if ($("#sc_b_new_t.sc-unique-btn-7").length && $("#sc_b_new_t.sc-unique-btn-7").is(":visible")) {
			nm_move ('novo');
			 return;
		}
		if ($("#sc_b_ins_t.sc-unique-btn-8").length && $("#sc_b_ins_t.sc-unique-btn-8").is(":visible")) {
			nm_atualiza ('incluir');
			 return;
		}
	}
	function scBtnFn_sys_format_cnl() {
		if ($("#sc_b_sai_t.sc-unique-btn-9").length && $("#sc_b_sai_t.sc-unique-btn-9").is(":visible")) {
			<?php echo $this->NM_cancel_insert_new ?> document.F5.submit();
			 return;
		}
	}
	function scBtnFn_sys_format_exc() {
		if ($("#sc_b_del_t.sc-unique-btn-11").length && $("#sc_b_del_t.sc-unique-btn-11").is(":visible")) {
			nm_atualiza ('excluir');
			 return;
		}
	}
	function scBtnFn_sys_separator() {
		if ($("#sys_separator.sc-unique-btn-12").length && $("#sys_separator.sc-unique-btn-12").is(":visible")) {
			return false;
			 return;
		}
	}
	function scBtnFn_sys_format_copy() {
		if ($("#sc_b_clone_t.sc-unique-btn-13").length && $("#sc_b_clone_t.sc-unique-btn-13").is(":visible")) {
			nm_move ('clone');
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
		if ($("#sc_b_sai_t.sc-unique-btn-14").length && $("#sc_b_sai_t.sc-unique-btn-14").is(":visible")) {
			scFormClose_F5('<?php echo $nm_url_saida; ?>');
			 return;
		}
		if ($("#sc_b_sai_t.sc-unique-btn-15").length && $("#sc_b_sai_t.sc-unique-btn-15").is(":visible")) {
			scFormClose_F5('<?php echo $nm_url_saida; ?>');
			 return;
		}
		if ($("#sc_b_sai_t.sc-unique-btn-16").length && $("#sc_b_sai_t.sc-unique-btn-16").is(":visible")) {
			scFormClose_F6('<?php echo $nm_url_saida; ?>'); return false;
			 return;
		}
		if ($("#sc_b_sai_t.sc-unique-btn-17").length && $("#sc_b_sai_t.sc-unique-btn-17").is(":visible")) {
			scFormClose_F6('<?php echo $nm_url_saida; ?>'); return false;
			 return;
		}
		if ($("#sc_b_sai_t.sc-unique-btn-18").length && $("#sc_b_sai_t.sc-unique-btn-18").is(":visible")) {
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
$_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_concepto_laboral_mob']['buttonStatus'] = $this->nmgp_botoes;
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
